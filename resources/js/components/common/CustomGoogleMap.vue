<script setup>
import { ref, onMounted, computed } from 'vue'
import loadGoogleMapsApi from '../../../utils/googleMapsLoader'

/* Emits a click when a grid dot is clicked */
const emit = defineEmits(['grid-dot-click'])

const props = defineProps({
  /* Center via address OR direct coords (for modal reuse) */
  address: { type: String, default: "" },
  centerLatLng: { type: Object, default: null }, // { lat, lng } optional

  isInteractable: { type: Boolean, default: true },
  zoom: { type: Number, default: 50 },              // parent can pass 5, etc.
  isMarker: { type: Boolean, default: true },
  darkMode: { type: Boolean, default: false },
  scanFillColor: { type: String, default: '#001823' },

  showScanCircle: { type: Boolean, default: false },
  scanRadiusMiles: { type: Number, default: 50 },
  gridEnabled: { type: Boolean, default: false },
  gridSpacingMiles: { type: Number, default: 10 },
  gridLabel: { type: String, default: '20' },

  // Pixel-locked circle/grid (optional)
  pixelRadius: { type: Number, default: 0 },   // e.g. 300px; 0 = off
  gridSpacingPx: { type: Number, default: 0 },   // e.g. 80px; 0 = off
  pinScale: { type: Number, default: 1 },   // 1 = 28x36, scales up/down
  markers: { type: Array, default: () => [] },
  /* Extra markers (for modal map on the right side) */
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
  props.isInteractable && (props.address || hasCoords.value)
)

const showStatic = computed(() =>
  !props.isInteractable && (props.address || hasCoords.value)
)


const staticMapUrl = computed(() => {
  const base = 'https://maps.googleapis.com/maps/api/staticmap'
  const centerParam = props.address
    ? encodeURIComponent(props.address)
    : hasCoords.value
      ? `${props.centerLatLng.lat},${props.centerLatLng.lng}`
      : '0,0'

  const params = [
    `center=${centerParam}`,
    `zoom=${props?.zoom}`,
    'size=400x200',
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
  try {
    loading.value = true
    const google = await loadGoogleMapsApi(apiKey)
    const geocoder = new google.maps.Geocoder()

    const initMap = (centerLatLng) => {
      const map = new google.maps.Map(mapDiv.value, {
        center: centerLatLng,
        zoom: props?.zoom,
        disableDefaultUI: false,
        draggable: true,
        styles: props?.darkMode ? darkMapStyle : undefined
      })

      if (props.isMarker) {
        new google.maps.Marker({
          map,
          position: centerLatLng,
          title: props.address,
        })
      }

      // Circle (meters or pixel-locked)
      if (props.showScanCircle) {
        const mpp = metersPerPixel(centerLatLng.lat(), map.getZoom())
        const circleRadiusM = props.pixelRadius > 0
          ? props.pixelRadius * mpp
          : milesToMeters(props.scanRadiusMiles)

        new google.maps.Circle({
          map,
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


      // === plot incoming markers (grid points) inside the circle ===
      const centerDeg = { lat: centerLatLng.lat(), lng: centerLatLng.lng() }
      const pinUrl = makePinSvgDataUrl('')
      const w = 20 * props.pinScale
      const h = 26 * props.pinScale

      for (const m of props.markers ?? []) {
        const pos = new google.maps.LatLng(m.lat, m.lng)
        const dist = haversineMeters(centerDeg.lat, centerDeg.lng, m.lat, m.lng)
        if (dist > circleRadiusM) continue

        const marker = new google.maps.Marker({
          map,
          position: pos,
          icon: {
            url: pinUrl,
            scaledSize: new google.maps.Size(w, h),
            anchor: new google.maps.Point(w / 2, h),
          },
          zIndex: 2
        })
        marker.addListener('click', () => {
          emit('grid-dot-click', { lat: m.lat, lng: m.lng, point_id: m.id, rank: m.rank })
        })
      }

      /* ===== Custom HTML tooltip via OverlayView (no white bg, no X) ===== */
      class HtmlOverlay extends google.maps.OverlayView {
        constructor(position, html, { map, offset = { x: 0, y: -14 }, onEnter, onLeave } = {}) {
          super()
          this.position = position
          this.html = html
          this.map_ = map
          this.offset = offset
          this.onEnter = onEnter
          this.onLeave = onLeave
          this.div = null
          this.setMap(map)
        }
        onAdd() {
          this.div = document.createElement('div')
          this.div.style.position = 'absolute'
          this.div.style.transform = 'translate(-50%,-100%)' // center above anchor
          this.div.style.pointerEvents = 'auto'
          this.div.style.zIndex = '99999'
          this.div.innerHTML = this.html
          this.div.addEventListener('mouseenter', () => this.onEnter && this.onEnter())
          this.div.addEventListener('mouseleave', () => this.onLeave && this.onLeave())
          this.getPanes().floatPane.appendChild(this.div)
        }
        draw() {
          const proj = this.getProjection()
          const pt = proj.fromLatLngToDivPixel(this.position)
          if (pt && this.div) {
            this.div.style.left = `${pt.x + this.offset.x}px`
            this.div.style.top = `${pt.y + this.offset.y}px`
          }
        }
        onRemove() {
          if (this.div?.parentNode) this.div.parentNode.removeChild(this.div)
          this.div = null
        }
      }

      let activeOverlay = null
      let closeTimer = null
      const openOverlay = (latLng, html) => {
        clearTimeout(closeTimer)
        if (activeOverlay) { activeOverlay.setMap(null); activeOverlay = null }
        activeOverlay = new HtmlOverlay(
          latLng,
          html,
          {
            map,
            offset: { x: 0, y: -18 },
            onEnter: () => clearTimeout(closeTimer),
            onLeave: () => scheduleClose()
          }
        )
      }
      const scheduleClose = () => {
        closeTimer = setTimeout(() => {
          if (activeOverlay) { activeOverlay.setMap(null); activeOverlay = null }
        }, 150)
      }

      // Grid pins (kept inside circle)
      if (props.gridEnabled) {
        const mpp = metersPerPixel(centerLatLng.lat(), map.getZoom())
        const stepM = props.gridSpacingPx > 0
          ? props.gridSpacingPx * mpp
          : milesToMeters(props.gridSpacingMiles)
        const circleRadiusM = props.pixelRadius > 0
          ? props.pixelRadius * mpp
          : milesToMeters(props.scanRadiusMiles)

        const pts = makeGridInsideCircleMeters(centerLatLng, circleRadiusM, stepM, google)

        const iconUrl = makePinSvgDataUrl(props.gridLabel)
        const w = 28 * props.pinScale
        const h = 36 * props.pinScale

        // Demo content for tooltip — swap with API data later
        const demoTop3 = [
          { rank: 1, name: 'Light Electric Co' },
          { rank: 2, name: 'Lightfoot Electric Repair Services' },
          { rank: 3, name: 'Light Electric Co' },
        ]
        const tooltipHtml = makeTooltipHtml(demoTop3)

        for (const p of pts) {
          const marker = new google.maps.Marker({
            map,
            position: p,
            icon: {
              url: iconUrl,
              scaledSize: new google.maps.Size(w, h),
              anchor: new google.maps.Point(w / 2, h),
            },
            clickable: true,
            zIndex: 2
          })

          // Hover tooltip
          marker.addListener('mouseover', () => openOverlay(p, tooltipHtml))
          marker.addListener('mouseout', scheduleClose)

          // Emit so parent can open modal
          marker.addListener('click', () => {
            openOverlay(p, tooltipHtml) // keep same UX
            emit('grid-dot-click', { lat: p.lat(), lng: p.lng() })
          })
        }
      }

      // Extra markers (used by modal map)
      if (props.extraMarkers?.length) {
        for (const m of props.extraMarkers) {
          const pin = makeNumberedPinSvg(m.label ?? '', m.color ?? '#111827')
          const size = 28
          new google.maps.Marker({
            map,
            position: new google.maps.LatLng(m.lat, m.lng),
            icon: {
              url: pin,
              scaledSize: new google.maps.Size(size, size),
              anchor: new google.maps.Point(size / 2, size / 2)
            },
            zIndex: 3
          })
        }
      }
    }

    if (!showInteractive.value) return

    if (hasCoords.value) {
      initMap(new google.maps.LatLng(props.centerLatLng.lat, props.centerLatLng.lng))
    } else {
      geocoder.geocode({ address: props.address }, (results, status) => {
        if (status === 'OK' && results.length) initMap(results[0].geometry.location)
      })
    }

  } catch (e) {
    console.error(e?.message || e)
  } finally {
    loading.value = false
  }
})

/* ----------------- helpers ----------------- */
function milesToMeters(mi) { return mi * 1609.344 }
function metersToLat(m) { return m / 111320 } // deg per meter (lat)
function metersToLng(m, lat) { return m / (111320 * Math.cos((lat * Math.PI) / 180)) }
function metersPerPixel(lat, zoom) {
  return 156543.03392 * Math.cos((lat * Math.PI) / 180) / Math.pow(2, zoom)
}

function makeTooltipHtml(items = []) {
  // items: [{rank:1,name:'..'}, ...]
  const rows = items.slice(0, 3).map(i => `
    <div style="display:flex;align-items:center;gap:8px;margin:4px 0;">
      <span style="
        display:inline-flex;align-items:center;justify-content:center;
        width:18px;height:18px;border-radius:9999px;
        background:#10b981;color:#fff;font-weight:700;font-size:12px;">${i.rank}</span>
      <span style="font-size:13px;color:#e5e7eb">${i.name}</span>
    </div>
  `).join('');

  return `
  <div style="
    background:#111827;color:#fff;padding:10px 12px;max-width:280px;
    border-radius:10px;box-shadow:0 12px 30px rgba(0,0,0,.35);
    font-family:Inter,system-ui,Arial,sans-serif;line-height:1.25;">
    ${rows}
    <div style="margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,.12);
                font-size:12px;color:#cbd5e1;">
      <span style="opacity:.8">•</span> Click on the grid dot to view all results in this location.
    </div>
  </div>`;
}


function makeGridInsideCircleMeters(centerLatLng, radiusM, stepM, google) {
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
        pts.push(new google.maps.LatLng(lat, lng))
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
  <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28">
    <circle cx="14" cy="14" r="12" fill="${color}" />
    <text x="14" y="18" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="12" font-weight="700" fill="#fff">${text}</text>
  </svg>`
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`
}

/* Map dark theme (unchanged) */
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
    <div v-if="loading && isInteractable" class="absolute inset-0 flex items-center justify-center bg-gray-100 rounded-[20px]">
      <span class="loader"></span>
    </div>

    <div v-if="showInteractive" v-show="!loading" ref="mapDiv" class="w-full h-full rounded-[20px] shadow"></div>

    <img v-else-if="showStatic" :src="staticMapUrl" class="w-full h-full rounded-[20px] shadow object-cover"
      :alt="address || `${centerLatLng.lat},${centerLatLng.lng}`" draggable="false" style="pointer-events: none;" />
    <div v-else class="w-full h-full rounded-[20px] shadow bg-gray-50/95 relative min-w-96 overflow-hidden">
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
