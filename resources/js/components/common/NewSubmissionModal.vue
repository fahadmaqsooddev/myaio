<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="4xl" :closable="true">
    <template #header>
      <div class="pt-6 px-8 pb-2">
        <h3 class="text-2xl font-bold text-gray-900 mb-1">Submit Business Info</h3>
        <div class="flex space-x-4 mt-4 text-sm font-medium">
          <button
            v-for="step in steps"
            :key="step.id"
            @click="currentStep = step.id"
            :class="{
              'text-blue-600 border-b-2 border-blue-600': currentStep === step.id,
              'text-gray-500 hover:text-gray-700': currentStep !== step.id
            }"
            class="pb-2"
          >
            {{ step.name }}
          </button>
        </div>
      </div>
    </template>

    <template #default>
      <div class="p-6">
        <!-- Step 1: Select Business -->
        <div v-if="currentStep === 1">
          <div class="mb-6">
            <label for="business-select" class="block text-sm font-medium text-gray-700">Business</label>
            <select
              id="business-select"
              v-model="selectedBusiness"
              class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
            >
              <option value="Test zulqarnain lab">Test zulqarnain lab</option>
              <option value="Another Business">Another Business</option>
            </select>
          </div>

          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Data Aggregator & Pricing</h4>
            <div class="flex items-center mb-3">
              <input type="checkbox" id="select-all" v-model="selectAllAggregators" @change="toggleSelectAll" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
              <label for="select-all" class="ml-2 text-sm font-medium text-gray-900">Select all and <span class="text-green-600 font-semibold">save 20%</span> on your submission</label>
            </div>

            <div class="space-y-3 border border-gray-200 rounded-md p-4">
              <div v-for="aggregator in dataAggregators" :key="aggregator.id" class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                <div class="flex items-center">
                  <input
                    type="checkbox"
                    :id="aggregator.id"
                    v-model="aggregator.selected"
                    @change="updateSelectAllStatus"
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                  >
                  <label :for="aggregator.id" class="ml-3 text-sm font-medium text-gray-900 flex items-center">
                    <img :src="aggregator.icon" alt="" class="w-5 h-5 mr-2" v-if="aggregator.icon">
                    {{ aggregator.name }}
                  </label>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                  <span>{{ aggregator.regions }}</span>
                  <span class="ml-4">{{ aggregator.credits }} credits</span>
                  <button v-if="aggregator.info" class="ml-2 text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 2: Location -->
        <div v-else-if="currentStep === 2">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="business-name" class="block text-sm font-medium text-gray-700">* Business Name</label>
              <input type="text" id="business-name" v-model="locationData.businessName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="business-website" class="block text-sm font-medium text-gray-700">* Business Website URL</label>
              <input type="text" id="business-website" v-model="locationData.businessWebsite" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="https://sqrindle.com">
            </div>
          </div>

          <div class="mb-4">
            <span class="block text-sm font-medium text-gray-700">Is this a Service Area Business (SAB)?</span>
            <div class="mt-2 flex space-x-4">
              <label class="inline-flex items-center">
                <input type="radio" v-model="locationData.isSAB" :value="true" class="form-radio text-blue-600">
                <span class="ml-2 text-sm text-gray-900">Yes</span>
              </label>
              <label class="inline-flex items-center">
                <input type="radio" v-model="locationData.isSAB" :value="false" class="form-radio text-blue-600">
                <span class="ml-2 text-sm text-gray-900">No</span>
              </label>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="country" class="block text-sm font-medium text-gray-700">* Country</label>
              <select id="country" v-model="locationData.country" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select Country</option>
                <option value="US">United States</option>
                <option value="CA">Canada</option>
                <option value="PK">Pakistan</option>
                <!-- Add more countries as needed -->
              </select>
            </div>
            <div>
              <label for="town-city" class="block text-sm font-medium text-gray-700">* Town / City</label>
              <input type="text" id="town-city" v-model="locationData.townCity" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="lahore">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="state-county-region" class="block text-sm font-medium text-gray-700">* State / County / Region</label>
              <input type="text" id="state-county-region" v-model="locationData.stateCountyRegion" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="zip-postcode" class="block text-sm font-medium text-gray-700">* Zip / PostCode</label>
              <input type="text" id="zip-postcode" v-model="locationData.zipPostcode" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>

          <div class="mb-4">
            <label for="address-line-1" class="block text-sm font-medium text-gray-700">* Address Line 1</label>
            <input type="text" id="address-line-1" v-model="locationData.addressLine1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="johr town lahore">
            <p class="mt-1 text-xs text-gray-500 flex items-center">
              <svg class="w-4 h-4 mr-1 text-blue-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
              Do not include PO BOX in the address because it won't be accepted by the Aggregators.
            </p>
          </div>

          <div class="mb-4">
            <label for="address-line-2" class="block text-sm font-medium text-gray-700">Address Line 2 (Optional)</label>
            <input type="text" id="address-line-2" v-model="locationData.addressLine2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
          </div>

          <p class="text-xs text-red-600">* Fields marked with * are required.</p>
        </div>

        <!-- Step 3: Media -->
        <div v-else-if="currentStep === 3">
          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Logo</h4>
            <div
              class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center relative"
              @dragover.prevent="handleDragOverLogo"
              @dragleave.prevent="handleDragLeaveLogo"
              @drop.prevent="handleDropLogo"
              :class="{'border-blue-500 bg-blue-50': isDraggingLogo}"
            >
              <input type="file" ref="logoInput" @change="handleLogoUpload" accept="image/jpeg, image/png" class="hidden">
              <img src="https://placehold.co/40x40/E2E8F0/A0AEC0?text=Upload" alt="Upload icon" class="mx-auto mb-3 w-10 h-10 object-contain">
              <p class="text-gray-500">Drop your logo here, or</p>
              <button @click="$refs.logoInput.click()" class="text-blue-600 text-sm mt-1">click to browse</button>
              <p class="text-gray-500 text-xs mt-1">Format: JPG, PNG</p>
              <div v-if="mediaData.logoPreview" class="mt-4">
                <img :src="mediaData.logoPreview" alt="Logo Preview" class="max-h-24 mx-auto rounded-md">
                <button @click="removeLogo" class="text-red-600 text-xs mt-2">Remove</button>
              </div>
            </div>
          </div>

          <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Business Photos (maximum: 3)</h4>
            <div
              class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center relative"
              @dragover.prevent="handleDragOverPhotos"
              @dragleave.prevent="handleDragLeavePhotos"
              @drop.prevent="handleDropPhotos"
              :class="{'border-blue-500 bg-blue-50': isDraggingPhotos}"
            >
              <input type="file" ref="photosInput" @change="handlePhotosUpload" accept="image/*" multiple class="hidden">
              <img src="https://placehold.co/40x40/E2E8F0/A0AEC0?text=Upload" alt="Upload icon" class="mx-auto mb-3 w-10 h-10 object-contain">
              <p class="text-gray-500">Drop your image(s) here,</p>
              <button @click="$refs.photosInput.click()" class="text-blue-600 text-sm mt-1">or click to browse</button>
              <p class="text-gray-500 text-xs mt-1">Up to 2MB</p>
              <div v-if="mediaData.photoPreviews.length" class="mt-4 flex flex-wrap justify-center gap-4">
                <div v-for="(photo, index) in mediaData.photoPreviews" :key="index" class="relative">
                  <img :src="photo" alt="Business Photo" class="w-24 h-24 object-cover rounded-md">
                  <button @click="removePhoto(index)" class="absolute top-0 right-0 bg-red-500 text-white rounded-full p-1 text-xs">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 4: Contact Info -->
        <div v-else-if="currentStep === 4">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="contact-first-name" class="block text-sm font-medium text-gray-700">Contact First Name (Optional)</label>
              <input type="text" id="contact-first-name" v-model="contactData.firstName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="contact-last-name" class="block text-sm font-medium text-gray-700">Contact Last Name (Optional)</label>
              <input type="text" id="contact-last-name" v-model="contactData.lastName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="contact-email" class="block text-sm font-medium text-gray-700">Contact Email (Optional)</label>
              <input type="email" id="contact-email" v-model="contactData.email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
              <!-- Phone Number -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> Phone number
                  </label>
                  <VueTelInput
                    v-model="contactData.phoneNumber"
                    :inputOptions="{
                      placeholder: 'Enter phone number',
                      required: true,
                      name: 'phone',
                      autocomplete: 'off',
                      class: `w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-1 text-sm bg-white ${phoneError ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-purple-500 focus:border-purple-500'}`
                    }"
                    :dropdownOptions="{
                      showDialCodeInSelection: true,
                      showFlags: true,
                      showSearchBox: true
                    }"
                    :autoDefaultCountry="false"
                    :defaultCountry="selectedCountry"
                    mode="international"
                    @country-changed="onCountryChanged"
                    @on-input="onPhoneInput"
                    @keypress="onPhoneKeypress"
                  />
                  <p v-if="phoneError" class="mt-1 text-sm text-red-600">{{ phoneError }}</p>
                </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="fax-number" class="block text-sm font-medium text-gray-700">Fax number (Optional)</label>
              <input type="text" id="fax-number" v-model="contactData.faxNumber" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="opening-date" class="block text-sm font-medium text-gray-700">Opening Date (Optional)</label>
              <input type="month" id="opening-date" v-model="contactData.openingDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>
          <p class="text-xs text-red-600">* Fields marked with * are required.</p>
        </div>

        <!-- Step 5: About -->
        <div v-else-if="currentStep === 5">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="business-category" class="block text-sm font-medium text-gray-700">* Business Category</label>
              <select id="business-category" v-model="aboutData.businessCategory" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select Category</option>
                <option value="Tailor">Tailor</option>
                <option value="Restaurant">Restaurant</option>
                <option value="Retail">Retail</option>
                <!-- Add more categories as needed -->
              </select>
            </div>
            <div>
              <label for="number-of-employees" class="block text-sm font-medium text-gray-700">* Number of Employees</label>
              <input type="number" id="number-of-employees" v-model="aboutData.numberOfEmployees" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>

          <div class="mb-4">
            <label for="full-business-description" class="block text-sm font-medium text-gray-700">* Full Business Description</label>
            <textarea id="full-business-description" v-model="aboutData.fullBusinessDescription" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Aadadadad"></textarea>
          </div>

          <div class="mb-4">
            <label for="brief-business-description" class="block text-sm font-medium text-gray-700">Brief Business Description</label>
            <textarea id="brief-business-description" v-model="aboutData.briefBusinessDescription" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
          </div>

          <!-- Additional Business Category and Services/Products -->
          <div class="mb-4">
            <div v-for="(category, index) in aboutData.additionalCategories" :key="index" class="flex items-center space-x-2 mt-1">
              <span class="text-sm font-medium text-gray-700">#{{ index + 1 }}</span>
              <select v-model="category.value" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <option value="">Select Category</option>
                <option value="Category A">Category A</option>
                <option value="Category B">Category B</option>
              </select>
              <input type="text" v-model="category.services" placeholder="List of Services/Products (optional)" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
              <button @click="removeAdditionalCategory(index)" class="text-gray-400 hover:text-red-600">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm6 0a1 1 0 11-2 0v6a1 1 0 112 0V8z" clip-rule="evenodd"></path></svg>
              </button>
            </div>
            <button @click="addAdditionalCategory" class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center mt-2">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
              Add additional category
            </button>
          </div>

          <div class="mb-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Working Hours</h4>
            <div class="grid grid-cols-2 gap-4">
              <div v-for="(day, index) in workingHours" :key="index" class="flex items-center space-x-2">
                <label :for="day.name.toLowerCase()" class="w-16 text-sm font-medium text-gray-700">{{ day.name }}</label>
                <select :id="day.name.toLowerCase()" v-model="day.status" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="Closed">Closed</option>
                  <option value="Open">Open</option>
                  <option value="24 Hours">24 Hours</option>
                  <option value="Split">Split</option>
                </select>
                <div v-if="day.status === 'Open'" class="flex space-x-2">
                  <input type="time" v-model="day.openTime" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                  <span>-</span>
                  <input type="time" v-model="day.closeTime" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
                <div v-if="day.status === 'Split'" class="flex flex-col space-y-1">
                  <div class="flex space-x-2">
                    <input type="time" v-model="day.splitOpenTime1" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <span>-</span>
                    <input type="time" v-model="day.splitCloseTime1" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                  </div>
                  <div class="flex space-x-2">
                    <input type="time" v-model="day.splitOpenTime2" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <span>-</span>
                    <input type="time" v-model="day.splitCloseTime2" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <p class="text-xs text-red-600 mt-4">* Fields marked with * are required.</p>
        </div>

        <!-- Step 6: Social Profiles -->
        <div v-else-if="currentStep === 6">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="facebook-url" class="block text-sm font-medium text-gray-700">Facebook URL (optional)</label>
              <input type="text" id="facebook-url" v-model="socialData.facebookUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="twitter-url" class="block text-sm font-medium text-gray-700">X (Twitter) URL (optional)</label>
              <input type="text" id="twitter-url" v-model="socialData.twitterUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label for="linkedin-url" class="block text-sm font-medium text-gray-700">LinkedIn URL (optional)</label>
              <input type="text" id="linkedin-url" v-model="socialData.linkedinUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
              <label for="instagram-url" class="block text-sm font-medium text-gray-700">Instagram URL (optional)</label>
              <input type="text" id="instagram-url" v-model="socialData.instagramUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
          </div>

          <div class="mb-4">
            <label for="pinterest-url" class="block text-sm font-medium text-gray-700">Pinterest URL (optional)</label>
            <input type="text" id="pinterest-url" v-model="socialData.pinterestUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
          </div>
        </div>

        <!-- Default content for other steps -->
        <div v-else>
          <p class="text-gray-700">Content for Step {{ currentStep }} will be here.</p>
        </div>
      </div>
    </template>

    <template #footer>
      <div class="flex flex-col items-end w-full px-8 py-4 bg-gray-50 border-t border-gray-200">
        <div class="text-sm text-gray-700 mb-3">
          <p>Discount: <span class="font-semibold">{{ discountPercentage }}%</span></p>
          <p>Total: <span class="font-semibold">{{ totalCredits }} credits</span></p>
        </div>
        <div class="flex space-x-3">
          <button
            v-if="currentStep > 1"
            @click="prevStep"
            type="button"
            class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base"
          >
            Back
          </button>
          <button
            @click="nextStep"
            type="submit"
            class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
          >
            <span v-if="currentStep < steps.length">Next Step &rarr;</span>
            <span v-else class="flex items-center"><svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Confirm and Pay</span>
          </button>
        </div>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from './Modal.vue'; // Adjust path as necessary
