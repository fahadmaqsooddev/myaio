<template>
  <div>
    <KeywordGapDetail
      v-if="showDetail"
      :analysisData="selectedRecord"
      @back-to-form="backToForm"
    />
    <div v-else class="min-h-screen">
      <!-- ────────────────── HERO ────────────────── -->
      <div class="bg-[#0c0e12] pb-16 flex flex-col items-center text-white">
        <div class="max-w-3xl w-full pt-10">
          <h1 class="text-2xl md:text-4xl font-semibold leading-tight mb-3">
            Reveal opportunities with Keyword Gap
          </h1>
          <p class="text-gray-400 mb-8">
            Enter up to <b>6 sites</b> to compare performance and reveal keywords that your competitors are
            ranking for but your site is not.
          </p>

          <!-- ───────────── FORM ───────────── -->
          <form @submit.prevent="onSubmit" class="space-y-4">
            <!-- Location row -->
            <div class="flex items-center gap-x-2 w-[250px]">
              <span class="text-sm text-white/70">Location:</span>
              <CountrySelector
                v-model="form.country"
                :preferredCountries="['US', 'CA', 'GB']"
                :defaultCountry="'US'"
                :enabledFlags="true"
                :enabledCountryCode="false"
                :open="countryDropdownOpen"
                @update:open="countryDropdownOpen = $event"
              />
            </div>

            <!-- Dynamic site inputs -->
            <div v-for="(site, idx) in form.sites" :key="site.id" class="flex items-start gap-2">
              <button 
                type="button"
                @click="removeSite(idx)"
                class="mt-2 shrink-0 text-gray-400 hover:text-red-400 transition-colors p-1 rounded bg-transparent border-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="form.sites.length <= 1"
              >
                <svg viewBox="0 0 1024 1024" width="18" height="18">
                  <path fill="currentColor" d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm165.4 618.2l-66-.3L512 563.4l-99.3 118.4-66.1.3c-4.4 0-8-3.5-8-8 0-1.9.7-3.7 1.9-5.2l130.1-155L340.5 358a8.32 8.32 0 0 1-1.9-5.2c0-4.4 3.6-8 8-8l66.1.3L512 463.6l99.3-118.4 66-.3c4.4 0 8 3.5 8 8 0 1.9-.7 3.7-1.9 5.2L553.5 513l130 155c1.2 1.5 1.9 3.3 1.9 5.2 0 4.4-3.6 8-8 8z"/>
                </svg>
              </button>
              
              <input 
                v-model="site.url" 
                type="text"
                :placeholder="idx === 0 ? 'Enter a primary website' : 'Enter a website'"
                class="bg-[#2F3236] text-white placeholder:text-gray-400 px-3 py-2 rounded border-none outline-none flex-1 focus:ring-2 focus:ring-blue-500"
              />
              
              <div class="relative w-32">
                <select v-model="site.mode" class="bg-[#2F3236] text-white px-3 py-2 cursor-pointer rounded border-none outline-none w-full pr-6 appearance-none ">
                  <option v-for="mode in modeOptions" :key="mode.value" :value="mode.value">
                    {{ mode.label }}
                  </option>
                </select>
              </div>
            </div>

            <!-- Add another site -->
            <div v-if="form.sites.length < 6" class="flex items-center gap-2 cursor-pointer select-none" @click="addSite">
              <svg class="text-sky-400" viewBox="0 0 1024 1024" width="18" height="18">
                <path fill="currentColor" d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm192 472c0 4.4-3.6 8-8 8H544v152c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V544H328c-4.4 0-8-3.6-8-8v-48c0-4.4 3.6-8 8-8h152V328c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v152h152c4.4 0 8 3.6 8 8v48z"/>
              </svg>
              <span class="text-sky-400 text-sm">Add another site</span>
            </div>

            <!-- Submit -->
            <button 
              type="submit" 
              class="bg-purple-600 hover:bg-purple-700 text-nowrap text-white px-8 py-2 rounded font-medium transition-colors w-40 h-10 flex items-center justify-center gap-2 disabled:opacity-75 disabled:cursor-not-allowed"
              :disabled="loading"
            >
              <span v-if="loading" class="w-4 h-4 border-2 border-transparent border-t-current rounded-full animate-spin"></span>
              {{ loading ? 'Analyzing...' : 'Analyze Keywords' }}
            </button>
          </form>
        </div>
      </div>

      <!-- ────────────────── HISTORY TABLE ────────────────── -->
      <div class="bg-[#F2F2F5] min-h-[calc(100vh-540px)]">
        <div class="max-w-5xl mx-auto py-6">
         
          <div class="bg-white rounded-lg overflow-hidden shadow-sm -mt-10">
            <div class="relative max-w-xs">
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 fill-gray-400" viewBox="0 0 1024 1024" width="16" height="16">
                <path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"/>
              </svg>
              <input 
                v-model="search" 
                type="text"
                placeholder="Search..." 
                class="bg-white border border-gray-300 rounded pl-10 pr-4 py-2 m-2 w-full outline-none focus:outline-none focus:ring-0 "
              />
            </div>
            <table class="w-full border-collapse">
              <thead>
                <tr>
                  <th class="bg-gray-50 px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200 sticky left-0 z-10">
                    <div class="flex flex-col gap-0.5">
                      <div>PRIMARY</div>
                      <div>WEBSITE</div>
                    </div>
                  </th>
                  <th class="bg-gray-50 px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">
                    <div class="flex flex-col gap-0.5">
                      <div>COMPETITOR</div>
                      <div>WEBSITES</div>
                    </div>
                  </th>
                  <th class="bg-gray-50 px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">SEARCHED ON</th>
                  <th class="bg-gray-50 px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200 w-20"></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="record in filteredRows" :key="record.id">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-b border-gray-200 bg-white sticky left-0 z-10">
                    <router-link :to="`/research/keyword-gap-analysis/${record.id}`" class="text-blue-600 hover:text-blue-800 transition-colors flex items-center no-underline">
                      {{ record.primary }}
                      <svg class="ml-2" viewBox="0 0 1024 1024" width="14" height="14">
                        <path fill="currentColor" d="M869 487.8L491.2 159.9c-2.9-2.5-6.6-3.9-10.5-3.9h-88.5c-7.4 0-10.4 9.7-4.2 14.2L735.7 501 388 831.8c-6.2 4.5-3.2 14.2 4.2 14.2H481c3.9 0 7.6-1.4 10.5-3.9L869 514.2c14.7-12.8 14.7-35.6 0-48.4z"/>
                      </svg>
                    </router-link>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-b border-gray-200">
                    <router-link :to="`/research/keyword-gap-analysis/${record.id}`"
                      class="text-blue-600 hover:text-blue-800 transition-colors flex items-center gap-2 no-underline">
                      <span class="inline-block w-2 h-2 rounded-full bg-current"></span>
                      {{ record.competitor }}
                    </router-link>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-b border-gray-200">
                    <router-link :to="`/research/keyword-gap-analysis/${record.id}`" class="no-underline text-gray-900">
                      <div>{{ record.date }}</div>
                      <div class="text-gray-500 text-xs">{{ record.time }}</div>
                    </router-link>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 border-b border-gray-200 w-20">
                    <button class="bg-white border border-gray-300 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-50 transition-colors" @click="viewDetail(record)">View</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import CountrySelector from '../../common/CountrySelector.vue';
