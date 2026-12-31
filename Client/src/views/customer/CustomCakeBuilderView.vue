<template>
  <div class="bg-[#F8F3EA] dark:bg-[#140C08] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans pb-16">
    <!-- TOP HEADER: Clean Kenean Warm Bakery Style -->
    <header class="max-w-6xl mx-auto px-4 pt-6 sm:pt-8 pb-4">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-[#E6DED3] dark:border-[#382318] pb-4 mb-5">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-[#DE1B54]">
            {{ localeStore.isAmharic ? 'ከነአን 3D ኬክ ስቱዲዮ' : 'Kenean 3D Cake Studio' }}
          </span>
          <h1 class="text-2xl sm:text-3xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] mt-0.5">
            {{ localeStore.isAmharic ? 'ልዩ የኬክ ትዕዛዝ' : 'Custom Cake Order' }}
          </h1>
          <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-0.5">
            {{ localeStore.isAmharic ? 'ኬክዎን በ3D ይንደፉ፣ ከቅርንጫፉ ይፋዊ ዋጋ ይቀበሉ እና ያረጋግጡ።' : 'Design your cake in 3D, receive an official branch quote, and confirm when ready.' }}
          </p>
        </div>

        <!-- 3-STEP STEPPER -->
        <div class="flex flex-wrap items-center gap-y-2 gap-x-1.5 sm:gap-x-3 text-xs sm:text-sm font-semibold">
          <button
            type="button"
            @click="goToStep(1)"
            class="flex items-center space-x-1.5 transition cursor-pointer"
            :class="activeStep === 1 ? 'text-[#DE1B54] font-bold' : (activeStep > 1 ? 'text-[#387A54] dark:text-emerald-400 font-bold' : 'text-[#786B60]')"
          >
            <span
              class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold"
              :class="activeStep === 1 ? 'bg-[#DE1B54] text-white' : (activeStep > 1 ? 'bg-[#387A54] text-white' : 'border border-[#D5C9BA] text-[#786B60] bg-white dark:bg-[#1E120B]')"
            >
              <template v-if="activeStep === 1">1</template><SvgIcon v-else name="check" class="w-3.5 h-3.5 text-white" />
            </span>
            <span>{{ localeStore.isAmharic ? 'ንደፍ' : 'Design' }}</span>
          </button>

          <span class="text-[#C5B7AF] font-normal">&rarr;</span>

          <button
            type="button"
            @click="goToStep(2)"
            class="flex items-center space-x-1.5 transition cursor-pointer"
            :class="activeStep === 2 ? 'text-[#DE1B54] font-bold' : (activeStep > 2 ? 'text-[#387A54] dark:text-emerald-400 font-bold' : 'text-[#786B60]')"
          >
            <span
              class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold"
              :class="activeStep === 2 ? 'bg-[#DE1B54] text-white' : (activeStep > 2 ? 'bg-[#387A54] text-white' : 'border border-[#D5C9BA] text-[#786B60] bg-white dark:bg-[#1E120B]')"
            >
              <template v-if="activeStep <= 2">2</template><SvgIcon v-else name="check" class="w-3.5 h-3.5 text-white" />
            </span>
            <span>{{ localeStore.isAmharic ? 'ገምግም' : 'Review' }}</span>
          </button>

          <span class="text-[#C5B7AF] font-normal">&rarr;</span>

          <button
            type="button"
            @click="goToStep(3)"
            class="flex items-center space-x-1.5 transition cursor-pointer"
            :class="activeStep === 3 ? 'text-[#DE1B54] font-bold' : 'text-[#786B60]'"
          >
            <span
              class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold"
              :class="activeStep === 3 ? 'bg-[#DE1B54] text-white' : 'border border-[#D5C9BA] text-[#786B60] bg-white dark:bg-[#1E120B]'"
            >
              3
            </span>
            <span>{{ localeStore.isAmharic ? 'ላክ' : 'Request Quote' }}</span>
          </button>
        </div>
      </div>
    </header>

    <!-- MAIN INTERACTIVE SECTION -->
    <main class="max-w-6xl mx-auto px-4 space-y-6">
      <!-- STEP 1: CUSTOMIZE YOUR CAKE (2-Column Studio Grid from Image 1) -->
      <div v-show="activeStep === 1" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- LEFT COLUMN: VISUALIZER CONTAINER -->
        <div class="lg:col-span-6 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 shadow-xs flex flex-col justify-between relative overflow-hidden">
          
          <!-- Top Bar inside Card -->
          <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F7EFE9] dark:border-[#2C1910] mb-2">
            <div class="flex items-center gap-1.5 sm:gap-2">
              <!-- 3D Studio Pill -->
              <button
                type="button"
                @click="switchVisualizerMode('3d')"
                :disabled="!webglSupported"
                class="px-2.5 sm:px-4 py-1.5 rounded-full text-xs font-bold transition flex items-center space-x-1.5 cursor-pointer shadow-2xs whitespace-nowrap"
                :class="visualizerMode === '3d' && webglSupported
                  ? 'bg-[#DE1B54] text-white' 
                  : 'bg-stone-100 text-stone-600 hover:bg-stone-200 dark:bg-stone-900 dark:text-stone-300'"
              >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>3D Studio</span>
              </button>

              <!-- 2D View Pill -->
              <button
                type="button"
                @click="switchVisualizerMode('2d')"
                class="px-2.5 sm:px-4 py-1.5 rounded-full text-xs font-bold transition flex items-center space-x-1.5 cursor-pointer shadow-2xs whitespace-nowrap"
                :class="visualizerMode === '2d' || !webglSupported
                  ? 'bg-[#DE1B54] text-white' 
                  : 'bg-stone-100 text-stone-600 hover:bg-stone-200 dark:bg-stone-900 dark:text-stone-300'"
              >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                  <circle cx="8.5" cy="8.5" r="1.5"/>
                  <polyline points="21 15 16 10 5 21"/>
                </svg>
                <span>2D View</span>
              </button>
            </div>

            <!-- Reset View Button -->
            <button
              type="button"
              @click="resetCameraView"
              class="px-2.5 sm:px-3 py-1 rounded-full text-xs text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-900 border border-stone-200 dark:border-stone-800 transition flex items-center space-x-1 cursor-pointer whitespace-nowrap"
            >
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.03 8.03 0 01-15.357-2m15.357 2H15" />
              </svg>
              <span>{{ localeStore.isAmharic ? 'ካሜራ መልስ' : 'Reset View' }}</span>
            </button>
          </div>

          <!-- Middle Viewport / Showcase Canvas -->
          <div class="relative w-full h-[280px] xs:h-[320px] sm:h-[400px] lg:h-[420px] rounded-2xl bg-[#FCF8F5] dark:bg-[#1A100B] border border-[#F0E6DE] dark:border-[#2C1910] flex items-center justify-center overflow-hidden">
            <!-- Snapshot Flash Animation -->
            <div
              v-if="snapshotFlash"
              class="absolute inset-0 bg-white/90 z-30 pointer-events-none transition-opacity duration-300"
            ></div>

            <!-- MODE 1: Three.js 3D WebGL Canvas -->
            <div
              v-show="visualizerMode === '3d' && webglSupported"
              class="w-full h-full relative flex items-center justify-center"
            >
              <canvas
                ref="threeCanvasRef"
                class="w-full h-full block cursor-grab active:cursor-grabbing touch-none select-none"
              ></canvas>

              <!-- Interaction Hint -->
              <div class="absolute bottom-2.5 inset-x-0 mx-auto max-w-[calc(100%-1.5rem)] w-fit px-3 py-1 bg-black/60 backdrop-blur-xs text-white text-[10px] rounded-full pointer-events-none flex items-center space-x-1.5 shadow-md">
                <SvgIcon name="sparkles" class="w-4 h-4 text-rose-500 shrink-0" />
                <span class="truncate">{{ localeStore.isAmharic ? 'ለመዞር ይጎትቱ • ለማቅረብ ያሸብርቁ' : 'Drag to rotate • Scroll to zoom • Touch friendly' }}</span>
              </div>
            </div>

            <!-- MODE 2: High-Resolution 2D Showcase (Exact image from Image 1) -->
            <div
              v-if="visualizerMode === '2d' || !webglSupported"
              class="w-full h-full relative flex items-center justify-center p-4"
            >
              <img
                src="/mockup/custom_cake_showcase.png"
                alt="Custom Cake Showcase"
                class="max-h-[360px] w-auto object-contain drop-shadow-xl"
              />
              <!-- Dedicated Message Overlay in 2D Mode -->
              <div
                v-if="message.trim()"
                class="absolute bottom-6 px-4 py-1.5 rounded-full shadow-lg border border-black/10 font-serif font-bold text-sm tracking-wide text-center"
                :style="{ backgroundColor: selectedCakeColor, color: selectedTextColor }"
              >
                &ldquo;{{ message }}&rdquo;
              </div>
            </div>
          </div>

          <!-- Bottom Controls Bar (Image 1 Controls) -->
          <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-3 pt-3.5 mt-1 border-t border-[#F7EFE9] dark:border-[#2C1910]">
            <!-- Rotate -->
            <button
              type="button"
              @click="autoRotate = !autoRotate"
              class="px-2.5 sm:px-3.5 py-1.5 rounded-full bg-white dark:bg-[#25150E] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-stone-800 hover:bg-stone-50 text-xs font-semibold flex items-center space-x-1.5 transition cursor-pointer shadow-2xs whitespace-nowrap"
              :class="autoRotate ? 'border-[#DE1B54] text-[#DE1B54]' : ''"
            >
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.03 8.03 0 01-15.357-2m15.357 2H15" />
              </svg>
              <span>{{ localeStore.isAmharic ? 'አሽከርክር' : 'Rotate' }}</span>
            </button>

            <!-- Zoom -->
            <button
              type="button"
              @click="cycleZoom"
              class="px-2.5 sm:px-3.5 py-1.5 rounded-full bg-white dark:bg-[#25150E] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-stone-800 hover:bg-stone-50 text-xs font-semibold flex items-center space-x-1.5 transition cursor-pointer shadow-2xs whitespace-nowrap"
            >
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                <line x1="11" y1="8" x2="11" y2="14"/>
                <line x1="8" y1="11" x2="14" y2="11"/>
              </svg>
              <span>{{ localeStore.isAmharic ? 'አቅርብ' : 'Zoom' }}</span>
            </button>

            <!-- Snapshot -->
            <button
              type="button"
              @click="take3DSnapshot"
              class="px-2.5 sm:px-3.5 py-1.5 rounded-full bg-white dark:bg-[#25150E] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-stone-800 hover:bg-stone-50 text-xs font-semibold flex items-center space-x-1.5 transition cursor-pointer shadow-2xs whitespace-nowrap"
            >
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
                <circle cx="12" cy="13" r="4"/>
              </svg>
              <span>{{ localeStore.isAmharic ? 'ፎቶ አንሳ' : 'Snapshot' }}</span>
            </button>

            <!-- Fullscreen -->
            <button
              type="button"
              @click="toggleFullscreen"
              class="p-1.5 rounded-full bg-white dark:bg-[#25150E] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-stone-800 hover:bg-stone-50 text-xs font-semibold transition cursor-pointer shadow-2xs"
              title="Fullscreen"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3" />
              </svg>
            </button>
          </div>
        </div>

        <!-- RIGHT COLUMN: OPTIONS SELECTION CARD -->
        <div class="lg:col-span-6 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 shadow-xs space-y-5">
          
          <!-- Card Header with flower/gear icon -->
          <div class="flex items-center space-x-3 pb-3 border-b border-[#F7EFE9] dark:border-[#2C1910]">
            <div class="w-9 h-9 rounded-xl bg-pink-100 text-[#DE1B54] flex items-center justify-center p-2 border border-pink-200 shadow-2xs">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-base sm:text-lg font-serif font-black text-[#2A1D15] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'ኬክዎን ይንደፉ' : 'Customize Your Cake' }}
              </h2>
              <p class="text-xs text-stone-500 dark:text-stone-400">
                {{ localeStore.isAmharic ? 'ምርጫዎችዎን ይምረጡና ለውጦቹን በቀጥታ ይመልከቱ' : 'Choose your options and see the changes instantly' }}
              </p>
            </div>
          </div>

          <!-- 1. Cake Flavor -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የኬክ ጣዕም' : 'Cake Flavor' }}
            </label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="fl in flavorsList"
                :key="fl.name"
                type="button"
                @click="selectFlavor(fl)"
                class="px-3.5 py-1.5 rounded-full border text-xs font-semibold flex items-center space-x-2 transition cursor-pointer"
                :class="flavor === fl.name
                  ? 'bg-rose-50 border-[#DE1B54] text-[#DE1B54] font-bold shadow-2xs' 
                  : 'bg-white dark:bg-[#25150E] border-stone-200 dark:border-stone-800 text-stone-700 dark:text-stone-300 hover:border-stone-300'"
              >
                <span class="w-3.5 h-3.5 rounded-full inline-block shrink-0 border border-black/10" :style="{ backgroundColor: fl.color }"></span>
                <SvgIcon v-if="flavor === fl.name" name="check" class="w-3.5 h-3.5 text-[#DE1B54]" />
                <span>{{ localeStore.isAmharic ? (fl.nameAm || fl.name) : fl.name }}</span>
              </button>
            </div>
          </div>

          <!-- 2. Frosting Type -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የክሬም አይነት' : 'Frosting Type' }}
            </label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="fr in frostingTypes"
                :key="fr.name"
                type="button"
                @click="frostingType = fr.name"
                class="px-4 py-1.5 rounded-full border text-xs font-semibold flex items-center space-x-1.5 transition cursor-pointer"
                :class="frostingType === fr.name
                  ? 'bg-rose-50 border-[#DE1B54] text-[#DE1B54] font-bold shadow-2xs' 
                  : 'bg-white dark:bg-[#25150E] border-stone-200 dark:border-stone-800 text-stone-700 dark:text-stone-300 hover:border-stone-300'"
              >
                <SvgIcon v-if="frostingType === fr.name" name="check" class="w-3.5 h-3.5 text-[#DE1B54]" />
                <span v-else class="w-3 h-3 rounded-full border border-black/10" :style="{ backgroundColor: fr.color }"></span>
                <span>{{ localeStore.isAmharic ? (fr.nameAm || fr.name) : fr.name }}</span>
              </button>
            </div>
          </div>

          <!-- 3. Cake Size & Tiers -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የኬክ መጠን እና ፎቆች' : 'Cake Size & Tiers' }}
            </label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="sz in sizePills"
                :key="sz.name"
                type="button"
                @click="selectSize(sz)"
                class="px-4 py-1.5 rounded-full border text-xs font-semibold flex items-center space-x-1.5 transition cursor-pointer"
                :class="cakeSize === sz.name
                  ? 'bg-rose-50 border-[#DE1B54] text-[#DE1B54] font-bold shadow-2xs' 
                  : 'bg-white dark:bg-[#25150E] border-stone-200 dark:border-stone-800 text-stone-700 dark:text-stone-300 hover:border-stone-300'"
              >
                <SvgIcon v-if="cakeSize === sz.name" name="check" class="w-3.5 h-3.5 text-[#DE1B54]" />
                <span v-else class="w-3 h-3 rounded-full bg-amber-100 border border-amber-300"></span>
                <span>{{ sz.name }}</span>
              </button>
            </div>
          </div>

          <!-- 4. Cake Color (8 Swatches from Image 1) -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የኬክ ቀለም' : 'Cake Color' }}
            </label>
            <div class="flex flex-wrap items-center gap-2.5">
              <button
                v-for="c in cakeColorSwatches"
                :key="c.hex"
                type="button"
                @click="selectedCakeColor = c.hex"
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border-2 transition transform hover:scale-110 flex items-center justify-center cursor-pointer shadow-xs"
                :style="{ backgroundColor: c.hex }"
                :class="selectedCakeColor === c.hex ? 'ring-2 ring-[#DE1B54] border-white scale-110' : 'border-stone-200'"
                :title="c.name"
              >
                <SvgIcon v-if="selectedCakeColor === c.hex" name="check" class="w-3.5 h-3.5" :class="c.hex === '#FFFDF9' ? 'text-black' : 'text-white'" />
              </button>
            </div>
          </div>

          <!-- 5. Custom Message (Max 50 chars with counter) -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የኬክ ላይ ጽሁፍ' : 'Custom Message' }}
            </label>
            <div class="relative">
              <input
                v-model="message"
                type="text"
                maxlength="50"
                placeholder="Happy Birthday!"
                class="w-full bg-[#FAF7F5] dark:bg-[#25150E] border border-stone-200 dark:border-stone-800 focus:border-[#DE1B54] focus:bg-white rounded-xl px-3.5 py-2 text-xs text-[#2A1D15] dark:text-[#FAF3EE] pr-16 focus:outline-none transition"
              />
              <span class="absolute right-3 top-2.5 text-[11px] font-mono text-stone-400">
                {{ message.length }} / 50
              </span>
            </div>
          </div>

          <!-- 6. Text Color (5 Swatches from Image 1) -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የጽሁፍ ቀለም' : 'Text Color' }}
            </label>
            <div class="flex flex-wrap items-center gap-2.5">
              <button
                v-for="tc in textColorSwatches"
                :key="tc.hex"
                type="button"
                @click="selectedTextColor = tc.hex"
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border-2 transition transform hover:scale-110 flex items-center justify-center cursor-pointer shadow-xs"
                :style="{ backgroundColor: tc.hex }"
                :class="selectedTextColor === tc.hex ? 'ring-2 ring-[#DE1B54] border-white scale-110' : 'border-stone-200'"
                :title="tc.name"
              >
                <SvgIcon v-if="selectedTextColor === tc.hex" name="check" class="w-3.5 h-3.5" :class="tc.hex === '#FFFFFF' ? 'text-black' : 'text-white'" />
              </button>
            </div>
          </div>

          <!-- 7. Font Style Dropdown -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300">
              {{ localeStore.isAmharic ? 'የጽሁፍ ቅርጸ ቁምፊ' : 'Font Style' }}
            </label>
            <select
              v-model="selectedFontStyle"
              class="w-full bg-[#FAF7F5] dark:bg-[#25150E] border border-stone-200 dark:border-stone-800 focus:border-[#DE1B54] focus:bg-white rounded-xl px-3.5 py-2 text-xs text-[#2A1D15] dark:text-[#FAF3EE] focus:outline-none transition cursor-pointer"
            >
              <option value="Elegant Script">Elegant Script</option>
              <option value="Bold Modern">Bold Modern</option>
              <option value="Classic Serif">Classic Serif</option>
              <option value="Playful Cursive">Playful Cursive</option>
            </select>
          </div>

          <!-- 8. Upload Reference Image (Optional) -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 dark:text-stone-300 flex items-center space-x-1.5">
              <SvgIcon name="camera" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.isAmharic ? 'የማጣቀሻ ፎቶ ይስቀሉ (አማራጭ)' : 'Upload Reference Image (Optional)' }}</span>
            </label>

            <div class="flex items-center space-x-3">
              <!-- Upload Dropzone -->
              <div
                @click="triggerUpload"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="onFileDrop"
                class="flex-1 border-2 border-dashed rounded-2xl p-4 text-center cursor-pointer transition hover:bg-rose-50/40"
                :class="isDragging ? 'border-[#DE1B54] bg-rose-50/50' : 'border-pink-200 bg-[#FCF8F5] dark:bg-[#25150E]'"
              >
                <input
                  ref="fileInput"
                  type="file"
                  accept="image/jpeg,image/png,image/webp,image/jpg"
                  class="hidden"
                  @change="onFileSelected"
                />
                <div class="flex flex-col items-center justify-center space-y-1">
                  <svg class="w-6 h-6 text-[#DE1B54]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg>
                  <span class="text-xs font-semibold text-stone-700 dark:text-stone-300">
                    {{ localeStore.isAmharic ? 'ፎቶ እዚህ ይጎትቱ ወይም ለመምረጥ ይጫኑ' : 'Drag & drop an image or click to upload' }}
                  </span>
                  <span class="text-[10px] text-stone-400">
                    JPG, JPEG, PNG, WEBP (Max 5MB)
                  </span>
                </div>
              </div>

              <!-- Uploaded Thumbnail Preview with Red 'x' Delete Button -->
              <div v-if="referenceImageUrl" class="relative shrink-0">
                <img
                  :src="referenceImageUrl"
                  alt="Reference Thumbnail"
                  class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border-2 border-[#DE1B54]/40 shadow-xs"
                />
                <button
                  type="button"
                  @click="removeReferenceImage"
                  class="absolute -top-2 -right-2 w-5 h-5 rounded-full bg-[#DE1B54] text-white flex items-center justify-center text-xs font-black shadow-md hover:bg-[#C51345] cursor-pointer"
                  title="Remove image"
                ><SvgIcon name="x" class="w-3.5 h-3.5" /></button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 2: REVIEW YOUR DESIGN -->
      <div v-show="activeStep === 2" class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex items-center justify-between border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
          <div>
            <h2 class="text-xl sm:text-2xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የኬክ ንድፍዎን ይገምግሙ' : 'Review Your Custom Cake Design' }}
            </h2>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'እባክዎ ከመላክዎ በፊት ሁሉንም ዝርዝሮች ያረጋግጡ።' : 'Verify your 3D design and specifications before sending to the branch baker.' }}
            </p>
          </div>
          <button
            type="button"
            @click="goToStep(1)"
            class="px-4 py-1.5 text-xs font-bold text-[#DE1B54] hover:bg-rose-50 dark:hover:bg-[#341822] rounded-xl transition cursor-pointer"
          >
            &larr; {{ localeStore.isAmharic ? 'ንድፍ ቀይር' : 'Edit Design' }}
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
          <div class="space-y-3">
            <div class="rounded-2xl overflow-hidden border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3] dark:bg-[#241710] p-4 text-center">
              <img
                :src="capturedSnapshotUrl || referenceImageUrl || '/mockup/custom_cake_showcase.png'"
                alt="Design Review"
                class="max-h-[280px] mx-auto object-contain rounded-xl"
              />
            </div>
            <div v-if="capturedSnapshotUrl && referenceImageUrl" class="flex items-center gap-3 p-3 rounded-xl bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318]">
              <img :src="referenceImageUrl" alt="Uploaded Reference" class="w-14 h-14 rounded-lg object-cover border border-[#E6DED3]" />
              <div class="text-xs">
                <div class="font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.isAmharic ? 'የተጫነ የማጣቀሻ ፎቶ ተያይዟል' : 'Inspiration photo attached' }}</div>
                <div class="text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ጋጋሪው የ3D ንድፍዎን እና ይህን ፎቶ በጋራ ያያል' : 'Our decorator will review this alongside your 3D view' }}</div>
              </div>
            </div>
          </div>

          <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'የኬክ ጣዕም:' : 'Cake Flavor:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ flavor }}</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'የክሬም አይነት:' : 'Frosting Type:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ frostingType }}</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'መጠን እና ፎቆች:' : 'Size & Tiers:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ cakeSize }}</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'የኬክ ላይ ጽሁፍ:' : 'Custom Message:' }}</span>
              <span class="font-bold text-[#DE1B54] italic text-right min-w-0 break-words">&ldquo;{{ message || '—' }}&rdquo;</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'የጽሁፍ ቀለም:' : 'Text Color:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ textColorName }}</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'ቅርጸ ቁምፊ:' : 'Font Style:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ selectedFontStyle }}</span>
            </div>
            <div class="flex justify-between gap-3 py-2 border-b border-[#EFE6DA] dark:border-[#382318]">
              <span class="text-[#786B60] shrink-0">{{ localeStore.isAmharic ? 'አዘጋጅ ቅርንጫፍ:' : 'Bakery Branch:' }}</span>
              <span class="font-bold text-right min-w-0 break-words">{{ chosenBranchName }}</span>
            </div>
          </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:gap-3 pt-3">
          <button
            type="button"
            @click="goToStep(1)"
            class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-[#E6DED3] dark:border-[#382318] font-bold text-sm text-center cursor-pointer"
          >
            &larr; {{ localeStore.isAmharic ? 'ተመለስ' : 'Back to Studio' }}
          </button>
          <button
            type="button"
            @click="goToStep(3)"
            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold text-sm text-center shadow-xs cursor-pointer"
          >
            {{ localeStore.isAmharic ? 'ቀጣይ፡ የዋጋ ጥያቄ አስገባ' : 'Continue to Request Quote' }} &rarr;
          </button>
        </div>
      </div>

      <!-- STEP 3: REQUEST QUOTE (Branch, Date Needed & Account Auto-Tracking) -->
      <div v-show="activeStep === 3" class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-8 space-y-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EFE6DA] dark:border-[#382318] pb-4">
          <div>
            <h2 class="text-xl sm:text-2xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'ትዕዛዝዎን ይላኩ' : 'Confirm Branch & Event Date' }}
            </h2>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'ክፍያ አሁን አይጠየቅም — መጀመሪያ የቅርንጫፉ ጋጋሪ ይፋዊ ዋጋ ይልክልዎታል።' : 'No payment required yet — your chosen Dessie branch will send an official quote for confirmation.' }}
            </p>
          </div>
          <button
            type="button"
            @click="goToStep(2)"
            class="px-4 py-1.5 text-xs font-bold text-[#DE1B54] hover:bg-rose-50 dark:hover:bg-[#341822] rounded-xl transition cursor-pointer shrink-0 self-start sm:self-auto"
          >
            &larr; {{ localeStore.isAmharic ? 'ንድፍ ገምግም' : 'Review Design' }}
          </button>
        </div>

        <form @submit.prevent="handleSubmitCustomCake" class="space-y-4 max-w-xl mx-auto text-sm">
          <!-- Logged-in Customer Auto-Tracking Summary Card -->
          <div
            v-if="hasSavedAccountContact && !useCustomContact"
            class="p-4 rounded-2xl bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] flex flex-col sm:flex-row sm:items-center justify-between gap-3"
          >
            <div class="space-y-0.5">
              <div class="inline-flex items-center gap-1.5 text-xs font-bold text-[#387A54] dark:text-emerald-400">
                <SvgIcon name="check" class="w-3.5 h-3.5" />
                <span>{{ localeStore.isAmharic ? 'ከመለያዎ የተወሰደ መረጃ' : 'Ordering with your Kenean account' }}</span>
              </div>
              <div class="font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ customerName }}</div>
              <div class="text-xs text-[#786B60] dark:text-[#C5B7AF]">
                {{ customerPhone }}<template v-if="customerEmail"> &middot; {{ customerEmail }}</template>
              </div>
            </div>
            <button
              type="button"
              @click="useCustomContact = true"
              class="text-xs font-bold text-[#DE1B54] hover:underline cursor-pointer self-start sm:self-center"
            >
              {{ localeStore.isAmharic ? 'ሌላ ስም/ስልክ ተጠቀም' : 'Use different contact' }}
            </button>
          </div>

          <template v-else>
            <div v-if="hasSavedAccountContact" class="flex justify-end">
              <button
                type="button"
                @click="restoreAccountContact"
                class="text-xs font-bold text-[#387A54] hover:underline cursor-pointer"
              >
                &larr; {{ localeStore.isAmharic ? 'የመለያዬን መረጃ መልስ' : 'Use my account contact details' }}
              </button>
            </div>

            <div>
              <label class="block font-bold mb-1">
                {{ localeStore.isAmharic ? 'ሙሉ ስም' : 'Full Name' }} *
              </label>
              <input
                v-model="customerName"
                type="text"
                required
                placeholder="e.g. Tigist Haile"
                class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none"
              />
            </div>

            <div>
              <label class="block font-bold mb-1">
                {{ localeStore.isAmharic ? 'ስልክ ቁጥር (የኢትዮጵያ)' : 'Phone Number (Ethiopian)' }} *
              </label>
              <input
                v-model="customerPhone"
                type="tel"
                required
                placeholder="09XX XXX XXX or 07XX XXX XXX"
                class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none"
              />
            </div>

            <div>
              <label class="block font-bold mb-1">
                {{ localeStore.isAmharic ? 'ኢሜይል (አማራጭ)' : 'Email Address (Optional)' }}
              </label>
              <input
                v-model="customerEmail"
                type="email"
                placeholder="you@example.com"
                class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none"
              />
            </div>
          </template>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-bold mb-1">
                {{ localeStore.isAmharic ? 'የሚያዘጋጀው ቅርንጫፍ' : 'Preparing Dessie Branch' }} *
              </label>
              <select
                v-model="preparingBranchId"
                required
                class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none cursor-pointer"
              >
                <option v-for="b in activeBranches" :key="b.branch_id" :value="b.branch_id">
                  {{ localeStore.tBranch(b.branch_name) }}
                </option>
              </select>
            </div>

            <div>
              <label class="block font-bold mb-1">
                {{ localeStore.isAmharic ? 'የሚፈለግበት ቀን' : 'Date Needed By' }} *
              </label>
              <input
                v-model="neededBy"
                type="date"
                :min="minDate"
                required
                class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none"
              />
            </div>
          </div>

          <div>
            <label class="block font-bold mb-1">
              {{ localeStore.isAmharic ? 'ተጨማሪ ማብራሪያ (አማራጭ)' : 'Special Instructions / Notes (Optional)' }}
            </label>
            <textarea
              v-model="description"
              rows="2"
              placeholder="Any specific decorations, dietary requests, or pickup/delivery notes..."
              class="w-full bg-[#FAF7F3] dark:bg-[#25150E] border border-[#E6DED3] dark:border-[#382318] rounded-xl px-3.5 py-2.5 focus:border-[#DE1B54] focus:outline-none"
            ></textarea>
          </div>

          <div class="pt-2">
            <button
              type="submit"
              :disabled="isSubmitting"
              class="w-full py-3.5 bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold rounded-2xl shadow-sm transition disabled:opacity-50 cursor-pointer flex items-center justify-center space-x-2"
            >
              <SvgIcon name="sparkles" class="w-4 h-4 text-white" />
              <span>{{ isSubmitting ? (localeStore.isAmharic ? 'በመላክ ላይ...' : 'Submitting Request...') : (localeStore.isAmharic ? 'የዋጋ ጥያቄ አስገባ' : 'Submit for Official Quote →') }}</span>
            </button>
          </div>
        </form>
      </div>

      <!-- BOTTOM ORDER SUMMARY CARD -->
      <section class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-5 sm:p-6 shadow-xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
          
          <!-- Left: Order Summary Spec List (7 cols) -->
          <div class="lg:col-span-7 flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-5">
            <!-- Thumbnail Image -->
            <div class="shrink-0">
              <img
                :src="capturedSnapshotUrl || referenceImageUrl || '/mockup/custom_cake_sample_thumb.jpg'"
                alt="Order Thumbnail"
                class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover border border-[#E6DED3] dark:border-[#382318] bg-[#FAF7F3]"
              />
            </div>

            <!-- Specs Table -->
            <div class="space-y-1 text-xs text-[#553B2D] dark:text-stone-300 w-full">
              <div class="flex items-center space-x-2 font-heading font-bold text-sm text-[#29231F] dark:text-[#FAF3EE] pb-1 border-b border-[#EFE6DA] dark:border-[#382318]">
                <svg class="w-4 h-4 text-[#DE1B54]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>{{ localeStore.isAmharic ? 'የትዕዛዝ ማጠቃለያ' : 'Design Summary' }}</span>
              </div>

              <div class="grid grid-cols-3 gap-1 pt-1">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'የኬክ ጣዕም' : 'Cake Flavor' }}</span>
                <span class="col-span-2 font-semibold">: {{ flavor }}</span>
              </div>
              <div class="grid grid-cols-3 gap-1">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'የክሬም አይነት' : 'Frosting Type' }}</span>
                <span class="col-span-2 font-semibold">: {{ frostingType }}</span>
              </div>
              <div class="grid grid-cols-3 gap-1">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'መጠን እና ፎቆች' : 'Size & Tiers' }}</span>
                <span class="col-span-2 font-semibold">: {{ cakeSize }}</span>
              </div>
              <div class="grid grid-cols-3 gap-1">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'የኬክ ላይ ጽሁፍ' : 'Message' }}</span>
                <span class="col-span-2 font-semibold text-[#DE1B54] truncate">: {{ message || '—' }}</span>
              </div>
              <div class="grid grid-cols-3 gap-1">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'የጽሁፍ ቀለም' : 'Text Color' }}</span>
                <span class="col-span-2 font-semibold">: {{ textColorName }}</span>
              </div>
              <div class="grid grid-cols-3 gap-1 items-center">
                <span class="text-[#786B60]">{{ localeStore.isAmharic ? 'ቅርንጫፍ' : 'Branch' }}</span>
                <div class="col-span-2 flex items-center space-x-1 min-w-0">
                  <span class="font-semibold text-xs shrink-0">:</span>
                  <select
                    v-model="preparingBranchId"
                    class="w-full min-w-0 truncate bg-transparent font-semibold text-xs text-[#29231F] dark:text-[#FAF3EE] border-b border-dashed border-[#D5C9BA] focus:outline-none cursor-pointer"
                  >
                    <option v-for="b in activeBranches" :key="b.branch_id" :value="b.branch_id">
                      {{ localeStore.tBranch(b.branch_name) }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Center: Estimated Starting Price (2 cols) -->
          <div class="lg:col-span-2 text-center lg:border-l lg:border-[#EFE6DA] dark:lg:border-[#382318] lg:pl-4 py-2">
            <span class="text-[11px] text-[#786B60] uppercase tracking-wider block font-semibold">
              {{ localeStore.isAmharic ? 'ግምታዊ መነሻ ዋጋ' : 'Est. Starting Price' }}
            </span>
            <div class="text-2xl sm:text-3xl font-bold text-[#DE1B54] font-heading pt-1">
              ETB {{ Number(estimatedPrice).toLocaleString() }}
            </div>
            <span class="text-[11px] text-[#786B60] block mt-0.5">
              {{ localeStore.isAmharic ? 'ዋጋው በቅርንጫፍ ይረጋገጣል' : 'Final quote by branch' }}
            </span>
          </div>

          <!-- Right: Advance CTA (3 cols) -->
          <div class="lg:col-span-3 flex flex-col items-center justify-center space-y-2">
            <button
              type="button"
              @click="handleAdvanceStep"
              :disabled="isSubmitting"
              class="w-full py-3 px-5 rounded-2xl bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white font-bold text-xs sm:text-sm shadow-sm transition cursor-pointer flex items-center justify-center space-x-2"
            >
              <span>{{ activeStep === 3 ? (localeStore.isAmharic ? 'የዋጋ ጥያቄ ላክ' : 'Submit for Quote') : (activeStep === 2 ? (localeStore.isAmharic ? 'ወደ ማረጋገጫ ቀጥል' : 'Continue to Branch & Date') : (localeStore.isAmharic ? 'ንድፍ ገምግም' : 'Review Design')) }} &rarr;</span>
            </button>

            <div class="flex items-center space-x-1.5 text-xs text-[#786B60] font-medium">
              <SvgIcon name="check" class="w-4 h-4 text-[#387A54]" />
              <span>{{ localeStore.isAmharic ? 'ቅድመ ክፍያ ዋጋው ሲጸድቅ ብቻ' : 'Pay only after quote approval' }}</span>
            </div>
          </div>
        </div>
      </section>

      <!-- VALUE PROPOSITION BOTTOM STRIP -->
      <footer class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] py-5 px-6 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#EFE6DA] dark:divide-[#382318] gap-4 md:gap-0">
          <div class="flex items-center space-x-3.5 px-4 py-2 justify-center sm:justify-start">
            <div class="w-10 h-10 rounded-xl bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] flex items-center justify-center border border-[#F5C6D4] dark:border-[#58263A] shrink-0">
              <SvgIcon name="cake" class="w-5 h-5" />
            </div>
            <div>
              <div class="text-sm font-bold">{{ localeStore.isAmharic ? 'በደሴ ትኩስ የተጋገረ' : 'Baked Fresh in Dessie' }}</div>
              <div class="text-xs text-[#786B60]">{{ localeStore.isAmharic ? 'ለበዓልዎ በጥንቃቄ የተዘጋጀ' : 'Crafted to order at your branch' }}</div>
            </div>
          </div>

          <div class="flex items-center space-x-3.5 px-4 py-2 justify-center sm:justify-start">
            <div class="w-10 h-10 rounded-xl bg-[#EEF6F1] dark:bg-[#13281C] text-[#387A54] flex items-center justify-center border border-[#C5DFCF] dark:border-[#254D34] shrink-0">
              <SvgIcon name="file-text" class="w-5 h-5" />
            </div>
            <div>
              <div class="text-sm font-bold">{{ localeStore.isAmharic ? 'ግልጽ የቅርንጫፍ ዋጋ' : 'Clear Branch Quotation' }}</div>
              <div class="text-xs text-[#786B60]">{{ localeStore.isAmharic ? 'ከስራ በፊት የተረጋገጠ ዋጋ' : 'Review & confirm before baking' }}</div>
            </div>
          </div>

          <div class="flex items-center space-x-3.5 px-4 py-2 justify-center sm:justify-start">
            <div class="w-10 h-10 rounded-xl bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] flex items-center justify-center border border-[#E6DED3] dark:border-[#382318] shrink-0">
              <SvgIcon name="heart" class="w-5 h-5 text-[#DE1B54]" />
            </div>
            <div>
              <div class="text-sm font-bold">{{ localeStore.isAmharic ? 'ቀላል ክፍያ' : 'Telebirr, CBE & Cash' }}</div>
              <div class="text-xs text-[#786B60]">{{ localeStore.isAmharic ? '50% ቅድመ ክፍያ ወይም ሙሉ' : '50% deposit or full confirmation' }}</div>
            </div>
          </div>
        </div>
      </footer>
    </main>

    <!-- SUBMITTED SUCCESS MODAL -->
    <div
      v-if="submittedModal"
      class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl max-w-md w-full p-6 sm:p-7 space-y-4 border border-[#E6DED3] dark:border-[#382318] shadow-2xl text-center">
        <div class="w-14 h-14 rounded-full bg-[#EEF6F1] text-[#387A54] flex items-center justify-center mx-auto">
          <SvgIcon name="check" class="w-7 h-7" />
        </div>
        <h3 class="text-xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
          {{ localeStore.isAmharic ? 'የልዩ ኬክ ጥያቄዎ ተልኳል!' : 'Custom Cake Request Sent!' }}
        </h3>
        <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
          {{ localeStore.isAmharic
            ? `የጥያቄ ቁጥርዎ #${requestNumber} ነው።`
            : `Your request reference is #${requestNumber}.` }}
        </p>
        <div class="p-3.5 bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] rounded-2xl text-xs space-y-1.5 text-left">
          <div class="font-bold text-[#29231F] dark:text-[#FAF3EE] uppercase tracking-wider text-[10px]">{{ localeStore.isAmharic ? 'ቀጣይ እርምጃዎች' : 'What Happens Next' }}</div>
          <div>1. {{ localeStore.isAmharic ? `${chosenBranchName} ጋጋሪ ንድፍዎን ይገመግማል።` : `${chosenBranchName} baker reviews your 3D design.` }}</div>
          <div>2. {{ localeStore.isAmharic ? 'ይፋዊ የETB ዋጋ በመለያዎ ውስጥ ይደርስዎታል።' : 'You receive the official ETB quote in Custom Cakes & Quotes.' }}</div>
          <div>3. {{ localeStore.isAmharic ? 'በቴሌብር፣ በሲቢኢ ብር ወይም በቅርንጫፍ አረጋግጠው ስራ ይጀመራል።' : 'Confirm via Telebirr, CBE Birr, or branch counter to start baking.' }}</div>
        </div>
        <div class="pt-2 flex flex-col sm:flex-row items-center gap-2">
          <router-link
            :to="authStore.user ? '/account?tab=custom-cakes' : '/track-order'"
            @click="submittedModal = false"
            class="w-full sm:flex-1 py-2.5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs font-bold rounded-xl transition text-center"
          >
            {{ authStore.user ? (localeStore.isAmharic ? 'ዋጋ እና ክፍያ ይከታተሉ' : 'Track Quote & Pay') : (localeStore.isAmharic ? 'ትዕዛዝ ይከታተሉ' : 'Track Request') }}
          </router-link>
          <button
            type="button"
            @click="submittedModal = false; activeStep = 1"
            class="w-full sm:flex-1 py-2.5 bg-[#FAF7F3] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] text-xs font-bold rounded-xl transition cursor-pointer"
          >
            {{ localeStore.isAmharic ? 'ተጨማሪ ኬክ ይንደፉ' : 'Design Another Cake' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import * as THREE from 'three';
import { useAuthStore } from '../../stores/auth';
import { useBranchStore } from '../../stores/branch';
import { useLocaleStore } from '../../stores/locale';
import { useToastStore } from '../../stores/toast';
import api from '../../api';

const authStore = useAuthStore();
const branchStore = useBranchStore();
const localeStore = useLocaleStore();
const toast = useToastStore();

// Step State: 1 = Customize, 2 = Review, 3 = Place Order
const activeStep = ref(1);

// Mode: 3d vs 2d
const visualizerMode = ref('3d');
const webglSupported = ref(true);
const autoRotate = ref(true);
const snapshotFlash = ref(false);
const capturedSnapshotUrl = ref(null);

// Three.js References & State
const threeCanvasRef = ref(null);
let scene = null;
let camera = null;
let renderer = null;
let cakeGroup = null;
let animationFrameId = null;
let resizeObserver = null;
let currentRotation = { x: 0.2, y: 0 };
let isDraggingOrbit = false;
let targetZoom = 8.5;

// Selection Options Matching Image 1
const flavor = ref('Red Velvet');
const frostingType = ref('Cream Cheese');
const cakeSize = ref('Medium (8")');
const selectedCakeColor = ref('#DE1B54');
const message = ref('Happy Birthday!');
const selectedTextColor = ref('#D4AF37');
const selectedFontStyle = ref('Elegant Script');

// Reference Image Upload State
const referenceImageUrl = ref(null);
const referenceImageFile = ref(null);
const fileInput = ref(null);
const isDragging = ref(false);

// Customer & Order Submission State
const preparingBranchId = ref(1);
const customerName = ref(authStore.user?.full_name || '');
const customerPhone = ref(authStore.user?.phone || '');
const customerEmail = ref(authStore.user?.email || '');
const useCustomContact = ref(false);
const hasSavedAccountContact = computed(() => Boolean(authStore.user?.full_name && authStore.user?.phone));
const activeBranches = computed(() =>
  (branchStore.branches || []).filter((b) => (!b.status || b.status === 'Active') && b.is_shopping_enabled !== false)
);
const neededBy = ref(new Date(Date.now() + 86400000 * 3).toISOString().split('T')[0]);
const description = ref('');
const isSubmitting = ref(false);
const submittedModal = ref(false);
const requestNumber = ref('CC-0840');

function restoreAccountContact() {
  useCustomContact.value = false;
  if (authStore.user) {
    customerName.value = authStore.user.full_name || '';
    customerPhone.value = authStore.user.phone || '';
    customerEmail.value = authStore.user.email || '';
  }
}

const minDate = computed(() => {
  const d = new Date(Date.now() + 86400000 * 2);
  return d.toISOString().split('T')[0];
});

// Flavors List with Dot Colors from Image 1
const flavorsList = [
  { name: 'Red Velvet', nameAm: 'ሬድ ቬልቬት', color: '#DE1B54' },
  { name: 'Chocolate', nameAm: 'ቸኮሌት', color: '#4A2C1D' },
  { name: 'Vanilla', nameAm: 'ቫኒላ', color: '#F5E6D3' },
  { name: 'Strawberry', nameAm: 'እንጆሪ', color: '#F472B6' },
];

// Frosting Types from Image 1
const frostingTypes = [
  { name: 'Cream Cheese', nameAm: 'ክሬም ቺዝ', color: '#FFF8F2' },
  { name: 'Buttercream', nameAm: 'ባተርክሬም', color: '#FDF0CD' },
];

// Size Pills with Tier and Price Mapping from Image 1
const sizePills = [
  { name: 'Small (6")', tiers: 1, price: 1800 },
  { name: 'Medium (8")', tiers: 1, price: 3200 },
  { name: 'Large (10")', tiers: 2, price: 4500 },
];

// 8 Cake Color Swatches from Image 1
const cakeColorSwatches = [
  { name: 'Rose Red Velvet', hex: '#DE1B54' },
  { name: 'Blush Pink', hex: '#F472B6' },
  { name: 'Mint Green', hex: '#22C55E' },
  { name: 'Sky Blue', hex: '#2563EB' },
  { name: 'Chocolate Brown', hex: '#4A2C1D' },
  { name: 'Pure Vanilla', hex: '#FFFDF9' },
  { name: 'Lavender Purple', hex: '#8B5CF6' },
  { name: 'Royal Gold', hex: '#D4AF37' },
];

// 4 Text Color Swatches matching Reference Image 1
const textColorSwatches = [
  { name: 'Royal Gold', hex: '#D4AF37' },
  { name: 'Blush Pink', hex: '#F472B6' },
  { name: 'Dark Charcoal', hex: '#1C1917' },
  { name: 'Amethyst Violet', hex: '#8B5CF6' },
];

// Calculated Estimated Price (Default ETB 3,200 as shown in Image 1)
const estimatedPrice = computed(() => {
  const selected = sizePills.find(s => s.name === cakeSize.value);
  return selected ? selected.price : 3200;
});

const textColorName = computed(() => {
  const match = textColorSwatches.find(t => t.hex === selectedTextColor.value);
  return match ? match.name : 'Gold';
});

const chosenBranchName = computed(() => {
  const b = branchStore.branches.find(br => br.branch_id === preparingBranchId.value);
  return b ? (localeStore.tBranch(b.branch_name) || b.branch_name) : 'Kenean Main Branch';
});

function selectFlavor(fl) {
  flavor.value = fl.name;
  if (fl.name === 'Red Velvet') selectedCakeColor.value = '#DE1B54';
  else if (fl.name === 'Chocolate') selectedCakeColor.value = '#4A2C1D';
  else if (fl.name === 'Vanilla') selectedCakeColor.value = '#FFFDF9';
  else if (fl.name === 'Strawberry') selectedCakeColor.value = '#F472B6';
}

function selectSize(sz) {
  cakeSize.value = sz.name;
}

function captureSilentSnapshot() {
  if (visualizerMode.value === '3d' && renderer && scene && camera) {
    try {
      renderer.render(scene, camera);
      capturedSnapshotUrl.value = renderer.domElement.toDataURL('image/jpeg', 0.9);
    } catch (e) {}
  }
}

function goToStep(step) {
  if (activeStep.value === 1 && step > 1) {
    captureSilentSnapshot();
  }
  activeStep.value = step;
}

function handleAdvanceStep() {
  if (activeStep.value === 1) {
    goToStep(2);
  } else if (activeStep.value === 2) {
    goToStep(3);
  } else {
    handleSubmitCustomCake();
  }
}

// =========================================================================
// THREE.JS 3D CAKE STUDIO ENGINE
// =========================================================================

function switchVisualizerMode(mode) {
  visualizerMode.value = mode;
  if (mode === '3d') {
    nextTick(() => {
      initThree();
    });
  }
}

function initThree() {
  if (!threeCanvasRef.value) return;

  try {
    const canvas = threeCanvasRef.value;
    const width = canvas.parentElement?.clientWidth || canvas.clientWidth || 460;
    const height = canvas.parentElement?.clientHeight || canvas.clientHeight || 380;

    if (renderer) {
      destroyThree();
    }

    scene = new THREE.Scene();
    camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 100);
    camera.position.set(0, 3.2, targetZoom);

    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: true,
      alpha: true,
      preserveDrawingBuffer: true,
    });
    renderer.setSize(width, height, false);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;

    // Lighting
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.95);
    scene.add(ambientLight);

    const dirLight = new THREE.DirectionalLight(0xfff8ee, 1.35);
    dirLight.position.set(5, 10, 7);
    dirLight.castShadow = true;
    scene.add(dirLight);

    const fillLight = new THREE.DirectionalLight(0xffe4e8, 0.55);
    fillLight.position.set(-5, 4, -4);
    scene.add(fillLight);

    cakeGroup = new THREE.Group();
    scene.add(cakeGroup);

    build3DCake();
    setupCanvasControls(canvas);

    // Render loop
    const animate = () => {
      animationFrameId = requestAnimationFrame(animate);

      if (autoRotate.value && !isDraggingOrbit && cakeGroup) {
        currentRotation.y += 0.007;
        cakeGroup.rotation.y = currentRotation.y;
      }

      if (camera) {
        camera.position.z += (targetZoom - camera.position.z) * 0.1;
        camera.lookAt(0, 1.4, 0);
      }

      if (renderer && scene && camera) {
        renderer.render(scene, camera);
      }
    };
    animate();

    if (window.ResizeObserver && canvas.parentElement) {
      resizeObserver = new ResizeObserver((entries) => {
        if (!entries[0]) return;
        const newW = entries[0].contentRect.width;
        const newH = entries[0].contentRect.height;
        if (newW > 0 && newH > 0) {
          camera.aspect = newW / newH;
          camera.updateProjectionMatrix();
          renderer.setSize(newW, newH, false);
        }
      });
      resizeObserver.observe(canvas.parentElement);
    }

    webglSupported.value = true;
  } catch (err) {
    console.warn('WebGL init fallback', err);
    webglSupported.value = false;
    visualizerMode.value = '2d';
  }
}

