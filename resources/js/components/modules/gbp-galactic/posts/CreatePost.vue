<!-- CreatePostModal.vue -->
<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div @click.stop
      class="bg-[#131327] rounded-lg w-full mx-auto transform transition-all duration-300 scale-100 max-h-[90vh] overflow-y-auto"
      :class="currentStep === 2 ? 'max-w-7xl' : 'max-w-5xl'">
      <!-- =======================
           STEP 1: Generate GBP Post(s)
           ======================= -->
      <template v-if="currentStep === 1">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-700">
          <div>
            <p class="text-[12px] text-[#B0B0B0] mb-1">Step 1 of 2</p>
            <h2 class="text-xl font-semibold text-white">Generate GBP Post</h2>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4">
          <!-- Business -->
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 119.899-9.899l4.243 4.244a1.998 1.998 0 010 2.827z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-[14px] font-medium text-white mb-2">Business</label>
              <div class="py-2 text-[#B0B0B0]">
                {{ firstBusiness?.title || userStore.user.business_name }} </div>
            </div>
          </div>

          <!-- Quantity + Type -->
          <div class="flex gap-4">
            <!-- <div class="flex items-start gap-3 flex-1"> -->
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
              </svg>
            </div>
            <!-- <div class="flex-1">
                <label class="block text-[12px] font-medium text-[#b0b0b0] mb-2">Quantity</label>
                <input v-model.number="formData.quantity" type="number" min="1" max="10" :class="['w-full px-3 py-2 border rounded-md',
                  validationErrors.quantity ? 'border-red-500' : 'border-gray-700']" />
                <p v-if="validationErrors.quantity" class="mt-1 text-[12px] text-red-600">{{ validationErrors.quantity }}
                </p>
              </div> -->
            <!-- </div> -->

            <!-- Intent -->
            <div class="flex-1 items-start gap-3">

              <div class="flex-1">
                <label class="block text-[12px] font-medium text-white mb-2">Intent</label>
                <select v-model="formData.intent" :class="[
                  'w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-[#17172B] text-white',
                ]">

                  <option value="">Select Intent</option>
                  <option value="Marketing/Promotional">Marketing/Promotional</option>
                  <option value="FAQ/Informational">Informational</option>
                  <option value="Educational">Educational</option>
                  <option value="Announcement">Announcement</option>
                  <option value="Event">Event</option>
                  <option value="Customer Engagement">Customer Engagement</option>
                </select>
                <p v-if="validationErrors.intent" class="mt-1 text-[12px] text-red-600">
                  {{ validationErrors.intent }}
                </p>
              </div>
            </div>

            <div class="flex-1">
              <label class="block text-[12px] font-medium text-white mb-2">
                Target Keywords
              </label>
              <select v-model="formData.selectedKeyword"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-[#17172B] text-white">
                <option value="">Select keyword</option>
                <option v-for="(kw, i) in localKeywordOptions" :key="i" :value="kw">
                  {{ kw }}
                </option>
              </select>
              <p v-if="validationErrors.selectedKeyword" class="mt-1 text-[12px] text-red-600">
                {{ validationErrors.selectedKeyword }}
              </p>
            </div>

            <!-- Type -->
            <!-- <div class="flex-1">
              <label class="block text-[12px] font-medium text-[#b0b0b0] mb-2">Type</label>
              <select v-model="formData.type"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-white">
                <option value="Update">Update</option>
                <option value="Event">Event</option>
                <option value="Offer">Offer</option>
                <option value="Product">Product</option>
              </select>
            </div> -->
          </div>

          <!-- Intent and Target Keywords Section -->
          <!-- <div class="space-y-4">

            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
              </div>
              <div class="flex-1">
                <label class="block text-[12px] font-medium text-[#b0b0b0] mb-2">
                  Target Keywords
                  <span class="text-xs text-gray-500">({{ formData.targetKeywords.length }}/5)</span>
                </label>
                <div class="space-y-2">
                  <div v-for="(keyword, index) in formData.targetKeywords" :key="index" class="flex items-center gap-2">
                    <input v-model="formData.targetKeywords[index]" type="text" placeholder="Enter keyword"
                      class="flex-1 px-3 py-2 border-1 border-gray-700 rounded-md text-[12px]" />
                    <button @click="removeKeyword(index)"
                      class="p-2 text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Remove keyword">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>

                  <button v-if="formData.targetKeywords.length < 5" @click="addKeyword"
                    class="flex items-center gap-2 px-4 py-2 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="text-[12px]">Add Keyword</span>
                  </button>

                  <p v-if="formData.targetKeywords.length === 5" class="text-xs text-gray-500 italic">
                    Maximum 5 keywords allowed
                  </p>
                  <p v-if="validationErrors.targetKeywords" class="text-[12px] text-red-600">
                    {{ validationErrors.targetKeywords }}
                  </p>
                </div>
              </div>
            </div>
          </div> -->

          <!-- Post on -->
          <!-- <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>

            <div class="flex-1">
              <label class="block text-[12px] font-medium text-[#b0b0b0] mb-2">Post on</label>

              <div class="flex items-center gap-4 mb-3">
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.postSchedule" value="together"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500">
                  <span class="text-[12px] text-white">All together</span>
                </label>
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.postSchedule" value="separately"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500">
                  <span class="text-[12px] text-white">Separately</span>
                </label>
              </div>

              <div v-if="formData.postSchedule === 'together'">
                <input v-model="formData.postDate" type="date" :class="['px-3 py-2 border rounded-md',
                  validationErrors.postDate ? 'border-red-500' : 'border-gray-700']" />
                <p v-if="validationErrors.postDate" class="mt-1 text-[12px] text-red-600">{{ validationErrors.postDate }}
                </p>
              </div>

              <div v-else class="rounded-md border border-gray-200 p-3">
                <div class="flex items-center flex-wrap gap-2">
                  <span class="text-[12px]">Publish</span>
                  <input v-model.number="formData.sepPublishCount" type="number" min="1"
                    class="w-16 px-2 py-1 border-1 border-gray-700 rounded-md text-[12px]" />
                  <span class="text-[12px]">post, after every</span>
                  <input v-model.number="formData.sepEveryCount" type="number" min="1" :class="['w-16 px-2 py-1 border rounded-md text-[12px]',
                    validationErrors.sepEveryCount ? 'border-red-500' : 'border-gray-700']" />
                  <span class="text-[12px]">day</span>
                </div>

                <div class="mt-3 flex items-center gap-2">
                  <span class="text-[12px]">starting on</span>
                  <input v-model="formData.postDate" type="date" :class="['px-3 py-1 border rounded-md text-[12px]',
                    validationErrors.postDate ? 'border-red-500' : 'border-gray-700']" />
                </div>
                <p v-if="validationErrors.sepEveryCount" class="mt-1 text-[12px] text-red-600">{{
                  validationErrors.sepEveryCount }}</p>
                <p v-if="validationErrors.postDate" class="mt-1 text-[12px] text-red-600">{{ validationErrors.postDate }}
                </p>
                <p class="mt-2 text-xs text-gray-500">
                  We will still generate <b>{{ formData.quantity }}</b> total posts; dates will be spaced by
                  <b>{{ formData.sepEveryCount }}</b> day{{ formData.sepEveryCount > 1 ? 's' : '' }} starting from the
                  selected date.
                </p>
              </div>
            </div>
          </div> -->

          <!-- General Settings -->
          <!-- <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-[12px] font-medium text-[#b0b0b0] mb-2">General Settings</label>
              <div class="flex items-center">
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" v-model="formData.useSameSettings" class="sr-only peer" />
                  <div
                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-700 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                  </div>
                  <span class="ml-3 text-[12px] text-white">Use same settings for all posts</span>
                </label>
              </div>
            </div>
          </div> -->

          <!-- General Prompts -->
          <div class="bg-transparent rounded-lg p-4">
            <h3 class="font-medium text-white mb-4">Select Content Options</h3>

            <!-- Media -->
            <div class="mb-6">
              <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <span class="font-medium text-white">Media</span>
              </div>

              <div class="flex items-center gap-4">
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.mediaOption" value="generate"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">AI Generate</span>
                </label>
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.mediaOption" value="upload"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">Upload</span>
                </label>
              </div>

              <p v-if="formData.mediaOption === 'upload'" class="mt-2 text-xs text-gray-500">
                If you choose <b>Upload</b>, you can add an image in the next step.
              </p>
              <p v-else-if="formData.mediaOption === 'generate'" class="mt-2 text-xs text-gray-500">
                An image will be generated automatically. No instructions needed.
              </p>
              <p v-else class="mt-2 text-xs text-gray-500">
                Choose an option to continue.
              </p>
            </div>


            <!-- Content -->
            <div class="">
              <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                </div>
                <span class="font-medium text-white">Content</span>
              </div>

              <div class="flex items-center gap-4 mb-3">
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.contentOption" value="ai"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">AI Writter</span>
                </label>
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.contentOption" value="ai_instructions"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">Write with AI</span>
                </label>
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.contentOption" value="own"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">Write your own</span>
                </label>
              </div>

              <div v-if="formData.contentOption === 'ai'" class="text-[12px] text-gray-500">
                The post content will be generated automatically.
              </div>
              <div v-else-if="formData.contentOption === 'ai_instructions'" class="space-y-2">
                <div class="text-[12px] text-gray-500">
                  Tell the AI what to write. We’ll generate the post from your instructions.
                </div>
                <textarea v-model="formData.postInstructions"
                  placeholder="e.g., Promote same-day garage door repair, mention free estimate, add a persuasive CTA"
                  class="w-full px-3 py-2 h-28 rounded-[12px] bg-[#18182C] text-[12px]"></textarea>
              </div>
              <div v-else class="text-[12px] text-gray-500">
                You can write the post content in the next step.
              </div>
            </div>

            <!-- Ignore Background -->
            <!-- <label class="flex items-center gap-2">
              <input type="checkbox" v-model="formData.ignoreBackgroundInfo"
                class="w-4 h-4 text-blue-600 border-gray-700 rounded focus:ring-blue-500" />
              <span class="text-[12px] text-white">Ignore business background info</span>
            </label> -->
          </div>

          <!-- Info -->
          <!-- <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <p class="text-[12px] text-blue-800">Posts, schedule date, image and content can be modified in the next step.
              </p>
            </div>
          </div> -->
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between p-6 border-t border-gray-700">
          <button @click="$emit('close')" class="text-white font-medium">
            Cancel
          </button>
          <button @click="handlePreview" :disabled="isGenerating"
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg v-if="isGenerating" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <!-- {{ isGenerating ? 'Generating...' : `Preview ${formData.quantity} Post${formData.quantity > 1 ? 's' : ''}`
            }} -->
            {{ isGenerating ? 'Generating...' : 'Preview Post' }}
            <svg v-if="!isGenerating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </template>

      <!-- =======================
           STEP 2: Preview GBP Post(s)
           ======================= -->
      <template v-else>
        <!-- Header with Back + Close -->
        <div class="flex items-center justify-between p-6 border-b border-gray-700">
          <div class="flex items-center gap-3">
            <button @click="currentStep = 1" class="p-2 rounded-md hover:bg-gray-100 text-gray-600"
              title="Back to Step 1">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <div>
              <p class="text-[12px] text-gray-500 mb-1">Step 2 of 2</p>
              <h2 class="text-xl font-semibold text-white">Preview GBP Post</h2>
            </div>
          </div>

          <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div class="p-6">

          <!-- Posts Table -->
          <div class="border-1 border-gray-700 rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="grid grid-cols-12 gap-4 px-4 py-3 bg-[#18182C] border-b border-gray-700">
              <!-- <div class="col-span-2 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">Type</div> -->
              <div class="col-span-2 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">Image</div>
              <div class="col-span-5 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider">Post Content</div>
              <!-- <div class="col-span-3 text-xs font-semibold text-[#b0b0b0] uppercase tracking-wider text-right">Scheduled
                Date</div> -->
            </div>

            <!-- Rows -->
            <div v-for="(post, index) in generatedPosts" :key="index" class="border-b border-gray-700 last:border-b-0">
              <div class="grid grid-cols-12 gap-4 p-4 items-start">
                <!-- Type -->
                <!-- <div class="col-span-2">
                  <div class="inline-flex items-center px-3 py-1 rounded-md bg-gray-100 text-[#b0b0b0] text-[12px]">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ formData.type }}
                  </div>
                </div> -->

                <!-- Image -->
                <div class="col-span-2 relative">
                  <!-- Upload UI only when user chose "upload" -->
                  <template v-if="formData.mediaOption === 'upload'">
                    <!-- Hidden file input per row -->
                    <input type="file" accept="image/jpeg" class="hidden" :ref="el => setFileInputRef(index, el)"
                      @change="(e) => handleFileUpload(e, index)" />

                    <!-- With image -->
                    <div v-if="post.image" class="relative w-40 h-40 rounded-lg border-2 border-gray-700">
                      <img :src="post.image" alt="Post image" class="w-full h-full object-cover" />
                      <button v-if="post.imageSource === 'upload'" @click="removeImage(index)"
                        class="absolute -top-2 -right-2 p-1.5 rounded-full bg-red-600 text-white shadow hover:bg-red-700"
                        title="Remove image">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>

                    <!-- No image -->
                    <div v-else
                      class="w-40 h-40 rounded-lg border-2 border-dashed border-gray-700 flex items-center justify-center cursor-pointer hover:border-gray-700 bg-[#18182C]"
                      @click="triggerFileUpload(index)" title="Upload image">
                      <div class="text-center">
                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-1" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-xs text-gray-500">Upload Image</span>
                      </div>
                    </div>

                    <div v-if="isUploading"
                      class="absolute inset-0 flex items-center justify-center bg-white/70 rounded-lg">
                      <div class="flex items-center gap-2 text-[#b0b0b0] text-[12px]">
                        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                          </circle>
                          <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        Uploading…
                      </div>
                    </div>
                  </template>

                  <!-- Placeholder when "AI Generate" is selected (no prompt UI) -->
                  <template v-else>
                    <!-- Show generated image if present -->
                    <div v-if="post.image" class="relative w-40 h-40 rounded-lg border-2 border-gray-700">
                      <img :src="post.image" alt="Generated image" class="w-full h-full object-cover" />
                      <button v-if="post.imageSource === 'upload'" @click="removeImage(index)"
                        class="absolute -top-2 -right-2 p-1.5 rounded-full bg-red-600 text-white shadow hover:bg-red-700"
                        title="Remove image">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                    <!-- Placeholder before generation -->
                    <div v-else
                      class="w-40 h-40 rounded-lg border-2 border-dashed border-gray-700 bg-[#18182C] flex items-center justify-center p-3 text-center">
                      <span class="text-xs text-gray-500">
                        Click <b>Generate Image</b> to create an image from your content.
                      </span>
                    </div>
                  </template>
                </div>


                <!-- Content -->
                <div class="col-span-5">
                  <div v-if="formData.contentOption === 'ai' || formData.contentOption === 'ai_instructions'"
                    class="flex items-center justify-between mb-2">
                    <span class="text-[12px] text-gray-500"></span>
                    <button @click="regeneratePostContent(index)"
                      :disabled="regeneratingIndex === index || isSubmitting"
                      class="flex items-center gap-2 text-blue-600 hover:text-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                      title="Regenerate content with AI">
                      <svg v-if="regeneratingIndex !== index" class="w-4 h-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                      </svg>
                      <svg v-else class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                      </svg>
                      <span class="text-[12px]">
                        {{ regeneratingIndex === index ? 'Regenerating...' : 'Regenerate' }}
                      </span>
                    </button>
                  </div>

                  <!-- Write your own -->
                  <div v-if="formData.contentOption === 'own'">
                    <textarea v-model="post.content"
                      placeholder="Use **text** for bold and *text* for italic and ***text*** for both bold and italic"
                      class="w-full px-3 py-2 h-40 border-1 text-gray-200 border-gray-700 bg-[#18182C] rounded-md  text-[12px]"
                      rows="4"></textarea>

                    <div class="mt-2 text-end"
                      v-if="formData.mediaOption === 'generate' && (formData.contentOption === 'ai' || formData.contentOption === 'ai_instructions')">
                      <button @click="generateImageFromContent(index)"
                        :disabled="imageGeneratingIndex === index || isSubmitting"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md  bg-blue-600 text-white hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                        title="Generate an image based on your content">
                        <svg v-if="imageGeneratingIndex === index" class="animate-spin h-4 w-4"
                          xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                          <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span>{{ imageGeneratingIndex === index ? 'Generating...' : 'Generate Image' }}</span>
                      </button>
                    </div>
                  </div>



                  <!-- Read-only preview for AI modes -->
                  <div v-else
                    class="text-[12px] text-[#b0b0b0] px-3 py-2 border-1 border-gray-700 rounded-md bg-[#18182C] h-40 overflow-y-auto">
                    {{ post.content }}
                  </div>

                  <!-- Show Generate Image button for AI modes too, when media = generate -->
                  <div class="mt-2 text-end" v-if="formData.mediaOption === 'generate'">
                    <button @click="generateImageFromContent(index)"
                      :disabled="imageGeneratingIndex === index || isSubmitting"
                      class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md  bg-blue-600 text-white hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                      title="Generate an image based on your content">
                      <svg v-if="imageGeneratingIndex === index" class="animate-spin h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                      </svg>
                      <span>{{ imageGeneratingIndex === index ? 'Generating...' : 'Generate Image' }}</span>
                    </button>
                  </div>


                </div>


                <!-- Schedule -->
                <!-- <div class="col-span-3 flex items-center justify-end gap-2">
                  <input v-model="post.scheduleDate" type="date"
                    class="px-3 py-1 border-1 border-gray-700 rounded-md text-[12px]" />
                  <button class="text-gray-400 hover:text-red-600" @click="removeRow(index)" title="Delete row">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div> -->
              </div>

              <!-- Button Row -->
              <!-- <div class="px-4 pb-4">
                <div class="flex items-center gap-4">
                  <span class="text-[12px] text-gray-600">Button</span>
                  <select v-model="post.button"
                    class="px-3 py-1 border-1 border-gray-700 rounded-md text-[12px] bg-white">
                    <option value="None">None</option>
                    <option value="Book">Book</option>
                    <option value="Order online">Order online</option>
                    <option value="Buy">Buy</option>
                    <option value="Learn more">Learn more</option>
                    <option value="Sign up">Sign up</option>
                    <option value="Call now">Call now</option>
                  </select>
                </div>
              </div> -->
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between p-6 border-t border-gray-700">
          <button @click="$emit('close')" class="text-white font-medium" :disabled="isSubmitting">
            Cancel
          </button>
          <button @click="handleCreate" :disabled="isSubmitting || isUploading"
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg v-if="!isSubmitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <!-- {{ isSubmitting ? 'Creating...' : `Create ${formData.quantity} Post${formData.quantity > 1 ? 's' : ''}` }} -->
            {{ isSubmitting ? 'Creating...' : 'Create Post' }}
          </button>
        </div>
      </template>
    </div>
    <Notification :show="notification.show" :message="notification.message" :type="notification.type"
      @close="closeNotification" />
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue'
import { useBusinessStore } from '../../../../store/useBusinessStore'
import Notification from '../../../common/Notification.vue'

