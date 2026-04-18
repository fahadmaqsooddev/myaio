<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="4xl" :closable="true" :containerStyle="'bg-[#131327] text-white'" :modalBodyClass="'bg-[#131327] text-white'" :modalHeaderClass="'!bg-[#131327] text-white'">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <h2 class="text-2xl font-bold text-white">
          {{ isEditing ? 'Edit Topical Map' : 'Create Topical Map' }}
        </h2>
      </div>
    </template>

    <div class="p-8 pt-0">
      <div class="flex mb-6 border-b border-gray-200">
        <div class="flex">
          <div 
            :class="['px-4 py-3 text-sm font-medium border-b-2', 
              currentStep === 'choose_a_topic' ? 'text-purple-600 border-purple-600' : 'text-gray-500 border-transparent hover:text-gray-700']"
          >
            Step 1
            <span class="ml-1">Choose a topic</span>
          </div>
          
          <div 
            :class="['px-4 py-3 text-sm font-medium border-b-2', 
              currentStep === 'ai_writing_settings' ? 'text-purple-600 border-purple-600' : 'text-gray-500 border-transparent hover:text-gray-700']"
          >
            Step 2
            <span class="ml-1">AI Writing Settings</span>
          </div>
        </div>
      </div>

      <div v-show="currentStep === 'choose_a_topic'" class="tab-content" id="tab-choose-topic">
        <div class="mb-4">
          <label for="select-folder" class="block text-sm font-medium text-white mb-1">Select folder:</label>
          <CustomDropdown v-model="selectedFolder" :triggerText="selectedFolder?.folder_name" class="w-full" backgroundColor="transparent" triggerTextClass="text-white">
            <template #content="{ close }">
              <div class="max-h-60 overflow-y-auto">
                <div v-for="folder in folderOptions" :key="folder.id"
                  @click="selectedFolder = folder; close()"
                  :class="['px-4 py-2 hover:bg-[#18182B]  cursor-pointer text-sm flex justify-between items-center', selectedFolder?.id === folder.id ? 'bg-purple-100 text-purple-900 font-semibold' : '']">
                  <span>{{ folder.folder_name }}</span>
                  <i v-if="selectedFolder?.id === folder.id" class="fas fa-check text-purple-600"></i>
                </div>
              </div>
            </template>
          </CustomDropdown>
          <p v-if="folderError" class="text-red-500 text-xs mt-1">{{ folderError }}</p>
        </div>
        
        <div
          class="bg-transparent  text-white border px-4 py-3 rounded-md mb-4 text-sm" role="alert">
          If the folder list is not showing, go to the “Content Genius” submenu inside the content section and create a folder under “Folder Settings.
        </div>
        
        <div class="mb-4">
          <label for="pillar-page-url" class="block text-sm font-medium text-white mb-1">Pillar Page URL (Optional)</label>
          <input type="text" id="pillar-page-url" v-model="currentPillarPageUrl" placeholder="https://abc.com/"
            class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label for="target-keyword" class="block text-sm font-medium text-white mb-1">Target Keyword (Topic)</label>
            <MultiSelect
              v-model="selectedKeywords"
              placeholder="Select a keyword for your topical map"
              :max-selections="1"
              :has-error="!!keywordError"
              :error-message="keywordError"
            />
          </div>
          
          <div>
            <label for="language" class="block text-sm font-medium text-white mb-1">Language</label>
            <CustomDropdown v-model="selectedLanguage" :triggerText="selectedLanguage" class="w-full bg-transparent  rounded-md px-3 py-2" backgroundColor="transparent" triggerTextClass="text-white">
              <template #content="{ close }">
                <div class="max-h-60 overflow-y-auto">
                  <div v-for="lang in languageOptions" :key="lang" @click="selectedLanguage = lang; close()"
                    :class="['px-4 py-2 bg-transparent cursor-pointer text-sm flex justify-between items-center', selectedLanguage === lang ? 'bg-purple-100 text-purple-900 font-semibold' : '']">
                    <span>{{ lang }}</span>
                    <i v-if="selectedLanguage === lang" class="fas fa-check text-purple-600"></i>
                  </div>
                </div>
              </template>
            </CustomDropdown>
          </div>
        </div>
        
        <p class="text-sm text-white mb-4 flex items-center">
          <i class="fas fa-info-circle mr-2 text-white"></i> Input the number of clusters (categories) you want to
          create based on your target keyword. Next, specify the number of long-tail keywords to be generated within each
          cluster. Finally, choose the quantity of article titles to be generated for each long-tail keyword.
        </p>
        
        <div class="flex items-center space-x-4 mb-4">
          <div class="flex items-center space-x-2">
            <label for="clusters" class="text-sm font-medium text-white">Clusters (Categories)</label>
            <input type="number" id="clusters" v-model.number="clusters" min="1" max="5"
              class="w-16 px-2 py-1 border border-[#515151] rounded-md text-center bg-transparent text-white" />
          </div>
          <span class="text-white">x</span>
          <div class="flex items-center space-x-2">
            <label for="long-tails" class="text-sm font-medium text-white">Long tails</label>
            <input type="number" id="long-tails" v-model.number="longTails" min="1" max="5"
              class="w-16 px-2 py-1 border border-[#515151] rounded-md text-center bg-transparent text-white" />
          </div>
          <span class="text-white">x</span>
          <div class="flex items-center space-x-2">
            <label for="title" class="text-sm font-medium text-white">Title</label>
            <input type="number" id="title" v-model.number="titleCount" min="1" max="5"
              class="w-16 px-2 py-1 border border-[#515151] rounded-md text-center bg-transparent text-white" />
          </div>
          <span class="ml-4 text-white">= {{ totalArticleIdeas }} article idea<span
              v-if="totalArticleIdeas !== 1">s</span></span>
        </div>
        
        <p class="text-xs text-white">Total upper limit is 1,000 results (10×10×10)</p>

        <div class="flex justify-end space-x-3 mt-6">
          <button @click="emitClose"
            class="px-4 py-2 text-white border border-gray-300 rounded-md hover:bg-[#18182B]  transition">Cancel</button>
          <button @click="handleCreateAndContinue"
            class="px-4 py-2 bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 rounded-md hover:bg-green-700 transition">
            {{ isEditing ? 'Update & Continue' : 'Create & Continue' }} <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </div>

      <!-- AI Writing Settings tab content -->
      <div v-show="currentStep === 'ai_writing_settings'" class="flex">
        <div class="w-1/4 pr-4 border-r border-gray-200">
          <p class="text-sm text-gray-600 mb-4 flex items-center">
            <i class="fas fa-info-circle mr-2 text-blue-500"></i> Configure and review all AI settings to ensure you
            generate a high-quality topical map.
          </p>
          <ul class="space-y-2">
            <li>
              <button @click="setActiveNavItem('general')"
                :class="['w-full text-left px-3 py-2 rounded-md flex items-center text-sm font-medium', activeNavItem === 'general' ? 'bg-[#18182B]  text-white' : 'text-gray-600 hover:bg-[#18182B] hover:text-white']">
                <i class="fas fa-cog mr-3"></i> General
              </button>
            </li>
            <li>
              <button @click="setActiveNavItem('writing')"
                :class="['w-full text-left px-3 py-2 rounded-md flex items-center text-sm font-medium', activeNavItem === 'writing' ? 'bg-[#18182B]  text-white' : 'text-gray-600 hover:bg-[#18182B] hover:text-white']">
                <i class="fas fa-pen mr-3"></i> Writing
              </button>
            </li>
            <li>
              <button @click="setActiveNavItem('terms_to_exclude')"
                :class="['w-full text-left px-3 py-2 rounded-md flex items-center text-sm font-medium', activeNavItem === 'terms_to_exclude' ? 'bg-[#18182B]  text-white' : 'text-gray-600 hover:bg-[#18182B] hover:text-white']">
                <i class="fas fa-times-circle mr-3"></i> Terms to exclude
              </button>
            </li>
            <li>
              <button @click="setActiveNavItem('company_info')"
                :class="['w-full text-left px-3 py-2 rounded-md flex items-center text-sm font-medium', activeNavItem === 'company_info' ? 'bg-[#18182B]  text-white' : 'text-gray-600 hover:bg-[#18182B] hover:text-white']">
                <i class="fas fa-info-circle mr-3"></i> Business Info
              </button>
            </li>
          </ul>
        </div>

        <div class="w-3/4 pl-6">
          <div v-show="activeNavItem === 'general'">
            <h4 class="text-lg font-semibold text-white mb-4 mt-8">General</h4>
            <div class="space-y-4">
              <div>
                <label for="folder-name" class="block text-sm font-medium text-white mb-1">Folder name</label>
                <input type="text" id="folder-name" v-model="aiSettings.folderName" placeholder="Topic Map | abc.com"
                  class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white cursor-not-allowed" 
                  disabled readonly />
              </div>

              <div>
                <label for="domain" class="block text-sm font-medium text-white mb-1">Domain</label>
                <input type="text" id="domain" v-model="aiSettings.domain" placeholder="Domain"
                  class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
              </div>

              <div>
                <label for="website-purpose" class="block text-sm font-medium text-white mb-1">Website purpose <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                <input type="text" id="website-purpose" v-model="aiSettings.websitePurpose" placeholder="Website purpose"
                  class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="niche" class="block text-sm font-medium text-white mb-1">Niche <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                <input type="text" id="niche" v-model="aiSettings.niche" placeholder="Niche"
                  class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
              </div>
              <div>
                <label for="default-audience" class="block text-sm font-medium text-white mb-1">Default audience <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                <input type="text" id="default-audience" v-model="aiSettings.defaultAudience"
                  placeholder="Default audience" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
              </div>
                      </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="search-intent" class="block text-sm font-medium text-white mb-1">Search intent <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                  <select v-model="aiSettings.searchIntent" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white">
                    <option value="commercial">Commercial</option>
                    <option value="informational">Informational</option>
                    <option value="transactional">Transactional</option>
                    <option value="navigational">Navigational</option>
                  </select>
              </div>
              <div>
                <label for="business-intent" class="block text-sm font-medium text-white mb-1">Business intent <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                <input type="text" id="business-intent" v-model="aiSettings.businessIntent"
                  placeholder="Business intent" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400" />
              </div>
            </div>
            </div>
            <div>
              <label for="company-background" class="block text-sm font-medium text-white mb-1">Business background</label>
              <textarea id="company-background" v-model="aiSettings.companyBackground" rows="6"
                placeholder="Business background"
                class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm resize-y bg-transparent text-white placeholder-gray-400"></textarea>
            </div>
          </div>

          <div v-show="activeNavItem === 'writing'">
            <h4 class="text-lg font-semibold text-white mb-4 mt-8">Writing</h4>
            <div class="space-y-4">
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
              <div>
                <label for="writing-language" class="block text-sm font-medium text-white mb-1">Language</label>
                  <select v-model="aiSettings.language" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white">
                    <option value="en-US">English (US)</option>
                    <option value="en-GB">English (UK)</option>
                  </select>
              </div>
              <div>
                <label for="voice" class="block text-sm font-medium text-white mb-1">Voice</label>
                  <select v-model="aiSettings.voice" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white">
                    <option value="professional">Professional</option>
                    <option value="casual">Casual</option>
                    <option value="friendly">Friendly</option>
                    <option value="formal">Formal</option>
                  </select>
              </div>
              <div>
                  <label for="reading-level" class="block text-sm font-medium text-white mb-1">Reading level <i
                    class="fas fa-info-circle text-gray-400 ml-1"></i></label>
                  <select v-model="aiSettings.readingLevel" class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white">
                    <option value="professional">Professional</option>
                    <option value="college">College</option>
                    <option value="high-school">High School</option>
                    <option value="middle-school">Middle School</option>
                </select>
              </div>
            </div>
            </div>
          </div>


          <div v-show="activeNavItem === 'terms_to_exclude'">
            <h4 class="text-lg font-semibold text-white mb-4 mt-8">Terms to Exclude</h4>
            <p class="text-sm text-white mb-4">AI will try to write without using these terms</p>
            
              <div>
              <input 
                v-model="newTerm"
                @keyup.enter="addTerm"
                type="text" 
                placeholder="Enter term(s) and phrase(s), separated by commas, and hit enter."
                class="w-full px-3 py-2 border border-[#515151] rounded-md shadow-sm bg-transparent text-white placeholder-gray-400"
              >
              <div class="flex flex-wrap gap-2 mt-3">
                <span 
                  v-for="(term, index) in aiSettings.termsToExclude" 
                  :key="index" 
                  class="inline-flex items-center px-2.5 py-1 bg-gray-200 text-gray-700 text-sm rounded"
                >
                  {{ term }}
                  <button 
                    type="button" 
                    @click="removeTerm(index)" 
                    class="ml-1.5 text-gray-500 hover:text-red-500 focus:outline-none"
                  >
                    ×
                </button>
                </span>
              </div>
            </div>
          </div>



          <div v-show="activeNavItem === 'company_info'">
            <h4 class="text-lg text-white font-semibold text mb-4 mt-8">Business Info</h4>
            
            <div class="space-y-4">
              <div 
                v-for="field in companyInfoFields" 
                :key="field.key"
                class="flex flex-col sm:flex-row sm:items-center p-4 gap-4 bg-transparent text-white border border-gray-200 rounded-lg"
              >
                <label class="text-sm font-medium text-white sm:w-32 flex-shrink-0">
                  {{ field.label }}
              </label>
                <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                <input 
                  v-model="aiSettings.companyInfo[field.key]"
                  :type="field.type || 'text'"
                  :placeholder="`Enter ${field.label.toLowerCase()}`"
                  :class="[
                    'flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm bg-transparent text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
                    validateField(field.key) ? 'border-red-300' : 'border-gray-300'
                  ]"
                >
                <p v-if="validateField(field.key)" class="text-red-500 text-xs mt-1">
                  {{ getValidationMessage(field.key) }}
                </p>
            </div>
                    </div>
            </div>



          <!-- Status Display -->
          <div v-if="creationStatus || creationError" class="mt-6 p-4 rounded-md" 
               :class="creationError ? 'bg-red-50 border border-red-200' : 'bg-blue-50 border border-blue-200'">
            <div class="flex">
              <div class="flex-shrink-0">
                <i v-if="creationError" class="fas fa-exclamation-circle text-red-400"></i>
                <i v-else-if="creationStatus" class="fas fa-info-circle text-blue-400"></i>
              </div>
              <div class="ml-3">
                <h3 v-if="creationError" class="text-sm font-medium text-red-800">Error Creating Topical Map</h3>
                <h3 v-else-if="creationStatus" class="text-sm font-medium text-blue-800">Creating Topical Map</h3>
                <div class="mt-2 text-sm" :class="creationError ? 'text-red-700' : 'text-blue-700'">
                  <p>{{ creationError || creationStatus }}</p>
                </div>
                <div v-if="creationError" class="mt-4">
                  <button @click="retryCreation"
                    :disabled="isUpdatingSettings"
                    class="bg-red-100 px-3 py-2 rounded-md text-sm font-medium text-red-800 hover:bg-red-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-redo mr-1"></i>
                    Try Again
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="flex justify-end space-x-3 mt-6">
            <button @click="goBackToStep1"
              class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-[#18182B]  transition">Cancel</button>
            <button @click="completeCreation"
              :disabled="isUpdatingSettings"
              class="px-4 py-2 bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 transition disabled:opacity-50 disabled:cursor-not-allowed">
              <span v-if="isUpdatingSettings" class="flex items-center">
                <i class="fas fa-spinner fa-spin mr-2"></i>
                Creating Topical Map...
              </span>
              <span v-else>
                {{ topicalMapCreated ? 'Update Folder Settings' : 'Create Topical Map' }}
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </Modal>

  <!-- Notification Toast -->
  <div v-if="notification.show" 
       class="fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform"
       :class="[
         notification.type === 'success' ? 'bg-green-500 text-white' :
         notification.type === 'error' ? 'bg-red-500 text-white' :
         'bg-blue-500 text-white'
       ]">
    {{ notification.message }}
  </div>
  
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import Modal from './Modal.vue';
import CustomDropdown from './CustomDropdown.vue';
import MultiSelect from './MultiSelect.vue';
import { useAuthStore } from '../../store/auth';
import axios from 'axios';

