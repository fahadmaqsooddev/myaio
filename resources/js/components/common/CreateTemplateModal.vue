<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <h3 class="text-2xl font-bold text-gray-900 mb-1">Create an email template</h3>
        <p class="text-gray-600 text-base">Create email templates for various professional and personal communication needs.</p>
      </div>
    </template>

    <div class="px-8 pb-6 pt-2 flex flex-col gap-6">
      <div>
        <label for="template-name" class="block text-sm font-medium text-gray-700 mb-1">
          <span class="text-red-500">*</span> Name
        </label>
        <input
          type="text"
          id="template-name"
          v-model="templateData.name"
          placeholder="Template name"
          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-blue-500 focus:border-blue-500"
        />
      </div>

      <div>
        <label for="email-subject" class="block text-sm font-medium text-gray-700 mb-1">
          <span class="text-red-500">*</span> Subject
        </label>
        <input
          type="text"
          id="email-subject"
          v-model="templateData.subject"
          placeholder="Email subject"
          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-blue-500 focus:border-blue-500"
        />
      </div>

      <div>
        <label for="email-content" class="block text-sm font-medium text-gray-700 mb-1">
          <span class="text-red-500">*</span> Body
        </label>
        <div class="border border-gray-300 rounded-md overflow-hidden">
          <div ref="quillEditor" class="min-h-[200px]" style="height: 200px;"></div>
        </div>
      </div>

      <div class="mb-4">
        <p class="text-sm text-gray-600 mb-3">Use these variables when referencing the website and the individual you are contacting.</p>
        <div class="flex flex-wrap gap-2">
          <button v-for="variable in variables" :key="variable.name"
            @click="insertVariable(variable.name)"
            type="button"
            class="px-3 py-1 bg-gray-100 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-200"
          >
            + {{ variable.label }}
          </button>
        </div>
      </div>
    </div>

    <template #footer>
      <div class="flex justify-end gap-3 items-center w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <button
          @click="emitClose"
          type="button"
          class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base"
        >
          Cancel
        </button>
        <button
          @click="saveTemplate"
          type="submit"
          class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
        >
          Create template
        </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, defineProps, defineEmits, onMounted, onUnmounted, watch, nextTick } from 'vue';
import Modal from './Modal.vue'; // Assuming Modal.vue is in the same directory

const props = defineProps({
  modelValue: { // Controls modal visibility (v-model)
    type: Boolean,
    default: false,
  },
  initialData: { // For pre-populating form in edit mode
    type: Object,
    default: () => ({ name: '', subject: '', body: '' }),
  },
  isEditing: { // To differentiate between create and edit
    type: Boolean,
    default: false,
  }
});

const emit = defineEmits(['update:modelValue', 'create-template']);

const templateData = ref({
  name: '',
  subject: '',
  body: '', // This will hold the HTML content from Quill
  tag: '' // Assuming templates might have tags
});

const quillEditor = ref(null);
let quillInstance = null; // To hold the Quill editor instance

const variables = [
  { name: 'website_url', label: 'Website URL' },
  { name: 'first_name', label: 'First name' },
  { name: 'last_name', label: 'Last name' },
  { name: 'contact_title', label: 'Contact title' },
  { name: 'photo_url', label: 'Photo URL' },
  { name: 'twitter_url', label: 'Twitter URL' },
  { name: 'linkedin_url', label: 'LinkedIn URL' },
  { name: 'github_url', label: 'GitHub URL' }
];

// Watch for modelValue changes to initialize/destroy Quill and populate data
watch(() => props.modelValue, (newVal) => {
  if (newVal) {
    // When modal opens, populate with initial data or reset
    Object.assign(templateData.value, props.initialData);
    nextTick(() => {
      initializeQuill();
    });
  } else {
    // When modal closes, destroy Quill and reset data
    destroyQuill();
    resetForm();
  }
}, { immediate: true }); // Run immediately to catch initial true value