import { useAuthStore } from '@/store/auth'

const userStore = useAuthStore()
const businessStore = useBusinessStore()
const isSubmitting = ref(false)
const isGenerating = ref(false)
const emit = defineEmits(['close', 'create'])
const isUploading = ref(false)
const regeneratingIndex = ref(null)
const imageGeneratingIndex = ref(null)


const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0]
  return {}
})


// Notification state (same UX as My Tasks)
const notification = reactive({
  show: false,
  message: '',
  type: 'info',
})
const showNotification = (message, type = 'info') => {
  notification.message = message
  notification.type = type
  notification.show = true
}
const closeNotification = () => {
  notification.show = false
}

const currentStep = ref(1)

/* one hidden <input type="file"> per row */
const fileInputRefs = ref({})
function setFileInputRef(index, el) {
  if (!fileInputRefs.value) fileInputRefs.value = {}
  fileInputRefs.value[index] = el
}


const localKeywordOptions = computed(() => {
  const raw = userStore?.user?.keywords?.local_keywords || ''
  return raw
    .split(',')
    .map(s => s.trim())
    .filter(Boolean)
})


async function regeneratePostContent(index) {
  if (!(formData.contentOption === 'ai' || formData.contentOption === 'ai_instructions')) return
  regeneratingIndex.value = index
  try {
    const newContent = await generateAIContent()
    if (!newContent || !String(newContent).trim()) {
      showNotification("Couldn't regenerate content right now. Please try again.", 'error')
      return
    }
    generatedPosts.value[index].content = newContent
  } catch (err) {
    console.error('Error regenerating post content:', err)
    showNotification('Failed to regenerate. Please try again.', 'error')
  } finally {
    regeneratingIndex.value = null
  }
}


