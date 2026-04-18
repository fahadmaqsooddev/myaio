<script setup lang="ts">
import { reactive,ref,computed,onMounted,watch } from 'vue';
import { useRouter,useRoute } from 'vue-router';
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue';
import TabsSwitch from '../../../common/TabsSwitch.vue';
import GraphPanel from '../../../common/GraphPanel.vue';
import { chartTypes, getLocationLogo } from '../../../../../utils/helper';
import Pagination from '../../../common/Pagination.vue';
import StickyTable from '../../../common/StickyTable.vue';
import VueApexCharts from "vue3-apexcharts";
import KRTSiteDetailsModal from "../../../common/KRTSiteDetailsModal.vue";

import * as XLSX from "xlsx";

const route = useRoute();

const competitors = ref<any[]>([]); 
// Format competitors rows for StickyTable
const competitorHeaders = ["url", "position", "keywords", "visibility"];

// Sorting state
const sort = reactive({
  key: 'visibility', // default sorted column
  direction: 'desc'  // "asc" or "desc"
});


// Generate all dates between two dates
function getDatesBetween(start: Date, end: Date) {
  const result: string[] = [];
  const current = new Date(start);
  while (current <= end) {
    result.push(current.toISOString().split("T")[0]);
    current.setDate(current.getDate() + 1);
  }
  return result;
}


function buildPositionSeries(keyword) {
  const start = keyword.starting_position;
  const current = keyword.current_position;
  
  if (start === null || current === null) return [];
  
  if (start === current) {
    // flat line (two identical points)
    return [
    { x: "Start", y: start },
    { x: "Current", y: current }
    ];
  } else {
    // trending line
    return [
    { x: "Start", y: start },
    { x: "Current", y: current }
    ];
  }
}




// Generate all dates in a month
function getAllDatesInMonth(year: number, month: number) {
  const date = new Date(year, month, 1); // start of month
  const result: string[] = [];
  
  while (date.getMonth() === month) {
    result.push(date.toISOString().split("T")[0]); // format YYYY-MM-DD
    date.setDate(date.getDate() + 1);
  }
  
  return result;
}

function mergeHistoricalData(allDates: string[], apiData: any[], key: string) {
  return allDates.map(d => {
    const found = apiData.find(h => h.date === d);
    return { x: d, y: found ? Number(found[key]) : 0 }; // default 0 if missing
  });
}



// Single active device
const activeDevice = ref<"desktop" | "mobile" | "localPack" | "localSearch" | null>(null);


function setDevice(device: string) {
  activeDevice.value = activeDevice.value === device ? null : device;
}


const keywordsApiData = ref<any[]>([]);
const locationOptions = [
{ label: "United States", code: "US" },
{ label: "Canada", code: "CA" },
{ label: "Australia", code: "AU" },
{ label: "United Kingdom", code: "GB" },
{ label: "Germany", code: "DE" }
];


function formatDeviceName(key: string) {
  const map: Record<string, string> = {
    desktop: "Organic Desktop",
    mobile: "Organic Mobile",
  };
  return map[key] || key;
}



const showExport = ref(false);
const exportType = ref("google"); // default

