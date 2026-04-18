<template>
  <div class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
    <div :class="[
      'bg-white rounded-xl w-full mx-auto transform transition-all duration-300 scale-100 shadow-xl',
      modalType === 'address'
        ? 'max-w-4xl'
        : modalType === 'attributes'
          ? 'max-w-4xl'
          : 'max-w-lg']" @click.stop>
      <!-- ───────────── Business location (Add address) ───────────── -->
      <div v-if="modalType === 'address'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Business location</h2>
            <p class="text-[#b0b0b0] mt-1 text-sm">
              If customers visit your business, add an address and adjust the pin on the map to its location.
            </p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Form -->
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-white mb-2">Street address line 1</label>
              <input v-model="address.address1" type="text" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium text-white mb-2">Street address line 2 (optional)</label>
              <input v-model="address.address2" type="text" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium text-white mb-2">State</label>
              <input v-model="address.state" type="text" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm disabled:opacity-50 disabled:cursor-not-allowed" />
            </div>

            <div>
              <label class="block text-sm font-medium text-white mb-2">Town / City</label>
              <input v-model="address.city" type="text" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm focus:ring-blue-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-white mb-2">Postcode</label>
              <input v-model="address.postcode" type="text" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium text-white mb-2">Country / Region</label>
              <input v-model="address.country" :disabled="props.isLoading"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md text-[#B0B0B0] bg-transparent text-sm" />
            </div>
          </div>

          <!-- Google Map -->
          <div class="relative">
            <div class="absolute top-2 left-2 z-10">
              <button @click="toggleAdjust"
                class="bg-white/90 text-white border-1 border-gray-700 text-sm px-3 py-1 rounded-md shadow">
                {{ isAdjusting ? 'Done' : 'Adjust' }}
              </button>
            </div>
            <div ref="mapEl" class="w-full h-[340px] rounded-lg border-1 border-gray-700"></div>
          </div>
        </div>

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveAddress" :disabled="props.isLoading" class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium
           disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2
           min-w-[140px] justify-center transition-all duration-200">
            <svg v-if="props.isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <span>{{ props.isLoading ? 'Saving...' : 'Save Changes' }}</span>
          </button>

          <button @click="$emit('close')" class="text-[#b0b0b0]" :disabled="props.isLoading">
            Cancel
          </button>
        </div>

      </div>

      <!-- ───────────── Website URL ───────────── -->
      <div v-else-if="modalType === 'website'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Website</h2>
            <p class="text-[#b0b0b0] text-sm mt-1">Add the link to your website.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <input v-model="websiteUrl" type="url" placeholder="https://..."
          class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0]" />

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveWebsite"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium">
            Save Changes
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Booking URL ───────────── -->
      <div v-else-if="modalType === 'booking'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <h2 class="text-2xl font-semibold text-white">Booking URL</h2>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <input v-model="bookingUrl" type="url" placeholder="https://..."
          class="w-full px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveBooking"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium">
            Save Changes
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Opening Date ───────────── -->
      <div v-else-if="modalType === 'date'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-2">
          <div>
            <h2 class="text-2xl font-semibold text-white">Opening Date</h2>
            <p class="text-[#b0b0b0] mt-1">Add the date that you opened or will open at this address.</p>
            <p v-if="formattedExistingOpening" class="text-xs text-gray-500">
              Current: <span class="font-medium">{{ formattedExistingOpening }}</span>
            </p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]" :disabled="props.isLoading">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-white mb-2">Year</label>
            <select v-model="opening.year" :disabled="props.isLoading"
              class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0] disabled:opacity-50 disabled:cursor-not-allowed">
              <option value="" class="bg-[#0B0B1F]">Select year</option>
              <option v-for="year in yearOptions" :key="year" :value="String(year)" class="bg-[#0B0B1F]">{{ year }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-white mb-2">Month</label>
            <select v-model="opening.month" :disabled="props.isLoading"
              class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0] disabled:opacity-50 disabled:cursor-not-allowed">
              <option value="" class="bg-[#0B0B1F]">Select</option>
              <option v-for="m in months" :key="m" :value="m" class="bg-[#0B0B1F]">{{ m }}</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-white mb-2">Date</label>
            <select v-model="opening.day" :disabled="props.isLoading"
              class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0] disabled:opacity-50 disabled:cursor-not-allowed">
              <option value="" class="bg-[#0B0B1F]">Select</option>
              <option v-for="d in 31" :key="d" :value="String(d)" class="bg-[#0B0B1F]">{{ d }}</option>
            </select>
          </div>
        </div>

        <div class="flex items-center justify-between mt-6">
          <div class="flex items-center gap-4">
            <button @click="saveOpeningDate" :disabled="props.isLoading"
              class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 min-w-[140px] justify-center transition-all duration-200">
              <svg v-if="props.isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              <span>{{ props.isLoading ? 'Saving...' : 'Save Changes' }}</span>
            </button>
            <button @click="$emit('close')" class="text-[#b0b0b0]" :disabled="props.isLoading">
              Cancel
            </button>
          </div>
        </div>
      </div>

      <!-- ───────────── Business Category (scrolling dropdown) ───────────── -->
      <div v-else-if="modalType === 'category'" class="p-6 ">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Business category</h2>
            <p class="text-[#b0b0b0] mt-1">Help customers find your business by industry.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <label class="block text-sm font-medium text-white mb-2">Primary category</label>
        <select v-model="category.primary"
          class="w-full px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          <!-- Long list so the native select opens with a scrollbar like your screenshot -->
          <option value="Piano moving service">Piano moving service</option>
          <option value="Moving company">Moving company</option>
          <option value="Delivery service">Delivery service</option>
          <option value="Restaurant">Restaurant</option>
          <option value="Family restaurant">Family restaurant</option>
          <option value="Fast food restaurant">Fast food restaurant</option>
          <option value="Italian restaurant">Italian restaurant</option>
          <option value="Mexican restaurant">Mexican restaurant</option>
          <option value="Chinese restaurant">Chinese restaurant</option>
          <option value="Indian restaurant">Indian restaurant</option>
          <option value="Thai restaurant">Thai restaurant</option>
          <option value="Coffee shop">Coffee shop</option>
          <option value="Bakery">Bakery</option>
          <option value="Barber shop">Barber shop</option>
          <option value="Hair salon">Hair salon</option>
          <option value="Nail salon">Nail salon</option>
          <option value="Plumber">Plumber</option>
          <option value="Electrician">Electrician</option>
          <option value="HVAC contractor">HVAC contractor</option>
          <option value="Painter">Painter</option>
          <option value="Photographer">Photographer</option>
          <option value="Real estate agency">Real estate agency</option>
          <option value="Hotel">Hotel</option>
          <option value="Motel">Motel</option>
          <option value="Gym">Gym</option>
          <option value="Yoga studio">Yoga studio</option>
        </select>

        <button class="text-[#275DCD] hover:text-[#1f4fb3] mt-3 text-sm" @click="addSecondary">
          + Add another category
        </button>

        <div v-if="category.secondary.length" class="mt-3 space-y-2">
          <div v-for="(c, i) in category.secondary" :key="i" class="flex gap-2 items-center">
            <input v-model="category.secondary[i]" placeholder="Type a category"
              class="flex-1 px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <button class="text-red-600 text-sm" @click="removeSecondary(i)">Remove</button>
          </div>
        </div>

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveCategory"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium">
            Save Changes
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Logo (same UX as cover) ───────────── -->
      <div v-else-if="modalType === 'logo'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Logo</h2>
            <p class="text-[#b0b0b0] mt-1">Upload a logo for your business.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Uploader OR Preview -->
        <div class="w-full">
          <!-- Uploader -->
          <label v-if="!logoImagePreview" for="logoImageInput" @dragover.prevent="onLogoDragOver"
            @dragleave.prevent="onLogoDragLeave" @drop.prevent="onLogoDrop" :class="[
              'flex flex-col items-center justify-center w-full rounded-xl border-2 border-dashed transition-all cursor-pointer px-5 py-10',
              isLogoDragging ? 'border-blue-500 bg-blue-50' : 'border-gray-700 hover:border-gray-400 bg-gray-50/50'
            ]">
            <input id="logoImageInput" ref="logoImageInput" type="file" accept="image/jpeg,image/jpg" class="hidden"
              @change="onLogoPick" />
            <svg class="w-10 h-10 mb-3" viewBox="0 0 24 24" fill="none">
              <path d="M3 16l5-5 4 4 5-6 4 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
            <div class="text-center">
              <p class="text-sm text-white">
                <span class="font-medium text-[#275DCD] hover:underline">Click to upload</span>
                or drag & drop
              </p>
              <p class="text-xs text-gray-500 mt-1">
                JPG only • Min 10KB • Max 2120x1192px
              </p>
            </div>
          </label>

          <!-- Preview with top-right remove -->
          <div v-else class="relative w-full rounded-xl overflow-hidden bg-gray-100">
            <div class="aspect-[16/9]">
              <img :src="logoImagePreview" alt="Logo preview" class="w-full h-full object-cover bg-white"
                referrerpolicy="no-referrer" crossorigin="anonymous" @error="onLogoImgError" />
            </div>
            <button type="button" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow"
              @click="clearLogoImage" aria-label="Remove image" title="Remove image">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Error -->
        <div v-if="logoError" class="mt-3 text-sm text-red-600 flex items-center gap-2">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
            <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
          </svg>
          <span>{{ logoError }}</span>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4 mt-6">
          <button @click="saveLogoImage" :disabled="props.isLoading || (!logoImageFile && !props.tempLogoUrl)"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] disabled:opacity-50 disabled:cursor-not-allowed text-white px-5 py-2.5 rounded-lg font-medium">
            {{ props.isLoading ? 'Saving...' : 'Save Changes' }}
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>


      <!-- ───────────── Attributes ───────────── -->
      <div v-else-if="modalType === 'attributes'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Attributes</h2>
            <p class="text-[#b0b0b0] mt-1">Add attributes to help customers find your business.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Loading State -->
        <div v-if="props.attributesLoading" class="flex items-center justify-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <span class="ml-2 text-[#b0b0b0]">Loading attributes...</span>
        </div>

        <!-- Attributes List -->
        <div v-else-if="props.attributes && props.attributes.length > 0" class="max-h-96 overflow-y-auto">
          <div v-for="(groupAttrs, groupName) in groupedAttributes" :key="groupName" class="mb-6">
            <h3 class="text-lg font-semibold text-white mb-3 border-b border-gray-700 pb-1">
              {{ groupName }}
            </h3>

            <div class="space-y-3">
              <div v-for="attribute in groupAttrs" :key="attribute.parent" class="p-3 bg-[#18182C] rounded-lg">
                <!-- Boolean attributes -->
                <div v-if="attribute.valueType === 'BOOL'" class="flex items-center space-x-3">
                  <input type="checkbox" :id="attribute.parent" v-model="selectedBools[attribute.parent]"
                    @change="touchedBools[attribute.parent] = true" class="h-4 w-4  border-gray-700 rounded">
                  <label :for="attribute.parent" class="text-sm text-[#B0B0B0] cursor-pointer">
                    {{ attribute.displayName }}
                  </label>
                </div>

                <div v-else-if="attribute.valueType === 'URL'" class="space-y-2">
                  <label :for="attribute.parent" class="block text-sm font-medium text-white">
                    {{ attribute.displayName }}
                  </label>
                  <input type="url" :id="attribute.parent" placeholder="https://..."
                    class="w-full px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>

                <div v-else-if="attribute.valueType === 'REPEATED_ENUM'" class="space-y-2">
                  <label class="block text-sm font-medium text-white">
                    {{ attribute.displayName }}
                  </label>
                  <div
                    class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto border-1 border-gray-700 rounded-md p-3 bg-white">
                    <div v-for="valueOption in attribute.valueMetadata" :key="valueOption.value"
                      class="flex items-center space-x-2">
                      <input type="checkbox" :id="`${attribute.parent}_${valueOption.value}`"
                        class="h-3 w-3 text-blue-600 focus:ring-blue-500 border-gray-700 rounded">
                      <label :for="`${attribute.parent}_${valueOption.value}`"
                        class="text-xs text-[#b0b0b0] cursor-pointer">
                        {{ valueOption.displayName }}
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- No attributes found -->
        <div v-else-if="!attributesLoading" class="text-center py-8">
          <p class="text-gray-500">No attributes found for this business location.</p>
        </div>

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveAttributes"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium">
            Save Changes
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Business Title ───────────── -->
      <div v-else-if="modalType === 'title'" class="p-6  bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Business title</h2>
            <p class="text-[#b0b0b0] mt-1">Update how your business name appears on Google.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]" :disabled="props.isLoading">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <label class="block text-sm font-medium text-white mb-2">Title</label>
        <input v-model="titleVal" type="text" :disabled="props.isLoading" placeholder="Lincoln's Construction"
          class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0] text-sm disabled:opacity-50 disabled:cursor-not-allowed" />

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveTitle" :disabled="props.isLoading || !titleVal"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 min-w-[140px] justify-center transition-all duration-200">
            <svg v-if="props.isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <span>{{ props.isLoading ? 'Saving...' : 'Save Changes' }}</span>
          </button>

          <button @click="$emit('close')" class="text-[#b0b0b0]" :disabled="props.isLoading">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Primary Phone ───────────── -->
      <div v-else-if="modalType === 'phone'" class="p-6  bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Primary phone</h2>
            <p class="text-[#b0b0b0] mt-1">
              Set the main phone number customers will use to reach you.
            </p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]" :disabled="props.isLoading">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <label class="block text-sm font-medium text-white mb-2">Phone number</label>
        <input v-model="phoneVal" type="tel" placeholder="+14155551212" :disabled="props.isLoading"
          class="w-full px-3 py-2 border-1 border-gray-700 rounded-md bg-transparent text-[#B0B0B0] disabled:opacity-50 disabled:cursor-not-allowed" />
        <p class="text-xs text-gray-500 mt-2">
          Use international format (E.164), e.g., <b>+14155551212</b>.
        </p>

        <div class="flex items-center gap-4 mt-6">
          <button @click="savePhone" :disabled="props.isLoading || !phoneVal"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 min-w-[140px] justify-center transition-all duration-200">
            <svg v-if="props.isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <span>{{ props.isLoading ? 'Saving...' : 'Save Changes' }}</span>
          </button>

          <button @click="$emit('close')" class="text-[#b0b0b0]" :disabled="props.isLoading">
            Cancel
          </button>
        </div>
      </div>



      <!-- ───────────── Social Media Links ───────────── -->
      <div v-else-if="modalType === 'social'" class="p-6">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Add Missing Social Media Profiles</h2>
            <p class="text-[#b0b0b0] mt-1">
              Build media profiles across all platforms to secure backlinks and expand your online reach.
            </p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <label class="block text-sm font-medium text-white mb-2">Social Profile</label>

        <div class="space-y-3">
          <div v-for="(row, idx) in socialRows" :key="row.id" class="grid grid-cols-12 gap-2 items-center">
            <div class="col-span-4">
              <div class="flex">
                <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-700 bg-gray-50">
                  <span class="w-5 h-5" v-html="platforms[row.platform].icon"></span>
                </span>
                <select v-model="row.platform"
                  class="flex-1 min-w-0 rounded-r-md border-1 border-gray-700 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option v-for="(p, key) in platforms" :key="key" :value="key">{{ p.label }}</option>
                </select>
              </div>
            </div>

            <div class="col-span-7">
              <input v-model="row.url" placeholder="Web address"
                class="w-full px-3 py-2 border-1 border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <div class="col-span-1 flex justify-end">
              <button @click="removeSocialRow(idx)" class="text-gray-400 hover:text-red-600" title="Remove">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveSocial"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium">
            Save Changes
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- ───────────── Profile Description ───────────── -->
      <div v-else-if="modalType === 'description'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Profile description</h2>
            <p class="text-[#b0b0b0] mt-1 text-sm">Tell customers about your business.</p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <label class="block text-sm font-medium text-white mb-2">Description</label>
        <textarea v-model="profileDesc" rows="8"
          class="w-full px-3 py-2 border-1 border-gray-700 bg-transparent text-[#B0B0B0] text-sm rounded-md "></textarea>

        <div class="flex items-center gap-4 mt-6">
          <button @click="saveProfileDescription" :disabled="props.isLoading" class="bg-[#275DCD] hover:bg-[#1f4fb3] text-white px-5 py-2.5 rounded-lg font-medium
           disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2
           min-w-[140px] justify-center transition-all duration-200">
            <svg v-if="props.isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            <span>{{ props.isLoading ? 'Saving...' : 'Save Changes' }}</span>
          </button>

          <button @click="$emit('close')" class="text-[#b0b0b0]" :disabled="props.isLoading">
            Cancel
          </button>
        </div>
      </div>

      <!-- ───────────── Cover Image ───────────── -->
      <div v-else-if="modalType === 'coverImage'" class="p-6 bg-[#0B0B1F] rounded-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h2 class="text-2xl font-semibold text-white">Cover Image</h2>
            <p class="text-[#b0b0b0] mt-1 text-sm">
              Upload an image to set as your business cover photo.
            </p>
          </div>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Uploader OR Preview (mutually exclusive in same spot) -->
        <div class="w-full">
          <!-- Uploader -->
          <label v-if="!coverImagePreview" for="coverImageInput" @dragover.prevent="onDragOver"
            @dragleave.prevent="onDragLeave" @drop.prevent="onDrop" :class="[
              'flex flex-col items-center justify-center w-full rounded-xl border-2 border-dashed transition-all cursor-pointer px-5 py-10',
              isDragging ? 'border-blue-500 bg-blue-50' : 'border-gray-700 hover:border-gray-400 bg-gray-50/50'
            ]">
            <input id="coverImageInput" ref="coverImageInput" type="file" accept="image/jpeg,image/jpg" class="hidden"
              @change="onCoverImagePick" />
            <svg class="w-10 h-10 mb-3" viewBox="0 0 24 24" fill="none">
              <path d="M3 16l5-5 4 4 5-6 4 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
            <!-- In the Cover Image section of TaskModal.vue -->
            <div class="text-center">
              <p class="text-sm text-white">
                <span class="font-medium text-[#275DCD] hover:underline">Click to upload</span>
                or drag & drop
              </p>
              <p class="text-xs text-gray-500 mt-1">
                JPG only • Min 10KB • Max 2120x1192px
              </p>
            </div>
          </label>

          <!-- Preview with top-right remove -->
          <div v-else class="relative w-full rounded-xl overflow-hidden bg-gray-100">
            <div class="aspect-[16/9]">
              <img :src="coverImagePreview" alt="Cover image preview" class="w-full h-full object-cover"
                referrerpolicy="no-referrer" crossorigin="anonymous" @error="onCoverImgError" />
            </div>
            <button type="button" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow"
              @click="clearCoverImage" aria-label="Remove image" title="Remove image">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Error -->
        <div v-if="coverError" class="mt-3 text-sm text-red-600 flex items-center gap-2">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
            <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
          </svg>
          <span>{{ coverError }}</span>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4 mt-6">
          <button @click="saveCoverImage" :disabled="props.isLoading || (!coverImageFile && !props.tempCoverUrl)"
            class="bg-[#275DCD] hover:bg-[#1f4fb3] disabled:opacity-50 disabled:cursor-not-allowed text-white px-5 py-2.5 rounded-lg font-medium">
            {{ props.isLoading ? 'Saving...' : 'Save Changes' }}
          </button>
          <button @click="$emit('close')" class="text-[#b0b0b0]">Cancel</button>
        </div>
      </div>

      <!-- Fallback -->
      <div v-else class="p-6">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-white">Settings</h2>
          <button @click="$emit('close')" class="text-gray-400 hover:text-[#b0b0b0]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <p class="text-[#b0b0b0]">This modal is not configured yet.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, watch, computed, nextTick, onMounted } from 'vue'

const props = defineProps({
  modalType: { type: String, required: true },
  gmapsKey: { type: String, default: '' }, // pass from parent
  isLoading: { type: Boolean, default: false },
  attributes: { type: Array, default: () => [] },
  attributesLoading: { type: Boolean, default: false },
  profileDescription: { type: String, default: '' },
  initialAddress: { type: Object, default: null },
  initialTitle: { type: String, default: '' },
  initialPhone: { type: String, default: '' },
  tempCoverUrl: { type: String, default: '' },
  tempLogoUrl: { type: String, default: '' },
  coverFallbackUrl: { type: String, default: '' },
  logoFallbackUrl: { type: String, default: '' },
  initialWebsite: { type: String, default: '' },
  initialOpeningDate: { type: Object, default: null }
})
const emit = defineEmits(['close', 'save'])



const logoImagePreview = ref('')
const logoImageFile = ref(null)
const logoImageInput = ref(null)
const isLogoDragging = ref(false)
const logoError = ref('')
const logoImageUrl = ref('')

function onCoverImgError() {
  if (props.coverFallbackUrl && coverImagePreview.value !== props.coverFallbackUrl) {
    coverImagePreview.value = props.coverFallbackUrl
    return
  }
  coverImagePreview.value = ''
}

function onLogoImgError() {
  if (props.logoFallbackUrl && logoImagePreview.value !== props.logoFallbackUrl) {
    logoImagePreview.value = props.logoFallbackUrl
    return
  }
  logoImagePreview.value = ''
}


function hasNestedData(attribute) {
  if (!attribute) return false
  if (attribute.valueType === 'REPEATED_ENUM') return true
  const vm = attribute.valueMetadata
  if (Array.isArray(vm)) {
    return vm.some(
      (item) =>
        typeof item === 'object' &&
        item !== null &&

        Object.values(item).some((v) => typeof v === 'object' && v !== null)
    )
  }
  return typeof vm === 'object' && vm !== null
}

// ================= LOGO uploader helpers =================
const LOGO_MIN_BYTES = 10240
const LOGO_MAX_BYTES = 5 * 1024 * 1024
const LOGO_MAX_WIDTH = 2120
const LOGO_MAX_HEIGHT = 1192

function validateLogoFile(file) {
  logoError.value = ''
  if (!file) { logoError.value = 'No file selected.'; return false }
  const isJpg = file.type === 'image/jpeg' || file.type === 'image/jpg'
  if (!isJpg) { logoError.value = 'Only JPG images are allowed.'; return false }
  if (file.size < LOGO_MIN_BYTES) { logoError.value = 'Image size must be at least 10KB.'; return false }
  if (file.size > LOGO_MAX_BYTES) { logoError.value = 'Image size must be less than 5MB.'; return false }
  return true
}

function applyLogoFile(file) {
  if (!validateLogoFile(file)) return
  const img = new Image()
  const reader = new FileReader()
  reader.onload = (e) => {
    img.onload = () => {
      if (img.width > LOGO_MAX_WIDTH || img.height > LOGO_MAX_HEIGHT) {
        logoError.value = `Image dimensions too large. Maximum: ${LOGO_MAX_WIDTH}x${LOGO_MAX_HEIGHT}px. Your image: ${img.width}x${img.height}px`
        logoImageFile.value = null
        logoImagePreview.value = ''
        return
      }
      logoImageFile.value = file
      logoImagePreview.value = e.target.result
      uploadLogoToServer(file)
    }
    img.src = e.target.result
  }
  reader.readAsDataURL(file)
}

function uploadLogoToServer(file) {
  logoError.value = ''
  emit('save', { type: 'uploadTempLogoImage', data: file })
}

function onLogoDragOver() { isLogoDragging.value = true }
function onLogoDragLeave() { isLogoDragging.value = false }
function onLogoDrop(e) {
  isLogoDragging.value = false
  const file = e.dataTransfer?.files?.[0]
  if (file) applyLogoFile(file)
}

function onLogoPick(event) {
  const file = event.target.files?.[0]
  if (file) applyLogoFile(file)
}

function clearLogoImage() {
  logoImageFile.value = null
  logoImagePreview.value = ''
  logoError.value = ''
  logoImageUrl.value = ''
  if (logoImageInput?.value) logoImageInput.value.value = ''
}

function saveLogoImage() {
  const url = logoImageUrl.value || props.tempLogoUrl
  if (!url) {
    logoError.value = 'Please upload a logo first'
    return
  }
  emit('save', { type: 'logoImage', data: { url } })
}



/* ───── Attributes ───── */
const attributesLoading = ref(false)
const selectedBools = reactive({})
const originalBools = reactive({})
const touchedBools = reactive({})
const profileDesc = ref('')
const titleVal = ref('')
const phoneVal = ref('')

const coverImagePreview = ref('')
const coverImageFile = ref(null)

/* NEW: cover image helpers */
const coverImageInput = ref(null)
const isDragging = ref(false)
const coverError = ref('')

function bytesToSize(bytes) {
  if (!bytes) return ''
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(1024))
  return `${(bytes / Math.pow(1024, i)).toFixed(1)} ${sizes[i]}`
}

