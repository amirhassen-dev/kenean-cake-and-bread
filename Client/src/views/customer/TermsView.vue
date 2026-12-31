<template>
  <div class="bg-[#FAF7F5] dark:bg-[#150D09] min-h-screen text-[#2A1810] dark:text-[#FAF3EE] font-sans pb-16">
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#27160E] via-[#331C12] to-[#27160E] text-white py-14 sm:py-20 border-b border-[#452718]">
      <div class="sweetbakes-container text-center space-y-3">
        <div class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full bg-white/10 text-rose-300 text-xs font-bold tracking-wider uppercase backdrop-blur-xs">
          <SvgIcon name="file-text" class="w-3.5 h-3.5 text-[#FF4D7D]" />
          <span>{{ localeStore.isAmharic ? 'የአገልግሎት ውል' : 'Terms & Conditions' }}</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-serif font-black tracking-tight text-white">
          {{ localeStore.isAmharic ? 'የአገልግሎት ውሎች' : 'Terms of Service' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#C8B8AE] max-w-xl mx-auto">
          {{ localeStore.isAmharic 
            ? 'ከከነአን ኬክ እና ዳቦ ጋር ያለዎትን የትዕዛዝ፣ የመረከቢያ እና የክፍያ ውሎች የሚመለከቱ ህጋዊ መመሪያዎች።' 
            : 'Standard terms governing your bakery orders, custom cake commissions, and delivery services across Dessie, Ethiopia.' }}
        </p>
      </div>
    </section>

    <!-- Main Content Container -->
    <div class="sweetbakes-container max-w-4xl pt-10 sm:pt-14 space-y-8">
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl p-6 sm:p-10 border border-[#EBE0D5] dark:border-[#382318] shadow-sm space-y-8 text-sm sm:text-base leading-relaxed text-[#55463C] dark:text-[#D5C7BD]">
        
        <!-- Section 1: Ordering & Perishable Freshness -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>1. {{ localeStore.isAmharic ? 'የትኩስ ምርቶች ትዕዛዝ እና አዘጋጅነት' : 'Bakery Freshness & Ordering' }}</span>
          </h2>
          <p>
            {{ localeStore.isAmharic
              ? 'ሁሉም ዳቦዎች፣ ኬኮች እና ፔስትሪዎች በየዕለቱ ትኩስ ሆነው በቅርንጫፎቻችን ይጋገራሉ። ትዕዛዝዎ ከተረጋገጠ በኋላ ወዲያውኑ መዘጋጀት ይጀምራል።'
              : 'All breads, cakes, and pastries are freshly baked daily at our Dessie branches. To ensure optimal freshness and safety, orders begin kitchen preparation immediately upon confirmation.' }}
          </p>
        </div>

        <!-- Section 2: Fulfillment (Delivery & Pickup) -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>2. {{ localeStore.isAmharic ? 'ማድረሻ እና ከመደብር መውሰድ (Fulfillment)' : 'Fulfillment: Delivery & Branch Pickup' }}</span>
          </h2>
          <ul class="list-disc pl-5 space-y-1.5">
            <li>
              <strong>{{ localeStore.isAmharic ? 'ከመደብር መውሰድ (Pickup):' : 'Branch Counter Pickup:' }}</strong>
              {{ localeStore.isAmharic ? 'ያዘዙትን ምርት በተመረጠው ቅርንጫፍ (ፒያሳ፣ ቧቡሃ፣ ፉአድ፣ ወይም ኤሮቢት) ካውንተር ያለምንም ተጨማሪ ክፍያ መውሰድ ይችላሉ።' : 'Orders designated for pickup can be collected directly at your selected branch counter (Piazza, Buabuha, Fuad, Erobit) free of charge.' }}
            </li>
            <li>
              <strong>{{ localeStore.isAmharic ? 'እስከ ደጃፍ ማድረሻ (Delivery):' : 'Doorstep Delivery:' }}</strong>
              {{ localeStore.isAmharic ? 'በደሴ ውስጥ በተወሰኑ የማድረሻ ዞኖች መሰረት በተመረጠው ሰዓት በፍጥነት ይደርሳል። ትክክለኛ ስልክ ቁጥር ማስቀመጥ አስፈላጊ ነው።' : 'Delivery services operate within designated Dessie coverage zones. Customers must provide a valid phone number for courier coordination.' }}
            </li>
          </ul>
        </div>

        <!-- Section 3: Custom Cake Commissions -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>3. {{ localeStore.isAmharic ? 'የልዩ ኬኮች ስምምነት' : 'Custom Cake Studio Commissions' }}</span>
          </h2>
          <p>
            {{ localeStore.isAmharic
              ? 'ለሠርግ፣ ለልደት ወይም ለምረቃ የሚታዘዙ ልዩ ኬኮች የንድፍ ዝርዝር፣ ጣዕም እና የቀን ቀጠሮ በባለሙያዎቻችን ተገምግሞ ዋጋ ይወሰናል።'
              : 'Bespoke custom celebration cakes (weddings, anniversaries, graduations) require a minimum advance notice and are baked precisely according to agreed specifications.' }}
          </p>
        </div>

        <!-- Section 4: Payments -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>4. {{ localeStore.isAmharic ? 'የክፍያ አማራጮች' : 'Payment Methods' }}</span>
          </h2>
          <p>
            {{ localeStore.isAmharic
              ? 'ክፍያዎች በቴሌብር (Telebirr)፣ በኢትዮጵያ ንግድ ባንክ (CBE) የሂሳብ ዝውውር ወይም ትዕዛዙ ሲደርስ በጥሬ ገንዘብ (Cash on Delivery/Pickup) መፈጸም ይችላሉ።'
              : 'We accept payments via Telebirr, CBE Direct Bank Transfer, or Cash on Delivery/Pickup at verified branch counters.' }}
          </p>
        </div>

        <!-- Contact CTA -->
        <div class="pt-6 border-t border-[#EBE0D5] dark:border-[#382318] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <div class="font-bold text-[#2A1810] dark:text-white">{{ localeStore.isAmharic ? 'ጥያቄ አለዎት?' : 'Need Clarification?' }}</div>
            <div class="text-xs text-[#827165] dark:text-[#A8988E]">{{ localeStore.isAmharic ? 'ስለ አገልግሎቶቻችን ማንኛውንም ጥያቄ ለመመለስ ዝግጁ ነን።' : 'Reach out to our customer care team at any time.' }}</div>
          </div>
          <router-link
            to="/shop"
            class="px-5 py-2.5 rounded-xl bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold text-xs shadow-xs transition active:scale-95"
          >
            {{ localeStore.isAmharic ? 'ወደ መደብር ሂድ' : 'Browse Bakery Shop' }} &rarr;
          </router-link>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { useLocaleStore } from '../../stores/locale';

const localeStore = useLocaleStore();
</script>
