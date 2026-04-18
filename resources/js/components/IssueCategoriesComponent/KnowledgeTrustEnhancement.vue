<template>
  <div class="knowledge-trust-enhancement p-5">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-semibold text-gray-800">Knowledge Based Trust and Factual Enhancement Issues <span class="text-sm font-normal text-gray-500 ml-2">No issues found</span></h3>
      <div class="flex items-center space-x-4">
        <label class="flex items-center text-sm text-gray-600">
          <input type="checkbox" v-model="hideCompliantPages" class="form-checkbox h-4 w-4 text-blue-600 rounded" />
          <span class="ml-2">Hide Compliant Pages</span>
        </label>
        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-thumbs-up"></i></button>
        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-thumbs-down"></i></button>
        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-cog"></i></button>
        <button class="px-3 py-1 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition">Refine Prompt</button>
      </div>
    </div>

    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center space-x-3 text-sm text-gray-700">
        <span class="font-medium">AI Generation: 0 of 500</span>
      </div>
      <div class="flex items-center space-x-2 text-sm font-medium">
        <span :class="['px-3 py-1 rounded-full', totalDeployed + totalNotDeployed === 0 ? 'bg-gray-200 text-gray-700' : 'bg-blue-600 text-white']">All ({{ totalDeployed + totalNotDeployed }})</span>
        <span :class="['px-3 py-1 rounded-full', totalDeployed === 0 ? 'bg-gray-200 text-gray-700' : 'bg-green-600 text-white']">Deployed ({{ totalDeployed }})</span>
        <span :class="['px-3 py-1 rounded-full', totalNotDeployed === 0 ? 'bg-gray-200 text-gray-700' : 'bg-red-600 text-white']">Not Deployed ({{ totalNotDeployed }})</span>
      </div>
    </div>

    <div class="flex items-center justify-between p-4 bg-white rounded-lg shadow mb-6">
      <div class="flex items-center space-x-3">
        <button class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition" @click="enableAll">Enable all in Category</button>
        <button class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition" @click="rollBackAll">Roll back all</button>
      </div>

      <div class="flex items-center flex-grow mx-4 max-w-sm border border-gray-300 rounded-md bg-white">
        <i class="fas fa-search text-gray-400 ml-3"></i>
        <input type="text" placeholder="NLP FAQ" v-model="searchTerm" class="w-full px-3 py-2 outline-none rounded-r-md" />
      </div>

      <div class="flex items-center space-x-3">
        <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition flex items-center" @click="showAddBulkPagesModal = true">
          <i class="fas fa-plus mr-2"></i> Add Bulk Pages <span class="ml-2 bg-blue-500 text-white text-xs px-2 py-1 rounded-full">Beta</span>
        </button>
        <button class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-200 transition">Bulk actions</button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="min-h-[200px] flex items-center justify-center p-6">
        <div v-if="isLoading" class="text-center">
          <div class="spinner-border text-blue-500" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="text-gray-500 mt-2">Loading issues...</p>
        </div>

        <div v-else-if="error" class="text-center text-red-500">
          <p>Error: {{ error.message }}</p>
          <button @click="fetchKnowledgeTrustIssues" class="mt-2 px-3 py-1 bg-blue-500 text-white rounded">Retry</button>
        </div>

        <div v-else-if="!filteredData || filteredData.length === 0" class="text-center">
          <img src="/images/no-data.png" alt="No data" class="mx-auto h-20 w-20 text-gray-400 opacity-60 mb-3" />
          <p class="text-gray-500">No data</p>
        </div>

        <div v-else class="w-full">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th v-for="column in tableColumns" :key="column.key" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  {{ column.label }}
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="(row, rowIndex) in paginatedData" :key="rowIndex">
                <td v-for="column in tableColumns" :key="column.key" class="px-6 py-4 whitespace-nowrap text-sm">
                  <template v-if="column.key === 'status'">
                    <span :class="{
                      'text-green-600': row[column.key] === '✅',
                      'text-yellow-600': row[column.key] === '⚠️',
                      'text-red-600': row[column.key] === '❌'
                    }">{{ row[column.key] }}</span>
                  </template>
                  <template v-else>
                    {{ row[column.key] }}
                  </template>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="flex justify-between items-center p-4 border-t border-gray-200 bg-gray-50">
        <span class="text-sm text-gray-700">{{ startIndex + 1 }}-{{ endIndex }} of {{ filteredData.length }} results shown</span>
        <div class="flex items-center space-x-2">
          <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">&lt;</button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white text-gray-700">{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= filteredData.length" class="px-3 py-1 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">&gt;</button>
        </div>
        <div>
          <select v-model="itemsPerPage" class="form-select px-3 py-1 border border-gray-300 rounded-md text-gray-700">
            <option value="10">10 / page</option>
            <option value="25">25 / page</option>
            <option value="50">50 / page</option>
          </select>
        </div>
      </div>
    </div>

    <AddBulkPagesModal v-model="showAddBulkPagesModal" @pagesUpdated="handlePagesUpdated" />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed, watch } from 'vue';