function validateFile(file) {
  coverError.value = ''
  if (!file) {
    coverError.value = 'No file selected.'
    return false
  }

  const isJpg = file.type === 'image/jpeg' || file.type === 'image/jpg'
  if (!isJpg) {
    coverError.value = 'Only JPG images are allowed.'
    return false
  }

  if (file.size < 10240) {
    coverError.value = 'Image size must be at least 10KB.'
    return false
  }

  if (file.size > 5 * 1024 * 1024) {
    coverError.value = 'Image size must be less than 5MB.'
    return false
  }

  return true
}

const coverImageUrl = ref('')


function applyFile(file) {
  if (!validateFile(file)) return

  const img = new Image()
  const reader = new FileReader()

  reader.onload = (e) => {
    img.onload = () => {
      if (img.width > 2120 || img.height > 1192) {
        coverError.value = `Image dimensions too large. Maximum: 2120x1192px. Your image: ${img.width}x${img.height}px`
        coverImageFile.value = null
        coverImagePreview.value = ''
        return
      }

      coverImageFile.value = file
      coverImagePreview.value = e.target.result
      uploadImageToServer(file)
    }

    img.src = e.target.result
  }

  reader.readAsDataURL(file)
}

async function uploadImageToServer(file) {
  coverError.value = ''
  emit('save', { type: 'uploadTempImage', data: file })
}