const props = defineProps({
  modelValue: Boolean,
  editingTopicalMapData: {
    type: Object,
    default: null
  },
  initialActiveTab: {
    type: String,
    default: 'choose_a_topic', // Default to the first step
  }
});

const emit = defineEmits(['update:modelValue', 'add-pillar-page', 'update-pillar-page', 'update-folder-settings']);

const deepCopy = (obj) => JSON.parse(JSON.stringify(obj));

const currentStep = ref('choose_a_topic'); //
const activeNavItem = ref('general'); //
const topicalMapCreated = ref(false); // Track if topical map has been created
const isUpdatingSettings = ref(false); // Loading state for Update Settings button
const creationError = ref(''); // Inline error message for API failures
const creationStatus = ref(''); // Status message for creation process (loading, success, error)
const newTerm = ref(''); // For terms to exclude functionality

const selectedFolder = ref(null);
const folderOptions = ref([]);

const currentPillarPageUrl = ref(''); //
const selectedKeywords = ref([]); //
const keywordError = ref('');
const selectedLanguage = ref('English (US)'); //
const languageOptions = ['English (US)'];
const clusters = ref(1); //
const longTails = ref(1); //
const titleCount = ref(1); //

const getDefaultAiSettings = () => {
  const auth = useAuthStore();
  return {
  folderName: 'Topic Map | abc.com', //
  domain: 'abc.com', //
  websitePurpose: '', //
  niche: '', //
  defaultAudience: '', //
  searchIntent: 'Informational', //
  businessIntent: '', //
  companyBackground: '', //
  language: 'English (US)', //
  voice: 'Professional', //
    readingLevel: 'Professional', //
    termsToExclude: [], //
    companyInfo: {
      companyName: "hello",
      website: auth.user?.project_url ?? '',
      address: auth.user?.business_address ?? '',
      companyEmail: auth.user?.email ?? '',
      companyPhone: auth.user?.phone ?? '',
      contactName: '',
      contactEmail: '',
      contactPhone: ''
    },
  };
};

