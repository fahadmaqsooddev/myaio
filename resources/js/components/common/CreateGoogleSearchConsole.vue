<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">Google Integration Settings</div>
      </div>
    </template>
    <div class="px-8 pb-0 pt-2 flex flex-col gap-6">
      <div class="flex items-center gap-4">
        <label for="location-dropdown" class="w-24 text-gray-700 font-medium">Location</label>
        <div class="flex-grow flex flex-col">
            <CountrySelector
            id="location-dropdown"
            :modelValue="selectedLocationCountry"
            @update:modelValue="handleLocationCountryUpdate"
            class="flex-grow"
            :enabledFlags="true"
            :enabledCountryCode="false"
            />
        </div>
      </div>

      <div class="flex items-center gap-4">
        <label for="gsc-property-dropdown" class="w-24 text-gray-700 font-medium">GSC Property</label>
        <div class="flex-grow flex flex-col">
          <CustomDropdown
            id="gsc-property-dropdown"
            :options="['Select Property', 'Property A', 'Property B']"
            :modelValue="'Select Property'"
          />
          <button class="flex items-center justify-start text-blue-600 font-semibold text-sm mt-2 hover:text-blue-700 transition">
            <svg
              class="mr-1 w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
              ></path>
            </svg>
            Connect new GSC account
          </button>
        </div>
      </div>

      <div class="flex items-start p-4 bg-blue-50 rounded-lg text-blue-800 text-sm">
        <svg
          class="w-5 h-5 mr-3 text-blue-600 flex-shrink-0"
          fill="currentColor"
          viewBox="0 0 20 20"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
            clip-rule="evenodd"
          ></path>
        </svg>
        <div>
          Only active Google Search Console (GSC) properties are displayed. If a website you need is missing,
          <a href="#" class="text-blue-600 hover:underline font-semibold">click here to locate and activate it.</a>
        </div>
      </div>
    </div>

    <template #footer>
      <div class="flex justify-end gap-3 items-center w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
        <button @click="updateSettings" class="px-7 py-2 rounded-lg bg-purple-600 text-white font-semibold text-base hover:bg-purple-700 transition">Update</button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from './Modal.vue';
import CustomDropdown from './CustomDropdown.vue';
import CountrySelector from './CountrySelector.vue'; // Keep this import

const props = defineProps({
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue', 'update-settings']);


function emitClose() {
  emit('update:modelValue', false);
}

function updateSettings() {
  // Logic for updating Google Integration settings would go here
  // Now you can use selectedLocationCountry.value to get the chosen location
  console.log('Updating Google Integration settings with location:', selectedLocationCountry.value.name);
  emitClose();
}
</script>

<style scoped>
    
</style>