function onDragOver() { isDragging.value = true }
function onDragLeave() { isDragging.value = false }
function onDrop(e) {
  isDragging.value = false
  const file = e.dataTransfer?.files?.[0]
  if (file) applyFile(file)
}

function onCoverImagePick(event) {
  const file = event.target.files?.[0]
  if (file) applyFile(file)
}

function clearCoverImage() {
  coverImageFile.value = null
  coverImagePreview.value = ''
  coverError.value = ''
  coverImageUrl.value = ''
  if (coverImageInput?.value) coverImageInput.value.value = ''
}

function saveCoverImage() {
  const url = coverImageUrl.value || props.tempCoverUrl
  if (!url) {
    coverError.value = 'Please upload an image first'
    return
  }
  emit('save', { type: 'coverImage', data: { url } })
}

function seedSelectedBools() {
  (props.attributes || []).forEach(attr => {
    const skipGroup = (attr.groupDisplayName || '').trim() === 'Place page URLs'
    const isLang = (attr.displayName || '').trim() === 'Language assistance' ||
      (attr.parent || '').trim() === 'attributes/languages_spoken'
    if (skipGroup || isLang) return
    if (attr.valueType === 'BOOL') {
      originalBools[attr.parent] = isBoolChecked(attr)
      selectedBools[attr.parent] = false
      delete touchedBools[attr.parent]
    }
  })
}

