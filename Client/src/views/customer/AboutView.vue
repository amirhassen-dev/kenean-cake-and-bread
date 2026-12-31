<template>
  <div class="bg-[#F8F3EA] dark:bg-[#170E0A] min-h-screen text-[#29231F] dark:text-[#FAF3EE] font-sans selection:bg-[#FCE7F0] selection:text-[#DE1B54] pb-16">
    <div class="sweetbakes-container py-8 sm:py-12 space-y-12 sm:space-y-16">

      <!-- 1. EDITORIAL HEADER + OUR DESSIE STORY -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Left: Clean Bakery Story (6 Cols) -->
        <div class="lg:col-span-6 space-y-5">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] text-xs font-semibold text-[#553B2D] dark:text-[#E8D8C4]">
            <SvgIcon name="map-pin" class="w-3.5 h-3.5 text-[#DE1B54]" />
            <span>
              {{ localeStore.isAmharic
                ? `ደሴ፣ ኢትዮጵያ · ከ${sinceYear} ጀምሮ`
                : `Dessie, Ethiopia · Baking Since ${sinceYear}` }}
            </span>
          </div>

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE] leading-tight tracking-tight">
            {{ localeStore.isAmharic ? 'ስለ ከነአን ኬክ እና ዳቦ መጋገሪያ' : 'Kenean Cake & Bread Shop' }}
          </h1>

          <div class="space-y-4 text-sm sm:text-base text-[#553B2D] dark:text-[#C5B7AF] leading-relaxed">
            <p>
              {{ localeStore.isAmharic
                ? 'ከነአን ኬክ እና ዳቦ በደሴ ፒያሳ ንግድ ማዕከል የተጀመረ የማህበረሰብ መጋገሪያ ሲሆን፣ በየዕለቱ ጠዋት ትኩስ ዳቦ፣ ኬኮች፣ ፓስትሪ እና የጾም (ያለ ወተትና እንቁላል) ምርቶችን ያቀርባል።'
                : 'Founded at Piazza Commercial Center in Dessie, Kenean Cake & Bread is a local bakery dedicated to fresh daily bread, pastries, ye’tsom fasting treats, and custom celebration cakes for families across the city.' }}
            </p>
            <p>
              {{ localeStore.isAmharic
                ? 'ከዕለታዊ ቁርስ ዳቦ እስከ ለሰርግ፣ ለልደትና ለበዓላት የሚዘጋጁ ኬኮች፣ እያንዳንዱ ምርት በራሳችን ወጥ ቤት በየቀኑ ትኩስ ሆኖ ይጋገራል። ያደረ ምርት አንሸጥም።'
                : 'From morning loaves and coffee-hour pastries to bespoke birthday and wedding cakes, everything is baked in our own kitchen each day—never kept overnight for tomorrow’s shelf.' }}
            </p>
          </div>

          <!-- Quiet Quote -->
          <blockquote class="border-l-2 border-[#DE1B54] pl-4 py-1 text-sm sm:text-base italic text-[#29231F] dark:text-[#FAF3EE]">
            {{ localeStore.isAmharic
              ? '“በየቀኑ ጠዋት ለደሴ ቤተሰቦች ትኩስ፣ ንጹህ እና ታማኝ ጣዕም ማቅረብ ቀዳሚ ዓላማችን ነው።”'
              : '“Fresh from our oven every morning—made with honest ingredients for every table in Dessie.”' }}
          </blockquote>

          <!-- Actions -->
          <div class="pt-2 flex flex-wrap items-center gap-3">
            <router-link
              to="/shop"
              class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#DE1B54] hover:bg-[#C51345] text-white font-bold text-sm transition shadow-xs"
            >
              <SvgIcon name="shopping-bag" class="w-4 h-4" />
              <span>{{ localeStore.isAmharic ? 'ምርቶችን ይመልከቱ' : 'Browse Menu' }}</span>
            </router-link>

            <router-link
              to="/branches"
              class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white dark:bg-[#221610] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-[#29231F] dark:text-[#FAF3EE] font-semibold text-sm transition"
            >
              <SvgIcon name="store" class="w-4 h-4 text-[#DE1B54]" />
              <span>{{ localeStore.isAmharic ? 'የደሴ ቅርንጫፎቻችን' : 'See Our Branches' }}</span>
            </router-link>
          </div>
        </div>

        <!-- Right: Clean Storefront Photo (6 Cols) -->
        <div class="lg:col-span-6">
          <div class="rounded-3xl overflow-hidden border border-[#E6DED3] dark:border-[#382318] bg-white dark:bg-[#1E120B] shadow-sm aspect-[4/3]">
            <img
              src="/mockup/kenean_storefront.jpg"
              alt="Kenean Cake & Bread storefront in Dessie"
              class="w-full h-full object-cover object-center"
              loading="eager"
            />
          </div>
        </div>
      </section>

      <!-- 2. GROUNDED FACTS STRIP (100% Real Bakery Info) -->
      <section class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-8 shadow-2xs">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-0 lg:divide-x divide-[#EFE6DA] dark:divide-[#382318]">
          <div class="lg:pr-6 space-y-1">
            <div class="font-heading font-bold text-2xl sm:text-3xl text-[#DE1B54]">
              {{ localeStore.isAmharic ? `ከ${sinceYear}` : `Since ${sinceYear}` }}
            </div>
            <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'በደሴ ፒያሳ' : 'Piazza, Dessie' }}
            </div>
            <p class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'የአካባቢ መጋገሪያ ታሪክ' : 'Locally owned & operated' }}
            </p>
          </div>

          <div class="lg:px-6 space-y-1">
            <div class="font-heading font-bold text-2xl sm:text-3xl text-[#DE1B54]">
              {{ activeBranches.length }}
            </div>
            <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የደሴ ቅርንጫፎች' : 'Dessie Branches' }}
            </div>
            <p class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'በከተማው ዙሪያ ቅርብ' : 'Across neighborhood hubs' }}
            </p>
          </div>

          <div class="lg:px-6 space-y-1">
            <div class="font-heading font-bold text-2xl sm:text-3xl text-[#DE1B54]">
              07:00–21:00
            </div>
            <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'በየቀኑ ክፍት' : 'Open Every Day' }}
            </div>
            <p class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'ከሰኞ እስከ እሑድ' : 'Monday through Sunday' }}
            </p>
          </div>

          <div class="lg:pl-6 space-y-1">
            <div class="font-heading font-bold text-2xl sm:text-3xl text-[#DE1B54]">
              {{ localeStore.isAmharic ? 'ትኩስ' : 'Daily Fresh' }}
            </div>
            <div class="text-sm font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የዕለት ዝግጅት' : 'Same-Day Bakes' }}
            </div>
            <p class="text-xs sm:text-sm text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic ? 'ለመውሰድና ለማድረስ ዝግጁ' : 'Counter pickup & local delivery' }}
            </p>
          </div>
        </div>
      </section>

      <!-- 3. OUR KITCHEN & STANDARDS (Simple Team Image + 3 Honest Pillars) -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Team Photo (5 Cols) -->
        <div class="lg:col-span-5 order-2 lg:order-1">
          <div class="rounded-3xl overflow-hidden border border-[#E6DED3] dark:border-[#382318] bg-white dark:bg-[#1E120B] shadow-sm aspect-[4/3]">
            <img
              src="/mockup/about_story_team.jpg"
              alt="Kenean Cake & Bread bakers in our Dessie kitchen"
              class="w-full h-full object-cover object-center"
              loading="lazy"
            />
          </div>
        </div>

        <!-- 3 Simple Pillars (7 Cols) -->
        <div class="lg:col-span-7 order-1 lg:order-2 space-y-6">
          <div class="space-y-2">
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'የምናዘጋጅበት መንገድ' : 'How We Bake Every Day' }}
            </h2>
            <p class="text-sm sm:text-base text-[#786B60] dark:text-[#C5B7AF]">
              {{ localeStore.isAmharic
                ? 'ለቤተሰብ ቁርስ፣ ለጾም ወቅትና ለክብረ በዓል በጥንቃቄ የሚዘጋጁ ሶስት መሰረታዊ ልምዶቻችን።'
                : 'Three simple standards our bakers and counter teams follow at every branch.' }}
            </p>
          </div>

          <div class="space-y-4">
            <div class="p-5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-4">
              <div class="w-11 h-11 rounded-2xl bg-[#F8F3EA] dark:bg-[#241710] text-[#DE1B54] flex items-center justify-center shrink-0">
                <SvgIcon name="bread" class="w-5 h-5" />
              </div>
              <div>
                <h3 class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.isAmharic ? 'ንጋት ላይ የሚጋገር ትኩስ ዳቦና ኬክ' : 'Baked Fresh Each Morning' }}
                </h3>
                <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-1 leading-relaxed">
                  {{ localeStore.isAmharic
                    ? 'መጋገሪያችን በማለዳ ይጀምራል፤ ደንበኞች በጧት፣ ከሰዓት ወይም ምሽት ላይ ትኩስ ምርት እንዲያገኙ በዙር ይዘጋጃል።'
                    : 'Bread, croissants, and sponge cakes are prepared in morning and afternoon batches so shelves stay fresh through the day.' }}
                </p>
              </div>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-4">
              <div class="w-11 h-11 rounded-2xl bg-[#EEF6F1] dark:bg-emerald-950/50 text-[#387A54] dark:text-emerald-400 flex items-center justify-center shrink-0">
                <SvgIcon name="leaf" class="w-5 h-5" />
              </div>
              <div>
                <h3 class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.isAmharic ? 'የጾም እና የበዓል ልዩ ዝግጅት' : "Ye'Tsom Fasting & Custom Celebration Cakes" }}
                </h3>
                <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-1 leading-relaxed">
                  {{ localeStore.isAmharic
                    ? 'ከወተትና እንቁላል ነጻ የሆኑ የጾም ኬኮች በተለየ መሳሪያ ይዘጋጃሉ፤ እንዲሁም ለልደትና ሰርግ በትዕዛዝ ይሰራሉ።'
                    : 'Dedicated dairy-free and egg-free fasting recipes alongside custom-sized birthday, graduation, and wedding cakes.' }}
                </p>
              </div>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex items-start gap-4">
              <div class="w-11 h-11 rounded-2xl bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] flex items-center justify-center shrink-0">
                <SvgIcon name="truck" class="w-5 h-5" />
              </div>
              <div>
                <h3 class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.isAmharic ? 'ቀላል ክፍያ እና የደሴ አድራሻ ማድረሻ' : 'Simple Local Ordering & Dessie Delivery' }}
                </h3>
                <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-1 leading-relaxed">
                  {{ localeStore.isAmharic
                    ? 'በቴሌብር፣ በሲቢኢ ብር ወይም በእጅ በእጅ ይክፈሉ፤ ከ1,000 ብር በላይ ለሆኑ ትዕዛዞች በደሴ ውስጥ ነፃ ማድረሻ አለን።'
                    : 'Pay via Telebirr, CBE Birr, or cash on handover. Enjoy free branch counter pickup or free Dessie delivery on orders over ETB 1,000.' }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 4. LIVE DESSIE BRANCHES LIST + SIMPLE CONTACT FOOTER STRIP -->
      <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
          <div>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'በደሴ የሚገኙ ቅርንጫፎቻችን' : 'Our Locations in Dessie' }}
            </h2>
            <p class="text-sm text-[#786B60] dark:text-[#C5B7AF] mt-1">
              {{ localeStore.isAmharic
                ? 'በአቅራቢያዎ ያለውን ቅርንጫፍ ይጎብኙ ወይም ከመረጡት ቅርንጫፍ ኦንላይን ይዘዙ።'
                : 'Visit any neighborhood counter in person or order directly from your closest branch.' }}
            </p>
          </div>
          <router-link
            to="/branches"
            class="inline-flex items-center gap-1.5 text-sm font-bold text-[#DE1B54] hover:underline shrink-0"
          >
            <span>{{ localeStore.isAmharic ? 'ሁሉንም በካርታ ይመልከቱ' : 'View delivery zones & map' }}</span>
            <SvgIcon name="arrow-right" class="w-4 h-4" />
          </router-link>
        </div>

        <!-- Branches Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div
            v-for="branch in activeBranches"
            :key="branch.branch_id"
            class="p-5 rounded-2xl bg-white dark:bg-[#1E120B] border border-[#E6DED3] dark:border-[#382318] flex flex-col justify-between gap-4"
          >
            <div class="space-y-2">
              <div class="flex items-start justify-between gap-2">
                <h3 class="font-bold text-base text-[#29231F] dark:text-[#FAF3EE]">
                  {{ localeStore.tBranch(branch.branch_name) }}
                </h3>
                <span
                  v-if="branch.branch_type === 'Main'"
                  class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FFF5F7] dark:bg-[#341822] text-[#DE1B54] shrink-0"
                >
                  {{ localeStore.isAmharic ? 'ዋና' : 'Main' }}
                </span>
                <span
                  v-else
                  class="px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0"
                  :class="branch.is_shopping_enabled
                    ? 'bg-[#EEF6F1] dark:bg-emerald-950/50 text-[#387A54] dark:text-emerald-400'
                    : 'bg-[#F8F3EA] dark:bg-[#241710] text-[#786B60] dark:text-[#C5B7AF]'"
                >
                  {{ branch.is_shopping_enabled
                    ? (localeStore.isAmharic ? 'ክፍት' : 'Online')
                    : (localeStore.isAmharic ? 'መደብር ብቻ' : 'In-store') }}
                </span>
              </div>

              <div class="space-y-1 text-sm text-[#553B2D] dark:text-[#C5B7AF]">
                <div class="flex items-center gap-2">
                  <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54] shrink-0" />
                  <span>{{ branch.address || `${branch.city || 'Dessie'}, Ethiopia` }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <SvgIcon name="clock" class="w-4 h-4 text-[#786B60] shrink-0" />
                  <span>{{ branch.opening_hours || '07:00 – 21:00' }}</span>
                </div>
                <div v-if="branch.phone" class="flex items-center gap-2">
                  <SvgIcon name="phone" class="w-4 h-4 text-[#786B60] shrink-0" />
                  <span>{{ branch.phone }}</span>
                </div>
              </div>
            </div>

            <button
              v-if="branch.is_shopping_enabled"
              type="button"
              @click="shopFromBranch(branch.branch_id)"
              class="text-left text-sm font-bold text-[#DE1B54] hover:underline cursor-pointer inline-flex items-center gap-1"
            >
              <span>{{ localeStore.isAmharic ? 'ከዚህ ቅርንጫፍ ይዘዙ' : 'Order from this branch' }}</span>
              <SvgIcon name="arrow-right" class="w-3.5 h-3.5" />
            </button>
          </div>
        </div>

        <!-- Simple Direct Contact & Order CTA Bar -->
        <div class="bg-white dark:bg-[#1E120B] rounded-3xl border border-[#E6DED3] dark:border-[#382318] p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="space-y-2">
            <h3 class="text-xl sm:text-2xl font-heading font-bold text-[#29231F] dark:text-[#FAF3EE]">
              {{ localeStore.isAmharic ? 'ለሰርግ፣ ለልደት ወይም ለጥያቄ ያግኙን' : 'Planning a celebration or need a fresh order?' }}
            </h3>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-[#553B2D] dark:text-[#C5B7AF]">
              <span class="inline-flex items-center gap-1.5">
                <SvgIcon name="map-pin" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ mainAddress }}</span>
              </span>
              <a :href="`tel:${mainPhoneHref}`" class="inline-flex items-center gap-1.5 hover:text-[#DE1B54] transition">
                <SvgIcon name="phone" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ mainPhone }}</span>
              </a>
              <a :href="`mailto:${mainEmail}`" class="inline-flex items-center gap-1.5 hover:text-[#DE1B54] transition">
                <SvgIcon name="mail" class="w-4 h-4 text-[#DE1B54]" />
                <span>{{ mainEmail }}</span>
              </a>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <router-link
              to="/custom-cake"
              class="px-5 py-3 rounded-full bg-[#F8F3EA] dark:bg-[#241710] border border-[#E6DED3] dark:border-[#382318] hover:border-[#DE1B54] text-sm font-bold text-[#29231F] dark:text-[#FAF3EE] transition"
            >
              {{ localeStore.isAmharic ? 'ልዩ ኬክ ይንደፉ' : 'Custom Cake Studio' }}
            </router-link>
            <router-link
              to="/contact"
              class="px-6 py-3 rounded-full bg-[#DE1B54] hover:bg-[#C51345] text-white text-sm font-bold transition shadow-xs"
            >
              {{ localeStore.isAmharic ? 'ያግኙን' : 'Contact Us' }}
            </router-link>
          </div>
        </div>
      </section>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useLocaleStore } from '../../stores/locale';
