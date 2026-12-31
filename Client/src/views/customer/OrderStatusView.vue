<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-6 sm:py-8 space-y-6">

      <!-- Loading State -->
      <div v-if="loadingOrder" class="py-24 text-center space-y-3 print:hidden">
        <SvgIcon name="cupcake" class="w-10 h-10 mx-auto text-[#DE1B54] animate-bounce" />
        <div class="font-heading font-bold text-lg text-[#29231F] dark:text-[#FAF3EE]">
          {{ localeStore.isAmharic ? 'የትዕዛዝ መረጃ በመጫን ላይ...' : 'Loading order details...' }}
        </div>
      </div>

      <!-- Not Found State -->
      <div
        v-else-if="!order"
        class="text-center py-20 px-6 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] max-w-lg mx-auto space-y-4 my-8 print:hidden"
      >
        <SvgIcon name="search" class="w-10 h-10 mx-auto text-[#786B60]" />
        <h2 class="font-heading font-bold text-2xl text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('order_not_found_title') }}</h2>
        <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
          {{ localeStore.t('order_not_found_desc') }}
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
          <router-link
            to="/shop"
            class="px-6 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full transition"
          >
            {{ localeStore.t('browse_shop_btn') }}
          </router-link>
          <router-link
            to="/account"
            class="px-6 py-2.5 bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] text-sm font-bold rounded-full transition"
          >
            {{ localeStore.t('my_account_orders') }}
          </router-link>
        </div>
      </div>

      <!-- Interactive Order Status Screen View -->
      <div v-else class="space-y-6 print:hidden">

        <!-- 1. CLEAN HEADER ROW -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6DED3] dark:border-[#382318] pb-5">
          <div>
            <router-link
              to="/account"
              class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] transition mb-2"
            >
              <SvgIcon name="arrow-left" class="w-4 h-4" />
              <span>{{ localeStore.isAmharic ? 'ወደ ትዕዛዞቼ ተመለስ' : 'My Orders' }}</span>
            </router-link>

            <div class="flex flex-wrap items-center gap-3">
              <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight">
                {{ order.order_number }}
              </h1>
              <span
                class="px-3.5 py-1 rounded-full text-xs sm:text-sm font-bold capitalize"
                :class="statusBadgeClass(order.order_status || 'Pending')"
              >
                {{ order.order_status || 'Pending' }}
              </span>
            </div>

            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-1">
              {{ orderDateFormatted }} &middot; {{ localeStore.tBranch(order.branch?.branch_name || 'Main Branch - Dessie Piazza') }}
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <button
              v-if="pushStore.isSupported && !pushStore.isSubscribed && pushStore.permission !== 'denied' && !['Completed', 'Delivered', 'Cancelled'].includes(order.order_status)"
              type="button"
              @click="enableOrderPushAlerts"
              :disabled="pushStore.loading"
              class="px-4 py-2.5 bg-[#FFF5F7] dark:bg-[#341822] border border-[#F5C6D4] dark:border-[#58263A] hover:border-[#DE1B54] text-sm font-semibold text-[#DE1B54] rounded-full transition cursor-pointer inline-flex items-center gap-1.5 disabled:opacity-50"
            >
              <SvgIcon name="bell" class="w-4 h-4" />
              <span>{{ pushStore.loading ? '...' : (localeStore.isAmharic ? 'ማሳወቂያ አብራ' : 'Live alerts') }}</span>
            </button>

            <button
              type="button"
              @click="printReceipt"
              class="px-4 py-2.5 bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] rounded-full transition inline-flex items-center gap-1.5 cursor-pointer"
            >
              <SvgIcon name="printer" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.t('print_receipt_btn') }}</span>
            </button>
          </div>
        </div>

        <!-- 2. SINGLE PAYMENT / ACTION NOTICE (Contextual Only) -->
        <!-- Rejected Payment Proof -->
        <div
          v-if="order.payment?.payment_status === 'Rejected'"
          class="p-5 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-3xl text-sm space-y-3"
        >
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="font-bold text-[#DE1B54] flex items-center gap-2">
              <SvgIcon name="alert-triangle" class="w-5 h-5" />
              <span>{{ localeStore.isAmharic ? 'የክፍያ ደረሰኝ ውድቅ ተደርጓል — አዲስ ይጫኑ' : 'Payment screenshot rejected — please re-upload' }}</span>
            </div>
          </div>
          <p class="text-[#553B2D] dark:text-rose-200 bg-white/80 dark:bg-black/25 p-3 rounded-xl border border-[#E8C4C4] dark:border-rose-900/50">
            "{{ order.payment.rejection_reason || 'Screenshot was unclear or amount did not match.' }}"
          </p>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
            <input
              type="file"
              accept="image/png, image/jpeg, image/jpg, image/webp"
              @change="handleReuploadFileChange"
              class="block w-full sm:w-auto text-sm text-[#553B2D] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DE1B54] file:text-white cursor-pointer"
            />
            <button
              type="button"
              @click="submitReuploadProof"
              :disabled="!reuploadFile || reuploadingProof"
              class="px-5 py-2.5 bg-[#387A54] hover:bg-[#2C6343] disabled:opacity-50 text-white text-sm font-bold rounded-xl transition cursor-pointer shrink-0"
            >
              {{ reuploadingProof ? (localeStore.isAmharic ? 'በመጫን ላይ...' : 'Uploading...') : (localeStore.isAmharic ? 'አዲስ ደረሰኝ ላክ' : 'Submit Updated Proof') }}
            </button>
          </div>
        </div>

        <!-- Pending Verification -->
        <div
          v-else-if="order.payment?.payment_status === 'Pending Verification' || (order.payment?.payment_screenshot && order.payment?.payment_status !== 'Paid')"
          class="p-4 sm:p-5 bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm"
        >
          <div class="flex items-start gap-3">
            <SvgIcon name="clock" class="w-5 h-5 text-[#553B2D] dark:text-[#E8D8C4] shrink-0 mt-0.5" />
            <div>
              <div class="font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የክፍያ ደረሰኝ ተልኳል · ቅርንጫፉ እያረጋገጠ ነው' : 'Payment screenshot submitted · Branch verification in progress' }}
              </div>
              <p class="text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
                {{ localeStore.isAmharic
                  ? `${localeStore.tBranch(order.branch?.branch_name || 'Main Branch')} ክፍያውን እንዳረጋገጠ ዝግጅቱ ወዲያውኑ ይጀምራል።`
                  : `Our seller at ${order.branch?.branch_name || 'Dessie Branch'} is confirming your ${order.payment?.payment_method || 'transfer'}.` }}
              </p>
            </div>
          </div>
          <button
            v-if="order.payment?.receipt_url || order.payment?.payment_screenshot"
            type="button"
            @click="previewProofImage = order.payment.receipt_url || order.payment.payment_screenshot"
            class="px-4 py-2 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-xs sm:text-sm font-semibold text-[#DE1B54] cursor-pointer shrink-0 self-start sm:self-auto"
          >
            {{ localeStore.isAmharic ? 'ደረሰኙን ይመልከቱ' : 'View receipt' }}
          </button>
        </div>

        <!-- 3. TWO-COLUMN DETAILS -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

          <!-- Left: Preparation Progress Timeline (5 cols) -->
          <div class="lg:col-span-5 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-7 shadow-2xs space-y-6">
            <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
              <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.t('prep_progress_title') }}
              </h2>
              <span class="text-xs font-semibold text-[#387A54] dark:text-emerald-400">
                {{ statusHeadlineShort }}
              </span>
            </div>

            <div class="relative space-y-6 pl-1">
              <div
                v-for="(step, idx) in progressSteps"
                :key="step.num"
                class="flex items-start gap-3.5 relative"
              >
                <div
                  class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 z-10 transition"
                  :class="step.done
                    ? 'bg-[#387A54] text-white'
                    : (step.active ? 'bg-[#DE1B54] text-white' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#786B60] dark:text-[#C5B7AF] border border-[#E6DED3] dark:border-[#382318]')"
                >
                  <SvgIcon v-if="step.done" name="check" class="w-4 h-4 text-white" />
                  <span v-else>{{ step.num }}</span>
                </div>

                <div class="pt-0.5">
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ step.title }}
                  </div>
                  <div class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
                    {{ step.desc }}
                  </div>
                </div>

                <div
                  v-if="idx < progressSteps.length - 1"
                  class="absolute left-4 top-8 w-0.5 h-8"
                  :class="step.done ? 'bg-[#387A54]' : 'bg-[#E6DED3] dark:bg-[#382318]'"
                ></div>
              </div>
            </div>

            <!-- Help & Cancel Actions -->
            <div class="pt-4 border-t border-[#EFE6DA] dark:border-[#382318] space-y-3">
              <div class="p-4 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] flex items-center justify-between gap-3">
                <div class="text-sm">
                  <div class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.tBranch(resolvedBranchName) }}
                  </div>
                  <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">
                    {{ resolvedBranchPhone }}
                  </div>
                </div>
                <a
                  :href="`tel:${resolvedBranchPhone}`"
                  class="px-4 py-2 rounded-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-xs font-bold text-[#29231F] dark:text-[#FAF3EE] shrink-0 transition"
                >
                  {{ localeStore.t('call_bakery_btn') }}
                </a>
              </div>

              <button
                v-if="canCustomerCancel"
                type="button"
                @click="cancelOrder"
                :disabled="cancelling"
                class="w-full py-2.5 bg-white dark:bg-[#1E120B] border border-[#E8C4C4] dark:border-rose-900/60 hover:bg-[#FAF0F0] text-[#DE1B54] text-sm font-semibold rounded-xl transition cursor-pointer"
              >
                {{ cancelling ? (localeStore.isAmharic ? 'በመሰረዝ ላይ...' : 'Cancelling...') : (localeStore.isAmharic ? 'ትዕዛዝ ሰርዝ' : 'Cancel Order') }}
              </button>
              <p
                v-else-if="order?.order_status !== 'Cancelled' && order?.order_status !== 'Completed'"
                class="text-xs text-[#786B60] dark:text-[#C5B7AF]"
              >
                {{ localeStore.isAmharic ? 'መጋገር ከጀመረ በኋላ ትዕዛዝ መሰረዝ አይቻልም።' : 'Cancellation locks once kitchen baking starts.' }}
              </p>
            </div>
          </div>

          <!-- Right: Order Summary & Items (7 cols) -->
          <div class="lg:col-span-7 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-7 shadow-2xs space-y-6">
            <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
              {{ localeStore.isAmharic ? 'የትዕዛዝ ማጠቃለያ' : 'Order Summary' }}
            </h2>

            <!-- Clean Metadata List -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-b border-[#EFE6DA] dark:border-[#382318] pb-5">
              <div>
                <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ደንበኛ' : 'Customer' }}</div>
                <div class="font-semibold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
                  {{ resolvedCustomerName }} · {{ resolvedCustomerPhone }}
                </div>
              </div>

              <div>
                <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'የመረከቢያ መንገድ' : 'Fulfillment' }}</div>
                <div class="font-semibold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
                  {{ order?.fulfillment_method === 'Delivery' ? localeStore.t('doorstep_deliv_label') : localeStore.t('instore_pickup_label') }}
                  <span v-if="order?.preferred_time_slot" class="text-[#DE1B54]"> · {{ order.preferred_time_slot }}</span>
                </div>
              </div>

              <div>
                <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'የክፍያ ሁኔታ' : 'Payment' }}</div>
                <div class="font-semibold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
                  {{ resolvedPaymentMethod }} ·
                  <span :class="resolvedPaymentStatus.toLowerCase().includes('paid') ? 'text-[#387A54]' : 'text-[#553B2D] dark:text-[#E8D8C4]'">
                    {{ resolvedPaymentStatus }}
                  </span>
                </div>
              </div>

              <div>
                <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">
                  {{ order?.fulfillment_method === 'Pickup' ? (localeStore.isAmharic ? 'የመረከቢያ ቦታ' : 'Pickup Counter') : (localeStore.isAmharic ? 'የማድረሻ አድራሻ' : 'Delivery Address') }}
                </div>
                <div class="font-semibold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
                  {{ resolvedDeliveryAddress }}
                </div>
              </div>

              <div v-if="order?.order_notes" class="sm:col-span-2">
                <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ማስታወሻ' : 'Order Note' }}</div>
                <div class="text-[#553B2D] dark:text-[#E8D8C4] mt-0.5">“{{ order.order_notes }}”</div>
              </div>
            </div>

            <!-- Items -->
            <div class="space-y-3">
              <div class="text-xs font-semibold uppercase tracking-wider text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.t('bakes_in_order') }} ({{ displayItems.length }})
              </div>
              <div class="divide-y divide-[#EFE6DA] dark:divide-[#382318]">
                <div
                  v-for="item in displayItems"
                  :key="item.order_item_id || item.product_name"
                  class="py-3 first:pt-0 flex justify-between items-center text-sm"
                >
                  <div class="flex items-center gap-3">
                    <span class="px-2.5 py-0.5 rounded-lg bg-[#F8F3EA] dark:bg-[#241710] font-bold text-xs text-[#DE1B54]">
                      {{ item.quantity }}×
                    </span>
                    <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                      {{ localeStore.tProduct(item.product?.product_name || item.product_name) }}
                    </span>
                  </div>
                  <span class="font-bold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.formatPrice((item.unit_price || item.price) * item.quantity) }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Totals -->
            <div class="pt-4 border-t border-[#EFE6DA] dark:border-[#382318] space-y-2 text-sm">
              <div class="flex justify-between text-[#786B60] dark:text-[#C5B7AF]">
                <span>{{ localeStore.t('subtotal') }}</span>
                <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.formatPrice(itemsSubtotal) }}</span>
              </div>
              <div v-if="Number(order?.delivery_fee) > 0" class="flex justify-between text-[#786B60] dark:text-[#C5B7AF]">
                <span>{{ localeStore.t('delivery_fee') }}</span>
                <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.formatPrice(order?.delivery_fee) }}</span>
              </div>
              <div class="pt-2 border-t border-[#EFE6DA] dark:border-[#382318] flex justify-between items-baseline">
                <span class="text-base font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('grand_total') }}</span>
                <span class="text-2xl font-heading font-bold text-[#DE1B54]">{{ localeStore.formatPrice(order?.total_amount || itemsSubtotal) }}</span>
              </div>
            </div>

            <div class="pt-2 flex justify-end">
              <router-link
                to="/shop"
                class="px-6 py-3 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full transition"
              >
                {{ localeStore.t('continue_shopping') }} →
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Proof Lightbox Modal -->
      <div
        v-if="previewProofImage"
        @click="previewProofImage = null"
        class="fixed inset-0 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 z-50 cursor-pointer print:hidden"
      >
        <div
          @click.stop
          class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-3xl max-w-2xl w-full p-5 shadow-2xl space-y-4 cursor-default"
        >
          <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
            <h3 class="text-base font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የተላከ የክፍያ ደረሰኝ' : 'Submitted Payment Receipt' }}
            </h3>
            <button type="button" @click="previewProofImage = null" class="p-1.5 text-[#786B60] hover:text-[#29231F] cursor-pointer">
              <SvgIcon name="x" class="w-4 h-4" />
            </button>
          </div>
          <div class="max-h-[72vh] overflow-auto flex items-center justify-center bg-[#F8F3EA] dark:bg-black/20 rounded-2xl p-2">
            <img :src="previewProofImage" alt="Payment Proof" class="max-w-full max-h-[68vh] object-contain rounded-xl" />
          </div>
          <div class="flex justify-end">
            <button
              type="button"
              @click="previewProofImage = null"
              class="px-5 py-2 text-sm font-bold bg-[#DE1B54] text-white rounded-xl cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ዝጋ' : 'Close' }}
            </button>
          </div>
        </div>
      </div>

      <!-- PRINT MEDIA RECEIPT (Dedicated A4 Print View - Updated to Kenean Dessie Brand) -->
      <div
        v-if="order"
        id="order-receipt-container"
        class="hidden print:block bg-white text-[#1A1412] font-sans antialiased"
        aria-label="Kenean Cake & Bread Official Order Receipt"
      >
        <div class="receipt-card max-w-[760px] mx-auto p-6 bg-white border border-[#D4C8BE] rounded-2xl">
          <div class="flex items-start justify-between border-b-2 border-[#3D251E] pb-3 mb-3">
            <div class="space-y-0.5">
              <div class="flex items-center space-x-2">
                <SvgIcon name="cupcake" class="w-6 h-6 text-[#DE1B54]" />
                <span class="font-serif font-bold text-2xl text-[#3D251E]">Kenean</span>
                <span class="text-xs uppercase font-sans font-bold tracking-widest text-[#553B2D] ml-1">Cake &amp; Bread</span>
              </div>
              <p class="text-[11px] text-[#5C4A3E] font-medium">
                Artisan Cakes &middot; Fresh Daily Bread &middot; Dessie, Ethiopia
              </p>
            </div>

            <div class="text-right space-y-1">
              <div class="inline-block border-2 border-[#3D251E] px-3 py-0.5 rounded text-xs font-bold tracking-widest text-[#3D251E] uppercase">
                ORDER RECEIPT
              </div>
              <div class="text-[11px] font-bold text-[#3D251E]">
                Status: <span class="uppercase px-2 py-0.5 rounded bg-[#F8F3EA] border border-[#E6DED3]">{{ order.order_status || 'Confirmed' }}</span>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 text-xs border-b border-[#E6DED3] pb-3 mb-3">
            <div class="space-y-0.5">
              <div class="text-[10px] font-bold uppercase tracking-wider text-[#8A796E]">Fulfilling Branch</div>
              <div class="font-bold text-[#3D251E] text-sm">{{ resolvedBranchName }}</div>
              <div class="text-[#5C4A3E] text-[11px]">{{ resolvedBranchAddress }}</div>
              <div class="text-[#5C4A3E] text-[11px]">{{ resolvedBranchPhone }} &middot; {{ resolvedBranchEmail }}</div>
            </div>

            <div class="space-y-0.5 text-right">
              <div class="text-[10px] font-bold uppercase tracking-wider text-[#8A796E]">Order Reference</div>
              <div class="font-mono font-bold text-base text-[#3D251E]">#{{ order.order_number }}</div>
              <div class="text-[#5C4A3E] text-[11px]">Placed: {{ orderDateFormatted }}</div>
              <div class="text-[#8A796E] text-[10px]">Printed: {{ printTimestamp }}</div>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 bg-[#FAF7F2] border border-[#E6DED3] rounded-xl p-3 text-xs mb-3">
            <div class="space-y-0.5">
              <div class="text-[10px] font-bold uppercase tracking-wider text-[#8A796E]">Customer</div>
              <div class="font-bold text-[#3D251E] text-sm">{{ resolvedCustomerName }}</div>
              <div class="text-[#5C4A3E] text-[11px]">{{ resolvedCustomerPhone }}</div>
              <div v-if="resolvedCustomerEmail" class="text-[#5C4A3E] text-[11px] truncate">{{ resolvedCustomerEmail }}</div>
            </div>

            <div class="space-y-0.5">
              <div class="text-[10px] font-bold uppercase tracking-wider text-[#8A796E]">Fulfillment</div>
              <div class="font-bold text-[#3D251E] text-xs">
                {{ order.fulfillment_method === 'Delivery' ? 'Dessie Doorstep Delivery' : 'Branch Counter Pickup' }}
              </div>
              <div class="text-[#5C4A3E] text-[11px]">{{ resolvedDeliveryAddress }}</div>
              <div v-if="order.preferred_time_slot" class="text-[#DE1B54] text-[11px] font-bold">{{ order.preferred_time_slot }}</div>
            </div>
          </div>

          <table class="w-full text-left text-xs border-collapse mb-3">
            <thead>
              <tr class="border-b-2 border-[#3D251E] text-[10px] font-bold uppercase tracking-wider text-[#3D251E]">
                <th class="py-1.5 px-2 w-8 text-center">#</th>
                <th class="py-1.5 px-2">Item</th>
                <th class="py-1.5 px-3 text-right">Unit Price</th>
                <th class="py-1.5 px-3 text-center">Qty</th>
                <th class="py-1.5 px-2 text-right">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DED3]">
              <tr v-for="(item, idx) in displayItems" :key="item.order_item_id || idx">
                <td class="py-1.5 px-2 text-center text-[#8A796E] font-mono text-[11px]">{{ idx + 1 }}</td>
                <td class="py-1.5 px-2 font-bold text-[11px]">{{ localeStore.tProduct(item.product?.product_name || item.product_name) }}</td>
                <td class="py-1.5 px-3 text-right font-mono text-[11px]">ETB {{ Number(item.unit_price || item.price || 0).toFixed(2) }}</td>
                <td class="py-1.5 px-3 text-center font-bold text-[11px]">{{ item.quantity }}</td>
                <td class="py-1.5 px-2 text-right font-mono font-bold text-[11px]">ETB {{ Number((item.unit_price || item.price || 0) * (item.quantity || 1)).toFixed(2) }}</td>
              </tr>
            </tbody>
          </table>

          <div class="grid grid-cols-12 gap-3 border-t-2 border-[#3D251E] pt-2.5 mb-3">
            <div class="col-span-7 space-y-1 text-[11px] text-[#5C4A3E]">
              <div class="text-[10px] font-bold uppercase tracking-wider text-[#8A796E]">Payment</div>
              <div><strong class="text-[#3D251E]">Method:</strong> {{ resolvedPaymentMethod }}</div>
              <div><strong class="text-[#3D251E]">Status:</strong> {{ resolvedPaymentStatus }}</div>
              <div v-if="resolvedTransactionRef"><strong class="text-[#3D251E]">Ref:</strong> {{ resolvedTransactionRef }}</div>
            </div>

            <div class="col-span-5 space-y-1 text-[11px]">
              <div class="flex justify-between"><span>Subtotal:</span><span class="font-mono">ETB {{ Number(itemsSubtotal).toFixed(2) }}</span></div>
              <div class="flex justify-between"><span>Delivery Fee:</span><span class="font-mono">{{ Number(order.delivery_fee) > 0 ? `ETB ${Number(order.delivery_fee).toFixed(2)}` : 'ETB 0.00' }}</span></div>
              <div class="border-t border-[#3D251E] pt-1 flex justify-between font-bold text-xs text-[#3D251E]">
                <span>Grand Total:</span>
                <span class="font-mono">ETB {{ Number(order.total_amount || itemsSubtotal).toFixed(2) }}</span>
              </div>
            </div>
          </div>

          <div class="border-t border-dashed border-[#E6DED3] pt-2.5 text-center text-[10px] text-[#7A6B60]">
            Thank you for choosing Kenean Cake &amp; Bread Bakery &middot; Dessie, Ethiopia
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useDialogStore } from '../../stores/dialog';
import { useLocaleStore } from '../../stores/locale';
import { usePushStore } from '../../stores/push';
import api from '../../api';

