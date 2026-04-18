<template>
  <!-- Backdrop + Modal Root -->
  <transition name="fade">
    <div v-if="props.visible" class="fixed inset-0 z-[1000] flex items-center justify-center" aria-modal="true"
      role="dialog">
      <!-- Backdrop -->
      <div class="absolute inset-0 bg-black/60" @click="closeModal"></div>

      <!-- Modal Panel -->
      <div class="relative z-10 w-full max-w-6xl rounded-2xl bg-[#131327] shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="flex items-start justify-between p-6 border-b border-white/10">
          <div>
            <h3 class="text-xl font-semibold text-white">
              Create New Event
            </h3>
            <p class="mt-1 text-sm text-slate-300">
              Monitor the impact of events to better optimize your website.
            </p>
          </div>

          <button class="text-slate-300 hover:text-white rounded-lg p-2 hover:bg-white/5 transition" @click="closeModal"
            aria-label="Close">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Body -->
        <div class="p-6">
          <div class="flex flex-col gap-4">
            <div class="flex w-full gap-3 pr-8">
              <div class="flex flex-col gap-3" style="flex: 5;">
                <div class="text-slate-300">Event name</div>
                <input type="text" name="name" id="name" placeholder="Event Name"
                  class="rounded bg-transparent border-2 border-[#1D1D31] text-slate-300 placeholder-slate-400  placeholder:text-xs px-3 py-2 focus:outline-none focus:ring-2 focus:ring-white/10"
                  v-model="eventData.eventName" />
              </div>

              <!-- <div class="flex flex-col gap-3" style="flex: 2;">
                <div>Affected</div>
                <CustomDropdown :triggerText="eventData.affected || 'Select scope'" dropdownClass="z-[10000]">
                  <template #trigger="{ isOpen }">
                    <button type="button"
                      class="flex items-center justify-between w-full px-4 py-2 text-left  bg-gray-100/30 border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:border-blue-500"
                      :class="{ 'border-blue-500': isOpen }">
                      <span class="text-black font-medium">
                        {{ eventData.affected || 'Select scope' }}
                      </span>
                      <svg class="w-5 h-5 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                  </template>
<template #content="{ close }">
                    <div class="flex flex-col">
                      <div @click="eventData.affected = 'Page'; close()" class="px-4 py-2 cursor-pointer text-black"
                        :class="eventData.affected === 'Page' ? 'bg-blue-200/50 font-bold' : ' hover:bg-gray-100 font-medium'">
                        Page
                      </div>
                      <div @click="eventData.affected = 'Sitewide'; close()" class="px-4 py-2 cursor-pointer text-black"
                        :class="eventData.affected === 'Sitewide' ? 'bg-blue-200/50 font-bold' : 'hover:bg-gray-100 font-medium'">
                        Sitewide
                      </div>
                    </div>
                  </template>
</CustomDropdown>

