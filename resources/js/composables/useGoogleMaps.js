import { ref, nextTick } from "vue"
import loadGoogleMapsApi from "../../utils/googleMapsLoader.js"

export function useGoogleMaps(showNotification) {
  const GMAPS_KEY = import.meta.env.VITE_GOOGLE_MAPS_API_KEY || ""
  const PLACES_KEY = import.meta.env.VITE_GOOGLE_PLACES_API_KEY || ""

  const localMapEl = ref(null)
  const streetInput = ref(null)

  let localMap = null
  let localMarker = null
  let localGeocoder = null
  let localAutocomplete = null
  let geocodeTimer = null

  const loadGoogleMaps = (key) => {
    return loadGoogleMapsApi(key || GMAPS_KEY)
  }

  // Load Google Places (uses same loader since places library is included)
  const loadGooglePlaces = async () => {
    return loadGoogleMapsApi(PLACES_KEY || GMAPS_KEY)
  }

  // Initialize map for Step 4
  const initLocalSeoMap = async (localSEO) => {
    if (!GMAPS_KEY) return
    await loadGoogleMaps(GMAPS_KEY)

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
    const inputEl = document.querySelector('input[placeholder="Find a local business or paste Business URL..."]')

    if (inputEl && !localAutocomplete) {
      localAutocomplete = new window.google.maps.places.Autocomplete(inputEl, {
        fields: ["geometry", "name", "formatted_address", "place_id", "address_components", "types"],
      })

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
          showOnMap(loc.lat(), loc.lng(), placeData, localSEO)
        } else if (inputEl.value) {
          scheduleBusinessGeocode(inputEl.value, localSEO)
        }
      })
    }
  }

  // Show location on map
  const showOnMap = (lat, lng, placeData = null, localSEO) => {
    const pos = new window.google.maps.LatLng(lat, lng)
    localMap.setCenter(pos)
    localMap.setZoom(14)
    localMarker.setPosition(pos)
    localSEO.coordinates = { lat, lng }
    localSEO.selectedLocation = placeData
  }

  // Debounced geocode
  const scheduleBusinessGeocode = (raw, localSEO) => {
    clearTimeout(geocodeTimer)
    geocodeTimer = setTimeout(() => {
      if (!localGeocoder || !raw) return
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
          showOnMap(loc.lat(), loc.lng(), placeData, localSEO)
        }
      })
    }, 400)
  }

  // Extract query from URL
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

  // Initialize address autocomplete for Step 1
  const initAddressAutocomplete = async (personalInfo) => {
    const key = PLACES_KEY || GMAPS_KEY
    if (!key) {
      console.error("Missing Google Places API key")
      return
    }

    await loadGoogleMaps(key)

    if (!streetInput.value) {
      console.warn("Street input ref not found")
      return
    }

    const autocomplete = new window.google.maps.places.Autocomplete(streetInput.value, {
      types: ["address"],
      fields: ["address_components", "formatted_address", "geometry"],
    })

    autocomplete.addListener("place_changed", () => {
      const place = autocomplete.getPlace()
      if (!place?.address_components) return

      const getComponent = (type) => place.address_components.find((c) => c.types.includes(type))?.long_name || ""

      const streetNumber = getComponent("street_number")
      const route = getComponent("route")
      const street = [streetNumber, route].filter(Boolean).join(" ")

      personalInfo.streetAddress = street || place.name || ""
      personalInfo.fullAddress = place.formatted_address || ""
      personalInfo.city = getComponent("locality") || getComponent("postal_town")
      personalInfo.state = getComponent("administrative_area_level_1")
      personalInfo.country = getComponent("country")
      personalInfo.postalCode = getComponent("postal_code") || getComponent("postal_code_suffix")
      personalInfo.lat = place.geometry?.location?.lat?.() || null
      personalInfo.lng = place.geometry?.location?.lng?.() || null
    })
  }

  return {
    GMAPS_KEY,
    PLACES_KEY,
    localMapEl,
    streetInput,
    loadGoogleMaps,
    loadGooglePlaces,
    initLocalSeoMap,
    showOnMap,
    scheduleBusinessGeocode,
    initAddressAutocomplete,
  }
}
