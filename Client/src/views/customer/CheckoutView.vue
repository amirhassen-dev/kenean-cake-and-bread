<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-6 sm:py-8 space-y-6">

      <!-- 1. CLEAN HEADER + SINGLE-LINE CONTEXT BAR -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6DED3] dark:border-[#382318] pb-5">
        <div>
          <router-link
            to="/cart"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] transition mb-2"
          >
            <SvgIcon name="arrow-left" class="w-4 h-4" />
            <span>{{ localeStore.t('back_to_bag') }}</span>
          </router-link>
          <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight">
            {{ localeStore.t('checkout_title') }}
          </h1>
        </div>

        <!-- Single Compact Context Bar (Branch + Optional Reset Draft) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <div
            v-if="selectedCheckoutBranchId"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-sm shadow-2xs"
          >
            <span
              class="w-2 h-2 rounded-full shrink-0"
              :class="isBranchShoppingEnabled ? 'bg-[#387A54]' : 'bg-[#DE1B54]'"
            ></span>
            <span class="text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ቅርንጫፍ:' : 'Branch:' }}</span>
            <strong class="text-[#29231F] dark:text-[#FAF3EE] font-semibold">
              {{ localeStore.tBranch(currentBranchName) }}
            </strong>
            <button
              type="button"
              @click="branchStore.openPicker()"
              class="text-[#DE1B54] font-bold hover:underline ml-1 cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ቀይር' : 'Change' }}
            </button>
          </div>

          <button
            v-if="hasRestoredDraft && cartItems.length > 0"
            type="button"
            @click="clearSavedDraft"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-xs font-semibold text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] hover:border-[#DE1B54] transition cursor-pointer"
          >
            <SvgIcon name="refresh-cw" class="w-3.5 h-3.5" />
            <span>{{ localeStore.isAmharic ? 'ቅጹን አጽዳ' : 'Reset draft' }}</span>
          </button>
        </div>
      </div>

      <!-- Branch Required Card (Only shown when user came in "All Branches" mode) -->
      <div
        v-if="!selectedCheckoutBranchId && cartItems.length > 0"
        class="bg-white dark:bg-[#1E120B] border border-[#DE1B54]/40 rounded-3xl p-5 sm:p-6 shadow-xs space-y-4"
      >
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-2xl bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] flex items-center justify-center shrink-0">
              <SvgIcon name="store" class="w-5 h-5" />
            </div>
            <div>
              <h2 class="font-heading font-bold text-lg text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'ትዕዛዝዎን የሚያዘጋጅ ቅርንጫፍ ይምረጡ' : 'Choose Your Dessie Bakery Branch' }}
              </h2>
              <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
                {{ localeStore.isAmharic
                  ? 'ትዕዛዝ ለማስገባት ኬኩን ወይም ዳቦውን የሚያዘጋጅልዎትን ቅርንጫፍ ከታች ይምረጡ።'
                  : 'Select which branch will prepare your order for pickup or Dessie delivery.' }}
              </p>
            </div>
          </div>
          <button
            type="button"
            @click="branchStore.openPicker()"
            class="px-4 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-xl transition cursor-pointer shrink-0"
          >
            {{ localeStore.isAmharic ? 'ቅርንጫፎችን ይመልከቱ' : 'Browse Branches' }}
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 pt-1">
          <button
            v-for="b in (branchStore.branches || [])"
            :key="b.branch_id"
            type="button"
            @click="setCheckoutBranch(b.branch_id)"
            class="p-4 rounded-2xl text-left border transition cursor-pointer bg-[#F8F3EA]/60 dark:bg-[#251710] hover:border-[#DE1B54]"
            :class="selectedCheckoutBranchId === b.branch_id
              ? 'border-[#DE1B54] ring-1 ring-[#DE1B54]'
              : 'border-[#E6DED3] dark:border-[#382318]'"
          >
            <div class="font-bold text-sm text-[#29231F] dark:text-[#FAF3EE] flex items-center justify-between gap-2">
              <span>{{ localeStore.tBranch(b.branch_name) }}</span>
              <span class="text-xs text-[#387A54] font-semibold shrink-0">● Open</span>
            </div>
            <div class="text-xs text-[#786B60] dark:text-[#C5B7AF] mt-1 line-clamp-1">
              {{ b.address || `${b.city || 'Dessie'}, Ethiopia` }}
            </div>
          </button>
        </div>
      </div>

      <!-- Branch Shopping Paused Warning -->
      <div
        v-else-if="selectedCheckoutBranchId && !isBranchShoppingEnabled && cartItems.length > 0"
        class="p-4 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-[#DE1B54] dark:text-rose-300"
      >
        <div class="flex items-center gap-2.5 font-semibold">
          <SvgIcon name="x-circle" class="w-5 h-5 shrink-0" />
          <span>{{ localeStore.isAmharic ? 'ይቅርታ፣ ይህ ቅርንጫፍ በአሁኑ ጊዜ ትዕዛዝ አይቀበልም።' : 'Sorry, this branch is currently unavailable for online orders.' }}</span>
        </div>
        <button
          type="button"
          @click="branchStore.openPicker()"
          class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white rounded-xl font-bold text-sm cursor-pointer transition shrink-0"
        >
          {{ localeStore.t('switch_branch') }}
        </button>
      </div>

      <!-- Empty Bag State -->
      <div
        v-if="cartItems.length === 0"
        class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-12 text-center space-y-4 max-w-xl mx-auto my-6"
      >
        <SvgIcon name="shopping-bag" class="w-12 h-12 mx-auto text-[#DE1B54]" />
        <h2 class="text-2xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
          {{ localeStore.t('empty_bag_checkout') }}
        </h2>
        <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] max-w-sm mx-auto">
          {{ localeStore.t('empty_bag_sub') }}
        </p>
        <div class="pt-2">
          <router-link
            to="/shop"
            class="inline-flex items-center px-6 py-3 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full shadow-xs transition"
          >
            {{ localeStore.t('browse_menu') }}
          </router-link>
        </div>
      </div>

      <!-- 2. TWO-COLUMN SIMPLE CHECKOUT -->
      <form v-else @submit.prevent="handlePlaceOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- LEFT COLUMN: ONE CALM ORDER DETAILS CARD (Account-Tracked + Delivery/Pickup + Address) -->
        <div class="lg:col-span-7 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-8 space-y-7 shadow-2xs">

          <!-- A. Quiet Auto-Tracked Customer Account Strip (No forced contact form!) -->
          <div class="rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] p-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-white dark:bg-[#1A0F09] border border-[#E6DED3] dark:border-[#382318] flex items-center justify-center text-[#553B2D] dark:text-[#E8D8C4] shrink-0">
                  <SvgIcon name="user" class="w-4 h-4" />
                </div>
                <div class="min-w-0">
                  <div class="text-xs font-semibold text-[#786B60] dark:text-[#C5B7AF]">
                    {{ localeStore.isAmharic ? 'ከመለያዎ የተወሰደ መረጃ' : 'Ordering with your account' }}
                  </div>
                  <div class="text-sm sm:text-base font-bold text-[#29231F] dark:text-[#FAF3EE] truncate">
                    <span>{{ trackedDisplayName }}</span>
                    <span v-if="trackedDisplayPhone" class="text-[#553B2D] dark:text-[#C5B7AF] font-medium">
                      · {{ trackedDisplayPhone }}
                    </span>
                    <span v-else class="text-[#DE1B54] font-semibold">
                      · {{ localeStore.isAmharic ? 'ስልክ ቁጥር ያስፈልጋል' : 'Add phone number' }}
                    </span>
                  </div>
                </div>
              </div>

              <button
                v-if="hasValidAccountContact"
                type="button"
                @click="toggleRecipientEdit"
                class="text-xs sm:text-sm font-semibold text-[#DE1B54] hover:underline cursor-pointer shrink-0"
              >
                {{ editingContact
                  ? (localeStore.isAmharic ? 'የራሴን መለያ ተጠቀም' : 'Use my account')
                  : (localeStore.isAmharic ? 'ለሌላ ሰው ይላክ?' : 'Different recipient?') }}
              </button>
            </div>

            <!-- Only expanded if user chooses "Different recipient?" OR account lacks valid phone -->
            <div v-if="editingContact || !hasValidAccountContact" class="pt-3 border-t border-[#E6DED3] dark:border-[#382318] space-y-3">
              <p v-if="!hasValidAccountContact" class="text-xs text-[#786B60] dark:text-[#C5B7AF]">
                {{ localeStore.isAmharic
                  ? 'መለያዎ የተሟላ የኢትዮጵያ ስልክ ቁጥር ስለሌለው ለአድራሻ ማረጋገጫ ስልክዎን ያስገቡ።'
                  : 'Your profile needs a valid Ethiopian mobile number so our driver or branch can reach you.' }}
              </p>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-semibold text-[#553B2D] dark:text-[#C5B7AF] mb-1">
                    {{ localeStore.t('full_name_req') }} *
                  </label>
                  <input
                    v-model="customer.name"
                    type="text"
                    :placeholder="localeStore.isAmharic ? 'ምሳሌ፡ ሳራ መንግስቱ' : 'e.g. Sara Mengistu'"
                    class="w-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-3.5 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[44px]"
                    required
                  />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-[#553B2D] dark:text-[#C5B7AF] mb-1">
                    {{ localeStore.t('phone_req') }} *
                  </label>
                  <input
                    v-model="customer.phone"
                    type="tel"
                    :placeholder="localeStore.isAmharic ? '09XX XXX XXX' : '09XX XXX XXX or 07XX XXX XXX'"
                    class="w-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-3.5 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[44px]"
                    required
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- B. Delivery vs Pickup + Time Window -->
          <div class="space-y-4">
            <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? '1. እንዴት መረከብ ይፈልጋሉ?' : '1. Delivery or Pickup' }}
            </h2>

            <!-- Clean Segmented Switcher -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-1.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318]">
              <button
                type="button"
                @click="setMethod('Delivery')"
                class="py-3 px-4 min-h-[48px] rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                :class="fulfillmentMethod === 'Delivery'
                  ? 'bg-[#DE1B54] text-white shadow-xs'
                  : 'text-[#553B2D] dark:text-[#C5B7AF] hover:text-[#29231F] dark:hover:text-white'"
              >
                <SvgIcon name="truck" class="w-4 h-4" />
                <span>{{ localeStore.isAmharic ? 'በደሴ ውስጥ ማድረስ' : 'Delivery in Dessie' }}</span>
              </button>

              <button
                type="button"
                @click="setMethod('Pickup')"
                class="py-3 px-4 min-h-[48px] rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 cursor-pointer"
                :class="fulfillmentMethod === 'Pickup'
                  ? 'bg-[#DE1B54] text-white shadow-xs'
                  : 'text-[#553B2D] dark:text-[#C5B7AF] hover:text-[#29231F] dark:hover:text-white'"
              >
                <SvgIcon name="store" class="w-4 h-4" />
                <span>{{ localeStore.isAmharic ? 'ከቅርንጫፍ መውሰድ (ነፃ)' : 'Branch Pickup (Free)' }}</span>
              </button>
            </div>

            <!-- Time Window Selector -->
            <div class="space-y-2.5 pt-1">
              <div class="flex items-center justify-between">
                <label class="text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] flex items-center gap-1.5">
                  <SvgIcon name="clock" class="w-4 h-4 text-[#DE1B54]" />
                  <span>{{ fulfillmentMethod === 'Pickup' ? localeStore.t('pref_pickup_window') : localeStore.t('pref_delivery_window') }}</span>
                </label>
                <span class="text-xs font-medium text-[#786B60] dark:text-[#C5B7AF]">
                  {{ localeStore.isAmharic ? 'ትኩስ የሚወጣበት ሰዓት' : 'Fresh batch slot' }}
                </span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" data-testid="pickup-time-selector">
                <button
                  type="button"
                  v-for="slot in timeSlots"
                  :key="slot.value"
                  @click="selectedTimeSlot = slot.value"
                  :data-testid="`time-slot-${slot.key}`"
                  class="p-3.5 rounded-2xl text-left transition border cursor-pointer flex flex-col justify-between gap-1"
                  :class="selectedTimeSlot === slot.value
                    ? 'bg-[#FFF5F7] dark:bg-[#341822] border-[#DE1B54] ring-1 ring-[#DE1B54] text-[#29231F] dark:text-white'
                    : 'bg-[#FAF7F3] dark:bg-[#241710] border-[#E6DED3] dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54]/50'"
                >
                  <div class="flex items-center justify-between w-full">
                    <span class="text-sm font-bold flex items-center gap-1.5">
                      <SvgIcon :name="slot.icon" class="w-4 h-4" :class="selectedTimeSlot === slot.value ? 'text-[#DE1B54]' : 'text-[#786B60]'" />
                      <span>{{ slot.period }}</span>
                    </span>
                    <span
                      class="w-4 h-4 rounded-full flex items-center justify-center shrink-0"
                      :class="selectedTimeSlot === slot.value ? 'bg-[#DE1B54] text-white' : 'border border-[#D5C9BC] dark:border-[#4A3124]'"
                    >
                      <SvgIcon v-if="selectedTimeSlot === slot.value" name="check" class="w-2.5 h-2.5 text-white" />
                    </span>
                  </div>
                  <div class="text-sm font-semibold" :class="selectedTimeSlot === slot.value ? 'text-[#DE1B54]' : 'text-[#553B2D] dark:text-[#E8D8C4]'">
                    {{ slot.time }}
                  </div>
                </button>
              </div>
            </div>
          </div>

          <!-- C. Where to Deliver (OR Branch Counter Address when Pickup) -->
          <div class="pt-6 border-t border-[#EFE6DA] dark:border-[#382318] space-y-4">
            <template v-if="fulfillmentMethod === 'Pickup'">
              <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? '2. የቅርንጫፍ መውሰጃ ቦታ' : '2. Pickup Counter Details' }}
              </h2>

              <div class="p-4 sm:p-5 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] space-y-2 text-sm">
                <div v-if="!selectedCheckoutBranchId" class="text-[#553B2D] dark:text-[#E8D8C4] font-medium">
                  {{ localeStore.isAmharic ? 'እባክዎ ከላይ ቅርንጫፍ ይምረጡ።' : 'Please select a branch above to view pickup address and hours.' }}
                </div>
                <template v-else>
                  <div class="font-bold text-[#29231F] dark:text-[#FAF3EE] flex items-center gap-2">
                    <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                    <span>{{ localeStore.tBranch(currentBranchName) }}</span>
                  </div>
                  <p class="text-[#553B2D] dark:text-[#C5B7AF] pl-6">
                    {{ branchDetails?.address || currentBranchAddress }}
                  </p>
                  <div class="flex flex-wrap gap-x-5 gap-y-1 pl-6 text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
                    <span>{{ localeStore.t('daily_hours') }}: {{ branchDetails?.opening_hours || '07:00 – 21:00' }}</span>
                    <span>{{ localeStore.t('branch_phone') }}: {{ branchDetails?.phone || '+251 911 123 456' }}</span>
                  </div>
                  <p class="text-xs sm:text-sm text-[#387A54] dark:text-emerald-400 font-semibold pl-6 pt-1">
                    {{ localeStore.t('free_pickup_notice') }}
                  </p>
                </template>
              </div>
            </template>

            <template v-else>
              <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.isAmharic ? '2. የማድረሻ አድራሻ (ደሴ)' : '2. Delivery Address' }}
                </h2>
                <button
                  v-if="authStore.isAuthenticated && savedAddresses.length > 0"
                  type="button"
                  @click="addressMode = addressMode === 'saved' ? 'custom' : 'saved'"
                  class="text-sm font-semibold text-[#DE1B54] hover:underline cursor-pointer"
                >
                  {{ addressMode === 'saved' ? localeStore.t('enter_new_address') : localeStore.t('pick_saved_address') }}
                </button>
              </div>

              <!-- Saved Addresses Picker -->
              <div v-if="authStore.isAuthenticated && savedAddresses.length > 0 && addressMode === 'saved'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button
                  v-for="addr in savedAddresses"
                  :key="addr.address_id"
                  type="button"
                  @click="selectSavedAddress(addr)"
                  class="p-4 rounded-2xl border text-left transition cursor-pointer flex flex-col justify-between gap-2"
                  :class="selectedAddressId === addr.address_id
                    ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]/40 ring-1 ring-[#DE1B54]'
                    : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] hover:border-[#DE1B54]/50'"
                >
                  <div class="space-y-1">
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-bold text-sm text-[#29231F] dark:text-[#FAF3EE] flex items-center gap-1.5">
                        <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
                        <span>{{ addr.city || addr.region || currentBranchCity }}</span>
                      </span>
                      <span v-if="addr.is_default" class="text-xs font-semibold text-[#DE1B54]">
                        {{ localeStore.t('default_badge') }}
                      </span>
                    </div>
                    <p class="text-sm text-[#553B2D] dark:text-[#E8D8C4] line-clamp-2">{{ addr.street }}</p>
                  </div>
                </button>
              </div>

              <!-- Zone + Street Inputs -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] mb-1.5">
                    {{ localeStore.isAmharic ? 'የደሴ ማድረሻ ሰፈር / ዞን' : 'Delivery Area / Zone' }} <span class="text-[#DE1B54]">*</span>
                  </label>
                  <div v-if="!selectedCheckoutBranchId" class="p-3 rounded-xl bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] text-sm text-[#786B60]">
                    {{ localeStore.isAmharic ? 'መጀመሪያ ቅርንጫፍ ይምረጡ' : 'Select branch above first' }}
                  </div>
                  <div v-else-if="loadingZones" class="text-sm text-[#786B60] py-2.5">
                    {{ localeStore.t('loading_zones') }}
                  </div>
                  <select
                    v-else
                    v-model="selectedZoneId"
                    @change="onZoneChange"
                    class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl px-3.5 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[46px]"
                    required
                  >
                    <option value="" disabled>
                      {{ localeStore.isAmharic ? `-- በ${currentBranchCity === 'Dessie' ? 'ደሴ' : currentBranchCity} ዞን ይምረጡ --` : `-- Choose area in ${currentBranchCity} --` }}
                    </option>
                    <option v-for="zone in activeZones" :key="zone.zone_id" :value="zone.zone_id">
                      {{ zone.zone_name }} — {{ subtotal >= 1000 ? (localeStore.isAmharic ? 'ነፃ (ከ1,000 ብር በላይ)' : 'Free (over ETB 1,000)') : `ETB ${zone.delivery_fee}` }}
                    </option>
                    <option value="outside">
                      {{ localeStore.isAmharic ? `ከ${currentBranchCity === 'Dessie' ? 'ደሴ' : currentBranchCity} ክልል ውጭ` : `Outside ${currentBranchCity} coverage` }}
                    </option>
                  </select>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] mb-1.5">
                    {{ localeStore.isAmharic ? 'ትክክለኛ ሰፈር / መለያ ቦታ' : 'Street / Landmark / House No.' }} <span class="text-[#DE1B54]">*</span>
                  </label>
                  <input
                    v-model="customer.address"
                    type="text"
                    :placeholder="localeStore.isAmharic ? 'ምሳሌ፡ ፒያሳ፣ አራዳ አካባቢ፣ ቤት ቁ. 12' : `e.g. Piazza, Near Arada, Kebele 03`"
                    class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl px-3.5 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none min-h-[46px]"
                    required
                  />
                </div>
              </div>

              <!-- Outside Zone Warning -->
              <div
                v-if="selectedZoneId === 'outside'"
                class="p-4 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-800 rounded-2xl text-sm text-[#8B3029] dark:text-rose-200 space-y-2.5"
              >
                <p class="font-semibold">
                  {{ localeStore.isAmharic
                    ? `${localeStore.tBranch(currentBranchName)} ከደሴ የማድረሻ ክልል ውጭ አያደርስም። ከቅርንጫፉ በነፃ መውሰድ ይችላሉ።`
                    : `${currentBranchName} only delivers within ${currentBranchCity} zones. You can switch to free Shop Pickup instead.` }}
                </p>
                <button
                  type="button"
                  @click="setMethod('Pickup')"
                  class="px-4 py-2 bg-[#DE1B54] hover:bg-[#C51345] text-white rounded-xl font-bold text-sm cursor-pointer transition"
                >
                  {{ localeStore.t('switch_to_pickup') }}
                </button>
              </div>

              <label v-if="authStore.isAuthenticated && addressMode === 'custom'" class="inline-flex items-center gap-2 text-sm text-[#553B2D] dark:text-[#C5B7AF] cursor-pointer">
                <input
                  type="checkbox"
                  v-model="saveAddressForLater"
                  class="rounded border-[#D5C9BC] text-[#DE1B54] focus:ring-[#DE1B54]"
                />
                <span>{{ localeStore.t('save_address_label') }}</span>
              </label>
            </template>

            <!-- Quiet Optional Order Note Toggle -->
            <div class="pt-1">
              <button
                v-if="!showOrderNotes"
                type="button"
                @click="showOrderNotes = true"
                class="text-sm font-semibold text-[#553B2D] dark:text-[#C5B7AF] hover:text-[#DE1B54] transition cursor-pointer inline-flex items-center gap-1.5"
              >
                <SvgIcon name="plus" class="w-4 h-4" />
                <span>{{ localeStore.isAmharic ? 'ተጨማሪ መልእክት ወይም ማብራሪያ ያክሉ (አማራጭ)' : 'Add delivery or pickup note (optional)' }}</span>
              </button>

              <div v-else class="space-y-1.5">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ fulfillmentMethod === 'Delivery' ? localeStore.t('delivery_instructions') : localeStore.t('order_notes_label') }}
                  </label>
                  <button
                    v-if="!customer.notes"
                    type="button"
                    @click="showOrderNotes = false"
                    class="text-xs text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'ደብቅ' : 'Hide' }}
                  </button>
                </div>
                <textarea
                  v-model="customer.notes"
                  rows="2"
                  :placeholder="fulfillmentMethod === 'Delivery' ? localeStore.t('instructions_placeholder') : localeStore.t('pickup_notes_placeholder')"
                  class="w-full bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl p-3 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none transition"
                ></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN: ORDER SUMMARY + CLEAN ETHIOPIAN PAYMENT (NO DUPLICATES, RESTRAINED PALETTE) -->
        <div class="lg:col-span-5 lg:sticky lg:top-24 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-7 space-y-6 shadow-2xs">

          <!-- Order Summary Header -->
          <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
            <h2 class="text-lg font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.t('order_summary') }} ({{ cartItems.length }})
            </h2>
            <button
              type="button"
              @click="recheckStock"
              :disabled="cartStore.isRevalidating"
              class="text-xs sm:text-sm font-semibold text-[#DE1B54] hover:underline flex items-center gap-1 cursor-pointer disabled:opacity-50"
            >
              <SvgIcon name="refresh-cw" class="w-3.5 h-3.5" :class="{ 'animate-spin': cartStore.isRevalidating }" />
              <span>{{ cartStore.isRevalidating ? localeStore.t('checking_stock') : (localeStore.isAmharic ? 'ክምችት አረጋግጥ' : 'Refresh stock') }}</span>
            </button>
          </div>

          <!-- Items Review List -->
          <div class="space-y-3.5 divide-y divide-[#EFE6DA] dark:divide-[#382318] max-h-60 overflow-y-auto pr-1">
            <div
              v-for="item in cartItems"
              :key="item.product_id"
              class="pt-3.5 first:pt-0 flex items-center justify-between gap-3"
            >
              <div class="flex items-center gap-3 min-w-0">
                <img
                  :src="item.image_url || 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=100'"
                  :alt="item.product_name"
                  class="w-12 h-12 rounded-xl object-cover border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] shrink-0"
                />
                <div class="min-w-0">
                  <div class="font-bold text-sm text-[#29231F] dark:text-[#FAF3EE] truncate">
                    {{ localeStore.tProduct(item.product_name) }}
                  </div>
                  <div class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
                    {{ localeStore.isAmharic ? `${Number(item.price).toLocaleString()} ብር` : `ETB ${Number(item.price).toLocaleString()}` }} &times; {{ item.quantity }}
                  </div>
                  <div
                    v-if="item.isSoldOut || (item.available !== undefined && item.available <= 0)"
                    class="text-xs font-bold text-[#DE1B54] mt-0.5"
                  >
                    {{ localeStore.t('sold_out_at') }} {{ localeStore.tBranch(currentBranchName) }}
                  </div>
                  <div
                    v-else-if="item.available !== undefined && item.available <= 3"
                    class="text-xs font-semibold text-[#553B2D] dark:text-[#E8D8C4] mt-0.5"
                  >
                    {{ localeStore.t('only_left').replace('{count}', item.available) }}
                  </div>
                </div>
              </div>

              <div class="font-bold text-sm text-[#29231F] dark:text-[#FAF3EE] shrink-0">
                {{ localeStore.isAmharic ? `${(item.price * item.quantity).toLocaleString()} ብር` : `ETB ${(item.price * item.quantity).toLocaleString()}` }}
              </div>
            </div>
          </div>

          <!-- Totals -->
          <div class="space-y-2 pt-3 border-t border-[#EFE6DA] dark:border-[#382318] text-sm">
            <div class="flex justify-between items-center text-[#786B60] dark:text-[#C5B7AF]">
              <span>{{ localeStore.t('subtotal') }}</span>
              <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? `${subtotal.toLocaleString()} ብር` : `ETB ${subtotal.toLocaleString()}` }}
              </span>
            </div>

            <div class="flex justify-between items-center text-[#786B60] dark:text-[#C5B7AF]">
              <span>{{ localeStore.t('delivery_fee') }}</span>
              <span class="font-semibold" :class="actualDeliveryFee === 0 ? 'text-[#387A54] dark:text-emerald-400' : 'text-[#29231F] dark:text-[#FAF3EE]'">
                {{ fulfillmentMethod === 'Delivery'
                  ? (actualDeliveryFee === 0 ? localeStore.t('free_over_1000') : (localeStore.isAmharic ? `${actualDeliveryFee} ብር` : `ETB ${actualDeliveryFee}`))
                  : (localeStore.isAmharic ? '0 ብር (ከቅርንጫፍ)' : 'ETB 0 (Pickup)') }}
              </span>
            </div>

            <div v-if="discount > 0" class="flex justify-between items-center text-[#387A54] dark:text-emerald-400">
              <span>{{ localeStore.t('promo_discount') }}</span>
              <span class="font-semibold">- {{ localeStore.isAmharic ? `${discount.toLocaleString()} ብር` : `ETB ${discount.toLocaleString()}` }}</span>
            </div>

            <div class="pt-3 border-t border-[#EFE6DA] dark:border-[#382318] flex justify-between items-baseline">
              <span class="text-base font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.t('grand_total') }}</span>
              <span class="text-2xl sm:text-3xl font-heading font-bold text-[#DE1B54]">
                {{ localeStore.isAmharic ? `${grandTotal.toLocaleString()} ብር` : `ETB ${grandTotal.toLocaleString()}` }}
              </span>
            </div>
          </div>

          <!-- Streamlined Payment Method (Restrained Kenean Palette, No Duplicate Copy Boxes) -->
          <div class="space-y-4 pt-3 border-t border-[#EFE6DA] dark:border-[#382318]">
            <h3 class="text-base font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.t('select_payment_method') }}
            </h3>

            <!-- 3 Clean Options -->
            <div class="grid grid-cols-3 gap-2">
              <button
                type="button"
                @click="paymentMethod = 'telebirr'"
                class="py-3 px-1.5 sm:px-2.5 rounded-2xl border text-center transition cursor-pointer flex flex-col items-center gap-1 min-w-0"
                :class="paymentMethod === 'telebirr'
                  ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] ring-1 ring-[#DE1B54]'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:border-[#DE1B54]/50'"
              >
                <SvgIcon name="smartphone" class="w-4 h-4" />
                <span class="text-xs sm:text-sm font-bold">Telebirr</span>
              </button>

              <button
                type="button"
                @click="paymentMethod = 'cbe_birr'"
                class="py-3 px-1.5 sm:px-2.5 rounded-2xl border text-center transition cursor-pointer flex flex-col items-center gap-1 min-w-0"
                :class="paymentMethod === 'cbe_birr'
                  ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] ring-1 ring-[#DE1B54]'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:border-[#DE1B54]/50'"
              >
                <SvgIcon name="landmark" class="w-4 h-4" />
                <span class="text-xs sm:text-sm font-bold">CBE Birr</span>
              </button>

              <button
                type="button"
                @click="paymentMethod = 'cod'"
                class="py-3 px-1.5 sm:px-2.5 rounded-2xl border text-center transition cursor-pointer flex flex-col items-center gap-1 min-w-0"
                :class="paymentMethod === 'cod'
                  ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] ring-1 ring-[#DE1B54]'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] text-[#553B2D] dark:text-[#E8D8C4] hover:border-[#DE1B54]/50'"
              >
                <SvgIcon name="coins" class="w-4 h-4" />
                <span class="text-xs sm:text-sm font-bold">{{ localeStore.isAmharic ? 'ጥሬ ገንዘብ' : 'Cash' }}</span>
              </button>
            </div>

            <!-- Unified Payment Transfer & Receipt Panel (Telebirr / CBE) -->
            <div
              v-if="paymentMethod === 'cbe_birr' || paymentMethod === 'telebirr'"
              class="p-4 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] space-y-4"
            >
              <!-- Clean Single Account + Amount Strip -->
              <div class="p-3.5 rounded-xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] space-y-3">
                <div class="flex items-center justify-between gap-2">
                  <div class="min-w-0">
                    <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">
                      {{ activePaymentDetails.numberLabel }} · {{ activePaymentDetails.holderValue }}
                    </div>
                    <div class="font-mono text-base sm:text-lg font-bold text-[#29231F] dark:text-[#FAF3EE] select-all mt-0.5">
                      {{ activePaymentDetails.numberValue }}
                    </div>
                  </div>
                  <button
                    type="button"
                    data-testid="copy-active-account-btn"
                    @click="copyToClipboard(activePaymentDetails.numberValue, 'active_account', activePaymentDetails.holderValue)"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold border transition cursor-pointer shrink-0"
                    :class="copiedKey === 'active_account'
                      ? 'bg-[#387A54] text-white border-[#387A54]'
                      : 'bg-[#F8F3EA] dark:bg-[#2A1810] hover:bg-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE] hover:text-white border-[#E6DED3] dark:border-[#382318]'"
                  >
                    <SvgIcon :name="copiedKey === 'active_account' ? 'check' : 'copy'" class="w-3.5 h-3.5" />
                    <span>{{ copiedKey === 'active_account' ? localeStore.t('copied_badge') : (localeStore.isAmharic ? 'ቁጥሩን ቅዳ' : 'Copy') }}</span>
                  </button>
                </div>

                <div class="pt-2.5 border-t border-[#EFE6DA] dark:border-[#382318] flex items-center justify-between text-sm">
                  <span class="text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'የሚከፈል መጠን' : 'Amount to send' }}</span>
                  <div class="flex items-center gap-2">
                    <strong class="text-[#DE1B54]">
                      {{ localeStore.isAmharic ? `${grandTotal.toLocaleString()} ብር` : `ETB ${grandTotal.toLocaleString()}` }}
                    </strong>
                    <button
                      type="button"
                      data-testid="copy-amount-btn"
                      @click="copyToClipboard(String(grandTotal), 'amount', 'Order Amount')"
                      class="text-xs font-semibold text-[#553B2D] dark:text-[#C5B7AF] hover:text-[#DE1B54] underline cursor-pointer"
                    >
                      {{ copiedKey === 'amount' ? localeStore.t('copied_badge') : (localeStore.isAmharic ? 'ቅዳ' : 'Copy') }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Receipt Screenshot Upload -->
              <div class="space-y-2">
                <div class="flex items-center justify-between text-xs sm:text-sm">
                  <span class="font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.isAmharic ? 'የክፍያ ስክሪንሾት ያያይዙ' : 'Attach Payment Screenshot' }} <span class="text-[#DE1B54]">*</span>
                  </span>
                  <span class="text-xs text-[#786B60] dark:text-[#C5B7AF]">JPG / PNG</span>
                </div>

                <input
                  ref="receiptFileInputRef"
                  type="file"
                  accept="image/jpeg,image/png,image/jpg,image/webp"
                  @change="handleScreenshotFile"
                  class="hidden"
                  data-testid="receipt-file-input"
                />

                <!-- Dropzone -->
                <div
                  v-if="!screenshotPreview"
                  role="button"
                  tabindex="0"
                  @click="triggerFileBrowse"
                  @keydown.enter.prevent="triggerFileBrowse"
                  @keydown.space.prevent="triggerFileBrowse"
                  @dragover.prevent="isDraggingReceipt = true"
                  @dragleave.prevent="isDraggingReceipt = false"
                  @drop.prevent="handleScreenshotDrop"
                  class="p-5 border-2 border-dashed rounded-2xl text-center transition cursor-pointer bg-white dark:bg-[#1E120B] select-none"
                  :class="isDraggingReceipt
                    ? 'border-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]/60'
                    : 'border-[#D5C9BC] dark:border-[#4A3124] hover:border-[#DE1B54]'"
                >
                  <SvgIcon name="camera" class="w-6 h-6 mx-auto text-[#DE1B54] mb-1.5" />
                  <div class="text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ localeStore.t('drop_receipt_hint') }}
                  </div>
                </div>

                <!-- Preview Card -->
                <div
                  v-else
                  class="p-3 bg-white dark:bg-[#1E120B] rounded-2xl border flex items-center justify-between gap-3"
                  :class="receiptUploadError
                    ? 'border-[#DE1B54]'
                    : (uploadedScreenshotUrl ? 'border-[#387A54]' : 'border-[#E6DED3] dark:border-[#382318]')"
                >
                  <div class="flex items-center gap-3 min-w-0">
                    <button
                      type="button"
                      @click="isReceiptPreviewOpen = true"
                      class="relative w-14 h-14 rounded-xl overflow-hidden border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] shrink-0 group cursor-pointer"
                      :title="localeStore.t('receipt_zoom_hint')"
                    >
                      <img :src="screenshotPreview" alt="Receipt preview" class="w-full h-full object-cover" />
                    </button>

                    <div class="min-w-0">
                      <div class="text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] truncate max-w-[160px]">
                        {{ screenshotFileName || 'receipt.jpg' }}
                      </div>
                      <div v-if="isUploadingScreenshot" class="text-xs font-semibold text-[#DE1B54]">
                        {{ localeStore.t('receipt_uploading') }}
                      </div>
                      <div v-else-if="receiptUploadError" class="flex items-center gap-2 text-xs font-semibold text-[#DE1B54]">
                        <span>{{ localeStore.t('receipt_upload_failed') }}</span>
                        <button type="button" @click="retryScreenshotUpload" class="underline cursor-pointer">
                          {{ localeStore.t('receipt_retry') }}
                        </button>
                      </div>
                      <div v-else-if="uploadedScreenshotUrl" class="text-xs font-semibold text-[#387A54] dark:text-emerald-400">
                        ✓ {{ localeStore.t('receipt_uploaded_ready') }}
                      </div>
                    </div>
                  </div>

                  <div class="flex items-center gap-2 shrink-0">
                    <button
                      type="button"
                      @click="triggerFileBrowse"
                      class="text-xs font-semibold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] px-2.5 py-1.5 rounded-lg bg-[#F8F3EA] dark:bg-[#241710] cursor-pointer"
                    >
                      {{ localeStore.t('replace_btn') }}
                    </button>
                    <button
                      type="button"
                      @click="removeScreenshot"
                      class="text-xs font-semibold text-[#DE1B54] hover:underline cursor-pointer"
                    >
                      {{ localeStore.t('remove_receipt_btn') }}
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cash Helper Line -->
            <div
              v-else
              class="p-4 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] text-sm text-[#553B2D] dark:text-[#E8D8C4]"
            >
              {{ fulfillmentMethod === 'Pickup'
                ? (localeStore.isAmharic ? 'ትዕዛዝዎን ከቅርንጫፉ ሲረከቡ በጥሬ ገንዘብ ይክፈሉ።' : 'Pay in cash when picking up your order at the branch counter.')
                : (localeStore.isAmharic ? 'ትዕዛዙ ሲደርስዎት በጥሬ ገንዘብ ይክፈሉ።' : 'Pay in cash to our Dessie courier when your order arrives.') }}
            </div>
          </div>

          <!-- Error Alert Banner -->
          <div v-if="orderError" class="p-3.5 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 text-sm text-[#8B3029] dark:text-rose-200 rounded-xl flex items-start gap-2">
            <SvgIcon name="alert-triangle" class="w-4 h-4 text-[#DE1B54] shrink-0 mt-0.5" />
            <span>{{ orderError }}</span>
          </div>

          <!-- Place Order CTA -->
          <button
            type="submit"
            :disabled="isSubmitting || (fulfillmentMethod === 'Delivery' && selectedZoneId === 'outside') || cartStore.hasSoldOutItems || (selectedCheckoutBranchId && !isBranchShoppingEnabled)"
            class="w-full py-4 min-h-[52px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm sm:text-base font-bold rounded-2xl shadow-sm transition active:scale-99 cursor-pointer flex items-center justify-center gap-2"
          >
            <SvgIcon v-if="isSubmitting" name="refresh-cw" class="w-4 h-4 animate-spin" />
            <span v-if="!selectedCheckoutBranchId">
              {{ localeStore.isAmharic ? 'እባክዎ መጀመሪያ ቅርንጫፍ ይምረጡ' : 'Select a Branch to Place Order' }}
            </span>
            <span v-else>
              {{ isSubmitting
                ? localeStore.t('confirming_bakery')
                : (localeStore.isAmharic
                    ? `${localeStore.t('place_order_btn')} · ${grandTotal.toLocaleString()} ብር`
                    : `${localeStore.t('place_order_btn')} · ETB ${grandTotal.toLocaleString()}`) }}
            </span>
          </button>

          <!-- Clean Honest Promise Line -->
          <p class="text-center text-xs text-[#786B60] dark:text-[#C5B7AF]">
            {{ localeStore.isAmharic
              ? 'በደሴ ትኩስ የተጋገረ · በቅርንጫፍ የሚረጋገጥ ትዕዛዝ'
              : 'Freshly baked in Dessie · Live branch verification' }}
          </p>
        </div>
      </form>

      <!-- Full Receipt Preview Lightbox Modal -->
      <div
        v-if="isReceiptPreviewOpen && screenshotPreview"
        @click="isReceiptPreviewOpen = false"
        class="fixed inset-0 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 z-50 cursor-pointer"
      >
        <div
          @click.stop
          class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-3xl max-w-lg w-full p-5 shadow-2xl space-y-4 cursor-default"
        >
          <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-3">
            <h3 class="text-base font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የክፍያ ደረሰኝ ቅድመ እይታ' : 'Payment Receipt Preview' }}
            </h3>
            <button
              type="button"
              @click="isReceiptPreviewOpen = false"
              class="p-1.5 rounded-xl text-[#786B60] hover:text-[#29231F] dark:hover:text-white cursor-pointer"
            >
              <SvgIcon name="x" class="w-4 h-4" />
            </button>
          </div>

          <div class="max-h-[70vh] overflow-auto rounded-2xl bg-[#F8F3EA] dark:bg-[#150A05] p-2 flex items-center justify-center border border-[#E6DED3] dark:border-[#382318]">
            <img
              :src="screenshotPreview"
              alt="Full payment receipt preview"
              class="max-w-full max-h-[64vh] object-contain rounded-xl"
            />
          </div>

          <div class="flex items-center justify-end gap-2 pt-1">
            <button
              type="button"
              @click="isReceiptPreviewOpen = false; triggerFileBrowse();"
              class="px-4 py-2 rounded-xl border border-[#E6DED3] dark:border-[#382318] text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54] cursor-pointer"
            >
              {{ localeStore.t('replace_btn') }}
            </button>
            <button
              type="button"
              @click="isReceiptPreviewOpen = false"
              class="px-4 py-2 rounded-xl bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ዝጋ' : 'Done' }}
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useBranchStore } from '../../stores/branch';
import { useCartStore } from '../../stores/cart';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import api from '../../api';

const router = useRouter();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const authStore = useAuthStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();

const ETHIOPIAN_PHONE_REGEX = /^(?:\+251|0)?[97]\d{8}$/;

// Ethiopian Digital Payment Account Config (Synced with Backend Business Info)
const paymentAccounts = ref({
  cbeAccountNumber: '1000198273645',
  cbeAccountHolder: 'Kenean Cake & Bread Bakery',
  telebirrNumber: '0911223344',
  telebirrName: 'Kenean Cake & Bread Bakery',
});

const copiedKey = ref(null);
let copyResetTimer = null;

async function copyToClipboard(textValue, keyId, label = 'Value') {
  const cleanText = String(textValue || '').trim();
  if (!cleanText) return;

  let copied = false;
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(cleanText);
      copied = true;
    }
  } catch {
    copied = false;
  }

  if (!copied) {
    try {
      const textarea = document.createElement('textarea');
      textarea.value = cleanText;
      textarea.setAttribute('readonly', '');
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();
      copied = document.execCommand('copy');
      document.body.removeChild(textarea);
    } catch {
      copied = false;
    }
  }

  if (copied) {
    copiedKey.value = keyId;
    if (copyResetTimer) clearTimeout(copyResetTimer);
    copyResetTimer = setTimeout(() => {
      if (copiedKey.value === keyId) {
        copiedKey.value = null;
      }
    }, 2500);

    toastStore.success(
      localeStore.isAmharic
        ? `${cleanText} ወደ ቅንጥብ ሰሌዳ ተቀድቷል!`
        : `Copied ${cleanText} (${label}) to clipboard!`
    );
  } else {
    toastStore.warning(
      localeStore.isAmharic
        ? 'መቅዳት አልተቻለም፣ እባክዎ ቁጥሩን በእጅ ይቅዱ።'
        : 'Could not access clipboard automatically. Please select and copy the number.'
    );
  }
}