const formData = reactive({
  business: userStore.user.business_name,
  quantity: 1,
  type: 'Standard',

  // schedule
  postSchedule: 'together',
  postDate: new Date().toISOString().split('T')[0],
  sepPublishCount: 1,
  sepEveryCount: 1,

  // settings
  useSameSettings: true,

  // media & content
  mediaOption: 'generate',
  mediaPrompt: '',
  contentOption: 'ai',
  ignoreBackgroundInfo: false,

  // New SEO fields
  intent: '',
  selectedKeyword: '',
  postInstructions: ''
})

const validationErrors = reactive({
  quantity: '',
  postDate: '',
  mediaPrompt: '',
  sepEveryCount: '',
  intent: '',
  selectedKeyword: ''
})

  ;['postDate', 'mediaPrompt', 'sepEveryCount'].forEach(k => {
    watch(() => formData[k], () => (validationErrors[k] = ''))
  })

watch(() => formData.intent, () => {
  validationErrors.intent = ''
})

watch(() => formData.selectedKeyword, () => {
  validationErrors.selectedKeyword = ''
})

const generatedPosts = ref([])


function validateForm() {
  let isValid = true
  Object.keys(validationErrors).forEach(k => (validationErrors[k] = ''))

  // if (!formData.quantity || formData.quantity < 1 || formData.quantity > 10) {
  //   validationErrors.quantity = 'Please enter a valid quantity between 1 and 10'
  //   isValid = false
  // }
  if (!formData.postDate) {
    validationErrors.postDate = 'Please select a post date'
    isValid = false
  }

  if (!formData.intent) {
    validationErrors.intent = 'Please select an intent'
    isValid = false
  }

  if (!formData.selectedKeyword) {
    validationErrors.selectedKeyword = 'Please select a target keyword'
    isValid = false
  }


  if (formData.postSchedule === 'separately' && (!formData.sepEveryCount || formData.sepEveryCount < 1)) {
    validationErrors.sepEveryCount = 'Please choose interval of at least 1 day'
    isValid = false
  }
  // if (formData.mediaOption === 'generate' && !formData.mediaPrompt.trim()) {
  //   validationErrors.mediaPrompt = 'Please describe the image for AI generation'
  //   isValid = false
  // }
  return isValid
}

