<template>
    <button
      :class="[
        'flex items-center rounded-full p-0 transition-colors duration-300 relative',
        checked ? checkColor : unCheckColor
      ]"
      @click="toggle"
      type="button"
      :style="{
        width: width + 'px',
        height: height + 'px',
      }"
    >
      <span
        class="bg-white rounded-full shadow flex items-center justify-center transition-all duration-300 absolute"
        :style="thumbStyle"
      >
        <span v-if="checked && checkIcon" v-html="checkIcon" :style="iconStyle"></span>
        <span v-if="!checked && unCheckIcon" v-html="unCheckIcon" :style="iconStyle"></span>
      </span>
    </button>
  </template>
  
  <script setup>
  import { ref, watch, computed, defineProps, defineEmits } from 'vue'
  const props = defineProps({
    modelValue: { type: Boolean, default: false },
    checkColor: { type: String, default: "bg-green-500" },
    unCheckColor: { type: String, default: "bg-red-500" },
    checkIcon: { type: String, default: '' },
    unCheckIcon: { type: String, default: '' },
    size: { type: Number, default: 48 }, // Only one size prop!
  })
  
  const emit = defineEmits(['update:modelValue'])
  const toggle = () => {
    checked.value = !checked.value
    emit('update:modelValue', checked.value)
  }
  const checked = ref(props.modelValue)
  watch(() => props.modelValue, v => checked.value = v)
  
  // Dynamic calculated sizes
  const height = computed(() => props.size)
  const width = computed(() => Math.round(props.size * 1.66))
  const thumbDiameter = computed(() => Math.round(props.size * 0.8))
  const thumbPadding = computed(() => Math.round((height.value - thumbDiameter.value) / 2))
  const iconSize = computed(() => Math.round(thumbDiameter.value * 0.6))
  
  const thumbStyle = computed(() => ({
    width: thumbDiameter.value + 'px',
    height: thumbDiameter.value + 'px',
    top: thumbPadding.value + 'px',
    left: checked.value
      ? (width.value - thumbDiameter.value - thumbPadding.value) + 'px'
      : thumbPadding.value + 'px',
    transition: 'left 0.3s, right 0.3s',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
  }))
  
  const iconStyle = computed(() => ({
    width: iconSize.value + 'px',
    height: iconSize.value + 'px',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
  }))
  </script>
  