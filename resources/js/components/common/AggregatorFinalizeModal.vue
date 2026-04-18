<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="val => $emit('update:modelValue', val)"
    title="Submit Business Info"
    size="2xl"
    :closable="true"
    :closeOnBackdrop="true"
    :closeOnEscape="true"
    :persistent="false"
    :zIndex="1000"
  >
    <template #default>
      <div class="w-full bg-white rounded-lg relative">
        <div class="px-4 sm:px-6 md:px-8 pt-6 sm:pt-8 pb-2">
          <!-- Progress Steps - Responsive -->
          <div class="flex items-center justify-between mb-2 mt-2 sm:mt-4">
            <div class="flex flex-col items-start flex-1 text-center sm:text-left">
              <span class="font-semibold text-xs sm:text-sm" :class="step === 1 ? 'text-black' : 'text-gray-400'">Step 1</span>
              <span class="text-xs hidden sm:block" :class="step === 1 ? 'text-black' : 'text-gray-400'">Business Location</span>
            </div>
            <div class="flex flex-col items-start flex-1 text-center sm:text-left">
              <span class="font-semibold text-xs sm:text-sm" :class="step === 2 ? 'text-black' : 'text-gray-400'">Step 2</span>
              <span class="text-xs hidden sm:block" :class="step === 2 ? 'text-black' : 'text-gray-400'">Media</span>
            </div>
            <div class="flex flex-col items-start flex-1 text-center sm:text-left">
              <span class="font-semibold text-xs sm:text-sm" :class="step === 3 ? 'text-black' : 'text-gray-400'">Step 3</span>
              <span class="text-xs hidden sm:block" :class="step === 3 ? 'text-black' : 'text-gray-400'">Contact Info</span>
            </div>
            <div class="flex flex-col items-start flex-1 text-center sm:text-left">
              <span class="font-semibold text-xs sm:text-sm" :class="step === 4 ? 'text-black' : 'text-gray-400'">Step 4</span>
              <span class="text-xs hidden sm:block" :class="step === 4 ? 'text-black' : 'text-gray-400'">About the Business</span>
            </div>
            <div class="flex flex-col items-start flex-1 text-center sm:text-left">
              <span class="font-semibold text-xs sm:text-sm" :class="step === 5 ? 'text-black' : 'text-gray-400'">Step 5</span>
              <span class="text-xs hidden sm:block" :class="step === 5 ? 'text-black' : 'text-gray-400'">Social</span>
            </div>
          </div>
          <div class="w-full h-1 bg-gray-100 rounded mb-6">
            <div
              class="h-1 rounded transition-all duration-300"
              :style="{
                width: step === 1 ? '20%' : step === 2 ? '40%' : step === 3 ? '60%' : step === 4 ? '80%' : '100%',
                backgroundColor: 'rgb(45, 108, 202)',
                borderBottom: '4px solid rgb(45, 108, 202)'
              }"
            />
          </div>

          <!-- Step 1: Business Location -->
          <div v-if="step === 1" class="mb-6">
            <div class="text-lg font-semibold mb-4">Business Location</div>
            <form class="flex flex-col gap-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Business Name</label>
                  <input 
                    v-model="step1Data.businessName" 
                    required 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.businessName }" 
                  />
                  <div v-if="showValidationErrors && validationErrors.step1.businessName" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.businessName }}</div>
                </div>
                <div>
                  <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Business Website URL</label>
                  <input 
                    v-model="step1Data.businessWebsite" 
                    required 
                    type="url" 
                    placeholder="https://example.com"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.businessWebsite }" 
                  />
                  <div v-if="showValidationErrors && validationErrors.step1.businessWebsite" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.businessWebsite }}</div>
                </div>
              </div>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-sm font-medium text-gray-700 flex items-center">
                    <span class="text-red-500">*</span> Country
                    <svg class="w-4 h-4 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                      <circle cx="10" cy="10" r="10" fill="#e5e7eb" />
                      <text x="10" y="15" text-anchor="middle" font-size="12" fill="#6b7280">i</text>
                    </svg>
                  </label>
                  <Select 
                    v-model="step1Data.country" 
                    required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.country }"
                  >
                    <option value="">Select Country</option>
                    <option value="us">United States</option>
                    <option value="ca">Canada</option>
                    <option value="uk">United Kingdom</option>
                    <option value="au">Australia</option>
                  </Select>
                  <div v-if="showValidationErrors && validationErrors.step1.country" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.country }}</div>
                </div>
                <div>
                  <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Town / City</label>
                  <input 
                    v-model="step1Data.city" 
                    required 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.city }" 
                  />
                  <div v-if="showValidationErrors && validationErrors.step1.city" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.city }}</div>
                </div>
              </div>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> State / County / Region</label>
                  <input 
                    v-model="step1Data.state" 
                    required 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.state }" 
                  />
                  <div v-if="showValidationErrors && validationErrors.step1.state" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.state }}</div>
                </div>
                <div>
                  <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Zip / PostCode</label>
                  <input 
                    v-model="step1Data.zip" 
                    required 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.zip }" 
                  />
                  <div v-if="showValidationErrors && validationErrors.step1.zip" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.zip }}</div>
                </div>
              </div>
              
              <div>
                <label class="text-sm font-medium text-gray-700"><span class="text-red-500">*</span> Address Line 1</label>
                <input 
                  v-model="step1Data.address1" 
                  required 
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  :class="{ 'border-red-500': showValidationErrors && validationErrors.step1.address1 }" 
                />
                <div v-if="showValidationErrors && validationErrors.step1.address1" class="text-red-500 text-xs mt-1">{{ validationErrors.step1.address1 }}</div>
              </div>
              
              <div class="flex items-center text-blue-600 text-xs mt-1">
                <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                Do not include <span class="font-bold">PO BOX</span> in the address because it won't be accepted by the Aggregators.
              </div>
              
              <div>
                <label class="text-sm font-medium text-gray-700">Address Line 2 (Optional)</label>
                <input 
                  v-model="step1Data.address2" 
                  type="text" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                />
              </div>
              
              <div class="text-xs text-gray-500 mt-2">Fields marked with <span class="text-red-500">*</span> are required.</div>
            </form>
          </div>

          <!-- Step 2: Media -->
          <div v-else-if="step === 2" class="mb-6">
            
            <div class="mb-6">
              <label class="block font-medium mb-2">Logo</label>
              <div
                class="border-2 border-dashed w-[180px] h-[180px] border-gray-300 rounded-lg flex flex-col items-center justify-center text-center cursor-pointer mb-4 relative logo-container"
                @dragover.prevent
                @drop.prevent="onLogoDrop"
                @click="!step2Data.logoUrl && logoInput && logoInput.click()"
              >
                <template v-if="!step2Data.logoUrl">
                  <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M16.707 9.293a1 1 0 00-1.414 0L11 13.586V3a1 1 0 10-2 0v10.586l-4.293-4.293a1 1 0 00-1.414 1.414l6 6a1 1 0 001.414 0l6-6a1 1 0 000-1.414z" />
                  </svg>
                  <div>Drop your logo here, or </div>
                  <div><span class="text-blue-700 underline cursor-pointer" @click.stop="logoInput && logoInput.click()">click to browse</span></div>
                  <div class="text-xs text-gray-500 mt-1">Format: JPG, PNGs</div>
                </template>
                <template v-else>
                  <img :src="step2Data.logoUrl" alt="Logo Preview" class="w-full h-full object-cover rounded" />
                  <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center rounded hover-overlay">
                    <button type="button" class="mb-2 w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="viewImage(step2Data.logoUrl)">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      </svg>
                      View
                    </button>
                    <button type="button" class="w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="removeLogo">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      Remove
                    </button>
                  </div>
                </template>
                <input ref="logoInput" type="file" accept="image/jpeg,image/png" class="hidden" @change="onLogoChange" />
              </div>
            </div>
            <div class="mb-6">
              <label class="block font-medium mb-2">Business Photos (maximum: 3)</label>
              <div class="flex flex-wrap gap-4">
                <!-- Photo 1 -->
                <div
                  class="border-2 border-dashed w-[180px] h-[180px] border-gray-300 rounded-lg flex flex-col items-center justify-center text-center cursor-pointer relative photo-container"
                  @dragover.prevent
                  @drop.prevent="(e) => onSinglePhotoDrop(e, 0)"
                  @click="!step2Data.photoUrls[0] && photoInput1 && photoInput1.click()"
                >
                  <template v-if="!step2Data.photoUrls[0]">
                    <svg class="w-8 h-8 text-gray-400 mb-2" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M16.707 9.293a1 1 0 00-1.414 0L11 13.586V3a1 1 0 10-2 0v10.586l-4.293-4.293a1 1 0 00-1.414 1.414l6 6a1 1 0 001.414 0l6-6a1 1 0 000-1.414z" />
                    </svg>
                    <div class="text-sm">Drop your image here, or</div>
                    <div><span class="text-blue-700 underline cursor-pointer text-sm" @click.stop="photoInput1 && photoInput1.click()">click to browse</span></div>
                    <div class="text-xs text-gray-500 mt-1">Up to 2MB</div>
                  </template>
                  <template v-else>
                    <img :src="step2Data.photoUrls[0]" alt="Photo 1 Preview" class="w-full h-full object-cover rounded" />
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center rounded photo-hover-overlay">
                      <button type="button" class="mb-2 w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="viewImage(step2Data.photoUrls[0])">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View
                      </button>
                      <button type="button" class="w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="removePhoto(0)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Remove
                      </button>
                    </div>
                  </template>
                  <input ref="photoInput1" type="file" accept="image/jpeg,image/png" class="hidden" @change="(e) => onSinglePhotoChange(e, 0)" />
                </div>

                <!-- Photo 2 (only show if photo 1 exists) -->
                <div
                  v-if="step2Data.photoUrls[0]"
                  class="border-2 border-dashed w-[180px] h-[180px] border-gray-300 rounded-lg flex flex-col items-center justify-center text-center cursor-pointer relative photo-container"
                  @dragover.prevent
                  @drop.prevent="(e) => onSinglePhotoDrop(e, 1)"
                  @click="!step2Data.photoUrls[1] && photoInput2 && photoInput2.click()"
                >
                  <template v-if="!step2Data.photoUrls[1]">
                    <svg class="w-8 h-8 text-gray-400 mb-2" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M16.707 9.293a1 1 0 00-1.414 0L11 13.586V3a1 1 0 10-2 0v10.586l-4.293-4.293a1 1 0 00-1.414 1.414l6 6a1 1 0 001.414 0l6-6a1 1 0 000-1.414z" />
                    </svg>
                    <div class="text-sm">Drop your image here, or</div>
                    <div><span class="text-blue-700 underline cursor-pointer text-sm" @click.stop="photoInput2 && photoInput2.click()">click to browse</span></div>
                    <div class="text-xs text-gray-500 mt-1">Up to 2MB</div>
                  </template>
                  <template v-else>
                    <img :src="step2Data.photoUrls[1]" alt="Photo 2 Preview" class="w-full h-full object-cover rounded" />
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center rounded photo-hover-overlay">
                      <button type="button" class="mb-2 w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="viewImage(step2Data.photoUrls[1])">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View
                      </button>
                      <button type="button" class="w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="removePhoto(1)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                        Remove
                      </button>
                    </div>
                  </template>
                  <input ref="photoInput2" type="file" accept="image/jpeg,image/png" class="hidden" @change="(e) => onSinglePhotoChange(e, 1)" />
                </div>

                <!-- Photo 3 (only show if photo 2 exists) -->
                <div
                  v-if="step2Data.photoUrls[1]"
                  class="border-2 border-dashed w-[180px] h-[180px] border-gray-300 rounded-lg flex flex-col items-center justify-center text-center cursor-pointer relative photo-container"
                  @dragover.prevent
                  @drop.prevent="(e) => onSinglePhotoDrop(e, 2)"
                  @click="!step2Data.photoUrls[2] && photoInput3 && photoInput3.click()"
                >
                  <template v-if="!step2Data.photoUrls[2]">
                    <svg class="w-8 h-8 text-gray-400 mb-2" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M16.707 9.293a1 1 0 00-1.414 0L11 13.586V3a1 1 0 10-2 0v10.586l-4.293-4.293a1 1 0 00-1.414 1.414l6 6a1 1 0 001.414 0l6-6a1 1 0 000-1.414z" />
                    </svg>
                    <div class="text-sm">Drop your image here, or</div>
                    <div><span class="text-blue-700 underline cursor-pointer text-sm" @click.stop="photoInput3 && photoInput3.click()">click to browse</span></div>
                    <div class="text-xs text-gray-500 mt-1">Up to 2MB</div>
                  </template>
                  <template v-else>
                    <img :src="step2Data.photoUrls[2]" alt="Photo 3 Preview" class="w-full h-full object-cover rounded" />
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center rounded photo-hover-overlay">
                      <button type="button" class="mb-2 w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="viewImage(step2Data.photoUrls[2])">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View
                      </button>
                      <button type="button" class="w-[130px] h-[28px] px-4 py-2 rounded bg-white bg-opacity-90 text-gray-900 font-semibold text-sm shadow hover:bg-gray-100 flex items-center gap-1 justify-center" @click.stop="removePhoto(2)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Remove
                      </button>
                    </div>
                  </template>
                  <input ref="photoInput3" type="file" accept="image/jpeg,image/png" class="hidden" @change="(e) => onSinglePhotoChange(e, 2)" />
                </div>
              </div>
            </div>
          </div>

          <!-- Step 3: Contact Info -->
          <div v-else-if="step === 3" class="mb-6">
            <form class="flex flex-col gap-4">
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Contact First Name (Optional)</label>
                  <input v-model="step3Data.contactFirstName" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Contact Last Name (Optional)</label>
                  <input v-model="step3Data.contactLastName" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
              </div>
              
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email (Optional)</label>
                  <input v-model="step3Data.contactEmail" type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1"><span class="text-red-500">*</span> Contact Phone Number</label>
                  <div class="flex">
                    <div class="flex items-center px-3 py-2 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                      <img src="https://flagcdn.com/w20/us.png" alt="US" class="w-5 h-3 mr-2" />
                      <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <input v-model="step3Data.contactPhone" type="tel" placeholder="+1" class="flex-1 px-3 py-2 border border-gray-300 rounded-r-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" :class="{ 'border-red-500': showValidationErrors && validationErrors.step3.contactPhone }" />
                  </div>
                  <div v-if="showValidationErrors && validationErrors.step3.contactPhone" class="text-red-500 text-xs mt-1">{{ validationErrors.step3.contactPhone }}</div>
                </div>
              </div>
              
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Fax number (Optional)</label>
                  <input v-model="step3Data.faxNumber" type="tel" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Opening Date (Optional)</label>
                  <div class="relative">
                    <input 
                      v-model="step3Data.openingDate" 
                      type="text" 
                      placeholder="Select month" 
                      readonly
                      class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer bg-white"
                      @click="showMonthPicker = !showMonthPicker"
                    />
                    <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                    </svg>
                    
                    <!-- Month Picker Dropdown -->
                    <div v-if="showMonthPicker" class="absolute top-full left-0 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg z-50">
                      <div class="p-4">
                        <div class="flex items-center justify-between mb-4">
                          <button type="button" @click="currentYear--" class="p-1 hover:bg-gray-100 rounded">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                          </button>
                          <span class="font-semibold">{{ currentYear }}</span>
                          <button type="button" @click="currentYear++" class="p-1 hover:bg-gray-100 rounded">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                          </button>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                          <button 
                            v-for="(month, index) in months" 
                            :key="index"
                            type="button"
                            class="px-3 py-2 text-sm rounded hover:bg-gray-100 focus:outline-none focus:bg-blue-100"
                            @click="selectMonth(month, index)"
                          >
                            {{ month }}
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <!-- Step 4: About the Business -->
          <div v-else-if="step === 4" class="mb-6">
            <form class="flex flex-col gap-4">
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">
                    <span class="text-red-500">*</span> Business Category
                  </label>
                  <div class="relative">
                    <select v-model="step4Data.businessCategory" required class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white" :class="{ 'border-red-500': showValidationErrors && validationErrors.step4.businessCategory }">
                      <option 
                        v-for="category in businessCategories" 
                        :key="category.value" 
                        :value="category.value"
                      >
                        {{ category.label }}
                      </option>
                    </select>
                    <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <div v-if="showValidationErrors && validationErrors.step4.businessCategory" class="text-red-500 text-xs mt-1">{{ validationErrors.step4.businessCategory }}</div>
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">
                    <span class="text-red-500">*</span> Number of Employees
                  </label>
                  <input v-model="step4Data.numberOfEmployees" type="number" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" :class="{ 'border-red-500': showValidationErrors && validationErrors.step4.numberOfEmployees }" />
                  <div v-if="showValidationErrors && validationErrors.step4.numberOfEmployees" class="text-red-500 text-xs mt-1">{{ validationErrors.step4.numberOfEmployees }}</div>
                </div>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  <span class="text-red-500">*</span> Full Business Description
                </label>
                <textarea v-model="step4Data.fullBusinessDescription" required rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none" placeholder="Provide a detailed description of your business..." :class="{ 'border-red-500': showValidationErrors && validationErrors.step4.fullBusinessDescription }"></textarea>
                <div v-if="showValidationErrors && validationErrors.step4.fullBusinessDescription" class="text-red-500 text-xs mt-1">{{ validationErrors.step4.fullBusinessDescription }}</div>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  <span class="text-red-500">*</span> Brief Business Description
                </label>
                <textarea v-model="step4Data.briefBusinessDescription" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none" placeholder="Provide a brief summary of your business..." :class="{ 'border-red-500': showValidationErrors && validationErrors.step4.briefBusinessDescription }"></textarea>
                <div v-if="showValidationErrors && validationErrors.step4.briefBusinessDescription" class="text-red-500 text-xs mt-1">{{ validationErrors.step4.briefBusinessDescription }}</div>
              </div>
              
              <div class="mb-4">
                
                
                <!-- Additional Categories List -->
                <div v-if="step4Data.additionalCategories.length > 0" class="mt-1 space-y-3">
                  <div 
                    v-for="(additionalCategory, index) in step4Data.additionalCategories" 
                    :key="index"
                    class="flex items-start gap-3"
                  >
                    <div class="flex items-center justify-center w-8 h-8 bg-gray-100 rounded text-sm font-medium text-gray-600 mt-6">
                      #{{ index + 1 }}
                    </div>
                    
                    <div class="flex-1 flex gap-3">
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Additional Business Category (Optional)</label>
                        <div class="relative">
                          <select 
                            v-model="additionalCategory.category" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white"
                          >
                            <option value="">Select Category</option>
                            <option 
                              v-for="category in businessCategories.slice(1)" 
                              :key="category.value" 
                              :value="category.value"
                            >
                              {{ category.label }}
                            </option>
                          </select>
                          <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                          </svg>
                        </div>
                      </div>
                      
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-600 mb-1">List of Services/Products (Optional)</label>
                        <input 
                          v-model="additionalCategory.services" 
                          type="text" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                          placeholder="Enter services or products..."
                        />
                      </div>
                    </div>
                    
                    <button 
                      type="button" 
                      @click="removeAdditionalCategory(index)"
                      class="mt-6 p-2 text-gray-400 hover:text-red-500 transition-colors"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </div>
                <button 
                  type="button" 
                  @click="addAdditionalCategory" 
                  :disabled="step4Data.additionalCategories.length >= 5"
                  class="text-blue-600 mt-4 text-sm font-medium hover:text-blue-700 flex items-center gap-1 disabled:text-gray-400 disabled:cursor-not-allowed"
                >
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                  </svg>
                  Add additional category
                </button>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Working Hours</label>
                <div class="space-y-3">
                  <!-- Monday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Mon</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.monday" @click="toggleWorkingHoursDropdown('monday')" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white cursor-pointer">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.monday === 'open' || step4Data.workingHours.monday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.monday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.monday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.monday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.monday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.monday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.monday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.monday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.monday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Tuesday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Tue</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.tuesday" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.tuesday === 'open' || step4Data.workingHours.tuesday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.tuesday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.tuesday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.tuesday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.tuesday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.tuesday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.tuesday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.tuesday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.tuesday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Wednesday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Wed</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.wednesday" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.wednesday === 'open' || step4Data.workingHours.wednesday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.wednesday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.wednesday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.wednesday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.wednesday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.wednesday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.wednesday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.wednesday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.wednesday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Thursday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Thu</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.thursday" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.thursday === 'open' || step4Data.workingHours.thursday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.thursday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.thursday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.thursday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.thursday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.thursday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.thursday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.thursday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.thursday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Friday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Fri</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.friday" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.friday === 'open' || step4Data.workingHours.friday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.friday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.friday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.friday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.friday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.friday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.friday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.friday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.friday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Saturday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Sat</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.saturday" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.saturday === 'open' || step4Data.workingHours.saturday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.saturday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.saturday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.saturday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.saturday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.saturday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.saturday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.saturday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.saturday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Sunday -->
                  <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                    <span class="w-10 text-sm text-gray-700 font-medium">Sun</span>
                    <div class="relative flex-1 min-w-[140px]">
                      <select v-model="step4Data.workingHours.sunday" @click="toggleSundayDropdown" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white cursor-pointer">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="split">Split</option>
                        <option value="24hours">24 Hours</option>
                      </select>
                      <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                      </svg>
                      
                      <!-- Sunday Dropdown Options -->
                      <div v-if="showSundayDropdown" class="absolute top-full left-0 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg z-50">
                        <div class="py-1">
                          <button type="button" @click="selectSundayOption('open')" class="w-full px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Open</button>
                          <button type="button" @click="selectSundayOption('closed')" class="w-full px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Closed</button>
                          <button type="button" @click="selectSundayOption('split')" class="w-full px-3 py-2 text-left text-sm text-blue-600 hover:bg-blue-50">Split</button>
                          <button type="button" @click="selectSundayOption('24hours')" class="w-full px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">24 Hours</button>
                        </div>
                      </div>
                    </div>
                    <!-- Time picker for Open or Split -->
                    <div v-if="step4Data.workingHours.sunday === 'open' || step4Data.workingHours.sunday === 'split'" class="flex flex-col gap-2">
                      <!-- Single time range for Open -->
                      <div v-if="step4Data.workingHours.sunday === 'open'" class="flex items-center gap-2">
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.sunday.from"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <span class="text-gray-500 text-sm">to</span>
                        <input 
                          type="time" 
                          v-model="step4Data.timeSlots.sunday.to"
                          class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                      </div>
                      <!-- Split time ranges -->
                      <div v-if="step4Data.workingHours.sunday === 'split'" class="space-y-2">
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.sunday.splitFrom1"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.sunday.splitTo1"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                        <div class="flex items-center gap-2">
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.sunday.splitFrom2"
                            placeholder="From"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                          <span class="text-gray-500 text-sm">to</span>
                          <input 
                            type="time" 
                            v-model="step4Data.timeSlots.sunday.splitTo2"
                            placeholder="To"
                            class="px-2 py-1 border border-gray-300 rounded text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <!-- Step 5: Social -->
          <div v-else-if="step === 5" class="mb-6">
            <form class="flex flex-col gap-4">
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL (optional)</label>
                  <input v-model="step5Data.facebookUrl" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://facebook.com/yourbusiness" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">X (Twitter) URL (optional)</label>
                  <input v-model="step5Data.twitterUrl" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://twitter.com/yourbusiness" />
                </div>
              </div>
              
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL (optional)</label>
                  <input v-model="step5Data.linkedinUrl" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://linkedin.com/company/yourbusiness" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL (optional)</label>
                  <input v-model="step5Data.instagramUrl" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://instagram.com/yourbusiness" />
                </div>
              </div>
              
              <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[220px]">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Pinterest URL (optional)</label>
                  <input v-model="step5Data.pinterestUrl" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://pinterest.com/yourbusiness" />
                </div>
                <div class="flex-1 min-w-[220px]">
                  <!-- Empty space for layout balance -->
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </template>
    <template #footer>
      <div class="flex flex-col py-1 mx-6">
        <!-- Total Amount (only show on step 5) -->
        <div v-if="step === 5" class="flex justify-end items-center mb-4 pr-4">
          <span class="text-sm text-gray-600">Total amount: </span>
          <span class="font-semibold text-lg ml-1">57 credits</span>
        </div>
        
        <div class="flex justify-end ">
          <Button
            v-if="step > 1"
            type="secondary"
            :buttonText="'Back'"
            class="mr-2 text-xs px-4 py-2 rounded-md w-auto"
            @click="$emit('handleBack')"
          />
          <Button
            v-if="step === 1"
            type="primary"
            :buttonText="'Next Step'"
            :showIcon="true"
            iconPosition="right"
            iconName="arrow-right"
            class="text-xs px-4 py-2 rounded-md w-auto"
            @click="handleNextStep"
          />
          <Button
            v-else-if="step < 5"
            type="primary"
            :buttonText="'Next'"
            :showIcon="true"
            iconPosition="right"
            iconName="arrow-right"
            class="text-xs px-4 py-2 rounded-md w-auto"
            @click="handleNextStep"
          />
          <Button
            v-else
            type="primary"
            :buttonText="'Confirm and Pay'"
            :showIcon="true"
            iconPosition="left"
            iconName="lock"
            class="text-xs px-6 py-2 rounded-md w-auto bg-green-600 hover:bg-green-700"
            @click="$emit('handleFinalize')"
          />
        </div>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';
