<template>

  <Notification
    :show="notification.show"
    :message="notification.message"
    :type="notification.type"
    @close="closeNotification"
  />
</template>

<script>
import {
  ref,
  reactive,
  computed,
  onMounted,
  onBeforeUnmount,
  nextTick,
  watch,
} from "vue";
import axios from "axios";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "../../store/auth";
import Notification from "../common/Notification.vue";
import LocationAutocomplete from "../common/LocationAutocomplete.vue";
import KeywordResearch from "./KeywordResearch.vue";
import PaymentPlan from "./PaymentPlan.vue";
import axiosInstance from "../../plugins/axios";
import { handleResponse } from "../../services/responseHandler";
import {  setCurrentOnboardingProgress, markOnboardingComplete, startOnboarding } from "../../utils/onboardingUtils";



console.log("=== UUID DIAGNOSTIC ===");
console.log("1. website_id:", localStorage.getItem("website_id"));
console.log("2. project_data:", localStorage.getItem("project_data"));
console.log("3. onboarding_state:", localStorage.getItem("onboarding_state"));
console.log("4. user:", localStorage.getItem("user"));
export default {
  name: "RegisterForm",
  components: {
    Notification,
    LocationAutocomplete,
    KeywordResearch,
    PaymentPlan,
  },
  props: {
    forceOnboarding: {
      type: Boolean,
      default: false,
    },
  },

  setup(props) {
    const router = useRouter();
    const route = useRoute();
    const authStore = useAuthStore();
    const pluginInfo = reactive({
      status: "",
      website: "",
      websiteId: "",
    });
    const paymentStep = ref(1);
    const uuidCopied = ref(false);
    const isFlipped = ref(false);
    const streetInput = ref(null);
    const isProcessing = ref(false);
    const newWebsiteKeyword = ref("");
const newLocalKeyword = ref("");
const isAddingWebsiteKeyword = ref(false);
const isAddingLocalKeyword = ref(false);
    const formattedWebsite = computed({
  get: () => personalInfo.website,
  set: (val) => {
    // Remove trailing slashes
    personalInfo.website = (val || '').replace(/\/+$/, '');
  },
});
const serviceCount = computed(() => {
  if (!personalInfo.services || !personalInfo.services.trim()) return 0;
  return personalInfo.services.split(',').filter(s => s.trim()).length;
});

const servicesValid = computed(() => serviceCount.value <= 3);

// Computed property that enforces the 3-service limit
const formattedServices = computed({
  get: () => personalInfo.services,
  set: (val) => {
    if (!val || !val.trim()) {
      personalInfo.services = '';
      return;
    }
    
    // Split by comma and filter out empty entries
    const services = val.split(',').filter(s => s.trim());
    
    // Limit to 3 services
    if (services.length <= 3) {
      personalInfo.services = val;
    } else {
      // If more than 3, only keep the first 3
      personalInfo.services = services.slice(0, 3).join(', ');
      showNotification('Maximum 3 services allowed', 'warning');
    }
  },
});
const handleAnswerSelection = () => {
  // Small delay for visual feedback before moving to next question
  setTimeout(() => {
    if (psychometricTest.currentQuestion < psychometricTest.totalQuestions) {
      psychometricTest.currentQuestion++;
    } else {
      // If it's the last question, complete the assessment
      completeAssessment();
    }
  }, 300); 
};
// Add this method near your other utility functions
const prefillFromAuthStore = () => {
  try {
    const user = authStore.user;
    
    if (!user) {
      console.log('No user data in auth store to prefill');
      return;
    }

    console.log('🔄 Pre-filling onboarding form from auth store:', user);

    // Step 1 fields - Personal Info
    if (user.full_name) personalInfo.fullName = user.full_name;
    if (user.email) personalInfo.email = user.email;
    if (user.phone) personalInfo.contactNumber = user.phone;
    if (user.birth_date) personalInfo.dateOfBirth = user.birth_date;
    
    // Address fields
    if (user.street_address) personalInfo.streetAddress = user.street_address;
    if (user.city) personalInfo.city = user.city;
    if (user.state && user.state !== "0") personalInfo.state = user.state;
    if (user.zip_code || user.post_code) personalInfo.postalCode = user.zip_code || user.post_code;
    if (user.country) personalInfo.country = user.country;
    
    // Business information
    if (user.public_business_name) personalInfo.publicBusinessName = user.public_business_name;
    if (user.doing_business_name) personalInfo.dbaName = user.doing_business_name;
    if (user.local_business_name) personalInfo.legalBusinessName = user.local_business_name;
    if (user.employee_identification_number) personalInfo.einNumber = user.employee_identification_number;
    if (user.entity_type) personalInfo.entityType = user.entity_type;
    if (user.industry) personalInfo.industry = user.industry;
    if (user.services) personalInfo.services = Array.isArray(user.services) ? user.services.join(', ') : user.services;
    
    // Website
    if (user.project_url) {
      personalInfo.website = user.project_url;
      websiteUrl.value = user.project_url;
      pluginInfo.website = user.project_url;
    }
    
    // ✅ FIXED: Try multiple sources for website_id (UUID)
    let foundWebsiteId = null;
    
    // Source 1: Auth store user
    if (user.website_id && String(user.website_id).includes("-")) {
      foundWebsiteId = user.website_id;
      console.log("✅ Found UUID from auth store user:", foundWebsiteId);
    }
    
    // Source 2: Direct localStorage key
    if (!foundWebsiteId) {
      const storedWebsiteId = localStorage.getItem("website_id");
      if (storedWebsiteId && storedWebsiteId.includes("-")) {
        foundWebsiteId = storedWebsiteId;
        console.log("✅ Found UUID from localStorage 'website_id':", foundWebsiteId);
      }
    }
    
    // Source 3: project_data in localStorage
    if (!foundWebsiteId) {
      try {
        const projectData = localStorage.getItem("project_data");
        if (projectData) {
          const project = JSON.parse(projectData);
          if (project.website_id && String(project.website_id).includes("-")) {
            foundWebsiteId = project.website_id;
            console.log("✅ Found UUID from project_data:", foundWebsiteId);
          }
        }
      } catch (e) {
        console.warn("Failed to parse project_data:", e);
      }
    }
    
    // Source 4: onboarding_state in localStorage
    if (!foundWebsiteId) {
      try {
        const onboardingState = localStorage.getItem("onboarding_state");
        if (onboardingState) {
          const state = JSON.parse(onboardingState);
          if (state.pluginInfo?.websiteId && String(state.pluginInfo.websiteId).includes("-")) {
            foundWebsiteId = state.pluginInfo.websiteId;
            console.log("✅ Found UUID from onboarding_state:", foundWebsiteId);
          }
        }
      } catch (e) {
        console.warn("Failed to parse onboarding_state:", e);
      }
    }
    
    // Apply the found UUID
    if (foundWebsiteId) {
      pluginInfo.websiteId = foundWebsiteId;
      localStorage.setItem("website_id", foundWebsiteId);  // Ensure it's saved
      console.log("✅ pluginInfo.websiteId set to:", foundWebsiteId);
    } else {
      console.warn("⚠️ No valid UUID found from any source!");
    }
    
    // Store project_id separately (don't touch websiteId)
    if (user.project_id) {
      localStorage.setItem("project_id", user.project_id.toString());
    }
    
    if (user.plugin_activated !== undefined) {
      pluginInfo.status = user.plugin_activated ? 'active' : 'inactive';
    }
    
    // Step 3 - Keywords
    if (user.keywords?.website_keywords) {
      const keywordTerms = user.keywords.website_keywords.split(',').map(k => k.trim()).filter(Boolean);
      if (keywordTerms.length > 0) {
        step3SelectedKeywords.value = keywordTerms.map(term => ({ term }));
      }
    }
    
    // Step 4 - Business address and local keywords
    if (user.business_address) {
      localSEO.businessSearch = user.business_address;
    }
    
    if (user.keywords?.local_keywords) {
      const localKeywordTerms = user.keywords.local_keywords.split(',').map(k => k.trim()).filter(Boolean);
      if (localKeywordTerms.length > 0) {
        step4SelectedKeywords.value = localKeywordTerms.map(term => ({ term }));
      }
    }
    
    // Step 5 - Integrations
    if (user.gsc_connected) integrations.gscConnected = user.gsc_connected;
    if (user.gbp_connected) integrations.gbpConnected = user.gbp_connected;

    console.log('✅ Form pre-filled successfully from auth store');
  } catch (e) {
    console.warn('Failed to prefill from auth store:', e);
  }
};
    // Add these new reactive variables
    const showStep5CompletionModal = ref(false);
    const showFinalCompletionModal = ref(false);

    // Card display computed properties
    const cardName = computed(() => billingInfo.fullName?.toUpperCase() || "");

    const formattedCardNumber = computed(() => {
      // This is for DISPLAYING on the visual card in the sidebar
      if (!billingInfo.cardNumber) return "•••• •••• •••• ••••";
      const digits = billingInfo.cardNumber.replace(/\s/g, "");
      const paddedNumber = digits.padEnd(16, "•");
      return paddedNumber.match(/.{1,4}/g)?.join(" ") || "•••• •••• •••• ••••";
    });

    const formattedExpiry = computed(() => {
      return billingInfo.expiryDate || "08/24";
    });
    const formattedCVC = computed({
      get: () => billingInfo.cvc || "",
      set: (val) => {
        billingInfo.cvc = val.replace(/\D/g, "").substring(0, 3);
      },
    });

    //keywords
    const step3SelectedKeywords = ref([]);
    const step4SelectedKeywords = ref([]);

    const handleStep3KeywordsUpdate = (selected) => {
      step3SelectedKeywords.value = selected;
      console.log("Step 3 selected keywords:", selected);
    };

    const handleStep4KeywordsUpdate = (selected) => {
      step4SelectedKeywords.value = selected;
      console.log("Step 4 selected keywords:", selected);
    };

    const handleMaxKeywordsReached = (max) => {
      showNotification(`You can only select up to ${max} keywords`, "warning");
    };
    // Add notification state
    const notification = reactive({
      show: false,
      message: "",
      type: "info",
    });

    const showNotification = (message, type = "info") => {
      notification.message = message;
      notification.type = type;
      notification.show = true;
    };

    const closeNotification = () => {
      notification.show = false;
    };

    // Main view state
    const currentView = ref(props.forceOnboarding ? "loading" : "register");
const prefillFromLocalStorage = () => {
  try {
    const userRaw = localStorage.getItem("user");
    if (userRaw) {
      const userObj = JSON.parse(userRaw);
      
      // Personal info
      if (userObj?.name) personalInfo.fullName = userObj.name;
      if (userObj?.full_name) personalInfo.fullName = userObj.full_name;
      if (userObj?.email) personalInfo.email = userObj.email;
      if (userObj?.phone) personalInfo.contactNumber = userObj.phone;
      if (userObj?.birth_date) personalInfo.dateOfBirth = userObj.birth_date;
      
      // Address
      if (userObj?.street_address) personalInfo.streetAddress = userObj.street_address;
      if (userObj?.city) personalInfo.city = userObj.city;
      if (userObj?.state && userObj.state !== "0") personalInfo.state = userObj.state;
      if (userObj?.zip_code || userObj?.post_code) personalInfo.postalCode = userObj.zip_code || userObj.post_code;
      if (userObj?.country) personalInfo.country = userObj.country;
      
      // Business info
      if (userObj?.public_business_name) personalInfo.publicBusinessName = userObj.public_business_name;
      if (userObj?.doing_business_name) personalInfo.dbaName = userObj.doing_business_name;
      if (userObj?.local_business_name) personalInfo.legalBusinessName = userObj.local_business_name;
      if (userObj?.employee_identification_number) personalInfo.einNumber = userObj.employee_identification_number;
      if (userObj?.entity_type) personalInfo.entityType = userObj.entity_type;
      if (userObj?.industry) personalInfo.industry = userObj.industry;
      if (userObj?.services) personalInfo.services = Array.isArray(userObj.services) ? userObj.services.join(', ') : userObj.services;
      
      // Website
      if (userObj?.project_url) {
        personalInfo.website = userObj.project_url;
        websiteUrl.value = userObj.project_url;
      }
      
      // Business address for step 4
      if (userObj?.business_address) localSEO.businessSearch = userObj.business_address;
    }
    
    // ✅ FIXED: Try multiple sources for website_id (UUID)
    // Only set if not already set by prefillFromAuthStore
    if (!pluginInfo.websiteId || !String(pluginInfo.websiteId).includes("-")) {
      let foundWebsiteId = null;
      
      // Source 1: user object in localStorage
      const userRaw2 = localStorage.getItem("user");
      if (userRaw2) {
        try {
          const userObj = JSON.parse(userRaw2);
          if (userObj?.website_id && String(userObj.website_id).includes("-")) {
            foundWebsiteId = userObj.website_id;
            console.log("✅ [localStorage] Found UUID from user object:", foundWebsiteId);
          }
        } catch (e) {}
      }
      
      // Source 2: Direct website_id key
      if (!foundWebsiteId) {
        const storedWebsiteId = localStorage.getItem("website_id");
        if (storedWebsiteId && storedWebsiteId.includes("-")) {
          foundWebsiteId = storedWebsiteId;
          console.log("✅ [localStorage] Found UUID from 'website_id' key:", foundWebsiteId);
        }
      }
      
      // Source 3: project_data
      if (!foundWebsiteId) {
        try {
          const projectData = localStorage.getItem("project_data");
          if (projectData) {
            const project = JSON.parse(projectData);
            if (project.website_id && String(project.website_id).includes("-")) {
              foundWebsiteId = project.website_id;
              console.log("✅ [localStorage] Found UUID from project_data:", foundWebsiteId);
            }
          }
        } catch (e) {}
      }
      
      // Source 4: onboarding_state
      if (!foundWebsiteId) {
        try {
          const onboardingState = localStorage.getItem("onboarding_state");
          if (onboardingState) {
            const state = JSON.parse(onboardingState);
            if (state.pluginInfo?.websiteId && String(state.pluginInfo.websiteId).includes("-")) {
              foundWebsiteId = state.pluginInfo.websiteId;
              console.log("✅ [localStorage] Found UUID from onboarding_state:", foundWebsiteId);
            }
          }
        } catch (e) {}
      }
      
      if (foundWebsiteId) {
        pluginInfo.websiteId = foundWebsiteId;
        localStorage.setItem("website_id", foundWebsiteId);
        console.log("✅ [localStorage] pluginInfo.websiteId set to:", foundWebsiteId);
      }
    }
    
    // Also check onboarding_prefill
    const prefillRaw = localStorage.getItem("onboarding_prefill");
    if (prefillRaw) {
      const pre = JSON.parse(prefillRaw);
      if (pre.full_name && !personalInfo.fullName) personalInfo.fullName = pre.full_name;
      if (pre.email && !personalInfo.email) personalInfo.email = pre.email;
      if (pre.contact_number && !personalInfo.contactNumber) personalInfo.contactNumber = pre.contact_number;
      if (pre.secondary_contact && !personalInfo.secondaryContact) personalInfo.secondaryContact = pre.secondary_contact;
      if (pre.website && !personalInfo.website) personalInfo.website = pre.website;
      if (pre.public_business_name && !personalInfo.publicBusinessName) personalInfo.publicBusinessName = pre.public_business_name;
      if (pre.dba_name && !personalInfo.dbaName) personalInfo.dbaName = pre.dba_name;
      if (pre.legal_business_name && !personalInfo.legalBusinessName) personalInfo.legalBusinessName = pre.legal_business_name;
      if (pre.entity_type && !personalInfo.entityType) personalInfo.entityType = pre.entity_type;
      if (pre.ein_number && !personalInfo.einNumber) personalInfo.einNumber = pre.ein_number;
      if (pre.industry && !personalInfo.industry) personalInfo.industry = pre.industry;
    }
    
    console.log('✅ Form pre-filled from localStorage');
  } catch (e) {
    console.warn("Failed to prefill onboarding from localStorage", e);
  }
};

    const activeStep = computed({
      get() {
        const path = route.path;
        if (path.includes("/step")) {
          const stepMatch = path.match(/step(\d+)/);
          if (stepMatch) {
            const stepNumber = parseInt(stepMatch[1]);
            return isNaN(stepNumber) || stepNumber < 1 || stepNumber > 7
              ? 1
              : stepNumber;
          }
        }
        return 1;
      },
      set(newStep) {
        if (newStep >= 1 && newStep <= 7) {
          router.push(`/onboarding/step${newStep}`);
        }
      },
    });
    const loadingTitle = ref("Setting up your account...");
    const loadingMessage = ref("Please wait while we create your workspace");

    // === GSC connect state ===
    const isConnectingGSC = ref(false);
    const gscConnectError = ref("");
    const gscConnectSuccess = ref(false);

    // === GBP connect state ===
    const isConnectingGBP = ref(false);
    const gbpConnectError = ref("");
    const gbpConnectSuccess = ref(false);

    const connectGBP = async () => {
      try {
        saveOnboardingState();

        localStorage.setItem(
          "gbp_redirect_context",
          JSON.stringify({
            context: "onboarding",
            step: activeStep.value,
            ts: Date.now(),
          })
        );

        isConnectingGBP.value = true;

        const token = localStorage.getItem("token");
        const { data } = await axios.get("/oauth/google/redirect/signup", {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });

        const url = data?.auth_url;
        if (url) {
          window.location.href = url;
        } else {
          showNotification(
            "Could not get GBP auth URL. Please try again.",
            "error"
          );
        }
      } catch (e) {
        console.error("GBP auth URL error:", e);
        showNotification("Failed to start GBP connection.", "error");
      } finally {
        isConnectingGBP.value = false;
      }
    };

    // Registration form data
    const formData = reactive({
      name: "",
      email: "",
      password: "",
      password_confirmation: "",
    });

    // Onboarding data
    const personalInfo = reactive({
      fullName: "",
      contactNumber: "",
      secondaryContact: "",
      email: "",
      website: "",
      publicBusinessName: "",
      dbaName: "",
      legalBusinessName: "",
      entityType: "",
      einNumber: "",
      dateOfBirth: "",
      industry: "",
      streetAddress: "",
      city: "",
      state: "",
      postalCode: "",
      country: "",
      services: "",
    });

    const billingInfo = reactive({
      fullName: "",
      businessName: "",
      cardNumber: "",
      expiryDate: "",
      cvc: "",
      address: "",
      street: "",
      city: "",
      postalCode: "",
      state: "",
      country: "",
    });
    // Add this near your other computed properties like isStep1Valid, etc.
    const maskedCardNumber = computed(() => {
      if (!billingInfo.cardNumber) return "•••• •••• •••• ••••";
      const digits = billingInfo.cardNumber.replace(/\s/g, "");
      if (digits.length < 4) return "•••• •••• •••• ••••";
      const masked = "•••• •••• •••• " + digits.slice(-4);
      return masked;
    });

    // Payment plan state (temporary in Step 1)
    const billingCycle = ref("monthly"); // 'monthly' | 'quarterly' | 'yearly'
    const selectedPlan = ref("rush_rank_premium");
    const billingCycleLabel = computed(() => {
      if (billingCycle.value === "quarterly") return "Quarter";
      if (billingCycle.value === "yearly") return "Year";
      return "Month";
    });
    const displayPrice = computed(() => {
      // Base price per month
      const base = 950;
      if (billingCycle.value === "quarterly") return base * 3;
      if (billingCycle.value === "yearly") return base * 12;
      return base;
    });

    const websiteUrl = ref("");
    const selectedCountry = ref("United States");
    const showCountryDropdown = ref(false);

    const localSEO = reactive({
      businessSearch: "",
      keywords: "",
      selectedLocation: null,
      coordinates: null,
    });

    const integrations = reactive({
      ga4Connected: false,
      gscConnected: false,
      gbpConnected: false,
    });

    // Payment mode derived from industry selection
    const planMode = ref("premium");

    // UI state
    const error = ref("");
    const successMessage = ref("");
    const loading = ref(false);
    const registerStep = ref(1);
    const showPassword = ref(false);
    const showConfirmPassword = ref(false);
    const isSubmitting = ref(false);
    const showCompletionModal = ref(false);
    const isValidating = ref(false);
    const validationStep = ref("");
    const GMAPS_KEY = import.meta.env.VITE_GOOGLE_MAPS_API_KEY || "";
    const otpData = ref({
      otp: "",
      userId: null,
    });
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

    // Static data
    const countries = ref([
      {
        code: "US",
        name: "United States",
        flag: "https://flagcdn.com/w320/us.png",
      },
      { code: "CA", name: "Canada", flag: "https://flagcdn.com/w320/ca.png" },
    ]);

    const features = ref([
      "MY AIO SEO Autopilot",
      "One-click site health audits",
      "Keyword tracking that never misses a beat",
      "Competitor benchmarking",
      "Weekly keyword updates that keep you on top",
      "Intelligent keyword insights, powered by AI",
      "SEO-ready content crafted automatically",
      "Clean, shareable performance reports",
    ]);

    const localSEOFeatures = ref([
      "Local Keyword Rank Tracking",
      "Google Business Profile Optimization",
      "Citation Management & NAP Consistency",
      "Local Directory Listings",
      "Review Monitoring & Management",
      "Local Competitor Analysis",
      "Map Pack Ranking Tracking",
      "Local Search Performance Reports",
    ]);
    // Add this with your other static data (after features, localSEOFeatures)
    const installationData = ref({
      wordpress: {
        name: "WordPress",
        description:
          "We have a video guide on how to install MY AIO SEO on WordPress. Watch and follow the steps below!",
        video: {
          url: "https://www.loom.com/embed/4369bc50fb3e4a6e8c6f17f307f5691e?sid=6361c106-6ad6-412f-8d66-720019d3249e",
          title: "WordPress Installation Guide",
        },
        steps: [
          {
            title: "Step 1: Install the MY AIO Plugin",
            description:
              'From your WordPress dashboard, navigate to the Plugins section and search for "MY AIO" within your WordPress plugin directory and click on Install Now.',
            type: "image",
            // images: ['https://dashboard.myaio.com/img/wordpress-step1.png']
          },
          {
            title: "Step 2: Copy Your API Key",
            description:
              "Copy your API KEY provided in this step, then go back to your WordPress dashboard",
            type: "code",
            content: "c609eac919aac8cbc9f9bdd70ef39d94",
          },
          {
            title: "Step 3: Add Your API Key",
            description: "Access the MY AIO WP plugin settings",
            type: "mixed",
            bulletPoints: [
              "Click the MY AIO logo in the left-hand menu",
              'Navigate to "General Settings"',
              'Paste your Key into the "MY AIO API Key" Field',
              "Proceed to the next step",
            ],
            images: ["https://dashboard.myaio.com/img/wordpress-step3.png"],
          },
          {
            title: "Step 4: Copy Your UUID",
            description:
              "Copy your UUID provided in this step, then go back to your WordPress dashboard",
            type: "code",
            content: "8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0",
          },
          {
            title: "Step 5: Configure the Plugin",
            description: "Access the MY AIO WP plugin settings:",
            type: "mixed",
            bulletPoints: [
              "Click the MY AIO logo in the left-hand menu",
              'Navigate to "General Settings"',
              'Check the "Enable MY AIO" checkbox',
              'Paste your UUID into the "MY AIO Pixel UUID" field',
              "Save your changes",
            ],
            images: ["https://dashboard.myaio.com/img/wordpress-step5.png"],
          },
        ],
      },
    });

    const handleValidation = async () => {
      // Validate passwords match
      if (formData.password !== formData.password_confirmation) {
        showNotification("Passwords do not match", "error");
        return;
      }

      if (formData.password.length < 8) {
        showNotification("Password must be at least 8 characters", "error");
        return;
      }

      loading.value = true;
      error.value = "";
      successMessage.value = "";

      try {
        // Call the register API to send OTP
        const response = await axiosInstance.post("/register", {
          full_name: formData.name,
          email: formData.email,
          password: formData.password,
          password_confirmation: formData.password_confirmation, // Make sure this matches
        });

        console.log("Register API Response:", response.data);

        // Check if the response contains userId
        if (response.data && response.data.userId) {
          // Store the userId from response
          otpData.value.userId = response.data.userId;

          // Success - move to OTP step
          showNotification(
            response.data.message || "OTP sent to your email! Please check.",
            "success"
          );
          registerStep.value = 2;
        } else if (response.data && response.data.user_id) {
          // Sometimes APIs use user_id instead of userId
          otpData.value.userId = response.data.user_id;
          showNotification(
            response.data.message || "OTP sent to your email!",
            "success"
          );
          registerStep.value = 2;
        } else {
          showNotification(
            "Registration initiated, but no user ID received",
            "warning"
          );
          registerStep.value = 2; // Still move to OTP step
        }
      } catch (err) {
        console.error("Registration Error:", err);
        console.error("Error Response:", err.response?.data);

        // Handle validation errors
        if (err.response?.status === 422) {
          const errors = err.response.data.errors;
          if (errors) {
            // Get the first error message
            const firstError = Object.values(errors)[0];
            showNotification(
              Array.isArray(firstError) ? firstError[0] : firstError,
              "error"
            );
          } else {
            showNotification(
              err.response.data.message || "Validation failed",
              "error"
            );
          }
        } else if (err.response?.status === 409) {
          showNotification(
            "Email already exists. Please login instead.",
            "error"
          );
        } else {
          const errorMessage =
            err.response?.data?.message ||
            err.response?.data?.error ||
            "Registration failed. Please try again.";
          showNotification(errorMessage, "error");
        }
      } finally {
        loading.value = false;
      }
    };

    const handleRegister = async () => {
      loading.value = true;
      error.value = "";
      successMessage.value = "";

      const res = await handleResponse(() =>
        axiosInstance.post(
          "/check_otp",
          {
            userId: otpData.value.userId,
            otp: otpData.value.otp,
          },
          { _handled: true }
        )
      );

      if (!res.success) {
        loading.value = false;
        showNotification(
          res?.error || res?.message || "Registration failed",
          "error"
        );
        return;
      }

      // Success - existing code for handling registration success
      const d = res.data;
      console.log("data coming from register api--->", d);

      const token = d.access_token || d.token;
      if (!token) {
        showNotification(
          "No authentication token received. Please try again.",
          "error"
        );
        return;
      }

      localStorage.setItem("token", token);
      const expiresIn = d.expires_in || 86400;
      const expiration = Date.now() + expiresIn * 1000;
      localStorage.setItem("tokenExpiration", String(expiration));

      if (d.user) {
        localStorage.setItem("user", JSON.stringify(d.user));
      }

      try {
        localStorage.setItem(
          "onboarding_prefill",
          JSON.stringify({
            full_name: formData.name,
            email: formData.email,
          })
        );
      } catch (e) {}

      personalInfo.fullName = formData.name;
      personalInfo.email = formData.email;
      showNotification("Account created successfully!", "success");

      currentView.value = "loading";
      loadingTitle.value = "Setting up your account...";
      loadingMessage.value = "Please wait while we create your workspace";

      setTimeout(() => {
        loadingMessage.value = "Almost ready!";
        setTimeout(() => {
          router.replace("/onboarding/step1");
        }, 1200);
      }, 1200);

      loading.value = false;
    };
    const handleOtpInput = (event) => {
      // Remove all non-numeric characters and spaces
      let value = event.target.value.replace(/[^\d]/g, "");
      // Limit to 6 digits
      value = value.slice(0, 6);
      // Update the model
      otpData.value.otp = value;
      // Format with spaces for display
      event.target.value = value.split("").join(" ");
    };

  const handleStep1Onboarding = async () => {
  loading.value = true;
  error.value = "";

  try {
    const token = localStorage.getItem("token");

    // Normalize and map payload to backend contract
    const formatDob = (isoDate) => {
      if (!isoDate) return "";
      // isoDate expected yyyy-mm-dd -> dd-mm-YYYY
      const [y, m, d] = isoDate.split("-");
      return `${d}-${m}-${y}`;
    };

    const normalizeEin = (ein) =>
      (ein || "").replace(/\D/g, "").slice(0, 9);

    const normalizeWebsite = (url) => {
      if (!url) return "";
      const trimmed = url.trim();
      if (/^https?:\/\//i.test(trimmed)) return trimmed;
      return `https://${trimmed}`;
    };
    
    const parseServices = (servicesString) => {
      if (!servicesString || !servicesString.trim()) return [];
      return servicesString
        .split(",")
        .map((service) => service.trim())
        .filter((service) => service.length > 0);
    };

    const payload = {
      full_name: personalInfo.fullName,
      email: personalInfo.email,
      contact_number: personalInfo.contactNumber,
      secondary_contact_number: personalInfo.secondaryContact || "",
      website: normalizeWebsite(personalInfo.website),
      PBN: personalInfo.publicBusinessName,
      DBN: personalInfo.dbaName,
      LBN: personalInfo.legalBusinessName,
      entity_type: personalInfo.entityType,
      EIN: normalizeEin(personalInfo.einNumber),
      Date_of_birth: formatDob(personalInfo.dateOfBirth),
      business_industry: personalInfo.industry || "",
      city: personalInfo.city || "",
      country: personalInfo.country || "",
      state: personalInfo.state || "",
      zip_code: personalInfo.postalCode || "",
      street_address: personalInfo.streetAddress || "",
      services: parseServices(personalInfo.services),
    };

    const response = await axios.post("/api/onboard-user", payload, {
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        Authorization: token ? `Bearer ${token}` : "",
      },
    });

    if (response.status === 200 || response.status === 201) {
      const d = response.data.data;
      console.log("data coming from onboard api--->", d);

      // ✅ UPDATED: Comprehensive authData mapping with ALL fields
      const authData = {
        user: {
          // Basic user info
          id: d.user?.id,
          email: d.user?.email || personalInfo.email,
          name: d.user_name || d.user?.name || personalInfo.fullName,
          full_name: d.user?.full_name || personalInfo.fullName,
          phone: d.phone || d.user?.phone || personalInfo.contactNumber,
          image_url: d.Profile_Image || d.user?.image_url,
          
          // ✅ Birth date
          birth_date: d.birth_date || d.user?.birth_date || personalInfo.dateOfBirth,
          
          // ✅ Address fields - with fallbacks to personalInfo
          city: d.profile?.city || personalInfo.city,
          country: d.profile?.country || personalInfo.country,
          state: d.profile?.state || personalInfo.state,
          street_address: d.profile?.street_address || personalInfo.streetAddress,
          zip_code: d.profile?.zip_code || personalInfo.postalCode,
          post_code: d.profile?.post_code || personalInfo.postalCode, 
          
          // ✅ Business fields - THESE WERE MISSING!
          public_business_name: d.profile?.public_business_name || personalInfo.publicBusinessName,
          doing_business_name: d.profile?.doing_business_name || personalInfo.dbaName,
          local_business_name: d.profile?.local_business_name || personalInfo.legalBusinessName,
          business_name: d.profile?.public_business_name || personalInfo.publicBusinessName,
          employee_identification_number: d.profile?.employee_identification_number || personalInfo.einNumber,
          entity_type: d.profile?.entity_type || personalInfo.entityType,
          industry: d.profile?.business_industry || personalInfo.industry,
          services: d.profile?.services || personalInfo.services,
          
          // ✅ Business address (for step 4)
          business_address: d.profile?.business_address || d.business_address || d.user?.business_address,

          // ✅ Project fields
          project_url: d.project?.url || d.user?.project_url || personalInfo.website,
          project_id: d.project?.id || d.user?.project_id,
          website_id: d.project?.website_id || d.user?.website_id,
          project_name: d.project?.name || d.user?.project_name,
          plugin_activated: d.project?.status === 'active' || false,
          
          // ✅ Integration status
          gsc_connected: d.gsc_connected || d.user?.gsc_connected || false,
          gbp_connected: d.gbp_connected || d.user?.gbp_connected || false,
          gbp_automate: d.gbp_automate || d.user?.gbp_automate || false,
          
          // ✅ Security/login status
          pin_login_status: d.pin_login_status || d.user?.pin_login_status || false,
          social_login_status: d.social_login_status || d.user?.social_login_status || false,
          face_id_status: d.face_id_status || d.user?.face_id_status || false,
          biometric_status: d.biometric_status || d.user?.biometric_status || false,
          password_updated_at: d.password_updated_at || d.user?.password_updated_at,
          
          // ✅ Profile ID
          profile_id: d.profile?.id || d.user?.profile_id,
          
          // ✅ Psychometric (will be updated later)
          psychometric_completed: d.psychometric_completed || d.user?.psychometric_completed || false,
          
          // ✅ Keywords (will be updated in later steps)
          keywords: d.keywords || d.user?.keywords || {},
        },
        access_token: d.access_token || token,
        refresh_token: d.refresh_token || d.user?.refresh_token,
        roles: [d.user_role || d.user?.user_role].filter(Boolean),
        permissions: d.user_permissions || d.user?.permissions || [],
        expires_in: d.expires_in || 86400,
      };

      // Update auth store with the transformed data
      authStore.setAuth(authData);
      
      // ✅ Also explicitly update localStorage for persistence
      localStorage.setItem("user", JSON.stringify(authData.user));

      // Store additional data for onboarding process
      if (d.profile) {
        localStorage.setItem("profile_data", JSON.stringify(d.profile));

        if (d.profile.web) {
          localStorage.setItem("website_url", d.profile.web);
          websiteUrl.value = d.profile.web;
          pluginInfo.website = d.profile.web;
          console.log("Website URL stored from API:", d.profile.web);
        }
      }

      // Store project data for plugin info
      if (d.project) {
        pluginInfo.websiteId = d.project.website_id;
        pluginInfo.status = d.project.status;
        
        // ✅ Also update websiteUrl from project
        if (d.project.url) {
          websiteUrl.value = d.project.url;
          localStorage.setItem("website_url", d.project.url);
        }

        localStorage.setItem("website_id", d.project.website_id);
        localStorage.setItem("project_id", d.project.id.toString());
        localStorage.setItem("project_status", d.project.status);
        localStorage.setItem("project_data", JSON.stringify(d.project));
      }

      showNotification(
        "Your details are locked in. Moving you to the next step",
        "success"
      );
      
      return true;
    }
  } catch (err) {
    if (err.response) {
      if (err.response.status === 422) {
        const errors = err.response.data.errors;
        if (errors) {
          const firstError = Object.values(errors)[0];
          let errorMessage = Array.isArray(firstError) ? firstError[0] : firstError;
          
          // Format field names in error messages
          errorMessage = errorMessage
            .replace(/\be i n\b/gi, 'EIN')
            .replace(/\bp b n\b/gi, 'PBN')
            .replace(/\bd b n\b/gi, 'DBN')
            .replace(/\bl b n\b/gi, 'LBN');
          
          showNotification(errorMessage, "error");
        } else {
          showNotification(
            err.response.data.message ||
              "Validation failed. Please check your input.",
            "error"
          );
        }
      } else if (err.response.status === 401) {
        showNotification(
          "Authentication failed. Please log in again.",
          "error"
        );
      } else {
        showNotification(
          err.response.data.message ||
            "Failed to save information. Please try again.",
          "error"
        );
      }
    } else if (err.request) {
      showNotification(
        "Network error. Please check your connection and try again.",
        "error"
      );
    } else {
      showNotification(
        "An unexpected error occurred. Please try again.",
        "error"
      );
    }

    console.error("Onboarding Step 1 error:", err);
    return false;
  } finally {
    loading.value = false;
  }

  return true;
};
    const formatUSCA = (val = "") => {
      let digits = val.replace(/\D/g, "").substring(0, 10);
      if (digits.length > 6)
        return `(${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(
          6
        )}`;
      if (digits.length > 3)
        return `(${digits.slice(0, 3)}) ${digits.slice(3)}`;
      if (digits.length > 0) return `(${digits}`;
      return "";
    };

    // Primary contact
    const formattedNumber = computed({
      get: () => personalInfo.contactNumber,
      set: (val) => {
        personalInfo.contactNumber = formatUSCA(val || "");
      },
    });

    // Secondary contact
    const formattedSecondaryNumber = computed({
      get: () => personalInfo.secondaryContact,
      set: (val) => {
        personalInfo.secondaryContact = formatUSCA(val || "");
      },
    });

  const formatEIN = (val = "") => {
  let digits = val.replace(/\D/g, "").substring(0, 9); 
  if (digits.length > 2) return `${digits.slice(0, 2)}-${digits.slice(2)}`;
  return digits;
};
    const formattedEIN = computed({
      get: () => personalInfo.einNumber,
      set: (val) => {
        personalInfo.einNumber = formatEIN(val || "");
      },
    });
    // Map bits (Step 4)
    const localMapEl = ref(null);
    let localMap, localMarker, localGeocoder, localAutocomplete;
    let geocodeTimer = null;

    // Initialize the map for Step 4
    async function initLocalSeoMap() {
      if (!GMAPS_KEY) return;
      await loadGoogleMaps(GMAPS_KEY);

      if (!localMap && localMapEl.value) {
        localMap = new google.maps.Map(localMapEl.value, {
          center: { lat: 39.5, lng: -98.35 },
          zoom: 6,
          mapTypeControl: false,
          streetViewControl: false,
          fullscreenControl: false,
        });
        localMarker = new google.maps.Marker({ map: localMap });
        localGeocoder = new google.maps.Geocoder();
      }

      await nextTick();
      const inputEl = document.querySelector(
        'input[placeholder="Find a local business or paste Business URL..."]'
      );
      if (inputEl && !localAutocomplete) {
        localAutocomplete = new google.maps.places.Autocomplete(inputEl, {
          fields: [
            "geometry",
            "name",
            "formatted_address",
            "place_id",
            "address_components",
            "types",
          ],
        });

        localAutocomplete.addListener("place_changed", () => {
          const place = localAutocomplete.getPlace();
          if (place?.geometry?.location) {
            const loc = place.geometry.location;

            // Capture comprehensive place data
            const placeData = {
              place_id: place.place_id,
              name: place.name,
              formatted_address: place.formatted_address,
              address_components: place.address_components,
              types: place.types,
            };

            showOnMap(loc.lat(), loc.lng(), placeData);
          } else if (inputEl.value) {
            scheduleBusinessGeocode(inputEl.value);
          }
        });
      }
    }

    // Center the map and drop marker
    function showOnMap(lat, lng, placeData = null) {
      const pos = new google.maps.LatLng(lat, lng);
      localMap.setCenter(pos);
      localMap.setZoom(14);
      localMarker.setPosition(pos);
      // Store the location data
      localSEO.coordinates = { lat, lng };
      localSEO.selectedLocation = placeData;

      console.log("Location selected:", { lat, lng, placeData });
    }

    // Debounced geocode based on free text
    function scheduleBusinessGeocode(raw) {
      clearTimeout(geocodeTimer);
      geocodeTimer = setTimeout(() => {
        if (!localGeocoder || !raw) return;

        const query = extractQueryFromUrl(raw) || raw;

        localGeocoder.geocode({ address: query }, (results, status) => {
          if (status === "OK" && results[0]) {
            const result = results[0];
            const loc = result.geometry.location;

            // Store geocoded location data
            const placeData = {
              formatted_address: result.formatted_address,
              address_components: result.address_components,
              types: result.types,
              place_id: result.place_id,
            };

            showOnMap(loc.lat(), loc.lng(), placeData);
          }
        });
      }, 400);
    }

    function extractQueryFromUrl(str) {
      try {
        const url = new URL(str);
        // Handle common gmaps sharing patterns: ?q=, /place/<name>/, or search query
        const q = url.searchParams.get("q");
        if (q) return q;
        const parts = url.pathname.split("/").filter(Boolean);
        const placeIdx = parts.indexOf("place");
        if (placeIdx >= 0 && parts[placeIdx + 1]) {
          return decodeURIComponent(parts[placeIdx + 1].replace(/\+/g, " "));
        }
        return null;
      } catch {
        return null;
      }
    }

  const checkPluginStatus = async () => {
  if (!pluginInfo.websiteId) {
    showNotification(
      "Website ID not found. Please go back to Step 1.",
      "error"
    );
    return false;
  }

  try {
    const response = await axios.get(
      `/api/projects/status/${pluginInfo.websiteId}`
    );

    if (response.status === 200 && response.data) {
      pluginInfo.status = response.data.status;
      pluginInfo.name = response.data.name;
      pluginInfo.website = response.data.url;

      localStorage.setItem("project_status", response.data.status);

      // ✅ ADD THIS: Update auth store with plugin activation status
      const isActive = response.data.status === "active";
      authStore.updateUser({
        ...authStore.user,
        plugin_activated: isActive,
      });
      
      // ✅ Also update localStorage
      const currentUser = JSON.parse(localStorage.getItem("user") || "{}");
      currentUser.plugin_activated = isActive;
      localStorage.setItem("user", JSON.stringify(currentUser));

      console.log("Plugin status checked:", response.data);

      if (isActive) {
        showNotification("Plugin verified successfully!", "success");
        return true;
      } else {
        showNotification(
          "Please install the plugin first before proceeding to the next step.",
          "error"
        );
        return false;
      }
    }
  } catch (error) {
    console.error("Failed to check plugin status:", error);
    showNotification(
      "Failed to verify plugin status. Please try again.",
      "error"
    );
    return false;
  }
};
    const calculateSeoScore = async () => {
      if (!websiteUrl.value || !websiteUrl.value.trim()) {
        showNotification(
          "Website URL is required to calculate SEO score",
          "error"
        );
        return false;
      }

      try {
        // This will now get "24" instead of the UUID
        const id = localStorage.getItem("project_id");
        if (!id) {
          showNotification(
            "Project ID not found. Please go back to previous steps.",
            "error"
          );
          return false;
        }

        const token = localStorage.getItem("token");
        if (!token) {
          showNotification(
            "Authentication token not found. Please log in again.",
            "error"
          );
          return false;
        }

        // This will call: /api/projects/24/calculate-seo-score
        const response = await axios.post(
          `/api/projects/${id}/calculate-seo-score`,
          {},
          {
            headers: {
              "Content-Type": "application/json",
              Accept: "application/json",
              Authorization: `Bearer ${token}`,
            },
          }
        );

        if (response.status === 200) {
          showNotification("SEO score calculated successfully!", "success");
          console.log("SEO Score Response:", response.data);

          if (response.data) {
            localStorage.setItem(
              "seo_score_data",
              JSON.stringify(response.data)
            );
          }

          return true;
        }
      } catch (error) {
        console.error("Failed to calculate SEO score:", error);
        if (error.response?.status === 401) {
          showNotification(
            "Authentication failed. Please log in again.",
            "error"
          );
        } else if (error.response?.status === 404) {
          showNotification(
            "Project not found. Please contact support.",
            "error"
          );
        } else {
          showNotification(
            "Failed to calculate SEO score. Please try again.",
            "error"
          );
        }
        return false;
      }
    };
    const addBusinessSearch = async () => {
      if (!localSEO.businessSearch || !localSEO.businessSearch.trim()) {
        showNotification("Business search is required", "error");
        return false;
      }

      try {
        // Get user ID from auth store
        if (!authStore.user || !authStore.user.id) {
          showNotification(
            "User data not found. Please go back to previous steps.",
            "error"
          );
          return false;
        }

        const userId = authStore.user.id;

        // Get the auth token
        const token = authStore.token || localStorage.getItem("token");
        if (!token) {
          showNotification(
            "Authentication token not found. Please log in again.",
            "error"
          );
          return false;
        }

        // Prepare payload with location data
        const formattedAddress =
          localSEO.selectedLocation?.formatted_address?.trim();
        const searchText = localSEO.businessSearch?.trim();

        const payload = {
          user_id: userId,
          // Prefer formatted address when available; fall back to the raw search text
          business_search: formattedAddress || searchText,
          // Preserve the original user-entered search text for reference/debug
          business_search_text: searchText,
          local_keywords: step4SelectedKeywords.value
            .map((k) => k.term)
            .join(", "),
          // Include location data if available
          ...(localSEO.coordinates && {
            latitude: localSEO.coordinates.lat,
            longitude: localSEO.coordinates.lng,
          }),
          ...(localSEO.selectedLocation && {
            place_id: localSEO.selectedLocation.place_id,
            place_name: localSEO.selectedLocation.name,
            formatted_address: localSEO.selectedLocation.formatted_address,
            place_types: localSEO.selectedLocation.types,
          }),
        };

        console.log("Sending business search payload:", payload);

        const response = await axios.post("/api/add-business-search", payload, {
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        });

        if (response.status === 200 || response.status === 201) {
          showNotification("Business search added successfully!", "success");
          console.log("Business Search Response:", response.data);

          // CREATE ENRICHED DATA combining backend response with Google Maps data
          const enrichedBusinessData = {
            // Backend response data
            ...response.data,
            // Add rich location data from Google Maps
            business_search_text: localSEO.businessSearch.trim(),
            business_location: localSEO.selectedLocation
              ? {
                  place_id: localSEO.selectedLocation.place_id,
                  name: localSEO.selectedLocation.name,
                  formatted_address:
                    localSEO.selectedLocation.formatted_address,
                  address_components:
                    localSEO.selectedLocation.address_components,
                  types: localSEO.selectedLocation.types,
                }
              : null,
            coordinates: localSEO.coordinates
              ? {
                  latitude: localSEO.coordinates.lat,
                  longitude: localSEO.coordinates.lng,
                }
              : null,
            // Use the formatted address as the primary business address
            resolved_business_address:
              localSEO.selectedLocation?.formatted_address ||
              localSEO.businessSearch.trim(),
            timestamp: new Date().toISOString(),
          };

          // Persist via auth store only (canonical key handled inside store)
          authStore.setBusinessLocation(enrichedBusinessData);

          // UPDATE USER OBJECT with the resolved business address
          if (authStore.user) {
            const updatedUser = {
              ...authStore.user,
              business_address: enrichedBusinessData.resolved_business_address,
              // Optionally store the business name if we have one
              ...(localSEO.selectedLocation?.name && {
                business_name:
                  authStore.user.business_name ||
                  localSEO.selectedLocation.name,
              }),
            };

            // Update both the store and localStorage
            authStore.user = updatedUser;
            localStorage.setItem("user", JSON.stringify(updatedUser));

            console.log(
              "Updated user with business address:",
              updatedUser.business_address
            );
          }
          // Already persisted above
          return true;
        }
      } catch (error) {
        console.error("Failed to add business search:", error);
        console.error("Error details:", error.response?.data);

        if (error.response?.status === 401) {
          showNotification(
            "Authentication failed. Please log in again.",
            "error"
          );
        } else {
          showNotification(
            "Failed to add business search. Please try again.",
            "error"
          );
        }
        return false;
      }
    };
  const saveOnboardingState = () => {
  const onboardingState = {
    activeStep: activeStep.value,
    personalInfo: { ...personalInfo },
    websiteUrl: websiteUrl.value,
    selectedCountry: selectedCountry.value,
    localSEO: { ...localSEO },  // ✅ Add spread operator
    integrations: { ...integrations },  // ✅ Add spread operator
    pluginInfo: { ...pluginInfo },  // ✅ Add spread operator
    step3SelectedKeywords: step3SelectedKeywords.value,  // ✅ ADD THIS
    step4SelectedKeywords: step4SelectedKeywords.value,  // ✅ ADD THIS
    timestamp: Date.now(),
  };

  localStorage.setItem("onboarding_state", JSON.stringify(onboardingState));
  console.log("Onboarding state saved:", onboardingState);
};
const restoreOnboardingState = () => {
  try {
    const savedState = localStorage.getItem("onboarding_state");
    if (savedState) {
      const state = JSON.parse(savedState);

      // Check if state is recent (within 24 hours instead of 1 hour)
      if (Date.now() - state.timestamp < 86400000) {
        // Restore personal info
        if (state.personalInfo) {
          Object.keys(state.personalInfo).forEach(key => {
            if (state.personalInfo[key] && state.personalInfo[key] !== "0") {
              personalInfo[key] = state.personalInfo[key];
            }
          });
        }
    if (state.pluginInfo) {
          if (state.pluginInfo.websiteId && state.pluginInfo.websiteId.includes("-")) {
            // Valid UUID - restore everything
            Object.assign(pluginInfo, state.pluginInfo);
          } else {
            // Invalid websiteId - restore other fields but not websiteId
            const { websiteId, ...otherPluginInfo } = state.pluginInfo;
            Object.assign(pluginInfo, otherPluginInfo);
          }
        }
        websiteUrl.value = state.websiteUrl || "";
        selectedCountry.value = state.selectedCountry || "United States";
        
        if (state.localSEO) Object.assign(localSEO, state.localSEO);
        if (state.integrations) Object.assign(integrations, state.integrations);
        // if (state.pluginInfo) Object.assign(pluginInfo, state.pluginInfo);
        
        // ✅ Restore keywords
        if (state.step3SelectedKeywords) {
          step3SelectedKeywords.value = state.step3SelectedKeywords;
        }
        if (state.step4SelectedKeywords) {
          step4SelectedKeywords.value = state.step4SelectedKeywords;
        }

        // Navigate to the saved step if no step in current route
        const currentPath = route.path;
        if (!currentPath.includes("/step") && state.activeStep) {
          router.replace(`/onboarding/step${state.activeStep}`);
        }

        console.log("✅ Onboarding state restored");
        return true;
      } else {
        // State is too old, clear it
        localStorage.removeItem("onboarding_state");
      }
    }
  } catch (e) {
    console.warn("Failed to restore onboarding state:", e);
  }
  return false;
};
    const canNavigateToStep = (targetStep) => {
      if (targetStep <= activeStep.value) {
        return true;
      }

      if (targetStep === activeStep.value + 1) {
        return getStepValidation();
      }

      return false;
    };

    const navigateToStep = (targetStep) => {
      if (!canNavigateToStep(targetStep)) {
        if (targetStep > activeStep.value) {
          showNotification(
            "Please complete the current step before proceeding",
            "warning"
          );
        }
        return;
      }

      saveOnboardingState();
      activeStep.value = targetStep;
    };

    const getStepTitle = (step) => {
      const titles = {
        1: "Build your space",
        2: "Let’s Link Things Up",
        3: "Let’s Get You Visible",
        4: "Get Found Where It Matters Most",
        5: "Connect Your Growth Stack",
        6: "Business Assessment",
      };

      return titles[step] || `Step ${step}`;
    };
   
    // ............step 6.................
    // Add to your reactive data:
    const psychometricTest = reactive({
      currentQuestion: 1,
      answers: {},
      totalQuestions: 10,
      isComplete: false,
      result: null,
    });

    const psychometricQuestions = ref([
      {
        id: 1,
        question: "When a customer calls last minute for a job, you usually…",
        options: [
          {
            value: "A",
            text: "Take it on right away - I'll figure things out on the spot",
          },
          {
            value: "B",
            text: "Ask for all the details first so I can plan properly",
          },
          {
            value: "C",
            text: "Check if someone I know has handled this kind of job before",
          },
          {
            value: "D",
            text: "Think it over - I don't like rushing into things",
          },
        ],
      },
      {
        id: 2,
        question: "When buying new tools or equipment, your biggest worry is…",
        options: [
          { value: "A", text: "Will this save me time on the job?" },
          { value: "B", text: "Will it really pay off for the cost?" },
          { value: "C", text: "Do other business owners trust it?" },
          { value: "D", text: "Will it last without breaking down?" },
        ],
      },
      {
        id: 3,
        question:
          "A new feature shows up in the software you use. What do you do?",
        options: [
          {
            value: "A",
            text: "Test it right away - I like to see if it helps",
          },
          {
            value: "B",
            text: "Watch a quick demo or read the steps before touching it",
          },
          { value: "C", text: "Ask a fellow business owner if they tried it" },
          { value: "D", text: "Leave it alone unless I really need it" },
        ],
      },
      {
        id: 4,
        question: "Which line sounds most like you?",
        options: [
          { value: "A", text: "I'd rather try a new way than stay stuck" },
          { value: "B", text: "I like having a clear plan before I act" },
          { value: "C", text: "I get my best ideas by talking with others" },
          { value: "D", text: "If it's working fine, I don't mess with it" },
        ],
      },
      {
        id: 5,
        question: "When business slows down, your go-to move is…",
        options: [
          {
            value: "A",
            text: "Hustle harder - take whatever jobs come my way",
          },
          { value: "B", text: "Cut costs and recheck the numbers" },
          {
            value: "C",
            text: "Reach out to past customers or friends for work",
          },
          { value: "D", text: "Ride it out until things pick back up" },
        ],
      },
      {
        id: 6,
        question: "What slows you down the most in your business?",
        options: [
          { value: "A", text: "Waiting around for answers or parts" },
          {
            value: "B",
            text: "Not having the right info or clear instructions",
          },
          { value: "C", text: "Working without someone to bounce ideas off" },
          { value: "D", text: "Too many changes all at once" },
        ],
      },
      {
        id: 7,
        question:
          "A customer asks you to use a new type of product/material you haven't tried before. You…",
        options: [
          { value: "A", text: "Give it a shot - I'll learn as I go" },
          { value: "B", text: "Research it first before touching it" },
          { value: "C", text: "Ask another pro if they've used it" },
          { value: "D", text: "Stick to what I already trust works" },
        ],
      },
      {
        id: 8,
        question: "If we gave you a nickname, which fits best?",
        options: [
          { value: "A", text: "The Go-Getter (fast and bold)" },
          { value: "B", text: "The Planner (careful and steady)" },
          { value: "C", text: "The People Person (relationship-driven)" },
          { value: "D", text: "The Steady Hand (safe and reliable)" },
        ],
      },
      {
        id: 9,
        question: "When something breaks down in the middle of a job, you…",
        options: [
          { value: "A", text: "Fix it fast with whatever I've got on hand" },
          { value: "B", text: "Stop and figure out the best long-term fix" },
          { value: "C", text: "Call someone I trust for advice" },
          {
            value: "D",
            text: "Stick to the safest solution, even if it takes longer",
          },
        ],
      },
      {
        id: 10,
        question: "What's the hardest part of running your business right now?",
        options: [
          { value: "A", text: "Keeping up with too many jobs at once" },
          { value: "B", text: "Managing money and costs" },
          { value: "C", text: "Finding steady customers and referrals" },
          { value: "D", text: "Dealing with constant changes and stress" },
        ],
      },
    ]);

    // Add these methods to your setup() return:

    const getCurrentQuestion = () => {
      return (
        psychometricQuestions.value.find(
          (q) => q.id === psychometricTest.currentQuestion
        ) || psychometricQuestions.value[0]
      );
    };

    const handleQuestionNavigation = () => {
      if (psychometricTest.currentQuestion < psychometricTest.totalQuestions) {
        psychometricTest.currentQuestion++;
      } else {
        completeAssessment();
      }
    };

    const previousQuestion = () => {
      if (psychometricTest.currentQuestion > 1) {
        psychometricTest.currentQuestion--;
      }
    };

    const completeAssessment = async () => {
      psychometricTest.isComplete = true;
      calculateBusinessType();

      // Submit to API
      const success = await submitPsychometricTest();
      if (success) {
        showNotification("Assessment completed successfully!", "success");
      }
    };

    const calculateBusinessType = () => {
      const answers = Object.values(psychometricTest.answers);
      const counts = { A: 0, B: 0, C: 0, D: 0 };

      answers.forEach((answer) => {
        if (counts[answer] !== undefined) counts[answer]++;
      });

      const maxCount = Math.max(...Object.values(counts));
      const dominantType = Object.keys(counts).find(
        (key) => counts[key] === maxCount
      );

      psychometricTest.result = dominantType;
    };

const submitPsychometricTest = async () => {
  try {
    const token = localStorage.getItem("token");
    const userId = authStore.user?.id;

    if (!userId) {
      showNotification("User ID not found. Please log in again.", "error");
      return false;
    }

    // Build the metrics array from answers and questions
    const metrics = Object.entries(psychometricTest.answers).map(
      ([questionNumber, answerValue]) => {
        const question = psychometricQuestions.value.find(
          (q) => q.id === parseInt(questionNumber)
        );
        const selectedOption = question?.options.find(
          (option) => option.value === answerValue
        );

        return {
          question: question?.question || "",
          answer: selectedOption?.text || "",
        };
      }
    );

    const payload = {
      user_id: userId,
      metrics: metrics,
    };

    console.log("Submitting psychometric test:", payload);

    const response = await axios.post(
      "/api/psycho-metrics/create",
      payload,
      {
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          Authorization: `Bearer ${token}`,
        },
      }
    );

    if (response.status === 200 || response.status === 201) {
      // Update auth store with new user data
      authStore.updateUser({
        ...authStore.user,
        psychometric_completed: true, 
      });

      // No need for localStorage anymore - using database as single source of truth
      console.log('Psychometric test completed and saved to database');

      showNotification("Assessment completed successfully!", "success");
      return true;
    }
  } catch (error) {
    console.error("Failed to submit psychometric test:", error);
    showNotification(
      "Failed to save assessment results. Please try again.",
      "error"
    );
    return false;
  }
};

    // ---------- GSC Connect (Step 4) ----------

    const connectGSC = async () => {
      try {
        // Save state AND context before redirecting
        saveOnboardingState();

        // Save GSC redirect context
        localStorage.setItem(
          "gsc_redirect_context",
          JSON.stringify({
            context: "onboarding",
            step: activeStep.value,
            timestamp: Date.now(),
          })
        );

        const token = localStorage.getItem("token");
        const { data } = await axios.get("/api/gsc/auth-url", {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
          params: {
            redirect_context: "signup",
          },
        });

        const url = data?.auth_url;
        console.log("Redirecting to GSC with onboarding context saved");
        if (url) {
          window.location.href = url;
        }
      } catch (error) {
        console.error("Error getting GSC redirect URL:", error);
      }
    };

    const PLACES_KEY = import.meta.env.VITE_GOOGLE_PLACES_API_KEY;

    async function loadGooglePlaces() {
      // Don’t reload if already added
      if (window.google && window.google.maps && window.google.maps.places)
        return;

      await new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = `https://maps.googleapis.com/maps/api/js?key=${PLACES_KEY}&libraries=places`;
        script.async = true;
        script.defer = true;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
      });
    }

 async function initAddressAutocomplete() {
  if (!PLACES_KEY) {
    console.error("❌ Missing Google Places API key");
    return;
  }

  await loadGooglePlaces();

  if (!streetInput.value) {
    console.warn("⚠️ Street input ref not found");
    return;
  }

  const autocomplete = new google.maps.places.Autocomplete(
    streetInput.value,
    {
      types: ["address"], // 👈 Restrict to addresses
      fields: ["address_components", "formatted_address", "geometry"],
    }
  );

  // ✅ Unified listener
  autocomplete.addListener("place_changed", () => {
    const place = autocomplete.getPlace();

    console.log("🔍 Full place object:", place);

    if (!place?.address_components) {
      console.warn("⚠️ No address_components found in this place");
      return;
    }

    // Helper to extract components
    const getComponent = (type) =>
      place.address_components.find((c) => c.types.includes(type))
        ?.long_name || "";

    // 🏠 Build clean street name
    const streetNumber = getComponent("street_number");
    const route = getComponent("route");
    const street = [streetNumber, route].filter(Boolean).join(" ");

    // ✅ Only fill the street input with the street name
    personalInfo.streetAddress = street || place.name || "";

    // ✅ Optionally store full formatted address separately
    personalInfo.fullAddress = place.formatted_address || "";

    // 🌆 City with fallback chain
    // Try multiple component types in priority order
    personalInfo.city =
      getComponent("locality") ||                      // Most common city
      getComponent("postal_town") ||                   // UK postal towns
      getComponent("sublocality_level_1") ||          // Neighborhoods/districts
      getComponent("administrative_area_level_3") ||  // Small administrative areas
      getComponent("administrative_area_level_2") ||  // Counties/regional districts
      "";

    personalInfo.state = getComponent("administrative_area_level_1");
    personalInfo.country = getComponent("country");
    personalInfo.postalCode =
      getComponent("postal_code") || getComponent("postal_code_suffix");

    // 📍 Coordinates
    personalInfo.lat = place.geometry?.location?.lat?.() || null;
    personalInfo.lng = place.geometry?.location?.lng?.() || null;

    // 🧠 Debug log
    console.log("📍 Parsed Address Data:", {
      street,
      city: personalInfo.city,
      state: personalInfo.state,
      postalCode: personalInfo.postalCode,
      country: personalInfo.country,
      lat: personalInfo.lat,
      lng: personalInfo.lng,
    });
  });
}

    watch(
      () => ({ step: activeStep.value, view: currentView.value }),
      async ({ step, view }) => {
        if (view === "onboarding" && step === 1) {
          await nextTick();
          await loadGooglePlaces();

          if (streetInput.value) {
            console.log("✅ Initializing Google Places Autocomplete...");
            initAddressAutocomplete();
          } else {
            console.warn("⚠️ Street input still not found, retrying...");
            setTimeout(() => {
              if (streetInput.value) initAddressAutocomplete();
            }, 300);
          }
        }
      },
      { immediate: true }
    );

    onMounted(async () => {
      // **CRITICAL: Push multiple history states immediately to create buffer**
      if (props.forceOnboarding || currentView.value === "onboarding") {
        window.history.pushState(null, "", window.location.href);
        window.history.pushState(null, "", window.location.href);
        window.history.pushState(null, "", window.location.href);
      }

      // **UPDATED: More aggressive preventBackNavigation function**
      const preventBackNavigation = (e) => {
        if (currentView.value === "onboarding" || props.forceOnboarding) {
          e.preventDefault();
          e.stopPropagation();
          e.stopImmediatePropagation();

          // Immediately replenish history buffer with 2 new states
          window.history.pushState(null, "", window.location.href);
          window.history.pushState(null, "", window.location.href);

          showNotification(
            "Please complete the onboarding process before continuing",
            "warning"
          );
          return false;
        }
      };

      const handleBeforeUnload = (e) => {
        if (currentView.value === "onboarding") {
          e.preventDefault();
          e.returnValue =
            "Are you sure you want to leave? Your onboarding progress may be lost.";
          return e.returnValue;
        }
      };

      // **UPDATED: Use capture phase (true parameter) for earlier interception**
      window.addEventListener("popstate", preventBackNavigation, true);
      window.addEventListener("beforeunload", handleBeforeUnload);

      // Store the cleanup function for onBeforeUnmount
      onBeforeUnmount(() => {
        window.removeEventListener("popstate", preventBackNavigation, true);
        window.removeEventListener("beforeunload", handleBeforeUnload);
      });

      // If we arrived at the standalone onboarding route, briefly show loading then onboarding
      if (props.forceOnboarding) {
        loadingTitle.value = "Preparing your onboarding...";
        loadingMessage.value = "Loading your account details";
       setTimeout(() => {
      // ✅ First try to restore from onboarding_state (most recent data)
      const stateRestored = restoreOnboardingState();

      // ✅ Always prefill from localStorage and auth store to fill any gaps
      prefillFromLocalStorage();
      prefillFromAuthStore();
      
      // ✅ Also restore websiteUrl from stored project data
      try {
        const projectData = localStorage.getItem("project_data");
        if (projectData) {
          const project = JSON.parse(projectData);
          if (project.url && !websiteUrl.value) {
            websiteUrl.value = project.url;
          }
          if (project.website_id && !pluginInfo.websiteId) {
            pluginInfo.websiteId = project.website_id;
          }
          if (project.status) {
            pluginInfo.status = project.status;
          }
        }
      } catch (e) {
        console.warn("Failed to restore project data:", e);
      }

      currentView.value = "onboarding";
      
      // ✅ Navigate to saved step if state was restored
      if (!stateRestored) {
        activeStep.value = 1;
      }
    }, 800);
      }

      // Handle OAuth return
      const params = new URLSearchParams(window.location.search);
      const code = params.get("code");
      const err = params.get("error");

      const successFlag = params.get("success");
      if (successFlag === "gsc_connected") {
        restoreOnboardingState();
        if (currentView.value !== "onboarding") {
          currentView.value = "onboarding";
        }

        authStore.updateGscConnectedStatus(true);

        integrations.gscConnected = true;
        saveOnboardingState();

        showNotification(
          "Google Search Console connected successfully!",
          "success"
        );

        const url = new URL(window.location.href);
        url.searchParams.delete("success");
        window.history.replaceState({}, document.title, url.toString());
      }

      const gbpFlag = params.get("gbp");
      if (gbpFlag === "connected") {
        restoreOnboardingState();
        if (currentView.value !== "onboarding")
          currentView.value = "onboarding";

        try {
          authStore.updateGbpConnectedStatus(true);
        } catch (e) {
          console.warn("Auth store missing updateGbpConnectedStatus:", e);
        }

        integrations.gbpConnected = true;
        saveOnboardingState();

        showNotification(
          "Google Business Profile connected successfully!",
          "success"
        );

        // Clean GBP param from URL
        const url = new URL(window.location.href);
        url.searchParams.delete("gbp");
        window.history.replaceState({}, document.title, url.toString());
      }

      if (err) {
        gscConnectError.value = `Authorization failed: ${err}`;
        return;
      }

      if (code) {
        restoreOnboardingState();

        if (currentView.value !== "onboarding") {
          currentView.value = "onboarding";
        }

        try {
          const token = localStorage.getItem("token");
          const response = await axios.post(
            "/api/gsc/callback",
            { code },
            {
              headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "application/json",
                Accept: "application/json",
              },
            }
          );

          if (response.status === 200) {
            integrations.gscConnected = true;
            gscConnectSuccess.value = true;
            showNotification(
              "Google Search Console connected successfully!",
              "success"
            );
          }
        } catch (error) {
          console.error("GSC callback error:", error);
          showNotification("Failed to connect Google Search Console", "error");
        }

        // Clean URL
        const url = new URL(window.location.href);
        url.searchParams.delete("code");
        url.searchParams.delete("scope");
        url.searchParams.delete("authuser");
        url.searchParams.delete("prompt");
        url.searchParams.delete("hd");
        window.history.replaceState({}, document.title, url.toString());
      }
    });

    // ---------- /GSC Connect ----------

    // Computed properties
    const maxDate = computed(() => {
      const today = new Date();
      const maxYear = today.getFullYear() - 19;
      return new Date(maxYear, today.getMonth(), today.getDate())
        .toISOString()
        .split("T")[0];
    });

    const isValidAge = computed(() => {
      if (!personalInfo.dateOfBirth) return true;
      const birthDate = new Date(personalInfo.dateOfBirth);
      const today = new Date();
      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();
      if (
        monthDiff < 0 ||
        (monthDiff === 0 && today.getDate() < birthDate.getDate())
      ) {
        age--;
      }
      return age >= 19;
    });

    // v-calendar DOB bindings
    const dobMaxDate = computed(() => {
      return new Date();
    });
    const dobMinDate = computed(() => new Date(1950, 0, 1));
    const formattedMaxDob = computed(() => {
      const d = dobMaxDate.value;
      const yyyy = d.getFullYear();
      const mm = String(d.getMonth() + 1).padStart(2, "0");
      const dd = String(d.getDate()).padStart(2, "0");
      return `${yyyy}-${mm}-${dd}`;
    });
    const dobPickerValue = computed({
      get() {
        if (!personalInfo.dateOfBirth) return null;
        const [y, m, d] = personalInfo.dateOfBirth.split("-").map(Number);
        return new Date(y, m - 1, d);
      },
      set(dateObj) {
        if (!dateObj) {
          personalInfo.dateOfBirth = "";
          return;
        }
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, "0");
        const d = String(dateObj.getDate()).padStart(2, "0");
        personalInfo.dateOfBirth = `${y}-${m}-${d}`;
      },
    });
    const dobAttributes = ref([]);

    const isStep1Valid = computed(() => {
      return (
        personalInfo.fullName.trim() &&
        personalInfo.contactNumber.trim() &&
        personalInfo.email.trim() &&
        personalInfo.website.trim() &&
        personalInfo.publicBusinessName.trim() &&
        personalInfo.legalBusinessName.trim() &&
        personalInfo.entityType &&
        personalInfo.einNumber.trim() &&
        personalInfo.dateOfBirth &&
        personalInfo.industry &&
        personalInfo.services.trim() &&
        isValidAge.value &&
        personalInfo.city.trim() &&
        personalInfo.country.trim() &&
        personalInfo.state.trim() &&
        personalInfo.postalCode.trim()
      );
    });

    const isStep3Valid = computed(() => {
      return localSEO.businessSearch.trim();
    });

    const allIntegrationsConnected = computed(() => {
      return (
        integrations.ga4Connected &&
        integrations.gscConnected &&
        integrations.gbpConnected
      );
    });

    const stepTitle = computed(() => {
      switch (activeStep.value) {
        case 1:
          return "Build your space";
        case 2:
          return "Let's Link Things Up";
        case 3:
          return "Let's Get You Visible";
        case 4:
          return "Get Found Where It Matters Most";
        case 5:
          return "Connect Your Growth Stack";
        // case 6:
        //   return "Plan & Payment";  // MOVED HERE
        case 6:
          return "Make MY AIO Think Like You";
        default:
          return "Setup";
      }
    });

    const stepDescription = computed(() => {
      switch (activeStep.value) {
        case 1:
          return "Tell us a bit about yourself and your business — we'll use it to shape your account and kickstart your SEO setup";
        case 2:
          return "Install the MyAIO WordPress plugin so your website and SEO tools can finally start talking to each other";
        case 3:
          return "Add your website URL to uncover keyword opportunities and personalized SEO insights tailored to your business";
        case 4:
          return "Share your business address to uncover local keyword opportunities and smart ways to strengthen your Google Business Profile";
        case 5:
          return "Link your GSC and GA4 accounts to unlock daily keyword tracking, automatic reporting, and unified SEO analytics inside MyAIO.";
        // case 6:
        //   return "Choose the plan that fits. You'll confirm payment when you finish.";  // MOVED HERE
        case 6:
          return "Every business owner has a different edge. Take a short test so MY AIO learns yours - and builds strategies that match your energy";
        default:
          return "Complete your account setup";
      }
    });
    const isStep2Valid = computed(() => {
      return selectedPlan.value;
    });
    // Methods
    const togglePasswordVisibility = () => {
      showPassword.value = !showPassword.value;
    };

    const toggleConfirmPasswordVisibility = () => {
      showConfirmPassword.value = !showConfirmPassword.value;
    };
