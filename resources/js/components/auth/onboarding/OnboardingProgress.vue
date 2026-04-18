<template>
  <div class="mb-8">
    <div class="flex justify-between items-center mb-2">
      <div class="flex flex-col">
        <h2 class="text-2xl font-bold text-white">{{ stepTitle }}</h2>
        <p class="text-gray-400 text-sm max-w-xl">{{ stepDescription }}</p>
      </div>
      <!-- Navigation -->
      <div class="flex justify-end gap-3">
        <button
          @click="$emit('next')"
          class="bg-[linear-gradient(271.57deg,_#8448C8_21.53%,_#2297FC_100%)] hover:bg-blue-700 text-white px-10 py-3 rounded-lg font-medium transition-all duration-300 flex items-center gap-2"
        >
          <span>{{ activeStep === totalSteps ? "All set" : "Next" }}</span>
        </button>
      </div>
    </div>

    <!-- Dynamic Progress Bar -->
    <div class="flex space-x-2 mb-4">
      <div
        v-for="step in totalSteps"
        :key="step"
        class="flex-1 h-3 rounded-full progress-step transition-all duration-300 cursor-pointer"
        :class="{
          'bg-[linear-gradient(271.57deg,_#8448C8_21.53%,_#2297FC_100%)]': step < activeStep,
          'bg-gray-700': step === activeStep,
          'bg-gray-800': step > activeStep,
          'cursor-not-allowed opacity-50': !canNavigateToStep(step),
          'hover:bg-purple-600': step < activeStep,
          'hover:bg-gray-600': step === activeStep && canNavigateToStep(step),
          'hover:bg-gray-700': step > activeStep && canNavigateToStep(step),
        }"
        :title="getStepTitle(step)"
        @click="canNavigateToStep(step) && $emit('navigate', step)"
      ></div>
    </div>
  </div>
</template>

<script>
export default {
  name: "OnboardingProgress",
  props: {
    activeStep: { type: Number, required: true },
    totalSteps: { type: Number, default: 6 },
    stepTitle: { type: String, required: true },
    stepDescription: { type: String, required: true },
    isValid: { type: Boolean, default: false },
    canNavigateToStep: { type: Function, required: true },
    getStepTitle: { type: Function, required: true },
  },
  emits: ["next", "navigate"],
}
</script>

<style scoped>
.progress-step {
  transition: all 0.3s ease-in-out;
}
</style>
