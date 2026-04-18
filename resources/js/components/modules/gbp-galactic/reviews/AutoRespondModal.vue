<template>
  <Modal
    :modelValue="props.modelValue"
    @update:modelValue="v => $emit('update:modelValue', v)"
    size="xl"
    title="Auto respond to reviews"
    :closable="true"
    :closeOnBackdrop="true"
    :closeOnEscape="true"
  >
    <!-- Modal Heading and Description -->
    <div class="modal-heading font-semibold text-lg mb-1">Auto respond to reviews</div>
    <div class="description text-gray-500 mb-4">General AI Settings</div>
    <!-- Business selection (disabled) -->
    <div class="flex items-center gap-4 mb-4">
      <div class="label text-sm text-gray-700" style="margin-top:9px;">Business:</div>
      <div class="ant-dropdown-trigger w-full max-w-[350px] flex items-center px-4 py-2 bg-gray-100 border rounded cursor-not-allowed opacity-80" disabled>
        <span class="flex-1 text-gray-800 truncate">{{ business }}</span>
        <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="caret-down" class="svg-inline--fa fa-caret-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="16"><path fill="currentColor" d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"></path></svg>
      </div>
    </div>
    <!-- Switch -->
    <div class="flex items-center gap-6 mb-4">
      <div class="label text-sm text-gray-700">Do not auto-reply to reviews older than:</div>
      <button type="button"
        role="switch"
        :aria-checked="enableOlderReviews"
        class="ant-switch ant-switch-small"
        :class="{ 'ant-switch-checked bg-blue-600': enableOlderReviews, 'bg-gray-300': !enableOlderReviews }"
        @click="enableOlderReviews = !enableOlderReviews"
        style="width:44px;height:22px;border-radius:16px;position:relative;outline:none;border:none;transition:background 0.2s;"
      >
        <div style="width:18px;height:18px;position:absolute;top:2px;left:2px;transition:left 0.2s;border-radius:100%;background:white;box-shadow:0 1px 4px rgba(0,0,0,.12);" :style="enableOlderReviews ? 'left:24px' : ''"></div>
        <span class="ant-switch-inner"></span>
      </button>
      <CustomDropdown
        v-if="enableOlderReviews"
        :triggerText="olderReviewsOpt?.label || 'Select time limit'" dropdown-class="min-w-36"
      >
        <template #trigger="{ isOpen }">
          <button
            type="button"
            class="flex items-center justify-between w-full px-2 py-1 text-left bg-gray-200/25 border border-gray-100 rounded-md"
            :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen, 'text-gray-400': !olderReviewsOpt }"
          >
            <span :class="olderReviewsOpt ? 'text-black' : 'text-gray-400'">
              {{ olderReviewsOpt?.label || 'Select time limit' }}
            </span>
            <svg class="w-5 h-5 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
              fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </template>
        <template #content="{ close }">
          <div class="max-h-64 overflow-y-auto">
            <div
              v-for="option in timeLimitOptions"
              :key="option.value"
              @click="olderReviewsOpt = option; close()"
              class="px-3 py-2 cursor-pointer text-sm hover:bg-blue-50"
              :class="{ 'bg-blue-100 font-semibold text-blue-700': olderReviewsOpt?.value === option.value }"
            >
              {{ option.label }}
            </div>
          </div>
        </template>
      </CustomDropdown>
    </div>
    <!-- Voice, Length, Language -->
    <div class="flex gap-3 mb-4 flex-wrap">
      <!-- Tone of voice -->
       <div class="flex gap-2 items-center">
        <div class="label text-sm">Tone of voice:</div>
        <CustomDropdown :triggerText="toneOfVoice || 'Select tone'" dropdown-class="min-w-36">
          <template #trigger="{ isOpen }">
            <button
              type="button"
              class="flex items-center justify-between w-full px-2 py-1 text-left bg-gray-200/25 border border-gray-100 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
            >
              <span class="text-black">{{ toneOfVoice || 'Select tone' }}</span>
              <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </template>
          <template #content="{ close }">
            <div class="max-h-48 overflow-y-auto">
              <div
                v-for="opt in ['Professional', 'Friendly', 'Casual']"
                :key="opt"
                @click="toneOfVoice = opt; close()"
                class="px-4 py-2 cursor-pointer hover:bg-blue-50"
                :class="{ 'bg-blue-100 font-semibold text-blue-700': toneOfVoice === opt }"
              >
                {{ opt }}
              </div>
            </div>
          </template>
        </CustomDropdown>
      </div>
      <!-- Length -->
      <div class="flex gap-2 items-center">
        <div class="label text-sm">Length:</div>
        <CustomDropdown :triggerText="length || 'Select length'" dropdown-class="min-w-28">
          <template #trigger="{ isOpen }">
            <button
              type="button"
              class="flex items-center justify-between w-full px-2 py-1 text-left bg-gray-200/25 border border-gray-100 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
            >
              <span class="text-black">{{ length || 'Select length' }}</span>
              <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </template>
          <template #content="{ close }">
            <div class="max-h-48 overflow-y-auto">
              <div
                v-for="opt in ['Short', 'Medium', 'Long']"
                :key="opt"
                @click="length = opt; close()"
                class="px-4 py-2 cursor-pointer hover:bg-blue-50"
                :class="{ 'bg-blue-100 font-semibold text-blue-700': length === opt }"
              >
                {{ opt }}
              </div>
            </div>
          </template>
        </CustomDropdown>
      </div>
      <!-- Language -->
      <div class="flex gap-2 items-center">
        <div class="label text-sm">Language:</div>
        <CustomDropdown :triggerText="language || 'Select language'"  dropdown-class="min-w-28">
          <template #trigger="{ isOpen }">
            <button
              type="button"
              class="flex items-center justify-between w-full px-2 py-1 text-left bg-gray-200/25 border border-gray-100 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
            >
              <span class="text-black">{{ language || 'Select language' }}</span>
              <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </template>
          <template #content="{ close }">
            <div class="max-h-48 overflow-y-auto">
              <div
                v-for="opt in ['English', 'Spanish', 'French']"
                :key="opt"
                @click="language = opt; close()"
                class="px-4 py-2 cursor-pointer hover:bg-blue-50"
                :class="{ 'bg-blue-100 font-semibold text-blue-700': language === opt }"
              >
                {{ opt }}
              </div>
            </div>
          </template>
        </CustomDropdown>
      </div>
    </div>

    <!-- Exclude Terms -->
    <div class="mb-4">
      <div class="label text-sm mb-1">Do not include:</div>
      <input type="text"
        v-model="excludeTerms"
        class="ant-input w-full px-3 py-2 border rounded"
        placeholder="Enter terms to exclude, separated by commas..."
        style="height:42px;"
      />
    </div>
    <!-- Company Info -->
    <div class="mb-6">
      <div class="label text-sm mb-1">Company info:</div>
      <div class="bg-gray-100 border rounded px-3 py-2 h-24 overflow-y-auto text-gray-800 whitespace-pre-line">
        {{ companyInfo }}
      </div>
    </div>
    <!-- Star Ratings -->
    <div class="mb-2">
      <div class="section-heading text-base font-semibold mb-4">Which reviews you want to reply to?</div>
      <div v-for="(rating) in ratings" :key="rating.stars" class="flex items-center gap-6 mb-3">
        <div class="label flex flex-col items-start gap-1">
          <span class="text-xs">{{ rating.stars }} Star</span>
          <StarRatingDisplay :rating="rating.stars" />
        </div>
        <div class="flex items-center gap-2">
          <!-- <CustomDropdown
            :triggerText="rating.action || 'Select Action'"
          >
            <template #trigger="{ isOpen }">
              <button
                type="button"
                class="flex items-center justify-between w-full px-3 py-2 text-left bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
              >
                <span class="text-black">{{ rating.action || 'Select Action' }}</span>
                <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </template>
            <template #content="{ close }">
              <div class="max-h-48 overflow-y-auto">
                <div
                  v-for="opt in [
                    'Do nothing',
                    'Auto Reply with AI',
                    'Use a Static Template'
                  ]"
                  :key="opt"
                  @click="rating.action = opt; close()"
                  class="px-4 py-2 cursor-pointer hover:bg-blue-50"
                  :class="{ 'bg-blue-100 font-semibold text-blue-700': rating.action === opt }"
                >
                  {{ opt }}
                </div>
              </div>
            </template>
          </CustomDropdown>
          <div v-if="rating.action === 'Auto Reply with AI' || rating.action === 'Use a Static Template'" class="flex flex-col gap-2 border rounded px-2 py-2 bg-gray-50 ml-2">
            <div class="flex items-center gap-2 text-xs text-gray-700">
              <span v-if="rating.action === 'Auto Reply with AI'">
                <svg viewBox="0 0 512 512" width="16" height="16" fill="currentColor" aria-hidden="true"><g><path d="M0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64v288c0 35.3-28.7 64-64 64l-138.7 0L185.6 508.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3v-80h-96c-35.3 0-64-28.7-64-64V64z" opacity=".4"></path><path d="M369 119c9.4 9.4 9.4 24.6 0 33.9L241 281c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 119c9.4-9.4 24.6-9.4 33.9 0z"></path></g></svg>
                Auto Reply with AI
              </span>
              <span v-else>
                <svg viewBox="0 0 512 512" width="16" height="16" fill="currentColor" aria-hidden="true"><g><path d="M0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64v288c0 35.3-28.7 64-64 64l-138.7 0L185.6 508.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3v-80h-96c-35.3 0-64-28.7-64-64V64z" opacity=".4"></path><path d="M144 136c0-13.3 10.7-24 24-24h176c13.3 0 24 10.7 24 24s-10.7 24-24 24h-64v136c0 13.3-10.7 24-24 24s-24-10.7-24-24V160h-64c-13.3 0-24-10.7-24-24z"></path></g></svg>
                Use a Static Template
              </span>
              <span class="ml-auto underline cursor-pointer text-blue-600">View example</span>
            </div>
            <textarea class="ant-input ant-input-borderless w-full resize-none text-sm bg-transparent"
                      v-model="rating.template"
                      placeholder="Enter reply template..."
                      rows="2"
            ></textarea>
          </div> -->
         
          <CustomDropdown :triggerText="''" dropdown-class="min-w-60">
            <template #trigger="{ isOpen }">
              <div class="border-gray-100 border-1 rounded-lg">
                <button
                  type="button"
                  class="flex items-center gap-2 w-full px-2 py-1 text-left  border bg-gray-200/25 border-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs min-w-96"
                  :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
                >
                  <span class="mr-1" v-html="rating.svg"/>
                  <span class="text-black">
                    {{ rating.action }}
                  </span>
                  <svg class="w-4 h-4 ml-auto transition-transform duration-200"
                    :class="{ 'rotate-180': isOpen }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                  <span v-if="rating.action !== 'Do nothing'" class="underline cursor-pointer text-blue-600 whitespace-nowrap">View example</span>
                </button>
                <!-- Example/textarea if Auto Reply or Static Template is selected -->
                  <textarea
                    v-if="rating.action !== 'Do nothing'"
                    class="border-0 w-full resize-none text-sm bg-transparent"
                    v-model="rating.template"
                    rows="2"
                  ></textarea>
              </div>
            </template>
            <template #content="{ close }">
              <div class="max-h-64 overflow-y-auto py-2">
                <div
                  v-for="opt in options"
                  :key="opt.value"
                  @click="rating.action = opt.label; rating.svg = opt.svg; close()"
                  class="flex items-center gap-2 px-4 py-2 cursor-pointer hover:bg-blue-50"
                  :class="{ 'bg-blue-100 font-semibold text-blue-700': rating.action === opt.label }"
                >
                  <span>{{ opt.label }}</span>
                </div>
              </div>
            </template>
          </CustomDropdown>



        </div>
      </div>
    </div>
    <template #footer>
      <div class="flex justify-end gap-3 mt-8">
        <button type="button" class="cancel-btn px-4 py-2 rounded bg-gray-100 hover:bg-gray-200 text-gray-700" @click="$emit('update:modelValue', false)">Cancel</button>
        <button type="button"  class="update-button px-6 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700" @click="handleUpdate">Update</button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch } from 'vue'
