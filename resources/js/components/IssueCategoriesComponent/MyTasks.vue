<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">My Tasks</h2>
        <div class="relative">
          <select
            id="business-select"
            name="business-select"
            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
          >
            <option>Business: Test zulqarnain lab</option>
            <option>Another Business</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15 9.707V10a1 1 0 001 1h3a1 1 0 001-1V6a1 1 0 00-1-1h-3a1 1 0 00-1 1v.293L10 2.293 9.293 3l5 5z"/></svg>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-2">
        <!-- Added border-gray-300 and p-1 for the grey border around the thumb up button -->
        <button class="text-gray-400 hover:text-gray-600 border border-gray-300 rounded-md p-1">👍</button>
        <!-- Added border-gray-300 and p-1 for the grey border around the thumb down button -->
        <button class="text-gray-400 hover:text-gray-600 border border-gray-300 rounded-md p-1">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="mb-4 flex justify-end items-center space-x-4">
        <!-- Deploy all changes button (smaller) and functional eye icon on its right -->
        <div class="flex items-center space-x-2">
          <button class="bg-green-600 text-white px-3 py-1 rounded-md font-semibold text-xs flex items-center">
            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Deploy all changes
          </button>
          <button @click="toggleEyeIcon" class="text-gray-400 hover:text-gray-600 focus:outline-none">
            <svg v-if="isEyeOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 .99-3.141 3.255-5.518 5.727-7.337M9 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.586 17.586A2 2 0 0019 16V9.111A5 5 0 0012 4.414 5 5 0 005.111 2M4 4l-2 2m0 0l2 2m0-2h4"></path>
            </svg>
          </button>
        </div>
        <!-- Refresh button -->
        <button @click="refreshTasks" class="text-gray-800 px-4 py-2 rounded-md font-semibold text-sm flex items-center">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004 12c0 2.973 1.156 5.663 3.033 7.707m0 0l-1.635 1.635m1.635-1.635L9.667 18m6.333-11.707A8.001 8.001 0 0120 12c0 2.973-1.156 5.663-3.033 7.707m0 0l1.635 1.635m-1.635-1.635L14.333 18"></path>
          </svg>
          Refresh
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">BUSINESS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TASK</th>
              <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ACTION</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(task, index) in tasks" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <p class="font-medium">{{ task.businessName }}</p>
                <p class="text-gray-500 text-xs">{{ task.businessLocation }}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <div class="flex items-center">
                  <span class="mr-2">{{ task.taskIcon }}</span>
                  <span>{{ task.taskDescription }}</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="openModal(task)" class="text-blue-600 hover:text-blue-900 px-3 py-1 rounded-md border border-blue-200 bg-blue-50">
                  {{ task.status === 'completed' ? 'Update ' + getUpdatedActionLabel(task.actionLabel) : task.actionLabel }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modals -->
    <div v-if="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
      <div class="relative p-6 bg-white rounded-lg shadow-xl max-w-md mx-auto">
        <button @click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>

        <!-- Dynamic Modal Content based on modalType -->
        <h3 class="text-lg font-bold mb-4">{{ modalTitle }}</h3>

        <!-- Add Attributes Modal -->
        <div v-if="modalType === 'add_attribute'">
          <p class="text-gray-500 text-sm mb-4">Add attributes to describe your business to customers on Google.</p>
          <div class="space-y-3">
            <h4 class="font-semibold text-gray-700">Metadata Attributes</h4>
            <div class="flex items-center">
              <input id="assistiveHearingLoop" type="checkbox" v-model="currentTaskData.assistiveHearingLoop" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="assistiveHearingLoop" class="ml-2 text-sm text-gray-900">Assistive hearing loop</label>
            </div>
            <div class="flex items-center">
              <input id="wheelchairAccessibleRestroom" type="checkbox" v-model="currentTaskData.wheelchairAccessibleRestroom" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="wheelchairAccessibleRestroom" class="ml-2 text-sm text-gray-900">Wheelchair accessible restroom</label>
            </div>
            <div class="flex items-center">
              <input id="wheelchairAccessibleSeating" type="checkbox" v-model="currentTaskData.wheelchairAccessibleSeating" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="wheelchairAccessibleSeating" class="ml-2 text-sm text-gray-900">Wheelchair accessible seating</label>
            </div>
            <div class="flex items-center">
              <input id="genderNeutralRestroom" type="checkbox" v-model="currentTaskData.genderNeutralRestroom" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="genderNeutralRestroom" class="ml-2 text-sm text-gray-900">Gender - neutral restroom</label>
            </div>

            <div class="mt-4">
              <label for="wifi-select" class="block text-sm font-medium text-gray-700">Wi-Fi:</label>
              <select id="wifi-select" v-model="currentTaskData.wifi" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select</option>
                <option value="Free Wi-Fi">Free Wi-Fi</option>
                <option value="Paid Wi-Fi">Paid Wi-Fi</option>
                <option value="No Wi-Fi">No Wi-Fi</option>
              </select>
            </div>

            <div class="flex items-center mt-4">
              <input id="identifiesAsWomenOwned" type="checkbox" v-model="currentTaskData.identifiesAsWomenOwned" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="identifiesAsWomenOwned" class="ml-2 text-sm text-gray-900">Identifies as women-owned</label>
            </div>
            <div class="flex items-center">
              <input id="onSiteParking" type="checkbox" v-model="currentTaskData.onSiteParking" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="onSiteParking" class="ml-2 text-sm text-gray-900">On - site parking</label>
            </div>
            <div class="flex items-center">
              <input id="freeParkingGarage" type="checkbox" v-model="currentTaskData.freeParkingGarage" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="freeParkingGarage" class="ml-2 text-sm text-gray-900">Free parking garage</label>
            </div>
            <div class="flex items-center">
              <input id="paidParkingGarage" type="checkbox" v-model="currentTaskData.paidParkingGarage" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="paidParkingGarage" class="ml-2 text-sm text-gray-900">Paid parking garage</label>
            </div>
            <div class="flex items-center">
              <input id="freeParkingLot" type="checkbox" v-model="currentTaskData.freeParkingLot" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="freeParkingLot" class="ml-2 text-sm text-gray-900">Free parking lot</label>
            </div>
            <div class="flex items-center">
              <input id="paidParkingLot" type="checkbox" v-model="currentTaskData.paidParkingLot" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="paidParkingLot" class="ml-2 text-sm text-gray-900">Paid parking lot</label>
            </div>
            <div class="flex items-center">
              <input id="freeStreetParking" type="checkbox" v-model="currentTaskData.freeStreetParking" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="freeStreetParking" class="ml-2 text-sm text-gray-900">Free street parking</label>
            </div>
            <div class="flex items-center">
              <input id="paidStreetParking" type="checkbox" v-model="currentTaskData.paidStreetParking" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="paidStreetParking" class="ml-2 text-sm text-gray-900">Paid street parking</label>
            </div>

            <h4 class="font-semibold text-gray-700 mt-6">Contact Attributes</h4>
            <div class="mt-2">
              <label for="textingNumber" class="block text-sm font-medium text-gray-700">Texting number</label>
              <input type="text" id="textingNumber" v-model="currentTaskData.textingNumber" placeholder="" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div class="mt-2">
              <label for="whatsApp" class="block text-sm font-medium text-gray-700">WhatsApp</label>
              <input type="text" id="whatsApp" v-model="currentTaskData.whatsApp" placeholder="" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>

            <h4 class="font-semibold text-gray-700 mt-6">Service Attributes</h4>
            <div class="flex items-center mt-2">
              <input id="appointmentRequired" type="checkbox" v-model="currentTaskData.appointmentRequired" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="appointmentRequired" class="ml-2 text-sm text-gray-900">Appointment required</label>
            </div>
            <div class="flex items-center">
              <input id="onsiteServices" type="checkbox" v-model="currentTaskData.onsiteServices" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="onsiteServices" class="ml-2 text-sm text-gray-900">Onsite services</label>
            </div>
            <div class="flex items-center">
              <input id="onlineAppointments" type="checkbox" v-model="currentTaskData.onlineAppointments" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="onlineAppointments" class="ml-2 text-sm text-gray-900">Online appointments</label>
            </div>

          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Add Missing Social Media Profiles Modal -->
        <div v-else-if="modalType === 'add_links'">
          <p class="text-sm text-gray-500 mb-4">Build media profiles across all platforms to secure backlinks and expand your online reach.</p>
          <div class="space-y-3">
            <div class="flex items-center space-x-2" v-for="(link, index) in currentTaskData.links" :key="index">
              <select v-model="link.platform" class="block w-1/3 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option>Pinterest</option>
                <option>TikTok</option>
                <option>X (Twitter)</option>
                <option>YouTube</option>
                <option>Facebook</option>
                <option>Instagram</option>
                <option>LinkedIn</option>
              </select>
              <input type="text" v-model="link.url" placeholder="Web address" class="flex-grow border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
              <button @click="removeLink(index)" class="text-gray-400 hover:text-red-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
            <button @click="addLink" class="text-blue-600 text-sm mt-3">+ Add another link</button>
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Booking URL Modal or Generic URL Input -->
        <div v-else-if="modalType === 'add_url' || modalType === 'add_website_url'">
          <input type="text" v-model="currentTaskData.url" placeholder="https://..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Business Description Modal -->
        <div v-else-if="modalType === 'add_description'">
          <p class="text-sm text-gray-500 mb-4">Describe your business to customers on Google.</p>
          <textarea rows="5" v-model="currentTaskData.description" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Business Category Modal -->
        <div v-else-if="modalType === 'add_category'">
          <p class="text-sm text-gray-500 mb-4">Help customers find your business by industry.</p>
          <div class="space-y-2">
            <div v-for="(cat, index) in currentTaskData.categories" :key="index" class="flex items-center space-x-2">
              <input type="text" v-model="currentTaskData.categories[index]" class="flex-grow border-gray-300 rounded-md shadow-sm text-sm" />
              <button @click="removeCategory(index)" class="text-gray-400 hover:text-red-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
            <div class="flex items-center space-x-2 mt-3">
              <input type="text" v-model="newCategory" placeholder="Add new category" class="flex-grow border-gray-300 rounded-md shadow-sm text-sm">
              <button @click="addCategory" class="px-3 py-1 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Add</button>
            </div>
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Media Modal (for cover image, 50 images, logo) -->
        <div v-else-if="modalType === 'add_photo' || modalType === 'add_logo'">
          <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
            <img src="https://placehold.co/64x64/E2E8F0/A0AEC0?text=Upload" alt="Upload icon" class="mx-auto mb-3 w-16 h-16 object-contain">
            <p class="text-gray-500">Drop your file here, or</p>
            <input type="file" @change="handleFileUpload" class="hidden" ref="fileInput" accept="image/*">
            <button @click="$refs.fileInput.click()" class="text-blue-600 text-sm mt-1">Select {{ modalType === 'add_photo' ? 'cover photo' : 'logo' }}</button>
            <p v-if="currentTaskData.imageName" class="text-gray-700 mt-2">Selected: {{ currentTaskData.imageName }}</p>
            <img v-if="currentTaskData.imageUrl" :src="currentTaskData.imageUrl" class="mt-4 max-h-32 mx-auto" alt="Selected Image">
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Open Hours Modal -->
        <div v-else-if="modalType === 'add_hours'">
          <p class="text-sm text-gray-500 mb-4">set main business hours or mark your business as closed.</p>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead>
                <tr>
                  <th class="px-4 py-2 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DAY</th>
                  <th class="px-4 py-2 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
                  <th class="px-4 py-2 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OPENS AT</th>
                  <th class="px-4 py-2 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CLOSES AT</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="day in ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']" :key="day">
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ day }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                    <label class="inline-flex items-center cursor-pointer">
                      <input type="checkbox" v-model="currentTaskData.hours[day].closed" class="sr-only peer">
                      <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-gray-300 after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                      <span class="ml-2 text-gray-700">{{ currentTaskData.hours[day].closed ? 'Closed' : 'Open' }}</span>
                    </label>
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                    <input type="time" v-model="currentTaskData.hours[day].open" :disabled="currentTaskData.hours[day].closed" class="w-24 border-gray-300 rounded-md shadow-sm text-sm">
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                    <input type="time" v-model="currentTaskData.hours[day].close" :disabled="currentTaskData.hours[day].closed" class="w-24 border-gray-300 rounded-md shadow-sm text-sm">
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Opening Date Modal -->
        <div v-else-if="modalType === 'add_date'">
          <p class="text-sm text-gray-500 mb-4">Add the date that you opened or will open at this address.</p>
          <div class="flex space-x-3">
            <select v-model="currentTaskData.year" class="block w-1/3 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">Select year</option>
              <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
            </select>
            <select v-model="currentTaskData.month" class="block w-1/3 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">Select month</option>
              <option v-for="(month, index) in months" :key="index" :value="index + 1">{{ month }}</option>
            </select>
            <select v-model="currentTaskData.day" class="block w-1/3 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="">Select (Optional)</option>
              <option v-for="day in daysInMonth" :key="day" :value="day">{{ day }}</option>
            </select>
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <!-- Specific Delete button for Opening Date -->
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Phone Number Modal -->
        <div v-else-if="modalType === 'add_phone'">
          <p class="text-sm text-gray-500 mb-4">Provide a number that connects directly to your business</p>
          <div v-for="(phone, index) in currentTaskData.phoneNumbers" :key="index" class="flex items-center space-x-2 mb-2">
            <input type="text" v-model="phone.number" placeholder="e.g., +1 234 567 8900" class="flex-grow border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            <button @click="removePhoneNumber(index)" class="text-gray-400 hover:text-red-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
          </div>
          <button @click="addPhoneNumber" class="text-blue-600 text-sm mt-3">+ Add phone number</button>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Services Modal -->
        <div v-else-if="modalType === 'add_services'">
          <p class="text-sm text-gray-500 mb-4">Primary category: Tailor</p>
          <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
            <p v-if="!currentTaskData.services || currentTaskData.services.length === 0" class="text-gray-500">No data</p>
            <ul v-else class="text-left">
              <li v-for="(service, index) in currentTaskData.services" :key="index" class="flex justify-between items-center mb-1">
                <span>{{ service.name }} ({{ service.category }})</span>
                <button @click="removeService(index)" class="text-gray-400 hover:text-red-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
              </li>
            </ul>
            <p class="text-gray-500 mt-2">Don't see a service you offer? Create your own / Select from below</p>
          </div>
          <div class="flex justify-center space-x-4 mt-4">
            <button @click="toggleAddCustomService" class="text-blue-600 text-sm">+ Add Custom Service</button>
            <button @click="toggleAddStandardService" class="text-blue-600 text-sm">+ Add Standard Service</button>
          </div>

          <!-- Add Custom Service Input Fields -->
          <div v-if="showAddCustomService" class="mt-4 p-4 border border-gray-200 rounded-md bg-gray-50">
            <div class="flex flex-col space-y-2">
              <input type="text" v-model="newCustomService.name" placeholder="Service Name" class="border-gray-300 rounded-md shadow-sm text-sm">
              <select v-model="newCustomService.category" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select Category</option>
                <option>Tailor</option>
                <option>Cleaning</option>
                <option>Repair</option>
                <!-- Add more categories as needed -->
              </select>
              <div class="flex justify-end space-x-2 mt-2">
                <button @click="addCustomService" class="px-3 py-1 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Add</button>
                <button @click="cancelAddCustomService" class="px-3 py-1 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
              </div>
            </div>
          </div>

          <!-- Add Standard Service Select -->
          <div v-if="showAddStandardService" class="mt-4 p-4 border border-gray-200 rounded-md bg-gray-50">
            <div class="flex flex-col space-y-2">
              <select v-model="newStandardService" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select a standard service</option>
                <option>Suit Tailoring</option>
                <option>Dress Making</option>
                <option>Alterations</option>
                <option>Embroidery</option>
              </select>
              <div class="flex justify-end space-x-2 mt-2">
                <button @click="addStandardService" class="px-3 py-1 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Add</button>
                <button @click="cancelAddStandardService" class="px-3 py-1 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
              </div>
            </div>
          </div>

          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button @click="saveChanges" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Save Changes</button>
            <button v-if="currentTask && currentTask.status === 'completed'" @click="deleteData" class="px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:text-red-800">Delete</button>
          </div>
        </div>

        <!-- Review AI Generated Q&A Modal -->
        <div v-else-if="modalType === 'review_qna'">
          <p class="text-gray-500 text-xs mb-2">Created at Jul 16, 2025</p>
          <div class="mb-4">
            <p class="font-semibold">Question:</p>
            <p class="p-2 border border-gray-300 rounded-md">{{ currentTaskData.question }}</p>
          </div>
          <div class="mb-4">
            <p class="font-semibold">Answer:</p>
            <textarea rows="3" v-model="currentTaskData.answer" class="p-2 border border-gray-300 rounded-md w-full"></textarea>
          </div>
          <div class="flex justify-end space-x-4 mb-4 text-sm">
            <button class="text-blue-600 flex items-center">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004 12c0 2.973 1.156 5.663 3.033 7.707m0 0l-1.635 1.635m1.635-1.635L9.667 18m6.333-11.707A8.001 8.001 0 0120 12c0 2.973-1.156 5.663-3.033 7.707m0 0l1.635 1.635m-1.635-1.635L14.333 18"></path>
              </svg>
              AI Generate another answer
            </button>
            <button class="text-blue-600 flex items-center">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
              Edit
            </button>
          </div>
          <div class="flex justify-around space-x-3">
            <button @click="saveChanges" class="px-6 py-2 text-sm font-semibold text-white bg-green-600 rounded-md hover:bg-green-700 flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              Approve Q&A
            </button>
            <button @click="deleteData" class="px-6 py-2 text-sm font-semibold text-white bg-red-600 rounded-md hover:bg-red-700 flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
              Decline
            </button>
          </div>
        </div>

        <!-- Default or other action types -->
        <div v-else>
          <p>Modal content for this task is not yet defined.</p>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Close</button>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const isEyeOpen = ref(true);
