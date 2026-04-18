<script setup>
defineProps({
  averageRating: {
    type: Number,
  },
  gbpScore: {
    type: Number,
  },
  averageRank: {
    type: Number,
  },
});
</script>

<template>
  <div class="bg-[#131327] h-[320px] rounded-lg flex flex-col">
    <div class="flex justify-between items-center p-4">
      <h2 class="text-white text-[20px] font-normal m-0">Google My Business</h2>
      <button class="text-white text-xl">⋮</button>
    </div>

    <div class="flex flex-1 items-end mt-auto">
      <div class="flex-1 flex flex-col justify-end">
        <div
          class="flex flex-col justify-end p-4 rounded-md"
          :style="{ height: `${averageRating * 2}px`, backgroundColor: 'rgba(234, 14, 150, 0.4)' }"
        >
          <div class="text-white text-lg font-semibold">{{ averageRating }}</div>
          <div class="text-white text-sm mt-1">Average Rating</div>
        </div>
      </div>

      <div class="flex-1 flex flex-col justify-end">
        <div
          class="flex flex-col justify-end p-4 rounded-md"
          :style="{ height: `${gbpScore * 2}px`, backgroundColor: 'rgba(21, 0, 255, 0.2)' }"
        >
          <div class="text-white text-lg font-semibold">{{ gbpScore }}%</div>
          <div class="text-white text-sm mt-1">GBP Score</div>
        </div>
      </div>

      <div class="flex-1 flex flex-col justify-end">
        <div
          class="flex flex-col justify-end p-4 rounded-md"
          :style="{ height: `${averageRank * 2}px`, backgroundColor: 'rgba(50, 118, 241, 1)' }"
        >
          <div class="text-white text-lg font-semibold">{{ averageRank }}%</div>
          <div class="text-white text-sm mt-1">Average Rank</div>
        </div>
      </div>
    </div>
  </div>
</template>
