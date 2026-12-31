<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <div class="flex items-center space-x-2 flex-wrap">
          <h2 class="dash-title text-xl sm:text-2xl text-[#2B1810] dark:text-[#FAF4ED]">
            {{ isAmharic ? 'ክፍያዎች እና ገንዘብ አሰባሰብ' : 'Payments & Verification' }}
          </h2>
          <span class="dash-badge-preparing">
            <span class="inline-flex items-center gap-1"><SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" /><span>{{ userBranchName }}</span></span>
          </span>
        </div>
        <p class="dash-subtitle mt-0.5 text-[#7D6E64] dark:text-[#A69284]">
          {{ isAmharic ? 'የቴሌብር፣ ንግድ ባንክ (CBE) እና የእጅ በእጅ ክፍያዎችን በቀላሉ ያረጋግጡና ይቆጣጠሩ' : 'Verify CBE Birr & Telebirr transfer proofs, reconcile collections, and manage payments.' }}
        </p>
      </div>
      <div class="flex items-center space-x-2">
        <button
          @click="refreshData"
          class="dash-btn-secondary text-xs sm:text-sm flex items-center space-x-1.5 cursor-pointer"
          :title="isAmharic ? 'አድስ' : 'Refresh'"
        >
          <SvgIcon name="refresh-cw" :class="['w-4 h-4', {'animate-spin': loading || verificationsLoading}]" />
          <span>{{ isAmharic ? 'አድስ' : 'Refresh' }}</span>
        </button>
        <button
          @click="exportCSV"
          class="dash-btn-secondary text-xs sm:text-sm flex items-center space-x-1.5 cursor-pointer"
        >
          <SvgIcon name="download" class="w-4 h-4" />
          <span>{{ isAmharic ? 'CSV አውርድ' : 'Export CSV' }}</span>
        </button>
      </div>
    </div>

    <!-- View Switcher Tabs -->
    <div class="flex items-center space-x-2 border-b border-[#EFE8DF] dark:border-[#382318] pb-2">
      <button
        type="button"
        @click="activeView = 'verifications'"
        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center space-x-2 cursor-pointer"
        :class="activeView === 'verifications'
          ? 'bg-[#DE1B54] text-white shadow-xs'
          : 'bg-white dark:bg-[#1E120B] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-[#25150E] border border-gray-200 dark:border-[#382318]'"
      >
        <SvgIcon name="camera" class="w-4 h-4 text-[#DE1B54]" />
        <span>{{ isAmharic ? 'የክፍያ ማረጋገጫዎች' : 'Payment Verifications' }}</span>
        <span
          v-if="summaryVerif.pending > 0"
          class="px-2 py-0.5 rounded-full text-[10px] font-black"
          :class="activeView === 'verifications' ? 'bg-white text-[#DE1B54]' : 'bg-[#DE1B54] text-white'"
        >
          {{ summaryVerif.pending }}
        </span>
      </button>

      <button
        type="button"
        @click="activeView = 'ledger'"
        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center space-x-2 cursor-pointer"
        :class="activeView === 'ledger'
          ? 'bg-[#DE1B54] text-white shadow-xs'
          : 'bg-white dark:bg-[#1E120B] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-[#25150E] border border-gray-200 dark:border-[#382318]'"
      >
        <SvgIcon name="file-text" class="w-4 h-4" />
        <span>{{ isAmharic ? 'የግብይቶች ዝርዝር' : 'Transactions Ledger' }}</span>
      </button>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: PAYMENT VERIFICATIONS DASHBOARD -->
    <!-- ========================================================================= -->
    <div v-if="activeView === 'verifications'" class="space-y-6">
      <!-- Verifications Filter Bar -->
      <div class="dash-card p-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="relative flex-1">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
            <SvgIcon name="search" class="w-4 h-4 text-gray-400" />
          </span>
          <input
            v-model="verifSearch"
            type="text"
            placeholder="Search by order #, customer name, phone, or branch..."
            class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#DE1B54]/30"
          />
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <!-- Status Filter Tabs -->
          <div class="flex items-center space-x-1 bg-gray-100 dark:bg-[#160E0A] p-1 rounded-xl">
            <button
              v-for="st in [
                { key: 'all', label: `All (${summaryVerif.all || 0})` },
                { key: 'pending', label: `Pending (${summaryVerif.pending || 0})` },
                { key: 'paid', label: `Approved (${summaryVerif.approved || 0})` },
                { key: 'rejected', label: `Rejected (${summaryVerif.rejected || 0})` },
              ]"
              :key="st.key"
              @click="verifStatusFilter = st.key"
              class="px-3 py-1 text-xs font-bold rounded-lg transition cursor-pointer"
              :class="verifStatusFilter === st.key ? 'bg-white dark:bg-[#25150E] text-[#DE1B54] shadow-xs' : 'text-gray-600 dark:text-gray-400'"
            >
              {{ st.label }}
            </button>
          </div>

          <!-- Method Filter -->
          <select
            v-model="verifMethodFilter"
            class="bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] text-xs font-semibold rounded-xl px-3 py-2 cursor-pointer focus:outline-none"
          >
            <option value="all">All Methods</option>
            <option value="CBE Birr">CBE Birr</option>
            <option value="Telebirr">Telebirr</option>
          </select>
        </div>
      </div>

      <!-- Verifications Table -->
      <div class="dash-card overflow-hidden">
        <div class="p-5 border-b border-[#EFE8DF] dark:border-[#382318] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div>
            <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15] dark:text-[#FAF4ED] flex items-center space-x-2">
              <SvgIcon name="camera" class="w-4 h-4 text-[#DE1B54]" />
              <span>
                {{ isBranchScoped ? `${userBranchName} Payment Verifications` : 'All Branches Payment Verifications' }}
              </span>
            </h3>
            <p class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-0.5">
              Verify customer transfer screenshots for CBE & Telebirr orders. Approving moves order to Preparing.
            </p>
          </div>
          <span class="text-xs font-mono font-bold text-[#DE1B54]">
            {{ filteredVerifications.length }} records
          </span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[950px] text-left text-xs sm:text-sm">
            <thead class="bg-[#FAF6F0] dark:bg-[#160E0A] text-[11px] font-bold text-[#827165] dark:text-[#A8988E] tracking-wider uppercase border-b border-[#EFE8DF] dark:border-[#382318]">
              <tr>
                <th class="py-3 px-4">Order &amp; Products</th>
                <th class="py-3 px-4">Customer</th>
                <th class="py-3 px-4">Branch</th>
                <th class="py-3 px-4">Method &amp; Amount</th>
                <th class="py-3 px-4">Screenshot</th>
                <th class="py-3 px-4">Verification Status</th>
                <th class="py-3 px-4">Date</th>
                <th class="py-3 px-4 text-center">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4] dark:divide-[#382318]">
              <tr
                v-if="verificationsLoading"
                class="text-center py-10 text-xs text-[#7D6E64] dark:text-[#A69284]"
              >
                <td colspan="8" class="py-10">
                  <div class="flex items-center justify-center space-x-2">
                    <SvgIcon name="refresh-cw" class="w-5 h-5 animate-spin text-[#DE1B54]" />
                    <span>Loading payment verifications...</span>
                  </div>
                </td>
              </tr>
              <tr
                v-else-if="filteredVerifications.length === 0"
                class="text-center py-10 text-xs text-[#7D6E64] dark:text-[#A69284]"
              >
                <td colspan="8" class="py-10">
                  No payment verifications found matching your criteria.
                </td>
              </tr>
              <tr
                v-for="v in paginatedVerifications"
                :key="v.payment_id"
                class="hover:bg-[#FCFAF7] dark:hover:bg-[#1E120B] transition"
              >
                <!-- Order & Ordered Products -->
                <td class="py-3.5 px-4">
                  <div class="font-mono font-bold text-[#2B1810] dark:text-[#FAF4ED]">
                    #{{ v.order_number }}
                  </div>
                  <div v-if="v.items && v.items.length > 0" class="text-[11px] text-[#7D6E64] dark:text-[#A69284] mt-1 space-y-0.5 max-w-[220px]">
                    <div v-for="it in v.items" :key="it.order_item_id" class="truncate font-medium">
                      • {{ it.quantity }}x {{ it.product_name }}
                    </div>
                  </div>
                  <div v-else class="text-[11px] text-[#7D6E64] dark:text-[#A69284] italic mt-0.5">
                    Cake / Bakery Order
                  </div>
                </td>

                <!-- Customer -->
                <td class="py-3.5 px-4">
                  <div class="font-semibold text-[#2B1810] dark:text-[#FAF4ED]">
                    {{ v.customer_name || 'Customer' }}
                  </div>
                  <div v-if="v.customer_phone" class="text-[11px] text-[#7D6E64] dark:text-[#A69284] mt-0.5">
                    <span class="inline-flex items-center gap-1"><SvgIcon name="phone" class="w-3.5 h-3.5 text-gray-500" /><span>{{ v.customer_phone }}</span></span>
                  </div>
                  <div v-if="v.customer_email" class="text-[10px] text-gray-400 truncate max-w-[140px]" :title="v.customer_email">
                    <span class="inline-flex items-center gap-1"><SvgIcon name="mail" class="w-3.5 h-3.5 text-gray-500" /><span>{{ v.customer_email }}</span></span>
                  </div>
                </td>

                <!-- Branch -->
                <td class="py-3.5 px-4">
                  <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 dark:bg-[#25150E] text-gray-700 dark:text-gray-300">
                    <span class="inline-flex items-center gap-1"><SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" /><span>{{ v.branch_name }}</span></span>
                  </span>
                </td>

                <!-- Method & Amount -->
                <td class="py-3.5 px-4">
                  <div class="font-bold text-sm text-[#2B1810] dark:text-[#FAF4ED]">
                    ETB {{ Number(v.amount).toLocaleString() }}
                  </div>
                  <div class="text-xs font-semibold mt-0.5" :class="v.payment_method?.toLowerCase().includes('telebirr') ? 'text-[#553B2D] dark:text-[#E8D8C4]' : 'text-[#DE1B54]'">
                    {{ v.payment_method }}
                  </div>
                  <div v-if="v.transaction_ref && v.transaction_ref !== '—'" class="font-mono text-[10px] text-gray-400 mt-0.5">
                    Ref: {{ v.transaction_ref }}
                  </div>
                </td>

                <!-- Screenshot Proof -->
                <td class="py-3.5 px-4">
                  <div v-if="v.receipt_url || v.payment_screenshot" class="flex items-center space-x-2">
                    <button
                      type="button"
                      @click="openLightbox(v)"
                      class="w-12 h-12 rounded-lg overflow-hidden border border-gray-200 dark:border-[#382318] bg-black/5 hover:opacity-80 transition cursor-pointer relative group shrink-0 shadow-2xs"
                      title="Click to view full receipt"
                    >
                      <img
                        :src="v.receipt_url || v.payment_screenshot"
                        alt="Receipt"
                        class="w-full h-full object-cover"
                      />
                      <span class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                        <SvgIcon name="search" class="w-4 h-4 text-white" />
                      </span>
                    </button>
                    <button
                      type="button"
                      @click="openLightbox(v)"
                      class="text-xs text-[#DE1B54] font-bold hover:underline cursor-pointer"
                    >
                      View Proof
                    </button>
                  </div>
                  <span v-else class="text-[11px] text-gray-400 italic">No receipt</span>
                </td>

                <!-- Verification Status & History -->
                <td class="py-3.5 px-4">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-xs font-bold inline-block"
                    :class="{
                      'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300': v.payment_status === 'Paid',
                      'bg-slate-100 text-slate-700 dark:bg-slate-900/60 dark:text-slate-300 border border-slate-200 dark:border-slate-800': v.payment_status === 'Pending Verification',
                      'bg-rose-50 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-300': v.payment_status === 'Rejected',
                    }"
                  >
                    {{ v.payment_status }}
                  </span>
                  <div v-if="v.rejection_reason" class="text-[10px] text-rose-600 dark:text-rose-400 mt-1 max-w-[160px] leading-tight">
                    Reason: {{ v.rejection_reason }}
                  </div>
                  <div v-if="v.verifier_name && (v.payment_status === 'Paid' || v.payment_status === 'Rejected')" class="text-[10px] text-gray-500 mt-0.5">
                    {{ v.payment_status === 'Paid' ? 'Verified' : 'Rejected' }} by {{ v.verifier_name }}
                  </div>
                  <div v-if="v.verified_at" class="text-[9px] text-gray-400">
                    {{ formatDate(v.verified_at) }}
                  </div>
                </td>

                <!-- Submission Date -->
                <td class="py-3.5 px-4 text-xs text-[#7D6E64] dark:text-[#A69284]">
                  {{ formatDate(v.order_date || v.created_at) }}
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-4 text-center">
                  <div
                    v-if="v.payment_status === 'Pending Verification' || (v.payment_screenshot && v.payment_status !== 'Paid')"
                    class="flex items-center justify-center space-x-1.5"
                  >
                    <button
                      type="button"
                      :disabled="approvingId === v.payment_id || rejectingId === v.payment_id"
                      @click="approvePayment(v)"
                      class="px-2.5 py-1 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-bold transition shadow-2xs flex items-center space-x-1 cursor-pointer active:scale-95 disabled:opacity-50"
                      title="Approve and mark order preparing"
                    >
                      <SvgIcon v-if="approvingId === v.payment_id" name="refresh-cw" class="w-3.5 h-3.5 animate-spin" />
                      <SvgIcon v-else name="check" class="w-3.5 h-3.5" />
                      <span>Approve</span>
                    </button>
                    <button
                      type="button"
                      :disabled="approvingId === v.payment_id || rejectingId === v.payment_id"
                      @click="rejectPayment(v)"
                      class="px-2.5 py-1 bg-[#DE1B54] hover:bg-[#C51345] text-white rounded-lg text-xs font-bold transition shadow-2xs flex items-center space-x-1 cursor-pointer active:scale-95 disabled:opacity-50"
                      title="Reject payment proof with reason"
                    >
                      <SvgIcon v-if="rejectingId === v.payment_id" name="refresh-cw" class="w-3.5 h-3.5 animate-spin" />
                      <SvgIcon v-else name="x" class="w-3.5 h-3.5" />
                      <span>Reject</span>
                    </button>
                  </div>
                  <span v-else-if="v.payment_status === 'Paid'" class="text-xs text-emerald-700 dark:text-emerald-400 font-bold inline-flex items-center space-x-1">
                    <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
                    <span>Verified</span>
                  </span>
                  <span v-else-if="v.payment_status === 'Rejected'" class="text-xs text-rose-700 dark:text-rose-400 font-bold inline-flex items-center space-x-1">
                    <SvgIcon name="x" class="w-4 h-4" />
                    <span>Rejected</span>
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <PaginationBar
          v-if="filteredVerifications.length > 0"
          v-model:currentPage="currentVerifPage"
          v-model:perPage="verifPerPage"
          :totalItems="filteredVerifications.length"
          :perPageOptions="verifPerPageOptions"
          itemName="verifications"
          itemNameAm="ማረጋገጫዎች"
          class="p-4 border-t border-[#EFE8DF] dark:border-[#382318]"
        />
      </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 2: GENERAL TRANSACTIONS LEDGER & REFUNDS -->
    <!-- ========================================================================= -->
    <div v-else-if="activeView === 'ledger'" class="space-y-6">
      <!-- 4 Summary Stat Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="dash-card p-5">
          <div class="dash-subtitle mb-1 text-[#7D6E64] dark:text-[#A69284]">{{ isAmharic ? 'የዛሬ የመስመር ላይ ገቢ' : 'Online revenue today' }}</div>
          <div class="dash-metric text-2xl sm:text-3xl font-black text-[#2B1810] dark:text-[#FAF4ED]">
            ETB {{ Number(summary.online_revenue_today || 0).toLocaleString() }}
          </div>
          <div class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-1">{{ isAmharic ? 'ቴሌብር እና ንግድ ባንክ' : 'Telebirr & CBE Birr' }}</div>
        </div>

        <div class="dash-card p-5">
          <div class="dash-subtitle mb-1 text-[#7D6E64] dark:text-[#A69284]">{{ isAmharic ? 'በመቀበያ/በማድረሻ የሚከፈል' : 'Pay on pickup/delivery' }}</div>
          <div class="dash-metric text-2xl sm:text-3xl font-black text-[#2B1810] dark:text-[#FAF4ED]">
            ETB {{ Number(summary.pay_on_pickup_delivery || 0).toLocaleString() }}
          </div>
          <div class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-1">{{ isAmharic ? 'ሊሰበሰብ የሚጠበቅ' : 'To be collected upon handover' }}</div>
        </div>

        <div class="dash-card p-5">
          <div class="dash-subtitle mb-1 text-[#7D6E64] dark:text-[#A69284]">{{ isAmharic ? 'ያልተሳኩ ክፍያዎች' : 'Failed transactions' }}</div>
          <div class="dash-metric text-2xl sm:text-3xl font-black text-[#DE1B54] dark:text-rose-400">
            {{ summary.failed_today || 0 }}
          </div>
          <div class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-1">{{ isAmharic ? 'ዛሬ የተመዘገቡ' : 'Logged today' }}</div>
        </div>

        <div class="dash-card p-5">
          <div class="dash-subtitle mb-1 text-[#7D6E64] dark:text-[#A69284]">{{ isAmharic ? 'የተመለሰ ገንዘብ (ሪፈንድ)' : 'Refunds this week' }}</div>
          <div class="dash-metric text-2xl sm:text-3xl font-black text-[#2B1810] dark:text-[#FAF4ED]">
            ETB {{ Number(summary.refunds_this_week || 0).toLocaleString() }}
          </div>
          <div class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-1">{{ isAmharic ? 'በዚህ ሳምንት' : 'Completed this week' }}</div>
        </div>
      </div>

      <!-- Filters Bar -->
      <div class="dash-card p-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="relative flex-1">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
            <SvgIcon name="search" class="w-4 h-4 text-gray-400" />
          </span>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by order #, transaction ref, customer name, or branch..."
            class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#DE1B54]/30"
          />
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <select
            v-model="statusFilter"
            class="bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] text-xs font-semibold rounded-xl px-3 py-2 cursor-pointer focus:outline-none"
          >
            <option value="all">All Statuses</option>
            <option value="paid">Paid</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed / Rejected</option>
          </select>

          <select
            v-model="methodFilter"
            class="bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] text-xs font-semibold rounded-xl px-3 py-2 cursor-pointer focus:outline-none"
          >
            <option value="all">All Gateways</option>
            <option value="Chapa">Chapa</option>
            <option value="Telebirr">Telebirr</option>
            <option value="CBE Birr">CBE Birr</option>
            <option value="cash">Pay on Pickup / Delivery</option>
          </select>

          <button
            @click="resetFilters"
            class="dash-btn-secondary text-xs px-3 py-2 cursor-pointer"
          >
            Reset
          </button>
        </div>
      </div>

      <!-- Ledger Table -->
      <div class="dash-card overflow-hidden">
        <div class="p-5 border-b border-[#EFE8DF] dark:border-[#382318] flex items-center justify-between">
          <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15] dark:text-[#FAF4ED]">
            {{ userBranchName }} Payment Transactions
          </h3>
          <span class="text-xs font-mono font-bold text-[#DE1B54]">
            {{ filteredPayments.length }} entries
          </span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[750px] text-left text-xs sm:text-sm">
            <thead class="bg-[#FAF6F0] dark:bg-[#160E0A] text-[11px] font-bold text-[#827165] dark:text-[#A8988E] tracking-wider uppercase border-b border-[#EFE8DF] dark:border-[#382318]">
              <tr>
                <th class="py-3 px-4">Order</th>
                <th class="py-3 px-4">Customer</th>
                <th class="py-3 px-4">Branch</th>
                <th class="py-3 px-4">Method</th>
                <th class="py-3 px-4">Amount</th>
                <th class="py-3 px-4">Ref</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4">Date</th>
                <th v-if="canRefund" class="py-3 px-4 text-center">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4] dark:divide-[#382318]">
              <tr
                v-if="loading"
                class="text-center py-10 text-xs text-[#7D6E64] dark:text-[#A69284]"
              >
                <td colspan="9" class="py-10">
                  <div class="flex items-center justify-center space-x-2">
                    <SvgIcon name="refresh-cw" class="w-5 h-5 animate-spin text-[#DE1B54]" />
                    <span>Loading transactions...</span>
                  </div>
                </td>
              </tr>
              <tr
                v-else-if="filteredPayments.length === 0"
                class="text-center py-10 text-xs text-[#7D6E64] dark:text-[#A69284]"
              >
                <td colspan="9" class="py-10">
                  No payment records found.
                </td>
              </tr>
              <tr
                v-for="p in paginatedPayments"
                :key="p.payment_id"
                class="hover:bg-[#FCFAF7] dark:hover:bg-[#1E120B] transition"
              >
                <td class="py-3.5 px-4 font-mono font-bold text-[#2B1810] dark:text-[#FAF4ED]">
                  #{{ p.order_number }}
                </td>
                <td class="py-3.5 px-4 font-semibold text-[#2B1810] dark:text-[#FAF4ED]">
                  {{ p.customer_name || 'Customer' }}
                </td>
                <td class="py-3.5 px-4">
                  <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 dark:bg-[#25150E] text-gray-700 dark:text-gray-300">
                    <span class="inline-flex items-center gap-1"><SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" /><span>{{ p.branch_name }}</span></span>
                  </span>
                </td>
                <td class="py-3.5 px-4 font-medium text-xs">
                  {{ p.method }}
                </td>
                <td class="py-3.5 px-4 font-bold">
                  ETB {{ Number(p.amount).toLocaleString() }}
                </td>
                <td class="py-3.5 px-4 font-mono text-[11px] text-[#7D6E64] dark:text-[#A69284]">
                  {{ p.transaction_ref }}
                </td>
                <td class="py-3.5 px-4">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-xs font-bold inline-block"
                    :class="{
                      'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300': p.status === 'Paid' || p.status === 'PAID_TEST',
                      'bg-slate-100 text-slate-700 dark:bg-slate-900/60 dark:text-slate-300 border border-slate-200 dark:border-slate-800': p.status === 'Pending' || p.status === 'Pending Verification',
                      'bg-rose-50 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-300': p.status === 'Failed' || p.status === 'Rejected' || p.status === 'Refunded',
                    }"
                  >
                    {{ p.status }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-xs text-[#7D6E64] dark:text-[#A69284]">
                  {{ p.order_date || p.created_at }}
                </td>
                <td v-if="canRefund" class="py-3.5 px-4 text-center">
                  <button
                    v-if="p.status === 'Paid' || p.status === 'PAID_TEST'"
                    type="button"
                    @click="populateRefund(p)"
                    class="text-[11px] font-bold text-[#DE1B54] hover:underline cursor-pointer"
                  >
                    Refund
                  </button>
                  <span v-else class="text-xs text-gray-400">—</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <PaginationBar
          v-if="filteredPayments.length > 0"
          v-model:currentPage="currentPaymentPage"
          v-model:perPage="paymentPerPage"
          :totalItems="filteredPayments.length"
          :perPageOptions="paymentPerPageOptions"
          itemName="payments"
          itemNameAm="ክፍያዎች"
          class="p-4 border-t border-[#EFE8DF] dark:border-[#382318]"
        />
      </div>

      <!-- Refund Initiation Section (Main Branch Manager) -->
      <div v-if="canRefund" class="dash-card p-6 space-y-4">
        <div class="border-b border-[#EFE8DF] dark:border-[#382318] pb-3">
          <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15] dark:text-[#FAF4ED] flex items-center space-x-2">
            <SvgIcon name="coins" class="w-4 h-4 text-emerald-600" />
            <span>{{ isAmharic ? 'የገንዘብ ተመላሽ ማድረጊያ (Refund Form)' : 'Issue Customer Refund' }}</span>
          </h3>
          <p class="text-xs text-[#7D6E64] dark:text-[#A69284] mt-0.5">
            {{ isAmharic ? 'ተመላሽ ገንዘብ ወደ መጀመሪያው የክፍያ ዘዴ ይመለሳል፤ የትዕዛዙ ሁኔታም ይሰረዛል።' : 'Refunds are credited to the original payment gateway. The order status updates to Cancelled.' }}
          </p>
        </div>

        <form @submit.prevent="submitRefund" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-[#2B1810] dark:text-[#FAF4ED] mb-1">
              {{ isAmharic ? 'የትዕዛዝ ቁጥር' : 'Order Number' }} *
            </label>
            <input
              v-model="refundForm.order_number"
              type="text"
              required
              placeholder="e.g. ORD-20261120-4256"
              class="w-full px-3.5 py-2 text-xs sm:text-sm bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#DE1B54]/30"
            />
          </div>

          <div>
            <label class="block text-xs font-bold text-[#2B1810] dark:text-[#FAF4ED] mb-1">
              {{ isAmharic ? 'የተመላሽ መጠን (ETB)' : 'Refund Amount (ETB)' }} *
            </label>
            <input
              v-model.number="refundForm.amount"
              type="number"
              step="0.01"
              min="1"
              required
              placeholder="0.00"
              class="w-full px-3.5 py-2 text-xs sm:text-sm bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#DE1B54]/30"
            />
          </div>

          <div>
            <label class="block text-xs font-bold text-[#2B1810] dark:text-[#FAF4ED] mb-1">
              {{ isAmharic ? 'የተመላሽ ምክንያት' : 'Reason for Refund' }} *
            </label>
            <input
              v-model="refundForm.reason"
              type="text"
              required
              placeholder="e.g. Out of stock, customer cancellation"
              class="w-full px-3.5 py-2 text-xs sm:text-sm bg-white dark:bg-[#160E0A] border border-[#E2D8CC] dark:border-[#382318] text-[#2B1810] dark:text-[#FAF4ED] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#DE1B54]/30"
            />
          </div>

          <div class="sm:col-span-3 flex justify-end">
            <button
              type="submit"
              :disabled="refunding"
              class="px-6 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-xs flex items-center space-x-1.5 cursor-pointer disabled:opacity-50"
            >
              <SvgIcon v-if="refunding" name="refresh-cw" class="w-4 h-4 animate-spin" />
              <span>{{ isAmharic ? 'ተመላሽ ገንዘብ ፈጽም' : 'Process Refund' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ========================================================================= -->
    <!-- LIGHTBOX MODAL: FULL RESOLUTION RECEIPT PREVIEW -->
    <!-- ========================================================================= -->
    <teleport to="body">
      <div
        v-if="lightboxItem"
        class="fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex flex-col items-center justify-center p-4 sm:p-6"
        @click.self="closeLightbox"
      >
        <div class="w-full max-w-3xl bg-[#FAF7F2] dark:bg-[#1E120B] rounded-3xl overflow-hidden shadow-2xl border border-gray-200 dark:border-[#382318] flex flex-col max-h-[90vh]">
          <!-- Top Bar -->
          <div class="px-5 py-4 border-b border-[#EFE8DF] dark:border-[#382318] flex items-center justify-between bg-white dark:bg-[#160E0A]">
            <div>
              <div class="font-bold text-sm text-[#2B1810] dark:text-[#FAF4ED] flex items-center space-x-2">
                <span class="inline-flex items-center gap-1"><SvgIcon name="camera" class="w-4 h-4 text-[#DE1B54]" /><span>Receipt Proof</span></span>
                <span class="font-mono text-xs text-[#DE1B54]">#{{ lightboxItem.order_number }}</span>
              </div>
              <p class="text-xs text-[#7D6E64] dark:text-[#A69284]">
                Customer: {{ lightboxItem.customer_name }} · Amount: ETB {{ Number(lightboxItem.amount).toLocaleString() }} ({{ lightboxItem.payment_method }})
              </p>
            </div>
            <button
              type="button"
              @click="closeLightbox"
              class="w-8 h-8 rounded-full bg-gray-100 dark:bg-[#25150E] hover:bg-gray-200 dark:hover:bg-[#382318] text-gray-700 dark:text-gray-300 flex items-center justify-center transition cursor-pointer text-sm font-bold"
              title="Close"
            ><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
          </div>

          <!-- Image Container with Zoom -->
          <div class="flex-1 overflow-auto p-4 flex items-center justify-center bg-stone-900/90 min-h-[300px]">
            <img
              :src="lightboxItem.receipt_url || lightboxItem.payment_screenshot"
              alt="Payment receipt proof"
              class="max-w-full max-h-[65vh] object-contain rounded-xl shadow-lg transition-transform duration-200"
              :style="{ transform: `scale(${zoomScale})` }"
            />
          </div>

          <!-- Bottom Actions Bar -->
          <div class="px-5 py-3 border-t border-[#EFE8DF] dark:border-[#382318] flex items-center justify-between bg-white dark:bg-[#160E0A]">
            <div class="flex items-center space-x-2">
              <button
                type="button"
                @click="zoomScale = Math.max(0.6, zoomScale - 0.2)"
                class="px-2.5 py-1 text-xs font-bold bg-gray-100 dark:bg-[#25150E] rounded-lg hover:bg-gray-200 transition cursor-pointer"
                title="Zoom Out"
              >
                <span class="inline-flex items-center gap-0.5"><SvgIcon name="search" class="w-3.5 h-3.5" /><span>-</span></span>
              </button>
              <button
                type="button"
                @click="zoomScale = 1"
                class="px-2.5 py-1 text-xs font-bold bg-gray-100 dark:bg-[#25150E] rounded-lg hover:bg-gray-200 transition cursor-pointer"
                title="Reset Zoom"
              >
                100%
              </button>
              <button
                type="button"
                @click="zoomScale = Math.min(2.5, zoomScale + 0.2)"
                class="px-2.5 py-1 text-xs font-bold bg-gray-100 dark:bg-[#25150E] rounded-lg hover:bg-gray-200 transition cursor-pointer"
                title="Zoom In"
              >
                <span class="inline-flex items-center gap-0.5"><SvgIcon name="search" class="w-3.5 h-3.5" /><span>+</span></span>
              </button>
            </div>

            <div class="flex items-center space-x-2">
              <a
                :href="lightboxItem.receipt_url || lightboxItem.payment_screenshot"
                target="_blank"
                download
                class="dash-btn-secondary text-xs px-3 py-1.5 cursor-pointer flex items-center space-x-1"
              >
                <SvgIcon name="save" class="w-4 h-4" />
                <span>Open in New Tab</span>
              </a>

              <template v-if="lightboxItem.payment_status === 'Pending Verification' || (lightboxItem.payment_screenshot && lightboxItem.payment_status !== 'Paid')">
                <button
                  type="button"
                  @click="approvePayment(lightboxItem); closeLightbox();"
                  class="px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer"
                >
                  <span class="inline-flex items-center gap-1"><SvgIcon name="check" class="w-3.5 h-3.5 text-emerald-600" /><span>Approve Payment</span></span>
                </button>
                <button
                  type="button"
                  @click="rejectPayment(lightboxItem); closeLightbox();"
                  class="px-3.5 py-1.5 bg-[#DE1B54] hover:bg-[#C51345] text-white rounded-xl text-xs font-bold transition shadow-xs cursor-pointer"
                >
                  <span class="inline-flex items-center gap-1"><SvgIcon name="x" class="w-3.5 h-3.5 text-red-600" /><span>Reject Proof</span></span>
                </button>
              </template>
            </div>
          </div>
        </div>
      </div>
    </teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useDialogStore } from '../../stores/dialog';
import { useLocaleStore } from '../../stores/locale';
import api from '../../api';

const router = useRouter();
const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();
const dialog = useDialogStore();
const localeStore = useLocaleStore();

const isAmharic = computed(() => localeStore.isAmharic);
const canRefund = computed(() => authStore.user?.role === 'Main Branch Manager');
const userBranchName = computed(() => authStore.user?.branch?.branch_name || 'My Branch');

// Views: 'verifications' or 'ledger'
const activeView = ref('verifications');

// Verification state
const verifications = ref([]);
const verificationsLoading = ref(false);
const summaryVerif = ref({
  all: 0,
  pending: 0,
  approved: 0,
  rejected: 0,
});
const verifSearch = ref('');
const verifStatusFilter = ref('pending');
const verifMethodFilter = ref('all');

const approvingId = ref(null);
const rejectingId = ref(null);

// Lightbox state
const lightboxItem = ref(null);
const zoomScale = ref(1);

const openLightbox = (v) => {
  lightboxItem.value = v;
  zoomScale.value = 1;
};

const closeLightbox = () => {
  lightboxItem.value = null;
  zoomScale.value = 1;
};

// Ledger state
const loading = ref(false);
const payments = ref([]);
const summary = ref({
  online_revenue_today: 0,
  pay_on_pickup_delivery: 0,
  failed_today: 0,
  refunds_this_week: 0,
});
const searchQuery = ref('');
const statusFilter = ref('all');
const methodFilter = ref('all');

const refundForm = ref({
  order_number: '',
  amount: null,
  reason: '',
});
const refunding = ref(false);

const loadVerifications = async () => {
  verificationsLoading.value = true;
  try {
    const res = await api.get('/admin/payments/verifications');
    verifications.value = res.data.verifications || [];
    summaryVerif.value = res.data.summary || {
      all: verifications.value.length,
      pending: res.data.pending_count || 0,
      approved: 0,
      rejected: 0,
    };
  } catch (err) {
    console.error('Failed to load verifications', err);
    toast.error('Failed to load payment verifications.');
  } finally {
    verificationsLoading.value = false;
  }
};

const loadPayments = async () => {
  loading.value = true;
  try {
    const res = await api.get('/admin/payments');
    payments.value = res.data.payments || [];
    summary.value = res.data.summary || summary.value;
  } catch (err) {
    console.error('Failed to load payments', err);
    toast.error(isAmharic.value ? 'የክፍያ መረጃዎችን መጫን አልተቻለም።' : 'Failed to load payments data.');
  } finally {
    loading.value = false;
  }
};

const refreshData = async () => {
  await Promise.all([loadVerifications(), loadPayments()]);
};

const filteredVerifications = computed(() => {
  let list = verifications.value;

  if (verifSearch.value.trim()) {
    const q = verifSearch.value.toLowerCase().trim();
    list = list.filter((v) =>
      v.order_number?.toLowerCase().includes(q) ||
      v.customer_name?.toLowerCase().includes(q) ||
      v.customer_phone?.toLowerCase().includes(q) ||
      v.branch_name?.toLowerCase().includes(q) ||
      v.items?.some(it => it.product_name?.toLowerCase().includes(q))
    );
  }

  if (verifStatusFilter.value === 'pending') {
    list = list.filter((v) => v.payment_status === 'Pending Verification' || v.payment_status?.toLowerCase().includes('pending'));
  } else if (verifStatusFilter.value === 'paid') {
    list = list.filter((v) => v.payment_status === 'Paid' || v.payment_status?.toLowerCase().includes('paid'));
  } else if (verifStatusFilter.value === 'rejected') {
    list = list.filter((v) => v.payment_status === 'Rejected' || v.payment_status?.toLowerCase().includes('reject'));
  }

  if (verifMethodFilter.value !== 'all') {
    list = list.filter((v) => v.payment_method?.toLowerCase().includes(verifMethodFilter.value.toLowerCase()));
  }

  return list;
});

const {
  paginatedItems: paginatedVerifications,
  currentPage: currentVerifPage,
  perPage: verifPerPage,
  perPageOptions: verifPerPageOptions,
} = usePagination(filteredVerifications, 10, {
  watchFilters: [verifSearch, verifStatusFilter, verifMethodFilter, selectedBranchFilter],
});

const approvePayment = async (v) => {
  const confirmed = await dialog.confirm({
    title: isAmharic.value ? 'ክፍያውን ማጽደቅ ይፈልጋሉ?' : 'Approve Payment?',
    message: isAmharic.value
      ? `ለትዕዛዝ #${v.order_number} የብር ${Number(v.amount).toLocaleString()} ክፍያ በትክክል መድረሱን አረጋግጠው ማጽደቅ ይፈልጋሉ? ትዕዛዙ ወዲያውኑ ወደ 'በዝግጅት ላይ' (PREPARING) ይሸጋገራል።`
      : `Confirm that the payment of ETB ${Number(v.amount).toLocaleString()} for Order #${v.order_number} has been verified and received? The order will immediately move to PREPARING status.`,
    confirmText: isAmharic.value ? 'ክፍያውን አጽድቅ' : 'Approve Payment',
    cancelText: isAmharic.value ? 'ይቅር' : 'Cancel',
    variant: 'success',
  });
  if (!confirmed) return;

  approvingId.value = v.payment_id;
  try {
    const res = await api.post(`/admin/payments/${v.payment_id}/approve`);
    toast.success(res.data.message || `Payment verified for Order #${v.order_number}! Order moved to Preparing.`);
    await refreshData();
  } catch (err) {
    console.error('Failed to approve payment', err);
    toast.error(err.response?.data?.message || 'Failed to approve payment');
  } finally {
    approvingId.value = null;
  }
};

const rejectPayment = async (v) => {
  const reason = await dialog.prompt({
    title: isAmharic.value ? `ክፍያውን ውድቅ ማድረግ (#${v.order_number})` : `Reject Payment for Order #${v.order_number}`,
    message: isAmharic.value
      ? 'እባክዎ ደረሰኙ ውድቅ የተደረገበትን ምክንያት ያስገቡ (ደንበኛው ይህንን መልዕክት በግልጽ ያየዋል):'
      : 'Please specify the exact reason why this payment screenshot is rejected (the customer will see this explanation):',
    placeholder: isAmharic.value
      ? 'ምሳሌ፡ የግብይት ቁጥሩ አይነበብም፣ የገንዘቡ መጠን አይዛመድም...'
      : 'e.g. Transaction reference is unreadable, amount does not match, or incorrect bank account...',
    confirmText: isAmharic.value ? 'ውድቅ አድርግ' : 'Reject Payment',
    cancelText: isAmharic.value ? 'ይቅር' : 'Cancel',
    required: true,
    variant: 'danger',
    multiline: true,
  });

  if (!reason || !reason.trim()) return;

  rejectingId.value = v.payment_id;
  try {
    const res = await api.post(`/admin/payments/${v.payment_id}/reject`, {
      rejection_reason: reason.trim(),
    });
    toast.info(res.data.message || 'Payment marked as rejected. Customer has been notified.');
    await refreshData();
  } catch (err) {
    console.error('Failed to reject payment', err);
    toast.error(err.response?.data?.message || 'Failed to reject payment');
  } finally {
    rejectingId.value = null;
  }
};

const filteredPayments = computed(() => {
  let list = payments.value;

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    list = list.filter((p) => {
      return (
        p.order_number?.toLowerCase().includes(q) ||
        p.customer_name?.toLowerCase().includes(q) ||
        p.transaction_ref?.toLowerCase().includes(q) ||
        p.branch_name?.toLowerCase().includes(q)
      );
    });
  }

  if (statusFilter.value === 'paid') {
    list = list.filter((p) => p.status === 'Paid' || p.status === 'PAID_TEST');
  } else if (statusFilter.value === 'pending') {
    list = list.filter((p) => p.status === 'Pending' || p.status === 'Pending Verification');
  } else if (statusFilter.value === 'failed') {
    list = list.filter((p) => p.status === 'Failed' || p.status === 'Rejected');
  }

  if (methodFilter.value !== 'all') {
    if (methodFilter.value === 'cash') {
      list = list.filter((p) => p.method?.toLowerCase().includes('cash') || p.method?.toLowerCase().includes('pickup') || p.method?.toLowerCase().includes('delivery'));
    } else {
      list = list.filter((p) => p.method?.toLowerCase().includes(methodFilter.value.toLowerCase()));
    }
  }

  return list;
});

const {
  paginatedItems: paginatedPayments,
  currentPage: currentPaymentPage,
  perPage: paymentPerPage,
  perPageOptions: paymentPerPageOptions,
} = usePagination(filteredPayments, 10, {
  watchFilters: [searchQuery, statusFilter, methodFilter],
});

const resetFilters = () => {
  searchQuery.value = '';
  statusFilter.value = 'all';
  methodFilter.value = 'all';
};

const populateRefund = (p) => {
  if (p.order_number && p.order_number !== '—') {
    refundForm.value.order_number = p.order_number;
    refundForm.value.amount = p.amount;
  }
};

const submitRefund = async () => {
  if (!refundForm.value.order_number || !refundForm.value.amount) {
    toast.error(isAmharic.value ? 'እባክዎ የትዕዛዝ ቁጥር እና መጠን ያስገቡ።' : 'Please provide an order number and amount.');
    return;
  }

  const confirmed = await dialog.confirm({
    title: isAmharic.value ? 'ተመላሽ ገንዘብ ማረጋገጫ' : 'Confirm Refund',
    message: isAmharic.value
      ? `ለትዕዛዝ #${refundForm.value.order_number} የብር ${refundForm.value.amount.toLocaleString()} ተመላሽ ማድረግ ይፈልጋሉ? ትዕዛዙ ይሰረዛል።`
      : `Are you sure you want to refund ETB ${refundForm.value.amount.toLocaleString()} for Order #${refundForm.value.order_number}? The order will be cancelled.`,
    confirmText: isAmharic.value ? 'ተመላሽ ፈጽም' : 'Issue Refund',
    cancelText: isAmharic.value ? 'ይቅር' : 'Cancel',
    variant: 'danger',
  });
  if (!confirmed) return;

  refunding.value = true;
  try {
    await api.post('/admin/payments/refund', refundForm.value);
    toast.success(
      isAmharic.value
        ? `ለ${refundForm.value.order_number} ተመላሽ ገንዘብ ETB ${refundForm.value.amount.toLocaleString()} በተሳካ ሁኔታ ተፈጽሟል።`
        : `Refund issued successfully for ${refundForm.value.order_number} (ETB ${refundForm.value.amount.toLocaleString()})`
    );
    refundForm.value.order_number = '';
    refundForm.value.amount = null;
    refundForm.value.reason = '';
    await loadPayments();
  } catch (err) {
    toast.error(err.response?.data?.message || (isAmharic.value ? 'ተመላሽ ማድረግ አልተቻለም።' : 'Failed to issue refund'));
  } finally {
    refunding.value = false;
  }
};

const formatDate = (val) => {
  if (!val) return '—';
  try {
    const d = new Date(val);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  } catch {
    return val;
  }
};

const exportCSV = () => {
  const headers = ['Order', 'Customer', 'Branch', 'Method', 'Amount', 'Transaction Ref', 'Date', 'Status'];
  const rows = filteredPayments.value.map((p) => [
    `"${p.order_number}"`,
    `"${p.customer_name || 'Customer'}"`,
    `"${p.branch_name}"`,
    `"${p.method}"`,
    p.amount,
    `"${p.transaction_ref}"`,
    `"${p.order_date || p.created_at}"`,
    `"${p.status}"`,
  ]);
  const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map((e) => e.join(','))].join('\n');
  const encodedUri = encodeURI(csvContent);
  const link = document.createElement('a');
  link.setAttribute('href', encodedUri);
  link.setAttribute('download', `sweetbakes_payments_${new Date().toISOString().slice(0, 10)}.csv`);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  if (authStore.user?.role === 'Super Admin') {
    toast.error('Payments & sales verification belong to branch sellers and branch management.');
    router.replace('/admin/overview');
    return;
  }
  refreshData();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('payment', () => {
      loadVerifications();
      loadPayments();
    }),
    realtimeStore.on('order', () => {
      loadVerifications();
      loadPayments();
    }),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadVerifications();
      loadPayments();
    }
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
