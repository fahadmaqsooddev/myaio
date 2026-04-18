<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch, reactive } from 'vue';
import { useAuthStore } from '../../../store/auth';
import { useBusinessStore } from '../../../store/useBusinessStore';
import axios from 'axios';
import { useRouter } from 'vue-router'
import Notification from '../../common/Notification.vue'

/** ===================== Props / Emits ===================== */
const props = defineProps({
  visible: { type: Boolean, required: true },     // controls modal open/close
  modelValue: { type: Object, required: true },   // selected profiles (unchanged)
});
const emit = defineEmits(['update:modelValue', 'close']);

/** ===================== Modal (inline) ===================== */
// mirror previous Modal defaults/look
const isVisible = ref(props.visible);
const zIndex = 1000;
const sizeClass = 'max-w-6xl'; // same as size="6xl"

watch(() => props.visible, (val) => {
  isVisible.value = val;
  document.body.style.overflow = val ? 'hidden' : '';
});

const closeModal = () => {
  isVisible.value = false;
  emit('close');
};

const handleBackdropClick = (e) => {
  if (e.target === e.currentTarget) closeModal();
};

const handleEscapeKey = (e) => {
  if (e.key === 'Escape' && isVisible.value) closeModal();
};

onMounted(() => document.addEventListener('keydown', handleEscapeKey));
onBeforeUnmount(() => {
  document.removeEventListener('keydown', handleEscapeKey);
  document.body.style.overflow = '';
});

/** ===================== Business picker logic (unchanged) ===================== */
const GBP_API_URL = 'https://mybusinessaccountmanagement.googleapis.com/v1/accounts';
const GBP_LOCATIONS_API_URL = 'https://mybusinessbusinessinformation.googleapis.com/v1';

const gbpAccounts = ref([]);
const gbpLoading = ref(false);
const businesses = ref([]);
const locationsLoading = ref(false);
const businessStore = useBusinessStore();
businessStore.loadFromCache();
const selectedBusinessId = ref(null);
const saving = ref(false);

const router = useRouter()
const authStore = useAuthStore();

console.log('AUthstore:', authStore.user);

const isGbpConnected = computed(() => {
  return authStore.user.gbp_connected === true || authStore.user.gbp_connected === 1;
});

const accountIndex = computed(() =>
  Object.fromEntries((gbpAccounts.value || []).map(a => [a.name, a]))
);

function getAccountData(accountId) {
  return accountIndex.value?.[accountId] || null;
}
function getAccountName(accountId) {
  const acc = getAccountData(accountId);
  return acc ? acc.accountName || accountId : accountId;
}

const getGbpToken = () => gbpAccessToken.value
const hasGbpToken = computed(() => !!gbpAccessToken.value)

const notification = reactive({ show: false, message: "", type: "info" })
const showNotification = (message, type = "info") => { notification.message = message; notification.type = type; notification.show = true }
const closeNotification = () => { notification.show = false }

const gbpAccessToken = ref(localStorage.getItem('gbp_access_token') || '')

async function fetchGbpAccessToken() {
  if (!isGbpConnected.value) return null

  const userId = authStore.user?.id
  const appToken = authStore.token
  if (!userId || !appToken) return null

  try {
    const res = await fetch(`/api/gbp/get-access/${userId}`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${appToken}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    })
    if (!res.ok) throw new Error(await res.text())
    const data = await res.json()

    const accessToken = data?.access_token || ''
    if (accessToken) {
      localStorage.setItem('gbp_access_token', accessToken)
      gbpAccessToken.value = accessToken
    }
    return accessToken
  } catch (e) {
    console.error('Failed to fetch GBP access token:', e)
    return null
  }
}

async function loadGbpAccounts(token) {
  if (!isGbpConnected.value) return
  const useToken = token || getGbpToken()
  if (!useToken) return
  try {
    gbpLoading.value = true
    const res = await fetch(GBP_API_URL, { headers: { Authorization: `Bearer ${useToken}` } })
    if (!res.ok) throw new Error(await res.text())
    const data = await res.json()
    gbpAccounts.value = data.accounts || []
  } catch (e) {
    console.error('Failed to load GBP accounts:', e)
  } finally {
    gbpLoading.value = false
  }
}

