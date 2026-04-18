<template>
  <div class="min-h-screen ">
    <!-- Dark Header Section -->
    <div class=" text-white px-8 py-16 min-h-[400px]">
      <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold mb-6">Outreach campaigns</h1>
        <div class="text-gray-300 text-lg mb-8 leading-relaxed">
          <div class="mb-2">Streamline link prospecting, campaign management, and outreach.</div>
          <div>Find bloggers and publishers in record time.</div>
        </div>
        
        <!-- Create Campaign Button -->
        <button 
          @click="showCreateModal = true"
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition-colors duration-200 flex items-center gap-3 mb-12"
        >
          <span>Create new campaigns</span>
          <i class="fas fa-arrow-right text-sm"></i>
        </button>
        
        <!-- Action Links -->
        <div class="flex items-center gap-12 relative">
          <div 
            class="flex items-center gap-3 text-blue-400 hover:text-blue-300 cursor-pointer transition-colors manage-emails-trigger"
            @click="toggleManageEmailsDropdown"
            ref="manageEmailsLink"
          >
            <i class="fas fa-cog"></i>
            <span>Manage connected emails</span>
          </div>
          <div 
            @click="showGlobalBlacklist = true"
            class="flex items-center gap-3 text-blue-400 hover:text-blue-300 cursor-pointer transition-colors"
          >
            <i class="fas fa-ban"></i>
            <span>Global blacklist</span>
          </div>
          <!-- Dropdown for Manage Connected Emails -->
          <teleport to="body">
            <div v-if="showManageEmails" :style="manageEmailsDropdownStyle" class="absolute bg-white border border-gray-200 rounded-xl shadow-xl z-[9999] w-[370px] email-manage-dropdown">
              <div class="px-6 pt-4 pb-2 border-b border-gray-100">
                <div class="text-xs text-gray-500">Connected email accounts: {{ connectedEmails.length }} of 8</div>
              </div>
              <div class="px-6 py-2">
                <div v-if="connectedEmails.length > 0">
                  <table class="min-w-full text-sm">
                    <thead class=" bg-gray-100">
                      <tr>
                        <th class="text-left font-semibold text-gray-500 pb-2">EMAIL</th>
                        <th class="text-left font-semibold text-gray-500 pb-2">STATUS</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(email, idx) in connectedEmails" :key="email.address" class="border-b last:border-b-0">
                        <td class="py-2 text-gray-900">{{ email.address }}</td>
                        <td class="py-2 flex items-center gap-2">
                          <span class="inline-flex items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500 mr-1"></span>
                            <span class="text-green-600 font-medium">Connected</span>
                          </span>
                        </td>
                        <td class="py-2 text-right relative">
                          <button 
                            @click="showEmailMenu(idx)" 
                            class="p-1 hover:bg-gray-100 rounded-full focus:outline-none email-tooltip-trigger"
                          >
                            <font-awesome-icon :icon="['fas', 'ellipsis-v']" class="text-gray-500 text-lg" />
                          </button>
                          <div 
                            v-if="emailMenuOpen === idx" 
                            class="absolute right-0 top-8 w-20 bg-white border border-gray-200 rounded-md shadow-lg z-[9999] email-dropdown"
                          >
                            <button 
                              @click.stop="deleteEmail(idx)" 
                              class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-50 text-sm rounded-md"
                            >
                              Delete
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div v-else class="py-4 text-center text-gray-400">
                  No connected emails.
                </div>
                <button class="mt-2 text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1" @click="addNewEmail">
                  <i class="fas fa-plus text-xs"></i> + Add new email
                </button>
              </div>
            </div>
          </teleport>
        </div>
      </div>
    </div>

    <!-- White Content Section -->
    <div class="bg-white min-h-screen">
      <div class="max-w-7xl mx-auto px-8 py-8 ">
       

        <!-- Table Container -->
        <div class="border border-gray-200 rounded-md overflow-hidden bg-white">
             <!-- Filters Row -->
        <div class="flex items-center justify-between py-2 px-4 ">
          <div class="flex items-center gap-4">
            <!-- Campaign Filter -->
            <div class="relative" ref="campaignDropdown">
              <button 
                @click="toggleDropdown('campaign')"
                class="flex items-center gap-2 px-4 py-2.5 border border-gray-300 rounded-md text-gray-600 hover:border-gray-400 transition-colors bg-white text-sm"
              >
                <i class="fas fa-search text-gray-400 text-xs"></i>
                <span>Campaign</span>
                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
              </button>
              <transition name="dropdown">
                <div v-if="dropdownStates.campaign" class="absolute top-full left-0 mt-1 w-64 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                  <div class="p-3">
                    <input 
                      v-model="filters.campaign"
                      type="text" 
                      placeholder="Search campaigns..."
                      class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                    >
                  </div>
                </div>
              </transition>
            </div>

            <!-- Status Filter -->
            <div class="relative" ref="statusDropdown">
              <button 
                @click="toggleDropdown('status')"
                class="flex items-center gap-2 px-4 py-2.5 border border-gray-300 rounded-md text-gray-600 hover:border-gray-400 transition-colors bg-white text-sm"
              >
                <span>Status</span>
                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
              </button>
              <transition name="dropdown">
                <div v-if="dropdownStates.status" class="absolute top-full left-0 mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                  <div class="py-1">
                    <div @click="handleFilterChange('status', '')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">All Status</div>
                    <div @click="handleFilterChange('status', 'Active')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Active</div>
                    <div @click="handleFilterChange('status', 'Paused')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Paused</div>
                    <div @click="handleFilterChange('status', 'Completed')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Completed</div>
                  </div>
                </div>
              </transition>
            </div>

            <!-- Response Rate Filter -->
            <div class="relative" ref="responseRateDropdown">
              <button 
                @click="toggleDropdown('responseRate')"
                class="flex items-center gap-2 px-4 py-2.5 border border-gray-300 rounded-md text-gray-600 hover:border-gray-400 transition-colors bg-white text-sm"
              >
                <span>Resp. Rate</span>
                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
              </button>
              <transition name="dropdown">
                <div v-if="dropdownStates.responseRate" class="absolute top-full left-0 mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                  <div class="py-1">
                    <div @click="handleFilterChange('responseRate', '')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">All Rates</div>
                    <div @click="handleFilterChange('responseRate', 'high')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">High (25%+)</div>
                    <div @click="handleFilterChange('responseRate', 'medium')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Medium (15-25%)</div>
                    <div @click="handleFilterChange('responseRate', 'low')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Low (&lt;15%)</div>
                  </div>
                </div>
              </transition>
            </div>

            <!-- Folder Filter -->
            <div class="relative" ref="folderDropdown">
              <button 
                @click="toggleDropdown('folder')"
                class="flex items-center gap-2 px-4 py-2.5 border border-gray-300 rounded-md text-gray-600 hover:border-gray-400 transition-colors bg-white text-sm"
              >
                <span>Folder</span>
                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
              </button>
              <transition name="dropdown">
                <div v-if="dropdownStates.folder" class="absolute top-full left-0 mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                  <div class="py-1">
                    <div @click="handleFilterChange('folder', '')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">All Folders</div>
                    <div @click="handleFilterChange('folder', 'General')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">General</div>
                    <div @click="handleFilterChange('folder', 'Health')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Health</div>
                    <div @click="handleFilterChange('folder', 'Finance')" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Finance</div>
                  </div>
                </div>
              </transition>
            </div>

            <!-- More Filters Button -->
            <button class="flex items-center gap-2 px-4 py-2.5 text-gray-600 hover:text-gray-800 transition-colors text-sm">
              <i class="fas fa-plus text-xs"></i>
              <span>More filters</span>
            </button>
          </div>

          <!-- Manage Folders -->
          <button 
            @click="showManageFolders = true"
            class="flex items-center gap-2 px-2 py-2.5 border border-gray-400 rounded-lg text-gray-600 hover:text-gray-800 transition-colors text-sm"
          >
            <i class="fas fa-folder text-gray-500"></i>
            <span>Manage folders</span>
          </button>
        </div>
          <div class="overflow-x-auto">
            <table class="w-full">
                
              <!-- Table Header -->
              <thead class="bg-gray-50">
                <tr class="border-b border-gray-200">
                  <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-64">
                    <div class="leading-tight">CAMPAIGN /<br>START DATE</div>
                  </th>
                  <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    STATUS
                  </th>
                  <th 
                    @click="handleSort('opportunitiesDiscovered')"
                    class="px-6 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors w-32"
                  >
                    <div class="flex items-center justify-end gap-1">
                      <div class="leading-tight">OPPORTUNITIES<br>DISCOVERED</div>
                      <div class="flex flex-col ml-1">
                        <i class="fas fa-caret-up text-xs -mb-1" :class="{ 'text-blue-600': sortConfig.key === 'opportunitiesDiscovered' && sortConfig.direction === 'asc' }"></i>
                        <i class="fas fa-caret-down text-xs" :class="{ 'text-blue-600': sortConfig.key === 'opportunitiesDiscovered' && sortConfig.direction === 'desc' }"></i>
                      </div>
                    </div>
                  </th>
                  <th 
                    @click="handleSort('emailed')"
                    class="px-6 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors w-24"
                  >
                    <div class="flex items-center justify-end gap-1">
                      <span>EMAILED</span>
                      <div class="flex flex-col ml-1">
                        <i class="fas fa-caret-up text-xs -mb-1" :class="{ 'text-blue-600': sortConfig.key === 'emailed' && sortConfig.direction === 'asc' }"></i>
                        <i class="fas fa-caret-down text-xs" :class="{ 'text-blue-600': sortConfig.key === 'emailed' && sortConfig.direction === 'desc' }"></i>
                      </div>
                    </div>
                  </th>
                  <th 
                    @click="handleSort('receivedReplies')"
                    class="px-6 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors w-28"
                  >
                    <div class="flex items-center justify-end gap-1">
                      <div class="leading-tight">RECEIVED<br>REPLIES</div>
                      <div class="flex flex-col ml-1">
                        <i class="fas fa-caret-up text-xs -mb-1" :class="{ 'text-blue-600': sortConfig.key === 'receivedReplies' && sortConfig.direction === 'asc' }"></i>
                        <i class="fas fa-caret-down text-xs" :class="{ 'text-blue-600': sortConfig.key === 'receivedReplies' && sortConfig.direction === 'desc' }"></i>
                      </div>
                    </div>
                  </th>
                  <th 
                    @click="handleSort('responseRate')"
                    class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors w-28"
                  >
                    <div class="flex items-center justify-center gap-1">
                      <div class="leading-tight">RESPONSE<br>RATE</div>
                      <div class="flex flex-col ml-1">
                        <i class="fas fa-caret-up text-xs -mb-1" :class="{ 'text-blue-600': sortConfig.key === 'responseRate' && sortConfig.direction === 'asc' }"></i>
                        <i class="fas fa-caret-down text-xs" :class="{ 'text-blue-600': sortConfig.key === 'responseRate' && sortConfig.direction === 'desc' }"></i>
                      </div>
                    </div>
                  </th>
                  <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    KEYWORDS
                  </th>
                  <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">
                    Domains
                  </th>
                  <th class="px-6 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                    FOLDER
                  </th>
                  <th class="px-6 py-2 w-12"></th>
                </tr>
              </thead>
              
              <!-- Table Body -->
              <tbody class="bg-white">
                <!-- Empty State -->
                <tr v-if="paginatedCampaigns.length === 0">
                  <td colspan="10" class="px-6 py-10 text-center">
                    <div class="flex flex-col items-center justify-center">
                      <div class="w-16 h-16 mb-6 flex items-center justify-center">
                        <!-- Empty folder icon matching the original -->
                        <svg class="w-12 h-12 text-gray-300" viewBox="0 0 64 41" fill="none">
                          <g transform="translate(0 1)" fill="none" fillRule="evenodd">
                            <ellipse className="fill-current" cx="32" cy="33" rx="32" ry="7" fill="#f3f4f6"></ellipse>
                            <g className="fill-current" fillRule="nonzero" fill="#d1d5db">
                              <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path>
                              <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"></path>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <div class="text-gray-400 text-base">No data</div>
                    </div>
                  </td>
                </tr>
                
                <!-- Campaign Rows -->
                <tr v-for="campaign in paginatedCampaigns" :key="campaign.id" class="hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-b-0">
                  <!-- Campaign Name & Start Date -->
                  <td class="px-6 py-4">
                    <div>
                      <div class="font-medium text-gray-900 mb-1 text-sm">{{ campaign.name }}</div>
                      <div class="text-xs text-gray-500">{{ formatDate(campaign.startDate) }}</div>
                    </div>
                  </td>
                  
                  <!-- Status -->
                  <td class="px-6 py-4 text-center">
                    <span 
                      class="inline-flex px-2 py-1 text-xs font-medium rounded-full"
                      :class="getStatusClass(campaign.status)"
                    >
                      {{ campaign.status }}
                    </span>
                  </td>
                  
                  <!-- Opportunities Discovered -->
                  <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                    {{ campaign.opportunitiesDiscovered.toLocaleString() }}
                  </td>
                  
                  <!-- Emailed -->
                  <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                    {{ campaign.emailed.toLocaleString() }}
                  </td>
                  
                  <!-- Received Replies -->
                  <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                    {{ campaign.receivedReplies.toLocaleString() }}
                  </td>
                  
                  <!-- Response Rate -->
                  <td class="px-6 py-4 text-center">
                    <span class="text-sm font-medium text-gray-900">
                      {{ campaign.responseRate }}%
                    </span>
                  </td>
                  
                  <!-- Keywords -->
                  <td class="px-6 py-4 text-center">
                    <div class="flex flex-wrap gap-1 justify-center">
                      <span 
                        v-for="keyword in campaign.keywords.slice(0, 2)" 
                        :key="keyword"
                        class="inline-flex px-2 py-1 text-xs bg-blue-50 text-blue-700 rounded border border-blue-100"
                      >
                        {{ keyword }}
                      </span>
                      <span v-if="campaign.keywords.length > 2" class="text-xs text-gray-500">
                        +{{ campaign.keywords.length - 2 }}
                      </span>
                    </div>
                  </td>
                  
                  <!-- Domains -->
                  <td class="px-6 py-4 text-center">
                    <div class="flex flex-wrap gap-1 justify-center">
                      <span 
                        v-for="domain in campaign.domains.slice(0, 2)" 
                        :key="domain"
                        class="inline-flex px-2 py-1 text-xs bg-green-50 text-green-700 rounded border border-green-100"
                      >
                        {{ domain }}
                      </span>
                      <span v-if="campaign.domains.length > 2" class="text-xs text-gray-500">
                        +{{ campaign.domains.length - 2 }}
                      </span>
                    </div>
                  </td>
                  
                  <!-- Folder -->
                  <td class="px-6 py-4 text-center text-sm text-gray-900">
                    {{ campaign.folder }}
                  </td>
                  
                  <!-- Actions -->
                  <td class="px-6 py-4 text-center">
                    <div class="relative">
                      <button 
                        @click="toggleActionDropdown(campaign.id)"
                        class="text-gray-400 hover:text-gray-600 transition-colors p-1"
                      >
                        <i class="fas fa-ellipsis-v"></i>
                      </button>
                      <transition name="dropdown">
                        <div v-if="actionDropdownOpen === campaign.id" class="absolute right-0 top-full mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                          <div class="py-1">
                            <div @click="editCampaign(campaign)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Edit Campaign</div>
                            <div @click="duplicateCampaign(campaign)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">Duplicate</div>
                            <div @click="pauseCampaign(campaign)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">
                              {{ campaign.status === 'Active' ? 'Pause' : 'Resume' }}
                            </div>
                            <div @click="deleteCampaign(campaign)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-red-600">Delete</div>
                          </div>
                        </div>
                      </transition>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Footer -->
        <div class="flex items-center justify-between mt-6">
          <div class="text-sm  text-gray-500">
            {{ getPaginationText() }}
          </div>
          
          <div class="flex items-center gap-3">
          
            
           
            
            <!-- Page Size Selector -->
            <div class="relative ml-6" ref="pageSizeDropdown">
              <button 
                @click="toggleDropdown('pageSize')"
                class="flex items-center gap-2 px-3 py-1 text-sm border border-gray-300 text-gray-600 hover:text-gray-800 transition-colors"
              >
                <span>{{ pageSize }} / page</span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
              </button>
              <transition name="dropdown">
                <div v-if="dropdownStates.pageSize" class="absolute right-0 top-full mt-1 w-32 bg-white border border-gray-400 rounded-md shadow-lg z-20">
                  <div class="py-1">
                    <div @click="changePageSize(10)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">10 / page</div>
                    <div @click="changePageSize(25)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">25 / page</div>
                    <div @click="changePageSize(50)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">50 / page</div>
                  </div>
                </div>
              </transition>
            </div>
          </div>
        </div>
      </div>
    </div>

  
    <!-- Compaign modal -->
    <CreateCampaignModal :is-visible="showCreateModal"
      @close="handleModalClose" @submit="handleCreateCampaignSubmit" />
    <AddEmailAccountModal v-model="showAddEmailModal" @close="showAddEmailModal = false" @add-email="handleAddEmail" />
    <GlobalBlackListModal
      v-model="showGlobalBlacklist"
      :initial-domains="globalBlacklistDomains"
      @update="handleUpdateGlobalBlacklist"
      @import-csv="handleImportGlobalBlacklistCSV"
    />
    <ManageFolderModal v-model="showManageFolders" />
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted, onBeforeUnmount, nextTick } from 'vue';
import CreateCampaignModal from '../../common/CreateCampaignModal.vue';
import AddEmailAccountModal from '@/components/common/AddEmailAccountModal.vue';
import GlobalBlackListModal from '@/components/common/GlobalBlackListModal.vue';
import ManageFolderModal from '@/components/common/ManageFolderModal.vue';
// State
const campaigns = ref([]);
const filteredCampaigns = ref([]);

