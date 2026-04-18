<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="2xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <div class="flex items-center space-x-3">
          <i class="fab fa-shopify text-3xl text-green-600"></i>
          <div class="text-2xl font-bold text-gray-900">1- Click Publish to Shopify</div>
        </div>
      </div>
    </template>

    <div class="p-8 pt-0 text-center">
      <p class="text-lg text-gray-700 mb-6">
        Install the SearchAtlas app to your Shopify store and Start Publishing content directly from the SEO Content Assistant editor.
      </p>
      <p class="text-md text-gray-600 mb-8">
        Click the button below to install the Shopify App:
      </p>
      <button @click="installShopifyApp" class="px-6 py-3 bg-green-600 text-white font-semibold rounded-md hover:bg-green-700 transition flex items-center justify-center mx-auto">
        <i class="fas fa-external-link-alt mr-2"></i> Install the App
      </button>
      <p class="text-sm text-gray-500 mt-6">
        Need help installing the app? <button @click="contactSupport" class="text-purple-600 hover:underline">Contact Support</button>
      </p>
    </div>
  </Modal>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import Modal from './Modal.vue'; // Assuming Modal.vue is in the same directory

const props = defineProps({
  modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue']);

const emitClose = () => {
  emit('update:modelValue', false);
};

const installShopifyApp = () => {
  // Logic to redirect or open a new tab for Shopify app installation
  window.open('YOUR_SHOPIFY_APP_INSTALL_URL', '_blank');
  console.log('Redirecting to Shopify App Store for installation...');
  emitClose();
};

const contactSupport = () => {
  // Logic to open support contact page or email
  console.log('Opening contact support...');
  // Example: window.location.href = 'mailto:support@example.com';
  // Example: window.open('YOUR_SUPPORT_PAGE_URL', '_blank');
  emitClose();
};
</script>

<style scoped>
/* Add any specific styles for this modal if needed */
</style>