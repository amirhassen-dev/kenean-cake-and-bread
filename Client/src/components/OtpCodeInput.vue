<template>
  <div class="flex items-center justify-center gap-1.5 sm:gap-2.5" @paste.prevent="handlePaste">
    <input
      v-for="(_, index) in 6"
      :key="index"
      :ref="(el) => setInputRef(el, index)"
      type="text"
      inputmode="numeric"
      pattern="[0-9]*"
      maxlength="1"
      :disabled="disabled"
      :value="digits[index]"
      :autocomplete="index === 0 ? 'one-time-code' : 'off'"
      :aria-label="`OTP digit ${index + 1}`"
      @input="onInput($event, index)"
      @keydown="onKeyDown($event, index)"
      @focus="onFocus($event)"
      class="w-10 h-12 sm:w-12 sm:h-14 rounded-xl border-2 text-center text-lg sm:text-xl font-mono font-black transition-all outline-none select-none disabled:opacity-50"
      :class="hasError
        ? 'border-rose-400 dark:border-rose-600 bg-rose-50/60 dark:bg-rose-950/30 text-[#B81443] dark:text-rose-300 focus:border-[#DE1B54] focus:ring-4 focus:ring-[#DE1B54]/15'
        : digits[index]
          ? 'border-[#DE1B54] bg-white dark:bg-[#1E120B] text-[#2A1810] dark:text-[#FAF3EE] shadow-xs focus:ring-4 focus:ring-[#DE1B54]/20'
          : 'border-[#E2D6C8] dark:border-[#3D2619] bg-[#FAF7F5] dark:bg-[#2A1810] text-[#2A1810] dark:text-[#FAF3EE] focus:border-[#DE1B54] focus:bg-white dark:focus:bg-[#1E120B] focus:ring-4 focus:ring-[#DE1B54]/15'"
    />
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  hasError: {
    type: Boolean,
    default: false,
  },
  autofocus: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['update:modelValue', 'complete']);
const inputRefs = ref([]);

function setInputRef(el, idx) {
  if (el) {
    inputRefs.value[idx] = el;
  }
}

const digits = computed(() => {
  const clean = String(props.modelValue || '').replace(/\D/g, '').slice(0, 6);
  return Array.from({ length: 6 }, (_, i) => clean[i] || '');
});

function emitDigits(arr) {
  const value = arr.join('').slice(0, 6);
  emit('update:modelValue', value);
  if (value.length === 6) {
    emit('complete', value);
  }
}

function focusBox(index) {
  nextTick(() => {
    const target = inputRefs.value[Math.max(0, Math.min(5, index))];
    if (target) {
      target.focus();
      target.select();
    }
  });
}

function onFocus(event) {
  event.target.select();
}

function onInput(event, index) {
  const raw = String(event.target.value || '').replace(/\D/g, '');
  const next = [...digits.value];

  if (!raw) {
    next[index] = '';
    emitDigits(next);
    return;
  }

  // Handle multi-character autocomplete / mobile SMS/email autofill cleanly
  if (raw.length > 1) {
    const pasted = raw.slice(0, 6 - index).split('');
    pasted.forEach((char, offset) => {
      next[index + offset] = char;
    });
    emitDigits(next);
    focusBox(Math.min(5, index + pasted.length));
    return;
  }

  next[index] = raw[0];
  event.target.value = raw[0];
  emitDigits(next);
  if (index < 5) {
    focusBox(index + 1);
  }
}

function onKeyDown(event, index) {
  if (event.key === 'Backspace') {
    event.preventDefault();
    const next = [...digits.value];
    if (next[index]) {
      next[index] = '';
      emitDigits(next);
    } else if (index > 0) {
      next[index - 1] = '';
      emitDigits(next);
      focusBox(index - 1);
    }
  } else if (event.key === 'ArrowLeft' && index > 0) {
    event.preventDefault();
    focusBox(index - 1);
  } else if (event.key === 'ArrowRight' && index < 5) {
    event.preventDefault();
    focusBox(index + 1);
  }
}

function handlePaste(event) {
  if (props.disabled) return;
  const text = event.clipboardData?.getData('text') || '';
  const clean = text.replace(/\D/g, '').slice(0, 6);
  if (!clean) return;
  const next = Array.from({ length: 6 }, (_, i) => clean[i] || '');
  emitDigits(next);
  focusBox(Math.min(5, clean.length));
}

onMounted(() => {
  if (props.autofocus) {
    focusBox(0);
  }
});

defineExpose({ focusFirst: () => focusBox(0) });
</script>
