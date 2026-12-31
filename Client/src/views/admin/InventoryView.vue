<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="dash-title text-xl sm:text-2xl">
          {{ isSuperAdmin ? 'Central Multi-Branch Inventory' : `${userBranchName} Branch Inventory` }}
        </h2>
        <p class="dash-subtitle mt-0.5">
          {{ isSuperAdmin ? 'Real-time physical stock across all branches and live ledger tracking.' : `Strict branch stock ledger for ${userBranchName}. Customers can only order what is available at this branch.` }}
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
        <button
          @click="showReconcileModal = true"
          class="dash-btn-secondary text-xs sm:text-sm"
        >
          <SvgIcon name="scale" class="w-4 h-4" />
          <span>Verify Balance</span>
        </button>

        <button
          @click="activeSubTab = activeSubTab === 'ledger' ? 'stock' : 'ledger'"
          class="dash-btn-secondary text-xs sm:text-sm"
        >
          <SvgIcon name="clipboard-list" class="w-4 h-4" />
          <span>{{ activeSubTab === 'ledger' ? 'Stock Grid' : 'Ledger' }}</span>
        </button>

        <button
          @click="exportCSV"
          class="dash-btn-secondary text-xs sm:text-sm"
        >
          Export CSV
        </button>

        <button
          v-if="showStockReceiveButton"
          @click="openStockReceiveModal"
          class="px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs sm:text-sm font-bold shadow-xs transition flex items-center gap-1.5 cursor-pointer active:scale-95 shrink-0"
          :title="latestReceivedStock ? `Latest: ${latestReceivedStock.product_name} (+${latestReceivedStock.quantity_received}) on ${latestReceivedStock.formatted_date || latestReceivedStock.date_received}` : 'Receive stock at this branch'"
        >
          <SvgIcon name="download" class="w-4 h-4 shrink-0" />
          <span>Receive Stock</span>
        </button>

        <button
          v-if="canAdjustStock"
          @click="openAdjustModal()"
          class="dash-btn-primary text-xs sm:text-sm"
        >
          <span>+ Adjust Stock</span>
        </button>
      </div>
    </div>

    <!-- INCOMING SHIPMENTS FROM MAIN BRANCH -->
    <div
      v-if="showStockReceiveButton && inTransitDispatches && inTransitDispatches.length > 0"
      class="bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#D9C4AF] dark:border-[#4A3124] rounded-3xl p-5 sm:p-6 shadow-xs space-y-4 animate-in fade-in"
    >
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#DFD1C0] dark:border-[#4A3124] pb-4">
        <div class="flex items-start sm:items-center space-x-3.5">
          <div class="w-11 h-11 rounded-2xl bg-[#29231F] dark:bg-[#160E09] text-white flex items-center justify-center shrink-0 shadow-xs"><SvgIcon name="truck" class="w-5 h-5 text-[#DE1B54]" /></div>
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <h3 class="dash-section-title">
                Incoming Stock from Main Branch
              </h3>
              <span class="dash-badge-danger">
                {{ inTransitDispatches.length }} In Transit
              </span>
            </div>
            <p class="dash-subtitle mt-0.5">
              Confirm received deliveries to add items directly to {{ userBranchName }} inventory.
            </p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4">
        <div
          v-for="dsp in inTransitDispatches"
          :key="dsp.dispatch_id"
          class="bg-white dark:bg-[#1C120C] border border-[#E6DED3] dark:border-[#352117] rounded-2xl p-4 sm:p-5 shadow-2xs space-y-3.5"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#F4ECE3] dark:border-[#352117] pb-3">
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono text-xs font-bold px-2.5 py-1 bg-[#FAF0E6] dark:bg-[#2A1B13] text-[#DE1B54] border border-[#F0D5C1] dark:border-[#4A3124] rounded-lg">
                  <span class="inline-flex items-center gap-1"><SvgIcon name="package" class="w-3.5 h-3.5" /><span>Manifest: {{ dsp.reference_number }}</span></span>
                </span>
                <span class="dash-badge-preparing">
                  {{ dsp.status === 'partially_received' ? 'Partially Received' : 'In Transit' }}
                </span>
                <span class="text-xs text-[#8A7B71] flex items-center gap-1">
                  <span class="inline-flex items-center gap-1"><SvgIcon name="clock" class="w-3.5 h-3.5 text-gray-400" /><span>Sent:</span></span>
                  <span>{{ formatDateTime(dsp.sent_at) }}</span>
                </span>
              </div>
              <div class="text-xs text-[#55463C]">
                <strong>Dispatched From:</strong> {{ dsp.from_branch_name || 'Main Production Facility' }}
                <span v-if="dsp.notes" class="text-stone-500 italic ml-2">&bull; "{{ dsp.notes }}"</span>
              </div>
            </div>

            <button
              @click="openConfirmDispatchModal(dsp)"
              class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs sm:text-sm font-bold shadow-xs transition flex items-center justify-center gap-2 cursor-pointer active:scale-95 shrink-0 border border-emerald-600"
            >
              <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
              <span>Confirm Receiving ({{ dsp.items.reduce((sum, it) => sum + (it.remaining_to_receive ?? it.quantity_dispatched), 0) }} pcs)</span>
            </button>
          </div>

          <!-- Line items table -->
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[500px]">
              <thead class="bg-[#FAF7F2] text-[10px] font-bold text-[#827165] uppercase tracking-wider border-b border-[#EFE8DF]">
                <tr>
                  <th class="py-2 px-3">Product Name</th>
                  <th class="py-2 px-3">Category</th>
                  <th class="py-2 px-3 text-center">Dispatched</th>
                  <th class="py-2 px-3 text-center">Already Received</th>
                  <th class="py-2 px-3 text-center">Remaining to Receive</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[#F3EDE4]">
                <tr v-for="it in dsp.items" :key="it.id" class="hover:bg-[#FCFAF7]">
                  <td class="py-2.5 px-3 font-product font-bold text-[#2A1D15]">{{ it.product_name }}</td>
                  <td class="py-2.5 px-3">
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                      <span class="inline-flex items-center gap-1"><SvgIcon name="tag" class="w-3 h-3 text-stone-500" /><span>{{ it.category_name }}</span></span>
                    </span>
                  </td>
                  <td class="py-2.5 px-3 text-center font-bold text-[#2A1D15]">{{ it.quantity_dispatched }} pcs</td>
                  <td class="py-2.5 px-3 text-center font-medium text-stone-500">{{ it.quantity_received }} pcs</td>
                  <td class="py-2.5 px-3 text-center">
                    <span class="font-extrabold text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-full border border-emerald-200">
                      +{{ it.remaining_to_receive ?? it.quantity_dispatched }} pcs
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Received Stock Details Widget / Banner (Requirement 2: Displays Product name, Category, Received quantity, Date received) -->
    <div
      v-if="showStockReceiveButton && latestReceivedStock"
      class="bg-gradient-to-r from-emerald-50 via-[#F2FBF5] to-teal-50 border border-emerald-200/90 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4 animate-in fade-in"
    >
      <div class="flex items-start sm:items-center space-x-3.5">
        <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl shrink-0 shadow-xs border border-emerald-700/20"><SvgIcon name="package" class="w-5 h-5 text-[#DE1B54]" /></div>
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300">
              Latest Stock Received
            </span>
            <span class="text-xs text-stone-500 font-medium flex items-center space-x-1">
              <SvgIcon name="calendar" class="w-4 h-4 text-gray-500" />
              <span>{{ latestReceivedStock.formatted_date || latestReceivedStock.date_received }}</span>
            </span>
            <span v-if="latestReceivedStock.receiver_name" class="text-xs text-stone-400 font-medium hidden sm:inline">
              &middot; Received by {{ latestReceivedStock.receiver_name }}
            </span>
          </div>

          <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
            <h4 class="text-sm sm:text-base font-bold text-[#2A1D15]">
              {{ latestReceivedStock.product_name }}
            </h4>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-md bg-white border border-stone-200 text-[#7D6E64] shadow-2xs">
              <span class="inline-flex items-center gap-1"><SvgIcon name="tag" class="w-3.5 h-3.5 text-stone-500" /><span>{{ latestReceivedStock.category_name }}</span></span>
            </span>
            <span class="text-xs sm:text-sm font-black text-emerald-800 bg-emerald-100/80 px-2.5 py-0.5 rounded-md border border-emerald-200 shadow-2xs">
              +{{ latestReceivedStock.quantity_received }} units received
            </span>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-2.5 self-start md:self-auto shrink-0">
        <button
          @click="openStockReceiveHistory"
          class="px-3.5 py-2 text-xs font-bold text-emerald-900 bg-white hover:bg-emerald-50 border border-emerald-300 rounded-xl transition cursor-pointer shadow-2xs flex items-center space-x-1.5"
        >
          <SvgIcon name="clipboard-list" class="w-4 h-4" />
          <span>View All History ({{ receivedStocksList.length }})</span>
        </button>
        <button
          @click="openStockReceiveModal"
          class="px-3.5 py-2 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition cursor-pointer shadow-xs flex items-center space-x-1"
        >
          <span>+</span>
          <span>Receive More</span>
        </button>
      </div>
    </div>

    <!-- Confirmation Toast / Message after Stock Adjustment -->
    <div
      v-if="adjustmentSuccessToast"
      class="p-4 bg-[#EDF7ED] border border-[#C8E6C9] rounded-2xl text-xs text-[#2E7D32] flex items-start justify-between shadow-xs animate-in fade-in"
    >
      <div class="flex items-start space-x-3">
        <SvgIcon name="check-circle" class="w-6 h-6 text-emerald-600" />
        <div>
          <div class="font-bold text-sm">Stock Adjustment Recorded Successfully</div>
          <div class="text-[#2E7D32] mt-0.5">{{ adjustmentSuccessToast }}</div>
          <div v-if="lastAdjustmentDetails" class="text-[11px] text-[#2E7D32]/80 mt-1 space-x-2">
            <span><strong>Branch:</strong> {{ lastAdjustmentDetails.branch }}</span>
            <span>&middot;</span>
            <span><strong>Product:</strong> {{ lastAdjustmentDetails.product }}</span>
            <span>&middot;</span>
            <span><strong>Previous:</strong> {{ lastAdjustmentDetails.previous_quantity }}</span>
            &rarr;
            <span><strong>New:</strong> {{ lastAdjustmentDetails.new_quantity }}</span>
            <span>&middot;</span>
            <span><strong>Reason:</strong> "{{ lastAdjustmentDetails.reason }}"</span>
          </div>
        </div>
      </div>
      <button @click="adjustmentSuccessToast = ''" class="text-[#2E7D32] font-bold text-base hover:text-black cursor-pointer ml-3">&times;</button>
    </div>

    <!-- Branch Filter: Super Admin can switch branches; Branch staff/managers strictly see assigned branch -->
    <div v-if="isSuperAdmin" class="flex items-center space-x-2 overflow-x-auto pb-1">
      <button
        @click="selectBranch('all')"
        class="transition cursor-pointer"
        :class="selectedBranch === 'all' ? 'dash-pill-active' : 'dash-pill-inactive'"
      >
        All branches
      </button>
      <button
        v-for="branch in branches"
        :key="branch.branch_id"
        @click="selectBranch(branch.branch_id)"
        class="transition cursor-pointer"
        :class="selectedBranch === branch.branch_id ? 'dash-pill-active' : 'dash-pill-inactive'"
      >
        {{ branch.branch_name }}
        <span v-if="branch.branch_type === 'Main'" class="ml-1 text-[10px] px-1.5 py-0.2 bg-red-100 text-red-700 rounded-full font-bold">Main</span>
      </button>
    </div>

    <!-- Strict Branch Scoped Badge for Branch Managers & Staff -->
    <div v-else class="flex items-center space-x-2 pb-1">
      <span class="dash-badge-pending text-xs py-1.5 px-3.5">
        <SvgIcon name="lock" class="w-4 h-4 text-gray-500" />
        <span>Strict Branch Privacy: Showing {{ userBranchName }} Branch Inventory Only</span>
      </span>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Units on hand</div>
        <div class="dash-metric text-3xl">{{ summary.units_on_hand.toLocaleString() }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Physical units at {{ isSuperAdmin ? `${summary.branches_count} branches` : userBranchName }}</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Reserved</div>
        <div class="dash-metric text-3xl text-slate-700 dark:text-slate-300">{{ summary.reserved }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Allocated to open orders (15m hold)</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Low-stock items</div>
        <div class="dash-metric text-3xl text-[#DE1B54]">{{ summary.low_stock_items }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">At or below reorder level (alerts sent)</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Sold out</div>
        <div class="dash-metric text-3xl text-[#DE1B54]">{{ summary.sold_out }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Shown as sold out, not hidden</div>
      </div>
    </div>

    <!-- VIEW 1: Full-Width Stock Grid (Centered Modal for Adjustments - Requirement 6) -->
    <div v-if="activeSubTab === 'stock'" class="w-full">
      <!-- Stock Table (Full Width) -->
      <div class="bg-white border border-[#E9E0D4] rounded-2xl shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-[#EFE8DF] flex items-center justify-between">
          <h3 class="font-serif font-bold text-base text-[#2A1D15]">
            {{ isSuperAdmin ? 'Stock by Branch & Product' : `${userBranchName} Stock List` }}
          </h3>
          <span class="text-xs text-[#7A6B60]">
            {{ canAdjustStock ? 'Click Adjust or any product row to open centered stock adjustment' : 'Real-time inventory levels' }}
          </span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[580px] text-left text-xs">
            <thead class="bg-[#FAF6F0] text-[11px] font-bold text-[#827165] tracking-wider uppercase border-b border-[#EFE8DF]">
              <tr>
                <th v-if="isSuperAdmin" class="py-3 px-5">Branch</th>
                <th class="py-3 px-4">Product</th>
                <th class="py-3 px-4 text-center">On hand</th>
                <th class="py-3 px-4 text-center">Reserved</th>
                <th class="py-3 px-4 text-center">Available</th>
                <th class="py-3 px-4 text-center">Reorder at</th>
                <th class="py-3 px-5 text-center">Status</th>
                <th v-if="canAdjustStock" class="py-3 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4]">
              <tr v-if="!items || items.length === 0">
                <td :colspan="isSuperAdmin ? 8 : 7" class="py-12 text-center text-sm text-[#7A6B60]">
                  No inventory records yet. Once branches and products are created, adjust or assign stock here.
                </td>
              </tr>
              <tr
                v-for="item in paginatedInventory"
                :key="item.inventory_id"
                class="hover:bg-[#FCFAF7] transition cursor-pointer"
                @click="populateAdjust(item)"
              >
                <td v-if="isSuperAdmin" class="py-3.5 px-5 font-semibold text-[#382C24]">
                  {{ item.branch_name }}
                </td>
                <td class="py-3.5 px-4 text-[#4A3B32] font-product font-bold">{{ item.product_name }}</td>
                <td class="py-3.5 px-4 text-center font-bold text-[#2A1D15]">{{ item.on_hand }}</td>
                <td class="py-3.5 px-4 text-center text-[#D97706] font-semibold">{{ item.reserved }}</td>
                <td class="py-3.5 px-4 text-center font-black text-[#241710]">{{ item.available }}</td>
                <td class="py-3.5 px-4 text-center text-[#75665C]">{{ item.reorder_at }}</td>
                <td class="py-3.5 px-5 text-center">
                  <span
                    class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-full"
                    :class="{
                      'bg-[#EBF7EB] text-[#227226] border border-[#C5E9C6]': item.status === 'Healthy',
                      'bg-[#FFF8E6] text-[#A67503] border border-[#FEE39E]': item.status === 'Low',
                      'bg-[#FEECEC] text-[#B91C1C] border border-[#FECACA]': item.status === 'Sold out'
                    }"
                  >
                    {{ item.status }}
                  </span>
                </td>
                <td v-if="canAdjustStock" class="py-3.5 px-4 text-right" @click.stop>
                  <button
                    @click="openAdjustForItem(item)"
                    class="px-2.5 py-1 text-[11px] font-bold bg-[#FAF0E6] text-[#DE1B54] border border-[#F0D5C1] hover:bg-[#DE1B54] hover:text-white rounded-lg transition cursor-pointer"
                  >
                    Adjust
                  </button>
                </td>
              </tr>
              <tr v-if="items.length === 0">
                <td :colspan="isSuperAdmin ? 8 : 7" class="py-12 text-center text-xs text-[#7A6B60]">
                  No inventory records found for this branch selection.
                </td>
              </tr>
            </tbody>
          </table>
          <PaginationBar
            v-if="items.length > 0"
            v-model:currentPage="currentInventoryPage"
            v-model:perPage="inventoryPerPage"
            :totalItems="items.length"
            :perPageOptions="inventoryPerPageOptions"
            itemName="inventory items"
            itemNameAm="የእቃ መዝገቦች"
            class="mt-3"
          />
        </div>

        <div class="p-4 bg-[#FCFAF7] border-t border-[#EFE8DF] text-xs text-[#8A7B71] flex items-center justify-between">
          <span>Formula: <strong>Available = On hand − Reserved</strong>.</span>
          <span class="text-[11px] font-bold text-[#DE1B54]">Total products: {{ items.length }}</span>
        </div>
      </div>
    </div>

    <!-- VIEW 2: Complete Transaction Ledger -->
    <div v-else class="bg-white border border-[#E9E0D4] rounded-2xl shadow-2xs overflow-hidden space-y-4 p-5">
      <div class="flex items-center justify-between border-b border-[#F2EAE0] pb-4">
        <div>
          <h3 class="font-serif font-bold text-base text-[#2A1D15]">
            {{ isSuperAdmin ? 'Business-Wide Inventory Transaction Ledger' : `${userBranchName} Stock Transaction Ledger` }}
          </h3>
          <p class="text-xs text-[#7A6B60] mt-0.5">Immutable audit record of all stock adjustments, reserves, sales, and write-offs.</p>
        </div>
        <button
          @click="loadTransactions"
          class="px-3.5 py-1.5 bg-[#FAF7F5] border border-[#D8CDC0] hover:bg-[#F4ECE3] text-xs font-semibold rounded-xl cursor-pointer"
        >
          ↻ Refresh Ledger
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-xs">
          <thead class="bg-[#FAF6F0] text-[11px] font-bold text-[#827165] tracking-wider uppercase border-b border-[#EFE8DF]">
            <tr>
              <th class="py-3 px-4">Date &amp; Time</th>
              <th v-if="isSuperAdmin" class="py-3 px-4">Branch</th>
              <th class="py-3 px-4">Product</th>
              <th class="py-3 px-4 text-center">Operation</th>
              <th class="py-3 px-4 text-center">Signed Quantity</th>
              <th class="py-3 px-4">Reason / Reference</th>
              <th class="py-3 px-4">Recorded By</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#F3EDE4]">
            <tr v-for="tx in paginatedTransactions" :key="tx.transaction_id" class="hover:bg-[#FCFAF7]">
              <td class="py-3 px-4 text-[#7A6B60] font-mono text-[11px]">{{ formatDateTime(tx.created_at) }}</td>
              <td v-if="isSuperAdmin" class="py-3 px-4 font-bold text-[#382C24]">{{ tx.branch?.branch_name }}</td>
              <td class="py-3 px-4 font-product font-bold text-[#2A1D15]">{{ tx.product?.product_name }}</td>
              <td class="py-3 px-4 text-center">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold" :class="txBadgeClass(tx.transaction_type)">
                  {{ tx.transaction_type }}
                </span>
              </td>
              <td class="py-3 px-4 text-center font-black" :class="tx.quantity >= 0 ? 'text-[#059669]' : 'text-[#DC2626]'">
                {{ tx.quantity > 0 ? `+${tx.quantity}` : tx.quantity }}
              </td>
              <td class="py-3 px-4 text-[#4A3B32]">
                <div class="font-medium">{{ tx.reason }}</div>
                <div class="text-[10px] text-[#8A7B71]" v-if="tx.reference_type">{{ tx.reference_type }} #{{ tx.reference_id || '' }}</div>
              </td>
              <td class="py-3 px-4 text-[#5A4B41] font-semibold">{{ tx.creator?.full_name || 'System' }}</td>
            </tr>
            <tr v-if="transactionsList.length === 0">
              <td :colspan="isSuperAdmin ? 7 : 6" class="py-10 text-center text-xs text-[#7A6B60]">
                No transaction logs recorded yet for this branch.
              </td>
            </tr>
          </tbody>
        </table>
        <PaginationBar
          v-if="transactionsList.length > 0"
          v-model:currentPage="currentTxPage"
          v-model:perPage="txPerPage"
          :totalItems="transactionsList.length"
          :perPageOptions="txPerPageOptions"
          itemName="transactions"
          itemNameAm="የእንቅስቃሴ መዝገቦች"
          class="mt-3"
        />
      </div>
    </div>

    <!-- Interactive Adjust Stock Modal -->
    <div
      v-if="showAdjustModal"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
    >
      <div class="bg-white rounded-3xl border border-[#D8CDC0] max-w-lg w-full p-5 sm:p-6 space-y-4 shadow-2xl animate-in zoom-in-95 max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-[#F2EAE0] pb-3">
          <div>
            <span class="text-[11px] font-bold text-[#DE1B54] uppercase tracking-wider">Inventory Management</span>
            <h3 class="font-serif font-black text-xl text-[#2A1D15]">+ Adjust Branch Stock</h3>
          </div>
          <button @click="showAdjustModal = false" class="text-gray-400 hover:text-gray-600 text-lg cursor-pointer"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <form @submit.prevent="submitAdjustment" class="space-y-4">
          <!-- Branch Selector (Super Admin) or Locked Display (Branch Manager) -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">Branch</label>
            <div v-if="!isSuperAdmin" class="p-2.5 bg-[#FAF7F5] border border-[#DDD2C5] rounded-xl text-xs font-bold text-[#2A1D15] flex items-center space-x-1.5">
              <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ userBranchName }} Branch (Assigned)</span>
            </div>
            <select
              v-else
              v-model="adjustForm.branch_id"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-[#DE1B54]"
              required
            >
              <option v-for="b in branches" :key="b.branch_id" :value="b.branch_id">
                {{ b.branch_name }} {{ b.branch_type === 'Main' ? '(Main)' : '' }}
              </option>
            </select>
          </div>

          <!-- Product Picker -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">Product</label>
            <select
              v-model="adjustForm.product_id"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-[#DE1B54]"
              required
            >
              <option v-for="p in distinctProducts" :key="p.product_id" :value="p.product_id">
                {{ p.product_name }}
              </option>
            </select>
          </div>

          <!-- Direction: Add or Remove -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">Adjustment Action</label>
            <div class="grid grid-cols-2 gap-2">
              <button
                type="button"
                @click="setAdjustMode('add')"
                class="py-2 px-3 text-xs font-bold rounded-xl border transition text-center cursor-pointer"
                :class="adjustMode === 'add' ? 'bg-[#EBF7EB] border-[#A7F3D0] text-[#059669]' : 'bg-[#FAF7F5] border-[#D8CDC0] text-[#7A6B60]'"
              >
                + Increase Stock
              </button>
              <button
                type="button"
                @click="setAdjustMode('remove')"
                class="py-2 px-3 text-xs font-bold rounded-xl border transition text-center cursor-pointer"
                :class="adjustMode === 'remove' ? 'bg-[#FEECEC] border-[#FECACA] text-[#DC2626]' : 'bg-[#FAF7F5] border-[#D8CDC0] text-[#7A6B60]'"
              >
                − Decrease Stock
              </button>
            </div>
          </div>

          <!-- Specific Classification -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">Classification</label>
            <select
              v-model="adjustForm.type"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-[#DE1B54]"
              required
            >
              <template v-if="adjustMode === 'add'">
                <option value="production">In-House Production (Freshly baked at branch)</option>
                <option value="restock">Direct Restock / Inflow</option>
                <option value="manual_adjustment">Manual Adjustment (Count Addition)</option>
                <option value="correction">Inventory Reconciliation Addition</option>
              </template>
              <template v-else>
                <option value="damaged">Damaged Stock (Dropped / Packaging Defect)</option>
                <option value="expired">Expired Perishable (Shelf-Life Exceeded)</option>
                <option value="manual_adjustment">Manual Adjustment (Count Reduction)</option>
              </template>
            </select>
            <p v-if="adjustMode === 'add' && adjustForm.type === 'production'" class="text-[11px] text-emerald-800 bg-emerald-50/90 p-2 rounded-xl border border-emerald-200 mt-1.5 leading-snug">
              <span class="inline-flex items-center gap-1"><SvgIcon name="bread" class="w-4 h-4 text-amber-600" /><strong>In-House Branch Production:</strong></span> Directly adds to your branch's product stock for batches produced or baked in-house.
            </p>
          </div>

          <!-- Quantity Input -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Quantity to {{ adjustMode === 'add' ? 'Add' : 'Remove' }}
            </label>
            <input
              v-model.number="adjustQuantityInput"
              type="number"
              min="1"
              placeholder="e.g. 5"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-[#DE1B54]"
              required
            />
          </div>

          <!-- Real-Time Calculation Preview -->
          <div class="p-3.5 bg-[#FAF7F5] rounded-xl border border-[#E9E0D4] text-xs space-y-1.5">
            <div class="flex justify-between">
              <span class="text-[#7A6B60]">Current On Hand:</span>
              <span class="font-bold text-[#2A1D15]">{{ selectedItemOnHand }} units</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#7A6B60]">Adjustment Delta:</span>
              <span class="font-black" :class="effectiveQtyDelta >= 0 ? 'text-[#059669]' : 'text-[#DC2626]'">
                {{ effectiveQtyDelta >= 0 ? `+${effectiveQtyDelta}` : effectiveQtyDelta }} units
              </span>
            </div>
            <div class="flex justify-between border-t border-[#E9E0D4] pt-1.5">
              <span class="font-bold text-[#2A1D15]">New Projected Quantity:</span>
              <span class="font-black text-sm" :class="projectedOnHand < selectedItemReserved ? 'text-red-600' : 'text-[#059669]'">
                {{ projectedOnHand }} units
              </span>
            </div>
            <div v-if="selectedItemReserved > 0" class="text-[11px] text-[#D97706]">
              Reserved for active orders: {{ selectedItemReserved }} units
            </div>
          </div>

          <!-- Mandatory Reason -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Reason for Adjustment (Mandatory)
            </label>
            <textarea
              v-model="adjustForm.reason"
              rows="2"
              placeholder="e.g. Daily morning fresh batch, Damaged in packaging, Physical shelf reconciliation"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-[#DE1B54]"
              required
            ></textarea>
            <!-- Quick Reason Presets -->
            <div class="flex flex-wrap gap-1 mt-1.5">
              <button
                type="button"
                v-for="preset in reasonPresets"
                :key="preset"
                @click="adjustForm.reason = preset"
                class="text-[10px] bg-[#FAF0E6] hover:bg-[#F0DFD0] text-[#DE1B54] px-2 py-0.5 rounded-full border border-[#F0D5C1] cursor-pointer"
              >
                + {{ preset }}
              </button>
            </div>
          </div>

          <div v-if="projectedOnHand < selectedItemReserved" class="p-3 bg-[#FEECEC] border border-[#FECACA] rounded-xl text-xs text-[#B91C1C]">
            Rule Violation: Stock on hand ({{ projectedOnHand }}) cannot be reduced below reserved quantity ({{ selectedItemReserved }}).
          </div>

          <div v-if="errorMessage" class="p-3 bg-[#FEECEC] border border-[#F5C2C2] rounded-xl text-xs text-[#B91C1C]">
            {{ errorMessage }}
          </div>

          <div class="flex items-center justify-end space-x-2.5 pt-2">
            <button
              type="button"
              @click="showAdjustModal = false"
              class="px-4 py-2 border border-[#D8CDC0] text-[#5A4B41] text-xs font-semibold rounded-xl hover:bg-[#FAF7F5] cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="submitting || (projectedOnHand < selectedItemReserved) || !adjustForm.reason || projectedOnHand < 0 || !adjustQuantityInput"
              class="px-5 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
            >
              {{ submitting ? 'Updating Stock & Logging...' : 'Save & Record Adjustment' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Reconcile Verification Modal -->
    <div
      v-if="showReconcileModal"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
    >
      <div class="bg-white rounded-3xl border border-[#D8CDC0] max-w-2xl w-full p-4 sm:p-6 space-y-4 shadow-2xl animate-in zoom-in-95 max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-[#F2EAE0] pb-3">
          <div>
            <span class="text-[11px] font-bold text-[#DE1B54] uppercase tracking-wider">Rule 1 &middot; Stock Reconciliation</span>
            <h3 class="font-serif font-black text-xl text-[#2A1D15]">Transaction History Ledger Audit</h3>
          </div>
          <button @click="showReconcileModal = false" class="text-gray-400 hover:text-gray-600 text-lg cursor-pointer"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <p class="text-xs text-[#5A4B41] leading-relaxed">
          The system verifies that on-hand stock figures for each product and branch can always be rebuilt from the signed history of inventory transactions.
        </p>

        <div v-if="loadingReconcile" class="py-6 text-center text-xs text-[#8A7B71]">
          Auditing transaction ledger...
        </div>

        <div v-else class="space-y-2 max-h-72 overflow-y-auto">
          <div
            v-for="rec in reconcileItems"
            :key="`${rec.branch_id}-${rec.product_id}`"
            class="p-3 bg-[#FAF7F5] rounded-xl border border-[#E9E0D4] flex items-center justify-between text-xs"
          >
            <div>
              <div class="font-product font-bold text-[#2A1D15]">{{ rec.branch_name }} &middot; {{ rec.product_name }}</div>
              <div class="text-[11px] text-[#7A6B60] mt-0.5">
                On Hand: <strong>{{ rec.current_on_hand }}</strong> &middot; Reserved: <strong>{{ rec.reserved_quantity }}</strong> &middot; Available: <strong>{{ rec.available_quantity }}</strong>
              </div>
            </div>
            <div class="text-right">
              <span class="px-2.5 py-1 bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0] rounded-full font-bold text-[10px]">
                <span class="inline-flex items-center gap-1"><SvgIcon name="check" class="w-3.5 h-3.5 text-emerald-600" /><span>Reconciled Consistent</span></span>
              </span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex justify-end">
          <button
            @click="showReconcileModal = false"
            class="px-5 py-2 bg-[#2A1D15] text-white text-xs font-semibold rounded-xl cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>

    <!-- Stock Receive Modal (Requirement 1, 2, 4, 5) -->
    <div
      v-if="showStockReceiveModal"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
      @click.self="showStockReceiveModal = false"
    >
      <div class="bg-white rounded-3xl border border-[#D8CDC0] max-w-xl w-full p-6 space-y-5 shadow-2xl animate-in zoom-in-95 max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-[#F2EAE0] pb-3.5">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl shrink-0">
              <SvgIcon name="download" class="w-5 h-5 text-emerald-800" />
            </div>
            <div>
              <h3 class="font-serif font-black text-lg text-[#2A1D15]">
                {{ stockReceiveActiveTab === 'receive' ? 'Receive Stock at Branch' : 'Received Stock History' }}
              </h3>
              <p class="text-xs text-[#7A6B60]">
                {{ activeReceivingBranchName }} Branch &middot; Location Stock Inflow
              </p>
            </div>
          </div>
          <button
            @click="showStockReceiveModal = false"
            class="text-[#7A6B60] hover:text-black font-bold text-xl cursor-pointer p-1"
          ><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <!-- Modal Tabs -->
        <div class="flex items-center space-x-2 border-b border-[#F2EAE0] pb-2 text-xs font-bold">
          <button
            type="button"
            @click="stockReceiveActiveTab = 'receive'"
            class="px-3.5 py-1.5 rounded-lg transition cursor-pointer"
            :class="stockReceiveActiveTab === 'receive' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-stone-600 hover:bg-stone-100'"
          >
            + Receive Stock
          </button>
          <button
            type="button"
            @click="stockReceiveActiveTab = 'history'"
            class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center space-x-1"
            :class="stockReceiveActiveTab === 'history' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-stone-600 hover:bg-stone-100'"
          >
            <span>Received Stock History</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="stockReceiveActiveTab === 'history' ? 'bg-emerald-800 text-white' : 'bg-stone-200 text-stone-700'">
              {{ receivedStocksList.length }}
            </span>
          </button>
        </div>

        <!-- TAB 1: Receive Form -->
        <form v-if="stockReceiveActiveTab === 'receive'" @submit.prevent="submitStockReceive" class="space-y-4 text-xs">
          <!-- Dispatch Manifest Selector (v4.1 Section 3 & 5) -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Incoming Shipment Manifest *
            </label>
            <div v-if="inTransitDispatches.length > 0">
              <select
                v-model="stockReceiveForm.dispatch_id"
                class="w-full border border-emerald-400 bg-emerald-50/60 rounded-xl px-3 py-2.5 text-xs font-bold text-emerald-900 focus:ring-1 focus:ring-emerald-600 focus:outline-none cursor-pointer"
                required
              >
                <option :value="null" disabled>Choose incoming dispatch manifest...</option>
                <option v-for="d in inTransitDispatches" :key="d.dispatch_id" :value="d.dispatch_id">
                  <span class="inline-flex items-center gap-1"><SvgIcon name="package" class="w-3.5 h-3.5" /><span>Manifest {{ d.reference_number }}</span></span> (From: {{ d.from_branch_name }} &middot; {{ d.items.length }} items)
                </option>
              </select>
            </div>
            <div v-else class="p-3 bg-[#F3E9DC] border border-[#D9C4AF] dark:bg-[#2A1B13] dark:border-[#4A3124] rounded-xl text-sm text-[#553B2D] dark:text-[#E8D8C4] space-y-1">
              <div class="font-bold flex items-center gap-1.5"><SvgIcon name="info" class="w-4 h-4 text-[#DE1B54]" /><span>No shipments currently in transit</span></div>
              <p class="text-sm text-[#6E5D52] dark:text-[#D7C6B8]">Stock shipments must first be dispatched by the Main Branch Manager before they can be received at this branch.</p>
            </div>
          </div>

          <!-- Product Selector -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Product *
            </label>
            <select
              v-model="stockReceiveForm.product_id"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2.5 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-emerald-600 focus:outline-none cursor-pointer"
              required
            >
              <option :value="null" disabled>Choose product to receive...</option>
              <option v-for="p in distinctProducts" :key="p.product_id" :value="p.product_id">
                {{ p.product_name }} ({{ p.category_name || 'Bakery' }})
              </option>
            </select>
          </div>

          <!-- Product Category & On Hand Preview (Requirement 2) -->
          <div v-if="selectedReceiveProduct" class="p-3 bg-[#FAF7F5] border border-[#E8DFD5] rounded-xl flex items-center justify-between shadow-2xs">
            <div>
              <span class="text-[11px] text-[#7D6E64] font-medium block">Product Category:</span>
              <span class="text-xs font-bold text-[#2A1D15]"><span class="inline-flex items-center gap-1"><SvgIcon name="tag" class="w-3.5 h-3.5" /><span>{{ selectedReceiveProduct.category_name || "Bakery & Pastries" }}</span></span></span>
            </div>
            <div class="text-right">
              <span class="text-[11px] text-[#7D6E64] font-medium block">Current Stock at Branch:</span>
              <span class="text-xs font-bold text-emerald-700">{{ selectedReceiveProductOnHand }} units on hand</span>
            </div>
          </div>

          <!-- Received Quantity Input (Requirement 2) -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Received Quantity (Units) *
            </label>
            <input
              v-model.number="stockReceiveForm.quantity_received"
              type="number"
              min="1"
              max="100000"
              placeholder="e.g. 25"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2.5 text-xs font-bold text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-emerald-600 focus:outline-none"
              required
            />
          </div>

          <!-- Date Received Input (Requirement 2) -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Date Received *
            </label>
            <input
              v-model="stockReceiveForm.date_received"
              type="date"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2.5 text-xs font-semibold text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-emerald-600 focus:outline-none cursor-pointer"
              required
            />
          </div>

          <!-- Reference or Delivery Notes -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
              Reference / Delivery Notes (Optional)
            </label>
            <input
              v-model="stockReceiveForm.notes"
              type="text"
              placeholder="e.g. Supplier delivery batch #401 or internal restock transfer"
              class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-emerald-600 focus:outline-none"
            />
          </div>

          <!-- Submit & Cancel -->
          <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-[#F2EAE0]">
            <button
              type="button"
              @click="showStockReceiveModal = false"
              class="px-4 py-2 border border-[#D8CDC0] text-[#5A4B41] text-xs font-semibold rounded-xl hover:bg-[#FAF7F5] cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="isSubmittingReceive || !stockReceiveForm.product_id || !stockReceiveForm.quantity_received"
              class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer flex items-center space-x-1.5"
            >
              <SvgIcon name="download" class="w-4 h-4" />
              <span>{{ isSubmittingReceive ? 'Receiving Stock...' : 'Confirm & Receive Stock' }}</span>
            </button>
          </div>
        </form>

        <!-- TAB 2: Received Stock History Table (Requirement 2 & 5) -->
        <div v-else class="space-y-3">
          <div class="overflow-x-auto max-h-[55vh] overflow-y-auto">
            <table class="w-full text-left text-xs border-collapse">
              <thead class="bg-[#FAF7F2] text-[10px] font-bold text-[#827165] uppercase tracking-wider border-b border-[#EFE8DF] sticky top-0">
                <tr>
                  <th class="py-2.5 px-3">Date Received</th>
                  <th class="py-2.5 px-3">Product Name</th>
                  <th class="py-2.5 px-3">Product Category</th>
                  <th class="py-2.5 px-3 text-center">Received Qty</th>
                  <th class="py-2.5 px-3">Receiver</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[#F3EDE4]">
                <tr v-if="receivedStocksList.length === 0">
                  <td colspan="5" class="py-8 text-center text-xs text-[#7A6B60]">
                    No stock receive records yet for this branch.
                  </td>
                </tr>
                <tr v-for="rcv in receivedStocksList" :key="rcv.received_stock_id" class="hover:bg-[#FCFAF7]">
                  <td class="py-2.5 px-3 text-stone-600 font-medium whitespace-nowrap">{{ rcv.formatted_date || rcv.date_received }}</td>
                  <td class="py-2.5 px-3 font-bold text-[#2A1D15]">{{ rcv.product_name }}</td>
                  <td class="py-2.5 px-3">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-stone-100 text-stone-700 border border-stone-200">
                      <span class="inline-flex items-center gap-1"><SvgIcon name="tag" class="w-3.5 h-3.5" /><span>{{ rcv.category_name }}</span></span>
                    </span>
                  </td>
                  <td class="py-2.5 px-3 text-center font-black text-emerald-700">+{{ rcv.quantity_received }}</td>
                  <td class="py-2.5 px-3 text-stone-500 text-[11px] truncate max-w-[120px]">{{ rcv.receiver_name }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between pt-2 border-t border-[#F2EAE0] text-xs">
            <span class="text-stone-500 font-medium">Total Received Records: {{ receivedStocksList.length }}</span>
            <button
              type="button"
              @click="stockReceiveActiveTab = 'receive'"
              class="px-3.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition cursor-pointer"
            >
              + Receive New Stock
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Dedicated Confirm Receiving Modal (Requirement 1: Review incoming items & 1-click confirmation) -->
    <div
      v-if="activeConfirmDispatch"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
      @click.self="activeConfirmDispatch = null"
    >
      <div class="bg-white rounded-3xl border border-[#D8CDC0] max-w-xl w-full p-6 space-y-4 shadow-2xl animate-in zoom-in-95 max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-[#F2EAE0] pb-3">
          <div class="flex items-center space-x-3">
            <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl shrink-0 font-bold">
              <SvgIcon name="download" class="w-6 h-6 text-emerald-800" />
            </div>
            <div>
              <span class="text-[10px] font-extrabold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded uppercase tracking-wider">
                Receive Stock Manifest
              </span>
              <h3 class="font-serif font-black text-xl text-[#2A1D15] mt-0.5">
                Confirm Receiving: {{ activeConfirmDispatch.reference_number }}
              </h3>
              <p class="text-xs text-[#7A6B60]">
                Dispatched from {{ activeConfirmDispatch.from_branch_name || 'Main Production Facility' }} &rarr; {{ userBranchName }} Branch
              </p>
            </div>
          </div>
          <button @click="activeConfirmDispatch = null" class="text-stone-400 hover:text-stone-700 font-bold text-xl cursor-pointer p-1"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <p class="text-xs text-[#55463C] leading-relaxed">
          Verify product quantities received. Once confirmed, these items will automatically be added to {{ userBranchName }} product stock and immediately become available for sale.
        </p>

        <!-- Items verification table with pre-filled quantities -->
        <div class="overflow-x-auto border border-[#E8DFD5] rounded-xl">
          <table class="w-full text-left text-xs">
            <thead class="bg-[#FAF7F2] text-[10px] font-bold text-[#827165] uppercase tracking-wider border-b border-[#EFE8DF]">
              <tr>
                <th class="py-2.5 px-3">Product</th>
                <th class="py-2.5 px-2 text-center">Dispatched</th>
                <th class="py-2.5 px-3 text-center w-28">Quantity Received</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4]">
              <tr v-for="it in confirmDispatchLines" :key="it.product_id" class="hover:bg-[#FCFAF7]">
                <td class="py-2.5 px-3 font-product font-bold text-[#2A1D15]">
                  <div>{{ it.product_name }}</div>
                  <div class="text-[10px] text-stone-500 font-normal"><span class="inline-flex items-center gap-1"><SvgIcon name="tag" class="w-3 h-3 text-stone-500" /><span>{{ it.category_name }}</span></span></div>
                </td>
                <td class="py-2.5 px-2 text-center font-bold text-stone-700">
                  {{ it.quantity_dispatched }} pcs
                </td>
                <td class="py-2.5 px-3 text-center">
                  <input
                    type="number"
                    min="1"
                    :max="it.remaining_to_receive"
                    v-model.number="it.quantity_received"
                    class="w-20 border border-emerald-400 bg-emerald-50/60 rounded-lg px-2 py-1 text-center font-extrabold text-emerald-900 focus:ring-1 focus:ring-emerald-600 focus:outline-none"
                    required
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Notes field -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-[#65554B] mb-1">
            Delivery / Inspection Notes (Optional)
          </label>
          <input
            v-model="confirmDispatchNotes"
            type="text"
            placeholder="e.g. Received intact, delivery crate inspected"
            class="w-full border border-[#D8CDC0] rounded-xl px-3 py-2 text-xs text-[#2D231D] bg-[#FDFBF7] focus:ring-1 focus:ring-emerald-600 focus:outline-none"
          />
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-[#F2EAE0]">
          <button
            type="button"
            @click="activeConfirmDispatch = null"
            class="px-4 py-2 border border-[#D8CDC0] text-[#5A4B41] text-xs font-semibold rounded-xl hover:bg-[#FAF7F5] cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            @click="submitConfirmDispatch"
            :disabled="isSubmittingConfirmDispatch"
            class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer flex items-center space-x-2"
          >
            <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
            <span>{{ isSubmittingConfirmDispatch ? 'Adding to Stock...' : 'Confirm & Add to Stock' }}</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import api from '../../api';

const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();

const branches = ref([]);
const selectedBranch = ref('all');
const items = ref([]);
const distinctProducts = ref([]);
const activeSubTab = ref('stock'); // 'stock' or 'ledger'
const transactionsList = ref([]);

const {
  currentPage: currentInventoryPage,
  perPage: inventoryPerPage,
  perPageOptions: inventoryPerPageOptions,
  paginatedItems: paginatedInventory,
} = usePagination(items, 10, {
  watchFilters: [selectedBranch, activeSubTab],
});

const {
  currentPage: currentTxPage,
  perPage: txPerPage,
  perPageOptions: txPerPageOptions,
  paginatedItems: paginatedTransactions,
} = usePagination(transactionsList, 10, {
  watchFilters: [selectedBranch, activeSubTab],
});

const showReconcileModal = ref(false);
const showAdjustModal = ref(false);
const loadingReconcile = ref(false);
const reconcileItems = ref([]);

// Role Scoping
const isSuperAdmin = computed(() => authStore.user?.role === 'Super Admin');
const isManager = computed(() => ['Branch Manager', 'Branch Admin', 'Main Branch Manager'].includes(authStore.user?.role) || (authStore.user?.role && authStore.user.role.includes('Manager')));
const canAdjustStock = computed(() => isSuperAdmin.value || isManager.value);
const userBranchId = computed(() => authStore.user?.branch_id || (branches.value[0]?.branch_id ?? 1));
const userBranchName = computed(() => authStore.user?.branch?.branch_name || (branches.value[0]?.branch_name) || 'My Branch');

// Stock Receive Feature State (v4.1 Section 3 & 5)
const receivedStocksList = ref([]);
const latestReceivedStock = ref(null);
const inTransitDispatches = ref([]);
const showStockReceiveModal = ref(false);
const stockReceiveActiveTab = ref('receive'); // 'receive' or 'history'
const isSubmittingReceive = ref(false);
const stockReceiveForm = ref({
  dispatch_id: null,
  branch_id: null,
  product_id: null,
  quantity_received: 10,
  date_received: new Date().toISOString().split('T')[0],
  notes: '',
  reference_number: '',
});

// Non-Main Branches filter (v4.1 Section 5)
const nonMainBranches = computed(() => {
  return branches.value.filter(b => b.branch_type !== 'Main');
});

const currentBranchInfo = computed(() => {
  if (isSuperAdmin.value) {
    if (selectedBranch.value === 'all') return null;
    return branches.value.find(b => b.branch_id === selectedBranch.value) || null;
  }
  return authStore.user?.branch || branches.value.find(b => b.branch_id === userBranchId.value) || null;
});

const isMainBranchSelected = computed(() => {
  if (isSuperAdmin.value) {
    if (selectedBranch.value === 'all') return false;
    const b = currentBranchInfo.value;
    return b ? b.branch_type === 'Main' : false;
  }
  const b = authStore.user?.branch;
  if (b && b.branch_type === 'Main') return true;
  if (authStore.user?.role === 'Main Branch Manager') return true;
  return false;
});

// Stock Receive button displayed for Branch Manager and Branch Staff in regular branches only (v4.1 Section 3 & 5)
const showStockReceiveButton = computed(() => {
  if (isSuperAdmin.value) return false; // Super Admin views only (v4.1 Section 3)
  if (isMainBranchSelected.value) return false; // Main Branch never receives (v4.1 Section 5)
  return true;
});

const activeReceivingBranchName = computed(() => {
  if (isSuperAdmin.value) {
    if (stockReceiveForm.value.branch_id) {
      const b = branches.value.find(x => x.branch_id === stockReceiveForm.value.branch_id);
      if (b) return b.branch_name;
    }
    return currentBranchInfo.value?.branch_name || 'Selected Branch';
  }
  return userBranchName.value;
});

const selectedReceiveProduct = computed(() => {
  if (!stockReceiveForm.value.product_id) return null;
  return distinctProducts.value.find(p => p.product_id === stockReceiveForm.value.product_id) || null;
});

const selectedReceiveProductOnHand = computed(() => {
  if (!stockReceiveForm.value.product_id) return 0;
  const targetBranchId = isSuperAdmin.value ? stockReceiveForm.value.branch_id : userBranchId.value;
  const match = items.value.find(
    i => i.product_id === stockReceiveForm.value.product_id && (targetBranchId ? i.branch_id === targetBranchId : true)
  );
  return match ? match.on_hand : 0;
});

const summary = ref({
  units_on_hand: 0,
  reserved: 0,
  low_stock_items: 0,
  sold_out: 0,
  branches_count: 1,
});

const adjustMode = ref('remove'); // 'add' or 'remove'
const adjustQuantityInput = ref(2);

const adjustForm = ref({
  branch_id: 1,
  product_id: 1,
  type: 'damaged',
  reason: 'Shelf life inspection write-off',
});

const reasonPresets = [
  'In-house branch production / fresh daily bake',
  'Daily morning fresh baking batch',
  'Branch kitchen batch produced',
  'Direct supplier restock',
  'Physical shelf count correction',
  'Shelf life inspection write-off',
  'Damaged box during store handling',
];

const submitting = ref(false);
const errorMessage = ref('');
const adjustmentSuccessToast = ref('');
const lastAdjustmentDetails = ref(null);

// State for Dedicated Confirm Receiving Modal (Requirement 1)
const activeConfirmDispatch = ref(null);
const confirmDispatchLines = ref([]);
const confirmDispatchNotes = ref('');
const isSubmittingConfirmDispatch = ref(false);

const openConfirmDispatchModal = (dsp) => {
  activeConfirmDispatch.value = dsp;
  confirmDispatchNotes.value = '';
  confirmDispatchLines.value = (dsp.items || []).map(it => ({
    product_id: it.product_id,
    product_name: it.product_name,
    category_name: it.category_name,
    quantity_dispatched: it.quantity_dispatched,
    quantity_received: it.remaining_to_receive ?? (it.quantity_dispatched - (it.quantity_received || 0)),
    remaining_to_receive: it.remaining_to_receive ?? (it.quantity_dispatched - (it.quantity_received || 0)),
  }));
};

const submitConfirmDispatch = async () => {
  if (!activeConfirmDispatch.value) return;
  isSubmittingConfirmDispatch.value = true;
  try {
    const payload = {
      items: confirmDispatchLines.value.map(l => ({
        product_id: l.product_id,
        quantity_received: parseInt(l.quantity_received, 10),
      })),
      notes: confirmDispatchNotes.value || null,
    };
    const res = await api.post(`/admin/dispatches/${activeConfirmDispatch.value.dispatch_id}/receive`, payload);
    const successMessage = res.data.message || `Shipment ${activeConfirmDispatch.value.reference_number} received successfully!`;
    adjustmentSuccessToast.value = successMessage;
    toast.success(successMessage);
    activeConfirmDispatch.value = null;
    showStockReceiveModal.value = false;

    await loadInventory();
    await fetchReceivedStocks();
    if (activeSubTab.value === 'ledger') {
      await loadTransactions();
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to confirm stock receipt.');
  } finally {
    isSubmittingConfirmDispatch.value = false;
  }
};

const setAdjustMode = (mode) => {
  adjustMode.value = mode;
  if (mode === 'add') {
    adjustForm.value.type = 'production';
  } else {
    adjustForm.value.type = 'damaged';
  }
};

const effectiveQtyDelta = computed(() => {
  const qty = Math.abs(adjustQuantityInput.value || 0);
  if (adjustMode.value === 'remove' || adjustForm.value.type === 'damaged' || adjustForm.value.type === 'expired') {
    return -qty;
  }
  return qty;
});

const selectedItemOnHand = computed(() => {
  const match = items.value.find(
    (i) => i.branch_id === adjustForm.value.branch_id && i.product_id === adjustForm.value.product_id
  );
  return match ? match.on_hand : 0;
});

const selectedItemReserved = computed(() => {
  const match = items.value.find(
    (i) => i.branch_id === adjustForm.value.branch_id && i.product_id === adjustForm.value.product_id
  );
  return match ? match.reserved : 0;
});

const projectedOnHand = computed(() => {
  return selectedItemOnHand.value + effectiveQtyDelta.value;
});

const loadInventory = async () => {
  try {
    const branchParam = isSuperAdmin.value ? selectedBranch.value : userBranchId.value;
    const res = await api.get('/admin/inventory', {
      params: { branch_id: branchParam }
    });
    branches.value = res.data.branches || [];
    items.value = res.data.items || [];
    summary.value = res.data.summary || summary.value;

    // Load full catalog products so branch managers can produce/adjust ANY product
    try {
      const prodRes = await api.get('/products');
      const prods = Array.isArray(prodRes.data) ? prodRes.data : (prodRes.data.data || []);
      const seen = new Set();
      distinctProducts.value = [];
      prods.forEach(p => {
        if (!seen.has(p.product_id)) {
          seen.add(p.product_id);
          distinctProducts.value.push({
            product_id: p.product_id,
            product_name: p.product_name,
            category_name: p.category?.category_name || p.category_name || 'Bakery & Pastries',
          });
        }
      });
    } catch (e) {
      console.error('Failed to load catalog products', e);
      // Fallback: build from existing items
      const seen = new Set();
      distinctProducts.value = [];
      (res.data.items || []).forEach((item) => {
        if (!seen.has(item.product_id)) {
          seen.add(item.product_id);
          distinctProducts.value.push({
            product_id: item.product_id,
            product_name: item.product_name,
            category_name: item.category_name || 'Bakery & Pastries',
          });
        }
      });
    }

    if (items.value.length > 0 && !distinctProducts.value.find(p => p.product_id === adjustForm.value.product_id)) {
      adjustForm.value.product_id = items.value[0].product_id;
    } else if (distinctProducts.value.length > 0 && !adjustForm.value.product_id) {
      adjustForm.value.product_id = distinctProducts.value[0].product_id;
    }
  } catch (err) {
    console.error('Failed to load inventory', err);
  }
};

const loadTransactions = async () => {
  try {
    const branchParam = isSuperAdmin.value
      ? (selectedBranch.value !== 'all' ? selectedBranch.value : null)
      : userBranchId.value;
    const res = await api.get('/admin/inventory/transactions', {
      params: { branch_id: branchParam }
    });
    transactionsList.value = res.data.data || [];
  } catch (err) {
    console.error('Failed to load transactions', err);
  }
};

const loadReconcile = async () => {
  loadingReconcile.value = true;
  try {
    const branchParam = isSuperAdmin.value
      ? (selectedBranch.value !== 'all' ? selectedBranch.value : null)
      : userBranchId.value;
    const res = await api.get('/admin/inventory/reconcile', {
      params: { branch_id: branchParam }
    });
    reconcileItems.value = res.data.items || [];
  } catch (err) {
    console.error('Failed to load reconcile data', err);
  } finally {
    loadingReconcile.value = false;
  }
};

const selectBranch = (branchId) => {
  selectedBranch.value = branchId;
  loadInventory();
  fetchReceivedStocks();
  if (activeSubTab.value === 'ledger') {
    loadTransactions();
  }
};

// Stock Receive Modal & Actions (Requirement 1, 2, 4, 5)
const openStockReceiveModal = () => {
  stockReceiveActiveTab.value = 'receive';
  if (isSuperAdmin.value) {
    if (selectedBranch.value !== 'all' && !isMainBranchSelected.value) {
      stockReceiveForm.value.branch_id = selectedBranch.value;
    } else if (nonMainBranches.value.length > 0) {
      stockReceiveForm.value.branch_id = nonMainBranches.value[0].branch_id;
    }
  } else {
    stockReceiveForm.value.branch_id = userBranchId.value;
  }

  if (!stockReceiveForm.value.product_id && distinctProducts.value.length > 0) {
    stockReceiveForm.value.product_id = distinctProducts.value[0].product_id;
  }
  if (!stockReceiveForm.value.date_received) {
    stockReceiveForm.value.date_received = new Date().toISOString().split('T')[0];
  }
  showStockReceiveModal.value = true;
};

const openStockReceiveHistory = () => {
  stockReceiveActiveTab.value = 'history';
  showStockReceiveModal.value = true;
};

const fetchReceivedStocks = async () => {
  try {
    const branchParam = isSuperAdmin.value
      ? (selectedBranch.value !== 'all' ? selectedBranch.value : null)
      : userBranchId.value;

    if (isMainBranchSelected.value) {
      receivedStocksList.value = [];
      latestReceivedStock.value = null;
      return;
    }

    const res = await api.get('/admin/received-stocks', {
      params: { branch_id: branchParam }
    });
    receivedStocksList.value = res.data.received_stocks || [];
    latestReceivedStock.value = res.data.latest_received || null;
    inTransitDispatches.value = res.data.in_transit_dispatches || [];
    if (inTransitDispatches.value.length > 0 && !stockReceiveForm.value.dispatch_id) {
      stockReceiveForm.value.dispatch_id = inTransitDispatches.value[0].dispatch_id;
    }
  } catch (err) {
    console.error('Failed to load received stocks', err);
    receivedStocksList.value = [];
    latestReceivedStock.value = null;
    inTransitDispatches.value = [];
  }
};

const submitStockReceive = async () => {
  if (!stockReceiveForm.value.dispatch_id) {
    toast.warning('Please select an incoming dispatch manifest to receive against.');
    return;
  }
  if (!stockReceiveForm.value.product_id || !stockReceiveForm.value.quantity_received) return;
  isSubmittingReceive.value = true;
  try {
    const payload = {
      dispatch_id: stockReceiveForm.value.dispatch_id,
      product_id: stockReceiveForm.value.product_id,
      quantity_received: parseInt(stockReceiveForm.value.quantity_received, 10),
      date_received: stockReceiveForm.value.date_received,
      notes: stockReceiveForm.value.notes,
      reference_number: stockReceiveForm.value.reference_number,
    };

    const res = await api.post('/admin/received-stocks', payload);
    const newRecord = res.data.received_stock;
    if (newRecord) {
      latestReceivedStock.value = newRecord;
      receivedStocksList.value.unshift(newRecord);
    }

    const successMessage = res.data.message || 'Stock successfully received!';
    adjustmentSuccessToast.value = successMessage;
    toast.success(successMessage);
    showStockReceiveModal.value = false;

    // Reset form fields
    stockReceiveForm.value.quantity_received = 10;
    stockReceiveForm.value.notes = '';

    // Reload inventory, transactions, and dispatches
    await loadInventory();
    await fetchReceivedStocks();
    if (activeSubTab.value === 'ledger') {
      await loadTransactions();
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to record received stock.');
  } finally {
    isSubmittingReceive.value = false;
  }
};

const openAdjustModal = () => {
  if (!isSuperAdmin.value) {
    adjustForm.value.branch_id = userBranchId.value;
  } else if (selectedBranch.value !== 'all') {
    adjustForm.value.branch_id = selectedBranch.value;
  } else if (branches.value.length > 0) {
    adjustForm.value.branch_id = branches.value[0].branch_id;
  }
  showAdjustModal.value = true;
};

const openAdjustForItem = (item) => {
  adjustForm.value.branch_id = item.branch_id;
  adjustForm.value.product_id = item.product_id;
  adjustMode.value = 'remove';
  adjustForm.value.type = 'damaged';
  adjustQuantityInput.value = 2;
  adjustForm.value.reason = 'Shelf life inspection write-off';
  showAdjustModal.value = true;
};

const populateAdjust = (item) => {
  if (canAdjustStock.value) {
    openAdjustForItem(item);
  }
};

const submitAdjustment = async () => {
  submitting.value = true;
  errorMessage.value = '';

  const payload = {
    branch_id: isSuperAdmin.value ? adjustForm.value.branch_id : userBranchId.value,
    product_id: adjustForm.value.product_id,
    type: adjustForm.value.type,
    quantity: effectiveQtyDelta.value,
    reason: adjustForm.value.reason,
  };

  try {
    const res = await api.post('/admin/inventory/adjust', payload);
    const details = res.data.details || {};
    lastAdjustmentDetails.value = details;

    const deltaSign = details.delta > 0 ? `+${details.delta}` : `${details.delta}`;
    adjustmentSuccessToast.value = `${details.product || 'Product'} at ${details.branch || 'Branch'}: ${details.previous_quantity} -> ${details.new_quantity} units (${deltaSign}). Reason: "${details.reason}".`;

    showAdjustModal.value = false;
    await loadInventory();
    if (activeSubTab.value === 'ledger') {
      await loadTransactions();
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Failed to adjust stock.';
  } finally {
    submitting.value = false;
  }
};

const focusAdjustPanel = () => {
  const el = document.getElementById('adjust-panel');
  if (el) el.scrollIntoView({ behavior: 'smooth' });
};

const exportCSV = () => {
  const headers = ['Branch', 'Product', 'On Hand', 'Reserved', 'Available', 'Reorder At', 'Status'];
  const rows = items.value.map(i => [
    `"${i.branch_name}"`,
    `"${i.product_name}"`,
    i.on_hand,
    i.reserved,
    i.available,
    i.reorder_at,
    `"${i.status}"`
  ]);
  const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(e => e.join(','))].join('\n');
  const encodedUri = encodeURI(csvContent);
  const link = document.createElement('a');
  link.setAttribute('href', encodedUri);
  link.setAttribute('download', `inventory_${selectedBranch.value}.csv`);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

function formatDateTime(dt) {
  if (!dt) return '—';
  return new Date(dt).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function txBadgeClass(type) {
  switch (type) {
    case 'production':
    case 'transfer_dispatch':
      return 'dash-badge-preparing';
    case 'transfer_receive':
    case 'order_completed':
      return 'dash-badge-delivered';
    case 'order_placed':
      return 'dash-badge-pending';
    case 'order_cancelled':
    case 'damaged':
    case 'expired':
      return 'bg-rose-50 text-rose-700 border border-rose-200';
    default:
      return 'bg-slate-100 text-slate-700 border border-slate-200';
  }
}

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(async () => {
  if (!isSuperAdmin.value && userBranchId.value) {
    selectedBranch.value = userBranchId.value;
    adjustForm.value.branch_id = userBranchId.value;
  }
  await loadInventory();
  await fetchReceivedStocks();
  await loadTransactions();
  await loadReconcile();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('inventory', () => loadInventory()),
    realtimeStore.on('transfer', () => {
      loadInventory();
      fetchReceivedStocks();
    }),
    realtimeStore.on('order', () => loadInventory()),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadInventory();
    }
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
