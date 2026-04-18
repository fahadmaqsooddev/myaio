<script setup>
import { ref, computed, reactive, onMounted, watch } from 'vue'
import TaskTable from './taskTable.vue'
import TaskModal from './taskModal.vue'
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue'
import LocationOverviewWrapper from '../../../common/LocationOverviewWrapper.vue'
import EyeOff from '../../../svg/EyeOff.vue'
import Notification from '../../../common/Notification.vue'
import { useBusinessStore } from '../../../../store/useBusinessStore'
import { useAuthStore } from '@/store/auth';

const GOOGLE_MAPS_API_KEY = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
const authStore = useAuthStore();

const businessStore = useBusinessStore()
const attributesList = ref([])
const isAttributesLoading = ref(false)
const coverTempUrl = ref('')
const logoTempUrl = ref('')
const gbpMedia = ref({
  items: [],
  coverUrl: '',
  logoUrl: '',
})

const isLoadingGBPData = ref(false)
const isGbpScoreLoading = ref(false)
const gbpApiData = ref(null)
const isMediaLoading = ref(false)
const isGbpConnected = computed(() =>
  authStore.user?.gbp_connected === true ||
  authStore.user?.gbp_connected === 1 ||
  authStore.user?.gbp_connected === 'true'
)
const gbpAccessToken = ref(null)
const pendingTasks = ref([])
const editingTasks = ref([])
const isTasksLoading = computed(() => isLoadingGBPData.value || isMediaLoading.value)
const coverFallbackUrl = ref('')
const logoFallbackUrl = ref('')