const activePaymentDetails = computed(() => {
  if (paymentMethod.value === 'cbe_birr') {
    return {
      providerKey: 'cbe',
      numberLabel: localeStore.isAmharic ? 'የሲቢኢ ሂሳብ ቁጥር' : 'CBE Account Number',
      numberValue: paymentAccounts.value.cbeAccountNumber,
      holderValue: paymentAccounts.value.cbeAccountHolder,
    };
  }
  return {
    providerKey: 'telebirr',
    numberLabel: localeStore.isAmharic ? 'የቴሌብር ቁጥር' : 'Telebirr Number',
    numberValue: paymentAccounts.value.telebirrNumber,
    holderValue: paymentAccounts.value.telebirrName,
  };
});

// Payment Screenshot State
const receiptFileInputRef = ref(null);
const screenshotFile = ref(null);
const screenshotPreview = ref(null);
const screenshotFileName = ref('');
const uploadedScreenshotUrl = ref('');
const isUploadingScreenshot = ref(false);
const receiptUploadError = ref(null);
const isDraggingReceipt = ref(false);
const isReceiptPreviewOpen = ref(false);
let activeUploadPromise = null;
let currentPreviewObjectUrl = null;

function revokePreviewUrl() {
  if (currentPreviewObjectUrl) {
    URL.revokeObjectURL(currentPreviewObjectUrl);
    currentPreviewObjectUrl = null;
  }
}

