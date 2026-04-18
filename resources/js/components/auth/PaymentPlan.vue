<template>
  <div class="min-h-screen overflow-hidden bg-[#0f0f1e]">
    <div class="max-w-6xl mx-auto rounded-lg pt-6">
      <div class="grid grid-cols-12 gap-8">
        <!-- Left Sidebar -->
        <div class="col-span-3 space-y-8 bg-[#16162A] p-6 rounded-xl">
          <!-- Step 1 -->
          <div>
            <div class="flex items-center gap-3 mb-2">
              <div
                :class="[
                  'w-1 h-12 rounded',
                  currentStep >= 1 ? 'bg-green-500' : 'bg-white',
                ]"
              ></div>
              <div>
                <div
                  :class="[
                    'text-sm',
                    currentStep >= 1 ? 'text-green-400' : 'text-gray-400',
                  ]"
                >
                  Step 1
                </div>
                <div class="text-white font-medium">Select Payment Plan</div>
              </div>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="ml-3">
            <div class="flex items-center gap-3 mb-2">
              <div
                :class="[
                  'w-1 h-12 rounded',
                  currentStep >= 2 ? 'bg-green-500' : 'bg-gray-700',
                ]"
              ></div>
              <div>
                <div
                  :class="[
                    'text-sm mb-1',
                    currentStep >= 2 ? 'text-green-400' : 'text-gray-500',
                  ]"
                >
                  Step 2
                </div>
                <div
                  :class="[
                    currentStep >= 2
                      ? 'text-white font-medium'
                      : 'text-gray-600',
                  ]"
                >
                  Billing Information
                </div>
              </div>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="ml-3">
            <div class="flex items-center gap-3 mb-2">
              <div
                :class="[
                  'w-1 h-12 rounded',
                  currentStep >= 3 ? 'bg-white' : 'bg-gray-700',
                ]"
              ></div>
              <div>
                <div
                  :class="[
                    'text-sm mb-1',
                    currentStep >= 3 ? 'text-gray-400' : 'text-gray-500',
                  ]"
                >
                  Step 3
                </div>
                <div
                  :class="[
                    currentStep >= 3
                      ? 'text-white font-medium'
                      : 'text-gray-600',
                  ]"
                >
                  Checkout
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <div class="col-span-9">
          <!-- Step 1: Payment Plan Selection -->
          <div v-if="currentStep === 1">
            <!-- Header -->
            <div class="flex items-start justify-between mb-8">
              <div>
                <h1 class="text-white text-3xl font-semibold mb-2">
                  {{ headerTitle }}
                </h1>
                <p class="text-gray-400">{{ headerSubtitle }}</p>
              </div>
              <div class="flex gap-2">
                <button
                  v-for="period in ['Monthly', 'Quarterly', 'Yearly']"
                  :key="period"
                  @click="selectedPeriod = period"
                  :class="[
                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                    selectedPeriod === period
                      ? 'bg-white/10 text-white'
                      : 'text-gray-400 hover:text-white',
                  ]"
                >
                  {{ period }}
                </button>
              </div>
            </div>

            <!-- Rush & Rank Mode: Show Single $950 Plan -->
            <div
              v-if="props.mode === 'rush_rank' && displayPlans.length > 0"
            >
              <div
                v-for="plan in displayPlans"
                :key="plan.id"
                class="relative bg-gradient-to-br from-blue-900/20 via-purple-900/20 to-pink-900/20 rounded-2xl p-8 backdrop-blur-sm border border-purple-500/30"
              >
                <!-- Features List -->
                <div class="mb-8">
                  <ul class="space-y-3 text-gray-300 text-sm">
                    <li
                      v-for="feature in plan.plan_detail?.features || []"
                      :key="feature"
                      class="flex items-start gap-3"
                    >
                      <svg
                        class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"
                        />
                      </svg>
                      <span>{{ feature }}</span>
                    </li>
                  </ul>
                </div>

                <!-- Subscription Badge -->
                <div class="mb-6">
                  <div class="text-gray-400 text-sm mb-1">Subscription</div>
                  <div class="text-white text-xl font-medium">
                    {{ plan.name }}
                  </div>
                </div>

                <!-- Price and CTA -->
                <div class="flex items-end justify-between">
                  <div class="flex items-baseline">
                    <span class="text-white text-6xl font-bold">
                      ${{ getDynamicPlanPrice(plan) }}
                    </span>
                    <span class="text-gray-400 text-xl ml-2">/ {{ selectedPeriod }}</span>
                  </div>

                  <button
                    @click="selectDynamicPlan(plan)"
                    class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-8 py-3 rounded-lg font-medium transition-all transform hover:scale-105 flex items-center gap-2"
                  >
                    Select & Continue
                    <svg
                      class="w-5 h-5"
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
                </div>
              </div>
            </div>

            <!-- Premium Mode: Show $450 and $650 Plans -->
            <div v-else-if="props.mode === 'premium' && displayPlans.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div
                v-for="plan in displayPlans"
                :key="plan.id"
                @click="selectDynamicPlan(plan)"
                :class="[
                  'rounded-2xl p-8 flex flex-col transition-all duration-300 cursor-pointer border',
                  Number(props.selectedPlan) === Number(plan.id)
                    ? 'bg-gradient-to-br from-blue-900/40 via-purple-900/40 to-pink-900/40 border-purple-500 shadow-lg scale-[1.02]'
                    : 'bg-[#1a1a2e] border-gray-800 opacity-70 hover:opacity-100 hover:scale-[1.01]',
                ]"
              >
                <!-- Plan Title -->
                <div class="text-white text-2xl font-semibold mb-3">
                  {{ plan.name }}
                </div>

                <!-- Duration -->
                <p class="text-gray-400 text-sm mb-8">
                  {{ plan.plan_detail?.duration || "No duration info" }}
                </p>

                <!-- Features -->
                <ul class="space-y-4 text-gray-300 text-sm mb-auto">
                  <li
                    v-for="feature in plan.plan_detail?.features || []"
                    :key="feature"
                    class="flex items-start gap-3"
                  >
                    <svg
                      class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"
                      ></path>
                    </svg>
                    <span>{{ feature }}</span>
                  </li>
                </ul>

                <!-- Price & Action -->
                <div class="mt-12 pt-6 border-t border-gray-800">
                  <div class="flex items-baseline mb-6">
                    <span class="text-white text-5xl font-bold">
                      ${{ getDynamicPlanPrice(plan) }}
                    </span>
                    <span class="text-gray-400 text-lg ml-2">/ {{ selectedPeriod }}</span>
                  </div>

                  <button
                    @click.stop="selectDynamicPlan(plan)"
                    :class="[
                      'w-full py-3 rounded-lg font-medium transition-all',
                      Number(props.selectedPlan) === Number(plan.id)
                        ? 'bg-gradient-to-r from-blue-500 to-purple-500 text-white shadow-md'
                        : 'bg-white/10 text-gray-300 hover:bg-white/20',
                    ]"
                  >
                    {{
                      Number(props.selectedPlan) === Number(plan.id)
                        ? "Selected"
                        : "Select & Continue"
                    }}
                  </button>
                </div>
              </div>
            </div>

            <!-- Loading/Empty State -->
            <div v-else class="text-center py-12">
              <div v-if="loadingPlans" class="text-gray-400">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-white mb-4"></div>
                <p>Loading plans...</p>
              </div>
              <div v-else class="text-gray-400">
                <p class="text-lg">No plans available for this selection.</p>
                <p class="text-sm mt-2">Please contact support if this issue persists.</p>
              </div>
            </div>
          </div>

          <!-- Step 2: Billing Information -->
          <div v-if="currentStep === 2">
            <div class="mb-8">
              <h1 class="text-white text-3xl font-semibold mb-2">
                Billing Information
              </h1>
              <p class="text-gray-400">
                Enter your payment details to complete the setup
              </p>
            </div>

            <div class="bg-[#131327] rounded-xl p-8">
              <div class="space-y-5">
                <!-- Full Name & Business Name Row -->
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">Full Name</label>
                    <input
                      :value="props.billingInfo.fullName"
                      @input="updateBillingField('fullName', $event.target.value)"
                      type="text"
                      placeholder="Enter your full name"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">Business Name</label>
                    <input
                      :value="props.billingInfo.businessName"
                      @input="updateBillingField('businessName', $event.target.value)"
                      type="text"
                      placeholder="Enter business name"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                </div>

                <!-- Secure Card Fields (Collect.js) -->
                <div class="mt-6">
                  <h3 class="text-white text-lg font-semibold mb-4">
                    Card Details
                  </h3>

                  <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                      <label class="block text-gray-300 text-sm mb-2">Card Number</label>
                      <div id="demoCcnumber" class="aio-input"></div>
                    </div>
                    <div>
                      <label class="block text-gray-300 text-sm mb-2">Expiry</label>
                      <div id="demoCcexp" class="aio-input"></div>
                    </div>
                  </div>

                  <div class="mt-4">
                    <label class="block text-gray-300 text-sm mb-2">CVV</label>
                    <div id="demoCvv" class="aio-input"></div>
                  </div>
                </div>

                <!-- Address -->
                <div>
                  <label class="block text-gray-300 text-sm mb-2">Address</label>
                  <input
                    :value="props.billingInfo.address"
                    @input="updateBillingField('address', $event.target.value)"
                    type="text"
                    placeholder="Enter your complete address"
                    class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>

                <!-- Street & City Row -->
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">Street</label>
                    <input
                      :value="props.billingInfo.street"
                      @input="updateBillingField('street', $event.target.value)"
                      type="text"
                      placeholder="Street"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">City</label>
                    <input
                      :value="props.billingInfo.city"
                      @input="updateBillingField('city', $event.target.value)"
                      type="text"
                      placeholder="City"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                </div>

                <!-- Postal Code, State & Country Row -->
                <div class="grid grid-cols-3 gap-4">
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">Postal Code</label>
                    <input
                      :value="props.billingInfo.postalCode"
                      @input="updateBillingField('postalCode', $event.target.value)"
                      type="text"
                      placeholder="Postal code"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">State</label>
                    <input
                      :value="props.billingInfo.state"
                      @input="updateBillingField('state', $event.target.value)"
                      type="text"
                      placeholder="State"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                  <div>
                    <label class="block text-gray-300 text-sm mb-2">Country</label>
                    <input
                      :value="props.billingInfo.country"
                      @input="updateBillingField('country', $event.target.value)"
                      type="text"
                      placeholder="Country"
                      class="w-full px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6">
                  <button
                    @click="goBack"
                    class="px-8 py-3 bg-gray-600 hover:bg-gray-500 text-white rounded-lg font-medium transition-colors"
                  >
                    Back
                  </button>
                  <button
                    id="collectPayButton"
                    @click="proceedToCheckout"
                    :disabled="!isBillingInfoValid || isGeneratingToken"
                    class="flex-1 bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 disabled:from-gray-600 disabled:to-gray-600 disabled:cursor-not-allowed text-white px-8 py-3 rounded-lg font-medium transition-all flex items-center justify-center gap-2"
                  >
                    <span
                      v-if="isGeneratingToken"
                      class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white"
                    ></span>
                    <span>{{
                      isGeneratingToken ? "Processing..." : "Save & Continue"
                    }}</span>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Step 3: Checkout (Only Order Summary) -->
          <div v-if="currentStep === 3">
            <div class="flex justify-center items-center min-h-[600px]">
              <!-- Payment Summary - Centered -->
              <div class="w-full">
                <div class="bg-[#1a1a2e] rounded-xl p-6">
                  <!-- Header -->
                  <div class="flex justify-between items-center mb-6">
                    <div>
                      <h3 class="text-white text-xl font-semibold">
                        Order Summary
                      </h3>
                      <p class="text-gray-400 text-sm mt-1">
                        {{ getPlanName }}
                      </p>
                    </div>
                    <div
                      class="bg-blue-500/10 text-blue-400 px-3 py-1 rounded-md text-xs font-medium"
                    >
                      {{ selectedPeriod }} Billing
                    </div>
                  </div>

                  <!-- Due Date Banner -->
                  <div
                    v-if="showDueDateBanner"
                    class="bg-yellow-900/30 border border-yellow-700/50 rounded-lg p-4 mb-6 flex items-start gap-3"
                  >
                    <div class="flex-shrink-0 mt-0.5">
                      <svg
                        class="w-5 h-5 text-yellow-500"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                      >
                        <path
                          fill-rule="evenodd"
                          d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                          clip-rule="evenodd"
                        />
                      </svg>
                    </div>
                    <div class="flex-1">
                      <div class="text-yellow-300 font-medium text-sm mb-1">
                        Due {{ getDueDate }}
                      </div>
                      <div class="text-yellow-200/70 text-xs">
                        You will be billed {{ selectedPeriod.toLowerCase() }}.
                        Cancel anytime, hassle-free.
                      </div>
                    </div>
                    <button
                      @click="showDueDateBanner = false"
                      class="flex-shrink-0 text-yellow-500/50 hover:text-yellow-500"
                    >
                      <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                    </button>
                  </div>

                  <!-- Price Breakdown -->
                  <div class="space-y-4 mb-6 pb-6 border-b border-gray-700">
                    <div class="flex justify-between text-sm">
                      <span class="text-gray-400">Subtotal</span>
                      <span class="text-white">$ {{ getPlanPrice }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                      <span class="text-gray-400">Taxes</span>
                      <span class="text-white">$ 0.00</span>
                    </div>
                    <div class="flex justify-between text-sm">
                      <span class="text-gray-400">Discount</span>
                      <span class="text-green-400">$ 0.00</span>
                    </div>
                  </div>

                  <!-- Total -->
                  <div class="mb-6">
                    <div class="text-gray-400 text-sm mb-2">Total to pay</div>
                    <div class="text-white text-5xl font-bold">
                      ${{ getTotalAmount }}
                    </div>
                  </div>

                  <!-- Proceed Button -->
                  <button
                    @click="completePayment"
                    :disabled="isProcessing"
                    class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-gray-700 disabled:cursor-not-allowed text-white px-6 py-4 rounded-lg font-semibold transition-all flex items-center justify-center gap-2"
                  >
                    <span
                      v-if="isProcessing"
                      class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white"
                    ></span>
                    <span v-else>{{
                      isProcessing ? "Processing..." : "Proceed to Pay"
                    }}</span>
                  </button>

                  <!-- Back Button -->
                  <div class="mt-4 text-center">
                    <button
                      @click="currentStep = 2"
                      class="text-gray-400 hover:text-white text-sm transition-colors"
                    >
                      ← Back to Billing
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <PaymentSuccessModal
      :visible="showSuccessModal"
      :details="paymentDetails"
      @close="showSuccessModal = false"
      @complete="handlePaymentComplete"
    />
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, nextTick } from "vue";
import { handleResponse } from "../../services/responseHandler";
import apiService from "../../services/apiService";
import PaymentSuccessModal from "./PaymentSuccessModal.vue";
import { useNetworkStore } from "../../store/network";

