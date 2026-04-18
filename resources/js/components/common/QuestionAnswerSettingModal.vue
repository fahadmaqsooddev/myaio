<template>
    <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="3xl" :closable="true">
      <template #header>
        <div class="pt-6 px-1 pb-2">
          <div class="text-2xl font-bold text-gray-900 mb-1">Automate GBP Q&As</div>
          <div class="text-sm text-gray-600 font-normal">
            MY AIO crafts and publishes compelling, SEO-driven questions and answers directly to your Google Business Profile. Each Q&A is designed to engage your audience, boost search visibility, and provide valuable insights to potential customers.
          </div>
        </div>
      </template>
      <form class="px-1 pb-0 pt-2 flex flex-col gap-6">
        <!-- Q&A Frequency -->
        <div class="flex gap-8 items-start">
          <div class="min-w-[140px] flex items-center">
            <font-awesome-icon :icon="['fas', 'sync-alt']" class="text-blue-600 text-sm mt-1" />
            <span class="block text-sm font-semibold text-gray-700 ml-2">Q&A frequency</span>
          </div>
          <div class="flex-1 flex flex-col w-full">
            <div class="option-group-wrapper">
              <label :class="[
                'custom-radio-label', 'w-full',
                frequency === 'optimized' ? 'checked' : '',
                'rounded-xl  rounded-bl-0 rounded-br-0 cursor-pointer flex items-center transition',
                frequency !== 'optimized' ? 'border-0 border-gray-200 bg-white' : '',
                frequency === 'custom' ? 'border-b-0' : ''
              ]">
                <span class="relative flex items-center mr-3">
                  <input type="radio" value="optimized" v-model="frequency" class="sr-only" />
                  <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', frequency === 'optimized' ? 'border-blue-600' : 'border-gray-300']">
                    <span v-if="frequency === 'optimized'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                  </span>
                </span>
                <span class="flex flex-col">
                  <span class="font-semibold text-gray-900 text-xs">MY AIO Optimized frequency</span>
                  <span class="text-xs text-gray-500 mt-1">MY AIO automatically adjusts the frequency based on a weekly analysis of over 2,000 similar businesses, helping you rank higher, faster.</span>
                </span>
              </label>
              <label :class="[
                'custom-radio-label', 'w-full',
                frequency === 'custom' ? 'checked' : '',
                'rounded-xl  rounded-tl-0 rounded-tr-0 cursor-pointer flex items-center transition',
                frequency !== 'custom' ? 'border-0 border-gray-200 bg-white' : '',
                frequency === 'optimized' ? 'border-t-0 rounded-tl-0 rounded-tr-0' : ''
              ]">
                <div class="w-full flex flex-col">
                    <div class="flex">
                        <span class="relative flex items-center mr-3">
                          <input type="radio" value="custom" v-model="frequency" class="sr-only" />
                          <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', frequency === 'custom' ? 'border-blue-600' : 'border-gray-300']">
                            <span v-if="frequency === 'custom'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                          </span>
                        </span>
                        <span class="font-semibold text-gray-900 text-xs">Set a custom frequency</span>
                    </div>
                    
                    <div v-if="frequency === 'custom'" class="w-full flex flex-col mt-4 bg-blue-50 rounded-xl p-4">
                      <!-- Histogram (simple SVG bars for demo) -->
                      <svg width="100%" height="40"  class="mb-4">
                        <g>
                          <rect v-for="(h, i) in histogramData" :key="i"
                                :x="i*24" :y="40-h" width="5" :height="h"
                                fill="#93c5fd" rx="2"/>
                        </g>
                      </svg>
                      <!-- Custom Slider -->
                      <div class="relative flex flex-col items-center">
                        <input
                          type="range"
                          min="1"
                          max="10"
                          v-model="customFrequencyValue"
                          class="w-full accent-blue-600"
                          style="height: 8px;"
                        />
                        <!-- Numeric labels -->
                        <div class="flex justify-between w-full mt-2 text-xs text-gray-500">
                          <span v-for="n in 10" :key="n" :class="{'text-blue-600 font-bold': customFrequencyValue == n}">
                            {{ n }}
                          </span>
                        </div>
                      </div>
                    </div>
                </div>
              </label>
            </div>
          </div>
        </div>
        <!-- Start Date -->
        <div class="flex gap-8 items-start">
          <div class="min-w-[140px] flex items-center">
            <font-awesome-icon :icon="['fas', 'play']" class="text-blue-600 text-sm mt-1" />
            <span class="block text-sm font-semibold text-gray-700 ml-2">Start date</span>
          </div>
          <div class="flex-1 flex flex-col w-full">
            <div class="option-group-wrapper">
              <label :class="[
                'custom-radio-label', 'w-full',
                startDateType === 'today' ? 'checked' : '',
                'rounded-xl rounded-bl-0 rounded-br-0 cursor-pointer flex items-center transition',
                startDateType !== 'today' ? 'border-0 border-gray-200 bg-white' : '',
                startDateType === 'future' ? 'border-b-0' : ''
              ]">
                <span class="relative flex items-center mr-3">
                  <input type="radio" value="today" v-model="startDateType" class="sr-only" />
                  <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', startDateType === 'today' ? 'border-blue-600' : 'border-gray-300']">
                    <span v-if="startDateType === 'today'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                  </span>
                </span>
                <span class="font-medium text-gray-900 text-xs">Start posting today</span>
              </label>
              <label :class="[
                'custom-radio-label', 'w-full',
                startDateType === 'future' ? 'checked' : '',
                'rounded-xl rounded-tl-0 rounded-tr-0 cursor-pointer flex items-center transition',
                startDateType !== 'future' ? 'border-0 border-gray-200 bg-white' : '',
                startDateType === 'today' ? 'border-t-0 rounded-tl-0 rounded-tr-0' : ''
              ]">
                <span class="relative flex items-center mr-3">
                  <input type="radio" value="future" v-model="startDateType" class="sr-only" />
                  <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', startDateType === 'future' ? 'border-blue-600' : 'border-gray-300']">
                    <span v-if="startDateType === 'future'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                  </span>
                </span>
                <span class="font-medium text-gray-900 mr-4 text-xs">Choose a future date</span>
                <div v-if="startDateType === 'future'" class="relative">
                    <input
                      type="date"
                      v-model="futureDate"
                      ref="dateInputRef"
                      class="rounded-lg border border-gray-300 px-4 py-2 text-sm w-44 focus:outline-none focus:border-blue-500 cursor-pointer bg-white pr-10"
                      style="appearance: none;"
                    />
                    <font-awesome-icon :icon="['far', 'calendar']" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                </div>
              </label>
            </div>
          </div>
        </div>
        <!-- AI Writing Tips -->
        <div class="flex gap-8 items-start">
          <div class="min-w-[140px] flex flex-col items-start">
            <font-awesome-icon :icon="['fas', 'feather-alt']" class="text-blue-600 text-sm" />
            <span class="block text-sm font-semibold text-gray-700 mt-2">AI writing tips <span class="text-xs text-gray-400 font-normal">(optional)</span></span>
          </div>
          <div class="flex-1 flex flex-col w-full">
            <textarea
              v-model="writingTips"
              placeholder="Share any specific writing tips or preferences for the AI to craft your Google Business Profile Q&As"
              class="w-full bg-gray-50 border border-gray-200 px-4 py-3 text-sm text-gray-400 resize-none focus:outline-none focus:border-blue-500 rounded-xl"
              rows="3"
            ></textarea>
          </div>
        </div>
        <!-- Approval -->
        <div class="flex gap-8 items-start">
          <div class="min-w-[140px] flex items-center">
            <font-awesome-icon :icon="['fas', 'fa-square-check']" class="text-blue-600 text-sm mt-1" />
            <label for="approval-check" class="block text-sm font-semibold text-gray-700 cursor-pointer ml-2">Approval</label>
          </div>
          <div class="flex-1 flex flex-col w-full">
            <div class="option-group-wrapper">
              <label :class="[
                'custom-radio-label', 'w-full',
                approvalType === 'auto' ? 'checked' : '',
                'rounded-xl rounded-bl-0 rounded-br-0 cursor-pointer flex items-center transition',
                approvalType !== 'auto' ? 'border-0 border-gray-200 bg-white' : '',
                approvalType === 'manual' ? 'border-b-0' : '',
                !approvalEnabled && 'opacity-50 pointer-events-none'
              ]">
                <span class="relative flex items-center mr-3">
                  <input type="radio" value="auto" v-model="approvalType" :disabled="!approvalEnabled" class="sr-only" />
                  <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', approvalType === 'auto' ? 'border-blue-600' : 'border-gray-300']">
                    <span v-if="approvalType === 'auto'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                  </span>
                </span>
                <span class="font-medium text-gray-900 text-xs">Post automatically (no approval required)</span>
              </label>
              <label :class="[
                'custom-radio-label', 'w-full',
                approvalType === 'manual' ? 'checked' : '',
                'rounded-xl rounded-tl-0 rounded-tr-0 cursor-pointer flex items-center transition',
                approvalType !== 'manual' ? 'border-0 border-gray-200 bg-white' : '',
                approvalType === 'auto' ? 'border-t-0 rounded-tl-0 rounded-tr-0' : '',
                !approvalEnabled && 'opacity-50 pointer-events-none'
              ]">
                <span class="relative flex items-center mr-3">
                  <input type="radio" value="manual" v-model="approvalType" :disabled="!approvalEnabled" class="sr-only" />
                  <span :class="['w-5 h-5 rounded-full border flex items-center justify-center', approvalType === 'manual' ? 'border-blue-600' : 'border-gray-300']">
                    <span v-if="approvalType === 'manual'" class="w-3 h-3 bg-blue-600 rounded-full"></span>
                  </span>
                </span>
                <span class="font-medium text-gray-900 text-xs">Approve before posting</span>
              </label>
            </div>
          </div>
        </div>
      </form>
      <template #footer>
        <div class="flex justify-end gap-3 items-center w-full  px-8">
          <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
          <button @click="updateSettings" class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition">Update settings</button>
        </div>
      </template>
    </Modal>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue'
  import Modal from './Modal.vue'
  
  const props = defineProps({
    modelValue: Boolean,
  })
  const emit = defineEmits(['update:modelValue', 'update-settings'])
  
  const frequency = ref('optimized')
  const startDateType = ref('today')
  const today = new Date().toISOString().slice(0, 10)
  const futureDate = ref(today)
  const writingTips = ref('')
  const approvalEnabled = ref(true)
  const approvalType = ref('auto')
  const customFrequencyValue = ref(2)
  const histogramData = [10, 20, 35, 40, 30, 25, 20, 15, 10, 8]

  const dateInputRef = ref(null)
  const formattedDate = computed(() => {
    if (!futureDate.value) return ''
    const d = new Date(futureDate.value)
    if (isNaN(d)) return ''
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  })
  
  function emitClose() {
    emit('update:modelValue', false)
  }
  function updateSettings() {
    emit('update-settings', {
      frequency: frequency.value,
      startDate: startDateType.value === 'today' ? new Date().toISOString().slice(0, 10) : futureDate.value,
      writingTips: writingTips.value,
      approval: approvalEnabled.value ? approvalType.value : null,
    })
    emitClose()
  }
  </script>
  
  <style scoped>
  input[type="radio"]:checked + span,
  input[type="checkbox"]:checked + span {
    color: #2563eb;
  }
  .custom-radio-label {
    width: 100%;
    border-radius: 10px;
    padding: 11px 13px;
  }
  .custom-radio-label.checked {
    background-color: rgba(45, 108, 202, 0.08);
    border: 1px solid rgb(45, 108, 202);
  }
  .option-group-wrapper {
    border-radius: 10px;
    background: #fff;
    border: 1px solid #d8d8d8;
  }

  </style>
  