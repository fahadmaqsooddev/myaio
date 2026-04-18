<template>
  <div class="space-y-6">
    <div class="space-y-3">
      <!-- Full Name -->
      <div>
        <label class="block text-white text-md font-medium mb-2"
          >Full Name</label
        >
        <input
          :value="personalInfo.fullName"
          @input="updateField('fullName', $event.target.value)"
          @blur="validateField('fullName')"
          type="text"
          placeholder="Enter your full name"
          :class="[
            'w-full input-field px-4 py-[11px] rounded-xl text-white placeholder-gray-400 transition-all duration-200',
            errors.fullName
              ? 'border-red-500 focus:ring-red-500'
              : 'focus:ring-blue-500 focus:border-blue-500',
          ]"
        />
        <p v-if="errors.fullName" class="text-red-400 text-xs mt-1">
          {{ errors.fullName }}
        </p>
      </div>

      <!-- Contact Numbers Row -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Contact Number</label
          >
          <!-- Added @keypress to block non-digits at input level -->
          <input
            :value="formattedNumber"
            @input="handlePhoneInput($event, 'formattedNumber')"
            @keypress="blockNonDigits($event)"
            @blur="validateField('contactNumber')"
            type="tel"
            placeholder="(555) 123-4567"
            maxlength="14"
            :class="[
              'w-full input-field px-4 py-[11px] rounded-lg text-white placeholder-gray-100 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.contactNumber
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.contactNumber" class="text-red-400 text-xs mt-1">
            {{ errors.contactNumber }}
          </p>
        </div>
        <div class="relative">
          <label class="block text-white text-md font-medium mb-2"
            >Date of Birth</label
          >
          <VDatePicker
            :modelValue="dobPickerValue"
            @update:modelValue="$emit('update:dobPickerValue', $event)"
            :max-date="dobMaxDate"
            :min-date="dobMinDate"
            :popover="{ placement: 'bottom', visibility: 'click' }"
            :initial-page="{
              month: new Date().getMonth() + 1,
              year: new Date().getFullYear(),
            }"
            is-required
          >
            <template #default="{ inputValue, inputEvents }">
              <div class="relative">
                <input
                  class="w-full input-field px-4 py-[11px] mt-1 pr-12 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                  :value="inputValue"
                  v-on="inputEvents"
                  placeholder="Select your birth date"
                  readonly
                />
                <div
                  class="absolute inset-y-0 right-0 px-3 flex items-center justify-center text-gray-400 hover:text-white cursor-pointer"
                  @click="inputEvents.click && inputEvents.click($event)"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                      d="M8 7V3m8 4V3M4 11h16M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"
                    />
                  </svg>
                </div>
              </div>
            </template>
          </VDatePicker>
          <p v-if="!isValidAge" class="text-red-400 text-xs mt-1">
            Must be 19 years or older
          </p>
        </div>
      </div>

      <!-- Email and Website Row -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2">Email</label>
          <input
            :value="personalInfo.email"
            type="email"
            readonly
            placeholder="acct@gmail.com"
            class="w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
          />
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Website</label
          >
          <!-- Added website validation -->
          <input
            :value="formattedWebsite"
            @input="$emit('update:formattedWebsite', $event.target.value)"
            @blur="validateField('website')"
            type="text"
            placeholder="example.com"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.website
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.website" class="text-red-400 text-xs mt-1">
            {{ errors.website }}
          </p>
          <p v-else class="mt-2 text-xs text-gray-400">
            Don't have a website?
            <a
              href="/support/contact"
              target="_blank"
              rel="noopener"
              class="text-blue-400 hover:text-blue-300 underline"
              >Contact support</a
            >
            to get help setting one up.
          </p>
        </div>
      </div>

      <!-- Street Address and Country Row -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Street Address</label
          >
          <!-- Added ref for Google Places autocomplete -->
          <input
            ref="streetInput"
            :value="personalInfo.streetAddress"
            @input="updateField('streetAddress', $event.target.value)"
            @blur="validateField('streetAddress')"
            type="text"
            placeholder="123 Main Street"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.streetAddress
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.streetAddress" class="text-red-400 text-xs mt-1">
            {{ errors.streetAddress }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Country</label
          >
          <input
            :value="personalInfo.country"
            @input="updateField('country', $event.target.value)"
            @blur="validateField('country')"
            type="text"
            placeholder="United States"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.country
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.country" class="text-red-400 text-xs mt-1">
            {{ errors.country }}
          </p>
        </div>
      </div>

      <!-- City, State, Postal Code Row -->
      <div class="grid grid-cols-3 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2">City</label>
          <input
            :value="personalInfo.city"
            @input="updateField('city', $event.target.value)"
            @blur="validateField('city')"
            type="text"
            placeholder="New York"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.city
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.city" class="text-red-400 text-xs mt-1">
            {{ errors.city }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2">State</label>
          <input
            :value="personalInfo.state"
            @input="updateField('state', $event.target.value)"
            @blur="validateField('state')"
            type="text"
            placeholder="NY"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.state
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.state" class="text-red-400 text-xs mt-1">
            {{ errors.state }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Postal Code</label
          >
          <!-- Added maxlength 10 for postal code -->
          <input
            :value="personalInfo.postalCode"
            @input="handlePostalCodeInput($event)"
            @blur="validateField('postalCode')"
            type="text"
            placeholder="10001"
            maxlength="10"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.postalCode
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.postalCode" class="text-red-400 text-xs mt-1">
            {{ errors.postalCode }}
          </p>
        </div>
      </div>

      <!-- Services Field -->
      <div>
        <label
          class="text-white text-md font-medium mb-2 flex items-center gap-2"
        >
          Services
          <span class="text-xs text-gray-400">(Max 3)</span>
        </label>
        <div class="relative">
          <input
            :value="formattedServices"
            @input="$emit('update:formattedServices', $event.target.value)"
            @blur="validateField('services')"
            type="text"
            placeholder="Enter up to 3 services separated by commas"
            :class="[
              'w-full input-field px-4 py-[11px] pr-16 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.services
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <div
            :class="[
              'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium px-2 py-1 rounded',
              serviceCount === 3
                ? 'text-green-400 bg-green-900/30'
                : 'text-gray-400',
            ]"
          >
            {{ serviceCount }}/3
          </div>
        </div>
        <p v-if="errors.services" class="text-red-400 text-xs mt-1">
          {{ errors.services }}
        </p>
      </div>

      <!-- Business Names Row -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Public Business Name</label
          >
          <input
            :value="personalInfo.publicBusinessName"
            @input="updateField('publicBusinessName', $event.target.value)"
            @blur="validateField('publicBusinessName')"
            type="text"
            placeholder="Your business name"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.publicBusinessName
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.publicBusinessName" class="text-red-400 text-xs mt-1">
            {{ errors.publicBusinessName }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >DBA Name</label
          >
          <input
            :value="personalInfo.dbaName"
            @input="updateField('dbaName', $event.target.value)"
            type="text"
            placeholder="Doing business as name"
            class="w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
          />
        </div>
      </div>

      <!-- Legal Business Name -->
      <div>
        <label class="block text-white text-md font-medium mb-2"
          >Legal Business Name</label
        >
        <input
          :value="personalInfo.legalBusinessName"
          @input="updateField('legalBusinessName', $event.target.value)"
          @blur="validateField('legalBusinessName')"
          type="text"
          placeholder="Legal business name"
          :class="[
            'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
            errors.legalBusinessName
              ? 'border-red-500 focus:ring-red-500'
              : 'focus:ring-blue-500 focus:border-blue-500',
          ]"
        />
        <p v-if="errors.legalBusinessName" class="text-red-400 text-xs mt-1">
          {{ errors.legalBusinessName }}
        </p>
      </div>

      <!-- Secondary Contact and EIN Row -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Business Number</label
          >
          <!-- Added @keypress to block non-digits at input level -->
          <input
            :value="formattedSecondaryNumber"
            @input="handlePhoneInput($event, 'formattedSecondaryNumber')"
            @keypress="blockNonDigits($event)"
            @blur="validateField('businessNumber')"
            type="tel"
            placeholder="(555) 123-4567"
            maxlength="14"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.businessNumber
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.businessNumber" class="text-red-400 text-xs mt-1">
            {{ errors.businessNumber }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >EIN Number</label
          >
          <!-- Changed to use handleEINInput with @keypress to block non-digits -->
          <input
            :value="formattedEIN"
            @input="handleEINInput($event)"
            @keypress="blockNonDigits($event)"
            @blur="validateField('einNumber')"
            type="text"
            placeholder="12-3456789"
            maxlength="10"
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.einNumber
                ? 'border-red-500 focus:ring-red-500'
                : 'focus:ring-blue-500 focus:border-blue-500',
            ]"
          />
          <p v-if="errors.einNumber" class="text-red-400 text-xs mt-1">
            {{ errors.einNumber }}
          </p>
        </div>
      </div>

      <!-- Entity Type and Industry Row -->
      <div class="grid grid-cols-2 gap-4 pb-4">
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Entity Type</label
          >
          <select
            :value="personalInfo.entityType"
            @change="
              updateField('entityType', $event.target.value);
              validateField('entityType');
            "
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border rounded-lg focus:outline-none focus:ring-2 transition-all duration-200',
              errors.entityType
                ? 'border-red-500 focus:ring-red-500'
                : 'border-gray-600 focus:ring-blue-500 focus:border-blue-500',
              personalInfo.entityType === ''
                ? 'text-placeholder'
                : 'text-selected',
            ]"
            style="background-color: rgba(17, 24, 39, 0.8) !important"
          >
            <option value="">Select entity type</option>
            <option value="LLC">LLC</option>
            <option value="Corporation">Corporation</option>
            <option value="Partnership">Partnership</option>
            <option value="Sole Proprietorship">Sole Proprietorship</option>
            <option value="Non-Profit">Non-Profit</option>
          </select>
          <p v-if="errors.entityType" class="text-red-400 text-xs mt-1">
            {{ errors.entityType }}
          </p>
        </div>
        <div>
          <label class="block text-white text-md font-medium mb-2"
            >Industry</label
          >
          <select
            :value="personalInfo.industry"
            @change="
              updateField('industry', $event.target.value);
              validateField('industry');
            "
            :class="[
              'w-full input-field px-4 py-[11px] bg-gray-900/80 border rounded-lg focus:outline-none focus:ring-2 transition-all duration-200',
              errors.industry
                ? 'border-red-500 focus:ring-red-500'
                : 'border-gray-600 focus:ring-blue-500 focus:border-blue-500',
              personalInfo.industry === ''
                ? 'text-placeholder'
                : 'text-selected',
            ]"
            style="background-color: rgba(17, 24, 39, 0.8) !important"
          >
            <option value="">Select Industry</option>
            <option value="Realtors">Realtors</option>
            <option value="HVAC Professionals">HVAC Professionals</option>
            <option value="Dentists">Dentists</option>
            <option value="Wedding Planners/Commercial Photography">
              Wedding Planners/Commercial Photography
            </option>
            <option value="Accountant/Tax Advisor">
              Accountant/Tax Advisor
            </option>
            <option value="restaurants_food">Restaurants & Food</option>
            <option value="home_services_contractors">
              Home Services & Contractors
            </option>
            <option value="health_medical">Health & Medical</option>
            <option value="beauty_wellness_spas">
              Beauty, Wellness & Spas
            </option>
            <option value="automotive">Automotive</option>
            <option value="professional_services">Professional Services</option>
            <option value="shopping_retail">Shopping / Retail</option>
            <option value="pets_animal_care">Pets & Animal Care</option>
            <option value="education_training">Education & Training</option>
            <option value="real_estate">Real Estate</option>
            <option value="financial_services">Financial Services</option>
            <option value="media_communications">Media & Communications</option>
            <option value="legal_services">Legal Services</option>
            <option value="technology_electronics">
              Technology & Electronics
            </option>
            <option value="gardening_landscaping">
              Gardening & Landscaping
            </option>
            <option value="moving">Moving</option>
            <option value="other">Other</option>
          </select>
          <p v-if="errors.industry" class="text-red-400 text-xs mt-1">
            {{ errors.industry }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { reactive, ref, onMounted, nextTick } from "vue";

export default {
  name: "PersonalInfoStep",
  props: {
    personalInfo: { type: Object, required: true },
    formattedNumber: { type: String, default: "" },
    formattedSecondaryNumber: { type: String, default: "" },
    formattedEIN: { type: String, default: "" },
    formattedWebsite: { type: String, default: "" },
    formattedServices: { type: String, default: "" },
    serviceCount: { type: Number, default: 0 },
    dobPickerValue: { type: Date, default: null },
    dobMaxDate: { type: Date, required: true },
    dobMinDate: { type: Date, required: true },
    isValidAge: { type: Boolean, default: true },
  },
  emits: [
    "update:personalInfo",
    "update:formattedNumber",
    "update:formattedSecondaryNumber",
    "update:formattedEIN",
    "update:formattedWebsite",
    "update:formattedServices",
    "update:dobPickerValue",
  ],
  setup(props, { emit }) {
    const streetInput = ref(null);
    let autocomplete = null;

    const errors = reactive({
      fullName: "",
      contactNumber: "",
      businessNumber: "",
      website: "",
      streetAddress: "",
      country: "",
      city: "",
      state: "",
      postalCode: "",
      services: "",
      publicBusinessName: "",
      legalBusinessName: "",
      einNumber: "",
      entityType: "",
      industry: "",
    });

    const updateField = (field, value) => {
      emit("update:personalInfo", { ...props.personalInfo, [field]: value });
    };

    const blockNonDigits = (event) => {
      const char = String.fromCharCode(event.which || event.keyCode);
      if (!/[0-9]/.test(char)) {
        event.preventDefault();
      }
    };

    const formatUSPhone = (value) => {
      const digits = value.replace(/\D/g, "").substring(0, 10);
      if (digits.length === 0) return "";
      if (digits.length <= 3) return `(${digits}`;
      if (digits.length <= 6)
        return `(${digits.slice(0, 3)}) ${digits.slice(3)}`;
      return `(${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(6)}`;
    };

    const handlePhoneInput = (event, fieldName) => {
      const rawValue = event.target.value.replace(/\D/g, "").substring(0, 10);
      const formatted = formatUSPhone(rawValue);
      emit(`update:${fieldName}`, formatted);
    };

    const formatEIN = (value) => {
      const digits = value.replace(/\D/g, "").substring(0, 9);
      if (digits.length === 0) return "";
      if (digits.length <= 2) return digits;
      return `${digits.slice(0, 2)}-${digits.slice(2)}`;
    };

    const handleEINInput = (event) => {
      const formatted = formatEIN(event.target.value);
      emit("update:formattedEIN", formatted);
    };

    const handlePostalCodeInput = (event) => {
      const country = props.personalInfo.country;
      let value = event.target.value;

      if (country === "United States") {
        value = value.replace(/\D/g, "").slice(0, 5);
      } else {
        value = value.slice(0, 10);
      }

      updateField("postalCode", value);
    };

    const isValidWebsite = (url) => {
      if (!url) return false;
      // Allow with or without protocol, must have domain and TLD
      const websiteRegex =
        /^(https?:\/\/)?(www\.)?[a-zA-Z0-9][a-zA-Z0-9-]*\.[a-zA-Z]{2,}(\/.*)?$/;
      return websiteRegex.test(url.trim());
    };

    const validateAllFields = () => {
      validateField("fullName");
      validateField("contactNumber");
      validateField("website");
      validateField("streetAddress");
      validateField("country");
      validateField("city");
      validateField("state");
      validateField("postalCode");
      validateField("services");
      validateField("publicBusinessName");
      validateField("legalBusinessName");
      validateField("einNumber");
      validateField("entityType");
      validateField("industry");

      // Return true if no errors
      return !Object.values(errors).some((e) => e !== "");
    };

    const validateField = (field) => {
      switch (field) {
        case "fullName":
          errors.fullName = !props.personalInfo.fullName?.trim()
            ? "Full name is required"
            : "";
          break;
        case "contactNumber":
          const contactDigits = props.formattedNumber.replace(/\D/g, "");
          if (!contactDigits) {
            errors.contactNumber = "Contact number is required";
          } else if (contactDigits.length < 10) {
            errors.contactNumber = "Please enter a valid 10-digit phone number";
          } else {
            errors.contactNumber = "";
          }
          break;
        case "businessNumber":
          const businessDigits = props.formattedSecondaryNumber.replace(
            /\D/g,
            ""
          );
          if (businessDigits && businessDigits.length < 10) {
            errors.businessNumber =
              "Please enter a valid 10-digit phone number";
          } else {
            errors.businessNumber = "";
          }
          break;
        case "website":
          if (!props.formattedWebsite?.trim()) {
            errors.website = "Website is required";
          } else if (!isValidWebsite(props.formattedWebsite)) {
            errors.website = "Please enter a valid website (e.g., example.com)";
          } else {
            errors.website = "";
          }
          break;
        case "streetAddress":
          errors.streetAddress = !props.personalInfo.streetAddress?.trim()
            ? "Street address is required"
            : "";
          break;
        case "country":
          errors.country = !props.personalInfo.country?.trim()
            ? "Country is required"
            : "";
          break;
        case "city":
          errors.city = !props.personalInfo.city?.trim()
            ? "City is required"
            : "";
          break;
        case "state":
          errors.state = !props.personalInfo.state?.trim()
            ? "State is required"
            : "";
          break;
        case "postalCode": {
          const country = props.personalInfo.country;

          // ZIP required only for US
          if (country === "United States") {
            errors.postalCode = !props.personalInfo.postalCode?.trim()
              ? "ZIP code is required"
              : "";
          } else {
            errors.postalCode = ""; // optional outside US
          }
          break;
        }
        case "services":
          errors.services = !props.formattedServices?.trim()
            ? "At least one service is required"
            : "";
          break;
        case "publicBusinessName":
          errors.publicBusinessName =
            !props.personalInfo.publicBusinessName?.trim()
              ? "Public business name is required"
              : "";
          break;
        case "legalBusinessName":
          errors.legalBusinessName =
            !props.personalInfo.legalBusinessName?.trim()
              ? "Legal business name is required"
              : "";
          break;
        case "einNumber":
          const einDigits = props.formattedEIN.replace(/\D/g, "");
          if (!einDigits) {
            errors.einNumber = "EIN number is required";
          } else if (einDigits.length < 9) {
            errors.einNumber = "Please enter a valid 9-digit EIN";
          } else {
            errors.einNumber = "";
          }
          break;
        case "entityType":
          errors.entityType = !props.personalInfo.entityType
            ? "Please select an entity type"
            : "";
          break;
        case "industry":
          errors.industry = !props.personalInfo.industry
            ? "Please select an industry"
            : "";
          break;
      }
    };

    const loadGoogleMaps = () => {
      return new Promise((resolve, reject) => {
        if (window.google?.maps?.places) {
          console.log("[v0] Google Maps Places already loaded");
          resolve();
          return;
        }

        // Check if script is already loading
        const existingScript = document.querySelector(
          'script[src*="maps.googleapis.com"]'
        );
        if (existingScript) {
          console.log(
            "[v0] Google Maps script already exists, waiting for load..."
          );
          if (window.google?.maps?.places) {
            resolve();
            return;
          }
          // Wait for the existing script to load
          const checkLoaded = setInterval(() => {
            if (window.google?.maps?.places) {
              clearInterval(checkLoaded);
              resolve();
            }
          }, 100);
          // Timeout after 10 seconds
          setTimeout(() => {
            clearInterval(checkLoaded);
            if (window.google?.maps?.places) {
              resolve();
            } else {
              reject(new Error("Google Maps load timeout"));
            }
          }, 10000);
          return;
        }

        const script = document.createElement("script");
        // Use VITE_GOOGLE_PLACES_API_KEY first, fallback to VITE_GOOGLE_MAPS_API_KEY
        const apiKey =
          import.meta.env.VITE_GOOGLE_PLACES_API_KEY ||
          import.meta.env.VITE_GOOGLE_MAPS_API_KEY;

        if (!apiKey) {
          console.error(
            "[v0] No Google Maps API key found in environment variables"
          );
          reject(new Error("No Google Maps API key configured"));
          return;
        }

        console.log(
          "[v0] Loading Google Maps with API key:",
          apiKey.substring(0, 10) + "..."
        );
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places`;
        script.async = true;
        script.defer = true;
        script.onload = () => {
          console.log("[v0] Google Maps script loaded successfully");
          resolve();
        };
        script.onerror = (error) => {
          console.error("[v0] Failed to load Google Maps script:", error);
          reject(new Error("Failed to load Google Maps"));
        };
        document.head.appendChild(script);
      });
    };

    const initAutocomplete = () => {
      console.log(
        "[v0] Initializing autocomplete, streetInput:",
        streetInput.value,
        "Google available:",
        !!window.google?.maps?.places
      );

      if (!streetInput.value) {
        console.warn(
          "[v0] Street input ref not available, retrying in 500ms..."
        );
        setTimeout(() => initAutocomplete(), 500);
        return;
      }

      if (!window.google?.maps?.places) {
        console.warn(
          "[v0] Google Maps Places API not loaded, retrying in 500ms..."
        );
        setTimeout(() => initAutocomplete(), 500);
        return;
      }

      try {
        autocomplete = new window.google.maps.places.Autocomplete(
          streetInput.value,
          {
            types: ["address"],
            fields: ["address_components", "formatted_address", "geometry"],
          }
        );

        autocomplete.addListener("place_changed", () => {
          const place = autocomplete.getPlace();
          console.log("[v0] Place selected:", place);

          if (!place?.address_components) {
            console.warn("⚠️ No address_components found");
            return;
          }

          // Log all address components for debugging
          console.log(
            "[v0] All address components:",
            place.address_components.map((c) => ({
              types: c.types,
              long_name: c.long_name,
              short_name: c.short_name,
            }))
          );

          const getComponent = (type, preferShortName = false) => {
            const component = place.address_components.find((c) =>
              c.types.includes(type)
            );
            if (!component) return "";
            // For postal codes, prefer short_name; for others, prefer long_name
            return preferShortName
              ? component.short_name || component.long_name
              : component.long_name || component.short_name;
          };

          const streetNumber = getComponent("street_number");
          const route = getComponent("route");
          const street = [streetNumber, route].filter(Boolean).join(" ");

          // Get postal code - check both short_name and long_name
          const postalComponent = place.address_components.find(
            (c) =>
              c.types.includes("postal_code") ||
              c.types.includes("postal_code_prefix")
          );
          const postalCode = postalComponent
            ? postalComponent.short_name || postalComponent.long_name
            : "";

          console.log("[v0] Postal component found:", postalComponent);
          console.log("[v0] Extracted postal code:", postalCode);

          emit("update:personalInfo", {
            ...props.personalInfo,
            streetAddress: street || place.name || "",
            city: getComponent("locality") || getComponent("postal_town"),
            state: getComponent("administrative_area_level_1"),
            postalCode: postalCode,
            country: getComponent("country"),
          });

          console.log("[v0] Address fields updated from autocomplete:", {
            streetAddress: street || place.name || "",
            city: getComponent("locality") || getComponent("postal_town"),
            state: getComponent("administrative_area_level_1"),
            postalCode: postalCode,
            country: getComponent("country"),
          });

          nextTick(() => {
            validateField("streetAddress");
            validateField("city");
            validateField("state");

            if (props.personalInfo.country === "United States") {
              validateField("postalCode");
            }

            validateField("country");
          });
        });

        console.log("✅ Google Places Autocomplete initialized");
      } catch (error) {
        console.error(
          "[v0] Failed to initialize Google Places Autocomplete:",
          error
        );
      }
    };

    onMounted(async () => {
      console.log("[v0] PersonalInfoStep mounted, loading Google Maps...");

      // Load Google Maps if not already loaded
      if (!window.google?.maps?.places) {
        try {
          await loadGoogleMaps();
          console.log("[v0] Google Maps loaded successfully");
        } catch (error) {
          console.error("[v0] Failed to load Google Maps:", error);
        }
      }

      // Initialize autocomplete after ensuring Google Maps is loaded
      await nextTick();
      initAutocomplete();
    });

    return {
      streetInput,
      errors,
      updateField,
      handlePhoneInput,
      handlePostalCodeInput,
      validateField,
      blockNonDigits,
      handleEINInput,
      validateAllFields,
    };
  },
};
</script>
