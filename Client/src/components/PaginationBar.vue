<template>
  <div
    class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4 py-3.5 px-3 sm:px-4 bg-white dark:bg-[#1E120B] rounded-2xl border border-[#EFE8E1] dark:border-[#382318] shadow-2xs font-sans text-xs select-none"
  >
    <!-- Left: Showing records count & Rows Per Page Selector -->
    <div class="flex flex-wrap items-center justify-between sm:justify-start gap-3 w-full sm:w-auto text-[#6E5D53] dark:text-[#C5B7AF]">
      <!-- Showing X-Y of Z records -->
      <div class="font-medium">
        <span>{{ localeStore.isAmharic ? 'የሚታዩት ' : 'Showing ' }}</span>
        <strong class="font-bold text-[#2A1810] dark:text-[#FAF3EE] font-mono">
          {{ totalItems === 0 ? 0 : startIndex }}–{{ endIndex }}
        </strong>
        <span>{{ localeStore.isAmharic ? ' ከ ' : ' of ' }}</span>
        <strong class="font-bold text-[#2A1810] dark:text-[#FAF3EE] font-mono">
          {{ totalItems }}
        </strong>
        <span class="ml-1">{{ displayItemName }}</span>
      </div>

      <!-- Separator (Desktop) -->
      <span class="hidden sm:inline text-gray-300 dark:text-gray-700">|</span>

      <!-- Rows Per Page Selector (10 or 15) -->
      <div class="flex items-center space-x-1.5">
        <label class="text-[11px] font-semibold text-[#8C7A70] dark:text-[#9E8E84]">
          {{ localeStore.isAmharic ? 'በአንድ ገጽ:' : 'Per page:' }}
        </label>
        <select
          :value="perPage"
          @change="changePerPage($event.target.value)"
          class="bg-[#FAF7F5] dark:bg-[#2A1810] border border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] font-bold text-xs rounded-xl px-2.5 py-1 focus:outline-none focus:border-[#DE1B54] transition cursor-pointer shadow-2xs"
        >
          <option v-for="opt in perPageOptions" :key="opt" :value="opt">
            {{ opt }}
          </option>
        </select>
      </div>
    </div>

    <!-- Right: Page Controls (First, Prev, Numbers, Next, Last) -->
    <div
      v-if="totalItems > 0"
      class="flex items-center space-x-1 sm:space-x-1.5 w-full sm:w-auto justify-center sm:justify-end overflow-x-auto pb-0.5"
    >
      <!-- First Page << -->
      <button
        v-if="totalPages > 4"
        type="button"
        @click="goToPage(1)"
        :disabled="currentPage === 1 || loading"
        class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl font-bold transition flex items-center justify-center cursor-pointer border shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
        :class="currentPage === 1
          ? 'bg-gray-100 dark:bg-stone-800 border-gray-200 dark:border-stone-700 text-gray-400'
          : 'bg-[#FAF7F5] dark:bg-[#2A1810] border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] hover:bg-rose-50 hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
        title="First Page"
        aria-label="First Page"
      >
        <span>&laquo;</span>
      </button>

      <!-- Previous Page < -->
      <button
        type="button"
        @click="goToPage(currentPage - 1)"
        :disabled="currentPage <= 1 || loading"
        class="px-2.5 sm:px-3 h-7 sm:h-8 rounded-xl font-bold transition flex items-center space-x-1 cursor-pointer border shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
        :class="currentPage <= 1
          ? 'bg-gray-100 dark:bg-stone-800 border-gray-200 dark:border-stone-700 text-gray-400'
          : 'bg-[#FAF7F5] dark:bg-[#2A1810] border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] hover:bg-rose-50 hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
        title="Previous Page"
        aria-label="Previous Page"
      >
        <span>&lsaquo;</span>
        <span class="hidden md:inline text-[11px] font-semibold">{{ localeStore.isAmharic ? 'ቀደምት' : 'Prev' }}</span>
      </button>

      <!-- Page Number Buttons (with smart ellipsis ...) -->
      <template v-for="(p, idx) in visiblePages" :key="`page-${p}-${idx}`">
        <span
          v-if="p === '...'"
          class="w-6 sm:w-7 text-center text-[#8C7A70] dark:text-[#9E8E84] font-bold select-none"
        >
          &hellip;
        </span>
        <button
          v-else
          type="button"
          @click="goToPage(p)"
          :disabled="loading"
          class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl font-bold font-mono transition flex items-center justify-center cursor-pointer shadow-2xs"
          :class="currentPage === p
            ? 'bg-[#DE1B54] text-white shadow-xs font-black'
            : 'bg-[#FAF7F5] dark:bg-[#2A1810] border border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] hover:bg-rose-50 hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
          :aria-current="currentPage === p ? 'page' : undefined"
        >
          {{ p }}
        </button>
      </template>

      <!-- Next Page > -->
      <button
        type="button"
        @click="goToPage(currentPage + 1)"
        :disabled="currentPage >= totalPages || loading"
        class="px-2.5 sm:px-3 h-7 sm:h-8 rounded-xl font-bold transition flex items-center space-x-1 cursor-pointer border shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
        :class="currentPage >= totalPages
          ? 'bg-gray-100 dark:bg-stone-800 border-gray-200 dark:border-stone-700 text-gray-400'
          : 'bg-[#FAF7F5] dark:bg-[#2A1810] border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] hover:bg-rose-50 hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
        title="Next Page"
        aria-label="Next Page"
      >
        <span class="hidden md:inline text-[11px] font-semibold">{{ localeStore.isAmharic ? 'ቀጣይ' : 'Next' }}</span>
        <span>&rsaquo;</span>
      </button>

      <!-- Last Page >> -->
      <button
        v-if="totalPages > 4"
        type="button"
        @click="goToPage(totalPages)"
        :disabled="currentPage === totalPages || loading"
        class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl font-bold transition flex items-center justify-center cursor-pointer border shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
        :class="currentPage === totalPages
          ? 'bg-gray-100 dark:bg-stone-800 border-gray-200 dark:border-stone-700 text-gray-400'
          : 'bg-[#FAF7F5] dark:bg-[#2A1810] border-[#E2D8CC] dark:border-[#382318] text-[#2A1810] dark:text-[#FAF3EE] hover:bg-rose-50 hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
        title="Last Page"
        aria-label="Last Page"
      >
        <span>&raquo;</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useLocaleStore } from '../stores/locale';

