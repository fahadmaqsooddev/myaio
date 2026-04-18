<script setup>
import BaseHoverTooltip from './BaseHoverTooltip.vue';
import CustomGoogleMap from './CustomGoogleMap.vue';
import GoogleMapLink from './GoogleMapLink.vue';
import TitleWithStatus from './TitleWithStatus.vue';
const props = defineProps({
    title:{
        type:String,
        required:true
    } , 
    address:{
        type:String,
        required:true
    },
    isVerified:{
        type:Boolean,
        required:true
    },

    })
</script>

<template>
    <div class="flex w-full h-full gap-16">
        <!-- <CustomGoogleMap :address="props.address" class="max-w-96 min-h-full" :is-interactable="false"/> -->
        <div class="flex flex-col gap-2">
            <!-- <GoogleMapLink :address="props.address"/> -->
            <TitleWithStatus :title="props.title" :is-verified="props.isVerified">
                <div class="relative">
                <svg
                    class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400"
                    viewBox="0 0 16 16"
                    fill="none"
                >
                    <path
                    d="M7.5 13.5C10.8137 13.5 13.5 10.8137 13.5 7.5C13.5 4.18629 10.8137 1.5 7.5 1.5C4.18629 1.5 1.5 4.18629 1.5 7.5C1.5 10.8137 4.18629 13.5 7.5 13.5Z"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    />
                    <path
                    d="M13.5 13.5L10.875 10.875"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    />
                </svg>
                <input
                    type="text"
                    placeholder="Search"
                    v-model="searchQuery"
                    @input="onSearchInput"
                    class="w-full pl-10 pr-4 py-2 text-gray-900 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                />
                </div>
                <div class="p-4 text-gray-500 text-sm">
                Enter at least 3 characters to search
                </div>
                <div v-if="showResults" class="border-t border-gray-100">
                <div
                    class="p-3 hover:bg-gray-50 cursor-pointer flex items-center gap-3"
                >
                    <div
                    class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center"
                    >
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path
                        d="M8 0L10.472 5.528L16 8L10.472 10.472L8 16L5.528 10.472L0 8L5.528 5.528L8 0Z"
                        fill="#3B82F6"
                        />
                    </svg>
                    </div>
                    <div class="flex items-center gap-2">
                    <span class="text-gray-900 font-medium">MY AIO</span>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path
                        d="M8 0L10.472 5.528L16 8L10.472 10.472L8 16L5.528 10.472L0 8L5.528 5.528L8 0Z"
                        fill="#3B82F6"
                        />
                    </svg>
                    </div>
                </div>
                </div>
            </TitleWithStatus>
            <h2 class="text-[16px] text-[#B0B0B0] p-0 m-0">{{ props.address }}</h2>
            <slot></slot>
        </div>
    </div>
</template>