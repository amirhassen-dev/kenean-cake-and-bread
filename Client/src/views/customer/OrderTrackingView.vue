<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-8 sm:py-12 space-y-8">

      <!-- Clean Editorial Header -->
      <div class="text-center space-y-3 max-w-xl mx-auto">
        <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white dark:bg-[#221610] text-[#DE1B54] border border-[#E6DED3] dark:border-[#382318] text-xs font-semibold rounded-full">
          <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
          <span>{{ localeStore.t('realtime_tracking_badge') }}</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight">
          {{ localeStore.t('tracking_title') }}
        </h1>
        <p class="text-sm sm:text-base text-[#786B60] dark:text-[#C5B7AF]">
          {{ localeStore.t('tracking_hero_desc') }}
        </p>
      </div>

      <!-- Clean Search Box -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 bg-white dark:bg-[#1E120B] p-3 rounded-2xl border border-[#E6DED3] dark:border-[#382318] shadow-2xs max-w-xl mx-auto">
        <div class="flex-1 flex items-center px-3.5 py-2.5 bg-[#FAF7F3] dark:bg-[#241710] rounded-xl border border-[#E6DED3] dark:border-[#382318] min-h-[44px]">
          <span class="text-sm mr-2 text-[#786B60] font-mono font-bold">#</span>
          <input
            v-model="searchNumber"
            type="text"
            placeholder="Order # (e.g. ORD-1001)"
            @keyup.enter="searchOrder"
            class="w-full text-sm font-mono font-bold text-[#29231F] dark:text-[#FAF3EE] focus:outline-none uppercase bg-transparent"
          />
        </div>
        <div class="flex-1 flex items-center px-3.5 py-2.5 bg-[#FAF7F3] dark:bg-[#241710] rounded-xl border border-[#E6DED3] dark:border-[#382318] min-h-[44px]">
          <SvgIcon name="smartphone" class="w-4 h-4 mr-2 text-[#786B60]" />
          <input
            v-model="searchContact"
            type="text"
            :placeholder="localeStore.isAmharic ? 'ስልክ ወይም ኢሜይል' : 'Phone or Email'"
            @keyup.enter="searchOrder"
            class="w-full text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none bg-transparent"
          />
        </div>
        <button
          type="button"
          @click="searchOrder"
          :disabled="isSearching"
          class="px-6 py-2.5 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-sm font-bold rounded-xl transition cursor-pointer shrink-0"
        >
          {{ isSearching ? localeStore.t('tracking_btn_loading') : localeStore.t('track_now_btn') }}
        </button>
      </div>

      <!-- Loaded Tracking Card -->
      <div v-if="order" class="bg-white dark:bg-[#1E120B] p-6 sm:p-8 rounded-3xl border border-[#E6DED3] dark:border-[#382318] shadow-2xs space-y-6 max-w-3xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
          <div>
            <span class="text-sm font-mono font-bold text-[#DE1B54]">#{{ order.order_number }}</span>
            <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
              {{ localeStore.t('fulfilling_branch_label') }} {{ localeStore.tBranch(order.branch?.branch_name || 'Main Branch - Dessie Piazza') }}
            </h2>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
              {{ order.fulfillment_method === 'Delivery' ? localeStore.t('doorstep_deliv_label') : localeStore.t('instore_pickup_label') }}
              &middot; {{ formatDate(order.placed_at || order.created_at) }}
            </p>
          </div>

          <span
            class="px-4 py-1.5 text-sm font-bold rounded-full capitalize self-start sm:self-auto"
            :class="statusBadgeClass(order.order_status)"
          >
            {{ order.order_status }}
          </span>
        </div>

        <!-- Clean Stepper Timeline -->
        <div class="py-4 px-1">
          <div class="flex items-start justify-between relative gap-2">
            <div class="absolute top-4 left-6 right-6 h-0.5 bg-[#E6DED3] dark:bg-[#382318] z-0"></div>

            <div v-for="(step, i) in steps" :key="step.key" class="relative z-10 flex flex-col items-center flex-1">
              <div
                class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition"
                :class="isStepComplete(step.key)
                  ? 'bg-[#387A54] text-white'
                  : (isCurrentStep(step.key) ? 'bg-[#DE1B54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#786B60] dark:text-[#C5B7AF] border border-[#E6DED3] dark:border-[#382318]')"
              >
                <SvgIcon v-if="isStepComplete(step.key)" name="check" class="w-4 h-4 text-white" />
                <span v-else>{{ i + 1 }}</span>
              </div>
              <span
                class="text-xs mt-2 font-semibold text-center leading-snug"
                :class="isCurrentStep(step.key) ? 'text-[#DE1B54] font-bold' : (isStepComplete(step.key) ? 'text-[#387A54] dark:text-emerald-400' : 'text-[#786B60] dark:text-[#C5B7AF]')"
              >
                {{ step.label }}
              </span>
            </div>
          </div>
        </div>

        <!-- Dessie Branch Contact Strip -->
        <div class="p-4 bg-[#F8F3EA] dark:bg-[#241710] rounded-2xl border border-[#E6DED3] dark:border-[#382318] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
          <div>
            <div class="font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.tBranch(order.branch?.branch_name || 'Main Branch - Dessie Piazza') }}
            </div>
            <div class="text-[#786B60] dark:text-[#C5B7AF] text-xs sm:text-sm">
              {{ order.branch?.address || 'Piazza Commercial Center, Dessie' }} &middot; {{ order.branch?.phone || '+251 91 122 3344' }}
            </div>
          </div>
          <a
            :href="`tel:${order.branch?.phone || '+251911223344'}`"
            class="px-4 py-2 bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE] font-semibold text-sm rounded-full transition text-center shrink-0"
          >
            {{ localeStore.t('call_bakery_btn') }}
          </a>
        </div>

        <!-- Items Breakdown -->
        <div class="border-t border-[#EFE6DA] dark:border-[#382318] pt-4 space-y-2.5 text-sm">
          <div class="text-xs font-semibold uppercase tracking-wider text-[#786B60] dark:text-[#C5B7AF]">
            {{ localeStore.t('bakes_in_order') }}
          </div>
          <div class="divide-y divide-[#EFE6DA] dark:divide-[#382318]">
            <div v-for="item in (order.items || [])" :key="item.order_item_id || item.product_name" class="py-2.5 flex justify-between">
              <span class="font-medium text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.tProduct(item.product_name || item.product?.product_name) }} &times; {{ item.quantity }}
              </span>
              <span class="font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.formatPrice(item.subtotal || item.unit_price * item.quantity) }}
              </span>
            </div>
          </div>

          <div v-if="Number(order.delivery_fee) > 0" class="flex justify-between text-[#786B60] dark:text-[#C5B7AF] pt-1">
            <span>{{ localeStore.t('delivery_fee') }}</span>
            <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.formatPrice(order.delivery_fee) }}</span>
          </div>

          <div class="flex justify-between items-baseline border-t border-[#EFE6DA] dark:border-[#382318] pt-3">
            <span class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('total_amount') }}</span>
            <span class="text-xl font-heading font-bold text-[#DE1B54]">{{ localeStore.formatPrice(order.total_amount) }}</span>
          </div>
        </div>

        <!-- Actions -->
        <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-[#EFE6DA] dark:border-[#382318]">
          <router-link :to="`/orders/${order.order_number}`" class="text-sm font-bold text-[#DE1B54] hover:underline">
            {{ localeStore.isAmharic ? 'ሙሉ ደረሰኝ ይመልከቱ →' : 'View Full Receipt →' }}
          </router-link>

          <router-link to="/shop" class="px-5 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full transition">
            {{ localeStore.isAmharic ? 'ተጨማሪ ኬኮች ይዘዙ' : 'Order More' }}
          </router-link>
        </div>
      </div>

      <!-- Empty / Initial State -->
      <div v-else class="text-center py-14 px-6 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] max-w-lg mx-auto space-y-2.5">
        <SvgIcon name="search" class="w-9 h-9 mx-auto text-[#786B60]" />
        <h3 class="font-heading font-bold text-xl text-[#29231F] dark:text-[#FAF3EE]">
          {{ hasSearched ? localeStore.t('order_not_found_title') : localeStore.t('tracking_title') }}
        </h3>
        <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
          {{ hasSearched ? localeStore.t('order_not_found_desc') : localeStore.t('tracking_hero_desc') }}
        </p>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import api from '../../api';

const route = useRoute();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();
const localeStore = useLocaleStore();

const searchNumber = ref(route.query.order || '');
const searchContact = ref(route.query.contact || route.query.phone || route.query.email || '');
const order = ref(null);
const isSearching = ref(false);
const hasSearched = ref(false);

const steps = computed(() => [
  { key: 'Pending', label: localeStore.isAmharic ? 'ተቀብለናል' : 'Placed' },
  { key: 'Confirmed', label: localeStore.isAmharic ? 'ተረጋግጧል' : 'Confirmed' },
  { key: 'Preparing', label: localeStore.isAmharic ? 'በዝግጅት' : 'Baking' },
  { key: 'Ready', label: localeStore.isAmharic ? 'ዝግጁ' : 'Ready' },
  { key: 'Completed', label: localeStore.isAmharic ? 'ተጠናቋል' : 'Completed' },
]);

function formatDate(d) {
  if (!d) return 'Today';
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function statusBadgeClass(status) {
  const s = (status || '').toLowerCase();
  switch (s) {
    case 'pending':
      return 'bg-[#F8F3EA] text-[#553B2D] border border-[#DFD1C0] dark:bg-[#241710] dark:text-[#E8D8C4]';
    case 'confirmed':
      return 'bg-[#FFF5F7] text-[#DE1B54] border border-[#F5C6D4] dark:bg-[#341822] dark:border-[#58263A]';
    case 'preparing':
      return 'bg-[#F3ECE1] text-[#553B2D] border border-[#DFD1C0] dark:bg-[#2A1B13] dark:text-[#E8D8C4]';
    case 'ready':
    case 'ready_for_pickup':
    case 'out_for_delivery':
    case 'completed':
      return 'bg-[#EEF6F1] text-[#387A54] border border-[#C5DFCF] dark:bg-emerald-950/50 dark:text-emerald-400';
    case 'cancelled':
    case 'rejected':
      return 'bg-[#FAF0F0] text-[#DE1B54] border border-[#E8C4C4] dark:bg-rose-950/40 dark:text-rose-300';
    default:
      return 'bg-[#F8F3EA] text-[#29231F] border border-[#E6DED3]';
  }
}

function getStepIndex(key) {
  const k = (key || '').toLowerCase();
  const map = {
    pending: 0,
    confirmed: 1,
    approved: 1,
    preparing: 2,
    'in kitchen': 2,
    ready: 3,
    ready_for_pickup: 3,
    'out for delivery': 3,
    out_for_delivery: 3,
    completed: 4,
  };
  return map[k] ?? 0;
}

function isStepComplete(key) {
  const currentIdx = getStepIndex(order.value?.status || order.value?.order_status);
  const stepIdx = getStepIndex(key);
  return currentIdx > stepIdx;
}

function isCurrentStep(key) {
  const currentIdx = getStepIndex(order.value?.status || order.value?.order_status);
  const stepIdx = getStepIndex(key);
  return currentIdx === stepIdx;
}

async function searchOrder() {
  if (!searchNumber.value.trim()) {
    toast.error('Please enter an order number.');
    return;
  }
  if (!searchContact.value.trim()) {
    toast.error('Please enter the phone number or email used at checkout.');
    return;
  }

  isSearching.value = true;
  hasSearched.value = true;
  try {
    const res = await api.post('/orders/track', {
      order_number: searchNumber.value.trim(),
      contact: searchContact.value.trim(),
    });
    order.value = res.data;
    order.value.order_status = res.data.status_label || res.data.status;
    toast.success(`Loaded order #${order.value.order_number}`);
  } catch (err) {
    order.value = null;
    toast.error(err.response?.data?.message || 'Order not found. Please verify your order number and phone or email.');
  } finally {
    isSearching.value = false;
  }
}

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  if (searchNumber.value && searchContact.value) {
    searchOrder();
  }

  realtimeUnsubs = [
    realtimeStore.on('order', () => {
      if (order.value && searchNumber.value && searchContact.value) searchOrder();
    }),
    realtimeStore.on('payment', () => {
      if (order.value && searchNumber.value && searchContact.value) searchOrder();
    }),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden && order.value && searchNumber.value && searchContact.value) {
      searchOrder();
    }
  }, 7000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
