<template>
    <div class="rounded-lg p-4 bg-white">
      <Skeleton height="18px" width="45%" />
      <div class="mt-3 space-y-2">
        <Skeleton v-for="i in 6" :key="i" height="14px" />
      </div>
    </div>
  </template>
  
  <script setup>
  import Skeleton from "./Skeleton.vue";
  </script>
  