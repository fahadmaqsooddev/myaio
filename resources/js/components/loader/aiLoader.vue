<!-- src/components/common/AioInlineLoader.vue -->
<template>
  <div :class="overlay ? 'absolute inset-0 z-40 grid place-items-center bg-black/20 backdrop-blur-[2px]' : ''">
    <div class="w-full">
      <!-- top row -->
      <div class="flex items-center gap-2 text-[13px] text-slate-200">
        <div class="h-6 w-6 rounded-md grid place-items-center ring-1 ring-white/10 shadow-sm" :style="iconBgStyle">
          <span v-html="icon"></span>
        </div>

        <span class="font-medium text-white">{{ headline }}</span>

        <span class="ml-1 text-slate-400 transition-opacity duration-300" :style="{ opacity: textOpacity }">
          · {{ currentLoadingMessage }}
        </span>

        <!-- dots -->
        <span class="flex ml-1 space-x-1">
          <span class="w-1.5 h-1.5 rounded-full" :style="{ backgroundColor: colors.from }"></span>
          <span class="w-1.5 h-1.5 rounded-full" :style="{ backgroundColor: colors.via }"></span>
          <span class="w-1.5 h-1.5 rounded-full" :style="{ backgroundColor: colors.to }"></span>
        </span>

        <span class="ml-auto text-[12px] text-slate-400" v-if="isDeterminate">{{ clampedProgress }}%</span>
      </div>

      <!-- thin progress bar -->
      <div class="mt-2 h-[6px] w-full rounded-full bg-slate-700 overflow-hidden">
        <!-- determinate -->
        <div
          v-if="isDeterminate"
          class="h-full rounded-full transition-[width] duration-300 ease-out"
          :style="[barStyle, { width: clampedProgress + '%' }]"
        />
        <!-- indeterminate -->
        <div v-else class="relative h-full w-full overflow-hidden rounded-full">
          <div class="absolute inset-0 -translate-x-full w-1/2 shimmer-animate rounded-full" :style="barStyle" />
        </div>
      </div>

      <!-- footer -->
      <div v-if="cancellable || footnote" class="mt-2 flex items-center justify-between text-[12px] text-slate-400">
        <div class="flex items-center gap-1.5">
          <svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          <span>{{ footnote || footerText }}</span>
        </div>
        <button v-if="cancellable" @click="$emit('cancel')"
                class="px-2.5 py-1 rounded-md border border-slate-600 text-slate-200 hover:bg-slate-800 transition">
          Cancel
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, onBeforeUnmount, ref, watch } from "vue";

const props = defineProps({
  overlay: { type: Boolean, default: false },
  icon:{type:String , default:`<svg class="h-3.5 w-3.5 opacity-95 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4M6 20a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
          </svg>`},
  headline: { type: String, default: "Optimizing results" },
  footerText: { type: String, default: "Working…" },
  footnote: { type: String, default: "" },
  messages: {
    type: Array,
    default: () => [
      "Analyzing page data",
      "Evaluating SEO signals",
      "Preparing suggestions",
      "Applying best practices",
      "Almost done",
    ],
  },
  speed: { type: Number, default: 1800 },
  progress: { type: [Number, null], default: null },
  cancellable: { type: Boolean, default: false },
});

// emits
const emit = defineEmits(["complete", "cancel"]);

const currentMessage = ref(0);
const textOpacity = ref(1);
let intervalId = null;

const isDeterminate = computed(() => typeof props.progress === "number");
const clampedProgress = computed(() =>
  !isDeterminate.value ? 0 : Math.min(100, Math.max(0, Math.round(props.progress)))
);
const currentLoadingMessage = computed(() => {
  const list = Array.isArray(props.messages) && props.messages.length ? props.messages : ["Processing…"];
  return list[Math.min(currentMessage.value, list.length - 1)];
});

// 🎨 Use your brand gradient colors (blue → purple → pink)
const colors = {
  from: "#3B82F6", // blue-500
  via:  "#8B5CF6", // purple-500
  to:   "#EC4899", // pink-500
};

const barStyle = computed(() => ({
  background: `linear-gradient(90deg, ${colors.from}, ${colors.via}, ${colors.to})`,
}));
const iconBgStyle = computed(() => ({
  background: `linear-gradient(135deg, ${colors.from}E6, ${colors.via}E6, ${colors.to}E6)`,
}));

function startRotation() {
  if (isDeterminate.value) return;
  stopRotation();
  intervalId = setInterval(() => {
    textOpacity.value = 0;
    setTimeout(() => {
      currentMessage.value = (currentMessage.value + 1) % props.messages.length;
      textOpacity.value = 1;
    }, 200);
  }, Math.max(900, props.speed));
}
function stopRotation() { if (intervalId) { clearInterval(intervalId); intervalId = null; } }

watch(() => props.progress, (v) => { if (typeof v === "number" && v >= 100) setTimeout(() => emit("complete"), 120); });
watch(isDeterminate, (det) => (det ? stopRotation() : startRotation()), { immediate: true });

onMounted(() => startRotation());
onBeforeUnmount(() => stopRotation());
</script>

<style scoped>
@keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
.shimmer-animate { animation: shimmer 1.4s linear infinite; }
</style>
