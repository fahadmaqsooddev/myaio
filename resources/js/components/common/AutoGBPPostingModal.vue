<template>
    <Modal
      :modelValue="props.modelValue"
      @update:modelValue="val => $emit('update:modelValue', val)"
      size="xl"
      title="Automate GBP Posting"
      :closable="true"
      :closeOnBackdrop="true"
      :closeOnEscape="true"
    >
        <!-- Modal Heading & Description -->
        <div class="modal-heading font-semibold text-lg mb-2">Automate GBP Posting</div>
        <div class="description text-gray-700 mb-6">
          MY AIO Creates SEO-optimized Google Business posts and publishes them on your profile,<br>
          complete with engaging, SEO-friendly images.
        </div>
  
        <form @submit.prevent="emitUpdate" class="space-y-7">
            <!-- Automated Posts Switch -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="list-timeline" 
                        class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <g class="fa-duotone-group">
                        <path class="fa-secondary" fill="currentColor" d="M146.7 96c0 4.8 2.1 9.6 6.4 12.8l38.4 28.8c5.5 4.2 12.3 6.4 19.2 6.4L424 144c13.3 0 24-10.7 24-24l0-48c0-13.3-10.7-24-24-24L210.7 48c-6.9 0-13.7 2.2-19.2 6.4L153.1 83.2c-4.3 3.2-6.4 8-6.4 12.8zm0 160c0 4.8 2.1 9.6 6.4 12.8l38.4 28.8c5.5 4.2 12.3 6.4 19.2 6.4L488 304c13.3 0 24-10.7 24-24l0-48c0-13.3-10.7-24-24-24l-277.3 0c-6.9 0-13.7 2.2-19.2 6.4l-38.4 28.8c-4.3 3.2-6.4 8-6.4 12.8zm0 160c0 4.8 2.1 9.6 6.4 12.8l38.4 28.8c5.5 4.2 12.3 6.4 19.2 6.4L424 464c13.3 0 24-10.7 24-24l0-48c0-13.3-10.7-24-24-24l-213.3 0c-6.9 0-13.7 2.2-19.2 6.4l-38.4 28.8c-4.3 3.2-6.4 8-6.4 12.8z"></path>
                        <path class="fa-primary" fill="currentColor" d="M64 144a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm48 112a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 160a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z"></path>
                        </g>
                    </svg>
                    <div class="font-medium text-base">Automated posts</div>
                </div>
                <div class="flex items-center gap-2">
                <ToogleSwitch :check-color="'bg-green-500'" :un-check-color="'bg-gray-500'" :size="22" v-model="autoPost"/>
                <div :class="autoPost ? 'text-green-600 font-semibold' : 'text-gray-400'">
                    {{ autoPost ? 'Enabled' : 'Disabled' }}
                </div>
                </div>
            </div>
  
          <!-- Scrollable Fields Container -->
          <div class="scroll-fields space-y-7">
            <!-- Post Frequency -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="calendars" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d="M96 192l416 0 0 176c0 26.5-21.5 48-48 48l-320 0c-26.5 0-48-21.5-48-48l0-176z"></path>
                    <path class="fa-primary" fill="currentColor" d="M224 0c-17.7 0-32 14.3-32 32l0 32-48 0c-26.5 0-48 21.5-48 48l0 80 416 0 0-80c0-26.5-21.5-48-48-48l-48 0 0-32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 32-96 0 0-32c0-17.7-14.3-32-32-32zM48 184c0-13.3-10.7-24-24-24s-24 10.7-24 24L0 392c0 66.3 53.7 120 120 120l272 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-272 0c-39.8 0-72-32.2-72-72l0-208z"></path>
                  </g>
                </svg>
                <div class="font-medium">Post frequency</div>
              </div>
              <div class="flex flex-col border rounded-lg">
                    <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                        :class="postFrequency==='OPTIMIZED' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                    <input type="radio" value="OPTIMIZED" v-model="postFrequency" class="accent-blue-700 mt-1" />
                    <span>
                        <div class="font-semibold">MY AIO Optimized frequency</div>
                        <div class="text-xs text-gray-500">
                        Frequency is MY AIO automatically adjusted based on a weekly analysis of over 2,000 similar businesses, helping you rank higher, faster.
                        </div>
                    </span>
                    </label>
                    <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                        :class="postFrequency==='CUSTOM' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                    <input type="radio" value="CUSTOM" v-model="postFrequency" class="accent-blue-700 mt-1" />
                    <span>
                        <div class="font-semibold">Set a custom frequency</div>
                    </span>
                    </label>
              </div>
            </div>
  
            <!-- Start Date -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="play" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d=""></path>
                    <path class="fa-primary" fill="currentColor" d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"></path>
                  </g>
                </svg>
                <div class="font-medium">Start date</div>
              </div>
              <div class="flex flex-col border rounded-lg">
                <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                       :class="startDate==='today' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="today" v-model="startDate" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Start posting today</div>
                  </span>
                </label>
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="startDate==='future' ? 'border-1 border-blue-700 bg-blue-50/60' : 'bg-white'">
                  <input type="radio" value="future" v-model="startDate" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Choose a future date</div>
                  </span>
                </label>
              </div>
            </div>
  
            <!-- Image Source -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="image" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d="M0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zm64 48a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm2.4 258.4c4 8.3 12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4z"></path>
                    <path class="fa-primary" fill="currentColor" d="M323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176z"></path>
                  </g>
                </svg>
                <div class="font-medium">Image source</div>
              </div>
              <div class="flex flex-col border rounded-lg">
                <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                       :class="imageSource==='AI_GENERATE' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="AI_GENERATE" v-model="imageSource" class="accent-blue-700 mt-1" />
                  <span class="flex-1">
                    <div class="font-semibold">AI Generate all images</div>
                    <div class="text-xs text-gray-500 mb-2">
                      Each post will have it's unique AI Generated &amp; SEO Optimized image.
                    </div>
                    <div v-if="imageSource==='AI_GENERATE'">
                      <div class="text-xs text-gray-600 mb-1">AI image generation prompt (optional)</div>
                      <input
                        v-model="aiImagePrompt"
                        type="text"
                        class="w-full px-2 py-1 border border-gray-300 rounded text-sm"
                        placeholder="Prompt"
                        style="max-width:240px;"
                      />
                    </div>
                  </span>
                </label>
                <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                       :class="imageSource==='MEDIA_LIBRARY' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="MEDIA_LIBRARY" v-model="imageSource" class="accent-blue-700 mt-1" />
                  <span>
                    <div class="font-semibold">Select only from Media Library (8 media files)</div>
                  </span>
                </label>
                <label class="flex gap-2 items-start p-4 rounded-lg cursor-pointer"
                       :class="imageSource==='AUTOMATIC' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="AUTOMATIC" v-model="imageSource" class="accent-blue-700 mt-1" />
                  <span>
                    <div class="font-semibold">Select from Media Library or let AI create images when needed.</div>
                  </span>
                </label>
              </div>
            </div>
  
            <!-- AI Writing Tips -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="feather" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d="M64 330l0 84c82.4-82.4 164.7-164.7 247-247c4.7-4.7 10.8-7 17-7s12.3 2.3 17 7s7 10.8 7 17s-2.3 12.3-7 17L97.9 448l84 0c49.7 0 97.9-14.4 139-41c11.1-7.2 5.5-23-7.8-23c-5.1 0-9.2-4.1-9.2-9.2c0-4.1 2.7-7.6 6.5-8.8l81-24.3c2.5-.8 4.8-2.1 6.7-4l22.4-22.4c10.1-10.1 2.9-27.3-11.3-27.3l-32.2 0c-5.1 0-9.2-4.1-9.2-9.2c0-4.1 2.7-7.6 6.5-8.8l112-33.6c4-1.2 7.4-3.9 9.3-7.7C506.4 207.6 512 184.1 512 160c0-41-16.3-80.3-45.3-109.3l-5.5-5.5C432.3 16.3 393 0 352 0s-80.3 16.3-109.3 45.3L139 149C91 197 64 262.1 64 330z"></path>
                    <path class="fa-primary" fill="currentColor" d="M24 512c-6.2 0-12.3-2.3-17-7c-9.4-9.4-9.4-24.6 0-33.9L311 167c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L41 505c-4.7 4.7-10.8 7-17 7z"></path>
                  </g>
                </svg>
                <div class="font-medium">AI writing tips <span class="text-xs text-gray-500">(optional)</span></div>
              </div>
              <textarea
                v-model="aiWritingTips"
                rows="4"
                placeholder="What should the post be about? e.g ABC Corp is organizing a meeting in the Central Park..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
              />
            </div>
  
            <!-- Approval -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="square-check" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d="M0 96L0 416c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32C28.7 32 0 60.7 0 96zM104 256c0-6.1 2.3-12.3 7-17c9.4-9.4 24.6-9.4 33.9 0l47 47c37-37 74-74 111-111c4.7-4.7 10.8-7 17-7s12.3 2.3 17 7c2.3 2.3 4.1 5 5.3 7.9c.6 1.5 1 2.9 1.3 4.4c.2 1.1 .3 2.2 .3 2.2c.1 1.2 .1 1.2 .1 2.5c-.1 1.5-.1 1.9-.1 2.3c-.1 .7-.2 1.5-.3 2.2c-.3 1.5-.7 3-1.3 4.4c-1.2 2.9-2.9 5.6-5.3 7.9c-42.7 42.7-85.3 85.3-128 128c-4.7 4.7-10.8 7-17 7s-12.3-2.3-17-7c-21.3-21.3-42.7-42.7-64-64c-4.7-4.7-7-10.8-7-17z"></path>
                    <path class="fa-primary" fill="currentColor" d="M337 175c9.4 9.4 9.4 24.6 0 33.9L209 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L303 175c9.4-9.4 24.6-9.4 33.9 0z"></path>
                  </g>
                </svg>
                <div class="font-medium">Approval</div>
              </div>
              <div class="flex flex-col border rounded-lg">
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="approval==='AUTO_PUBLISH' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="AUTO_PUBLISH" v-model="approval" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Post automatically (no approval required)</div>
                  </span>
                </label>
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="approval==='APPROVE_FOR_PUBLISH' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="APPROVE_FOR_PUBLISH" v-model="approval" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Approve before posting</div>
                  </span>
                </label>
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="approval==='APPROVE_IF_IMAGE' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="APPROVE_IF_IMAGE" v-model="approval" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Approve before posting (only if contains AI Generated images)</div>
                  </span>
                </label>
              </div>
            </div>
  
            <!-- Publish Review -->
            <div>
              <div class="flex items-center mb-2 gap-2">
                <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="star-half-stroke" 
                     class="w-5 h-5 text-blue-600" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                  <g class="fa-duotone-group">
                    <path class="fa-secondary" fill="currentColor" d="M288.1 0c.5 0 1.1 0 1.6 0c11.6 .6 22.1 7.4 27.2 18l64.3 132.3 143.6 21.2c12 1.8 22 10.2 25.7 21.7c1.1 3.3 1.6 6.6 1.6 10c0 8.4-3.3 16.6-9.5 22.7L438.5 329l24.6 145.7c2 12-3 24.2-12.9 31.3c-5.1 3.7-11.1 5.7-17.1 6l-3.2 0c-4.6-.2-9.2-1.5-13.5-3.7c-42.8-22.8-85.6-45.7-128.5-68.4c0-21.2 0-42.3 .1-63.5c8.9 4.7 17.6 9.3 26.4 14l85.2 45.5-16.5-97.6-4.8-28.7 20.7-20.5 70.1-69.3-96.1-14.2-29.3-4.3-12.9-26.6c-14.2-29.3-28.5-58.6-42.9-87.6c0-29 0-58.1 .1-87.2z"></path>
                    <path class="fa-primary" fill="currentColor" d="M289.7 0L288 0l0 87.1 0 289.2 0 63.5L159.8 508.3C149 514 135.9 513.1 126 506s-14.9-19.3-12.9-31.3L137.8 329 33.6 225.9c-8.6-8.5-11.7-21.2-7.9-32.7s13.7-19.9 25.7-21.7L195 150.3 259.4 18c5.4-11 16.5-18 28.8-18c.5 0 1.1 0 1.6 0zM433.2 512c-1.1 .1-2.1 .1-3.2 0l3.2 0z"></path>
                  </g>
                </svg>
                <div class="font-medium">Publish Review</div>
              </div>
              <div class="flex flex-col border rounded-lg">
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="publishReview==='REVIEWS_AND_AI' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="REVIEWS_AND_AI" v-model="publishReview" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Publish positive reviews as posts</div>
                  </span>
                </label>
                <label class="flex gap-2 items-center p-4 rounded-lg cursor-pointer"
                       :class="publishReview==='AI_GENERATE' ? 'border-1 border-blue-700 bg-blue-50/60' : 'border-gray-200 bg-white'">
                  <input type="radio" value="AI_GENERATE" v-model="publishReview" class="accent-blue-700" />
                  <span>
                    <div class="font-semibold">Do not publish reviews as posts</div>
                  </span>
                </label>
              </div>
            </div>
          </div>
  
          <!-- Footer Buttons -->
          <div class="flex gap-3 justify-end mt-8">
            <button
              type="button"
              class="cancel-btn px-5 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300 transition"
              @click="$emit('update:modelValue', false)"
            >Cancel</button>
            <button
              type="submit"
              class="update-button px-5 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition font-semibold"
            >Update settings</button>
          </div>
        </form>
    </Modal>
  </template>
  
  <script setup>
  import { ref, watch } from 'vue'
