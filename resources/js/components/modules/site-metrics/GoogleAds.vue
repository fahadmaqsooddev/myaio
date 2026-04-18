<template>
  <OverlappingContentWrapper  header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5">
    <template #header>
      <SiteMetricsSearch
        v-model:domain="apiData.searchForm.domain"
        v-model:country="apiData.searchForm.country"
        :consumed="apiData.searchForm.used"
        :total="apiData.searchForm.quota"
        @search="handleSearch"
        :input-editable="false"
      />
    </template>
    <template #content>
      <div class="max-w-screen-2xl mx-auto flex flex-col gap-6 -mt-10">
        <TabsSwitch v-model:activeTab="AdType" :tabs="allAds"/>
        <div class="flex items-center gap-3">
          <!-- Country Filter -->
          <div class="flex items-center gap-2 bg-gray-900 text-white px-3 py-1.5 rounded-md text-sm font-medium border-1 border-white h-10">
            <span class="fi">{{  apiData.searchForm.country.flag  }}</span>
            <span>{{ apiData.searchForm.country.name }}</span>
          </div>
          <!-- Month -->
          <MonthYearPicker
            v-model="apiData.month"
            :start-year="2012"
            :autopick-latest="true"
            :selector-style="'bg-gray-900 text-white'"
          />
        </div>
        <div v-if="AdType === 'Copies'">
          <!-- Main White Card -->
          <div class="bg-white rounded-lg shadow-lg p-6">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-6">
              <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">All ad copies: {{ apiData.ads.length }}</span>
              </div>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Export</span>
              </button>
            </div>

            <!-- Filter Row -->
            <div class="flex flex-wrap items-center gap-3 mb-6">
              <div v-for="filter in ['Q Title', 'Q Description', 'Q URL']" :key="filter" class="relative">
                <select class="appearance-none px-4 py-2 border border-gray-300 rounded-md text-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-8 min-w-[180px]">
                  <option value="">{{ filter.replace('Q ', '') }}</option>
                  <option value="contains">Contains</option>
                  <option value="word-match">Word match</option>
                  <option value="exact-match">Exact match</option>
                  <option value="begins-with">Begins with</option>
                  <option value="ends-with">Ends with</option>
                  <option value="does-not-contain">Does not contain</option>
                </select>
              </div>
              
              <div class="relative">
                <select class="appearance-none px-4 py-2 border border-gray-300 rounded-md text-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-8 min-w-[180px]">
                  <option value="">Advanced filters</option>
                  <option value="include">Include</option>
                  <option value="exclude">Exclude</option>
                  <option value="url-filter">URL Filter</option>
                  <option value="title-filter">Title Filter</option>
                  <option value="description-filter">Description Filter</option>
                </select>
              </div>
            </div>

          <Pagination
            :items="apiData.ads"
            v-slot="{ paged }"
            :show-page-size-dropdown="true"
            :page-size-options="[10, 25, 50,100]"
          >
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-6">
              <div v-for="ad in paged" :key="ad.title" class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 p-4 min-h-[140px] flex flex-col justify-between">
                <div class="space-y-2">
                  <div class="font-semibold text-blue-600 text-sm leading-tight line-clamp-2">
                    {{ ad.title }}
                  </div>
                  <div class="text-green-600 text-xs leading-tight line-clamp-2">
                    {{ ad.url }}
                  </div>
                  <div class="text-gray-500 text-xs leading-tight line-clamp-3">
                    {{ ad.description }}
                  </div>
                </div>
                <div class="text-blue-600 text-xs hover:underline cursor-pointer mt-2">
                  view more 1 keywords
                </div>
              </div>
            </div>
          </Pagination>
          </div>
        </div>
        <div v-if="AdType === 'History'" class="bg-white rounded-lg shadow-lg p-6">
          <!-- Filter Row -->
          <div class="flex flex-wrap items-center gap-3 mb-6">
            <div class="relative w-64">
              <div class="flex items-center border border-gray-200 rounded-md bg-white px-3 hover:border-gray-300 focus-within:border-blue-500 focus-within:ring-1 focus-within:ring-blue-500">
                <svg class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" placeholder="Keyword" class="text-sm focus:outline-none focus:ring-0 flex-1 min-w-0 border-none px-0" />
                <svg class="w-4 h-4 text-gray-400 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
            
            <div v-for="filter in ['CPC', 'Search volume', 'Traffic']" :key="filter" class="relative">
              <select class="appearance-none px-4 py-2 border border-gray-200 rounded-md text-sm bg-white text-gray-700 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-8 min-w-[180px]">
                <option value="">{{ filter }}</option>
                <option value="asc">Low to High</option>
                <option value="desc">High to Low</option>
              </select>
            </div>
            
            <div class="relative">
              <select class="appearance-none px-4 py-2 border border-gray-200 rounded-md text-sm bg-white text-gray-700 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-8 min-w-[180px]">
                <option value="">Advanced filters</option>
                <option value="include">Include</option>
                <option value="exclude">Exclude</option>
              </select>
            </div>
          </div>
          <Pagination
            :items="apiData.history"
            v-slot="{ paged }"
            :show-page-size-dropdown="true"
            :page-size-options="[10, 25, 50,100]"
          >
          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Keyword</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider cursor-pointer">
                    Coverage
                    <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                    </svg>
                  </th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">
                    <div>Last Month Values</div>
                    <div class="text-xs font-normal">Volume</div>
                  </th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">CPC</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Traffic</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="row in paged" :key="row.keyword" class="hover:bg-gray-50">
                  <td class="px-4 py-3 text-blue-600 hover:underline cursor-pointer font-medium">
                    {{ row.keyword }}
                  </td>
                  <td class="px-4 py-3 text-gray-700">{{ row.coverage }}</td>
                  <td class="px-4 py-3 text-gray-700">{{ row.volume }}</td>
                  <td class="px-4 py-3 text-gray-700">{{ row.cpc }}</td>
                  <td class="px-4 py-3 text-gray-700">{{ row.traffic }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          </Pagination>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref,reactive } from "vue";

