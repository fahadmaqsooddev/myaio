<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
    <template #header>
      <section class="hero-section px-20 py-24 bg-[#131327] text-white">
        <h1 class="text-4xl font-semibold mb-2">Keyword Rank Tracker</h1>
        <p class="text-gray-400 max-w-2xl leading-relaxed">
          Track positions, traffic, and search visibility for the target keywords that
          matter most to your SEO strategy.<br />
          For more accurate tracking, select the city or state you want to rank in.
        </p>
        
        <!-- WEBSITE FORM -->
        <div
        class="flex flex-wrap items-start mt-5 max-w-5xl bg-[#131327] text-white p-5 rounded-lg gap-x-4 gap-y-3"
        >
        <!-- 🌐 Website Input -->
        <div class="flex flex-col min-w-[260px] flex-1 relative">
          <label class="text-sm text-white mb-1 block">Enter Website</label>
          
          <div class="relative">
            <input
            v-model="form.website"
            placeholder="Enter website link"
            @blur="validateHeroWebsite(form.website)"
            class="w-full h-[42px] px-4 rounded-lg bg-[#0F1020] text-white placeholder-gray-500
                 focus:outline-none focus:ring-1 focus:ring-[#2979FF] transition-all"
            :class="heroErrors.website 
            ? 'ring-1 ring-red-500 bg-[#2A0F0F] text-red-300 placeholder-red-400' 
            : ''"
            />
            
            <!-- Error Message (absolute but positioned below field) -->
            <transition name="fade">
              <p
              v-if="heroErrors.website"
              class="absolute left-0 text-sm text-red-400 leading-tight mt-1"
              style="top: 46px"
              >
              ⚠ {{ heroErrors.website }}
            </p>
          </transition>
        </div>
      </div>
      
      <!-- 🧭 Scope Dropdown -->
      <div class="flex flex-col justify-end w-32">
        <label class="text-sm text-white mb-1 invisible">Scope</label>
        <select
        v-model="form.scope"
        class="w-full h-[42px] px-3 rounded-lg bg-[#0F1020] text-white cursor-pointer
               focus:outline-none focus:ring-1 focus:ring-[#2979FF] transition-all"
        >
        <option value="domain">Domain</option>
        <option value="targetpage">Target Page</option>
      </select>
    </div>
    
    <!-- 🇺🇸 Country Selector -->
    <div class="flex flex-col justify-end w-40">
      <label class="text-sm text-white mb-1 invisible">Country</label>
      <div class="h-[42px]">
        <CountrySelector
        v-model="country"
        :preferredCountries="['US','CA']"
        :defaultCountry="'US'"
        :enabledFlags="true"
        :enabledCountryCode="false"
        :open="countryDropdownOpen"
        @update:open="countryDropdownOpen = $event"
        class="w-full h-full rounded-lg px-3 text-white cursor-pointer
                 focus:ring-1 focus:ring-[#2979FF] transition-all flex items-center bg-[#0F1020]"
        />
      </div>
    </div>
    
    <!-- 🚀 Start Tracking Button -->
    <div class="flex flex-col justify-end w-40">
      <label class="text-sm text-white mb-1 invisible">Action</label>
      <button
      type="button"
      @click="startTracking"
      class="w-full h-[42px] bg-[#2979FF] text-white rounded-lg text-base font-medium
               hover:bg-[#1E63D8] transition-all shadow-sm"
      >
      Start Tracking
    </button>
  </div>
</div>

</section>
</template>
<template #content>

  <!-- TRACKED SITES LIST -->
  <div class="px-6 pb-16 space-y-4 bg-[#131327] min-h-screen">
    <!-- FILTER & SORT BAR -->
    <div class="flex items-center gap-3 bg-[#131327] text-white p-4 rounded-lg mt-4 max-w-4xl">
      <!-- Search -->
      <div class="relative">
        <input
        v-model="filters.search"
        placeholder="Search by URL"
        class="w-64 pl-10 pr-4 py-2 rounded-md text-sm bg-[#0F1020] border border-[#1D1D31]
             text-white placeholder-gray-500 focus:outline-none focus:border-[#2979FF] transition-all"
        />
        <svg
        class="absolute left-3 top-2.5 h-4 w-4 text-gray-400"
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
    
    <!-- Avg Position Button -->
    <div class="relative" @click.stop="toggleDropdown('avgPosition')">
      <button
      type="button"
      class="px-3 py-1.5 bg-[#0F1020] border border-[#7056D8] rounded text-sm flex items-center gap-2"
      >
      <template v-if="!appliedFilters.avgPosition">
        Avg Position
        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 320 512">
          <path
          d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128
            c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192
            c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
          />
        </svg>
      </template>
      
      <template v-else>
        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
          Avg Position: <strong>{{ appliedFilters.avgPosition.value }}</strong>
          <button @click.stop="removeFilter('avgPosition')" class="text-purple-600 hover:text-purple-900">
            ×
          </button>
        </span>
      </template>
    </button>
    
    <!-- Dropdown -->
    <div
    v-if="activeDropdown === 'avgPosition'"
    class="absolute top-full left-0 mt-2 w-56 bg-[#0F1020] border border-[#1D1D31]
             rounded-lg shadow-lg z-50 p-4"
    @click.stop
    >
    <div class="space-y-3">
      <label
      v-for="(label, value) in filterOptions"
      :key="value"
      class="flex items-center space-x-2 cursor-pointer"
      >
      <input
      type="radio"
      name="avgPosition"
      :value="value"
      v-model="avgPositionFilter.condition"
      class="appearance-none w-4 h-4 rounded-full border border-gray-400 cursor-pointer
                   checked:border-purple-500 checked:bg-purple-600 transition-all"
      />
      <span class="text-sm text-gray-300">{{ label }}</span>
    </label>
    
    <input
    type="number"
    v-model="avgPositionFilter.value"
    placeholder="Enter value"
    class="w-full mt-2 px-3 py-2 bg-[#131327] border border-[#1D1D31] rounded-md text-sm text-white focus:ring-1 focus:ring-[#7056D8]"
    />
    
    <button
    @click.stop="applyFilter('avgPosition')"
    class="w-full py-2 px-4 bg-[#7056D8] hover:bg-[#5E48B8] text-white rounded-md text-sm font-medium transition"
    >
    Apply Filter
  </button>
</div>
</div>
</div>

<!-- Traffic Button -->
<div class="relative" @click.stop="toggleDropdown('traffic')">
  <button
  type="button"
  class="px-3 py-1.5 bg-[#0F1020] border border-[#2979FF] rounded text-sm flex items-center gap-2"
  >
  <template v-if="!appliedFilters.traffic">
    Traffic
    <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 320 512">
      <path
      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128
            c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192
            c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
      />
    </svg>
  </template>
  
  <template v-else>
    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
      Traffic: <strong>{{ appliedFilters.traffic.value }}</strong>
      <button @click.stop="removeFilter('traffic')" class="text-blue-600 hover:text-blue-900">
        ×
      </button>
    </span>
  </template>
</button>

<div
v-if="activeDropdown === 'traffic'"
class="absolute top-full left-0 mt-2 w-56 bg-[#0F1020] border border-[#1D1D31]
             rounded-lg shadow-lg z-50 p-4"
@click.stop
>
<div class="space-y-3">
  <label
  v-for="(label, value) in filterOptions"
  :key="value"
  class="flex items-center space-x-2 cursor-pointer"
  >
  <input
  type="radio"
  name="traffic"
  :value="value"
  v-model="trafficFilter.condition"
  class="appearance-none w-4 h-4 rounded-full border border-gray-400 cursor-pointer
                   checked:border-blue-500 checked:bg-blue-600 transition-all"
  />
  <span class="text-sm text-gray-300">{{ label }}</span>
</label>

<input
type="number"
v-model="trafficFilter.value"
placeholder="Enter value"
class="w-full mt-2 px-3 py-2 bg-[#131327] border border-[#1D1D31] rounded-md text-sm text-white focus:ring-1 focus:ring-[#2979FF]"
/>

<button
@click.stop="applyFilter('traffic')"
class="w-full py-2 px-4 bg-[#2979FF] hover:bg-[#1E5FCC] text-white rounded-md text-sm font-medium transition"
>
Apply Filter
</button>
</div>
</div>
</div>

<!-- SORT BY Button -->
<div class="relative" @click.stop="toggleDropdown('sort')">
  <button
  type="button"
  class="px-3 py-1.5 bg-[#0F1020] border border-[#1D1D31] rounded text-sm flex items-center gap-2 hover:bg-[#1A1B2D] transition"
  >
  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M3 12h12m-9 8h18" />
  </svg>
  Sort by
  <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 320 512">
    <path
    d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128
          c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192
          c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
    />
  </svg>
</button>

<!-- SORT Dropdown -->
<div
v-if="activeDropdown === 'sort'"
class="absolute top-full left-0 mt-2 w-56 bg-[#0F1020] border border-[#1D1D31] rounded-lg shadow-lg z-50 py-2"
@click.stop
>
<div
v-for="(label, value) in sortOptions"
:key="value"
@click="applySort(value)"
class="px-4 py-2 hover:bg-[#1C1C2E] cursor-pointer text-sm text-gray-300 rounded transition"
>
{{ label }}
</div>
</div>
</div>
</div>
<!-- Loader -->
<div v-if="isLoadingSites" class="flex justify-center items-center h-40">
  <svg class="animate-spin h-8 w-8 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
  </svg>
  <span class="ml-3 text-white">Loading sites...</span>
</div>

<!-- Error -->
<div v-else-if="hasErrorSites" class="text-center text-red-600 font-medium">
  Failed to load sites. Please try again later.
</div>
<template v-else>
  <div v-for="site in filteredSites" :key="site.id" class="bg-[#1A1A2E] rounded-lg shadow-sm text-gray-100">
    <div class="grid grid-cols-12 items-stretch min-h-[160px]">
      <!-- LEFT SIDE - Site Info (4 columns) -->
      <div class="col-span-4 px-6 py-8 flex items-start gap-4 min-w-0">
        <!-- Logo -->
        <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
          <img :src="site.favicon" :alt="site.name" class="w-full h-full object-cover" loading="lazy" />
        </div>
        
        <!-- Site Info -->
        <div class="flex-1 min-w-0">
          <!-- Location and Name -->
          <div class="flex items-center gap-2 mb-3">
            <span class="text-xs text-white font-medium">{{ getCountryName(site.country) }}</span>
            <!-- <img :src="site.countryFlag" :alt="site.country" class="w-4 h-2.5 object-cover" /> -->
          </div>
          
          <h3 class="font-semibold text-white text-lg mb-2 truncate">{{ site.name }}</h3>
          <div class="text-sm text-white mb-6">{{ site.domain }}</div>
          
          <!-- Meta Info -->
          <div class="space-y-3 mb-6">
            <div class="flex items-center justify-between">
              <span class="text-sm text-white">Tracked Keywords</span>
              <span class="font-semibold text-white">{{ site.trackedKeywords }}</span>
            </div>
            <div class="flex items-center justify-between text-sm text-white">
            
              <span class="text-sm text-white">Updated</span>
              <span class="font-semibold text-white">{{ site.updated }}</span>

            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex items-center gap-2">
            <button
            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors relative z-[20]"
            @click="viewKeywords(site)"
            >
            View Keywords
          </button>
          <div class="relative z-[10] overflow-visible">
            <button @click="toggleSiteMenu(site.id)" class="p-2 rounded-lg transition-colors">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
              </path>
            </svg>
          </button>
          
          <!-- Dropdown Menu -->
          <!-- Dropdown Menu (Dark Theme) -->
          <div
          v-if="activeSiteMenu === site.id"
          class="absolute top-full right-0 mt-2 w-48 bg-[#0F1020] border border-[#1D1D31]
         rounded-lg shadow-lg z-50 py-1 transition-all"
          style="position: absolute; z-index: 9999; min-width: 12rem;"
          @click.stop
          >
          <button
          @click="openSiteSettings(site)"
          class="w-full px-4 py-2 text-left text-sm text-gray-300 hover:bg-[#1C1C2E] hover:text-white transition"
          >
          ⚙️ Settings
        </button>
        
        <button
        @click="openKeywordManager(site)"
        class="w-full px-4 py-2 text-left text-sm text-gray-300 hover:bg-[#1C1C2E] hover:text-white transition"
        >
        ➕ Add / Remove Keywords
      </button>
      
      <button
      @click="deleteSite(site)"
      class="w-full px-4 py-2 text-left text-sm text-red-400 hover:bg-[#2C1C1C] hover:text-red-300 transition"
      >
      🗑 Delete
    </button>
  </div>
  
</div>
</div>
</div>
</div>

<!-- RIGHT SIDE - Metrics (8 columns total, each metric gets ~2.67 columns) -->

<!-- Avg Position -->
<div class="col-span-3 p-6 border-l border-gray-100">
  <div class="flex items-center gap-2 mb-3">
    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
    <span class="text-sm font-medium text-white">Avg. Position</span>
  </div>
  <div class="flex items-center gap-2 ">
    <span class="text-2xl font-semibold text-white">{{ site.avgPosition }}</span>
    <div v-if="site.avgPositionDelta !== 0" class="flex items-center">
      <svg v-if="site.avgPositionDelta > 0" class="w-3 h-3 text-green-500" fill="none" stroke="currentColor"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18">
        </path>
      </svg>
      <svg v-else class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
        </path>
      </svg>
      <span class="text-xs font-medium ml-1"
      :class="site.avgPositionDelta > 0 ? 'text-green-500' : 'text-red-500'">
      {{ Math.abs(site.avgPositionDelta).toFixed(1) }}
    </span>
  </div>
</div>
<!-- Position Chart -->
<TimeSeriesStackedBar
class="w-full inline-block text-black"
:series="site.graphAvgPosition"
:height="150"
pointField="values"
:options="chartOptions"
:monthly="false"
/>
</div>

<!-- Traffic -->
<div class="col-span-3 p-6 border-l border-gray-100">
  <div class="flex items-center gap-2 mb-3">
    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
    <span class="text-sm font-medium text-white">Traffic</span>
  </div>
  
  <div class="flex items-center gap-2 mb-4">
    <!-- Latest Traffic -->
    <span class="text-2xl font-semibold text-white">
      {{ site.latestTraffic.toLocaleString() }}
    </span>
    
    <!-- Show arrow only if we have a previous month -->
    <div v-if="site.trafficDelta !== 0" class="flex items-center">
      <!-- Up -->
      <svg v-if="site.trafficDelta > 0" class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
      </svg>
      
      <!-- Down -->
      <svg v-else class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
      </svg>
      
      <!-- Delta value -->
      <span 
      class="text-xl font-semibold ml-1"
      :class="site.trafficDelta > 0 ? 'text-green-500' : 'text-red-500'"
      >
      {{ Math.abs(site.trafficDelta).toLocaleString() }}
    </span>
  </div>
</div>

<!-- Traffic Chart -->
<TimeSeriesLineChart
class="w-full inline-block text-black"
:series="site.graphTraffic"
:height="150"
pointField="values"
:options="chartOptions"
/>
</div>

<!-- Keywords Up/Down -->
<!-- Keywords Up/Down -->
<div class="col-span-2 p-6 border-l border-gray-100">
  <div class="flex items-center gap-2 mb-3">
    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
    <span class="text-sm font-medium text-white">Keywords Up/Down</span>
  </div>
  <!-- Date-wise Movements -->
  <div class="space-y-2 max-h-40 overflow-y-auto">
    <div
    v-for="movement in site.keywordMovements"
    :key="movement.date"
    class="flex justify-between items-center text-sm"
    >
    <!-- Date -->
    
    <!-- Up & Down -->
    <div class="flex items-center gap-3">
      
    </div>
  </div>
</div>
<TimeSeriesStackedBar
class="w-full inline-block text-black"
:series="site.graphKeyword"
:height="150"
pointField="values"
:options="chartOptions"
:monthly="false"
/>
</div>

</div>
</div>
</template>
</div>
</template>
</OverlappingContentWrapper>

<!-- KRT Site Details Modal -->
<!-- Site Settings Modal (Dark Theme) -->
<div v-if="showSiteSettingsModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
  <div class="bg-[#131327] border border-[#1D1D31] rounded-lg shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto text-gray-200">
    
    <!-- Modal Header -->
    <div class="flex items-center justify-between p-6 border-b border-[#1D1D31]">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-[#F97316]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <h2 class="text-xl font-semibold text-white">KRT Site Details</h2>
      </div>
      <div class="flex items-center gap-3">
        <button
        @click="openKeywordManager(selectedSite)"
        class="flex items-center gap-2 text-[#2979FF] hover:text-[#539BFF] text-sm font-medium transition"
        >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Manage Keywords
      </button>
      <button @click="closeSiteSettingsModal" class="text-gray-400 hover:text-white transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </div>
  
  <!-- Modal Content -->
  <div class="p-6 space-y-6">
    <!-- Website -->
    <div>
      <label class="block text-sm font-medium text-gray-300 mb-2">Website</label>
      <input
      v-model="siteSettings.website"
      type="text"
      readonly
      class="w-full px-3 py-2 rounded-md bg-[#0F1020] border border-[#1D1D31]
                 text-gray-400 cursor-not-allowed focus:outline-none"
      />
    </div>
    
    <!-- Google Business -->
    <!-- Google Business -->
<div class="relative">
  <label class="block text-sm font-medium text-gray-300 mb-2">Google Business</label>
  <div class="relative">
    <input
      v-model="siteSettings.googleBusiness"
      type="text"
      readonly
      disabled
      placeholder="Google Business address"
      class="w-full px-3 py-2 pr-10 rounded-md bg-[#0F1020] border border-[#1D1D31]
             text-gray-400 cursor-not-allowed placeholder-gray-500 
             focus:outline-none transition"
    />

    <!-- 📍 Map Icon (fixed alignment) -->
    <svg
      class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-orange-500 pointer-events-none"
      fill="none"
      stroke="currentColor"
      viewBox="0 0 24 24"
    >
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
  </div>
</div>


<!-- Name -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Name</label>
  <input
  v-model="siteSettings.name"
  type="text"
  class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31] rounded-md
                 text-gray-200 focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] transition"
  />
</div>

<!-- Description -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
  <textarea
  v-model="siteSettings.description"
  rows="3"
  placeholder="This description will identify your project"
  class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31] rounded-md text-gray-200
                 placeholder-gray-500 resize-none focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] transition"
  ></textarea>
</div>

<!-- Language -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Language</label>
  <div class="relative">
    <select
    v-model="siteSettings.language"
    class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31] rounded-md text-gray-200
                   focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] appearance-none transition"
    >
    <option value="english" class="bg-[#0F1020] text-gray-200">English</option>
  </select>
  <svg
  class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
  fill="none" stroke="currentColor" viewBox="0 0 24 24"
  >
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
</svg>
</div>
</div>

