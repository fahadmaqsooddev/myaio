<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'btn-gradient text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg hover:shadow-purple-500/25 group',
      fullWidth ? 'w-full' : '',
      buttonClass
    ]"
    @click="$emit('click')"
  >
    <span v-if="loading" class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-3"></span>
    {{ loading ? loadingText : text }}
    <svg
      v-if="!loading && showArrow"
      class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform"
      fill="none"
      stroke="currentColor"
      viewBox="0 0 24 24"
    >
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
    </svg>
  </button>
</template>

<script>
export default {
  name: "GradientButton",
  props: {
    text: { type: String, default: "Continue" },
    loadingText: { type: String, default: "Loading..." },
    loading: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    type: { type: String, default: "button" },
    fullWidth: { type: Boolean, default: false },
    showArrow: { type: Boolean, default: true },
    buttonClass: { type: String, default: "" },
  },
  emits: ["click"],
}
</script>

<style scoped>
.btn-gradient {
  background: linear-gradient(271.57deg, #8448c8 21.53%, #2297fc 100%);
}
.btn-gradient:hover {
  background: linear-gradient(90deg, #2563eb 0%, #7c3aed 100%);
}
</style>
