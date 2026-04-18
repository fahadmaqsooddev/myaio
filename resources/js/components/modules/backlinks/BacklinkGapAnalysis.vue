<template>
  <div v-if="!selectedRow" class=" text-white max-w-4xl mx-auto">
    <!-- Header Section -->
    <div class="px-8 py-12">
      <h1 class="text-2xl font-bold mb-3">Link Gap Analysis</h1>
      <p class="text-gray-300 text-lg mb-8 max-w-2xl">
        Enter up to 6 competitors and compare keywords, including similar keywords,
        keyword gaps, and keyword opportunities.
      </p>

      <!-- Form Section -->
      <div class="max-w-xl">
        <div class="mb-8">
          <div class="flex items-center gap-2 mb-6">
            <span class="text-white text-nowrap">Show me</span>
            <select v-model="selectedFilter"
              class="bg-gray-800 cursor-pointer text-white px-4 py-1 rounded  border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
              <option value="domains">Domains</option>
              <option value="pages">Pages</option>
              <option value="subdomains">Subdomains</option>
            </select>
            <span class="text-white">that link to</span>
            <select v-model="selectedCount"
              class="bg-gray-800 text-white text-left cursor-pointer py-1 border-none rounded outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
              <option value="at least 1">at least 1</option>
              <option value="at least 2">at least 2</option>
              <option value="at least 3">at least 3</option>
              <option value="exactly 1">exactly 1</option>
            </select>
            <span class="text-white">of the following sites</span>
          </div>
        </div>

        <!-- Website Input Fields -->
        <div class="space-y-4 mb-6">
          <div v-for="(site, index) in sites" :key="index" class="flex items-center gap-4">
            <button @click="removeSite(index)"
              class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center hover:bg-gray-600 transition-colors">
              <span class="text-gray-400">−</span>
            </button>
            <input v-model="site.url" type="text" placeholder="Enter a website"
              class="flex-1 bg-gray-800 text-white px-4 py-2 rounded   border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none" />
            <select v-model="site.type"
              class="bg-gray-800 text-white px-4 py-2   rounded outline-none  cursor-pointer border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
              <option value="domain">Domain</option>
              <option value="page">Page</option>
              <option value="subdomain">Subdomain</option>
            </select>
          </div>
          <!-- Add Another Site Button -->
          <div v-if="sites.length < 6" class="mb-6">
            <button @click="addSite"
              class="flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors">
              <span class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center text-lg">+</span>
              Add another site
            </button>
          </div>
        </div>


        <!-- But don't link to section -->
        <div class="flex justify-between items-center gap-4 mb-8">
          <span class="text-white pl-9">But don't link to</span>
          <input v-model="excludeUrl" type="text" placeholder="Enter a website"
            class="bg-gray-800 text-white px-4 py-2 rounded border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none" />
          <select v-model="excludeType"
            class="bg-gray-800 text-white px-4 py-2 rounded cursor-pointer  border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
            <option value="domain">Domain</option>
            <option value="page">Page</option>
            <option value="subdomain">Subdomain</option>
          </select>
        </div>

        <!-- Analyze Button -->
        <button @click="analyzeLinks"
          class="bg-purple-500 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors mb-8">
          Analyze Links
        </button>
      </div>
    </div>

  </div>
  <!-- Results Section -->
  <div v-if="!selectedRow" class="bg-gray-100 min-h-96 px-8 py-4">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden max-w-6xl mx-auto mt-[-80px]">
      <!-- Search Bar -->
      <div class="px-4 border-b border-gray-200">
        <div class="relative">
          <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
          <input v-model="searchQuery" type="text" placeholder="Search..."
            class="w-full pl-10 pr-4 py-3 bg-transparent border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none " />
        </div>
      </div>

      <!-- Table Header -->
      <div class="bg-gray-50 border-b border-gray-200">
        <div class="grid grid-cols-5 gap-4 px-6 py-3 text-sm font-bold text-gray-700 uppercase tracking-wide">
          <div class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
            TYPE/CRITERIA
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
          <div class="text-center">LINK TO</div>
          <div class="flex items-center justify-center gap-2 cursor-pointer hover:text-gray-900">
            DON'T LINK TO
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
          <div class="flex items-center justify-center gap-2 cursor-pointer hover:text-gray-900">
            SEARCHED ON
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
        </div>
      </div>
      <div v-if="filteredResults.length" class="divide-y divide-gray-200">
        <div v-for="(row, i) in filteredResults" :key="i" class="grid grid-cols-5 gap-4 px-6 py-4 text-sm items-start">
          <!-- TYPE/CRITERIA -->
          <div>
            <div class="font-medium text-blue-600 hover:underline cursor-pointer">
              {{ row.criteria.title }}
            </div>
            <div class="text-gray-500 text-xs mt-1">
              {{ row.criteria.subtitle }}
            </div>
          </div>

          <!-- LINK TO (bullet list) -->
          <div>
            <ul class="list-disc list-inside space-y-1">
              <li v-for="link in row.links" :key="link">{{ link }}</li>
            </ul>
          </div>

          <!-- DON'T LINK TO (bullet list) -->
          <div>
            <ul class="list-disc list-inside space-y-1">
              <li v-for="ex in row.exclude" :key="ex">{{ ex }}</li>
            </ul>
          </div>

          <!-- SEARCHED ON -->
          <div>
            <div>{{ row.searchedOn.date }}</div>
            <div class="text-gray-400 text-xs mt-0.5">{{ row.searchedOn.time }}</div>
          </div>

          <!-- ACTIONS -->
          <div class="flex justify-end items-center space-x-2">
            <button class="text-blue-600 hover:text-blue-800 border border-gray-300 px-2 py-1 rounded text-xs" @click="selectedRow = row">
              View
            </button>
            <button class="text-gray-400 hover:text-gray-600 p-1">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z" />
              </svg>
            </button>
          </div>
        </div>
      </div>
      <!-- No Data State -->
      <div v-else class="flex flex-col items-center justify-center py-8">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
            </path>
          </svg>
        </div>
        <p class="text-gray-500 text-lg">No data</p>
      </div>
    </div>
  </div>
  <div v-else>
    <!-- Detail View -->
    <div class="min-h-screen p-4">
      <!-- Header Section -->
      <div class=" rounded-t-lg px-8 pt-8 pb-4 mb-0">
        <div class="flex items-center mb-2">
          <svg class="w-4 h-4 text-white mr-4 cursor-pointer" fill="currentColor" viewBox="0 0 20 20" @click="selectedRow = null">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
          </svg>
          <h1 class="text-xl font-semibold text-white">Domains that link to</h1>
        </div>
        <div class="ml-8 text-gray-300 text-sm">
          At least 1 of sites:
          <template v-for="(site, idx) in targetSites" :key="site">
            <a :href="`http://${site}`" target="_blank" class="text-blue-400 underline hover:text-blue-300">{{ site }}</a>
            <span v-if="idx < targetSites.length - 1" class="text-gray-300">,</span>
          </template>
        </div>
        <div class="flex gap-2 justify-end mt-4">
          <button class="border border-gray-600 text-white px-4 py-2 rounded hover:bg-gray-800 flex items-center gap-2" @click="showEditModal = true">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
            </svg>
            Edit
          </button>
          <button class="border border-gray-600 text-white px-4 py-2 rounded hover:bg-gray-800 flex items-center gap-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
            Download
          </button>
        </div>
      </div>
      <!-- Table Container -->
      <div class="bg-white rounded-b-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full min-w-[800px]">
            <thead class="bg-gray-100">
              <tr>
                <th class="sticky left-0 bg-gray-100 px-4 py-3 text-left font-medium text-xs uppercase tracking-wider border-r border-gray-200 text-gray-500">
                  Linking URL
                </th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">DA</th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">Spam Score</th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">
                  <div>Top Linking Page To</div>
                  <a href="http://chatgpt.com" target="_blank" class="text-blue-400 hover:text-blue-300">chatgpt.com</a>
                </th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">
                  <div>Top Linking Page To</div>
                  <a href="http://dashboard.myaio.com" target="_blank" class="text-blue-400 hover:text-blue-300">dashboard.myaio.com</a>
                </th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">
                  <div>Top Linking Page To</div>
                  <a href="http://discord.com" target="_blank" class="text-blue-400 hover:text-blue-300">discord.com</a>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="(item, index) in backlinkData" :key="item.id" class="hover:bg-gray-50 transition-colors">
                <!-- Linking URL -->
                <td class="sticky left-0 bg-white px-4 py-4 border-r border-gray-200">
                  <a :href="`http://${item.linkingUrl}`" target="_blank" class="text-blue-500 hover:text-blue-700 underline">
                    {{ item.linkingUrl }}
                  </a>
                </td>
                <!-- DA Score with Circle -->
                <td class="px-4 py-4 text-center">
                  <span class="inline-flex items-center justify-center w-8 h-8 border-2 border-blue-400 rounded-full font-bold text-sm text-gray-500 bg-white">
                    {{ item.da }}
                  </span>
                </td>
                <!-- Spam Score -->
                <td class="px-4 py-4 text-center">
                  <span class="inline-flex items-center">
                    <span :class="getSpamScoreDot(item.spamScore)" class="w-2 h-2 rounded-full mr-1"></span>
                    <span class="text-gray-700 text-xs">{{ item.spamScore != null ? item.spamScore + '%' : '--' }}</span>
                  </span>
                </td>
                <!-- ChatGPT Link -->
                <td class="px-4 py-4 text-center">
                  <div v-if="item.chatgptLink">
                    <a :href="`http://${item.chatgptLink}`" target="_blank" class="text-blue-500 hover:text-blue-700 underline text-xs break-all">
                      {{ truncateUrl(item.chatgptLink) }}
                    </a>
                  </div>
                  <div v-else class="text-gray-400 text-xs italic">
                    No links from domain
                  </div>
                </td>
                <!-- MyAIO Link -->
                <td class="px-4 py-4 text-center">
                  <div v-if="item.myaioLink">
                    <a :href="`http://${item.myaioLink}`" target="_blank" class="text-blue-500 hover:text-blue-700 underline text-xs break-all">
                      {{ truncateUrl(item.myaioLink) }}
                    </a>
                  </div>
                  <div v-else class="text-gray-400 text-xs italic">
                    No links from domain
                  </div>
                </td>
                <!-- Discord Link -->
                <td class="px-4 py-4 text-center">
                  <div v-if="item.discordLink">
                    <a :href="`http://${item.discordLink}`" target="_blank" class="text-blue-500 hover:text-blue-700 underline text-xs break-all">
                      {{ truncateUrl(item.discordLink) }}
                    </a>
                  </div>
                  <div v-else class="text-gray-400 text-xs italic">
                    No links from domain
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Load More Button -->
        <div class="flex justify-center py-4 border-t border-gray-200 bg-white">
          <button class="px-6 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors text-gray-700 font-medium">
            Load more Linking URL
          </button>
        </div>
      </div>
    </div>
    <Modal v-model="showEditModal" title="Edit settings" size="xl" :closable="true" :containerStyle="'bg-white p-0 rounded-2xl shadow-xl'">
      <template #header>
        <div class="flex items-center gap-2 pt-6 pl-6 pb-2">
          <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="gears" class="svg-inline--fa fa-gears" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="color:#7F4EAD;width:29px;height:29px;"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M296 352c0 6.9 .4 13.7 1.2 20.4c1.1 9.4 8.6 16.6 17.8 18.5l29.1 6.1c5 13.3 12.1 25.5 20.9 36.2l-9.3 28.2c-3 9-.5 19 7.1 24.7c4.7 3.5 9.5 6.8 14.6 9.8l5.4 3.1c5 2.8 10.2 5.3 15.5 7.6c2.6 1.1 5.3 1.6 8 1.6c6.3 0 12.5-2.9 16.9-7.8l19.8-22.2c6.8 1.1 13.8 1.7 20.9 1.7s14.1-.6 20.9-1.7l19.8 22.2c4.4 5 10.6 7.8 16.9 7.8c2.7 0 5.4-.5 8-1.6c5.3-2.3 10.5-4.8 15.5-7.6l5.4-3.1c5-3 9.9-6.3 14.6-9.8c7.6-5.7 10.1-15.7 7.1-24.7l-9.3-28.2c8.8-10.7 16-23 20.9-36.2l29.1-6.1c9.3-1.9 16.7-9.1 17.8-18.5c.8-6.7 1.2-13.5 1.2-20.4s-.4-13.7-1.2-20.4c-1.1-9.4-8.6-16.6-17.8-18.5L583.9 307c-5-13.3-12.1-25.5-20.9-36.2l9.3-28.2c3-9 .5-19-7.1-24.7c-4.7-3.5-9.6-6.8-14.6-9.9l-5.3-3c-5-2.8-10.2-5.3-15.6-7.6c-2.6-1.1-5.3-1.6-8-1.6c-6.3 0-12.5 2.9-16.9 7.8l-19.8 22.2c-6.8-1.1-13.8-1.7-20.9-1.7s-14.1 .6-20.9 1.7l-19.8-22.2c-4.4-4.9-10.6-7.8-16.9-7.8c-2.7 0-5.4 .5-8 1.6c-5.3 2.3-10.5 4.8-15.6 7.6l-5.2 3c-5.1 3-9.9 6.3-14.6 9.9c-7.6 5.7-10.1 15.7-7.1 24.7l9.3 28.2c-8.8 10.7-16 23-20.9 36.2L315.1 313c-9.3 1.9-16.7 9.1-17.8 18.5c-.8 6.7-1.2 13.5-1.2 20.4zm216 0a48 48 0 1 1 -96 0 48 48 0 1 1 96 0z"></path><path class="fa-primary" fill="currentColor" d="M314.7 110.3c3.7 8.7 .9 18.6-6.2 25l-22.2 19.8c1.1 6.8 1.7 13.8 1.7 20.9s-.6 14.1-1.7 20.9l22.2 19.8c7.1 6.3 9.9 16.2 6.2 25c-2.3 5.3-4.8 10.5-7.6 15.5l-3.1 5.4c-3 5-6.3 9.9-9.8 14.6c-5.7 7.6-15.7 10.1-24.7 7.1l-28.2-9.3c-10.7 8.8-23 16-36.2 20.9L199 324.9c-1.9 9.3-9.1 16.7-18.5 17.8c-6.7 .8-13.5 1.2-20.4 1.2s-13.7-.4-20.4-1.2c-9.4-1.1-16.6-8.6-18.5-17.8L115 295.9c-13.3-5-25.5-12.1-36.2-20.9l-28.2 9.3c-9 3-19 .5-24.7-7.1c-3.5-4.7-6.8-9.6-9.9-14.6l-3-5.2c-2.8-5-5.3-10.2-7.6-15.6c-3.7-8.7-.9-18.6 6.2-25l22.2-19.8C32.6 190.1 32 183.1 32 176s.6-14.1 1.7-20.9L11.5 135.3c-7.1-6.3-9.9-16.2-6.2-25c2.3-5.3 4.8-10.5 7.6-15.6l3-5.3c3-5.1 6.3-9.9 9.9-14.6c5.7-7.6 15.7-10.1 24.7-7.1l28.2 9.3c10.7-8.8 23-16 36.2-20.9L121 27.1c1.9-9.3 9.1-16.7 18.5-17.8C146.3 8.4 153.1 8 160 8s13.7 .4 20.4 1.2c9.4 1.1 16.6 8.6 18.5 17.8L205 56.1c13.3 5 25.5 12.1 36.2 20.9l28.2-9.3c9-3 19-.5 24.7 7.1c3.5 4.7 6.8 9.5 9.8 14.6l3.1 5.4c2.8 5 5.3 10.2 7.6 15.5zM160 224a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"></path></g></svg>
          <span class="font-semibold text-2xl ml-2">Edit settings</span>
        </div>
      </template>
      <div class="px-8 pb-2 pt-2">
        <form @submit.prevent="submitEdit">
          <div v-for="(site, idx) in editSites" :key="idx" class="flex items-center gap-3 mb-4">
            <button type="button" @click="removeEditSite(idx)" :disabled="editSites.length === 1" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 border border-gray-200 text-gray-500 hover:bg-gray-200 disabled:opacity-50">
              <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="minus" class="svg-inline--fa fa-minus" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16"><path fill="currentColor" d="M80 256c0-17.7 14.3-32 32-32h288c17.7 0 32 14.3 32 32s-14.3 32-32 32H112c-17.7 0-32-14.3-32-32z"></path></svg>
            </button>
            <input v-model="site.url" type="text" :placeholder="idx === 0 ? 'Enter a primary website' : 'Enter a website'" class="flex-1 bg-gray-100 border border-gray-200 rounded-lg px-4 py-2 text-sm text-gray-900 focus:outline-none focus:border-purple-400" />
            <select v-model="site.type" class="w-36 bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-purple-400">
              <option value="domain">Domain</option>
              <option value="page">Page</option>
              <option value="subdomain">Subdomain</option>
            </select>
          </div>
          <div v-if="editSites.length < 6" class="flex items-center gap-2 mb-4 cursor-pointer select-none" @click="addEditSite">
            <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="plus" class="svg-inline--fa fa-plus" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="18" height="18" style="color: #34aef3;"><path fill="currentColor" d="M256 80c0-13.3-10.7-24-24-24s-24 10.7-24 24v128H80c-13.3 0-24 10.7-24 24s10.7 24 24 24h128v128c0 13.3 10.7 24 24 24s24-10.7 24-24V256h128c13.3 0 24-10.7 24-24s-10.7-24-24-24H256V80z"></path></svg>
            <span class="text-blue-500 text-sm font-medium">Add another site</span>
          </div>
          <div class="flex items-center gap-3 mb-6">
            <span class="text-gray-700 text-sm" style="width: 140px;">But don't link to</span>
            <input v-model="editExclude.url" type="text" placeholder="Enter a website" class="flex-1 bg-gray-100 border border-gray-200 rounded-lg px-4 py-2 text-sm text-gray-900 focus:outline-none focus:border-purple-400" />
            <select v-model="editExclude.type" class="w-36 bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-purple-400">
              <option value="domain">Domain</option>
              <option value="page">Page</option>
              <option value="subdomain">Subdomain</option>
            </select>
          </div>
          <div class="flex justify-between items-center border-t border-gray-200 pt-4 pb-2">
            <button type="button" @click="showEditModal = false" class="text-gray-500 bg-transparent px-6 py-2 rounded-lg font-medium hover:bg-gray-100">Cancel</button>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-2 rounded-lg font-semibold transition-colors">Update</button>
          </div>
        </form>
      </div>
    </Modal>
  </div>
