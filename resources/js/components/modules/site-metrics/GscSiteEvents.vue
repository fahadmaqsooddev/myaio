<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
    <template #header>
      <div class="w-full max-w-full flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col flex-1 min-w-0 pr-2 sm:max-w-[70%] lg:max-w-[75%]">
          <h1 class="text-[22px] sm:text-[24px] lg:text-[26px] font-semibold text-white leading-tight">Site Events</h1>
          <p class="text-[#B0B0B0] text-sm sm:text-[15px] leading-relaxed break-words">Track website events and see what optimizations have the greatest impact on
            keyword rankings and organic traffic.</p>
        </div>
        <button class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 rounded-md bg-[#2d6cca] hover:bg-[#2563eb] text-white text-xs sm:text-sm font-medium shadow-sm self-start sm:self-auto shrink-0 whitespace-nowrap"
          @click="openEventModal">
          <span class="hidden sm:inline">+ Add Site Event</span>
          <span class="sm:hidden">+ Event</span>
        </button>
      </div>
    </template>
    <template #content>
      <div class="flex flex-col gap-4 w-full max-w-full">
        <!-- <div class="bg-white rounded-lg p-4 mb-4 border border-gray-200 shadow-sm">
          <div class="flex items-center justify-between">
            <CustomCheckBox label="Show 7 Day Moving Average" text-color="#374151" v-model="movingAvg" />
            <div class="text-gray-600 text-sm">
              {{ displayEvents.length ? `Total Events : ${displayEvents.length}` : "No events created" }}
            </div>
          </div>
        </div> -->

        <!-- Loading skeletons -->
        <div v-if="loading" class="space-y-4">
          <div v-for="i in 2" :key="i" class="bg-transparent rounded-lg  p-5">
            <div class="flex justify-between items-start">
              <div class="flex gap-3 items-start">
                <div class="w-8 h-8 rounded shimmer"></div>
                <div>
                  <div class="h-4 w-56 shimmer rounded mb-2"></div>
                  <div class="h-3 w-72 shimmer rounded"></div>
                </div>
              </div>
              <div class="h-6 w-20 shimmer rounded"></div>
            </div>
            <div class="border-t border-gray-100 mt-4 pt-4 grid grid-cols-4 gap-6">
              <div v-for="j in 4" :key="j">
                <div class="h-3 w-24 shimmer rounded mb-2"></div>
                <div class="h-6 w-16 shimmer rounded"></div>
              </div>
            </div>
          </div>
        </div>


        <div v-else-if="displayEvents.length" class="space-y-4">
          <div v-for="event in displayEvents" :key="event.id"
            class="bg-[#131327] rounded-lg border-1 border-gray-800 shadow-sm hover:shadow-md transition-shadow duration-200">
            <div class="p-5">
              <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-start">
                <div class="flex gap-3 min-w-0">
                  <div class="mt-1 flex-shrink-0">
                    <span :class="getEventIconClass(event.event_type)">{{ getEventIcon(event.event_type) }}</span>
                  </div>
                  <div class="flex flex-col min-w-0">
                    <h3 class="text-white font-medium text-base truncate max-w-full">{{ event.name }}</h3>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-white text-sm mt-1 min-w-0">
                      <span>Created : {{ formatDate(event.event_date) }}</span>
                      <span class="text-gray-400">-</span>
                      <span>{{ formatEventType(event.event_type) }}</span>
                      <span class="text-gray-400">-</span>
                      <span v-if="event.affected_scope === 'page'" class="text-blue-600 truncate max-w-[220px] sm:max-w-none">
                        {{ event.page_url }}
                      </span>
                      <span v-else class="text-gray-600">Sitewide</span>
                    </div>
                  </div>
                </div>

                <div class="flex items-center gap-2 sm:self-start">
                  <ActionDropdown :index="event.id" :is-open="openDropdown === event.id"
                    @open="setOpenDropdown(event.id)" @close="setCloseDropdown()" @edit="setEditEvent(event)"
                    @delete="setDeleteEvent(event.id)" />
                  <button @click="viewEvent(event)"
                    class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-md border-1 border-[#2A2A3E] bg-[#16162A] text-white text-xs sm:text-sm hover:bg-white/5">
                    View event
                    <svg width="12" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right"
                      class="svg-inline--fa fa-arrow-right" role="img" xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 448 512">
                      <path fill="currentColor"
                        d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z">
                      </path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
            <!-- 
            <div class="border-t border-gray-100 bg-gray-50 p-6">
              <div v-if="event.hasData" class="grid grid-cols-4 gap-6">
                <div>
                  <div class="text-xs text-white mb-1">Keywords</div>
                  <div class="flex items-center gap-2">
                    <span class="text-2xl font-semibold text-white">{{ event.keywords || 11 }}</span>
                    <span class="text-xs text-green-600 font-medium">↑ {{ event.keywordsChange || 3 }}</span>
                  </div>

                </div>

                <div>
                  <div class="text-xs text-white mb-1">Avg. Position</div>
                  <div class="flex items-center gap-2">
                    <span class="text-2xl font-semibold text-white">{{ event.avgPosition || 4 }}</span>
                    <span class="text-xs text-red-600 font-medium">↓ {{ event.positionChange || 2 }}</span>
                  </div>

                </div>

                <div>
                  <div class="text-xs text-white mb-1">Impressions</div>
                  <div class="flex items-center gap-2">
                    <span class="text-2xl font-semibold text-white">{{ event.impressions || 89 }}</span>
                    <span class="text-xs text-green-600 font-medium">↑ {{ event.impressionsChange || 19 }}</span>
                  </div>

                </div>

                <div>
                  <div class="text-xs text-white mb-1">Traffic</div>
                  <div class="flex items-center gap-2">
                    <span class="text-2xl font-semibold text-white">{{ event.traffic || 0 }}</span>
                  </div>

                </div>
              </div>

              <div v-else class="flex items-center justify-center py-6 text-gray-400">
                <div class="text-center">
                  <div class="text-sm">No data available</div>
                </div>
              </div>
            </div> -->
          </div>
        </div>

        <div v-else class="flex flex-col items-center justify-center py-16 bg-white rounded-lg border border-gray-200">

          <h3 class="text-lg font-medium text-white mb-2">No events created</h3>
          <p class="text-white text-sm mb-6">Start tracking your website events to see their impact on performance
          </p>
          <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-medium text-sm transition-colors duration-200"
            @click="openEventModal">
            Create Your First Event
          </button>
        </div>
      </div>

      <AddEventSiteModel :visible="toogleEventModal" @close="closeEventModal" v-model="events"
        :event-type="eventTypeIcons" :update-event-data="eventModalUpdateData" @save="handleSaveEvent" />

      <EventDetailsModal :isOpen="showEventDetailsModal" :event="selectedEvent" :apiData="eventDetails"
        :loading="eventDetailsLoading" @close="closeEventDetailsModal" @edit="handleEditFromModal"
        @timePeriodChange="handleTimePeriodChange" @delete="handleDeleteFromModal" :error="eventDetailsError" />
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref, onMounted, defineComponent, onBeforeUnmount, computed } from 'vue';
import CustomCheckBox from '../../common/CustomCheckBox.vue';
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import AddEventSiteModel from "../../common/AddEventSiteModel.vue";
import EventDetailsModal from "./EventDetailsModal.vue";
import axios from 'axios';
import { useAuthStore } from '@/store/auth';


const openDropdown = ref(null);
const toogleEventModal = ref(false);
const eventModalUpdateData = ref(null);
const movingAvg = ref(true);
const events = ref([]);
const loading = ref(false);
const showEventDetailsModal = ref(false);
const selectedEvent = ref(null);
const eventDetailsLoading = ref(false);
const eventDetails = ref(null);
const authStore = useAuthStore();
const eventDetailsError = ref(null);
const isGscConnected = computed(() => !!authStore.user?.gsc_connected);



const SITE_URL = authStore.user?.project_url;

const eventTypeIcons = {
  "positive": "👍",
  "negative": "🔻",
  "link_building": "🔗",
  "software_services": "💻",
  "speed_improvements": "⏳",
  "technical_bug": "🐞",
  "digital_pr": "📣",
  "metadata_optimization": "🤖"
};

const displayEvents = computed(() => {
  return events.value.map((event, index) => ({
    ...event,
    hasData: index % 2 === 0,
    keywords: index === 0 ? 11 : 133,
    keywordsChange: index === 0 ? 3 : 8,
    avgPosition: index === 0 ? 4 : 42,
    positionChange: 2,
    impressions: index === 0 ? 89 : 808,
    impressionsChange: index === 0 ? 19 : 11,
    traffic: index === 0 ? 0 : 8,
    trafficChange: index === 0 ? 0 : 2
  }));
});

const fetchEvents = async () => {
  loading.value = true;

  const token = localStorage.getItem('token')
  try {
    const response = await axios.get('/api/gsc/events', {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    });
    if (response.data.success) {
      events.value = response.data.events;
    }
  } catch (error) {
    console.error('Error fetching events:', error);
  } finally {
    loading.value = false;
  }
};

// Simplified handleSaveEvent - only refreshes data, no API calls
const handleSaveEvent = async () => {
  // Modal already handled the API call, just refresh the data
  await fetchEvents();
  closeEventModal();
};

const setOpenDropdown = (id) => {
  openDropdown.value = id;
};

const setCloseDropdown = () => {
  openDropdown.value = null;
};

const setDeleteEvent = async (id) => {
  try {
    const token = localStorage.getItem('token');
    const response = await axios.delete(`/api/gsc/events/${id}`, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    });
    if (response.data.success) {
      await fetchEvents();
    }
  } catch (error) {
    console.error('Error deleting event:', error);
  }
  setCloseDropdown();
};

