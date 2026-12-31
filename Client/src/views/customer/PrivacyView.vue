<template>
  <div class="bg-[#FAF7F5] dark:bg-[#150D09] min-h-screen text-[#2A1810] dark:text-[#FAF3EE] font-sans pb-16">
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-b from-[#27160E] via-[#331C12] to-[#27160E] text-white py-14 sm:py-20 border-b border-[#452718]">
      <div class="sweetbakes-container text-center space-y-3">
        <div class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full bg-white/10 text-rose-300 text-xs font-bold tracking-wider uppercase backdrop-blur-xs">
          <SvgIcon name="shield-check" class="w-3.5 h-3.5 text-[#FF4D7D]" />
          <span>{{ localeStore.isAmharic ? 'የውሂብ ጥበቃ' : 'Data Protection & Security' }}</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-serif font-black tracking-tight text-white">
          {{ localeStore.isAmharic ? 'የግላዊነት ፖሊሲ' : 'Privacy Policy' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#C8B8AE] max-w-xl mx-auto">
          {{ localeStore.isAmharic 
            ? 'ከነአን ኬክ እና ዳቦ የእርስዎን የግል መረጃዎች እንዴት እንደሚጠብቅና እንደሚያስተናግድ ሙሉ መረጃ።' 
            : 'How Kenean Cake & Bread protects, respects, and securely handles your personal information across our bakery services in Dessie, Ethiopia.' }}
        </p>
      </div>
    </section>

    <!-- Main Content Container -->
    <div class="sweetbakes-container max-w-4xl pt-10 sm:pt-14 space-y-8">
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl p-6 sm:p-10 border border-[#EBE0D5] dark:border-[#382318] shadow-sm space-y-8 text-sm sm:text-base leading-relaxed text-[#55463C] dark:text-[#D5C7BD]">
        
        <!-- Section 1: Introduction -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>1. {{ localeStore.isAmharic ? 'መግቢያ' : 'Introduction & Commitment' }}</span>
          </h2>
          <p>
            {{ localeStore.isAmharic
              ? 'በከነአን ኬክ እና ዳቦ (ደሴ፣ አማራ ክልል፣ ኢትዮጵያ) የእርስዎ ግላዊነት ቅድሚያ የምንሰጠው ጉዳይ ነው። ይህ ፖሊሲ በመደብራችን፣ በድር ጣቢያችን እና በማድረሻ አገልግሎቶቻችን የምንሰበስባቸውን መረጃዎች እንዴት እንደምንጠቀም ያብራራል።'
              : 'At Kenean Cake & Bread (Dessie, Amhara Region, Ethiopia), we are deeply committed to protecting your privacy. This Privacy Policy outlines our transparent practices regarding the collection, use, and safekeeping of your personal details when you browse our catalog, order freshly baked bread, or commission custom celebration cakes.' }}
          </p>
        </div>

        <!-- Section 2: Information We Collect -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>2. {{ localeStore.isAmharic ? 'የምንሰበስባቸው መረጃዎች' : 'Information We Collect' }}</span>
          </h2>
          <ul class="list-disc pl-5 space-y-1.5">
            <li>
              <strong>{{ localeStore.isAmharic ? 'የመለያ እና የእውቂያ መረጃ፡' : 'Account & Contact Details:' }}</strong>
              {{ localeStore.isAmharic ? 'ስም፣ ስልክ ቁጥር፣ ኢሜይል እና የመረጡት የይለፍ ቃል' : 'Your full name, phone number (used for courier communication), email address, and encrypted password credentials.' }}
            </li>
            <li>
              <strong>{{ localeStore.isAmharic ? 'የማድረሻ አድራሻ፡' : 'Delivery Addresses in Dessie:' }}</strong>
              {{ localeStore.isAmharic ? 'በደሴ ውስጥ የሚገኙ የተመረጡ ሰፈሮች፣ ጎዳናዎች እና የመድረሻ መለያዎች' : 'Street addresses, specific neighborhoods (Piazza, Buabuha, Fuad, Erobit, etc.), and landmark instructions.' }}
            </li>
            <li>
              <strong>{{ localeStore.isAmharic ? 'የትዕዛዝ ታሪክ እና ምርጫዎች፡' : 'Order History & Preferences:' }}</strong>
              {{ localeStore.isAmharic ? 'ያዘዟቸው ኬኮች፣ የጾም/የፍስክ ምርጫዎች እና የክፍያ ማረጋገጫዎች' : 'Purchased items, dietary filters (Yetsom/Non-Yetsom), custom cake briefs, and digital transaction receipts.' }}
            </li>
          </ul>
        </div>

        <!-- Section 3: Payment Privacy -->
        <div class="space-y-3">
          <h2 class="text-xl sm:text-2xl font-serif font-black text-[#2A1810] dark:text-white flex items-center space-x-2.5">
            <span class="w-2 h-6 bg-[#DE1B54] rounded-full inline-block"></span>
            <span>3. {{ localeStore.isAmharic ? 'የክፍያ ደህንነት እና ማረጋገጫ' : 'Payment Security & Banking Proof' }}</span>
          </h2>
          <p>
            {{ localeStore.isAmharic
              ? 'በቴሌብር (Telebirr) ወይም በኢትዮጵያ ንግድ ባንክ (CBE) የሚደረጉ ክፍያዎች የሚረጋገጡት በባንኩ ህጋዊ የግብይት ቁጥር ወይም በደረሰኝ ቅጂ ብቻ ነው። የባንክ ሚስጥራዊ ቁጥሮች ወይም ፒን በስርዓታችን ፈጽሞ አይቀመጡም።'
              : 'Payments processed via Telebirr or Commercial Bank of Ethiopia (CBE) are verified through legitimate transaction reference codes or customer-uploaded receipts. We never collect or store sensitive banking PINs or credentials.' }}
          </p>
        </div>

        <!-- Section 4: Contact Us for Privacy Concerns -->
        <div class="pt-6 border-t border-[#EBE0D5] dark:border-[#382318] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <div class="font-bold text-[#2A1810] dark:text-white">{{ localeStore.isAmharic ? 'ጥያቄዎች ወይም አስተያየቶች አሉዎት?' : 'Questions About Your Data?' }}</div>
            <div class="text-xs text-[#827165] dark:text-[#A8988E]">{{ localeStore.isAmharic ? 'የእኛ የደንበኞች ድጋፍ ቡድን ሁልጊዜ ዝግጁ ነው።' : 'Our Dessie team is available every day to assist you.' }}</div>
          </div>
          <router-link
            to="/contact"
            class="px-5 py-2.5 rounded-xl bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold text-xs shadow-xs transition active:scale-95"
          >
            {{ localeStore.isAmharic ? 'ያግኙን' : 'Contact Support' }} &rarr;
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