const localeStore = useLocaleStore();

const props = defineProps({
  currentPage: {
    type: Number,
    default: 1,
  },
  totalItems: {
    type: Number,
    required: true,
  },
  perPage: {
    type: Number,
    default: 10,
  },
  perPageOptions: {
    type: Array,
    default: () => [10, 15, 25, 50],
  },
  itemName: {
    type: String,
    default: 'records',
  },
  itemNameAm: {
    type: String,
    default: 'መዝገቦች',
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  'update:currentPage',
  'update:perPage',
  'pageChange',
  'perPageChange',
]);

const totalPages = computed(() => {
  return Math.max(1, Math.ceil(props.totalItems / props.perPage));
});

const startIndex = computed(() => {
  if (props.totalItems === 0) return 0;
  return (props.currentPage - 1) * props.perPage + 1;
});

const endIndex = computed(() => {
  return Math.min(props.currentPage * props.perPage, props.totalItems);
});

const displayItemName = computed(() => {
  if (localeStore.isAmharic) {
    return props.itemNameAm || props.itemName;
  }
  return props.itemName;
});

// Smart page window generator
const visiblePages = computed(() => {
  const total = totalPages.value;
  const current = props.currentPage;

  if (total <= 6) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  const pages = [];
  pages.push(1);

  if (current > 3) {
    pages.push('...');
  }

  const start = Math.max(2, current - 1);
  const end = Math.min(total - 1, current + 1);

  for (let i = start; i <= end; i++) {
    pages.push(i);
  }

  if (current < total - 2) {
    pages.push('...');
  }

  pages.push(total);
  return pages;
});

function goToPage(page) {
  const target = Math.max(1, Math.min(page, totalPages.value));
  if (target !== props.currentPage) {
    emit('update:currentPage', target);
    emit('pageChange', target);
  }
}

function changePerPage(val) {
  const size = Number(val);
  emit('update:perPage', size);
  emit('update:currentPage', 1);
  emit('perPageChange', size);
  emit('pageChange', 1);
}
</script>