<!-- Keyword Refresh Interval -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Keyword Refresh Interval</label>
  <div class="relative">
    <select
    v-model="siteSettings.refreshInterval"
    class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31] rounded-md text-gray-200
                   focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] appearance-none transition"
    >
    <option value="weekly" class="bg-[#0F1020] text-gray-200">
      Weekly (1 keyword = 1 quota/week)
    </option>
  </select>
  <svg
  class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
  fill="none" stroke="currentColor" viewBox="0 0 24 24"
  >
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
</svg>
</div>
<!-- <p class="mt-2 text-sm text-gray-400">
  Your quota will be consumed based on the selected refresh interval.
  <span class="text-gray-300">Daily</span> refresh uses the most, followed by
  <span class="text-gray-300">weekly</span>, then <span class="text-gray-300">monthly</span>.
</p> -->
</div>
</div>

<!-- Modal Footer -->
<div class="flex items-center justify-end gap-3 p-6 border-t border-[#1D1D31] bg-[#0F1020]">
  <button
  @click="closeSiteSettingsModal"
  class="px-4 py-2 text-gray-300 bg-[#1C1C2E] hover:bg-[#25253F] rounded-md font-medium transition"
  >
  Cancel
</button>
<button
@click="updateSiteSettings"
class="px-4 py-2 bg-[#7056D8] hover:bg-[#5E48B8] text-white rounded-md font-medium transition flex items-center gap-2"
>
Update
</button>
</div>
</div>
</div>


