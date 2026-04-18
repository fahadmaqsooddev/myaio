<template>
    <Transition name="modal-fade">
      <div
        v-if="notif.completedVisible"
        class="fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-[999] pointer-events-auto"
      >
        <div
          class="bg-[#10131a] text-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 relative border border-gray-700/40 overflow-hidden"
        >
          <!-- Background AI glow -->
          <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500/10 via-transparent to-blue-500/10"></div>
  
          <!-- Icon -->
          <div class="flex justify-center mb-6 relative">
            <div
              class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-full flex items-center justify-center animate-pulse"
            >
              <svg
                class="w-8 h-8 text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414L9 14.414 5.293 10.707a1 1 0 011.414-1.414L9 11.586l6.293-6.293a1 1 0 011.414 0z"
                  clip-rule="evenodd"
                />
              </svg>
            </div>
            <div
              class="absolute inset-0 rounded-full border-2 border-emerald-400/40 animate-ping"
            ></div>
          </div>
  
          <!-- Title -->
          <h2 class="text-2xl font-semibold text-center mb-2">
            🎉 Crawl Complete!
          </h2>
  
          <!-- Message -->
          <p class="text-center text-gray-300 text-sm leading-relaxed mb-6">
            Hello <span class="text-emerald-400 font-medium">{{ userName }}</span>,  
            your website has been successfully crawled.  
            This message will close automatically in  
            <span class="text-emerald-400 font-bold">{{ countdown }}</span> seconds 🚀
          </p>
  
          <!-- Reload button -->
          <div class="flex justify-center">
            <button
              class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg text-sm font-medium transition-all"
              @click="reloadSite"
            >
              🔄 Reload Site
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </template>
  
  <script setup>
  import { ref, watch } from "vue";
  import { useCrawlerNotificationStore } from "../../store/useCrawlerNotificationStore";
  
  const notif = useCrawlerNotificationStore();
  
  const userData = localStorage.getItem("user");
  const parsedUser = userData ? JSON.parse(userData) : null;
  const userName = parsedUser?.full_name ?? "User";
  
  const countdown = ref(10);
  let timer = null;
  
  function startCountdown() {
    countdown.value = 10;
    clearInterval(timer);
  
    timer = setInterval(() => {
      if (countdown.value > 1) {
        countdown.value--;
      } else {
        
        clearInterval(timer);
        console.log("🔇 Auto-closed CrawlCompletedModal after 10s");
        notif.hideCompleted();
        // window.location.reload();
      }
    }, 1000);
  }
  
  function reloadSite() {
    notif.hideCompleted();
    console.log("🔄 Reload button clicked, reloading site...");
    window.location.reload(); // ✅ Force full reload
  }
  
  // Watch store directly (no props)
  watch(
    () => notif.completedVisible,
    (isVisible) => {
      if (isVisible) {
        console.log("⏳ Countdown started (10s)");
        startCountdown();
      } else {
        clearInterval(timer);
      }
    }
  );
  </script>
  
  <style scoped>
  .modal-fade-enter-active,
  .modal-fade-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .modal-fade-enter-from {
    opacity: 0;
    transform: scale(0.95) translateY(-10px);
  }
  .modal-fade-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(5px);
  }
  </style>
  