<template>
  <Modal :modelValue="props.modelValue" @update:modelValue="emitClose" size="full" :closable="false" :containerStyle="'p-0'" :modalBodyClass="'p-0'">
    <div class="flex flex-col md:flex-row h-full min-h-[600px]" @click="closeDropdown">
      <!-- Sidebar -->
      <aside class="w-full md:w-64 bg-[#F7F6FB] border-r border-gray-200 flex-shrink-0">
        <div class="p-6">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-sm font-semibold text-gray-500 tracking-wide uppercase">USER ACCOUNT</h2>
          </div>
          <nav class="flex flex-col gap-1">
            <button
              v-for="item in navItems"
              :key="item.key"
              @click="activeNav = item.key"
              :class="[
                'flex items-center gap-3 px-3 py-2.5 rounded-lg text-left text-sm font-medium transition-colors',
                activeNav === item.key ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100'
              ]"
            >
              <!-- Profile Icon -->
              <font-awesome-icon v-if="item.key === 'profile'" icon="user" class="w-4 h-4" />
              <!-- Team Members Icon -->
              <font-awesome-icon v-else-if="item.key === 'team'" icon="users" class="w-4 h-4" />
              <!-- Integrations Icon -->
              <font-awesome-icon v-else-if="item.key === 'integrations'" icon="plug" class="w-4 h-4" />
              <!-- API Keys Icon -->
              <font-awesome-icon v-else-if="item.key === 'apikeys'" icon="key" class="w-4 h-4" />
              <span>{{ item.label }}</span>
            </button>
          </nav>
        </div>
      </aside>
      <!-- Main Content -->
      <section class="flex-1 flex flex-col relative bg-white">
        <!-- Close Button - Top Right -->
        <button 
          @click="emitClose(false)"
          class="absolute top-4 right-4 z-10 p-2 text-gray-400 hover:text-gray-600 transition-colors rounded-full hover:bg-gray-100"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <div class="flex justify-between items-center mt-2 px-8 pt-8 pb-2 border-b border-gray-100">
          <h1 class="text-2xl font-bold tracking-tight">{{ getPageTitle() }}</h1>
          <div class="flex items-center gap-4" v-if="activeNav !== 'integrations'">
            <span class="text-sm text-gray-500 font-semibold">Account ID: <span class="text-gray-900">{{ profile.accountId }}</span></span>
          </div>
        </div>
        
        <!-- Dynamic Content Based on Active Nav -->
        <div class="flex-1" v-if="activeNav === 'profile'">
          <div class="px-8 py-8">
            <h3 class="text-base font-medium text-gray-700 mb-6">Account details</h3>
            <form @submit.prevent="saveProfile" autocomplete="off">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Full Name -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> Full name
                  </label>
                  <input 
                    v-model="profile.fullName" 
                    type="text" 
                    name="fullName" 
                    required 
                    placeholder=""
                    autocomplete="off"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm bg-white"
                  />
                </div>
                <!-- Industry -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> Industry
                  </label>
                  <input 
                    v-model="profile.industry" 
                    type="text" 
                    name="industry" 
                    required 
                    placeholder="Enter your industry"
                    autocomplete="off"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm bg-white"
                  />
                </div>
                <!-- Email -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">E-mail</label>
                  <input 
                    v-model="profile.email" 
                    type="email" 
                    name="email" 
                    readonly
                    autocomplete="off"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 text-sm cursor-not-allowed"
                  />
                </div>
                <!-- Phone Number -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> Phone number
                  </label>
                  <VueTelInput
                    v-model="profile.phone"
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
                <!-- Default Location -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Default location 
                    <span class="inline-flex items-center justify-center w-4 h-4 ml-1 bg-gray-400 text-white text-xs rounded-full">?</span>
                  </label>
                  <CountrySelector v-model="profile.location" :enabledFlags="true" :enabledCountryCode="false" />
                </div>
                <!-- SMS Opt-in Checkbox -->
                <div class="flex items-start mt-4">
                  <div class="flex items-start">
                    <div class="relative">
                      <input 
                        v-model="profile.smsOptIn" 
                        type="checkbox" 
                        id="smsOptIn"
                        class="w-4 h-4 text-purple-600 bg-white border-gray-300 rounded-sm focus:ring-purple-500 focus:ring-2 mt-1 checked:bg-purple-600 checked:border-purple-600 appearance-none"
                      />
                      <svg 
                        v-if="profile.smsOptIn"
                        class="absolute top-[1px] left-[-3.4px] w-6 h-6 text-green-600 pointer-events-none z-10"
                        fill="none" 
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        strokeWidth="3"
                      >
                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div class="ml-3">
                      <label for="smsOptIn" class="text-sm text-gray-700 font-medium">
                        I agree to receive recurring promotional SMS messages.
                      </label>
                      <p class="text-xs text-gray-500 mt-1">
                        Message frequency varies. Message and data rates may apply. Reply HELP for help or STOP to unsubscribe.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="flex gap-4 mt-8">
                <button 
                  type="submit" 
                  :disabled="profileLoading"
                  class="px-8 py-3 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ profileLoading ? 'Saving...' : 'Save Changes' }}
                </button>
              </div>
            </form>
          </div>
          <!-- Password Update Section -->
          <div class="border-t border-gray-200 px-8 py-8">
            <div v-if="!showPasswordFields">
              <h3 class="text-base font-medium text-gray-700 mb-2">Update Password</h3>
              <p class="text-sm text-gray-500 mb-4">For your security, please click the button below to change your password.</p>
              <button 
                @click="showPasswordFields = true"
                class="px-6 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors"
              >
                Change Password
              </button>
            </div>

            <form v-if="showPasswordFields" @submit.prevent="updatePassword" autocomplete="off">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Current Password -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> Current password:
                  </label>
                  <div class="relative">
                    <input 
                      v-model="profile.currentPassword" 
                      :type="showCurrentPassword ? 'text' : 'password'" 
                      name="current_password"
                      required 
                      placeholder=""
                      autocomplete="new-password"
                      class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm bg-white"
                    />
                    <button 
                      type="button" 
                      @click="showCurrentPassword = !showCurrentPassword"
                      class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600"
                    >
                      <font-awesome-icon :icon="showCurrentPassword ? 'eye' : 'eye-slash'" class="h-5 w-5" />
                    </button>
                  </div>
                </div>
                <!-- New Password -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="text-red-500">*</span> New password:
                  </label>
                  <div class="relative">
                    <input 
                      v-model="profile.newPassword" 
                      :type="showNewPassword ? 'text' : 'password'" 
                      name="new_password" 
                      required 
                      placeholder=""
                      autocomplete="new-password"
                      class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm bg-white"
                    />
                    <button 
                      type="button" 
                      @click="showNewPassword = !showNewPassword"
                      class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600"
                    >
                      <font-awesome-icon :icon="showNewPassword ? 'eye' : 'eye-slash'" class="h-5 w-5" />
                    </button>
                  </div>
                </div>
              </div>
              <div class="flex gap-4 mt-8">
                <button 
                  type="submit" 
                  :disabled="passwordLoading"
                  class="px-8 py-3 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ passwordLoading ? 'Updating...' : 'Update Password' }}
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Team Members Section -->
        <div class="flex-1" v-else-if="activeNav === 'team'">
          <div class="px-8 py-8">
            <!-- Search Bar -->
            <div class="mb-6 flex justify-between items-center">
              <div class="relative max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </div>
                <input 
                  v-model="searchEmail"
                  type="text" 
                  placeholder="Search by email"
                  autocomplete="off"
                  class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm"
                />
              </div>
              <button 
                  v-if="activeNav === 'team'"
                  @click="addMember"
                  class="px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors flex items-center gap-2"
                >
                  <span class="text-lg">+</span>
                  Add member
              </button>
            </div>

            <!-- Data Table -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-visible">
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        USER
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        STATUS
                        <svg class="inline-block w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                        </svg>
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ROLE
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        LAST LOGIN AT
                      </th>
                      <th class="relative px-6 py-3">
                        <span class="sr-only">Actions</span>
                      </th>
                    </tr>
                  </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <!-- Team Members Rows -->
                  <tr v-for="member in filteredTeamMembers" :key="member.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ member.email }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span 
                        :class="[
                          'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                          member.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                        ]"
                      >
                        {{ member.status }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <select class="text-sm text-gray-900 bg-white border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500">
                        <option value="Admin" :selected="member.role === 'Admin'">Admin</option>
                        <option value="Member" :selected="member.role === 'Member'">Member</option>
                        <option value="Viewer" :selected="member.role === 'Viewer'">Viewer</option>
                      </select>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ member.lastLogin }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium relative">
                      <button 
                        @click.stop="toggleDropdown(member.id)"
                        class="text-gray-400 hover:text-gray-600 p-1"
                      >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                        </svg>
                      </button>
                      
                      <!-- Dropdown Menu -->
                      <div 
                        v-if="openDropdownId === member.id"
                        @click.stop
                        :class="[
                          'absolute right-0 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50',
                          isLastRow(member.id) ? 'bottom-8 right-7 mb-4' : 'top-9 right-7 mt-3'
                        ]"
                      >
                        <div class="py-1">
                          <button
                            v-if="member.status === 'Active'"
                            @click="deactivateUser(member)"
                            class="flex items-center gap-2 w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 transition-colors"
                          >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                            </svg>
                            Deactivate user
                          </button>
                          <button
                            v-else
                            @click="activateUser(member)"
                            class="flex items-center gap-2 w-full px-4 py-2 text-left text-sm text-green-600 hover:bg-green-50 transition-colors"
                          >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Activate user
                          </button>
                        </div>
                      </div>
                    </td>
                  </tr>
                  
                  <!-- No Data Row -->
                  <tr v-if="filteredTeamMembers.length === 0">
                    <td colspan="5" class="px-6 py-12 text-center">
                      <div class="flex flex-col items-center">
                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="text-sm font-medium text-gray-900 mb-1">No team members found</h3>
                        <p class="text-sm text-gray-500">No team members match your search criteria.</p>
                      </div>
                    </td>
                  </tr>
                </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Integrations Section -->
        <div class="flex-1" v-else-if="activeNav === 'integrations'">
          <div class="px-8 py-8">
            <!-- Header with Share Links button -->
            <div class="flex justify-between items-center mb-6">
              <div>
                <p class="text-gray-600 text-sm leading-relaxed max-w-3xl">
                  Integrate your key accounts to unlock a comprehensive view of your digital performance. Access insights, manage campaigns, and optimize strategies—all from one streamlined dashboard.
                </p>
              </div>
              <div class="relative">
                <button 
                  @click.stop="toggleShareLinksDropdown"
                  class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                  </svg>
                  Share Links
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                
                <!-- Share Links Dropdown Menu -->
                <div 
                  v-if="shareLinksDropdownOpen"
                  @click.stop
                  class="absolute right-0 top-full mt-2 w-56 bg-white border border-gray-200 rounded-lg shadow-lg z-50"
                >
                  <div class="py-2">
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                      Google Search Console
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                      Google Business Profile
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                      Google Analytics
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                      Google Ads
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                      Facebook Ads
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Integration Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <!-- Google Search Console -->
              <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                      <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                      <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                      <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">Google Search Console</h3>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                  Gain insights into your website's search performance, keyword rankings, and visibility.
                </p>
                <div class="space-y-3">
                  <button class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Connect account
                  </button>
                  <p class="text-xs text-blue-600 cursor-pointer hover:underline">View 0 connected account</p>
                </div>
              </div>

              <!-- Google Business Profile -->
              <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                      <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                      <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                      <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">Google Business Profile</h3>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                  Manage your online presence and track customer engagement directly from your dashboard.
                </p>
                <div class="space-y-3">
                  <button class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Connect account
                  </button>
                  <p class="text-xs text-blue-600 cursor-pointer hover:underline">View 1 connected account</p>
                </div>
              </div>

              <!-- Google Analytics -->
              <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M22.84 2.998v18.004c0 .553-.448 1-1 1H2.16c-.552 0-1-.447-1-1V2.998c0-.552.448-1 1-1h19.68c.552 0 1 .448 1 1z"/>
                      <path fill="white" d="M12.147 12.847c1.631-1.631 4.271-1.631 5.902 0s1.631 4.271 0 5.902c-1.631 1.631-4.271 1.631-5.902 0s-1.631-4.271 0-5.902zm-6.098 0c1.631-1.631 4.271-1.631 5.902 0s1.631 4.271 0 5.902c-1.631 1.631-4.271 1.631-5.902 0s-1.631-4.271 0-5.902z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">Google Analytics</h3>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                  Analyze user behavior and website traffic for data-driven decision-making.
                </p>
                <div class="space-y-3">
                  <button class="w-full px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Connect account
                  </button>
                  <p class="text-xs text-gray-500">No account connected</p>
                </div>
              </div>

              <!-- Google Ads -->
              <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M9.93 13.5h4.14L12 7.98 9.93 13.5zM12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">Google Ads</h3>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                  Monitor ad performance, conversions, and optimize campaigns from a single view.
                </p>
                <div class="space-y-3">
                  <button class="w-full px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Connect account
                  </button>
                  <p class="text-xs text-gray-500">No account connected</p>
                </div>
              </div>

              <!-- Facebook Ads -->
              <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                  <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">Facebook Ads</h3>
                  </div>
                </div>
                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                  Track ad effectiveness, audience engagement, and refine targeting within your dashboard.
                </p>
                <div class="space-y-3">
                  <button class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Connect account
                  </button>
                  <p class="text-xs text-gray-500">No account connected</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- API Keys Section -->
        <div class="flex-1 px-8 py-8" v-else-if="activeNav === 'apikeys'">
          <div class="max-w-2xl">
            <div class="mb-8">
              <h3 class="text-lg font-semibold text-gray-900 mb-2">myaio.com API Key</h3>
            </div>
            
            <div class="flex gap-4 items-center">
              <!-- API Key Display -->
              <div class="flex-1">
                <input 
                  :value="apiKey"
                  type="text" 
                  @keydown.prevent
                  @paste.prevent
                  @cut.prevent
                  @contextmenu.prevent
                  autocomplete="off"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-700 text-sm font-mono "
                />
              </div>
              
              <!-- Copy Button -->
              <button 
                @click="copyApiKey"
                class="px-6 py-3 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors flex items-center gap-2 whitespace-nowrap"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Copy API Key
              </button>
            </div>
          </div>
        </div>
        <Notification :show="notification.show" :message="notification.message" :type="notification.type" @close="closeNotification" />
      </section>
    </div>
    
    <!-- Add Team Member Modal -->
    <div v-if="showAddMemberModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeAddMemberModal">
      <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4" @click.stop>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Team Member</h2>
        
        <form @submit.prevent="submitAddMember">
          <!-- Email Address -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Email Address User seats 1 / 3
            </label>
            <input 
              v-model="newMember.email"
              type="email" 
              placeholder="Email"
              required
              autocomplete="off"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm"
            />
          </div>
          
          <!-- Role -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Role
            </label>
            <select 
              v-model="newMember.role"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-sm bg-white"
            >
              <option value="Member">Member</option>
              <option value="Admin">Admin</option>
              <option value="Viewer">Viewer</option>
            </select>
          </div>
          
          <!-- Buttons -->
          <div class="flex gap-3 justify-end">
            <button 
              type="button"
              @click="closeAddMemberModal"
              class="px-4 py-2 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors"
            >
              Cancel
            </button>
            <button 
              type="submit"
              class="px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors"
            >
              Add
            </button>
          </div>
        </form>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue';