async function loadGbpLocations(accountId) {
  const token = getGbpToken()
  if (!token) return;

  try {
    locationsLoading.value = true;
    const readMask =
      'name,store_code,title,phone_numbers,categories,storefront_address,website_uri,regular_hours,open_info,metadata,labels,language_code';

    let allLocations = [];
    let pageToken = null;

    do {
      const url = new URL(`${GBP_LOCATIONS_API_URL}/${accountId}/locations`);
      url.searchParams.set('pageSize', 100);
      url.searchParams.set('readMask', readMask);
      if (pageToken) url.searchParams.set('pageToken', pageToken);

      const res = await fetch(url.toString(), { headers: { Authorization: `Bearer ${token}` }, });
      if (!res.ok) throw new Error(await res.text());
      const data = await res.json();

      allLocations = allLocations.concat(data.locations || []);
      pageToken = data.nextPageToken || null;
    } while (pageToken);

    const accObj = getAccountData(accountId);

    businesses.value = allLocations.map(function (location, index) {
      var website = location.websiteUri || location.website_uri || null;
      var websiteDomain = extractDomain(website);
      var allowed = projectDomain.value && websiteDomain && (websiteDomain === projectDomain.value);

      var businessData = {
        id: accountId + '_' + (index + 1),
        name: location.title || 'Unnamed Business',
        address:
          formatAddress(location.storefrontAddress || location.storefront_address) ||
          'Address not provided',
        account: getAccountName(accountId),
        accountId: accountId,
        accountData: accObj,
        website: website,
        websiteDomain: websiteDomain,
        googleMapsUrl: getGoogleMapsUrl(location.metadata),
        originalData: location,
        isDisabled: false,
      };
      return businessData;
    });
  } catch (e) {
    console.error('Failed to load GBP locations:', e);
    businesses.value = [];
  } finally {
    locationsLoading.value = false;
  }
}


// --- domain helpers (JS) ---
function extractDomain(input) {
  if (!input) return null;
  var raw = String(input).trim();

  if (/^[a-z0-9.-]+$/i.test(raw)) {
    return raw.replace(/^www\./i, '').toLowerCase();
  }
  try {
    var u = new URL(raw.startsWith('http') ? raw : 'https://' + raw);
    return (u.hostname || '').replace(/^www\./i, '').toLowerCase();
  } catch (e) {
    return raw
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./i, '')
      .split('/')[0]
      .toLowerCase() || null;
  }
}

const projectDomain = computed(function () {
  return extractDomain(authStore.user && authStore.user.project_url);
});


function formatAddress(storefrontAddress) {
  if (!storefrontAddress) return null;
  const { address_lines, locality, administrative_area, postal_code, region_code } = storefrontAddress;
  const parts = [];
  if (address_lines && address_lines.length > 0) parts.push(...address_lines);
  if (locality) parts.push(locality);
  if (administrative_area) parts.push(administrative_area);
  if (postal_code) parts.push(postal_code);
  if (region_code) parts.push(region_code);
  return parts.length > 0 ? parts.join(', ') : null;
}

function getGoogleMapsUrl(metadata) {
  if (metadata && metadata.mapsUri) return metadata.mapsUri;
  if (metadata && metadata.placeId) return `https://www.google.com/maps/place/?q=place_id:${metadata.placeId}`;
  return null;
}

async function connectGoogle() {
  if (!authStore.isAuthenticated) { alert('Please log in first.'); return; }
  if (authStore.isTokenExpired) { alert('Your session has expired. Please log in again.'); authStore.forceLogout(true); return; }
  const token = authStore.token;
  if (!token) { alert('Authentication token not found. Please log in again.'); authStore.forceLogout(); return; }

  const response = await axios.get('/oauth/google/redirect/gbp_connect', {
    headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
  })
  const url = response?.data.auth_url
  if (url) window.location.href = url
}

