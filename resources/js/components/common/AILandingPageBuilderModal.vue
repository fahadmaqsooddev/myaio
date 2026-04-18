<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="5xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">AI Landing Page Builder</div>
        <p class="text-gray-600 text-sm">AI-powered tool to create customized local landing pages from your business data in seconds.</p>
      </div>
    </template>

    <template #default>
      <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left Column: Input Fields -->
        <div>
          <div class="mb-4">
            <label for="page-name" class="block text-sm font-medium text-gray-700">Page name</label>
            <input type="text" id="page-name" v-model="formData.pageName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 sm:text-sm" placeholder="Please enter the name of the Landing Page">
          </div>

          <div class="mb-4">
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <input type="text" id="city" v-model="formData.city" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 sm:text-sm" placeholder="Enter the city names separated by commas">
          </div>

          <div class="mb-4">
            <label for="services-offered" class="block text-sm font-medium text-gray-700">What are the services you offer?</label>
            <input type="text" id="services-offered" v-model="formData.servicesOffered" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 sm:text-sm" placeholder="Enter the services separated by commas">
          </div>

          <div class="mb-4">
            <div class="flex items-center">
              <input id="generate-images" type="checkbox" v-model="formData.generateImagesWithAI" class="h-4 w-4 text-purple-600 border-gray-300 rounded">
              <label for="generate-images" class="ml-2 block text-sm font-medium text-gray-900">
                Generate Images with AI
              </label>
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Choose a main color</label>
            <div class="mt-2 flex space-x-4">
              <label class="inline-flex items-center">
                <input type="radio" v-model="formData.mainColorOption" value="surprise" class="form-radio text-purple-600">
                <span class="ml-2 text-sm text-gray-900">Surprise me</span>
              </label>
              <label class="inline-flex items-center">
                <input type="radio" v-model="formData.mainColorOption" value="custom" class="form-radio text-purple-600">
                <span class="ml-2 text-sm text-gray-900">Custom</span>
              </label>
              <input v-if="formData.mainColorOption === 'custom'" type="color" v-model="formData.customColor" class="ml-2 w-8 h-8 rounded-md border border-gray-300">
            </div>
          </div>

          <div class="mb-4">
            <label for="example-website" class="block text-sm font-medium text-gray-700">Example website (optional)</label>
            <input type="url" id="example-website" v-model="formData.exampleWebsite" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 sm:text-sm">
          </div>

          <div class="mb-4">
            <label for="additional-info" class="block text-sm font-medium text-gray-700">Additional info (optional)</label>
            <textarea id="additional-info" v-model="formData.additionalInfo" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 sm:text-sm" placeholder="Please provide any specific requests or details you'd like the AI to consider. Remember, the quality of your landing page depends on how well you describe your needs!"></textarea>
          </div>

          <!-- Knowledge Graph Section -->
          <div class="border border-gray-200 rounded-lg shadow-sm mb-6">
            <div class="flex justify-between items-center p-4 cursor-pointer" @click="toggleKnowledgeGraph">
              <h4 class="text-lg font-semibold text-gray-800">Knowledge graph</h4>
              <button class="text-purple-600 font-medium text-sm flex items-center">
                {{ showKnowledgeGraph ? 'Hide fields' : 'Show fields' }}
                <svg :class="{'rotate-180': showKnowledgeGraph}" class="w-4 h-4 ml-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </button>
            </div>
            <div v-if="showKnowledgeGraph" class="p-4 border-t border-gray-200">
              <div class="flex items-center mb-4">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-sm font-medium text-green-700">All required fields are completed.</p>
              </div>
              <div class="space-y-3">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label for="business-name-kg" class="block text-sm font-medium text-gray-700">Business name</label>
                    <input type="text" id="business-name-kg" v-model="knowledgeGraph.businessName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                  <div>
                    <label for="phone-number-kg" class="block text-sm font-medium text-gray-700">Phone number</label>
                    <VueTelInput
                      v-model="knowledgeGraph.phoneNumber"
                      :inputOptions="{
                        placeholder: 'Enter phone number',
                        required: false,
                        name: 'phone-kg',
                        autocomplete: 'off',
                        class: 'w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-1 text-sm bg-white border-gray-300 focus:ring-purple-500 focus:border-purple-500'
                      }"
                      :dropdownOptions="{
                        showDialCodeInSelection: true,
                        showFlags: true,
                        showSearchBox: true
                      }"
                      :autoDefaultCountry="false"
                      defaultCountry="PK"
                      mode="international"
                    />
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label for="email-address-kg" class="block text-sm font-medium text-gray-700">Email address</label>
                    <input type="email" id="email-address-kg" v-model="knowledgeGraph.emailAddress" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                  <div>
                    <label for="street-address-kg" class="block text-sm font-medium text-gray-700">Street address</label>
                    <input type="text" id="street-address-kg" v-model="knowledgeGraph.streetAddress" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label for="locality-kg" class="block text-sm font-medium text-gray-700">Locality</label>
                    <input type="text" id="locality-kg" v-model="knowledgeGraph.locality" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                  <div>
                    <label for="administrative-area-kg" class="block text-sm font-medium text-gray-700">Administrative area</label>
                    <input type="text" id="administrative-area-kg" v-model="knowledgeGraph.administrativeArea" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label for="country-kg" class="block text-sm font-medium text-gray-700">Country</label>
                    <select id="country-kg" v-model="knowledgeGraph.country" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm rounded-md">
                      <option value="Pakistan">Pakistan</option>
                      <option value="United States">United States</option>
                      <option value="Canada">Canada</option>
                      <!-- Add more countries as needed -->
                    </select>
                  </div>
                  <div>
                    <label for="postal-code-kg" class="block text-sm font-medium text-gray-700">Postal code</label>
                    <input type="text" id="postal-code-kg" v-model="knowledgeGraph.postalCode" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label for="author-first-name-kg" class="block text-sm font-medium text-gray-700">Author first name</label>
                    <input type="text" id="author-first-name-kg" v-model="knowledgeGraph.authorFirstName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                  <div>
                    <label for="author-last-name-kg" class="block text-sm font-medium text-gray-700">Author last name</label>
                    <input type="text" id="author-last-name-kg" v-model="knowledgeGraph.authorLastName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Landing Page Preview Placeholder -->
        <div class="flex items-center justify-center bg-gray-100 rounded-lg p-6 h-full min-h-[300px] md:min-h-0">
          <div class="text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            <p class="mt-2 text-sm">Fill the input fields and generate a landing page for your business.</p>
          </div>
        </div>
      </div>
    </template>

    <template #footer>
      <div class="flex justify-between items-center w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <button
          @click="emitClose"
          type="button"
          class="px-6 py-2 rounded-lg text-gray-700 font-medium text-base"
        >
          Cancel
        </button>
        <button
          @click="generateLandingPage"
          type="submit"
          class="px-7 py-2 rounded-lg bg-purple-600 text-white font-semibold text-base hover:bg-purple-700 transition flex items-center"
        >
          Generate Landing Page
        </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from './Modal.vue'; // Assuming Modal.vue is in the same directory
