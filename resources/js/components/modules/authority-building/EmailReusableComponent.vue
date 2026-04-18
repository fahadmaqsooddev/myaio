<template>
  <div class="min-h-screen px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
      <h1 class="text-3xl font-semibold text-white mb-2">{{ pageTitle }}</h1>
      <p class="text-gray-300 text-lg leading-relaxed max-w-2xl">
        {{ pageDescription }}
      </p>
    </div>

    <!-- Main Content Container -->
    <div class="bg-white rounded-2xl px-8 py-3 shadow-xl">
      <!-- Info Banner -->
      <div class="bg-blue-50 border border-blue-300 rounded-lg px-4 py-3 mb-3 flex justify-center items-center mx-auto">
        <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center mr-3">
          <span class="text-white text-xs font-bold">i</span>
        </div>
        <span class="text-blue-800 font-medium">Email syncing can take some time.</span>
      </div>

      <!-- Filter Section -->
      <div class="flex gap-4 mb-3">
        <!-- From Filter -->
        <div class="relative">
          <button 
            @click="toggleDropdown('from')"
            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-gray-600 min-w-[100px]"
          >
            <svg class="w-4 h-4 mr-2 text-gray-400" viewBox="0 0 512 512" fill="currentColor">
              <path d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z"/>
            </svg>
            <span>{{ fromFilterLabel }}</span>
            <svg class="w-3 h-3 ml-2 text-gray-400" viewBox="0 0 320 512" fill="currentColor">
              <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
            </svg>
          </button>
        </div>

        <!-- Campaign Filter -->
        <div class="relative">
          <button 
            @click="toggleDropdown('campaign')"
            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-gray-600 min-w-[120px]"
          >
            <span>Campaign</span>
            <svg class="w-3 h-3 ml-2 text-gray-400" viewBox="0 0 320 512" fill="currentColor">
              <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
            </svg>
          </button>
        </div>

        <!-- Subject Filter -->
        <div class="relative">
          <button 
            @click="toggleDropdown('subject')"
            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-gray-600 min-w-[100px]"
          >
            <span>Subject</span>
            <svg class="w-3 h-3 ml-2 text-gray-400" viewBox="0 0 320 512" fill="currentColor">
              <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
            </svg>
          </button>
        </div>

        <!-- Milestone Filter -->
        <div class="relative">
          <button 
            @click="toggleDropdown('milestone')"
            class="flex items-center px-4 py-2 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-gray-600 min-w-[120px]"
          >
            <span>Milestone</span>
            <svg class="w-3 h-3 ml-2 text-gray-400" viewBox="0 0 320 512" fill="currentColor">
              <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Table Container -->
      <div class="border border-gray-200 rounded-lg overflow-hidden">
        <!-- Table Header -->
        <div class="bg-gray-50 border-b border-gray-200">
          <div class="grid grid-cols-6 gap-4 px-6 py-2">
            <div class="flex items-center cursor-pointer group" @click="sortBy('contact')">
              <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ contactColumnLabel }}</span>
              <div class="ml-2 flex flex-col opacity-0 group-hover:opacity-100">
                <svg class="w-3 h-3 text-gray-400 -mb-1" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                </svg>
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </div>
            </div>
            
            <div class="flex items-center cursor-pointer group" @click="sortBy('subject')">
              <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">SUBJECT</span>
              <div class="ml-2 flex flex-col opacity-0 group-hover:opacity-100">
                <svg class="w-3 h-3 text-gray-400 -mb-1" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                </svg>
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </div>
            </div>
            
            <div class="flex items-center cursor-pointer group" @click="sortBy('lastReply')">
              <div>
                <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ dateColumnLabel }}</div>
                <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ dateColumnSubLabel }}</div>
              </div>
              <div class="ml-2 flex flex-col opacity-0 group-hover:opacity-100">
                <svg class="w-3 h-3 text-gray-400 -mb-1" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                </svg>
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </div>
            </div>
            
            <div class="flex items-center cursor-pointer group" @click="sortBy('campaign')">
              <div>
                <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider">CAMPAIGN/</div>
                <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider">OPPORTUNITY</div>
              </div>
              <div class="ml-2 flex flex-col opacity-0 group-hover:opacity-100">
                <svg class="w-3 h-3 text-gray-400 -mb-1" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                </svg>
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </div>
            </div>
            
            <div class="text-xs font-semibold text-gray-600 uppercase tracking-wider">STATUS</div>
            
            <div class="flex items-center cursor-pointer group" @click="sortBy('milestone')">
              <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">MILESTONE</span>
              <div class="ml-2 flex flex-col opacity-0 group-hover:opacity-100">
                <svg class="w-3 h-3 text-gray-400 -mb-1" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                </svg>
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 1024 1024" fill="currentColor">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Table Body -->
        <div class="bg-white flex items-center justify-center">
          <!-- Empty State -->
          <div v-if="emails.length === 0" class="text-center py-10">
            <div class="mx-auto w-20 h-16 mb-6">
              <svg class="w-full h-full text-gray-300" viewBox="0 0 64 41" fill="none">
                <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                  <ellipse class="fill-gray-200" cx="32" cy="33" rx="32" ry="7"></ellipse>
                  <g class="fill-gray-300" fill-rule="nonzero">
                    <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path>
                    <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"></path>
                  </g>
                </g>
              </svg>
            </div>
            <div class="text-gray-400 text-lg">No data</div>
          </div>
          
          <!-- Email Rows (when data exists) -->
          <div v-else class="w-full">
            <div v-for="email in paginatedEmails" :key="email.id" class="grid grid-cols-6 gap-4 px-6 py-4 border-b border-gray-100 hover:bg-gray-50">
              <div class="font-medium text-gray-900">{{ email.contact }}</div>
              <div class="text-gray-900">{{ email.subject }}</div>
              <div class="text-gray-500">{{ email.lastReply }}</div>
              <div class="text-gray-500">{{ email.campaign }}</div>
              <div>
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" 
                      :class="getStatusClass(email.status)">
                  {{ email.status }}
                </span>
              </div>
              <div class="text-gray-500">{{ email.milestone }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="flex items-center justify-between mt-6">
        <div class="text-sm text-gray-500">
          {{ paginationText }}
        </div>
        
        <div class="flex items-center space-x-3">
          <!-- Previous Button -->
          <button 
            @click="previousPage"
            :disabled="currentPage === 1"
            :class="[
              'p-2 rounded-md border',
              currentPage === 1 
                ? 'border-gray-200 text-gray-900 cursor-not-allowed' 
                : 'border-gray-300 text-gray-600 hover:bg-gray-50'
            ]"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="15,18 9,12 15,6"></polyline>
            </svg>
          </button>

          <!-- Page Number -->
          <div class="flex items-center space-x-2">
            <span class="px-3 py-1 text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded-md">
              {{ currentPage }}
            </span>
          </div>

          <!-- Next Button -->
          <button 
            @click="nextPage"
            :disabled="currentPage >= totalPages"
            :class="[
              'p-2 rounded-md border',
              currentPage >= totalPages 
                ? 'border-gray-200 text-gray-900 cursor-not-allowed' 
                : 'border-gray-300 text-gray-600 hover:bg-gray-50'
            ]"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="9,18 15,12 9,6"></polyline>
            </svg>
          </button>

          <!-- Page Size Selector -->
          <div class="text-sm text-gray-500 border py-1 px-4 rounded-lg ">
            {{ pageSize }} / page
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'EmailComponent',
  props: {
    pageType: {
      type: String,
      default: 'inbox',
      validator: (value) => ['inbox', 'sent'].includes(value)
    }
  },
  data() {
    return {
      currentPage: 1,
      pageSize: 10,
      sortField: null,
      sortDirection: 'asc',
      dropdowns: {
        from: false,
        campaign: false,
        subject: false,
        milestone: false
      },
      // Sample data - replace with your actual data source
      emails: [
        // Add your email data here when you have it
        // Example:
        // {
        //   id: 1,
        //   contact: 'John Doe',
        //   subject: 'Meeting Request',
        //   lastReply: '2024-01-15',
        //   campaign: 'Q1 Outreach',
        //   status: 'Active',
        //   milestone: 'Initial Contact'
        // }
      ]
    }
  },
  computed: {
    pageTitle() {
      return this.pageType === 'inbox' ? 'Inbox' : 'Sent'
    },
    pageDescription() {
      return this.pageType === 'inbox' 
        ? 'Seamlessly track and organize your crucial conversations with\ncontacts, ensuring no opportunity is missed in your inbox!'
        : 'Keep track of all your outgoing emails and follow up on\nsent messages to maintain active communication!'
    },
    fromFilterLabel() {
      return this.pageType === 'inbox' ? 'From' : 'To'
    },
    contactColumnLabel() {
      return this.pageType === 'inbox' ? 'CONTACT' : 'RECIPIENT'
    },
    dateColumnLabel() {
      return this.pageType === 'inbox' ? 'LAST' : 'DATE'
    },
    dateColumnSubLabel() {
      return this.pageType === 'inbox' ? 'REPLY' : 'SENT'
    },
    totalPages() {
      return Math.ceil(this.emails.length / this.pageSize) || 1
    },
    paginatedEmails() {
      const start = (this.currentPage - 1) * this.pageSize
      const end = start + this.pageSize
      return this.emails.slice(start, end)
    },
    paginationText() {
      if (this.emails.length === 0) {
        return '0 - 0 of 0 results shown'
      }
      const start = (this.currentPage - 1) * this.pageSize + 1
      const end = Math.min(this.currentPage * this.pageSize, this.emails.length)
      return `${start} - ${end} of ${this.emails.length} results shown`
    }
  },
  methods: {
    toggleDropdown(type) {
      // Close all other dropdowns
      Object.keys(this.dropdowns).forEach(key => {
        if (key !== type) {
          this.dropdowns[key] = false
        }
      })
      // Toggle the selected dropdown
      this.dropdowns[type] = !this.dropdowns[type]
    },
    sortBy(field) {
      if (this.sortField === field) {
        this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc'
      } else {
        this.sortField = field
        this.sortDirection = 'asc'
      }
      
      this.emails.sort((a, b) => {
        let aVal = a[field]
        let bVal = b[field]
        
        if (typeof aVal === 'string') {
          aVal = aVal.toLowerCase()
          bVal = bVal.toLowerCase()
        }
        
        if (this.sortDirection === 'asc') {
          return aVal > bVal ? 1 : -1
        } else {
          return aVal < bVal ? 1 : -1
        }
      })
    },
    getStatusClass(status) {
      const statusClasses = {
        'Active': 'bg-green-100 text-green-800',
        'Pending': 'bg-yellow-100 text-yellow-800',
        'Completed': 'bg-blue-100 text-blue-800',
        'Inactive': 'bg-gray-100 text-gray-800'
      }
      return statusClasses[status] || 'bg-gray-100 text-gray-800'
    },
    previousPage() {
      if (this.currentPage > 1) {
        this.currentPage--
      }
    },
    nextPage() {
      if (this.currentPage < this.totalPages) {
        this.currentPage++
      }
    }
  },
  mounted() {
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) {
        Object.keys(this.dropdowns).forEach(key => {
          this.dropdowns[key] = false
        })
      }
    })
  }
}
</script>