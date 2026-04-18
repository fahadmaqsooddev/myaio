<template>
    <!-- Modal Backdrop -->
    <Transition name="fade">
      <div v-if="isOpen" 
           class="fixed inset-0 bg-black bg-opacity-50 z-40"
           @click="$emit('close')"></div>
    </Transition>
  
    <!-- Modal Drawer -->
    <Transition name="slide">
      <div v-if="isOpen" 
           class="fixed right-0 top-0 h-full w-full max-w-7xl bg-white shadow-xl z-50 overflow-y-auto">
        <div class="h-full flex flex-col">
          <!-- Header -->
          <div class="border-b border-gray-200 p-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                  <svg class="w-5 h-5 text-green-600" viewBox="0 0 576 512" fill="currentColor">
                    <path d="M208 80c0-26.5 21.5-48 48-48l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-8 0 0 40 152 0c30.9 0 56 25.1 56 56l0 32 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-4.4-3.6-8-8-8l-152 0 0 40 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-40-152 0c-4.4 0-8 3.6-8 8l0 32 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-30.9 25.1-56 56-56l152 0 0-40-8 0c-26.5 0-48-21.5-48-48l0-64z"/>
                  </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">XML Sitemaps</h2>
              </div>
              <button @click="$emit('close')" 
                      class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
  
          <!-- Search Bar -->
          <div class="p-6 border-b border-gray-200">
            <div class="relative">
              <svg class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" 
                   viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
              </svg>
              <input type="text" 
                     v-model="searchQuery"
                     placeholder="Search..." 
                     class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
          </div>
  
          <!-- Table Container -->
          <div class="flex-1 overflow-auto">
            <table class="w-full">
              <!-- Table Header -->
              <thead class="bg-gray-50 sticky top-0">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Sitemap
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Type
                    <svg class="w-4 h-4 inline ml-1" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M3 3a1 1 0 000 2h11a1 1 0 100-2H3zM3 7a1 1 0 000 2h7a1 1 0 100-2H3zM3 11a1 1 0 100 2h4a1 1 0 100-2H3z"/>
                    </svg>
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                    <svg class="w-4 h-4 inline ml-1" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M3 3a1 1 0 000 2h11a1 1 0 100-2H3zM3 7a1 1 0 000 2h7a1 1 0 100-2H3zM3 11a1 1 0 100 2h4a1 1 0 100-2H3z"/>
                    </svg>
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Items
                    <svg class="w-4 h-4 inline ml-1" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M3 3a1 1 0 000 2h11a1 1 0 100-2H3zM3 7a1 1 0 000 2h7a1 1 0 100-2H3zM3 11a1 1 0 100 2h4a1 1 0 100-2H3z"/>
                    </svg>
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    References
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Last Checked
                  </th>
                </tr>
              </thead>
  
              <!-- Table Body -->
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="sitemap in filteredSitemaps" :key="sitemap.id"
                    class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4">
                    <a :href="sitemap.url" 
                       target="_blank" 
                       rel="noreferrer"
                       class="text-blue-600 hover:text-blue-800 font-medium break-all">
                      {{ sitemap.url }}
                    </a>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ sitemap.type }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ sitemap.status }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ sitemap.items }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <span v-if="sitemap.references === '2'" 
                          class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                      {{ sitemap.references }}
                      <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/>
                      </svg>
                    </span>
                    <span v-else>{{ sitemap.references }}</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ sitemap.lastChecked }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </Transition>
  </template>
  
  <script>
  export default {
    name: 'SitemapTableDrawer',
    props: {
      isOpen: {
        type: Boolean,
        default: false
      },
      sitemaps: {
        type: Array,
        default: () => []
      }
    },
    emits: ['close'],
    data() {
      return {
        searchQuery: ''
      }
    },
    computed: {
      filteredSitemaps() {
        if (!this.searchQuery) return this.sitemaps;
        return this.sitemaps.filter(sitemap => 
          sitemap.url.toLowerCase().includes(this.searchQuery.toLowerCase())
        );
      }
    },
    watch: {
      isOpen(newVal) {
        if (newVal) {
          document.body.style.overflow = 'hidden';
        } else {
          document.body.style.overflow = 'auto';
        }
      }
    },
    beforeUnmount() {
      document.body.style.overflow = 'auto';
    }
  }
  </script>
  
  <style scoped>
  /* Transition styles */
  .fade-enter-active, .fade-leave-active {
    transition: opacity 1s ease-in-out;
  }
  
  .fade-enter-from, .fade-leave-to {
    opacity: 0;
  }
  
  .slide-enter-active, .slide-leave-active {
    transition: transform 1s ease ease-in-out;
  }
  
  .slide-enter-from, .slide-leave-to {
    transform: translateX(100%);
  }
  
  /* Custom scrollbar */
  .overflow-auto::-webkit-scrollbar {
    width: 6px;
  }
  
  .overflow-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
  }
  
  .overflow-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
  }
  
  .overflow-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }
  
  /* Table styles */
  .break-all {
    word-break: break-all;
  }
  
  /* Responsive adjustments */
  @media (max-width: 1200px) {
    .max-w-7xl {
      max-width: 90%;
    }
  }
  
  @media (max-width: 768px) {
    .max-w-7xl {
      max-width: 95%;
    }
  }
  </style>