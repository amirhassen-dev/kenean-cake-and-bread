import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import api from '../api';
import { useAuthStore } from './auth';

export const useRealtimeStore = defineStore('realtime', () => {
  const authStore = useAuthStore();

  // Connection State
  const status = ref('offline'); // 'connected' | 'connecting' | 'reconnecting' | 'offline'
  const isOnline = ref(typeof navigator !== 'undefined' ? navigator.onLine : true);
  const lastSyncTime = ref(null);
  const lastEventId = ref(0);
  const totalEventsReceived = ref(0);
  const lastReceivedEvent = ref(null);

  // Subscriptions registry: Map of id => { pattern, callback }
  const subscribers = new Map();
  let subIdCounter = 0;

  // Internal Loop & SSE References
  let eventSource = null;
  let pollTimer = null;
  let isPolling = false;
  let isSyncing = false;
  let sseFailedAttempts = 0;
  let consecutiveSyncFailures = 0;
  const processedEventIds = new Set();

  const isConnected = computed(() => status.value === 'connected');

  /**
   * Subscribe a component or view to specific real-time events.
   * e.g. on('order', (ev) => loadOrders())
   * e.g. on('transfer.*', (ev) => loadTransfers())
   * e.g. on('notification', (ev) => loadNotifications())
   *
   * @param {string} pattern - Event prefix or wildcard (e.g. 'order', 'order.*', 'staff')
   * @param {Function} callback - Function called when matching event arrives
   * @returns {Function} Unsubscribe cleanup function
   */
  const on = (pattern, callback) => {
    const id = ++subIdCounter;
    subscribers.set(id, { pattern, callback });

    return () => {
      subscribers.delete(id);
    };
  };

  /**
   * Dispatch an incoming real-time event to all matching subscribers.
   */
  const dispatchEvent = (event) => {
    if (!event || !event.event_type) return;

    // Deduplication check
    if (event.id && processedEventIds.has(event.id)) {
      return;
    }
    if (event.id) {
      processedEventIds.add(event.id);
      // Keep set bounded
      if (processedEventIds.size > 500) {
        const firstKey = processedEventIds.values().next().value;
        processedEventIds.delete(firstKey);
      }
    }

    lastEventId.value = Math.max(lastEventId.value, event.id || 0);
    totalEventsReceived.value++;
    lastReceivedEvent.value = event;
    lastSyncTime.value = new Date().toISOString();

    const eventType = event.event_type.toLowerCase();

    subscribers.forEach(({ pattern, callback }) => {
      const p = pattern.toLowerCase().replace('.*', '');
      if (pattern === '*' || eventType === p || eventType.startsWith(p + '.') || eventType.startsWith(p)) {
        try {
          callback(event);
        } catch (err) {
          console.warn('[Realtime] Subscriber callback error:', err);
        }
      }
    });
  };

  /**
   * Execute an incremental sync request via fast REST.
   */
  const syncOnce = async () => {
    if (isSyncing || !isOnline.value) return;
    isSyncing = true;

    const isInitialSync = lastEventId.value === 0;

    try {
      const res = await api.get('/realtime/sync', {
        params: { since_id: lastEventId.value },
        headers: { 'X-Background-Poll': '1' },
        timeout: 8000,
      });

      if (res.data) {
        if (typeof res.data.latest_id === 'number') {
          lastEventId.value = Math.max(lastEventId.value, res.data.latest_id);
        }

        const events = res.data.events || [];
        if (events.length > 0) {
          if (isInitialSync) {
            // Initial sync: Establish the event watermark without replaying old historical events,
            // which prevents flooding listeners with duplicate network requests on page load.
            events.forEach((ev) => {
              if (ev.id) {
                processedEventIds.add(ev.id);
                lastEventId.value = Math.max(lastEventId.value, ev.id);
              }
            });
          } else {
            // Live sync: Dispatch new events created after client connected
            events.forEach((ev) => {
              if (ev.id) {
                lastEventId.value = Math.max(lastEventId.value, ev.id);
              }
              dispatchEvent(ev);
            });
          }
        }

        if (status.value !== 'connected') {
          status.value = 'connected';
        }
        consecutiveSyncFailures = 0;
        lastSyncTime.value = new Date().toISOString();
      }
    } catch (err) {
      // Back off gracefully so background polling does not saturate a down/busy backend
      consecutiveSyncFailures = Math.min(consecutiveSyncFailures + 1, 5);
      if (status.value === 'connected') {
        status.value = 'reconnecting';
      }
    } finally {
      isSyncing = false;
    }
  };

  /**
   * Start the smart background sync timer.
   */
  const startPolling = () => {
    stopPolling();
    isPolling = true;

    const runPoll = async () => {
      if (!isPolling) return;
      await syncOnce();

      // Dynamic poll interval with failure backoff:
      // Active window = 2.5s | Background tab = 12s | Failed backoff = up to 30s
      const baseDelay = (typeof document !== 'undefined' && document.hidden) ? 12000 : 2500;
      const delay = consecutiveSyncFailures > 0
        ? Math.min(30000, baseDelay * Math.pow(2, consecutiveSyncFailures))
        : baseDelay;
      pollTimer = setTimeout(runPoll, delay);
    };

    runPoll();
  };

  const stopPolling = () => {
    isPolling = false;
    if (pollTimer) {
      clearTimeout(pollTimer);
      pollTimer = null;
    }
  };

  /**
   * Initialize native Server-Sent Events (SSE) stream if possible, falling back to smart polling.
   */
  const startSSE = () => {
    if (typeof EventSource === 'undefined') {
      startPolling();
      return;
    }

    const token = localStorage.getItem('token');
    if (!token) {
      startPolling();
      return;
    }

    try {
      status.value = 'connecting';
      const streamUrl = `/api/realtime/stream?token=${encodeURIComponent(token)}&since_id=${lastEventId.value}`;
      eventSource = new EventSource(streamUrl);

      eventSource.addEventListener('connected', (e) => {
        status.value = 'connected';
        sseFailedAttempts = 0;
        try {
          const data = JSON.parse(e.data);
          if (data.cursor) {
            lastEventId.value = Math.max(lastEventId.value, data.cursor);
          }
        } catch (_) {}
      });

      // Wildcard event message listener
      eventSource.onmessage = (e) => {
        try {
          if (!e.data || e.data.startsWith(':')) return;
          const ev = JSON.parse(e.data);
          dispatchEvent(ev);
        } catch (_) {}
      };

      eventSource.addEventListener('close', () => {
        // Stream completed normal cycle, reconnect
        if (eventSource) {
          eventSource.close();
          eventSource = null;
          setTimeout(startSSE, 1000);
        }
      });

      eventSource.onerror = () => {
        sseFailedAttempts++;
        if (eventSource) {
          eventSource.close();
          eventSource = null;
        }

        // If SSE fails multiple times, seamlessly fallback to Smart Polling
        if (sseFailedAttempts >= 2) {
          startPolling();
        } else {
          status.value = 'reconnecting';
          setTimeout(startSSE, 3000);
        }
      };
    } catch (e) {
      startPolling();
    }
  };

  const stopSSE = () => {
    if (eventSource) {
      eventSource.close();
      eventSource = null;
    }
  };

  /**
   * Start the real-time sync service.
   */
  const init = () => {
    if (typeof window === 'undefined') return;

    // Track online/offline status
    window.addEventListener('online', () => {
      isOnline.value = true;
      syncOnce();
    });

    window.addEventListener('offline', () => {
      isOnline.value = false;
      status.value = 'offline';
    });

    // Immediate catch-up sync when user switches back to browser tab
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden && isOnline.value) {
        syncOnce();
      }
    });

    // Watch for login, logout, and persona role/branch simulation switches
    watch(
      () => [authStore.token, authStore.user?.user_id, authStore.user?.role, authStore.user?.branch_id],
      ([token]) => {
        lastEventId.value = 0;
        processedEventIds.clear();
        startPolling();
        syncOnce();
      }
    );

    startPolling();
  };

  const resetSync = () => {
    lastEventId.value = 0;
    processedEventIds.clear();
    if (authStore.isAuthenticated) {
      syncOnce();
    }
  };

  const destroy = () => {
    stopPolling();
    stopSSE();
    status.value = 'offline';
  };

  // Trigger manual refresh for all active listeners
  const forceRefresh = async () => {
    await syncOnce();
  };

  return {
    status,
    isConnected,
    isOnline,
    lastSyncTime,
    lastEventId,
    totalEventsReceived,
    lastReceivedEvent,
    on,
    init,
    destroy,
    syncOnce,
    resetSync,
    forceRefresh,
  };
});
