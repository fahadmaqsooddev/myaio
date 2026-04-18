<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="$emit('update:modelValue', $event)"
    :title="step === 1 ? 'Add Email Account' : 'Configure SMTP/IMAP'"
    :closable="true"
    :size="'md'"
    @close="$emit('close')"
  >
    <div v-if="step === 1" class="flex flex-col items-start py-2">
      <button
        class="w-full flex items-center gap-3 px-4 py-3 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition text-left group"
        @click="step = 2"
      >
        <font-awesome-icon :icon="['fas', 'envelope']" class="text-blue-600 text-lg" />
        <span class="flex-1 text-gray-900 font-medium">Configure SMTP/IMAP</span>
        <font-awesome-icon :icon="['fas', 'arrow-right']" class="text-gray-400 text-base group-hover:text-blue-600 transition" />
      </button>
    </div>
    <div v-else class="w-full">
      <div class="flex items-center mb-4 cursor-pointer text-gray-500 hover:text-blue-600 text-sm font-medium" @click="step = 1">
        <span class="mr-2">←</span> Go back
      </div>
      <form @submit.prevent="onConnect">
        <div class="flex flex-col gap-3 mb-6">
          <label class="flex flex-col gap-1">
            <span>Email</span>
            <input v-model="form.email" type="email" class="input" required />
          </label>
          <label class="flex flex-col gap-1">
            <span>SMTP Server</span>
            <input v-model="form.smtp" type="text" class="input" required placeholder="smtp.google.com" disabled />
          </label>
          <label class="flex flex-col gap-1">
            <span>IMAP Server</span>
            <input v-model="form.imap" type="text" class="input" required placeholder="imap.google.com" disabled />
          </label>
          <label class="flex flex-col gap-1">
            <span>Password</span>
            <input v-model="form.password" type="password" class="input" required />
          </label>
        </div>
        <div class="flex justify-end gap-3">
          <button type="button" class="px-4 py-2 rounded bg-gray-100 text-gray-700" @click="step = 1">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white font-medium">Connect</button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { defineProps, defineEmits, ref, reactive } from 'vue';
import Modal from './Modal.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

defineProps({
  modelValue: Boolean
});

const emit = defineEmits(['update:modelValue', 'close', 'configure-smtp', 'add-email']);

const step = ref(1);
const form = reactive({
  email: '',
  smtp: '',
  imap: '',
  password: ''
});

function onConnect() {
  // Emit the new email address
  emit('add-email', form.email);
  // Reset form and step
  form.email = '';
  form.smtp = '';
  form.imap = '';
  form.password = '';
  step.value = 1;
  // Close the modal
  emit('update:modelValue', false);
}
</script>

<style scoped>
.input {
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  padding: 0.5rem 0.75rem;
  font-size: 1rem;
  background: #f9fafb;
  outline: none;
  transition: border 0.2s;
}
.input:focus {
  border-color: #2563eb;
  background: #fff;
}
button {
  outline: none;
}
</style>
