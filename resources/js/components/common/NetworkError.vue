<template>
  <transition name="ai-toast">
    <div
      v-if="banner"
      class="group relative w-full overflow-hidden rounded-2xl p-[1.5px] shadow-[0_10px_30px_rgba(0,0,0,0.25)]"
      :class="wrapperClass"
      role="status"
      aria-live="polite"
    >
      <!-- animated border -->
      <div class="absolute inset-0 -z-10 bg-[conic-gradient(at_10%_10%,#16a34a,45%,#7c8cff,80%,#49e6b1_100%)] animate-spin-slow opacity-70"></div>

      <!-- inner panel -->
      <div class="relative rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 text-white p-4 md:p-5">
        <div class="flex items-start gap-3">
          <!-- icon -->
          <div class="mt-0.5 flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20 shadow-inner animate-pulse-subtle">
            <!-- success icon -->
            <svg v-if="isSuccess" viewBox="0 0 24 24" class="h-6 w-6">
              <path fill="currentColor" d="M12 2a10 10 0 1 0 .001 20.001A10 10 0 0 0 12 2zm-1.2 14.2l-3.5-3.5 1.4-1.4 2.1 2.1 4.9-4.9 1.4 1.4-6.3 6.3z"/>
            </svg>
            <!-- error icon -->
            <svg v-else viewBox="0 0 24 24" class="h-6 w-6">
              <path fill="currentColor" d="M11 7h2v6h-2zm0 8h2v2h-2z"/>
              <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"
                    d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10
                       10-4.477 10-10S17.523 2 12 2zm0 18a8 8 0 1 0 0-16
                       8 8 0 0 0 0 16z"/>
            </svg>
          </div>

          <!-- text -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <p class="text-base md:text-lg font-semibold tracking-tight">
                {{ headline }}
              </p>

              <span v-if="!isSuccess && autoRetryIn > 0"
                    class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-2 py-0.5 text-[11px] md:text-xs opacity-80">
                Retrying in {{ autoRetryIn }}s…
              </span>
            </div>

            <p class="mt-1 text-sm md:text-[15px] text-white/80 leading-snug">
              {{ banner.message || (isSuccess ? 'Success' : 'Please check your connection or try again in a moment.') }}
            </p>
          </div>

          <!-- actions -->
          <div class="flex items-center gap-1.5 ml-2">
            <button
              v-if="!isSuccess && canRetry"
              :disabled="retrying"
              @click="doRetry"
              class="ai-btn"
            >
              <span v-if="!retrying">Retry</span>
              <span v-else>Retrying…</span>
            </button>

            <button @click="clear" class="ai-icon" title="Dismiss">
              <svg viewBox="0 0 24 24" class="h-4.5 w-4.5">
                <path fill="currentColor" d="M18.3 5.71L12 12.01l-6.29-6.3-1.41 1.42L10.59 13.4l-6.3 6.3 1.42 1.41 6.29-6.3 6.3 6.3 1.41-1.41-6.3-6.3 6.3-6.3z"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- dev details for errors only -->
        <transition name="ai-details">
          <div v-show="dev && !isSuccess && expanded" class="mt-3">
            <pre class="max-h-44 overflow-auto rounded-xl border border-white/10 bg-black/30 p-3 text-xs leading-relaxed">
{{ pretty }}
            </pre>
          </div>
        </transition>
      </div>
    </div>
  </transition>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useNetworkStore } from '@/store/network'

const dev = import.meta.env.VITE_SHOW_ERROR_DETAILS === 'true'

const store = useNetworkStore()
const { error: banner } = storeToRefs(store)
const { clear } = store

const isSuccess = computed(() => banner.value?.type === 'success')
const code = computed(() => Number(banner.value?.code) || 0)

const headline = computed(() => {
  if (isSuccess.value) return banner.value?.headline || 'Success'
  const c = code.value
  if (c === 408) return 'Request timed out'
  if (c === 429) return 'Too many requests—please slow down'
  if (c >= 500) return 'Server is having an issue'
  if (c === 401) return 'You’re not signed in'
  if (c === 403) return 'You don’t have permission'
  if (c === 404) return 'We can’t find what you requested'
  return 'Error'
})

const wrapperClass = computed(() => {
  if (isSuccess.value) return 'from-[#16a34a] to-[#49e6b1]' // greenish
  const c = code.value
  if (c >= 500) return 'from-[#ff5e7e] to-[#7c8cff]'
  if (c === 429) return 'from-[#ffb86c] to-[#7c8cff]'
  if (c >= 400) return 'from-[#ff7aa2] to-[#ffcf6b]'
  return 'from-[#7c8cff] to-[#49e6b1]'
})

const canRetry = computed(() => typeof banner.value?.retry === 'function')
const retrying = ref(false)
const expanded = ref(false)
const pretty = computed(() => JSON.stringify(banner.value?._dev || {}, null, 2))

async function doRetry() {
  if (!canRetry.value) return
  retrying.value = true
  try {
    await banner.value!.retry!()
  } finally {
    retrying.value = false
  }
}

const autoRetryIn = ref(0)
let countdown: any = null

function startAutoRetry() {
  stopAutoRetry()
  const start = Number(banner.value?.autoRetryIn)
  if (!start || !canRetry.value) return
  autoRetryIn.value = start
  countdown = setInterval(() => {
    autoRetryIn.value -= 1
    if (autoRetryIn.value <= 0) {
      doRetry()
      stopAutoRetry()
    }
  }, 1000)
}
function stopAutoRetry() {
  clearInterval(countdown)
  countdown = null
  autoRetryIn.value = 0
}

watch(banner, (b) => {
  expanded.value = false
  if (!b || isSuccess.value) {
    stopAutoRetry()
    return
  }
  startAutoRetry()
})
</script>

<style scoped>
@keyframes spin-slow { to { transform: rotate(360deg); } }
.animate-spin-slow { animation: spin-slow 12s linear infinite; }
@keyframes pulse-subtle { 0%,100%{transform:scale(1);opacity:.95} 50%{transform:scale(1.03);opacity:1} }
.animate-pulse-subtle { animation: pulse-subtle 2.8s ease-in-out infinite; }

.ai-toast-enter-active,.ai-toast-leave-active{transition:all .35s cubic-bezier(.22,.61,.36,1)}
.ai-toast-enter-from{opacity:0;transform:translateY(-10px) scale(.98);filter:blur(2px)}
.ai-toast-enter-to{opacity:1;transform:translateY(0) scale(1);filter:blur(0)}
.ai-toast-leave-from{opacity:1;transform:translateY(0) scale(1)}
.ai-toast-leave-to{opacity:0;transform:translateY(-6px) scale(.98)}

.ai-details-enter-active,.ai-details-leave-active{transition:all .25s ease}
.ai-details-enter-from,.ai-details-leave-to{opacity:0;transform:translateY(-4px)}
.ai-details-enter-to,.ai-details-leave-from{opacity:1;transform:translateY(0)}

.ai-btn{@apply inline-flex items-center justify-center rounded-xl px-3 py-1.5 bg-white/15 hover:bg-white/25 active:bg-white/30 border border-white/20 text-[12px] md:text-sm transition-all duration-200}
.ai-icon{@apply inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/25 border border-white/20 transition-colors}
</style>