import Modal from './Modal.vue';
import CountrySelector from './CountrySelector.vue';
import Notification from './Notification.vue';
import { VueTelInput } from 'vue-tel-input';
import 'vue-tel-input/vue-tel-input.css';
import { parsePhoneNumber, isValidPhoneNumber } from 'libphonenumber-js';
import { useAuthStore } from '../../store/auth';

// v-model support
const props = defineProps({
  modelValue: Boolean,
  activeTab: {
    type: String,
    default: 'profile'
  }
});
const emit = defineEmits(['update:modelValue', 'update:activeTab']);

// Auth store
const authStore = useAuthStore();

// Demo data for sidebar navigation
const navItems = [
  { label: 'Profile', key: 'profile' },
  { label: 'Team Members', key: 'team' },
  { label: 'Integrations', key: 'integrations' },
  { label: 'API Keys', key: 'apikeys' },
];

const activeNav = ref(props.activeTab);

// Show/hide password states
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showPasswordFields = ref(false);

// Loading state for password update
const passwordLoading = ref(false);

// Loading state for profile update
const profileLoading = ref(false);

// API configuration
const API_BASE_URL = import.meta.env?.VITE_APP_BASE_URL || 'http://localhost:8000/api';

// Always show first tab when modal opens
watch(() => props.modelValue, (val) => {
  if (val) {
    activeNav.value = props.activeTab;
    showPasswordFields.value = false; // Reset on open
    // Load profile data from auth store when modal opens
    loadProfileFromAuthStore();
  }
});