function build3DCake() {
  if (!cakeGroup) return;

  while (cakeGroup.children.length > 0) {
    const obj = cakeGroup.children[0];
    if (obj.geometry) obj.geometry.dispose();
    if (obj.material) {
      if (Array.isArray(obj.material)) obj.material.forEach(m => m.dispose());
      else obj.material.dispose();
    }
    cakeGroup.remove(obj);
  }

  const primaryColor = new THREE.Color(selectedCakeColor.value || '#DE1B54');
  const dripColor = new THREE.Color(0x3B2219); // chocolate drip

  const frostingMat = new THREE.MeshStandardMaterial({
    color: primaryColor,
    roughness: 0.32,
    metalness: 0.04,
  });

  const dripMat = new THREE.MeshStandardMaterial({
    color: dripColor,
    roughness: 0.22,
    metalness: 0.08,
  });

  // Cake Stand
  const standGeo = new THREE.CylinderGeometry(2.9, 3.1, 0.2, 48);
  const standMat = new THREE.MeshStandardMaterial({
    color: 0xd4af37, // golden plate
    metalness: 0.88,
    roughness: 0.2,
  });
  const standMesh = new THREE.Mesh(standGeo, standMat);
  standMesh.position.y = 0.1;
  cakeGroup.add(standMesh);

  // Pearl Ring Helper
  function addPearlRing(radius, y, count) {
    const pearlGeo = new THREE.SphereGeometry(0.075, 12, 12);
    const pearlMat = new THREE.MeshStandardMaterial({ color: 0xfffaea, roughness: 0.15 });
    for (let i = 0; i < count; i++) {
      const angle = (i / count) * Math.PI * 2;
      const pearl = new THREE.Mesh(pearlGeo, pearlMat);
      pearl.position.set(Math.cos(angle) * radius, y, Math.sin(angle) * radius);
      cakeGroup.add(pearl);
    }
  }

  const tiers = cakeSize.value.includes('Large') ? 2 : 1;

  // Base Tier
  const baseH = tiers === 1 ? 1.8 : 1.35;
  const baseR = 2.2;
  const baseY = 0.2 + baseH / 2;
  const baseGeo = new THREE.CylinderGeometry(baseR, baseR, baseH, 64);
  const baseMesh = new THREE.Mesh(baseGeo, frostingMat);
  baseMesh.position.y = baseY;
  cakeGroup.add(baseMesh);

  // Chocolate Drip Collar on Base with Varied Drops
  const drip1Geo = new THREE.CylinderGeometry(baseR + 0.03, baseR + 0.03, 0.16, 64);
  const drip1 = new THREE.Mesh(drip1Geo, dripMat);
  drip1.position.y = baseY + baseH / 2 - 0.08;
  cakeGroup.add(drip1);

  // Varied vertical chocolate drips cascading down the sides
  for (let i = 0; i < 20; i++) {
    const angle = (i / 20) * Math.PI * 2;
    const dripLen = 0.18 + ((i * 7) % 5) * 0.09;
    const dripDropGeo = new THREE.CylinderGeometry(0.06, 0.02, dripLen, 8);
    const dripDrop = new THREE.Mesh(dripDropGeo, dripMat);
    const dripR = baseR + 0.03;
    dripDrop.position.set(Math.cos(angle) * dripR, baseY + baseH / 2 - dripLen / 2, Math.sin(angle) * dripR);
    cakeGroup.add(dripDrop);
  }

  addPearlRing(baseR + 0.02, 0.25, 28);

  let currentTopY = 0.2 + baseH;

  // Tier 2 if Large
  if (tiers >= 2) {
    const midH = 1.25;
    const midR = 1.55;
    const midY = currentTopY + midH / 2;
    const midGeo = new THREE.CylinderGeometry(midR, midR, midH, 64);
    const midMesh = new THREE.Mesh(midGeo, frostingMat);
    midMesh.position.y = midY;
    cakeGroup.add(midMesh);

    const drip2Geo = new THREE.CylinderGeometry(midR + 0.03, midR + 0.03, 0.12, 64);
    const drip2 = new THREE.Mesh(drip2Geo, dripMat);
    drip2.position.y = midY + midH / 2 - 0.06;
    cakeGroup.add(drip2);

    addPearlRing(midR + 0.02, currentTopY + 0.05, 20);
    currentTopY += midH;
  }

  // Topper Strawberries and Berries
  addFruitToppings(currentTopY);

  // Inscription Plaque with User's Chosen Text, Color, and Font
  buildDedicationRibbon(baseR, baseY);
}

