<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Topical Maps and Supplemental Content</h2>
      <button class="bg-purple-600 text-white px-4 py-2 rounded-md font-semibold text-sm">Generate in Bulk</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div
        v-if="pillarPagesData.length === 0"
        class="bg-white rounded-lg shadow-md p-6 border border-gray-200"
      >
        <h3 class="text-lg font-semibold text-gray-800 mb-3">Create topical maps from GSC Data</h3>
        <p class="text-gray-600 mb-4 text-sm">
          Create Topical Maps based on the accurate keyword data coming from the Google Search Console.
        </p>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm" @click="showGSCModal=true">Connect Google Search Console</button>
      </div>
      <div v-else></div>

      <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-3">Add a Pillar Page & Target Keyword</h3>
        <p class="text-gray-600 mb-4 text-sm">
          Alternatively you can provide pairs of Pillar Pages and Target Keywords to create detailed topical maps on the subject.
        </p>
        <button class="bg-gray-800 text-white px-4 py-2 rounded-md font-semibold text-sm" @click="openCreateModal">Create Topical Map</button>
      </div>
    </div>

    <div v-if="pillarPagesData.length > 0" class="mt-8 bg-white rounded-lg shadow-md border border-gray-200">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Added Pillar Pages</h3>
      </div>
      <div class="flex flex-col">
        <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Pillar Page URL
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Target Keyword
                    </th>
                    <th scope="col" class="relative px-6 py-3">
                      <span class="sr-only">Actions</span>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="(page, index) in pillarPagesData" :key="index">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900">{{ page.url }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-500">{{ page.keyword }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <button @click="editTopicalMap(page, index, 'choose_a_topic')" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit Topical Map</button>
                      <button @click="editTopicalMap(page, index, 'ai_writing_settings')" class="text-blue-600 hover:text-blue-900 mr-4">AI Settings</button>
                      <button @click="deletePillarPage(index)" class="text-red-600 hover:text-red-900">Delete</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="mt-8 p-10 bg-white rounded-lg shadow-md border border-gray-200 text-center text-gray-500 text-md">
      Select a recommendation to view details here.
    </div>

    <GoogleSearchConsoleModal v-model="showGSCModal"/>
    <TopicalMapsModal
      v-model="showTopicalMapsModal"
      @add-pillar-page="handleAddPillarPage"
      @update-pillar-page="handleUpdatePillarPage"
      :initialPillarPages="pillarPagesData"
      :editingTopicalMapData="editingTopicalMap"
      :initialActiveTab="initialModalTab" />
  </div>
</template>

<script setup>
import GoogleSearchConsoleModal from '@/components/common/CreateGoogleSearchConsole.vue';
import TopicalMapsModal from '@/components/common/TopicalMapsModal.vue';
import { ref } from 'vue';

const showGSCModal = ref(false);
const showTopicalMapsModal = ref(false);
const pillarPagesData = ref([]); // This array will store your pillar page URLs and keywords
const editingTopicalMap = ref(null); // Will hold the data of the map being edited, or null for new
const initialModalTab = ref('choose_a_topic'); // NEW: Controls which tab opens in the modal

// Function to open the modal for creating a new topical map
const openCreateModal = () => {
  editingTopicalMap.value = null; // Clear any existing edit data
  initialModalTab.value = 'choose_a_topic'; // Always open to step 1 for new creation
  showTopicalMapsModal.value = true;
};

// Handler for when the TopicalMapsModal emits 'add-pillar-page'
const handleAddPillarPage = (newPillarPage) => {
  console.log('Parent: handleAddPillarPage triggered. New data:', newPillarPage);
  if (newPillarPage && newPillarPage.url && newPillarPage.keyword) {
    pillarPagesData.value.push(newPillarPage);
    console.log('Parent: pillarPagesData after add:', pillarPagesData.value);
  } else {
    console.log('Parent: Received invalid newPillarPage data.');
  }
  // Optionally, you might want to close the modal after adding
  // showTopicalMapsModal.value = false;
};

// Handler for when the TopicalMapsModal emits 'update-pillar-page'
const handleUpdatePillarPage = ({ updatedData, originalIndex }) => {
  console.log('Parent: handleUpdatePillarPage triggered. Updated data:', updatedData, 'Original index:', originalIndex);
  if (originalIndex !== -1 && pillarPagesData.value[originalIndex]) {
    pillarPagesData.value[originalIndex] = { ...updatedData }; // Update the item in the array
    console.log('Parent: pillarPagesData after update:', pillarPagesData.value);
  } else {
    console.log('Parent: Could not update item. Invalid index or data.');
  }
  showTopicalMapsModal.value = false; // Close modal after update
  editingTopicalMap.value = null; // Clear editing state
};

// Function to open the modal for editing an existing topical map
// Added a new parameter `tabToOpen`
const editTopicalMap = (page, index, tabToOpen) => {
  console.log('Parent: Edit button clicked. Page:', page, 'Index:', index, 'Tab to open:', tabToOpen);
  // Pass a copy of the page data along with its original index for updating later
  editingTopicalMap.value = { ...page, originalIndex: index };
  initialModalTab.value = tabToOpen; // Set the initial tab
  showTopicalMapsModal.value = true;
};

// Function to delete a topical map
const deletePillarPage = (index) => {
  if (confirm(`Are you sure you want to delete ${pillarPagesData.value[index].url}?`)) {
    pillarPagesData.value.splice(index, 1);
    console.log('Parent: Item deleted. pillarPagesData:', pillarPagesData.value);
  }
};
</script>

<style scoped>
/* You can add specific styles here if needed for this component */
</style>