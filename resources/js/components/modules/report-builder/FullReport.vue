<template>
  <div class="min-h-screen bg-[#0c0f1c] text-white pb-12">
    <div class="max-w-7xl mx-auto px-6 py-6 space-y-8">

      <div class="rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
          <div class="flex items-center gap-3">
            <div class="text-sm text-white/70">
              Reports : <span class="text-white font-semibold">{{ meta.total }}</span>
            </div>

            <div class="relative">
              <SearchIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/40" />
              <input
                v-model="search"
                @input="onSearchInput"
                type="text"
                placeholder="Search file path..."
                class="w-72 pl-9 pr-3 py-2 rounded-xl bg-[#0b1020] border border-white/10 text-sm
                       placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/10"
              />
            </div>
          </div>

          <button
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600/90 hover:bg-blue-600
                   text-sm font-medium border border-blue-400/30 transition disabled:opacity-60"
            @click="fetchReports"
            :disabled="loading"
          >
            <span>{{ loading ? "Loading..." : "Refresh" }}</span>
            <RefreshIcon class="w-4 h-4" />
          </button>
        </div>

        <!-- Table -->
        <div class="w-full overflow-x-auto">
          <table class="min-w-[700px] w-full">
            <thead>
              <tr class="text-xs uppercase tracking-wider text-white/50 bg-black/10">
                <th class="text-left font-semibold px-5 py-3">File Path</th>
                <th class="text-left font-semibold px-5 py-3">Created At</th>
              </tr>
            </thead>

            <tbody>
              <tr v-if="loading">
                <td colspan="2" class="px-5 py-10 text-center text-white/50">
                  Loading reports...
                </td>
              </tr>

              <tr
                v-for="row in reports"
                :key="row.id"
                class="border-t border-white/10 hover:bg-white/5 transition"
              >
                <!-- LINKABLE FILE PATH -->
                <td class="px-5 py-4">
                  <a
                    :href="getDownloadUrl(row)"
                    target="_blank"
                    rel="noopener"
                    class="text-sm text-blue-300 hover:text-blue-200 underline-offset-2 hover:underline break-all"
                    :title="getDownloadUrl(row)"
                  >
                    {{ row.file_path }}
                  </a>
                </td>

                <td class="px-5 py-4 text-sm text-white/80" :title="row.created_at">
                  {{ formatDate(row.created_at) }}
                </td>

              </tr>

              <tr v-if="!loading && reports.length === 0">
                <td colspan="2" class="px-5 py-10 text-center text-white/50">
                  No reports found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Footer / Pagination (circle arrows like screenshot) -->
        <div class="flex items-center justify-between px-5 py-4 border-t border-white/10">
          <div class="text-xs text-white/50">
            {{ pageStart }}-{{ pageEnd }} of {{ meta.total }} results shown
          </div>

          <div class="flex items-center gap-2">
            <!-- Prev circle -->
            <button class="pg-circle" :disabled="page === 1 || loading" @click="goTo(page - 1)" title="Previous">
              ‹
            </button>

            <!-- Page numbers -->
            <button
              v-for="p in totalPages"
              :key="p"
              class="pg-page"
              :class="{ active: p === page }"
              @click="goTo(p)"
              :disabled="loading"
            >
              {{ p }}
            </button>

            <!-- Next circle -->
            <button class="pg-circle" :disabled="page === totalPages || loading" @click="goTo(page + 1)" title="Next">
              ›
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";

/* ======================
   CONFIG
====================== */
const API_BASE = import.meta.env.VITE_API_BASE_URL || "";

axios.defaults.baseURL = API_BASE || "";
axios.defaults.headers.common.Accept = "application/json";

/* ======================
   STATE
====================== */
const loading = ref(false);
const search = ref("");
const page = ref(1);
const perPage = ref(10);

const reports = ref([]);
const meta = ref({
  current_page: 1,
  per_page: 10,
  total: 0,
  last_page: 1,
});

/* ======================
   FETCH FROM API (Axios + token)
====================== */
const fetchReports = async () => {
  loading.value = true;

  try {
    const token = localStorage.getItem("token");

    const res = await axios.get("/api/reports", {
      params: {
        page: page.value,
        per_page: perPage.value,
        search: search.value || "",
      },
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
      },
    });

    reports.value = res.data?.data || [];
    meta.value = res.data?.meta || meta.value;

    page.value = meta.value.current_page || page.value;
  } catch (e) {
    console.error("Failed to load reports", e);
    reports.value = [];
  } finally {
    loading.value = false;
  }
};

onMounted(fetchReports);

/* ======================
   SEARCH (debounced)
====================== */
let t = null;
const onSearchInput = () => {
  clearTimeout(t);
  t = setTimeout(() => {
    page.value = 1;
    fetchReports();
  }, 300);
};

/* ======================
   PAGINATION
====================== */
const totalPages = computed(() => meta.value.last_page || 1);

const pageStart = computed(() => {
  if (meta.value.total === 0) return 0;
  return (page.value - 1) * meta.value.per_page + 1;
});

const pageEnd = computed(() => {
  return Math.min(page.value * meta.value.per_page, meta.value.total);
});

const goTo = (p) => {
  if (p < 1 || p > totalPages.value) return;
  page.value = p;
  fetchReports();
};

/* ======================
   LINK BUILDER (download_url preferred)
====================== */
// If API returns download_url => use it
// Else fallback => `${API_BASE}/storage/${file_path}`
const getDownloadUrl = (row) => {
  if (row?.download_url) return row.download_url;

  const base = (API_BASE || "").replace(/\/$/, "");
  const fp = (row?.file_path || "").replace(/^\/+/, "");
  return `${base}/storage/${fp}`;
};

/* ======================
   DATE FORMAT
====================== */
const formatDate = (v) => {
  if (!v) return "-";

  const d = new Date(v);
  if (isNaN(d.getTime())) return v;

  return d.toLocaleString("en-US", {
    month: "short",
    day: "2-digit",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
    hour12: true,
  });
};


/* ======================
   ICONS
====================== */
const SearchIcon = {
  template: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="11" cy="11" r="7"></circle><path d="M21 21l-4.35-4.35"></path>
  </svg>`,
};

const RefreshIcon = {
  template: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 12a9 9 0 1 1-2.64-6.36"></path><path d="M21 3v6h-6"></path>
  </svg>`,
};
</script>

<style scoped>
/* Pagination (circle arrows + number buttons) */
.pg-circle{
  width: 34px;
  height: 34px;
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,0.10);
  background: rgba(255,255,255,0.04);
  color: rgba(255,255,255,0.70);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  line-height: 1;
  transition: all .15s ease;
}
.pg-circle:hover{
  background: rgba(255,255,255,0.07);
  border-color: rgba(255,255,255,0.16);
  color: rgba(255,255,255,0.90);
}
.pg-circle:disabled{
  opacity: 0.4;
  cursor: not-allowed;
}

.pg-page{
  min-width: 34px;
  height: 34px;
  padding: 0 10px;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,0.12);
  background: rgba(255,255,255,0.04);
  color: rgba(255,255,255,0.75);
  font-size: 13px;
  transition: all .15s ease;
}
.pg-page:hover{
  background: rgba(255,255,255,0.07);
  border-color: rgba(255,255,255,0.16);
  color: rgba(255,255,255,0.95);
}
.pg-page.active{
  background: rgba(37, 99, 235, 0.95);
  border-color: rgba(96, 165, 250, 0.35);
  color: #fff;
}
</style>