</div> -->

              <div class="flex flex-col gap-3" style="flex: 1;">
                <div class="text-slate-300">Event date</div>
                <div class="relative">
                  <input type="date" name="date" id="date"
                    class="date-input rounded bg-transparent border-2 border-[#1D1D31] text-slate-300 placeholder:text-xs px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-white/10"
                    v-model="eventData.eventDate" />
                  <!-- custom white calendar icon -->
                  <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white"
                    viewBox="0 0 24 24" fill="currentColor">
                    <path
                      d="M7 2a1 1 0 011 1v1h8V3a1 1 0 112 0v1h1a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2h1V3a1 1 0 011-1zm12 8H5v9h14v-9zM7 8h10V6H7v2z" />
                  </svg>
                </div>
              </div>

            </div>

            <!-- Page URL -->
            <div class="flex flex-col gap-3">
              <div class="text-slate-300">Page Url</div>
              <input type="text" name="url" id="url" placeholder="Event Page Url"
                class="rounded bg-transparent  border-2 border-[#1D1D31] text-slate-300 placeholder:text-xs placeholder-slate-400 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-white/10"
                v-model="eventData.pageUrl" @input="validateUrl">
              <span v-if="eventData.pageUrl && !isValidUrl" class="text-red-400 text-xs mt-1">
                Please enter a valid URL address.
              </span>
            </div>

            <!-- Event type -->
            <div class="flex flex-col gap-3">
              <div class="text-slate-300">Event type</div>
              <div class="bg-[#131327] flex gap-4 flex-wrap rounded">
                <div v-for="[key, icon] in Object.entries(eventType)" class="flex gap-1 items-center text-slate-200"
                  :key="key">
                  <CustomRadio name="eventType" :value="key" v-model="eventData.eventType">
                    <div class="flex items-center gap-2">
                      <span v-html="icon" class="text-slate-200"></span>
                      <div class="text-[#B0B0B0] text-[13px]">{{ key }}</div>
                    </div>
                  </CustomRadio>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="p-6 border-t border-white/10">
          <div class="flex flex-col md:flex-row justify-between gap-3 w-full">
            <button
              class="rounded-lg px-4 py-2 font-medium w-full md:w-auto border-1 border-white/15 text-slate-200 hover:bg-white/5 transition"
              @click.stop="closeModal">
              Cancel
            </button>
            <button
              class="flex items-center justify-center gap-2 bg-[#2B82F7] hover:bg-blue-700 text-white px-4 py-2 rounded transition w-full md:w-auto hover:brightness-110"
              @click.stop="createEvent">
              {{ props.updateEventData?.data?.id ? 'Update Event' : 'Create New Event' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Modal from './Modal.vue'; // kept import (not removed) per your request
import { reactive } from 'vue';
import CustomRadio from './CustomRadio.vue';
import CustomDropdown from './CustomDropdown.vue';
import { useNotificationStore } from '../../store/notification';
import axios from "axios";

const props = defineProps({
  visible: {
    type: Boolean,
    required: true
  },
  modelValue: {
    type: Object,
    required: true
  },
  eventType: {
    type: Object,
    required: true
  },
  updateEventData: {
    type: Object,
    required: false,
    default: null
  }
})

const eventData = reactive({
  eventName: "",
  affected: "Page",
  eventDate: "",
  pageUrl: "",
  eventType: ""
})

const notificationStore = useNotificationStore()

watch(
  [() => props.visible, () => props.updateEventData],
  ([visible, updateEventData]) => {
    if (visible && updateEventData && updateEventData.data) {
      // Editing existing event
      Object.assign(eventData, {
        eventName: updateEventData.data.name || "",
        affected: updateEventData.data.affected_scope === 'page' ? 'Page' : 'Sitewide',
        eventDate: updateEventData.data.event_date || "",
        pageUrl: updateEventData.data.page_url || "",
        eventType: updateEventData.data.event_type || ""
      });
    } else if (visible) {
      // Creating new event - reset form
      Object.assign(eventData, {
        eventName: "",
        affected: "Page",
        eventDate: "",
        pageUrl: "",
        eventType: ""
      });
    }
  },
  { immediate: true, deep: true }
);

const emit = defineEmits(['update:modelValue', 'close', 'save'])

const showAccountPopover = ref(false);

onMounted(() =>
  window.addEventListener("mousedown", handlePopoverClickOutside)
);
onBeforeUnmount(() =>
  window.removeEventListener("mousedown", handlePopoverClickOutside)
);

function openAccountPopover() {
  showAccountPopover.value = true;
}

function closeAccountPopover() {
  showAccountPopover.value = false;
}

function handlePopoverClickOutside(e) {
  const pop = document.getElementById("account-popover");
  const btn = document.getElementById("account-btn");
  if (
    showAccountPopover.value &&
    pop &&
    !pop.contains(e.target) &&
    btn &&
    !btn.contains(e.target)
  ) {
    closeAccountPopover();
  }
}

const createEvent = async () => {
  if (
    !eventData.eventName ||
    !eventData.eventDate ||
    !eventData.pageUrl ||
    (eventData.pageUrl && !isValidUrl.value) ||
    !eventData.eventType
  ) {
    notificationStore.error("Please complete all fields.");
    return;
  }

  const payload = {
    name: eventData.eventName,
    event_date: eventData.eventDate,
    event_type: eventData.eventType,
    affected_scope: eventData.affected.toLowerCase(),
    page_url: eventData.pageUrl,
  };

  try {
    const token = localStorage.getItem("token");
    let response;

    if (props.updateEventData?.data?.id) {
      response = await axios.put(
        `/api/gsc/events/${props.updateEventData.data.id}`,
        payload,
        {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        }
      );

      if (response.data.success) {
        notificationStore.success("Event updated successfully.");
      }
    } else {
      response = await axios.post(`/api/gsc/events`, payload, {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
      });

      if (response.data.success) {
        notificationStore.success("Event created successfully.");
      }
    }

    emit('save');
    closeModal();
  } catch (error) {
    console.error("Error saving event:", error);
    notificationStore.error("Something went wrong. Please try again.");
  }
};

const closeModal = () => {
  emit('close');
};

const isValidUrl = ref(true);

function validateUrl() {
  isValidUrl.value = /^(https?:\/\/)?([\w-]+\.)+[\w-]{2,}(\/[\w\-._~:/?#[\]@!$&'()*+,;=]*)?$/.test(eventData.pageUrl);
}
</script>

<style scoped>
.date-input { color-scheme: dark; }

.date-input::-webkit-calendar-picker-indicator {
  opacity: 0;
  width: 1.5rem;   
  height: 1.5rem;
}

</style>