import { useBranchStore } from '../../stores/branch';
import api from '../../api';

const router = useRouter();
const localeStore = useLocaleStore();
const branchStore = useBranchStore();

const businessInfo = ref(null);

const sinceYear = computed(() => businessInfo.value?.since_year || '2016');

const mainAddress = computed(() => {
  if (localeStore.isAmharic) {
    return businessInfo.value?.address_am || 'ፒያሳ ንግድ ማዕከል፣ ደሴ፣ አማራ፣ ኢትዮጵያ';
  }
  return businessInfo.value?.address_en || 'Piazza Commercial Center, Dessie, Amhara, Ethiopia';
});

const mainPhone = computed(() => businessInfo.value?.phone || '+251 91 122 3344');
const mainPhoneHref = computed(() => String(mainPhone.value).replace(/\s+/g, ''));
const mainEmail = computed(() => businessInfo.value?.email || 'info@keneanbakery.com');

const fallbackBranches = [
  {
    branch_id: 1,
    branch_name: 'Main Branch - Dessie Piazza',
    branch_type: 'Main',
    address: 'Piazza Commercial Center, Dessie',
    city: 'Dessie',
    opening_hours: '07:00 - 21:00',
    phone: '+251 91 123 4567',
    status: 'Active',
    is_shopping_enabled: true,
  },
];

const activeBranches = computed(() => {
  const list = (branchStore.branches || []).filter((b) => !b.status || b.status === 'Active');
  return list.length > 0 ? list : fallbackBranches;
});

function shopFromBranch(branchId) {
  branchStore.setSelectedBranch(Number(branchId));
  router.push('/shop');
}

async function loadBusinessInfo() {
  try {
    const res = await api.get('/business-info');
    if (res.data) {
      businessInfo.value = res.data;
    }
  } catch {
    // Graceful fallback to default Dessie brand details
  }
}

onMounted(() => {
  loadBusinessInfo();
  if (!branchStore.branches || branchStore.branches.length === 0) {
    branchStore.fetchBranches();
  }
});
</script>