function addFruitToppings(topY) {
  const berryMat = new THREE.MeshStandardMaterial({ color: 0xc41230, roughness: 0.3 }); // strawberry red
  const blueberryMat = new THREE.MeshStandardMaterial({ color: 0x223366, roughness: 0.2 });

  // 5 Strawberries on top
  for (let i = 0; i < 5; i++) {
    const angle = (i / 5) * Math.PI * 2;
    const r = 0.9;
    const berryGeo = new THREE.ConeGeometry(0.24, 0.45, 12);
    const berry = new THREE.Mesh(berryGeo, berryMat);
    berry.position.set(Math.cos(angle) * r, topY + 0.22, Math.sin(angle) * r);
    berry.rotation.z = (Math.random() - 0.5) * 0.3;
    cakeGroup.add(berry);
  }

  // Blueberries
  for (let i = 0; i < 8; i++) {
    const angle = (i / 8) * Math.PI * 2 + 0.3;
    const r = 1.4;
    const bGeo = new THREE.SphereGeometry(0.12, 10, 10);
    const bMesh = new THREE.Mesh(bGeo, blueberryMat);
    bMesh.position.set(Math.cos(angle) * r, topY + 0.1, Math.sin(angle) * r);
    cakeGroup.add(bMesh);
  }

  // White Daisy Flowers with Gold Centers (from Reference Image)
  const petalMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.3 });
  const centerMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.3 });
  for (let i = 0; i < 4; i++) {
    const angle = (i / 4) * Math.PI * 2 + 0.8;
    const r = 1.15;
    const petalGeo = new THREE.CylinderGeometry(0.16, 0.16, 0.03, 16);
    const flower = new THREE.Mesh(petalGeo, petalMat);
    flower.position.set(Math.cos(angle) * r, topY + 0.05, Math.sin(angle) * r);
    cakeGroup.add(flower);

    const cGeo = new THREE.CylinderGeometry(0.06, 0.06, 0.04, 12);
    const center = new THREE.Mesh(cGeo, centerMat);
    center.position.set(Math.cos(angle) * r, topY + 0.06, Math.sin(angle) * r);
    cakeGroup.add(center);
  }

  // Chocolate Wafer Rolls / Sticks (from Reference Image)
  const waferMat = new THREE.MeshStandardMaterial({ color: 0x3d2314, roughness: 0.4 });
  for (let i = 0; i < 2; i++) {
    const waferGeo = new THREE.CylinderGeometry(0.05, 0.05, 0.9, 12);
    const wafer = new THREE.Mesh(waferGeo, waferMat);
    wafer.position.set(-0.35 + i * 0.25, topY + 0.38, -0.4);
    wafer.rotation.z = 0.5 - i * 0.3;
    wafer.rotation.x = -0.3;
    cakeGroup.add(wafer);
  }

  // Acrylic Gold Cake Topper ("Happy Birthday")
  const topperMat = new THREE.MeshStandardMaterial({ color: 0xd4af37, metalness: 0.85, roughness: 0.2 });
  const topperStemGeo = new THREE.CylinderGeometry(0.03, 0.03, 0.9, 8);
  const topperStem = new THREE.Mesh(topperStemGeo, topperMat);
  topperStem.position.set(0, topY + 0.45, 0);
  cakeGroup.add(topperStem);

  const topperArcGeo = new THREE.TorusGeometry(0.55, 0.04, 8, 32, Math.PI);
  const topperArc = new THREE.Mesh(topperArcGeo, topperMat);
  topperArc.position.set(0, topY + 0.85, 0);
  topperArc.rotation.z = Math.PI;
  cakeGroup.add(topperArc);
}