// Modal states
const showCreateModal = ref(false);
const showGlobalBlacklist = ref(false);
const showManageFolders = ref(false);
const showManageEmails = ref(false);
const showAddEmailModal = ref(false);
const manageEmailsLink = ref(null);
const manageEmailsDropdownStyle = ref({});

// Dropdown states
const dropdownStates = reactive({
  campaign: false,
  status: false,
  responseRate: false,
  folder: false,
  pageSize: false
});

// Action dropdown
const actionDropdownOpen = ref(null);

// Filters
const filters = reactive({
  campaign: '',
  status: '',
  responseRate: '',
  folder: ''
});

// Sorting
const sortConfig = reactive({
  key: null,
  direction: 'asc'
});

// Pagination
const currentPage = ref(1);
const pageSize = ref(10);

// New campaign form
const newCampaign = reactive({
  name: '',
  keywords: '',
  domains: '',
  folder: 'General'
});

// Computed
const totalPages = computed(() => {
  return Math.ceil(filteredCampaigns.value.length / pageSize.value) || 1;
});

const paginatedCampaigns = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value;
  const end = start + pageSize.value;
  return filteredCampaigns.value.slice(start, end);
});

// Watch
watch(
  filters,
  () => {
    applyFilters();
  },
  { deep: true }
);

