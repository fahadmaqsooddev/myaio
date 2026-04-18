<script setup>
import { ref, onMounted, onBeforeUnmount, computed, watch } from 'vue'
import loadGoogleMapsApi from '../../../../../utils/googleMapsLoader'

/* Emits when a grid/API marker is clicked */
const emit = defineEmits(['grid-dot-click'])

const props = defineProps({
  /* Center via address OR direct coords */
  address: { type: String, default: '' },
  centerLatLng: { type: Object, default: null }, // { lat, lng } optional

  isInteractable: { type: Boolean, default: true },
  zoom: { type: Number, default: 5 },            // sensible default
  isMarker: { type: Boolean, default: true },
  darkMode: { type: Boolean, default: false },
  scanFillColor: { type: String, default: '#001823' },

  showScanCircle: { type: Boolean, default: true },
  scanRadiusMiles: { type: Number, default: 50 },
  gridEnabled: { type: Boolean, default: true },   // demo-only grid
  gridSpacingMiles: { type: Number, default: 10 },
  gridLabel: { type: String, default: '20' },

  // Pixel-locked circle/grid (optional)
  pixelRadius: { type: Number, default: 0 },   // e.g. 300px; 0 = off
  gridSpacingPx: { type: Number, default: 0 },   // e.g. 80px; 0 = off
  pinScale: { type: Number, default: 1 },   // 1 = 28x36, scales up/down

  /** ✅ API markers from your report: [{ id, lat, lng, rank, label?, color? }] */
  markers: { type: Array, default: () => [] },
  circlePadMiles: { type: Number, default: 0 },

  /* Extra markers (for modal map, etc.) */
  extraMarkers: {
    type: Array,
    default: () => [] // [{ lat, lng, label:'1', color:'#111827' }]
  }
})

const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
const mapDiv = ref(null)
const loading = ref(false)
const hasCoords = computed(() =>
  Number.isFinite(props.centerLatLng?.lat) && Number.isFinite(props.centerLatLng?.lng)
)

const showInteractive = computed(() =>
  props.isInteractable && (props.address?.trim() || hasCoords.value)
)

const showStatic = computed(() =>
  !props.isInteractable && (props.address?.trim() || hasCoords.value)
)

let googleRef = null
let mapRef = null
let circleRef = null
let apiMarkerRefs = []
let fixedCenterLatLng = null

const staticMapUrl = computed(() => {
  const base = 'https://maps.googleapis.com/maps/api/staticmap'
  const centerParam = props.address?.trim()
    ? encodeURIComponent(props.address.trim())
    : hasCoords.value
      ? `${props.centerLatLng.lat},${props.centerLatLng.lng}`
      : '0,0'
  const params = [
    `center=${centerParam}`,
    `zoom=${props?.zoom}`,
    'size=800x320',
    'maptype=roadmap',
    `key=${apiKey}`,
    'scale=2'
  ]
  if (props.isMarker && (props.address || hasCoords.value)) {
    const markerParam = props.address
      ? encodeURIComponent(props.address)
      : `${props.centerLatLng.lat},${props.centerLatLng.lng}`
    params.push(`markers=${markerParam}`)
  }
  if (props?.darkMode) {
    params.push(
      "style=element:geometry|color:0x242f3e",
      "style=element:labels.text.stroke|color:0x242f3e",
      "style=element:labels.text.fill|color:0x746855",
      "style=feature:water|element:geometry|color:0x17263c",
      "style=feature:road|element:geometry|color:0x38414e",
      "style=feature:road|element:geometry.stroke|color:0x212a37"
    )
  }
  return `${base}?${params.join('&')}`
})


onMounted(async () => {
  if (!props.isInteractable) return; // ← static map path needs no JS SDK

  try {
    loading.value = true
    if (!apiKey) { console.warn('Missing Google Maps API key'); return }

    googleRef = await loadGoogleMapsApi(apiKey)

    if (!hasCoords.value && !props.address?.trim()) return

    const centerLatLng = hasCoords.value
      ? new googleRef.maps.LatLng(Number(props.centerLatLng.lat), Number(props.centerLatLng.lng))
      : await geocodeAddress(props.address.trim())

    initMap(centerLatLng)
  } catch (e) {
    console.error(e?.message || e)
  } finally {
    loading.value = false
  }
})


