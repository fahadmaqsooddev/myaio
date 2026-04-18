<script setup>
import { ref, onMounted } from "vue";
import CustomeTable from "./CustomeTable.vue";
import axios from "axios";

const trackerHeaders = [
  { key: 'name', label: 'URL', type: 'logo-link' },
  { key: 'sv', label: 'SV' },
  { key: 'trackedKws', label: 'TRACKED KWS' },
  { key: 'avgPos', label: 'AVG POS' }
]

const trackerRows = ref([]);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const res = await axios.get("/api/projects/gsc-tracking/keyword-rank");
    trackerRows.value = res.data.data;
  } catch (err) {
    console.error("Failed to load tracker rows:", err);
  } finally {
    loading.value = false;
  }
});
</script>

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


<template>
  <div class="overflow-hidden">
    <CustomeTable :headers="trackerHeaders" :rows="trackerRows" :loading="loading" />
  </div>
</template>