<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import LocalSeoLocation from './LocalSeoLocation.vue'

const locations = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await axios.get('/api/projects/local-seo-stats')
    locations.value = res.data.data.map(item => ({
      name: item.business,
      address: item.address,
      avgRank: item.avgRank,
      trackedKeywords: item.trackedKeywords,
      rating: item.rating,
      reviews: item.reviews,
    }))
  } catch (err) {
    console.error('Failed to load locations:', err)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="space-y-6">
    <div v-if="loading" class="text-center py-4 text-gray-500">Loading locations…</div>
    <LocalSeoLocation v-for="loc in locations" :key="loc.name" :location="loc" />
    <div v-if="!loading && locations.length === 0" class="text-center py-4 text-gray-400">
      No locations found.
    </div>
  </div>
</template>
