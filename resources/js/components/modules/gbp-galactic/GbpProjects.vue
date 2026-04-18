<script setup>
import { ref, reactive, onUpdated, computed, watch } from "vue";
import { onMounted, onBeforeUnmount } from "vue";
import AdvancedFilterDropdown from "../../common/Dropdown.vue";
import OverlappingContentWrapper from "@/components/common/OverlappingContentWrapper.vue"
import Modal from "../../common/Modal.vue";
import ProjectCard from "./PostCard.vue";
import Pagination from "../../common/Pagination.vue";
import GoogleBusinessPickerModal from "./GoogleBusinessPickerModal.vue";
import { useAuthStore } from '@/store/auth';
import { useRoute } from 'vue-router';
import { useRouter } from 'vue-router';

import { useBusinessStore } from '@/store/useBusinessStore';




const businessStore = useBusinessStore();
businessStore.loadFromCache()


const router = useRouter();
const authStore = useAuthStore();
const route = useRoute();

const Filters = ref(
  [{
    id: "pendingTasks",
    label: "Pending Tasks Count",
    option: "between",
    from: "",
    to: "",
    greaterThan: "",
    lessThan: "",
    isOpen: false
  },
  {
    id: "posts",
    label: "Posts Count Reviews",
    option: "between",
    from: "",
    to: "",
    greaterThan: "",
    lessThan: "",
    isOpen: false
  },
  {
    id: "reviews",
    label: "Reviews Count",
    option: "between",
    from: "",
    to: "",
    greaterThan: "",
    lessThan: "",
    isOpen: false
  },
  {
    id: "rating",
    label: " Rating",
    option: "between",
    from: "",
    to: "",
    greaterThan: "",
    lessThan: "",
    isOpen: false
  },
  ]);

const filterDropdownClick = (id) => {
  Filters.value = Filters.value.map(filter => filter.id === id ? { ...filter, isOpen: !filter.isOpen } : { ...filter, isOpen: false });
}

const showMoreFilters = ref(true);
const toggleFilters = () => showMoreFilters.value = !showMoreFilters.value

const searchTerm = ref("");
const debouncedSearch = ref("");

let debounceTimer = null;
const debounceDelay = 350;

watch(searchTerm, (val) => {
  if (debounceTimer) clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    debouncedSearch.value = val;
  }, debounceDelay);
});

const projects = ref(
  Array.from({ length: 2 }, (_, i) => ({
    id: i,
    name: `My AIO ${i + 1}`,
    verified: i % 3 === 0, // Every 3rd project is verified
    address: `633 W 5th St - Floor ${26 + (i % 10)}, Los Angeles, United States`,
    logo: "https://myaio.com/wp-content/uploads/2024/02/AIO-.png",
    gbpScore: Math.floor(Math.random() * 100),
    avgRank: i % 5 === 0 ? null : (i % 2 === 0 ? "NR" : (1 + (i % 5) * 0.5).toFixed(1)),
    keywords: Math.floor(Math.random() * 10),
    citationScore: Math.floor(Math.random() * 100),
    citations: Math.floor(Math.random() * 10),
    rating: (Math.random() * 5).toFixed(1),
    reviews: Math.floor(Math.random() * 150),
    unanswered: Math.floor(Math.random() * 100),
    posts: Math.floor(Math.random() * 10),
    pendingTasks: Math.floor(Math.random() * 20),
    isBookMarked: false
  }))
)