const addDays = (date, days) => {
  const d = new Date(date)
  d.setDate(d.getDate() + days)
  return d
}
const toISODate = d => new Date(d).toISOString().split('T')[0]

// New function to generate AI content
async function generateAIContent() {
  const token = localStorage.getItem('token')

  try {
    const payload = {
      profile_id: userStore.user.profile_id,
      intent: formData.intent || 'Marketing/Promotional',
      target_keywords: formData.selectedKeyword || '',
      type: "post",
      ...(formData.contentOption === 'ai_instructions' &&
        (formData.postInstructions || '').trim() && {
        post_instructions: formData.postInstructions.trim()
      })
    }

    console.log('Generating AI content with payload:', payload)

    const response = await fetch('/api/gmb/generate-content', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })

    if (!response.ok) {
      throw new Error(`Failed to generate content: ${response.statusText}`)
    }

    const data = await response.json()
    console.log('AI content generated:', data)

    return data.content // Return the generated content
  } catch (error) {
    console.error('Error generating AI content:', error)
    throw error
  }
}


async function generateImageFromContent(index) {
  const post = generatedPosts.value[index]
  const text = (post?.content || '').trim()
  if (!text) {
    showNotification('Please write some content first.', 'warning')
    return
  }

  const token = localStorage.getItem('token')
  imageGeneratingIndex.value = index
  try {
    const res = await fetch('/api/gmb/generate-image-prompt', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        profile_id: userStore.user.profile_id,
        post_content: text
      })
    })

    if (!res.ok) {
      const msg = await res.text().catch(() => res.statusText)
      throw new Error(msg || 'Image generation failed')
    }

    const data = await res.json()

    const s3Url =
      data?.getaio_response?.external_data?.data?.uploaded_images?.[0] ||
      data?.image_url || data?.imageUrl || null

    const prompt =
      data?.openai_params?.prompt ||
      data?.image_prompt || data?.imagePrompt || data?.prompt || null

    if (s3Url) {
      post.image = s3Url
      post.uploadedUrl = s3Url
      post.imageSource = 'ai'
      showNotification('Image generated successfully!', 'success')
    } else if (prompt) {
      post.imagePrompt = prompt
      showNotification('Got an image prompt, but no image URL was returned.', 'info')
    } else {
      showNotification('No image returned from API.', 'warning')
    }
  } catch (err) {
    console.error('generate-image-prompt error:', err)
    showNotification(`Failed to generate image: ${err.message || err}`, 'error')
  } finally {
    imageGeneratingIndex.value = null
  }
}