const aiSettings = ref(deepCopy(getDefaultAiSettings()));


// Business info fields
const companyInfoFields = [
  { key: 'companyName', label: 'Business Name' },
  { key: 'website', label: 'Website' },
  { key: 'address', label: 'Address' },
  { key: 'companyEmail', label: 'Business Email', type: 'email' },
  { key: 'companyPhone', label: 'Business Phone', type: 'tel' },
  { key: 'contactName', label: 'Contact Name' },
  { key: 'contactEmail', label: 'Contact Email', type: 'email' },
  { key: 'contactPhone', label: 'Contact Phone', type: 'tel' }
]

const totalArticleIdeas = computed(() => clusters.value * longTails.value * titleCount.value);

const aiGenerationProgress = computed(() => {
  return aiSettings.value.companyBackground.length; //
});

const aiGenerationWidth = computed(() => {
  const percentage = Math.floor((aiSettings.value.companyBackground.length / 500) * 100);
  const clampedPercentage = Math.min(100, Math.max(0, percentage));
  return `${clampedPercentage}%`; //
});

const isEditing = computed(() => props.editingTopicalMapData !== null);

const emitClose = () => {
  emit('update:modelValue', false);
};

const setActiveNavItem = (item) => {
  activeNavItem.value = item;
};

// Add notification system
const notification = ref({
  show: false,
  message: '',
  type: 'success', // success, error, info
});

