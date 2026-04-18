<template>
  <div class="semantic-kg-optimization">
    <div class="header-section">
      <h3>Semantic Analysis and Knowledge Graph Optimization Issues</h3>
      <div class="header-actions">
        <label class="checkbox-container">
          <input type="checkbox" v-model="hideCompliantPages" />
          Hide Compliant Pages
        </label>
        <button class="icon-button"><i class="fas fa-thumbs-up"></i></button>
        <button class="icon-button"><i class="fas fa-thumbs-down"></i></button>
        <button class="icon-button"><i class="fas fa-cog"></i></button>
      </div>
    </div>

    <div class="ai-summary">
      <span class="ai-generation-status">AI Generation: 0 of 500</span>
      <div class="deployment-status">
        <span class="status-item active">All ({{ totalDeployed + totalNotDeployed }})</span>
        <span class="status-item deployed">Deployed ({{ totalDeployed }})</span>
        <span class="status-item not-deployed">Not Deployed ({{ totalNotDeployed }})</span>
      </div>
    </div>

    <div class="action-bar">
      <button class="btn btn-success" @click="enableAll">Enable all in Category</button>
      <button class="btn btn-secondary" @click="rollBackAll">Roll back all</button>

      <div class="search-input">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="NLP Terms & Schema" v-model="searchTerm" />
      </div>

      <button class="btn btn-primary btn-add-bulk" @click="showAddBulkPagesModal = true">
        <i class="fas fa-plus"></i> Add Bulk Pages <span class="beta-tag">Beta</span>
      </button>

      <button class="btn btn-info bulk-actions-btn">Bulk actions</button>
    </div>

    <div class="custom-table-container">
      <div class="table-header-info">
        <span>{{ issuesFoundText }}</span>
        <div class="pagination-controls-top">
        </div>
      </div>

      <div v-if="isLoading" class="loading-overlay">
        <div class="spinner"></div>
        <p>Loading issues...</p>
      </div>

      <div v-else-if="error" class="error-message">
        <p>Error: {{ error.message }}</p>
        <button @click="fetchSemanticKGIssues">Retry</button>
      </div>

      <div v-else-if="!filteredData || filteredData.length === 0" class="no-data">
        <img src="/images/no-data.png" alt="No data" class="no-data-icon" />
        <p>No data</p>
      </div>

      <div v-else class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th v-for="column in tableColumns" :key="column.key">
                {{ column.label }}
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, rowIndex) in paginatedData" :key="rowIndex">
              <td v-for="column in tableColumns" :key="column.key">
                <template v-if="column.key === 'status'">
                  <span :class="{
                    'status-icon': true,
                    'status-green': row[column.key] === '✅',
                    'status-yellow': row[column.key] === '⚠️',
                    'status-red': row[column.key] === '❌'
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

      <div class="pagination-container">
        <span class="results-info">{{ startIndex + 1 }}-{{ endIndex }} of {{ filteredData.length }} results shown</span>
        <div class="pagination-controls">
          <button @click="prevPage" :disabled="currentPage === 1">&lt;</button>
          <span>{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= filteredData.length">&gt;</button>
        </div>
        <div class="items-per-page">
          <select v-model="itemsPerPage">
            <option value="10">10 / page</option>
            <option value="25">25 / page</option>
            <option value="50">50 / page</option>
          </select>
        </div>
      </div>
    </div>

    <AddBulkPagesModal v-model="showAddBulkPagesModal" />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed, watch } from 'vue'; // <--- ADD 'watch' HERE
import AddBulkPagesModal from '@/components/common/AddBulkPagesModal.vue'; // You'll need to create this modal component

// Reactive data for the table
const semanticKGIssues = ref([]);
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

const issuesFoundText = computed(() => {
  if (isLoading.value) return 'Loading...';
  if (error.value) return 'Error loading data';
  // Ensure semanticKGIssues.value is an array before accessing length
  return `${semanticKGIssues.value ? semanticKGIssues.value.length : 0} issues found`;
});

// Define columns based on p38.PNG
const tableColumns = [
  { key: 'status', label: 'STATUS' },
  { key: 'pageUrl', label: 'PAGE URL' },
  { key: 'targetKeywords', label: 'TARGET KEYWORDS' },
  { key: 'terms', label: 'TERMS' },
  { key: 'schema', label: 'SCHEMA' }
];

