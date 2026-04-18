<template>
  <div class="w-full flex flex-col gap-2">
    <!-- Section Header -->
    <h2 class="text-2xl font-bold text-black">Completed Tasks</h2>
    <!-- Tasks Card -->
    <!-- <div class="bg-white rounded-2xl shadow-none px-5 py-6 flex flex-col gap-0 border-none w-full max-w-full"> -->
    <DashboardCard  class="py-2 h-72 overflow-y-auto text-xs">
      <div
        v-for="task in props.tasks"
        :key="task.label"
        class="flex items-center justify-between p-4 border-none group hover:bg-blue-100"
      >
        <!-- Left: Icon + Label -->
        <div class="flex items-center gap-4">
          <span class="min-w-8 min-h-8 flex items-center justify-center rounded-lg bg-[#f6f6f7] shadow border border-[#f1f1f3]">
            <span v-html="task.icon"></span>
          </span>
          <span class=" font-normal text-black">{{ task.label }}</span>
        </div>
        <!-- Right: Date -->
        <div class="flex flex-col items-end w-[170px] md:w-[200px]">
          <span class="font-bold text-black">Completed on:</span>
          <span class="text-gray-800 mt-0.5">{{ task.completedOn }}</span>
        </div>
      </div>
    </DashboardCard>
  </div>
</template>

<script setup>
import DashboardCard from '../../../common/DashboardCard.vue';
const props = defineProps({
    tasks: {
      type: Array,
    }
  });
</script>
