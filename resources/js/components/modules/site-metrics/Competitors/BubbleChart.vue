<template>
  <div class=" rounded-lg">
    <div class="">
      <h3 class="text-lg font-semibold text-white">Competitive Positioning Map</h3>
    </div>
    
    <div class="flex gap-3 h-16 flex-wrap -mt-4">
      <CustomCheckBox  
        v-for="(data, idx) in chartJsData.datasets"
        v-model="states[idx]"
        :key="data.label"
        :label="data.label"
        :bgColor="data.backgroundColor"
        :size="20"
        text-color="text-[#fff]"
        class="text-sm"
      />
    </div>
    
    <div class="h-80 relative">
      <ChartRenderer
        type="bubble"
        :data="viewChartJsData"
        :options="chartOptions"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import ChartRenderer from "../../../common/ChartRenderer.vue";
import CustomCheckBox from "../../../common/CustomCheckBox.vue";

// Props: pass an array of website data
const props = defineProps({
  chartData: {
    type: Array,
    required: true
  }
});

// Initialize states as reactive ref
const states = ref([]);

// Watch for changes in chartData and update states accordingly
watch(() => props.chartData, (newData) => {
  if (newData && newData.length > 0) {
    // Initialize all checkboxes as true when data is available
    states.value = newData.map(() => true);
  }
}, { immediate: true });

// Specific colors to match your design
function getSpecificColors() {
  return [
    '#9333EA', // Purple - podium.com
    '#EC4899', // Pink - broadly.com  
    '#8B5CF6', // Light Purple - reviewtrackers.com
    '#3B82F6', // Blue - demandhub.co
    '#06B6D4', // Cyan - textedly.com
    '#10B981', // Green - bankwstaffing.com
  ];
}

function getShortDomain(url) {
  try {
    let hostname = new URL(url).hostname;
    return hostname.replace(/^www\./, '');
  } catch (e) {
    return url.replace(/^www\./, '');
  }
}

const chartJsData = computed(() => {
  if (!props.chartData || props.chartData.length === 0) {
    return { datasets: [] };
  }

  const colors = getSpecificColors();

  return {
    datasets: props.chartData.map((item, i) => ({
      label: getShortDomain(item.website),
      data: [
        {
          x: item.organic_keywords || item.organic_keyword || 0,   // X Axis: Organic Keywords
          y: item.organic_traffic || 0,   // Y Axis: Organic Traffic
          r: Math.max(15, Math.sqrt(item.common_keywords || 0) / 10) // Bubble Size - adjusted for better visibility
        }
      ],
      backgroundColor: colors[i % colors.length],
      borderColor: "rgba(255, 255, 255, 0.2)",
      borderWidth: 1,
      hoverBackgroundColor: colors[i % colors.length],
      hoverBorderColor: "rgba(255, 255, 255, 0.4)",
    }))
  };
});

const viewChartJsData = computed(() => {
  return {
    datasets: chartJsData.value.datasets.filter((_, i) => states.value[i])
  };
});

// Chart options to match your design
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      enabled: true,
      backgroundColor: 'rgba(31, 41, 55, 0.9)',
      titleColor: '#F9FAFB',
      bodyColor: '#F9FAFB',
      borderColor: '#374151',
      borderWidth: 1,
      cornerRadius: 8,
      displayColors: true,
      callbacks: {
        label(context) {
          const item = props.chartData[context.datasetIndex];
          return [
            `Website: ${getShortDomain(item.website)}`,
            `Organic Traffic: ${formatNumber(item.organic_traffic)}`,
            `Organic Keywords: ${formatNumber(item.organic_keywords || item.organic_keyword)}`,
            `Common Keywords: ${formatNumber(item.common_keywords)}`,
            `Traffic Cost: $${formatNumber(item.traffic_cost || item.cost)}`
          ];
        }
      }
    },
  },
  scales: {
    x: {
      type: 'linear',
      position: 'bottom',
      title: {
        display: true,
        text: "Organic Keywords",
        color: '#9CA3AF',
        font: {
          size: 12
        }
      },
      beginAtZero: true,
      grid: {
        display: false,
        color: '#374151',
        borderDash: [2, 4],
        lineWidth: 1,
        drawBorder: false
      },
      ticks: {
        color: "#9CA3AF",
        font: {
          size: 10
        },
        callback: function(value) {
          return formatNumber(value);
        }
      },
      border: {
        display: false
      }
    },
    y: {
      title: {
        display: true,
        text: "Organic Traffic",
        color: '#9CA3AF',
        font: {
          size: 12
        }
      },
      beginAtZero: true,
      grid: {
        display: true,
        color: '#374151',
        borderDash: [3, 6],
        lineWidth: 1,
        drawBorder: false
      },
      ticks: {
        color: "#9CA3AF",
        font: {
          size: 10
        },
        callback: function(value) {
          return formatNumber(value);
        }
      },
      border: {
        display: false
      }
    }
  },
  elements: {
    point: {
      radius: (ctx) => {
        const r = ctx.raw && ctx.raw.r ? ctx.raw.r : 15;
        return Math.max(10, Math.min(r, 50)); // Min 10, max 50
      },
      hoverRadius: (ctx) => {
        const r = ctx.raw && ctx.raw.r ? ctx.raw.r : 15;
        return Math.max(12, Math.min(r * 1.1, 55)); // Slight increase on hover
      }
    }
  },
  interaction: {
    intersect: false
  }
};

// Helper function to format numbers
function formatNumber(num) {
  if (num >= 1000000) {
    return (num / 1000000).toFixed(1) + 'M';
  }
  if (num >= 1000) {
    return (num / 1000).toFixed(1) + 'K';
  }
  return num.toLocaleString();
}
</script>