// Function to show notification
const showNotification = (message, type = 'success') => {
  notification.value = {
    show: true,
    message,
    type
  };
  
  // Auto-hide after 3 seconds
  setTimeout(() => {
    notification.value.show = false;
  }, 3000);
};

const folderError = ref('');

const handleCreateAndContinue = () => {
  keywordError.value = '';
  folderError.value = '';

  if (currentStep.value === 'choose_a_topic') {
    // Require folder selection (not default 'All Articles') and keyword; pillar page url is optional
    if (!selectedFolder.value) {
      folderError.value = 'Please select a folder before continuing';
      return;
    }
    if (!selectedKeywords.value || selectedKeywords.value.length === 0) {
      keywordError.value = 'Target keyword is required';
      return;
    }
    
    // Just move to next step without creating the topical map
    currentStep.value = 'ai_writing_settings';
  }
};




const goBackToStep1 = () => {
  currentStep.value = 'choose_a_topic';
  creationError.value = ''; // Clear any errors when going back
  creationStatus.value = ''; // Clear any status when going back
};

// Function to populate AI settings with selected folder data
const populateFolderData = (folderData) => {
  if (!folderData) return;
  
  // Map folder data to AI settings
  aiSettings.value.folderName = folderData.folder_name || '';
  aiSettings.value.domain = folderData.domain || '';
  aiSettings.value.websitePurpose = folderData.website_purpose || '';
  aiSettings.value.niche = folderData.niche || '';
  aiSettings.value.defaultAudience = folderData.default_audience || '';
  aiSettings.value.searchIntent = Array.isArray(folderData.search_intent) ? folderData.search_intent[0] || 'Informational' : (folderData.search_intent || 'Informational');
  aiSettings.value.businessIntent = folderData.business_intent || '';
  aiSettings.value.companyBackground = folderData.company_background || '';
  aiSettings.value.language = folderData.language || 'English (US)';
  aiSettings.value.voice = folderData.voice || 'Professional';
  aiSettings.value.readingLevel = folderData.reading_level || 'Professional';
  aiSettings.value.termsToExclude = folderData.terms_to_exclude || [];
  
  // Populate company info fields
  if (folderData.company_info) {
    aiSettings.value.companyInfo.companyName = folderData.company_info.company_name || aiSettings.value.companyInfo.companyName;
    aiSettings.value.companyInfo.website = folderData.company_info.website || aiSettings.value.companyInfo.website;
    aiSettings.value.companyInfo.address = folderData.company_info.address || aiSettings.value.companyInfo.address;
    aiSettings.value.companyInfo.companyEmail = folderData.company_info.company_email || aiSettings.value.companyInfo.companyEmail;
    aiSettings.value.companyInfo.companyPhone = folderData.company_info.company_phone || aiSettings.value.companyInfo.companyPhone;
    aiSettings.value.companyInfo.contactName = folderData.company_info.contact_name || aiSettings.value.companyInfo.contactName;
    aiSettings.value.companyInfo.contactEmail = folderData.company_info.contact_email || aiSettings.value.companyInfo.contactEmail;
    aiSettings.value.companyInfo.contactPhone = folderData.company_info.contact_phone || aiSettings.value.companyInfo.contactPhone;
  }
  
};