function buildDedicationRibbon(baseR, baseY) {
  if (!message.value || !message.value.trim()) return;

  const canvas = document.createElement('canvas');
  canvas.width = 512;
  canvas.height = 128;
  const ctx = canvas.getContext('2d');

  // Background ribbon plaque
  ctx.fillStyle = '#FFF8F2';
  ctx.beginPath();
  if (ctx.roundRect) {
    ctx.roundRect(8, 8, 496, 112, 24);
  } else {
    ctx.rect(8, 8, 496, 112);
  }
  ctx.fill();

  // Border matching user's selected text color
  ctx.lineWidth = 5;
  ctx.strokeStyle = selectedTextColor.value || '#D4AF37';
  ctx.stroke();

  // Typography font mapping
  let fontFam = '"Playfair Display", Georgia, serif';
  if (selectedFontStyle.value === 'Elegant Script') {
    fontFam = '"Dancing Script", "Brush Script MT", cursive';
  } else if (selectedFontStyle.value === 'Bold Modern') {
    fontFam = '"Montserrat", "Inter", sans-serif';
  } else if (selectedFontStyle.value === 'Playful Cursive') {
    fontFam = '"Pacifico", "Comic Sans MS", cursive';
  }

  ctx.fillStyle = selectedTextColor.value || '#D4AF37';
  ctx.font = `bold 28px ${fontFam}`;
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  const textToDraw = message.value.length > 28 ? message.value.substring(0, 26) + '...' : message.value;
  ctx.fillText(textToDraw, 256, 64);

  const texture = new THREE.CanvasTexture(canvas);
  texture.needsUpdate = true;

  const plaqueGeo = new THREE.PlaneGeometry(1.6, 0.42);
  const plaqueMat = new THREE.MeshBasicMaterial({
    map: texture,
    transparent: true,
  });

  const plaqueMesh = new THREE.Mesh(plaqueGeo, plaqueMat);
  plaqueMesh.position.set(0, baseY, baseR + 0.05);
  cakeGroup.add(plaqueMesh);
}

