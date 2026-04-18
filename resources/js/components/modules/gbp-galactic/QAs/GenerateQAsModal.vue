<!-- GenerateQAsModal.vue -->
<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div
      class="bg-[#131327] rounded-lg w-full max-w-5xl mx-auto transform transition-all duration-300 scale-100 max-h-[90vh] overflow-y-auto"
      @click.stop>
      <!-- Step 1: Generate Questions and Answers -->
      <template v-if="currentStep === 1">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-700">
          <div>
            <p class="text-[14px] text-[#BABABA] mb-1">Step 1 of 2</p>
            <h2 class="text-xl font-semibold text-white">Generate Questions and Answers</h2>
          </div>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6 space-y-6">
          <!-- Business Selection -->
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
              <div class="py-2 rounded-md text-[#BABABA] text-[16px]">
                {{ businessName }}
              </div>
            </div>
          </div>

          <!-- Quantity and Intent Row -->
          <div class="flex gap-4">

            <!-- Intent -->
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
              </svg>
            </div>
            <div class="flex-1 items-start gap-3">
              <div class="flex-1">
                <label class="block text-[14px] font-medium text-white mb-2">Intent</label>
                <select v-model="formData.intent" :class="[
                  'w-full px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none appearance-none',
                  'bg-[#17172B] text-white',
                ]">
                  <option value="" class="text-[#B0B0B0]">Select Intent</option>
                  <option value="Marketing/Promotional" class="bg-[#17172B] text-white">Marketing/Promotional</option>
                  <option value="FAQ/Informational" class="bg-[#17172B] text-white">Informational</option>
                  <option value="Educational" class="bg-[#17172B] text-white">Educational</option>
                  <option value="Announcement" class="bg-[#17172B] text-white">Announcement</option>
                  <option value="Event" class="bg-[#17172B] text-white">Event</option>
                  <option value="Customer Engagement" class="bg-[#17172B] text-white">Customer Engagement</option>
                </select>

                <p v-if="validationErrors.intent" class="mt-1 text-sm text-red-600">
                  {{ validationErrors.intent }}
                </p>
              </div>
            </div>

            <div class="flex-1">
              <label class="block text-[14px] font-medium text-white mb-2">
                Target Keyword <span class="text-gray-400 text-xs">(optional)</span>
              </label>
              <select v-model="formData.selectedKeyword" class="w-full px-3 py-2 rounded-md focus:outline-none
         bg-[#17172B] text-white border-1 border-gray-700">
                <option value="" class="text-[#B0B0B0]">Select keyword</option>
                <option v-for="(kw, i) in localKeywordOptions" :key="i" :value="kw" class="bg-[#17172B] text-white">
                  {{ kw }}
                </option>
              </select>

              <!-- keep this if you plan to set a message; safe even if empty -->
              <p v-if="validationErrors.targetKeywords" class="text-sm text-red-600 mt-1">
                {{ validationErrors.targetKeywords }}
              </p>
            </div>
          </div>


          <!-- Single Q&A Source (collective toggle) -->
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <label class="block text-[12px] font-medium text-white mb-2">Q&amp;A Source</label>
              <div class="flex items-center gap-4 mb-3">
                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.mode" value="ai"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">AI Writer</span>
                </label>

                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.mode" value="ai_instructions"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">Write with AI</span>
                </label>

                <label class="flex items-center gap-2">
                  <input type="radio" v-model="formData.mode" value="own"
                    class="w-4 h-4 text-blue-600 border-gray-700 focus:ring-blue-500" />
                  <span class="text-[12px] text-white">Write your own</span>
                </label>
              </div>

              <!-- Helper text / instructions area -->
              <div v-if="formData.mode === 'ai'" class="text-[12px] text-gray-500">
                The question and answer will be generated automatically.
              </div>

              <div v-else-if="formData.mode === 'ai_instructions'" class="space-y-2">
                <div class="text-[12px] text-gray-500">
                  Give the AI guidance. We’ll generate the Q&amp;A from your instructions.
                </div>

                <textarea v-model="formData.qaInstructions"
                  placeholder="e.g., Focus on warranty terms for roof repairs, answer in a friendly tone" :class="[
                    'w-full px-3 py-2 h-24 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 text-[#B0B0B0] text-[12px] bg-[#18182C]',
                  ]"></textarea>

                <p v-if="validationErrors.qaInstructions" class="text-xs text-red-600">
                  {{ validationErrors.qaInstructions }}
                </p>
              </div>


              <div v-else class="text-[12px] text-gray-500">
                You can write both the question and the answer in the next step. AI Help will be available.
              </div>

            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-between p-6 border-t border-gray-700">
          <button @click="closeModal" class="text-white font-medium">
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
            {{ isGenerating ? 'Generating...' : 'Preview Q&A' }}
            <svg v-if="!isGenerating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </template>

      <!-- Step 2: Preview Questions and Answers -->
      <template v-if="currentStep === 2">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-700">
          <div class="flex items-center gap-3">
            <!-- Back Arrow Button -->
            <button @click="currentStep = 1"
              class="text-gray-400 hover:text-gray-600 p-1 rounded hover:bg-gray-100 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <div>
              <p class="text-[12px] text-[#B0B0B0] mb-1">Step 2 of 2</p>
              <h2 class="text-xl font-semibold text-white">Preview Questions and Answers</h2>
            </div>
          </div>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
          <!-- Header Row -->
          <div class="flex items-center justify-between pb-3 border-b border-gray-700 mb-4">
            <div class="text-[12px] font-semibold text-white uppercase tracking-wider">Questions & Answers</div>
            <button v-if="formData.mode === 'ai' || formData.mode === 'ai_instructions'" @click="regenerateQA"
              :disabled="isRegenerating || isSubmitting"
              class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed"
              title="Regenerate Q&A with AI">
              <svg v-if="!isRegenerating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              <svg v-else class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
              </svg>
              {{ isRegenerating ? 'Regenerating...' : 'Regenerate' }}
            </button>
          </div>

          <!-- Q&A Item -->
          <div class="space-y-4">
            <div class="border-b border-gray-700 pb-4">
              <!-- Question Row -->
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-start gap-3 flex-1">
                  <span class="text-white font-medium">Q:</span>
                  <div class="flex-1">
                    <input v-if="formData.mode === 'own'" v-model="qa.question" type="text"
                      placeholder="Enter your question"
                      class="w-full px-3 py-2 border-1 border-gray-700 bg-transparent text-[#B0B0B0] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <div v-else class="text-[#B0B0B0]">
                      {{ qa.question }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Answer Row -->
              <div class="flex items-start gap-3 ml-0">
                <span class="text-gray-500 font-medium">A:</span>
                <div class="flex-1">
                  <textarea v-if="formData.mode === 'own'" v-model="qa.answer" placeholder="Enter your answer"
                    class="w-full px-3 py-2 border-1 border-gray-700 bg-transparent text-[#B0B0B0] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    rows="3"></textarea>
                  <div v-else class="text-[#B0B0B0] px-3 py-2 text-xs border-1 border-gray-700 rounded-md bg-[#18182C]">
                    {{ qa.answer }}
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-between p-6 border-t border-gray-700">
          <button @click="closeModal" class="text-white hover:text-gray-900 font-medium" :disabled="isSubmitting">
            Cancel
          </button>
          <button @click="handleApprove" :disabled="isSubmitting"
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg v-if="!isSubmitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
            {{ isSubmitting ? 'Creating...' : 'Approve Q&A' }}
          </button>
        </div>
      </template>
    </div>

    <Notification :show="notification.show" :message="notification.message" :type="notification.type"
      @close="closeNotification" />
  </div>
</template>

<script setup>
import { ref, reactive, watch, computed, onUnmounted } from 'vue'
import { useAuthStore } from '@/store/auth';
import { useBusinessStore } from '@/store/useBusinessStore';
import Notification from '../../../common/Notification.vue'

// Notification state (same pattern as Tasks)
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

const emit = defineEmits(['close', 'generate'])

// API Configuration
const GBP_API_BASE_URL = 'https://mybusinessqanda.googleapis.com/v1'

// Current step
const currentStep = ref(1)
const authStore = useAuthStore();
const businessStore = useBusinessStore();
const isSubmitting = ref(false)
const isGenerating = ref(false)
const isRegenerating = ref(false)
const localKeywordOptions = computed(() => {
  const raw = authStore?.user?.keywords?.local_keywords || ''
  return raw.split(',').map(s => s.trim()).filter(Boolean)
})

async function generateFirstQA() {
  try {
    const aiQAs = await generateAIContent();
    console.log('AI QAs', aiQAs);

    const first = aiQAs?.[0];
    if (first?.question?.trim() && first?.answer?.trim()) {
      return first;
    }
  } catch (e) {
    console.error('generateFirstQA error:', e);
  }
  return null;
}



// Get first business from store
const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0]
  return {}
})

