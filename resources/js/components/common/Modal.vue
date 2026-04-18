<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: ''
  },
  subtitle: {
    type: String,
    default: ''
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', 'full'].includes(value)
  },
  closable: {
    type: Boolean,
    default: true
  },
  closeOnBackdrop: {
    type: Boolean,
    default: true
  },
  closeOnEscape: {
    type: Boolean,
    default: true
  },
  persistent: {
    type: Boolean,
    default: false
  },
  zIndex: {
    type: Number,
    default: 1000
  },
  footerStyle:{
    type:String,
    default:""
  },
  containerStyle:{
    type:String,
    default:""
  },
  modalBodyClass: {
    type: String,
    default: ''
  },
  modalHeaderClass: {
    type: String,
    default: ''
  },
  modalFooterClass: {
    type: String,
    default: ''
  }
})

const emit = defineEmits(['update:modelValue', 'close', 'open'])

const modalRef = ref(null)
const isVisible = ref(props.modelValue)

// Size classes mapping
const sizeClasses = {
  xs: 'max-w-xs',
  sm: 'max-w-sm',
  md: 'max-w-md',
  lg: 'max-w-lg',
  xl: 'max-w-xl',
  '2xl': 'max-w-2xl',
  '3xl': 'max-w-3xl',
  '4xl': 'max-w-4xl',
  '5xl': 'max-w-5xl',
  '6xl': 'max-w-6xl',
  full: 'max-w-full mx-4'
}

// Watch for modelValue changes
watch(() => props.modelValue, (newValue) => {
  isVisible.value = newValue
  if (newValue) {
    document.body.style.overflow = 'hidden'
    emit('open')
  } else {
    document.body.style.overflow = ''
    emit('close')
  }
})

// Close modal function
const closeModal = () => {
  if (props.persistent) return

  isVisible.value = false
  emit('update:modelValue', false)
  emit('close')
}

// Handle backdrop click
const handleBackdropClick = (event) => {
  if (props.closeOnBackdrop && event.target === event.currentTarget) {
    closeModal()
  }
}

// Handle escape key
const handleEscapeKey = (event) => {
  if (props.closeOnEscape && event.key === 'Escape' && isVisible.value) {
    closeModal()
  }
}

// Lifecycle hooks
onMounted(() => {
  document.addEventListener('keydown', handleEscapeKey)
  if (isVisible.value) {
    document.body.style.overflow = 'hidden'
  }
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleEscapeKey)
  document.body.style.overflow = ''
})
</script>

<template>
  <Teleport to="body">
    <Transition name="modal" enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0"
      enter-to-class="opacity-100" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100"
      leave-to-class="opacity-0">
      <div v-if="isVisible" ref="modalRef" class="modal-backdrop" :style="{ zIndex }" @click="handleBackdropClick">
        <Transition name="modal-content" enter-active-class="transition duration-300 ease-out"
          enter-from-class="opacity-0 transform scale-95 translate-y-4"
          enter-to-class="opacity-100 transform scale-100 translate-y-0"
          leave-active-class="transition duration-200 ease-in"
          leave-from-class="opacity-100 transform scale-100 translate-y-0"
          leave-to-class="opacity-0 transform scale-95 translate-y-4">
          <div v-if="isVisible" :class="['rounded-2xl shadow-2xl w-full max-h-[90vh] overflow-hidden flex flex-col', sizeClasses[size] , props.containerStyle]"        
           role="dialog" aria-modal="true"
            :aria-labelledby="title ? 'modal-title' : undefined">
            <slot name="image"></slot>
            <!-- Modal Header -->
            <div v-if="title || $slots.header || closable" class="modal-header" :class="props.modalHeaderClass">
              <slot name="header">
                <div class="flex flex-col gap-2">
                  <h3 v-if="title" id="modal-title" class="modal-title text-white" :class="props.modalHeaderClass">
                    {{ title }}
                  </h3>
                  <h5 v-if="subtitle" class="text-sm text-gray-500">{{ subtitle }}</h5>
              </div>
              </slot>

              <button v-if="closable" @click="closeModal" class="modal-close-btn" aria-label="Close modal">
                <svg class="modal-close-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <!-- Modal Body -->
            <div :class="['modal-body', props.modalBodyClass]">
              <slot>
                <!-- <Modal content goes here... -->
              </slot>
            </div>

            <!-- Modal Footer -->
            <div
            v-if="$slots.footer"
            :class="[
              'flex justify-end gap-3 flex-shrink-0 px-6 pt-4 pb-6 sm:px-6 max-sm:px-4 border-t border-t-[#E5E7EB] dark:border-t-[#374151]',
              props.footerStyle,
              props.modalFooterClass
            ]"
          >
            <slot name="footer"></slot>
          </div>

          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  backdrop-filter: blur(2px);
}

.modal-container {
  /* background: white; */
  border-radius: 1rem;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  width: 100%;
  max-height: 90vh;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem 1.5rem 0 1.5rem;
  flex-shrink: 0;
  background-color: #131327;
}

.modal-title {
  font-size: 24px;
  font-weight: 600;
  margin-bottom: 10px;
  color: rgb(18, 18, 18);
  margin: 0;
}

.modal-close-btn {
  background: none;
  border: none;
  padding: 0.5rem;
  border-radius: 0.5rem;
  /* color: #6B7280; */
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-close-btn:hover {
  color: #F3F4F6;
  /* color: #374151; */
}

.modal-close-btn:focus {
  outline: none;
  ring: 2px;
  ring-color: #A259FF;
  ring-offset: 2px;
}

.modal-close-icon {
  width: 1.25rem;
  height: 1.25rem;
}

.modal-body {
  padding: 0.5rem 1.5rem 1.5rem 1.5rem;
  overflow-y: auto;
  flex: 1;
}

.modal-footer {
  /* padding: 1rem 1.5rem 1.5rem 1.5rem; */
  /* border-top: 1px solid #E5E7EB; */
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  flex-shrink: 0;
}

.fs-modal-body {
  overflow: hidden !important;
}


/* Dark theme support */
@media (prefers-color-scheme: dark) {
  .modal-container {
    /* background: white; */
    color: black;
  }

  .modal-header {
    border-bottom-color: #374151;
  }

  .modal-title {
    color: black;
  }

  .modal-close-btn {
    color: #9CA3AF;
  }

  .modal-close-btn:hover {
    background-color: #374151;
    color: #D1D5DB;
  }

  .modal-footer {
    border-top-color: #374151;
  }
}

/* Mobile responsive */
@media (max-width: 640px) {
  .modal-backdrop {
    padding: 0.5rem;
  }

  .modal-container {
    max-height: 95vh;
  }

  .modal-header,
  .modal-body,
  .modal-footer {
    padding-left: 1rem;
    padding-right: 1rem;
  }
}
</style>