// Function to update folder settings using the existing API
const updateFolderSettings = async (silent = false) => {
  try {
    const token = localStorage.getItem('token');
    const auth = useAuthStore();
    const userId = auth.user.id;
    
    // Prepare the folder data for update
    const folderData = {
      id: selectedFolder.value.id, // Include ID for update
      user_id: userId,
      folder_name: selectedFolder.value.folder_name, // Use original folder name, not the AI settings value
      domain: aiSettings.value.domain,
      website_purpose: aiSettings.value.websitePurpose,
      niche: aiSettings.value.niche,
      default_audience: aiSettings.value.defaultAudience,
      search_intent: Array.isArray(aiSettings.value.searchIntent) ? aiSettings.value.searchIntent : [aiSettings.value.searchIntent],
      business_intent: aiSettings.value.businessIntent,
      company_background: aiSettings.value.companyBackground,
      language: aiSettings.value.language,
      voice: aiSettings.value.voice,
      reading_level: aiSettings.value.readingLevel,
      terms_to_exclude: aiSettings.value.termsToExclude,
      company_info: {
        company_name: aiSettings.value.companyInfo.companyName,
        website: aiSettings.value.companyInfo.website,
        address: aiSettings.value.companyInfo.address,
        company_email: aiSettings.value.companyInfo.companyEmail,
        company_phone: aiSettings.value.companyInfo.companyPhone,
        contact_name: aiSettings.value.companyInfo.contactName,
        contact_email: aiSettings.value.companyInfo.contactEmail,
        contact_phone: aiSettings.value.companyInfo.contactPhone
      }
    };

    console.log('Sending folder creation request:', folderData);
    const response = await fetch('/api/create-folder', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      },
      body: JSON.stringify(folderData)
    });

    console.log('Folder creation response status:', response.status);
    const data = await response.json();
    console.log('Folder creation response data:', data);
    
    if (data.success) {
      if (!silent) {
        showNotification('Folder settings updated successfully!', 'success');
      }
      // Update the selected folder with the new data
      selectedFolder.value = { ...selectedFolder.value, ...data.data };
      console.log('Updated selectedFolder:', selectedFolder.value);
      return data; // Return the response data
    } else {
      throw new Error(data.message || 'Failed to update folder settings');
    }
  } catch (error) {
    console.error('Error updating folder settings:', error);
    throw error;
  }
};

