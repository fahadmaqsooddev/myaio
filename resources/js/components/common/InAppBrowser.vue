<template>
    <div class="rounded-xl shadow-xl overflow-hidden mx-auto p-0 w-[100%]">
      <!-- Header -->
      <div class="flex items-center text-white justify-between bg-[#2d2f34] p-4">
        <span class="font-semibold text-lg">
          <span v-if="search && country">
            Search results for <span class="font-bold">🔎 {{ search }}</span>
            in <span class="font-bold flex-inline items-center"><span class="mr-1">{{ country.flag }}</span>{{ country.label }}</span>
          </span>
          <span v-else>
            Search results preview
          </span>
        </span>
        <div class="flex gap-5">
          <!-- Device Tabs (optional) -->
          <button v-for="d in deviceTabs"
            :key="d.value"
            :class="['text-2xl', device === d.value ? 'text-white' : 'text-[#bfc3cd]']"
            @click="device = d.value"
            :title="d.label"
          ><span v-html="d.icon"/> </button>
        </div>
      </div>
      <!-- Preview Body -->
       <div class="bg-white relative flex flex-col"  style="height: 410px;">
        <div class="flex gap-5 self-end w-51 ml-3 pr-4">
          <span v-for="d in deviceTabs" :class="[device == d.value ? 'bg-[#8C68FC]' : 'bg-white','w-8 h-1 ']"></span>
        </div>
        <div class="flex items-center justify-center flex-1">
          <!-- Loader -->
          <div v-if="loading" class="absolute inset-0 bg-white bg-opacity-80 flex flex-col items-center justify-center z-10">
            <svg class="animate-spin h-10 w-10 text-[#8C68FC]" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-20" cx="12" cy="12" r="10" stroke="#8C68FC" stroke-width="4" />
              <path class="opacity-80" fill="#8C68FC" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            <div class="mt-2 text-[#8C68FC] text-lg font-semibold">Loading results…</div>
          </div>
    
          <!-- No Query Yet -->
          <div v-else-if="!search">
            <span class="text-[#181A1F] text-base font-medium">
              Enter a Keyword and location to preview results.
            </span>
          </div>
    
          <!-- Results -->
          <iframe
            v-else
            :src="iframeUrl"
            class="absolute inset-0 w-full h-full border-none bg-white"
            :key="iframeUrl"
          ></iframe>
        </div>
       </div>
    </div>
  </template>
  
  <script setup>
  import { ref, watch, computed } from 'vue'
  
  // Props from parent
  const props = defineProps({
    search: String,              // keyword
    country: Object,             // { flag, label, value }
    engine: { type: String, default: 'google' } // can use for different providers
  })
  
  // Device tab switching
  const deviceTabs = [
    { value: 'desktop', label: 'Desktop', icon: `
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
        <rect x="3" y="5" width="18" height="12" rx="2" stroke="currentColor" stroke-width="2" fill="none"/>
        <rect x="9" y="19" width="6" height="2" rx="1" fill="currentColor"/>
      </svg>`
 },
    { value: 'android', label: 'Android', icon:  `
      <svg width="24" height="24" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
        <g>
          <path fill="currentColor" d="M6.802 20.283c0 1.23-0.857 2.237-1.904 2.237s-1.905-1.006-1.905-2.237v-7.321c0-1.23 0.857-2.237 1.905-2.237s1.904 1.007 1.904 2.237v7.321zM29.007 20.283c0 1.23-0.857 2.237-1.905 2.237s-1.905-1.006-1.905-2.237v-7.321c0-1.23 0.857-2.237 1.905-2.237s1.905 1.007 1.905 2.237v7.321zM20.164 3.649l1.222-2.193c0.1-0.179 0.070-0.388-0.065-0.463s-0.329 0.009-0.428 0.188l-1.25 2.244c-1.115-0.439-2.364-0.684-3.684-0.684-1.33 0-2.588 0.25-3.71 0.695l-1.256-2.254c-0.1-0.179-0.293-0.264-0.428-0.188s-0.165 0.284-0.065 0.463l1.228 2.204c-2.555 1.2-4.276 3.453-4.276 6.035 0 0.262 0.019 0.521 0.053 0.776h16.909c0.035-0.255 0.053-0.513 0.053-0.776 0-2.59-1.732-4.849-4.301-6.046zM12.097 7.477c-0.411 0-0.744-0.333-0.744-0.744s0.333-0.744 0.744-0.744 0.744 0.333 0.744 0.744c0 0.411-0.333 0.744-0.744 0.744zM19.861 7.477c-0.411 0-0.744-0.333-0.744-0.744s0.333-0.744 0.744-0.744 0.744 0.333 0.744 0.744c0 0.411-0.333 0.744-0.744 0.744zM7.45 11.211v12.471h0.007c0.087 1.053 1.056 1.89 2.23 1.89h12.541c1.173 0 2.142-0.837 2.23-1.89h0.007v-12.471h-17.014zM14.74 25.51v3.858c0 1.23-0.857 2.237-1.905 2.237s-1.904-1.007-1.904-2.237v-3.855zM21.088 25.508v3.86c0 1.23-0.857 2.237-1.905 2.237s-1.905-1.007-1.905-2.237v-3.86z"></path>
        </g>
      </svg>`
    },
    { value: 'ios', label: 'iOS', icon: `
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
        <path d="M17.47 13.37c-.01-2.15 1.76-3.17 1.84-3.22-1-1.45-2.56-1.65-3.11-1.68-1.33-.14-2.6.78-3.27.78-.67 0-1.72-.76-2.84-.74-1.46.02-2.8.85-3.54 2.16-1.5 2.6-.38 6.46 1.08 8.58.72 1.04 1.58 2.22 2.71 2.18 1.09-.04 1.5-.7 2.82-.7 1.33 0 1.7.7 2.83.68 1.17-.02 1.9-1.05 2.61-2.09.83-1.22 1.18-2.4 1.19-2.46-.03-.01-2.28-.87-2.31-3.44zM15.09 4.7c.57-.69.95-1.65.85-2.61-.82.03-1.81.55-2.4 1.24-.53.62-.99 1.6-.82 2.54.87.07 1.78-.44 2.37-1.17z" fill="currentColor"/>
      </svg>`
    }
  ]
  const device = ref('desktop')
  
  // Loading state
  const loading = ref(false)
  const iframeUrl = computed(() => {
    if (!props.search) return null
    // Customize Google search URL as needed, can use Bing, Yelp, etc
    let base = 'https://www.google.com/search?'
    const q = encodeURIComponent(props.search)
    let gl = 'us'
    if (props.country?.value === 'gb') gl = 'uk'
    else if (props.country?.value === 'ca') gl = 'ca'
    else if (props.country?.value === 'au') gl = 'au'
    else if (props.country?.value === 'de') gl = 'de'
    else if (props.country?.value === 'worldwide') gl = ''
    // 'gl' is for Google location parameter (optional)
    return `${base}q=${q}${gl ? `&gl=${gl}` : ''}`
  })
  
  // Simulate loading on query change
  watch([() => props.search, () => props.country, device], ([newSearch, newCountry, newDevice]) => {
    if (!newSearch) return
    loading.value = true
    setTimeout(() => { loading.value = false }, 1100) // Fake load for 1s
  })
  
  // If you want to reload iframe on device switch (different user-agents), you can change iframe key
  
  </script>
  