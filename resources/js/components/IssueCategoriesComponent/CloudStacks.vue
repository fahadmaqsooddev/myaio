<template>
  <div class="p-6">
    <div class="flex justify-between items-start mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Cloud Stacks</h2>

      <div class="flex items-center space-x-4">
        <div class="flex items-center text-gray-700 text-sm">
          <span class="mr-2 whitespace-nowrap">HyperDrive Credits: 0/10</span>
          <button class="text-gray-400 hover:text-gray-600 focus:outline-none mr-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 11-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18H15a2 2 0 002-2V7.833a2 2 0 00-.59-1.42l-2.066-2.065A2 2 0 0012.16 4H8.333a2 2 0 00-2 2v4.333z" />
            </svg>
          </button>
          <button class="text-gray-400 hover:text-gray-600 focus:outline-none mr-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180" viewBox="0 0 20 20" fill="currentColor">
              <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 11-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18H15a2 2 0 002-2V7.833a2 2 0 00-.59-1.42l-2.066-2.065A2 2 0 0012.16 4H8.333a2 2 0 00-2 2v4.333z" />
            </svg>
          </button>
          <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-.583A3.001 3.001 0 017 8a3 3 0 014.167-2.867.5.5 0 00.045-.098l-.071-.165A1 1 0 1110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-2">
        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
        </svg>
        <input type="text" placeholder="Cloud Stacks" class="border-b border-gray-300 focus:outline-none focus:border-blue-500 pb-1 text-gray-700 text-sm"/>
        <svg class="w-4 h-4 text-gray-400 rotate-90" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </div>

      <div class="flex items-center space-x-4">
        <button
          class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center"
          @click="addNewRow"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Add Stack (15 credits)
        </button>

        <button
          class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-semibold text-sm flex items-center hover:bg-gray-300 transition"
          @click="exportData"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H5a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2z"></path>
          </svg>
          Export
        </button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Target Page
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Target Keyword
            </th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Cloud Stack Status
            </th>
            <th scope="col" class="relative px-6 py-3">
              <span class="sr-only">Actions</span>
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-if="showNewRow">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              <input
                type="text"
                v-model="newRowData.targetPage"
                placeholder="Enter the Page URL here..."
                class="block w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              />
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              <input
                type="text"
                v-model="newRowData.targetKeyword"
                placeholder="Enter the Target Keyword here..."
                class="block w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              />
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <div class="flex gap-2">
                <button
                  @click="saveNewRow"
                  class="px-3 py-1 bg-green-500 text-white rounded-md text-xs font-medium hover:bg-green-600"
                >
                  Add Page
                </button>
                <button
                  @click="cancelNewRow"
                  class="px-3 py-1 bg-red-500 text-white rounded-md text-xs font-medium hover:bg-red-600"
                >
                  X
                </button>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
            </td>
          </tr>

          <tr v-for="stack in cloudStacks" :key="stack.id">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">
              <a :href="stack.targetPage" target="_blank" rel="noopener noreferrer" class="hover:underline">{{ stack.targetPage }}</a>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              {{ stack.targetKeyword }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              <div class="flex gap-2 items-center">
                <span
                  :class="{
                    'bg-green-100 text-green-800': stack.status === 'Deployed',
                    'bg-yellow-100 text-yellow-800': stack.status === 'Processing',
                    'bg-blue-100 text-blue-800': stack.status === 'AI Generated',
                    'bg-red-100 text-red-800': stack.status === 'Error'
                  }"
                  class="px-2 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ stack.status }}
                </span>
                <button
                  v-if="stack.status === 'AI Generated'"
                  @click="deployStack(stack.id)"
                  class="px-3 py-1 bg-blue-600 text-white rounded-md text-xs font-medium hover:bg-blue-700"
                >
                  AI Generate Content
                </button>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <div class="relative">
                <button @click="toggleDropdown(stack.id)" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z"></path>
                  </svg>
                </button>
                <div v-if="activeDropdown === stack.id" @click.away="activeDropdown = null" class="absolute right-0 mt-0 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                  <a href="#" @click.prevent="deleteStack(stack.id)" class="block px-4 py-2 text-sm text-red-700 hover:bg-red-100">Delete</a>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="flex items-center justify-between mt-4 text-sm text-gray-600">
      <span>1-1 of {{ cloudStacks.length }} results shown</span>
      <div class="flex items-center space-x-2">
        <button class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100">
          &lt;
        </button>
        <button class="px-3 py-1 border border-blue-500 bg-blue-50 text-blue-700 rounded-md">
          1
        </button>
        <button class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100">
          &gt;
        </button>
        <select class="px-2 py-1 border border-gray-300 rounded-md">
          <option>10 / page</option>
          <option>20 / page</option>
        </select>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const cloudStacks = ref([
  {
    id: 1,
    targetPage: "https://abc.com/",
    targetKeyword: "test",
    status: "AI Generated",
  },
]);

const activeDropdown = ref(null);
const showNewRow = ref(false);
const newRowData = ref({
  targetPage: '',
  targetKeyword: '',
});

const toggleDropdown = (stackId) => {
  if (activeDropdown.value === stackId) {
    activeDropdown.value = null;
  } else {
    activeDropdown.value = stackId;
  }
};

const addNewRow = () => {
  showNewRow.value = true;
  newRowData.value = { targetPage: '', targetKeyword: '' };
};

const saveNewRow = () => {
  if (!newRowData.value.targetPage || !newRowData.value.targetKeyword) {
    console.log('Validation Error: Please enter both Target Page and Target Keyword.');
    return;
  }

  const newId = cloudStacks.value.length > 0
    ? Math.max(...cloudStacks.value.map(s => s.id)) + 1
    : 1;

  cloudStacks.value.push({
    id: newId,
    targetPage: newRowData.value.targetPage,
    targetKeyword: newRowData.value.targetKeyword,
    status: 'Processing',
  });

  showNewRow.value = false;
  console.log('New row added successfully!', cloudStacks.value);
};

const cancelNewRow = () => {
  showNewRow.value = false;
  newRowData.value = { targetPage: '', targetKeyword: '' };
};

const deleteStack = (stackId) => {
  if (confirm('Are you sure you want to delete this Cloud Stack?')) {
    cloudStacks.value = cloudStacks.value.filter(stack => stack.id !== stackId);
    console.log('Cloud Stack deleted.');
  }
  activeDropdown.value = null;
};

const deployStack = (stackId) => {
  console.log(`AI Generating Content for Cloud Stack with ID: ${stackId}`);
  const stack = cloudStacks.value.find(s => s.id === stackId);
  if (stack) {
    stack.status = 'Deployed';
  }
};

const exportData = () => {
  if (cloudStacks.value.length === 0) {
    console.log('No data to export.');
    return;
  }

  const headers = ['ID', 'Target Page', 'Target Keyword', 'Status'];
  const rows = cloudStacks.value.map(stack => [
    stack.id,
    stack.targetPage,
    stack.targetKeyword,
    stack.status
  ]);

  const csvContent = [
    headers.join(','),
    ...rows.map(e => e.join(','))
  ].join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  if (link.download !== undefined) {
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'cloud_stacks_data.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    console.log('Data exported successfully!');
  } else {
    console.log('Your browser does not support downloading files directly. Please copy the data manually.');
    console.log(csvContent);
  }
};
</script>

<style scoped>
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border-width: 0;
}
</style>