async function handlePreview() {
  if (!validateForm()) return

  isGenerating.value = true

  try {
    // generatedPosts.value = []
    // const start = formData.postDate
    // const gapDays = formData.postSchedule === 'separately' ? Number(formData.sepEveryCount || 1) : 0

    // // Generate AI content for all posts if using AI
    // const aiContents = []
    // if (formData.contentOption === 'ai') {
    //   for (let i = 0; i < formData.quantity; i++) {
    //     try {
    //       const content = await generateAIContent()
    //       aiContents.push(content)
    //     } catch (error) {
    //       console.error(`Failed to generate content for post ${i + 1}:`, error)
    //       // Use fallback content if generation fails
    //       aiContents.push('Relocating in Gladeview? Discover the ease of moving with Top Notch Movers! Our experienced team understands the unique needs of our local community...')
    //     }
    //   }
    // }

    // for (let i = 0; i < formData.quantity; i++) {
    //   const dateForThis = formData.postSchedule === 'separately'
    //     ? toISODate(addDays(start, i * gapDays))
    //     : start

    //   generatedPosts.value.push({
    //     type: formData.type,
    //     // image: formData.mediaOption === 'generate'
    //     //   ? 'https://images.unsplash.com/photo-1494621930069-4fd4b2e24a11?w=200&h=200&fit=crop'
    //     //   : null,
    //     image: null,
    //     content: formData.contentOption === 'ai'
    //       ? aiContents[i] || 'Relocating in Gladeview? Discover the ease of moving with Top Notch Movers! Our experienced team understands the unique needs of our local community...'
    //       : '',
    //     scheduleDate: dateForThis,
    //     button: 'None',
    //     file: null,
    //     uploadedUrl: null
    //   })
    // }

    generatedPosts.value = []
    const start = formData.postDate
    let aiContent = ''
    if (formData.contentOption === 'ai' || formData.contentOption === 'ai_instructions') {
      try {
        aiContent = await generateAIContent()
      } catch (error) {
        console.error('Failed to generate content:', error)
        // aiContent = 'Relocating in Gladeview? Discover the ease of moving with Top Notch Movers! Our experienced team understands the unique needs of our local community...'
      }
    }

    generatedPosts.value.push({
      type: formData.type,
      image: null,
      content: (formData.contentOption === 'ai' || formData.contentOption === 'ai_instructions')
        ? aiContent
        : '',
      scheduleDate: start,
      button: 'None',
      file: null,
      uploadedUrl: null,
      imagePrompt: null,
      imageSource: null,
    })

    currentStep.value = 2
  } catch (error) {
    console.error('Error in handlePreview:', error)
    showNotification('Failed to generate preview. Please try again.', 'error')
  } finally {
    isGenerating.value = false
  }
}