function setupCanvasControls(canvas) {
  let isDown = false;
  let startX = 0;
  let startY = 0;

  function onPointerDown(clientX, clientY) {
    isDown = true;
    isDraggingOrbit = true;
    startX = clientX;
    startY = clientY;
  }

  function onPointerMove(clientX, clientY) {
    if (!isDown || !cakeGroup) return;
    const deltaX = clientX - startX;
    const deltaY = clientY - startY;
    startX = clientX;
    startY = clientY;

    currentRotation.y += deltaX * 0.012;
    currentRotation.x = Math.max(-0.15, Math.min(0.65, currentRotation.x + deltaY * 0.008));
    cakeGroup.rotation.y = currentRotation.y;
    cakeGroup.rotation.x = currentRotation.x;
  }

  function onPointerUp() {
    isDown = false;
    isDraggingOrbit = false;
  }

  canvas.addEventListener('mousedown', (e) => onPointerDown(e.clientX, e.clientY));
  window.addEventListener('mousemove', (e) => onPointerMove(e.clientX, e.clientY));
  window.addEventListener('mouseup', onPointerUp);

  canvas.addEventListener('touchstart', (e) => {
    if (e.touches.length === 1) onPointerDown(e.touches[0].clientX, e.touches[0].clientY);
  }, { passive: true });
  window.addEventListener('touchmove', (e) => {
    if (e.touches && e.touches.length === 1) onPointerMove(e.touches[0].clientX, e.touches[0].clientY);
  }, { passive: true });
  window.addEventListener('touchend', onPointerUp);

  canvas.addEventListener('wheel', (e) => {
    e.preventDefault();
    targetZoom = Math.max(5.5, Math.min(13.0, targetZoom + e.deltaY * 0.005));
  }, { passive: false });
}

