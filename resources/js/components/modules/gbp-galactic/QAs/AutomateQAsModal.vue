<!-- AutomateQAsModal.vue -->
<template>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div 
        class="bg-white rounded-lg w-full max-w-3xl mx-auto transform transition-all duration-300 scale-100 max-h-[90vh] overflow-y-auto"
        @click.stop
      >
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <div>
            <h2 class="text-xl font-semibold text-gray-900">Automate GBP Q&As</h2>
            <p class="text-sm text-gray-600 mt-1">MY AIO crafts and publishes compelling, SEO-driven questions and answers directly to your Google Business Profile. Each Q&A is designed to engage your audience, boost search visibility, and provide valuable insights to potential customers.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
  
        <!-- Modal Content -->
        <div class="p-6 space-y-6">
          <!-- Q&A Frequency -->
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mt-1">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-3">Q&A frequency</label>
              
              <div class="space-y-3">
                <label class="flex items-start gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.frequency" 
                    value="optimized"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 mt-0.5"
                  />
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">MY AIO Optimized frequency</div>
                    <div class="text-sm text-gray-600 mt-1">MY AIO automatically adjusts the frequency based on a weekly analysis of over 2,000 similar businesses, helping you rank higher, faster.</div>
                  </div>
                </label>
                
                <label class="flex items-start gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.frequency" 
                    value="custom"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 mt-0.5"
                  />
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">Set a custom frequency</div>
                  </div>
                </label>
              </div>
            </div>
          </div>
  
          <!-- Start Date -->
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mt-1">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15M13 16h-1.586a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 008 13H7m7 3v4a1 1 0 01-1 1H9a1 1 0 01-1-1v-4m3-6V7a1 1 0 011-1h2a1 1 0 011 1v3"/>
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-3">Start date</label>
              
              <div class="space-y-3">
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.startDate" 
                    value="today"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="font-medium text-gray-900">Start posting today</div>
                </label>
                
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.startDate" 
                    value="future"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="font-medium text-gray-900">Choose a future date</div>
                </label>
              </div>
            </div>
          </div>
  
          <!-- AI Writing Tips -->
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mt-1">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-2">AI writing tips (optional)</label>
              <textarea 
                v-model="formData.writingTips"
                placeholder="Share any specific writing tips or preferences for the AI to craft your Google Business Profile Q&As"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                rows="4"
              ></textarea>
            </div>
          </div>
  
          <!-- Approval -->
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mt-1">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-3">Approval</label>
              
              <div class="space-y-3">
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.approval" 
                    value="automatic"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="font-medium text-gray-900">Post automatically (no approval required)</div>
                </label>
                
                <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                  <input 
                    type="radio" 
                    v-model="formData.approval" 
                    value="manual"
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="font-medium text-gray-900">Approve before posting</div>
                </label>
              </div>
            </div>
          </div>
        </div>
  
        <!-- Modal Footer -->
        <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200">
          <button 
            @click="$emit('close')"
            class="px-4 py-2 text-gray-700 hover:text-gray-900 transition-colors"
          >
            Cancel
          </button>
          <button 
            @click="handleUpdate"
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium"
          >
            Update settings
          </button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, reactive } from 'vue'
  
  const emit = defineEmits(['close', 'update'])
  
  // Form data
  const formData = reactive({
    frequency: 'optimized',
    startDate: 'today',
    writingTips: '',
    approval: 'automatic'
  })
  
  function handleUpdate() {
    const settings = {
      ...formData
    }
    emit('update', settings)
  }
  </script>