// Lifecycle
onMounted(() => {
  filteredCampaigns.value = [...campaigns.value];
  document.addEventListener('click', handleClickOutside);
  document.addEventListener('click', handleManageEmailsOutsideClick);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
  document.removeEventListener('click', handleManageEmailsOutsideClick);
});

// Methods
function applyFilters() {
  let filtered = campaigns.value.filter(campaign => {
    return (
      (!filters.campaign || campaign.name.toLowerCase().includes(filters.campaign.toLowerCase())) &&
      (!filters.status || campaign.status === filters.status) &&
      (!filters.folder || campaign.folder === filters.folder)
    );
  });

  if (filters.responseRate) {
    filtered = filtered.filter(campaign => {
      switch (filters.responseRate) {
        case 'high': return campaign.responseRate >= 25;
        case 'medium': return campaign.responseRate >= 15 && campaign.responseRate < 25;
        case 'low': return campaign.responseRate < 15;
        default: return true;
      }
    });
  }

  filteredCampaigns.value = filtered;
  currentPage.value = 1;
}

function toggleDropdown(dropdown) {
  Object.keys(dropdownStates).forEach(key => {
    if (key !== dropdown) {
      dropdownStates[key] = false;
    }
  });
  dropdownStates[dropdown] = !dropdownStates[dropdown];
  actionDropdownOpen.value = null;
  emailMenuOpen.value = null;
}

