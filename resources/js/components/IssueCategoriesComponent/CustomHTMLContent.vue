<template>
  <div class="p-6 bg-gray-50 min-h-screen">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">

      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">
          Custom HTML Content Issues
          <span class="text-gray-500 text-sm">{{ fixedCount }} of {{ allData.length }} fixed</span>
        </h2>
        <div class="flex items-center space-x-2">
          <button class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">All</button>
          <button class="px-3 py-1 bg-purple-600 text-white rounded-md text-sm hover:bg-purple-700">Deployed ({{ deployedCount }})</button>
          <button class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">Not Deployed ({{ notDeployedCount }})</button>
        </div>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <span class="text-gray-700 font-medium">Custom HTML Content</span>
          <button @click="showSearchBar = !showSearchBar" class="text-gray-500 hover:text-gray-700">
            <i :class="['fas', showSearchBar ? 'fa-chevron-up' : 'fa-chevron-down']"></i>
          </button>
        </div>
        <div v-if="showSearchBar" class="flex items-center space-x-2">
          <div class="relative">
            <input
              type="text"
              v-model="searchQuery"
              placeholder="Search..."
              class="pl-8 pr-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-purple-500 focus:border-purple-500"
            />
            <i class="fas fa-search absolute left-2 top-1/2 -translate-y-1/2 text-gray-400"></i>
          </div>
          <button class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-filter mr-1"></i> Filter
          </button>
          <button class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-sort-alpha-down mr-1"></i> Sort
          </button>
          <button class="text-gray-400 hover:text-gray-600 focus:outline-none ml-2">
            <i class="fas fa-thumbs-up text-lg"></i>
          </button>
          <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
            <i class="fas fa-thumbs-down text-lg"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                PAGE URL
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                CUSTOM HTML
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="row in paginatedData" :key="row.id">
              <td
                class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600 hover:underline cursor-pointer"
              >
                {{ row.pageUrl }}
              </td>
              <td class="px-6 py-4">
                <div class="p-2 border border-gray-200 rounded-md bg-white">
                  <div v-if="row.customHtml && row.customHtml.trim() !== ''">
                    <p class="text-sm font-semibold text-gray-700 mb-1">
                      Header: {{ getHtmlPreview(row.customHtml).header }}
                    </p>
                    <p class="text-sm text-gray-600 mb-2">
                      Body: {{ getHtmlPreview(row.customHtml).body }}
                    </p>
                    <button
                      @click="openEditModal(row)"
                      class="text-indigo-600 hover:text-indigo-800 text-sm flex items-center mt-2 px-3 py-1 rounded-md border border-indigo-300 bg-indigo-50 hover:bg-indigo-100 transition duration-150 ease-in-out"
                    >
                      <i class="fas fa-edit mr-1"></i> Edit Custom HTML
                    </button>
                  </div>
                  <div v-else>
                    <button
                      @click="openEditModal(row)"
                      class="text-green-600 hover:text-green-800 text-sm flex items-center px-3 py-1 rounded-md border border-green-300 bg-green-50 hover:bg-green-100 transition duration-150 ease-in-out"
                    >
                      <i class="fas fa-plus-circle mr-1"></i> Add Custom HTML
                    </button>
                  </div>
                </div>
              </td>
            </tr>
            <tr v-if="!paginatedData || paginatedData.length === 0">
              <td colspan="2" class="px-6 py-4 text-center text-gray-500">
                No custom HTML content issues found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="flex justify-between items-center p-4 border-t border-gray-200">
        <div class="text-sm text-gray-700">
          {{ (currentPage - 1) * itemsPerPage + 1 }} -
          {{ Math.min(currentPage * itemsPerPage, filteredData.length) }} of
          {{ filteredData.length }} results shown
        </div>
        <div class="flex items-center space-x-2">
          <button
            @click="prevPage"
            :disabled="currentPage === 1"
            class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <i class="fas fa-chevron-left"></i>
          </button>
          <button
            v-for="page in paginationPages"
            :key="page"
            @click="currentPage = page"
            :class="[
              'px-3 py-1 border rounded-md text-sm',
              currentPage === page
                ? 'bg-gray-800 text-white border-gray-800'
                : 'border-gray-300 text-gray-700 hover:bg-gray-100',
            ]"
          >
            {{ page }}
          </button>
          <button
            @click="nextPage"
            :disabled="currentPage === totalPages"
            class="px-3 py-1 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <i class="fas fa-chevron-right"></i>
          </button>

          <select
            v-model="itemsPerPage"
            class="form-select px-2 py-1 border border-gray-300 rounded-md text-sm"
          >
            <option value="10">10 / page</option>
            <option value="20">20 / page</option>
            <option value="50">50 / page</option>
          </select>
        </div>
      </div>
    </div>

    <EditCustomHtmlModal
      v-model="showEditCustomHtmlModal"
      :initialHtmlContent="currentEditingHtml"
      :rowData="currentEditingRow"
      @save-custom-html="handleSaveCustomHtml"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import EditCustomHtmlModal from '@/components/common/AddEditCustomHtmlModal.vue';

const showEditCustomHtmlModal = ref(false);
const currentEditingHtml = ref('');
const currentEditingRow = ref(null);

const allData = ref([]);
const searchQuery = ref('');
const currentPage = ref(1);
const itemsPerPage = ref(10);
const showSearchBar = ref(true); // Default to true as shown in the initial image