import Modal from '../common/Modal.vue';
import Button from '../common/Button.vue';
import Select from '../common/Select.vue';

const props = defineProps({
  modelValue: Boolean,
  step: {
    type: Number,
    default: 1
  }
});

const emit = defineEmits([
  'update:modelValue',
  'update:step',
  'handleCancel',
  'handleContinue',
  'handleFinalize',
  'handleBack'
]);

const logoInput = ref(null);
const photoInput1 = ref(null);
const photoInput2 = ref(null);
const photoInput3 = ref(null);

function revokeUrl(url) {
  if (url) URL.revokeObjectURL(url);
}

function onLogoChange(e) {
  const file = e.target.files[0];
  if (file) {
    if (step2Data.value.logoUrl) revokeUrl(step2Data.value.logoUrl);
    step2Data.value.logoFile = file;
    step2Data.value.logoUrl = URL.createObjectURL(file);
    step2Data.value.logoName = file.name;
  }
}
function onLogoDrop(e) {
  const file = e.dataTransfer.files[0];
  if (file) {
    if (step2Data.value.logoUrl) revokeUrl(step2Data.value.logoUrl);
    step2Data.value.logoFile = file;
    step2Data.value.logoUrl = URL.createObjectURL(file);
    step2Data.value.logoName = file.name;
  }
}