// ADD: fetch & cache the GBP access token
const fetchGBPAccessToken = async () => {
  if (!isGbpConnected.value) {
    console.log('GBP not connected, skipping token fetch')
    return null
  }

  try {
    const userId = authStore.user?.id
    if (!userId) {
      console.error('User ID not found')
      return null
    }

    const res = await fetch(`/api/gbp/get-access/${userId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    })

    if (!res.ok) throw new Error(`Failed to fetch GBP access token: ${res.status} ${res.statusText}`)

    const data = await res.json()
    if (data?.access_token) {
      localStorage.setItem('gbp_access_token', data.access_token)
      gbpAccessToken.value = data.access_token
      return data.access_token
    }
    return null
  } catch (err) {
    console.error('Error fetching GBP access token:', err)
    return null
  }
}

// Add notification state
const notification = reactive({
  show: false,
  message: "",
  type: "info",
})

const showNotification = (message, type = "info") => {
  notification.message = message
  notification.type = type
  notification.show = true
}

const closeNotification = () => {
  notification.show = false
}

const firstBusiness = computed(() => {
  return (businessStore.businesses && businessStore.businesses[0]) || {}
})

const pageHeader = reactive({
  business: {
    name: authStore.user.business_name,
    verified: false
  }
})

function formatBusinessAddress(business) {
  if (!business || !business.storefrontAddress) return authStore?.user.business_address
  const addr = business.storefrontAddress
  const parts = []
  if (addr.addressLines && addr.addressLines.length > 0) parts.push(...addr.addressLines)
  if (addr.locality) parts.push(addr.locality)
  if (addr.administrativeArea) parts.push(addr.administrativeArea)
  if (addr.postalCode) parts.push(addr.postalCode)
  if (addr.regionCode) parts.push(addr.regionCode)
  return parts.length > 0 ? parts.join(', ') : '---'
}

// Title / Address / Verified (computed like the Posts page)
const headerTitle = computed(() => firstBusiness.value?.title || pageHeader.business.name)
const headerAddress = computed(() => formatBusinessAddress(firstBusiness.value))
const headerVerified = computed(() => {
  const fb = firstBusiness.value || {}
  const metaStatus = fb?.metadata?.verification?.status
  if (metaStatus) return metaStatus === 'VERIFIED'
  if (typeof fb?.verified === 'boolean') return fb.verified
  return pageHeader.business.verified
})



onMounted(async () => {
  businessStore.loadFromCache()

  if (isGbpConnected.value) {
    gbpAccessToken.value = localStorage.getItem('gbp_access_token') || null
    if (!gbpAccessToken.value) {
      await fetchGBPAccessToken()
    }
  }

  if (isGbpConnected.value && firstBusiness.value?.name?.startsWith('locations/')) {
    await fetchGBPDetails()
  }
})


watch(
  () => [firstBusiness.value?.name, gbpAccessToken.value],
  async ([locName, token]) => {
    if (isGbpConnected.value && token && locName?.startsWith('locations/')) {
      await fetchGBPDetails()
    }
  }
)


const tasks = [
  { iconType: 'description', type: 'title' },
  { iconType: 'social', type: 'phone' },
  { iconType: 'pin', type: 'address' },
  { iconType: 'attributes', type: 'attributes' },
  { iconType: 'description', type: 'description' },
  { iconType: 'logo', type: 'logo' },
  { iconType: 'calendar', type: 'date' },
  { iconType: 'website', type: 'website' },
  { iconType: 'gallery', type: 'coverImage' },
]

const BASE_LABELS = {
  title: 'Business Title',
  phone: 'Phone Number',
  address: 'Business Address',
  attributes: 'Attributes',
  description: 'Profile Description',
  logo: 'Business Logo',
  date: 'Opening Date',
  website: 'Website URL',
  coverImage: 'Cover Image',
}

const hasTitle = d => !!d?.title?.trim()
const hasPhone = d => !!d?.phoneNumbers?.primaryPhone
const hasAddress = d => {
  const a = d?.storefrontAddress
  if (!a) return false
  return !!(
    (a.addressLines && a.addressLines.length) ||
    a.locality || a.administrativeArea || a.postalCode || a.regionCode
  )
}
const hasDescription = d => !!d?.profile?.description?.trim()
const hasOpeningDate = d => !!d?.openInfo?.openingDate
const hasWebsite = d => !!d?.websiteUri

const hasLogo = _ => !!gbpMedia.value.logoUrl
const hasCoverImage = _ => !!gbpMedia.value.coverUrl

const showModal = ref(false)
const activeModal = ref(null)
const selectedEditingRow = ref(null)
const selectedPendingRow = ref(null)
// Change this to a generic loading state name
const isSaving = ref(false)



function computeTaskBuckets(d) {
  const presence = {
    title: hasTitle(d),
    phone: hasPhone(d),
    address: hasAddress(d),
    attributes: false,
    description: hasDescription(d),
    logo: hasLogo(d),
    date: hasOpeningDate(d),
    website: hasWebsite(d),
    coverImage: hasCoverImage(d),
  }

  const missing = []
  const hasData = []

  for (const t of tasks) {
    (presence[t.type] ? hasData : missing).push(t)
  }
  return { missing, hasData }
}


async function fetchGBPDetails() {
  try {
    isLoadingGBPData.value = true
    isGbpScoreLoading.value = true

    // ensure we have a token
    let token = gbpAccessToken.value || localStorage.getItem('gbp_access_token')
    if (!token && isGbpConnected.value) {
      token = await fetchGBPAccessToken()
    }
    if (!token) {
      console.error('No GBP access token available')
      return
    }

    const fb = firstBusiness.value || {}
    const locationId = fb.name?.split('/')[1]
    if (!locationId) {
      console.error('No valid location ID found')
      return
    }

    const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${locationId}?readMask=name,phoneNumbers,profile,regularHours,relationshipData,serviceArea,serviceItems,storeCode,storefrontAddress,title,websiteUri,metadata,openInfo,latlng,adWordsLocationExtensions,labels,languageCode`

    const response = await fetch(url, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    })

    if (!response.ok) throw new Error(`HTTP ${response.status}`)

    const data = await response.json()
    gbpApiData.value = data
    await fetchLocationMedia()
    const { missing, hasData } = computeTaskBuckets(data)
    pendingTasks.value = missing.map(t => ({
      ...t,
      task: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
      action: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
    }))
    editingTasks.value = hasData.map(t => ({
      ...t,
      task: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
      action: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
    }))
  } catch (error) {
    console.error('Failed to fetch GBP details:', error)
  } finally {
    isLoadingGBPData.value = false
    isGbpScoreLoading.value = false
  }
}