function geocodeAddress(address) {
  return new Promise((resolve, reject) => {
    const geocoder = new googleRef.maps.Geocoder()
    geocoder.geocode({ address }, (results, status) => {
      if (status === 'OK' && results?.length) {
        resolve(results[0].geometry.location)
      } else {
        reject(new Error(`GEOCODER_GEOCODE: ${status}: No result was found for "${address}".`))
      }
    })
  })
}
onBeforeUnmount(() => {
  clearApiMarkers()
  if (circleRef) circleRef.setMap(null)
  circleRef = null
  mapRef = null
  googleRef = null
})


function initMap(centerLatLng) {
  mapRef = new googleRef.maps.Map(mapDiv.value, {
    center: centerLatLng,
    zoom: props?.zoom,
    disableDefaultUI: false,
    draggable: true,
    styles: props?.darkMode ? darkMapStyle : undefined
  })

  fixedCenterLatLng = centerLatLng

  googleRef.maps.event.addListener(mapRef, 'zoom_changed', () => {
    if (circleRef) drawCircle(fixedCenterLatLng)
  });

  googleRef.maps.event.addListener(mapRef, 'drag', () => {
    if (circleRef) drawCircle(fixedCenterLatLng)
  });
  googleRef.maps.event.addListener(mapRef, 'dragend', () => {
    if (circleRef) drawCircle(fixedCenterLatLng)
  });

  // Center marker
  if (props.isMarker) {
    new googleRef.maps.Marker({
      map: mapRef,
      position: fixedCenterLatLng,
      title: props.address,
    })
  }

  fixedCenterLatLng = centerLatLng

  drawCircle(fixedCenterLatLng)

  renderApiMarkers()

  if (props.gridEnabled && (!props.markers || props.markers.length === 0)) {
  }

  // Extra markers
  if (props.extraMarkers?.length) {
    for (const m of props.extraMarkers) {
      const pin = makeNumberedPinSvg(m.label ?? '', m.color ?? '#111827')
      const size = 28
      new googleRef.maps.Marker({
        map: mapRef,
        position: new googleRef.maps.LatLng(m.lat, m.lng),
        icon: {
          url: pin,
          scaledSize: new googleRef.maps.Size(size, size),
          anchor: new googleRef.maps.Point(size / 2, size / 2)
        },
        zIndex: 3
      })
    }
  }
}

/* ----------------- drawing helpers ----------------- */
function drawCircle(centerLatLng) {
  if (!props.showScanCircle) return
  const mpp = metersPerPixel(centerLatLng.lat(), mapRef.getZoom())
  const circleRadiusM = props.pixelRadius > 0
    ? props.pixelRadius * mpp
    : milesToMeters(props.scanRadiusMiles + props.circlePadMiles)

  if (circleRef) circleRef.setMap(null)
  circleRef = new googleRef.maps.Circle({
    map: mapRef,
    center: centerLatLng,
    radius: circleRadiusM,
    strokeColor: '#16a34a',
    strokeOpacity: 0.22,
    strokeWeight: 1,
    fillColor: props.scanFillColor,
    fillOpacity: 0.20,
    clickable: false,
    draggable: false,
    editable: false,
    zIndex: 1
  })
}

function boundsForCircle(centerLatLng, radiusM) {
  const lat = centerLatLng.lat()
  const lng = centerLatLng.lng()
  const dLat = metersToLat(radiusM)
  const dLng = metersToLng(radiusM, lat)
  const sw = new googleRef.maps.LatLng(lat - dLat, lng - dLng)
  const ne = new googleRef.maps.LatLng(lat + dLat, lng + dLng)
  return new googleRef.maps.LatLngBounds(sw, ne)
}

function fitViewToCircle() {
  if (!mapRef) return
  const circleRadiusM = props.pixelRadius > 0
    ? props.pixelRadius * metersPerPixel(fixedCenterLatLng.lat(), mapRef.getZoom())
    : milesToMeters(props.scanRadiusMiles + props.circlePadMiles)
  const b = boundsForCircle(fixedCenterLatLng, circleRadiusM)
  mapRef.fitBounds(b, 80)
}



function clearApiMarkers() {
  apiMarkerRefs.forEach(m => m.setMap(null))
  apiMarkerRefs = []
}