function onSinglePhotoChange(e, index) {
  const file = e.target.files[0];
  if (file) {
    // Clean up old URL if exists
    if (step2Data.value.photoUrls[index]) {
      revokeUrl(step2Data.value.photoUrls[index]);
    }
    
    // Ensure arrays are properly initialized
    if (!step2Data.value.photos) step2Data.value.photos = [];
    if (!step2Data.value.photoUrls) step2Data.value.photoUrls = [];
    
    // Set the file and URL at the specific index
    step2Data.value.photos[index] = file;
    step2Data.value.photoUrls[index] = URL.createObjectURL(file);
  }
}

function onSinglePhotoDrop(e, index) {
  const file = e.dataTransfer.files[0];
  if (file) {
    // Clean up old URL if exists
    if (step2Data.value.photoUrls[index]) {
      revokeUrl(step2Data.value.photoUrls[index]);
    }
    
    // Ensure arrays are properly initialized
    if (!step2Data.value.photos) step2Data.value.photos = [];
    if (!step2Data.value.photoUrls) step2Data.value.photoUrls = [];
    
    // Set the file and URL at the specific index
    step2Data.value.photos[index] = file;
    step2Data.value.photoUrls[index] = URL.createObjectURL(file);
  }
}

function removePhoto(index) {
  if (step2Data.value.photoUrls[index]) {
    revokeUrl(step2Data.value.photoUrls[index]);
  }
  
  // Remove the photo at the specific index and shift everything
  step2Data.value.photos.splice(index, 1);
  step2Data.value.photoUrls.splice(index, 1);
  
  // Reset the corresponding file input
  const inputs = [photoInput1, photoInput2, photoInput3];
  if (inputs[index]?.value) {
    inputs[index].value.value = '';
  }
}

