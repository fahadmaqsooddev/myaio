<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">
          {{ isEditing ? 'Edit Custom HTML' : 'Add Custom HTML' }}
        </div>
        <div class="text-sm text-gray-500">Page: {{ rowData?.pageUrl || 'N/A' }}</div>
      </div>
    </template>

    <div class="p-8 pt-0">
      <div class="mb-4">
        <label for="header-html-input" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
          <i class="fas fa-chevron-up ml-2 text-gray-400"></i>
        </label>
        <textarea
          id="header-html-input"
          v-model="headerHtml"
          rows="7"
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 text-sm font-mono"
          placeholder="Enter your header HTML here"
        ></textarea>
      </div>

      <div class="mb-4">
        <label for="body-html-input" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
          Body HTML
          <i class="fas fa-chevron-up ml-2 text-gray-400"></i>
        </label>
        <textarea
          id="body-html-input"
          v-model="bodyHtml"
          rows="15"
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 text-sm font-mono"
          placeholder="Enter your body HTML here"
        ></textarea>
      </div>

      <div class="p-3 bg-blue-50 border border-blue-200 rounded-md flex items-center mb-4">
        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
        <span class="text-sm text-blue-800">Custom HTML will be deployed instantly to your page.</span>
      </div>

      <div class="flex justify-end space-x-3 mt-6">
        <button @click="emitClose"
          class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-100 transition">Cancel</button>
        <button @click="saveHtmlContent"
          class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition flex items-center">
          <i class="fas fa-paper-plane mr-2"></i> {{ isEditing ? 'Update & Deploy' : 'Add & Deploy' }}
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch, computed } from 'vue';
import Modal from '@/components/common/Modal.vue';

const props = defineProps({
  modelValue: Boolean, // Controls modal visibility
  initialHtmlContent: { // This now represents the combined HTML string passed from parent
    type: String,
    default: ''
  },
  rowData: { // To pass back context for which row to update in parent
    type: Object,
    default: null
  }
});

const emit = defineEmits(['update:modelValue', 'save-custom-html']);

const headerHtml = ref('');
const bodyHtml = ref('');

// Determines if the modal is in 'edit' mode (true) or 'add' mode (false)
const isEditing = computed(() => !!props.initialHtmlContent);

// Function to parse combined HTML into header and body parts
const parseHtml = (htmlString) => {
  const parser = new DOMParser();
  const doc = parser.parseFromString(htmlString, 'text/html');

  // Attempt to extract content from <head> for headerHtml
  const headContent = doc.head.innerHTML.trim();

  // Attempt to extract content from <body>. We specifically wrapped body content
  // in <div id="custom-body-content"> in saveHtmlContent.
  let bodyContent = '';
  const customBodyDiv = doc.body.querySelector('#custom-body-content');
  if (customBodyDiv) {
      bodyContent = customBodyDiv.innerHTML.trim();
  } else {
      // Fallback: if the specific div isn't found, try to get the whole body's content
      // This is less ideal as it might include other scripts/styles injected by the browser
      // but provides a fallback for older data or if the wrapper div was manually removed.
      bodyContent = doc.body.innerHTML.trim();
  }

  return {
    header: headContent,
    body: bodyContent
  };
};

// Watch for changes in initialHtmlContent prop to populate the textareas
watch(() => props.modelValue, (isOpen) => {
  if (isOpen) { // Only parse and set values when the modal opens
    if (props.initialHtmlContent) {
      const { header, body } = parseHtml(props.initialHtmlContent);
      headerHtml.value = header;
      bodyHtml.value = body;
    } else {
      headerHtml.value = '';
      bodyHtml.value = '';
    }
  }
}, { immediate: true }); // immediate: true ensures it runs on initial mount if modelValue is true

const emitClose = () => {
  emit('update:modelValue', false);
};

const saveHtmlContent = () => {
  // Combine header and body HTML back into a single string
  // Wrap body in a div with a specific ID for easier parsing later
  const combinedHtml = `${headerHtml.value}<div id="custom-body-content">${bodyHtml.value}</div>`;

  emit('save-custom-html', {
    html: combinedHtml,
    rowData: props.rowData
  });
  emitClose();
};
</script>

<style scoped>
/* No specific styles needed beyond Tailwind */
</style>