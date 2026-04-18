<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="emitClose"
    size="5xl"
    :closable="false"
    :container-style="{ backgroundColor: '#0f172a' }"
  >
    <!-- Shell (kept non-scrolling) -->
    <div class="bg-[#131327] rounded-xl text-[#D8D8D8]  max-h-[85vh] overflow-hidden flex flex-col">

      <!-- Header -->
      <div class="px-6 pt-6  flex items-center justify-between shrink-0">
        <div>
          <h2 class="text-2xl font-semibold urbanist-heading text-[#D8D8D8]  mb-2">Knowledge Graph</h2>
          <p class="text-sm urbanist-heading text-gray-300 max-w-2xl">
            Ensure all Knowledge Graph information is perfectly accurate. Any mistakes here 
            could lead to negative impacts or prevent desired results.
          </p>
        </div>
        <button @click="emitClose" class="text-gray-400 hover:text-[#D8D8D8]  p-1 -mt-14">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path> 

          </svg>
        </button>
      </div>

      <!-- Progress -->
    <div class="px-6 pb-6 shrink-0">
        <div class="flex items-center justify-between mb-2">
          <span class="text-sm text-gray-300">Form Completion</span>
          <span class="text-sm font-semibold text-[#D8D8D8] ">{{ completionPercent }}%</span>
        </div>
        <div class="w-full h-3 bg-slate-600 rounded-full">
          <div
            class="h-3 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] rounded-full transition-all duration-300"
            :style="{ width: `${completionPercent}%` }"
          ></div>
        </div>
      </div>

      <!-- Body: fixed height, only RIGHT scrolls -->
      <div class="flex flex-1 min-h-0 overflow-hidden bg-[#17172B] m-2 py-1 rounded-lg">
<div class="w-64 border-r border-slate-700 px-6 py-6 shrink-0 overflow-hidden">
  <div class="space-y-8">
    <div
      v-for="(tab, index) in tabs"
      :key="index"
      @click="onTabClick(index)"
      :class="[
        'cursor-pointer transition-all duration-200 relative',
      ]"
    >
      <!-- Step indicator line for active step -->
      <div
        v-if="currentTab === index"
        class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 rounded-r-full"
      ></div>
      
      <!-- Content -->
      <div class="pl-6">
        <div
          :class="[
            'text-sm font-medium mb-1',
            currentTab === index
              ? 'text-blue-400'
              : 'text-gray-500'
          ]"
        >
          Step {{ index + 1 }}
        </div>
        <div
          :class="[
            'text-base font-semibold urbanist-heading',
            currentTab === index
              ? 'text-[#D8D8D8] '
              : 'text-gray-400 hover:text-gray-300'
          ]"
        >
          {{ tab.name }}
        </div>
      </div>
    </div>
  </div>
