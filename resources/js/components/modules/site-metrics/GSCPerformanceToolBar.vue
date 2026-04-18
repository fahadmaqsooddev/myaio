<template>
<div class="px-10 py-3 flex items-center gap-3">
        <CountryStatusSelector
            v-model="props.modelValue.location"
            :activeCountries="['WW', 'US']"
            :inactiveCountries="['IN', 'PK', 'FR']"
            @onManage="openCountryManager"
            />
        <DateRangeDropDown v-model="props.modelValue.dateRange" />
        <BaseHoverTooltip v-if="props.modelValue.isShare" :tooltip-class="'bottom-12'" background-class="black">
            <template #activator>
                <button class="relative flex gap-2 px-3 py-1.5 items-center rounded-lg text-sm font-medium bg-gray-100/10 text-white hover:bg-gray-50/20 transition-all duration-200 border border-gray-700/20">
                    <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="link" class="w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M580.3 267.2c56.2-56.2 56.2-147.3 0-203.5C526.8 10.2 440.9 7.3 383.9 57.2l-6.1 5.4c-10 8.7-11 23.9-2.3 33.9s23.9 11 33.9 2.3l6.1-5.4c38-33.2 95.2-31.3 130.9 4.4c37.4 37.4 37.4 98.1 0 135.6L433.1 346.6c-37.4 37.4-98.2 37.4-135.6 0c-35.7-35.7-37.6-92.9-4.4-130.9l4.7-5.4c8.7-10 7.7-25.1-2.3-33.9s-25.1-7.7-33.9 2.3l-4.7 5.4c-49.8 57-46.9 142.9 6.6 196.4c56.2 56.2 147.3 56.2 203.5 0L580.3 267.2zM59.7 244.8C3.5 301 3.5 392.1 59.7 448.2c53.6 53.6 139.5 56.4 196.5 6.5l6.1-5.4c10-8.7 11-23.9 2.3-33.9s23.9-11 33.9-2.3l6.1-5.4c-38 33.2-95.2 31.3-130.9-4.4c-37.4-37.4-37.4-98.1 0-135.6L207 165.4c37.4-37.4 98.1-37.4 135.6 0c35.7 35.7 37.6 92.9 4.4 130.9l-5.4 6.1c-8.7 10-7.7 25.1 2.3 33.9s25.1 7.7 33.9-2.3l5.4-6.1c49.9-57 47-142.9-6.5-196.5c-56.2-56.2-147.3-56.2-203.5 0L59.7 244.8z"></path></svg>
                    <span class="whitespace-nowrap">Share</span> 
                    <span class="text-xs bg-[#4A4C51] px-2 py-0.5 rounded-full absolute -top-2 -right-8">Beta</span>
                </button>
            </template>
            <template #content>
                <div class="flex items-center justify-center rounded text-sm text-white">Copy Url</div>
            </template>
        </BaseHoverTooltip>
        <BaseHoverTooltip v-else class="-ml-3" background-class="black">
            <template #activator>
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="circle-info" class="w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="#A3A4A4" font-size="14" style="margin-left: 8px; cursor: pointer;"><path fill="currentColor" d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
            </template>
            <template #content>
                <div class="w-96 p-3 rounded text-sm text-white">
                    Data is filtered for clarity (e.g., long or special-character queries removed), so some discrepancies may appear.
                </div>
            </template>
        </BaseHoverTooltip>
</div>
</template>
<script setup>
import BaseHoverTooltip from '../../common/BaseHoverTooltip.vue';
import CountryStatusSelector from '../../common/CountryStatusSelector.vue';
import DateRangeDropDown from '../../common/DateRangeDropDown.vue';
 const props = defineProps({
    modelValue:{type:Object , required:true},
 })
 
</script>