<template>
  <div class="min-h-screen ">
    <!-- Header Section -->
    <div class="p-6">
      <div class="flex justify-between items-start mb-6">
        <!-- Left side - Account info and description -->
        <div class="flex-1">
          <div class="flex gap-5 mb-5">
            <!-- Account Card - Clickable -->
            <div @click="showAccountDrawer = true"
              class="bg-slate-700/50 backdrop-blur-sm rounded-lg p-3 min-w-[315px] cursor-pointer hover:bg-slate-600/50 transition-colors"
              role="button" tabindex="0" @keydown.enter="showAccountDrawer = true"
              @keydown.space.prevent="showAccountDrawer = true" aria-label="Select Google Ads account">

              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <img src="https://dashboard.myaio.com/img/googleAdsIconPpc.svg" alt="Google Ads Icon"
                    class="w-8 h-8" />
                  <div>
                    <div class="text-white font-semibold">{{ selectedAccount ? selectedAccount.email : accountInfo.name
                    }}</div>
                    <div class="text-gray-300 text-sm">
                      {{ selectedAccount ? `Accounts: ${selectedAccount.accountCount}` : `Google Ads ID:
                      ${accountInfo.id}` }}
                    </div>
                  </div>
                </div>
                <div class="text-white" aria-hidden="true">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Upgrade Plan Button -->
            <button
              class="bg-gradient-to-r from-purple-600 via-purple-500 to-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2 hover:opacity-90 transition-opacity ">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                <path
                  d="M168.5 72L256 165l87.5-93-175 0zM383.9 99.1L311.5 176l129 0L383.9 99.1zm50 124.9L256 224 78.1 224 256 420.3 433.9 224zM71.5 176l129 0L128.1 99.1 71.5 176zm434.3 40.1l-232 256c-4.5 5-11 7.9-17.8 7.9s-13.2-2.9-17.8-7.9l-232-256c-7.7-8.5-8.3-21.2-1.5-30.4l112-152c4.5-6.1 11.7-9.8 19.3-9.8l240 0c7.6 0 14.8 3.6 19.3 9.8l112 152c6.8 9.2 6.1 21.9-1.5 30.4z" />
              </svg>
              <span>Upgrade Plan</span>
            </button>
          </div>

          <!-- Title and Description -->
          <div class="mb-4">
            <h1 class="text-3xl font-bold text-white mb-3">Google Ads Launch Wizard</h1>
            <p class="text-gray-300 text-lg leading-relaxed max-w-4xl">
              Effortlessly create high-performance ad campaigns with a streamlined, step-by-step process.
              From defining your business details to launching targeted ads, this powerful tool leverages AI
              to simplify campaign creation, ensuring your products reach the right audience with precision and ease.
            </p>
          </div>

          <!-- Create Campaign Button -->
          <button @click="showGoogleWizardModal = true"
            class="bg-blue-500 hover:bg-blue-700 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition-colors mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            aria-label="Create new campaign">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512" aria-hidden="true">
              <path
                d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z" />
            </svg>
            <span>Create new campaign</span>
          </button>

          <!-- Campaign Counter -->
          <div class="flex items-center gap-2 text-gray-300">
            <span>Consumed Campaigns:</span>
            <div class="flex items-center gap-1">
              <div class="w-3 h-3 rounded-full border border-gray-400" role="img" aria-label="Campaign usage indicator">
              </div>
              <span>{{ consumedCampaigns }} of {{ totalCampaigns }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Table Section -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Filter Tabs -->
        <nav class="border-b border-gray-200" role="tablist" aria-label="Filter tabs">
          <div class="flex ">
            <button v-for="(tab, index) in filterTabs" :key="tab.id" @click="selectTab(tab, index)" :class="[
              'px-4 py-2 border-b-2 transition-colors focus:outline-none ',
              activeTabIndex === index ? 'border-blue-500 bg-blue-50' : 'border-transparent hover:bg-gray-50',
              index > 1 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
            ]" role="tab" :aria-selected="activeTabIndex === index" :aria-controls="`${tab.id}-panel`"
              :id="`${tab.id}-tab`" :tabindex="activeTabIndex === index ? 0 : -1" :disabled="index > 1">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-600">{{ tab.title }}</p>
                  <div class="flex items-center gap-2 mt-1">
                    <span :class="activeTabIndex === index ? 'text-gray-900 font-medium' : 'text-gray-600'">
                      {{ tab.selected }}
                    </span>
                    <svg class="w-4 h-4" :class="activeTabIndex === index ? 'text-gray-600' : 'text-gray-400'"
                      fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                      <path
                        d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                    </svg>
                  </div>
                </div>
              </div>
            </button>
          </div>
        </nav>

        <!-- Tab Panels -->
        <div role="tabpanel" :id="`${filterTabs[activeTabIndex].id}-panel`"
          :aria-labelledby="`${filterTabs[activeTabIndex].id}-tab`">
          <!-- Business Table View -->
          <div v-if="activeTabIndex === 0">
            <!-- Filters Section -->


            <!-- Business Table -->
            <div class="overflow-x-auto">
              <table class="w-full table-fixed" role="table" aria-label="Business list">
                <caption class="sr-only">List of businesses with their status and actions</caption>
                <thead class="bg-gray-50 border-b border-gray-200">
                  <tr>
                    <th scope="col"
                      class="w-1/4 px-6 py-3 text-left text-sm font-bold text-gray-900 border-r border-gray-200">
                      Business name</th>
                    <th scope="col"
                      class="w-1/4 px-6 py-3 text-left text-sm font-bold text-gray-900 border-r border-gray-200">
                      Business URL</th>
                    <th scope="col"
                      class="w-1/4 px-6 py-3 text-left text-sm font-bold text-gray-900 border-r border-gray-200">Status
                    </th>
                    <th scope="col" class="w-1/4 px-6 py-3 text-left text-sm font-bold text-gray-900">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-if="filteredBusinesses.length === 0">
                    <td colspan="4" class="px-6 py-16">
                      <div class="flex flex-col items-center justify-center text-gray-500">
                        <svg class="w-16 h-16 mb-4 text-gray-300" viewBox="0 0 64 41" fill="none" aria-hidden="true">
                          <ellipse cx="32" cy="33" rx="32" ry="7" fill="#f3f4f6" />
                          <g fill="#e5e7eb">
                            <path
                              d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                            <path
                              d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                          </g>
                        </svg>
                        <p class="text-lg">No businesses found</p>
                      </div>
                    </td>
                  </tr>
                  <tr v-for="business in filteredBusinesses" :key="business.id"
                    class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-3 text-sm text-gray-900 border-r border-gray-200 truncate">{{ business.name }}
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-900 border-r border-gray-200 truncate">
                      <a :href="business.url" target="_blank" rel="noopener noreferrer"
                        class="text-blue-600 hover:underline">
                        {{ business.url }}
                      </a>
                    </td>
                    <td class="px-6 py-3 border-r border-gray-200">
                      <span :class="getStatusClass(business.status)"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                        :aria-label="`Status: ${business.status}`">
                        {{ business.status }}
                      </span>
                    </td>
                    <td class="px-6 py-3">
                      <div class="flex items-center gap-2">
                        <button @click="viewCampaigns(business)"
                          class="px-3 py-1 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
                          :aria-label="`View campaigns for ${business.name}`">
                          View Campaigns
                        </button>
                        <button @click="editSetup(business)"
                          class="px-3 py-1 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
                          :aria-label="`Edit setup for ${business.name}`">
                          Edit Setup
                        </button>
                        <button @click="deleteBusiness(business)"
                          class="p-1 text-gray-500 hover:text-red-600 transition-colors focus:outline-none  focus:ring-offset-2 rounded"
                          :aria-label="`Delete ${business.name}`">
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                            <path
                              d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                          </svg>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Campaign Table View -->
          <div v-else-if="activeTabIndex === 1">
            <!-- Filters Section -->
            <div class="bg-gray-50 p-4 border-b border-gray-200">
              <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-3 flex-wrap">
                  <!-- Status Filter -->
                  <div class="relative">
                    <button
                      class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors focus:outline-none "
                      aria-label="Filter by status" aria-expanded="false" aria-haspopup="listbox">
                      <span class="text-sm font-medium text-gray-700">Status</span>
                      <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                        <path
                          d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                      </svg>
                    </button>
                  </div>

                  <!-- Search Filter -->
                  <div class="relative">
                    <button
                      class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors focus:outline-none "
                      aria-label="Search campaigns" aria-expanded="false">
                      <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                      </svg>
                      <span class="text-sm font-medium text-gray-700">Campaign / Product</span>
                      <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                        <path
                          d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                      </svg>
                    </button>
                  </div>

                  <!-- Budget Filter -->
                  <div class="relative">
                    <button
                      class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors focus:outline-none "
                      aria-label="Filter by budget" aria-expanded="false" aria-haspopup="listbox">
                      <span class="text-sm font-medium text-gray-700">Budget</span>
                      <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                        <path
                          d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                      </svg>
                    </button>
                  </div>

                  <div class="text-sm text-gray-600" role="status" aria-live="polite">
                    Campaigns: {{ campaigns.length }}
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <button
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2"
                    aria-label="View all campaign performance">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512" aria-hidden="true">
                      <path
                        d="M160 80c0-26.5 21.5-48 48-48l32 0c26.5 0 48 21.5 48 48l0 352c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48l0-352zM0 272c0-26.5 21.5-48 48-48l32 0c26.5 0 48 21.5 48 48l0 160c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48L0 272zM368 96l32 0c26.5 0 48 21.5 48 48l0 288c0 26.5-21.5 48-48 48l-32 0c-26.5 0-48-21.5-48-48l0-288c0-26.5 21.5-48 48-48z" />
                    </svg>
                    <span class="text-sm font-medium">View All Campaign performance</span>
                  </button>
                  <a href="https://ads.google.com/aw/campaigns?ocid=1176532427" target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                    aria-label="Open campaigns in Google Ads (opens in new tab)">
                    <img src="https://dashboard.myaio.com/img/googleIcon.svg" alt="" class="w-4 h-4" />
                    <span class="text-sm font-bold text-gray-700">Open in Google Ads</span>
                  </a>
                </div>
              </div>
            </div>

            <!-- Campaign Table -->
            <div class="overflow-x-auto">
              <table class="w-full" role="table" aria-label="Campaign list">
                <caption class="sr-only">List of Google Ads campaigns with their status, type, and budget information
                </caption>
                <thead class="bg-gray-50 border-b border-gray-200">
                  <tr>

                    <th scope="col"
                      class="px-4 py-2 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">Status
                    </th>
                    <th scope="col"
                      class="px-4 py-2 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">Campaign
                      / Product</th>
                    <th scope="col"
                      class="px-4 py-2 text-center text-sm font-semibold text-gray-900 border-r border-gray-200">
                      <div class="flex items-center justify-center gap-1">
                        <span>Negative Keywords Sync</span>
                        <button class="text-gray-400 hover:text-gray-600"
                          aria-label="Information about Negative Keywords Sync">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                        </button>
                      </div>
                    </th>
                    <th scope="col"
                      class="px-4 py-2 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">Type</th>
                    <th scope="col"
                      class="px-4 py-2 text-center text-sm font-semibold text-gray-900 border-r border-gray-200">Ads
                    </th>
                    <th scope="col"
                      class="px-4 py-2 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">Campaign
                      budget / day</th>
                    <th scope="col" class="px-4 py-2 text-center text-sm font-semibold text-gray-900">
                      <span class="sr-only">Actions</span>
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="campaign in campaigns" :key="campaign.id" class="hover:bg-gray-50 transition-colors">

                    <td class="px-4 py-3 border-r border-gray-200">
                      <button @click="toggleDropdown(campaign.id)"
                        class="flex items-center gap-2 hover:bg-gray-100 rounded px-2 py-1 transition-colors focus:outline-none "
                        :aria-expanded="campaign.dropdownOpen" :aria-label="`Campaign status: ${campaign.status}`">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                          aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-700">{{ campaign.status }}</span>
                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                          <path
                            d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                        </svg>
                      </button>
                    </td>
                    <td class="px-4 py-3 border-r border-gray-200 ">
                      <div class="flex justify-between items-center">
                        <div class="text-sm font-medium text-gray-900">{{ campaign.name }}</div>
                        <div class="flex items-center gap-4">
                          <button @click="viewCampaignStats(campaign)"
                            class="text-gray-400 hover:text-blue-600 transition-colors focus:outline-none focus:ring-offset-2 rounded"
                            :aria-label="`View statistics for ${campaign.name}`">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                          </button>
                          <button @click="editCampaign(campaign)"
                            class="text-gray-400 hover:text-blue-600 transition-colors focus:outline-none  focus:ring-offset-2 rounded"
                            :aria-label="`Edit ${campaign.name}`">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                              <path
                                d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                            </svg>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td class="px-8 py-3 text-center border-r border-gray-200">
                      <div class="flex items-center justify-between gap-3">
                        <button @click="toggleSync(campaign.id)" :class="[
                          'relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none focus:ring-offset-2',
                          campaign.syncEnabled ? 'bg-blue-600' : 'bg-gray-300'
                        ]" role="switch" :aria-checked="campaign.syncEnabled"
                          :aria-label="`Toggle negative keywords sync for ${campaign.name}`">
                          <span :class="[
                            'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                            campaign.syncEnabled ? 'translate-x-5' : 'translate-x-1'
                          ]" aria-hidden="true" />
                        </button>
                        <button @click="viewSyncDetails(campaign)"
                          class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center gap-1 focus:outline-none focus:underline"
                          :aria-label="`View sync details for ${campaign.name}`">
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 576 512" aria-hidden="true">
                            <path
                              d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                          </svg>
                          <span>View</span>
                        </button>
                      </div>
                    </td>
                    <td class="px-4 py-3 border-r border-gray-200">
                      <span class="text-sm text-gray-700">{{ campaign.type }}</span>
                    </td>
                    <td class="px-4 py-3 text-center border-r border-gray-200">
                      <span class="text-sm text-gray-700">{{ campaign.ads }}</span>
                    </td>
                    <td class="px-4 py-3 border-r border-gray-200">
                      <div class="flex items-center justify-between gap-2">
                        <span class="text-sm text-gray-700">{{ campaign.budget }}</span>
                        <button @click="editBudget(campaign)"
                          class="text-gray-400 hover:text-blue-600 transition-colors focus:outline-none  focus:ring-offset-2 rounded"
                          :aria-label="`Edit budget for ${campaign.name}`">
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                            <path
                              d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                          </svg>
                        </button>
                      </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                      <button @click="showMoreOptions(campaign.id)"
                        class="text-gray-400 hover:text-gray-600 transition-colors focus:outline-none  focus:ring-offset-2 rounded p-1"
                        :aria-label="`More options for ${campaign.name}`" aria-haspopup="menu">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 128 512">
                          <path
                            d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z" />
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <nav class="bg-gray-50 px-6 py-4 border-t border-gray-200" aria-label="Pagination">
              <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700" role="status" aria-live="polite">
                  1-{{ campaigns.length }} of {{ campaigns.length }} results shown
                </div>
                <div class="flex items-center gap-2">
                  <button
                    class="px-3 py-1 text-sm text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed focus:outline-none"
                    disabled aria-label="Previous page">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                      <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                    </svg>
                  </button>
                  <button
                    class="px-3 py-1 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    aria-current="page">
                    1
                  </button>
                  <button
                    class="px-3 py-1 text-sm text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed focus:outline-none"
                    disabled aria-label="Next page">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512" aria-hidden="true">
                      <path
                        d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                    </svg>
                  </button>
                </div>
              </div>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <GoogleAdsLaunchWizardModal :visible="showGoogleWizardModal" @close="showGoogleWizardModal = false" />
    <!-- Account Selection Drawer -->
    <div v-if="showAccountDrawer" class="fixed inset-0 bg-black bg-opacity-50 z-40 transition-opacity"
      @click="showAccountDrawer = false"></div>

    <div :class="[
      'fixed top-0 right-0 h-full bg-white shadow-2xl z-50 transform transition-transform duration-300 ease-in-out',
      showAccountDrawer ? 'translate-x-0' : 'translate-x-full'
    ]" style="width: 665px;">
      <!-- Drawer Header -->
      <div class="border-b border-gray-200 p-6">
        <div class="flex items-center gap-4 mb-6">
          <!-- Google Ads Logo -->
          <div class="flex-shrink-0">
            <img src="https://dashboard.myaio.com/img/googleAdsIconPpc.svg" alt="Google Ads Icon" class="w-10 h-10" />
          </div>

          <!-- Header Content -->
          <div class="flex-1 flex items-center justify-between">
            <div>
              <h2 class="text-xl font-semibold text-gray-900 mb-1">Select Google Ads Account</h2>
              <p class="text-gray-600 text-xs mb-1">Choose the Google Ads account for MY AIO Ads.</p>
              <p class="text-gray-600 text-xs">The Standard Plan supports only one account.</p>
            </div>

            <!-- New Account Button -->
            <div class="flex-shrink-0">
              <button disabled
                class="bg-gray-400 text-white px-4 py-2 rounded-lg flex items-center gap-2 opacity-50 cursor-not-allowed">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path
                    d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM232 344l0-64-64 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l64 0 0-64c0-13.3 10.7-24 24-24s24 10.7 24 24l0 64 64 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-64 0 0 64c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
                </svg>
                <span>New account</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 mb-3"></div>

        <!-- Search Input -->
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
              <path
                d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
            </svg>
          </div>
          <input v-model="searchQuery" type="text" placeholder="Search"
            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500" />
        </div>
      </div>

      <!-- Drawer Body -->
      <div class="p-4 h-full overflow-y-auto pb-10">
        <div class="space-y-3">
          <!-- Account Item -->
          <div v-for="account in filteredAccounts" :key="account.id" @click="selectAccount(account)"
            class="bg-white border border-gray-200 rounded-lg px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <!-- Account Email -->
                <div class="text-lg font-medium text-gray-900 mb-2">
                  {{ account.email }}
                </div>

                <!-- Account Status -->
                <div class="flex items-center gap-2">
                  <div class="flex items-center gap-2">
                    <!-- Status Icon -->
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 576 512">
                      <path
                        d="M0 192c0-17.7 14.3-32 32-32l320 0c17.7 0 32 14.3 32 32c0 2.3-.3 4.6-.7 6.8C309.8 220 256 287.7 256 368c0 11.4 1.1 22.5 3.1 33.3c-11.1 5.1-22.9 9-35.1 11.5l0 67.2c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-67.2C87 398 32 333.4 32 256l0-32c-17.7 0-32-14.3-32-32zM64 32C64 14.3 78.3 0 96 0s32 14.3 32 32l0 96-64 0 0-96zm192 0c0-17.7 14.3-32 32-32s32 14.3 32 32l0 96-64 0 0-96z" />
                    </svg>
                    <!-- Score -->
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm font-medium">
                      {{ account.score }}
                    </span>
                  </div>

                  <!-- View Accounts Button -->
                  <button @click.stop="viewAccountDetails(account)"
                    class="ml-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md flex items-center gap-2 text-sm transition-colors">
                    <span>View accounts</span>
                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 448 512">
                      <path
                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- No Results -->
          <div v-if="filteredAccounts.length === 0" class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-4.418 0-8-3.582-8-8s3.582-8 8-8 8 3.582 8 8c0 1.042-.2 2.036-.565 2.947z" />
            </svg>
            <p class="text-gray-500">No accounts found matching your search.</p>
          </div>
        </div>
      </div>

      <!-- Close Button -->
      <button @click="showAccountDrawer = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 p-2">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </div>