// Function to create topical map via API
const createTopicalMapAPI = async (topicalMapData) => {
  try {
    // Clear any previous error and status
    creationError.value = '';
    creationStatus.value = '';
    
    const auth = useAuthStore();
    const getAuthToken = () => localStorage.getItem('token');
    
    const payload = {
      folder: topicalMapData.folder || 'All Articles',
      pillar_page_url: topicalMapData.url || '',
      target_keyword: topicalMapData.keyword,
      language: topicalMapData.language || 'en',
      cluster_count: parseInt(topicalMapData.clusters),
      long_tail_count: parseInt(topicalMapData.longTails),
      title_count: parseInt(topicalMapData.titleCount),
      ai_settings: topicalMapData.aiSettings || {},
    };

    console.log('Creating topical map with payload:', payload);

    const response = await axios.post('/api/content/topical-maps', payload, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      }
    });

    console.log('Create response:', response.data);

    if (response.data.success) {
      return true;
    } else {
      creationError.value = response.data.message || 'Failed to create topical map';
      return false;
    }
  } catch (error) {
    console.error('Error creating topical map:', error);
    
    if (error.response?.data?.errors) {
      const errors = error.response.data.errors;
      const errorMessages = Object.keys(errors).map(key => errors[key][0]).join(', ');
      creationError.value = errorMessages;
    } else if (error.response?.data?.message) {
      creationError.value = error.response.data.message;
    } else {
      creationError.value = 'An error occurred while creating the topical map. Please try again.';
    }
    return false;
  }
};