import { VueTelInput } from 'vue-tel-input';
import 'vue-tel-input/vue-tel-input.css';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['update:modelValue', 'generate-landing-page']);

const formData = ref({
  pageName: '',
  city: '',
  servicesOffered: '',
  generateImagesWithAI: false,
  mainColorOption: 'surprise', // 'surprise' or 'custom'
  customColor: '#6B46C1', // Default purple color
  exampleWebsite: '',
  additionalInfo: '',
});

const knowledgeGraph = ref({
  businessName: 'Compilex Technologies',
  phoneNumber: '+92 317-6281399',
  emailAddress: 'compilextechnologies680@gmail.cc',
  streetAddress: 'Test Street Address',
  locality: 'Pakistan',
  administrativeArea: 'No',
  country: 'Pakistan',
  postalCode: '38000',
  authorFirstName: 'Ali',
  authorLastName: 'Ahmad',
});

const showKnowledgeGraph = ref(false); // State to control visibility of knowledge graph fields

const toggleKnowledgeGraph = () => {
  showKnowledgeGraph.value = !showKnowledgeGraph.value;
};

const generateLandingPage = () => {
  // Here you would gather all the data from formData and knowledgeGraph
  // and emit it or send it to an API to generate the landing page.
  const dataToSubmit = {
    ...formData.value,
    knowledgeGraph: knowledgeGraph.value,
  };
  console.log('Generating Landing Page with data:', dataToSubmit);
  emit('generate-landing-page', dataToSubmit);
  emitClose();
};

const emitClose = () => {
  emit('update:modelValue', false);
  // Optionally reset form data here if you want it cleared on close
  formData.value = {
    pageName: '',
    city: '',
    servicesOffered: '',
    generateImagesWithAI: false,
    mainColorOption: 'surprise',
    customColor: '#6B46C1',
    exampleWebsite: '',
    additionalInfo: '',
  };
  knowledgeGraph.value = {
    businessName: 'Compilex Technologies',
    phoneNumber: '+92 317-6281399',
    emailAddress: 'compilextechnologies680@gmail.cc',
    streetAddress: 'Test Street Address',
    locality: 'Pakistan',
    administrativeArea: 'No',
    country: 'Pakistan',
    postalCode: '38000',
    authorFirstName: 'Ali',
    authorLastName: 'Ahmad',
  };
  showKnowledgeGraph.value = false; // Reset knowledge graph visibility
};
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
</style>
