<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-6 sm:py-8 space-y-6">

      <!-- 1. CLEAN HEADER + COMPACT BRANCH CONTEXT -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6DED3] dark:border-[#382318] pb-5">
        <div>
          <router-link
            to="/shop"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] transition mb-2"
          >
            <SvgIcon name="arrow-left" class="w-4 h-4" />
            <span>{{ localeStore.t('continue_shopping') }}</span>
          </router-link>
          <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight">
            {{ localeStore.t('your_artisan_bag') }}
          </h1>
        </div>

        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-sm shadow-2xs self-start sm:self-auto">
          <span
            class="w-2 h-2 rounded-full shrink-0"
            :class="branchStore.isCurrentBranchShoppingEnabled ? 'bg-[#387A54]' : 'bg-[#DE1B54]'"
          ></span>
          <span class="text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ቅርንጫፍ:' : 'Branch:' }}</span>
          <strong class="text-[#29231F] dark:text-[#FAF3EE] font-semibold">
            {{ branchStore.isAllBranches ? (localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች (ደሴ)' : 'All Branches (Dessie)') : localeStore.tBranch(currentBranchName) }}
          </strong>
          <button
            type="button"
            @click="branchStore.openPicker()"
            class="text-[#DE1B54] font-bold hover:underline ml-1 cursor-pointer"
          >
            {{ localeStore.isAmharic ? 'ቀይር' : 'Change' }}
          </button>
        </div>
      </div>

      <!-- Revalidation Warnings (Only shown when stock/price changed for selected branch) -->
      <div
        v-if="cartStore.revalidationWarnings.length > 0"
        class="bg-white dark:bg-[#1E120B] border border-[#DE1B54]/40 rounded-2xl p-4 sm:p-5 space-y-3"
      >
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 text-sm font-bold text-[#DE1B54]">
            <SvgIcon name="alert-triangle" class="w-4 h-4 shrink-0" />
            <span>
              {{ localeStore.isAmharic
                ? `ለ ${localeStore.tBranch(currentBranchName)} ቅርንጫፍ የክምችት ማረጋገጫ`
                : `Stock update for ${currentBranchName}` }}
            </span>
          </div>
          <button
            type="button"
            @click="cartStore.clearWarnings"
            class="text-xs font-semibold text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
          >
            {{ localeStore.t('dismiss_all') }}
          </button>
        </div>

        <div class="space-y-2.5">
          <div
            v-for="(warn, wIdx) in cartStore.revalidationWarnings"
            :key="wIdx"
            class="bg-[#F8F3EA] dark:bg-[#241710] rounded-xl p-3.5 border border-[#E6DED3] dark:border-[#382318] space-y-2 text-sm"
          >
            <div class="flex items-start justify-between gap-3">
              <p class="font-medium text-[#29231F] dark:text-[#FAF3EE]">{{ warn.message }}</p>
              <button
                type="button"
                @click="cartStore.dismissWarning(wIdx)"
                class="text-[#786B60] hover:text-[#29231F] p-1 cursor-pointer shrink-0"
              >
                <SvgIcon name="x" class="w-4 h-4" />
              </button>
            </div>

            <div v-if="warn.suggestions && warn.suggestions.length > 0" class="flex flex-wrap items-center gap-2 pt-1">
              <span class="text-xs font-semibold text-[#553B2D] dark:text-[#C5B7AF]">
                {{ localeStore.t('available_other_branches') }}
              </span>
              <button
                v-for="alt in warn.suggestions"
                :key="alt.branch_id"
                type="button"
                @click="switchBranch(alt)"
                class="px-3 py-1 rounded-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-xs font-semibold text-[#29231F] dark:text-[#FAF3EE] transition cursor-pointer"
              >
                {{ localeStore.tBranch(alt.branch_name) }} · {{ localeStore.formatPrice(alt.price) }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <EmptyState
        v-if="cartStore.items.length === 0"
        icon="croissant"
        :title="localeStore.t('empty_bag_checkout')"
        :description="localeStore.t('empty_bag_drawer_desc')"
        :actionLabel="localeStore.t('explore_all')"
        actionLink="/shop"
      />

      <!-- 2. TWO-COLUMN BAG LAYOUT -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left: Cart Items List (8 cols) -->
        <div class="lg:col-span-8 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] overflow-hidden shadow-2xs">
          <!-- Table Header (Desktop) -->
          <div class="hidden md:grid bg-[#F8F3EA] dark:bg-[#241710] px-6 py-3.5 border-b border-[#E6DED3] dark:border-[#382318] grid-cols-12 text-xs font-semibold uppercase tracking-wider text-[#786B60] dark:text-[#C5B7AF]">
            <div class="col-span-6">{{ localeStore.t('bakery_item_col') }}</div>
            <div class="col-span-2 text-center">{{ localeStore.t('unit_price_col') }}</div>
            <div class="col-span-2 text-center">{{ localeStore.t('quantity_col') }}</div>
            <div class="col-span-2 text-right">{{ localeStore.t('subtotal_col') }}</div>
          </div>

          <div class="divide-y divide-[#EFE6DA] dark:divide-[#382318]">
            <div
              v-for="item in cartStore.items"
              :key="item.product_id"
              class="p-4 sm:p-6"
              :class="(item.available_stock ?? item.available ?? 1) <= 0 ? 'bg-[#FAF0F0]/50 dark:bg-rose-950/20' : ''"
            >
              <!-- Mobile Layout -->
              <div class="md:hidden space-y-3">
                <div class="flex items-start justify-between gap-3">
                  <div class="flex items-center gap-3 min-w-0">
                    <img
                      :src="item.image_url || 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=160'"
                      :alt="item.product_name"
                      loading="lazy"
                      decoding="async"
                      class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-[#E6DED3] dark:border-[#382318] bg-[#F8F3EA]"
                    />
                    <div class="min-w-0">
                      <router-link :to="`/product/${item.product_id}`" class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] block truncate">
                        {{ localeStore.tProduct(item.product_name) }}
                      </router-link>
                      <div class="text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4] mt-0.5">
                        {{ localeStore.formatPrice(item.price) }}
                      </div>
                      <div v-if="(item.available_stock ?? item.available ?? 1) > 0" class="text-xs text-[#387A54] dark:text-emerald-400 font-medium mt-0.5">
                        {{ localeStore.isAmharic ? `${item.available_stock ?? item.available} በክምችት አለ` : `${item.available_stock ?? item.available} in stock` }}
                      </div>
                      <div v-else class="text-xs text-[#DE1B54] font-bold mt-0.5">
                        {{ localeStore.isAmharic ? `በ ${localeStore.tBranch(currentBranchName)} አልቋል` : `Sold out at ${currentBranchName}` }}
                      </div>
                    </div>
                  </div>

                  <button
                    type="button"
                    @click="cartStore.removeItem(item.product_id)"
                    class="text-[#786B60] hover:text-[#DE1B54] p-1.5 cursor-pointer shrink-0"
                    :title="localeStore.t('remove_item')"
                  >
                    <SvgIcon name="x" class="w-4 h-4" />
                  </button>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-[#EFE6DA] dark:border-[#382318]">
                  <div v-if="(item.available_stock ?? item.available ?? 1) > 0" class="flex items-center border border-[#E6DED3] dark:border-[#382318] rounded-xl bg-[#FAF7F3] dark:bg-[#241710]">
                    <button
                      type="button"
                      @click="decreaseQty(item)"
                      class="px-3 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] cursor-pointer"
                    >
                      &minus;
                    </button>
                    <span class="px-3 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] min-w-[30px] text-center">
                      {{ item.quantity }}
                    </span>
                    <button
                      type="button"
                      @click="increaseQty(item)"
                      class="px-3 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] disabled:opacity-40 cursor-pointer"
                      :disabled="item.quantity >= (item.available_stock ?? item.available ?? 999)"
                    >
                      +
                    </button>
                  </div>
                  <span v-else class="text-xs font-bold text-[#DE1B54]">{{ localeStore.t('sold_out_badge') }}</span>

                  <div class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.formatPrice(item.price * item.quantity) }}
                  </div>
                </div>
              </div>

              <!-- Desktop Row Layout -->
              <div class="hidden md:grid grid-cols-12 items-center gap-4">
                <div class="col-span-6 flex items-center gap-3.5 min-w-0">
                  <img
                    :src="item.image_url || 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=160'"
                    :alt="item.product_name"
                    loading="lazy"
                    decoding="async"
                    class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-[#E6DED3] dark:border-[#382318] bg-[#F8F3EA]"
                    :class="(item.available_stock ?? item.available ?? 1) <= 0 ? 'grayscale-50' : ''"
                  />
                  <div class="min-w-0">
                    <router-link :to="`/product/${item.product_id}`" class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] transition block truncate">
                      {{ localeStore.tProduct(item.product_name) }}
                    </router-link>
                    <div v-if="(item.available_stock ?? item.available ?? 1) > 0" class="text-xs text-[#387A54] dark:text-emerald-400 font-medium mt-0.5">
                      {{ localeStore.isAmharic ? `${item.available_stock ?? item.available} በክምችት አለ` : `${item.available_stock ?? item.available} in stock` }}
                    </div>
                    <div v-else class="text-xs text-[#DE1B54] font-bold mt-0.5">
                      {{ localeStore.isAmharic ? `በ ${localeStore.tBranch(currentBranchName)} አልቋል` : `Sold out at ${currentBranchName}` }}
                    </div>
                  </div>
                </div>

                <div class="col-span-2 text-center text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4]">
                  {{ localeStore.formatPrice(item.price) }}
                </div>

                <div class="col-span-2 flex items-center justify-center">
                  <div v-if="(item.available_stock ?? item.available ?? 1) > 0" class="flex items-center border border-[#E6DED3] dark:border-[#382318] rounded-xl bg-[#FAF7F3] dark:bg-[#241710]">
                    <button
                      type="button"
                      @click="decreaseQty(item)"
                      class="px-2.5 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] cursor-pointer"
                    >
                      &minus;
                    </button>
                    <span class="px-2.5 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] min-w-[28px] text-center">
                      {{ item.quantity }}
                    </span>
                    <button
                      type="button"
                      @click="increaseQty(item)"
                      class="px-2.5 py-1.5 text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] disabled:opacity-40 cursor-pointer"
                      :disabled="item.quantity >= (item.available_stock ?? item.available ?? 999)"
                    >
                      +
                    </button>
                  </div>
                  <span v-else class="text-xs font-bold text-[#DE1B54]">{{ localeStore.t('sold_out_badge') }}</span>
                </div>

                <div class="col-span-2 flex items-center justify-end gap-2.5">
                  <span class="font-bold text-sm sm:text-base text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.formatPrice(item.price * item.quantity) }}
                  </span>
                  <button
                    type="button"
                    @click="cartStore.removeItem(item.product_id)"
                    class="text-[#786B60] hover:text-[#DE1B54] transition p-1 cursor-pointer"
                    :title="localeStore.t('remove_item')"
                  >
                    <SvgIcon name="x" class="w-4 h-4" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Order Summary + Clean Inline Promo & Free Delivery Progress (4 cols) -->
        <div class="lg:col-span-4 lg:sticky lg:top-24 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-6 space-y-5 shadow-2xs">
          <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
            {{ localeStore.t('order_summary') }}
          </h2>

          <!-- Compact Free Delivery Meter -->
          <div class="p-3.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] space-y-2">
            <div class="flex justify-between items-center text-xs sm:text-sm">
              <span v-if="subtotal >= 1000" class="font-semibold text-[#387A54] dark:text-emerald-400">
                ✓ {{ localeStore.t('congrats_free_delivery') }}
              </span>
              <span v-else class="text-[#553B2D] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic
                  ? `ለነፃ ማድረሻ ${(1000 - subtotal).toLocaleString()} ብር ቀረዎት`
                  : `Add ETB ${(1000 - subtotal).toLocaleString()} for free Dessie delivery` }}
              </span>
              <span class="font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ Math.min(100, Math.round((subtotal / 1000) * 100)) }}%</span>
            </div>
            <div class="w-full h-2 bg-white dark:bg-[#170E0A] rounded-full overflow-hidden border border-[#E6DED3] dark:border-[#382318]">
              <div
                class="h-full bg-[#387A54] transition-all duration-500 rounded-full"
                :style="{ width: `${Math.min(100, (subtotal / 1000) * 100)}%` }"
              ></div>
            </div>
          </div>

          <!-- Clean Inline Promo Code -->
          <div class="space-y-2.5 pt-1">
            <div v-if="appliedPromo" class="flex items-center justify-between bg-[#EEF6F1] dark:bg-emerald-950/50 border border-[#C5DFCF] dark:border-emerald-800 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm">
              <div>
                <span class="font-mono font-bold text-[#387A54] dark:text-emerald-300 uppercase">{{ appliedPromo.promotion_name }}</span>
                <span class="text-[#553B2D] dark:text-emerald-400 ml-1.5 font-medium">
                  ({{ appliedPromo.discount_type === 'percentage' ? `${appliedPromo.discount_value}%` : localeStore.formatPrice(appliedPromo.discount_value) }})
                </span>
              </div>
              <button
                type="button"
                @click="handleRemovePromo"
                class="text-[#DE1B54] font-semibold hover:underline cursor-pointer text-xs"
              >
                {{ localeStore.t('remove_btn') }}
              </button>
            </div>

            <div v-else class="space-y-2">
              <div class="flex gap-2">
                <input
                  v-model="promoInput"
                  @keyup.enter="handleApplyPromo()"
                  type="text"
                  :placeholder="localeStore.t('enter_promo_placeholder')"
                  class="flex-1 min-w-0 bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-3.5 py-2 text-sm font-mono uppercase text-[#29231F] dark:text-[#FAF3EE] placeholder:normal-case placeholder:font-sans focus:outline-none min-h-[42px]"
                />
                <button
                  type="button"
                  @click="handleApplyPromo()"
                  :disabled="promoLoading || !promoInput.trim()"
                  class="px-4 py-2 bg-[#29231F] dark:bg-[#553B2D] hover:bg-[#DE1B54] disabled:opacity-40 text-white text-xs sm:text-sm font-bold rounded-xl transition cursor-pointer shrink-0"
                >
                  {{ promoLoading ? '...' : localeStore.t('apply_coupon_btn') }}
                </button>
              </div>

              <div v-if="promoError" class="text-xs text-[#DE1B54] font-medium">
                {{ promoError }}
              </div>

              <div class="flex flex-wrap items-center gap-1.5 text-xs">
                <button
                  type="button"
                  @click="handleApplyPromo('KENEAN10')"
                  class="px-2.5 py-1 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#553B2D] dark:text-[#E8D8C4] font-mono font-semibold cursor-pointer"
                >
                  KENEAN10
                </button>
                <button
                  type="button"
                  @click="handleApplyPromo('YETSOM15')"
                  class="px-2.5 py-1 rounded-full bg-[#EEF6F1] dark:bg-emerald-950/50 border border-[#C5DFCF] dark:border-emerald-800 text-[#387A54] dark:text-emerald-300 font-mono font-semibold cursor-pointer"
                >
                  YETSOM15
                </button>
                <button
                  type="button"
                  @click="handleApplyPromo('WELCOME50')"
                  class="px-2.5 py-1 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#553B2D] dark:text-[#E8D8C4] font-mono font-semibold cursor-pointer"
                >
                  WELCOME50
                </button>
              </div>
            </div>
          </div>

          <!-- Totals -->
          <div class="space-y-2.5 pt-3 border-t border-[#EFE6DA] dark:border-[#382318] text-sm">
            <div class="flex justify-between items-center text-[#786B60] dark:text-[#C5B7AF]">
              <span>{{ localeStore.t('items_subtotal') }}</span>
              <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.formatPrice(subtotal) }}</span>
            </div>

            <div class="flex justify-between items-center text-[#786B60] dark:text-[#C5B7AF]">
              <span>{{ localeStore.t('delivery_fee') }}</span>
              <span class="font-semibold" :class="deliveryFee === 0 ? 'text-[#387A54] dark:text-emerald-400' : 'text-[#29231F] dark:text-[#FAF3EE]'">
                {{ deliveryFee === 0 ? localeStore.t('free_label') : localeStore.formatPrice(deliveryFee) }}
              </span>
            </div>

            <div v-if="discount > 0" class="flex justify-between items-center text-[#387A54] dark:text-emerald-400">
              <span>{{ localeStore.t('promo_discount') }}</span>
              <span class="font-semibold">- {{ localeStore.formatPrice(discount) }}</span>
            </div>

            <div class="pt-3 border-t border-[#EFE6DA] dark:border-[#382318] flex justify-between items-baseline">
              <span class="text-base font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('grand_total') }}</span>
              <span class="text-2xl font-heading font-bold text-[#DE1B54]">{{ localeStore.formatPrice(total) }}</span>
            </div>
          </div>

          <!-- Checkout Actions -->
          <div class="space-y-2.5 pt-1">
            <div v-if="!branchStore.isCurrentBranchShoppingEnabled" class="p-3.5 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-2xl text-xs sm:text-sm text-[#DE1B54] dark:text-rose-300 font-semibold space-y-2">
              <p>{{ localeStore.isAmharic ? 'ይህ ቅርንጫፍ በአሁኑ ጊዜ ለግዢ ዝግ ነው።' : 'This branch is currently paused for online orders.' }}</p>
              <button
                type="button"
                @click="branchStore.openPicker()"
                class="w-full py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs sm:text-sm font-bold rounded-xl cursor-pointer"
              >
                {{ localeStore.isAmharic ? 'ወደ ሌላ ቅርንጫፍ ቀይር' : 'Switch Branch' }}
              </button>
            </div>

            <div v-if="cartStore.hasSoldOutItems" class="space-y-2">
              <button
                type="button"
                @click="removeSoldOutItems"
                class="w-full py-2.5 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 text-[#DE1B54] hover:bg-[#DE1B54] hover:text-white text-sm font-bold rounded-2xl transition cursor-pointer"
              >
                {{ localeStore.t('clear_sold_out_btn') }}
              </button>
              <button
                disabled
                class="w-full py-3.5 bg-[#E6DED3] dark:bg-[#241710] text-[#786B60] text-sm font-bold rounded-2xl cursor-not-allowed"
              >
                {{ localeStore.t('remove_sold_out_notice') }}
              </button>
            </div>
            <button
              v-else
              type="button"
              @click="handleProceedToCheckout"
              :disabled="!branchStore.isCurrentBranchShoppingEnabled"
              class="w-full py-3.5 min-h-[50px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-sm sm:text-base font-bold rounded-2xl shadow-sm transition cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ወደ ክፍያ ቀጥል' : 'Proceed to Checkout' }} →
            </button>

            <router-link
              to="/shop"
              class="block w-full py-3 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE] text-sm font-semibold rounded-2xl text-center transition"
            >
              {{ localeStore.t('add_more_items') }}
            </router-link>
          </div>

          <p class="text-center text-xs text-[#786B60] dark:text-[#C5B7AF]">
            {{ localeStore.isAmharic ? 'በቴሌብር፣ በሲቢኢ ብር ወይም በጥሬ ገንዘብ ክፍያ' : 'Pay with Telebirr, CBE Birr, or cash in Dessie' }}
          </p>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import EmptyState from '../../components/EmptyState.vue';
