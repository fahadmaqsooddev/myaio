<template>
  <div class="space-y-6">
    <!-- Business Search Input -->
    <div>
      <label class="block text-white text-md font-medium mb-2">Business Location</label>
      <input
        :value="localSEO.businessSearch"
        @input="handleBusinessInput"
        type="text"
        readonly
        placeholder="Find a local business or paste Business URL..."
        class="w-full input-field px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
      />
    </div>

    <!-- Map Container -->
    <div
      ref="localMapEl"
      class="w-full h-[300px] rounded-xl overflow-hidden border border-gray-700 bg-gray-800"
    >
      <div
        v-if="!gmapsKey"
        class="h-full flex items-center justify-center text-gray-400"
      >
        Map requires Google Maps API key
      </div>
    </div>

    <!-- Local Keywords -->
    <KeywordResearch
      v-if="localSEO.businessSearch && websiteUrl"
      :website-url="websiteUrl"
      :selected-keywords="selectedKeywords"
      :max-keywords="5"
      api-key="dataforseo"
      type="local"
      @update:selected="handleKeywordsUpdate"
      @max-reached="$emit('max-keywords-reached', $event)"
      @keyword-removed="$emit('keyword-removed', $event)"
      @keywords-cleared="$emit('keywords-cleared', $event)"
    />

 
  </div>
</template>

<script>
import { ref, onMounted, nextTick, watch } from "vue"
import KeywordResearch from "../../KeywordResearch.vue"
import loadGoogleMapsApi from "../../../../../utils/googleMapsLoader.js"

export default {
  name: "LocalSeoStep",
  components: { KeywordResearch },
  props: {
    localSEO: { type: Object, required: true },
    selectedKeywords: { type: Array, default: () => [] },
    gmapsKey: { type: String, default: "" },
    websiteUrl: { type: String, default: "" },
  },
  emits: ["update:localSEO", "keywords-update", "max-keywords-reached", "keyword-removed", "keywords-cleared"],
  setup(props, { emit }) {
    const localMapEl = ref(null)

    let localMap = null
    let localMarker = null
    let localGeocoder = null
    let localAutocomplete = null
    let geocodeTimer = null

    const updateField = (field, value) => {
      emit("update:localSEO", { ...props.localSEO, [field]: value })
    }

    const handleBusinessInput = (event) => {
      updateField('businessSearch', event.target.value)
    }

    const handleKeywordsUpdate = (keywords) => {
      emit('keywords-update', keywords)
    }

    const removeKeyword = (keyword) => {
      const updated = props.selectedKeywords.filter(k => k.term !== keyword.term)
      emit('keywords-update', updated)
    }

    const initMap = async () => {
      if (!props.gmapsKey) {
        console.warn("Google Maps API key not provided")
        return
      }

      if (!localMapEl.value) {
        console.warn("Map element ref not available")
        return
      }

      try {
        await loadGoogleMapsApi(props.gmapsKey)

        if (!localMap && localMapEl.value) {
          localMap = new window.google.maps.Map(localMapEl.value, {
            center: { lat: 39.5, lng: -98.35 },
            zoom: 6,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false,
          })
          localMarker = new window.google.maps.Marker({ map: localMap })
          localGeocoder = new window.google.maps.Geocoder()
        }

        await nextTick()
        const inputEl = document.querySelector(
          'input[placeholder="Find a local business or paste Business URL..."]'
        )

        if (inputEl && !localAutocomplete) {
          localAutocomplete = new window.google.maps.places.Autocomplete(
            inputEl,
            {
              fields: [
                "geometry",
                "name",
                "formatted_address",
                "place_id",
                "address_components",
                "types",
              ],
            }
          )

          localAutocomplete.addListener("place_changed", () => {
            const place = localAutocomplete.getPlace()
            if (place?.geometry?.location) {
              const loc = place.geometry.location
              const placeData = {
                place_id: place.place_id,
                name: place.name,
                formatted_address: place.formatted_address,
                address_components: place.address_components,
                types: place.types,
              }
              showOnMap(loc.lat(), loc.lng(), placeData)
            } else if (inputEl.value) {
              scheduleBusinessGeocode(inputEl.value)
            }
          })
        }

        if (props.localSEO.businessSearch) {
          console.log("[LocalSeoStep] Auto-fetching pre-filled address:", props.localSEO.businessSearch)
          scheduleBusinessGeocode(props.localSEO.businessSearch)
        }
      } catch (error) {
        console.error("Failed to initialize map:", error)
      }
    }

    const showOnMap = (lat, lng, placeData = null) => {
      if (!localMap) return
      const pos = new window.google.maps.LatLng(lat, lng)
      localMap.setCenter(pos)
      localMap.setZoom(14)
      if (localMarker) {
        localMarker.setPosition(pos)
      }
      emit("update:localSEO", {
        ...props.localSEO,
        coordinates: { lat, lng },
        selectedLocation: placeData,
      })
    }

    const scheduleBusinessGeocode = (raw) => {
      if (!localGeocoder || !raw) return
      clearTimeout(geocodeTimer)
      geocodeTimer = setTimeout(() => {
        const query = extractQueryFromUrl(raw) || raw
        localGeocoder.geocode({ address: query }, (results, status) => {
          if (status === "OK" && results[0]) {
            const result = results[0]
            const loc = result.geometry.location
            const placeData = {
              formatted_address: result.formatted_address,
              address_components: result.address_components,
              types: result.types,
              place_id: result.place_id,
            }
            showOnMap(loc.lat(), loc.lng(), placeData)
          }
        })
      }, 400)
    }

    const extractQueryFromUrl = (str) => {
      try {
        const url = new URL(str)
        const q = url.searchParams.get("q")
        if (q) return q
        const parts = url.pathname.split("/").filter(Boolean)
        const placeIdx = parts.indexOf("place")
        if (placeIdx >= 0 && parts[placeIdx + 1]) {
          return decodeURIComponent(parts[placeIdx + 1].replace(/\+/g, " "))
        }
        return null
      } catch {
        return null
      }
    }

    // Watch for businessSearch changes to update map
    watch(
      () => props.localSEO.businessSearch,
      (newVal) => {
        console.log("[LocalSeoStep] businessSearch changed:", newVal, "geocoder ready:", !!localGeocoder)
        if (newVal && newVal.trim()) {
          if (localGeocoder) {
            scheduleBusinessGeocode(newVal)
          }
          // KeywordResearch component handles fetching keywords via its own watcher on businessSearch prop
        }
      },
      { immediate: true }
    )

    onMounted(async () => {
      await nextTick()
      await initMap()
    })

    return {
      updateField,
      localMapEl,
      handleBusinessInput,
      handleKeywordsUpdate,
      removeKeyword,
    }
  },
}
</script>