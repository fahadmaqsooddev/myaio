<template>
  <div class="space-y-5">
    <!-- Plugin Status Card -->
    <div
      class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 rounded-2xl p-5 border border-gray-600/40 backdrop-blur-sm"
    >
      <div class="flex items-start justify-between">
        <div class="flex items-center gap-4">
          <!-- Status Icon -->
          <div
            :class="[
              'w-12 h-12 rounded-xl flex items-center justify-center',
              pluginInfo.status === 'active'
                ? 'bg-green-500/20 border border-green-500/30'
                : 'bg-yellow-500/20 border border-yellow-500/30',
            ]"
          >
            <svg
              v-if="pluginInfo.status === 'active'"
              class="w-6 h-6 text-green-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
            <svg
              v-else
              class="w-6 h-6 text-yellow-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <div>
            <h3 class="text-white font-semibold text-lg">Plugin Status</h3>
            <p class="text-gray-400 text-sm mt-0.5">
              {{
                pluginInfo.status === "active"
                  ? "Your plugin is connected and active"
                  : "Waiting for plugin installation"
              }}
            </p>
          </div>
        </div>
        <span
          :class="[
            'px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide',
            pluginInfo.status === 'active'
              ? 'bg-green-500/20 text-green-400 border border-green-500/30'
              : 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
          ]"
        >
          {{ pluginInfo.status || "Pending" }}
        </span>
      </div>

      <!-- Added Check Status Button below plugin status -->
      <div class="mt-4 flex items-center justify-between">
        <div class="text-sm text-gray-400">
          <span v-if="lastChecked"
            >Last checked: {{ formatLastChecked(lastChecked) }}</span
          >
          <span v-else>Status not checked yet</span>
        </div>
        <button
          @click="handleCheckStatus"
          :disabled="isCheckingStatus || !pluginInfo.websiteId"
          :class="[
            'px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 flex items-center gap-2',
            isCheckingStatus || !pluginInfo.websiteId
              ? 'bg-gray-700 text-gray-400 cursor-not-allowed'
              : 'bg-purple-500 hover:bg-purple-600 text-white shadow-lg shadow-purple-500/20',
          ]"
        >
          <svg
            v-if="isCheckingStatus"
            class="w-4 h-4 animate-spin"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
            />
          </svg>
          <svg
            v-else
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
            />
          </svg>
          {{ isCheckingStatus ? "Checking..." : "Check Status" }}
        </button>
      </div>

      <!-- Website & UUID Info -->
      <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3">
        <!-- Website URL -->
        <div class="bg-gray-900/60 rounded-xl p-3 border border-gray-600/40">
          <div class="flex items-center gap-2 mb-1.5">
            <svg
              class="w-4 h-4 text-purple-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"
              />
            </svg>
            <span
              class="text-gray-400 text-xs font-medium uppercase tracking-wide"
              >Website</span
            >
          </div>
          <p class="text-white font-medium text-sm truncate">
            {{ displayWebsite || "No website detected" }}
          </p>
        </div>

        <!-- Website ID -->
        <div class="bg-gray-900/60 rounded-xl p-3 border border-gray-600/40">
          <div class="flex items-center justify-between mb-1">
            <span
              class="text-gray-400 text-xs font-medium uppercase tracking-wide"
              >Website ID (UUID)</span
            >
            <button
              v-if="pluginInfo.websiteId"
              @click="$emit('copy-website-id')"
              class="p-1 rounded-md bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white transition-all duration-200"
              title="Copy Website ID"
            >
              <svg
                class="w-3.5 h-3.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                />
              </svg>
            </button>
          </div>
          <code class="text-blue-400 font-mono text-sm block truncate">{{
            pluginInfo.websiteId || "Not available"
          }}</code>
        </div>
      </div>
    </div>

    <!-- Installation Guide Header -->
    <div class="flex items-center justify-between">
      <div>
        <h4 class="text-white font-semibold text-lg flex items-center gap-2">
          <svg
            class="w-5 h-5 text-purple-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
            />
          </svg>
          Installation Guide
        </h4>
        <p class="text-gray-400 text-sm mt-0.5">
          {{ installationData.wordpress?.description }}
        </p>
      </div>
    </div>

    <!-- Step Cards Grid -->
    <div class="grid grid-cols-1 gap-4">
      <div
        v-for="(step, index) in installationData.wordpress?.steps"
        :key="index"
        class="group bg-gradient-to-br from-gray-800/60 to-gray-900/60 rounded-xl border border-gray-600/40 overflow-hidden hover:border-purple-500/40 transition-all duration-300"
      >
        <!-- Card Header -->
        <div class="flex items-center gap-3 p-4 border-b border-gray-700/30">
          <!-- Step Number Badge -->
          <div
            class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/20"
          >
            <span class="text-white font-bold text-sm">{{ index + 1 }}</span>
          </div>
          <div class="flex-1">
            <h5 class="text-white font-medium text-sm">{{ step.title }}</h5>
          </div>
          <!-- Step Type Icon -->
          <div class="p-1.5 rounded-lg bg-gray-800/80">
            <svg
              v-if="step.type === 'code'"
              class="w-4 h-4 text-green-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
              />
            </svg>
            <svg
              v-else-if="step.type === 'mixed'"
              class="w-4 h-4 text-blue-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
              />
            </svg>
            <svg
              v-else
              class="w-4 h-4 text-purple-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
          </div>
        </div>

        <!-- Card Body -->
        <div class="p-4 space-y-3">
          <p class="text-gray-400 text-sm leading-relaxed">
            {{ step.description }}
          </p>

          <!-- Code Block -->
          <div
            v-if="step.type === 'code'"
            class="flex items-center gap-2 p-3 bg-gray-900/80 rounded-lg border border-gray-700/50"
          >
            <div class="flex-1 overflow-hidden">
              <code class="text-green-400 font-mono text-sm block truncate">{{
                step.content
              }}</code>
            </div>
            <button
              @click="$emit('copy-content', step.content)"
              class="flex-shrink-0 px-3 py-1.5 rounded-lg bg-purple-500/20 hover:bg-purple-500 text-purple-400 hover:text-white transition-all duration-200 flex items-center gap-1.5 text-xs font-medium border border-purple-500/30 hover:border-purple-500"
            >
              <svg
                class="w-3.5 h-3.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                />
              </svg>
              Copy
            </button>
          </div>

          <!-- Mixed Content: Bullet Points + Images Side by Side -->
          <div
            v-if="step.type === 'mixed' && step.bulletPoints"
            class="flex flex-col md:flex-row gap-4"
          >
            <!-- Bullet Points (Left Side) -->
            <div class="w-full md:w-1/2 space-y-2">
              <div
                v-for="(point, idx) in step.bulletPoints"
                :key="idx"
                class="flex items-start gap-2.5 p-2.5 bg-gray-900/40 rounded-lg"
              >
                <div
                  class="w-5 h-5 rounded-full bg-purple-500/20 flex items-center justify-center flex-shrink-0 mt-0.5"
                >
                  <svg
                    class="w-3 h-3 text-purple-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 13l4 4L19 7"
                    />
                  </svg>
                </div>
                <span class="text-gray-300 text-sm">{{ point }}</span>
              </div>
            </div>
            <!-- Images (Right Side) -->
            <div
              v-if="step.images && step.images.length > 0"
              class="w-full md:w-1/2 flex items-start"
            >
              <img
                v-for="(image, imgIdx) in step.images"
                :key="imgIdx"
                :src="image"
                :alt="`${step.title} screenshot`"
                class="rounded-lg border border-gray-700/50 max-w-full max-h-[350px] -mt-[50px] object-contain shadow-lg"
              />
            </div>
          </div>

          <!-- Bullet Points Only (non-mixed steps) -->
          <div v-else-if="step.bulletPoints" class="space-y-2">
            <div
              v-for="(point, idx) in step.bulletPoints"
              :key="idx"
              class="flex items-start gap-2.5 p-2.5 bg-gray-900/40 rounded-lg"
            >
              <div
                class="w-5 h-5 rounded-full bg-purple-500/20 flex items-center justify-center flex-shrink-0 mt-0.5"
              >
                <svg
                  class="w-3 h-3 text-purple-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
              <span class="text-gray-300 text-sm">{{ point }}</span>
            </div>
          </div>

          <!-- Images Only (non-mixed steps) -->
          <div
            v-if="
              step.type !== 'mixed' && step.images && step.images.length > 0
            "
            class="pt-2"
          >
            <img
              v-for="(image, imgIdx) in step.images"
              :key="imgIdx"
              :src="image"
              :alt="`${step.title} screenshot`"
              class="rounded-lg border border-gray-700/50 max-w-full shadow-lg"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { computed, ref } from "vue";