function exportData() {
  const rows = filteredKeywordRows.value;
  if (!rows.length) {
    alert("⚠️ No data to export!");
    return;
  }
  
  // Define headers like your table
  const headers = [
  "Keyword",
  "Search Intent",
  "Starting Position",
  "Current Position",
  "Search Volume",
  "Estimated Traffic",
  "Search Visibility",
  "Location",
  "Device",
  "Last Update"
  ];
  
  // Format rows
  const csvRows = [
  headers.join(","), 
  ...rows.map(r => [
  `"${r.keyword}"`,
  `"${r.search_intent || "-"}"`,
  r.starting_position ?? "-",
  r.current_position ?? "-",
  r.search_volume ?? "-",
  r.estimated_traffic ?? "-",
  r.search_visibility ?? "-",
  `"${r.location}"`,
  r.device ?? "-",
  r.last_update ?? "-"
  ].join(","))
  ];
  
  const csv = csvRows.join("\n");
  
  if (exportType.value === "csv") {
    // ---- CSV Download ----
    const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.setAttribute("download", "keywords_export.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  } else if (exportType.value === "google") {
    // ---- Google Sheets Download (as .xlsx) ----
    const sheetData = [headers, ...rows.map(r => [
    r.keyword,
    r.search_intent || "-",
    r.starting_position ?? "-",
    r.current_position ?? "-",
    r.search_volume ?? "-",
    r.estimated_traffic ?? "-",
    r.search_visibility ?? "-",
    r.location,
    r.device ?? "-",
    r.last_update ?? "-"
    ])];
    
    // Convert to worksheet
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(sheetData);
    XLSX.utils.book_append_sheet(wb, ws, "Keywords");
    
    // Trigger download
    XLSX.writeFile(wb, "keywords_export.xlsx");
  }
  
  showExport.value = false;
}



// ✅ Movement counts from rows
const movementCounts = computed(() => {
  let up = 0, down = 0, unchanged = 0, notRanking = 0;
  
  filteredKeywordRows.value.forEach((r) => {
    if (r.current_position == null) notRanking++;
    else if (r.starting_position == null) return;
    else if (r.current_position < r.starting_position) up++;
    else if (r.current_position > r.starting_position) down++;
    else unchanged++;
  });
  
  return { up, down, unchanged, notRanking };
});


// ✅ Progress percentages
const progressPercent = computed(() => {
  const total = movementCounts.value.up +
  movementCounts.value.down +
  movementCounts.value.unchanged +
  movementCounts.value.notRanking;
  
  if (!total) return { up: 0, down: 0, unchanged: 0, notRanking: 0 };
  
  return {
    up: (movementCounts.value.up / total) * 100,
    down: (movementCounts.value.down / total) * 100,
    unchanged: (movementCounts.value.unchanged / total) * 100,
    notRanking: (movementCounts.value.notRanking / total) * 100,
  };
});





const sidebarData = ref([]);

const deviceFilters = reactive({
  desktop: true,
  mobile: true,
});

const serpTypeMap: Record<string, IconKey> = {
  organic: "organic",
  images: "image",
  people_also_ask: "question",
  people_also_search: "search",
  related_searches: "search",
  ai_overview: "graph", // 👈 pick whichever icon makes sense
  video: "video",
  stories: "stories"
};


// temporary input states (not applied until button is clicked)
const tempFilters = ref({
  keyword: { mode: "contains", value: "" },
  location: null,
  position: { operator: null, value: null },
  searchVolume: { operator: null, value: null },
  keywordMovement: null,
  serpFeatures: null,
});


// filters actually applied to table
const filters = reactive({
  keyword: { mode: "contains", value: "" },
  location: null as string | null,
  position: { operator: null as string | null, value: null as number | null },
  searchVolume: { operator: null as string | null, value: null as number | null },
  keywordMovement: null as string | null,
  movementSummary: ["up", "down", "unchanged", "not-ranking"] as string[], // ✅ checkboxes
  serpFeatures: null as string | null,
});

// commit temporary values only when Apply clicked
// function applyFilter(key: keyof typeof filters) {
//   filters[key] = JSON.parse(JSON.stringify(tempFilters[key])); // deep copy
//   activeFilter.value = null;
//   console.log("✅ Applied filter:", key, filters[key]);
// }
const appliedFilters = ref({
  keyword: false,
  location: false,
  position: false,
  searchVolume: false,
  serpFeatures: false,
  movement: false
})




// search volume filter
if (filters.searchVolume.operator && filters.searchVolume.value !== null) {
  rows = rows.filter(r => {
    const vol = Number(r.search_volume || 0);
    return filters.searchVolume.operator === "greater"
    ? vol > filters.searchVolume.value!
    : vol < filters.searchVolume.value!;
  });
}



const filteredKeywordRows = computed(() => {
  let rows = [...trackedKeywordRows.value];
  
  // 🔍 Keyword filter
  if (filters.keyword.value) {
    const search = filters.keyword.value.toLowerCase();
    rows = rows.filter(r => {
      const kw = (r.keyword || "").toLowerCase();
      return filters.keyword.mode === "contains"
      ? kw.includes(search)
      : !kw.includes(search);
    });
  }
  
  // 🌍 Location filter
  if (filters.location) {
    rows = rows.filter(r => r.location === filters.location);
  }
  
  // 📊 Position filter
  if (filters.position.operator && filters.position.value !== null) {
    rows = rows.filter(r => {
      const pos = Number(r.current_position || 0);
      switch (filters.position.operator) {
        case "greater": return pos > filters.position.value!;
        case "less": return pos < filters.position.value!;
        case "equals": return pos === filters.position.value!;
        case "not-equals": return pos !== filters.position.value!;
      }
    });
  }
  
  // 📈 Search volume filter
  if (filters.searchVolume.operator && filters.searchVolume.value !== null) {
    rows = rows.filter(r => {
      const vol = Number(r.search_volume || 0);
      return filters.searchVolume.operator === "greater"
      ? vol > filters.searchVolume.value!
      : vol < filters.searchVolume.value!;
    });
  }
  
  // 🔄 Keyword movement (dropdown single select)
  if (filters.keywordMovement) {
    rows = rows.filter(r => {
      if (r.current_position == null) return filters.keywordMovement === "not-ranking";
      if (r.starting_position == null) return false;
      
      if (r.current_position < r.starting_position && filters.keywordMovement === "up") return true;
      if (r.current_position > r.starting_position && filters.keywordMovement === "down") return true;
      if (r.current_position === r.starting_position && filters.keywordMovement === "unchanged") return true;
      
      return false;
    });
  }
  
  // ✅ Movement summary (checkboxes multi-select)
  if (filters.movementSummary.length > 0) {
    rows = rows.filter(r => {
      if (r.current_position == null) return filters.movementSummary.includes("not-ranking");
      if (r.starting_position == null) return false;
      
      if (r.current_position < r.starting_position && filters.movementSummary.includes("up")) return true;
      if (r.current_position > r.starting_position && filters.movementSummary.includes("down")) return true;
      if (r.current_position === r.starting_position && filters.movementSummary.includes("unchanged")) return true;
      
      return false;
    });
  }
  
  // 📱 Device filters
  // 📱 Device filters
  if (activeDevice.value && (activeDevice.value === 'desktop' || activeDevice.value === 'mobile')) {
    rows = rows.filter(r => r.device === activeDevice.value);
  }

  
  // ⭐ SERP features filter
  if (filters.serpFeatures) {
    rows = rows.filter(r => r.serp_features.includes(filters.serpFeatures));
  }
  
  // 📅 Date range filter
  if (selectedRange.value !== "All time") {
    const start = new Date(startDate.value);
    const end = new Date(endDate.value);
    
    rows = rows.filter(r => {
      const d = new Date(r.date);
      return d >= start && d <= end;
    });
  }
  
  return rows;
});



// Toggle dropdown
function toggleFilter(key) {
  activeFilter.value = activeFilter.value === key ? null : key
}

// Apply for generic filters (keyword, position, searchVolume, serpFeatures, movement)
function applyFilter(key) {
  // Deep copy temp → filters
  filters[key] = JSON.parse(JSON.stringify(tempFilters.value[key]))

  appliedFilters.value[key] = true
  activeFilter.value = null
}

// Apply for location directly
function applyLocation(label) {
  tempFilters.value.location = label
  filters.location = label
  appliedFilters.value.location = true
  activeFilter.value = null
}

// Clear any filter
function clearFilter(key) {
  appliedFilters.value[key] = false
  activeFilter.value = null

  // Reset filter values
  if (key === 'keyword') {
    tempFilters.value.keyword = { mode: '', value: '' }
    filters.keyword = { mode: '', value: '' }
  } else if (key === 'position' || key === 'searchVolume') {
    tempFilters.value[key] = { operator: '', value: '' }
    filters[key] = { operator: '', value: '' }
  } else {
    tempFilters.value[key] = ''
    filters[key] = null
  }
}



// Chart setup
const chartOptions = {
  chart: { toolbar: { show: false } },
  xaxis: { type: "category" },
  yaxis: { reversed: true },
  stroke: { curve: "smooth" },
  markers: {
    size: 5,              // 👈 ensures the dot is always visible
    colors: ['#2563eb'],  // optional, blue dot
    strokeWidth: 2,
    hover: { size: 7 }
  },
  connectNullData: true   // 👈 connect across empty days
};



const chartSeries = ref<any[]>([]);


// Sorting function
function sortRows(rows: any[]) {
  return [...rows].sort((a, b) => {
    const valA = a[sort.key] ?? 0;
    const valB = b[sort.key] ?? 0;
    
    if (typeof valA === 'string') return sort.direction === 'asc'
    ? valA.localeCompare(valB)
    : valB.localeCompare(valA);
    
    return sort.direction === 'asc'
    ? valA - valB
    : valB - valA;
  });
}


const showDateDropdown = ref(false);
const selectedRange = ref("All time");
const startDate = ref(new Date());
const endDate = ref(new Date());

const applyRange = () => {
  showDateDropdown.value = false;
};



const competitorRows = computed(() => {
  if (!competitors.value.length) return [];
  
  return competitors.value.flatMap((result: any) => {
    return result.competitors.map((c: any) => ({
      url: `<a href="https://${c.domain}" target="_blank" class="text-blue-500">${c.domain}</a>`,
      position: c.avg_position ?? "-", // ✅ show avg_position
      keywords: c.keywords_count ?? "-", // ✅ show keywords count
      visibility: `
        <div class="flex gap-2 items-center">
          <span>${((c.visibility || 0) * 100).toFixed(2)}%</span> 
          <span class="${
      c.change && c.change > 0
      ? 'text-green-500'
      : c.change && c.change < 0
      ? 'text-red-500'
      : 'text-gray-400'
      } text-xs">
            ${
      c.change
      ? (c.change > 0 ? "↑" : "↓") +
      Math.abs(c.change).toFixed(2) +
      "%"
      : "0%"
      }
          </span>
        </div>
      `,
    }));
  });
});


const state = reactive({
  site: {
    id: Number(route.params.siteId),
    title: route.query.website || "Unknown Website",
    description: "",
    lastUpdated: "2 hour ago"
  },
  metrics: {
    tracked_keywords: 0,
    keywords_in_top_10: 0,
    avg_position: 0
  },
  // 👇 start empty
  graphTypes: [],
  
  trackedKeyword: []
});



const showSidebar = ref(false);
const selectedKeyword = ref<any | null>(null);
function formatDate(iso: string) {
  const d = new Date(iso);
  if (isNaN(d.getTime())) return "-";
  
  const day   = String(d.getDate()).padStart(2, "0");
  const month = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"][d.getMonth()];
  const year  = d.getFullYear();
  
  return `${day} ${month} ${year}`;
}

function openSidebar(keyword) {
  console.log("Keyword Data", keyword);
  selectedKeyword.value = keyword;
  showSidebar.value = true;

  // ✅ Filter all matching records for this keyword
  const history = allKeywordHistoryByKeyword.value
    .filter(k => k.keyword === keyword.keyword)
    .sort((a, b) => new Date(a.date) - new Date(b.date));

  // ✅ Build sidebarData table
  sidebarData.value = history.map(item => ({
    date: formatDate(item.date),
    position: item.position ?? "-",
    traffic: item.estimated_traffic ?? "-",
    volume: item.search_volume ?? "-",
    visibility: item.search_visibility ?? "-",
    sf: (item.serp_item_types || []).length,
    url: item.url ?? "-"
  }));

  // ✅ Build chart data with multiple dates
  chartSeries.value = [{
    name: "Keyword Position",
    data: history.map(h => ({
      x: formatDate(h.date),
      y: h.position ?? null,
      meta: {
        traffic: h.estimated_traffic,
        volume: h.search_volume,
        visibility: h.search_visibility
      }
    }))
  }];
}



function closeSidebar() {
  showSidebar.value = false;
  selectedKeyword.value = null;
}


// Router instance
const router = useRouter()

// Back navigation function
const goBack = () => {
  router.push('/dashboard/research/keyword-rank-tracker')
}
const isGraphLoading = ref(false);

async function updatekeywordsdata() {
  console.log("Click on Recrawl");
  isGraphLoading.value = true;   // start loader
  try {
    const token = localStorage.getItem("token");
    
    // Build full payload with all required fields
    const payload = {
      keywords: keywordsApiData.value.map(k => ({
        site_id: state.site.id,
        keyword_id:k.id,
        keyword: k.keyword,
        url: k.url,
        device: k.device,
        location: k.location,
        country_code: k.country_code, // from API
      }))
    };
    
    console.log("🚀 Payload being sent:", payload);
    
    const { data } = await axios.post(
    `/api/keyword-recrawl`,
    payload,
    { headers: { Authorization: `Bearer ${token}` } }
    );
    
    console.log("✅ Recrawl Response:", data);
    await fetchOverview();
    
  } catch (err: any) {
    console.error("❌ Failed to recrawl", err.response?.data || err);
  }finally {
    isGraphLoading.value = false;  // stop loader
  }
}

const showSiteSettingsModal = ref(false);
const openSettings = () => {
  console.log("Call Setings Modal");
  showSiteSettingsModal.value = true;
};

const shareProject =()=>{}

const allTabs = computed(() => [
{ key: 'keyword', name: 'Tracked Keywords', value: state.metrics.tracked_keywords },
{ key: 'top10', name: 'Keywords in Top 10', value: state.metrics.keywords_in_top_10 },
{ key: 'position', name: 'Avg. Position', value: state.metrics.avg_position },
])

const activeTab = ref("keyword"); // default = tracked keywords
const selectedRowsId = ref([])
const visibleHeaders = computed(() => {
  if (!state.trackedKeyword.length) return []; // no rows yet
  return Object.keys(state.trackedKeyword[0]).filter(key => key !== 'id');
});

function escapeHtml(s='') {
  return String(s)
  .replace(/&/g,'&amp;').replace(/</g,'&lt;')
  .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;')
}

function formatYMDtoDDMonYYYY(isoYmd) {
  const d = new Date(isoYmd);
  if (Number.isNaN(d)) return '';
  const day   = String(d.getUTCDate()).padStart(2, '0');
  const month = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][d.getUTCMonth()];
  const year  = d.getUTCFullYear();
  return `${day} ${month} ${year}`;
}