import api from '../../api';
import { useBranchStore } from '../../stores/branch';
import { useCartStore } from '../../stores/cart';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';

const router = useRouter();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const authStore = useAuthStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();

function handleProceedToCheckout() {
  if (!branchStore.isCurrentBranchShoppingEnabled) {
    toastStore.warning(localeStore.isAmharic
      ? 'ይቅርታ፣ ይህ ቅርንጫፍ በአሁኑ ጊዜ ለግዢ ዝግ ነው።'
      : 'Sorry, this branch is currently unavailable for shopping.');
    return;
  }
  if (!authStore.isAuthenticated) {
    toastStore.info(localeStore.isAmharic
      ? 'ወደ ክፍያ ለመቀጠል እባክዎ ይግቡ ወይም ይመዝገቡ።'
      : 'Please sign in or create an account to proceed to checkout.');
    router.push({ path: '/login', query: { redirect: '/checkout' } });
    return;
  }
  router.push('/checkout');
}

const promoInput = ref('');
const promoLoading = ref(false);
const promoError = ref('');

const appliedPromo = computed(() => cartStore.appliedPromo);

const currentBranchName = computed(() => {
  if (branchStore.isAllBranches) return 'All Branches';
  return branchStore.selectedBranch?.branch_name || 'Dessie Branch';
});

