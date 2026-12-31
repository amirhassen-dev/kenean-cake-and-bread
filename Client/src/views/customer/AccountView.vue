<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-6 sm:py-8 space-y-6">

      <!-- 1. CLEAN PROFILE HEADER CARD (Replaces tall multi-widget sidebar) -->
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-7 shadow-2xs space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
          <!-- Identity & Avatar -->
          <div class="flex items-center gap-4 min-w-0">
            <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] flex items-center justify-center shrink-0 overflow-hidden group">
              <img
                v-if="authStore.user?.avatar_url"
                :src="authStore.user.avatar_url"
                alt="Profile Photo"
                class="w-full h-full object-cover"
              />
              <SvgIcon v-else name="user" class="w-8 h-8 text-[#553B2D] dark:text-[#C5B7AF]" />

              <button
                type="button"
                @click="customerFileInputRef?.click()"
                class="absolute inset-0 bg-black/55 text-white flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer text-xs font-semibold"
                title="Change Photo"
              >
                <SvgIcon name="camera" class="w-4 h-4" />
              </button>
            </div>

            <input
              ref="customerFileInputRef"
              type="file"
              accept="image/*"
              class="hidden"
              @change="uploadCustomerPhoto"
            />

            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl sm:text-3xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] truncate">
                  {{ userName }}
                </h1>
                <span
                  v-if="authStore.user?.email_verified_at"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EEF6F1] dark:bg-emerald-950/50 text-[#387A54] dark:text-emerald-400"
                >
                  <SvgIcon name="check" class="w-3 h-3" />
                  <span>{{ localeStore.isAmharic ? 'የተረጋገጠ' : 'Verified' }}</span>
                </span>
                <span
                  v-else
                  class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FAF0F0] dark:bg-rose-950/40 text-[#DE1B54]"
                >
                  {{ localeStore.isAmharic ? 'ያልተረጋገጠ' : 'Unverified email' }}
                </span>
              </div>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] truncate mt-0.5">
                {{ userEmail }}<span v-if="authStore.user?.phone"> &middot; {{ authStore.user.phone }}</span>
              </p>
            </div>
          </div>

          <!-- Active Branch & Sign Out -->
          <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto shrink-0">
            <button
              type="button"
              @click="branchStore.openPicker()"
              class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4] transition cursor-pointer"
            >
              <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.tBranch(currentBranchName) }}</span>
            </button>

            <button
              type="button"
              @click="handleLogout"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-[#E8C4C4] dark:border-rose-900/60 hover:bg-[#FAF0F0] text-sm font-semibold text-[#DE1B54] transition cursor-pointer"
            >
              <SvgIcon name="log-out" class="w-4 h-4" />
              <span>{{ localeStore.t('logout') }}</span>
            </button>
          </div>
        </div>

        <!-- Compact Email Verification Bar (Only if email not verified yet) -->
        <div
          v-if="!authStore.user?.email_verified_at"
          class="p-3.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm"
        >
          <div class="text-[#553B2D] dark:text-[#E8D8C4]">
            {{ localeStore.isAmharic
              ? 'ከዚህ በፊት ያለ መለያ ያዘዟቸውን ትዕዛዞች ለማገናኘት ኢሜይልዎን ያረጋግጡ።'
              : 'Verify your email to link any past guest orders to your account.' }}
          </div>
          <div v-if="!showVerificationInput" class="shrink-0">
            <button
              type="button"
              @click="requestVerificationCode"
              :disabled="sendingCode"
              class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs sm:text-sm font-bold rounded-full cursor-pointer disabled:opacity-50"
            >
              {{ sendingCode ? (localeStore.isAmharic ? 'በመላክ ላይ...' : 'Sending...') : (localeStore.isAmharic ? 'ኮድ ላክ' : 'Send verification code') }}
            </button>
          </div>
          <div v-else class="flex flex-wrap items-center gap-2 shrink-0">
            <input
              v-model="verificationCode"
              type="text"
              inputmode="numeric"
              maxlength="6"
              placeholder="6-digit OTP"
              class="w-32 px-3 py-1.5 bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-xl text-sm font-mono font-bold text-center tracking-widest focus:outline-none focus:border-[#DE1B54]"
            />
            <button
              type="button"
              @click="submitVerificationCode"
              :disabled="verifyingCode || verificationCode.replace(/\D/g, '').length !== 6"
              class="px-4 py-1.5 bg-[#387A54] text-white font-bold rounded-xl text-sm cursor-pointer disabled:opacity-50"
            >
              {{ verifyingCode ? '...' : (localeStore.isAmharic ? 'አረጋግጥ' : 'Verify') }}
            </button>
            <button
              type="button"
              @click="requestVerificationCode"
              :disabled="sendingCode || resendCooldown > 0"
              class="text-xs font-semibold cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
              :class="resendCooldown > 0 ? 'text-[#786B60] dark:text-[#C5B7AF]' : 'text-[#DE1B54] hover:underline'"
            >
              {{ resendCooldown > 0
                ? (localeStore.isAmharic ? `${resendCooldown}ሰ ይጠብቁ` : `Resend in ${resendCooldown}s`)
                : (localeStore.isAmharic ? 'እንደገና ላክ' : 'Resend') }}
            </button>
          </div>
        </div>

        <!-- Clean Horizontal Tab Navigation -->
        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#EFE6DA] dark:border-[#382318]">
          <button
            type="button"
            @click="activeTab = 'orders'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2"
            :class="activeTab === 'orders'
              ? 'bg-[#DE1B54] text-white shadow-2xs'
              : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54]'"
          >
            <SvgIcon name="package" class="w-4 h-4" />
            <span>{{ localeStore.t('order_history_tab') }}</span>
            <span v-if="orders.length > 0" class="text-xs opacity-90">({{ orders.length }})</span>
          </button>

          <button
            type="button"
            @click="activeTab = 'custom_cakes'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2"
            :class="activeTab === 'custom_cakes'
              ? 'bg-[#DE1B54] text-white shadow-2xs'
              : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54]'"
          >
            <SvgIcon name="cake" class="w-4 h-4" />
            <span>{{ localeStore.t('custom_cakes_tab') }}</span>
            <span
              v-if="pendingQuotesCount > 0"
              class="px-2 py-0.5 rounded-full text-xs font-bold bg-white/25"
            >
              {{ pendingQuotesCount }}
            </span>
          </button>

          <button
            type="button"
            @click="activeTab = 'wishlist'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2"
            :class="activeTab === 'wishlist'
              ? 'bg-[#DE1B54] text-white shadow-2xs'
              : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54]'"
          >
            <SvgIcon name="heart" class="w-4 h-4" />
            <span>{{ localeStore.t('wishlist_tab') }}</span>
            <span v-if="wishlistStore.count > 0" class="text-xs opacity-90">({{ wishlistStore.count }})</span>
          </button>

          <button
            type="button"
            @click="activeTab = 'addresses'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2"
            :class="activeTab === 'addresses'
              ? 'bg-[#DE1B54] text-white shadow-2xs'
              : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54]'"
          >
            <SvgIcon name="map-pin" class="w-4 h-4" />
            <span>{{ localeStore.t('saved_addresses_tab') }}</span>
          </button>

          <button
            type="button"
            @click="activeTab = 'settings'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2"
            :class="activeTab === 'settings'
              ? 'bg-[#DE1B54] text-white shadow-2xs'
              : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54]'"
          >
            <SvgIcon name="settings" class="w-4 h-4" />
            <span>{{ localeStore.t('profile_settings_tab') }}</span>
          </button>
        </div>
      </div>

      <!-- 2. TAB PANEL CONTENT -->
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-8 shadow-2xs min-h-[420px]">

        <!-- TAB A: ORDERS HISTORY -->
        <div v-if="activeTab === 'orders'" class="space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
            <div>
              <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የትዕዛዝ ታሪኬ' : 'Order History' }}
              </h2>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic ? 'የትዕዛዝ ሁኔታን እና ደረሰኞችን ይከታተሉ' : 'Track live preparation progress and view official receipts' }}
              </p>
            </div>
            <div class="flex items-center gap-2.5">
              <button
                type="button"
                @click="loadData"
                :disabled="isLoadingOrders"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold rounded-full transition cursor-pointer disabled:opacity-50"
              >
                <SvgIcon name="refresh-cw" :class="['w-4 h-4', { 'animate-spin': isLoadingOrders }]" />
                <span>{{ isLoadingOrders ? (localeStore.isAmharic ? 'በማደስ ላይ...' : 'Syncing...') : (localeStore.isAmharic ? 'አድስ' : 'Refresh') }}</span>
              </button>
              <router-link
                to="/shop"
                class="px-5 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full transition"
              >
                {{ localeStore.isAmharic ? '+ አዲስ ትዕዛዝ' : '+ Order Bakes' }}
              </router-link>
            </div>
          </div>

          <!-- Filter Pills -->
          <div v-if="orders.length > 0" class="flex flex-wrap items-center gap-2 text-sm">
            <button
              type="button"
              @click="orderFilter = 'all'"
              class="px-3.5 py-1.5 rounded-full font-semibold transition cursor-pointer"
              :class="orderFilter === 'all' ? 'bg-[#29231F] dark:bg-[#DE1B54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
            >
              {{ localeStore.isAmharic ? `ሁሉም (${orders.length})` : `All (${orders.length})` }}
            </button>
            <button
              type="button"
              @click="orderFilter = 'active'"
              class="px-3.5 py-1.5 rounded-full font-semibold transition cursor-pointer"
              :class="orderFilter === 'active' ? 'bg-[#DE1B54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
            >
              {{ localeStore.isAmharic ? `በሂደት ላይ (${activeOrdersCount})` : `Active (${activeOrdersCount})` }}
            </button>
            <button
              type="button"
              @click="orderFilter = 'completed'"
              class="px-3.5 py-1.5 rounded-full font-semibold transition cursor-pointer"
              :class="orderFilter === 'completed' ? 'bg-[#387A54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
            >
              {{ localeStore.isAmharic ? `የተጠናቀቁ (${completedOrdersCount})` : `Completed (${completedOrdersCount})` }}
            </button>
            <button
              type="button"
              @click="orderFilter = 'cancelled'"
              class="px-3.5 py-1.5 rounded-full font-semibold transition cursor-pointer"
              :class="orderFilter === 'cancelled' ? 'bg-[#DE1B54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
            >
              {{ localeStore.isAmharic ? `የተሰረዙ (${cancelledOrdersCount})` : `Cancelled (${cancelledOrdersCount})` }}
            </button>

            <button
              v-if="(completedOrdersCount + cancelledOrdersCount) > 0"
              type="button"
              @click="handleClearFinishedOrders"
              class="ml-auto text-xs sm:text-sm font-semibold text-[#DE1B54] hover:underline cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ያለቁትን አጽዳ' : 'Clear finished' }}
            </button>
          </div>

          <!-- Loading Skeleton -->
          <div v-if="isLoadingOrders" class="space-y-4">
            <div v-for="n in 2" :key="n" class="p-6 rounded-2xl border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] animate-pulse space-y-3">
              <div class="h-5 bg-[#E6DED3] dark:bg-[#382318] rounded w-1/3"></div>
              <div class="h-4 bg-[#E6DED3] dark:bg-[#382318] rounded w-2/3"></div>
            </div>
          </div>

          <!-- Empty Orders -->
          <div v-else-if="displayOrders.length === 0" class="text-center py-14 space-y-3">
            <SvgIcon name="croissant" class="w-10 h-10 mx-auto text-[#DE1B54]" />
            <h3 class="font-heading font-bold text-xl text-[#29231F] dark:text-[#FAF3EE]">
              {{ orderFilter === 'all'
                ? (localeStore.isAmharic ? 'እስካሁን ምንም ትዕዛዝ አልተሰጠም' : 'No Orders Yet')
                : (localeStore.isAmharic ? 'በዚህ ማጣሪያ ምንም ትዕዛዝ የለም' : `No ${orderFilter} orders`) }}
            </h3>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
              {{ localeStore.isAmharic ? 'ትኩስ ኬኮችን እና ዳቦዎችን ከቅርንጫፎቻችን ይዘዙ።' : 'Explore fresh cakes, pastries, and daily breads from our Dessie branches.' }}
            </p>
            <router-link to="/shop" class="inline-block px-6 py-2.5 bg-[#DE1B54] text-white text-sm font-bold rounded-full">
              {{ localeStore.isAmharic ? 'ካታሎግ ይመልከቱ' : 'Browse Menu' }}
            </router-link>
          </div>

          <!-- Streamlined Order Cards (No heavy triple nested boxes) -->
          <div v-else class="space-y-4">
            <div
              v-for="order in paginatedOrders"
              :key="order.order_number"
              class="p-5 sm:p-6 rounded-2xl border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] space-y-4"
            >
              <!-- Card Top -->
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">#{{ order.order_number }}</span>
                    <span
                      class="px-3 py-0.5 rounded-full text-xs font-semibold capitalize"
                      :class="statusBadgeClass(order.order_status)"
                    >
                      {{ tOrderStatus(order.order_status) }}
                    </span>
                    <span class="text-xs font-medium text-[#786B60] dark:text-[#C5B7AF]">
                      {{ order.fulfillment_method === 'Delivery' ? (localeStore.isAmharic ? 'ማድረሻ' : 'Delivery') : (localeStore.isAmharic ? 'መውሰጃ' : 'Pickup') }}
                    </span>
                  </div>
                  <div class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                    {{ order.date_formatted }} &middot; {{ localeStore.tBranch(order.branch_name) }}
                  </div>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3">
                  <span class="text-lg font-heading font-bold text-[#DE1B54]">
                    {{ localeStore.formatPrice(order.total_amount) }}
                  </span>
                  <router-link
                    :to="`/orders/${order.order_number}`"
                    class="px-4 py-2 bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] rounded-full transition"
                  >
                    {{ localeStore.isAmharic ? 'ክትትል እና ደረሰኝ' : 'Track & Receipt' }} →
                  </router-link>
                </div>
              </div>

              <!-- Slim Single Progress Bar -->
              <div v-if="order.order_status !== 'Cancelled'" class="space-y-1.5">
                <div class="flex justify-between items-center text-xs sm:text-sm">
                  <span class="font-medium text-[#553B2D] dark:text-[#E8D8C4]">
                    {{ getOrderProgressMessage(order.order_status, order.fulfillment_method) }}
                  </span>
                  <span class="font-semibold text-[#786B60] dark:text-[#C5B7AF] shrink-0 ml-2">
                    {{ localeStore.isAmharic ? `ደረጃ ${Math.max(1, order.current_step)}/5` : `Step ${Math.max(1, order.current_step)} of 5` }}
                  </span>
                </div>
                <div class="w-full h-1.5 rounded-full bg-white dark:bg-[#170E0A] overflow-hidden border border-[#E6DED3] dark:border-[#382318]">
                  <div
                    class="h-full transition-all duration-500 rounded-full"
                    :class="order.current_step >= 5 ? 'bg-[#387A54]' : 'bg-[#DE1B54]'"
                    :style="{ width: Math.max(10, (Math.max(1, order.current_step) / 5) * 100) + '%' }"
                  ></div>
                </div>
              </div>

              <!-- Compact Summary Footer + Details Accordion Trigger -->
              <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#E6DED3] dark:border-[#382318] text-sm">
                <span class="text-[#553B2D] dark:text-[#C5B7AF] truncate max-w-lg">
                  {{ order.items_summary }}
                </span>

                <div class="flex items-center gap-3 shrink-0">
                  <button
                    v-if="['Completed', 'Delivered', 'Cancelled'].includes(order.order_status)"
                    type="button"
                    @click.stop="handleDeleteOrder(order)"
                    class="text-xs font-semibold text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'አስወግድ' : 'Remove' }}
                  </button>
                  <button
                    type="button"
                    @click="toggleOrderExpansion(order.order_id)"
                    class="text-xs sm:text-sm font-bold text-[#DE1B54] hover:underline cursor-pointer"
                  >
                    {{ expandedOrders[order.order_id]
                      ? (localeStore.isAmharic ? 'ዝርዝር ደብቅ ▲' : 'Hide items ▲')
                      : (localeStore.isAmharic ? 'ዝርዝር ይመልከቱ ▼' : 'Order details ▼') }}
                  </button>
                </div>
              </div>

              <!-- Expanded Details -->
              <div v-if="expandedOrders[order.order_id]" class="pt-3 border-t border-[#E6DED3] dark:border-[#382318] space-y-4">
                <div class="bg-white dark:bg-[#1E120B] rounded-2xl border border-[#E6DED3] dark:border-[#382318] divide-y divide-[#EFE6DA] dark:divide-[#382318]">
                  <div v-for="item in order.items" :key="item.order_item_id" class="px-4 py-3 flex justify-between text-sm">
                    <span class="font-medium">{{ item.quantity }}&times; {{ localeStore.tProduct(item.product_name) }}</span>
                    <span class="font-bold">{{ localeStore.formatPrice(item.subtotal) }}</span>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm bg-white dark:bg-[#1E120B] p-4 rounded-2xl border border-[#E6DED3] dark:border-[#382318]">
                  <div>
                    <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ክፍያ' : 'Payment' }}</span>
                    <div class="font-semibold">{{ tPaymentMethod(order.payment?.payment_method) }} &middot; {{ tPaymentStatus(order.payment?.payment_status) }}</div>
                  </div>
                  <div>
                    <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ቅርንጫፍ' : 'Branch' }}</span>
                    <div class="font-semibold">{{ localeStore.tBranch(order.branch_name) }}<span v-if="order.branch_phone"> &middot; {{ order.branch_phone }}</span></div>
                  </div>
                </div>
              </div>
            </div>

            <PaginationBar
              v-if="displayOrders.length > 0"
              v-model:currentPage="currentOrderPage"
              v-model:perPage="orderPerPage"
              :totalItems="displayOrders.length"
              :perPageOptions="orderPerPageOptions"
              itemName="orders"
              itemNameAm="ትዕዛዞች"
              class="pt-4"
            />
          </div>
        </div>

        <!-- TAB B: CUSTOM CAKES & QUOTES -->
        <div v-else-if="activeTab === 'custom_cakes'" class="space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
            <div>
              <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የልዩ ትዕዛዝ ኬኮች እና የዋጋ ግምቶች' : 'Custom Cake Requests' }}
              </h2>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic ? 'የጋጋሪውን የዋጋ ግምት ይገምግሙ እና ያረጋግጡ' : 'Review bakery quotations, confirm deposits, and track custom cake progress' }}
              </p>
            </div>
            <router-link to="/custom-cake" class="px-5 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full transition self-start sm:self-auto">
              {{ localeStore.isAmharic ? '+ አዲስ ኬክ ይንደፉ' : '+ Design New Cake' }}
            </router-link>
          </div>

          <div v-if="customCakes.length === 0" class="py-14 text-center space-y-3">
            <SvgIcon name="cake" class="w-10 h-10 mx-auto text-[#DE1B54]" />
            <h3 class="font-heading font-bold text-xl">{{ localeStore.isAmharic ? 'ምንም የልዩ ኬክ ጥያቄ የለም' : 'No Custom Cake Requests Yet' }}</h3>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
              {{ localeStore.isAmharic ? 'ለሰርግ፣ ለልደት ወይም ለበዓል የራስዎን ኬክ በ3D ስቱዲዮ ይንደፉ።' : 'Design a birthday, wedding, or anniversary cake in our 3D Custom Cake Studio.' }}
            </p>
            <router-link to="/custom-cake" class="inline-block px-6 py-2.5 bg-[#DE1B54] text-white text-sm font-bold rounded-full">
              {{ localeStore.isAmharic ? '3D ስቱዲዮ ክፈት' : 'Open Cake Studio' }}
            </router-link>
          </div>

          <div v-else class="space-y-4">
            <div
              v-for="cake in customCakes"
              :key="cake.request_id"
              class="p-5 sm:p-6 rounded-2xl border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] space-y-4"
            >
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6DED3] dark:border-[#382318] pb-3">
                <div class="flex items-start gap-3">
                  <img
                    v-if="cake.snapshot_url || cake.images?.[0]?.image_url"
                    :src="cake.snapshot_url || cake.images?.[0]?.image_url"
                    alt="Custom Cake Design"
                    @click="zoomImage = cake.snapshot_url || cake.images?.[0]?.image_url"
                    class="w-12 h-12 rounded-xl object-cover border border-[#E6DED3] dark:border-[#382318] bg-white shrink-0 cursor-pointer hover:opacity-90"
                  />
                  <div>
                    <span class="font-mono font-bold text-base">#{{ cake.request_number }}</span>
                    <span class="text-sm text-[#786B60] dark:text-[#C5B7AF] ml-2">
                      {{ localeStore.tBranch(cake.branch?.branch_name || 'Main Branch - Dessie Piazza') }}
                    </span>
                    <div class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
                      {{ localeStore.isAmharic ? 'የሚያስፈልግበት ቀን:' : 'Needed by:' }} <strong>{{ cake.needed_by }}</strong>
                    </div>
                  </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize self-start sm:self-auto" :class="customCakeStatusBadge(cake.status)">
                  {{ tOrderStatus(cake.status) }}
                </span>
              </div>

              <!-- Slim Custom Cake Lifecycle Bar -->
              <div v-if="!['Rejected', 'Cancelled'].includes(cake.status)" class="grid grid-cols-4 gap-1.5">
                <div
                  v-for="(lbl, idx) in customCakeLifecycleSteps"
                  :key="lbl"
                  class="space-y-1"
                >
                  <div
                    class="h-1.5 rounded-full transition-colors"
                    :class="idx < getCustomCakeStep(cake.status) ? 'bg-[#387A54]' : (idx === getCustomCakeStep(cake.status) ? 'bg-[#DE1B54]' : 'bg-[#E6DED3] dark:bg-[#382318]')"
                  ></div>
                  <div class="text-[11px] font-semibold truncate" :class="idx <= getCustomCakeStep(cake.status) ? 'text-[#29231F] dark:text-[#FAF3EE]' : 'text-[#9A8B7E]'">
                    {{ lbl }}
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm bg-white dark:bg-[#1E120B] p-4 rounded-xl border border-[#E6DED3] dark:border-[#382318]">
                <div>
                  <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'መጠን እና ጣዕም' : 'Size & Flavor' }}</span>
                  <div class="font-semibold">{{ cake.cake_size }} &middot; {{ cake.flavor }}</div>
                </div>
                <div>
                  <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'በኬኩ ላይ መልዕክት' : 'Inscription' }}</span>
                  <div class="font-semibold">{{ cake.message || (localeStore.isAmharic ? 'የለም' : 'None') }}</div>
                </div>
                <div v-if="cake.design" class="sm:col-span-2">
                  <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'የዲዛይን መግለጫ' : 'Design Notes' }}</span>
                  <div>{{ cake.design }}</div>
                </div>
              </div>

              <div v-if="cake.images && cake.images.length > 0" class="flex gap-2 overflow-x-auto pb-1">
                <img
                  v-for="(img, idx) in cake.images"
                  :key="idx"
                  :src="img.image_url"
                  alt="Reference photo"
                  @click="zoomImage = img.image_url"
                  class="w-16 h-16 object-cover rounded-xl border border-[#E6DED3] dark:border-[#382318] shrink-0 cursor-pointer"
                />
              </div>

              <!-- Quoted State Actions -->
              <div v-if="cake.status === 'Quoted'" class="p-4 bg-white dark:bg-[#1E120B] rounded-2xl border border-[#DE1B54]/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                  <div class="text-xs font-semibold text-[#786B60]">{{ localeStore.isAmharic ? 'የቅርንጫፉ የዋጋ ግምት' : 'Official Branch Quote' }} &middot; QT-{{ cake.request_number }}</div>
                  <div class="text-2xl font-heading font-bold text-[#DE1B54]">{{ localeStore.formatPrice(cake.quoted_price) }}</div>
                  <div class="text-xs font-semibold text-[#387A54] dark:text-emerald-400">
                    {{ cake.deposit_required_percentage || 50 }}% Deposit: ETB {{ ((Number(cake.quoted_price) * (Number(cake.deposit_required_percentage) || 50)) / 100).toLocaleString() }}
                  </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    @click="openQuotationModal(cake)"
                    class="px-3.5 py-2 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold rounded-xl cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'ደረሰኝ እይ' : 'Quote Slip' }}
                  </button>
                  <button
                    type="button"
                    @click="openCakePaymentModal(cake)"
                    class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-xl cursor-pointer shadow-xs"
                  >
                    {{ localeStore.isAmharic ? 'አጽድቅ እና ክፈል' : 'Accept & Pay' }} &rarr;
                  </button>
                  <button
                    type="button"
                    @click="cancelCake(cake)"
                    class="px-3 py-2 text-sm font-semibold text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'ሰርዝ' : 'Decline' }}
                  </button>
                </div>
              </div>

              <div v-else-if="cake.status === 'Rejected'" class="p-3.5 rounded-xl bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] text-sm text-[#DE1B54]">
                <strong>{{ localeStore.isAmharic ? 'ተቀባይነት አላገኘም:' : 'Declined:' }}</strong>
                {{ cake.rejection_reason || 'Bakery capacity full for selected date.' }}
              </div>

              <div v-else class="flex flex-wrap items-center justify-between gap-2 text-sm text-[#553B2D] dark:text-[#C5B7AF]">
                <div class="flex flex-wrap items-center gap-2">
                  <span>
                    {{ cake.status === 'Ready'
                      ? (localeStore.isAmharic ? 'ልዩ ኬክዎ ተዘጋጅቷል!' : 'Your custom cake is ready!')
                      : (cake.status === 'Preparing'
                          ? (localeStore.isAmharic ? 'ጋጋሪዎቻችን ኬክዎን እያዘጋጁ ነው' : 'Our bakers are crafting your custom cake')
                          : (cake.status === 'Confirmed'
                              ? (localeStore.isAmharic ? `ተረጋግጧል ለ ${cake.needed_by}` : `Confirmed for ${cake.needed_by}`)
                              : (cake.status === 'Delivered' || cake.status === 'Picked up'
                                  ? (localeStore.isAmharic ? 'ትዕዛዙ ተጠናቋል' : 'Order completed')
                                  : (localeStore.isAmharic ? 'በቅርንጫፉ በመገምገም ላይ' : 'Under review by branch baker')))) }}
                  </span>
                  <span
                    v-if="Number(cake.deposit_paid) > 0"
                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EEF6F1] text-[#387A54] dark:bg-emerald-950/50 dark:text-emerald-400"
                  >
                    Paid {{ localeStore.formatPrice(cake.deposit_paid) }}<template v-if="cake.design_config?.customer_payment?.payment_method"> ({{ cake.design_config.customer_payment.payment_method }})</template>
                  </span>
                </div>
                <div class="flex items-center gap-3">
                  <button
                    v-if="cake.quoted_price"
                    type="button"
                    @click="openQuotationModal(cake)"
                    class="text-xs font-semibold text-[#553B2D] dark:text-[#C5B7AF] hover:underline cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'ደረሰኝ እይ' : 'Quote Slip' }}
                  </button>
                  <button
                    v-if="cake.status === 'Submitted' || cake.status === 'Confirmed'"
                    type="button"
                    @click="cancelCake(cake)"
                    class="text-xs font-semibold text-[#DE1B54] hover:underline cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'ጥያቄ ሰርዝ' : 'Cancel request' }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB C: WISHLIST -->
        <div v-else-if="activeTab === 'wishlist'" class="space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
            <div>
              <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የምኞት ዝርዝሬ' : 'Saved Favorites' }}
              </h2>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic ? 'በከነአን ኬክ እና ዳቦ የመረጧቸው ምርቶች' : 'Your favorite cakes, breads, and pastries at Kenean' }}
              </p>
            </div>
            <div class="flex items-center gap-3">
              <button v-if="wishlistStore.count > 0" type="button" @click="clearAllWishlist" class="text-sm font-semibold text-[#DE1B54] hover:underline cursor-pointer">
                {{ localeStore.isAmharic ? 'ሁሉንም አጽዳ' : 'Clear all' }}
              </button>
              <router-link to="/shop" class="px-5 py-2 bg-[#DE1B54] text-white text-sm font-bold rounded-full">
                {{ localeStore.isAmharic ? 'ሱቅ ክፈት' : 'Browse Shop' }}
              </router-link>
            </div>
          </div>

          <div v-if="wishlistProducts.length === 0" class="py-14 text-center space-y-3">
            <SvgIcon name="heart" class="w-10 h-10 mx-auto text-[#DE1B54]" />
            <h3 class="font-heading font-bold text-xl">{{ localeStore.isAmharic ? 'የምኞት ዝርዝርዎ ባዶ ነው' : 'No Saved Items Yet' }}</h3>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
              {{ localeStore.isAmharic ? 'የሚወዱትን ምርት ለማስቀመጥ የልብ ምልክቱን ይጫኑ።' : 'Tap the heart icon on any cake or bread to save it for quick ordering later.' }}
            </p>
          </div>

          <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
              v-for="item in wishlistProducts"
              :key="item.product_id"
              class="bg-[#FAF7F3] dark:bg-[#241710] rounded-2xl border border-[#E6DED3] dark:border-[#382318] p-3.5 flex flex-col justify-between space-y-3"
            >
              <div class="space-y-3">
                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-white">
                  <img :src="getWishlistImage(item)" :alt="item.product_name" class="w-full h-full object-cover" />
                  <button
                    type="button"
                    @click.stop="removeWishlistItem(item.product_id)"
                    class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/95 text-[#DE1B54] flex items-center justify-center shadow-xs cursor-pointer"
                    :title="localeStore.isAmharic ? 'አስወግድ' : 'Remove'"
                  >
                    <SvgIcon name="x" class="w-4 h-4" />
                  </button>
                </div>

                <router-link :to="`/product/${item.product_id}`" class="font-product font-bold text-base text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] block truncate">
                  {{ localeStore.tProduct(item.product_name) }}
                </router-link>
              </div>

              <div class="flex items-center justify-between pt-2 border-t border-[#E6DED3] dark:border-[#382318]">
                <span class="text-base font-bold text-[#DE1B54]">{{ localeStore.formatPrice(item.resolved_price || item.base_price || 0) }}</span>
                <button
                  type="button"
                  @click="addWishlistToCart(item)"
                  class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs sm:text-sm font-bold rounded-xl cursor-pointer"
                >
                  {{ localeStore.isAmharic ? 'ወደ ቅርጫት' : 'Add to Bag' }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB D: SAVED DESSIE ADDRESSES -->
        <div v-else-if="activeTab === 'addresses'" class="space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
            <div>
              <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የተቀመጡ የደሴ አድራሻዎች' : 'Saved Dessie Addresses' }}
              </h2>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic ? 'በደሴ ውስጥ ፈጣን ማድረሻ ለማግኘት አድራሻዎችን ያስቀምጡ' : 'Used for one-click delivery across Dessie' }}
              </p>
            </div>
            <button type="button" @click="showAddressModal = true" class="px-5 py-2 bg-[#DE1B54] text-white text-sm font-bold rounded-full cursor-pointer self-start sm:self-auto">
              {{ localeStore.isAmharic ? '+ አድራሻ ጨምር' : '+ Add Address' }}
            </button>
          </div>

          <div v-if="addresses.length === 0" class="py-12 text-center space-y-3">
            <SvgIcon name="map-pin" class="w-9 h-9 mx-auto text-[#DE1B54]" />
            <div class="font-heading font-bold text-lg">{{ localeStore.isAmharic ? 'ምንም የተቀመጠ አድራሻ የለም' : 'No Saved Addresses Yet' }}</div>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
              {{ localeStore.isAmharic ? 'የቤት ወይም የስራ ቦታ አድራሻዎን ያስቀምጡ።' : 'Save your Dessie home, office, or venue address for faster checkout.' }}
            </p>
          </div>

          <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div
              v-for="addr in addresses"
              :key="addr.address_id"
              class="p-5 rounded-2xl border space-y-2 text-sm"
              :class="addr.is_default
                ? 'bg-[#FFF5F7] dark:bg-[#241710] border-[#DE1B54]/40'
                : 'bg-[#FAF7F3] dark:bg-[#241710] border-[#E6DED3] dark:border-[#382318]'"
            >
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-[#29231F] dark:text-[#FAF3EE]">
                  {{ addr.region || 'Dessie' }}
                </span>
                <span v-if="addr.is_default" class="text-xs font-bold text-[#387A54] dark:text-emerald-400">
                  {{ localeStore.isAmharic ? 'ነባሪ አድራሻ' : 'Default' }}
                </span>
                <button v-else type="button" @click="makeDefaultAddress(addr.address_id)" class="text-xs font-semibold text-[#DE1B54] hover:underline cursor-pointer">
                  {{ localeStore.isAmharic ? 'ነባሪ አድርግ' : 'Set Default' }}
                </button>
              </div>
              <p class="text-[#553B2D] dark:text-[#E8D8C4]">
                {{ addr.street }} &middot; {{ addr.city || 'Dessie' }}
              </p>
              <p v-if="addr.notes" class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ addr.notes }}</p>
              <div class="pt-2 border-t border-[#E6DED3] dark:border-[#382318] flex justify-end">
                <button type="button" @click="deleteAddress(addr.address_id)" class="text-xs font-semibold text-[#DE1B54] hover:underline cursor-pointer">
                  {{ localeStore.isAmharic ? 'አስወግድ' : 'Remove' }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB E: PROFILE & SECURITY SETTINGS -->
        <div v-else-if="activeTab === 'settings'" class="space-y-8">
          <div class="border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
            <h2 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የመገለጫ እና የደህንነት ቅንብሮች' : 'Profile & Settings' }}
            </h2>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'ስምዎን፣ የኢትዮጵያ ስልክ ቁጥርዎን እና የቋንቋ ምርጫዎን ያስተዳድሩ' : 'Your account details are automatically tracked at checkout' }}
            </p>
          </div>

          <form @submit.prevent="saveProfile" class="space-y-4">
            <div class="flex flex-wrap items-center gap-3 pb-2">
              <button
                type="button"
                @click="customerFileInputRef?.click()"
                class="px-4 py-2 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold rounded-full transition cursor-pointer"
              >
                {{ localeStore.isAmharic ? 'የመገለጫ ፎቶ ቀይር' : 'Change Photo' }}
              </button>
              <button
                v-if="authStore.user?.avatar_url"
                type="button"
                @click="removeCustomerPhoto"
                class="px-4 py-2 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] text-sm font-semibold text-[#DE1B54] rounded-full transition cursor-pointer"
              >
                {{ localeStore.isAmharic ? 'ፎቶ አስወግድ' : 'Remove Photo' }}
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold mb-1.5">{{ localeStore.isAmharic ? 'ሙሉ ስም' : 'Full Name' }}</label>
                <input
                  v-model="editName"
                  type="text"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 text-sm focus:outline-none min-h-[44px]"
                  required
                />
              </div>

              <div>
                <label class="block text-sm font-semibold mb-1.5">{{ localeStore.isAmharic ? 'ኢሜይል' : 'Email Address' }}</label>
                <input
                  :value="userEmail"
                  disabled
                  class="w-full bg-[#F8F3EA] dark:bg-[#170E0A] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-4 py-2.5 text-sm text-[#786B60] cursor-not-allowed min-h-[44px]"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold mb-1.5">{{ localeStore.isAmharic ? 'የኢትዮጵያ ስልክ ቁጥር' : 'Phone Number' }}</label>
                <input
                  v-model="editPhone"
                  type="text"
                  placeholder="+251 9XX XXX XXX"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 text-sm focus:outline-none min-h-[44px]"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold mb-1.5">{{ localeStore.isAmharic ? 'ቋንቋ' : 'Language' }}</label>
                <select
                  v-model="localeStore.currentLocale"
                  @change="localeStore.setLocale(localeStore.currentLocale)"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 text-sm focus:outline-none min-h-[44px]"
                >
                  <option value="en">English (US)</option>
                  <option value="am">አማርኛ (Amharic)</option>
                </select>
              </div>
            </div>

            <button
              type="submit"
              :disabled="savingProfile"
              class="px-6 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-sm font-bold rounded-full cursor-pointer"
            >
              {{ savingProfile ? (localeStore.isAmharic ? 'በማስቀመጥ ላይ...' : 'Saving...') : (localeStore.isAmharic ? 'ለውጦችን አስቀምጥ' : 'Save Changes') }}
            </button>
          </form>

          <!-- Password Change -->
          <div class="pt-6 border-t border-[#EFE6DA] dark:border-[#382318] space-y-4">
            <h3 class="text-base font-heading font-bold">{{ localeStore.isAmharic ? 'የይለፍ ቃል ይቀይሩ' : 'Update Password' }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <input
                v-model="currentPassword"
                type="password"
                :placeholder="localeStore.isAmharic ? 'የአሁኑ የይለፍ ቃል' : 'Current password'"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-4 py-2.5 text-sm min-h-[44px]"
              />
              <input
                v-model="newPassword"
                type="password"
                :placeholder="localeStore.isAmharic ? 'አዲስ (ቢያንስ 8 ፊደላት)' : 'New (min 8 chars)'"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-4 py-2.5 text-sm min-h-[44px]"
              />
              <input
                v-model="confirmPassword"
                type="password"
                :placeholder="localeStore.isAmharic ? 'አዲሱን ያረጋግጡ' : 'Confirm new password'"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-4 py-2.5 text-sm min-h-[44px]"
              />
            </div>
            <button
              type="button"
              @click="updatePassword"
              :disabled="updatingPassword"
              class="px-5 py-2.5 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-bold rounded-full cursor-pointer disabled:opacity-50"
            >
              {{ updatingPassword ? '...' : (localeStore.isAmharic ? 'የይለፍ ቃል አዘምን' : 'Update Password') }}
            </button>
          </div>

          <!-- Push Alerts -->
          <div class="pt-6 border-t border-[#EFE6DA] dark:border-[#382318] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h3 class="text-base font-heading font-bold">{{ localeStore.isAmharic ? 'የቀጥታ የአሳሽ ማሳወቂያዎች' : 'Order Push Alerts' }}</h3>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic ? 'ትዕዛዝዎ ሲጋገር እና ሲደርስ ወዲያውኑ መልእክት ያግኙ።' : 'Receive browser updates as your order moves from kitchen to handover.' }}
              </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button
                v-if="pushStore.isSubscribed"
                type="button"
                @click="sendTestBrowserPush"
                :disabled="pushStore.testing"
                class="px-4 py-2 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] text-sm font-semibold rounded-full cursor-pointer"
              >
                {{ pushStore.testing ? '...' : 'Test Alert' }}
              </button>
              <button
                type="button"
                @click="toggleBrowserPush"
                :disabled="pushStore.loading || !pushStore.isSupported"
                class="px-5 py-2 text-sm font-bold rounded-full cursor-pointer disabled:opacity-50"
                :class="pushStore.isSubscribed ? 'bg-[#EEF6F1] text-[#387A54] border border-[#C5DFCF]' : 'bg-[#DE1B54] text-white'"
              >
                {{ pushStore.loading ? '...' : (!pushStore.isSupported ? 'Not Supported' : (pushStore.isSubscribed ? 'Enabled' : 'Enable Alerts')) }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Add Dessie Delivery Address Modal -->
      <div
        v-if="showAddressModal"
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
      >
        <div class="bg-white dark:bg-[#1E120B] rounded-3xl p-6 sm:p-7 max-w-md w-full border border-[#E6DED3] dark:border-[#382318] shadow-2xl space-y-4">
          <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
            <h3 class="font-heading font-bold text-lg">{{ localeStore.isAmharic ? 'የደሴ ማድረሻ አድራሻ ጨምር' : 'Add Dessie Address' }}</h3>
            <button type="button" @click="showAddressModal = false" class="text-[#786B60] hover:text-[#29231F] cursor-pointer">
              <SvgIcon name="x" class="w-4 h-4" />
            </button>
          </div>

          <form @submit.prevent="handleSaveAddress" class="space-y-4 text-sm">
            <div>
              <label class="block font-semibold mb-1">{{ localeStore.isAmharic ? 'ሰፈር / መለያ ቦታ / የቤት ቁጥር *' : 'Street / Landmark / House # *' }}</label>
              <input
                v-model="addressForm.street"
                type="text"
                :placeholder="localeStore.isAmharic ? 'ምሳሌ፡ ፒያሳ፣ አራዳ አጠገብ፣ ቤት ቁጥር 12' : 'e.g. Piazza, Near Arada, Kebele 03'"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DE1B54]"
                required
              />
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block font-semibold mb-1">{{ localeStore.isAmharic ? 'አካባቢ / ክልል' : 'Dessie Area' }}</label>
                <select
                  v-model="addressForm.region"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DE1B54]"
                >
                  <option value="Piazza & Arada">Piazza &amp; Arada</option>
                  <option value="Hotte">Hotte &amp; Akale Wold</option>
                  <option value="Buanbua Wuha">Buanbua Wuha</option>
                  <option value="Segno Gebeya">Segno Gebeya &amp; Shell</option>
                  <option value="Dessie Menafesha">Menafesha (Kebele 01–10)</option>
                  <option value="Erobit">Erobit Square</option>
                  <option value="Wollo Sefer & Tita">Wollo Sefer &amp; Tita</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold mb-1">{{ localeStore.isAmharic ? 'ከተማ' : 'City' }}</label>
                <input
                  v-model="addressForm.city"
                  type="text"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DE1B54]"
                />
              </div>
            </div>

            <div>
              <label class="block font-semibold mb-1">{{ localeStore.isAmharic ? 'ተጨማሪ ማስታወሻ' : 'Notes (Optional)' }}</label>
              <input
                v-model="addressForm.notes"
                type="text"
                :placeholder="localeStore.isAmharic ? 'ምሳሌ፡ በር ላይ ሲደርሱ ይደውሉ' : 'e.g. Call on arrival'"
                class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DE1B54]"
              />
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#553B2D] dark:text-[#C5B7AF] cursor-pointer">
              <input v-model="addressForm.is_default" type="checkbox" class="rounded text-[#DE1B54]" />
              <span>{{ localeStore.isAmharic ? 'እንደ ነባሪ አድራሻ አድርግ' : 'Set as default address' }}</span>
            </label>

            <div class="pt-2 flex justify-end gap-2">
              <button type="button" @click="showAddressModal = false" class="px-4 py-2 border border-[#E6DED3] rounded-xl font-semibold cursor-pointer">
                {{ localeStore.isAmharic ? 'ሰርዝ' : 'Cancel' }}
              </button>
              <button type="submit" :disabled="savingAddress" class="px-5 py-2 bg-[#DE1B54] text-white rounded-xl font-bold cursor-pointer disabled:opacity-50">
                {{ savingAddress ? '...' : (localeStore.isAmharic ? 'አስቀምጥ' : 'Save Address') }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Official Custom Cake Quotation Modal (Updated to Kenean Dessie Brand) -->
      <div
        v-if="showQuotationModal && activeQuotationCake"
        class="fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
        @click.self="showQuotationModal = false"
      >
        <div class="relative max-w-2xl w-full bg-[#F8F3EA] dark:bg-[#1E120B] rounded-3xl shadow-2xl border border-[#E6DED3] dark:border-[#382318] overflow-hidden my-8 print:m-0 print:border-none print:shadow-none print:w-full">
          <div class="bg-[#29231F] text-white px-6 py-4 flex items-center justify-between print:hidden">
            <div class="flex items-center gap-2">
              <SvgIcon name="cupcake" class="w-5 h-5 text-[#DE1B54]" />
              <span class="font-heading font-bold text-base">Kenean Cake &amp; Bread Quotation</span>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" @click="printQuotation" class="px-3.5 py-1.5 bg-[#DE1B54] text-white text-xs font-bold rounded-xl cursor-pointer inline-flex items-center gap-1">
                <SvgIcon name="printer" class="w-4 h-4" />
                <span>Print</span>
              </button>
              <button type="button" @click="showQuotationModal = false" class="p-1.5 text-white/80 hover:text-white cursor-pointer">
                <SvgIcon name="x" class="w-4 h-4" />
              </button>
            </div>
          </div>

          <div class="p-6 sm:p-8 space-y-5 text-sm">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-[#E6DED3] dark:border-[#382318] pb-4">
              <div>
                <div class="font-heading text-2xl font-bold">Kenean Cake &amp; Bread</div>
                <div class="text-[#786B60] dark:text-[#C5B7AF]">
                  {{ activeQuotationCake.branch?.branch_name || 'Main Branch - Dessie Piazza' }}, Dessie, Ethiopia
                </div>
                <div class="text-[#786B60] dark:text-[#C5B7AF]">+251 91 122 3344 &middot; info@keneanbakery.com</div>
              </div>
              <div class="bg-white dark:bg-[#241710] px-4 py-3 rounded-2xl border border-[#E6DED3] dark:border-[#382318] sm:text-right">
                <div class="text-xs text-[#786B60] uppercase font-bold">Quotation</div>
                <div class="font-mono font-bold text-lg text-[#DE1B54]">QT-{{ activeQuotationCake.request_number }}</div>
                <div class="text-xs text-[#786B60]">Due: {{ activeQuotationCake.needed_by }}</div>
              </div>
            </div>

            <div class="bg-white dark:bg-[#241710] rounded-2xl border border-[#E6DED3] dark:border-[#382318] overflow-hidden">
              <table class="w-full text-sm">
                <thead class="bg-[#FAF7F3] dark:bg-[#1E120B] border-b border-[#E6DED3] dark:border-[#382318]">
                  <tr>
                    <th class="py-2.5 px-4 text-left font-bold">Description</th>
                    <th class="py-2.5 px-4 text-right font-bold">Amount</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE6DA] dark:divide-[#382318]">
                  <tr>
                    <td class="py-2.5 px-4">Custom Sponge &amp; Layers ({{ activeQuotationCake.cake_size }}, {{ activeQuotationCake.flavor }})</td>
                    <td class="py-2.5 px-4 text-right font-semibold">ETB {{ Number(activeQuotationCake.design_config?.official_quote?.base_sponge_price || Math.round(Number(activeQuotationCake.quoted_price || 0) * 0.6)).toLocaleString() }}</td>
                  </tr>
                  <tr>
                    <td class="py-2.5 px-4">Decorating, Piping &amp; Topper</td>
                    <td class="py-2.5 px-4 text-right font-semibold">ETB {{ Number((Number(activeQuotationCake.design_config?.official_quote?.artistry_price || 0) + Number(activeQuotationCake.design_config?.official_quote?.topper_price || 0)) || Math.round(Number(activeQuotationCake.quoted_price || 0) * 0.4)).toLocaleString() }}</td>
                  </tr>
                </tbody>
                <tfoot class="bg-[#FAF7F3] dark:bg-[#1E120B] border-t border-[#E6DED3] dark:border-[#382318]">
                  <tr>
                    <td class="py-3 px-4 font-bold">Total Quoted Price</td>
                    <td class="py-3 px-4 text-right font-bold text-[#DE1B54] text-base">ETB {{ Number(activeQuotationCake.quoted_price || 0).toLocaleString() }}</td>
                  </tr>
                  <tr>
                    <td class="py-2 px-4 text-[#387A54] font-semibold">Deposit Required ({{ activeQuotationCake.deposit_required_percentage || 50 }}%)</td>
                    <td class="py-2 px-4 text-right text-[#387A54] font-bold">ETB {{ Math.round((Number(activeQuotationCake.quoted_price || 0) * (Number(activeQuotationCake.deposit_required_percentage) || 50)) / 100).toLocaleString() }}</td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <div v-if="activeQuotationCake.design_config?.official_quote?.quote_notes" class="p-3.5 bg-white dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-xl">
              <strong class="block text-xs text-[#786B60] mb-0.5">Baker Notes</strong>
              <p>{{ activeQuotationCake.design_config.official_quote.quote_notes }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Custom Cake Confirmation & Payment Modal -->
      <div
        v-if="showCakePaymentModal && activePaymentCake"
        class="fixed inset-0 z-50 bg-black/65 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
        @click.self="showCakePaymentModal = false"
      >
        <div class="bg-white dark:bg-[#1E120B] rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-5 border border-[#E6DED3] dark:border-[#382318] shadow-2xl my-auto">
          <div class="flex items-start justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3.5">
            <div>
              <span class="text-xs font-mono font-bold text-[#DE1B54]">QT-{{ activePaymentCake.request_number }}</span>
              <h3 class="font-heading font-bold text-xl">
                {{ localeStore.isAmharic ? 'የልዩ ኬክ ክፍያ ማረጋገጫ' : 'Confirm Custom Cake Quote' }}
              </h3>
            </div>
            <button type="button" @click="showCakePaymentModal = false" class="p-1.5 text-[#786B60] hover:text-[#29231F] cursor-pointer">
              <SvgIcon name="x" class="w-4 h-4" />
            </button>
          </div>

          <!-- 1. Deposit vs Full Payment Toggle -->
          <div class="space-y-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-[#786B60]">
              {{ localeStore.isAmharic ? '1. የክፍያ መጠን ይምረጡ' : '1. Choose Payment Option' }}
            </label>
            <div class="grid grid-cols-2 gap-3 text-sm">
              <button
                type="button"
                @click="cakePaymentForm.choice = 'deposit'"
                class="p-3.5 rounded-2xl border text-left transition cursor-pointer"
                :class="cakePaymentForm.choice === 'deposit'
                  ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710]'"
              >
                <div class="text-xs text-[#786B60]">{{ activePaymentCake.deposit_required_percentage || 50 }}% {{ localeStore.isAmharic ? 'ቅድመ ክፍያ' : 'Deposit' }}</div>
                <div class="font-bold text-base text-[#DE1B54]">
                  {{ localeStore.formatPrice(cakeDepositAmount) }}
                </div>
              </button>
              <button
                type="button"
                @click="cakePaymentForm.choice = 'full'"
                class="p-3.5 rounded-2xl border text-left transition cursor-pointer"
                :class="cakePaymentForm.choice === 'full'
                  ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710]'"
              >
                <div class="text-xs text-[#786B60]">100% {{ localeStore.isAmharic ? 'ሙሉ ክፍያ' : 'Full Amount' }}</div>
                <div class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.formatPrice(activePaymentCake.quoted_price) }}
                </div>
              </button>
            </div>
          </div>

          <!-- 2. Real Dessie Payment Method -->
          <div class="space-y-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-[#786B60]">
              {{ localeStore.isAmharic ? '2. የመክፈያ መንገድ' : '2. Select Payment Method' }}
            </label>
            <div class="grid grid-cols-3 gap-2 text-xs sm:text-sm font-semibold">
              <button
                v-for="m in ['Telebirr', 'CBE Birr', 'Pay at Branch']"
                :key="m"
                type="button"
                @click="cakePaymentForm.method = m"
                class="py-2.5 px-2 rounded-xl border text-center transition cursor-pointer"
                :class="cakePaymentForm.method === m
                  ? 'border-[#DE1B54] bg-[#DE1B54] text-white font-bold'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] text-[#553B2D] dark:text-[#FAF3EE]'"
              >
                {{ m }}
              </button>
            </div>
          </div>

          <!-- Transfer Instructions & Optional Reference/Screenshot -->
          <div v-if="cakePaymentForm.method !== 'Pay at Branch'" class="p-4 rounded-2xl bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] space-y-3 text-sm">
            <div class="flex items-center justify-between gap-2">
              <div>
                <div class="text-xs text-[#786B60]">
                  {{ cakePaymentForm.method === 'Telebirr' ? 'Kenean Telebirr Merchant' : 'Commercial Bank of Ethiopia (CBE)' }}
                </div>
                <div class="font-mono font-bold text-base">
                  {{ cakePaymentForm.method === 'Telebirr' ? (businessInfo?.telebirr_number || '0911223344') : (businessInfo?.cbe_account_number || '1000198273645') }}
                </div>
              </div>
              <button
                type="button"
                @click="copyCakeAccount(cakePaymentForm.method === 'Telebirr' ? (businessInfo?.telebirr_number || '0911223344') : (businessInfo?.cbe_account_number || '1000198273645'))"
                class="px-3 py-1.5 bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-xl text-xs font-bold cursor-pointer"
              >
                {{ copiedCakeAcct ? 'Copied!' : 'Copy' }}
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
              <div>
                <label class="block font-semibold text-[#786B60] mb-1">
                  {{ localeStore.isAmharic ? 'የግብይት መለያ (አማራጭ)' : 'Transaction Ref (Optional)' }}
                </label>
                <input
                  v-model="cakePaymentForm.reference"
                  type="text"
                  placeholder="e.g. FT2611..."
                  class="w-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-[#DE1B54]"
                />
              </div>
              <div>
                <label class="block font-semibold text-[#786B60] mb-1">
                  {{ localeStore.isAmharic ? 'የክፍያ ደረሰኝ (አማራጭ)' : 'Receipt Screenshot (Optional)' }}
                </label>
                <label class="flex items-center justify-center w-full bg-white dark:bg-[#1E120B] border border-dashed border-[#D5C9BA] hover:border-[#DE1B54] rounded-xl px-3 py-2 text-xs font-semibold cursor-pointer">
                  <span>{{ uploadingCakeProof ? 'Uploading...' : (cakePaymentForm.proofUrl ? 'Receipt Uploaded' : 'Attach Screenshot') }}</span>
                  <input type="file" accept="image/*" class="hidden" @change="uploadCakeProofFile" />
                </label>
              </div>
            </div>
          </div>

          <div v-else class="p-3.5 rounded-2xl bg-[#EEF6F1] dark:bg-[#13281C] border border-[#C5DFCF] dark:border-[#254D34] text-xs text-[#2C6343] dark:text-[#8FD4AC]">
            {{ localeStore.isAmharic
              ? `ቀጠሮዎን ለማስያዝ በ${localeStore.tBranch(activePaymentCake.branch?.branch_name || 'Main Branch - Dessie Piazza')} ቅርንጫፍ ሲመጡ መክፈል ይችላሉ።`
              : `Confirm your slot now and pay the deposit directly at ${activePaymentCake.branch?.branch_name || 'your Dessie branch'} counter.` }}
          </div>

          <button
            type="button"
            @click="submitCustomCakePayment"
            :disabled="submittingCakePayment"
            class="w-full py-3.5 bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white font-bold text-sm rounded-2xl cursor-pointer transition"
          >
            {{ submittingCakePayment
              ? (localeStore.isAmharic ? 'በማረጋገጥ ላይ...' : 'Confirming...')
              : `${localeStore.isAmharic ? 'አረጋግጥ' : 'Confirm'} ${localeStore.formatPrice(cakePayableNow)} (${cakePaymentForm.method})` }}
          </button>
        </div>
      </div>

      <!-- Photo Zoom Modal -->
      <div v-if="zoomImage" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 cursor-pointer" @click="zoomImage = null">
        <div class="relative max-w-xl w-full flex items-center justify-center" @click.stop>
          <img :src="zoomImage" alt="Zoomed Reference" class="max-w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl" />
          <button type="button" @click="zoomImage = null" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 text-black font-bold flex items-center justify-center cursor-pointer">
            <SvgIcon name="x" class="w-4 h-4" />
          </button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import { useAuthStore } from '../../stores/auth';
import { useBranchStore } from '../../stores/branch';
import { useCartStore } from '../../stores/cart';
import { useToastStore } from '../../stores/toast';
import { useDialogStore } from '../../stores/dialog';
import { useRealtimeStore } from '../../stores/realtime';
import { useWishlistStore } from '../../stores/wishlist';
import { useLocaleStore } from '../../stores/locale';
import { usePushStore } from '../../stores/push';
import api from '../../api';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const toast = useToastStore();
const dialog = useDialogStore();
const realtimeStore = useRealtimeStore();
const wishlistStore = useWishlistStore();
const localeStore = useLocaleStore();
const pushStore = usePushStore();

const activeTab = ref(
  route.query.tab === 'custom-cakes' ? 'custom_cakes' :
  route.query.tab === 'wishlist' ? 'wishlist' :
  route.query.tab === 'addresses' ? 'addresses' :
  route.query.tab === 'settings' ? 'settings' : 'orders'
);

watch(() => route.query.tab, (nextTab) => {
  if (nextTab === 'custom-cakes') activeTab.value = 'custom_cakes';
  else if (nextTab === 'wishlist') activeTab.value = 'wishlist';
  else if (nextTab === 'addresses') activeTab.value = 'addresses';
  else if (nextTab === 'settings') activeTab.value = 'settings';
});

const orders = ref([]);
const customCakes = ref([]);
const addresses = ref([]);
const businessInfo = ref(null);
const zoomImage = ref(null);
const showQuotationModal = ref(false);
const activeQuotationCake = ref(null);

const customCakeLifecycleSteps = computed(() =>
  localeStore.isAmharic
    ? ['ተጠየቀ', 'ዋጋ ቀረበ', 'ተከፍሏል', 'ዝግጅት / ዝግጁ']
    : ['Requested', 'Quoted', 'Paid', 'Baking & Ready']
);

function getCustomCakeStep(status) {
  if (status === 'Submitted') return 0;
  if (status === 'Quoted') return 1;
  if (status === 'Confirmed') return 2;
  return 3;
}

const showCakePaymentModal = ref(false);
const activePaymentCake = ref(null);
const cakePaymentForm = ref({
  choice: 'deposit',
  method: 'Telebirr',
  reference: '',
  proofUrl: '',
});
const copiedCakeAcct = ref(false);
const uploadingCakeProof = ref(false);
const submittingCakePayment = ref(false);

const cakeDepositAmount = computed(() => {
  if (!activePaymentCake.value) return 0;
  const pct = Number(activePaymentCake.value.deposit_required_percentage || 50);
  return Math.round((Number(activePaymentCake.value.quoted_price || 0) * pct) / 100);
});

const cakePayableNow = computed(() => {
  if (!activePaymentCake.value) return 0;
  return cakePaymentForm.value.choice === 'full'
    ? Number(activePaymentCake.value.quoted_price || 0)
    : cakeDepositAmount.value;
});

function openCakePaymentModal(cake) {
  activePaymentCake.value = cake;
  cakePaymentForm.value = {
    choice: 'deposit',
    method: 'Telebirr',
    reference: '',
    proofUrl: '',
  };
  showCakePaymentModal.value = true;
}

async function copyCakeAccount(val) {
  try {
    await navigator.clipboard.writeText(val);
    copiedCakeAcct.value = true;
    setTimeout(() => { copiedCakeAcct.value = false; }, 1600);
  } catch {}
}

async function uploadCakeProofFile(e) {
  const file = e.target.files?.[0];
  if (!file) return;
  uploadingCakeProof.value = true;
  try {
    const fd = new FormData();
    fd.append('screenshot', file);
    const res = await api.post('/payments/upload-screenshot', fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    if (res.data?.url) {
      cakePaymentForm.value.proofUrl = res.data.url;
      toast.success('Payment screenshot attached!');
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to upload screenshot.');
  } finally {
    uploadingCakeProof.value = false;
    if (e.target) e.target.value = '';
  }
}

async function submitCustomCakePayment() {
  if (!activePaymentCake.value) return;
  submittingCakePayment.value = true;
  try {
    await api.post(`/custom-cakes/${activePaymentCake.value.request_id}/accept-quote`, {
      payment_choice: cakePaymentForm.value.choice,
      payment_method: cakePaymentForm.value.method,
      payment_reference: cakePaymentForm.value.reference || null,
      payment_proof_url: cakePaymentForm.value.proofUrl || null,
    });
    toast.success(`Quote confirmed via ${cakePaymentForm.value.method}! Your custom cake is scheduled.`);
    showCakePaymentModal.value = false;
    await loadData();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to confirm quote.');
  } finally {
    submittingCakePayment.value = false;
  }
}

function openQuotationModal(cake) {
  activeQuotationCake.value = cake;
  showQuotationModal.value = true;
}

function printQuotation() {
  window.print();
}

const editName = ref('');
const editPhone = ref(authStore.user?.phone || '');
const currentPassword = ref('');
const newPassword = ref('');
const confirmPassword = ref('');
const savingProfile = ref(false);
const updatingPassword = ref(false);
const showAddressModal = ref(false);
const savingAddress = ref(false);

const showVerificationInput = ref(false);
const verificationCode = ref('');
const sendingCode = ref(false);
const verifyingCode = ref(false);
const resendCooldown = ref(0);
let verifyCooldownTimer = null;

function startVerifyCooldown(seconds = 60) {
  if (verifyCooldownTimer) clearInterval(verifyCooldownTimer);
  resendCooldown.value = Math.max(0, Number(seconds) || 0);
  if (resendCooldown.value <= 0) return;
  verifyCooldownTimer = setInterval(() => {
    if (resendCooldown.value > 0) {
      resendCooldown.value -= 1;
    } else {
      clearInterval(verifyCooldownTimer);
      verifyCooldownTimer = null;
    }
  }, 1000);
}

async function requestVerificationCode() {
  sendingCode.value = true;
  try {
    const res = await api.post('/auth/send-verification-code', {
      email: authStore.user?.email,
    });
    toast.success(res.data?.message || 'Verification code sent to your email.');
    showVerificationInput.value = true;
    startVerifyCooldown(res.data?.cooldown_seconds || 60);
  } catch (err) {
    const retryAfter = err.response?.data?.retry_after;
    if (retryAfter) {
      startVerifyCooldown(retryAfter);
      showVerificationInput.value = true;
    }
    toast.error(err.response?.data?.message || 'Failed to send verification code.');
  } finally {
    sendingCode.value = false;
  }
}

async function toggleBrowserPush() {
  const res = pushStore.isSubscribed
    ? await pushStore.unsubscribe()
    : await pushStore.subscribe();
  if (res.success) toast.success(res.message);
  else if (res.message) toast.error(res.message);
}

async function sendTestBrowserPush() {
  const res = await pushStore.sendTest();
  if (res.success) toast.success(res.message);
  else toast.info(res.message);
}

async function submitVerificationCode() {
  const cleanCode = verificationCode.value.replace(/\D/g, '').trim();
  if (!cleanCode) return;
  verifyingCode.value = true;
  try {
    const res = await api.post('/auth/verify-email', {
      code: cleanCode,
    });
    if (res.data?.user) {
      authStore.user = res.data.user;
      localStorage.setItem('user', JSON.stringify(res.data.user));
    }
    toast.success(res.data?.message || 'Email verified and guest history linked!');
    showVerificationInput.value = false;
    verificationCode.value = '';
    await loadData();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Verification failed. Please check the code.');
  } finally {
    verifyingCode.value = false;
  }
}

const addressForm = ref({
  street: '',
  city: 'Dessie',
  region: 'Piazza & Arada',
  notes: '',
  is_default: false,
});

const userName = computed(() => authStore.user?.full_name || 'Valued Customer');
const userEmail = computed(() => authStore.user?.email || '');

const currentBranchName = computed(() => {
  const b = branchStore.branches.find((br) => br.branch_id === branchStore.selectedBranchId);
  return b ? b.branch_name : (localeStore.isAmharic ? 'ቅርንጫፍ ይምረጡ' : 'Select Branch');
});

const isLoadingOrders = ref(false);
const orderFilter = ref('all');
const expandedOrders = ref({});

function toggleOrderExpansion(orderId) {
  expandedOrders.value[orderId] = !expandedOrders.value[orderId];
}

const activeOrdersCount = computed(() => {
  return orders.value.filter((o) =>
    ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Out for delivery'].includes(o.order_status)
  ).length;
});

const completedOrdersCount = computed(() => {
  return orders.value.filter((o) =>
    ['Completed', 'Delivered'].includes(o.order_status)
  ).length;
});

const cancelledOrdersCount = computed(() => {
  return orders.value.filter((o) => o.order_status === 'Cancelled').length;
});

function getOrderStepNumber(status) {
  switch (status) {
    case 'Pending': return 1;
    case 'Confirmed': return 2;
    case 'Preparing': return 3;
    case 'Ready':
    case 'Out for delivery': return 4;
    case 'Completed':
    case 'Delivered': return 5;
    case 'Cancelled': return -1;
    default: return 1;
  }
}

function tOrderStatus(status) {
  if (!localeStore.isAmharic) return status;
  switch (status) {
    case 'Pending': return 'በመጠባበቅ ላይ';
    case 'Confirmed': return 'ተረጋግጧል';
    case 'Preparing': return 'በዝግጅት ላይ';
    case 'Ready': return 'ዝግጁ ነው';
    case 'Out for delivery': return 'በማድረስ ላይ';
    case 'Delivered': return 'ደርሷል';
    case 'Completed': return 'ተጠናቋል';
    case 'Cancelled': return 'ተሰርዟል';
    case 'Quoted': return 'ዋጋ ተሰጥቷል';
    case 'Submitted': return 'ተልኳል';
    case 'Rejected': return 'ተቀባይነት አላገኘም';
    case 'Picked up': return 'ተወስዷል';
    default: return status;
  }
}

function tPaymentMethod(pm) {
  if (!localeStore.isAmharic) return pm || 'Pay on delivery';
  if (!pm || pm === 'Pay on delivery') return 'ሲደርስ የሚከፈል';
  if (pm === 'Pay on pickup' || pm === 'CASH_ON_PICKUP') return 'ሲወሰድ የሚከፈል';
  return pm;
}

function tPaymentStatus(ps) {
  if (!localeStore.isAmharic) return ps || 'Pending';
  if (ps === 'Paid') return 'ተከፍሏል';
  if (ps === 'Pending') return 'ያልተከፈለ';
  if (ps === 'Refunded') return 'ተመልሷል';
  return ps;
}

function getOrderProgressMessage(status, fulfillmentMethod) {
  switch (status) {
    case 'Pending':
      return localeStore.isAmharic ? 'የቅርንጫፍ ማረጋገጫ በመጠበቅ ላይ' : 'Awaiting branch confirmation';
    case 'Confirmed':
      return localeStore.isAmharic ? 'ተረጋግጦ ወደ ኩሽና ተልኳል' : 'Verified and queued for baking';
    case 'Preparing':
      return localeStore.isAmharic ? 'በመጋገር እና ዝግጅት ላይ' : 'Freshly baking in kitchen';
    case 'Ready':
      return fulfillmentMethod === 'Delivery'
        ? (localeStore.isAmharic ? 'ለመላኪያ ዝግጁ ነው' : 'Ready for courier dispatch')
        : (localeStore.isAmharic ? 'ከቅርንጫፍ ለመውሰድ ዝግጁ ነው' : 'Ready for counter pickup');
    case 'Out for delivery':
      return localeStore.isAmharic ? 'መልእክተኛው በመንገድ ላይ ነው' : 'Out for Dessie delivery';
    case 'Completed':
    case 'Delivered':
      return localeStore.isAmharic ? 'ትዕዛዝዎ ተጠናቋል' : 'Order completed';
    default:
      return localeStore.isAmharic ? 'ትዕዛዝ በሂደት ላይ' : 'Order in progress';
  }
}

const displayOrders = computed(() => {
  let list = orders.value;
  if (!Array.isArray(list) || list.length === 0) return [];

  if (orderFilter.value === 'active') {
    list = list.filter((o) =>
      ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Out for delivery'].includes(o.order_status)
    );
  } else if (orderFilter.value === 'completed') {
    list = list.filter((o) => ['Completed', 'Delivered'].includes(o.order_status));
  } else if (orderFilter.value === 'cancelled') {
    list = list.filter((o) => o.order_status === 'Cancelled');
  }

  return list.map((o) => ({
    ...o,
    date_formatted: new Date(o.placed_at || o.created_at).toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    }),
    branch_name: o.branch?.branch_name || 'Main Branch - Dessie Piazza',
    branch_city: o.branch?.city || 'Dessie',
    branch_phone: o.branch?.phone || '',
    branch_address: o.branch?.address || '',
    items_summary: o.items && o.items.length > 0
      ? o.items.map((i) => `${i.quantity} × ${i.product_name || i.product?.product_name || 'Item'}`).join(', ')
      : 'Bakery Selection',
    current_step: getOrderStepNumber(o.order_status),
  }));
});

const {
  paginatedItems: paginatedOrders,
  currentPage: currentOrderPage,
  perPage: orderPerPage,
  perPageOptions: orderPerPageOptions,
} = usePagination(displayOrders, 10, {
  watchFilters: [orderFilter],
});

const pendingQuotesCount = computed(() => customCakes.value.filter((c) => c.status === 'Quoted').length);

async function loadData(showLoading = true) {
  editName.value = userName.value;
  if (authStore.user?.phone) editPhone.value = authStore.user.phone;

  if (showLoading) isLoadingOrders.value = true;
  try {
    const res = await api.get('/orders');
    if (res.data?.orders) orders.value = res.data.orders;
    else if (Array.isArray(res.data)) orders.value = res.data;
  } catch (err) {
    console.error('Failed to load orders', err);
  } finally {
    if (showLoading) isLoadingOrders.value = false;
  }

  try {
    const resCake = await api.get('/custom-cakes');
    if (resCake.data?.requests) customCakes.value = resCake.data.requests;
    else if (Array.isArray(resCake.data)) customCakes.value = resCake.data;
  } catch (err) {
    console.error('Failed to load custom cakes', err);
  }

  try {
    const resAddr = await api.get('/addresses');
    addresses.value = Array.isArray(resAddr.data) ? resAddr.data : [];
  } catch (err) {
    console.error('Failed to load delivery addresses', err);
    addresses.value = [];
  }

  if (!businessInfo.value) {
    try {
      const bInfoRes = await api.get('/business-info');
      businessInfo.value = bInfoRes.data;
    } catch {}
  }
}

async function handleDeleteOrder(order) {
  const confirmed = await dialog.confirm({
    title: 'Remove Order',
    message: `Remove order #${order.order_number} from your order history?`,
    confirmText: 'Remove',
    variant: 'danger',
  });
  if (!confirmed) return;

  try {
    const res = await api.delete(`/orders/${order.order_id || order.order_number}`);
    toast.success(res.data?.message || `Order #${order.order_number} removed from history.`);
    orders.value = orders.value.filter(
      (o) => o.order_id !== order.order_id && o.order_number !== order.order_number
    );
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to remove order from history.');
  }
}

async function handleClearFinishedOrders() {
  const totalFinished = completedOrdersCount.value + cancelledOrdersCount.value;
  if (totalFinished === 0) return;
  const confirmed = await dialog.confirm({
    title: 'Clear Finished Orders',
    message: `Remove all ${totalFinished} finished orders from your history?`,
    confirmText: 'Clear All',
    variant: 'danger',
  });
  if (!confirmed) return;

  try {
    const res = await api.post('/orders/clear-finished');
    toast.success(res.data?.message || 'Finished orders cleared successfully.');
    orders.value = orders.value.filter(
      (o) => !['Completed', 'Delivered', 'Cancelled'].includes(o.order_status)
    );
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to clear finished orders.');
  }
}

async function handleSaveAddress() {
  if (!addressForm.value.street.trim()) {
    toast.error('Please enter a valid street or landmark address.');
    return;
  }
  savingAddress.value = true;
  try {
    const res = await api.post('/addresses', addressForm.value);
    toast.success(res.data?.message || 'Address saved successfully!');
    showAddressModal.value = false;
    addressForm.value = { street: '', city: 'Dessie', region: 'Piazza & Arada', notes: '', is_default: false };
    const resAddr = await api.get('/addresses');
    addresses.value = Array.isArray(resAddr.data) ? resAddr.data : [];
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save address.');
  } finally {
    savingAddress.value = false;
  }
}

async function deleteAddress(id) {
  const confirmed = await dialog.confirm({
    title: 'Remove Address',
    message: 'Remove this delivery address?',
    confirmText: 'Remove',
    variant: 'danger',
  });
  if (!confirmed) return;
  try {
    await api.delete(`/addresses/${id}`);
    addresses.value = addresses.value.filter((a) => a.address_id !== id);
    toast.info('Address removed.');
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to delete address.');
  }
}

async function makeDefaultAddress(id) {
  try {
    await api.post(`/addresses/${id}/default`);
    addresses.value.forEach((a) => { a.is_default = a.address_id === id; });
    toast.success('Default address updated.');
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to update default address.');
  }
}

const wishlistProducts = computed(() => wishlistStore.items || []);

const defaultBakeryImages = [
  'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&q=80',
  'https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?w=600&q=80',
  'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&q=80',
  'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600&q=80',
];

function getWishlistImage(item) {
  if (item.image_url) return item.image_url;
  if (item.images && item.images.length > 0) return item.images[0].image_url;
  const hash = Math.abs((item.product_id || 1) % defaultBakeryImages.length);
  return defaultBakeryImages[hash];
}

async function removeWishlistItem(productId) {
  await wishlistStore.removeFromWishlist(productId);
  toast.info('Removed item from favorites.');
}

async function clearAllWishlist() {
  const confirmed = await dialog.confirm({
    title: 'Clear Wishlist',
    message: 'Clear all saved items from your favorites?',
    confirmText: 'Clear All',
    variant: 'warning',
  });
  if (!confirmed) return;
  wishlistStore.clear();
  toast.info('Favorites cleared.');
}

function addWishlistToCart(item) {
  const price = Number(item.resolved_price || item.base_price || item.price || 0);
  const result = cartStore.addItem(
    {
      product_id: item.product_id,
      product_name: item.product_name,
      price,
      image_url: getWishlistImage(item),
      quantity: 1,
      available: 50,
      available_stock: 50,
      isSoldOut: false,
    },
    branchStore.selectedBranchId
  );

  if (result && result.reason === 'capped') toast.warning(result.message);
  else if (result && result.success === false) toast.error(result.message || 'Could not add to cart.');
  else {
    toast.success(`Added "${item.product_name}" to your bag!`);
    cartStore.openDrawer();
  }
}

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  loadData();
  wishlistStore.init();

  realtimeUnsubs = [
    realtimeStore.on('order', () => loadData(false)),
    realtimeStore.on('payment', () => loadData(false)),
    realtimeStore.on('cake', () => loadData(false)),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) loadData(false);
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});