function keywordCellHtml(row:any){
  const kw  = escapeHtml(row.keyword ?? '')
  const url = row.url || ''
  
  return `
    <div class="flex flex-col">
      <div class="text-sm text-[#2d6cca] font-medium">${kw}</div>
      ${url ? `<a href="${url || '#'}" target="_blank" rel="noreferrer" class="text-[#a3a4a4] text-xs">${url}</a>` : ''}
    </div>
  `
}
function convertToLocation(location){
  return `
        <div>
            <span>${getLocationLogo(location)}</span>
            <span>${location}</span>
        </div>
    `
}

type IconKey = | 'search'  | 'organic' | 'question'  | 'graph'  | 'stories'  | 'video';

const svgs: Record<IconKey, string> = {
  search: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <g class="fa-duotone-group" fill="currentColor">
        <path fill="#aeb3bb" class="fa-secondary" d="M0 208a208 208 0 1 0 416 0A208 208 0 1 0 0 208zm352 0A144 144 0 1 1 64 208a144 144 0 1 1 288 0z"/>
        <path fill="currentColor" class="fa-primary" d="M330.7 376L457.4 502.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L376 330.7C363.3 348 348 363.3 330.7 376z"/>
    </g>
    </svg>`.trim(),
  
  organic: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <g class="fa-duotone-group" >
        <path fill="#aeb3bb" class="fa-secondary" d="M56 288l0 32 48 0 0-32c0-4.4 3.6-8 8-8l152 0 0 40 48 0 0-40 152 0c4.4 0 8 3.6 8 8l0 32 48 0 0-32c0-30.9-25.1-56-56-56l-152 0 0-40-48 0 0 40-152 0c-30.9 0-56 25.1-56 56z"/>
        <path fill="currentColor" class="fa-primary" d="M208 80c0-26.5 21.5-48 48-48l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64zM48 320l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48zm208 0l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48zm208 0l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48z"/>
    </g>
    </svg>`.trim(),
  
  question: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <g class="fa-duotone-group">
        <path fill="#aeb3bb"  class="fa-secondary" d="M0 240c0 45.1 17.7 86.8 47.7 120.9c-1.9 24.5-11.4 46.3-21.4 62.9c-5.5 9.2-11.1 16.6-15.2 21.6c-2.1 2.5-3.7 4.4-4.9 5.7c-.6 .6-1 1.1-1.3 1.4l-.3 .3C1.6 455.8 0 459.9 0 464c0 2.1 .4 4.1 1.2 6.1c2.5 6 8.3 9.9 14.8 9.9c28.7 0 57.6-8.9 81.6-19.3c22.9-10 42.4-21.9 54.3-30.6c31.8 11.5 67 17.9 104.1 17.9c141.4 0 256-93.1 256-208S397.4 32 256 32S0 125.1 0 240zm169.4-89.5l.4-1.2c7.9-22.3 29.1-37.3 52.8-37.3l58.3 0c34.9 0 63.1 28.3 63.1 63.1c0 22.6-12.1 43.5-31.7 54.8c-10.8 6.2-21.5 12.3-32.3 18.5c-.2 13-10.9 23.6-24 23.6c-13.3 0-24-10.7-24-24c0-4.5 0-9 0-13.5c0-8.6 4.6-16.5 12.1-20.8l44.3-25.4c2.4-1.4 4.3-3.3 5.6-5.5c.7-1.1 1.2-2.4 1.5-3.6c.2-.6 .3-1.3 .4-2c0-.3 .1-.7 .1-1s0-.7 0-1.1c0-.5 0-1-.1-1.5s-.1-1-.2-1.5c-.2-1-.5-1.9-.9-2.8c-.8-1.8-1.9-3.4-3.2-4.8c-2.7-2.7-6.5-4.4-10.7-4.4l-58.3 0c-3.4 0-6.4 2.1-7.5 5.3c-.1 .4-.3 .8-.4 1.2c-4.4 12.5-18.2 19-30.6 14.6s-19-18.2-14.6-30.6zM224 336c0-17.7 14.3-32 32-32c8.8 0 16.8 3.6 22.6 9.4c2.9 2.9 5.2 6.3 6.9 10.2c.8 1.9 1.4 3.9 1.9 6c.2 1 0 2.1 .5 3.2c.1 .8 .1 1.6 .1 1.6l0 1.7c0 1.1 0 1.4 0 1.7c0 .5-.1 1.1-.1 1.6c-.1 1.1-.3 2.1-.5 3.2c-.4 2.1-1.1 4.1-1.9 6c-1.6 3.8-4 7.3-6.9 10.2c-5.8 5.8-13.8 9.4-22.6 9.4c-17.7 0-32-14.3-32-32z"/>
        <path fill="currentColor" class="fa-primary" d="M222.6 112c-23.7 0-44.8 14.9-52.8 37.3l-.4 1.2c-4.4 12.5 2.1 26.2 14.6 30.6s26.2-2.1 30.6-14.6l.4-1.2c1.1-3.2 4.2-5.3 7.5-5.3l58.3 0c8.4 0 15.1 6.8 15.1 15.1c0 5.4-2.9 10.4-7.6 13.1l-44.3 25.4c-7.5 4.3-12.1 12.2-12.1 20.8l0 13.5c0 13.3 10.7 24 24 24c13.1 0 23.8-10.5 24-23.6l32.3-18.5c19.6-11.3 31.7-32.2 31.7-54.8c0-34.9-28.3-63.1-63.1-63.1l-58.3 0zM256 368a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
    </g>
    </svg>`.trim(),
  
  graph: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <g class="fa-duotone-group" fill="currentColor">
        <path fill="#aeb3bb"  class="fa-secondary" d="M160 80c0-26.5 21.5-48 48-48l32 0c26.5 0 48 21.5 48 48l0 352c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48l0-352z"/>
        <path fill="currentColor" class="fa-primary" d="M368 96c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0zM48 224c-26.5 0-48 21.5-48 48L0 432c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-160c0-26.5-21.5-48-48-48l-32 0z"/>
    </g>
    </svg>`.trim(),
  
  stories: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <g class="fa-duotone-group" >
        <path fill="#aeb3bb" class="fa-secondary" d="M48 104c0 13.3 10.7 24 24 24l368 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L72 80c-13.3 0-24 10.7-24 24zM96 24c0 13.3 10.7 24 24 24l272 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L120 0C106.7 0 96 10.7 96 24z"/>
        <path fill="currentColor" class="fa-primary" d="M448 160c35.3 0 64 28.7 64 64l0 224c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 224c0-35.3 28.7-64 64-64l384 0z"/>
    </g>
    </svg>`.trim(),
  
  video: `
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
        class="w-4 h-4 text-[#4E5156]" aria-hidden="true" focusable="false">
    <path fill="currentColor" d="M64 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l384 0c17.7 0 32-14.3 32-32l0-256c0-17.7-14.3-32-32-32L64 96zM224 176l160 96L224 368l0-192z"/>
    </svg>`.trim(),
  
  image:`
    <svg aria-hidden="true" focusable="false" viewBox="0 0 512 512"
         xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4E5156]">
      <g>
        <path fill="#aeb3bb"
          d="M0 96C0 60.7 28.7 32 64 32h384c35.3 0 64 28.7 64 64v320c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zm64 48a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm2.4 258.4c4 8.3 12.4 13.6 21.6 13.6h96h32h208c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4z"/>
        <path fill="currentColor"
          d="M323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96h32h208c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176z"/>
      </g>
    </svg>`.trim(),
};


function iconHtml(name: string): string {
  if (!name) return '';
  const key = (name.toLowerCase()) as IconKey;
  return (svgs[key] ?? '');
}

function iconsCellHtml(names: string[] = []): string {
  if (!names.length) return '<span style="color:red">NO FEATURES</span>';
  
  const visible = names.slice(0, 3).map(n => iconHtml(n)).filter(Boolean);
  const hidden = names.slice(3);
  
  if (hidden.length === 0) {
    return `<div class="flex items-center gap-1">${visible.join(' ')}</div>`;
  }
  
  return `<div class="flex items-center gap-1">${visible.join(' ')} <b style="color:blue">+${hidden.length}</b></div>`;
}






const displayRows = computed(() =>
state.trackedKeyword.map(r => ({
  ...r,
  keyword: keywordCellHtml(r),
  lastUpdate:formatYMDtoDDMonYYYY(r.lastUpdate),
  location:convertToLocation(r.location),
  serpFeatures:iconsCellHtml(r.serpFeatures.icons || []),
}))
)

// ✅ Fetch description when component loads
const fetchDescription = async () => {
  try {
    const token = localStorage.getItem("token");
    const { data } = await axios.get(`/api/krt-sites/${state.site.id}/description`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    state.site.description = data.description || "";
    state.site.title = data.name || state.site.title;   // <-- use DB "name"
  } catch (err) {
    console.error("❌ Failed to fetch description", err.response?.data || err);
  }
};

// ✅ Update description
const updateDescription = async () => {
  try {
    const token = localStorage.getItem("token");
    
    const { data } = await axios.put(
    `/api/krt-sites/${state.site.id}/description`,
    { description: state.site.description },
    {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    }
    );
    
    state.site.description = data.description;
    state.editing = false;
  } catch (err) {
    console.error("❌ Failed to update description", err.response?.data || err);
  }
};

const overviewChartSeries = ref<any[]>([]);

const fetchOverview = async () => {
  try {
    const token = localStorage.getItem("token");
    const { data } = await axios.get(`/api/site-overview/${state.site.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    
    console.log("The data is",data);
    
    
    
    state.metrics = data.metrics;
    
    // ✅ Get the latest date from API data
    // ✅ Get the earliest and latest date from API data
    const sorted = [...data.historical_positions].sort(
    (a, b) => new Date(a.date).getTime() - new Date(b.date).getTime()
    );
    
    let allDates: string[] = [];
    if (sorted.length) {
      // instead of only last 30 days → take full span
      const firstDate = new Date(sorted[0].date);   // earliest record
      const lastDate  = new Date(sorted[sorted.length - 1].date); // latest record
      
      // Generate full daily timeline
      allDates = getDatesBetween(firstDate, lastDate);
    }
    
    
    
    
    state.graphTypes = [
    {
      type: 'keyword',
      graphs: [{
        type: chartTypes.stack_bar,
        name: 'Historical Positions',
        record: [
        { label: "Highest Rank", color: "#fbbf24", data: mergeHistoricalData(allDates, data.historical_positions, "pos_1") },
        { label: "Hyper Traffic", color: "#fb923c", data: mergeHistoricalData(allDates, data.historical_positions, "pos_2_3") },
        { label: "Traffic", color: "#ef4444", data: mergeHistoricalData(allDates, data.historical_positions, "pos_4_10") },
        { label: "Striking Distance", color: "#ec4899", data: mergeHistoricalData(allDates, data.historical_positions, "pos_11_20") },
        { label: "Developmental", color: "#3b82f6", data: mergeHistoricalData(allDates, data.historical_positions, "pos_21_50") },
        { label: "Deep Traffic", color: "#6366f1", data: mergeHistoricalData(allDates, data.historical_positions, "pos_51_100") },
        ]
      }]
    },
    {
      type: 'top10',
      graphs: [{
        type: chartTypes.stack_bar,
        name: 'Keywords in Top 10',
        record: [
        {
          label: "TOP10",
          color: "#15803d",
          data: allDates.map(d => {
            const found = data.historical_positions.find(h => h.date === d);
            return { x: d, y: found ? (Number(found.pos_1) + Number(found.pos_2_3) + Number(found.pos_4_10)) : 0 };
          })
        }
        ]
      }]
    },
    {
      type: 'position',
      graphs: [{
        type: chartTypes.stack_bar,
        name: 'Avg Position',
        record: [
        {
          label: "Average Position",
          color: "#d97706",
          data: allDates.map(d => {
            const found = data.historical_positions.find(h => h.date === d);
            return { x: d, y: found ? Number(found.avg_position) : 0 };
          })
        }
        ]
      }]
    }
    ];
  } catch (err) {
    console.error("❌ Failed to fetch overview", err);
  }
};




