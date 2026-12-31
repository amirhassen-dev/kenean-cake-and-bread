import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useToastStore = defineStore('toast', () => {
  const toasts = ref([]);
  const MAX_ACTIVE_TOASTS = 3;

  /**
   * Core show method
   * @param {string} message - Primary toast notification message
   * @param {'success'|'error'|'warning'|'info'} type - Toast type
   * @param {number} duration - Auto-dismiss timeout in milliseconds
   * @param {object|null} options - Metadata: { title, product_name, image_url, price, action, duration }
   */
  const show = (message, type = 'success', duration = 4000, options = null) => {
    if (!message && (!options || !options.product_name)) return null;
    const msgString = typeof message === 'string' ? message.trim() : String(message || '');

    // Support legacy options where options was { label, onClick } directly
    let richOpts = {};
    if (options && typeof options === 'object') {
      richOpts = { ...options };
      if (typeof options.onClick === 'function' && !richOpts.action) {
        richOpts.action = {
          label: options.label || 'View',
          onClick: options.onClick,
        };
      }
    }

    // Extract product name if not explicitly passed
    let productName = richOpts.product_name || null;
    if (!productName && msgString) {
      const match = msgString.match(/"([^"]+)"/) || msgString.match(/“([^”]+)”/);
      if (match && match[1]) {
        productName = match[1].trim();
      }
    }

    const toastDuration = richOpts.duration || duration || 4000;

    // Deduplication guard: prevent identical active toast spam
    const existing = toasts.value.find(
      t => (t.message === msgString || (productName && t.product_name === productName)) && t.type === type
    );
    if (existing) {
      if (existing.timer) clearTimeout(existing.timer);
      existing.timer = setTimeout(() => remove(existing.id), toastDuration);
      existing.duration = toastDuration;
      existing.remainingTime = toastDuration;
      existing.startedAt = Date.now();
      return existing.id;
    }

    // Prevent screen overflow by capping max visible toasts
    while (toasts.value.length >= MAX_ACTIVE_TOASTS) {
      const oldest = toasts.value[0];
      if (oldest.timer) clearTimeout(oldest.timer);
      toasts.value.shift();
    }

    const id = Date.now() + Math.random().toString(36).substring(2, 6);
    const timer = setTimeout(() => {
      remove(id);
    }, toastDuration);

    const newToast = {
      id,
      kind: richOpts.kind || 'general',
      message: msgString,
      type,
      title: richOpts.title || null,
      product_name: productName,
      image_url: richOpts.image_url || null,
      price: richOpts.price || null,
      action: richOpts.action || null,
      timer,
      duration: toastDuration,
      remainingTime: toastDuration,
      startedAt: Date.now(),
    };

    toasts.value.push(newToast);
    return id;
  };

  const success = (message, options = null) => show(message, 'success', 3400, options);
  const error = (message, options = null) => show(message, 'error', 4800, options);
  const warning = (message, options = null) => show(message, 'warning', 4200, options);
  const info = (message, options = null) => show(message, 'info', 3600, options);

  const dismissCartToasts = () => {
    toasts.value = toasts.value.filter(t => {
      if (t.kind === 'cart') {
        if (t.timer) clearTimeout(t.timer);
        return false;
      }
      return true;
    });
  };

  /**
   * Compact notification for Add to Cart actions (replaces previous cart toast to avoid stacking)
   */
  const cartAdded = ({
    product_name,
    image_url = null,
    price = null,
    quantity = 1,
    title = null,
    message = null,
    action = null,
    duration = 2600,
  }) => {
    dismissCartToasts();
    const defaultTitle = title || (quantity > 1 ? `Added ${quantity}x to Bag` : 'Added to Bag');
    const defaultMessage = message || `${product_name}`;
    return show(defaultMessage, 'success', duration, {
      kind: 'cart',
      title: defaultTitle,
      product_name,
      image_url,
      price,
      action,
    });
  };

  /**
   * Dedicated helper for product selection feedback
   */
  const productSelected = ({
    product_name,
    image_url = null,
    message = null,
    title = 'Product Selected',
    action = null,
  }) => {
    return show(message || `Selected "${product_name}".`, 'info', 3200, {
      title,
      product_name,
      image_url,
      action,
    });
  };

  const pause = (id) => {
    const item = toasts.value.find(t => t.id === id);
    if (item && item.timer) {
      clearTimeout(item.timer);
      item.timer = null;
      const elapsed = Date.now() - (item.startedAt || Date.now());
      item.remainingTime = Math.max(1200, (item.remainingTime || item.duration) - elapsed);
    }
  };

  const resume = (id) => {
    const item = toasts.value.find(t => t.id === id);
    if (item && !item.timer) {
      item.startedAt = Date.now();
      item.timer = setTimeout(() => {
        remove(id);
      }, item.remainingTime || 2200);
    }
  };

  const remove = (id) => {
    const item = toasts.value.find(t => t.id === id);
    if (item && item.timer) clearTimeout(item.timer);
    toasts.value = toasts.value.filter(t => t.id !== id);
  };

  const clear = () => {
    toasts.value.forEach(t => {
      if (t.timer) clearTimeout(t.timer);
    });
    toasts.value = [];
  };

  return {
    toasts,
    show,
    success,
    error,
    warning,
    info,
    cartAdded,
    dismissCartToasts,
    productSelected,
    pause,
    resume,
    remove,
    clear,
  };
});