import Modal from './Modal.vue';
import ToogleSwitch from './toogleSwitch.vue';
  
  const props = defineProps({
    modelValue: Boolean,
    initial: {
      type: Object,
      default: () => ({
        autoPost: true,
        postFrequency: 'OPTIMIZED',
        startDate: 'today',
        imageSource: 'AI_GENERATE',
        aiImagePrompt: '',
        aiWritingTips: '',
        approval: 'AUTO_PUBLISH',
        publishReview: 'AI_GENERATE',
      }),
    }
  })
  
  const emit = defineEmits(['update:modelValue', 'update'])
  
  // Reactive refs for form data
  const autoPost = ref(props.initial.autoPost)
  const postFrequency = ref(props.initial.postFrequency)
  const startDate = ref(props.initial.startDate)
  const imageSource = ref(props.initial.imageSource)
  const aiImagePrompt = ref(props.initial.aiImagePrompt)
  const aiWritingTips = ref(props.initial.aiWritingTips)
  const approval = ref(props.initial.approval)
  const publishReview = ref(props.initial.publishReview)
  
  function emitUpdate() {
    emit('update', {
      autoPost: autoPost.value,
      postFrequency: postFrequency.value,
      startDate: startDate.value,
      imageSource: imageSource.value,
      aiImagePrompt: aiImagePrompt.value,
      aiWritingTips: aiWritingTips.value,
      approval: approval.value,
      publishReview: publishReview.value,
    })
    emit('update:modelValue', false)
  }
  
  // Watch for external changes to reset form data
  watch(() => props.initial, (newVal) => {
    autoPost.value = newVal.autoPost
    postFrequency.value = newVal.postFrequency
    startDate.value = newVal.startDate
    imageSource.value = newVal.imageSource
    aiImagePrompt.value = newVal.aiImagePrompt
    aiWritingTips.value = newVal.aiWritingTips
    approval.value = newVal.approval
    publishReview.value = newVal.publishReview
  }, { deep: true })
  </script>
  
