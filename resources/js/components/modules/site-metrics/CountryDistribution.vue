<template>
  <div class="bg-white p-6 rounded-lg shadow h-full">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Country Distribution <i class="fas fa-info-circle text-xs text-gray-400"></i></h3>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-gray-500">
            <th class="py-2 font-medium">LOCATION</th>
            <th class="py-2 font-medium text-right">KWS</th>
            <th class="py-2 font-medium text-right">TRAFFIC</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="country in countries" :key="country.name" class="border-b border-gray-100">
            <td class="py-3 flex items-center space-x-2">
              <span :class="`fi fi-${country.code.toLowerCase()}`"></span>
              <span>{{ country.name }}</span>
            </td>
            <td class="py-3 text-right font-medium text-gray-700">{{ country.kws }}</td>
            <td class="py-3 text-right">
              <div class="flex items-center justify-end space-x-2">
                <span class="font-medium text-gray-700">{{ country.traffic }}</span>
                <div class="w-16 bg-gray-200 rounded-full h-1.5">
                  <div class="bg-blue-500 h-1.5 rounded-full" :style="{ width: country.trafficPercentage + '%' }"></div>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const countries = ref([
  { name: 'Worldwide', code: '', kws: '333', traffic: '2.5', trafficPercentage: 100 },
  { name: 'Canada', code: 'ca', kws: '283', traffic: '2.5', trafficPercentage: 100 },
  { name: 'United States', code: 'us', kws: '38', traffic: '0', trafficPercentage: 0 },
  { name: 'Vietnam', code: 'vn', kws: '1', traffic: '0', trafficPercentage: 0 },
  { name: 'Indonesia', code: 'id', kws: '0', traffic: '0', trafficPercentage: 0 },
  { name: 'Others', code: '', kws: '11', traffic: '0', trafficPercentage: 0 },
]);
</script> 