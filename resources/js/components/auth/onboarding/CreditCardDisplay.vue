<template>
  <div class="space-y-4 pt-4">
    <div class="w-[380px] h-[215px] mx-auto mb-16" style="perspective: 1000px">
      <div
        class="relative w-full h-full transition-transform duration-700"
        :style="{ transformStyle: 'preserve-3d', transform: isFlipped ? 'rotateY(180deg)' : 'rotateY(0deg)' }"
      >
        <!-- Front of Card -->
        <div
          class="absolute w-full h-full rounded-2xl p-6 overflow-hidden shadow-2xl"
          style="backface-visibility: hidden; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4);"
        >
          <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent pointer-events-none"></div>

          <!-- Contactless icon -->
          <div class="absolute top-6 right-6">
            <svg width="30" height="24" viewBox="0 0 30 24" fill="none">
              <path d="M8 12C8 9.79086 9.79086 8 12 8" stroke="white" stroke-width="2" stroke-linecap="round" />
              <path d="M5 12C5 8.13401 8.13401 5 12 5" stroke="white" stroke-width="2" stroke-linecap="round" />
              <path d="M2 12C2 6.47715 6.47715 2 12 2" stroke="white" stroke-width="2" stroke-linecap="round" />
            </svg>
          </div>

          <div class="relative z-10">
            <div class="text-3xl font-bold italic mb-10">VISA</div>
            <div class="text-[22px] tracking-wider mb-6 font-medium">{{ formattedCardNumber }}</div>
            <div class="flex justify-between">
              <div>
                <div class="text-[10px] uppercase opacity-80 mb-1">Card Holder</div>
                <div class="text-sm font-medium">{{ cardName || "OLIVIA RHYE" }}</div>
              </div>
              <div>
                <div class="text-[10px] uppercase opacity-80 mb-1">Expires</div>
                <div class="text-sm font-medium">{{ formattedExpiry }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Back of Card -->
        <div
          class="absolute w-full h-full rounded-2xl overflow-hidden shadow-2xl"
          style="backface-visibility: hidden; transform: rotateY(180deg); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4);"
        >
          <div class="w-full h-12 bg-[#2d2d2d] mt-6"></div>
          <div class="px-6 mt-5">
            <div class="bg-white h-12 rounded flex items-center justify-end px-3">
              <div class="text-right">
                <div class="text-[8px] text-gray-600 mb-0.5">CVC</div>
                <div class="text-base text-gray-900 font-bold tracking-wider">{{ cvc || "•••" }}</div>
              </div>
            </div>
          </div>
          <div
            class="absolute bottom-0 left-0 right-0 h-16 opacity-20"
            style="background: repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1) 10px, transparent 10px, transparent 20px);"
          ></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "CreditCardDisplay",
  props: {
    isFlipped: { type: Boolean, default: false },
    cardName: { type: String, default: "" },
    formattedCardNumber: { type: String, default: "•••• •••• •••• ••••" },
    formattedExpiry: { type: String, default: "08/24" },
    cvc: { type: String, default: "" },
  },
}
</script>
