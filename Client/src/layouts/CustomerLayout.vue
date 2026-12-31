 <template>
  <div class="min-h-screen bg-[#FAF7F5] dark:bg-[#170E0A] text-[#29231F] dark:text-[#F7EFE9] flex flex-col font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] overflow-x-clip w-full relative">
    <!-- Accessibility Skip Link -->
    <a
      href="#main-content"
      class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[#DE1B54] focus:text-white focus:text-xs focus:font-bold focus:rounded-xl focus:shadow-lg"
    >
      {{ localeStore.isAmharic ? 'ወደ ዋናው ይዘት ይዝለሉ' : 'Skip to main content' }}
    </a>
    <!-- Top Bar: Dark Charcoal #1A1412 (Desktop & Tablet Only) -->
    <div class="hidden md:block bg-[#1A1412] text-[#E8DED8] text-xs py-1.5 sm:py-2 border-b border-[#281E19] print:hidden">
      <div class="sweetbakes-container flex flex-col sm:flex-row items-center justify-between gap-1.5 sm:gap-2">
        <!-- Left: Phone & Email -->
        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3 sm:gap-x-4 gap-y-1 text-[11px] sm:text-xs text-[#D8CDC5] w-full sm:w-auto">
          <a :href="'tel:' + (businessInfo?.phone || '+251911223344')" class="flex items-center space-x-1.5 hover:text-white transition">
            <SvgIcon name="phone" class="w-3.5 h-3.5 text-rose-400" />
            <span>{{ businessInfo?.phone || '+251 91 122 3344' }}</span>
          </a>

          <span class="text-[#4A3D36] hidden xs:inline">|</span>

          <a :href="'mailto:' + (businessInfo?.email || 'info@keneanbakery.com')" class="hidden xs:flex items-center space-x-1.5 hover:text-white transition">
            <SvgIcon name="mail" class="w-3.5 h-3.5 text-rose-400" />
            <span>{{ businessInfo?.email || 'info@keneanbakery.com' }}</span>
          </a>

          <span class="text-[#4A3D36] hidden md:inline">|</span>

          <span class="hidden md:inline text-[#A89C94] text-[11px]">
            {{ localeStore.isAmharic ? 'የእጅ ጥበብ ዳቦና ኬክ መጋገሪያ' : 'Fresh Handcrafted Artisan Bakery' }}
          </span>
        </div>

        <!-- Right: Follow Us Social Icons -->
        <div class="hidden md:flex items-center space-x-3 text-xs text-[#D8CDC5]">
          <span class="text-[#B3A49C] text-[11px]">{{ localeStore.t('follow_us') }}</span>
          <!-- Facebook -->
          <router-link to="/contact" aria-label="Facebook" class="w-5 h-5 rounded-full flex items-center justify-center hover:text-white transition" title="Facebook">
            <svg class="w-3.5 h-3.5 fill-current" aria-hidden="true" viewBox="0 0 24 24">
              <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
            </svg>
          </router-link>
          <!-- Instagram -->
          <router-link to="/contact" aria-label="Instagram" class="w-5 h-5 rounded-full flex items-center justify-center hover:text-white transition" title="Instagram">
            <svg class="w-3.5 h-3.5 fill-current" aria-hidden="true" viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
            </svg>
          </router-link>
          <!-- YouTube -->
          <router-link to="/contact" aria-label="YouTube" class="w-5 h-5 rounded-full flex items-center justify-center hover:text-white transition" title="YouTube">
            <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 24 24">
              <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
            </svg>
          </router-link>
          <!-- TikTok -->
          <router-link to="/contact" aria-label="TikTok" class="w-5 h-5 rounded-full flex items-center justify-center hover:text-white transition" title="TikTok">
            <svg class="w-3.5 h-3.5 fill-current" aria-hidden="true" viewBox="0 0 24 24">
              <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
            </svg>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Main Navigation Bar: Compact 56px Mobile Top Bar (<768px) + Desktop/Tablet Glass Header (>=768px) -->
    <header ref="headerRef" class="sticky top-0 z-40 pt-[env(safe-area-inset-top)] md:pt-0 bg-[#FAF7F2]/95 md:bg-white/85 dark:bg-[#170E0A]/95 md:dark:bg-[#1C110C]/85 backdrop-blur-md border-b border-[#EAE0D5]/80 md:border-white/40 dark:border-[#382318]/80 md:dark:border-[#352117]/60 shadow-xs supports-[backdrop-filter]:bg-[#FAF7F2]/90 md:supports-[backdrop-filter]:bg-white/80 transition-colors print:hidden">
      <!-- Compact 56px Native-App Mobile Top Bar (< 768px Only) -->
      <div class="md:hidden h-14 px-4 flex items-center justify-between gap-2">
        <router-link to="/" class="flex items-center gap-2.5 min-w-0 shrink">
          <div class="w-9 h-9 rounded-full bg-[#FAF5EE] dark:bg-[#2B1B14] p-0.5 border border-[#DEBE92] dark:border-[#5C3B28] shadow-2xs flex items-center justify-center shrink-0">
            <img
              src="/images/kenean-logo.png"
              alt="Kenean Cake & Bread Logo"
              class="w-full h-full object-contain rounded-full"
              loading="eager"
            />
          </div>
          <div class="flex flex-col leading-none min-w-0">
            <span class="font-brand font-black text-[19px] text-[#2B1B17] dark:text-[#FBF4EE] tracking-tight leading-none truncate">
              {{ localeStore.isAmharic ? 'ከነአን' : 'Kenean' }}
            </span>
            <span class="font-serif italic text-[11px] font-semibold text-[#E11D48] dark:text-[#FF6B93] leading-tight mt-0.5 truncate">
              {{ localeStore.isAmharic ? 'ኬክ እና ዳቦ' : 'Cake & Bread' }}
            </span>
          </div>
        </router-link>

        <div class="flex items-center gap-1.5 shrink-0">
          <!-- EN | አማ Pill Toggle -->
          <button
            type="button"
            @click="localeStore.toggleLocale()"
            data-testid="mobile-header-lang-toggle"
            class="h-9 min-w-[66px] px-2.5 rounded-full bg-white dark:bg-[#1E120B] border border-[#E5D9CC] dark:border-[#382318] text-[11px] font-bold flex items-center justify-center shadow-2xs active:scale-95 transition cursor-pointer whitespace-nowrap"
            :title="localeStore.isAmharic ? 'Switch to English' : 'ወደ አማርኛ ቀይር'"
            aria-label="Language Switcher"
          >
            <span :class="!localeStore.isAmharic ? 'text-[#2B1B17] dark:text-white font-black' : 'text-[#8C7E77] dark:text-gray-500'">EN</span>
            <span class="mx-1 text-[#D8CCC0] dark:text-gray-600">|</span>
            <span :class="localeStore.isAmharic ? 'text-[#2B1B17] dark:text-white font-black' : 'text-[#8C7E77] dark:text-gray-500'">አማ</span>
          </button>

          <!-- Dark Mode Toggle -->
          <button
            type="button"
            @click="themeStore.toggleTheme()"
            data-testid="mobile-header-theme-toggle"
            class="w-9 h-9 rounded-full bg-white dark:bg-[#1E120B] border border-[#E5D9CC] dark:border-[#382318] flex items-center justify-center shadow-2xs active:scale-95 transition cursor-pointer shrink-0"
            :title="themeStore.isDark ? (localeStore.isAmharic ? 'ወደ ብሩህ ገጽታ ቀይር' : 'Switch to Light Mode') : (localeStore.isAmharic ? 'ወደ ጨለማ ገጽታ ቀይር' : 'Switch to Dark Mode')"
            aria-label="Theme Toggle"
          >
            <SvgIcon v-if="themeStore.isDark" name="sun" class="w-4 h-4 text-amber-400" />
            <SvgIcon v-else name="moon" class="w-4 h-4 text-[#2B1B17] dark:text-gray-200" />
          </button>

          <!-- Circular #E11D48 Cart Button with Live Badge -->
          <button
            type="button"
            @click="handleMobileCartClick"
            data-testid="mobile-header-cart-btn"
            class="relative w-9 h-9 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white flex items-center justify-center shadow-sm active:scale-95 transition cursor-pointer shrink-0"
            :aria-label="localeStore.isAmharic ? 'ቅርጫት' : 'Shopping Cart'"
          >
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span
              v-if="cartStore.totalItems > 0"
              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#2B1B17] dark:bg-white text-white dark:text-[#E11D48] text-[10px] font-black flex items-center justify-center ring-2 ring-[#FAF7F2] dark:ring-[#170E0A] leading-none transition-transform duration-300"
              :class="cartBadgePop ? 'scale-125' : 'scale-100'"
            >
              {{ cartStore.totalItems }}
            </span>
          </button>
        </div>
      </div>

      <!-- Desktop & Tablet Navigation Bar (>= 768px Unchanged) -->
      <div class="sweetbakes-container h-16 sm:h-20 hidden md:flex items-center justify-between gap-1 xs:gap-2 sm:gap-4">
        <!-- Kenean Cake & Bread Official Logo & Brand Header -->
        <router-link to="/" class="flex items-center gap-2 sm:gap-3.5 min-w-0 flex-1 overflow-hidden lg:flex-initial lg:max-w-[225px] xl:max-w-[350px] 2xl:max-w-none group">
          <!-- Official Circular Logo Emblem -->
          <div class="relative w-8 h-8 xs:w-10 xs:h-10 sm:w-12 sm:h-12 lg:w-11 lg:h-11 xl:w-13 xl:h-13 rounded-full bg-[#FAF5EE] dark:bg-[#2B1B14] p-0.5 border border-[#DEBE92] dark:border-[#5C3B28] shadow-xs flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:shadow-md transition-all duration-300">
            <img
              src="/images/kenean-logo.png"
              alt="Kenean Cake & Bread Logo"
              class="w-full h-full object-contain rounded-full"
              loading="eager"
            />
          </div>
          <!-- Brand Typography -->
          <div class="min-w-0 flex-1 lg:flex-initial overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-baseline sm:gap-1.5 leading-none min-w-0">
              <span class="text-[17px] xs:text-[19px] sm:text-[24px] lg:text-[22px] xl:text-[27px] font-brand font-black text-[#2A1810] dark:text-[#FBF4ED] tracking-tight group-hover:text-[#DE1B54] transition-colors leading-none whitespace-nowrap truncate">
                {{ localeStore.isAmharic ? 'ከነአን' : 'Kenean' }}
              </span>
              <span class="text-[10.5px] sm:text-xs font-serif font-semibold text-[#DE1B54] dark:text-[#FF4D7D] italic tracking-wide leading-tight mt-0.5 sm:mt-0 whitespace-nowrap truncate">
                {{ localeStore.isAmharic ? 'ኬክ እና ዳቦ' : 'Cake & Bread' }}
              </span>
            </div>
            <div class="hidden sm:flex items-center space-x-1.5 text-[10px] sm:text-[11px] font-semibold tracking-[0.16em] uppercase text-[#8C7E77] dark:text-[#B5A59B] mt-1 truncate">
              <span>{{ localeStore.isAmharic ? 'የእጅ ጥበብ ዳቦ መጋገሪያ' : 'Artisan Bakery' }}</span>
              <span class="text-[#DE1B54] text-[8px]">•</span>
              <span class="text-[#A08F83] dark:text-[#9A8A80]">{{ localeStore.isAmharic ? 'ደሴ' : 'Dessie' }}</span>
            </div>
          </div>
        </router-link>

        <!-- Center Nav Links (Balanced spacing from 1024px to 2560px) -->
        <nav
          ref="desktopNavRef"
          class="relative hidden lg:flex items-center space-x-3 xl:space-x-7 2xl:space-x-10 text-[13px] xl:text-[15px] font-bold text-[#2A1810] dark:text-[#F7EFE9] shrink-0 whitespace-nowrap"
        >
          <!-- Home -->
          <router-link
            :ref="(el) => setNavRef('home', el)"
            to="/"
            @click="triggerNavPress('home')"
            class="sweet-nav-link py-2"
            :class="[
              activeNavKey === 'home' ? 'sweet-nav-link--active text-[#DE1B54] font-bold' : '',
              pressedNavKey === 'home' ? 'sweet-nav-link--pressed' : ''
            ]"
          >
            <span class="sweet-nav-label">{{ localeStore.t('home') }}</span>
            <span class="sweet-nav-underline" aria-hidden="true"></span>
          </router-link>

          <!-- Shop Dropdown -->
          <div
            ref="shopWrapperRef"
            class="relative flex items-center"
            @mouseenter="openShopDropdown"
            @mouseleave="scheduleCloseShopDropdown"
          >
            <router-link
              :ref="(el) => setNavRef('shop', el)"
              to="/shop"
              class="sweet-nav-link py-2"
              :class="[
                activeNavKey === 'shop' ? 'sweet-nav-link--active text-[#DE1B54] font-bold' : '',
                pressedNavKey === 'shop' ? 'sweet-nav-link--pressed' : '',
                shopDropdownOpen ? 'sweet-nav-link--open' : ''
              ]"
              :aria-expanded="shopDropdownOpen"
              aria-haspopup="true"
              @click="triggerNavPress('shop'); closeShopDropdownImmediate()"
              @focus="openShopDropdown"
            >
              <span class="sweet-nav-label">
                <span>{{ localeStore.t('shop') }}</span>
                <span
                  class="text-xs opacity-75 inline-block transition-transform duration-250 ease-out"
                  :class="{ 'rotate-180 opacity-100': shopDropdownOpen }"
                >▾</span>
              </span>
              <span class="sweet-nav-underline" aria-hidden="true"></span>
            </router-link>

            <!-- Dropdown Menu (Smooth Fade & Slide-Down + Outside Click Close) -->
            <Transition name="sweet-dropdown">
              <div
                v-if="shopDropdownOpen"
                class="absolute left-0 top-full pt-2 z-50"
              >
                <div class="w-64 bg-white dark:bg-[#221610] rounded-2xl shadow-2xl border border-gray-100/90 dark:border-[#3D261B] p-2">
                  <router-link
                    to="/shop"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.path === '/shop' && !$route.query.category && !$route.query.yetsom && !$route.query.fasting ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                  >
                    <SvgIcon name="sparkles" class="w-4 h-4 text-[#DE1B54] transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('all_products') }}</span>
                  </router-link>

                  <router-link
                    to="/shop?category=Cakes"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.query.category === 'Cakes' ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                  >
                    <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54] transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('cakes') }}</span>
                  </router-link>

                  <router-link
                    to="/shop?category=Bread"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.query.category === 'Bread' ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                  >
                    <SvgIcon name="bread" class="w-4 h-4 text-[#DE1B54] transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('bread') }}</span>
                  </router-link>

                  <router-link
                    to="/shop?category=Pastries"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.query.category === 'Pastries' ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                  >
                    <SvgIcon name="croissant" class="w-4 h-4 text-[#DE1B54] transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('cupcakes_croissants') }}</span>
                  </router-link>

                  <router-link
                    to="/shop?yetsom=1"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.query.yetsom === '1' || $route.query.fasting === '1' ? 'bg-emerald-100/70 dark:bg-emerald-950/60 text-[#075e43] dark:text-emerald-300 font-black' : 'text-[#0b6b4e] dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:text-[#06503b]'"
                  >
                    <SvgIcon name="leaf" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('yetsom') }}</span>
                  </router-link>

                  <router-link
                    to="/custom-cake"
                    @click="closeShopDropdownImmediate()"
                    class="sweet-dropdown-item group/item flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-bold"
                    :class="$route.path === '/custom-cake' ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#DE1B54] hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#C51345]'"
                  >
                    <SvgIcon name="pencil" class="w-4 h-4 text-[#DE1B54] transition-transform duration-200 group-hover/item:scale-110" />
                    <span>{{ localeStore.t('custom_cake') }}</span>
                  </router-link>
                </div>
              </div>
            </Transition>
          </div>

          <!-- About -->
          <router-link
            :ref="(el) => setNavRef('about', el)"
            to="/about"
            @click="triggerNavPress('about')"
            class="sweet-nav-link py-2"
            :class="[
              activeNavKey === 'about' ? 'sweet-nav-link--active text-[#DE1B54] font-bold' : '',
              pressedNavKey === 'about' ? 'sweet-nav-link--pressed' : ''
            ]"
          >
            <span class="sweet-nav-label">{{ localeStore.t('about') }}</span>
            <span class="sweet-nav-underline" aria-hidden="true"></span>
          </router-link>

          <!-- Branches Navigation Dropdown (Default: All Branches, followed by dynamic branches) -->
          <div
            ref="branchWrapperRef"
            class="relative flex items-center"
            @mouseenter="openBranchDropdown"
            @mouseleave="scheduleCloseBranchDropdown"
          >
            <router-link
              :ref="(el) => setNavRef('branches', el)"
              to="/branches"
              class="sweet-nav-link py-2 flex items-center space-x-1 cursor-pointer"
              :class="[
                activeNavKey === 'branches' || $route.path === '/branches' ? 'sweet-nav-link--active text-[#DE1B54] font-bold' : '',
                branchDropdownOpen ? 'sweet-nav-link--open' : ''
              ]"
              :aria-expanded="branchDropdownOpen"
              aria-haspopup="true"
              @click="triggerNavPress('branches')"
              @focus="openBranchDropdown"
            >
              <span class="sweet-nav-label flex items-center space-x-1">
                <span>{{ localeStore.isAmharic ? 'ቅርንጫፎች' : 'Branches' }}</span>
                <span
                  v-if="!branchStore.isAllBranches"
                  class="ml-1 px-1.5 py-0.5 text-[10px] rounded-full bg-rose-100 dark:bg-rose-950/60 text-[#DE1B54] font-black"
                >
                  {{ activeBranchLabelShort }}
                </span>
                <span
                  class="text-xs opacity-75 inline-block transition-transform duration-250 ease-out"
                  :class="{ 'rotate-180 opacity-100': branchDropdownOpen }"
                >▾</span>
              </span>
              <span class="sweet-nav-underline" aria-hidden="true"></span>
            </router-link>

            <!-- Dropdown Menu (Half-Transparent Frosted Glass) -->
            <Transition name="sweet-dropdown">
              <div
                v-if="branchDropdownOpen"
                class="absolute left-0 top-full pt-2 z-50 min-w-[280px]"
              >
                <div class="bg-white/95 dark:bg-[#221610]/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/60 dark:border-[#3D261B] p-2.5 space-y-1">
                  <div class="px-3 py-1.5 border-b border-gray-100 dark:border-[#332017] mb-1">
                    <div class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      {{ localeStore.isAmharic ? 'የመግዣ ቅርንጫፍ ይምረጡ' : 'Select Shopping Branch' }}
                    </div>
                    <div class="text-[10px] text-gray-400 dark:text-gray-500">
                      {{ localeStore.isAmharic ? 'ዋጋዎች እና ክምችት በቅርንጫፍ ይወሰናሉ' : 'Prices & stock update dynamically' }}
                    </div>
                  </div>

                  <!-- Option 1: All Branches (Default) -->
                  <button
                    type="button"
                    @click="selectHeaderBranchOption('all')"
                    class="w-full text-left sweet-dropdown-item flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer"
                    :class="branchStore.isAllBranches ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                  >
                    <div class="flex items-center space-x-2.5">
                      <SvgIcon name="globe" class="w-4 h-4 text-gray-500" />
                      <div>
                        <div class="font-bold">{{ localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች' : 'All Branches' }}</div>
                        <div class="text-[10px] font-normal text-gray-400">{{ localeStore.isAmharic ? 'ሙሉ ምርቶችን ይመልከቱ' : 'Browse products across all locations' }}</div>
                      </div>
                    </div>
                    <SvgIcon v-if="branchStore.isAllBranches" name="check" class="w-4 h-4 text-[#DE1B54]" />
                  </button>

                  <div class="border-t border-gray-100 dark:border-[#332017] my-1"></div>

                  <!-- Dynamic Actual Branches from Database -->
                  <div class="max-h-60 overflow-y-auto space-y-0.5">
                    <button
                      v-for="b in branchStore.branches"
                      :key="b.branch_id"
                      type="button"
                      @click="selectHeaderBranchOption(b.branch_id)"
                      class="w-full text-left sweet-dropdown-item flex items-center justify-between px-3 py-2 rounded-xl text-xs transition-colors cursor-pointer"
                      :class="branchStore.selectedBranchId === b.branch_id ? 'bg-[#FFF0F4] dark:bg-[#341822] text-[#DE1B54] font-black' : 'text-[#2A1810] dark:text-gray-200 hover:bg-[#FFF5F8] dark:hover:bg-[#2C1720] hover:text-[#DE1B54]'"
                    >
                      <div class="flex items-center space-x-2.5 min-w-0 flex-1">
                        <SvgIcon name="map-pin" class="w-4 h-4 text-rose-500 shrink-0" />
                        <div class="min-w-0 flex-1">
                          <div class="font-bold truncate">{{ localeStore.tBranch(b.branch_name) }}</div>
                          <div class="text-[10px] text-gray-400 dark:text-gray-500 truncate">{{ b.address || `${b.city}, Ethiopia` }}</div>
                        </div>
                      </div>
                      <SvgIcon v-if="branchStore.selectedBranchId === b.branch_id" name="check" class="w-4 h-4 text-[#DE1B54] shrink-0 ml-2" />
                    </button>
                  </div>

                  <div class="border-t border-gray-100 dark:border-[#332017] pt-1.5 mt-1">
                    <router-link
                      to="/branches"
                      @click="closeBranchDropdownImmediate"
                      class="flex items-center justify-center space-x-1.5 py-2 px-3 rounded-xl bg-rose-50 dark:bg-[#341822] text-[11px] font-bold text-[#DE1B54] hover:bg-[#DE1B54] hover:text-white transition-colors"
                    >
                      <SvgIcon name="map" class="w-3.5 h-3.5" />
                      <span>{{ localeStore.isAmharic ? 'የቅርንጫፎች ገጽ እና ካርታ ይመልከቱ' : 'Explore Our Branches Page & Live Map' }} →</span>
                    </router-link>
                  </div>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Contact (Dedicated Page Accessible Through Main Nav) -->
          <router-link
            :ref="(el) => setNavRef('contact', el)"
            to="/contact"
            @click="triggerNavPress('contact')"
            class="sweet-nav-link py-2 cursor-pointer"
            :class="[
              activeNavKey === 'contact' ? 'sweet-nav-link--active text-[#DE1B54] font-bold' : '',
              pressedNavKey === 'contact' ? 'sweet-nav-link--pressed' : ''
            ]"
          >
            <span class="sweet-nav-label">{{ localeStore.t('contact') }}</span>
            <span class="sweet-nav-underline" aria-hidden="true"></span>
          </router-link>

          <!-- Sliding Pink Active Navigation Indicator -->
          <span
            class="sweet-nav-active-bar"
            aria-hidden="true"
            :style="activeBarInlineStyle"
          ></span>
        </nav>

        <!-- Right Side: Search, Theme, Account, Cart, Language & Mobile Menu -->
        <div class="flex items-center gap-1 xs:gap-1.5 sm:gap-2 lg:gap-1.5 xl:gap-3 shrink-0">
          <!-- Quick Search Icon Button (Matches Reference Image) -->
          <div ref="headerSearchWrapperRef" class="relative hidden md:flex items-center">
            <button
              @click="toggleHeaderSearch"
              class="flex items-center justify-center p-2 rounded-full hover:bg-rose-50 dark:hover:bg-[#331A24] text-gray-700 dark:text-gray-200 transition cursor-pointer w-9 h-9 shrink-0"
              :title="localeStore.t('search_placeholder') || 'Search'"
              aria-label="Search Catalog"
            >
              <svg class="w-5 h-5 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>

            <!-- Search Dropdown Popup -->
            <Transition name="sweet-dropdown">
              <div
                v-if="headerSearchOpen"
                class="absolute right-0 top-full mt-2 w-72 bg-white dark:bg-[#221610] rounded-2xl shadow-xl border border-gray-200 dark:border-[#3D261B] p-2.5 z-50"
              >
                <div class="relative">
                  <input
                    id="header-desktop-search"
                    name="header_desktop_search"
                    ref="headerSearchInputRef"
                    v-model="searchKeyword"
                    @keyup.enter="handleHeaderSearch"
                    type="text"
                    :placeholder="localeStore.t('search_placeholder')"
                    class="w-full bg-[#FAF7F5] dark:bg-[#1A100B] border border-gray-200 dark:border-[#3D261B] rounded-xl py-2 pl-3 pr-9 text-xs text-gray-800 dark:text-[#F7EFE9] placeholder:text-gray-400 focus:outline-none focus:border-[#DE1B54]"
                  />
                  <button
                    @click="handleHeaderSearch"
                    class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-[#DE1B54] cursor-pointer"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                  </button>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Bilingual Language Toggle Button: EN | አማ (Always Accessible) -->
          <button
            @click="localeStore.toggleLocale()"
            data-testid="header-lang-toggle"
            class="flex items-center px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-full border border-gray-200 dark:border-[#3D261B] hover:border-[#DE1B54] text-[11px] sm:text-xs font-bold transition shadow-2xs cursor-pointer select-none bg-white dark:bg-[#1E120B] min-h-[32px] sm:min-h-[36px] whitespace-nowrap shrink-0"
            :title="localeStore.isAmharic ? 'Switch to English' : 'ወደ አማርኛ ቀይር'"
            aria-label="Language Switcher"
          >
            <span :class="!localeStore.isAmharic ? 'text-[#DE1B54] font-black' : 'text-gray-400 dark:text-gray-500'">EN</span>
            <span class="mx-0.5 sm:mx-1 text-gray-300 dark:text-gray-600">|</span>
            <span :class="localeStore.isAmharic ? 'text-[#DE1B54] font-black' : 'text-gray-400 dark:text-gray-500'">አማ</span>
          </button>

          <!-- Theme Toggle Button: Sun & Moon (Always Accessible) -->
          <button
            @click="themeStore.toggleTheme()"
            data-testid="header-theme-toggle"
            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-gray-200 dark:border-[#3D261B] hover:border-[#DE1B54] flex items-center justify-center text-xs sm:text-sm transition shadow-2xs cursor-pointer select-none bg-white dark:bg-[#1E120B] shrink-0"
            :title="themeStore.isDark ? (localeStore.isAmharic ? 'ወደ ብሩህ ገጽታ ቀይር (Light Mode)' : 'Switch to Light Mode') : (localeStore.isAmharic ? 'ወደ ጨለማ ገጽታ ቀይር (Dark Mode)' : 'Switch to Dark Mode')"
            aria-label="Theme Toggle"
          >
            <SvgIcon v-if="themeStore.isDark" name="sun" class="w-4 h-4 text-amber-400" />
            <SvgIcon v-else name="moon" class="w-4 h-4 text-gray-600 dark:text-gray-300" />
          </button>

          <!-- Single Dedicated "Sign In" Button for Guests / New Customers -->
          <router-link
            v-if="!authStore.user"
            to="/login"
            data-testid="header-account-btn"
            class="flex items-center space-x-1 sm:space-x-1.5 px-2 min-[420px]:px-3 sm:px-4 py-1.5 sm:py-2 rounded-full bg-[#DE1B54] hover:bg-[#C51345] text-white text-[11px] xs:text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all cursor-pointer whitespace-nowrap active:scale-95 min-h-[32px] sm:min-h-[36px] shrink-0"
            :title="localeStore.t('sign_in')"
            :aria-label="localeStore.t('sign_in')"
          >
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            <span class="hidden min-[420px]:inline">{{ localeStore.t('sign_in') }}</span>
          </router-link>

          <!-- Authenticated Customer Menu (Visible when logged in) -->
          <div v-else class="relative shrink-0">
            <!-- Click-away backdrop to easily close dropdown -->
            <div
              v-if="accountMenuOpen"
              class="fixed inset-0 z-40 bg-transparent"
              @click="accountMenuOpen = false"
            ></div>

            <button
              @click="accountMenuOpen = !accountMenuOpen"
              data-testid="header-account-btn"
              class="relative z-50 flex items-center space-x-1 sm:space-x-1.5 p-1 sm:px-3 sm:py-1.5 rounded-full border border-rose-200 dark:border-[#3D261B] bg-rose-50/70 dark:bg-[#1E120B] hover:border-[#DE1B54] text-xs sm:text-sm font-bold text-[#2A1810] dark:text-[#E8DED8] transition shadow-2xs cursor-pointer min-h-[32px] sm:min-h-[36px]"
              :title="localeStore.t('account')"
              :aria-expanded="accountMenuOpen"
              aria-label="User Profile Menu"
            >
              <div class="w-6 h-6 rounded-full overflow-hidden bg-[#DE1B54] text-white flex items-center justify-center text-[11px] sm:text-xs font-black shrink-0">
                <img
                  v-if="authStore.user.avatar_url"
                  :src="authStore.user.avatar_url"
                  alt="Avatar"
                  class="w-full h-full object-cover"
                />
                <span v-else>{{ authStore.user.full_name ? authStore.user.full_name.charAt(0).toUpperCase() : '' }}
                <SvgIcon v-if="!authStore.user.avatar_url && !authStore.user.full_name" name="user" class="w-3.5 h-3.5 text-white" /></span>
              </div>
              <span class="hidden md:inline lg:hidden xl:inline max-w-[90px] truncate">{{ authStore.user.full_name.split(' ')[0] }}</span>
              <span class="hidden sm:inline text-[10px] opacity-60">▾</span>
            </button>

            <!-- Dropdown Menu -->
            <Transition name="sweet-dropdown">
              <div
                v-if="accountMenuOpen"
                class="absolute right-0 mt-2 w-52 max-w-[calc(100vw-1rem)] bg-white dark:bg-[#221610] rounded-2xl shadow-xl border border-gray-100 dark:border-[#3D261B] py-2 z-50"
              >
                <div class="px-4 py-2 border-b border-gray-100 dark:border-[#3D261B] flex items-center space-x-2.5">
                  <div class="w-8 h-8 rounded-full overflow-hidden bg-[#DE1B54] text-white flex items-center justify-center text-xs font-bold shrink-0">
                    <img
                      v-if="authStore.user.avatar_url"
                      :src="authStore.user.avatar_url"
                      alt="Avatar"
                      class="w-full h-full object-cover"
                    />
                    <span v-else><template v-if="authStore.user.full_name">{{ authStore.user.full_name.charAt(0).toUpperCase() }}</template><SvgIcon v-else name="user" class="w-3.5 h-3.5 text-white" /></span>
                  </div>
                  <div class="min-w-0">
                    <div class="font-bold text-xs text-gray-800 dark:text-gray-100 truncate">{{ authStore.user.full_name }}</div>
                    <div class="text-[10px] text-[#DE1B54] font-semibold">{{ authStore.user.role }}</div>
                  </div>
                </div>

                <div class="py-1 text-xs font-medium">
                  <!-- Customer specific links -->
                  <template v-if="!authStore.isStaff">
                    <router-link
                      to="/account"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-rose-50 dark:hover:bg-[#331A24] hover:text-[#DE1B54]"
                    >
                      <span class="inline-flex items-center space-x-2"><SvgIcon name="shopping-bag" class="w-4 h-4 text-gray-500" /><span>{{ localeStore.t('my_orders') }}</span></span>
                    </router-link>

                    <router-link
                      to="/account?tab=custom-cakes"
                      @click="accountMenuOpen = false"
                      class="flex items-center justify-between px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-rose-50 dark:hover:bg-[#331A24] hover:text-[#DE1B54]"
                    >
                      <div class="flex items-center space-x-2">
                        <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54]" />
                        <span>{{ localeStore.isAmharic ? 'ልዩ ኬኮች እና ዋጋ' : 'Custom Cakes & Quotes' }}</span>
                      </div>
                      <span v-if="pendingCustomQuotesCount > 0" class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-[#DE1B54] text-white">
                        {{ pendingCustomQuotesCount }}
                      </span>
                    </router-link>

                    <router-link
                      to="/account?tab=wishlist"
                      @click="accountMenuOpen = false"
                      class="flex items-center justify-between px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-rose-50 dark:hover:bg-[#331A24] hover:text-[#DE1B54]"
                    >
                      <div class="flex items-center space-x-2">
                        <SvgIcon name="heart" :filled="true" class="w-4 h-4 text-[#DE1B54]" />
                        <span>{{ localeStore.isAmharic ? 'የምኞት ዝርዝር' : 'Wishlist & Saved' }}</span>
                      </div>
                      <span v-if="wishlistStore.count > 0" class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-rose-100 dark:bg-rose-900/60 text-[#DE1B54]">
                        {{ wishlistStore.count }}
                      </span>
                    </router-link>
                  </template>

                  <!-- Staff specific links (Section 8: Employee account resides in Admin Dashboard) -->
                  <template v-else>
                    <router-link
                      to="/admin/my-account"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 font-semibold hover:bg-rose-50 dark:hover:bg-[#331A24] hover:text-[#DE1B54]"
                    >
                      <span class="inline-flex items-center space-x-2"><SvgIcon name="briefcase" class="w-4 h-4 text-gray-500" /><span>{{ localeStore.isAmharic ? "የእኔ ሰራተኛ ፕሮፋይል" : "My Staff Account" }}</span></span>
                    </router-link>
                    <router-link
                      to="/admin/overview"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 font-semibold hover:bg-rose-50 dark:hover:bg-[#331A24]"
                    >
                      <span class="inline-flex items-center space-x-2"><SvgIcon name="settings" class="w-4 h-4 text-gray-500" /><span>{{ localeStore.t('staff_portal') }}</span></span>
                    </router-link>
                  </template>

                  <button
                    @click="handleLogout"
                    class="w-full text-left flex items-center px-4 py-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 border-t border-gray-100 dark:border-[#3D261B] mt-1 cursor-pointer"
                  >
                    <span class="inline-flex items-center space-x-2"><SvgIcon name="log-out" class="w-4 h-4 text-red-500" /><span>{{ localeStore.t('logout') }}</span></span>
                  </button>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Quick Wishlist Heart Button (Logged-in customers only; tablet & desktop header, also inside mobile drawer on phones) -->
          <router-link
            v-if="authStore.isAuthenticated && !authStore.isStaff"
            to="/account?tab=wishlist"
            data-testid="header-wishlist-btn"
            class="hidden sm:flex relative items-center justify-center p-2 rounded-full hover:bg-rose-50 dark:hover:bg-[#331A24] transition cursor-pointer text-gray-700 dark:text-gray-200 w-9 h-9 shrink-0"
            :title="localeStore.isAmharic ? 'የምኞት ዝርዝር' : 'Wishlist & Favorites'"
            aria-label="Wishlist & Favorites"
          >
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span
              v-if="wishlistStore.count > 0"
              class="absolute -top-0.5 -right-0.5 w-4 h-4 sm:w-5 sm:h-5 rounded-full bg-[#DE1B54] text-white text-[10px] sm:text-[11px] font-bold flex items-center justify-center shadow-xs"
            >
              {{ wishlistStore.count }}
            </span>
          </router-link>

          <!-- Quick Cart Drawer Trigger Button (Logged-in customers only) -->
          <button
            v-if="authStore.isAuthenticated && !authStore.isStaff"
            @click="cartStore.toggleDrawer()"
            data-testid="header-cart-btn"
            class="relative flex items-center justify-center p-1 sm:p-2 rounded-full hover:bg-rose-50 dark:hover:bg-[#331A24] transition cursor-pointer text-gray-700 dark:text-gray-200 w-8 h-8 sm:w-9 sm:h-9 shrink-0"
            title="Shopping Cart"
            aria-label="Shopping Cart"
          >
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span
              v-if="cartStore.totalItems > 0"
              class="absolute -top-0.5 -right-0.5 w-4 h-4 sm:w-5 sm:h-5 rounded-full bg-[#DE1B54] text-white text-[10px] sm:text-[11px] font-bold flex items-center justify-center shadow-xs transition-all duration-300"
              :class="cartBadgePop ? 'scale-125 ring-4 ring-[#DE1B54]/30' : 'scale-100'"
            >
              {{ cartStore.totalItems }}
            </span>
          </button>

          <!-- Mobile Hamburger Trigger Button (visible < 1024px) -->
          <button
            @click="mobileNavOpen = !mobileNavOpen"
            data-testid="header-hamburger-btn"
            class="lg:hidden p-1 sm:p-2 rounded-xl text-gray-700 dark:text-gray-200 hover:text-[#DE1B54] hover:bg-rose-50 dark:hover:bg-[#331A24] transition cursor-pointer w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center shrink-0"
            title="Menu"
            aria-label="Open Navigation Menu"
            :aria-expanded="mobileNavOpen"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!mobileNavOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Tablet Navigation Drawer (768px - 1023px Only; hidden on mobile < 768px) -->
      <Transition name="sweet-mobile-drawer">
        <div
          v-if="mobileNavOpen"
          data-testid="mobile-nav-drawer"
          class="hidden md:block lg:hidden bg-[#FAF7F5] dark:bg-[#170E0A] border-t border-b border-[#E6DED3] dark:border-[#382318] rounded-b-3xl px-4 sm:px-6 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] space-y-3 shadow-[0_24px_48px_rgba(41,35,31,0.18)] dark:shadow-[0_24px_48px_rgba(0,0,0,0.65)] max-h-[84dvh] overflow-y-auto overscroll-contain"
        >
          <!-- 1. Mobile Search Input (< 768px) -->
          <div class="md:hidden">
            <div class="relative w-full">
              <SvgIcon name="search" class="w-4 h-4 text-[#786B60] dark:text-[#C5B7AF] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              <input
                v-model="searchKeyword"
                id="header-mobile-search"
                name="header_mobile_search"
                @keyup.enter="handleSearch(); mobileNavOpen = false"
                type="text"
                :placeholder="localeStore.t('search_placeholder')"
                class="w-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] focus:border-[#DE1B54] rounded-2xl py-2.5 pl-10 pr-10 text-sm text-[#29231F] dark:text-[#FAF3EE] placeholder:text-[#8C7E77] focus:outline-none min-h-[44px] shadow-2xs transition-colors"
              />
              <button
                v-if="searchKeyword"
                type="button"
                @click="searchKeyword = ''"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
                aria-label="Clear search"
              >
                <SvgIcon name="x" class="w-4 h-4" />
              </button>
              <button
                v-else
                type="button"
                @click="handleSearch(); mobileNavOpen = false"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 text-[#786B60] hover:text-[#DE1B54] cursor-pointer"
                aria-label="Search"
              >
                <SvgIcon name="arrow-right" class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- 2. Calm Active Branch Card -->
          <div class="bg-white dark:bg-[#1E120B] rounded-2xl border border-[#E6DED3] dark:border-[#382318] p-3 shadow-2xs space-y-2.5">
            <div class="flex items-center justify-between gap-2.5">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#F8F3EA] dark:bg-[#2A1810] border border-[#E6DED3] dark:border-[#382318] flex items-center justify-center shrink-0">
                  <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
                </div>
                <div class="min-w-0">
                  <div class="text-[11px] font-semibold text-[#786B60] dark:text-[#C5B7AF] leading-tight">
                    {{ localeStore.t('select_branch') || 'Shopping Branch' }}
                  </div>
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] truncate leading-tight mt-0.5">
                    {{ activeBranchLabelShort }}
                  </div>
                </div>
              </div>

              <button
                type="button"
                @click="mobileBranchAccordionOpen = !mobileBranchAccordionOpen"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#F8F3EA] dark:bg-[#241710] hover:bg-[#FFF5F7] dark:hover:bg-[#341822] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54]/40 text-xs font-bold text-[#29231F] dark:text-[#FAF3EE] hover:text-[#DE1B54] transition cursor-pointer active:scale-95 shrink-0"
              >
                <span>{{ mobileBranchAccordionOpen ? (localeStore.isAmharic ? 'ዝጋ' : 'Close') : (localeStore.isAmharic ? 'ቀይር' : 'Change') }}</span>
                <SvgIcon name="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': mobileBranchAccordionOpen }" />
              </button>
            </div>

            <!-- Expanded Branch List -->
            <div v-if="mobileBranchAccordionOpen" class="space-y-1 pt-2.5 border-t border-[#EFE6DA] dark:border-[#382318]">
              <button
                type="button"
                @click="selectHeaderBranchOption('all'); mobileBranchAccordionOpen = false"
                class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between transition-colors cursor-pointer"
                :class="branchStore.isAllBranches ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] font-bold' : 'hover:bg-[#F8F3EA] dark:hover:bg-[#241710] text-[#29231F] dark:text-[#FAF3EE]'"
              >
                <span class="inline-flex items-center gap-2 min-w-0">
                  <SvgIcon name="globe" class="w-4 h-4 shrink-0" :class="branchStore.isAllBranches ? 'text-[#DE1B54]' : 'text-[#786B60]'" />
                  <span class="truncate">{{ localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች (All Branches)' : 'All Branches' }}</span>
                </span>
                <SvgIcon v-if="branchStore.isAllBranches" name="check" class="w-4 h-4 text-[#DE1B54] shrink-0" />
              </button>

              <button
                v-for="b in branchStore.branches"
                :key="b.branch_id"
                type="button"
                @click="selectHeaderBranchOption(b.branch_id); mobileBranchAccordionOpen = false"
                class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between transition-colors cursor-pointer"
                :class="branchStore.selectedBranchId === b.branch_id ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] font-bold' : 'hover:bg-[#F8F3EA] dark:hover:bg-[#241710] text-[#29231F] dark:text-[#FAF3EE]'"
              >
                <span class="inline-flex items-center gap-2 min-w-0 truncate">
                  <SvgIcon name="map-pin" class="w-4 h-4 shrink-0" :class="branchStore.selectedBranchId === b.branch_id ? 'text-[#DE1B54]' : 'text-[#786B60]'" />
                  <span class="truncate">{{ localeStore.tBranch(b.branch_name) }}</span>
                </span>
                <SvgIcon v-if="branchStore.selectedBranchId === b.branch_id" name="check" class="w-4 h-4 text-[#DE1B54] shrink-0 ml-1" />
              </button>
            </div>
          </div>

          <!-- 3. Main Navigation Links Card -->
          <nav aria-label="Mobile Navigation" class="bg-white dark:bg-[#1E120B] rounded-2xl border border-[#E6DED3] dark:border-[#382318] p-2 space-y-0.5 shadow-2xs">
            <router-link
              to="/"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all active:scale-[0.99]"
              :class="activeNavKey === 'home'
                ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span
                  class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                  :class="activeNavKey === 'home' ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
                >
                  <SvgIcon name="store" class="w-4 h-4" />
                </span>
                <span class="truncate">{{ localeStore.t('home') }}</span>
              </span>
              <span v-if="activeNavKey === 'home'" class="w-2 h-2 rounded-full bg-[#DE1B54] shrink-0"></span>
            </router-link>

            <!-- Touch-Interactive Shop Accordion (Zero Empty Collapse Height) -->
            <div>
              <button
                type="button"
                data-testid="mobile-shop-toggle"
                @click="mobileShopOpen = !mobileShopOpen"
                :aria-expanded="mobileShopOpen"
                class="w-full flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all cursor-pointer active:scale-[0.99]"
                :class="activeNavKey === 'shop' || mobileShopOpen
                  ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                  : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
              >
                <span class="flex items-center gap-3 min-w-0">
                  <span
                    class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                    :class="activeNavKey === 'shop' || mobileShopOpen ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
                  >
                    <SvgIcon name="shopping-bag" class="w-4 h-4" />
                  </span>
                  <span class="truncate">{{ localeStore.t('shop') }}</span>
                </span>
                <SvgIcon
                  name="chevron-down"
                  class="w-4 h-4 transition-transform duration-250 ease-out shrink-0"
                  :class="mobileShopOpen ? 'rotate-180 text-[#DE1B54]' : 'text-[#786B60]'"
                />
              </button>

              <!-- Padding sits INSIDE wrapper div so collapsed accordion has 0px height -->
              <div
                class="sweet-accordion"
                :class="{ 'sweet-accordion--open': mobileShopOpen }"
                data-testid="mobile-shop-submenu"
              >
                <div class="sweet-accordion-inner">
                  <div class="grid grid-cols-2 gap-1.5 px-1.5 pt-2 pb-1.5">
                    <router-link
                      to="/shop"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition border min-w-0"
                      :class="$route.path === '/shop' && !$route.query.category && !$route.query.yetsom && !$route.query.fasting
                        ? 'bg-[#FFF5F7] dark:bg-[#341822] border-[#DE1B54]/40 text-[#DE1B54] font-bold'
                        : 'bg-[#F8F3EA]/70 dark:bg-[#241710] border-[#E6DED3]/70 dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54]/40'"
                    >
                      <SvgIcon name="sparkles" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                      <span class="truncate">{{ localeStore.t('all_products') }}</span>
                    </router-link>

                    <router-link
                      to="/shop?category=Cakes"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition border min-w-0"
                      :class="$route.query.category === 'Cakes'
                        ? 'bg-[#FFF5F7] dark:bg-[#341822] border-[#DE1B54]/40 text-[#DE1B54] font-bold'
                        : 'bg-[#F8F3EA]/70 dark:bg-[#241710] border-[#E6DED3]/70 dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54]/40'"
                    >
                      <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                      <span class="truncate">{{ localeStore.t('cakes') }}</span>
                    </router-link>

                    <router-link
                      to="/shop?category=Bread"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition border min-w-0"
                      :class="$route.query.category === 'Bread'
                        ? 'bg-[#FFF5F7] dark:bg-[#341822] border-[#DE1B54]/40 text-[#DE1B54] font-bold'
                        : 'bg-[#F8F3EA]/70 dark:bg-[#241710] border-[#E6DED3]/70 dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54]/40'"
                    >
                      <SvgIcon name="bread" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                      <span class="truncate">{{ localeStore.t('bread') }}</span>
                    </router-link>

                    <router-link
                      to="/shop?category=Pastries"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition border min-w-0"
                      :class="$route.query.category === 'Pastries'
                        ? 'bg-[#FFF5F7] dark:bg-[#341822] border-[#DE1B54]/40 text-[#DE1B54] font-bold'
                        : 'bg-[#F8F3EA]/70 dark:bg-[#241710] border-[#E6DED3]/70 dark:border-[#382318] text-[#29231F] dark:text-[#FAF3EE] hover:border-[#DE1B54]/40'"
                    >
                      <SvgIcon name="croissant" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                      <span class="truncate">{{ localeStore.t('cupcakes_croissants') }}</span>
                    </router-link>

                    <router-link
                      to="/shop?yetsom=1"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold transition border min-w-0 bg-[#EEF6F1] dark:bg-[#13281C] border-[#C5DFCF] dark:border-[#254D34] text-[#2C6343] dark:text-[#8FD4AC]"
                    >
                      <SvgIcon name="leaf" class="w-4 h-4 shrink-0" />
                      <span class="truncate">{{ localeStore.t('yetsom') }}</span>
                    </router-link>

                    <router-link
                      to="/custom-cake"
                      @click="mobileNavOpen = false"
                      class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold transition border min-w-0 bg-[#FFF5F7] dark:bg-[#341822] border-[#F5C6D4] dark:border-[#58263A] text-[#DE1B54]"
                    >
                      <SvgIcon name="cake" class="w-4 h-4 shrink-0" />
                      <span class="truncate">{{ localeStore.t('custom_cake') }}</span>
                    </router-link>
                  </div>
                </div>
              </div>
            </div>

            <!-- Custom Cake Studio Direct Entry -->
            <router-link
              to="/custom-cake"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all active:scale-[0.99]"
              :class="$route.path === '/custom-cake'
                ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span
                  class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                  :class="$route.path === '/custom-cake' ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'"
                >
                  <SvgIcon name="sparkles" class="w-4 h-4" />
                </span>
                <span class="truncate">{{ localeStore.t('custom_cake') }}</span>
              </span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] border border-[#F5C6D4] dark:border-[#58263A] shrink-0">
                3D
              </span>
            </router-link>

            <router-link
              to="/branches"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all active:scale-[0.99]"
              :class="$route.path === '/branches'
                ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span
                  class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                  :class="$route.path === '/branches' ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
                >
                  <SvgIcon name="map-pin" class="w-4 h-4" />
                </span>
                <span class="truncate">{{ localeStore.isAmharic ? 'ቅርንጫፎች' : 'Branches' }}</span>
              </span>
              <span class="text-xs font-semibold text-[#786B60] dark:text-[#C5B7AF] shrink-0">
                {{ branchStore.branches?.length || 4 }}
              </span>
            </router-link>

            <router-link
              to="/about"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all active:scale-[0.99]"
              :class="activeNavKey === 'about'
                ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span
                  class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                  :class="activeNavKey === 'about' ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
                >
                  <SvgIcon name="info" class="w-4 h-4" />
                </span>
                <span class="truncate">{{ localeStore.t('about') }}</span>
              </span>
              <span v-if="activeNavKey === 'about'" class="w-2 h-2 rounded-full bg-[#DE1B54] shrink-0"></span>
            </router-link>

            <router-link
              to="/contact"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-2.5 py-2 min-h-[44px] rounded-xl text-sm font-bold transition-all active:scale-[0.99]"
              :class="activeNavKey === 'contact'
                ? 'bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54]'
                : 'text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54]'"
            >
              <span class="flex items-center gap-3 min-w-0">
                <span
                  class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                  :class="activeNavKey === 'contact' ? 'bg-white dark:bg-[#1E120B] text-[#DE1B54] shadow-2xs' : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#553B2D] dark:text-[#C5B7AF]'"
                >
                  <SvgIcon name="phone" class="w-4 h-4" />
                </span>
                <span class="truncate">{{ localeStore.t('contact') }}</span>
              </span>
              <span v-if="activeNavKey === 'contact'" class="w-2 h-2 rounded-full bg-[#DE1B54] shrink-0"></span>
            </router-link>
          </nav>

          <!-- 4. Customer Account, Wishlist, Order Tracking & Session Card -->
          <div class="bg-white dark:bg-[#1E120B] rounded-2xl border border-[#E6DED3] dark:border-[#382318] p-2 space-y-1 shadow-2xs text-xs font-semibold">
            <!-- Signed-in Profile Highlight -->
            <router-link
              v-if="authStore.user"
              :to="authStore.isStaff ? '/admin/my-account' : '/account'"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between gap-2.5 p-2.5 rounded-xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3]/80 dark:border-[#382318] hover:border-[#DE1B54]/40 transition"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full overflow-hidden bg-[#DE1B54] text-white flex items-center justify-center text-xs font-black shrink-0">
                  <img
                    v-if="authStore.user.avatar_url"
                    :src="authStore.user.avatar_url"
                    alt="Avatar"
                    class="w-full h-full object-cover"
                  />
                  <span v-else>{{ authStore.user.full_name ? authStore.user.full_name.charAt(0).toUpperCase() : 'K' }}</span>
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] truncate">
                    {{ authStore.user.full_name }}
                  </div>
                  <div class="text-[11px] font-medium text-[#786B60] dark:text-[#C5B7AF] truncate">
                    {{ authStore.isStaff
                      ? (localeStore.isAmharic ? 'የሰራተኛ ፕሮፋይል' : 'My Staff Account')
                      : (localeStore.isAmharic ? 'ትዕዛዞቼን እና ደረሰኝ ይመልከቱ' : 'My Orders, Quotes & Receipts') }}
                  </div>
                </div>
              </div>
              <SvgIcon name="chevron-right" class="w-4 h-4 text-[#786B60] shrink-0" />
            </router-link>

            <!-- Custom Cake Quotes Notification Row (For Logged-In Customers when > 0) -->
            <router-link
              v-if="authStore.user && !authStore.isStaff && pendingCustomQuotesCount > 0"
              to="/account?tab=custom-cakes"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-3 py-2 min-h-[40px] rounded-xl text-[#DE1B54] bg-[#FFF5F7] dark:bg-[#341822]"
            >
              <span class="flex items-center gap-2.5">
                <SvgIcon name="cake" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ localeStore.isAmharic ? 'ልዩ ኬኮች እና ዋጋ' : 'Custom Cake Quotes Ready' }}</span>
              </span>
              <span class="px-2 py-0.5 rounded-full bg-[#DE1B54] text-white text-[10px] font-bold">
                {{ pendingCustomQuotesCount }}
              </span>
            </router-link>

            <!-- Wishlist & Favorites (Logged-in customers only) -->
            <router-link
              v-if="authStore.isAuthenticated && !authStore.isStaff"
              to="/account?tab=wishlist"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-3 py-2 min-h-[40px] rounded-xl text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54] transition"
            >
              <span class="flex items-center gap-2.5">
                <SvgIcon name="heart" :filled="wishlistStore.count > 0" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ localeStore.isAmharic ? 'የምኞት ዝርዝር' : 'Wishlist & Favorites' }}</span>
              </span>
              <span v-if="wishlistStore.count > 0" class="px-2 py-0.5 rounded-full bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] border border-[#F5C6D4] dark:border-[#58263A] text-[10px] font-bold">
                {{ wishlistStore.count }}
              </span>
            </router-link>

            <!-- Quick Order Tracking -->
            <router-link
              to="/track-order"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-3 py-2 min-h-[40px] rounded-xl text-[#29231F] dark:text-[#FAF3EE] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54] transition"
            >
              <span class="flex items-center gap-2.5">
                <SvgIcon name="package" class="w-4 h-4 text-[#553B2D] dark:text-[#C5B7AF]" />
                <span>{{ localeStore.isAmharic ? 'ትዕዛዝ ይከታተሉ' : 'Track Order' }}</span>
              </span>
              <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#9A8B7E]" />
            </router-link>

            <!-- Staff Portal (Only for Staff Users — keeps customer drawer clean) -->
            <router-link
              v-if="authStore.isStaff"
              to="/admin/overview"
              @click="mobileNavOpen = false"
              class="flex items-center justify-between px-3 py-2 min-h-[40px] rounded-xl text-[#553B2D] dark:text-[#E8D8C4] hover:bg-[#F8F3EA] dark:hover:bg-[#241710] hover:text-[#DE1B54] transition"
            >
              <span class="flex items-center gap-2.5">
                <SvgIcon name="settings" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ localeStore.t('staff_portal') }}</span>
              </span>
              <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#9A8B7E]" />
            </router-link>

            <!-- Guest Auth Pills -->
            <div v-if="!authStore.user" class="grid grid-cols-2 gap-2 pt-1.5 px-1">
              <router-link
                to="/login"
                @click="mobileNavOpen = false"
                class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs font-bold shadow-2xs transition"
              >
                <SvgIcon name="key" class="w-3.5 h-3.5" />
                <span>{{ localeStore.t('sign_in') }}</span>
              </router-link>
              <router-link
                to="/register"
                @click="mobileNavOpen = false"
                class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE] text-xs font-bold transition"
              >
                <SvgIcon name="sparkles" class="w-3.5 h-3.5 text-[#DE1B54]" />
                <span>{{ localeStore.t('create_account') }}</span>
              </router-link>
            </div>

            <!-- Log Out Button -->
            <button
              v-if="authStore.user"
              type="button"
              @click="handleLogout(); mobileNavOpen = false"
              class="w-full text-left flex items-center gap-2.5 px-3 py-2 min-h-[40px] rounded-xl text-[#B81443] dark:text-rose-400 hover:bg-[#FFF5F7] dark:hover:bg-rose-950/40 cursor-pointer transition border-t border-[#EFE6DA] dark:border-[#382318] mt-1 pt-2.5"
            >
              <SvgIcon name="log-out" class="w-4 h-4" />
              <span>{{ localeStore.t('logout') }}</span>
            </button>
          </div>
        </div>
      </Transition>
    </header>

    <!-- Soft Backdrop Overlay Behind Tablet Drawer (768px - 1023px Only) -->
    <Transition name="sweet-dropdown">
      <div
        v-if="mobileNavOpen"
        @click="mobileNavOpen = false"
        class="hidden md:block fixed inset-0 z-30 bg-[#1A0E08]/30 backdrop-blur-[2px] lg:hidden print:hidden"
        aria-hidden="true"
      ></div>
    </Transition>

    <!-- Mobile Utility Strip (Search + Filter + Branch Pill, < 768px Directly Under Header) -->
    <div
      v-if="showMobileUtilityStrip"
      class="md:hidden px-4 pt-3 pb-2 bg-[#FAF7F2] dark:bg-[#170E0A] space-y-2.5 print:hidden"
    >
      <div class="relative w-full">
        <SvgIcon
          name="search"
          class="w-[18px] h-[18px] text-[#786B60] dark:text-[#C5B7AF] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
          aria-hidden="true"
        />
        <input
          v-model="searchKeyword"
          id="mobile-utility-search"
          name="mobile_utility_search"
          @keyup.enter="handleSearch"
          type="search"
          enterkeyhint="search"
          :placeholder="localeStore.isAmharic ? 'ኬክ፣ ዳቦ ወይም ፓስትሪ ይፈልጉ...' : 'Search for cakes, bread...'"
          class="w-full h-11 rounded-full bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] focus:border-[#E11D48] pl-10 pr-11 text-[13.5px] text-[#2B1B17] dark:text-[#FAF3EE] placeholder:text-[#8C7E77] dark:placeholder:text-[#9A8A80] focus:outline-none shadow-[0_2px_10px_rgba(43,27,23,0.04)] transition-colors"
        />
        <button
          type="button"
          @click="handleMobileFilterClick"
          class="absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full flex items-center justify-center text-[#5C4D46] dark:text-[#C5B7AF] hover:text-[#E11D48] hover:bg-[#FFF1F4] dark:hover:bg-[#341822] active:scale-95 transition cursor-pointer"
          :aria-label="localeStore.isAmharic ? 'ማጣሪያ እና ፍለጋ' : 'Filter menu'"
        >
          <SvgIcon name="sliders-horizontal" class="w-4 h-4" aria-hidden="true" />
        </button>
      </div>

      <button
        type="button"
        @click="branchStore.openPicker()"
        data-testid="mobile-branch-selector-pill"
        class="inline-flex items-center gap-1.5 h-9 max-w-full px-3.5 rounded-full bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] hover:border-[#E11D48]/50 text-xs shadow-[0_2px_8px_rgba(43,27,23,0.04)] active:scale-95 transition cursor-pointer"
      >
        <SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#E11D48] shrink-0" aria-hidden="true" />
        <span class="font-bold text-[#2B1B17] dark:text-[#FAF3EE] truncate">{{ activeBranchLabelShort }}</span>
        <span class="text-[#B5A59B] dark:text-[#6E5D53] shrink-0" aria-hidden="true">&bull;</span>
        <span class="text-[#5C4D46] dark:text-[#C5B7AF] font-medium whitespace-nowrap shrink-0">
          {{ localeStore.isAmharic
            ? `${branchStore.branches?.length || 5} ቅርንጫፎች`
            : `${branchStore.branches?.length || 5} locations` }}
        </span>
        <SvgIcon name="chevron-down" class="w-3.5 h-3.5 text-[#786B60] dark:text-[#C5B7AF] shrink-0 ml-0.5" aria-hidden="true" />
      </button>
    </div>

    <!-- Main View Slot with Smooth Reusable Page Transition -->
    <main id="main-content" tabindex="-1" class="flex-1 w-full min-h-[75vh] bg-[#FAF7F2] md:bg-[#FAF7F5] dark:bg-[#170E0A] pb-24 md:pb-0 focus:outline-none">
      <router-view v-slot="{ Component, route: currentRoute }">
        <PageTransition :component="Component" :transition-key="currentRoute.path" />
      </router-view>
    </main>

    <!-- SweetBakes Real GPS Contact Us Section (Above Footer) -->
    <ContactSection id="contact" v-if="shouldShowContactAboveFooter" class="print:hidden" />

    <!-- Organic Seamless Wave Transition into Velvet Espresso Footer -->
    <div class="w-full overflow-hidden leading-none select-none pointer-events-none -mb-px print:hidden bg-[#FAF7F5] dark:bg-[#170E0A]">
      <svg
        class="kenean-footer-wave w-full h-7 sm:h-11 lg:h-14 fill-current block"
        viewBox="0 0 1440 64"
        preserveAspectRatio="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
      >
        <path d="M0,32 C240,64 480,16 720,32 C960,48 1200,16 1440,32 L1440,64 L0,64 Z"></path>
        <path
          d="M0,32 C240,64 480,16 720,32 C960,48 1200,16 1440,32"
          fill="none"
          stroke="rgba(228, 195, 150, 0.28)"
          stroke-width="1.5"
        ></path>
      </svg>
    </div>

    <!-- Mobile-First Velvet Espresso Footer -->
    <footer class="kenean-footer w-full pt-8 sm:pt-12 lg:pt-14 pb-[max(6.25rem,calc(env(safe-area-inset-bottom)+5.25rem))] md:pb-8 print:hidden">
      <div class="sweetbakes-container relative z-10">
        <!-- Main Responsive Grid: Mobile Stacked -> Tablet Balanced -> Desktop 12-Col -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-12 gap-5 md:gap-8 lg:gap-8 xl:gap-10">
          <!-- Brand, Quick Mobile Actions & Social Row -->
          <div class="md:col-span-3 lg:col-span-4 flex flex-col items-center text-center lg:items-start lg:text-left gap-4 pb-2 md:pb-0">
            <router-link to="/" class="inline-flex items-center gap-3 group focus-visible:outline-none">
              <div class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#FAF5EE] p-0.5 border-2 border-[#E4C396]/80 shadow-lg shadow-black/35 flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                <img
                  src="/images/kenean-logo.png"
                  alt="Kenean Cake & Bread Logo"
                  class="w-full h-full object-contain rounded-full"
                  loading="lazy"
                  decoding="async"
                />
              </div>
              <div class="text-left">
                <div class="flex items-baseline gap-2 leading-none">
                  <span class="text-2xl sm:text-[1.75rem] font-brand font-black text-[#FBF4EE] tracking-tight">
                    {{ localeStore.isAmharic ? 'ከነአን' : 'Kenean' }}
                  </span>
                  <span class="text-xs sm:text-sm font-serif font-semibold text-[#FF6B93] italic tracking-wide">
                    {{ localeStore.isAmharic ? 'ኬክ እና ዳቦ' : 'Cake & Bread' }}
                  </span>
                </div>
                <div class="text-[11px] tracking-[0.14em] text-[#E4C396] uppercase font-semibold mt-1">
                  {{ localeStore.isAmharic ? 'የእጅ ጥበብ ዳቦ መጋገሪያ • ደሴ' : 'Artisan Bakery • Dessie' }}
                </div>
              </div>
            </router-link>

            <p class="text-sm text-[#DECFC4] leading-relaxed max-w-sm">
              {{ localeStore.t('footer_mission') }}
            </p>

            <!-- Primary Mobile-First Quick Action Buttons (Call & Branches) -->
            <div class="grid grid-cols-2 gap-2.5 w-full max-w-sm lg:max-w-[300px]">
              <a
                :href="'tel:' + (businessInfo?.phone || '+251911223344')"
                class="kenean-footer-action kenean-footer-action--primary"
              >
                <SvgIcon name="phone" class="w-4 h-4 shrink-0" aria-hidden="true" />
                <span class="truncate">{{ localeStore.isAmharic ? 'ይደውሉ' : 'Call Us' }}</span>
              </a>
              <router-link
                to="/branches"
                class="kenean-footer-action kenean-footer-action--secondary"
              >
                <SvgIcon name="map-pin" class="w-4 h-4 text-[#E4C396] shrink-0" aria-hidden="true" />
                <span class="truncate">{{ localeStore.isAmharic ? 'ቅርንጫፎች' : 'Branches' }}</span>
              </router-link>
            </div>

            <!-- Accessible Direct Contact Strip -->
            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-4 gap-y-1 text-xs text-[#CDBBAE]">
              <a
                :href="'tel:' + (businessInfo?.phone || '+251911223344')"
                class="inline-flex items-center gap-1.5 min-h-[36px] hover:text-white transition-colors"
              >
                <SvgIcon name="phone" class="w-3.5 h-3.5 text-[#E4C396] shrink-0" aria-hidden="true" />
                <span>{{ businessInfo?.phone || '+251 91 122 3344' }}</span>
              </a>
              <a
                :href="'mailto:' + (businessInfo?.email || 'info@keneanbakery.com')"
                class="inline-flex items-center gap-1.5 min-h-[36px] hover:text-white transition-colors"
              >
                <SvgIcon name="mail" class="w-3.5 h-3.5 text-[#E4C396] shrink-0" aria-hidden="true" />
                <span class="truncate max-w-[200px]">{{ businessInfo?.email || 'info@keneanbakery.com' }}</span>
              </a>
            </div>

            <!-- Social Media Icons (44x44px Mobile Touch Targets) -->
            <div class="flex items-center justify-center lg:justify-start gap-3 pt-1">
              <a
                :href="businessInfo?.social?.facebook || 'https://facebook.com'"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Facebook"
                title="Facebook"
                class="kenean-footer-social"
              >
                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" /></svg>
              </a>
              <a
                :href="businessInfo?.social?.instagram || 'https://instagram.com'"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Instagram"
                title="Instagram"
                class="kenean-footer-social"
              >
                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" /></svg>
              </a>
              <a
                :href="businessInfo?.social?.telegram || 'https://t.me'"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Telegram"
                title="Telegram"
                class="kenean-footer-social"
              >
                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 0 0-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z"/></svg>
              </a>
              <a
                :href="businessInfo?.social?.tiktok || 'https://tiktok.com'"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="TikTok"
                title="TikTok"
                class="kenean-footer-social"
              >
                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" /></svg>
              </a>
            </div>
          </div>

          <!-- Mobile Accordions / Desktop Open Columns -->
          <div class="md:col-span-3 lg:col-span-8 flex flex-col md:grid md:grid-cols-3 lg:grid-cols-8 gap-2.5 md:gap-8">
            <!-- Group 1: Quick Links -->
            <div
              class="kenean-footer-group md:col-span-1 lg:col-span-2"
              :data-open="footerOpenSection === 'links'"
            >
              <button
                type="button"
                @click="toggleFooterSection('links')"
                :aria-expanded="footerOpenSection === 'links'"
                aria-controls="footer-panel-links"
                class="kenean-footer-trigger md:hidden"
              >
                <span>{{ localeStore.t('quick_links') }}</span>
                <SvgIcon name="chevron-down" class="kenean-footer-chevron w-4 h-4 shrink-0" aria-hidden="true" />
              </button>
              <h3 class="hidden md:block text-xs font-bold uppercase tracking-[0.14em] text-[#E4C396] mb-3.5">
                {{ localeStore.t('quick_links') }}
              </h3>
              <div
                id="footer-panel-links"
                class="kenean-footer-panel"
                :class="{ 'kenean-footer-panel--open': footerOpenSection === 'links' }"
              >
                <div class="kenean-footer-panel-inner">
                  <ul class="px-4 pb-3 pt-1 md:p-0 divide-y divide-white/5 md:divide-y-0 md:space-y-1">
                    <li>
                      <router-link to="/" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('home') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/shop" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('shop') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/custom-cake" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('custom_cake') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/track-order" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.isAmharic ? 'ትዕዛዝ ይከታተሉ' : 'Track Order' }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/about" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('about') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/contact" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('contact') }}</span>
                      </router-link>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Group 2: Our Services -->
            <div
              class="kenean-footer-group md:col-span-1 lg:col-span-3"
              :data-open="footerOpenSection === 'services'"
            >
              <button
                type="button"
                @click="toggleFooterSection('services')"
                :aria-expanded="footerOpenSection === 'services'"
                aria-controls="footer-panel-services"
                class="kenean-footer-trigger md:hidden"
              >
                <span>{{ localeStore.t('our_services') }}</span>
                <SvgIcon name="chevron-down" class="kenean-footer-chevron w-4 h-4 shrink-0" aria-hidden="true" />
              </button>
              <h3 class="hidden md:block text-xs font-bold uppercase tracking-[0.14em] text-[#E4C396] mb-3.5">
                {{ localeStore.t('our_services') }}
              </h3>
              <div
                id="footer-panel-services"
                class="kenean-footer-panel"
                :class="{ 'kenean-footer-panel--open': footerOpenSection === 'services' }"
              >
                <div class="kenean-footer-panel-inner">
                  <ul class="px-4 pb-3 pt-1 md:p-0 divide-y divide-white/5 md:divide-y-0 md:space-y-1">
                    <li>
                      <router-link to="/shop?category=Cakes" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('cake_orders') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/shop?category=Bread" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('bread_pastries') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/shop?yetsom=1" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('yetsom') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/shop" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('delivery_service') }}</span>
                      </router-link>
                    </li>
                    <li>
                      <router-link to="/branches" class="kenean-footer-link">
                        <SvgIcon name="chevron-right" class="w-3.5 h-3.5 text-[#FF6B93] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.t('branch_locations') }}</span>
                      </router-link>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Group 3: Our Branches -->
            <div
              class="kenean-footer-group md:col-span-1 lg:col-span-3"
              :data-open="footerOpenSection === 'branches'"
            >
              <button
                type="button"
                @click="toggleFooterSection('branches')"
                :aria-expanded="footerOpenSection === 'branches'"
                aria-controls="footer-panel-branches"
                class="kenean-footer-trigger md:hidden"
              >
                <span>{{ localeStore.t('our_branches') }}</span>
                <SvgIcon name="chevron-down" class="kenean-footer-chevron w-4 h-4 shrink-0" aria-hidden="true" />
              </button>
              <h3 class="hidden md:block text-xs font-bold uppercase tracking-[0.14em] text-[#E4C396] mb-3.5">
                {{ localeStore.t('our_branches') }}
              </h3>
              <div
                id="footer-panel-branches"
                class="kenean-footer-panel"
                :class="{ 'kenean-footer-panel--open': footerOpenSection === 'branches' }"
              >
                <div class="kenean-footer-panel-inner">
                  <ul class="px-4 pb-3 pt-1 md:p-0 divide-y divide-white/5 md:divide-y-0 md:space-y-1">
                    <li
                      v-for="b in (branchStore.branches || []).slice(0, 4)"
                      :key="b.branch_id"
                    >
                      <router-link to="/branches" class="kenean-footer-link">
                        <SvgIcon name="map-pin" class="w-4 h-4 text-[#E4C396] shrink-0" aria-hidden="true" />
                        <span class="truncate">{{ localeStore.tBranch(b.branch_name) }}</span>
                      </router-link>
                    </li>
                    <li v-if="!branchStore.branches || branchStore.branches.length === 0">
                      <router-link to="/branches" class="kenean-footer-link">
                        <SvgIcon name="map-pin" class="w-4 h-4 text-[#E4C396] shrink-0" aria-hidden="true" />
                        <span>{{ localeStore.isAmharic ? 'ዋና ቅርንጫፍ - ደሴ ፒያሳ' : 'Main Branch - Dessie Piazza' }}</span>
                      </router-link>
                    </li>
                    <li class="pt-1 md:pt-1.5 border-t-0">
                      <router-link
                        to="/branches"
                        class="kenean-footer-link kenean-footer-link--accent"
                      >
                        <span>{{ localeStore.isAmharic ? 'ሁሉንም ቅርንጫፎች ይመልከቱ' : 'View All Branches' }}</span>
                        <span aria-hidden="true">&rarr;</span>
                      </router-link>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Legal & Copyright Bar (Stacked Mobile -> Single Row Tablet/Desktop) -->
        <div class="mt-7 md:mt-10 pt-5 md:pt-6 border-t border-[#E4C396]/15 flex flex-col-reverse md:flex-row items-center justify-between gap-2 md:gap-4 text-xs text-[#BFA99A] text-center md:text-left">
          <p class="leading-relaxed">{{ localeStore.t('copyright') }}</p>
          <div class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1">
            <router-link to="/faq" class="kenean-footer-legal-link">
              {{ localeStore.t('privacy_policy') }}
            </router-link>
            <span class="text-[#E4C396]/40" aria-hidden="true">&bull;</span>
            <router-link to="/faq" class="kenean-footer-legal-link">
              {{ localeStore.t('terms_service') }}
            </router-link>
          </div>
        </div>
      </div>

      <!-- Floating Scroll to Top Button (Desktop & Tablet Only; removed on mobile so thumb nav stays unobstructed) -->
      <button
        type="button"
        @click="scrollToTop"
        class="kenean-back-to-top hidden md:flex fixed bottom-6 right-6 mb-[env(safe-area-inset-bottom)] mr-[env(safe-area-inset-right)] z-30 w-11 h-11 rounded-full bg-[#DE1B54] hover:bg-[#C51345] text-white shadow-xl shadow-black/35 items-center justify-center active:scale-95 cursor-pointer ring-2 ring-[#E4C396]/35"
        :class="showBackToTop ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 translate-y-3 pointer-events-none'"
        :tabindex="showBackToTop ? 0 : -1"
        title="Back to Top"
        aria-label="Back to Top"
      >
        <span class="text-lg font-bold leading-none" aria-hidden="true">&uarr;</span>
      </button>
    </footer>

    <!-- Fixed Mobile Bottom Navigation Bar (< 768px Native-App Experience) -->
    <nav
      aria-label="Mobile Primary Navigation"
      data-testid="mobile-bottom-nav"
      class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 dark:bg-[#1C110C]/95 backdrop-blur-md border-t border-[#EFE6DC] dark:border-[#382318] pb-[env(safe-area-inset-bottom)] shadow-[0_-6px_24px_rgba(43,27,23,0.06)] dark:shadow-[0_-6px_24px_rgba(0,0,0,0.45)] print:hidden"
    >
      <div class="grid grid-cols-5 items-end h-[66px] px-1">
        <!-- 1. Home -->
        <router-link
          to="/"
          :aria-current="mobileTabKey === 'home' ? 'page' : undefined"
          class="flex flex-col items-center justify-center gap-0.5 min-w-[48px] min-h-[48px] py-1.5 rounded-2xl active:scale-95 transition-all"
          :class="mobileTabKey === 'home' ? 'text-[#E11D48] dark:text-[#FF6B93]' : 'text-[#5C4D46] dark:text-[#C5B7AF]'"
        >
          <span
            class="w-12 h-8 rounded-full flex items-center justify-center transition-colors"
            :class="mobileTabKey === 'home' ? 'bg-[#FFF1F4] dark:bg-[#341822]' : ''"
          >
            <svg class="w-5 h-5" :fill="mobileTabKey === 'home' ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
            </svg>
          </span>
          <span class="text-[10.5px] font-semibold leading-none whitespace-nowrap">
            {{ localeStore.isAmharic ? 'መነሻ' : 'Home' }}
          </span>
        </router-link>

        <!-- 2. Shop -->
        <router-link
          to="/shop"
          :aria-current="mobileTabKey === 'shop' ? 'page' : undefined"
          class="flex flex-col items-center justify-center gap-0.5 min-w-[48px] min-h-[48px] py-1.5 rounded-2xl active:scale-95 transition-all"
          :class="mobileTabKey === 'shop' ? 'text-[#E11D48] dark:text-[#FF6B93]' : 'text-[#5C4D46] dark:text-[#C5B7AF]'"
        >
          <span
            class="w-12 h-8 rounded-full flex items-center justify-center transition-colors"
            :class="mobileTabKey === 'shop' ? 'bg-[#FFF1F4] dark:bg-[#341822]' : ''"
          >
            <SvgIcon name="shopping-bag" class="w-5 h-5" aria-hidden="true" />
          </span>
          <span class="text-[10.5px] font-semibold leading-none whitespace-nowrap">
            {{ localeStore.isAmharic ? 'መደብር' : 'Shop' }}
          </span>
        </router-link>

        <!-- 3. 3D Studio (Raised Floating Center Action) -->
        <router-link
          to="/custom-cake"
          :aria-current="mobileTabKey === 'studio' ? 'page' : undefined"
          class="flex flex-col items-center justify-end gap-1 min-w-[48px] min-h-[48px] pb-1.5 active:scale-95 transition-transform"
        >
          <span
            class="w-14 h-14 -mt-6 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white shadow-[0_8px_20px_rgba(225,29,72,0.38)] ring-4 ring-white dark:ring-[#1C110C] flex items-center justify-center transition-transform"
            :class="mobileTabKey === 'studio' ? 'scale-105' : ''"
          >
            <SvgIcon name="sparkles" class="w-6 h-6" aria-hidden="true" />
          </span>
          <span
            class="text-[10.5px] font-semibold leading-none whitespace-nowrap"
            :class="mobileTabKey === 'studio' ? 'text-[#E11D48] dark:text-[#FF6B93]' : 'text-[#5C4D46] dark:text-[#C5B7AF]'"
          >
            {{ localeStore.isAmharic ? '3D ስቱዲዮ' : '3D Studio' }}
          </span>
        </router-link>

        <!-- 4. Branches -->
        <router-link
          to="/branches"
          :aria-current="mobileTabKey === 'branches' ? 'page' : undefined"
          class="flex flex-col items-center justify-center gap-0.5 min-w-[48px] min-h-[48px] py-1.5 rounded-2xl active:scale-95 transition-all"
          :class="mobileTabKey === 'branches' ? 'text-[#E11D48] dark:text-[#FF6B93]' : 'text-[#5C4D46] dark:text-[#C5B7AF]'"
        >
          <span
            class="w-12 h-8 rounded-full flex items-center justify-center transition-colors"
            :class="mobileTabKey === 'branches' ? 'bg-[#FFF1F4] dark:bg-[#341822]' : ''"
          >
            <SvgIcon name="map-pin" class="w-5 h-5" aria-hidden="true" />
          </span>
          <span class="text-[10.5px] font-semibold leading-none whitespace-nowrap">
            {{ localeStore.isAmharic ? 'ቅርንጫፎች' : 'Branches' }}
          </span>
        </router-link>

        <!-- 5. More (Opens Slide-Up Bottom Sheet) -->
        <button
          type="button"
          @click="mobileMoreSheetOpen = !mobileMoreSheetOpen"
          :aria-expanded="mobileMoreSheetOpen"
          aria-controls="mobile-more-sheet"
          data-testid="mobile-more-btn"
          class="flex flex-col items-center justify-center gap-0.5 min-w-[48px] min-h-[48px] py-1.5 rounded-2xl active:scale-95 transition-all cursor-pointer"
          :class="mobileMoreSheetOpen || mobileTabKey === 'more' ? 'text-[#E11D48] dark:text-[#FF6B93]' : 'text-[#5C4D46] dark:text-[#C5B7AF]'"
        >
          <span
            class="w-12 h-8 rounded-full flex items-center justify-center transition-colors"
            :class="mobileMoreSheetOpen || mobileTabKey === 'more' ? 'bg-[#FFF1F4] dark:bg-[#341822]' : ''"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </span>
          <span class="text-[10.5px] font-semibold leading-none whitespace-nowrap">
            {{ localeStore.isAmharic ? 'ተጨማሪ' : 'More' }}
          </span>
        </button>
      </div>
    </nav>

    <!-- Mobile "More" Slide-Up Bottom Sheet Drawer (< 768px Only) -->
    <Transition name="mobile-sheet-backdrop">
      <div
        v-if="mobileMoreSheetOpen"
        class="md:hidden fixed inset-0 z-[55] bg-[#1A0E08]/45 backdrop-blur-[2px] print:hidden"
        @click="mobileMoreSheetOpen = false"
        aria-hidden="true"
      ></div>
    </Transition>

    <Transition name="mobile-sheet-panel">
      <section
        v-if="mobileMoreSheetOpen"
        id="mobile-more-sheet"
        role="dialog"
        aria-modal="true"
        :aria-label="localeStore.isAmharic ? 'ተጨማሪ አማራጮች' : 'More Menu'"
        data-testid="mobile-more-sheet"
        class="md:hidden fixed inset-x-0 bottom-0 z-[56] bg-white dark:bg-[#1E120B] rounded-t-3xl border-t border-[#EAE0D5] dark:border-[#382318] shadow-[0_-12px_40px_rgba(26,14,8,0.22)] max-h-[85dvh] flex flex-col print:hidden"
        :style="sheetDragOffset > 0 ? { transform: `translateY(${sheetDragOffset}px)`, transition: 'none' } : undefined"
        @touchstart="onSheetTouchStart"
        @touchmove="onSheetTouchMove"
        @touchend="onSheetTouchEnd"
      >
        <!-- Drag Handle -->
        <div class="flex justify-center pt-2.5 pb-1 shrink-0">
          <span class="w-10 h-1 rounded-full bg-[#D8CCC0] dark:bg-[#5C3B28]" aria-hidden="true"></span>
        </div>

        <!-- Sheet Header -->
        <div class="px-5 py-2.5 border-b border-[#EFE6DC] dark:border-[#382318] flex items-center justify-between shrink-0">
          <h2 class="font-serif font-bold text-lg text-[#2B1B17] dark:text-[#FBF4EE]">
            {{ localeStore.isAmharic ? 'ተጨማሪ' : 'More' }}
          </h2>
          <button
            type="button"
            @click="mobileMoreSheetOpen = false"
            class="w-9 h-9 rounded-full bg-[#FAF7F2] dark:bg-[#2A1810] border border-[#EAE0D5] dark:border-[#382318] text-[#5C4D46] dark:text-[#C5B7AF] flex items-center justify-center active:scale-95 transition cursor-pointer"
            :aria-label="localeStore.isAmharic ? 'ዝጋ' : 'Close'"
          >
            <SvgIcon name="x" class="w-4 h-4" />
          </button>
        </div>

        <!-- Scrollable Sheet Content -->
        <div class="overflow-y-auto overscroll-contain px-5 pt-4 pb-[max(1.5rem,env(safe-area-inset-bottom))] space-y-4">
          <!-- Authenticated User Card -->
          <div v-if="authStore.user" class="rounded-2xl bg-[#FAF7F2] dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] p-3 space-y-1.5">
            <router-link
              :to="authStore.isStaff ? '/admin/my-account' : '/account'"
              @click="mobileMoreSheetOpen = false"
              class="flex items-center justify-between gap-3 p-1.5 rounded-xl"
            >
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full overflow-hidden bg-[#E11D48] text-white flex items-center justify-center text-sm font-black shrink-0">
                  <img
                    v-if="authStore.user.avatar_url"
                    :src="authStore.user.avatar_url"
                    alt="Avatar"
                    class="w-full h-full object-cover"
                  />
                  <span v-else>{{ authStore.user.full_name ? authStore.user.full_name.charAt(0).toUpperCase() : 'K' }}</span>
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-bold text-[#2B1B17] dark:text-[#FBF4EE] truncate">{{ authStore.user.full_name }}</div>
                  <div class="text-xs text-[#5C4D46] dark:text-[#C5B7AF] truncate">
                    {{ authStore.isStaff ? (localeStore.isAmharic ? 'የሰራተኛ ፕሮፋይል' : 'My Staff Account') : (localeStore.isAmharic ? 'ትዕዛዞቼ እና ደረሰኞች' : 'My Orders & Receipts') }}
                  </div>
                </div>
              </div>
              <SvgIcon name="chevron-right" class="w-4 h-4 text-[#8C7E77] shrink-0" />
            </router-link>

            <div class="flex flex-wrap gap-2 pt-1">
              <router-link
                v-if="!authStore.isStaff"
                to="/account?tab=custom-cakes"
                @click="mobileMoreSheetOpen = false"
                class="flex-1 min-w-[120px] min-h-[40px] px-3 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-between text-xs font-semibold text-[#2B1B17] dark:text-[#FAF3EE]"
              >
                <span>{{ localeStore.isAmharic ? 'ልዩ ኬኮች' : 'Custom Quotes' }}</span>
                <span v-if="pendingCustomQuotesCount > 0" class="px-1.5 py-0.5 rounded-full bg-[#E11D48] text-white text-[10px] font-bold">{{ pendingCustomQuotesCount }}</span>
              </router-link>
              <router-link
                v-if="!authStore.isStaff"
                to="/account?tab=wishlist"
                @click="mobileMoreSheetOpen = false"
                class="flex-1 min-w-[120px] min-h-[40px] px-3 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-between text-xs font-semibold text-[#2B1B17] dark:text-[#FAF3EE]"
              >
                <span>{{ localeStore.isAmharic ? 'የምኞት ዝርዝር' : 'Wishlist' }}</span>
                <span v-if="wishlistStore.count > 0" class="px-1.5 py-0.5 rounded-full bg-[#FFF1F4] text-[#E11D48] text-[10px] font-bold">{{ wishlistStore.count }}</span>
              </router-link>
              <router-link
                v-if="authStore.isStaff"
                to="/admin/overview"
                @click="mobileMoreSheetOpen = false"
                class="flex-1 min-h-[40px] px-3 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-center gap-2 text-xs font-semibold text-[#E11D48]"
              >
                <SvgIcon name="settings" class="w-4 h-4" />
                <span>{{ localeStore.t('staff_portal') }}</span>
              </router-link>
            </div>
          </div>

          <!-- Primary Quick Navigation Rows -->
          <div class="rounded-2xl bg-[#FAF7F2] dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] divide-y divide-[#EAE0D5] dark:divide-[#382318] overflow-hidden">
            <router-link
              to="/track-order"
              @click="mobileMoreSheetOpen = false"
              class="flex items-center justify-between px-4 min-h-[52px] text-sm font-semibold text-[#2B1B17] dark:text-[#FBF4EE] active:bg-[#FFF1F4] dark:active:bg-[#341822] transition"
            >
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-center text-[#E11D48]">
                  <SvgIcon name="package" class="w-4 h-4" />
                </span>
                <span>{{ localeStore.isAmharic ? 'ትዕዛዝ ይከታተሉ' : 'Track Order' }}</span>
              </span>
              <SvgIcon name="chevron-right" class="w-4 h-4 text-[#8C7E77]" />
            </router-link>

            <router-link
              to="/about"
              @click="mobileMoreSheetOpen = false"
              class="flex items-center justify-between px-4 min-h-[52px] text-sm font-semibold text-[#2B1B17] dark:text-[#FBF4EE] active:bg-[#FFF1F4] dark:active:bg-[#341822] transition"
            >
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-center text-[#5C4D46] dark:text-[#E4C396]">
                  <SvgIcon name="info" class="w-4 h-4" />
                </span>
                <span>{{ localeStore.t('about') }}</span>
              </span>
              <SvgIcon name="chevron-right" class="w-4 h-4 text-[#8C7E77]" />
            </router-link>

            <router-link
              to="/contact"
              @click="mobileMoreSheetOpen = false"
              class="flex items-center justify-between px-4 min-h-[52px] text-sm font-semibold text-[#2B1B17] dark:text-[#FBF4EE] active:bg-[#FFF1F4] dark:active:bg-[#341822] transition"
            >
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-white dark:bg-[#1E120B] border border-[#EAE0D5] dark:border-[#382318] flex items-center justify-center text-[#E11D48]">
                  <SvgIcon name="phone" class="w-4 h-4" />
                </span>
                <span>{{ localeStore.t('contact') }}</span>
              </span>
              <SvgIcon name="chevron-right" class="w-4 h-4 text-[#8C7E77]" />
            </router-link>
          </div>

          <!-- Tap-to-Call & Email Direct Links -->
          <div class="grid grid-cols-1 gap-2">
            <a
              :href="'tel:' + (businessInfo?.phone || '+251911223344')"
              class="flex items-center gap-3 px-4 min-h-[48px] rounded-2xl bg-white dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] text-sm font-semibold text-[#2B1B17] dark:text-[#FBF4EE] active:scale-[0.99] transition"
            >
              <SvgIcon name="phone" class="w-4 h-4 text-[#E11D48] shrink-0" />
              <span>{{ businessInfo?.phone || '+251 91 122 3344' }}</span>
            </a>
            <a
              :href="'mailto:' + (businessInfo?.email || 'info@keneanbakery.com')"
              class="flex items-center gap-3 px-4 min-h-[48px] rounded-2xl bg-white dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] text-sm font-semibold text-[#2B1B17] dark:text-[#FBF4EE] active:scale-[0.99] transition min-w-0"
            >
              <SvgIcon name="mail" class="w-4 h-4 text-[#E11D48] shrink-0" />
              <span class="truncate">{{ businessInfo?.email || 'info@keneanbakery.com' }}</span>
            </a>
          </div>

          <!-- Guest Auth CTAs -->
          <div v-if="!authStore.user" class="grid grid-cols-2 gap-3 pt-1">
            <router-link
              to="/login"
              @click="mobileMoreSheetOpen = false"
              class="h-11 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-sm font-bold flex items-center justify-center shadow-sm active:scale-95 transition"
            >
              {{ localeStore.t('sign_in') }}
            </router-link>
            <router-link
              to="/register"
              @click="mobileMoreSheetOpen = false"
              class="h-11 rounded-full bg-[#F5ECE2] dark:bg-[#2A1810] border border-[#E5D9CC] dark:border-[#382318] text-[#2B1B17] dark:text-[#FBF4EE] text-sm font-bold flex items-center justify-center active:scale-95 transition"
            >
              {{ localeStore.t('create_account') }}
            </router-link>
          </div>

          <!-- Log Out Button (Signed In) -->
          <button
            v-else
            type="button"
            @click="mobileMoreSheetOpen = false; handleLogout()"
            class="w-full h-11 rounded-full bg-[#FFF1F4] dark:bg-[#341822] border border-[#F8C8D4] dark:border-[#58263A] text-[#E11D48] dark:text-[#FF6B93] text-sm font-bold flex items-center justify-center gap-2 active:scale-95 transition cursor-pointer"
          >
            <SvgIcon name="log-out" class="w-4 h-4" />
            <span>{{ localeStore.t('logout') }}</span>
          </button>

          <!-- Social Links (Facebook & TikTok) -->
          <div class="flex items-center justify-center gap-3 pt-1">
            <a
              :href="businessInfo?.social?.facebook || 'https://facebook.com'"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Facebook"
              class="flex-1 min-h-[44px] rounded-full bg-[#FAF7F2] dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] text-[#2B1B17] dark:text-[#FAF3EE] text-xs font-semibold flex items-center justify-center gap-2 active:scale-95 transition"
            >
              <svg class="w-4 h-4 fill-current text-[#E11D48]" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" /></svg>
              <span>Facebook</span>
            </a>
            <a
              :href="businessInfo?.social?.tiktok || 'https://tiktok.com'"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="TikTok"
              class="flex-1 min-h-[44px] rounded-full bg-[#FAF7F2] dark:bg-[#26160F] border border-[#EAE0D5] dark:border-[#382318] text-[#2B1B17] dark:text-[#FAF3EE] text-xs font-semibold flex items-center justify-center gap-2 active:scale-95 transition"
            >
              <svg class="w-4 h-4 fill-current text-[#E11D48]" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" /></svg>
              <span>TikTok</span>
            </a>
          </div>
        </div>
      </section>
    </Transition>

    <!-- Slide-Out Quick Cart Drawer (Mini-Cart, logged-in customers only) -->
    <CartDrawer v-if="authStore.isAuthenticated && !authStore.isStaff" class="print:hidden" />

    <!-- Branch Picker Modal (Searchable, All Dessie Branches) -->
    <BranchPickerModal class="print:hidden" />
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick, onMounted, onBeforeUnmount, defineAsyncComponent } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useBranchStore } from '../stores/branch';
import { useCartStore } from '../stores/cart';
import { useAuthStore } from '../stores/auth';
import { useToastStore } from '../stores/toast';
import { useDialogStore } from '../stores/dialog';
import { useThemeStore } from '../stores/theme';
import { useLocaleStore } from '../stores/locale';
import { useWishlistStore } from '../stores/wishlist';
import { useRealtimeStore } from '../stores/realtime';
import PageTransition from '../components/PageTransition.vue';
import { prefersReducedMotion } from '../composables/usePageTransition';
import api from '../api';

// Standard Asynchronous Code-Splitting for Heavy Components
const CartDrawer = defineAsyncComponent(() => import('../components/CartDrawer.vue'));
const ContactSection = defineAsyncComponent(() => import('../components/ContactSection.vue'));
const BranchPickerModal = defineAsyncComponent(() => import('../components/BranchPickerModal.vue'));

const router = useRouter();
const route = useRoute();
const branchStore = useBranchStore();
const cartStore = useCartStore();
const authStore = useAuthStore();
const toastStore = useToastStore();
const dialogStore = useDialogStore();
const themeStore = useThemeStore();
const localeStore = useLocaleStore();
const wishlistStore = useWishlistStore();
const realtimeStore = useRealtimeStore();
const pendingCustomQuotesCount = ref(0);
let unsubCakeRealtime = null;

const searchKeyword = ref('');
const accountMenuOpen = ref(false);
const branchMenuOpen = ref(false);
const mobileNavOpen = ref(false);
const mobileShopOpen = ref(false);
const mobileMoreSheetOpen = ref(false);
const sheetDragStartY = ref(null);
const sheetDragOffset = ref(0);
const footerOpenSection = ref(null);
const showBackToTop = ref(false);
const shopDropdownOpen = ref(false);
const businessInfo = ref(null);
const cartBadgePop = ref(false);

// Navigation Button Interactions & Sliding Active Indicator
const headerRef = ref(null);
const desktopNavRef = ref(null);
const shopWrapperRef = ref(null);
const navItemRefs = {
  home: null,
  shop: null,
  about: null,
  branches: null,
  contact: null,
};
const pressedNavKey = ref(null);
let pressedNavTimer = null;
let shopCloseTimer = null;
let branchCloseTimer = null;
let navResizeObserver = null;

const branchDropdownOpen = ref(false);
const branchWrapperRef = ref(null);
const headerSearchOpen = ref(false);
const headerSearchWrapperRef = ref(null);
const headerSearchInputRef = ref(null);
const mobileBranchAccordionOpen = ref(false);

function setNavRef(key, el) {
  navItemRefs[key] = el;
}

const activeNavKey = computed(() => {
  if (route.path === '/about' || route.hash === '#about') return 'about';
  if (route.path === '/branches' || route.hash === '#branches') return 'branches';
  if (route.hash === '#contact' || route.path === '/contact') return 'contact';
  if (route.path.startsWith('/shop')) return 'shop';
  if ((route.path === '/' || route.path === '/home') && !route.hash) return 'home';
  return null;
});

const activeBar = reactive({
  left: 0,
  width: 0,
  opacity: 0,
  animated: false,
});

const activeBarInlineStyle = computed(() => ({
  transform: `translateX(${activeBar.left}px)`,
  width: `${activeBar.width}px`,
  opacity: activeBar.opacity,
  transition: activeBar.animated ? undefined : 'none',
}));

function getOffsetWithinNav(targetEl, navEl) {
  let left = 0;
  let current = targetEl;
  while (current && current !== navEl) {
    left += current.offsetLeft;
    current = current.offsetParent;
  }
  return {
    left: Math.round(left * 100) / 100,
    width: Math.round(targetEl.offsetWidth * 100) / 100,
  };
}

function updateActiveBarPosition({ animate = true } = {}) {
  const navEl = desktopNavRef.value;
  const key = activeNavKey.value;
  const rawTarget = key ? navItemRefs[key] : null;
  const targetEl = rawTarget?.$el ? rawTarget.$el : rawTarget;

  if (!navEl || !targetEl) {
    activeBar.opacity = 0;
    activeBar.animated = false;
    return;
  }

  if (navEl.offsetWidth === 0 || targetEl.offsetWidth === 0) {
    return;
  }

  // Measure static CSS layout box (offsetLeft/offsetWidth) so activeBar is never
  // distorted by scale(0.95) click feedback or translateY hover transforms.
  const { left: nextLeft, width: nextWidth } = getOffsetWithinNav(targetEl, navEl);

  if (!activeBar.opacity || !animate || prefersReducedMotion()) {
    activeBar.animated = false;
    activeBar.left = nextLeft;
    activeBar.width = nextWidth;
    requestAnimationFrame(() => {
      activeBar.opacity = 1;
      requestAnimationFrame(() => {
        activeBar.animated = !prefersReducedMotion();
      });
    });
  } else {
    activeBar.animated = true;
    activeBar.left = nextLeft;
    activeBar.width = nextWidth;
    activeBar.opacity = 1;
  }
}

function triggerNavPress(key) {
  pressedNavKey.value = key;
  clearTimeout(pressedNavTimer);
  pressedNavTimer = setTimeout(() => {
    pressedNavKey.value = null;
  }, 180);
}

function openShopDropdown() {
  clearTimeout(shopCloseTimer);
  shopDropdownOpen.value = true;
}

function scheduleCloseShopDropdown() {
  clearTimeout(shopCloseTimer);
  shopCloseTimer = setTimeout(() => {
    shopDropdownOpen.value = false;
  }, 130);
}

function closeShopDropdownImmediate() {
  clearTimeout(shopCloseTimer);
  shopDropdownOpen.value = false;
}

function openBranchDropdown() {
  clearTimeout(branchCloseTimer);
  branchDropdownOpen.value = true;
}

function scheduleCloseBranchDropdown() {
  clearTimeout(branchCloseTimer);
  branchCloseTimer = setTimeout(() => {
    branchDropdownOpen.value = false;
  }, 130);
}

function closeBranchDropdownImmediate() {
  clearTimeout(branchCloseTimer);
  branchDropdownOpen.value = false;
}

function toggleBranchDropdown() {
  branchDropdownOpen.value = !branchDropdownOpen.value;
}

function selectHeaderBranchOption(branchId) {
  branchStore.setSelectedBranch(branchId);
  closeBranchDropdownImmediate();
  if (branchId === 'all') {
    toastStore.info(localeStore.isAmharic ? 'ሁሉንም ቅርንጫፎች ተመርጠዋል' : 'Browsing products across All Branches');
  } else {
    const b = branchStore.branches.find((br) => br.branch_id === Number(branchId));
    toastStore.info(localeStore.isAmharic ? `${b?.branch_name || ''} ቅርንጫፍ ተመርጧል` : `Switched shopping to ${b?.branch_name || 'selected branch'}`);
  }
}

function toggleHeaderSearch() {
  headerSearchOpen.value = !headerSearchOpen.value;
  if (headerSearchOpen.value) {
    nextTick(() => {
      headerSearchInputRef.value?.focus();
    });
  }
}

function handleHeaderSearch() {
  if (!searchKeyword.value.trim()) return;
  const q = searchKeyword.value.trim();
  headerSearchOpen.value = false;
  router.push(`/shop?q=${encodeURIComponent(q)}`);
}

function handleGlobalPointerDown(event) {
  if (shopDropdownOpen.value && shopWrapperRef.value && !shopWrapperRef.value.contains(event.target)) {
    closeShopDropdownImmediate();
  }
  if (branchDropdownOpen.value && branchWrapperRef.value && !branchWrapperRef.value.contains(event.target)) {
    closeBranchDropdownImmediate();
  }
  if (headerSearchOpen.value && headerSearchWrapperRef.value && !headerSearchWrapperRef.value.contains(event.target)) {
    headerSearchOpen.value = false;
  }
  if (mobileNavOpen.value && headerRef.value && !headerRef.value.contains(event.target)) {
    mobileNavOpen.value = false;
  }
}

function handleGlobalKeyDown(event) {
  if (event.key === 'Escape') {
    closeShopDropdownImmediate();
    closeBranchDropdownImmediate();
    headerSearchOpen.value = false;
    mobileNavOpen.value = false;
    mobileMoreSheetOpen.value = false;
  }
}

const showMobileUtilityStrip = computed(() => {
  return route.path === '/' || route.path === '/home' || route.path === '/shop';
});

const mobileTabKey = computed(() => {
  if (route.path === '/' || route.path === '/home') return 'home';
  if (route.path.startsWith('/shop') || route.path.startsWith('/product')) return 'shop';
  if (route.path.startsWith('/custom-cake')) return 'studio';
  if (route.path.startsWith('/branches')) return 'branches';
  if (['/about', '/contact', '/track-order', '/account', '/login', '/register', '/faq'].some((p) => route.path.startsWith(p))) {
    return 'more';
  }
  return null;
});

function handleMobileCartClick() {
  if (authStore.isAuthenticated && !authStore.isStaff) {
    cartStore.toggleDrawer();
    return;
  }
  if (authStore.isStaff) {
    router.push('/admin/overview');
    return;
  }
  toastStore.info(
    localeStore.isAmharic
      ? 'ቅርጫትዎን ለመመልከት እባክዎ ይግቡ።'
      : 'Please sign in to view your cart.'
  );
  router.push({ path: '/login', query: { redirect: '/cart' } });
}

function handleMobileFilterClick() {
  const q = searchKeyword.value.trim();
  if (q) {
    router.push({ path: '/shop', query: { search: q } });
  } else {
    router.push('/shop');
  }
}

function onSheetTouchStart(event) {
  sheetDragStartY.value = event.touches?.[0]?.clientY ?? null;
  sheetDragOffset.value = 0;
}

function onSheetTouchMove(event) {
  if (sheetDragStartY.value === null) return;
  const delta = (event.touches?.[0]?.clientY ?? sheetDragStartY.value) - sheetDragStartY.value;
  sheetDragOffset.value = delta > 0 ? delta : 0;
}

function onSheetTouchEnd() {
  if (sheetDragOffset.value > 72) {
    mobileMoreSheetOpen.value = false;
  }
  sheetDragStartY.value = null;
  sheetDragOffset.value = 0;
}

watch([activeNavKey, () => localeStore.currentLocale], async () => {
  await nextTick();
  updateActiveBarPosition({ animate: true });
});

function toggleFooterSection(key) {
  footerOpenSection.value = footerOpenSection.value === key ? null : key;
}

function handleWindowScroll() {
  if (typeof window !== 'undefined') {
    showBackToTop.value = window.scrollY > 280;
  }
}

watch(() => route.fullPath, () => {
  mobileNavOpen.value = false;
  mobileShopOpen.value = false;
  mobileMoreSheetOpen.value = false;
  sheetDragStartY.value = null;
  sheetDragOffset.value = 0;
  mobileBranchAccordionOpen.value = false;
  footerOpenSection.value = null;
  accountMenuOpen.value = false;
  closeShopDropdownImmediate();
  closeBranchDropdownImmediate();
  headerSearchOpen.value = false;
});

watch(() => cartStore.totalItems, (newVal, oldVal) => {
  if (newVal > (oldVal || 0)) {
    cartBadgePop.value = true;
    setTimeout(() => {
      cartBadgePop.value = false;
    }, 600);
  }
});

const shouldShowContactAboveFooter = computed(() => {
  // Contact section must appear ONLY on the Home page (and dedicated Contact page via ContactView)
  return route.path === '/' || route.path === '/home' || route.name === 'customer-home';
});

const activeBranchLabel = computed(() => {
  if (!branchStore.selectedBranchId || branchStore.selectedBranchId === 'all') {
    return localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች (ደሴ)' : 'All Branches (Dessie)';
  }
  const b = branchStore.selectedBranch;
  if (!b) {
    return localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች (ደሴ)' : 'All Branches (Dessie)';
  }
  const city = b.city || 'Dessie';
  if (localeStore.isAmharic) {
    const amName = localeStore.tBranch(b.branch_name);
    const amCity = city.toLowerCase() === 'dessie' ? 'ደሴ' : city;
    return `${amName} · ${amCity}`;
  }
  return `${b.branch_name} · ${city}`;
});

const activeBranchLabelShort = computed(() => {
  if (!branchStore.selectedBranchId || branchStore.selectedBranchId === 'all') {
    return localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች' : 'All Branches';
  }
  const b = branchStore.selectedBranch;
  if (!b) return localeStore.isAmharic ? 'ሁሉም ቅርንጫፎች' : 'All Branches';
  return localeStore.isAmharic ? localeStore.tBranch(b.branch_name) : b.branch_name;
});

function selectHeaderBranch(b) {
  branchStore.setSelectedBranch(b.branch_id);
  branchMenuOpen.value = false;
  toastStore.info(`Branch switched to ${b.branch_name}`);
}

async function fetchBusinessInfo() {
  try {
    const res = await api.get('/business-info');
    if (res.data) {
      businessInfo.value = res.data;
    }
  } catch (err) {}
}

async function fetchPendingCakeQuotes() {
  if (!authStore.user || authStore.isStaff) {
    pendingCustomQuotesCount.value = 0;
    return;
  }
  try {
    const res = await api.get('/custom-cakes');
    const list = res.data?.requests || (Array.isArray(res.data) ? res.data : []);
    pendingCustomQuotesCount.value = list.filter((c) => c.status === 'Quoted').length;
  } catch (err) {}
}

onMounted(() => {
  branchStore.fetchBranches();
  fetchBusinessInfo();
  wishlistStore.init();
  fetchPendingCakeQuotes();

  unsubCakeRealtime = realtimeStore.on('cake', (ev) => {
    if (!authStore.user || authStore.isStaff) return;
    if (ev?.user_id && Number(ev.user_id) !== Number(authStore.user.user_id)) return;
    fetchPendingCakeQuotes();
    if (ev?.event_type === 'cake.quoted') {
      toastStore.success(
        localeStore.isAmharic
          ? `ለልዩ ኬክ #${ev.payload?.request_number || ''} የዋጋ ግምት ደርሷል! በመለያዎ ውስጥ ይመልከቱ።`
          : `Official quote ready for #${ev.payload?.request_number || ''} — open Custom Cakes & Quotes to confirm & pay.`
      );
    } else if (ev?.event_type === 'cake.status_updated' && ev.payload?.status === 'Ready') {
      toastStore.success(
        localeStore.isAmharic
          ? `ልዩ ኬክዎ #${ev.payload?.request_number || ''} ተዘጋጅቷል!`
          : `Great news! Custom cake #${ev.payload?.request_number || ''} is ready.`
      );
    }
  });

  if (typeof window !== 'undefined') {
    handleWindowScroll();
    window.addEventListener('scroll', handleWindowScroll, { passive: true });
  }
  if (typeof document !== 'undefined') {
    document.addEventListener('pointerdown', handleGlobalPointerDown);
    document.addEventListener('keydown', handleGlobalKeyDown);
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => updateActiveBarPosition({ animate: false }));
    }
  }

  nextTick(() => {
    updateActiveBarPosition({ animate: false });
    if (typeof ResizeObserver !== 'undefined' && desktopNavRef.value) {
      navResizeObserver = new ResizeObserver(() => updateActiveBarPosition({ animate: false }));
      navResizeObserver.observe(desktopNavRef.value);
    }
  });

  if (window.location.hash) {
    setTimeout(() => {
      const el = document.querySelector(window.location.hash);
      if (el) el.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
    }, 300);
  }
});

onBeforeUnmount(() => {
  if (unsubCakeRealtime) {
    unsubCakeRealtime();
    unsubCakeRealtime = null;
  }
  if (typeof window !== 'undefined') {
    window.removeEventListener('scroll', handleWindowScroll);
  }
  if (typeof document !== 'undefined') {
    document.removeEventListener('pointerdown', handleGlobalPointerDown);
    document.removeEventListener('keydown', handleGlobalKeyDown);
  }
  if (navResizeObserver) {
    navResizeObserver.disconnect();
    navResizeObserver = null;
  }
  clearTimeout(pressedNavTimer);
  clearTimeout(shopCloseTimer);
});

function handleSearch() {
  if (searchKeyword.value.trim()) {
    router.push({ path: '/shop', query: { search: searchKeyword.value.trim() } });
  }
}

function goToSection(sectionId) {
  const targetHash = `#${sectionId}`;
  if (route.path !== '/' && route.path !== '/home') {
    router.push({ path: '/', hash: targetHash });
  } else if (route.hash !== targetHash) {
    router.push({ path: route.path, hash: targetHash });
  } else {
    const el = document.getElementById(sectionId);
    if (el) {
      const top = el.getBoundingClientRect().top + window.scrollY - 84;
      window.scrollTo({
        top: Math.max(0, top),
        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
      });
    }
  }
}

function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: prefersReducedMotion() ? 'auto' : 'smooth',
  });
}

async function handleLogout() {
  const confirmed = await dialogStore.confirm({
    title: localeStore.isAmharic ? 'ከመለያዎ ይውጡ?' : 'Log Out?',
    message: localeStore.isAmharic
      ? 'እርግጠኛ ነዎት ከመለያዎ መውጣት ይፈልጋሉ?'
      : 'Are you sure you want to end your current session and log out?',
    confirmText: localeStore.isAmharic ? 'ውጣ' : 'Log Out',
    cancelText: localeStore.isAmharic ? 'ይቅር' : 'Cancel',
    variant: 'danger',
  });
  if (!confirmed) return;
  cartStore.closeDrawer();
  authStore.logout();
  accountMenuOpen.value = false;
  toastStore.info(localeStore.isAmharic ? 'በተሳካ ሁኔታ ወጥተዋል።' : 'You have been logged out.');
  router.push('/login');
}
</script>
