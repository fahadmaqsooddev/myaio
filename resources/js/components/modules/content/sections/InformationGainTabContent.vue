<template>
  <!-- Your Triples Tab -->
  <div v-if="activeTab === 'your'">
    <div class="p-4 bg-gray-700 border-b border-gray-600 text-white">
      <div class="text-lg font-bold text-white">{{ data?.your_triples?.count || 0 }} Your Triples</div>
      <div class="text-sm text-white">All triples found in your content</div>
    </div>
    <ol class="divide-y divide-gray-100">
      <li class="flex items-start p-4" v-for="(item, index) in data?.your_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-500">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-white">{{ item }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- SERP Triples Tab -->
  <div v-if="activeTab === 'serp'">
    <div class="p-4 bg-gray-700 border-b border-gray-600 text-white">
      <div class="text-lg font-bold text-white">{{ data?.serp_triples?.count || 0 }} SERP Triples</div>
      <div class="text-sm text-white">Triples found in competing search results</div>
    </div>
    <ol class="divide-y divide-gray-100">
      <li class="flex items-start p-4" v-for="(item, index) in data?.serp_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-500">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-white">{{ item }}</div>
        </div>
      </li>
    </ol>
  </div>

  <!-- Unique Triples Tab -->
  <div v-if="activeTab === 'unique'">
    <div class="p-4 bg-gray-700 border-b border-gray-600 text-white">
      <div class="text-lg font-bold text-white">{{ data?.unique_triples?.count || 0 }} Unique Triples</div>
      <div class="text-sm text-white">Unique insights not found in competing content</div>
    </div>
    <ol class="divide-y divide-gray-100">
      <li class="flex items-start p-4" v-for="(item, index) in data?.unique_triples?.triples || []" :key="index">
        <div class="w-6 text-gray-500">{{ index + 1 }}.</div>
        <div class="flex-1">
          <div class="text-sm text-white  px-2 py-1 rounded">{{ item }}</div>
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

const yourTriples = [
  'You have questions about mindfulness and meditation',
  'Mindful has the answers',
  'Mindfulness is defined as being fully present and aware of your experiences',
  'Meditation is a form of mindful exploration',
  'Mindfulness in Practice involves setting aside time and a quiet space',
  'Regular practice can remodel your brain and improve focus',
  'How to Meditate includes sitting comfortably with a relaxed posture',
  'Everyday Mindfulness involves integrating mindfulness into daily routines',
  'Key Benefits of Mindfulness include enhancing awareness, reducing stress, and improving focus'
]

const serpTriples = [
  'Meditation reduces stress and anxiety',
  'Mindfulness improves mental health outcomes',
  'Regular practice enhances emotional regulation',
  'Breathing techniques activate relaxation response',
  'MBSR programs show clinical effectiveness'
]

const uniqueTriples = [
  'You have questions about mindfulness and meditation',
  'Mindful has the answers',
  'Mindfulness is defined as being fully present and aware of your experiences',
  'Meditation is a form of mindful exploration',
  'Mindfulness in Practice involves setting aside time and a quiet space',
  'Regular practice can remodel your brain and improve focus',
  'How to Meditate includes sitting comfortably with a relaxed posture',
  'Everyday Mindfulness involves integrating mindfulness into daily routines',
  'Key Benefits of Mindfulness include enhancing awareness, reducing stress, and improving focus'
]
</script>