const props = defineProps({
  selectedPlan: { type: [String, Number], default: "" },
  billingCycle: { type: String, default: "monthly" },
  mode: { type: String, default: "premium" },
  billingInfo: { type: Object, default: () => ({}) },
});

const emit = defineEmits([
  "update:selectedPlan",
  "update:billingCycle",
  "update:currentStep",
  "update:billingInfo",
  "update:isFlipped",
  "payemnt-complete",
]);

// 🧩 State
const currentStep = ref(1);
const isProcessing = ref(false);
const isGeneratingToken = ref(false);
const showDueDateBanner = ref(true);
const paymentPlans = ref([]);
const loadingPlans = ref(false);
const errorMessage = ref("");
const user = ref(null);
const collectReady = ref(false);
const showSuccessModal = ref(false);
const paymentDetails = ref({});
const network = useNetworkStore();

// 🎯 Filter plans based on mode
const displayPlans = computed(() => {
  if (!paymentPlans.value.length) return [];
  
  if (props.mode === 'rush_rank') {
    // Show only Rush & Rank plan (ID 6)
    return paymentPlans.value.filter(plan => plan.id === 6);  // ✅ CORRECT ID
  } else {
    // Show Premium plans (ID 4 and 5)
    return paymentPlans.value.filter(plan => plan.id === 4 || plan.id === 5);  // ✅ CORRECT IDs
  }
});