function formatSearchIntent(intent: string | null) {
  if (!intent || intent === "-") {
    return `<span class="text-gray-500 text-xs">-</span>`;
  }

  const val = intent.toLowerCase();
  const map: Record<string, { label: string; color: string }> = {
    informational: { label: "Informational", color: "bg-blue-900/40 text-blue-300 border border-blue-700" },
    transactional: { label: "Transactional", color: "bg-purple-900/40 text-purple-300 border border-purple-700" },
    commercial: { label: "Commercial", color: "bg-green-900/40 text-green-300 border border-green-700" },
    navigational: { label: "Navigational", color: "bg-orange-900/40 text-orange-300 border border-orange-700" },
    i: { label: "Informational", color: "bg-blue-900/40 text-blue-300 border border-blue-700" },
    t: { label: "Transactional", color: "bg-purple-900/40 text-purple-300 border border-purple-700" },
    c: { label: "Commercial", color: "bg-green-900/40 text-green-300 border border-green-700" },
    n: { label: "Navigational", color: "bg-orange-900/40 text-orange-300 border border-orange-700" }
  };

  const conf = map[val] || { label: intent, color: "bg-gray-800 text-gray-300 border border-gray-600" };

  return `<span class="px-3 py-1 rounded-full text-xs font-medium ${conf.color}">
    ${conf.label}
  </span>`;
}



const isTableLoading = ref(false);
const isCompetitorsLoading = ref(false);
const allKeywordHistoryByKeyword = ref<any[]>([]);

