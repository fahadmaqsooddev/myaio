<template>
  <Transition name="slide">
    <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 z-40" @click.self="closeDrawer">
      <Transition name="fade">
        <div v-if="isOpen"
          class="fixed right-0 top-0 h-full bg-white shadow-xl transition-transform duration-300 ease-in-out w-full max-w-[1400px] lg:w-[1100px] overflow-hidden flex">
          <!-- Left Panel - Main Content -->
          <div class="flex-1 max-w-[620px] overflow-y-auto">
            <!-- Header -->
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center mb-4">
                <button @click="closeDrawer" class="flex items-center text-gray-600 hover:text-gray-800">
                  <font-awesome-icon icon="arrow-left" class="w-4 h-4 mr-2" />
                  <span class="text-sm">Back to editor</span>
                </button>
              </div>

              <div class="flex items-center mb-4">
                <span class="text-sm text-gray-500 mr-3">AI Premium Credits: 6/90</span>
                <font-awesome-icon icon="question-circle" class="w-4 h-4 text-gray-400" />
              </div>

              <!-- Progress Bar -->
              <div class="w-64 bg-gray-200 rounded-full h-2 mb-6">
                <div class="bg-green-500 h-2 rounded-full" style="width: 6.67%"></div>
              </div>

              <!-- Title Section -->
              <h1 class="text-xl font-semibold text-gray-900 mb-2">Complete SEO Article</h1>
              <p class="text-sm text-gray-600">Build powerful SEO articles from one keyword using a smart Brief,
                SERP-driven insights, and keyword targeting—all in one place.</p>
            </div>

            <!-- Content -->
            <div class="p-6 space-y-6">
              <!-- Content Folder Selection -->
              <div>
                <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">
                  Select Content Folder (Required):
                </label>
                <div class="relative">
                  <select v-model="selectedFolder" disabled
                    class="w-full p-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent appearance-none cursor-not-allowed">
                    <option value="all-articles">All Articles</option>
                    <option value="blog-posts">Blog Posts</option>
                    <option value="guides">Guides</option>
                  </select>
                  <font-awesome-icon icon="chevron-down"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                </div>
              </div>

              <!-- Folder Settings -->
              <div class="border border-gray-200 rounded-lg">
                <button @click="toggleSection('folderSettings')" disabled
                  class="w-full flex items-center justify-between p-4 hover:bg-gray-50 rounded-lg cursor-not-allowed">
                  <div class="flex items-center">
                    <font-awesome-icon icon="cog" class="w-5 h-5 text-green-500 mr-3" />
                    <span class="font-medium text-gray-900">Folder settings</span>
                  </div>
                  <font-awesome-icon v-if="!expandedSections.folderSettings" icon="chevron-down"
                    class="w-4 h-4 text-gray-400" />
                  <font-awesome-icon v-else icon="chevron-up" class="w-4 h-4 text-gray-400" />
                </button>

                <div v-if="expandedSections.folderSettings" class="px-4 pb-4 space-y-4">
                  <!-- Settings Toggles -->
                  <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-700">Generate Meta Data</span>
                    <button @click="settings.generateMetaData = !settings.generateMetaData" :class="['relative inline-flex h-5 w-9 items-center rounded-full transition-colors',
                      settings.generateMetaData ? 'bg-green-500' : 'bg-gray-300']">
                      <span :class="['inline-block h-3 w-3 transform rounded-full bg-white transition-transform',
                        settings.generateMetaData ? 'translate-x-5' : 'translate-x-1']"></span>
                    </button>
                  </div>

                  <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-700">Bold Focus Terms</span>
                    <button @click="settings.boldFocusTerms = !settings.boldFocusTerms" :class="['relative inline-flex h-5 w-9 items-center rounded-full transition-colors',
                      settings.boldFocusTerms ? 'bg-green-500' : 'bg-gray-300']">
                      <span :class="['inline-block h-3 w-3 transform rounded-full bg-white transition-transform',
                        settings.boldFocusTerms ? 'translate-x-5' : 'translate-x-1']"></span>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Content Type -->
              <div>
                <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Content Type</label>
                <input v-model="settings.contentType" disabled
                  class="w-full p-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent cursor-not-allowed" />
              </div>

              <!-- Content Prompt -->
              <div>
                <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Content
                  Prompt</label>
                <input v-model="settings.contentPrompt" disabled
                  class="w-full p-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent cursor-not-allowed"
                  placeholder="Enter a topic (e.g what is digital marketing)" />
              </div>

              <!-- Action Buttons -->
              <div class="flex items-center space-x-4 pt-4">
                <button @click="publishToEditor" v-if="dataProcessing == false"
                  class="bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-6 rounded-lg flex items-center transition-colors">
                  <span class="text-sm">Publish to Editor</span>
                  <font-awesome-icon icon="arrow-right" class="w-4 h-4 ml-2" />
                </button>
                <button disabled="true" v-if="dataProcessing == true"
                  class="bg-green-400 text-white font-medium py-3 px-6 rounded-lg flex items-center transition-colors">
                  <span class="text-sm">Generating Article</span>
                  <font-awesome-icon icon="spinner" class="w-4 h-4 ml-2" spin />
                </button>
                <button @click="clearInputs"
                  class="text-gray-600 hover:text-gray-800 font-medium py-3 px-4 flex items-center transition-colors">
                  <font-awesome-icon icon="times" class="w-4 h-4 mr-2" />
                  <span class="text-sm">Clear Inputs</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Right Panel -->
          <div class="flex-1 bg-gray-50 border-l border-gray-200 overflow-hidden flex flex-col">
            <!-- Tabs -->
            <div class="border-b border-gray-200 bg-white">
              <div class="flex space-x-8 px-6">
                <button @click="activeTab = 'outputs'"
                  :class="['py-4 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'outputs' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700']">
                  New Outputs
                </button>
                <button @click="activeTab = 'log'"
                  :class="['py-4 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'log' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700']">
                  Log
                </button>
                <button @click="activeTab = 'history'"
                  :class="['py-4 px-1 border-b-2 font-medium text-sm transition-colors',
                    activeTab === 'history' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700']">
                  History
                </button>
              </div>
            </div>

            <!-- Tab Content -->
            <div class="flex-1 overflow-y-auto">
              <div v-if="activeTab === 'log'" class="p-6">
                <h3 class="text-gray-600 mb-6">Generate a comprehensive article on {{ settings.contentPrompt }}</h3>

                <!-- Progress Steps -->
                <div class="space-y-0">
                  <div v-for="(step, index) in logSteps" :key="step.id" class="flex items-start relative">
                    <!-- Vertical Line -->
                    <div v-if="index < logSteps.length - 1" class="absolute left-3 top-8 h-16 border-l-2 border-dotted"
                      :style="{ borderColor: step.completed === true ? '#bbf7d0' : step.completed === false ? '#fecaca' : '#d1d5db' }">
                    </div>

                    <!-- circle with icon -->
                    <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center mr-4 relative z-10"
                      :class="{
                        'bg-green-500': step.completed === true,
                        'bg-red-500': step.completed === false,
                        'bg-gray-300': step.completed === null
                      }">
                      <font-awesome-icon
                        :icon="step.completed === true ? 'check' : step.completed === false ? 'times' : 'clock'"
                        class="w-3 h-3 text-white" />
                    </div>

                    <!-- Step Content -->
                    <div class="flex-1 pb-8">
                      <h4 class="font-medium text-gray-900 text-sm mb-1">{{ step.title }} <font-awesome-icon
                          v-if="step.completed == null" icon="spinner" spin class="ml-2" /></h4>
                      <p v-if="step.description" class="text-xs text-gray-500">{{ step.description }}</p>
                    </div>
                  </div>
                </div>
              </div>
              <div v-if="activeTab === 'outputs'" class="p-6">
                <p class="text-gray-500 text-center">No new outputs yet.</p>
              </div>

              <div v-if="activeTab === 'history'" class="p-6">
                <p class="text-gray-500 text-center">No history available.</p>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </div>
  </Transition>