const setEditEvent = (event) => {
  eventModalUpdateData.value = { data: event };
  toogleEventModal.value = true;
  setCloseDropdown();
};

const openEventModal = () => {
  eventModalUpdateData.value = null; // Clear any previous edit data
  toogleEventModal.value = true;
};

const closeEventModal = () => {
  toogleEventModal.value = false;
  eventModalUpdateData.value = null;
};

// map the select value from the drawer to API param and refetch
const handleTimePeriodChange = async (value) => {
  if (!selectedEvent.value) return;
  const map = { '1week': '1_week', '2week': '2_weeks', '1month': '1_month' };
  const period = map[value] || '1_week';
  await fetchEventDetails(selectedEvent.value.id, period);
};

const fetchEventDetails = async (eventId, period = '1_week') => {
  eventDetailsLoading.value = true;
  eventDetails.value = null;
  eventDetailsError.value = null;

  if (!isGscConnected.value) {
    eventDetailsLoading.value = false;
    eventDetailsError.value = 'Google Search Console is not connected for this project.';
    return;
  }
  const token = localStorage.getItem('token');

  try {
    const response = await axios.get(`/api/gsc/events/${eventId}`, {
      params: {
        comparison_period: period,
        site_url: SITE_URL
      },
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    });

    if (response.data?.success) {
      eventDetails.value = response.data;
    } else {
      eventDetailsError.value = response.data?.message || 'Failed to load event details.';
    }
  } catch (error) {
    console.error('Error fetching event details:', error);
    eventDetailsError.value = error;

  } finally {
    eventDetailsLoading.value = false;
  }
};