function statusBadgeClass(status) {
  switch (status) {
    case 'Delivered':
    case 'Completed':
    case 'Ready':
    case 'Out for delivery':
      return 'bg-[#EEF6F1] text-[#387A54] border border-[#C5DFCF] dark:bg-emerald-950/50 dark:text-emerald-400';
    case 'Preparing':
    case 'Pending':
      return 'bg-[#F8F3EA] text-[#553B2D] border border-[#DFD1C0] dark:bg-[#2A1B13] dark:text-[#E8D8C4]';
    case 'Confirmed':
      return 'bg-[#FFF5F7] text-[#DE1B54] border border-[#F5C6D4] dark:bg-[#341822] dark:border-[#58263A]';
    case 'Cancelled':
      return 'bg-[#FAF0F0] text-[#DE1B54] border border-[#E8C4C4] dark:bg-rose-950/40 dark:text-rose-300';
    default:
      return 'bg-[#F8F3EA] text-[#29231F] border border-[#E6DED3]';
  }
}

function customCakeStatusBadge(status) {
  switch (status) {
    case 'Quoted':
    case 'Preparing':
      return 'bg-[#FFF5F7] text-[#DE1B54] border border-[#F5C6D4] dark:bg-[#341822] dark:border-[#58263A]';
    case 'Confirmed':
    case 'Ready':
    case 'Delivered':
    case 'Picked up':
      return 'bg-[#EEF6F1] text-[#387A54] border border-[#C5DFCF] dark:bg-emerald-950/50 dark:text-emerald-400';
    case 'Rejected':
    case 'Cancelled':
      return 'bg-[#FAF0F0] text-[#DE1B54] border border-[#E8C4C4] dark:bg-rose-950/40 dark:text-rose-300';
    default:
      return 'bg-[#F8F3EA] text-[#553B2D] border border-[#E6DED3] dark:bg-[#241710] dark:text-[#E8D8C4]';
  }
}

