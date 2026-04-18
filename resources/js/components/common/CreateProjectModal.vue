<template>
  <!-- Modal Overlay -->
  <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background overlay -->
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>
      
      <!-- Modal panel -->
      <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="create-project-modal">
            <!-- Close button -->
            <div class="absolute top-0 right-0 pt-4 pr-4">
              <button @click="closeModal" class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <span class="sr-only">Close</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <!-- Resuming Installation Banner -->
           
            
            <!-- Tabs Navigation -->
            <div class="tabs-header mb-4">
              <nav class="flex space-x-4" aria-label="Project creation steps">
                <button disabled v-for="(tab, index) in tabs" :key="index" @click="currentTab = index" :class="[
                  'py-2 text-sm font-medium rounded-t-lg flex-1 text-left',
                  currentTab === index
                    ? 'text-black'
                    : 'text-gray-400 hover:text-gray-700'
                ]">
                  <span class="text-sm font-medium">Step {{ index + 1 }}</span>
                  <br />
                  <span class="text-sm font-medium d-inline-block">{{ tab.name }}</span>
                  <!-- Progress indicator for completed steps -->
                  <svg v-if="installationStatus['step' + index + 'Completed']" class="w-4 h-4 inline-block ml-2 text-green-500" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                  </svg>
                </button>
              </nav>
              <!-- progress bar instead of border-b -->
              <div class="w-full h-1 bg-gray-200">
                <div class="h-full bg-blue-400" :style="{ width: `${(currentTab + 1) * 33.33}%` }"></div>
              </div>
            </div>
            
            <!-- Tab Content -->
            <div class="tab-content">
              <!-- Basic Info Tab -->
              <div v-show="currentTab === 0" class="space-y-4">
                
                <!-- Site Audit Configuration View -->
                <div v-if="showSiteAuditView" class="site-audit-view">
                  <!-- Back Button -->
                  <div class="mb-4">
                    <button 
                      @click="goBackToWebsiteSearch"
                      class="flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium"
                    >
                      <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                      </svg>
                      Back to website selection
                    </button>
                  </div>

                  <!-- Site Audit Form -->
                  <div class="space-y-6">
                    <!-- Domain URL -->
                    <div class="flex items-start justify-between">
                      <label class="text-sm font-medium text-gray-700 w-32 mt-2">Domain URL</label>
                      <div class="flex-1 ml-4">
                        <input 
                          v-model="siteAuditFormData.domainUrl"
                          @blur="clearFormErrors" 
                          type="text" 
                          class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          :class="[
                            siteAuditFormErrors.domainUrl 
                              ? 'border-red-300 bg-red-50' 
                              : 'border-gray-300 bg-white'
                          ]"
                          placeholder="https://example.com or example.com"
                        />
                        <!-- Error Message -->
                        <div v-if="siteAuditFormErrors.domainUrl" class="mt-1 text-sm text-red-600">
                          {{ siteAuditFormErrors.domainUrl }}
                        </div>
                      </div>
                    </div>

                    <!-- Pages to Crawl -->
                    <div class="flex items-center justify-between">
                      <label class="text-sm font-medium text-gray-700 w-32">Pages to Crawl</label>
                      <div class="flex-1 ml-4">
                        <!-- Slider Container -->
                        <div class="relative mb-1">
                          <input 
                            v-model.number="siteAuditFormData.pagesToCrawl"
                            type="range"
                            min="1"
                            max="10000"
                            step="1"
                            class="w-full h-2 bg-gray-200 rounded-lg appearance-blue cursor-pointer slider-blue"
                          />
                        </div>
                        
                        <!-- Value Display -->
                        <div class="flex items-center justify-start space-x-2 text-sm text-gray-600">
                          <span>Top</span>
                          <span class="font-medium text-gray-900">{{ siteAuditFormData.pagesToCrawl }}</span>
                          <span>pages</span>
                        </div>
                      </div>
                    </div>

                    <!-- Crawl Frequency -->
                    <div class="flex items-center justify-between">
                      <label class="text-sm font-medium text-gray-700 w-32">Crawl Frequency</label>
                      <div class="flex-1 ml-4 relative">
                        <select 
                          v-model="siteAuditFormData.crawlFrequency"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer bg-white"
                        >
                          <option v-for="frequency in crawlFrequencies" :key="frequency" :value="frequency">
                            {{ frequency }}
                          </option>
                        </select>
                      </div>
                    </div>

                    <!-- JS Rendering -->
                    <div class="flex items-center justify-between">
                      <label class="text-sm font-medium text-gray-700 w-32">JS Rendering</label>
                      <div class="flex-1 ml-4 flex items-center justify-start space-x-3">
                        <div class="relative">
                          <button 
                            :class="[
                              'relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none',
                              siteAuditFormData.jsRendering ? 'bg-blue-600' : 'bg-gray-300'
                            ]"
                            @click="toggleJsRendering"
                          >
                            <span 
                              :class="[
                                'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                                siteAuditFormData.jsRendering ? 'translate-x-6' : 'translate-x-1'
                              ]"
                            ></span>
                          </button>
                        </div>
                        <span class="text-sm text-gray-500">
                          {{ siteAuditFormData.jsRendering ? 'Enabled' : 'Disabled' }}
                        </span>
                      </div>
                    </div>

                    <!-- Show More -->
                    <div>
                      <button 
                        @click="toggleShowMore"
                        class="flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium"
                      >
                        <span class="mr-2">Show more</span>
                        <svg 
                          :class="[
                            'w-4 h-4 transition-transform duration-200',
                            siteAuditFormData.showMore ? 'transform rotate-90' : ''
                          ]"
                          fill="none" 
                          stroke="currentColor" 
                          viewBox="0 0 24 24"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                      </button>
                      
                      <!-- Expandable Content -->
                      <div 
                        v-if="siteAuditFormData.showMore"
                        class="mt-6 space-y-6 p-6 bg-gray-50 rounded-lg"
                      >
                        <!-- User Agent -->
                        <div class="flex items-center justify-between">
                          <label class="block text-sm font-medium text-gray-700 mb-2 w-32">User Agent</label>
                          <select 
                            v-model="siteAuditFormData.userAgent"
                            class="w-full px-4 py-2 ml-4 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          >
                            <option value="desktop">Desktop</option>
                            <option value="mobile">Mobile</option>
                            <option value="tablet">Tablet</option>
                          </select>
                        </div>

                        <!-- Include Subdomains -->
                        <div class="flex items-center justify-between">
                          <label class="text-sm font-medium text-gray-700">Crawl Criteria</label>
                          <div class="flex-1 ml-8 flex items-center justify-start space-x-3">
                            <div class="relative">
                              <button 
                                :class="[
                                  'relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none',
                                  siteAuditFormData.includeSubdomains ? 'bg-green-600' : 'bg-gray-300'
                                ]"
                                @click="siteAuditFormData.includeSubdomains = !siteAuditFormData.includeSubdomains"
                              >
                                <span 
                                  :class="[
                                    'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                                    siteAuditFormData.includeSubdomains ? 'translate-x-6' : 'translate-x-1'
                                  ]"
                                ></span>
                              </button>
                            </div>
                            <span class="text-sm text-gray-500">
                              {{ siteAuditFormData.includeSubdomains ? 'Include subdomains' : 'Exclude subdomains' }}
                            </span>
                          </div>
                        </div>
                        
                        <!-- Crawl Speed -->
                        <div class="flex items-center justify-start">
                          <label class="block text-sm font-medium text-gray-700 mb-2 w-32">Crawl Speed</label>
                          <div class="relative mb-1">
                            <div class="flex-1 ml-4">
                              <input 
                                v-model.number="siteAuditFormData.crawlSpeed"
                                type="range"
                                min="1"
                                max="50"
                                step="1"
                                class="w-full h-2 bg-gray-200 rounded-lg appearance-blue cursor-pointer slider-blue"
                              />
                              <!-- Value Display -->
                              <div class="flex items-center justify-start space-x-2 text-sm text-gray-600">
                                <span>Pages per second</span>
                                <span class="font-medium text-gray-900">{{ siteAuditFormData.crawlSpeed }}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Website Search Component (Default View) -->
                <div v-else class="website-search-container">
                  <!-- Search Input -->
                  <div class="search-input-wrapper" :class="{ 'focused': isDropdownOpen }">
                    <input
                      ref="searchInput"
                      v-model="searchValue"
                      @focus="handleInputFocus"
                      @input="handleInputChange"
                      @keydown.enter.prevent="handleEnterKey"
                      @keydown.escape="closeDropdown"
                      type="text"
                      placeholder="Select a site or add a new one"
                      class="search-input"
                    />
                    
                    <!-- Dropdown -->
                    <div 
                      v-if="isDropdownOpen" 
                      ref="dropdown"
                      class="search-dropdown"
                    >
                      <!-- Add New Website Option -->
                      <div 
                        v-if="showAddOption"
                        @click="openSiteAuditView"
                        class="dropdown-item add-item"
                      >
                        <div class="add-icon">
                          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                          </svg>
                        </div>
                        <div class="add-content">
                          <div class="heading">+ Click here to add "{{ searchValue }}"</div>
                          <div class="description">or continue typing to search for an existing Site Audit</div>
                        </div>
                      </div>

                      <!-- Existing Sites -->
                      <div v-if="filteredSites.length > 0" class="sites-section">
                        <div 
                          v-for="site in filteredSites" 
                          :key="site.id"
                          @click="selectSiteFromDropdown(site)"
                          class="dropdown-item site-item"
                          :class="{ 
                            'selected': selectedSiteId === site.id,
                            'disabled': site.isActive 
                          }"
                        >
                          <div class="site-info">
                            <div class="site-name-wrapper">
                              <div class="site-name" :class="{ 'disabled-text': site.isActive }">{{ site.name }}</div>
                              <!-- Active Status Checkbox -->
                              <div v-if="site.isActive" class="active-status-checkbox">
                                <div class="checkbox-container">
                                  <svg class="checkbox-tick" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20,6 9,17 4,12"></polyline>
                                  </svg>
                                </div>
                              </div>
                            </div>
                            <div class="site-url">
                              <a :href="site.url" target="_blank" class="url-link" @click.stop>
                                {{ site.urlLabel }}
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="m7 17 10-10"></path>
                                  <path d="M17 7H7v10"></path>
                                </svg>
                              </a>
                            </div>
                          </div>
                          <div v-if="selectedSiteId === site.id && !site.isActive" class="check-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <polyline points="20,6 9,17 4,12"></polyline>
                            </svg>
                          </div>
                        </div>
                      </div>

                      <!-- No Results -->
                      <div v-if="searchValue && filteredSites.length === 0 && !showAddOption" class="no-results">
                        <div class="no-results-text">No sites found matching "{{ searchValue }}"</div>
                        <div class="no-results-suggestion">Try a different search term or add a new site</div>
                      </div>
                    </div>
                  </div>

                  <!-- Selected Site Display -->
                  <div v-if="selectedSite" class="selected-site-display">
                    <div class="selected-site-card">
                      <div class="success-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <polyline points="20,6 9,17 4,12"></polyline>
                        </svg>
                      </div>
                      <div class="selected-site-info">
                        <span class="selected-label">Selected:</span>
                        <span class="selected-name">{{ selectedSite.name }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Sites List -->
                  <div class="sites-list">
                    <!-- Loading State -->
                    <div v-if="isLoadingSites" class="loading-sites">
                      <div class="flex items-center justify-center py-8">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                        <span class="ml-3 text-gray-600">Loading websites...</span>
                      </div>
                    </div>
                    
                    <!-- Error State -->
                    <div v-else-if="sitesLoadError" class="error-sites">
                      <div class="flex flex-col items-center justify-center py-8">
                        <svg class="w-12 h-12 text-red-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-red-600 text-center mb-4">{{ sitesLoadError }}</p>
                        <button 
                          @click="fetchWebsites"
                          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                        >
                          Retry
                        </button>
                      </div>
                    </div>
                    
                    <!-- Empty State -->
                    <div v-else-if="sites.length === 0" class="empty-sites">
                      <div class="flex flex-col items-center justify-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9" />
                        </svg>
                        <p class="text-gray-500 text-center">No websites found</p>
                        <p class="text-gray-400 text-sm text-center mt-2">Add a new website using the search above</p>
                      </div>
                    </div>
                    
                    <!-- Sites List WITH Load More -->
                    <div v-else class="sites-list-container">
                      <!-- Sites Counter for Main List -->
                      <div v-if="sites.length > sitesPerPage" class="sites-counter-main">
                        <span class="text-sm text-gray-500">
                          Showing {{ shownMainSitesCount }} of {{ sites.length }} websites
                        </span>
                      </div>
                      
                      <!-- Scrollable Sites Container -->
                      <div class="main-sites-scroll-container">
                        <div 
                          v-for="site in paginatedMainSites" 
                          :key="site.id"
                          class="site-radio-item"
                          :class="{ 
                            'selected': selectedSiteId === site.id,
                            'disabled': site.isActive 
                          }"
                          @click="selectSite(site)"
                        >
                          <div class="radio-wrapper">
                            <div class="custom-radio-container">
                              <input 
                                type="radio" 
                                :id="`site-${site.id}`"
                                :value="site.id"
                                v-model="selectedSiteId"
                                :disabled="site.isActive"
                                class="site-radio hidden"
                              />
                              <label :for="`site-${site.id}`" class="custom-radio-label">
                                <!-- Custom radio button with tick for active sites -->
                                <div class="custom-radio" :class="{ 
                                  'selected': selectedSiteId === site.id,
                                  'active-site': site.isActive,
                                  'disabled': site.isActive
                                }">
                                  <!-- Show tick for active websites -->
                                  <svg v-if="site.isActive" class="active-tick" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20,6 9,17 4,12"></polyline>
                                  </svg>
                                  <!-- Show dot for selected radio -->
                                  <div v-else-if="selectedSiteId === site.id" class="radio-dot"></div>
                                </div>
                              </label>
                            </div>
                            <div class="site-info-container">
                              <div class="site-name-wrapper">
                                <span class="site-label" :class="{ 'disabled-text': site.isActive }">{{ site.name }}</span>
                              </div>
                            </div>
                          </div>
                          <div class="site-link">
                            <a :href="site.url" target="_blank" class="url-link" @click.stop>
                              {{ site.urlLabel }}
                            </a>
                          </div>
                        </div>
                      </div>
                      
                      <!-- Load More Button for Main Sites -->
                      <div v-if="hasMoreMainSites" class="load-more-container-main">
                        <button 
                          @click="loadMoreMainSites"
                          class="load-more-btn-main"
                          :disabled="isLoadingSites"
                        >
                          <span v-if="!isLoadingSites">Load More Websites</span>
                          <span v-else class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Loading...
                          </span>
                        </button>
                      </div>
                      
                      <!-- End of Results Indicator for Main Sites -->
                      <div v-if="!hasMoreMainSites && shownMainSitesCount > sitesPerPage" class="end-of-results-main">
                        <span class="text-sm text-gray-500">
                          All websites loaded ({{ sites.length }} total)
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

              </div>

              <!-- Team Members Tab -->
              <div v-show="currentTab === 1" class="space-y-4">

                <!-- GSC Property Selection -->
                <div class="form-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">GSC Property</label>
                  </div>
                  <div class="form-group-inner-right">
                    <CustomDropdown :triggerText="selectedProperty || 'Select a property'" @open="onPropertyDropdownOpen" @close="onPropertyDropdownClose">
                      <template #content="{ close }">
                        <div class="bg-white w-91 rounded-lg shadow-lg border border-gray-200 min-w-91">
                          <div class="m-2.5">
                            <div class="text-sm text-gray-900 leading-6">
                              Activate your imported GSC Sites
                            </div>
                            <button 
                              @click="activateGSCSites" 
                              class="mt-2.5 ml-0 text-blue-500 border border-gray-200 bg-white rounded-md px-4 py-1 text-sm h-8 leading-6 cursor-pointer transition-all duration-200 inline-flex items-center hover:text-blue-400 hover:border-blue-400 focus:text-blue-400 focus:border-blue-400 focus:shadow-blue focus:outline-none"
                            >
                              <span class="font-normal">+ Activate GSC Sites</span>
                            </button>
                          </div>
                        </div>
                      </template>
                    </CustomDropdown>
                  </div>
                </div>

                <!-- Google Business Profile -->
                <div class="form-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">Google Business</label>
                  </div>
                  <div class="form-group-inner-right">
                    <CustomDropdown :triggerText="selectedBusinessCount > 0 ? `${selectedBusinessCount} Selected` : 'Select business profiles'">
                      <template #trigger="{ isOpen }">
                        <button type="button"
                          class="flex items-center justify-between w-full px-4 py-2 text-left bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }">
                          <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center">
                              <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                              </svg>
                            </div>
                            <span>{{ selectedBusinessCount > 0 ? `${selectedBusinessCount} Selected` : 'Select business profiles' }}</span>
                          </div>
                          <svg class="w-5 h-5 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                          </svg>
                        </button>
                      </template>
                      <template #content="{ close }">
                        <div class="bg-white w-min-91 rounded-lg shadow-lg border border-gray-200">
                          <!-- Empty State or Business List -->
                          <div v-if="businesses.length === 0" class="m-2.5">
                            <div class="text-sm text-gray-900 leading-6">
                              No Google Businesses Found.
                            </div>
                            <button 
                              @click="connectGBPProfile" 
                              class="mt-2.5 ml-0 text-blue-500 border border-gray-200 bg-white rounded-md px-4 py-1 text-sm h-8 leading-6 cursor-pointer transition-all duration-200 inline-flex items-center hover:text-blue-400 hover:border-blue-400 focus:text-blue-400 focus:border-blue-400 focus:shadow-blue focus:outline-none"
                            >
                              <span class="font-normal">+ Connect GBP profile</span>
                            </button>
                          </div>
                          <!-- Business List -->
                          <div v-else class="p-2">
                            <div v-for="business in businesses" :key="business.id" @click="toggleBusiness(business)"
                              class="flex items-center px-3 py-2 hover:bg-gray-50 cursor-pointer rounded-md">
                              <input type="checkbox" :checked="selectedBusinesses.includes(business.id)"
                                class="mr-3 form-checkbox h-4 w-4 text-blue-600" @click.stop />
                              <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ business.name }}</div>
                                <div class="text-sm text-gray-500">{{ business.location }}</div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </template>
                    </CustomDropdown>
                  </div>
                </div>

                <!-- Business Description -->
                <div class="form-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">Business Description</label>
                  </div>
                  <div class="form-group-inner-right">
                    <textarea v-model="formData.businessDescription" rows="4" class="form-textarea"
                      placeholder="Provide a company description for AI to write better tailored content and give better recommendations"></textarea>
                  </div>
                </div>

                <!-- Language Selection -->
                <div class="form-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">Language</label>
                  </div>
                  <div class="form-group-inner-right">
                  <CustomDropdown :triggerText="selectedLanguage || 'Automatic Detection'">
                    <template #content="{ close }">
                      <div class="max-h-48 overflow-y-auto">
                        <div v-for="language in languages" :key="language.code" @click="selectLanguage(language, close)"
                          class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                          <span class="text-2xl mr-3">{{ language.flag }}</span>
                          <span class="font-medium text-gray-900">{{ language.name }}</span>
                          <span v-if="language.code === 'auto'" class="ml-auto text-sm text-blue-600">Recommended</span>
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                  </div>
                </div>

                <!-- AI Model Selection -->
                <div class="form-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">AI Model</label>
                  </div>
                  <div class="form-group-inner-right">
                  <CustomDropdown :triggerText="selectedModel || 'OpenAI (GPT)'">
                    <template #content="{ close }">
                      <div v-for="model in aiModels" :key="model.id" @click="selectModel(model, close)"
                        class="flex items-center px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center space-x-3">
                          <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="model.bgColor">
                            <svg class="w-5 h-5" :class="model.iconColor" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd"
                                d="M9 4a1 1 0 012 0v5a1 1 0 01-.293.707l-4 4a1 1 0 01-1.414-1.414L8.586 9H4a1 1 0 010-2h4.586L5.293 3.707a1 1 0 011.414-1.414l4 4A1 1 0 019 4zm7 0a1 1 0 012 0v5a1 1 0 01-.293.707l-4 4a1 1 0 01-1.414-1.414L15.586 9H11a1 1 0 010-2h4.586l-3.293-3.293a1 1 0 011.414-1.414l4 4A1 1 0 0116 4z"
                                clip-rule="evenodd" />
                            </svg>
                          </div>
                          <div>
                            <div class="font-medium text-gray-900">{{ model.name }}</div>
                            <div class="text-sm text-gray-500">{{ model.description }}</div>
                          </div>
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                  </div>
                </div>

                <!-- knowledge graph -->
                <div class="knowledge-group form-group-row">
                  <div class="form-group-inner-left">
                    <label class="form-label">Knowledge Graph</label>
                  </div>
                  <div class="form-group-inner-right">
                    <div class="knowledge-graph-container">
                      
                      <!-- Knowledge Graph Tabs -->
                      <div class="knowledge-graph-tabs px-4">
                        <div class="flex flex-1" v-for="(tab, index) in knowledgeTabs" :key="tab.id">
                          <button 
                            @click="knowledgeActiveTab = tab.id"
                            :class="[
                              'py-2 text-sm font-medium focus:outline-none',
                              knowledgeActiveTab === tab.id 
                                ? 'text-blue-600' 
                                : 'text-gray-500 hover:text-gray-700'
                            ]"
                          >
                            {{ tab.name }}
                          </button>
                        </div>
                      </div>

                      <!-- border row -->
                      <div class="knowledge-graph-border">
                        <!-- active border -->
                        <span class="knowledge-graph-active-border" :style="{ left: (knowledgeActiveTab * 33.33) + '%' }"></span>
                      </div>

                      <!-- Business Info Tab Content -->
                      <div v-show="knowledgeActiveTab === 0" class="knowledge-tab-content">
                        
                        <!-- Business Language -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Business Language</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <CustomDropdown :triggerText="knowledgeData.businessLanguage || 'Business Language'">
                              <template #content="{ close }">
                                <div class="max-h-48 overflow-y-auto">
                                  <div 
                                    v-for="language in languages" 
                                    :key="language.code"
                                    @click="selectKnowledgeLanguage(language, close)"
                                    class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                                  >
                                    <span class="text-md mr-3">{{ language.flag }}</span>
                                    <span class="text-md font-medium text-gray-900">{{ language.name }}</span>
                                  </div>
                                </div>
                              </template>
                            </CustomDropdown>
                          </div>
                        </div>

                        <!-- Business Name -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Business Name</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.businessName"
                              type="text" 
                              class="form-input" 
                              placeholder="Business Name"
                            />
                          </div>
                        </div>

                        <!-- Description -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Description</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <textarea
                              v-model="knowledgeData.description"
                              rows="3"
                              class="form-textarea resize-none"
                              placeholder="Description"
                            ></textarea>
                          </div>
                        </div>

                        <!-- VAT ID -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">VAT ID</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.vatId"
                              type="text" 
                              class="form-input" 
                              placeholder="VAT ID"
                            />
                          </div>
                        </div>

                        <!-- TAX ID -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">TAX ID</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.taxId"
                              type="text" 
                              class="form-input" 
                              placeholder="TAX ID"
                            />
                          </div>
                        </div>

                        <!-- Number of Employees -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Number of Employees</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.numberOfEmployees"
                              type="text" 
                              class="form-input" 
                              placeholder="Number of Employees"
                            />
                          </div>
                        </div>

                        <!-- ISO 6523 Code -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">ISO 6523 Code</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.iso6523Code"
                              type="text" 
                              class="form-input" 
                              placeholder="ISO 6523 Code"
                            />
                          </div>
                        </div>

                      </div>

                      <!-- Social Profiles Tab Content -->
                      <div v-show="knowledgeActiveTab === 1" class="knowledge-tab-content">
                        
                        <!-- Website URL -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Website URL</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.websiteUrl"
                              type="url" 
                              class="form-input" 
                              placeholder="https://example.com"
                            />
                          </div>
                        </div>

                        <!-- Facebook -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Facebook</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.facebook"
                              type="url" 
                              class="form-input" 
                              placeholder="https://facebook.com/yourpage"
                            />
                          </div>
                        </div>

                        <!-- Twitter -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Twitter</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.twitter"
                              type="url" 
                              class="form-input" 
                              placeholder="https://twitter.com/youraccount"
                            />
                          </div>
                        </div>

                        <!-- LinkedIn -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">LinkedIn</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.linkedin"
                              type="url" 
                              class="form-input" 
                              placeholder="https://linkedin.com/company/yourcompany"
                            />
                          </div>
                        </div>

                        <!-- Instagram -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Instagram</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.instagram"
                              type="url" 
                              class="form-input" 
                              placeholder="https://instagram.com/youraccount"
                            />
                          </div>
                        </div>

                        <!-- YouTube -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">YouTube</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.youtube"
                              type="url" 
                              class="form-input" 
                              placeholder="https://youtube.com/c/yourchannel"
                            />
                          </div>
                        </div>

                      </div>

                      <!-- Authorship Tab Content -->
                      <div v-show="knowledgeActiveTab === 2" class="knowledge-tab-content">
                        
                        <!-- Author Name -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Authorship First Name</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.authorshipFirstName"
                              type="text" 
                              class="form-input" 
                              placeholder="Authorship First Name"
                            />
                          </div>
                        </div>

                        <!-- Author Last Name -->
                        <div class="knowledge-field-row">
                          <div class="knowledge-field-row-left">
                            <label class="knowledge-field-label">Authorship Last Name</label>
                          </div>
                          <div class="knowledge-field-row-right">
                            <input 
                              v-model="knowledgeData.authorshipLastName"
                              type="text" 
                              class="form-input" 
                              placeholder="Authorship Last Name"
                            />
                          </div>
                        </div>

                      </div>

                    </div>
                  </div>
                </div>

              </div>

              <!-- Install MY AIO Pixel Tab -->
              <div v-show="currentTab === 2" class="space-y-6">
           

                <!-- Widget Status Section (only shown after checking) -->
                <div v-if="widgetStatus" class="widget-status-section mb-6">
                  <!-- Widget Installed Status -->
                  <div v-if="widgetStatus.status === 'active'" class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                      <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                      <div>
                        <h4 class="text-green-800 font-medium">✅ MY AIO SEO Pixel Installed Successfully!</h4>
                        <p class="text-green-700 text-sm mt-1">Your website is properly connected and tracking.</p>
                      </div>
                    </div>
                  </div>

                  <!-- Widget Not Installed Status -->
                  <!-- <div v-else class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <div>
                          <h4 class="text-red-800 font-medium">❌ MY AIO SEO Pixel not Installed.</h4>
                          <p class="text-red-700 text-sm mt-1">
                            Status: {{ widgetStatus.status }}
                            <span v-if="widgetStatus.status === 'Deactive'"> - Please follow the installation instructions below.</span>
                            <span v-else-if="widgetStatus.error"> - {{ widgetStatus.message }}</span>
                          </p>
                        </div>
                      </div>
                      <a 
                        href="#" 
                        @click.prevent="checkWidgetStatus"
                        :disabled="isCheckingStatus"
                        class="text-blue-600 hover:text-blue-800 underline font-medium text-sm ml-4 whitespace-nowrap"
                        :class="{ 'opacity-50 cursor-not-allowed': isCheckingStatus }"
                      >
                        {{ isCheckingStatus ? 'Checking...' : 'Check again' }}
                      </a>
                    </div>
                  </div> -->
                </div>

                <!-- Installation Instructions -->
                <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                  <div class="space-y-2">
                    <p class="text-gray-700">
                      Install our WordPress plugin at: 
                      <a href="https://wordpress.org/plugins/metasync/" 
                         target="_blank" 
                         class="text-blue-600 hover:text-blue-800 underline">
                        https://wordpress.org/plugins/metasync/
                      </a>
                    </p>
                  </div>

                  <div class="space-y-3">
                    <p class="text-gray-700 font-medium">After installing our plugin, at wordpress follow these steps:</p>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600 ml-4">
                      <li>Click the logo in the left-hand menu.</li>
                      <li>Navigate to <strong>General Settings</strong>.</li>
                      <li>Check the <strong>Enable MY AIO</strong> option.</li>
                      <li>
                        Paste the MY AIO UUID: 
                        <code class="bg-gray-200 px-2 py-1 rounded text-sm font-mono">
                          {{ getCurrentWebsiteId() || 'Loading...' }}
                        </code>
                        <span v-if="!getCurrentWebsiteId()" class="text-orange-600 text-sm ml-2">
                          ⚠️ Website ID not found - please go back and complete previous steps
                        </span>
                      </li>
                    </ol>
                  </div>

                  <!-- Action Buttons -->
                  <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <button 
                      @click="copyWebsiteUUID" 
                      :disabled="!getCurrentWebsiteId()"
                      :class="[
                        'px-6 py-2 rounded-lg font-medium transition-colors',
                        getCurrentWebsiteId() 
                          ? 'bg-gray-900 text-white hover:bg-gray-800' 
                          : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                      ]"
                    >
                      {{ getCurrentWebsiteId() ? 'Copy Website UUID' : 'UUID Not Available' }}
                    </button>
                    <a href="mailto:developer@example.com" 
                       class="text-blue-600 hover:text-blue-800 px-6 py-2  hover:border-blue-800 border-transparent border-b-2 transition-colors text-center font-medium">
                      📧 Email my developer
                    </a>
                  </div>
                </div>

                <!-- Widget Status Check -->
                <div class="text-start flex  pt-4">
                  <p class="text-gray-600 mb-3">
                    Already embed the widget? 
                  </p>
                  <a 
                    href="#" 
                    @click.prevent="checkWidgetStatus" 
                    :disabled="isCheckingStatus"
                    class="text-blue-600 hover:text-blue-800 underline font-medium"
                    :class="{ 'opacity-50 cursor-not-allowed': isCheckingStatus }"
                  >
                    {{ isCheckingStatus ? 'Checking widget status...' : 'Check widget status' }}
                  </a>
                </div>
              </div>
            </div>

            <!-- Footer Actions -->
            <div class="modal-footer mt-6 flex justify-between">
              <div class="flex space-x-2 justify-end w-full mt-10">
                <Button buttonText="Cancel" :isLoading="false" loadingText="Creating..." size="sm" buttonClass="!w-full"
                  @click="closeModal" variant="secondary" />
                <Button 
                  :buttonText="getButtonText()" 
                  show-icon="true" 
                  :isLoading="getButtonLoadingState()" 
                  :loadingText="getButtonLoadingText()" 
                  size="sm"
                  variant="primary" 
                  buttonClass="!w-full" 
                  :disabled="!canContinue"
                  v-if="currentTab < tabs.length - 1" 
                  @click="handleContinue" 
                />
                <Button buttonText="Create Project" show-icon="true" :isLoading="false" loadingText="Creating..." size="sm"
                  buttonClass="!w-full btn-success" v-else @click="handleSubmit" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Button from './Button.vue'
