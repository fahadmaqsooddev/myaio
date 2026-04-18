import { defineStore } from "pinia";
import { ref } from "vue";

export const useCrawlerNotificationStore = defineStore("crawlerNotification", () => {
  const visible = ref(false);
  const message = ref("");
  const type = ref("info");
  const duration = ref(0);

  // 🔑 New state for "completed" modal
  const completedVisible = ref(false);
  const isCrawling = ref(false);


  const show = (msg, notificationType = "info", autoDuration = 0) => {
    message.value = msg;
    type.value = notificationType;
    duration.value = autoDuration;
    visible.value = true;

    if (autoDuration > 0) {
      setTimeout(() => {
        hide();
      }, autoDuration);
    }
  };

  const hide = () => {
    visible.value = false;
    setTimeout(() => {
      message.value = "";
      type.value = "info";
      duration.value = 0;
    }, 300);
  };

  const showAI = (crawlerStatus) => {
    const msg = `🧠 Our AI is currently processing your data.<br/>We'll let you know once results are ready.`;
    show(msg, "info", 0);
  };

  // ✅ Control the completed modal
  const showCompleted = () => {
    console.log("📢 Showing CrawlCompletedModal");
    completedVisible.value = true;
  };

  const hideCompleted = () => {
    console.log("🔇 Hiding CrawlCompletedModal");
    completedVisible.value = false;
  };

  const startCrawl = () => {
    console.log("🚀 Crawl started");
    isCrawling.value = true;
  };

  const endCrawl = () => {
    console.log("✅ Crawl ended");
    isCrawling.value = false;
  };
  const reset = () => {
    visible.value = false;
    message.value = "";
    type.value = "info";
    duration.value = 0;
    completedVisible.value = false;
    isCrawling.value = false;
  };

  return {
    visible,
    message,
    type,
    duration,
    completedVisible, // expose it
    show,
    isCrawling, 
    hide,
    showAI,
    showCompleted,
    hideCompleted,
    startCrawl,
    endCrawl,
    reset,
  };
});
