<script setup>
const props = defineProps({
  intents: { type: Array, default: () => [] }
});

function getIntentColor(intent) {
  const colors = {
    'C': 'bg-blue-100/60 text-blue-800',
    'I': 'bg-green-100/60 text-green-800',
    'T': 'bg-yellow-100/60 text-yellow-800',
    'N': 'bg-purple-100/60 text-purple-800'
  };
  const c = ((Array.isArray(intent) ? intent[0] : intent) ?? '')
  .toString()
  .charAt(0)
  .toUpperCase() || null;
  console.log("c ",c);
  
  return c ? colors[c] : 'bg-gray-100 text-gray-800';
}
</script>

<template>
  <div class="flex flex-wrap gap-2">
    <span
      v-for="i in intents"
      :key="i"
      class="px-2.5 py-1 rounded-md text-xs capitalize font-extrabold"
      :class="getIntentColor(i)"
    >
      {{ i }}
    </span>
  </div>
</template>
