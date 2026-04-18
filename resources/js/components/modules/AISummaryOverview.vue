<template>
    <div
      class="lg:col-span-2 bg-[linear-gradient(300.74deg,rgba(0,255,208,0.4)_2.91%,rgba(0,34,255,0.4)_89.99%)] 
             rounded-xl p-4 sm:p-6 lg:p-8 relative overflow-hidden"
    >
      <div class="space-y-4 sm:space-y-5 text-white w-[70%]">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4 sm:mb-6">
          <div class="flex items-center gap-2 sm:gap-3">
            <div
              class="w-8 h-8 lg:w-10 lg:h-10 bg-white/20 rounded-lg flex items-center justify-center"
            >
              <!-- Star / AI Icon -->
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="22"
                height="21"
                viewBox="0 0 22 21"
                fill="none"
              >
                <path
                  d="M12 1.00049L13.7342 5.50935C14.0162 6.24258 14.1572 6.6092 14.3765 6.91757C14.5708 7.19089 14.8096 7.42968 15.0829 7.62402C15.3913 7.84329 15.7579 7.9843 16.4911 8.26631L21 10.0005L16.4911 11.7347C15.7579 12.0167 15.3913 12.1577 15.0829 12.377C14.8096 12.5713 14.5708 12.8101 14.3765 13.0834C14.1572 13.3918 14.0162 13.7584 13.7342 14.4916L12 19.0005L10.2658 14.4916C9.98381 13.7584 9.8428 13.3918 9.62353 13.0834C9.42919 12.8101 9.1904 12.5713 8.91709 12.377C8.60871 12.1577 8.24209 12.0167 7.50886 11.7347L3 10.0005L7.50886 8.26631C8.24209 7.9843 8.60871 7.84329 8.91708 7.62402C9.1904 7.42968 9.42919 7.19089 9.62353 6.91757C9.8428 6.6092 9.98381 6.24258 10.2658 5.50935L12 1.00049Z"
                  fill="white"
                />
                <path
                  d="M3.5 20.0005V15.0005M1 17.5005H6M12 1.00049L10.2658 5.50935C9.98381 6.24258 9.8428 6.6092 9.62353 6.91757C9.42919 7.19089 9.1904 7.42968 8.91708 7.62402C8.60871 7.84329 8.24209 7.9843 7.50886 8.26631L3 10.0005L7.50886 11.7347C8.24209 12.0167 8.60871 12.1577 8.91709 12.377C9.1904 12.5713 9.42919 12.8101 9.62353 13.0834C9.84281 13.3918 9.98381 13.7584 10.2658 14.4916L12 19.0005L13.7342 14.4916C14.0162 13.7584 14.1572 13.3918 14.3765 13.0834C14.5708 12.8101 14.8096 12.5713 15.0829 12.377C15.3913 12.1577 15.7579 12.0167 16.4911 11.7347L21 10.0005L16.4911 8.26631C15.7579 7.9843 15.3913 7.84329 15.0829 7.62402C14.8096 7.42968 14.5708 7.19089 14.3765 6.91757C14.1572 6.6092 14.0162 6.24258 13.7342 5.50935L12 1.00049Z"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
            </div>
            <h2 class="text-xl lg:text-2xl font-semibold text-white ml-2">
              AI Summary Overview
            </h2>
          </div>
        </div>
  
        <!-- Content -->
        <template v-if="analyticsStore.loading || !analyticsStore.insights?.length">
          <!-- Shimmer Loader -->
          <div class="animate-pulse space-y-4">
            <div class="h-5 w-1/3 bg-white/20 rounded"></div>
            <div class="h-4 w-2/3 bg-white/10 rounded"></div>
            <div class="h-5 w-1/3 bg-white/20 rounded mt-4"></div>
            <div class="h-4 w-2/3 bg-white/10 rounded"></div>
            <div class="h-5 w-1/3 bg-white/20 rounded mt-4"></div>
            <div class="h-4 w-2/3 bg-white/10 rounded"></div>
          </div>
        </template>
  
        <template v-else>
          <div
            v-if="analyticsStore.insights.length"
            v-for="(item, i) in analyticsStore.insights"
            :key="i"
            class="border-b border-white/10 pb-3 last:border-0 last:pb-0"
          >
            <h3 class="font-semibold mb-1 text-lg text-white">
              {{ item.title }}
            </h3>
            <p class="text-base text-text-muted leading-snug">
              {{ item.text }}
            </p>
          </div>
  
          <div v-else class="text-text-muted text-base">
            No insights available yet.
          </div>
        </template>
      </div>
  
      <!-- Floating circular video -->
      <div
        class="absolute rounded-full pointer-events-none select-none -bottom-32 sm:-bottom-24 lg:-bottom-36 -right-32 sm:-right-24 lg:-right-28 w-[clamp(6rem,36vw,28rem)] h-[clamp(6rem,36vw,28rem)]"
      >
        <div
          class="absolute inset-0 rounded-full border border-white/20 ripple"
          style="animation-delay: 0s"
        ></div>
        <div
          class="absolute inset-2 sm:inset-3 rounded-full border border-white/10 ripple"
          style="animation-delay: 2s"
        ></div>
        <div
          class="absolute inset-4 sm:inset-6 rounded-full border border-white/5 ripple"
          style="animation-delay: 3s"
        ></div>
  
<video
  class="w-full h-full object-cover rounded-full relative z-10"
  style="
    filter: contrast(1.5) brightness(1.2);
    -webkit-mask: radial-gradient(circle, black 50%, transparent 50%);
    mask: radial-gradient(circle, black 50%, transparent 50%);
  "
  src="/videos/Danny.mp4"
  autoplay
  muted
  loop
  playsinline
>
  Your browser does not support the video tag.
</video>
      </div>
    </div>
  </template>
  
  <script setup>
  import { useAnalyticsStore } from "@/store/analytics";
  const analyticsStore = useAnalyticsStore();
  </script>
  
  <style scoped>
  @keyframes ripple {
    0% {
      transform: scale(0.9);
      opacity: 0.6;
    }
    100% {
      transform: scale(1.3);
      opacity: 0;
    }
  }
  
  .ripple {
    position: absolute;
    border-radius: 50%;
    animation: ripple 3s infinite;
    pointer-events: none;
    z-index: 0;
  }
  </style>
  