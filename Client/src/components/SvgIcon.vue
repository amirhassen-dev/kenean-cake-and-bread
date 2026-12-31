<template>
  <!-- Custom Bakery SVG Icons -->
  <svg
    v-if="isCustom"
    :class="computedClasses"
    :width="computedSize"
    :height="computedSize"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    :stroke-width="strokeWidth"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
  >
    <!-- Cupcake / Muffin -->
    <g v-if="normalizedName === 'cupcake'">
      <path d="M12 2a2.5 2.5 0 0 0-2.5 2.5c0 .4.1.8.3 1.1A4.5 4.5 0 0 0 5 10c0 .4.1.8.2 1.2A4 4 0 0 0 4 14.5C4 16.4 5.6 18 7.5 18h9c1.9 0 3.5-1.6 3.5-3.5 0-1.4-.8-2.6-2-3.1.1-.4.2-.8.2-1.2 0-2.2-1.6-4.1-3.8-4.4.2-.3.3-.7.3-1.1A2.5 2.5 0 0 0 12 2z" />
      <path d="M6.5 16l1.2 5a1.5 1.5 0 0 0 1.5 1.1h5.6a1.5 1.5 0 0 0 1.5-1.1l1.2-5" />
      <path d="M10 16.5v5" />
      <path d="M14 16.5v5" />
    </g>

    <!-- Bread Loaf / Artisan Bread -->
    <g v-else-if="normalizedName === 'bread' || normalizedName === 'loaf' || normalizedName === 'baguette' || normalizedName === 'dabo'">
      <path d="M4 14c0-4.5 3.5-7.5 8-7.5s8 3 8 7.5c0 2-1.5 3.5-3.5 3.5H7.5C5.5 17.5 4 16 4 14z" />
      <path d="M8 11.5l2 3" />
      <path d="M11.5 10.5l2 4" />
      <path d="M15 11.5l2 3" />
      <path d="M5.5 17.5c.8.9 2 1.5 3.5 1.5h6c1.5 0 2.7-.6 3.5-1.5" />
    </g>

    <!-- Donut -->
    <g v-else-if="normalizedName === 'donut' || normalizedName === 'doughnut'">
      <circle cx="12" cy="12" r="9" />
      <circle cx="12" cy="12" r="3" />
      <path d="M9 5.5c.5.8 1.5 1 2.5.8s1.5 0 2 .5c.6.6 1.2.6 1.8.2" />
      <circle cx="7" cy="10" r=".5" fill="currentColor" />
      <circle cx="16.5" cy="8.5" r=".5" fill="currentColor" />
      <circle cx="15.5" cy="15.5" r=".5" fill="currentColor" />
      <circle cx="8" cy="14" r=".5" fill="currentColor" />
    </g>

    <!-- Pie / Tart -->
    <g v-else-if="normalizedName === 'pie' || normalizedName === 'tart'">
      <ellipse cx="12" cy="7" rx="9" ry="3.5" />
      <path d="M3 7v3.5c0 3 4 5.5 9 5.5s9-2.5 9-5.5V7" />
      <path d="M12 7l-4 8" />
      <path d="M12 7l4 8" />
      <path d="M6 7l2 8" />
      <path d="M18 7l-2 8" />
    </g>

    <!-- Pretzel -->
    <g v-else-if="normalizedName === 'pretzel'">
      <path d="M8 12c-2.2 0-4-1.8-4-4s1.8-4 4-4c1.8 0 3.2 1.1 3.8 2.6L12 8l.2-1.4C12.8 5.1 14.2 4 16 4c2.2 0 4 1.8 4 4s-1.8 4-4 4" />
      <path d="M8 12l4 7 4-7" />
      <path d="M8 12c.5 2 2 3.5 4 3.5s3.5-1.5 4-3.5" />
    </g>

    <!-- Ethiopian Dabo / Traditional Clay Oven Bread -->
    <g v-else-if="normalizedName === 'clay-bread' || normalizedName === 'injera-pan'">
      <ellipse cx="12" cy="12" rx="9" ry="6" />
      <path d="M7 11c1-1 3-1.5 5-1.5s4 .5 5 1.5" />
      <path d="M8 13c1 .8 2.5 1.2 4 1.2s3-.4 4-1.2" />
    </g>
  </svg>

  <!-- Official Brand & Social SVG Icons (Fill Based) -->
  <svg
    v-else-if="isBrand"
    :class="computedClasses"
    :width="computedSize"
    :height="computedSize"
    viewBox="0 0 24 24"
    fill="currentColor"
    aria-hidden="true"
  >
    <!-- Instagram -->
    <path v-if="normalizedName === 'instagram'" d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
    <!-- Telegram -->
    <path v-else-if="normalizedName === 'telegram'" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 0 0-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z" />
    <!-- Facebook -->
    <path v-else-if="normalizedName === 'facebook'" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
    <!-- TikTok -->
    <path v-else-if="normalizedName === 'tiktok'" d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
    <!-- YouTube -->
    <path v-else-if="normalizedName === 'youtube'" d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
  </svg>

  <!-- Lucide Vector Component Icons -->
  <component
    v-else-if="resolvedLucideComponent"
    :is="resolvedLucideComponent"
    :class="computedClasses"
    :size="computedSize"
    :stroke-width="strokeWidth"
    :fill="filled ? 'currentColor' : 'none'"
    aria-hidden="true"
  />

  <!-- Fallback Generic Sparkle/Tag Icon if not found -->
  <svg
    v-else
    :class="computedClasses"
    :width="computedSize"
    :height="computedSize"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    :stroke-width="strokeWidth"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
  >
    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
  </svg>