const route = useRoute();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();
const dialog = useDialogStore();
const localeStore = useLocaleStore();
const pushStore = usePushStore();

const enableOrderPushAlerts = async () => {
  const res = await pushStore.subscribe();
  if (res.success) {
    toast.success(res.message);
  } else if (res.message) {
    toast.error(res.message);
  }
};

const orderNumberParam = computed(() => route.params.order_number || route.params.id || '');
const order = ref(null);
const loadingOrder = ref(true);
const cancelling = ref(false);

const previewProofImage = ref(null);
const reuploadingProof = ref(false);
const reuploadFile = ref(null);
const reuploadError = ref('');

const handleReuploadFileChange = (e) => {
  const file = e.target.files?.[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) {
    toast.error('Screenshot must be 5MB or less');
    return;
  }
  reuploadFile.value = file;
};

const submitReuploadProof = async () => {
  if (!reuploadFile.value) {
    toast.warning('Please choose an image file first.');
    return;
  }
  reuploadingProof.value = true;
  reuploadError.value = '';
  try {
    const formData = new FormData();
    formData.append('payment_screenshot', reuploadFile.value);

    const res = await api.post(`/orders/${order.value.order_id}/reupload-proof`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });

    toast.success(res.data.message || 'Payment proof uploaded successfully! Our seller will verify it shortly.');
    reuploadFile.value = null;
    await loadOrder();
  } catch (err) {
    console.error('Failed to reupload proof', err);
    reuploadError.value = err.response?.data?.message || 'Failed to upload screenshot. Please try again.';
    toast.error(reuploadError.value);
  } finally {
    reuploadingProof.value = false;
  }
};

