<template>
  <!-- Total Triples Tab -->
  <div v-if="activeTab === 'total'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.total_triples?.count || 0 }} Total Triples</div>
      <div class="text-sm text-gray-300">All semantic relationships found in the content</div>
    </div>
    <div v-if="!data?.total_triples?.triples || data?.total_triples?.triples?.length === 0" class="p-8 text-center text-gray-400">
      <i class="fas fa-info-circle text-2xl mb-2"></i>
      <p>No triples found. This might indicate that the factuality analysis is still processing or there was an issue with the analysis.</p>
      <button @click="$emit('refresh-data')" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
        <i class="fas fa-redo mr-1"></i>
        Refresh Data
      </button>
    </div>
    <ol v-else class="divide-y divide-gray-600">
      <li class="flex items-start p-4" v-for="(triple, index) in data?.total_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-400">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-gray-300">{{ triple }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- EAV Triples Tab -->
  <div v-if="activeTab === 'eav'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.eav_triples?.count || 0 }} EAV Triples</div>
      <div class="text-sm text-gray-300">Entity-Attribute-Value relationships</div>
    </div>
    <div v-if="!data?.eav_triples?.triples || data?.eav_triples?.triples?.length === 0" class="p-8 text-center text-gray-400">
      <i class="fas fa-info-circle text-2xl mb-2"></i>
      <p>No EAV triples found.</p>
    </div>
    <ol v-else class="divide-y divide-gray-600">
      <li class="flex items-start p-4" v-for="(triple, index) in data?.eav_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-400">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-gray-300">{{ triple }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- SPO Triples Tab -->
  <div v-if="activeTab === 'spo'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.spo_triples?.count || 0 }} SPO Triples</div>
      <div class="text-sm text-gray-300">Subject-Predicate-Object relationships</div>
    </div>
    <div v-if="!data?.spo_triples?.triples || data?.spo_triples?.triples?.length === 0" class="p-8 text-center text-gray-400">
      <i class="fas fa-info-circle text-2xl mb-2"></i>
      <p>No SPO triples found.</p>
    </div>
    <ol v-else class="divide-y divide-gray-600">
      <li class="flex items-start p-4" v-for="(triple, index) in data?.spo_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-400">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-gray-300">{{ triple }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- Numerical Triples Tab -->
  <div v-if="activeTab === 'numerical'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.numerical_triples?.count || 0 }} Numerical Triples</div>
      <div class="text-sm text-gray-300">Quantitative data and statistics</div>
    </div>
    <div v-if="!data?.numerical_triples?.triples || data?.numerical_triples?.triples?.length === 0" class="p-8 text-center text-gray-400">
      <i class="fas fa-info-circle text-2xl mb-2"></i>
      <p>No numerical triples found.</p>
    </div>
    <ol v-else class="divide-y divide-gray-600">
      <li class="flex items-start p-4" v-for="(triple, index) in data?.numerical_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-400">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-gray-300">{{ triple }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- Semantically Relevant Tab -->
  <div v-if="activeTab === 'semantic'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.semantic_triples?.count || 0 }} Semantic Triples</div>
      <div class="text-sm text-gray-300">Content directly related to the target topic</div>
    </div>
    <div v-if="!data?.semantic_triples?.triples || data?.semantic_triples?.triples?.length === 0" class="p-8 text-center text-gray-400">
      <i class="fas fa-info-circle text-2xl mb-2"></i>
      <p>No semantic triples found.</p>
    </div>
    <ol v-else class="divide-y divide-gray-600">
      <li class="flex items-start p-4" v-for="(triple, index) in data?.semantic_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-400">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-gray-300">{{ triple }}</div>
        </div>
      </li>
    </ol>
  </div>
</template>

<script setup>
const props = defineProps({
  activeTab: String,
  data: Object
})

const emit = defineEmits(['refresh-data'])

// Debug logging
import { watch } from 'vue'
watch(() => props.data, (newData) => {
  console.log('FactualityTabContent received data:', newData)
}, { immediate: true })
</script>
