<!-- LocationAutocomplete.vue -->
<template>
  <div class="relative flex-1" ref="wrapper">
    <input
      ref="inputEl"
      v-model="searchQuery"
      type="text"
      placeholder="Location (e.g., New York)"
      class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500"
      @input="handleInput"
      @keydown.down.prevent="highlightNext"
      @keydown.up.prevent="highlightPrev"
      @keydown.enter.prevent="enterHighlighted"
    />

    <div
      v-if="suggestions.length"
      class="absolute z-50 w-full mt-1 bg-gray-800 border border-gray-700 rounded-lg shadow-xl max-h-60 overflow-y-auto"
    >
      <div
        v-for="(s, idx) in suggestions"
        :key="s.place_id || idx"
        @click="selectPrediction(s)"
        class="px-4 py-3 hover:bg-gray-700 cursor-pointer text-white text-sm transition-colors duration-200 flex items-center gap-2"
        :class="{ 'bg-gray-700': idx === highlightedIndex }"
      >
        <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        {{ s.description }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';

const emit = defineEmits(['update:modelValue', 'place-selected']);
const props = defineProps({
  modelValue: { type: String, default: '' },
  apiKey: { type: String, default: '' }, 
});

const wrapper = ref(null);
const inputEl = ref(null);
const searchQuery = ref(props.modelValue);
const suggestions = ref([]);
const highlightedIndex = ref(-1);

let autoSvc = null;  
let placesSvc = null; 
let debounceTimer = null;

function loadGooglePlaces(apiKey) {
  if (window.google?.maps?.places) return Promise.resolve();

  if (window.__gmapsPlacesPromise) return window.__gmapsPlacesPromise;

  window.__gmapsPlacesPromise = new Promise((resolve, reject) => {
    if (!apiKey) {
      console.warn('[LocationAutocomplete] Missing apiKey; expecting Maps JS already on page.');
      if (window.google?.maps?.places) return resolve();
    }

    const script = document.createElement('script');
    const params = new URLSearchParams({
      key: apiKey,
      libraries: 'places',
    });
    script.src = `https://maps.googleapis.com/maps/api/js?${params.toString()}`;
    script.async = true;
    script.defer = true;
    script.onload = () => resolve();
    script.onerror = (e) => reject(new Error('Failed to load Google Maps JS'));
    document.head.appendChild(script);
  });

  return window.__gmapsPlacesPromise;
}

function initPlaces() {
  autoSvc = new window.google.maps.places.AutocompleteService();
  placesSvc = new window.google.maps.places.PlacesService(document.createElement('div'));
}

function handleInput() {
  emit('update:modelValue', searchQuery.value);

  if (!autoSvc || searchQuery.value.trim().length < 2) {
    suggestions.value = [];
    highlightedIndex.value = -1;
    return;
  }

  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    autoSvc.getPlacePredictions(
      { input: searchQuery.value, types: ['(cities)'] },
      (preds, status) => {
        const OK = window.google.maps.places.PlacesServiceStatus.OK;
        if (status !== OK || !preds) {
          suggestions.value = [];
          highlightedIndex.value = -1;
          return;
        }
        suggestions.value = preds;
        highlightedIndex.value = -1;
      }
    );
  }, 180);
}

function selectPrediction(prediction) {
  searchQuery.value = prediction.description;
  suggestions.value = [];
  highlightedIndex.value = -1;
  emit('update:modelValue', prediction.description);

  if (!placesSvc || !prediction.place_id) {
    emit('place-selected', { description: prediction.description, place_id: prediction.place_id || null });
    return;
  }

  placesSvc.getDetails(
    {
      placeId: prediction.place_id,
      fields: ['place_id', 'name', 'formatted_address', 'geometry', 'address_components', 'types']
    },
    (place, status) => {
      const OK = window.google.maps.places.PlacesServiceStatus.OK;
      if (status !== OK || !place) {
        emit('place-selected', { description: prediction.description, place_id: prediction.place_id });
        return;
      }

      emit('place-selected', {
        place_id: place.place_id,
        name: place.name,
        formatted_address: place.formatted_address,
        address_components: place.address_components,
        types: place.types,
        geometry: place.geometry ? {
          lat: place.geometry.location.lat(),
          lng: place.geometry.location.lng()
        } : null,
        description: prediction.description
      });
    }
  );
}

function highlightNext() {
  if (!suggestions.value.length) return;
  highlightedIndex.value = (highlightedIndex.value + 1) % suggestions.value.length;
}

function highlightPrev() {
  if (!suggestions.value.length) return;
  highlightedIndex.value =
    (highlightedIndex.value - 1 + suggestions.value.length) % suggestions.value.length;
}

function enterHighlighted() {
  if (highlightedIndex.value >= 0 && suggestions.value[highlightedIndex.value]) {
    selectPrediction(suggestions.value[highlightedIndex.value]);
  }
}

function handleClickOutside(e) {
  if (!wrapper.value) return;
  if (!wrapper.value.contains(e.target)) {
    suggestions.value = [];
    highlightedIndex.value = -1;
  }
}

onMounted(async () => {
  try {
    await loadGooglePlaces(props.apiKey);
    initPlaces();
  } catch (e) {
    console.error('[LocationAutocomplete] Google Maps load failed:', e);
  }
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
  clearTimeout(debounceTimer);
});

watch(() => props.modelValue, (v) => {
  if (v !== searchQuery.value) searchQuery.value = v;
});
</script>
