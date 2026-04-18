<template>
  <div :class="['min-h-screen', pageBgClass, 'flex flex-col']">
    <!-- Top Section (header) -->
    <div :class="[paddingBottom, headerClasses]">
      <slot name="header" />
    </div>
    <!-- Content Area -->
    <div :class="[marginTop, contentClasses, 'px-8 flex-1']">
      <slot name="content" />
    </div>
  </div>
</template>
<script setup>
import { computed } from 'vue'
const props = defineProps({
  paddingBottom: { type: String, default: 'pb-40' },
  headerStyle:   { type: String, default: '' },
  contentStyle:  { type: String, default: '' },
  marginTop:     { type: String, default: '-mt-36' },

  pageBg:      { type: String, default: 'bg-gray-100' },   
  headerBg:    { type: String, default: 'bg-[#0B0B1F]' },  
  headerText:  { type: String, default: 'text-white' },    
  contentBg:   { type: String, default: 'bg-[#0B0B1F]' },              
  contentText: { type: String, default: '' },              
})
const pageBgClass = computed(() => props.pageBg)
const headerClasses = computed(() => [
  props.headerBg,
  props.headerText,
  'px-8 flex flex-col gap-3',
  props.headerStyle
].join(' ').trim())
const contentClasses = computed(() => [
  props.contentBg,
  props.contentText,
  props.contentStyle
].join(' ').trim())
</script>