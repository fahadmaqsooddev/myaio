<template>
    <Modal :modelValue="isOpen" @update:modelValue="emitClose" size="4xl" :closable="true">
      <div class="px-8 pb-6 pt-2 flex flex-col gap-6">
        <img :src="props.modelValue" alt=""/>
      </div>
    </Modal>
  </template>
  
  <script setup>
import { computed } from 'vue';
import Modal from '../../../common/Modal.vue'; // Assuming Modal.vue is in the same directory
  
  const props = defineProps({
    modelValue: Boolean,
  });
  const emit = defineEmits(['update:modelValue'])
  const isOpen = computed(()=> !!props.modelValue)
  
  function emitClose() {
    emit('update:modelValue', null);
  }
  </script>
  
  <style scoped>
  </style>