// Dummy data for now, will be replaced by API call
const dummyData = [
  { status: '❌', pageUrl: 'example.com/semantic-gap-1', targetKeywords: 'AI ethics', terms: 'bias, fairness', schema: 'Article' },
  { status: '⚠️', pageUrl: 'example.com/kg-incomplete', targetKeywords: 'local bakery', terms: 'hours, menu', schema: 'LocalBusiness' },
  { status: '✅', pageUrl: 'example.com/well-optimized', targetKeywords: 'quantum computing', terms: 'qubits, superposition', schema: 'TechArticle' },
  { status: '❌', pageUrl: 'example.com/schema-error', targetKeywords: 'online course', terms: 'instructor, duration', schema: 'Course' },
  { status: '⚠️', pageUrl: 'example.com/another-gap', targetKeywords: 'web development', terms: 'frontend, backend', schema: 'WebPage' },
  { status: '✅', pageUrl: 'example.com/product-review', targetKeywords: 'best headphones', terms: 'audio, noise cancellation', schema: 'Product' },
  { status: '❌', pageUrl: 'example.com/missing-entities', targetKeywords: 'blockchain', terms: 'cryptocurrency, decentralized', schema: 'Article' },
  { status: '⚠️', pageUrl: 'example.com/old-info', targetKeywords: 'climate change', terms: 'global warming, carbon emissions', schema: 'ScientificArticle' },
  { status: '✅', pageUrl: 'example.com/service-page', targetKeywords: 'plumbing repair', terms: 'leak, drain cleaning', schema: 'LocalBusiness' },
  { status: '❌', pageUrl: 'example.com/recipe-incomplete', targetKeywords: 'chicken tikka', terms: 'spices, cooking time', schema: 'Recipe' },
  { status: '⚠️', pageUrl: 'example.com/another-warning', targetKeywords: 'digital art', terms: 'illustration, painting', schema: 'CreativeWork' },
  { status: '✅', pageUrl: 'example.com/success-story', targetKeywords: 'business growth', terms: 'strategy, marketing', schema: 'Article' },
];

// Simulate API call
const fetchSemanticKGIssues = async () => {
  isLoading.value = true;
  error.value = null;
  try {
    await new Promise(resolve => setTimeout(resolve, 500));
    semanticKGIssues.value = dummyData;

    totalDeployed.value = semanticKGIssues.value.filter(item => item.status === '✅').length;
    totalNotDeployed.value = semanticKGIssues.value.filter(item => item.status === '❌' || item.status === '⚠️').length;

  } catch (err) {
    error.value = err;
    console.error("Failed to fetch semantic KG issues:", err);
  } finally {
    isLoading.value = false;
  }
};

