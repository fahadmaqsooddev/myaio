<template>
  <div class="flex justify-between items-center px-6 py-4">
    <div class=" space-x-4">
      <img src="https://dashboard.myaio.com/icons/handicon.svg" alt="hand icon" class="w-[52px] h-[52px] mb-2" />
      <div class="flex flex-col">
        <h2 class="text-[50px] font-bold text-white">Welcome back, Marc</h2>
        <p class="text-lg  text-white">
          Explore the tools, create some projects.
        </p>
      </div>
      <div class="flex items-center space-x-3 mt-3">
        <input type="search" placeholder="Enter a Domain, Page URL or Keyword..."
          class="w-80 px-4 py-2 text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
        <div class="relative">
          <CountrySelector v-model="selectedCountry" @onSelect="onSelect" :preferredCountries="['US', 'GB', 'CA', 'VN']"
            :enabledFlags="true" :enabledCountryCode="true" defaultCountry="US" />
        </div>
        <Button buttonText="Search" :isLoading="false" loadingText="Searching..." size="sm" />
      </div> 
    </div>
  </div>
  
  <div class="ai-section mx-[40px] mt-5 rounded mb-24">
    <div class="flex justify-between flex-col gap-4 px-5 py-4">
      <div class="flex flex-col gap-3">
        <img src="https://dashboard.myaio.com/img/ai-chip.svg" alt="otto-ai" class="w-[38px] h-[38px] object-contain" />
        <div class="flex flex-col gap-2">
          <h2 class="m-0 text-[30px] font-semibold text-white">
            Automate Your SEO with MY AIO
          </h2>
          <p class="m-0 text-gray-600 leading-relaxed">
            Add our powerful SEO AI Agent to your site and deliver maximum organic traffic<br>
            results. Deploy thousands of site optimizations and technical fixes with just a few<br>
            clicks. Make instant changes to your website without ever leaving the dashboard.<br>
            Eliminate the manual work of SEO with MY AIO. Get started now.
          </p>
        </div>
        <div>
          <button @click="showModal = true" type="button" class="
            flex items-center gap-2
            bg-gradient-to-r from-purple-500 to-purple-600
            text-white font-medium
            py-2 px-4 rounded
            focus:outline-none focus:ring-2 focus:ring-purple-500
            transition-all duration-300 ease-out
            hover:from-purple-600 hover:to-purple-700 hover:shadow-xl">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 448 512" aria-hidden="true">
              <path
                d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z" />
            </svg>
            <span>Add a Website</span>
          </button>
        </div>
      </div>
    </div>

    <!-- REPLACED: Use the separate WebsitesList component -->
    <WebsitesList
      :filtered-websites="filteredWebsites"
      :incomplete-installations="incompleteInstallations"
      :is-loading="isLoading"
      :error="error"
      :show-seo-shimmer="seoCalculationState.isActive"
      :shimmering-website-ids="seoCalculationState.websiteIds"
      v-model:search-query="searchQuery"
      @refresh="refreshWebsites"
      @show-frozen-modal="showCreateFrozenModal = true"
      @show-add-modal="showModal = true"
      @continue-installation="continueWebsiteInstallation"
      @open-project="openProject"
      @open-site-audit="openSiteAudit"
      @remove-website="removeWebsite"
      @close-dropdown="closeDropdown"
    />
  </div>

  <div class="bg-gray-100 min-h-screen px-10 z-20">
    <div class=" mx-auto py-8">
      <!-- Content Tools Section -->
      <div class="mb-6 -mt-28">
        <h2 class="text-lg font-semibold text-white mb-3 ">Content Tools</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div v-for="tool in contentTools" :key="tool.id"
            class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-start justify-between mb-4">
              <div class="p-2 rounded-lg" :class="tool.iconBg">
                <component :is="tool.icon" class="h-8 w-8" :class="tool.iconColor" />
              </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ tool.title }}</h3>
            <p class="text-gray-600 text-sm mb-4">{{ tool.description }}</p>
            <button
              class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition-colors duration-200">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
              </svg>
              <span class="text-sm">{{ tool.buttonText }}</span>
            </button>
          </div>
        </div>
      </div>
      <!-- Tabs Section -->
      <div class=" relative max-w-6xl mx-auto px-2 py-4 z-30">
        <div class="mb-4">
          <div class="flex items-center justify-between  border-gray-200 ">
            <div class="flex space-x-8">
              <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                'py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200',
                activeTab === tab.id
                  ? 'border-purple-500 text-purple-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              ]">
                {{ tab.name }}
              </button>
            </div>

            <!-- Search Input -->
            <div class="w-60">
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
                <input type="text" placeholder="Search..."
                  class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm"
                  v-model="searchQuery" />
              </div>
            </div>
          </div>
        </div>
        <!-- Tab Content -->
        <div v-show="activeTab === 'websites'">
          <!-- Empty State for Websites -->
          <div class="text-start py-6 bg-gray-200 rounded-lg">

            <div class="mb-4 ml-7">
              <svg class=" h-12 w-12 text-purple-500 mb-4" fill="currentColor" viewBox="0 0 384 512">
                <path
                  d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 288c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zM80 376l0 48c0 13.3 10.7 24 24 24s24-10.7 24-24l0-48c0-13.3-10.7-24-24-24s-24 10.7-24 24zm88-128l0 176c0 13.3 10.7 24 24 24s24-10.7 24-24l0-176c0-13.3-10.7-24-24-24s-24 10.7-24 24zm88 64l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
              </svg>
              <h3 class="text-lg  font-semibold text-gray-900 mb-2">Your Complete SEO Report</h3>
              <p class="text-gray-600 mb-6">Get an in-depth report on traffic, keywords, competitors and backlink
                profile of
                any website.</p>
            </div>

            <!-- Domain Input Section -->
            <div class="flex   space-x-4 max-w-3xl ml-7">
              <div class="flex-1 flex">
                <input type="text" placeholder="Enter a domain..."
                  class="flex-1 px-4 border border-gray-300 rounded-lg h-12 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                  v-model="domainInput" />
              </div>

              <!-- Country Selector -->
              <div class="relative">
                <CountrySelector v-model="selectedCountry" @onSelect="onSelect"
                  :preferredCountries="['US', 'GB', 'CA', 'VN']" :enabledFlags="true" :enabledCountryCode="true"
                  defaultCountry="US" />
              </div>

              <Button buttonText="Create a Project" :isLoading="false" loadingText="Creating..." size="sm" />
            </div>
          </div>
        </div>

        <div v-show="activeTab === tabs[1].id">
          <LocalSeoDashboard />
        </div>
      </div>
      <!-- Issue Troubleshooting Section -->
      <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Issue Troubleshooting</h2>
        <DashboardCard>
          <DashboardSectionHeader title="Audit new site">
            <template #icon>
              <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="list-check"
                class="svg-inline--fa fa-list-check w-6 h-6" role="img" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512" color="#7F4EAD" style="font-size: 6px;">
                <g class="fa-duotone-group">
                  <path class="fa-secondary" fill="currentColor"
                    d="M160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32z">
                  </path>
                  <path fill="currentColor"
                    d="M153.8 72.1c8.9-9.9 8.1-25-1.8-33.9s-25-8.1-33.9 1.8L63.1 101.1 41 79C31.6 69.7 16.4 69.7 7 79s-9.4 24.6 0 33.9l40 40c4.7 4.7 11 7.2 17.6 7s12.8-3 17.2-7.9l72-80zm0 160c8.9-9.9 8.1-25-1.8-33.9s-25-8.1-33.9 1.8L63.1 261.1 41 239c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l40 40c4.7 4.7 11 7.2 17.6 7s12.8-3 17.2-7.9l72-80zM48 464a48 48 0 1 0 0-96 48 48 0 1 0 0 96z">
                  </path>
                </g>
              </svg>
            </template>
            <template #action>
              <ActionButton color="purple" title='Audit new site' />
            </template>
          </DashboardSectionHeader>
          <div class="p-6 text-center">
            <div class="mb-1">
              <img src="https://dashboard.myaio.com/icons/empty-pointed-line.svg" alt="" class="mx-auto">
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">You haven't created any site audits yet.</h3>
            <ActionButton color="gray" title="Create your first Audit" class="flex items-center space-x-2 mx-auto" />
          </div>
        </DashboardCard>
      </div>

      <!-- Growth Tracking Section -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Growth Tracking</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- GSC Insights -->
          <DashboardCard>
            <DashboardSectionHeader title="GSC Insights">
              <template #icon>
                <svg class="h-6 w-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                </svg>
              </template>
              <template #action>
                <ActionButton color="blue" title='Connect GSC Account' />
              </template>
            </DashboardSectionHeader>
            <GscInsightsTable />
          </DashboardCard>

          <!-- Keyword Rank Tracker -->
          <DashboardCard>
            <DashboardSectionHeader title="Keyword Rank Tracker">
              <template #icon>
                <svg class="h-6 w-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                </svg>
              </template>
              <template #action>
                <ActionButton color="orange" title='Create' />
              </template>
            </DashboardSectionHeader>
            <KeywordTrackerTable />
          </DashboardCard>
        </div>
      </div>
    </div>
  </div>

  <!-- ENHANCED Add a Website Modal -->
  <Modal size="lg" v-model="showModal" title="Add MY AIO Site" :closable="true" :persistent="false">
    <!-- ENHANCED Add a Website Modal -->
   <CreateProjectModal 
    @submit="handleProjectSubmit" 
    @closeModal="handleModalClose" 
    @websiteSelected="handleWebsiteSelection"
    @siteAdded="handleSiteAdded"
    @installationComplete="handleInstallationComplete"
    @incompleteInstallation="handleIncompleteInstallation"
    @seoCalculationStarted="handleSeoCalculationStarted"
    @seoCalculationStopped="handleSeoCalculationStopped"
    :allAvailableSites="allAvailableSites"
    :continueInstallation="continueInstallationData"
  />
  </Modal>
  <!-- End Add a Website Modal -->

  <!-- Add CreateFrozenModal component -->
  <CreateFrozenModal v-model="showCreateFrozenModal" />
  <!-- End CreateFrozenModal component -->