// 🧾 Prefill billing info
onMounted(() => {
  const storedUser = localStorage.getItem("user");
  if (storedUser) {
    try {
      user.value = JSON.parse(storedUser);
      prefillBillingInfo();
    } catch (e) {
      console.error("❌ Invalid user JSON in localStorage:", e);
    }
  }
  fetchPaymentPlans();
});

const selectedPeriod = ref(
  props.billingCycle === "yearly"
    ? "Yearly"
    : props.billingCycle === "quarterly"
    ? "Quarterly"
    : "Monthly"
);

function prefillBillingInfo() {
  if (!user.value) return;
  const prefilled = {
    fullName: user.value.full_name || "",
    businessName: user.value.business_name || "",
    address: user.value.street_address || "",
    street: user.value.street_address || "",
    city: user.value.city || "",
    state: user.value.state || "",
    postalCode: user.value.zip_code || "",
    country: user.value.country || "",
  };
  emit("update:billingInfo", { ...props.billingInfo, ...prefilled });
  console.log("📦 Prefilled billing info:", prefilled);
}

// 🧠 Helpers
function updateBillingField(field, value) {
  emit("update:billingInfo", { ...props.billingInfo, [field]: value });
}

function handlePaymentComplete() {
  showSuccessModal.value = false;
  emit("payemnt-complete");
  console.log("✅ Payment completed — moved to next step");
}

