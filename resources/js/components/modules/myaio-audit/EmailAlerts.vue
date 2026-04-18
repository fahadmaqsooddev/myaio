<template>
  <div class="min-h-screen ">
    <!-- Header Section -->
    <div class=" text-white py-8 min-h-[220px]">
      <div class="max-w-5xl mx-auto px-4">
        <h1 class="text-2xl font-bold mb-4">Site Auditor Email Alerts</h1>
        <div class="flex justify-between items-center">
          <div class="text-md">Active: {{ activeCount }} / {{ totalCount }}</div>
          <div class="text-md">{{ statusMessage }}</div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="w-full bg-white">
      <div class="max-w-5xl mx-auto px-4 py-8 space-y-4 bg-gray-200 ">
        <!-- Notification Cards -->
        <div v-for="(card, index) in notificationCards" :key="index"
          class="bg-white rounded-lg shadow-sm border mt-[-80px]">
          <div class="px-6 py-3">
            <!-- Card Header -->
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="text-green-600 mr-4 p-3 bg-gray-300 rounded-full">
                  <svg v-html="getIconSvg(card.icon)" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"></svg>
                </div>
                <div>
                  <h3 class="text-xl font-semibold text-gray-900">{{ card.title }}</h3>
                  <p class="text-gray-600 text-sm mt-1" style="max-width: 300px;">{{ card.description }}</p>
                </div>
              </div>
              <div class="flex items-center space-x-20">
                <div class="text-center">
                  <div class="text-sm text-gray-600 mb-2">Recipients</div>
                  <div class="flex items-center">
                    <div v-if="card.recipients.type === 'avatar'" class="flex items-center ">
                      <div
                        class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium ml-4">
                        {{ card.recipients.initials }}
                      </div>
                    </div>
                    <div v-else-if="card.recipients.type === 'mixed'" class="text-gray-600 font-medium ml-4">
                      Mixed
                    </div>
                    <div v-else>
                      <button class="text-gray-400 hover:text-gray-600 ml-4">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                          <path
                            d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="text-center w-[100px]">
                  <div class="text-xs font-semibold text-gray-600 mb-2">Get Notified</div>
                  <button @click="toggleNotification(index)" :class="[
                    'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                    card.enabled ? 'bg-blue-600' : 'bg-gray-300'
                  ]">
                    <span :class="[
                      'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                      card.enabled ? 'translate-x-6' : 'translate-x-1'
                    ]"></span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Issues Table (for cards with detailed issues) -->
            <div v-if="card.issues" class="mt-6">
              <div class="border border-gray-200 rounded-lg overflow-hidden">
                <div class="max-h-80 overflow-y-auto custom-scrollbar">
                  <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                      <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                          style="width: 400px;">
                          Issue
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                          style="width: 120px;">
                          Recipients
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"
                          style="width: 100px;">
                          Notify
                        </th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                      <tr v-for="(issue, issueIndex) in card.issues" :key="issueIndex" class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">
                          {{ issue.name }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                          <div v-if="issue.recipients.type === 'avatar'" class="flex items-center">
                            <div
                              class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-medium mr-2">
                              {{ issue.recipients.initials }}
                            </div>
                          </div>
                          <div v-else>
                            <button class="text-gray-400 hover:text-gray-600">
                              <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                  d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                              </svg>
                            </button>
                          </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                          <button @click="toggleIssueNotification(index, issueIndex)" :class="[
                            'relative inline-flex h-5 w-9 items-center rounded-full transition-colors',
                            issue.enabled ? 'bg-blue-600' : 'bg-gray-300'
                          ]">
                            <span :class="[
                              'inline-block h-3 w-3 transform rounded-full bg-white transition-transform',
                              issue.enabled ? 'translate-x-5' : 'translate-x-1'
                            ]"></span>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'SiteAuditorEmailAlerts',
  data() {
    return {
      activeCount: 0,
      totalCount: 0,
      statusMessage: '',
      notificationCards: []
    }
  },
  computed: {
    totalActiveNotifications() {
      let count = 0;
      this.notificationCards.forEach(card => {
        if (card.enabled) count++;
        if (card.issues) {
          card.issues.forEach(issue => {
            if (issue.enabled) count++;
          });
        }
      });
      return count;
    }
  },
  watch: {
    totalActiveNotifications(newCount) {
      this.activeCount = newCount;
    }
  },
  methods: {
    toggleNotification(cardIndex) {
      this.notificationCards[cardIndex].enabled = !this.notificationCards[cardIndex].enabled;
    },
    toggleIssueNotification(cardIndex, issueIndex) {
      this.notificationCards[cardIndex].issues[issueIndex].enabled =
        !this.notificationCards[cardIndex].issues[issueIndex].enabled;
    },
    getIconSvg(iconName) {
      const icons = {
        'file-lines': `<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/>`,
        'chart-bar': `<rect x="3" y="15" width="4" height="6" rx="1"/><rect x="7" y="9" width="4" height="12" rx="1"/><rect x="11" y="6" width="4" height="15" rx="1"/><rect x="15" y="3" width="4" height="18" rx="1"/>`,
        'list': `<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>`
      };
      return icons[iconName] || icons['file-lines'];
    }
  },

  async mounted() {
    try {
      const resp = await axios.get('/api/audit/email-alerts')
      this.activeCount = resp.data.data.activeCount
      this.totalCount = resp.data.data.totalCount
      this.statusMessage = resp.data.data.statusMessage
      this.notificationCards = resp.data.data.notificationCards
    } catch (err) {
      console.error('Failed to load email alerts:', err)
    }
  }
}

</script>

<style scoped>
/* Beautiful custom scrollbar */
.custom-scrollbar {
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f1f5f9;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 8px;
  margin: 8px 0;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #cbd5e1 0%, #94a3b8 100%);
  border-radius: 8px;
  border: 2px solid #f1f5f9;
  transition: all 0.3s ease;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #94a3b8 0%, #64748b 100%);
  transform: scale(1.1);
}

.custom-scrollbar::-webkit-scrollbar-thumb:active {
  background: linear-gradient(180deg, #64748b 0%, #475569 100%);
}

/* Smooth scrolling */
.custom-scrollbar {
  scroll-behavior: smooth;
}

/* Table header shadow when scrolling */
.custom-scrollbar thead th {
  box-shadow: 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}
</style>