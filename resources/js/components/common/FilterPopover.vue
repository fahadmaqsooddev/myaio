<template>
    <div class="relative inline-block" ref="rootRef">
      <button
        type="button"
        class="relative h-10 pl-3 rounded-md border-1 border-gray-300 text-sm font-medium text-gray-100 focus:outline-none flex items-center gap-1 "
        :class="[!!text ? 'pr-2.5' : 'pr-8',selectorClass]"
        :style="!!text
            ? { backgroundColor: rgba(color, 0.15), borderColor: rgba(color, 0.3) }
            : {}"
        @click="toggle"
      >
        <!-- optional icon prop (raw SVG) -->
        <span
          v-if="icon"
          class=" w-4 h-4 text-gray-500 pointer-events-none"
          v-html="icon"
          aria-hidden="true"
        />
        <!-- title + value -->
        <span>{{ title }}</span>
        <template v-if="!!text">
          <span class="inline-flex items-center gap-1">
            <span :style="{ color }">|</span>
            <span>{{ filterValue }}</span>
            <button
              v-if="clearable"
              class="text-gray-600 hover:text-gray-900"
              @click.stop="clearFilter"
              aria-label="Clear"
              title="Clear"
            >
              <svg viewBox="0 0 384 512" class="w-3 h-3" fill="currentColor" aria-hidden="true">
                <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119Z"/>
              </svg>
            </button>
          </span>
        </template>
  
        <!-- caret -->
        <svg
          v-else
          class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none"
          viewBox="0 0 320 512"
          fill="currentColor"
          aria-hidden="true"
        >
          <path d="M31.3 192l128 128 128-128H31.3z"/>
        </svg>
      </button>
  
      <!-- Panel (slot content) -->
      <div
        v-if="open"
        class="absolute z-20 mt-2 rounded-xl bg-white shadow-xl ring-1 ring-black/5 p-4"
        :class="panelClass"
        :style="{ width: panelWidth }"
        @click.stop
      >
        <slot />
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
  
  const props = defineProps({
    modelValue: { type: Boolean, default: false },
    filterValue: { type: String, default: null },
    title: { type: String, default: 'Page URL' },
    icon:  { type: String, default: null },
    color: { type: String, default: 'rgb(127,78,173)' },
  
    selectorClass: { type: String, default: '' },
    panelClass: { type: String, default: 'w-80' },
    panelWidth: { type: String, default: '20rem' },

    clearable: { type: Boolean, default: true },
  })
  
  const emit = defineEmits(['update:modelValue', 'clear'])
  
  const rootRef = ref(null)
  const text = computed(()=> {
    return props.filterValue
  })
  const open = computed({
    get: () => props.modelValue,
    set: (val) => {
        emit('update:modelValue', val)
    }
    })
  
    function rgba(src, a) {
        if (src.startsWith('rgb(')) return src.replace('rgb', 'rgba').replace(')', `, ${a})`)
        return src
    }

    const clearFilter = ()=>{
        emit('clear')
        close()
    }
  
    function toggle() {
        open.value = !open.value
    }
    function close() {
        open.value = false
    }
  
    function onDocClick(e) {
        const t = e.target
        if (rootRef.value && !rootRef.value.contains(t)) close()
    }
  
    onMounted(() => document.addEventListener('click', onDocClick))
    onBeforeUnmount(() => document.removeEventListener('click', onDocClick))
  
  defineExpose({ toggle, close, open })
  </script>
  