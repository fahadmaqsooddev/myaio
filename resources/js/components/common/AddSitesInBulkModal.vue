<template>
    <!-- Modal Overlay -->
    <Transition name="modal">
        <div v-if="visible" class="fixed inset-0 z-[9999] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-black bg-opacity-50" @click="closeModal"></div>

            <!-- Modal Container -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <!-- Modal Content -->
                <div 
                    class="bg-white rounded-lg text-left overflow-visible shadow-xl transform transition-all w-full max-w-2xl relative"
                    @click.stop
                >
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6">
                        <!-- Header -->
                        <div class="flex items-start mb-6">
                            <!-- Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Title and Description -->
                            <div class="ml-4 flex-1">
                                <h1 class="text-xl font-semibold text-gray-900">Add Sites in Bulk</h1>
                                <p class="text-sm text-gray-600 mt-1">
                                    Divide URLs by commas or in a new line <span class="font-semibold">Import up to 20 Sites</span>
                                </p>
                            </div>

                            <!-- Close button -->
                            <button @click="closeModal"
                                class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Form Content -->
                        <div class="space-y-4">
                            <!-- Country and Type Selectors -->
                            <div class="flex gap-4">
                                <!-- Country Selector -->
                                <div class="flex-1">
                                    <CountrySelector 
                                        v-model="formData.country" 
                                        :defaultCountry="'US'"
                                        :enabledCountryCode="false"
                                        selectorDisplayStyle="z-[10000] bg-white"
                                        dropdownZIndex="z-[10000]"
                                    />
                                </div>

                                <!-- Type Selector -->
                                <div class="flex-1">
                                    <CustomDropdown 
                                        :triggerText="selectedType"
                                        dropdownClass="z-[10000]"
                                    >
                                        <template #trigger="{ isOpen }">
                                            <button 
                                                type="button"
                                                class="flex items-center justify-between w-full px-4 py-2 text-left bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:border-black"
                                                :class="{ 'border-black': isOpen }"
                                            >
                                                <span class="text-black font-medium">{{ selectedType }}</span>
                                                <svg 
                                                    class="w-5 h-5 transition-transform duration-200" 
                                                    :class="{ 'rotate-180': isOpen }"
                                                    fill="none" 
                                                    stroke="currentColor" 
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template #content="{ close }">
                                            <div class="py-1">
                                                <div v-for="type in types" 
                                                     :key="type.value"
                                                     @click="selectType(type.value); close()"
                                                     class="px-4 py-2 cursor-pointer text-black font-medium hover:bg-gray-50"
                                                     :class="selectedType === type.value ? 'bg-gray-50' : ''"
                                                >
                                                    {{ type.label }}
                                                </div>
                                            </div>
                                        </template>
                                    </CustomDropdown>
                                </div>

                                <!-- Import from file button -->
                                <button @click="importFromFile"
                                    class="px-4 py-2 text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-2 whitespace-nowrap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Import from file
                                </button>
                            </div>

                            <!-- URL Input Area -->
                            <div class="relative">
                                <div class="flex">
                                    <!-- Line Numbers -->
                                    <div class="line-numbers py-3 pr-3 text-right text-gray-400 bg-gray-50 select-none" style="min-width: 40px;">
                                        <div v-for="n in (formData.urls.split('\n').length || 1)" :key="n" class="text-sm">
                                            {{ n }}
                                        </div>
                                    </div>
                                    <!-- Textarea -->
                                    <textarea 
                                        v-model="formData.urls"
                                        rows="10"
                                        placeholder="Enter URLs separated by commas or new lines..."
                                        class="w-full px-3 py-3 border border-gray-300 rounded-r-md focus:outline-none focus:border-black text-sm resize-none font-mono"
                                        style="border-top-left-radius: 0; border-bottom-left-radius: 0; color: #000;"
                                        @keydown.enter="handleEnterKey"
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Checkbox -->
                            <div class="flex items-center">
                                <input 
                                    v-model="formData.markAsSavedProjects"
                                    type="checkbox" 
                                    id="savedProjects"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                />
                                <label for="savedProjects" class="ml-2 text-sm text-gray-700">
                                    Mark all added sites as "Saved Projects"
                                </label>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="mt-6 flex justify-end gap-3">
                            <button @click="closeModal"
                                class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                                Cancel
                            </button>
                            <button @click="importSites"
                                class="px-6 py-2 text-white bg-purple-600 hover:bg-purple-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                                Import sites
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import CustomDropdown from './CustomDropdown.vue'
import CountrySelector from './CountrySelector.vue'

const props = defineProps({
    visible: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['close', 'import-sites'])

const showTypeDropdown = ref(false)
const selectedType = ref('Domain')
const formData = ref({
    country: null, // Will be set by CountrySelector
    type: 'Domain',
    urls: '',
    markAsSavedProjects: false
})



const types = [
    { value: 'Domain', label: 'Domain' },
    { value: 'Sub Domain', label: 'Sub Domain' },
    { value: 'Target Page', label: 'Target Page' },
    { value: 'Sub Folder', label: 'Sub Folder' }
]

watch(() => props.visible, (newVal) => {
    console.log('Modal visible prop changed:', newVal)
    if (newVal) {
        document.body.style.overflow = 'hidden'
    } else {
        document.body.style.overflow = ''
    }
}, { immediate: true })

// Watch for country changes
watch(() => formData.value.country, (newCountry) => {
    console.log('Country selected:', newCountry)
}, { deep: true })

const closeModal = () => {
    showTypeDropdown.value = false
    emit('close')
}

const selectType = (type) => {
    selectedType.value = type
    formData.value.type = type
    showTypeDropdown.value = false
}

const importFromFile = () => {
    const input = document.createElement('input')
    input.type = 'file'
    input.accept = '.txt,.csv,.xls,.xlsx'
    input.addEventListener('change', handleFileUpload)
    input.click()
}

const handleFileUpload = (event) => {
    const file = event.target.files[0]
    if (file) {
        const reader = new FileReader()
        reader.onload = (e) => {
            formData.value.urls = e.target.result
        }
        reader.readAsText(file)
    }
}

const importSites = () => {
    // Parse URLs and validate
    const urls = formData.value.urls
        .split(/[,\n]/)
        .map(url => url.trim())
        .filter(url => url.length > 0)

    if (urls.length === 0) {
        alert('Please enter at least one URL')
        return
    }

    if (urls.length > 20) {
        alert('Maximum 20 sites allowed')
        return
    }

    // Emit the import-sites event with the form data
    emit('import-sites', {
        urls: urls,
        country: formData.value.country?.iso2 || 'US',
        type: formData.value.type,
        markAsSavedProjects: formData.value.markAsSavedProjects
    })

    // Reset form and close modal
    formData.value.urls = ''
    formData.value.markAsSavedProjects = false
    closeModal()
}

const handleEnterKey = (e) => {
    // Don't prevent the default behavior - let the newline be added
    // Just ensure we're not over the 20 line limit
    const currentLines = formData.value.urls.split('\n').length;
    if (currentLines >= 20) {
        e.preventDefault();
        return;
    }
}

// Handle click outside dropdown
const handleClickOutside = (e) => {
    if (!e.target.closest('.modal-content')) {
        showTypeDropdown.value = false
    }
}

onMounted(() => {
    console.log('Modal mounted - visible:', props.visible)
    document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside)
    document.body.style.overflow = ''
})
</script>

<style scoped>
.line-numbers {
    border: 1px solid #e5e7eb;
    border-right: none;
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}

.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
</style> 