</template>

<script>
import { ref, reactive } from 'vue'
import CountrySelector from '../common/CountrySelector.vue'
import Button from '../common/Button.vue'
import Modal from '../common/Modal.vue'
import CreateProjectModal from '../common/CreateProjectModal.vue'
import CreateFrozenModal from '../common/CreateFrozenModal.vue'
import LocalSeoDashboard from '../common/LocalSeoDashboard.vue'
import GscInsightsTable from '../common/GscInsightsTable.vue'
import KeywordTrackerTable from '../common/KeywordTrackerTable.vue'
import DashboardCard from '../common/DashboardCard.vue'
import DashboardSectionHeader from '../common/DashboardSectionHeader.vue'
import ActionButton from '../common/ActionButton.vue'
import WebsitesList from './WebsitesList.vue'  // Import the new component
import axios from 'axios'
import { useNotificationStore } from '../../store/notification.js'


export default {
  name: 'SEODashboard',
  components: {
    CountrySelector,
    Button,
    Modal,
    CreateProjectModal,
    CreateFrozenModal,
    LocalSeoDashboard,
    GscInsightsTable,
    KeywordTrackerTable,
    DashboardCard,
    DashboardSectionHeader,
    ActionButton,
    WebsitesList  
  },
  data() {
    return {
      searchQuery: '',
      selectedCountry: null,
      websites: [],
      modalSites: [],
      isLoading: false,
      error: null,

      seoPollingInterval: null,
      seoCalculationState: {
        isActive: false,
        websiteIds: [],
        projectData: null
      },
      
      
      continueInstallationData: null,
      incompleteInstallations: [], 
      apiConfig: {
        baseUrl: 'http://127.0.0.1:8000',
        endpoints: {
          activeProjects: '/api/projects/active',  
          addProject: '/api/projects',             
          toggleProjectStatus: '/api/projects'    
        }
      }
    }
  },
  computed: {
    allProjects() {
      const projectMap = new Map();
      
      this.incompleteInstallations.forEach(installation => {
        projectMap.set(installation.domain.toLowerCase(), installation);
      });
      
      this.websites.forEach(website => {
        const domain = website.domain.toLowerCase();
        if (!projectMap.has(domain)) {
          projectMap.set(domain, website);
        }
      });
      
      return Array.from(projectMap.values());
    },

    filteredWebsites() {
      const allProjects = this.allProjects;
      
      if (!this.searchQuery) {
        return allProjects;
      }
      
      return allProjects.filter(website => 
        website.domain.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
        (website.project_name && website.project_name.toLowerCase().includes(this.searchQuery.toLowerCase()))
      );
    },
    
    allAvailableSites() {
      const sites = [...this.modalSites];
      
      this.websites.forEach(website => {
        const existingSite = sites.find(site => 
          site.name.toLowerCase() === website.domain.toLowerCase()
        );
        
        if (!existingSite) {
          sites.push({
            id: website.id,
            name: website.domain,
            url: `https://${website.domain}`,
            urlLabel: 'Open in MY AIO',
            isActive: website.status === 'active'
          });
        }
      });
      
      this.incompleteInstallations.forEach(installation => {
        const existingSite = sites.find(site => 
          site.name.toLowerCase() === installation.domain.toLowerCase()
        );
        
        if (!existingSite) {
          sites.push({
            id: installation.websiteId,
            name: installation.domain,
            url: `https://${installation.domain}`,
            urlLabel: 'Continue Installation',
            isActive: false,
            isIncomplete: true
          });
        }
      });
      
      return sites;
    },

    incompleteInstallationsCount() {
      return this.incompleteInstallations.length;
    },

    hasIncompleteInstallations() {
      return this.incompleteInstallations.length > 0;
    }
  },
  async mounted() {
    await this.loadActiveProjects()
    await this.loadIncompleteInstallations()
  },
  methods: {
    onSelect({ name, iso2, dialCode }) {
      console.log('Country selected:', name, iso2, dialCode);
    },

    handleSeoCalculationStarted(data) {
      const projectId = data?.websiteId; 
      
      if (!projectId) {
        this.showNotification('Could not start SEO polling: missing project ID', 'error');
        return;
      }

      this.refreshWebsites()
    
      if (!this.seoCalculationState.websiteIds.includes(projectId)) {
        this.seoCalculationState.websiteIds.push(projectId);
      }
    
      this.seoCalculationState.isActive = this.seoCalculationState.websiteIds.length > 0;
      this.seoCalculationState.projectData = data.projectData || null;

      this.$forceUpdate();
      setTimeout(() => {
        this.startSeoPollingInProjects();
      }, 200);
    },

    handleSeoCalculationStopped(data) {      
      const projectId = data?.websiteId;
      if (projectId) {
        const index = this.seoCalculationState.websiteIds.indexOf(projectId);
        if (index > -1) {
          this.seoCalculationState.websiteIds.splice(index, 1);
        }
      }
      
      this.seoCalculationState.isActive = this.seoCalculationState.websiteIds.length > 0;
      
      if (this.seoCalculationState.websiteIds.length === 0) {
        this.seoCalculationState.projectData = null;
      }
      
      this.$forceUpdate();
    },

    getProjectNameById(projectId) {
      const website = this.websites.find(w => w.id == projectId);
      return website ? (website.project_name || website.domain) : `Project ${projectId}`;
    },

    startSeoPollingInProjects() {
      if (!this.seoCalculationState.isActive || this.seoCalculationState.websiteIds.length === 0) {
        console.warn('⚠️ Cannot start polling - shimmer state not active');
        return;
      }

     if (this.seoPollingInterval) {
        clearInterval(this.seoPollingInterval);
      }

      const intervalId = setInterval(async () => {
        const activeWebsiteIds = [...this.seoCalculationState.websiteIds];
        
        for (const projectId of activeWebsiteIds) {
          try {
            
            const statusResponse = await axios.get(`${this.apiConfig.baseUrl}/api/projects/${projectId}/seo-score-status`, {  
              headers: this.getApiHeaders()
            });
            
            
            if (statusResponse.data.success && statusResponse.data.status === "completed") {
              await this.fetchLatestSeoScores(projectId);
              
              const index = this.seoCalculationState.websiteIds.indexOf(projectId);
              if (index > -1) {
                this.seoCalculationState.websiteIds.splice(index, 1);
              }
              
              this.showNotification(`SEO score calculation completed for ${this.getProjectNameById(projectId)}!`, 'success');

              
              if (this.seoCalculationState.websiteIds.length === 0) {
                clearInterval(intervalId);
                this.seoCalculationState = {
                  isActive: false,
                  websiteIds: [],
                  projectData: null
                };
              }
              continue; 
            }
            
            if (statusResponse.data.success === false || statusResponse.data.status === "failed") {
              
              const index = this.seoCalculationState.websiteIds.indexOf(projectId);
              if (index > -1) {
                this.seoCalculationState.websiteIds.splice(index, 1);
              }
              
              const errorMessage = statusResponse.data.message || 'SEO calculation failed';

              this.showNotification(`❌ SEO calculation failed for ${this.getProjectNameById(projectId)}: ${errorMessage}`, 'error');

              
              if (this.seoCalculationState.websiteIds.length === 0) {
                clearInterval(intervalId);
                this.seoCalculationState = {
                  isActive: false,
                  websiteIds: [],
                  projectData: null
                };
              }
              continue; 
            }
            
            if (statusResponse.data.status === "processing" || statusResponse.data.status === "pending") {
              console.log(`⏳ SEO calculation still in progress for project ${projectId}, continuing to poll...`);
              continue; 
            }
            
            
          } catch (err) {
            console.error(`❌ Error polling SEO status for project ${projectId}:`, err);
            
            if (err.response) {
              
              if (err.response.status >= 400) {
                const index = this.seoCalculationState.websiteIds.indexOf(projectId);
                if (index > -1) {
                  this.seoCalculationState.websiteIds.splice(index, 1);
                }
                
                this.showNotification(`❌ SEO calculation service error for ${this.getProjectNameById(projectId)}. Please try again later.`, 'error');
                
                if (this.seoCalculationState.websiteIds.length === 0) {
                  clearInterval(intervalId);
                  this.seoCalculationState = {
                    isActive: false,
                    websiteIds: [],
                    projectData: null
                  };
                }
                continue; 
              }
            } else if (err.request) {
              console.error('Network Error:', err.request);
              this.showNotification(`⚠️ Network error checking SEO status for ${this.getProjectNameById(projectId)}. Retrying...`, 'warning');
            } else {
              console.error('Request Error:', err.message);
              const index = this.seoCalculationState.websiteIds.indexOf(projectId);
              if (index > -1) {
                this.seoCalculationState.websiteIds.splice(index, 1);
              }
              
              this.showNotification(`❌ Error in SEO status request setup for ${this.getProjectNameById(projectId)}`, 'error');
              
              if (this.seoCalculationState.websiteIds.length === 0) {
                clearInterval(intervalId);
                this.seoCalculationState = {
                  isActive: false,
                  websiteIds: [],
                  projectData: null
                };
              }
              continue; 
            }
          }
        }
      }, 120000); 

      this.seoPollingInterval = intervalId;
    },


    async fetchLatestSeoScores(projectId = null) {
      try {
        console.log('🔍 Fetching latest SEO scores...');
        
        const id = projectId || this.seoCalculationState.websiteId || (this.seoCalculationState.websiteIds && this.seoCalculationState.websiteIds[0]);

        if (!id) {
          this.showNotification('Missing project ID for fetching latest SEO scores', 'error');
          return;
        }
        
        console.log(`🔍 Fetching latest SEO scores for project: ${id}`);
        
        const response = await axios.get(`${this.apiConfig.baseUrl}/api/projects/${id}/seo-scores/latest`, {
          headers: this.getApiHeaders()
        });
        
        if (response.data.success) {
          const scoreData = response.data.data;
          
          this.updateWebsiteWithNewSeoData({
            ...scoreData,
            status: 'completed'
          });
          
          this.$forceUpdate();
        }
        
      } catch (error) {
        console.error('❌ Error fetching latest SEO scores:', error);
        this.showNotification(`Error fetching updated SEO scores${projectId ? ` for ${this.getProjectNameById(projectId)}` : ''}`, 'error');
      }
    },

    updateWebsiteWithNewSeoData(scoreData) {
      const projectId = scoreData.project_id;
      
      const websiteIndex = this.websites.findIndex(website => {
        return website.id == projectId || 
              website.project_id == projectId ||
              website.apiWebsiteId == projectId ||
              (website.apiData && website.apiData.id == projectId);
      });
      
      if (websiteIndex !== -1) {
        console.log(`✅ Found matching website at index ${websiteIndex} for project_id: ${projectId}`);
        
        const newSeoData = {
          my_aio_pixel: scoreData.my_aio_pixel,
          my_aio_seo: scoreData.my_aio_seo,
          my_aio_score: scoreData.my_aio_score,
          fixed_issues: scoreData.fixed_issues,
          healthy_pages: scoreData.healthy_pages,
          time_saved: scoreData.time_saved,
          pages_with_issues: scoreData.pages_with_issues,
          last_analysis: scoreData.last_analysis,
          has_seo_data: true
        };
        
        const score = parseFloat(newSeoData.my_aio_score) || 0;
        
        const updatedWebsite = {
          ...this.websites[websiteIndex],
          
          pixelStatus: {
            type: newSeoData.my_aio_pixel === 'Installed' ? 'installed' : 'not-installed',
            text: newSeoData.my_aio_pixel,
            iconPath: newSeoData.my_aio_pixel === 'Installed' 
              ? 'M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z'
              : 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z'
          },
          
          seoStatus: {
            type: newSeoData.my_aio_seo === 'Engaged' ? 'engaged' : 'not-engaged',
            text: newSeoData.my_aio_seo
          },
          
          score: {
            type: this.determineScoreType(score),
            value: score.toString()
          },
          
          fixedIssues: newSeoData.fixed_issues?.toString() || '0',
          healthyPages: newSeoData.healthy_pages?.toString() || '0',
          timeSaved: newSeoData.time_saved || '0 minutes',
          pagesWithIssues: newSeoData.pages_with_issues?.toString() || '0',
          lastAnalysis: newSeoData.last_analysis || 'Never',
          
          hasSeoData: true,
          seoDataTimestamp: new Date().toISOString(),
          originalSeoData: newSeoData
        };
        
        this.websites.splice(websiteIndex, 1, updatedWebsite);
        
        
      } else {
        console.warn(`⚠️ Could not find website with project_id: ${projectId}`);
      }
    },

     updateWebsiteWithSeoScores(scoreData) {
      const projectId = scoreData.project_id;
      
      const websiteIndex = this.websites.findIndex(website => {
        return website.id == projectId || 
              website.project_id == projectId ||
              website.apiWebsiteId == projectId ||
              (website.apiData && website.apiData.id == projectId);
      });
      
      if (websiteIndex !== -1) {
        
        const updatedWebsite = {
          ...this.websites[websiteIndex],
          
          pixelStatus: {
            type: scoreData.my_aio_pixel === 'Installed' ? 'installed' : 'not-installed',
            text: scoreData.my_aio_pixel,
            iconPath: scoreData.my_aio_pixel === 'Installed' 
              ? 'M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z'
              : 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z'
          },
          
          seoStatus: {
            type: scoreData.my_aio_seo === 'Engaged' ? 'engaged' : 'not-engaged',
            text: scoreData.my_aio_seo
          },
          
          score: {
            type: this.determineScoreType(parseFloat(scoreData.my_aio_score)),
            value: scoreData.my_aio_score
          },
          
          fixedIssues: scoreData.fixed_issues.toString(),
          healthyPages: scoreData.healthy_pages.toString(),
          timeSaved: scoreData.time_saved,
          pagesWithIssues: scoreData.pages_with_issues.toString(),
          lastAnalysis: scoreData.last_analysis
        };
        
        this.websites.splice(websiteIndex, 1, updatedWebsite);
            
        
      } else {
        console.warn(`⚠️ Could not find website with project_id: ${projectId}`);
      }
    },

    determineScoreType(score) {
      if (score >= 80) return 'excellent';
      if (score >= 60) return 'good';
      if (score >= 40) return 'fair';
      return 'poor';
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
    
    async loadIncompleteInstallations() {
      try {
        const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
        
        this.incompleteInstallations = [];
        
        const incompleteProjects = Object.values(savedProgress)
          .filter(progress => progress.isIncomplete)
          .reduce((unique, progress) => {
            const domain = progress.projectMetadata?.domain || progress.websiteDomain;
            if (domain && !unique.some(p => p.domain === domain)) {
              unique.push({
                id: `incomplete_${progress.websiteId}`,
                websiteId: progress.websiteId,
                project_name: progress.projectMetadata?.name || progress.websiteName,
                domain: domain,
                status: 'incomplete_installation',
                favicon: progress.projectMetadata?.favicon || `https://www.google.com/s2/favicons?domain=${domain}&sz=32`,
                
                installationStatus: {
                  isIncomplete: true,
                  nextStep: progress.nextStep || 1,
                  step0Completed: progress.stepStatus?.step0Completed || false,
                  step1Completed: progress.stepStatus?.step1Completed || false,
                  step2Completed: progress.stepStatus?.step2Completed || false,
                  websiteData: progress.websiteData,
                  timestamp: progress.timestamp
                },
                
                pixelStatus: { type: 'not-installed', text: 'Installation Incomplete', iconPath: 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z' },
                seoStatus: { type: 'not-engaged', text: 'Setup Required' },
                score: { type: 'poor', value: '-' },
                fixedIssues: '-',
                healthyPages: '-',
                timeSaved: '-',
                pagesWithIssues: '-',
                lastAnalysis: 'Setup Required',
                connectedData: { gsc: false, store: false },
                isRemoving: false
              });
            }
            return unique;
          }, []);
        
        this.incompleteInstallations = incompleteProjects;
        
        console.log('📋 Loaded incomplete installations:', this.incompleteInstallations);
        
      } catch (error) {
        console.error('Error loading incomplete installations:', error);
        this.incompleteInstallations = [];
      }
    },

    checkWebsiteInstallationStatus(website) {
      try {
        const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
        
        const possibleIds = [
          website.id,
          website.website_id,
          website.project_id,
          website.apiWebsiteId
        ].filter(Boolean);
        
        for (const id of possibleIds) {
          const progress = savedProgress[id];
          if (progress) {
            if (!progress.completedSteps.step2) {
              let nextStep = 0;
              if (progress.completedSteps.step0) nextStep = 1;
              if (progress.completedSteps.step1) nextStep = 2;
              
              return {
                isIncomplete: true,
                nextStep: nextStep,
                step0Completed: progress.completedSteps.step0,
                step1Completed: progress.completedSteps.step1,
                step2Completed: progress.completedSteps.step2,
                websiteData: progress.websiteData,
                timestamp: progress.timestamp
              };
            }
          }
        }
        
        return { isIncomplete: false };
      } catch (error) {
        console.error('Error checking installation status:', error);
        return { isIncomplete: false };
      }
    },

    handleInstallationComplete(completedSite) {
      console.log('🎉 Installation completed:', completedSite);
      
      const domain = this.extractDomainName(completedSite.url || completedSite.domain);
      const incompleteIndex = this.incompleteInstallations.findIndex(
        installation => this.extractDomainName(installation.domain) === domain
      );
      
      if (incompleteIndex !== -1) {
        this.incompleteInstallations.splice(incompleteIndex, 1);
        console.log(`✅ Removed ${domain} from incomplete installations`);
      }
      
      this.refreshWebsites();
      
      if (completedSite.id) {
        this.clearInstallationProgress(completedSite.id);
      }
    },

    continueWebsiteInstallation(website) {
      const isIncompleteInstallation = website.status === 'incomplete_installation';
      
      if (isIncompleteInstallation) {        
        let savedProgressData = null;
        try {
          const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
          savedProgressData = savedProgress[website.websiteId];
        } catch (error) {
          console.warn('Could not read from localStorage:', error);
        }
        
        const actualNextStep = savedProgressData?.nextStep || website.installationStatus?.nextStep || 1;
                
        this.continueInstallationData = {
          isIncomplete: true,
          nextStep: actualNextStep, 
          step0Completed: savedProgressData?.stepStatus?.step0Completed || website.installationStatus?.step0Completed || false,
          step1Completed: savedProgressData?.stepStatus?.step1Completed || website.installationStatus?.step1Completed || false,
          step2Completed: savedProgressData?.stepStatus?.step2Completed || website.installationStatus?.step2Completed || false,
          websiteId: website.websiteId,
          websiteName: website.project_name,
          websiteDomain: website.domain,
          websiteData: {
            ...((savedProgressData?.websiteData) || website.installationStatus?.websiteData || {}),
            id: website.websiteId,
            projectId: website.websiteId
          }
        };
                
      } else {
        const installationStatus = this.checkWebsiteInstallationStatus(website);
        
        if (installationStatus.isIncomplete) {
          this.continueInstallationData = {
            ...installationStatus,
            websiteId: website.id,
            websiteName: website.domain || website.project_name
          };
        }
      }
      
      this.showModal = true;
    },


    handleModalClose() {
      this.showModal = false;
      this.continueInstallationData = null;
    },

    handleIncompleteInstallation(incompleteData) {
      
      const domain = incompleteData.projectMetadata?.domain;
      if (!domain) {
        console.warn('No domain found in incomplete installation data');
        return;
      }
      
      const projectId = incompleteData.websiteId; 
      const existingIndex = this.incompleteInstallations.findIndex(
        installation => installation.domain.toLowerCase() === domain.toLowerCase()
      );
      
      if (existingIndex === -1) {
        const incompleteProject = {
          id: `incomplete_${projectId}`, 
          websiteId: projectId,
          project_name: incompleteData.projectMetadata?.name || incompleteData.websiteName,
          domain: domain,
          status: 'incomplete_installation',
          favicon: incompleteData.projectMetadata?.favicon,
          installationStatus: {
            isIncomplete: true,
            nextStep: incompleteData.installationStatus?.currentStep + 1 || 1,
            step0Completed: incompleteData.installationStatus?.step0Completed || false,
            step1Completed: incompleteData.installationStatus?.step1Completed || false,
            step2Completed: incompleteData.installationStatus?.step2Completed || false,
            websiteData: {
              ...incompleteData.installationStatus?.websiteData,
              id: projectId,
              projectId: projectId
            },
            timestamp: new Date().toISOString()
          },
          pixelStatus: { type: 'not-installed', text: 'Installation Incomplete', iconPath: 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z' },
          seoStatus: { type: 'not-engaged', text: 'Setup Required' },
          score: { type: 'poor', value: '-' },
          fixedIssues: '-',
          healthyPages: '-',
          timeSaved: '-',
          pagesWithIssues: '-',
          lastAnalysis: 'Setup Required',
          connectedData: { gsc: false, store: false },
          isRemoving: false
        };
        
        this.incompleteInstallations.push(incompleteProject);
        console.log('✅ Added incomplete installation to dashboard with project ID:', projectId);
      } else {
        this.incompleteInstallations[existingIndex].installationStatus = {
          ...this.incompleteInstallations[existingIndex].installationStatus,
          ...incompleteData.installationStatus
        };
        this.incompleteInstallations[existingIndex].websiteId = projectId;
        console.log('✅ Updated existing incomplete installation with project ID:', projectId);
      }
    },

    clearInstallationProgress(websiteId) {
      try {
        const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
        if (savedProgress[websiteId]) {
          delete savedProgress[websiteId];
          localStorage.setItem('installationProgress', JSON.stringify(savedProgress));
          console.log('🧹 Installation progress cleared for:', websiteId);
        }
      } catch (error) {
        console.warn('Could not clear installation progress:', error);
      }
    },
    
    getAuthToken() {
      const token = localStorage.getItem('token') || 
                   localStorage.getItem('auth_token') || 
                   localStorage.getItem('access_token');
      
      console.log('🔍 Token check:', {
        found: !!token,
        length: token?.length || 0,
        preview: token ? `${token.substring(0, 30)}...` : 'NOT FOUND'
      });
      
      return token;
    },

    getApiHeaders() {
      const token = this.getAuthToken();
      
      const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };
      
      if (token) {
        headers['Authorization'] = `Bearer ${token}`;
        console.log('✅ Authorization header added successfully');
      } else {
        console.error('❌ No token found in localStorage');
        console.log('Available localStorage keys:', Object.keys(localStorage));
      }
      
      return headers;
    },

    isUserAuthenticated() {
      const token = this.getAuthToken();
      return !!token && token.length > 0;
    },

    async loadActiveProjects() {
      this.isLoading = true
      this.error = null
      
      try {
        if (!this.isUserAuthenticated()) {
          throw new Error('User is not authenticated. Please log in again.');
        }

        console.log('🚀 Making API call to load active projects...');
        const response = await axios.get(`${this.apiConfig.baseUrl}${this.apiConfig.endpoints.activeProjects}`, {
          headers: this.getApiHeaders()
        });
        
        console.log('Active Projects API Response:', response.data)
        
        let projectsData = []
        
        if (response.data) {
          if (response.data.data && Array.isArray(response.data.data)) {
            projectsData = response.data.data
          } else if (Array.isArray(response.data)) {
            projectsData = response.data
          } else if (response.data.projects && Array.isArray(response.data.projects)) {
            projectsData = response.data.projects
          } else if (typeof response.data === 'object' && response.data.id) {
            projectsData = [response.data]
          } else {
            console.warn('Unexpected API response format:', response.data)
            projectsData = []
          }
        }
        
        this.websites = this.transformProjectData(projectsData)
        
        this.checkForProcessingProjects(projectsData)
        
      } catch (err) {
        console.error('Failed to load active projects:', err)
        
        if (err.response?.status === 401) {
          this.error = 'Authentication failed. Please log in again.'
          this.handleAuthenticationError();
          return;
        }
        
        if (err.response) {
          switch (err.response.status) {
            case 404:
              this.error = 'Active projects endpoint not found. Please check the API configuration.'
              break
            case 500:
              this.error = 'Server error occurred while fetching projects. Please try again later.'
              break
            case 403:
              this.error = 'Access forbidden. You may not have permission to view this data.'
              break
            default:
              this.error = `HTTP Error ${err.response.status}: ${err.response.statusText}`
          }
        } else if (err.request) {
          this.error = 'Network error. Please check your internet connection and try again.'
        } else {
          this.error = `Error: ${err.message}`
        }
        
        this.websites = []
      } finally {
        this.isLoading = false
      }
    },

    checkForProcessingProjects(projectsData) {
      const processingProjects = projectsData.filter(project => {
        return project.seo_data && project.seo_data.status === 'processing';
      });

      if (processingProjects.length > 0) {
        console.log('🔄 Found projects with processing SEO data:', processingProjects.map(p => p.id));
        
        this.seoCalculationState.websiteIds = processingProjects.map(p => p.id);
        this.seoCalculationState.isActive = true;
        
        this.$nextTick(() => {
          this.startSeoPollingInProjects();
        });
        
        this.showNotification(`Resuming SEO calculation for ${processingProjects.length} project(s)...`, 'info');
      }
    },

    async handleAuthenticationError() {
      console.log('🔐 Handling authentication error...');
      
      try {
        const authStore = useAuthStore();
        await authStore.forceLogout(true); 
      } catch (authError) {
        console.error('Error with auth store logout:', authError);
        localStorage.clear();
        window.location.replace('/login?session_expired=true');
      }
    },

    transformProjectData(apiData) {
      if (!Array.isArray(apiData)) {
        return []
      }

      return apiData
        .filter(item => {
          const isIncompleteInstallation = item.status === 'incomplete_installation';
          
          const domain = this.extractDomainFromItem(item);
          const isAlreadyIncomplete = this.incompleteInstallations.some(
            incomplete => incomplete.domain.toLowerCase() === domain.toLowerCase()
          );
          
          return !isIncompleteInstallation && !isAlreadyIncomplete;
        })
        .map(item => {
          const domain = this.extractDomainFromItem(item);
          const isActive = item.status === 'active';
          
          const hasSeoData = item.seo_data && typeof item.seo_data === 'object';
          const isProcessing = hasSeoData && item.seo_data.status === 'processing';
          const isCompleted = hasSeoData && (item.seo_data.status === 'completed' || !item.seo_data.status);
          
          let pixelStatus, seoStatus, scoreData, metrics;
          
          if (hasSeoData && isCompleted) {
            console.log(`✅ Using completed SEO data from API for ${domain}:`, item.seo_data);
            
            pixelStatus = {
              type: item.seo_data.my_aio_pixel === 'Installed' ? 'installed' : 'not-installed',
              text: item.seo_data.my_aio_pixel,
              iconPath: item.seo_data.my_aio_pixel === 'Installed' 
                ? 'M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z'
                : 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z'
            };
            
            seoStatus = {
              type: item.seo_data.my_aio_seo === 'Engaged' ? 'engaged' : 'not-engaged',
              text: item.seo_data.my_aio_seo
            };
            
            const score = parseFloat(item.seo_data.my_aio_score) || 0;
            scoreData = {
              type: this.determineScoreType(score),
              value: score.toString()
            };
            
            metrics = {
              fixedIssues: item.seo_data.fixed_issues?.toString() || '0',
              healthyPages: item.seo_data.healthy_pages?.toString() || '0',
              timeSaved: item.seo_data.time_saved || '0 minutes',
              pagesWithIssues: item.seo_data.pages_with_issues?.toString() || '0',
              lastAnalysis: item.seo_data.last_analysis || 'Never'
            };
            
          } else if (hasSeoData && isProcessing) {
            console.log(`⏳ SEO data is processing for ${domain}, showing placeholder values`);
            
            pixelStatus = {
              type: 'not-installed',
              text: 'Processing...',
              iconPath: 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z'
            };
            
            seoStatus = {
              type: 'not-engaged',
              text: 'Processing...'
            };
            
            scoreData = {
              type: 'poor',
              value: '0'
            };
            
            metrics = {
              fixedIssues: '0',
              healthyPages: '0',
              timeSaved: '0 minutes',
              pagesWithIssues: '0',
              lastAnalysis: 'Processing...'
            };
            
          } else {
            console.log(`⚠️ No SEO data available for ${domain}, using legacy/default values`);
            
            pixelStatus = this.determinePixelStatus(item);
            seoStatus = this.determineSeoStatus(item, isActive);
            scoreData = this.determineScore(item);
            
            metrics = {
              fixedIssues: item.fixed_issues || item.issues_fixed || '0',
              healthyPages: item.healthy_pages || item.pages_healthy || '0',
              timeSaved: item.time_saved || this.formatTimeSaved(item.hours_saved) || '0 hours',
              pagesWithIssues: item.pages_with_issues || item.issues_count || '0',
              lastAnalysis: this.formatLastAnalysis(item.last_analysis || item.updated_at)
            };
          }
          
          const transformedWebsite = {
            id: item.id || item.project_id || Date.now() + Math.random(),
            project_name: item.name || item.project_name || item.title, 
            domain: domain,
            status: item.status || 'active',
            favicon: item.favicon || `https://www.google.com/s2/favicons?domain=${domain}&sz=32`,
            
            pixelStatus: pixelStatus,
            seoStatus: seoStatus,
            score: scoreData,
            
            fixedIssues: metrics.fixedIssues,
            healthyPages: metrics.healthyPages,
            timeSaved: metrics.timeSaved,
            pagesWithIssues: metrics.pagesWithIssues,
            lastAnalysis: metrics.lastAnalysis,
            
            connectedData: {
              gsc: item.gsc_connected || item.google_search_console_connected || false,
              store: item.ecommerce_connected || item.store_connected || false
            },
            
            hasSeoData: hasSeoData && isCompleted,
            isProcessing: isProcessing,
            seoDataTimestamp: hasSeoData ? new Date().toISOString() : null,
            
            originalSeoData: item.seo_data || null,
            
            isRemoving: false
          };
          
          return transformedWebsite;
        })
    },

    extractDomainFromItem(item) {
      let domain = item.domain || item.url || item.website || item.project_url
      if (domain && domain.includes('://')) {
        domain = domain.replace(/^https?:\/\//, '').replace(/^www\./, '').split('/')[0]
      }
      return domain || 'Unknown Project'
    },

    determinePixelStatus(item) {
      const isInstalled = item.pixel_installed || item.tracking_installed || item.myaio_pixel_active
      
      return {
        type: isInstalled ? 'installed' : 'not-installed',
        text: isInstalled ? 'Installed' : 'Not Installed',
        iconPath: isInstalled 
          ? 'M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z'
          : 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z'
      }
    },

    determineSeoStatus(item, isActive) {
      const isEngaged = item.seo_engaged || item.optimization_active || isActive
      
      return {
        type: isEngaged ? 'engaged' : 'not-engaged',
        text: isEngaged ? 'Engaged' : 'Not Engaged'
      }
    },

    determineScore(item) {
      let score = item.seo_score || item.performance_score || item.score || 0
      let scoreType = 'poor'
      
      if (score >= 80) scoreType = 'excellent'
      else if (score >= 60) scoreType = 'good'
      else if (score >= 40) scoreType = 'fair'
      
      return {
        type: scoreType,
        value: score.toString()
      }
    },

    formatTimeSaved(hours) {
      if (!hours) return '0 hours'
      return hours === 1 ? '1 hour' : `${hours} hours`
    },

    formatLastAnalysis(dateString) {
      if (!dateString) return 'Never'
      
      try {
        const date = new Date(dateString)
        const now = new Date()
        const diffTime = Math.abs(now - date)
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
        
        if (diffDays === 0) return 'Today'
        if (diffDays === 1) return 'Yesterday'
        if (diffDays < 7) return `${diffDays} days ago`
        if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`
        return `${Math.floor(diffDays / 30)} months ago`
      } catch (e) {
        return 'Unknown'
      }
    },


    async refreshWebsites() {
      await this.loadActiveProjects()
      await this.loadIncompleteInstallations() 
    },
    
    handleProjectSubmit(formData) {
      console.log('Creating project:', formData)
      this.showModal = false
    },
    
    handleWebsiteSelection(selectedSite) {
        console.log('Website selected:', selectedSite)
        
        const selectedDomain = this.extractDomainName(selectedSite.url || selectedSite.name);
        
        const existingWebsite = this.websites.find(website => {
          const websiteDomain = this.extractDomainName(website.domain || website.url);
          return websiteDomain.toLowerCase() === selectedDomain.toLowerCase();
        });
        
        const existingIncomplete = this.incompleteInstallations.find(installation => {
          const installationDomain = this.extractDomainName(installation.domain);
          return installationDomain.toLowerCase() === selectedDomain.toLowerCase();
        });
        
        if (existingWebsite) {
          console.log(`Project ${selectedSite.name} already exists in active projects.`);
          return; 
        }
        
        if (existingIncomplete) {
          console.log(`Project ${selectedSite.name} already exists in incomplete installations.`);
          return;
        }
        
        const newWebsite = {
          id: Date.now() + Math.random(),
          project_name: `${selectedSite.name} Project`,
          domain: selectedDomain,
          status: 'active',
          favicon: selectedSite.favicon || `https://www.google.com/s2/favicons?domain=${selectedDomain}&sz=32`,
          pixelStatus: { type: 'not-installed', text: 'Not Installed', iconPath: 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z' },
          seoStatus: { type: 'not-engaged', text: 'Not Engaged' },
          score: { type: 'poor', value: '0' },
          fixedIssues: '0',
          healthyPages: '0',
          timeSaved: '0 hours',
          pagesWithIssues: '0',
          lastAnalysis: 'Never',
          connectedData: { gsc: false, store: false },
          isRemoving: false
        };
        
        this.websites.unshift(newWebsite);
        console.log(`✅ New project ${selectedSite.name} added to dashboard!`);
        this.showNotification(`Project "${selectedSite.name}" added successfully!`, 'success');
      },

      extractDomainName(urlOrDomain) {
        if (!urlOrDomain) return '';
        
        let domain = urlOrDomain.trim();
        
        if (domain.includes('://')) {
          domain = domain.split('://')[1];
        }
        
        if (domain.startsWith('www.')) {
          domain = domain.substring(4);
        }
        
        if (domain.includes('/')) {
          domain = domain.split('/')[0];
        }
        
        if (domain.includes('?')) {
          domain = domain.split('?')[0];
        }
        
        return domain.toLowerCase();
      },


    async handleSiteAdded(newSite) {
      console.log('🆕 New site added from modal:', newSite);
      
      try {
        const newDomain = this.extractDomainName(newSite.url || newSite.name);
        
        const existingWebsite = this.websites.find(w => 
          this.extractDomainName(w.domain) === newDomain
        );
        
        const existingIncomplete = this.incompleteInstallations.find(installation => 
          this.extractDomainName(installation.domain) === newDomain
        );
        
        if (existingWebsite || existingIncomplete) {
          console.log(`Project ${newSite.name} already exists.`);
          return;
        }
        
        const newWebsite = {
          id: newSite.id, 
          project_name: newSite.name || `${newDomain} Project`,
          domain: newDomain,
          status: 'active',
          favicon: newSite.favicon || `https://www.google.com/s2/favicons?domain=${newDomain}&sz=32`,
          pixelStatus: { type: 'not-installed', text: 'Not Installed', iconPath: 'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z' },
          seoStatus: { type: 'not-engaged', text: 'Not Engaged' },
          score: { type: 'poor', value: '0' },
          fixedIssues: '0',
          healthyPages: '0',
          timeSaved: '0 hours',
          pagesWithIssues: '0',
          lastAnalysis: 'Never',
          connectedData: { gsc: false, store: false },
          isRemoving: false
        };
        
        this.websites.unshift(newWebsite);
        
        const existingModalSite = this.modalSites.find(site => 
          this.extractDomainName(site.url || site.name) === newDomain
        );
        
        if (!existingModalSite) {
          this.modalSites.push(newSite);
        }
        
        console.log(`✅ New project ${newSite.name} added to dashboard with ID:`, newWebsite.id);
        console.log('🔍 Current websites after adding:', this.websites.map(w => ({ id: w.id, name: w.project_name })));
        
        this.showNotification(`New project "${newSite.name}" added successfully!`, 'success');
        
        this.$nextTick(() => {
          this.$forceUpdate();
        });
        
      } catch (error) {
        console.error('Error adding new site:', error);
        this.showNotification(`Failed to add ${newSite.name}. Please try again.`, 'error');
      }
    },

    async removeWebsite(project) {
      const isIncompleteInstallation = project.status === 'incomplete_installation';
      
      if (isIncompleteInstallation) {
        const incompleteIndex = this.incompleteInstallations.findIndex(w => w.id === project.id);
        if (incompleteIndex !== -1) {
          const projectName = this.incompleteInstallations[incompleteIndex].project_name;
          
          if (confirm(`Are you sure you want to remove the incomplete installation for "${projectName}"? You can always start the installation again later.`)) {
            this.incompleteInstallations.splice(incompleteIndex, 1);
            
            this.clearInstallationProgress(project.websiteId);
            
            console.log(`Incomplete installation for ${projectName} removed successfully!`);
            alert(`Incomplete installation for ${projectName} has been removed.`);
          }
        }
      } else {
        const projectIndex = this.websites.findIndex(w => w.id === project.id);
        if (projectIndex !== -1) {
          const projectName = this.websites[projectIndex].project_name || this.websites[projectIndex].domain;
          
          if (confirm(`Are you sure you want to remove "${projectName}" from active projects? This will deactivate the project but not delete it permanently.`)) {
            try {
              this.websites[projectIndex].isRemoving = true;
              
              const response = await axios.put(`${this.apiConfig.baseUrl}/api/projects/${project.id}/deactivate`, {}, {
                headers: this.getApiHeaders()
              });
              
              console.log('Deactivate project response:', response.data);
              
              this.websites.splice(projectIndex, 1);
              console.log(`Project ${projectName} removed from active projects successfully!`);
              
              alert(`Project ${projectName} has been removed from active projects.`);
              
            } catch (error) {
              console.error('Error removing project from active:', error);
              
              if (this.websites[projectIndex]) {
                this.websites[projectIndex].isRemoving = false;
              }
              
              let errorMessage = `Failed to remove "${projectName}" from active projects. `;
              
              if (error.response) {
                switch (error.response.status) {
                  case 404:
                    errorMessage += 'Project not found.';
                    break;
                  case 401:
                    errorMessage += 'Authentication failed. Please log in again.';
                    this.handleAuthenticationError();
                    return;
                  case 403:
                    errorMessage += 'You do not have permission to modify this project.';
                    break;
                  case 409:
                    errorMessage += 'Project is already inactive.';
                    break;
                  case 500:
                    errorMessage += 'Server error occurred. Please try again later.';
                    break;
                  default:
                    errorMessage += `Error: ${error.response.data?.message || error.response.statusText}`;
                }
              } else if (error.request) {
                errorMessage += 'Network error. Please check your connection and try again.';
              } else {
                errorMessage += error.message;
              }
              
              alert(errorMessage);
            }
          }
        }
      }
    },

    openProject(project) {
      console.log('Opening project:', project.project_name || project.domain)
      
      // Here you would typically navigate to the project dashboard
      // For now, just show an alert
      alert(`Opening dashboard for ${project.project_name || project.domain}`)
      
      // You could use Vue Router to navigate:
      // this.$router.push(`/project/${project.id}`)
      
      // Or open in a new window:
      // window.open(`/project/${project.id}`, '_blank')
    },

    openSiteAudit(project) {
      console.log('Opening site audit for:', project.project_name || project.domain)
      
      // Here you would typically navigate to the site audit page
      alert(`Opening site audit for ${project.project_name || project.domain}`)
      
      // You could use Vue Router to navigate:
      // this.$router.push(`/audit/${project.id}`)
    },

    closeDropdown() {
    
    }
  },

  beforeUnmount() {
    if (this.seoPollingInterval) {
      clearInterval(this.seoPollingInterval);
      this.seoPollingInterval = null;
    }

    this.seoCalculationState = {
      isActive: false,
      websiteIds: [],
      projectData: null
    };
  },


  setup() {
    const activeTab = ref('websites')
    const domainInput = ref('')
    const showModal = ref(false)
    const showCreateFrozenModal = ref(false)

    const tabs = [
      { id: 'websites', name: 'Projects' }, 
      { id: 'local-seo', name: 'Local SEO' },
      { id: 'keyword-list', name: 'Keyword List' }
    ]

    const contentTools = [
      {
        id: 1,
        title: 'AI Content Writer',
        description: 'AI-driven crafted content that is both creative and engaging.',
        buttonText: 'Generate AI content'
      },
      {
        id: 2,
        title: 'Content Genius',
        description: 'Optimize the writing process with artificial intelligence.',
        buttonText: 'Optimize an article'
      },
      {
        id: 3,
        title: 'Onpage Audit',
        description: 'View the strengths and fix the weaknesses of your content.',
        buttonText: 'Audit a page'
      },
      {
        id: 4,
        title: 'Content Planner',
        description: 'Simplify keyword targeting, clustering, and content planning.',
        buttonText: 'Keyword clusters'
      }
    ]


    return {
      activeTab,
      domainInput,
      tabs,
      contentTools,
      showModal,
      showCreateFrozenModal
    }
  }
}
</script>

<style scoped>
.ai-section {
  border: 1px solid rgb(127, 78, 173);
}
</style>