watch(() => props.activeTab, (val) => {
  activeNav.value = val;
});

watch(activeNav, (val) => {
  emit('update:activeTab', val);
});

// Load profile data from auth store (immediate, no API call needed)
function loadProfileFromAuthStore() {
  console.log('Auth store user data:', authStore.user);
  
  if (authStore.user) {
    // Map auth store data to profile form
    profile.fullName = authStore.user.full_name || authStore.user.name || '';
    profile.email = authStore.user.email || '';
    profile.phone = authStore.user.phone || '';
    
    // Clear industry and location since they're not in login response
    profile.industry = '';
    profile.location = null;
    
    console.log('Profile loaded from auth store:', {
      fullName: profile.fullName,
      email: profile.email,
      phone: profile.phone
    });
    
    // Show success notification
    notification.message = 'Profile data loaded from login session';
    notification.type = 'success';
    notification.show = true;
  } else {
    console.log('No user data found in auth store');
    
    // Show warning if no auth data
    notification.message = 'No user session found. Please login again.';
    notification.type = 'error';
    notification.show = true;
  }
}

// Profile form state - Initialize with empty values
const profile = reactive({
  fullName: '',
  industry: '',
  email: '',
  phone: '',
  location: null,
  smsOptIn: false,
  accountId: '143-462',
  currentPassword: '',
  newPassword: '',
});