function viewImage(url) {
  // Open image in new tab or modal
  window.open(url, '_blank');
}

function removeLogo() {
  if (step2Data.value.logoUrl) {
    revokeUrl(step2Data.value.logoUrl);
  }
  step2Data.value.logoFile = null;
  step2Data.value.logoUrl = '';
  step2Data.value.logoName = '';
  // Reset the file input
  if (logoInput.value) {
    logoInput.value.value = '';
  }
}

onBeforeUnmount(() => {
  if (step2Data.value.logoUrl) revokeUrl(step2Data.value.logoUrl);
  (step2Data.value.photoUrls || []).forEach(revokeUrl);
});

// Sample data for each step
const step1Data = ref({
  businessName: '',
  businessWebsite: '',
  country: '',
  city: '',
  state: '',
  zip: '',
  address1: '',
  address2: ''
});

const step2Data = ref({
  logoName: '',
  logoFile: null,
  logoUrl: '',
  photos: [],
  photoUrls: []
});

const step3Data = ref({
  contactFirstName: '',
  contactLastName: '',
  contactEmail: '',
  contactPhone: '',
  faxNumber: '',
  openingDate: ''
});

const step4Data = ref({
  businessCategory: '',
  numberOfEmployees: '',
  fullBusinessDescription: '',
  briefBusinessDescription: '',
  additionalCategories: [], // Array to store multiple additional categories
  workingHours: {
    monday: 'open',
    tuesday: 'closed',
    wednesday: 'closed',
    thursday: 'closed',
    friday: 'closed',
    saturday: 'open',
    sunday: 'split'
  },
  timeSlots: {
    monday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    tuesday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    wednesday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    thursday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    friday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    saturday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    },
    sunday: { 
      from: '09:00', 
      to: '17:00',
      splitFrom1: '09:00',
      splitTo1: '12:00',
      splitFrom2: '13:00',
      splitTo2: '17:00'
    }
  }
});

