<script setup>
const props = defineProps({
    type: {
        type: String,
        default: 'button',
        validator: (value) => ['button', 'submit', 'reset'].includes(value)
    },
    // variants are based on the tailwind css classes
    variant: {
        type: String,
        default: '',
        validator: (value) => ['primary', 'secondary', 'tertiary', 'quaternary'].includes(value)
    },
    isLoading: {
        type: Boolean,
        default: false
    },
    loadingText: {
        type: String,
        default: 'Loading...'
    },
    showIcon: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    },
    buttonText: {
        type: String,
        default: 'Button Text'
    },
    buttonClass: {
        type: String,
        default: ''
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    width: {
        type: String,
        default: '100%'
    }
})      
</script>

<template>
    <button  :type="type" :disabled="disabled || isLoading" class="submit-button" :class="{ 'rounded': size === 'sm' , 'bg-primary': variant === 'primary', 'bg-secondary': variant === 'secondary', 'bg-tertiary': variant === 'tertiary', 'bg-quaternary': variant === 'quaternary' }"
        :style="{ width: size === 'sm' ? 'auto' : size === 'lg' ? '100%' : width, minWidth: size === 'sm' ? '150px' : 'auto', fontSize: size === 'sm' ? '14px' : size === 'md' ? '1.125rem' : '1.125rem' }">
        <span v-if="isLoading" class="button-loading">
            <svg class="loading-spinner" fill="none" viewBox="0 0 24 24">
                <circle class="spinner-circle" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="spinner-path" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            {{ loadingText }}
        </span>
        <span v-else class="button-content">
            <slot>{{ buttonText }}</slot>
            <!-- Use custom icon if provided, otherwise use default arrow -->
            <slot name="icon">
                <svg v-if="showIcon" class="button-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </slot>
        </span>
    </button>
</template>

<style scoped>
.submit-button {
    width: 100%;
    padding: 0.85rem 1rem;
    border-radius: 1rem;
    color: white;
    font-weight: 700;
    font-size: 1.125rem;
    background: #A259FF;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.submit-button:hover:not(:disabled) {
    background: #8F43FF;
    transform: translateY(-1px);
}

.submit-button:focus {
    outline: none;
    ring: 2px;
    ring-color: #A259FF;
}

.submit-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

.button-loading {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.loading-spinner {
    width: 1.25rem;
    height: 1.25rem;
    animation: spin 1s linear infinite;
}

.spinner-circle {
    opacity: 0.25;
}

.spinner-path {
    opacity: 0.75;
}

.button-content {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.button-arrow {
    width: 1.25rem;
    height: 1.25rem;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>