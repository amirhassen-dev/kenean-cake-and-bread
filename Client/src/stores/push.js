import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '../api';

function urlBase64ToUint8Array(base64String) {
  const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
  const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
  const rawData = window.atob(base64);
  const outputArray = new Uint8Array(rawData.length);
  for (let i = 0; i < rawData.length; ++i) {
    outputArray[i] = rawData.charCodeAt(i);
  }
  return outputArray;
}

export const usePushStore = defineStore('push', () => {
  const isSupported = computed(() =>
    typeof window !== 'undefined'
    && 'serviceWorker' in navigator
    && 'PushManager' in window
    && 'Notification' in window
  );

  const permission = ref(typeof Notification !== 'undefined' ? Notification.permission : 'default');
  const isSubscribed = ref(false);
  const loading = ref(false);
  const testing = ref(false);
  const error = ref('');

  const syncSubscriptionState = async () => {
    if (!isSupported.value) return false;

    permission.value = Notification.permission;
    try {
      const reg = await navigator.serviceWorker.ready;
      const existing = await reg.pushManager.getSubscription();
      isSubscribed.value = Boolean(existing);

      if (existing) {
        const subJson = existing.toJSON();
        await api.post('/push/subscribe', {
          endpoint: subJson.endpoint,
          keys: subJson.keys,
          platform: 'web',
        });
      }
      return isSubscribed.value;
    } catch (err) {
      return false;
    }
  };

  const subscribe = async () => {
    error.value = '';
    if (!isSupported.value) {
      error.value = 'Push notifications are not supported by this browser.';
      return { success: false, message: error.value };
    }

    loading.value = true;
    try {
      const perm = await Notification.requestPermission();
      permission.value = perm;
      if (perm !== 'granted') {
        error.value = perm === 'denied'
          ? 'Browser notifications are blocked. Please enable notifications in your browser site settings.'
          : 'Notification permission was dismissed.';
        return { success: false, message: error.value };
      }

      const keyRes = await api.get('/push/vapid-public-key');
      const publicKey = keyRes.data?.public_key;
      if (!publicKey) {
        throw new Error('Server did not return a VAPID public key.');
      }

      const reg = await navigator.serviceWorker.ready;
      let subscription = await reg.pushManager.getSubscription();
      if (!subscription) {
        subscription = await reg.pushManager.subscribe({
          userVisibleOnly: true,
          applicationServerKey: urlBase64ToUint8Array(publicKey),
        });
      }

      const subJson = subscription.toJSON();
      await api.post('/push/subscribe', {
        endpoint: subJson.endpoint,
        keys: subJson.keys,
        platform: 'web',
      });

      isSubscribed.value = true;
      return { success: true, message: 'Web push notifications enabled!' };
    } catch (err) {
      error.value = err?.response?.data?.message || err?.message || 'Failed to enable push notifications.';
      return { success: false, message: error.value };
    } finally {
      loading.value = false;
    }
  };

  const unsubscribe = async () => {
    error.value = '';
    if (!isSupported.value) return { success: true };

    loading.value = true;
    try {
      const reg = await navigator.serviceWorker.ready;
      const existing = await reg.pushManager.getSubscription();
      if (existing) {
        const endpoint = existing.endpoint;
        await existing.unsubscribe();
        await api.post('/push/unsubscribe', { endpoint });
      }
      isSubscribed.value = false;
      return { success: true, message: 'Push notifications disabled for this browser.' };
    } catch (err) {
      error.value = err?.response?.data?.message || err?.message || 'Failed to disable push notifications.';
      return { success: false, message: error.value };
    } finally {
      loading.value = false;
    }
  };

  const sendTest = async () => {
    testing.value = true;
    try {
      const res = await api.post('/push/test');
      return {
        success: Boolean(res.data?.success),
        message: res.data?.message || 'Test push requested.',
      };
    } catch (err) {
      return {
        success: false,
        message: err?.response?.data?.message || 'Failed to send test notification.',
      };
    } finally {
      testing.value = false;
    }
  };

  return {
    isSupported,
    permission,
    isSubscribed,
    loading,
    testing,
    error,
    syncSubscriptionState,
    subscribe,
    unsubscribe,
    sendTest,
  };
});