const showModal = ref(false);
const modalType = ref('');
const modalTitle = ref('');
const currentTaskIndex = ref(null);
const currentTaskData = ref({});

const showAddCustomService = ref(false);
const newCustomService = ref({ name: '', category: '' });
const showAddStandardService = ref(false);
const newStandardService = ref('');
const newCategory = ref(''); // For the new category input field

const years = computed(() => {
  const currentYear = new Date().getFullYear();
  const yearsArray = [];
  for (let i = currentYear; i >= currentYear - 100; i--) {
    yearsArray.push(i);
  }
  return yearsArray;
});

const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

const daysInMonth = computed(() => {
  if (!currentTaskData.value.year || !currentTaskData.value.month) {
    return [];
  }
  const year = parseInt(currentTaskData.value.year);
  const month = parseInt(currentTaskData.value.month);
  return new Date(year, month, 0).getDate();
});


const tasks = ref([
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '⚙️',
    taskDescription: 'Add Attributes',
    actionType: 'add_attribute',
    actionLabel: 'Add attribute',
    status: 'pending',
    data: {
      assistiveHearingLoop: false,
      wheelchairAccessibleRestroom: false,
      wheelchairAccessibleSeating: false,
      genderNeutralRestroom: false,
      wifi: '',
      identifiesAsWomenOwned: false,
      onSiteParking: false,
      freeParkingGarage: false,
      paidParkingGarage: false,
      freeParkingLot: false,
      paidParkingLot: false,
      freeStreetParking: false,
      paidStreetParking: false,
      textingNumber: '',
      whatsApp: '',
      appointmentRequired: false,
      onsiteServices: false,
      onlineAppointments: false,
    }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🔗',
    taskDescription: 'Add Missing Social Media Profile',
    actionType: 'add_links',
    actionLabel: 'Add links',
    status: 'pending',
    data: { links: [{ platform: 'Facebook', url: '' }] }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '📅',
    taskDescription: 'Add Booking URL',
    actionType: 'add_url',
    actionLabel: 'Add URL',
    status: 'pending',
    data: { url: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '📝',
    taskDescription: 'Add a Business Description',
    actionType: 'add_description',
    actionLabel: 'Add description',
    status: 'pending',
    data: { description: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🏷️',
    taskDescription: 'Add Additional Category',
    actionType: 'add_category',
    actionLabel: 'Add category',
    status: 'pending',
    data: { categories: [] } // Changed to an array for multiple categories
  },
  {
    businessName: 'Test zulqarnain lab',
    businessIcon: '🖼️',
    taskDescription: 'Add a Cover Image',
    actionType: 'add_photo',
    actionLabel: 'Add photo',
    status: 'pending',
    data: { imageUrl: '', imageName: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🖼️',
    taskDescription: 'Add minimum 50 Images',
    actionType: 'add_photo',
    actionLabel: 'Add media',
    status: 'pending',
    data: { imageUrl: '', imageName: '' } // Reusing 'add_photo' data structure
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🏢',
    taskDescription: 'Add Your Business Logo',
    actionType: 'add_logo',
    actionLabel: 'Add logo',
    status: 'pending',
    data: { imageUrl: '', imageName: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '⏰',
    taskDescription: 'Add Open Hours',
    actionType: 'add_hours',
    actionLabel: 'Add hours',
    status: 'pending',
    data: {
      hours: {
        'Monday': { open: '', close: '', closed: false },
        'Tuesday': { open: '', close: '', closed: false },
        'Wednesday': { open: '', close: '', closed: false },
        'Thursday': { open: '', close: '', closed: false },
        'Friday': { open: '', close: '', closed: false },
        'Saturday': { open: '', close: '', closed: false },
        'Sunday': { open: '', close: '', closed: false },
      }
    }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🗓️',
    taskDescription: 'Add Opening Date',
    actionType: 'add_date',
    actionLabel: 'Add date',
    status: 'pending',
    data: { year: '', month: '', day: '' } // Corrected data structure
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '📞',
    taskDescription: 'Add Phone Number',
    actionType: 'add_phone',
    actionLabel: 'Add phone',
    status: 'pending',
    data: { phoneNumbers: [{ number: '' }] }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🛠️',
    taskDescription: 'Add Services',
    actionType: 'add_services',
    actionLabel: 'Add services',
    status: 'pending',
    data: { services: [] } // Services will be objects: { name: '', category: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '🌐',
    taskDescription: 'Add a Website URL',
    actionType: 'add_website_url',
    actionLabel: 'Add URL',
    status: 'pending',
    data: { url: '' }
  },
  {
    businessName: 'Test zulqarnain lab',
    businessLocation: 'johr town lahore, Pakistan',
    taskIcon: '❓',
    taskDescription: 'Review AI Generated Q&A',
    actionType: 'review_qna',
    actionLabel: 'Review Q&A',
    status: 'pending',
    data: {
      question: "What's your current mood as you explore the vibrant tailoring options in Johr Town, Lahore?",
      answer: "I'm feeling excited and inspired as I discover the unique tailoring options in Johr Town!"
    }
  },
]);

const currentTask = computed(() => {
  return currentTaskIndex.value !== null ? tasks.value[currentTaskIndex.value] : null;
});

const getUpdatedActionLabel = (originalLabel) => {
  const parts = originalLabel.split(' ');
  if (parts[0].toLowerCase() === 'add' && parts.length > 1) {
    return parts.slice(1).join(' ');
  }
  return originalLabel;
};

const openModal = (task) => {
  currentTaskIndex.value = tasks.value.indexOf(task);
  modalType.value = task.actionType;
  currentTaskData.value = JSON.parse(JSON.stringify(task.data));

  // Reset service-specific inputs when opening modal
  showAddCustomService.value = false;
  newCustomService.value = { name: '', category: '' };
  showAddStandardService.value = false;
  newStandardService.value = '';
  newCategory.value = ''; // Reset new category input

  switch (task.actionType) {
    case 'add_attribute':
      modalTitle.value = 'Attributes';
      break;
    case 'add_links':
      modalTitle.value = 'Add Missing Social Media Profiles';
      break;
    case 'add_url':
    case 'add_website_url':
      modalTitle.value = 'Booking URL';
      break;
    case 'add_description':
      modalTitle.value = 'Business Description';
      break;
    case 'add_category':
      modalTitle.value = 'Business category';
      break;
    case 'add_photo':
    case 'add_logo':
      modalTitle.value = 'Media';
      break;
    case 'add_hours':
      modalTitle.value = 'OPEN HOURS';
      break;
    case 'add_date':
      modalTitle.value = 'Opening Date';
      break;
    case 'add_phone':
      modalTitle.value = 'Phone number';
      break;
    case 'add_services':
      modalTitle.value = 'Services';
      break;
    case 'review_qna':
      modalTitle.value = 'Approve Q&A';
      break;
    default:
      modalTitle.value = 'Task Details';
  }
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  modalType.value = '';
  modalTitle.value = '';
  currentTaskIndex.value = null;
  currentTaskData.value = {};
};

const saveChanges = () => {
  if (currentTaskIndex.value !== null) {
    const task = tasks.value[currentTaskIndex.value];
    task.data = JSON.parse(JSON.stringify(currentTaskData.value));
    task.status = 'completed';
  }
  closeModal();
};

const deleteData = () => {
  if (currentTaskIndex.value !== null) {
    const task = tasks.value[currentTaskIndex.value];
    switch (task.actionType) {
      case 'add_attribute':
        task.data = {
          assistiveHearingLoop: false,
          wheelchairAccessibleRestroom: false,
          wheelchairAccessibleSeating: false,
          genderNeutralRestroom: false,
          wifi: '',
          identifiesAsWomenOwned: false,
          onSiteParking: false,
          freeParkingGarage: false,
          paidParkingGarage: false,
          freeParkingLot: false,
          paidParkingLot: false,
          freeStreetParking: false,
          paidStreetParking: false,
          textingNumber: '',
          whatsApp: '',
          appointmentRequired: false,
          onsiteServices: false,
          onlineAppointments: false,
        };
        break;
      case 'add_links':
        task.data = { links: [{ platform: 'Facebook', url: '' }] };
        break;
      case 'add_url':
      case 'add_website_url':
        task.data = { url: '' };
        break;
      case 'add_description':
        task.data = { description: '' };
        break;
      case 'add_category':
        task.data = { categories: [] };
        break;
      case 'add_photo':
      case 'add_logo':
        task.data = { imageUrl: '', imageName: '' };
        break;
      case 'add_hours':
        task.data = {
          hours: {
            'Monday': { open: '', close: '', closed: false },
            'Tuesday': { open: '', close: '', closed: false },
            'Wednesday': { open: '', close: '', closed: false },
            'Thursday': { open: '', close: '', closed: false },
            'Friday': { open: '', close: '', closed: false },
            'Saturday': { open: '', close: '', closed: false },
            'Sunday': { open: '', close: '', closed: false },
          }
        };
        break;
      case 'add_date':
        task.data = { year: '', month: '', day: '' };
        break;
      case 'add_phone':
        task.data = { phoneNumbers: [{ number: '' }] };
        break;
      case 'add_services':
        task.data = { services: [] };
        break;
      case 'review_qna':
        task.data = {
          question: "What's your current mood as you explore the vibrant tailoring options in Johr Town, Lahore?",
          answer: "I'm feeling excited and inspired as I discover the unique tailoring options in Johr Town!"
        };
        break;
    }
    task.status = 'pending';
  }
  closeModal();
};

const refreshTasks = () => {
  alert('Refreshing tasks...');
  console.log('Tasks refreshed!');
};

const toggleEyeIcon = () => {
  isEyeOpen.value = !isEyeOpen.value;
};

// Functions specific to "Add Missing Social Media Profiles"
const addLink = () => {
  currentTaskData.value.links.push({ platform: 'Facebook', url: '' });
};

const removeLink = (index) => {
  currentTaskData.value.links.splice(index, 1);
};

// Functions specific to "Add Phone Number"
const addPhoneNumber = () => {
  currentTaskData.value.phoneNumbers.push({ number: '' });
};

const removePhoneNumber = (index) => {
  currentTaskData.value.phoneNumbers.splice(index, 1);
};

// Functions specific to "Add Categories"
const addCategory = () => {
  if (newCategory.value.trim() !== '') {
    if (!currentTaskData.value.categories) {
      currentTaskData.value.categories = [];
    }
    currentTaskData.value.categories.push(newCategory.value.trim());
    newCategory.value = '';
  } else {
    alert('Please enter a category name.');
  }
};

const removeCategory = (index) => {
  currentTaskData.value.categories.splice(index, 1);
};


// Functions specific to "Add Services"
const toggleAddCustomService = () => {
  showAddCustomService.value = !showAddCustomService.value;
  if (showAddCustomService.value) {
    showAddStandardService.value = false;
    newCustomService.value = { name: '', category: '' };
  }
};

const cancelAddCustomService = () => {
  showAddCustomService.value = false;
  newCustomService.value = { name: '', category: '' };
};


const addCustomService = () => {
  if (newCustomService.value.name.trim() !== '' && newCustomService.value.category.trim() !== '') {
    if (!currentTaskData.value.services) {
      currentTaskData.value.services = [];
    }
    currentTaskData.value.services.push({ ...newCustomService.value });
    newCustomService.value = { name: '', category: '' };
    showAddCustomService.value = false;
  } else {
    alert('Please enter both service name and category.');
  }
};

const toggleAddStandardService = () => {
  showAddStandardService.value = !showAddStandardService.value;
  if (showAddStandardService.value) {
    showAddCustomService.value = false;
    newStandardService.value = '';
  }
};

const cancelAddStandardService = () => {
  showAddStandardService.value = false;
  newStandardService.value = '';
};

const addStandardService = () => {
  if (newStandardService.value.trim() !== '') {
    if (!currentTaskData.value.services) {
      currentTaskData.value.services = [];
    }
    currentTaskData.value.services.push({ name: newStandardService.value.trim(), category: 'Standard' });
    newStandardService.value = '';
    showAddStandardService.value = false;
  } else {
    alert('Please select a standard service.');
  }
};

const removeService = (index) => {
  currentTaskData.value.services.splice(index, 1);
};

// Function for file uploads (media)
const handleFileUpload = (event) => {
  const file = event.target.files[0];
  if (file) {
    currentTaskData.value.imageName = file.name;
    const reader = new FileReader();
    reader.onload = (e) => {
      currentTaskData.value.imageUrl = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};
</script>

<style scoped>
/* You can add specific styles here if needed for this component */
</style>
