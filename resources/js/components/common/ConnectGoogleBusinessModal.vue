<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="5xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">1 Google Business Found</div>
      </div>
    </template>
    <div class="px-8 pb-0 pt-2 flex flex-col gap-6">
      <div class="flex items-center gap-4">
        <div class="relative w-80">
          <input
            type="text"
            placeholder="Search..."
            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <svg
            class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
            width="20"
            height="20"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            ></path>
          </svg>
        </div>
        <CustomDropdown :options="['Account', 'Option 2']" :modelValue="'Account'" />
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                BUSINESS
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider flex items-center cursor-pointer"
                @click="sortBy('reviews')"
              >
                REVIEWS
                <svg
                  class="ml-1 w-4 h-4"
                  :class="{ 'rotate-180': sortDirection === 'desc' && sortKey === 'reviews' }"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 9l4-4 4 4m0 6l-4 4-4-4"
                  ></path>
                </svg>
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                @click="sortBy('account')"
              >
                ACCOUNT
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(business, index) in sortedBusinessRecords" :key="index">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <input
                    type="checkbox"
                    :checked="business.checked"
                    class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded"
                  />
                  <div class="ml-3">
                    <div class="text-sm font-medium text-gray-900 flex items-center">
                      {{ business.name }}
                      <span v-if="business.hasWarning" class="ml-2 text-yellow-500">
                        <svg
                          class="w-4 h-4"
                          fill="currentColor"
                          viewBox="0 0 20 20"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            fill-rule="evenodd"
                            d="M8.257 3.099c.765-1.542 2.503-1.542 3.268 0l1.976 3.952c.158.316.471.517.814.564l4.331.629c1.724.25 2.417 2.227 1.173 3.401l-3.11 3.03.735 4.295c.311 1.817-1.534 3.21-3.111 2.378L10 17.5l-3.818 2.003c-1.577.832-3.422-.561-3.111-2.378l.735-4.295-3.11-3.03c-1.244-1.174-.551-3.151 1.173-3.401l4.331-.629c.343-.047.656-.248.814-.564l1.976-3.952z"
                            clip-rule="evenodd"
                          ></path>
                        </svg>
                      </span>
                    </div>
                    <div class="text-sm text-gray-500">{{ business.location }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ business.reviews }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ business.account }}</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <template #footer>
      <div class="flex justify-between gap-3 items-center w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <div class="flex gap-3">
          <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
          <button @click="updateSettings" class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition">Save</button>
        </div>

      <button class="flex items-center text-blue-600 font-semibold text-base hover:text-blue-700 transition">
        <a
          href="https://accounts.google.com/o/oauth2/auth/oauthchooseaccount?response_type=code&client_id=88261415951-l9akog1do5gjnon3e6itbqs6ku2drda2.apps.googleusercontent.com&redirect_uri=https%3A%2F%2Fgsc.searchatlas.com%2Foauth%2Fcallback_business%2F&scope=https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fuserinfo.email%20https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fuserinfo.profile%20openid%20https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fbusiness.manage&state=jwt%3DeyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbl90eXBlIjoic2xpZGluZyIsImV4cCI6MTc1MzI4ODQ5MCwiaWF0IjoxNzUzMjg4MTkwLCJqdGkiOiI5NjJmODg0NzNjYzg0NDMzOGU1ZWU0Y2NjYWU5NjdiYSIsInJlZnJlc2hfZXhwIjoxNzUzMzc0NTkwLCJ1c2VyX2lkIjoyNzA5NzMsImlzX3N0YWZmIjp0cnVlfQ.NQIAyoMIGEsZ_fofrwC2ImbcEtpmPRX8dfvck6hsS3I&access_type=offline&include_granted_scopes=true&prompt=consent&service=lso&o2v=1&flowName=GeneralOAuthFlow"
          target="_blank"
          rel="noopener noreferrer"
          class="flex items-center"
        >
          <svg
            class="mr-1 w-5 h-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 6v6m0 0v6m0-6h6m-6 0H6"
            ></path>
          </svg>
          Add another GBP Email
        </a>
      </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, computed } from 'vue'; // Import 'computed'
import Modal from './Modal.vue';
import CustomDropdown from './CustomDropdown.vue';

