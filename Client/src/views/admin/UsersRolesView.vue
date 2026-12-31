<template>
  <div class="space-y-6 max-w-7xl mx-auto font-poppins pb-16">
    <!-- ======================================================== -->
    <!-- 1. UNIFIED CLIENT-ALIGNED HEADER                         -->
    <!-- ======================================================== -->
    <div class="dash-card p-6 sm:p-7">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
          <div class="w-12 h-12 rounded-2xl bg-[#F8F3EA] dark:bg-[#2A1B13] text-[#DE1B54] flex items-center justify-center shrink-0 border border-[#E6DED3] dark:border-[#4A3124]">
            <svg class="w-6 h-6 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
          <div>
            <h1 class="dash-title">
              {{ localeStore.isAmharic ? 'የተጠቃሚዎች እና ሰራተኞች አስተዳደር' : 'Users & Staff Management' }}
            </h1>
            <p class="dash-subtitle mt-1">
              {{ localeStore.isAmharic ? 'የቅርንጫፍ ሰራተኞችን፣ የስራ ሚናዎችን እና ፈቃዶችን በቀላሉ ያስተዳድሩ።' : 'Manage Dessie branch staff, operational roles, and access permissions.' }}
            </p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
          <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#786B60] pointer-events-none"><SvgIcon name="search" class="w-4 h-4" /></span>
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="localeStore.isAmharic ? 'በስም፣ በሚና ወይም በቅርንጫፍ ይፈልጉ...' : 'Search by name, role or branch...'"
              class="dash-input pl-10"
            />
          </div>

          <button
            v-if="isSuperAdmin"
            @click="openAddUserModal"
            class="dash-btn-primary shrink-0"
          >
            <span class="text-lg font-bold leading-none">+</span>
            <span>{{ localeStore.isAmharic ? 'ተጠቃሚ ጨምር' : 'Add User' }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Alert / Messages -->
    <div v-if="successMsg" class="p-3.5 bg-[#EEF6F1] dark:bg-[#13281C] border border-[#C5DFCF] dark:border-[#254D34] rounded-2xl text-sm text-[#2C6343] dark:text-[#8FD4AC] flex items-center justify-between shadow-2xs">
      <div class="flex items-center space-x-2">
        <SvgIcon name="check" class="w-4 h-4" />
        <span>{{ successMsg }}</span>
      </div>
      <button @click="successMsg = ''" class="font-bold ml-2 cursor-pointer">&times;</button>
    </div>
    <div v-if="errorMsg" class="p-3.5 bg-[#FDF2F5] dark:bg-[#3D1220] border border-[#F5C6D4] dark:border-[#7A1F39] rounded-2xl text-sm text-[#B81443] dark:text-[#FDB4C6] flex items-center justify-between shadow-2xs">
      <div class="flex items-center space-x-2">
        <SvgIcon name="alert-triangle" class="w-4 h-4" />
        <span>{{ errorMsg }}</span>
      </div>
      <button @click="errorMsg = ''" class="font-bold ml-2 cursor-pointer">&times;</button>
    </div>

    <!-- ======================================================== -->
    <!-- 2. FOUR KPI STAT CARDS (100% Real Counts, Restrained Colors) -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
      <!-- Total Staff -->
      <div class="dash-card p-5 flex items-center justify-between">
        <div class="flex items-center space-x-3.5">
          <div class="w-11 h-11 rounded-xl bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] dark:text-[#FDB4C6] flex items-center justify-center border border-[#F5C6D4] dark:border-[#7A1F39]"><SvgIcon name="users" class="w-5 h-5" /></div>
          <div>
            <div class="dash-metric">{{ stats.totalStaff }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597] font-medium">{{ localeStore.isAmharic ? 'ጠቅላላ ሰራተኞች' : 'Total Staff' }}</div>
          </div>
        </div>
        <span class="dash-badge-neutral">{{ localeStore.isAmharic ? 'የተመዘገበ' : 'Directory' }}</span>
      </div>

      <!-- Branches (Super Admin only) -->
      <div v-if="isSuperAdmin" class="dash-card p-5 flex items-center justify-between">
        <div class="flex items-center space-x-3.5">
          <div class="w-11 h-11 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] flex items-center justify-center border border-[#DFD1C0] dark:border-[#4A3124]"><SvgIcon name="building-2" class="w-5 h-5" /></div>
          <div>
            <div class="dash-metric">{{ stats.totalBranches }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597] font-medium">{{ localeStore.isAmharic ? 'ቅርንጫፎች' : 'Branches' }}</div>
          </div>
        </div>
        <span class="dash-badge-delivered">{{ localeStore.isAmharic ? 'ንቁ' : 'Active' }}</span>
      </div>

      <!-- Managers -->
      <div class="dash-card p-5 flex items-center justify-between">
        <div class="flex items-center space-x-3.5">
          <div class="w-11 h-11 rounded-xl bg-[#F3E9DC] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4] flex items-center justify-center border border-[#DFD1C0] dark:border-[#4A3124]"><SvgIcon name="shield-check" class="w-5 h-5" /></div>
          <div>
            <div class="dash-metric">{{ stats.totalManagers }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597] font-medium">{{ localeStore.isAmharic ? 'ስራ አስኪያጆች' : 'Managers' }}</div>
          </div>
        </div>
        <span class="dash-badge-neutral">{{ stats.totalStaff ? Math.round((stats.totalManagers / stats.totalStaff) * 100) + '%' : '0%' }}</span>
      </div>

      <!-- Staff Members -->
      <div class="dash-card p-5 flex items-center justify-between">
        <div class="flex items-center space-x-3.5">
          <div class="w-11 h-11 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] text-[#387A54] dark:text-[#8FD4AC] flex items-center justify-center border border-[#C5DFCF] dark:border-[#254D34]"><SvgIcon name="briefcase" class="w-5 h-5" /></div>
          <div>
            <div class="dash-metric">{{ stats.staffMembers }}</div>
            <div class="text-sm text-[#786B60] dark:text-[#B8A597] font-medium">{{ localeStore.isAmharic ? 'የቅርንጫፍ ሰራተኞች' : 'Staff Members' }}</div>
          </div>
        </div>
        <span class="dash-badge-neutral">{{ stats.totalStaff ? Math.round((stats.staffMembers / stats.totalStaff) * 100) + '%' : '0%' }}</span>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. FILTER TABS (Restrained Palette)                      -->
    <!-- ======================================================== -->
    <div class="flex flex-wrap items-center gap-2">
      <button
        @click="roleFilterTab = 'all'"
        class="px-5 py-2.5 rounded-xl text-sm font-bold transition cursor-pointer flex items-center space-x-2 shadow-2xs"
        :class="roleFilterTab === 'all' ? 'bg-[#DE1B54] text-white shadow-xs' : 'bg-white dark:bg-[#1C120C] text-[#553B2D] dark:text-[#D7C6B8] border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA]'"
      >
        <SvgIcon name="users" class="w-4 h-4" />
        <span>{{ localeStore.isAmharic ? 'ሁሉም ተጠቃሚዎች' : 'All Users' }}</span>
      </button>

      <button
        @click="roleFilterTab = 'staff'"
        class="px-5 py-2.5 rounded-xl text-sm font-bold transition cursor-pointer flex items-center space-x-2 shadow-2xs"
        :class="roleFilterTab === 'staff' ? 'bg-[#DE1B54] text-white shadow-xs' : 'bg-white dark:bg-[#1C120C] text-[#553B2D] dark:text-[#D7C6B8] border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA]'"
      >
        <SvgIcon name="briefcase" class="w-4 h-4" />
        <span>{{ localeStore.isAmharic ? 'የቅርንጫፍ ሰራተኞች' : 'Staff Members' }}</span>
      </button>

      <button
        @click="roleFilterTab = 'managers'"
        class="px-5 py-2.5 rounded-xl text-sm font-bold transition cursor-pointer flex items-center space-x-2 shadow-2xs"
        :class="roleFilterTab === 'managers' ? 'bg-[#DE1B54] text-white shadow-xs' : 'bg-white dark:bg-[#1C120C] text-[#553B2D] dark:text-[#D7C6B8] border border-[#E6DED3] dark:border-[#352117] hover:bg-[#F8F3EA]'"
      >
        <SvgIcon name="shield-check" class="w-4 h-4" />
        <span>{{ localeStore.isAmharic ? 'የቅርንጫፍ ስራ አስኪያጆች' : 'Branch Managers' }}</span>
      </button>
    </div>

    <!-- ======================================================== -->
    <!-- 4. MAIN WORKSPACE: STAFF MEMBERS TABLE (FULL WIDTH)       -->
    <!-- ======================================================== -->
    <div class="bg-white border border-[#E9E0D4] rounded-3xl p-6 sm:p-7 shadow-xs space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#F4EFEA] pb-3.5">
        <div class="flex items-center space-x-2">
          <SvgIcon name="users" class="w-5 h-5 text-[#DE1B54]" />
          <div>
            <h2 class="font-serif font-black text-lg text-[#2B1810]">
              {{ localeStore.isAmharic ? 'የቅርንጫፍ ሰራተኞች' : 'Staff Members' }}
            </h2>
            <p class="text-xs text-[#7D6E64]">{{ localeStore.isAmharic ? 'በሁሉም ቅርንጫፎች ያሉ የቡድን አባላትን ያስተዳድሩ' : 'Manage your team members across branches' }}</p>
          </div>
        </div>

          <!-- Branch Filter Dropdown (Image 2) -->
          <div class="relative" v-if="!isBranchScoped">
            <select
              v-model="selectedBranchFilter"
              class="px-3 py-1.5 bg-[#FAF7F2] border border-[#E2D8CC] rounded-xl text-xs font-bold text-[#2B1810] cursor-pointer shadow-2xs"
            >
              <option value="all">{{ localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች ⌵' : 'All Branches ⌵' }}</option>
              <option v-for="b in branches" :key="b.branch_id" :value="b.branch_id">
                {{ localeStore.tBranch(b.branch_name) }}
              </option>
            </select>
          </div>
          <div v-else class="text-sm font-bold text-[#553B2D] dark:text-[#D7C6B8] bg-[#F8F3EA] dark:bg-[#21140E] px-3.5 py-2 rounded-xl border border-[#E6DED3] dark:border-[#352117] flex items-center space-x-1.5">
            <SvgIcon name="building-2" class="w-4 h-4 text-[#DE1B54]" />
            <span>{{ branches[0]?.branch_name ? localeStore.tBranch(branches[0].branch_name) : (localeStore.isAmharic ? 'የእኔ ቅርንጫፍ' : 'My Branch') }}</span>
          </div>
        </div>

        <!-- Table matching Image 2 Columns -->
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="bg-[#FAF7F2] text-[#6E5D52] uppercase font-bold text-[10px] tracking-wider border-b border-[#E9E0D4]">
                <th class="py-3 px-3">{{ localeStore.isAmharic ? 'ስም' : 'Name' }}</th>
                <th class="py-3 px-3">{{ localeStore.isAmharic ? 'ኢሜይል' : 'Email' }}</th>
                <th class="py-3 px-3">{{ localeStore.isAmharic ? 'ሚና' : 'Role' }}</th>
                <th class="py-3 px-3">{{ localeStore.isAmharic ? 'ቅርንጫፍ' : 'Branch' }}</th>
                <th class="py-3 px-3">{{ localeStore.isAmharic ? 'ሁኔታ' : 'Status' }}</th>
                <th class="py-3 px-3 text-center">{{ localeStore.isAmharic ? 'ድርጊት' : 'Action' }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#F2ECE4]">
              <tr v-if="paginatedUsers.length === 0">
                <td colspan="6" class="py-8 text-center text-[#9E8E82] text-xs">
                  No staff members match the selected criteria.
                </td>
              </tr>
              <tr v-for="u in paginatedUsers" :key="u.user_id" class="hover:bg-[#FAF7F2]/60 transition">
                <!-- Name with Initials Avatar (Image 2) -->
                <td class="py-3 px-3">
                  <div class="flex items-center space-x-2.5">
                    <div class="w-7 h-7 rounded-full overflow-hidden bg-[#2B1810] text-white font-serif font-bold text-[11px] flex items-center justify-center shrink-0 border border-[#44281D]">
                      <img
                        v-if="u.avatar_url"
                        :src="u.avatar_url"
                        alt="Avatar"
                        class="w-full h-full object-cover"
                      />
                      <span v-else>{{ getInitials(u.full_name) }}</span>
                    </div>
                    <span class="font-bold text-[#2B1810] truncate max-w-[130px]">{{ u.full_name }}</span>
                  </div>
                </td>

                <td class="py-3 px-3 text-[#7D6E64] font-medium truncate max-w-[140px]" :title="u.email">
                  {{ u.email }}
                </td>

                <!-- Role Pill (Blue for Manager, Slate for Staff, Green for Seller) -->
                <td class="py-3 px-3">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border inline-block"
                    :class="getRoleBadgeClass(u.role)"
                  >
                    {{ displayTableRole(u.role) }}
                  </span>
                </td>

                <td class="py-3 px-3 text-[#6E5D52] font-medium">
                  {{ u.branch?.branch_name || 'Main Branch' }}
                </td>

                <!-- Status Pill with colored dot -->
                <td class="py-3 px-3">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold inline-flex items-center space-x-1"
                    :class="getStatusBadgeClass(u.status)"
                  >
                    <span class="w-1.5 h-1.5 rounded-full inline-block" :class="getStatusDotClass(u.status)"></span>
                    <span>{{ u.status || 'Active' }}</span>
                  </span>
                </td>

                <!-- Action Button (Quick Toggle Status + Edit Details) -->
                <td class="py-3 px-3 text-center">
                  <span
                    v-if="isBranchScoped && isManagerUser(u)"
                    class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-semibold text-stone-500 bg-stone-100 border border-stone-200 cursor-not-allowed select-none"
                    title="Only Super Admin can manage Branch Manager accounts and statuses"
                  >
                    <span class="inline-flex items-center gap-1"><SvgIcon name="lock" class="w-3.5 h-3.5 text-gray-500" /><span>Super Admin only</span></span>
                  </span>
                  <div v-else class="inline-flex items-center justify-center space-x-1.5">
                    <button
                      v-if="canToggleStatus(u)"
                      @click="toggleUserStatus(u)"
                      class="px-2 py-0.5 rounded-lg text-[10.5px] font-bold transition cursor-pointer border shadow-2xs"
                      :class="u.status === 'Active' ? 'bg-amber-50 hover:bg-amber-100 text-amber-800 border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border-emerald-200'"
                      :title="u.status === 'Active' ? 'Deactivate account' : 'Activate account'"
                    >
                      {{ u.status === 'Active' ? (localeStore.isAmharic ? 'አቦዝን' : 'Deactivate') : (localeStore.isAmharic ? 'አንቃ' : 'Activate') }}
                    </button>
                    <button
                      @click="openEditModal(u)"
                      class="p-1 hover:bg-[#EFE8DE] rounded-lg transition text-[#6E5D52] hover:text-[#2B1810] font-bold cursor-pointer text-sm"
                      :title="isSuperAdmin ? 'Edit account & status' : 'Manage branch staff member'"
                    >
                      <SvgIcon name="edit" class="w-3.5 h-3.5 text-[#3D251E]" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Standard Website PaginationBar -->
        <PaginationBar
          v-if="filteredUsers.length > 0"
          v-model:currentPage="currentPage"
          v-model:perPage="perPage"
          :totalItems="filteredUsers.length"
          :perPageOptions="perPageOptions"
          itemName="staff members"
          itemNameAm="ሰራተኞች"
          class="pt-3 border-t border-[#F4EFEA]"
        />
      </div>

    <!-- ======================================================== -->
    <!-- CENTERED MODAL: ADD NEW TEAM MEMBER (SUPER ADMIN ONLY)   -->
    <!-- ======================================================== -->
    <div
      v-if="showAddUserModal && isSuperAdmin"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4 overflow-y-auto"
      @click.self="closeAddUserModal"
    >
      <div class="bg-white rounded-3xl shadow-2xl border border-[#E9E0D4] max-w-2xl w-full p-6 sm:p-7 space-y-5 my-auto animate-in fade-in">
        <div class="flex items-center justify-between border-b border-[#F4EFEA] pb-3.5">
          <div class="flex items-center space-x-2.5">
            <span class="w-8 h-8 rounded-xl bg-[#3D251E] text-white flex items-center justify-center font-bold text-sm">+</span>
            <div>
              <h2 class="font-serif font-black text-xl text-[#2B1810]">
                {{ localeStore.isAmharic ? 'አዲስ የቡድን አባል ጨምር' : 'Add New Team Member' }}
              </h2>
              <p class="text-xs text-[#7D6E64]">{{ localeStore.isAmharic ? 'አዲስ ሰራተኛ ከሙሉ የደመወዝ እና የባንክ መረጃ ጋር መዝግብ' : 'Add a new team member with complete salary and bank details' }}</p>
            </div>
          </div>
          <button @click="closeAddUserModal" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-[#8A7B71] hover:text-[#2A1D15] text-base font-bold flex items-center justify-center transition cursor-pointer">&times;</button>
        </div>

        <form @submit.prevent="submitAddUser" class="space-y-4 text-xs">
          <!-- Full Name & Amharic Name -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'ሙሉ ስም *' : 'Full Name *' }}</label>
              <input
                v-model="newUser.full_name"
                type="text"
                placeholder="e.g. Dawit Tadesse"
                required
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'ስም በአማርኛ' : 'Amharic Name' }}</label>
              <input
                v-model="newUser.full_name_am"
                type="text"
                placeholder="e.g. ዳዊት ታደሰ"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'ኢሜይል አድራሻ *' : 'Email Address *' }}</label>
              <input
                v-model="newUser.email"
                type="email"
                placeholder="e.g. dawit@company.com"
                required
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'ስልክ ቁጥር' : 'Phone Number' }}</label>
              <input
                v-model="newUser.phone"
                type="text"
                placeholder="e.g. +251 91 123 4567"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
          </div>

          <!-- Role & Branch Assignment -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#F4EFEA]">
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'የስራ ሚና *' : 'Role *' }}</label>
              <select
                v-model="newUser.role"
                required
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              >
                <option value="Main Branch Manager">{{ localeStore.tRole('Main Branch Manager') }}</option>
                <option value="Branch Manager">{{ localeStore.tRole('Branch Manager') }}</option>
                <option value="Branch Admin">{{ localeStore.tRole('Branch Admin') }}</option>
                <option value="Branch Seller">{{ localeStore.tRole('Branch Seller') }}</option>
                <option value="Branch Seller / Cashier">{{ localeStore.tRole('Branch Seller / Cashier') }}</option>
                <option value="Cashier">{{ localeStore.tRole('Cashier') }}</option>
                <option value="Branch Staff">{{ localeStore.tRole('Branch Staff') }}</option>
                <option value="Servant">{{ localeStore.tRole('Servant') }}</option>
                <option value="Delivery Staff">{{ localeStore.tRole('Delivery Staff') }}</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">{{ localeStore.isAmharic ? 'ቅርንጫፍ' : 'Branch' }}</label>
              <select
                v-model="newUser.branch_id"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              >
                <option :value="null">None (Headquarters)</option>
                <option v-for="b in branches" :key="b.branch_id" :value="b.branch_id">
                  {{ localeStore.tBranch(b.branch_name) }}
                </option>
              </select>
            </div>
          </div>

          <!-- Salary & Bonus (ETB) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#F4EFEA]">
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Base Monthly Salary (ETB) *</label>
              <input
                v-model.number="newUser.salary"
                type="number"
                min="0"
                step="50"
                placeholder="e.g. 8500"
                required
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#DE1B54] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Performance Bonus (ETB)</label>
              <input
                v-model.number="newUser.bonus"
                type="number"
                min="0"
                step="50"
                placeholder="e.g. 1000"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2E7D32] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
              />
            </div>
          </div>

          <!-- Banking & Account Information (Ethiopian Banks) -->
          <div class="pt-2 border-t border-[#F4EFEA]">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#7D6E64] mb-2">Ethiopian Banking Details</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Bank Name</label>
                <select
                  v-model="newUser.bank_name"
                  class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
                >
                  <option v-for="bank in ethiopianBanks" :key="bank" :value="bank">
                    {{ bank }}
                  </option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Account Type</label>
                <select
                  v-model="newUser.account_type"
                  class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
                >
                  <option value="Savings">Savings Account</option>
                  <option value="Checking">Checking Account</option>
                  <option value="Payroll">Payroll Account</option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Account Holder Name</label>
                <input
                  v-model="newUser.account_holder_name"
                  type="text"
                  placeholder="e.g. Dawit Tadesse"
                  class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Account Number</label>
                <input
                  v-model="newUser.account_number"
                  type="text"
                  placeholder="e.g. 100012345678"
                  class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-mono font-bold text-[#2B1810] focus:ring-2 focus:ring-[#3D251E]/20 focus:border-[#3D251E]"
                />
              </div>
            </div>
          </div>

          <!-- Status Toggle -->
          <div class="flex items-center justify-between py-1 pt-2 border-t border-[#F4EFEA]">
            <span class="text-[11px] font-bold text-[#7D6E64] uppercase">{{ localeStore.isAmharic ? 'ሁኔታ' : 'Status' }}</span>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input
                v-model="newUser.is_active"
                type="checkbox"
                class="sr-only peer"
              />
              <div class="w-10 h-5 bg-[#E5DACD] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600 relative"></div>
              <span class="text-xs font-bold text-[#2B1810]">{{ newUser.is_active ? (localeStore.isAmharic ? 'ንቁ' : 'Active') : (localeStore.isAmharic ? 'ቦዝኗል' : 'Inactive') }}</span>
            </label>
          </div>

          <!-- Actions -->
          <div class="flex items-center justify-end space-x-3 pt-3 border-t border-[#F4EFEA]">
            <button
              type="button"
              @click="closeAddUserModal"
              class="px-5 py-2.5 bg-[#FAF7F2] hover:bg-[#F0E6D8] border border-[#E2D6C6] text-xs font-bold text-[#3D251E] rounded-xl transition cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ሰርዝ' : 'Cancel' }}
            </button>
            <button
              type="submit"
              :disabled="savingUser"
              class="px-6 py-2.5 bg-[#3D251E] hover:bg-[#2B1810] text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs flex items-center space-x-1.5"
            >
              <SvgIcon name="save" class="w-4 h-4" />
              <span>{{ savingUser ? (localeStore.isAmharic ? 'በመመዝገብ ላይ...' : 'Saving...') : (localeStore.isAmharic ? 'ተጠቃሚ መዝግብ' : 'Save User') }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div
      v-if="editingUser"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
      @click.self="editingUser = null"
    >
      <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 border border-[#E9E0D4] shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#F4EFEA] pb-3">
          <h3 class="font-serif font-black text-lg text-[#2B1810]">
            Edit Staff Member Details
          </h3>
          <button @click="editingUser = null" class="text-[#7D6E64] hover:text-[#2B1810] text-xl font-bold cursor-pointer"><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
        </div>

        <form @submit.prevent="submitEditUser" class="space-y-4 text-xs">
          <div>
            <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Full Name *</label>
            <input
              v-model="editForm.full_name"
              type="text"
              required
              class="w-full px-3.5 py-2.5 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810]"
            />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Email Address *</label>
            <input
              v-model="editForm.email"
              type="email"
              required
              class="w-full px-3.5 py-2.5 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810]"
            />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Phone Number</label>
            <input
              v-model="editForm.phone"
              type="text"
              class="w-full px-3.5 py-2.5 bg-white border border-[#E2D8CC] rounded-xl font-semibold text-[#2B1810]"
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Role</label>
              <select
                v-model="editForm.role"
                :disabled="isBranchScoped && ['Branch Manager', 'Main Branch Manager', 'Branch Admin', 'Super Admin'].includes(editingUser.role)"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2B1810] disabled:bg-gray-100 disabled:cursor-not-allowed"
              >
                <template v-if="isSuperAdmin">
                  <option value="Main Branch Manager">{{ localeStore.isAmharic ? localeStore.tRole('Main Branch Manager') : 'Main Branch Manager' }}</option>
                  <option value="Branch Manager">{{ localeStore.isAmharic ? localeStore.tRole('Branch Manager') : 'Branch Manager' }}</option>
                  <option value="Branch Admin">{{ localeStore.isAmharic ? localeStore.tRole('Branch Admin') : 'Branch Admin' }}</option>
                </template>
                <option value="Branch Seller">{{ localeStore.isAmharic ? localeStore.tRole('Branch Seller') : 'Branch Seller' }}</option>
                <option value="Branch Seller / Cashier">{{ localeStore.isAmharic ? localeStore.tRole('Branch Seller / Cashier') : 'Branch Seller / Cashier' }}</option>
                <option value="Cashier">{{ localeStore.isAmharic ? localeStore.tRole('Cashier') : 'Cashier' }}</option>
                <option value="Branch Staff">{{ localeStore.isAmharic ? localeStore.tRole('Branch Staff') : 'Branch Staff' }}</option>
                <option value="Servant">{{ localeStore.isAmharic ? localeStore.tRole('Servant') : 'Servant' }}</option>
                <option value="Delivery Staff">{{ localeStore.isAmharic ? localeStore.tRole('Delivery Staff') : 'Delivery Staff' }}</option>
              </select>
            </div>

            <div>
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase mb-1">Branch</label>
              <select
                v-model="editForm.branch_id"
                :disabled="isBranchScoped"
                class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2B1810] disabled:bg-gray-100 disabled:cursor-not-allowed"
              >
                <option v-if="isSuperAdmin" :value="null">None (HQ)</option>
                <option v-for="b in branches" :key="b.branch_id" :value="b.branch_id">
                  {{ b.branch_name }}
                </option>
              </select>
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="block text-[11px] font-bold text-[#7D6E64] uppercase">Account Status *</label>
              <span v-if="isBranchScoped && isManagerUser(editingUser)" class="text-[10px] text-[#2563EB] font-bold">
                <span class="inline-flex items-center gap-1"><SvgIcon name="lock" class="w-3.5 h-3.5 text-gray-500" /><span>Super Admin Controlled</span></span>
              </span>
            </div>
            <select
              v-model="editForm.status"
              :disabled="isBranchScoped && isManagerUser(editingUser)"
              class="w-full px-3 py-2 bg-white border border-[#E2D8CC] rounded-xl font-bold text-[#2B1810] disabled:bg-stone-100 disabled:text-stone-500 disabled:cursor-not-allowed cursor-pointer"
            >
              <option value="Active">Active (Full access)</option>
              <option value="Inactive">Inactive (Deactivated)</option>
              <option value="Suspended">Suspended (Restricted / Blocked)</option>
            </select>
            <p v-if="isBranchScoped && isManagerUser(editingUser)" class="text-[10px] text-stone-500 mt-1">
              Branch Managers cannot change their own account status. Only the Super Admin can manage manager statuses.
            </p>
          </div>

          <div class="flex items-center justify-between pt-3 border-t border-[#F4EFEA]">
            <button
              v-if="(isSuperAdmin || (isBranchScoped && !isManagerUser(editingUser))) && editingUser.user_id !== authStore.user?.user_id"
              type="button"
              @click="deleteUser(editingUser.user_id)"
              class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold rounded-xl cursor-pointer"
            >
              Delete Staff
            </button>
            <div v-else></div>

            <div class="flex items-center space-x-2">
              <button
                type="button"
                @click="editingUser = null"
                class="px-4 py-2 bg-[#FAF7F2] text-[#6E5D52] font-bold rounded-xl cursor-pointer"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="savingEdit || (isBranchScoped && isManagerUser(editingUser))"
                class="px-5 py-2 bg-[#3D251E] hover:bg-[#2B1810] text-white font-bold rounded-xl transition cursor-pointer shadow-xs disabled:bg-stone-300 disabled:cursor-not-allowed"
              >
                {{ savingEdit ? 'Saving...' : 'Save Changes' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue';
import PaginationBar from '../../components/PaginationBar.vue';
import { usePagination } from '../../composables/usePagination';
import { useAuthStore } from '../../stores/auth';
import { useRealtimeStore } from '../../stores/realtime';
import { useDialogStore } from '../../stores/dialog';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import api from '../../api';

const authStore = useAuthStore();
const realtimeStore = useRealtimeStore();
const dialog = useDialogStore();
const toast = useToastStore();
const localeStore = useLocaleStore();

const users = ref([]);
const branches = ref([]);
const searchQuery = ref('');
const roleFilterTab = ref('all');
const selectedBranchFilter = ref('all');

const successMsg = ref('');
const errorMsg = ref('');
const savingUser = ref(false);
const savingEdit = ref(false);

const isSuperAdmin = computed(() => authStore.user?.role === 'Super Admin');
const isBranchScoped = computed(() => ['Main Branch Manager', 'Branch Manager', 'Manager', 'Branch Admin'].includes(authStore.user?.role));

const showAddUserModal = ref(false);

const ethiopianBanks = [
  'Commercial Bank of Ethiopia (CBE)',
  'Bank of Abyssinia',
  'Nib International Bank',
  'Awash Bank',
  'Dashen Bank',
  'Cooperative Bank of Oromia',
  'Telebirr / CBE Birr',
  'Wegagen Bank',
  'Hibret Bank (United Bank)',
  'Zemen Bank',
  'Oromia Bank',
  'Berhan Bank',
];

// Live dynamic stats computed from loaded staff and branches
const stats = computed(() => {
  const total = users.value.length;
  const managers = users.value.filter(u => ['Main Branch Manager', 'Branch Manager', 'Manager', 'Branch Admin'].includes(u.role)).length;
  const staff = users.value.filter(u => !['Main Branch Manager', 'Branch Manager', 'Manager', 'Branch Admin', 'Super Admin'].includes(u.role)).length;
  return {
    totalStaff: total,
    totalBranches: branches.value.length,
    totalManagers: managers,
    staffMembers: staff,
  };
});

// New User Form State
const newUser = reactive({
  full_name: '',
  full_name_am: '',
  email: '',
  phone: '',
  role: 'Branch Seller / Cashier',
  branch_id: null,
  salary: 7500,
  bonus: 0,
  bank_name: 'Commercial Bank of Ethiopia (CBE)',
  account_type: 'Savings',
  account_holder_name: '',
  account_number: '',
  is_active: true,
});

// Edit Modal State
const editingUser = ref(null);
const editForm = reactive({
  full_name: '',
  email: '',
  phone: '',
  role: '',
  branch_id: null,
  status: 'Active',
});

function getInitials(name) {
  if (!name) return 'SB';
  const parts = name.trim().split(' ');
  return parts.length > 1
    ? (parts[0][0] + parts[1][0]).toUpperCase()
    : parts[0].substring(0, 2).toUpperCase();
}

function displayTableRole(role) {
  if (localeStore.isAmharic) {
    return localeStore.tRole(role) || role;
  }
  if (role === 'Main Branch Manager') return 'Main Manager';
  if (role === 'Branch Manager') return 'Branch Manager';
  if (role === 'Branch Admin') return 'Branch Admin';
  if (role === 'Branch Seller') return 'Branch Seller';
  if (role === 'Branch Seller / Cashier') return 'Seller / Cashier';
  if (role === 'Cashier') return 'Cashier';
  if (role === 'Branch Staff') return 'Branch Staff';
  if (role === 'Servant') return 'Servant';
  if (role === 'Delivery Staff') return 'Delivery Staff';
  if (role === 'Super Admin') return 'Super Admin';
  return role;
}

function isManagerUser(user) {
  if (!user) return false;
  if (user.user_id === authStore.user?.user_id) return true;
  const role = user.original_role || user.role;
  return ['Super Admin', 'Main Branch Manager', 'Branch Manager', 'Branch Admin', 'Manager'].includes(role);
}

function canToggleStatus(u) {
  if (!u) return false;
  // Super Admin cannot deactivate own account to prevent lockout
  if (u.user_id === authStore.user?.user_id) return false;
  // Branch Managers cannot toggle manager accounts
  if (isBranchScoped.value && isManagerUser(u)) return false;
  // Branch Managers can only toggle their own branch staff
  if (isBranchScoped.value && authStore.user?.branch_id && Number(u.branch_id) !== Number(authStore.user.branch_id)) return false;
  return true;
}

async function toggleUserStatus(u) {
  if (!canToggleStatus(u)) return;
  const nextStatus = u.status === 'Active' ? 'Inactive' : 'Active';
  const actionLabel = nextStatus === 'Active' 
    ? (localeStore.isAmharic ? 'ማንቃት' : 'activate') 
    : (localeStore.isAmharic ? 'ማቦዘን' : 'deactivate');
  const title = localeStore.isAmharic 
    ? `መለያውን ${actionLabel}?` 
    : `${nextStatus === 'Active' ? 'Activate' : 'Deactivate'} Account?`;
  const message = localeStore.isAmharic
    ? `እርግጠኛ ነዎት የ${u.full_name}ን መለያ ${actionLabel} ይፈልጋሉ?`
    : `Are you sure you want to ${actionLabel} ${u.full_name}'s account?`;

  const confirmed = await dialogStore.confirm({
    title,
    message,
    confirmText: nextStatus === 'Active' ? (localeStore.isAmharic ? 'አንቃ' : 'Activate') : (localeStore.isAmharic ? 'አቦዝን' : 'Deactivate'),
    cancelText: localeStore.isAmharic ? 'ይቅር' : 'Cancel',
    variant: nextStatus === 'Active' ? 'primary' : 'warning',
  });
  if (!confirmed) return;

  try {
    const res = await api.patch(`/admin/users/${u.user_id}/status`, { status: nextStatus });
    u.status = res.data?.status || nextStatus;
    toastStore.success(localeStore.isAmharic 
      ? `የ${u.full_name} መለያ አሁን ${nextStatus === 'Active' ? 'ንቁ' : 'ቦዝኗል'} ሆኗል።` 
      : `Account ${u.full_name} is now ${nextStatus}.`
    );
  } catch (err) {
    console.error('Failed to toggle status:', err);
    toastStore.error(err.response?.data?.message || 'Failed to update account status.');
  }
}

function getStatusBadgeClass(status) {
  if (status === 'Active') {
    return 'bg-emerald-50 text-emerald-800 border border-emerald-200';
  }
  if (status === 'Suspended') {
    return 'bg-rose-50 text-[#DE1B54] border border-rose-200';
  }
  return 'bg-slate-100 text-slate-700 border border-slate-200';
}

function getStatusDotClass(status) {
  if (status === 'Active') return 'bg-emerald-600';
  if (status === 'Suspended') return 'bg-[#DE1B54]';
  return 'bg-slate-500';
}

function getRoleBadgeClass(role) {
  if (role === 'Super Admin') {
    return 'bg-[#FDF2F5] dark:bg-[#3D1220] text-[#DE1B54] dark:text-[#FDB4C6] border-[#F5C6D4] dark:border-[#7A1F39]';
  }
  if (['Main Branch Manager', 'Branch Manager', 'Branch Admin'].includes(role)) {
    return 'bg-[#F3E9DC] dark:bg-[#2E1D14] text-[#553B2D] dark:text-[#EBD9C5] border-[#D9C4AF] dark:border-[#553B2D]';
  }
  if (['Branch Seller', 'Branch Seller / Cashier', 'Cashier'].includes(role)) {
    return 'bg-[#EEF6F1] dark:bg-[#13281C] text-[#2C6343] dark:text-[#8FD4AC] border-[#C5DFCF] dark:border-[#254D34]';
  }
  return 'bg-[#FAF7F2] dark:bg-[#1B110B] text-[#6B5C50] dark:text-[#C2B0A2] border-[#E6DED3] dark:border-[#352117]';
}

// Filtering users
const filteredUsers = computed(() => {
  return users.value.filter(u => {
    // Role filter tab
    const isMgr = ['Main Branch Manager', 'Branch Manager', 'Branch Admin', 'Manager'].includes(u.role);
    if (roleFilterTab.value === 'staff') {
      if (isMgr || u.role === 'Super Admin') return false;
    } else if (roleFilterTab.value === 'managers') {
      if (!isMgr) return false;
    }

    // Branch filter dropdown
    if (selectedBranchFilter.value !== 'all') {
      if (Number(u.branch_id) !== Number(selectedBranchFilter.value)) return false;
    }

    // Search query
    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase();
      const matchName = u.full_name?.toLowerCase().includes(q);
      const matchEmail = u.email?.toLowerCase().includes(q);
      const matchRole = u.role?.toLowerCase().includes(q);
      const matchBranch = u.branch?.branch_name?.toLowerCase().includes(q);
      if (!matchName && !matchEmail && !matchRole && !matchBranch) return false;
    }

    return true;
  });
});

const {
  paginatedItems: paginatedUsers,
  currentPage,
  perPage,
  perPageOptions,
} = usePagination(filteredUsers, 10, {
  watchFilters: [searchQuery, roleFilterTab, selectedBranchFilter],
});

function openAddUserModal() {
  resetNewUser();
  showAddUserModal.value = true;
}

function closeAddUserModal() {
  showAddUserModal.value = false;
}

function resetNewUser() {
  newUser.full_name = '';
  newUser.full_name_am = '';
  newUser.email = '';
  newUser.phone = '';
  newUser.role = 'Branch Seller / Cashier';
  newUser.branch_id = isBranchScoped.value ? (authStore.user?.branch_id || branches.value[0]?.branch_id) : (branches.value[0]?.branch_id || null);
  newUser.salary = 7500;
  newUser.bonus = 0;
  newUser.bank_name = 'Commercial Bank of Ethiopia (CBE)';
  newUser.account_type = 'Savings';
  newUser.account_holder_name = '';
  newUser.account_number = '';
  newUser.is_active = true;
}

async function fetchUsers() {
  try {
    const res = await api.get('/admin/users');
    if (res.data) {
      const fetched = Array.isArray(res.data) ? res.data : (res.data.data || []);
      users.value = fetched;
    }
  } catch (e) {
    console.error('Failed to load users from API:', e);
  }
}

async function fetchBranches() {
  try {
    const res = await api.get('/branches');
    if (res.data) {
      const fetched = Array.isArray(res.data) ? res.data : (res.data.data || []);
      if (isBranchScoped.value && authStore.user?.branch_id) {
        branches.value = fetched.filter(b => b.branch_id === authStore.user.branch_id);
        selectedBranchFilter.value = authStore.user.branch_id;
        newUser.branch_id = authStore.user.branch_id;
      } else {
        branches.value = fetched;
        if (branches.value.length > 0 && !newUser.branch_id) {
          newUser.branch_id = branches.value[0].branch_id;
        }
      }
    }
  } catch (e) {
    console.error('Failed to load branches from API:', e);
  }
}

async function submitAddUser() {
  savingUser.value = true;
  errorMsg.value = '';
  successMsg.value = '';
  try {
    const payload = {
      full_name: newUser.full_name,
      full_name_am: newUser.full_name_am || null,
      email: newUser.email,
      phone: newUser.phone,
      role: newUser.role,
      branch_id: newUser.branch_id,
      salary: newUser.salary || 0,
      bonus: newUser.bonus || 0,
      bank_name: newUser.bank_name,
      account_type: newUser.account_type,
      account_holder_name: newUser.account_holder_name || newUser.full_name,
      account_number: newUser.account_number,
      status: newUser.is_active ? 'Active' : 'Inactive',
      password: 'Password123!',
    };

    const res = await api.post('/admin/users', payload);
    const added = res.data || {
      user_id: Date.now(),
      ...payload,
      branch: branches.value.find(b => b.branch_id === newUser.branch_id) || { branch_name: 'Main Branch' },
    };
    users.value.unshift(added);
    successMsg.value = `Staff member ${newUser.full_name} added successfully!`;
    showAddUserModal.value = false;
    resetNewUser();
  } catch (err) {
    console.error('Failed to add user:', err);
    errorMsg.value = err.response?.data?.message || 'Failed to add team member.';
  } finally {
    savingUser.value = false;
  }
}

function openEditModal(user) {
  if (isBranchScoped.value && isManagerUser(user)) {
    errorMsg.value = 'Branch Managers cannot modify manager accounts. Only the Super Admin can manage and change Branch Manager account statuses.';
    return;
  }
  editingUser.value = user;
  editForm.full_name = user.full_name;
  editForm.email = user.email;
  editForm.phone = user.phone || '';
  editForm.role = user.original_role || user.role;
  editForm.branch_id = user.branch_id;
  editForm.status = user.status || 'Active';
}

async function submitEditUser() {
  if (isBranchScoped.value && isManagerUser(editingUser.value)) {
    errorMsg.value = 'Access denied: Only the Super Admin can manage Branch Manager accounts and statuses.';
    editingUser.value = null;
    return;
  }
  savingEdit.value = true;
  errorMsg.value = '';
  successMsg.value = '';
  try {
    const res = await api.put(`/admin/users/${editingUser.value.user_id}`, editForm);
    const updated = res.data;
    const target = users.value.find(u => u.user_id === editingUser.value.user_id);
    if (target) {
      target.full_name = updated.full_name || editForm.full_name;
      target.email = updated.email || editForm.email;
      target.phone = updated.phone || editForm.phone;
      target.role = updated.role || editForm.role;
      target.branch_id = updated.branch_id || editForm.branch_id;
      target.status = updated.status || editForm.status;
      target.branch = updated.branch || branches.value.find(b => b.branch_id === editForm.branch_id) || target.branch;
    }
    successMsg.value = `Staff account ${editForm.full_name} updated successfully! Status: ${editForm.status}`;
    editingUser.value = null;
  } catch (err) {
    console.error('Failed to update user:', err);
    errorMsg.value = err.response?.data?.message || 'Failed to update user account.';
  } finally {
    savingEdit.value = false;
  }
}

async function deleteUser(id) {
  const target = users.value.find(u => u.user_id === id);
  if (isBranchScoped.value && isManagerUser(target)) {
    const msg = 'Access denied: Only the Super Admin can delete or remove Branch Manager accounts.';
    errorMsg.value = msg;
    toast.error(msg);
    return;
  }
  const confirmed = await dialog.confirm({
    title: 'Remove Staff Account',
    message: target?.full_name ? `Are you sure you want to remove the staff account for "${target.full_name}"?` : 'Are you sure you want to remove this staff account?',
    confirmText: 'Remove Account',
    variant: 'danger',
  });
  if (!confirmed) return;
  try {
    await api.delete(`/admin/users/${id}`);
    users.value = users.value.filter(u => u.user_id !== id);
    const msg = 'Staff account deleted successfully.';
    successMsg.value = msg;
    toast.success(msg);
    editingUser.value = null;
  } catch (err) {
    const msg = err.response?.data?.message || 'Failed to delete user.';
    toast.error(msg);
  }
}

let realtimeUnsubs = [];
let autoRefreshTimer = null;

onMounted(async () => {
  await fetchBranches();
  await fetchUsers();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('user', () => fetchUsers()),
  ];
  autoRefreshTimer = setInterval(() => {
    if (typeof document !== 'undefined' && !document.hidden) {
      fetchUsers();
    }
  }, 10000);
});

onUnmounted(() => {
  realtimeUnsubs.forEach(unsub => unsub && unsub());
  if (autoRefreshTimer) clearInterval(autoRefreshTimer);
});
</script>
