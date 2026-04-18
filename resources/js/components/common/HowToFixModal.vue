<template>
  <!-- Modal Backdrop -->
  <Transition name="fade">
    <div v-if="isOpen" 
         class="fixed inset-0 bg-black bg-opacity-50 z-50"
         @click="$emit('close')"></div>
  </Transition>

  <!-- Modal -->
  <Transition name="modal">
    <div v-if="isOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="bg-[#0B0B1F] rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden"
           @click.stop>
        
        <!-- Header --> 
        <div class="flex items-center justify-between p-6 border-b !border-gray-800">
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-100">How to Fix</h2>
          </div>
          <button @click="$emit('close')" 
                  class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-140px)]">
          <!-- Issue Info -->
          <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-100 mb-2">{{ issueTitle }}</h3>
            <p class="text-sm text-gray-600">{{ issueDescription }}</p>
          </div>

          <!-- Loading State -->
          <div v-if="isLoading" class="flex items-center justify-center py-8">
            <div class="flex items-center gap-3">
              <svg class="animate-spin w-5 h-5 text-blue-600" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span class="text-gray-600">Generating fix instructions...</span>
            </div>
          </div>

          <!-- Error State -->
          <div v-else-if="error" class="bg-[#131327] border border-red-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
              <svg class="w-5 h-5 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
              </svg>
              <h4 class="text-red-800 font-medium">Error</h4>
            </div>
            <p class="text-red-700 text-sm">{{ error }}</p>
            <button @click="$emit('retry')" 
                    class="mt-3 text-sm bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition-colors">
              Try Again
            </button>
          </div>

          <!-- Success State - Show Fix Instructions -->
          <div v-else-if="fixInstructions" class="space-y-4">
            <div class="bg-#131327 border !border-gray-800 rounded-lg p-4">
              <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-blue-600" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <h4 class="text-blue-800 font-medium mt-2">Fix Instructions</h4>
              </div>
              <div class="text-blue-700 text-sm whitespace-pre-line leading-relaxed">
                {{ fixInstructions }}
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="text-center py-8 text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
            <p class="text-sm">No fix instructions available</p>
          </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end gap-3 p-6 border-t !border-gray-800 bg-[#0B0B1F]">
          <button @click="$emit('close')" 
                  class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
            Close
          </button>
      
        </div>
      </div>
    </div>
  </Transition>
</template>

<script>
export default {
  name: 'HowToFixModal',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    issueTitle: {
      type: String,
      default: ''
    },
    issueDescription: {
      type: String,
      default: ''
    },
    isLoading: {
      type: Boolean,
      default: false
    },
    fixInstructions: {
      type: String,
      default: ''
    },
    error: {
      type: String,
      default: ''
    }
  },
  emits: ['close', 'retry', 'apply-fix'],
  watch: {
    isOpen(newVal) {
      if (newVal) {
        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden'
      } else {
        // Restore body scroll when modal is closed
        document.body.style.overflow = 'auto'
      }
    }
  },
  beforeUnmount() {
    // Cleanup: restore body scroll if component is destroyed while modal is open
    document.body.style.overflow = 'auto'
  }
}
</script>

<style scoped>
/* Transition styles */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.modal-enter-active, .modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from, .modal-leave-to {
  opacity: 0;
  transform: scale(0.95);
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Animation for loading spinner */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .max-w-2xl {
    max-width: 95vw;
  }
  
  .p-4 {
    padding: 0.5rem;
  }
  
  .p-6 {
    padding: 1rem;
  }
}
</style>
