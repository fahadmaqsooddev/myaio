<template>
    <IntegrationCard @click="onClick" @edit="onEdit">
      <div class="flex items-center gap-4">
        <div class="p-3 rounded-2xl bg-surface-inner" v-html="icon"></div>
  
        <div class="min-w-6 flex-1">
          <div class="font-semibold text-white text-base">
            {{ title }}
          </div>
  
          <!-- Default slot allows passing custom status -->
          <slot name="status">
            <div v-if="connected" class="text-green-500 text-sm">Connected</div>
            <button
              v-else
              class="text-[#f00] underline text-sm"
              @click.stop="onConnect"
            >
              Connect Now
            </button>
          </slot>
        </div>
      </div>
    </IntegrationCard>
  </template>
  
  <script setup>
  import IntegrationCard from "./myaio-audit/Overview1/IntegrationCard.vue";
  
  const props = defineProps({
    title: { type: String, required: true },
    icon: { type: String, required: true }, // svg string
    connected: { type: Boolean, default: false },
    onConnect: { type: Function, default: ()=>{} },
    onClick: { type: Function, default: null },
    onEdit: { type: Function, default: null },
  });
  </script>
  