async function fetchLocationMedia() {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) return
  isMediaLoading.value = true

  const { id, accountId } = getLocationResourceAndId()
  if (!accountId) {
    console.warn('Missing _gbpAccountId on business — cannot fetch media.')
    isMediaLoading.value = false
    return
  }

  const url = `https://mybusiness.googleapis.com/v4/${accountId}/locations/${id}/media`
  let res
  try {
    res = await fetch(url, {
      method: 'GET',
      headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
    })
  } catch (e) {
    console.error('Media fetch failed (network):', e)
    isMediaLoading.value = false
    return
  }

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    console.error('Media fetch failed:', res.status, err)
    isMediaLoading.value = false
    return
  }

  const data = await res.json().catch(() => ({}))
  const mediaItems = data?.mediaItems || []

  // Pick best usable URL for previews
  const pickUrl = (m) => m?.sourceUrl || m?.googleUrl || m?.thumbnailUrl || ''
  // COVER
  const coverItem = mediaItems.find(
    m => m?.locationAssociation?.category === 'COVER'
  )

  // LOGO: Google sometimes returns 'PROFILE' for the profile photo, and 'LOGO' for explicit logo uploads.
  const logoItem = mediaItems.find(
    m => m?.locationAssociation?.category === 'LOGO' || m?.locationAssociation?.category === 'PROFILE'
  )

  gbpMedia.value.items = mediaItems
  gbpMedia.value.coverUrl = coverItem ? pickUrl(coverItem) : ''
  gbpMedia.value.logoUrl = logoItem ? pickUrl(logoItem) : ''
  gbpMedia.value.coverThumb = coverItem?.thumbnailUrl || ''
  gbpMedia.value.logoThumb = logoItem?.thumbnailUrl || ''

  // Seed uploader previews in the modal props
  coverTempUrl.value = gbpMedia.value.coverUrl || ''
  logoTempUrl.value = gbpMedia.value.logoUrl || ''
  coverFallbackUrl.value = gbpMedia.value.coverThumb || ''
  logoFallbackUrl.value = gbpMedia.value.logoThumb || ''
  isMediaLoading.value = false
}



const ACTION_LABELS = {
  title: 'Title',
  phone: 'Phone Number',
  address: 'Business Address',
  attributes: 'Attributes',
  description: 'Profile Description',
  logo: 'Business Logo',
  date: 'Opening Date',
  website: 'Website URL',
  coverImage: 'Cover Image',
}

function openModal(type) {
  activeModal.value = type
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  activeModal.value = null
  // Reset loading state when modal closes
  isSaving.value = false
}

// ======================== calling all the api's ==================================//

