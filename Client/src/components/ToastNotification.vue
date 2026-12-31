<template>
  <div
    class="fixed bottom-4 inset-x-3 sm:inset-x-auto sm:bottom-6 sm:right-6 z-[9999] flex flex-col gap-2 pointer-events-none sm:max-w-sm w-auto sm:w-full"
    role="region"
    aria-live="polite"
    aria-label="Notifications"
  >
    <transition-group
      enter-active-class="transform ease-out duration-250 transition"
      enter-from-class="translate-y-4 opacity-0 scale-95"
      enter-to-class="translate-y-0 opacity-100 scale-100"
      leave-active-class="transform ease-in duration-180 transition"
      leave-from-class="translate-y-0 opacity-100 scale-100"
      leave-to-class="translate-y-4 opacity-0 scale-95"
    >
      <div
        v-for="toast in visibleToasts"
        :key="toast.id"
        @mouseenter="toastStore.pause(toast.id)"
        @mouseleave="toastStore.resume(toast.id)"
        class="pointer-events-auto bg-white/98 dark:bg-[#1C120C]/98 backdrop-blur-md rounded-2xl shadow-xl shadow-black/10 dark:shadow-black/45 border transition-all relative overflow-hidden"
        :class="[
          toast.kind === 'cart' ? 'px-3 py-2.5 flex items-center gap-2.5' : 'p-3.5 flex items-start gap-3',
          {
            'border-emerald-200/80 dark:border-emerald-900/50 border-l-4 border-l-[#2E7D32]': toast.type === 'success',
            'border-rose-200/80 dark:border-rose-900/50 border-l-4 border-l-[#DE1B54]': toast.type === 'error',
            'border-amber-200/80 dark:border-amber-900/50 border-l-4 border-l-[#D97706]': toast.type === 'warning',
            'border-blue-200/80 dark:border-blue-900/50 border-l-4 border-l-[#2563EB]': toast.type === 'info',
          }
        ]"
      >
        <!-- COMPACT SINGLE-BAR CART PILL -->
        <template v-if="toast.kind === 'cart'">
          <div v-if="toast.image_url" class="shrink-0 relative">
            <img
              :src="toast.image_url"
              :alt="toast.product_name || 'Product'"
              class="w-9 h-9 rounded-lg object-cover border border-[#F0E8DF] dark:border-[#382318]"
              @error="onImgError"
            />
            <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full bg-[#2E7D32] flex items-center justify-center text-[9px] font-bold text-white shadow-2xs">
              ✓
            </span>
          </div>
          <div v-else class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-[#2E7D32] dark:text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7" />
            </svg>
          </div>

          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider leading-none">
              <span class="text-[#2E7D32] dark:text-emerald-400">{{ toast.title || 'Added to Bag' }}</span>
              <span v-if="toast.price" class="text-[#DE1B54] dark:text-rose-400">&middot; {{ Number(toast.price).toLocaleString() }} ETB</span>
            </div>
            <div class="font-serif font-bold text-xs sm:text-[13px] text-[#2A1810] dark:text-[#FAF3EE] truncate mt-0.5">
              {{ toast.product_name }}
            </div>
          </div>

          <button
            v-if="toast.action"
            type="button"
            @click="handleAction(toast)"
            class="px-2.5 py-1.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-[11px] font-bold rounded-lg transition cursor-pointer active:scale-95 shrink-0 whitespace-nowrap"
          >
            {{ toast.action.label || 'View Bag' }}
          </button>

          <button
            type="button"
            @click="toastStore.remove(toast.id)"
            class="text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-white/5 transition cursor-pointer shrink-0"
            title="Dismiss"
            aria-label="Dismiss notification"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </template>

        <!-- STANDARD ALERT TOASTS -->
        <template v-else>
          <div
            class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
            :class="{
              'bg-emerald-50 dark:bg-emerald-950/50 text-[#2E7D32] dark:text-emerald-400': toast.type === 'success',
              'bg-rose-50 dark:bg-rose-950/50 text-[#DE1B54] dark:text-rose-400': toast.type === 'error',
              'bg-amber-50 dark:bg-amber-950/50 text-[#D97706] dark:text-amber-400': toast.type === 'warning',
              'bg-blue-50 dark:bg-blue-950/50 text-[#2563EB] dark:text-blue-400': toast.type === 'info',
            }"
          >
            <svg v-if="toast.type === 'success'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else-if="toast.type === 'error'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 7.5h.008v.008H12v-.008z" />
            </svg>
            <svg v-else-if="toast.type === 'warning'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 18.75h.008v.008H12v-.008z" />
            </svg>
            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
          </div>

          <div class="flex-1 min-w-0 space-y-0.5">
            <div v-if="toast.title" class="text-[11px] font-bold uppercase tracking-wide"
              :class="{
                'text-[#2E7D32] dark:text-emerald-400': toast.type === 'success',
                'text-[#DE1B54] dark:text-rose-400': toast.type === 'error',
                'text-[#D97706] dark:text-amber-400': toast.type === 'warning',
                'text-[#2563EB] dark:text-blue-400': toast.type === 'info',
              }">
              {{ toast.title }}
            </div>
            <p class="text-xs text-[#52443C] dark:text-[#D7C6B8] leading-snug break-words">
              {{ toast.message }}
            </p>
            <button
              v-if="toast.action"
              type="button"
              @click="handleAction(toast)"
              class="mt-1.5 inline-flex items-center space-x-1 px-2.5 py-1 bg-[#DE1B54] hover:bg-[#C51345] text-white text-[11px] font-bold rounded-lg transition cursor-pointer"
            >
              <span>{{ toast.action.label || 'View' }}</span>
              <span>&rarr;</span>
            </button>
          </div>

          <button
            type="button"
            @click="toastStore.remove(toast.id)"
            class="text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-white/5 transition cursor-pointer shrink-0"
            title="Dismiss notification"
            aria-label="Dismiss notification"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </template>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useToastStore } from '../stores/toast';
import { useCartStore } from '../stores/cart';

const toastStore = useToastStore();
const cartStore = useCartStore();
const route = useRoute();

// Hide cart-added pills whenever the customer opens the Cart Drawer or visits Cart/Checkout
watch(() => cartStore.isDrawerOpen, (open) => {
  if (open) {
    toastStore.dismissCartToasts();
  }
});

watch(() => route.path, (path) => {
  if (path === '/cart' || path === '/checkout') {
    toastStore.dismissCartToasts();
  }
});

const visibleToasts = computed(() => {
  if (cartStore.isDrawerOpen) {
    return toastStore.toasts.filter((t) => t.kind !== 'cart');
  }
  return toastStore.toasts;
});

function handleAction(toast) {
  if (toast.action && typeof toast.action.onClick === 'function') {
    toast.action.onClick();
  }
  toastStore.remove(toast.id);
}

function onImgError(e) {
  e.target.style.display = 'none';
}
</script>
