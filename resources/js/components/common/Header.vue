<template>
  <!-- Fixed Header Content (beside logo) -->
  <div
    id="HEADER_MAIN"
    class="top-0 left-[273px] right-0 z-100 flex items-center justify-end bg-main-color p-3 transition duration-200"
  >
    <!-- Header Buttons -->
    <div class="flex items-center">
      <!-- Feedback Button -->
      <div class="relative" ref="feedbackButtonRef">
        <button
          @click="showFeedbackModal = !showFeedbackModal"
          class="relative flex items-center gap-2 mr-4 px-4 py-2 rounded-full transition-all duration-200 group
                 before:absolute before:inset-0 before:rounded-full before:p-[1px]
                 before:bg-gradient-to-r before:from-[rgba(40,159,250,0.75)] before:via-[rgba(50,118,241,0.75)] before:via-[rgba(155,0,189,0.75)] before:to-[rgba(234,14,150,0.75)]
                 before:-z-10
                 bg-[rgba(17,24,39,0.8)] hover:bg-[rgba(30,41,59,0.9)]"
        >
          <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19.2488 10.5417C19.2488 14.8449 15.7603 18.3333 11.4571 18.3333C10.47 18.3333 9.52587 18.1498 8.65682 17.815C8.49793 17.7538 8.41849 17.7232 8.35531 17.7086C8.29317 17.6943 8.24819 17.6883 8.18447 17.6859C8.11968 17.6834 8.0486 17.6907 7.90644 17.7054L3.21217 18.1907C2.76462 18.2369 2.54084 18.2601 2.40884 18.1795C2.29386 18.1094 2.21555 17.9923 2.19471 17.8592C2.17077 17.7064 2.27771 17.5085 2.49158 17.1127L3.99093 14.3374C4.11441 14.1089 4.17615 13.9946 4.20411 13.8847C4.23173 13.7762 4.2384 13.6979 4.22957 13.5863C4.22062 13.4733 4.17103 13.3262 4.07185 13.0319C3.80829 12.25 3.66543 11.4125 3.66543 10.5417C3.66543 6.23845 7.15388 2.75 11.4571 2.75C15.7603 2.75 19.2488 6.23845 19.2488 10.5417Z" stroke="#EDEDED" stroke-width="1.83333" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="text-sm font-medium text-white transition-colors">
            Feedback
          </span>
        </button>
        <!-- Feedback Dropdown (Below Button) -->
        <transition
          enter-active-class="transition ease-out duration-200"
          enter-from-class="opacity-0 transform scale-95 -translate-y-2"
          enter-to-class="opacity-100 transform scale-100 translate-y-0"
          leave-active-class="transition ease-in duration-150"
          leave-from-class="opacity-100 transform scale-100 translate-y-0"
          leave-to-class="opacity-0 transform scale-95 -translate-y-2"
        >
          <div
            v-if="showFeedbackModal"
            class="absolute right-0 top-full mt-2 w-80 bg-[#2A2D3A] rounded-xl shadow-2xl z-50 "
            @click.stop
          >
            <!-- Modal Content -->
            <div class="p-3">
              <!-- Textarea -->
              <textarea
                v-model="feedbackText"
                placeholder="Type your feedback here..."
                class="w-full h-32 bg-[#1E2029] text-gray-200 placeholder-gray-500 rounded-lg p-3 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all text-sm"
              ></textarea>
              <!-- Character Count -->
              <!-- <p class="text-xs text-gray-400 mt-2">
                Maximum 300 characters ({{ feedbackText.length }}/300)
              </p> -->
              <!-- Footer -->
                   <div v-if="attachedFile.length" class="mt-3 space-y-2 max-h-32 overflow-y-auto w-full scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">
                <div
                  v-for="(file, index) in attachedFile"
                  :key="index"
                  class="p-2 bg-[#1E2029] rounded-lg flex items-center justify-between"
                >
                  <div class="flex items-center gap-2 flex-1 min-w-0">
                    <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="text-xs text-gray-300 truncate">{{ file.name }}</span>
                  </div>
                  <button
                    @click="removeFile(index)"
                    class="text-red-400 hover:text-red-300 transition-colors ml-2 flex-shrink-0"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>
              <div class="flex items-center justify-between mt-4">
                <!-- Attach Media Button -->
                <button
                  @click="triggerFileInput"
                  class="flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors text-sm"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                  </svg>
                  <span class="text-sm">Attach media</span>
                </button>
                <!-- Hidden File Input -->
                <input
                  ref="fileInput"
                  type="file"
                  accept="image/*"
                  multiple
                  @change="handleFileUpload"
                  class="hidden"
                />
                <!-- Submit Button -->
                <button
                  @click="submitFeedback"
                  :disabled="!feedbackText.trim() || isSubmitting"
                  class="py-2 bg-blue-500 hover:bg-blue-600 disabled:bg-gray-600 disabled:cursor-not-allowed text-white rounded-lg font-medium transition-all duration-200 text-sm"
                  :class="isSubmitting ? 'px-3': 'px-5'"
                >
                  {{ isSubmitting ? 'Submitting...' : 'Submit' }}
                </button>
              </div>
              <!-- Attached File Preview -->
            </div>
          </div>
        </transition>
      </div>
      <!-- User Menu with Dropdown -->
      <div class="flex items-center relative" ref="menuRef">
        <!-- Trigger -->
        <div
          class="flex space-x-2 items-center cursor-pointer"
          @click="showDropdown = !showDropdown"
        >
          <input type="hidden" name="logedInUserEmail" :value="userData.email" />
          <input type="hidden" name="logedInUserFullName" :value="userData.full_name" />
          <svg
            aria-hidden="true"
            focusable="false"
            data-prefix="fal"
            data-icon="user"
            width="1em"
            height="1em"
            class="svg-inline--fa fa-user text-white"
            role="img"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 448 512"
          >
            <path
              fill="currentColor"
              d="M320 128a96 96 0 1 0 -192 0 96 96 0 1 0 192 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM32 480l384 0c-1.2-79.7-66.2-144-146.3-144l-91.4 0c-80 0-145 64.3-146.3 144zM0 482.3C0 383.8 79.8 304 178.3 304l91.4 0C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7L29.7 512C13.3 512 0 498.7 0 482.3z"
            ></path>
          </svg>
          <span class="text-xs text-gray-200">
            {{ userData.full_name || userData.email || 'User' }}
          </span>
          <svg
            viewBox="0 0 1024 1024"
            focusable="false"
            data-icon="caret-down"
            width="1em"
            height="1em"
            fill="currentColor"
            class="text-white"
            aria-hidden="true"
          >
            <path
              d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
            ></path>
          </svg>
        </div>
        <!-- Dropdown -->
        <transition
          enter-active-class="transition ease-out duration-200"
          enter-from-class="opacity-0 transform scale-95 -translate-y-2"
          enter-to-class="opacity-100 transform scale-100 translate-y-0"
          leave-active-class="transition ease-in duration-150"
          leave-from-class="opacity-100 transform scale-100 translate-y-0"
          leave-to-class="opacity-0 transform scale-95 -translate-y-2"
        >
          <div
            v-if="showDropdown"
            class="absolute right-0 top-6 w-60 bg-gray-800 rounded-lg shadow-xl ring-1 ring-gray-700/50 backdrop-blur-sm z-20 border border-gray-700"
          >
            <!-- user info header -->
            <div class="p-3 border-b border-gray-700 bg-gradient-to-br from-gray-800 to-gray-900 rounded-t-lg">
              <div class="flex items-center gap-2.5">
                <div
                  class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm"
                >
                  <span class="text-white font-semibold text-xs">
                    {{ (userData.full_name || userData.email || '?').charAt(0).toUpperCase() }}
                  </span>
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="text-sm font-semibold text-white truncate leading-tight">
                    {{ userData.full_name || '—' }}
                  </h3>
                  <p class="text-xs text-gray-300 truncate leading-tight mt-0.5">
                    {{ userData.email || '—' }}
                  </p>
                </div>
              </div>
            </div>
            <!-- Menu Items -->
            <div class="p-1">
              <button
                @click="
                  showProfileModal = true;
                  activeProfileTab = 'profile';
                  showDropdown = false;
                "
                class="w-full flex items-center px-3 py-2 text-sm text-gray-200 hover:bg-gray-700 rounded-md transition-colors duration-150 group"
              >
                <div
                  class="w-5 h-5 bg-gray-700 rounded-md flex items-center justify-center mr-2.5 group-hover:bg-purple-600 transition-colors duration-150"
                >
                  <svg
                    aria-hidden="true"
                    focusable="false"
                    data-prefix="fal"
                    data-icon="gear"
                    class="svg-inline--fa fa-gear w-3 h-3 text-gray-300 group-hover:text-white transition-colors duration-150"
                    role="img"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 512 512"
                  >
                    <path
                      fill="currentColor"
                      d="M223.3 37.8c.4-1.5 1.3-2.8 2.4-3.8c9.9-1.3 20-2 30.3-2s20.4 .7 30.3 2c1.1 1 1.9 2.3 2.4 3.8l13.7 47.7c3.5 12.1 12.2 21.1 22.5 26.1c7.6 3.6 14.8 7.8 21.7 12.5c9.4 6.5 21.7 9.5 33.9 6.5l48.2-12c1.5-.4 3-.3 4.4 .2c5.4 6.9 10.4 14.2 14.9 21.8l4.3 7.4c4.2 7.5 7.9 15.3 11.2 23.3c-.3 1.5-1 2.9-2.1 4L426.8 211c-8.7 9-12.2 21.1-11.3 32.5c.3 4.1 .5 8.3 .5 12.5s-.2 8.4-.5 12.5c-.9 11.4 2.6 23.5 11.3 32.5l34.5 35.7c1.1 1.1 1.8 2.5 2.1 4c-3.3 8-7 15.8-11.2 23.4l-4.2 7.3c-4.6 7.6-9.6 14.8-14.9 21.8c-1.4 .5-2.9 .5-4.4 .2l-48.2-12c-12.2-3-24.4 0-33.9 6.5c-6.9 4.7-14.1 8.9-21.7 12.5c-10.3 4.9-19.1 14-22.5 26.1l-13.7 47.7c-.4 1.5-1.3 2.8-2.4 3.8c-9.9 1.3-20 2-30.3 2s-20.4-.7-30.3-2c-1.1-1-1.9-2.3-2.4-3.8l-13.7-47.7c-3.5-12.1-12.2-21.1-22.5-26.1c-7.6-3.6-14.8-7.8-21.7-12.5c-9.4-6.5-21.7-9.5-33.9-6.5l-48.2 12c-1.5 .4-3 .3-4.4-.2c-5.4-7-10.4-14.2-15-21.8l-4.2-7.3c-4.2-7.5-7.9-15.3-11.2-23.4c.3-1.5 1-2.9 2.1-4L85.2 301c8.7-9 12.2-21.1 11.3-32.5c-.3-4.1-.5-8.3-.5-12.5s.2-8.4 .5-12.5c.9-11.4-2.6-23.5-11.3-32.5L50.7 175.2c-1.1-1.1-1.8-2.5-2.1-4c3.3-8 7-15.8 11.2-23.4l4.2-7.3c4.6-7.6 9.6-14.8 15-21.8c1.4-.5 2.9-.5 4.4-.2l48.2 12c12.2 3 24.4 0 33.9-6.5c6.9-4.7 14.1-8.9 21.7-12.5c10.3-4.9 19.1-14 22.5-26.1l13.7-47.7z"
                    ></path>
                  </svg>
                </div>
                <span class="font-medium">Settings</span>
              </button>
              <div class="border-t border-gray-700 my-1"></div>
              <button
                @click="logout()"
                class="w-full flex items-center px-3 py-2 text-sm text-gray-200 hover:bg-red-900/20 rounded-md transition-colors duration-150 group"
              >
                <div
                  class="w-5 h-5 bg-gray-700 rounded-md flex items-center justify-center mr-2.5 group-hover:bg-red-600 transition-colors duration-150"
                >
                  <svg
                    aria-hidden="true"
                    focusable="false"
                    data-prefix="fal"
                    data-icon="arrow-right-from-bracket"
                    class="svg-inline--fa fa-arrow-right-from-bracket w-3 h-3 text-gray-300 group-hover:text-white transition-colors duration-150"
                    role="img"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 512 512"
                  >
                    <path
                      fill="currentColor"
                      d="M507.3 267.3c6.2-6.2 6.2-16.4 0-22.6l-128-128c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6L457.4 240 176 240c-8.8 0-16 7.2-16 16s7.2 16 16 16l281.4 0L356.7 372.7c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0l128-128zM176 64c8.8 0 16-7.2 16-16s-7.2-16-16-16L80 32C35.8 32 0 67.8 0 112L0 400c0 44.2 35.8 80 80 80l96 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0c-26.5 0-48-21.5-48-48l0-288c0-26.5 21.5-48 48-48l96 0z"
                    ></path>
                  </svg>
                </div>
                <span class="font-medium text-red-400 group-hover:text-red-300">Log Out</span>
              </button>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </div>
  <ProfileSettingsModal
    v-model="showProfileModal"
    :active-tab="activeProfileTab"
    @update:active-tab="activeProfileTab = $event"
  />
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from "vue";
import { useRouter } from "vue-router";
import ProfileSettingsModal from "./ProfileSettingsModal.vue";
import { useAuthStore } from "@/store/auth";
import { useSeoStore } from "@/store/seoIssues";
import { useGSCStore } from "@/store/useGSCStore";
import { useGSCKeywordsStore } from "@/store/useGSCKeywordsStore";
import { useGSCPagesStore } from "@/store/useGSCPagesStore";
import { useNetworkStore } from "@/store/network";
import { handleResponse } from "@/services/responseHandler";
import apiService from "@/services/apiService";
import { useCrawlerNotificationStore } from "../../store/useCrawlerNotificationStore";
const router = useRouter();
const showDropdown = ref(false);
const menuRef = ref(null);
const feedbackButtonRef = ref(null);
const showProfileModal = ref(false);
const activeProfileTab = ref("profile");
// Feedback Modal State
const showFeedbackModal = ref(false);
const feedbackText = ref("");
const attachedFile = ref([]);
const fileInput = ref(null);
const isSubmitting = ref(false);
const authStore = useAuthStore();
const network = useNetworkStore();
const seoStore = useSeoStore();
const crawlerNotificationStore = useCrawlerNotificationStore();
const gscStore = useGSCStore();
const gscKeywordsStore = useGSCKeywordsStore();
const gscPagesStore = useGSCPagesStore();
const userData = computed(() => authStore.user || {});
function handleClickOutside(e) {
  if (menuRef.value && !menuRef.value.contains(e.target)) {
    showDropdown.value = false;
  }
  if (feedbackButtonRef.value && !feedbackButtonRef.value.contains(e.target)) {
    showFeedbackModal.value = false;
  }
}
// Feedback Modal Functions
function triggerFileInput() {
  fileInput.value?.click();
}
function handleFileUpload(event) {
  const files = Array.from(event.target.files);
  files.forEach((file) => {
    if (file.size > 10 * 1024 * 1024) { // 10MB limit
      network.setError("File size must be less than 10MB", {
        headline: "File too large",
        autoHideMs: 3000,
      });
    } else {
      attachedFile.value.push(file);
    }
  });
  // Clear input to allow re-upload of same files if needed
  event.target.value = "";
}
function removeFile(index) {
  attachedFile.value.splice(index, 1);
}