const COUNTRY_DIAL = {
  US: '1', CA: '1', GB: '44', AU: '61', PK: '92', IN: '91', DE: '49',
  FR: '33', IT: '39', ES: '34', NL: '31', BE: '32', SE: '46', NO: '47',
  DK: '45', IE: '353', NZ: '64', SG: '65', AE: '971', SA: '966'
}

function toE164(raw, fallbackRegion = 'US') {
  if (!raw || typeof raw !== 'string') throw new Error('Enter a phone number.')
  let s = raw.trim()

  s = s.replace(/[()\-\s\.]/g, '')
  if (s.startsWith('00')) s = '+' + s.slice(2)
  if (s[0] !== '+') {
    const cc = COUNTRY_DIAL[fallbackRegion?.toUpperCase()] || COUNTRY_DIAL.US
    s = '+' + cc + s.replace(/^0+/, '')
  }

  s = '+' + s.replace(/^\++/, '')

  if (!/^\+\d{6,15}$/.test(s)) {
    throw new Error('Enter a valid E.164 phone (e.g. +14155551212)')
  }
  return s
}

const isBoolChecked = (attribute) => {
  if (!attribute || !Array.isArray(attribute.valueMetadata)) return false
  const truthy = (v) =>
    v === true || v === 'true' || v === 1 || v === '1' || String(v).toLowerCase() === 'yes'
  return attribute.valueMetadata.some(vm => truthy(vm.value))
}

