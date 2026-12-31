<template>
  <div class="min-h-[75vh] flex items-center justify-center py-12 font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE]">
    <div class="sweetbakes-container flex items-center justify-center">
      <div class="max-w-md w-full bg-white dark:bg-[#1E120B] rounded-3xl border border-gray-200 dark:border-[#382318] shadow-lg p-6 sm:p-10 space-y-6">
        <!-- Header -->
        <div class="text-center space-y-2">
          <div class="relative w-16 h-16 rounded-full bg-[#FAF5EE] dark:bg-[#2B1B14] p-0.5 border border-[#DEBE92] dark:border-[#5C3B28] shadow-md flex items-center justify-center mx-auto">
            <img src="/images/kenean-logo.png" alt="Kenean Cake & Bread" class="w-full h-full object-contain rounded-full" />
          </div>
          <h2 class="text-2xl sm:text-3xl font-serif font-black text-[#2A1810] dark:text-[#FAF3EE]">
            {{ localeStore.t('welcome_back') }}
          </h2>
          <p class="text-xs text-[#6E5D53] dark:text-[#C5B7AF]">
            {{ localeStore.t('login_header_desc') }}
          </p>
        </div>

        <!-- Error / Success Alert -->
        <div v-if="errorMessage" class="p-3 bg-[#FAF0F0] dark:bg-rose-950/40 border border-[#E8C4C4] dark:border-rose-900/60 rounded-2xl text-xs text-[#B84B42] font-semibold flex items-center space-x-2">
          <SvgIcon name="alert-triangle" class="w-4 h-4 text-rose-500 shrink-0" />
          <span>{{ errorMessage }}</span>
        </div>

        <div v-if="successMessage" class="p-3 bg-[#F2F7F4] dark:bg-emerald-950/40 border border-[#C8DFD2] dark:border-emerald-800/60 rounded-2xl text-xs text-[#387A54] dark:text-emerald-300 font-semibold flex items-center space-x-2">
          <SvgIcon name="check" class="w-4 h-4 text-emerald-500 shrink-0" />
          <span>{{ successMessage }}</span>
        </div>

        <!-- Login Form -->
        <form @submit.prevent="handleLogin" class="space-y-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE] mb-1.5">
              {{ localeStore.t('email_label') }}
            </label>
            <input
              v-model="email"
              type="email"
              placeholder="you@example.com"
              class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl px-4 py-2.5 text-xs text-[#29231F] dark:text-[#FAF3EE] focus:outline-none transition min-h-[40px]"
              required
            />
          </div>

          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE]">
                {{ localeStore.t('password_label') }}
              </label>
              <button
                type="button"
                @click="openForgotModal"
                class="text-[11px] text-[#DE1B54] hover:underline font-semibold cursor-pointer"
              >
                {{ localeStore.t('forgot_password_link') }}
              </button>
            </div>
            <div class="relative">
              <input
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="••••••••"
                class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] rounded-xl px-4 py-2.5 text-xs text-[#29231F] dark:text-[#FAF3EE] focus:outline-none transition min-h-[40px]"
                required
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute right-3 top-2.5 text-[#786B60] dark:text-[#C5B7AF] hover:text-[#2A1810] text-xs cursor-pointer"
              >
                {{ showPassword ? (localeStore.isAmharic ? 'ደብቅ' : 'Hide') : (localeStore.isAmharic ? 'አሳይ' : 'Show') }}
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between pt-1">
            <label class="flex items-center text-xs text-[#786B60] dark:text-[#C5B7AF] cursor-pointer">
              <input
                type="checkbox"
                v-model="rememberMe"
                class="rounded text-[#DE1B54] focus:ring-[#DE1B54]"
              />
              <span class="ml-2">{{ localeStore.t('remember_me') }}</span>
            </label>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full py-3.5 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-md hover:shadow-lg transition active:scale-98 cursor-pointer"
          >
            {{ loading ? localeStore.t('signing_in_btn') : localeStore.t('sign_in_sweetbakes') }}
          </button>
        </form>

        <!-- Register Link -->
        <div class="text-center text-xs text-[#786B60] dark:text-[#C5B7AF] pt-2 border-t border-gray-100 dark:border-[#382318]">
          {{ localeStore.t('dont_have_account') }}
          <router-link :to="{ path: '/register', query: route.query }" class="font-bold text-[#DE1B54] hover:underline ml-1">
            {{ localeStore.t('create_account') }}
          </router-link>
        </div>
      </div>
    </div>

    <!-- Forgot Password Modal (Complete 3-Step OTP Verification & Password Reset) -->
    <div
      v-if="showForgotModal"
      class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
    >
      <div class="bg-white dark:bg-[#1E120B] rounded-3xl max-w-md w-full p-6 sm:p-7 space-y-5 border border-gray-200 dark:border-[#382318] shadow-2xl my-auto max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-[#382318]">
          <div>
            <h3 class="font-serif font-bold text-lg text-[#2A1810] dark:text-[#FAF3EE]">
              {{ forgotStep === 1
                ? localeStore.t('pwd_recovery_title')
                : (forgotStep === 2
                  ? (localeStore.isAmharic ? 'የOTP ኮድ ማረጋገጫ' : 'Verify Reset OTP')
                  : (localeStore.isAmharic ? 'አዲስ የይለፍ ቃል ይፍጠሩ' : 'Create New Password')) }}
            </h3>
          </div>
          <button @click="closeForgotModal" class="w-8 h-8 rounded-full hover:bg-stone-100 dark:hover:bg-[#2A1810] flex items-center justify-center text-sm text-[#786B60] dark:text-[#C5B7AF] hover:text-[#2A1810] cursor-pointer">
            <SvgIcon name="x" class="w-4 h-4" />
          </button>
        </div>

        <!-- 3-Step Progress Stepper -->
        <div class="flex items-center justify-between text-[11px] sm:text-xs font-semibold gap-1">
          <div class="flex items-center gap-1.5 min-w-0">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs shrink-0" :class="forgotStep === 1 ? 'bg-[#DE1B54] text-white' : 'bg-[#387A54] text-white'">
              <template v-if="forgotStep === 1">1</template><SvgIcon v-else name="check" class="w-3.5 h-3.5 text-white" />
            </span>
            <span class="truncate" :class="forgotStep === 1 ? 'text-[#DE1B54] font-bold' : 'text-[#387A54]'">
              {{ localeStore.isAmharic ? 'ኢሜይል' : 'Email' }}
            </span>
          </div>
          <span class="text-stone-300 dark:text-stone-600 shrink-0">&rarr;</span>
          <div class="flex items-center gap-1.5 min-w-0">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs shrink-0" :class="forgotStep === 2 ? 'bg-[#DE1B54] text-white' : (forgotStep > 2 ? 'bg-[#387A54] text-white' : 'bg-stone-100 dark:bg-[#2A1810] text-stone-500')">
              <template v-if="forgotStep <= 2">2</template><SvgIcon v-else name="check" class="w-3.5 h-3.5 text-white" />
            </span>
            <span class="truncate" :class="forgotStep === 2 ? 'text-[#DE1B54] font-bold' : (forgotStep > 2 ? 'text-[#387A54]' : 'text-stone-500')">
              {{ localeStore.isAmharic ? 'OTP ኮድ' : 'Verify OTP' }}
            </span>
          </div>
          <span class="text-stone-300 dark:text-stone-600 shrink-0">&rarr;</span>
          <div class="flex items-center gap-1.5 min-w-0">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs shrink-0" :class="forgotStep === 3 ? 'bg-[#DE1B54] text-white' : 'bg-stone-100 dark:bg-[#2A1810] text-stone-500'">
              3
            </span>
            <span class="truncate" :class="forgotStep === 3 ? 'text-[#DE1B54] font-bold' : 'text-stone-500'">
              {{ localeStore.isAmharic ? 'አዲስ የይለፍ ቃል' : 'Password' }}
            </span>
          </div>
        </div>

        <p class="text-xs text-[#6E5D53] dark:text-[#C5B7AF] leading-relaxed">
          <template v-if="forgotStep === 1">
            {{ localeStore.t('pwd_recovery_desc') }}
          </template>
          <template v-else-if="forgotStep === 2">
            {{ localeStore.isAmharic
              ? `ወደ ${forgotEmail} የተላከውን ባለ 6-አሃዝ OTP ኮድ ያስገቡ። ኮዱ ለ10 ደቂቃ ያገለግላል።`
              : `Enter the 6-digit OTP code sent to ${forgotEmail}. This code expires in 10 minutes.` }}
          </template>
          <template v-else>
            {{ localeStore.isAmharic
              ? 'ኮድዎ ተረጋግጧል። እባክዎ አዲሱን የይለፍ ቃልዎን ይፍጠሩና ያረጋግጡ።'
              : 'Your OTP is verified. Create and confirm a strong new password for your account.' }}
          </template>
        </p>

        <!-- Feedback Banner -->
        <div
          v-if="forgotMessage"
          class="p-3 rounded-2xl text-xs font-semibold flex items-start gap-2"
          :class="forgotError
            ? 'bg-[#FAF0F0] dark:bg-rose-950/40 text-[#B84B42] dark:text-rose-300 border border-[#E8C4C4] dark:border-rose-900/60'
            : 'bg-[#F2F7F4] dark:bg-emerald-950/40 text-[#387A54] dark:text-emerald-300 border border-[#C8DFD2] dark:border-emerald-800/60'"
        >
          <SvgIcon :name="forgotError ? 'alert-triangle' : 'check'" class="w-4 h-4 shrink-0 mt-0.5" />
          <span>{{ forgotMessage }}</span>
        </div>

        <!-- STEP 1 FORM: Enter Registered Email -->
        <form v-if="forgotStep === 1" @submit.prevent="handleForgotPassword" class="space-y-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE] mb-1.5">
              {{ localeStore.t('email_label') }}
            </label>
            <input
              v-model="forgotEmail"
              type="email"
              required
              placeholder="you@gmail.com"
              class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 text-sm text-[#2A1810] dark:text-[#FAF3EE] focus:outline-none min-h-[42px]"
            />
          </div>

          <button
            type="submit"
            :disabled="forgotLoading || !forgotEmail.trim()"
            class="w-full py-3 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-sm transition cursor-pointer"
          >
            {{ forgotLoading
              ? (localeStore.isAmharic ? 'ኮድ በመላክ ላይ...' : 'Sending OTP...')
              : (localeStore.isAmharic ? 'የOTP ኮድ ላክ' : 'Send Reset OTP') }}
          </button>
        </form>

        <!-- STEP 2 FORM: Enter Received 6-Digit OTP -->
        <form v-else-if="forgotStep === 2" @submit.prevent="handleVerifyResetOtp" class="space-y-4">
          <div class="space-y-2 text-center">
            <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'ባለ 6-አሃዝ OTP ኮድ' : '6-Digit Verification OTP' }}
            </label>
            <OtpCodeInput
              v-model="resetOtp"
              :disabled="forgotLoading"
              :hasError="forgotError"
              autofocus
            />
          </div>

          <div class="flex items-center justify-between text-xs pt-1">
            <button
              type="button"
              @click="resendForgotOtp"
              :disabled="forgotLoading || forgotCooldown > 0"
              class="font-bold cursor-pointer disabled:cursor-not-allowed"
              :class="forgotCooldown > 0 ? 'text-[#8C7A6F] dark:text-[#AFA39B]' : 'text-[#DE1B54] hover:underline'"
            >
              {{ forgotCooldown > 0
                ? (localeStore.isAmharic ? `እንደገና ለመላክ ${forgotCooldown}ሰ` : `Resend OTP in ${forgotCooldown}s`)
                : (localeStore.isAmharic ? 'ኮድ እንደገና ላክ' : 'Resend OTP Code') }}
            </button>

            <button
              type="button"
              @click="goToForgotStep1"
              class="text-[#786B60] dark:text-[#C5B7AF] hover:text-[#DE1B54] font-semibold cursor-pointer"
            >
              {{ localeStore.isAmharic ? 'ኢሜይል ቀይር' : 'Change Email' }}
            </button>
          </div>

          <button
            type="submit"
            :disabled="forgotLoading || resetOtp.length !== 6"
            class="w-full py-3 min-h-[44px] bg-[#DE1B54] hover:bg-[#C51345] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-sm transition cursor-pointer"
          >
            {{ forgotLoading
              ? (localeStore.isAmharic ? 'በማረጋገጥ ላይ...' : 'Verifying OTP...')
              : (localeStore.isAmharic ? 'OTP አረጋግጥ' : 'Verify OTP') }}
          </button>
        </form>

        <!-- STEP 3 FORM: Create & Confirm New Password -->
        <form v-else @submit.prevent="handleResetPassword" class="space-y-3.5">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE] mb-1">
              {{ localeStore.isAmharic ? 'አዲስ የይለፍ ቃል' : 'New Password' }}
            </label>
            <div class="relative">
              <input
                v-model="resetPasswordVal"
                :type="showResetPass ? 'text' : 'password'"
                required
                minlength="6"
                placeholder="••••••••"
                class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 pr-14 text-sm text-[#2A1810] dark:text-[#FAF3EE] focus:outline-none min-h-[42px]"
              />
              <button
                type="button"
                @click="showResetPass = !showResetPass"
                class="absolute right-3 top-2.5 text-[#786B60] dark:text-[#C5B7AF] hover:text-[#2A1810] text-xs cursor-pointer"
              >
                {{ showResetPass ? (localeStore.isAmharic ? 'ደብቅ' : 'Hide') : (localeStore.isAmharic ? 'አሳይ' : 'Show') }}
              </button>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-[#2A1810] dark:text-[#FAF3EE] mb-1">
              {{ localeStore.isAmharic ? 'የይለፍ ቃል ማረጋገጫ' : 'Confirm New Password' }}
            </label>
            <div class="relative">
              <input
                v-model="resetPasswordConfirmVal"
                :type="showResetConfirmPass ? 'text' : 'password'"
                required
                minlength="6"
                placeholder="••••••••"
                class="w-full bg-[#FAF7F5] dark:bg-[#2A1810] border border-gray-200 dark:border-[#382318] focus:border-[#DE1B54] rounded-xl px-4 py-2.5 pr-14 text-sm text-[#2A1810] dark:text-[#FAF3EE] focus:outline-none min-h-[42px]"
              />
              <button
                type="button"
                @click="showResetConfirmPass = !showResetConfirmPass"
                class="absolute right-3 top-2.5 text-[#786B60] dark:text-[#C5B7AF] hover:text-[#2A1810] text-xs cursor-pointer"
              >
                {{ showResetConfirmPass ? (localeStore.isAmharic ? 'ደብቅ' : 'Hide') : (localeStore.isAmharic ? 'አሳይ' : 'Show') }}
              </button>
            </div>
            <div v-if="resetPasswordConfirmVal && resetPasswordVal !== resetPasswordConfirmVal" class="text-[11px] font-semibold text-rose-600 mt-1">
              {{ localeStore.isAmharic ? 'የይለፍ ቃሎቹ አይመሳሰሉም።' : 'Passwords do not match.' }}
            </div>
          </div>

          <button
            type="submit"
            :disabled="forgotLoading || !resetPasswordVal || resetPasswordVal.length < 6 || resetPasswordVal !== resetPasswordConfirmVal"
            class="w-full py-3 min-h-[44px] bg-[#387A54] hover:bg-[#2D6344] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-sm transition cursor-pointer"
          >
            {{ forgotLoading
              ? (localeStore.isAmharic ? 'በማስቀመጥ ላይ...' : 'Updating Password...')
              : (localeStore.isAmharic ? 'የይለፍ ቃል አድስ' : 'Save New Password') }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onBeforeUnmount, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useCartStore } from '../../stores/cart';
import { useToastStore } from '../../stores/toast';
import { useWishlistStore } from '../../stores/wishlist';
import { useLocaleStore } from '../../stores/locale';
import OtpCodeInput from '../../components/OtpCodeInput.vue';
import api from '../../api';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const cartStore = useCartStore();
const toastStore = useToastStore();
const wishlistStore = useWishlistStore();
const localeStore = useLocaleStore();

const email = ref('');
const password = ref('');
const showPassword = ref(false);
const rememberMe = ref(true);
const loading = ref(false);
const errorMessage = ref(null);
const successMessage = ref(null);

const showForgotModal = ref(false);
const forgotStep = ref(1);
const forgotEmail = ref('');
const resetOtp = ref('');
const resetToken = ref('');
const resetPasswordVal = ref('');
const resetPasswordConfirmVal = ref('');
const showResetPass = ref(false);
const showResetConfirmPass = ref(false);
const forgotLoading = ref(false);
const forgotMessage = ref(null);
const forgotError = ref(false);
const forgotCooldown = ref(0);
let forgotCooldownTimer = null;

function startForgotCooldown(seconds = 60) {
  if (forgotCooldownTimer) clearInterval(forgotCooldownTimer);
  forgotCooldown.value = Math.max(0, Number(seconds) || 0);
  if (forgotCooldown.value <= 0) return;
  forgotCooldownTimer = setInterval(() => {
    if (forgotCooldown.value > 0) {
      forgotCooldown.value -= 1;
    } else {
      clearInterval(forgotCooldownTimer);
      forgotCooldownTimer = null;
    }
  }, 1000);
}

function openForgotModal() {
  if (email.value && !forgotEmail.value) {
    forgotEmail.value = email.value.trim();
  }
  forgotStep.value = 1;
  forgotMessage.value = null;
  forgotError.value = false;
  resetOtp.value = '';
  resetToken.value = '';
  showForgotModal.value = true;
}

function goToForgotStep1() {
  forgotStep.value = 1;
  forgotMessage.value = null;
  forgotError.value = false;
  resetOtp.value = '';
  resetToken.value = '';
}

function closeForgotModal() {
  showForgotModal.value = false;
  forgotStep.value = 1;
  forgotMessage.value = null;
  forgotError.value = false;
  resetOtp.value = '';
  resetToken.value = '';
  resetPasswordVal.value = '';
  resetPasswordConfirmVal.value = '';
  showResetPass.value = false;
  showResetConfirmPass.value = false;
}

function applyExpiredQueryMessage() {
  const expiredFlag = route.query?.expired;
  if (expiredFlag === 'inactivity' || expiredFlag === '1' || expiredFlag === 'true') {
    errorMessage.value = localeStore.isAmharic
      ? 'እንቅስቃሴ ባለመኖሩ ክፍለ-ጊዜዎ አብቅቷል። እባክዎ እንደገና ይግቡ።'
      : 'Your session has expired due to inactivity. Please log in again.';
    successMessage.value = null;
  }
}

watch(() => route.query?.expired, () => {
  applyExpiredQueryMessage();
});

onMounted(() => {
  applyExpiredQueryMessage();
  if (route.meta?.openForgotPassword) {
    openForgotModal();
  }
});

onBeforeUnmount(() => {
  if (forgotCooldownTimer) clearInterval(forgotCooldownTimer);
});

async function handleLogin() {
  errorMessage.value = null;
  loading.value = true;
  try {
    const res = await api.post('/auth/login', {
      email: email.value,
      password: password.value,
    });

    authStore.setAuth(res.data.token, res.data.user);
    wishlistStore.fetchWishlist();
    toastStore.success(`Welcome back, ${res.data.user.full_name}!`);

    // Process pending add-to-cart item if present
    try {
      const rawPending = sessionStorage.getItem('pending_cart_item');
      if (rawPending) {
        const item = JSON.parse(rawPending);
        sessionStorage.removeItem('pending_cart_item');
        if (item && item.product_id) {
          cartStore.addItem(item, item.branch_id, item.quantity || 1);
          toastStore.success(`Added "${item.product_name || 'Item'}" to your bag!`);
        }
      }
    } catch (e) {}

    if (res.data.user.role === 'Branch Staff') {
      router.push('/admin/orders');
    } else if (['Super Admin', 'Main Branch Manager', 'Branch Admin'].includes(res.data.user.role)) {
      router.push('/admin/overview');
    } else {
      const redirectPath = route.query.redirect || '/account';
      router.push(redirectPath);
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Invalid email or password.';
  } finally {
    loading.value = false;
  }
}

async function handleForgotPassword() {
  forgotMessage.value = null;
  forgotError.value = false;
  forgotLoading.value = true;
  try {
    const res = await api.post('/auth/forgot-password', {
      email: forgotEmail.value.trim(),
    });
    resetOtp.value = '';
    resetToken.value = '';
    forgotStep.value = 2;
    forgotMessage.value = res.data?.message || 'Check your email inbox for the 6-digit OTP code.';
    startForgotCooldown(res.data?.cooldown_seconds || 60);
    toastStore.success('If registered, a 6-digit OTP code has been sent to your email.');
  } catch (err) {
    forgotError.value = true;
    const retryAfter = err.response?.data?.retry_after;
    if (retryAfter) {
      startForgotCooldown(retryAfter);
      if (forgotStep.value === 1) {
        forgotStep.value = 2;
      }
    }
    forgotMessage.value = err.response?.data?.message || 'Unable to send OTP right now. Please try again.';
  } finally {
    forgotLoading.value = false;
  }
}

async function resendForgotOtp() {
  if (forgotCooldown.value > 0 || forgotLoading.value) return;
  await handleForgotPassword();
}

async function handleVerifyResetOtp() {
  if (resetOtp.value.length !== 6) {
    forgotError.value = true;
    forgotMessage.value = localeStore.isAmharic
      ? 'እባክዎ ባለ 6-አሃዝ የOTP ኮድ ያስገቡ።'
      : 'Please enter the full 6-digit OTP code.';
    return;
  }
  forgotMessage.value = null;
  forgotError.value = false;
  forgotLoading.value = true;
  try {
    const res = await api.post('/auth/verify-reset-otp', {
      email: forgotEmail.value.trim(),
      otp: resetOtp.value,
    });
    resetToken.value = res.data?.reset_token || '';
    forgotStep.value = 3;
    forgotMessage.value = res.data?.message || 'OTP verified! Please set your new password below.';
    toastStore.success('OTP verified!');
  } catch (err) {
    forgotError.value = true;
    forgotMessage.value = err.response?.data?.message || 'Invalid or expired OTP code. Please try again.';
  } finally {
    forgotLoading.value = false;
  }
}

async function handleResetPassword() {
  if (resetPasswordVal.value !== resetPasswordConfirmVal.value) {
    forgotError.value = true;
    forgotMessage.value = localeStore.isAmharic ? 'የይለፍ ቃሎቹ አይመሳሰሉም።' : 'Passwords do not match.';
    return;
  }
  forgotMessage.value = null;
  forgotError.value = false;
  forgotLoading.value = true;
  try {
    const res = await api.post('/auth/reset-password', {
      email: forgotEmail.value.trim(),
      reset_token: resetToken.value,
      password: resetPasswordVal.value,
      password_confirmation: resetPasswordConfirmVal.value,
    });
    const successText = res.data?.message || 'Password updated successfully! You can now log in with your new password.';
    toastStore.success(successText);
    successMessage.value = successText;
    errorMessage.value = null;
    email.value = forgotEmail.value.trim();
    password.value = '';
    closeForgotModal();
  } catch (err) {
    forgotError.value = true;
    forgotMessage.value = err.response?.data?.message || 'Failed to update password. Please verify your session and try again.';
  } finally {
    forgotLoading.value = false;
  }
}
</script>