// Retry creation function
const retryCreation = () => {
  creationError.value = '';
  creationStatus.value = '';
  completeCreation();
};

const completeCreation = async () => {
  if (currentStep.value !== 'ai_writing_settings') {
    return;
  }

  // Clear any previous error and status when starting
  creationError.value = '';
  creationStatus.value = '';
  isUpdatingSettings.value = true;

  try {
    const keywordsString = selectedKeywords.value.join(', ')
    console.log('Selected keywords array:', selectedKeywords.value)
    console.log('Keywords string for API:', keywordsString)
    const topicalMapData = {
      url: currentPillarPageUrl.value,
      keyword: keywordsString,
      keywords: keywordsString, // Send as comma-separated string
      folder: selectedFolder.value,
      language: selectedLanguage.value,
      clusters: clusters.value,
      longTails: longTails.value,
      titleCount: titleCount.value,
      totalIdeas: totalArticleIdeas.value,
      aiSettings: deepCopy(aiSettings.value)
    };

    if (isEditing.value) {
      emit('update-pillar-page', {
        updatedData: topicalMapData,
        originalIndex: props.editingTopicalMapData.originalIndex
      });
      // For editing, close immediately since it's not implemented yet
      emitClose();
    } else {
      try {
        // First, update folder settings (create folder if needed)
        console.log('Starting folder creation/update...');
        creationStatus.value = 'Creating folder...'; // Show loading state
        const folderResult = await updateFolderSettings(true);
        console.log('Folder settings updated successfully:', folderResult);
        creationStatus.value = ''; // Clear loading state
        
        // Ensure folder creation is complete before proceeding
        if (selectedFolder.value && selectedFolder.value.id) {
          console.log('Folder ID confirmed:', selectedFolder.value.id);
          
          // Only proceed to create topical map after folder is confirmed
          console.log('Proceeding to create topical map...');
          creationStatus.value = 'Creating topical map...';
          const success = await createTopicalMapAPI(topicalMapData);
          
          if (success) {
            topicalMapCreated.value = true;
            creationStatus.value = ''; // Clear status message
            
            // Show success message
            showNotification('Topical map created successfully!', 'success');
            
            // Emit event to parent to refresh the table and close modal
            emit('add-pillar-page', topicalMapData);
          }
          // If API fails, errors are already shown by createTopicalMapAPI, modal stays open
        } else {
          throw new Error('Folder creation completed but no folder ID was returned');
        }
      } catch (folderError) {
        console.error('Failed to update folder settings:', folderError);
        creationError.value = `Failed to create folder: ${folderError.message}`;
        showNotification(`Failed to create folder: ${folderError.message}`, 'error');
        // Don't proceed to create topical map if folder creation fails
        return;
      }
    }
    
  } catch (error) {
    console.error('Error in completeCreation:', error);
    showNotification(`Failed to complete creation: ${error.message}`, 'error');
  } finally {
    isUpdatingSettings.value = false;
  }
};


// Validation functions for company info fields
const validateField = (fieldKey) => {
  const value = aiSettings.value.companyInfo[fieldKey];
  if (!value) return false;
  
  if (fieldKey === 'companyEmail' || fieldKey === 'contactEmail') {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return !emailRegex.test(value);
  }
  
  if (fieldKey === 'companyPhone' || fieldKey === 'contactPhone') {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return !phoneRegex.test(value.replace(/[\s\-\(\)]/g, ''));
  }
  
  return false;
};

const getValidationMessage = (fieldKey) => {
  if (fieldKey === 'companyEmail' || fieldKey === 'contactEmail') {
    return 'Please enter a valid email address';
  }
  
  if (fieldKey === 'companyPhone' || fieldKey === 'contactPhone') {
    return 'Please enter a valid phone number';
  }
  
  return 'Invalid input';
};

// Terms to exclude functions
const addTerm = () => {
  if (newTerm.value.trim()) {
    const terms = newTerm.value.split(',').map(term => term.trim()).filter(term => term);
    aiSettings.value.termsToExclude.push(...terms);
    newTerm.value = '';
  }
};

const removeTerm = (index) => {
  aiSettings.value.termsToExclude.splice(index, 1);
};


