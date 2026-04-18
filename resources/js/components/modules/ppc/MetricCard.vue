<template>
    <div class="bg-[#23242A] p-6 rounded-lg">
        <h3 class="text-sm text-gray-400 mb-2">{{ label }}</h3>
        <p class="text-2xl font-bold text-white">{{ value }}</p>
        <p v-if="sub" class="text-sm" :class="subColor">{{ sub }}</p>
    </div>
</template>

<script>
export default {
    name: 'MetricCard',
    props: {
        label: { type: String, required: true },
        value: { type: [String, Number], required: true },
        sub: { type: String, default: '' }
    },
    computed: {
        subColor() {
            if (!this.sub) return ''
            if (this.sub.startsWith('+')) return 'text-green-400'
            if (this.sub.startsWith('-')) return 'text-red-400'
            return 'text-blue-400'
        }
    }
}
</script>

<style scoped>
</style>