const groupedAttributes = computed(() => {
  const groups = {}
  if (props.attributes && props.attributes.length > 0) {
    props.attributes.forEach(attr => {
      if ((attr.groupDisplayName || '').trim() === 'Place page URLs') return
      if (
        (attr.displayName || '').trim() === 'Language assistance' ||
        (attr.parent || '').trim() === 'attributes/languages_spoken'
      ) return
      if (hasNestedData(attr)) return
      const groupName = attr.groupDisplayName || 'Other'
      if (!groups[groupName]) groups[groupName] = []
      groups[groupName].push(attr)
    })
  }
  return groups
})

/* ───── Utilities: Google Maps loader ───── */
function loadGoogleMaps(key) {
  if (window.google && window.google.maps) return Promise.resolve(window.google)
  if (!window._gmapsPromise) {
    window._gmapsPromise = new Promise((resolve, reject) => {
      const s = document.createElement('script')
      s.src = `https://maps.googleapis.com/maps/api/js?key=${key}&libraries=places`
      s.async = true
      s.onerror = reject
      s.onload = () => resolve(window.google)
      document.head.appendChild(s)
    })
  }
  return window._gmapsPromise
}

/* ───── Address state + Google Map ───── */
const address = reactive({
  address1: '',
  address2: '',
  city: '',
  postcode: '',
  state: '',
  country: 'US',
  lat: 40.7128,
  lng: -74.0060
})
const mapEl = ref(null)
let map, marker, geocoder
const isAdjusting = ref(false)