async function handleSave(payload) {
  try {
    if (!payload || !payload.type) return

    if (payload.type === 'validation-error') {
      showNotification(payload.message, "error")
      return
    }

    // --------------  OPENING DATE--------------------//
    if (payload.type === 'date') {
      console.log('Received opening date data:', payload.data)
      isSaving.value = true

      try {
        const openingDate = buildOpeningDatePayload(payload.data)
        await patchOpeningDate(openingDate)
        showNotification("Opening date updated successfully!", "success")
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        showNotification(error.message || "Failed to update opening date", "error")
        throw error
      }
    }

    //------------------- WEBISTE URL -------------------//
    if (payload.type === 'website') {
      console.log('Received website URL data:', payload.data)
      isSaving.value = true

      try {
        await patchWebsiteUrl(payload.data.url)
        showNotification("Website URL updated successfully!", "success")
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        showNotification(error.message || "Failed to update website URL", "error")
        throw error
      }
    }

    // ------------------- fetching the attributes list ------------------- //
    if (payload.type === 'fetchAttributes') {
      try {
        isAttributesLoading.value = true
        const attributesData = await fetchAttributes()
        attributesList.value = attributesData
        console.log('Fetched attributes and stored in attributesList:', attributesData)
        return
      } catch (error) {
        showNotification(error.message || "Failed to fetch attributes", "error")
        return
      } finally {
        isAttributesLoading.value = false
      }
    }

    // ------------------- updating the attributes  ------------------- //
    if (payload.type === 'attributesUpdate') {
      try {
        isSaving.value = true
        await updateAttributes(payload.data)
        showNotification("Attributes updated successfully!", "success")
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to update attributes", "error")
        return
      }
    }

    // ------------- profile description -----------------------------//
    if (payload.type === 'profileUpdate') {
      try {
        isSaving.value = true
        await updateProfile(payload.data)
        showNotification("Profile description updated successfully!", "success")
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to update profile description", "error")
        return
      }
    }

    // ------------- update business address -----------------------------//
    if (payload.type === 'address') {
      try {
        isSaving.value = true

        const storefrontAddress = buildStorefrontAddressPayload(payload.data)
        await patchStorefrontAddress(storefrontAddress)
        showNotification('Address updated successfully!', 'success')
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || 'Failed to update address', 'error')
        return
      }
    }


    // ------------- update title-----------------------------//
    if (payload.type === 'title') {
      try {
        isSaving.value = true
        await patchBusinessTitle(payload.data.title)
        showNotification("Business title updated successfully!", "success")

        // Update local cache/UI
        try {
          if (businessStore.businesses?.[0]) {
            businessStore.businesses[0].title = payload.data.title
          }
        } catch { }

        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to update business title", "error")
        return
      }
    }

    // ------------- update phone number -----------------------------//
    if (payload.type === 'phone') {
      try {
        isSaving.value = true
        await patchBusinessPhone(payload.data.phone, { clearAdditional: true })
        showNotification("Phone number updated successfully!", "success")

        // update local cache/UI
        try {
          if (businessStore.businesses?.[0]) {
            businessStore.businesses[0].primaryPhone = payload.data.phone
          }
        } catch { }

        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to update phone number", "error")
        return
      }
    }

    // ------------- update cover image -----------------------------//
    if (payload.type === 'uploadTempImage') {
      try {
        isSaving.value = true

        const formData = new FormData()
        formData.append('image', payload.data)

        const res = await fetch('https://myaio-web.com/api/upload-image', {
          method: 'POST',
          body: formData
        })

        if (!res.ok) {
          throw new Error(`Image upload failed: ${res.statusText}`)
        }

        const data = await res.json()

        if (!data?.success || !data?.image_url) {
          throw new Error('Image upload failed: Invalid response')
        }

        coverTempUrl.value = data.image_url

        showNotification("Image uploaded successfully!", "success")
        isSaving.value = false
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to upload image", "error")
        return
      }
    }

    if (payload.type === 'coverImage') {
      try {
        isSaving.value = true

        const body = {
          mediaFormat: 'PHOTO',
          locationAssociation: { category: 'COVER' },
          sourceUrl: payload.data.url  // Use the pre-uploaded URL
        }

        await uploadCoverImage(body)
        showNotification("Cover image saved successfully!", "success")
        await fetchLocationMedia()
        const { missing, hasData } = computeTaskBuckets(gbpApiData.value || {})
        pendingTasks.value = missing.map(t => ({
          ...t,
          task: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
          action: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
        }))
        editingTasks.value = hasData.map(t => ({
          ...t,
          task: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
          action: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
        }))
        // seed modal preview values from live media (in case user re-opens)
        coverTempUrl.value = gbpMedia.value.coverUrl || coverTempUrl.value
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to save cover image", "error")
        return
      }
    }


    // ------------- upload  LOGO image -----------------------------//
    if (payload.type === 'uploadTempLogoImage') {
      try {
        isSaving.value = true

        const formData = new FormData()
        formData.append('image', payload.data)

        const res = await fetch('https://myaio-web.com/api/upload-image', {
          method: 'POST',
          body: formData
        })

        if (!res.ok) {
          throw new Error(`Image upload failed: ${res.statusText}`)
        }

        const data = await res.json()

        if (!data?.success || !data?.image_url) {
          throw new Error('Image upload failed: Invalid response')
        }

        logoTempUrl.value = data.image_url

        showNotification("Logo uploaded successfully!", "success")
        isSaving.value = false
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to upload logo", "error")
        return
      }
    }

    if (payload.type === 'logoImage') {
      try {
        isSaving.value = true

        const body = {
          mediaFormat: 'PHOTO',
          locationAssociation: { category: 'LOGO' },
          sourceUrl: payload.data.url
        }

        await uploadCoverImage(body)
        showNotification("Logo saved successfully!", "success")
        await fetchLocationMedia()
        const { missing, hasData } = computeTaskBuckets(gbpApiData.value || {})
        pendingTasks.value = missing.map(t => ({
          ...t,
          task: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
          action: `Add ${BASE_LABELS[t.type] ?? 'Item'}`,
        }))
        editingTasks.value = hasData.map(t => ({
          ...t,
          task: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
          action: `Edit ${BASE_LABELS[t.type] ?? 'Item'}`,
        }))
        logoTempUrl.value = gbpMedia.value.logoUrl || logoTempUrl.value
        isSaving.value = false
        closeModal()
        return
      } catch (error) {
        isSaving.value = false
        showNotification(error.message || "Failed to save logo", "error")
        return
      }
    }




    showNotification("Changes saved successfully!", "success")
    closeModal()
  } catch (err) {
    console.error('Error saving data:', err)
    if (err.message && !err.message.includes('Opening date')) {
      showNotification("An error occurred while saving", "error")
    }
    isSaving.value = false
  }
}