// Phone number validation state
const phoneError = ref('');
const phoneValid = ref(false);
const selectedCountry = ref('US');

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

// Restrict character input in phone field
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

// Real-time phone validation
function onPhoneInput(formattedNumber, phoneObject) {
  // Filter out any alphabetic characters and enforce length limit
  const filteredNumber = filterPhoneInput(formattedNumber, selectedCountry.value);
  
  // Update the model with filtered number
  if (filteredNumber !== formattedNumber) {
    profile.phone = filteredNumber;
    return; // Exit early to prevent validation on unfiltered input
  }
  
  profile.phone = formattedNumber;
  if (phoneObject && phoneObject.valid) {
    phoneError.value = '';
    phoneValid.value = true;
  } else {
    phoneError.value = validatePhoneNumber(formattedNumber, selectedCountry.value);
    phoneValid.value = phoneError.value === '';
  }
}

// Team members data
const teamMembers = reactive([
  {
    id: 1,
    email: 'zulqarnain@myaio.com',
    status: 'Active',
    role: 'Admin',
    lastLogin: '2 days ago'
  }
]);

// API Key data
const apiKey = 'fce86a1d0058b7a1d3617fed75470ed8';

const searchEmail = ref('');
const openDropdownId = ref(null);
const shareLinksDropdownOpen = ref(false);
const showAddMemberModal = ref(false);
const newMember = reactive({
  email: '',
  role: 'Member'
});

