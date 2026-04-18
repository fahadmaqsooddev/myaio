<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="$emit('update:modelValue', $event)"
    :closable="true"
    :size="'md'"
    @close="$emit('close')"
    :title="'Manage folders'"
    :containerStyle="'p-0'"
  >
    <div class="w-full">
      <!-- Folder List Section -->
      <div class="pt-4 pb-2">
        <div class="bg-gray-50 rounded-lg py-3 px-2 uppercase text-xs font-semibold text-gray-500 mb-2 tracking-wider">Folder</div>
        <div class="overflow-hidden">
          <!-- Always show default folder -->
          <div class="flex items-center justify-between px-2 py-3 border-b border-gray-100 group">
            <div class="flex items-center gap-2">
              <span class="text-gray-900 text-sm font-medium">All campaigns</span>
            </div>
            <div class="flex items-center gap-2">
              <font-awesome-icon icon="fa-solid fa-info-circle" class="text-gray-400 w-4 h-4" />
              <span class="text-xs text-gray-500">0</span>
            </div>
          </div>
          <!-- Show user folders if any -->
          <template v-if="userFolders.length > 0">
            <div v-for="(folder, idx) in userFolders" :key="folder.id" class="flex items-center justify-between px-2 py-3 border-b last:border-b-0 border-gray-100 group">
              <div class="flex items-center gap-2">
                <span class="text-gray-900 text-sm font-medium">{{ folder.folder_name }}</span>
              </div>
              <div class="flex items-center gap-4">
                <button @click="removeUserFolder(idx)" class="ml-2 text-gray-400 hover:text-red-500 transition-colors" :aria-label="'Delete ' + folder.folder_name">
                  <font-awesome-icon icon="fa-solid fa-trash-alt" class="w-4 h-4" />
                </button>
              </div>
            </div>
          </template>
        </div>
      </div>
      <!-- New Folder Functionality -->
      <div>
        <div v-if="addingFolder" class="mt-2">
          <div class="w-full flex items-center justify-between gap-2  border border-gray-300 rounded">
            <input
                v-model="newFolderName"
                type="text"
                class="flex-1 border-0 text-sm focus:outline-none focus:ring-0 mx-1"
                placeholder="Enter folder name"
                @keyup.enter="addFolder"
                @keyup.esc="cancelAddFolder"
                autofocus
                />
              <button @click="addFolder" class="text-blue-600 font-medium px-2 py-1 rounded">Add Folder</button>
              <button @click="cancelAddFolder" class="text-gray-500 font-medium px-2 py-1 rounded">Cancel</button>
          </div>
        </div>
        <div v-else>
          <button @click="addingFolder = true" class="text-blue-600 font-medium flex items-center gap-1  mt-2">
            <span class="text-lg leading-none">+</span> New folder
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import Modal from './Modal.vue';

const props = defineProps({
  modelValue: Boolean
});
const emit = defineEmits(['update:modelValue', 'close']);

// Folders state
const folders = ref([
  { id: 1, name: 'All campaigns', count: 0, default: true },
  // user folders will be added here
]);
const addingFolder = ref(false);
const newFolderName = ref('');

const userFolders = computed(() => folders.value.filter(f => !f.default));

function addFolder() {
  const name = newFolderName.value.trim();
  if (!name) return;
  folders.value.push({ id: Date.now(), name, count: 0, default: false });
  newFolderName.value = '';
  addingFolder.value = false;
}
function cancelAddFolder() {
  newFolderName.value = '';
  addingFolder.value = false;
}
function removeUserFolder(idx) {
  // idx is index in userFolders, so find the folder in folders
  const folderToRemove = userFolders.value[idx];
  const index = folders.value.findIndex(f => f.id === folderToRemove.id);
  if (index !== -1) folders.value.splice(index, 1);
}
</script>

<style scoped>
/* Responsive and clean modal adjustments */
:deep(.modal-body) {
  padding: 0 !important;
}
</style>
