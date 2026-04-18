<template>
    <Modal :modelValue="modelValue" @update:modelValue="emitClose" :size="step === 2 ? '6xl' : '3xl'" :closable="true">
      <template #header>
        <div class="pt-6 px-8 pb-2">
          <span class="text-xs text-gray-500 font-medium">Step {{ step }} of 2</span>
          <div class="text-3xl font-bold text-gray-900 mt-2 mb-1">Generate GBP Post(s)</div>
        </div>
      </template>
      <div v-if="step === 1" class="px-8 pb-0 pt-2">
        <form class="grid grid-rows-[auto_auto_auto_auto_auto_auto_auto_auto] gap-y-3">
          <!-- Business -->
          <div class="grid grid-cols-[160px_1fr] items-center gap-x-5">
            <div class="flex items-center gap-3">
              <font-awesome-icon :icon="['fas', 'briefcase']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Business</span>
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
              <span class="block text-sm font-semibold text-gray-700">Type</span>
              <select v-model="form.type" class="rounded-lg border px-4 py-2 text-sm font-medium focus:outline-none focus:border-blue-500 border-blue-300 text-gray-900">
                <option v-for="t in types" :key="t" :value="t">{{ t }}</option>
              </select>
            </div>
          </div>
  
          <!-- Post on -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'calendar-alt']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Post on</span>
            </div>
            <div>
              <div class="bg-gray-50 rounded-xl border border-gray-200 pt-4 pb-12 w-full max-w-xl">
                <div class="flex items-center px-6 gap-6 mb-2">
                  <label class="flex items-center gap-2">
                    <input type="radio" value="all" v-model="form.postOn" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">All together</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="radio" value="separately" v-model="form.postOn" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Separately</span>
                  </label>
                </div>
                <div class="border-t border-gray-200 my-2"></div>
                <div class="flex items-center px-6 gap-2 mt-2">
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
  
          <!-- General Settings -->
          <div class="grid grid-cols-[160px_1fr] items-center gap-x-5 my-3">
            <div class="flex items-center gap-3">
              <font-awesome-icon :icon="['fas', 'cog']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">General <br> Settings</span>
            </div>
            <div class="flex items-center gap-3">
              <button
                type="button"
                @click="form.sameSettings = !form.sameSettings"
                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none"
                :class="form.sameSettings ? 'bg-blue-600' : 'bg-gray-200'"
              >
                <span class="sr-only">Toggle same settings</span>
                <span
                  :class="form.sameSettings ? 'translate-x-6' : 'translate-x-1'"
                  class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                />
              </button>
              <span class="text-sm text-gray-900">Use same settings for all posts</span>
            </div>
          </div>
  
          <!-- General Prompts: Media -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'image']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Media</span>
            </div>
            <div>
              <div class="bg-white rounded-t-xl border-t border-l border-r border-gray-200 w-full max-w-xl mb-0">
                <div class="flex items-center gap-6 px-6 pt-4 mb-2">
                  <label class="flex items-center gap-2">
                    <input type="radio" value="ai" v-model="form.mediaType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">AI Generate</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="radio" value="upload" v-model="form.mediaType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Upload</span>
                  </label>
                </div>
                <div class="border-t border-gray-200"></div>
                <div>
                  <textarea
                    v-if="form.mediaType === 'ai'"
                    v-model="form.mediaPrompt"
                    class="w-full bg-gray-50 border border-gray-200 px-4 py-3 text-sm text-gray-400 resize-none focus:outline-none focus:border-blue-500"
                    rows="2"
                    placeholder="Describe your image to the AI e.g A group of happy people in a park..."
                  ></textarea>
                </div>
              </div>
              <template v-if="form.mediaType === 'upload'">
                <div class="text-xs text-gray-500 mt-1 ml-1 mb-4">You can upload individual images in the next step. AI Help will also be available.</div>
              </template>
              <!-- file input is not shown for upload, only info text -->
            </div>
          </div>
  
          <!-- General Prompts: Content -->
          <div class="grid grid-cols-[160px_1fr] items-start gap-x-5">
            <div class="flex items-center gap-3 pt-2">
              <font-awesome-icon :icon="['fas', 'bars']" class="text-blue-600 text-lg" />
              <span class="block text-sm font-semibold text-gray-700">Content</span>
            </div>
            <div>
              <div class="bg-white rounded-t-xl border-t border-l border-r border-gray-200 w-full max-w-xl mb-0">
                <div class="flex items-center gap-6 px-6 pt-4 mb-2">
                  <label class="flex items-center gap-2">
                    <input type="radio" value="ai" v-model="form.contentType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write with AI</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="radio" value="manual" v-model="form.contentType" class="accent-blue-600 w-5 h-5" />
                    <span class="text-sm font-normal text-gray-900">Write your own</span>
                  </label>
                </div>
                <div class="border-t border-gray-200"></div>
                <div>
                  <textarea
                    v-if="form.contentType === 'ai'"
                    v-model="form.contentPrompt"
                    class="w-full bg-gray-50 border border-gray-200 px-4 py-3 text-sm text-gray-400 resize-none focus:outline-none focus:border-blue-500"
                    rows="4"
                    placeholder="What should the post be about? e.g ABC Corp is organizing a meeting in the Central Park..."
                  ></textarea>
                  <template v-if="form.contentType === 'manual'">
                    <div></div>
                  </template>
                </div>
              </div>
              <template v-if="form.contentType === 'manual'">
                <div class="text-xs text-gray-500 mt-1 ml-1 mb-4">You can write the post content in the next step.</div>
              </template>
              <div class="flex items-center mt-2">
                <input type="checkbox" v-model="form.ignoreBusinessInfo" id="ignoreBusinessInfo" class="mr-2" />
                <label for="ignoreBusinessInfo" class="text-sm text-gray-700">Ignore business background info</label>
              </div>
            </div>
          </div>
  
          <!-- Info Bar -->
          <div class="flex justify-center items-start mt-6">
            <div class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2  w-full justify-start">
              <font-awesome-icon :icon="['fas', 'info-circle']" class="text-blue-600" />
              Posts, schedule date, image and content can be modified in the next step.
            </div>
          </div>
        </form>
      </div>
      <div v-if="step === 2" class="px-8 py-2">
        <div
          class="mb-2 font-bold text-lg cursor-pointer select-none flex flex-col items-start gap-0"
          @click="toggleOpen"
        >
          <div class="flex items-center gap-2">
            <font-awesome-icon :icon="['fas', isOpen ? 'chevron-up' : 'chevron-down']" class="text-base transition-transform duration-200" />
            <span>Test zulqarnain lab</span>
          </div>
          <span class="text-xs text-gray-500 font-normal">johr town lahore, lahore, Pakistan</span>
        </div>
        <div v-if="isOpen">
          <div class="bg-white rounded-xl border border-gray-200 shadow-sm w-full max-w-full">
            <div class="grid grid-cols-[120px_200px_1fr_180px_40px] items-center px-4 py-2 border-b border-gray-200 font-semibold text-xs text-gray-700">
              <div>TYPE</div>
              <div>IMAGE <font-awesome-icon :icon="['fas', 'info-circle']" class="text-gray-400" /></div>
              <div>POST CONTENT</div>
              <div class="mx-6">SCHEDULED DATE</div>
              <div></div>
            </div>
            <div v-for="(post, idx) in posts" :key="idx" class="grid grid-cols-[120px_200px_1fr_180px_40px] items-start px-4 py-2 gap-y-2 border-b border-gray-100">
              <!-- TYPE -->
              <div>
                <button class="px-2 py-1 rounded-lg bg-gray-100 text-gray-700 font-semibold border border-gray-300 cursor-default text-xs flex items-center gap-2">
                  <font-awesome-icon :icon="['fas', 'newspaper']" class="text-sm" />
                  {{ post.type }}
                </button>
              </div>
              <!-- IMAGE UPLOAD -->
              <div>
                <div
                  class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg h-28 w-44 cursor-pointer relative bg-gray-50 hover:bg-gray-100"
                  @click="triggerFileInput(idx)"
                >
                  <input
                    :id="`fileInput-${idx}`"
                    type="file"
                    class="hidden"
                    accept="image/*"
                    @change="e => onFileChange(e, idx)"
                  />
                  <template v-if="!post.image">
                    <font-awesome-icon :icon="['fas', 'cloud-upload-alt']" class="text-2xl text-gray-400 mb-2" />
                    <span class="text-xs text-gray-500">Upload Image</span>
                  </template>
                  <template v-else>
                    <div class="relative w-full h-full group">
                      <img :src="post.image" alt="Uploaded" class="object-cover w-full h-full" />
                      <div
                        class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-200 rounded-lg"
                        @click.stop
                      >
                        <button
                          class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition"
                          title="View"
                          @click.stop="viewImage(idx)"
                        >
                          <font-awesome-icon :icon="['fas', 'eye']" class="text-gray-700 text-lg" />
                        </button>
                        <button
                          class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition"
                          @click.stop="removeImage(idx)"
                          title="Remove"
                        >
                          <font-awesome-icon :icon="['fas', 'trash']" class="text-gray-700 text-lg" />
                        </button>
                      </div>
                    </div>
                  </template>
                </div>
              </div>
              <!-- POST CONTENT -->
              <div class="flex flex-col gap-1">
                <div class="flex items-start w-full gap-x-4">
                  <label class="text-xs text-gray-400 flex items-center gap-1  pt-1">
                    Description
                    <font-awesome-icon :icon="['fas', 'sync-alt']" class="text-gray-300 text-xs" />
                  </label>
                  <textarea
                    v-model="post.content"
                    class="flex-1 bg-white border border-gray-200 px-3 py-1 text-xs text-gray-900 rounded-lg resize-none focus:outline-none focus:border-blue-500 h-32"
                    rows="5"
                    placeholder="Use **text** for bold and *text* for italic and ***text*** for both bold and italic"
                  ></textarea>
                </div>
                <div class="flex items-center gap-2 mt-1">
                  <span class="text-xs text-gray-500">Button</span>
                  <select
                    v-model="post.buttonType"
                    class="rounded border px-2 py-1 text-xs bg-white focus:outline-none text-gray-900 w-40"
                  >
                    <option value="none">None</option>
                    <option value="learnMore">Learn More</option>
                    <option value="order">Order</option>
                    <option value="book">Book</option>
                    <!-- Add more options as needed -->
                  </select>
                </div>
              </div>
              <!-- SCHEDULED DATE -->
              <div class="flex items-center mx-6">
                <input
                  type="date"
                  v-model="post.date"
                  class="rounded-lg border border-gray-300 px-3 py-1 text-xs w-32 focus:outline-none focus:border-blue-500 bg-white mt-0"
                />
              </div>
              <!-- DELETE ICON -->
              <div class="flex items-center justify-center">
                <button class="hover:bg-gray-200 rounded-full p-2" title="Delete Post" @click="handleDeletePost(idx)">
                  <font-awesome-icon :icon="['fas', 'trash']" class="text-gray-400 text-xs" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Image View Modal -->
      <div v-if="showImageModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70">
        <div class="relative bg-white rounded-lg shadow-lg p-4 max-w-2xl w-full flex flex-col items-center">
          <button class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 text-2xl" @click="showImageModal = false">&times;</button>
          <img :src="imageModalUrl" alt="Full View" class="max-h-[70vh] w-auto rounded" />
        </div>
      </div>
      <template #footer>
        <div class="flex justify-end gap-3 items-center w-full mt-2 px-1 pb-1">
          <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
          <button
            v-if="step === 1"
            @click="goToStep2"
            class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
          >
            Preview {{ form.quantity }} Post<span v-if="form.quantity > 1">s</span> &rarr;
          </button>
          <button
            v-if="step === 2"
            @click="savePost"
            class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition flex items-center gap-2"
          >
            <font-awesome-icon :icon="['fas', 'check-circle']" class="text-white" />
            {{ isEditMode ? 'Update Post' : 'Create ' + posts.length + ' Post' + (posts.length > 1 ? 's' : '') }}
          </button>
        </div>
      </template>
    </Modal>
  </template>
  
  <script setup>
  import { ref, reactive, watch, computed } from 'vue'
  import Modal from './Modal.vue'
  
  const props = defineProps({
    modelValue: Boolean,
    editPost: Object,
    editIndex: Number
  })
  const emit = defineEmits(['update:modelValue', 'add-post', 'update-post'])
  
  const step = ref(1)
  const types = ['Update', 'Event', 'Offer']

  const isOpen = ref(true)
  function toggleOpen() {
    isOpen.value = !isOpen.value
  }

  const form = reactive({
    quantity: 1,
    type: 'Update',
    postOn: 'all',
    date: '2025-07-14',
    sameSettings: true,
    mediaType: 'ai',
    mediaPrompt: '',
    contentType: 'ai',
    contentPrompt: '',
    ignoreBusinessInfo: false,
  })

  const dateInputRef = ref(null)
  const formattedDate = computed(() => {
    if (!form.date) return ''
    const d = new Date(form.date)
    if (isNaN(d)) return ''
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  })

  // Step 2: Multiple posts logic
  const posts = ref([])
  const showImageModal = ref(false)
  const imageModalUrl = ref('')

  const isEditMode = ref(false)
  const editIdx = ref(null)

  watch(() => props.editPost, (val) => {
    if (val) {
      // Edit mode: initialize form and posts with the post to edit
      isEditMode.value = true
      editIdx.value = props.editIndex
      step.value = 2
      posts.value = [{ ...val }]
    }
  }, { immediate: true })

  watch(() => props.modelValue, (val) => {
    if (!val) step.value = 1
  })

  function goToStep2() {
    posts.value = Array.from({ length: form.quantity }, () => ({
      type: form.type,
      image: '',
      content: '',
      buttonType: 'none',
      date: form.date,
      status: 'Scheduled',
      business: 'Test zulqarnain lab',
    }))
    step.value = 2
  }

  function triggerFileInput(idx) {
    const input = document.getElementById(`fileInput-${idx}`)
    if (input) input.click()
  }
  function onFileChange(e, idx) {
    const file = e.target.files[0]
    if (!file) return
    const reader = new FileReader()
    reader.onload = (event) => {
      posts.value[idx].image = event.target.result
    }
    reader.readAsDataURL(file)
  }
  function removeImage(idx) {
    posts.value[idx].image = ''
    const input = document.getElementById(`fileInput-${idx}`)
    if (input) input.value = ''
  }
  function viewImage(idx) {
    imageModalUrl.value = posts.value[idx].image
    showImageModal.value = true
  }
  function handleDeletePost(idx) {
    posts.value.splice(idx, 1)
    if (posts.value.length === 0) {
      step.value = 1
    }
  }
  function savePost() {
    if (isEditMode.value) {
      emit('update-post', { post: posts.value[0], index: editIdx.value })
    } else {
      emit('add-post', posts.value)
    }
    emitClose()
    resetForm()
  }
  function emitClose() {
    emit('update:modelValue', false)
    step.value = 1
    resetForm()
  }
  function resetForm() {
    form.quantity = 1
    form.type = 'Update'
    form.postOn = 'all'
    form.date = '2025-07-14'
    form.sameSettings = true
    form.mediaType = 'ai'
    form.mediaPrompt = ''
    form.contentType = 'ai'
    form.contentPrompt = ''
    form.ignoreBusinessInfo = false
    posts.value = []
    isEditMode.value = false
    editIdx.value = null
  }
  </script>
  
  <style scoped>
  input[type="radio"] {
    accent-color: #2563eb;
  }

  </style>