const filteredData = computed(() => {
  // Ensure semanticKGIssues.value is an array before proceeding
  let data = semanticKGIssues.value || [];

  // Filter by hideCompliantPages
  if (hideCompliantPages.value) {
    data = data.filter(item => item.status === '❌' || item.status === '⚠️');
  }

  // Filter by search term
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
  // Ensure filteredData.value is an array before slicing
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


// Lifecycle hook to fetch data on component mount
onMounted(() => {
  fetchSemanticKGIssues();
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
/* Your existing styles remain unchanged */
.semantic-kg-optimization {
  padding: 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
  color: #333; /* Default text color */
}

.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.header-section h3 {
  margin: 0;
  font-size: 1.5em;
  color: #333;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 15px;
}

.checkbox-container {
  display: flex;
  align-items: center;
  font-size: 0.9em;
  color: #555;
}

.checkbox-container input {
  margin-right: 5px;
}

.icon-button {
  background: none;
  border: none;
  font-size: 1.2em;
  cursor: pointer;
  color: #666;
  padding: 5px;
  border-radius: 4px;
}

.icon-button:hover {
  background-color: #eee;
}

.ai-summary {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  background-color: #e9ecef;
  padding: 10px 15px;
  border-radius: 5px;
  font-size: 0.9em;
  color: #495057;
}

.ai-generation-status {
  font-weight: bold;
}

.deployment-status .status-item {
  margin-left: 15px;
  padding: 5px 10px;
  border-radius: 15px;
  font-weight: 500;
}

.status-item.active {
  background-color: #007bff;
  color: white;
}

.status-item.deployed {
  background-color: #28a745;
  color: white;
}

.status-item.not-deployed {
  background-color: #dc3545;
  color: white;
}

.action-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
  padding: 15px;
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.btn {
  padding: 8px 15px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.9em;
  display: flex;
  align-items: center;
  gap: 5px;
  border: 1px solid transparent; /* Default transparent border */
}

.btn-success {
  background-color: #28a745;
  color: white;
  border-color: #28a745;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
  border-color: #6c757d;
}

.btn-primary {
  background-color: #007bff;
  color: white;
  border-color: #007bff;
}

.btn-info {
  background-color: #17a2b8;
  color: white;
  border-color: #17a2b8;
}

.btn:hover {
  opacity: 0.9;
}

.search-input {
  display: flex;
  align-items: center;
  border: 1px solid #ced4da;
  border-radius: 5px;
  padding: 5px 10px;
  background-color: white;
  flex-grow: 1;
  max-width: 300px;
}

.search-input i {
  color: #6c757d;
  margin-right: 8px;
}

.search-input input {
  border: none;
  outline: none;
  flex-grow: 1;
  font-size: 0.9em;
}

.btn-add-bulk {
  background-color: #007bff;
  color: white;
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 8px 15px;
  border-radius: 5px;
  font-weight: bold;
}

.beta-tag {
  background-color: #ffc107;
  color: #343a40;
  font-size: 0.7em;
  padding: 2px 6px;
  border-radius: 3px;
  margin-left: 5px;
  font-weight: normal;
}

.bulk-actions-btn {
  background-color: #f0f2f5;
  color: #333;
  border: 1px solid #dee2e6;
  margin-left: auto;
}

/* Custom Table Styles */
.custom-table-container {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  overflow: hidden; /* Ensures rounded corners */
  margin-top: 20px;
}

.table-header-info {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9em;
    color: #6c757d;
    border-bottom: 1px solid #eee;
}

.table-responsive {
  overflow-x: auto; /* Makes table horizontally scrollable on small screens */
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.9em;
}

.data-table thead th {
  background-color: #e9ecef;
  color: #495057;
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #dee2e6;
  text-transform: uppercase;
  font-weight: 600;
}

.data-table tbody td {
  padding: 12px 15px;
  border-bottom: 1px solid #eee;
  vertical-align: middle;
}

.data-table tbody tr:last-child td {
  border-bottom: none;
}

.data-table tbody tr:hover {
  background-color: #f6f6f6;
}

.status-icon {
  font-weight: bold;
  font-size: 1.1em;
}

.status-green {
  color: #28a745; /* Green for ✅ */
}

.status-yellow {
  color: #ffc107; /* Yellow for ⚠️ */
}

.status-red {
  color: #dc3545; /* Red for ❌ */
}

/* No data, Loading, Error states */
.no-data, .loading-overlay, .error-message {
  text-align: center;
  padding: 50px 20px;
  color: #6c757d;
}

.no-data-icon {
    width: 80px;
    height: 80px;
    margin-bottom: 15px;
    filter: grayscale(100%);
    opacity: 0.6;
}

.loading-overlay .spinner {
  border: 4px solid rgba(0, 0, 0, 0.1);
  border-left-color: #007bff;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  animation: spin 1s linear infinite;
  margin: 0 auto 15px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Pagination Styles */
.pagination-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px;
  border-top: 1px solid #eee;
  background-color: #fff;
  font-size: 0.9em;
  color: #6c757d;
}

.pagination-controls {
  display: flex;
  align-items: center;
  gap: 10px;
}

.pagination-controls button {
  background-color: #f0f2f5;
  border: 1px solid #dee2e6;
  padding: 5px 10px;
  border-radius: 5px;
  cursor: pointer;
  color: #495057;
}

.pagination-controls button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.items-per-page select {
  padding: 5px 10px;
  border: 1px solid #dee2e6;
  border-radius: 5px;
  background-color: white;
  color: #495057;
  outline: none;
  cursor: pointer;
}
</style>