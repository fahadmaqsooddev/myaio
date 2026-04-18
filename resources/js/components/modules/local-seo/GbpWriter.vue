<template>
  <div class="min-h-screen ">
    <!-- Main Container -->
    <div class="container mx-auto px-4 py-16">
      <!-- Header Section -->
      <div class="text-center mb-16">
        <h1 class="text-4xl font-bold text-white mb-6">AI Google Business Profile Writer</h1>
        <p class="text-gray-300 text-lg max-w-3xl mx-auto">
          Are you looking to get high-quality copy written fast? AI-driven writing tools can help you craft content that is both creative and engaging. This description was written by AI too.
        </p>
      </div>

      <!-- Templates Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto mb-16">
        <!-- Template Cards -->
        <div v-for="template in templates" :key="template.id" 
             class="bg-white rounded-2xl p-6 flex flex-col h-full">
          <div class="flex justify-between items-center gap-4 mb-4">
            <!-- Icon -->
            <div class="flex-shrink-0">
              <img v-if="template.icon === 'briefcase'" 
                   src="https://storage.googleapis.com/sagroup-static/searchatlas/briefcase.png" 
                   alt="Briefcase" 
                   class="w-10 h-10">
              <img v-else-if="template.icon === 'google'" 
                   src="https://www.google.com/favicon.ico" 
                   alt="Google" 
                   class="w-10 h-10">
            </div>

            <!-- Star Icon -->
            <div class="flex-shrink-0">
              <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                </path>
              </svg>
            </div>
          </div>

          <!-- Content -->
          <div class="flex-grow">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ template.title }}</h3>
            <p class="text-gray-600 text-sm leading-relaxed">{{ template.description }}</p>
          </div>

          <!-- Button - Always at bottom -->
          <div class="mt-6">
            <button @click="openModal(template)" 
                    class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200">
              Try this template
            </button>
          </div>
        </div>
      </div>

      <!-- Footer Link -->
      <div class="text-center">
        <a href="/content/ai-content-generator" 
           class="text-blue-400 hover:text-blue-300 font-medium transition-colors duration-200">
          AI Generate SEO Optimized Content for Your Website
        </a>
      </div>
    </div>

    <!-- Modal Component -->
    <AIContentModal 
      :isOpen="isModalOpen" 
      :template="selectedTemplate"
      @close="closeModal" 
    />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import AIContentModal from './AIContentModal.vue'

// Template data
const templates = ref([
  {
    id: 1,
    icon: 'briefcase',
    title: 'Business or Product Name',
    description: 'Generate a winning name for your business or product.',
    placeholder: 'Gym software that helps gym owners manage their gym with less stress and make more money.',
    keywordsPlaceholder: 'ninja'
  },
  {
    id: 2,
    icon: 'briefcase',
    title: 'Company Bio',
    description: 'Tell your company\'s story with a captivating bio.',
    placeholder: 'Tech startup focused on AI solutions for healthcare providers.',
    keywordsPlaceholder: 'innovation, healthcare'
  },
  {
    id: 3,
    icon: 'google',
    title: 'Google My Business - Event Post',
    description: 'Generate event details for your Google My Business event posts',
    placeholder: 'Summer sale event at our store with 50% off on all items.',
    keywordsPlaceholder: 'summer, sale, discount'
  },
  {
    id: 4,
    icon: 'google',
    title: 'Google My Business - Offer Post',
    description: 'Generate offer details for your Google My Business offer posts',
    placeholder: 'Buy one get one free on selected items this weekend.',
    keywordsPlaceholder: 'BOGO, weekend, special'
  },
  {
    id: 5,
    icon: 'google',
    title: 'Google My Business - Product Description',
    description: 'Generate product descriptions for your Google My Business',
    placeholder: 'Organic coffee beans sourced directly from Colombian farmers.',
    keywordsPlaceholder: 'organic, coffee, Colombian'
  },
  {
    id: 6,
    icon: 'google',
    title: 'Google My Business - What\'s New Post',
    description: 'Generate What\'s New post updates for Google My Business',
    placeholder: 'We\'ve expanded our menu with new vegan options and gluten-free desserts.',
    keywordsPlaceholder: 'new menu, vegan, gluten-free'
  }
])

// Modal state
const isModalOpen = ref(false)
const selectedTemplate = ref(null)

// Functions
const openModal = (template) => {
  selectedTemplate.value = template
  isModalOpen.value = true
}

const closeModal = () => {
  isModalOpen.value = false
  selectedTemplate.value = null
}
</script>

<style scoped>
/* Additional custom styles if needed */
</style>