const getStepValidation = () => {
  switch (activeStep.value) {
    case 1:
      return isStep1Valid.value;
    case 2:
      return true; // Plugin installation
    case 3:
      return (
        websiteUrl.value &&
        websiteUrl.value.trim() !== "" &&
        step3SelectedKeywords.value.length === 5
      );
    case 4:
     return isStep3Valid.value && step4SelectedKeywords.value.length === 5;
    case 5:
      return true; // Integrations
    // case 6:
    //   return true; // Payment is optional, always valid
    case 6:
      return psychometricTest.isComplete;
    default:
      return false;
  }
};
    const setActiveStep = (step) => {
      activeStep.value = step;
    };

    const selectCountry = (country) => {
      selectedCountry.value = country.name;
      showCountryDropdown.value = false;
    };

    // When industry is selected on Step 1, preselect plan pricing for certain categories
    const premiumIndustries = new Set([
      "Realtors",
      "HVAC Professionals",
      "Dentists",
      "Wedding Planners/Commercial Photograpghy",
      "Accountant/Tax Advisor",
    ]);

    watch(
      () => personalInfo.industry,
      (val) => {
        if (!val) return;

        console.log("Industry selected:", val);
        console.log("Is premium industry?", premiumIndustries.has(val));

    if (premiumIndustries.has(val)) {
      // Show $950 "Rush & Rank" plan for premium industries
      planMode.value = "rush_rank";
      selectedPlan.value = "";  // ✅ CHANGED - Don't pre-select, let user choose
      billingCycle.value = "monthly";
      console.log("Setting mode to rush_rank");
    } else {
      // Show $450/$650 "Premium" plans for other industries
      planMode.value = "premium";
      selectedPlan.value = ""; // Clear selection so user must choose
      billingCycle.value = "monthly";
      console.log("Setting mode to premium");
    }
  },
  { immediate: true }
);
const nextStep = async () => {
  // ✅ GUARD: Prevent multiple simultaneous calls
  if (isProcessing.value) {
    console.log("⚠️ Already processing, ignoring duplicate click");
    return;
  }

  // ✅ Set processing flag to block further clicks
  isProcessing.value = true;

  try {
    if (activeStep.value === 1) {
      const success = await handleStep1Onboarding();
      if (!success) return;
      // Mark step 1 as complete
      setCurrentOnboardingProgress(2);
    } else if (activeStep.value === 2) {
      const statusSuccess = await checkPluginStatus();
      if (!statusSuccess) return;
      // Mark step 2 as complete
      setCurrentOnboardingProgress(3);
    } else if (activeStep.value === 3) {
      // Validate website URL and keywords
      if (!websiteUrl.value || !websiteUrl.value.trim()) {
        showNotification("Please enter a valid website URL", "error");
        return;
      }
      
      // Check for exactly 5 keywords
      if (step3SelectedKeywords.value.length !== 5) {
        showNotification("Please select 5 keywords to continue", "error");
        return;
      }
      
      try {
        localStorage.setItem("website_url", websiteUrl.value.trim());
        const websiteData = {
          url: websiteUrl.value.trim(),
          country: selectedCountry.value,
          savedAt: new Date().toISOString(),
        };
        localStorage.setItem("website_project", JSON.stringify(websiteData));
        localStorage.setItem("step3_keywords", JSON.stringify(step3SelectedKeywords.value));
        showNotification("Website URL and keywords saved successfully!", "success");
        // Mark step 3 as complete
        setCurrentOnboardingProgress(4);
      } catch (e) {
        console.error("Failed to save website URL to localStorage:", e);
        showNotification("Failed to save website information", "error");
        return;
      }
    } else if (activeStep.value === 4) {
      // Validate business search
      if (!localSEO.businessSearch || !localSEO.businessSearch.trim()) {
        showNotification("Please enter a business address", "error");
        return;
      }
      
      // Check for exactly 5 local keywords
      if (step4SelectedKeywords.value.length !== 5) {
        showNotification("Please select exactly 5 local keywords to continue", "error");
        return;
      }
      
      const businessSearchSuccess = await addBusinessSearch();
      if (!businessSearchSuccess) return;
      const keywordsSuccess = await storeBusinessGraphKeywords();
      if (!keywordsSuccess) return;
      // Mark step 4 as complete
      setCurrentOnboardingProgress(5);
       isProcessing.value = false;
    } else if (activeStep.value === 5) {
      showStep5CompletionModal.value = true;
      isValidating.value = true;
      validationStep.value = "Verifying integrations...";

      setTimeout(() => {
        validationStep.value = "Saving your settings...";
        setTimeout(() => {
          isValidating.value = false;
          setTimeout(() => {
            showStep5CompletionModal.value = false;
            // Mark step 5 as complete
            setCurrentOnboardingProgress(6);
            router.push(`/onboarding/step6`);
            // ✅ Reset flag AFTER navigation completes
            isProcessing.value = false;
          },);
        }, 3000);
      }, 3000);
      return; 
    } else if (activeStep.value === 6) {
      if (!psychometricTest.isComplete) {
        showNotification("Please complete the assessment before proceeding", "warning");
        return;
      }
      
  
      completeFinalSetup();
      return; 
    }

    // Navigate to next step (only if we didn't return early above)
    if (activeStep.value < 6) {
      const nextStepNumber = activeStep.value + 1;
      await router.push(`/onboarding/step${nextStepNumber}`);
    }
    
  } catch (error) {
    // ✅ Catch any unexpected errors
    console.error("Error in nextStep:", error);
    showNotification("An error occurred. Please try again.", "error");
    
  } finally {
    // ✅ Always reset flag (except for step 5 which handles it in setTimeout)
    if (activeStep.value !== 5) {
      isProcessing.value = false;
    }
  }
};
// const nextStep = async () => {
//   if (activeStep.value === 1) {
//     const success = await handleStep1Onboarding();
//     if (!success) return;
//   } else if (activeStep.value === 2) {
//     const statusSuccess = await checkPluginStatus();
//     if (!statusSuccess) return;
//   } else if (activeStep.value === 3) {
//     if (websiteUrl.value && websiteUrl.value.trim()) {
//       try {
//         localStorage.setItem("website_url", websiteUrl.value.trim());
//         const websiteData = {
//           url: websiteUrl.value.trim(),
//           country: selectedCountry.value,
//           savedAt: new Date().toISOString(),
//         };
//         localStorage.setItem("website_project", JSON.stringify(websiteData));
//         localStorage.setItem("step3_keywords", JSON.stringify(step3SelectedKeywords.value));
//         showNotification("Website URL and keywords saved successfully!", "success");
//       } catch (e) {
//         console.error("Failed to save website URL to localStorage:", e);
//         showNotification("Failed to save website information", "error");
//         return;
//       }
//     } else {
//       showNotification("Please enter a valid website URL", "error");
//       return;
//     }
//   } else if (activeStep.value === 4) {
//     if (!step4SelectedKeywords.value.length) {
//       showNotification("Please select at least one local keyword", "error");
//       return;
//     }
//     const businessSearchSuccess = await addBusinessSearch();
//     if (!businessSearchSuccess) return;
//     const keywordsSuccess = await storeBusinessGraphKeywords();
//     if (!keywordsSuccess) return;
//   } else if (activeStep.value === 5) {
//     showStep5CompletionModal.value = true;
//     isValidating.value = true;
//     validationStep.value = "Verifying integrations...";

    //     setTimeout(() => {
    //       validationStep.value = "Saving your settings...";
    //       setTimeout(() => {
    //         isValidating.value = false;
    //         setTimeout(() => {
    //           showStep5CompletionModal.value = false;
    //           router.push(`/onboarding/step6`);
    //         }, 2000);
    //       }, 1500);
    //     }, 1500);
    //     return;
    //   } else if (activeStep.value === 6) {
    //     // Step 6: Payment Plan - OPTIONAL - Save if provided
    //     try {
    //       if (selectedPlan.value) {
    //         localStorage.setItem("selected_plan", selectedPlan.value);
    //         localStorage.setItem("billing_cycle", billingCycle.value);
    //         showNotification("Payment plan saved!", "success");
    //       }
    //     } catch (e) {
    //       console.error("Failed to save payment plan:", e);
    //     }
    //     // Navigate to step 7 - the psychometric test
    //     router.push(`/onboarding/step7`);
    //     return; // ✅ ADD THIS RETURN to prevent falling through
    //   } else if (activeStep.value === 7) {
    //     completeFinalSetup();
    //     return;
    //   }

    //   // CRITICAL: This navigation happens for all steps that don't return early
    //   if (activeStep.value < 7) {
    //     const nextStepNumber = activeStep.value + 1;
    //     router.push(`/onboarding/step${nextStepNumber}`);
    //   }
    // };
    const completeFinalSetup = async () => {
      isSubmitting.value = true;
      showFinalCompletionModal.value = true;
      isValidating.value = true;

      validationStep.value = "Saving your assessment...";

      // Add SEO score calculation
      validationStep.value = "Calculating SEO score...";
      const seoSuccess = await calculateSeoScore();
      if (!seoSuccess) {
        showNotification(
          "SEO score calculation failed, but onboarding will continue",
          "warning"
        );
      }

      validationStep.value = "Checking integration status...";
      setTimeout(() => {
        validationStep.value = "Verifying account details...";
        setTimeout(() => {
          isValidating.value = false;

          // Mark onboarding as complete in localStorage
          markOnboardingComplete();

          // Clean up temporary onboarding state
          localStorage.removeItem("onboarding_state");
          localStorage.removeItem("onboarding_prefill");

          console.log("Onboarding completed successfully");

          setTimeout(() => {
            showFinalCompletionModal.value = false;
            router.replace("/dashboard");
          }, 3000);
        }, 2000);
      }, 1500);
    };
    const previousStep = () => {
      if (activeStep.value > 1) {
        activeStep.value--;
      }
    };

    const skipStep = () => {
      nextStep();
    };

    const toggleIntegration = (service) => {
      integrations[service + "Connected"] =
        !integrations[service + "Connected"];
    };
    // === PREVENT BACK NAVIGATION DURING ONBOARDING ===
    const preventBackNavigation = (e) => {
      if (currentView.value === "onboarding") {
        const currentPath = route.path;
        const currentStep = parseInt(
          currentPath.match(/step(\d+)/)?.[1] || "1"
        );

        // Check if user is trying to navigate to a non-onboarding route
        const targetPath = document.location.pathname;
        const isLeavingOnboarding = !targetPath.startsWith("/onboarding");

        if (isLeavingOnboarding) {
          e.preventDefault();
          e.stopPropagation();

          // Push current state back to prevent navigation
          const currentRoute = `/onboarding/step${currentStep}`;
          window.history.pushState({ step: currentStep }, "", currentRoute);

          showNotification(
            "Please complete the onboarding process before continuing",
            "warning"
          );
          return false;
        }
      }
    };

    // Add event listener for browser back button
    window.addEventListener("popstate", preventBackNavigation);

    // Push initial state to prevent immediate back navigation
    if (currentView.value === "onboarding") {
      window.history.pushState(null, "", window.location.href);
    }

    // Cleanup on component unmount
    onBeforeUnmount(() => {
      window.removeEventListener("popstate", preventBackNavigation);
    });

    const completeSetup = async () => {
      isSubmitting.value = true;
      showCompletionModal.value = true;
      isValidating.value = true;

      validationStep.value = "Saving your progress...";

      // Add SEO score calculation
      validationStep.value = "Calculating SEO score...";
      const seoSuccess = await calculateSeoScore();
      if (!seoSuccess) {
        // If SEO calculation fails, still continue but show warning
        showNotification(
          "SEO score calculation failed, but onboarding will continue",
          "warning"
        );
      }

      // Skip API call for now and just mark as complete locally
      validationStep.value = "Checking integration status...";
      setTimeout(() => {
        validationStep.value = "Verifying account details...";
        setTimeout(() => {
          isValidating.value = false;

          // Mark onboarding as complete in localStorage
          localStorage.setItem("onboarding_complete", "true");

          // Clean up temporary onboarding state
          localStorage.removeItem("onboarding_state");
          localStorage.removeItem("onboarding_prefill");

          console.log("Onboarding completed successfully");

          setTimeout(() => {
            showCompletionModal.value = false;
            router.replace("/dashboard");
          }, 3000);
        }, 2000);
      }, 1500);
    };
    const copyWebsiteId = async () => {
      try {
        await navigator.clipboard.writeText(pluginInfo.websiteId);
        showNotification("Website ID copied to clipboard!", "success");
      } catch (err) {
        console.error("Failed to copy Website ID:", err);
        showNotification("Failed to copy Website ID", "error");
      }
    };
    // Add this method
    const copyStepContent = async (content) => {
      try {
        await navigator.clipboard.writeText(content);
        showNotification("Content copied to clipboard!", "success");
      } catch (err) {
        console.error("Failed to copy content:", err);
        showNotification("Failed to copy content", "error");
      }
    };
    const keywordData = reactive({
      websiteKeywords: [], // Change from string to array
      localKeywords: [], // Change from string to array
    });
    const handleWebsiteKeywordsUpdate = (selected) => {
      keywordData.websiteKeywords = selected;
      console.log("Website keywords selected:", selected);
    };

    const handleLocalKeywordsUpdate = (selected) => {
      keywordData.localKeywords = selected;
      console.log("Local keywords selected:", selected);
    };
    const storeBusinessGraphKeywords = async () => {
      try {
        const projectId = localStorage.getItem("project_id");
        const token = localStorage.getItem("token");

        if (!projectId) {
          showNotification(
            "Project ID not found. Please go back to previous steps.",
            "error"
          );
          return false;
        }

        if (!token) {
          showNotification(
            "Authentication token not found. Please log in again.",
            "error"
          );
          return false;
        }

        // Convert selected keywords to comma-separated strings
        const websiteKeywordsString = step3SelectedKeywords.value
          .map((k) => k.term)
          .join(", ");
        const localKeywordsString = step4SelectedKeywords.value
          .map((k) => k.term)
          .join(", ");

        const payload = {
          project_id: parseInt(projectId),
          local_keywords: localKeywordsString,
          website_keywords: websiteKeywordsString,
        };

        console.log("Storing business graph keywords:", payload);

        const response = await axios.post(
          "/api/business-graph-keywords/store",
          payload,
          {
            headers: {
              "Content-Type": "application/json",
              Accept: "application/json",
              Authorization: `Bearer ${token}`,
            },
          }
        );

        if (response.status === 200 || response.status === 201) {
          showNotification("Taking you to integrations!", "success");

          // Store keywords locally for reference
          localStorage.setItem(
            "business_graph_keywords",
            JSON.stringify({
              website_keywords: websiteKeywordsString, // Store as string
              local_keywords: localKeywordsString, // Store as string
              stored_at: new Date().toISOString(),
            })
          );

          try {
            // Store the string format in auth store to match login
            authStore.setKeywords({
              website_keywords: websiteKeywordsString,
              local_keywords: localKeywordsString,
            });
          } catch (e) {
            console.warn("Failed to update store keywords after register:", e);
          }

          return true;
        }
      } catch (error) {
        console.error("Failed to store business graph keywords:", error);
        showNotification("Failed to save keywords. Please try again.", "error");
        return false;
      }
    };

    watch(activeStep, async (step) => {
      if (step === 4) {
        await nextTick();
        initLocalSeoMap();
        // If there is already text, try geocoding it
        if (localSEO.businessSearch?.trim()) {
          scheduleBusinessGeocode(localSEO.businessSearch.trim());
        }
      }
    });

    // Live geocode fallback while typing (only if no place selected)
    watch(
      () => localSEO.businessSearch,
      (v) => {
        if (activeStep.value !== 4) return;
        if (!v) return;
        // If user didn't choose an autocomplete suggestion, try geocode
        scheduleBusinessGeocode(v);
      }
    );
    // ADD THIS WATCHER:
    watch(
      () => route.path,
      (newPath) => {
        if (newPath.startsWith("/onboarding/step")) {
          saveOnboardingState();

          const stepMatch = newPath.match(/step(\d+)/);
          if (stepMatch && parseInt(stepMatch[1]) === 5) {
            nextTick(() => {
              initLocalSeoMap();
            });
          }
        }
      }
    );
    // Add this watcher in your setup() function
    watch(
      () => websiteUrl.value,
      (newUrl) => {
        if (
          newUrl &&
          newUrl.trim() &&
          (activeStep.value === 4 || activeStep.value === 5)
        ) {
          console.log(
            "Website URL changed, KeywordResearch will auto-fetch keywords:",
            newUrl
          );
        }
      },
      { immediate: true }
    );
    // Add this watch inside your setup() function, around line 1200-1300