</template>

<script setup>
import { computed } from 'vue';
import {
  // Bakery & Food
  Cake, CakeSlice, Croissant, Cookie, Wheat, Leaf, Coffee, Pizza, ChefHat, Flame,
  // Shopping & Commerce
  ShoppingBag, ShoppingCart, Tag, Sparkles, Star, Heart, Package, Truck, CreditCard, Wallet, Coins, Banknote,
  // User & Organization
  User, Users, Store, Building2, Crown, Briefcase,
  // Content & Records
  ClipboardList, FileText, FileCheck, Receipt, Archive, Scale,
  // Actions & Controls
  Search, Check, CheckCheck, CheckCircle2, X, XCircle, AlertCircle, AlertTriangle, Info, CircleHelp,
  Clock, Calendar, History, Camera, Eye, EyeOff, Printer, Download, RefreshCw, Trash2, Pencil,
  Plus, Minus, Filter, Sliders, SlidersHorizontal, Activity, Save, Send, MessageSquare, Copy,
  // Navigation & Direction
  ChevronLeft, ChevronRight, ChevronDown, ChevronUp, ArrowRight, ArrowLeft,
  // System & Meta
  Bell, Settings, Shield, ShieldCheck, ShieldAlert, Lock, Key, LogOut, LogIn,
  Sun, Moon, Phone, Smartphone, Mail, MapPin, Map, Compass, Navigation, Globe, Radio, Megaphone, FlaskConical,
  BadgeCheck, Percent, Layers, Smile, Gift, Share2, Landmark, Car, Satellite, TrendingUp, TrendingDown, BarChart3
} from 'lucide-vue-next';

const props = defineProps({
  name: {
    type: String,
    required: true,
    default: 'sparkles'
  },
  size: {
    type: [Number, String],
    default: null
  },
  strokeWidth: {
    type: [Number, String],
    default: 2
  },
  filled: {
    type: Boolean,
    default: false
  },
  class: {
    type: String,
    default: ''
  }
});