const currentYear = new Date().getFullYear()
const yearOptions = ref([])

for (let year = currentYear; year >= 1900; year--) {
  yearOptions.value.push(year)
}

function initMap() {
  if (!mapEl.value || !window.google) return
  const center = { lat: address.lat, lng: address.lng }
  map = new google.maps.Map(mapEl.value, {
    center,
    zoom: 12,
    mapTypeControl: false,
    streetViewControl: false,
    fullscreenControl: false
  })
  marker = new google.maps.Marker({
    position: center,
    map,
    draggable: isAdjusting.value
  })
  geocoder = new google.maps.Geocoder()

  marker.addListener('dragend', () => {
    const pos = marker.getPosition()
    address.lat = pos.lat()
    address.lng = pos.lng()
  })
}

function toggleAdjust() {
  isAdjusting.value = !isAdjusting.value
  if (marker) marker.setDraggable(isAdjusting.value)
}

let geocodeTimer
function scheduleGeocode() {
  clearTimeout(geocodeTimer)
  geocodeTimer = setTimeout(() => {
    if (!geocoder) return
    const parts = [address.address1, address.city, address.postcode, address.country].filter(Boolean).join(', ')
    if (!parts) return
    geocoder.geocode({ address: parts }, (results, status) => {
      if (status === 'OK' && results[0]) {
        const loc = results[0].geometry.location
        address.lat = loc.lat()
        address.lng = loc.lng()
        map.setCenter(loc)
        map.setZoom(13)
        marker.setPosition(loc)
      }
    })
  }, 500)
}

