<script setup>
const props = defineProps({
  tooltipClass: {
    type: String,
    default: 'bottom-8',
  },
  backgroundClass:{
    type:String,
    default: 'black',
  },

})
</script>

<template>
    <div class="relative flex flex-col items-center hoverTip cursor-pointer">
        <slot name="activator"></slot>
        <div
        :class="['absolute z-10 min-w-32 p-2 text-white text-xl rounded-lg shadow-lg pointer-events-none flex',props.tooltipClass,`bg-${props.backgroundClass}`]"
        >
          <slot name="content"></slot>
          <span :class="['absolute left-1/2 -translate-x-1/2 bottom-[-12px] w-0 h-0  border-l-[12px] border-r-[12px] border-t-[12px] border-l-transparent border-r-transparent', `border-t-${props.backgroundClass}`]"/>
        </div>
    </div>
  </template>
  
  <style scoped>
  .hoverTip > div{
    display: none;
  }
  .hoverTip:hover > div{
    display: block;
  }
  </style>