import KeywordGapDetail from './KeywordGapDetail.vue';

interface HistoryRecord {
  id: number | string;
  primary: string;
  competitor: string;
  date: string;
  time: string;
  // Add any other fields returned by the API if needed
}

/* ───────────── ROUTER ───────────── */
const router = useRouter();

/* ───────────── FORM STATE ───────────── */
type Site = { id: number; url: string; mode: 'Domain' | 'Subdomain' | 'URL' };
const form = ref<{ country: string; sites: Site[] }>({
  country: 'US',
  sites: [
    { id: 1, url: '', mode: 'Domain' },
    { id: 2, url: '', mode: 'Domain' },
    { id: 3, url: '', mode: 'Domain' }
  ]
});
const loading = ref(false);
const countryDropdownOpen = ref(false)
/* ───────────── OPTIONS ───────────── */
const modeOptions = [
  { value: 'Domain', label: 'Domain' },
  { value: 'Subdomain', label: 'Subdomain' },
  { value: 'URL', label: 'URL' }
];

/* ───────────── DYNAMIC FIELDS ───────────── */
function addSite() {
  const id = Date.now();
  form.value.sites.push({ id, url: '', mode: 'Domain' });
}
function removeSite(idx: number) {
  if (form.value.sites.length <= 1) return;
  form.value.sites.splice(idx, 1);
}

/* ───────────── SUBMIT ───────────── */
function onSubmit() {
  loading.value = true;
  // 👉 call API…
  setTimeout(() => {
    loading.value = false;
    // Navigate to results page
    router.push('/dashboard/research/keyword-gap-analysis/results');
  }, 1200);
}

/* ───────────── HISTORY TABLE ───────────── */
const rows = ref<HistoryRecord[]>([]);

const search = ref('');
const filteredRows = computed<HistoryRecord[]>(() =>
  rows.value.filter(r =>
    `${r.primary} ${r.competitor}`.toLowerCase().includes(search.value.toLowerCase())
  )
);

const showDetail = ref(false);
const selectedRecord = ref<HistoryRecord | null>(null);

function viewDetail(record: HistoryRecord) {
  selectedRecord.value = record;
  showDetail.value = true;
}

function backToForm() {
  showDetail.value = false;
  selectedRecord.value = null;
}

onMounted(fetchHistory);

async function fetchHistory() {
  try {
    const resp = await axios.get('/api/keywords/comparison');
    rows.value = resp.data.data;
  } catch (err) {
    console.error('Could not load keyword-gap history', err);
  }
}
</script>

<style scoped>
/* Only keeping minimal custom styles that can't be done with Tailwind */
.no-underline {
  text-decoration: none;
}
</style>