async function submitFeedback() {
  if (!feedbackText.value.trim() && attachedFile.value.length === 0) {
    network.setError("Please add feedback or attach at least one file.", {
      headline: "Validation Error",
      autoHideMs: 3000,
    });
    return;
  }

  isSubmitting.value = true;

  try {
    const token = localStorage.getItem('token');
    const formData = new FormData();
    formData.append("description", feedbackText.value);
    formData.append("user_id", userData.value.id);
    formData.append("user_email", userData.value.email);

    // Append multiple files if any
    attachedFile.value.forEach((file) => {
      formData.append("images[]", file); // Must match Laravel 'images.*' validation
    });

    // Call the API
   const response = await fetch("/api/save-feedback", {
      method: "POST",
      headers: {
        "Authorization": `Bearer ${token}`
      },
      body: formData,
    });

    const data = await response.json();
    if(data.status == "ok"){
      network.setSuccess("Thank you for your feedback!", {
        headline: "Feedback submitted successfully",
        autoHideMs: 3000,
      });
      // Reset feedback modal
      showFeedbackModal.value = false;
      feedbackText.value = "";
      attachedFile.value = [];
      if (fileInput.value) fileInput.value.value = "";
    }else{
      network.setError(
        error.response?.data?.message || "Failed to submit feedback. Please try again.",
        { headline: "Submission failed", autoHideMs: 3000 }
      );
    }
  } catch (error) {
    console.error("Error submitting feedback:", error);
    network.setError(
      error.response?.data?.message || "Failed to submit feedback. Please try again.",
      { headline: "Submission failed", autoHideMs: 3000 }
    );
  } finally {
    isSubmitting.value = false;
  }
}
onMounted(() => document.addEventListener("click", handleClickOutside));
onUnmounted(() => document.removeEventListener("click", handleClickOutside));
function clearGscCaches() {
  localStorage.removeItem("gscOverviewData");
  localStorage.removeItem("gscKeywordsData");
  localStorage.removeItem("gscPagesData");
  ["gscMetrics", "gscRanking", "gscOrganicTrafficDist"].forEach((k) =>
    localStorage.removeItem(k)
  );
  gscStore.$reset?.();
  gscKeywordsStore.$reset?.();
  gscPagesStore.$reset?.();
}
async function logout() {
  const res = await handleResponse(apiService.logout(), {
    errorMsg:
      "We couldn't reach the server to end your session, but you've been signed out on this device.",
    banner: true,
  });
  clearGscCaches();
  authStore.clearAuth();
  seoStore.$reset?.();
  crawlerNotificationStore.reset();
  network.setSuccess("You've been signed out.", {
    headline: "Signed out safely :wave:",
    autoHideMs: 2200,
    code: 200,
  });
  await router.push("/login");
  showDropdown.value = false;
}
</script>

<style scoped>
a:hover { 
  background-color: rgba(127, 78, 173, 0.17); 
}
</style>