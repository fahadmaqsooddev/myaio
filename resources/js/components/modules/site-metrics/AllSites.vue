<template>
  <div class="bg-[#F7F8FA] min-h-screen">
    <div class="bg-[#1E1F23] text-white">
      <div class="p-8 max-w-screen-xl mx-auto">
        <!-- Header -->
        <header class="mb-8">
          <h1 class="text-4xl font-bold mb-2">Site Explorer</h1>
          <p class="text-gray-400 text-lg">Get instant insights into strengths and weaknesses of your competitor or prospective customer.</p>
        </header>

        <!-- Search Form -->
        <div class="bg-[#151820] p-6 rounded-lg">
          <div class="flex flex-wrap items-center gap-4">
            <input
              type="text"
              placeholder="Enter domain, subdomain or URL"
              class="flex-grow bg-[#2A2B32] border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
            />
            <div class="relative">
              <select class="bg-[#2A2B32] border border-gray-700 rounded-lg px-4 py-3 appearance-none focus:outline-none focus:ring-2 focus:ring-purple-500 pr-8">
                <option>Domain</option>
              </select>
              <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            <div class="relative">
              <select class="bg-[#2A2B32] border border-gray-700 rounded-lg pl-10 pr-4 py-3 appearance-none focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option>United States</option>
                <option>Argentina</option>
              </select>
              <span class="absolute left-3 top-1/2 -translate-y-1/2">🇺🇸</span>
            </div>
            <button class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg flex items-center gap-2">
              <i class="fas fa-search"></i>
              Search
            </button>
          </div>
          <div class="mt-4 flex items-center">
            <a href="#" class="text-blue-400 hover:text-blue-300 flex items-center gap-2 text-sm">
              <i class="fas fa-bars"></i>
              Add Sites in Bulk
            </a>
            <span class="ml-2 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full">Pro feature</span>
          </div>
        </div>
      </div>
    </div>
    <div class="p-8 max-w-screen-xl mx-auto">
      <!-- Tabs and Filters -->
      <div class="flex justify-between items-center mb-6">
        <div class="flex border-b border-gray-200">
          <button class="px-4 py-2 text-gray-500 hover:text-gray-700 font-semibold">Saved Projects</button>
          <button class="px-4 py-2 text-blue-600 border-b-2 border-blue-600 font-semibold">History</button>
        </div>
        <div class="flex items-center gap-4">
          <button class="bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-700 font-semibold">Filter Project by User</button>
        </div>
      </div>

      <!-- List Filters -->
      <div class="flex justify-end items-center mb-4">
        <div class="flex items-center gap-4">
          <div class="relative">
            <input type="text" placeholder="Search..." class="bg-white border border-gray-300 rounded-lg pl-4 pr-10 py-2 text-sm w-48 text-gray-900" />
            <span class="absolute inset-y-0 right-0 flex items-center pr-3">
              <i class="fas fa-search text-gray-400"></i>
            </span>
          </div>
          <button class="bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-700 font-semibold">View Mode: Detailed</button>
        </div>
      </div>

      <!-- Project Cards -->
      <div class="space-y-6">
        <div v-for="project in projects" :key="project.id" class="bg-white text-black rounded-lg shadow p-6">
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-4">
              <img :src="project.favicon" alt="favicon" class="w-8 h-8" />
              <div>
                <h3 class="font-bold text-lg">{{ project.name }}</h3>
                <p class="text-gray-500 text-sm flex items-center gap-2">
                  {{ project.country }} <span class="text-lg">{{ project.countryFlag }}</span>
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <button class="text-gray-500 hover:text-gray-800 p-2">
                <i class="fas fa-ellipsis-v"></i>
              </button>
              <button class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded-lg text-sm flex items-center gap-2">
                View details <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-7 gap-6 items-center">
            <div class="md:col-span-2">
              <img :src="project.previewImage" alt="website preview" class="rounded-lg shadow-md w-full" />
            </div>
            <div class="md:col-span-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
              <div class="flex flex-col items-center justify-start text-center">
                <p class="text-sm text-gray-500 flex items-center gap-1 mb-2">Domain Power <i class="fas fa-info-circle text-xs"></i></p>
                <div class="relative w-20 h-20">
                    <svg class="w-full h-full" viewBox="0 0 50 50">
                        <circle class="text-gray-200" stroke-width="5" stroke="currentColor" fill="transparent" r="20" cx="25" cy="25" />
                        <circle
                          class="text-blue-500"
                          stroke-width="5"
                          :stroke-dasharray="125.6"
                          :stroke-dashoffset="getDashOffset(project.domainPower)"
                          stroke-linecap="round"
                          stroke="currentColor"
                          fill="transparent"
                          r="20"
                          cx="25"
                          cy="25"
                          transform="rotate(-90 25 25)"
                        />
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center text-xl font-bold">{{ project.domainPower }}</span>
                </div>
                 <p class="text-xs text-gray-500 mt-2">DR: {{project.dr}}</p>
                 <p class="text-xs text-gray-500">DA: {{project.da}}</p>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Backlinks</p>
                <p class="text-3xl font-bold">{{ project.backlinks }}</p>
                <p class="text-xs text-gray-500 mt-1">Ref. domains: {{ project.refDomains }}</p>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Org. Keywords</p>
                <p class="text-3xl font-bold">{{ project.orgKeywords }}</p>
                <svg class="w-full h-8 mt-2 text-purple-500" viewBox="0 0 100 25"><polyline fill="none" stroke="currentColor" stroke-width="2" :points="project.orgKeywordsSparkline"></polyline></svg>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Org. Traffic</p>
                <p class="text-3xl font-bold">{{ project.orgTraffic }}</p>
                <svg class="w-full h-8 mt-2 text-purple-500" viewBox="0 0 100 25"><polyline fill="none" stroke="currentColor" stroke-width="2" :points="project.orgTrafficSparkline"></polyline></svg>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Paid Keywords</p>
                <p class="text-3xl font-bold">{{ project.paidKeywords }}</p>
                <svg class="w-full h-8 mt-2 text-orange-500" viewBox="0 0 100 25"><polyline fill="none" stroke="currentColor" stroke-width="2" :points="project.paidKeywordsSparkline"></polyline></svg>
              </div>
              <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Paid Traffic</p>
                <p class="text-3xl font-bold">{{ project.paidTraffic }}</p>
                <svg class="w-full h-8 mt-2 text-orange-500" viewBox="0 0 100 25"><polyline fill="none" stroke="currentColor" stroke-width="2" :points="project.paidTrafficSparkline"></polyline></svg>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const projects = ref([
  {
    id: 1,
    favicon: 'https://www.google.com/s2/favicons?domain=nomorewrinkles.ca',
    name: 'nomorewrinkles.ca',
    country: 'Argentina',
    countryFlag: '🇦🇷',
    previewImage: 'https://i.imgur.com/L4gwv9X.png',
    domainPower: 21,
    dr: 1,
    da: 14,
    backlinks: 186,
    refDomains: 73,
    orgKeywords: 1,
    orgKeywordsSparkline: '0,25 10,20 20,22 30,15 40,18 50,10 60,12 70,5 80,10 90,15 100,20',
    orgTraffic: 0,
    orgTrafficSparkline: '0,25 100,25',
    paidKeywords: 0,
    paidKeywordsSparkline: '0,25 100,25',
    paidTraffic: 0,
    paidTrafficSparkline: '0,25 100,25',
  },
]);

const getDashOffset = (value, max = 100, radius = 20) => {
  const circumference = 2 * Math.PI * radius;
  return circumference - (value / max) * circumference;
};
</script> 