onMounted(async () => {
  if (cartStore.items.length > 0 && branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') {
    await cartStore.revalidateForBranch(branchStore.selectedBranchId);
  }
});

const subtotal = computed(() => {
  return cartStore.items.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity)), 0);
});

const deliveryFee = computed(() => {
  return subtotal.value >= 1000 || subtotal.value === 0 ? 0 : 60;
});

const discount = computed(() => {
  return cartStore.discountAmount;
});

const total = computed(() => {
  return Math.max(0, subtotal.value + deliveryFee.value - discount.value);
});

function increaseQty(item) {
  const res = cartStore.updateQuantity(item.product_id, item.quantity + 1);
  if (res && !res.success && res.message) {
    toastStore.error(res.message);
  }
}

function decreaseQty(item) {
  cartStore.updateQuantity(item.product_id, item.quantity - 1);
}

function removeSoldOutItems() {
  cartStore.items = cartStore.items.filter(i => !i.isSoldOut && (i.available || 0) > 0);
  cartStore.save();
  toastStore.info('Sold-out items cleared from your bag.');
}

function switchBranch(alt) {
  branchStore.setSelectedBranch(alt.branch_id);
  toastStore.info(`Switched shopping branch to ${alt.branch_name}.`);
}

async function handleApplyPromo(codeToApply = null) {
  const code = (codeToApply || promoInput.value).trim().toUpperCase();
  if (!code) {
    promoError.value = 'Please enter a coupon code.';
    return;
  }
  promoLoading.value = true;
  promoError.value = '';
  try {
    const res = await api.post('/promotions/validate', {
      code,
      subtotal: subtotal.value,
      branch_id: (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : (cartStore.branchId || null),
    });
    if (res.data?.valid) {
      cartStore.setPromo(res.data);
      promoInput.value = '';
      toastStore.success(res.data.message || `Coupon ${code} applied successfully!`);
    } else {
      promoError.value = res.data?.message || 'Invalid promotion code.';
    }
  } catch (err) {
    promoError.value = err.response?.data?.message || 'Invalid or expired promotion code.';
  } finally {
    promoLoading.value = false;
  }
}

function handleRemovePromo() {
  cartStore.removePromo();
  toastStore.info('Promotion removed.');
}
</script>
