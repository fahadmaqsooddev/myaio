<template>
   <div class="w-full xl:w-[440px] flex-shrink-0">
        <DashboardCard class="p-6 h-[50rem] overflow-auto">
            <template v-if="loading">
                <!-- Cover Photo Shimmer -->
                <div class="w-full h-56 rounded-2xl bg-gray-200 animate-pulse mb-6"></div>
                <!-- Title Shimmer -->
                <div class="h-8 w-2/3 bg-gray-200 rounded mb-4 animate-pulse"></div>
                <!-- Ratings Shimmer -->
                <div class="h-5 w-1/3 bg-gray-200 rounded mb-6 animate-pulse"></div>
                <!-- Tabs Shimmer -->
                <div class="flex gap-8 mb-6">
                    <div class="h-6 w-20 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-6 w-20 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-6 w-20 bg-gray-200 rounded animate-pulse"></div>
                </div>
                <!-- Buttons Shimmer -->
                <div class="flex gap-6 mb-6">
                    <div class="h-14 w-14 rounded-full bg-gray-200 animate-pulse"></div>
                    <div class="h-14 w-14 rounded-full bg-gray-200 animate-pulse"></div>
                    <div class="h-14 w-14 rounded-full bg-gray-200 animate-pulse"></div>
                    <div class="h-14 w-14 rounded-full bg-gray-200 animate-pulse"></div>
                    <div class="h-14 w-14 rounded-full bg-gray-200 animate-pulse"></div>
                </div>
                <!-- Details Shimmer -->
                <div class="space-y-4">
                    <div class="h-5 w-5/6 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-5 w-3/4 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-5 w-1/2 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-5 w-2/3 bg-gray-200 rounded animate-pulse"></div>
                    <div class="h-5 w-1/3 bg-gray-200 rounded animate-pulse"></div>
                </div>
            </template>
            <template v-else>
                <!-- Cover Photo or Preview Placeholder -->
                <div class="bg-[#f5f6f7] flex items-center justify-center rounded-xl min-h-[190px] mb-5 text-gray-400 text-lg font-semibold relative">
                    <template v-if="gbpData.coverPhoto">
                        <img :src="gbpData.coverPhoto" alt="Cover Photo" class="rounded-xl object-cover w-full h-[190px]" />
                    </template>
                    <template v-else>
                        No Preview Available
                    </template>
                </div>
                <div>
                    <!-- Name & Rating -->
                    <div class="font-bold text-2xl text-[#222] mb-2">{{ gbpData.name }}</div>
                    <div class="flex items-center gap-2 mb-1" v-if="gbpData.rating">
                        <span class="text-[#555] font-semibold text-[15px]">{{ gbpData.rating }}</span>
                        <StarRatingDisplay :rating="gbpData.rating" class="-mt-1"/>
                        <span class="text-gray-500 text-[14px] font-medium">({{ gbpData.reviews }})</span>
                    </div>
                    <div class="text-gray-500 mb-2 text-[14px] capitalize">{{ gbpData.category ? gbpData.category.replace(/_/g, ' ') : "—" }}</div>

                    <div class="w-full text-[#70757a] flex flex-col gap-3">
                        <div role="tablist" class="flex justify-around border-b border-gray-100">
                        <div
                            v-for="tab in tabs"
                            :key="tab.key"
                            :class="[
                            'px-4 py-2 cursor-pointer font-medium text-base transition',
                            tab.key === activeTab
                                ? 'border-b-2 border-blue-500 text-[#232323]'
                                : 'hover:text-blue-600'
                            ]"
                            @click="changeTab(tab.key)"
                        >{{ tab.label }}</div>
                        </div>

                        <!-- Tab Content -->
                        <div v-if="activeTab === '1'" class="flex flex-col gap-4">
                            <!-- Action Buttons Row -->
                            <div class="flex flex-wrap gap-4 justify-center">
                                <div v-for="ac in actions" class="flex flex-col items-center gap-2 cursor-pointer text-blue-600" @click="ac.action()">
                                    <div class="bg-white flex items-center justify-center border-1 border-blue-600 rounded-full p-2">
                                        <span v-html="ac.icon"></span>
                                    </div>
                                    <span class="text-sm">{{ ac.name }}</span>
                                </div>
                            </div>

                            <!-- Info Blocks -->
                            <div class="px-2 flex flex-col gap-3">
                                <div class="flex items-center gap-3">
                                    <span v-html="mapSvg" class="text-blue-600"></span>
                                    <span>{{ gbpData.address || 'Address not available' }}</span>
                                </div>
                                <CustomDropdown dropdownClass="w-64">
                                    <template #trigger>
                                    <div class="flex items-center gap-3 cursor-pointer">
                                        <span v-html="clockSvg" class="text-blue-600"></span>
                                        <div v-if="gbpData.isOpen!=null && gbpData.hours" class="flex gap-2 items-center">
                                            <span :class="gbpData.isOpen ? 'text-green-600' : 'text-red-600'">{{ gbpData.isOpen ? "Open" : "Closed" }}</span>
                                            <span v-if="gbpData.hours"> - {{ gbpData.hours }}</span>
                                            <svg
                                              class="w-5 h-5 transition-transform duration-200"
                                              fill="none"
                                              stroke="currentColor"
                                              viewBox="0 0 24 24"
                                            >
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                        <div v-else class="text-gray-400" >Hour not available</div>    
                                    </div>
                                    </template>
                                    <!-- Content slot: the dropdown of all hours -->
                                    <template #content="{ close }">
                                    <div v-if="gbpData.isOpen!=null && gbpData.hours">
                                        <div
                                        v-for="(item, idx) in gbpData.weekHours"
                                        :key="idx"
                                        class="flex justify-between px-4 py-2 text-gray-800 text-[15px] font-medium hover:bg-gray-50 rounded cursor-pointer"
                                        @click="close"
                                        >
                                        <span>{{ item.day }}</span>
                                        <span>{{ item.hours }}</span>
                                        </div>
                                    </div>
                                    </template>
                                </CustomDropdown>
                                <div class="flex items-center gap-3">
                                    <span v-html="worldSvg" class="text-blue-600" ></span>
                                    <a
                                        :href="gbpData.website"
                                        class="text-blue-500 underline break-all"
                                        target="_blank"
                                        v-if="gbpData.website"
                                    >{{ gbpData.website }}</a>
                                    <span v-else class="text-gray-400">Website not available</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span v-html="phoneSvg" class="text-blue-600"></span>
                                    <span>{{ gbpData.phone || 'Phone not available' }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span v-html="cellSvg" class="text-blue-600"></span>
                                    <span>Send to your phone</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span v-html="activitySvg" class="text-blue-600"></span>
                                    <span>Your Maps Activity</span>
                                </div>
                            </div>
                        </div>

                        <!-- Example: add content for Reviews/About if needed -->
                        <div v-if="activeTab === '2'">
                            <div class="p-4 text-gray-500"></div>
                        </div>
                        <div v-if="activeTab === '3'" class="text-black flex flex-col gap-1">
                            <div class="text-xl font-bold">Description</div>
                            <div class="text-gray-500">{{ gbpData.description ?? "Description not available." }}</div>
                        </div>
                    </div>
                </div>
            </template>
        </DashboardCard>
    </div>
</template>
<script setup>
import { onMounted, ref, watch } from 'vue';
import loadGoogleMapsApi from '../../../utils/googleMapsLoader';
import DashboardCard from './DashboardCard.vue';
import StarRatingDisplay from '../svg/StarRatingDisplay.vue';
import CustomDropdown from './CustomDropdown.vue';
import { useRouter } from 'vue-router'
import { set } from 'nprogress';
const router = useRouter()

const shareSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M680-80q-50 0-85-35t-35-85q0-6 3-28L282-392q-16 15-37 23.5t-45 8.5q-50 0-85-35t-35-85q0-50 35-85t85-35q24 0 45 8.5t37 23.5l281-164q-2-7-2.5-13.5T560-760q0-50 35-85t85-35q50 0 85 35t35 85q0 50-35 85t-85 35q-24 0-45-8.5T598-672L317-508q2 7 2.5 13.5t.5 14.5q0 8-.5 14.5T317-452l281 164q16-15 37-23.5t45-8.5q50 0 85 35t35 85q0 50-35 85t-85 35Z'/></svg>`
const saveSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M200-120v-640q0-33 23.5-56.5T280-840h400q33 0 56.5 23.5T760-760v640L480-240 200-120Zm80-122 200-86 200 86v-518H280v518Zm0-518h400-400Z'/></svg>`
const directionSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M320-360h80v-120h140v100l140-140-140-140v100H360q-17 0-28.5 11.5T320-520v160ZM480-80q-15 0-29.5-6T424-104L104-424q-12-12-18-26.5T80-480q0-15 6-29.5t18-26.5l320-320q12-12 26.5-18t29.5-6q15 0 29.5 6t26.5 18l320 320q12 12 18 26.5t6 29.5q0 15-6 29.5T856-424L536-104q-12 12-26.5 18T480-80ZM320-320l160 160 320-320-320-320-320 320 160 160Zm160-160Z'/></svg>`
const mapSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M480-480q33 0 56.5-23.5T560-560q0-33-23.5-56.5T480-640q-33 0-56.5 23.5T400-560q0 33 23.5 56.5T480-480Zm0 294q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z'/></svg>`
const clockSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='m612-292 56-56-148-148v-184h-80v216l172 172ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-400Zm0 320q133 0 226.5-93.5T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 133 93.5 226.5T480-160Z'/></svg>`
const worldSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm-40-82v-78q-33 0-56.5-23.5T360-320v-40L168-552q-3 18-5.5 36t-2.5 36q0 121 79.5 212T440-162Zm276-102q20-22 36-47.5t26.5-53q10.5-27.5 16-56.5t5.5-59q0-98-54.5-179T600-776v16q0 33-23.5 56.5T520-680h-80v80q0 17-11.5 28.5T400-560h-80v80h240q17 0 28.5 11.5T600-440v120h40q26 0 47 15.5t29 40.5Z'/></svg>`
const phoneSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M798-120q-125 0-247-54.5T329-329Q229-429 174.5-551T120-798q0-18 12-30t30-12h162q14 0 25 9.5t13 22.5l26 140q2 16-1 27t-11 19l-97 98q20 37 47.5 71.5T387-386q31 31 65 57.5t72 48.5l94-94q9-9 23.5-13.5T670-390l138 28q14 4 23 14.5t9 23.5v162q0 18-12 30t-30 12Z'/></svg>`
const cellSvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='m680-320-56-56 62-64H480v-80h206l-62-64 56-56 160 160-160 160ZM280-40q-33 0-56.5-23.5T200-120v-720q0-33 23.5-56.5T280-920h400q33 0 56.5 23.5T760-840v160h-80v-40H280v480h400v-40h80v160q0 33-23.5 56.5T680-40H280Zm0-120v40h400v-40H280Zm0-640h400v-40H280v40Zm0 0v-40 40Zm0 640v40-40Z'/></svg>`
const nearBySvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M519-82v-80q42-6 81.5-23t74.5-43l58 58q-47 37-101 59.5T519-82Zm270-146-56-56q26-33 42-72.5t22-83.5h82q-8 62-30.5 115.5T789-228Zm8-292q-6-45-22-84.5T733-676l56-56q38 44 61.5 98T879-520h-82ZM439-82q-153-18-255.5-131T81-480q0-155 102.5-268T439-878v80q-120 17-199 107t-79 211q0 121 79 210.5T439-162v80Zm238-650q-36-27-76-44t-82-22v-80q59 5 113 27.5T733-790l-56 58ZM480-280q-58-49-109-105t-51-131q0-68 46.5-116T480-680q67 0 113.5 48T640-516q0 75-51 131T480-280Zm0-200q18 0 30.5-12.5T523-523q0-17-12.5-30T480-566q-18 0-30.5 13T437-523q0 18 12.5 30.5T480-480Z'/></svg>`;
const activitySvg = `<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 -960 960 960' fill='currentColor'><path d='M480-120q-138 0-240.5-91.5T122-440h82q14 104 92.5 172T480-200q117 0 198.5-81.5T760-480q0-117-81.5-198.5T480-760q-69 0-129 32t-101 88h110v80H120v-240h80v94q51-64 124.5-99T480-840q75 0 140.5 28.5t114 77q48.5 48.5 77 114T840-480q0 75-28.5 140.5t-77 114q-48.5 48.5-114 77T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z'/></svg>`;

const props = defineProps({
    address: String,
    name: String,
    reviewRoute:String
});
const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
const tabs = [
  { key: "1", label: "Overview" },
  { key: "2", label: "Reviews" },
  { key: "3", label: "About" }
]
const actions = [
  {
    name: "Directions",
    icon: directionSvg,
    action: openDirections
  },
  {
    name: "Save",
    icon: saveSvg,
    action: toggleSave
  },
  {
    name: "Nearby",
    icon: nearBySvg,
    action: searchNearby
  },
  {
    name: "Send to phone",
    icon: cellSvg,
    action: copyToClipboard
  },
  {
    name: "Share",
    icon: shareSvg,
    action: sharePlace
  }
]

const activeTab = ref("1")
const saved = ref(false)
const copied = ref(false)
const changeTab = (tabKey) => {
  activeTab.value = tabKey
  if (tabKey === "2" && props.reviewRoute) {
    router.push({ path: props.reviewRoute })
  }
}
function openDirections() {
  if (gbpData.value.address) {
    const url = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(gbpData.value.address)}`
    window.open(url, "_blank")
  }
}
function toggleSave() {
  saved.value = !saved.value
}
function searchNearby() {
  if (gbpData.value.address) {
    const url = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(gbpData.value.category || '')}+near+${encodeURIComponent(gbpData.value.address)}`
    window.open(url, "_blank")
  }
}
function copyToClipboard() {
  const text = gbpData.value.website || gbpData.value.address
  navigator.clipboard.writeText(text)
    .then(() => {
      copied.value = true
      setTimeout(() => { copied.value = false }, 1500)
    })
}
function sharePlace() {
  const shareData = {
    title: gbpData.value.name,
    text: gbpData.value.name + " on Google Maps",
    url: gbpData.value.website || `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(gbpData.value.name + ' ' + gbpData.value.address)}`
  }
  if (navigator.share) {
    navigator.share(shareData)
  } else {
    window.open(shareData.url, "_blank")
  }
}
const gbpData = ref({
  name: props.name,
  address: props.address,
  description:"",
  category: "",
  coverPhoto: "",
  rating: 0,
  reviews: 0,
  hours: "",
  website: "",
  phone: "",
  hours: "",
  isOpen: null,
  weekHours: [],
})

