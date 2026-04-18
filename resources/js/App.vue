<template>

  <SplashLoader :visible="showSplash" />
  <CrawlCompletedModal />
  <!-- <CheckoutForm /> -->
  <!-- Notifications wrapper -->
  <div class="fixed top-5 right-5 z-[9999] w-full max-w-md pointer-events-none">
    <NotificationModal />
    <div class="pointer-events-auto">
      <NetworkError />
    </div>
  </div>
  
  <router-view />
  <SessionExpiredAlert />
  <Notifications />
  
</template>


<script setup lang="ts">
import { ref, onMounted, watch } from "vue";
import SplashLoader from "./components/common/SplashLoader.vue";
import SessionExpiredAlert from "./components/common/SessionExpiredAlert.vue";
import Notifications from "./components/common/Notifications.vue";
import NetworkError from "./components/common/NetworkError.vue";
import NotificationModal from "./components/common/NotificationModal.vue";
import CrawlCompletedModal from "./components/common/CrawlCompletedModal.vue";
import { useCrawlerNotificationStore } from "./store/useCrawlerNotificationStore";
import CheckoutForm from "./components/modules/payment/CheckoutForm.vue";

const notif = useCrawlerNotificationStore();
const showSplash = ref(true);

onMounted(() => {
  setTimeout(() => {
    showSplash.value = false;
  }, 1000); // Adjust the delay as needed
});

// Prevent scroll when splash is visible
watch(
  showSplash,
  (val) => {
    if (val) {
      document.body.style.overflow = "hidden";
    } else {
      document.body.style.overflow = "";
    }
  },
  { immediate: true }
);
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  margin: 0;
  padding: 0;
  min-height: 100vh;
}

body {
  margin: 0;
  padding: 0;
  background-color: #0B0B1F;
}

* {
  box-sizing: border-box;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
