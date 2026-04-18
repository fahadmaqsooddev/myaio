<template>
    <div class="fixed inset-0 z-[1000] bg-black bg-opacity-10 flex items-center justify-center">
        <div class="relative bg-white rounded-2xl shadow-lg w-[95vw] max-w-xl py-8 px-7">
        <!-- Close button -->
        <button
          @click="$emit('close')"
          class="absolute top-5 right-5 text-2xl text-gray-400 hover:text-black"
        >&times;</button>
  
        <!-- Booking URL -->
        <div v-if="props.activeTask.task.label === 'Add Booking URL'">
          <h2 class="font-bold text-2xl mb-2">Booking URL</h2>
          <input
            v-model="bookingUrl"
            type="text"
            class="border border-gray-200 rounded-md px-4 py-2 w-full mb-6 focus:ring-2 focus:ring-blue-200"
            placeholder="https://..."
          />
          <div class="flex gap-3 mt-2">
            <button
              class="bg-[#2360b6] text-white rounded-lg px-7 py-2 font-medium hover:bg-[#16437a]"
              @click="saveBookingUrl"
              :disabled="!bookingUrl"
            >
              Save Changes
            </button>
            <button
              class="rounded-lg px-5 py-2 text-gray-700 hover:bg-gray-100"
              @click="$emit('close')"
            >Cancel</button>
          </div>
        </div>
  
        <!-- Category -->
        <div v-else-if="props.activeTask.task.label === 'Add Additional Category'">
          <h2 class="font-bold text-2xl mb-1">Business category</h2>
          <div class="text-[#444] text-base mb-4">Help customers find your business by industry.</div>
          <div class="mb-4">
            <label class="block font-medium mb-1">Primary category</label>
            <select v-model="selectedCategory" class="w-full border border-gray-200 rounded-md px-4 py-2">
              <option>Software company</option>
              <option>Restaurant</option>
              <option>Retail</option>
              <!-- ... -->
            </select>
            <button
              class="mt-3 text-blue-600 font-medium text-base hover:underline"
              @click="addAnotherCategory"
            >+ Add another category</button>
          </div>
          <div class="flex gap-3 mt-2">
            <button
              class="bg-[#2360b6] text-white rounded-lg px-7 py-2 font-medium hover:bg-[#16437a]"
              @click="saveCategory"
            >Save Changes</button>
            <button
              class="rounded-lg px-5 py-2 text-gray-700 hover:bg-gray-100"
              @click="$emit('close')"
            >Cancel</button>
          </div>
        </div>
  
        <!-- Upload Cover Image -->
        <div v-else-if="props.activeTask.task.label === 'Add a Cover Image'">
          <h2 class="font-bold text-2xl mb-2">Media</h2>
          <div
            class="w-full bg-[#f8f8fa] rounded-xl border border-gray-200 p-6 flex flex-col items-center justify-center mb-6 cursor-pointer"
            @drop.prevent="onImageDrop"
            @dragover.prevent
          >
            <div class="mb-2">
              <svg width="40" height="40" fill="none" viewBox="0 0 40 40">
                <rect width="40" height="40" rx="8" fill="#e3eafd"/>
                <g>
                  <rect x="8" y="15" width="24" height="12" rx="3" fill="#fff"/>
                  <rect x="13" y="19" width="6" height="6" rx="1" fill="#e3eafd"/>
                </g>
                <rect x="8" y="10" width="24" height="5" rx="2" fill="#d1e0ff"/>
              </svg>
            </div>
            <div class="text-center text-gray-700 mb-2 font-medium">
              <template v-if="imageUrl">
                <img :src="imageUrl" class="rounded-xl max-h-40 mb-2 shadow" />
                <button
                  class="text-red-600 text-xs font-semibold hover:underline mb-2"
                  @click.stop="removeImage"
                >Remove</button>
              </template>
              <template v-else>
                Add a Cover Photo
              </template>
            </div>
            <div class="text-xs text-gray-500 mb-2">Drop your cover photo here, or:</div>
            <label>
              <input
                type="file"
                accept="image/*"
                class="hidden"
                @change="onFileChange"
              />
              <span class="text-blue-700 font-semibold hover:underline cursor-pointer">
                Select cover photo
              </span>
            </label>
          </div>
          <div class="flex gap-3 mt-2">
            <button
              class="bg-[#2360b6] text-white rounded-lg px-7 py-2 font-medium hover:bg-[#16437a]"
              :disabled="!imageUrl"
              @click="saveImage"
            >Save</button>
            <button
              class="rounded-lg px-5 py-2 text-gray-700 hover:bg-gray-100"
              @click="$emit('close')"
            >Cancel</button>
          </div>
        </div>
  
        <!-- Fallback -->
        <div v-else>
          <h2 class="font-bold text-2xl mb-2">{{ props.activeTask.task.label }}</h2>
          <div class="mb-4">Coming soon...</div>
          <button class="bg-gray-700 text-white px-4 py-2 rounded" @click="$emit('close')">Close</button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref } from "vue";
  
  const props = defineProps({
  activeTask: Object,
});
  const emit = defineEmits(['update-task', 'close']);
  
  // Booking URL
  const bookingUrl = ref("");
  function saveBookingUrl() {
    // Add your save logic
    bookingUrl.value = "";
    emit('update-task', props.activeTask.index);
    emitClose();
  }
  
  // Category
  const selectedCategory = ref("Software company");
  function saveCategory() {
    // Add your save logic
    alert("Saved category: " + selectedCategory.value);
    emitClose();
  }
  function addAnotherCategory() {
    alert("Add another category (demo)");
  }
  
  // Cover Image
  const imageFile = ref(null);
  const imageUrl = ref(null);
  
  function onFileChange(e) {
    const file = e.target.files[0];
    if (file) {
      imageFile.value = file;
      imageUrl.value = URL.createObjectURL(file);
    }
  }
  function onImageDrop(e) {
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith("image/")) {
      imageFile.value = file;
      imageUrl.value = URL.createObjectURL(file);
    }
  }
  function removeImage() {
    imageFile.value = null;
    imageUrl.value = null;
  }
  function saveImage() {
    alert("Image uploaded!");
    removeImage();
    emitClose();
  }
  
  // Util to close modal
  function emitClose() {
    emit('close');
  }
  </script>
  