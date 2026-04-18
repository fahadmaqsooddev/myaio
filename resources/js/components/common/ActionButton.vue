<template>
    <button
    :class="[
      `bg-${props.color}-50`,
      `hover:bg-${props.color}-100`,
      `text-${props.color}-600`,
      'px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2'
    ]"    
    >
        <slot name="icon">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
            </svg>
        </slot>
        <span>{{title}}</span>
        <div class="
        bg-blue-50 hover:bg-blue-100
        bg-purple-50 hover:bg-purple-100
        bg-orange-50 hover:bg-orange-100
        bg-gray-50 hover:bg-gray-100
        "></div>
    </button>
</template>
<script setup>
import { onMounted } from 'vue';

const props= defineProps({
    title :String,
    color:String,
})
onMounted(()=>{
    console.log("color ",props.color);
    
})
</script>