watch(() => [address.address1, address.city, address.postcode, address.country], scheduleGeocode)

/* ───── Website + Booking ───── */
const websiteUrl = ref('')
const bookingUrl = ref('')

/* ───── Opening Date ───── */
const months = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
]
const opening = reactive({ year: '', month: '', day: '' })

function monthNameFromNumber(n) {
  if (!n) return ''
  const i = Number(n) - 1
  return months[i] ?? ''
}

const formattedExistingOpening = computed(() => {
  const o = props.initialOpeningDate
  if (!o || !o.year) return ''
  const m = o.month ? monthNameFromNumber(o.month) : ''
  const d = o.day ? String(o.day) : ''
  const parts = []
  if (m) parts.push(m.slice(0, 3))
  if (d) parts.push(d + ',')
  const left = parts.join(' ')
  return left ? `${left} ${o.year}` : String(o.year)
})

/* ───── Category ───── */
const category = reactive({
  primary: 'Piano moving service',
  secondary: []
})
function addSecondary() { category.secondary.push('') }
function removeSecondary(i) { category.secondary.splice(i, 1) }

/* ───── Logo upload ───── */
// const logoInput = ref(null)
// const logoFile = ref(null)
// const logoPreview = ref('')
// function onLogoPick(e) {
//   const f = e.target.files?.[0]
//   if (!f) return
//   logoFile.value = f
//   const r = new FileReader()
//   r.onload = ev => (logoPreview.value = ev.target?.result)
//   r.readAsDataURL(f)
// }

/* ───── Social rows ───── */
const platforms = {
  pinterest: { label: 'Pinterest', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="10" fill="#E60023"/></svg>` },
  tiktok: { label: 'TikTok', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="10" fill="#111"/></svg>` },
  twitter: { label: 'X (Twitter)', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><rect x="2" y="2" width="20" height="20" rx="5" fill="#000"/></svg>` },
  youtube: { label: 'YouTube', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><rect x="3" y="6" width="18" height="12" rx="3" fill="#FF0000"/><polygon points="10,9 16,12 10,15" fill="#fff"/></svg>` },
  facebook: { label: 'Facebook', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="10" fill="#1877F2"/></svg>` },
  instagram: { label: 'Instagram', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><linearGradient id="ig" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#feda75"/><stop offset="0.5" stop-color="#d62976"/><stop offset="1" stop-color="#4f5bd5"/></linearGradient><rect x="2" y="2" width="20" height="20" rx="6" fill="url(#ig)"/></svg>` },
  linkedin: { label: 'LinkedIn', icon: `<svg viewBox="0 0 24 24" width="20" height="20"><rect x="2" y="2" width="20" height="20" rx="5" fill="#0A66C2"/></svg>` }
}
const socialRows = ref([
  { id: 1, platform: 'pinterest', url: '' },
  { id: 2, platform: 'tiktok', url: '' },
  { id: 3, platform: 'twitter', url: '' },
  { id: 4, platform: 'youtube', url: '' },
  { id: 5, platform: 'facebook', url: '' },
  { id: 6, platform: 'instagram', url: '' },
  { id: 7, platform: 'linkedin', url: '' }
])
function removeSocialRow(index) { socialRows.value.splice(index, 1) }

/* ───── Save actions ───── */
function saveAddress() {
  console.log('[TaskModal] saveAddress clicked. Payload:', { ...address })
  emit('save', { type: 'address', data: { ...address } })
}
function saveWebsite() { emit('save', { type: 'website', data: { url: websiteUrl.value } }) }
function saveBooking() { emit('save', { type: 'booking', data: { url: bookingUrl.value } }) }
function saveOpeningDate() {
  console.log('Modal: Emitting save event with data:', {
    year: opening.year,
    month: opening.month,
    day: opening.day
  })
  emit('save', {
    type: 'date',
    data: {
      year: opening.year,
      month: opening.month,
      day: opening.day
    }
  })
}