// Find the existing watch(activeStep, ...) and modify it like this:

watch(activeStep, async (newStep, oldStep) => {
  if (newStep === 4) {
    await nextTick();
    initLocalSeoMap();
    
    // NEW: Auto-fill business address from Step 1 if not already set
    if (!localSEO.businessSearch || !localSEO.businessSearch.trim()) {
      const fullAddress = [
        personalInfo.streetAddress,
        personalInfo.city,
        personalInfo.state,
        personalInfo.postalCode,
        personalInfo.country
      ].filter(Boolean).join(', ');
      
      if (fullAddress) {
        localSEO.businessSearch = fullAddress;
        // Trigger geocoding for the address
        scheduleBusinessGeocode(fullAddress);
      }
    }
    
    // Existing code for if there's already text
    if (localSEO.businessSearch?.trim()) {
      scheduleBusinessGeocode(localSEO.businessSearch.trim());
    }
  }
});

    return {
      // Main state
      currentView,
      activeStep,
      loadingTitle,
      loadingMessage,
      stepTitle,

      // Registration
      formData,
      error,
      successMessage,
      loading,
      showPassword,
      showConfirmPassword,
      handleRegister,
      handleStep1Onboarding,
      togglePasswordVisibility,
      toggleConfirmPasswordVisibility,

      // Onboarding
      personalInfo,
      websiteUrl,
      selectedCountry,
      showCountryDropdown,
      localSEO,
      integrations,
      countries,
      features,
      localSEOFeatures,
      maxDate,
      isValidAge,
      isStep1Valid,
      isStep3Valid,
      allIntegrationsConnected,
      // Payment UI bindings
      billingCycle,
      billingCycleLabel,
      selectedPlan,
      displayPrice,
      isSubmitting,
      showCompletionModal,
      isValidating,
      validationStep,
      stepDescription,
      personalInfo,
      formattedNumber,
      formattedSecondaryNumber,
      formattedEIN,
      localMapEl,
      initLocalSeoMap,

      // GSC connect (step 4)
      isConnectingGSC,
      connectGSC,
      gscConnectError,
      gscConnectSuccess,
      saveOnboardingState,
      restoreOnboardingState,
      canNavigateToStep,
      navigateToStep,
      getStepTitle,
      // DOB datepicker bindings
      dobPickerValue,
      dobMaxDate,
      dobMinDate,
      formattedMaxDob,
      dobAttributes,

      // Methods
      setActiveStep,
      selectCountry,
      nextStep,
      previousStep,
      skipStep,
      toggleIntegration,
      completeSetup,
      isProcessing, 
      getStepValidation,
      pluginInfo,
      uuidCopied,
      copyWebsiteId,
      checkPluginStatus,
      calculateSeoScore,
      addBusinessSearch,
      installationData,
      copyStepContent,

      // Notification
      notification,
      showNotification,
      closeNotification,

      step3SelectedKeywords,
      step4SelectedKeywords,
      handleStep3KeywordsUpdate,
      handleStep4KeywordsUpdate,
      handleMaxKeywordsReached,
      GMAPS_KEY,
      // New psychometric test data
      psychometricTest,
      psychometricQuestions,
      getCurrentQuestion,
      handleQuestionNavigation,
      previousQuestion,
      completeAssessment,
      calculateBusinessType,
      submitPsychometricTest,
      keywordData,
      handleWebsiteKeywordsUpdate,
      handleLocalKeywordsUpdate,
      storeBusinessGraphKeywords,

      isConnectingGBP,
      connectGBP,
      gbpConnectError,
      gbpConnectSuccess,

      billingInfo,
      maskedCardNumber,
      paymentStep,
      planMode,
      isFlipped,
      cardName,
      formattedCardNumber,
      formattedExpiry,
      formattedCVC,
      streetInput,

      registerStep,
      otpData,
      handleValidation,
      handleOtpInput,

    showStep5CompletionModal,
  showFinalCompletionModal,
  completeFinalSetup,
   formattedWebsite,
   serviceCount,
  servicesValid,
  formattedServices, 
   handleAnswerSelection,
    prefillFromAuthStore,
    };
  },
};
</script>

