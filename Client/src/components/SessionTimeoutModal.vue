<template>
  <transition
    enter-active-class="transition ease-out duration-200"
    enter-from-class="opacity-0 scale-95"
    enter-to-class="opacity-100 scale-100"
    leave-active-class="transition ease-in duration-150"
    leave-from-class="opacity-100 scale-100"
    leave-to-class="opacity-0 scale-95"
  >
    <div
      v-if="showWarning"
      class="fixed inset-0 z-[10000] bg-black/65 backdrop-blur-xs flex items-center justify-center p-4 font-sans"
      role="alertdialog"
      aria-modal="true"
      aria-labelledby="session-timeout-title"
    >
      <div class="max-w-sm w-full bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] rounded-3xl shadow-2xl p-6 space-y-5 text-[#29231F] dark:text-[#FAF3EE]">
        <div class="flex items-start gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
            <SvgIcon name="clock" class="w-5 h-5" />
          </div>
          <div class="space-y-1">
            <h3 id="session-timeout-title" class="font-serif font-black text-lg text-[#2A1810] dark:text-[#FAF3EE] leading-snug">
              {{ localeStore.isAmharic ? 'ክፍለ-ጊዜዎ ሊያበቃ ነው' : 'Session Expiring Soon' }}
            </h3>
            <p class="text-xs sm:text-sm text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
              {{ localeStore.isAmharic
                ? `ለረጅም ጊዜ እንቅስቃሴ ስላላደረጉ ለደህንነትዎ ሲባል በ${secondsRemaining} ሰከንድ ውስጥ በራስ-ሰር ይወጣሉ።`
                : `You have been inactive. For your security, you will be automatically logged out in ${secondsRemaining}s.` }}
            </p>
          </div>
        </div>

        <!-- Live Countdown Indicator -->
        <div class="px-4 py-3 rounded-2xl bg-[#FAF7F5] dark:bg-[#2A1810] border border-[#EFE4DC] dark:border-[#382318] flex items-center justify-between">
          <span class="text-xs font-semibold text-[#786B60] dark:text-[#C5B7AF]">
            {{ localeStore.isAmharic ? 'የቀረው ጊዜ' : 'Time remaining' }}
          </span>
          <span class="font-mono text-base font-black text-[#DE1B54]">
            0:{{ String(secondsRemaining).padStart(2, '0') }}
          </span>
        </div>

        <div class="flex items-center gap-2.5">
          <button
            type="button"
            @click="logoutNow"
            class="w-1/3 py-3 min-h-[42px] rounded-xl bg-stone-100 dark:bg-[#2A1810] hover:bg-stone-200 dark:hover:bg-[#382318] text-xs font-bold text-[#55463C] dark:text-[#E8DED8] transition cursor-pointer"
          >
            {{ localeStore.isAmharic ? 'ውጣ' : 'Log Out' }}
          </button>
          <button
            type="button"
            @click="continueSession"
            :disabled="extending"
            class="w-2/3 py-3 min-h-[42px] rounded-xl bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-60 text-white text-xs font-bold uppercase tracking-wider shadow-sm transition cursor-pointer"
          >
            {{ extending
              ? (localeStore.isAmharic ? 'በማደስ ላይ...' : 'Continuing...')
              : (localeStore.isAmharic ? 'ክፍለ-ጊዜውን ቀጥል' : 'Continue Session') }}
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { useInactivityTimeout } from '../composables/useInactivityTimeout';
import { useLocaleStore } from '../stores/locale';

const localeStore = useLocaleStore();
const {
  showWarning,
  secondsRemaining,
  extending,
  continueSession,
  logoutNow,
} = useInactivityTimeout();
</script>