const loading = ref(true)
const error = ref(null)
// ------ FIXED getPlaceDetailsFromAddress -------
function getPlaceDetailsFromAddress(address) {
  return new Promise(async (resolve, reject) => {
    try {
      const google = await loadGoogleMapsApi(apiKey)
      const geocoder = new google.maps.Geocoder()
      geocoder.geocode({ address }, (results, status) => {
        if (status === 'OK' && results.length) {
            
          const location = results[0].geometry.location
          // Temp (invisible) map for PlacesService
          const tempDiv = document.createElement('div')
          const map = new google.maps.Map(tempDiv, { center: location, zoom: 15 })
          const service = new google.maps.places.PlacesService(map)
          service.nearbySearch({
            location,
            radius: 50,
            keyword: address
          }, (places, status2) => {
            if (status2 === 'OK' && places.length) {
              const placeId = places[0].place_id
              service.getDetails({
                placeId,
                fields: [
                  "name",
                  "photos",
                  "rating",
                  "user_ratings_total",
                  "opening_hours",
                  "website",
                  "formatted_phone_number",
                  "types",
                  "editorial_summary"
                ]
              }, (place, status3) => {
                if (status3 === 'OK' && place) {
                    console.log(place?.editorial_summary?.overview);
                    
                    // ---- Handle opening_hours fields safely ----
                    let hoursSummary = ""
                    let weekHoursSummary = []
                    let isOpenSummay = false

                    // Summary: try to get "Closes 12:00 AM" or similar
                    if (place.opening_hours && place.opening_hours.weekday_text) {
                    const now = new Date()
                    const todayIdx = now.getDay() === 0 ? 6 : now.getDay() - 1 // 0 is Sunday

                    // Try periods if available for close time, else fallback
                    if (
                        place.opening_hours.periods &&
                        place.opening_hours.periods[todayIdx] &&
                        place.opening_hours.periods[todayIdx].close
                    ) {
                        const closeObj = place.opening_hours.periods[todayIdx].close
                        // closeObj.time is in "HHMM" format, e.g., "0000", "1730"
                        const closeTime = closeObj.time
                        const hour = closeTime.slice(0, 2)
                        const min = closeTime.slice(2, 4)
                        const ampm =
                        parseInt(hour) >= 12
                            ? "PM"
                            : "AM"
                        const hour12 =
                        parseInt(hour) % 12 === 0 ? 12 : parseInt(hour) % 12
                        hoursSummary = `Closes ${hour12}:${min} ${ampm}`
                    } else if (place.opening_hours.weekday_text[todayIdx]) {
                        // Fallback: "Monday: 24 hours" etc.
                        hoursSummary = place.opening_hours.weekday_text[todayIdx].split(":").slice(1).join(":").trim()
                    } else {
                        hoursSummary = ""
                    }

                    // Weekhours
                    weekHoursSummary = place.opening_hours.weekday_text.map(str => {
                        const [day, ...rest] = str.split(":")
                        return { day, hours: rest.join(":").trim() }
                    })
                    }

                    // isOpen: safest to check opening_hours.open_now
                    if (place.opening_hours && typeof place.opening_hours.open_now === "boolean") {
                        isOpenSummay = place.opening_hours.open_now
                    }
                  resolve({
                    category: place.types?.[0] || "",
                    coverPhoto: place.photos?.[0]?.getUrl() || "",
                    rating: place.rating || 0,
                    reviews: place.user_ratings_total || 0,
                    hours: hoursSummary,
                    isOpen: isOpenSummay,
                    weekHours: weekHoursSummary,
                    website: place.website || "",
                    phone: place.formatted_phone_number || "",
                    description: place.editorial_summary?.overview || "",
                  })
                } else {
                  reject(new Error('No details found for place ID'))
                }
              })
            } else {
              reject(new Error('No nearby place found for this address'))
            }
          })
        } else {
          reject(new Error('Geocode failed for address'))
        }
      })
    } catch (e) {
      reject(e)
    }
  })
}

// --------- Fetch GBP Data and Update State ---------
async function fetchGBPData(name, address) {
  loading.value = true
  error.value = null
  try {
    const placeInfo = await getPlaceDetailsFromAddress(address)
    console.log("GBP Data:description", placeInfo.description);
    
    gbpData.value = {
        ...gbpData.value,
        category: placeInfo.category,
        coverPhoto: placeInfo.coverPhoto,
        rating: placeInfo.rating,
        reviews: placeInfo.reviews,
        hours: placeInfo.hours,
        website: placeInfo.website,
        phone: placeInfo.phone,
        isOpen: placeInfo.isOpen,
        weekHours: placeInfo.weekHours,
        description: placeInfo.description,
    }
  } catch (err) {
    error.value = err.message || "Could not fetch GBP info"
  } finally {
    loading.value = false
  }
}
// Fetch on mount or whenever props change
onMounted(() => fetchGBPData(props.name, props.address))
watch(() => [props.name, props.address], ([name, address]) => {
  fetchGBPData(name, address)
})
</script>