const isBillingInfoValid = computed(() => {
  return (
    props.billingInfo.fullName?.trim() &&
    props.billingInfo.businessName?.trim() &&
    props.billingInfo.address?.trim() &&
    props.billingInfo.city?.trim() &&
    props.billingInfo.postalCode?.trim() &&
    props.billingInfo.state?.trim() &&
    props.billingInfo.country?.trim()
  );
});

// 🕒 Due date
const getDueDate = computed(() => {
  const today = new Date();
  const d =
    selectedPeriod.value === "Monthly"
      ? new Date(today.setMonth(today.getMonth() + 1))
      : selectedPeriod.value === "Quarterly"
      ? new Date(today.setMonth(today.getMonth() + 3))
      : new Date(today.setFullYear(today.getFullYear() + 1));
  return d.toLocaleDateString("en-US", {
    month: "long",
    day: "numeric",
    year: "numeric",
  });
});

// 🔁 Fetch plans
async function fetchPaymentPlans() {
  try {
    loadingPlans.value = true;
    const res = await handleResponse(apiService.paymentPlans());
    if (res.data?.status) {
      paymentPlans.value = res.data.data;
      
      // 👇 TEMPORARY: See your plan IDs - REMOVE after confirming IDs
      console.log('📋 Available Payment Plans:');
      paymentPlans.value.forEach(plan => {
        console.log(`ID: ${plan.id} | Name: ${plan.name} | Monthly Price: $${plan.prices?.month}`);
      });
      // 👆 REMOVE AFTER CHECKING
      
      console.log("✅ Payment plans fetched:", paymentPlans.value);
    } else throw new Error(res.data?.message || "Failed to fetch plans");
  } catch (err) {
    console.error("❌ Error fetching payment plans:", err);
    errorMessage.value = "Unable to load payment plans.";
  } finally {
    loadingPlans.value = false;
  }
}

