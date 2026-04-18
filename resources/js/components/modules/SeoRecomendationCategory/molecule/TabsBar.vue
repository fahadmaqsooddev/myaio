<template>
    <div class="relative w-full overflow-x-auto scrollbar-hide" ref="wrapRef">
      <div
        class="flex items-center gap-2 text-[15px] font-medium mb-0 min-w-max"
        ref="tabsContainer"
      >
        <button
          v-for="(tab, idx) in tabs"
          :key="tab.key"
          :ref="(el:any) => (tabRefs[idx] = el)"
          :disabled="isLoading"
          @click="onClick(tab.key)"
          :class="[
            'mx-2 rounded-xl flex items-center gap-1 transition whitespace-nowrap bg-surface-inner text-[#EAEAEA] py-2 px-3',
            modelValue === tab.key
              ? 'text-surface-inner !bg-[#EAEAEA]'
              : '',
            isLoading ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''
          ]"
        >
          <!-- <font-awesome-icon
            v-if="icons?.[tab.key]"
            :icon="icons[tab.key]"
            class="text-base"
          /> -->
          {{ tab.label }}
        </button>
      </div>
    </div>
  </template>
  
  <script setup lang="ts">
  import { computed, nextTick, onMounted, reactive, ref, watch } from "vue";
  
  interface Tab { key: string; label: string }
  
  const props = defineProps<{
    tabs: Tab[];
    modelValue: string;
    isLoading?: boolean;
    icons?: Record<string, any>;
  }>();
  const emit = defineEmits(["update:modelValue"]);
  
  const tabRefs = ref<HTMLElement[]>([]);
  const tabsContainer = ref<HTMLElement | null>(null);
  const wrapRef = ref<HTMLElement | null>(null);
  
  const activeIdx = computed(() => props.tabs.findIndex(t => t.key === props.modelValue));
  const underline = reactive({ left: 0, width: 0 });
  
  function syncUnderline() {
    nextTick(() => {
      const el = tabRefs.value[activeIdx.value];
      const container = tabsContainer.value;
      const wrap = wrapRef.value;
      if (!el || !container || !wrap) return;
      const containerRect = container.getBoundingClientRect();
      const tabRect = el.getBoundingClientRect();
      underline.left = tabRect.left - containerRect.left + wrap.scrollLeft;
      underline.width = tabRect.width;
      // ensure visibility
      const overflowLeft = underline.left < wrap.scrollLeft;
      const overflowRight = underline.left + underline.width > wrap.scrollLeft + wrap.clientWidth;
      if (overflowLeft) wrap.scrollTo({ left: underline.left, behavior: "smooth" });
      if (overflowRight) wrap.scrollTo({ left: underline.left - 24, behavior: "smooth" });
    });
  }
  
  function onClick(key: string) {
    if (props.isLoading) return;
    emit("update:modelValue", key);
  }
  
  onMounted(syncUnderline);
  watch(() => [props.modelValue, tabRefs.value.length], syncUnderline, { immediate: true });
  
  </script>
  
  <style>
  .scrollbar-hide::-webkit-scrollbar { display: none; }
  .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
  