import axios from "axios";

export default {
  name: "PluginSetupStep",
  props: {
    pluginInfo: { type: Object, required: true },
    installationData: { type: Object, required: true },
    websiteUrl: { type: String, default: "" },
  },
  emits: ["copy-content", "copy-website-id", "status-updated"],
  setup(props, { emit }) {
    const isCheckingStatus = ref(false);
    const lastChecked = ref(null);

    const displayWebsite = computed(() => {
      return props.websiteUrl || props.pluginInfo.website || "";
    });

    const handleCheckStatus = async () => {
      if (!props.pluginInfo.websiteId) {
        console.error("Website ID not available");
        return;
      }

      try {
        isCheckingStatus.value = true;

        const response = await axios.get(
          `/api/projects/status/${props.pluginInfo.websiteId}`,
          {
            headers: {
              "Content-Type": "application/json",
              Accept: "application/json",
              Authorization: `Bearer ${localStorage.getItem("token") || ""}`,
            },
          }
        );

        if (response.status === 200 && response.data) {
          // Update plugin info with the response data
          const statusData = {
            websiteId: response.data.website_id,
            status: response.data.status,
            name: response.data.name,
            website: response.data.url,
            projectType: response.data.project_type,
          };

          // Update last checked timestamp
          lastChecked.value = new Date().toISOString();

          // Emit the status update to parent component
          emit("status-updated", statusData);

          console.log("[v0] Plugin status checked successfully:", statusData);
        }
      } catch (error) {
        console.error("[v0] Failed to check plugin status:", error);

        // You can emit an error event if needed
        if (error.response?.status === 404) {
          console.error(
            "Plugin not found for website ID:",
            props.pluginInfo.websiteId
          );
        }
      } finally {
        isCheckingStatus.value = false;
      }
    };

    const formatLastChecked = (timestamp) => {
      if (!timestamp) return "";

      const date = new Date(timestamp);
      const now = new Date();
      const diff = Math.floor((now - date) / 1000); // difference in seconds

      if (diff < 60) return "just now";
      if (diff < 3600) return `${Math.floor(diff / 60)} min ago`;
      if (diff < 86400) return `${Math.floor(diff / 3600)} hours ago`;

      return date.toLocaleDateString("en-US", {
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      });
    };

    return {
      displayWebsite,
      isCheckingStatus,
      lastChecked,
      handleCheckStatus,
      formatLastChecked,
    };
  },
};
</script>