</template>

<script>
import { ref, reactive, computed, onMounted } from 'vue'
import GoogleAdsLaunchWizardModal from '@/components/common/GoogleAdsLaunchWizardModal.vue'
import Modal from '@/components/common/Modal.vue'
import axios from 'axios'

export default {
  name: 'GoogleAdsWizard',
  components: {
    Modal,
    GoogleAdsLaunchWizardModal
  },
  setup() {
    // Existing reactive data
    const showGoogleWizardModal = ref(false)
    const showAccountDrawer = ref(false)
    const searchQuery = ref('')
    const selectedAccount = ref(null)

    const accounts = ref([])
    const businesses = ref([])

    const activeTabIndex = ref(0)
    const businessSearchQuery = ref('')
    const campaigns = ref([])


    const accountInfo = reactive({
      name: 'Speedy Garage',
      id: '1176532427'
    })

    const consumedCampaigns = ref(3)
    const totalCampaigns = ref(100)

    // Campaign form data
    const campaignForm = reactive({
      googleAdsAccount: 'Speedy Garage',
      businessName: '',
      websiteUrl: '',
      language: 'English',
      location: '',
      moneyMaking: '',
      brandIdentity: '',
      uniqueValue: '',
      description: ''
    })

    // Updated filter tabs
    const filterTabs = ref([
      {
        id: 'business',
        title: 'Business',
        selected: 'Google Ads'
      },
      {
        id: 'campaign',
        title: 'Campaign',
        selected: 'All Campaigns'
      },
      {
        id: 'adgroup',
        title: 'Ad group',
        selected: 'Select'
      },
      {
        id: 'adcopy',
        title: 'Ad Copy',
        selected: 'Select'
      }
    ])

    //====================api integrations==================//
    onMounted(async () => {
      try {
        const [acctRes, busRes] = await Promise.all([
          axios.get('/api/ppc/google-ads-accounts'),
          axios.get('/api/ppc/google-ads-businesses')
        ])
        accounts.value = acctRes.data.data
        businesses.value = busRes.data.data
      } catch (err) {
        console.error('Failed to load accounts or businesses:', err)
      }
    })

    //=========================================================//


    // Computed properties
    const filteredBusinesses = computed(() => {
      if (!businessSearchQuery.value) {
        return businesses.value
      }

      return businesses.value.filter(business =>
        business.name.toLowerCase().includes(businessSearchQuery.value.toLowerCase()) ||
        business.url.toLowerCase().includes(businessSearchQuery.value.toLowerCase())
      )
    })

    const filteredAccounts = computed(() => {
      if (!searchQuery.value) {
        return accounts.value
      }

      return accounts.value.filter(account =>
        account.email.toLowerCase().includes(searchQuery.value.toLowerCase())
      )
    })

    const allCampaignsSelected = computed(() => {
      return campaigns.value.length > 0 && campaigns.value.every(c => c.selected)
    })

    const isFormValid = computed(() => {
      return campaignForm.businessName.trim() !== '' &&
        campaignForm.websiteUrl.trim() !== '' &&
        campaignForm.description.trim() !== ''
    })

    // Methods
    const selectTab = (tab, index) => {
      if (index <= 1) {
        activeTabIndex.value = index
      }
    }

    const getStatusClass = (status) => {
      const statusClasses = {
        'Active': 'bg-green-100 text-green-800',
        'Pending': 'bg-yellow-100 text-yellow-800',
        'Inactive': 'bg-red-100 text-red-800',
        'Draft': 'bg-gray-100 text-gray-800'
      }
      return statusClasses[status] || 'bg-gray-100 text-gray-800'
    }

    const getActionText = (status) => {
      const actionTexts = {
        'Active': 'Manage',
        'Pending': 'Review',
        'Inactive': 'Activate',
        'Draft': 'Continue Setup'
      }
      return actionTexts[status] || 'View'
    }

    const handleBusinessAction = (business) => {
      console.log('Business action:', business)
    }

    const viewCampaigns = (business) => {
      console.log('View campaigns for:', business)
      // Navigate to campaigns view for this business
      activeTabIndex.value = 1
    }

    const editSetup = (business) => {
      console.log('Edit setup for:', business)
      // Open edit modal or navigate to edit page
    }

    const deleteBusiness = (business) => {
      if (confirm(`Are you sure you want to delete "${business.name}"?`)) {
        console.log('Delete business:', business)
        // Remove business from list
        const index = businesses.value.findIndex(b => b.id === business.id)
        if (index > -1) {
          businesses.value.splice(index, 1)
        }
      }
    }

    const toggleAllCampaigns = (event) => {
      const isChecked = event.target.checked
      campaigns.value.forEach(campaign => {
        campaign.selected = isChecked
      })
    }

    const toggleSync = (campaignId) => {
      const campaign = campaigns.value.find(c => c.id === campaignId)
      if (campaign) {
        campaign.syncEnabled = !campaign.syncEnabled
      }
    }

    const toggleDropdown = (campaignId) => {
      const campaign = campaigns.value.find(c => c.id === campaignId)
      if (campaign) {
        campaign.dropdownOpen = !campaign.dropdownOpen
      }
    }

    const editCampaign = (campaign) => {
      console.log('Edit campaign:', campaign)
    }

    const editBudget = (campaign) => {
      console.log('Edit budget for campaign:', campaign)
    }

    const viewCampaignStats = (campaign) => {
      console.log('View stats for campaign:', campaign)
    }

    const viewSyncDetails = (campaign) => {
      console.log('View sync details for campaign:', campaign)
    }

    const showMoreOptions = (campaignId) => {
      console.log('Show more options for campaign:', campaignId)
    }

    const handleContinue = () => {
      if (isFormValid.value) {
        console.log('Campaign form data:', campaignForm)
        showGoogleWizardModal.value = false
        consumedCampaigns.value += 1
      }
    }

    // Account drawer methods
    const selectAccount = (account) => {
      selectedAccount.value = account
      showAccountDrawer.value = false
      console.log('Selected account:', account)
    }

    const viewAccountDetails = (account) => {
      console.log('View account details:', account)
      // Handle view account details logic here
    }

    // Google Ads Launch Wizard modal methods
    const handleCloseCreateCampaign = () => {
      showGoogleWizardModal.value = false
    }

    const handleCreateCampaign = (campaignData) => {
      console.log('Creating Google Ads campaign with data:', campaignData)
      // Here you can add your campaign creation logic
      // For example: make API call to create campaign
      showGoogleWizardModal.value = false
    }

    return {
      // Reactive data
      showGoogleWizardModal,
      showAccountDrawer,
      searchQuery,
      selectedAccount,
      accountInfo,
      consumedCampaigns,
      totalCampaigns,
      filterTabs,
      businesses,
      campaigns,
      campaignForm,
      activeTabIndex,
      businessSearchQuery,
      accounts,
      campaigns,

      // Computed
      filteredBusinesses,
      filteredAccounts,
      allCampaignsSelected,
      isFormValid,

      // Methods
      selectTab,
      getStatusClass,
      getActionText,
      handleBusinessAction,
      viewCampaigns,
      editSetup,
      deleteBusiness,
      toggleAllCampaigns,
      toggleSync,
      toggleDropdown,
      editCampaign,
      editBudget,
      viewCampaignStats,
      viewSyncDetails,
      showMoreOptions,
      handleContinue,
      selectAccount,
      viewAccountDetails,
      handleCloseCreateCampaign,
      handleCreateCampaign
    }
  }
}
</script>

<style scoped>
/* Gradient background */
.bg-gradient-to-br {
  background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 50%, #1e40af 100%);
}

/* Table styles */
table {
  border-collapse: collapse;
}

th {
  position: sticky;
  top: 0;
  z-index: 10;
}

/* Focus styles */
:focus {
  outline: 2px solid transparent;
  outline-offset: 2px;
}

:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Transitions */
.transition-colors {
  transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
}

.transition-transform {
  transition: transform 0.2s ease-in-out;
}

/* Custom checkbox styles */
input[type="checkbox"] {
  cursor: pointer;
}

input[type="checkbox"]:checked {
  background-color: #3b82f6;
  border-color: #3b82f6;
}

/* Scrollbar styles */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #555;
}

/* Skip link for accessibility */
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

/* Drawer scrollbar styles */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Smooth animations */
.transition-transform {
  transition: transform 0.3s ease-in-out;
}

/* Ensure drawer is above everything */
.z-50 {
  z-index: 9999;
}

.z-40 {
  z-index: 9998;
}
</style>