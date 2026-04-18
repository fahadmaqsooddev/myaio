<template>
  <div class="relative" :style="chartBoxStyle">
    <Doughnut :data="chartData" :options="finalOptions" />
  </div>
</template>

<script setup>
import { computed } from "vue";
import { Doughnut } from "vue-chartjs";
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";

ChartJS.register(ArcElement, Tooltip, Legend);

const props = defineProps({
  stats: {
    type: Array,
    required: true,
  },
  width: { type: [Number, String], default: 180 },
  height: { type: [Number, String], default: 180 },
});

const chartBoxStyle = computed(() => ({
  width: typeof props.width === "number" ? `${props.width}px` : props.width,
  height: typeof props.height === "number" ? `${props.height}px` : props.height,
}));

function toDatasetValues(value, total) {
  if (!Number.isFinite(total) || total <= 0) return [0, 1];
  const v = Math.max(0, Math.min(value ?? 0, total));
  const rest = Math.max(0, total - v);
  return v === 0 && rest === 0 ? [0, 1] : [v, rest];
}

const chartData = computed(() => ({
  datasets: props.stats.map((stat, index) => {
    const datasetValues = toDatasetValues(stat.value, stat.total);
    const color = stat.label.toLowerCase().includes("optimization")
      ? stat.value
      : stat.color;

    return {
      label: stat.label,
      data: datasetValues,
      backgroundColor: [color, "rgba(55, 65, 81, 0.2)"],
      borderWidth: 0,
      circumference: 180,
      rotation: 270,
      radius: `${100 - index * 5}%`,
      cutout: `${60 - index * 10}%`,
      spacing: 0,
    };
  }),
}));

const finalOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false }, tooltip: { enabled: false } },
  layout: { padding: { top: 8, bottom: 8 } },
};
</script>