import AddBulkPagesModal from '@/components/common/AddBulkPagesModal.vue'; // Adjust path as needed based on your project structure

// Reactive data for the table
const knowledgeTrustIssues = ref([]);
const isLoading = ref(false);
const error = ref(null);
const hideCompliantPages = ref(false);
const searchTerm = ref('');
const showAddBulkPagesModal = ref(false);

// Dummy data for AI Generation/Deployment Status (replace with real data from API)
const totalDeployed = ref(0);
const totalNotDeployed = ref(0);

// Pagination state
const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

// Define columns based on p45.PNG
const tableColumns = [
  { key: 'status', label: 'STATUS' },
  { key: 'pageUrl', label: 'PAGE URL' },
  { key: 'targetKeywords', label: 'TARGET KEYWORDS' },
  { key: 'qa', label: 'Q&A' }, // Changed from 'terms' to 'qa'
  { key: 'schema', label: 'SCHEMA' }
];

// Dummy data for now, will be replaced by API call
const dummyData = [
  // Example data that would be fetched from an API
  // You can uncomment and expand this if you want some data to show initially
  /*
  { status: '❌', pageUrl: 'example.com/trust-issue-1', targetKeywords: 'product review', qa: 'Missing FAQs', schema: 'Product' },
  { status: '⚠️', pageUrl: 'example.com/factual-gap', targetKeywords: 'company history', qa: 'Outdated Info', schema: 'Organization' },
  { status: '✅', pageUrl: 'example.com/verified-content', targetKeywords: 'scientific article', qa: 'Comprehensive', schema: 'ScholarlyArticle' },
  */
];

// Simulate API call
const fetchKnowledgeTrustIssues = async () => {
  isLoading.value = true;
  error.value = null;
  try {
    await new Promise(resolve => setTimeout(resolve, 500));
    knowledgeTrustIssues.value = dummyData; // No data initially for exact p45.PNG match

    totalDeployed.value = knowledgeTrustIssues.value.filter(item => item.status === '✅').length;
    totalNotDeployed.value = knowledgeTrustIssues.value.filter(item => item.status === '❌' || item.status === '⚠️').length;

  } catch (err) {
    error.value = err;
    console.error("Failed to fetch knowledge trust issues:", err);
  } finally {
    isLoading.value = false;
  }
};

const filteredData = computed(() => {
  let data = knowledgeTrustIssues.value || [];

  if (hideCompliantPages.value) {
    data = data.filter(item => item.status === '❌' || item.status === '⚠️');
  }

  if (searchTerm.value) {
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    data = data.filter(item =>
      Object.values(item).some(value =>
        String(value).toLowerCase().includes(lowerSearchTerm)
      )
    );
  }
  return data;
});