const fixedCount = computed(() => allData.value.filter(row => row.customHtml && row.customHtml.trim() !== '').length);
const deployedCount = computed(() => allData.value.filter(row => row.customHtml && row.customHtml.trim() !== '').length);
const notDeployedCount = computed(() => allData.value.filter(row => !row.customHtml || row.customHtml.trim() === '').length);


onMounted(() => {
  allData.value = [
    {
      id: '1',
      pageUrl: '/episode/001a71fe-34cc-45b4-b4f6-e7f1d21b4e96',
      customHtml: '<style>.foo { color: red; }</style><script>console.log("script from header");<\/script><div id="custom-body-content">This is the body content for episode 1</div>',
    },
    { id: '2', pageUrl: '/episode/00000000-0000-0000-0000-000000000000', customHtml: '' },
    { id: '3', pageUrl: '/episode/06f0f8e13-7e90-4b59-8f4a-decfca206a81', customHtml: '' },
    { id: '4', pageUrl: '/episode/071afcb6-38c4-4d07-a321-b51a04d6e58e', customHtml: '' },
    { id: '5', pageUrl: '/episode/09c61209-09d7-45ed-86e3-a7a82ba836f1', customHtml: '' },
    { id: '6', pageUrl: '/episode/0a7fa6f8-38b4-4e41-acd4-f26e48555b6d', customHtml: '' },
    { id: '7', pageUrl: '/episode/0c1f60c8-b0b8-482f-a55c-da953728cb42', customHtml: '' },
    { id: '8', pageUrl: '/episode/0eab7e42-20cc-47c7-b4a2-3563843e8926', customHtml: '' },
    { id: '9', pageUrl: '/episode/another-page-9', customHtml: '' },
    { id: '10', pageUrl: '/episode/another-page-10', customHtml: '' },
    { id: '11', pageUrl: '/episode/another-page-11', customHtml: '' },
    { id: '12', pageUrl: '/episode/another-page-12', customHtml: '' },
  ];
});

const filteredData = computed(() => {
  if (!searchQuery.value) {
    return allData.value;
  }
  const query = searchQuery.value.toLowerCase();
  return allData.value.filter(
    (row) =>
      row.pageUrl.toLowerCase().includes(query) ||
      (row.customHtml && row.customHtml.toLowerCase().includes(query))
  );
});

const totalPages = computed(() => Math.ceil(filteredData.value.length / itemsPerPage.value));
const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredData.value.slice(start, end);
});

const paginationPages = computed(() => {
  const pages = [];
  const maxPagesToShow = 5;
  let startPage = Math.max(1, currentPage.value - Math.floor(maxPagesToShow / 2));
  let endPage = Math.min(totalPages.value, startPage + maxPagesToShow - 1);

  if (endPage - startPage + 1 < maxPagesToShow) {
    startPage = Math.max(1, endPage - maxPagesToShow + 1);
  }

  for (let i = startPage; i <= endPage; i++) {
    pages.push(i);
  }
  return pages;
});

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

// MODIFIED: Ensure currentEditingHtml is cleared when adding new HTML
const openEditModal = (row) => {
  currentEditingRow.value = row;
  if (!row.customHtml || row.customHtml.trim() === '') {
    // If customHtml is empty, it means we are "Adding", so clear the input
    currentEditingHtml.value = '';
  } else {
    // Otherwise, we are "Editing", so populate the input with existing HTML
    currentEditingHtml.value = row.customHtml;
  }
  showEditCustomHtmlModal.value = true;
};

const handleSaveCustomHtml = ({ html, rowData }) => {
  const index = allData.value.findIndex((r) => r.id === rowData.id);
  if (index !== -1) {
    allData.value[index].customHtml = html;
  }
  currentEditingHtml.value = '';
  currentEditingRow.value = null;
  showEditCustomHtmlModal.value = false;
};

const getHtmlPreview = (htmlString) => {
  if (!htmlString || htmlString.trim() === '') {
    return { header: 'N/A (No HTML)', body: 'N/A (No HTML)' };
  }

  const parser = new DOMParser();
  const doc = parser.parseFromString(htmlString, 'text/html');

  let headerContent = '';
  const styleTags = doc.querySelectorAll('style');
  styleTags.forEach(tag => {
    headerContent += tag.textContent.trim() + ' ';
  });
  const scriptTags = doc.querySelectorAll('script');
  scriptTags.forEach(tag => {
    headerContent += tag.textContent.trim() + ' ';
  });

  let bodyContent = '';
  const customBodyElement = doc.querySelector('#custom-body-content');
  if (customBodyElement) {
    bodyContent = customBodyElement.textContent.trim();
  } else {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlString;
    tempDiv.querySelectorAll('style, script').forEach(el => el.remove());
    bodyContent = tempDiv.textContent.trim();
  }

  const truncate = (str, maxLen = 60) => {
    if (!str) return 'N/A';
    str = str.replace(/\s+/g, ' ').trim();
    return str.length > maxLen ? str.slice(0, maxLen) + '...' : str;
  };

  return {
    header: headerContent ? truncate(headerContent) : 'N/A',
    body: bodyContent ? truncate(bodyContent) : 'N/A',
  };
};

</script>

<style scoped>
/* Just to add some icon positioning since you used FontAwesome classes */
.fas {
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
}

input:focus {
  outline: none;
  border-color: #7c3aed; /* purple-600 */
  box-shadow: 0 0 0 1px #7c3aed;
}
</style>