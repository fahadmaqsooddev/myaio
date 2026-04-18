<!-- QRCodeModal.vue -->
<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div
      class="bg-[#0B0B1F] rounded-lg w-full max-w-4xl mx-auto transform transition-all duration-300 scale-100 max-h-[90vh] overflow-y-auto"
      @click.stop
    >
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-700">
        <h2 class="text-xl font-semibold text-white">
          Request Reviews for {{ businessName }}
        </h2>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Body -->
      <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Left: Link + QR -->
          <div class="bg-[#18182C] rounded-lg p-6">
            <h3 class="text-lg font-medium text-white mb-4">Review Request Page</h3>

            <!-- Review Link -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-[#B0B0B0] mb-2">Review Link</label>
              <textarea
                readonly
                :value="link"
                class="w-full px-3 py-2 text-white rounded-md border-1 border-gray-700 bg-[#0B0B1F] text-sm"
                rows="3"
              ></textarea>
              <p v-if="!hasLink" class="text-xs text-red-500 mt-1">No review link available.</p>
            </div>

            <!-- Actions -->
            <button
              @click="copyLink"
              :disabled="!hasLink"
              class="w-full bg-[#2B82F7] text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors mb-4 flex items-center justify-center gap-2 disabled:opacity-50"
            >
              Copy Link
            </button>

            <button
              @click="openLink"
              :disabled="!hasLink"
              class="w-full bg-gray-200 text-[#2B82F7] py-3 px-4 rounded-lg font-medium transition-colors mb-6 flex items-center justify-center gap-2 disabled:opacity-50"
            >
              Open Link
            </button>

            <!-- QR Code (Main - used for downloading) -->
            <div>
              <h4 class="text-md font-medium text-white mb-4">Review Request QR Code</h4>
              <div class="bg-[#0B0B1F] p-4 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                <!-- WRAPPER REF HERE -->
                <div ref="qrWrapMain">
                  <QrcodeVue
                    v-if="hasLink"
                    :value="link"
                    :size="192"
                    level="M"
                    :margin="2"
                    render-as="canvas"
                  />
                </div>
                <div v-if="!hasLink" class="text-gray-400 text-sm">No link</div>
              </div>
            </div>
          </div>

          <!-- Right: Preview -->
          <div class="bg-[#18182C] rounded-lg p-6">

            <div class="p-6 text-center">
              <h4 class="text-xl font-bold text-white mb-4">{{ businessName }}</h4>

              <div class="flex justify-center mb-4">
                <div class="bg-white border border-gray-200 rounded-lg p-2">
                  <QrcodeVue
                    v-if="hasLink"
                    :value="link"
                    :size="128"
                    level="M"
                    :margin="1"
                    render-as="canvas"
                  />
                  <div v-else class="w-32 h-32 flex items-center justify-center text-gray-400 text-sm">
                    No link
                  </div>
                </div>
              </div>

              <p class="text-[#B0B0B0] mb-6">Scan the QR code to leave us a review</p>
            </div>

            <div class="space-y-3">
              <button
                @click="downloadQR"
                :disabled="!hasLink"
                class="w-full bg-[#2B82F7] text-white py-3 px-4 rounded-lg font-mediumtransition-colors flex items-center justify-center gap-2 disabled:opacity-50"
              >
                Download
              </button>
            </div>
          </div>
        </div>
      </div> <!-- /Body -->
    </div>
  </div>
</template>

<script setup>
import { ref, computed, defineProps, defineEmits } from 'vue'
import QrcodeVue from 'qrcode.vue'

defineEmits(['close'])

const props = defineProps({
  businessName: { type: String, default: 'Your Business' },
  reviewLink: { type: String, default: '' }
})

/** link + presence */
const link = computed(() => (props.reviewLink || '').trim())
const hasLink = computed(() => !!link.value)

/** wrapper that contains ONLY the main QR canvas */
const qrWrapMain = ref(null)

function copyLink() {
  if (!hasLink.value) return
  navigator.clipboard.writeText(link.value)
}

function openLink() {
  if (!hasLink.value) return
  window.open(link.value, '_blank', 'noopener,noreferrer')
}

/** Download PNG from the MAIN QR's canvas ONLY */
function downloadQR() {
  if (!hasLink.value) return
  const wrap = qrWrapMain.value
  if (!wrap) return
  // Only look inside this wrapper (prevents grabbing other canvases)
  const canvas = wrap.querySelector?.('canvas')
  if (!canvas) return
  const dataUrl = canvas.toDataURL('image/png')
  const a = document.createElement('a')
  a.href = dataUrl
  a.download = 'review-qr.png'
  document.body.appendChild(a)
  a.click()
  a.remove()
}
</script>