// ✅ Fetch Keywords by site_id
// Fetch keywords from backend
const fetchKeywords = async () => {
  try {
    isTableLoading.value = true;
    const token = localStorage.getItem("token");
    const { data } = await axios.get(
    `/api/krt-sites/${state.site.id}/keywords`,
    { headers: { Authorization: `Bearer ${token}` } }
    );
    keywordsApiData.value = data.keywords;
    console.log("Data", data);
    
    console.log("Keywords Data",data.keywords);
    console.log("Tracked Keywords",trackedKeywordRows);
    // ✅ Location mapping (DataForSEO codes)
    const locationMap: Record<string, number> = {
      "United States": 2840,
      "Canada": 2124,
    };
    
    // ✅ Build payload from API response
    const payload = data.keywords.map((k: any) => ({
      keyword: k.keyword,
      location_code: 2840, // Default to 2840 (US)
      language_code: "en",
    }));
    
    console.log("🚀 Sending payload to fetchCompetitors:", payload);
    
    
    // ✅ Build the bulk payload
    const second_payload = {
      site_id: state.site.id, 
    };
    
    console.log("Second Payload Send",second_payload);
    // ✅ Send in bulk to backend API
    const metricsRes = await axios.post("/api/keyword-tracker-metrics", second_payload, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    
    console.log("Metrics Data",metricsRes.data.data);
    
    if (Array.isArray(metricsRes.data.data)) {
      trackedKeywordRows.value = metricsRes.data.data.map((k: any, i: number) => ({
        id: i + 1,
        keyword: k.keyword,
        url: k.url || "-",
        created_at: k.created_at || '',
        estimated_traffic: k.estimated_traffic ?? 0,
        search_intent: formatSearchIntent(k.main_intent) || "-",
        starting_position: k.starting_position ?? null,
        current_position: k.position ?? null,
        historical: (k.monthly_searches || []).map(m => m.search_volume),
        serp_features: (k.serp_item_types || []).map((s: string) => serpTypeMap[s] || ""),
        search_volume: k.search_volume ?? "-",
        code: "US",
        location: k.location || "Unknown",
        code: k.location === "Canada" ? "CA" : k.location === "United States" ? "US" : "NA",
        last_update: formatYMDtoDDMonYYYY(k.created_at),
        search_visibility: k.search_visibility,
        device: k.device || "desktop"
      }));
      const allKeywordHistory = metricsRes.data.latestResults;
      allKeywordHistoryByKeyword.value = allKeywordHistory;
      
    } else {
      console.error("⚠️ Unexpected response format:", metricsRes.data);
    }
    
    fetchCompetitors(payload);
    
  } catch (err: any) {
    console.error("❌ Failed to fetch keywords", err.response?.data || err);
  }finally {
    isTableLoading.value = false;  // stop loader
  }
};


// ✅ Fetch competitors from Laravel
const fetchCompetitors = async (payload: any[]) => {
  if (!payload.length) return;
  console.log("🚀 Payload sent:", payload);
  
  try {
    const token = localStorage.getItem("token");
    isCompetitorsLoading.value = true;
    
    const { data } = await axios.post(
    `/api/serp-competitors`,
    {
      site_id: state.site.id,
      keywords: payload
    },
    { headers: { Authorization: `Bearer ${token}` } }
    );
    
    console.log("Response Fetch", data);
    competitors.value = data.data || [];
  } catch (err: any) {
    console.error("❌ Failed to fetch competitors", err.response?.data || err);
  } finally {
    isCompetitorsLoading.value = false;
  }
};


const trackedKeywordHeaders = [
"keyword",
"search_intent",
"starting_position",
"current_position",
"historical",
"serp_features",
"search_volume",
"location",
"last_update",
];

const trackedKeywordRows = ref<any[]>([]);
const activeFilter = ref<string | null>(null);
// Options for each filter
const filterOptions = {
  keyword: {
    type: "text", // input field
    options: ["Contains", "Exclude"]
  },
  location: {
    type: "list", // country list
    options: [
    { label: "United States", flag: "🇺🇸" },
    { label: "Canada", flag: "🇨🇦" },
    { label: "Australia", flag: "🇦🇺" },
    { label: "United Kingdom", flag: "🇬🇧" },
    { label: "Germany", flag: "🇩🇪" }
    ]
  },
  position: {
    type: "radio",
    options: ["Greater than", "Less than", "Equals", "Not equals"]
  },
  searchVolume: {
    type: "radio",
    options: ["Greater than", "Less than"]
  },
  keywordMovement: {
    type: "radio",
    options: ["Up", "Down", "Unchanged"]
  },
  serpFeatures: {
    type: "radio",
    options: [
    "People also ask",
    "Related searches",
    "Video",
    "Images",
    "Organic",
    "Paid"
    ]
  }
};


onMounted(() => {
  fetchDescription();
  fetchOverview();
  fetchKeywords();
  
});





</script>

<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
    <template #header>
      
      <button @click="goBack" class="focus:outline-none flex items-center gap-3 text-[#a3a4a4] text-medium font-semibold">
        <svg class="h-5 w-5 cursor-pointer" fill="currentColor" viewBox="0 0 448 512">
          <path
          d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
        </svg>
        <span>Back to sites</span>
      </button>
      <div class="flex justify-between items-center font-normal ">
        <div class="flex-1 flex gap-2.5 items-center">
          <img
          :src="`https://www.google.com/s2/favicons?domain_url=${state.site.title}&sz=40`"
          alt=""
          class="w-10 h-10 object-cover"/>
          <div>
            <h1 class="text-lg font-semibold p-0 m-0">{{ state.site.title }}</h1>
            <!-- <div v-if="!!!state.site.description" class="flex gap-1 items-baseline">
              <div class="text-[#a3a4a4] text-sm">Add Project description</div>
              <button @click="editProjectDescription"><svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="pencil" class="svg-inline--fa fa-pencil w-3" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="#fff" style="cursor: pointer;"><path fill="currentColor" d="M36.4 360.9L13.4 439 1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1L73 498.6l78.1-23c10.4-3 20.1-8 28.6-14.5l.3 .2 .5-.8c1.4-1.1 2.7-2.2 4-3.3c1.4-1.2 2.7-2.5 4-3.8L492.7 149.3c21.9-21.9 24.6-55.6 8.2-80.5c-2.3-3.5-5.1-6.9-8.2-10L453.3 19.3c-25-25-65.5-25-90.5 0L58.6 323.5c-2.5 2.5-4.9 5.2-7.1 8l-.8 .5 .2 .3c-6.5 8.5-11.4 18.2-14.5 28.6zM383 191L197.4 376.6l-49.6-12.4-12.4-49.6L321 129 383 191zM97 358.9l7.7 31c2.1 8.6 8.9 15.3 17.5 17.5l31 7.7-7.4 11.2c-2.6 1.4-5.3 2.6-8.1 3.4l-23.4 6.9L59.4 452.6l16.1-54.8 6.9-23.4c.8-2.8 2-5.6 3.4-8.1L97 358.9zM315.3 218.7c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0l-96 96c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0l96-96z"></path></svg></button>
            </div> -->
            <!-- Editable Description -->
            <div class="text-[#a3a4a4] text-sm flex gap-2 items-center">
              <template v-if="!state.editing">
                <span>{{ state.site.description || 'Add Project description' }}</span>
                <button @click="state.editing = true" class="text-blue-400">✏️</button>
              </template>
              <template v-else>
                <input v-model="state.site.description" type="text"
                class="border rounded px-2 py-1 text-black w-64" />
                <button @click="updateDescription" class="bg-green-500 px-3 py-1 text-white rounded">Save</button>
                <button @click="state.editing = false" class="bg-gray-400 px-3 py-1 text-white rounded">Cancel</button>
              </template>
            </div>
            <div class="text-[#a3a4a4] text-sm">Last Updated : {{ state.site.lastUpdated }} 
              <button @click="updatekeywordsdata" :disabled="isCrawling">
                <svg 
                aria-hidden="true" 
                focusable="false" 
                data-prefix="far" 
                data-icon="rotate-right" 
                class="w-3"
                :class="{ 'animate-spin text-blue-500': isCrawling }" 
                xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 512 512">
                <path fill="currentColor" 
                d="M371.2 122.9C340.3 96.2 300 80 256 80C158.8 80 80 158.8 80 256s78.8 176 176 176c39.7 0 76.2-13.1 105.6-35.2c10.6-8 25.6-5.8 33.6 4.8s5.8 25.6-4.8 33.6C353 463.3 306.4 480 256 480C132.3 480 32 379.7 32 256S132.3 32 256 32c57.3 0 109.6 21.5 149.2 56.9l30.5-30.5c6.6-6.6 15.6-10.3 25-10.3C480.2 48 496 63.8 496 83.3L496 200c0 13.3-10.7 24-24 24l-116.7 0c-19.5 0-35.3-15.8-35.3-35.3c0-9.4 3.7-18.3 10.3-25l40.8-40.8zm76.8-9L385.9 176l62.1 0 0-62.1z"/>
              </svg>
            </button>
          </div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <!-- <button @click="openSettings" class="bg-[rgba(78,81,86,0.5019607843)] rounded-md text-base text-[#f2f2f5] flex gap-2 w-28 py-1 justify-center items-center">
          <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="gears" class="svg-inline--fa fa-gears w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" color="currentColor"><path fill="currentColor" d="M308.5 135.3c7.1-6.3 9.9-16.2 6.2-25c-2.3-5.3-4.8-10.5-7.6-15.5L304 89.4c-3-5-6.3-9.9-9.8-14.6c-5.7-7.6-15.7-10.1-24.7-7.1l-28.2 9.3c-10.7-8.8-23-16-36.2-20.9L199 27.1c-1.9-9.3-9.1-16.7-18.5-17.8C173.9 8.4 167.2 8 160.4 8l-.7 0c-6.8 0-13.5 .4-20.1 1.2c-9.4 1.1-16.6 8.6-18.5 17.8L115 56.1c-13.3 5-25.5 12.1-36.2 20.9L50.5 67.8c-9-3-19-.5-24.7 7.1c-3.5 4.7-6.8 9.6-9.9 14.6l-3 5.3c-2.8 5-5.3 10.2-7.6 15.6c-3.7 8.7-.9 18.6 6.2 25l22.2 19.8C32.6 161.9 32 168.9 32 176s.6 14.1 1.7 20.9L11.5 216.7c-7.1 6.3-9.9 16.2-6.2 25c2.3 5.3 4.8 10.5 7.6 15.6l3 5.2c3 5.1 6.3 9.9 9.9 14.6c5.7 7.6 15.7 10.1 24.7 7.1l28.2-9.3c10.7 8.8 23 16 36.2 20.9l6.1 29.1c1.9 9.3 9.1 16.7 18.5 17.8c6.7 .8 13.5 1.2 20.4 1.2s13.7-.4 20.4-1.2c9.4-1.1 16.6-8.6 18.5-17.8l6.1-29.1c13.3-5 25.5-12.1 36.2-20.9l28.2 9.3c9 3 19 .5 24.7-7.1c3.5-4.7 6.8-9.5 9.8-14.6l3.1-5.4c2.8-5 5.3-10.2 7.6-15.5c3.7-8.7 .9-18.6-6.2-25l-22.2-19.8c1.1-6.8 1.7-13.8 1.7-20.9s-.6-14.1-1.7-20.9l22.2-19.8zM112 176a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zM504.7 500.5c6.3 7.1 16.2 9.9 25 6.2c5.3-2.3 10.5-4.8 15.5-7.6l5.4-3.1c5-3 9.9-6.3 14.6-9.8c7.6-5.7 10.1-15.7 7.1-24.7l-9.3-28.2c8.8-10.7 16-23 20.9-36.2l29.1-6.1c9.3-1.9 16.7-9.1 17.8-18.5c.8-6.7 1.2-13.5 1.2-20.4s-.4-13.7-1.2-20.4c-1.1-9.4-8.6-16.6-17.8-18.5L583.9 307c-5-13.3-12.1-25.5-20.9-36.2l9.3-28.2c3-9 .5-19-7.1-24.7c-4.7-3.5-9.6-6.8-14.6-9.9l-5.3-3c-5-2.8-10.2-5.3-15.6-7.6c-8.7-3.7-18.6-.9-25 6.2l-19.8 22.2c-6.8-1.1-13.8-1.7-20.9-1.7s-14.1 .6-20.9 1.7l-19.8-22.2c-6.3-7.1-16.2-9.9-25-6.2c-5.3 2.3-10.5 4.8-15.6 7.6l-5.2 3c-5.1 3-9.9 6.3-14.6 9.9c-7.6 5.7-10.1 15.7-7.1 24.7l9.3 28.2c-8.8 10.7-16 23-20.9 36.2L315.1 313c-9.3 1.9-16.7 9.1-17.8 18.5c-.8 6.7-1.2 13.5-1.2 20.4s.4 13.7 1.2 20.4c1.1 9.4 8.6 16.6 17.8 18.5l29.1 6.1c5 13.3 12.1 25.5 20.9 36.2l-9.3 28.2c-3 9-.5 19 7.1 24.7c4.7 3.5 9.5 6.8 14.6 9.8l5.4 3.1c5 2.8 10.2 5.3 15.5 7.6c8.7 3.7 18.6 .9 25-6.2l19.8-22.2c6.8 1.1 13.8 1.7 20.9 1.7s14.1-.6 20.9-1.7l19.8 22.2zM464 304a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"></path></svg>
          <span>Settings</span>
        </button>
        <button @click="shareProject" class="bg-[rgba(78,81,86,0.5019607843)] rounded-md text-base text-[#f2f2f5] flex gap-2 w-28 py-1 justify-center items-center">
          <span>Share</span>
        </button> -->
      </div>
    </div>
    <!-- Metric Cards -->
    <!-- Metric Cards (Rounded gradient style) -->
<div class="flex items-center gap-3 mt-6">
  <div
    v-for="(tab, idx) in allTabs"
    :key="tab.key"
    @click="activeTab = tab.key"
    :class="[
      'flex items-center justify-between gap-3 px-5 py-2 rounded-[12px] cursor-pointer transition-all duration-200 border',
      activeTab === tab.key
        ? 'bg-gradient-to-b from-[#E8E8EC] to-[#C8C8D4] border-[#E0E0EA] text-[#1A1A2B] shadow-[inset_0_-1px_3px_rgba(0,0,0,0.15)]'
        : 'bg-[#1A1A2B] border-[#2A2A3C] text-[#D1D1D5] hover:bg-[#24243A]'
    ]"
  >
    <span class="text-sm font-medium whitespace-nowrap">
      {{ tab.name }}
    </span>
    <span
      :class="[
        'text-sm font-semibold px-2.5 py-0.5 rounded-[8px] shadow-sm border',
        activeTab === tab.key
          ? 'bg-[#F8F8FA] text-[#1A1A2B] border-[#D0D0DC]'
          : 'bg-[#2A2A3C] text-[#E5E7EB] border-[#3A3A4C]'
      ]"
    >
      {{ tab.value }}
    </span>
  </div>
