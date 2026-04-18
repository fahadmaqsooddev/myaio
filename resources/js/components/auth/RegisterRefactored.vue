<template>
  <div class="min-h-screen flex bg-[rgb(11,11,31)]">
    <!-- Left Panel -->
    <LeftPanel>
      <template #card>
        <CreditCardDisplay
          v-if="
            currentView === 'onboarding' &&
            activeStep === 6 &&
            paymentStep === 2
          "
          :is-flipped="isFlipped"
          :card-name="cardName"
          :formatted-card-number="formattedCardNumber"
          :formatted-expiry="formattedExpiry"
          :cvc="billingInfo.cvc"
        />
      </template>
    </LeftPanel>

    <!-- Right Side - Dynamic Content -->
    <div
      class="w-full lg:w-[65%] bg-[#131327] flex py-4 px-4 sm:py-6 sm:px-8 lg:m-3 rounded-lg lg:rounded-xl min-h-[400px] lg:min-h-0 lg:h-auto lg:max-h-[calc(100vh-1.5rem)] lg:overflow-y-auto"
    >
      <div class="form-container backdrop-blur-xl rounded-3xl w-full">
        <!-- Registration Step 1 -->
        <RegisterForm
          v-if="currentView === 'register' && registerStep === 1"
          :form-data="formData"
          :loading="loading"
          :show-password="showPassword"
          :show-confirm-password="showConfirmPassword"
          @submit="handleValidation"
          @update:formData="Object.assign(formData, $event)"
          @toggle-password="togglePasswordVisibility"
          @toggle-confirm-password="toggleConfirmPasswordVisibility"
        />

        <!-- Registration Step 2 - OTP -->
        <OtpVerification
          v-if="currentView === 'register' && registerStep === 2"
          :email="formData.email"
          :otp="otpData.otp"
          :loading="loading"
          @submit="handleRegister"
          @update:otp="otpData.otp = $event"
        />

        <!-- Loading State -->
        <LoadingState
          v-else-if="currentView === 'loading'"
          :title="loadingTitle"
          :message="loadingMessage"
        />

        <!-- Onboarding Steps -->
        <div v-else-if="currentView === 'onboarding'">
          <!-- Progress Bar -->
          <OnboardingProgress
            :active-step="activeStep"
            :total-steps="6"
            :step-title="stepTitle"
            :step-description="stepDescription"
            :is-valid="getStepValidation()"
            :can-navigate-to-step="canNavigateToStep"
            :get-step-title="getStepTitle"
            @next="nextStep"
            @navigate="navigateToStep"
          />

          <!-- Step 1 - Personal Information -->
          <PersonalInfoStep
            ref="personalInfoStepRef"
            v-if="activeStep === 1"
            :personal-info="personalInfo"
            :formatted-number="formattedNumber"
            :formatted-secondary-number="formattedSecondaryNumber"
            :formatted-e-i-n="formattedEIN"
            :formatted-website="formattedWebsite"
            :formatted-services="formattedServices"
            :service-count="serviceCount"
            :dob-picker-value="dobPickerValue"
            :dob-max-date="dobMaxDate"
            :dob-min-date="dobMinDate"
            :is-valid-age="isValidAge"
            @update:personalInfo="Object.assign(personalInfo, $event)"
            @update:formattedNumber="formattedNumber = $event"
            @update:formattedSecondaryNumber="formattedSecondaryNumber = $event"
            @update:formattedEIN="formattedEIN = $event"
            @update:formattedWebsite="formattedWebsite = $event"
            @update:formattedServices="formattedServices = $event"
            @update:dobPickerValue="dobPickerValue = $event"
          />

          <!-- Step 2 - Plugin Installation -->
          <PluginSetupStep
            v-else-if="activeStep === 2"
            :plugin-info="pluginInfo"
            :installation-data="installationData"
            :website-url="websiteUrl"
            @copy-content="copyStepContent"
            @copy-website-id="copyWebsiteId"
            @status-updated="handlePluginStatusUpdate"
          />

          <!-- Step 3 - Website Keywords -->
          <WebsiteKeywordsStep
            v-else-if="activeStep === 3"
            :website-url="websiteUrl"
            :selected-country="selectedCountry"
            :countries="countries"
            :selected-keywords="step3SelectedKeywords"
            @update:websiteUrl="websiteUrl = $event"
            @update:selectedCountry="selectedCountry = $event"
            @keywords-update="handleStep3KeywordsUpdate"
            @max-keywords-reached="handleMaxKeywordsReached"
            @keyword-removed="handleKeywordRemoved"
            @keywords-cleared="handleKeywordsCleared"
          />

          <!-- Step 4 - Local SEO -->
          <LocalSeoStep
            v-else-if="activeStep === 4"
            ref="localMapEl"
            :local-s-e-o="localSEO"
            :selected-keywords="step4SelectedKeywords"
            :gmaps-key="GMAPS_KEY"
            :website-url="websiteUrl"
            @update:localSEO="Object.assign(localSEO, $event)"
            @keywords-update="handleStep4KeywordsUpdate"
            @max-keywords-reached="handleMaxKeywordsReached"
            @keyword-removed="handleKeywordRemoved"
            @keywords-cleared="handleKeywordsCleared"
          />

          <!-- Step 5 - Integrations -->
          <IntegrationsStep
            v-else-if="activeStep === 5"
            :integrations="integrations"
            :is-connecting-g-s-c="isConnectingGSC"
            :is-connecting-g-b-p="isConnectingGBP"
            @connect-gsc="connectGSC"
            @connect-gbp="connectGBP"
            @toggle-integration="toggleIntegration"
          />

          <!-- Step 6 - Psychometric Test -->
          <PsychometricStep
            v-else-if="activeStep === 6"
            :psychometric-test="psychometricTest"
            :current-question="getCurrentQuestion()"
            :is-loading="isLoadingQuestions"
            @select-answer="handleAnswerSelection"
            @previous="previousQuestion"
            @retry="handleRetryPsychometric"
          />
        </div>
      </div>
    </div>

    <!-- Step 5 Completion Modal -->
    <div
      v-if="showStep5CompletionModal"
      class="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50"
    >
      <div
        class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 rounded-3xl p-8 max-w-lg mx-4 border-2 border-purple-500/30 shadow-2xl completion-modal"
      >
        <!-- Validation Phase -->
        <div v-if="isValidating" class="text-center">
          <div class="mb-6">
            <div
              class="inline-flex items-center justify-center w-20 h-20 bg-purple-600/20 rounded-full mb-4"
            >
              <div
                class="animate-spin rounded-full h-10 w-10 border-b-2 border-purple-500"
              ></div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">
              Finalizing Your Setup
            </h3>
            <p class="text-purple-300">{{ validationStep }}</p>
          </div>

          <!-- Progress Steps -->
          <div class="space-y-3">
            <div class="flex items-center gap-3">
              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
              <span class="text-gray-300 text-sm">Business details saved</span>
            </div>
            <div class="flex items-center gap-3">
              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
              <span class="text-gray-300 text-sm">Website configured</span>
            </div>
            <div class="flex items-center gap-3">
              <div
                :class="[
                  'w-2 h-2 rounded-full',
                  validationStep.includes('integration') ||
                  validationStep.includes('settings')
                    ? 'bg-green-500'
                    : 'bg-purple-400 animate-pulse',
                ]"
              ></div>
              <span class="text-gray-300 text-sm">Integrations connected</span>
            </div>
          </div>
        </div>

        <!-- Success Phase -->
        <div v-else class="text-center">
          <div class="mb-6">
            <!-- Success Animation -->
            <div
              class="relative inline-flex items-center justify-center w-24 h-24 mb-6"
            >
              <div
                class="absolute inset-0 bg-gradient-to-r from-green-400 to-green-600 rounded-full animate-pulse"
              ></div>
              <div class="relative bg-green-500 rounded-full p-6">
                <svg class="w-12 h-12 text-white" viewBox="0 0 448 512">
                  <path
                    fill="currentColor"
                    d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-12.5 32.8 0 45.3l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"
                  />
                </svg>
              </div>
            </div>

            <!-- Success Message -->
            <h2
              class="text-4xl font-bold text-transparent bg-gradient-to-r from-green-400 to-green-600 bg-clip-text mb-4"
            >
              Onboarding Complete!
            </h2>
            <p class="text-xl text-gray-300 mb-2">
              Great job, {{ personalInfo.fullName }}!
            </p>
            <p class="text-gray-400 mb-6">
              Your onboarding process is complete. Now let's set up your payment
              plan.
            </p>

            <!-- Next Step Info -->
            <div
              class="bg-gradient-to-r from-purple-600/20 to-blue-600/20 rounded-xl p-4 mb-6 border border-purple-500/30"
            >
              <div class="flex items-center justify-center gap-3 mb-2">
                <svg class="w-5 h-5 text-purple-400" viewBox="0 0 576 512">
                  <path
                    fill="currentColor"
                    d="M512 80c8.8 0 16 7.2 16 16v32H48V96c0-8.8 7.2-16 16-16H512zm16 144V416c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V224H528zM64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm56 304c-13.3 0-24 10.7-24 24s10.7 24 24 24h48c13.3 0 24-10.7 24-24s-10.7-24-24-24H120zm128 0c-13.3 0-24 10.7-24 24s10.7 24 24 24H360c13.3 0 24-10.7 24-24s-10.7-24-24-24H248z"
                  />
                </svg>
                <span class="text-purple-300 font-semibold"
                  >Next: Payment Setup</span
                >
              </div>
              <p class="text-gray-400 text-sm">
                Choose a plan that fits your business needs
              </p>
            </div>

            <!-- Auto-redirect message -->
            <p
              class="text-purple-300 text-sm flex items-center justify-center gap-2"
            >
              <svg class="w-4 h-4 animate-spin" viewBox="0 0 512 512">
                <path
                  fill="currentColor"
                  d="M304 48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM48 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm464-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM142.9 437A48 48 0 1 0 75 369.1 48 48 0 1 0 142.9 437zm0-294.2A48 48 0 1 0 75 75a48 48 0 1 0 67.9 67.9zM369.1 437A48 48 0 1 0 437 369.1 48 48 0 1 0 369.1 437z"
                />
              </svg>
              Redirecting to payment in a moment...
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Final Completion Modal - After Step 6 -->
    <div
      v-if="showFinalCompletionModal"
      class="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50"
    >
      <div
        class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 rounded-3xl p-8 max-w-lg mx-4 border-2 border-purple-500/30 shadow-2xl completion-modal"
      >
        <!-- Validation Phase -->
        <div v-if="isValidating" class="text-center">
          <div class="mb-6">
            <div
              class="inline-flex items-center justify-center w-20 h-20 bg-purple-600/20 rounded-full mb-4"
            >
              <div
                class="animate-spin rounded-full h-10 w-10 border-b-2 border-purple-500"
              ></div>
            </div>
            <h3 class="text-2xl font-bold text-white mb-2">
              Finalizing Your Setup
            </h3>
            <p class="text-purple-300">{{ validationStep }}</p>
          </div>

          <!-- Progress Steps -->
          <div class="space-y-3">
            <div class="flex items-center gap-3">
              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
              <span class="text-gray-300 text-sm"
                >Personal information verified</span
              >
            </div>
            <div class="flex items-center gap-3">
              <div
                :class="[
                  'w-2 h-2 rounded-full',
                  validationStep.includes('integration')
                    ? 'bg-green-500'
                    : 'bg-gray-600',
                ]"
              ></div>
              <span class="text-gray-300 text-sm"
                >Integration status confirmed</span
              >
            </div>
            <div class="flex items-center gap-3">
              <div
                :class="[
                  'w-2 h-2 rounded-full',
                  validationStep.includes('Verifying')
                    ? 'bg-green-500'
                    : 'bg-gray-600',
                ]"
              ></div>
              <span class="text-gray-300 text-sm"
                >Account details validated</span
              >
            </div>
          </div>
        </div>

        <!-- Success Phase -->
        <div v-else class="text-center">
          <div class="mb-6">
            <!-- Success Animation -->
            <div
              class="relative inline-flex items-center justify-center w-24 h-24 mb-6"
            >
              <div
                class="absolute inset-0 bg-gradient-to-r from-green-400 to-green-600 rounded-full animate-pulse"
              ></div>
              <div class="relative bg-green-500 rounded-full p-6">
                <svg class="w-12 h-12 text-white" viewBox="0 0 448 512">
                  <path
                    fill="currentColor"
                    d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-12.5 32.8 0 45.3l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"
                  />
                </svg>
              </div>
            </div>

            <!-- Success Message -->
            <h2
              class="text-4xl font-bold text-transparent bg-gradient-to-r from-green-400 to-green-600 bg-clip-text mb-4"
            >
              You're All Set!
            </h2>
            <p class="text-xl text-gray-300 mb-2">
              Welcome to MyAIO, {{ personalInfo.fullName }}!
            </p>
            <p class="text-gray-400 mb-6">
              Your onboarding has been completed successfully. Redirecting to
              your dashboard...
            </p>

            <!-- Success Details -->
            <div class="bg-gray-800/50 rounded-xl p-4 mb-6">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="text-center">
                  <div class="text-green-400 font-semibold">
                    Account Created
                  </div>
                  <div class="text-gray-400">{{ personalInfo.email }}</div>
                </div>
                <div class="text-center">
                  <div class="text-green-400 font-semibold">Integrations</div>
                  <div class="text-gray-400">
                    {{
                      integrations.gscConnected && integrations.gbpConnected
                        ? "All Connected"
                        : "Partial Setup"
                    }}
                  </div>
                </div>
              </div>
            </div>

            <!-- Auto-redirect message -->
            <p class="text-purple-300 text-sm">
              Redirecting to your dashboard in 3 seconds...
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Notification -->
    <Notification
      :show="notification.show"
      :message="notification.message"
      :type="notification.type"
      @close="closeNotification"
    />
  </div>
