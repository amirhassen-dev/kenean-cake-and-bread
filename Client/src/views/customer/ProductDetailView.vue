<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-5 sm:py-8 space-y-8">

      <!-- 1. BREADCRUMB + ACTIVE DESSIE BRANCH CONTEXT -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-1">
        <nav class="flex items-center space-x-2 text-sm text-[#786B60] dark:text-[#C5B7AF] font-medium overflow-x-auto whitespace-nowrap">
          <router-link to="/" class="hover:text-[#DE1B54] flex items-center transition" aria-label="Home">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
          </router-link>
          <span class="opacity-40">&rsaquo;</span>
          <router-link to="/shop" class="hover:text-[#DE1B54] transition">{{ localeStore.t('shop') }}</router-link>
          <span class="opacity-40">&rsaquo;</span>
          <router-link :to="`/shop?category=${encodeURIComponent(categoryName)}`" class="hover:text-[#DE1B54] transition">
            {{ categoryName }}
          </router-link>
          <span class="opacity-40">&rsaquo;</span>
          <span class="text-[#29231F] dark:text-[#FAF3EE] font-semibold truncate max-w-[200px] sm:max-w-xs">{{ productName || '...' }}</span>
        </nav>

        <button
          type="button"
          @click="branchStore.openPicker()"
          class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-xs sm:text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4] hover:border-[#DE1B54] transition cursor-pointer shadow-2xs"
        >
          <SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" />
          <span>{{ branchStore.currentBranchName === 'All Branches' ? (localeStore.isAmharic ? 'ሁሉም የደሴ ቅርንጫፎች' : 'All Dessie Branches') : branchStore.currentBranchName }}</span>
          <span class="text-[#DE1B54] font-bold">{{ localeStore.isAmharic ? 'ቀይር' : 'Change' }}</span>
        </button>
      </div>

      <!-- SKELETON LOADING -->
      <div v-if="loadingProduct" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start py-4">
        <div class="lg:col-span-6 w-full">
          <div class="w-full aspect-[5/4] rounded-3xl overflow-hidden shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
        </div>
        <div class="lg:col-span-6 space-y-4">
          <div class="h-5 w-32 rounded-full shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
          <div class="h-10 w-3/4 rounded-xl shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
          <div class="h-8 w-36 rounded-xl shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
          <div class="h-24 w-full rounded-2xl shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
          <div class="h-14 w-full rounded-2xl shimmer-wave bg-[#EFE6DA] dark:bg-[#25150E]"></div>
        </div>
      </div>

      <!-- NOT FOUND STATE -->
      <div v-else-if="!product" class="text-center py-20 px-6 rounded-3xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] max-w-lg mx-auto space-y-4 my-8 shadow-xs">
        <SvgIcon name="cake" class="w-16 h-16 mx-auto text-[#DE1B54]" />
        <h2 class="font-heading font-bold text-2xl text-[#29231F] dark:text-[#FAF3EE]">
          {{ localeStore.isAmharic ? 'ምርቱ አልተገኘም' : 'Product Not Found' }}
        </h2>
        <p class="text-sm text-[#786B60] dark:text-[#C5B7AF]">
          {{ localeStore.isAmharic ? 'ይህ ምርት በአሁኑ ጊዜ አልተገኘም። እባክዎ ሌሎች ትኩስ ምርቶችን ይመልከቱ።' : 'This bakery item could not be found right now. Explore all fresh pastries available across our Dessie branches.' }}
        </p>
        <router-link
          to="/shop"
          class="inline-flex items-center space-x-2 px-6 py-3 min-h-[46px] bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-full shadow-sm transition active:scale-95 cursor-pointer"
        >
          <span>{{ localeStore.isAmharic ? 'ወደ ዳቦ ቤት ሱቅ ይመለሱ' : 'Browse Bakery Shop' }}</span>
          <span>&rarr;</span>
        </router-link>
      </div>

      <!-- 2. MAIN PRODUCT SHOWCASE -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        <!-- LEFT: CLEAN PHOTOGRAPHY GALLERY (No overlapping duplicate hearts, no lonely 1-item thumbnail column) -->
        <div class="lg:col-span-6 space-y-3.5">
          <div class="flex flex-col-reverse sm:flex-row gap-3.5 items-start">
            <!-- Only show thumbnail strip when product genuinely has multiple photos -->
            <div
              v-if="activeGallery.length > 1"
              class="flex flex-row sm:flex-col gap-2.5 shrink-0 w-full sm:w-auto overflow-x-auto sm:overflow-visible pb-1"
            >
              <button
                v-for="(img, idx) in activeGallery"
                :key="idx"
                type="button"
                @click="activeImageIdx = idx"
                class="w-16 h-16 rounded-2xl overflow-hidden border-2 transition cursor-pointer shrink-0 bg-white dark:bg-[#221610]"
                :class="activeImageIdx === idx
                  ? 'border-[#DE1B54] ring-2 ring-[#DE1B54]/20'
                  : 'border-[#E6DED3] dark:border-[#382318] opacity-75 hover:opacity-100'"
              >
                <img :src="img" :alt="`${productName} thumbnail ${idx + 1}`" class="w-full h-full object-cover" />
              </button>
            </div>

            <!-- Main Clean Frame -->
            <div
              class="relative w-full aspect-[5/4] rounded-3xl overflow-hidden bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] shadow-sm group"
              :class="{ 'shimmer-wave': !mainImgLoaded }"
            >
              <!-- Clean Top-Left Dietary / Promo Badge -->
              <div class="absolute top-4 left-4 z-10 flex flex-wrap gap-2">
                <span
                  v-if="product?.is_fasting"
                  class="bg-[#387A54] text-white text-xs font-bold px-3.5 py-1.5 rounded-full shadow-xs inline-flex items-center gap-1.5"
                >
                  <SvgIcon name="leaf" class="w-3.5 h-3.5 text-white" />
                  <span>{{ localeStore.isAmharic ? 'የጾም (ከወተትና እንቁላል ነጻ)' : "Ye'Tsom Fasting" }}</span>
                </span>
                <span
                  v-else
                  class="bg-[#29231F]/85 backdrop-blur-xs text-[#FAF3EE] text-xs font-bold px-3.5 py-1.5 rounded-full shadow-xs"
                >
                  {{ categoryName }}
                </span>
                <span
                  v-if="discountBadge"
                  class="bg-[#DE1B54] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-xs"
                >
                  {{ discountBadge }}
                </span>
              </div>

              <!-- Main Product Image -->
              <img
                :src="activeGallery[activeImageIdx] || '/mockup/detail_main_cake.jpg'"
                :alt="productName"
                class="w-full h-full object-cover group-hover:scale-102 transition-all duration-500 cursor-zoom-in"
                :class="mainImgLoaded ? 'opacity-100 scale-100' : 'opacity-0 scale-98'"
                loading="lazy"
                @load="mainImgLoaded = true"
                @click="showZoom = true"
              />

              <!-- Clean Bottom-Right Zoom Pill -->
              <button
                type="button"
                @click="showZoom = true"
                class="absolute bottom-4 right-4 z-10 bg-white/95 dark:bg-[#221610]/95 hover:bg-white text-[#29231F] dark:text-[#FAF3EE] border border-[#E6DED3] dark:border-[#382318] text-xs font-bold px-3.5 py-2 rounded-full shadow-sm flex items-center gap-1.5 transition cursor-pointer"
              >
                <svg class="w-3.5 h-3.5 text-[#DE1B54]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                </svg>
                <span>{{ localeStore.isAmharic ? 'በትልቁ እይ' : 'Zoom Photo' }}</span>
              </button>
            </div>
          </div>

          <!-- Compact Freshness Bar Under Photo -->
          <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm">
            <div class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-2xl px-4 py-3 flex items-center gap-2.5">
              <SvgIcon name="clock" class="w-4 h-4 text-[#A87552] shrink-0" />
              <span class="text-[#553B2D] dark:text-[#D7C6B8] font-medium">
                {{ localeStore.isAmharic
                  ? `ትኩስነት፡ ${product.shelf_life_hours || 48} ሰዓት`
                  : `Freshness: up to ${product.shelf_life_hours || 48} hrs` }}
              </span>
            </div>
            <div class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-2xl px-4 py-3 flex items-center gap-2.5">
              <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54] shrink-0" />
              <span class="text-[#553B2D] dark:text-[#D7C6B8] font-medium truncate">
                {{ localeStore.isAmharic ? 'በደሴ ቅርንጫፎች በዕለቱ የተጋገረ' : 'Baked fresh daily in Dessie' }}
              </span>
            </div>
          </div>
        </div>

        <!-- RIGHT: CLEAR CUSTOMER BUYING PANEL -->
        <div class="lg:col-span-6 space-y-5">
          <!-- Title + Verified Rating Link -->
          <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-3 text-sm">
              <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border"
                :class="currentBranchAvailable > 0
                  ? 'bg-[#EEF6F1] dark:bg-[#13281C] text-[#2C6343] dark:text-[#8FD4AC] border-[#C5DFCF] dark:border-[#254D34]'
                  : 'bg-[#FDF2F5] dark:bg-[#3D1220] text-[#B81443] dark:text-[#FDB4C6] border-[#F5C6D4] dark:border-[#7A1F39]'"
              >
                <span class="w-2 h-2 rounded-full" :class="currentBranchAvailable > 0 ? 'bg-[#387A54]' : 'bg-[#DE1B54]'"></span>
                <span v-if="currentBranchAvailable > 0">
                  {{ localeStore.isAmharic
                    ? `በክምችት አለ (${currentBranchAvailable})`
                    : `In Stock (${currentBranchAvailable} available)` }}
                </span>
                <span v-else>{{ localeStore.isAmharic ? 'በዚህ ቅርንጫፍ አልቋል' : 'Out of Stock at Selected Branch' }}</span>
              </span>

              <button
                v-if="reviewsData.total_reviews > 0"
                type="button"
                @click="jumpToReviews"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#553B2D] dark:text-[#E8D8C4] hover:text-[#DE1B54] cursor-pointer transition"
              >
                <span class="text-[#DE1B54]">&#9733;</span>
                <span>{{ Number(reviewsData.average_rating).toFixed(1) }}</span>
                <span class="text-[#786B60] dark:text-[#A89587] underline">
                  ({{ reviewsData.total_reviews }} {{ reviewsData.total_reviews === 1 ? 'review' : 'reviews' }})
                </span>
              </button>
            </div>

            <h1 class="text-fluid-h2 font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] tracking-tight leading-tight">
              {{ productName }}
            </h1>

            <p class="text-base text-[#553B2D] dark:text-[#D7C6B8] leading-relaxed">
              {{ productDescription }}
            </p>
          </div>

          <!-- Dynamic Price Card -->
          <div class="flex flex-wrap items-baseline gap-3 pb-1 border-b border-[#E6DED3] dark:border-[#382318]">
            <span class="text-3xl sm:text-4xl font-black text-[#DE1B54]">
              {{ localeStore.formatPrice(currentPrice) }}
            </span>
            <span v-if="originalPrice" class="text-base text-[#94867A] line-through">
              {{ localeStore.formatPrice(originalPrice) }}
            </span>
            <span v-if="isCakeCategory && activeSizeObj" class="text-sm font-medium text-[#786B60] dark:text-[#B8A597]">
              &middot; {{ localeStore.isAmharic ? activeSizeObj.labelAm : `${activeSizeObj.weight} (${activeSizeObj.inch}) · ${activeSizeObj.serves}` }}
            </span>
          </div>

          <!-- Ethiopian Fasting Banner when applicable -->
          <div
            v-if="product?.is_fasting"
            class="bg-[#EEF6F1] dark:bg-[#13281C] rounded-2xl border border-[#C5DFCF] dark:border-[#254D34] p-3.5 flex items-start space-x-3 text-sm"
          >
            <SvgIcon name="leaf" class="w-5 h-5 text-[#387A54] dark:text-[#8FD4AC] shrink-0 mt-0.5" />
            <div>
              <div class="font-bold text-[#2C6343] dark:text-[#8FD4AC]">
                {{ localeStore.isAmharic ? '100% የኢትዮጵያ የጾም ምርት (የጾም)' : "100% Ethiopian Fasting Friendly (Ye'Tsom)" }}
              </div>
              <p class="text-[#387A54] dark:text-[#A3DEC0] text-xs sm:text-sm mt-0.5">
                {{ localeStore.isAmharic ? 'ያለ ቅቤ፣ እንቁላል እና ወተት ሙሉ በሙሉ በእጽዋት ግብአቶች የተዘጋጀ።' : 'Prepared strictly plant-based without dairy butter, milk, or eggs.' }}
              </p>
            </div>
          </div>

          <!-- DESSIE BRANCH AVAILABILITY SELECTOR (Direct Clarity: Pick Branch Right Here) -->
          <div v-if="branchAvailability.length > 0" class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-2xl p-4 space-y-2.5 shadow-2xs">
            <div class="flex items-center justify-between text-xs sm:text-sm">
              <span class="font-bold text-[#29231F] dark:text-[#FAF3EE] uppercase tracking-wider text-xs">
                {{ localeStore.isAmharic ? 'የደሴ ቅርንጫፍ ይምረጡ' : 'Dessie Branch Availability' }}
              </span>
              <span class="text-xs text-[#786B60] dark:text-[#A89587]">
                {{ localeStore.isAmharic ? 'ለመቀበል ወይም ለማድረስ' : 'Click to choose outlet' }}
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <button
                v-for="br in visibleBranchAvailability"
                :key="br.branch_id"
                type="button"
                @click="selectBranchForProduct(br)"
                class="flex items-center justify-between min-w-0 px-3 py-2.5 rounded-xl border text-left transition cursor-pointer text-xs sm:text-sm"
                :class="Number(branchStore.selectedBranchId) === Number(br.branch_id)
                  ? 'border-2 border-[#DE1B54] bg-[#FDF2F5] dark:bg-[#3D1220] text-[#29231F] dark:text-[#FAF3EE] font-bold'
                  : (br.available > 0 && br.shopping_enabled
                    ? 'border-[#E6DED3] dark:border-[#382318] bg-[#F8F3EA]/60 dark:bg-[#170E0A] hover:border-[#A87552]'
                    : 'border-[#E6DED3]/60 dark:border-[#382318]/60 bg-white/60 dark:bg-[#170E0A]/60 opacity-60')"
              >
                <span class="truncate pr-2 font-semibold">{{ br.branch_name }}</span>
                <span
                  class="shrink-0 font-mono text-xs font-bold"
                  :class="br.available > 0 && br.shopping_enabled ? 'text-[#387A54] dark:text-[#8FD4AC]' : 'text-[#DE1B54]'"
                >
                  {{ !br.shopping_enabled ? 'Paused' : (br.available > 0 ? `${br.available} left` : 'Out') }}
                </span>
              </button>
            </div>
          </div>

          <!-- CAKE WEIGHT & SIZE SELECTOR (Shown ONLY for Cakes; never shown on Bread/Pastries!) -->
          <div v-if="isCakeCategory" class="space-y-2.5">
            <div class="flex items-center justify-between">
              <span class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
                {{ localeStore.isAmharic ? 'የኬክ ክብደት እና መጠን ይምረጡ:' : 'Choose Cake Weight & Size:' }}
              </span>
              <span class="text-xs text-[#786B60] dark:text-[#A89587]">
                {{ localeStore.isAmharic ? 'በሰው ብዛት የተመጠነ' : 'Sized by guests' }}
              </span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
              <button
                v-for="s in sizeOptions"
                :key="s.label"
                type="button"
                @click="selectSizeOption(s)"
                class="relative p-3 rounded-2xl border text-left transition cursor-pointer"
                :class="selectedSize === s.label
                  ? 'border-2 border-[#DE1B54] bg-white dark:bg-[#3D1220] shadow-xs'
                  : 'border-[#E6DED3] dark:border-[#382318] bg-white dark:bg-[#1E120B] hover:border-[#A87552]'"
              >
                <span
                  v-if="s.popular"
                  class="absolute -top-2 right-2 px-2 py-0.5 rounded-full bg-[#DE1B54] text-white text-[10px] font-bold uppercase tracking-wide"
                >
                  {{ localeStore.isAmharic ? 'ተመራጭ' : 'Popular' }}
                </span>
                <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ s.weight }}</div>
                <div class="text-xs text-[#786B60] dark:text-[#B8A597]">{{ s.inch }} &middot; {{ s.serves }}</div>
              </button>
            </div>
          </div>

          <!-- QUANTITY + OPTIONAL PIPED CAKE MESSAGE -->
          <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-4">
              <div class="flex items-center space-x-3">
                <span class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.isAmharic ? 'ብዛት:' : 'Quantity:' }}</span>
                <div class="flex items-center border border-[#E6DED3] dark:border-[#382318] rounded-xl bg-white dark:bg-[#1E120B] shadow-2xs">
                  <button
                    type="button"
                    @click="decreaseQty"
                    class="w-10 h-10 flex items-center justify-center text-base font-bold text-[#553B2D] dark:text-[#D7C6B8] hover:text-[#DE1B54] rounded-l-xl cursor-pointer disabled:opacity-40"
                    :disabled="quantity <= 1"
                  >
                    &minus;
                  </button>
                  <span class="w-10 text-center text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
                    {{ quantity }}
                  </span>
                  <button
                    type="button"
                    @click="increaseQty"
                    class="w-10 h-10 flex items-center justify-center text-base font-bold text-[#553B2D] dark:text-[#D7C6B8] hover:text-[#DE1B54] rounded-r-xl cursor-pointer disabled:opacity-40"
                    :disabled="quantity >= Math.max(1, currentBranchAvailable)"
                  >
                    +
                  </button>
                </div>
              </div>
            </div>

            <!-- Clean Optional Piped Writing Card for Cakes -->
            <div
              v-if="isCakeCategory"
              class="bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-2xl p-3.5 space-y-2.5"
            >
              <label class="flex items-center justify-between gap-2 cursor-pointer">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#29231F] dark:text-[#FAF3EE]">
                  <input
                    v-model="showCustomMessage"
                    type="checkbox"
                    class="w-4 h-4 rounded accent-[#DE1B54] cursor-pointer"
                  />
                  <span>{{ localeStore.isAmharic ? 'በኬኩ ላይ የሚጻፍ ነጻ መልእክት ያክሉ' : 'Add complimentary piped message on cake' }}</span>
                </span>
                <span class="text-xs font-bold text-[#387A54] dark:text-[#8FD4AC]">
                  {{ localeStore.isAmharic ? 'ነጻ' : 'Free' }}
                </span>
              </label>

              <div v-if="showCustomMessage" class="space-y-1.5 pt-1">
                <input
                  v-model="cakeMessage"
                  type="text"
                  maxlength="40"
                  :placeholder="localeStore.isAmharic ? 'ለምሳሌ: መልካም ልደት ቤተልሔም!' : 'e.g. Happy Birthday Bethlehem!'"
                  class="w-full bg-[#F8F3EA] dark:bg-[#160E09] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-3.5 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none"
                />
                <div class="flex justify-between text-xs text-[#786B60] dark:text-[#A89587]">
                  <span>{{ cakeMessage ? `Piped text: "${cakeMessage}"` : 'Optional custom greeting piped in cream' }}</span>
                  <span>{{ cakeMessage.length }}/40</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Branch Shopping Unavailable Warning -->
          <div v-if="!branchStore.isCurrentBranchShoppingEnabled" class="p-4 bg-[#FDF2F5] dark:bg-[#3D1220] border border-[#F5C6D4] dark:border-[#7A1F39] rounded-2xl flex items-center justify-between gap-3">
            <div class="flex items-center space-x-2.5">
              <SvgIcon name="alert-triangle" class="w-5 h-5 text-[#DE1B54] shrink-0" />
              <div>
                <div class="font-bold text-sm text-[#B81443] dark:text-[#FDB4C6]">
                  {{ localeStore.isAmharic ? 'ይህ ቅርንጫፍ በአሁኑ ጊዜ ለኦንላይን ግዢ ዝግ ነው።' : 'This branch is currently paused for online orders.' }}
                </div>
                <div class="text-xs text-[#786B60] dark:text-[#D7C6B8]">
                  {{ localeStore.isAmharic ? 'እባክዎ ከላይ ሌላ የደሴ ቅርንጫፍ ይምረጡ።' : 'Select another Dessie outlet above to order.' }}
                </div>
              </div>
            </div>
          </div>

          <!-- PRIMARY BUY CTA ROW (Single Wishlist button beside Add to Bag) -->
          <div class="flex items-center gap-3 pt-1">
            <button
              type="button"
              @click="handleAddToCart"
              :disabled="currentBranchAvailable <= 0 || isAdding || !branchStore.isCurrentBranchShoppingEnabled"
              class="flex-1 py-3.5 px-4 sm:px-6 min-h-[52px] text-white font-bold text-sm sm:text-base rounded-2xl shadow-sm transition-all flex items-center justify-center space-x-2 text-center cursor-pointer active:scale-99 disabled:opacity-50 disabled:cursor-not-allowed"
              :class="isAdding ? 'bg-[#387A54]' : 'bg-[#DE1B54] hover:bg-[#C51345]'"
            >
              <SvgIcon v-if="isAdding" name="check" class="w-5 h-5 text-white" />
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <span>
                <template v-if="!branchStore.isCurrentBranchShoppingEnabled">
                  {{ localeStore.isAmharic ? 'ለግዢ ዝግ ነው' : 'Branch Paused' }}
                </template>
                <template v-else-if="currentBranchAvailable <= 0">
                  {{ localeStore.isAmharic ? 'በዚህ ቅርንጫፍ አልቋል' : 'Sold Out Here' }}
                </template>
                <template v-else-if="isAdding">
                  {{ localeStore.isAmharic ? 'ወደ ቦርሳ ተጨምሯል!' : 'Added to Bag!' }}
                </template>
                <template v-else>
                  {{ localeStore.t('add_to_cart') }} &mdash; {{ localeStore.formatPrice(currentPrice * quantity) }}
                </template>
              </span>
            </button>

            <button
              type="button"
              @click="toggleWishlist"
              class="w-13 h-13 min-h-[52px] rounded-2xl border bg-white dark:bg-[#1E120B] flex items-center justify-center transition cursor-pointer shadow-2xs shrink-0"
              :class="isWishlisted ? 'border-[#DE1B54] bg-[#FDF2F5] dark:bg-[#3D1220]' : 'border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]'"
              :title="isWishlisted ? 'Remove from Wishlist' : 'Save to Wishlist'"
              aria-label="Toggle Wishlist"
            >
              <SvgIcon name="heart" :filled="isWishlisted" class="w-5 h-5 text-[#DE1B54]" />
            </button>
          </div>

          <!-- HONEST DESSIE SERVICE GUARANTEES (No Fake "Free Delivery > ETB 1,000" or "24/7") -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-[#E6DED3] dark:border-[#382318]">
            <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-2.5">
              <SvgIcon name="truck" class="w-5 h-5 text-[#553B2D] dark:text-[#A87552] shrink-0 mt-0.5" />
              <div class="leading-snug">
                <div class="text-xs font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.isAmharic ? 'የደሴ ማድረስ እና መቀበል' : 'Dessie Pickup & Delivery' }}</div>
                <div class="text-xs text-[#786B60] dark:text-[#B8A597]">{{ localeStore.isAmharic ? 'በቅርንጫፍ ነጻ • ማድረሻ 40–70 ብር' : 'Free branch pickup · ETB 40–70 zones' }}</div>
              </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-2.5">
              <SvgIcon name="shield-check" class="w-5 h-5 text-[#387A54] shrink-0 mt-0.5" />
              <div class="leading-snug">
                <div class="text-xs font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.isAmharic ? 'ቴሌብር፣ CBE እና ጥሬ ገንዘብ' : 'Telebirr, CBE Birr & Cash' }}</div>
                <div class="text-xs text-[#786B60] dark:text-[#B8A597]">{{ localeStore.isAmharic ? 'በደረሰኝ ፎቶ ፈጣን ማረጋገጫ' : 'Transfer proof or counter pay' }}</div>
              </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-2.5">
              <SvgIcon name="clock" class="w-5 h-5 text-[#DE1B54] shrink-0 mt-0.5" />
              <div class="leading-snug">
                <div class="text-xs font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ localeStore.isAmharic ? 'የዕለት መቀበያ ሰዓታት' : '3 Daily Pickup Windows' }}</div>
                <div class="text-xs text-[#786B60] dark:text-[#B8A597]">8–11 AM · 2–5 PM · 5–8 PM</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. LOWER DETAILS, REAL REVIEWS & 3D STUDIO COMPANION -->
      <div v-if="product" id="product-details-tabs" class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-2 items-stretch">

        <!-- CARD 1 (8 cols): Tabbed Description, Ingredients & Customer Reviews -->
        <div class="lg:col-span-8 bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-7 shadow-2xs space-y-5">
          <div class="flex flex-wrap items-center gap-6 border-b border-[#E6DED3] dark:border-[#382318] pb-3.5 text-sm sm:text-base font-bold">
            <button
              type="button"
              @click="activeTab = 'desc'"
              class="pb-2 -mb-3.5 transition cursor-pointer"
              :class="activeTab === 'desc' ? 'text-[#DE1B54] border-b-2 border-[#DE1B54]' : 'text-[#786B60] dark:text-[#A89587] hover:text-[#29231F]'"
            >
              {{ localeStore.isAmharic ? 'ዝርዝር መግለጫ' : 'Description' }}
            </button>
            <button
              type="button"
              @click="activeTab = 'ingr'"
              class="pb-2 -mb-3.5 transition cursor-pointer"
              :class="activeTab === 'ingr' ? 'text-[#DE1B54] border-b-2 border-[#DE1B54]' : 'text-[#786B60] dark:text-[#A89587] hover:text-[#29231F]'"
            >
              {{ localeStore.isAmharic ? 'ግብአቶች እና አለርጂ' : 'Ingredients & Dietary' }}
            </button>
            <button
              type="button"
              @click="activeTab = 'reviews'"
              class="pb-2 -mb-3.5 transition cursor-pointer inline-flex items-center gap-1.5"
              :class="activeTab === 'reviews' ? 'text-[#DE1B54] border-b-2 border-[#DE1B54]' : 'text-[#786B60] dark:text-[#A89587] hover:text-[#29231F]'"
            >
              <span>{{ localeStore.isAmharic ? 'የደንበኞች አስተያየት' : 'Reviews' }}</span>
              <span class="px-2 py-0.5 rounded-full text-xs bg-[#F8F3EA] dark:bg-[#2A1B13] text-[#553B2D] dark:text-[#E8D8C4]">{{ reviewsData.total_reviews }}</span>
            </button>
          </div>

          <!-- Tab 1: Product-Accurate Description -->
          <div v-if="activeTab === 'desc'" class="space-y-4">
            <h2 class="font-heading font-bold text-xl text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? `ስለ ${productName}` : `About ${productName}` }}
            </h2>
            <p class="text-sm sm:text-base text-[#553B2D] dark:text-[#D7C6B8] leading-relaxed">
              {{ aboutItemCopy }}
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
              <div class="p-3.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#170E0A] border border-[#E6DED3] dark:border-[#382318] flex items-center gap-2.5 text-sm font-semibold">
                <span class="w-5 h-5 rounded-full bg-[#387A54] text-white flex items-center justify-center shrink-0"><SvgIcon name="check" class="w-3.5 h-3.5 text-white" /></span>
                <span>{{ localeStore.isAmharic ? 'በዕለቱ የተጋገረ' : 'Baked fresh in Dessie' }}</span>
              </div>
              <div class="p-3.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#170E0A] border border-[#E6DED3] dark:border-[#382318] flex items-center gap-2.5 text-sm font-semibold">
                <span class="w-5 h-5 rounded-full bg-[#387A54] text-white flex items-center justify-center shrink-0"><SvgIcon name="check" class="w-3.5 h-3.5 text-white" /></span>
                <span>{{ isCakeCategory ? (localeStore.isAmharic ? 'ነጻ የኬክ ጽሑፍ' : 'Free piped greeting') : (localeStore.isAmharic ? 'ተፈጥሯዊ ግብአቶች' : 'Pure natural ingredients') }}</span>
              </div>
              <div class="p-3.5 rounded-2xl bg-[#F8F3EA] dark:bg-[#170E0A] border border-[#E6DED3] dark:border-[#382318] flex items-center gap-2.5 text-sm font-semibold">
                <span class="w-5 h-5 rounded-full bg-[#387A54] text-white flex items-center justify-center shrink-0"><SvgIcon name="check" class="w-3.5 h-3.5 text-white" /></span>
                <span>{{ product.is_fasting ? (localeStore.isAmharic ? '100% የጾም' : '100% Dairy & egg-free') : (localeStore.isAmharic ? `ትኩስነት ${product.shelf_life_hours || 48} ሰዓት` : `${product.shelf_life_hours || 48}h optimal freshness`) }}</span>
              </div>
            </div>
          </div>

          <!-- Tab 2: Ingredients & Allergens -->
          <div v-else-if="activeTab === 'ingr'" class="space-y-4">
            <h2 class="font-heading font-bold text-xl text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የተመረጡ ግብአቶች' : 'Ingredients & Dietary Info' }}
            </h2>
            <p class="text-sm sm:text-base text-[#553B2D] dark:text-[#D7C6B8] leading-relaxed">
              {{ ingredientsCopy }}
            </p>
            <div class="p-4 bg-[#F8F3EA] dark:bg-[#2A1B13] rounded-2xl border border-[#DFD1C0] dark:border-[#4A3124] text-sm text-[#553B2D] dark:text-[#E8D8C4]">
              <strong>{{ localeStore.isAmharic ? 'የአለርጂ ማስታወሻ:' : 'Allergen Notice:' }}</strong>
              <span class="ml-1">
                {{ product.is_fasting
                  ? (localeStore.isAmharic ? 'ስንዴ ይዟል። ምንም ወተት፣ ቅቤ ወይም እንቁላል የለውም።' : 'Contains wheat flour. Prepared strictly free of dairy, butter, and eggs.')
                  : (localeStore.isAmharic ? 'ስንዴ፣ እንቁላል እና የወተት ተዋጽኦዎችን ይይዛል።' : 'Contains wheat, eggs, and dairy products.') }}
              </span>
            </div>
          </div>

          <!-- Tab 3: Customer Reviews (Live from DB) -->
          <div v-else class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#F8F3EA] dark:bg-[#170E0A] p-4 rounded-2xl border border-[#E6DED3] dark:border-[#382318]">
              <div>
                <div class="text-3xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
                  {{ Number(reviewsData.average_rating || 0).toFixed(1) }} <span class="text-lg text-[#DE1B54]">/ 5.0</span>
                </div>
                <div class="text-xs sm:text-sm text-[#786B60] dark:text-[#B8A597]">
                  Based on {{ reviewsData.total_reviews }} customer {{ reviewsData.total_reviews === 1 ? 'review' : 'reviews' }}
                </div>
              </div>
              <div class="flex-1 max-w-xs space-y-1">
                <div v-for="b in reviewsData.breakdown" :key="b.stars" class="flex items-center gap-2 text-xs">
                  <span class="w-8 font-bold text-[#553B2D] dark:text-[#D7C6B8]">{{ b.stars }}&#9733;</span>
                  <div class="flex-1 h-2 bg-white dark:bg-[#25150E] rounded-full overflow-hidden border border-[#E6DED3] dark:border-[#382318]">
                    <div class="h-full bg-[#DE1B54] rounded-full" :style="{ width: `${b.percentage}%` }"></div>
                  </div>
                  <span class="w-7 text-right font-mono text-[#786B60]">{{ b.count }}</span>
                </div>
              </div>
            </div>

            <div v-if="reviewsData.reviews.length === 0" class="py-6 text-center text-sm text-[#786B60]">
              No reviews yet for this item. Be the first customer in Dessie to leave feedback!
            </div>

            <div v-else class="space-y-3">
              <div
                v-for="rev in reviewsData.reviews"
                :key="rev.review_id"
                class="p-4 rounded-2xl border border-[#E6DED3] dark:border-[#382318] bg-[#F8F3EA]/40 dark:bg-[#170E0A] space-y-1.5"
              >
                <div class="flex items-center justify-between text-xs sm:text-sm">
                  <span class="font-bold text-[#29231F] dark:text-[#FAF3EE]">{{ rev.author }}</span>
                  <span class="text-[#786B60] dark:text-[#A89587]">{{ rev.date }}</span>
                </div>
                <div class="text-sm text-[#DE1B54]">{{ '★'.repeat(rev.rating) }}{{ '☆'.repeat(5 - rev.rating) }}</div>
                <p class="text-sm text-[#553B2D] dark:text-[#D7C6B8] leading-relaxed">{{ rev.comment }}</p>
              </div>
            </div>

            <!-- Write a Review Form -->
            <form
              v-if="authStore.isAuthenticated"
              @submit.prevent="submitReview"
              class="pt-4 border-t border-[#E6DED3] dark:border-[#382318] space-y-3"
            >
              <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">Write a Review</div>
              <div class="flex items-center gap-2">
                <button
                  v-for="n in 5"
                  :key="n"
                  type="button"
                  @click="reviewForm.rating = n"
                  class="text-xl cursor-pointer transition hover:scale-110"
                  :class="n <= reviewForm.rating ? 'text-[#DE1B54]' : 'text-[#D7C6B8]'"
                >
                  &#9733;
                </button>
              </div>
              <textarea
                v-model="reviewForm.comment"
                rows="2"
                required
                placeholder="Share how fresh and delicious it was..."
                class="w-full bg-[#F8F3EA] dark:bg-[#160E09] border border-[#E6DED3] dark:border-[#382318] rounded-xl p-3 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none focus:border-[#DE1B54]"
              ></textarea>
              <button
                type="submit"
                :disabled="submittingReview"
                class="px-5 py-2.5 bg-[#29231F] hover:bg-[#3D251E] dark:bg-[#DE1B54] text-white text-sm font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
              >
                {{ submittingReview ? 'Submitting...' : 'Submit Review' }}
              </button>
            </form>
          </div>
        </div>

        <!-- CARD 2 (4 cols): CLEAN 3D CUSTOM CAKE STUDIO COMPANION (No nested duplicate artwork!) -->
        <div class="lg:col-span-4 rounded-3xl bg-[#29231F] dark:bg-[#22150E] text-[#FAF3EE] border border-[#3E2E26] p-6 sm:p-7 shadow-sm flex flex-col justify-between space-y-6">
          <div class="space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#DE1B54] text-white text-xs font-bold uppercase tracking-wider">
              <SvgIcon name="cake" class="w-3.5 h-3.5 text-white" />
              <span>{{ localeStore.isAmharic ? 'ልዩ የ3D ኬክ ዲዛይን' : 'Custom Cake Studio' }}</span>
            </span>

            <h2 class="font-heading font-bold text-2xl sm:text-3xl leading-snug text-white">
              {{ localeStore.isAmharic ? 'ለልዩ በዓልዎ የሚሆን ኬክ በራስዎ ይስሩ' : 'Want Custom Tiers, Flavors or Photo Design?' }}
            </h2>

            <p class="text-sm text-[#D7C6B8] leading-relaxed">
              {{ localeStore.isAmharic
                ? 'በ3D ስቱዲዮችን ቅርጽ፣ ጣዕምና መጠን መርጠው ከደሴ ኬክ ባለሙያዎቻችን የዋጋ ግምት ያግኙ።'
                : 'Preview your birthday, wedding, or holiday cake in 3D and get an official bakery quote from your Dessie branch.' }}
            </p>
          </div>

          <div class="space-y-2.5">
            <router-link
              to="/custom-cake"
              class="w-full py-3.5 px-5 bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold rounded-2xl transition flex items-center justify-center gap-2 shadow-sm cursor-pointer"
            >
              <span>{{ localeStore.isAmharic ? '3D ኬክ ስቱዲዮ ክፈት' : 'Design in 3D Cake Studio' }}</span>
              <span>&rarr;</span>
            </router-link>
            <router-link
              to="/shop"
              class="w-full py-3 px-5 bg-white/10 hover:bg-white/15 text-[#FAF3EE] text-sm font-semibold rounded-2xl transition flex items-center justify-center cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ሁሉንም ምርቶች ይመልከቱ' : 'Explore All Pastries' }}
            </router-link>
          </div>
        </div>

      </div>
    </div>

    <!-- 4. ZOOM MODAL -->
    <div
      v-if="showZoom"
      class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4 cursor-pointer"
      @click="showZoom = false"
    >
      <div class="relative max-w-3xl w-full max-h-[85vh] flex items-center justify-center" @click.stop>
        <img
          :src="activeGallery[activeImageIdx] || '/mockup/detail_main_cake.jpg'"
          :alt="productName"
          class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl"
        />
        <button
          type="button"
          @click="showZoom = false"
          class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[#29231F] font-bold flex items-center justify-center shadow-lg transition cursor-pointer"
          aria-label="Close zoom"
        >
          <SvgIcon name="x" class="w-4 h-4" />
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useBranchStore } from '../../stores/branch';
import { useCartStore } from '../../stores/cart';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import { useWishlistStore } from '../../stores/wishlist';
import api from '../../api';

const route = useRoute();
const router = useRouter();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const authStore = useAuthStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();
const wishlistStore = useWishlistStore();

const product = ref(null);
const branchAvailability = ref([]);
const reviewsData = ref({ average_rating: 0, total_reviews: 0, breakdown: [], reviews: [] });
const loadingProduct = ref(true);
const mainImgLoaded = ref(false);
const isAdding = ref(false);
const activeTab = ref('desc');
const activeImageIdx = ref(0);
const quantity = ref(1);
const selectedSize = ref('1.5 kg (8 Inch)');
const cakeMessage = ref('');
const showCustomMessage = ref(false);
const showZoom = ref(false);
const submittingReview = ref(false);
const reviewForm = ref({ rating: 5, comment: '' });

const isWishlisted = computed(() => wishlistStore.isWishlisted(product.value?.product_id));

const sizeOptions = [
  { label: '1 kg (6 Inch)', weight: '1 kg', inch: '6 Inch', serves: '6–8 guests', labelAm: '1 ኪ.ግ (6-8 ሰው)', multiplier: 0.8, popular: false },
  { label: '1.5 kg (8 Inch)', weight: '1.5 kg', inch: '8 Inch', serves: '10–14 guests', labelAm: '1.5 ኪ.ግ (10-14 ሰው)', multiplier: 1.0, popular: true },
  { label: '2 kg (10 Inch)', weight: '2 kg', inch: '10 Inch', serves: '16–22 guests', labelAm: '2 ኪ.ግ (16-22 ሰው)', multiplier: 1.35, popular: false },
  { label: '3 kg (12 Inch)', weight: '3 kg', inch: '12 Inch', serves: '25–35 guests', labelAm: '3 ኪ.ግ (25-35 ሰው)', multiplier: 1.7, popular: false },
];

const activeGallery = ref([]);

const productName = computed(() => localeStore.tProduct(product.value?.product_name || ''));
const categoryName = computed(() => product.value?.category_name || product.value?.category?.category_name || 'Cakes');
const isCakeCategory = computed(() => {
  const cat = categoryName.value.toLowerCase();
  const name = productName.value.toLowerCase();
  return cat.includes('cake') || name.includes('cake');
});

const activeSizeObj = computed(() => sizeOptions.find((s) => s.label === selectedSize.value) || sizeOptions[1]);

const visibleBranchAvailability = computed(() => {
  return branchAvailability.value.map((br) => ({
    ...br,
    shopping_enabled: branchStore.isBranchShoppingEnabled(br.branch_id),
  }));
});

const currentBranchAvailable = computed(() => {
  if (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') {
    const found = branchAvailability.value.find((b) => Number(b.branch_id) === Number(branchStore.selectedBranchId));
    if (found) return Number(found.available || 0);
  }
  return Number(product.value?.available ?? 0);
});

const productDescription = computed(() => {
  return product.value?.description || 'Baked fresh daily in Dessie using selected quality ingredients.';
});

const aboutItemCopy = computed(() => {
  if (product.value?.description) {
    return `${product.value.description} Freshly prepared by our Dessie pastry team and ready for neighborhood branch pickup or doorstep delivery.`;
  }
  if (!isCakeCategory.value) {
    return 'Baked fresh daily in our Dessie ovens for golden texture and warm bakery aroma.';
  }
  return 'Crafted with soft artisan sponge and smooth cream layers, ideal for Ethiopian birthdays, graduations, and family celebrations.';
});

const ingredientsCopy = computed(() => {
  if (product.value?.is_fasting) {
    return localeStore.isAmharic
      ? 'የተጣራ ዱቄት፣ ጥሬ የእጽዋት ዘይት፣ የተመረጠ ኮኮዋ/ቫኒላ እና ተፈጥሯዊ ጣዕሞች (ያለ ወተት፣ ቅቤና እንቁላል)።'
      : 'Unbleached pastry flour, plant-based oil, natural cocoa or botanical extracts, and pure cane sugar (100% dairy- and egg-free).';
  }
  if (!isCakeCategory.value) {
    return localeStore.isAmharic
      ? 'የተመረጠ የስንዴ ዱቄት፣ ተፈጥሯዊ እርሾ፣ ንጹህ ቅቤ እና ትኩስ የዳቦ ግብአቶች።'
      : 'Unbleached artisan flour, natural starter, cultured dairy butter, farm eggs, and slow-fermented dough.';
  }
  return localeStore.isAmharic
    ? 'የተጣራ የፓስትሪ ዱቄት፣ ትኩስ እንቁላል፣ የተመረጠ ቅቤ፣ ንጹህ ቫኒላ/ኮኮዋ እና ለስላሳ ክሬም።'
    : 'Unbleached pastry flour, fresh farm eggs, cultured butter, Madagascar vanilla or Belgian cocoa, and silky whipped cream ganache.';
});

const resolvedBasePrice = computed(() => {
  if (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') {
    const found = branchAvailability.value.find((b) => Number(b.branch_id) === Number(branchStore.selectedBranchId));
    if (found && found.price) return Number(found.price);
  }
  return Number(product.value?.resolved_price || product.value?.base_price || 0);
});

const activeMultiplier = computed(() => (isCakeCategory.value ? (activeSizeObj.value?.multiplier || 1.0) : 1.0));

const originalPrice = computed(() => {
  if (!product.value?.original_price) return null;
  return Math.round(Number(product.value.original_price) * activeMultiplier.value);
});

const discountBadge = computed(() => product.value?.discount_badge || null);

const currentPrice = computed(() => Math.round(resolvedBasePrice.value * activeMultiplier.value));

function increaseQty() {
  const maxAvail = Math.max(1, currentBranchAvailable.value);
  if (quantity.value < maxAvail) quantity.value++;
}

function decreaseQty() {
  if (quantity.value > 1) quantity.value--;
}

function selectSizeOption(s) {
  selectedSize.value = s.label;
  toastStore.productSelected({
    product_name: productName.value,
    title: localeStore.isAmharic ? 'መጠን ተመርጧል' : 'Size Selected',
    message: `${productName.value} (${s.weight}) — ${currentPrice.value} ETB`,
    image_url: activeGallery.value[activeImageIdx.value] || null,
  });
}

function selectBranchForProduct(br) {
  if (!br.shopping_enabled) {
    toastStore.warning(`${br.branch_name} is currently paused for online orders.`);
    return;
  }
  branchStore.setSelectedBranch(br.branch_id);
  quantity.value = 1;
}

function jumpToReviews() {
  activeTab.value = 'reviews';
  document.getElementById('product-details-tabs')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

async function toggleWishlist() {
  if (!product.value?.product_id) return;
  const res = await wishlistStore.toggleWishlist(product.value);
  if (res.wishlisted) {
    toastStore.success(`Added "${productName.value}" to your wishlist!`);
  } else {
    toastStore.info(`Removed "${productName.value}" from wishlist.`);
  }
}

function handleAddToCart() {
  if (!branchStore.isCurrentBranchShoppingEnabled) {
    toastStore.warning(localeStore.isAmharic
      ? 'ይቅርታ፣ ይህ ቅርንጫፍ በአሁኑ ጊዜ ለግዢ ዝግ ነው።'
      : 'Sorry, this branch is currently unavailable for shopping.');
    return;
  }

  if (!product.value) return;

  const avail = currentBranchAvailable.value;
  if (avail <= 0) {
    toastStore.error(`${productName.value} is sold out at this branch.`);
    return;
  }

  let itemTitle = isCakeCategory.value ? `${productName.value} (${selectedSize.value})` : productName.value;
  if (isCakeCategory.value && showCustomMessage.value && cakeMessage.value.trim()) {
    itemTitle += ` — "${cakeMessage.value.trim()}"`;
  }

  if (!authStore.isAuthenticated) {
    toastStore.info(localeStore.isAmharic
      ? 'ምርቶችን ወደ ቅርጫት ለመጨመር እባክዎ ይግቡ ወይም ይመዝገቡ።'
      : 'Please sign in or create an account to add items to your cart.');

    const pendingItem = {
      product_id: product.value.product_id,
      product_name: itemTitle,
      price: currentPrice.value,
      image_url: activeGallery.value[activeImageIdx.value] || '/mockup/detail_main_cake.jpg',
      available: avail,
      available_stock: avail,
      isSoldOut: false,
      branch_id: branchStore.selectedBranchId,
      quantity: quantity.value,
    };
    try {
      sessionStorage.setItem('pending_cart_item', JSON.stringify(pendingItem));
    } catch (e) {}

    router.push({
      path: '/login',
      query: { redirect: route.fullPath, pending_add_id: product.value.product_id },
    });
    return;
  }

  const result = cartStore.addItem(
    {
      product_id: product.value.product_id,
      product_name: itemTitle,
      price: currentPrice.value,
      image_url: activeGallery.value[activeImageIdx.value] || '/mockup/detail_main_cake.jpg',
      available: avail,
      available_stock: avail,
      isSoldOut: false,
    },
    branchStore.selectedBranchId,
    quantity.value
  );

  isAdding.value = true;
  if (result && result.reason === 'capped') {
    toastStore.warning(result.message);
  } else if (result && result.success === false) {
    toastStore.error(result.message || 'Unable to add item to cart.');
  } else {
    toastStore.cartAdded({
      product_name: itemTitle,
      image_url: activeGallery.value[activeImageIdx.value] || '/mockup/detail_main_cake.jpg',
      price: currentPrice.value * quantity.value,
      quantity: quantity.value,
      title: localeStore.isAmharic ? 'ወደ ቦርሳ ተጨምሯል' : 'Added to Bag',
      message: localeStore.isAmharic
        ? `${quantity.value}x "${itemTitle}" በተሳካ ሁኔታ ወደ ቦርሳዎ ተጨምሯል።`
        : `${quantity.value}x "${itemTitle}" was added to your bag.`,
      action: {
        label: localeStore.isAmharic ? 'ቦርሳ እይ' : 'View Bag',
        onClick: () => cartStore.openDrawer(),
      },
    });
  }

  setTimeout(() => {
    isAdding.value = false;
  }, 1000);
}

async function submitReview() {
  if (!reviewForm.value.comment.trim() || !product.value?.product_id) return;
  submittingReview.value = true;
  try {
    await api.post(`/products/${product.value.product_id}/reviews`, {
      rating: reviewForm.value.rating,
      comment: reviewForm.value.comment.trim(),
    });
    reviewForm.value.comment = '';
    toastStore.success('Thank you! Your review has been posted.');
    await loadReviews(product.value.product_id);
  } catch (err) {
    toastStore.error(err?.response?.data?.message || 'Unable to post review.');
  } finally {
    submittingReview.value = false;
  }
}

async function loadReviews(id) {
  try {
    const revRes = await api.get(`/products/${id}/reviews`);
    if (revRes.data) {
      reviewsData.value = revRes.data;
    }
  } catch (e) {}
}

async function loadProduct(branchId) {
  const id = route.params.id;
  loadingProduct.value = true;
  mainImgLoaded.value = false;
  try {
    const query = (branchId && branchId !== 'all') ? `?branch_id=${branchId}` : '';

    // Fetch branch availability & reviews alongside product details
    const [availRes, revRes] = await Promise.allSettled([
      api.get(`/catalog/products/${id}/branch-availability`),
      api.get(`/products/${id}/reviews`),
    ]);

    if (availRes.status === 'fulfilled' && availRes.value?.data?.branches) {
      branchAvailability.value = availRes.value.data.branches;
    }
    if (revRes.status === 'fulfilled' && revRes.value?.data) {
      reviewsData.value = revRes.value.data;
    }

    let prodData = null;
    try {
      const res = await api.get(`/catalog/products/${id}${query}`);
      prodData = res.data;
    } catch (err) {
      // If selected branch has 0 stock (404), gracefully load all-branch summary so customer sees available Dessie outlets
      const fallbackRes = await api.get(`/catalog/products/${id}`);
      prodData = fallbackRes.data;
    }

    if (prodData) {
      product.value = prodData;
      if (prodData.images && prodData.images.length > 0) {
        activeGallery.value = prodData.images.map((img) => img.image_url);
      } else if (prodData.image_url) {
        activeGallery.value = [prodData.image_url];
      } else {
        activeGallery.value = [];
      }
    } else {
      product.value = null;
      activeGallery.value = [];
    }
  } catch (err) {
    product.value = null;
    activeGallery.value = [];
  } finally {
    loadingProduct.value = false;
  }
}

watch(activeImageIdx, () => {
  mainImgLoaded.value = false;
});

onMounted(async () => {
  await branchStore.fetchBranches();
  const branchId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
  loadProduct(branchId);
  wishlistStore.init();
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

watch(
  () => route.params.id,
  (newId) => {
    if (newId) {
      quantity.value = 1;
      activeImageIdx.value = 0;
      const branchId = (branchStore.selectedBranchId && branchStore.selectedBranchId !== 'all') ? branchStore.selectedBranchId : '';
      loadProduct(branchId);
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }
);

watch(
  () => branchStore.selectedBranchId,
  (newBranchId) => {
    quantity.value = 1;
    loadProduct((newBranchId && newBranchId !== 'all') ? newBranchId : '');
  }
);
</script>
