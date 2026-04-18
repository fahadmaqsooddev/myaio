
<script setup>
import CustomGoogleMap from "./CustomGoogleMap.vue";
import StarRatingDisplay from "../svg/StarRatingDisplay.vue";
const props = defineProps({
  location: Object
});
</script>

<template>
    <div class="rounded-xl shadow bg-white flex flex-col gap-3">
        <div class="flex gap-2 items-center justify-between p-3">
            <div class="flex gap-3 ">
                <span class="flex-shrink-0 p-1.5 bg-gray-100 rounded h-6 flex items-center justify-center">
                    <svg width="12" height="18" viewBox="0 0 32 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 36C16 36 32 19.8726 32 12C32 5.37258 24.8366 0 16 0C7.16344 0 0 5.37258 0 12C0 19.8726 16 36 16 36Z" fill="#54565B"/>
                        <circle cx="16" cy="14" r="4" fill="#E5E6EA"/>
                    </svg>
                </span>      
                <div>
                    <div class="font-medium text-base">{{ location.name }}</div>
                    <div class="text-sm text-gray-600">{{ location.address }}</div>
                </div>
            </div>
            <span>
                <svg width="10" height="18" viewBox="0 0 20 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="6" r="3" fill="#54565B"/>
                    <circle cx="10" cy="18" r="3" fill="#54565B"/>
                    <circle cx="10" cy="30" r="3" fill="#54565B"/>
                </svg>

            </span>
        </div>
        <div class="flex flex-row rounded-xl flex-wrap gap-4 items-center bg-gray-50 p-3 border-t border-t-[rgb(232,232,232)]">
            <!-- Mini Map -->
            <CustomGoogleMap :address="location.address" class="rounded-md overflow-hidden border lg:w-1/6 lg:h-20" />
            <!-- Stats -->
            <div class="flex flex-row flex-wrap gap-12 items-center flex-1">
                <!-- Avg Rank -->
                <div class="flex gap-3">
                    <svg width="72" height="72" fill="none" stroke="#ccc" stroke-width="6" viewBox="0 0 32 32">
                        <circle cx="16" cy="16" r="12"/>
                    </svg>
                    <div class="mt-2.5">
                        <div class="text-base font-medium text-[rgb(78,81,86)]">Avg. Rank</div>
                        <div :class="location.avgRank === 'NR' ? 'text-red-600 font-bold' : 'font-bold'" class="text-xl">{{ location.avgRank }}</div>
                    </div>
                </div>
                <!-- Tracked -->
                <div class="flex flex-col">
                    <div class="text-base font-medium text-[rgb(78,81,86)]">Tracked Keywords</div>
                    <div class="font-bold text-xl">{{ location.trackedKeywords }}</div>
                </div>
                <!-- Rating -->
                <div class="flex flex-col">
                    <div class="text-base font-medium text-[rgb(78,81,86)]">Rating</div>
                    <div class="flex flex-row items-center gap-1">
                        <span class="font-bold text-xl" style="color: #f4a340;">{{ location.rating }}</span>
                        <StarRatingDisplay :rating="location.rating"/>
                    </div>
                </div>
                
                <!-- Reviews -->
                <div class="flex flex-col">
                    <div class="text-base font-medium text-[rgb(78,81,86)]">Reviews</div>
                    <div class="font-bold text-xl">{{ location.reviews }}</div>
                </div>
            </div>
        </div>
    </div>
</template>
