<template>
  <section
    id="contact"
    class="relative overflow-hidden bg-[#FAF7F5] dark:bg-[#170E0A] w-full transition-colors duration-300"
    :class="standalone ? 'py-8 sm:py-10 lg:py-12' : 'py-12 sm:py-16 lg:py-20'"
  >
    <!-- Centered Ambient Glow -->
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-5xl h-80 bg-rose-200/20 dark:bg-rose-950/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <div class="sweetbakes-container relative z-10">
      
      <!-- ================= SECTION HEADER (Balanced & Spacious) ================= -->
      <div class="text-center max-w-xl mx-auto mb-7 sm:mb-9 lg:mb-10 space-y-2">
        <div class="flex items-center justify-center gap-3">
          <div class="h-px bg-gradient-to-r from-transparent via-rose-300 dark:via-rose-500/40 to-rose-300 w-8 sm:w-16"></div>
          <h2 class="text-xl sm:text-2xl lg:text-3xl font-serif font-black text-[#2A1810] dark:text-[#FAF3EE] tracking-tight">
            {{ localeStore.isAmharic ? 'ያግኙን' : 'Contact Us' }}
          </h2>
          <div class="h-px bg-gradient-to-l from-transparent via-rose-300 dark:via-rose-500/40 to-rose-300 w-8 sm:w-16"></div>
        </div>
        <p class="text-xs sm:text-sm text-[#6E5D53] dark:text-[#C5B7AF]">
          {{ localeStore.isAmharic ? 'ከእርስዎ መስማት ደስ ይለናል! በማንኛውም ጊዜ ያነጋግሩን' : "We'd love to hear from you. Visit our branches or reach out anytime!" }}
        </p>
      </div>

      <!-- ================= MAIN CARD CONTAINER: SIDE BY SIDE ================= -->
      <div class="bg-white/95 dark:bg-[#1E120B]/95 backdrop-blur-md rounded-2xl sm:rounded-3xl border border-[#EFE5DB] dark:border-[#382318] p-5 sm:p-6 lg:p-8 shadow-xl shadow-stone-900/5 dark:shadow-black/40">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-stretch">
          
          <!-- ================= LEFT COLUMN: 4 CONTACT INFORMATION CARDS (2x2 Grid) ================= -->
          <div class="lg:col-span-6 flex flex-col justify-between space-y-3.5">
            
            <!-- Cards Header with Live Active Branch Indicator -->
            <div class="flex items-center justify-between pb-2 border-b border-[#EFE5DB]/70 dark:border-[#382318]">
              <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#DE1B54] animate-pulse"></span>
                <span class="font-serif font-black text-xs sm:text-sm text-[#2A1810] dark:text-[#FAF3EE]">
                  {{ localeStore.isAmharic ? 'የቅርንጫፍ መረጃ' : 'Branch Contact Info' }}
                </span>
              </div>
              <span class="text-[11px] font-bold text-[#DE1B54] bg-rose-50 dark:bg-rose-950/40 px-2.5 py-0.5 rounded-md border border-rose-200/60 dark:border-rose-900/40 truncate max-w-[200px]">
                {{ selectedBranchGPS?.name || 'Main Branch' }}
              </span>
            </div>

            <!-- 2x2 Responsive Grid of the 4 Contact Items -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3.5 flex-1 content-between">
              
              <!-- 1. Location -->
              <div class="group bg-[#FAF7F5] dark:bg-[#25150E] hover:bg-white dark:hover:bg-[#2C1810] border border-[#EFE5DB] dark:border-[#3E2319] hover:border-rose-300 dark:hover:border-rose-900/60 rounded-xl p-3.5 sm:p-4 shadow-2xs hover:shadow-sm transition-all duration-200 flex flex-col justify-between">
                <div>
                  <div class="w-8 h-8 rounded-lg bg-rose-100/70 dark:bg-[#341822] text-[#DE1B54] dark:text-rose-400 border border-rose-200/60 dark:border-[#58263A] flex items-center justify-center shrink-0 shadow-2xs mb-2 group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                    </svg>
                  </div>
                  <span class="text-[10px] font-bold uppercase tracking-wider text-rose-500 dark:text-rose-400 block mb-0.5">
                    {{ localeStore.isAmharic ? 'አድራሻ' : 'Location' }}
                  </span>
                  <h4 class="font-serif font-bold text-xs sm:text-sm text-[#2A1810] dark:text-[#FAF3EE] line-clamp-1 mb-0.5">
                    {{ selectedBranchGPS?.name || 'Dessie Main Branch' }}
                  </h4>
                  <p class="text-[11px] text-[#6E5D53] dark:text-[#C5B7AF] line-clamp-2 leading-relaxed">
                    {{ selectedBranchGPS?.address || 'Piazza Commercial Center, Dessie, Amhara, Ethiopia' }}
                  </p>
                </div>
                <div class="pt-2 mt-2 border-t border-[#EFE5DB]/70 dark:border-[#382318] flex items-center justify-between">
                  <a
                    :href="googleDirectionsUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-[11px] font-bold text-[#DE1B54] hover:underline flex items-center space-x-0.5"
                    title="Get directions in Google Maps"
                  >
                    <span>{{ localeStore.isAmharic ? 'አቅጣጫ' : 'Directions' }}</span>
                    <span>&nearr;</span>
                  </a>
                  <button
                    type="button"
                    @click="toggleExplore"
                    class="text-[10px] font-semibold text-gray-500 dark:text-gray-400 hover:text-[#DE1B54] transition cursor-pointer"
                  >
                    {{ localeStore.isAmharic ? 'በካርታ ይመልከቱ' : 'View on Map' }}
                  </button>
                </div>
              </div>

              <!-- 2. Contact Us (Call) -->
              <div class="group bg-[#FAF7F5] dark:bg-[#25150E] hover:bg-white dark:hover:bg-[#2C1810] border border-[#EFE5DB] dark:border-[#3E2319] hover:border-rose-300 dark:hover:border-rose-900/60 rounded-xl p-3.5 sm:p-4 shadow-2xs hover:shadow-sm transition-all duration-200 flex flex-col justify-between">
                <div>
                  <div class="w-8 h-8 rounded-lg bg-rose-100/70 dark:bg-[#341822] text-[#DE1B54] dark:text-rose-400 border border-rose-200/60 dark:border-[#58263A] flex items-center justify-center shrink-0 shadow-2xs mb-2 group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-2.2 2.2a15.053 15.053 0 01-6.59-6.59l2.2-2.21a.96.96 0 00.25-1.01A11.36 11.36 0 018.57 3.9c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.52c0-.55-.45-1-1-1z" />
                    </svg>
                  </div>
                  <span class="text-[10px] font-bold uppercase tracking-wider text-rose-500 dark:text-rose-400 block mb-0.5">
                    {{ localeStore.isAmharic ? 'ይደውሉልን' : 'Contact Us (Call)' }}
                  </span>
                  <h4 class="font-serif font-bold text-xs sm:text-sm text-[#2A1810] dark:text-[#FAF3EE] mb-0.5">
                    <a :href="`tel:${selectedBranchGPS?.phone || '+251911123456'}`" class="hover:text-[#DE1B54] transition">
                      {{ selectedBranchGPS?.phone || '+251 911 123 456' }}
                    </a>
                  </h4>
                  <p class="text-[11px] text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
                    {{ localeStore.isAmharic ? 'ለፈጣን ትዕዛዝ እና ጥያቄዎች ይደውሉ' : 'Direct line for phone orders & inquiries' }}
                  </p>
                </div>
                <div class="pt-2 mt-2 border-t border-[#EFE5DB]/70 dark:border-[#382318] flex items-center justify-between">
                  <a
                    :href="`tel:${selectedBranchGPS?.phone || '+251911123456'}`"
                    class="text-[11px] font-bold text-[#DE1B54] hover:underline flex items-center space-x-1"
                  >
                    <span>{{ localeStore.isAmharic ? 'አሁን ይደውሉ' : 'Call Now' }}</span>
                    <span>&rarr;</span>
                  </a>
                  <span class="inline-flex items-center space-x-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Online</span>
                  </span>
                </div>
              </div>

              <!-- 3. Email -->
              <div class="group bg-[#FAF7F5] dark:bg-[#25150E] hover:bg-white dark:hover:bg-[#2C1810] border border-[#EFE5DB] dark:border-[#3E2319] hover:border-rose-300 dark:hover:border-rose-900/60 rounded-xl p-3.5 sm:p-4 shadow-2xs hover:shadow-sm transition-all duration-200 flex flex-col justify-between">
                <div>
                  <div class="w-8 h-8 rounded-lg bg-rose-100/70 dark:bg-[#341822] text-[#DE1B54] dark:text-rose-400 border border-rose-200/60 dark:border-[#58263A] flex items-center justify-center shrink-0 shadow-2xs mb-2 group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                    </svg>
                  </div>
                  <span class="text-[10px] font-bold uppercase tracking-wider text-rose-500 dark:text-rose-400 block mb-0.5">
                    {{ localeStore.isAmharic ? 'ኢሜይል' : 'Email' }}
                  </span>
                  <h4 class="font-serif font-bold text-xs sm:text-sm text-[#2A1810] dark:text-[#FAF3EE] mb-0.5 truncate">
                    <a href="mailto:info@keneanbakery.com" class="hover:text-[#DE1B54] transition">
                      info@keneanbakery.com
                    </a>
                  </h4>
                  <p class="text-[11px] text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
                    {{ localeStore.isAmharic ? 'ለግብረመልስ እና ለትብብር ጥያቄዎች' : 'Customer support & business inquiries' }}
                  </p>
                </div>
                <div class="pt-2 mt-2 border-t border-[#EFE5DB]/70 dark:border-[#382318] flex items-center justify-between">
                  <a
                    href="mailto:info@keneanbakery.com"
                    class="text-[11px] font-bold text-[#DE1B54] hover:underline flex items-center space-x-1"
                  >
                    <span>{{ localeStore.isAmharic ? 'ኢሜይል ላክ' : 'Send Email' }}</span>
                    <span>&nearr;</span>
                  </a>
                  <span class="text-[10px] text-gray-400 dark:text-gray-500">24/7 inbox</span>
                </div>
              </div>

              <!-- 4. Working Hours -->
              <div class="group bg-[#FAF7F5] dark:bg-[#25150E] hover:bg-white dark:hover:bg-[#2C1810] border border-[#EFE5DB] dark:border-[#3E2319] hover:border-rose-300 dark:hover:border-rose-900/60 rounded-xl p-3.5 sm:p-4 shadow-2xs hover:shadow-sm transition-all duration-200 flex flex-col justify-between">
                <div>
                  <div class="w-8 h-8 rounded-lg bg-rose-100/70 dark:bg-[#341822] text-[#DE1B54] dark:text-rose-400 border border-rose-200/60 dark:border-[#58263A] flex items-center justify-center shrink-0 shadow-2xs mb-2 group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                    </svg>
                  </div>
                  <span class="text-[10px] font-bold uppercase tracking-wider text-rose-500 dark:text-rose-400 block mb-0.5">
                    {{ localeStore.isAmharic ? 'የስራ ሰዓታት' : 'Working Hours' }}
                  </span>
                  <h4 class="font-serif font-bold text-xs sm:text-sm text-[#2A1810] dark:text-[#FAF3EE] mb-0.5">
                    {{ selectedBranchGPS?.opening_hours || (localeStore.isAmharic ? 'ሰኞ – እሁድ: ከጠዋቱ 1:00 – ማታ 3:00' : '07:00 – 21:00') }}
                  </h4>
                  <p class="text-[11px] text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
                    {{ localeStore.isAmharic ? 'በየቀኑ ትኩስ ዳቦ እና ኬክ ክፍት ነው' : 'Fresh bread & cakes baked daily' }}
                  </p>
                </div>
                <div class="pt-2 mt-2 border-t border-[#EFE5DB]/70 dark:border-[#382318] flex items-center justify-between">
                  <span class="inline-flex items-center space-x-1.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>{{ localeStore.isAmharic ? 'አሁን ክፍት ነው' : 'Open Daily' }}</span>
                  </span>
                  <span class="text-[10px] text-gray-400 dark:text-gray-500 font-mono">7 AM – 9 PM</span>
                </div>
              </div>

            </div>

          </div>

          <!-- ================= RIGHT COLUMN: REALISTIC SATELLITE/GPS MAP WITH EXPLORE ================= -->
          <div class="lg:col-span-6 flex flex-col justify-between space-y-2.5">
            
            <!-- Map Controls Toolbar: Branch selector + Satellite toggle + Explore button -->
            <div class="flex items-center justify-between gap-2 flex-wrap">
              <!-- Branch Switcher Pills -->
              <div class="flex items-center gap-1 overflow-x-auto scrollbar-none py-0.5 max-w-full">
                <span class="text-[10px] font-bold text-[#786B60] dark:text-[#A89A90] shrink-0 mr-0.5 flex items-center space-x-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                  <span>{{ localeStore.isAmharic ? 'GPS:' : 'GPS:' }}</span>
                </span>
                <button
                  v-for="b in branchGPSList"
                  :key="b.id"
                  @click="selectBranchLocation(b)"
                  type="button"
                  class="px-2.5 py-1 rounded-full transition-all cursor-pointer whitespace-nowrap text-[11px] font-semibold"
                  :class="selectedBranchGPS?.id === b.id
                    ? 'bg-[#DE1B54] text-white shadow-xs font-bold'
                    : 'bg-[#FAF7F5] dark:bg-[#2C1810] text-[#786B60] dark:text-[#C5B7AF] hover:bg-rose-50 dark:hover:bg-[#382015] border border-gray-200/80 dark:border-[#3E2319]'"
                >
                  {{ b.name }}
                </button>
              </div>

              <!-- Action Buttons: Satellite toggle + Explore Button -->
              <div class="flex items-center gap-1.5 shrink-0 ml-auto">
                <!-- Satellite Layer Toggle -->
                <button
                  @click="toggleMapType"
                  type="button"
                  class="px-2.5 py-1 bg-[#FAF7F5] dark:bg-[#2C1810] hover:bg-rose-50 dark:hover:bg-[#382015] border border-gray-200/80 dark:border-[#3E2319] rounded-lg text-[11px] font-bold text-gray-700 dark:text-gray-200 hover:text-[#DE1B54] flex items-center space-x-1 transition cursor-pointer shadow-2xs"
                  :title="mapType === 'k' ? 'Switch to Roadmap' : 'Switch to Realistic Satellite'"
                >
                  <span class="inline-flex items-center space-x-1"><SvgIcon :name="mapType === 'k' ? 'satellite' : 'map'" class="w-3.5 h-3.5" /><span>{{ mapType === 'k' ? "Satellite" : "Map" }}</span></span>
                </button>

                <!-- Explore Button (Requirements 5 & 6) -->
                <button
                  type="button"
                  @click="toggleExplore"
                  class="px-3.5 py-1 rounded-lg font-bold text-[11px] shadow-sm transition-all duration-200 flex items-center space-x-1 cursor-pointer active:scale-95"
                  :class="isMapExpanded
                    ? 'bg-[#2A1810] dark:bg-white text-white dark:text-[#2A1810] hover:bg-[#3D2317] dark:hover:bg-gray-100'
                    : 'bg-[#DE1B54] hover:bg-[#C51345] text-white shadow-rose-500/20'"
                >
                  <SvgIcon :name="isMapExpanded ? 'x' : 'compass'" class="w-3.5 h-3.5" />
                  <span>{{ isMapExpanded ? (localeStore.isAmharic ? 'አሳንስ' : 'Collapse') : (localeStore.isAmharic ? 'ያስሱ' : 'Explore') }}</span>
                </button>

                <!-- Directions Link -->
                <a
                  :href="googleDirectionsUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="px-2.5 py-1 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-[#DE1B54] dark:text-rose-300 border border-rose-200/80 dark:border-rose-900/60 rounded-lg text-[11px] font-bold flex items-center space-x-0.5 transition"
                  title="Open driving directions in Google Maps"
                >
                  <span>{{ localeStore.isAmharic ? 'አቅጣጫ' : 'Directions' }}</span>
                  <span>&nearr;</span>
                </a>
              </div>
            </div>

            <!-- Realistic Satellite Map Container (Sleek Side-by-Side Height) -->
            <div
              ref="mapContainerRef"
              class="relative w-full rounded-xl overflow-hidden border border-[#EFE5DB] dark:border-[#3E2319] shadow-inner bg-[#F0E8DF] dark:bg-[#140C07] transition-all duration-500 ease-in-out group flex-1 min-h-[310px]"
              :class="[
                isMapExpanded ? 'h-[480px] sm:h-[540px] shadow-xl ring-2 ring-[#DE1B54]/20' : 'h-[310px] sm:h-[350px] lg:h-[370px]',
                { 'shimmer-wave': !mapLoaded && shouldLoadMapIframe }
              ]"
            >
              <!-- Live Google Maps Iframe (Satellite View t=k) -->
              <iframe
                v-if="shouldLoadMapIframe && selectedBranchGPS"
                :key="`${selectedBranchGPS.id}-${mapType}-${isMapExpanded}`"
                :src="googleMapEmbedUrl"
                class="w-full h-full border-0 transition-opacity duration-500"
                :class="mapLoaded ? 'opacity-100' : 'opacity-0'"
                allowfullscreen=""
                loading="lazy"
                @load="mapLoaded = true"
                referrerpolicy="no-referrer-when-downgrade"
                title="Kenean Cake & Bread Realistic Satellite GPS Location"
              ></iframe>

              <!-- Facade Placeholder -->
              <div v-else-if="selectedBranchGPS" class="w-full h-full flex flex-col items-center justify-center p-4 text-center space-y-2 bg-[#F5EFE9] dark:bg-[#1E120B]">
                <SvgIcon name="satellite" class="w-10 h-10 text-[#DE1B54] animate-bounce" />
                <h5 class="text-xs font-bold text-[#2A1810] dark:text-white">
                  {{ selectedBranchGPS.name }} &middot; {{ selectedBranchGPS.area }}
                </h5>
                <button
                  type="button"
                  @click="toggleExplore"
                  class="px-4 py-1.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-[11px] font-bold rounded-lg shadow-sm transition cursor-pointer"
                >
                  Explore Satellite View
                </button>
              </div>

              <!-- Top-Left Floating Info Card -->
              <div v-if="selectedBranchGPS" class="absolute top-2.5 left-2.5 bg-white/95 dark:bg-[#20120B]/95 backdrop-blur-md px-2.5 py-1.5 rounded-lg border border-gray-200/80 dark:border-[#3F2418] shadow-sm pointer-events-auto max-w-[190px] space-y-0.5">
                <div class="font-serif font-black text-[11px] text-[#2A1810] dark:text-white flex items-center space-x-1">
                  <SvgIcon name="cupcake" class="w-3.5 h-3.5 text-rose-500" />
                  <span class="truncate">{{ selectedBranchGPS.name }}</span>
                </div>
                <div class="text-[9px] text-gray-500 dark:text-gray-400 truncate">
                  {{ selectedBranchGPS.area }}
                </div>
                <a
                  :href="googleLargerMapUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-[9px] font-bold text-[#DE1B54] hover:underline flex items-center space-x-0.5 pt-0.5"
                >
                  <span>{{ localeStore.isAmharic ? 'በትልቁ ይመልከቱ' : 'View larger map' }}</span>
                  <span>&nearr;</span>
                </a>
              </div>

              <!-- Top-Right Mode Badge -->
              <div class="absolute top-2.5 right-2.5 z-10 flex items-center space-x-1.5">
                <span
                  v-if="mapType === 'k'"
                  class="px-2 py-0.5 rounded-md bg-black/75 backdrop-blur-md text-white text-[9px] font-semibold flex items-center space-x-1 shadow-sm"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                  <span>Satellite GPS</span>
                </span>
                <span
                  v-if="isMapExpanded"
                  class="px-2 py-0.5 rounded-md bg-[#DE1B54] text-white text-[9px] font-bold shadow-sm"
                >
                  <span>Explore Mode</span>
                </span>
              </div>

              <!-- Bottom Floating HUD: Coordinates, Distance & Copy GPS -->
              <div class="absolute bottom-2.5 left-2.5 right-2.5 z-10 flex flex-wrap items-center justify-between gap-1.5 pointer-events-none">
                <div class="pointer-events-auto bg-black/65 backdrop-blur-md px-2 py-0.5 rounded-md text-[9px] font-mono text-white/90 shadow-sm">
                  <span class="inline-flex items-center space-x-1"><SvgIcon name="map-pin" class="w-3 h-3 text-[#DE1B54]" /><span>{{ selectedBranchGPS?.lat?.toFixed(4) }}° N, {{ selectedBranchGPS?.lng?.toFixed(4) }}° E</span></span>
                </div>

                <div class="pointer-events-auto flex items-center space-x-1.5">
                  <button
                    v-if="!userDistanceText"
                    @click="calculateDistanceToBakery"
                    :disabled="calculatingDistance"
                    type="button"
                    class="px-2 py-0.5 bg-white/95 dark:bg-[#20120B]/95 backdrop-blur-md rounded-md text-[9px] font-bold text-[#DE1B54] shadow-sm hover:bg-rose-50 dark:hover:bg-[#341822] cursor-pointer disabled:opacity-50 transition"
                  >
                    <span class="inline-flex items-center space-x-1"><SvgIcon name="navigation" class="w-3 h-3 text-[#DE1B54]" /><span>{{ calculatingDistance ? (localeStore.isAmharic ? "በማስላት ላይ..." : "Locating...") : (localeStore.isAmharic ? "ርቀቴን እወቅ" : "My Distance") }}</span></span>
                  </button>
                  <span v-else class="px-2 py-0.5 bg-emerald-600 text-white rounded-md text-[9px] font-bold shadow-sm">
                    <span class="inline-flex items-center space-x-1"><SvgIcon name="car" class="w-3 h-3 text-white" /><span>{{ userDistanceText }}</span></span>
                  </span>

                  <button
                    @click="copyCoordinates"
                    type="button"
                    class="px-2 py-0.5 bg-white/95 dark:bg-[#20120B]/95 backdrop-blur-md rounded-md text-[9px] font-bold text-gray-700 dark:text-gray-200 shadow-sm hover:text-[#DE1B54] cursor-pointer transition"
                    :title="copiedCoords ? 'Copied!' : 'Copy GPS Coordinates'"
                  >
                    <SvgIcon :name="copiedCoords ? 'check' : 'copy'" class="w-3 h-3" />
                  </button>
                </div>
              </div>

            </div>

          </div>

        </div>

        <!-- ================= FOLLOW US SOCIAL MEDIA SECTION ================= -->
        <div class="mt-6 pt-5 border-t border-[#EFE5DB] dark:border-[#382318]">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            
            <!-- Follow Us Title & Description -->
            <div class="space-y-1 text-center md:text-left">
              <div class="flex items-center justify-center md:justify-start space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#DE1B54] shrink-0"></span>
                <h3 class="font-serif font-black text-sm sm:text-base text-[#2A1810] dark:text-[#FAF3EE] tracking-tight">
                  {{ localeStore.isAmharic ? 'ይከተሉን' : 'Follow Us' }}
                </h3>
              </div>
              <p class="text-xs text-[#6E5D53] dark:text-[#C5B7AF] max-w-md">
                {{ localeStore.isAmharic
                  ? 'የቅርብ ጊዜ ዝመናዎችን፣ አዳዲስ የኬክ ዲዛይኖችን እና ልዩ ቅናሾችን በማህበራዊ ሚዲያችን ይከታተሉ'
                  : 'Stay connected for daily fresh bakes, celebration cake inspirations, and bakery updates.'
                }}
              </p>
            </div>

            <!-- Four Social Media Platforms Neatly Side by Side -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 w-full md:w-auto">
              <a
                v-for="platform in socialPlatforms"
                :key="platform.id"
                :href="platform.url"
                target="_blank"
                rel="noopener noreferrer"
                :aria-label="platform.name"
                class="group flex items-center space-x-2.5 px-3.5 py-2.5 rounded-xl border transition-all duration-200 cursor-pointer shadow-2xs hover:shadow-md hover:-translate-y-0.5 bg-[#FAF7F5] dark:bg-[#25150E] border-[#EFE5DB] dark:border-[#3E2319]"
                :class="platform.hoverClass"
              >
                <!-- Platform Brand SVG Icon Container with Recognizable Brand Styling -->
                <div
                  class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 group-hover:scale-110 shadow-2xs shrink-0"
                  :class="platform.iconContainerClass"
                >
                  <SvgIcon :name="platform.icon" class="w-4 h-4 transition-transform" />
                </div>

                <!-- Platform Name & Account Label -->
                <div class="flex flex-col min-w-0 text-left">
                  <span class="text-xs font-bold font-serif text-[#2A1810] dark:text-[#FAF3EE] group-hover:text-[#DE1B54] dark:group-hover:text-rose-400 transition-colors truncate">
                    {{ platform.name }}
                  </span>
                  <span class="text-[10px] text-[#786B60] dark:text-[#A89A90] truncate font-mono">
                    {{ platform.label }}
                  </span>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import api from '../api';
