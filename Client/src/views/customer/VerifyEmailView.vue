<template>
  <div class="min-h-[75vh] flex items-center justify-center py-10 px-4 font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE]">
    <div class="max-w-md w-full bg-white dark:bg-[#1E120B] rounded-3xl border border-gray-200 dark:border-[#382318] shadow-lg p-6 sm:p-8 space-y-6">
      <!-- Brand Header -->
      <div class="text-center space-y-2">
        <div class="relative w-16 h-16 rounded-full bg-[#FAF5EE] dark:bg-[#2B1B14] p-0.5 border border-[#DEBE92] dark:border-[#5C3B28] shadow-md flex items-center justify-center mx-auto">
          <img src="/images/kenean-logo.png" alt="Kenean Cake & Bread" class="w-full h-full object-contain rounded-full" />
        </div>
        <h1 class="text-2xl font-serif font-black text-[#2A1810] dark:text-[#FAF3EE]">
          {{ localeStore.isAmharic ? 'ኢሜይልዎን ያረጋግጡ' : 'Verify Your Email' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
          {{ isAlreadyVerified
            ? (localeStore.isAmharic ? 'ኢሜይል አድራሻዎ ቀድሞውኑ ተረጋግጧል።' : 'Your email address is verified and secured.')
            : (localeStore.isAmharic
              ? 'ወደ ኢሜይልዎ የተላከውን ባለ 6-አሃዝ የማረጋገጫ ኮድ ያስገቡ። ኮዱ ለ10 ደቂቃ ያገለግላል።'
              : 'Enter the 6-digit OTP code sent to your email address. The code expires in 10 minutes.') }}
        </p>
      </div>

      <!-- Verified State -->
      <div v-if="isAlreadyVerified || verifiedSuccess" class="space-y-4 text-center">
        <div class="p-4 rounded-2xl bg-[#F2F7F4] dark:bg-emerald-950/40 border border-[#C8DFD2] dark:border-emerald-800/60 text-sm text-[#2E7D32] dark:text-emerald-300 font-semibold flex flex-col items-center gap-2">
          <div class="w-10 h-10 rounded-full bg-[#387A54] text-white flex items-center justify-center">
            <SvgIcon name="check" class="w-5 h-5" />
          </div>
          <span>{{ successMessage || (localeStore.isAmharic ? 'ኢሜይልዎ በተሳካ ሁኔታ ተረጋግጧል!' : 'Email verified successfully!') }}</span>
        </div>

        <router-link
          :to="continuePath"
          class="w-full inline-flex items-center justify-center py-3.5 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-md transition"
        >
          {{ authStore.isAuthenticated
            ? (localeStore.isAmharic ? 'ወደ መለያዬ ሂድ' : 'Continue to My Account')
            : (localeStore.isAmharic ? 'ወደ መግቢያ ሂድ' : 'Go to Sign In') }}
        </router-link>
      </div>

      <!-- Active OTP Verification Form -->
      <form v-else @submit.prevent="handleVerify" class="space-y-5">
        <!-- Email Display / Input -->
        <div v-if="!lockedEmail">
          <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE] mb-1.5">
            {{ localeStore.t('email_label') }}
          </label>
          <input
            v-model="targetEmail"
            type="email"
            required
            placeholder="you@gmail.com"
            class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 text-sm text-[#29231F] dark:text-[#FAF3EE] focus:outline-none"
          />
        </div>
        <div
          v-else
          class="px-4 py-2.5 rounded-2xl bg-[#FAF7F5] dark:bg-[#2A1810] border border-[#E6DED3] dark:border-[#382318] flex items-center justify-between text-xs sm:text-sm"
        >
          <span class="text-[#786B60] dark:text-[#C5B7AF]">{{ localeStore.isAmharic ? 'ኢሜይል:' : 'Sending to:' }}</span>
          <span class="font-bold text-[#2A1810] dark:text-[#FAF3EE] truncate ml-2">{{ lockedEmail }}</span>
        </div>

        <!-- Alerts -->
        <div v-if="errorMessage" class="p-3 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-2xl text-xs text-[#B84B42] dark:text-rose-300 font-semibold flex items-center gap-2">
          <SvgIcon name="alert-triangle" class="w-4 h-4 text-rose-500 shrink-0" />
          <span>{{ errorMessage }}</span>
        </div>
        <div v-if="infoMessage" class="p-3 bg-[#F2F7F4] dark:bg-emerald-950/40 border border-[#C8DFD2] dark:border-emerald-800/60 rounded-2xl text-xs text-[#387A54] dark:text-emerald-300 font-semibold flex items-center gap-2">
          <SvgIcon name="mail" class="w-4 h-4 text-emerald-600 shrink-0" />
          <span>{{ infoMessage }}</span>
        </div>

        <!-- 6-Digit OTP Input -->
        <div class="space-y-2 text-center">
          <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE]">
            {{ localeStore.isAmharic ? 'ባለ 6-አሃዝ የማረጋገጫ ኮድ' : '6-Digit Verification Code' }}
          </label>
          <OtpCodeInput
            v-model="otp"
            :disabled="verifying"
            :hasError="Boolean(errorMessage)"
            autofocus
          />
        </div>

        <button
          type="submit"
          :disabled="verifying || otp.length !== 6"
          class="w-full py-3.5 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-md transition active:scale-98 cursor-pointer"
        >
          {{ verifying ? (localeStore.isAmharic ? 'በማረጋገጥ ላይ...' : 'Verifying...') : (localeStore.isAmharic ? 'ኢሜይል አረጋግጥ' : 'Verify Email') }}
        </button>

        <!-- Resend with Cooldown -->
        <div class="pt-2 border-t border-gray-100 dark:border-[#382318] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
          <button
            type="button"
            @click="handleResend"
            :disabled="sending || cooldown > 0"
            class="font-bold transition cursor-pointer disabled:cursor-not-allowed"
            :class="cooldown > 0 ? 'text-[#8C7A6F] dark:text-[#AFA39B]' : 'text-[#DE1B54] hover:underline'"
          >
            <template v-if="sending">
              {{ localeStore.isAmharic ? 'በመላክ ላይ...' : 'Sending code...' }}
            </template>
            <template v-else-if="cooldown > 0">
              {{ localeStore.isAmharic ? `እንደገና ለመላክ ${cooldown} ሰከንድ ይጠብቁ` : `Resend OTP in ${cooldown}s` }}
            </template>
            <template v-else>
              {{ codeAlreadySent
                ? (localeStore.isAmharic ? 'ኮድ እንደገና ላክ' : 'Resend OTP Code')
                : (localeStore.isAmharic ? 'የማረጋገጫ ኮድ ላክ' : 'Send Verification Code') }}
            </template>
          </button>

          <router-link
            :to="continuePath"
            class="text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] font-semibold"
          >
            {{ authStore.isAuthenticated
              ? (localeStore.isAmharic ? 'በኋላ አረጋግጥ' : 'Verify later')
              : (localeStore.isAmharic ? 'ወደ መግቢያ ተመለስ' : 'Back to Sign In') }}
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import { useLocaleStore } from '../../stores/locale';
import OtpCodeInput from '../../components/OtpCodeInput.vue';
import api from '../../api';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const toastStore = useToastStore();
const localeStore = useLocaleStore();

const otp = ref('');
const targetEmail = ref(route.query?.email ? String(route.query.email) : '');
const verifying = ref(false);
const sending = ref(false);
const verifiedSuccess = ref(false);
const successMessage = ref('');
const errorMessage = ref('');
const infoMessage = ref('');
const cooldown = ref(0);
const codeAlreadySent = ref(route.query?.sent === '1');
let timerId = null;

const lockedEmail = computed(() => authStore.user?.email || (route.query?.email ? String(route.query.email) : ''));
const effectiveEmail = computed(() => (lockedEmail.value || targetEmail.value || '').trim());
const isAlreadyVerified = computed(() => Boolean(authStore.user?.email_verified_at));
const continuePath = computed(() => {
  if (route.query?.redirect) return String(route.query.redirect);
  return authStore.isAuthenticated ? '/account' : '/login';
});

function startCooldown(seconds = 60) {
  if (timerId) clearInterval(timerId);
  cooldown.value = Math.max(0, Number(seconds) || 0);
  if (cooldown.value <= 0) return;
  timerId = setInterval(() => {
    if (cooldown.value > 0) {
      cooldown.value -= 1;
    } else {
      clearInterval(timerId);
      timerId = null;
    }
  }, 1000);
}

onMounted(() => {
  if (route.query?.sent === '1' && !isAlreadyVerified.value) {
    infoMessage.value = localeStore.isAmharic
      ? 'ባለ 6-አሃዝ ኮድ ወደ ኢሜይልዎ ተልኳል። እባክዎ ገቢ መልዕክትዎን ያረጋግጡ።'
      : 'We sent a 6-digit verification code to your inbox.';
    startCooldown(60);
  }
});

onBeforeUnmount(() => {
  if (timerId) clearInterval(timerId);
});

async function handleVerify() {
  errorMessage.value = '';
  if (otp.value.length !== 6) {
    errorMessage.value = localeStore.isAmharic ? 'እባክዎ ባለ 6-አሃዝ ኮድ ያስገቡ።' : 'Please enter the full 6-digit code.';
    return;
  }

  verifying.value = true;
  try {
    const payload = { code: otp.value };
    if (effectiveEmail.value) payload.email = effectiveEmail.value;

    const res = await api.post('/auth/verify-email', payload);
    if (res.data?.user && authStore.isAuthenticated) {
      authStore.user = res.data.user;
      localStorage.setItem('user', JSON.stringify(res.data.user));
    }

    verifiedSuccess.value = true;
    successMessage.value = res.data?.message || 'Email verified successfully!';
    toastStore.success(successMessage.value);

    setTimeout(() => {
      if (route.path === '/verify-email') {
        router.push(continuePath.value);
      }
    }, 1300);
  } catch (err) {
    const msg = err.response?.data?.message || 'Invalid or expired verification code.';
    errorMessage.value = msg;
    toastStore.error(msg);
  } finally {
    verifying.value = false;
  }
}

async function handleResend() {
  errorMessage.value = '';
  infoMessage.value = '';
  if (!effectiveEmail.value) {
    errorMessage.value = localeStore.isAmharic ? 'እባክዎ የኢሜይል አድራሻ ያስገቡ።' : 'Please enter your registered email address.';
    return;
  }

  sending.value = true;
  try {
    const res = await api.post('/auth/send-verification-code', {
      email: effectiveEmail.value,
    });
    if (res.data?.already_verified) {
      verifiedSuccess.value = true;
      successMessage.value = res.data.message;
      return;
    }
    codeAlreadySent.value = true;
    infoMessage.value = res.data?.message || 'A new 6-digit verification code has been sent to your email.';
    toastStore.success('Verification code sent!');
    startCooldown(res.data?.cooldown_seconds || 60);
  } catch (err) {
    const retryAfter = err.response?.data?.retry_after;
    if (retryAfter) {
      startCooldown(retryAfter);
    }
    errorMessage.value = err.response?.data?.message || 'Unable to send verification code. Please try again.';
  } finally {
    sending.value = false;
  }
}
</script>
