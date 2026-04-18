<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Inbox</h2>
      <div class="flex items-center space-x-4">
        <div class="relative">
          <select v-model="selectedBusiness" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
            <option v-for="business in businesses" :key="business.id" :value="business.id">
              Business: {{ business.name }}
            </option>
          </select>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="composeNewMessage">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Compose
        </button>
        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">?</button>
      </div>
    </div>

    <div class="flex items-center space-x-3 mb-6">
      <select v-model="selectedStatusFilter" class="block w-auto pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
        <option value="">All Statuses</option>
        <option value="Unread">Unread</option>
        <option value="Replied">Replied</option>
        <option value="Opened">Opened</option>
        <option value="Clicked">Clicked</option>
      </select>
      <div class="relative flex items-center">
        <input type="text" v-model="searchQuery" placeholder="Search emails..." class="block w-48 pl-10 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CONTACT</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SUBJECT</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DATE</th>
              <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedEmails.length === 0">
              <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No data</p>
                </div>
              </td>
            </tr>
            <tr v-for="email in paginatedEmails" :key="email.id" class="cursor-pointer hover:bg-gray-50" @click="viewEmailDetails(email)">
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-blue-100 text-blue-800': email.status === 'Unread',
                  'bg-green-100 text-green-800': email.status === 'Replied',
                  'bg-gray-100 text-gray-800': email.status === 'Opened' || email.status === 'Clicked'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ email.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                {{ email.contact }}
                <div class="text-xs text-gray-500">{{ email.emailAddress }}</div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 max-w-sm truncate">{{ email.subject }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ email.date }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click.stop="markAsReplied(email.id)" v-if="email.status !== 'Replied'" class="text-blue-600 hover:text-blue-900 mr-4">Reply</button>
                <button @click.stop="deleteEmail(email.id)" class="text-red-600 hover:text-red-900">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-end items-center text-sm text-gray-700">
        <div class="mr-4">
          {{ currentPageStart }}-{{ currentPageEnd }} of {{ totalResults }} results shown
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= filteredEmails.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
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
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const businesses = ref([
  { id: 1, name: 'Test zulqarnain lab', location: 'johr town lahore, Pakistan' },
]);

const selectedBusiness = ref(businesses.value[0]?.id || null);

const emails = ref([
  // Example data (you would fetch this from an API in a real application)
  // {
  //   id: 1,
  //   status: 'Unread',
  //   contact: 'Support Request',
  //   emailAddress: 'support@example.com',
  //   subject: 'Issue with my account',
  //   date: '2024-07-25 10:30 AM',
  //   content: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit...',
  // },
  // {
  //   id: 2,
  //   status: 'Replied',
  //   contact: 'Marketing Inquiry',
  //   emailAddress: 'marketing@example.com',
  //   subject: 'Collaboration opportunity',
  //   date: '2024-07-24 02:15 PM',
  //   content: 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...',
  // },
  // {
  //   id: 3,
  //   status: 'Opened',
  //   contact: 'Customer Feedback',
  //   emailAddress: 'feedback@example.com',
  //   subject: 'Regarding your recent service',
  //   date: '2024-07-23 09:00 AM',
  //   content: 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...',
  // },
  // {
  //   id: 4,
  //   status: 'Clicked',
  //   contact: 'Newsletter Signup',
  //   emailAddress: 'newsubscriber@example.com',
  //   subject: 'Welcome to our newsletter!',
  //   date: '2024-07-22 04:45 PM',
  //   content: 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum...',
  // },
]);

const selectedStatusFilter = ref('');
const searchQuery = ref('');

const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

const filteredEmails = computed(() => {
  let filtered = emails.value;

  if (selectedStatusFilter.value) {
    filtered = filtered.filter(email => email.status === selectedStatusFilter.value);
  }

  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    filtered = filtered.filter(email =>
      email.contact.toLowerCase().includes(query) ||
      email.subject.toLowerCase().includes(query) ||
      email.content.toLowerCase().includes(query) // Assuming you might search content too
    );
  }

  return filtered;
});

const totalResults = computed(() => filteredEmails.value.length);

const paginatedEmails = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredEmails.value.slice(start, end);
});

const currentPageStart = computed(() => {
  if (filteredEmails.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, filteredEmails.value.length);
});

// Watch for changes in filtered data to reset pagination if needed
watch(filteredEmails, () => {
  currentPage.value = 1;
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < filteredEmails.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const composeNewMessage = () => {
  alert('Compose New Message clicked!');
  // Implement logic to open a new message composition interface
};

const viewEmailDetails = (email) => {
  alert(`Viewing email from ${email.contact} with subject: "${email.subject}"`);
  // Implement logic to open email details in a modal or new view
};

const markAsReplied = (id) => {
  const emailIndex = emails.value.findIndex(email => email.id === id);
  if (emailIndex !== -1) {
    emails.value[emailIndex].status = 'Replied';
    alert(`Email with ID ${id} marked as replied.`);
    // You would typically send an API call to update the status on the backend
  }
};

const deleteEmail = (id) => {
  if (confirm('Are you sure you want to delete this email?')) {
    emails.value = emails.value.filter(email => email.id !== id);
    alert('Email deleted.');
    // You would typically send an API calls to delete the email on the backend
  }
};
</script>

<style scoped>
/* Add any specific styles for Inbox here if necessary */
</style>