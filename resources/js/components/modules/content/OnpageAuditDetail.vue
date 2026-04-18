<template>
  <div class="bg-gray-800 min-h-screen text-white">
    <!-- Header -->
    <div class="bg-gray-700 px-4 py-3 border-b border-gray-600">
      <div class="flex items-center justify-between flex-wrap gap-4">
        <!-- Left side -->
        <div class="flex items-center space-x-4">
          <button @click="$emit('goBack')" class="text-white hover:text-gray-300 transition-colors">
            <i class="fas fa-arrow-left text-sm"></i>
          </button>
          <div class="flex items-center space-x-2">
            <span class="text-blue-400 text-sm">{{ websiteUrl }}</span>
            <button @click="openWebsite" class="text-blue-400 hover:text-blue-300">
              <i class="fas fa-external-link-alt text-xs"></i>
            </button>
          </div>
          <div class="bg-gray-600 px-3 py-1 rounded-full text-xs">
            <span>{{ country }}</span>
          </div>
        </div>

        <!-- Right side buttons -->
        <div class="flex items-center space-x-2">
          <button 
            @click="generateReport" 
            class="bg-gray-600 hover:bg-gray-500 px-3 py-2 rounded text-sm flex items-center space-x-2 transition-colors"
          >
            <i class="fas fa-file-export"></i>
            <span class="hidden sm:block">Generate Report</span>
          </button>
          <button 
            @click="shareReport" 
            class="bg-gray-600 hover:bg-gray-500 px-3 py-2 rounded text-sm flex items-center space-x-2 transition-colors"
          >
            <i class="fas fa-link"></i>
            <span class="hidden sm:block">Share</span>
          </button>
          <button 
            @click="markAsDone" 
            class="bg-gray-600 hover:bg-gray-500 px-3 py-2 rounded text-sm flex items-center space-x-2 transition-colors"
          >
            <i class="fas fa-check"></i>
            <span class="hidden sm:block">Mark as Done</span>
          </button>
          <button @click="showMoreOptions" class="text-white hover:text-gray-300 px-2">
            <i class="fas fa-ellipsis-v"></i>
          </button>
        </div>
      </div>

      <!-- Last update -->
      <div class="flex items-center justify-between mt-3">
        <div class="text-gray-400 text-xs">
          Last update: {{ lastUpdate }}
        </div>
        <button @click="refresh" class="text-gray-400 hover:text-white transition-colors">
          <i class="fas fa-sync-alt text-sm"></i>
        </button>
      </div>
    </div>

    <!-- Main Content -->
    <div class="p-4 lg:p-6">
      <!-- Title and Description -->
      <div class="mb-6">
        <h1 class="text-xl lg:text-2xl font-bold mb-2">{{ pageTitle }}</h1>
        <p class="text-gray-300 text-sm lg:text-base leading-relaxed">{{ pageDescription }}</p>
      </div>

      <!-- Keyword Selection -->
      <div class="mb-6">
        <div class="flex items-center space-x-2 mb-3">
          <span class="text-gray-400 text-xs font-medium">SELECT KEYWORD:</span>
        </div>
        <div class="inline-block">
          <button 
            @click="selectKeyword" 
            class="bg-green-700 hover:bg-green-600 px-4 py-2 rounded text-sm font-medium transition-colors"
          >
            {{ selectedKeyword }}
          </button>
        </div>
      </div>

      <!-- Metrics Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 lg:gap-6 mb-6">
        <!-- Content Score -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">CONTENT SCORE</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="relative w-12 h-12">
              <svg class="w-12 h-12 progress-ring" viewBox="0 0 42 42">
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#374151"
                  stroke-width="3"
                />
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#ef4444"
                  stroke-width="3"
                  class="progress-circle"
                  :stroke-dasharray="100"
                  :stroke-dashoffset="100 - (metrics.contentScore * 100 / 100)"
                />
              </svg>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.contentScore }}</div>
              <div class="text-xs text-gray-400">{{ getScoreLabel(metrics.contentScore) }}</div>
            </div>
          </div>
        </div>

        <!-- Domain Rating -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">DOMAIN RATING</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="relative w-12 h-12">
              <svg class="w-12 h-12 progress-ring" viewBox="0 0 42 42">
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#374151"
                  stroke-width="3"
                />
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#3b82f6"
                  stroke-width="3"
                  class="progress-circle"
                  :stroke-dasharray="100"
                  :stroke-dashoffset="100 - (metrics.domainRating * 100 / 100)"
                />
              </svg>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.domainRating }}</div>
              <div class="text-xs text-gray-400">Below average</div>
            </div>
          </div>
        </div>

        <!-- Page Ref Domains -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">PAGE REF. DOMAINS</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="relative w-12 h-12">
              <svg class="w-12 h-12 progress-ring" viewBox="0 0 42 42">
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#374151"
                  stroke-width="3"
                />
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#6b7280"
                  stroke-width="3"
                  class="progress-circle"
                  :stroke-dasharray="100"
                  :stroke-dashoffset="100 - (metrics.pageRefDomains * 100 / 574)"
                />
              </svg>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.pageRefDomains }}</div>
              <div class="text-xs text-gray-400">Average: 574</div>
            </div>
          </div>
        </div>

        <!-- Technical Score -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">TECHNICAL SCORE</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="relative w-12 h-12">
              <svg class="w-12 h-12 progress-ring" viewBox="0 0 42 42">
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#374151"
                  stroke-width="3"
                />
                <circle
                  cx="21"
                  cy="21"
                  r="15.915"
                  fill="transparent"
                  stroke="#10b981"
                  stroke-width="3"
                  class="progress-circle"
                  :stroke-dasharray="100"
                  :stroke-dashoffset="100 - (metrics.technicalScore * 100 / 100)"
                />
              </svg>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.technicalScore }}</div>
              <div class="text-xs text-blue-400 cursor-pointer hover:text-blue-300" @click="viewIssues">
                View issues
              </div>
            </div>
          </div>
        </div>

        <!-- Desktop PSI -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">DESKTOP PSI</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="flex items-center space-x-2">
              <i class="fas fa-desktop text-orange-500 text-xl"></i>
              <div class="w-6 bg-gray-600 rounded-full h-1">
                <div 
                  class="bg-orange-500 h-1 rounded-full transition-all duration-500"
                  :style="{ width: metrics.desktopPSI + '%' }"
                ></div>
              </div>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.desktopPSI }}</div>
              <div class="text-xs text-gray-400">Moderate</div>
            </div>
          </div>
        </div>

        <!-- Mobile PSI -->
        <div class="metric-card bg-gray-700 p-4 rounded-lg">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium text-gray-300">MOBILE PSI</span>
            <i class="fas fa-info-circle text-gray-500 text-xs"></i>
          </div>
          <div class="flex items-center space-x-3">
            <div class="flex items-center space-x-2">
              <i class="fas fa-mobile-alt text-red-500 text-xl"></i>
              <div class="w-6 bg-gray-600 rounded-full h-1">
                <div 
                  class="bg-red-500 h-1 rounded-full transition-all duration-500"
                  :style="{ width: metrics.mobilePSI + '%' }"
                ></div>
              </div>
            </div>
            <div>
              <div class="text-2xl font-bold">{{ metrics.mobilePSI }}</div>
              <div class="text-xs text-gray-400">Slow</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Section -->
      <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <!-- Optimize Button -->
        <button 
          @click="optimizeContent" 
          class="bg-green-600 hover:bg-green-500 px-6 py-3 rounded-lg font-medium flex items-center space-x-2 transition-colors"
        >
          <span>Optimize Content</span>
          <i class="fas fa-arrow-right"></i>
        </button>

        <!-- Website Preview -->
        <div class="w-full lg:w-80 max-w-sm">
          <img 
            :src="websitePreview" 
            :alt="pageTitle"
            class="w-full h-48 object-cover rounded-lg bg-gray-700"
            @error="handleImageError"
          />
        </div>
      </div>
    </div>

    <!-- Toast Notifications -->
    <div v-if="showToast" class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg transition-opacity duration-300">
      {{ toastMessage }}
    </div>
  </div>