import Modal from '../../../common/Modal.vue';
import StarRatingDisplay from '../../../svg/StarRatingDisplay.vue';
import CustomDropdown from '../../../common/CustomDropdown.vue';
// Props and emits
const props = defineProps({
  modelValue: Boolean,
  initial: {
    type: Object,
    default: () => ({
      business: 'Access Glass & Mirror',
      enableOlderReviews: false,
      olderReviewsOpt:'',
      toneOfVoice: 'Professional',
      length: 'Medium',
      language: 'English',
      excludeTerms: '',
      companyInfo: `Access Glass & Mirror Pro provides an excellent mobile service to meet all your glass and door needs.
      Our continued dedication is to provide best quality services with the highest level of workmanship and customer services is what sets up apart in today's competitive glass industry. No job is too big or too small for us.
      We also provide 24/7 emergency services and we fix the problem the same day.
      Access Glass & Mirror Pro has over 25 years of experience serving the DMV area. We offer quality work for the best prices. Our customers
      We promise you to be always on time and provide you with excellent service.`,

    }),
  }
})
const emit = defineEmits(['update:modelValue','update'])

// Main form fields
const business = ref(props.initial.business)
const enableOlderReviews = ref(props.initial.enableOlderReviews)
const olderReviewsOpt = ref(props.initial.olderReviewsOpt)
const toneOfVoice = ref(props.initial.toneOfVoice)
const length = ref(props.initial.length)
const language = ref(props.initial.language)
const excludeTerms = ref(props.initial.excludeTerms)
const companyInfo = ref(props.initial.companyInfo)