import OverlappingContentWrapper from "../../common/OverlappingContentWrapper.vue";
import SiteMetricsSearch from "./SiteMetricsSearch.vue";
import { buildOptionsFromList } from "../../../../utils/helper";
import TabsSwitch from "../../common/TabsSwitch.vue";
import MonthYearPicker from "../../common/MonthYearPicker.vue";
import Pagination from "../../common/Pagination.vue";

// Country selectors
const apiData=reactive({
  searchForm:{
    domain : "podium",
    country : {name: 'Algeria', iso2: 'DZ', dialCode: '+213', flag: '🇩🇿'},
    domainTypeOptions:['Domain', 'Subdomain', 'URL', 'Prefix'],
    domainType:"Domain",
    used : 122,
    quota : 500,
  },
  allAds:['Copies' , 'History'],
  month:null,
  ads: [
  {
    title: "Podium–Powered by AI",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Reviews, Messaging & More | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Grow Your Business Faster",

    url: "https://www.podium.com",

    description:
      "Get More Sales — Use AI to drive business growth with text marketing, AI, call summaries, and lead response.",
  },

  {
    title: "Reviews, Messaging & More | Podium–AI Employee",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Podium Text Marketing",

    url: "https://www.podium.com",

    description:
      "Official Site — Podium's text marketing platform is powered by AI and built to help you grow your...",
  },

  {
    title: "The Better Way to Grow | Get More Leads",

    url: "https://www.podium.com",

    description:
      "See how local businesses are generating 36% more sales and getting paid faster.",
  },

  {
    title: "Podium–AI Lead Gen Software | Grow Your Business",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Reviews, Messaging & More | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Reviews, Messaging & More",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Podium Text Marketing",

    url: "https://www.podium.com",

    description:
      "Podium Messaging Software — Podium's text marketing platform is powered by AI and built to help you grow your...",
  },

  {
    title: "Book Appointments 24/7 | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Grow Your Business with Podium",

    url: "https://www.podium.com",

    description:
      "See how local businesses are generating 36% more sales and getting paid faster. Easy-to-use tools to get...",
  },

  {
    title: "Podium Demo",

    url: "https://www.podium.com",

    description:
      "See what Podium Can Do — See how local businesses are generating 36% more sales and getting paid faster.",
  },

  {
    title: "Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Reviews, Messaging & More",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Grow Your Business with Podium",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Start Texting Your Customers | Trusted by 100,000+ Businesses",

    url: "https://www.podium.com",

    description:
      "See how local businesses are generating 36% more sales and getting paid faster. Easy-to-use tools to get...",
  },

  {
    title: "Grow Your Business Faster | Respond First to Sales Leads",

    url: "https://www.podium.com",

    description:
      "Use AI to drive business growth with text marketing, AI call summaries, and lead response. Meet Jerry, your...",
  },

  {
    title: "Reviews, Messaging & More | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Podium–Powered by AI",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Grow Your Business with Podium | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Get Leads and Close Sales",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },

  {
    title: "Reviews, Messaging & More | Podium–AI Lead Gen Software",

    url: "https://www.podium.com",

    description:
      "Podium is built to help you get and convert more leads—faster & with the power of AI. Podium's AI-powered lead...",
  },

  {
    title: "Grow Your Business Faster",

    url: "https://www.podium.com",

    description:
      "Get More Sales — Use AI to drive business growth with text marketing, AI, call summaries, and lead response.",
  },

  {
    title: "Podium–AI Lead Gen Software | Get & Convert More Leads",

    url: "https://www.podium.com",

    description:
      "Podium–AI Lead Gen Software — Podium is built to help you get and convert more leads—faster & with the power of AI.",
  },
  ],
  history: [
  {
    keyword: "synthesis tutor",

    coverage: "25 %",

    volume: "2.9K",

    cpc: "$0",

    traffic: "0",

    months: [1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0],
  },

  {
    keyword: "elon musk homeschool",

    coverage: "25 %",

    volume: "90",

    cpc: "$0",

    traffic: "0",

    months: [1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
  },

  {
    keyword: "synthesis ai tutor",

    coverage: "25 %",

    volume: "140",

    cpc: "$0",

    traffic: "0",

    months: [1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
  },

  {
    keyword: "math tutoring",

    coverage: "25 %",

    volume: "9.9K",

    cpc: "$0",

    traffic: "0",

    months: [1, 3, 0, 0, 5, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
  },

  {
    keyword: "ai math teacher",

    coverage: "16.67 %",

    volume: "40",

    cpc: "$0",

    traffic: "0",

    months: [0, 0, 2, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
  },
]
})

const allAds= buildOptionsFromList(apiData.allAds, 'Ads',false);
const AdType = ref(allAds[0]?.key ?? null);
const handleSearch = ({ domain, country ,domainType}) => {
  console.log(domain,(domainType ?? apiData.searchForm.domainType),country )
}
</script>