</template>

<script>
import {
  ref,
  reactive,
  computed,
  onMounted,
  onBeforeUnmount,
  watch,
  nextTick,
  defineAsyncComponent,
} from "vue";
import { useRouter, useRoute } from "vue-router";
import axios from "axios";
import { useAuthStore } from "../../store/auth";

// Composables
import { useRegistration } from "../../composables/useRegistration";
import { useOnboarding } from "../../composables/useOnboarding";
import { useIntegrations } from "../../composables/useIntegrations";
import { usePsychometric } from "../../composables/usePsychometric";
import { useOnboardingApi } from "../../composables/useOnboardingApi";
import { useGoogleMaps } from "../../composables/useGoogleMaps";

// Components
import Notification from "../common/Notification.vue";
import LeftPanel from "./onboarding/LeftPanel.vue";
import CreditCardDisplay from "./onboarding/CreditCardDisplay.vue";
import LoadingState from "./onboarding/LoadingState.vue";
import OnboardingProgress from "./onboarding/OnboardingProgress.vue";
import CompletionModal from "./onboarding/CompletionModal.vue";
import RegisterForm from "./register/RegisterForm.vue";
import OtpVerification from "./register/OtpVerification.vue";
import PersonalInfoStep from "./onboarding/steps/PersonalInfoStep.vue";
import IntegrationsStep from "./onboarding/steps/IntegrationsStep.vue";
import PsychometricStep from "./onboarding/steps/PsychometricStep.vue";

