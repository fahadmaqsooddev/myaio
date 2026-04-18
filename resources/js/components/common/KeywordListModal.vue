<!-- KeywordListModal.vue -->
<template>
    <Modal
      v-model="showListModal"
      @close="showListModal = false"
      size="3xl"
      :title="'Create Keyword List'"
      footer-style="justify-end"
    >
      <div class="space-y-4">
        <!-- Name + Country -->
        <div class="flex gap-4">
          <input
            v-model="newListName"
            placeholder="List name"
            class="flex w-full bg-white text-gray-900 rounded border border-gray-300 focus:outline-none focus:ring-1 focus:ring-blue-400 px-3 py-2"
          />
          <CountrySelector
            v-model="newListCountry"
            :enabledCountryCode="false"
            :enabledFlags="true"
            class="px-2 py-1"
          />
        </div>
  
        <!-- Keywords input using TargetKeywordsInput -->
        <TargetKeywordsInput
          v-model="newListKeywords"
          placeholder="Type a keyword, press Enter or comma…"
          bg-class="bg-white"
          color="#4c4c4c"
          :max-items="5000"
          @exceeded="onExceeded"
        />
  
        
      </div>
  
      <!-- footer -->
      <template #footer>
        <div class="flex justify-end gap-2 w-full">
          <button class="px-4 py-2 rounded-lg border border-gray-300" @click="showListModal = false">
            Cancel
          </button>
          <button
            class="px-4 py-2 rounded-lg bg-[#2266d1] text-white disabled:opacity-50 flex items-center gap-2"
            :disabled="!canSubmit || props.loading"
            @click="submitList"
          >
            <!-- Loading spinner -->
            <svg v-if="props.loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ props.loading ? 'Creating...' : (isEditing ? "Update List" : "Create List") }}
          </button>
        </div>
      </template>
    </Modal>
  </template>
  
  <script setup>
  import { ref, computed,watch } from 'vue'
import Modal from './Modal.vue'
import CountrySelector from './CountrySelector.vue'
import TargetKeywordsInput from './TargetKeywordsInput.vue'
import countriesJson from '../assets/country.json'
const props = defineProps({
  modelValue: { type: Boolean, default: false },   // for v-model from parent
  record:     { type: Object,  default: null },
  loading:    { type: Boolean, default: false },   // loading state
})
const emit = defineEmits(['update:modelValue', 'create'])

  const showListModal = computed({
    get: () => props.modelValue,
    set: (v) => emit('update:modelValue', v),
    })
    
  const newListName = ref('')
  const newListCountry = ref(null)
  const newListKeywords = ref('')
  
  const isEditing = computed(() => !!props.record)
  watch(
  () => [props.record, props.modelValue],
  () => {
    if (props.modelValue && props.record) {
      const country = countriesJson.find(country => country.iso2 == props.record?.country)
      newListName.value = props.record.name ?? ''
      newListCountry.value =  country ?? null
      newListKeywords.value =  props.record.list ?? ""
    }
    if (props.modelValue && !props.record) {
      newListName.value = ''
      newListCountry.value = null
      newListKeywords.value = ''
    }
  },
  { immediate: true }
)
  const newListKeywordCount = computed(() =>
    newListKeywords.value
      .split(/\r?\n/)
      .map(s => s.trim())
      .filter(Boolean).length
  )
  
  const canSubmit = computed(() =>
    newListName.value.trim().length > 0 && newListKeywordCount.value > 0
  )
  
  const fileInput = ref(null)
  const onFileSelect = (e) => {
    const file = e.target.files?.[0]
    if (!file) return
    const reader = new FileReader()
    reader.onload = () => {
      const text = String(reader.result || '')
      // naive CSV/line import — put one keyword per line
      const lines = text.split(/[\r\n,]+/)
        .map(s => s.trim())
        .filter(Boolean)
  
      const current = newListKeywords.value
        .split(/\r?\n/)
        .map(s => s.trim())
        .filter(Boolean)
  
      const merged = Array.from(new Set([...current, ...lines]))
      newListKeywords.value = merged.join('\n')
    }
    reader.readAsText(file)
  }
  
  const onExceeded = (payload) => {
    console.warn(`Max ${payload.max} keywords allowed; got ${payload.count}`)
  }
  
  // submit handler
  const submitList = () => {
    // Prevent submission if loading
    if (props.loading) {
      return
    }

    const payload = {
      name: newListName.value.trim(),
      country: newListCountry.value,
      list: newListKeywords.value
        .split(/\r?\n/)
        .map(s => s.trim())
        .filter(Boolean).join('\n'),
        keyword:1,
    }
    if (isEditing.value) {
        payload.id = props.record?.id,
        emit('update', payload)
    } else {
        emit('create', payload)
    }
    // Don't close modal here - let parent handle it after success
  }
  </script>

  <style scoped>
  .animate-spin {
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }
  </style>
  