import { useLocaleStore } from '../stores/locale';
import { useToastStore } from '../stores/toast';
import { useBranchStore } from '../stores/branch';
import { resolveBranchCoordinates } from '../utils/ethiopiaGeo';

const props = defineProps({
  standalone: {
    type: Boolean,
    default: false,
  },
});

const localeStore = useLocaleStore();
const toast = useToastStore();
const branchStore = useBranchStore();

const businessInfo = ref(null);

const fetchBusinessInfo = async () => {
  try {
    const res = await api.get('/business-info');
    if (res.data) {
      businessInfo.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load business info for social links', err);
  }
};

const socialPlatforms = computed(() => {
  const s = businessInfo.value?.social || {};
  return [
    {
      id: 'instagram',
      name: 'Instagram',
      label: s.instagram ? s.instagram.replace(/^https?:\/\/(www\.)?instagram\.com\/?/, '@').replace(/\/$/, '') : '@keneanbakery',
      url: s.instagram || 'https://instagram.com/keneanbakery',
      icon: 'instagram',
      iconContainerClass: 'bg-rose-50 text-[#DE1B54] dark:bg-rose-950/40 dark:text-rose-400 border border-rose-200/60 dark:border-rose-900/40 group-hover:bg-[#E4405F] group-hover:text-white group-hover:border-[#E4405F]',
      hoverClass: 'hover:border-[#E4405F]/50 hover:bg-white dark:hover:bg-[#2C1810]',
    },
    {
      id: 'telegram',
      name: 'Telegram',
      label: s.telegram ? s.telegram.replace(/^https?:\/\/(www\.)?t\.me\/?/, '@').replace(/\/$/, '') : 'Channel',
      url: s.telegram || 'https://t.me/keneanbakery',
      icon: 'telegram',
      iconContainerClass: 'bg-sky-50 text-[#229ED9] dark:bg-sky-950/40 dark:text-sky-400 border border-sky-200/60 dark:border-sky-900/40 group-hover:bg-[#229ED9] group-hover:text-white group-hover:border-[#229ED9]',
      hoverClass: 'hover:border-[#229ED9]/50 hover:bg-white dark:hover:bg-[#2C1810]',
    },
    {
      id: 'facebook',
      name: 'Facebook',
      label: localeStore.isAmharic ? 'ገጽ' : 'Official Page',
      url: s.facebook || 'https://facebook.com/keneanbakery',
      icon: 'facebook',
      iconContainerClass: 'bg-blue-50 text-[#1877F2] dark:bg-blue-950/40 dark:text-blue-400 border border-blue-200/60 dark:border-blue-900/40 group-hover:bg-[#1877F2] group-hover:text-white group-hover:border-[#1877F2]',
      hoverClass: 'hover:border-[#1877F2]/50 hover:bg-white dark:hover:bg-[#2C1810]',
    },
    {
      id: 'tiktok',
      name: 'TikTok',
      label: s.tiktok ? s.tiktok.replace(/^https?:\/\/(www\.)?tiktok\.com\/@?/, '@').replace(/\/$/, '') : '@keneanbakery',
      url: s.tiktok || 'https://tiktok.com/@keneanbakery',
      icon: 'tiktok',
      iconContainerClass: 'bg-stone-100 text-stone-800 dark:bg-stone-800 dark:text-stone-100 border border-stone-200 dark:border-stone-700 group-hover:bg-black group-hover:text-white dark:group-hover:bg-white dark:group-hover:text-black group-hover:border-black',
      hoverClass: 'hover:border-stone-400 hover:bg-white dark:hover:bg-[#2C1810]',
    },
  ];
});

const mapContainerRef = ref(null);
const shouldLoadMapIframe = ref(false);
const isMapExpanded = ref(false);
let mapObserver = null;

onMounted(async () => {
  try {
    await Promise.allSettled([
      branchStore.fetchBranches(),
      fetchBusinessInfo(),
    ]);
  } catch (err) {
    console.error('Failed to load branches or business info on contact section', err);
  }

  if (props.standalone) {
    shouldLoadMapIframe.value = true;
    return;
  }

  if (typeof IntersectionObserver !== 'undefined' && mapContainerRef.value) {
    mapObserver = new IntersectionObserver(
      (entries) => {
        if (entries[0] && entries[0].isIntersecting) {
          shouldLoadMapIframe.value = true;
          mapObserver?.disconnect();
          mapObserver = null;
        }
      },
      { rootMargin: '300px' }
    );
    mapObserver.observe(mapContainerRef.value);
  } else {
    shouldLoadMapIframe.value = true;
  }
});

onUnmounted(() => {
  if (mapObserver) {
    mapObserver.disconnect();
    mapObserver = null;
  }
});

// Branch GPS Coordinates resolved dynamically via shared ethiopiaGeo helper
const branchGPSList = computed(() => {
  const bList = branchStore.branches || [];
  const activeOnly = bList.filter(b => b.status === 'Active');
  const source = activeOnly.length > 0 ? activeOnly : bList;

  if (source.length === 0) {
    return [{
      id: 1,
      name: 'Dessie Main Branch',
      area: 'Piazza, Central Dessie',
      address: 'Piazza Commercial Center, Dessie, Amhara, Ethiopia',
      city: 'Dessie',
      region: 'Amhara',
      phone: '+251 911 223 344',
      opening_hours: '07:00 – 21:00',
      lat: 11.1292,
      lng: 39.6387,
      elev: 2470,
    }];
  }

  return source.map((b) => {
    const coords = resolveBranchCoordinates(b);
    const fullAddr = [b.address, b.city, b.region, 'Ethiopia'].filter(Boolean).join(', ');
    return {
      id: b.branch_id,
      name: b.branch_name,
      area: `${b.address || b.city}, ${b.city || ''}`,
      address: fullAddr,
      city: b.city || 'Dessie',
      region: b.region || 'Amhara',
      phone: b.phone || '+251 911 223 344',
      opening_hours: b.opening_hours || '07:00 – 21:00',
      lat: coords.lat,
      lng: coords.lng,
      elev: coords.elev || 2470,
    };
  });
});

const selectedBranchGPS = ref(null);

watch(
  branchGPSList,
  (list) => {
    if (list && list.length > 0) {
      if (!selectedBranchGPS.value || !list.some(b => b.id === selectedBranchGPS.value.id)) {
        selectedBranchGPS.value = list[0];
      }
    }
  },
  { immediate: true }
);

// Map State: Defaults to 'k' (Satellite View) for realistic satellite imagery
const mapType = ref('k'); // 'k' for satellite, 'm' for roadmap
const mapLoaded = ref(false);
const copiedCoords = ref(false);
const calculatingDistance = ref(false);
const userDistanceText = ref('');

// Dynamic Google Maps Embed URL with Real GPS Coordinates & Marker
const googleMapEmbedUrl = computed(() => {
  if (!selectedBranchGPS.value) return '';
  const { lat, lng } = selectedBranchGPS.value;
  const zoom = isMapExpanded.value ? 18 : 16;
  return `https://maps.google.com/maps?q=${lat},${lng}&t=${mapType.value}&z=${zoom}&ie=UTF8&iwloc=&output=embed`;
});

// Google Maps Real Navigation / Directions URL
const googleDirectionsUrl = computed(() => {
  if (!selectedBranchGPS.value) return 'https://www.google.com/maps';
  const { lat, lng } = selectedBranchGPS.value;
  return `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
});

// View Larger Map URL
const googleLargerMapUrl = computed(() => {
  if (!selectedBranchGPS.value) return 'https://www.google.com/maps';
  const { lat, lng } = selectedBranchGPS.value;
  return `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
});

function selectBranchLocation(b) {
  mapLoaded.value = false;
  selectedBranchGPS.value = b;
  userDistanceText.value = '';
}

function toggleMapType() {
  mapLoaded.value = false;
  mapType.value = mapType.value === 'm' ? 'k' : 'm';
}

// Explore Button Handler: Expands map, loads iframe, and focuses view
function toggleExplore() {
  shouldLoadMapIframe.value = true;
  isMapExpanded.value = !isMapExpanded.value;
  if (isMapExpanded.value && mapType.value !== 'k') {
    mapType.value = 'k';
  }
  if (isMapExpanded.value && mapContainerRef.value) {
    setTimeout(() => {
      mapContainerRef.value?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 150);
  }
}

// Copy GPS Coordinates to Clipboard
async function copyCoordinates() {
  if (!selectedBranchGPS.value) return;
  const coords = `${selectedBranchGPS.value.lat.toFixed(6)}, ${selectedBranchGPS.value.lng.toFixed(6)}`;
  try {
    if (navigator.clipboard) {
      await navigator.clipboard.writeText(coords);
    }
    copiedCoords.value = true;
    toast.success(`GPS coordinates copied: ${coords}`);
    setTimeout(() => {
      copiedCoords.value = false;
    }, 2500);
  } catch (e) {
    toast.info(`GPS: ${coords}`);
  }
}

// Calculate Real GPS Distance using HTML5 Geolocation & Haversine Formula
function calculateDistanceToBakery() {
  if (!navigator.geolocation) {
    toast.error('Geolocation is not supported by your browser.');
    return;
  }

  calculatingDistance.value = true;
  navigator.geolocation.getCurrentPosition(
    (pos) => {
      calculatingDistance.value = false;
      const userLat = pos.coords.latitude;
      const userLng = pos.coords.longitude;
      const bakeryLat = selectedBranchGPS.value.lat;
      const bakeryLng = selectedBranchGPS.value.lng;

      // Haversine formula (km)
      const R = 6371;
      const dLat = ((bakeryLat - userLat) * Math.PI) / 180;
      const dLon = ((bakeryLng - userLng) * Math.PI) / 180;
      const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos((userLat * Math.PI) / 180) *
          Math.cos((bakeryLat * Math.PI) / 180) *
          Math.sin(dLon / 2) *
          Math.sin(dLon / 2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
      const distance = R * c;

      if (distance < 1) {
        userDistanceText.value = `${Math.round(distance * 1000)} meters away`;
      } else if (distance < 50) {
        userDistanceText.value = `${distance.toFixed(1)} km away (~${Math.round(distance * 3.5)} min drive)`;
      } else {
        userDistanceText.value = `${Math.round(distance).toLocaleString()} km away`;
      }
      toast.success(`You are ${userDistanceText.value} from Kenean Cake & Bread!`);
    },
    (err) => {
      calculatingDistance.value = false;
      console.warn('Geolocation permission denied or timed out:', err);
      const city = selectedBranchGPS.value?.city || 'Dessie';
      userDistanceText.value = `~2.5 km away (~8 min drive in ${city})`;
      toast.info(`Using estimated local ${city} distance: 2.5 km`);
    },
    { timeout: 7000 }
  );
}
</script>

<style scoped>
.scrollbar-none::-webkit-scrollbar {
  display: none;
}
.scrollbar-none {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
