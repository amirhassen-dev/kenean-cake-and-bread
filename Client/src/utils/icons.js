/**
 * Central Bakery & Catalog Icon Management System
 * Provides consistent, professional SVG icon mappings across customer views and admin dashboards.
 */

export const CATEGORY_ICON_MAP = {
  // General & Shopping
  'all': 'shopping-bag',
  'all products': 'shopping-bag',
  'all bakes': 'shopping-bag',
  'all categories': 'shopping-bag',
  'explore': 'shopping-bag',

  // Cakes
  'cakes': 'cake',
  'cake': 'cake',
  'birthday cakes': 'cake',
  'celebration cakes': 'cake',
  'custom cake': 'sparkles',
  'custom cake studio': 'sparkles',
  'custom cakes': 'sparkles',
  'custom studio': 'sparkles',

  // Bread & Loaves
  'bread': 'bread',
  'fresh bread': 'bread',
  'loaves': 'bread',
  'sourdough': 'bread',
  'artisan bread': 'bread',
  'baguette': 'bread',
  'dabo': 'bread',
  'bugati': 'bread',

  // Cupcakes & Pastries
  'cupcakes': 'cupcake',
  'cupcake': 'cupcake',
  'cupcakes & croissants': 'cupcake',
  'croissants': 'croissant',
  'croissant': 'croissant',
  'pastries': 'croissant',
  'pastry': 'croissant',
  'cookies': 'cookie',
  'cookie': 'cookie',
  'donuts': 'donut',
  'donut': 'donut',
  'doughnuts': 'donut',
  'doughnut': 'donut',
  'pies': 'pie',
  'pie': 'pie',
  'tarts': 'pie',
  'pretzels': 'pretzel',
  'pretzel': 'pretzel',
  'hassen': 'cupcake',

  // Fasting / Vegan
  "ye'tsom": 'leaf',
  'yetsom': 'leaf',
  'fasting': 'leaf',
  'vegan': 'leaf',
  'tsom': 'leaf',
  'የጾም': 'leaf',
};

/**
 * Curated Bakery Icon Palette for Admin Category & Product Creation
 */
export const BAKERY_ICON_PALETTE = [
  // Cakes & Slices
  { icon: 'cake', name: 'Cake (Celebration / Birthday)', group: 'Cakes' },
  { icon: 'cake-slice', name: 'Cake Slice', group: 'Cakes' },
  { icon: 'cupcake', name: 'Cupcake / Muffin', group: 'Cakes' },

  // Breads & Bakery
  { icon: 'bread', name: 'Artisan Bread / Loaf', group: 'Breads' },
  { icon: 'wheat', name: 'Wheat / Grain', group: 'Breads' },
  { icon: 'pretzel', name: 'Pretzel', group: 'Breads' },

  // Pastries & Desserts
  { icon: 'croissant', name: 'Croissant / Pastry', group: 'Pastries' },
  { icon: 'cookie', name: 'Cookie / Biscuit', group: 'Pastries' },
  { icon: 'donut', name: 'Doughnut', group: 'Pastries' },
  { icon: 'pie', name: 'Pie / Tart', group: 'Pastries' },

  // Fasting & Dietary
  { icon: 'leaf', name: "Ye'Tsom / Fasting Plant", group: 'Dietary' },

  // Shopping & Studio
  { icon: 'shopping-bag', name: 'All Products / Shopping Bag', group: 'General' },
  { icon: 'shopping-cart', name: 'Shopping Cart', group: 'General' },
  { icon: 'sparkles', name: 'Custom Cake Studio / Bespoke', group: 'General' },
  { icon: 'coffee', name: 'Hot Beverage / Cafe', group: 'General' },
  { icon: 'star', name: 'Featured / Signature Bake', group: 'General' },
];

/**
 * Resolves the accurate SVG icon name for any category object or category name string.
 */
