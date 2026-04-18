// resources/js/plugins/pusher-events.js
import { pusher } from "./pusher";
import { useCrawlerNotificationStore } from "../store/useCrawlerNotificationStore";

export function initPusherEvents(currentUserId, router) {
  if (!currentUserId) {
    console.warn("⚠️ No user ID found, skipping Pusher setup");
    return;
  }

  const channel = pusher.subscribe("seo-job");
  const startEventName = `start_job_${currentUserId}`;
  const endEventName = `end_job_${currentUserId}`;

  console.log("🚀 Setting up Pusher for:", currentUserId);

  // Ensure old listeners are removed (avoid duplicates)
  channel.unbind(startEventName);
  channel.unbind(endEventName);
  channel.unbind("my-event");

  const parseEventData = (raw) => {
    try {
      return typeof raw === "string" ? JSON.parse(raw) : raw;
    } catch (e) {
      console.error("❌ Invalid JSON from Pusher:", raw);
      return null;
    }
  };

  // START event
  channel.bind(startEventName, (raw) => {
    console.log("🟢 Start event:", raw);
    const parsed = parseEventData(raw);
    if (!parsed) return;

    const notif = useCrawlerNotificationStore();
    notif.startCrawl();
    notif.showAI?.(parsed.status || "start");
  });

  // END event
  channel.bind(endEventName, (raw) => {
    console.log("🔴 End event:", raw);
    const parsed = parseEventData(raw);
    if (!parsed) return;

    const notif = useCrawlerNotificationStore();
    notif.endCrawl();
    notif.hide?.();
    notif.showCompleted?.();
  });

  // GENERIC events
  channel.bind("my-event", (raw) => {
    console.log("📡 Generic event:", raw);
    const parsed = parseEventData(raw);
    if (!parsed) return;

    const eventUserId = parsed.user_id || parsed.userId;
    if (eventUserId?.toString() !== currentUserId.toString()) return;

    const notif = useCrawlerNotificationStore();

    if (["start", "running"].includes(parsed.status?.toLowerCase())) {
      notif.startCrawl();
    } else if (["end", "completed"].includes(parsed.status?.toLowerCase())) {
      notif.endCrawl();
      notif.showCompleted?.();
    } else if (["failed", "error"].includes(parsed.status?.toLowerCase())) {
      notif.showError?.("❌ Website crawl failed. Please try again.");
    }
  });

  // Connection events
  pusher.connection.bind("connected", () => {
    console.log("🔗 Pusher connected for:", currentUserId);
  });

  pusher.connection.bind("error", (err) => {
    console.error("❌ Pusher connection error:", err);
  });
}
