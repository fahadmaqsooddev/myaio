<template>
    <div
      :class="props.containerClass"
      :style="props.containerStyle"
    >
      <button
        v-for="currentTab in props.tabs"
        :key="currentTab.key"
        @click="switchTab(currentTab.key)"
        :class="[
          props.buttonClass,
          props.activeTab === currentTab.key ? props.activeClass : props.inactiveClass
        ]"
        :style="[
          props.buttonStyle,
          props.activeTab === currentTab.key ? props.activeStyle : props.inactiveStyle
        ]"
      >
        <span>{{ currentTab.name }}</span>
        <span :class="[props.valueClass,'text-2xl font-semibold']" v-if="props.showValues" :style="props.valueStyle">{{ currentTab.value }}</span>
      </button>
    </div>
  </template>
  
  <script setup>
  const props = defineProps({
    tabs: { type: Array, required: true },

    activeTab: { type: String, required: true },
  
    showValues:{type: Boolean , default:false},
    // container (div)
    containerClass: { type: [String, Array, Object], default: 'flex border-b border-[rgb(78,81,86)]' },
    containerStyle: { type: [String, Object], default: '' },
  
    // buttons (base)
    buttonClass: { type: [String, Array, Object], default: 'py-2 px-4 text-lg text-gray-500 font-extrabold border-b-4' },
    buttonStyle: { type: [String, Object], default: '' },
  
    // selected vs. not selected
    activeClass:   { type: [String, Array, Object], default: 'border-purple-600 text-white' },
    inactiveClass: { type: [String, Array, Object], default: 'border-transparent' },
    activeStyle:   { type: [String, Object], default: '' },
    inactiveStyle: { type: [String, Object], default: '' },

    valueClass:{ type: [String, Array, Object], default: 'text-2xl font-semibold' },
    valueStyle:{ type: [String, Object], default: '' }
  })
  
  const emit = defineEmits(['update:activeTab'])
  const switchTab = (tab) => emit('update:activeTab', tab)
  </script>
  