<template>
  <Modal
    v-model="isOpen"
    :size="isMobile ? 'full' : '5xl'"
    title="Folder Settings"
    :closable="true"
    class="bg-[#131327]"
    @close="handleClose"
  >
    <div class="flex flex-col lg:flex-row h-[85vh] lg:h-[80vh] overflow-hidden -m-6 bg-[#131327]">
      <!-- Mobile Tab Navigation -->
      <div v-if="isMobile" class="flex overflow-x-auto bg-gray-50 sticky top-0 z-10">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="scrollToSection(tab.id)"
          :class="[
            'flex items-center px-4 py-3 text-sm whitespace-nowrap  transition-colors',
            activeTab === tab.id
              ? 'text-blue-600 bg-white border-blue-600 font-medium'
              : 'text-gray-600 border-transparent hover:text-gray-900'
          ]"
        >
          <component :is="tab.icon" class="w-4 h-4 mr-2" />
          <span>{{ tab.name }}</span>
          <span v-if="tab.beta" class="ml-2 bg-purple-100 text-purple-700 text-[10px] px-1.5 py-0.5 rounded font-semibold">
            beta
          </span>
        </button>
      </div>

      <!-- Desktop Sidebar -->
      <div v-if="!isMobile" class="w-52 xl:w-64 bg-[#131327] mt-4  overflow-y-auto flex-shrink-0">
        <button 
          v-for="tab in tabs"
          :key="tab.id"
          @click="scrollToSection(tab.id)"
          :class="[
            'w-full flex items-center px-4 py-3 text-lg border-l-3 transition-colors text-left',
            activeTab === tab.id
              ? 'text-[#FFFFFF] bg-[#131327] border-purple-600  font-medium'
              : 'text-gray-600  hover:text-[#FFFFFF] border-transparent'
          ]"
        >
          <component :is="tab.icon" :class="['w-4 h-4 mr-2', activeTab === tab.id ? 'opacity-100' : 'opacity-60']" />
          <span>{{ tab.name }}</span>
          <span v-if="tab.beta" class="ml-auto bg-purple-100 text-purple-700 text-[10px] px-1.5 py-0.5 rounded font-semibold">
            beta
          </span>
        </button>
      </div>

      <!-- Right Content Area -->
      <div class="flex-1 overflow-y-auto" ref="scrollContainer" @scroll="handleScroll">
        <form @submit.prevent="handleSubmit" class="p-4 sm:p-6 lg:p-8">
          <!-- All sections in one scrollable container -->
          <div class="space-y-8">
            <!-- General Section -->
            <div id="general" class="scroll-mt-3">
              <h2 class="text-lg font-semibold text-[#FFFFFF] uppercase tracking-wider mb-4">GENERAL</h2>
              
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Folder name</label>
                  <input  style="border: .5px solid #B0B0B0;"
                    v-model="formData.folder_name" 
                    type="text" 
                    placeholder="Folder name"
                    :class="[
                      'w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm',
                      (props.selectedFolderData && props.selectedFolderData.id) ? 'bg-[#131327] cursor-not-allowed' : 'focus:ring-2 '
                    ]"
                    :disabled="props.selectedFolderData && props.selectedFolderData.id"
                    :readonly="props.selectedFolderData && props.selectedFolderData.id"
                  >
                    <p v-if="props.errors?.folder_name" class="mt-1 text-sm text-red-600">
                    {{ props.errors.folder_name[0] }}
                  </p>

                </div>

                <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Domain</label>
                  <input  style="border: .5px solid #B0B0B0;"
                    v-model="formData.domain" 
                    type="text" 
                    placeholder="Domain"
                    class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                  >
                </div>

                <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                    Website purpose <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                  </label>
                  <input  style="border: .5px solid #B0B0B0;"
                    v-model="formData.websitePurpose" 
                    type="text" 
                    placeholder="Website purpose"
                    class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                  >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Niche <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <input  style="border: .5px solid #B0B0B0;"
                      v-model="formData.niche" 
                      type="text" 
                      placeholder="Niche"
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Default audience <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <input  style="border: .5px solid #B0B0B0;"
                      v-model="formData.defaultAudience" 
                      type="text" 
                      placeholder="Default audience"
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm "
                    >
                  </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Search intent <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <select 
                      v-model="formData.searchIntent" 
                    
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm "
                    >
                      <option value="commercial">Commercial</option>
                      <option value="informational">Informational</option>
                      <option value="transactional">Transactional</option>
                      <option value="navigational">Navigational</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Business intent <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <input  style="border: .5px solid #B0B0B0;"
                      v-model="formData.businessIntent" 
                      type="text" 
                      placeholder="Business intent"
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Business background</label>
                  <textarea 
                    v-model="formData.companyBackground" 
                    placeholder="Business background"
                    rows="6"
                    class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                  ></textarea>
                </div>
              </div>
            </div>

            <!-- Writing Section -->
            <div id="writing" class="scroll-mt-4">
              <h2 class="text-sm font-semibold text-[#FFFFFF] uppercase tracking-wider mb-4">WRITING</h2>
              
              <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 ">
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Language</label>
                    <select 
                      v-model="formData.language" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="en-US text-[#FFFFFF]">English (US)</option>
                      <option value="en-GB text-[#FFFFFF]">English (UK)</option>
                      <!-- <option value="es">Spanish</option>
                      <option value="fr">French</option> -->
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Voice</label>
                    <select 
                      v-model="formData.voice" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="professional">Professional</option>
                      <option value="casual">Casual</option>
                      <option value="friendly">Friendly</option>
                      <option value="formal">Formal</option>
                    </select>
                  </div>
                  <!-- <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Point of view</label>
                    <select 
                      v-model="formData.pointOfView" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="third">Third person</option>
                      <option value="first">First person</option>
                      <option value="second">Second person</option>
                    </select>
                  </div> -->
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Reading level <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <select 
                      v-model="formData.readingLevel" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="professional">Professional</option>
                      <option value="college">College</option>
                      <option value="high-school">High School</option>
                      <option value="middle-school">Middle School</option>
                    </select>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                  <!-- <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Act as who? <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <input  style="border: .5px solid #B0B0B0;"
                      v-model="formData.actAsWho" 
                      type="text" 
                      placeholder="Act as who?"
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                  </div> -->

                  <!-- <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Content length</label>
                    <select 
                      v-model="formData.contentLength" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="optimized">Optimized</option>
                      <option value="short">Short</option>
                      <option value="medium">Medium</option>
                      <option value="long">Long</option>
                    </select>
                  </div> -->
                </div>

                <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                      Writing style <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                    </label>
                    <input  style="border: .5px solid #B0B0B0;"
                      v-model="formData.writingStyle" 
                      type="text" 
                      placeholder="Writing style"
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">FAQ Section</label>
                    <select 
                      v-model="formData.faqSection" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="long">Long FAQ</option>
                      <option value="short">Short FAQ</option>
                      <option value="none">No FAQ</option>
                    </select>
                  </div>
                </div> -->

                <!-- <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-3">Writing options</label>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center space-x-2 cursor-pointer">
                      <input  style="border: .5px solid #B0B0B0;"
                        type="checkbox" 
                        v-model="formData.generateMetaData" 
                        class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                      >
                      <span class="text-sm text-[#FFFFFF]">
                        Generate meta data <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                      </span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                      <input  style="border: .5px solid #B0B0B0;"
                        type="checkbox" 
                        v-model="formData.disableFinalThoughts" 
                        class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                      >
                      <span class="text-sm text-[#FFFFFF]">
                        Disable Final Thoughts <component :is="InfoIcon" class="inline-block w-4 h-4 text-gray-400 ml-1" />
                      </span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                      <input  style="border: .5px solid #B0B0B0;"
                        type="checkbox" 
                        v-model="formData.includeTOC" 
                        class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                      >
                      <span class="text-sm text-[#FFFFFF]">Include table of contents</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                      <input  style="border: .5px solid #B0B0B0;"
                        type="checkbox" 
                        v-model="formData.boldFocusTerms" 
                        class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                      >
                      <span class="text-sm text-[#FFFFFF]">Bold Focus Terms in AI Content</span>
                    </label>
                  </div>
                </div> -->
              </div>
            </div>

            <!-- Terms to Exclude Section -->
            <div id="terms_to_exclude" class="scroll-mt-4">
              <h2 class="text-sm font-semibold text-[#FFFFFF] uppercase tracking-wider mb-4">TERMS TO EXCLUDE</h2>
              <p class="text-sm text-gray-600 mb-4">AI will try to write without using these terms</p>
              
              <div>
                <input  style="border: .5px solid #B0B0B0;"
                  v-model="newTerm"
                  @keyup.enter="addTerm"
                  type="text" 
                  placeholder="Enter term(s) and phrase(s), separated by commas, and hit enter."
                  class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                >
                <div class="flex flex-wrap gap-2 mt-3">
                  <span 
                    v-for="(term, index) in formData.termsToExclude" 
                    :key="index" 
                    class="inline-flex items-center px-2.5 py-1 bg-gray-200 text-[#FFFFFF] text-sm rounded"
                  >
                    {{ term }}
                    <button 
                      type="button" 
                      @click="removeTerm(index)" 
                      class="ml-1.5 text-gray-500 hover:text-red-500 focus:outline-none"
                    >
                      ×
                    </button>
                  </span>
                </div>
              </div>
            </div>

            <!-- Images Section -->
            <!-- <div id="images" class="scroll-mt-4">
              <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">IMAGES</h2>
              
              <div class="space-y-4">
                <div class="space-y-3">
                  <label class="flex items-center space-x-3 cursor-pointer">
                    <input  style="border: .5px solid #B0B0B0;"
                      type="checkbox" 
                      v-model="formData.generateHeroImage"
                      class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                    >
                    <span class="text-sm text-[#FFFFFF]">Generate an article hero image</span>
                  </label>
                  <label class="flex items-center space-x-3 cursor-pointer">
                    <input  style="border: .5px solid #B0B0B0;"
                      type="checkbox" 
                      v-model="formData.generateH2Images"
                      class="rounded border-gray-300 bg-[#131327] text-[#FFFFFF] text-blue-600 focus:ring-blue-500"
                    >
                    <span class="text-sm text-[#FFFFFF]">Generate one image per H2 section</span>
                  </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-[#FFFFFF] mb-1">Aspect ratio</label>
                    <select 
                      v-model="formData.imageAspectRatio" 
                      class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                    >
                      <option value="8:3">Article image (8:3)</option>
                      <option value="16:9">Widescreen (16:9)</option>
                      <option value="4:3">Standard (4:3)</option>
                      <option value="1:1">Square (1:1)</option>
                    </select>
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-[#FFFFFF] mb-1">
                    AI Image Generation Prompt 
                    <span class="bg-purple-100 text-purple-700 text-[10px] px-1.5 py-0.5 rounded font-semibold ml-1">beta</span>
                  </label>
                  <textarea 
                    v-model="formData.imagePrompt" 
                    placeholder="Enter AI Image Generation Prompt"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                  ></textarea>
                </div>
              </div>
            </div> -->
            <!-- Company Info Section -->
            <div id="company_info" class="scroll-mt-4">
              <h2 class="text-sm font-semibold text-[#FFFFFF] uppercase tracking-wider mb-4">BUSINESS INFO</h2>
              
              <div class="bg-[#131327] border-gray-200 rounded-lg">
                <div 
                  v-for="field in companyInfoFields" 
                  :key="field.key"
                  class="flex flex-col sm:flex-row sm:items-center p-4 gap-4"
                >
                  <label class="text-sm font-medium text-[#FFFFFF] sm:w-32 flex-shrink-0">
                    {{ field.label }}
                  </label>
                  <!-- <div class="hidden sm:block w-px h-8 bg-gray-200"></div> -->
                  <input  style="border: .5px solid #B0B0B0;"
                    v-model="formData.companyInfo[field.key]"
                    :type="field.type || 'text'"
                    :placeholder="`Enter ${field.label.toLowerCase()}`"
                    class="flex-1 px-3 py-2 border border-gray-300 bg-[#131327] text-[#FFFFFF] rounded-md text-sm focus:ring-2 "
                  >
                </div>
              </div>
            </div>
          </div>

          <!-- Form Actions - Fixed at bottom on mobile -->
          <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t sticky bottom-0 bg-[#131327] pb-4 sm:pb-0 sm:relative">
            <button 
              type="button" 
              class="w-full sm:w-auto btn btn-danger px-6 py-2.5 text-[#FFFFFF] text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors"
              @click="handleClose"
            >
              Cancel
            </button>
            <button 
              :disabled="apiProcessing==true"
              type="submit" 
              class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors"
            >
              Update settings
            </button>
          </div>
        </form>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue'
import Modal from '../../common/Modal.vue'
import { useAuthStore } from '../../../store/auth'

// Icons as components
const GearIcon = {
  template: `<svg viewBox="0 0 512 512"><path fill="currentColor" d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/></svg>`
}

const FeatherIcon = {
  template: `<svg viewBox="0 0 512 512"><path fill="currentColor" d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z"/></svg>`
}

const XmarkIcon = {
  template: `<svg viewBox="0 0 448 512"><path fill="currentColor" d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm79 143c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>`
}

const ImageIcon = {
  template: `<svg viewBox="0 0 512 512"><path fill="currentColor" d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/></svg>`
}

const LinkIcon = {
  template: `<svg viewBox="0 0 576 512"><path fill="currentColor" d="M0 256C0 167.6 71.6 96 160 96h64c17.7 0 32 14.3 32 32s-14.3 32-32 32H160c-53 0-96 43-96 96s43 96 96 96h64c17.7 0 32 14.3 32 32s-14.3 32-32 32H160C71.6 416 0 344.4 0 256zm576 0c0 88.4-71.6 160-160 160H352c-17.7 0-32-14.3-32-32s14.3-32 32-32h64c53 0 96-43 96-96s-43-96-96-96H352c-17.7 0-32-14.3-32-32s14.3-32 32-32h64c88.4 0 160 71.6 160 160zM192 224H384c17.7 0 32 14.3 32 32s-14.3 32-32 32H192c-17.7 0-32-14.3-32-32s14.3-32 32-32z"/></svg>`
}

const BuildingIcon = {
  template: `<svg viewBox="0 0 384 512"><path fill="currentColor" d="M48 0C21.5 0 0 21.5 0 48V464c0 26.5 21.5 48 48 48h96V432c0-26.5 21.5-48 48-48s48 21.5 48 48v80h96c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48H48zM64 112c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V112zM80 224c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V240c0-8.8-7.2-16-16-16H80zm80-112c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H176c-8.8 0-16-7.2-16-16V112zM176 224c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V240c0-8.8-7.2-16-16-16H176zm80-112c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H272c-8.8 0-16-7.2-16-16V112zM272 224c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V240c0-8.8-7.2-16-16-16H272z"/></svg>`
}

const WordPressIcon = {
  template: `<svg viewBox="0 0 512 512"><path fill="currentColor" d="M61.7 169.4l101.5 278C92.2 413 43.3 340.2 43.3 256c0-30.9 6.6-60.1 18.4-86.6zm337.9 75.9c0-26.3-9.4-44.5-17.5-58.7-10.8-17.5-20.9-32.4-20.9-49.9 0-19.6 14.8-37.8 35.7-37.8.9 0 1.8.1 2.8.2-37.9-34.7-88.3-55.9-143.7-55.9-74.3 0-139.7 38.1-177.8 95.9 5 .2 9.7.3 13.7.3 22.2 0 56.7-2.7 56.7-2.7 11.5-.7 12.8 16.2 1.4 17.5 0 0-11.5 1.3-24.3 2l77.5 230.4L249.8 247l-33.1-90.8c-11.5-.7-22.3-2-22.3-2-11.5-.7-10.1-18.2 1.3-17.5 0 0 35.1 2.7 56 2.7 22.2 0 56.7-2.7 56.7-2.7 11.5-.7 12.8 16.2 1.4 17.5 0 0-11.5 1.3-24.3 2l76.9 228.7 21.2-70.9c9-29.4 16-50.5 16-68.7zm-139.9 29.3l-63.8 185.5c19.1 5.6 39.2 8.7 60.1 8.7 24.8 0 48.5-4.3 70.6-12.1-.6-.9-1.1-1.9-1.5-2.9l-65.4-179.2zm183-120.7c.9 6.8 1.4 14 1.4 21.9 0 21.6-4 45.8-16.2 76.2l-65 187.9C426.2 403 468.7 334.5 468.7 256c0-37-9.4-71.8-26-102.1zM504 256c0 136.8-111.3 248-248 248C119.2 504 8 392.7 8 256 8 119.2 119.2 8 256 8c136.7 0 248 111.2 248 248zm-11.4 0c0-130.5-106.2-236.6-236.6-236.6C125.5 19.4 19.4 125.5 19.4 256S125.6 492.6 256 492.6c130.5 0 236.6-106.1 236.6-236.6z"/></svg>`
}

const ShopifyIcon = {
  template: `<svg viewBox="0 0 448 512"><path fill="currentColor" d="M388.32,104.1a4.66,4.66,0,0,0-4.4-4c-2,0-37.23-.8-37.23-.8s-21.61-20.82-29.62-28.83V503.2L442.76,472S388.72,106.5,388.32,104.1ZM288.65,70.47a116.67,116.67,0,0,0-7.21-17.61C271,32.85,255.42,22,237,22a15,15,0,0,0-4,.4c-.4-.8-1.2-1.2-1.6-2C223.4,11.63,213,7.63,200.58,8c-24,.8-48,18-67.25,48.83-13.61,21.62-24,48.84-26.82,70.06-27.62,8.4-46.83,14.41-47.23,14.81-14,4.4-14.41,4.8-16,18-1.2,10-38,291.82-38,291.82L307.86,504V65.67a41.66,41.66,0,0,0-4.4.4S297.86,67.67,288.65,70.47ZM233.41,87.69c-16,4.8-33.63,10.4-50.84,15.61,4.8-18.82,14.41-37.63,25.62-50,4.4-4.4,10.41-9.61,17.21-12.81C232.21,54.86,233.81,74.48,233.41,87.69ZM200.58,24.44A27.49,27.49,0,0,1,215,28c-6.4,3.2-12.81,8.41-18.81,14.41-15.21,16.42-26.82,42-31.62,66.45-14.42,4.41-28.83,8.81-42,12.81C131.33,83.28,163.75,25.24,200.58,24.44ZM154.15,244.61c1.6,25.61,69.25,31.22,73.25,91.66,2.8,47.64-25.22,80.06-65.65,82.47-48.83,3.2-75.65-25.62-75.65-25.62l10.4-44s26.82,20.42,48.44,18.82c14-.8,19.22-12.41,18.81-20.42-2-33.62-57.24-31.62-60.84-86.86-3.2-46.44,27.22-93.27,94.47-97.68,26-1.6,39.23,4.81,39.23,4.81L221.4,225.39s-17.21-8-37.63-6.4C154.15,221,153.75,239.8,154.15,244.61ZM249.42,82.88c0-12-1.6-29.22-7.21-43.63,18.42,3.6,27.22,24,31.23,36.43Q262.63,78.68,249.42,82.88Z"/></svg>`
}

const InfoIcon = {
  template: `<svg viewBox="0 0 512 512"><path fill="currentColor" d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8V248c0-13.3-10.7-24-24-24H216c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64H216zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/></svg>`
}

const WandIcon = {
  template: `<svg viewBox="0 0 576 512"><path fill="currentColor" d="M234.7 42.7L197 56.8c-3 1.1-5 4-5 7.2s2 6.1 5 7.2l37.7 14.1L248.8 123c1.1 3 4 5 7.2 5s6.1-2 7.2-5l14.1-37.7L315 71.2c3-1.1 5-4 5-7.2s-2-6.1-5-7.2L277.3 42.7 263.2 5c-1.1-3-4-5-7.2-5s-6.1 2-7.2 5L234.7 42.7zM46.1 395.4c-18.7 18.7-18.7 49.1 0 67.9l34.6 34.6c18.7 18.7 49.1 18.7 67.9 0L529.9 116.5c18.7-18.7 18.7-49.1 0-67.9L495.3 14.1c-18.7-18.7-49.1-18.7-67.9 0L46.1 395.4zM484.6 82.6l-105 105-23.3-23.3 105-105 23.3 23.3zM7.5 117.2C3 118.9 0 123.2 0 128s3 9.1 7.5 10.8L64 160l21.2 56.5c1.7 4.5 6 7.5 10.8 7.5s9.1-3 10.8-7.5L128 160l56.5-21.2c4.5-1.7 7.5-6 7.5-10.8s-3-9.1-7.5-10.8L128 96 106.8 39.5C105.1 35 100.8 32 96 32s-9.1 3-10.8 7.5L64 96 7.5 117.2zm352 256c-4.5 1.7-7.5 6-7.5 10.8s3 9.1 7.5 10.8L416 416l21.2 56.5c1.7 4.5 6 7.5 10.8 7.5s9.1-3 10.8-7.5L480 416l56.5-21.2c4.5-1.7 7.5-6 7.5-10.8s-3-9.1-7.5-10.8L480 352l-21.2-56.5c-1.7-4.5-6-7.5-10.8-7.5s-9.1 3-10.8 7.5L416 352l-56.5 21.2z"/></svg>`
}

const TrashIcon = {
  template: `<svg viewBox="0 0 448 512"><path fill="currentColor" d="M177.7 32l92.5 0c5.5 0 10.6 2.8 13.6 7.5L299.1 64 148.9 64l15.3-24.5c2.9-4.7 8.1-7.5 13.6-7.5zM336.9 64L311 22.6C302.2 8.5 286.8 0 270.3 0L177.7 0C161.2 0 145.8 8.5 137 22.6L111.1 64 64.1 64 32 64 16 64C7.2 64 0 71.2 0 80s7.2 16 16 16l18.3 0L59.8 452.6C62.1 486.1 90 512 123.6 512l200.8 0c33.6 0 61.4-25.9 63.8-59.4L413.7 96 432 96c8.8 0 16-7.2 16-16s-7.2-16-16-16l-16 0-32.1 0-47.1 0zm44.8 32L356.3 450.3C355.1 467 341.2 480 324.4 480l-200.8 0c-16.8 0-30.7-13-31.9-29.7L66.4 96l315.3 0z"/></svg>`
}

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  errors: {
    type: Object
  },
  selectedFolderData: {
    type: Object
  },
  reset:{
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'save'])

// Reactive state
const isOpen = ref(props.modelValue)
const activeTab = ref('general')
const newTerm = ref('')
const isMobile = ref(false)
const scrollContainer = ref(null)
const isScrolling = ref(false)
const auth = useAuthStore()
// Check if mobile
const checkMobile = () => {
  isMobile.value = window.innerWidth < 768
}
const apiProcessing = ref(false)
// Scroll to section
const scrollToSection = (sectionId) => {
  const section = document.getElementById(sectionId)
  const container = scrollContainer.value

  if (section && container) {
    isScrolling.value = true
    activeTab.value = sectionId

    const targetScrollTop = section.offsetTop - 20 // adjust for padding/spacing

    container.scrollTo({
      top: targetScrollTop,
      behavior: 'smooth'
    })

    setTimeout(() => {
      isScrolling.value = false
    }, 500)
  }
}


// Handle scroll to update active section
const handleScroll = () => {
  if (isScrolling.value || !scrollContainer.value) return;

  const scrollTop = scrollContainer.value.scrollTop;
  let currentSection = tabs[0].id;

  for (const tab of tabs) {
    const section = document.getElementById(tab.id);
    if (section) {
      // Get the section's offsetTop relative to the scroll container
      const sectionTop = section.offsetTop;
      if (scrollTop >= sectionTop - 40) { // 40px as a buffer for headers
        currentSection = tab.id;
      }
    }
  }

  if (currentSection !== activeTab.value) {
    activeTab.value = currentSection;
  }
};

onMounted(() => {
  checkMobile()
  window.addEventListener('resize', checkMobile)
})

onUnmounted(() => {
  window.removeEventListener('resize', checkMobile)
})

// Watch for prop changes
watch(() => props.modelValue, (newValue) => {
    apiProcessing.value = false
  isOpen.value = newValue
})
watch(() => props.reset, (newValue) => {
  if(newValue == true){
    apiProcessing.value = false
    resetForm()
  }
})
watch(
  () => props.errors,
  (newErrors) => {
    if (newErrors && Object.keys(newErrors).length > 0) {
      apiProcessing.value = false
      return
    }

    if (newErrors === null) {
      resetForm()
      handleClose()
    }
  },
  { deep: true }
)

watch(
  () => props.selectedFolderData,
  (data) => {
    if (data) {
      mapApiToForm(data)
    } else {
      resetForm()
    }
  },
  { deep: true }
)

// Tab configuration
const tabs = [
  { id: 'general', name: 'General', icon: GearIcon },
  { id: 'writing', name: 'Writing', icon: FeatherIcon },
  { id: 'terms_to_exclude', name: 'Terms to exclude', icon: XmarkIcon },
  // { id: 'images', name: 'Images', icon: ImageIcon },
  // { id: 'links_to_include', name: 'Links to include', icon: LinkIcon },
  { id: 'company_info', name: 'Business Info', icon: BuildingIcon, beta: false },
]

// Business info fields
const companyInfoFields = [
  { key: 'companyName', label: 'Business Name' },
  { key: 'website', label: 'Website' },
  // { key: 'targetUrl', label: 'Target URL' },
  // { key: 'gbpUrl', label: 'GBP URL' },
  { key: 'address', label: 'Address' },
  { key: 'companyEmail', label: 'Business Email', type: 'email' },
  { key: 'companyPhone', label: 'Business Phone', type: 'tel' },
  { key: 'contactName', label: 'Contact Name' },
  { key: 'contactEmail', label: 'Contact Email', type: 'email' },
  { key: 'contactPhone', label: 'Contact Phone', type: 'tel' }
]

// Form data

const initialFormState = () => ({
  id: '',
  folder_name: '',
  domain: auth.user.project_url ?? '',
  websitePurpose: '',
  niche: '',
  defaultAudience: '',
  searchIntent: '',
  businessIntent: '',
  companyBackground: '',
  language: '',
  voice: '',
  pointOfView: '',
  actAsWho: '',
  readingLevel: '',
  contentLength: '',
  writingStyle: '',
  faqSection: '',
  generateMetaData: false,
  disableFinalThoughts: false,
  includeTOC: false,
  boldFocusTerms: false,
  termsToExclude: [],
  generateHeroImage: false,
  generateH2Images: false,
  imageAspectRatio: '',
  imagePrompt: '',
  internalLinks: [
    { url: '', type: 'required' },
    { url: '', type: 'optional' }
  ],
  externalLinks: [
    { url: '', type: 'required' },
    { url: '', type: 'optional' }
  ],
  companyInfo: {
    companyName: auth.user.business_name ?? '',
    website: auth.user.project_url ?? '',
    // targetUrl: '',
    // gbpUrl: '',
    address: auth.user.business_address ?? '',
    companyEmail: auth.user.email ??'',
    companyPhone: auth.user.phone ?? '',
    contactName: '',
    contactEmail: '',
    contactPhone: ''
  },
  wordpress: {
    websiteId: '',
    postStatus: '',
    postType: '',
    category: [],
    autoUpload: false
  }
})

const formData = reactive(initialFormState())

function resetForm() {
  Object.assign(formData, initialFormState())
}

function mapApiToForm(data) {
  resetForm() // clear first to avoid leftover values

  formData.id                = data.id || ''
  formData.folder_name       = data.folder_name || ''
  formData.domain            = data.domain || ''
  formData.websitePurpose    = data.website_purpose || ''
  formData.niche             = data.niche || ''
  formData.defaultAudience   = data.default_audience || ''
  formData.searchIntent      = data.search_intent || ''
  formData.businessIntent    = data.business_intent || ''
  formData.companyBackground = data.company_background || ''
  formData.language          = data.language || ''
  formData.voice             = data.voice || ''
  formData.pointOfView       = data.point_of_view || ''
  formData.actAsWho          = data.act_as_who || ''
  formData.readingLevel      = data.reading_level || ''
  formData.contentLength     = data.content_length || ''
  formData.writingStyle      = data.writing_style || ''
  formData.faqSection        = data.faq_section || ''
  formData.generateMetaData  = data.generate_meta_data ?? false
  formData.disableFinalThoughts = data.disable_final_thoughts ?? false
  formData.includeTOC        = data.include_toc ?? false
  formData.boldFocusTerms    = data.bold_focus_terms ?? false
  formData.termsToExclude    = data.terms_to_exclude || []
  formData.generateHeroImage = data.generate_hero_image ?? false
  formData.generateH2Images  = data.generate_h2_images ?? false
  formData.imageAspectRatio  = data.image_aspect_ratio || ''
  formData.imagePrompt       = data.image_prompt || ''
  formData.internalLinks     = data.internal_links || formData.internalLinks
  formData.externalLinks     = data.external_links || formData.externalLinks

  if (data.company_info) {
    formData.companyInfo.companyName   = data.company_info.company_name || ''
    formData.companyInfo.website       = data.company_info.website || ''
    // formData.companyInfo.targetUrl     = data.company_info.target_url || ''
    // formData.companyInfo.gbpUrl        = data.company_info.gbp_url || ''
    formData.companyInfo.address       = data.company_info.address || ''
    formData.companyInfo.companyEmail  = data.company_info.company_email || ''
    formData.companyInfo.companyPhone  = data.company_info.company_phone || ''
    formData.companyInfo.contactName   = data.company_info.contact_name || ''
    formData.companyInfo.contactEmail  = data.company_info.contact_email || ''
    formData.companyInfo.contactPhone  = data.company_info.contact_phone || ''
  }

  formData.wordpress.websiteId   = data.wp_website_id || ''
  formData.wordpress.postStatus  = data.wp_post_status || ''
  formData.wordpress.postType    = data.wp_post_type || ''
  formData.wordpress.category    = data.wp_category || []
  formData.wordpress.autoUpload  = data.wp_auto_upload ?? false
}

// Methods
const handleClose = () => {
  isOpen.value = false
  emit('update:modelValue', false)
}

const handleSubmit = async () => {
  // Include folder_name in the payload since it's required by the API
  // even though the input is disabled/readonly
  apiProcessing.value = true
  emit('save', formData) 
}

const populateWithAI = () => {
  console.log('Populating with AI...')
}

const addTerm = () => {
  if (newTerm.value.trim()) {
    const terms = newTerm.value.split(',').map(term => term.trim()).filter(term => term)
    formData.value.termsToExclude.push(...terms)
    newTerm.value = ''
  }
}

const removeTerm = (index) => {
  formData.value.termsToExclude.splice(index, 1)
}

const addInternalLink = () => {
  formData.value.internalLinks.push({ url: '', type: 'optional' })
}

const removeInternalLink = (index) => {
  formData.value.internalLinks.splice(index, 1)
}

const addExternalLink = () => {
  formData.value.externalLinks.push({ url: '', type: 'optional' })
}

const removeExternalLink = (index) => {
  formData.value.externalLinks.splice(index, 1)
}
</script>

<style scoped>
/* Custom scrollbar for content area */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f3f4f6;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #9ca3af;
}

/* Custom styles for multi-select */
select[multiple] {
  min-height: 100px;
}

/* Ensure proper checkbox and radio styling */
input[type="checkbox"],
input[type="radio"] {
  cursor: pointer;
}

/* Mobile tab scrollbar hide */
@media (max-width: 768px) {
  .overflow-x-auto {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  
  .overflow-x-auto::-webkit-scrollbar {
    display: none;
  }
}

/* Smooth scroll behavior */
.overflow-y-auto {
  scroll-behavior: smooth;
}
</style>