// Computed property for filtered team members
const filteredTeamMembers = computed(() => {
  if (!searchEmail.value.trim()) {
    return teamMembers;
  }
  
  return teamMembers.filter(member => 
    member.email.toLowerCase().includes(searchEmail.value.toLowerCase())
  );
});

// Check if dropdown should appear above for last row
function isLastRow(memberId) {
  const memberIndex = filteredTeamMembers.value.findIndex(member => member.id === memberId);
  return memberIndex === filteredTeamMembers.value.length - 1;
}

function addMember() {
  showAddMemberModal.value = true;
}

function closeAddMemberModal() {
  showAddMemberModal.value = false;
  newMember.email = '';
  newMember.role = 'Member';
}

function submitAddMember() {
  if (!newMember.email) {
    notification.message = 'Please enter an email address.';
    notification.type = 'error';
    notification.show = true;
    return;
  }
  
  // Add the new member to the team
  const newId = teamMembers.length + 1;
  teamMembers.push({
    id: newId,
    email: newMember.email,
    status: 'Active',
    role: newMember.role,
    lastLogin: 'Never'
  });
  
  // Show success notification
  notification.message = `Team member ${newMember.email} has been added successfully.`;
  notification.type = 'success';
  notification.show = true;
  
  // Close modal and reset form
  closeAddMemberModal();
}