// Normalize icon name strings
const normalizedName = computed(() => {
  if (!props.name) return 'sparkles';
  let str = String(props.name).trim().toLowerCase();
  
  // Replace underscores or spaces with hyphens
  str = str.replace(/[_\s]+/g, '-');
  
  // Clean emoji remnants if passed
  if (str.includes('cake') && !str.includes('builder') && !str.includes('custom')) return 'cake';
  if (str.includes('custom') || str.includes('studio') || str.includes('palette')) return 'sparkles';
  if (str.includes('bread') || str.includes('loaf') || str.includes('baguette') || str.includes('dabo')) return 'bread';
  if (str.includes('cupcake')) return 'cupcake';
  if (str.includes('croissant') || str.includes('pastr')) return 'croissant';
  if (str.includes('cookie') || str.includes('biscuit')) return 'cookie';
  if (str.includes('donut') || str.includes('doughnut')) return 'donut';
  if (str.includes('pie') || str.includes('tart')) return 'pie';
  if (str.includes('pretzel')) return 'pretzel';
  if (str.includes('fasting') || str.includes('yetsom') || str.includes("ye'tsom") || str.includes('vegan') || str.includes('leaf')) return 'leaf';
  if (str.includes('coffee') || str.includes('tea') || str.includes('cafe')) return 'coffee';
  if (str.includes('cart')) return 'cart';
  if (str.includes('bag') || str.includes('shop')) return 'bag';
  
  // Official Social & Brand Identifiers
  if (str.includes('instagram') || str.includes('insta')) return 'instagram';
  if (str.includes('telegram') || str.includes('tg')) return 'telegram';
  if (str.includes('facebook') || str.includes('fb')) return 'facebook';
  if (str.includes('tiktok') || str.includes('tik-tok')) return 'tiktok';
  if (str.includes('youtube') || str.includes('yt')) return 'youtube';

  return str;
});

// Custom Bakery SVG list
const customIcons = ['cupcake', 'bread', 'loaf', 'baguette', 'dabo', 'donut', 'doughnut', 'pie', 'tart', 'pretzel', 'clay-bread', 'injera-pan'];
const isCustom = computed(() => customIcons.includes(normalizedName.value));

// Official Brand / Social Media Icons list
const brandIcons = ['instagram', 'telegram', 'facebook', 'tiktok', 'youtube'];
const isBrand = computed(() => brandIcons.includes(normalizedName.value));