const step5Data = ref({
  facebookUrl: '',
  twitterUrl: '',
  linkedinUrl: '',
  instagramUrl: '',
  pinterestUrl: ''
});

// Validation state
const validationErrors = ref({
  step1: {},
  step2: {},
  step3: {},
  step4: {},
  step5: {}
});

const showValidationErrors = ref(false);

// Month picker variables
const showMonthPicker = ref(false);
const currentYear = ref(new Date().getFullYear());
const months = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

// Step 4 variables
const showAdditionalCategory = ref(false);
const showSundayDropdown = ref(false);

// Business categories array
const businessCategories = [
  { value: '', label: 'Select Category' },
  { value: 'restaurant', label: 'Restaurant' },
  { value: 'retail', label: 'Retail' },
  { value: 'healthcare', label: 'Healthcare' },
  { value: 'automotive', label: 'Automotive' },
  { value: 'professional-services', label: 'Professional Services' },
  { value: 'home-services', label: 'Home Services' },
  { value: 'beauty-spa', label: 'Beauty & Spa' },
  { value: 'fitness', label: 'Fitness' },
  { value: 'education', label: 'Education' },
  { value: 'real-estate', label: 'Real Estate' },
  { value: 'technology', label: 'Technology' },
  { value: 'finance', label: 'Finance & Banking' },
  { value: 'legal', label: 'Legal Services' },
  { value: 'entertainment', label: 'Entertainment' },
  { value: 'travel', label: 'Travel & Tourism' },
  { value: 'manufacturing', label: 'Manufacturing' },
  { value: 'construction', label: 'Construction' },
  { value: 'agriculture', label: 'Agriculture' },
  { value: 'other', label: 'Other' }
];

