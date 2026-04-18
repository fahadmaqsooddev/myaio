<template>
    <Modal :modelValue="modelValue" @update:modelValue="emitClose" :size="step === 2 ? '6xl' : '3xl'" :closable="true">
      <template #header>
        <div class="pt-6 px-8 pb-2">
          <span class="text-xs text-gray-500 font-medium">Step {{ step }} of 2</span>
          <div class="text-3xl font-bold text-gray-900 mt-2 mb-1">{{ step === 2 ? 'Preview Questions and Answers' : 'Generate Questions and Answers' }}</div>
        </div>
      </template>
      <div v-if="step === 1" class="px-8 pb-0 pt-2">
        <form class="grid grid-rows-[auto_auto_auto_auto_auto_auto_auto_auto] gap-y-3">
          <!-- Business -->
          <div class="grid grid-cols-[160px_1fr] items-center gap-x-5 mb-2">
            <div class="flex items-center gap-3">
              <font-awesome-icon :icon="['fas', 'fa-location-dot']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Business</span>
            </div>
            <div class="relative custom-dropdown w-full">
              <div
                class="rounded-lg border px-4 py-2 text-sm font-medium focus:outline-none focus:border-blue-500 border-blue-300 text-gray-900 w-full flex items-center justify-between cursor-pointer bg-white"
                @click="dropdownOpen = !dropdownOpen"
              >
                <div>
                  <span class="font-semibold">{{ form.business.label }}</span>
                  <span class="block text-xs text-gray-500">{{ form.business.address }}</span>
                </div>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </div>
              <div
                v-if="dropdownOpen"
                class="absolute left-0 z-10 mt-1 w-full bg-white rounded-xl shadow-lg py-2 px-0"
              >
                <div class="relative px-2 pb-2">
                  <span class="absolute  transform -translate-y-1/2 text-gray-400 pointer-events-none" style="left:1.2rem;top:43%;">
                    <!-- Search icon SVG -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <circle cx="11" cy="11" r="7" stroke="currentColor" />
                      <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-linecap="round"/>
                    </svg>
                  </span>
                  <input
                    v-model="search"
                    type="text"
                    placeholder="Search..."
                    class="w-full pl-8 pr-3 py-2 text-sm focus:outline-none bg-white border border-gray-200 rounded-lg shadow-none"
                    @click.stop
                  />
                </div>
                <div v-for="b in filteredBusinesses" :key="b.label"
                  @click="selectBusiness(b)"
                  class="px-4 py-2 cursor-pointer hover:bg-blue-50 rounded-lg mx-2 mt-1"
                  :class="{ 'bg-blue-100 font-semibold': form.business.label === b.label }"
                >
                  <div>{{ b.label }}</div>
                  <div class="text-xs text-gray-500">{{ b.address }}</div>
                </div>
                <div v-if="filteredBusinesses.length === 0" class="px-4 py-2 text-gray-400 text-sm">No results found</div>
              </div>
            </div>
          </div>
  
          <!-- Quantity and Type -->
          <div class="grid grid-cols-[160px_1fr] items-center gap-x-5">
            <div class="flex items-center gap-3">
              <font-awesome-icon :icon="['fas', 'layer-group']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Quantity</span>
            </div>
            <div class="flex items-center gap-8">
              <input type="number" min="1" max="30" v-model="form.quantity" class="w-16 rounded-lg border py-2 text-sm font-medium focus:outline-none focus:border-blue-500 border-blue-300 text-gray-900" />
              
            </div>
          </div>
  
          <!-- Post on -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5 mb-2">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'calendar-alt']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Post on</span>
            </div>
            <div>
              <div class="w-full max-w-xl">
                
                <div class="flex items-center">
                  <div style="position: relative; display: inline-block;">
                    <input
                      type="date"
                      v-model="form.date"
                      ref="dateInputRef"
                      :class="['rounded-lg border border-gray-300 px-4 py-2 text-sm w-44 focus:outline-none focus:border-blue-500 cursor-pointer', 'date-pretty']"
                      style="position: absolute; left: 0; top: 0;  color: transparent; background: transparent; z-index: 2;"
                    />
                    <div
                      class="rounded-lg border border-gray-300 px-4 py-2 text-sm w-44 bg-white absolute left-0 top-0 pointer-events-none flex items-center"
                      style="z-index: 1;"
                    >
                      {{ formattedDate }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
  

          <!-- Question Section (was Media) -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'question-circle']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Question</span>
            </div>
            <div>
              <div class="bg-white rounded-t-xl border-t border-l border-r border-gray-200 w-full max-w-xl mb-0">
                <div class="flex items-center gap-6 px-6 pt-4 mb-2">
                  <label class="flex items-center gap-2">
                    <input type="radio" value="ai" v-model="form.questionType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write with AI</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="radio" value="manual" v-model="form.questionType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write your own</span>
                  </label>
                </div>
                <div class="border-t border-gray-200"></div>
                <div>
                  <textarea
                    v-if="form.questionType === 'ai'"
                    v-model="form.questionPrompt"
                    class="w-full bg-gray-50 border border-gray-200 px-4 py-3 text-sm text-gray-400 resize-none focus:outline-none focus:border-blue-500"
                    rows="4"
                    placeholder="Provide an overview of the topic, including key themes and relevant background information. The more specific the details, the more tailored and effective the AI-generated questions will be."
                  ></textarea>
                </div>
              </div>
              <div v-if="form.questionType === 'ai' && validationError && validationError.includes('question')" class="text-red-600 text-sm mt-1">{{ validationError }}</div>
              <template v-if="form.questionType === 'manual'">
                <div class="text-xs text-gray-500 mt-1 ml-1 mb-4">You can write the Questions in the next step. AI Help will be available.</div>
              </template>
            </div>
          </div>
          <!-- Answer Section (was Content) -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'comment-dots']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Answer</span>
            </div>
            <div>
              <div class="bg-white rounded-t-xl border-t border-l border-r border-gray-200 w-full max-w-xl mb-0">
                <div class="flex items-center gap-6 px-6 pt-4 mb-2">
                  <label class="flex items-center gap-2">
                    <input type="radio" value="ai" v-model="form.answerType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write with AI</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="radio" value="manual" v-model="form.answerType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write your own</span>
                  </label>
                </div>
                <div class="border-t border-gray-200"></div>
                <div>
                  <textarea
                    v-if="form.answerType === 'ai'"
                    v-model="form.answerPrompt"
                    class="w-full bg-gray-50 border border-gray-200 px-4 py-3 text-sm text-gray-400 resize-none focus:outline-none focus:border-blue-500"
                    rows="4"
                    placeholder="Provide an overview of the topic, including key themes and relevant background information. The more specific the details, the more tailored and effective the AI-generated answers will be."
                  ></textarea>
                  <div v-if="form.answerType === 'ai' && validationError && validationError.includes('answer')" class="text-red-600 text-sm mt-1">{{ validationError }}</div>
                </div>
              </div>
              <template v-if="form.answerType === 'manual'">
                <div class="text-xs text-gray-500 mt-1 ml-1 mb-4">You can write the Answers in the next step. AI Help will be available.</div>
              </template>
            </div>
          </div>
  
          
        </form>
      </div>
      <div v-if="step === 2" class="px-8 py-2">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
          <div class="bg-gray-50 border border-gray-200 rounded-[7px] flex items-center justify-between px-2 py-3">
            <div class="text-xs font-semibold text-gray-700 tracking-wide">QUESTIONS & ANSWERS</div>
            <div class="text-xs font-semibold text-gray-700 tracking-wide">SCHEDULE DATE</div>
          </div>
          <!-- Add Question button at top right when no questions -->
          <div v-if="questions.length === 0" class="flex justify-end mt-2 mb-0">
            <button
              class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition"
              @click="addQuestion"
            >
              Add Question
            </button>
          </div>
          <!-- Q&A List or No Data State -->
          <div v-if="questions.length > 0">
            <div v-for="(qa, idx) in questions" :key="idx" class="flex items-start gap-4 mt-2 mb-4">
              <!-- Q/A Group -->
              <div class="flex-1 flex flex-col ">
                <!-- Q -->
                <div class="flex items-center gap-2 border border-gray-200 rounded-[7px] rounded-bl-none rounded-br-none py-2 px-2">
                  <span class="text-sm font-semibold text-gray-700 w-6">Q:</span>
                  <template v-if="editingIndex === idx && editingType === 'q'">
                    <input
                      v-model="editValue"
                      class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-blue-500 bg-white"
                      placeholder="Enter question..."
                      @keyup.enter="saveEdit(idx, 'q')"
                    />
                    <button
                      class="ml-2 px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition"
                      :disabled="!editValue.trim()"
                      @click="saveEdit(idx, 'q')"
                    >Add</button>
                    <button
                      class="ml-1 px-3 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold text-sm hover:bg-gray-300 transition"
                      @click="cancelEdit"
                    >&#10005;</button>
                  </template>
                  <template v-else>
                    <span class="flex-1 text-sm text-gray-900 font-bold" v-if="qa.q">{{ qa.q }}</span>
                    <span class="flex-1 text-sm text-gray-400" v-else>Type your question...</span>
                    <button
                      class="ml-2 px-2 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-100 transition flex items-center"
                      @click="startEdit(idx, 'q', qa.q)"
                    >
                      <font-awesome-icon :icon="['fas', qa.q ? 'pencil-alt' : 'pen']" class="text-[12px] mr-1" />
                      <span v-if="!qa.q">Write</span>
                    </button>
                    <button
                      v-if="qa.q"
                      class="ml-1 px-2 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-100 transition flex items-center"
                      @click="startEdit(idx, 'q', qa.q)"
                    >
                      <font-awesome-icon :icon="['fas', 'redo']" class="text-[12px]" />
                    </button>
                  </template>
                </div>
                <!-- A -->
                <div class="flex items-center gap-2 border border-gray-200 rounded-[7px] rounded-tl-none rounded-tr-none py-2 px-2">
                  <span class="text-sm font-semibold text-gray-700 w-6">A:</span>
                  <template v-if="editingIndex === idx && editingType === 'a'">
                    <input
                      v-model="editValue"
                      class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-blue-500 bg-white"
                      placeholder="Enter answer..."
                      @keyup.enter="saveEdit(idx, 'a')"
                    />
                    <button
                      class="ml-2 px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition"
                      :disabled="!editValue.trim()"
                      @click="saveEdit(idx, 'a')"
                    >Add</button>
                    <button
                      class="ml-1 px-3 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold text-sm hover:bg-gray-300 transition"
                      @click="cancelEdit"
                    >&#10005;</button>
                  </template>
                  <template v-else>
                    <span class="flex-1 text-sm text-gray-900" v-if="qa.a">{{ qa.a }}</span>
                    <span class="flex-1 text-sm text-gray-400" v-else>Type your answer...</span>
                    <button
                      class="ml-2 px-2 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-100 transition flex items-center"
                      @click="startEdit(idx, 'a', qa.a)"
                    >
                      <font-awesome-icon :icon="['fas', qa.a ? 'pencil-alt' : 'pen']" class="text-[12px] mr-1" />
                      <span v-if="!qa.a">Write</span>
                    </button>
                    <button
                      v-if="qa.a"
                      class="ml-1 px-2 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-100 transition flex items-center"
                      @click="startEdit(idx, 'a', qa.a)"
                    >
                      <font-awesome-icon :icon="['fas', 'redo']" class="text-[12px]" />
                    </button>
                  </template>
                </div>
              </div>
              <!-- Date and Trash -->
              <div class="flex items-center gap-2 mt-2">
                <div style="position: relative; display: inline-block;">
                  <input
                    type="date"
                    v-model="qa.date"
                    :class="['rounded-lg border border-gray-300 px-4 py-2 text-sm w-44 focus:outline-none focus:border-blue-500 cursor-pointer', 'date-pretty']"
                    style="position: relative; left: 0; top: 0; color: transparent; background: transparent; z-index: 2;"
                  />
                  <div
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm w-44 bg-white absolute left-0 top-0 pointer-events-none flex items-center"
                    style="z-index: 1;"
                  >
                    {{ qa.date ? (new Date(qa.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })) : '' }}
                  </div>
                </div>
                <div>
                  <button class="text-gray-400 hover:text-red-500" @click="removeQA(idx)">
                    <font-awesome-icon :icon="['fas', 'trash']" class="text-lg" />
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="flex flex-col items-center justify-center py-16">
            <svg width="64" height="64" fill="none" viewBox="0 0 24 24">
              <rect x="4" y="4" width="16" height="16" rx="2" fill="#f3f4f6"/>
              <rect x="7" y="8" width="10" height="2" rx="1" fill="#d1d5db"/>
              <rect x="7" y="12" width="7" height="2" rx="1" fill="#d1d5db"/>
              <rect x="7" y="16" width="5" height="2" rx="1" fill="#d1d5db"/>
            </svg>
            <div class="text-gray-400 text-lg mt-4 mb-2">No data</div>
          </div>
        </div>
      </div>
      
      <template #footer>
        <div class="flex justify-end gap-3 items-center w-full mt-1 px-8 pb-1">
          <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
          <button
            v-if="step === 1"
            @click="goToStep2"
            class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
          >
            Preview {{ form.quantity }} Q&As &rarr;
          </button>
          <button
            v-if="step === 2"
            @click="saveQuestionAnswers"
            :class="[
              'px-7 py-2 rounded-lg text-white font-semibold text-base transition flex items-center gap-2',
              questions.length === 0 ? 'bg-blue-100 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'
            ]"
            :disabled="questions.length === 0"
          >
            <font-awesome-icon :icon="['fas', 'check-circle']" class="text-white" />
            {{ 'Approve ' + questions.length + ' Q&As' }}
          </button>
        </div>
      </template>
    </Modal>
  </template>
  
  <script setup>
  import { ref, reactive, watch, computed, onMounted, onBeforeUnmount } from 'vue'
  import Modal from './Modal.vue'
  import { useNotificationStore } from '@/store/notification'
  
  const props = defineProps({
    modelValue: Boolean,
  })
  const emit = defineEmits(['update:modelValue'])
  
  const step = ref(1)

  // Business dropdown logic
  const businesses = [
    { label: 'Test zulqarnain lab', address: 'johr town lahore, lahore, Pakistan' },
    { label: 'ABC Clinic', address: 'defence, lahore, Pakistan' },
    // Add more businesses as needed
  ]
  const today = new Date().toISOString().slice(0, 10)
  const form = reactive({
    business: businesses[0],
    quantity: 1,
    type: 'Default',
    postOn: 'all',
    date: today,
    sameSettings: true,
    questionType: 'ai',
    questionPrompt: '',
    answerType: 'ai',
    answerPrompt: '',
    ignoreBusinessInfo: false,
  })
  const dropdownOpen = ref(false)
  const search = ref('')
  const filteredBusinesses = computed(() =>
    businesses.filter(b =>
      b.label.toLowerCase().includes(search.value.toLowerCase()) ||
      b.address.toLowerCase().includes(search.value.toLowerCase())
    )
  )
  function selectBusiness(b) {
    form.business = b
    dropdownOpen.value = false
    search.value = ''
  }
  function handleClickOutside(event) {
    if (!event.target.closest('.custom-dropdown')) {
      dropdownOpen.value = false
    }
  }
  onMounted(() => document.addEventListener('mousedown', handleClickOutside))
  onBeforeUnmount(() => document.removeEventListener('mousedown', handleClickOutside))

  // Define the types array for the select dropdown
  const types = ['Default', 'Event', 'Offer', 'Update']

  // Function to reset the form fields to their initial values
  function resetForm() {
    form.quantity = 1
    form.postOn = 'all'
    form.date = today
    form.sameSettings = true
    form.questionType = 'ai'
    form.questionPrompt = ''
    form.answerType = 'ai'
    form.answerPrompt = ''
    form.ignoreBusinessInfo = false
    form.business = businesses[0]
  }

  const isOpen = ref(true)
  function toggleOpen() {
    isOpen.value = !isOpen.value
  }

  const dateInputRef = ref(null)
  const formattedDate = computed(() => {
    if (!form.date) return ''
    const d = new Date(form.date)
    if (isNaN(d)) return ''
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  })

  // Step 2: Multiple questions and answers logic
  const questions = ref([])

  // Watch for changes in quantity and update questions array dynamically
  watch(() => form.quantity, (newQty, oldQty) => {
    if (step.value !== 2) return; // Only update in step 2
    const current = questions.value.length;
    if (newQty > current) {
      // Add new empty QAs
      for (let i = current; i < newQty; i++) {
        questions.value.push({ q: '', a: '', date: form.date });
      }
    } else if (newQty < current) {
      // Remove extra QAs
      questions.value.splice(newQty);
    }
  });
 
  watch(() => props.modelValue, (val) => {
    if (!val) step.value = 1
  })

  function emitClose() {
    emit('update:modelValue', false)
    step.value = 1
    resetForm()
    questions.value = [] // Clear Q&A array on close
  }

  // Step 2: Q&A editing state
  const editingIndex = ref(null)
  const editingType = ref(null) // 'q' or 'a'
  const editValue = ref('')

  function startEdit(idx, type, value) {
    editingIndex.value = idx
    editingType.value = type
    editValue.value = value || ''
  }
  function saveEdit(idx, type) {
    if (!editValue.value.trim()) return
    if (type === 'q') questions.value[idx].q = editValue.value.trim()
    if (type === 'a') questions.value[idx].a = editValue.value.trim()
    editingIndex.value = null
    editingType.value = null
    editValue.value = ''
  }
  function cancelEdit() {
    editingIndex.value = null
    editingType.value = null
    editValue.value = ''
  }
  function removeQA(idx) {
    questions.value.splice(idx, 1)
  }

  function addQuestion() {
    questions.value.push({ q: '', a: '', date: form.date });
  }

  const validationError = ref('')

  function goToStep2() {
    validationError.value = ''
    // Only validate question prompt
    if (form.questionType === 'ai' && !form.questionPrompt.trim()) {
      validationError.value = 'Provide question prompt or select write your own.'
      return
    }
    step.value = 2
    // Always match questions to quantity
    const qty = form.quantity
    if (questions.value.length < qty) {
      for (let i = questions.value.length; i < qty; i++) {
        questions.value.push({ q: '', a: '', date: form.date })
      }
    } else if (questions.value.length > qty) {
      questions.value.splice(qty)
    }
  }

  const notificationStore = useNotificationStore()

  function saveQuestionAnswers() {
    // Check for empty questions or answers
    const hasEmpty = questions.value.some(qa => !qa.q.trim() || !qa.a.trim())
    if (hasEmpty) {
      notificationStore.error(
        'All questions and answers must be filled out before proceeding.',
        7000,
        {
          showSupport: true,
          showRefresh: true,
          detected: new Date().toISOString().replace('T', ' ').replace(/\..+/, ' UTC')
        }
      )
      return
    }
    // Emit the created Q&As to the parent before closing
    emit('add-question', questions.value.map(qa => ({
      question: qa.q,
      answer: qa.a,
      date: qa.date,
      business: form.business.label,
    })))
    questions.value = [] // Clear Q&A array on close
    emit('update:modelValue', false)
    // In a real application, you would send questions.value to your backend API
    console.log('Saving questions:', questions.value)
  }
  </script>
  
  <style scoped>
  input[type="radio"] {
    accent-color: #2563eb;
  }
  
  .custom-dropdown { user-select: none; }
  .custom-dropdown input[type='text']::-webkit-input-placeholder { color: #b0b0b0; }
  .custom-dropdown input[type='text']:-ms-input-placeholder { color: #b0b0b0; }
  .custom-dropdown input[type='text']::placeholder { color: #b0b0b0; }
  </style>