<style scoped>
  /* Custom switch styles to match Ant Design */
  .fa-secondary {
    opacity: var(--fa-secondary-opacity, 0.4);
  }
  .ant-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 22px;
    border-radius: 100px;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    user-select: none;
  }
  
  .ant-switch-handle {
    position: absolute;
    top: 1px;
    left: 1px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    transition: all 0.2s;
    box-shadow: 0 2px 4px 0 rgba(0, 35, 11, 0.2);
  }
  
  .ant-switch-checked .ant-switch-handle {
    left: calc(100% - 19px);
  }
  
  .ant-switch-inner {
    display: block;
    overflow: hidden;
    border-radius: 100px;
    height: 100%;
    padding: 0;
  }
  
  /* Scroll fields container */
  .scroll-fields {
    max-height: 60vh;
    overflow-y: auto;
    padding-right: 4px;
  }
  
  .scroll-fields::-webkit-scrollbar {
    width: 6px;
  }
  
  .scroll-fields::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }
  
  .scroll-fields::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
  }
  
  .scroll-fields::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
  }
  
  /* Radio button hover effects */
  label:hover {
    background-color: #f8f9fa !important;
  }
  
  /* Focus styles for accessibility */
  input[type="radio"]:focus {
    outline: 2px solid #2563eb;
    outline-offset: 2px;
  }
  
  input[type="text"]:focus,
  textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
  }
</style>