const options = [
  {
    label: 'Auto Reply with AI (approve before posting)',
    svg: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 20 16" fill="none"><g clip-path="url(#clip0_1_15)">
      <path opacity="0.4" d="M15.975 9.98125C15.8188 9.99375 15.6594 10 15.5 10C12.6312 10 10.275 7.80313 10.0219 5H7V3C7 2.60625 6.76875 2.24688 6.40625 2.0875C6.04375 1.92813 5.625 1.99375 5.33125 2.25625L0.33125 6.75625C0.121875 6.94688 0 7.21563 0 7.5C0 7.78438 0.121875 8.05313 0.33125 8.24375L5.33125 12.7438C5.625 13.0094 6.04688 13.075 6.40625 12.9125C6.76562 12.75 7 12.3938 7 12V10H10C11.6562 10 13 11.3438 13 13C13 13.95 12.6 14.4969 12.3062 14.7719C12.1344 14.9313 12 15.1469 12 15.3813C12 15.7219 12.275 15.9969 12.6156 15.9969C12.7031 15.9969 12.7906 15.9781 12.8687 15.9375C13.4531 15.6219 16 14.0406 16 10.5C16 10.325 15.9906 10.15 15.975 9.98125Z" fill="#4E5156"/>
      <path d="M15.5 9C16.6935 9 17.8381 8.52589 18.682 7.68198C19.5259 6.83807 20 5.69347 20 4.5C20 3.30653 19.5259 2.16193 18.682 1.31802C17.8381 0.474106 16.6935 0 15.5 0C14.3065 0 13.1619 0.474106 12.318 1.31802C11.4741 2.16193 11 3.30653 11 4.5C11 5.69347 11.4741 6.83807 12.318 7.68198C13.1619 8.52589 14.3065 9 15.5 9ZM16 2.5V4H17C17.275 4 17.5 4.225 17.5 4.5C17.5 4.775 17.275 5 17 5H15.5C15.225 5 15 4.775 15 4.5V2.5C15 2.225 15.225 2 15.5 2C15.775 2 16 2.225 16 2.5Z" fill="#4E5156"/></g><defs><clipPath id="clip0_1_15"><rect width="20" height="16" fill="white"/></clipPath></defs>
      </svg>`
  },
  {
    label: 'Use a Static Template',
    svg: `<svg aria-hidden="true" width="20" height="16" focusable="false" data-prefix="fad" data-icon="message-text" class="svg-inline--fa fa-message-text " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="#4E5156" font-size="18"><g class="fa-duotone-group">
      <path opacity="0.4" fill="currentColor" d="M0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64l-138.7 0L185.6 508.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3l0-80-96 0c-35.3 0-64-28.7-64-64L0 64zm144 72c0 13.3 10.7 24 24 24l64 0 0 136c0 13.3 10.7 24 24 24s24-10.7 24-24l0-136 64 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-88 0-88 0c-13.3 0-24 10.7-24 24z"></path>
      <path fill="currentColor" d="M144 136c0-13.3 10.7-24 24-24l88 0 88 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-64 0 0 136c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-136-64 0c-13.3 0-24-10.7-24-24z"></path></g>
      </svg>`
  },
  {
    label: 'Auto Reply with AI',
    svg: `<svg aria-hidden="true" width="20" height="16" focusable="false" data-prefix="fad" data-icon="message-check" class="svg-inline--fa fa-message-check " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="#4E5156" font-size="18"><g class="fa-duotone-group">
      <path opacity="0.4" fill="currentColor" d="M0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64l-138.7 0L185.6 508.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3l0-80-96 0c-35.3 0-64-28.7-64-64L0 64z"></path>
      <path fill="currentColor" d="M369 119c9.4 9.4 9.4 24.6 0 33.9L241 281c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 119c9.4-9.4 24.6-9.4 33.9 0z"></path></g>
      </svg>`
  },
  {
    label: 'Do nothing',
    svg: `<svg aria-hidden="true"  width="20" height="16" focusable="false" data-prefix="fad" data-icon="pause" class="svg-inline--fa fa-pause " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" color="#4E5156" font-size="18"><g class="fa-duotone-group">
      <path opacity="0.4" fill="currentColor" d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z"></path></g>
      </svg>`
  },
]

// Actions for each star
const ratings = ref([
  { stars: 5, action: options.at(-1).label, template: '', svg:options.at(-1).svg },
  { stars: 4, action: options.at(-1).label, template: '', svg:options.at(-1).svg },
  { stars: 3, action: options.at(-1).label, template: '', svg:options.at(-1).svg },
  { stars: 2, action: options.at(-1).label, template: '' , svg:options.at(-1).svg},
  { stars: 1, action: options.at(-1).label, template: '' , svg:options.at(-1).svg},
])

// Support prop changes for edit/reset
watch(() => props.initial, val => {
  business.value = val.business
  enableOlderReviews.value = val.enableOlderReviews
  olderReviewsOpt.val = val.olderReviewsOpt
  toneOfVoice.value = val.toneOfVoice
  length.value = val.length
  language.value = val.language
  excludeTerms.value = val.excludeTerms
  companyInfo.value = val.companyInfo
})

function handleUpdate() {
  emit('update', {
    business: business.value,
    enableOlderReviews: enableOlderReviews.value,
    olderReviewsOpt: olderReviewsOpt.value,
    toneOfVoice: toneOfVoice.value,
    length: length.value,
    language: language.value,
    excludeTerms: excludeTerms.value,
    companyInfo: companyInfo.value,
    starActions: ratings.value.map(r => ({
      stars: r.stars,
      action: r.action,
      template: r.template
    }))
  })
  emit('update:modelValue', false)
}
const timeLimitOptions = [
  { value: '1m', label: 'Past 1 month' },
  { value: '6m', label: 'Past 6 months' },
  { value: '1y', label: 'Past 1 year' },
  { value: '2y', label: 'Past 2 years' }
]
</script>