const handleModalClose = () => {
  showCreateModal.value = false
}

function toggleActionDropdown(campaignId) {
  Object.keys(dropdownStates).forEach(key => {
    dropdownStates[key] = false;
  });
  actionDropdownOpen.value = actionDropdownOpen.value === campaignId ? null : campaignId;
  emailMenuOpen.value = null;
}

function handleClickOutside(event) {
  // Check if click is outside any dropdown or email menu
  const isClickInsideDropdown = event.target.closest('.relative');
  const isClickInsideEmailDropdown = event.target.closest('.email-dropdown');
  const isClickInsideEmailTrigger = event.target.closest('.email-tooltip-trigger');
  
  if (!isClickInsideDropdown && !isClickInsideEmailDropdown && !isClickInsideEmailTrigger) {
    Object.keys(dropdownStates).forEach(key => {
      dropdownStates[key] = false;
    });
    actionDropdownOpen.value = null;
    emailMenuOpen.value = null;
  }
}

function handleFilterChange(filterType, value) {
  filters[filterType] = value;
  dropdownStates[filterType] = false;
}

function handleSort(key) {
  let direction = 'asc';
  if (sortConfig.key === key && sortConfig.direction === 'asc') {
    direction = 'desc';
  }
  sortConfig.key = key;
  sortConfig.direction = direction;

  filteredCampaigns.value.sort((a, b) => {
    if (direction === 'asc') {
      return a[key] > b[key] ? 1 : -1;
    }
    return a[key] < b[key] ? 1 : -1;
  });
}