async function sendLocationData(locationId) {
  try {
    const token = authStore.token;
    const response = await axios.post('/api/gbp/location/data',
      { location_id: locationId },
      { headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' } }
    );
    return response.data;
  } catch (error) {
    console.error('Error sending location data:', error);
    throw error;
  }
}

function handleRowClick(business) {
  if (business && business.isDisabled) return;
  selectedBusinessId.value = business.id;
}

watch(
  () => props.modelValue,
  (newVal) => {
    if (newVal && newVal.length > 0 && businesses.value.length > 0) {
      const firstSelectedBusiness = businesses.value.find(biz =>
        newVal.some(profile => profile.name === biz.originalData.name)
      );
      if (firstSelectedBusiness) selectedBusinessId.value = firstSelectedBusiness.id;
    }
  },
  { immediate: true, deep: true }
);

watch(gbpAccounts, (newAccounts) => {
  if (newAccounts && newAccounts.length > 0 && selectedAccount.value === 'all') {
    const firstAccount = newAccounts[0];
    selectedAccount.value = firstAccount.name;
    tempAccount.value = firstAccount.name;
    loadGbpLocations(firstAccount.name);
  }
}, { immediate: true });

const searchTerm = ref('');
const debouncedSearch = ref('');
let debounceTimer = null;
const debounceDelay = 350;

const showAccountPopover = ref(false);
const selectedAccount = ref('all');
const tempAccount = ref(selectedAccount.value);

const accountOptions = computed(() => {
  const fromApi = (gbpAccounts.value || []).map(a => ({ value: a.name, label: a.accountName || a.name }));
  return [{ value: 'all', label: 'Show all' }, ...fromApi];
});

const selectedAccountLabel = computed(() => {
  if (selectedAccount.value === 'all') return 'Account';
  const opt = accountOptions.value.find(o => o.value === selectedAccount.value);
  return opt ? opt.label : 'Account';
});

watch(searchTerm, (val) => {
  if (debounceTimer) clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => { debouncedSearch.value = val.trim().toLowerCase(); }, debounceDelay);
});

const filterBusiness = computed(() => {
  if (selectedAccount.value === 'all') return [];
  return businesses.value.filter(biz => {
    const q = debouncedSearch.value;
    const matchesSearch = !q || biz.name.toLowerCase().includes(q) || (biz.address && biz.address.toLowerCase().includes(q));
    return matchesSearch;
  });
});

const totalSelected = computed(() => selectedBusinessId.value ? 1 : 0);

function openAccountPopover() { showAccountPopover.value = true; }
function closeAccountPopover() { showAccountPopover.value = false; }
function applyAccountFilter() {
  selectedAccount.value = tempAccount.value;
  closeAccountPopover();
  if (selectedAccount.value !== 'all') loadGbpLocations(selectedAccount.value);
  else businesses.value = [];
}

function handlePopoverClickOutside(e) {
  const pop = document.getElementById('account-popover');
  const btn = document.getElementById('account-btn');
  if (showAccountPopover.value && pop && !pop.contains(e.target) && btn && !btn.contains(e.target)) {
    closeAccountPopover();
  }
}

watch(
  () => props.visible,
  async (isOpen) => {
    if (!isOpen) return
    // set up modal state (body overflow handled above)
    const token = await fetchGbpAccessToken()
    if (isGbpConnected.value && token && gbpAccounts.value.length === 0 && !gbpLoading.value) {
      await loadGbpAccounts(token)
    }
  },
  { immediate: true }
)

onMounted(async () => {
  const urlParams = new URLSearchParams(window.location.search);
  const success = urlParams.get('success');

  if (success === 'connected') {
    authStore.updateGbpConnectedStatus(true);
    urlParams.delete('success');
    const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
    window.history.replaceState(null, '', newUrl);
  }

  window.addEventListener('mousedown', handlePopoverClickOutside);

  if (props.visible && isGbpConnected.value && !gbpLoading.value) {
    const token = await fetchGbpAccessToken()
    if (token && gbpAccounts.value.length === 0) {
      await loadGbpAccounts(token)
    }
  }
});

onBeforeUnmount(() => window.removeEventListener('mousedown', handlePopoverClickOutside));