// Get business name dynamically
const businessName = computed(() => {
  return firstBusiness.value?.title || 'Business'
})

// Get business category for better Q&A generation (kept, even if not used directly)
const businessCategory = computed(() => {
  return firstBusiness.value?.categories?.primaryCategory?.displayName || 'Service'
})

const FIXED_QTY = 1
// Form data (collective mode replaces separate question/answer options)
const formData = reactive({
  business: businessName.value,
  quantity: FIXED_QTY,
  postDate: new Date().toISOString().split('T')[0],
  mode: 'ai',
  intent: '',
  selectedKeyword: '',
  qaInstructions: ''

})

// Update business name when it changes
watch(businessName, (newName) => {
  formData.business = newName
})

// Validation errors (kept keys as in your file)
const validationErrors = reactive({
  quantity: '',
  postDate: '',
  questionText: '',
  answerText: '',
  intent: '',
  targetKeywords: '',
  qaInstructions: ''
})

watch(() => formData.intent, () => {
  validationErrors.intent = ''
})

watch(() => formData.postDate, () => {
  validationErrors.postDate = ''
})

watch(() => formData.qaInstructions, () => {
  validationErrors.qaInstructions = ''
})


watch(() => formData.targetKeywords, () => {
  validationErrors.targetKeywords = ''
}, { deep: true })

