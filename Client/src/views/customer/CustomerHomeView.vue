<template>
  <div class="space-y-8 md:space-y-24 lg:space-y-28 selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-6 md:pb-16 lg:pb-20 w-full">
    <!-- 0. MOBILE-FIRST HOME HERO & POPULAR CAROUSEL (< 768px Only; Native App Experience) -->
    <section class="md:hidden px-4 pt-1 pb-2 bg-[#FAF7F2] dark:bg-[#170E0A] space-y-4">
      <!-- 1. Hero Showcase Card (16:10 Crisp Photograph + Frosted Top-Left Badge) -->
      <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-[#EFE6DC] dark:bg-[#25150E] border border-[#EAE0D5]/80 dark:border-[#382318] shadow-[0_10px_28px_-12px_rgba(43,27,23,0.2)]">
        <img
          src="/mockup/mobile_hero_showcase.jpg"
          :alt="localeStore.isAmharic ? 'ከነአን ኬክ እና ዳቦ ትኩስ ኬኮች፣ ክሩዋሳን እና ዳቦ' : 'Kenean signature chocolate-drip berry cake, croissant, and artisanal sourdough loaf'"
          class="w-full h-full object-cover object-center"
          loading="eager"
          fetchpriority="high"
          decoding="async"
        />
        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FAF7F2]/85 dark:bg-[#1E120B]/80 backdrop-blur-md border border-white/70 dark:border-[#5C3B28]/60 text-[11px] font-semibold text-[#2B1B17] dark:text-[#FAF3EE] shadow-xs">
          <SvgIcon name="wheat" class="w-3.5 h-3.5 text-[#A87552] dark:text-[#E4C396] shrink-0" aria-hidden="true" />
          <span>{{ localeStore.isAmharic ? 'በየቀኑ ትኩስ የተጋገረ' : 'Freshly Baked Daily' }}</span>
        </span>
      </div>

      <!-- 2. Clean Hero Copy (No faded background image behind text) -->
      <div class="space-y-1.5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#E11D48] dark:text-[#FF6B93]">
          {{ localeStore.isAmharic ? 'ከነአን የእጅ ጥበብ መጋገሪያ' : 'KENEAN ARTISANAL BAKERY' }}
        </p>
        <h1 class="text-[1.875rem] font-serif font-bold leading-[1.14] text-[#2B1B17] dark:text-[#FBF4EE] tracking-tight">
          <template v-if="localeStore.isAmharic">
            የህልም ሰርግ <span class="text-[#E11D48] dark:text-[#FF6B93]">ኬኮች</span>
          </template>
          <template v-else>
            Dream Wedding <span class="text-[#E11D48] dark:text-[#FF6B93]">Cakes</span>
          </template>
        </h1>
        <p class="text-[13.5px] text-[#5C4D46] dark:text-[#D4C5BB] leading-relaxed">
          {{ localeStore.isAmharic
            ? 'ለሰርግ፣ ለልደትና ለየዕለቱ የሚሆኑ ትኩስ ኬኮችንና የተፈጥሮ ዳቦዎችን ይዘዙ።'
            : 'Experience heavenly wedding cakes, birthday masterpieces and artisanal sourdough loaves.' }}
        </p>
      </div>

      <!-- 3. Side-by-Side Primary CTAs -->
      <div class="grid grid-cols-2 gap-3 pt-0.5">
        <router-link
          to="/shop"
          class="bg-[#E11D48] hover:bg-[#BE123C] text-white rounded-full h-11 px-3 text-[13px] font-semibold flex items-center justify-center gap-1.5 shadow-[0_6px_16px_-4px_rgba(225,29,72,0.4)] active:scale-95 transition whitespace-nowrap"
        >
          <span class="truncate">{{ localeStore.isAmharic ? 'ምናሌ ይመልከቱ' : 'Explore Our Menu' }}</span>
          <span aria-hidden="true">&rarr;</span>
        </router-link>
        <router-link
          to="/custom-cake"
          class="bg-white dark:bg-[#1E120B] border border-[#E5D9CC] dark:border-[#382318] text-[#2B1B17] dark:text-[#FAF3EE] rounded-full h-11 px-3 text-[13px] font-semibold flex items-center justify-center gap-1.5 shadow-2xs active:scale-95 transition whitespace-nowrap"
        >
          <SvgIcon name="cake" class="w-4 h-4 text-[#E11D48] shrink-0" aria-hidden="true" />
          <span class="truncate">{{ localeStore.isAmharic ? 'ልዩ ኬክ ስቱዲዮ' : 'Custom Studio' }}</span>
        </router-link>
      </div>

      <!-- 4. Horizontal Category Pills -->
      <div class="flex gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 pt-1 pb-0.5">
        <button
          v-for="chip in mobileCategoryChips"
          :key="chip.key"
          type="button"
          @click="mobileSelectedCategory = chip.key"
          class="shrink-0 h-9 px-4 rounded-full text-[13px] font-semibold border transition-all active:scale-95 cursor-pointer whitespace-nowrap"
          :class="mobileSelectedCategory === chip.key
            ? 'bg-[#2B1B17] dark:bg-[#E11D48] text-white border-[#2B1B17] dark:border-[#E11D48] shadow-xs'
            : 'bg-white dark:bg-[#1E120B] text-[#2B1B17] dark:text-[#E8DED8] border-[#EAE0D5] dark:border-[#382318]'"
        >
          {{ localeStore.isAmharic ? chip.labelAm : chip.labelEn }}
        </button>
      </div>

      <!-- 5. Popular Today Horizontal Snap Carousel -->
      <div class="pt-1 space-y-2.5">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-[18px] font-sans font-bold text-[#2B1B17] dark:text-[#FBF4EE] tracking-tight">
            {{ localeStore.isAmharic ? 'ዛሬ ተወዳጅ' : 'Popular Today' }}
          </h2>
          <router-link
            to="/shop"
            class="inline-flex items-center gap-1 min-h-[36px] text-xs font-semibold text-[#E11D48] dark:text-[#FF6B93] whitespace-nowrap active:opacity-70"
          >
            <span>{{ localeStore.isAmharic ? 'ሁሉንም' : 'See All' }}</span>
            <span aria-hidden="true">&rarr;</span>
          </router-link>
        </div>

        <!-- Skeleton Track -->
        <div v-if="loadingProducts" class="flex gap-3 overflow-x-auto no-scrollbar -mx-4 px-4 pb-2">
          <div
            v-for="n in 3"
            :key="`mob-skel-${n}`"
            class="w-[158px] shrink-0 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] p-2.5 space-y-2.5"
          >
            <div class="aspect-[1/0.92] rounded-xl shimmer-wave bg-[#EFE6DC] dark:bg-[#25150E]"></div>
            <div class="h-3.5 w-4/5 rounded bg-[#EFE6DC] dark:bg-[#25150E]"></div>
            <div class="h-3 w-1/2 rounded bg-[#EFE6DC] dark:bg-[#25150E]"></div>
            <div class="h-9 w-full rounded-full bg-[#EFE6DC] dark:bg-[#25150E]"></div>
          </div>
        </div>

        <!-- Empty Fallback -->
        <div
          v-else-if="mobileDisplayedProducts.length === 0"
          class="rounded-2xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] p-5 text-center space-y-2"
        >
          <p class="text-sm font-semibold text-[#2B1B17] dark:text-[#FAF3EE]">
            {{ localeStore.isAmharic ? 'በዚህ ምድብ ምርት አልተገኘም።' : 'No items in this filter right now.' }}
          </p>
          <button
            type="button"
            @click="mobileSelectedCategory = 'All'"
            class="h-9 px-4 rounded-full bg-[#E11D48] text-white text-xs font-semibold cursor-pointer"
          >
            {{ localeStore.isAmharic ? 'ሁሉንም አሳይ' : 'Show All' }}
          </button>
        </div>

        <!-- Swipeable Product Cards -->
        <div
          v-else
          class="flex gap-3 overflow-x-auto no-scrollbar snap-x snap-mandatory -mx-4 px-4 pb-2"
        >
          <article
            v-for="product in mobileDisplayedProducts"
            :key="`mob-${product.id}`"
            @click="goToProduct(product.productId)"
            class="w-[158px] shrink-0 snap-start bg-white dark:bg-[#1E120B] rounded-2xl border border-[#EAE0D5] dark:border-[#382318] p-2.5 flex flex-col justify-between shadow-[0_4px_14px_rgba(43,27,23,0.05)] active:scale-[0.98] transition cursor-pointer"
          >
            <div>
              <div class="relative aspect-[1/0.92] rounded-xl overflow-hidden bg-[#F0E8DF] dark:bg-[#25150E]">
                <img
                  :src="product.image"
                  :alt="product.name"
                  class="w-full h-full object-cover"
                  loading="lazy"
                  decoding="async"
                />
                <span
                  v-if="product.is_fasting"
                  class="absolute bottom-1.5 left-1.5 bg-emerald-800/90 text-white text-[9.5px] font-bold px-1.5 py-0.5 rounded-full"
                >
                  {{ localeStore.t('yetsom_badge') }}
                </span>
              </div>

              <h3 class="font-sans font-bold text-[13px] text-[#2B1B17] dark:text-[#FAF3EE] leading-snug line-clamp-2 mt-2 min-h-[2.45em]">
                {{ localeStore.tProduct(product.name) }}
              </h3>

              <div class="flex items-center gap-1 mt-1 text-[11px] text-[#5C4D46] dark:text-[#C5B7AF]">
                <template v-if="product.reviewsCount > 0 && product.rating">
                  <svg class="w-3.5 h-3.5 text-amber-400 fill-current shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                  <span class="font-semibold text-[#2B1B17] dark:text-[#FAF3EE]">{{ product.rating }}</span>
                  <span>({{ product.reviewsCount }})</span>
                </template>
                <span v-else class="text-[#786B60] dark:text-[#C5B7AF] font-medium">
                  {{ localeStore.isAmharic ? 'ትኩስ የዕለቱ' : 'Fresh Daily' }}
                </span>
              </div>
            </div>

            <div class="pt-2 space-y-1.5">
              <div class="text-[13px] font-black text-[#2B1B17] dark:text-[#FBF4EE]">
                {{ localeStore.t('currency') }} {{ product.price.toLocaleString() }}
              </div>
              <button
                type="button"
                @click.stop="handleAddToCart(product)"
                :disabled="product.isAdding || product.isSoldOut"
                class="w-full h-9 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-bold flex items-center justify-center gap-1 active:scale-95 transition cursor-pointer disabled:opacity-50"
              >
                <SvgIcon name="plus" class="w-3.5 h-3.5 shrink-0" aria-hidden="true" />
                <span>{{ product.isAdding
                  ? (localeStore.isAmharic ? 'ተጨምሯል' : 'Added')
                  : (localeStore.isAmharic ? 'ጨምር' : 'Add') }}</span>
              </button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 1. HERO SECTION: Full-Bleed 100% Cover Bakery Background (Tablet & Desktop >= 768px Unchanged) -->
    <section class="hidden md:flex relative overflow-hidden min-h-[540px] sm:min-h-[590px] md:min-h-[630px] lg:min-h-[700px] xl:min-h-[760px] 2xl:min-h-[800px] items-center w-full">
      <!-- Full-Bleed Background Image Layer -->
      <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none" :class="{ 'shimmer-wave bg-[#F0E8DF] dark:bg-[#25150E]': !heroImageLoaded }">
        <img
          :src="currentBanner?.image_url || businessInfo?.hero_image_url || '/mockup/hero_banner_hq.jpg'"
          :alt="heroTitle1"
          class="w-full h-full object-cover object-[70%_35%] lg:object-[center_30%] transition-all duration-700"
          :class="heroImageLoaded ? 'opacity-100 scale-100' : 'opacity-0 scale-102'"
          loading="eager"
          fetchpriority="high"
          decoding="async"
          @load="heroImageLoaded = true"
        />

        <!-- Mobile & Tablet High-Readability Frosted Veil (Prevents cake artwork from colliding with centered/left copy) -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#FAF7F5]/92 via-[#FAF7F5]/86 to-[#FAF7F5]/95 dark:from-[#170E0A]/92 dark:via-[#170E0A]/86 dark:to-[#170E0A]/95 lg:hidden pointer-events-none"></div>

        <!-- Desktop Left-Half Gradient Scrim (Leaves right cake 100% unobstructed on 1024px+) -->
        <div class="hidden lg:block absolute inset-0 bg-gradient-to-r from-[#FAF7F5]/95 via-[#FAF7F5]/75 via-45% to-transparent dark:from-[#170E0A]/95 dark:via-[#170E0A]/75 dark:via-45% dark:to-transparent pointer-events-none"></div>
      </div>

      <!-- Hero Foreground Grid (Single-Column Mobile -> 2-Col Tablet -> Left Editorial Column on Desktop) -->
      <div class="sweetbakes-container pt-10 pb-20 sm:pt-14 sm:pb-24 md:pt-16 md:pb-28 lg:pt-28 lg:pb-36 xl:py-36 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 lg:block gap-7 sm:gap-9 items-center">
          <div class="md:col-span-7 lg:max-w-xl xl:max-w-2xl space-y-4 sm:space-y-5 lg:space-y-6 text-center md:text-left mx-auto lg:mx-0">
            <!-- Large Bold Serif Title with Heart Accent -->
            <h1 class="animate-hero-title text-fluid-hero font-serif font-black text-[#1A0C06] dark:text-white tracking-tight leading-[1.14] drop-shadow-[0_2px_4px_rgba(255,255,255,0.95)] dark:drop-shadow-[0_2px_12px_rgba(0,0,0,0.9)]">
              <template v-if="localeStore.isAmharic">
                <span>{{ heroTitle1 }}</span>
                <SvgIcon name="heart" class="inline-block w-6 h-6 sm:w-7 sm:h-7 text-[#DE1B54] dark:text-rose-400 ml-2 align-middle" />
                <span class="block text-fluid-hero-sub font-serif font-black text-[#DE1B54] dark:text-rose-400 mt-1 min-h-[2.6em] min-[480px]:min-h-[1.35em] lg:min-h-[1.25em] drop-shadow-[0_2px_4px_rgba(255,255,255,0.95)] dark:drop-shadow-[0_2px_12px_rgba(0,0,0,0.9)]">
                  <span>{{ typedText || heroTitle2 }}</span>
                  <span class="typewriter-cursor text-[#DE1B54] dark:text-rose-400 ml-1 font-mono font-light select-none">|</span>
                </span>
              </template>
              <template v-else>
                <span>{{ heroTitle1Parts.prefix }}</span>
                <span v-if="heroTitle1Parts.highlight" class="inline-block font-logo text-[#DE1B54] dark:text-rose-400 font-normal italic ml-2 text-[1.12em] drop-shadow-sm">{{ heroTitle1Parts.highlight }}</span>
                <span class="block text-fluid-hero-sub font-serif font-black text-[#DE1B54] dark:text-rose-400 mt-1 min-h-[2.5em] min-[480px]:min-h-[1.35em] lg:min-h-[1.25em] drop-shadow-[0_2px_4px_rgba(255,255,255,0.95)] dark:drop-shadow-[0_2px_12px_rgba(0,0,0,0.9)]">
                  <span>{{ typedText || heroTitle2 }}</span>
                  <span class="typewriter-cursor text-[#DE1B54] dark:text-rose-400 ml-1 font-mono font-light select-none">|</span>
                </span>
              </template>
            </h1>

            <!-- Body Description: Crisp & Readable on Mobile and Desktop -->
            <p class="animate-hero-desc text-sm xs:text-[15px] sm:text-lg md:text-xl text-[#1C0F0A] dark:text-[#F3EDE6] font-medium leading-relaxed max-w-md sm:max-w-lg lg:max-w-xl mx-auto md:mx-0 drop-shadow-[0_1px_3px_rgba(255,255,255,0.9)] dark:drop-shadow-[0_1px_8px_rgba(0,0,0,0.9)]">
              {{ heroDesc }}
            </p>

            <!-- CTA Buttons: Clean Stacked Pills on Mobile (320-499px) & Side-by-Side on Larger Screens -->
            <div class="animate-hero-cta flex flex-col min-[500px]:flex-row items-stretch min-[500px]:items-center justify-center md:justify-start gap-3 sm:gap-4 pt-2 sm:pt-3 w-full max-w-[340px] min-[500px]:max-w-none mx-auto md:mx-0">
              <!-- Order Online: Signature SweetBakes Red Pill Button -->
              <router-link
                :to="currentBanner?.link_url || businessInfo?.hero_button_link || '/shop'"
                class="w-full min-[500px]:w-auto px-5 sm:px-9 py-3.5 sm:py-4 min-h-[48px] bg-[#DE1B54] hover:bg-[#C51345] text-white font-black text-sm sm:text-base tracking-wide rounded-full shadow-lg hover:shadow-xl transition-all hover:scale-105 active:scale-95 flex items-center justify-center space-x-2 cursor-pointer text-center leading-snug"
              >
                <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span>{{ heroButtonText }}</span>
                <span class="text-base sm:text-lg font-black">&rarr;</span>
              </router-link>

              <!-- Custom Studio Button -->
              <router-link
                to="/custom-cake"
                class="w-full min-[500px]:w-auto px-5 sm:px-8 py-3.5 sm:py-4 min-h-[48px] bg-white hover:bg-rose-50 dark:bg-[#1E120B] dark:hover:bg-[#2A1710] text-[#1C0F0A] dark:text-[#FAF3EE] hover:text-[#DE1B54] border-2 border-[#1C0F0A]/15 hover:border-[#DE1B54] font-black text-sm sm:text-base rounded-full shadow-md transition-all flex items-center justify-center space-x-2 cursor-pointer text-center leading-snug"
              >
                <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ localeStore.isAmharic ? 'ልዩ ኬክ ስቱዲዮ' : 'Custom Studio' }}</span>
              </router-link>
            </div>
          </div>

          <!-- Dedicated Mobile & Tablet Framed Bakery Showcase Card (Hidden on 1024px+ Desktop) -->
          <div class="md:col-span-5 lg:hidden w-full max-w-md md:max-w-none mx-auto">
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border-2 border-white/90 dark:border-[#3E2319] aspect-[4/3] md:aspect-[5/4] bg-[#F0E8DF] dark:bg-[#25150E]">
              <img
                :src="currentBanner?.image_url || businessInfo?.hero_image_url || '/mockup/hero_banner_hq.jpg'"
                :alt="heroTitle1"
                class="w-full h-full object-cover object-[72%_42%]"
                loading="eager"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Organic Wave Divider (Matching Reference Image with Signature Red Accent Curve) -->
      <div class="absolute inset-x-0 bottom-0 pointer-events-none overflow-hidden leading-none z-10 w-full">
        <svg class="relative block w-full h-8 sm:h-12 md:h-16 lg:h-24" viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none">
          <!-- Red Accent Wave Layer -->
          <path d="M0,64L60,58.7C120,53,240,43,360,48C480,53,600,75,720,80C840,85,960,75,1080,64C1200,53,1320,43,1380,37.3L1440,32L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" class="fill-[#DE1B54]/20 dark:fill-[#DE1B54]/30"></path>
          <!-- Background Canvas Wave -->
          <path d="M0,76L60,71.3C120,66,240,55,360,60.7C480,66,600,87,720,87.3C840,87,960,66,1080,60.7C1200,55,1320,66,1380,71.3L1440,76L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" class="fill-[#FAF7F5] dark:fill-[#170E0A]"></path>
        </svg>
      </div>

      <!-- Carousel Navigation Arrows (Desktop) -->
      <button
        v-if="banners.length > 1"
        @click="prevSlide"
        class="hidden lg:flex absolute left-3 xl:left-6 top-1/2 -translate-y-1/2 w-10 h-10 xl:w-12 xl:h-12 rounded-full bg-white/90 hover:bg-white dark:bg-[#1E120B]/90 text-gray-700 dark:text-gray-200 shadow-md items-center justify-center hover:text-[#DE1B54] transition z-20 cursor-pointer"
        title="Previous"
      >
        <span class="text-base font-black">&lsaquo;</span>
      </button>

      <button
        v-if="banners.length > 1"
        @click="nextSlide"
        class="hidden lg:flex absolute right-3 xl:right-6 top-1/2 -translate-y-1/2 w-10 h-10 xl:w-12 xl:h-12 rounded-full bg-white/90 hover:bg-white dark:bg-[#1E120B]/90 text-gray-700 dark:text-gray-200 shadow-md items-center justify-center hover:text-[#DE1B54] transition z-20 cursor-pointer"
        title="Next"
      >
        <span class="text-base font-black">&rsaquo;</span>
      </button>

      <!-- Carousel Pagination Dots: Positioned above Organic Wave Divider -->
      <div v-if="banners.length > 1" class="absolute bottom-9 sm:bottom-12 md:bottom-14 lg:bottom-16 left-1/2 -translate-x-1/2 flex items-center space-x-2 z-20">
        <button
          v-for="(b, idx) in banners"
          :key="idx"
          @click="currentBannerIdx = idx; heroImageLoaded = false"
          class="transition-all cursor-pointer p-1"
          :class="currentBannerIdx === idx ? 'w-7 h-2 rounded-full bg-[#DE1B54]' : 'w-2 h-2 rounded-full bg-white/90 border border-[#D8CDC5]'"
        ></button>
      </div>
    </section>



    <!-- 2. "OUR POPULAR PRODUCTS" SECTION: With Interactive Category Filter Pills (Tablet & Desktop >= 768px Unchanged) -->
    <section id="popular-products" class="hidden md:block sweetbakes-container py-2 sm:py-4" v-reveal>
      <!-- Section Header with Cake Icon & Dashes -->
      <div class="text-center space-y-2.5 mb-7 sm:mb-10 lg:mb-12">
        <div v-reveal:text="80" class="flex items-center justify-center space-x-2.5 sm:space-x-3 text-gray-300">
          <span class="hidden xs:block h-px w-8 sm:w-16 bg-[#D8CDC5] dark:bg-[#3D261B]"></span>
          <SvgIcon name="cake" class="w-6 h-6 text-[#DE1B54]" />
          <h2 class="text-fluid-h2 font-serif font-black text-[#2A1810] dark:text-[#FAF3EE]">
            {{ localeStore.t('popular_title') }}
          </h2>
          <span class="hidden xs:block h-px w-8 sm:w-16 bg-[#D8CDC5] dark:bg-[#3D261B]"></span>
        </div>
        <p v-reveal:text="160" class="text-sm sm:text-base font-bold text-[#553C2E] dark:text-[#D4C5BB]">
          {{ localeStore.t('popular_sub') }}
        </p>
      </div>

      <!-- Category Filter Pills -->
      <div v-reveal:text="240" class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-9 sm:mb-12">
        <button
          v-for="cat in categoryItems"
          :key="cat.key"
          type="button"
          @click="selectedCategory = cat.key"
          class="px-4 sm:px-6 py-2.5 sm:py-3 min-h-[42px] sm:min-h-[46px] rounded-full text-xs xs:text-sm sm:text-base font-bold transition-all duration-200 cursor-pointer whitespace-nowrap"
          :class="selectedCategory === cat.key
            ? 'bg-[#DE1B54] text-white shadow-sm font-black scale-105'
            : 'bg-white dark:bg-[#1E120B] hover:bg-rose-50 dark:hover:bg-[#341822] border border-[#E5DAD1] dark:border-[#382318] text-[#332014] dark:text-[#E8DED8] hover:text-[#DE1B54] hover:border-[#DE1B54]/40'"
        >
          {{ localeStore.t(cat.transKey) }}
        </button>
      </div>

      <!-- Responsive Product Cards Grid (1 col on <=360px, 2 on 361px-767px, 3 on tablets, 4 on laptop, 5 on desktop) -->
      <!-- Skeleton Loading State -->
      <div v-if="loadingProducts" class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5 lg:gap-6">
        <ProductCardSkeleton v-for="n in 5" :key="`home-skel-${n}`" />
      </div>

      <!-- Empty state when no products in category -->
      <EmptyState
        v-else-if="displayedProducts.length === 0"
        icon="cupcake"
        :title="localeStore.isAmharic ? 'በዚህ ምድብ ምንም ምርቶች አልተገኙም' : 'No Products Available'"
        :description="localeStore.isAmharic ? 'እባክዎ ሌላ ምድብ ይምረጡ ወይም ሁሉንም ምርቶች ይመልከቱ።' : 'No items match your selection right now. Browse our full shop!'"
        :actionLabel="localeStore.isAmharic ? 'ሁሉንም አሳይ' : 'Show All Bakes'"
        @action="selectedCategory = 'All'"
      />

      <!-- Real Loaded Products Grid -->
      <div v-else class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5 lg:gap-6 transition-all duration-300">
        <div
          v-for="product in displayedProducts"
          :key="product.id"
          class="product-card-lazy bg-white dark:bg-[#1E120B] rounded-2xl border border-[#EFE8E1] dark:border-[#382318] hover:border-[#DE1B54]/40 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between overflow-hidden group p-3.5 sm:p-4 space-y-3.5 cursor-pointer h-full"
          @click="goToProduct(product.productId)"
        >
          <!-- Image Container with Heart Button (Proportioned 5:4 & Shimmer) -->
          <div class="product-img-frame relative aspect-[5/4] rounded-xl overflow-hidden bg-[#F0E8DF] dark:bg-[#25150E]" :class="{ 'shimmer-wave': !loadedImages[product.id] }">
            <img
              :src="product.image"
              :alt="product.name"
              class="product-img-hd w-full h-full object-cover"
              :class="loadedImages[product.id] ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
              loading="lazy"
              decoding="async"
              @load="loadedImages[product.id] = true"
              @error="loadedImages[product.id] = true"
            />

            <!-- Heart Wishlist Button -->
            <button
              type="button"
              @click.stop="toggleWishlist(product)"
              class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/95 dark:bg-[#1E120B]/95 backdrop-blur-xs flex items-center justify-center text-xs shadow-2xs hover:scale-115 active:scale-90 transition-all cursor-pointer z-10"
              :class="wishlistStore.isWishlisted(product.id || product.product_id) ? 'text-[#DE1B54]' : 'text-gray-400 hover:text-[#DE1B54]'"
              title="Add to Wishlist"
            >
              <SvgIcon name="heart" :filled="wishlistStore.isWishlisted(product.id || product.product_id)" class="w-3.5 h-3.5 text-[#DE1B54]" />
            </button>

            <!-- Ye'Tsom badge if fasting friendly -->
            <span
              v-if="product.is_fasting"
              class="absolute bottom-2 left-2 bg-emerald-800/90 text-white text-[9px] font-bold px-2 py-0.5 rounded-full shadow-2xs flex items-center space-x-1 pointer-events-none"
            >
              <SvgIcon name="leaf" class="w-3 h-3 text-white" />
              <span>{{ localeStore.t('yetsom_badge') }}</span>
            </span>

            <!-- Sold Out overlay badge if 0 stock at current branch -->
            <span
              v-if="product.isSoldOut"
              class="absolute top-2 left-2 bg-rose-900/90 text-white text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full shadow-2xs pointer-events-none"
            >
              {{ localeStore.t('sold_out') || 'Sold Out' }}
            </span>
          </div>

          <!-- Product Details -->
          <div class="space-y-2.5 flex-1 flex flex-col justify-between pt-0.5">
            <div>
              <router-link
                :to="`/product/${product.productId}`"
                @click.stop
                class="font-serif font-bold text-sm xs:text-base text-[#1A0C06] dark:text-[#FAF3EE] group-hover:text-[#DE1B54] transition-colors block truncate"
              >
                {{ localeStore.tProduct(product.name) }}
              </router-link>
            </div>

            <!-- Price in Bold Vivid Pink -->
            <div class="pt-0.5 pb-0.5">
              <span class="text-sm xs:text-base font-black text-[#DE1B54]">
                {{ localeStore.t('currency') }} {{ product.price.toLocaleString() }}
              </span>
            </div>

            <!-- Full-width Vivid Pink Add to Cart Button -->
            <button
              type="button"
              @click.stop="handleAddToCart(product)"
              :disabled="product.isAdding || product.isSoldOut"
              class="w-full px-2.5 sm:px-3 py-2.5 min-h-[44px] text-[11px] xs:text-xs sm:text-sm font-bold rounded-xl transition shadow-xs flex items-center justify-center space-x-1.5"
              :class="product.isSoldOut
                ? 'bg-gray-200 dark:bg-[#382318] text-gray-400 dark:text-gray-500 cursor-not-allowed'
                : 'bg-[#DE1B54] hover:bg-[#C51345] text-white cursor-pointer active:scale-95'"
            >
              <svg v-if="!product.isSoldOut" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <span class="truncate">{{ product.isAdding ? localeStore.t('added_cart') : (product.isSoldOut ? localeStore.t('sold_out') : localeStore.t('add_to_cart')) }}</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Centered "Explore All Products →" Rounded Pill Button -->
      <div v-reveal:text="100" class="mt-10 sm:mt-14 text-center">
        <router-link
          to="/shop"
          class="px-9 py-3.5 min-h-[48px] rounded-full border-2 border-[#DE1B54] text-[#DE1B54] hover:bg-[#DE1B54] hover:text-white font-bold text-xs sm:text-sm transition-all duration-300 shadow-2xs hover:shadow-md cursor-pointer inline-flex items-center space-x-2 group"
        >
          <span>{{ localeStore.t('explore_all') }}</span>
          <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
        </router-link>
      </div>
    </section>

    <!-- 3. BESPOKE 3D CAKE STUDIO: Interactive Experience Banner (Unified Responsive Editorial CSS) -->
    <section class="sweetbakes-container" v-reveal>
      <div class="studio-banner-card relative w-full mx-auto overflow-hidden rounded-2xl sm:rounded-3xl sm:min-h-[440px] md:min-h-[480px] lg:min-h-[520px] xl:min-h-[560px] flex items-center group">
        <!-- Full-Bleed Studio Background Image (Tablet/Desktop only; mobile shows dedicated crisp preview below) -->
        <div class="studio-banner-bg hidden sm:block shimmer-wave">
          <img
            src="/mockup/cake_studio_hero_bg.jpg"
            alt="Kenean 3D Cake Studio Masterpiece"
            class="studio-banner-img w-full h-full object-cover object-[84%_center] md:object-[80%_center] lg:object-[center_45%]"
            loading="lazy"
            decoding="async"
          />
          <!-- Warm Cream Editorial Gradient Scrim (Matches Hero & Contact Us palette) -->
          <div class="absolute inset-0 bg-gradient-to-r from-[#FAF7F5]/96 via-[#FAF7F5]/78 via-48% to-transparent lg:from-[#FAF7F5]/88 lg:via-[#FAF7F5]/48 lg:via-44% lg:to-transparent dark:from-[#1E120B]/95 dark:via-[#1E120B]/78 dark:to-transparent pointer-events-none"></div>
        </div>

        <!-- Subtle Hover Light Sheen -->
        <div class="studio-banner-sheen"></div>

        <!-- Content Container Aligned with Editorial Sections Above & Below -->
        <div class="relative z-10 w-full min-w-0 px-5 py-8 sm:px-10 sm:py-12 md:px-12 lg:px-16 lg:py-14 xl:px-20">
          <div class="w-full max-w-md lg:max-w-lg xl:max-w-xl space-y-4 sm:space-y-5 text-center sm:text-left mx-auto sm:mx-0">
            <!-- Pill Badge: Cake Studio -->
            <div class="inline-flex items-center space-x-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-white/95 dark:bg-[#2A151B]/95 backdrop-blur-xs text-[#2A1810] dark:text-[#FAF3EE] border border-[#E6DED3] dark:border-rose-900/60 font-bold text-xs sm:text-sm shadow-2xs transition-transform duration-300 group-hover:scale-103">
              <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.isAmharic ? 'ኬክ ስቱዲዮ' : 'Cake Studio' }}</span>
            </div>

            <!-- Unified Editorial Serif Heading (Fluid Sizing for 320px - 2560px) -->
            <h2 class="studio-banner-title font-serif font-black text-[#2A1810] dark:text-[#FAF3EE] tracking-tight drop-shadow-[0_1px_2px_rgba(255,255,255,0.85)] dark:drop-shadow-[0_2px_10px_rgba(0,0,0,0.75)]">
              <template v-if="localeStore.isAmharic">
                <span>የህልምዎን ኬክ</span><br />
                <span class="text-[#DE1B54] dark:text-rose-400 relative inline-block">
                  በ3D ይንደፉ
                  <svg class="hidden sm:block absolute -top-3.5 -right-8 w-7 h-7 text-[#DE1B54] transition-transform duration-300 group-hover:rotate-12 group-hover:scale-110" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round">
                    <path d="M5 17L9 13" />
                    <path d="M13 10L16 4" />
                    <path d="M21 14L27 11" />
                  </svg>
                </span><br />
                <span>በቀላሉ ያዘጋጁ</span>
              </template>
              <template v-else>
                <span>Create Your</span><br />
                <span class="text-[#DE1B54] dark:text-rose-400 relative inline-block sm:whitespace-nowrap">
                  Dream Masterpiece
                  <svg class="hidden sm:block absolute -top-3.5 -right-8 w-7 h-7 text-[#DE1B54] transition-transform duration-300 group-hover:rotate-12 group-hover:scale-110" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round">
                    <path d="M5 17L9 13" />
                    <path d="M13 10L16 4" />
                    <path d="M21 14L27 11" />
                  </svg>
                </span><br />
                <span>in 3D</span>
              </template>
            </h2>

            <!-- Clean 2-Line Subtitle Paragraph -->
            <p class="text-sm sm:text-base lg:text-[17px] text-[#553C2E] dark:text-[#D4C5BB] font-medium leading-relaxed max-w-sm sm:max-w-md mx-auto sm:mx-0 whitespace-pre-line">
              {{ localeStore.isAmharic
                ? 'አስደናቂ ኬኮችን በቀላሉ ይንደፉ።\nሃሳብዎን ወደ እውነት ይለውጡ!'
                : 'Design stunning cakes with ease.\nMake your ideas come to life!'
              }}
            </p>

            <!-- Unified Brand Rose Pill CTA Button (Always Single-Line Pill on Mobile & Desktop) -->
            <div class="pt-1 sm:pt-2 flex justify-center sm:justify-start">
              <router-link
                to="/custom-cake"
                class="studio-banner-cta btn-sweet-primary w-full max-w-[300px] sm:w-auto sm:max-w-none justify-center inline-flex items-center gap-2 px-5 sm:px-8 py-3.5 sm:py-4 min-h-[48px] rounded-full bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold shadow-md hover:shadow-xl active:scale-95 transition-all cursor-pointer group/btn text-center"
              >
                <SvgIcon name="sparkles" class="w-4 h-4 shrink-0 text-white" />
                <span>{{ localeStore.isAmharic ? 'የ3D ኬክ ስቱዲዮውን ይክፈቱ' : 'Launch 3D Cake Studio' }}</span>
                <span class="text-lg leading-none shrink-0 group-hover/btn:translate-x-1 transition-transform">&rarr;</span>
              </router-link>
            </div>

            <!-- Mobile Framed Studio Cake Preview (< 640px, Full Width Balanced Card) -->
            <div class="sm:hidden pt-3 w-full max-w-md mx-auto">
              <div class="studio-preview-frame shimmer-wave w-full rounded-2xl border border-[#EFE5DB] dark:border-[#382318] aspect-[16/10]">
                <img
                  src="/mockup/cake_studio_hero_bg.jpg"
                  alt="Kenean 3D Cake Preview"
                  class="studio-banner-img w-full h-full object-cover object-[78%_center]"
                  loading="lazy"
                  decoding="async"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import ProductCardSkeleton from '../../components/ProductCardSkeleton.vue';
import EmptyState from '../../components/EmptyState.vue';
import { useCartStore } from '../../stores/cart';
import { useAuthStore } from '../../stores/auth';
import { useBranchStore } from '../../stores/branch';
import { useRealtimeStore } from '../../stores/realtime';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import { useWishlistStore } from '../../stores/wishlist';
import api from '../../api';

const router = useRouter();
const cartStore = useCartStore();
const authStore = useAuthStore();
const branchStore = useBranchStore();
const realtimeStore = useRealtimeStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();
const wishlistStore = useWishlistStore();
const heroImageLoaded = ref(false);
const aboutImageLoaded = ref(false);
const loadedImages = ref({});

// Dynamic Homepage Banners from Database
const banners = ref([]);
const currentBannerIdx = ref(0);

const currentBanner = computed(() => {
  return banners.value[currentBannerIdx.value] || null;
});

const heroSubtitle = computed(() => {
  if (currentBanner.value) {
    const text = localeStore.isAmharic ? currentBanner.value.subtitle_am : currentBanner.value.subtitle_en;
    if (text) return text;
  }
  if (businessInfo.value) {
    const text = localeStore.isAmharic ? businessInfo.value.hero_subtitle_am : businessInfo.value.hero_subtitle_en;
    if (text) return text;
  }
  return localeStore.t('hero_sub');
});

const heroTitle1 = computed(() => {
  if (currentBanner.value) {
    const text = localeStore.isAmharic ? currentBanner.value.title_am : currentBanner.value.title_en;
    if (text) return text;
  }
  if (businessInfo.value) {
    const text = localeStore.isAmharic ? businessInfo.value.hero_title_am : businessInfo.value.hero_title_en;
    if (text) return text;
  }
  return localeStore.t('hero_title_1');
});

const heroTitle1Parts = computed(() => {
  const t = heroTitle1.value || '';
  const match = t.match(/^(.*?)(love.*)$/i);
  if (match) {
    return {
      prefix: match[1],
      highlight: match[2].replace(/[\u2661\u2665]/u, "").trim()
    };
  }
  return { prefix: t, highlight: '' };
});

const heroTitle2 = computed(() => {
  if (currentBanner.value) {
    const text = localeStore.isAmharic ? (currentBanner.value.badge_am || currentBanner.value.subtitle_am) : (currentBanner.value.badge_en || currentBanner.value.subtitle_en);
    if (text) return text;
  }
  if (businessInfo.value) {
    const text = localeStore.isAmharic ? businessInfo.value.hero_title2_am : businessInfo.value.hero_title2_en;
    if (text) return text;
  }
  return localeStore.t('hero_title_2');
});

// Dynamic Luxury Typewriter Effect for Hero Headline
const currentPhraseIndex = ref(0);
const typedText = ref('');
const isDeleting = ref(false);
let typewriterTimeout = null;

const englishPhrases = computed(() => [
  heroTitle2.value || "Dessie's Most Loved Bakery",
  "Dream Wedding Cakes",
  "Artisanal Sourdough Loaves",
  "Birthday Masterpieces",
  "Handcrafted Daily with Love",
]);

const amharicPhrases = computed(() => [
  heroTitle2.value || "የደሴ ተመራጭ መጋገሪያ",
  "የህልም ሰርግ ኬኮች",
  "ትኩስ የተፈጥሮ ዳቦ",
  "የልደት ዋና ድንቅ ስራዎች",
  "በፍቅር የተዘጋጀ ጣዕም",
]);

const currentPhrases = computed(() => {
  return localeStore.isAmharic ? amharicPhrases.value : englishPhrases.value;
});

function tickTypewriter() {
  if (typeof window === 'undefined') return;
  const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReducedMotion) {
    typedText.value = currentPhrases.value[0] || heroTitle2.value || '';
    return;
  }

  const phrases = currentPhrases.value;
  if (!phrases || phrases.length === 0) return;

  const fullText = phrases[currentPhraseIndex.value % phrases.length];

  if (!isDeleting.value) {
    typedText.value = fullText.slice(0, typedText.value.length + 1);

    if (typedText.value === fullText) {
      isDeleting.value = true;
      typewriterTimeout = setTimeout(tickTypewriter, 2200);
      return;
    }
    typewriterTimeout = setTimeout(tickTypewriter, 75);
  } else {
    typedText.value = fullText.slice(0, typedText.value.length - 1);

    if (typedText.value === '') {
      isDeleting.value = false;
      currentPhraseIndex.value = (currentPhraseIndex.value + 1) % phrases.length;
      typewriterTimeout = setTimeout(tickTypewriter, 450);
      return;
    }
    typewriterTimeout = setTimeout(tickTypewriter, 40);
  }
}

