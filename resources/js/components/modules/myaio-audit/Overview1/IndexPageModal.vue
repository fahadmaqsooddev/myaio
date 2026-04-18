<template>
  <transition name="fade">
    <div v-if="modelValue" class="fixed inset-0 z-[1000]">
      <!-- Overlay -->
      <div
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
        @click="close"
      />

      <!-- Dialog -->
      <div
        class="absolute inset-0 flex items-center justify-center p-4"
        @keydown.esc="close"
      >
        <div
          class="w-full max-w-3xl rounded-2xl bg-[#14151b]/95 border border-indigo-500/30 shadow-[0_0_40px_rgba(99,102,241,0.35)]"
          role="dialog"
          aria-modal="true"
        >
          <!-- Header -->
          <div
            class="flex items-center justify-between p-4 border-b border-white/10"
          >
            <h3 class="text-white font-semibold text-lg">
              Add Page to Dynamic Indexing
            </h3>
            <button
              class="text-white/70 hover:text-white"
              @click="close"
              aria-label="Close"
            >
              ✕
            </button>
          </div>

          <!-- Search -->
          <div class="p-4 flex items-center gap-2">
            <input
              v-model="query"
              @keyup.enter="doSearch"
              class="flex-1 bg-[#0f1117] text-white/90 placeholder:text-white/40 rounded-lg px-3 py-2 border border-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-500/40"
              placeholder="Search pages…"
            />
            <button
              class="px-3 py-2 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-50"
              @click="doSearch"
            >
              Search
            </button>
          </div>

          <!-- List header -->
          <div class="px-4">
            <div class="flex items-center justify-between mb-2">
              <div class="text-xs text-white/70">
                Showing <strong>{{ filteredPages.length }}</strong> pages
                (indexing = 0)
              </div>
              <div class="text-xs text-white/60">
                Selected: <strong>{{ selectedId ? 1 : 0 }}</strong>
              </div>
            </div>
          </div>

          <!-- List -->
          <div class="px-4 pb-4">
            <div
              class="rounded-xl border border-white/10 bg-[#0c0e14] max-h-[60vh] overflow-auto"
            >
              <table class="w-full text-sm">
                <thead class="sticky top-0 bg-[#0c0e14]/95 backdrop-blur">
                  <tr class="text-left text-gray-300 border-b border-white/10">
                    <th class="py-3 px-3 w-10">Pick</th>
                    <th class="py-3 px-3">Page URL</th>
                    <th class="py-3 px-3 w-32">Indexing</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="p in filteredPages"
                    :key="p.id"
                    class="border-b border-white/5 hover:bg-white/5"
                  >
                    <td class="py-3 px-3">
                      <input
                        type="radio"
                        name="add-index-radio"
                        :value="p.id"
                        :checked="selectedId === p.id"
                        @change="pick(p.id)"
                      />
                    </td>
                    <td class="py-3 px-3">
                      <a
                        :href="p.url || p.pageUrl"
                        class="text-indigo-400 hover:underline break-all"
                        target="_blank"
                        rel="noopener noreferrer"
                      >
                        {{ p.url || p.pageUrl }}
                      </a>
                    </td>
                    <td class="py-3 px-3">
                      <span
                        class="inline-flex px-2 py-0.5 rounded"
                        :class="
                          p.indexing === 1
                            ? 'bg-emerald-900/60 text-emerald-300'
                            : 'bg-amber-900/60 text-amber-300'
                        "
                      >
                        {{ p.indexing === 1 ? "Indexed" : "Not Indexed" }}
                      </span>
                    </td>
                  </tr>

                  <tr v-if="filteredPages.length === 0">
                    <td colspan="3" class="py-10 text-center text-white/60">
                      No pages found.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Footer -->
          <div
            class="flex items-center justify-between p-4 border-t border-white/10"
          >
            <div class="text-xs text-white/60">
              Selected: <strong>{{ selectedId ? 1 : 0 }}</strong>
            </div>
            <div class="flex items-center gap-2">
              <button
                class="px-3 py-2 rounded-lg text-sm bg-[#0f1117] text-white hover:bg-white/10 border border-white/10"
                @click="close"
              >
                Cancel
              </button>
              <button
                class="px-3 py-2 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-50"
                :disabled="busy || !selectedId"
                @click="confirm"
              >
                <span v-if="!busy">Add</span>
                <span v-else>Adding…</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import apiService from "@/services/apiService";
import { useSeoStore } from "@/store/seoIssues";
import { useNetworkStore } from "@/store/network";
import { handleResponse } from "../../../../services/responseHandler";

const DYNAMIC_KEY = "dynamicIndexing";

const props = defineProps({
  modelValue: { type: Boolean, default: false },
  pages: { type: Array, default: () => [] },
  busy: { type: Boolean, default: false },
});
const emit = defineEmits(["update:modelValue", "added"]);

const seoStore = useSeoStore();
const network = useNetworkStore?.() || {
  setSuccess: () => {},
  setError: () => {},
};

const selectedId = ref(null);
const query = ref("");
const localBusy = ref(false);
const busy = computed(() => props.busy || localBusy.value);

const baseList = computed(() =>
  Array.isArray(props.pages)
    ? props.pages.filter((p) => Number(p.indexing) === 0)
    : []
);

const filteredPages = computed(() => {
  const q = query.value.trim().toLowerCase();
  if (!q) return baseList.value;
  return baseList.value.filter((p) =>
    ((p.url || p.pageUrl || "") + "").toLowerCase().includes(q)
  );
});

function close() {
  emit("update:modelValue", false);
}

function doSearch() {
  // No-op: search happens via `filteredPages`
}

function pick(id) {
  selectedId.value = id;
}

async function confirm() {
  if (!selectedId.value) return;
  const page = baseList.value.find((p) => p.id === selectedId.value);
  if (!page) return;

  try {
    localBusy.value = true;
    const res = await handleResponse(apiService.addPageIndex(page.id));
    const ok =
      (res?.data && (res.data.success === true || res.data.status === "ok")) ||
      res?.success === true;

    if (!ok) {
      network.setError?.("Failed to add page to indexing", {
        headline: "Error",
      });
      return;
    }

    seoStore.updateIssueRow(DYNAMIC_KEY, page.id, {
      indexing: 1,
    });

    const updated = seoStore.findIssueRow?.(DYNAMIC_KEY, page.id) || {
      ...page,
      indexing: 1,
    };

    network.setSuccess?.("Page marked as Indexed", {
      headline: "Indexing Updated",
      autoHideMs: 2200,
    });

    emit("added", updated);
    close();
  } catch (e) {
    console.error("addPageIndex error:", e);
    network.setError?.("Failed to add page to indexing", {
      headline: "Network error",
    });
  } finally {
    localBusy.value = false;
  }
}

watch(
  () => props.modelValue,
  (v) => {
    if (v) {
      selectedId.value = null;
      query.value = "";
    }
  }
);
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
