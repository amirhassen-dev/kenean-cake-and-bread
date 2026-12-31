import { ref, computed, watch, isRef } from 'vue';

/**
 * Reusable Vue 3 pagination composable.
 *
 * @param {import('vue').Ref<Array>|import('vue').ComputedRef<Array>} items - Array of records to paginate
 * @param {number} defaultPerPage - Default items per page (10 or 15)
 * @param {Object} options - Additional options:
 *   - watchFilters: Array of refs to watch that automatically reset page to 1
 *   - perPageOptions: Array of choices, defaults to [10, 15]
 */
export function usePagination(items, defaultPerPage = 10, options = {}) {
  const currentPage = ref(1);
  const perPage = ref(defaultPerPage);
  const perPageOptions = options.perPageOptions || [10, 15, 25, 50];

  const getItemsArray = () => {
    const val = isRef(items) ? items.value : items;
    return Array.isArray(val) ? val : [];
  };

  const totalItems = computed(() => {
    return getItemsArray().length;
  });

  const totalPages = computed(() => {
    return Math.max(1, Math.ceil(totalItems.value / perPage.value));
  });

  const paginatedItems = computed(() => {
    const arr = getItemsArray();
    const start = (currentPage.value - 1) * perPage.value;
    return arr.slice(start, start + perPage.value);
  });

  const startIndex = computed(() => {
    if (totalItems.value === 0) return 0;
    return (currentPage.value - 1) * perPage.value + 1;
  });

  const endIndex = computed(() => {
    return Math.min(currentPage.value * perPage.value, totalItems.value);
  });

  const resetPage = () => {
    currentPage.value = 1;
  };

  const setPage = (p) => {
    const target = Math.max(1, Math.min(Number(p), totalPages.value));
    currentPage.value = target;
  };

  const setPerPage = (val) => {
    perPage.value = Number(val);
    currentPage.value = 1;
  };

  // Prevent currentPage being out-of-bounds if filtered data shrinks
  watch(totalPages, (newTotal) => {
    if (currentPage.value > newTotal) {
      currentPage.value = Math.max(1, newTotal);
    }
  });

  // Watch filter dependencies to reset to page 1 automatically
  if (options.watchFilters && Array.isArray(options.watchFilters)) {
    options.watchFilters.forEach((filterRef) => {
      if (isRef(filterRef)) {
        watch(filterRef, () => {
          resetPage();
        }, { deep: true });
      }
    });
  }

  return {
    currentPage,
    perPage,
    perPageOptions,
    totalItems,
    totalPages,
    paginatedItems,
    startIndex,
    endIndex,
    resetPage,
    setPage,
    setPerPage,
  };
}
