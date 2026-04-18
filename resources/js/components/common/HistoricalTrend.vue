<template>
  <div class="bg-[#131327] rounded-xl p-6 text-white">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-[20px] font-semibold m-0">Historical Trend</h2>
      <button
        class="flex items-center gap-2 bg-[#2a2a3e] border border-[#3a3a4e] rounded-lg px-4 py-2 text-white text-sm cursor-pointer hover:bg-[#3a3a4e] transition-colors"
      >
        <span class="text-base">📅</span>
        All Time
        <span class="text-[10px] text-[#9CA3AF]">▼</span>
      </button>
    </div>

    <div class="mb-8 last:mb-0">
      <div class="flex gap-6 flex-wrap mb-4">
        <label
          v-for="(dataset, idx) in chartData1.datasets"
          :key="idx"
          class="flex items-center gap-2 cursor-pointer"
        >
          <input
            type="checkbox"
            v-model="visibleDatasets1[idx]"
            class="w-4 h-4 cursor-pointer accent-[#3b82f6]"
          />
          <span
            class="text-[13px] font-medium uppercase tracking-[0.5px]"
            :style="{ color: dataset.borderColor }"
          >
            {{ dataset.label }}
          </span>
        </label>
      </div>

      <div class="w-full relative">
        <svg :viewBox="`0 0 ${svgWidth} ${svgHeight}`" class="w-full h-auto">
          <g v-for="i in 5" :key="'grid-' + i">
            <line
              :x1="padding"
              :y1="padding + (i - 1) * (svgHeight - 2 * padding) / 4"
              :x2="svgWidth - padding"
              :y2="padding + (i - 1) * (svgHeight - 2 * padding) / 4"
              stroke="#374151"
              stroke-width="1"
            />
          </g>

          <g v-for="(tick, i) in yTicks" :key="'ytick-' + i">
            <text
              :x="padding - 10"
              :y="svgHeight - padding - (i * (svgHeight - 2 * padding) / 4)"
              fill="#9CA3AF"
              font-size="11"
              text-anchor="end"
              dominant-baseline="middle"
            >
              {{ tick }}
            </text>
          </g>

          <g v-for="(label, i) in chartData1.labels" :key="'xlabel-' + i">
            <text
              :x="padding + (i * (svgWidth - 2 * padding) / (chartData1.labels.length - 1))"
              :y="svgHeight - padding + 20"
              fill="#9CA3AF"
              font-size="11"
              text-anchor="middle"
            >
              {{ label }}
            </text>
          </g>

          <g v-for="(dataset, idx) in chartData1.datasets" :key="'line-' + idx">
            <path
              v-if="visibleDatasets1[idx]"
              :d="getLinePath(dataset.data, chartData1.labels.length)"
              :stroke="dataset.borderColor"
              stroke-width="2"
              fill="none"
            />
          </g>

          <text
            :x="15"
            :y="svgHeight / 2"
            fill="#9CA3AF"
            font-size="12"
            text-anchor="middle"
            transform="rotate(-90, 15, 150)"
          >
            Volume
          </text>
        </svg>
      </div>
    </div>

    <div class="mb-8 last:mb-0">
      <div class="flex gap-6 flex-wrap mb-4">
        <label
          v-for="(dataset, idx) in chartData2.datasets"
          :key="idx"
          class="flex items-center gap-2 cursor-pointer"
        >
          <input
            type="checkbox"
            v-model="visibleDatasets2[idx]"
            class="w-4 h-4 cursor-pointer accent-[#3b82f6]"
          />
          <span
            class="text-[13px] font-medium uppercase tracking-[0.5px]"
            :style="{ color: dataset.borderColor }"
          >
            {{ dataset.label }}
          </span>
        </label>
      </div>

      <div class="w-full relative">
        <svg :viewBox="`0 0 ${svgWidth} ${svgHeight}`" class="w-full h-auto">
          <g v-for="i in 5" :key="'grid2-' + i">
            <line
              :x1="padding"
              :y1="padding + (i - 1) * (svgHeight - 2 * padding) / 4"
              :x2="svgWidth - padding"
              :y2="padding + (i - 1) * (svgHeight - 2 * padding) / 4"
              stroke="#374151"
              stroke-width="1"
            />
          </g>

          <g v-for="(tick, i) in yTicks" :key="'ytick2-' + i">
            <text
              :x="padding - 10"
              :y="svgHeight - padding - (i * (svgHeight - 2 * padding) / 4)"
              fill="#9CA3AF"
              font-size="11"
              text-anchor="end"
              dominant-baseline="middle"
            >
              {{ tick }}
            </text>
          </g>

          <g v-for="(label, i) in chartData2.labels" :key="'xlabel2-' + i">
            <text
              :x="padding + (i * (svgWidth - 2 * padding) / (chartData2.labels.length - 1))"
              :y="svgHeight - padding + 20"
              fill="#9CA3AF"
              font-size="11"
              text-anchor="middle"
            >
              {{ label }}
            </text>
          </g>

          <g v-for="(dataset, idx) in chartData2.datasets" :key="'line2-' + idx">
            <path
              v-if="visibleDatasets2[idx]"
              :d="getLinePath(dataset.data, chartData2.labels.length)"
              :stroke="dataset.borderColor"
              stroke-width="2"
              fill="none"
            />
          </g>

          <text
            :x="15"
            :y="svgHeight / 2"
            fill="#9CA3AF"
            font-size="12"
            text-anchor="middle"
            transform="rotate(-90, 15, 150)"
          >
            Volume
          </text>
        </svg>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  chartData1: { type: Object, required: true },
  chartData2: { type: Object, required: true }
});

const svgWidth = 1000;
const svgHeight = 300;
const padding = 60;

const yTicks = ref(['0', '600', '800', '1.0k', '1.2k']);
const visibleDatasets1 = ref([]);
const visibleDatasets2 = ref([]);

watch(() => props.chartData1, (newData) => {
  if (newData && newData.datasets) visibleDatasets1.value = newData.datasets.map(() => true);
}, { immediate: true });

watch(() => props.chartData2, (newData) => {
  if (newData && newData.datasets) visibleDatasets2.value = newData.datasets.map(() => true);
}, { immediate: true });

const getYPosition = (value) => {
  const maxValue = 1200;
  const chartHeight = svgHeight - 2 * padding;
  return svgHeight - padding - (value / maxValue) * chartHeight;
};

const getLinePath = (data, labelCount) => {
  let path = '';
  data.forEach((value, i) => {
    const x = padding + (i * (svgWidth - 2 * padding) / (labelCount - 1));
    const y = getYPosition(value);
    if (i === 0) path += `M ${x} ${y}`;
    else {
      const prevX = padding + ((i - 1) * (svgWidth - 2 * padding) / (labelCount - 1));
      const prevY = getYPosition(data[i - 1]);
      const cpX1 = prevX + (x - prevX) / 3;
      const cpX2 = prevX + 2 * (x - prevX) / 3;
      path += ` C ${cpX1} ${prevY}, ${cpX2} ${y}, ${x} ${y}`;
    }
  });
  return path;
};
</script>