</template>

<script>
import axios from 'axios'
import { ref, computed, onMounted } from 'vue'
import Modal from '@/components/common/Modal.vue'
import Input from '@/components/common/Input.vue'
import Select from '@/components/common/Select.vue'
import Button from '@/components/common/Button.vue'

export default {
  name: 'LinkGapAnalysis',
  components: { Modal, Input, Select, Button },
  setup() {
    const selectedFilter = ref('domains')
    const selectedCount = ref('at least 1')
    const searchQuery = ref('')
    const excludeUrl = ref('')
    const excludeType = ref('domain')
    const results = ref([])
    const selectedRow = ref(null)

    const sites = ref([
      { url: '', type: 'domain' },
      { url: '', type: 'domain' },
      { url: '', type: 'domain' }
    ])

    const addSite = () => {
      if (sites.value.length < 6) {
        sites.value.push({ url: '', type: 'domain' })
      }
    }

    const removeSite = (index) => {
      if (sites.value.length > 1) {
        sites.value.splice(index, 1)
      }
    }

    const analyzeLinks = () => {
      // console.log('Analyzing links with:', {
      //   filter: selectedFilter.value,
      //   count: selectedCount.value,
      //   sites: sites.value.filter(site => site.url.trim() !== ''),
      //   exclude: excludeUrl.value ? { url: excludeUrl.value, type: excludeType.value } : null
      // })
      // Here you would typically make an API call to analyze the links
    }

    const fetchResults = async () => {
      try {
        const resp = await axios.get('/api/backlinks/link-gap')
        results.value = resp.data.data.results
      } catch (err) {
        console.error('Failed to load link-gap data:', err)
      }
    }

    const filteredResults = computed(() => {
      if (!searchQuery.value) return results.value
      return results.value.filter(r =>
        r.criteria.title.toLowerCase().includes(searchQuery.value.toLowerCase()))
    })

    onMounted(() => {
      fetchResults()
    })

    // For the detail view
    const targetSites = ref(['chatgpt.com', 'dashboard.myaio.com', 'discord.com'])
    const backlinkData = ref([
      {
        id: 1,
        linkingUrl: 'www.google.com',
        da: 100,
        spamScore: 8,
        chatgptLink: 'www.google.com/url?q=http%3A%2F%2Ff1.gg',
        myaioLink: null,
        discordLink: 'www.google.com/url?q=https%3A%2F%2Fdiscord.gg%2FvsCxNSD&sa=D&sntz=1&usg=AFQjCNHWhw196RSd4EngdMK8GClw4gQSTw'
      },
      {
        id: 2,
        linkingUrl: 'youtube.com',
        da: 100,
        spamScore: 7,
        chatgptLink: null,
        myaioLink: null,
        discordLink: 'www.youtube.com/playlist?list=PLl3yM9aFtS6uh42YYIsFHHqJACKIlX8RW'
      },
      {
        id: 3,
        linkingUrl: 'cloudflare.com',
        da: 99,
        spamScore: 1,
        chatgptLink: 'blog.cloudflare.com/radar-2023-year-in-review/',
        myaioLink: null,
        discordLink: 'www.cloudflare.com/privacypolicy/'
      },
      {
        id: 4,
        linkingUrl: 'apple.com',
        da: 99,
        spamScore: 4,
        chatgptLink: 'discussions.apple.com/thread/254875282',
        myaioLink: null,
        discordLink: 'apps.apple.com/us/app/among-us/id1351168404'
      },
      {
        id: 5,
        linkingUrl: 'microsoft.com',
        da: 98,
        spamScore: 20,
        chatgptLink: 'learn.microsoft.com/en-us/azure/ai-services/openai/how-to/chatgpt',
        myaioLink: null,
        discordLink: 'devblogs.microsoft.com/directx/announcing-directx-12-ultimate/'
      }
    ])

    const getDAColor = (da) => {
      if (da >= 95) return '#3B82F6' // blue
      if (da >= 90) return '#10B981' // green  
      if (da >= 80) return '#F59E0B' // yellow
      return '#EF4444' // red
    }

    const getSpamScoreColor = (score) => {
      if (score <= 10) return 'bg-green-500'
      if (score <= 30) return 'bg-yellow-500'
      if (score <= 50) return 'bg-orange-500'
      return 'bg-red-500'
    }

    const getSpamScoreDot = (score) => {
      if (score == null) return 'bg-gray-300'
      if (score <= 10) return 'bg-green-500'
      if (score <= 30) return 'bg-yellow-500'
      if (score <= 50) return 'bg-orange-500'
      return 'bg-red-500'
    }

    const truncateUrl = (url) => {
      if (!url) return ''
      if (url.length <= 50) return url
      return url.substring(0, 47) + '...'
    }

    const showEditModal = ref(false)
    const editSites = ref([
      { url: 'chatgpt.com', type: 'domain' },
      { url: 'dashboard.myaio.com', type: 'domain' },
      { url: 'discord.com', type: 'domain' }
    ])
    const editExclude = ref({ url: 'jedusogybycos.cc', type: 'domain' })
    const addEditSite = () => {
      if (editSites.value.length < 6) {
        editSites.value.push({ url: '', type: 'domain' })
      }
    }
    const removeEditSite = (idx) => {
      if (editSites.value.length > 1) {
        editSites.value.splice(idx, 1)
      }
    }
    const submitEdit = () => {
      // handle update logic here
      showEditModal.value = false
    }

    return {
      selectedFilter,
      selectedCount,
      searchQuery,
      excludeUrl,
      excludeType,
      sites,
      addSite,
      removeSite,
      analyzeLinks,
      results,
      filteredResults,
      selectedRow,
      targetSites,
      backlinkData,
      getDAColor,
      getSpamScoreColor,
      truncateUrl,
      getSpamScoreDot,
      showEditModal,
      editSites,
      editExclude,
      addEditSite,
      removeEditSite,
      submitEdit
    }
  }
}
</script>