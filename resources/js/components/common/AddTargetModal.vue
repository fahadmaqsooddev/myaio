<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">Add Target Page</div>
      </div>
    </template>

    <div class="px-8 pb-6 pt-2 flex flex-col gap-6">
      <div>
        <label for="target-page-url" class="block text-sm font-medium text-gray-700 mb-2">
          Target Page URL (enter only the slug)
        </label>
        <input
          type="text"
          id="target-page-url"
          v-model="targetPageUrl"
          placeholder="alibaba.com/"
          class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
        />
      </div>

      <div>
        <label for="source-page-url" class="block text-sm font-medium text-gray-700 mb-2">
          Source Page URL (enter only the slug)
        </label>
        <input
          type="text"
          id="source-page-url"
          v-model="sourcePageUrl"
          placeholder="alibaba.com/"
          class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
        />
      </div>
    </div>

    <template #footer>
      <div class="flex justify-end gap-3 items-center w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <button
          @click="emitClose"
          type="button"
          class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base"
        >
          Cancel
        </button>
        <button
          @click="addPage"
          type="submit"
          class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
        >
          Add Page
        </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from './Modal.vue';
// CustomDropdown is no longer needed since we removed the previous content.
// import CustomDropdown from './CustomDropdown.vue'; // This line can be removed

const props = defineProps({
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue', 'pageAdded']); // Changed 'update-settings' to 'pageAdded'

// Reactive variables for the input fields
const targetPageUrl = ref('');
const sourcePageUrl = ref('');

function emitClose() {
  emit('update:modelValue', false);
  // Optionally clear fields when modal is closed
  targetPageUrl.value = '';
  sourcePageUrl.value = '';
}

function addPage() {
  // Basic validation
  if (targetPageUrl.value.trim() === '' || sourcePageUrl.value.trim() === '') {
    alert('Please enter both Target Page URL and Source Page URL.');
    return;
  }

  // Log the data (in a real app, you'd send this to your backend)
  console.log('Adding page:', {
    targetPage: targetPageUrl.value,
    sourcePage: sourcePageUrl.value,
  });

  // Emit an event with the data
  emit('pageAdded', {
    targetPage: targetPageUrl.value,
    sourcePage: sourcePageUrl.value,
  });

  // Close the modal after submission
  emitClose();
}
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
</style>