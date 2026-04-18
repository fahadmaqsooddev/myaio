<template>
  <div class="h-screen flex bh-screeng-[rgb(11,11,31)]">
    <!-- Left Side - Static Branding (35%) -->
    <div class="w-[35%] p-8 text-white flex flex-col justify-between">
         <!-- SVG Background -->
      <svg 
        width="1006" 
        height="610" 
        viewBox="0 0 506 610" 
        fill="none" 
        xmlns="http://www.w3.org/2000/svg"
        class="absolute left-[-150px] top-[300px] z-0"
        style="transform: rotate(0.72deg);"
      >
        <g filter="url(#filter0_f_109_2070)">
          <path d="M-110.774 329.414C-39.0295 373.001 197.492 299.646 238.279 134.287C194.692 206.032 429.402 346.347 357.657 302.76C272.407 305.376 15.271 455.134 93.082 526.394C136.669 454.65 -171.655 801.999 -110.774 329.414Z" fill="url(#paint0_linear_109_2070)" fill-opacity="0.6"/>
        </g>
        <defs>
          <filter id="filter0_f_109_2070" x="-252.766"  width="758.164" height="716.486" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
            <feGaussianBlur stdDeviation="67" result="effect1_foregroundBlur_109_2070"/>
          </filter>
          <linearGradient id="paint0_linear_109_2070" x1="-34.4495" y1="243.564" x2="387.032" y2="100.63" gradientUnits="userSpaceOnUse">
            <stop stop-color="#289FFA"/>
            <stop offset="0.3" stop-color="#3276F1"/>
            <stop offset="0.5" stop-color="#9B00BD"/>
            <stop offset="0.9" stop-color="#EA0E96"/>
          </linearGradient>
        </defs>
      </svg>

      <!-- Logo -->
     <div class="mb-8 relative z-10">
        <div class="flex space-x-3">
          <div class="blurred-gradient"></div>
      <img src="/images/myaio-logo.png" class="w-15 h-10" alt="MyAIO Logo">
          <div>
            <h1 class="text-gray-100 text-4xl mt-1 font-semibold mb-0 urbanist-heading">MyAIO</h1>
            <span class="text-sm text-gray-400 pl-12">Your growth co-founder</span>
          </div>
        </div>
      </div>

      <!-- Main Heading -->
      <div class="text-start mb-8 px-10 ">
        <h1 class="text-4xl  mb-3 leading-tight urbanist-heading">
       
          <span
            class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent font-bold"
            >MYAIO</span
          >
          The Growth Engine
        </h1>

        <p class="text-base text-gray-300 leading-relaxed mx-auto ">
          Our SEO tools automate thousands of hours of work to deliver organic
          growth quickly. Stop wasting time and money on your SEO and transform
          your strategy in 7 days.
        </p>
      </div>
    </div>

    <!-- Right Side - Login Form (65%) -->
    <div class="w-[65%] bg-surface-base flex py-6 px-8 m-3 rounded-lg">
      <div
        class="form-container backdrop-blur-xl rounded-3xl w-full flex items-center justify-center"
      >
        <!-- Login Form -->
        <div class="w-full max-w-lg">
          <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-white mb-2">
              <span v-if="loginStep === 1">Welcome <span class="text-purple-400">Back</span></span>
              <span v-else>Enter <span class="text-purple-400">OTP</span></span>
            </h2>
            <p class="text-gray-400 text-sm">
              <span v-if="loginStep === 1">Let's pick up right where you left off</span>
              <span v-else>Please enter the OTP sent to {{ formData.email }}</span>
            </p>
          </div>

          <form @submit.prevent="handleFormSubmit" class="space-y-4">
            <!-- Step 1: Email & Password -->
            <template v-if="loginStep === 1">
              <!-- Email -->
              <div>
                <label
                  for="email"
                  class="block text-gray-300 text-sm font-medium mb-2"
                  >Email</label
                >
                <div class="relative overflow-visible">
                  <div
                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                  >
                    <svg
                      class="h-5 w-5 text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                      />
                    </svg>
                  </div>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    v-model="formData.email"
                    placeholder="Enter your email"
                    autocomplete="email"
                    class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200"
                    required
                  />
                </div>
              </div>

              <!-- Password -->
              <div>
                <label
                  for="password"
                  class="block text-gray-300 text-sm font-medium mb-2"
                  >Password</label
                >
                <div class="relative">
                  <div
                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                  >
                    <svg
                      class="h-5 w-5 text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 01-8 0v4h8z"
                      />
                    </svg>
                  </div>
                  <input
                    :type="showPassword ? 'text' : 'password'"
                    id="password"
                    name="password"
                    v-model="formData.password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    class="input-field w-full pl-10 pr-12 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200"
                    required
                  />
                  <button
                    type="button"
                    @click="togglePasswordVisibility"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-purple-400 transition-colors duration-200"
                  >
                    <svg
                      v-if="!showPassword"
                      class="h-5 w-5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                    <svg
                      v-else
                      class="h-5 w-5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"
                      />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Forgot Password -->
              <div class="flex justify-end">
                <a
                  href="/forgot-password"
                  class="text-sm text-blue-400 hover:text-blue-300 font-medium transition-colors duration-200"
                >
                  Forgot Password?
                </a>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="isLoading"
                class="btn-gradient w-full text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg hover:shadow-purple-500/25 group"
              >
                <span
                  v-if="isLoading"
                  class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-3"
                ></span>
                {{ isLoading ? "Validating..." : "Continue" }}
                <svg
                  v-if="!isLoading"
                  class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 7l5 5m0 0l-5 5m5-5H6"
                  />
                </svg>
              </button>
            </template>

            <!-- Step 2: OTP Input -->
            <template v-else>
              <!-- OTP -->
              <div>
                <label
                  for="otp"
                  class="block text-gray-300 text-sm font-medium mb-2"
                  >One-Time Password</label
                >
                <div class="relative">
                  <div
                    class="absolute inset-y-0 left-0 pl-6 -top-5 flex items-center pointer-events-none"
                  >
                    <svg
                      class="h-5 w-5 text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                      />
                    </svg>
                  </div>
                <input
  type="text"
  id="otp"
  name="otp"
  :value="otpData.otp.split('').join(' ')"
  @input="handleOtpInput"
  placeholder="* * * * * *"
  maxlength="11"
  autocomplete="one-time-code"
  class="input-field w-full pl-10 pr-4 py-3 rounded-xl mb-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 text-center text-2xl tracking-widest"
  required
