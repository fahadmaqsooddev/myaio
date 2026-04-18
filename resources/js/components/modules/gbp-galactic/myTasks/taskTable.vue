<template>
  <div class="overflow-hidden shadow-sm rounded-[20px] bg-[#18182C]">
    <!-- Head -->
    <div
      class="hidden lg:grid grid-cols-3 p-6 bg-[#18182C]
             font-semibold text-[11px] lg:text-[13px] text-[#B0B0B0] tracking-wide uppercase">
      <div>Business</div>
      <div>Task</div>
      <div class="text-right">Action</div>
    </div>

    <!-- Shimmer rows (loading) -->
    <div v-if="isLoading">
      <div
        v-for="i in skeletonRows"
        :key="'skeleton-'+i"
        class="lg:grid grid-cols-3 px-6 py-4 lg:py-5 items-center border-b border-[#f3f3f6] last:border-0 animate-pulse"
      >
        <!-- Business skeleton -->
        <div class="min-w-0 mb-2 lg:mb-0">
          <div class="h-4 w-40 bg-gray-200 rounded mb-2"></div>
        </div>

        <!-- Task skeleton -->
        <div class="flex items-center gap-3 min-w-0">
          <div class="h-4 w-48 bg-gray-200 rounded"></div>
        </div>

        <!-- Action skeleton -->
        <div class="flex justify-end items-center">
          <div class="h-9 w-28 bg-gray-200 rounded-lg"></div>
        </div>
      </div>
    </div>

    <!-- Real rows -->
    <div v-else>
      <div
        v-for="(row,i) in tasks"
        :key="i"
        :class="[
          'lg:grid grid-cols-3 px-4 lg:px-6 gap-5 py-4 lg:py-5 items-center text-[12px] lg:text-[14px] transition cursor-pointer',
          selectedRow === i ? 'bg-[#18182C]' : 'bg-[#151529]',
          'last:border-0 hover:bg-[#18182C]'
        ]"
        @mouseenter="$emit('row-hover', i)"
        @mouseleave="$emit('row-hover', null)"
      >
        <!-- Business -->
        <div class="min-w-0 mb-2 lg:mb-0">
          <div class="font-semibold text-white leading-snug truncate">{{ businessName }}</div>
          <div class="text-[9px] lg:text-[11px] text-[#B0B0B0] mt-2 truncate">{{ businessAddress }}</div>
        </div>

        <!-- Task -->
        <div class="flex items-center gap-3 min-w-0">
          <!-- <span class="w-8 h-8 lg:w-10 lg:h-10 flex items-center justify-center rounded-lg bg-[#f6f7f9] shadow border border-[#f0f0f3] flex-shrink-0">
            <svg v-if="row.iconType==='pin'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <path d="M12 7a4 4 0 014 4c0 3-4 6-4 6s-4-3-4-6a4 4 0 014-4z" fill="#2360b6" opacity=".25"/>
              <circle cx="12" cy="11" r="1.3" fill="#2360b6"/>
            </svg>
            <svg v-else-if="row.iconType==='attributes'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <rect x="7" y="9.5" width="10" height="2" rx="1" fill="#2360b6"/>
              <rect x="7" y="13" width="7" height="2" rx="1" fill="#d3e3fd"/>
            </svg>
            <svg v-else-if="row.iconType==='social'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <path d="M8 12a4 4 0 108 0 4 4 0 10-8 0z" fill="#8aaefb"/>
              <path d="M6 16c1.5-2 3.5-3 6-3s4.5 1 6 3" stroke="#2360b6" stroke-width="1.3" stroke-linecap="round"/>
            </svg>
            <svg v-else-if="row.iconType==='link'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <path d="M9.5 14.5l5-5M8 10a3 3 0 014.2 0l.3.3m3.5 3.4a3 3 0 01-4.2 0l-.3-.3"
                    stroke="#2360b6" stroke-width="1.3" stroke-linecap="round"/>
            </svg>
            <svg v-else-if="row.iconType==='category'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <rect x="7" y="8.5" width="4" height="4" rx="1" fill="#dae2fb"/>
              <rect x="13" y="8.5" width="4" height="4" rx="1" fill="#d3e3fd"/>
              <rect x="10" y="14" width="4" height="4" rx="1" fill="#8aaefb"/>
            </svg>
            <svg v-else-if="row.iconType==='gallery'" width="20" height="20" viewBox="0 0 22 22" fill="none">
              <rect width="22" height="22" rx="7" fill="#f2f5f9"/>
              <rect x="7" y="10" width="8" height="4" rx="1.2" fill="#d3e3fd"/>
              <circle cx="11" cy="12" r="1.2" fill="#8aaefb"/>
            </svg>
            <svg v-else-if="row.iconType==='logo'" width="20" height="20" viewBox="0 0 22 22" fill="none">
              <rect width="22" height="22" rx="7" fill="#f2f5f9"/>
              <circle cx="11" cy="11" r="4" fill="#dae2fb"/>
              <circle cx="11" cy="11" r="2" fill="#2360b6"/>
            </svg>
            <svg v-else-if="row.iconType==='calendar'" width="20" height="20" viewBox="0 0 22 22" fill="none">
              <rect width="22" height="22" rx="7" fill="#f2f5f9"/>
              <rect x="7" y="10" width="8" height="4" rx="1.2" fill="#d3e3fd"/>
              <rect x="9" y="12" width="4" height="1.5" rx="0.75" fill="#b2cdf7"/>
            </svg>
            <svg v-else-if="row.iconType==='description'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <path d="M8 9.5h8M8 13h6M8 16.5h8" stroke="#2360b6" stroke-width="1.3" stroke-linecap="round"/>
            </svg>
            <svg v-else-if="row.iconType==='website'" width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="2" width="20" height="20" rx="6" fill="#f2f5f9"/>
              <circle cx="12" cy="12" r="5" stroke="#2360b6" stroke-width="1.3"/>
              <path d="M7.5 12h9M12 7.5v9M9.5 9.5a12 12 0 015 5" stroke="#8aaefb" stroke-width="1.1"/>
            </svg>
          </span> -->
          <span class="text-white font-medium truncate text-[14px]">{{ row.task }}</span>
        </div>

        <!-- Action -->
        <div class="flex justify-end items-center gap-2 lg:gap-3">
          <button
            class="bg-[#18182C] text-white shadow-lg p-3 rounded-[12px] font-semibold transition text-[11px] lg:text-[14px] whitespace-nowrap hover:bg-[#23233a] hover:text-white"
            @click="$emit('action-click', row.type)"
          >
            {{ row.action }}
          </button>
          <!-- <button class="w-6 h-6 lg:w-8 lg:h-8 flex items-center justify-center text-gray-400 hover:text-[#2360b6]" title="Preview">
            <EyeOff :slash="true" />
          </button> -->
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import EyeOff from '../../../svg/EyeOff.vue'
import { useAuthStore } from '@/store/auth';

const authStore = useAuthStore();

defineProps({
  tasks: { type: Array, required: true },
  selectedRow: { type: Number, default: null },
  businessName: { type: String, required: true },
  businessAddress: { type: String, required: true },
  isLoading: { type: Boolean, default: false },  // NEW
  skeletonRows: { type: Number, default: 6 }     // NEW
})

defineEmits(['action-click', 'row-hover'])
</script>
