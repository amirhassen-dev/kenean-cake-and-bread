<template>
  <div class="space-y-6 max-w-5xl mx-auto font-poppins pb-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-[#1E120B] p-5 sm:p-6 rounded-2xl border border-stone-200/80 dark:border-[#382318] shadow-xs">
      <div class="space-y-1">
        <div class="flex items-center space-x-2.5">
          <span class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-[#341822] text-[#DE1B54] flex items-center justify-center text-lg font-black shadow-2xs"><SvgIcon name="bell" class="w-6 h-6 text-[#DE1B54]" /></span>
          <h2 class="font-serif font-black text-xl sm:text-2xl text-[#2A1D15] dark:text-[#FAF3EE]">
            Notifications
          </h2>
          <span
            v-if="unreadCount > 0"
            class="px-2.5 py-0.5 rounded-full text-xs font-black bg-[#DE1B54] text-white shadow-2xs"
          >
            {{ unreadCount }} new
          </span>
        </div>
        <p class="text-xs sm:text-sm text-[#786960] dark:text-[#C5B7AF]">
          {{ isBranchSeller 
            ? 'Order updates and customer requests' 
            : (isBranchManager 
                ? 'Staff reports, stock alerts, and transfers' 
                : 'System updates, branch alerts, and reports') }}
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
        <button
          v-if="pushStore.isSupported"
          type="button"
          @click="toggleStaffBrowserPush"
          :disabled="pushStore.loading"
          class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer disabled:opacity-50"
          :class="pushStore.isSubscribed
            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
            : 'bg-[#DE1B54] hover:bg-[#C51345] text-white shadow-2xs'"
        >
          <SvgIcon name="bell" class="w-3.5 h-3.5" />
          <span>{{ pushStore.loading ? 'Updating...' : (pushStore.isSubscribed ? 'Browser Push On' : 'Enable Browser Push') }}</span>
        </button>

        <button
          v-if="unreadCount > 0"
          type="button"
          @click="markAllAsRead"
          :disabled="isMarkingAll"
          class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white dark:bg-[#2A1810] text-[#DE1B54] hover:bg-rose-50 dark:hover:bg-[#381B26] border border-[#DE1B54]/30 shadow-2xs hover:shadow-xs transition-all cursor-pointer active:scale-95"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
          </svg>
          <span>{{ isMarkingAll ? 'Marking...' : 'Mark all as read' }}</span>
        </button>
      </div>
    </div>

    <!-- Category Filter Tabs -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-1 -mx-1 px-1">
      <button
        type="button"
        @click="setCategory('All')"
        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer whitespace-nowrap shrink-0 flex items-center space-x-1.5 shadow-2xs"
        :class="activeCategory === 'All'
          ? 'bg-[#DE1B54] text-white shadow-xs'
          : 'bg-white dark:bg-[#1E120B] text-stone-600 dark:text-stone-300 border border-stone-200 dark:border-[#382318] hover:bg-stone-50 dark:hover:bg-[#2A1810]'"
      >
        <span>All</span>
        <span
          class="px-1.5 py-0.2 rounded-full text-[10px]"
          :class="activeCategory === 'All' ? 'bg-white/20 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300'"
        >
          {{ notifications.length }}
        </span>
      </button>

      <button
        type="button"
        @click="setFilterOnlyUnread(!filterOnlyUnread)"
        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer whitespace-nowrap shrink-0 flex items-center space-x-1.5 shadow-2xs"
        :class="filterOnlyUnread
          ? 'bg-[#2A1D15] dark:bg-stone-700 text-white shadow-xs'
          : 'bg-white dark:bg-[#1E120B] text-stone-600 dark:text-stone-300 border border-stone-200 dark:border-[#382318] hover:bg-stone-50 dark:hover:bg-[#2A1810]'"
      >
        <span>Unread only</span>
        <span v-if="unreadCount > 0" class="w-2 h-2 rounded-full bg-[#DE1B54]"></span>
      </button>

      <button
        v-for="cat in availableCategories"
        :key="cat"
        type="button"
        @click="setCategory(cat)"
        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer whitespace-nowrap shrink-0 shadow-2xs"
        :class="activeCategory === cat
          ? 'bg-[#DE1B54] text-white shadow-xs'
          : 'bg-white dark:bg-[#1E120B] text-stone-600 dark:text-stone-300 border border-stone-200 dark:border-[#382318] hover:bg-stone-50 dark:hover:bg-[#2A1810]'"
      >
        {{ cat }}
      </button>
    </div>

    <!-- Main Notification List -->
    <div class="space-y-3">
      <!-- Loading Skeleton -->
      <div v-if="isLoading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="p-5 rounded-2xl bg-white dark:bg-[#1E120B] border border-stone-200/80 dark:border-[#382318] animate-pulse flex items-start space-x-4">
          <div class="w-10 h-10 rounded-xl bg-stone-100 dark:bg-stone-800"></div>
          <div class="flex-1 space-y-2">
            <div class="w-1/3 h-4 bg-stone-100 dark:bg-stone-800 rounded"></div>
            <div class="w-2/3 h-3 bg-stone-100 dark:bg-stone-800 rounded"></div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div
        v-else-if="displayedNotifications.length === 0"
        class="p-12 text-center rounded-2xl bg-white dark:bg-[#1E120B] border border-stone-200/80 dark:border-[#382318] shadow-xs space-y-3"
      >
        <SvgIcon name="sparkles" class="w-10 h-10 text-emerald-600 mx-auto" />
        <h3 class="font-serif font-black text-lg text-[#2A1D15] dark:text-[#FAF3EE]">
          All caught up!
        </h3>
        <p class="text-xs sm:text-sm text-[#786960] dark:text-[#C5B7AF] max-w-sm mx-auto">
          No {{ filterOnlyUnread ? 'unread' : '' }} notifications at this moment. You'll receive real-time alerts when new milestones arrive.
        </p>
      </div>

      <!-- Notification Item Cards -->
      <div
        v-for="n in paginatedNotifications"
        :key="n.notification_id"
        class="group relative bg-white dark:bg-[#1E120B] border rounded-2xl p-4 sm:p-5 shadow-xs hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4"
        :class="!n.is_read 
          ? 'border-rose-200/90 dark:border-rose-900/40 bg-gradient-to-r from-rose-50/30 via-white to-white dark:from-[#25121A]/30 dark:via-[#1E120B] dark:to-[#1E120B]' 
          : 'border-stone-200/80 dark:border-[#382318] opacity-90 hover:opacity-100'"
      >
        <!-- Left: Status Icon + Text Content -->
        <div class="flex items-start space-x-3.5 flex-1 min-w-0">
          <!-- Icon Pill -->
          <div
            class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border shadow-2xs"
            :class="getIconConfig(n).class"
          >
            <SvgIcon :name="getIconConfig(n).icon" class="w-5 h-5" />
          </div>

          <div class="space-y-1 min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
              <span
                class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider border shadow-2xs"
                :class="getCategoryBadgeClass(n.category)"
              >
                {{ n.category }}
              </span>

              <span v-if="n.branch_name" class="text-[11px] font-bold text-stone-500 dark:text-stone-400">
                • {{ n.branch_name }}
              </span>

              <span v-if="!n.is_read" class="inline-flex items-center space-x-1 text-[10px] font-bold text-[#DE1B54]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#DE1B54] animate-pulse"></span>
                <span>Unread</span>
              </span>
            </div>

            <!-- Title -->
            <h4 class="text-sm sm:text-base font-bold text-[#2A1D15] dark:text-[#FAF3EE] leading-snug">
              {{ n.title }}
            </h4>

            <!-- Message Body -->
            <p class="text-xs sm:text-sm text-[#6A5A50] dark:text-[#C5B7AF] leading-relaxed">
              {{ n.message }}
            </p>
          </div>
        </div>

        <!-- Right: Time Ago & Direct Action Buttons -->
        <div class="flex items-center justify-between sm:justify-end space-x-2.5 shrink-0 pt-2 sm:pt-0 border-t border-stone-100 dark:border-[#2A1810] sm:border-t-0 sm:ml-4">
          <span class="text-xs text-stone-400 dark:text-stone-500 font-medium whitespace-nowrap">
            {{ n.time_ago }}
          </span>

          <div class="flex items-center space-x-1.5">
            <!-- Mark Single Read Button -->
            <button
              v-if="!n.is_read"
              type="button"
              @click="markSingleAsRead(n)"
              class="p-2 text-stone-400 hover:text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 rounded-xl transition cursor-pointer"
              title="Mark as read"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
              </svg>
            </button>

            <!-- Navigate to relevant page -->
            <router-link
              v-if="getSafeLink(n)"
              :to="getSafeLink(n)"
              class="px-3.5 py-1.5 text-xs font-bold bg-[#DE1B54] hover:bg-[#C51345] text-white rounded-xl transition shadow-2xs hover:shadow-xs inline-flex items-center space-x-1 cursor-pointer active:scale-95"
            >
              <span>{{ getActionLabel(n) }}</span>
              <span>&rarr;</span>
            </router-link>
          </div>
        </div>
      </div>

      <!-- Standard Pagination Bar -->
      <PaginationBar
        v-if="displayedNotifications.length > 0"
        v-model:currentPage="currentPage"
        v-model:perPage="perPage"
        :totalItems="displayedNotifications.length"
        :perPageOptions="perPageOptions"
        itemName="notifications"
        itemNameAm="ማሳወቂያዎች"
        class="pt-3"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { usePushStore } from '../../stores/push';
import api from '../../api';

const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const toastStore = useToastStore();
const pushStore = usePushStore();

const toggleStaffBrowserPush = async () => {
  const res = pushStore.isSubscribed
    ? await pushStore.unsubscribe()
    : await pushStore.subscribe();
  if (res.success) {
    toastStore.success(res.message);
  } else if (res.message) {
    toastStore.error(res.message);
  }
};

const activeCategory = ref('All');
const filterOnlyUnread = ref(false);
const unreadCount = ref(0);
const notifications = ref([]);
const isLoading = ref(true);
const isMarkingAll = ref(false);

const isSuperAdmin = computed(() => authStore.user?.role === 'Super Admin');
const isBranchManager = computed(() => ['Main Branch Manager', 'Branch Manager', 'Branch Admin'].includes(authStore.user?.role));
const isBranchSeller = computed(() => {
  const role = authStore.user?.role;
  return ['Branch Seller', 'Branch Seller / Cashier', 'Cashier', 'Branch Staff', 'Servant', 'Delivery Staff'].includes(role);
});

const availableCategories = computed(() => {
  if (isSuperAdmin.value) {
    return ['Stock', 'Transfers', 'System'];
  }
  if (isBranchManager.value) {
    return ['Reports', 'Stock', 'Transfers'];
  }
  if (isBranchSeller.value) {
    return ['Orders', 'Custom Cakes', 'Reports'];
  }
  return ['All'];
});

const displayedNotifications = computed(() => {
  let list = notifications.value;
  if (filterOnlyUnread.value) {
    list = list.filter((n) => !n.is_read);
  }
  return list;
});

const {
  paginatedItems: paginatedNotifications,
  currentPage,
  perPage,
  perPageOptions,
} = usePagination(displayedNotifications, 10, {
  watchFilters: [activeCategory, filterOnlyUnread],
});

const loadNotifications = async (isBackground = false) => {
  if (!isBackground) {
    isLoading.value = true;
  }
  try {
    const config = {
      params: { category: activeCategory.value },
    };
    if (isBackground) {
      config.headers = { 'X-Background-Poll': '1' };
    }
    const res = await api.get('/admin/notifications', config);
    notifications.value = res.data.notifications || [];
    unreadCount.value = res.data.unread_count || 0;
  } catch (err) {
    console.error('Failed to load notifications', err);
  } finally {
    if (!isBackground) {
      isLoading.value = false;
    }
  }
};

const setCategory = (cat) => {
  activeCategory.value = cat;
  loadNotifications();
};

const setFilterOnlyUnread = (val) => {
  filterOnlyUnread.value = val;
};

const markAllAsRead = async () => {
  isMarkingAll.value = true;
  try {
    await api.post('/admin/notifications/mark-read');
    notifications.value.forEach((n) => (n.is_read = true));
    unreadCount.value = 0;
    toastStore.success('All notifications marked as read');
  } catch (err) {
    console.error(err);
    toastStore.error('Could not mark all as read');
  } finally {
    isMarkingAll.value = false;
  }
};

const markSingleAsRead = async (notification) => {
  try {
    await api.patch(`/admin/notifications/${notification.notification_id}/read`);
    notification.is_read = true;
    if (unreadCount.value > 0) unreadCount.value--;
  } catch (err) {
    console.error(err);
  }
};

const getIconConfig = (n) => {
  const text = `${n.title} ${n.message}`.toLowerCase();
  if (n.category === 'Price Update' || text.includes('price')) {
    return {
      icon: 'tag',
      class: 'bg-[#F3E9DC] text-[#553B2D] border-[#D9C4AF] dark:bg-[#2E1D14] dark:text-[#EBD9C5] dark:border-[#553B2D]',
    };
  }
  if (text.includes('preparing') || text.includes('kitchen') || text.includes('baking')) {
    return {
      icon: 'chef',
      class: 'bg-[#F3E9DC] text-[#553B2D] border-[#D9C4AF] dark:bg-[#2E1D14] dark:text-[#EBD9C5] dark:border-[#553B2D]',
    };
  }
  if (n.category === 'Transfers' || text.includes('out for delivery') || text.includes('driver') || text.includes('dispatch') || text.includes('transfer')) {
    return {
      icon: 'truck',
      class: 'bg-[#F3E9DC] text-[#553B2D] border-[#D9C4AF] dark:bg-[#2E1D14] dark:text-[#EBD9C5] dark:border-[#553B2D]',
    };
  }
  if (n.category === 'Custom Cakes' || text.includes('custom') || text.includes('cake')) {
    return {
      icon: 'cake',
      class: 'bg-[#FDF2F5] text-[#DE1B54] border-[#F5C6D4] dark:bg-[#3D1220] dark:text-[#FDB4C6] dark:border-[#7A1F39]',
    };
  }
  if (n.category === 'Reports' || text.includes('report')) {
    return {
      icon: 'clipboard-list',
      class: 'bg-[#F6EFE6] text-[#5C4B3F] border-[#E2D5C5] dark:bg-[#261912] dark:text-[#D7C6B8] dark:border-[#432C20]',
    };
  }
  if (n.category === 'Orders' || text.includes('ready') || text.includes('pickup') || text.includes('order')) {
    return {
      icon: 'shopping-bag',
      class: 'bg-[#EEF6F1] text-[#2C6343] border-[#C5DFCF] dark:bg-[#13281C] dark:text-[#8FD4AC] dark:border-[#254D34]',
    };
  }
  if (n.category === 'Stock' || text.includes('stock') || text.includes('inventory')) {
    return {
      icon: 'package',
      class: 'bg-[#F3E9DC] text-[#553B2D] border-[#D9C4AF] dark:bg-[#2E1D14] dark:text-[#EBD9C5] dark:border-[#553B2D]',
    };
  }
  return {
    icon: 'bell',
    class: 'bg-[#F3E9DC] text-[#553B2D] border-[#D9C4AF] dark:bg-[#2E1D14] dark:text-[#EBD9C5] dark:border-[#553B2D]',
  };
};

const getCategoryBadgeClass = (category) => {
  switch (category) {
    case 'Orders':
    case 'Stock':
    case 'Transfers':
      return 'dash-badge-preparing';
    case 'Custom Cakes':
      return 'dash-badge-danger';
    case 'Reports':
    default:
      return 'dash-badge-pending';
  }
};

const getActionLabel = (n) => {
  const text = `${n.title} ${n.message}`.toLowerCase();
  if (text.includes('custom') || n.category === 'Custom Cakes') return 'View Cake';
  if (text.includes('report') || n.category === 'Reports') return 'Review Report';
  if (n.category === 'Stock' || text.includes('stock')) return 'View Inventory';
  if (n.category === 'Transfers' || text.includes('transfer')) return 'View Transfer';
  return 'View Details';
};

const getSafeLink = (n) => {
  if (!n || !n.link) return null;
  // If Super Admin, block order/custom-order/payment links to maintain strict role separation
  if (isSuperAdmin.value && (n.link.startsWith('/admin/orders') || n.link.startsWith('/admin/custom-cakes') || n.link.startsWith('/admin/payments'))) {
    return null;
  }
  return n.link;
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  loadNotifications();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('notification', () => loadNotifications()),
    realtimeStore.on('*', () => loadNotifications()),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadNotifications(true);
    }
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