/>
                </div>
              </div>

              <!-- Back Button -->
              <!-- <button
                type="button"
                @click="goBackToStep1"
                class="w-full text-blue-400 hover:text-blue-300 font-medium py-2 transition-colors duration-200 text-sm"
              >
                ← Back to email/password
              </button> -->

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="isLoading || otpData.otp.length < 6"
                class="btn-gradient w-full text-white font-semibold py-3 px-6  rounded-xl transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg hover:shadow-purple-500/25 group"
              >
                <span
                  v-if="isLoading"
                  class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-3"
                ></span>
                {{ isLoading ? "Signing in..." : "Login with OTP" }}
                <svg
                  v-if="!isLoading"
                  class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 7l5 5m0 0l-5 5m5-5H6"
                  />
                </svg>
              </button>
            </template>

            <!-- Registration Link -->
            <div class="text-center mt-6">
              <p class="text-gray-400 text-sm">
                No account yet?
                <a
                  href="/register"
                  class="text-blue-400 hover:text-blue-300 font-medium transition-colors duration-200"
                >
                  SignUp </a
                >
              </p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../../store/auth";
import { useNotificationStore } from "../../store/notification";
import axiosInstance from "../../plugins/axios";
import { handleResponse } from "../../services/responseHandler";
import { useNetworkStore } from "@/store/network";
import { checkOnboardingCompletion, isOnboardingComplete, getNextIncompleteStep } from "../../utils/onboardingUtils";