const filteredProjects = computed(() => {
  let filtered = projects.value;
  Filters.value.forEach((filter) => {
    const { option, from, to, greaterThan, lessThan, id } = filter;
    if (option === "between" && from && to) {
      filtered = filtered.filter((proj) =>
        Number(proj[id]) >= Number(from) && Number(proj[id]) <= Number(to)
      );
    }
    if (option === "greater" && greaterThan) {
      filtered = filtered.filter((proj) =>
        Number(proj[id]) > Number(greaterThan)
      );
    }
    if (option === "less" && lessThan) {
      filtered = filtered.filter((proj) =>
        Number(proj[id]) < Number(lessThan)
      );
    }
  });
  // **Apply search**
  if (debouncedSearch.value.length >= 3) {
    const s = debouncedSearch.value.toLowerCase();
    filtered = filtered.filter((proj) => proj.name.toLowerCase().includes(s) || (proj.address && proj.address.toLowerCase().includes(s)));
  }

  // Sorting
  if (sortBy.value) {
    filtered = [...filtered]; // clone before sorting
    switch (sortBy.value) {
      case "Highest GBP Score":
        filtered.sort((a, b) => b.gbpScore - a.gbpScore);
        break;
      case "Lowest GBP Score":
        filtered.sort((a, b) => a.gbpScore - b.gbpScore);
        break;
      case "Highest Average Rank":
        filtered.sort((a, b) => Number(b.avgRank || 0) - Number(a.avgRank || 0));
        break;
      case "Lowest Average Rank":
        filtered.sort((a, b) => Number(a.avgRank || 0) - Number(b.avgRank || 0));
        break;
      case "Highest Pending Tasks":
        filtered.sort((a, b) => b.pendingTasks - a.pendingTasks);
        break;
      case "Lowest Pending Tasks":
        filtered.sort((a, b) => a.pendingTasks - b.pendingTasks);
        break;
    }
  }
  if (debounceTimer) clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    if (searchTerm.value.length >= 3) {
      console.log("searchTerm ", searchTerm.value);

    }
  }, debounceDelay)
  return filtered;

});

const sortByOptions = [
  "Highest GBP Score",
  "Lowest GBP Score",
  "Highest Average Rank",
  "Lowest Average Rank",
  "Highest Pending Tasks",
  "Lowest Pending Tasks",
];

const sortBy = ref("");
const openSortBy = ref(false);

const selectSortBy = (option) => {
  sortBy.value = option;
  openSortBy.value = false;
}

// Check for GBP connected parameter in URL on mount
onMounted(() => {
  window.addEventListener("mousedown", handleClickOutside);

  if (route.query.gbp === 'connected') {
    if (authStore.updateGbpConnectedStatus) {
      authStore.updateGbpConnectedStatus(true);
    }
    const newQuery = { ...route.query };
    delete newQuery.gbp;
    if (Object.keys(newQuery).length === 0) {
      router.push({ path: route.path });
    } else {
      router.push({ path: route.path, query: newQuery });
    }
  }
});

onBeforeUnmount(() =>
  window.removeEventListener("mousedown", handleClickOutside)
);
const handleClickOutside = (e) => {
  if (openSortBy.value && !e.target.closest(".relative")) {
    openSortBy.value = false;
  }
}

const showModal = ref(false);
function openModal() {
  showModal.value = true;
}
function closeModal() {
  showModal.value = false;
}
const disconnect = (id) => {
  console.log("disconnect ", id);
}
const bookMarkProject = (id) => {
  const project = projects.value.find(proj => proj.id == id)
  project.isBookMarked = !project.isBookMarked
}