// Working hours options
const workingHoursOptions = [
  { value: 'open', label: 'Open' },
  { value: 'closed', label: 'Closed' },
  { value: 'split', label: 'Split' },
  { value: '24hours', label: '24 Hours' }
];

// Helper function for URL validation
const isValidUrl = (string) => {
  try {
    const url = new URL(string);
    return url.protocol === 'http:' || url.protocol === 'https:';
  } catch (_) {
    return false;
  }
};

// Validation functions
const validateStep1 = () => {
  const errors = {};
  
  if (!step1Data.value.businessName?.trim()) {
    errors.businessName = 'Business Name is required';
  }
  
  // Enhanced URL validation
  if (!step1Data.value.businessWebsite?.trim()) {
    errors.businessWebsite = 'Business Website URL is required';
  } else if (!isValidUrl(step1Data.value.businessWebsite.trim())) {
    errors.businessWebsite = 'Please enter a valid URL (e.g., https://example.com)';
  }
  
  if (!step1Data.value.country?.trim()) {
    errors.country = 'Country is required';
  }
  if (!step1Data.value.city?.trim()) {
    errors.city = 'Town / City is required';
  }
  if (!step1Data.value.state?.trim()) {
    errors.state = 'State / County / Region is required';
  }
  if (!step1Data.value.zip?.trim()) {
    errors.zip = 'Zip / PostCode is required';
  }
  if (!step1Data.value.address1?.trim()) {
    errors.address1 = 'Address Line 1 is required';
  }
  
  validationErrors.value.step1 = errors;
  return Object.keys(errors).length === 0;
};