function saveProfileDescription() {
  emit('save', {
    type: 'profileUpdate',
    data: {
      profile: {
        description: profileDesc.value || ''
      }
    }
  })
}
function saveCategory() { emit('save', { type: 'category', data: { primary: category.primary, secondary: category.secondary } }) }
// function saveLogo() { emit('save', { type: 'logo', data: { hasFile: !!logoFile.value } }) }
function saveSocial() { emit('save', { type: 'social', data: socialRows.value.map(r => ({ platform: r.platform, url: r.url })) }) }
function saveAttributes() {
  const changedNames = Object.keys(touchedBools)
  if (changedNames.length === 0) {
    emit('close')
    return
  }
  const attributes = changedNames.map(name => ({
    name,
    valueType: 'BOOL',
    values: [!!selectedBools[name]]
  }))
  const mask = changedNames.join(',')
  emit('save', { type: 'attributesUpdate', data: { attributes, mask } })
}

function saveTitle() {
  emit('save', { type: 'title', data: { title: titleVal.value } })
}

function savePhone() {
  try {
    const region = (address?.country || 'US').toUpperCase()
    const normalized = toE164(phoneVal.value, region)
    emit('save', { type: 'phone', data: { phone: normalized } })
  } catch (e) {
    emit('save', { type: 'validation-error', message: e.message || 'Invalid phone number' })
  }
}

watch(() => props.modalType, async (t) => {
  if (t === 'address') {
    const ia = props.initialAddress || {}
    address.address1 = ia.addressLines?.[0] || ''
    address.address2 = ia.addressLines?.[1] || ''
    address.city = ia.locality || ''
    address.state = ia.administrativeArea || ''
    address.postcode = ia.postalCode || ''
    address.country = ia.regionCode || 'US'

    await nextTick()
    await loadGoogleMaps(props.gmapsKey)
    initMap()
    scheduleGeocode()
  } else if (t === 'website') {
    websiteUrl.value = props.initialWebsite || ''
  } else if (t === 'booking') {
    bookingUrl.value = ''
  } else if (t === 'date') {
    const o = props.initialOpeningDate || null
    opening.year = o?.year ? String(o.year) : ''
    opening.month = o?.month ? monthNameFromNumber(o.month) : ''
    opening.day = o?.day ? String(o.day) : ''
  } else if (t === 'category') {
    category.primary = 'Piano moving service'
    category.secondary = []
  }
  //  else if (t === 'logo') {
  // logoFile.value = null
  // logoPreview.value = ''
  // }
  else if (t === 'social') {
    socialRows.value = [
      { id: 1, platform: 'pinterest', url: '' },
      { id: 2, platform: 'tiktok', url: '' },
      { id: 3, platform: 'twitter', url: '' },
      { id: 4, platform: 'youtube', url: '' },
      { id: 5, platform: 'facebook', url: '' },
      { id: 6, platform: 'instagram', url: '' },
      { id: 7, platform: 'linkedin', url: '' }
    ]
  }
  else if (t === 'description') {
    profileDesc.value = props.profileDescription || ''
  } else if (t === 'phone') {                    // ⬅️ NEW
    phoneVal.value = props.initialPhone || ''
  } else if (t === 'title') {
    titleVal.value = props.initialTitle || ''
  } else if (t === 'coverImage') {
    coverImageFile.value = null
    coverImagePreview.value = props.tempCoverUrl || ''
    coverImageUrl.value = props.tempCoverUrl || ''
    coverError.value = ''
    isDragging.value = false
    if (coverImageInput?.value) coverImageInput.value.value = ''
  } else if (t === 'logo') {
    logoImageFile.value = null
    logoImagePreview.value = props.tempLogoUrl || ''
    logoImageUrl.value = props.tempLogoUrl || ''
    logoError.value = ''
    isLogoDragging.value = false
    if (logoImageInput?.value) logoImageInput.value.value = ''
  } else if (t === 'attributes') {
    emit('save', { type: 'fetchAttributes' })
  }
}, { immediate: true })

watch(() => props.attributes, (arr) => {
  Object.keys(touchedBools).forEach(k => delete touchedBools[k])
  if (arr && arr.length) seedSelectedBools()
}, { immediate: true })

watch(() => props.modalType, (t) => {
  if (t === 'description') {
    profileDesc.value = props.profileDescription || ''
  }
})

watch(() => props.isLoading, (newVal, oldVal) => {
  console.log('Modal: Loading state changed from', oldVal, 'to', newVal)
})

// hydrate logo from parent temp url
watch(
  () => props.tempLogoUrl,
  (url) => {
    logoImageUrl.value = url || ''
    if (url && !logoImagePreview.value) {
      logoImagePreview.value = url
    }
  },
  { immediate: true }
)


watch(
  () => props.tempCoverUrl,
  (url) => {
    coverImageUrl.value = url || ''
    if (url && !coverImagePreview.value) {
      coverImagePreview.value = url
    }
  },
  { immediate: true }
)

</script>

<style>
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>