</div>


    <div v-if="isGraphLoading" class="absolute inset-0 flex items-center justify-center z-50">
      <div class="animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-blue-500"></div>
    </div>
    <GraphPanel
    :graphs="state.graphTypes"
    :type="activeTab"
    :height="360"
    />
  </template>
  <template #content>
    <div class="mt-10">
      <h2 class="text-lg font-semibold mb-3 text-white">Tracked keywords</h2>
      
      <!-- Filters Card -->
      <div class="bg-[#131327] shadow rounded-lg p-4 mb-6">
        <h2 class="text-base text-white font-semibold mb-3">Filters</h2>
        
        <!-- Row 1: Device Filters + Buttons on Right -->
        <div class="flex justify-between items-center mb-4">
          <!-- Left: Device Filters -->
          
          <div class="flex gap-2">
            <button
            v-for="key in ['desktop', 'mobile']"
            :key="key"
            @click="setDevice(key)"
            :disabled="['localPack','localSearch'].includes(key)"
            :class="[
            'px-4 py-1.5 rounded-md border text-sm flex items-center gap-2 font-medium transition-all duration-200',
            ['localPack','localSearch'].includes(key)
            ? 'bg-gray-700 border-gray-600 text-gray-400 cursor-not-allowed'
            : (activeDevice === key
            ? 'bg-[#E6E6EA] text-[#1A1A2B] border border-transparent'
            : 'bg-[#1A1A2B] text-[#9CA3AF] border border-transparent hover:text-white')
            ]"
            >
           {{ formatDeviceName(key) }}
          </button>
        </div>
        <!-- Right: Action Buttons -->
        <!-- Replace your current Date Filter and Export section with this -->
      <div class="flex justify-end items-center gap-2 mt-2">
  <!-- Date Range Filter -->
  <div class="relative">
    <button
      @click="showDateDropdown = !showDateDropdown"
      class="flex items-center gap-2 px-3 py-2 rounded-md text-sm 
             bg-[#1A1A2B] text-[#E5E7EB] border border-[#2A2A3C] 
             hover:bg-[#22223A] transition-all duration-150"
    >
      <!-- Calendar Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
           stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
        <line x1="16" y1="2" x2="16" y2="6"></line>
        <line x1="8" y1="2" x2="8" y2="6"></line>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg>
      <span>{{ selectedRange }}</span>
      <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
      </svg>
    </button>

    <!-- Dropdown -->
    <div
      v-if="showDateDropdown"
      class="absolute right-0 mt-1 min-w-[12rem] bg-[#1A1A2B] border border-[#2A2A3C] text-[#E5E7EB]
             rounded-md shadow-lg p-3 z-50"
    >
      <ul class="text-sm space-y-1 mb-2">
        <li
          v-for="preset in ['All time','Last 1 Month','Last 3 Months','Last 1 Year']"
          :key="preset"
          class="px-2 py-1 rounded cursor-pointer hover:bg-[#2A2A3C]"
          :class="{ 'bg-[#2563EB] text-white': selectedRange === preset }"
          @click="selectedRange = preset; applyRange()"
        >
          {{ preset }}
        </li>
      </ul>

      <!-- Custom range -->
      <div class="flex gap-2 mb-3">
        <input
          type="date"
          v-model="startDate"
          class="border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 text-sm text-[#E5E7EB] flex-1"
        />
        <input
          type="date"
          v-model="endDate"
          class="border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 text-sm text-[#E5E7EB] flex-1"
        />
      </div>

      <div class="flex justify-end gap-2">
        <button
          @click="showDateDropdown = false"
          class="px-3 py-1 text-sm border border-[#2A2A3C] rounded hover:bg-[#22223A]"
        >
          Cancel
        </button>
        <button
          @click="applyRange"
          class="px-3 py-1 text-sm bg-[#2563EB] text-white rounded hover:bg-[#1E4ED8]"
        >
          Apply
        </button>
      </div>
    </div>
  </div>

  <!-- Export CSV -->
  <button
    @click="exportData"
    class="flex items-center gap-2 bg-[#2563EB] hover:bg-[#1E4ED8] text-white 
           px-4 py-2 rounded-md text-sm font-medium shadow-sm"
  >
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
    </svg>
    Export CSV
  </button>
</div>

</div>

<!-- Row 2: Search Filters + Keyword Movement (All on One Row) -->
<!-- Filters row -->
<div class="flex justify-end flex-wrap gap-2 mt-4 mb-4">

    <!-- === Keyword === -->
    <div class="relative">
      <button
        @click="toggleFilter('keyword')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.keyword
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.keyword">
          Keyword: <span class="font-semibold">{{ tempFilters.keyword.value }}</span>
          <button @click.stop="clearFilter('keyword')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>Keyword ▼</template>
      </button>

      <div v-if="activeFilter==='keyword'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <label class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" value="contains" v-model="tempFilters.keyword.mode"> Contains
        </label>
        <input v-model="tempFilters.keyword.value"
               placeholder="Enter keyword"
               class="w-full border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 mb-2 text-sm text-[#E5E7EB]">
        <label class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" value="exclude" v-model="tempFilters.keyword.mode"> Exclude
        </label>
        <button @click="applyFilter('keyword')"
                class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm w-full">
          Apply Filter
        </button>
      </div>
    </div>

    <!-- === Location === -->
    <div class="relative">
      <button
        @click="toggleFilter('location')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.location
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.location">
          {{ tempFilters.location }}
          <button @click.stop="clearFilter('location')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>Location ▼</template>
      </button>

      <div v-if="activeFilter==='location'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <input v-model="tempFilters.location" placeholder="Search location..."
               class="w-full border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 mb-2 text-sm text-[#E5E7EB]">
        <ul class="space-y-2 max-h-40 overflow-y-auto">
          <li v-for="loc in locationOptions.filter(l =>
                l.label.toLowerCase().includes((tempFilters.location||'').toLowerCase()))"
              :key="loc.label">
            <button @click="applyLocation(loc.label)"
                    class="flex w-full text-sm hover:bg-[#22223A] px-2 py-1 rounded text-left">
              {{loc.label}}
            </button>
          </li>
        </ul>
      </div>
    </div>

    <!-- === Position === -->
    <div class="relative">
      <button
        @click="toggleFilter('position')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.position
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.position">
          Pos: <span class="font-semibold">{{ tempFilters.position.value }}</span>
          <button @click.stop="clearFilter('position')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>Position ▼</template>
      </button>

      <div v-if="activeFilter==='position'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <label v-for="opt in ['greater','less','equals','not-equals']"
               :key="opt" class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" :value="opt" v-model="tempFilters.position.operator"> {{opt}}
        </label>
        <input v-if="tempFilters.position.operator"
               v-model.number="tempFilters.position.value"
               type="number" placeholder="Enter position"
               class="w-full border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 text-sm text-[#E5E7EB]">
        <button @click="applyFilter('position')"
                class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm w-full mt-2">
          Apply Filter
        </button>
      </div>
    </div>

    <!-- === Search Volume === -->
    <div class="relative">
      <button
        @click="toggleFilter('searchVolume')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.searchVolume
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.searchVolume">
          Vol: <span class="font-semibold">{{ tempFilters.searchVolume.value }}</span>
          <button @click.stop="clearFilter('searchVolume')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>Search Volume ▼</template>
      </button>

      <div v-if="activeFilter==='searchVolume'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <label v-for="opt in ['greater','less']" :key="opt" class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" :value="opt" v-model="tempFilters.searchVolume.operator"> {{opt}}
        </label>
        <input v-if="tempFilters.searchVolume.operator"
               v-model.number="tempFilters.searchVolume.value"
               type="number" placeholder="Enter volume"
               class="w-full border border-[#2A2A3C] bg-[#0F0F1A] rounded px-2 py-1 text-sm text-[#E5E7EB]">
        <button @click="applyFilter('searchVolume')"
                class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm w-full mt-2">
          Apply Filter
        </button>
      </div>
    </div>

    <!-- === SERP Features === -->
    <div class="relative">
      <button
        @click="toggleFilter('serpFeatures')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.serpFeatures
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.serpFeatures">
          SERP: <span class="font-semibold">{{ tempFilters.serpFeatures }}</span>
          <button @click.stop="clearFilter('serpFeatures')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>SERP Features ▼</template>
      </button>

      <div v-if="activeFilter==='serpFeatures'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <label v-for="opt in ['People also ask','Related searches','Video','Images','Organic','Paid']"
               :key="opt" class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" :value="opt" v-model="tempFilters.serpFeatures"> {{opt}}
        </label>
        <button @click="applyFilter('serpFeatures')"
                class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm w-full mt-2">
          Apply Filter
        </button>
      </div>
    </div>

    <!-- === Keyword Movement === -->
    <div class="relative">
      <button
        @click="toggleFilter('movement')"
        class="border border-[#2A2A3C] rounded-md px-4 py-2 text-sm flex items-center gap-2 transition-all"
        :class="[
          appliedFilters.movement
            ? 'bg-purple-500/20 border-purple-500 text-purple-300'
            : 'bg-[#1A1A2B] text-[#E5E7EB] hover:bg-[#22223A]'
        ]"
      >
        <template v-if="appliedFilters.movement">
          Move: <span class="font-semibold capitalize">{{ tempFilters.movement }}</span>
          <button @click.stop="clearFilter('movement')" class="ml-1 text-gray-400 hover:text-red-500">✕</button>
        </template>
        <template v-else>Keyword Movement ▼</template>
      </button>

      <div v-if="activeFilter==='movement'"
           class="absolute right-0 z-50 mt-1 bg-[#1A1A2B] text-white border border-[#2A2A3C]
                  rounded-md shadow-md w-56 p-3">
        <label v-for="(label,key) in {
          up:'↑ Up',down:'↓ Down',unchanged:'= Unchanged','not-ranking':'✖ Not Ranking',all:'All'}"
               :key="key" class="flex items-center gap-2 text-sm mb-2">
          <input type="radio" :value="key" v-model="tempFilters.movement">
          <span :class="{
            'text-green-400':key==='up',
            'text-red-400':key==='down',
            'text-gray-400':key==='unchanged',
            'text-gray-500':key==='not-ranking',
            'text-purple-400':key==='all'}">
            {{label}}
          </span>
        </label>
        <div class="flex justify-between mt-3">
          <button @click="applyFilter('movement')"
                  class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm">
            Apply
          </button>
          <button @click="activeFilter=null"
                  class="px-3 py-1 rounded text-sm border border-[#2A2A3C] hover:bg-[#22223A]">
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>