<style>



.input-field {
  background: none !important;
  border: 1px solid rgba(75, 85, 99, 0.5) !important;
  color: white !important;
}
.input-field {
  background: none !important;
  border: 1px solid rgba(75, 85, 99, 0.5) !important;
  color: white !important;
}

/* Make these more specific to override input-field */
select.text-placeholder {
  color: rgb(156, 163, 175) !important;
}

select.text-selected {
  color: white !important;
}

.input-field::placeholder {
  color: rgb(107, 114, 128) !important;
}

.btn-gradient {
  background: linear-gradient(271.57deg, #8448c8 21.53%, #2297fc 100%);
}

.btn-gradient:hover {
  background: linear-gradient(90deg, #2563eb 0%, #7c3aed 100%);
}

.backdrop-blur-xl {
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
}

.input-field:-webkit-autofill,
.input-field:-webkit-autofill:hover,
.input-field:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px rgba(17, 24, 39, 1) inset !important;
  -webkit-text-fill-color: white !important;
}

.form-container {
  transition: all 0.5s ease-in-out;
}

/* Loading animation */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Pulse animation */
@keyframes pulse {
  0%,
  100% {
    opacity: 1;
    transform: scale(1);
  }

  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Hover effects */
.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}

button:hover:not(:disabled) {
  transform: translateY(-1px);
}

/* Modal entrance animation */
@keyframes modalEnter {
  from {
    opacity: 0;
    transform: scale(0.9) translateY(-10px);
  }

  to {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

.completion-modal {
  animation: modalEnter 0.3s ease-out;
}

/* Gradient text */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Custom focus styles */
input:focus,
select:focus,
button:focus {
  outline: none;
}

/* Responsive design */
@media (max-width: 768px) {
  .w-\[35\%\],
  .w-\[65\%\] {
    width: 100%;
  }

  .min-h-screen {
    flex-direction: column;
  }
}

.progress-step {
  transition: all 0.3s ease-in-out;
}
</style>
