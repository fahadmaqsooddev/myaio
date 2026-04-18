<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">AI Landing Page Builder</h2>
      <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm" @click="showModal = true">
        + Generate a page
      </button>
      <div class="flex items-center space-x-2">
        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="flex items-center mb-4 space-x-4">
        <label for="pages-search" class="sr-only">Search Pages</label>
        <div class="relative flex-grow">
          <input
            id="pages-search"
            type="text"
            placeholder="Pages"
            class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
            </svg>
          </div>
        </div>
        <div class="text-sm text-gray-500">
          AI Generation: 0 of 500
        </div>
        <button class="px-3 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded-md">All</button>
        <button class="px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-md">Deployed (0)</button>
        <button class="px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-md">Not Deployed (0)</button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PAGE TITLE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CITY</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WORDPRESS URL</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr>
              <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center h-48">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                  </svg>
                  <p class="mt-2">No data</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <span>0-0 of 0 results shown</span>
        <div class="flex items-center space-x-2">
          <button class="p-1 rounded-md border border-gray-300">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
          </button>
          <span class="px-2 py-1 border border-gray-300 rounded-md">1</span>
          <button class="p-1 rounded-md border border-gray-300">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
          </button>
          <select class="p-1 border border-gray-300 rounded-md text-xs">
            <option>10 / page</option>
          </select>
        </div>
      </div>
    </div>
  </div>
  <AILandingPageBuilderModal v-model="showModal"/>
</template>

<script setup>
  import { ref } from 'vue';
  import AILandingPageBuilderModal from '@/components/common/AILandingPageBuilderModal.vue';
  const showModal=ref(false);
// No specific reactive data or props needed for this static display for now
</script>

<style scoped>
/* You can add specific styles here if needed for this component */
</style>