function goToPage(page) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
}

function changePageSize(size) {
  pageSize.value = size;
  currentPage.value = 1;
  dropdownStates.pageSize = false;
}

function getPaginationText() {
  if (filteredCampaigns.value.length === 0) {
    return '0 - 0 of 0 results shown';
  }
  const start = (currentPage.value - 1) * pageSize.value + 1;
  const end = Math.min(currentPage.value * pageSize.value, filteredCampaigns.value.length);
  return `${start} - ${end} of ${filteredCampaigns.value.length} results shown`;
}

function createCampaign() {
  const campaign = {
    id: campaigns.value.length + 1,
    name: newCampaign.name,
    startDate: new Date().toISOString().split('T')[0],
    status: 'Active',
    opportunitiesDiscovered: Math.floor(Math.random() * 200) + 50,
    emailed: Math.floor(Math.random() * 100) + 20,
    receivedReplies: Math.floor(Math.random() * 30) + 5,
    responseRate: (Math.random() * 30 + 10).toFixed(1),
    keywords: newCampaign.keywords.split(',').map(k => k.trim()).filter(k => k),
    domains: newCampaign.domains.split(',').map(d => d.trim()).filter(d => d),
    folder: newCampaign.folder
  };
  campaigns.value.push(campaign);
  applyFilters();
  showCreateModal.value = false;
  newCampaign.name = '';
  newCampaign.keywords = '';
  newCampaign.domains = '';
  newCampaign.folder = 'General';
}

