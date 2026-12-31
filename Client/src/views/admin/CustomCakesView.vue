<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins">
    <!-- Header with Branch Selector and Status Filters -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="dash-title text-xl sm:text-2xl">Custom Cake Requests</h2>
        <p class="dash-subtitle mt-0.5">Manage bespoke cake briefs, quotation lifecycle, and kitchen baking stages.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <div class="dash-badge-pending text-xs py-1.5 px-3">
          <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
          <span>{{ userBranchName }}</span>
        </div>

        <select
          v-model="selectedStatusFilter"
          @change="loadRequests"
          class="dash-select w-auto text-xs py-1.5 px-3"
        >
          <option value="all">All Statuses</option>
          <option value="Submitted">Submitted (Waiting Quote)</option>
          <option value="Quoted">Quoted (Awaiting Deposit)</option>
          <option value="Confirmed">Confirmed (Deposit Paid)</option>
          <option value="Preparing">Preparing (In Oven / Kitchen)</option>
          <option value="Ready">Ready (For Handover)</option>
          <option value="Delivered">Delivered / Handed Over</option>
          <option value="Rejected">Rejected</option>
        </select>

        <!-- Date Filter (Step 6) -->
        <select
          v-model="selectedDateFilter"
          @change="loadRequests"
          class="dash-select w-auto text-xs py-1.5 px-3"
        >
          <option value="all">All Dates</option>
          <option value="today">Today</option>
          <option value="this_week">This Week</option>
          <option value="this_month">This Month</option>
          <option value="custom">Custom Date Range</option>
        </select>
      </div>

      <!-- Custom Date Inputs -->
      <div v-if="selectedDateFilter === 'custom'" class="flex flex-wrap items-center gap-3 p-3 bg-[#FAF7F2] dark:bg-[#1E120B] rounded-xl border border-[#E9E0D4] dark:border-[#382318] text-xs">
        <div class="flex items-center space-x-2">
          <label class="font-semibold text-[#65554B] dark:text-[#C5B7AF]">From:</label>
          <input
            v-model="customStartDate"
            @change="loadRequests"
            type="date"
            class="bg-white dark:bg-[#160E0A] border border-[#D8CDC0] dark:border-[#382318] rounded-lg px-2.5 py-1 text-xs text-[#2D231D] dark:text-[#FAF4ED]"
          />
        </div>
        <div class="flex items-center space-x-2">
          <label class="font-semibold text-[#65554B] dark:text-[#C5B7AF]">To:</label>
          <input
            v-model="customEndDate"
            @change="loadRequests"
            type="date"
            class="bg-white dark:bg-[#160E0A] border border-[#D8CDC0] dark:border-[#382318] rounded-lg px-2.5 py-1 text-xs text-[#2D231D] dark:text-[#FAF4ED]"
          />
        </div>
        <button
          type="button"
          @click="clearCustomDates"
          class="font-semibold text-[#DE1B54] hover:underline cursor-pointer"
        >
          Reset Dates
        </button>
      </div>
    </div>

    <!-- 4 Summary Stat Cards (100% Real Database Driven) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Submitted</div>
        <div class="dash-metric text-3xl">{{ summary.submitted || 0 }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Waiting for a quote</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Quoted</div>
        <div class="dash-metric text-3xl">{{ summary.quoted || 0 }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Waiting for customer acceptance</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Confirmed</div>
        <div class="dash-metric text-3xl">{{ summary.confirmed || 0 }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Deposit paid &amp; scheduled</div>
      </div>

      <div class="dash-card p-5">
        <div class="dash-subtitle mb-1">Ready for Handover</div>
        <div class="dash-metric text-3xl">{{ summary.ready_this_week || 0 }}</div>
        <div class="text-xs text-[#7D6E64] mt-1">Awaiting pickup or delivery</div>
      </div>
    </div>

    <!-- Notification / Success Message -->
    <div v-if="successMsg" class="p-3.5 bg-[#EDF7ED] border border-[#C8E6C9] text-[#2E7D32] rounded-xl text-xs font-semibold flex items-center justify-between">
      <div class="flex items-center space-x-2">
        <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
        <span>{{ successMsg }}</span>
      </div>
      <button @click="successMsg = ''" class="text-[#2E7D32] hover:text-[#1B5E20] font-bold cursor-pointer"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
    </div>

    <!-- Main Content Grid: Requests Table + Quote & Lifecycle Side Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      <!-- Requests Table (Col span 2) -->
      <div class="lg:col-span-2 dash-card overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-[#EFE8DE] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center space-x-2">
            <h3 class="dash-section-title text-base sm:text-lg">Requests</h3>
            <span class="text-xs text-[#7D6E64]">({{ filteredRequests.length }} records)</span>
          </div>

          <div class="relative w-full sm:w-64">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by request #, customer, flavor..."
              class="dash-input pl-8"
            />
            <SvgIcon name="search" class="absolute left-2.5 top-2.5 w-4 h-4 text-gray-400" />
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="dash-table min-w-[620px]">
            <thead>
              <tr>
                <th class="dash-th">Request #</th>
                <th class="dash-th">Branch</th>
                <th class="dash-th">Customer</th>
                <th class="dash-th">Configuration</th>
                <th class="dash-th">Needed by</th>
                <th class="dash-th">Quote</th>
                <th class="dash-th text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F4EFEA]">
              <tr v-if="filteredRequests.length === 0">
                <td colspan="7" class="py-12 text-center text-xs text-[#8A7B71]">
                  No custom cake requests found matching current filters.
                </td>
              </tr>
              <tr
                v-for="req in paginatedRequests"
                :key="req.request_id"
                @click="selectRequest(req)"
                class="hover:bg-[#FCFAF7] transition cursor-pointer"
                :class="selectedRequest?.request_id === req.request_id ? 'bg-[#FAF3EC]' : ''"
              >
                <td class="py-3.5 px-4 font-mono text-xs font-bold text-[#DE1B54]">
                  {{ req.request_number }}
                </td>
                <td class="py-3.5 px-3 text-xs text-[#4A3B32] font-medium">
                  {{ req.branch?.branch_name || 'Unassigned' }}
                </td>
                <td class="py-3.5 px-3 text-xs text-[#382C24]">
                  <div class="font-bold text-[#241710]">{{ getCustomerDisplayName(req) }}</div>
                  <div class="text-[11px] font-semibold text-[#DE1B54] mt-0.5">
                    {{ getCustomerDisplayName(req) }} – Custom Cake Order
                  </div>
                  <div v-if="getCustomerPhone(req)" class="text-[11px] text-[#8A7B71]">
                    {{ getCustomerPhone(req) }}
                  </div>
                </td>
                <td class="py-3.5 px-3 text-xs text-[#5A4B41]">
                  <div class="font-medium text-[#2A1D15]">{{ req.cake_size }}</div>
                  <div class="text-[11px] text-[#7A6B60] truncate max-w-[140px]">{{ req.flavor }}</div>
                </td>
                <td class="py-3.5 px-3 text-xs text-[#7A6B60] whitespace-nowrap">
                  {{ req.needed_by }}
                </td>
                <td class="py-3.5 px-3 text-xs font-bold text-[#241710] whitespace-nowrap">
                  {{ req.quoted_price ? `ETB ${Number(req.quoted_price).toLocaleString()}` : '—' }}
                </td>
                <td class="py-3.5 px-4 text-center">
                  <span
                    class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded-full capitalize"
                    :class="statusBadgeStyle(req.status)"
                  >
                    {{ req.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
          <PaginationBar
            v-if="filteredRequests.length > 0"
            v-model:currentPage="currentPage"
            v-model:perPage="perPage"
            :totalItems="filteredRequests.length"
            :perPageOptions="perPageOptions"
            itemName="cake orders"
            itemNameAm="የትዕዛዝ መዝገቦች"
            class="mt-3"
          />
        </div>
      </div>

      <!-- Right Side Panel: Complete Details, Attached Photos, and Dynamic Status Progression -->
      <div v-if="selectedRequest" class="bg-white border border-[#E9E0D4] rounded-2xl shadow-2xs p-5 sm:p-6 space-y-4">
        <!-- Header -->
        <div class="border-b border-[#EFE8DF] pb-3">
          <div class="flex items-center justify-between">
            <span class="font-mono text-xs font-bold text-[#DE1B54]">#{{ selectedRequest.request_number }}</span>
            <span
              class="px-2.5 py-0.5 text-[11px] font-bold rounded-full capitalize"
              :class="statusBadgeStyle(selectedRequest.status)"
            >
              {{ selectedRequest.status }}
            </span>
          </div>
          <h3 class="text-lg font-serif font-bold text-[#2A1D15] mt-1">
            {{ getCustomerDisplayName(selectedRequest) }} – Custom Cake Order
          </h3>
          <div class="text-xs text-[#7A6B60]">Needed by: <strong class="text-[#2A1D15]">{{ selectedRequest.needed_by }}</strong></div>
        </div>

        <!-- Customer Contact Details -->
        <div class="bg-[#FAF7F5] p-3 rounded-xl border border-[#EFE8DF] space-y-1.5 text-xs">
          <div class="text-[10px] uppercase font-bold tracking-wider text-[#8A7B71]">Customer Contact</div>
          <div class="font-bold text-[#2A1D15] text-sm">
            <span class="inline-flex items-center gap-1.5"><SvgIcon name="user" class="w-4 h-4 text-gray-500" /><span>{{ getCustomerDisplayName(selectedRequest) }}</span></span>
          </div>
          <div v-if="getCustomerPhone(selectedRequest)" class="text-[#6A5A50] font-medium flex items-center space-x-1.5">
            <SvgIcon name="phone" class="w-4 h-4 text-gray-500" />
            <a :href="`tel:${getCustomerPhone(selectedRequest)}`" class="hover:underline text-[#DE1B54]">
              {{ getCustomerPhone(selectedRequest) }}
            </a>
          </div>
          <div v-if="selectedRequest.user?.email" class="text-[#7A6B60] text-[11px]">
            <span class="inline-flex items-center gap-1.5"><SvgIcon name="mail" class="w-4 h-4 text-gray-500" /><span>{{ selectedRequest.user.email }}</span></span>
          </div>
        </div>

        <!-- Design Brief & Specifications -->
        <div class="space-y-2 text-xs">
          <div class="flex justify-between">
            <span class="text-[#7A6B60]">Size &amp; Tiers:</span>
            <span class="font-bold text-[#2A1D15] text-right">{{ selectedRequest.cake_size }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-[#7A6B60]">Flavor Profile:</span>
            <span class="font-bold text-[#2A1D15] text-right">{{ selectedRequest.flavor }}</span>
          </div>
          <div v-if="selectedRequest.message" class="bg-rose-50/60 p-2.5 rounded-lg border border-rose-100">
            <span class="text-[10px] uppercase font-bold text-[#DE1B54] block mb-0.5">Inscription on Cake:</span>
            <span class="font-serif italic font-semibold text-[#DE1B54]">&ldquo;{{ selectedRequest.message }}&rdquo;</span>
          </div>
          <div v-if="selectedRequest.design_config" class="flex flex-wrap gap-1.5 pt-1">
            <span v-if="selectedRequest.design_config.cakeFlavor" class="px-2.5 py-1 rounded-full bg-[#FAF7F5] border border-[#EFE8DF] text-[11px] font-semibold text-[#4A3B32]">
              {{ selectedRequest.design_config.cakeFlavor }}<template v-if="selectedRequest.design_config.frostingType"> · {{ selectedRequest.design_config.frostingType }}</template>
            </span>
            <span v-if="selectedRequest.design_config.cakeColor" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FAF7F5] border border-[#EFE8DF] text-[11px] font-semibold text-[#4A3B32]">
              <span class="w-3 h-3 rounded-full border border-black/15" :style="{ backgroundColor: selectedRequest.design_config.cakeColor }"></span>
              <span>{{ selectedRequest.design_config.cakeColor }}</span>
            </span>
            <span v-if="selectedRequest.design_config.fontStyle" class="px-2.5 py-1 rounded-full bg-[#FAF7F5] border border-[#EFE8DF] text-[11px] font-semibold text-[#4A3B32]">
              Font: {{ selectedRequest.design_config.fontStyle }}
            </span>
            <span v-if="selectedRequest.design_config.estimatedPrice" class="px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-[11px] font-bold text-[#DE1B54]">
              Studio Est: ETB {{ Number(selectedRequest.design_config.estimatedPrice).toLocaleString() }}
            </span>
          </div>
          <div v-if="selectedRequest.design" class="space-y-0.5">
            <span class="text-[10px] uppercase font-bold text-[#7A6B60] block">Design Notes:</span>
            <p class="text-xs text-[#4A3B32] bg-[#FAF7F5] p-2.5 rounded-lg border border-[#EFE8DF] leading-relaxed">
              {{ selectedRequest.design }}
            </p>
          </div>
        </div>

        <!-- 3D Snapshot & Reference Images Attached by Customer -->
        <div class="space-y-2 pt-1">
          <div class="text-[10px] uppercase font-bold tracking-wider text-[#8A7B71] flex items-center justify-between">
            <span>3D Preview &amp; Reference Photos</span>
            <span>({{ (selectedRequest.snapshot_url ? 1 : 0) + ((selectedRequest.images && selectedRequest.images.length) || 0) }})</span>
          </div>
          <div v-if="selectedRequest.snapshot_url || (selectedRequest.images && selectedRequest.images.length > 0)" class="flex space-x-2.5 overflow-x-auto pb-1">
            <button
              v-if="selectedRequest.snapshot_url"
              type="button"
              @click="previewImage = selectedRequest.snapshot_url"
              class="relative shrink-0 rounded-xl overflow-hidden border-2 border-[#DE1B54]/40 shadow-2xs cursor-pointer hover:scale-105 transition-transform"
              title="3D Studio Capture — Click to zoom"
            >
              <img :src="selectedRequest.snapshot_url" alt="3D Studio Preview" class="w-16 h-16 object-cover bg-[#FAF7F5]" />
              <span class="absolute bottom-0 inset-x-0 bg-[#29231F]/80 text-white text-[9px] font-bold text-center py-0.5">3D View</span>
            </button>
            <img
              v-for="(img, idx) in (selectedRequest.images || [])"
              :key="idx"
              :src="img.image_url"
              alt="Reference"
              @click="previewImage = img.image_url"
              class="w-16 h-16 object-cover rounded-xl border border-[#DACDC0] shadow-2xs shrink-0 cursor-pointer hover:opacity-90 hover:scale-105 transition-transform"
              title="Customer Reference — Click to zoom"
            />
          </div>
          <div v-else class="text-[11px] text-[#8A7B71] italic bg-[#FAF7F5] p-2.5 rounded-lg border border-dashed border-[#EFE8DF] text-center">
            No 3D snapshot or reference photos attached.
          </div>
        </div>

        <!-- ================= DYNAMIC ACTION CONTROLS BASED ON STATUS ================= -->
        
        <!-- 1. STATUS: Submitted -> Show Official Quote Form for Branch Seller -->
        <div v-if="selectedRequest.status === 'Submitted'" class="pt-2 border-t border-[#EFE8DF] space-y-3">
          <div class="flex items-center justify-between">
            <div class="text-xs font-bold text-[#2A1D15] uppercase tracking-wider">Official Quotation Form</div>
            <span class="text-[10px] font-bold text-[#DE1B54] bg-[#DE1B54]/10 px-2 py-0.5 rounded-full">Seller Quotation</span>
          </div>

          <!-- Seller / Manager Official Quote Form -->
          <form v-if="canQuote" @submit.prevent="submitQuote" class="space-y-3 bg-[#FAF7F5] p-3.5 rounded-xl border border-[#EFE8DF]">
            <!-- Pricing breakdown -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
              <div>
                <label class="block text-[11px] font-bold text-[#65554B] mb-1">Base Sponge (ETB)</label>
                <input
                  v-model.number="quoteForm.base_sponge_price"
                  @input="recalculateTotalQuote"
                  type="number"
                  min="0"
                  class="w-full border border-[#D8CDC0] rounded-lg px-2.5 py-1.5 text-xs text-[#2D231D] bg-white focus:ring-1 focus:ring-[#DE1B54]"
                  required
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#65554B] mb-1">Artistry &amp; Fondant</label>
                <input
                  v-model.number="quoteForm.artistry_price"
                  @input="recalculateTotalQuote"
                  type="number"
                  min="0"
                  class="w-full border border-[#D8CDC0] rounded-lg px-2.5 py-1.5 text-xs text-[#2D231D] bg-white focus:ring-1 focus:ring-[#DE1B54]"
                  required
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#65554B] mb-1">Topper &amp; Accents</label>
                <input
                  v-model.number="quoteForm.topper_price"
                  @input="recalculateTotalQuote"
                  type="number"
                  min="0"
                  class="w-full border border-[#D8CDC0] rounded-lg px-2.5 py-1.5 text-xs text-[#2D231D] bg-white focus:ring-1 focus:ring-[#DE1B54]"
                />
              </div>
            </div>

            <!-- Total Price & Deposit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-[#EAE2D8]">
              <div>
                <label class="block text-[11px] font-bold text-[#65554B] mb-1">Total Quoted Price (ETB) *</label>
                <input
                  v-model.number="quoteForm.quoted_price"
                  type="number"
                  min="1"
                  placeholder="Total ETB"
                  class="w-full border border-[#DE1B54] rounded-lg px-3 py-2 text-sm font-black text-[#DE1B54] bg-white focus:ring-1 focus:ring-[#DE1B54]"
                  required
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#65554B] mb-1">Deposit Percentage</label>
                <select
                  v-model.number="quoteForm.deposit_percentage"
                  class="w-full border border-[#D8CDC0] rounded-lg px-3 py-2 text-xs font-semibold text-[#2D231D] bg-white focus:ring-1 focus:ring-[#DE1B54]"
                >
                  <option :value="30">30% Deposit to confirm</option>
                  <option :value="50">50% Standard Deposit</option>
                  <option :value="100">100% Full Prepayment</option>
                </select>
              </div>
            </div>

            <!-- Calculated Advance & Remaining Balance preview -->
            <div class="p-2.5 bg-white rounded-lg border border-[#EFE8DF] flex justify-between text-xs">
              <div>
                <span class="text-[#7A6B60]">Advance Deposit:</span>
                <strong class="ml-1 text-[#387A54]">ETB {{ Math.round((Number(quoteForm.quoted_price) || 0) * (Number(quoteForm.deposit_percentage) || 50) / 100).toLocaleString() }}</strong>
              </div>
              <div>
                <span class="text-[#7A6B60]">Remaining Balance:</span>
                <strong class="ml-1 text-[#2B1810]">ETB {{ Math.round((Number(quoteForm.quoted_price) || 0) - ((Number(quoteForm.quoted_price) || 0) * (Number(quoteForm.deposit_percentage) || 50) / 100)).toLocaleString() }}</strong>
              </div>
            </div>

            <!-- Notes & Terms -->
            <div>
              <label class="block text-[11px] font-bold text-[#65554B] mb-1">Specifications &amp; Quote Terms</label>
              <textarea
                v-model="quoteForm.quote_notes"
                rows="2"
                placeholder="Details of ingredients, custom inscription, pickup/delivery packaging..."
                class="w-full border border-[#D8CDC0] rounded-lg px-3 py-1.5 text-xs text-[#2D231D] bg-white focus:ring-1 focus:ring-[#DE1B54]"
              ></textarea>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-2 pt-1">
              <button
                type="submit"
                :disabled="isProcessing"
                class="flex-1 py-2.5 px-3 bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-95 cursor-pointer flex items-center justify-center space-x-1.5"
              >
                <SvgIcon name="file-text" class="w-4 h-4" />
                <span>{{ isProcessing ? 'Sending Official Quote...' : 'Send Official Quotation to Customer' }}</span>
              </button>
              <button
                type="button"
                @click="openQuoteSlipModal"
                class="px-3.5 py-2.5 bg-white border border-[#DE1B54] text-[#DE1B54] hover:bg-[#FAF7F5] text-xs font-bold rounded-xl transition cursor-pointer flex items-center justify-center space-x-1"
              >
                <SvgIcon name="file-text" class="w-4 h-4" />
                <span>Preview Slip</span>
              </button>
              <button
                type="button"
                @click="rejectRequest"
                :disabled="isProcessing"
                class="px-3 py-2.5 bg-white border border-[#D8CDC0] hover:bg-rose-50 hover:text-rose-700 text-[#6A5A50] text-xs font-bold rounded-xl transition cursor-pointer"
              >
                Decline
              </button>
            </div>
          </form>

          <!-- Seller / Staff Awaiting Quote Info -->
          <div v-else class="p-3.5 bg-[#F3E9DC] border border-[#D9C4AF] dark:bg-[#2A1B13] dark:border-[#4A3124] rounded-xl space-y-1.5 text-sm text-[#553B2D] dark:text-[#E8D8C4]">
            <div class="font-bold flex items-center space-x-1.5">
              <SvgIcon name="clock" class="w-4 h-4 text-[#DE1B54]" />
              <span>Awaiting Quotation Review</span>
            </div>
            <p class="text-sm text-[#6E5D52] dark:text-[#D7C6B8] leading-snug">
              This custom cake request is pending quotation. Sellers and managers can quote and advance kitchen preparation once confirmed.
            </p>
          </div>
        </div>

        <!-- 2. STATUS: Quoted -> Awaiting Customer Acceptance -->
        <div v-else-if="selectedRequest.status === 'Quoted'" class="pt-2 border-t border-[#EFE8DF] space-y-3">
          <div class="p-3.5 bg-[#F3E9DC] border border-[#D9C4AF] dark:bg-[#2A1B13] dark:border-[#4A3124] rounded-xl space-y-2 text-sm text-[#553B2D] dark:text-[#E8D8C4]">
            <div class="flex items-center justify-between">
              <div class="font-bold flex items-center space-x-1.5">
                <SvgIcon name="file-text" class="w-4 h-4 text-[#DE1B54]" />
                <span>Official Quote Sent: ETB {{ Number(selectedRequest.quoted_price).toLocaleString() }}</span>
              </div>
              <span class="px-2.5 py-0.5 rounded-full font-mono font-bold text-xs bg-[#29231F] text-[#FAF4ED]">QT-{{ selectedRequest.request_number }}</span>
            </div>
            <p class="text-sm text-[#6E5D52] dark:text-[#D7C6B8] leading-snug">
              Deposit required: {{ selectedRequest.deposit_required_percentage || 50 }}% (ETB {{ ((Number(selectedRequest.quoted_price) * (Number(selectedRequest.deposit_required_percentage) || 50)) / 100).toLocaleString() }}). Waiting for customer acceptance in My Account.
            </p>
          </div>

          <div class="flex flex-wrap gap-2">
            <button
              type="button"
              @click="openQuoteSlipModal"
              class="flex-1 dash-btn-primary py-2 px-3"
            >
              <SvgIcon name="file-text" class="w-4 h-4 text-white" />
              <span>View Official Quotation Slip</span>
            </button>
            <button
              type="button"
              @click="promptUpdateQuote"
              class="dash-btn-secondary py-2 px-3"
            >
              Update Price
            </button>
            <button
              type="button"
              @click="rejectRequest"
              class="py-2 px-3 bg-white dark:bg-[#1C120C] border border-[#F5C6D4] text-[#DE1B54] hover:bg-[#FDF2F5] text-sm font-semibold rounded-xl transition cursor-pointer"
            >
              Decline
            </button>
          </div>
        </div>

        <!-- 3. STATUS: Confirmed -> Deposit Paid, Ready to Start Baking -->
        <div v-else-if="selectedRequest.status === 'Confirmed'" class="pt-2 border-t border-[#EFE8DF] space-y-3">
          <div class="p-3.5 bg-[#EEF6F1] border border-[#C5DFCF] dark:bg-[#13281C] dark:border-[#254D34] rounded-xl space-y-1.5 text-sm text-[#2C6343] dark:text-[#8FD4AC]">
            <div class="font-bold flex items-center justify-between gap-2">
              <span class="flex items-center space-x-1.5">
                <SvgIcon name="check" class="w-4 h-4" />
                <span>Order Confirmed!</span>
              </span>
              <span v-if="selectedRequest.design_config?.customer_payment?.payment_method" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/80 dark:bg-black/30 text-[#2C6343]">
                {{ selectedRequest.design_config.customer_payment.payment_method }}
              </span>
            </div>
            <p class="text-sm">
              Quoted: ETB {{ Number(selectedRequest.quoted_price).toLocaleString() }}. Paid: ETB {{ Number(selectedRequest.deposit_paid || (Number(selectedRequest.quoted_price) * 0.5)).toLocaleString() }}.
            </p>
            <div v-if="selectedRequest.design_config?.customer_payment?.payment_reference || selectedRequest.design_config?.customer_payment?.payment_proof_url" class="pt-1 flex items-center justify-between gap-2 text-xs border-t border-[#C5DFCF]/60">
              <span v-if="selectedRequest.design_config?.customer_payment?.payment_reference">
                Ref: <strong class="font-mono">{{ selectedRequest.design_config.customer_payment.payment_reference }}</strong>
              </span>
              <button
                v-if="selectedRequest.design_config?.customer_payment?.payment_proof_url"
                type="button"
                @click="previewImage = selectedRequest.design_config.customer_payment.payment_proof_url"
                class="font-bold underline cursor-pointer text-[#2C6343] hover:text-[#1D4A31]"
              >
                View Payment Receipt
              </button>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row gap-2">
            <button
              type="button"
              @click="openQuoteSlipModal"
              class="dash-btn-secondary py-2.5 px-3 text-[#DE1B54]"
            >
              <SvgIcon name="file-text" class="w-4 h-4 text-[#DE1B54]" />
              <span>View Quotation Slip</span>
            </button>
            <button
              type="button"
              @click="updateStatus('Preparing')"
              :disabled="isProcessing"
              class="flex-1 dash-btn-primary py-2.5 px-4"
            >
              <SvgIcon name="chef" class="w-4 h-4 text-white" />
              <span>Start Baking in Kitchen</span>
            </button>
          </div>
        </div>

        <!-- 4. STATUS: Preparing -> Artisan Decorating in Progress -->
        <div v-else-if="selectedRequest.status === 'Preparing'" class="pt-2 border-t border-[#EFE8DF] space-y-3">
          <div class="p-3.5 bg-[#F3E9DC] border border-[#D9C4AF] dark:bg-[#2A1B13] dark:border-[#4A3124] rounded-xl space-y-1 text-sm text-[#553B2D] dark:text-[#E8D8C4]">
            <div class="font-bold flex items-center space-x-1.5">
              <SvgIcon name="chef" class="w-4 h-4 text-[#DE1B54]" />
              <span>Baking &amp; Decorating in Progress</span>
            </div>
            <p class="text-sm">
              Bakehouse ovens fired, sponge tiers cooling, and master decorator applying custom fondant/piping.
            </p>
          </div>

          <button
            type="button"
            @click="updateStatus('Ready')"
            :disabled="isProcessing"
            class="w-full dash-btn-green py-3 px-4"
          >
            <SvgIcon name="cake" class="w-4 h-4 text-white" />
            <span>Mark Cake Finished &amp; Ready for Handover</span>
          </button>
        </div>

        <!-- 5. STATUS: Ready -> Ready for Handover -->
        <div v-else-if="selectedRequest.status === 'Ready'" class="pt-2 border-t border-[#EFE8DF] space-y-3">
          <div class="p-3.5 bg-[#F3E9DC] border border-[#D9C4AF] dark:bg-[#2A1B13] dark:border-[#4A3124] rounded-xl space-y-1 text-sm text-[#553B2D] dark:text-[#E8D8C4]">
            <div class="font-bold flex items-center space-x-1.5">
              <SvgIcon name="sparkles" class="w-4 h-4 text-[#DE1B54]" />
              <span>Cake Finished &amp; Ready at Branch!</span>
            </div>
            <p class="text-sm">
              Boxed and stored in chilled display. Awaiting customer collection or courier dispatch.
            </p>
          </div>

          <button
            type="button"
            @click="updateStatus('Delivered')"
            :disabled="isProcessing"
            class="w-full dash-btn-green py-3 px-4"
          >
            <SvgIcon name="check" class="w-4 h-4 text-white" />
            <span>Complete &amp; Hand Over to Customer</span>
          </button>
        </div>

        <!-- 6. STATUS: Delivered / Completed -->
        <div v-else-if="selectedRequest.status === 'Delivered' || selectedRequest.status === 'Picked up'" class="pt-2 border-t border-[#EFE8DF] space-y-2">
          <div class="p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 flex items-center space-x-2 font-bold">
            <SvgIcon name="check" class="w-4 h-4 text-emerald-600" />
            <span>Order Completed &amp; Handed Over.</span>
          </div>
        </div>

        <!-- 7. STATUS: Rejected or Cancelled -->
        <div v-else-if="selectedRequest.status === 'Rejected' || selectedRequest.status === 'Cancelled'" class="pt-2 border-t border-[#EFE8DF] space-y-2">
          <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
            <div class="font-bold">Order {{ selectedRequest.status }}</div>
            <p class="text-[11px]">Reason: {{ selectedRequest.rejection_reason || 'Declined or cancelled.' }}</p>
          </div>
        </div>

      </div>
    </div>

    <!-- Official Quotation Slip Modal (Printable / PDF) - Requirement 8: Vertically scrollable without cutoffs -->
    <div
      v-if="showQuotationModal && selectedRequest"
      class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-2 sm:p-4 overflow-y-auto"
      @click.self="showQuotationModal = false"
    >
      <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col bg-[#FAF7F2] rounded-3xl shadow-2xl border border-[#E9E0D4] overflow-hidden my-auto print:m-0 print:max-h-none print:border-none print:shadow-none print:w-full">
        <!-- Modal Top Bar (Sticky / Non-shrinking) -->
        <div class="shrink-0 bg-[#3D251E] text-white px-6 py-4 flex items-center justify-between print:hidden">
          <div class="flex items-center space-x-2">
            <SvgIcon name="cupcake" class="w-5 h-5 text-[#DE1B54]" />
            <span class="font-serif font-bold text-base tracking-wide">Kenean Official Quotation</span>
          </div>
          <div class="flex items-center space-x-2">
            <button
              type="button"
              @click="printQuotation"
              class="px-3 py-1.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs font-bold rounded-xl transition cursor-pointer flex items-center space-x-1"
            >
              <SvgIcon name="printer" class="w-4 h-4" />
              <span>Print / Save PDF</span>
            </button>
            <button
              type="button"
              @click="showQuotationModal = false"
              class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white font-bold flex items-center justify-center cursor-pointer transition"
            ><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
          </div>
        </div>

        <!-- Quotation Document Body (Printable Area with smooth vertical scrolling) -->
        <div id="quotation-print-area" class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-6 bg-[#FAF7F2] text-[#2D231D]">
          <!-- Document Header -->
          <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b-2 border-[#3D251E]/20 pb-5">
            <div>
              <div class="font-serif text-2xl font-black text-[#3D251E] tracking-tight">Kenean Cake &amp; Bread</div>
              <div class="text-xs text-[#7A6B60] mt-0.5 font-medium">Artisan Patisserie &amp; Bespoke Celebration Cakes</div>
              <div class="text-xs text-[#5A4B41] mt-1">
                <span class="inline-flex items-center gap-1"><SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" /><span>{{ selectedRequest.branch?.branch_name || 'Main Branch - Dessie Piazza' }}, Dessie, Ethiopia</span></span>
              </div>
              <div class="text-xs text-[#5A4B41]">
                <span class="inline-flex items-center gap-1"><SvgIcon name="phone" class="w-3.5 h-3.5 text-gray-500" /><span>{{ selectedRequest.branch?.phone || '+251 91 122 3344' }} &middot; info@keneanbakery.com</span></span>
              </div>
            </div>

            <div class="sm:text-right bg-white p-3.5 rounded-2xl border border-[#E9E0D4] shadow-2xs">
              <div class="text-[10px] font-bold text-[#8A7B71] uppercase tracking-wider">Official Quotation</div>
              <div class="text-lg font-mono font-black text-[#DE1B54] mt-0.5">
                QT-{{ selectedRequest.request_number }}
              </div>
              <div class="text-xs text-[#7A6B60] mt-1">
                Date: <strong class="text-[#2D231D]">{{ new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) }}</strong>
              </div>
              <div class="text-xs text-[#7A6B60]">
                Valid for: <strong class="text-[#2D231D]">7 Days</strong>
              </div>
            </div>
          </div>

          <!-- Customer & Order Overview -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-white p-4 rounded-2xl border border-[#E9E0D4]">
            <div class="space-y-1 text-xs">
              <div class="text-[10px] font-bold text-[#8A7B71] uppercase tracking-wider">Quotation Prepared For</div>
              <div class="text-sm font-bold text-[#2D231D]">
                {{ getCustomerDisplayName(selectedRequest) }}
              </div>
              <div class="text-[#5A4B41]" v-if="getCustomerPhone(selectedRequest)">
                Phone: {{ getCustomerPhone(selectedRequest) }}
              </div>
              <div class="text-[#5A4B41]" v-if="selectedRequest.customer_email || selectedRequest.user?.email">
                Email: {{ selectedRequest.customer_email || selectedRequest.user.email }}
              </div>
            </div>

            <div class="space-y-1 text-xs sm:text-right">
              <div class="text-[10px] font-bold text-[#8A7B71] uppercase tracking-wider">Event &amp; Fulfillment Schedule</div>
              <div class="text-sm font-bold text-[#DE1B54]">
                Due: {{ selectedRequest.needed_by }}
              </div>
              <div class="text-[#5A4B41]">
                Target Branch: {{ selectedRequest.branch?.branch_name || 'Main Branch' }}
              </div>
              <div class="text-[#5A4B41]">
                Occasion: {{ selectedRequest.occasion || 'Celebration' }}
              </div>
            </div>
          </div>

          <!-- Cake Specifications -->
          <div class="space-y-2">
            <div class="text-xs font-bold text-[#3D251E] uppercase tracking-wider">Bespoke Cake Specifications</div>
            <div class="bg-white rounded-2xl border border-[#E9E0D4] p-4 text-xs space-y-2">
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <div>
                  <span class="text-[#8A7B71] block text-[11px]">Size &amp; Tiers</span>
                  <strong class="text-[#2D231D]">{{ selectedRequest.cake_size }}</strong>
                </div>
                <div>
                  <span class="text-[#8A7B71] block text-[11px]">Flavor Sponge</span>
                  <strong class="text-[#2D231D]">{{ selectedRequest.flavor }}</strong>
                </div>
                <div>
                  <span class="text-[#8A7B71] block text-[11px]">Dietary / Fasting</span>
                  <strong class="text-[#2D231D]">{{ selectedRequest.is_fasting ? 'Fasting (Tsome)' : 'Standard Dairy' }}</strong>
                </div>
              </div>
              <div v-if="selectedRequest.inscription" class="pt-2 border-t border-[#F0EAE1]">
                <span class="text-[#8A7B71] block text-[11px]">Custom Inscription Piped on Cake:</span>
                <span class="font-serif italic text-sm text-[#DE1B54] font-bold">"{{ selectedRequest.inscription }}"</span>
              </div>
              <div v-if="selectedRequest.design" class="pt-2 border-t border-[#F0EAE1]">
                <span class="text-[#8A7B71] block text-[11px]">Decorator Notes &amp; Theme:</span>
                <p class="text-[#5A4B41] italic mt-0.5">{{ selectedRequest.design }}</p>
              </div>
            </div>
          </div>

          <!-- Itemized Financial Breakdown Table -->
          <div class="space-y-2">
            <div class="text-xs font-bold text-[#3D251E] uppercase tracking-wider">Cost Itemization &amp; Pricing</div>
            <div class="bg-white rounded-2xl border border-[#E9E0D4] overflow-hidden">
              <table class="w-full text-xs">
                <thead class="bg-[#FAF7F2] border-b border-[#E9E0D4] text-[#65554B]">
                  <tr>
                    <th class="py-2.5 px-4 text-left font-bold">Description</th>
                    <th class="py-2.5 px-4 text-right font-bold">Amount (ETB)</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-[#F0EAE1]">
                  <tr>
                    <td class="py-2.5 px-4">
                      <div class="font-bold text-[#2D231D]">Artisan Sponge Cake ({{ selectedRequest.cake_size }})</div>
                      <div class="text-[11px] text-[#8A7B71]">Freshly baked {{ selectedRequest.flavor }} tiers with premium buttercream layers</div>
                    </td>
                    <td class="py-2.5 px-4 text-right font-bold text-[#2D231D]">
                      ETB {{ Number(quoteForm.base_sponge_price || (selectedRequest.quoted_price ? Math.round(selectedRequest.quoted_price * 0.6) : 0)).toLocaleString() }}
                    </td>
                  </tr>
                  <tr>
                    <td class="py-2.5 px-4">
                      <div class="font-bold text-[#2D231D]">Handmade Fondant &amp; Specialty Decorating</div>
                      <div class="text-[11px] text-[#8A7B71]">Artisan sculpting, custom piping, color palette matching</div>
                    </td>
                    <td class="py-2.5 px-4 text-right font-bold text-[#2D231D]">
                      ETB {{ Number(quoteForm.artistry_price || (selectedRequest.quoted_price ? Math.round(selectedRequest.quoted_price * 0.3) : 0)).toLocaleString() }}
                    </td>
                  </tr>
                  <tr v-if="Number(quoteForm.topper_price) > 0 || (selectedRequest.quoted_price && !quoteForm.quoted_price)">
                    <td class="py-2.5 px-4">
                      <div class="font-bold text-[#2D231D]">Occasion Topper &amp; Decorative Elements</div>
                      <div class="text-[11px] text-[#8A7B71]">Premium celebration topper, gold leaf or sugar floral accents</div>
                    </td>
                    <td class="py-2.5 px-4 text-right font-bold text-[#2D231D]">
                      ETB {{ Number(quoteForm.topper_price || (selectedRequest.quoted_price ? Math.round(selectedRequest.quoted_price * 0.1) : 0)).toLocaleString() }}
                    </td>
                  </tr>
                </tbody>
                <tfoot class="bg-[#FAF7F2] border-t-2 border-[#E9E0D4]">
                  <tr>
                    <td class="py-3 px-4 font-black text-sm text-[#3D251E]">Total Quoted Price</td>
                    <td class="py-3 px-4 text-right font-black text-base text-[#DE1B54]">
                      ETB {{ Number(quoteForm.quoted_price || selectedRequest.quoted_price || 0).toLocaleString() }}
                    </td>
                  </tr>
                  <tr class="text-[11px]">
                    <td class="py-2 px-4 text-[#387A54] font-bold">
                      Advance Deposit Required to Confirm ({{ quoteForm.deposit_percentage || selectedRequest.deposit_required_percentage || 50 }}%)
                    </td>
                    <td class="py-2 px-4 text-right text-[#387A54] font-black">
                      ETB {{ Math.round((Number(quoteForm.quoted_price || selectedRequest.quoted_price || 0) * (Number(quoteForm.deposit_percentage || selectedRequest.deposit_required_percentage || 50))) / 100).toLocaleString() }}
                    </td>
                  </tr>
                  <tr class="text-[11px]">
                    <td class="py-2 px-4 text-[#7A6B60]">
                      Remaining Balance Due on Handover
                    </td>
                    <td class="py-2 px-4 text-right text-[#2D231D] font-bold">
                      ETB {{ Math.round(Number(quoteForm.quoted_price || selectedRequest.quoted_price || 0) - ((Number(quoteForm.quoted_price || selectedRequest.quoted_price || 0) * (Number(quoteForm.deposit_percentage || selectedRequest.deposit_required_percentage || 50))) / 100)).toLocaleString() }}
                    </td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

          <!-- Notes / Special Instructions -->
          <div v-if="quoteForm.quote_notes || selectedRequest.design_config?.official_quote?.quote_notes" class="p-3 bg-slate-50 border border-slate-200 dark:bg-slate-900/60 dark:border-slate-800 rounded-xl text-xs space-y-1">
            <span class="font-bold text-[#2B1810] dark:text-[#FAF4ED] block">Chef &amp; Baker Notes:</span>
            <p class="text-[#7A6B60] dark:text-[#A69284] leading-snug">{{ quoteForm.quote_notes || selectedRequest.design_config?.official_quote?.quote_notes }}</p>
          </div>

          <!-- Bakery Terms & Conditions -->
          <div class="text-[11px] text-[#7A6B60] space-y-1 pt-3 border-t border-[#E9E0D4]">
            <div class="font-bold text-[#3D251E]">Quotation Terms &amp; Policies:</div>
            <ul class="list-disc list-inside space-y-0.5">
              <li>This quotation is valid for 7 calendar days from issuance.</li>
              <li>A deposit of {{ quoteForm.deposit_percentage || 50 }}% is required to reserve the oven and pastry chef decorating calendar.</li>
              <li>Modifications to design or inscriptions must be requested at least 48 hours prior to the needed date.</li>
              <li>Free collection at branch or delivery via bakery temperature-controlled courier.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Zoom Preview Modal -->
    <div
      v-if="previewImage"
      class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 cursor-pointer"
      @click="previewImage = null"
    >
      <div class="relative max-w-xl w-full flex items-center justify-center" @click.stop>
        <img :src="previewImage" alt="Preview" class="max-w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl" />
        <button
          type="button"
          @click="previewImage = null"
          class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 text-black font-bold flex items-center justify-center shadow-lg cursor-pointer"
        ><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useDialogStore } from '../../stores/dialog';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import api from '../../api';

const router = useRouter();
const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const toast = useToastStore();
const dialog = useDialogStore();
const isBranchScoped = computed(() => true);
const userBranchId = computed(() => authStore.user?.branch_id || authStore.user?.branch?.branch_id);
const userBranchName = computed(() => authStore.user?.branch?.branch_name || 'My Branch');
const canQuote = computed(() => [
  'Branch Seller',
  'Branch Seller / Cashier',
  'Cashier',
  'Branch Staff'
].includes(authStore.user?.role));
const isManager = canQuote;

const branches = ref([]);
const selectedBranch = ref('all');
const selectedStatusFilter = ref('all');
const selectedDateFilter = ref('all');
const customStartDate = ref('');
const customEndDate = ref('');
const searchQuery = ref('');
const requests = ref([]);
const summary = ref({
  submitted: 0,
  quoted: 0,
  confirmed: 0,
  ready_this_week: 0,
});

const clearCustomDates = () => {
  customStartDate.value = '';
  customEndDate.value = '';
  selectedDateFilter.value = 'all';
  loadRequests();
};

const selectedRequest = ref(null);
const showQuotationModal = ref(false);
const quoteForm = ref({
  base_sponge_price: 0,
  artistry_price: 0,
  topper_price: 0,
  quoted_price: null,
  deposit_percentage: 50,
  quote_notes: '',
  valid_until: '',
});
const rejectionReason = ref('');
const successMsg = ref('');
const isProcessing = ref(false);
const previewImage = ref(null);

const getCustomerDisplayName = (req) => {
  if (!req) return 'Customer';
  return req.customer_name || req.user?.full_name || 'Customer';
};

const getCustomerPhone = (req) => {
  if (!req) return '';
  return req.customer_phone || req.user?.phone || '';
};

const recalculateTotalQuote = () => {
  const sponge = Number(quoteForm.value.base_sponge_price) || 0;
  const art = Number(quoteForm.value.artistry_price) || 0;
  const topper = Number(quoteForm.value.topper_price) || 0;
  quoteForm.value.quoted_price = sponge + art + topper;
};

const openQuoteSlipModal = () => {
  if (!selectedRequest.value) return;
  const oq = selectedRequest.value.design_config?.official_quote;
  if (oq) {
    quoteForm.value.base_sponge_price = oq.base_sponge_price || 0;
    quoteForm.value.artistry_price = oq.artistry_price || 0;
    quoteForm.value.topper_price = oq.topper_price || 0;
    quoteForm.value.quote_notes = oq.quote_notes || '';
    if (selectedRequest.value.quoted_price) {
      quoteForm.value.quoted_price = Number(selectedRequest.value.quoted_price);
    }
    if (selectedRequest.value.deposit_required_percentage) {
      quoteForm.value.deposit_percentage = Number(selectedRequest.value.deposit_required_percentage);
    }
  } else if (selectedRequest.value.quoted_price && (!quoteForm.value.base_sponge_price && !quoteForm.value.artistry_price)) {
    const qp = Number(selectedRequest.value.quoted_price);
    quoteForm.value.quoted_price = qp;
    quoteForm.value.base_sponge_price = Math.round(qp * 0.6);
    quoteForm.value.artistry_price = Math.round(qp * 0.3);
    quoteForm.value.topper_price = Math.round(qp * 0.1);
  }
  showQuotationModal.value = true;
};

const printQuotation = () => {
  const originalTitle = document.title;
  if (selectedRequest.value?.request_number) {
    document.title = `Kenean-Quotation-${selectedRequest.value.request_number}`;
  }
  window.print();
  setTimeout(() => {
    document.title = originalTitle;
  }, 1000);
};

const filteredRequests = computed(() => {
  return requests.value.filter((r) => {
    if (selectedStatusFilter.value !== 'all' && r.status !== selectedStatusFilter.value) {
      return false;
    }
    if (!searchQuery.value.trim()) return true;
    const q = searchQuery.value.toLowerCase();
    const num = (r.request_number || '').toLowerCase();
    const name = (r.customer_name || r.user?.full_name || '').toLowerCase();
    const phone = (r.customer_phone || r.user?.phone || '').toLowerCase();
    const flavor = (r.flavor || '').toLowerCase();
    return num.includes(q) || name.includes(q) || phone.includes(q) || flavor.includes(q);
  });
});

const {
  currentPage,
  perPage,
  perPageOptions,
  paginatedItems: paginatedRequests,
} = usePagination(filteredRequests, 10, {
  watchFilters: [selectedStatusFilter, searchQuery, selectedBranch],
});

const statusBadgeStyle = (status) => {
  switch (status) {
    case 'Submitted':
      return 'dash-badge-pending';
    case 'Quoted':
    case 'Preparing':
    case 'Ready':
      return 'dash-badge-preparing';
    case 'Confirmed':
    case 'Delivered':
    case 'Picked up':
      return 'dash-badge-delivered';
    case 'Rejected':
    case 'Cancelled':
      return 'dash-badge-danger';
    default:
      return 'dash-badge-neutral';
  }
};

const loadRequests = async () => {
  try {
    const params = {};
    if (isBranchScoped.value && userBranchId.value) {
      params.branch_id = userBranchId.value;
    } else if (selectedBranch.value !== 'all') {
      params.branch_id = selectedBranch.value;
    }
    if (selectedStatusFilter.value !== 'all') {
      params.status = selectedStatusFilter.value;
    }
    if (selectedDateFilter.value && selectedDateFilter.value !== 'all') {
      params.date = selectedDateFilter.value;
      if (selectedDateFilter.value === 'custom') {
        params.start_date = customStartDate.value;
        params.end_date = customEndDate.value;
      }
    }
    const res = await api.get('/admin/custom-cakes', { params });
    requests.value = res.data.requests || [];
    summary.value = res.data.summary || { submitted: 0, quoted: 0, confirmed: 0, ready_this_week: 0 };

    if (!selectedRequest.value && requests.value.length > 0) {
      selectRequest(requests.value[0]);
    } else if (selectedRequest.value) {
      const updated = requests.value.find((r) => r.request_id === selectedRequest.value.request_id) || requests.value[0] || null;
      if (updated) selectRequest(updated);
      else selectedRequest.value = null;
    }
  } catch (err) {
    console.error('Failed to load custom cakes', err);
  }
};

const selectRequest = (req) => {
  selectedRequest.value = req;
  const oq = req.design_config?.official_quote;
  const est = Number(req.design_config?.estimatedPrice || 0);
  if (oq) {
    quoteForm.value.base_sponge_price = oq.base_sponge_price || 0;
    quoteForm.value.artistry_price = oq.artistry_price || 0;
    quoteForm.value.topper_price = oq.topper_price || 0;
    quoteForm.value.quote_notes = oq.quote_notes || '';
    quoteForm.value.quoted_price = req.quoted_price ? Number(req.quoted_price) : null;
  } else if (req.quoted_price) {
    const qp = Number(req.quoted_price);
    quoteForm.value.base_sponge_price = Math.round(qp * 0.6);
    quoteForm.value.artistry_price = Math.round(qp * 0.3);
    quoteForm.value.topper_price = Math.round(qp * 0.1);
    quoteForm.value.quote_notes = '';
    quoteForm.value.quoted_price = qp;
  } else if (est > 0) {
    quoteForm.value.base_sponge_price = Math.round(est * 0.6);
    quoteForm.value.artistry_price = Math.round(est * 0.3);
    quoteForm.value.topper_price = Math.max(0, est - Math.round(est * 0.6) - Math.round(est * 0.3));
    quoteForm.value.quoted_price = est;
    quoteForm.value.quote_notes = '';
  } else {
    quoteForm.value.base_sponge_price = 0;
    quoteForm.value.artistry_price = 0;
    quoteForm.value.topper_price = 0;
    quoteForm.value.quoted_price = null;
    quoteForm.value.quote_notes = '';
  }
  quoteForm.value.deposit_percentage = req.deposit_required_percentage ? Number(req.deposit_required_percentage) : 50;
  rejectionReason.value = '';
};

const submitQuote = async () => {
  if (!selectedRequest.value || !quoteForm.value.quoted_price) return;
  isProcessing.value = true;
  try {
    const res = await api.patch(`/admin/custom-cakes/${selectedRequest.value.request_id}/quote`, {
      quoted_price: quoteForm.value.quoted_price,
      deposit_required_percentage: quoteForm.value.deposit_percentage,
      base_sponge_price: quoteForm.value.base_sponge_price || 0,
      artistry_price: quoteForm.value.artistry_price || 0,
      topper_price: quoteForm.value.topper_price || 0,
      quote_notes: quoteForm.value.quote_notes || '',
      valid_until: quoteForm.value.valid_until || null,
    });
    selectedRequest.value = res.data;
    successMsg.value = `Official quote sent to customer for #${selectedRequest.value.request_number}: ETB ${Number(quoteForm.value.quoted_price).toLocaleString()}`;
    toast.success(successMsg.value);
    await loadRequests();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to submit quote');
  } finally {
    isProcessing.value = false;
  }
};

const promptUpdateQuote = async () => {
  if (!selectedRequest.value) return;
  const newPrice = await dialog.prompt({
    title: 'Update Quotation Price',
    message: `Enter new quoted price (ETB) for #${selectedRequest.value.request_number}:`,
    defaultValue: selectedRequest.value.quoted_price || '',
    placeholder: 'Amount in ETB (e.g. 1500)',
  });
  if (!newPrice || isNaN(Number(newPrice))) return;

  isProcessing.value = true;
  try {
    const res = await api.patch(`/admin/custom-cakes/${selectedRequest.value.request_id}/quote`, {
      quoted_price: Number(newPrice),
      deposit_required_percentage: quoteForm.value.deposit_percentage,
    });
    selectedRequest.value = res.data;
    successMsg.value = `Updated quote to ETB ${Number(newPrice).toLocaleString()}`;
    toast.success(successMsg.value);
    await loadRequests();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to update quote');
  } finally {
    isProcessing.value = false;
  }
};

const updateStatus = async (newStatus) => {
  if (!selectedRequest.value) return;
  isProcessing.value = true;
  try {
    await api.patch(`/admin/custom-cakes/${selectedRequest.value.request_id}/status`, {
      status: newStatus,
    });
    successMsg.value = `Custom cake #${selectedRequest.value.request_number} marked as "${newStatus}"!`;
    toast.success(successMsg.value);
    await loadRequests();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to update status');
  } finally {
    isProcessing.value = false;
  }
};

const rejectRequest = async () => {
  if (!selectedRequest.value) return;
  const reason = rejectionReason.value || await dialog.prompt({
    title: 'Decline Custom Cake Request',
    message: `Enter reason for declining #${selectedRequest.value.request_number}:`,
    defaultValue: 'Cannot fulfill requested design on schedule',
    placeholder: 'Reason for declining...',
  });
  if (reason === null) return;

  isProcessing.value = true;
  try {
    await api.patch(`/admin/custom-cakes/${selectedRequest.value.request_id}/status`, {
      status: 'Rejected',
      rejection_reason: reason,
    });
    successMsg.value = `Request #${selectedRequest.value.request_number} declined.`;
    toast.info(successMsg.value);
    await loadRequests();
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to decline request');
  } finally {
    isProcessing.value = false;
  }
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(async () => {
  if (['Super Admin', 'Main Branch Manager', 'Branch Manager', 'Branch Admin'].includes(authStore.user?.role)) {
    toast.error('Custom cake orders belong exclusively to branch sellers.');
    router.replace('/admin/overview');
    return;
  }
  try {
    const bRes = await api.get('/branches');
    branches.value = bRes.data || [];
  } catch (e) {}
  await loadRequests();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('cake', () => loadRequests()),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadRequests();
    }
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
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
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  aside, header, nav, .print\:hidden, .no-print {
    display: none !important;
  }

  /* When printing quotation modal */
  .fixed.inset-0.z-50 {
    position: static !important;
    background: transparent !important;
    padding: 0 !important;
  }

  #quotation-print-area {
    display: block !important;
    width: 100% !important;
    max-width: 760px !important;
    margin: 0 auto !important;
    padding: 16px 20px !important;
    background: #ffffff !important;
    border: 1px solid #d4c8be !important;
    border-radius: 12px !important;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
  }
}
</style>