//========================== Opening Date ===========================================//

// Map month labels -> 1..12 (only needed if your modal sends month names)
const MONTHS_MAP = {
  January: 1, February: 2, March: 3, April: 4, May: 5, June: 6,
  July: 7, August: 8, September: 9, October: 10, November: 11, December: 12
}

function normalizeMonth(m) {
  if (!m) return undefined
  const n = parseInt(m, 10)
  if (!Number.isNaN(n) && n >= 1 && n <= 12) return n
  return MONTHS_MAP[m] || undefined
}

function buildOpeningDatePayload(opening) {
  const year = parseInt(opening?.year, 10)
  const month = normalizeMonth(opening?.month)
  const day = opening?.day ? parseInt(opening.day, 10) : undefined

  if (!year || isNaN(year) || year < 1900 || year > 2100) throw new Error('Please provide a valid year (e.g., 2022).')
  if (!month) throw new Error('Please select a valid month.')
  if (day && (day < 1 || day > 31)) throw new Error('Please select a valid day (1–31) or leave it empty.')

  const openingDate = { year, month }
  if (day) openingDate.day = day
  return openingDate
}

function getLocationResourceAndId() {
  const resource = firstBusiness.value?.name
  if (!resource || !resource.startsWith('locations/')) {
    throw new Error('No valid location selected.')
  }

  const accountId = firstBusiness.value._gbpAccountId
  console.log(accountId, 'account id')

  const id = resource.split('/')[1]
  return { resource, id, accountId }
}