const viewEvent = async (event) => {
  selectedEvent.value = event;
  showEventDetailsModal.value = true;

  if (!isGscConnected.value) {
    eventDetailsLoading.value = false;
    eventDetails.value = null;
    eventDetailsError.value = 'Google Search Console is not connected for this project.';
    return;
  }

  // Call the API to get detailed event data
  await fetchEventDetails(event.id, '1_week');
};

const closeEventDetailsModal = () => {
  showEventDetailsModal.value = false;
  selectedEvent.value = null;
  eventDetails.value = null;
  eventDetailsLoading.value = false;
};

const handleEditFromModal = (event) => {
  eventModalUpdateData.value = { data: event };
  toogleEventModal.value = true;
};

const handleDeleteFromModal = async (eventId) => {
  try {
    const token = localStorage.getItem('token');
    const response = await axios.delete(`/api/gsc/events/${eventId}`, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    });
    if (response.data.success) {
      await fetchEvents();
    }
  } catch (error) {
    console.error('Error deleting event:', error);
  }
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  const options = { month: 'short', day: 'numeric', year: 'numeric' };
  return date.toLocaleDateString('en-US', options);
};

const formatEventType = (type) => {
  const typeMap = {
    'positive': 'Positive Event',
    'negative': 'Negative Event',
    'link_building': 'Link Building',
    'software_services': 'Software & Services',
    'speed_improvements': 'Speed Improvements',
    'technical_bug': 'Technical Bug',
    'digital_pr': 'Digital PR',
    'metadata_optimization': 'Metadata Optimization'
  };
  return typeMap[type] || type;
};