function resetCameraView() {
  targetZoom = 8.5;
  currentRotation = { x: 0.2, y: 0 };
  if (cakeGroup) {
    cakeGroup.rotation.set(0.2, 0, 0);
  }
}

function cycleZoom() {
  if (targetZoom < 7.0) targetZoom = 8.5;
  else if (targetZoom < 9.5) targetZoom = 11.0;
  else targetZoom = 6.0;
}

function take3DSnapshot() {
  snapshotFlash.value = true;
  setTimeout(() => { snapshotFlash.value = false; }, 300);

  if (renderer && scene && camera) {
    renderer.render(scene, camera);
    const snap = renderer.domElement.toDataURL('image/jpeg', 0.95);
    capturedSnapshotUrl.value = snap;
    toast.success('3D Snapshot captured and attached to your design!');
  }
}

function toggleFullscreen() {
  const el = threeCanvasRef.value?.parentElement;
  if (!el) return;
  if (!document.fullscreenElement) {
    el.requestFullscreen?.().catch(() => {});
  } else {
    document.exitFullscreen?.().catch(() => {});
  }
}

function destroyThree() {
  if (animationFrameId) cancelAnimationFrame(animationFrameId);
  if (resizeObserver) resizeObserver.disconnect();
  if (renderer) renderer.dispose();
  scene = null;
  camera = null;
  cakeGroup = null;
}