function triggerFileBrowse() {
  if (receiptFileInputRef.value) {
    receiptFileInputRef.value.value = '';
    receiptFileInputRef.value.click();
  }
}

function processSelectedScreenshotFile(file) {
  if (!file) return;

  if (!file.type.match(/^image\/(jpeg|png|jpg|webp)$/i)) {
    toastStore.error(localeStore.isAmharic ? 'እባክዎ ትክክለኛ ምስል ይምረጡ (JPG, PNG, WEBP)።' : 'Please select a valid image file (JPG, PNG, WEBP).');
    return;
  }
  if (file.size > 5 * 1024 * 1024) {
    toastStore.error(localeStore.isAmharic ? 'የምስሉ መጠን ከ 5MB መብለጥ የለበትም።' : 'Screenshot size must not exceed 5MB.');
    return;
  }

  revokePreviewUrl();
  currentPreviewObjectUrl = URL.createObjectURL(file);
  screenshotPreview.value = currentPreviewObjectUrl;
  screenshotFile.value = file;
  screenshotFileName.value = file.name;
  uploadedScreenshotUrl.value = '';
  receiptUploadError.value = null;

  startBackgroundScreenshotUpload(file);
}

function startBackgroundScreenshotUpload(file) {
  isUploadingScreenshot.value = true;
  receiptUploadError.value = null;

  const formData = new FormData();
  formData.append('screenshot', file);

  const uploadTask = api.post('/payments/upload-screenshot', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
    .then((uploadRes) => {
      if (screenshotFile.value === file) {
        uploadedScreenshotUrl.value = uploadRes.data?.path || uploadRes.data?.url || '';
      }
      return uploadedScreenshotUrl.value;
    })
    .catch((err) => {
      if (screenshotFile.value === file) {
        receiptUploadError.value = err.response?.data?.message || 'Upload failed';
      }
      return '';
    })
    .finally(() => {
      if (screenshotFile.value === file) {
        isUploadingScreenshot.value = false;
      }
      if (activeUploadPromise === uploadTask) {
        activeUploadPromise = null;
      }
    });

  activeUploadPromise = uploadTask;
  return uploadTask;
}

function retryScreenshotUpload() {
  if (screenshotFile.value) {
    startBackgroundScreenshotUpload(screenshotFile.value);
  }
}

function handleScreenshotFile(e) {
  const file = e.target.files?.[0];
  processSelectedScreenshotFile(file);
}

function handleScreenshotDrop(e) {
  isDraggingReceipt.value = false;
  const file = e.dataTransfer?.files?.[0];
  processSelectedScreenshotFile(file);
}

function removeScreenshot() {
  revokePreviewUrl();
  screenshotFile.value = null;
  screenshotPreview.value = null;
  screenshotFileName.value = '';
  uploadedScreenshotUrl.value = '';
  receiptUploadError.value = null;
  isUploadingScreenshot.value = false;
  isReceiptPreviewOpen.value = false;
  activeUploadPromise = null;
  if (receiptFileInputRef.value) {
    receiptFileInputRef.value.value = '';
  }
}

// Form States
const fulfillmentMethod = ref(cartStore.fulfillmentMethod || 'Delivery');
const paymentMethod = ref('telebirr');
const baseDeliveryFee = ref(60);
const selectedZoneId = ref(null);
const activeZones = ref([]);
const branchDetails = ref(null);
const isSubmitting = ref(false);
const orderError = ref(null);
const loadingZones = ref(false);
const hasRestoredDraft = ref(false);

// Account-tracked Contact & Optional Notes Toggles
const editingContact = ref(false);
const showOrderNotes = ref(false);

// Address Management
const savedAddresses = ref([]);
const addressMode = ref('saved');
const selectedAddressId = ref(null);
const saveAddressForLater = ref(false);

const timeSlots = computed(() => [
  {
    key: 'morning',
    icon: 'sun',
    period: localeStore.t('time_morning'),
    time: '8:00–11:00 AM',
    value: 'Morning (8:00–11:00 AM)',
  },
  {
    key: 'afternoon',
    icon: 'clock',
    period: localeStore.t('time_afternoon'),
    time: '2:00–5:00 PM',
    value: 'Afternoon (2:00–5:00 PM)',
  },
  {
    key: 'evening',
    icon: 'moon',
    period: localeStore.t('time_evening'),
    time: '5:00–8:00 PM',
    value: 'Evening (5:00–8:00 PM)',
  },
]);
const selectedTimeSlot = ref('Morning (8:00–11:00 AM)');

function normalizeTimeSlot(rawSlot) {
  if (!rawSlot || typeof rawSlot !== 'string') return 'Morning (8:00–11:00 AM)';
  const s = rawSlot.toLowerCase();
  if (s.includes('afternoon') || s.includes('2:00')) return 'Afternoon (2:00–5:00 PM)';
  if (s.includes('evening') || s.includes('5:00–8') || s.includes('05:00 - 08')) return 'Evening (5:00–8:00 PM)';
  return 'Morning (8:00–11:00 AM)';
}

const customer = ref({
  name: '',
  phone: '',
  email: '',
  address: '',
  notes: '',
});

const accountName = computed(() => String(authStore.user?.full_name || '').trim());
const accountPhone = computed(() => String(authStore.user?.phone || '').trim());
const hasValidAccountContact = computed(() => {
  const cleanAccountPhone = accountPhone.value.replace(/[\s\-]/g, '');
  return Boolean(accountName.value) && ETHIOPIAN_PHONE_REGEX.test(cleanAccountPhone);
});

const trackedDisplayName = computed(() => {
  if (editingContact.value && customer.value.name.trim()) {
    return customer.value.name.trim();
  }
  return accountName.value || customer.value.name.trim() || (localeStore.isAmharic ? 'ደንበኛ' : 'Customer');
});

const trackedDisplayPhone = computed(() => {
  if (editingContact.value && customer.value.phone.trim()) {
    return customer.value.phone.trim();
  }
  return accountPhone.value || customer.value.phone.trim() || '';
});

function syncCustomerFromAuth() {
  if (!authStore.user || editingContact.value) return;
  if (accountName.value) customer.value.name = accountName.value;
  if (accountPhone.value) customer.value.phone = accountPhone.value;
  if (authStore.user.email) customer.value.email = authStore.user.email;
}

function toggleRecipientEdit() {
  editingContact.value = !editingContact.value;
  if (!editingContact.value) {
    syncCustomerFromAuth();
  }
}

watch(
  () => authStore.user,
  () => {
    syncCustomerFromAuth();
  },
  { immediate: true, deep: true }
);

// Branch state for checkout
const selectedCheckoutBranchId = ref(
  (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all')
    ? Number(branchStore.selectedBranchId)
    : (cartStore.branchId && cartStore.branchId !== 'all' ? Number(cartStore.branchId) : null)
);

const branchId = computed(() => selectedCheckoutBranchId.value);

const currentBranch = computed(() => {
  if (!selectedCheckoutBranchId.value) return null;
  const bList = branchStore.branches || [];
  return bList.find((b) => b.branch_id === selectedCheckoutBranchId.value) || null;
});

const currentBranchName = computed(() => {
  return currentBranch.value?.branch_name || (selectedCheckoutBranchId.value ? 'Dessie Branch' : (localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች (ደሴ)' : 'All Branches (Dessie)'));
});

const currentBranchCity = computed(() => {
  return currentBranch.value?.city || branchDetails.value?.city || 'Dessie';
});

const currentBranchAddress = computed(() => {
  return currentBranch.value?.address || branchDetails.value?.address || `${currentBranchCity.value}, Ethiopia`;
});

const isBranchShoppingEnabled = computed(() => {
  if (!selectedCheckoutBranchId.value) return true;
  return branchStore.isBranchShoppingEnabled(selectedCheckoutBranchId.value);
});

async function setCheckoutBranch(targetId) {
  const numId = Number(targetId);
  selectedCheckoutBranchId.value = numId;
  branchStore.setSelectedBranch(numId);
  orderError.value = null;
  await Promise.all([
    loadBranchAndZones(numId),
    cartStore.revalidateForBranch(numId),
  ]);
}

const cartItems = computed(() => cartStore.items);
const discount = computed(() => cartStore.discountAmount);

const subtotal = computed(() => {
  return cartItems.value.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity)), 0);
});

const actualDeliveryFee = computed(() => {
  if (fulfillmentMethod.value !== 'Delivery') return 0;
  if (subtotal.value >= 1000) return 0;
  return baseDeliveryFee.value;
});

const grandTotal = computed(() => {
  return Math.max(0, (subtotal.value - discount.value) + actualDeliveryFee.value);
});

// Draft Persistence
const DRAFT_KEY = 'sweetbakes_checkout_draft';

function saveDraftToStorage() {
  try {
    const draft = {
      name: customer.value.name,
      phone: customer.value.phone,
      email: customer.value.email,
      address: customer.value.address,
      notes: customer.value.notes,
      editingContact: editingContact.value,
      fulfillmentMethod: fulfillmentMethod.value,
      selectedTimeSlot: selectedTimeSlot.value,
      selectedZoneId: selectedZoneId.value,
      paymentMethod: paymentMethod.value,
      addressMode: addressMode.value,
      selectedAddressId: selectedAddressId.value,
      saveAddressForLater: saveAddressForLater.value,
    };
    localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
  } catch (e) {
    console.warn('Could not save checkout draft', e);
  }
}

function restoreDraftFromStorage() {
  try {
    const stored = localStorage.getItem(DRAFT_KEY);
    if (!stored) return false;
    const draft = JSON.parse(stored);
    if (draft && typeof draft === 'object') {
      if (draft.editingContact) {
        editingContact.value = true;
        if (draft.name) customer.value.name = draft.name;
        if (draft.phone) customer.value.phone = draft.phone;
      }
      if (draft.email) customer.value.email = draft.email;
      if (draft.address) customer.value.address = draft.address;
      if (draft.notes) {
        customer.value.notes = draft.notes;
        showOrderNotes.value = true;
      }
      if (draft.fulfillmentMethod) fulfillmentMethod.value = draft.fulfillmentMethod;
      if (draft.selectedTimeSlot) selectedTimeSlot.value = normalizeTimeSlot(draft.selectedTimeSlot);
      if (draft.selectedZoneId) selectedZoneId.value = draft.selectedZoneId;
      if (draft.paymentMethod) paymentMethod.value = draft.paymentMethod;
      if (draft.addressMode) addressMode.value = draft.addressMode;
      if (draft.selectedAddressId) selectedAddressId.value = draft.selectedAddressId;
      if (draft.saveAddressForLater !== undefined) saveAddressForLater.value = draft.saveAddressForLater;
      return true;
    }
  } catch (e) {
    console.warn('Could not restore checkout draft', e);
  }
  return false;
}

function clearSavedDraft() {
  localStorage.removeItem(DRAFT_KEY);
  hasRestoredDraft.value = false;
  editingContact.value = false;
  showOrderNotes.value = false;
  syncCustomerFromAuth();
  if (!authStore.user) {
    customer.value.name = '';
    customer.value.phone = '';
    customer.value.email = '';
  }
  customer.value.address = '';
  customer.value.notes = '';
  selectedAddressId.value = null;
  toastStore.info(localeStore.isAmharic ? 'የትዕዛዝ ቅጹ ጸድቷል።' : 'Checkout draft cleared.');
}

watch(
  [customer, fulfillmentMethod, selectedTimeSlot, selectedZoneId, paymentMethod, addressMode, selectedAddressId, saveAddressForLater, editingContact],
  () => {
    saveDraftToStorage();
  },
  { deep: true }
);

function setMethod(method) {
  fulfillmentMethod.value = method;
  cartStore.fulfillmentMethod = method;
  localStorage.setItem('cart_fulfillment', method);
}

function selectSavedAddress(addr) {
  selectedAddressId.value = addr.address_id;
  customer.value.address = addr.street;
  if (addr.notes) {
    customer.value.notes = addr.notes;
    showOrderNotes.value = true;
  }
  if (addr.region && activeZones.value.length > 0) {
    const match = activeZones.value.find(
      (z) => z.zone_name.toLowerCase().includes(addr.region.toLowerCase()) || addr.region.toLowerCase().includes(z.zone_name.toLowerCase())
    );
    if (match) {
      selectedZoneId.value = match.zone_id;
      baseDeliveryFee.value = parseFloat(match.delivery_fee) || 60;
    }
  }
}

function onZoneChange() {
  if (selectedZoneId.value && selectedZoneId.value !== 'outside') {
    const zone = activeZones.value.find((z) => z.zone_id === selectedZoneId.value);
    if (zone) {
      baseDeliveryFee.value = parseFloat(zone.delivery_fee) || 60;
    }
  }
}

async function fetchUserAddresses() {
  if (!authStore.isAuthenticated) {
    savedAddresses.value = [];
    addressMode.value = 'custom';
    return;
  }
  try {
    const res = await api.get('/addresses');
    savedAddresses.value = Array.isArray(res.data) ? res.data : [];
    if (savedAddresses.value.length > 0) {
      if (!customer.value.address) {
        const def = savedAddresses.value.find((a) => a.is_default) || savedAddresses.value[0];
        selectSavedAddress(def);
      }
    } else {
      addressMode.value = 'custom';
    }
  } catch (err) {
    console.error('Failed to load user addresses', err);
    savedAddresses.value = [];
    addressMode.value = 'custom';
  }
}

async function loadBranchAndZones(targetBranchId) {
  if (!targetBranchId) return;
  loadingZones.value = true;
  try {
    const [zoneRes, branchRes] = await Promise.all([
      api.get(`/branches/${targetBranchId}/delivery-zones`),
      api.get(`/branches/${targetBranchId}`),
    ]);

    const zones = zoneRes.data || [];
    activeZones.value = zones.filter((z) => z.status === 'Active');

    if (activeZones.value.length > 0) {
      const exists = activeZones.value.some((z) => z.zone_id === selectedZoneId.value);
      if (!exists && selectedZoneId.value !== 'outside') {
        selectedZoneId.value = activeZones.value[0].zone_id;
        baseDeliveryFee.value = parseFloat(activeZones.value[0].delivery_fee) || 60;
      }
    } else {
      selectedZoneId.value = null;
      baseDeliveryFee.value = 60;
    }

    branchDetails.value = branchRes.data;
  } catch (err) {
    console.error('Failed to load branch delivery zones or details', err);
    activeZones.value = [];
    selectedZoneId.value = null;
  } finally {
    loadingZones.value = false;
  }
}

async function recheckStock() {
  await cartStore.revalidateForBranch(branchId.value);
  toastStore.info(localeStore.isAmharic ? `የክምችት ሁኔታ ለ${localeStore.tBranch(currentBranchName.value)} ተረጋግጧል።` : `Stock status verified for ${currentBranchName.value} Branch.`);
}

watch(
  () => branchStore.selectedBranchId,
  async (newId) => {
    if (newId && newId !== 'all') {
      selectedCheckoutBranchId.value = Number(newId);
      await Promise.all([
        loadBranchAndZones(Number(newId)),
        cartStore.revalidateForBranch(Number(newId)),
      ]);
    } else {
      selectedCheckoutBranchId.value = null;
      activeZones.value = [];
      selectedZoneId.value = null;
      branchDetails.value = null;
    }
  }
);

async function loadPaymentAccounts() {
  try {
    const res = await api.get('/business-info');
    if (res.data) {
      paymentAccounts.value = {
        cbeAccountNumber: res.data.cbe_account_number || '1000198273645',
        cbeAccountHolder: res.data.cbe_account_holder || 'Kenean Cake & Bread Bakery',
        telebirrNumber: res.data.telebirr_number || '0911223344',
        telebirrName: res.data.telebirr_name || 'Kenean Cake & Bread Bakery',
      };
    }
  } catch {
    // Default accounts remain intact
  }
}

onMounted(async () => {
  if (!authStore.isAuthenticated) {
    toastStore.info(localeStore.isAmharic ? 'ወደ ክፍያ ለመቀጠል እባክዎ ይግቡ ወይም ይመዝገቡ።' : 'Please sign in or create an account to proceed to checkout.');
    router.push({ path: '/login', query: { redirect: '/checkout' } });
    return;
  }

  loadPaymentAccounts();

  if (branchStore.branches.length === 0) {
    await branchStore.fetchBranches();
  }

  const restored = restoreDraftFromStorage();
  hasRestoredDraft.value = restored;

  // Always auto-track customer info from logged-in account unless overridden
  syncCustomerFromAuth();

  await fetchUserAddresses();

  if (selectedCheckoutBranchId.value) {
    await Promise.all([
      loadBranchAndZones(selectedCheckoutBranchId.value),
      cartStore.revalidateForBranch(selectedCheckoutBranchId.value),
    ]);
  }
});

onUnmounted(() => {
  revokePreviewUrl();
  if (copyResetTimer) clearTimeout(copyResetTimer);
});

async function handlePlaceOrder() {
  orderError.value = null;

  if (!selectedCheckoutBranchId.value) {
    orderError.value = localeStore.isAmharic
      ? 'እባክዎ ትዕዛዝዎን ለማጠናቀቅ የተወሰነ የዳቦ ቤት ቅርንጫፍ ይምረጡ።'
      : 'Please select a specific bakery branch to fulfill your order.';
    toastStore.warning(orderError.value);
    window.scrollTo({ top: 0, behavior: 'smooth' });
    branchStore.openPicker();
    return;
  }

  if (!isBranchShoppingEnabled.value) {
    orderError.value = 'Sorry, this branch is currently unavailable for shopping.';
    toastStore.error(orderError.value);
    return;
  }

  if (!authStore.isAuthenticated) {
    orderError.value = localeStore.isAmharic ? 'እባክዎ ትዕዛዝዎን ከማጠናቀቅዎ በፊት ይግቡ ወይም ይመዝገቡ።' : 'Please sign in or create an account to place an order.';
    toastStore.info(orderError.value);
    router.push({ path: '/login', query: { redirect: '/checkout' } });
    return;
  }

  if (cartItems.value.length === 0) {
    orderError.value = localeStore.isAmharic ? 'የእርስዎ ቅርጫት ባዶ ነው።' : 'Your shopping bag is empty.';
    return;
  }

  if (cartStore.hasSoldOutItems) {
    orderError.value = localeStore.isAmharic
      ? `አንዳንድ ምርቶች በ${localeStore.tBranch(currentBranchName.value)} ቅርንጫፍ አልቀዋል።`
      : `Some items in your bag are sold out at ${currentBranchName.value} Branch.`;
    return;
  }

  if (fulfillmentMethod.value === 'Delivery') {
    if (selectedZoneId.value === 'outside') {
      orderError.value = localeStore.isAmharic
        ? `${localeStore.tBranch(currentBranchName.value)} ከ${currentBranchCity.value === 'Dessie' ? 'ደሴ' : currentBranchCity.value} ክልል ውጭ አያደርስም።`
        : `${currentBranchName.value} delivers only within active zones in ${currentBranchCity.value}.`;
      return;
    }
    if (!selectedZoneId.value && activeZones.value.length > 0) {
      orderError.value = localeStore.isAmharic ? 'እባክዎ የማድረሻ ክልል ይምረጡ።' : 'Please select a delivery zone.';
      return;
    }
    if (!customer.value.address || !customer.value.address.trim()) {
      orderError.value = localeStore.isAmharic ? 'እባክዎ ትክክለኛ የመንገድ ወይም የአካባቢ አድራሻዎን ያስገቡ።' : 'Please enter your specific street delivery address.';
      return;
    }
  }

  // Track contact automatically from logged-in account (unless explicitly overridden)
  const effectiveName = (!editingContact.value && accountName.value)
    ? accountName.value
    : (customer.value.name || accountName.value || '').trim();
  const effectivePhoneRaw = (!editingContact.value && accountPhone.value)
    ? accountPhone.value
    : (customer.value.phone || accountPhone.value || '').trim();

  if (!effectiveName) {
    editingContact.value = true;
    orderError.value = localeStore.isAmharic ? 'እባክዎ ሙሉ ስምዎን ያስገቡ።' : 'Please provide your full contact name.';
    return;
  }

  const cleanPhone = effectivePhoneRaw.replace(/[\s\-]/g, '');
  if (!cleanPhone || !ETHIOPIAN_PHONE_REGEX.test(cleanPhone)) {
    editingContact.value = true;
    orderError.value = localeStore.isAmharic
      ? 'እባክዎ ትክክለኛ የኢትዮጵያ ስልክ ቁጥር ያስገቡ (ምሳሌ፡ 09XX XXX XXX)።'
      : 'Please enter a valid Ethiopian phone number (e.g. 09XX XXX XXX or 07XX XXX XXX).';
    return;
  }

  if (paymentMethod.value === 'cbe_birr' || paymentMethod.value === 'telebirr') {
    if (!screenshotFile.value && !uploadedScreenshotUrl.value) {
      orderError.value = localeStore.isAmharic
        ? 'እባክዎ የክፍያ ደረሰኝ ወይም የግብይት ስክሪንሾት ያያይዙ።'
        : 'Please attach your payment transaction screenshot before placing your order.';
      return;
    }
  }

  isSubmitting.value = true;
  orderError.value = null;

  try {
    let screenshotUrl = uploadedScreenshotUrl.value;
    if ((paymentMethod.value === 'cbe_birr' || paymentMethod.value === 'telebirr') && !screenshotUrl) {
      if (activeUploadPromise) {
        screenshotUrl = await activeUploadPromise;
      }
      if (!screenshotUrl && screenshotFile.value) {
        screenshotUrl = await startBackgroundScreenshotUpload(screenshotFile.value);
      }
      if (!screenshotUrl) {
        orderError.value = receiptUploadError.value || (localeStore.isAmharic
          ? 'የክፍያ ስክሪንሾትን መጫን አልተቻለም። እባክዎ እንደገና ይሞክሩ።'
          : 'Could not upload payment screenshot. Please retry uploading the image.');
        return;
      }
    }

    let mappedPayment = 'CASH_ON_PICKUP';
    if (paymentMethod.value === 'telebirr') {
      mappedPayment = 'Telebirr';
    } else if (paymentMethod.value === 'cbe_birr') {
      mappedPayment = 'CBE Birr';
    } else if (paymentMethod.value === 'cod' || paymentMethod.value === 'cash_on_pickup') {
      mappedPayment = fulfillmentMethod.value === 'Pickup' ? 'CASH_ON_PICKUP' : 'Pay on delivery';
    }

    if (authStore.isAuthenticated && saveAddressForLater.value && customer.value.address.trim()) {
      try {
        await api.post('/addresses', {
          street: customer.value.address.trim(),
          city: currentBranchCity.value,
          region: currentBranch.value?.region || branchDetails.value?.region || 'Amhara',
          notes: customer.value.notes ? customer.value.notes.trim() : null,
          is_default: false,
        });
      } catch (saveErr) {
        console.warn('Could not background-save new address to profile', saveErr);
      }
    }

    const idempotencyKey = 'order_' + Date.now() + '_' + Math.random().toString(36).substring(2, 7);
    const targetBranch = selectedCheckoutBranchId.value;

    const payload = {
      branch_id: targetBranch,
      customer_name: effectiveName,
      customer_phone: cleanPhone,
      customer_email: authStore.user?.email || null,
      fulfillment_method: fulfillmentMethod.value,
      preferred_time_slot: selectedTimeSlot.value,
      payment_method: mappedPayment,
      payment_screenshot: screenshotUrl || null,
      address_id: selectedAddressId.value || null,
      delivery_address: customer.value.address || (fulfillmentMethod.value === 'Pickup' ? `${currentBranchName.value} Branch Counter Pickup` : `${currentBranchCity.value} Doorstep Delivery`),
      order_notes: customer.value.notes ? customer.value.notes.trim() : null,
      zone_id: fulfillmentMethod.value === 'Delivery' ? selectedZoneId.value : null,
      idempotency_key: idempotencyKey,
      items: cartItems.value.map((i) => ({
        product_id: i.product_id,
        quantity: i.quantity,
      })),
    };

    const res = await api.post('/orders', payload, {
      headers: {
        'Idempotency-Key': idempotencyKey,
      },
    });

    const orderData = res.data;
    const orderNumber = orderData?.order_number || 'ORD-1001';

    localStorage.removeItem(DRAFT_KEY);
    cartStore.clearCart();

    if (mappedPayment === 'CBE Birr' || mappedPayment === 'Telebirr') {
      toastStore.success(
        localeStore.isAmharic
          ? `ትዕዛዝ ${orderNumber} ተመዝግቧል! የክፍያ ስክሪንሾትዎ በቅርንጫፉ ሻጭ በመረጋገጥ ላይ ነው።`
          : `Order ${orderNumber} placed! Your payment screenshot is under review by our branch seller.`
      );
    } else {
      const successMsg = mappedPayment === 'CASH_ON_PICKUP'
        ? (localeStore.isAmharic
            ? `ትዕዛዝ ${orderNumber} ተመዝግቧል! ምርቱን ከ${localeStore.tBranch(currentBranchName.value)} ዴስክ ሲረከቡ ETB ${grandTotal.value.toLocaleString()} በጥሬ ገንዘብ ይክፈሉ።`
            : `Order ${orderNumber} placed successfully! You will pay ETB ${grandTotal.value.toLocaleString()} in cash when collecting your order at ${currentBranchName.value}.`)
        : (localeStore.isAmharic
            ? `ትዕዛዝ ${orderNumber} ተመዝግቧል! ምርቱ ሲደርስ ለአድራሹ በጥሬ ገንዘብ ይክፈሉ።`
            : `Order ${orderNumber} placed successfully! Please pay on delivery.`);
      toastStore.success(successMsg);
    }

    router.push(`/orders/${orderNumber}`);
  } catch (err) {
    orderError.value = err.response?.data?.message || 'Failed to place order. Please review your stock or address.';
  } finally {
    isSubmitting.value = false;
  }
}
</script>