// 🧭 Watch step
watch(
  currentStep,
  async (step) => {
    emit("update:currentStep", step);
    if (step === 2) {
      await nextTick();
      initCollectJS();
    }
  },
  { immediate: true }
);

// 💳 Initialize CollectJS
function initCollectJS() {
  const TOKENIZATION_KEY = import.meta.env.VITE_NMI_TOKENIZATION_KEY;
  console.log("🟡 Initializing CollectJS...");

  if (window.CollectJS && collectReady.value) {
    console.log("🟢 CollectJS already configured.");
    return;
  }

  if (!window.CollectJS) {
    const script = document.createElement("script");
    script.src = "https://secure.nmi.com/token/Collect.js";
    script.async = true;
    script.setAttribute("data-tokenization-key", TOKENIZATION_KEY);
    document.body.appendChild(script);
    script.onload = () => {
      console.log("✅ CollectJS script loaded.");
      configureCollectJS();
    };
  } else {
    configureCollectJS();
  }
}

function configureCollectJS() {
  if (!window.CollectJS) {
    console.error("❌ CollectJS not found.");
    return;
  }

  console.log("⚙️ Configuring CollectJS with dark theme...");

  window.CollectJS.configure({
    paymentSelector: "#collectPayButton",
    variant: "inline",
    fields: {
      ccnumber: {
        selector: "#demoCcnumber",
        placeholder: "0000 0000 0000 0000",
      },
      ccexp: {
        selector: "#demoCcexp",
        placeholder: "MM / YY",
      },
      cvv: {
        selector: "#demoCvv",
        placeholder: "123",
      },
    },
    customCss: {
      input: `
    background-color:#0f0f1e !important;
    color:#d1d5db !important;
    border:1px solid #ffffff !important;
    border-radius:0.5rem !important;
    padding:0.75rem 1rem !important;
    font-size:0.95rem !important;
    font-family:Inter, sans-serif !important;
    transition: all 0.2s ease !important;
    caret-color:#d1d5db !important;
  `,
      placeholder: `
    color:#9ca3af !important;
    opacity:0.8 !important;
  `,
      inputFocus: `
    border-color:#6366f1 !important;
    box-shadow:0 0 0 2px rgba(99,102,241,0.4) !important;
    outline:none !important;
  `,
      valid: `
    border-color:#22c55e !important;
    color:#d1d5db !important;
  `,
      invalid: `
    border-color:#ef4444 !important;
    color:#f87171 !important;
  `,
    },

    callback: (res) => {
      console.log("🟢 CollectJS callback fired:", res);
      isGeneratingToken.value = false;

      if (res.token) {
        console.log("✅ Token Generated:", res.token);
        emit("update:billingInfo", {
          ...props.billingInfo,
          payment_token: res.token,
        });
        currentStep.value = 3;
      } else {
        console.error("❌ CollectJS Error:", res.error?.message || res);
        alert(
          "Tokenization failed: " + (res.error?.message || "Unknown error")
        );
      }
    },
  });

  collectReady.value = true;
  console.log("🟢 CollectJS configured successfully!");
}

