<template>
  <div class="min-h-screen ">
    <!-- Important Banner -->
    <div v-if="!showTasksView" class=" text-white  flex items-center justify-center">
      <div class="flex items-center max-w-6xl mx-auto bg-red-500/10 px-4 py-3 rounded-lg">
        <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
            clip-rule="evenodd" />
        </svg>
        <span class="text-sm">
          <span class="font-bold">IMPORTANT:</span> MY AIO V1 service ends
          <span class="font-bold">April 30, 2025</span>. We've boosted MY AIO quotas on all plans and made Deep Freeze
          completely free—upgrade to
          <span class="underline cursor-pointer hover:text-blue-200">MY AIO 2.0</span> today for uninterrupted service!
        </span>
      </div>
    </div>

    <!-- Tasks View -->
    <div v-if="showTasksView" class="min-h-screen   text-white">
      <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
          <button @click="goBackToDashboard" class="flex items-center text-white hover:text-gray-300 transition-colors">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>


        </div>

        <!-- Title Section -->
        <div class="text-center mb-8  ">

          <div class="w-16 h-16 bg-green-600/40 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                clip-rule="evenodd" />
            </svg>
          </div>

          <h1 class="text-4xl font-bold mb-4 flex items-center justify-center gap-2">
            All 4 MY AIO Tasks Completed
            <span class="text-3xl">👏</span>
          </h1>
          <p class="text-gray-300">
            New tasks for
            <span class="bg-blue-600 text-white px-2 py-1 rounded text-sm">{{ currentProject?.domain }}</span>
            <span class="text-gray-400 ml-2">created 2 months ago</span>
          </p>
        </div>

        <!-- Sort Dropdown -->

        <div class="flex justify-end mb-10 ">

          <div class="relative ">

            <button @click="toggleSortDropdown"
              class="bg-gray-800 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-gray-700 transition-colors">
              Sort by: {{ sortOption }}
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
            </button>

            <div v-if="showSortDropdown" class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-lg z-10">
              <button v-for="option in sortOptions" :key="option" @click="selectSortOption(option)"
                class="block w-full text-left px-4 py-2 text-white hover:bg-gray-700 first:rounded-t-lg last:rounded-b-lg transition-colors">
                {{ option }}
              </button>

            </div>

          </div>
        </div>
      </div>
      <!-- Task Weeks -->
      <div class="bg-gray-200 ">
        <div class="space-y-4  max-w-6xl mx-auto py-4 ">
          <div v-for="week in taskWeeks" :key="week.id" class=" rounded-xl p-6 mt-[-170px]">
            <div class="flex flex-col mb-6  ">
              <h3 class="text-xl text-gray-900 font-semibold">{{ week.title }}</h3>
              <div class="flex items-center gap-4 text-gray-500">
                <div class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                      clip-rule="evenodd" />
                  </svg>
                  <span>Estimated Time: ~</span>
                </div>
                <div class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd" />
                  </svg>
                  <span>Done: {{ week.completedTasks }} of {{ week.totalTasks }}</span>
                </div>
              </div>
            </div>
            <!-- Tasks -->
            <div class="space-y-4">
              <div v-for="task in week.tasks" :key="task.id"
                class="bg-gray-100 rounded-lg px-4 py-2 flex items-center justify-between">
                <div class="flex items-center gap-4">
                  <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                    </svg>
                  </div>

                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded flex items-center justify-center" :class="task.iconBg">
                      <span class="text-lg">{{ task.icon }}</span>
                    </div>
                    <div>
                      <h4 class="font-medium text-gray-700" :class="{ 'line-through': task.completed }">
                        {{ task.title }}
                      </h4>
                      <p class="text-sm text-gray-700">
                        Completed by: {{ task.completedBy }}
                      </p>
                    </div>
                  </div>
                </div>

                <button @click="toggleTaskDetails(task.id)"
                  class="text-blue-400 hover:text-blue-300 flex items-center gap-2 transition-colors">
                  See details
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Dashboard Content -->
    <div v-else class="min-h-screen">
      <!-- Hero Section -->
      <div class="pt-20 pb-32 px-4">
        <div class="max-w-6xl mx-auto text-center">
          <h1 class="text-5xl font-bold text-white mb-6">
            Introducing MY AIO - Weekly SEO tasks tailored to your website's goals.
          </h1>
          <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
            Think of MY AIO like your own personal SEO strategist. Complete the suggested tasks every week and see
            bigger gains to your website's organic growth.
          </p>

          <!-- URL Input -->
          <div class="flex justify-center items-center gap-4 mb-8">
            <input v-model="urlInput" type="text" placeholder="Enter a Site URL..."
              class="px-6 py-3 w-80 rounded-lg border-0 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none">
            <button @click="getSEOTasks" :disabled="!urlInput.trim()"
              class="bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white px-6 py-3 rounded-lg font-medium flex items-center gap-2 transition-colors">
              Get SEO Tasks
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Dashboard Section -->
      <div class="bg-white rounded-t-3xl -mt-20 pt-12 pb-8 px-4">
        <div class="max-w-6xl mx-auto">
          <!-- Search and Filters -->
          <div class="mb-8">
            <div class="flex flex-col gap-2  mt-[-100px] bg-gray-100 rounded-lg px-4 py-2">
              <div class="relative">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                  fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                    clip-rule="evenodd" />
                </svg>
                <input v-model="searchQuery" type="text" placeholder="Search..."
                  class="pl-10 pr-4 py-2 w-80 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-transparent">
              </div>

              <div class="flex ">
                <div class="relative">
                  <button @click="toggleDomainRatingFilter"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Domain Rating
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>

                <div class="relative">
                  <button @click="toggleDomainTrafficFilter"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Domain Traffic
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Projects Count -->
          <div class="text-gray-600 mb-6">
            Projects: {{ projects.length }}
          </div>

          <!-- Project Cards -->
          <div class="space-y-4">
            <div v-for="project in filteredProjects" :key="project.id"
              class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-shadow">
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                  <img :src="project.favicon" :alt="project.domain + ' favicon'" class="w-8 h-8 rounded">
                  <div>
                    <h3 class="text-xl font-semibold text-gray-800">{{ project.domain }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                      <span class="text-sm text-gray-600">Task done: {{ project.completedTasks }} of {{
                        project.totalTasks }}</span>
                      <div class="w-16 bg-gray-200 rounded-full h-1">
                        <div class="bg-green-500 h-1 rounded-full transition-all duration-300"
                          :style="{ width: (project.completedTasks / project.totalTasks) * 100 + '%' }"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="flex items-center gap-4">
                  <button @click="toggleProjectMenu(project.id)" class="text-gray-400 hover:text-gray-600 p-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                      <path
                        d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                    </svg>
                  </button>

                  <button @click="viewTasks(project.id)"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
                    See Tasks
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Metrics -->
              <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
                <div class="text-center">
                  <div class="text-sm text-gray-500 mb-1">Domain Rating</div>
                  <div class="text-2xl font-bold text-orange-500">{{ project.domainRating }}</div>
                </div>

                <div class="text-center">
                  <div class="text-sm text-gray-500 mb-1">Domain Traffic</div>
                  <div class="text-2xl font-bold text-gray-800">{{ project.domainTraffic }}</div>
                </div>

                <div class="text-center">
                  <div class="text-sm text-gray-500 mb-1">Backlinks</div>
                  <div class="text-2xl font-bold text-gray-800">{{ project.backlinks }}</div>
                </div>

                <div class="text-center">
                  <div class="text-sm text-gray-500 mb-1">Ref.Domains</div>
                  <div class="text-2xl font-bold text-gray-800">{{ project.refDomains }}</div>
                </div>

                <div class="col-span-2 text-center">
                  <div class="text-sm text-gray-600 mb-2 flex items-center justify-center gap-2">
                    Track & Predict your SEO Growth
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                        clip-rule="evenodd" />
                    </svg>
                  </div>
                  <button @click="connectGSC(project.id)"
                    class="bg-blue-50 hover:bg-blue-100 text-blue-600 px-4 py-2 rounded-lg flex items-center gap-2 mx-auto transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                      <path
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                      <path
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                      <path
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                      <path
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                    </svg>
                    Connect GSC
                  </button>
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
import axios from 'axios'
import { ref, computed , onMounted} from 'vue'

export default {
  name: 'SEODashboard',
  setup() {
    // Reactive data
    const urlInput = ref('')
    const searchQuery = ref('')
    const showDomainRatingFilter = ref(false)
    const showDomainTrafficFilter = ref(false)
    const showTasksView = ref(false)
    const currentProject = ref(null)
    const showSortDropdown = ref(false)
    const sortOption = ref('Weekly')

    // Sort options
    const sortOptions = ['Weekly', 'Monthly', 'Priority', 'Date Created']

    const projects = ref([])
    const taskWeeks = ref([])

    const fetchProjects = async () => {
      try {
        const { data } = await axios.get('/api/myaio-v1/domain-tasks')
        projects.value = data.data
      } catch (err) {
        console.error('Failed to load projects:', err)
      }
    }

    // Fetch tasks for a single project
    const fetchTaskWeeks = async () => {
      try {
        const { data } = await axios.get(`/api/myaio-v1/weekly-tasks`)
        taskWeeks.value = data.data
      } catch (err) {
        console.error('Failed to load task weeks:', err)
      }
    }

    // Computed properties
    const filteredProjects = computed(() => {
      if (!searchQuery.value) return projects.value

      return projects.value.filter(project =>
        project.domain.toLowerCase().includes(searchQuery.value.toLowerCase())
      )
    })

    // Methods
    const getSEOTasks = () => {
      if (!urlInput.value.trim()) return

      // Simulate adding a new project
      const newProject = {
        id: Date.now(),
        domain: urlInput.value.replace(/^https?:\/\//, '').replace(/\/$/, ''),
        favicon: `https://t1.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://${urlInput.value.replace(/^https?:\/\//, '').replace(/\/$/, '')}&size=64`,
        completedTasks: 0,
        totalTasks: 4,
        domainRating: Math.floor(Math.random() * 100),
        domainTraffic: Math.floor(Math.random() * 50) + 'K',
        backlinks: Math.floor(Math.random() * 1000),
        refDomains: Math.floor(Math.random() * 500)
      }

      projects.value.push(newProject)
      urlInput.value = ''
    }

    const toggleDomainRatingFilter = () => {
      showDomainRatingFilter.value = !showDomainRatingFilter.value
    }

    const toggleDomainTrafficFilter = () => {
      showDomainTrafficFilter.value = !showDomainTrafficFilter.value
    }

    const toggleProjectMenu = (projectId) => {
      console.log('Toggle menu for project:', projectId)
    }

    const viewTasks = async (projectId) => {
      const project = projects.value.find(p => p.id === projectId)
      if (project) {
        currentProject.value = project
        await fetchTaskWeeks()
        showTasksView.value = true
      }
    }

    const goBackToDashboard = () => {
      showTasksView.value = false
      currentProject.value = null
    }

    const toggleSortDropdown = () => {
      showSortDropdown.value = !showSortDropdown.value
    }

    const selectSortOption = (option) => {
      sortOption.value = option
      showSortDropdown.value = false
    }

    const toggleTaskDetails = (taskId) => {
      console.log('Toggle task details for:', taskId)
      // Here you would implement task details modal or expansion
    }

    const connectGSC = (projectId) => {
      console.log('Connect Google Search Console for project:', projectId)
      // Here you would handle Google Search Console integration
    }

    onMounted(() => {
      fetchProjects()
    })

    return {
      urlInput,
      searchQuery,
      showDomainRatingFilter,
      showDomainTrafficFilter,
      showTasksView,
      currentProject,
      showSortDropdown,
      sortOption,
      sortOptions,
      projects,
      taskWeeks,
      filteredProjects,
      getSEOTasks,
      toggleDomainRatingFilter,
      toggleDomainTrafficFilter,
      toggleProjectMenu,
      viewTasks,
      goBackToDashboard,
      toggleSortDropdown,
      selectSortOption,
      toggleTaskDetails,
      connectGSC,
      fetchProjects,
      fetchTaskWeeks,
    }
  }
}
</script>

<style scoped>
/* Additional custom styles if needed */
.gradient-text {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
</style>