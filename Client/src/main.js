import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import '@fontsource-variable/noto-sans-ethiopic';
import './style.css';
import App from './App.vue';
import SvgIcon from './components/SvgIcon.vue';
import { useThemeStore } from './stores/theme';
import { useLocaleStore } from './stores/locale';
import { vReveal } from './directives/vReveal';

const app = createApp(App);
const pinia = createPinia();
app.use(pinia);
app.use(router);

// Register Global SvgIcon Component
app.component('SvgIcon', SvgIcon);

// Register Global Directives
app.directive('reveal', vReveal);

// Initialize theme and language from persisted localStorage
const themeStore = useThemeStore(pinia);
themeStore.initTheme();

const localeStore = useLocaleStore(pinia);
localeStore.initLocale();

// Register PWA Service Worker for Offline Resilience & Web Push
if ('serviceWorker' in navigator && typeof window !== 'undefined') {
  window.addEventListener('load', () => {
    navigator.serviceWorker
      .register('/sw.js', { updateViaCache: 'none' })
      .then((reg) => {
        reg.update().catch(() => {});
      })
      .catch((err) => {
        console.warn('PWA SW registration notice:', err);
      });
  });
}

app.mount('#app');