const validateStep2 = () => {
  // Step 2 has no required fields based on the screenshots
  validationErrors.value.step2 = {};
  return true;
};

const validateStep3 = () => {
  const errors = {};
  
  if (!step3Data.value.contactPhone?.trim()) {
    errors.contactPhone = 'Contact Phone Number is required';
  }
  
  validationErrors.value.step3 = errors;
  return Object.keys(errors).length === 0;
};

const validateStep4 = () => {
  const errors = {};
  
  if (!step4Data.value.businessCategory?.trim()) {
    errors.businessCategory = 'Business Category is required';
  }
  if (!step4Data.value.numberOfEmployees?.toString().trim()) {
    errors.numberOfEmployees = 'Number of Employees is required';
  }
  if (!step4Data.value.fullBusinessDescription?.trim()) {
    errors.fullBusinessDescription = 'Full Business Description is required';
  }
  if (!step4Data.value.briefBusinessDescription?.trim()) {
    errors.briefBusinessDescription = 'Brief Business Description is required';
  }
  
  validationErrors.value.step4 = errors;
  return Object.keys(errors).length === 0;
};

const validateStep5 = () => {
  // Step 5 has no required fields based on the screenshots
  validationErrors.value.step5 = {};
  return true;
};

const handleNextStep = () => {
  showValidationErrors.value = true;
  
  let isValid = false;
  
  switch (props.step) {
    case 1:
      isValid = validateStep1();
      break;
    case 2:
      isValid = validateStep2();
      break;
    case 3:
      isValid = validateStep3();
      break;
    case 4:
      isValid = validateStep4();
      break;
    case 5:
      isValid = validateStep5();
      break;
    default:
      isValid = true;
  }
  
  if (isValid) {
    emit('handleNext');
  }
};

