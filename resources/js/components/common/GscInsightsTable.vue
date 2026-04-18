<script setup>
import { ref, onMounted } from "vue";
import CustomeTable from "./CustomeTable.vue";
import axios from "axios";

const gscHeaders = [
  { key: 'project', label: 'PROJECT', type: 'logo-link' },
  { key: 'dr', label: 'DR' },
  { key: 'kws', label: 'KWS' },
  { key: 'imp', label: 'IMP' },
  { key: 'ot', label: 'OT' }
]

const gscRows = ref([]);
const loading = ref(true)

onMounted(async () => {
  loading.value = true;
  try {
    const res = await axios.get("/api/projects/gsc-tracking/gsc-insights-list");
    gscRows.value = res.data.data;
  } catch (err) {
    console.error("Failed to fetch GSC rows:", err);
  } finally {
    loading.value = false;
  }
});
</script>


<template>
  <div class="overflow-hidden">
    <CustomeTable :headers="gscHeaders" :rows="gscRows" :loading="loading" />
  </div>
</template>