const orderDateFormatted = computed(() => {
  const d = order.value?.placed_at || order.value?.created_at;
  if (!d) return 'Today';
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
});

const statusHeadlineShort = computed(() => {
  const s = order.value?.order_status || 'Pending';
  if (localeStore.isAmharic) {
    switch (s) {
      case 'Confirmed': return 'ክፍያ ተረጋግጧል';
      case 'Pending': return 'በመጠባበቅ ላይ';
      case 'Preparing': return 'በኩሽና ውስጥ';
      case 'Ready': return 'ለመውሰድ ዝግጁ';
      case 'Out for delivery': return 'በመንገድ ላይ';
      case 'Completed': return 'ተጠናቋል';
      case 'Cancelled': return 'ተሰርዟል';
      default: return 'በሂደት ላይ';
    }
  }
  return s;
});

function isStepActiveOrDone(step) {
  const status = order.value?.order_status || 'Pending';
  if (status === 'Cancelled') return false;
  if (status === 'Pending') return step <= 1;
  if (status === 'Confirmed') return step <= 2;
  if (status === 'Preparing') return step <= 3;
  if (status === 'Out for delivery' || status === 'Ready') return step <= 4;
  if (status === 'Completed') return step <= 5;
  return false;
}

const progressSteps = computed(() => {
  const s = order.value?.order_status || 'Pending';
  const branch = localeStore.tBranch(resolvedBranchName.value);
  const isPickup = order.value?.fulfillment_method === 'Pickup';

  return [
    {
      num: 1,
      done: isStepActiveOrDone(1),
      active: s === 'Pending',
      title: localeStore.isAmharic ? 'ትዕዛዝ ተቀብለናል' : 'Order Placed',
      desc: localeStore.isAmharic ? `ክምችት ተይዟል (${branch})` : `Stock reserved at ${branch}`,
    },
    {
      num: 2,
      done: isStepActiveOrDone(2),
      active: s === 'Confirmed',
      title: localeStore.isAmharic ? 'በቅርንጫፉ ተረጋግጧል' : 'Confirmed by Branch',
      desc: isStepActiveOrDone(2)
        ? (localeStore.isAmharic ? 'ክፍያ እና ትዕዛዝ ተረጋግጧል' : 'Payment & order confirmed')
        : (localeStore.isAmharic ? 'የቅርንጫፉን ማረጋገጫ በመጠባበቅ ላይ' : 'Awaiting branch confirmation'),
    },
    {
      num: 3,
      done: isStepActiveOrDone(4),
      active: s === 'Preparing',
      title: localeStore.isAmharic ? 'በመጋገር እና ዝግጅት ላይ' : 'Baking & Packing',
      desc: localeStore.isAmharic ? 'በኩሽና ውስጥ ትኩስ እየተዘጋጀ ነው' : 'Freshly baked and packed',
    },
    {
      num: 4,
      done: isStepActiveOrDone(5),
      active: s === 'Ready' || s === 'Out for delivery',
      title: isPickup
        ? (localeStore.isAmharic ? 'ለመውሰድ ዝግጁ ነው' : 'Ready at Counter')
        : (localeStore.isAmharic ? 'በማድረስ ላይ' : 'Out for Delivery'),
      desc: isPickup
        ? (localeStore.isAmharic ? 'ከቅርንጫፉ ካውንተር መውሰድ ይችላሉ' : 'Ready for counter collection')
        : (localeStore.isAmharic ? 'አድራሹ ወደ ደጃፍዎ እየመጣ ነው' : 'Dessie courier on the way'),
    },
    {
      num: 5,
      done: isStepActiveOrDone(5),
      active: s === 'Completed',
      title: isPickup
        ? (localeStore.isAmharic ? 'ተረክበዋል' : 'Picked Up')
        : (localeStore.isAmharic ? 'ደርሷል' : 'Delivered'),
      desc: localeStore.isAmharic ? 'ትዕዛዙ ተጠናቋል' : 'Order complete',
    },
  ];
});