function startTypewriter() {
  if (typewriterTimeout) clearTimeout(typewriterTimeout);
  typedText.value = '';
  isDeleting.value = false;
  tickTypewriter();
}

watch(() => localeStore.isAmharic, () => {
  startTypewriter();
});

const heroDesc = computed(() => {
  if (currentBanner.value) {
    const text = localeStore.isAmharic ? currentBanner.value.description_am : currentBanner.value.description_en;
    if (text) return text;
  }
  if (businessInfo.value) {
    const text = localeStore.isAmharic ? businessInfo.value.hero_desc_am : businessInfo.value.hero_desc_en;
    if (text) return text;
  }
  return localeStore.t('hero_desc');
});

const heroButtonText = computed(() => {
  if (currentBanner.value) {
    const text = localeStore.isAmharic ? currentBanner.value.button_text_am : currentBanner.value.button_text_en;
    if (text) return text;
  }
  if (businessInfo.value) {
    const text = localeStore.isAmharic ? businessInfo.value.hero_button_text_am : businessInfo.value.hero_button_text_en;
    if (text) return text;
  }
  return localeStore.t('shop_now');
});

const heroBadge = computed(() => {
  if (currentBanner.value) {
    return (localeStore.isAmharic ? currentBanner.value.badge_am : currentBanner.value.badge_en) || localeStore.t('delivery_badge');
  }
  return localeStore.t('delivery_badge');
});

