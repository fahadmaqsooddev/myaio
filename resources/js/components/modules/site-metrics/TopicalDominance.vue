<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5">
    <template #header>
      <div class="">
        <SiteMetricsSearch
          v-model:domain="mainDomain"
          v-model:country="selectedHeaderCountry"
          :consumed="quotaUsed"
          :total="quotaTotal"
          @search="handleSearch"
          :input-editable="false"
        />
        <div class="mb-6">
          <div class="border-b border-gray-200">
              <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button 
                  @click="activeTab = 'specific'"
                  :class="[
                    'whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'specific' 
                      ? 'border-purple-600 text-purple-600' 
                      : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                  ]"
                >
                  Specific topic
                </button>
                <button 
                  @click="activeTab = 'broad'"
                  :class="[
                    'whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'broad' 
                      ? 'border-purple-600 text-purple-600' 
                      : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                  ]"
                >
                  Broad topic
                </button>
                <button 
                  @click="activeTab = 'knowledge'"
                  :class="[
                    'whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'knowledge' 
                      ? 'border-purple-600 text-purple-600' 
                      : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                  ]"
                >
                  Knowledge domain
                </button>
              </nav>
          </div>
        </div>
      </div>
      <div class="bg-gray-800 text-white rounded-lg p-6 flex space-x-8 relative">
        <div class="w-1/4">
          <h3 class="font-semibold mb-1">Competitors</h3>
          <p class="text-sm text-gray-400 mb-4">Comparing {{ activeCompetitors.length }} domain<span
              v-if="activeCompetitors.length !== 1">s</span></p>
          <button class="text-blue-400 text-sm" @click="showCompetitorModal = true">+ Add competitor</button>
          <ul v-if="activeCompetitors.length > 0" class="mt-4 space-y-2">
            <li v-for="(comp, index) in activeCompetitors" :key="index" class="flex items-center text-sm">
              <input type="checkbox" :id="`comp-check-${index}`" checked
                class="mr-2 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
              <label :for="`comp-check-${index}`" class="text-gray-300">{{ getDomain(comp) }}</label>
              <button @click="editCompetitor(comp)" class="ml-auto text-blue-400 text-xs hover:underline">Edit</button>
            </li>
          </ul>
        </div>
        <div class="w-3/4">
          <div class="flex justify-between items-start">
            <div>
              <h3 class="font-semibold mb-1">{{ getTabTitle() }} Coverage</h3>
              <p class="text-sm text-gray-400">by Topical Dominance</p>
            </div>
            <div class="flex items-center space-x-2">
              <div class="flex items-center bg-gray-700 rounded-md p-0.5">
                <button 
                  @click="switchChartView('scatter')"
                  :class="[
                    'px-3 py-1 text-sm rounded-md transition-colors',
                    chartViewMode === 'scatter' ? 'bg-purple-600 text-white' : 'text-gray-300 hover:text-white'
                  ]"
                >
                  Scatter chart
                </button>
                <button 
                  @click="switchChartView('heatmap')"
                  :class="[
                    'px-3 py-1 text-sm rounded-md transition-colors',
                    chartViewMode === 'heatmap' ? 'bg-purple-600 text-white' : 'text-gray-300 hover:text-white'
                  ]"
                >
                  Heatmap
                </button>
              </div>
              <button
                class="bg-gray-700 text-white px-4 py-2 rounded-lg border border-gray-600 text-sm font-semibold flex items-center space-x-2">
                <i class="fas fa-file-export"></i>
                <span>Export</span>
              </button>
            </div>
          </div>

          <div class="mt-8 h-80">
            <!-- Chart Container -->
            <div v-if="showGraph" class="h-full">
              <canvas ref="chartCanvas" class="w-full h-full"></canvas>
            </div>
            
            <!-- No Data State -->
            <div v-else class="h-full flex items-center justify-center">
              <div class="text-center text-gray-400">
                <i class="fas fa-chart-pie text-5xl opacity-50"></i>
                <p class="mt-4 text-sm">No data available</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
    <template #content>
      <div class="max-w-screen-2xl mx-auto">
        <div class="border-b border-gray-200">
          <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button 
              @click="activeMainTab = 'breakdown'"
              :class="[
                'whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors',
                activeMainTab === 'breakdown' 
                  ? 'border-purple-600 text-purple-600' 
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              ]"
            >
              Topic Breakdown
            </button>
            <button 
              @click="activeMainTab = 'rankings'"
              :class="[
                'whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors',
                activeMainTab === 'rankings' 
                  ? 'border-purple-600 text-purple-600' 
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              ]"
            >
              Topic Gap (Rankings)
            </button>
          </nav>
        </div>
        <div class="mt-6 bg-white rounded-lg shadow">
          <div class="p-6">
            <!-- Topic Breakdown Tab Content -->
            <div v-if="activeMainTab === 'breakdown'" class="flex space-x-4 my-4">
              <select
                class="border border-gray-300 rounded-md py-2 pl-3 pr-8 text-sm font-medium text-gray-700 focus:outline-none">
                <option>Specific topic</option>
              </select>
              <select
                class="border border-gray-300 rounded-md py-2 pl-3 pr-8 text-sm font-medium text-gray-700 focus:outline-none">
                <option>Topic dominance</option>
              </select>
              <select
                class="border border-gray-300 rounded-md py-2 pl-3 pr-8 text-sm font-medium text-gray-700 focus:outline-none">
                <option>Avg. Position</option>
              </select>
            </div>
            
            <!-- Topic Gap (Rankings) Tab Content -->
            <div v-if="activeMainTab === 'rankings'" class="flex space-x-4 my-4">
              <select v-model="selectedFilter" class="border border-gray-300 rounded-md py-2 pl-3 pr-8 text-sm font-medium text-gray-700 focus:outline-none">
                <option value="knowledge">Knowledge domain</option>
                <option value="keyword">Keyword</option>
                <option value="volume">Search volume</option>
                <option value="position">Position</option>
                <option value="url">Ranking URL</option>
              </select>
              <select v-model="selectedSort" class="border border-gray-300 rounded-md py-2 pl-3 pr-8 text-sm font-medium text-gray-700 focus:outline-none">
                <option value="name">Name</option>
                <option value="volume">Search Volume</option>
                <option value="position">Position</option>
              </select>
            </div>
          </div>
          <div class="overflow-x-auto">
            <!-- Topic Breakdown Table -->
            <table v-if="activeMainTab === 'breakdown'" class="w-full text-sm">
              <thead>
                <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                  <th class="py-3 px-6 font-medium">Domain / Central Entity</th>
                  <th class="py-3 px-6 font-medium">Specific Topic</th>
                  <th class="py-3 px-6 font-medium">Topical Dominance</th>
                  <th class="py-3 px-6 font-medium">Avg Position</th>
                  <th class="py-3 px-6 font-medium">Semantic Distance Score</th>
                  <th class="py-3 px-6 font-medium">Site Topic Keywords</th>
                  <th class="py-3 px-6 font-medium">Site Topic Search Volume</th>
                  <th class="py-3 px-6 font-medium">Total Topic Keywords</th>
                  <th class="py-3 px-6 font-medium">Total Topic Search Volume</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="!showGraph">
                  <td colspan="9">
                    <div class="text-center py-20 text-gray-400">
                      <i class="fas fa-folder-open text-4xl"></i>
                      <p class="mt-3">No data</p>
                    </div>
                  </td>
                </tr>
                <template v-else>
                  <tr class="border-b border-gray-200">
                    <td class="py-3 px-6 text-gray-900 font-medium">{{ mainDomain }}</td>
                    <td class="py-3 px-6">Plants vs Z...</td>
                    <td class="py-3 px-6">95.00</td>
                    <td class="py-3 px-6">1.5</td>
                    <td class="py-3 px-6">0.2</td>
                    <td class="py-3 px-6">120</td>
                    <td class="py-3 px-6">15000</td>
                    <td class="py-3 px-6">200</td>
                    <td class="py-3 px-6">25000</td>
                  </tr>
                  <tr v-for="(comp, index) in activeCompetitors" :key="index"
                    :class="{ 'bg-gray-50': index % 2 === 0, 'border-b': true, 'border-gray-200': true }">
                    <td class="py-3 px-6 text-gray-900 font-medium">{{ getDomain(comp) }}</td>
                    <td class="py-3 px-6">Plants vs Z...</td>
                    <td class="py-3 px-6">90.91</td>
                    <td class="py-3 px-6">3.0</td>
                    <td class="py-3 px-6">0.3</td>
                    <td class="py-3 px-6">100</td>
                    <td class="py-3 px-6">12000</td>
                    <td class="py-3 px-6">180</td>
                    <td class="py-3 px-6">20000</td>
                  </tr>
                </template>
              </tbody>
            </table>

            <!-- Topic Gap (Rankings) Table -->
            <table v-if="activeMainTab === 'rankings'" class="w-full text-sm">
              <thead>
                <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                  <th class="py-3 px-6 font-medium">KNOWLEDGE DOMAIN</th>
                  <th class="py-3 px-6 font-medium">KEYWORDS</th>
                  <th class="py-3 px-6 font-medium">SEARCH VOLUME</th>
                  <th class="py-3 px-6 font-medium">POSITION</th>
                  <th class="py-3 px-6 font-medium">RANKING URL</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="domain in knowledgeDomains" :key="domain.id" class="border-b border-gray-200">
                  <td class="py-3 px-6">
                    <div class="flex items-center space-x-2">
                      <button @click="toggleDomain(domain.id)" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': domain.expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </button>
                      <span class="font-medium text-gray-900">{{ domain.name }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-6 text-gray-500">{{ domain.keywordCount }} keywords</td>
                  <td class="py-3 px-6 text-gray-500">{{ domain.totalVolume.toLocaleString() }}</td>
                  <td class="py-3 px-6 text-gray-500">Avg: {{ domain.avgPosition.toFixed(1) }}</td>
                  <td class="py-3 px-6 text-gray-500">{{ domain.topUrl }}</td>
                </tr>
                
                <!-- Expanded keyword rows -->
                <template v-for="domain in knowledgeDomains" :key="`expanded-${domain.id}`">
                  <tr v-if="domain.expanded" v-for="keyword in domain.keywords" :key="keyword.id" class="bg-gray-50 border-b border-gray-200">
                    <td class="py-3 px-6 pl-12">
                      <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center">
                          <span class="text-blue-600 text-xs font-bold">G</span>
                        </div>
                        <span class="text-gray-900">{{ keyword.name }}</span>
                      </div>
                    </td>
                    <td class="py-3 px-6 text-gray-900">{{ keyword.name }}</td>
                    <td class="py-3 px-6 text-gray-900">{{ keyword.searchVolume.toLocaleString() }}</td>
                    <td class="py-3 px-6 text-gray-900">{{ keyword.position }}</td>
                    <td class="py-3 px-6 text-gray-900">
                      <div class="flex items-center space-x-2">
                        <div class="w-4 h-4 bg-blue-100 rounded flex items-center justify-center">
                          <span class="text-blue-600 text-xs font-bold">G</span>
                        </div>
                        <span class="text-blue-600 hover:underline cursor-pointer">{{ keyword.rankingUrl }}</span>
                      </div>
                    </td>
                  </tr>
                </template>
              </tbody>
            </table>
          </div>
        </div>
    </div>
    </template>
  </OverlappingContentWrapper>
  <TopicalDominanceModal v-model="showCompetitorModal" @analysis-complete="handleAnalysisComplete" />
</template>

<script setup>
import TopicalDominanceModal from '@/components/common/TopicalDominanceModal.vue';
import { ref, onUnmounted, nextTick, watch } from 'vue';
import { Chart, registerables } from 'chart.js'
import DataTable from 'datatables.net-vue3';
import DataTablesCore from 'datatables.net-dt';
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import SiteMetricsSearch from './SiteMetricsSearch.vue';

// Initialize DataTables
DataTable.use(DataTablesCore);

// Register Chart.js components
Chart.register(...registerables)

const showCompetitorModal = ref(false);
const showGraph = ref(false);
const mainDomain = ref('nomorewrinkles.ca');
const selectedHeaderCountry = ref('Argentina');
const selectedDomainType = ref('Domain');
const quotaUsed = ref(122)
const quotaTotal = ref(500)
const activeCompetitors = ref([]);
const chartViewMode = ref('scatter'); // 'scatter' or 'heatmap'
const chartCanvas = ref(null);
const activeTab = ref('specific'); // 'specific', 'broad', 'knowledge'
const activeMainTab = ref('breakdown'); // 'breakdown' or 'rankings'
const selectedFilter = ref('knowledge');
const selectedSort = ref('name');
let chartInstance = null;

// Dummy data for topics and their values, including hover stats
const topics = ref([
  { name: 'Plants vs Z...', value: 88.89, leftStat: 'Topic 1 Detail', rightStat: '88.89%' },
  { name: 'Find My Ph...', value: 90.91, leftStat: 'Topic 2 Detail', rightStat: '90.91%' },
  { name: 'Song - Drea...', value: 90.91, leftStat: 'Topic 3 Detail', rightStat: '90.91%' },
  { name: 'Google Docs', value: 89.47, leftStat: 'Topic 4 Detail', rightStat: '89.47%' },
  { name: 'Buenos Aire...', value: 90.1, leftStat: 'Topic 5 Detail', rightStat: '90.1%' },
  { name: 'Phrases', value: 90, leftStat: 'Topic 6 Detail', rightStat: '90%' },
  { name: 'Google Engl...', value: 90.24, leftStat: 'Topic 7 Detail', rightStat: '90.24%' },
  { name: 'Google Engl...', value: 90.24, leftStat: 'Topic 8 Detail', rightStat: '90.24%' },
  { name: 'Account Cre...', value: 90.91, leftStat: 'Topic 9 Detail', rightStat: '90.91%' },
  { name: 'Spreadsheets', value: 90.48, leftStat: 'Topic 10 Detail', rightStat: '90.48%' },
  { name: 'Google Drive', value: 88.24, leftStat: 'Topic 11 Detail', rightStat: '88.24%' },
  { name: 'Google My...', value: 90.77, leftStat: 'Topic 12 Detail', rightStat: '90.77%' },
  { name: 'Near Me', value: 88.79, leftStat: 'Topic 13 Detail', rightStat: '88.79%' },
  { name: 'Video Down...', value: 88.15, leftStat: 'Topic 14 Detail', rightStat: '88.15%' },
  { name: 'Password M...', value: 90.7, leftStat: 'Topic 15 Detail', rightStat: '90.7%' },
  { name: 'Google Ho...', value: 90.48, leftStat: 'Topic 16 Detail', rightStat: '90.48%' },
  { name: 'Google Arg...', value: 89.74, leftStat: 'Topic 17 Detail', rightStat: '89.74%' },
  { name: 'Wallpapers', value: 88.62, leftStat: 'Topic 18 Detail', rightStat: '88.62%' },
  { name: 'Google Acc...', value: 90.91, leftStat: 'Topic 19 Detail', rightStat: '90.91%' },
  { name: 'Google Con...', value: 90.83, leftStat: 'Topic 20 Detail', rightStat: '90.83%' },
  { name: 'Google Asi...', value: 90.91, leftStat: 'Topic 21 Detail', rightStat: '90.91%' },
  { name: 'Device Con...', value: 90.77, leftStat: 'Topic 22 Detail', rightStat: '90.77%' },
  { name: 'Live Stream...', value: 90.2, leftStat: 'Topic 23 Detail', rightStat: '90.2%' },
  { name: 'Find My De...', value: 90.54, leftStat: 'Topic 24 Detail', rightStat: '90.54%' },
  { name: 'Free Music...', value: 90.65, leftStat: 'Topic 25 Detail', rightStat: '90.65%' },
  { name: 'Google Tran...', value: 75, leftStat: 'Topic 26 Detail', rightStat: '75%' },
  { name: 'Gmail Login', value: 90.32, leftStat: 'Topic 27 Detail', rightStat: '90.32%' },
  { name: 'Soccer Live...', value: 89.33, leftStat: 'Topic 28 Detail', rightStat: '89.33%' },
  { name: 'Buenos Aire...', value: 89.92, leftStat: 'Topic 29 Detail', rightStat: '89.92%' },
  { name: 'English to ...', value: 90.32, leftStat: 'Topic 30 Detail', rightStat: '90.32%' },
  { name: 'English Tra...', value: 90.48, leftStat: 'Topic 31 Detail', rightStat: '90.48%' },
  { name: 'English to ...', value: 90.78, leftStat: 'Topic 32 Detail', rightStat: '90.78%' },
  { name: 'Usage Ques...', value: 90.8, leftStat: 'Topic 33 Detail', rightStat: '90.8%' },
  { name: 'Harry Potter', value: 90.91, leftStat: 'Topic 34 Detail', rightStat: '90.91%' },
]);

// Knowledge domains data for rankings tab
const knowledgeDomains = ref([
  {
    id: 1,
    name: 'Cloud Computing',
    expanded: true,
    keywordCount: 5,
    totalVolume: 7820,
    avgPosition: 1.0,
    topUrl: 'https://support.google.com/drive/answer/1...',
    keywords: [
      {
        id: 1,
        name: 'google drive desktop',
        searchVolume: 880,
        position: 1,
        rankingUrl: 'https://support.google.com/drive/answer/1...'
      },
      {
        id: 2,
        name: 'google drive desktop program',
        searchVolume: 720,
        position: 1,
        rankingUrl: 'https://support.google.com/drive/answer/1...'
      },
      {
        id: 3,
        name: 'google drive desktop pc',
        searchVolume: 1900,
        position: 1,
        rankingUrl: 'https://support.google.com/drive/answer/1...'
      },
      {
        id: 4,
        name: 'google drive desktop software',
        searchVolume: 720,
        position: 1,
        rankingUrl: 'https://support.google.com/drive/answer/1...'
      },
      {
        id: 5,
        name: 'google drive for desktop',
        searchVolume: 3600,
        position: 1,
        rankingUrl: 'https://support.google.com/drive/answer/1...'
      }
    ]
  },
  {
    id: 2,
    name: 'Web Domains',
    expanded: false,
    keywordCount: 3,
    totalVolume: 4500,
    avgPosition: 2.3,
    topUrl: 'https://domains.google.com/...',
    keywords: [
      {
        id: 6,
        name: 'google domains',
        searchVolume: 2400,
        position: 1,
        rankingUrl: 'https://domains.google.com/...'
      },
      {
        id: 7,
        name: 'buy domain google',
        searchVolume: 1200,
        position: 3,
        rankingUrl: 'https://domains.google.com/...'
      },
      {
        id: 8,
        name: 'google domain search',
        searchVolume: 900,
        position: 3,
        rankingUrl: 'https://domains.google.com/...'
      }
    ]
  },
  {
    id: 3,
    name: 'Entertainment',
    expanded: false,
    keywordCount: 4,
    totalVolume: 6800,
    avgPosition: 1.8,
    topUrl: 'https://play.google.com/...',
    keywords: [
      {
        id: 9,
        name: 'google play games',
        searchVolume: 3200,
        position: 1,
        rankingUrl: 'https://play.google.com/...'
      },
      {
        id: 10,
        name: 'google play store',
        searchVolume: 1800,
        position: 2,
        rankingUrl: 'https://play.google.com/...'
      },
      {
        id: 11,
        name: 'google play music',
        searchVolume: 1200,
        position: 2,
        rankingUrl: 'https://play.google.com/...'
      },
      {
        id: 12,
        name: 'google play movies',
        searchVolume: 600,
        position: 2,
        rankingUrl: 'https://play.google.com/...'
      }
    ]
  },
  {
    id: 4,
    name: 'Privacy',
    expanded: false,
    keywordCount: 3,
    totalVolume: 3200,
    avgPosition: 2.7,
    topUrl: 'https://myaccount.google.com/...',
    keywords: [
      {
        id: 13,
        name: 'google privacy settings',
        searchVolume: 1600,
        position: 2,
        rankingUrl: 'https://myaccount.google.com/...'
      },
      {
        id: 14,
        name: 'google account privacy',
        searchVolume: 1000,
        position: 3,
        rankingUrl: 'https://myaccount.google.com/...'
      },
      {
        id: 15,
        name: 'google data privacy',
        searchVolume: 600,
        position: 3,
        rankingUrl: 'https://myaccount.google.com/...'
      }
    ]
  },
  {
    id: 5,
    name: 'Web Services',
    expanded: false,
    keywordCount: 4,
    totalVolume: 5200,
    avgPosition: 1.5,
    topUrl: 'https://workspace.google.com/...',
    keywords: [
      {
        id: 16,
        name: 'google workspace',
        searchVolume: 2200,
        position: 1,
        rankingUrl: 'https://workspace.google.com/...'
      },
      {
        id: 17,
        name: 'google apps',
        searchVolume: 1400,
        position: 2,
        rankingUrl: 'https://workspace.google.com/...'
      },
      {
        id: 18,
        name: 'google business',
        searchVolume: 1000,
        position: 1,
        rankingUrl: 'https://workspace.google.com/...'
      },
      {
        id: 19,
        name: 'google admin',
        searchVolume: 600,
        position: 2,
        rankingUrl: 'https://workspace.google.com/...'
      }
    ]
  }
]);

const handleSearch = ({ domain, country ,queryType}) => {
  // Do your API call here
  console.log(domain,(queryType ?? selectedDomainType),country )
}

// Helper function to extract domain from a URL
const getDomain = (url) => {
  try {
    const hostname = new URL(url).hostname;
    // Remove 'www.' if present
    return hostname.startsWith('www.') ? hostname.substring(4) : hostname;
  } catch (e) {
    return url; // Return original if not a valid URL
  }
};

function handleAnalysisComplete(data) {
  activeCompetitors.value = data.competitors;
  showGraph.value = true;
  nextTick(() => {
    initChart();
  });
}

function editCompetitor(competitorUrl) {
  showCompetitorModal.value = true;
}

function toggleDomain(domainId) {
  const domain = knowledgeDomains.value.find(d => d.id === domainId);
  if (domain) {
    domain.expanded = !domain.expanded;
  }
}

function switchChartView(mode) {
  chartViewMode.value = mode;
  nextTick(() => {
    initChart();
  });
}

function getTabTitle() {
  switch (activeTab.value) {
    case 'specific':
      return 'Specific topic';
    case 'broad':
      return 'Broad topic';
    case 'knowledge':
      return 'Knowledge domain';
    default:
      return 'Specific topic';
  }
}

function getTopicsForTab() {
  switch (activeTab.value) {
    case 'specific':
      return topics.value;
    case 'broad':
      // Return broad topics data (you can add this data)
      return topics.value.slice(0, 10).map(topic => ({
        ...topic,
        name: topic.name.replace('...', ' (Broad)'),
        value: topic.value + (Math.random() - 0.5) * 5
      }));
    case 'knowledge':
      // Return knowledge domain data (you can add this data)
      return topics.value.slice(0, 8).map(topic => ({
        ...topic,
        name: topic.name.replace('...', ' (Domain)'),
        value: topic.value + (Math.random() - 0.5) * 8
      }));
    default:
      return topics.value;
  }
}

function initChart() {
  if (!chartCanvas.value || !showGraph.value) return;

  // Destroy existing chart
  if (chartInstance) {
    chartInstance.destroy();
  }

  const ctx = chartCanvas.value.getContext('2d');
  
  if (chartViewMode.value === 'scatter') {
    initScatterChart(ctx);
  } else {
    initHeatmapChart(ctx);
  }
}

function initScatterChart(ctx) {
  // Prepare data for scatter chart
  const datasets = [];
  const currentTopics = getTopicsForTab();
  
  // Add main domain data
  datasets.push({
    label: mainDomain.value,
    data: currentTopics.map((topic, index) => ({
      x: index,
      y: topic.value
    })),
    backgroundColor: '#10B981',
    borderColor: '#10B981',
    pointRadius: 6,
    pointHoverRadius: 8
  });

  // Add competitor data
  activeCompetitors.value.forEach((competitor, compIndex) => {
    datasets.push({
      label: getDomain(competitor),
      data: currentTopics.map((topic, index) => ({
        x: index,
        y: topic.value + (Math.random() - 0.5) * 10 // Add some variation
      })),
      backgroundColor: ['#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4'][compIndex % 4],
      borderColor: ['#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4'][compIndex % 4],
      pointRadius: 4,
      pointHoverRadius: 6
    });
  });

  chartInstance = new Chart(ctx, {
    type: 'scatter',
    data: { datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          position: 'top',
          labels: {
            color: '#fff',
            usePointStyle: true
          }
        },
        tooltip: {
          backgroundColor: 'rgba(0,0,0,0.8)',
          titleColor: '#fff',
          bodyColor: '#fff',
          callbacks: {
            title: function(context) {
              const currentTopics = getTopicsForTab();
              const topic = currentTopics[context[0].parsed.x];
              return topic ? topic.name : 'Unknown Topic';
            },
            label: function(context) {
              return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
            }
          }
        }
      },
      scales: {
        x: {
          type: 'linear',
          position: 'bottom',
          grid: {
            color: '#374151'
          },
          ticks: {
            color: '#9CA3AF',
            callback: function(value) {
              const currentTopics = getTopicsForTab();
              const topic = currentTopics[value];
              return topic ? topic.name.substring(0, 15) + '...' : '';
            }
          }
        },
        y: {
          beginAtZero: true,
          max: 100,
          grid: {
            color: '#374151'
          },
          ticks: {
            color: '#9CA3AF'
          }
        }
      }
    }
  });
}