// Fetch folders from backend
const fetchFolders = async () => {
  try {
    const auth = useAuthStore();
    const userId = auth.user?.id;
    
    if (!userId) {
      console.error("User ID not available in auth store");
      return;
    }
    
    const token = localStorage.getItem('token');
    const response = await axios.get(`/api/folders?user_id=${userId}`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    });
    if (response.data.success && Array.isArray(response.data.data)) {
      // Store full folder data for later use
      folderOptions.value = response.data.data;
      // Set default selected folder to the "All Articles" folder if it exists, otherwise first folder
      const allArticles = folderOptions.value.find(f => f.folder_name === 'All Articles');
      selectedFolder.value = allArticles || folderOptions.value[0] || null;
      
      // Populate AI settings with the selected folder's data
      if (selectedFolder.value) {
        populateFolderData(selectedFolder.value);
      }
    }
  } catch (e) {
    console.error('Error fetching folders:', e);
    folderOptions.value = [];
    selectedFolder.value = null;
  }
};

onMounted(() => {
  fetchFolders();
});

// Watch for changes in selected folder and populate AI settings
watch(selectedFolder, (newFolder) => {
  if (newFolder && currentStep.value === 'ai_writing_settings') {
    populateFolderData(newFolder);
  }
}, { deep: true });

// Watch for currentStep changes to populate folder data when switching to AI Writing Settings
watch(currentStep, (newStep) => {
  if (newStep === 'ai_writing_settings' && selectedFolder.value) {
    populateFolderData(selectedFolder.value);
  }
});

watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    fetchFolders();
    currentStep.value = props.initialActiveTab; // Set initial tab based on prop
    activeNavItem.value = 'general'; // Always default AI settings sidebar to General
    topicalMapCreated.value = false; // Reset creation flag when modal opens
    creationError.value = ''; // Clear any previous errors when modal opens
    creationStatus.value = ''; // Clear any previous status when modal opens

    if (props.editingTopicalMapData) {
      // Populate fields from editingTopicalMapData
      currentPillarPageUrl.value = props.editingTopicalMapData.url || '';
      // Parse keywords from string to array for editing mode
      const keywordString = props.editingTopicalMapData.keyword || ''
      selectedKeywords.value = keywordString ? keywordString.split(',').map(k => k.trim()) : [];
      selectedFolder.value = props.editingTopicalMapData.folder || 'All Articles';
      selectedLanguage.value = props.editingTopicalMapData.language || 'English (US)';
      clusters.value = props.editingTopicalMapData.clusters || 1;
      longTails.value = props.editingTopicalMapData.longTails || 1;
      titleCount.value = props.editingTopicalMapData.titleCount || 1;
      
      // Deep copy and merge existing AI settings or use defaults
      aiSettings.value = deepCopy({
        ...getDefaultAiSettings(), // Start with defaults to ensure all properties exist
        ...(props.editingTopicalMapData.aiSettings || {}) // Overlay with existing data
      });

    } else {
      // Reset fields for new topical map creation
      currentPillarPageUrl.value = '';
      selectedKeywords.value = [];
      selectedFolder.value = 'All Articles';
      selectedLanguage.value = 'English (US)';
      clusters.value = 1;
      longTails.value = 1;
      titleCount.value = 1;
      aiSettings.value = deepCopy(getDefaultAiSettings()); // Reset to default
    }
  }
}, { immediate: true });
</script>

<style scoped>
/* Add the refiner-box styles here */
.refiner-box {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  border: 1px solid #e2e8f0; /* gray-200 */
  border-radius: 0.375rem; /* rounded-md */
  background-color: transparent; /* bg-white */
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.refiner-box:hover {
  border-color: #a78bfa; /* purple-300 */
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.refiner-box--checked {
  
  background-color: transparent; /* purple-50 */
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.refiner-box--checked .fa-square,
.refiner-box--checked .fa-check-square {
  color: #8b5cf6; /* purple-500 */
}

/* Specific styles for the dropdown next to Generate FAQ */
.form-select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3e%3cpath d='M7 7l3-3 3 3m0 6l-3 3-3-3' stroke='%239CA3AF' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 0.5rem center;
  background-size: 1.5em 1.5em;
}

/* Custom styles for dropdown to match the image */
:deep(.custom-dropdown-trigger) {
  border-radius: 0.375rem;
  border: 1px solid #d1d5db;
  padding: 0.5rem 0.75rem;
}

/* Add animation for notification */
@keyframes slideIn {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideOut {
  from {
    transform: translateX(0);
    opacity: 1;
  }
  to {
    transform: translateX(100%);
    opacity: 0;
  }
}

div[class*="fixed top-4 right-4"] {
  animation: slideIn 0.3s forwards;
}

div[class*="fixed top-4 right-4"].hide {
  animation: slideOut 0.3s forwards;
}
</style>