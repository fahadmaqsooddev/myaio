<template>
  <div class="space-y-6">
    <!-- Integration Cards Grid -->
    <div class="flex flex-wrap gap-4">
      <!-- GSC Card -->
      <div
        class="flex-1 min-w-[280px] bg-gradient-to-br from-gray-800/70 to-gray-900/70 rounded-2xl border border-gray-600/30 p-5 hover:border-blue-500/50 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/10"
        :class="{ 'border-green-500/50 shadow-green-500/10': integrations.gscConnected }"
      >
        <!-- Card Header -->
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-md">
            <!-- Google Search Console SVG (Official) -->
            <svg class="w-7 h-7" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg">
              <path fill="#EA4335" d="M26.7 96c0-11.7 2.9-22.7 8-32.4L4 39.4C-2.8 57.4-1.7 79.5 8.4 96c10.1 16.5 27.1 29.2 47.6 34.6l30.7-24.2c-17.9-4.5-32.2-18.8-36.7-36.7L26.7 96z"/>
              <path fill="#4285F4" d="M96 26.7c14.5 0 27.8 5.1 38.2 13.6L161 13.6C143.8 5.1 120.8 0 96 0 59.5 0 27.6 18.5 8.4 47.6l30.7 24.2C47.6 47.6 69.6 26.7 96 26.7z"/>
              <path fill="#34A853" d="M96 165.3c-26.4 0-48.4-20.9-56.9-45.1L8.4 144.4C27.6 173.5 59.5 192 96 192c23.8 0 46.8-8.5 64-24l-29.3-22.7c-9.8 6.4-21.9 10-34.7 10z"/>
              <path fill="#FBBC05" d="M165.3 96c0-6.4-1-13.6-2.5-19.5H96v39h38.9c-3.2 11.3-10.2 20-20.2 26l29.3 22.7c17.1-15.8 27.3-39.1 27.3-68.2z"/>
            </svg>
          </div>
          <span
            v-if="integrations.gscConnected"
            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-green-500/20 text-green-400 border border-green-500/30"
          >
            Connected
          </span>
        </div>

        <!-- Card Content -->
        <h4 class="text-white font-semibold text-base mb-1">Google Search Console</h4>
        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Track search performance & indexing</p>

        <!-- Card Action -->
        <button
          v-if="!integrations.gscConnected"
          @click="$emit('connect-gsc')"
          :disabled="isConnectingGSC"
          class="w-full py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 disabled:from-gray-600 disabled:to-gray-700 text-white text-sm font-medium rounded-xl transition-all duration-200 flex items-center justify-center gap-2"
        >
          <svg v-if="isConnectingGSC" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
          {{ isConnectingGSC ? 'Connecting...' : 'Connect' }}
        </button>
        <div
          v-else
          class="w-full py-2.5 bg-green-500/10 text-green-400 text-sm font-medium rounded-xl flex items-center justify-center gap-2 border border-green-500/20"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Connected
        </div>
      </div>

      <!-- GBP Card -->
      <div
        class="flex-1 min-w-[280px] bg-gradient-to-br from-gray-800/70 to-gray-900/70 rounded-2xl border border-gray-600/30 p-5 hover:border-blue-500/50 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/10"
        :class="{ 'border-green-500/50 shadow-green-500/10': integrations.gbpConnected }"
      >
        <!-- Card Header -->
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-md">
            <!-- Google Business Profile SVG (Official) -->
            <svg class="w-7 h-7" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path fill="#4285F4" d="M22 12c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2s10 4.48 10 10z"/>
              <path fill="#34A853" d="M12 22c5.52 0 10-4.48 10-10H12v10z"/>
              <path fill="#FBBC05" d="M12 12H2c0 5.52 4.48 10 10 10V12z"/>
              <path fill="#EA4335" d="M12 2C6.48 2 2 6.48 2 12h10V2z"/>
              <circle fill="#fff" cx="12" cy="12" r="4"/>
              <path fill="#4285F4" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
            </svg>
          </div>
          <span
            v-if="integrations.gbpConnected"
            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-green-500/20 text-green-400 border border-green-500/30"
          >
            Connected
          </span>
        </div>

        <!-- Card Content -->
        <h4 class="text-white font-semibold text-base mb-1">Google Business Profile</h4>
        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Manage local business presence</p>

        <!-- Card Action -->
        <button
          v-if="!integrations.gbpConnected"
          @click="$emit('connect-gbp')"
          :disabled="isConnectingGBP"
          class="w-full py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 disabled:from-gray-600 disabled:to-gray-700 text-white text-sm font-medium rounded-xl transition-all duration-200 flex items-center justify-center gap-2"
        >
          <svg v-if="isConnectingGBP" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
          {{ isConnectingGBP ? 'Connecting...' : 'Connect' }}
        </button>
        <div
          v-else
          class="w-full py-2.5 bg-green-500/10 text-green-400 text-sm font-medium rounded-xl flex items-center justify-center gap-2 border border-green-500/20"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Connected
        </div>
      </div>

      <!-- GA4 Card -->
      <div
        class="flex-1 min-w-[280px] bg-gradient-to-br from-gray-800/70 to-gray-900/70 rounded-2xl border border-gray-600/30 p-5 hover:border-blue-500/50 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/10"
        :class="{ 'border-green-500/50 shadow-green-500/10': integrations.ga4Connected }"
      >
        <!-- Card Header -->
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-md">
            <!-- Google Analytics 4 SVG (Official) -->
            <svg class="w-7 h-7" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path fill="#F9AB00" d="M21.67 20.53a2.67 2.67 0 1 1-5.34 0V3.47a2.67 2.67 0 0 1 5.34 0v17.06z"/>
              <path fill="#E37400" d="M12.67 20.53a2.67 2.67 0 1 1-5.34 0V10.8a2.67 2.67 0 0 1 5.34 0v9.73z"/>
              <circle fill="#E37400" cx="5" cy="20.53" r="2.67"/>
            </svg>
          </div>
          <span
            v-if="integrations.ga4Connected"
            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-green-500/20 text-green-400 border border-green-500/30"
          >
            Connected
          </span>
        </div>

        <!-- Card Content -->
        <h4 class="text-white font-semibold text-base mb-1">Google Analytics 4</h4>
        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Analyze traffic & user behavior</p>

        <!-- Card Action -->
        <button
          v-if="!integrations.ga4Connected"
          @click="$emit('toggle-integration', 'ga4')"
          class="w-full py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-sm font-medium rounded-xl transition-all duration-200 flex items-center justify-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
          Connect
        </button>
        <div
          v-else
          class="w-full py-2.5 bg-green-500/10 text-green-400 text-sm font-medium rounded-xl flex items-center justify-center gap-2 border border-green-500/20"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Connected
        </div>
      </div>
    </div>

    <!-- Skip Notice -->
    <p class="text-gray-500 text-sm text-center flex items-center justify-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      You can skip this step and connect later from your dashboard
    </p>
  </div>
</template>

<script>
export default {
  name: "IntegrationsStep",
  props: {
    integrations: { type: Object, required: true },
    isConnectingGSC: { type: Boolean, default: false },
    isConnectingGBP: { type: Boolean, default: false },
  },
  emits: ["connect-gsc", "connect-gbp", "toggle-integration"],
}
</script>
