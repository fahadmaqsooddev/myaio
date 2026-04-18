<!-- SidebarIssuesPage.vue -->
<template>
  <div v-if="isOpen" class="fixed inset-0 z-[999]">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-[#131327]" @click="$emit('close')"></div>
    
    <!-- Panel -->
    <div class="absolute inset-y-0 right-0 w-[88%] bg-[#131327] shadow-2xl border-l border-gray-200 flex flex-col">
      <!-- Header -->
       <header class="px-6 py-4 border-b border-gray-700 bg-[#131327]">
        <div class="flex items-start justify-between">
          <div class="min-w-0">
            <h1 class="text-xl font-semibold text-gray-900">Page Issues</h1>
            <a
            v-if="pageUrl"
            :href="pageUrl"
            target="_blank"
            class="block text-xs text-gray-600 hover:text-indigo-700 text-white truncate"
            :title="pageUrl"
            >{{ pageUrl }}</a>
          </div>
          
          <div class="flex items-center gap-3">
            <p class="text-[11px] text-white">Last update: {{ lastUpdatedTime }}</p>
            <button
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium px-4 py-2 transition"
            @click="recrawl"
            >
            <i class="fas fa-rotate-right"></i>
            Recrawl Page
          </button>
          <button class="text-white hover:text-gray-900" @click="$emit('close')" aria-label="Close">
            <i class="fas fa-times text-lg"></i>
          </button>
        </div>
      </div>
      
      <!-- Health (matches look & feel in screenshot) -->
      <div class="mt-4">
        <!-- <div class="flex items-center justify-between">
          <div>
            <span class="text-sm text-gray-700">Page Health: </span>
            <span class="font-bold text-gray-900">{{ score1000 }}/1000</span>
          </div>
        </div> -->
        <div class="mt-2 h-2 bg-gray-100 rounded overflow-hidden">
          <div
          class="h-full bg-orange-500"
          :style="{ width: scoreBar + '%' }"
          role="progressbar"
          :aria-valuenow="scoreBar"
          aria-valuemin="0"
          aria-valuemax="100"
          ></div>
        </div>
      </div>
    </header>
    
    <!-- Content -->
    <div class="flex-1 min-h-0 flex">
      <!-- Loading -->
      <div v-if="loading" class="flex-1 flex items-center justify-center">
        <div class="text-center">
          <i class="fas fa-circle-notch fa-spin text-3xl text-indigo-600"></i>
          <p class="mt-4 text-gray-600">Analyzing page...</p>
        </div>
      </div>
      
      <!-- Error -->
      <div v-else-if="error" class="flex-1 p-8">
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-lg">
          <div class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-rose-500 mt-1"></i>
            <div>
              <h3 class="font-medium text-rose-900">Failed to load SEO data</h3>
              <p class="text-sm text-rose-700">{{ error }}</p>
              <button @click="fetchSeoData(pageUrl)" class="mt-2 text-sm text-rose-900 hover:text-rose-700">
                <i class="fas fa-redo mr-1"></i> Retry
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Loaded -->
      <template v-else>
        <!-- Left rail -->
        <aside class="w-[360px] border-r border-gray-200 overflow-y-auto bg-[#131327]">
          <div class="p-4 space-y-2">
            <div class="text-[11px] uppercase tracking-wider text-white mb-1">Page Health: {{ score1000 }}/1000</div>
            
            <div
            v-for="cat in categoryOrder"
            :key="cat.id"
            class="cursor-pointer rounded-lg"
            @click="activeCategory = cat.id"
            >
           <div
              class="flex items-center justify-between px-4 py-3 transition"
              :class="activeCategory === cat.id
                ? 'bg-[#1D1D3A] border border-gray-600'
                : 'bg-[#131327] border border-gray-700 hover:bg-[#1A1A33]'"
            >
            <div class="flex items-center gap-3">
              <i :class="cat.icon" class="text-white w-5 text-center"></i>
              <div>
                <div class="font-medium text-sm text-white">{{ cat.label }}</div>
                <div class="text-xs text-white">
                  {{ categoryIssueCount(cat.id) }} issues found
                  <span class="mx-1">·</span>
                  {{ categoryCompliantCount(cat.id) }} compliant
                </div>
              </div>
            </div>
            
            <span
            v-if="categoryIssueCount(cat.id) > 0"
            class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 text-xs font-medium rounded-full bg-rose-100 text-rose-600"
            >
            {{ categoryIssueCount(cat.id) }}
          </span>
        </div>
      </div>
      
  </div>
</aside>

<!-- Right detail -->
<main class="flex-1 overflow-y-auto bg-[#131327]">
  <div class="px-6 py-5 max-w-[980px]">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-gray-900 text-lg font-semibold">
        {{ activeCategoryTitle }}:
        <span class="text-white font-normal">
          {{ categoryIssueCount(activeCategory) }} issues found and {{ categoryCompliantCount(activeCategory) }} compliant
        </span>
      </h3>
      <div class="text-sm text-white">
        <span v-if="categoryIssueCount(activeCategory) > 0 && categoryCompliantCount(activeCategory) > 0">
          {{ categoryIssueCount(activeCategory) }} issues and {{ categoryCompliantCount(activeCategory) }} compliant
        </span>
        <span v-else-if="categoryIssueCount(activeCategory) > 0">
          {{ categoryIssueCount(activeCategory) }} issues found
        </span>
        <span v-else-if="categoryCompliantCount(activeCategory) > 0">
          {{ categoryCompliantCount(activeCategory) }} compliant
        </span>
        <span v-else>
          No items
        </span>
      </div>    
      
    </div>
    
    <!-- Issues -->
    <!-- Issues + Compliant -->
<div class="space-y-3">
  <!-- Issues -->
  <div
    v-for="iss in activeIssues"
    :key="iss.id"
    class="rounded-lg bg-white p-4 border border-gray-200"
  >
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <i :class="severityIcon(iss.severity)"></i>
        <span class="text-gray-900 font-medium">{{ iss.title }}</span>
      </div>
      <span
        v-if="typeof iss.health === 'number'"
        class="text-xs font-medium text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-full"
      >
        Health: +{{ iss.health }}
      </span>
    </div>
    <p v-if="iss.description" class="mt-2 text-sm text-gray-700">{{ iss.description }}</p>
  </div>

  <!-- Compliant -->
  <div
    v-for="ok in activeCompliant"
    :key="ok.id"
    class="rounded-lg bg-white p-4 border border-gray-200"
  >
    <div class="flex items-center gap-2">
      <i class="fas fa-check-circle text-emerald-500"></i>
      <span class="text-gray-900 font-medium">{{ ok.title }}</span>
    </div>
    <p v-if="ok.description" class="mt-2 text-sm text-gray-700">{{ ok.description }}</p>
  </div>

  <!-- Empty state -->
  <div
    v-if="activeIssues.length === 0 && activeCompliant.length === 0"
    class="rounded-lg bg-white p-10 text-center border border-gray-200"
  >
    <i class="fas fa-check-circle text-emerald-500 text-2xl"></i>
    <p class="mt-2 text-gray-700">No items in this category.</p>
  </div>
</div>


</div>
</main>
</template>
</div>
</div>
</div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import axios from 'axios'

/* =========================
Props
========================= */
const props = defineProps({
  isOpen: { type: Boolean, default: true },
  pageUrl: { type: String, required: true },  // <-- accept from parent
  initialCategory: { type: String, default: 'images' }, // default open “Images”
})



const emit = defineEmits(['close', 'recrawl'])

const recrawl = () => {
  emit('recrawl', props.pageUrl)   // notify parent
  fetchSeoData(props.pageUrl)      // still refresh sidebar itself
}

/* =========================
State
========================= */
const loading = ref(false)
const error = ref(null)
const lastUpdatedTime = ref('—')
const score1000 = ref(0)
const seoData = ref({
  // we’ll replace this with the real payload
  counts: {},
  checks: {},
  meta: {},
  raw: {},
})
const compliantOpen = ref(true)
const activeCategory = ref(props.initialCategory)

/* =========================
Fetch
========================= */
const fetchSeoData = async (url) => {
  console.log("Fetch SEO Data Clicked");
  loading.value = true
  error.value = null
  try {
    const token = localStorage.getItem("token")
    const res = await axios.post(
    `${import.meta.env.VITE_API_BASE_URL || '/api'}/seo/instant`,
    { url },
    {
      headers: {
        Authorization: `Bearer ${token}`,
        "Content-Type": "application/json"
      }
    }
    )
    
    console.log("Full Response Data",res);
    
    const d = res.data || {}
    seoData.value = d
    score1000.value = Number(d.score_1000 ?? 0)
    lastUpdatedTime.value = d.fetched_at
    ? new Date(d.fetched_at).toLocaleString()
    : '—'
  } catch (e) {
    error.value = e?.message || 'Failed to fetch SEO data'
  } finally {
    loading.value = false
  }
}


onMounted(() => {
  fetchSeoData(props.pageUrl)
})

/* =========================
Category config (order/icons)
========================= */
const categoryOrder = [
{ id: 'links',   label: 'Links',        icon: 'fas fa-link' },
{ id: 'images',  label: 'Images',       icon: 'fas fa-image' },
{ id: 'content', label: 'Content',      icon: 'fas fa-file-alt' },
{ id: 'title',   label: 'Page Title',   icon: 'fas fa-heading' },
{ id: 'unique',  label: 'Uniqueness',   icon: 'fas fa-clone' },
{ id: 'og',      label: 'OG Meta',      icon: 'fas fa-globe' },
{ id: 'twitter', label: 'Twitter Meta', icon: 'fab fa-twitter' },
{ id: 'hreflang',label: 'Hreflang',     icon: 'fas fa-language' },
{ id: 'headers', label: 'Page Headers', icon: 'fas fa-list' },

// ➕ Add these
{ id: 'robots',   label: 'Robots',      icon: 'fas fa-robot' },
{ id: 'sitemap',  label: 'Sitemap',     icon: 'fas fa-sitemap' },
{ id: 'schema',   label: 'Schema',      icon: 'fas fa-code' },
{ id: 'analytics',label: 'Analytics',   icon: 'fas fa-chart-line' },
{ id: 'canonical',label: 'Canonical',   icon: 'fas fa-link' },
{ id: 'url',      label: 'Page URL',    icon: 'fas fa-link' },
]


/* =========================
Mapping helpers
========================= */
const KB = (n) => Number(n || 0)
const B  = (n) => Number(n || 0)
const fmtKB = (k) => (KB(k) >= 1024 ? (KB(k)/1024).toFixed(1)+' MB' : KB(k)+' KB')
const fmtBytes = (b) => {
  const kb = B(b) / 1024
  return kb >= 1024 ? (kb/1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB'
}

/* =========================
Build category items from payload
========================= */
const allCategoryItems = computed(() => {
  const d = seoData.value || {}
  const counts = d.counts || {}
  const checks = d.checks || {}
  const meta = d.meta || {}
  const raw  = d.raw  || {}
  
  /* Images */
  const images = { issues: [], compliant: [] }
  if (checks.no_image_alt) {
    images.issues.push({
      id: 'img-alt',
      title: 'Images missing alt attribute',
      description: 'Alt tags help search engines understand image content.',
      severity: 'error',
    })
  } else {
    images.compliant.push({
      id: 'img-ok',
      title: 'Images have alt attributes',
      severity: 'ok',
    })
  }
  
  /* Content */
  const content = { issues: [], compliant: [] }
  if (checks.render_blocking) {
    content.issues.push({
      id: 'render-blocking',
      title: 'Render-blocking resources',
      severity: 'warn',
    })
  }
  
  /* Links */
  const links = { issues: [], compliant: [] }
  if (counts.external > 20) {
    links.issues.push({
      id: 'too-many-external',
      title: `Too many external links (${counts.external})`,
      severity: 'error',
    })
  } else {
    links.compliant.push({
      id: 'external-ok',
      title: 'External links under limit',
      severity: 'ok',
    })
  }
  
  /* Title */
  const title = { issues: [], compliant: [] }
  if (checks.title_too_long) {
    title.issues.push({
      id: 'title-too-long',
      title: 'Title too long',
      severity: 'error',
    })
  } else {
    title.compliant.push({
      id: 'title-ok',
      title: 'Title length is fine',
      severity: 'ok',
    })
  }
  
  /* OG */
  const og = { issues: [], compliant: [] }
  if (meta.social?.['og:title']) {
    og.compliant.push({ id: 'og-ok', title: 'OG tags found', severity: 'ok' })
  }
  
  /* Twitter */
  const twitter = { issues: [], compliant: [] }
  if (meta.social?.['twitter:card']) {
    twitter.compliant.push({ id: 'tw-ok', title: 'Twitter card tags found', severity: 'ok' })
  }
  
  /* Hreflang */
  const hreflang = { issues: [], compliant: [] }
  
  /* Headers */
  const headers = { issues: [], compliant: [] }
  if (meta.htags?.h1?.length > 0) {
    headers.compliant.push({
      id: 'h1-ok',
      title: `H1: ${meta.htags.h1.join(', ')}`,
      severity: 'ok',
    })
  } else {
    headers.issues.push({ id: 'no-h1', title: 'No H1 found', severity: 'error' })
  }
  
  /* Uniqueness */
  const unique = { issues: [], compliant: [] }
  if (checks.duplicate_meta || checks.duplicate_title) {
    unique.issues.push({ id: 'duplicate-meta', title: 'Duplicate meta/title', severity: 'error' })
  } else {
    unique.compliant.push({ id: 'unique-ok', title: 'Unique meta/title', severity: 'ok' })
  }
  
  /* Robots */
  const robots = { issues: [], compliant: [] }
  if (checks.robots) {
    robots.compliant.push({ id: 'robots-ok', title: 'Robots valid', severity: 'ok' })
  } else {
    robots.issues.push({ id: 'robots-missing', title: 'Robots missing', severity: 'error' })
  }
  
  /* Sitemap */
  const sitemap = { issues: [], compliant: [] }
  if (checks.sitemap) {
    sitemap.compliant.push({ id: 'sitemap-ok', title: 'Sitemap found', severity: 'ok' })
  } else {
    sitemap.issues.push({ id: 'sitemap-missing', title: 'Sitemap missing', severity: 'warn' })
  }
  
  /* Schema */
  const schema = { issues: [], compliant: [] }
  if (checks.has_schema) {
    schema.compliant.push({ id: 'schema-ok', title: 'Schema found', severity: 'ok' })
    if (checks.schema_errors) {
      schema.issues.push({ id: 'schema-error', title: 'Schema errors', severity: 'warn' })
    }
  } else {
    schema.issues.push({ id: 'no-schema', title: 'Schema missing', severity: 'warn' })
  }
  
  /* Analytics */
  const analytics = { issues: [], compliant: [] }
  if (checks.analytics) {
    analytics.compliant.push({ id: 'analytics-ok', title: 'Analytics detected', severity: 'ok' })
  } else {
    analytics.issues.push({ id: 'no-analytics', title: 'Analytics missing', severity: 'warn' })
  }
  
  /* Canonical */
  const canonical = { issues: [], compliant: [] }
  if (checks.canonical) {
    canonical.compliant.push({ id: 'canonical-ok', title: 'Canonical present', severity: 'ok' })
  } else {
    canonical.issues.push({ id: 'no-canonical', title: 'Canonical missing', severity: 'error' })
  }
  
  /* Page URL */
  const url = {
    issues: [],
    compliant: [{ id: 'url-ok', title: 'URL valid and crawlable', severity: 'ok' }],
  }
  
  return {
    images, content, links, title, og, twitter, hreflang,
    headers, unique, robots, sitemap, schema, analytics, canonical, url
  }
})


/* =========================
Derived UI
========================= */
const scoreBar = computed(() => Math.min(100, Math.max(0, score1000.value / 10)))

const activeCategoryTitle = computed(() => {
  return categoryOrder.find(c => c.id === activeCategory.value)?.label || 'Issues'
})

const categoryIssueCount = (catId) => {
  const bag = allCategoryItems.value[catId]
  return bag ? (bag.issues?.length || 0) : 0
}
const categoryCompliantCount = (catId) => {
  const bag = allCategoryItems.value[catId]
  return bag ? (bag.compliant?.length || 0) : 0
}

const activeIssues = computed(() => allCategoryItems.value[activeCategory.value]?.issues || [])
const activeCompliant = computed(() => allCategoryItems.value[activeCategory.value]?.compliant || [])

/* Compliant group (left accordion) static entries to match screenshot style */
const compliantStatic = [
{ id: 'schema',      name: 'Schema',            message: 'No issues found' },
{ id: 'pageurl',     name: 'Page URL',          message: 'No issues found' },
{ id: 'metadesc',    name: 'Meta Description',  message: 'No issues found' },
{ id: 'robots',      name: 'Robots',            message: 'No issues found' },
{ id: 'sitemap',     name: 'Sitemap',           message: 'No issues found' },
{ id: 'analytics',   name: 'Analytics',         message: 'No issues found' },
{ id: 'canonical',   name: 'Canonical Link',    message: 'No issues found' },
]

/* =========================
UI helpers
========================= */
const severityIcon = (s) => {
  if (s === 'error') return 'fas fa-circle-xmark text-rose-500'
  if (s === 'warn')  return 'fas fa-triangle-exclamation text-amber-500'
  return 'fas fa-check-circle text-emerald-500'
}
</script>

<style scoped>
/* Slim, light scrollbars */
aside, main { 
  scrollbar-width: thin; 
  scrollbar-color: #e5e7eb #ffffff; 
}
aside::-webkit-scrollbar, 
main::-webkit-scrollbar { 
  width: 8px; 
}
aside::-webkit-scrollbar-thumb, 
main::-webkit-scrollbar-thumb { 
  background: #e5e7eb; 
  border-radius: 9999px; 
}
</style>
