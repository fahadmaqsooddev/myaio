<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="4xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">Add & Manage Pages</div>
        <p class="text-sm text-gray-500">
          {{ addedPages.length }} page included in this table can be optimized for Semantic Analysis module.
        </p>
      </div>
    </template>

    <div class="px-8 pb-6 pt-2 flex flex-col gap-6">
      <div class="flex items-end gap-3">
        <div class="flex-1">
          <label for="page-url" class="block text-sm font-medium text-gray-700 sr-only">
            PAGE URL
          </label>
          <input
            type="text"
            id="page-url"
            v-model="pageUrl"
            placeholder="abc.com/"
            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
        </div>

        <div class="flex-1">
          <label for="target-keywords" class="block text-sm font-medium text-gray-700 sr-only">
            TARGET KEYWORDS
          </label>
          <input
            type="text"
            id="target-keywords"
            v-model="targetKeywords"
            placeholder="Up to 3 keywords, divided by commas"
            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <p v-if="showKeywordWarning" class="mt-1 text-sm text-red-600">Please add keywords.</p>
        </div>

        <button
          @click="addPageEntry"
          type="button"
          class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
        >
          Add
        </button>
        <button
          @click="clearCurrentEntry"
          type="button"
          class="p-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition"
        >
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="border rounded-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                PAGE URL
                <button class="ml-2 text-gray-400 hover:text-gray-900" @click="addPageEntryFromHeader">
                  + Add Page
                </button>
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                TARGET KEYWORDS
              </th>
              <th scope="col" class="relative px-6 py-3">
                <span class="sr-only">Delete</span>
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="addedPages.length === 0">
              <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                  </svg>
                  <span class="mt-2 block text-sm font-medium text-gray-900">No data</span>
                </div>
              </td>
            </tr>
            <tr v-for="(page, index) in addedPages" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                {{ page.pageUrl }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ page.targetKeywords.join(', ') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="removePageEntry(index)" class="text-red-600 hover:text-red-900">
                  <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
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
          @click="updatePages"
          type="submit"
          class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
        >
          Update pages
        </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from './Modal.vue'; // Assuming Modal.vue is in the same directory

const props = defineProps({
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue', 'pagesUpdated']);

const pageUrl = ref('');
const targetKeywords = ref('');
const showKeywordWarning = ref(false);

const addedPages = ref([]); // This will hold the list of pages with their keywords

function emitClose() {
  emit('update:modelValue', false);
  // Clear fields and added pages when modal is closed
  pageUrl.value = '';
  targetKeywords.value = '';
  showKeywordWarning.value = false;
  addedPages.value = [];
}

function clearCurrentEntry() {
  pageUrl.value = '';
  targetKeywords.value = '';
  showKeywordWarning.value = false;
}

function addPageEntry() {
  if (pageUrl.value.trim() === '') {
    alert('Please enter a Page URL.');
    return;
  }
  if (targetKeywords.value.trim() === '') {
    showKeywordWarning.value = true;
    return;
  } else {
    showKeywordWarning.value = false;
  }

  const keywordsArray = targetKeywords.value.split(',').map(keyword => keyword.trim()).filter(Boolean);

  // Add the new page entry to our local array (simulating a table row)
  addedPages.value.push({
    pageUrl: pageUrl.value,
    targetKeywords: keywordsArray,
  });

  // Clear the input fields after adding
  clearCurrentEntry();
}

// Function to handle the "+ Add Page" button in the header
function addPageEntryFromHeader() {
  // This function is called when "+ Add Page" in the table header is clicked.
  // In a full implementation, this might add an empty, editable row to the table.
  // For this example, we'll just log a message.
  console.log('Clicked "+ Add Page" from header. Use the input fields below to add a new page.');
}

function removePageEntry(index) {
  addedPages.value.splice(index, 1);
}

function updatePages() {
  // In a real application, you would send 'addedPages.value' to your backend
  console.log('Updating all pages:', addedPages.value);
  emit('pagesUpdated', addedPages.value); // Emit event with all added pages
  emitClose(); // Close the modal after updating
}
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
</style>