import { VueTelInput } from 'vue-tel-input';
import 'vue-tel-input/vue-tel-input.css';
import { parsePhoneNumber, isValidPhoneNumber } from 'libphonenumber-js';


const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['update:modelValue', 'submit-business-info']);

const currentStep = ref(1); // Tracks the current step of the modal
const steps = ref([
  { id: 1, name: 'Step 1 Select Business' },
  { id: 2, name: 'Step 2 Location' },
  { id: 3, name: 'Step 3 Media' },
  { id: 4, name: 'Step 4 Contact Info' },
  { id: 5, name: 'Step 5 About' },
  { id: 6, name: 'Step 6 Social Profiles' },
]);

const selectedBusiness = ref('Test zulqarnain lab');

const dataAggregators = ref([
  { id: 'data-axle', name: 'Data Axle', regions: 'US, CA', credits: 30, selected: false, icon: 'https://placehold.co/20x20/E2E8F0/A0AEC0?text=DA' },
  { id: 'neustar', name: 'Neustar', regions: 'US', credits: 30, selected: false, icon: 'https://placehold.co/20x20/E2E8F0/A0AEC0?text=N' },
  { id: 'yp-network', name: 'YP Network', regions: 'US', credits: 30, selected: false, icon: 'https://placehold.co/20x20/E2E8F0/A0AEC0?text=YP' },
  { id: 'gps-network', name: 'GPS Network', regions: 'US, CA, AU', credits: 30, selected: false, icon: 'https://placehold.co/20x20/E2E8F0/A0AEC0?text=GPS' },
  { id: 'foursquare', name: 'Foursquare', regions: 'US, CA, AU', credits: 30, selected: false, info: true, icon: 'https://placehold.co/20x20/E2E8F0/A0AEC0?text=F' },
]);

