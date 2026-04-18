<template>
    <span>
      <svg
        v-if="!slash"
        :width="size"
        :height="size"
        :stroke="color"
        fill="none"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        viewBox="0 0 24 24"
        aria-hidden="true"
      >
        <circle cx="12" cy="12" r="3"></circle>
        <path
          d="M2.05 12C3.5 7.61 7.77 4.5 12 4.5c4.23 0 8.5 3.11 9.95 7.5-1.45 4.39-5.72 7.5-9.95 7.5-4.23 0-8.5-3.11-9.95-7.5z"
        ></path>
      </svg>
      <svg
        v-else
        :width="size"
        :height="size"
        :stroke="color"
        fill="none"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        viewBox="0 0 24 24"
        aria-hidden="true"
      >
        <path
          d="M17.94 17.94A10.05 10.05 0 0 1 12 19.5c-4.23 0-8.5-3.11-9.95-7.5A10.05 10.05 0 0 1 7.1 6.06M3 3l18 18"
        ></path>
        <path
          d="M2.05 12C3.5 7.61 7.77 4.5 12 4.5c4.23 0 8.5 3.11 9.95 7.5-1.45 4.39-5.72 7.5-9.95 7.5-4.23 0-8.5-3.11-9.95-7.5z"
        ></path>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
    </span>
  </template>
  
  <script setup>
  defineProps({
    slash: { type: Boolean, default: false }, // true = eye slash, false = eye
    size: { type: [String, Number], default: 24 },
    color: { type: String, default: 'currentColor' }
  });
  </script>
  