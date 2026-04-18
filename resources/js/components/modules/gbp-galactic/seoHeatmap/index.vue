<template>
  <div class="relative h-screen max-w-screen bg-white">
    <!-- MAP BACKGROUND -->
    <div class="absolute top-0 left-0 right-0 bottom-0 z-0">
      <CustomGoogleMap class="h-full w-full" :address="displayedBusinessAddress" :is-interactable="true"
        :is-marker="true" :zoom="12" :grid-enabled="false" :show-scan-circle="false" />
    </div>

    <!-- BLUR/WHITE OVERLAY -->
    <!-- <div
      class="absolute top-0 left-0 right-0 bottom-0 bg-[linear-gradient(125deg,_rgba(255,255,255,1)_0%,_rgba(255,255,255,1)_20%,_rgba(255,255,255,0.9)_40%,_rgba(255,255,255,0.5)_55%,_rgba(255,255,255,0.2)_100%)] z-10"
      style="pointer-events: none"></div> -->
    <div
      class="absolute top-0 left-0 right-0 bottom-0 bg-[linear-gradient(90deg,_rgba(11,11,31,1)_40%,_rgba(11,11,31,0.95)_50%,_rgba(11,11,31,0.75)_100%,_rgba(11,11,31,0.5)_40%,_rgba(11,11,31,0.25)_20%,_rgba(11,11,31,0.1)_100%)] z-10"
      style="pointer-events: none"></div>



    <!-- LOCAL SEO HEATMAP SECTION -->
    <div class="absolute z-20 w-full p-4 sm:p-6 md:p-8">
      <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-3 md:max-w-[800px]">
          <div class="flex flex-col gap-2">
            <!-- TITLE -->
            <h1 class="font-[600] text-[28px] text-white leading-tight m-0 p-0">
              Local SEO Heatmap
            </h1>

            <!-- DESCRIPTION -->
            <div class="text-[16px] text-[#B0B0B0] font-[400] leading-relaxed">
              Research reveals that appearing in Google Maps is<br />
              the #1 best return on your SEO investment.
            </div>
          </div>

          <!-- BUSINESS SELECTOR -->
          <div class="bg-[#131327] rounded-[20px] p-6 flex flex-col gap-6  items-start justify-between shadow-lg">
            <div class="">
              <div class="flex items-center gap-3 p-2">
                <!-- <svg class="text-green-500 flex-shrink-0" width="30" height="30" fill="none">
              <path
                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                fill="currentColor" />
            </svg> -->
                <div class="flex-1">
                  <div class="font-semibold text-[20px] text-white">
                    {{ displayedBusinessName }}
                  </div>
                  <div class="text-[14px] mt-2 font-[400] text-[#EDEDEDCC]">{{ displayedBusinessAddress }}</div>
                </div>
              </div>

              <!-- Business Dropdown (if needed) -->
              <div v-if="businessDropdownOpen"
                class="absolute left-0 right-0 top-full mt-1 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                <!-- Add business list items here if needed -->
              </div>
            </div>



            <!-- SETTINGS ROW -->
            <div class="flex items-center gap-2 flex-wrap">

              <!-- KEYWORD INPUT -->
              <CustomDropdown :triggerText="keyword || 'Select keyword'" class="w-full sm:w-[300px]"
                panel-classes="bg-[#1C1C30] border-none text-white"
                trigger-classes="bg-[#1C1C30] border-none hover:bg-[#23233a] text-white text-[15px] py-3"
                trigger-text-class="text-white">
                <template #content="{ close }">
                  <div class="max-h-56 w-[290px]">
                    <div v-for="k in localKeywords" :key="k" @click="keyword = k; close();"
                      class="px-4 py-2 text-sm hover:bg-[#131327] cursor-pointer">
                      {{ k }}
                    </div>
                  </div>
                </template>
              </CustomDropdown>
              <!-- Layers Dropdown -->
              <CustomDropdown :triggerText="selectedLayer.label" class="w-1/2 sm:w-[150px]"
                panel-classes="bg-[#1C1C30] border-none text-white"
                trigger-classes="bg-[#1C1C30] border-none hover:bg-[#23233a] text-white text-[15px] py-3"
                trigger-text-class="text-white">
                <template #content="{ close }">
                  <div v-for="option in layerOptions" :key="option.n" @click="
                    selectedLayer = option;
                  close();
                  " class="px-4 py-2 text-sm hover:bg-[#131327] cursor-pointer w-[150px]">
                    {{ option.label }}
                  </div>
                </template>
              </CustomDropdown>

              <CustomDropdown :triggerText="selectedSize.label" class="w-1/2 sm:w-[150px]"
                panel-classes="bg-[#1C1C30] border-none text-white"
                trigger-classes="bg-[#1C1C30] border-none hover:bg-[#23233a] text-white text-[15px] py-3"
                trigger-text-class="text-white">
                <template #content="{ close }">
                  <div v-for="option in sizeOptions" :key="option.n" @click="
                    selectedSize = option;
                  close();
                  " class="px-4 py-2 text-sm hover:bg-[#131327] cursor-pointer w-[150px]">
                    {{ option.label }}
                  </div>
                </template>
              </CustomDropdown>

              <!-- Refresh Dropdown -->
              <CustomDropdown :triggerText="refreshFrequency" class="w-full sm:w-[200px]"
                panel-classes="bg-[#1C1C30] border-none text-white"
                trigger-classes="bg-[#1C1C30] border-none hover:bg-[#23233a] text-white text-[15px] py-3"
                trigger-text-class="text-white">
                <template #content="{ close }">
                  <div v-for="option in refreshOptions" :key="option" @click="
                    refreshFrequency = option;
                  close();
                  " class="px-4 py-2 text-sm hover:bg-[#131327] cursor-pointer w-[200px]">
                    {{ option }}
                  </div>
                </template>
              </CustomDropdown>

              <!-- Time Selector -->
              <CustomDropdown :triggerText="selectedTime" class="w-1/2 sm:w-[150px]"
                panel-classes="bg-[#1C1C30] border-none text-white"
                trigger-classes="bg-[#1C1C30] border-none hover:bg-[#23233a] text-white text-[15px] py-3"
                trigger-text-class="text-white">
                <template #content="{ close }">
                  <!-- make long lists scroll -->
                  <div class="max-h-56">
                    <div v-for="option in timeOptions" :key="option" @click="
                      selectedTime = option;
                    close();
                    " class="px-4 py-2 text-sm hover:bg-[#131327] cursor-pointer w-[150px]">
                      {{ option }}
                    </div>
                  </div>
                </template>
              </CustomDropdown>
            </div>

            <!-- RUN LOCAL SCAN BUTTON -->
            <div>
              <button @click="runLocalScan" :disabled="isLoading || hasExistingRow" :title="hasExistingRow
                ? 'A report for this business & keyword already exists.'
                : ''
                "
                class="w-full sm:w-auto bg-[#2B82F7] hover:bg-[#155dbb] text-white font-semibold text-sm p-2.5 rounded-lg shadow-md transition-all duration-200 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#86d996]">
                <svg width="20" height="20" fill="none">
                  <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" />
                  <path d="M10 6v4l2.5 2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                Run Local Scan
              </button>
            </div>
          </div>

        </div>

        <div
          class="bg-[#151529] shadow-lg z-30">
          <!-- <div class="border-b border-gray-200 p-3 flex items-center justify-between">
        <div class="flex gap-4">
          <select v-model="filterKeyword" class="text-sm border border-gray-300 rounded px-3 py-1.5 bg-white w-[200px]">
            <option value="" disabled>Select a keyword</option>
            <option value="Electrical services">
              Best electrical services near me
            </option>
            <option value="IT Solution">IT Solution in johar town</option>
            <option value="Digital marketing">Digital marketing agency</option>
          </select>

          <select v-model="filterAvgScore"
            class="text-sm border border-gray-300 rounded px-3 py-1.5 bg-white w-[200px]">
            <option value="" disabled>Select avg score</option>
            <option value="0-10">0-10</option>
            <option value="10-20">10-20</option>
            <option value="20+">20+</option>
          </select>
        </div>

        <button class="flex items-center gap-2 px-3 py-1.5 border border-gray-300 rounded hover:bg-gray-50 transition">
          <svg width="16" height="16" fill="none">
            <path d="M14 8.5v5a1.5 1.5 0 01-1.5 1.5h-10A1.5 1.5 0 011 13.5v-10A1.5 1.5 0 012.5 2h5"
              stroke="currentColor" stroke-width="1.5" />
            <path d="M11 1h4v4m-7 7L15 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
          </svg>
          <span class="text-sm font-medium">Export</span>
        </button>
      </div> -->

          <!-- Table -->
          <div class="overflow-x-auto overflow-y-auto max-h-[50vh] md:max-h-[800px]">
            <table class="w-full">
              <thead>
                <tr class=" bg-[#18182C]">
                  <!-- <th class="text-left px-4 w-12">
                <input type="checkbox" v-model="selectAll" @change="toggleSelectAll"
                  class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500" />
              </th> -->
                  <th class="text-left p-4 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">
                    Business
                  </th>
                  <th class="text-left p-4 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">
                    Keyword
                    <button class="ml-1 text-[#b0b0b0] hover:text-[#b0b0b0]"></button>
                  </th>
                  <th class="text-left p-4 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">
                    Avg.Rank
                    <button class="ml-1 text-[#b0b0b0] hover:text-[#b0b0b0]"></button>
                  </th>
                  <th class="text-left p-4 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">
                    Last Scan
                    <button class="ml-1 text-[#b0b0b0] hover:text-[#b0b0b0]"></button>
                  </th>
                  <th class="text-center p-4 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">
                    Action
                  </th>
                </tr>
              </thead>
              <tbody>
                <!-- loading state -->
                <tr v-if="isHeatMapLoading">
                  <td colspan="6" class="p-4">
                    <div class="w-1/2 mx-auto flex items-center justify-center">
                      <AiLoader />
                    </div>
                  </td>
                </tr>

                <template v-if="isTableShimmer">
                  <tr v-for="n in 2" :key="'shim-' + n" class="animate-pulse">
                    <td class="p-4">
                      <div class="h-4 w-40 bg-gray-200 rounded"></div>
                    </td>
                    <td class="p-4">
                      <div class="h-4 w-56 bg-gray-200 rounded"></div>
                    </td>
                    <td class="p-4">
                      <div class="h-4 w-8 bg-gray-200 rounded"></div>
                    </td>
                    <td class="p-4">
                      <div class="space-y-2">
                        <div class="h-3 w-24 bg-gray-200 rounded"></div>
                      </div>
                    </td>
                    <td class="p-4 text-center">
                      <div class="h-7 w-14 bg-gray-200 rounded"></div>
                    </td>
                  </tr>
                </template>

                <tr v-for="(item, index) in tableData" :key="index" class=" hover:bg-[#0B0B1F] transition">
                  <!-- <td class="p-4">
                <input type="checkbox" v-model="item.selected"
                  class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500" />
              </td> -->
                  <td class="p-4">
                    <div class="flex items-start gap-2">
                      <div class="font-medium text-sm text-white break-words">
                        {{ item.business }}
                      </div>
                    </div>
                  </td>
                  <td class="p-4">
                    <div class="text-sm text-white break-words">{{ item.keyword }}</div>
                  </td>
                  <td class="p-4">
                    <div v-if="item.status === 'running'" class="flex items-center gap-2">
                      <div class="h-4 w-12 bg-gray-200 rounded animate-pulse"></div>
                    </div>

                    <div v-else class="flex items-center gap-2">
                      <span class="inline-block w-2 h-2 rounded-full"
                        :class="item.score === 'NR' ? 'bg-red-500' : 'bg-orange-500'"></span>
                      <span class="text-sm font-medium" :class="item.score === 'NR' ? 'text-gray-500' : 'text-white'">
                        {{ item.score }}
                      </span>
                    </div>
                  </td>

                  <!-- Last Scan / Settings -->
                  <td class="p-4">
                    <template v-if="item.status !== 'running'">
                      <div class="text-xs text-white">
                        <div>{{ item.lastScan }}</div>
                        <!-- <div class="text-gray-500">{{ item.settings }}</div> -->
                      </div>
                    </template>
                    <template v-else>
                      <div class="space-y-2 animate-pulse">
                        <div class="h-3 w-24 bg-gray-200 rounded"></div>
                        <div class="h-3 w-40 bg-gray-200 rounded"></div>
                      </div>
                    </template>
                  </td>

                  <!-- Action -->
                  <td class="p-4 text-center">
                    <template v-if="item.status !== 'running'">
                      <div class="inline-flex items-center gap-2">
                        <button @click="viewDetails(item)"
                          class="inline-flex items-center gap-2 text-white hover:text-blue-700 font-medium text-sm disabled:opacity-60 bg-[#18182C] rounded-[10px] py-2.5 px-4 hover:bg-[#23233a] transition">
                          <span>View</span>
                        </button>

                        <button @click="deleteKeyword(item)" :disabled="isDeleting(item.id)"
                          class="inline-flex items-center gap-2 text-white font-medium text-sm disabled:opacity-60 bg-[#18182C] hover:bg-[#23233a] rounded-[10px] py-2.5 px-3 transition"
                          title="Delete keyword">
                          <svg v-if="!isDeleting(item.id)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                              d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                            <path d="M10 11v6M14 11v6" />
                          </svg>
                          <svg v-else class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                          </svg>
                        </button>
                      </div>
                    </template>
                    <template v-else>
                      <div class="h-7 w-14 bg-gray-200 rounded animate-pulse mx-auto"></div>
                    </template>
                  </td>

                </tr>

                <tr v-if="!isTableShimmer && tableData.length === 0">
                  <td colspan="6" class="p-4">
                    <div class="w-1/2 mx-auto text-center text-sm text-gray-500">
                      No reports found. Run a scan to generate results.
                    </div>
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


<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import CustomGoogleMap from "../../../common/CustomGoogleMap.vue";
import { useRouter } from "vue-router";
import CustomDropdown from "../../../common/CustomDropdown.vue";
import { useHeatmapStore } from "../../../../store/heatMap";
import apiService from "../../../../services/apiService";
import { handleResponse } from "../../../../services/responseHandler";
import AiLoader from "@/components/loader/aiLoader.vue";
import { useNetworkStore } from "@/store/network";
import { useBusinessStore } from "../../../../store/useBusinessStore";
import { useAuthStore } from "@/store/auth";
import axios from 'axios'

// ---- Static Business Data ----
// const businessName = ref("Wired Up Electrical Services");
// const businessAddress = ref("41 Mott St, New York, NY 10013, USA");
const businessDropdownOpen = ref(false);
const isHeatMapLoading = ref(false)
const user = JSON.parse(localStorage.getItem("user") || "{}");
const businessName = user?.business_name;
const businessAddress = user?.business_address;

// ---- Router / Store / UI state ----
const router = useRouter();
const network = useNetworkStore();
const heatmapStore = useHeatmapStore();
const isLoading = ref(false);
const isTableShimmer = ref(false)

// NEW: business/auth stores to mirror Q&A logic
const businessStore = useBusinessStore();
const authStore = useAuthStore();

// helper copied from Q&A component (fallback to authStore, then original local value)
function formatBusinessAddressFromStore(business) {
  if (!business || !business.storefrontAddress) return authStore?.user?.business_address || businessAddress;
  const addr = business.storefrontAddress;
  const parts = [];
  if (addr.addressLines && addr.addressLines.length > 0) parts.push(...addr.addressLines);
  if (addr.locality) parts.push(addr.locality);
  if (addr.administrativeArea) parts.push(addr.administrativeArea);
  if (addr.postalCode) parts.push(addr.postalCode);
  if (addr.regionCode) parts.push(addr.regionCode);
  return parts.length > 0 ? parts.join(", ") : (authStore?.user?.business_address || businessAddress || "---");
}

const firstBusiness = computed(() => {
  return (businessStore.businesses && businessStore.businesses[0]) || {};
});

// computed name/address used in template and map, with requested fallback to original local vars
const displayedBusinessName = computed(() =>
  firstBusiness.value?.title ||
  authStore?.user?.business_name ||
  businessName ||
  "—"
);




const displayedBusinessAddress = computed(() => {
  const addr = formatBusinessAddressFromStore(firstBusiness.value);
  return addr && addr !== "---"
    ? addr
    : (authStore?.user?.business_address || businessAddress || "");
});

const localKeywords = computed(() => {
  const raw = authStore?.user?.keywords?.local_keywords || "";
  return raw
    .split(",")
    .map(s => s.trim())
    .filter(Boolean);
});

// ---- Form Data ----
const keyword = ref("");
const miles = ref(3);
const refreshFrequency = ref("Refresh Monthly");

// ---- Filters (kept for your template) ----
const filterKeyword = ref("");
const filterAvgScore = ref("");

// ---- Layers ----
const layerOptions = ref([
  { n: 3, label: "3 layers" },
  { n: 5, label: "5 layers" },
  { n: 7, label: "7 layers" },

]);

const sizeOptions = ref([
  { n: 1, label: "1 mile" },
  { n: 2, label: "2 miles" },
  { n: 3, label: "3 miles" },
  { n: 4, label: "4 miles" },
  { n: 5, label: "5 miles" },
  { n: 6, label: "6 miles" },
  { n: 7, label: "7 miles" },
  { n: 8, label: "8 miles" },
  { n: 9, label: "9 miles" },
  { n: 10, label: "10 miles" },
]);

const selectedLayer = ref(layerOptions.value[0]); // default to 3 layers
const selectedSize = ref(sizeOptions.value[2]); // default to 3 miles

// ---- Refresh & Time ----
const refreshOptions = ref(["Refresh Monthly", "Refresh Weekly"]);
const selectedTime = ref("9 AM");
const timeOptions = ref(
  Array.from({ length: 24 }, (_, i) => {
    const hour12 = i % 12 === 0 ? 12 : i % 12; // 0->12, 13->1, etc.
    const period = i < 12 ? "AM" : "PM";
    return `${hour12} ${period}`;
  })
);

// ---- TABLE DATA comes from STORE (persists across navigation) ----
const localRows = ref([]);
const tableData = computed(() => localRows.value ?? []);

// select-all UI (referenced by template)
const selectAll = ref(false);
function toggleSelectAll() {
  tableData.value.forEach((row) => (row.selected = selectAll.value));
}

// ---- Navigation to details ----
function viewDetails(item) {
  const id = item?.raw.id;

  console.log("Navigating to details for report ID:", id);

  router.push({
    name: "local-seo-heatmap-view",
    params: { id: String(id) }
  });
}

const hasExistingRow = computed(() =>
  tableData.value.some(
    (r) => r.business === businessName.value && r.keyword === keyword.value
  )
);

function addHoursToTime(timeStr, hoursToAdd = 3) {
  const [rawHour, period] = timeStr.split(" ");
  let hour = parseInt(rawHour);
  let minute = 0;

  if (isNaN(hour)) return "Invalid Time";

  // Convert to 24-hour format
  if (period === "PM" && hour !== 12) hour += 12;
  if (period === "AM" && hour === 12) hour = 0;

  // Start time
  const start = new Date();
  start.setHours(hour, minute, 0, 0);

  // End time
  const end = new Date(start);
  end.setHours(start.getHours() + hoursToAdd);

  // Format both times as HH:mm AM/PM
  const format = (d) =>
    d.toLocaleTimeString([], {
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    }).toUpperCase();;

  return `${format(start)} - ${format(end)}`;
}

const deletingIds = ref(new Set())
const isDeleting = (id) => deletingIds.value.has(Number(id))
async function deleteKeyword(item) {
  const id = Number(item && item.id)
  if (!id) return
  try {
    deletingIds.value.add(id)
    await axios.delete(`/api/seo-heatmap/keywords/${id}`, {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        Accept: 'application/json',
      },
    })
    await loadKeywordsToTable()
  } catch (e) {
    console.error('Delete keyword failed', e)
  } finally {
    deletingIds.value.delete(id)
  }
}

// async function runLocalScan() {
//   const dayNames = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

//   const user = JSON.parse(localStorage.getItem("user") || "{}");
//   const profileId = user?.profile_id;
//   isLoading.value = true;

//   const gridCount = selectedLayer.value?.n ?? 3;
//   const gridSize = `${gridCount}x${gridCount}`;
//   const isWeekly = refreshFrequency.value.toLowerCase().includes("weekly");
//   const schedule = refreshFrequency.value.toLowerCase().replace("refresh ", "");

//   const payload = {
//     grid_size: gridSize,
//     grid_point_spacing: `${selectedSize.value?.n}mi`,
//     keyword: keyword.value,
//     schedule,
//     ...(isWeekly ? { day_of_week: dayNames[new Date().getDay()] } : { day_of_month: 1 }),
//     run_time: addHoursToTime(selectedTime.value),
//     profile_id: profileId,
//   };


//   console.log(payload)

//   try {
//     // First API: Create report
//     const createRes = await handleResponse(apiService.createHeatMap(payload));
//     if (!createRes?.success) {
//       network.setError(createRes?.error || createRes?.message || "Report creation failed", {
//         headline: "Report creation failed.",
//         autoHideMs: 3000,
//       });
//       console.warn("❌ Report creation failed:", createRes?.error);
//       return;
//     }

//     const reportId = createRes?.data?.data?.report_id;
//     const trackingId = createRes?.data?.data?.tracking_id;

//     if (!trackingId) {
//       console.warn("⚠️ Missing reportId or trackingId.");
//       return;
//     }

//     isTableShimmer.value = true;
//     await loadKeywordsToTable();

//     const POLL_MS = 5000;
//     const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
//     const fetchHeatmapOnce = async (id) => handleResponse(apiService.getHeatMapReport(String(id)));

//     isHeatMapLoading.value = true;
//     let reportRes = null;
//     try {
//       while (true) {
//         const res = await fetchHeatmapOnce(trackingId);
//         if (!res?.success) {
//           throw new Error(res?.message || "Heatmap status request failed");
//         }

//         const statusRaw = res?.data?.data?.heatmap_data?.status ?? "";
//         const status = String(statusRaw).toLowerCase();

//         if (status === "finished") {
//           await loadKeywordsToTable();
//           reportRes = res;
//           break;
//         }

//         if (status === "failed" || status === "error" || status === "cancelled") {
//           throw new Error(`Job ${statusRaw || "failed"}.`);
//         }

//         await sleep(POLL_MS);
//       }

//     } catch (e) {
//       network.setError(e?.message || e || "Unable to fetch heatmap status", {
//         headline: "Heatmap polling error.",
//         autoHideMs: 3000,
//       });
//       return;
//     } finally {
//       isHeatMapLoading.value = false;
//     }
//   } catch (e) {
//     console.error("🔥 Error in runLocalScan:", e);
//   } finally {
//     isLoading.value = false;
//   }
// }


// ====================== list all keywords for profile on mount ======================

// under other refs
const hasSeenFirstHeatmapResponse = ref(false)
const hasLoadedKeywordsOnce = ref(false)
const hasLoadedKeywordsOnFinish = ref(false)

async function runLocalScan() {
  const dayNames = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

  const user = JSON.parse(localStorage.getItem("user") || "{}");
  const profileId = user?.profile_id;

  // reset per-run flags
  hasSeenFirstHeatmapResponse.value = false;
  hasLoadedKeywordsOnce.value = false;
  hasLoadedKeywordsOnFinish.value = false


  // show loader IMMEDIATELY on click
  isHeatMapLoading.value = true;
  isLoading.value = true; // disable button

  const gridCount = selectedLayer.value?.n ?? 3;
  const gridSize = `${gridCount}x${gridCount}`;
  const isWeekly = refreshFrequency.value.toLowerCase().includes("weekly");
  const schedule = refreshFrequency.value.toLowerCase().replace("refresh ", "");

  const payload = {
    grid_size: gridSize,
    grid_point_spacing: `${selectedSize.value?.n}mi`,
    keyword: keyword.value,
    schedule,
    ...(isWeekly ? { day_of_week: dayNames[new Date().getDay()] } : { day_of_month: 1 }),
    run_time: addHoursToTime(selectedTime.value),
    profile_id: profileId,
  };

  try {
    // 1) Create report
    const createRes = await handleResponse(apiService.createHeatMap(payload));
    if (!createRes?.success) {
      isHeatMapLoading.value = false; // stop loader on error
      network.setError(createRes?.error || createRes?.message || "Report creation failed", {
        headline: "Report creation failed.",
        autoHideMs: 3000,
      });
      return;
    }

    const trackingId = createRes?.data?.data?.tracking_id;
    if (!trackingId) {
      console.warn("⚠️ Missing trackingId.");
      isHeatMapLoading.value = false; // stop loader if we can't poll
      return;
    }

    // 2) Poll getHeatMapReport
    const POLL_MS = 10000;
    const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
    const fetchHeatmapOnce = async (id) => handleResponse(apiService.getHeatMapReport(String(id)));

    try {
      while (true) {
        const res = await fetchHeatmapOnce(trackingId);

        // 👇 STOP the AI loader on the VERY FIRST response
        if (!hasSeenFirstHeatmapResponse.value) {
          hasSeenFirstHeatmapResponse.value = true;
          isHeatMapLoading.value = false; // stop showing AiLoader row

          // 👇 Call list-profile-keywords ONCE (no polling)
          if (!hasLoadedKeywordsOnce.value) {
            hasLoadedKeywordsOnce.value = true;
            await loadKeywordsToTable();
          }
        }

        if (!res?.success) {
          throw new Error(res?.message || "Heatmap status request failed");
        }

        const statusRaw = res?.data?.data?.heatmap_data?.status ?? "";
        const status = String(statusRaw).toLowerCase();

        if (status === "finished") {
          if (!hasLoadedKeywordsOnFinish.value) {
            hasLoadedKeywordsOnFinish.value = true
            await loadKeywordsToTable()
          }
          // keep behavior: polling ends here (DO NOT call loadKeywordsToTable again)
          break;
        }

        if (["failed", "error", "cancelled"].includes(status)) {
          throw new Error(`Job ${statusRaw || "failed"}.`);
        }

        await sleep(POLL_MS);
      }
    } catch (e) {
      isHeatMapLoading.value = false; // safety
      network.setError(e?.message || e || "Unable to fetch heatmap status", {
        headline: "Heatmap polling error.",
        autoHideMs: 3000,
      });
      return;
    }
  } catch (e) {
    console.error("🔥 Error in runLocalScan:", e);
  } finally {
    isLoading.value = false; // re-enable button
  }
}




function fmt(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr.replace(" ", "T"));
  return isNaN(d.getTime()) ? "" : d.toISOString().slice(0, 10);
}

async function loadKeywordsToTable() {
  try {
    isTableShimmer.value = true;
    const localUser = JSON.parse(localStorage.getItem("user") || "{}");
    const profileId = authStore?.user?.profile_id ?? localUser?.profile_id ?? 161;

    const res = await handleResponse(apiService.getHeatmapKeywords(profileId));
    if (!res?.success) {
      network.setError(res?.message || "Failed to fetch keywords list", {
        headline: "Load keywords failed.",
        autoHideMs: 3000,
      });
      return;
    }

    const items = Array.isArray(res?.data?.data) ? res.data.data : [];

    const rows = items.map((k) => {
      const status = (k?.run_data?.status || "").toLowerCase();
      const avg = k?.run_data?.summary?.avg_rank;
      const score =
        typeof avg === "number" && isFinite(avg) ? Number(avg.toFixed(1)) : "NR";

      return {
        selected: false,
        business: displayedBusinessName.value,
        keyword: k?.keyword || "",
        score,
        lastScan: fmt(k?.run_data?.end_date) || fmt(k?.run_data?.start_date) || "",
        settings: `${k?.grid_size || ""}, ${k?.grid_point_spacing || ""}${status ? ` • ${status}` : ""}`,
        status,
        report_id: k?.brightlocal_report_id,
        tracking_id: k?.last_run_id,
        raw: k,
        id: k?.id,
      };
    });

    localRows.value = rows;

  } catch (e) {
    console.error("Failed to load keywords list:", e);
    network.setError("Unable to load keywords.", {
      headline: "Network error",
      autoHideMs: 3000,
    });
  } finally {
    isTableShimmer.value = false;
  }
}




function onDocumentClick(e) {
  if (businessDropdownOpen.value && !e.target.closest(".business-selector")) {
    businessDropdownOpen.value = false;
  }
}
onMounted(() => {
  businessStore.loadFromCache()
  document.addEventListener("mousedown", onDocumentClick);
  loadKeywordsToTable();

});
onUnmounted(() => {
  document.removeEventListener("mousedown", onDocumentClick);
});
</script>

<style scoped>
/* Base styles */
.settings-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex-wrap: wrap;
}

/* Large screens (default) */
@media (min-width: 1024px) {
  .settings-row {
    flex-direction: row;
  }
}

/* Medium screens */
@media (max-width: 1023px) {
  .settings-row {
    flex-direction: column;
    align-items: stretch;
  }

  /* Make dropdowns full width */
  :deep(.w-\[300px\]),
  :deep(.w-\[200px\]),
  :deep(.w-\[150px\]) {
    width: 100% !important;
  }

  /* Adjust table padding */
  .overflow-x-auto {
    padding: 0 1rem;
  }

  /* Business section adjustments */
  .p-8 {
    padding: 1.5rem !important;
  }

  /* Adjust spacing for dropdowns */
  .flex.flex-col.gap-3>* {
    margin-bottom: 0.75rem;
  }
}

/* Small screens */
@media (max-width: 768px) {

  /* Main content padding */
  .p-8 {
    padding: 1rem !important;
  }

  /* Make main container full width */
  .max-w-\[800px\] {
    max-width: 100% !important;
  }

  /* Adjust business selector padding */
  .bg-\[#131327\] {
    padding: 1rem !important;
  }

  /* Stack table content vertically */
  .overflow-x-auto {
    margin: 0 0.5rem;
  }

  /* Adjust table cell padding */
  td,
  th {
    padding: 0.75rem !important;
  }

  /* Make business info text smaller */
  .text-\[28px\] {
    font-size: 22px !important;
  }

  .text-\[20px\] {
    font-size: 16px !important;
  }

  .text-\[16px\] {
    font-size: 14px !important;
  }

  .text-\[14px\] {
    font-size: 12px !important;
  }

  /* Adjust bottom table position */
  .bottom-\[13\%\] {
    bottom: 5% !important;
  }

  .w-\[96\%\] {
    width: 92% !important;
  }

  /* Make table scrollable horizontally on very small screens */
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }

  /* Adjust action buttons for better touch targets */
  button {
    min-height: 40px;
    min-width: 44px;
  }

  .inline-flex.items-center.gap-2 {
    gap: 0.5rem !important;
  }
}

/* Extra small screens */
@media (max-width: 640px) {

  /* Stack all dropdowns */
  .flex.items-center.gap-2.flex-wrap {
    flex-direction: column;
    align-items: stretch;
    gap: 0.75rem !important;
  }

  /* Full width buttons */
  button {
    width: 100%;
  }

  /* Adjust table text size */
  .text-sm {
    font-size: 0.75rem !important;
  }

  /* Better touch targets for mobile */
  .p-4 {
    padding: 0.75rem !important;
  }
}
</style>