const props = defineProps({
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue', 'update-settings']);

// Reactive properties for sorting
const sortKey = ref(null); // The key to sort by (e.g., 'reviews', 'account')
const sortDirection = ref('asc'); // 'asc' or 'desc'

// Dummy records for the table
const businessRecords = ref([
  {
    name: 'Test zulqarnain lab',
    location: 'johr town lahore, lahore, PK',
    reviews: 'No Reviews', // Keep as string for now, will handle in sort logic
    account: 'zulqarnain@myaio.com',
    checked: true,
    hasWarning: true,
  },
  {
    name: 'Burger King XYZ',
    location: 'Lahore Cantt, Lahore, PK',
    reviews: '125 Reviews',
    account: 'burgerking@example.com',
    checked: false,
    hasWarning: false,
  },
  {
    name: 'Tech Solutions Inc.',
    location: 'Gulberg III, Lahore, PK',
    reviews: '89 Reviews',
    account: 'techsol@example.com',
    checked: true,
    hasWarning: true,
  },
  {
    name: 'Fashion Hub Outlet',
    location: 'Model Town, Lahore, PK',
    reviews: '302 Reviews',
    account: 'fashionhub@example.com',
    checked: false,
    hasWarning: false,
  },
  {
    name: 'Green Grocers & Co.',
    location: 'Defence Raya, Lahore, PK',
    reviews: '55 Reviews',
    account: 'greengrocers@example.com',
    checked: true,
    hasWarning: false,
  },
  {
    name: 'The Bookworm Cafe',
    location: 'Johar Town, Lahore, PK',
    reviews: '180 Reviews',
    account: 'bookworm@example.com',
    checked: false,
    hasWarning: true,
  },
  {
    name: 'Auto Repair Pro',
    location: 'Ferozpur Road, Lahore, PK',
    reviews: '72 Reviews',
    account: 'autorepair@example.com',
    checked: true,
    hasWarning: false,
  },
  {
    name: 'Dental Clinic Lahore',
    location: 'DHA Phase 5, Lahore, PK',
    reviews: '210 Reviews',
    account: 'dentalclinic@example.com',
    checked: false,
    hasWarning: false,
  },
  {
    name: 'Pizza Palace PK',
    location: 'Shadman, Lahore, PK',
    reviews: '450 Reviews',
    account: 'pizza@example.com',
    checked: true,
    hasWarning: false,
  },
  {
    name: 'Fitness First Gym',
    location: 'Cantt, Lahore, PK',
    reviews: '95 Reviews',
    account: 'fitnessfirst@example.com',
    checked: false,
    hasWarning: false,
  },
  {
    name: 'Artisan Bakery',
    location: 'Gulberg II, Lahore, PK',
    reviews: '60 Reviews',
    account: 'artisanbakery@example.com',
    checked: true,
    hasWarning: false,
  },
  {
    name: 'Pet Care Vet',
    location: 'Bahria Town, Lahore, PK',
    reviews: '40 Reviews',
    account: 'petcare@example.com',
    checked: false,
    hasWarning: true,
  },
  {
    name: 'Home Decor Studio',
    location: 'Faisal Town, Lahore, PK',
    reviews: '110 Reviews',
    account: 'homedecor@example.com',
    checked: true,
    hasWarning: false,
  },
  {
    name: 'Quick Laundry Service',
    location: 'Garden Town, Lahore, PK',
    reviews: '25 Reviews',
    account: 'laundry@example.com',
    checked: false,
    hasWarning: false,
  },
  {
    name: 'Star Cafe & Bistro',
    location: 'Liberty Market, Lahore, PK',
    reviews: '280 Reviews',
    account: 'starcafe@example.com',
    checked: true,
    hasWarning: false,
  },
]);

// Computed property for sorted records
const sortedBusinessRecords = computed(() => {
  if (!sortKey.value) {
    return businessRecords.value; // No sorting applied
  }

  return [...businessRecords.value].sort((a, b) => {
    let valA = a[sortKey.value];
    let valB = b[sortKey.value];

    // Custom handling for 'reviews' to sort numerically
    if (sortKey.value === 'reviews') {
      valA = parseInt(valA.replace(' Reviews', '').replace('No Reviews', '0'));
      valB = parseInt(valB.replace(' Reviews', '').replace('No Reviews', '0'));
    }

    if (valA < valB) {
      return sortDirection.value === 'asc' ? -1 : 1;
    }
    if (valA > valB) {
      return sortDirection.value === 'asc' ? 1 : -1;
    }
    return 0; // values are equal
  });
});

// Function to handle sorting when a header is clicked
function sortBy(key) {
  if (sortKey.value === key) {
    // If clicking the same header, toggle direction
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
  } else {
    // If clicking a new header, set new key and default to asc
    sortKey.value = key;
    sortDirection.value = 'asc';
  }
}

function emitClose() {
  emit('update:modelValue', false);
}

function updateSettings() {
  console.log('Saving settings for selected businesses:', businessRecords.value.filter(b => b.checked));
  emitClose();
}
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
.rotate-180 {
  transform: rotate(180deg);
}
</style>