function triggerFileUpload(index) {
  const input = fileInputRefs.value[index]
  if (input) input.click()
}

// make sure you have:  const isUploading = ref(false)

function handleFileUpload(event, index) {
  const file = event.target.files?.[0]
  if (!file) return

  if (file.type !== 'image/jpeg') {
    showNotification('Only .jpg images are allowed', 'error')
    event.target.value = ''
    return
  }

  const reader = new FileReader()
  reader.onload = async e => {
    generatedPosts.value[index].image = e.target.result
    generatedPosts.value[index].file = file

    isUploading.value = true
    try {
      const url = await uploadImage(file)
      generatedPosts.value[index].uploadedUrl = url
      generatedPosts.value[index].image = url
      generatedPosts.value[index].file = null
      generatedPosts.value[index].imageSource = 'upload'
    } catch (err) {
      console.error('Upload failed:', err)
      showNotification(`Image upload failed: ${err.message || err}`, 'error')
      generatedPosts.value[index].image = null
      generatedPosts.value[index].file = null
      generatedPosts.value[index].uploadedUrl = null
      event.target.value = ''
    } finally {
      isUploading.value = false
    }
  }
  reader.readAsDataURL(file)
}


function removeImage(index) {
  const input = fileInputRefs.value[index]
  generatedPosts.value[index].image = null
  generatedPosts.value[index].file = null
  generatedPosts.value[index].uploadedUrl = null
  generatedPosts.value[index].imageSource = null
  if (input) input.value = ''
}