function renderApiMarkers() {
  if (!mapRef) return
  clearApiMarkers()
  if (!props.markers || props.markers.length === 0) return

  const bounds = new googleRef.maps.LatLngBounds();
  const w = 28 * (props.pinScale || 1);
  const h = 36 * (props.pinScale || 1);

  for (const m of props.markers) {
    const latLng = new googleRef.maps.LatLng(m.lat, m.lng);
    bounds.extend(latLng);

    // Use the same SVG that makes the teardrop pin
    const rankNum = Number.isFinite(+m.rank) ? +m.rank : m.rank
    const iconUrl = makeNumberedPinSvg(
      m.label ?? rankNum,
      m.color ?? pinColorForRank(rankNum)
    )
    const marker = new googleRef.maps.Marker({
      map: mapRef,
      position: latLng,
      icon: {
        url: iconUrl,
        scaledSize: new googleRef.maps.Size(w, h),
        anchor: new googleRef.maps.Point(w / 2, h), // bottom center (pin tip)
      },
      zIndex: 4,
      clickable: true,
    });
    apiMarkerRefs.push(marker);
    marker.addListener("click", () =>
      emit("grid-dot-click", { lat: m.lat, lng: m.lng, point_id: m.id, rank: m.rank })
    );
  }
  // Fit map to markers unless pixel-locked circle is used
  if (props.pixelRadius === 0) fitViewToCircle()
}

function drawDemoGrid(centerLatLng) {
  const mpp = metersPerPixel(centerLatLng.lat(), mapRef.getZoom())
  const stepM = props.gridSpacingPx > 0
    ? props.gridSpacingPx * mpp
    : milesToMeters(props.gridSpacingMiles)
  const circleRadiusM = props.pixelRadius > 0
    ? props.pixelRadius * mpp
    : milesToMeters(props.scanRadiusMiles)

  const pts = makeGridInsideCircleMeters(centerLatLng, circleRadiusM, stepM)
  const iconUrl = makePinSvgDataUrl(props.gridLabel)
  const w = 28 * props.pinScale
  const h = 36 * props.pinScale

  for (const p of pts) {
    const marker = new googleRef.maps.Marker({
      map: mapRef,
      position: p,
      icon: {
        url: iconUrl,
        scaledSize: new googleRef.maps.Size(w, h),
        anchor: new googleRef.maps.Point(w / 2, h),
      },
      clickable: true,
      zIndex: 2
    })
    marker.addListener('click', () => emit('grid-dot-click', { lat: p.lat(), lng: p.lng() }))
  }
}

/* ----------------- watchers ----------------- */
watch(() => props.markers, () => renderApiMarkers(), { deep: true })
watch(() => props.centerLatLng, (val) => {
  if (!mapRef || !val?.lat || !val?.lng) return
  const latLng = new googleRef.maps.LatLng(val.lat, val.lng)
  mapRef.setCenter(latLng)
  fixedCenterLatLng = latLng
  drawCircle(latLng)
  fitViewToCircle()
}, { deep: true })

watch(() => props.scanRadiusMiles, () => {
  if (!mapRef || !fixedCenterLatLng) return
  drawCircle(fixedCenterLatLng)
  fitViewToCircle()
})

/* ----------------- math / utils ----------------- */
function milesToMeters(mi) { return mi * 1609.344 }
function metersToLat(m) { return m / 111320 } // deg per meter (lat)
function metersToLng(m, lat) { return m / (111320 * Math.cos((lat * Math.PI) / 180)) }
function metersPerPixel(lat, zoom) {
  return 156543.03392 * Math.cos((lat * Math.PI) / 180) / Math.pow(2, zoom)
}

function makeGridInsideCircleMeters(centerLatLng, radiusM, stepM) {
  const center = { lat: centerLatLng.lat(), lng: centerLatLng.lng() }
  const safeR = Math.max(0, radiusM - stepM * 0.8)

  const latStep = metersToLat(stepM)
  const lngStep = metersToLng(stepM, center.lat)

  const n = Math.floor(safeR / stepM)
  const lat0 = center.lat - n * latStep
  const lng0 = center.lng - n * lngStep

  const pts = []
  for (let i = 0; i <= 2 * n; i++) {
    for (let j = 0; j <= 2 * n; j++) {
      const lat = lat0 + i * latStep
      const lng = lng0 + j * lngStep
      if (haversineMeters(center.lat, center.lng, lat, lng) <= safeR) {
        pts.push(new googleRef.maps.LatLng(lat, lng))
      }
    }
  }
  return pts
}