export default {
  name: "LoginForm",
  setup() {
    const router = useRouter();
    const authStore = useAuthStore();
    const notificationStore = useNotificationStore();
    const network = useNetworkStore();

    const isLoading = ref(false);
    const showPassword = ref(false);
    const loginStep = ref(1); // 1 = email/password, 2 = OTP
    const formData = ref({
      email: "",
      password: "",
    });
    const otpData = ref({
      otp: "",
      userId: null,
    });
    const GMAPS_KEY = import.meta.env.VITE_GMAPS_KEY;

    const togglePasswordVisibility = () => {
      showPassword.value = !showPassword.value;
    };

    const handleFormSubmit = async () => {
      if (loginStep.value === 1) {
        // Step 1: Validate email and password
        await handleValidation();
      } else {
        // Step 2: Login with OTP
        await handleLogin();
      }
    };

    const handleValidation = async () => {
      isLoading.value = true;
      network.clearError?.();
      network.clearSuccess?.();

      const res = await handleResponse(() =>
        axiosInstance.post('/validate', {
          email: formData.value.email,
          password: formData.value.password,
        }, { _handled: true })
      );

      if (!res.success) {
        isLoading.value = false;
        network.setError(res?.error || res?.message || "Validation failed", {
          headline: "Validation Failed",
          autoHideMs: 3000,
        });
        return;
      }

      // Store the userId from response
      otpData.value.userId = res.data.userId;  // Add this line

      // Validation successful, move to OTP step
      network.setSuccess(res.data.message || "Validation successful! Please enter OTP.", {
        headline: "OTP Sent",
        autoHideMs: 2500,
      });
      loginStep.value = 2;
      isLoading.value = false;
    };

    const handleLogin = async () => {
      console.log("=== LOGIN START - CHECKING localStorage ===");
      console.log("website_id:", localStorage.getItem("website_id"));
      console.log("project_id:", localStorage.getItem("project_id"));
      console.log("project_data:", localStorage.getItem("project_data"));
      console.log("onboarding_state:", localStorage.getItem("onboarding_state"));
      isLoading.value = true;
      network.clearError?.();
      network.clearSuccess?.();

      const res = await handleResponse(() =>
        axiosInstance.post('/login', {
          userId: otpData.value.userId,
          otp: otpData.value.otp,
        }, { _handled: true })
      );

      if (!res.success) {
        isLoading.value = false;
        network.setError(res?.error || res?.message || "Login failed", {
          headline: "Login Failed",
          autoHideMs: 3000,
        });
        return;
      }

      const d = res.data;
      console.log('Login response:', d);
      console.log('[Login] project_id from response:', d.project_id);
      console.log('[Login] project_url from response:', d.project_url);
      console.log('[Login] website_id from response:', d.website_id);
      console.log('[Login] last_step from response:', d.last_step);

      // Store project data from login response immediately if available
      if (d.project_id) {
        localStorage.setItem("project_id", d.project_id.toString());
        console.log("[Login] ✅ Stored project_id from login response:", d.project_id);
      }
      if (d.website_id) {
        localStorage.setItem("website_id", d.website_id);
        console.log("[Login] ✅ Stored website_id from login response:", d.website_id);
      }
      if (d.project_url) {
        localStorage.setItem("website_url", d.project_url);
        console.log("[Login] ✅ Stored website_url from login response:", d.project_url);
      }

      const authData = {
        user: {
          id: d.user_id,
          email: d.user_email,
          name: d.user_name,
          full_name: d.full_name,
          phone: d.phone,
          city: d.city,
          country: d.country,
          street_address: d.street_address,
          state: d.state,
          post_code: d.zip_code,
          image_url: d.Profile_Image,
          project_url: d.project_url,
          project_id: d.project_id,
          project_name: d.project_name,
          gsc_connected: d.gsc_connected,
          gbp_connected: d.gbp_connected,
          gbp_automate: d.gbp_automate,
          pin_login_status: d.pin_login_status,
          social_login_status: d.social_login_status,
          face_id_status: d.face_id_status,
          biometric_status: d.biometric_status,
          birth_date: d.birth_date,
          password_updated_at: d.password_updated_at,
          profile_id: d.profile,
          business_name: d.business_name,
          employee_identification_number: d.employee_identification_number,
          business_address: d.business_address,
          doing_business_name: d.DBN,
          local_business_name: d.LBN,
          public_business_name: d.PBN,
          psychometric_completed: d.psychometric_completed,
          last_step: d.last_step || 0,
          keywords: {
            local_keywords: d.keywords.local_keywords,
            website_keywords: d.keywords.website_keywords,
          },
          customer_business_address: d.customer_business_address,
        },
        access_token: d.access_token,
        refresh_token: d.refresh_token,
        roles: [d.user_role].filter(Boolean),
        permissions: d.user_permissions || [],
        expires_in: 86400,
      };

      // Set auth data FIRST
      authStore.setAuth(authData);

      // THEN handle business location data
      await handleBusinessLocationData(d);

      // Fetch and store project data (including website_id/UUID) if user has completed step 1
      if (authData.user.last_step >= 2) {
        await fetchAndStoreProjectData(authData.user.project_id);
      }

      console.log("[v0] Routing based on last_step:", authData.user.last_step);

      const lastStep = authData.user.last_step || 0;

      // Step mapping:
      // 0 or 1: Just registered, need to complete step 1 (onboard user)
      // 2: Completed step 1, need to complete step 2 (plugin setup)
      // 3: Completed step 2, need to complete step 3 (website keywords)
      // 4: Completed step 3, need to complete step 4 (local keywords)
      // 5: Completed step 4, need to complete step 6 (psychometric - skip step 5 integrations)
      // 6: Psychometric complete, need to click "All Set" to finalize and trigger crawler
      // 7: All complete (crawler initiated), go to dashboard

      if (lastStep >= 7) {
        // All onboarding steps complete including "All Set" clicked
        console.log("[v0] All steps complete, redirecting to dashboard");
        network.setSuccess("Welcome back!", {
          headline: "Login Successful",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/dashboard");
        }, 1500);
      } else if (lastStep === 6) {
        // Psychometric complete, but need to click "All Set" to finalize
        console.log("[v0] Psychometric complete, routing to step 6 to click All Set");
        network.setSuccess("Almost done! Click 'All Set' to complete setup", {
          headline: "Final Step",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step6");
        }, 1500);
      } else if (lastStep === 5) {
        // Completed step 4 (local keywords), need to complete step 6 (psychometric)
        console.log("[v0] Routing to psychometric step (step 6)");
        network.setSuccess("Please complete the psychometric assessment", {
          headline: "Almost Done!",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step6");
        }, 1500);
      } else if (lastStep === 4) {
        // Completed step 3 (website keywords), need to complete step 4 (local keywords)
        console.log("[v0] Routing to local keywords (step 4)");
        network.setSuccess("Please add local keywords", {
          headline: "Continue Setup",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step4");
        }, 1500);
      } else if (lastStep === 3) {
        // Completed step 2 (plugin), need to complete step 3 (website keywords)
        console.log("[v0] Routing to website keywords (step 3)");
        network.setSuccess("Please add website keywords", {
          headline: "Continue Setup",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step3");
        }, 1500);
      } else if (lastStep === 2) {
        // Completed step 1 (onboard), need to complete step 2 (plugin activation)
        console.log("[v0] Routing to plugin activation (step 2)");
        network.setSuccess("Please activate your plugin", {
          headline: "Continue Setup",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step2");
        }, 1500);
      } else {
        // lastStep === 0 or 1: Just registered, need to complete step 1 (onboard user)
        console.log("[v0] Routing to onboard user (step 1)");
        network.setSuccess("Please complete your profile", {
          headline: "Welcome!",
          autoHideMs: 1500,
        });
        setTimeout(() => {
          router.replace("/onboarding/step1");
        }, 1500);
      }
      
      isLoading.value = false;
    };

    const formattedOtp = computed({
      get() {
        return otpData.value.otp.replace(/(.{1})/g, '$1 ').trim();
      },
      set(value) {
        otpData.value.otp = value.replace(/\s/g, '');
      }
    });

    const handleOtpInput = (event) => {
      // Remove all non-numeric characters and spaces
      let value = event.target.value.replace(/[^\d]/g, '');
      // Limit to 6 digits
      value = value.slice(0, 6);
      // Update the model
      otpData.value.otp = value;
      // Format with spaces for display
      event.target.value = value.split('').join(' ');
    };

    // // Lightweight loader for Google Maps Places
    // async function loadGoogleMaps(key) {
    //   if (window.google?.maps?.places) return window.google;
    //   if (!key) return null;
    //   if (!window._gmapsPromise) {
    //     window._gmapsPromise = new Promise((resolve, reject) => {
    //       const s = document.createElement("script");
    //       s.src = `https://maps.googleapis.com/maps/api/js?key=${key}&libraries=places`;
    //       s.async = true;
    //       s.onerror = reject;
    //       s.onload = () => resolve(window.google);
    //       document.head.appendChild(s);
    //     });
    //   }
    //   return window._gmapsPromise;
    // }
     // Lightweight loader for Google Maps Places
    async function loadGoogleMaps(key) {
      if (window.google?.maps?.places) return window.google;
      if (!key) return null;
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

    // Resolve a short query (e.g., "myaio") into a formatted address via Places
    async function resolveAddressFromQuery(query, gmapsKey) {
      try {
        if (!query || !gmapsKey) return null;
        const google = await loadGoogleMaps(gmapsKey);
        if (!google?.maps?.places) return null;

        const acService = new google.maps.places.AutocompleteService();
        const predictions = await new Promise((resolve) => {
          acService.getPlacePredictions({ input: query }, (preds) =>
            resolve(preds || [])
          );
        });
        if (!predictions.length) return null;

        const placeId = predictions[0].place_id;
        const container = document.createElement("div");
        const placesService = new google.maps.places.PlacesService(container);
        const place = await new Promise((resolve) => {
          placesService.getDetails(
            {
              placeId,
              fields: ["place_id", "formatted_address", "name", "geometry"],
            },
            (res, status) =>
              resolve(
                status === google.maps.places.PlacesServiceStatus.OK
                  ? res
                  : null
              )
          );
        });
        if (!place?.formatted_address) return null;

        return {
          resolved_business_address: place.formatted_address,
          business_search_text: query,
          business_name: place.name || query,
          business_location: {
            place_id: place.place_id,
            formatted_address: place.formatted_address,
            coordinates: {
              latitude: place.geometry?.location?.lat?.(),
              longitude: place.geometry?.location?.lng?.(),
            },
          },
          timestamp: new Date().toISOString(),
          source: "login_places_autocomplete",
        };
      } catch (e) {
        console.warn("resolveAddressFromQuery failed:", e);
        return null;
      }
    }

    const handleBusinessLocationData = async (loginData) => {
      try {
        // Prefer previously stored canonical key via store
        if (authStore.loadBusinessLocation?.()) return;

        const raw = loginData?.business_address;
        const name = loginData?.business_name;

        if (raw && typeof raw === "string") {
          const looksShort = !raw.includes(",") || raw.trim().length < 15;

          if (looksShort) {
            // Try client-side Google Places first
            const resolved = await resolveAddressFromQuery(
              raw.trim(),
              GMAPS_KEY
            );
            if (resolved) {
              authStore.setBusinessLocation?.(resolved);
              return;
            }
          }

          // Single backend resolve attempt (consistent with register)
          try {
            const payload = {
              user_id: authStore?.user?.id || loginData?.user_id,
              business_search: raw.trim(),
            };
            const resp = await axiosInstance.post(
              "/add-business-search",
              payload
            );
            const r = resp?.data;
            if (r) {
              const enriched = {
                ...r,
                business_search_text: raw.trim(),
                resolved_business_address:
                  r.resolved_business_address ||
                  r.business_location?.formatted_address ||
                  raw,
                business_name: r.business_name || name || raw,
                timestamp: r.timestamp || new Date().toISOString(),
                source: "login_backend_resolve",
              };
              authStore.setBusinessLocation?.(enriched);
              if (authStore.user && enriched.resolved_business_address) {
                authStore.updateUserBusinessAddress(
                  enriched.resolved_business_address
                );
              }
              return;
            }
          } catch (e) {
            // continue to basic fallback
          }

          const basicLocation = {
            resolved_business_address: raw,
            business_search_text: raw,
            business_name: name || raw,
            timestamp: new Date().toISOString(),
            source: "login_basic",
          };
          authStore.setBusinessLocation?.(basicLocation);
          return;
        }
      } catch (error) {
        console.warn("Failed to handle business location data:", error);
      }
    };

    // Fetch project data to get website_id (UUID) after login
    const fetchAndStoreProjectData = async (projectId) => {
      try {
        if (!projectId) {
          console.warn("[Login] No project_id available to fetch project data");
          return;
        }

        console.log("[Login] Fetching project data for project_id:", projectId);

        // Try fetching project configuration first (more likely to have website_id)
        try {
          const configResponse = await axiosInstance.get(`/api/projects/${projectId}/configuration`);
          console.log("[Login] Project configuration response:", configResponse.data);

          if (configResponse.data) {
            const config = configResponse.data.data || configResponse.data;
            if (config.website_id) {
              localStorage.setItem("website_id", config.website_id);
              console.log("[Login] ✅ Stored website_id from config:", config.website_id);
            }
            if (config.url || config.domain) {
              localStorage.setItem("website_url", config.url || config.domain);
            }
            if (config.status) {
              localStorage.setItem("project_status", config.status);
            }
            localStorage.setItem("project_data", JSON.stringify(config));
            return; // Success, exit early
          }
        } catch (configError) {
          console.log("[Login] Config endpoint failed, trying active projects:", configError.message);
        }

        // Fallback: Try to fetch active projects
        const response = await axiosInstance.get('/api/projects/active');
        console.log("[Login] Active projects response:", response.data);

        // Handle different response formats
        let projectsData = [];
        if (response.data) {
          if (response.data.data && Array.isArray(response.data.data)) {
            projectsData = response.data.data;
          } else if (Array.isArray(response.data)) {
            projectsData = response.data;
          } else if (response.data.projects && Array.isArray(response.data.projects)) {
            projectsData = response.data.projects;
          } else if (typeof response.data === 'object' && response.data.id) {
            projectsData = [response.data];
          }
        }

        if (projectsData.length > 0) {
          const project = projectsData.find(p => p.id === projectId || p.id === parseInt(projectId)) || projectsData[0];

          if (project) {
            console.log("[Login] Found project:", project);

            if (project.website_id) {
              localStorage.setItem("website_id", project.website_id);
              console.log("[Login] ✅ Stored website_id:", project.website_id);
            }
            localStorage.setItem("project_id", project.id.toString());
            if (project.status) {
              localStorage.setItem("project_status", project.status);
            }
            const websiteUrl = project.url || project.domain || project.website_url;
            if (websiteUrl) {
              localStorage.setItem("website_url", websiteUrl);
            }
            localStorage.setItem("project_data", JSON.stringify(project));
          }
        } else {
          console.warn("[Login] No projects found");
        }
      } catch (error) {
        console.error("[Login] Failed to fetch project data:", error);
      }
    };

    return {
      formData,
      otpData,
      isLoading,
      showPassword,
      loginStep,
      togglePasswordVisibility,
      handleFormSubmit,
      handleBusinessLocationData,
      fetchAndStoreProjectData,
      handleOtpInput,
      checkOnboardingCompletion,
    };
  },
};
</script>

<style scoped>
/* Input field styles matching register page */
.input-field {
  background: rgba(17, 24, 39, 0.8) !important;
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

.input-field:-webkit-autofill,
.input-field:-webkit-autofill:hover,
.input-field:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0 30px rgba(17, 24, 39, 1) inset !important;
  -webkit-text-fill-color: white !important;
}

/* Smooth transitions */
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

/* Hover effects */
.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}

button:hover:not(:disabled) {
  transform: translateY(-1px);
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
</style>