import CustomDropdown from './CustomDropdown.vue'
import { useAuthStore } from '../../store/auth'
import { useNotificationStore } from '../../store/notification.js'
import axios from 'axios'

export default {
  name: 'CreateProjectModal',
  components: {
    Button,
    CustomDropdown
  },
  props: {
    allAvailableSites: {
      type: Array,
      default: () => []
    },
    continueInstallation: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      currentTab: 0,
      selectedSiteId: null,
      selectedSite: null,
      
      // Loading states
      isLoadingSites: false,
      sitesLoadError: null,
      isSavingWebsite: false,
      isSavingConfiguration: false,
      
      // Widget Status states
      widgetStatus: null,
      isCheckingStatus: false,
      
      // Error states for form validation
      siteAuditFormErrors: {
        domainUrl: null
      },
      
      // Store the website ID from step 0
      selectedWebsiteId: null,
      
      // Debug flag for Step 2
      showDebugInfo: false,
      
      // Website Search Data
      searchValue: '',
      isDropdownOpen: false,
      
      // Pagination properties
      sitesPerPage: 10,
      currentMainSitesPage: 1,
      
      // Site Audit View
      showSiteAuditView: false,
      siteAuditFormData: {
        domainUrl: '',
        pagesToCrawl: 1000,
        crawlFrequency: 'Weekly',
        jsRendering: false,
        showMore: false,
        userAgent: 'desktop',
        includeSubdomains: false,
        crawlSpeed: 5
      },
      crawlFrequencies: [
        'Daily',
        'Weekly', 
        'Monthly',
        'Quarterly'
      ],

      // ENHANCED Installation status tracking
      installationStatus: {
        step0Completed: false,
        step1Completed: false,
        step2Completed: false,
        currentStep: 0
      },
      
      tabs: [
        {
          name: 'Select a website',
          icon: 'information'
        },
        {
          name: 'Setting up',
          icon: 'information'
        },
        {
          name: 'Install MY AIO Pixel',
          icon: 'information'
        }
      ],
      sites: [],
      knowledgeTabs: [
        {
          id: 0,
          name: 'Business Info'
        },
        {
          id: 1,
          name: 'Social Profiles'
        },
        {
          id: 2,
          name: 'Authorship'
        }
      ],
      formData: {
        name: '',
        description: '',
        startDate: '',
        teamMembers: [{ email: '' }],
        visibility: 'private',
        category: 'development',
        notifications: true,
        businessDescription: ''
      },
      // Dropdown selections
      selectedProperty: null,
      selectedBusinesses: [],
      selectedModel: 'OpenAI (GPT)',
      selectedLanguage: 'Automatic Detection',
      // Dropdown options
      properties: [
        {
          id: 1,
          name: 'allcitycloset.com',
          url: 'https://allcitycloset.com'
        },
        {
          id: 2,
          name: 'hydra-blade.com',
          url: 'https://hydra-blade.com'
        },
        {
          id: 3,
          name: 'travelingtarts.com',
          url: 'https://travelingtarts.com'
        },
        {
          id: 4,
          name: 'blackstone71.com',
          url: 'https://blackstone71.com'
        }
      ],
      businesses: [],
      aiModels: [
        {
          id: 1,
          name: 'OpenAI (GPT)',
          description: 'Advanced language model',
          bgColor: 'bg-green-100',
          iconColor: 'text-green-600'
        },
        {
          id: 2,
          name: 'Claude (Anthropic)',
          description: 'Constitutional AI assistant',
          bgColor: 'bg-purple-100',
          iconColor: 'text-purple-600'
        },
        {
          id: 3,
          name: 'Gemini (Google)',
          description: 'Multimodal AI model',
          bgColor: 'bg-blue-100',
          iconColor: 'text-blue-600'
        }
      ],
      languages: [
        {
          code: 'auto',
          name: 'Automatic Detection',
          flag: '🌐'
        },
        {
          code: 'en',
          name: 'English',
          flag: '🇺🇸'
        },
        {
          code: 'es',
          name: 'Spanish',
          flag: '🇪🇸'
        },
        {
          code: 'fr',
          name: 'French',
          flag: '🇫🇷'
        },
        {
          code: 'de',
          name: 'German',
          flag: '🇩🇪'
        },
        {
          code: 'it',
          name: 'Italian',
          flag: '🇮🇹'
        },
        {
          code: 'pt',
          name: 'Portuguese',
          flag: '🇵🇹'
        },
        {
          code: 'zh',
          name: 'Chinese',
          flag: '🇨🇳'
        },
        {
          code: 'ja',
          name: 'Japanese',
          flag: '🇯🇵'
        },
        {
          code: 'ar',
          name: 'Arabic',
          flag: '🇸🇦'
        }
      ],
      // Knowledge Graph
      knowledgeActiveTab: 0,
      knowledgeData: {
        // Business Info
        businessLanguage: null,
        businessName: '',
        description: '',
        vatId: '',
        taxId: '',
        numberOfEmployees: '',
        iso6523Code: '',
        // Social Profiles
        websiteUrl: '',
        facebook: '',
        twitter: '',
        linkedin: '',
        instagram: '',
        youtube: '',
        // Authorship
        authorshipFirstName: '',
        authorshipLastName: '',
        authorBio: '',
        authorEmail: '',
        authorUrl: '',
        authorImageUrl: '',
        authorTwitter: ''
      }
    }
  },

  computed: {
    selectedBusinessCount() {
      return this.selectedBusinesses.length
    },
    hasSelectedSite() {
      return this.selectedSite !== null
    },

    canContinue() {
      if (this.currentTab === 0 && this.showSiteAuditView) {
        const url = this.siteAuditFormData.domainUrl.trim();
        const isValidUrl = url.length > 0 && this.isValidUrl(url);
        return isValidUrl && !this.isSavingWebsite;
      } else if (this.currentTab === 1) {
        return !this.isSavingConfiguration;
      }
      return true;
    },

    filteredSites() {
      if (!this.searchValue) return this.sites;
      
      return this.sites.filter(site => 
        site.name.toLowerCase().includes(this.searchValue.toLowerCase()) ||
        site.url.toLowerCase().includes(this.searchValue.toLowerCase())
      );
    },
    
    paginatedMainSites() {
      const startIndex = 0;
      const endIndex = this.currentMainSitesPage * this.sitesPerPage;
      return this.sites.slice(startIndex, endIndex);
    },
    
    hasMoreMainSites() {
      return this.sites.length > (this.currentMainSitesPage * this.sitesPerPage);
    },
    
    shownMainSitesCount() {
      return Math.min(this.currentMainSitesPage * this.sitesPerPage, this.sites.length);
    },
    
    showAddOption() {
      return this.searchValue.length > 2 && 
        !this.filteredSites.some(site => 
          site.name.toLowerCase() === this.searchValue.toLowerCase() ||
          site.url.toLowerCase() === this.searchValue.toLowerCase()
        ) &&
        this.isValidUrl(this.searchValue);
    }
  },

  watch: {
    allAvailableSites: {
      handler(newSites) {
        this.syncSitesWithAvailableSites(newSites);
      },
      immediate: true,
      deep: true
    },
    
    selectedSite: {
      handler(newSite) {
        if (newSite && newSite.id && !this.selectedWebsiteId) {
          this.selectedWebsiteId = newSite.id;
          console.log('Auto-set selectedWebsiteId from selectedSite:', this.selectedWebsiteId);
        }
      },
      immediate: true
    },

    continueInstallation: {
      handler(newValue) {
        if (newValue) {
          console.log('🔄 Continuing installation for:', newValue);
          this.resumeInstallation(newValue);
        }
      },
      immediate: true
    }
  },

  methods: {
   resumeInstallation(installationData) {
      
      const targetTab = installationData.nextStep || 0;
      this.currentTab = targetTab;
      const projectId = installationData.websiteId;
      
      if (projectId) {
        this.selectedWebsiteId = projectId;
      }
      
      if (installationData.websiteData) {
        this.selectedSite = {
          ...installationData.websiteData,
          id: projectId,
          projectId: projectId,
          websiteId: installationData.websiteData.websiteId || installationData.websiteData.website_id
        };
        this.selectedSiteId = projectId;        
      }
      
      this.installationStatus = {
        step0Completed: installationData.step0Completed || false,
        step1Completed: installationData.step1Completed || false,
        step2Completed: installationData.step2Completed || false,
        currentStep: targetTab
      };
            
      if (this.currentTab === 0 && !installationData.step0Completed) {
        this.showSiteAuditView = false;
      } else if (this.currentTab === 0 && installationData.step0Completed) {
        if (!installationData.step1Completed) {
          this.currentTab = 1;
        } else if (!installationData.step2Completed) {
          this.currentTab = 2;
        }
      }      
    },
    
    async saveInstallationProgress(step, data = null) {
      const projectId = this.selectedWebsiteId || (this.selectedSite ? this.selectedSite.id : null);
      
      if (!projectId) {
        console.error('❌ Cannot save installation progress - no project ID available');
        return;
      }
      
      const progressData = {
        websiteId: projectId,
        websiteName: this.selectedSite?.name || this.siteAuditFormData.domainUrl,
        websiteDomain: this.selectedSite?.url || this.siteAuditFormData.domainUrl,
        step: step,
        nextStep: step + 1,
        isIncomplete: step < 2,
        completedSteps: {
          step0: step >= 0,
          step1: step >= 1,
          step2: step >= 2
        },
        stepStatus: {
          step0Completed: step >= 0,
          step1Completed: step >= 1, 
          step2Completed: step >= 2
        },
        websiteData: {
          ...this.selectedSite,
          id: projectId,
          projectId: projectId,
          websiteId: this.selectedSite?.websiteId,
          website_id: this.selectedSite?.websiteId
        },
        timestamp: new Date().toISOString(),
        projectMetadata: {
          domain: this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl),
          name: this.selectedSite?.name || this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl),
          favicon: this.selectedSite?.favicon || `https://www.google.com/s2/favicons?domain=${this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl)}&sz=32`,
          status: 'incomplete_installation'
        }
      };
      
      try {
        const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
        savedProgress[projectId] = progressData;
        localStorage.setItem('installationProgress', JSON.stringify(savedProgress));
        console.log('✅ Installation progress saved with website_id:', progressData.websiteData.websiteId);
      } catch (error) {
        console.warn('Could not save installation progress:', error);
      }
    },

    clearInstallationProgress() {
      try {
        const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
        if (this.selectedWebsiteId && savedProgress[this.selectedWebsiteId]) {
          delete savedProgress[this.selectedWebsiteId];
          localStorage.setItem('installationProgress', JSON.stringify(savedProgress));
          console.log('🧹 Installation progress cleared for:', this.selectedWebsiteId);
        }
      } catch (error) {
        console.warn('Could not clear installation progress:', error);
      }
    },

    showNotification(message, type = 'info') {
      const notificationStore = useNotificationStore();
      
      const timeouts = {
        success: 3000,
        error: 5000,
        warning: 4000,
        info: 3000
      };
      
      const timeout = timeouts[type] || 3000;
      
      switch(type) {
        case 'success':
          notificationStore.success(message, timeout);
          break;
        case 'error':
          notificationStore.error(message, timeout);
          break;
        case 'warning':
          notificationStore.warning(message, timeout);
          break;
        case 'info':
        default:
          notificationStore.info(message, timeout);
          break;
      }
      
      console.log(`${type.toUpperCase()}: ${message}`);
    },

    async checkWidgetStatus() {
      const apiWebsiteId = this.getCurrentWebsiteId();
      
      if (!apiWebsiteId) {
        console.error('❌ Cannot check widget status - no API website ID available');
        this.showNotification('❌ Cannot check widget status - no website ID available. Please complete Steps 0 and 1 first.', 'error');
        return;
      }

      try {
        this.isCheckingStatus = true;
        
        console.log('🔍 MANUAL widget status check for API website_id:', apiWebsiteId);
        
        const response = await axios.get('https://testing.myaiostagingwebsites.com/api/projects/status', {
          params: {
            website_id: apiWebsiteId
          },
          headers: this.getApiHeaders()
        });

        const data = response.data;

        this.widgetStatus = {
          status: data.project_status,
          message: data.message || '',
          lastChecked: new Date().toISOString(),
          websiteId: apiWebsiteId
        };

        if (this.widgetStatus.status === 'active') {
          this.showNotification('✅ MY AIO SEO Pixel is installed and working correctly!', 'success');
        } else {
          this.showNotification('❌ MY AIO SEO Pixel is not installed. Please follow the installation instructions.', 'warning');
        }

        console.log('📊 Widget Status Updated (MANUAL CHECK):', this.widgetStatus);

      } catch (error) {
        
        let errorMessage = 'Failed to check widget status';
        
        if (error.response) {
          console.error('Response Status:', error.response.status);
          console.error('Response Data:', error.response.data);
          
          if (error.response.status === 404) {
            errorMessage = `Website with ID ${apiWebsiteId} not found in widget status API`;
          } else if (error.response.status === 401) {
            errorMessage = 'Authentication failed while checking widget status';
          } else if (error.response.data?.message) {
            errorMessage = `Widget status check failed: ${error.response.data.message}`;
          } else {
            errorMessage = `Server error: ${error.response.status} - ${error.response.statusText}`;
          }
        } else if (error.request) {
          console.error('Network Error:', error.request);
          errorMessage = 'Network error: Could not connect to widget status server';
        } else {
          console.error('Request Setup Error:', error.message);
          errorMessage = `Error: ${error.message}`;
        }
        
        this.widgetStatus = {
          status: 'Error',
          message: errorMessage,
          lastChecked: new Date().toISOString(),
          websiteId: apiWebsiteId,
          error: true
        };
        
        this.showNotification(errorMessage, 'error');
        
      } finally {
        this.isCheckingStatus = false;
      }
    },

    getButtonText() {
      if (this.currentTab === 0 && this.showSiteAuditView) {
        return this.isSavingWebsite ? 'Saving...' : 'Continue';
      } else if (this.currentTab === 1) {
        return this.isSavingConfiguration ? 'Saving...' : 'Continue';
      }
      return 'Continue';
    },

    getButtonLoadingState() {
      if (this.currentTab === 0 && this.showSiteAuditView) {
        return this.isSavingWebsite;
      } else if (this.currentTab === 1) {
        return this.isSavingConfiguration;
      }
      return false;
    },

    getButtonLoadingText() {
      if (this.currentTab === 0 && this.showSiteAuditView) {
        return 'Saving website...';
      } else if (this.currentTab === 1) {
        return 'Saving configuration...';
      }
      return 'Loading...';
    },
    
    loadMoreMainSites() {
      this.currentMainSitesPage++;
    },
    
    resetMainPagination() {
      this.currentMainSitesPage = 1;
    },

    async handleContinue() {
      if (this.currentTab === 0 && this.showSiteAuditView) {
        if (!this.validateUrlOnDemand()) {
          return; 
        }
        
        this.isSavingWebsite = true;
        
        try {
          
          const result = await this.addWebsiteToAPI(this.siteAuditFormData.domainUrl);
          
          if (result && result.success) {
         
            this.selectedWebsiteId = result.id; 
            
            if (!this.selectedWebsiteId) {
              console.error('❌ CRITICAL ERROR: Could not get simple website ID from backend');
            }
            
            
            if (this.selectedSite) {
              this.selectedSite.id = this.selectedWebsiteId; 
              this.selectedSiteId = this.selectedWebsiteId;
              this.selectedSite.apiData = result.data || result;
              this.selectedSite.apiWebsiteId = result.apiWebsiteId; 
            }
            
            if (!this.selectedSite) {
              const newSite = {
                id: this.selectedWebsiteId, // Simple ID for Step 1
                name: result.data?.name || result.data?.domain || this.extractDomainName(this.siteAuditFormData.domainUrl),
                url: result.data?.url || this.siteAuditFormData.domainUrl,
                urlLabel: 'Open in MY AIO',
                isActive: result.data?.is_active || result.data?.active || false,
                apiData: result.data || result,
                apiWebsiteId: result.apiWebsiteId // API ID for Step 2
              };
              
              this.selectSite(newSite);
            }

            await this.saveInstallationProgress(0);
            this.installationStatus.step0Completed = true;
            
            this.currentTab++;
            this.showSiteAuditView = false;
            
          } else {
            return;
          }
          
        } catch (error) {
          console.error('❌ STEP 0 ERROR:', error);
          
          if (error.message && !error.message.includes('Backend validation failed')) {
            this.showNotification(`Step 0 Error: ${error.message}`, 'error');
          }
          
          return;
          
        } finally {
          this.isSavingWebsite = false;
        }
        
      } else if (this.currentTab === 0 && !this.showSiteAuditView) {
        if (!this.selectedSite || !this.selectedSite.id) {
          this.showNotification('Please select a website first', 'error');
          return;
        }
        
        this.selectedWebsiteId = this.selectedSite.id;

        await this.saveInstallationProgress(0);
        this.installationStatus.step0Completed = true;

        this.currentTab++;
        
      } else if (this.currentTab === 1) {
        const success = await this.saveConfiguration();
        if (success) {
          await this.saveInstallationProgress(1);
          this.installationStatus.step1Completed = true;
          this.currentTab++;
        }
        
      } else {
        this.currentTab++;
      }
    },

   async handleSubmit() {
    try {
      const submitData = {
        ...this.formData,
        selectedSite: this.selectedSite,
        knowledgeData: this.knowledgeData,
        selectedProperty: this.selectedProperty,
        selectedBusinesses: this.selectedBusinesses,
        selectedModel: this.selectedModel,
        selectedLanguage: this.selectedLanguage
      };

      const websiteId = this.selectedWebsiteId || (this.selectedSite ? this.selectedSite.id : null);
      if (!websiteId) {
        this.showNotification('Website ID not found. Please complete previous steps.', 'error');
        return;
      }

      const projectIdForSeo = this.selectedSite?.apiData?.id || websiteId;

      const response = await axios.post(
        `/api/projects/${projectIdForSeo}/calculate-seo-score`,
        {},
        { headers: this.getApiHeaders() }
      );

      const data = response.data;

      if (!data?.success) {
        const apiMsg = data?.message || 'Cannot calculate SEO score.';
        const apiStatus = data?.status ? ` (status: ${data.status})` : '';
        this.showNotification(`❌ ${apiMsg}${apiStatus}`, 'error');
        return; 
      }

      this.showNotification('Project created and SEO score calculation started!', 'success');
      this.$emit('seoCalculationStarted', { 
        websiteId: projectIdForSeo, 
        projectData: submitData
      });
      await this.saveInstallationProgress(2);
      this.installationStatus.step2Completed = true;
      this.clearInstallationProgress();

      this.$emit('submit', submitData);
      this.$emit('installationComplete', this.selectedSite);

    } catch (error) {
      let apiMsg = 'Failed to calculate SEO score.';
      if (error?.response?.data) {
        const d = error.response.data;
        apiMsg = d.message || d.error || apiMsg;
        if (d.status) apiMsg += ` (status: ${d.status})`;
      } else if (error?.message) {
        apiMsg = error.message;
      }

      this.showNotification(`❌ ${apiMsg}`, 'error');
      console.error('SEO score API error:', {
        url: error?.config?.url,
        status: error?.response?.status,
        data: error?.response?.data
      });
    }
  },


    async saveConfiguration() {
      let projectId = this.selectedWebsiteId || this.selectedSite?.projectId || this.selectedSite?.id;
      
      if (!projectId) {
        console.error('❌ No project ID available for configuration API');
        this.showNotification('Project ID not found. Please complete Step 0 first.', 'error');
        return false;
      }

      try {
        this.isSavingConfiguration = true;
        
        const payload = this.prepareConfigurationPayload(projectId);
        const apiUrl = `/api/projects/${projectId}/configuration`;

        const response = await axios.put(apiUrl, payload, {
          headers: this.getApiHeaders()
        });

        const data = response.data;
        console.log('✅ Configuration saved successfully for Project ID:', projectId);

        if (data.success && data.data && data.data.website_id) {
          console.log('🆔 Storing website_id (UUID) from config response:', data.data.website_id);
          
          if (this.selectedSite) {
            this.selectedSite.websiteId = data.data.website_id;
            this.selectedSite.apiData = {
              ...this.selectedSite.apiData,
              ...data.data
            };
          }
        }

        this.showNotification('Configuration saved successfully!', 'success');
        return true;

      } catch (error) {
        console.error('Configuration API Error:', error);
        this.showNotification('Failed to save configuration', 'error');
        return false;
      } finally {
        this.isSavingConfiguration = false;
      }
    },
    prepareConfigurationPayload(websiteId = null) {
      const finalWebsiteId = websiteId || this.selectedWebsiteId || (this.selectedSite ? this.selectedSite.id : null);
      
      const socialProfiles = [];
      
      if (this.knowledgeData.facebook && this.knowledgeData.facebook.trim()) {
        socialProfiles.push({
          platform: 'facebook',
          url: this.knowledgeData.facebook.trim()
        });
      }
      
      if (this.knowledgeData.twitter && this.knowledgeData.twitter.trim()) {
        socialProfiles.push({
          platform: 'twitter',
          url: this.knowledgeData.twitter.trim()
        });
      }
      
      if (this.knowledgeData.linkedin && this.knowledgeData.linkedin.trim()) {
        socialProfiles.push({
          platform: 'linkedin',
          url: this.knowledgeData.linkedin.trim()
        });
      }
      
      if (this.knowledgeData.instagram && this.knowledgeData.instagram.trim()) {
        socialProfiles.push({
          platform: 'instagram',
          url: this.knowledgeData.instagram.trim()
        });
      }
      
      if (this.knowledgeData.youtube && this.knowledgeData.youtube.trim()) {
        socialProfiles.push({
          platform: 'youtube',
          url: this.knowledgeData.youtube.trim()
        });
      }

      const selectedBusinessProfiles = this.selectedBusinesses.map(businessId => {
        const business = this.businesses.find(b => b.id === businessId);
        return business ? business.name : businessId;
      });

      const businessName = (this.knowledgeData.businessName || '').trim();
      const businessDescription = (this.formData.businessDescription || this.knowledgeData.description || '').trim();
      const businessLanguage = this.knowledgeData.businessLanguage || 'English';
      const vatId = (this.knowledgeData.vatId || '').trim();
      const taxId = (this.knowledgeData.taxId || '').trim();
      const numberOfEmployees = this.knowledgeData.numberOfEmployees ? parseInt(this.knowledgeData.numberOfEmployees) : null;
      const authorshipFirstName = (this.knowledgeData.authorshipFirstName || '').trim();
      const authorshipLastName = (this.knowledgeData.authorshipLastName || '').trim();

      const payload = {
        website_id: finalWebsiteId,
        business_name: businessName,
        business_description: businessDescription,
        business_language: businessLanguage,
        vat_id: vatId || null,
        tax_id: taxId || null,
        employee_count: numberOfEmployees,
        gsc_property: this.selectedProperty || null,
        google_business: selectedBusinessProfiles.length > 0 ? selectedBusinessProfiles : null,
        website_business_description: businessDescription,
        language: this.getLanguageCode(this.selectedLanguage) || 'en',
        ai_model: this.selectedModel || 'OpenAI (GPT)',
        social_profiles: socialProfiles,
        authorship_first_name: authorshipFirstName,
        authorship_last_name: authorshipLastName
      };

      Object.keys(payload).forEach(key => {
        if (payload[key] === null || payload[key] === '' || payload[key] === undefined) {
          delete payload[key];
        }
      });

      return payload;
    },

    getLanguageCode(languageName) {
      if (!languageName) return 'en';
      
      const language = this.languages.find(lang => lang.name === languageName);
      return language ? language.code : 'en';
    },

    validateUrlOnDemand() {
      const url = this.siteAuditFormData.domainUrl.trim();
      
      if (!url) {
        this.siteAuditFormErrors.domainUrl = 'Please enter a website URL';
        return false;
      }
      
      if (!this.isValidUrl(url)) {
        this.siteAuditFormErrors.domainUrl = 'Please enter a valid website URL (e.g., example.com or https://example.com)';
        return false;
      }
      
      this.siteAuditFormErrors.domainUrl = null;
      return true;
    },

    clearFormErrors() {
      this.siteAuditFormErrors = {
        domainUrl: null
      };
    },

    addTeamMember() {
      this.formData.teamMembers.push({ email: '' })
    },
    removeTeamMember(index) {
      this.formData.teamMembers.splice(index, 1)
    },
    
    closeModal() {
      if (this.selectedWebsiteId && this.installationStatus && !this.installationStatus.step2Completed) {
        const incompleteData = {
          websiteId: this.selectedWebsiteId,
          websiteName: this.selectedSite?.name || this.siteAuditFormData.domainUrl,
          websiteDomain: this.selectedSite?.url || this.siteAuditFormData.domainUrl,
          installationStatus: this.installationStatus,
          projectMetadata: {
            domain: this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl),
            name: this.selectedSite?.name || this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl),
            favicon: `https://www.google.com/s2/favicons?domain=${this.extractDomainName(this.selectedSite?.url || this.siteAuditFormData.domainUrl)}&sz=32`,
            status: 'incomplete_installation'
          }
        };
        
        this.$emit('incompleteInstallation', incompleteData);
      }
      
      this.$emit('closeModal');
    },

    syncSitesWithAvailableSites(availableSites) {
      if (!availableSites || availableSites.length === 0) return;
      this.sites = [...availableSites];
      console.log('Synced modal sites:', this.sites);
    },

    selectSite(site) {
      if (site.isActive) {
        this.showNotification('This project is already active and cannot be selected again.', 'warning');
        return;
      }
      
      this.selectedSite = site
      this.selectedSiteId = site.id
      
      this.selectedWebsiteId = site.id;
      
      this.$emit('websiteSelected', site)
      console.log('Site selected in modal:', site)
    },

    // ===== WEBSITE SEARCH METHODS =====
    handleInputFocus() {
      this.isDropdownOpen = true;
    },

    handleInputChange() {
      this.isDropdownOpen = true;
    },

    handleEnterKey() {
      if (this.showAddOption) {
        this.openSiteAuditView();
      } else if (this.filteredSites.length === 1) {
        this.selectSiteFromDropdown(this.filteredSites[0]);
      }
    },

    closeDropdown() {
      this.isDropdownOpen = false;
    },

    selectSiteFromDropdown(site) {
      if (site.isActive) {
        this.showNotification('This project is already active and cannot be selected again.', 'warning');
        this.closeDropdown();
        return;
      }
      
      this.selectSite(site);
      this.searchValue = '';
      this.closeDropdown();
    },

    // ===== SITE AUDIT VIEW METHODS =====
    async openSiteAuditView() {
      this.showSiteAuditView = true;
      this.siteAuditFormData.domainUrl = this.searchValue || '';
      this.closeDropdown();
    },

    // Method to go back to website search
    goBackToWebsiteSearch() {
      this.showSiteAuditView = false;
      this.resetSiteAuditForm();
    },

    closeSiteAuditView() {
      this.showSiteAuditView = false;
      this.resetSiteAuditForm();
    },

    resetSiteAuditForm() {
      this.siteAuditFormData = {
        domainUrl: '',
        pagesToCrawl: 1000,
        crawlFrequency: 'Weekly',
        jsRendering: false,
        showMore: false,
        userAgent: 'desktop',
        includeSubdomains: false,
        crawlSpeed: 5
      };
      
      // Clear validation errors
      this.clearFormErrors();
    },

    // Enable JS rendering toggle to work properly
    toggleJsRendering() {
      this.siteAuditFormData.jsRendering = !this.siteAuditFormData.jsRendering;
    },

    toggleShowMore() {
      this.siteAuditFormData.showMore = !this.siteAuditFormData.showMore;
    },

    // ===== AUTHENTICATION METHODS =====
    getAuthToken() {
      // Try to get from Pinia store first (most reliable)
      try {
        const authStore = useAuthStore();
        if (authStore.token && authStore.isAuthenticated) {
          return authStore.token;
        }
      } catch (error) {
        console.warn('Could not access auth store:', error);
      }
      
      // Fallback to localStorage (your auth system stores it there)
      return localStorage.getItem('token');
    },

    // Get API headers with authentication using your auth system
    getApiHeaders() {
      const token = this.getAuthToken();
      const headers = {
        'Content-Type': 'application/json',
      };
      
      // DEBUG: Log token status
      console.log('🔍 Auth Debug:', {
        hasToken: !!token,
        tokenLength: token ? token.length : 0,
        tokenPreview: token ? `${token.substring(0, 20)}...` : 'NO TOKEN',
        isAuthenticated: this.isUserAuthenticated()
      });
      
      if (token) {
        // Your auth system uses Bearer token format
        headers['Authorization'] = `Bearer ${token}`;
        console.log('✅ Authorization header added:', `Bearer ${token.substring(0, 20)}...`);
      } else {
        console.warn('❌ No authentication token found - API call will fail');
      }
      
      console.log('📤 Full headers being sent:', headers);
      return headers;
    },

    // Check if user is authenticated using your auth store
    isUserAuthenticated() {
      try {
        const authStore = useAuthStore();
        return authStore.isAuthenticated;
      } catch (error) {
        console.warn('Could not check authentication status:', error);
        return !!localStorage.getItem('token');
      }
    },

    // ===== API METHODS =====
    async fetchWebsites() {
      try {
        this.isLoadingSites = true;
        this.sitesLoadError = null;
        
        console.log('Fetching websites from API...');
        
        // Check if we have a valid authenticated session
        if (!this.isUserAuthenticated()) {
          throw new Error('User is not authenticated. Please log in.');
        }
        
        // Use the correct API endpoint for fetching all websites
        const response = await axios.get('/api/projects/all', {
          headers: this.getApiHeaders()
        });

        const data = response.data;
        console.log('Raw API response:', data);
        
        // Handle different response formats
        let websitesArray = [];
        if (Array.isArray(data)) {
          websitesArray = data;
        } else if (data.data && Array.isArray(data.data)) {
          websitesArray = data.data;
        } else if (data.projects && Array.isArray(data.projects)) {
          websitesArray = data.projects;
        } else {
          console.warn('Unexpected API response format:', data);
          websitesArray = [];
        }
        
        console.log('Websites array:', websitesArray);
        
        this.sites = websitesArray.map((website, index) => {
          const isActive = website.project_status === 'active';
            
          return {
            id: website.id || website.website_id || website.project_id,
            name: website.name || website.domain || this.extractDomainName(website.url),
            url: website.url || `https://${website.domain}`,
            urlLabel: 'Open in MY AIO',
            isActive: isActive,
            apiData: website,
            apiWebsiteId: website.id || website.website_id || website.project_id
          };
        });
        
        console.log('Transformed sites:', this.sites);
        
        this.resetMainPagination();
        
        this.$forceUpdate();
        
      } catch (error) {
        console.error('Error fetching websites:', error);
        
        let errorMessage = 'Failed to load websites';
        
        if (error.response) {
          console.error('Response error:', error.response.data);
          errorMessage = `Server error: ${error.response.status} - ${error.response.data?.message || error.response.statusText}`;
        } else if (error.request) {
          console.error('Request error:', error.request);
          errorMessage = 'Network error: Could not connect to server';
        } else {
          console.error('Setup error:', error.message);
          errorMessage = `Error: ${error.message}`;
        }
        
        this.sitesLoadError = errorMessage;
        this.showNotification(errorMessage, 'error');
        
        this.sites = [];
        
      } finally {
        this.isLoadingSites = false;
      }
    },

    async addWebsiteToAPI(url) {
      try {
        const normalizedUrl = this.normalizeUrl(url);
        
        console.log('=== BACKEND VALIDATION REQUEST ===');
        console.log('Normalized URL:', normalizedUrl);
        
        // Prepare payload
        const payload = {
          url: normalizedUrl,
          project_type: "wordpress plugin",
          crawl_settings: {
            pages_to_crawl: parseInt(this.siteAuditFormData.pagesToCrawl) || 100,
            crawl_frequency: this.mapCrawlFrequency(this.siteAuditFormData.crawlFrequency),
            js_rendering: Boolean(this.siteAuditFormData.jsRendering),
            user_agent: this.mapUserAgent(this.siteAuditFormData.userAgent),
            crawl_criteria: Boolean(this.siteAuditFormData.includeSubdomains),
            crawl_speed: Math.min(parseInt(this.siteAuditFormData.crawlSpeed) || 5, 10),
            url_exclusions: []
          }
        };

        console.log('🚀 Sending to backend:', JSON.stringify(payload, null, 2));

        // Make API call - backend will validate domain existence
        const response = await axios.post('/api/projects', payload, {
          headers: this.getApiHeaders()
        });

        const data = response.data;
        console.log('✅ BACKEND VALIDATION PASSED - Website created successfully');
        console.log('Backend Response:', data);

        // FIXED: Extract the correct IDs from response
        const websiteId = data.website_id; // UUID for Step 2 display
        const projectId = data.project_id; // Project ID (numeric) for configuration API

        if (!projectId) {
          throw new Error('Backend did not return a project_id');
        }

        console.log('🆔 Extracted IDs:');
        console.log('  - Project ID (for config API):', projectId);
        console.log('  - Website ID (UUID for Step 2):', websiteId);

        // Create site object with proper IDs
        const newSite = {
          id: projectId, // Use project_id as the main ID for configuration
          projectId: projectId, // Store project_id explicitly
          websiteId: websiteId, // Store website_id (UUID) for Step 2 display
          name: data.name || data.domain || this.extractDomainName(normalizedUrl),
          url: data.url || normalizedUrl,
          urlLabel: 'Open in MY AIO',
          isActive: data.project_status === 'active',
          apiData: data
        };

        this.sites.push(newSite);
        this.selectSite(newSite);
        this.searchValue = '';
        this.$emit('siteAdded', newSite);

        return { 
          success: true, 
          data, 
          id: projectId, // Return project_id as main ID for configuration
          projectId: projectId,
          websiteId: websiteId
        };

      } catch (error) {
        console.error('=== BACKEND VALIDATION FAILED ===');
        console.error('Full Error:', error);

        let errorMessage = 'Backend validation failed';
        let isValidationError = false;

        if (error.response) {
          const status = error.response.status;
          const responseData = error.response.data;
          
          console.error('Response Status:', status);
          console.error('Response Data:', responseData);

          if (status === 422) {
            isValidationError = true;
            console.error('🚨 422 VALIDATION ERROR - Domain validation failed');
            
            if (responseData.message) {
              errorMessage = responseData.message;
              console.error('Backend Message:', responseData.message);
            }
            
            if (responseData.errors) {
              console.error('Backend Validation Errors:', responseData.errors);
              
              if (responseData.errors.url) {
                const urlErrors = Array.isArray(responseData.errors.url) 
                  ? responseData.errors.url 
                  : [responseData.errors.url];
                
                errorMessage = urlErrors[0];
                console.error('URL Validation Error:', errorMessage);
                this.siteAuditFormErrors.domainUrl = errorMessage;
              }
              
              const otherErrors = Object.keys(responseData.errors)
                .filter(key => key !== 'url')
                .map(key => {
                  const errors = responseData.errors[key];
                  return Array.isArray(errors) ? errors[0] : errors;
                });
              
              if (otherErrors.length > 0) {
                errorMessage += '\n\nAdditional errors:\n• ' + otherErrors.join('\n• ');
              }
            }
            
          } else if (status === 409) {
            errorMessage = `Domain already exists: ${responseData.message || 'This website is already in your projects'}`;
            isValidationError = true;
            
          } else if (status === 400) {
            errorMessage = `Invalid request: ${responseData.message || 'Please check your input and try again'}`;
            isValidationError = true;
            
          } else if (status >= 500) {
            errorMessage = 'Server error occurred. Please try again later.';
            
          } else {
            errorMessage = `Request failed: ${responseData.message || error.response.statusText}`;
          }
          
        } else if (error.request) {
          console.error('Network Error:', error.request);
          errorMessage = 'Network error: Could not connect to server. Please check your internet connection.';
          
        } else {
          console.error('Setup Error:', error.message);
          errorMessage = `Error: ${error.message}`;
        }

        if (isValidationError) {
          this.showNotification(`❌ ${errorMessage}`, 'error');
        } else {
          this.showNotification(`❌ ${errorMessage}`, 'error');
        }

        console.error('❌ FINAL ERROR MESSAGE:', errorMessage);
        
        return { success: false, error: errorMessage };
      }
    },

    // Generate next simple ID for new websites
    generateNextSimpleId() {
      // Find the highest existing ID in the sites list
      let maxId = 0;
      this.sites.forEach(site => {
        if (typeof site.id === 'number' && site.id > maxId) {
          maxId = site.id;
        }
      });
      
      // Return next incremental ID
      const nextId = maxId + 1;
      console.log('🔢 Generated next simple ID:', nextId, '(max existing ID was:', maxId, ')');
      return nextId;
    },

    // Helper method to extract website ID from backend response
    extractWebsiteIdFromResponse(data) {
      // For Step 1 configuration API, we need the simple incremental ID
      // For Step 2 UUID display, we need the actual API website_id
      
      let simpleId = null;
      let apiWebsiteId = null;
      
      // Extract API website_id (UUID for Step 2)
      const apiIdFields = ['website_id', 'project_id', 'site_id', 'websiteId', 'projectId'];
      for (const field of apiIdFields) {
        if (data[field]) {
          apiWebsiteId = data[field];
          console.log(`Found API website_id in data.${field}:`, apiWebsiteId);
          break;
        }
      }
      
      // Try nested data for API ID
      if (!apiWebsiteId && data.data) {
        for (const field of apiIdFields) {
          if (data.data[field]) {
            apiWebsiteId = data.data[field];
            console.log(`Found API website_id in data.data.${field}:`, apiWebsiteId);
            break;
          }
        }
      }
      
      // Generate simple ID for Step 1 (incremental)
      simpleId = this.generateNextSimpleId();
      
      console.log('🆔 ID Extraction Results:');
      console.log('  - Simple ID (for Step 1):', simpleId);
      console.log('  - API Website ID (for Step 2):', apiWebsiteId);
      
      return {
        simpleId: simpleId,
        apiWebsiteId: apiWebsiteId
      };
    },

    // Helper method to map crawl frequency to API format
    mapCrawlFrequency(frequency) {
      const mapping = {
        'Daily': 'daily',
        'Weekly': 'weekly',
        'Monthly': 'monthly',
        'Quarterly': 'quarterly'
      };
      return mapping[frequency] || 'weekly';
    },

    // Helper method to map user agent to API format
    mapUserAgent(userAgent) {
      const mapping = {
        'desktop': 'searchatlas',
        'mobile': 'mobile',
        'tablet': 'tablet'
      };
      return mapping[userAgent] || 'searchatlas';
    },

    // Enhanced URL validation
    isValidUrl(string) {
      if (!string || string.trim().length === 0) return false;
      
      try {
        // Add https if no protocol is provided
        const url = string.startsWith('http') ? string : `https://${string}`;
        const urlObj = new URL(url);
        
        // Basic validation - must have a valid hostname
        if (!urlObj.hostname || urlObj.hostname.length === 0) return false;
        
        // Must contain at least one dot (for domain.tld)
        if (!urlObj.hostname.includes('.')) return false;
        
        // Must not be localhost in production
        if (urlObj.hostname === 'localhost' || urlObj.hostname === '13.53.138.107') {
          console.warn('Localhost URLs may not work in production');
        }
        
        return true;
      } catch (error) {
        console.error('URL validation error:', error);
        return false;
      }
    },

    // Better URL normalization
    normalizeUrl(url) {
      if (!url) return '';
      
      let normalizedUrl = url.trim();
      
      // Add protocol if missing
      if (!normalizedUrl.startsWith('http')) {
        normalizedUrl = `https://${normalizedUrl}`;
      }
      
      // Remove trailing slash
      if (normalizedUrl.endsWith('/')) {
        normalizedUrl = normalizedUrl.slice(0, -1);
      }
      
      return normalizedUrl;
    },

    extractDomainName(url) {
      try {
        const domain = new URL(url).hostname;
        return domain.replace('www.', '');
      } catch (_) {
        return url;
      }
    },

    // ===== DROPDOWN METHODS =====
    selectProperty(property, closeDropdown) {
      this.selectedProperty = property.name
      closeDropdown()
    },
    
    // GSC Sites activation method
    activateGSCSites() {
      // Handle GSC activation logic here
      console.log('Activating GSC Sites...');
      // You can emit an event or call an API
      this.$emit('activateGSC');
      // Show notification
      this.showNotification('GSC Sites activation initiated!', 'info');
      // Close the dropdown after clicking if needed
    },
    
    // Connect GBP Profile method
    connectGBPProfile() {
      // Handle GBP connection logic here
      console.log('Connecting GBP Profile...');
      // You can emit an event or call an API
      this.$emit('connectGBP');
      // Show notification
      this.showNotification('GBP Profile connection initiated!', 'info');
      // Close the dropdown after clicking if needed
    },
    onPropertyDropdownOpen() {
      console.log('Property dropdown opened')
    },
    onPropertyDropdownClose() {
      console.log('Property dropdown closed')
    },
    toggleBusiness(business) {
      const index = this.selectedBusinesses.indexOf(business.id)
      if (index > -1) {
        this.selectedBusinesses.splice(index, 1)
      } else {
        this.selectedBusinesses.push(business.id)
      }
    },
    selectModel(model, closeDropdown) {
      this.selectedModel = model.name
      closeDropdown()
    },
    selectLanguage(language, closeDropdown) {
      this.selectedLanguage = language.name
      closeDropdown()
    },
    selectKnowledgeLanguage(language, closeDropdown) {
      this.knowledgeData.businessLanguage = language.name
      closeDropdown()
    },
    
    getCurrentWebsiteId() {
      
      if (this.selectedSite?.websiteId) {
        return this.selectedSite.websiteId;
      }
      
      if (this.selectedSite && this.selectedSite.apiData) {
        const apiData = this.selectedSite.apiData;
        
        if (apiData.website_id) {
          return apiData.website_id;
        }
        
        const apiIdFields = ['site_id', 'websiteId'];
        for (const field of apiIdFields) {
          if (apiData[field]) {
            return apiData[field];
          }
        }
      }

      // PRIORITY 3: Check if selectedSite.id is a UUID (contains dashes)
      if (this.selectedSite?.id && typeof this.selectedSite.id === 'string' && this.selectedSite.id.includes('-')) {
        return this.selectedSite.id;
      }
      return null;
    },


    // Widget embedding methods
    copyWebsiteUUID() {
      const apiWebsiteId = this.getCurrentWebsiteId();
      
      if (!apiWebsiteId) {
        this.showNotification('❌ API Website ID not available. Please complete Steps 0 and 1 first.', 'error');
        console.error('❌ Cannot copy UUID - no API website ID available');
        return;
      }
      
      console.log('📋 Copying API website_id for WordPress plugin:', apiWebsiteId);
      
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(String(apiWebsiteId)).then(() => {
          this.showNotification(`✅ API Website ID copied to clipboard: ${apiWebsiteId}`, 'success')
        }).catch(err => {
          console.error('Failed to copy API website ID: ', err)
          this.fallbackCopyWebsiteUUID(apiWebsiteId)
        })
      } else {
        this.fallbackCopyWebsiteUUID(apiWebsiteId)
      }
    },
    
    fallbackCopyWebsiteUUID(apiWebsiteId) {
      const textArea = document.createElement('textarea')
      textArea.value = String(apiWebsiteId)
      document.body.appendChild(textArea)
      textArea.focus()
      textArea.select()
      try {
        document.execCommand('copy')
        this.showNotification(`✅ API Website ID copied to clipboard: ${apiWebsiteId}`, 'success')
      } catch (err) {
        console.error('Fallback: Unable to copy', err)
        this.showNotification(`❌ Failed to copy UUID. Please copy manually: ${apiWebsiteId}`, 'error')
      }
      document.body.removeChild(textArea)
    }
  },

  mounted() {
    // Close dropdown when clicking outside
    this._outsideClickHandler = (e) => {
       if (this.$el && !this.$el.contains(e.target)) this.closeDropdown();
    };
    document.addEventListener('click', this._outsideClickHandler);

    console.log('Modal mounted, fetching websites...');

    // Fetch websites when component is mounted
    this.fetchWebsites();

    // Debug: Log initial state
    console.log('Initial modal state:', {
      sites: this.sites,
      isLoadingSites: this.isLoadingSites,
      sitesLoadError: this.sitesLoadError,
      selectedSite: this.selectedSite,
      selectedWebsiteId: this.selectedWebsiteId
    });
  },

  beforeUnmount() {
     if (this._outsideClickHandler) {
      document.removeEventListener('click', this._outsideClickHandler);
    }}
}
</script>
<style scoped>
/* Widget Status Styles */
.widget-status-section {
  border-bottom: 1px solid #e5e7eb;
  padding-bottom: 1rem;
  margin-bottom: 1.5rem;
}

