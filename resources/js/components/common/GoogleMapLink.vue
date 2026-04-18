<script setup>
import { computed } from 'vue';
import BaseHoverTooltip from './BaseHoverTooltip.vue';
    const props = defineProps({
        address:String
    })
    const mapUrl = computed(()=>`https://maps.google.com/?q=${encodeURIComponent(props.address)}`)
</script>
<template>
    <a :href="mapUrl" target="_blank" 
    :class="['inline-flex items-center gap-1 text-base font-medium',
    `${props.address ? 'text-blue-500' : 'text-gray-400 cursor-not-allowed'}`
    ]">
        <p v-if="props.address" class="m-0 p-0">View on Google Maps</p>
        <BaseHoverTooltip v-else>
            <template #activator>
                <p class="m-0 p-0">View on Google Maps</p>
            </template>
            <template #content>Google Map url not available</template>
        </BaseHoverTooltip>
        <!-- Simple external link icon -->
        <svg width="1em" height="1em" viewBox="0 0 20 20" fill="none" class="inline" stroke="currentColor" stroke-width="1.5">
            <path d="M16 12v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3" stroke-linecap="round"/>
            <path d="M12 3h5v5" stroke-linecap="round"/>
            <path d="M10 11l7-8 " stroke-linecap="round"/>
        </svg>
    </a>
</template>