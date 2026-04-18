<template>
  <div class="relative" ref="dropdownContainer">
    <!-- Trigger -->
    <div @click.stop="toggleDropdown" ref="trigger">
      <slot name="trigger">
        <button
          type="button"
          class="px-3 py-2 border rounded bg-white"
        >Open Dropdown</button>
      </slot>
    </div>
    <!-- Dropdown Content -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-1"
    >
      <div
        v-if="isOpen"
        class="absolute z-50 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg p-4"
        style="min-width: 220px;"
        @click.stop
        ref="dropdown"
      >
        <slot name="content" :close="closeDropdown" />
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'

const isOpen = ref(false)
const dropdownContainer = ref(null)

function toggleDropdown() {
  isOpen.value = !isOpen.value
}
function closeDropdown() {
  isOpen.value = false
}

function handleClickOutside(event) {
  if (
    isOpen.value &&
    dropdownContainer.value &&
    !dropdownContainer.value.contains(event.target)
  ) {
    closeDropdown()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})

defineExpose({ closeDropdown })
</script> 