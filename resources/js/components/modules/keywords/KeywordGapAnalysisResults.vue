<template>
  <div class="keyword-gap-results-page min-h-screen bg-gray-900">
    <!-- Header Bar -->
    <div class="bg-gray-900 text-white px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <button @click="goBack" class="text-white hover:text-gray-300">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>
        <h1 class="text-xl font-semibold">Keyword Gap Analysis</h1>
        <div class="flex items-center gap-2 text-gray-300">
          <img src="https://flagcdn.com/w20/us.png" alt="US" class="w-5 h-3">
          <span class="text-sm">United States</span>
        </div>
      </div>
      <div class="flex items-center gap-4 text-gray-300">
        <span class="text-sm">Quota used: 200 of 500K</span>
      </div>
    </div>

    <!-- Main Content -->
    <div class="p-6 bg-gray-900">
      <!-- Ranking Keywords Section -->
      <div class="bg-gray-700 rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-white mb-2">Ranking Keywords</h2>
        <p class="text-sm text-gray-400 mb-6">compared among selected sites</p>
        
        <div class="flex gap-8">
          <!-- Chart Area -->
          <div class="flex-1">
            <div class="relative">
              <canvas ref="chartCanvas" class="w-full h-80"></canvas>
            </div>
          </div>
          
          <!-- Right Panel -->
          <div class="w-64">
            <div class="mb-4">
              <h3 class="text-sm font-medium text-white mb-2">Presented data</h3>
              <select v-model="selectedKeywordScope" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="top10">Top 10 Keywords</option>
                <option value="top50">Top 50 Keywords</option>
                <option value="top100">Top 100 Keywords</option>
                <option value="all">All Keywords</option>
              </select>
            </div>
            
            <div class="space-y-2">
              <h4 class="text-sm font-medium text-white">Legend</h4>
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                <span class="text-sm text-gray-300">Primary site</span>
              </div>
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                <span class="text-sm text-gray-300">Competitors</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs and Table Section -->
      <div class="bg-gray-700 rounded-lg">
        <!-- Navigation Tabs -->
        <div class="border-b border-gray-600">
          <nav class="flex space-x-8 px-6">
            <button 
              v-for="tab in tabs" 
              :key="tab.key"
              @click="activeTab = tab.key"
              :class="[
                'py-4 px-1 border-b-2 font-medium text-sm transition-colors',
                activeTab === tab.key 
                  ? 'border-orange-500 text-orange-400' 
                  : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-500'
              ]"
            >
              {{ tab.name }}
            </button>
          </nav>
        </div>

        <!-- Position Filters -->
        <div class="px-6 py-3 border-b border-gray-600">
          <div class="flex items-center gap-2">
            <button 
              @click="positionFilter = 'all'"
              :class="[
                'px-3 py-1 text-sm rounded-md transition-colors',
                positionFilter === 'all' 
                  ? 'bg-gray-600 text-white' 
                  : 'text-gray-400 hover:bg-gray-700 hover:text-gray-300'
              ]"
            >
              All Positions
            </button>
            <button 
              @click="positionFilter = 'top10'"
              :class="[
                'px-3 py-1 text-sm rounded-md transition-colors',
                positionFilter === 'top10' 
                  ? 'bg-gray-600 text-white' 
                  : 'text-gray-400 hover:bg-gray-700 hover:text-gray-300'
              ]"
            >
              Top 10
            </button>
          </div>
        </div>

        <!-- Table Filters -->
        <div class="px-6 py-3 border-b border-gray-600">
          <div class="flex items-center gap-4">
            <select class="px-3 py-1 bg-gray-700 border border-gray-600 rounded text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>Keyword</option>
              <option>A-Z</option>
              <option>Z-A</option>
            </select>
            <select class="px-3 py-1 bg-gray-700 border border-gray-600 rounded text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>Search volume</option>
              <option>High to Low</option>
              <option>Low to High</option>
            </select>
            <select class="px-3 py-1 bg-gray-700 border border-gray-600 rounded text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>Google position</option>
              <option>Top 10</option>
              <option>Top 20</option>
              <option>Top 50</option>
            </select>
            <select class="px-3 py-1 bg-gray-700 border border-gray-600 rounded text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>Giii position</option>
              <option>Top 10</option>
              <option>Top 20</option>
              <option>Top 50</option>
            </select>
            <select class="px-3 py-1 bg-gray-700 border border-gray-600 rounded text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option>Example position</option>
              <option>Top 10</option>
              <option>Top 20</option>
              <option>Top 50</option>
            </select>
            
            <div class="ml-auto">
              <button class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
                Export
              </button>
            </div>
          </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-600">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Keyword</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Search Volume</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Google Position</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Giii Position</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Example Position</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Gap</th>
              </tr>
            </thead>
            <tbody class="bg-gray-700 divide-y divide-gray-600">
              <tr v-for="keyword in keywordData" :key="keyword.id" class="hover:bg-gray-600 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-white">{{ keyword.keyword }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-300">{{ keyword.searchVolume }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <span class="text-sm text-white">{{ keyword.googlePosition }}</span>
                    <span v-if="keyword.googleTrend" class="ml-2 text-xs" :class="keyword.googleTrend === 'up' ? 'text-red-400' : 'text-green-400'">
                      {{ keyword.googleTrend === 'up' ? '↗' : '↘' }}
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <span class="text-sm text-white">{{ keyword.giiiPosition }}</span>
                    <span v-if="keyword.giiiTrend" class="ml-2 text-xs" :class="keyword.giiiTrend === 'up' ? 'text-red-400' : 'text-green-400'">
                      {{ keyword.giiiTrend === 'up' ? '↗' : '↘' }}
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <span class="text-sm text-white">{{ keyword.examplePosition }}</span>
                    <span v-if="keyword.exampleTrend" class="ml-2 text-xs" :class="keyword.exampleTrend === 'up' ? 'text-red-400' : 'text-green-400'">
                      {{ keyword.exampleTrend === 'up' ? '↗' : '↘' }}
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" :class="keyword.gap === 'High' ? 'bg-red-100 text-red-800' : keyword.gap === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'">
                    {{ keyword.gap }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
  ChartOptions
} from 'chart.js';

const router = useRouter();

// State
const selectedKeywordScope = ref('top100');
const activeTab = ref('all-keywords');
const positionFilter = ref('all');

// Chart.js setup
ChartJS.register(
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend
);

// Chart references
const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: ChartJS | null = null;

// Chart data
const chartData = {
  labels: ['google.com', 'giii.com', 'google.fom', 'example.com', 'test-site.org'],
  datasets: [
    {
      label: 'Keywords',
      data: [20690000, 1250000, 85000, 420000, 15000],
      backgroundColor: [
        'rgba(59, 130, 246, 0.8)', // Blue for google.com (primary)
        'rgba(107, 114, 128, 0.8)', // Gray for giii.com
        'rgba(107, 114, 128, 0.8)', // Gray for google.fom
        'rgba(107, 114, 128, 0.8)', // Gray for example.com
        'rgba(107, 114, 128, 0.8)'  // Gray for test-site.org
      ],
      borderColor: [
        'rgba(59, 130, 246, 1)',
        'rgba(107, 114, 128, 1)',
        'rgba(107, 114, 128, 1)',
        'rgba(107, 114, 128, 1)',
        'rgba(107, 114, 128, 1)'
      ],
      borderWidth: 1,
      hoverBackgroundColor: [
        'rgba(59, 130, 246, 0.9)',
        'rgba(107, 114, 128, 0.9)',
        'rgba(107, 114, 128, 0.9)',
        'rgba(107, 114, 128, 0.9)',
        'rgba(107, 114, 128, 0.9)'
      ]
    }
  ]
};

// Chart options
const chartOptions: ChartOptions<'bar'> = {
  indexAxis: 'y',
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      backgroundColor: 'rgba(31, 41, 55, 0.95)',
      titleColor: 'white',
      bodyColor: 'white',
      borderColor: 'rgba(75, 85, 99, 1)',
      borderWidth: 1,
      cornerRadius: 8,
      displayColors: false,
      callbacks: {
        title: function(context) {
          return context[0].label;
        },
        label: function(context) {
          const value = context.parsed.x;
          if (value === 0) return 'No data';
          if (value >= 1000000) return `${(value / 1000000).toFixed(2)}M keywords`;
          if (value >= 1000) return `${(value / 1000).toFixed(1)}K keywords`;
          return `${value} keywords`;
        }
      }
    }
  },
  scales: {
    x: {
      beginAtZero: true,
      max: 25000000,
      ticks: {
        color: 'rgba(156, 163, 175, 1)',
        font: {
          size: 12
        },
        callback: function(value) {
          if (value === 0) return '0';
          if (value === 5000000) return '5M';
          if (value === 10000000) return '10M';
          if (value === 15000000) return '15M';
          if (value === 20000000) return '20M';
          if (value === 25000000) return '25M';
          return '';
        }
      },
      grid: {
        color: 'rgba(75, 85, 99, 0.3)'
      }
    },
    y: {
      ticks: {
        color: 'rgba(156, 163, 175, 1)',
        font: {
          size: 12
        }
      },
      grid: {
        display: false
      }
    }
  },
  onClick: (event, elements) => {
    if (elements.length > 0) {
      const elementIndex = elements[0].index;
      const label = chartData.labels[elementIndex];
      console.log(`Clicked on ${label} bar`);
    }
  }
};

