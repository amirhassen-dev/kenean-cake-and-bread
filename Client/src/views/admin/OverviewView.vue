<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins pb-12">
    <!-- ======================================================== -->
    <!-- TOP HEADER: GREETING & BRANCH/DATE FILTERS               -->
    <!-- ======================================================== -->
    <div class="dash-card p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <div class="flex flex-wrap items-center gap-2.5">
          <h1 class="dash-title">
            {{ greetingText }}, <span class="text-[#DE1B54]">{{ currentUserName }}</span>
          </h1>
          <span
            v-if="data.is_branch_view && data.branch"
            class="dash-badge-delivered"
          >
            {{ data.branch.is_shopping_enabled !== false ? 'Storefront Online' : 'Storefront Paused' }}
          </span>
        </div>
        <p class="dash-subtitle mt-1">
          {{ data.is_branch_view
            ? `Real-time Dessie operations snapshot for ${data.branch?.branch_name || 'your branch'}.`
            : 'Consolidated real-time overview across all Kenean Cake & Bread branches in Dessie.' }}
        </p>
      </div>

      <!-- Filter Controls -->
      <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <!-- Branch Selector (Super Admin) -->
        <div v-if="!data.is_branch_view && branches && branches.length > 0">
          <select
            v-model="selectedBranch"
            @change="loadOverview"
            class="dash-select py-2 pr-8 text-sm font-semibold"
          >
            <option value="all">All Dessie Branches</option>
            <option v-for="b in branches" :key="b.branch_id" :value="b.branch_id">
              {{ b.branch_name }}
            </option>
          </select>
        </div>

        <!-- Date Selector Pill -->
        <div class="relative">
          <button
            type="button"
            @click="triggerDatePicker"
            class="dash-btn-secondary py-2 px-4 text-sm"
            title="Filter by date"
          >
            <svg class="w-4 h-4 text-[#786B60] dark:text-[#B8A597]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="font-semibold">{{ displayDateLabel }}</span>
            <svg class="w-4 h-4 text-[#94867A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <input
            ref="dateInputRef"
            type="date"
            v-model="selectedDate"
            @change="loadOverview"
            class="sr-only"
          />
        </div>

        <button
          v-if="selectedDate"
          @click="clearDate"
          class="text-sm text-[#DE1B54] hover:underline px-2 py-1 font-bold cursor-pointer"
        >
          Reset
        </button>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- INCOMING DISPATCH ALERT BANNER (Outlet Branch Managers)  -->
    <!-- ======================================================== -->
    <div
      v-if="data.is_branch_view && (data.incoming_transfers || 0) > 0"
      class="rounded-2xl bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#D9C4AF] dark:border-[#4A3124] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs"
    >
      <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-xl bg-[#29231F] dark:bg-[#160E09] text-[#FAF4ED] flex items-center justify-center shrink-0">
          <SvgIcon name="truck" class="w-5 h-5" />
        </div>
        <div>
          <div class="text-sm sm:text-base font-bold text-[#29231F] dark:text-[#FAF4ED]">
            Incoming Stock Dispatch from Main Branch — Dessie Piazza
          </div>
          <p class="text-sm text-[#553B2D] dark:text-[#D7C6B8]">
            {{ data.incoming_transfers }} active shipment{{ data.incoming_transfers > 1 ? 's' : '' }} ({{ data.incoming_units || 0 }} units) awaiting count &amp; receiving confirmation.
          </p>
        </div>
      </div>
      <router-link
        to="/admin/distribution"
        class="dash-btn-primary shrink-0"
      >
        <span>Confirm Receiving</span>
        <span>&rarr;</span>
      </router-link>
    </div>

    <!-- ======================================================== -->
    <!-- 1. TOP 4 ROLE-AWARE KPI CARDS (100% Real DB Metrics)     -->
    <!-- ======================================================== -->
    <div v-if="!data.is_branch_view" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
      <!-- 1. Today's Orders -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Today's Orders</span>
          <div class="w-10 h-10 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] dark:text-[#FDB4C6] border border-[#F5C6D4] dark:border-[#7A1F39] flex items-center justify-center">
            <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">{{ data.orders_today ?? 0 }}</div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            {{ data.orders_trend || '0 vs yesterday' }}
          </div>
        </div>
      </div>

      <!-- 2. Today's Revenue -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Today's Revenue</span>
          <div class="w-10 h-10 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] border border-[#DFD1C0] dark:border-[#4A3124] flex items-center justify-center">
            <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">
            ETB {{ Number(data.revenue_today ?? 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
          </div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            {{ data.revenue_trend || '0 vs yesterday' }}
          </div>
        </div>
      </div>

      <!-- 3. Active Dessie Branches -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Active Branches</span>
          <div class="w-10 h-10 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] text-[#387A54] dark:text-[#8FD4AC] border border-[#C5DFCF] dark:border-[#254D34] flex items-center justify-center">
            <SvgIcon name="store" class="w-5 h-5" />
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">{{ data.active_branches ?? 0 }} <span class="text-base font-sans font-semibold text-[#786B60]">Outlets</span></div>
          <div class="text-sm font-semibold text-[#387A54] dark:text-[#8FD4AC] mt-1.5">
            {{ onlineBranchesCount }} accepting online orders
          </div>
        </div>
      </div>

      <!-- 4. Stock in Transit -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Stock in Transit</span>
          <div class="w-10 h-10 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] border border-[#DFD1C0] dark:border-[#4A3124] flex items-center justify-center">
            <SvgIcon name="truck" class="w-5 h-5" />
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">{{ data.units_in_transit ?? 0 }} <span class="text-base font-sans font-semibold text-[#786B60]">Units</span></div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            Active inter-branch dispatches
          </div>
        </div>
      </div>
    </div>

    <!-- Branch Manager Top 4 KPI Cards -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
      <!-- 1. Branch Revenue Today -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Branch Revenue Today</span>
          <div class="w-10 h-10 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] border border-[#DFD1C0] dark:border-[#4A3124] flex items-center justify-center">
            <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">
            ETB {{ Number(data.revenue_today ?? 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
          </div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            {{ data.revenue_trend || '0 vs yesterday' }}
          </div>
        </div>
      </div>

      <!-- 2. Pending Seller Shift Reports -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Pending Shift Reports</span>
          <div class="w-10 h-10 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] dark:text-[#FDB4C6] border border-[#F5C6D4] dark:border-[#7A1F39] flex items-center justify-center">
            <SvgIcon name="clipboard-check" class="w-5 h-5" />
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">
            {{ data.pending_seller_reports_count ?? 0 }} <span class="text-base font-sans font-semibold text-[#786B60]">To Verify</span>
          </div>
          <router-link to="/admin/manager-reports" class="inline-block text-sm font-bold text-[#DE1B54] hover:underline mt-1.5">
            Open Review Queue &rarr;
          </router-link>
        </div>
      </div>

      <!-- 3. Low Stock Items -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Low Stock Items</span>
          <div class="w-10 h-10 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] dark:text-[#FDB4C6] border border-[#F5C6D4] dark:border-[#7A1F39] flex items-center justify-center">
            <SvgIcon name="package" class="w-5 h-5" />
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">{{ data.stock_summary?.low_stock_items ?? 0 }}</div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            {{ data.stock_summary?.sold_out ?? 0 }} currently sold out
          </div>
        </div>
      </div>

      <!-- 4. Available Units On Hand -->
      <div class="dash-card dash-card-hover p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <span class="dash-label">Available Stock</span>
          <div class="w-10 h-10 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] text-[#387A54] dark:text-[#8FD4AC] border border-[#C5DFCF] dark:border-[#254D34] flex items-center justify-center">
            <SvgIcon name="check" class="w-5 h-5" />
          </div>
        </div>
        <div class="mt-3">
          <div class="dash-metric">{{ (data.stock_summary?.available ?? 0).toLocaleString() }} <span class="text-base font-sans font-semibold text-[#786B60]">Units</span></div>
          <div class="text-sm font-semibold text-[#786B60] dark:text-[#B8A597] mt-1.5">
            {{ (data.stock_summary?.units_on_hand ?? 0).toLocaleString() }} total on hand ({{ data.stock_summary?.reserved ?? 0 }} reserved)
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- 2. MIDDLE 12-COLUMN BENTO ROW (ZERO DEAD COLUMNS)        -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
      <!-- Card 1 (Col span 4): Super Admin -> Sales by Dessie Branch | Manager -> Branch Operations -->
      <div v-if="!data.is_branch_view" class="lg:col-span-4 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="dash-section-title">Sales by Dessie Branch</h2>
            <span class="dash-badge-neutral">This Week</span>
          </div>

          <div v-if="!salesByBranchList.length" class="py-8 text-center text-sm text-[#786B60]">
            No branch sales recorded this week.
          </div>

          <div v-else class="space-y-4">
            <div v-for="br in salesByBranchList" :key="br.branch_id" class="space-y-1.5">
              <div class="flex items-center justify-between text-sm">
                <span class="font-bold text-[#29231F] dark:text-[#FAF4ED] truncate pr-2">{{ br.branch }}</span>
                <span class="font-mono font-bold text-[#553B2D] dark:text-[#E8D8C4] shrink-0">
                  ETB {{ Number(br.total || 0).toLocaleString() }}
                </span>
              </div>
              <!-- Two restrained bars: Berry = Cakes, Cocoa = Bread/Pastries -->
              <div class="space-y-1">
                <div class="w-full h-2.5 bg-[#F8F3EA] dark:bg-[#251610] rounded-full overflow-hidden">
                  <div
                    class="h-full bg-[#DE1B54] rounded-full transition-all duration-500"
                    :style="{ width: `${maxBranchSale > 0 ? Math.max(br.cakes > 0 ? 4 : 0, Math.round((br.cakes / maxBranchSale) * 100)) : 0}%` }"
                    :title="`Cakes: ETB ${Number(br.cakes).toLocaleString()}`"
                  ></div>
                </div>
                <div class="w-full h-2.5 bg-[#F8F3EA] dark:bg-[#251610] rounded-full overflow-hidden">
                  <div
                    class="h-full bg-[#553B2D] dark:bg-[#A87552] rounded-full transition-all duration-500"
                    :style="{ width: `${maxBranchSale > 0 ? Math.max(br.bread > 0 ? 4 : 0, Math.round((br.bread / maxBranchSale) * 100)) : 0}%` }"
                    :title="`Bread & Pastries: ETB ${Number(br.bread).toLocaleString()}`"
                  ></div>
                </div>
              </div>
            </div>

            <!-- Minimal Legend -->
            <div class="flex items-center gap-5 pt-2 border-t border-[#E6DED3] dark:border-[#352117] text-sm font-semibold text-[#786B60] dark:text-[#B8A597]">
              <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-xs bg-[#DE1B54]"></span>Cakes</span>
              <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-xs bg-[#553B2D] dark:bg-[#A87552]"></span>Bread &amp; Pastries</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Manager Card 1 (Col span 4): Branch Operations Queue -->
      <div v-else class="lg:col-span-4 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="dash-section-title">Branch Operations</h2>
            <router-link to="/admin/manager-reports" class="text-sm font-bold text-[#DE1B54] hover:underline">
              Reports &rarr;
            </router-link>
          </div>

          <div class="space-y-3.5">
            <router-link
              to="/admin/manager-reports"
              class="flex items-center justify-between p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA] dark:hover:bg-[#251610] transition"
            >
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] flex items-center justify-center shrink-0">
                  <SvgIcon name="clipboard-check" class="w-5 h-5" />
                </div>
                <div>
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED]">Seller Shift Reports</div>
                  <div class="text-sm text-[#786B60] dark:text-[#B8A597]">{{ data.pending_seller_reports_count ?? 0 }} awaiting verification</div>
                </div>
              </div>
              <span class="text-sm font-bold text-[#DE1B54]">Review</span>
            </router-link>

            <router-link
              to="/admin/inventory"
              class="flex items-center justify-between p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA] dark:hover:bg-[#251610] transition"
            >
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] flex items-center justify-center shrink-0">
                  <SvgIcon name="package" class="w-5 h-5" />
                </div>
                <div>
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED]">Inventory Health</div>
                  <div class="text-sm text-[#786B60] dark:text-[#B8A597]">{{ inventoryAlertsList.length }} low-stock alert(s)</div>
                </div>
              </div>
              <span class="text-sm font-bold text-[#553B2D] dark:text-[#E8D8C4]">Inspect</span>
            </router-link>

            <router-link
              to="/admin/users"
              class="flex items-center justify-between p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA] dark:hover:bg-[#251610] transition"
            >
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] text-[#387A54] dark:text-[#8FD4AC] flex items-center justify-center shrink-0">
                  <SvgIcon name="users" class="w-5 h-5" />
                </div>
                <div>
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED]">Branch Staff Team</div>
                  <div class="text-sm text-[#786B60] dark:text-[#B8A597]">Cashiers, schedules &amp; roles</div>
                </div>
              </div>
              <span class="text-sm font-bold text-[#387A54] dark:text-[#8FD4AC]">View</span>
            </router-link>
          </div>
        </div>
      </div>

      <!-- Card 2 (Col span 4): Best-Selling Pastries (Real Order Items) -->
      <div class="lg:col-span-4 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="dash-section-title">Best-Selling Pastries</h2>
            <router-link v-if="canAccessProducts" to="/admin/products" class="text-sm font-semibold text-[#786B60] hover:text-[#DE1B54] transition">
              Catalog &rarr;
            </router-link>
          </div>

          <div v-if="bestSellingList.length === 0" class="py-10 text-center text-sm text-[#786B60] space-y-2">
            <SvgIcon name="croissant" class="w-7 h-7 text-[#A87552] mx-auto" />
            <p>No pastry orders completed yet.</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="item in bestSellingList"
              :key="item.rank"
              class="flex items-center justify-between p-2 rounded-xl hover:bg-[#F8F3EA] dark:hover:bg-[#251610] transition"
            >
              <div class="flex items-center space-x-3 min-w-0">
                <span class="text-sm font-bold text-[#A87552] w-5 text-center shrink-0">#{{ item.rank }}</span>
                <div class="w-11 h-11 rounded-xl overflow-hidden bg-[#F8F3EA] dark:bg-[#2A1B13] shrink-0 border border-[#E6DED3] dark:border-[#352117] flex items-center justify-center">
                  <img
                    v-if="item.image_url"
                    :src="item.image_url"
                    :alt="item.name"
                    class="w-full h-full object-cover"
                    loading="lazy"
                  />
                  <SvgIcon v-else name="cake" class="w-5 h-5 text-[#DE1B54]" />
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED] truncate">{{ item.name }}</div>
                  <div class="text-sm text-[#786B60] dark:text-[#B8A597]">{{ item.sold_count }} sold</div>
                </div>
              </div>
              <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED] shrink-0 font-mono pl-2">
                ETB {{ Number(item.revenue).toLocaleString() }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 (Col span 4): REAL Weekly Revenue Trend Chart (Mon–Sun) -->
      <div class="lg:col-span-4 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <h2 class="dash-section-title">Weekly Revenue Trend</h2>
            <span class="dash-badge-neutral">Mon – Sun</span>
          </div>

          <div class="mb-4">
            <div class="dash-metric">
              ETB {{ Number(data.revenue_overview?.total_revenue ?? 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
            </div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597] flex flex-wrap items-center gap-x-2 mt-1">
              <span>This week total</span>
              <span>&bull;</span>
              <span
                class="font-semibold"
                :class="revenueTrendPositive ? 'text-[#387A54] dark:text-[#8FD4AC]' : 'text-[#553B2D] dark:text-[#E8D8C4]'"
              >
                {{ data.revenue_overview?.trend_percentage || 'No sales this week' }}
              </span>
            </div>
          </div>

          <!-- Interactive Real Data SVG Area Chart (Zero Static Fake Bezier) -->
          <div class="relative w-full">
            <div class="flex items-stretch gap-2">
              <!-- Y-axis Dynamic Birr Ticks -->
              <div class="flex flex-col justify-between text-xs font-mono text-[#786B60] dark:text-[#B8A597] py-1 shrink-0 text-right min-w-[54px]">
                <span>{{ formatCompactETB(revenueChart.maxVal) }}</span>
                <span>{{ formatCompactETB(revenueChart.midVal) }}</span>
                <span>0</span>
              </div>

              <div class="flex-1">
                <svg class="w-full h-36 overflow-visible" viewBox="0 0 280 110" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="revGradientClient" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#DE1B54" stop-opacity="0.22" />
                      <stop offset="100%" stop-color="#DE1B54" stop-opacity="0.01" />
                    </linearGradient>
                  </defs>

                  <line x1="0" y1="15" x2="280" y2="15" stroke="currentColor" class="text-[#E6DED3] dark:text-[#352117]" stroke-dasharray="3,3" />
                  <line x1="0" y1="55" x2="280" y2="55" stroke="currentColor" class="text-[#E6DED3] dark:text-[#352117]" stroke-dasharray="3,3" />
                  <line x1="0" y1="95" x2="280" y2="95" stroke="currentColor" class="text-[#E6DED3] dark:text-[#352117]" />

                  <path v-if="revenueChart.areaPath" :d="revenueChart.areaPath" fill="url(#revGradientClient)" />
                  <path
                    v-if="revenueChart.linePath"
                    :d="revenueChart.linePath"
                    stroke="#DE1B54"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    fill="none"
                  />

                  <g v-for="(pt, idx) in revenueChart.coords" :key="idx">
                    <circle
                      :cx="pt.x"
                      :cy="pt.y"
                      :r="hoveredChartIdx === idx ? 5.5 : 3.8"
                      :fill="pt.revenue > 0 ? '#DE1B54' : '#A87552'"
                      stroke="#FFFFFF"
                      stroke-width="2"
                      class="cursor-pointer transition-all"
                      @mouseenter="hoveredChartIdx = idx"
                      @mouseleave="hoveredChartIdx = null"
                    >
                      <title>{{ pt.day }} ({{ pt.date }}): ETB {{ Number(pt.revenue).toLocaleString() }}</title>
                    </circle>
                  </g>
                </svg>

                <!-- X-axis Day Labels -->
                <div class="flex justify-between text-xs font-semibold text-[#786B60] dark:text-[#B8A597] px-1 mt-1.5 font-mono">
                  <span v-for="(pt, idx) in revenueChart.coords" :key="idx">{{ pt.day }}</span>
                </div>
              </div>
            </div>

            <div class="mt-2 min-h-[22px] text-sm font-medium text-[#553B2D] dark:text-[#DFC7B2] text-right">
              <span v-if="hoveredChartPoint">
                {{ hoveredChartPoint.day }} ({{ hoveredChartPoint.date }}): <strong>ETB {{ Number(hoveredChartPoint.revenue).toLocaleString() }}</strong>
              </span>
              <span v-else class="text-[#94867A]">Hover any day point to inspect daily ETB</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. OPERATIONAL ROW: SUPER ADMIN vs BRANCH MANAGER         -->
    <!-- ======================================================== -->
    <div v-if="!data.is_branch_view" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
      <!-- Super Admin Left: Live Needs Attention Feed -->
      <div class="lg:col-span-4 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="dash-section-title">Needs Attention</h2>
            <span class="dash-badge-danger" v-if="needsAttentionList.length > 0">
              {{ needsAttentionList.length }} Active
            </span>
          </div>

          <div v-if="needsAttentionList.length === 0" class="p-6 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] border border-[#C5DFCF] dark:border-[#254D34] text-center space-y-2">
            <SvgIcon name="check" class="w-6 h-6 text-[#387A54] mx-auto" />
            <div class="text-sm font-bold text-[#2C6343] dark:text-[#8FD4AC]">All 5 Dessie outlets clear</div>
            <p class="text-sm text-[#786B60] dark:text-[#B8A597]">No disputed transfers or urgent stock alerts right now.</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="(item, idx) in needsAttentionList"
              :key="idx"
              class="p-3.5 rounded-xl border border-[#E6DED3] dark:border-[#352117] bg-[#F8F3EA]/65 dark:bg-[#160E09] flex items-start justify-between gap-3"
            >
              <div class="flex items-start gap-2.5 min-w-0">
                <span
                  class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0"
                  :class="item.type === 'disputed' || item.type === 'low_stock' ? 'bg-[#DE1B54]' : 'bg-[#A87552]'"
                ></span>
                <p class="text-sm text-[#29231F] dark:text-[#FAF4ED] leading-snug">{{ item.text }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Super Admin Right: Dessie Branches Performance Table -->
      <div class="lg:col-span-8 dash-card p-5 sm:p-6 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
          <div>
            <h2 class="dash-section-title">Dessie Branches Performance</h2>
            <p class="dash-subtitle mt-0.5">Live staff count, orders, revenue, stock health, and storefront status.</p>
          </div>
          <router-link to="/admin/branches" class="dash-btn-secondary py-1.5 px-3.5 text-sm">
            Manage Branches &rarr;
          </router-link>
        </div>

        <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
          <table class="dash-table">
            <thead>
              <tr>
                <th class="dash-th">Branch</th>
                <th class="dash-th">Manager</th>
                <th class="dash-th text-center">Staff</th>
                <th class="dash-th text-center">Orders</th>
                <th class="dash-th text-right">Revenue (ETB)</th>
                <th class="dash-th text-center">Stock Health</th>
                <th class="dash-th text-right">Storefront</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="!data.branches_today || data.branches_today.length === 0">
                <td colspan="7" class="dash-td text-center py-8 text-[#786B60]">
                  No active branches registered yet.
                </td>
              </tr>
              <tr v-for="bt in data.branches_today" :key="bt.branch_id" class="dash-tr">
                <td class="dash-td font-bold">
                  {{ bt.branch_name }}
                  <span class="block text-xs font-normal text-[#786B60] font-mono mt-0.5">{{ bt.branch_code }}</span>
                </td>
                <td class="dash-td">{{ bt.manager_name }}</td>
                <td class="dash-td text-center font-bold">{{ bt.staff_count }}</td>
                <td class="dash-td text-center font-bold font-mono">{{ bt.orders }}</td>
                <td class="dash-td text-right font-bold font-mono">ETB {{ Number(bt.revenue).toLocaleString() }}</td>
                <td class="dash-td text-center">
                  <span :class="bt.stock_health === 'Healthy' ? 'dash-badge-delivered' : 'dash-badge-danger'">
                    {{ bt.stock_health }}
                  </span>
                </td>
                <td class="dash-td text-right">
                  <span :class="bt.is_shopping_enabled ? 'dash-badge-delivered' : 'dash-badge-neutral'">
                    {{ bt.is_shopping_enabled ? 'Online' : 'Paused' }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Branch Manager Operational Row: Shift Reports Verification + Inventory Alerts -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
      <!-- Seller Daily Shift Reports Table -->
      <div class="lg:col-span-7 dash-card p-5 sm:p-6 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
          <div>
            <h2 class="dash-section-title">Seller Shift Reports Verification</h2>
            <p class="dash-subtitle mt-0.5">Daily cashier reports submitted for your branch manager verification.</p>
          </div>
          <router-link to="/admin/manager-reports" class="dash-btn-primary py-1.5 px-3.5 text-sm">
            Verify Queue &rarr;
          </router-link>
        </div>

        <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
          <table class="dash-table">
            <thead>
              <tr>
                <th class="dash-th">Report Ref</th>
                <th class="dash-th">Cashier</th>
                <th class="dash-th">Date</th>
                <th class="dash-th text-right">Revenue</th>
                <th class="dash-th text-center">Status</th>
                <th class="dash-th text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="!recentSellerReports.length">
                <td colspan="6" class="dash-td text-center py-8 text-[#786B60]">
                  No seller shift reports submitted yet for this branch.
                </td>
              </tr>
              <tr v-for="rep in recentSellerReports" :key="rep.id" class="dash-tr">
                <td class="dash-td font-mono font-bold">{{ rep.report_reference }}</td>
                <td class="dash-td font-semibold">{{ rep.seller_name }}</td>
                <td class="dash-td text-[#786B60]">{{ rep.report_date }}</td>
                <td class="dash-td text-right font-mono font-bold">
                  ETB {{ Number(rep.combined_daily_revenue || 0).toLocaleString() }}
                </td>
                <td class="dash-td text-center">
                  <span
                    :class="{
                      'dash-badge-delivered': rep.status === 'Approved',
                      'dash-badge-danger': ['Returned', 'Returned for Correction', 'Rejected'].includes(rep.status),
                      'dash-badge-preparing': rep.status === 'Pending Verification' || rep.status === 'Submitted',
                      'dash-badge-neutral': rep.status === 'Draft'
                    }"
                  >
                    {{ rep.status }}
                  </span>
                </td>
                <td class="dash-td text-right">
                  <router-link to="/admin/manager-reports" class="text-sm font-bold text-[#DE1B54] hover:underline">
                    Inspect &rarr;
                  </router-link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Branch Inventory Alerts -->
      <div class="lg:col-span-5 dash-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="dash-section-title">Branch Inventory Alerts</h2>
            <router-link to="/admin/inventory" class="text-sm font-semibold text-[#786B60] hover:text-[#DE1B54]">
              Manage Stock &rarr;
            </router-link>
          </div>

          <div v-if="inventoryAlertsList.length === 0" class="p-6 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] border border-[#C5DFCF] dark:border-[#254D34] text-center space-y-2">
            <SvgIcon name="check" class="w-6 h-6 text-[#387A54] mx-auto" />
            <div class="text-sm font-bold text-[#2C6343] dark:text-[#8FD4AC]">All stocked items healthy</div>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="(inv, idx) in inventoryAlertsList"
              :key="idx"
              class="flex items-center justify-between p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA] dark:hover:bg-[#251610] transition"
            >
              <div class="flex items-center space-x-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-[#F8F3EA] dark:bg-[#2A1B13] border border-[#E6DED3] dark:border-[#352117] flex items-center justify-center shrink-0">
                  <SvgIcon :name="inv.icon || 'package'" class="w-5 h-5 text-[#DE1B54]" />
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED] truncate">{{ inv.name }}</div>
                  <div class="flex items-center space-x-2 mt-1">
                    <span :class="inv.status === 'Out of stock' ? 'dash-badge-danger' : 'dash-badge-pending'">
                      {{ inv.status }}
                    </span>
                    <span class="text-sm text-[#786B60] dark:text-[#B8A597]">{{ inv.remaining }}</span>
                  </div>
                </div>
              </div>

              <router-link
                v-if="canAccessTransfers"
                to="/admin/transfers/new"
                class="dash-btn-secondary py-1.5 px-3 text-sm shrink-0"
              >
                Dispatch
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- 4. BOTTOM INSIGHTS: CUSTOM CAKE PIPELINE (SUPER ADMIN)   -->
    <!--    OR MONTHLY SETTLEMENT SPLIT (BRANCH MANAGER)          -->
    <!-- ======================================================== -->
    <div v-if="!data.is_branch_view" class="space-y-5">
      <!-- Custom Cake Orders Summary (Visible cleanly to Super Admin) -->
      <div class="dash-card p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6DED3] dark:border-[#352117] pb-3.5">
          <div class="flex items-center space-x-3">
            <SvgIcon name="cake" class="w-6 h-6 text-[#DE1B54]" />
            <div>
              <h2 class="dash-section-title">Custom Cake Orders Pipeline</h2>
              <p class="dash-subtitle mt-0.5">Live celebration cake counts across all 5 Dessie branches.</p>
            </div>
          </div>
          <router-link to="/admin/reports" class="dash-btn-secondary py-1.5 px-3.5 text-sm self-start sm:self-auto">
            Consolidated Reports &rarr;
          </router-link>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-1 text-center">
          <div class="p-3.5 bg-[#F8F3EA] dark:bg-[#21140E] border border-[#E6DED3] dark:border-[#352117] rounded-xl">
            <div class="dash-label">1. Submitted</div>
            <div class="dash-metric my-1">{{ data.custom_cakes_summary?.submitted || 0 }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597]">Awaiting Quote</div>
          </div>
          <div class="p-3.5 bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#DFD1C0] dark:border-[#4A3124] rounded-xl">
            <div class="dash-label">2. Quoted</div>
            <div class="dash-metric my-1">{{ data.custom_cakes_summary?.quoted || 0 }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597]">Pending Deposit</div>
          </div>
          <div class="p-3.5 bg-[#FDF2F5] dark:bg-[#3D1220] border border-[#F5C6D4] dark:border-[#7A1F39] rounded-xl">
            <div class="text-xs font-bold uppercase tracking-wider text-[#DE1B54] dark:text-[#FDB4C6]">3. Confirmed</div>
            <div class="dash-metric my-1">{{ data.custom_cakes_summary?.confirmed || 0 }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597]">In Baking</div>
          </div>
          <div class="p-3.5 bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#DFD1C0] dark:border-[#4A3124] rounded-xl">
            <div class="dash-label">4. Ready</div>
            <div class="dash-metric my-1">{{ data.custom_cakes_summary?.ready || 0 }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597]">At Branch Counter</div>
          </div>
          <div class="p-3.5 bg-[#EEF6F1] dark:bg-[#13281C] border border-[#C5DFCF] dark:border-[#254D34] rounded-xl">
            <div class="text-xs font-bold uppercase tracking-wider text-[#387A54] dark:text-[#8FD4AC]">5. Delivered</div>
            <div class="dash-metric my-1">{{ data.custom_cakes_summary?.delivered || 0 }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597]">Completed</div>
          </div>
        </div>
      </div>

      <!-- Staff Reports & Price Updates Row -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="dash-card p-5 sm:p-6">
          <h3 class="dash-section-title mb-3">Recent Staff &amp; Manager Notes</h3>
          <div v-if="!submittedReportsList.length" class="py-6 text-center text-sm text-[#786B60]">
            No staff operational reports submitted yet.
          </div>
          <div v-else class="space-y-2.5">
            <div
              v-for="rep in submittedReportsList.slice(0, 4)"
              :key="rep.report_id"
              @click="activeReport = rep"
              class="p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA] dark:hover:bg-[#251610] flex items-center justify-between gap-3 cursor-pointer transition"
            >
              <div class="min-w-0">
                <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED] truncate">{{ rep.title }}</div>
                <div class="text-sm text-[#786B60] dark:text-[#B8A597] truncate">{{ rep.branch_name }} &middot; {{ rep.author_name }} &middot; {{ rep.date }}</div>
              </div>
              <span class="dash-badge-neutral shrink-0">{{ rep.status }}</span>
            </div>
          </div>
        </div>

        <div class="dash-card p-5 sm:p-6">
          <div class="flex items-center justify-between mb-3">
            <h3 class="dash-section-title">Recent Branch Price Updates</h3>
            <router-link to="/admin/audit-logs" class="text-sm font-semibold text-[#DE1B54] hover:underline">
              Audit Log &rarr;
            </router-link>
          </div>
          <div v-if="!recentPriceChangesList.length" class="py-6 text-center text-sm text-[#786B60]">
            No independent branch price edits logged recently.
          </div>
          <div v-else class="space-y-2.5">
            <div
              v-for="chg in recentPriceChangesList.slice(0, 4)"
              :key="chg.log_id"
              class="p-3 rounded-xl border border-[#E6DED3] dark:border-[#352117] flex items-center justify-between gap-3"
            >
              <div class="min-w-0">
                <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF4ED] truncate">{{ chg.record }}</div>
                <div class="text-sm text-[#786B60] dark:text-[#B8A597]">By {{ chg.author }} &middot; {{ chg.time }}</div>
              </div>
              <div class="text-sm font-mono font-bold text-[#DE1B54] shrink-0">
                {{ chg.old_value }} &rarr; {{ chg.new_value }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Branch Manager Bottom Row: Monthly Payment Channel Settlement Breakdown -->
    <div v-else class="dash-card p-5 sm:p-6 space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h2 class="dash-section-title">Monthly Branch Collections by Payment Channel</h2>
          <p class="dash-subtitle mt-0.5">Live Cash, Telebirr, and CBE Birr breakdown for this month.</p>
        </div>
        <div class="text-base sm:text-lg font-mono font-bold text-[#29231F] dark:text-[#FAF4ED]">
          Total: ETB {{ Number(paymentMix.total || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
        </div>
      </div>

      <div v-if="(paymentMix.total || 0) <= 0" class="py-4 text-center text-sm text-[#786B60]">
        No branch collections recorded yet this month.
      </div>

      <div v-else class="space-y-3">
        <!-- Segmented 3-Color Proportional Bar (Caramel = Cash, Berry = Telebirr, Espresso = CBE Birr) -->
        <div class="w-full h-4 rounded-full overflow-hidden flex bg-[#F8F3EA] dark:bg-[#251610] border border-[#E6DED3] dark:border-[#352117]">
          <div
            v-if="paymentMixPct.cash > 0"
            class="h-full bg-[#A87552] transition-all duration-500"
            :style="{ width: `${paymentMixPct.cash}%` }"
          ></div>
          <div
            v-if="paymentMixPct.telebirr > 0"
            class="h-full bg-[#DE1B54] transition-all duration-500"
            :style="{ width: `${paymentMixPct.telebirr}%` }"
          ></div>
          <div
            v-if="paymentMixPct.cbe > 0"
            class="h-full bg-[#29231F] dark:bg-[#FAF4ED] transition-all duration-500"
            :style="{ width: `${paymentMixPct.cbe}%` }"
          ></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
          <div class="flex items-center justify-between p-3 rounded-xl bg-[#F8F3EA] dark:bg-[#21140E] border border-[#E6DED3] dark:border-[#352117]">
            <span class="inline-flex items-center gap-2 font-semibold text-[#553B2D] dark:text-[#DFC7B2]">
              <span class="w-3 h-3 rounded-full bg-[#A87552]"></span>Cash Counter
            </span>
            <span class="font-mono font-bold">ETB {{ Number(paymentMix.cash || 0).toLocaleString() }} ({{ paymentMixPct.cash }}%)</span>
          </div>
          <div class="flex items-center justify-between p-3 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] border border-[#F5C6D4] dark:border-[#7A1F39]">
            <span class="inline-flex items-center gap-2 font-semibold text-[#DE1B54] dark:text-[#FDB4C6]">
              <span class="w-3 h-3 rounded-full bg-[#DE1B54]"></span>Telebirr
            </span>
            <span class="font-mono font-bold">ETB {{ Number(paymentMix.telebirr || 0).toLocaleString() }} ({{ paymentMixPct.telebirr }}%)</span>
          </div>
          <div class="flex items-center justify-between p-3 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] border border-[#DFD1C0] dark:border-[#4A3124]">
            <span class="inline-flex items-center gap-2 font-semibold text-[#29231F] dark:text-[#FAF4ED]">
              <span class="w-3 h-3 rounded-full bg-[#29231F] dark:bg-[#FAF4ED]"></span>CBE Birr
            </span>
            <span class="font-mono font-bold">ETB {{ Number(paymentMix.cbe || 0).toLocaleString() }} ({{ paymentMixPct.cbe }}%)</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Review Modal for Staff Reports (Preserved Functionality) -->
    <div
      v-if="activeReport"
      class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-[#1C120C] rounded-2xl max-w-lg w-full p-6 space-y-4 border border-[#E6DED3] dark:border-[#352117] shadow-xl">
        <div class="flex items-center justify-between border-b border-[#E6DED3] dark:border-[#352117] pb-3">
          <h3 class="dash-section-title">{{ activeReport.title }}</h3>
          <button @click="activeReport = null" class="text-[#786B60] hover:text-[#29231F] dark:hover:text-white cursor-pointer"><SvgIcon name="x" class="w-4 h-4" /></button>
        </div>
        <div class="space-y-3 text-sm text-[#4A3A30] dark:text-[#DDD1C9]">
          <div class="grid grid-cols-2 gap-3 bg-[#F8F3EA] dark:bg-[#21140E] p-3.5 rounded-xl border border-[#E6DED3] dark:border-[#352117]">
            <div><span class="text-[#786B60] block text-xs">Branch:</span> <span class="font-bold">{{ activeReport.branch_name }}</span></div>
            <div><span class="text-[#786B60] block text-xs">Author:</span> <span class="font-bold">{{ activeReport.author_name }}</span></div>
          </div>
          <div class="bg-white dark:bg-[#160E09] border border-[#E6DED3] dark:border-[#352117] p-3.5 rounded-xl max-h-48 overflow-y-auto whitespace-pre-wrap">
            {{ activeReport.content }}
          </div>
        </div>
        <div class="flex justify-end pt-2 border-t border-[#E6DED3] dark:border-[#352117]">
          <button @click="activeReport = null" class="dash-btn-primary py-2 px-5 text-sm">
            Close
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
import api from '../../api';

const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();

const branches = ref([]);
const selectedBranch = ref('all');
const selectedDate = ref('');
const activeReport = ref(null);
const dateInputRef = ref(null);
const hoveredChartIdx = ref(null);

const currentUserName = computed(() => authStore.user?.full_name || 'Admin');

const canAccessProducts = computed(() => {
  const role = authStore.user?.role;
  return ['Main Branch Manager', 'Branch Manager', 'Branch Admin', 'Branch Staff', 'Branch Seller / Cashier', 'Branch Seller', 'Cashier'].includes(role);
});

const canAccessTransfers = computed(() => {
  return ['Main Branch Manager'].includes(authStore.user?.role);
});

const greetingText = computed(() => {
  const hr = new Date().getHours();
  if (hr < 12) return 'Good morning';
  if (hr < 17) return 'Good afternoon';
  return 'Good evening';
});

const displayDateLabel = computed(() => {
  const target = selectedDate.value ? new Date(selectedDate.value) : new Date();
  return target.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
});

const triggerDatePicker = () => {
  if (dateInputRef.value) {
    dateInputRef.value.showPicker?.() || dateInputRef.value.click();
  }
};

const clearDate = () => {
  selectedDate.value = '';
  loadOverview();
};

const data = ref({
  is_branch_view: false,
  revenue_today: 0,
  orders_today: 0,
  orders_trend: '0 vs yesterday',
  revenue_trend: '0 vs yesterday',
  pending_orders: 0,
  out_for_delivery: 0,
  delivered_today: 0,
  delivery_pipeline: { pending: 0, preparing: 0, out_for_delivery: 0, delivered: 0 },
  best_selling_pastries: [],
  revenue_overview: { total_revenue: 0, previous_revenue: 0, trend_percentage: 'No sales this week', points: [] },
  inventory_alerts: [],
  stock_summary: { units_on_hand: 0, reserved: 0, available: 0, low_stock_items: 0, sold_out: 0 },
  incoming_transfers: 0,
  incoming_units: 0,
  pending_seller_reports_count: 0,
  recent_seller_reports: [],
  payment_mix: { cash: 0, telebirr: 0, cbe: 0, total: 0 },
  sales_by_branch: [],
  needs_attention: [],
  recent_orders: [],
  active_branches: 0,
  units_in_transit: 0,
  branches_today: [],
  submitted_reports: [],
  recent_price_changes: [],
  custom_cakes_summary: { submitted: 0, quoted: 0, confirmed: 0, ready: 0, delivered: 0, total_active: 0 }
});

const bestSellingList = computed(() => data.value.best_selling_pastries || []);
const inventoryAlertsList = computed(() => data.value.inventory_alerts || []);
const salesByBranchList = computed(() => data.value.sales_by_branch || []);
const needsAttentionList = computed(() => data.value.needs_attention || []);
const submittedReportsList = computed(() => data.value.submitted_reports || []);
const recentPriceChangesList = computed(() => data.value.recent_price_changes || []);
const recentSellerReports = computed(() => data.value.recent_seller_reports || []);

const onlineBranchesCount = computed(() => {
  return (data.value.branches_today || []).filter((b) => b.is_shopping_enabled !== false).length;
});

const maxBranchSale = computed(() => {
  return Math.max(
    0,
    ...salesByBranchList.value.map((b) => Math.max(Number(b.cakes || 0), Number(b.bread || 0)))
  );
});

const revenueTrendPositive = computed(() => {
  const txt = String(data.value.revenue_overview?.trend_percentage || '');
  return txt.startsWith('+');
});

const revenueChart = computed(() => {
  const raw = data.value.revenue_overview?.points || [];
  const points = raw.length === 7
    ? raw
    : ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => ({ day: d, date: '', revenue: 0 }));

  const values = points.map((p) => Number(p.revenue || 0));
  const rawMax = Math.max(...values, 0);
  const maxVal = rawMax > 0 ? Math.ceil(rawMax / 500) * 500 : 1000;
  const midVal = Math.round(maxVal / 2);

  const width = 280;
  const padX = 12;
  const topY = 15;
  const baseY = 95;
  const usableW = width - padX * 2;
  const usableH = baseY - topY;

  const coords = points.map((p, idx) => {
    const rev = Number(p.revenue || 0);
    const x = padX + (points.length > 1 ? (idx / (points.length - 1)) * usableW : usableW / 2);
    const ratio = maxVal > 0 ? rev / maxVal : 0;
    const y = Number((baseY - ratio * usableH).toFixed(2));
    return { day: p.day, date: p.date || '', revenue: rev, x: Number(x.toFixed(2)), y };
  });

  if (coords.length === 0) {
    return { coords: [], linePath: '', areaPath: '', maxVal, midVal };
  }

  // Smooth cubic spline across actual DB points (flat bottom baseline when all zero)
  let linePath = `M${coords[0].x},${coords[0].y}`;
  for (let i = 0; i < coords.length - 1; i++) {
    const p0 = coords[i];
    const p1 = coords[i + 1];
    const cx = Number(((p0.x + p1.x) / 2).toFixed(2));
    linePath += ` C${cx},${p0.y} ${cx},${p1.y} ${p1.x},${p1.y}`;
  }
  const areaPath = `${linePath} L${coords[coords.length - 1].x},${baseY} L${coords[0].x},${baseY} Z`;

  return { coords, linePath, areaPath, maxVal, midVal };
});

const hoveredChartPoint = computed(() => {
  if (hoveredChartIdx.value === null) return null;
  return revenueChart.value.coords[hoveredChartIdx.value] || null;
});

const paymentMix = computed(() => data.value.payment_mix || { cash: 0, telebirr: 0, cbe: 0, total: 0 });
const paymentMixPct = computed(() => {
  const tot = Number(paymentMix.value.total || 0);
  if (tot <= 0) return { cash: 0, telebirr: 0, cbe: 0 };
  const cash = Math.round((Number(paymentMix.value.cash || 0) / tot) * 100);
  const telebirr = Math.round((Number(paymentMix.value.telebirr || 0) / tot) * 100);
  const cbe = Math.max(0, 100 - cash - telebirr);
  return { cash, telebirr, cbe };
});

const formatCompactETB = (val) => {
  const n = Number(val || 0);
  if (n >= 1000) return `${(n / 1000).toFixed(n % 1000 === 0 ? 0 : 1)}k`;
  return String(n);
};

const loadOverview = async () => {
  try {
    const params = {};
    if (selectedBranch.value && selectedBranch.value !== 'all') {
      params.branch_id = selectedBranch.value;
    }
    if (selectedDate.value) {
      params.date = selectedDate.value;
    }

    const [ovRes, brRes] = await Promise.all([
      api.get('/admin/overview', { params }),
      api.get('/branches'),
    ]);
    data.value = ovRes.data;
    branches.value = brRes.data;
  } catch (err) {
    console.error('Failed to load overview', err);
  }
};

let realtimeUnsubs = [];
let autoRefreshTimer = null;
let overviewReloadDebounce = null;

const debouncedLoadOverview = () => {
  if (overviewReloadDebounce) clearTimeout(overviewReloadDebounce);
  overviewReloadDebounce = setTimeout(loadOverview, 500);
};

onMounted(() => {
  loadOverview();
  realtimeUnsubs = [
    realtimeStore.on('*', debouncedLoadOverview),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      loadOverview();
    }
  }, 20000);
});

onUnmounted(() => {
  if (overviewReloadDebounce) clearTimeout(overviewReloadDebounce);
  realtimeUnsubs.forEach((unsub) => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