/* Custom Radio Button Styles */
.custom-radio-container {
  display: flex;
  align-items: center;
  gap: 12px;
}

.site-radio.hidden {
  display: none;
}

.custom-radio-label {
  cursor: pointer;
}

.custom-radio {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 2px solid #d1d5db;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  background: white;
}

/* Selected state */
.custom-radio.selected {
  border-color: #3b82f6;
  background: #3b82f6;
}

/* Active website state - green with tick */
.custom-radio.active-site {
  border-color: #10b981;
  background: #10b981;
}

/* Selected active website */
.custom-radio.active-site.selected {
  border-color: #059669;
  background: #059669;
}

/* Radio dot for selected non-active sites */
.radio-dot {
  width: 8px;
  height: 8px;
  background: white;
  border-radius: 50%;
}

/* Active tick styling */
.active-tick {
  color: white;
  stroke-width: 3;
}

/* Radio wrapper */
.radio-wrapper {
  display: flex;
  align-items: flex-start;
  gap: 8px;
}

/* Update site label styling */
.site-label {
  font-weight: 500;
  color: #1f2937;
  cursor: pointer;
}

.site-radio-item.selected .site-label {
  color: #1d4ed8;
}

.site-name-wrapper {
  display: flex;
  align-items: center;
  margin-bottom: 2px;
}