</div>

        <!-- Right Content (scrolls) -->
        <div class="flex-1 bg-[#131327] shadow-lg rounded-xl px-8 py-6 overflow-y-auto min-h-0">
          <div class="max-w-2xl">
            <!-- Tab 1: Business Info -->
            <div v-show="currentTab === 0" class="space-y-6">
      <!-- Business Language -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Business Language</label>
        <div class="flex-1 max-w-md">
          <select v-model="knowledgeData.businessLanguage" class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  focus:outline-none focus:border-blue-500">
            <option v-for="language in languages" :key="language.code" :value="language.code" class="bg-[#131327]">
              {{ language.name }}
            </option>
          </select>
        </div>
      </div>

      <!-- Business Name -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Business Name</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.businessName"
            type="text"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="Enter your business name"
          />
        </div>
      </div>

      <!-- Description -->
      <div class="flex items-start justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48 mt-3">Description</label>
        <div class="flex-1 max-w-md">
          <textarea
            v-model="knowledgeData.description"
            rows="4"
            class="w-full px-4 py-3 bg-transparent rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500 resize-none"
            placeholder="Enter business description"
          ></textarea>
        </div>
      </div>

      <!-- EIN -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">EIN</label>
        <div class="flex-1 max-w-md">
          <input 
            v-model="knowledgeData.EIN" 
            type="text" 
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500" 
            placeholder="Enter EIN number" 
          />
        </div>
      </div>

      <!-- Website -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Website</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.website"
            type="url"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="https://example.com"
          />
        </div>
      </div>

      <!-- Email -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Email Address</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.email"
            type="email"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="contact@example.com"
          />
        </div>
      </div>

      <!-- Phone -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Phone Number</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.phoneNumber"
            type="tel"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="+1 416 732 9912"
          />
        </div>
      </div>

      <!-- Street Address -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Street Address</label>
        <div class="flex-1 max-w-md">
          <input
            ref="addressInput"
            v-model="knowledgeData.streetAddress"
            type="text"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="123 Main Street"
            @focus="initAddressAutocomplete"
          />
        </div>
      </div>

      <!-- City -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">City</label>
        <div class="flex-1 max-w-md">
          <input 
            v-model="knowledgeData.city" 
            type="text" 
            class="w-full px-4 py-3 bg-transparent rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500" 
            placeholder="New York" 
          />
        </div>
      </div>

      <!-- State -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">State</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.state"
            type="text"
            class="w-full px-4 py-3 bg-transparent rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="California"
          />
        </div>
      </div>

      <!-- Country -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8]  font-medium w-48">Country</label>
        <div class="flex-1 max-w-md">
          <input
            v-model="knowledgeData.country"
            type="text"
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500"
            placeholder="United States"
          />
        </div>
      </div>

      <!-- Postal Code -->
      <div class="flex items-center justify-between">
        <label class="text-[#D8D8D8] font-medium w-48">Postal Code</label>
        <div class="flex-1 max-w-md">
          <input 
            v-model="knowledgeData.postalCode" 
            type="text" 
            class="w-full px-4 py-3 bg-transparent  rounded-lg text-[#D8D8D8]  placeholder-gray-400 focus:outline-none focus:border-blue-500" 
            placeholder="10001" 
          />
        </div>
      </div>
    </div>


            <!-- Tab 2: Services -->
            <div v-show="currentTab === 1" class="space-y-6">
              <!-- Total Services -->
              <div class="form-group-dark">
                <label class="form-label-dark">Total Services</label>

                <!-- Loading -->
                <div
                  v-if="loadingTotalServices"
                  class="flex items-center gap-3 p-4 border  rounded-lg"
                >
                  <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-400 border-t-transparent"></div>
                  <span class="text-sm text-gray-300">Loading existing services...</span>
                </div>

                <!-- Error -->
                <div v-else-if="totalServicesError" class="p-4 bg-red-900/20 border border-red-600 rounded-lg">
                  <p class="text-sm text-red-400">{{ totalServicesError }}</p>
                  <button @click="fetchTotalServices" class="mt-2 text-sm text-blue-400 hover:text-blue-300 underline">
                    Try again
                  </button>
                </div>

                <!-- Services Pills -->
                <div v-else class="-mt-5">
                  <div
                    v-if="existingTotalServices.length > 0"
                    class="flex flex-wrap gap-2 py-4  rounded-lg"
                  >
                    <span
                      v-for="(service, index) in existingTotalServices"
                      :key="`existing-${index}`"
                      class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-600 text-[#D8D8D8]  rounded-full"
                    >
                      {{
                        typeof service === "string"
                          ? service
                          : service.name || service.service || service.title || "Unknown"
                      }}
                    
                    </span>
                  </div>

                  <div
                    v-if="existingTotalServices.length === 0"
                    class="text-center py-8 text-gray-400  border border-slate-600 rounded-lg"
                  >
                    <p class="text-sm">No services found. Add your first service above.</p>
                  </div>
                </div>
              </div>

              <!-- Local Keywords -->
              <div class="form-group-dark">
                <label class="form-label-dark">Local Keywords</label>
                    <div class="flex items-center gap-2">
                    <input
                      v-model="newLocalKeyword"
                      type="text"
                      class="flex-1 form-input-dark"
                      :style="{ backgroundColor: 'transparent' }"
                      placeholder="Add a local keyword"
                      :disabled="isAddingLocal"
                      @keydown.enter.prevent="addLocalKeyword"
                    />
                    <button
                      type="button"
                      class="px-4 py-[14px] bg-blue-600 text-[#D8D8D8]  text-sm font-medium rounded-lg hover:bg-blue-700 disabled:bg-gray-600 disabled:cursor-not-allowed transition-colors"
                      :disabled="isAddingLocal || !newLocalKeyword || !newLocalKeyword.trim()"
                      @click="addLocalKeyword"
                    >
                      {{ isAddingLocal ? "Adding..." : "Add" }}
                    </button>
                  </div>
                <div class="py-4">
                  
                  <div v-if="localKeywords.length > 0" class="flex flex-wrap gap-2 mb-3">
                    <span
                      v-for="(keyword, index) in localKeywords"
                      :key="`local-${index}`"
                      class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-600 text-[#D8D8D8]  rounded-full"
                    >
                      {{ keyword }}
                      <button
                        type="button"
                        @click="removeLocalKeyword(index)"
                        class="ml-2 text-gray-300 hover:text-[#D8D8D8]  hover:bg-gray-700 rounded-full w-4 h-4 flex items-center justify-center text-xs transition-colors"
                        :disabled="isRemovingLocal"
                      >
                        ×
                      </button>
                    </span>
                  </div>
                  <div v-else class="text-center py-4 text-gray-400 mb-3">
                    <p class="text-sm">No local keywords found</p>
                  </div>
              
                </div>
              </div>

              <!-- Website Keywords -->
              <div class="form-group-dark">
                <label class="form-label-dark">Website Keywords</label>
                  <div class="flex items-center gap-2">
                    <input
                      v-model="newWebsiteKeyword"
                      type="text"
                      class="flex-1 form-input-dark"
                      :style="{ backgroundColor: 'transparent' }"
                      placeholder="Add a website keyword"
                      :disabled="isAddingWebsite"
                      @keydown.enter.prevent="addWebsiteKeyword"
                    />
                    <button
                      type="button"
                      class="px-4 py-[14px] bg-gray-600 text-[#D8D8D8]  text-sm font-medium rounded-lg hover:bg-green-700 disabled:bg-gray-600 disabled:cursor-not-allowed transition-colors"
                      :disabled="isAddingWebsite || !newWebsiteKeyword || !newWebsiteKeyword.trim()"
                      @click="addWebsiteKeyword"
                    >
                      {{ isAddingWebsite ? "Adding..." : "Add" }}
                    </button>
                  </div>
                <div class="py-4   rounded-lg">
                  <div v-if="websiteKeywords.length > 0" class="flex flex-wrap gap-2 mb-3">
                    <span
                      v-for="(keyword, index) in websiteKeywords"
                      :key="`website-${index}`"
                      class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-600 text-[#D8D8D8]  rounded-full"
                    >
                      {{ keyword }}
                      <button
                        type="button"
                        @click="removeWebsiteKeyword(index)"
                        class="ml-2 text-gray-300 hover:text-[#D8D8D8]  hover:bg-gray-700 rounded-full w-4 h-4 flex items-center justify-center text-xs transition-colors"
                        :disabled="isRemovingWebsite"
                      >
                        ×
                      </button>
                    </span>
                  </div>
                  <div v-else class="text-center py-4 text-gray-400 mb-3">
                    <p class="text-sm">No website keywords found</p>
                  </div>
                
                </div>
              </div>

              <!-- Processing -->
              <div v-if="isAddingService" class="flex items-center gap-2 text-sm text-blue-400">
                <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-400 border-t-transparent"></div>
                <span>Processing...</span>
              </div>
            </div>

            <!-- Tab 3: Images -->
            <div v-show="currentTab === 2" class="space-y-6">
              <!-- Logo -->
              <div class="form-group-dark">
                <label class="form-label-dark">Logo</label>
                <div
                  class="border-2 border-dashed border-slate-600 rounded-lg p-8 text-center cursor-pointer hover:border-blue-500 bg-slate-700 hover:bg-slate-600 transition-all duration-200"
                  @click="triggerLogoInput"
                >
                  <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 0L8 8m4-4l4 4" />
                    </svg>
                  </div>
                  <p class="text-gray-300 mb-1">
                    Drop your logo here, or
                    <span class="text-blue-400 font-medium">click to browse</span>
                  </p>
                  <p class="text-xs text-gray-500">Up to 2MB</p>
                  <input ref="logoInput" type="file" accept="image/*" class="hidden" @change="handleLogoUpload" />
                </div>

                <div v-if="logoPreview" class="relative group mt-4 inline-block">
                  <img :src="logoPreview" class="h-24 w-24 object-contain rounded-lg border-2 border-slate-600" />
                  <div
                    class="absolute inset-0 bg-black bg-opacity-70 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2 rounded-lg"
                  >
                    <button
                      @click="viewImage(logoPreview)"
                      class="text-[#D8D8D8]  text-xs bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-md transition-colors"
                    >
                      View
                    </button>
                    <button
                      @click="removeLogo"
                      class="text-[#D8D8D8]  text-xs bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded-md transition-colors"
                    >
                      Remove
                    </button>
                  </div>
                </div>
              </div>

              <!-- Photos -->
              <div class="form-group-dark">
                <label class="form-label-dark">Photos (maximum: 10)</label>
                <div
                  class="border-2 border-dashed border-slate-600 rounded-lg p-8 text-center cursor-pointer hover:border-blue-500 bg-slate-700 hover:bg-slate-600 transition-all duration-200"
                  @click="triggerImagesInput"
                >
                  <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 0L8 8m4-4l4 4" />
                    </svg>
                  </div>
                  <p class="text-gray-300 mb-1">
                    Drop your image(s) here, or
                    <span class="text-blue-400 font-medium">click to browse</span>
                  </p>
                  <p class="text-xs text-gray-500">Up to 2MB each</p>
                  <input ref="imagesInput" type="file" multiple accept="image/*" class="hidden" @change="handleImagesUpload" />
                </div>

                <div v-if="images.length > 0" class="grid grid-cols-5 gap-3 mt-4">
                  <div v-for="(image, index) in images" :key="index" class="relative group border-2 border-slate-600 rounded-lg overflow-hidden">
                    <img :src="image.preview" class="h-24 w-full object-cover" />
                    <div class="absolute inset-0 bg-black bg-opacity-70 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                      <button
                        @click="viewImage(image.preview)"
                        class="text-[#D8D8D8]  text-xs bg-blue-600 hover:bg-blue-700 px-2 py-1 rounded transition-colors"
                      >
                        View
                      </button>
                      <button
                        @click="removeImage(index)"
                        class="text-[#D8D8D8]  text-xs bg-red-600 hover:bg-red-700 px-2 py-1 rounded transition-colors"
                      >
                        Remove
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div> <!-- /Tab 3 -->
          </div>
        </div>
      </div>
      <!-- Footer (fixed; non-scrolling) -->
     <div class="px-6 py-4  border-slate-700 flex justify-end gap-3 shrink-0">
  <button @click="emitClose" class="px-6 py-2.5 rounded-lg bg-slate-600 text-[#D8D8D8] font-medium hover:bg-slate-500 transition-colors">
    Cancel
  </button>

  <!-- Continue button - shows on steps 1 and 2 -->
  <button
    v-if="currentTab < tabs.length - 1"
    @click="nextStep"
    class="px-8 py-2.5 rounded-lg bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-[#D8D8D8] font-semibold hover:bg-blue-700 transition-colors"
  >
    Continue
  </button>

  <!-- Finish button - shows on step 3 (last step) -->
  <button
    v-if="currentTab === tabs.length - 1"
    @click="emitClose"
    class="px-8 py-2.5 rounded-lg bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-[#D8D8D8] font-semibold hover:bg-blue-700 transition-colors"
  >
    Finish
  </button>
</div>
    </div>

    <!-- Notification -->
    <Notification
      :show="notification.show"
      :message="notification.message"
      :type="notification.type"
      @close="closeNotification"
    />
  </Modal>
</template>

<script>
import { ref, reactive, computed, watch, onMounted } from "vue";
import CustomDropdown from "./CustomDropdown.vue";
import axiosInstance from "../../plugins/axios";
import { useAuthStore } from "../../store/auth";
import Modal from "./Modal.vue";
import Notification from "./Notification.vue";

export default {
  components: { CustomDropdown, Modal, Notification },
  props: { modelValue: Boolean },
  emits: ["update:modelValue", "update-settings"],
  setup(props, { emit }) {
    const currentTab = ref(0);
    const auth = useAuthStore();

    function emitClose() {
      emit("update:modelValue", false);
    }

    const knowledgeData = reactive({
      businessLanguage: "en",
      businessName: "",
      description: "",
      EIN: "",
      website: "",
      phoneNumber: "",
      email: "",
      streetAddress: "",
      city: "",
      state: "",
      country: "",
      postalCode: "",
    });

    function selectKnowledgeLanguage(language, closeDropdown) {
      knowledgeData.businessLanguage = language.code;
      closeDropdown();
    }

    const tabs = ref([
      { name: "Business Info", icon: "information" },
      { name: "Services", icon: "information" },
      { name: "Images & Videos", icon: "information" },
    ]);

    const languages = ref([
      { code: "en", name: "English", flag: "🇺🇸" },
    
    ]);

    // (All functionality unchanged)
    const existingTotalServices = ref([]);
    const loadingTotalServices = ref(false);
    const totalServicesError = ref("");
    const newTotalServiceInput = ref("");

    const localKeywords = ref([]);
    const websiteKeywords = ref([]);
    const newLocalKeyword = ref("");
    const newWebsiteKeyword = ref("");
    const isAddingLocal = ref(false);
    const isAddingWebsite = ref(false);

    const logoInput = ref(null);
    const imagesInput = ref(null);
    const logoPreview = ref(null);
    const images = ref([]);
    const isRemovingLocal = ref(false);
    const isRemovingWebsite = ref(false);

    const isAddingService = ref(false);

    const notification = reactive({
      show: false,
      message: "",
      type: "info",
    });

    const addressInput = ref(null);
    const addressAutocomplete = ref(null);
    const GMAPS_KEY = import.meta.env.VITE_GOOGLE_MAPS_API_KEY || "";

    function getProjectId() {
      const projectId = auth?.user?.project_id || auth?.user?.projectId || auth?.project_id;
      return projectId || null;
    }

    function showNotification(message, type = "error") {
      notification.message = message;
      notification.type = type;
      notification.show = true;
    }

    function closeNotification() {
      notification.show = false;
    }

    async function fetchTotalServices() {
      try {
        loadingTotalServices.value = true;
        totalServicesError.value = "";

        const projectId = getProjectId();
        if (!projectId) {
          loadingTotalServices.value = false;
          return;
        }

        const response = await axiosInstance.get(`get-services/${projectId}`);
        const services = response.data.data || response.data.services || response.data || [];

        if (Array.isArray(services)) {
          existingTotalServices.value = services.filter((service) => {
            const serviceType = service.type || service.service_type;
            return !serviceType || serviceType === "total";
          });
        } else {
          existingTotalServices.value = [];
        }
      } catch (error) {
        if (error.response?.status === 404) {
          existingTotalServices.value = [];
          totalServicesError.value = "";
        } else {
          totalServicesError.value = error.response?.data?.message || "Failed to load services";
          existingTotalServices.value = [];
          console.error("Failed to load existing services:", error);
        }
      } finally {
        loadingTotalServices.value = false;
      }
    }

    async function addNewTotalService() {
      const serviceValue = newTotalServiceInput.value.trim();
      if (!serviceValue) {
        showNotification("Please enter a service name before adding.", "warning");
        return;
      }
      if (existingTotalServices.value.length >= 5) {
        showNotification("Maximum 5 total services allowed.", "warning");
        return;
      }
      const exists = existingTotalServices.value.some((service) => {
        const serviceName =
          typeof service === "string" ? service : service.name || service.service || service.title || "";
        return serviceName.toLowerCase() === serviceValue.toLowerCase();
      });
      if (exists) {
        showNotification("This service already exists.", "info");
        newTotalServiceInput.value = "";
        return;
      }

      try {
        isAddingService.value = true;
        const projectId = getProjectId();
        const payload = { projectId, service: serviceValue, type: "total" };
        const response = await axiosInstance.post("add-services", payload);
        const newService = response.data.data || response.data.service || { service: serviceValue };
        existingTotalServices.value.push(newService);
        showNotification("Service added successfully!", "success");
        newTotalServiceInput.value = "";
      } catch (error) {
        const errorMessage =
          error.response?.data?.message ||
          error.response?.data?.error ||
          error.message ||
          "Failed to add service. Please try again.";
        showNotification(errorMessage, "error");
      } finally {
        isAddingService.value = false;
      }
    }

    async function removeTotalServicePill(index, service) {
      const serviceName =
        typeof service === "string" ? service : service.name || service.service || service.title || "";
      const removedService = existingTotalServices.value.splice(index, 1)[0];

      try {
        const projectId = getProjectId();
        const payload = { projectId, service: serviceName };
        await axiosInstance.delete("remove-services", { data: payload });
        showNotification("Service removed successfully!", "info");
      } catch (error) {
        existingTotalServices.value.splice(index, 0, removedService);
        showNotification("Failed to remove service from server.", "error");
      }
    }

    function onTotalServiceKeydown(e) {
      if (e.key === "Enter") {
        e.preventDefault();
        addNewTotalService();
      }
    }

    function splitToKeywords(str) {
      return String(str)
        .split(",")
        .map((k) => k.trim())
        .filter((k) => k.length > 0);
    }

    function normalizeKeywords(raw) {
      if (!raw) return [];
      if (typeof raw === "string") return splitToKeywords(raw);
      if (typeof raw === "object" && !Array.isArray(raw) && raw.keyword) return splitToKeywords(raw.keyword);
      if (Array.isArray(raw) && raw.every((v) => typeof v === "string")) {
        return raw.map((k) => k.trim()).filter((k) => k.length > 0);
      }
      if (Array.isArray(raw)) {
        const extracted = raw
          .map((item) => {
            if (!item) return [];
            if (typeof item === "string") return [item];
            if (typeof item === "object" && item.keyword) return splitToKeywords(item.keyword);
            return [];
          })
          .flat();
        return extracted.map((k) => k.trim()).filter((k) => k.length > 0);
      }
      return [];
    }

    function loadKeywordsFromAuth() {
      const user = auth?.user;
      if (user?.keywords) {
        const localRaw = user.keywords.local_keywords || [];
        const websiteRaw = user.keywords.website_keywords || [];
        localKeywords.value = normalizeKeywords(localRaw);
        websiteKeywords.value = normalizeKeywords(websiteRaw);
        console.log("Loaded keywords from auth:", {
          local: localKeywords.value,
          website: websiteKeywords.value,
        });
      }
    }

    async function removeLocalKeyword(index) {
      try {
        isRemovingLocal.value = true;
        const projectId = getProjectId();
        if (!projectId) {
          showNotification("Missing project id.");
          return;
        }

        const removedKeyword = localKeywords.value.splice(index, 1)[0];
        const updatedKeywords = localKeywords.value.join(", ");
        await axiosInstance.post("business-graph-keywords/store", {
          project_id: projectId,
          local_keywords: updatedKeywords,
        });

        if (auth.setKeywords) {
          auth.setKeywords({
            website_keywords: websiteKeywords.value.join(", "),
            local_keywords: updatedKeywords,
          });
        }

        try {
          auth.removeLocalKeywordFromStore && auth.removeLocalKeywordFromStore(removedKeyword);
        } catch {}
        showNotification("Local keyword removed!", "success");
      } catch (e) {
        localKeywords.value.splice(index, 0, removedKeyword);
        const msg = e?.response?.data?.message || e?.message || "Failed to remove local keyword";
        showNotification(msg, "error");
      } finally {
        isRemovingLocal.value = false;
      }
    }

    async function removeWebsiteKeyword(index) {
      try {
        isRemovingWebsite.value = true;
        const projectId = getProjectId();
        if (!projectId) {
          showNotification("Missing project id.");
          return;
        }

        const removedKeyword = websiteKeywords.value.splice(index, 1)[0];
        const updatedKeywords = websiteKeywords.value.join(", ");

        await axiosInstance.post("business-graph-keywords/store", {
          project_id: projectId,
          website_keywords: updatedKeywords,
        });

        if (auth.setKeywords) {
          auth.setKeywords({
            website_keywords: updatedKeywords,
            local_keywords: localKeywords.value.join(", "),
          });
        }

        try {
          auth.removeWebsiteKeywordFromStore && auth.removeWebsiteKeywordFromStore(removedKeyword);
        } catch {}
        showNotification("Website keyword removed!", "success");
      } catch (e) {
        websiteKeywords.value.splice(index, 0, removedKeyword);
        const msg = e?.response?.data?.message || e?.message || "Failed to remove website keyword";
        showNotification(msg, "error");
      } finally {
        isRemovingWebsite.value = false;
      }
    }

    async function addLocalKeyword() {
      const kw = (newLocalKeyword.value || "").trim();
      if (!kw) return;
      try {
        isAddingLocal.value = true;
        const projectId = getProjectId();
        if (!projectId) {
          showNotification("Missing project id.");
          return;
        }
        const existing = Array.isArray(localKeywords.value) ? localKeywords.value.slice() : [];
        if (existing.some((k) => String(k).toLowerCase() === kw.toLowerCase())) {
          showNotification("Keyword already added.", "info");
          newLocalKeyword.value = "";
          return;
        }
        const joined = [...existing, kw].join(", ");
        await axiosInstance.post("business-graph-keywords/store", {
          project_id: projectId,
          local_keywords: joined,
        });
        localKeywords.value.push(kw);

        if (auth.setKeywords) {
          auth.setKeywords({
            website_keywords: websiteKeywords.value.join(", "),
            local_keywords: joined,
          });
        }
        try {
          auth.addLocalKeywordToStore && auth.addLocalKeywordToStore(kw);
        } catch {}
        newLocalKeyword.value = "";
        showNotification("Local keyword added!", "success");
      } catch (e) {
        const msg = e?.response?.data?.message || e?.message || "Failed to add local keyword";
        showNotification(msg, "error");
      } finally {
        isAddingLocal.value = false;
      }
    }

    async function addWebsiteKeyword() {
      const kw = (newWebsiteKeyword.value || "").trim();
      if (!kw) return;
      try {
        isAddingWebsite.value = true;
        const projectId = getProjectId();
        if (!projectId) {
          showNotification("Missing project id.");
          return;
        }
        const existing = Array.isArray(websiteKeywords.value) ? websiteKeywords.value.slice() : [];
        if (existing.some((k) => String(k).toLowerCase() === kw.toLowerCase())) {
          showNotification("Keyword already added.", "info");
          newWebsiteKeyword.value = "";
          return;
        }
        const joined = [...existing, kw].join(", ");
        await axiosInstance.post("business-graph-keywords/store", {
          project_id: projectId,
          website_keywords: joined,
        });
        websiteKeywords.value.push(kw);

        if (auth.setKeywords) {
          auth.setKeywords({
            website_keywords: joined,
            local_keywords: localKeywords.value.join(", "),
          });
        }
        try {
          auth.addWebsiteKeywordToStore && auth.addWebsiteKeywordToStore(kw);
        } catch {}
        newWebsiteKeyword.value = "";
        showNotification("Website keyword added!", "success");
      } catch (e) {
        const msg = e?.response?.data?.message || e?.message || "Failed to add website keyword";
        showNotification(msg, "error");
      } finally {
        isAddingWebsite.value = false;
      }
    }

    const triggerLogoInput = () => logoInput.value.click();
    const triggerImagesInput = () => imagesInput.value.click();

    const handleLogoUpload = (event) => {
      const file = event.target.files[0];
      if (file && file.size <= 2 * 1024 * 1024) {
        logoPreview.value = URL.createObjectURL(file);
        showNotification("Logo uploaded successfully!", "success");
      } else {
        showNotification("Logo must be under 2MB", "error");
      }
    };

    const handleImagesUpload = (event) => {
      const selected = Array.from(event.target.files);
      const valid = selected.filter((file) => file.size <= 2 * 1024 * 1024);
      if (images.value.length + valid.length <= 10) {
        images.value.push(
          ...valid.map((file) => ({
            file,
            preview: URL.createObjectURL(file),
          }))
        );
        showNotification(`${valid.length} image(s) uploaded successfully!`, "success");
      } else {
        showNotification("Maximum 10 images allowed, each up to 2MB.", "error");
      }
    };

    const removeLogo = () => {
      logoPreview.value = null;
    };

    const removeImage = (index) => {
      images.value.splice(index, 1);
    };

    const viewImage = (src) => {
      window.open(src, "_blank");
    };

    const completionFields = computed(() => {
      const values = [];
      Object.entries(knowledgeData).forEach(([key, value]) => {
        if (typeof value !== "object") values.push(value);
      });
      values.push(...existingTotalServices.value);
      values.push(...localKeywords.value);
      values.push(...websiteKeywords.value);
      return values;
    });

    const completionPercent = computed(() => {
      const values = completionFields.value;
      const total = values.length || 1;
      const filled = values.filter((v) => (typeof v === "string" ? v.trim() : v) && String(v).length > 0).length;
      return Math.round((filled / total) * 100);
    });

    watch(
      [completionPercent, existingTotalServices, localKeywords, websiteKeywords, () => knowledgeData],
      () => {
        emit("update-settings", { completion: completionPercent.value });
      },
      { deep: true, immediate: true }
    );

    function loadGoogleMaps(key) {
      if (window.google?.maps) return Promise.resolve(window.google);
      if (!window._gmapsPromise) {
        window._gmapsPromise = new Promise((resolve, reject) => {
          const s = document.createElement("script");
          s.src = `https://maps.googleapis.com/maps/api/js?key=${key}&libraries=places`;
          s.async = true;
          s.onerror = reject;
          s.onload = () => resolve(window.google);
          document.head.appendChild(s);
        });
      }
      return window._gmapsPromise;
    }

    async function initAddressAutocomplete() {
      if (!GMAPS_KEY || addressAutocomplete.value) return;
      try {
        await loadGoogleMaps(GMAPS_KEY);
        if (addressInput.value) {
          addressAutocomplete.value = new google.maps.places.Autocomplete(addressInput.value, {
            fields: ["address_components", "formatted_address", "geometry", "place_id"],
            types: ["address"],
          });
          addressAutocomplete.value.addListener("place_changed", () => {
            const place = addressAutocomplete.value.getPlace();
            if (place?.address_components) fillAddressFromPlace(place);
          });
        }
      } catch (error) {
        console.warn("Failed to initialize Google Maps autocomplete:", error);
      }
    }

    function fillAddressFromPlace(place) {
      const components = place.address_components;
      knowledgeData.streetAddress = "";
      knowledgeData.city = "";
      knowledgeData.state = "";
      knowledgeData.country = "";
      knowledgeData.postalCode = "";
      components.forEach((component) => {
        const types = component.types;
        if (types.includes("street_number")) {
          knowledgeData.streetAddress = component.long_name;
        }
        if (types.includes("route")) {
          knowledgeData.streetAddress = knowledgeData.streetAddress
            ? `${knowledgeData.streetAddress} ${component.long_name}`
            : component.long_name;
        }
        if (types.includes("locality")) knowledgeData.city = component.long_name;
        if (types.includes("administrative_area_level_1")) knowledgeData.state = component.long_name;
        if (types.includes("country")) knowledgeData.country = component.long_name;
        if (types.includes("postal_code")) knowledgeData.postalCode = component.long_name;
      });
      showNotification("Address fields filled from Google Places", "success");
    }

    function onTabClick(tabIndex) {
      currentTab.value = tabIndex;
    }
    function nextStep() {
      if (currentTab.value < tabs.value.length - 1) currentTab.value += 1;
    }

    onMounted(async () => {
      try {
        const u = auth?.user || {};
        loadKeywordsFromAuth();

        if (!knowledgeData.businessName) {
          knowledgeData.businessName = u.project_name || u.business_name || u.organization || u.full_name || "";
        }
        if (!knowledgeData.website) knowledgeData.website = u.project_url || u.web || u.domain || "";
        if (!knowledgeData.email) knowledgeData.email = u.email || u.contact_email || "";
        if (!knowledgeData.phoneNumber) knowledgeData.phoneNumber = u.phone || u.phone_number || u.contact_phone || "";

        if (!knowledgeData.streetAddress) knowledgeData.streetAddress = u.street_address || "";
        if (!knowledgeData.city && u.city) knowledgeData.city = u.city;
        if (!knowledgeData.state && u.state) knowledgeData.state = u.state;
        if (!knowledgeData.country && (u.country || u.country_code)) knowledgeData.country = u.country || u.country_code || "";
        if (!knowledgeData.postalCode && (u.zip_code || u.postal_code)) knowledgeData.postalCode = u.zip_code || u.postal_code || "";

        if (!knowledgeData.EIN) {
          const possibleEin =
            u.employee_identification_number ||
            u.ein_number ||
            u.EIN ||
            (u.profile && u.profile.employee_identification_number) ||
            "";
          if (possibleEin) {
            const digits = String(possibleEin).replace(/\D/g, "").slice(0, 9);
            knowledgeData.EIN = digits || String(possibleEin);
          }
        }

        await fetchTotalServices();
      } catch (e) {
        console.error("Error during component initialization:", e);
      }
    });

    return {
      currentTab,
      knowledgeData,
      tabs,
      languages,
      existingTotalServices,
      loadingTotalServices,
      totalServicesError,
      newTotalServiceInput,
      localKeywords,
      websiteKeywords,
      newLocalKeyword,
      newWebsiteKeyword,
      isAddingLocal,
      isAddingWebsite,
      logoInput,
      imagesInput,
      logoPreview,
      images,
      isAddingService,
      notification,
      completionPercent,
      addressInput,
      emitClose,
      selectKnowledgeLanguage,
      showNotification,
      closeNotification,
      fetchTotalServices,
      addNewTotalService,
      removeTotalServicePill,
      onTotalServiceKeydown,
      loadKeywordsFromAuth,
      addLocalKeyword,
      addWebsiteKeyword,
      triggerLogoInput,
      triggerImagesInput,
      handleLogoUpload,
      handleImagesUpload,
      removeLogo,
      removeImage,
      viewImage,
      initAddressAutocomplete,
      fillAddressFromPlace,
      onTabClick,
      nextStep,
      isRemovingLocal,
      isRemovingWebsite,
      removeLocalKeyword,
      removeWebsiteKeyword,
    };
  },
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@100;200;300;400;500;600;700;800;900&display=swap');
.urbanist-heading {
  font-family: 'Urbanist', sans-serif;
}
.form-group-dark {
  @apply mb-6;
}
.form-label-dark {
  @apply block text-sm font-medium text-gray-300 mb-2;
}
.form-input-dark,
.form-textarea-dark,
.form-select-dark {
  @apply w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-[#D8D8D8]  placeholder-gray-400;
  @apply focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500;
  @apply transition-colors duration-200;
}
.form-textarea-dark {
  @apply resize-none;
}
.form-select-dark {
  @apply cursor-pointer;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>
