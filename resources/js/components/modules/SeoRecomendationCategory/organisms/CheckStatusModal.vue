<template>
    <!-- Overlay -->
    <div
      v-if="visible"
      class="fixed inset-0 z-50 flex items-center justify-center bg-[#030303B2] backdrop-blur-sm"
    >
      <!-- Modal Container -->
      <div
        class="bg-[#131327] rounded-2xl shadow-xl w-[90%] max-w-3xl text-white p-8 relative max-h-[85vh] flex flex-col"
      >
        <!-- Close Button -->
        <button
          @click="$emit('close')"
          class="absolute top-5 right-6 text-gray-400 hover:text-white transition-colors text-2xl leading-none"
        >
          ✕
        </button>
  
        <!-- Header -->
        <div class="mb-6 flex-shrink-0">
          <h2 class="text-[22px] font-semibold text-white">Results</h2>
          <p class="text-sm text-gray-400 mt-1">
            Submitted date:
            <span class="text-gray-200 font-medium">{{ formatDate(submittedDate) }}</span>
          </p>
        </div>
  
        <!-- Scrollable Table Container -->
        <div
          class="bg-[#1D1D31] rounded-2xl overflow-y-auto mt-4 border border-[#252842] flex-1"
        >
          <table class="min-w-full text-[15px] text-white/90">
            <thead class="sticky top-0 bg-[#1D1D31] z-10">
              <tr class="text-gray-400 border-b border-[#1F2339]">
                <th class="text-left py-4 px-6 font-medium tracking-wide">URL</th>
                <th class="text-right py-4 px-6 font-medium tracking-wide">STATUS</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(item, index) in results"
                :key="index"
                class="border-b border-[#1F2339] last:border-0 hover:bg-[#1B1E36]/60 transition-colors"
              >
                <!-- URL -->
                <td class="py-4 px-6 align-top">
                  <a
                    :href="item.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-[#2B82F7] hover:underline font-medium break-all leading-relaxed"
                  >
                    {{ item.url }}
                  </a>
                </td>
  
                <!-- Status -->
                <td class="py-4 px-6 text-right">
                  <span
                    :class="[
                      'inline-flex items-center gap-2 rounded-[10px] px-4 py-2.5 text-sm font-semibold min-w-[110px] justify-center shadow-inner transition-all duration-200',
                      item.status === 'Indexed'
                        ? 'bg-[#1E2A4A] text-[#B8D5FF]'
                        : 'bg-[#3A1F1F] text-[#FF8B8B]',
                    ]"
                  >
                    <span
                      v-if="item.status === 'Indexed'"
                      class="text-[#6EC8FF] text-base leading-none"
                      >✔</span
                    >
                    <span
                      v-else
                      class="text-[#FF6E6E] text-base leading-none"
                      >✖</span
                    >
                    {{ item.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  const props = defineProps({
    visible: Boolean,
    results: { type: Array, default: () => [] },
    submittedDate: String,
  });
  
  function formatDate(dateStr) {
    if (!dateStr) return "--";
    return new Date(dateStr).toLocaleDateString("en-US", {
      month: "short",
      day: "numeric",
      year: "numeric",
    });
  }
  </script>
  
  <style scoped>
  @media (max-width: 768px) {
    .min-w-full {
      font-size: 14px;
    }
  
    td,
    th {
      padding-left: 1rem;
      padding-right: 1rem;
    }
  
    .rounded-\[10px\] {
      min-width: 90px;
    }
  }
  
  /* Optional: smooth scroll behavior */
  .bg-\[\#1D1D31\] {
    scrollbar-width: thin;
    scrollbar-color: #3a3a5a #1d1d31;
  }
  
  .bg-\[\#1D1D31\]::-webkit-scrollbar {
    width: 8px;
  }
  
  .bg-\[\#1D1D31\]::-webkit-scrollbar-thumb {
    background-color: #3a3a5a;
    border-radius: 8px;
  }
  </style>
  