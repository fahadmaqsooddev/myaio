<template>
  <OverlappingContentWrapper>
    <template #header>
      <!-- Top row with quotas and navigation items -->
      <div class="flex items-start">
        <div class="flex-1 flex flex-col gap-3 text-white">
          <!-- Dropdown Trigger - Now on the left -->
          <div class="flex items-center gap-2 text-brand-blue cursor-pointer text-sm">
            <span class="whitespace-nowrap">View MY AIO Quotas</span>
            <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="sort-down" class="w-3.5 h-3.5" fill="currentColor" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
              <path
                d="M182.6 470.6c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-9.2-9.2-11.9-22.9-6.9-34.9s16.6-19.8 29.6-19.8l256 0c12.9 0 24.6 7.8 29.6 19.8s2.2 25.7-6.9 34.9l-128 128z"
              />
            </svg>
          </div>
          <!-- Content Section -->
          <div class="text-2xl font-bold">MY AIO SEO Automation</div>
          <div class=" leading-relaxed text-sm w-1/2">
            Revolutionize your website maintenance with MY AIO's cutting-edge technology. 
            Seamlessly detect and resolve issues across your site, guaranteeing smooth 
            functionality and enhancing user satisfaction.
          </div>
          <button class="bg-brand-blue hover:bg-brand-blue-dark border-none px-5 py-2 self-start rounded-md cursor-pointer text-sm font-medium transition-all duration-200 active:translate-y-0.5" @click="showCreateModal = true">
            + Create
          </button>
        </div>
        <!-- Right navigation items -->
        <div class="flex items-center gap-6">
          <div  class="text-brand-blue  opacity-50 flex items-center gap-2 leading-5 bg-transparent cursor-pointer text-xs transition-colors duration-200"
            @click="handleKnowledgeBase"
          >
            <svg viewBox="0 0 448 512" fill="currentColor" width="12" height="14">
              <path d="M0 88C0 39.4 39.4 0 88 0L392 0c30.9 0 56 25.1 56 56l0 288c0 22.3-13.1 41.6-32 50.6l0 69.4 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24L80 512c-44.2 0-80-35.8-80-80c0-2.7 .1-5.4 .4-8L0 424 0 88zM80 400c-17.7 0-32 14.3-32 32s14.3 32 32 32l288 0 0-64L80 400zM48 358.7c9.8-4.3 20.6-6.7 32-6.7l312 0c4.4 0 8-3.6 8-8l0-288c0-4.4-3.6-8-8-8L88 48C65.9 48 48 65.9 48 88l0 270.7zM152 112l176 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-176 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm0 80l176 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-176 0c-13.3 0-24-10.7-24-24s10.7-24 24-24z"/>
            </svg>
            <span class="whitespace-nowrap">Knowledge Base</span>
          </div>
        </div>
      </div>
    </template>
    <template #content>
      <!-- Websites List Section -->
      <WebsitesList 
        :filteredWebsites="filteredWebsites"
        :incompleteInstallations="incompleteInstallations"
        :isLoading="isLoading"
        :error="error"
        :searchQuery="searchQuery"
        @update:searchQuery="searchQuery = $event"
        @refresh="handleRefresh"
        @show-frozen-modal="showCreateFrozenModal = true"
        @show-add-modal="showCreateModal = true"
        @continue-installation="handleContinueInstallation"
        @open-project="handleOpenProject"
        @open-site-audit="handleOpenSiteAudit"
        @remove-website="handleRemoveWebsite"
        @close-dropdown="handleCloseDropdown"
      />
    </template>
  </OverlappingContentWrapper>

  <!-- Create Frozen Modal -->
  <CreateFrozenModal v-model="showCreateFrozenModal" @freeze="handleFreezeFrozenSite" />
  
  <!-- Create Project Modal -->
  <CreateProjectModal 
    v-if="showCreateModal" 
    @closeModal="handleCloseCreateModal"
    @submit="handleCreateProject"
    :continueInstallation="continueInstallationData"
  />
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import WebsitesList from '../WebsitesList.vue'
import CreateFrozenModal from '@/components/common/CreateFrozenModal.vue'
import CreateProjectModal from '@/components/common/CreateProjectModal.vue'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import axios from 'axios'