// Tabs data
const tabs = [
  { key: 'keyword-gap', name: 'Keyword Gap' },
  { key: 'keywords-in-common', name: 'Keywords in Common' },
  { key: 'keyword-opportunities', name: 'Keyword Opportunities' },
  { key: 'unique-keywords', name: 'Unique Keywords' },
  { key: 'all-keywords', name: 'All Keywords' }
];

// Table data
const keywordData = ref([
  {
    id: 1,
    keyword: 'seo tools',
    searchVolume: '45,500',
    googlePosition: '3',
    giiiPosition: '12',
    examplePosition: '8',
    googleTrend: 'down',
    giiiTrend: 'up',
    exampleTrend: 'down',
    gap: 'High'
  },
  {
    id: 2,
    keyword: 'keyword research',
    searchVolume: '22,200',
    googlePosition: '1',
    giiiPosition: '25',
    examplePosition: '15',
    googleTrend: null,
    giiiTrend: 'up',
    exampleTrend: 'down',
    gap: 'High'
  },
  {
    id: 3,
    keyword: 'content marketing',
    searchVolume: '18,100',
    googlePosition: '5',
    giiiPosition: '18',
    examplePosition: '22',
    googleTrend: 'up',
    giiiTrend: 'down',
    exampleTrend: 'up',
    gap: 'Medium'
  },
  {
    id: 4,
    keyword: 'digital marketing',
    searchVolume: '74,000',
    googlePosition: '2',
    giiiPosition: '7',
    examplePosition: '4',
    googleTrend: 'down',
    giiiTrend: 'up',
    exampleTrend: 'down',
    gap: 'Low'
  },
  {
    id: 5,
    keyword: 'social media marketing',
    searchVolume: '33,100',
    googlePosition: '4',
    giiiPosition: '31',
    examplePosition: '19',
    googleTrend: 'up',
    giiiTrend: 'up',
    exampleTrend: 'down',
    gap: 'High'
  },
  {
    id: 6,
    keyword: 'email marketing',
    searchVolume: '12,100',
    googlePosition: '6',
    giiiPosition: '14',
    examplePosition: '11',
    googleTrend: 'down',
    giiiTrend: 'down',
    exampleTrend: 'up',
    gap: 'Medium'
  },
  {
    id: 7,
    keyword: 'ppc advertising',
    searchVolume: '8,100',
    googlePosition: '9',
    giiiPosition: '28',
    examplePosition: '35',
    googleTrend: 'up',
    giiiTrend: 'up',
    exampleTrend: 'up',
    gap: 'High'
  },
  {
    id: 8,
    keyword: 'analytics tools',
    searchVolume: '15,500',
    googlePosition: '7',
    giiiPosition: '16',
    examplePosition: '13',
    googleTrend: 'down',
    giiiTrend: 'down',
    exampleTrend: 'down',
    gap: 'Medium'
  }
]);

// Chart functions
const initializeChart = () => {
  if (chartCanvas.value) {
    chartInstance = new ChartJS(chartCanvas.value, {
      type: 'bar',
      data: chartData,
      options: chartOptions
    });
  }
};

const destroyChart = () => {
  if (chartInstance) {
    chartInstance.destroy();
    chartInstance = null;
  }
};

// Lifecycle hooks
onMounted(() => {
  initializeChart();
});

onUnmounted(() => {
  destroyChart();
});

// Methods
const goBack = () => {
  router.push('/dashboard/research/keyword-gap-analysis');
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