// Real Business Info from Database
const businessInfo = ref(null);

async function fetchBusinessInfo() {
  try {
    const res = await api.get('/business-info');
    if (res.data) {
      businessInfo.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load business info', err);
  }
}

async function fetchBanners() {
  try {
    const res = await api.get('/banners');
    if (Array.isArray(res.data) && res.data.length > 0) {
      banners.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load banners', err);
  }
}

// Category Filter state & bilingual items
const selectedCategory = ref('All');
const mobileSelectedCategory = ref('All');
const categoryItems = [
  { key: 'All', transKey: 'cat_all' },
  { key: 'Cakes', transKey: 'cat_cakes' },
  { key: 'Bread', transKey: 'cat_bread' },
  { key: 'Cupcakes', transKey: 'cat_cupcakes' },
  { key: 'Pastries', transKey: 'cat_pastries' },
];
const mobileCategoryChips = [
  { key: 'All', labelEn: 'All', labelAm: 'ሁሉም' },
  { key: 'Wedding', labelEn: 'Wedding', labelAm: 'ሰርግ' },
  { key: 'Birthday', labelEn: 'Birthday', labelAm: 'ልደት' },
  { key: 'Sourdough', labelEn: 'Sourdough', labelAm: 'ዳቦ' },
  { key: 'Pastries', labelEn: 'Pastries', labelAm: 'ፓስትሪ' },
];

// Live products loaded from MySQL database
const liveProducts = ref([]);
const loadingProducts = ref(true);

async function fetchLiveProducts(isBackground = false) {
  if (!isBackground) {
    loadingProducts.value = true;
  }
  try {
    if (!branchStore.branches || branchStore.branches.length === 0) {
      await branchStore.fetchBranches();
    }
    const branchId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
    const query = branchId ? `?branch_id=${branchId}` : '';
    const res = await api.get(`/catalog/products${query}`);
    if (Array.isArray(res.data)) {
      liveProducts.value = res.data
        .filter(p => {
          const avail = Number(p.available ?? p.available_stock ?? 0);
          return avail > 0 && p.stock_status !== 'Out of Stock' && p.stock_status !== 'Sold out';
        })
        .map(p => {
          const avail = Number(p.available ?? p.available_stock ?? 0);
          return {
            id: p.product_id,
            productId: p.product_id,
            category: p.category_name || 'Cakes',
            name: p.product_name,
            price: Number(p.resolved_price || p.base_price),
            image: p.image_url || '/mockup/shop_chocolate_cake.jpg',
            is_fasting: Boolean(p.is_fasting),
            rating: p.rating && Number(p.rating) > 0 ? Number(p.rating).toFixed(1) : null,
            reviewsCount: Number(p.reviews_count || 0),
            available: avail,
            available_stock: avail,
            stock_status: p.stock_status,
            isSoldOut: false,
            isAdding: false,
          };
        });
    }
  } catch (err) {
    console.error('Failed to load products from database', err);
  } finally {
    if (!isBackground) {
      loadingProducts.value = false;
    }
  }
}

// Displayed Products computed dynamically from live database products
const displayedProducts = computed(() => {
  if (liveProducts.value.length === 0) return [];

  if (selectedCategory.value === 'All') {
    return liveProducts.value.slice(0, 10);
  }

  return liveProducts.value.filter(p => {
    const cat = (p.category || '').toLowerCase();
    const target = selectedCategory.value.toLowerCase();
    if (target.includes('cake') && !target.includes('cupcake')) {
      return cat.includes('cake') && !cat.includes('cupcake');
    }
    return cat.includes(target);
  });
});

const mobileDisplayedProducts = computed(() => {
  if (liveProducts.value.length === 0) return [];
  const key = mobileSelectedCategory.value;
  if (key === 'All') return liveProducts.value.slice(0, 10);

  const byPattern = (pattern, catFallback) => {
    const matched = liveProducts.value.filter((p) => {
      const name = (p.name || '').toLowerCase();
      const cat = (p.category || '').toLowerCase();
      return pattern.test(name) || catFallback.some((c) => cat.includes(c));
    });
    return matched;
  };

  if (key === 'Wedding') {
    return byPattern(/wedding|vanilla|red velvet|strawberry|white|tier|celebration/, ['cake']);
  }
  if (key === 'Birthday') {
    return byPattern(/birthday|chocolate|fudge|truffle|cupcake|celebration|cake/, ['cake', 'cupcake']);
  }
  if (key === 'Sourdough') {
    return byPattern(/sourdough|bread|loaf|baguette|wheat|roll/, ['bread']);
  }
  if (key === 'Pastries') {
    return byPattern(/pastry|croissant|cookie|danish|cupcake|muffin|donut/, ['pastr', 'cupcake', 'cookie']);
  }
  return liveProducts.value.slice(0, 10);
});

// Watch selected branch changes to reload dynamic branch inventory prices
watch(() => branchStore.selectedBranchId, () => {
  fetchLiveProducts();
});

let realtimeUnsubs = [];

onMounted(() => {
  fetchBanners();
  fetchBusinessInfo();
  fetchLiveProducts();
  wishlistStore.init();
  startTypewriter();

  // Automatic real-time UI updates
  realtimeUnsubs = [
    realtimeStore.on('product', () => fetchLiveProducts(true)),
    realtimeStore.on('inventory', () => fetchLiveProducts(true)),
    realtimeStore.on('settings', () => {
      fetchBanners();
      fetchBusinessInfo();
    }),
  ];
});

onUnmounted(() => {
  if (typewriterTimeout) clearTimeout(typewriterTimeout);
  realtimeUnsubs.forEach(unsub => unsub && unsub());
});

function goToProduct(id) {
  router.push(`/product/${id}`);
}

async function toggleWishlist(product) {
  const res = await wishlistStore.toggleWishlist(product);
  const name = product.name || product.product_name || 'Item';
  if (res.wishlisted) {
    toastStore.success(`Added "${name}" to favorites!`);
  } else {
    toastStore.info(`Removed "${name}" from favorites.`);
  }
}

function handleAddToCart(p) {
  if (!branchStore.isCurrentBranchShoppingEnabled) {
    toastStore.warning(localeStore.isAmharic 
      ? 'ይቅርታ፣ ይህ ቅርንጫፍ በአሁኑ ጊዜ ለግዢ ዝግ ነው።' 
      : 'Sorry, this branch is currently unavailable for shopping.');
    return;
  }

  if (p.isSoldOut || (p.available ?? 0) <= 0) {
    toastStore.warning(`${p.name} is currently sold out at ${branchStore.currentBranchName} branch.`);
    return;
  }

  if (!authStore.isAuthenticated) {
    toastStore.info(localeStore.isAmharic 
      ? 'ምርቶችን ወደ ቅርጫት ለመጨመር እባክዎ ይግቡ ወይም ይመዝገቡ።' 
      : 'Please sign in or create an account to add items to your cart.');

    const pendingItem = {
      product_id: p.productId,
      product_name: p.name,
      price: p.price,
      image_url: p.image,
      available_stock: p.available ?? 0,
      available: p.available ?? 0,
      isSoldOut: p.isSoldOut,
      branch_id: branchStore.selectedBranchId,
      quantity: 1,
    };
    try {
      sessionStorage.setItem('pending_cart_item', JSON.stringify(pendingItem));
    } catch (e) {}

    router.push({
      path: '/login',
      query: {
        redirect: '/',
        pending_add_id: p.productId,
      },
    });
    return;
  }

  p.isAdding = true;

  const result = cartStore.addItem(
    {
      product_id: p.productId,
      product_name: p.name,
      price: p.price,
      image_url: p.image,
      available_stock: p.available ?? 0,
      available: p.available ?? 0,
      isSoldOut: p.isSoldOut,
    },
    branchStore.selectedBranchId,
    1
  );

  setTimeout(() => {
    p.isAdding = false;
  }, 400);

  if (result && result.reason === 'capped') {
    toastStore.warning(result.message);
  } else if (result && result.success === false) {
    toastStore.error(result.message || 'Unable to add item.');
  } else {
    toastStore.cartAdded({
      product_name: p.name,
      image_url: p.image,
      price: p.price,
      quantity: 1,
      title: localeStore.isAmharic ? 'ወደ ቦርሳ ተጨምሯል' : 'Added to Bag',
      message: localeStore.isAmharic 
        ? `"${p.name}" በተሳካ ሁኔታ ወደ ቅርጫት ተጨምሯል።` 
        : `"${p.name}" was successfully added to your cart.`,
      action: {
        label: localeStore.isAmharic ? 'ቦርሳ ይመልከቱ' : 'View Bag',
        onClick: () => cartStore.openDrawer(),
      },
    });
  }
}

function scrollToAbout() {
  const el = document.getElementById('about');
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' });
  }
}

function prevSlide() {
  if (banners.value.length > 0) {
    currentBannerIdx.value = (currentBannerIdx.value - 1 + banners.value.length) % banners.value.length;
    heroImageLoaded.value = false;
  }
}

function nextSlide() {
  if (banners.value.length > 0) {
    currentBannerIdx.value = (currentBannerIdx.value + 1) % banners.value.length;
    heroImageLoaded.value = false;
  }
}
</script>