async function proceedToCheckout() {
  if (!collectReady.value) {
    alert("Payment form not ready yet. Please wait...");
    return;
  }
  console.log("🚀 CollectJS auto-start triggered by button click.");
  isGeneratingToken.value = true;
}

// 💰 Final payment
async function completePayment() {
  if (!selectedPlanData.value) {
    alert("Please select a plan before proceeding.");
    return;
  }
  if (!props.billingInfo.payment_token) {
    alert("Please generate a payment token first.");
    return;
  }

  isProcessing.value = true;
  try {
    const userData = JSON.parse(localStorage.getItem("user") || "{}");

    const payload = {
      user_id: userData.id || userData.user_id || 1,
      plan_id: selectedPlanData.value.id,
      interval:
        selectedPeriod.value.toLowerCase() === "monthly"
          ? "month"
          : selectedPeriod.value.toLowerCase() === "quarterly"
          ? "quarter"
          : "year",
      fullname: props.billingInfo.fullName,
      business_name: props.billingInfo.businessName,
      address: props.billingInfo.address,
      street: props.billingInfo.street,
      city: props.billingInfo.city,
      state: props.billingInfo.state,
      postal_code: props.billingInfo.postalCode,
      country: props.billingInfo.country,
      email: userData.email || "",
      payment_token: props.billingInfo.payment_token,
    };

    console.log("🧾 Sending subscription payload:", payload);
    const response = await handleResponse(apiService.subscribePlans(payload));
    console.log("📥 Subscription response:", response);

    if (response.data?.status) {
      console.log("✅ Subscription successful:", response);

      const payment = response.data.payment || {};
      const subscription = response.data.subscription || {};
      const address = subscription.address || {};

      paymentDetails.value = {
        reference: payment.transaction_id,
        date: new Date(subscription.period_start).toLocaleDateString("en-US", {
          month: "short",
          day: "numeric",
          year: "numeric",
        }),
        time: new Date().toLocaleTimeString([], {
          hour: "2-digit",
          minute: "2-digit",
        }),
        method: "Credit Card",
        amount: parseFloat(payment.amount),
        currency: payment.currency || "USD",
        plan_name: subscription.plan_name,
        customer_name: address.fullname,
        business_name: address.business_name,
        address: `${address.address}, ${address.city}, ${address.state}, ${address.postal_code}`,
        country: address.country,
      };

      // ✅ show modal after updating state
      showSuccessModal.value = true;
    } else {
      network.setError(response.data?.message || "Subscription failed.", {
        autoHideMs: 3000,
      });
    }
  } catch (err) {
    console.error("❌ Payment Error:", err);
  } finally {
    isProcessing.value = false;
  }
}