const fetchGBPAccessToken = async () => {

  if (!authStore.user?.gbp_connected) {
    console.log('GBP not connected, skipping token fetch');
    return;
  }

  try {
    const userId = authStore.user?.id;
    if (!userId) {
      console.error('User ID not found');
      return;
    }

    // 1) get access token + location_id + account_id from your backend
    const response = await fetch(`/api/gbp/get-access/${userId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    });
    if (!response.ok) throw new Error(`Failed to fetch GBP access token: ${response.statusText}`);
    const data = await response.json();



    const accessToken = data?.access_token;

    localStorage.setItem('gbp_access_token', accessToken);

    const rawLocationId = data?.location_id;
    const accountId = data?.account_id;
    if (!accessToken || !rawLocationId) {
      console.error('Missing access_token or location_id in response:', data);
      return;
    }


    const locationId = String(rawLocationId).replace(/\\\//g, '/');
    const accountIdNorm = String(accountId || '').replace(/\\\//g, '/');

    const readMask = [
      'name',
      'languageCode',
      'storeCode',
      'title',
      'phoneNumbers',
      'categories',
      'storefrontAddress',
      'websiteUri',
      'regularHours',
      'specialHours',
      'serviceArea',
      'labels',
      'adWordsLocationExtensions',
      'latlng',
      'openInfo',
      'metadata',
      'profile',
      'relationshipData',
      'moreHours',
      'serviceItems'
    ].join(',');

    const url = `https://mybusinessbusinessinformation.googleapis.com/v1/${locationId}?readMask=${encodeURIComponent(readMask)}`;
    const locRes = await fetch(url, {
      headers: {
        Authorization: `Bearer ${accessToken}`,
        'Content-Type': 'application/json'
      }
    });
    if (!locRes.ok) throw new Error(`GBP location fetch failed: HTTP ${locRes.status}`);
    const locationPayload = await locRes.json();

    const enriched = {
      ...locationPayload,
      _gbpAccountId: accountIdNorm || null,
      _gbpAccountName: null,
      _gbpAccount: accountIdNorm
        ? { name: accountIdNorm, accountName: null }
        : null,
    };

    businessStore.addBusinesses([enriched]);

    return accessToken;
  } catch (error) {
    console.error('Error in fetchGBPAccessToken flow:', error);
  }
};

onMounted(async () => {
  await fetchGBPAccessToken()
})

</script>

<template>
  <!-- Top Dark Section -->
  <!-- <template #header> -->
  <div class="pl-6 md:pl-16 max-w-2xl">
    <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">
      GBP Project
    </h2>
    <p class="text-[#e0e0e0] text-base md:text-[17px] max-w-xl mb-8">
      Manage all your Google Business Profile activities seamlessly,<br />
      from posts to insights, in one streamlined platform.
    </p>
    <p class="mb-2 leading-6 text-white">
      GBP account connected successfully.<br></br>
      Select your business locations to import and manage your profile data.
    </p>
    <button
      class="flex items-center gap-2 px-6 py-3 mt-4 bg-[#2d6cca] text-white rounded-lg shadow transition hover:bg-[#2563eb] focus:outline-none font-medium text-base"
      @click="openModal">
      {{ (authStore.user?.gbp_connected === true || authStore.user?.gbp_connected === 1) ? 'Select Your Business' :
        '+ Connect GBP Account' }}
    </button>
  </div>
  <!-- </template> -->
  <!-- <template #content>
      <div
        class="flex flex-wrap justify-between items-center px-8 py-3 text-black bg-white rounded-2xl relative text-xs">
        <div class="flex flex-wrap gap-1 items-center relative">
          <input type="text" v-model="searchTerm" placeholder="Search"
            class="border border-[#e3e3e3] rounded-lg px-3 py-2 focus:outline-none w-32" />
          <AdvancedFilterDropdown v-for="(filter, i) in Filters.slice(0, showMoreFilters ? Filters.length : 3)"
            :key="filter.id" v-model="Filters[i]" @toggleOpen="filterDropdownClick($event)" />
          <button
            class="text-[#212121] px-3 py-2 rounded hover:bg-[#f6f6f7] transition font-medium border-none whitespace-nowrap"
            @click="toggleFilters">
            {{ showMoreFilters ? "— Less Filters" : "+ More Filters" }}
          </button>
        </div>
        <div class="relative flex justify-center items-stretch" v-click-outside="() => (openSortBy = false)">
          <button @click="openSortBy = !openSortBy"
            class="border border-[#e3e3e3] rounded-lg px-3 py-2 bg-white flex items-center whitespace-nowrap"
            type="button">
            Sort By: {{ sortBy }}
            <svg class="ml-2 w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div v-if="openSortBy" class="absolute right-0 mt-5 z-20 w-60 bg-white rounded-xl shadow-2xl border py-2"
            style="box-shadow: 0 8px 32px 0 rgba(44, 45, 60, 0.13)">
            <div v-for="option in sortByOptions" :key="option" @click="selectSortBy(option)"
              class="px-4 py-2 text-base hover:bg-[#f6f6f7] cursor-pointer rounded-lg transition font-medium">
              {{ option }}
            </div>
          </div>
        </div>
      </div>

      <div class=" mt-3">
        <div class="text-[#212121] text-base font-medium mb-2">
          Projects: {{ filteredProjects.length }}
        </div>
        <div class="flex flex-col gap-6">
          <Pagination :items="filteredProjects" v-slot="{ paged }" arrow-style="bg-white text-black">
            <ProjectCard v-for="(proj, i) in paged" :key="proj.id || i" :project="proj"
              @toggleBookmark="bookMarkProject(proj.id)" @disconnect="disconnect(proj.id)" />
          </Pagination>
        </div>
      </div>
    </template> -->
  <GoogleBusinessPickerModal :visible="showModal" @close="closeModal" v-model="projects" />
</template>