function initHeatmapChart(ctx) {
  // Prepare data for heatmap (horizontal bar chart)
  const currentTopics = getTopicsForTab();
  const labels = currentTopics.map(topic => topic.name);
  const datasets = [];
  
  // Add main domain data
  datasets.push({
    label: mainDomain.value,
    data: currentTopics.map(topic => topic.value),
    backgroundColor: '#10B981',
    borderColor: '#10B981',
    borderWidth: 0,
    borderRadius: 2
  });

  // Add competitor data
  activeCompetitors.value.forEach((competitor, compIndex) => {
    datasets.push({
      label: getDomain(competitor),
      data: currentTopics.map(topic => topic.value + (Math.random() - 0.5) * 10),
      backgroundColor: ['#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4'][compIndex % 4],
      borderColor: ['#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4'][compIndex % 4],
      borderWidth: 0,
      borderRadius: 2
    });
  });

  chartInstance = new Chart(ctx, {
    type: 'bar',
    data: { labels, datasets },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          position: 'top',
          labels: {
            color: '#fff',
            usePointStyle: true
          }
        },
        tooltip: {
          backgroundColor: 'rgba(0,0,0,0.8)',
          titleColor: '#fff',
          bodyColor: '#fff',
          callbacks: {
            label: function(context) {
              return `${context.dataset.label}: ${context.parsed.x.toFixed(2)}%`;
            }
          }
        }
      },
      scales: {
        x: {
          beginAtZero: true,
          max: 100,
          grid: {
            color: '#374151'
          },
          ticks: {
            color: '#9CA3AF'
          }
        },
        y: {
          grid: {
            color: '#374151'
          },
          ticks: {
            color: '#9CA3AF'
          }
        }
      }
    }
  });
}

// Watch for tab changes and reinitialize chart
watch(activeTab, () => {
  if (showGraph.value) {
    nextTick(() => {
      initChart();
    });
  }
});

// Cleanup on unmount
onUnmounted(() => {
  if (chartInstance) {
    chartInstance.destroy();
  }
});
</script>

<style scoped>
/* Any specific styles for this component can go here */
</style>