<div class="relative">
  <div 
  v-if="isTableLoading" 
  class="absolute inset-0 flex items-center justify-center z-50"
  >
  <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-500"></div>
</div>
<!-- TABLE -->
<Pagination :items="filteredKeywordRows" v-slot="{ paged }">
  <StickyTable
  :headers="trackedKeywordHeaders"
  :rows="paged || []"
  :sticky-columns="1"
  :row-actions="false"
  >
  <!-- Keyword cell -->
  <template #cell-keyword="{ row }">
    <span @click="openSidebar(row)" class="cursor-pointer text-blue-600 hover:underline">
      {{ row.keyword }}
    </span>
  </template>
  
  <template #cell-search_intent="{ row }">
    <span v-html="row.search_intent"></span>
  </template>
  
  
  <!-- Location cell -->
  <template #cell-location="{ row }">
    <div class="flex items-center gap-1">
      <span v-html="getLocationLogo(row.country_code)"></span>
      <span>{{ row.location }}</span>
    </div>
  </template>
  
  <!-- SERP Features cell -->
  <template #cell-serp_features="{ row }">
    <div class="flex gap-1">
      <span v-for="icon in row.serp_features" v-html="iconHtml(icon)" />
    </div>
  </template>
  
  
  <template #cell-historical="{ row }">
    <div v-if="row.starting_position !== null && row.current_position !== null">
      <div class="flex items-center gap-2">
        <!-- Sparkline -->
        <apexchart
        type="line"
        height="30"
        width="80"
        :options="{
          chart: { sparkline: { enabled: true } },
          stroke: { 
            curve: 'smooth', 
            width: 2,
            colors: row.current_position < row.starting_position 
            ? ['#16a34a'] // green if improved
            : row.current_position > row.starting_position
            ? ['#dc2626'] // red if dropped
            : ['#9ca3af'] // gray if unchanged
          },
          tooltip: { enabled: false },
          grid: { show: false },
          xaxis: { labels: { show: false }, axisBorder: { show: false }, axisTicks: { show: false } },
          yaxis: { labels: { show: false }, reversed: true } // 👈 reversed so rank #1 is top
        }"
        :series="[{
          name: 'Trend',
          data: [
          { x: 'Start', y: row.starting_position },
          { x: 'End',   y: row.current_position }
          ]
        }]"
        />
        
        <!-- Movement label -->
        <span v-if="row.current_position < row.starting_position" class="text-green-500 text-xs font-semibold">
          ↑ {{ row.starting_position - row.current_position }}
        </span>
        <span v-else-if="row.current_position > row.starting_position" class="text-red-500 text-xs font-semibold">
          ↓ {{ row.current_position - row.starting_position }}
        </span>
        <span v-else class="text-gray-400 text-xs">=</span>
      </div>
    </div>
    <span v-else class="text-gray-400">-</span>
  </template>
  
  
  
  
  
