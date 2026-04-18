<template>
    <div class="border-b border-gray-600 last:border-b-0">
      <button
        class="flex items-center justify-between w-full px-1 py-3 text-lg text-left text-white transition focus:outline-none"
        @click="$emit('toggle', group.key)"
      >
        <span>{{ group.label }}</span>
        <svg :class="['w-4 h-4 transition-transform', { 'rotate-180': open }]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>
  
      <div v-if="open" class="pb-2 pl-0">
        <ul class="flex flex-col gap-2 mt-1">
          <li
            v-for="item in group.items"
            :key="item"
            :class="[
              'flex items-center gap-2 px-3 py-2 rounded-lg cursor-pointer text-base hover:bg-surface-hover',
              selected === item && 'bg-surface-hover text-text-item',
            ]"
            @click.stop="$emit('select', item)"
          >
            <!-- <font-awesome-icon v-if="icons?.[item]" :icon="icons[item]" class="text-base"/> -->
            <span>{{ item }}</span>
          </li>
        </ul>
      </div>
    </div>
  </template>
  
  <script setup lang="ts">
  defineProps<{
    group: { key: string; label: string; items: string[] };
    open: boolean;
    selected: string | null;
    icons?: Record<string, any>;
  }>();
  defineEmits<{
    (e: "toggle", key: string): void;
    (e: "select", item: string): void;
  }>();
  </script>
  