const emit = defineEmits(['knowledge-base', 'scan-website', 'view-website', 'show-website-options', 'create-project'])

// --- State ---
const showCreateModal = ref(false)
const showCreateFrozenModal = ref(false)
const searchQuery = ref('')
const isLoading = ref(false)
const error = ref(null)
const continueInstallationData = ref(null) // Add continuation data state

// --- Websites Data ---
const websites = ref([])
const incompleteInstallations = ref([]) // Add incomplete installations tracking

// API configuration
const apiConfig = {
  baseUrl: (import.meta.env.VITE_API_BASE_URL ? new URL(import.meta.env.VITE_API_BASE_URL).origin : window.location.origin),
  endpoints: {
    activeProjects: '/api/projects/active',
    addProject: '/api/projects',
    toggleProjectStatus: '/api/projects'
  }
}

// Load websites data
onMounted(async () => {
  await loadWebsites()
  await loadIncompleteInstallations() // Load incomplete installations
})

// --- Computed ---
// Combine regular websites with incomplete installations (prevent duplicates)
const allProjects = computed(() => {
  const projectMap = new Map();
  
  // Add incomplete installations first
  incompleteInstallations.value.forEach(installation => {
    projectMap.set(installation.domain.toLowerCase(), installation);
  });
  
  // Add regular websites (but don't overwrite incomplete installations)
  websites.value.forEach(website => {
    const domain = website.domain.toLowerCase();
    if (!projectMap.has(domain)) {
      projectMap.set(domain, website);
    }
  });
  
  return Array.from(projectMap.values());
})

const filteredWebsites = computed(() => {
  const allProjectsList = allProjects.value;
  
  if (!searchQuery.value) {
    return allProjectsList;
  }
  
  const keyword = searchQuery.value.toLowerCase()
  return allProjectsList.filter(website => 
    website.domain.toLowerCase().includes(keyword) ||
    (website.project_name && website.project_name.toLowerCase().includes(keyword))
  )
})

const incompleteInstallationsComputed = computed(() => {
  return incompleteInstallations.value
})

// --- Methods ---
// --- Methods ---

// Get authentication token from localStorage
function getAuthToken() {
  const token = localStorage.getItem('token') || 
               localStorage.getItem('auth_token') || 
               localStorage.getItem('access_token');
  
  console.log('🔍 Token check:', {
    found: !!token,
    length: token?.length || 0,
    preview: token ? `${token.substring(0, 30)}...` : 'NOT FOUND'
  });
  
  return token;
}

// Get API headers with localStorage token
function getApiHeaders() {
  const token = getAuthToken();
  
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
}

// Check authentication
function isUserAuthenticated() {
  const token = getAuthToken();
  return !!token && token.length > 0;
}

// Transform project data from API (same as dashboard)
function transformProjectData(apiData) {
  if (!Array.isArray(apiData)) {
    return []
  }

  return apiData.map(item => {
    // Extract domain from URL or use direct domain field
    const domain = extractDomainFromItem(item);
    
    // Determine status-based styling
    const isActive = item.status === 'active'
    const pixelStatus = determinePixelStatus(item)
    const seoStatus = determineSeoStatus(item, isActive)
    const scoreData = determineScore(item)
    
    const transformedWebsite = {
      id: item.id || item.project_id || Date.now() + Math.random(),
      project_name: item.project_name || item.name || item.title,
      domain: domain,
      status: item.status || 'active',
      favicon: item.favicon || `https://www.google.com/s2/favicons?domain=${domain}&sz=32`,
      
      // Installation status
      installationStatus: { isIncomplete: false },
      
      // Pixel status based on project data
      pixelStatus: pixelStatus,
      
      // SEO engagement status
      seoStatus: seoStatus,
      
      // Project score
      score: scoreData,
      
      // Metrics with fallbacks
      fixedIssues: item.fixed_issues || item.issues_fixed || 0,
      healthyPages: item.healthy_pages || item.pages_healthy || 0,
      timeSaved: item.time_saved || formatTimeSaved(item.hours_saved) || '0 hours',
      pagesWithIssues: item.pages_with_issues || item.issues_count || 0,
      lastAnalysis: formatLastAnalysis(item.last_analysis || item.updated_at),
      
      // Connected services
      connectedData: {
        gsc: item.gsc_connected || item.google_search_console_connected || false,
        store: item.ecommerce_connected || item.store_connected || false
      },
      
      // UI state
      isRemoving: false
    }
    
    return transformedWebsite;
  })
}