// Month picker methods
const selectMonth = (month, index) => {
  // Format: MM-YYYY (e.g., 10-2025)
  const monthNumber = (index + 1).toString().padStart(2, '0');
  step3Data.value.openingDate = `${monthNumber}-${currentYear.value}`;
  showMonthPicker.value = false;
};

// Step 4 methods
const toggleSundayDropdown = () => {
  showSundayDropdown.value = !showSundayDropdown.value;
};

const selectSundayOption = (option) => {
  step4Data.value.workingHours.sunday = option;
  showSundayDropdown.value = false;
};

// Additional categories methods
const addAdditionalCategory = () => {
  if (step4Data.value.additionalCategories.length < 5) {
    step4Data.value.additionalCategories.push({
      category: '',
      services: ''
    });
  }
};

const removeAdditionalCategory = (index) => {
  step4Data.value.additionalCategories.splice(index, 1);
};

// Working hours methods
const toggleWorkingHoursDropdown = (day) => {
  // This can be expanded if needed for specific day logic
  console.log(`Toggle working hours for ${day}`);
};

// Reset validation state
const resetValidation = () => {
  validationErrors.value = {
    step1: {},
    step2: {},
    step3: {},
    step4: {},
    step5: {}
  };
  showValidationErrors.value = false;
};

// Watch modal visibility to reset validation when modal opens
watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    resetValidation();
  }
});

// Clear validation errors when user types
const clearFieldError = (step, field) => {
  if (validationErrors.value[`step${step}`] && validationErrors.value[`step${step}`][field]) {
    delete validationErrors.value[`step${step}`][field];
  }
};

// Watch for changes in form fields to clear errors
watch(() => step1Data.value.businessName, () => clearFieldError(1, 'businessName'));
watch(() => step1Data.value.businessWebsite, () => clearFieldError(1, 'businessWebsite'));
watch(() => step1Data.value.country, () => clearFieldError(1, 'country'));
watch(() => step1Data.value.city, () => clearFieldError(1, 'city'));
watch(() => step1Data.value.state, () => clearFieldError(1, 'state'));
watch(() => step1Data.value.zip, () => clearFieldError(1, 'zip'));
watch(() => step1Data.value.address1, () => clearFieldError(1, 'address1'));

watch(() => step3Data.value.contactPhone, () => clearFieldError(3, 'contactPhone'));

watch(() => step4Data.value.businessCategory, () => clearFieldError(4, 'businessCategory'));
watch(() => step4Data.value.numberOfEmployees, () => clearFieldError(4, 'numberOfEmployees'));
watch(() => step4Data.value.fullBusinessDescription, () => clearFieldError(4, 'fullBusinessDescription'));
watch(() => step4Data.value.briefBusinessDescription, () => clearFieldError(4, 'briefBusinessDescription'));

// Clear validation errors when step changes
watch(() => props.step, () => {
  showValidationErrors.value = false;
});
</script>

<style scoped>
.logo-container:hover .hover-overlay {
  opacity: 1 !important;
}

.hover-overlay {
  opacity: 0;
  transition: opacity 0.2s ease-in-out;
}

.logo-container:hover .hover-overlay {
  opacity: 1;
}

.photo-container:hover .photo-hover-overlay {
  opacity: 1 !important;
}

.photo-hover-overlay {
  opacity: 0;
  transition: opacity 0.2s ease-in-out;
}

.photo-container:hover .photo-hover-overlay {
  opacity: 1;
}
</style>