const canCustomerCancel = computed(() => {
  const s = order.value?.order_status;
  return s === 'Pending' || s === 'Confirmed';
});

const displayItems = computed(() => order.value?.items || []);

const itemsSubtotal = computed(() => {
  return displayItems.value.reduce((acc, item) => acc + ((item.unit_price || item.price || 0) * (item.quantity || 1)), 0);
});

const loadOrder = async (showLoading = true) => {
  if (!orderNumberParam.value) {
    order.value = null;
    loadingOrder.value = false;
    return;
  }
  if (showLoading && !order.value) {
    loadingOrder.value = true;
  }
  try {
    const res = await api.get(`/orders/${orderNumberParam.value}`);
    order.value = res.data;
  } catch (err) {
    console.error('Failed to load order', err);
    if (!order.value) {
      order.value = null;
    }
  } finally {
    if (showLoading) {
      loadingOrder.value = false;
    }
  }
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  loadOrder();

  realtimeUnsubs = [
    realtimeStore.on('order', () => loadOrder(false)),
    realtimeStore.on('payment', () => loadOrder(false)),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadOrder(false);
    }
  }, 6000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});

function statusBadgeClass(status) {
  switch (status) {
    case 'Pending':
      return 'bg-[#F8F3EA] text-[#553B2D] border border-[#DFD1C0] dark:bg-[#241710] dark:text-[#E8D8C4]';
    case 'Confirmed':
      return 'bg-[#FFF5F7] text-[#DE1B54] border border-[#F5C6D4] dark:bg-[#341822] dark:border-[#58263A]';
    case 'Preparing':
      return 'bg-[#F3ECE1] text-[#553B2D] border border-[#DFD1C0] dark:bg-[#2A1B13] dark:text-[#E8D8C4]';
    case 'Out for delivery':
    case 'Ready':
    case 'Completed':
      return 'bg-[#EEF6F1] text-[#387A54] border border-[#C5DFCF] dark:bg-emerald-950/50 dark:text-emerald-400';
    case 'Cancelled':
      return 'bg-[#FAF0F0] text-[#DE1B54] border border-[#E8C4C4] dark:bg-rose-950/40 dark:text-rose-300';
    default:
      return 'bg-[#F8F3EA] text-[#29231F] border border-[#E6DED3]';
  }
}

