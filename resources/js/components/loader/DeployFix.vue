<template>
  <Transition name="modal-fade">
    <div
      v-if="visible"
      class="fixed inset-0 flex items-center justify-center bg-black/80 backdrop-blur-sm z-[9999]"
    >
      <div
        class="bg-gradient-to-br from-gray-900 to-gray-800 text-white rounded-3xl shadow-2xl max-w-lg w-full mx-4 p-8 relative overflow-hidden border border-cyan-500/20"
      >
        <!-- Animated background -->
        <div
          class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 via-blue-500/10 to-purple-500/10 animate-pulse"
        ></div>

        <!-- Content -->
        <div class="relative z-10 text-center">
          <!-- AI Brain Icon with Animation -->
          <div class="flex justify-center mb-6">
            <div class="relative">
              <div
                class="w-20 h-20 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full flex items-center justify-center animate-bounce"
              >
                <svg
                  class="w-10 h-10 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                  ></path>
                </svg>
              </div>
              <!-- Pulsing rings -->
              <div
                class="absolute inset-0 rounded-full border-2 border-cyan-400/30 animate-ping"
              ></div>
              <div
                class="absolute inset-0 rounded-full border border-blue-400/20 animate-ping animation-delay-500"
              ></div>
            </div>
          </div>

          <!-- Title -->
          <h2
            class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent mb-4"
          >
            {{ mode === "regenerate" ? "AI Regeneration Assistant" : "AI Deploy Assistant" }}
          </h2>

          <!-- Processing Animation -->
          <div class="flex items-center justify-center space-x-2 mb-6">
            <div class="flex space-x-1">
              <div class="w-3 h-3 bg-cyan-400 rounded-full animate-bounce"></div>
              <div
                class="w-3 h-3 bg-blue-400 rounded-full animate-bounce animation-delay-200"
              ></div>
              <div
                class="w-3 h-3 bg-purple-400 rounded-full animate-bounce animation-delay-400"
              ></div>
            </div>
            <span class="text-gray-300 ml-3">
              {{ mode === "regenerate" ? "Regenerating fix..." : "Processing deployment..." }}
            </span>
          </div>

          <!-- Message -->
          <div
            class="bg-gray-800/50 rounded-2xl p-6 border border-gray-700/50 mb-6"
          >
            <p class="text-xl text-gray-200 leading-relaxed mb-4">
              🚀
              <span class="text-cyan-400 font-semibold">
                {{ mode === "regenerate" ? "AI is regenerating your fix" : "AI is deploying your fixes" }}
              </span>
            </p>
            <p class="text-gray-400">
              {{ customText || (mode === "regenerate"
                ? "Our intelligent system is generating a new optimized suggestion for your issue."
                : "Our intelligent system is automatically applying optimizations to your website. This process typically takes 30-60 seconds.") }}
            </p>
          </div>

          <!-- Progress indicator -->
          <div
            class="w-full bg-gray-700 rounded-full h-1 overflow-hidden"
          >
            <div
              class="bg-gradient-to-r from-cyan-500 to-blue-500 h-full rounded-full animate-progress"
            ></div>
          </div>

          <p class="text-sm text-gray-500 mt-4">
            {{ mode === "regenerate"
              ? "Please wait while we enhance this fix..."
              : "Please wait while we enhance your site's performance..." }}
          </p>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref } from "vue"

const visible = ref(false)
const mode = ref("deploy") // "deploy" | "regenerate"
const customText = ref("")

function show(newMode = "deploy", text = "") {
  mode.value = newMode
  customText.value = text
  visible.value = true
}

function close() {
  visible.value = false
}

defineExpose({
  show,
  close,
  closeModal: close,
})
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-fade-enter-from {
  opacity: 0;
  transform: scale(0.9) translateY(-20px);
}

.modal-fade-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(10px);
}

.animation-delay-200 {
  animation-delay: 0.2s;
}

.animation-delay-400 {
  animation-delay: 0.4s;
}

.animation-delay-500 {
  animation-delay: 0.5s;
}

@keyframes progress {
  0% {
    transform: translateX(-100%);
  }
  50% {
    transform: translateX(0%);
  }
  100% {
    transform: translateX(100%);
  }
}

.animate-progress {
  animation: progress 2s ease-in-out infinite;
}
</style>
