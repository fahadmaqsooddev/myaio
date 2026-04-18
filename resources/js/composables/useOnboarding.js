import { ref, reactive, computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "../store/auth";

export function useOnboarding(showNotification) {
  const router = useRouter();
  const route = useRoute();
  const authStore = useAuthStore();

  // Current view state - start with "loading" if on onboarding route to prevent flash
  const isOnboardingRoute = route.path.startsWith("/onboarding");
  const currentView = ref(isOnboardingRoute ? "loading" : "register");
  const loadingTitle = ref("Setting up your account...");
  const loadingMessage = ref("Please wait while we create your workspace");

  // Active step computed from route
  const activeStep = computed({
    get() {
      const path = route.path;
      if (path.includes("/step")) {
        const stepMatch = path.match(/step(\d+)/);
        if (stepMatch) {
          const stepNumber = Number.parseInt(stepMatch[1]);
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

  // Personal info form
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
    lat: null,
    lng: null,
    fullAddress: "",
  });

  // Billing info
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

  // Plugin info
  const pluginInfo = reactive({
    status: "",
    website: "",
    websiteId: "",
  });

  // Local SEO data
  const localSEO = reactive({
    businessSearch: "",
    keywords: "",
    selectedLocation: null,
    coordinates: null,
  });

  // Integrations status
  const integrations = reactive({
    ga4Connected: false,
    gscConnected: false,
    gbpConnected: false,
  });

  // UI state
  const loading = ref(false);
  const isSubmitting = ref(false);
  const showCompletionModal = ref(false);
  const showStep5CompletionModal = ref(false);
  const showFinalCompletionModal = ref(false);
  const isValidating = ref(false);
  const validationStep = ref("");

  // Keywords
  const step3SelectedKeywords = ref([]);
  const step4SelectedKeywords = ref([]);
  const websiteUrl = ref("");
  const selectedCountry = ref("United States");
  const showCountryDropdown = ref(false);

  // Payment plan state
  const billingCycle = ref("monthly");
  const selectedPlan = ref("rush_rank_premium");
  const planMode = ref("premium");

  // Computed validations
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

  const isStep1Valid = computed(() => {
    const errors = validateStep1Fields();
    return Object.keys(errors).length === 0;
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

  // Step titles and descriptions
  const stepTitle = computed(() => {
    const titles = {
      1: "Build your space",
      2: "Let's Link Things Up",
      3: "Let's Get You Visible",
      4: "Get Found Where It Matters Most",
      5: "Connect Your Growth Stack",
      6: "Make MY AIO Think Like You",
    };
    return titles[activeStep.value] || "Setup";
  });

  const stepDescription = computed(() => {
    const descriptions = {
      1: "Tell us a bit about yourself and your business — we'll use it to shape your account and kickstart your SEO setup",
      2: "Install the MyAIO WordPress plugin so your website and SEO tools can finally start talking to each other",
      3: "Add your website URL to uncover keyword opportunities and personalized SEO insights tailored to your business",
      4: "Share your business address to uncover local keyword opportunities and smart ways to strengthen your Google Business Profile",
      5: "Link your GSC and GA4 accounts to unlock daily keyword tracking, automatic reporting, and unified SEO analytics inside MyAIO.",
      6: "Every business owner has a different edge. Take a short test so MY AIO learns yours - and builds strategies that match your energy",
    };
    return descriptions[activeStep.value] || "Complete your account setup";
  });

  // Formatting helpers
  const formatUSCA = (val = "") => {
    const digits = val.replace(/\D/g, "").substring(0, 10);
    if (digits.length > 6)
      return `(${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(6)}`;
    if (digits.length > 3) return `(${digits.slice(0, 3)}) ${digits.slice(3)}`;
    if (digits.length > 0) return `(${digits}`;
    return "";
  };

  const formatEIN = (val = "") => {
    const digits = val.replace(/\D/g, "").substring(0, 9);
    if (digits.length > 2) return `${digits.slice(0, 2)}-${digits.slice(2)}`;
    return digits;
  };

  const formattedNumber = computed({
    get: () => personalInfo.contactNumber,
    set: (val) => {
      personalInfo.contactNumber = formatUSCA(val || "");
    },
  });

  const formattedSecondaryNumber = computed({
    get: () => personalInfo.secondaryContact,
    set: (val) => {
      personalInfo.secondaryContact = formatUSCA(val || "");
    },
  });

  const formattedEIN = computed({
    get: () => personalInfo.einNumber,
    set: (val) => {
      personalInfo.einNumber = formatEIN(val || "");
    },
  });

  const formattedWebsite = computed({
    get: () => personalInfo.website,
    set: (val) => {
      personalInfo.website = (val || "").replace(/\/+$/, "");
    },
  });

  const serviceCount = computed(() => {
    if (!personalInfo.services || !personalInfo.services.trim()) return 0;
    return personalInfo.services.split(",").filter((s) => s.trim()).length;
  });

  const servicesValid = computed(() => serviceCount.value <= 3);

  const formattedServices = computed({
    get: () => personalInfo.services,
    set: (val) => {
      if (!val || !val.trim()) {
        personalInfo.services = "";
        return;
      }
      const services = val.split(",").filter((s) => s.trim());
      if (services.length <= 3) {
        personalInfo.services = val;
      } else {
        personalInfo.services = services.slice(0, 3).join(", ");
        showNotification("Maximum 3 services allowed", "warning");
      }
    },
  });

  // DOB helpers
  const maxDate = computed(() => {
    const today = new Date();
    const maxYear = today.getFullYear() - 19;
    return new Date(maxYear, today.getMonth(), today.getDate())
      .toISOString()
      .split("T")[0];
  });

  const dobMaxDate = computed(() => new Date());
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

  // Card display computed
  const maskedCardNumber = computed(() => {
    if (!billingInfo.cardNumber) return "•••• •••• •••• ••••";
    const digits = billingInfo.cardNumber.replace(/\s/g, "");
    if (digits.length < 4) return "•••• •••• •••• ••••";
    return "•••• •••• •••• " + digits.slice(-4);
  });

  const billingCycleLabel = computed(() => {
    if (billingCycle.value === "quarterly") return "Quarter";
    if (billingCycle.value === "yearly") return "Year";
    return "Month";
  });

  const displayPrice = computed(() => {
    const base = 950;
    if (billingCycle.value === "quarterly") return base * 3;
    if (billingCycle.value === "yearly") return base * 12;
    return base;
  });

  // State persistence
  const saveOnboardingState = () => {
    const onboardingState = {
      activeStep: activeStep.value,
      personalInfo,
      websiteUrl: websiteUrl.value,
      selectedCountry: selectedCountry.value,
      localSEO,
      integrations,
      pluginInfo,
      timestamp: Date.now(),
    };
    localStorage.setItem("onboarding_state", JSON.stringify(onboardingState));
  };

  const restoreOnboardingState = () => {
    try {
      const savedState = localStorage.getItem("onboarding_state");
      if (savedState) {
        const state = JSON.parse(savedState);
        if (Date.now() - state.timestamp < 3600000) {
          Object.assign(personalInfo, state.personalInfo || {});
          websiteUrl.value = state.websiteUrl || "";
          selectedCountry.value = state.selectedCountry || "United States";
          Object.assign(localSEO, state.localSEO || {});
          Object.assign(integrations, state.integrations || {});
          Object.assign(pluginInfo, state.pluginInfo || {});

          const currentPath = route.path;
          if (!currentPath.includes("/step") && state.activeStep) {
            router.replace(`/onboarding/step${state.activeStep}`);
          }
          return true;
        }
      }
    } catch (e) {
      console.warn("Failed to restore onboarding state:", e);
    }
    return false;
  };

  const prefillFromLocalStorage = () => {
    try {
      const userRaw = localStorage.getItem("user");
      if (userRaw) {
        const userObj = JSON.parse(userRaw);
        if (userObj?.name) personalInfo.fullName = userObj.name;
        if (userObj?.full_name) personalInfo.fullName = userObj.full_name;
        if (userObj?.email) personalInfo.email = userObj.email;
        // Restore address fields from user data
        if (userObj?.street_address) personalInfo.streetAddress = userObj.street_address;
        if (userObj?.city) personalInfo.city = userObj.city;
        if (userObj?.state) personalInfo.state = userObj.state;
        if (userObj?.post_code) personalInfo.postalCode = userObj.post_code;
        if (userObj?.zip_code) personalInfo.postalCode = userObj.zip_code;
        if (userObj?.country) personalInfo.country = userObj.country;
        // Restore business info
        if (userObj?.business_name) personalInfo.publicBusinessName = userObj.business_name;
        if (userObj?.business_address && !localSEO.businessSearch) {
          console.log("[useOnboarding] Pre-filling businessSearch from business_address:", userObj.business_address);
          localSEO.businessSearch = userObj.business_address;
        }
        // Also try customer_business_address for step 4
        if (userObj?.customer_business_address && !localSEO.businessSearch) {
          console.log("[useOnboarding] Pre-filling businessSearch from customer_business_address:", userObj.customer_business_address);
          localSEO.businessSearch = userObj.customer_business_address;
        }
      }
      const prefillRaw = localStorage.getItem("onboarding_prefill");
      if (prefillRaw) {
        const pre = JSON.parse(prefillRaw);
        if (pre.full_name) personalInfo.fullName = pre.full_name;
        if (pre.email) personalInfo.email = pre.email;
        if (pre.contact_number) personalInfo.contactNumber = pre.contact_number;
        if (pre.secondary_contact)
          personalInfo.secondaryContact = pre.secondary_contact;
        if (pre.website) personalInfo.website = pre.website;
        if (pre.public_business_name)
          personalInfo.publicBusinessName = pre.public_business_name;
        if (pre.dba_name) personalInfo.dbaName = pre.dba_name;
        if (pre.legal_business_name)
          personalInfo.legalBusinessName = pre.legal_business_name;
        if (pre.entity_type) personalInfo.entityType = pre.entity_type;
        if (pre.ein_number) personalInfo.einNumber = pre.ein_number;
        if (pre.industry) personalInfo.industry = pre.industry;
        // Restore address fields from prefill data
        if (pre.street_address) personalInfo.streetAddress = pre.street_address;
        if (pre.city) personalInfo.city = pre.city;
        if (pre.state) personalInfo.state = pre.state;
        if (pre.postal_code) personalInfo.postalCode = pre.postal_code;
        if (pre.zip_code) personalInfo.postalCode = pre.zip_code;
        if (pre.country) personalInfo.country = pre.country;
      }

      // Restore website URL from localStorage
      const storedWebsiteUrl = localStorage.getItem("website_url");
      if (storedWebsiteUrl && !websiteUrl.value) {
        websiteUrl.value = storedWebsiteUrl;
      }

      // Restore pluginInfo from localStorage
      // Try to get website ID (UUID) from multiple sources
      if (!pluginInfo.websiteId) {
        // Source 1: Direct website_id key
        const storedWebsiteId = localStorage.getItem("website_id");
        if (storedWebsiteId && storedWebsiteId.includes("-")) {
          pluginInfo.websiteId = storedWebsiteId;
        }
      }

      // Source 2: project_data
      if (!pluginInfo.websiteId || !pluginInfo.websiteId.includes("-")) {
        try {
          const projectDataRaw = localStorage.getItem("project_data");
          if (projectDataRaw) {
            const projectData = JSON.parse(projectDataRaw);
            if (
              projectData.website_id &&
              projectData.website_id.includes("-")
            ) {
              pluginInfo.websiteId = projectData.website_id;
            }
            // Also restore website URL from project_data if available
            if (projectData.url && !websiteUrl.value) {
              websiteUrl.value = projectData.url;
            }
            // Restore status
            if (projectData.status) {
              pluginInfo.status = projectData.status;
            }
          }
        } catch (e) {
          console.warn("Failed to parse project_data:", e);
        }
      }

      // Restore website from profile_data or project_data
      if (!pluginInfo.website) {
        try {
          // Try profile_data first
          const profileDataRaw = localStorage.getItem("profile_data");
          if (profileDataRaw) {
            const profileData = JSON.parse(profileDataRaw);
            if (profileData.web) {
              pluginInfo.website = profileData.web;
            }
          }
          // Fallback to project_data
          if (!pluginInfo.website) {
            const projectDataRaw = localStorage.getItem("project_data");
            if (projectDataRaw) {
              const projectData = JSON.parse(projectDataRaw);
              if (projectData.url) {
                pluginInfo.website = projectData.url;
              }
            }
          }
          // Fallback to website_url localStorage key
          if (!pluginInfo.website && storedWebsiteUrl) {
            pluginInfo.website = storedWebsiteUrl;
          }
        } catch (e) {
          console.warn("Failed to parse profile/project data:", e);
        }
      }

      // Restore status from localStorage if not set
      if (!pluginInfo.status) {
        const storedStatus = localStorage.getItem("project_status");
        if (storedStatus) {
          pluginInfo.status = storedStatus;
        }
      }
    } catch (e) {
      console.warn("Failed to prefill onboarding from localStorage", e);
    }
  };

  // Navigation
  const canNavigateToStep = (targetStep) => {
    if (targetStep <= activeStep.value) return true;
    if (targetStep === activeStep.value + 1) return getStepValidation();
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
      2: "Let's Link Things Up",
      3: "Let's Get You Visible",
      4: "Get Found Where It Matters Most",
      5: "Connect Your Growth Stack",
      6: "Business Assessment",
    };
    return titles[step] || `Step ${step}`;
  };

  const getStepValidation = () => {
    switch (activeStep.value) {
      case 1:
        return isStep1Valid.value;
      case 2:
        return true;
      case 3:
        return (
          websiteUrl.value?.trim() && step3SelectedKeywords.value.length === 5
        );
      case 4:
        return isStep3Valid.value && step4SelectedKeywords.value.length === 5;
      case 5:
        return true;
      case 6:
        return true;
      default:
        return false;
    }
  };

  // Keywords handlers
  const handleStep3KeywordsUpdate = (selected) => {
    step3SelectedKeywords.value = selected;
  };

  const handleStep4KeywordsUpdate = (selected) => {
    step4SelectedKeywords.value = selected;
  };

  const handleMaxKeywordsReached = (max) => {
    showNotification(`You can only select up to ${max} keywords`, "warning");
  };

  // Country selection
  const selectCountry = (country) => {
    selectedCountry.value = country.name;
    showCountryDropdown.value = false;
  };

  // Step 1 field errors tracking
  const step1Errors = reactive({});

  const validateStep1Fields = () => {
    const errors = {};

    if (!personalInfo.fullName?.trim())
      errors.fullName = "Full name is required";

    const contactDigits = personalInfo.contactNumber.replace(/\D/g, "");
    if (!contactDigits) {
      errors.contactNumber = "Contact number is required";
    } else if (contactDigits.length < 10) {
      errors.contactNumber = "Please enter a valid 10-digit phone number";
    }

    if (!personalInfo.email?.trim()) errors.email = "Email is required";

    // Website validation
    const websiteRegex =
      /^(https?:\/\/)?(www\.)?[a-zA-Z0-9][a-zA-Z0-9-]*\.[a-zA-Z]{2,}(\/.*)?$/;
    if (!personalInfo.website?.trim()) {
      errors.website = "Website is required";
    } else if (!websiteRegex.test(personalInfo.website.trim())) {
      errors.website = "Please enter a valid website (e.g., example.com)";
    }

    if (!personalInfo.publicBusinessName?.trim())
      errors.publicBusinessName = "Public business name is required";
    if (!personalInfo.legalBusinessName?.trim())
      errors.legalBusinessName = "Legal business name is required";
    if (!personalInfo.entityType)
      errors.entityType = "Please select an entity type";

    const einDigits = personalInfo.einNumber.replace(/\D/g, "");
    if (!einDigits) {
      errors.einNumber = "EIN number is required";
    } else if (einDigits.length < 9) {
      errors.einNumber = "Please enter a valid 9-digit EIN";
    }

    if (!personalInfo.dateOfBirth)
      errors.dateOfBirth = "Date of birth is required";
    if (!personalInfo.industry) errors.industry = "Please select an industry";
    if (!personalInfo.services?.trim())
      errors.services = "At least one service is required";
    if (!personalInfo.streetAddress?.trim())
      errors.streetAddress = "Street address is required";
    if (!personalInfo.city?.trim()) errors.city = "City is required";
    if (!personalInfo.country?.trim()) errors.country = "Country is required";
    if (!personalInfo.state?.trim()) errors.state = "State is required";

    if (!isValidAge.value) errors.dateOfBirth = "Must be 19 years or older";

    Object.assign(step1Errors, errors);
    return errors;
  };

  return {
    // View state
    currentView,
    loadingTitle,
    loadingMessage,
    activeStep,

    // Form data
    personalInfo,
    billingInfo,
    pluginInfo,
    localSEO,
    integrations,

    // UI state
    loading,
    isSubmitting,
    showCompletionModal,
    showStep5CompletionModal,
    showFinalCompletionModal,
    isValidating,
    validationStep,

    // Keywords
    step3SelectedKeywords,
    step4SelectedKeywords,
    websiteUrl,
    selectedCountry,
    showCountryDropdown,

    // Payment
    billingCycle,
    selectedPlan,
    planMode,

    // Computed
    isValidAge,
    isStep1Valid,
    isStep3Valid,
    allIntegrationsConnected,
    stepTitle,
    stepDescription,
    maxDate,
    maskedCardNumber,
    billingCycleLabel,
    displayPrice,

    // Formatted values
    formattedNumber,
    formattedSecondaryNumber,
    formattedEIN,
    formattedWebsite,
    serviceCount,
    servicesValid,
    formattedServices,

    // DOB
    dobMaxDate,
    dobMinDate,
    formattedMaxDob,
    dobPickerValue,

    // Methods
    saveOnboardingState,
    restoreOnboardingState,
    prefillFromLocalStorage,
    canNavigateToStep,
    navigateToStep,
    getStepTitle,
    getStepValidation,
    handleStep3KeywordsUpdate,
    handleStep4KeywordsUpdate,
    handleMaxKeywordsReached,
    selectCountry,
    step1Errors,
    validateStep1Fields,
  };
}
