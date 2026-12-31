import { ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useCartStore } from '../stores/cart';
import api from '../api';

export const INACTIVITY_LIMIT_MS = 10 * 60 * 1000; // 10 minutes
export const WARNING_BEFORE_MS = 60 * 1000; // Warn 60 seconds before expiration
export const ACTIVITY_STORAGE_KEY = 'kenean_last_activity';

const showWarning = ref(false);
const secondsRemaining = ref(60);
const extending = ref(false);
let isInitialized = false;
let checkIntervalId = null;
let lastWriteTs = 0;
let expiringInProgress = false;

export function useInactivityTimeout() {
  const router = useRouter();
  const authStore = useAuthStore();
  const cartStore = useCartStore();

  function readLastActivityTs() {
    const raw = localStorage.getItem(ACTIVITY_STORAGE_KEY);
    const parsed = raw ? Number(raw) : NaN;
    return Number.isFinite(parsed) && parsed > 0 ? parsed : Date.now();
  }

  function recordActivity(force = false) {
    if (!authStore.isAuthenticated || expiringInProgress) return;
    // Keep warning visible until user explicitly clicks Continue Session (or Log Out)
    if (showWarning.value && !force) return;

    const now = Date.now();
    if (!force && now - lastWriteTs < 1000) return;

    lastWriteTs = now;
    try {
      localStorage.setItem(ACTIVITY_STORAGE_KEY, String(now));
    } catch (e) {}
    if (showWarning.value && force) {
      showWarning.value = false;
      secondsRemaining.value = 60;
    }
  }

  async function expireSession() {
    if (expiringInProgress) return;
    expiringInProgress = true;
    showWarning.value = false;

    const existingToken = authStore.token || localStorage.getItem('token');
    if (existingToken) {
      // Best-effort revoke server token cleanly before clearing local auth state
      api.post('/auth/logout', {}, {
        headers: { Authorization: `Bearer ${existingToken}` },
      }).catch(() => {});
    }

    try {
      cartStore.closeDrawer();
    } catch (e) {}

    authStore.logout();

    const currentPath = router.currentRoute.value?.path;
    if (currentPath !== '/login') {
      await router.replace({ path: '/login', query: { expired: 'inactivity' } });
    }
    expiringInProgress = false;
  }

  function evaluateSessionState() {
    if (!authStore.isAuthenticated) {
      showWarning.value = false;
      return;
    }

    const now = Date.now();
    const rawStored = localStorage.getItem(ACTIVITY_STORAGE_KEY);
    if (!rawStored) {
      recordActivity(true);
      return;
    }

    const lastActive = readLastActivityTs();
    const elapsed = now - lastActive;

    if (elapsed >= INACTIVITY_LIMIT_MS) {
      expireSession();
      return;
    }

    const remainingMs = INACTIVITY_LIMIT_MS - elapsed;
    if (remainingMs <= WARNING_BEFORE_MS) {
      showWarning.value = true;
      secondsRemaining.value = Math.max(1, Math.ceil(remainingMs / 1000));
    } else if (showWarning.value) {
      showWarning.value = false;
    }
  }

  async function continueSession() {
    if (!authStore.isAuthenticated || extending.value) return;
    extending.value = true;
    try {
      const ok = await authStore.keepAlive();
      if (!ok && !authStore.isAuthenticated) {
        return;
      }
      recordActivity(true);
    } finally {
      extending.value = false;
    }
  }

  async function logoutNow() {
    showWarning.value = false;
    const existingToken = authStore.token || localStorage.getItem('token');
    if (existingToken) {
      api.post('/auth/logout', {}, {
        headers: { Authorization: `Bearer ${existingToken}` },
      }).catch(() => {});
    }
    authStore.logout();
    if (router.currentRoute.value?.path !== '/login') {
      await router.replace('/login');
    }
  }

  function handleUserEvent() {
    recordActivity(false);
  }

  function handleVisibilityChange() {
    if (typeof document !== 'undefined' && !document.hidden) {
      evaluateSessionState();
    }
  }

  function handleStorageSync(event) {
    if (event.key === ACTIVITY_STORAGE_KEY && event.newValue) {
      const remoteTs = Number(event.newValue);
      if (Number.isFinite(remoteTs) && Date.now() - remoteTs < INACTIVITY_LIMIT_MS - WARNING_BEFORE_MS) {
        showWarning.value = false;
      }
    } else if (event.key === 'token' && !event.newValue && authStore.isAuthenticated) {
      showWarning.value = false;
      authStore.logout();
      if (router.currentRoute.value?.path !== '/login') {
        router.replace('/login?expired=inactivity');
      }
    }
  }

  function init() {
    if (isInitialized || typeof window === 'undefined') return;
    isInitialized = true;

    const activityEvents = ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click', 'input'];
    activityEvents.forEach((evt) => {
      window.addEventListener(evt, handleUserEvent, { passive: true });
    });
    document.addEventListener('visibilitychange', handleVisibilityChange);
    window.addEventListener('storage', handleStorageSync);

    if (checkIntervalId) clearInterval(checkIntervalId);
    checkIntervalId = setInterval(evaluateSessionState, 1000);

    watch(
      () => authStore.isAuthenticated,
      (isAuth) => {
        if (isAuth) {
          evaluateSessionState();
          if (!localStorage.getItem(ACTIVITY_STORAGE_KEY)) {
            recordActivity(true);
          }
        } else {
          showWarning.value = false;
        }
      },
      { immediate: true }
    );
  }

  return {
    init,
    showWarning,
    secondsRemaining,
    extending,
    continueSession,
    logoutNow,
    recordActivity,
    evaluateSessionState,
  };
}