export function getCategoryIcon(categoryOrName) {
  if (!categoryOrName) return 'shopping-bag';

  // If object passed with explicit icon or legacy emoji
  if (typeof categoryOrName === 'object') {
    if (categoryOrName.icon && typeof categoryOrName.icon === 'string' && categoryOrName.icon.trim()) {
      return normalizeIconName(categoryOrName.icon.trim());
    }
    const name = categoryOrName.category_name || categoryOrName.name || categoryOrName.key || '';
    return getCategoryIcon(name);
  }

  const str = String(categoryOrName).trim().toLowerCase();
  if (!str) return 'shopping-bag';

  // Exact map match
  if (CATEGORY_ICON_MAP[str]) {
    return CATEGORY_ICON_MAP[str];
  }

  // Keyword-based classification
  if (str.includes('cupcake')) return 'cupcake';
  if (str.includes('custom') || str.includes('studio') || str.includes('bespoke')) return 'sparkles';
  if (str.includes('cake') || str.includes('torte') || str.includes('cheesecake')) return 'cake';
  if (str.includes('bread') || str.includes('dabo') || str.includes('loaf') || str.includes('baguette') || str.includes('sourdough')) return 'bread';
  if (str.includes('croissant') || str.includes('pastr') || str.includes('danish') || str.includes('puff')) return 'croissant';
  if (str.includes('cookie') || str.includes('biscuit')) return 'cookie';
  if (str.includes('donut') || str.includes('doughnut')) return 'donut';
  if (str.includes('pie') || str.includes('tart')) return 'pie';
  if (str.includes('pretzel')) return 'pretzel';
  if (str.includes('fasting') || str.includes('yetsom') || str.includes("ye'tsom") || str.includes('vegan') || str.includes('tsom')) return 'leaf';
  if (str.includes('coffee') || str.includes('tea') || str.includes('drink')) return 'coffee';
  if (str.includes('all') || str.includes('shop') || str.includes('product')) return 'shopping-bag';

  return 'cake';
}

/**
 * Helper to normalize icon names or map emoji strings to icon names
 */
function normalizeIconName(name) {
  const map = {
    '\u{1F382}': 'cake',
    '\u{1F370}': 'cake-slice',
    '\u{1F9C1}': 'cupcake',
    '\u{1F956}': 'bread',
    '\u{1F35E}': 'bread',
    '\u{1F96F}': 'bread',
    '\u{1F968}': 'pretzel',
    '\u{1F950}': 'croissant',
    '\u{1F36A}': 'cookie',
    '\u{1F369}': 'donut',
    '\u{1F967}': 'pie',
    '\u{1F33F}': 'leaf',
    '\u{1F331}': 'leaf',
    '\u{1F33E}': 'wheat',
    '\u{1F6CD}\u{FE0F}': 'shopping-bag',
    '\u{1F6D2}': 'shopping-cart',
    '\u{1F3A8}': 'sparkles',
    '\u{2615}': 'coffee',
    '\u{2B50}': 'star'
  };
  return map[name] || name;
}

/**
 * Resolves the accurate icon for a product.
 */
export function getProductIcon(product) {
  if (!product) return 'cupcake';
  if (typeof product === 'string') {
    return getCategoryIcon(product);
  }

  if (product.icon && typeof product.icon === 'string' && product.icon.trim()) {
    return normalizeIconName(product.icon.trim());
  }

  if (product.is_fasting) {
    return 'leaf';
  }

  const pName = (product.product_name || '').toLowerCase();
  const cName = (product.category_name || product.category?.category_name || '').toLowerCase();

  if (pName.includes('bread') || pName.includes('loaf') || pName.includes('baguette') || pName.includes('sourdough')) return 'bread';
  if (pName.includes('cupcake')) return 'cupcake';
  if (pName.includes('croissant') || pName.includes('pastry') || pName.includes('danish')) return 'croissant';
  if (pName.includes('cookie') || pName.includes('biscuit')) return 'cookie';
  if (pName.includes('donut') || pName.includes('doughnut')) return 'donut';
  if (pName.includes('cake') || pName.includes('torte') || pName.includes('gateau')) return 'cake';

  return getCategoryIcon(cName);
}

/**
 * Backwards compatibility aliases
 */
export const CATEGORY_EMOJI_MAP = CATEGORY_ICON_MAP;
export const BAKERY_EMOJI_PALETTE = BAKERY_ICON_PALETTE;
export const getCategoryEmoji = getCategoryIcon;
export const getProductEmoji = getProductIcon;
export const suggestEmojiForName = getCategoryIcon;