// Lazy load heavier step components using defineAsyncComponent
const PluginSetupStep = defineAsyncComponent(() =>
  import("./onboarding/steps/PluginSetupStep.vue")
);
const WebsiteKeywordsStep = defineAsyncComponent(() =>
  import("./onboarding/steps/WebsiteKeywordsStep.vue")
);
const LocalSeoStep = defineAsyncComponent(() =>
  import("./onboarding/steps/LocalSeoStep.vue")
);

export default {
  name: "RegisterRefactored",
  components: {
    Notification,
    LeftPanel,
    CreditCardDisplay,
    LoadingState,
    OnboardingProgress,
    CompletionModal,
    RegisterForm,
    OtpVerification,
    PersonalInfoStep,
    IntegrationsStep,
    PsychometricStep,
    PluginSetupStep,
    WebsiteKeywordsStep,
    LocalSeoStep,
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

    // Initialize composables
    const registration = useRegistration();
    const onboarding = useOnboarding(registration.showNotification);
    const integrations = useIntegrations(
      registration.showNotification,
      onboarding.saveOnboardingState,
      onboarding.activeStep
    );
    const psychometric = usePsychometric(registration.showNotification);
    const onboardingApi = useOnboardingApi(registration.showNotification);
    const googleMaps = useGoogleMaps(registration.showNotification);

    // Additional UI state
    const paymentStep = ref(1);
    const isFlipped = ref(false);
    const personalInfoStepRef = ref(null);

    // Card display computed
    const cardName = computed(
      () => onboarding.billingInfo.fullName?.toUpperCase() || ""
    );
    const formattedCardNumber = computed(() => {
      if (!onboarding.billingInfo.cardNumber) return "•••• •••• •••• ••••";
      const digits = onboarding.billingInfo.cardNumber.replace(/\s/g, "");
      const paddedNumber = digits.padEnd(16, "•");
      return paddedNumber.match(/.{1,4}/g)?.join(" ") || "•••• •••• •••• ••••";
    });
    const formattedExpiry = computed(
      () => onboarding.billingInfo.expiryDate || "08/24"
    );

    // Static data
    const countries = ref([
      {
        code: "US",
        name: "United States",
        flag: "https://flagcdn.com/w320/us.png",
      },
      { code: "CA", name: "Canada", flag: "https://flagcdn.com/w320/ca.png" },
    ]);

    const installationData = ref({
      wordpress: {
        name: "WordPress",
        description:
          "Follow the steps below to install MY AIO SEO on WordPress.",
        steps: [
          {
            title: "Step 1: Install the MY AIO Plugin",
            description:
              'From your WordPress dashboard, navigate to the Plugins section and search for "MY AIO" within your WordPress plugin directory and click on Install Now.',
            type: "image",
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

    // Handle registration
    const handleValidation = async () => {
      const success = await registration.handleValidation();
      if (success) {
        registration.registerStep.value = 2;
      }
    };

    const handleRegister = async () => {
      const success = await registration.handleOtpVerification(
        authStore,
        onboarding.personalInfo
      );
      if (success) {
        onboarding.currentView.value = "loading";
        onboarding.loadingTitle.value = "Setting up your account...";
        onboarding.loadingMessage.value =
          "Please wait while we create your workspace";

        setTimeout(() => {
          onboarding.loadingMessage.value = "Almost ready!";
          setTimeout(() => {
            router.replace("/onboarding/step1");
          }, 1200);
        }, 1200);
      }
    };

    // Handle next step
    const nextStep = async () => {
      const step = onboarding.activeStep.value;

      if (step === 1) {
        if (personalInfoStepRef.value?.validateAllFields) {
          const isValid = personalInfoStepRef.value.validateAllFields();
          if (!isValid) {
            registration.showNotification(
              "Please fill in all required fields correctly",
              "error"
            );
            return;
          }
        }

        const errors = onboarding.validateStep1Fields();
        if (Object.keys(errors).length > 0) {
          const firstErrorField = Object.keys(errors)[0];
          const firstErrorMessage = errors[firstErrorField];
          registration.showNotification(firstErrorMessage, "error");
          return;
        }

        const success = await onboardingApi.handleStep1Onboarding(
          onboarding.personalInfo,
          registration.formData,
          onboarding.pluginInfo,
          onboarding.websiteUrl
        );
        if (!success) return;

        // Save state after step 1 to persist websiteId and websiteUrl
        onboarding.saveOnboardingState();
      } else if (step === 2) {
        const success = await onboardingApi.checkPluginStatus(
          onboarding.pluginInfo
        );
        if (!success) return;
      } else if (step === 3) {
        if (!onboarding.websiteUrl.value?.trim()) {
          registration.showNotification(
            "Please enter a valid website URL",
            "error"
          );
          return;
        }
        if (onboarding.step3SelectedKeywords.value.length !== 5) {
          registration.showNotification(
            "Please select 5 keywords to continue",
            "error"
          );
          return;
        }
        localStorage.setItem("website_url", onboarding.websiteUrl.value.trim());
        localStorage.setItem(
          "step3_keywords",
          JSON.stringify(onboarding.step3SelectedKeywords.value)
        );
      } else if (step === 4) {
        if (!onboarding.localSEO.businessSearch?.trim()) {
          registration.showNotification(
            "Please enter a business address",
            "error"
          );
          return;
        }
        if (onboarding.step4SelectedKeywords.value.length !== 5) {
          registration.showNotification(
            "Please select exactly 5 local keywords to continue",
            "error"
          );
          return;
        }
        const businessSuccess = await onboardingApi.addBusinessSearch(
          onboarding.localSEO,
          onboarding.step4SelectedKeywords
        );
        if (!businessSuccess) return;
        const keywordsSuccess = await onboardingApi.storeBusinessGraphKeywords(
          onboarding.step3SelectedKeywords,
          onboarding.step4SelectedKeywords
        );
        if (!keywordsSuccess) return;
      } else if (step === 5) {
        onboarding.showStep5CompletionModal.value = true;
        onboarding.isValidating.value = true;
        onboarding.validationStep.value = "Verifying integrations...";

        setTimeout(() => {
          onboarding.validationStep.value = "Saving your settings...";
          setTimeout(() => {
            onboarding.isValidating.value = false;
            setTimeout(() => {
              onboarding.showStep5CompletionModal.value = false;
              router.push("/onboarding/step6");
            }, 2000);
          }, 1500);
        }, 1500);
        return;
      } else if (step === 6) {
        if (!psychometric.psychometricTest.isComplete) {
          registration.showNotification(
            "Please complete the assessment before proceeding",
            "warning"
          );
          return;
        }
        completeFinalSetup();
        return;
      }

      if (step < 6) {
        router.push(`/onboarding/step${step + 1}`);
      }
    };

    const completeFinalSetup = async () => {
      onboarding.showFinalCompletionModal.value = true;
      onboarding.isValidating.value = true;
      onboarding.validationStep.value = "Analyzing your business profile...";

      // Call finalize API to set last_step to 7
      const success = await onboardingApi.finalizeOnboarding();

      if (!success) {
        onboarding.showFinalCompletionModal.value = false;
        onboarding.isValidating.value = false;
        return;
      }

      // Step 2: Start crawler
      setTimeout(() => {
        onboarding.validationStep.value = "Setting up your SEO dashboard...";
        setTimeout(async () => {
          try {
            const token = localStorage.getItem("token");
            const id = localStorage.getItem("project_id");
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
          } catch (e) {
            console.warn("Crawler start failed:", e);
          }

          // Complete
          onboarding.validationStep.value = "Setup complete!";
          onboarding.isValidating.value = false;

          setTimeout(() => {
            onboarding.showFinalCompletionModal.value = false;
            router.push("/dashboard");
          }, 2000);
        }, 2000);
      }, 2000);
    };

    // Toggle integration
    const toggleIntegration = (service) => {
      onboarding.integrations[service + "Connected"] =
        !onboarding.integrations[service + "Connected"];
    };

    // Copy helpers
    const copyWebsiteId = () => {
      if (!onboarding.pluginInfo.websiteId) return;
      navigator.clipboard
        .writeText(onboarding.pluginInfo.websiteId)
        .then(() => {
          registration.showNotification(
            "Website ID copied to clipboard!",
            "success"
          );
        })
        .catch(() => {
          registration.showNotification("Failed to copy Website ID", "error");
        });
    };

    const copyStepContent = async (content) => {
      try {
        await navigator.clipboard.writeText(content);
        registration.showNotification(
          "Content copied to clipboard!",
          "success"
        );
      } catch (err) {
        registration.showNotification("Failed to copy content", "error");
      }
    };

    // Answer selection with auto-advance
    const handleAnswerSelection = (questionId, optionId) => {
      psychometric.handleAnswerSelection(questionId, optionId);
    };

    // Plugin status update handler
    const handlePluginStatusUpdate = (statusData) => {
      // Update the plugin info with the new status
      Object.assign(onboarding.pluginInfo, statusData);

      // Update localStorage
      localStorage.setItem("project_status", statusData.status);

      // Show appropriate notification
      if (statusData.status === "active") {
        registration.showNotification(
          "Plugin is active and working!",
          "success"
        );
      } else {
        registration.showNotification(
          `Plugin status: ${statusData.status}`,
          "info"
        );
      }
    };

    // Retry psychometric test handler
    const handleRetryPsychometric = async () => {
      console.log("[v0] Retrying psychometric test...");
      await psychometric.initializePsychometric(true);
    };

    // Keyword removal notification handlers
    const handleKeywordRemoved = (keywordTerm) => {
      registration.showNotification(
        `Keyword "${keywordTerm}" removed`,
        "success"
      );
    };

    const handleKeywordsCleared = (count) => {
      registration.showNotification(
        `All ${count} keyword${count > 1 ? 's' : ''} cleared`,
        "success"
      );
    };

    // Lifecycle
    onMounted(async () => {
      // Prevent back navigation during onboarding
      if (
        props.forceOnboarding ||
        onboarding.currentView.value === "onboarding"
      ) {
        // Preserve existing history.state instead of passing null
        const currentState = window.history.state || {};
        window.history.pushState(currentState, "", window.location.href);
        window.history.pushState(currentState, "", window.location.href);
      }

      const preventBackNavigation = (e) => {
        if (
          onboarding.currentView.value === "onboarding" ||
          props.forceOnboarding
        ) {
          e.preventDefault();
          e.stopPropagation();
          // Preserve existing history.state instead of passing null
          const currentState = window.history.state || {};
          window.history.pushState(currentState, "", window.location.href);
          registration.showNotification(
            "Please complete the onboarding process before continuing",
            "warning"
          );
          return false;
        }
      };

      window.addEventListener("popstate", preventBackNavigation, true);

      onBeforeUnmount(() => {
        window.removeEventListener("popstate", preventBackNavigation, true);
      });

      // Handle forceOnboarding
      if (props.forceOnboarding) {
        onboarding.loadingTitle.value = "Preparing your onboarding...";
        onboarding.loadingMessage.value = "Loading your account details";
        setTimeout(() => {
          const stateRestored = onboarding.restoreOnboardingState();
          if (!stateRestored) onboarding.prefillFromLocalStorage();
          onboarding.currentView.value = "onboarding";
        }, 800);
      }

      // Handle OAuth return
      await integrations.handleOAuthReturn(
        onboarding.integrations,
        onboarding.restoreOnboardingState,
        onboarding.currentView
      );
    });

    // Watch for step changes to pre-fill address and load psychometric questions
    watch(
      onboarding.activeStep,
      async (step) => {
        if (step === 4) {
          await nextTick();

          // Pre-fill business address from step 1 personalInfo if not already set
          if (
            !onboarding.localSEO.businessSearch ||
            !onboarding.localSEO.businessSearch.trim()
          ) {
            const fullAddress = [
              onboarding.personalInfo.streetAddress,
              onboarding.personalInfo.city,
              onboarding.personalInfo.state,
              onboarding.personalInfo.postalCode,
              onboarding.personalInfo.country,
            ]
              .filter(Boolean)
              .join(", ");

            if (fullAddress) {
              console.log(
                "[RegisterRefactored] Pre-filling businessSearch from personalInfo:",
                fullAddress
              );
              onboarding.localSEO.businessSearch = fullAddress;
            }
          } else {
            console.log(
              "[RegisterRefactored] businessSearch already set:",
              onboarding.localSEO.businessSearch
            );
          }
        }

        // Load psychometric questions when step 6 is reached
        if (step === 6) {
          await psychometric.initializePsychometric();
        }
      },
      { immediate: true }
    );

    return {
      // Registration
      ...registration,
      handleValidation,
      handleRegister,

      // Onboarding
      ...onboarding,
      nextStep,
      completeFinalSetup,
      toggleIntegration,
      copyWebsiteId,
      copyStepContent,

      // Integrations
      ...integrations,

      // Psychometric
      ...psychometric,
      handleAnswerSelection,
      handleRetryPsychometric,

      // Google Maps
      ...googleMaps,

      // Static data
      countries,
      installationData,

      // UI
      paymentStep,
      isFlipped,
      cardName,
      formattedCardNumber,
      formattedExpiry,
      personalInfoStepRef,

      // Plugin status update handler
      handlePluginStatusUpdate,

      // Keyword notification handlers
      handleKeywordRemoved,
      handleKeywordsCleared,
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

.input-field:-webkit-autofill {
  -webkit-box-shadow: 0 0 0 30px rgba(17, 24, 39, 1) inset !important;
  -webkit-text-fill-color: white !important;
}

.form-container {
  transition: all 0.5s ease-in-out;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

.progress-step {
  transition: all 0.3s ease-in-out;
}

select.text-placeholder {
  color: rgb(156, 163, 175) !important;
}

select.text-selected {
  color: white !important;
}
</style>
