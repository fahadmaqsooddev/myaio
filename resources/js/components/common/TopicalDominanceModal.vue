<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="3xl" :closable="true">
    <template #header>
      <div class="pt-6 px-6 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">Add competitors to calculate Topical Dominance</div>
        <div class="text-sm text-gray-600 font-normal">
          Include at least one competitor to measure your site's Topical Dominance and see how it compares.
        </div>
      </div>
    </template>
    <form class="px-6 pb-0 pt-2 flex flex-col gap-4">
      <div v-for="(competitor, index) in competitors" :key="index" class="flex flex-col">
        <label :for="`competitor${index + 1}`" class="text-sm font-medium text-gray-700 mb-1">
          Competitor {{ index + 1 }}
        </label>
        <div class="flex items-center gap-2">
          <input
            type="url"
            :id="`competitor${index + 1}`"
            v-model="competitor.url"
            placeholder="https://www.example.com"
            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <button
            v-if="index !== 0"
            type="button"
            @click="removeCompetitor(index)"
            class="p-2 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 rounded-md"
            aria-label="Remove competitor"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>
      <button type="button" class="text-blue-600 text-sm font-medium self-start" @click="addCompetitor">
        + Add competitor
      </button>
    </form>
    <template #footer>
      <div class="flex justify-end gap-3 items-center w-full px-6 py-4 border-t border-gray-200">
        <button
          type="button"
          class="px-6 py-2 rounded-lg bg-white text-gray-700 font-medium text-base border border-gray-300 hover:bg-gray-50 transition"
          @click="handleCancel"
        >
          Cancel
        </button>
        <button
          type="button"
          class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
          @click="analyzeTopicalDominance"
        >
          Analyze Topical Dominance
        </button>
      </div>
    </template>
  </Modal>

  <AnalyzingModal :modelValue="showAnalyzingModal" />
</template>

<script setup>
import { ref } from 'vue';
import Modal from './Modal.vue'; // Your base Modal component
import AnalyzingModal from './AnalyzingModal.vue'; // The new loading modal component

const props = defineProps({
  modelValue: Boolean, // Controls visibility of the main modal
});

const emit = defineEmits(['update:modelValue', 'analyze-topical-dominance', 'analysis-complete']);

const defaultCompetitorsState = [{ url: 'https://www.google.com' }];
const competitors = ref([...defaultCompetitorsState]);

// New state variable to control the visibility of the analyzing modal
const showAnalyzingModal = ref(false);

function resetCompetitors() {
  competitors.value = [...defaultCompetitorsState];
}

function emitClose() {
  emit('update:modelValue', false);
}

function handleCancel() {
  resetCompetitors();
  emitClose();
}

function addCompetitor() {
  competitors.value.push({ url: '' });
}

function removeCompetitor(index) {
  competitors.value.splice(index, 1);
}

async function analyzeTopicalDominance() {
  const validCompetitors = competitors.value.filter(comp => comp.url.trim() !== '').map(comp => comp.url);

  if (validCompetitors.length === 0) {
    alert('Please add at least one competitor URL to analyze.');
    return;
  }

  // 1. Close the input modal
  emitClose();

  // 2. Show the analyzing modal
  showAnalyzingModal.value = true;

  try {
    // 3. Simulate an asynchronous analysis process (e.g., API call)
    await new Promise(resolve => setTimeout(resolve, 3000)); // Simulate 3 seconds of analysis

    console.log('Analysis complete for:', validCompetitors);
    // This is the signal for the parent to display the graph
    emit('analysis-complete', {
      competitors: validCompetitors,
      // In a real app, you would include the actual graph data here:
      // graphData: { /* actual data your charting library needs */ }
    });

  } catch (error) {
    console.error("Error during topical dominance analysis:", error);
    // Handle errors (e.g., show an error message modal)
  } finally {
    // 4. Hide the analyzing modal regardless of success or failure
    showAnalyzingModal.value = false;

    // 5. Reset input fields after analysis (optional, based on desired flow)
    resetCompetitors();
  }
}
</script>

<style scoped>
/* Any specific styles for this component can go here */
</style>