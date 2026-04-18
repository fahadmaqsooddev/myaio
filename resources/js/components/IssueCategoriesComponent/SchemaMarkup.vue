<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Schema Markup</h2>
      <div class="flex items-center space-x-2">
        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-6" role="alert">
      <div class="flex items-center">
        <svg class="h-5 w-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
        </svg>
        <span class="block sm:inline text-sm">Schema is utilizing information about your business from the Knowledge Graph. <a href="#" class="font-bold underline">Click here to edit the data.</a></span>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <label for="organization-type" class="block text-sm font-medium text-gray-700 mb-2">Organization type</label>
          <div class="relative">
            <select
              id="organization-type"
              name="organization-type"
              class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
              v-model="selectedOrgType"
            >
              <option value="Organization">Organization</option>
              <option value="Airline">Airline</option>
              <option value="Animal Shelter">Animal Shelter</option>
              <option value="Archive Organization">Archive Organization</option>
              <option value="Automotive Business">Automotive Business</option>
              <option value="Child Care">Child Care</option>
              <option value="College Or University">College Or University</option>
              <option value="Consortium">Consortium</option>
              </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
              <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15 9.707V10a1 1 0 001 1h3a1 1 0 001-1V6a1 1 0 00-1-1h-3a1 1 0 00-1 1v.293L10 2.293 9.293 3l5 5z"/></svg>
            </div>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <button
            @click="toggleSchemaStatus"
            :class="{
              'bg-green-100 text-green-700 border-green-500': isSchemaDeployed,
              'bg-red-100 text-red-700 border-red-500': !isSchemaDeployed
            }"
            class="inline-flex items-center px-4 py-2 rounded-md font-semibold text-sm border hover:opacity-80 transition-opacity"
          >
            <svg
              :class="{ 'text-green-500': isSchemaDeployed, 'text-red-500': !isSchemaDeployed }"
              class="h-5 w-5 mr-2"
              fill="currentColor"
              viewBox="0 0 20 20"
            >
              <template v-if="isSchemaDeployed">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </template>
              <template v-else>
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </template>
            </svg>
            <span>{{ isSchemaDeployed ? 'Schema Deployed' : 'Schema Not Deployed' }}</span>
          </button>
        </div>
      </div>

      <div class="mb-4">
        <label for="schema-preview" class="block text-sm font-medium text-gray-700 mb-2">Schema preview</label>
        <textarea
          id="schema-preview"
          rows="10"
          class="block w-full p-3 border border-gray-300 rounded-md bg-gray-50 font-mono text-sm resize-none focus:outline-none focus:ring-blue-500 focus:border-blue-500"
          readonly
          v-model="schemaPreview"
        ></textarea>
      </div>

      </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const selectedOrgType = ref('Organization');
const isSchemaDeployed = ref(true); // Default to deployed as per screenshot

const schemaPreview = ref(''); // Initialize as empty, will be set by updateSchemaPreview

// Function to generate schema JSON based on selected type and deployment status
const generateSchemaJson = () => {
  let schema = {
    "@context": "https://schema.org",
    "@type": selectedOrgType.value,
    "name": "Alibaba", // Placeholder, ideally dynamic
    "url": "https://alibaba.com", // Placeholder, ideally dynamic
    "logo": "https://www.google.com/s2/favicons?sz=256&domain_url=https://alibaba.com", // Placeholder
    "sameAs": [
      // Add social media links or other profiles here
    ]
  };

  // You can add more complex logic here to adjust schema based on orgType or other factors
  if (!isSchemaDeployed.value) {
    // If not deployed, perhaps the schema JSON indicates it's a draft or a different type
    // For now, we'll just show a "not deployed" message, but in a real app, this might
    // involve removing certain properties or changing the @type to something like "Thing"
    // or just indicating a "draft" status if your backend supports it.
    return `{ "status": "Schema Not Deployed", "message": "This schema is currently not active on the website." }`;
  }

  // Prettify the JSON for display
  return JSON.stringify(schema, null, 2);
};

// Update the schema preview whenever selectedOrgType or isSchemaDeployed changes
const updateSchemaPreview = () => {
  schemaPreview.value = generateSchemaJson();
};

// Toggle the schema deployment status
const toggleSchemaStatus = () => {
  isSchemaDeployed.value = !isSchemaDeployed.value;
  updateSchemaPreview(); // Update preview after status change
};

// Watch for changes in selectedOrgType and isSchemaDeployed to update the preview
watch(selectedOrgType, updateSchemaPreview);
watch(isSchemaDeployed, updateSchemaPreview);


// Initial generation when the component mounts
updateSchemaPreview();
</script>

<style scoped>
/* You can add specific styles here if needed for this component */
</style>