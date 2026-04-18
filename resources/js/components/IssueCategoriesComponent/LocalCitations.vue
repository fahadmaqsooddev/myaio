<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">Local Citations</h2>
        <div class="relative">
          <select
            id="business-select-local-citations"
            name="business-select-local-citations"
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

      <div class="flex items-center space-x-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="showModal=true">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          New Submission
        </button>
        <div class="flex items-center space-x-2">
          <button class="text-gray-400 hover:text-gray-600">👍</button>
          <button class="text-gray-400 hover:text-gray-600">👎</button>
          <button class="text-gray-400 hover:text-gray-600">🔗</button>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
        <IssueDetailTable
            :tablesData="localCitationsData"
            :hasEnableAll="false"
            :hasRollbackAll="false"
        />
    </div>
  </div>
  <NewSubmissionModal v-model="showModal"/>
</template>

<script setup>
import { ref } from 'vue';
import IssueDetailTable from '@/components/common/IssueDetailTable.vue'; // Import the reusable component
import NewSubmissionModal from '@/components/common/NewSubmissionModal.vue';
const showModal=ref(false);
const localCitationsData = ref([
  {
    columns: [
      { key: 'business', label: 'BUSINESS' },
      { key: 'status', label: 'STATUS' },
      { key: 'dataAggregator', label: 'DATA AGGREGATOR' },
      { key: 'citations', label: 'CITATIONS' },
      { key: 'amount', label: 'AMOUNT' },
      { key: 'submittedOn', label: 'SUBMITTED ON' }
    ],
    data: [
      // Example data (you would fetch this from your backend)
      // {
      //   business: 'Test zulqarnain lab',
      //   status: 'Active',
      //   dataAggregator: 'BrightLocal',
      //   citations: 50,
      //   amount: '$250',
      //   submittedOn: '2024-01-15'
      // },
      // {
      //   business: 'Test zulqarnain lab',
      //   status: 'Pending',
      //   dataAggregator: 'Moz Local',
      //   citations: 10,
      //   amount: '$50',
      //   submittedOn: '2024-03-01'
      // }
    ],
    // The pageTitleLabel is not strictly necessary for this view as there's no search/filter bar for it.
    // However, keeping it null or an empty string is fine.
    pageTitleLabel: '',
    customTableButtons: [], // No custom buttons within the table for now as per p17.PNG
    hasFilterBar: false, // Explicitly hide the filter bar if not needed
  }
]);
</script>

<style scoped>
/* Add any specific styles for LocalCitations here if necessary */
</style>