</template>

<script>
export default {
  name: 'OnpageAuditDetail',
  props: {
    websiteUrl: { type: String, required: true },
    country: { type: String, required: true },
    lastUpdate: { type: String, required: true },
    pageTitle: { type: String, required: true },
    pageDescription: { type: String, required: true },
    selectedKeyword: { type: String, required: true },
    websitePreview: { type: String, required: true },
    metrics: { type: Object, required: true }
  },
  data() {
    return {
      showToast: false,
      toastMessage: ''
    }
  },
  methods: {
    openWebsite() {
      window.open(this.websiteUrl, '_blank');
    },
    generateReport() {
      this.showToastMessage('Generating report...');
      setTimeout(() => {
        this.showToastMessage('Report generated successfully!');
      }, 2000);
    },
    shareReport() {
      this.showToastMessage('Share options opened');
    },
    markAsDone() {
      this.showToastMessage('Marked as done!');
    },
    showMoreOptions() {
      this.showToastMessage('More options menu opened');
    },
    refresh() {
      this.showToastMessage('Refreshing data...');
      // Optionally emit an event to parent to refresh data
      this.$emit('refresh');
    },
    selectKeyword() {
      this.showToastMessage('Keyword selector opened');
    },
    viewIssues() {
      this.showToastMessage('Technical issues panel opened');
    },
    optimizeContent() {
      this.showToastMessage('Content optimization started...');
      setTimeout(() => {
        this.showToastMessage('Content optimization completed!');
      }, 2000);
    },
    getScoreLabel(score) {
      if (score >= 80) return 'Excellent';
      if (score >= 60) return 'Good';
      if (score >= 40) return 'Average';
      return 'Below average';
    },
    handleImageError() {
      this.$emit('update:websitePreview', 'https://via.placeholder.com/320x180/374151/ffffff?text=No+Image+Available');
    },
    showToastMessage(message) {
      this.toastMessage = message;
      this.showToast = true;
      setTimeout(() => {
        this.showToast = false;
      }, 3000);
    }
  }
}
</script>

<style scoped>
.progress-ring {
  transform: rotate(-90deg);
}

.progress-circle {
  stroke-linecap: round;
  transition: stroke-dashoffset 0.8s ease-in-out;
}

.metric-card {
  transition: all 0.3s ease;
}

.metric-card:hover {
  transform: translateY(-1px);
  background-color: rgba(55, 65, 81, 0.9);
}

@media (max-width: 768px) {
  .grid {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  }
}
</style> 