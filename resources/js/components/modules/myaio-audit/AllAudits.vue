<template>
  <div class="min-h-screen flex flex-col">
    <!-- Top Dark Section -->
    <div class="bg-[#0d0d0d] text-white w-full">
      <div class="max-w-5xl mx-auto py-12">
        <h1 class="text-4xl font-bold mb-4">Site Auditor</h1>
        <p class="text-lg mb-8 max-w-2xl leading-relaxed text-gray-300">
          Audit the SEO health of your website and get detailed recommendations
          for on-page, off-site, and technical optimizations.
        </p>

        <!-- Form -->
        <form @submit.prevent="auditSite" class="mb-8">
          <div class="flex gap-4 items-center">
            <input
              v-model="siteUrl"
              type="text"
              placeholder="Enter a site URL..."
              class="px-4 py-2 w-96 rounded-lg border-none text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-300"
            />
            <button
              type="submit"
              class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-6 rounded-lg flex items-center justify-center transition-colors"
              :disabled="loading"
            >
              <span class="mr-2">{{ loading ? "Auditing..." : "Audit Site" }}</span>
              <svg
                v-if="!loading"
                class="w-4 h-4"
                fill="currentColor"
                viewBox="0 0 448 512"
              >
                <path
                  d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"
                />
              </svg>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- White Section -->
    <div class="bg-white flex-1 w-full">
      <div class="max-w-5xl mx-auto py-8">
        <!-- Single Project Card -->
        <div
          v-if="auditedSite"
          class="relative flex items-center justify-between bg-gray-50 border rounded-lg p-6 shadow-sm"
        >
          <!-- Loader overlay -->
          <AiLoader v-if="loading" />

          <!-- Left -->
          <div class="flex items-center gap-4">
            <img
              :src="auditedSite.favicon"
              :alt="auditedSite.name"
              class="w-12 h-12 rounded-full object-cover"
            />
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-blue-600 font-medium text-lg cursor-pointer">
                  {{ auditedSite.name }}
                </h3>
                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded-md font-medium">
                  GSC
                </span>
              </div>
              <div class="text-sm text-gray-500 flex items-center gap-2">
                <span>Last crawl</span>
                <span>{{ auditedSite.lastCrawl }}</span>
              </div>
              <div class="mt-3 flex items-center gap-3">
                <button
                  class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm font-semibold"
                >
                  View Audit
                </button>
              </div>
            </div>
          </div>

          <!-- Right Metrics -->
          <div class="flex items-center gap-12 flex-shrink-0">
            <StatusProgress
              title="Site Health"
              :current="auditedSite.siteHealth.current"
              :total="auditedSite.siteHealth.total"
            />
            <StatusProgress
              title="Crawled Pages"
              :current="auditedSite.crawledPages.current"
              :total="auditedSite.crawledPages.total"
            />
            <StatusProgress
              title="Indexable Pages"
              :current="auditedSite.indexablePages.current"
              :total="auditedSite.indexablePages.total"
            />
            <StatusProgress
              title="Core Web Vitals"
              :current="auditedSite.coreWebVitals.current"
              :total="auditedSite.coreWebVitals.total"
            />
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center text-gray-500 mt-20">
          Enter a site URL above and click <strong>Audit Site</strong> to see
          results here.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import AiLoader from "@/components/loader/aiLoader.vue";
import StatusProgress from "@/components/progress/StatusProgress.vue";
import { useAuthStore } from "@/store/auth";

export default {
  name: "SiteAuditor",
  components: { StatusProgress, AiLoader },

  data() {
    return {
      siteUrl: "https://demo2.myaiosamplewebs.com",
      auditedSite: null,
      loading: false,
    };
  },
  mounted() {
    const cached = localStorage.getItem("auditedSite");
    if (cached) {
      const parsed = JSON.parse(cached);
      this.auditedSite = this.normalizeSite(parsed);

      // debug plain object
      console.log("cached raw JSON:", cached);
      console.log("auditedSite after normalize:", JSON.parse(JSON.stringify(this.auditedSite)));

      this.siteUrl = this.auditedSite.name.startsWith("http")
        ? this.auditedSite.name
        : `https://${this.auditedSite.name}`;
    }
  },
  methods: {
    normalizeSite(site) {
      if (site.coreWebVitals === "No data") {
        site.coreWebVitals = { current: 0, total: 0 };
      }
      return JSON.parse(JSON.stringify(site)); // ensure plain object
    },

    async auditSite() {
      if (!this.siteUrl.trim()) return;
      const authStore = useAuthStore();
      const userData = authStore.user;
      console.log("userData", userData);
      this.loading = true;
      try {
        const token = localStorage.getItem("token");
        const { data } = await axios.post("/api/all-audits/audited-sites", {
          url: userData.project_url,
          project_id: userData.project_id,
        }, {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });

        if (data?.data?.length > 0) {
          let site = this.normalizeSite(data.data[0]);
          this.auditedSite = site;
          localStorage.setItem("auditedSite", JSON.stringify(site));
          console.log("auditedSite after API:", site);
        } else {
          this.auditedSite = null;
          localStorage.removeItem("auditedSite");
        }
      } catch (e) {
        console.error("Audit failed:", e);
        this.auditedSite = null;
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
