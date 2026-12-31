<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="dash-title text-xl sm:text-2xl">Branch Distribution &amp; Stock Transfer</h2>
        <p class="dash-subtitle mt-0.5">Manage inter-branch dispatch, transit tracking, and branch receiving</p>
      </div>
      <div class="flex flex-wrap items-center gap-2 sm:gap-3">
        <button
          @click="scrollToRequests"
          class="dash-btn-secondary text-xs sm:text-sm"
        >
          Stock requests ({{ data.stock_requests ? data.stock_requests.length : 0 }})
        </button>
        <router-link
          v-if="canCreateDispatch"
          to="/admin/transfers/new"
          class="dash-btn-primary text-xs sm:text-sm"
        >
          + New Transfer
        </router-link>
      </div>
    </div>

    <!-- Alert Banner -->
    <div v-if="successMsg" class="p-3 bg-[#EBF7EB] border border-[#C5E9C6] rounded-lg text-xs text-[#1E7422] flex items-center justify-between">
      <span>{{ successMsg }}</span>
      <button @click="successMsg = ''" class="text-[#1E7422] font-bold ml-2">&times;</button>
    </div>
    <div v-if="errorMsg" class="p-3 bg-[#FEECEC] border border-[#F5C2C2] rounded-lg text-xs text-[#B91C1C] flex items-center justify-between">
      <span>{{ errorMsg }}</span>
      <button @click="errorMsg = ''" class="text-[#B91C1C] font-bold ml-2">&times;</button>
    </div>

    <!-- Summary Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white border border-[#E9E0D4] rounded-xl p-5 shadow-sm">
        <div class="text-xs font-medium text-[#7D6E64] mb-1">Main branch stock</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#241710]">{{ Number(data.main_branch_stock ?? 0).toLocaleString() }}</div>
        <div class="text-xs text-[#8A7B71] mt-1">units on hand · {{ data.sent_today_units ?? 0 }} sent today</div>
      </div>

      <div class="bg-white border border-[#E9E0D4] rounded-xl p-5 shadow-sm">
        <div class="text-xs font-medium text-[#7D6E64] mb-1">Awaiting dispatch</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#241710]">{{ data.awaiting_dispatch ?? 0 }}</div>
        <div class="text-xs text-[#8A7B71] mt-1">Draft or approved</div>
      </div>

      <div class="bg-white border border-[#E9E0D4] rounded-xl p-5 shadow-sm">
        <div class="text-xs font-medium text-[#7D6E64] mb-1">In transit</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#241710]">{{ data.in_transit_units ?? 0 }}</div>
        <div class="text-xs text-[#8A7B71] mt-1 truncate">{{ data.in_transit_note || 'None' }}</div>
      </div>

      <div class="bg-white border border-[#E9E0D4] rounded-xl p-5 shadow-sm">
        <div class="text-xs font-medium text-[#7D6E64] mb-1">Received / issues</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#241710]">{{ Number(data.received_units ?? 0).toLocaleString() }}</div>
        <div class="text-xs text-[#8A7B71] mt-1 truncate">
          {{ (data.missing_units || data.damaged_units) ? `${data.missing_units ?? 0} missing / ${data.damaged_units ?? 0} damaged` : 'All confirmed intact' }}
        </div>
      </div>
    </div>

    <!-- Incoming Shipments from Main Branch (Dispatches) -->
    <div
      v-if="incomingDispatches.length > 0"
      class="bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#D9C4AF] dark:border-[#4A3124] rounded-2xl p-5 shadow-xs space-y-4 animate-in fade-in"
    >
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#DFD1C0] dark:border-[#4A3124] pb-3">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-xl bg-[#29231F] dark:bg-[#160E09] text-white flex items-center justify-center shrink-0 shadow-xs"><SvgIcon name="truck" class="w-4 h-4 text-[#DE1B54]" /></div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="dash-section-title">
                Incoming Stock Dispatches from Main Branch
              </h3>
              <span class="dash-badge-danger">
                {{ incomingDispatches.length }} Awaiting Receipt
              </span>
            </div>
            <p class="dash-subtitle">
              Shipments sent by the Main Branch. Click <strong>Confirm Receiving</strong> to verify and immediately add items to your branch inventory.
            </p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-3.5">
        <div
          v-for="dsp in incomingDispatches"
          :key="dsp.dispatch_id"
          class="bg-white dark:bg-[#1C120C] border border-[#E6DED3] dark:border-[#352117] rounded-xl p-4 shadow-2xs space-y-3"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#F4ECE3] pb-3">
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono text-xs font-bold px-2.5 py-0.5 bg-[#FAF0E6] text-[#DE1B54] border border-[#F0D5C1] rounded-lg">
                  <span class="inline-flex items-center gap-1"><SvgIcon name="package" class="w-3.5 h-3.5" /><span>Manifest: {{ dsp.reference_number }}</span></span>
                </span>
                <span class="dash-badge-preparing">
                  {{ dsp.status === 'partially_received' ? 'Partially Received' : 'In Transit' }}
                </span>
                <span class="text-xs text-[#8A7B71]">
                  Sent: {{ dsp.sent_at ? new Date(dsp.sent_at).toLocaleString() : 'Recent' }}
                </span>
              </div>
              <div class="text-xs text-[#55463C]">
                <strong>Dispatched From:</strong> {{ dsp.from_branch_name || 'Main Production Facility' }}
                <span v-if="dsp.notes" class="text-stone-500 italic ml-2">&bull; "{{ dsp.notes }}"</span>
              </div>
            </div>

            <button
              @click="openConfirmDispatchModal(dsp)"
              class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-xs transition flex items-center justify-center gap-2 cursor-pointer active:scale-95 shrink-0 border border-emerald-600"
            >
              <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
              <span>Confirm Receiving ({{ dsp.items.reduce((s, it) => s + (it.remaining_to_receive ?? it.quantity_dispatched), 0) }} pcs)</span>
            </button>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs min-w-[480px]">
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
                  <td class="py-2.5 px-3 text-[#7A6B60]">{{ it.category_name }}</td>
                  <td class="py-2.5 px-3 text-center font-bold text-[#2A1D15]">{{ it.quantity_dispatched }} pcs</td>
                  <td class="py-2.5 px-3 text-center text-stone-500">{{ it.quantity_received }} pcs</td>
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

    <!-- Table 1: Latest transfer per branch -->
    <div class="bg-white border border-[#E9E0D4] rounded-xl shadow-sm overflow-hidden">
      <div class="p-5 border-b border-[#EFE8DF] flex items-center justify-between">
        <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15]">Latest transfer per branch</h3>
        <button
          @click="loadDashboard"
          class="text-xs font-semibold text-[#DE1B54] hover:text-[#C51345] font-poppins cursor-pointer"
        >
          Refresh
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <thead class="bg-[#FAF6F0] text-[11px] font-bold text-[#827165] tracking-wider uppercase border-b border-[#EFE8DF]">
            <tr>
              <th class="py-3 px-5">Branch</th>
              <th class="py-3 px-4">Transfer</th>
              <th class="py-3 px-4 text-center">Sent</th>
              <th class="py-3 px-4 text-center">Received</th>
              <th class="py-3 px-4 text-center">Missing</th>
              <th class="py-3 px-4 text-center">Damaged</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-5 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#F3EDE4]">
            <tr v-for="t in paginatedTransfers" :key="t.transfer" class="hover:bg-[#FCFAF7] transition">
              <td class="py-3.5 px-5 font-medium text-[#382C24]">{{ t.branch }}</td>
              <td class="py-3.5 px-4 font-mono text-xs text-[#55463D]">{{ t.transfer }}</td>
              <td class="py-3.5 px-4 text-center text-[#2A1D15]">{{ t.sent }}</td>
              <td class="py-3.5 px-4 text-center text-[#2A1D15]">{{ t.received }}</td>
              <td class="py-3.5 px-4 text-center text-[#2A1D15]">{{ t.missing }}</td>
              <td class="py-3.5 px-4 text-center text-[#2A1D15]">{{ t.damaged }}</td>
              <td class="py-3.5 px-4 text-center">
                <span
                  class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded-full"
                  :class="{
                    'dash-badge-danger': t.status === 'Disputed',
                    'dash-badge-preparing': t.status === 'In transit' || t.status === 'Dispatched' || t.status === 'Partially received' || t.status === 'Approved',
                    'dash-badge-delivered': t.status === 'Received',
                    'dash-badge-pending': t.status === 'Draft' || t.status === 'Cancelled'
                  }"
                >
                  {{ t.status }}
                </span>
              </td>
              <td class="py-3.5 px-5 text-right relative">
                <!-- 3-Dot Action Menu for Stock Transfers (Requirement 13) -->
                <div class="inline-block text-left relative">
                  <button
                    @click.stop="toggleTransferMenu(t.transfer)"
                    class="p-1.5 text-stone-500 hover:text-stone-800 rounded-lg hover:bg-stone-100 transition cursor-pointer border border-stone-200"
                    title="Actions"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <circle cx="12" cy="5" r="1.5" fill="currentColor"/>
                      <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                      <circle cx="12" cy="19" r="1.5" fill="currentColor"/>
                    </svg>
                  </button>

                  <div
                    v-if="activeTransferMenu === t.transfer"
                    class="absolute right-0 mt-1 w-44 bg-white rounded-xl shadow-xl border border-stone-200 py-1 z-40 text-left text-xs divide-y divide-stone-100"
                    @click.stop
                  >
                    <div class="py-1">
                      <button
                        @click="openViewModal(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-[#382C24] hover:bg-[#FAF7F5] flex items-center space-x-2 font-medium cursor-pointer"
                      >
                        <SvgIcon name="eye" class="w-4 h-4" />
                        <span>Check Details</span>
                      </button>
                    </div>

                    <div class="py-1" v-if="t.status === 'Draft' && canCreateDispatch">
                      <button
                        @click="approveTransfer(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-emerald-700 hover:bg-emerald-50 flex items-center space-x-2 font-semibold cursor-pointer"
                      >
                        <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
                        <span>Approve Transfer</span>
                      </button>
                      <button
                        @click="cancelTransfer(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-red-600 hover:bg-red-50 flex items-center space-x-2 font-medium cursor-pointer"
                      >
                        <SvgIcon name="x" class="w-4 h-4" />
                        <span>Reject / Cancel</span>
                      </button>
                    </div>

                    <div class="py-1" v-else-if="t.status === 'Approved' && canCreateDispatch">
                      <button
                        @click="dispatchTransfer(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-[#DE1B54] hover:bg-rose-50 flex items-center space-x-2 font-semibold cursor-pointer"
                      >
                        <SvgIcon name="truck" class="w-4 h-4" />
                        <span>Dispatch Stock</span>
                      </button>
                      <button
                        @click="cancelTransfer(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-red-600 hover:bg-red-50 flex items-center space-x-2 font-medium cursor-pointer"
                      >
                        <SvgIcon name="x" class="w-4 h-4" />
                        <span>Cancel Transfer</span>
                      </button>
                    </div>

                    <div class="py-1" v-else-if="t.status === 'In transit' || t.status === 'Dispatched'">
                      <button
                        @click="openReceiveModal(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-emerald-700 hover:bg-emerald-50 flex items-center space-x-2 font-semibold cursor-pointer"
                      >
                        <SvgIcon name="package" class="w-4 h-4" />
                        <span>Receive Stock</span>
                      </button>
                      <button
                        @click="sendReminder(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-[#553B2D] dark:text-[#E8D8C4] hover:bg-[#F8F3EA] dark:hover:bg-[#2A1B13] flex items-center space-x-2 font-medium cursor-pointer"
                      >
                        <SvgIcon name="bell" class="w-4 h-4 text-[#DE1B54]" />
                        <span>Send Reminder</span>
                      </button>
                    </div>

                    <div class="py-1" v-else-if="t.status === 'Partially received'">
                      <button
                        @click="openReceiveModal(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-emerald-700 hover:bg-emerald-50 flex items-center space-x-2 font-semibold cursor-pointer"
                      >
                        <SvgIcon name="package" class="w-4 h-4" />
                        <span>Receive Remaining</span>
                      </button>
                    </div>

                    <div class="py-1" v-else-if="t.status === 'Disputed'">
                      <button
                        @click="openResolveModal(t); activeTransferMenu = null"
                        class="w-full text-left px-3.5 py-1.5 text-[#DE1B54] hover:bg-rose-50 flex items-center space-x-2 font-semibold cursor-pointer"
                      >
                        <SvgIcon name="scale" class="w-4 h-4" />
                        <span>Resolve Dispute</span>
                      </button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Standard Pagination Bar -->
      <PaginationBar
        v-if="transfersList.length > 0"
        v-model:currentPage="currentPage"
        v-model:perPage="perPage"
        :totalItems="transfersList.length"
        :perPageOptions="perPageOptions"
        itemName="transfers"
        itemNameAm="የዝውውር መዝገቦች"
        class="p-4 border-t border-[#EFE8DF]"
      />
    </div>

    <!-- Bottom Two Columns: Stock Requests + Rules -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      <!-- Stock Requests from Branches (Col span 2) -->
      <div id="stock-requests" class="lg:col-span-2 bg-white border border-[#E9E0D4] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#EFE8DF]">
          <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15]">Stock requests from branches</h3>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[560px] text-left text-sm">
            <thead class="bg-[#FAF6F0] text-[11px] font-bold text-[#827165] tracking-wider uppercase border-b border-[#EFE8DF]">
              <tr>
                <th class="py-3 px-5">Branch</th>
                <th class="py-3 px-4">Product</th>
                <th class="py-3 px-4 text-center">Qty</th>
                <th class="py-3 px-4">Requested</th>
                <th class="py-3 px-5 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4]">
              <tr v-if="!data.stock_requests || data.stock_requests.length === 0">
                <td colspan="5" class="py-6 text-center text-xs text-[#8A7B71]">No pending stock requests.</td>
              </tr>
              <tr v-for="req in data.stock_requests" :key="req.request_id" class="hover:bg-[#FCFAF7] transition">
                <td class="py-3.5 px-5 font-medium text-[#382C24]">{{ req.branch }}</td>
                <td class="py-3.5 px-4 text-[#4A3B32]">{{ req.product }}</td>
                <td class="py-3.5 px-4 text-center font-semibold text-[#241710]">{{ req.qty }}</td>
                <td class="py-3.5 px-4 text-[#7A6B60] text-xs">{{ req.requested }}</td>
                <td class="py-3.5 px-5 text-right">
                  <button
                    @click="convertRequest(req)"
                    class="px-3 py-1.5 text-xs font-medium bg-white border border-[#D8CDC0] hover:bg-[#F4ECE3] text-[#4A3B32] rounded-md shadow-sm transition"
                  >
                    Convert to transfer
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Rules Box -->
      <div class="bg-white border border-[#E9E0D4] rounded-xl shadow-sm p-6 space-y-3">
        <h3 class="font-serif font-bold text-base sm:text-lg text-[#2A1D15]">Rules</h3>
        <p class="text-xs leading-relaxed text-[#78695E]">
          Unreceived after 24 hours: reminder to the branch and alert to Main Branch. Dispatched transfers cannot be cancelled; they are received or written off through dispute resolution.
        </p>
        <div class="pt-2 text-[11px] text-[#8F7F74] space-y-1">
          <div>• <strong>Approval:</strong> Super Admin approves if transfer exceeds 200 units.</div>
          <div>• <strong>Dispatch:</strong> Drops Main Branch on-hand; units become in transit.</div>
          <div>• <strong>Receive:</strong> Received + damaged + missing must strictly equal sent.</div>
          <div>• <strong>Destination:</strong> Only confirmed received units increase on-hand stock.</div>
        </div>
      </div>
    </div>

    <!-- Receive Modal -->
    <div v-if="activeReceiveTransfer" class="fixed inset-0 bg-black/50 flex items-center justify-center p-3 sm:p-4 z-50 overflow-y-auto">
      <div class="bg-white border border-[#E7DFD5] rounded-xl max-w-2xl w-full p-4 sm:p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#EFE8DF] pb-3">
          <div>
            <h3 class="text-lg font-serif font-bold text-[#2A1D15]">
              Confirm Receipt: {{ activeReceiveTransfer.transfer }}
            </h3>
            <p class="text-xs text-[#7A6B60]">
              Destination: {{ activeReceiveTransfer.branch }} | Source: Main Branch
            </p>
          </div>
          <button @click="activeReceiveTransfer = null" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="text-[#88786B] uppercase border-b border-[#EFE8DF] font-semibold bg-[#FAF6F0]">
              <tr>
                <th class="py-2 px-3">Product</th>
                <th class="py-2 px-2 text-center">Sent</th>
                <th class="py-2 px-2 text-center w-20">Received</th>
                <th class="py-2 px-2 text-center w-20">Damaged</th>
                <th class="py-2 px-2 text-center w-20">Missing</th>
                <th class="py-2 px-3 text-center">Check (R + D + M = Sent)</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4]">
              <tr v-for="item in receiveLines" :key="item.transfer_item_id">
                <td class="py-2.5 px-3 font-product font-bold text-[#382C24]">{{ item.product_name }}</td>
                <td class="py-2.5 px-2 text-center font-bold text-[#2A1D15]">{{ item.quantity_sent }}</td>
                <td class="py-2.5 px-2 text-center">
                  <input
                    type="number"
                    min="0"
                    :max="item.quantity_sent"
                    v-model.number="item.quantity_received"
                    class="w-16 border border-[#D8CDC0] rounded px-2 py-1 text-center font-bold text-[#2A1D15] bg-[#FDFBF7]"
                  />
                </td>
                <td class="py-2.5 px-2 text-center">
                  <input
                    type="number"
                    min="0"
                    :max="item.quantity_sent"
                    v-model.number="item.damaged_quantity"
                    class="w-16 border border-[#D8CDC0] rounded px-2 py-1 text-center font-bold text-[#2A1D15] bg-[#FDFBF7]"
                  />
                </td>
                <td class="py-2.5 px-2 text-center">
                  <input
                    type="number"
                    min="0"
                    :max="item.quantity_sent"
                    v-model.number="item.missing_quantity"
                    class="w-16 border border-[#D8CDC0] rounded px-2 py-1 text-center font-bold text-[#2A1D15] bg-[#FDFBF7]"
                  />
                </td>
                <td class="py-2.5 px-3 text-center">
                  <span
                    class="px-2 py-0.5 rounded text-[11px] font-mono font-medium"
                    :class="(item.quantity_received + item.damaged_quantity + item.missing_quantity) === item.quantity_sent ? 'bg-[#EAF5EA] text-[#2E7D32]' : 'bg-[#FDEAEA] text-[#C62828]'"
                  >
                    {{ item.quantity_received + item.damaged_quantity + item.missing_quantity }} / {{ item.quantity_sent }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="hasDiscrepancyInReceive">
          <label class="block text-xs font-semibold text-[#C62828] mb-1">
            Discrepancy Reason (Mandatory when damaged or missing > 0)
          </label>
          <input
            v-model="receiveDiscrepancyReason"
            type="text"
            placeholder="e.g. 5 units crushed during transport or not in delivery crate"
            class="w-full bg-[#FDFBF7] border border-[#E57373] rounded-lg px-3 py-2 text-xs text-[#2D231D] focus:ring-1 focus:ring-[#DE1B54]"
          />
        </div>

        <div class="text-[11px] text-[#8F7F74]">
          * Received + damaged + missing must equal sent for every line before saving.
        </div>

        <div class="flex justify-end space-x-3 pt-2 border-t border-[#EFE8DF]">
          <button
            @click="activeReceiveTransfer = null"
            class="px-4 py-2 text-xs font-medium text-[#6A5A50] hover:bg-[#F3EFE9] rounded-lg"
          >
            Cancel
          </button>
          <button
            @click="submitReceive"
            :disabled="submittingReceive"
            class="px-4 py-2 text-xs font-medium bg-[#2E7D32] hover:bg-[#1B5E20] text-white rounded-lg shadow-sm"
          >
            {{ submittingReceive ? 'Confirming...' : 'Confirm Receipt' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Dispute Resolution Modal -->
    <div v-if="activeDispute" class="fixed inset-0 bg-black/40 flex items-center justify-center p-3 sm:p-4 z-50">
      <div class="bg-white border border-[#E7DFD5] rounded-xl max-w-md w-full p-4 sm:p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-serif font-bold text-[#2A1D15]">
          Resolve Dispute: {{ activeDispute.transfer }}
        </h3>
        <p class="text-xs text-[#7A6B60]">
          Sent to {{ activeDispute.branch }}. Missing: {{ activeDispute.missing }}, Damaged: {{ activeDispute.damaged }}.
        </p>

        <div class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-[#65554B] mb-1">Resolution Decision</label>
            <select
              v-model="resolveForm.resolution"
              class="w-full border border-[#D8CDC0] rounded-lg px-3 py-2 text-sm text-[#2D231D] bg-[#FDFBF7]"
            >
              <option value="written_off">Write off discrepancy</option>
              <option value="found">Items located and confirmed (add to branch stock)</option>
              <option value="re_sent">Re-dispatch replacement units from Main Branch</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#65554B] mb-1">Resolution Notes</label>
            <textarea
              v-model="resolveForm.notes"
              rows="3"
              placeholder="Provide reason for audit trail..."
              class="w-full border border-[#D8CDC0] rounded-lg px-3 py-2 text-sm text-[#2D231D] bg-[#FDFBF7]"
            ></textarea>
          </div>
        </div>

        <div class="flex justify-end space-x-3 pt-2">
          <button
            @click="activeDispute = null"
            class="px-4 py-2 text-xs font-medium text-[#6A5A50] hover:bg-[#F3EFE9] rounded-lg"
          >
            Cancel
          </button>
          <button
            @click="submitResolve"
            class="px-4 py-2 text-xs font-medium bg-[#DE1B54] text-white hover:bg-[#C51345] rounded-lg shadow-sm"
          >
            Confirm Resolution
          </button>
        </div>
      </div>
    </div>

    <!-- View Transfer Modal -->
    <div v-if="activeViewTransfer" class="fixed inset-0 bg-black/40 flex items-center justify-center p-3 sm:p-4 z-50">
      <div class="bg-white border border-[#E7DFD5] rounded-xl max-w-lg w-full p-4 sm:p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#EFE8DF] pb-2">
          <h3 class="text-base font-serif font-bold text-[#2A1D15]">
            Transfer Details: {{ activeViewTransfer.transfer }}
          </h3>
          <button @click="activeViewTransfer = null" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
        </div>

        <div class="space-y-2 text-xs text-[#55463C]">
          <div><strong>Destination:</strong> {{ activeViewTransfer.branch }}</div>
          <div><strong>Status:</strong> {{ activeViewTransfer.status }}</div>
          <div><strong>Notes:</strong> {{ activeViewTransfer.notes || '—' }}</div>
        </div>

        <div class="overflow-x-auto pt-2">
          <table class="w-full text-left text-xs">
            <thead class="text-[#88786B] uppercase border-b border-[#EFE8DF] font-semibold bg-[#FAF6F0]">
              <tr>
                <th class="py-2 px-3">Product</th>
                <th class="py-2 px-2 text-center">Sent</th>
                <th class="py-2 px-2 text-center">Rcv</th>
                <th class="py-2 px-2 text-center">Dmg</th>
                <th class="py-2 px-2 text-center">Miss</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EDE4]">
              <tr v-for="it in activeViewTransfer.items" :key="it.transfer_item_id">
                <td class="py-2 px-3 font-product font-bold text-[#382C24]">{{ it.product?.product_name || 'Product' }}</td>
                <td class="py-2 px-2 text-center">{{ it.quantity_sent }}</td>
                <td class="py-2 px-2 text-center font-semibold text-[#2E7D32]">{{ it.quantity_received }}</td>
                <td class="py-2 px-2 text-center text-[#C62828]">{{ it.damaged_quantity }}</td>
                <td class="py-2 px-2 text-center text-[#C62828]">{{ it.missing_quantity }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="flex justify-end pt-2">
          <button
            @click="activeViewTransfer = null"
            class="px-4 py-2 text-xs font-medium bg-white border border-[#D8CDC0] hover:bg-[#F4ECE3] text-[#4A3B32] rounded-lg"
          >
            Close
          </button>
        </div>
      </div>
    </div>

    <!-- Confirm Dispatch Modal (Requirement 1) -->
    <div
      v-if="activeConfirmDispatch"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
      @click.self="activeConfirmDispatch = null"
    >
      <div class="bg-white rounded-3xl border border-[#D8CDC0] max-w-xl w-full p-6 space-y-4 shadow-2xl animate-in zoom-in-95 max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between border-b border-[#F2EAE0] pb-3">
          <div class="flex items-center space-x-3">
            <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl shrink-0 font-bold"><SvgIcon name="download" class="w-4 h-4" /></div>
            <div>
              <span class="text-[10px] font-extrabold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded uppercase tracking-wider">
                Receive Stock Manifest
              </span>
              <h3 class="font-serif font-black text-xl text-[#2A1D15] mt-0.5">
                Confirm Receiving: {{ activeConfirmDispatch.reference_number }}
              </h3>
              <p class="text-xs text-[#7A6B60]">
                Dispatched from {{ activeConfirmDispatch.from_branch_name || 'Main Production Facility' }}
              </p>
            </div>
          </div>
          <button @click="activeConfirmDispatch = null" class="text-stone-400 hover:text-stone-700 font-bold text-xl cursor-pointer p-1"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <p class="text-xs text-[#55463C] leading-relaxed">
          Verify product quantities received. Once confirmed, these items will automatically be added to your branch product stock.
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
import api from '../../api';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useDialogStore } from '../../stores/dialog';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';

const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();
const dialog = useDialogStore();
const canCreateDispatch = computed(() => {
  const role = authStore.user?.role;
  if (role === 'Super Admin' || role === 'Main Branch Manager') return true;
  if (role === 'Branch Manager' && authStore.user?.branch?.branch_type === 'Main') return true;
  return false;
});

const data = ref({
  main_branch_stock: 0,
  sent_today_units: 0,
  sent_today_count: 0,
  sent_week_units: 0,
  sent_week_count: 0,
  sent_month_units: 0,
  sent_month_count: 0,
  awaiting_dispatch: 0,
  in_transit_units: 0,
  in_transit_note: 'None',
  received_units: 0,
  missing_units: 0,
  damaged_units: 0,
  dispute_note: 'None',
  latest_transfers: [],
  stock_requests: [],
});

const transfersList = computed(() => data.value?.latest_transfers || []);
const {
  currentPage,
  perPage,
  perPageOptions,
  paginatedItems: paginatedTransfers,
} = usePagination(transfersList, 10);

const activeDispute = ref(null);
const activeReceiveTransfer = ref(null);
const activeViewTransfer = ref(null);
const receiveLines = ref([]);
const receiveDiscrepancyReason = ref('');
const submittingReceive = ref(false);

// State for Incoming Dispatches & Confirm Receiving
const incomingDispatches = ref([]);
const activeConfirmDispatch = ref(null);
const confirmDispatchLines = ref([]);
const confirmDispatchNotes = ref('');
const isSubmittingConfirmDispatch = ref(false);

// State for 3-dot dropdown menu in stock transfers table (Requirement 13)
const activeTransferMenu = ref(null);
const toggleTransferMenu = (transferId) => {
  activeTransferMenu.value = activeTransferMenu.value === transferId ? null : transferId;
};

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
    const msg = res.data.message || `Shipment ${activeConfirmDispatch.value.reference_number} received successfully!`;
    successMsg.value = msg;
    toast.success(msg);
    activeConfirmDispatch.value = null;
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to confirm stock receipt.');
  } finally {
    isSubmittingConfirmDispatch.value = false;
  }
};

const successMsg = ref('');
const errorMsg = ref('');
const resolveForm = ref({
  resolution: 'written_off',
  notes: 'Reconciled missing items during delivery count.',
});

const hasDiscrepancyInReceive = computed(() => {
  return receiveLines.value.some((l) => (l.damaged_quantity > 0 || l.missing_quantity > 0));
});

const loadDashboard = async () => {
  try {
    const res = await api.get('/admin/transfers/dashboard');
    data.value = res.data;
  } catch (err) {
    console.error('Failed to load distribution dashboard', err);
    errorMsg.value = 'Failed to load distribution data.';
  }

  try {
    const rcvRes = await api.get('/admin/received-stocks');
    incomingDispatches.value = rcvRes.data.in_transit_dispatches || [];
  } catch (e) {
    incomingDispatches.value = [];
  }
};

const openResolveModal = (t) => {
  activeDispute.value = t;
  resolveForm.value.notes = `Resolving discrepancy for ${t.transfer}: ${t.missing} missing, ${t.damaged} damaged.`;
};

const submitResolve = async () => {
  if (!activeDispute.value) return;
  try {
    await api.post(`/admin/transfers/${activeDispute.value.transfer_id}/resolve`, resolveForm.value);
    successMsg.value = `Dispute for ${activeDispute.value.transfer} resolved successfully!`;
    toast.success(successMsg.value);
    activeDispute.value = null;
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to resolve dispute');
  }
};

const openReceiveModal = (t) => {
  activeReceiveTransfer.value = t;
  receiveDiscrepancyReason.value = t.notes || '';
  receiveLines.value = (t.items || []).map((it) => ({
    transfer_item_id: it.transfer_item_id,
    product_name: it.product?.product_name || `Product #${it.product_id}`,
    quantity_sent: it.quantity_sent,
    quantity_received: it.quantity_received > 0 ? it.quantity_received : it.quantity_sent,
    damaged_quantity: it.damaged_quantity || 0,
    missing_quantity: it.missing_quantity || 0,
  }));
};

const submitReceive = async () => {
  if (!activeReceiveTransfer.value) return;

  // Strict check: for every line, received + damaged + missing == sent
  for (const line of receiveLines.value) {
    const sum = (line.quantity_received || 0) + (line.damaged_quantity || 0) + (line.missing_quantity || 0);
    if (sum !== line.quantity_sent) {
      toast.warning(`For line "${line.product_name}", received (${line.quantity_received}) + damaged (${line.damaged_quantity}) + missing (${line.missing_quantity}) = ${sum}, but sent is ${line.quantity_sent}. The count must strictly equal sent before saving.`);
      return;
    }
  }

  // Check discrepancy reason
  if (hasDiscrepancyInReceive.value && !receiveDiscrepancyReason.value.trim()) {
    toast.warning('A discrepancy reason is mandatory when received quantity differs from sent.');
    return;
  }

  submittingReceive.value = true;
  try {
    const payload = {
      items: receiveLines.value.map((l) => ({
        transfer_item_id: l.transfer_item_id,
        quantity_received: l.quantity_received,
        damaged_quantity: l.damaged_quantity,
        missing_quantity: l.missing_quantity,
        discrepancy_reason: (l.damaged_quantity > 0 || l.missing_quantity > 0) ? receiveDiscrepancyReason.value : null,
      })),
    };

    const res = await api.post(`/admin/transfers/${activeReceiveTransfer.value.transfer_id}/receive`, payload);
    successMsg.value = `Transfer ${activeReceiveTransfer.value.transfer} receipt confirmed! Status: ${res.data.status}.`;
    toast.success(successMsg.value);
    activeReceiveTransfer.value = null;
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to confirm receipt');
  } finally {
    submittingReceive.value = false;
  }
};

const openViewModal = (t) => {
  activeViewTransfer.value = t;
};

const sendReminder = async (t) => {
  try {
    const res = await api.post(`/admin/transfers/${t.transfer_id}/remind`);
    successMsg.value = res.data.message || `Reminder dispatched for transfer ${t.transfer}.`;
    toast.success(successMsg.value);
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to send reminder');
  }
};

const dispatchTransfer = async (t) => {
  try {
    await api.post(`/admin/transfers/${t.transfer_id}/dispatch`);
    successMsg.value = `Transfer ${t.transfer} dispatched! Stock deducted from Main Branch.`;
    toast.success(successMsg.value);
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to dispatch transfer');
  }
};

const approveTransfer = async (t) => {
  try {
    await api.post(`/admin/transfers/${t.transfer_id}/approve`);
    successMsg.value = `Transfer ${t.transfer} approved!`;
    toast.success(successMsg.value);
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to approve transfer');
  }
};

const cancelTransfer = async (t) => {
  const confirmed = await dialog.confirm({
    title: 'Cancel Transfer',
    message: `Are you sure you want to cancel transfer ${t.transfer}?`,
    confirmText: 'Cancel Transfer',
    variant: 'danger',
  });
  if (!confirmed) return;
  try {
    await api.post(`/admin/transfers/${t.transfer_id}/cancel`);
    successMsg.value = `Transfer ${t.transfer} cancelled!`;
    toast.info(successMsg.value);
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to cancel transfer');
  }
};

const convertRequest = async (req) => {
  try {
    const res = await api.post(`/admin/stock-requests/${req.request_id}/convert`);
    successMsg.value = `Stock request #${req.request_id} converted to ${res.data.transfer_number}!`;
    toast.success(successMsg.value);
    await loadDashboard();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to convert request');
  }
};

const scrollToRequests = () => {
  const el = document.getElementById('stock-requests');
  if (el) el.scrollIntoView({ behavior: 'smooth' });
};

const closeMenus = () => {
  activeTransferMenu.value = null;
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(() => {
  loadDashboard();
  window.addEventListener('click', closeMenus);

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('transfer', () => loadDashboard()),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadDashboard();
    }
  }, 10000);
});

onUnmounted(() => {
  window.removeEventListener('click', closeMenus);
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