async function cancelOrder() {
  const confirmed = await dialog.confirm({
    title: 'Cancel Order',
    message: 'Are you sure you want to cancel this order? Any payment made will be refunded and stock reservation released.',
    confirmText: 'Yes, Cancel Order',
    variant: 'danger',
  });
  if (!confirmed) return;

  cancelling.value = true;
  try {
    await api.post(`/orders/${order.value?.order_number || orderNumberParam.value}/cancel`, {
      reason: 'Cancelled by customer before preparation',
    });
    toast.success('Your order has been cancelled and stock reservation released.');
    await loadOrder();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to cancel order.');
  } finally {
    cancelling.value = false;
  }
}

function printReceipt() {
  const originalTitle = document.title;
  if (order.value?.order_number) {
    document.title = `Kenean-Receipt-${order.value.order_number}`;
  }
  window.print();
  setTimeout(() => {
    document.title = originalTitle;
  }, 1000);
}

const printTimestamp = computed(() => {
  return new Date().toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
});

const resolvedCustomerName = computed(() => order.value?.customer_name || order.value?.user?.full_name || 'Valued Customer');
const resolvedCustomerPhone = computed(() => order.value?.customer_phone || order.value?.user?.phone || 'N/A');
const resolvedCustomerEmail = computed(() => order.value?.customer_email || order.value?.user?.email || null);
const resolvedBranchName = computed(() => order.value?.branch?.branch_name || 'Main Branch - Dessie Piazza');
const resolvedBranchAddress = computed(() => order.value?.branch?.address || 'Piazza Commercial Center, Dessie, Ethiopia');
const resolvedBranchPhone = computed(() => order.value?.branch?.phone || '+251 91 122 3344');
const resolvedBranchEmail = computed(() => order.value?.branch?.email || 'info@keneanbakery.com');