// Lucide Component Dictionary
const lucideIconMap = {
  // Bakery & Food
  'cake': Cake,
  'cake-slice': CakeSlice,
  'croissant': Croissant,
  'cookie': Cookie,
  'wheat': Wheat,
  'grain': Wheat,
  'leaf': Leaf,
  'coffee': Coffee,
  'pizza': Pizza,
  'chef': ChefHat,
  'chef-hat': ChefHat,
  'baker': ChefHat,

  // Shopping & Commerce
  'bag': ShoppingBag,
  'shopping-bag': ShoppingBag,
  'cart': ShoppingCart,
  'shopping-cart': ShoppingCart,
  'tag': Tag,
  'sparkles': Sparkles,
  'star': Star,
  'heart': Heart,
  'package': Package,
  'box': Package,
  'truck': Truck,
  'delivery': Truck,
  'credit-card': CreditCard,
  'card': CreditCard,
  'wallet': Wallet,
  'coins': Coins,
  'money': Coins,
  'cash': Coins,

  // User & Organization
  'user': User,
  'users': Users,
  'staff': Users,
  'team': Users,
  'store': Store,
  'shop': Store,
  'branch': Store,
  'branches': Store,
  'building': Building2,
  'building-2': Building2,
  'crown': Crown,
  'admin': Crown,
  'super-admin': Crown,

  // Records & Content
  'clipboard': ClipboardList,
  'clipboard-list': ClipboardList,
  'file-text': FileText,
  'document': FileText,
  'file-check': FileCheck,
  'receipt': Receipt,
  'invoice': Receipt,
  'archive': Archive,
  'scale': Scale,
  'weight': Scale,

  // Actions & Controls
  'search': Search,
  'check': Check,
  'check-circle': CheckCircle2,
  'check-circle-2': CheckCircle2,
  'x': X,
  'x-circle': XCircle,
  'close': X,
  'alert-circle': AlertCircle,
  'alert': AlertCircle,
  'alert-triangle': AlertTriangle,
  'warning': AlertTriangle,
  'info': Info,
  'help': CircleHelp,
  'help-circle': CircleHelp,
  'clock': Clock,
  'time': Clock,
  'calendar': Calendar,
  'date': Calendar,
  'camera': Camera,
  'photo': Camera,
  'eye': Eye,
  'view': Eye,
  'printer': Printer,
  'print': Printer,
  'download': Download,
  'refresh': RefreshCw,
  'refresh-cw': RefreshCw,
  'trash': Trash2,
  'trash-2': Trash2,
  'delete': Trash2,
  'edit': Pencil,
  'pencil': Pencil,
  'pen': Pencil,
  'plus': Plus,
  'add': Plus,
  'minus': Minus,
  'filter': Filter,
  'sliders': Sliders,
  'activity': Activity,
  'save': Save,
  'send': Send,
  'message': MessageSquare,
  'message-square': MessageSquare,
  'chat': MessageSquare,

  // Navigation & Direction
  'chevron-left': ChevronLeft,
  'chevron-right': ChevronRight,
  'chevron-down': ChevronDown,
  'chevron-up': ChevronUp,
  'arrow-right': ArrowRight,
  'arrow-left': ArrowLeft,

  // System & Meta
  'bell': Bell,
  'notification': Bell,
  'notifications': Bell,
  'settings': Settings,
  'gear': Settings,
  'shield': Shield,
  'shield-check': ShieldCheck,
  'shield-alert': ShieldAlert,
  'lock': Lock,
  'log-out': LogOut,
  'logout': LogOut,
  'log-in': LogIn,
  'login': LogIn,
  'sun': Sun,
  'moon': Moon,
  'phone': Phone,
  'tel': Phone,
  'mail': Mail,
  'email': Mail,
  'map-pin': MapPin,
  'pin': MapPin,
  'location': MapPin,
  'compass': Compass,
  'globe': Globe,
  'radio': Radio,
  'megaphone': Megaphone,
  'announcement': Megaphone,
  'flask': FlaskConical,
  'test': FlaskConical,
  'badge-check': BadgeCheck,
  'percent': Percent,
  'discount': Percent,
  'layers': Layers,
  'smile': Smile,
  'gift': Gift,
  'share': Share2,
  'landmark': Landmark,
  'bank': Landmark,
  'cbe': Landmark,
  'smartphone': Smartphone,
  'mobile': Smartphone,
  'telebirr': Smartphone,
  'car': Car,
  'map': Map,
  'navigation': Navigation,
  'satellite': Satellite,
  'copy': Copy,
  'key': Key,
  'password': Key,
  'history': History,
  'eye-off': EyeOff,
  'sliders-horizontal': SlidersHorizontal,
  'trending-up': TrendingUp,
  'trending-down': TrendingDown,
  'bar-chart': BarChart3,
  'bar-chart-3': BarChart3,
  'chart': BarChart3,
  'check-check': CheckCheck,
  'briefcase': Briefcase,
  'work': Briefcase,
  'flame': Flame,
  'fire': Flame,
  'hot': Flame,
  'banknote': Banknote
};

const resolvedLucideComponent = computed(() => {
  return lucideIconMap[normalizedName.value] || null;
});

// Sizing logic
const computedSize = computed(() => {
  if (props.size) return props.size;
  // If Tailwind class contains w- or h-, let class control it
  if (props.class && (props.class.includes('w-') || props.class.includes('h-'))) {
    return undefined;
  }
  return 18;
});

const computedClasses = computed(() => {
  const base = 'shrink-0 inline-block align-middle transition-colors duration-150';
  return props.class ? `${base} ${props.class}` : base;
});
</script>
