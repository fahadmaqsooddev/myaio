<template>
    <!-- Debug: Always show a small indicator -->
    <!-- <div class="fixed top-4 left-4 z-[9999] bg-red-500 text-white px-2 py-1 rounded text-xs">
      Modal: {{ notification.visible ? 'VISIBLE' : 'HIDDEN' }}
    </div> -->
  
    <Transition name="modal-fade">
      <div
        v-if="notification.visible"
        class="fixed inset-0 flex items-center justify-center bg-black/70 backdrop-blur-sm z-[999]"
        @click.self="notification.hide()"
        style="pointer-events: all !important;"
      >
        <div class="bg-[#1a1d29] text-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6 relative overflow-hidden border border-gray-700/30">
          <!-- Animated background gradient matching your theme -->
          <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-transparent to-cyan-500/5"></div>
          
          <!-- Close button -->
          <button
            class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors duration-200 text-lg z-10"
            @click="notification.hide()"
          >
            ✕
          </button>
  
          <!-- Crawler/Spider Icon with Animation -->
          <div class="flex justify-center mb-4">
            <div class="relative">
              <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full flex items-center justify-center">
                <!-- Spider/Crawler icon -->
                <svg class="w-7 h-7 text-white animate-spin-slow" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10 2L13 6h4l-3 4 3 4h-4l-3 4-3-4H3l3-4-3-4h4l3-4z"/>
                </svg>
              </div>
              <!-- Pulsing rings -->
              <div class="absolute inset-0 rounded-full border-2 border-blue-400/30 animate-ping"></div>
            </div>
          </div>
  
          <!-- Title -->
          <div class="text-center mb-4">
            <h3 class="text-xl font-semibold text-white mb-1">
             Hello {{ userName }}, We are Crawling Your Website
            </h3>
            <div class="flex items-center justify-center space-x-2">
              <div class="flex space-x-1">
                <div class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-bounce"></div>
                <div class="w-1.5 h-1.5 bg-cyan-400 rounded-full animate-bounce animation-delay-100"></div>
                <div class="w-1.5 h-1.5 bg-blue-300 rounded-full animate-bounce animation-delay-200"></div>
              </div>
              <span class="text-sm text-gray-300">In Progress</span>
            </div>
          </div>
  
          <!-- Message explaining the wait -->
          <div class="text-center mb-6">
            <div class="bg-gray-800/40 rounded-xl p-4 border border-gray-700/20">
              <div v-html="notification.message" class="text-sm text-gray-200 leading-relaxed mb-3"></div>
              
              <div class="text-xs text-gray-400 space-y-2">
                <p class="flex items-center justify-center space-x-2">
                  <span class="w-1 h-1 bg-cyan-400 rounded-full"></span>
                  <span>This process typically takes 10-15 minutes</span>
                </p>
                <p class="flex items-center justify-center space-x-2">
                  <span class="w-1 h-1 bg-blue-400 rounded-full"></span>
                  <span>We're analyzing your website structure and content</span>
                </p>
                <p class="flex items-center justify-center space-x-2">
                  <span class="w-1 h-1 bg-cyan-300 rounded-full"></span>
                  <span>You'll be notified once it's complete</span>
                </p>
              </div>
            </div>
          </div>
  
          <!-- Progress indicator -->
          <div class="mb-6">
            <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
              <span>Crawling pages...</span>
              <span class="flex items-center space-x-1">
                <div class="typing-indicator">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </span>
            </div>
            <div class="w-full bg-gray-700/50 rounded-full h-1.5 overflow-hidden">
              <div class="bg-gradient-to-r from-blue-500 to-cyan-400 h-full rounded-full animate-progress"></div>
            </div>
          </div>
  
          <!-- Action buttons -->
          <div class="flex justify-center space-x-3">
            <button
              class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center space-x-2"
              @click="notification.hide()"
            >
              <span>Continue Working</span>
            </button>
          </div>
          
          <!-- Small note -->
          <p class="text-xs text-gray-500 text-center mt-4">
            You can close this modal and continue using the dashboard. We'll notify you when crawling is complete.
          </p>
        </div>
      </div>
    </Transition>
  </template>
  
  <script setup lang="ts">
  import { useCrawlerNotificationStore } from '../../store/useCrawlerNotificationStore'
  
  const notification = useCrawlerNotificationStore()


const userData = localStorage.getItem("user");
const parsedUser = userData ? JSON.parse(userData) : null;
const userName = parsedUser?.full_name;
  </script>
  
  <style scoped>
  /* Modal transitions */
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
  
  /* Animation delays */
  .animation-delay-100 {
    animation-delay: 0.1s;
  }
  
  .animation-delay-200 {
    animation-delay: 0.2s;
  }
  
  /* Slow spin animation for crawler icon */
  .animate-spin-slow {
    animation: spin 3s linear infinite;
  }
  
  @keyframes spin {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }
  
  /* Typing indicator animation */
  .typing-indicator {
    display: flex;
    gap: 2px;
  }
  
  .typing-indicator span {
    display: inline-block;
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background-color: #60a5fa;
    animation: typing 1.4s infinite ease-in-out;
  }
  
  .typing-indicator span:nth-child(1) {
    animation-delay: 0s;
  }
  
  .typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
  }
  
  .typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
  }
  
  @keyframes typing {
    0%, 60%, 100% {
      transform: scale(1);
      opacity: 0.4;
    }
    30% {
      transform: scale(1.3);
      opacity: 1;
    }
  }
  
  /* Progress bar animation */
  @keyframes progress {
    0% {
      transform: translateX(-100%);
    }
    100% {
      transform: translateX(100%);
    }
  }
  
  .animate-progress {
    animation: progress 2.5s ease-in-out infinite;
  }
  
  /* Bounce animation for dots */
  @keyframes bounce {
    0%, 20%, 53%, 80%, 100% {
      animation-timing-function: cubic-bezier(0.215, 0.610, 0.355, 1.000);
      transform: translate3d(0,0,0);
    }
    40%, 43% {
      animation-timing-function: cubic-bezier(0.755, 0.050, 0.855, 0.060);
      transform: translate3d(0, -6px, 0);
    }
    70% {
      animation-timing-function: cubic-bezier(0.755, 0.050, 0.855, 0.060);
      transform: translate3d(0, -3px, 0);
    }
    90% {
      transform: translate3d(0,-1px,0);
    }
  }
  
  .animate-bounce {
    animation: bounce 1.8s infinite;
  }
  </style>