async function saveBusiness() {
  const selectedBusiness = filterBusiness.value.find(biz => biz.id === selectedBusinessId.value);
  if (!selectedBusiness || selectedBusiness.isDisabled) return;

  try {
    saving.value = true;
    let profiles;

    if (selectedBusiness.originalData && selectedBusiness.originalData.name) {
      const apiResponse = await sendLocationData(selectedBusiness.originalData.name);
      profiles = apiResponse;
    } else {
      profiles = [selectedBusiness].map(biz => {
        const cloned = JSON.parse(JSON.stringify(biz.originalData));
        cloned._gbpAccountId = biz.accountId;
        cloned._gbpAccountName = biz.accountData?.accountName || getAccountName(biz.accountId);
        cloned._gbpAccount = biz.accountData || getAccountData(biz.accountId);
        return cloned;
      });
    }

    businessStore.addBusinesses(profiles);
    emit('update:modelValue', profiles);
    emit('close');
  } catch (error) {
    console.error('Error saving business:', error);
    showNotification('Failed to save business. Please try again.', 'error')
  } finally {
    saving.value = false;
  }
}

/** Title used in header (same as before) */
const modalTitle = computed(() =>
  isGbpConnected.value
    ? `${businesses.value.length} Google Businesses Found`
    : 'Connect Google Business Profile'
);
</script>