function haversineMeters(lat1, lon1, lat2, lon2) {
  const R = 6371000
  const toRad = x => (x * Math.PI) / 180
  const dLat = toRad(lat2 - lat1)
  const dLon = toRad(lon2 - lon1)
  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(toRad(lat1)) *
    Math.cos(toRad(lat2)) *
    Math.sin(dLon / 2) ** 2
  return 2 * R * Math.asin(Math.sqrt(a))
}

function makePinSvgDataUrl(text = '20') {
  const svg = `
  <svg xmlns="http://www.w3.org/2000/svg" width="28" height="36" viewBox="0 0 28 36">
    <defs>
      <filter id="s" x="-20%" y="-20%" width="140%" height="140%">
        <feDropShadow dx="0" dy="1" stdDeviation="1" flood-opacity="0.25"/>
      </filter>
    </defs>
    <path filter="url(#s)" d="M14 36c5-8 12-14 12-22C26 6.82 20.18 1 13 1S0 6.82 0 14c0 8 7 14 14 22z" fill="#dc2626"/>
    <circle cx="13.5" cy="14" r="9" fill="#dc2626" stroke="#fff" stroke-width="2"/>
    <text x="13.5" y="17.5" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="10" font-weight="700" fill="#fff">${text}</text>
  </svg>`
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`
}

function makeNumberedPinSvg(text = '1', color = '#111827') {
  const svg = `
  <svg xmlns="http://www.w3.org/2000/svg" width="28" height="36" viewBox="0 0 28 36">
    <defs>
      <filter id="s" x="-20%" y="-20%" width="140%" height="140%">
        <feDropShadow dx="0" dy="1" stdDeviation="1" flood-opacity="0.25"/>
      </filter>
    </defs>
    <path filter="url(#s)" d="M14 36c5-8 12-14 12-22C26 6.82 20.18 1 13 1S0 6.82 0 14c0 8 7 14 14 22z" fill="${color}"/>
    <circle cx="13.5" cy="14" r="9" fill="${color}" stroke="#fff" stroke-width="2"/>
    <text x="13.5" y="17.5" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="10" font-weight="700" fill="#fff">${text}</text>
  </svg>
  `
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`
}

function pinColorForRank(rank) {
  if (rank === 0) return '#dc2626'  // Not ranking
  if (rank <= 3) return '#10b981'  // Good
  if (rank <= 10) return '#f59e0b'  // Medium
  return '#f97316'                  // Bad
}

/* Map dark theme */
const darkMapStyle = [
  { elementType: "geometry", stylers: [{ color: "#242f3e" }] },
  { elementType: "labels.text.stroke", stylers: [{ color: "#242f3e" }] },
  { elementType: "labels.text.fill", stylers: [{ color: "#746855" }] },
  { featureType: "poi.park", elementType: "geometry", stylers: [{ color: "#263c3f" }] },
  { featureType: "road", elementType: "geometry", stylers: [{ color: "#38414e" }] },
  { featureType: "road", elementType: "geometry.stroke", stylers: [{ color: "#212a37" }] },
  { featureType: "transit", elementType: "geometry", stylers: [{ color: "#2f3948" }] },
  { featureType: "water", elementType: "geometry", stylers: [{ color: "#17263c" }] },
]
</script>

<template>
  <div class="relative w-full h-52">
    <div v-if="loading && isInteractable" class="absolute inset-0 flex items-center justify-center bg-gray-100 rounded">
      <span class="loader"></span>
    </div>

    <div v-if="showInteractive" v-show="!loading" ref="mapDiv" class="w-full h-full rounded-lg shadow"></div>

    <img v-else-if="showStatic" :src="staticMapUrl" class="w-full h-full rounded-lg shadow object-cover"
      :alt="address || `${centerLatLng.lat},${centerLatLng.lng}`" draggable="false" style="pointer-events: none;" />
    <div v-else class="w-full h-full rounded-lg shadow bg-gray-50/95 relative min-w-96 overflow-hidden">
      <img :src="staticMapUrl" class="w-full h-full object-cover opacity-70" alt="No Address" draggable="false"
        style="pointer-events:none;" />
      <div
        class="absolute inset-0 flex items-center justify-center text-black text-xl font-bold text-center drop-shadow-lg">
        No Address Found
      </div>
    </div>
  </div>
</template>

<style scoped>
.loader {
  border: 3px solid #e5e7eb;
  border-top: 3px solid #60a5fa;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  animation: spin 1s linear infinite;
  display: inline-block;
}

@keyframes spin {
  0% {
    transform: rotate(0)
  }

  100% {
    transform: rotate(360deg)
  }
}
</style>
