<!-- components/CitationLoader.vue -->
<template>
    <div class="w-full rounded-xl bg-[#151E3C] text-whit px-4 py-3 md:px-5 md:py-4" role="status" aria-live="polite">
        <div class="flex flex-col items-start gap-2">
            <!-- clock icon -->
            <svg class="w-4 h-4 text-[#4AA8FF]" viewBox="0 0 24 24" fill="none">
                <path d="M12 8v5l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" opacity=".6" />
            </svg>
            <p class="text-sm text-white/90">
                {{ message || 'Your Citations will be live in 7–10 days.' }}
            </p>
        </div>

        <div class="h-3 rounded-full bg-[#1F2A4A] overflow-hidden relative">
            <div v-if="isDeterminate"
                class="h-full rounded-full bg-[linear-gradient(90deg,#FF177A_0%,#C13FE3_50%,#4AA8FF_100%)]"
                :style="{ width }" />
            <div v-else
                class="h-full rounded-full bg-[linear-gradient(90deg,#FF177A_0%,#C13FE3_50%,#4AA8FF_100%)] indeterminate-bar" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    progress: { type: Number, default: undefined },
    message: { type: String, default: '' }
})

const isDeterminate = computed(() => typeof props.progress === 'number' && !Number.isNaN(props.progress))
const width = computed(() => `${Math.max(0, Math.min(100, props.progress ?? 0))}%`)

</script>

<style scoped>
.animate-progress {
    animation: progressPulse 2.2s ease-in-out infinite;
}

.indeterminate-bar{
  position: absolute;
  inset: 0 auto 0 auto; 
  width: 30%;
  left: -30%;            
  animation: sweepAcross 3.8s linear infinite;
  will-change: left;
}


@keyframes sweepAcross{
  from { left: -30%; }   
  to   { left: 100%; }   
}
</style>