// function removeRow(index) {
//   generatedPosts.value.splice(index, 1)
// }


async function uploadImage(file) {
  if (!file) throw new Error('No file provided')
  if (file.type !== 'image/jpeg') {
    throw new Error('Only .jpg images are allowed')
  }

  const fd = new FormData()
  fd.append('image', file, file.name)

  const res = await fetch('https://app.myaio.com/api/upload-image', {
    method: 'POST',
    body: fd
  })

  if (!res.ok) {
    const err = await res.text().catch(() => '')
    throw new Error(`Image upload failed: ${err || res.statusText}`)
  }

  const data = await res.json()
  if (!data?.success || !data?.image_url) {
    throw new Error('Image upload failed: invalid response')
  }

  return data.image_url
}


async function handleCreate() {
  if (formData.contentOption === 'own') {
    for (const post of generatedPosts.value) {
      if (!post.content || !post.content.trim()) {
        showNotification('Please fill in all post content', 'error')
        return
      }
    }
  }

  const pendingUpload = generatedPosts.value.some(p => p.image && !p.uploadedUrl)
  if (pendingUpload) {
    showNotification('Please wait for image upload to complete.', 'warning')
    return
  }

  isSubmitting.value = true
  try {
    const fb = firstBusiness.value || {}
    const accountId = String(fb._gbpAccountId || '').split('/').pop()
    const locationId = String(fb.name || fb.locationId || '').split('/').pop()
    const userData = userStore

    const token = localStorage.getItem('token')

    for (const post of generatedPosts.value) {
      const basePayload = {
        business: firstBusiness.value?.title || formData.business,
        project_id: userData.user.project_id,
        quantity: 1,
        postDate: post.scheduleDate,
        type: formData.type,
        content: "",
        buttonType: post.button || 'None',
        mediaOption: formData.mediaOption,
        contentOption: formData.contentOption,
        postSchedule: "",
        useSameSettings: 0,
        mediaPrompt: "",
        contentPrompt: post.content,
        ignoreBackgroundInfo: 0,
        image_url: post.uploadedUrl ?? null
      }

      const seoPayload = {
        profile_id: userStore.user.profile_id,
        intent: formData.intent,
        target_keywords: formData.selectedKeyword || ''
      }
      if (formData.contentOption === 'ai_instructions' && (formData.postInstructions || '').trim()) {
        seoPayload.post_instructions = formData.postInstructions.trim()
      }
      const payload = { ...basePayload, seoData: seoPayload }

      const url = `/api/google/accounts/${encodeURIComponent(accountId)}/locations/${encodeURIComponent(locationId)}/posts`
      const response = await fetch(url, {
        method: 'POST',
        headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })

      if (!response.ok) {
        const err = await response.json().catch(() => ({}))
        throw new Error(err.message || `Failed to create post: ${response.statusText}`)
      }
    }

    emit('create', { ...formData, posts: generatedPosts.value, success: true })
    emit('close')
  } catch (error) {
    console.error('Error creating posts:', error)
    showNotification(`Failed to create post: ${error.message}`, 'error')
  }
  finally {
    isSubmitting.value = false
  }
}


</script>

<style scoped>
.peer:checked~.peer-checked\:after\:translate-x-full::after {
  transform: translateX(100%);
}

.peer:checked~.peer-checked\:bg-blue-600 {
  background-color: #2563eb;
}

input[type="radio"],
input[type="date"] {
  cursor: pointer;
}

textarea {
  resize: vertical;
}

::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f3f4f6;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #9ca3af;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #6b7280;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>