<template>
  <div class="flex items-center justify-between shadow-sm flex-wrap">
    <div class="flex items-center gap-3">
      <img :src="website.favicon" class="w-8 h-8 object-cover border-0"/>
      <!-- Website Icon and Info -->
      <div class="flex flex-col gap-2 cursor-pointer">
        <!-- Title with Dropdown -->
        <div
          class="flex items-center gap-1.5 transition-colors duration-200 ant-dropdown-trigger"
          @click="handleTitleDropdown"
        >
          <div class="font-semibold text-lg text-white leading-none">
            {{ website.title }}
          </div>
          <!-- <svg
            aria-hidden="true"
            focusable="false"
            data-prefix="fas"
            data-icon="caret-down"
            class="w-3 h-3 text-white"
            role="img"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 320 512"
          >
            <path
              fill="currentColor"
              d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
            ></path>
          </svg> -->
        </div>
        <!-- Domain -->
        <a
          href="#"
          class="text-sm text-blue-400 hover:text-blue-700 cursor-pointer leading-none"
          @click="handleDomainClick"
        >
          {{ userData.project_url }}
        </a>
      </div>
    </div>

    <!-- Buttons (conditionally shown) -->
    <div v-if="showButtons" class="flex items-center gap-3 flex-wrap">
      <!-- Export Work Summary Button -->
      <button
        color="purple"
        variant="solid"
        background=""
        mode="light"
        textcolor=""
        type="button"
        class="ant-btn ant-btn-default flex items-center gap-2 px-3 py-1 border-none bg-gray-600/50 rounded-md text-white text-sm font-medium cursor-pointer transition-all duration-200"
        @click="handleExport"
      >
        <span class="flex items-center justify-center">
          <img
            src="https://dashboard.myaio.com/icons/fileXls.svg"
            class="w-3.5 h-3.5"
          />
        </span>
        <span class="whitespace-nowrap">Export Work Summary</span>
      </button>

      <!-- Knowledge Base Button -->
      <button
        color="purple"
        variant="solid"
        background=""
        mode="light"
        textcolor=""
        type="button"
        class="ant-btn ant-btn-default flex items-center gap-2 px-3 py-1 border-none bg-gray-600/50 text-white text-sm font-medium cursor-pointer transition-all duration-200 rounded-md"
        @click="handleKnowledgeBase"
      >
        <svg
          aria-hidden="true"
          focusable="false"
          data-prefix="fas"
          data-icon="book"
          class="w-3.5 h-3.5"
          role="img"
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 448 512"
          color="#34AEF3"
        >
          <path
            fill="currentColor"
            d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"
          ></path>
        </svg>
        <span class="whitespace-nowrap">Knowledge Base</span>
      </button>

      <!-- Share URL Button -->
      <button
        color="purple"
        variant="solid"
        background=""
        mode="light"
        textcolor=""
        type="button"
        class="ant-btn ant-btn-default flex items-center gap-2 px-3 py-1 border-none rounded-md bg-gray-600/50 text-sm font-medium cursor-pointer transition-all duration-200 text-white"
        @click="handleShare"
      >
        <svg
          aria-hidden="true"
          focusable="false"
          data-prefix="fad"
          data-icon="link"
          class="w-3.5 h-3.5"
          role="img"
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 640 512"
        >
          <g class="fa-duotone-group">
            <path
              class="opacity-40"
              fill="currentColor"
              d="M247.6 193.7C206.5 251.2 213 330 263 380c56.5 56.5 148 56.5 204.5 0L579.8 267.7c56.5-56.5 56.5-148 0-204.5c-50-50-128.8-56.5-186.3-15.4l-1.6 1.1c-14.4 10.3-17.7 30.3-7.4 44.6s30.3 17.7 44.6 7.4l1.6-1.1c32.1-22.9 76-19.3 103.8 8.6c31.5 31.5 31.5 82.5 0 114L422.3 334.8c-31.5 31.5-82.5 31.5-114 0c-27.9-27.9-31.5-71.8-8.6-103.8l1.1-1.6c10.3-14.4 6.9-34.4-7.4-44.6s-34.4-6.9-44.6 7.4l-1.1 1.6z"
            ></path>
            <path
              fill="currentColor"
              d="M60.2 448.8c-56.5-56.5-56.5-148 0-204.5L172.5 132c56.5-56.5 148-56.5 204.5 0c50 50 56.5 128.8 15.4 186.3l-1.1 1.6c-10.3 14.4-30.3 17.7-44.6 7.4s-17.7-30.3-7.4-44.6l1.1-1.6c22.9-32.1 19.3-76-8.6-103.9c-31.5-31.5-82.5-31.5-114 0L105.5 289.5C74 321 74 372 105.5 403.5c27.9 27.9 71.8 31.5 103.8 8.6l1.6-1.1c14.4-10.3 34.4-6.9 44.6 7.4s6.9 34.4-7.4 44.6l-1.6 1.1C189 505.3 110.2 498.7 60.2 448.8z"
            ></path>
          </g>
        </svg>
        <span class="whitespace-nowrap">Share URL</span>
      </button>

      <!-- Menu Dropdown -->
      <div
        class="ant-dropdown-trigger cursor-pointer p-2 rounded transition-colors duration-200 flex items-center justify-center"
        @click="handleMenu"
      >
        <svg
          aria-hidden="true"
          focusable="false"
          data-prefix="far"
          data-icon="ellipsis-vertical"
          class="w-4 h-4 text-white"
          role="img"
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 128 512"
        >
          <path
            fill="currentColor"
            d="M64 368a48 48 0 1 0 0 96 48 48 0 1 0 0-96zm0-160a48 48 0 1 0 0 96 48 48 0 1 0 0-96zM112 96A48 48 0 1 0 16 96a48 48 0 1 0 96 0z"
          ></path>
        </svg>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed, onMounted } from "vue";
