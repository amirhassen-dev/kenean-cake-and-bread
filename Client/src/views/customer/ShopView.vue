<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-6 sm:py-8 space-y-6">

      <!-- 1. CLEAN EDITORIAL SHOP HEADER + QUICK CATEGORY CHIPS -->
      <div class="border-b border-[#E6DED3] dark:border-[#382318] pb-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div class="space-y-1">
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight">
              {{ activePageTitle }}
            </h1>
            <p class="text-sm sm:text-base text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic
                ? 'በደሴ ቅርንጫፎቻችን በየቀኑ ትኩስ የሚጋገሩ ኬኮች፣ ዳቦዎች እና ፓስትሪዎች።'
                : 'Freshly baked cakes, sourdough breads, and ye’tsom pastries across Dessie.' }}
            </p>
          </div>

          <!-- Active Dessie Branch Switcher Pill -->
          <button
            type="button"
            @click="branchStore.openPicker()"
            class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-2 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4] hover:border-[#DE1B54] transition cursor-pointer shadow-2xs shrink-0"
          >
            <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
            <span>{{ branchStore.isAllBranches ? (localeStore.isAmharic ? 'ሁሉም የደሴ ቅርንጫፎች' : 'All Dessie Branches') : localeStore.tBranch(branchStore.currentBranchName) }}</span>
            <span class="text-[#DE1B54] font-bold">{{ localeStore.isAmharic ? 'ቀይር' : 'Change' }}</span>
          </button>
        </div>

        <!-- Quick Category Pills -->
        <div class="flex flex-wrap items-center gap-2">
          <button
            type="button"
            @click="clearCategorySelection"
            class="px-4 py-1.5 rounded-full text-sm font-semibold border transition cursor-pointer"
            :class="selectedCategories.length === 0 && !fastingOnly
              ? 'bg-[#29231F] dark:bg-[#DE1B54] text-white border-transparent'
              : 'bg-white dark:bg-[#221610] text-[#553B2D] dark:text-[#E8D8C4] border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]'"
          >
            {{ localeStore.t('all_categories') }}
          </button>

          <button
            v-for="cat in liveCategories"
            :key="cat.category_id || cat.category_name"
            type="button"
            @click="selectSingleCategory(cat.category_name)"
            class="px-4 py-1.5 rounded-full text-sm font-semibold border transition cursor-pointer"
            :class="isCategoryChecked(cat.category_name) && selectedCategories.length === 1 && !fastingOnly
              ? 'bg-[#DE1B54] text-white border-transparent'
              : 'bg-white dark:bg-[#221610] text-[#553B2D] dark:text-[#E8D8C4] border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]'"
          >
            {{ cat.category_name }}
          </button>

          <button
            type="button"
            @click="fastingOnly = !fastingOnly; onFilterChange()"
            class="px-4 py-1.5 rounded-full text-sm font-semibold border transition cursor-pointer inline-flex items-center gap-1.5"
            :class="fastingOnly
              ? 'bg-[#387A54] text-white border-transparent'
              : 'bg-white dark:bg-[#221610] text-[#387A54] dark:text-emerald-400 border-[#C5DFCF] dark:border-emerald-900 hover:border-[#387A54]'"
          >
            <SvgIcon name="leaf" class="w-3.5 h-3.5" />
            <span>{{ localeStore.isAmharic ? 'የጾም (ጾም)' : "Ye'Tsom Fasting" }}</span>
          </button>
        </div>
      </div>

      <!-- Mobile Filter Trigger Bar -->
      <div class="lg:hidden sticky top-16 z-30">
        <div class="bg-white/95 dark:bg-[#1E120B]/95 backdrop-blur-md p-2.5 rounded-2xl border border-[#E6DED3] dark:border-[#382318] shadow-xs flex items-center justify-between gap-2.5">
          <button
            @click="mobileFiltersOpen = true"
            type="button"
            class="flex-1 min-h-[42px] py-2 px-3.5 bg-[#F8F3EA] dark:bg-[#241710] rounded-xl text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] flex items-center justify-between cursor-pointer border border-[#E6DED3] dark:border-[#382318]"
          >
            <span class="flex items-center gap-2">
              <SvgIcon name="sliders" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.isAmharic ? 'ማጣሪያዎች' : 'Filters' }}</span>
              <span
                v-if="activeFilterCount > 0"
                class="w-5 h-5 rounded-full bg-[#DE1B54] text-white text-xs flex items-center justify-center font-bold"
              >
                {{ activeFilterCount }}
              </span>
            </span>
            <span class="text-xs text-[#DE1B54] font-bold">→</span>
          </button>

          <select
            v-model="sortBy"
            @change="onFilterChange"
            class="bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3 py-2 text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[42px] cursor-pointer"
          >
            <option value="popular">{{ localeStore.isAmharic ? 'ተወዳጅ' : 'Popular' }}</option>
            <option value="price_low">{{ localeStore.isAmharic ? 'ዋጋ: ከዝቅተኛ' : 'Price: Low' }}</option>
            <option value="price_high">{{ localeStore.isAmharic ? 'ዋጋ: ከከፍተኛ' : 'Price: High' }}</option>
            <option value="name">{{ localeStore.isAmharic ? 'ስም ሀ–ፐ' : 'Name A–Z' }}</option>
          </select>
        </div>
      </div>

      <!-- Mobile Filter Slide-over Drawer -->
      <Teleport to="body">
        <div
          v-if="mobileFiltersOpen"
          class="fixed inset-0 z-50 flex lg:hidden"
          role="dialog"
          aria-modal="true"
        >
          <div @click="mobileFiltersOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-xs"></div>

          <div class="relative ml-auto w-full max-w-xs sm:max-w-sm bg-white dark:bg-[#1E120B] text-[#29231F] dark:text-[#FAF3EE] h-full shadow-2xl flex flex-col z-10 overflow-hidden">
            <div class="p-4 border-b border-[#E6DED3] dark:border-[#382318] flex items-center justify-between shrink-0">
              <div class="flex items-center gap-2 text-base font-heading font-bold">
                <SvgIcon name="sliders" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ localeStore.isAmharic ? 'ማጣሪያዎች እና ፍለጋ' : 'Filters & Search' }}</span>
              </div>
              <button type="button" @click="mobileFiltersOpen = false" class="p-1.5 rounded-lg text-[#786B60] hover:text-[#29231F] cursor-pointer">
                <SvgIcon name="x" class="w-4 h-4" />
              </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 space-y-6">
              <div class="relative">
                <input
                  v-model="searchQuery"
                  @input="onSearchInput"
                  type="text"
                  :placeholder="localeStore.t('search_placeholder')"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl py-2.5 pl-3.5 pr-8 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[42px]"
                />
                <button v-if="searchQuery" type="button" @click="clearSearch" class="absolute right-2.5 top-3 text-[#786B60] cursor-pointer">
                  <SvgIcon name="x" class="w-3.5 h-3.5" />
                </button>
              </div>

              <label class="flex items-center justify-between p-3 rounded-xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] cursor-pointer">
                <span class="text-sm font-semibold">{{ localeStore.isAmharic ? 'በክምችት ያሉ ብቻ' : 'In-Stock Items Only' }}</span>
                <input type="checkbox" v-model="inStockOnly" @change="onFilterChange" class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4" />
              </label>

              <div class="space-y-3">
                <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('categories_label') }}</div>
                <div class="space-y-2.5 text-sm">
                  <label class="flex items-center justify-between cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="checkbox" :checked="selectedCategories.length === 0 && !fastingOnly" @change="clearCategorySelection" class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4" />
                      <span :class="selectedCategories.length === 0 && !fastingOnly ? 'font-bold text-[#DE1B54]' : ''">{{ localeStore.t('all_categories') }}</span>
                    </span>
                    <span class="text-xs text-[#786B60]">{{ allProducts.length }}</span>
                  </label>

                  <label v-for="cat in liveCategories" :key="cat.category_id || cat.category_name" class="flex items-center justify-between cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="checkbox" :checked="isCategoryChecked(cat.category_name)" @change="toggleCategoryCheckbox(cat.category_name)" class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4" />
                      <span :class="isCategoryChecked(cat.category_name) ? 'font-bold text-[#DE1B54]' : ''">{{ cat.category_name }}</span>
                    </span>
                    <span class="text-xs text-[#786B60]">{{ getCatProductCount(cat.category_name) }}</span>
                  </label>

                  <label class="flex items-center justify-between cursor-pointer pt-2 border-t border-[#EFE6DA] dark:border-[#382318]">
                    <span class="flex items-center gap-2 text-[#387A54] dark:text-emerald-400 font-semibold">
                      <input type="checkbox" v-model="fastingOnly" @change="onFilterChange" class="rounded text-[#387A54] focus:ring-[#387A54] w-4 h-4" />
                      <span>{{ localeStore.isAmharic ? 'የጾም (ያለ ወተትና እንቁላል)' : "Ye'Tsom Fasting" }}</span>
                    </span>
                  </label>
                </div>
              </div>

              <div class="space-y-2.5 pt-3 border-t border-[#EFE6DA] dark:border-[#382318]">
                <div class="flex justify-between items-center text-sm font-semibold">
                  <span>{{ localeStore.t('price_range') }}</span>
                  <span class="text-[#DE1B54] font-bold">{{ localeStore.isAmharic ? 'እስከ' : 'Up to' }} {{ localeStore.formatPrice(maxPrice) }}</span>
                </div>
                <input type="range" min="50" max="1500" step="50" v-model.number="maxPrice" @change="onFilterChange" class="w-full accent-[#DE1B54] cursor-pointer" />
              </div>
            </div>

            <div class="p-4 bg-[#F8F3EA] dark:bg-[#150A05] border-t border-[#E6DED3] dark:border-[#382318] flex items-center gap-3 shrink-0">
              <button type="button" @click="resetFilters" class="px-4 py-2.5 bg-white dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl text-sm font-semibold cursor-pointer">
                {{ localeStore.isAmharic ? 'መልስ' : 'Reset' }}
              </button>
              <button type="button" @click="mobileFiltersOpen = false" class="flex-1 py-2.5 bg-[#DE1B54] text-white rounded-xl text-sm font-bold cursor-pointer">
                {{ localeStore.isAmharic ? `${filteredProducts.length} ምርቶችን አሳይ` : `View ${filteredProducts.length} Items` }}
              </button>
            </div>
          </div>
        </div>
      </Teleport>

      <!-- 2. MAIN LAYOUT: CLEAN SIDEBAR + CATALOG GRID -->
      <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">

        <!-- Desktop Sidebar (Calm White Card, Matching Kenean Palette) -->
        <aside class="hidden lg:block w-68 xl:w-72 shrink-0 sticky top-24 self-start">
          <div class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 space-y-5 shadow-2xs">
            <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
              <span class="font-heading font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.t('filter_products') }}
              </span>
              <button v-if="activeFilterCount > 0" type="button" @click="resetFilters" class="text-xs font-semibold text-[#DE1B54] hover:underline cursor-pointer">
                {{ localeStore.t('clear_filter') }}
              </button>
            </div>

            <!-- Search Input -->
            <div class="relative">
              <input
                v-model="searchQuery"
                @input="onSearchInput"
                type="text"
                :placeholder="localeStore.t('search_placeholder')"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl py-2.5 pl-3.5 pr-8 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[42px]"
              />
              <button v-if="searchQuery" type="button" @click="clearSearch" class="absolute right-2.5 top-3 text-[#786B60] hover:text-[#29231F] cursor-pointer">
                <SvgIcon name="x" class="w-3.5 h-3.5" />
              </button>
            </div>

            <!-- In-Stock Toggle -->
            <label class="flex items-center justify-between p-3 rounded-xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] cursor-pointer">
              <span class="text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'በክምችት ያሉ ብቻ' : 'In-Stock Only' }}
              </span>
              <input
                type="checkbox"
                v-model="inStockOnly"
                @change="onFilterChange"
                class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4 cursor-pointer"
              />
            </label>

            <!-- Categories List -->
            <div class="space-y-2.5">
              <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.t('categories_label') }}
              </div>
              <div class="space-y-2 text-sm">
                <label class="flex items-center justify-between cursor-pointer">
                  <span class="flex items-center gap-2">
                    <input
                      type="checkbox"
                      :checked="selectedCategories.length === 0 && !fastingOnly"
                      @change="clearCategorySelection"
                      class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4"
                    />
                    <span :class="selectedCategories.length === 0 && !fastingOnly ? 'font-bold text-[#DE1B54]' : 'text-[#553B2D] dark:text-[#E8D8C4]'">
                      {{ localeStore.t('all_categories') }}
                    </span>
                  </span>
                  <span class="text-xs text-[#786B60]">{{ allProducts.length }}</span>
                </label>

                <label v-for="cat in liveCategories" :key="cat.category_id || cat.category_name" class="flex items-center justify-between cursor-pointer">
                  <span class="flex items-center gap-2">
                    <input
                      type="checkbox"
                      :checked="isCategoryChecked(cat.category_name)"
                      @change="toggleCategoryCheckbox(cat.category_name)"
                      class="rounded text-[#DE1B54] focus:ring-[#DE1B54] w-4 h-4"
                    />
                    <span :class="isCategoryChecked(cat.category_name) ? 'font-bold text-[#DE1B54]' : 'text-[#553B2D] dark:text-[#E8D8C4]'">
                      {{ cat.category_name }}
                    </span>
                  </span>
                  <span class="text-xs text-[#786B60]">{{ getCatProductCount(cat.category_name) }}</span>
                </label>

                <label class="flex items-center justify-between cursor-pointer pt-2 border-t border-[#EFE6DA] dark:border-[#382318]">
                  <span class="flex items-center gap-2 text-[#387A54] dark:text-emerald-400 font-semibold">
                    <input type="checkbox" v-model="fastingOnly" @change="onFilterChange" class="rounded text-[#387A54] focus:ring-[#387A54] w-4 h-4" />
                    <span>{{ localeStore.isAmharic ? 'የጾም ምርቶች' : "Ye'Tsom Fasting" }}</span>
                  </span>
                </label>
              </div>
            </div>

            <!-- Price Range -->
            <div class="space-y-2.5 pt-3 border-t border-[#EFE6DA] dark:border-[#382318]">
              <div class="flex justify-between items-center text-sm font-semibold">
                <span>{{ localeStore.t('price_range') }}</span>
                <span class="text-[#DE1B54] font-bold">{{ localeStore.isAmharic ? 'እስከ' : 'Up to' }} {{ localeStore.formatPrice(maxPrice) }}</span>
              </div>
              <input type="range" min="50" max="1500" step="50" v-model.number="maxPrice" @change="onFilterChange" class="w-full accent-[#DE1B54] cursor-pointer" />
              <div class="flex justify-between text-xs text-[#786B60]">
                <span>{{ localeStore.formatPrice(50) }}</span>
                <span>{{ localeStore.formatPrice(1500) }}</span>
              </div>
            </div>
          </div>
        </aside>

        <!-- Right: Toolbar + Product Cards -->
        <main class="flex-1 min-w-0 space-y-5 w-full">
          <!-- Toolbar -->
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'የሚታዩት' : 'Showing' }}
              <strong class="text-[#29231F] dark:text-[#FAF3EE]">{{ paginatedProducts.length > 0 ? (currentPage - 1) * pageSize + 1 : 0 }}–{{ Math.min(currentPage * pageSize, filteredProducts.length) }}</strong>
              {{ localeStore.isAmharic ? 'ከ' : 'of' }}
              <strong class="text-[#29231F] dark:text-[#FAF3EE]">{{ filteredProducts.length }}</strong>
              {{ localeStore.isAmharic ? 'ምርቶች' : 'items' }}
            </div>

            <div class="flex items-center gap-2.5">
              <select
                v-model="sortBy"
                @change="onFilterChange"
                class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2 text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] focus:outline-none focus:border-[#DE1B54] cursor-pointer min-h-[40px]"
              >
                <option value="popular">{{ localeStore.t('sort_popular') }}</option>
                <option value="price_low">{{ localeStore.t('sort_price_low') }}</option>
                <option value="price_high">{{ localeStore.t('sort_price_high') }}</option>
                <option value="name">{{ localeStore.isAmharic ? 'የምርት ስም (ሀ–ፐ)' : 'Name (A–Z)' }}</option>
              </select>

              <div class="flex items-center bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-xl p-1">
                <button
                  type="button"
                  @click="setViewMode('grid')"
                  class="p-1.5 rounded-lg transition cursor-pointer flex items-center justify-center"
                  :class="viewMode === 'grid' ? 'bg-[#DE1B54] text-white' : 'text-[#786B60] hover:text-[#29231F]'"
                  title="Grid View"
                >
                  <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z" />
                  </svg>
                </button>
                <button
                  type="button"
                  @click="setViewMode('list')"
                  class="p-1.5 rounded-lg transition cursor-pointer flex items-center justify-center"
                  :class="viewMode === 'list' ? 'bg-[#DE1B54] text-white' : 'text-[#786B60] hover:text-[#29231F]'"
                  title="List View"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Branch Paused Banner -->
          <div
            v-if="!branchStore.isCurrentBranchShoppingEnabled"
            class="p-4 sm:p-5 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3"
          >
            <div class="flex items-center gap-3 text-sm">
              <SvgIcon name="alert-triangle" class="w-5 h-5 text-[#DE1B54] shrink-0" />
              <span class="font-semibold text-[#8B3029] dark:text-rose-200">
                {{ localeStore.isAmharic
                  ? `${localeStore.tBranch(branchStore.currentBranchName)} ቅርንጫፍ በአሁኑ ጊዜ ኦንላይን ትዕዛዝ አይቀበልም።`
                  : `${branchStore.currentBranchName} is currently paused for online ordering.` }}
              </span>
            </div>
            <button
              type="button"
              @click="branchStore.openPicker()"
              class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-xl cursor-pointer shrink-0"
            >
              {{ localeStore.isAmharic ? 'ቅርንጫፍ ቀይር' : 'Switch Branch' }}
            </button>
          </div>

          <!-- Error / Loading / Empty -->
          <ErrorState
            v-if="hasError"
            :title="localeStore.isAmharic ? 'የምርት ካታሎግ መጫን አልተቻለም' : 'Could Not Load Bakery Catalog'"
            :message="localeStore.isAmharic ? 'እባክዎ እንደገና ይሞክሩ ወይም ሌላ ቅርንጫፍ ይምረጡ።' : 'Please check your connection and tap retry to load fresh items.'"
            @retry="loadProducts(branchStore.selectedBranchId || '')"
          />

          <div v-else-if="loading" class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-3 gap-5">
            <ProductCardSkeleton v-for="n in 6" :key="`shop-skel-${n}`" />
          </div>

          <EmptyState
            v-else-if="paginatedProducts.length === 0"
            icon="search"
            :title="localeStore.isAmharic ? 'ምንም አይነት ምርት አልተገኘም' : 'No bakery items match your filters'"
            :description="localeStore.isAmharic ? 'እባክዎ የዋጋ ክልልዎን ያስተካክሉ ወይም ሌላ ቃል ይፈልጉ።' : 'Try adjusting your price range or clearing filters to explore all bakes.'"
            :actionLabel="localeStore.isAmharic ? 'ሁሉንም ማጣሪያዎች አጽዳ' : 'Reset Filters'"
            @action="resetFilters"
          />

          <!-- Clean Product Grid -->
          <div v-else-if="viewMode === 'grid'" class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
              v-for="p in paginatedProducts"
              :key="p.product_id"
              class="product-card-lazy bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]/40 hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group p-3.5 space-y-3"
            >
              <!-- Clean Product Frame -->
              <div
                @click="goToProduct(p.product_id)"
                class="product-img-frame relative aspect-[4/3] rounded-2xl overflow-hidden bg-[#F0E8DF] dark:bg-[#25150E] cursor-pointer"
                :class="{ 'shimmer-wave': !shopLoadedImages[p.product_id] }"
              >
                <img
                  :src="getProductImage(p)"
                  :alt="p.product_name"
                  class="product-img-hd w-full h-full object-cover"
                  :class="shopLoadedImages[p.product_id] ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
                  loading="lazy"
                  decoding="async"
                  @load="shopLoadedImages[p.product_id] = true"
                  @error="shopLoadedImages[p.product_id] = true"
                />

                <span
                  v-if="getDiscountBadge(p)"
                  class="absolute top-2.5 left-2.5 bg-[#DE1B54] text-white text-xs font-bold px-2.5 py-0.5 rounded-full pointer-events-none"
                >
                  {{ getDiscountBadge(p) }}
                </span>

                <button
                  type="button"
                  @click.stop="toggleWishlist(p)"
                  class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/95 dark:bg-[#241710]/95 flex items-center justify-center shadow-xs hover:scale-110 transition cursor-pointer z-10"
                  :class="wishlistStore.isWishlisted(p.product_id) ? 'text-[#DE1B54]' : 'text-[#786B60] hover:text-[#DE1B54]'"
                  title="Save to favorites"
                >
                  <SvgIcon name="heart" :filled="wishlistStore.isWishlisted(p.product_id)" class="w-4 h-4" />
                </button>

                <span
                  v-if="p.is_fasting"
                  class="absolute bottom-2.5 left-2.5 bg-[#387A54] text-white text-xs font-semibold px-2.5 py-0.5 rounded-full inline-flex items-center gap-1 pointer-events-none"
                >
                  <SvgIcon name="leaf" class="w-3 h-3 text-white" />
                  <span>{{ localeStore.isAmharic ? 'የጾም' : "Ye'Tsom" }}</span>
                </span>
              </div>

              <!-- Details -->
              <div class="space-y-2 flex-1 flex flex-col justify-between px-0.5">
                <router-link
                  :to="`/product/${p.product_id}`"
                  class="font-product font-bold text-base text-[#29231F] dark:text-[#FAF3EE] group-hover:text-[#DE1B54] transition-colors block truncate"
                >
                  {{ localeStore.tProduct(p.product_name) }}
                </router-link>

                <div class="flex items-baseline gap-2">
                  <span class="text-base font-bold text-[#DE1B54]">
                    {{ localeStore.formatPrice(p.resolved_price || p.base_price) }}
                  </span>
                  <span v-if="getOriginalPrice(p)" class="text-xs text-[#786B60] line-through">
                    {{ localeStore.formatPrice(getOriginalPrice(p)) }}
                  </span>
                </div>

                <button
                  type="button"
                  @click="handleAddToCart(p)"
                  :disabled="p.isAdding || (p.available ?? 0) <= 0 || !branchStore.isCurrentBranchShoppingEnabled"
                  class="w-full py-2.5 min-h-[44px] disabled:opacity-50 text-white text-sm font-bold rounded-xl transition flex items-center justify-center gap-1.5 cursor-pointer"
                  :class="!branchStore.isCurrentBranchShoppingEnabled || (p.available ?? 0) <= 0
                    ? 'bg-[#E6DED3] dark:bg-[#241710] text-[#786B60] cursor-not-allowed'
                    : (p.isAdding ? 'bg-[#387A54]' : 'bg-[#DE1B54] hover:bg-[#C51345]')"
                >
                  <SvgIcon v-if="p.isAdding" name="check" class="w-4 h-4" />
                  <span>
                    {{ !branchStore.isCurrentBranchShoppingEnabled
                      ? (localeStore.isAmharic ? 'ለግዢ ዝግ ነው' : 'Unavailable')
                      : (p.isAdding
                          ? (localeStore.isAmharic ? 'ተጨምሯል' : 'Added to Bag')
                          : ((p.available ?? 0) <= 0 ? (localeStore.isAmharic ? 'አልቋል' : 'Sold Out') : localeStore.t('add_to_cart'))) }}
                  </span>
                </button>
              </div>
            </div>
          </div>

          <!-- Clean List View -->
          <div v-else class="space-y-4">
            <div
              v-for="p in paginatedProducts"
              :key="p.product_id"
              class="bg-white dark:bg-[#1E120B] rounded-2xl border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]/40 transition p-4 flex flex-col sm:flex-row items-center justify-between gap-4"
            >
              <div @click="goToProduct(p.product_id)" class="flex items-center gap-4 w-full sm:w-auto cursor-pointer group min-w-0">
                <div class="product-img-frame shimmer-wave w-20 h-20 rounded-xl shrink-0">
                  <img
                    :src="getProductImage(p)"
                    :alt="p.product_name"
                    loading="lazy"
                    decoding="async"
                    class="product-img-hd w-full h-full object-cover"
                  />
                </div>
                <div class="min-w-0">
                  <h3 class="font-product font-bold text-base sm:text-lg text-[#29231F] dark:text-[#FAF3EE] group-hover:text-[#DE1B54] transition truncate">
                    {{ localeStore.tProduct(p.product_name) }}
                  </h3>
                  <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] line-clamp-1 mt-0.5 max-w-md">
                    {{ p.description || (localeStore.isAmharic ? 'በየቀኑ ትኩስ የተጋገረ።' : 'Baked fresh daily in our Dessie kitchen.') }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-4 shrink-0 w-full sm:w-auto justify-between sm:justify-end">
                <div class="text-right">
                  <div class="text-base font-bold text-[#DE1B54]">{{ localeStore.formatPrice(p.resolved_price || p.base_price) }}</div>
                  <div v-if="getOriginalPrice(p)" class="text-xs text-[#786B60] line-through">{{ localeStore.formatPrice(getOriginalPrice(p)) }}</div>
                </div>

                <div class="flex items-center gap-2">
                  <button
                    type="button"
                    @click.stop="toggleWishlist(p)"
                    class="p-2.5 min-h-[42px] min-w-[42px] rounded-xl border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] flex items-center justify-center transition cursor-pointer"
                    :class="wishlistStore.isWishlisted(p.product_id) ? 'text-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]' : 'text-[#786B60] bg-white dark:bg-[#1E120B]'"
                    title="Save to favorites"
                  >
                    <SvgIcon name="heart" :filled="wishlistStore.isWishlisted(p.product_id)" class="w-4 h-4" />
                  </button>
                  <button
                    type="button"
                    @click="handleAddToCart(p)"
                    :disabled="p.isAdding || (p.available ?? 0) <= 0 || !branchStore.isCurrentBranchShoppingEnabled"
                    class="px-5 py-2.5 min-h-[42px] text-white text-sm font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
                    :class="!branchStore.isCurrentBranchShoppingEnabled || (p.available ?? 0) <= 0
                      ? 'bg-[#E6DED3] text-[#786B60] cursor-not-allowed'
                      : (p.isAdding ? 'bg-[#387A54]' : 'bg-[#DE1B54] hover:bg-[#C51345]')"
                  >
                    {{ p.isAdding ? (localeStore.isAmharic ? 'ተጨምሯል' : 'Added') : localeStore.t('add_to_cart') }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination -->
          <PaginationBar
            v-if="filteredProducts.length > 0"
            v-model:currentPage="currentPage"
            v-model:perPage="pageSize"
            :totalItems="filteredProducts.length"
            :perPageOptions="[12, 24, 36, 48]"
            itemName="products"
            itemNameAm="ምርቶች"
            class="pt-4"
          />
        </main>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import PaginationBar from '../../components/PaginationBar.vue';
import ProductCardSkeleton from '../../components/ProductCardSkeleton.vue';
import EmptyState from '../../components/EmptyState.vue';
import ErrorState from '../../components/ErrorState.vue';
import { useBranchStore } from '../../stores/branch';
import { useCartStore } from '../../stores/cart';
import { useRealtimeStore } from '../../stores/realtime';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import { useWishlistStore } from '../../stores/wishlist';
import api from '../../api';

const route = useRoute();
const router = useRouter();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const realtimeStore = useRealtimeStore();
const authStore = useAuthStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();
const wishlistStore = useWishlistStore();

const products = ref([]);
const loading = ref(true);
const hasError = ref(false);
const shopLoadedImages = ref({});
const mobileFiltersOpen = ref(false);

// Filter & Search states
const searchQuery = ref('');
const selectedCategories = ref([]);
const fastingOnly = ref(false);
const inStockOnly = ref(false);
const maxPrice = ref(1500);
const sortBy = ref('popular');
const viewMode = ref(localStorage.getItem('sweetbakes_shop_view_mode') || 'grid');
const currentPage = ref(1);
const pageSize = ref(12);

let searchDebounceTimer = null;
const liveCategories = ref([]);

const activeFilterCount = computed(() => {
  let count = 0;
  if (selectedCategories.value.length > 0) count += selectedCategories.value.length;
  if (fastingOnly.value) count++;
  if (inStockOnly.value) count++;
  if (searchQuery.value.trim()) count++;
  if (maxPrice.value < 1500) count++;
  if (sortBy.value !== 'popular') count++;
  return count;
});

const activePageTitle = computed(() => {
  if (fastingOnly.value) {
    return localeStore.isAmharic ? 'የጾም ጣፋጮች እና ዳቦዎች' : "Ye'Tsom Fasting Menu";
  }
  if (
    selectedCategories.value.includes('Cakes') ||
    selectedCategories.value.includes('Birthday Cakes') ||
    selectedCategories.value.includes('Wedding Cakes')
  ) {
    return localeStore.isAmharic ? 'የክብረ በዓል እና የልደት ኬኮች' : 'Cakes & Celebration Bakes';
  }
  if (selectedCategories.value.includes('Bread')) {
    return localeStore.isAmharic ? 'ትኩስ የዕለት ዳቦዎች' : 'Fresh Daily Bread';
  }
  if (
    selectedCategories.value.includes('Pastries') ||
    selectedCategories.value.includes('Cupcakes')
  ) {
    return localeStore.isAmharic ? 'ካፕኬኮች እና ፓስትሪዎች' : 'Cupcakes & Pastries';
  }
  if (selectedCategories.value.length === 1) {
    return selectedCategories.value[0];
  }
  return localeStore.isAmharic ? 'የከነአን ካታሎግ' : 'Bakery Menu';
});

function isCategoryChecked(catName) {
  if (catName === 'Birthday Cakes' || catName === 'Wedding Cakes') {
    return selectedCategories.value.includes(catName) || selectedCategories.value.includes('Cakes');
  }
  if (catName === 'Pastries') {
    return selectedCategories.value.includes('Pastries');
  }
  if (catName === 'Cupcakes') {
    return selectedCategories.value.includes('Cupcakes') || selectedCategories.value.includes('Pastries');
  }
  return selectedCategories.value.includes(catName);
}

function selectSingleCategory(catName) {
  fastingOnly.value = false;
  if (selectedCategories.value.length === 1 && isCategoryChecked(catName)) {
    selectedCategories.value = [];
  } else {
    selectedCategories.value = [catName];
  }
  currentPage.value = 1;
  syncStateToUrl();
}

function toggleCategoryCheckbox(catName) {
  fastingOnly.value = false;
  if (isCategoryChecked(catName)) {
    selectedCategories.value = selectedCategories.value.filter(
      (c) =>
        c !== catName &&
        !(catName.includes('Cake') && c === 'Cakes') &&
        !(catName === 'Cupcakes' && c === 'Pastries') &&
        !(catName === 'Pastries' && c === 'Pastries')
    );
  } else {
    selectedCategories.value.push(catName);
  }
  currentPage.value = 1;
  syncStateToUrl();
}

function clearCategorySelection() {
  selectedCategories.value = [];
  fastingOnly.value = false;
  currentPage.value = 1;
  syncStateToUrl();
}

function clearSearch() {
  searchQuery.value = '';
  currentPage.value = 1;
  syncStateToUrl();
}

function onSearchInput() {
  clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(() => {
    currentPage.value = 1;
    syncStateToUrl();
  }, 300);
}

function onFilterChange() {
  currentPage.value = 1;
  syncStateToUrl();
}

function setViewMode(mode) {
  viewMode.value = mode;
  localStorage.setItem('sweetbakes_shop_view_mode', mode);
  syncStateToUrl();
}

function resetFilters() {
  selectedCategories.value = [];
  fastingOnly.value = false;
  inStockOnly.value = false;
  searchQuery.value = '';
  maxPrice.value = 1500;
  sortBy.value = 'popular';
  currentPage.value = 1;
  syncStateToUrl();
  toastStore.info('All filters have been reset.');
}

function syncStateToUrl() {
  const query = {};
  if (searchQuery.value.trim()) query.search = searchQuery.value.trim();
  if (selectedCategories.value.length === 1) query.category = selectedCategories.value[0];
  else if (selectedCategories.value.length > 1) query.category = selectedCategories.value;
  if (fastingOnly.value) query.yetsom = '1';
  if (inStockOnly.value) query.in_stock = '1';
  if (maxPrice.value < 1500) query.max_price = String(maxPrice.value);
  if (sortBy.value !== 'popular') query.sort = sortBy.value;
  if (currentPage.value > 1) query.page = String(currentPage.value);
  if (viewMode.value !== 'grid') query.view = viewMode.value;

  router.replace({ path: '/shop', query });
}

function syncUrlToState(query) {
  if (query.category) {
    selectedCategories.value = Array.isArray(query.category) ? query.category : [query.category];
  } else {
    selectedCategories.value = [];
  }

  fastingOnly.value = query.yetsom === '1' || query.fasting === '1';
  inStockOnly.value = query.in_stock === '1';
  searchQuery.value = query.search || '';
  maxPrice.value = query.max_price ? (Number(query.max_price) || 1500) : 1500;
  sortBy.value = query.sort || 'popular';
  currentPage.value = query.page ? Math.max(1, Number(query.page) || 1) : 1;
  if (query.view) viewMode.value = query.view;
}

watch(
  () => route.query,
  (newQuery) => {
    syncUrlToState(newQuery);
  },
  { deep: true, immediate: true }
);

function getCatProductCount(catName) {
  const cLower = catName.toLowerCase();
  const count = allProducts.value.filter((p) => {
    const pCat = (p.category_name || '').toLowerCase();
    const pName = (p.product_name || '').toLowerCase();
    if (cLower.includes('cake') && !cLower.includes('cupcake')) {
      if (pName.includes('cupcake')) return false;
      return pCat.includes('cake') || pName.includes('cake');
    }
    if (cLower.includes('bread')) {
      return (
        pCat.includes('bread') ||
        pCat.includes('sourdough') ||
        pName.includes('bread') ||
        pName.includes('sourdough')
      );
    }
    if (cLower.includes('cupcake')) {
      return pCat.includes('cupcake') || pName.includes('cupcake');
    }
    if (cLower.includes('pastr')) {
      return (
        pCat.includes('pastr') ||
        pCat.includes('croissant') ||
        pName.includes('croissant') ||
        pName.includes('muffin') ||
        pName.includes('pastr')
      );
    }
    if (cLower.includes('cookie')) {
      return pCat.includes('cookie') || pName.includes('cookie');
    }
    return pCat.includes(cLower) || pName.includes(cLower);
  }).length;

  if (count > 0) return count;
  const found = liveCategories.value.find(c => (c.category_name || '').toLowerCase() === cLower);
  return found?.products_count || 0;
}

function getProductImage(p) {
  return p.image_url || p.images?.[0]?.image_url || '/mockup/shop_chocolate_cake.jpg';
}

function goToProduct(id) {
  router.push(`/product/${id}`);
}

function getDiscountBadge(p) {
  return p.discount_badge || null;
}

function getOriginalPrice(p) {
  return p.original_price || null;
}

async function loadCategories() {
  try {
    const res = await api.get('/categories');
    if (Array.isArray(res.data) && res.data.length > 0) {
      liveCategories.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load categories', err);
  }
}

async function loadProducts(targetBranchId, isBackground = false) {
  if (!isBackground) {
    loading.value = true;
  }
  hasError.value = false;
  try {
    const query = targetBranchId && targetBranchId !== 'all' ? `?branch_id=${targetBranchId}` : '';
    const res = await api.get(`/catalog/products${query}`);
    if (res.data) {
      products.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load catalog products', err);
    if (!isBackground) {
      hasError.value = true;
    }
  } finally {
    if (!isBackground) {
      loading.value = false;
    }
  }
}

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(async () => {
  if (!branchStore.branches || branchStore.branches.length === 0) {
    await branchStore.fetchBranches();
  }
  const branchId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
  await Promise.all([
    loadProducts(branchId),
    loadCategories(),
    wishlistStore.init(),
  ]);

  realtimeUnsubs = [
    realtimeStore.on('product', () => {
      const bId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
      loadProducts(bId, true);
    }),
    realtimeStore.on('inventory', () => {
      const bId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
      loadProducts(bId, true);
    }),
    realtimeStore.on('branch', async () => {
      await branchStore.fetchBranches();
      const bId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
      loadProducts(bId, true);
    }),
  ];

  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      const bId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
      loadProducts(bId, true);
    }
  }, 15000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});

watch(
  () => branchStore.selectedBranchId,
  (newBranchId) => {
    loadProducts(newBranchId || '');
  }
);

const allProducts = computed(() => products.value);

const filteredProducts = computed(() => {
  return allProducts.value.filter((p) => {
    const avail = Number(p.available ?? p.available_stock ?? 0);
    if (avail <= 0 || p.stock_status === 'Out of Stock' || p.stock_status === 'Sold out' || p.isSoldOut === true) {
      return false;
    }

    const price = Number(p.resolved_price ?? p.base_price ?? 0);
    if (price > maxPrice.value) return false;

    if (fastingOnly.value && !p.is_fasting) return false;

    if (searchQuery.value.trim()) {
      const q = searchQuery.value.trim().toLowerCase();
      const matchName = p.product_name.toLowerCase().includes(q);
      const matchDesc = (p.description || '').toLowerCase().includes(q);
      if (!matchName && !matchDesc) return false;
    }

    if (selectedCategories.value.length > 0) {
      const pCat = (p.category_name || '').toLowerCase();
      const pName = p.product_name.toLowerCase();

      const matched = selectedCategories.value.some((c) => {
        const catLower = c.toLowerCase();

        if (catLower.includes('cake') && !catLower.includes('cupcake')) {
          if (pName.includes('cupcake')) return false;
          return pCat.includes('cake') || pName.includes('cake');
        }

        if (catLower.includes('bread')) {
          return (
            pCat.includes('bread') ||
            pCat.includes('sourdough') ||
            pName.includes('bread') ||
            pName.includes('sourdough')
          );
        }

        if (catLower.includes('pastr') || catLower.includes('cupcake')) {
          return (
            pCat.includes('pastr') ||
            pCat.includes('croissant') ||
            pCat.includes('danish') ||
            pName.includes('croissant') ||
            pName.includes('cupcake') ||
            pName.includes('muffin') ||
            pName.includes('pastr')
          );
        }

        if (catLower.includes('cookie')) {
          return pCat.includes('cookie') || pName.includes('cookie');
        }

        return pCat.includes(catLower) || pName.includes(catLower);
      });

      if (!matched) return false;
    }

    return true;
  });
});

const sortedProducts = computed(() => {
  const list = [...filteredProducts.value];
  if (sortBy.value === 'price_low') {
    return list.sort((a, b) => (a.resolved_price || a.base_price) - (b.resolved_price || b.base_price));
  }
  if (sortBy.value === 'price_high') {
    return list.sort((a, b) => (b.resolved_price || b.base_price) - (a.resolved_price || a.base_price));
  }
  if (sortBy.value === 'name') {
    return list.sort((a, b) => a.product_name.localeCompare(b.product_name));
  }
  return list;
});

const paginatedProducts = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value;
  return sortedProducts.value.slice(start, start + pageSize.value);
});

async function toggleWishlist(productOrId) {
  const res = await wishlistStore.toggleWishlist(productOrId);
  const name = typeof productOrId === 'object' && productOrId !== null ? productOrId.product_name : 'Item';
  if (res.wishlisted) {
    toastStore.success(`Saved "${name}" to your favorites!`);
  } else {
    toastStore.info(`Removed "${name}" from favorites.`);
  }
}

function handleAddToCart(p) {
  if (!branchStore.isCurrentBranchShoppingEnabled) {
    toastStore.warning(localeStore.isAmharic
      ? 'ይቅርታ፣ ይህ ቅርንጫፍ በአሁኑ ጊዜ ለግዢ ዝግ ነው።'
      : 'Sorry, this branch is currently unavailable for shopping.');
    return;
  }

  const avail = Number(p.available ?? 0);
  const isSoldOut = avail <= 0 || p.stock_status === 'Sold out';
  if (isSoldOut) {
    toastStore.warning(`${p.product_name} is currently sold out at this branch.`);
    return;
  }

  if (!authStore.isAuthenticated) {
    toastStore.info(localeStore.isAmharic
      ? 'ምርቶችን ወደ ቅርጫት ለመጨመር እባክዎ ይግቡ ወይም ይመዝገቡ።'
      : 'Please sign in or create an account to add items to your cart.');

    const pendingItem = {
      product_id: p.product_id,
      product_name: p.product_name,
      price: Number(p.resolved_price || p.base_price),
      image_url: getProductImage(p),
      available_stock: avail,
      available: avail,
      isSoldOut: false,
      branch_id: branchStore.selectedBranchId,
      quantity: 1,
    };
    try {
      sessionStorage.setItem('pending_cart_item', JSON.stringify(pendingItem));
    } catch {}

    router.push({
      path: '/login',
      query: {
        redirect: route.fullPath || '/shop',
        pending_add_id: p.product_id,
      },
    });
    return;
  }

  p.isAdding = true;

  const result = cartStore.addItem(
    {
      product_id: p.product_id,
      product_name: p.product_name,
      price: Number(p.resolved_price || p.base_price),
      image_url: getProductImage(p),
      available_stock: avail,
      available: avail,
      isSoldOut: false,
    },
    branchStore.selectedBranchId,
    1
  );

  setTimeout(() => {
    p.isAdding = false;
  }, 600);

  if (result && result.reason === 'capped') {
    toastStore.warning(result.message);
  } else if (result && result.success === false) {
    toastStore.error(result.message || 'Unable to add item.');
  } else {
    toastStore.cartAdded({
      product_name: p.product_name,
      image_url: getProductImage(p),
      price: Number(p.resolved_price || p.base_price),
      quantity: 1,
      title: localeStore.isAmharic ? 'ወደ ቦርሳ ተጨምሯል' : 'Added to Bag',
      message: localeStore.isAmharic
        ? `"${p.product_name}" በተሳካ ሁኔታ ወደ ቦርሳዎ ተጨምሯል።`
        : `"${p.product_name}" was successfully added to your bag.`,
      action: {
        label: localeStore.isAmharic ? 'ቦርሳ ይመልከቱ' : 'View Bag',
        onClick: () => cartStore.openDrawer(),
      },
    });
  }
}
</script>
