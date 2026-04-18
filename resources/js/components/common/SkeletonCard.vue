<template>
    <div class="rounded-lg p-4 shadow-sm bg-gray-800 space-y-3">
      <Skeleton height="20px" width="35%" />
      <Skeleton height="160px" />
      <div class="flex gap-2">
        <Skeleton height="12px" width="20%" />
        <Skeleton height="12px" width="15%" />
        <Skeleton height="12px" width="10%" />
      </div>
    </div>
  </template>
  
  <script setup>
  import Skeleton from "./Skeleton.vue";
  </script>
  