import { defineEmits } from "vue";

// ---- props: parent can control buttons with :show-buttons="false" ----
const props = defineProps({
  showButtons: { type: Boolean, default: false },
});

// ---- emits (kept) ----
const emit = defineEmits([
  "export",
  "knowledge-base",
  "share",
  "menu",
  "title-dropdown",
  "show-buttons",
]);

const handleExport = () => emit("export");
const handleKnowledgeBase = () => emit("knowledge-base");
const handleShare = () => emit("share");
const handleMenu = () => emit("menu");
const handleTitleDropdown = () => emit("title-dropdown");
const handleDomainClick = () => {
  console.log("domain click");
};

// ---- helpers ----
const FAVICON = {
  google: (domain, size = 64) =>
    `https://www.google.com/s2/favicons?domain=${encodeURIComponent(
      domain
    )}&sz=${size}`,
  duck: (domain) =>
    `https://icons.duckduckgo.com/ip3/${encodeURIComponent(domain)}.ico`,
};

function getDomainFromUrl(urlStr) {
  if (!urlStr) return "";
  try {
    const u = new URL(urlStr);
    return u.hostname;
  } catch {
    return urlStr.replace(/^https?:\/\//, "").split("/")[0];
  }
}

function deriveNameFromDomain(domain) {
  if (!domain) return "";
  const parts = domain.split(".").filter(Boolean);
  const sld = parts.length >= 2 ? parts[parts.length - 2] : parts[0];
  return sld.charAt(0).toUpperCase() + sld.slice(1);
}

// ---- state used by template ----
const website = reactive({
  title: "Loading…",
  domain: "",
  favicon: "",
});

const user = JSON.parse(localStorage.getItem("user") || "{}");


const userData = reactive({
  project_url: user.project_url || "",
});
const showButtons = computed(() => props.showButtons && !!userData.project_url);


// hydrate from localStorage & set favicon/title
onMounted(async () => {
  try {
    const raw = localStorage.getItem("user");
    if (raw) {
      const parsed = JSON.parse(raw);
      if (parsed?.project_url) {
        userData.project_url = parsed.project_url;
      }
    }
  } catch {
    // ignore parse errors
  }

  const domain = getDomainFromUrl(userData.project_url);
  const title = deriveNameFromDomain(domain) || domain || "Website";
  let favicon = FAVICON.google(domain, 64);

  // keep Google S2; if <img> fails, it will hide via @error
  website.title = title;
  website.domain = domain;
  website.favicon = favicon;
});
</script>

<style scoped>
.fa-duotone-group .opacity-40 {
  opacity: 0.4;
}

.w-10\.5 {
  width: 42px;
}
.h-10\.5 {
  height: 42px;
}

@media (max-width: 768px) {
  .website-header-container {
    @apply flex-col gap-4 items-start;
  }
  .header-actions {
    @apply w-full justify-between flex-wrap gap-2;
  }
  .action-btn {
    @apply text-xs px-3 py-1.5;
  }
}
</style>