async function cancelCake(cake) {
  const reason = await dialog.prompt({
    title: 'Cancel Custom Cake Request',
    message: 'Please enter cancellation reason:',
    defaultValue: 'Change of plan',
    placeholder: 'Reason for cancellation...',
  });
  if (reason === null) return;

  try {
    const res = await api.post(`/custom-cakes/${cake.request_id}/cancel`, {
      reason: reason || 'Cancelled by customer',
    });
    toast.info(`Request cancelled. Policy: ${res.data.refund_policy_applied || 'Standard'}`);
    await loadData();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to cancel custom cake.');
  }
}

const customerFileInputRef = ref(null);

async function uploadCustomerPhoto(e) {
  const file = e.target.files?.[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) {
    toast.error('Image size must be less than 5MB.');
    return;
  }

  const formData = new FormData();
  formData.append('photo', file);

  try {
    const res = await api.post('/auth/profile-photo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    if (res.data?.avatar_url && authStore.user) {
      authStore.user.avatar_url = res.data.avatar_url;
      localStorage.setItem('user', JSON.stringify(authStore.user));
      toast.success(res.data.message || 'Profile photo updated!');
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to upload photo.');
  } finally {
    if (e.target) e.target.value = '';
  }
}

async function removeCustomerPhoto() {
  const confirmed = await dialog.confirm({
    title: 'Remove Profile Photo',
    message: 'Are you sure you want to remove your profile photo?',
    confirmText: 'Remove Photo',
    variant: 'danger',
  });
  if (!confirmed) return;

  try {
    const res = await api.delete('/auth/profile-photo');
    if (authStore.user) {
      authStore.user.avatar_url = null;
      localStorage.setItem('user', JSON.stringify(authStore.user));
    }
    toast.success(res.data?.message || 'Profile photo removed.');
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to remove photo.');
  }
}

async function saveProfile() {
  if (!editName.value.trim()) {
    toast.error('Please enter your full name.');
    return;
  }
  savingProfile.value = true;
  try {
    const res = await api.patch('/auth/profile', {
      full_name: editName.value.trim(),
      phone: editPhone.value ? editPhone.value.trim() : null,
    });
    if (authStore.user) {
      authStore.user.full_name = res.data.user.full_name;
      authStore.user.phone = res.data.user.phone;
      localStorage.setItem('user', JSON.stringify(authStore.user));
    }
    toast.success(res.data?.message || 'Profile details saved!');
  } catch (err) {
    toast.error(err.response?.data?.message || err.response?.data?.errors?.phone?.[0] || 'Failed to update profile.');
  } finally {
    savingProfile.value = false;
  }
}

async function updatePassword() {
  if (!newPassword.value || newPassword.value.length < 8) {
    toast.error('Password must be at least 8 characters.');
    return;
  }
  if (newPassword.value !== confirmPassword.value) {
    toast.error('Passwords do not match.');
    return;
  }
  updatingPassword.value = true;
  try {
    const payload = {
      password: newPassword.value,
      password_confirmation: confirmPassword.value,
    };
    if (currentPassword.value) payload.current_password = currentPassword.value;
    const res = await api.post('/auth/change-password', payload);
    toast.success(res.data?.message || 'Password updated!');
    currentPassword.value = '';
    newPassword.value = '';
    confirmPassword.value = '';
  } catch (err) {
    toast.error(err.response?.data?.message || err.response?.data?.errors?.password?.[0] || 'Failed to update password.');
  } finally {
    updatingPassword.value = false;
  }
}

function handleLogout() {
  authStore.logout();
  toast.info('You have been signed out.');
  router.push('/login');
}
</script>