// Watchers for real-time 3D cake updates
watch(
  [flavor, cakeSize, frostingType, selectedCakeColor, message, selectedTextColor, selectedFontStyle],
  () => {
    if (visualizerMode.value === '3d' && cakeGroup) {
      build3DCake();
    }
  },
  { deep: true }
);

// File upload handlers
function triggerUpload() {
  fileInput.value?.click();
}

function onFileSelected(e) {
  const file = e.target.files?.[0];
  if (file) handleFile(file);
}

function onFileDrop(e) {
  isDragging.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) handleFile(file);
}

async function handleFile(file) {
  if (!file.type.startsWith('image/')) {
    toast.error('Please upload a valid image file (JPG, PNG, WEBP).');
    return;
  }
  if (file.size > 5 * 1024 * 1024) {
    toast.error('File exceeds 5MB limit.');
    return;
  }

  referenceImageFile.value = file;
  referenceImageUrl.value = URL.createObjectURL(file);

  // Upload to server
  const formData = new FormData();
  formData.append('image', file);
  try {
    const res = await api.post('/custom-cakes/upload-image', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    if (res.data?.image_url) {
      referenceImageUrl.value = res.data.image_url;
      toast.success('Reference design uploaded!');
    }
  } catch (err) {
    // Keep local preview if upload fails
    toast.info('Local preview saved.');
  }
}

function removeReferenceImage() {
  referenceImageUrl.value = null;
  referenceImageFile.value = null;
  if (fileInput.value) fileInput.value.value = '';
}

// Submit Order
async function handleSubmitCustomCake() {
  if (!customerName.value.trim()) {
    toast.error('Please enter your full name.');
    activeStep.value = 3;
    return;
  }
  const cleanPhone = (customerPhone.value || '').trim().replace(/[\s\-]/g, '');
  const ethiopianPhoneRegex = /^(?:\+251|0)?[97]\d{8}$/;
  if (!cleanPhone || !ethiopianPhoneRegex.test(cleanPhone)) {
    toast.error('Please enter a valid Ethiopian phone number (e.g. 09XX XXX XXX or 07XX XXX XXX).');
    activeStep.value = 3;
    return;
  }

  isSubmitting.value = true;
  try {
    const payload = {
      branch_id: preparingBranchId.value,
      customer_name: customerName.value.trim(),
      customer_phone: cleanPhone,
      customer_email: customerEmail.value ? customerEmail.value.trim() : null,
      cake_size: cakeSize.value,
      flavor: `${flavor.value} with ${frostingType.value}`,
      needed_by: neededBy.value,
      design: `${flavor.value} Custom Cake. Font: ${selectedFontStyle.value}. Color: ${selectedCakeColor.value}. ${description.value || ''}`,
      design_config: {
        cakeFlavor: flavor.value,
        frostingType: frostingType.value,
        cakeSize: cakeSize.value,
        cakeColor: selectedCakeColor.value,
        message: message.value,
        textColor: selectedTextColor.value,
        fontStyle: selectedFontStyle.value,
        estimatedPrice: estimatedPrice.value,
      },
      snapshot_url: capturedSnapshotUrl.value || null,
      message: message.value,
      image_urls: referenceImageUrl.value ? [referenceImageUrl.value] : [],
    };

    const res = await api.post('/custom-cakes', payload);
    requestNumber.value = res.data?.request_number || res.data?.cake_request?.request_number || 'CC-0840';
    submittedModal.value = true;
    toast.success(localeStore.isAmharic ? 'የልዩ ኬክ ጥያቄዎ በተሳካ ሁኔታ ተልኳል!' : 'Custom cake request submitted for branch quote!');
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to submit order. Please check all fields.');
  } finally {
    isSubmitting.value = false;
  }
}

onMounted(async () => {
  if (branchStore.branches.length === 0) {
    await branchStore.fetchBranches();
  }
  const active = activeBranches.value;
  if (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') {
    const picked = active.find((b) => Number(b.branch_id) === Number(branchStore.selectedBranchId));
    preparingBranchId.value = picked ? Number(picked.branch_id) : (active[0]?.branch_id || 1);
  } else if (active.length > 0) {
    preparingBranchId.value = Number(active[0].branch_id);
  }

  if (authStore.user) {
    if (authStore.user.full_name) customerName.value = authStore.user.full_name;
    if (authStore.user.phone) customerPhone.value = authStore.user.phone;
    if (authStore.user.email) customerEmail.value = authStore.user.email;
  }

  if (visualizerMode.value === '3d') {
    nextTick(() => {
      initThree();
    });
  }
});

onUnmounted(() => {
  destroyThree();
});
</script>
