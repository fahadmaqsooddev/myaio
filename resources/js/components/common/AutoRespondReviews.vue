<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div>
        <h3 class="text-xl font-bold text-gray-900">Auto respond to reviews</h3>
        <p class="text-sm text-gray-500">Test zulqarnain lab</p>
      </div>
    </template>

    <template #default>
      <!-- General AI Settings Section -->
      <div class="mb-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">General AI Settings</h4>

        <!-- Do not auto-reply toggle and time limit option -->
        <div class="flex items-center justify-between mb-4">
          <label for="auto-reply-toggle" class="text-base font-medium text-gray-700">Do not auto-reply to reviews older than:</label>
          <div class="flex items-center space-x-2">
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="settings.doNotReplyOlder" id="auto-reply-toggle" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-gray-300 after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
            </label>
            <select v-if="settings.doNotReplyOlder" v-model="settings.timeLimit" class="block pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">Select time limit</option>
              <option value="1_day">1 Day</option>
              <option value="7_days">7 Days</option>
              <option value="30_days">30 Days</option>
              <option value="90_days">90 Days</option>
              <option value="365_days">365 Days</option>
            </select>
          </div>
        </div>

        <!-- Tone of voice, Length, Language dropdowns -->
        <div class="grid grid-cols-3 gap-4 mb-4">
          <div>
            <label for="tone-of-voice" class="block text-sm font-medium text-gray-700">Tone of voice:</label>
            <select v-model="settings.toneOfVoice" id="tone-of-voice" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="Professional">Professional</option>
              <option value="Friendly">Friendly</option>
              <option value="Casual">Casual</option>
              <option value="Formal">Formal</option>
            </select>
          </div>
          <div>
            <label for="length" class="block text-sm font-medium text-gray-700">Length:</label>
            <select v-model="settings.length" id="length" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="Short">Short</option>
              <option value="Medium">Medium</option>
              <option value="Long">Long</option>
            </select>
          </div>
          <div>
            <label for="language" class="block text-sm font-medium text-gray-700">Language:</label>
            <select v-model="settings.language" id="language" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="English">English</option>
              <option value="Spanish">Spanish</option>
              <option value="French">French</option>
            </select>
          </div>
        </div>

        <!-- Do not include input -->
        <div class="mb-4">
          <label for="do-not-include" class="block text-sm font-medium text-gray-700">Do not include:</label>
          <input type="text" v-model="settings.doNotInclude" id="do-not-include" placeholder="Enter terms to exclude, separated by commas..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
        </div>

        <!-- Company info textarea -->
        <div class="mb-6">
          <label for="company-info" class="block text-sm font-medium text-gray-700">Company info:</label>
          <textarea v-model="settings.companyInfo" id="company-info" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
        </div>
      </div>

      <!-- Which reviews you want to reply to? Section -->
      <div class="mb-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Which reviews you want to reply to?</h4>
        <div class="space-y-3">
          <div v-for="star in [5, 4, 3, 2, 1]" :key="star" class="flex items-center justify-between">
            <div class="flex items-center">
              <span class="text-sm font-medium text-gray-700 mr-2">{{ star }} Star</span>
              <span v-for="n in 5" :key="n" :class="{'text-yellow-400': n <= star, 'text-gray-300': n > star}">
                ★
              </span>
            </div>
            <select v-model="replyActions[star]" class="block w-1/2 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="Do nothing">Do nothing</option>
              <option value="Generate and auto-reply">Generate and auto-reply</option>
              <option value="Generate suggestions">Generate suggestions</option>
            </select>
          </div>
        </div>
      </div>
    </template>

    <template #footer>
      <button
        @click="emitClose"
        type="button"
        class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base"
      >
        Cancel
      </button>
      <button
        @click="updateSettings"
        type="submit"
        class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
      >
        Update
      </button>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch } from 'vue';
import Modal from './Modal.vue'; // Import the Modal component

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  }
});

// Added 'turn-off-automated-replies' to the emitted events
const emit = defineEmits(['update:modelValue', 'update-settings', 'turn-off-automated-replies']);

const settings = ref({
  doNotReplyOlder: false,
  timeLimit: '', // New property for the time limit dropdown
  toneOfVoice: 'Professional',
  length: 'Medium',
  language: 'English',
  doNotInclude: '',
  companyInfo: '',
});

const replyActions = ref({
  5: 'Do nothing',
  4: 'Do nothing',
  3: 'Do nothing',
  2: 'Do nothing',
  1: 'Do nothing',
});

// Function to close the modal
const emitClose = () => {
  emit('update:modelValue', false);
};

// Function to handle updating settings
const updateSettings = () => {
  // Here you would typically send the settings and replyActions to a backend or parent component
  console.log('Updated Settings:', settings.value);
  console.log('Updated Reply Actions:', replyActions.value);
  emit('update-settings', { settings: settings.value, replyActions: replyActions.value });
  emit('turn-off-automated-replies'); // Emit event to turn off the main toggle
  emitClose();
};

// Watch for changes in modelValue to reset or load data if needed
watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    // Optionally load existing settings here if they come from a parent component or API
    console.log('Modal opened, ready to load settings if any.');
  }
});
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
</style>
