<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    type: {
        type: String,
        default: 'text'
    },
    label: {
        type: String,
        default: ''
    },
    placeholder: {
        type: String,
        default: 'Placeholder'
    },
    name: {
        type: String,
        default: 'input'
    },
    required: {
        type: Boolean,
        default: false
    },
    autocomplete: {
        type: String,
        default: 'off'
    },
    showLabel: {
        type: Boolean,
        default: true
    },
    variant:{
        type: String,
        default: 'primary'
    }
})

const emit = defineEmits(['update:modelValue'])

const showPassword = ref(false)

const inputType = computed(() => {
    if (props.type === 'password') {
        return showPassword.value ? 'text' : 'password'
    }
    return props.type
})

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
}

const updateValue = (event) => {
    emit('update:modelValue', event.target.value)
}
</script>

<template>
    <div class="form-group">
        <label v-if="showLabel" :for="name" class="form-label">{{ label }}</label>
        <div class="input-container">
            <input 
                :id="name" 
                :type="inputType"
                :required="required" 
                :class="[variant === 'primary' ? 'form-input' : 'form-input-secondary', { 'with-password-toggle': type === 'password' }]"
                :placeholder="placeholder"
                :autocomplete="autocomplete"        
                :name="name"
                :value="modelValue"
                @input="updateValue"
            />

            <!-- password toggle button - only show for password type -->
            <button 
                v-if="type === 'password'"
                type="button" 
                @click="togglePasswordVisibility" 
                class="password-toggle"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
            >
                <svg v-if="!showPassword" class="password-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="password-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.936 9.936 0 011.676-3.162m1.568-1.297c.738-.576 1.54-1.068 2.393-1.435M9.88 9.88a3 3 0 104.24 4.24m-.011-6.12A2.97 2.97 0 0112 9c.552 0 1.068.15 1.514.404M3 3l18 18" />
                </svg>
            </button>
        </div>
    </div>
</template>

<style scoped>
input{
    width:100%;
    border:transparent;
}
/* input:focus {
  outline: none;
  border: none;
  box-shadow: none;
} */

.form-group {
    display: flex;
    flex-direction: column;
}

.input-container {
    position: relative;
}

.form-label {
    display: block;
    font-size: 1rem;
    font-weight: 500;
    color: #D1D5DB;
    margin-bottom: 0.5rem;
}

.form-input {
    width: 100%;
    padding: 0.75rem 1.25rem;
    border: 1px solid #A259FF;
    background: rgba(45, 37, 64, 0.6);
    color: white;
    border-radius: 1rem;
    font-size: 1.125rem;
    transition: all 0.2s ease-in-out;
}

.form-input.with-password-toggle {
    padding-right: 3rem; /* Make room for the toggle button */
}

.form-input:focus {
    outline: none;
    ring: 2px;
    ring-color: #A259FF;
    border-color: #A259FF;
    background: rgba(45, 37, 64, 0.8);
}

.form-input::placeholder {
    color: #9CA3AF;
}

.form-input-secondary {
    width: 100%;
    padding: 0.75rem 1.25rem;
    border: 1px solid #A259FF;
    background: rgba(45, 37, 64, 0.1);
    color: #9CA3AF;
    border-radius: 1rem;
    font-size: 1.125rem;
    transition: all 0.2s ease-in-out;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9CA3AF;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    transition: color 0.2s ease-in-out;
    padding: 0;
}

.password-toggle:hover {
    color: white;
}

.password-toggle:focus {
    outline: none;
    color: white;
}

.password-icon {
    width: 1.5rem;
    height: 1.5rem;
}
</style>