async function patchOpeningDate(openingDate) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { resource, id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=openInfo.openingDate`

  const res = await fetch(url, {
    method: 'PATCH',
    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
    body: JSON.stringify({ name: resource, openInfo: { openingDate } })
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    console.error('Opening date PATCH failed:', res.status, err)

    // Provide user-friendly error messages
    let errorMessage = 'Failed to update opening date.'
    if (res.status === 401) {
      errorMessage = 'Authentication failed. Please reconnect your Google account.'
    } else if (res.status === 403) {
      errorMessage = 'Permission denied. Please check your Google Business Profile access.'
    } else if (err?.error?.message) {
      errorMessage = err.error.message
    }

    throw new Error(errorMessage)
  }

  const updated = await res.json().catch(() => ({}))

  try {
    if (businessStore.businesses?.[0]) {
      businessStore.businesses[0].openInfo = businessStore.businesses[0].openInfo || {}
      businessStore.businesses[0].openInfo.openingDate = openingDate
    }
  } catch { }

  return updated
}

//========================== Opening Date ===========================================//


//========================== Website Url ===========================================//

async function patchWebsiteUrl(websiteUrl) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { resource, id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=websiteUri`

  const res = await fetch(url, {
    method: 'PATCH',
    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
    body: JSON.stringify({ websiteUri: websiteUrl })
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    console.error('Website URL PATCH failed:', res.status, err)

    let errorMessage = 'Failed to update website URL.'
    if (res.status === 401) {
      errorMessage = 'Authentication failed. Please reconnect your Google account.'
    } else if (res.status === 403) {
      errorMessage = 'Permission denied. Please check your Google Business Profile access.'
    } else if (err?.error?.message) {
      errorMessage = err.error.message
    }

    throw new Error(errorMessage)
  }

  const updated = await res.json().catch(() => ({}))

  try {
    if (businessStore.businesses?.[0]) {
      businessStore.businesses[0].websiteUri = websiteUrl
    }
  } catch { }

  return updated
}

//========================== Website Url ===========================================//

//========================== Attributes ===========================================//

async function fetchAttributes() {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { resource, id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/attributes?parent=locations/${id}`

  const res = await fetch(url, {
    method: 'GET',
    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' }
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    console.error('Attributes fetch failed:', res.status, err)

    let errorMessage = 'Failed to fetch attributes.'
    if (res.status === 401) {
      errorMessage = 'Authentication failed. Please reconnect your Google account.'
    } else if (res.status === 403) {
      errorMessage = 'Permission denied. Please check your Google Business Profile access.'
    } else if (err?.error?.message) {
      errorMessage = err.error.message
    }

    throw new Error(errorMessage)
  }

  const data = await res.json().catch(() => ({}))
  return data.attributeMetadata || []
}


async function updateAttributes({ attributes, mask }) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}/attributes?attributeMask=${encodeURIComponent(mask)}`

  const body = {
    name: `locations/${id}/attributes`,
    attributes
  }

  const res = await fetch(url, {
    method: 'PATCH',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(body)
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let msg = 'Failed to update attributes.'
    if (res.status === 401) msg = 'Authentication failed. Please reconnect your Google account.'
    else if (res.status === 403) msg = 'Permission denied. Please check your Google Business Profile access.'
    else if (err?.error?.message) msg = err.error.message
    throw new Error(msg)
  }
  return res.json().catch(() => ({}))
}


//========================== Attributes ===========================================//

//========================== Profile description ===========================================//


async function updateProfile(body) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { resource, id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=profile`

  const res = await fetch(url, {
    method: 'PATCH',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      ...body
    })
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let msg = 'Failed to update profile description.'
    if (res.status === 401) msg = 'Authentication failed. Please reconnect your Google account.'
    else if (res.status === 403) msg = 'Permission denied. Please check your Google Business Profile access.'
    else if (err?.error?.message) msg = err.error.message
    throw new Error(msg)
  }

  try {
    if (businessStore.businesses?.[0]) {
      businessStore.businesses[0].profile = businessStore.businesses[0].profile || {}
      businessStore.businesses[0].profile.description = body?.profile?.description || ''
    }
  } catch { }

  return res.json().catch(() => ({}))
}

//========================== Profile description ===========================================//


//========================== business address ===========================================//

function buildStorefrontAddressPayload(addr) {
  const addressLines = [addr.address1 || '', addr.address2 || ''].filter(Boolean)

  const storefrontAddress = {
    regionCode: addr.country || 'US',
    locality: addr.city || '',
    postalCode: addr.postcode || '',
    addressLines,
  }

  if (addr.state) storefrontAddress.administrativeArea = addr.state
  return storefrontAddress
}

async function patchStorefrontAddress(storefrontAddress) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=storefrontAddress`

  const res = await fetch(url, {
    method: 'PATCH',
    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
    body: JSON.stringify({ storefrontAddress })
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let msg = 'Failed to update address.'
    if (res.status === 401) msg = 'Authentication failed. Please reconnect your Google account.'
    else if (res.status === 403) msg = 'Permission denied. Please check your Google Business Profile access.'
    else if (err?.error?.message) msg = err.error.message
    throw new Error(msg)
  }

  const updated = await res.json().catch(() => ({}))

  // Update local cache/UI optimistically
  try {
    if (businessStore.businesses?.[0]) {
      businessStore.businesses[0].storefrontAddress = updated.storefrontAddress || storefrontAddress
    }
  } catch { }

  return updated
}


//========================== business address ===========================================//


//========================== update title  ===========================================//


async function patchBusinessTitle(newTitle) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=title`

  const res = await fetch(url, {
    method: 'PATCH',
    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
    body: JSON.stringify({ title: newTitle })
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let msg = 'Failed to update business title.'
    if (res.status === 401) msg = 'Authentication failed. Please reconnect your Google account.'
    else if (res.status === 403) msg = 'Permission denied. Please check your Google Business Profile access.'
    else if (err?.error?.message) msg = err.error.message
    throw new Error(msg)
  }

  return res.json().catch(() => ({}))
}

//========================== update title  ===========================================//

//========================== phone number  ===========================================//

async function patchBusinessPhone(newPhone, { clearAdditional = false } = {}) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { id } = getLocationResourceAndId()
  const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${id}?updateMask=phoneNumbers`

  const trimmed = (newPhone || '').trim()
  // very light E.164 guard (international format)
  if (!/^\+\d{6,15}$/.test(trimmed)) {
    throw new Error('Enter a valid E.164 phone, e.g. +14155551212')
  }

  // Use existing additional phones unless caller explicitly clears them
  const existingAdditional =
    clearAdditional
      ? []
      : (firstBusiness.value?.phoneNumbers?.additionalPhones ??
        firstBusiness.value?.additionalPhones ?? // legacy/local shape
        [])

  const body = {
    phoneNumbers: {
      primaryPhone: trimmed,
      additionalPhones: existingAdditional
    }
  }

  const res = await fetch(url, {
    method: 'PATCH',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(body)
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let msg = 'Failed to update phone number.'
    if (res.status === 401) msg = 'Authentication failed. Please reconnect your Google account.'
    else if (res.status === 403) msg = 'Permission denied. Please check your Google Business Profile access.'
    else if (err?.error?.message) msg = err.error.message
    throw new Error(msg)
  }

  const updated = await res.json().catch(() => ({}))

  // keep local cache in sync
  try {
    if (businessStore.businesses?.[0]) {
      const b = businessStore.businesses[0]
      b.phoneNumbers = b.phoneNumbers || {}
      b.phoneNumbers.primaryPhone = trimmed
      if (Array.isArray(existingAdditional)) {
        b.phoneNumbers.additionalPhones = existingAdditional
      }
      // optional: preserve old `primaryPhone` for older UI reads
      b.primaryPhone = trimmed
    }
  } catch { }

  return updated
}

//========================== phone number  ===========================================//


//========================== cover image  ===========================================//


async function uploadTempImage(file) {
  if (!file) throw new Error('No file provided')

  const formData = new FormData()
  formData.append('image', file)

  const res = await fetch('https://myaio-web.com/api/upload-image', {
    method: 'POST',
    body: formData
  })

  if (!res.ok) {
    throw new Error(`Image upload failed: ${res.statusText}`)
  }

  const data = await res.json()

  if (!data?.success || !data?.image_url) {
    throw new Error('Image upload failed: Invalid response')
  }

  return data.image_url
}

async function uploadCoverImage(body) {
  const token = localStorage.getItem('gbp_access_token')
  if (!token) throw new Error('Missing Google access token. Please reconnect your account.')

  const { id, accountId } = getLocationResourceAndId()
  const url = `https://mybusiness.googleapis.com/v4/${accountId}/locations/${id}/media`

  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(body)
  })

  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    let errorMessage = 'Failed to upload cover image.'

    if (err?.error?.details?.[0]?.errorDetails?.[0]) {
      const errorDetail = err.error.details[0].errorDetails[0]
      errorMessage = errorDetail.message || errorMessage
    } else if (res.status === 401) {
      errorMessage = 'Authentication failed. Please reconnect your Google account.'
    } else if (res.status === 403) {
      errorMessage = 'Permission denied. Please check your Google Business Profile access.'
    } else if (err?.error?.message) {
      errorMessage = err.error.message
    }

    throw new Error(errorMessage)
  }

  return res.json()
}

//========================== cover image  ===========================================//


</script>

<template>
  <div>
    <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
      <template #header>
        <LocationOverviewWrapper :address="headerAddress" :title="headerTitle" :is-verified="headerVerified"
          class="text-white" />
      </template>

      <template #content>
        <div class="w-full pb-4">
          <!-- Top bar -->
          <!-- <div class="flex flex-col justify-start items-start lg:flex-row lg:justify-between lg:items-center">
            <div class="gap-1">
              <div class="font-semibold text-[14px] sm:text-[16px] text-white mb-1">Business Assistant</div>
              <div class="text-white text-[11px] sm:text-[13px] flex items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 24 24" class="text-yellow-400">
                  <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.12" />
                  <path d="M12 8v4m0 4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                You have <span class="font-semibold text-white">{{ tasks.length }}</span> pending tasks
                <div class="mt-3"></div>
              </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
              <div class="flex items-center gap-2 text-white/60 text-[11px] sm:text-[12px] mr-2">
                <EyeOff :slash="true" :size="16" />
                <span>Last refreshed: {{ lastRefreshedText }}</span>
              </div>

              <button
                class="flex items-center gap-1 bg-[#111318] text-white/80 border border-[#22252c] px-3 py-1.5 rounded hover:bg-[#23252c] text-[11px] sm:text-[12px] font-medium"
                @click="refreshTasksTimestamp"
              >
                <svg width="14" height="14" viewBox="0 0 24 24" class="text-white/80">
                  <path d="M12 5v2m0 10v2m7-7h2M3 12H1m15.364-6.364l1.414 1.414M6.222 17.778l-1.414 1.414m12.728 0l-1.414-1.414M6.222 6.222 4.808 4.808"
                        stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                </svg>
                <span>Refresh Tasks</span>
              </button>

              <button class="flex items-center gap-1 bg-[#111318] text-white/80 border border-[#22252c] px-3 py-1.5 rounded hover:bg-[#23252c] text-[11px] sm:text-[12px] font-medium">
                <span>Filter by</span>
                <svg width="14" height="14" viewBox="0 0 24 24">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                </svg>
              </button>

              <button class="flex items-center gap-1 bg-[#111318] text-white/80 border border-[#22252c] px-3 py-1.5 rounded hover:bg-[#23252c] text-[11px] sm:text-[12px] font-medium">
                <span>Bulk actions</span>
                <svg width="14" height="14" viewBox="0 0 24 24">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                </svg>
              </button>

              <button class="bg-[#17cc60] hover:bg-[#13b555] text-white font-semibold px-4 sm:px-5 py-2 rounded-lg transition text-[11px] sm:text-[13px] flex items-center gap-2 w-full sm:w-auto justify-center">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M6 12l3 3 9-9" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Deploy all changes</span>
              </button>
            </div>
          </div> -->
          <div class="flex flex-col">
            <div class="my-6">
              <div class="font-semibold text-[18px] mb-2 text-white">
                Pending Tasks
              </div>
              <TaskTable :tasks="pendingTasks" :business-name="headerTitle" :business-address="headerAddress"
                :is-loading="isTasksLoading" :skeleton-rows="6" @action-click="openModal"
                @row-hover="selectedPendingRow = $event" :selectedRow="selectedPendingRow" />
            </div>
            <div class=" font-semibold text-[18px] mb-2 text-white">
              Edit Tasks
            </div>
            <TaskTable :tasks="editingTasks" :business-name="headerTitle" :business-address="headerAddress"
              :is-loading="isTasksLoading" :skeleton-rows="6" @action-click="openModal"
              @row-hover="selectedEditingRow = $event" :selectedRow="selectedEditingRow" />
          </div>

        </div>
      </template>
    </OverlappingContentWrapper>

    <!-- Modal - Pass the generic loading state -->
    <TaskModal v-if="showModal" :modalType="activeModal" :gmapsKey="GOOGLE_MAPS_API_KEY" @close="closeModal"
      @save="handleSave" :isLoading="isSaving" :attributes="attributesList" :attributes-loading="isAttributesLoading"
      :profile-description="firstBusiness?.profile?.description || ''"
      :initial-address="firstBusiness?.storefrontAddress || null" :initial-title="firstBusiness?.title || ''"
      :initial-phone="firstBusiness?.phoneNumbers?.primaryPhone || firstBusiness?.primaryPhone || ''"
      :temp-cover-url="coverTempUrl" :temp-logo-url="logoTempUrl" :cover-fallback-url="coverFallbackUrl"
      :logo-fallback-url="logoFallbackUrl" :initial-website="gbpApiData?.websiteUri || firstBusiness?.websiteUri || ''"
      :initial-opening-date="firstBusiness?.openInfo?.openingDate || null" />

    <!-- Notification Component -->
    <Notification :show="notification.show" :message="notification.message" :type="notification.type"
      @close="closeNotification" />
  </div>
</template>