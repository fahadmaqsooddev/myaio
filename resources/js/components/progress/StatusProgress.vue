<template>
    <div class="text-center flex flex-col items-center">
      <div class="text-xs text-gray-500 mb-1">{{ title }}</div>
      <div class="text-sm font-medium text-gray-900">
        {{ current }}<span v-if="total">/{{ total }}</span>
      </div>
      <div class="w-20 h-2 bg-gray-200 rounded-full mt-1">
        <div
          class="h-full rounded-full transition-all duration-500"
          :class="barColor"
          :style="{ width: percent + '%' }"
        ></div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "StatusProgress",
    props: { title: String, current: Number, total: Number },
    computed: {
      percent() {
        if (!this.total || this.total === 0) return 0;
        return Math.round((this.current / this.total) * 100);
      },
      barColor() {
        if (this.percent >= 90) return "bg-green-500";
        if (this.percent >= 70) return "bg-yellow-500";
        if (this.percent >= 40) return "bg-blue-500";
        return "bg-red-500";
      },
    },
  };
  </script>
  