const initializeQuill = () => {
  // Only initialize if element exists and Quill is not already initialized
  if (quillEditor.value && !quillInstance && window.Quill) {
    quillInstance = new window.Quill(quillEditor.value, {
      theme: 'snow', // Matches the image's clean look
      placeholder: 'Email content',
      modules: {
        toolbar: [
          ['bold', 'italic', 'underline'],
          [{ 'list': 'ordered' }, { 'list': 'bullet' }],
          ['link', 'image'], // 'image' button
          ['clean']
        ]
      }
    });

    // Set initial content if editing
    if (templateData.value.body) {
      quillInstance.root.innerHTML = templateData.value.body;
    }

    // Update templateData.body on text changes
    quillInstance.on('text-change', () => {
      templateData.value.body = quillInstance.root.innerHTML;
    });

    // Custom handler for image button (if you want to open a custom modal)
    quillInstance.getModule('toolbar').addHandler('image', () => {
      // In a real app, you'd emit an event to the parent
      // to open your custom image upload modal (e.g., ImageUploadModal.vue)
      // For now, Quill's default image handler (URL prompt) will be used
      // unless overridden with a custom solution.
      // Example of custom image handling:
      const input = document.createElement('input');
      input.setAttribute('type', 'file');
      input.setAttribute('accept', 'image/*');
      input.click();

      input.onchange = async () => {
        const file = input.files[0];
        if (file) {
          // Simulate image upload to get a URL
          const imageUrl = await simulateImageUpload(file); // Replace with actual upload logic
          insertImageIntoQuill(imageUrl);
        }
      };
    });

  } else if (!window.Quill) {
     // Dynamically load Quill if it's not present (good for development, consider build system for production)
    console.warn("Quill.js not found. Attempting to load...");
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://cdn.quilljs.com/1.3.6/quill.snow.css';
    document.head.appendChild(link);

    const script = document.createElement('script');
    script.src = 'https://cdn.quilljs.com/1.3.6/quill.min.js';
    script.onload = () => {
      initializeQuill(); // Retry initialization after script loads
    };
    document.head.appendChild(script);
  }
};

const destroyQuill = () => {
  if (quillInstance) {
    quillInstance = null;
    // Clear the editor's DOM content to prevent memory leaks/zombie instances
    if (quillEditor.value) {
      quillEditor.value.innerHTML = '';
    }
  }
};

const resetForm = () => {
  templateData.value = {
    name: '',
    subject: '',
    body: '',
    tag: ''
  };
};

const emitClose = () => {
  emit('update:modelValue', false);
};

const insertVariable = (variableName) => {
  if (quillInstance) {
    const range = quillInstance.getSelection(true);
    if (range) {
      quillInstance.insertText(range.index, `{{ ${variableName} }}`, 'bold', true);
      quillInstance.setSelection(range.index + `{{ ${variableName} }}`.length);
    } else {
      quillInstance.insertText(quillInstance.getLength(), `{{ ${variableName} }}`, 'bold', true);
    }
    quillInstance.focus();
  }
};

const insertImageIntoQuill = (url) => {
  if (quillInstance && url) {
    const range = quillInstance.getSelection(true);
    quillInstance.insertEmbed(range.index, 'image', url);
    quillInstance.setSelection(range.index + 1); // Move cursor after the image
  }
};

// Simulate image upload (replace with actual API call)
const simulateImageUpload = async (file) => {
  return new Promise(resolve => {
    const reader = new FileReader();
    reader.onloadend = () => {
      // In a real app, you'd send file to server and get a public URL
      // For now, return a Blob URL for preview
      resolve(reader.result); // This is a data URL
    };
    reader.readAsDataURL(file);
  });
};

const saveTemplate = () => {
  // Basic validation
  if (!templateData.value.name || !templateData.value.subject || !templateData.value.body) {
    alert('Please fill in all required fields (Name, Subject, Body).');
    return;
  }

  emit('create-template', { ...templateData.value, id: props.initialData.id || Date.now() });
  emitClose();
};

onMounted(() => {
  // If Quill.js is already loaded globally, it will initialize
  // If not, the watch effect will handle dynamic loading
  // if props.modelValue is initially true.
});

onUnmounted(() => {
  destroyQuill();
});
</script>

<style scoped>
/* Ensure Quill's default styles are present.
   If you installed Quill via npm, import these in your main.js/App.vue:
   import 'quill/dist/quill.core.css';
   import 'quill/dist/quill.snow.css';
   If you're dynamically loading, the CSS link is added in initializeQuill.
*/
.fas {
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
}
</style>