const qa = reactive({ question: '', answer: '' })

// keep a placeholder ref so resetFormData can safely reference it (even if unused elsewhere)
const generatedQAs = ref([])


// Generate Q&A content using AI
async function generateAIContent() {
  const token = localStorage.getItem('token')

  try {
    const payload = {
      type: "question_answer",
      profile_id: authStore.user.profile_id,
      intent: formData.intent,
      qa_keywords: formData.selectedKeyword || ''
    }

    if (formData.mode === 'ai_instructions' && (formData.qaInstructions || '').trim()) {
      payload.question_answer_instructions = formData.qaInstructions.trim()
    }


    console.log('Generating Q&A content with payload:', payload)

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
      throw new Error(`Failed to generate Q&A content: ${response.statusText}`)
    }

    const data = await response.json()
    console.log('AI Q&A content generated:', data)


    const q = (Array.isArray(data.questions) ? data.questions[0] : '')?.trim() || ''
    const a = (Array.isArray(data.answers) ? data.answers[0] : '')?.trim() || ''

    if (!q || !a) {
      return []
    }
    return [{ question: q, answer: a }]
  } catch (error) {
    console.error('Error generating Q&A content:', error)
    throw error
  }
}

// Function to reset form data
function resetFormData() {
  formData.quantity = FIXED_QTY
  formData.postDate = new Date().toISOString().split('T')[0]
  formData.mode = 'ai'
  formData.intent = ''
  formData.targetKeywords = []

  // Reset validation errors
  Object.keys(validationErrors).forEach(key => {
    validationErrors[key] = ''
  })

  // Reset preview values
  qa.question = ''
  qa.answer = ''

  // Keep this to avoid breaking any external expectations
  generatedQAs.value = []

  // Reset to step 1
  currentStep.value = 1
}

// Close modal and clean up
function closeModal() {
  resetFormData()
  emit('close')
}

// Clean up on unmount
onUnmounted(() => {
  resetFormData()
})

function validateForm() {
  let isValid = true

  // Reset all errors
  Object.keys(validationErrors).forEach(key => {
    validationErrors[key] = ''
  })

  // Check post date
  if (!formData.postDate) {
    validationErrors.postDate = 'Please select a post date'
    isValid = false
  }

  if (!formData.intent) {
    validationErrors.intent = 'Please select an intent'
    isValid = false
  }

  if (formData.mode === 'ai_instructions' && !(formData.qaInstructions || '').trim()) {
    validationErrors.qaInstructions = 'Please provide instructions for the AI.'
    isValid = false
  }


  return isValid
}


async function regenerateQA() {
  if (formData.mode !== 'ai' && formData.mode !== 'ai_instructions') return

  isRegenerating.value = true

  try {
    const first = await generateFirstQA()
    if (!first) {
      showNotification("Couldn't regenerate a Q&A right now. Please try again.", 'error')
      return
    }
    qa.question = first.question
    qa.answer = first.answer
  } catch (err) {
    console.error('Error regenerating Q&A:', err)
    showNotification('Failed to regenerate. Please try again.', 'error')
  } finally {
    isRegenerating.value = false
  }
}