.site-info-container {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

/* Website Search Styles */
.website-search-container {
  width: 100%;
  position: relative;
  margin-bottom: 20px;
}

.search-input-wrapper {
  position: relative;
  width: 100%;
}

.search-input-wrapper.focused {
  z-index: 50;
}

.search-input {
  width: 100%;
  padding: 12px 16px;
  font-size: 16px;
  border: 2px solid #e5e7eb;
  border-radius: 8px;
  outline: none;
  transition: all 0.2s ease;
  background: white;
}

.search-input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  max-height: 450px;
  overflow: hidden;
  z-index: 1000;
  margin-top: 4px;
}

.dropdown-item {
  padding: 12px 16px;
  cursor: pointer;
  transition: background-color 0.2s ease;
  display: flex;
  align-items: center;
  gap: 12px;
  animation: fadeInUp 0.3s ease-out;
}

.dropdown-item:hover {
  background-color: #f9fafb;
}

.add-item {
  border-bottom: 1px solid #e5e7eb;
  background-color: #f8fafc;
}

.add-item:hover {
  background-color: #e2e8f0;
}

.add-icon {
  width: 32px;
  height: 32px;
  background-color: #3b82f6;
  color: white;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.add-content .heading {
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 2px;
}

.add-content .description {
  font-size: 14px;
  color: #6b7280;
}

.site-item {
  justify-content: space-between;
}

.site-item.selected {
  background-color: #eff6ff;
  border-left: 3px solid #3b82f6;
}

.site-info .site-url {
  font-size: 14px;
}

.url-link {
  color: #3b82f6;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}

.url-link:hover {
  color: #2563eb;
  text-decoration: underline;
}

.check-icon {
  color: #059669;
  flex-shrink: 0;
}

.sites-section {
  max-height: 300px;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f1f5f9;
}

.sites-section::-webkit-scrollbar {
  width: 6px;
}

.sites-section::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.sites-section::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.sites-section::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Disabled site styling */
.site-radio-item.disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.site-radio-item.disabled:hover {
  background-color: transparent;
}

.custom-radio.disabled {
  cursor: not-allowed;
}

.disabled-text {
  color: #9ca3af;
  cursor: not-allowed;
}

.dropdown-item.disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.dropdown-item.disabled:hover {
  background-color: transparent;
}

/* Animation for new items */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.no-results {
  padding: 20px 16px;
  text-align: center;
}

.no-results-text {
  color: #6b7280;
  margin-bottom: 4px;
}

.no-results-suggestion {
  font-size: 14px;
  color: #9ca3af;
}

.selected-site-display {
  margin-top: 16px;
}

.selected-site-card {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  background-color: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 8px;
  gap: 12px;
}

.success-icon {
  color: #059669;
  flex-shrink: 0;
}

.selected-site-info .selected-label {
  color: #065f46;
  font-weight: 500;
  margin-right: 8px;
}

.selected-site-info .selected-name {
  color: #047857;
  font-weight: 600;
}

/* Main Sites List Container */
.sites-list-container {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Sites Counter for Main List */
.sites-counter-main {
  padding: 8px 12px;
  background-color: #f8fafc;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  font-size: 12px;
  text-align: center;
}

/* Main Sites Scrollable Container */
.main-sites-scroll-container {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-height: 400px;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f1f5f9;
}

.main-sites-scroll-container::-webkit-scrollbar {
  width: 6px;
}

.main-sites-scroll-container::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.main-sites-scroll-container::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.main-sites-scroll-container::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Load More Container for Main Sites */
.load-more-container-main {
  padding: 12px 0;
  text-align: center;
}

/* Load More Button for Main Sites */
.load-more-btn-main {
  width: 100%;
  padding: 10px 16px;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.load-more-btn-main:hover:not(:disabled) {
  background-color: #2563eb;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
}

.load-more-btn-main:disabled {
  background-color: #9ca3af;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

.load-more-btn-main:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* End of Results for Main Sites */
.end-of-results-main {
  padding: 12px 0;
  text-align: center;
  border-top: 1px solid #e5e7eb;
  margin-top: 12px;
}

.sites-list {
  margin-top: 24px;
}

.site-radio-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.site-radio-item:hover {
  background-color: #f9fafb;
}

.site-radio-item.selected {
  background-color: #eff6ff;
  border: 1px solid #bfdbfe;
}

.site-radio {
  width: 16px;
  height: 16px;
  color: #3b82f6;
}

.site-link {
  font-size: 14px;
}

/* Original Form Styles */
.form-group {
  @apply mb-4 w-full;
}

.form-group-row {
  @apply flex flex-row gap-2;
}

.form-group-inner-left {
  @apply w-1/3;
}

.form-group-inner-right {
  @apply w-full;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}

.form-input,
.form-textarea,
.form-select {
  @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-600 focus:ring focus:ring-blue-600 focus:ring-opacity-50;
}

.btn {
  @apply px-4 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
  @apply bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500;
}

.btn-secondary {
  @apply bg-gray-200 text-gray-700 hover:bg-gray-300 focus:ring-gray-500;
}

.btn-success {
  @apply bg-green-600 text-white hover:bg-green-700 focus:ring-green-500;
}

.radio-group {
  @apply flex items-center w-full max-w-full gap-2 justify-between;
}

.radio-group input[type="radio"] {
  @apply form-radio;
}

.radio-group label {
  @apply ml-2;
}

.knowledge-group {
  @apply mb-4 w-full;
}

.knowledge-graph-container {
  width: 100%;
  height: 352px;
  border-radius: 8px;
  border: 1px solid rgb(210, 210, 210);
  display: flex;
  flex-direction: column;
  gap: 16px;
  overflow-y: auto;
}

.knowledge-graph-tabs {
  display: flex;
  flex-direction: row;
  gap: 16px;
  margin-top: 10px;
}

.knowledge-graph-border {
  position: relative;
  height: 2px;
  background-color: #e6e5e5;
  margin-top: -14px;
}

.knowledge-graph-active-border {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 33.33%;
  height: 4px;
  border-radius: 4px;
  background-color: #3b82f6;
  transition: left 0.3s ease;
}

.knowledge-tab-content {
  display: flex;
  flex-direction: column;
  gap: 16px;
  overflow-y: auto;
  flex: 1;
  padding: 16px;
}

.knowledge-field-row {
  display: flex;
  flex-direction: row;
  gap: 8px;
}

.knowledge-field-row-left {
  @apply w-1/3;
}
.knowledge-field-row-right {
  @apply w-full;
}

.knowledge-field-label {
  @apply text-xs font-medium text-gray-700;
}

.knowledge-field-input {
  width: 100%;
}

.knowledge-field-input input,
.knowledge-field-input textarea {
  width: 100%;
  font-size: 14px;
  padding: 8px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  outline: none;
  transition: border-color 0.2s;
}

.knowledge-field-input input:focus,
.knowledge-field-input textarea:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.knowledge-field-input input::placeholder,
.knowledge-field-input textarea::placeholder {
  color: #9ca3af;
}

/* Site Audit Slider Styling */
.slider-blue::-webkit-slider-thumb {
  appearance: none;
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #2563eb;
  border: 3px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  cursor: pointer;
}

.slider-blue::-moz-range-thumb {
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #2563eb;
  border: 3px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  cursor: pointer;
  border: none;
}

.slider-blue::-webkit-slider-track {
  height: 8px;
  border-radius: 4px;
  background: linear-gradient(to right, #2563eb 0%, #2563eb var(--progress, 10%), #e5e7eb var(--progress, 10%), #e5e7eb 100%);
}

.slider-blue::-moz-range-track {
  height: 8px;
  border-radius: 4px;
  background: #e5e7eb;
  border: none;
}

.slider-blue::-moz-range-progress {
  height: 8px;
  border-radius: 4px;
  background: #2563eb;
}

.slider-blue:focus {
  outline: none;
}

.slider-blue:focus::-webkit-slider-thumb {
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.slider-blue:focus::-moz-range-thumb {
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.site-audit-view {
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .sites-scroll-container {
    max-height: 250px;
  }
  
  .sites-section {
    max-height: 350px;
  }
}

.focus\:shadow-blue:focus {
  box-shadow: 0 0 0 2px rgba(22, 119, 255, 0.1);
}
</style>