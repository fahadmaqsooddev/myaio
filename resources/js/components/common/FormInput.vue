<template>
  <div>
    <label v-if="label" :for="id" class="block text-white text-md font-medium mb-2">
      {{ label }}
      <span v-if="hint" class="text-xs text-gray-400">({{ hint }})</span>
    </label>
    <div class="relative">
      <div v-if="icon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <component :is="icon" class="h-5 w-5 text-gray-400" />
      </div>
      <input
        :id="id"
        :type="computedType"
        :value="modelValue"
        :placeholder="placeholder"
        :readonly="readonly"
        :required="required"
        :maxlength="maxlength"
        :autocomplete="autocomplete"
        @input="$emit('update:modelValue', $event.target.value)"
        :class="[
          'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200',
          icon ? 'pl-10' : '',
          showToggle ? 'pr-12' : '',
          inputClass
        ]"
      />
      <button
        v-if="showToggle"
        type="button"
        @click="toggleVisibility"
        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-100 hover:text-purple-400 transition-colors duration-200"
      >
        <svg v-if="!isVisible" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
        </svg>
      </button>
      <div v-if="counter" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium px-2 py-1 rounded" :class="counterClass">
        {{ counterValue }}
      </div>
    </div>
    <p v-if="error" class="text-red-400 text-xs mt-1">{{ error }}</p>
    <p v-if="helpText" class="mt-2 text-xs text-gray-400" v-html="helpText"></p>
  </div>
</template>

<script>
import { ref, computed } from "vue"

export default {
  name: "FormInput",
  props: {
    modelValue: { type: [String, Number], default: "" },
    id: { type: String, default: "" },
    label: { type: String, default: "" },
    hint: { type: String, default: "" },
    type: { type: String, default: "text" },
    placeholder: { type: String, default: "" },
    readonly: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    maxlength: { type: [String, Number], default: null },
    autocomplete: { type: String, default: "" },
    icon: { type: [Object, Function], default: null },
    inputClass: { type: String, default: "" },
    showToggle: { type: Boolean, default: false },
    error: { type: String, default: "" },
    helpText: { type: String, default: "" },
    counter: { type: Boolean, default: false },
    counterValue: { type: String, default: "" },
    counterClass: { type: String, default: "text-gray-400" },
  },
  emits: ["update:modelValue"],
  setup(props) {
    const isVisible = ref(false)

    const toggleVisibility = () => {
      isVisible.value = !isVisible.value
    }

    const computedType = computed(() => {
      if (props.type === "password" && isVisible.value) return "text"
      return props.type
    })

    return { isVisible, toggleVisibility, computedType }
  },
}
</script>
