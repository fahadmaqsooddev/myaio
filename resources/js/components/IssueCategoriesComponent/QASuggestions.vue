<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">Q&A Suggestions</h2>
        <div class="relative">
          <select
            id="business-select-qa-suggestions"
            name="business-select-qa-suggestions"
            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
          >
            <option>Business: Test zulqarnain lab</option>
            <option>Another Business</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15 9.707V10a1 1 0 001 1h3a1 1 0 001-1V6a1 1 0 00-1-1h-3a1 1 0 00-1 1v.293L10 2.293 9.293 3l5 5z"/></svg>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-2">
        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="flex items-center space-x-4 mb-6">
      <div class="relative flex-grow-0 w-64">
        <input type="text" placeholder="Search Q&A" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
        </div>
      </div>

      <span class="text-sm font-medium text-gray-700">AI Generation: 0 of 500</span>

      <div class="flex space-x-2">
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-blue-100 text-blue-800 border border-blue-200">All</button>
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-white text-gray-700 border border-gray-300 hover:bg-gray-50">Posted</button>
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-white text-gray-700 border border-gray-300 hover:bg-gray-50">Not Posted</button>
      </div>

      <button class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004 12c0 2.21.894 4.21 2.342 5.658m-4.001-2.828A8.001 8.001 0 0120 12c0-2.21-.894-4.21-2.342-5.658"></path>
        </svg>
        Refresh
      </button>

      <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="showaddmodal =true">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Generate Q&As
      </button>

      <div class="flex items-center space-x-2">
        <label for="automated-qas-toggle" class="relative inline-flex items-center cursor-pointer">
          <input type="checkbox" id="automated-qas-toggle" class="sr-only peer" />
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
          <span class="ml-2 text-sm font-medium text-gray-700">Automated Q&As: Off</span>
          <span class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">Beta</span>
        </label>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="overflow-x-auto"> <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">QUESTION</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ANSWER</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CREATED BY</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DATE</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="qaSuggestions.length === 0">
              <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No data</p>
                </div>
              </td>
            </tr>
            <tr v-for="(qa, index) in paginatedQAs" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ qa.question }}
                <div class="flex items-center mt-1 space-x-2 text-blue-600">
                  <button @click="editQA(qa)" class="hover:text-blue-800">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zm-1.75 2.15l-4.243 4.243 1.414 1.414 4.243-4.243-1.414-1.414zM10 5a1 1 0 00-1 1v4a1 1 0 002 0V6a1 1 0 00-1-1zM4 11a1 1 0 011-1h4a1 1 0 010 2H5a1 1 0 01-1-1z"></path></svg>
                  </button>
                  <button @click="deleteQA(qa)" class="hover:text-blue-800">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                  </button>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ qa.answer }}
                <div class="flex items-center mt-1 space-x-2 text-blue-600">
                  <button @click="editQA(qa)" class="hover:text-blue-800">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zm-1.75 2.15l-4.243 4.243 1.414 1.414 4.243-4.243-1.414-1.414zM10 5a1 1 0 00-1 1v4a1 1 0 002 0V6a1 1 0 00-1-1zM4 11a1 1 0 011-1h4a1 1 0 010 2H5a1 1 0 01-1-1z"></path></svg>
                  </button>
                  <button @click="deleteQA(qa)" class="hover:text-blue-800">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                  </button>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ qa.createdBy }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ qa.date }}</td>
            </tr>
          </tbody>
        </table>
      </div> <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <div>
          {{ currentPageStart }}-{{ currentPageEnd }} of {{ totalResults }} results shown
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= qaSuggestions.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &gt;
          </button>
          <div class="relative">
            <select v-model="itemsPerPage" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>
  <QuestionAnswerModal v-model="showaddmodal"/>
</template>

<script setup>
import { ref, computed } from 'vue';
import QuestionAnswerModal from '@/components/common/QuestionAnswerModal.vue';

const qaSuggestions = ref([
  {
    question: "What's your current mood as you explore the vibrant tailoring options in Johr Town, Lahore?",
    answer: "I'm feeling excited and inspired as I discover the unique tailoring options in Johr Town!",
    createdBy: "MY AIO AI",
    date: "Scheduled fo" // Assuming this means "Scheduled for [Date]" or similar
  },
  {
    question: "How are you zulqarnain ?",
    answer: "I am fine, thanks",
    createdBy: "MY AIO AI",
    date: "Scheduled fo"
  },
  // Add more mock data as needed to test pagination
]);

const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

const totalResults = computed(() => qaSuggestions.value.length);

const paginatedQAs = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return qaSuggestions.value.slice(start, end);
});

const showaddmodal=ref(false);

const currentPageStart = computed(() => {
  if (qaSuggestions.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, qaSuggestions.value.length);
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < qaSuggestions.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const editQA = (qa) => {
  alert(`Editing Q: "${qa.question}"`);
  // Implement actual edit logic (e.g., open a modal)
};

const deleteQA = (qa) => {
  if (confirm(`Are you sure you want to delete this Q&A: "${qa.question}"?`)) {
    qaSuggestions.value = qaSuggestions.value.filter(item => item !== qa);
  }
};
</script>

<style scoped>
/* Add any specific styles for QASuggestions here if necessary */
</style>