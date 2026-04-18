<template>
    <div class="mb-8 bg-surface-base rounded-3xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold">{{ title }}</h2>
    
            <div class="flex gap-2">
            <button
                @click="prevChevrons"
                :disabled="page === 0"
                :class="[page === 0 ? 'text-gray-700' : 'text-white']"
            >
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                    clip-rule="evenodd"/>
                </svg>
            </button>
    
            <button
                @click="nextChevrons"
                :disabled="page >= lastPage"
                :class="[page >= lastPage ? 'text-gray-700' : 'text-white']"
            >
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"/>
                </svg>
            </button>
            </div>
        </div>
       
        <!-- Grid -->
        <div class="relative overflow-hidden">
        <Transition
            mode="out-in"
            :enter-from-class="dir === 'next' ? 'opacity-0 translate-x-8' : 'opacity-0 -translate-x-8'"
            enter-active-class="transition duration-300 ease-out transform-gpu"
            enter-to-class="opacity-100 translate-x-0"
            leave-from-class="opacity-100 translate-x-0"
            :leave-to-class="dir === 'next' ? 'opacity-0 -translate-x-8' : 'opacity-0 translate-x-8'"
            leave-active-class="transition duration-300 ease-in transform-gpu"
        >
        <div 
        :key="page" 
        class="grid gap-4 md:gap-6 auto-rows-fr"
        :style="gridTemplateStyle"
        >
            <button
                v-for="tool in pagedTools"
                :key="tool.title"
                class="bg-surface-inner rounded-2xl hover:bg-surface-hover group transition-colors cursor-pointer
                    h-full overflow-hidden flex flex-col relative text-white
                    p-2 md:p-3 lg:p-4"
                @click="navigateToScreen(tool)"
            >
                <span class="absolute top-4 right-4 md:top-5 md:right-5
                            opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <svg class="w-3 h-3 md:w-4 md:h-4 lg:w-5 lg:h-5" viewBox="0 0 18 18" fill="none">
                    <path d="M1 17L17 1M17 1H6.33333M17 1V11.6667"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                </span>

                <div class="w-full aspect-[16/9] rounded-xl mb-3 md:mb-4"></div>

                <div class="flex-1 flex flex-col items-start justify-between px-3 md:px-4">
                <div class="bg-gray-700 rounded-lg mb-3 md:mb-4 flex items-center justify-center p-2 md:p-2.5 lg:p-3">
                    <span
                    class="inline-flex
                            [&>svg]:w-5 [&>svg]:h-5     
                            md:[&>svg]:w-7 md:[&>svg]:h-7  
                            lg:[&>svg]:w-8 lg:[&>svg]:h-8" 
                    v-html="tool.icon">
                    </span>
                </div>
                <h3 class="font-semibold mb-1 md:mb-2 text-sm md:text-base lg:text-lg">
                    {{ tool.title }}
                </h3>
                <p class="text-start text-xs md:text-sm lg:text-base text-text-muted">
                    {{ tool.description }}
                </p>
                </div>
            </button>
        </div>

        </Transition>
        </div>
        </div>
  </template>
  
<script setup>
import { computed,ref,onMounted,watch, onBeforeUnmount} from 'vue'
import { useRouter } from 'vue-router'

  const props = defineProps({
    tools:   { type: Array,  required: true },
    perPage: { type: Number, default: 4 },
    page:    { type: Number, default: 0 },
    title:   { type: String, default: '' }
  })
  
  const emit = defineEmits(['update:page'])

  const router = useRouter()

  const navigateToScreen = (tool)=> {
    router.push("/dashboard"+tool.navigation)
  }

  const isMd = ref(false)
  const isLg = ref(false)

let mmMd, mmLg
function updateMQ() {
    isMd.value = mmMd?.matches ?? false
    isLg.value = mmLg?.matches ?? false
}

onMounted(() => {
  if (typeof window !== 'undefined') {
    mmMd = window.matchMedia('(min-width: 768px)')
    mmLg = window.matchMedia('(min-width: 1024px)')
    mmMd.addEventListener('change', updateMQ)
    mmLg.addEventListener('change', updateMQ)
    updateMQ()
  }
})
onBeforeUnmount(() => {
  mmMd?.removeEventListener('change', updateMQ)
  mmLg?.removeEventListener('change', updateMQ)
})

const cols = computed(() => {
  const lg = Math.max(1, Math.floor(props.perPage))
  const md = Math.max(1, Math.floor(props.perPage / 2))
  const sm = Math.max(1, Math.floor(props.perPage / 4))
  return isLg.value ? lg : isMd.value ? md : sm
})

const gridTemplateStyle = computed(() => ({
  gridTemplateColumns: `repeat(${cols.value}, minmax(0, 1fr))`
}))

const perPageEffective = cols

const totalPages = computed(() =>
  Math.ceil((props.tools?.length ?? 0) / perPageEffective.value)
)
const lastPage = computed(() => Math.max(0, totalPages.value - 1))

const page = computed({
  get: () => Math.min(Math.max(0, props.page), lastPage.value),
  set: (val) => emit('update:page', Math.min(Math.max(0, val), lastPage.value))
})

// If columns (and thus perPageEffective) change on resize, clamp page
watch(perPageEffective, () => {
  if (page.value > lastPage.value) page.value = lastPage.value
})

const pagedTools = computed(() => {
  const size = perPageEffective.value
  const start = page.value * size
  return (props.tools || []).slice(start, start + size)
})

/* Nav + transition direction */
const dir = ref('next')
const prevChevrons = () => {
  if (page.value > 0) { dir.value = 'prev'; page.value = page.value - 1 }
}
const nextChevrons = () => {
  if (page.value < lastPage.value) { dir.value = 'next'; page.value = page.value + 1 }
}

//   const totalPages = computed(() =>
//     Math.ceil((props.tools?.length ?? 0) / props.perPage)
//   )
//   const lastPage = computed(() => Math.max(0, totalPages.value - 1))

//   const page = computed({
//     get: () => Math.min(Math.max(0, props.page), lastPage.value),
//     set: (val) => emit('update:page', Math.min(Math.max(0, val), lastPage.value))
//   })
  
//   const pagedTools = computed(() => {
//     const start = page.value * props.perPage
//     return (props.tools || []).slice(start, start + props.perPage)
//   })
  
//   const dir = ref('next')

// const prevChevrons = () => {
//   if (page.value > 0) {
//     dir.value = 'prev'
//     page.value = page.value - 1
//   }
// }
// const nextChevrons = () => {
//   if (page.value < lastPage.value) {
//     dir.value = 'next'
//     page.value = page.value + 1
//   }
// }
  </script>
  