<!-- Add Keyword Modal -->
<div v-if="showAddKeywordModal"
class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999]">
<div class="bg-[#131327] rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
  <!-- Modal Header -->
  <div class="flex items-center justify-between p-6 border-b border-gray-200">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
      </div>
      <h2 class="text-xl font-semibold text-white">Add Keywords</h2>
    </div>
    <button @click="closeAddKeywordModal" class="text-gray-400 hover:text-white">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
  
  <!-- Modal Content -->
  <div class="p-6 space-y-6">
    <!-- Website -->
    <div>
      <label class="block text-sm font-medium text-white mb-2">Website</label>
      <div class="relative">
        <input 
        v-model="addKeywordForm.website" 
        placeholder="https://example.com"
        @blur="validateModalWebsite(addKeywordForm.website)"
        class="w-full px-3 py-2 rounded-md text-base placeholder-gray-500 focus:outline-none focus:ring-1 transition-all"
        :class="modalErrors.website 
        ? 'border-red-500 bg-[#2C1C1C] text-red-400 placeholder-red-500 focus:ring-red-500' 
        : 'border-[#1D1D31] bg-[#0F1020] text-gray-200 focus:ring-[#7056D8] focus:border-[#7056D8]'"
        />
        
        <div v-if="!errors.website && addKeywordForm.website"
        class="absolute right-3 top-1/2 transform -translate-y-1/2">
        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      
    </div>
    <p v-if="modalErrors.website" class="mt-1 text-sm text-red-600">
      {{ modalErrors.website }}
    </p>
  </div>
  
  <!-- Google Business -->
  <!-- Google Business -->
  <div>
    <label class="block text-sm font-medium text-gray-300 mb-2">Google Business</label>
    
    <div class="relative">
      <input
      v-model="addKeywordForm.googleBusiness"
      type="text"
      readonly
      class="w-full px-3 py-2 rounded-md bg-[#0F1020] border border-[#1D1D31]
             text-gray-200 placeholder-gray-500 focus:ring-1 focus:ring-[#7056D8]
             focus:border-[#7056D8] transition-all cursor-not-allowed"
      placeholder="Google Business address"
      />
      
      <!-- Pin Icon (optional visual, can remove if not needed) -->
      <svg
      class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-orange-500"
      fill="none"
      stroke="currentColor"
      viewBox="0 0 24 24"
      >
      <path
      stroke-linecap="round"
      stroke-linejoin="round"
      stroke-width="2"
      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
      />
      <path
      stroke-linecap="round"
      stroke-linejoin="round"
      stroke-width="2"
      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
      />
    </svg>
  </div>
</div>



<!-- Name -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Name (Optional)</label>
  <input
  v-model="addKeywordForm.name"
  type="text"
  placeholder="Optional..."
  class="w-full px-3 py-2 rounded-md bg-[#0F1020] border border-[#1D1D31]
           text-gray-200 placeholder-gray-500 focus:outline-none
           focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] transition-all"
  />
</div>

<!-- Description -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Description (Optional)</label>
  <textarea
  v-model="addKeywordForm.description"
  rows="3"
  placeholder="This description will identify your project"
  class="w-full px-3 py-2 rounded-md bg-[#0F1020] border border-[#1D1D31]
           text-gray-200 placeholder-gray-500 resize-none focus:outline-none
           focus:ring-1 focus:ring-[#7056D8] focus:border-[#7056D8] transition-all"
  ></textarea>
</div>

<!-- Language -->
<div>
  <label class="block text-sm font-medium text-gray-300 mb-2">Language</label>
  <div class="relative">
    <select
    v-model="addKeywordForm.language"
    class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31]
             rounded-md text-gray-200 focus:ring-1 focus:ring-[#7056D8]
             focus:border-[#7056D8] appearance-none transition-all"
    >
    <option value="english" class="bg-[#0F1020] text-gray-200">English</option>
  </select>
  
  <!-- Dropdown Arrow -->
  <svg
  class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
  fill="none"
  stroke="currentColor"
  viewBox="0 0 24 24"
  >
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
</svg>
</div>
</div>

<!-- Keyword Refresh Interval -->
<div class="mt-5">
  <label class="block text-sm font-medium text-gray-300 mb-2">Keyword Refresh Interval</label>
  <div class="relative">
    <select
    v-model="addKeywordForm.refreshInterval"
    class="w-full px-3 py-2 bg-[#0F1020] border border-[#1D1D31]
             rounded-md text-gray-200 focus:ring-1 focus:ring-[#7056D8]
             focus:border-[#7056D8] appearance-none transition-all"
    >
   
    <option value="weekly" class="bg-[#0F1020] text-gray-200">
      Weekly (1 keyword = 1 quota/week)
    </option>
    
  </select>
  
  <!-- Dropdown Arrow -->
  <svg
  class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
  fill="none"
  stroke="currentColor"
  viewBox="0 0 24 24"
  >
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
</svg>
</div>

<p class="mt-2 text-sm text-gray-400">
  Your quota will be consumed based on the selected refresh interval.
  <span class="text-gray-300">Daily</span> refresh uses the most,
  followed by <span class="text-gray-300">weekly</span>, then
  <span class="text-gray-300">monthly</span>.
</p>
</div>

</div>

<!-- Modal Footer -->
<div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200">
  <button @click="closeAddKeywordModal"
  class="px-4 py-2 text-dark bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
  Cancel
</button>
<button @click="addKeyword"
class="px-4 py-2 bg-orange-600 text-white hover:bg-orange-700 rounded-lg font-medium transition-colors flex items-center gap-2">
Add Keyword
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
</svg>
</button>
</div>
</div>
</div>

<!-- Keyword Selection Modal -->
<div v-if="showKeywordSelectionModal"
class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999]">
<div class="bg-[#131327] rounded-lg shadow-xl max-w-6xl w-full mx-4 max-h-[90vh] overflow-y-auto">
  
  <!-- 🔑 Main modal container must be relative -->
  <!-- ✅ Main Modal Container -->
  
  <!-- Modal Header -->
  <div class="flex items-center justify-between p-6 border-b border-gray-200">
    <div class="flex items-center gap-3">
      <h2 class="text-xl font-semibold text-white">Select or Add the Keywords you want to track</h2>
    </div>
    <div class="flex items-center gap-3">
      <!-- <span class="text-sm text-white">Keywords: {{ keywordSelection.selectedKeywords.length }}/5K</span> -->
      <button @click="closeKeywordSelectionModal" class="text-gray-400 hover:text-white">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </div>
  
  <!-- Modal Content -->
  <div class="p-6">
    <!-- Notice -->
    <!-- <div class="mb-4 text-sm text-white">
      Adding new keywords will consume quota points.
    </div> -->
    <div v-if="!isSavingKeywords">
      <!-- Device Selection -->
      <div  class="mb-6">
        <div class="flex items-center gap-3 mb-2">
          <span class="text-sm font-medium text-white">Select Device:</span>
        </div>
        <div class="flex gap-4">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" v-model="keywordSelection.device" value="desktop" class="text-blue-600">
            <span class="text-sm text-white">Desktop</span>
            <!-- <div class="relative group">
              <span class="px-1.5 py-0.5 bg-gray-100 text-white text-xs rounded cursor-help">?</span>
              <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 px-3 py-2 text-xs text-white bg-gray-900 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap" style="z-index: 99999;">
                Track keywords for desktop search results (standard quota)
                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-b-4 border-transparent border-b-gray-900"></div>
              </div>
            </div> -->
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" v-model="keywordSelection.device" value="mobile" class="text-blue-600">
            <span class="text-sm text-white">Mobile</span>
            <!-- <div class="relative group">
              <span class="px-1.5 py-0.5 bg-gray-100 text-white text-xs rounded cursor-help">?</span>
              <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 px-3 py-2 text-xs text-white bg-gray-900 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap" style="z-index: 99999;">
                Track keywords for mobile search results
                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-b-4 border-transparent border-b-gray-900"></div>
              </div>
            </div> -->
          </label>
          <!-- <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" v-model="keywordSelection.device" value="both" class="text-blue-600">
            <span class="text-sm text-white">Desktop + Mobile</span>
            <div class="relative group">
              <span class="px-1.5 py-0.5 bg-gray-100 text-white text-xs rounded cursor-help">?</span>
              <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 px-3 py-2 text-xs text-white bg-gray-900 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap" style="z-index: 99999;">
                Track keywords for both desktop and mobile (uses 2x quota)
                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-b-4 border-transparent border-b-gray-900"></div>
              </div>
            </div>
          </label> -->
        </div>
      </div>
    </div>
    
    <!-- Add New Location -->
    <div v-if="!isSavingKeywords" class="mt-6">
      <button 
      class="flex items-center gap-2 text-white text-sm font-medium" 
      @click="addNewLocation" 
      :disabled="locations.some(l => l.loading) || isSavingKeywords"
      >
      ➕ Add New Location
    </button>
    
    <span v-if="locationError" class="block mt-2 text-sm text-red-600">
      {{ locationError }}
    </span>
  </div>
  
  <!-- Location Rows -->
  
  <div v-if="!isSavingKeywords" v-for="(loc, index) in locations" :key="loc.id" class="p-3 border rounded-lg bg-[#0F1020] mb-4">
    <div class="flex items-center justify-between mb-2">
      <div class="flex items-center gap-3">
        <span class="font-medium text-gray-300 flex items-center gap-2">
          {{ getCountryName(loc.country?.iso2) }}
          
        </span>
        
        
        <CountrySelector
        v-model="loc.country"
        :preferredCountries="['US','CA','GB']"
        :defaultCountry="'US'"
        :enabledFlags="true"
        :enabledCountryCode="false"
        :open="loc.dropdownOpen"
        @update:open="val => loc.dropdownOpen = val"
        />
      </div>
      <button v-if="index > 0" @click="removeLocation(loc.id)" class="text-white hover:underline float-right">
        🗑 Remove Location
      </button>
      
      <!-- Collapse / Expand -->
      <button @click="loc.show = !loc.show" class="text-white hover:underline">
        {{ loc.show ? 'Collapse' : 'Expand' }}
      </button>
    </div>
    
    <!-- Two Column Layout -->
    <div class="grid grid-cols-12 gap-6" v-if="loc.show && !isSavingKeywords">
      <!-- Left Column - Manual Keywords -->
      <div class="col-span-4">
        <h3 class="text-sm font-medium text-white mb-2">Enter keywords to track:</h3>
        <p class="text-xs text-black mb-3">1. Separate keywords on a new line</p>
        <textarea
        v-model="locationTextareaValueMap[loc.id]"
        @keydown.enter.exact.prevent="handleLocationTextareaEnter(loc.id)"
        @input="handleLocationTextareaInput($event, loc.id)"
        class="w-full h-40 resize-none border border-gray-300 rounded-lg p-3 text-sm bg-[#0F1020]
            focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-white overflow-y-auto"
        placeholder="Enter keywords (spaces allowed, one per line)"
        ></textarea>
        
        <!-- <div v-if="hasDuplicates(loc.id)" class="text-red-500 text-xs mt-1">
          ⚠ Duplicate keywords detected. Please remove duplicates.
        </div> -->
      </div>
      
      <!-- Right Column - Table -->
      <div class="col-span-8">
        <!-- Track / Untrack All Controls -->
        <div class="flex items-center justify-between mb-2">
          <div class="relative w-64">
            <!-- Icon wrapper: fills input height and centers icon -->
            <div class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-5.8-5.8M10 17a7 7 0 1 1 0-14 7 7 0 0 1 0 14z"/>
              </svg>
            </div>
            
            <input
            v-model="loc.searchQuery"
            @input="filterLocationKeywords(loc.id)"
            type="text"
            placeholder="Search by keyword..."
            class="w-full h-10 pl-10 pr-4 bg-[#0F1020] rounded-lg text-sm text-white
                placeholder-[#d1d5db] border border-transparent outline-none
                focus:border-[#2979FF] transition-all"
            />
          </div>
          
          <div class="flex gap-3">
            <button
            @click="trackAllKeywordsForLocation(loc.id)"
            class="text-sm text-white"
            >
            + Track All
          </button>
          <button
          @click="untrackAllKeywordsForLocation(loc.id)"
          class="text-sm text-white hover:text-gray-800"
          >
          × Untrack all
        </button>
      </div>
    </div>
    
    <div class="rounded-lg">
      <!-- Loader -->
      <div v-if="loc.loading" class="flex items-center justify-center h-40">
        <svg class="animate-spin h-8 w-8 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
        </svg>
        <span class="ml-2 text-white">Loading keywords...</span>
      </div>
      
      <!-- Error message -->
      <div v-else-if="keywordErrors[loc.id]" class="flex items-center justify-center h-40 text-red-500 font-medium">
        {{ keywordErrors[loc.id] }}
      </div>
      
      
      
      <!-- Table only if not loading -->
      <template v-else>
        <div v-if="loc.keywords.length > 0 && !isSavingKeywords">
          <!-- Table Header -->
          <div class="bg-[#0F1020] grid grid-cols-12 gap-4 p-2 text-sm font-medium text-white">
            <div class="col-span-1">+</div>
            <div class="col-span-5">Keyword</div>
            <div class="col-span-2 text-center">POS</div>
            <div class="col-span-4">URL</div>
          </div>
          
          <!-- Table Rows -->
          <!-- Table Rows -->
          <div class="max-h-64 overflow-y-auto">
            <div 
            v-for="keyword in getLocationPaginatedKeywords(loc.id)" 
            :key="keyword.keyword"
            class="grid grid-cols-12 gap-4 p-2 border-b items-center"
            >
            <!-- Track / Untrack Button -->
            <div class="col-span-1 flex justify-center">
              <button 
              @click="toggleLocationKeywordSelection(keyword, loc.id)"
              class="w-6 h-6 flex items-center justify-center rounded-full border transition"
              :class="keyword.selected 
              ? 'bg-green-500 border-green-600 text-white hover:bg-green-600' 
              : 'bg-white text-white'"
              >
              <span v-if="!keyword.selected">+</span>
              <span v-else>✓</span>
            </button>
          </div>
          
          <!-- Keyword -->
          <div class="col-span-5 truncate text-white">
            {{ keyword.keyword }}
          </div>
          
          <!-- Position -->
          <div class="col-span-2 text-center text-white">
            {{ keyword.position || '-' }}
          </div>
          
          <!-- URL -->
          <div class="col-span-4 text-blue-600 truncate text-white">
            <a :href="keyword.url" target="_blank" class="hover:underline">
              {{ keyword.url }}
            </a>
          </div>
        </div>
      </div>
      
    </div>
  </template>
</div>


<!-- Pagination -->
<div v-if="loc.totalResults > 0" class="flex items-center gap-2 mt-2">
  <button
  @click="goToLocationPage(loc.id, loc.currentPage - 1)"
  :disabled="loc.currentPage === 1"
  class="px-3 py-1 text-sm text-white rounded hover:bg-gray-50 disabled:opacity-50"
  >
  ‹
</button>

<span v-f="!isLoadingKeywords" class="text-sm text-white">
  Page {{ loc.currentPage }} of {{ getLocationTotalPages(loc.id) }}
</span>

<button
@click="goToLocationPage(loc.id, loc.currentPage + 1)"
:disabled="loc.currentPage === getLocationTotalPages(loc.id)"
class="px-3 py-1 text-sm text-white rounded hover:bg-gray-50 disabled:opacity-50"
>
›
</button>
</div>
</div>
</div>
</div>

<div v-else class="flex items-center justify-center h-40">
  <svg class="animate-spin h-8 w-8 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
  </svg>
  <span class="ml-2 text-white">Adding Keywords ......</span>
</div>

</div>

<!-- Modal Footer -->
<div class="flex items-center justify-between p-6 border-t border-gray-200">
  <button @click="goBackToPreviousModal" :disabled="isSavingKeywords"
  class="flex items-center gap-2 px-4 py-2 text-dark bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
  </svg>
  Go back
</button>
<button
@click="addSelectedKeywords"
:disabled="isSavingKeywords || getTotalSelectedKeywords() === 0"
class="px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2"
:class="[
isAddDisabled || isSavingKeywords || getTotalSelectedKeywords() === 0
? 'bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-not-allowed border border-gray-300'
: 'bg-orange-600 text-white hover:bg-orange-700'
]"
>
Add {{ getTotalSelectedKeywords() }} Keywords
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
</svg>
</button>


</div>
</div>
</div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick,watch,reactive } from 'vue';
import { useRouter } from 'vue-router';
import CountrySelector from '../../common/CountrySelector.vue';
import axios from 'axios';
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import RankTrackerResult from './KeywordRankTracker/RankTrackerResult.vue';
import { useNotificationStore } from '../../../store/notification'
import GraphPanel from '../../common/GraphPanel.vue';
import { chartTypes } from '../../../../utils/helper';
import TimeSeriesLineChart from '../../common/TimeSeriesLineChart.vue';
import TimeSeriesStackedBar from '../../common/TimeSeriesStackedBar.vue';

// Chart.js will be loaded dynamically
let Chart = null;

const isSavingKeywords = ref(false);

const graphAvgPosition = ref([]);
const graphTraffic = ref([]);
const graphKeyword = ref([]);


const savedUser = JSON.parse(localStorage.getItem("user") || "{}");
const defaultGoogleBusiness = savedUser?.business_address || "";


// Router
const router = useRouter();

// Form state
const form = ref({
  website: '',
  scope: 'domain',
  location: '',
});

const activeDropdown = ref(null);
const avgPositionFilter = ref({
  condition: '',
  value: ''
});
const trafficFilter = ref({
  condition: '',
  value: ''
})


const chartOptions = {
  plugins: {
    legend: {
      labels: { color: "#fff" },
    },
  },
  layout: {
    padding: { top: 5, bottom: 5 },
  },
  backgroundColor: 'transparent',
  scales: {
    x: {
      grid: { color: "rgba(255,255,255,0.1)" },
      ticks: { color: "#aaa" },
    },
    y: {
      grid: { color: "rgba(255,255,255,0.1)" },
      ticks: {
        color: "#aaa",
        callback: (v) => {
          const abs = Math.abs(v);
          if (abs >= 1e9) return (v / 1e9).toFixed(1) + "b";
          if (abs >= 1e6) return (v / 1e6).toFixed(1) + "m";
          if (abs >= 1e3) return (v / 1e3).toFixed(1) + "k";
          return v;
        },
      },
    },
  },
  maintainAspectRatio: false,
};



const locations = ref([
{
  id: 1,
  country: { iso2: 'US', name: 'United States' },
  keywords: [],
  searchQuery: '',
  selectedKeywords: [],
  currentPage: 1,
  totalResults: 0,
  dropdownOpen: false,
  show: true,
  device: 'desktop',
  manualKeywords: [],
  currentKeywordInput: '',
  hasStartedTypingKeywords: false,
  loading: false,   // 🔥 added loader flag
}
]);

const locationTextareaValueMap = ref({});
locationTextareaValueMap.value[1] = '';

const locationError = ref('');
const isAddDisabled = computed(() => {
  // disable if duplicate countries exist OR error set
  const iso2List = locations.value.map(l => l.country.iso2);
  const duplicates = iso2List.some((iso, idx) => iso2List.indexOf(iso) !== idx);
  return duplicates || !!locationError.value;
});



function addNewLocation() {
  const nextId = locations.value.length + 1;
  
  const newLoc = {
    id: nextId,
    country: { iso2: 'US', name: 'United States' },
    keywords: [],
    searchQuery: '',
    selectedKeywords: [],
    currentPage: 1,
    totalResults: 0,
    dropdownOpen: false,
    show: true,
    device: 'desktop',
    manualKeywords: [],
    currentKeywordInput: '',
    hasStartedTypingKeywords: false,
    loading: false,
  };
  
  // ✅ copy keywords from first location but reset state
  const firstLoc = locations.value[0];
  if (firstLoc && firstLoc.keywords.length > 0) {
    newLoc.keywords = firstLoc.keywords.map(k => ({
      keyword: k.keyword,
      position: k.position,
      url: k.url,
      site_id: k.site_id,
      selected: false // always reset
    }));
    newLoc.totalResults = newLoc.keywords.length;
  }
  
  locations.value.push(newLoc);
  locationTextareaValueMap.value[nextId] = '';
}


function removeLocation(id) {
  locations.value = locations.value.filter(loc => loc.id !== id);
}

function toggleShowLocation(id) {
  locations.value.forEach(loc => {
    loc.show = (loc.id === id) ? !loc.show : false;
  });
}



const notificationStore = useNotificationStore()

// Items per page must match your API payload
const perPage = 5;

// Computed: total pages
const totalPages = computed(() => {
  return Math.max(1, Math.ceil(filteredKeywords.value.length / perPage));
});


// Go to specific page
function goToPage(page) {
  if (page < 1 || page > totalPages.value) return;
  keywordSelection.value.currentPage = page;
}


const paginatedKeywords = computed(() => {
  const start = (keywordSelection.value.currentPage - 1) * perPage;
  const end = start + perPage;
  return filteredKeywords.value.slice(start, end);
});



const errors = ref({ website: false });

// Two independent error refs
const heroErrors = ref({ website: '' });
const modalErrors = ref({ website: '' });


// Countries data
const countries = [
{ code: 'us', name: 'United States' },
{ code: 'gb', name: 'United Kingdom' },
{ code: 'ca', name: 'Canada' },
{ code: 'au', name: 'Australia' },
{ code: 'de', name: 'Germany' },
];

// Filters and sorting
const filters = ref({ search: '' });
const sortKey = ref('updated');
const countryDropdownOpen = ref(false)

const sites = ref([]);
const charts = ref({});

// Site menu and modal state
const activeSiteMenu = ref(null);
const showSiteSettingsModal = ref(false);
const showAddKeywordModal = ref(false);
const showKeywordSelectionModal = ref(false);

const selectedSite = ref(null);
const siteSettings = ref({
  website: '',
  googleBusiness: '',
  name: '',
  description: '',
  language: 'english',
  refreshInterval: 'weekly'
});

const isLoadingKeywords = ref(false);
// Add keyword modal state
const addKeywordForm = ref({
  website: "",
  googleBusiness: defaultGoogleBusiness, // ✅ loaded once
  name: "",
  description: "",
  language: "english",
  refreshInterval: "weekly",
});


// Keyword selection modal state
const keywordSelection = ref({
  device: 'desktop',
  location: 'United States',
  searchQuery: '',
  selectedKeywords: [],
  currentPage: 1,
  totalResults: 4728
});

// Manual keyword entry state (numbered list editor)
const manualKeywords = ref([]);
const currentKeywordInput = ref('');
const hasStartedTypingKeywords = ref(false);
const keywordInputRef = ref(null);

// Location selector
const selectedLocationCountry = ref('US');


const availableKeywords = ref([]);

async function fetchFilteredKeywords(loc) {
  // Copy keywords from main table instead of calling API
  copyKeywordsFromMainTable(loc.id);
}


const paginationRange = computed(() => {
  const total = totalPages.value;
  const current = keywordSelection.value.currentPage;
  const delta = 2; // how many numbers around current
  const range = [];
  
  // Always include first page
  range.push(1);
  
  // Dots before current
  if (current - delta > 2) {
    range.push("...");
  }
  
  // Pages around current
  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    range.push(i);
  }
  
  // Dots after current
  if (current + delta < total - 1) {
    range.push("...");
  }
  
  // Always include last page
  if (total > 1) {
    range.push(total);
  }
  
  return range;
});


// Location search state
const showLocationDropdown = ref(false);
const filteredLocations = ref([]);
const allLocations = ref([
{ id: 1, name: 'MY AIO', address: '633 W 5th St floor 26, Los Angeles, CA' },
{ id: 2, name: 'MY AIO', address: '123 Main St, New York, NY' },
{ id: 3, name: 'MY AIO', address: '456 Oak Ave, Chicago, IL' },
{ id: 4, name: 'MY AIO', address: '789 Pine St, Miami, FL' },
{ id: 5, name: 'MY AIO', address: '321 Elm St, San Francisco, CA' },
{ id: 6, name: 'MY AIO', address: '654 Maple Dr, Seattle, WA' }
]);


async function updateSiteSettings() {
  try {
    const payload = {
      google_business: siteSettings.value.googleBusiness,
      name: siteSettings.value.name,
      description: siteSettings.value.description,
      language: siteSettings.value.language,
      refresh_interval: siteSettings.value.refreshInterval,
    };
    
    const token = localStorage.getItem('token'); // get token from storage
    
    const res = await axios.put(`/api/krt-sites/${selectedSite.value.id}`,
    payload,
    {
      headers: {
        Authorization: `Bearer ${token}`
      }
    }
    );
    
    // Update site in local list
    const index = sites.value.findIndex(s => s.id === selectedSite.value.id);
    if (index !== -1) {
      sites.value[index] = res.data.data;
    }
    notificationStore.success(
    `Site Settings Updated`,
    5000
    );
    closeSiteSettingsModal();
    await fetchSites();
  } catch (err) {
    console.error("❌ Failed to update site:", err.response?.data || err);
    notificationStore.success(
    `❌  Site Settings Update Failed`,
    5000,err.response?.data || err);
  }
}

const isLoadingSites = ref(false)
const hasErrorSites = ref(false)



function getPaginatedKeywords(loc) {
  const start = (loc.currentPage - 1) * perPage;
  const end = start + perPage;
  return loc.keywords.slice(start, end);
}

function getTotalPages(loc) {
  return Math.max(1, Math.ceil(loc.totalResults / perPage));
}


const countryMap = {
  US: 'United States',
  CA: 'Canada',
  GB: 'United Kingdom',
  AU: 'Australia',
  IN: 'India',
  DE: 'Germany',
  FR: 'France',
  IT: 'Italy',
  ES: 'Spain',
  MX: 'Mexico',
  // ➕ Add more if needed
};


async function deleteSite(site) {
  if (!confirm(`Are you sure you want to delete "${site.name}"?`)) return;
  
  try {
    const token = localStorage.getItem('token'); // Grab the token
    
    const apiUrl = `${import.meta.env.VITE_API_BASE_URL || '/api'}/delete-krt-sites/${site.id}`;
    
    await axios.delete(apiUrl, {
      headers: {
        Authorization: `Bearer ${token}`
      }
    });
    
    sites.value = sites.value.filter(s => s.id !== site.id); // remove from local list
  } catch (err) {
    console.error("❌ Failed to delete site:", err.response?.data || err);
  }
}



function groupTrafficByYear(historicalTraffic) {
  const grouped = {};
  
  historicalTraffic.forEach(entry => {
    const { year, month, estimated_daily, search_volume } = entry;
    
    if (!grouped[year]) {
      grouped[year] = [];
    }
    
    grouped[year].push({
      month,
      estimated_daily: Number(estimated_daily),
      search_volume: Number(search_volume),
    });
  });
  
  // Sort months inside each year (1 → 12)
  Object.keys(grouped).forEach(year => {
    grouped[year].sort((a, b) => a.month - b.month);
  });
  
  return grouped;
}

const SERIES_COLORS = {
  pos_1: '#3b82f6',
  pos_2_3: '#c084fc',
  pos_4_10: '#fb923c',
  pos_11_20: '#f59e0b',
  pos_21_50: '#f97316',
  pos_51_100: '#fcd34d',
};
function toPositionSeries(historicalPositions, keys = Object.keys(SERIES_COLORS)) {
  const series = keys.map((k) => ({ label: k, color: SERIES_COLORS[k], values: [] }));
  const byKey = Object.fromEntries(series.map((s) => [s.label, s]));
  const sorted = [...historicalPositions].sort(
  (a, b) => new Date(a.date) - new Date(b.date)
  );
  for (const row of sorted) {
    for (const k of keys) {
      const y = Number(row[k] ?? 0);
      byKey[k].values.push({ x: row.date, y: Number.isFinite(y) ? y : 0 });
    }
  }
  
  return series;
}

const toTrafficDataset = (
historicalTraffic,
{
  label = "traffic",
  color = "#ff8536",
  valueKey = "search_volume",
} = {}
) => {
  const toNum = (v, fallback = 0) => {
    const n = Number(v);
    return Number.isFinite(n) ? n : fallback;
  };
  
  const points = (historicalTraffic || [])
  .map(({ year, month, estimated_daily, search_volume }) => {
    const x = `${year}-${String(month).padStart(2, "0")}-01`;
    const fallbackDaily = search_volume != null ? Math.round(toNum(search_volume) / 30) : 0;
    const y = toNum(
    valueKey === "estimated_daily" ? estimated_daily : search_volume,
    valueKey === "estimated_daily" ? fallbackDaily : 0
    );
    return { x, y };
  })
  .sort((a, b) => new Date(a.x) - new Date(b.x));
  
  return [{ label, color, values: points }];
};
function toKeywordDataset(keywordMovements) {
  const toISODate = (d) => {
    const dt = new Date(d);
    if (isNaN(dt)) return d;
    const y = dt.getFullYear();
    const m = String(dt.getMonth() + 1).padStart(2, "0");
    const day = String(dt.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
  };
  
  const byDate = keywordMovements.reduce((map, row) => {
    const date = toISODate(row.date);
    const up = Number(row.keywords_up ?? 0);
    const down = Number(row.keywords_down ?? 0);
    if (!map.has(date)) map.set(date, { up: 0, down: 0 });
    const v = map.get(date);
    v.up += up;
    v.down += down;
    return map;
  }, new Map());
  
  const dates = [...byDate.keys()].sort((a, b) => new Date(a) - new Date(b));
  
  return [
  {
    label: "Risen",
    color: "#ff4949",
    values: dates.map((d) => ({ x: d, y: byDate.get(d).up }))
  },
  {
    label: "Fallen",
    color: "#1fac47",
    values: dates.map((d) => ({ x: d, y: byDate.get(d).down }))
  }
  ];
}

// Create position chart (bar chart)// Create position chart (bar chart)
const createPositionChart = (site) => {
  // // Extract historical positions safely
  const historical = Array.isArray(site.historical) ? site.historical : [];
  graphAvgPosition.value =  toPositionSeries(historical);
};

// Create traffic chart (line chart)
const createTrafficChart = (site) => {
  try {
    const trafficHistory = (site.historicalTraffic || [])
    graphTraffic.value = toTrafficDataset(trafficHistory)
  } catch (error) {
    console.error('❌ Error creating traffic chart:', error);
    createFallbackTrafficChart(canvas, site);
  }
};


// Create keywords chart (doughnut chart)
const createKeywordsChart = (site) => {  
  try {
    const keywordMovements = (site.keywordMovements || [])
    graphKeyword.value = toKeywordDataset(keywordMovements)
  } catch (error) {
    console.error('Error creating keywords chart for site', site.id, ':', error);
    createFallbackKeywordsChart(canvas, site);
  }
};

// Fallback position chart using native canvas
const createFallbackPositionChart = (canvas, site) => {
  const ctx = canvas.getContext('2d');
  // Get actual displayed dimensions
  const rect = canvas.getBoundingClientRect();
  const width = rect.width;
  const height = rect.height;
  
  // Set canvas size to match displayed size
  canvas.width = width;
  canvas.height = height;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Generate random data
  const data = Array.from({ length: 15 }, () => Math.random() * 0.8 + 0.2);
  const colors = ['#EF4444', '#F97316', '#EC4899', '#A855F7', '#8B5CF6', '#3B82F6', '#06B6D4', '#10B981', '#84CC16', '#EAB308', '#F59E0B', '#F97316', '#EF4444', '#DC2626', '#B91C1C'];
  
  const barWidth = width / data.length;
  
  data.forEach((value, index) => {
    const barHeight = value * height;
    const x = index * barWidth;
    const y = height - barHeight;
    
    ctx.fillStyle = colors[index % colors.length];
    ctx.fillRect(x + 1, y, barWidth - 2, barHeight);
  });
};

const keywordModalSource = ref(null); 



// Fallback traffic chart using native canvas
const createFallbackTrafficChart = (canvas, site) => {
  const ctx = canvas.getContext('2d');
  // Get actual displayed dimensions
  const rect = canvas.getBoundingClientRect();
  const width = rect.width;
  const height = rect.height;
  
  // Set canvas size to match displayed size
  canvas.width = width;
  canvas.height = height;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Generate random data
  const data = Array.from({ length: 20 }, () => Math.random() * 0.8 + 0.2);
  
  // Create gradient background
  const gradient = ctx.createLinearGradient(0, 0, 0, height);
  gradient.addColorStop(0, 'rgba(249, 115, 22, 0.1)');
  gradient.addColorStop(1, 'rgba(249, 115, 22, 0.05)');
  
  // Draw line
  ctx.beginPath();
  ctx.strokeStyle = '#F97316';
  ctx.lineWidth = 2;
  
  data.forEach((value, index) => {
    const x = (index / (data.length - 1)) * width;
    const y = height - (value * height);
    
    if (index === 0) {
      ctx.moveTo(x, y);
    } else {
      ctx.lineTo(x, y);
    }
  });
  
  ctx.stroke();
  
  // Fill area under line
  ctx.lineTo(width, height);
  ctx.lineTo(0, height);
  ctx.closePath();
  ctx.fillStyle = gradient;
  ctx.fill();
};

// Fallback keywords chart using native canvas
const createFallbackKeywordsChart = (canvas, site) => {
  const ctx = canvas.getContext('2d');
  // Get actual displayed dimensions
  const rect = canvas.getBoundingClientRect();
  const width = rect.width;
  const height = rect.height;
  
  // Set canvas size to match displayed size
  canvas.width = width;
  canvas.height = height;
  
  const centerX = width / 2;
  const centerY = height / 2;
  const radius = Math.min(width, height) / 3;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Draw doughnut chart
  const total = site.upKeywords + site.downKeywords;
  if (total === 0) return;
  
  const upAngle = (site.upKeywords / total) * 2 * Math.PI;
  const downAngle = (site.downKeywords / total) * 2 * Math.PI;
  
  // Draw up keywords (green)
  ctx.beginPath();
  ctx.arc(centerX, centerY, radius, 0, upAngle);
  ctx.lineTo(centerX, centerY);
  ctx.closePath();
  ctx.fillStyle = '#10B981';
  ctx.fill();
  
  // Draw down keywords (gray)
  ctx.beginPath();
  ctx.arc(centerX, centerY, radius, upAngle, upAngle + downAngle);
  ctx.lineTo(centerX, centerY);
  ctx.closePath();
  ctx.fillStyle = '#6B7280';
  ctx.fill();
  
  // Draw center hole
  ctx.beginPath();
  ctx.arc(centerX, centerY, radius * 0.7, 0, 2 * Math.PI);
  ctx.fillStyle = '#ffffff';
  ctx.fill();
};

const appliedFilters = ref({
  avgPosition: null,
  traffic: null,
});


function applyFilter(metric) {
  if (metric === "avgPosition" && avgPositionFilter.value.value) {
    appliedFilters.value.avgPosition = {
      label: filterOptions[avgPositionFilter.value.condition],
      value: avgPositionFilter.value.value,
    };
  }
  if (metric === "traffic" && trafficFilter.value.value) {
    appliedFilters.value.traffic = {
      label: filterOptions[trafficFilter.value.condition],
      value: trafficFilter.value.value,
    };
  }
  activeDropdown.value = null;
}


const filteredSites = computed(() => {
  const query = filters.value.search.toLowerCase();
  
  return sites.value.filter(site => {
    const matchQuery =
    site.domain.toLowerCase().includes(query) ||
    site.name.toLowerCase().includes(query);
    
    let matchAvgPos = true;
    let matchTraffic = true;
    
    const avgApplied = appliedFilters.value.avgPosition;
    const trafficApplied = appliedFilters.value.traffic;
    
    if (avgApplied) {
      const val = Number(avgApplied.value);
      const posVal = Number(site.avgPosition);
      switch (avgPositionFilter.value.condition) {
        case 'greater': matchAvgPos = posVal > val; break;
        case 'less': matchAvgPos = posVal < val; break;
        case 'equals': matchAvgPos = posVal === val; break;
        case 'notEquals': matchAvgPos = posVal !== val; break;
      }
    }
    
    if (trafficApplied) {
      const val = Number(trafficApplied.value);
      const trafVal = Number(site.latestTraffic);
      switch (trafficFilter.value.condition) {
        case 'greater': matchTraffic = trafVal > val; break;
        case 'less': matchTraffic = trafVal < val; break;
        case 'equals': matchTraffic = trafVal === val; break;
        case 'notEquals': matchTraffic = trafVal !== val; break;
      }
    }
    
    return matchQuery && matchAvgPos && matchTraffic;
  });
});


function removeFilter(metric) {
  appliedFilters.value[metric] = null;
  if (metric === 'avgPosition') {
    avgPositionFilter.value = { condition: '', value: '' };
  }
  if (metric === 'traffic') {
    trafficFilter.value = { condition: '', value: '' };
  }
}


function validateWebsite(url) {
  if (!url || url.trim() === '') {
    errors.value.website = "Website is required";
    return false;
  }
  
  // Regex for https://domain.com (optionally with path)
  const regex = /^https:\/\/[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}(\/.*)?$/;
  
  if (!regex.test(url.trim())) {
    errors.value.website = "⚠ Please enter a valid URL (e.g. https://example.com)";
    return false;
  }
  
  errors.value.website = '';
  return true;
}

function handleAddKeyword() {
  if (!validateWebsite(addKeywordForm.value.website)) {
    return; // Stop submission if invalid
  }
  
  // ✅ If valid, proceed with API call
  addKeyword();
}

// URL validation function
function isValidUrl(string) {
  // Accepts domain.com, sub.domain.com, https://domain.com, http://domain.com
  const domainRegex = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;
  return domainRegex.test(string.trim());
}

function validateHeroWebsite(url) {
  if (!url || url.trim() === '') {
    heroErrors.value.website = "Website is required";
    return false;
  }
  const regex = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;
  if (!regex.test(url.trim())) {
    heroErrors.value.website = "Please enter a valid website URL (e.g., example.com or https://example.com)";
    return false;
  }
  heroErrors.value.website = '';
  return true;
}


function validateModalWebsite(url) {
  if (!url || url.trim() === '') {
    modalErrors.value.website = "Website is required";
    return false;
  }
  const regex = /^https:\/\/[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}(\/.*)?$/;
  if (!regex.test(url.trim())) {
    modalErrors.value.website = "⚠ Please enter a valid URL (e.g. https://example.com)";
    return false;
  }
  modalErrors.value.website = '';
  return true;
}

// Methods
function startTracking() {
  const website = form.value.website.trim();

  if (!website) {
    heroErrors.value.website = "Website is required";
    return;
  }

  const regex = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;
  if (!regex.test(website)) {
    heroErrors.value.website = "⚠ Please enter a valid website URL (e.g., example.com or https://example.com)";
    return;
  }

  heroErrors.value.website = '';

  let websiteUrl = website;
  if (!websiteUrl.startsWith('http://') && !websiteUrl.startsWith('https://')) {
    websiteUrl = 'https://' + websiteUrl;
  }

  addKeywordForm.value.website = websiteUrl;
  // ✅ Reset ALL state including keywords
  locations.value = [
    {
      id: 1,
      country: { iso2: 'US', name: 'United States' },
      keywords: [],
      searchQuery: '',
      selectedKeywords: [],
      currentPage: 1,
      totalResults: 0,
      dropdownOpen: false,
      show: true,
      device: 'desktop',
      manualKeywords: [],
      currentKeywordInput: '',
      hasStartedTypingKeywords: false,
      loading: false
    }
  ];
  locationTextareaValueMap.value = { 1: '' };
  availableKeywords.value = [];
  keywordSelection.value.selectedKeywords = [];
  showAddKeywordModal.value = true;
  form.value.website = '';
}



watch(
() => keywordSelection.value.device,
(newDevice) => {
  // Update each location object and its keywords
  locations.value.forEach((loc) => {
    loc.device = newDevice;
    loc.manualKeywords.forEach(k => k.device = newDevice);
    loc.keywords.forEach(k => k.device = newDevice);
  });
},
{ immediate: true } // ensures sync on first load
);


function clearWebsiteError() {
  if (errors.value.website) {
    errors.value.website = false;
  }
}

const getCountryName = (code) => {
  if (!code) return "Unknown";
  return countryMap[code.toUpperCase()] || code.toUpperCase();
};


function toggleDropdown(metric) {
  activeDropdown.value = activeDropdown.value === metric ? null : metric;
}

function handleClickOutside(event) {
  if (!event.target.closest('.relative')) {
    activeDropdown.value = null;
    activeSiteMenu.value = null;
    showLocationDropdown.value = false;
  }
}


// Site menu and modal methods
function toggleSiteMenu(siteId) {
  activeSiteMenu.value = activeSiteMenu.value === siteId ? null : siteId;
}

function openSiteSettings(site) {
  selectedSite.value = site;
  
  siteSettings.value = {
    website: site.domain || '',
    googleBusiness: site.business_address || '',   // ✅ correct field name
    name: site.name || '',
    description: site.description || '',
    language: site.language || 'english',
    refreshInterval: site.refresh_interval || 'weekly'  // ✅ correct field name
  };
  
  showSiteSettingsModal.value = true;
  activeSiteMenu.value = null;
}


function closeSiteSettingsModal() {
  showSiteSettingsModal.value = false;
  selectedSite.value = null;
}

// async function openKeywordManager(site) {
//   try {
//     keywordModalSource.value = "details"; 
//     selectedSite.value = site;
//     showSiteSettingsModal.value = false;
//     showKeywordSelectionModal.value = true;

//     const token = localStorage.getItem("token");

//     // 1️⃣ Fetch available keywords (from crawler / suggestion API)
//     const availableRes = await axios.get(`/api/fetch-keywords/${site.id}`, {
//       headers: { Authorization: `Bearer ${token}` },
//     });


//     console.log("Available res",availableRes);
//     const availableKeywordsList = availableRes.data.data || [];

//     // 2️⃣ Fetch DB keywords (all tracked + untracked)
//     const trackedRes = await axios.get(
//       `/api/get-krt-sites-keywords?site_id=${site.id}`,
//       { headers: { Authorization: `Bearer ${token}` } }
//     );

//     console.log("Tracked res",trackedRes);
//     const dbKeywords = trackedRes.data.data || [];

//     // 3️⃣ Group DB keywords by location
//     const dbByLocation = {};
//     dbKeywords.forEach(k => {
//       if (!dbByLocation[k.location]) dbByLocation[k.location] = [];
//       dbByLocation[k.location].push(k);
//     });

//     // 4️⃣ Get unique locations
//     let uniqueLocations = [...new Set(dbKeywords.map(k => k.location))];
//     if (uniqueLocations.length === 0) uniqueLocations = ["United States"];

//     // 5️⃣ Build locations array
//     locations.value = uniqueLocations.map((locName, idx) => {
//       const dbForLoc = dbByLocation[locName] || [];
//       const sample = dbForLoc[0];

//       // Merge available + DB keywords
//       let keywords = availableKeywordsList.map(k => {
//         const dbMatch = dbForLoc.find(
//           t => t.keyword.toLowerCase() === k.keyword.toLowerCase()
//         );

//         return {
//           ...k,
//           id: dbMatch?.id || k.id || null,   // ✅ ALWAYS keep DB id if exists
//           site_id: site.id,
//           keyword: k.keyword,
//           position: dbMatch?.position ?? k.position ?? null,
//           url: dbMatch?.url || k.url || "",
//           selected: dbMatch ? !!dbMatch.tracked : false, // tracked/untracked status
//           location: locName,
//           country_code: dbMatch?.country_code || k.country_code || "US",
//           device: dbMatch?.device || k.device || "desktop",
//         };
//       });

//       // ✅ Add DB-only keywords missing in available list
//       dbForLoc.forEach(k => {
//         if (!keywords.find(kw => kw.keyword.toLowerCase() === k.keyword.toLowerCase())) {
//          keywords.push({
//             id: k.id,                  // ✅ keep DB id always
//             site_id: k.site_id,
//             keyword: k.keyword,
//             position: k.position || null,
//             url: k.url || "",
//             selected: !!k.tracked,     // ✅ true/false
//             location: locName,
//           });
//         }
//       });

//       const selectedKeywords = keywords.filter(k => k.selected);

//       const loc = {
//         id: idx + 1,
//         country: {
//           iso2: sample?.country_code || "US",
//           name: locName,
//         },
//         keywords,
//         selectedKeywords,
//         searchQuery: "",
//         currentPage: 1,
//         totalResults: keywords.length,
//         dropdownOpen: false,
//         show: true,
//         device: "desktop",
//         manualKeywords: selectedKeywords.map(k => k.keyword),
//         currentKeywordInput: "",
//         hasStartedTypingKeywords: selectedKeywords.length > 0,
//         loading: false,
//       };

//       // ✅ Populate textarea with tracked keywords
//       locationTextareaValueMap.value[loc.id] =
//         loc.manualKeywords.map((kw, i) => `${i + 1}. ${kw}`).join("\n");

//       return loc;
//     });

//     console.log("✅ Locations built with tracked/untracked IDs:", locations.value);
//   } catch (err) {
//     console.error("❌ Error loading keywords:", err.response?.data || err);
//   }
// }


async function openKeywordManager(site) {
  try {
    keywordModalSource.value = "details"; 
    selectedSite.value = site;
    showSiteSettingsModal.value = false;
    showKeywordSelectionModal.value = true;
    
    const token = localStorage.getItem("token");
    
    // 1️⃣ Fetch available keywords (from crawler / suggestion API)
    const availableRes = await axios.get(`/api/fetch-keywords/${site.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    const availableKeywordsList = availableRes.data.data || [];
    
    // 2️⃣ Fetch DB keywords (all tracked + untracked)
    const trackedRes = await axios.get(
    `/api/get-krt-sites-keywords?site_id=${site.id}`,
    { headers: { Authorization: `Bearer ${token}` } }
    );
    
    const dbKeywords = trackedRes.data.data || [];
    
    // 3️⃣ Group DB keywords by location
    const dbByLocation = {};
    dbKeywords.forEach(k => {
      if (!dbByLocation[k.location]) dbByLocation[k.location] = [];
      dbByLocation[k.location].push(k);
    });
    
    // 4️⃣ Get unique locations (fallback to US)
    let uniqueLocations = [...new Set(dbKeywords.map(k => k.location))];
    if (uniqueLocations.length === 0) uniqueLocations = ["United States"];
    
    // 5️⃣ Build clean locations array
    locations.value = uniqueLocations.map((locName, idx) => {
      const dbForLoc = dbByLocation[locName] || [];
      const sample = dbForLoc[0];
      
      // ✅ Filter available keywords only for this location
      let locationAvailable = availableKeywordsList.filter(
      a => a.location?.toLowerCase() === locName.toLowerCase()
      );
      
      // ✅ If availableRes doesn’t have location info → fallback to DB-only
      if (locationAvailable.length === 0) {
        locationAvailable = dbForLoc.map(k => ({
          id: k.id,
          site_id: site.id,
          keyword: k.keyword,
          position: k.position || null,
          url: k.url || "",
          selected: !!k.tracked,
          location: locName,
          country_code: k.country_code || "US",
          device: k.device || "desktop",
        }));
      }
      
      // ✅ Merge tracked data with available data (no duplicates)
      let keywords = locationAvailable.map(k => {
        const dbMatch = dbForLoc.find(
        t => t.keyword.toLowerCase() === k.keyword.toLowerCase()
        );
        
        return {
          ...k,
          id: dbMatch?.id || k.id || null,
          site_id: site.id,
          keyword: k.keyword,
          position: dbMatch?.position ?? k.position ?? null,
          url: dbMatch?.url || k.url || "",
          selected: dbMatch ? !!dbMatch.tracked : false,
          location: locName,
          country_code: dbMatch?.country_code || k.country_code || "US",
          device: dbMatch?.device || k.device || "desktop",
        };
      });
      
      // ✅ Add DB-only keywords that aren’t in available list
      dbForLoc.forEach(k => {
        if (!keywords.find(kw => kw.keyword.toLowerCase() === k.keyword.toLowerCase())) {
          keywords.push({
            id: k.id,
            site_id: k.site_id,
            keyword: k.keyword,
            position: k.position || null,
            url: k.url || "",
            selected: !!k.tracked,
            location: locName,
            country_code: k.country_code || "US",
            device: k.device || "desktop",
          });
        }
      });
      
      // ✅ Remove duplicates safely
      keywords = keywords.filter(
      (v, i, a) => a.findIndex(t => t.keyword.toLowerCase() === v.keyword.toLowerCase()) === i
      );
      
      const selectedKeywords = keywords.filter(k => k.selected);
      
      const loc = {
        id: idx + 1,
        country: {
          iso2: sample?.country_code || "US",
          name: locName,
        },
        keywords,
        selectedKeywords,
        searchQuery: "",
        currentPage: 1,
        totalResults: keywords.length,
        dropdownOpen: false,
        show: true,
        device: "desktop",
        manualKeywords: selectedKeywords.map(k => k.keyword),
        currentKeywordInput: "",
        hasStartedTypingKeywords: selectedKeywords.length > 0,
        loading: false,
      };
      
      // ✅ Populate textarea with tracked keywords
      locationTextareaValueMap.value[loc.id] =
      loc.manualKeywords.map((kw, i) => `${i + 1}. ${kw}`).join("\n");
      
      return loc;
    });
    
    console.log("✅ Locations built (deduplicated):", locations.value);
    
    // Optional Debug Output
    console.table(
    locations.value.map(l => ({
      location: l.country.name,
      total_keywords: l.keywords.length,
      tracked_keywords: l.selectedKeywords.length,
    }))
    );
    
  } catch (err) {
    console.error("❌ Error loading keywords:", err.response?.data || err);
  }
}




function handleLocationTextareaEnter(locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return;
  
  const textareaValue = locationTextareaValueMap.value[locationId] || "";
  
  const keywords = textareaValue
  .split(/\r?\n/)
  .map(line => line.replace(/^\d+\.\s*/, "").trim())
  .filter(Boolean);
  
  const updatedManualKeywords = [];
  
  keywords.forEach(kw => {
    let existing =
    (loc.manualKeywords || []).find(
    k => k.keyword?.toLowerCase() === kw.toLowerCase()
    ) ||
    (loc.keywords || []).find(
    k => k.keyword?.toLowerCase() === kw.toLowerCase()
    );
    
    if (existing) {
      existing.keyword = kw;
      updatedManualKeywords.push(existing);
    } else {
      updatedManualKeywords.push({
        id: null,
        site_id: loc.site_id,
        keyword: kw,
        url: "",
        device: loc.device,
        location: loc.country?.name,
        country_code: loc.country?.iso2,
        tracked: true,
        position: null,
      });
    }
  });
  
  loc.manualKeywords = updatedManualKeywords;
  
  locationTextareaValueMap.value[locationId] =
  loc.manualKeywords.map((k, i) => `${i + 1}. ${k.keyword}`).join("\n") +
  `\n${loc.manualKeywords.length + 1}. `;
  
  console.log(`✅ Updated manualKeywords for #${locationId}`, loc.manualKeywords);
}

// Location search methods
function searchLocations() {
  const query = siteSettings.value.googleBusiness.toLowerCase();
  if (query.length === 0) {
    filteredLocations.value = allLocations.value;
  } else {
    filteredLocations.value = allLocations.value.filter(location =>
    location.name.toLowerCase().includes(query) ||
    location.address.toLowerCase().includes(query)
    );
  }
}

watch(() => keywordSelection.value.searchQuery, () => {
  keywordSelection.value.currentPage = 1; // reset to first page on search
  fetchFilteredKeywords();
});

watch(() => keywordSelection.value.currentPage, () => {
  fetchFilteredKeywords();
});

function selectLocation(location) {
  siteSettings.value.googleBusiness = `${location.name} - ${location.address}`;
  showLocationDropdown.value = false;
  filteredLocations.value = [];
}

// Add keyword modal methods
function closeAddKeywordModal() {
  showAddKeywordModal.value = false;
  
  // Reset only non-critical fields
   addKeywordForm.value = {
    website: "",
    googleBusiness: addKeywordForm.value.googleBusiness || defaultGoogleBusiness, // ✅ keep value
    name: "",
    description: "",
    language: "english",
    refreshInterval: "weekly",
  };
  
  locations.value = [{
    id: 1,
    country: { iso2: 'US', name: 'United States' },
    keywords: [],
    searchQuery: '',
    selectedKeywords: [],
    currentPage: 1,
    totalResults: 0,
    dropdownOpen: false,
    show: true,
    device: 'desktop',
    manualKeywords: [],
    currentKeywordInput: '',
    hasStartedTypingKeywords: false,
    loading: false
  }];
  
  locationTextareaValueMap.value = { 1: '' };
  availableKeywords.value = [];
  keywordSelection.value.selectedKeywords = [];
}




const country = ref({ iso2: 'US', name: 'United States', flag: '🇺🇸' })

// async function fetchKeywordsForNewSite(data, locationId = 1) {
//   console.log("Data", data);

//   // ✅ Define `loc` only ONCE at the very beginning
//   const loc = locations.value.find(l => l.id === locationId);
//   if (!loc) {
//     console.error(`❌ Location with id ${locationId} not found`);
//     return;
//   }

//   try {
//     loc.loading = true; // start loader

//     const token = localStorage.getItem("token");
//     const payload = {
//       website: data.website,
//       location_code: 2840,
//     };

//     const res = await axios.post(
//       "http://127.0.0.1:8000/api/keywords-pos",
//       payload,
//       { headers: { Authorization: `Bearer ${token}` } }
//     );

//     // ✅ Do NOT redeclare `const loc` here again
//     loc.keywords = res.data.map(item => ({
//       keyword: item.keyword,
//       position: item.position,
//       url: item.url,
//       site_id: data.id,
//       selected: false,
//     }));

//     loc.totalResults = loc.keywords.length;
//     loc.currentPage = 1;

//   } catch (err) {
//     console.error("❌ Failed to fetch keywords for location:", err.response?.data || err);
//   } finally {
//     loc.loading = false; // stop loader
//   }
// }

const keywordErrors = ref({}); // keyed by locationId

async function fetchKeywordsForNewSite(data, locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return;
  
  try {
    loc.loading = true;
    keywordErrors.value[locationId] = null; // clear any previous error
    
    const token = localStorage.getItem("token");
    const payload = {
      website: data.website,
      location_code: 2840,
    };
    
    const res = await axios.post("/api/keywords-pos", payload, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    loc.keywords = res.data.map(item => ({
      keyword: item.keyword,
      position: item.position,
      url: item.url,
      site_id: data.id,
      selected: false,
    }));
  } catch (err) {
    console.error("❌ Keyword fetch failed:", err);
    keywordErrors.value[locationId] = "❌ Failed to load keywords. Please try again.";
  } finally {
    loc.loading = false;
  }
}


async function addKeyword() {
  try {
    const payload = {
      website: addKeywordForm.value.website,
      type: form.value.scope,
      google_business: addKeywordForm.value.googleBusiness || null,
      name: addKeywordForm.value.name || null,
      description: addKeywordForm.value.description || null,
      language: addKeywordForm.value.language,
      location: country.value.name,
      country_code: country.value.iso2,
      refresh_interval: addKeywordForm.value.refreshInterval,
    };
    
    const token = localStorage.getItem("token");
    const res = await axios.post("/api/krt-sites", payload, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    const data = res.data.data;
    selectedSite.value = data;
    closeAddKeywordModal();
    notificationStore.success("Site added!", 2000);
    showKeywordSelectionModal.value = true;
    console.log("✅ Site added:", data);
    await fetchSites();
    await fetchKeywordsForNewSite(data, 1);
    
  } catch (err) {
    console.error("❌ Failed to add site:", err.response?.data || err);
    notificationStore.error("Something went wrong while adding the site", err.response?.data);
  }
}



// Keyword selection modal functions
function closeKeywordSelectionModal() {
  showKeywordSelectionModal.value = false;
  // Reset selection state
  keywordSelection.value.searchQuery = '';
  keywordSelection.value.selectedKeywords = [];
  availableKeywords.value.forEach(keyword => keyword.selected = false);
}

function toggleKeywordSelection(keyword) {
  keyword.selected = !keyword.selected;
  if (keyword.selected) {
    keywordSelection.value.selectedKeywords.push(keyword);
    // Add to manual keywords list on the left
    addKeywordToList(keyword.keyword);
  } else {
    const index = keywordSelection.value.selectedKeywords.findIndex(k => k.keyword === keyword.keyword);
    if (index > -1) {
      keywordSelection.value.selectedKeywords.splice(index, 1);
    }
    // Remove from manual keywords list on the left
    removeKeywordFromList(keyword.keyword);
  }
}

function trackAllKeywords() {
  // Get currently filtered keywords
  filteredKeywords.value.forEach(keyword => {
    if (!keyword.selected) {
      toggleKeywordSelection(keyword);
    }
  });
}

function untrackAllKeywords() {
  // Get currently filtered keywords
  filteredKeywords.value.forEach(keyword => {
    if (keyword.selected) {
      toggleKeywordSelection(keyword);
    }
  });
}




function updateLocationTextarea(location) {
  if (!locationTextareaValueMap.value[location.id]) {
    locationTextareaValueMap.value[location.id] = '';
  }
  
  locationTextareaValueMap.value[location.id] =
  location.selectedKeywords
  .map((k, index) => `${index + 1}. ${k.keyword}`)
  .join("\n");
}

function goBackToPreviousModal() {
  showKeywordSelectionModal.value = false;
  if (keywordModalSource.value === "add") {
    showAddKeywordModal.value = true;
  } else if (keywordModalSource.value === "details") {
    showSiteSettingsModal.value = true;
  }
}


function goToKeywordSelectionFromAdd() {
  keywordModalSource.value = "add";   // ✅ mark as add source
  showAddKeywordModal.value = false;
  showKeywordSelectionModal.value = true;
}



function viewKeywords(site) {
  console.log("Site",site);
  router.push({
    name: 'rank-tracker-result',
    params: { siteId: site.id },         // goes into /rank-tracker-result/:siteId
    query: { website: site.domain }
  });
}


// Generate the full textarea content for keywords
const keywordTextareaValue = computed({
  get() {
    const lines = [];
    
    // Add completed keywords
    manualKeywords.value.forEach((keyword, index) => {
      lines.push(`${index + 1}. ${keyword}`);
    });
    
    // Add current input line with next number only if user has started typing
    if (hasStartedTypingKeywords.value || currentKeywordInput.value.trim()) {
      const nextNumber = manualKeywords.value.length + 1;
      lines.push(`${nextNumber}. ${currentKeywordInput.value}`);
    }
    
    return lines.join('\n');
  },
  set(value) {
    if (!value.trim()) {
      manualKeywords.value = [];
      currentKeywordInput.value = '';
      hasStartedTypingKeywords.value = false;
      return;
    }
    
    const lines = value.split('\n');
    const newKeywords = [];
    let lastInput = '';
    
    // Process each line
    for (let i = 0; i < lines.length; i++) {
      const line = lines[i].trim();
      
      if (line.match(/^\d+\.\s*/)) {
        const keyword = line.replace(/^\d+\.\s*/, '');
        
        if (i === lines.length - 1) {
          // Last line is current input
          lastInput = keyword;
          if (keyword.trim()) {
            hasStartedTypingKeywords.value = true;
          }
        } else if (keyword.trim()) {
          // Completed keyword
          newKeywords.push(keyword.trim());
        }
      }
    }
    
    manualKeywords.value = newKeywords;
    currentKeywordInput.value = lastInput;
  }
});

function handleKeywordKeyDown(event) {
  // Mark that user has started typing on first keypress
  if (!hasStartedTypingKeywords.value && event.key.length === 1) {
    hasStartedTypingKeywords.value = true;
  }
  
  // Handle Enter key
  if (event.key === 'Enter') {
    event.preventDefault();
    addKeywordFromInput();
    return;
  }
  
  // Handle Backspace when current input is empty
  if (event.key === 'Backspace' && !currentKeywordInput.value) {
    if (manualKeywords.value.length > 0) {
      manualKeywords.value.pop();
      nextTick(() => {
        if (keywordInputRef.value) {
          keywordInputRef.value.focus();
          setTimeout(() => {
            const textarea = keywordInputRef.value;
            const lines = textarea.value.split('\n');
            const lastLine = lines[lines.length - 1];
            const numberPart = lastLine.match(/^\d+\.\s*/);
            if (numberPart) {
              const lineStart = textarea.value.lastIndexOf('\n') + 1;
              const cursorPos = lineStart + numberPart[0].length;
              textarea.setSelectionRange(cursorPos, cursorPos);
            } else {
              textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            }
            textarea.scrollTop = textarea.scrollHeight;
          }, 10);
        }
      });
    }
  }
}

function handleKeywordKeyUp(event) {
  // Handle any additional key up events if needed
}

function handleKeywordInput(event) {
  // Mark that user has started typing
  if (!hasStartedTypingKeywords.value && currentKeywordInput.value.trim()) {
    hasStartedTypingKeywords.value = true;
  }
  
  // Split input by comma and add all complete keywords
  let parts = currentKeywordInput.value.split(',');
  // All except last are complete keywords
  while (parts.length > 1) {
    const keyword = parts.shift().trim();
    if (keyword) {
      addKeywordToList(keyword);
    }
  }
  // The last part is either empty or incomplete keyword
  currentKeywordInput.value = parts[0] || '';
}

function addKeywordFromInput() {
  const value = currentKeywordInput.value.trim();
  if (value) {
    addKeywordToList(value);
    currentKeywordInput.value = '';
    // Don't reset hasStartedTypingKeywords to false - keep it true so next number shows
    
    // Set hasStartedTypingKeywords to true to show the next number immediately
    nextTick(() => {
      hasStartedTypingKeywords.value = true;
      if (keywordInputRef.value) {
        keywordInputRef.value.focus();
        setTimeout(() => {
          const textarea = keywordInputRef.value;
          const lines = textarea.value.split('\n');
          const lastLine = lines[lines.length - 1];
          const numberPart = lastLine.match(/^\d+\.\s*/);
          
          if (numberPart) {
            // Position cursor after the number and dot
            const lineStart = textarea.value.lastIndexOf('\n') + 1;
            const cursorPos = lineStart + numberPart[0].length;
            textarea.setSelectionRange(cursorPos, cursorPos);
          } else {
            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
          }
          textarea.scrollTop = textarea.scrollHeight;
        }, 10);
      }
    });
  }
}

function addKeywordToList(keyword) {
  // Check if keyword already exists to avoid duplicates
  if (!manualKeywords.value.includes(keyword)) {
    manualKeywords.value.push(keyword);
    
    nextTick(() => {
      // Keep hasStartedTypingKeywords true so next number shows
      hasStartedTypingKeywords.value = true;
      
      if (keywordInputRef.value) {
        keywordInputRef.value.focus();
        setTimeout(() => {
          const textarea = keywordInputRef.value;
          const lines = textarea.value.split('\n');
          const lastLine = lines[lines.length - 1];
          const numberPart = lastLine.match(/^\d+\.\s*/);
          
          if (numberPart) {
            // Position cursor after the number and dot
            const lineStart = textarea.value.lastIndexOf('\n') + 1;
            const cursorPos = lineStart + numberPart[0].length;
            textarea.setSelectionRange(cursorPos, cursorPos);
          } else {
            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
          }
          
          textarea.scrollTop = textarea.scrollHeight;
        }, 10);
      }
    });
  }
}

function removeKeywordFromList(keyword) {
  const index = manualKeywords.value.indexOf(keyword);
  if (index > -1) {
    manualKeywords.value.splice(index, 1);
  }
}

// Computed property for filtered keywords
const filteredKeywords = computed(() => {
  const query = keywordSelection.value.searchQuery.toLowerCase().trim();
  if (!query) return availableKeywords.value;
  
  return availableKeywords.value.filter(k =>
  k.keyword.toLowerCase().includes(query) ||
  k.url.toLowerCase().includes(query) ||
  (k.title && k.title.toLowerCase().includes(query))
  );
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
  // Destroy all charts
  Object.values(charts.value).forEach(chart => {
    if (chart && typeof chart.destroy === 'function') {
      chart.destroy();
    }
  });
});

function getTotalSelectedKeywords() {
  return locations.value.reduce((total, loc) => {
    const trackedKeywords = (loc.keywords || []).filter(k => k.selected).length;
    const manualKeywords = (loc.manualKeywords || []).length;
    // Combine unique count (avoid double counting same keyword)
    const all = new Set([
    ...((loc.keywords || []).filter(k => k.selected).map(k => k.keyword.toLowerCase())),
    ...((loc.manualKeywords || []).map(k =>
    typeof k === "string" ? k.toLowerCase() : k.keyword?.toLowerCase()
    )),
    ]);
    return total + all.size;
  }, 0);
}

// Location helper functions
function copyKeywordsFromMainTable(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (location && availableKeywords.value.length > 0) {
    // Copy keywords from main table and reset selection states
    location.keywords = availableKeywords.value.map(keyword => ({
      ...keyword,
      selected: false
    }));
    location.totalResults = location.keywords.length;
    location.currentPage = 1;
  }
}

function getLocationTextareaValue(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return "";
  
  return location.manualKeywords
  .map((keyword, index) => `${index + 1}. ${keyword}`)
  .join("\n");
}

function handleLocationKeywordKeyDown(event, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  if (event.key === 'Enter') {
    event.preventDefault();
    const keyword = location.currentKeywordInput.trim();
    if (keyword) {
      addKeywordToListForLocation(keyword, locationId);
      location.currentKeywordInput = '';
    }
  }
}

function handleLocationKeywordKeyUp(event, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  location.currentKeywordInput = event.target.value;
}

function handleLocationKeywordInput(event, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  location.hasStartedTypingKeywords = true;
  location.currentKeywordInput = event.target.value;
}

function addKeywordToListForLocation(keyword, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  if (!location.manualKeywords) {
    location.manualKeywords = [];
  }
  
  // if (!location.manualKeywords.includes(keyword)) {
  //   location.manualKeywords.push(keyword);
  // }
  
  if (!location.manualKeywords.some(k => k.keyword?.toLowerCase() === keyword.toLowerCase())) {
    location.manualKeywords.push({
      id: null,
      site_id: location.site_id,
      keyword,
      url: "",
      device: location.device,
      location: location.country?.name,
      country_code: location.country?.iso2,
      tracked: true,
      position: null,
    });
  }
}

function removeKeywordFromListForLocation(keyword, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location || !location.manualKeywords) return;
  
  location.manualKeywords = location.manualKeywords.filter(k => k.keyword !== keyword);
}

function getLocationFilteredKeywords(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location || !location.keywords) return [];
  
  if (!location.searchQuery) {
    return location.keywords;
  }
  
  return location.keywords.filter(keyword => 
  keyword.keyword.toLowerCase().includes(location.searchQuery.toLowerCase())
  );
}

function getLocationPaginatedKeywords(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return [];
  
  const filteredKeywords = getLocationFilteredKeywords(locationId);
  const start = (location.currentPage - 1) * perPage;
  const end = start + perPage;
  return filteredKeywords.slice(start, end);
}

function getLocationTotalPages(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return 1;
  
  const filteredKeywords = getLocationFilteredKeywords(locationId);
  return Math.max(1, Math.ceil(filteredKeywords.length / perPage));
}

function goToLocationPage(locationId, page) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  const totalPages = getLocationTotalPages(locationId);
  if (page < 1 || page > totalPages) return;
  
  location.currentPage = page;
}

// Toggle keyword selection
function toggleLocationKeywordSelection(keyword, locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  // Toggle selection state
  keyword.selected = !keyword.selected;
  
  // ✅ Keep both manually added + selected (tracked) keywords
  const manualSet = new Map();
  
  // 1️⃣ Keep already manually entered ones (even if not in table)
  (location.manualKeywords || []).forEach(m => {
    manualSet.set(m.keyword.toLowerCase(), m);
  });
  
  // 2️⃣ Add / remove the toggled keyword accordingly
  if (keyword.selected) {
    manualSet.set(keyword.keyword.toLowerCase(), {
      id: keyword.id || null,
      site_id: location.site_id,
      keyword: keyword.keyword,
      url: keyword.url || "",
      device: location.device,
      location: location.country?.name,
      country_code: location.country?.iso2,
      tracked: true,
      position: keyword.position ?? null,
    });
  } else {
    // Only remove if it existed in table (not typed manually)
    if (manualSet.has(keyword.keyword.toLowerCase())) {
      manualSet.delete(keyword.keyword.toLowerCase());
    }
  }
  
  // ✅ Update manualKeywords from merged map
  location.manualKeywords = Array.from(manualSet.values());
  
  // ✅ Update selectedKeywords (table-driven)
  location.selectedKeywords = location.keywords.filter(k => k.selected);
  
  // ✅ Sync textarea numbering (preserve spaces, order)
  locationTextareaValueMap.value[locationId] =
  location.manualKeywords
  .map((k, i) => `${i + 1}. ${k.keyword}`)
  .join("\n");
}



function trackAllKeywordsForLocation(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  location.keywords.forEach(keyword => (keyword.selected = true));
  location.selectedKeywords = [...location.keywords];
  updateLocationTextarea(location);
}

function untrackAllKeywordsForLocation(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  // Untrack all
  location.keywords.forEach(keyword => (keyword.selected = false));
  location.selectedKeywords = [];
  location.manualKeywords = [];
  
  // 👇 Remove the numbering completely instead of leaving "1."
  locationTextareaValueMap.value[locationId] = "";
}




function hasDuplicates(locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return false;
  
  // Flatten all keywords from other locations
  const otherKeywords = locations.value
  .filter(l => l.id !== locationId)
  .flatMap(l => l.manualKeywords)
  
  // Check if any keyword in this location exists in another
  return loc.manualKeywords.some(kw =>
  otherKeywords.includes(kw)
  );
}


async function addSelectedKeywords() {
  try {
    isSavingKeywords.value = true;
    const token = localStorage.getItem("token");
    const siteId = selectedSite.value?.id;
    const siteDomain = selectedSite.value?.domain || selectedSite.value?.website || "";
    
    const trackedKeywordsPayload = [];
    const allKeywordsPayload = [];
    
    for (const loc of locations.value) {
      const existingMap = {};
      (loc.keywords || []).forEach((k) => {
        existingMap[k.keyword.toLowerCase()] = k;
      });
      
      // ✅ Manual keywords (textarea)
      const textareaKeywords = (loc.manualKeywords || [])
      .filter(Boolean)
      .map((kwObj) => {
        const keywordText = typeof kwObj === "string" ? kwObj.trim() : kwObj.keyword?.trim();
        if (!keywordText) return null;
        
        return {
          id: kwObj.id || existingMap[keywordText.toLowerCase()]?.id || null,
          site_id: siteId,
          keyword: keywordText,
          url: (kwObj.url && kwObj.url.trim() !== "") ? kwObj.url : siteDomain,
          device: kwObj.device || loc.device,
          location: kwObj.location || loc.country?.name,
          country_code: kwObj.country_code || loc.country?.iso2,
          tracked: true,
          position: kwObj.position ?? null,
        };
      })
      .filter(Boolean);
      
      // ✅ Table keywords
      const tableKeywords = (loc.keywords || []).map((k) => ({
        id: k.id || existingMap[k.keyword.toLowerCase()]?.id || null,
        site_id: siteId,
        keyword: k.keyword,
        url: (k.url && k.url.trim() !== "") ? k.url : siteDomain,
        device: loc.device,
        location: loc.country?.name,
        country_code: loc.country?.iso2,
        tracked: Boolean(k.selected),
        position: k.position ?? null,
      }));
      
      // ✅ Merge & deduplicate
      const combined = [...textareaKeywords, ...tableKeywords];
      const uniqueKeywords = [
      ...new Map(combined.map((k) => [k.keyword.toLowerCase(), k])).values(),
      ];
      
      allKeywordsPayload.push(...uniqueKeywords);
      
      uniqueKeywords.forEach((kw) => {
        if (kw.tracked || kw.id) {
          trackedKeywordsPayload.push(kw);
        }
      });
    }
    
    const payload = {
      site_id: siteId,
      keywords: trackedKeywordsPayload,
      all_keywords: allKeywordsPayload,
    };
    
    console.log("🚀 Sending payload:", payload);
    
    await axios.post("/api/add-krt-sites-keywords", payload, {
      headers: { Authorization: `Bearer ${token}` },
    });
    
    // ✅ Check if any keyword was updated (has existing id)
    const hasUpdated = trackedKeywordsPayload.some(k => k.id);
    
    const message = hasUpdated
    ? `${trackedKeywordsPayload.length} Keyword${trackedKeywordsPayload.length > 1 ? "s" : ""} Updated Successfully`
    : `${trackedKeywordsPayload.length} Keyword${trackedKeywordsPayload.length > 1 ? "s" : ""} Added Successfully`;
    
    notificationStore.success(message, 5000);
    
    await fetchSites();
    showKeywordSelectionModal.value = false;
  } catch (err) {
    console.error("❌ Failed to save keywords:", err.response?.data || err);
    notificationStore.error(`❌ Failed: ${err.message}`, 5000);
  } finally {
    isSavingKeywords.value = false;
  }
}




function filterLocationKeywords(locationId) {
  const location = locations.value.find(loc => loc.id === locationId);
  if (!location) return;
  
  const query = location.searchQuery.trim().toLowerCase();
  
  if (!query) {
    // restore all keywords if search is cleared
    location.keywords = location.allKeywords || location.keywords;
  } else {
    // if not already saved, keep original copy
    if (!location.allKeywords) {
      location.allKeywords = [...location.keywords];
    }
    
    location.keywords = location.allKeywords.filter(k =>
    k.keyword.toLowerCase().includes(query)
    );
  }
  
  location.currentPage = 1;
  location.totalResults = location.keywords.length;
}

function locationTextareaValue(locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return "";
  return loc.manualKeywords.map((k, i) => `${i + 1}. ${k}`).join("\n");
}

const createKeywordsMovementChart = (site) => {
  const canvas = document.getElementById(`keywordsMovementChart-${site.id}`);
  if (!canvas) return;
  
  const ctx = canvas.getContext("2d");
  
  if (charts.value[`keywordsMovement-${site.id}`]) {
    charts.value[`keywordsMovement-${site.id}`].destroy();
  }
  
  const labels = site.keywordMovements.map(m => m.date);
  const risen = site.keywordMovements.map(m => Number(m.keywords_up));
  const fallen = site.keywordMovements.map(m => Number(m.keywords_down));
  
  charts.value[`keywordsMovement-${site.id}`] = new Chart(ctx, {
    type: "bar",
    data: {
      labels,
      datasets: [
      {
        label: "Risen",
        data: risen,
        backgroundColor: "#10B981",
        borderRadius: 4,
      },
      {
        label: "Fallen",
        data: fallen,
        backgroundColor: "#EF4444",
        borderRadius: 4,
      }
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            title: context => `Date: ${context[0].label}`,
            label: context => `${context.dataset.label}: ${context.formattedValue}`,
          }
        },
        legend: {
          position: "bottom",
          labels: { boxWidth: 12 }
        }
      },
      interaction: { mode: "index", intersect: false },
      scales: {
        x: { stacked: true },
        y: { beginAtZero: true }
      }
    }
  });
};

// Initialize all charts
const initializeCharts = () => {
  console.log('Initializing charts for', sites.value, 'sites');
  setTimeout(() => {
    sites.value.forEach(site => {
      createPositionChart(site);
      createTrafficChart(site);
      createKeywordsChart(site);
      createKeywordsMovementChart(site);
    });
  }, 500); // Increased back to 500ms to ensure DOM is ready
};

function syncTextareaWithKeywords(locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return;
  
  const textareaValue = locationTextareaValueMap.value[locationId] || "";
  
  const newKeywords = textareaValue
  .split(/\r?\n/)
  .map(line => line.replace(/^\d+\.\s*/, "").trim())
  .filter(Boolean);
  
  // Build updated manual keywords
  const updatedManualKeywords = [];
  
  newKeywords.forEach((kw, i) => {
    let existing = loc.manualKeywords?.[i] || loc.keywords.find(k => k.keyword.toLowerCase() === kw.toLowerCase());
    
    if (existing) {
      updatedManualKeywords.push({
        ...existing,
        keyword: kw,
        tracked: true,
        selected: true,
      });
    } else {
      updatedManualKeywords.push({
        id: null,
        site_id: loc.site_id,
        keyword: kw,
        url: "",
        device: loc.device,
        location: loc.country?.name,
        country_code: loc.country?.iso2,
        tracked: true,
        selected: true,
        position: null,
      });
    }
  });
  
  // ✅ Update manualKeywords
  loc.manualKeywords = updatedManualKeywords;
  
  // ✅ Untrack keywords that are no longer in textarea
  loc.keywords.forEach(k => {
    if (!newKeywords.includes(k.keyword)) {
      k.selected = false;
      k.tracked = false;
    }
  });
  
  // ✅ Update textarea numbering
  locationTextareaValueMap.value[locationId] =
  loc.manualKeywords.map((k, i) => `${i + 1}. ${k.keyword}`).join("\n");
  
  console.log("✅ Synced textarea + table:", loc.manualKeywords, loc.keywords);
}






async function fetchSites() {
  isLoadingSites.value = true
  hasErrorSites.value = false
  
  try {
    const token = localStorage.getItem('token')
    
    const res = await axios.get('/api/get-krt-sites', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    
    console.log("Full Response",res);
    
    sites.value = res.data.data.map(site => {
      const traffic = site.historicalTraffic || []
      
      // ✅ Sort traffic chronologically
      const sorted = [...traffic].sort((a, b) => 
      new Date(`${a.year}-${a.month}-01`) - new Date(`${b.year}-${b.month}-01`)
      )
      
      // ✅ Get latest & previous traffic
      const lastEntry = sorted[sorted.length - 1]
      const prevEntry = sorted[sorted.length - 2]
      
      const latestTraffic = lastEntry ? Number(lastEntry.search_volume) : 0
      const prevTraffic = prevEntry ? Number(prevEntry.search_volume) : 0
      const trafficDelta = latestTraffic - prevTraffic
      
      return {
        id: site.id,
        name: site.name,
        domain: site.domain,
        country: site.country,
        favicon: site.favicon,
        avgPosition: site.avgPosition,
        avgPositionDelta: site.avgPositionDelta,
        description:site.description,
        refreshInterval:site.refresh_interval,
        business_address:site.business_address,
        latestTraffic,   // ✅ new
        trafficDelta,    // ✅ new
        graphAvgPosition: toPositionSeries(site.historicalPositions || []),
        graphTraffic: toTrafficDataset(site.historicalTraffic || []),
        graphKeyword: toKeywordDataset(site.keywordMovements || []),
        // ✅ Daily avg position
        historical: site.historicalPositions || [],
        // ✅ Monthly traffic
        historicalTraffic: traffic,
        // ✅ Daily keywords movement
        keywordMovements: site.keywordMovements || [],
        upKeywords: site.upKeywords,
        downKeywords: site.downKeywords,
        updated: site.latest_keyword_update,
        trackedKeywords:site.total_tracked_keywords

      }
    })
    
    await nextTick()
    initializeCharts()
  } catch (err) {
    console.error("❌ Failed to fetch sites:", err.response?.data || err)
    hasErrorSites.value = true
  } finally {
    isLoadingSites.value = false
  }
}

function handleLocationTextareaInput(event, locationId) {
  const loc = locations.value.find(l => l.id === locationId);
  if (!loc) return;
  
  // ✅ Preserve spaces
  const textareaValue = event.target.value;
  
  // Split on new lines only, don’t trim inner spaces
  const keywords = textareaValue
  .split(/\r?\n/)
  .map(line => line.replace(/^\d+\.\s*/, "")) // remove "1. "
  .filter(line => line.trim() !== "");        // but keep inner spaces
  
  loc.manualKeywords = keywords.map((kw, i) => ({
    id: null,
    site_id: loc.site_id,
    keyword: kw, // ⬅️ preserve spaces
    url: "",
    device: loc.device,
    location: loc.country?.name,
    country_code: loc.country?.iso2,
    tracked: true,
    position: null,
  }));
  
  // Rebuild textarea with numbering (still preserves spaces inside)
  locationTextareaValueMap.value[locationId] =
  loc.manualKeywords.map((k, i) => `${i + 1}. ${k.keyword}`).join("\n");
}



onMounted(async () => {
  try {
    // Load Chart.js dynamically
    try {
      const chartModule = await import('chart.js');
      Chart = chartModule.Chart;
      const { registerables } = chartModule;
      Chart.register(...registerables);
      console.log('Chart.js loaded successfully');
    } catch (error) {
      console.warn('Chart.js not available, using fallback charts');
    }
    
    
    //initializeCharts();
    setTimeout(() => {
      console.log('Force creating fallback charts...');
      sites.value.forEach(site => {
        const posCanvas = document.getElementById(`positionChart-${site.id}`);
        const trafficCanvas = document.getElementById(`trafficChart-${site.id}`);
        const keywordsCanvas = document.getElementById(`keywordsChart-${site.id}`);
        
        if (posCanvas) createFallbackPositionChart(posCanvas, site);
        if (trafficCanvas) createFallbackTrafficChart(trafficCanvas, site);
        if (keywordsCanvas) createFallbackKeywordsChart(keywordsCanvas, site);
      });
    }, 1000);
  } catch (err) {
    console.error('Failed to load tracked sites:', err);
  }
  
  document.addEventListener('click', handleClickOutside);
  
  fetchSites();
  
  setTimeout(() => {
    try {
      const savedUser = localStorage.getItem("user");
      
      if (savedUser) {
        const parsedUser = JSON.parse(savedUser);
        const savedAddress = parsedUser?.business_address;
        
        console.log("✅ Get Address (from user object):", savedAddress);
        
        if (savedAddress) {
          addKeywordForm.value.googleBusiness = savedAddress;
        }
      }
    } catch (err) {
      console.error("❌ Error reading address from user object:", err);
    }
  }, 500); // ⏱️ 500ms delay — adjust if needed
  
  
  
});


watch(() => form.value.website, (newValue) => {
  if (!newValue) return;
  
  try {
    const url = new URL(
    newValue.startsWith("http") ? newValue : `https://${newValue}`
    );
    // ✅ If URL has a pathname other than "/", treat as target page
    if (url.pathname && url.pathname !== "/") {
      form.value.scope = "targetpage";
    } else {
      form.value.scope = "domain";
    }
  } catch {
    // If invalid URL, keep domain by default
    form.value.scope = "domain";
  }
});




const filterOptions = {
  greater: 'Greater than',
  less: 'Less than',
  equals: 'Equals',
  notEquals: 'Not equals',
}

const sortOptions = {
  highestTraffic: 'Highest Traffic',
  lowestTraffic: 'Lowest Traffic',
  bestPosition: 'Best Average Position',
  worstPosition: 'Worst Average Position',
}


function applySort(option) {
  console.log("Sorting by:", option);
  activeDropdown.value = null;
  
  // TODO: Apply sorting logic here
}


onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))




</script>

<style scoped>


canvas {
  background-color: transparent !important;
}

.chart-container,
.chartjs-render-monitor {
  background: transparent !important;
}


.flex-2 {
  flex: 2 1 0%;
}

.hero-section {
  background-color: #131327;
}

.hero-section .CountrySelector {
  display: inline-flex !important;
  border: 1px solid #242438 !important;
  border-radius: 8px !important;
}

/* Force actual space between the dropdown and the button */
.hero-section .CountrySelector + div button {
  margin-left: 12px !important;
}


.CountrySelector {
  margin-right: 0.75rem !important; /* ensures physical space */
}


/* Responsive design */
@media (max-width: 1024px) {
  .hero-section {
    padding: 60px 24px;
  }
  
  .hero-title {
    font-size: 28px;
  }
  
  .grid-cols-12 {
    grid-template-columns: repeat(1, minmax(0, 1fr));
  }
  
  .col-span-4,
  .col-span-3,
  .col-span-2 {
    grid-column: span 1 / span 1;
    border-left: none;
    border-top: 1px solid #f3f4f6;
  }
  
  .col-span-4 {
    border-top: none;
  }
}

@media (max-width: 768px) {
  .hero-section {
    padding: 40px 16px;
  }
  
  .px-6 {
    padding-left: 16px;
    padding-right: 16px;
  }
  
  .filter-bar {
    flex-direction: column;
    gap: 12px;
    align-items: stretch;
  }
  
  .filter-bar .flex {
    flex-direction: column;
    gap: 8px;
  }
  
  .w-64 {
    width: 100%;
  }
  
  .ml-auto {
    margin-left: 0;
  }
  
  .col-span-4 .p-6,
  .col-span-3 .p-6,
  .col-span-2 .p-6 {
    padding: 16px;
  }
}

@media (max-width: 640px) {
  .hero-section .flex {
    flex-direction: column;
    gap: 12px;
  }
  
  .flex-2,
  .flex-1 {
    flex: 1 1 100%;
    min-width: 100%;
  }
  
  .col-span-4,
  .col-span-3,
  .col-span-2 {
    padding: 16px;
  }
}
</style>