<template>
  <!-- Inline modal -->
  <Teleport to="body">
    <Transition name="modal" enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0"
      enter-to-class="opacity-100" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100"
      leave-to-class="opacity-0">
      <div v-if="isVisible" class="fixed inset-0 flex items-center justify-center p-4 backdrop-blur-[2px] bg-black/50"
        :style="{ zIndex }" @click="handleBackdropClick">
        <Transition name="modal-content" enter-active-class="transition duration-300 ease-out"
          enter-from-class="opacity-0 transform scale-95 translate-y-4"
          enter-to-class="opacity-100 transform scale-100 translate-y-0"
          leave-active-class="transition duration-200 ease-in"
          leave-from-class="opacity-100 transform scale-100 translate-y-0"
          leave-to-class="opacity-0 transform scale-95 translate-y-4">
          <div v-if="isVisible"
            class="rounded-2xl shadow-2xl w-full max-h-[90vh] overflow-hidden flex flex-col bg-[#131327]"
            :class="sizeClass" role="dialog" aria-modal="true">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 pt-6 pb-2">
              <div class="flex flex-col gap-2">
                <h3 class="text-[24px] font-semibold text-white m-0">
                  {{ modalTitle }}
                </h3>
              </div>
              <button @click="closeModal" class="rounded-md p-2 text-gray-500" aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <!-- Body -->
            <div class="px-6 pb-6 pt-2 overflow-y-auto flex-1">
              <!-- Not connected -->
              <div v-if="!isGbpConnected" class="overflow-auto rounded-xl border-1 border-gray-700 px-8 py-6 h-[50vh]">
                <div class="flex flex-col items-center justify-center h-full">
                  <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                  <h3 class="text-lg font-semibold text-white mb-2">Google Business Profile Not Connected</h3>
                  <p class="text-gray-500 text-center max-w-md mb-6">
                    You need to connect your Google Business Profile first to view and manage your businesses.
                  </p>
                  <button
                    class="flex items-center gap-2 bg-[#2266d1] text-white rounded-lg px-6 py-3 font-medium shadow hover:bg-[#1953aa] transition"
                    @click="connectGoogle">
                    <span class="text-xl">+</span>
                    Connect Google Business Profile
                  </button>
                </div>
              </div>

              <!-- Connected -->
              <div v-else class="overflow-auto rounded-xl border-1 border-gray-700 px-8 py-6 h-[50vh]">
                <div class="flex items-center gap-3 mb-4 relative">
                  <input v-model="searchTerm" type="text" placeholder="Search..."
                    class="w-[160px] md:w-[180px] bg-transparent border-1 border-[#3e3e5ccc] text-[#EDEDED] rounded-lg px-4 py-2 focus:outline-none" />
                  <div class="relative">
                    <button id="account-btn" @click="openAccountPopover"
                      class="flex items-center gap-2 border-1 border-[#3e3e5ccc] text-[#EDEDED] rounded-lg px-4 py-2 bg-transparent focus:outline-none min-w-[130px]"
                      type="button">
                      {{ gbpLoading ? 'Loading…' : selectedAccountLabel }}
                      <svg class="ml-2 w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                    <div v-if="showAccountPopover" id="account-popover"
                      class="absolute left-0 top-[110%] z-30 bg-[#131327] rounded-2xl shadow-2xl w-[320px] py-4 px-6 border-1 border-[#3e3e5ccc] text-[#EDEDED]"
                      style="box-shadow: 0 8px 32px 0 rgba(44, 45, 60, 0.18)">
                      <div class="mb-4 font-medium text-white">Show only projects created by:</div>
                      <div class="flex flex-col gap-3 mb-4 text-[#EDEDED]">
                        <label v-for="opt in accountOptions" :key="opt.value"
                          class="flex items-center text-[#EDEDED] gap-2 cursor-pointer">
                          <input type="radio" :value="opt.value" v-model="tempAccount"
                            class="accent-[#7540e9] focus:ring-2" name="account-filter" />
                          <span class="text-[#EDEDED]text-sm">{{ opt.label }}</span>
                        </label>
                      </div>
                      <button @click="applyAccountFilter"
                        class="w-full bg-[#7540e9] text-white font-medium rounded-lg py-2 mt-1 transition hover:bg-[#6b38d1]">
                        Apply
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Loading state for locations -->
                <div v-if="locationsLoading" class="flex justify-center items-center py-8">
                  <div class="text-gray-500">Loading businesses...</div>
                </div>

                <!-- No businesses message -->
                <div v-else-if="businesses.length === 0 && selectedAccount !== 'all' && !locationsLoading"
                  class="flex justify-center items-center py-8">
                  <div class="text-white">No businesses found for this account.</div>
                </div>

                <!-- Show all accounts message -->
                <div v-else-if="selectedAccount === 'all'" class="flex justify-center items-center py-8">
                  <div class="text-gray-500">Please select a specific account to view businesses.</div>
                </div>

                <!-- Businesses table -->
                <table v-else-if="businesses.length > 0"
                  class="min-w-full text-left bg-transparent border-1 border-gray-700 !text-white">
                  <thead>
                    <tr class="bg-[#18182C] text-white text-sm">
                      <th class="p-3 font-semibold">SELECT</th>
                      <th class="p-3 font-semibold">BUSINESS</th>
                      <th class="p-3 font-semibold">ACCOUNT</th>
                      <th class="p-3 font-semibold">ACTIONS</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="business in filterBusiness" :key="business.id" :class="[
                      'hover:bg-[#0B0B1F]',
                      business.isDisabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
                    ]" @click="handleRowClick(business)">
                      <td class="p-3">
                        <input type="radio" name="businessSelection" :value="business.id" v-model="selectedBusinessId"
                          class="accent-[#2266d1] w-4 h-4" :disabled="business.isDisabled" @click.stop />
                      </td>
                      <td class="p-3">
                        <span class="font-medium">{{ business.name }}</span><br />
                        <span v-if="business.address" class="text-xs text-[#666]">{{ business.address }}</span>
                        <span v-else class="text-xs text-[#999] italic">Address not provided</span>
                        <div v-if="business.website" class="text-xs text-blue-600 mt-1">
                          <a :href="business.website" target="_blank" class="hover:underline" @click.stop>{{
                            business.website }}</a>
                        </div>
                      </td>
                      <td class="p-3">{{ business.account }}</td>
                      <td class="p-3">
                        <button v-if="business.googleMapsUrl" @click.stop="openGoogleMaps(business)"
                          class="text-blue-600 hover:text-blue-800 text-sm underline" :disabled="business.isDisabled">
                          View on Maps
                        </button>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-between gap-3 flex-shrink-0 px-6 pt-4 pb-6 border-t border-gray-700">
              <button v-if="isGbpConnected"
                class="flex items-center justify-center gap-2 bg-[#2266d1] text-white rounded-lg px-6 py-3 font-medium shadow hover:bg-[#1953aa] transition w-full md:w-auto disabled:opacity-60"
                @click="saveBusiness" :disabled="totalSelected === 0 || saving">
                <svg v-if="saving" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                <span>{{ saving ? 'Saving…' : 'Save Business' }}</span>
              </button>
              <div v-else></div>

              <Notification :show="notification.show" :message="notification.message" :type="notification.type"
                @close="closeNotification" />
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
/* keep transitions similar to your shared Modal.vue */
@media (prefers-color-scheme: dark) {
  /* if needed later */
}

@media (max-width: 640px) {

  /* a little more vertical space on very small screens */
  :deep(.max-w-6xl) {
    max-height: 95vh;
  }
}
</style>