function editCampaign(campaign) {
  console.log('Edit campaign:', campaign);
  actionDropdownOpen.value = null;
}

function duplicateCampaign(campaign) {
  const duplicated = {
    ...campaign,
    id: campaigns.value.length + 1,
    name: `${campaign.name} (Copy)`,
    startDate: new Date().toISOString().split('T')[0],
    opportunitiesDiscovered: 0,
    emailed: 0,
    receivedReplies: 0,
    responseRate: 0
  };
  campaigns.value.push(duplicated);
  applyFilters();
  actionDropdownOpen.value = null;
}

function pauseCampaign(campaign) {
  const index = campaigns.value.findIndex(c => c.id === campaign.id);
  if (index !== -1) {
    campaigns.value[index].status = campaign.status === 'Active' ? 'Paused' : 'Active';
    applyFilters();
  }
  actionDropdownOpen.value = null;
}

function deleteCampaign(campaign) {
  if (confirm('Are you sure you want to delete this campaign?')) {
    const index = campaigns.value.findIndex(c => c.id === campaign.id);
    if (index !== -1) {
      campaigns.value.splice(index, 1);
      applyFilters();
    }
  }
  actionDropdownOpen.value = null;
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

function getStatusClass(status) {
  switch (status) {
    case 'Active':
      return 'bg-green-100 text-green-800';
    case 'Paused':
      return 'bg-yellow-100 text-yellow-800';
    case 'Completed':
      return 'bg-blue-100 text-blue-800';
    default:
      return 'bg-gray-100 text-gray-800';
  }
}

// Email management
const connectedEmails = ref([
  { address: 'zulqarnain@myaio.com' }
]);
const emailMenuOpen = ref(null);

function showEmailMenu(idx) {
  // Close other dropdowns first
  Object.keys(dropdownStates).forEach(key => {
    dropdownStates[key] = false;
  });
  actionDropdownOpen.value = null;
  
  // Toggle email menu
  emailMenuOpen.value = emailMenuOpen.value === idx ? null : idx;
}

function deleteEmail(idx) {
  connectedEmails.value.splice(idx, 1);
  emailMenuOpen.value = null; // Close the menu after deleting
}

function addNewEmail() {
  showManageEmails.value = false;
  showAddEmailModal.value = true;
}

function toggleManageEmailsDropdown() {
  showManageEmails.value = !showManageEmails.value;
  if (showManageEmails.value) {
    nextTick(() => {
      const link = manageEmailsLink.value;
      if (link) {
        const rect = link.getBoundingClientRect();
        manageEmailsDropdownStyle.value = {
          position: 'absolute',
          top: `${rect.bottom + window.scrollY + 8}px`,
          left: `${rect.left + window.scrollX}px`,
        };
      }
    });
  }
}

function handleManageEmailsOutsideClick(e) {
  const isClickInsideDropdown = e.target.closest('.email-manage-dropdown');
  const isClickInsideTrigger = e.target.closest('.manage-emails-trigger');
  const isClickInsideEmailDropdown = e.target.closest('.email-dropdown');
  
  if (!isClickInsideDropdown && !isClickInsideTrigger && !isClickInsideEmailDropdown) {
    showManageEmails.value = false;
  }
}

function handleAddEmail(email) {
  if (!connectedEmails.value.some(e => e.address === email)) {
    connectedEmails.value.push({ address: email });
  }
}

const globalBlacklistDomains = ref([]);

function handleUpdateGlobalBlacklist(domains) {
  globalBlacklistDomains.value = domains;
}
function handleImportGlobalBlacklistCSV() {
  // TODO: implement CSV import logic
}
</script>

<style scoped>
.dropdown-enter-active, .dropdown-leave-active {
  transition: all 0.15s ease;
}
.dropdown-enter-from, .dropdown-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

.modal-enter-active, .modal-leave-active {
  transition: all 0.2s ease;
}
.modal-enter-from, .modal-leave-to {
  opacity: 0;
  transform: scale(0.95);
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 4px;
}
::-webkit-scrollbar-track {
  background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 2px;
}
::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Email dropdown styling */
.email-dropdown {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.email-tooltip-trigger {
  display: inline-block;
}

.email-manage-dropdown {
  box-shadow: 0 8px 24px 0 rgba(0,0,0,0.12), 0 1.5px 4px 0 rgba(0,0,0,0.08);
  border-radius: 16px;
  min-width: 340px;
  padding-bottom: 8px;
}
</style>