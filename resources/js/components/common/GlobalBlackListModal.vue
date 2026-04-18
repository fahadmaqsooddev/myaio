<template>
    <Modal
      :modelValue="modelValue"
      @update:modelValue="$emit('update:modelValue', $event)"
      :closable="true"
      :size="'4xl'"
      @close="$emit('close')"
    >
      <div class="pb-2">
        <h2 class="text-2xl font-semibold mb-1">Global domains blacklist</h2>
        <div class="text-gray-500 mb-6">
          Add the domains you wish to exclude from search results to this global domain black list. Divide URL's by commas.<br/>
          You also have the option to customize the black list for individual campaigns as needed.
        </div>
        <div class="mb-6">
          <textarea
            ref="inputRef"
            v-model="textareaValue"
            @keydown="handleKeyDown"
            @keyup="handleKeyUp"
            @input="handleInput"
            :placeholder="domains.length === 0 && !hasStartedTyping ? 'Type domain and press Enter or comma to add...' : ''"
            class="w-full h-96 resize-none border border-gray-300 rounded-lg p-3 text-base bg-white relative focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-gray-900 overflow-y-auto"
            style="padding-left: 45px; min-height: 400px; max-height: 400px; font-family: inherit; line-height: 1.5;"
          ></textarea>
        </div>
        <div class="flex items-center justify-between mt-2">
          <button type="button" class="flex items-center text-blue-600 hover:underline text-sm font-medium" @click="triggerFileInput">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Import from file
          </button>
                          <input ref="fileInput" type="file" accept=".csv,.xls,.xlsx" style="display:none" @change="handleFileChange" />
          <div class="flex gap-3">
            <button type="button" class="px-4 py-2 rounded bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors" @click="$emit('update:modelValue', false)">Cancel</button>
            <button type="button" class="px-4 py-2 rounded bg-blue-600 text-white font-medium hover:bg-blue-700 transition-colors" :disabled="domains.length === 0" @click="updateList">Update list</button>
          </div>
        </div>
      </div>
    </Modal>
  </template>
  
  <script setup>
  import { ref, watch, nextTick, computed } from 'vue';
  import Modal from './Modal.vue';
  
  const props = defineProps({
    modelValue: Boolean,
    initialDomains: {
      type: Array,
      default: () => []
    }
  });
  
  const emit = defineEmits(['update:modelValue', 'close', 'update']);
  
  const domains = ref(props.initialDomains || []);
  const inputRef = ref(null);
  const fileInput = ref(null);
  const currentInput = ref('');
  const hasStartedTyping = ref(false);
  
  // Generate the full textarea content
  const textareaValue = computed({
    get() {
      const lines = [];
      
      // Add completed domains
      domains.value.forEach((domain, index) => {
        lines.push(`${index + 1}. ${domain}`);
      });
      
      // Add current input line with next number only if user has started typing
      if (hasStartedTyping.value || currentInput.value.trim()) {
        const nextNumber = domains.value.length + 1;
        lines.push(`${nextNumber}. ${currentInput.value}`);
      }
      
      return lines.join('\n');
    },
    set(value) {
      if (!value.trim()) {
        domains.value = [];
        currentInput.value = '';
        hasStartedTyping.value = false;
        return;
      }
  
      const lines = value.split('\n');
      const newDomains = [];
      let lastInput = '';
  
      // Process each line
      for (let i = 0; i < lines.length; i++) {
        const line = lines[i].trim();
        
        if (line.match(/^\d+\.\s*/)) {
          const domain = line.replace(/^\d+\.\s*/, '');
          
          if (i === lines.length - 1) {
            // Last line is current input
            lastInput = domain;
            if (domain.trim()) {
              hasStartedTyping.value = true;
            }
          } else if (domain.trim()) {
            // Completed domain
            newDomains.push(domain.trim());
          }
        }
      }
  
      domains.value = newDomains;
      currentInput.value = lastInput;
    }
  });
  
  function handleKeyDown(event) {
    // Mark that user has started typing on first keypress
    if (!hasStartedTyping.value && event.key.length === 1) {
      hasStartedTyping.value = true;
    }
  
    // Handle Enter key
    if (event.key === 'Enter') {
      event.preventDefault();
      addDomainFromInput();
      return;
    }

    // Handle Backspace when current input is empty
    if (event.key === 'Backspace' && !currentInput.value) {
      if (domains.value.length > 0) {
        domains.value.pop();
        nextTick(() => {
          if (inputRef.value) {
            inputRef.value.focus();
            setTimeout(() => {
              const textarea = inputRef.value;
              const lines = textarea.value.split('\n');
              const lastLine = lines[lines.length - 1];
              const numberPart = lastLine.match(/^\d+\.\s*/);
              if (numberPart) {
                const lineStart = textarea.value.lastIndexOf('\n') + 1;
                const cursorPos = lineStart + numberPart[0].length;
                textarea.setSelectionRange(cursorPos, cursorPos);
              } else {
                textarea.setSelectionRange(textarea.value.length, textarea.value.length);
              }
              textarea.scrollTop = textarea.scrollHeight;
            }, 10);
          }
        });
      }
    }
  }
  
  function handleKeyUp(event) {
    // Handle any additional key up events if needed
  }
  
  function handleInput(event) {
    // Mark that user has started typing
    if (!hasStartedTyping.value && currentInput.value.trim()) {
      hasStartedTyping.value = true;
    }
  
    // Split input by comma and add all complete domains
    let parts = currentInput.value.split(',');
    // All except last are complete domains
    while (parts.length > 1) {
      const domain = parts.shift().trim();
      if (domain) {
        addDomainToList(domain);
      }
    }
    // The last part is either empty or incomplete domain
    currentInput.value = parts[0] || '';
  }
  
  function addDomainFromInput() {
    const value = currentInput.value.trim();
    if (value) {
      addDomainToList(value);
      currentInput.value = '';
      // Don't reset hasStartedTyping to false - keep it true so next number shows
      
      // Set hasStartedTyping to true to show the next number immediately
      nextTick(() => {
        hasStartedTyping.value = true;
        if (inputRef.value) {
          inputRef.value.focus();
          setTimeout(() => {
            const textarea = inputRef.value;
            const lines = textarea.value.split('\n');
            const lastLine = lines[lines.length - 1];
            const numberPart = lastLine.match(/^\d+\.\s*/);
  
            if (numberPart) {
              // Position cursor after the number and dot
              const lineStart = textarea.value.lastIndexOf('\n') + 1;
              const cursorPos = lineStart + numberPart[0].length;
              textarea.setSelectionRange(cursorPos, cursorPos);
            } else {
              textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            }
            textarea.scrollTop = textarea.scrollHeight;
          }, 10);
        }
      });
    }
  }
  
  function addDomainToList(domain) {
    if (domain && !domains.value.includes(domain)) {
      domains.value.push(domain);
      
      nextTick(() => {
        // Keep hasStartedTyping true so next number shows
        hasStartedTyping.value = true;
        
        if (inputRef.value) {
          inputRef.value.focus();
          setTimeout(() => {
            const textarea = inputRef.value;
            const lines = textarea.value.split('\n');
            const lastLine = lines[lines.length - 1];
            const numberPart = lastLine.match(/^\d+\.\s*/);
            
            if (numberPart) {
              // Position cursor after the number and dot
              const lineStart = textarea.value.lastIndexOf('\n') + 1;
              const cursorPos = lineStart + numberPart[0].length;
              textarea.setSelectionRange(cursorPos, cursorPos);
            } else {
              textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            }
            
            textarea.scrollTop = textarea.scrollHeight;
          }, 10);
        }
      });
    }
  }
  
  function updateList() {
    // Add any remaining input before updating
    if (currentInput.value.trim()) {
      addDomainFromInput();
    }
    emit('update', domains.value || []);
    emit('update:modelValue', false);
  }
  
  function triggerFileInput() {
    fileInput.value && fileInput.value.click();
  }
  
  function handleFileChange(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const reader = new FileReader();
    reader.onload = (e) => {
      const text = e.target.result;
      // Split by comma, newline, semicolon, or tab
      const imported = text
        .split(/[\n,;\t]+/)
        .map(d => d.trim())
        .filter(d => d && !(domains.value || []).includes(d));
      
      if (imported.length > 0) {
        domains.value = imported; // Replace, do not append
        currentInput.value = '';
        hasStartedTyping.value = true;
        // Position cursor normally after import
        nextTick(() => {
          if (inputRef.value) {
            setTimeout(() => {
              const textarea = inputRef.value;
              textarea.focus();
              // Position cursor after the next number
              const lines = textarea.value.split('\n');
              const lastLine = lines[lines.length - 1];
              const numberPart = lastLine.match(/^\d+\.\s*/);
              if (numberPart) {
                const lineStart = textarea.value.lastIndexOf('\n') + 1;
                const cursorPos = lineStart + numberPart[0].length;
                textarea.setSelectionRange(cursorPos, cursorPos);
              } else {
                textarea.setSelectionRange(textarea.value.length, textarea.value.length);
              }
              textarea.scrollTop = textarea.scrollHeight;
            }, 100);
          }
        });
      }
    };
    reader.readAsText(file);
    event.target.value = '';
  }
  
  // Focus textarea when modal opens
  watch(() => props.modelValue, (newVal) => {
    if (newVal) {
      domains.value = [...(props.initialDomains || [])];
      currentInput.value = '';
      hasStartedTyping.value = false; // Reset typing state
      
      nextTick(() => {
        if (inputRef.value) {
          inputRef.value.focus();
          setTimeout(() => {
            const textarea = inputRef.value;
            textarea.setSelectionRange(0, 0); // Start from beginning
            textarea.scrollTop = 0;
          }, 100);
        }
      });
    }
  });
  
  // Reset when modal closes
  watch(() => props.modelValue, (newVal) => {
    if (!newVal) {
      domains.value = [...(props.initialDomains || [])];
      currentInput.value = '';
      hasStartedTyping.value = false;
    }
  });
  </script>
  
  <style scoped>
  textarea {
    font-family: inherit;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f1f5f9;
  }
  
  textarea::-webkit-scrollbar {
    width: 12px;
  }
  
  textarea::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 6px;
  }
  
  textarea::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 6px;
    border: 2px solid #f1f5f9;
  }
  
  textarea::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }
  
  textarea::placeholder {
    color: #9ca3af;
  }
  </style>