function toggleShareLinksDropdown() {
  shareLinksDropdownOpen.value = !shareLinksDropdownOpen.value;
}

function copyApiKey() {
  // Copy API key to clipboard
  navigator.clipboard.writeText(apiKey).then(() => {
    notification.message = 'API Key is copied to clipboard';
    notification.type = 'success';
    notification.show = true;
  }).catch(() => {
    notification.message = 'Failed to copy API Key';
    notification.type = 'error';
    notification.show = true;
  });
}

function toggleDropdown(memberId) {
  openDropdownId.value = openDropdownId.value === memberId ? null : memberId;
}

function deactivateUser(member) {
  // Update member status to inactive
  member.status = 'Inactive';
  openDropdownId.value = null;
  
  notification.message = `User ${member.email} has been deactivated.`;
  notification.type = 'error';
  notification.show = true;
}

function activateUser(member) {
  // Update member status to active
  member.status = 'Active';
  openDropdownId.value = null;
  
  notification.message = `User ${member.email} has been activated.`;
  notification.type = 'success';
  notification.show = true;
}

function closeDropdown() {
  openDropdownId.value = null;
  shareLinksDropdownOpen.value = false;
}

function getPageTitle() {
  const titles = {
    'profile': 'Profile',
    'team': 'Team Members',
    'integrations': 'Integrations',
    'apikeys': 'API Keys'
  };
  return titles[activeNav.value] || 'Profile';
}

const notification = reactive({
  show: false,
  message: '',
  type: 'success',
});

