<template>
  <div class="fixed top-4 right-4 z-[99999] space-y-2">
    <TransitionGroup name="notification">
      <div
        v-for="notification in notifications"
        :key="notification.id"
        class="notification-item transform transition-all duration-300"
        :class="[
          getNotificationClass(notification.type),
          notification.type === 'error' ? 'border-l-4 border-red-500' : ''
        ]"
      >
        <div class="flex items-start">
          <!-- Icon -->
          <div class="flex-shrink-0 mt-1">
            <i :class="getIcon(notification.type)" class="text-xl"></i>
          </div>

          <!-- Message and details -->
          <div class="ml-3 flex-1">
            <p class="text-sm font-medium mb-1 text-black">
              {{ notification.message }}
            </p>
            <div v-if="notification.detected" class="text-xs text-[#525866] mb-2">
              Detected: {{ notification.detected }}
            </div>
            <div v-if="notification.showSupport || notification.showRefresh" class="flex gap-2 mt-2">
              <button
                v-if="notification.showSupport"
                @click="contactSupport"
                class="bg-red-100 text-red-600 px-4 py-1 rounded font-medium text-sm hover:bg-red-200 border border-red-200 transition"
              >
                Contact support
              </button>
              <button
                v-if="notification.showRefresh"
                @click="refreshPage"
                class="bg-red-100 text-red-600 px-4 py-1 rounded font-medium text-sm hover:bg-red-200 border border-red-200 transition"
              >
                Refresh page
              </button>
            </div>
          </div>

          <!-- Close button -->
          <div class="ml-4 flex-shrink-0 flex">
            <button
              class="inline-flex focus:outline-none"
              :class="notification.type === 'error' ? 'text-red-400' : 'text-black'"
              @click="remove(notification.id)"
            >
              <i class="mdi mdi-close text-lg"></i>
            </button>
          </div>
        </div>
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useNotificationStore } from '../../store/notification';

const notificationStore = useNotificationStore();
const { notifications } = storeToRefs(notificationStore);
const { remove } = notificationStore;

const getNotificationClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-green-100 text-green-700';
    case 'error':
      return 'bg-red-100 text-red-600';
    case 'warning':
      return 'bg-yellow-100 text-yellow-700 border border-yellow-200';
    case 'info':
    default:
      return 'bg-blue-100 text-blue-700 border border-blue-200';
  }
};

const getIcon = (type) => {
  switch (type) {
    case 'success':
      return 'mdi mdi-check-circle';
    case 'error':
      return 'mdi mdi-alert-circle text-red-400';
    case 'warning':
      return 'mdi mdi-alert';
    case 'info':
    default:
      return 'mdi mdi-information';
  }
};

function contactSupport() {
  // You can update this to open a chat, mailto, or support page
  window.open('mailto:support@example.com', '_blank');
}
function refreshPage() {
  window.location.reload();
}
</script>

<style scoped>
.notification-item {
  position: relative;
  width: 384px;
  max-width: calc(100vw - 24px * 2);
  margin-bottom: 16px;
  margin-left: auto;
  padding: 16px 24px;
  overflow: hidden;
  line-height: 1.5715;
  word-wrap: break-word;
  background: #fff;
  border-radius: 2px;
  box-shadow:
    0 3px 6px -4px rgba(0, 0, 0, 0.12),
    0 6px 16px 0 rgba(0, 0, 0, 0.08),
    0 9px 28px 8px rgba(0, 0, 0, 0.05);
}
</style> 