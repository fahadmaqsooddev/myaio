<template>
    <div class="relative h-full">
      <button
        @click="toggle"
        :class="[
          'border border-[rgb(227,227,227)] rounded-lg px-3 py-2 bg-white flex whitespace-nowrap items-center h-full',
          !!condition && '!border-blue-400/50 !bg-blue-200/50'
        ]"
        type="button"
      >
        {{ draft.label }}
        <span v-if="!!condition" class="ml-1">{{condition}}</span>
        <svg v-if="!condition" class="ml-2 w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
        <svg
          v-else
          @click.stop="clearCondition"
          class="ml-2 w-4 h-4 cursor-pointer hover:text-red-500 transition"
          fill="none"
          viewBox="0 0 20 20"
        >
          <path d="M6 6l8 8M14 6l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </button>
      <!-- Advanced Dropdown Popover -->
      <div
        v-if="draft.isOpen"
        class="absolute left-0 top-[110%] z-20 bg-white shadow-lg rounded-xl px-7 py-6 border"
      >
        <form @submit.prevent="apply">
          <div class="flex flex-col gap-3 mb-4">
            <div class="flex">
              <input type="radio" :id="`between-${draft.id}`" value="between" v-model="draft.option" class="mr-2"/>
              <label :for="`between-${draft.id}`" class="mr-2">between</label>
            </div>
            <div v-if="draft.option =='between'" class="flex items-center">
              <input
                type="number"
                v-model="draft.from"
                class="border rounded px-2 py-1 mx-1 flex flex-1 w-20"
                :disabled="draft.option !== 'between'"
              />
              <span class="mx-1">and</span>
              <input
                type="number"
                v-model="draft.to"
                class="border rounded px-2 py-1 mx-1 flex flex-1  w-20"
                :disabled="draft.option !== 'between'"
              />
            </div>
          </div>
          <div class="flex flex-col gap-3 mb-2">
            <div class="flex">
              <input type="radio" :id="`greater-${draft.id}`" value="greater" v-model="draft.option" class="mr-2"/>
              <label :for="`greater-${draft.id}`" class="mr-2">greater than</label>
            </div>
            <div v-if="draft.option =='greater'">
              <input
                type="number"
                v-model="draft.greaterThan"
                class="border rounded px-2 py-1 w-52 ml-1"
                :disabled="draft.option !== 'greater'"
              />
            </div>
          </div>
          <div class="flex flex-col gap-3 mb-6">
            <div class="flex">
              <input type="radio" :id="`less-${draft.id}`" value="less" v-model="draft.option" class="mr-2"/>
              <label :for="`less-${draft.id}`" class="mr-2">less than</label>
            </div>
              <div v-if="draft.option =='less'">
                <input
                  type="number"
                  v-model="draft.lessThan"
                  class="border rounded px-2 py-1 w-52 ml-1"
                  :disabled="draft.option !== 'less'"
                />
              </div>
          </div>
          <div class="flex justify-around items-center">
            <button
              type="button"
              class="text-gray-600 hover:text-blue-600 font-semibold"
              @click="condition ? clearCondition() : close()"
            >
              {{ condition ? 'Remove' : 'Cancel' }}
            </button>
            <button type="submit" 
            :class="['bg-purple-900/40 text-white rounded px-3 py-2 font-medium transition',
            !isEnable ? 'cursor-not-allowed ': 'cursor-pointer',
            isEnable && 'bg-purple-900/80 hover:bg-purple-950/80'
            ]" 
            :disabled="!isEnable"
            >
              Apply Filter
            </button>
          </div>
        </form>
      </div>
    </div>
  </template>
  
<script setup>
import { reactive, watch, computed, onMounted, onBeforeUnmount } from 'vue'
const props = defineProps({ modelValue: Object })
const emit = defineEmits(['update:modelValue', 'toggleOpen'])

// Local copy for editing
const draft = reactive({
  id: "",
  label: "",
  option: "between",
  from: "",
  to: "",
  greaterThan: "",
  lessThan: "",
  isOpen: false
})

watch(() => props.modelValue, (val) => {
    if (val) Object.assign(draft ,val)
  }, { immediate: true })

// Change option resets numbers
watch(() => draft.option, () => {
  draft.from = "";
  draft.to = "";
  draft.greaterThan = "";
  draft.lessThan = "";
})

const isEnable = computed(() => {
  if (draft.option === "between") return !!(draft.from && draft.to && draft.from > 0 && draft.to > 0 && draft.to > draft.from)
  if (draft.option === "greater") return !!(draft.greaterThan && draft.greaterThan > 0)
  if (draft.option === "less") return !!(draft.lessThan && draft.lessThan > 0)
  return false
})

const condition = computed(() => {
  const draft = props.modelValue
  if (draft.option === "between" && draft.from && draft.to && draft.from > 0 && draft.to > 0 && draft.to > draft.from)
    return `${draft.from} - ${draft.to}`
  if (draft.option === "greater" && draft.greaterThan && draft.greaterThan > 0)
    return `> ${draft.greaterThan}`
  if (draft.option === "less" && draft.lessThan && draft.lessThan > 0)
    return `< ${draft.lessThan}`
  return ""
})

// Mutate parent object in-place on apply
function apply() {
  emit('update:modelValue', {...draft , isOpen:false})
}
function clearCondition() {
  emit('update:modelValue', {
    ...draft , 
    from: "",
    to: "",
    greaterThan: "",
    lessThan: "",
    option: "between",
    isOpen: false})
}
function close() {
  emit('update:modelValue', {...props.modelValue , isOpen:false})
}
const toggle = () => {
  emit("toggleOpen", draft.id)
}

// Close popover on outside click
function handleClickOutside(e) {
  if (draft.isOpen && !e.target.closest('.relative')) close()
}
onMounted(() => window.addEventListener('mousedown', handleClickOutside))
onBeforeUnmount(() => window.removeEventListener('mousedown', handleClickOutside))
</script>