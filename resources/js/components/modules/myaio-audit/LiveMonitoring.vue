<template>
  <div class="min-h-screen">
    <!-- Header -->
    <div class="p-4 min-h-[200px]">
      <div class="flex items-center text-white">
        <button class="mr-4 p-2 hover:bg-slate-700 rounded">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512">
            <path
              d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"
            />
          </svg>
        </button>
        <div>
          <h2 class="text-xl font-semibold">
            {{ totalAlerts }} Alerts Detected
          </h2>
          <div class="text-gray-300 text-sm">{{ websiteInfo.domain }}</div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="p-6 bg-gray-500">
      <div class="max-w-7xl mx-auto bg-white mt-[-60px] rounded-lg p-2">
        <!-- Search Bar -->
        <div class="px-2 py-2">
          <div class="relative max-w-md">
            <div
              class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
            >
              <svg
                class="w-5 h-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </div>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search alert"
              class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
            />
          </div>
        </div>

        <!-- Alerts Table -->
        <div class="rounded-lg">
          <!-- Loading -->
          <div v-if="loading" class="py-24 flex items-center justify-center">
            <AiLoader />
          </div>
          <!-- No Data -->
          <div
            v-else-if="hasNoData"
            class="py-24 flex flex-col items-center justify-center text-center"
          >
            <svg
              class="w-12 h-12 text-gray-300"
              viewBox="0 0 24 24"
              fill="currentColor"
            >
              <path d="M3 5h18v2H3zM3 11h18v2H3zM3 17h12v2H3z" />
            </svg>
            <h3 class="mt-4 text-base font-semibold text-gray-900">
              No live monitor data
            </h3>
            <p class="mt-1 text-sm text-gray-500">
              We didn’t find any alerts for
              <span class="font-medium">{{ websiteInfo.domain }}</span> yet.
            </p>
            <div class="mt-6 flex items-center gap-3">
              <button
                @click="fetchAlerts"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700"
              >
                Refresh
              </button>
            </div>
          </div>

          <!-- Data Table -->
          <div v-else class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
              <thead class="bg-gray-50">
                <tr>
                  <th
                    class="sticky left-5 bg-gray-50 px-6 py-2 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider min-w-80"
                  >
                    Alert
                  </th>
                  <th
                    class="px-6 py-2 text-center text-xs font-semibold text-gray-900 uppercase tracking-wider cursor-pointer hover:bg-gray-100 w-32"
                    @click="sortBy('detected')"
                  >
                    <div class="flex items-center justify-center">
                      Detected
                      <div class="ml-1 flex flex-col">
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"
                          />
                        </svg>
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
                          />
                        </svg>
                      </div>
                    </div>
                  </th>
                  <th
                    class="px-6 py-2 text-center text-xs font-semibold text-gray-900 uppercase tracking-wider cursor-pointer hover:bg-gray-100 w-24"
                    @click="sortBy('affected')"
                  >
                    <div class="flex items-center justify-center">
                      Affected
                      <div class="ml-1 flex flex-col">
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"
                          />
                        </svg>
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
                          />
                        </svg>
                      </div>
                    </div>
                  </th>
                  <th
                    class="px-6 py-2 text-center text-xs font-semibold text-gray-900 uppercase tracking-wider cursor-pointer hover:bg-gray-100 w-24"
                    @click="sortBy('reverted')"
                  >
                    <div class="flex items-center justify-center">
                      Reverted
                      <div class="ml-1 flex flex-col">
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"
                          />
                        </svg>
                        <svg
                          class="w-3 h-3 text-gray-900"
                          viewBox="0 0 1024 1024"
                          fill="currentColor"
                        >
                          <path
                            d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
                          />
                        </svg>
                      </div>
                    </div>
                  </th>
                  <th class="px-6 py-2 w-32"></th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr
                  v-for="alert in filteredAlerts"
                  :key="alert.id"
                  class="hover:bg-gray-50 cursor-pointer"
                >
                  <td
                    class="sticky left-0 bg-white px-6 py-2 whitespace-nowrap"
                  >
                    <div class="flex items-center">
                      <component
                        :is="getAlertIcon(alert.type)"
                        class="w-5 h-5 mr-3"
                        :class="getAlertIconColor(alert.type)"
                      />
                      <span class="text-sm font-medium text-gray-900">
                        {{ alert.message }}
                      </span>
                    </div>
                  </td>
                  <td class="px-6 py-2 whitespace-nowrap text-center">
                    <span class="text-sm text-gray-900">{{
                      formatDate(alert.detected)
                    }}</span>
                  </td>
                  <td class="px-6 py-2 whitespace-nowrap text-center">
                    <span class="text-sm text-gray-900">
                      {{ alert.affected }}
                      {{ alert.affected === 1 ? "page" : "pages" }}
                    </span>
                  </td>
                  <td class="px-6 py-2 whitespace-nowrap text-center">
                    <span v-if="alert.reverted" class="text-sm text-gray-900">
                      {{ formatDate(alert.reverted) }}
                    </span>
                    <span v-else class="text-sm italic text-gray-400"
                      >None</span
                    >
                  </td>
                  <td class="px-6 py-2 whitespace-nowrap text-center">
                    <button
                      @click.stop="openDrawer(alert)"
                      class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                    >
                      View Pages
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div class="my-6 ml-6 mr-3 flex items-center justify-between">
          <div class="text-sm text-gray-700">
            {{ paginationText }}
          </div>
          <div class="flex items-center space-x-2">
            <button
              :disabled="currentPage === 1"
              @click="currentPage--"
              class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
              </svg>
            </button>

            <span
              class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md"
            >
              {{ currentPage }}
            </span>

            <button
              :disabled="currentPage >= totalPages"
              @click="currentPage++"
              class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z" />
              </svg>
            </button>

            <select
              v-model="itemsPerPage"
              class="ml-4 text-sm border border-gray-300 rounded-md bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option :value="25">25 / page</option>
              <option :value="50">50 / page</option>
              <option :value="100">100 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ===== Side Drawer (like your screenshot) ===== -->
    <transition name="slide">
      <div v-if="drawerOpen" class="fixed inset-0 z-[999]">
        <!-- backdrop -->
        <div class="absolute inset-0 bg-black/40" @click="closeDrawer"></div>

        <!-- panel -->
        <aside
          class="absolute right-0 top-0 h-full w-full sm:w-[980px] bg-white shadow-2xl flex flex-col"
        >
          <!-- header -->
          <div
            class="flex items-center justify-between border-b px-4 sm:px-6 py-4"
          >
            <div class="flex items-center gap-3">
              <button
                @click="closeDrawer"
                class="p-2 -ml-2 rounded hover:bg-gray-100"
                aria-label="Close"
              >
                <svg class="w-5 h-5" viewBox="0 0 384 512" fill="currentColor">
                  <path
                    d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"
                  />
                </svg>
              </button>
              <h3 class="text-lg sm:text-xl font-semibold text-gray-900">
                {{ drawerTitle }}
              </h3>
            </div>

            <button
              @click="exportDrawer"
              class="inline-flex items-center gap-2 px-3 py-1.5 rounded border text-sm text-gray-700 hover:bg-gray-50"
            >
              <svg class="w-4 h-4" viewBox="0 0 384 512" fill="currentColor">
                <path
                  d="M64 480c-8.8 0-16-7.2-16-16V48c0-8.8 7.2-16 16-16H224V128c0 17.7 14.3 32 32 32H336V464c0 8.8-7.2 16-16 16H64zM256 0c17 0 33.3 6.7 45.3 18.7l64 64C377.3 94.7 384 111 384 128H288c-17.7 0-32-14.3-32-32V0z"
                />
              </svg>
              Export
            </button>
          </div>

          <!-- table -->
          <div class="p-4 sm:p-6">
            <div class="border rounded-md overflow-hidden">
              <div
                class="grid grid-cols-12 bg-gray-50 text-[12px] font-semibold text-gray-700 px-4 py-3"
              >
                <div class="col-span-6">PAGE</div>
                <div class="col-span-2 text-center">IMPORTANCE</div>
                <div class="col-span-2 text-center">STATUS</div>
                <div class="col-span-2">BROKEN</div>
              </div>

              <div
                v-for="(row, idx) in drawerRows"
                :key="idx"
                class="grid grid-cols-12 items-center px-4 py-4 border-t text-sm"
              >
                <!-- PAGE -->
                <div class="col-span-6">
                  <a
                    :href="row.page"
                    target="_blank"
                    class="text-blue-600 hover:underline break-all"
                  >
                    {{ row.page }}
                  </a>
                  <svg
                    class="w-3 h-3 inline-block ml-1 text-gray-400"
                    viewBox="0 0 320 512"
                    fill="currentColor"
                  >
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
                    />
                  </svg>
                </div>

                <!-- IMPORTANCE -->
                <div class="col-span-2 text-center">
                  <span
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-600"
                  >
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    {{ row.importance }}
                  </span>
                </div>

                <!-- STATUS -->
                <div class="col-span-2 text-center">
                  <span
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full"
                    :class="row.statusClass"
                  >
                    <span
                      class="w-2 h-2 rounded-full"
                      :class="row.dotClass"
                    ></span>
                    {{ row.statusText }}
                  </span>
                </div>

                <!-- BROKEN -->
                <div class="col-span-2 break-all text-gray-700">
                  <a
                    v-if="row.brokenUrl"
                    :href="row.brokenUrl"
                    target="_blank"
                    class="hover:underline text-gray-900"
                  >
                    {{ row.brokenUrl }}
                  </a>
                  <span v-else class="text-gray-400 italic">—</span>
                </div>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </transition>
  </div>