</template>

<script>
import { ref, reactive, watch } from 'vue'
export default {
  name: 'SEOArticleDrawer',
  props: {
    isOpen: {
      type: Boolean,
      default: false,
    },
    dataFetched: {
      type: Boolean,
      default: false
    },
    isGeneratingBlog: {
      type: Boolean,
      default: false
    }
  },
  setup(props, { emit }) {
    const activeTab = ref('log')
    const selectedFolder = ref('all-articles')
    const dataProcessing = ref(false)

    const expandedSections = reactive({
      folderSettings: false
    })

    const settings = reactive({
      generateMetaData: true,
      boldFocusTerms: true,
      contentType: 'Blog post',
      contentPrompt: 'development'
    })
    const logSteps = reactive([]);
    const allSteps = reactive([
      {
        id: 1,
        title: 'Processing Information Retrieval',
        description: '',
        completed: false
      },
      {
        id: 2,
        title: 'Headings Outline — Generating H1 → H2 → H3 structure',
        description: '',
        completed: false
      },
      {
        id: 3,
        title: 'Content Brief — Drafting brief with key terms & questions...',
        description: '',
        completed: false
      },
      {
        id: 4,
        title: 'Article Generation — Writing full article...',
        description: '',
        completed: false
      },
      {
        id: 5,
        title: 'Microsemantic Refiners — Applying Generate FAQ...',
        description: '',
        completed: false
      }
    ])

    const toggleSection = (sectionId) => {
      expandedSections[sectionId] = !expandedSections[sectionId]
    }

    const closeDrawer = () => {
      emit('close')
    }

    const publishToEditor = () => {
      dataProcessing.value = true
      emit('generate');
      logSteps.splice(0);
      // show first step immediately, with "pending" state
      logSteps.push({ ...allSteps[0], completed: null });
    };
    watch(
      () => props.isGeneratingBlog,
      (newVal) => {
        if (newVal == true) {
          dataProcessing.value = true
          logSteps.splice(0);
          logSteps.push({ ...allSteps[0], completed: null });
        } else {
          return
        }
      })
    watch(
      () => props.dataFetched,
      (newVal) => {
        if (newVal === true) {
          logSteps[0].completed = true

          allSteps.slice(1).forEach((step, index) => {
            logSteps.push({ ...step, completed: true })
            emit('showData')
            dataProcessing.value = false
            // setTimeout(() => {
            // }, (index + 1) * 3000)
          })

          // setTimeout(() => {
          //   dataProcessing.value = false
          // }, (allSteps.length - 1) * 3000)
        }

        if (newVal === false) {
          logSteps[0].completed = false

          allSteps.slice(1).forEach((step, index) => {
            setTimeout(() => {
              logSteps.push({ ...step, completed: false })
            }, (index + 1) * 3000)
          })

          setTimeout(() => {
            dataProcessing.value = false
            emit('showData')
          }, (allSteps.length - 1) * 3000)
        }
      }
    )

    const clearInputs = () => {
      settings.contentPrompt = ''
      settings.contentType = ''
    }

    return {
      activeTab,
      selectedFolder,
      expandedSections,
      settings,
      logSteps,
      toggleSection,
      closeDrawer,
      publishToEditor,
      clearInputs,
      dataProcessing
    }
  }
}
</script>

<style scoped>
/* Custom scrollbar */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f8fafc;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Remove default select styling */
select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
}

/* Focus styles */
input:focus,
select:focus {
  outline: none;
}

/* Mobile optimizations */
@media (max-width: 1024px) {
  .lg\:w-\[1400px\] {
    width: 100%;
  }

  .flex-1:last-child {
    display: none;
  }
}

@media (max-width: 768px) {
  .max-w-\[620px\] {
    max-width: 100%;
  }
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-enter-active,
.slide-leave-active {
  transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
  transform: translateX(100%);
}

::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f8fafc;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
}

input:focus,
select:focus {
  outline: none;
}

@media (max-width: 1024px) {
  .lg\:w-\[1400px\] {
    width: 100%;
  }

  .flex-1:last-child {
    display: none;
  }
}

@media (max-width: 768px) {
  .max-w-\[620px\] {
    max-width: 100%;
  }
}
</style>