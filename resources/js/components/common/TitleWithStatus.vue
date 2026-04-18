<template>
    <div class="flex items-center justify-start gap-3">
        <h1 class="text-[26px] text-white font-[600] p-0 m-0">{{ props.title }}</h1>
        <!-- Verified or Warning Tooltip -->
        <!-- <BaseHoverTooltip v-if="props.isVerified">
            <template #activator>
            <svg width="28" height="28" viewBox="0 0 18 18" fill="none">
                <path d="M9 1.2L16.2 4.3V9.5C16.2 14.05 9 16.3 9 16.3C9 16.3 1.8 14.05 1.8 9.5V4.3L9 1.2Z" fill="#2979FF"/>
                <path d="M6.6 8.2L8.3 10L11.4 6.9" stroke="white" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            </template>
            <template #content>Verified</template>
        </BaseHoverTooltip>

        <BaseHoverTooltip v-else>
            <template #activator>
            <svg width="28" height="28" viewBox="0 0 18 18" fill="none">
                <polygon points="9,2.2 16,15.3 2,15.3" fill="#FDBA3B"/>
                <rect x="8.4" y="7.1" width="1.2" height="3.6" rx="0.6" fill="white"/>
                <rect x="8.4" y="12.2" width="1.2" height="1.2" rx="0.6" fill="white"/>
            </svg>
            </template>
            <template #content>
            <div class="w-[350px]">
                This business is not verified. You may experience issues with GBP Optimizations and Posting.
            </div>
            </template>
        </BaseHoverTooltip> -->

        <!-- <div class="relative">
            <button class="text-gray-400 hover:text-white" @click="toggleDropdown">
                <svg width="16" height="16" viewBox="0 0 12 12" fill="none">
                <path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <transition name="dropdown"  @enter="onEnter" @after-enter="onAfterEnter" @leave="onLeave">
                <div v-if="showDropdown" ref="dropdownPanel" 
                class="absolute top-8 left-0 -translate-x-1/2 z-50 transition-all duration-300 ease-linear">
                    <div
                        class="bg-white rounded-lg shadow-xl border border-gray-200 min-w-80 overflow-hidden p-4"
                    >
                        <slot></slot>
                    </div>
                </div>
            </transition>
        </div> -->
    </div>
  </template>
  
<script setup>
import { ref } from 'vue';
import BaseHoverTooltip from './BaseHoverTooltip.vue';
 const props =defineProps({
    title: { type: String, required: true },
    isVerified: { type: Boolean, default: false }
  });
  const showDropdown = ref(false)

  const dropdownPanel = ref(null)
    function onEnter(el) {
    el.style.height = '0px'
    nextTick(() => {
        const scrollHeight = el.scrollHeight
        el.style.transition = 'height 0.15s cubic-bezier(0.4,0,0.2,1)'
        el.style.height = scrollHeight + 'px'
    })
    }

    function onAfterEnter(el) {
        el.style.height = 'auto'
    }

    function onLeave(el) {
        el.style.transition = 'height 0.15s cubic-bezier(0.4,0,0.2,1)'
        el.style.height = el.scrollHeight + 'px'
        void el.offsetWidth // force reflow
        el.style.height = '0px'
    }

    function toggleDropdown() {
        showDropdown.value = !showDropdown.value;
        if (showDropdown.value) {
            searchQuery.value = "";
            showResults.value = false;
        }
    }
    function closeDropdown() {
        showDropdown.value = false;
        searchQuery.value = "";
        showResults.value = false;
    }
</script>

<style scoped>
.transition-all {
    transition: all 0.5s ease;
} 
</style>