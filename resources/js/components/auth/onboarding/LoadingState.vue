<template>
  <div class="flex items-center justify-center h-screen">
    <div class="text-center">
      <!-- Fancy Gradient Spinner -->
      <div class="relative w-16 h-16 mx-auto mb-6">
        <div class="absolute inset-0 rounded-full animate-spin bg-[conic-gradient(from_0deg,#8448C8_21.53%,#2297FC_100%)]"></div>
        <div class="absolute inset-[4px] bg-gray-900 rounded-full"></div>
      </div>
      <h3 class="text-xl font-bold text-white mb-2">{{ title }}</h3>
      <p class="text-gray-300">{{ message }}</p>
    </div>
  </div>
</template>

<script>
export default {
  name: "LoadingState",
  props: {
    title: { type: String, default: "Setting up your account..." },
    message: { type: String, default: "Please wait while we create your workspace" },
  },
}
</script>