const getEventIcon = (type) => {
  return eventTypeIcons[type] || '📌';
};

const getEventIconClass = (type) => {
  const classes = {
    'positive': 'text-green-600',
    'negative': 'text-red-600',
    'link_building': 'text-blue-600',
    'software_services': 'text-purple-600',
    'speed_improvements': 'text-yellow-600',
    'technical_bug': 'text-red-500',
    'digital_pr': 'text-indigo-600',
    'metadata_optimization': 'text-gray-600'
  };
  return classes[type] || 'text-gray-600';
};

onMounted(() => {
  fetchEvents();
});

const ActionDropdown = defineComponent({
  props: {
    index: { type: Number, required: true },
    isOpen: { type: Boolean, required: true },
  },
  emits: ['open', 'close', 'edit', 'delete'],
  setup(props, { emit }) {
    function toggle() {
      event.stopPropagation();
      if (props.isOpen) emit('close');
      else emit('open');
    }

    const handleClickOutside = (e) => {
      emit("close");
    };

    const deleteEvent = () => {
      emit('delete');
    };

    const editEvent = () => {
      emit('edit');
    };

    onMounted(() => {
      document.addEventListener('click', handleClickOutside);
    });

    onBeforeUnmount(() => {
      document.removeEventListener('click', handleClickOutside);
    });

    return { toggle, deleteEvent, editEvent };
  },
  template: `
    <div class="relative">
      <button class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded transition-colors duration-200" @click.stop="toggle">
        <svg viewBox="64 64 896 896" focusable="false" data-icon="more" width="1em" height="1em" fill="currentColor" aria-hidden="true">
          <path d="M456 231a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0z"></path>
        </svg>
      </button>
      <div v-if="isOpen" class="absolute right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 min-w-[160px]">
        <button class="w-full px-4 py-2.5 text-left text-white hover:bg-gray-50 transition-colors duration-200 text-sm rounded-t-lg" @click="editEvent">
          Edit this event
        </button>
        <button class="w-full px-4 py-2.5 text-left text-red-600 hover:bg-red-50 transition-colors duration-200 text-sm rounded-b-lg border-t border-gray-100" @click="deleteEvent">
          Delete This Event
        </button>
      </div>
    </div>
  `
});
</script>

<style scoped>
.ant-empty-img-default-ellipse {
  fill: #f5f5f5;
}

.ant-empty-img-default-path-1 {
  fill: #aeb8c2;
}

.ant-empty-img-default-path-2 {
  fill: #f5f5f7;
}

.ant-empty-img-default-path-3 {
  fill: #f5f5f7;
}

.ant-empty-img-default-path-4 {
  fill: #dce0e6;
}

.ant-empty-img-default-path-5 {
  fill: #dce0e6;
}

.ant-empty-img-default-g ellipse {
  fill: #FFF;
}

.ant-empty-img-default-g path {
  fill: #FFF;
}

.shimmer {
  position: relative;
  overflow: hidden;
  background-color: #e5e7eb;
}

.shimmer::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background-image: linear-gradient(90deg, rgba(229, 231, 235, 0) 0, rgba(255, 255, 255, .65) 50%, rgba(229, 231, 235, 0) 100%);
  animation: shimmer 1.2s infinite;
}

@keyframes shimmer {
  100% {
    transform: translateX(100%);
  }
}
</style>