const locationData = ref({
  businessName: 'Test zulqarnain lab',
  businessWebsite: 'https://sqrindle.com',
  isSAB: false, // Default to No
  country: '',
  townCity: 'lahore',
  stateCountyRegion: '',
  zipPostcode: '',
  addressLine1: 'johr town lahore',
  addressLine2: '',
});

const mediaData = ref({
  logoFile: null,
  logoPreview: '',
  photoFiles: [],
  photoPreviews: [],
});

const contactData = ref({
  firstName: '',
  lastName: '',
  email: '',
  phoneNumber: '', // phoneNumber will be managed by VueTelInput
  faxNumber: '',
  openingDate: '', // Format YYYY-MM
});

const aboutData = ref({
  businessCategory: '',
  numberOfEmployees: null,
  fullBusinessDescription: '',
  briefBusinessDescription: '',
  additionalCategories: [], // New array for additional categories
});

const workingHours = ref([
  { name: 'Mon', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Tue', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Wed', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Thu', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Fri', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Sat', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
  { name: 'Sun', status: 'Closed', openTime: '09:00', closeTime: '17:00', splitOpenTime1: '09:00', splitCloseTime1: '13:00', splitOpenTime2: '14:00', splitCloseTime2: '17:00' },
]);

const socialData = ref({
  facebookUrl: '',
  twitterUrl: '',
  linkedinUrl: '',
  instagramUrl: '',
  pinterestUrl: '',
});


// Drag and drop states
const isDraggingLogo = ref(false);
const isDraggingPhotos = ref(false);

const selectAllAggregators = computed({
  get: () => dataAggregators.value.every(agg => agg.selected),
  set: (value) => {
    dataAggregators.value.forEach(agg => {
      agg.selected = value;
    });
  }
});

const toggleSelectAll = () => {
  // This computed property setter handles the logic, so we just need to trigger it.
};

const updateSelectAllStatus = () => {
  // This function is called when individual checkboxes change.
};


const totalCredits = computed(() => {
  return dataAggregators.value.filter(agg => agg.selected).reduce((sum, agg) => sum + agg.credits, 0);
});

const discountPercentage = computed(() => {
  const allSelected = dataAggregators.value.every(agg => agg.selected);
  return allSelected ? 20 : 0;
});


const emitClose = () => {
  emit('update:modelValue', false);
  // Reset to first step when closing the modal
  currentStep.value = 1;
  // Reset form data
  selectedBusiness.value = 'Test zulqarnain lab';
  dataAggregators.value.forEach(agg => agg.selected = false);
  locationData.value = { // Reset location data
    businessName: 'Test zulqarnain lab',
    businessWebsite: 'https://sqrindle.com',
    isSAB: false,
    country: '',
    townCity: 'lahore',
    stateCountyRegion: '',
    zipPostcode: '',
    addressLine1: 'johr town lahore',
    addressLine2: '',
  };
  mediaData.value = { // Reset media data
    logoFile: null,
    logoPreview: '',
    photoFiles: [],
    photoPreviews: [],
  };
  contactData.value = { // Reset contact data
    firstName: '',
    lastName: '',
    email: '',
    phoneNumber: '',
    faxNumber: '',
    openingDate: '',
  };
  aboutData.value = { // Reset about data
    businessCategory: '',
    numberOfEmployees: null,
    fullBusinessDescription: '',
    briefBusinessDescription: '',
    additionalCategories: [],
  };
  workingHours.value.forEach(day => { // Reset working hours
    day.status = 'Closed';
    day.openTime = '09:00';
    day.closeTime = '17:00';
    day.splitOpenTime1 = '09:00';
    day.splitCloseTime1 = '13:00';
    day.splitOpenTime2 = '14:00';
    day.splitCloseTime2 = '17:00';
  });
  socialData.value = { // Reset social data
    facebookUrl: '',
    twitterUrl: '',
    linkedinUrl: '',
    instagramUrl: '',
    pinterestUrl: '',
  };
};

const nextStep = () => {
  // Basic validation before moving to the next step
  if (currentStep.value === 1) {
    if (dataAggregators.value.every(agg => !agg.selected)) {
      alert('Please select at least one data aggregator.');
      return;
    }
  } else if (currentStep.value === 2) {
    if (!locationData.value.businessName || !locationData.value.businessWebsite ||
        !locationData.value.country || !locationData.value.townCity ||
        !locationData.value.stateCountyRegion || !locationData.value.zipPostcode ||
        !locationData.value.addressLine1) {
      alert('Please fill in all required fields for Location.');
      return;
    }
  } else if (currentStep.value === 3) {
    if (!mediaData.value.logoFile) {
      alert('Please upload a business logo.');
      return;
    }
    if (mediaData.value.photoFiles.length === 0) {
      alert('Please upload at least one business photo.');
      return;
    }
  } else if (currentStep.value === 4) {
    // Validate phone number for step 4
    if (!contactData.value.phoneNumber || phoneError.value) {
      alert('Please provide a valid contact phone number.');
      return;
    }
  } else if (currentStep.value === 5) {
    if (!aboutData.value.businessCategory || aboutData.value.numberOfEmployees === null || aboutData.value.fullBusinessDescription === '') {
      alert('Please fill in all required fields for About.');
      return;
    }
  }


  if (currentStep.value < steps.value.length) {
    currentStep.value++;
  } else {
    // This is the last step, handle submission
    handleSubmit();
  }
};

const prevStep = () => {
  if (currentStep.value > 1) {
    currentStep.value--;
  }
};

const handleSubmit = () => {
  // Logic to handle the final submission of all business info
  const submissionData = {
    business: selectedBusiness.value,
    selectedAggregators: dataAggregators.value.filter(agg => agg.selected).map(agg => agg.id),
    location: locationData.value,
    media: {
      logo: mediaData.value.logoFile,
      photos: mediaData.value.photoFiles,
    },
    contact: contactData.value,
    about: aboutData.value,
    workingHours: workingHours.value,
    social: socialData.value,
    totalCredits: totalCredits.value,
    discount: discountPercentage.value,
    // Add data from other steps here once they are implemented
  };
  console.log('Submitting Business Info:', submissionData);
  emit('submit-business-info', submissionData);
  emitClose();
};

// Function to add a new additional category row
const addAdditionalCategory = () => {
  aboutData.value.additionalCategories.push({ value: '', services: '' });
};

// Function to remove an additional category row
const removeAdditionalCategory = (index) => {
  aboutData.value.additionalCategories.splice(index, 1);
};


// Watch for modelValue changes to reset the modal state when it's opened/closed
watch(() => props.modelValue, (newValue) => {
  if (newValue) {
    currentStep.value = 1; // Reset to first step when modal opens
    dataAggregators.value.forEach(agg => agg.selected = false); // Deselect all aggregators
    locationData.value = { // Reset location data
      businessName: 'Test zulqarnain lab',
      businessWebsite: 'https://sqrindle.com',
      isSAB: false,
      country: '',
      townCity: 'lahore',
      stateCountyRegion: '',
      zipPostcode: '',
      addressLine1: 'johr town lahore',
      addressLine2: '',
    };
    mediaData.value = { // Reset media data
      logoFile: null,
      logoPreview: '',
      photoFiles: [],
      photoPreviews: [],
    };
    contactData.value = { // Reset contact data
      firstName: '',
      lastName: '',
      email: '',
      phoneNumber: '',
      faxNumber: '',
      openingDate: '',
    };
    aboutData.value = { // Reset about data
      businessCategory: '',
      numberOfEmployees: null,
      fullBusinessDescription: '',
      briefBusinessDescription: '',
      additionalCategories: [],
    };
    workingHours.value.forEach(day => { // Reset working hours
      day.status = 'Closed';
      day.openTime = '09:00';
      day.closeTime = '17:00';
      day.splitOpenTime1 = '09:00';
      day.splitCloseTime1 = '13:00';
      day.splitOpenTime2 = '14:00';
      day.splitCloseTime2 = '17:00';
    });
    socialData.value = { // Reset social data
      facebookUrl: '',
      twitterUrl: '',
      linkedinUrl: '',
      instagramUrl: '',
      pinterestUrl: '',
    };
  }
});

// Media Upload Functions
const handleFileChange = (event, type) => {
  const files = event.target.files;
  if (type === 'logo' && files.length > 0) {
    const file = files[0];
    if (file.type === 'image/jpeg' || file.type === 'image/png') {
      mediaData.value.logoFile = file;
      mediaData.value.logoPreview = URL.createObjectURL(file);
    } else {
      alert('Please upload a JPG or PNG image for the logo.');
      event.target.value = ''; // Clear the input
    }
  } else if (type === 'photos' && files.length > 0) {
    const newFiles = Array.from(files).filter(file => file.size <= 2 * 1024 * 1024); // Filter out files larger than 2MB
    if (mediaData.value.photoFiles.length + newFiles.length > 3) {
      alert('You can upload a maximum of 3 business photos.');
      return;
    }
    mediaData.value.photoFiles.push(...newFiles);
    newFiles.forEach(file => {
      mediaData.value.photoPreviews.push(URL.createObjectURL(file));
    });
  }
};

const handleLogoUpload = (event) => handleFileChange(event, 'logo');
const handlePhotosUpload = (event) => handleFileChange(event, 'photos');

const removeLogo = () => {
  mediaData.value.logoFile = null;
  mediaData.value.logoPreview = '';
  // Note: For actual file input clearing, you might need to access the DOM element directly
  // or rely on the form reset if this is part of a larger form.
  // For now, this clears the data model.
};

const removePhoto = (index) => {
  mediaData.value.photoFiles.splice(index, 1);
  mediaData.value.photoPreviews.splice(index, 1);
};

// Drag and Drop Handlers for Logo
const handleDragOverLogo = (event) => {
  isDraggingLogo.value = true;
};

const handleDragLeaveLogo = (event) => {
  isDraggingLogo.value = false;
};

const handleDropLogo = (event) => {
  isDraggingLogo.value = false;
  const files = event.dataTransfer.files;
  handleFileChange({ target: { files: files } }, 'logo');
};

// Drag and Drop Handlers for Photos
const handleDragOverPhotos = (event) => {
  isDraggingPhotos.value = true;
};

const handleDragLeavePhotos = (event) => {
  isDraggingPhotos.value = false;
};

const handleDropPhotos = (event) => {
  isDraggingPhotos.value = false;
  const files = event.dataTransfer.files;
  handleFileChange({ target: { files: files } }, 'photos');
};

// Phone number validation state
const phoneError = ref('');
const phoneValid = ref(false);
const selectedCountry = ref('US');


function onCountryChanged(country) {
  selectedCountry.value = country.iso2;
  
  // If there's an existing phone number, check and trim if necessary
  if (contactData.value.phoneNumber) { // Changed 'profile.phone' to 'contactData.value.phoneNumber'
    const filteredPhone = filterPhoneInput(contactData.value.phoneNumber, country.iso2); // Changed 'profile.phone' to 'contactData.value.phoneNumber'
    if (filteredPhone !== contactData.value.phoneNumber) { // Changed 'profile.phone' to 'contactData.value.phoneNumber'
      contactData.value.phoneNumber = filteredPhone; // Changed 'profile.phone' to 'contactData.value.phoneNumber'
    }
    
    // Re-validate phone number with new country
    phoneError.value = validatePhoneNumber(contactData.value.phoneNumber, country.iso2); // Changed 'profile.phone' to 'contactData.value.phoneNumber'
    phoneValid.value = phoneError.value === '';
  }
  console.log('Country changed:', country, 'Max length:', getMaxPhoneLength(country.iso2));
}



// Phone number validation function using libphonenumber-js
function validatePhoneNumber(phoneNumber, country = null) {
  if (!phoneNumber || phoneNumber.trim() === '') {
    return 'Phone number is required.';
  }

  try {
    // Try to parse the phone number
    const parsed = parsePhoneNumber(phoneNumber, country);
    
    if (!parsed) {
      return 'Invalid phone number format.';
    }

    // Check if the phone number is valid
    if (!parsed.isValid()) {
      return 'Please enter a valid phone number.';
    }

    // Additional checks
    if (parsed.number.length < 7) {
      return 'Phone number is too short.';
    }

    if (parsed.number.length > 15) {
      return 'Phone number is too long.';
    }

    return '';
  } catch (error) {
    return 'Invalid phone number format.';
  }
}


function onPhoneKeypress(event) {
  // Get current input value and count all digits (including country code)
  const currentValue = event.target.value || '';
  const digitCount = currentValue.replace(/[^\d]/g, '').length;
  const maxLength = getMaxPhoneLength(selectedCountry.value);
  
  // Allow only digits, backspace, delete, arrow keys, tab, and other control keys
  const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Tab', 'Enter', 'Home', 'End'];
  const isDigit = /^[0-9]$/.test(event.key);
  const isSpace = event.key === ' ';
  const isPlus = event.key === '+';
  const isParen = event.key === '(' || event.key === ')';
  const isDash = event.key === '-';
  
  // Check if adding this digit would exceed the max length (total digits including country code)
  if (isDigit && digitCount >= maxLength) {
    event.preventDefault();
    return false;
  }
  
  // Allow digits, spaces, plus sign, parentheses, dashes (for formatting), and control keys
  if (!isDigit && !isSpace && !isPlus && !isParen && !isDash && !allowedKeys.includes(event.key)) {
    event.preventDefault();
    return false;
  }
  
  // Prevent alphabetic characters specifically
  if (/^[a-zA-Z]$/.test(event.key)) {
    event.preventDefault();
    return false;
  }
}


// Real-time phone validation
function onPhoneInput(formattedNumber, phoneObject) {
  // Filter out any alphabetic characters and enforce length limit
  const filteredNumber = filterPhoneInput(formattedNumber, selectedCountry.value);
  
  // Update the model with filtered number
  if (filteredNumber !== formattedNumber) {
    contactData.value.phoneNumber = filteredNumber;
    return; // Exit early to prevent validation on unfiltered input
  }
  
  contactData.value.phoneNumber = formattedNumber;
  if (phoneObject && phoneObject.valid) {
    phoneError.value = '';
    phoneValid.value = true;
  } else {
    phoneError.value = validatePhoneNumber(formattedNumber, selectedCountry.value);
    phoneValid.value = phoneError.value === '';
  }
}

// Get maximum phone number length for a country (including country code)
function getMaxPhoneLength(country) {
  try {
    // Country-specific lengths including country code digits
    const countryMaxLengths = {
      'US': 11, // +1 (1) + 10 digits = (555) 123-4567
      'GB': 13, // +44 (2) + 11 digits = 07700 900123
      'IN': 12, // +91 (2) + 10 digits = 98765 43210
      'PK': 12, // +92 (2) + 10 digits = 0300 1234567
      'CA': 11, // +1 (1) + 10 digits = Same as US
      'AU': 11, // +61 (2) + 9 digits = 0412 345 678
      'DE': 13, // +49 (2) + 11 digits = 0151 12345678
      'FR': 12, // +33 (2) + 10 digits = 06 12 34 56 78
      'IT': 12, // +39 (2) + 10 digits = 312 345 6789
      'ES': 11, // +34 (2) + 9 digits = 612 34 56 78
      'BR': 13, // +55 (2) + 11 digits = (11) 99999-9999
      'MX': 12, // +52 (2) + 10 digits = 55 1234 5678
      'JP': 13, // +81 (2) + 11 digits = 090-1234-5678
      'KR': 13, // +82 (2) + 11 digits = 010-1234-5678
      'CN': 13, // +86 (2) + 11 digits = 138 0013 8000
      'RU': 11, // +7 (1) + 10 digits = 912 345-67-89
      'SA': 12, // +966 (3) + 9 digits = 050 123 4567
      'AE': 12, // +971 (3) + 9 digits = 050 123 4567
      'EG': 12, // +20 (2) + 10 digits = 010 1234 5678
      'ZA': 11, // +27 (2) + 9 digits = 082 123 4567
      'NG': 14, // +234 (3) + 11 digits = 0803 123 4567
      'KE': 12, // +254 (3) + 10 digits = 0712 123456
      'GH': 13, // +233 (3) + 10 digits = 024 123 4567
      'TH': 11, // +66 (2) + 9 digits = 081 234 5678
      'VN': 12, // +84 (2) + 10 digits = 091 234 56 78
      'ID': 14, // +62 (2) + 12 digits = 0812-3456-7890
      'MY': 13, // +60 (2) + 11 digits = 012-345 6789
      'SG': 10, // +65 (2) + 8 digits = 9123 4567
      'PH': 13, // +63 (2) + 10 digits = 0917 123 4567
      'TR': 12, // +90 (2) + 10 digits = 532 123 4567
      'UA': 12, // +380 (3) + 9 digits = 67 123 4567
      'AR': 13, // +54 (2) + 11 digits = 11 1234-5678
      'CL': 11, // +56 (2) + 9 digits = 9 1234 5678
      'CO': 12, // +57 (2) + 10 digits = 301 123 4567
      'PE': 11, // +51 (2) + 9 digits = 987 654 321
    };
    
    return countryMaxLengths[country] || 15; // Default to 15 if country not found
  } catch (error) {
    return 15; // Default fallback
  }
}


// Filter input to remove any alphabetic characters and enforce length limit (including country code)
function filterPhoneInput(value, country = null) {
  // Remove all alphabetic characters but keep digits, spaces, +, -, (, )
  let filtered = value.replace(/[a-zA-Z]/g, '');
  
  // Get total digit count (including country code) and enforce length limit
  const digits = filtered.replace(/[^\d]/g, '');
  const maxLength = getMaxPhoneLength(country || selectedCountry.value);
  
  if (digits.length > maxLength) {
    // If too many digits, trim excess digits while preserving formatting
    let digitCount = 0;
    let result = '';
    
    for (let char of filtered) {
      if (/\d/.test(char)) {
        if (digitCount < maxLength) {
          result += char;
          digitCount++;
        }
        // Skip excess digits
      } else {
        result += char; // Keep formatting characters
      }
    }
    return result;
  }
  
  return filtered;
}
</script>

<style scoped>
/* Any custom styles not covered by Tailwind can go here */
</style>
