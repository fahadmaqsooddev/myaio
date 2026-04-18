<script setup>
const props = defineProps({
    isBookMarked:{
        type:Boolean,
        required:true
    }
})
</script>
<template>
    <svg width="25" height="25" fill="none" viewBox="0 0 22 22">
        <path
            d="M6.5 4.5c0-.828.672-1.5 1.5-1.5h6c.828 0 1.5.672 1.5 1.5v13a.5.5 0 0 1-.832.374L11 14.118l-3.668 3.756A.5.5 0 0 1 6.5 17.5v-13Z"
            :fill="props.isBookMarked ? '#2563eb' : 'none'"
            stroke="#2563eb"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>
</template>