// Pagination computed properties
const startIndex = computed(() => (currentPage.value - 1) * itemsPerPage.value);
const endIndex = computed(() => Math.min(startIndex.value + itemsPerPage.value, filteredData.value.length));
const paginatedData = computed(() => {
  return (filteredData.value || []).slice(startIndex.value, endIndex.value);
});

// Pagination methods
const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < filteredData.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

// Watch for changes in filteredData or itemsPerPage to reset currentPage
watch([filteredData, itemsPerPage], () => {
  currentPage.value = 1;
});

// Handle pages updated from the modal
function handlePagesUpdated(updatedPages) {
  console.log('Pages received from AddBulkPagesModal:', updatedPages);
  // Here, you would typically integrate these updatedPages into your
  // knowledgeTrustIssues.value or send them to your backend.
  // For demonstration, let's just make the dummy data reflect the new pages
  // if you want to see them immediately in the main table.
  // knowledgeTrustIssues.value = [...updatedPages]; // If you want to replace all
  // Or to just add the new ones to existing:
  // knowledgeTrustIssues.value = [...knowledgeTrustIssues.value, ...updatedPages];

  // Since p45.PNG shows "No data", we'll keep `knowledgeTrustIssues.value` empty by default.
  // You would fetch real data and manage it here.
}


// Lifecycle hook to fetch data on component mount
onMounted(() => {
  fetchKnowledgeTrustIssues();
});

// Actions for buttons
const enableAll = () => {
  alert('Enable all in Category clicked!');
  // Implement logic to enable all issues
};

const rollBackAll = () => {
  alert('Roll back all clicked!');
  // Implement logic to roll back all changes
};
</script>

<style scoped>
/* Base styling for the main container, matching the white background and shadow of the parent section */
.knowledge-trust-enhancement {
  background-color: #f3f4f6; /* Light gray background for the overall page */
  border-radius: 8px;
  min-height: 500px; /* Adjust as needed */
}

/* Header Section */
.header-section h3 {
  font-size: 1.5rem;
  font-weight: 600;
}

/* AI Summary & Deployment Status */
/* Styles for the "All", "Deployed", "Not Deployed" pills */
.bg-gray-200 { background-color: #e5e7eb; }
.text-gray-700 { color: #374151; }
.bg-blue-600 { background-color: #2563eb; }
.bg-green-600 { background-color: #10b981; }
.bg-red-600 { background-color: #ef4444; }

/* Action Bar */
.action-bar {
  background-color: #ffffff;
  border: 1px solid #e5e7eb;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.form-checkbox:checked {
  background-color: #2563eb; /* Tailwind blue-600 */
  border-color: #2563eb; /* Tailwind blue-600 */
}

/* Table Specific Styles */
.min-h-\[200px\] {
  min-height: 200px;
}

.spinner-border {
  display: inline-block;
  width: 2rem;
  height: 2rem;
  vertical-align: -0.125em;
  border: 0.25em solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  -webkit-animation: .75s linear infinite spinner-border;
  animation: .75s linear infinite spinner-border;
}
@keyframes spinner-border {
  to { transform: rotate(360deg); }
}

/* No data image styling */
.h-20 { height: 5rem; }
.w-20 { width: 5rem; }
.opacity-60 { opacity: 0.6; }

/* Table header text alignment and styling */
.min-w-full {
  min-width: 100%;
}

.table-auto {
  table-layout: auto;
}

/* Specific styling for status icons */
.text-green-600 { color: #10b981; } /* For ✅ */
.text-yellow-600 { color: #fbbf24; } /* For ⚠️ */
.text-red-600 { color: #ef4444; }   /* For ❌ */

/* Select dropdown arrow for pagination */
.form-select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3e%3cpath d='M7 7l3-3 3 3m0 6l-3 3-3-3' stroke='%239CA3AF' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3e%3c/svg%3e");
  background-position: right 0.5rem center;
  background-repeat: no-repeat;
  background-size: 1.5em 1.5em;
  padding-right: 2.5rem;
}
</style>