async function saveProfile() {
  // Validate phone number before saving
  phoneError.value = validatePhoneNumber(profile.phone, selectedCountry.value);
  
  if (phoneError.value) {
    notification.message = phoneError.value;
    notification.type = 'error';
    notification.show = true;
    return;
  }
  
  // Check if required fields are filled
  if (!profile.fullName.trim()) {
    notification.message = 'Full name is required.';
    notification.type = 'error';
    notification.show = true;
    return;
  }
  
  if (!profile.industry.trim()) {
    notification.message = 'Industry is required.';
    notification.type = 'error';
    notification.show = true;
    return;
  }

  if (!profile.email.trim()) {
    notification.message = 'Email is required.';
    notification.type = 'error';
    notification.show = true;
    return;
  }

  profileLoading.value = true;
  
  try {
    // Get token from localStorage
    const token = localStorage.getItem('token');
    
    console.log('Saving profile...'); // Debug log
    
    if (!token) {
      throw new Error('No authentication token found');
    }
    
    // Prepare the profile data payload to match your API format
    const profileData = {
      full_name: profile.fullName,
      email: profile.email,
      phone: profile.phone,
      industry: profile.industry,
      country: typeof profile.location === 'object' 
        ? profile.location?.name || profile.location?.label || 'United States'
        : profile.location || 'United States'
    };

    console.log('Profile data being sent:', profileData); // Debug log

    const response = await fetch(`${API_BASE_URL}/profile`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify(profileData)
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    
    console.log('Profile update response:', data); // Debug log
    
    notification.message = data.message || 'Profile updated successfully!';
    notification.type = 'success';
    notification.show = true;

    // Optionally update the auth store with new profile data
    if (authStore.user) {
      authStore.user.full_name = profile.fullName;
      authStore.user.email = profile.email;
      authStore.user.phone = profile.phone;
    }

  } catch (error) {
    console.error('Error saving profile:', error);
    notification.message = `Failed to save profile: ${error.message}`;
    notification.type = 'error';
    notification.show = true;
  } finally {
    profileLoading.value = false;
  }
}

async function updatePassword() {
  if (!profile.currentPassword || !profile.newPassword) {
    notification.message = 'Please fill in both password fields.';
    notification.type = 'error';
    notification.show = true;
    return;
  }

  passwordLoading.value = true;
  
  try {
    // Get token from localStorage
    const token = localStorage.getItem('token');
    
    console.log('Updating password...'); // Debug log
    
    if (!token) {
      throw new Error('No authentication token found');
    }
    
    // Prepare the password data payload
    const passwordData = {
      current_password: profile.currentPassword,
      new_password: profile.newPassword
    };

    console.log('Password data being sent:', passwordData); // Debug log

    const response = await fetch(`${API_BASE_URL}/profile/update-password`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify(passwordData)
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    
    console.log('Password update response:', data); // Debug log
    
    notification.message = data.message || 'Password updated successfully!';
    notification.type = 'success';
    notification.show = true;
    
    // Clear password fields after successful update
    profile.currentPassword = '';
    profile.newPassword = '';
    
    // Hide password fields
    showPasswordFields.value = false;

  } catch (error) {
    console.error('Error updating password:', error);
    notification.message = `Failed to update password: ${error.message}`;
    notification.type = 'error';
    notification.show = true;
  } finally {
    passwordLoading.value = false;
  }
}

function closeNotification() {
  notification.show = false;
}

function emitClose(val) {
  emit('update:modelValue', val);
}

function onCountryChanged(country) {
  selectedCountry.value = country.iso2;
  
  // If there's an existing phone number, check and trim if necessary
  if (profile.phone) {
    const filteredPhone = filterPhoneInput(profile.phone, country.iso2);
    if (filteredPhone !== profile.phone) {
      profile.phone = filteredPhone;
    }
    
    // Re-validate phone number with new country
    phoneError.value = validatePhoneNumber(profile.phone, country.iso2);
    phoneValid.value = phoneError.value === '';
  }
  console.log('Country changed:', country, 'Max length:', getMaxPhoneLength(country.iso2));
}
</script>

<style scoped>
:deep(.modal-header) {
  display: none;
}

:deep(.modal-body) {
  padding: 0 !important;
}

@media (max-width: 768px) {
  :global(.min-h-\[600px\]) { 
    min-height: 100vh !important; 
  }
  :global(.px-8) { 
    padding-left: 1rem !important; 
    padding-right: 1rem !important; 
  }
}

/* Loading spinner animation */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Custom checkbox styling */
input[type="checkbox"]:checked {
  background-color: #9333ea;
  border-color: #9333ea;
}

/* Phone input error state */
.border-red-300 {
  border-color: #fca5a5;
}

.focus\:ring-red-500:focus {
  box-shadow: 0 0 0 1px #ef4444;
}

.focus\:border-red-500:focus {
  border-color: #ef4444;
}

/* Dropdown z-index fix */
.z-50 {
  z-index: 50;
}

/* Custom scrollbar for dropdown */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Transition for smooth interactions */
.transition-colors {
  transition-property: color, background-color, border-color;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-shadow {
  transition-property: box-shadow;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

/* Hover effects for interactive elements */
.hover\:shadow-md:hover {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Success message styling */
.text-green-600 {
  color: #16a34a;
}

/* Error message styling */  
.text-red-600 {
  color: #dc2626;
}
</style>