// Helper functions (same as dashboard)
function extractDomainFromItem(item) {
  let domain = item.domain || item.url || item.website || item.project_url
  if (domain && domain.includes('://')) {
    domain = domain.replace(/^https?:\/\//, '').replace(/^www\./, '').split('/')[0]
  }
  return domain || 'Unknown Project'
}

function determinePixelStatus(item) {
  const isInstalled = item.pixel_installed || item.tracking_installed || item.myaio_pixel_active
  
  return {
    type: isInstalled ? 'installed' : 'not_installed',
    text: isInstalled ? 'Installed' : 'Not Installed',
    iconPath: 'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z'
  }
}

function determineSeoStatus(item, isActive) {
  const isEngaged = item.seo_engaged || item.optimization_active || isActive
  
  return {
    type: isEngaged ? 'engaged' : 'pending',
    text: isEngaged ? 'Engaged' : 'Pending'
  }
}

function determineScore(item) {
  let score = item.seo_score || item.performance_score || item.score || 0
  let scoreType = 'poor'
  
  if (score >= 80) scoreType = 'excellent'
  else if (score >= 60) scoreType = 'good'
  else if (score >= 40) scoreType = 'fair'
  
  return {
    type: scoreType,
    value: `${score}/100`
  }
}

function formatTimeSaved(hours) {
  if (!hours) return '0 hours'
  return hours === 1 ? '1 hour' : `${hours} hours`
}

function formatLastAnalysis(dateString) {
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
}

async function loadWebsites() {
  isLoading.value = true
  error.value = null

  try {
    // Check authentication first
    if (!isUserAuthenticated()) {
      throw new Error('User is not authenticated. Please log in again.');
    }

    console.log('🚀 Making API call to load active projects...');
    const response = await axios.get(`${apiConfig.baseUrl}${apiConfig.endpoints.activeProjects}`, {
      headers: getApiHeaders()
    });
    
    console.log('Active Projects API Response:', response.data)
    
    // Handle different response structures
    let projectsData = []
    
    if (response.data) {
      if (response.data.data && Array.isArray(response.data.data)) {
        // Laravel-style response: { data: [...], meta: {...} }
        projectsData = response.data.data
      } else if (Array.isArray(response.data)) {
        // Direct array response
        projectsData = response.data
      } else if (response.data.projects && Array.isArray(response.data.projects)) {
        // Nested projects array
        projectsData = response.data.projects
      } else if (typeof response.data === 'object' && response.data.id) {
        // Single project object
        projectsData = [response.data]
      } else {
        console.warn('Unexpected API response format:', response.data)
        projectsData = []
      }
    }
    
    websites.value = transformProjectData(projectsData)
    
    console.log('Processed active projects:', websites.value)
    
  } catch (err) {
    console.error('Failed to load active projects:', err)
    
    // Handle authentication errors first
    if (err.response?.status === 401) {
      error.value = 'Authentication failed. Please log in again.'
      return;
    }
    
    // Set specific error messages
    if (err.response) {
      switch (err.response.status) {
        case 404:
          error.value = 'Active projects endpoint not found. Please check the API configuration.'
          break
        case 500:
          error.value = 'Server error occurred while fetching projects. Please try again later.'
          break
        case 403:
          error.value = 'Access forbidden. You may not have permission to view this data.'
          break
        default:
          error.value = `HTTP Error ${err.response.status}: ${err.response.statusText}`
      }
    } else if (err.request) {
      error.value = 'Network error. Please check your internet connection and try again.'
    } else {
      error.value = `Error: ${err.message}`
    }
    
    websites.value = []
  } finally {
    isLoading.value = false
  }
}

// Load incomplete installations from localStorage
async function loadIncompleteInstallations() {
  try {
    const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
    
    // Clear existing incomplete installations to prevent duplicates
    incompleteInstallations.value = [];
    
    const incompleteProjects = Object.values(savedProgress)
      .filter(progress => progress.isIncomplete)
      .reduce((unique, progress) => {
        // Use domain as unique key to prevent duplicates
        const domain = progress.projectMetadata?.domain || progress.websiteDomain;
        if (domain && !unique.some(p => p.domain === domain)) {
          unique.push({
            id: `incomplete_${progress.websiteId}`,
            websiteId: progress.websiteId,
            project_name: progress.projectMetadata?.name || progress.websiteName,
            domain: domain,
            status: 'incomplete_installation',
            favicon: progress.projectMetadata?.favicon || `https://www.google.com/s2/favicons?domain=${domain}&sz=32`,
            
            // Installation status for UI
            installationStatus: {
              isIncomplete: true,
              nextStep: progress.nextStep || 1,
              step0Completed: progress.stepStatus?.step0Completed || false,
              step1Completed: progress.stepStatus?.step1Completed || false,
              step2Completed: progress.stepStatus?.step2Completed || false,
              websiteData: progress.websiteData,
              timestamp: progress.timestamp
            },
            
            // Default project metrics for incomplete installations
            pixelStatus: { 
              type: 'not_installed', 
              text: 'Installation Incomplete', 
              iconPath: 'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z' 
            },
            seoStatus: { type: 'pending', text: 'Setup Required' },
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
    
    incompleteInstallations.value = incompleteProjects;
    
    console.log('📋 Loaded incomplete installations:', incompleteInstallations.value);
    
  } catch (error) {
    console.error('Error loading incomplete installations:', error);
    incompleteInstallations.value = [];
  }
}

async function handleRefresh() {
  await loadWebsites()
  await loadIncompleteInstallations() // Also refresh incomplete installations
}

function handleContinueInstallation(website) {
  console.log('Continue installation for:', website)
  
  // Check if this is from incomplete installations or regular website
  const isIncompleteInstallation = website.status === 'incomplete_installation';
  
  if (isIncompleteInstallation) {
    console.log('🔄 Continuing incomplete installation for:', website.project_name);
    
    // Set continuation data for modal with proper structure
    continueInstallationData.value = {
      isIncomplete: true,
      nextStep: website.installationStatus.nextStep || 1,
      step0Completed: website.installationStatus.step0Completed || false,
      step1Completed: website.installationStatus.step1Completed || false,
      step2Completed: website.installationStatus.step2Completed || false,
      websiteId: website.websiteId,
      websiteName: website.project_name,
      websiteDomain: website.domain,
      websiteData: website.installationStatus.websiteData,
      timestamp: website.installationStatus.timestamp,
      
      // Project metadata for the modal
      projectMetadata: {
        name: website.project_name,
        domain: website.domain,
        favicon: website.favicon
      }
    };
    
    console.log('🔄 Continue installation data:', continueInstallationData.value);
  } else {
    // Regular website installation status check
    const installationStatus = checkWebsiteInstallationStatus(website);
    
    if (installationStatus.isIncomplete) {
      continueInstallationData.value = {
        ...installationStatus,
        websiteId: website.id,
        websiteName: website.domain || website.project_name,
        websiteDomain: website.domain
      };
    }
  }
  
  // Open the modal for continuation
  showCreateModal.value = true;
}

// Helper method to check website installation status (from your dashboard)
function checkWebsiteInstallationStatus(website) {
  try {
    const savedProgress = JSON.parse(localStorage.getItem('installationProgress') || '{}');
    
    // Try different ID formats that might be stored
    const possibleIds = [
      website.id,
      website.website_id,
      website.project_id,
      website.apiWebsiteId
    ].filter(Boolean);
    
    for (const id of possibleIds) {
      const progress = savedProgress[id];
      if (progress) {
        // Check if installation is incomplete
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
}

function handleOpenProject(website) {
  console.log('Open project:', website)
  emit('view-website', website)
}

function handleOpenSiteAudit(website) {
  console.log('Open site audit:', website)
  emit('scan-website', website)
}

async function handleRemoveWebsite(website) {
  if (website.isRemoving) return

  const isIncompleteInstallation = website.status === 'incomplete_installation';
  const projectName = website.project_name || website.domain;
  
  if (isIncompleteInstallation) {
    // Handle removal of incomplete installation
    if (confirm(`Are you sure you want to remove the incomplete installation for "${projectName}"? You can always start the installation again later.`)) {
      const incompleteIndex = incompleteInstallations.value.findIndex(w => w.id === website.id);
      if (incompleteIndex !== -1) {
        // Remove from incomplete installations
        incompleteInstallations.value.splice(incompleteIndex, 1);
        
        // Clear from localStorage
        clearInstallationProgress(website.websiteId);
        
        console.log(`Incomplete installation for ${projectName} removed successfully!`);
      }
    }
  } else {
    // Handle removal of regular active project
    if (confirm(`Are you sure you want to remove "${projectName}" from active projects? This will deactivate the project but not delete it permanently.`)) {
      try {
        website.isRemoving = true;
        
        // Call API to deactivate project using PUT method
        const response = await axios.put(`${apiConfig.baseUrl}/api/projects/${website.id}/deactivate`, {}, {
          headers: getApiHeaders()
        });
        
        console.log('Deactivate project response:', response.data);
        
        // Remove from local array after successful API call
        const index = websites.value.findIndex(w => w.id === website.id);
        if (index > -1) {
          websites.value.splice(index, 1);
        }
        
        console.log(`Project ${projectName} removed from active projects successfully!`);
        
      } catch (error) {
        console.error('Error removing project from active:', error);
        
        // Remove loading state
        website.isRemoving = false;
        
        let errorMessage = `Failed to remove "${projectName}" from active projects. `;
        
        if (error.response) {
          switch (error.response.status) {
            case 404:
              errorMessage += 'Project not found.';
              break;
            case 401:
              errorMessage += 'Authentication failed. Please log in again.';
              break;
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
        
        error.value = errorMessage;
      }
    }
  }
}

// Helper method to clear installation progress
function clearInstallationProgress(websiteId) {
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
}

function handleCloseDropdown() {
  // Handle any cleanup needed when dropdown closes
}

function handleKnowledgeBase() {
  emit('knowledge-base')
}

function handleCloseCreateModal() {
  showCreateModal.value = false
  continueInstallationData.value = null // Clear continuation data when modal closes
}

function handleCreateProject(projectData) {
  console.log('Creating project with data:', projectData)
  emit('create-project', projectData)
  showCreateModal.value = false
  continueInstallationData.value = null // Clear continuation data
  // Refresh the websites list after creating a new project
  handleRefresh()
}

function handleFreezeFrozenSite(data) {
  console.log('Frozen site data:', data)
  showCreateFrozenModal.value = false
}
</script>

<style scoped>
/* Custom colors for the specific blue shades */
.text-brand-blue {
  color: #34aef3;
}

.bg-brand-blue {
  background-color: #34aef3;
}

.hover\:bg-brand-blue-dark:hover {
  background-color: #2c96d4;
}

.hover\:text-brand-blue-dark:hover {
  color: #2c96d4;
}

.custom-close-icon {
  position: absolute;
  right: -45px;
  top: -21px;
  font-size: 21px;
  font-weight: 700;
  opacity: 0.8;
  color: #fff !important;
  background: none;
  z-index: 50;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

.custom-close-icon:hover {
  opacity: 1;
}

::v-deep(.custom-modal .ant-modal-close) {
  display: none;
}

::v-deep(.ant-modal-close:hover),
::v-deep(.ant-modal-close:active) {
  background: unset !important;
}

.continue-disabled {
  background: linear-gradient(0deg, rgba(0, 0, 0, 0.17), rgba(0, 0, 0, 0.17)), rgb(45, 108, 202) !important;
  opacity: 1 !important;
}
</style>