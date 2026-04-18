<template>
   <div
  class="flex flex-col flex-1 rounded-lg p-4 items-start justify-center gap-2 relative bg-surface-base group"
  :class="props.cardClass"
>
         <slot />
      <!-- Only render if parent attached @edit -->
      <button
        v-if="hasEditListener"
        class="text-gray-400 hover:text-white absolute top-5 right-5 hidden group-hover:flex cursor-pointer"
        @click.stop="emit('edit')"
        aria-label="Edit integration"
        title="Edit"
      >
        <svg class="w-3.5 h-3.5" viewBox="0 0 512 512" fill="currentColor">
          <path
            d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z"
          />
        </svg>
      </button>
    </div>
  </template>
  
  <script setup>
  import { computed,getCurrentInstance } from 'vue';
  const emit = defineEmits(['edit']);
  const props = defineProps({
    cardClass: { type: [String, Array, Object], default: '' },
  });
const instance = getCurrentInstance();  
const hasEditListener = computed(() => !!instance?.vnode.props?.onEdit);
</script>
  