</StickyTable>
</Pagination>
</div>
</div>
</div>
<!-- Competitors by Search Visibility (Dark Theme) -->
<div class="mt-10 bg-[#131327] rounded-lg shadow-lg">
  <h2 class="text-lg font-semibold text-white p-4">
    Competitors by Search Visibility
  </h2>
  
  <div class="relative bg-[#0F1020] rounded-b-lg">
    <div
    v-if="isCompetitorsLoading"
    class="absolute inset-0 flex items-center justify-center bg-black/40 backdrop-blur-sm z-50"
    >
    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#7056D8]"></div>
  </div>
  
  <Pagination :items="competitorRows" v-slot="{ paged }" :show-page-size-dropdown="true">
    <StickyTable
    :headers="competitorHeaders"
    :rows="paged"
    :sticky-columns="1"
    :row-actions="false"
    class="text-gray-300"
    >
    <!-- URL -->
    <template #cell-url="{ row }">
      <a
      :href="row.url.replace(/<[^>]*>/g, '')"
      target="_blank"
      rel="noreferrer"
      class="text-[#4DA3FF] hover:text-[#81C7FF] underline"
      v-html="row.url"
      ></a>
    </template>
    
    <!-- Position -->
    <template #cell-position="{ row }">
      <span class="text-gray-200">{{ row.position }}</span>
    </template>
    
    <!-- Keywords -->
    <template #cell-keywords="{ row }">
      <span class="text-gray-300">{{ row.keywords }}</span>
    </template>
    
    <!-- Visibility -->
    <template #cell-visibility="{ row }">
      <div class="flex items-center gap-2" v-html="row.visibility"></div>
    </template>
  </StickyTable>
</Pagination>
</div>
</div>


<KRTSiteDetailsModal 
v-if="showSiteSettingsModal"
:site="state.site"
@close="showSiteSettingsModal = false"
/>


</template>

</OverlappingContentWrapper>

<!-- Sidebar -->
<!-- Sidebar (Dark Theme) -->
<transition name="slide">
  <div
    v-if="showSidebar"
    class="fixed top-0 right-0 w-[75%] h-full bg-[#0F1020] text-[#E5E7EB] shadow-2xl z-50 overflow-y-auto border-l border-[#1E2030]"
  >
    <!-- Header -->
    <div class="flex justify-between items-center p-4 border-b border-[#1E2030] bg-[#131327]">
      <h2 class="text-lg font-semibold text-white">
        {{ selectedKeyword?.keyword }}
      </h2>
      <div class="flex gap-2">
        <button
          @click="closeSidebar"
          class="text-gray-400 hover:text-white transition"
        >
          ✕
        </button>
      </div>
    </div>

    <!-- Chart Section -->
    <div class="p-6">
      <div class="bg-[#131327] rounded-xl shadow-lg p-4 border border-[#1E2030]">
        <h3 class="font-medium mb-4 text-[#E5E7EB]">
          Keyword Position Historical Data Chart
        </h3>

        <div class="h-72">
          <apexchart
  type="bar"
  height="280"
  :options="{
    chart: {
      toolbar: { show: false },
      background: 'transparent',
    },
    grid: {
      borderColor: '#1E2030',
      strokeDashArray: 4,
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: '55%',
        borderRadius: 4,
        endingShape: 'rounded',
      },
    },
    xaxis: {
      categories: sidebarData.map(d => d.date),
      labels: { style: { colors: '#9CA3AF' } },
      axisBorder: { color: '#2A2C3F' },
      axisTicks: { color: '#2A2C3F' },
    },
    yaxis: {
      reversed: true,
      title: { text: 'Position', style: { color: '#9CA3AF' } },
      labels: { style: { colors: '#9CA3AF' } },
      axisBorder: { color: '#2A2C3F' },
      axisTicks: { color: '#2A2C3F' },
    },
    fill: {
      type: 'gradient',
      gradient: {
        shade: 'dark',
        type: 'vertical',
        gradientToColors: ['#4F8BFF'],
        opacityFrom: 0.9,
        opacityTo: 0.3,
        stops: [0, 100],
      },
    },
    colors: ['#4F8BFF'],
    tooltip: {
      theme: 'dark',
      custom: function({ series, seriesIndex, dataPointIndex, w }) {
        const point = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
        return `
          <div class='p-2 bg-[#1A1B2D] rounded text-[#E5E7EB] text-sm'>
            <b>${point.x}</b><br/>
            Position: ${point.y}<br/>
            Search Volume: ${point.meta.volume}<br/>
            Estimated Traffic: ${point.meta.traffic}
          </div>
        `;
      },
    },
  }"
  :series="chartSeries"
/>

        </div>
      </div>
    </div>

    <!-- Table Section -->
    <div class="p-6">
      <div class="bg-[#131327] rounded-xl shadow-lg p-4 border border-[#1E2030]">
        <h3 class="font-medium mb-3 text-white">Keyword Details</h3>
        <table class="w-full border-collapse text-sm">
          <thead>
            <tr class="bg-[#1A1B2D] text-[#9CA3AF]">
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">Date</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">Position</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">Estimated Traffic</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">Search Volume</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">Search Visibility</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">SF</th>
              <th class="p-3 text-left font-medium border-b border-[#1E2030]">URL</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(row, i) in sidebarData"
              :key="i"
              class="hover:bg-[#1A1B2D] transition-colors duration-150"
            >
              <td class="p-3 text-[#E5E7EB]">{{ row.date }}</td>
              <td class="p-3 text-[#E5E7EB]">{{ row.position }}</td>
              <td class="p-3 text-[#E5E7EB]">{{ row.traffic }}</td>
              <td class="p-3 text-[#E5E7EB]">{{ row.volume }}</td>
              <td class="p-3 text-[#E5E7EB]">{{ row.visibility }}</td>
              <td class="p-3 text-[#E5E7EB]">{{ row.sf }}</td>
              <td class="p-3 text-[#E5E7EB]">
                <a
                  :href="row.url"
                  target="_blank"
                  rel="noreferrer"
                  class="text-[#4DA3FF] hover:text-[#81C7FF] underline"
                >
                  {{ row.url }}
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</transition>


</template>
<style setup>

button.bg-\[\#E4D2FF\] {
  box-shadow: 0 0 10px rgba(124, 58, 237, 0.4);
}


.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}

.group:hover .group-hover\:block {
  display: block;
}

.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}



</style>