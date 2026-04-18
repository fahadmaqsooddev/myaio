<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="$emit('update:modelValue', $event)"
    title="Deep Frozen Websites"
    size="6xl"
    :closable="true"
    :closeOnBackdrop="true"
    :closeOnEscape="true"
    :persistent="false"
    :zIndex="1100"
    :scrollable="true"
  >
    <template #image>
      <div class="flex justify-start mt-4 ml-5">
        <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="box-archive" class="svg-inline--fa fa-box-archive icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="#4E5156" width="48" height="48"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M32 128l0 288c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-288L32 128zm128 96c0-17.7 14.3-32 32-32l128 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-128 0c-17.7 0-32-14.3-32-32z"></path><path class="fa-primary" fill="currentColor" d="M0 64C0 46.3 14.3 32 32 32H480c17.7 0 32 14.3 32 32V96c0 17.7-14.3 32-32 32H32C14.3 128 0 113.7 0 96V64z"></path></g></svg>
      </div>
    </template>
    <template #default>
      <div class="w-full bg-white rounded-lg relative">
        <div class="px-6 pt-6 pb-2">
          <div class="overflow-x-auto">
            <table class="min-w-full text-left border-separate border-spacing-y-0 rounded-lg overflow-hidden" style="border-radius:16px;">
              <thead>
                <tr class="bg-[#F7F7F7] text-xs font-bold text-gray-700 border-b border-[#E5E7EB]">
                  <th class="px-6 py-3 font-semibold">WEBSITE</th>
                  <th class="px-6 py-3 font-semibold">MY AIO PIXEL</th>
                  <th class="px-6 py-3 font-semibold">MY AIO SEO</th>
                  <th class="px-6 py-3 font-semibold">MY AIO SCORE</th>
                  <th class="px-6 py-3 font-semibold">FIXED ISSUES</th>
                  <th class="px-6 py-3 font-semibold">HEALTHY PAGES</th>
                  <th class="px-6 py-3 font-semibold">TIME SAVED</th>
                  <th class="px-6 py-3 font-semibold">CONNECTED DATA</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="deepFrozenWebsites.length === 0">
                  <td colspan="8" class="py-16 text-center bg-white">
                    <div class="flex flex-col items-center justify-center">
                      <svg class="ant-empty-img-simple" width="64" height="41" viewBox="0 0 64 41" xmlns="http://www.w3.org/2000/svg"><g transform="translate(0 1)" fill="none" fill-rule="evenodd"><ellipse class="ant-empty-img-simple-ellipse" cx="32" cy="33" rx="32" ry="7" fill="#F5F5F7"/><g class="ant-empty-img-simple-g" fill-rule="nonzero"><path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" fill="#F5F5F7" stroke="#D9D9D9"/><path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" class="ant-empty-img-simple-path" fill="#FAFAFA" stroke="#D9D9D9"/></g></g></svg>
                      <div class="text-gray-400 mt-2 text-base font-medium">No data</div>
                    </div>
                  </td>
                </tr>
                <tr v-for="site in deepFrozenWebsites" :key="site.id" class="bg-white border-b border-[#E5E7EB] last:border-b-0">
                  <td class="px-6 py-3">{{ site.domain }}</td>
                  <td class="px-6 py-3">{{ site.pixelStatus.text }}</td>
                  <td class="px-6 py-3">{{ site.seoStatus.text }}</td>
                  <td class="px-6 py-3">{{ site.score.value }}</td>
                  <td class="px-6 py-3">{{ site.fixedIssues }}</td>
                  <td class="px-6 py-3">{{ site.healthyPages }}</td>
                  <td class="px-6 py-3">{{ site.timeSaved }}</td>
                  <td class="px-6 py-3">{{ site.connectedData.gsc ? 'GSC' : '' }}{{ site.connectedData.store ? ', Store' : '' }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </template>
    <template #footer>
      <div class="flex justify-start py-3 mx-6">
        <Button
          type="secondary"
          :buttonText="'Close'"
          class="text-xs px-8 py-2 rounded-lg w-auto bg-[#F7F7F7] text-gray-700 font-semibold border-none hover:bg-[#ececec]"
          @click="$emit('update:modelValue', false)"
        />
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, inject } from 'vue'
import Modal from './Modal.vue'
import Button from './Button.vue'

const props = defineProps({
  modelValue: Boolean
})
const emit = defineEmits(['update:modelValue'])

// Expect deepFrozenWebsites to be provided by parent
const deepFrozenWebsites = inject('deepFrozenWebsites', ref([]))
</script>

<style scoped>
/* Add any custom styles here */
</style>