async function handlePreview() {
  if (!validateForm()) {
    showNotification('Please fix the highlighted fields.', 'error')
    return
  }

  isGenerating.value = true
  try {
    qa.question = ''
    qa.answer = ''

    const tryGenerate = async (attempts = 3, delayMs = 600) => {
      for (let i = 1; i <= attempts; i++) {
        try {
          const aiQAs = await generateAIContent()
          const first = aiQAs?.[0]
          if (first?.question?.trim() && first?.answer?.trim()) {
            return first
          }
        } catch (e) {
          // swallow and retry
        }
        if (i < attempts && delayMs) {
          await new Promise(r => setTimeout(r, delayMs))
        }
      }
      return null
    }

    if (formData.mode === 'ai' || formData.mode === 'ai_instructions') {
      const first = await generateFirstQA()
      if (!first) {
        showNotification("Couldn't generate a Q&A right now. Please try again.", 'error')
        return
      }
      qa.question = first.question
      qa.answer = first.answer
    } else {
      qa.question = ''
      qa.answer = ''
    }


    currentStep.value = 2
  } catch (error) {
    console.error('Error in handlePreview:', error)
    showNotification('Failed to generate preview. Please try again.', 'error')
  } finally {
    isGenerating.value = false
  }
}

// Create question via API
async function createQuestion(locationId, questionText) {
  const token = localStorage.getItem('gbp_access_token')

  try {
    const response = await fetch(`${GBP_API_BASE_URL}/${locationId}/questions`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        text: questionText
      })
    })

    if (!response.ok) {
      const errorData = await response.json()
      throw new Error(errorData.error?.message || `Failed to create question: ${response.statusText}`)
    }

    const data = await response.json()
    return data
  } catch (error) {
    console.error('Error creating question:', error)
    throw error
  }
}

// Create answer via API
async function createAnswer(locationId, questionId, answerText) {
  const token = localStorage.getItem('gbp_access_token')

  try {
    const url = `${GBP_API_BASE_URL}/${locationId}/${questionId}/answers:upsert`

    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        answer: {
          text: answerText
        }
      })
    })

    if (!response.ok) {
      const errorData = await response.json()
      throw new Error(errorData.error?.message || `Failed to create answer: ${response.statusText}`)
    }

    const data = await response.json()
    return data
  } catch (error) {
    console.error('Error creating answer:', error)
    throw error
  }
}

// Extract question ID from response
function extractQuestionId(questionName) {
  const parts = questionName.split('/')
  if (parts.length >= 4 && parts[2] === 'questions') {
    return `${parts[2]}/${parts[3]}`
  }
  throw new Error('Invalid question name format')
}

function delay(ms) {
  return new Promise(resolve => setTimeout(resolve, ms))
}

async function handleApprove() {
  if (formData.mode === 'own' && !qa.question.trim()) {
    showNotification('The question must not be empty.', 'error')
    return
  }
  if (formData.mode === 'own' && !qa.answer.trim()) {
    showNotification('The answer must not be empty.', 'error')
    return
  }

  isSubmitting.value = true

  try {
    const locationId = firstBusiness.value.name
    if (!locationId || !locationId.startsWith('locations/')) {
      throw new Error('Invalid business location ID')
    }

    let successCount = 0
    let failedCount = 0
    const errors = []

    try {
      // Step 1: Create question
      console.log('Creating question:', qa.question)
      const questionResponse = await createQuestion(locationId, qa.question)

      if (questionResponse && questionResponse.name) {
        const questionId = extractQuestionId(questionResponse.name)
        await delay(10000)

        // Step 2: Create answer
        console.log('Creating answer for question:', questionId)
        const answerResponse = await createAnswer(locationId, questionId, qa.answer)
        await delay(15000)

        if (answerResponse) successCount++
        else successCount++
      } else {
        throw new Error('Question creation failed - no response data')
      }
    } catch (err) {
      console.error('Error creating Q&A:', err)
      failedCount++
      errors.push(err.message)
    }

    if (successCount > 0 && failedCount === 0) {
      console.log(`Successfully created ${successCount} Q&A`)
    } else if (successCount > 0 && failedCount > 0) {
      showNotification(`Created ${successCount} Q&A successfully, but ${failedCount} failed.`, 'warning')
    } else if (failedCount > 0 && successCount === 0) {
      throw new Error(`Failed to create Q&A. Errors: ${errors.join(', ')}`)
    }

    emit('generate', {
      ...formData,
      qa,
      success: true,
      successCount,
      failedCount
    })

    closeModal()
  } catch (error) {
    console.error('Error in handleApprove:', error)
    showNotification(`Failed to create Q&As: ${error.message}`, 'error')
  } finally {
    isSubmitting.value = false
  }
}
</script>

<style scoped>
/* Radio button styling */
input[type="radio"] {
  cursor: pointer;
}

input[type="radio"]:checked {
  background-color: #2563eb;
  border-color: #2563eb;
}

/* Date input styling */
input[type="date"] {
  cursor: pointer;
}

/* Ensure textarea doesn't resize horizontally */
textarea {
  resize: vertical;
}



/* Spin animation */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>