const resolvedPaymentMethod = computed(() => {
  return order.value?.payment?.payment_method ||
    (order.value?.payments && order.value.payments.length > 0 ? order.value.payments[0].payment_method : null) ||
    'Telebirr';
});

const resolvedPaymentStatus = computed(() => {
  return order.value?.payment?.payment_status ||
    (order.value?.payments && order.value.payments.length > 0 ? order.value.payments[0].payment_status : null) ||
    'Pending';
});

const resolvedTransactionRef = computed(() => {
  return order.value?.payment?.transaction_reference ||
    (order.value?.payments && order.value.payments.length > 0 ? order.value.payments[0].transaction_reference : null) ||
    null;
});

const resolvedDeliveryAddress = computed(() => {
  if (order.value?.fulfillment_method === 'Pickup') {
    return order.value?.branch?.address || 'Piazza Commercial Center, Dessie';
  }
  if (order.value?.address?.street) {
    const a = order.value.address;
    return [a.street, a.city, a.region].filter(Boolean).join(', ');
  }
  return order.value?.delivery_address || 'Dessie, Ethiopia';
});
</script>

<style>
@media print {
  @page {
    size: A4 portrait;
    margin: 8mm 10mm;
  }

  html, body {
    margin: 0 !important;
    padding: 0 !important;
    height: auto !important;
    min-height: 100% !important;
    background: #ffffff !important;
    color: #1a1412 !important;
    font-size: 11pt !important;
    line-height: 1.3 !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  #app, main, .sweetbakes-container {
    background: #ffffff !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  header,
  footer,
  nav,
  aside,
  .print\:hidden,
  .no-print {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
  }

  #order-receipt-container {
    display: block !important;
    visibility: visible !important;
    position: static !important;
    width: 100% !important;
    max-width: 760px !important;
    margin: 0 auto !important;
    padding: 0 !important;
    background: #ffffff !important;
    color: #1a1412 !important;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
  }

  #order-receipt-container .receipt-card {
    border: 1px solid #d4c8be !important;
    border-radius: 12px !important;
    box-shadow: none !important;
    background-color: #ffffff !important;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
  }
}
</style>
