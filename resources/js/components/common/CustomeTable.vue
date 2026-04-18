<script setup>
const props = defineProps({
  headers: Array,
  rows: Array,
  loading:Boolean
})
</script>

<template>
    <div class="overflow-x-auto">
      <table class="min-w-full mt-3">
        <thead>
          <tr>
            <th v-for="header in headers" :key="header.key"
                class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider bg-[#18182C]">
              {{ header.label }}
            </th>
          </tr>
        </thead>
        <tbody v-if="loading" class="bg-transparent ">
        <tr v-for="i in 5" :key="i">
            <td v-for="j in headers.length" :key="j" class="px-6 py-4 whitespace-nowrap">
            <div class="h-3 bg-gray-700 rounded loading-bar"
                :style="{ width: (Math.random() * 40 + 50) + 'px' }"></div>
            </td>
        </tr>
        </tbody>
        <tbody v-else-if="!rows.length">
          <tr>
            <td  :colspan="headers.length" :rowspan="2">
              <div class="flex flex-col items-center justify-center h-24 w-full">
                <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.147a.5.5 0 00-.708.708l2 2a.5.5 0 00.708 0l2-2a.5.5 0 00-.708-.708L5.5 11.793V3zM16.5 17a.5.5 0 00-1 0v-8.793l-1.146 1.147a.5.5 0 00-.708-.708l2-2a.5.5 0 00.708 0l2 2a.5.5 0 00-.708.708L16.5 8.207V17z" />
                </svg>
                <div class="text-xs text-white">No records found</div>
              </div> 
            </td>
          </tr>
        </tbody>
        <tbody v-else>
          <tr v-for="(row, i) in rows" :key="row.id || i" class="text-[#B0B0B0] text-[14px]">
            <td v-for="header in headers" :key="header.key" class="px-6 py-4 whitespace-nowrap">
              <span
                v-if="header.type =='logo-link'"
                class="flex items-center gap-2"
            >
                <img :src="row.logo" alt="GitHub Logo" width="20" height="20" />
                <a class="text-blue-600 hover:text-blue-800 hover:underline" :href="row.url">{{ row[header.key] }}</a>
                <div class="bg-blue-50 hover:bg-blue-100 rounded-xl p-0.5">
                    <svg class="text-blue-600" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </div>
            </span>
              <span v-else>
                {{ row[header.key] }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </template>
  
  <style scoped>
  .loading-bar {
    animation: pulse 1.5s infinite;
  }
  
  @keyframes pulse {
    0% {
      opacity: 1;
    }
    50% {
      opacity: 0.4;
    }
    100% {
      opacity: 1;
    }
  }
  </style>