</template>

<script>
import { ref, computed, onMounted, nextTick } from "vue";
import { storeToRefs } from "pinia";
import { useLiveMonitoringStore } from "@/store/liveMonitor";
import apiService from "../../../services/apiService";
import { handleResponse } from "../../../services/responseHandler";
import AiLoader from "../../loader/aiLoader.vue";

export default {
  name: "AlertsDashboard",
  components: { AiLoader },
  setup() {
    // UI state
    const searchQuery = ref("");
    const currentPage = ref(1);
    const itemsPerPage = ref(50);
    const sortField = ref("");
    const sortOrder = ref("asc");

    // site info
    const userData = JSON.parse(localStorage.getItem("user") || "{}");
    const websiteInfo = ref({
      domain: userData?.project_url,
    });

    // store
    const monitoring = useLiveMonitoringStore();
    const { alerts, meta, lastFetchedAt, loading, error } =
      storeToRefs(monitoring);
    monitoring.loadFromCache?.();

    async function fetchAlerts() {
      try {
        monitoring.setLoading?.(true);
        monitoring.setError?.(null);
        const res = await handleResponse(
          apiService.fetchLiveMonitoring(websiteInfo.value.domain),
          {
            successMsg: "Alerts loaded successfully!",
          }
        );
        monitoring.setMonitoringData(res);
        await nextTick();
      } catch (e) {
        monitoring.setError?.(e?.message || "Failed to load alerts");
      } finally {
        monitoring.setLoading?.(false);
      }
    }

    // list derived from store
    const sourceAlerts = computed(() => alerts.value || []);
    const totalAlerts = computed(() => sourceAlerts.value.length);

    const filteredAlerts = computed(() => {
      let list = [...sourceAlerts.value];

      if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter((a) => (a?.message || "").toLowerCase().includes(q));
      }

      if (sortField.value) {
        const field = sortField.value;
        const dir = sortOrder.value === "asc" ? 1 : -1;
        list.sort((a, b) => {
          let av = a?.[field],
            bv = b?.[field];
          if (field === "detected") {
            av = new Date(av || 0).getTime();
            bv = new Date(bv || 0).getTime();
          } else {
            if (typeof av === "string") av = av.toLowerCase();
            if (typeof bv === "string") bv = bv.toLowerCase();
          }
          if (av === bv) return 0;
          return av > bv ? dir : -dir;
        });
      }

      const start = (currentPage.value - 1) * itemsPerPage.value;
      return list.slice(start, start + itemsPerPage.value);
    });

    const totalPages = computed(() => {
      const count = searchQuery.value
        ? sourceAlerts.value.filter((a) =>
            (a?.message || "")
              .toLowerCase()
              .includes(searchQuery.value.toLowerCase())
          ).length
        : sourceAlerts.value.length;
      return Math.max(1, Math.ceil(count / itemsPerPage.value));
    });

    const paginationText = computed(() => {
      const start = (currentPage.value - 1) * itemsPerPage.value + 1;
      const end = Math.min(
        currentPage.value * itemsPerPage.value,
        totalAlerts.value
      );
      return `${start}-${end} of ${totalAlerts.value} results shown`;
    });

    const formatDate = (d) =>
      d
        ? new Date(d).toLocaleDateString("en-US", {
            month: "short",
            day: "numeric",
            year: "numeric",
          })
        : "";

    const getAlertIcon = (t) =>
      ({ warning: "WarningIcon", success: "CheckIcon", error: "ErrorIcon" }[
        t
      ] || "WarningIcon");
    const getAlertIconColor = (t) =>
      ({
        warning: "text-orange-500",
        success: "text-green-500",
        error: "text-red-500",
      }[t] || "text-orange-500");

    const sortBy = (field) => {
      if (sortField.value === field)
        sortOrder.value = sortOrder.value === "asc" ? "desc" : "asc";
      else {
        sortField.value = field;
        sortOrder.value = "asc";
      }
      currentPage.value = 1;
    };

    // ===== Drawer logic =====
    const drawerOpen = ref(false);
    const selectedAlert = ref(null);

    const drawerTitle = computed(() => {
      const a = selectedAlert.value;
      if (!a) return "";
      // "Page external links broken :1" style
      const count =
        a.affected ?? (Array.isArray(a.urls) ? a.urls.length : 0) ?? 0;
      return `${a.message} :${count}`;
    });

    const statusMap = {
      success: {
        text: "Resolved",
        cls: "bg-green-50 text-green-600",
        dot: "bg-green-500",
      },
      warning: {
        text: "Changed",
        cls: "bg-orange-50 text-orange-600",
        dot: "bg-orange-500",
      },
      error: {
        text: "Broken",
        cls: "bg-red-50 text-red-600",
        dot: "bg-red-500",
      },
      default: {
        text: "Info",
        cls: "bg-gray-100 text-gray-700",
        dot: "bg-gray-400",
      },
    };

    const drawerRows = computed(() => {
      const a = selectedAlert.value;
      if (!a) return [];
      const status = statusMap[a.type] || statusMap.default;
      const pages = Array.isArray(a.urls) ? a.urls : [];
      return pages.map((pageUrl) => ({
        page: pageUrl,
        importance: 0, // no field in API; showing "0" like screenshot
        statusText: a.type === "error" ? "Broken" : status.text, // force "Broken" to match screenshot if error
        statusClass: status.cls,
        dotClass: status.dot,
        brokenUrl: a.broken || a.broken_url || a.brokenUrl || null, // if present; else shows —
      }));
    });

    const hasNoData = computed(() => {
      const list = sourceAlerts.value;
      return !Array.isArray(list) || list.length === 0;
    });

    const openDrawer = (alert) => {
      selectedAlert.value = alert;
      drawerOpen.value = true;
    };
    const closeDrawer = () => {
      drawerOpen.value = false;
      selectedAlert.value = null;
    };
    const exportDrawer = () => {
      // stub – plug in your export routine here
      console.log("Export rows:", drawerRows.value);
    };

    onMounted(fetchAlerts);

    // inline icons
    const WarningIcon = {
      template: `<svg viewBox="0 0 512 512" fill="currentColor"><path d="M256 32c-14.2 0-27.3 7.5-34.5 19.8l-216 368C1.8 426 0 433 0 440c0 6.9 1.8 13.7 5.3 19.9C12.4 472.3 25.7 480 40 480l432 0c14.3 0 27.6-7.7 34.7-20.1c3.5-6.2 5.3-13 5.3-19.9c0-7-1.8-14-5.5-20.2l-216-368C283.3 39.5 270.2 32 256 32zm0 352a32 32 0 1 1 0 64 32 32 0 1 1 0-64zm24-216c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112z"/></svg>`,
    };
    const CheckIcon = {
      template: `<svg viewBox="0 0 512 512" fill="currentColor"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 175c9.4 9.4 9.4 24.6 0 33.9l-111 111c-9.4 9.4-24.6 9.4-33.9 0L175 271c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0z"/></svg>`,
    };
    const ErrorIcon = {
      template: `<svg viewBox="0 0 512 512" fill="currentColor"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm0-384c13.3 0 24 10.7 24 24V264c0 13.3-10.7 24-24 24s-24-10.7-24-24V152c0-13.3 10.7-24 24-24zM232 352a24 24 0 1 1 48 0 24 24 0 1 1 -48 0z"/></svg>`,
    };

    return {
      // site
      websiteInfo,

      // store refs
      alerts,
      meta,
      lastFetchedAt,
      loading,
      error,

      // table UI
      searchQuery,
      currentPage,
      itemsPerPage,
      sortField,
      sortOrder,
      filteredAlerts,
      totalAlerts,
      totalPages,
      paginationText,
      formatDate,
      getAlertIcon,
      getAlertIconColor,
      sortBy,

      // drawer
      drawerOpen,
      selectedAlert,
      drawerTitle,
      drawerRows,
      openDrawer,
      closeDrawer,
      exportDrawer,

      // icons
      WarningIcon,
      CheckIcon,
      ErrorIcon,
      fetchAlerts, // used by Retry / Refresh
      hasNoData,
    };
  },
};
</script>

<style scoped>
/* horizontal scrollbar */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}
.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}
.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 4px;
}
.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* slide-in animation */
.slide-enter-active,
.slide-leave-active {
  transition: transform 0.25s ease, opacity 0.25s ease;
}
.slide-enter-from,
.slide-leave-to {
  transform: translateX(100%);
  opacity: 0;
}
</style>