// 🧭 Plan helpers
function selectDynamicPlan(plan) {
  emit("update:selectedPlan", plan.id);
  currentStep.value = 2;
  console.log("🟢 Selected Plan:", plan.name);
}

function getDynamicPlanPrice(plan) {
  if (!plan?.prices) return "0.00";
  const period =
    selectedPeriod.value.toLowerCase() === "monthly"
      ? "month"
      : selectedPeriod.value.toLowerCase() === "quarterly"
      ? "quarter"
      : "year";
  const price = plan.prices[period];
  return price ? parseFloat(price).toFixed(2) : "0.00";
}

const selectedPlanData = computed(
  () =>
    paymentPlans.value.find(
      (p) => Number(p.id) === Number(props.selectedPlan)
    ) || null
);

const getPlanName = computed(
  () => selectedPlanData.value?.name || "Selected Plan"
);

const getPlanPrice = computed(() => {
  if (!selectedPlanData.value) return "0.00";
  const p = selectedPlanData.value.prices;
  const k =
    selectedPeriod.value.toLowerCase() === "monthly"
      ? "month"
      : selectedPeriod.value.toLowerCase() === "quarterly"
      ? "quarter"
      : "year";
  return p?.[k] ? parseFloat(p[k]).toFixed(2) : "0.00";
});

const getTotalAmount = computed(() => getPlanPrice.value);

function goBack() {
  currentStep.value = 1;
}

const headerTitle = computed(() =>
  props.mode === "rush_rank" ? "Rush & Rank" : "Select Your Premium Plan"
);

const headerSubtitle = computed(() =>
  props.mode === "rush_rank"
    ? "Rank on 1st page in 20 - 30 days"
    : "Our SEO tools automate thousands of hours of work."
);
</script>

<style scoped>
input:focus {
  outline: none;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

.aio-input {
  background-color: #0f0f1e;
  border: 1px solid #ffffff;
  border-radius: 0.5rem;
  height: 52px;
  display: flex;
  align-items: center;
  overflow: hidden;
  transition: border-color 0.2s, box-shadow 0.2s;
}

.aio-input:focus-within {
  border-color: #6366f1;
  box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.4);
}

.aio-input input {
  color: #e5e7eb !important;
  caret-color: #e5e7eb !important;
}

.aio-input input::placeholder {
  color: #9ca3af !important;
  opacity: 0.7 !important;
}
</style>
