<template>
  <div class="min-h-screen bg-[#0B0B1F]">
    <div v-show="!showContentEditor">
      <div class="px-10 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-6">
          <div class="flex-1 max-w-4xl">
            <!-- Title and Description -->

            <div class="mb-4">
              <div class="flex items-center mb-2">
                <h1 class="text-4xl font-bold text-white">Content Genius</h1>
              </div>
              <p class="text-sm text-white max-w-xl">
                An SEO text editor that streamlines every step of the content optimization and writing process with
                artificial intelligence, link suggestions, and integrated keyword and SERP research.
              </p>
            </div>

            <!-- Info Banner -->
            <!-- <div class="bg-blue-400/20 rounded-lg px-3 py-2 mb-6 max-w-xl">
              <div class="flex items-start gap-3">
                <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-xs text-gray-100">
                  The "All articles" folder is selected. To keep your content organized, we recommend you
                  <span class="underline cursor-pointer hover:text-gray-400" @click="showFolderSettings = true">create a new folder</span>
                  or select a different one for better article management.
                </p>
              </div>
            </div> -->

            <!-- Tabs -->
            <!-- <div class="border-b border-gray-200 max-w-xl">
              <nav class="-mb-px flex justify-between">
                <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                  'flex items-center py-2 px-1 border-b-2 font-bold text-sm',
                  activeTab === tab.id
                    ? 'border-green-600 text-green-600'
                    : 'border-transparent text-gray-200 hover:text-gray-500 hover:border-gray-300'
                ]">
                  <component :is="tab.icon" class="w-4 h-4 mr-2" />
                  {{ tab.name }}
                  <span v-if="tab.badge" class="bg-purple-100 text-purple-900 text-[7px] px-2 rounded mt-[-10px]">
                    {{ tab.badge }}
                  </span>
                </button>
              </nav>
            </div> -->
            
            <div class="bg-[#131327] rounded-lg shadow-sm mb-6 max-w-xl mt-2">
              <div class="p-6">
                <!-- Write Yourself Tab -->
                <div v-if="activeTab === 'write'" class="space-y-4">
                  <div>
                    <input
                      v-model="articleTitle"
                      type="text"
                      placeholder="Article title (optional)..."
                      class="w-full px-4 py-2 border border-[#515151] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                  </div>
                  <div>
                    <textarea
                      v-model="keywords"
                      placeholder="Enter keyword(s) you want to rank for, separated by commas..."
                      rows="2"
                      class="w-full px-4 py-2 border border-[#515151] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                    ></textarea>
                  </div>
                  <div class="flex items-center gap-4">
                    <button class="flex items-center gap-2 text-blue-600 hover:text-blue-700">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"></path>
                      </svg>
                      Import page from URL
                    </button>
                  </div>
                  <div class="flex items-center justify-between">
                    <button :disabled="isLoading" @click="getContentData()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">
                        <span v-if="isLoading">
                        <font-awesome-icon icon="spinner" spin /> Loading...
                      </span>
                      <span v-else>Create Article</span>
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                      </svg>
                    </button>
                    <CountrySelector
                      v-model="selectedCountry"
                      :open="showCountryDropdown"
                      @update:open="showCountryDropdown = $event"
                      @onSelect="handleCountrySelect"
                      :preferred-countries="['US', 'GB', 'CA', 'AU']"
                      default-country="US"
                      :enabled-flags="false"
                      :enabled-country-code="false"
                      class="w-40"
                    />
                  </div>
                </div>

                <!-- Write with AI Tab -->
                <div v-if="activeTab === 'ai'" class="space-y-4">
                <div class="flex justify-between items-center">
                  <h1 class="text-[#FFFFFF]">Write With AI</h1>

                  <button 
                    @click="showFolderSettings = true"
                    class="flex gap-2 text-sm text-[#FFFFFF] hover:text-gray-300 bg-[#18182C] hover:bg-gray-600 px-2 py-1 rounded-lg transition-colors"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                        clip-rule="evenodd"></path>
                    </svg>
                    <span>Folder settings</span>
                  </button>
                </div>
                  <div>
                    <input
                      v-model="aiArticleTitle"
                      type="text"
                      placeholder="Enter an article title or a subject..."
                      class="w-full bg-[#131327] px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-[#FFFFFF]"
                    />
                  </div>
                  <div>
                  <MultiSelect
                    v-model="selectedKeywords"
                    placeholder="Select up to 3 keywords for your content"
                    :max-selections="3"
                    :has-error="!!(errors.keywords || keywordError)"
                    :error-message="errors.keywords || keywordError"
                    custom-class="bg-[#131327] text-[#7A7A7A]"
                  />
                  </div>
                <div class="my-3">
                 <CustomDropdown position="bottom" dropdown-class="w-full">
                  <template #trigger="{ isOpen }">
                    <button
                      class="flex items-center justify-between w-full h-12 px-2 py-1 text-[#B0B0B0] rounded bg-[#131327]
                            hover:bg-[#18182C] focus:outline-none focus:ring-2
                            disabled:opacity-50 disabled:cursor-not-allowed"
                      :class="{ 'ring-2': isOpen }"
                      style="border: .5px solid #B0B0B0;"
                    >
                      <span class="truncate overflow-hidden whitespace-nowrap block px-3">
                        {{ options.find(o => o.value === contentType)?.label || 'Select content type' }}

                      </span>

                      <svg
                        class="w-5 h-5 mr-4 flex-shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isOpen }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                  </template>

                  <template #content="{ close }">
                    <div class="py-1 bg-[#131327]">
                      <div
                        v-for="option in options"
                        :key="option.value"
                        class="px-4 py-2 hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer"
                       @click="contentType = option.value; close()"
                      >
                        <div class="font-medium text-sm truncate overflow-hidden whitespace-nowrap max-w-[360px]">
                          {{ option.label }}
                        </div>
                      </div>
                    </div>
                  </template>
                </CustomDropdown>

                </div>
                  <div class="flex items-center justify-between">
                      <div class="flex items-center justify-between">
                      <CountrySelector
                      v-model="selectedCountry"
                      :open="showCountryDropdown"
                      @update:open="showCountryDropdown = $event"
                      @onSelect="handleCountrySelect"
                      :preferred-countries="['US', 'CA']"
                      default-country="US"
                      :enabled-flags="false"
                      :enabled-country-code="false"
                      class=""
                    />
                    <!-- Folder Info -->
                    <div class=" ml-2 flex justify-between items-center max-w-xl bg-[#18182C] rounded-lg">
                      <div class="flex items-center gap-3 relative">
                        <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                        </svg>
                        <div class="flex flex-row">
                          <span class="text-xs font-medium text-white">
                            Folder
                            <!-- <span class="bg-blue-100 text-blue-800 text-[6px] px-1 py-1 rounded ml-2">beta</span> -->
                          </span>
                          
                          <!-- Custom Dropdown Component -->
                          <CustomDropdown
                            :dropdown-class="'w-[100vw] max-w-[760px] !bg-gray-800 !border-gray-700 !shadow-xl'"
                            @close="folderSearchQuery = ''"
                          >
                            <!-- Trigger -->
                            <template #trigger="{ isOpen }">
                              <button class="flex items-center hover:text-gray-300 transition-colors">
                                <!-- <span class="text-xs text-white">{{ selectedFolder.folder_name }}</span> -->
                                <svg 
                                  class="w-4 h-4 text-gray-100 transition-transform duration-200" 
                                  :class="{ 'rotate-180': isOpen }"
                                  fill="currentColor" 
                                  viewBox="0 0 20 20"
                                >
                                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                              </button>
                            </template>

                            <!-- Content -->
                            <template #content="{ close }">
                              <div class="p-4">
                                <!-- Search and Create Folder -->
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-4">
                                  <div class="relative flex-1">
                                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <input
                                      v-model="folderSearchQuery"
                                      type="text"
                                      placeholder="Search folders..."
                                      class="w-full pl-10 pr-4 py-2 bg-[#4B4B5554] rounded-lg text-sm focus:ring-2 text-white placeholder-gray-300"
                                    >
                                  </div>
                                  <button 
                                    @click="() => { showFolderSettings = true; selectedUpdateFolder = null; close() }"
                                    class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center gap-2 transition-colors whitespace-nowrap"
                                  >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Create folder
                                  </button>
                                </div>

                                <!-- Group by domain toggle -->
                                <div class="flex items-center gap-3 mb-1">
                                  <label class="relative inline-flex items-center cursor-pointer">
                                    <input 
                                      v-model="groupByDomain" 
                                      type="checkbox" 
                                      class="sr-only peer"
                                    >
                                    <div class="w-11 h-6 bg-[#4B4B5554] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                  </label>
                                  <span class="text-sm text-gray-50">Group folders by domain</span>
                                </div>
                              </div>

                              <!-- Folders Table -->
                              <div class="overflow-x-auto">
                                <table class="min-w-[700px] w-full">
                                  <thead class="sticky top-0 bg-gray-800">
                                    <tr>
                                      <th class="px-4 sm:px-6 py-2 text-left text-xs font-medium text-gray-50 uppercase tracking-wider">
                                        FOLDER
                                      </th>
                                      <th class="px-4 sm:px-6 py-2 text-left text-xs font-medium text-gray-50 uppercase tracking-wider">
                                        ARTICLES
                                      </th>
                                      <th class="px-4 sm:px-6 py-2 text-left text-xs font-medium text-gray-50 uppercase tracking-wider">
                                        DOMAIN
                                      </th>
                                      <th class="px-4 sm:px-6 py-2"></th>
                                    </tr>
                                  </thead>
                                  <tbody class="divide-y divide-gray-700">
                                    <tr 
                                      v-for="folder in filteredFolders" 
                                      :key="folder.id"
                                      @click="() => { selectFolder(folder); close() }"
                                      :class="[
                                        'cursor-pointer transition-colors hover:bg-gray-700',
                                        selectedFolder.id === folder.id ? 'bg-blue-300/10' : ''
                                      ]"
                                    >
                                      <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                        <div class="flex items-center max-w-[200px] sm:max-w-[250px]">
                                          <svg 
                                            class="w-5 h-5 mr-2 flex-shrink-0"
                                            :class="selectedFolder.id === folder.id ? 'text-blue-500' : 'text-gray-100'"
                                            fill="currentColor" 
                                            viewBox="0 0 20 20"
                                          >
                                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                          </svg>
                                          <span 
                                            class="text-sm font-medium text-gray-100 truncate"
                                            :title="folder.name"
                                          >
                                            {{ folder.name }}
                                          </span>
                                        </div>
                                      </td>
                                      <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                        <span class="text-sm text-gray-400 ms-4">{{ folder.articleCount }}</span>
                                      </td>
                                      <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                          <span 
                                            class="text-sm text-blue-400 truncate max-w-[120px] sm:max-w-[150px]"
                                            :title="folder.domain"
                                          >
                                            {{ folder.domain || '-' }}
                                          </span>
                                          <a 
                                            v-if="folder.domain"
                                            :href="folder.domain" 
                                            target="_blank" 
                                            @click.stop
                                            class="text-gray-400 text-center hover:text-gray-200 flex-shrink-0"
                                          >
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                              <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"></path>
                                              <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"></path>
                                            </svg>
                                          </a>
                                        </div>
                                      </td>
                                      <!-- <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-right">
                                        <button 
                                          @click.stop="showFolderMenu(folder)"
                                          class="text-gray-400 hover:text-gray-200"
                                        >
                                          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
                                          </svg>
                                        </button>
                                      </td> -->
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </template>
                          </CustomDropdown>
                        </div>
                      </div>
                    
                      <!-- <FolderSettingsModal v-model="showFolderSettings" /> -->
                    </div>
                      </div>
                    <button :disabled="contentStore.isLoading" @click="getContentData()" class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-6 py-2 rounded-lg flex items-center justify-center gap-2 w-[138px]">
                        <span  class="flex items-center gap-2" v-if="contentStore.isLoading">Loading...
                        <font-awesome-icon icon="spinner" spin />
                    </span>
                    <span v-else>Write Article</span>
                  </button>
                  </div>
                </div>

                <!-- Bulk Generation Tab -->
                <div v-if="activeTab === 'bulk'" class="space-y-6">
                  <div class="grid md:grid-cols-1 gap-6">
                    <div>
                      <div class="text-xs font-medium text-gray-500 mb-1">STEP 1</div>
                      <h3 class="text-lg font-semibold text-white mb-1">Download and complete the template</h3>
                      <p class="text-sm text-gray-400 mb-2">
                        Make a copy of the template, fill the table and upload it to the form below. Don't forget to make the Google Sheet URL visible to anyone when sharing.
                      </p>
                      <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        Get .xls template
                      </button>
                    </div>
                    
                    <div>
                      <div class="text-sm font-medium text-gray-500 mb-1">STEP 2</div>
                      <h3 class="text-lg font-semibold text-white mb-2">Upload the filled template</h3>
                      
                      <!-- File Upload Area -->
                      <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors cursor-pointer">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-lg font-medium text-gray-700 mb-1">
                          Drop your file here, or <span class="underline">click to browse</span>
                        </p>
                        <p class="text-sm text-gray-500">File format: XLS, Google Sheets</p>
                      </div>
                      
                      <!-- OR divider -->
                      <div class="flex items-center my-4">
                        <hr class="flex-1 border-gray-300" />
                        <span class="px-3 text-sm text-gray-500">or</span>
                        <hr class="flex-1 border-gray-300" />
                      </div>
                      
                      <!-- URL Input -->
                      <div class="flex gap-2">
                        <input
                          type="url"
                          placeholder="Paste Google Sheets URL"
                          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                          UPLOAD
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2">
                    <div class="flex items-start gap-3">
                      <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                      </svg>
                      <p class="text-xs text-blue-800">
                        To customize the AI output, please check and adjust your
                        <span class="text-blue-600 underline cursor-pointer hover:text-blue-700">Project AI Settings</span>
                      </p>
                    </div>
                  </div>
                  
                  <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                    <span>Bulk Generate Articles</span>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Articles Table -->
      <div v-if="!showContentEditor" class="bg-[#131327] mx-10 rounded-lg  border-gray-900 border-t-0 overflow-hidden mb-5">
      <div class="customSearchAndSortContainer_SszDn my-3 mx-4">
        <div
          class="searchAndSort_KfNrd"
          style="border: none; border-radius: 8px 8px 0 0;"
        >
          <div class="ant-row searchAndSortInner_RqBIW flex justify-end gap-2">
            <button class="btn btn-sm text-[#FFFFFF]" :disabled="apiProcessing==true" v-if="selectedArticles.length > 0 && showAvailableArticles" @click="deleteArticle(null, true)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
              <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
            </svg></button>
            <button class="btn btn-sm text-[#FFFFFF]" :disabled="apiProcessing==true" v-if="selectedArticles.length > 0 && showDeletedArticles" @click="deleteArticle(null, false)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
            <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
          </svg></button>
            <button class="btn btn-danger btn-sm" v-if="showAvailableArticles"  @click="showDeletedArticles = true; showAvailableArticles = false; selectedArticles = []">Show Deleted Articles</button>
            <button class="btn  btn-success btn-sm" v-if="showDeletedArticles" @click="showAvailableArticles = true; showDeletedArticles = false; selectedArticles = []">Show Available Articles</button>
          </div>
        </div>
      </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th class="sticky left-0 z-10 bg-[#18182C] px-4 py-2" style="min-width: 48px; width: 48px;">
                  <!-- <input type="checkbox" class="rounded border-gray-700 text-blue-600 focus:ring-blue-500" v-model="selectAll" @change="toggleSelectAll" /> -->
                </th>
                <th class="sticky left-[48px] z-10 bg-[#18182C] px-2 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider" style="min-width: 48px; width: 48px;">CS</th>
                <th class="sticky left-[96px] z-10 bg-[#18182C] px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider" style="min-width: 200px; width: 200px;">
                  Article
                </th>
                <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Folder</th>
                <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Status</th>
                <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap"> Content Type </th>

                <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Target
                  Keywords</th>
                <th class="px-6 py-1 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Word Count
                </th>
                <th class="px-6 py-1 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Created On
                </th>
                <!-- <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider">Assignee</th>
                <th class="px-6 py-1 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider">Due On</th> -->
                <th class="px-6 py-1 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-[#131327] divide-y divide-gray-900 relative" v-if="filteredArticles.length>0 && !tableLoading && showAvailableArticles">
              <div
                  v-if="apiProcessing"
                  class="absolute inset-0 z-20 flex flex-col items-center justify-center space-y-3 bg-[#131327]/70 backdrop-blur-sm"
                >
                  <div
                    class="relative h-10 w-10 rounded-full animate-spin"
                    style="
                      background: conic-gradient(#6739D6, #2D8AF5, #6739D6);
                      -webkit-mask: radial-gradient(farthest-side, transparent 80%, black 81%);
                      mask: radial-gradient(farthest-side, transparent 80%, black 81%);
                    "
                  ></div>

                  <span class="text-gray-400 text-sm tracking-wide">
                    Loading, please wait...
                  </span>
              </div>
              <tr v-for="article in filteredArticles" :key="article.id" class="hover:bg-[#2A2A3C]">
                <td class="sticky left-0 z-10 bg-[#131327] px-4 py-2" style="min-width: 48px; width: 48px;">
                  <input type="checkbox" class="rounded bg-[#131327] border-[#B0B0B0] text-blue-600 focus:ring-blue-500" v-model="selectedArticles" :value="article.id" />
                </td>
                  <td
                    class="sticky left-[48px] z-10 bg-[#131327] px-2 py-2 text-center"
                    style="min-width: 48px; width: 48px;"
                  >
                    <span
                      v-if="article.cs_score !== undefined"
                      :style="{ background: '#10121E', color: getColor(article.cs_score) }"
                      class="inline-flex items-center justify-center font-bold rounded-full py-1.5"
                      style="width: 28px; height: 28px; font-size: 13px; border: .5px solid #B0B0B0;"
                    >
                      {{ article.cs_score }}
                    </span>
                    <span class="text-[red]" v-else>0</span>
                  </td>

                  <td
                    v-if="!contentStore.isLoading"
                    class="sticky left-[96px] z-10 bg-[#131327] px-6 py-2"
                    style="min-width: 200px; width: 200px;"
                  >
                    <div>
                      <div
                        class="text-sm font-medium text-[#FFFFFF] hover:text-[#bebfc2] cursor-pointer whitespace-nowrap overflow-hidden text-ellipsis"
                        @click.self="openEditor(article.id, article.title)"
                        :title="article.title"  
                      >
                        {{ article.title.length > 30 ? article.title.substring(0, 30) + '...' : article.title }}
                      </div>

                      <div class="text-sm text-gray-500">
                        {{ article.source }}
                      </div>
                    </div>
                </td>

                  <td v-else class="sticky left-[96px] z-10 bg-[#131327] px-6 py-2" style="min-width: 200px; width: 200px;">
                  <div v-if="!article.status">
                  <div
                  class="text-sm font-medium text-[#A0A3B1] hover:hover:text-[#bebfc2] cursor-pointer whitespace-nowrap overflow-hidden"
                  @click.self="openEditor(article.id, article.title)"
                  >
                  {{ article.title.length > 30 ? article.title.substring(0, 30) + '...' : article.title }}
                  </div>
                    <div class="text-sm text-gray-500">{{ article.source }}</div>
                  </div>
                  <div v-else>
                  <div
                  class="text-sm font-medium text-gray-500 hover:text-blue-600 cursor-pointer whitespace-nowrap overflow-hidden"
                  >
                  {{ article.title.length > 50 ? article.title.substring(0, 50) + '...' : article.title }}
                  </div>
                    <div class="text-sm text-gray-500">{{ article.source }}</div>
                  </div>
                </td>
                <td class="px-2 py-2 text-left text-nowrap text-sm">
                <CustomDropdown
                  position="bottom"
                  dropdown-class="w-[300px]"
                  :disabled="!article.status"
                >
                  <template #trigger="{ isOpen }">
                  <button
                    :disabled="!article.status"
                    class="flex items-center justify-between w-full px-2 py-1 text-[#B0B0B0] rounded bg-[#131327]
                          hover:bg-[#18182C] focus:outline-none focus:ring-2
                          disabled:opacity-50 disabled:cursor-not-allowed"
                    :class="{ 'ring-2': isOpen }"
                    style="max-width: 180px; border: .5px solid #B0B0B0;"
                  >
                    <span class="truncate overflow-hidden whitespace-nowrap block max-w-[140px]">
                      {{ article.folder?.name || article.folder || 'Select Folder' }}
                    </span>
                    <svg
                      class="w-4 h-4 ml-2 flex-shrink-0 transition-transform duration-200"
                      :class="{ 'rotate-180': isOpen }"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>

                  </template>

                  <template #content="{ close }">
                    <div class="py-1">
                      <div
                        v-for="folder in folders"
                        :key="folder.id"
                        @click="() => { article.folder = folder; updateArticle(article, token); close(); fetchFolders()}"
                        class="px-4 py-2 hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer"
                      >
                        <div class="font-medium truncate overflow-hidden whitespace-nowrap max-w-[360px]">{{ folder.name }}</div>
                        <div v-if="folder.domain" class="text-xs text-blue-600 underline mt-1" @click.stop>
                          <a :href="folder.domain" target="_blank" rel="noopener noreferrer">{{ folder.domain }}</a>
                        </div>
                      </div>
                    </div>
                  </template>
                </CustomDropdown>
                </td>
          
              <td class="px-6 py-2 whitespace-nowrap">
                <!-- Status Dropdown -->
                <CustomDropdown position="bottom" dropdown-class="w-[150px]" v-if="article.status">
                  <template #trigger="{ isOpen }">
                    <button
                      :disabled="contentStore.getLoadingState"
                      class="inline-flex items-center px-2.5 justify-between py-2 text-[10px] w-100 font-medium rounded"
                      :class="[getStatusStyle(article.status).bg, { 'ring-2 ': isOpen }]"
                    >
                      <!-- Filled circle showing status color -->
                      <svg class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="6" :fill="getStatusStyle(article.status).color" />
                      </svg>

                      {{ article.status }}

                      <svg class="w-3 h-3 ml-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                          fill-rule="evenodd"
                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 
                            111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 
                            010-1.414z"
                          clip-rule="evenodd"
                        />
                      </svg>
                    </button>
                  </template>

                  <template #content="{ close }">
                    <div>
                      <div
                        v-for="status in statusOptions"
                        :key="status.name"
                        @click="() => { article.status = status.name; updateArticle(article); close(); }"
                        :class="[
                          'px-4 py-2 cursor-pointer text-xs flex items-center rounded transition-colors duration-150',
                          status.name === article.status
                            ? getStatusStyle(status.name).bg
                            : 'hover:bg-[#2A2A3C]'
                        ]"
                        :style="{ color: status.color }"
                      >
                        <svg class="w-3.5 h-3.5 mr-2" viewBox="0 0 24 24">
                          <circle cx="12" cy="12" r="6" :fill="status.color" />
                        </svg>
                        {{ status.name }}
                      </div>
                    </div>
                  </template>

                </CustomDropdown>

                <!-- Fallback / Loading state -->
                <div v-if="!article.status" class="flex items-center mr-5 rounded bg-[#FF8536]/10 px-2 py-1">
                  <div class="custom-spinner mr-2" aria-live="polite" aria-busy="true">
                    <svg viewBox="0 0 1024 1024" width="16" height="16" fill="#FF8536">
                      <path d="M988 548c-19.9 0-36-16.1-36-36 0-59.4-11.6-117-34.6-171.3a440.45 440.45 0 00-94.3-139.9 437.71 437.71 0 00-139.9-94.3C629 83.6 571.4 72 512 72c-19.9 0-36-16.1-36-36s16.1-36 36-36c69.1 0 136.2 13.5 199.3 40.3C772.3 66 827 103 874 150c47 47 83.9 101.8 109.7 162.7 26.7 63.1 40.2 130.2 40.2 199.3.1 19.9-16 36-35.9 36z"></path>
                    </svg>
                  </div>
                  <span class="text-[#FF8536] text-[12px]">AI Generating</span>
                </div>
              </td>
                <td class="px-6 py-2 text-sm text-[#FFFFFF] text-center">{{ article?.key_word_and_article?.[0]?.content_type || '-' }}</td>
                <td class="px-6 py-2 text-nowrap">
                  <CustomDropdown position="bottom" dropdown-class="w-[200px]">
                    <template #trigger="{ isOpen }">
                      <div
                        class="keywordItemTag_WYM8j flex items-center cursor-pointer bg-[#27273B] rounded px-3 py-1 w-[202px]"
                        style="padding: 7px 12px; overflow: hidden; border: .5px solid #B0B0B0;"
                      >
                        <span
                          class="font-semibold text-[#FFFFFF] text-xs truncate"
                          style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;"
                        >
                          {{ getKeywordsArray(article.keywords).join(', ') }}
                        </span>
                        <svg
                          viewBox="0 0 1024 1024"
                          focusable="false"
                          data-icon="caret-down"
                          width="1em"
                          height="1em"
                          fill="currentColor"
                          aria-hidden="true"
                          class="ml-1 flex-shrink-0 transition-transform duration-200"
                          :class="{ 'rotate-180': isOpen }"
                          style="font-size: 12px;"
                        >
                          <path
                            d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
                          ></path>
                        </svg>
                      </div>
                    </template>

                    <template #content="{ close }">
                      <div class="py-1">
                        <div
                          v-for="(kw, idx) in getKeywordsArray(article.keywords)"
                          :key="idx"
                          class="px-4 py-2 text-xs hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer"
                          @click="close"
                        >
                          {{ kw }}
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                </td>
                <td class="px-6 py-2 text-sm text-[#FFFFFF] text-center">{{ article.word_count }}</td>
                <td class="px-6 py-2 text-sm text-[#FFFFFF] text-center">
                  <div>{{ new Date(article.created_on).toLocaleString() }}</div>
                  <div class="text-[8px] text-gray-400">{{ article.createdAgo }}</div>
                </td>
                <!-- <td class="px-6 py-2">
                  <CustomDropdown position="bottom" dropdown-class="w-[320px]">
                    <template #trigger="{ isOpen }">
                      <div style="margin-left: 30px; min-width: 150px; display: flex; align-items: center;">
                        <span>
                          <template v-if="article.assignees && article.assignees.length">
                            {{ article.assignees.map(a => a.name || a.email).join(', ') }}
                          </template>
                          <template v-else>
                            -
                          </template>
                        </span>
                        <svg
                          aria-hidden="true"
                          focusable="false"
                          data-prefix="far"
                          data-icon="pencil"
                          class="svg-inline--fa fa-pencil ml-2"
                          role="img"
                          xmlns="http://www.w3.org/2000/svg"
                          viewBox="0 0 512 512"
                          style="cursor: pointer; width: 16px; height: 16px;"
                        >
                          <path
                            fill="currentColor"
                            d="M36.4 360.9L13.4 439 1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1L73 498.6l78.1-23c10.4-3 20.1-8 28.6-14.5l.3 .2 .5-.8c1.4-1.1 2.7-2.2 4-3.3c1.4-1.2 2.7-2.5 4-3.8L492.7 149.3c21.9-21.9 24.6-55.6 8.2-80.5c-2.3-3.5-5.1-6.9-8.2-10L453.3 19.3c-25-25-65.5-25-90.5 0L58.6 323.5c-2.5 2.5-4.9 5.2-7.1 8l-.8 .5 .2 .3c-6.5 8.5-11.4 18.2-14.5 28.6zM383 191L197.4 376.6l-49.6-12.4-12.4-49.6L321 129 383 191zM97 358.9l7.7 31c2.1 8.6 8.9 15.3 17.5 17.5l31 7.7-7.4 11.2c-2.6 1.4-5.3 2.6-8.1 3.4l-23.4 6.9L59.4 452.6l16.1-54.8 6.9-23.4c.8-2.8 2-5.6 3.4-8.1L97 358.9zM315.3 218.7c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0l-96 96c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0l96-96z"
                          ></path>
                        </svg>
                      </div>
                    </template>
                    <template #content="{ close }">
                      <div class="py-1 max-h-72 overflow-y-auto flex flex-col">
                        <div
                          v-for="user in assignees"
                          :key="user.id"
                          class="flex items-start px-4 py-2 hover:bg-gray-100 cursor-pointer text-xs gap-2"
                          @click.stop
                        >
                          <input
                            type="checkbox"
                            class="mt-1 mr-2"
                            :checked="tempSelectedAssignees.some(a => a.id === user.id)"
                            @change="toggleTempAssignee(user)"
                          />
                          <div>
                            <div class="font-semibold text-sm">{{ user.name || user.email }}</div>
                            <div class="text-xs text-gray-500">{{ user.email }}</div>
                          </div>
                        </div>
                        <div class="border-t my-2"></div>
                        <div class="px-4 pb-2 flex gap-2 items-center">
                          <input
                            v-model="newRecipientEmail"
                            @keydown.enter.prevent="addRecipientFromInput"
                            type="email"
                            placeholder="example@mail.com"
                            class="w-full px-2 py-1 border border-gray-300 rounded text-xs"
                          />
                          <button @click="addRecipientFromInput" class="bg-purple-500 hover:bg-purple-600 text-[#FFFFFF] rounded px-2 py-1 flex items-center justify-center" style="height: 28px;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                          </button>
                        </div>
                        <div class="flex justify-end gap-2 px-4 pb-2 mt-2">
                          <button @click="cancelAssigneeEdit(close)" class="border border-gray-300 rounded px-3 py-1 text-xs">Cancel</button>
                          <button @click="updateAssigneeList(article, close)" class="bg-purple-600 hover:bg-purple-700 text-[#FFFFFF] rounded px-3 py-1 text-xs">Update List</button>
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                </td> -->
                <!-- <td class="px-6 py-2 text-sm text-[#FFFFFF]">
                  <div class="flex items-center">
                    <span>-</span>
                    <button class="ml-2 text-[#FFFFFF] hover:text-gray-600">
                    
                    </button>
                  </div>
                </td> -->
                <td class="px-6 py-2 text-right text-nowrap" v-if="!isLoading">
                  <button class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-3 py-1 rounded text-xs" @click="openEditor(article.id, article.title)">
                    Edit Content
                  </button>
                </td>
              <td class="px-6 py-2 text-right text-nowrap" v-else>
                  <button v-if="!article.status" class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-3 py-1 rounded text-xs" @click="openEditor(article.id, article.title)">
                    Edit Content
                  </button>
                   <button v-else disabled class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-3 py-1 rounded text-xs" @click="openEditor(article.id, article.title)">
                    Edit Content
                  </button>
                </td>
                <td class="px-2 py-2 text-right" style="width: 40px;">
                   <div class="relative row-action-menu" style="display: flex; justify-content: flex-end;">
                     <svg @click.stop="toggleMenu(article.id)" class="w-5 h-5 mx-auto text-[#FFFFFF] cursor-pointer" fill="currentColor" viewBox="0 0 20 20">
                       <circle cx="10" cy="4" r="2"/>
                       <circle cx="10" cy="10" r="2"/>
                       <circle cx="10" cy="16" r="2"/>
                     </svg>
                     <div v-if="openMenuId === article.id" class="absolute right-0 mt-2 w-44 py-1 bg-[#131327] rounded-lg shadow-lg z-50" style="border: .5px solid #B0B0B0;">
                       <button @click.stop="exportContentToPDF(article)" class="block w-full text-left px-4 py-2 text-sm  hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer">Export article to PDF</button>
                       <button @click.stop="deleteArticle(article, true)" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-[#2A2A3C]">Delete</button>
                     </div>
                   </div>
                </td>
              </tr>
            </tbody>
              
          <tbody
            class="bg-[#131327] divide-y divide-gray-900 relative"
            v-if="filteredDeletedArticles.length>0 && !tableLoading && showDeletedArticles"
          >
             <div
                  v-if="apiProcessing"
                  class="absolute inset-0 z-20 flex flex-col items-center justify-center space-y-3 bg-[#131327]/70 backdrop-blur-sm"
                >
                  <div
                    class="relative h-10 w-10 rounded-full animate-spin"
                    style="
                      background: conic-gradient(#6739D6, #2D8AF5, #6739D6);
                      -webkit-mask: radial-gradient(farthest-side, transparent 80%, black 81%);
                      mask: radial-gradient(farthest-side, transparent 80%, black 81%);
                    "
                  ></div>

                  <span class="text-gray-400 text-sm tracking-wide">
                    Loading, please wait...
                  </span>
              </div>
            <tr
              v-for="article in filteredDeletedArticles"
              :key="article.id"
              class="hover:bg-[#2A2A3C]"
            >
              <!-- Checkbox -->
              <td
                class="sticky left-0 z-10 bg-[#131327] px-4 py-2"
                style="min-width: 48px; width: 48px;"
              >
                <input
                  type="checkbox"
                  class="rounded bg-[#131327] border-[#B0B0B0] text-blue-600 focus:ring-blue-500"
                  v-model="selectedArticles"
                  :value="article.id"
                />
              </td>

              <!-- Score -->
              <td
                class="sticky left-[48px] z-10 bg-[#131327] px-2 py-2 text-center"
                style="min-width: 48px; width: 48px;"
              >
                <span
                  v-if="article.cs_score !== undefined"
                  :style="{ background: '#10121E', color: getColor(article.cs_score) }"
                  class="inline-flex items-center justify-center font-bold rounded-full py-1.5"
                  style="width: 28px; height: 28px; font-size: 13px; border: .5px solid #B0B0B0;"
                >
                  {{ article.cs_score }}
                </span>
                 <span class="text-[red]" v-else>0</span>
              </td>

              <!-- Title + Source -->
            <td
              v-if="!contentStore.isLoading"
              class="sticky left-[96px] z-10 bg-[#131327] px-6 py-2"
              style="min-width: 200px; width: 200px;"
            >
              <div>
                <div
                  class="text-sm font-medium text-[#FFFFFF] hover:text-[#bebfc2] cursor-pointer whitespace-nowrap overflow-hidden text-ellipsis"
                  :title="article.title"  
                >
                  {{ article.title.length > 30 ? article.title.substring(0, 30) + '...' : article.title }}
                </div>

                <div class="text-sm text-gray-500">
                  {{ article.source }}
                </div>
              </div>
            </td>


              <!-- Folder Dropdown -->
              <td class="px-2 py-2 text-left text-nowrap">
                <CustomDropdown position="bottom" dropdown-class="w-[300px]">
                  <template #trigger="{ isOpen }">
                    <button
                      disabled
                      class="flex items-center w-full justify-between px-2 py-1 text-[#B0B0B0] border rounded bg-[#131327]
                            hover:bg-[#18182C] focus:outline-none focus:ring-2 
                            disabled:opacity-50 disabled:cursor-not-allowed"
                      :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
                      style="max-width: 180px;"
                    >
                      <span class="truncate overflow-hidden whitespace-nowrap block max-w-[140px]">
                        {{ article.folder?.name || article.folder || 'Select Folder' }}
                      </span>
                      <svg
                        class="w-4 h-4 ml-2 transition-transform duration-200 flex-shrink-0"
                        :class="{ 'rotate-180': isOpen }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 9l-7 7-7-7"
                        />
                      </svg>
                    </button>
                  </template>
                  <template #content="{ close }">
                    <div class="py-1">
                      <div
                        v-for="folder in folders"
                        :key="folder.id"
                        @click="() => { article.folder = folder; updateArticle(article); close(); }"
                        class="px-4 py-2 hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer"
                      >
                        <div class="font-medium truncate overflow-hidden whitespace-nowrap max-w-[360px]">
                          {{ folder.name }}
                        </div>
                        <div
                          v-if="folder.domain"
                          class="text-xs text-blue-600 underline mt-1"
                          @click.stop
                        >
                          <a
                            :href="folder.domain"
                            target="_blank"
                            rel="noopener noreferrer"
                          >
                            {{ folder.domain }}
                          </a>
                        </div>
                      </div>
                    </div>
                  </template>
                </CustomDropdown>
              </td>

              <!-- Status Dropdown (disabled visual) -->
              <td class="px-6 py-2 text-nowrap">
                <CustomDropdown position="bottom" dropdown-class="w-[150px]">
                  <template #trigger="{ isOpen }">
                    <button
                      disabled
                      class="inline-flex items-center px-2.5 py-2 text-[10px] w-100 font-medium rounded
                       cursor-not-allowed"
                      :class="[getStatusStyle(article.status).bg, { 'ring-2 ': isOpen }]"
                    >
                      <svg class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="6" :fill="getStatusStyle(article.status).color ?? '#FF853'" />
                      </svg>
                      {{ article.status || 'Deleted' }}
                    </button>
                  </template>
                  <template #content="{ close }">
                    <div class="py-1">
                      <div v-for="status in ['Needs review', 'Not begun', 'In Progress', 'Complete', 'Archive']" :key="status" class="px-4 py-2 hover:bg-[#2A2A3C] cursor-pointer text-xs">
                        {{ status }}
                      </div>
                    </div>
                  </template>
                </CustomDropdown>
              </td>

              <!-- Content Type -->
              <td class="px-6 py-2 text-sm text-[#FFFFFF] text-center">
                {{ article?.key_word_and_article?.[0]?.content_type || '-' }}
              </td>

              <!-- Keywords Dropdown -->
              <td class="px-6 py-2 text-nowrap">
                <CustomDropdown position="bottom" dropdown-class="w-[200px]">
                  <template #trigger="{ isOpen }">
                    <div
                      class="keywordItemTag_WYM8j flex items-center cursor-pointer bg-[#27273B] rounded px-3 py-1 w-[202px]"
                      style="padding: 7px 12px; overflow: hidden; border: .5px solid #B0B0B0;"
                    >
                      <span
                        class="font-semibold text-[#FFFFFF] text-xs truncate"
                        style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1;"
                      >
                        {{ getKeywordsArray(article.keywords).join(', ') }}
                      </span>
                      <svg
                        viewBox="0 0 1024 1024"
                        focusable="false"
                        data-icon="caret-down"
                        width="1em"
                        height="1em"
                        fill="currentColor"
                        aria-hidden="true"
                        class="ml-1 flex-shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isOpen }"
                        style="font-size: 12px;"
                      >
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"
                        ></path>
                      </svg>
                    </div>
                  </template>
                  <template #content="{ close }">
                    <div class="py-1">
                      <div
                        v-for="(kw, idx) in getKeywordsArray(article.keywords)"
                        :key="idx"
                        class="px-4 py-2 text-xs hover:bg-[#2A2A3C] text-[#B0B0B0] cursor-pointer"
                        @click="close"
                      >
                        {{ kw }}
                      </div>
                    </div>
                  </template>
                </CustomDropdown>
              </td>

              <!-- Word Count -->
              <td class="px-6 py-2 text-center text-sm text-[#FFFFFF]">
                {{ article.word_count }}
              </td>

              <!-- Created Date -->
              <td class="px-6 py-2 text-center text-sm text-[#FFFFFF]">
                <div>{{ new Date(article.created_on).toLocaleString() }}</div>
                <div class="text-[8px] text-gray-400">{{ article.createdAgo }}</div>
              </td>

              <!-- Disabled Edit Button (added back) -->
              <td class="px-6 py-2 text-right text-nowrap">
                <button
                  disabled
                  class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-3 py-1 rounded text-xs disabled:opacity-50 disabled:cursor-not-allowed"
                  @click="openEditor(article.id, article.title)"
                >
                  Edit Content
                </button>
              </td>

              <!-- Action menu (export / restore) -->
              <td class="px-2 py-2 text-right" style="width: 40px;">
              </td>
            </tr>
          </tbody>

          <tbody v-if="tableLoading" class="loading-table-body">
            <tr v-for="n in 9" :key="n" class="animate-pulse hover:bg-[#2A2A3C33] transition">
              <!-- Checkbox -->
              <td class="sticky left-0 z-10 bg-[#131327] px-4 py-2" style="min-width: 48px; width: 48px;">
                <div class="skeleton-box w-4 h-4"></div>
              </td>

              <!-- CS -->
              <td class="sticky left-[48px] z-10 bg-[#131327] px-2 py-2 text-center" style="min-width: 48px; width: 48px;">
                <div class="skeleton-box w-7 h-7 rounded-full mx-auto"></div>
              </td>

              <!-- Article -->
              <td class="sticky left-[96px] z-10 bg-[#131327] px-6 py-2" style="min-width: 200px; width: 200px;">
                <div class="skeleton-box h-4 w-32 mb-2"></div>
                <div class="skeleton-box h-3 w-20"></div>
              </td>

              <!-- Folder -->
              <td class="px-2 py-2">
                <div class="skeleton-box h-4 w-28"></div>
              </td>

              <!-- Status -->
              <td class="px-6 py-2">
                <div class="skeleton-box h-4 w-20"></div>
              </td>

              <!-- Content Type -->
              <td class="px-6 py-2">
                <div class="skeleton-box h-4 w-10"></div>
              </td>

              <!-- Target Keywords -->
              <td class="px-6 py-2">
                <div class="skeleton-box h-4 w-32"></div>
              </td>

              <!-- Word Count -->
              <td class="px-6 py-2 text-right">
                <div class="skeleton-box h-4 w-10 ml-auto"></div>
              </td>

              <!-- Created On -->
              <td class="px-6 py-2 text-right">
                <div class="skeleton-box h-4 w-24 ml-auto mb-1"></div>
                <div class="skeleton-box h-3 w-16 ml-auto"></div>
              </td>

              <!-- Actions -->
              <td class="px-6 py-2 text-right">
                <div class="skeleton-box h-6 w-16 ml-auto"></div>
              </td>
              <td class="px-2 py-2 text-right" style="width: 40px;">
                <div class="skeleton-box w-5 h-5 rounded-full ml-auto"></div>
              </td>
            </tr>
          </tbody>


            <tbody  v-if="filteredArticles.length<0">
              <tr>
                <td colspan="12" class="text-center py-4 text-gray-500">No Data Found</td>
              </tr>
            </tbody>
          </table>
        </div>
       <div class="paginationContainer_tVixD">
          <div class="flex justify-between items-center w-full px-2" v-if="showAvailableArticles">
            <!-- Total results info -->
            <span class="ant-pagination-total-text text-[#A3A4A4] text-xs" v-if="showAvailableArticles">
              {{ start }}–{{ end }} of {{ pagination.total }} results shown
            </span>

            <!-- Pagination controls -->
            <ul
              class="ant-pagination pagination_owuk8 flex items-center space-x-1"
              v-if="showAvailableArticles && pagination.last_page > 1"
            >
              <!-- Previous Button -->
              <li
                class="ant-pagination-prev"
                :class="{ 'opacity-50 pointer-events-none': pagination.current_page === 1 }"
              >
                <button
                  class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C]"
                  @click="goToPage(pagination.current_page - 1, 'available')"
                >
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path
                      d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"
                    ></path>
                  </svg>
                </button>
              </li>

              <!-- Page Numbers -->
              <li
                v-for="page in visiblePages"
                :key="page"
                class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                :class="{
                  'bg-[#2B82F7] text-white': page === pagination.current_page,
                  'text-gray-400 hover:bg-[#2A2A3C]': page !== pagination.current_page,
                  'pointer-events-none': page === '...'
                }"
                @click="page !== '...' && goToPage(page, 'available')"
              >
                {{ page }}
              </li>

              <!-- Next Button -->
              <li
                class="ant-pagination-next"
                :class="{ 'opacity-50 pointer-events-none': pagination.current_page === pagination.last_page }"
              >
                <button
                  class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C]"
                  @click="goToPage(pagination.current_page + 1, 'available')"
                >
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path
                      d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"
                    ></path>
                  </svg>
                </button>
              </li>
            </ul>
          </div>

        <div class="flex justify-between items-center w-full px-2" v-if="showDeletedArticles">
          <!-- Total results info -->
          <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
            {{ startDeleted }}–{{ endDeleted }} of {{ paginationDeleted.total }} results shown
          </span>

          <!-- Pagination controls -->
          <ul
            class="ant-pagination pagination_owuk8 flex items-center space-x-1"
            v-if="paginationDeleted.last_page > 1"
          >
            <!-- Previous Button -->
            <li
              class="ant-pagination-prev"
              :class="{ 'opacity-50 pointer-events-none': paginationDeleted.current_page === 1 }"
            >
              <button
                class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C]"
                @click="goToPage(paginationDeleted.current_page - 1, 'deleted')"
              >
                <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                  <path
                    d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"
                  ></path>
                </svg>
              </button>
            </li>

            <!-- Page Numbers -->
            <li
              v-for="page in visibleDeletedPages"
              :key="page"
              class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
              :class="{
                'bg-[#2B82F7] text-white': page === paginationDeleted.current_page,
                'text-gray-400 hover:bg-[#2A2A3C]': page !== paginationDeleted.current_page,
                'pointer-events-none': page === '...'
              }"
              @click="page !== '...' && goToPage(page, 'deleted')"
            >
              {{ page }}
            </li>

            <!-- Next Button -->
            <li
              class="ant-pagination-next"
              :class="{ 'opacity-50 pointer-events-none': paginationDeleted.current_page === paginationDeleted.last_page }"
            >
              <button
                class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C]"
                @click="goToPage(paginationDeleted.current_page + 1, 'deleted')"
              >
                <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                  <path
                    d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"
                  ></path>
                </svg>
              </button>
            </li>
          </ul>
        </div>
        </div>
      </div>
     </div>
    <div v-show="showContentEditor">
      <ContentEditor :document="contentEditorData" :contentOptimizationData="optimizeContent" @back="closeContentEditor" @updated="modifyArticle" :loading="isLoading" @getUpdatedScore="calculateScore" @fetchArticles="fetchArticleByPage"/>
    </div>

    <!-- Folder Settings Modal -->
    <FolderSettingsModal 
      v-model="showFolderSettings"
      @save="handleSaveFolderSettings"
      :errors="folderFormErrors"
      :selectedFolderData="selectedUpdateFolder"
      :reset="resetFolderSettings"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted, onBeforeMount, watch,  defineComponent } from 'vue'
import FolderSettingsModal from './FolderSettingsModal.vue'
import CustomDropdown from '../../common/CustomDropdown.vue'
import CountrySelector from '../../common/CountrySelector.vue'
import ContentEditor from './ContentEditor.vue'
import { useNotificationStore } from '../../../store/notification'
import { useAuthStore } from '../../../store/auth'
import { useContentStore } from '../../../../js/store/contentGenius'
import MultiSelect from '../../common/MultiSelect.vue'
import ContentType from '../../common/ContentType.vue'

import {
  getArticles,
  getDeletedArticles,
  generateArticleWithAi,
  updateArticle,
createArticle,
saveScoreData,
exportBrief} from '../../../services/contentGeniusApis'
// Icon components
const PencilIcon = {
  template: `<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>`
}

const SparklesIcon = {
  template: `<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 8.134a1 1 0 010 1.732L14.146 10.8l-1.179 4.456a1 1 0 01-1.934 0L9.854 10.8 6.5 9.866a1 1 0 010-1.732L9.854 7.2l1.179-4.456A1 1 0 0112 2z" clip-rule="evenodd"></path></svg>`
}

const DocumentDuplicateIcon = {
  template: `<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 000 4h2a2 2 0 100-4H9z"></path><path fill-rule="evenodd" d="M10 15a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.5 2.5a1 1 0 101.414-1.414L11 8.586V3z" clip-rule="evenodd"></path></svg>`
}

export default {
  name: 'ContentGenius',
  components: {
    PencilIcon,
    SparklesIcon,
    DocumentDuplicateIcon,
    FolderSettingsModal,
    CustomDropdown,
    CountrySelector,
    ContentEditor,
    MultiSelect,
    ContentType
  },
  setup() {
    // Reactive data
    const contentStore = useContentStore();
    const notificationStore = useNotificationStore()
    const token = ref(null);
    const activeTab = ref('ai')
    const selectedArticles = ref([])
    const articleTitle = ref('')
    const keywords = ref('')
    const aiArticleTitle = ref('')
    const aiKeywords = ref('')
    const searchQuery = ref('')
    const showFolderSettings = ref(false)
    const resetFolderSettings = ref(false)
    const showDeletedArticles = ref(false)
    const showAvailableArticles = ref(true)
    const folderSearchQuery = ref('')
    const groupByDomain = ref(false)
    const isLoading = ref(false)
    const tableLoading = ref(false)
    const showCountryDropdown = ref(false)
    const selectedCountry = ref(null)
    const folderFormErrors = ref(null)
    const selectedFolder = ref({})
    const contentEditorData = ref(null)
    const showContentEditor = ref(false)
    const editingArticle = ref(null)
    const optimizeContent = ref(null)
    const deletedArticles = ref([])
    const selectedKeywords = ref([])
    const keywordError = ref('')
    const contentType = ref('')
    const apiProcessing = ref(false)
    const statusOptions = [
      {
        name: "Not begun",
        color: "#E31D1C",
        bg: "bg-[#E31D1C14] text-[#E31D1C]",
      },
      {
        name: "In Progress",
        color: "#2B82F7",
        bg: "bg-[#2B82F714] text-[#2B82F7]",
      },
      {
        name: "Needs review",
        color: "#FF9800",
        bg: "bg-[#FF980014] text-[#FF9800]",
      },
      {
        name: "Complete",
        color: "#20B100",
        bg: "bg-[#20B10014] text-[#20B100]",
      },
      {
        name: "Archive",
        color: "#B0B0B0",
        bg: "bg-[#B0B0B014] text-[#B0B0B0]",
      },
    ];
  const options = [
    { value: 'Web 2.0', label: 'Web 2.0' },
    { value: 'On-Page', label: 'On-Page Articles' },
    { value: 'Off-Page', label: 'Off-Page Blogs' },
    { value: 'Press Release', label: 'Press Release' }
  ]
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      per_page: 10,
      total: 0,
    })

    const paginationDeleted = ref({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0,
  })
    const errors = ref({
      keywords: '',
      pageUrl: ''
    })
    // Tab configuration
    const tabs = [
      // { id: 'write', name: 'Write yourself', icon: 'PencilIcon' },
      { id: 'ai', name: 'Write with AI', icon: 'SparklesIcon' },
      // { id: 'bulk', name: 'Write with AI in Bulk', icon: 'DocumentDuplicateIcon', badge: 'PRO ONLY' }
    ]

    // Folders data
    const folders = ref([])
    const fullFolderData = ref([])
    const selectedUpdateFolder = ref([])
    const articles = ref([])
    const start = computed(() =>
      pagination.value.total > 0
        ? (pagination.value.current_page - 1) * pagination.value.per_page + 1
        : 0
    )

    const end = computed(() =>
      pagination.value.total > 0
        ? Math.min(pagination.value.current_page * pagination.value.per_page, pagination.value.total)
        : 0
    )


    const startDeleted = computed(() =>
      paginationDeleted.value.total > 0
        ? (paginationDeleted.value.current_page - 1) * paginationDeleted.value.per_page + 1
        : 0
    )
    const visiblePages = computed(() => {
      const total = Number(pagination.value?.last_page ?? 0);
      const current = Number(pagination.value?.current_page ?? 1);
      const delta = 1; // how many pages around the current one

      if (total <= 5) {
        // if total pages small, show all
        return Array.from({ length: total }, (_, i) => i + 1);
      }

      const pages = [];

      // Always show first page
      pages.push(1);

      // Show second page only if we're near the start
      if (current <= 3) {
        pages.push(2, 3, '...', total - 1, total);
      } else if (current >= total - 2) {
        // Near the end
        pages.push('...', total - 3, total - 2, total - 1, total);
      } else {
        // In the middle
        pages.push('...', current - delta, current, current + delta, '...', total);
      }

      return [...new Set(pages.filter(Boolean))]; // remove duplicates
    });

    const visibleDeletedPages = computed (()=>{
 const pages = [];
    const total = paginationDeleted.value.last_page;
    const current = paginationDeleted.value.current_page;
    const delta = 2; // pages around current page

    if (total <= 7) {
      for (let i = 1; i <= total; i++) pages.push(i);
    } else {
      pages.push(1);
      if (current - delta > 2) pages.push('...');
      for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
        pages.push(i);
      }
      if (current + delta < total - 1) pages.push('...');
      pages.push(total);
    }
    return pages;
    })
    const endDeleted = computed(() =>
      paginationDeleted.value.total > 0
        ? Math.min(paginationDeleted.value.current_page * paginationDeleted.value.per_page, paginationDeleted.value.total)
        : 0
    )
    function getStatusStyle(status) {
      return statusOptions.find(s => s.name === status) || statusOptions[2]; // fallback to 'Needs review'
    }
    async function goToPage(page, type = 'available') {
    if (type === 'available') {
      if (page < 1 || page > pagination.value.last_page) return
      await fetchArticleByPage(page)
    } else {
      if (page < 1 || page > paginationDeleted.value.last_page) return
     const deleted =  await getDeletedArticles(page, 10, token.value)
        deletedArticles.value = deleted.data.data
        paginationDeleted.value = {
          current_page: deleted.data.current_page,
          last_page: deleted.data.last_page,
          per_page: deleted.data.per_page,
          total: deleted.data.total,
        }
    }
  }
    onBeforeMount(() => {
        token.value = localStorage.getItem('token')
        tableLoading.value = true
    })
    onMounted(async () => {
      try {
        contentEditorData.value = contentStore.getContentData
        isLoading.value = contentStore.getLoadingState
        if(contentStore.getArticles.data){
          articles.value = contentStore.getArticles.data
          pagination.value = contentStore.getPagination
        }else{
        await fetchArticleByPage()
        }
        tableLoading.value = false
        const deleted = await getDeletedArticles(1, 10 , token.value)
        deletedArticles.value = deleted.data.data
        paginationDeleted.value = {
          current_page: deleted.data.current_page,
          last_page: deleted.data.last_page,
          per_page: deleted.data.per_page,
          total: deleted.data.total,
        }
        await fetchFolders()

        // Check if we need to open an article from Content Planner or TopicalMaps
        const openArticleData = sessionStorage.getItem('openArticle')
        if (openArticleData) {
          try {
            const articleInfo = JSON.parse(openArticleData)

            if ((articleInfo.fromContentPlanner || articleInfo.fromTopicalMaps || articleInfo.fromKeywordResearch) && articleInfo.articleId) {
              // Clear the session storage
              sessionStorage.removeItem('openArticle')

              // Wait a bit for articles to load, then open the editor
              setTimeout(() => {
                openEditor(articleInfo.articleId, articleInfo.title, articleInfo.keywordData)
              }, 500)
            }
          } catch (e) {
            console.error('Failed to parse article data from session storage:', e)
            sessionStorage.removeItem('openArticle')
          }
        }
      } catch (err) {
        console.error('Failed to load articles:', err)
      }
    })

    // Access optimizedContent from sessionStorage if available
    const sessionOptimizedContent = ref(null)
    onMounted(() => {
      const sessionData = sessionStorage.getItem('optimizedContent');
      if (sessionData) {
        try {
          const parsed = JSON.parse(sessionData);
          console.log('ContentGenius loaded optimizedContent from sessionStorage:', parsed);
          sessionOptimizedContent.value = parsed;
        } catch (e) {
          console.error('Failed to parse optimizedContent from sessionStorage:', e);
        }
      } else {
        console.log("Session Data is not set");
      }
    });

  watch(
    () => contentStore.getContentState,
    async (newState, oldState) => {
      if (newState === "ArticleCreated" || newState == "ArticleUpdated") {
        try {
          contentStore.resetArticles()
          tableLoading.value = true
          const fetchedArticles = await getArticles(1);
          articles.value = fetchedArticles.data;
          pagination.value = {
            current_page: fetchedArticles.current_page,
            last_page: fetchedArticles.last_page,
            per_page: fetchedArticles.per_page,
            total: fetchedArticles.total,
          };
          contentStore.setPagination(pagination.value)
          contentStore.setArticles(fetchedArticles)
          tableLoading.value = false

        } catch (err) {
          console.error("Failed to fetch articles:", err);
        }
      }
    },
    { immediate: true }
  );
  watch(
    () => contentStore.getTableLoadingState,
    async (newState, oldState) => { 
      try {
          if (newState == true){
            tableLoading.value = true
          }else{
            tableLoading.value = false
          }
        }catch (err) {
          console.error("Failed to fetch articles:", err);
        }
    })
    // Computed properties
    const filteredArticles = computed(() => {
      if (!articles.value) return []
      if (!searchQuery.value) return articles.value

      return articles.value.filter(article =>
        article.title.toLowerCase().includes(searchQuery.value.toLowerCase())
      )
    })
    const filteredDeletedArticles = computed(() => {
      if (!deletedArticles.value) return []

      if (!searchQuery.value) return deletedArticles.value

      return deletedArticles.value.filter(article =>
        article.title.toLowerCase().includes(searchQuery.value.toLowerCase())
      )
    })

    const filteredFolders = computed(() => {
      if (!folderSearchQuery.value) return folders.value
      
      return folders.value.filter(folder =>
        folder.name.toLowerCase().includes(folderSearchQuery.value.toLowerCase())
      )
    })
  async function openEditor(contentGeniusId, title, providedKeywordData = null) {
    if(contentGeniusId){
      if(contentStore){
          contentEditorData.value = {
          title:contentStore?.getContentEditorData?.title,
            article: {
                data:{
                  blog: contentStore?.getContentEditorData?.article?.blog
                }
              },
              keywordData: contentStore?.getContentEditorData?.keywordData,
              location: contentStore?.getContentEditorData?.location,
              id:contentStore.getContentEditorData?.id,
              optimizeData:"",
              // meta: data.meta,
              // folder: data.folder,
              // createdOn: data.created_on
            };
      }
    optimizeContent.value = null
    Object.values(articles.value).forEach((data) => {
      if (data.id == contentGeniusId) {
        Object.values(data.key_word_and_article).forEach((keyWordData) => {
          if (keyWordData.content_genius_id == contentGeniusId) {
            if(data.analysis_score){
              optimizeContent.value = data.analysis_score
            }else{
              optimizeContent.value = null
            }
            const keywordData = keyWordData.related_suggested_keyword.data;
            const contentKeywords = providedKeywordData || getArticleFormatedKeyWords(keywordData);
            const ArticleContentType = keyWordData?.content_type ?? null;
            contentEditorData.value = {
              title:title,
                article: {
                   data:{
                     blog: keyWordData.content
                   }
                  },
              keywordData: contentKeywords,
              location: selectedCountry.value.name,
              id:contentGeniusId,
              optimizeData:optimizeContent.value,
              meta: data.meta,
              folder: data.folder,
              createdOn: data.created_on,
              contentType: ArticleContentType
            };
          }
        });
      }
    });

        showContentEditor.value = true
    }else{
      openContentEditor(contentEditorData.value)
    }
  }
    // Helper function to normalize keywords to an array
  function getKeywordsArray(keywords) {
    if (Array.isArray(keywords)) {
      if (keywords.length === 1 && typeof keywords[0] === 'string' && keywords[0].includes(',')) {
        return keywords[0].split(',').map(k => k.trim()).filter(Boolean)
      }
      // Filter out empty strings
      return keywords.filter(k => k && k.trim())
    }
    if (typeof keywords === 'string') {
      return keywords.split(',').map(k => k.trim()).filter(Boolean)
    }
    return []
  }
  const fetchArticleByPage = async(page) => {
        const fetchedArticles = await getArticles(page)  
        articles.value = fetchedArticles.data
        pagination.value = {
        current_page: fetchedArticles.current_page,
        last_page: fetchedArticles.last_page,
        per_page: fetchedArticles.per_page,
        total: fetchedArticles.total,
    }
  }
    // Methods
  const handleSaveFolderSettings = async (settings) => {
    
    folderFormErrors.value = null;
    const auth = useAuthStore()
    const userId = auth.user.id; 
    const payload = {
      user_id: userId,
      ...keysToSnake(settings)  
    };
  const response = await fetch('/api/create-folder', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token.value}`,
      },
      body: JSON.stringify(payload),
    });

    const data = await response.json();
        if (data.errors) {
          folderFormErrors.value = data.errors;
          notificationStore.error("Validation Error", 5000);
        }else{
          showFolderSettings.value = false
          resetFolderSettings.value = true
          folderFormErrors.value = null
          notificationStore.success(data.message, 2000);
          await fetchFolders()
        }
  };

const fetchFolders = async () => {
  try {
      const auth = useAuthStore()
      const userId = auth.user.id;
      const response = await fetch(`/api/folders?user_id=${userId}`,  {
        method: "get",
        headers: {
          "Content-Type": "application/json",
          'Authorization': `Bearer ${token.value}`,
        },
      })
      const result = await response.json()
      
      fullFolderData.value = result.data
      if (result.data) {
        folders.value = result.data.map(folder => ({
          id: folder.id,
          name: folder.folder_name,
          articleCount: folder.article_count,
          domain: folder.domain,
        }))
        if(selectedFolder.value){
          Object.values(result.data).forEach(folderData => {
           if(selectedFolder.value.id == folderData.id){
              selectFolder(folderData)
            }
          })
        }
      }
    } catch (err) {
      console.error("Failed to fetch folders:", err)
    }
  }
  

  function toSnakeCase(str) {
    return str.replace(/[A-Z]/g, letter => `_${letter.toLowerCase()}`);
  }

  function keysToSnake(obj) {
    if (Array.isArray(obj)) {
      return obj.map(v => keysToSnake(v));
    } else if (obj !== null && obj.constructor === Object) {
      return Object.keys(obj).reduce((acc, key) => {
        acc[toSnakeCase(key)] = keysToSnake(obj[key]);
        return acc;
      }, {});
    }
    return obj;
  }

    const getContentData = async() => {
      if(aiArticleTitle.value && selectedKeywords.value && selectedCountry.value && token.value && contentType.value){
        contentStore.setTableLoadingState(true)
        await contentStore.getContentData({
          aiArticleTitle: aiArticleTitle.value,
          keywords: selectedKeywords.value,
          selectedCountry: selectedCountry.value,
          contentType: contentType.value,
          folder: selectedFolder.value,
          token: token.value
        });
          aiArticleTitle.value = ""
        selectedKeywords.value = ""
        contentType.value = ""
      }else{
          notificationStore.error("Missing Fields Found", 5000);
          contentStore.setTableLoadingState(false);
          return;
      }

    }

    const calculateScore = async (title, content, id, firstKeyword, keywords, createdOn) => {
      await fetchArticleByPage()
      let competitors =
    optimizeContent.value?.top_competitors?.competitors?.length > 0
      ? optimizeContent.value.top_competitors.competitors
      : contentStore.getkeyWordCompetitor ?? [];
      if(optimizeContent.value){
        optimizeContent.value.factuality_score = 0;
        optimizeContent.value.word_count = 0;
        optimizeContent.value.heading1_count = 0;
        optimizeContent.value.heading2_count = 0;
        optimizeContent.value.paragraph_count = 0;
        optimizeContent.value.list_count = 0;
        optimizeContent.value.table_count = 0;
        optimizeContent.value.sentence_count = 0;
      }
      optimizeContent.value = await getContentOptimzation(content, title, "", firstKeyword, keywords);

      const data = {
        id: id,
        title: title,
        factuality: optimizeContent.value.factuality_score,
        wordCount: optimizeContent.value.word_count,
        created_on: createdOn,
      };

      saveScoreData(id, token.value, competitors, optimizeContent.value);
      updateArticle(data);
      await fetchArticleByPage()
    };

     const getContentOptimzation = async (content, title, meta, keyWord, keyWords) => {
      const response = await fetch('/api/content-optimization', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${token.value}`,
          },
          body: JSON.stringify({
          body_content: content, 
          title_tag: title,
          meta_description: meta,
          keyword:keyWord,
          keywords: keyWords,
        })
        });
        const data = await response.json();
        return data;
     }
 const modifyArticle = async (data) => {
  const keywordsOnly = data.related_suggested_keyword.data.map(item => item.keyword);
    const article = {
      id: data.content_genius_id,
      title: data.title,
      keywords: keywordsOnly,
      factuality: data.cs_score,
      created_on: data.createdOn
    }
    apiProcessing.value = true
    await updateArticle(article)
    apiProcessing.value = false
    // notificationStore.success("Article Updated Successfully", 200)
    await fetchArticleByPage()
    await fetchFolders()
 }
    function getFormattedDate() {
      const now = new Date();

      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, "0");
      const day = String(now.getDate()).padStart(2, "0");

      const hours = String(now.getHours()).padStart(2, "0");
      const minutes = String(now.getMinutes()).padStart(2, "0");
      const seconds = String(now.getSeconds()).padStart(2, "0");

      return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }
    const selectFolder = (folder) => {
      selectedFolder.value = folder
      Object.values(fullFolderData.value).forEach(folderData => {
        if(selectedFolder.value.id == folderData.id){
          selectedUpdateFolder.value = folderData
        }
      });
    }

    const showFolderMenu = (folder) => {
      // Implement folder menu actions
      console.log('Show menu for folder:', folder)
    }

    const handleCountrySelect = (country) => {
      console.log('Selected country:', country)
  
    }
const getArticleFormatedKeyWords = (keywordData) => {  
  const keywords = [];
  const suggestedKeywords = [];
  let suggestedId = 1;
  
  // Handle both data formats - array format (from database) and object format (from API)
  let dataToProcess = keywordData;
  
  // If it's an array, process it directly
  if (Array.isArray(keywordData)) {
    dataToProcess = keywordData;
  } else if (keywordData && typeof keywordData === 'object') {
    // If it's an object, convert to array
    dataToProcess = Object.values(keywordData);
  }
  
  // Handle related keywords
  if (Array.isArray(dataToProcess) && dataToProcess.length > 0) {
    // Check if first item has related_keywords.data (database format)
    if (dataToProcess[0]?.related_keywords?.data) {
      const related = dataToProcess[0].related_keywords.data;
      related.forEach((rel, i) => {
        keywords.push({
          id: i + 1,
          name: rel.name ?? rel.keyword,
          metrics: {
            sv: rel.avg_search_volume ?? rel.metrics?.sv,
            kd: rel.keyword_difficulty ?? rel.metrics?.kd,
            cpc: formatCPC(rel.cpc ?? rel.metrics?.cpc ?? 0)
          },
          color: 'green'
        });
      });
    } else {
      // Handle API response format (like from ContentPlannerViewTable.vue)
      dataToProcess.forEach((item, index) => {
        // Handle related keywords - check both formats
        if (item.related_keywords?.data && Array.isArray(item.related_keywords.data)) {
          keywords.push(...item.related_keywords.data.map((rel, i) => ({
            id: keywords.length + i + 1,
            name: rel.name ?? rel.keyword ?? rel.text,
            metrics: {
              sv: rel.avg_search_volume ?? rel.metrics?.sv,
              kd: rel.keyword_difficulty ?? rel.metrics?.kd,
              cpc: formatCPC(rel.cpc ?? rel.metrics?.cpc ?? 0)
            },
            color: 'green'
          })));
        } else if (Array.isArray(item.related_keywords)) {
          keywords.push(...item.related_keywords.map((rel, i) => ({
            id: keywords.length + i + 1,
            name: rel.name ?? rel.keyword ?? rel.text,
            metrics: {
              sv: rel.avg_search_volume ?? rel.metrics?.sv,
              kd: rel.keyword_difficulty ?? rel.metrics?.kd,
              cpc: formatCPC(rel.cpc ?? rel.metrics?.cpc ?? 0)
            },
            color: 'green'
          })));
        }
      });
    }
  }

  // Handle suggested keywords
  Object.values(dataToProcess).forEach((item) => {
    if (item?.suggested_keywords?.data) {
      const suggested = item.suggested_keywords.data || [];
      suggested.forEach((s) => {
        suggestedKeywords.push({
          id: suggestedId++,
          text: s.text ?? s.keyword,
          metrics: {
            sv: s.metrics?.sv ?? s.avg_search_volume,
            kd: s.metrics?.kd ?? s.keyword_difficulty,
            cpc: formatCPC(s.metrics?.cpc ?? s.cpc ?? 0)
          }
        });
      });
    }
  });

  return {
    relatedKeywords: keywords,
    suggestedKeywords
  };
};

    const getFormatedKeyWords = (keywordData) => {
    const keywords = [];
    const suggestedKeywords = [];
    let suggestedId = 1;
    
    Object.keys(keywordData).forEach((key, index) => {
      const item = keywordData[key];
      
      // Keywords (related_keywords)
      const related = item.related_keywords?.data?.[0];      
      if (related) {
        keywords.push({
          id: index + 1,
          name: item.keyword,
          metrics: {
            sv: related.avg_search_volume,
            kd: related.keyword_difficulty,
            cpc: formatCPC(related.cpc)
          },
          color: 'green'
        });
      }
      const suggested = item.suggested_keywords?.data || [];

      suggested.forEach((s) => {
        suggestedKeywords.push({
          id: suggestedId++,
          text: s.text ?? s.keyword, // fallback if it's "keyword"
          metrics: {
            sv: s.metrics?.avg_search_volume ?? s.avg_search_volume,
            kd: s.metrics?.keyword_difficulty?? s.keyword_difficulty,
            cpc: formatCPC(s.metrics?.cpc ?? s.cpc)
          }
        });
      });
    });

    return {
        relatedKeywords: keywords,       
        suggestedKeywords: suggestedKeywords
      }
    }
    const formatCPC = (value) => {
      if (value == null) return '$0';
      const num = parseFloat(String(value).replace(/[^0-9.]/g, '')) || 0;
      return '$' + num;
    };

    // Example assignees with name and email
    const assignees = ref([
      { id: 1, name: 'example', email: 'example@myaio.com' },
      { id: 2, name: 'Ceo', email: 'ceo@myaio.com' }
    ])
    const validateKeywords = () => {
      if (selectedKeywords.value.length === 0) {
        keywordError.value = 'Please select at least one keyword'
        return false
      }
      if (selectedKeywords.value.length > 3) {
        keywordError.value = 'Please select no more than 3 keywords'
        return false
      }
      keywordError.value = ''
      return true
    }
    const isFormValid = computed(() => {
      // Check if keywords are valid (at least one selected and no more than 3)
      const keywordValid = selectedKeywords.value.length > 0 && selectedKeywords.value.length <= 3
      // Check if URL is valid (not empty and no errors)
      const urlValid = pageUrl.value.trim() && !urlError.value
      
      return keywordValid && urlValid
    })
    // For editing selection
    const tempSelectedAssignees = ref([])
    const newRecipientEmail = ref('')

    function openAssigneeDropdown(article) {
      tempSelectedAssignees.value = article.assignees ? [...article.assignees] : []
    }

    function toggleTempAssignee(user) {
      const idx = tempSelectedAssignees.value.findIndex(a => a.id === user.id)
      if (idx === -1) {
        tempSelectedAssignees.value.push(user)
      } else {
        tempSelectedAssignees.value.splice(idx, 1)
      }
    }

    function addRecipientFromInput() {
      const email = newRecipientEmail.value.trim()
      if (!email) return
      const exists = assignees.value.some(a => a.email.toLowerCase() === email.toLowerCase())
      if (!exists) {
        const newId = Math.max(0, ...assignees.value.map(a => a.id)) + 1
        const newUser = { id: newId, name: '', email }
        assignees.value.push(newUser)
        tempSelectedAssignees.value.push(newUser)
      }
      newRecipientEmail.value = ''
    }

    function cancelAssigneeEdit(close) {
      tempSelectedAssignees.value = []
      if (close) close()
    }

    function updateAssigneeList(article, close) {
      article.assignees = [...tempSelectedAssignees.value]
      if (close) close()
    }

    function getColor(score) {
      if (score >= 80) return '#22c55e' // green
      if (score >= 60) return '#facc15' // yellow
      return '#ef4444' // red
    }

    // Dropdown for row actions
    const openMenuId = ref(null)
    function toggleMenu(articleId) {
      openMenuId.value = openMenuId.value === articleId ? null : articleId
    }
    function closeMenu() {
      openMenuId.value = null
    }
    async function exportContentToPDF(article) {
      if (!article?.key_word_and_article?.[0]?.content) return;

      // ✅ Normalize content: wrap in #editorContainer and apply fallback styles
      const formattedContent = `
        <div id="editorContainer" style="
          font-size: 16px;
          line-height: 1.6;
          font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica Neue, Arial;
          color: #111827;
        ">
          ${article.key_word_and_article[0].content}
        </div>
      `;

      // ✅ Add fallback structure formatting (same as in your formatData)
      const fallbackStyles = `
        <style>
          #editorContainer h1 { font-size: 2rem; font-weight: bold; margin: 1rem 0 0.5rem; }
          #editorContainer h2 { font-size: 1.5rem; font-weight: bold; margin: 1rem 0 0.5rem; }
          #editorContainer h3 { font-size: 1.25rem; font-weight: bold; margin: 0.75rem 0 0.5rem; }
          #editorContainer p  { margin-bottom: 1rem; line-height: 1.5; }
          #editorContainer ul { padding-left: 1.5rem; margin-bottom: 1rem; list-style-type: disc; }
          #editorContainer ol { padding-left: 1.5rem; margin-bottom: 1rem; list-style-type: decimal; }
          #editorContainer table { border-collapse: collapse; width: 100%; margin-bottom: 1rem; }
          #editorContainer th, #editorContainer td { border: 1px solid #ddd; padding: 8px; }
          #editorContainer th { background-color: #f2f2f2; color: black; }
          #editorContainer pre {
            background: #f5f5f5;
            color: black;
            padding: 1rem;
            overflow-x: auto;
            border-radius: 4px;
            white-space: pre-wrap;
            word-break: break-word;
          }
          #editorContainer pre code {
            font-family: monospace;
          }
        </style>
      `;

      const combinedHTML = fallbackStyles + formattedContent;

      // ✅ Now export with proper formatting
      await exportBrief(combinedHTML, article.title, 'English');

      // Close the menu after exporting
      closeMenu();
    }
  async function deleteArticle(article, actionType) {
      apiProcessing.value = true
    if (article && !selectedArticles.value.includes(article.id)) {
      selectedArticles.value.push(article.id);
    }
    if (selectedArticles.value.length === 0) {
      return;
    }
    const formatedData = {
      id: selectedArticles.value,  
      deleted: actionType
    };

    const response = await fetch('/api/articles/delete', {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token.value}`,
      },
      body: JSON.stringify(formatedData)
    });

    const data = await response.json();
    notificationStore.success(data.message, 2000);
    const articlesData = await getArticles()
    contentStore.setPagination(articlesData)
      const fetchedArticles = await getArticles(1)  
      articles.value = fetchedArticles.data
      pagination.value = {
      current_page: fetchedArticles.current_page,
      last_page: fetchedArticles.last_page,
      per_page: fetchedArticles.per_page,
      total: fetchedArticles.total,
    }
      const deleted = await getDeletedArticles(1, 10 , token.value)
        deletedArticles.value = deleted.data.data
        paginationDeleted.value = {
          current_page: deleted.data.current_page,
          last_page: deleted.data.last_page,
          per_page: deleted.data.per_page,
          total: deleted.data.total,
        }
    apiProcessing.value = false
    // await getDeletedArticles()
    // Clear selection after deletion
    selectedArticles.value = [];

    closeMenu();
  }
    // Click outside to close dropdown
    if (typeof window !== 'undefined') {
      window.addEventListener('click', (e) => {
        if (!e.target.closest('.row-action-menu')) openMenuId.value = null
      })
    }

    function openContentEditor(article) {
      editingArticle.value = article
      showContentEditor.value = true
    }
    function closeContentEditor() {
      showContentEditor.value = false
      editingArticle.value = null
    }

    return {
      activeTab,
      articleTitle,
      keywords,
      aiArticleTitle,
      aiKeywords,
      searchQuery,
      tabs,
      articles,
      filteredArticles,
      showFolderSettings,
      handleSaveFolderSettings,
      folderSearchQuery,
      groupByDomain,
      selectedFolder,
      folders,
      filteredFolders,
      selectFolder,
      showFolderMenu,
      showCountryDropdown,
      selectedCountry,
      handleCountrySelect,
      getKeywordsArray,
      assignees,
      tempSelectedAssignees,
      newRecipientEmail,
      toggleTempAssignee,
      addRecipientFromInput,
      cancelAssigneeEdit,
      updateAssigneeList,
      openAssigneeDropdown,
      getColor,
      openMenuId,
      toggleMenu,
      closeMenu,
      exportContentToPDF,
      deleteArticle,
      showContentEditor,
      editingArticle,
      openContentEditor,
      closeContentEditor,
      getContentData,
      isLoading,
      folderFormErrors,
      selectedUpdateFolder,
      generateArticleWithAi,
      createArticle,
      getFormattedDate,
      openEditor,
      contentEditorData,
      pagination,
      goToPage,
      start,
      end,
      updateArticle,
      tableLoading,
      getContentOptimzation,
      optimizeContent,
      getArticles,
      getDeletedArticles,
      selectedArticles,
      showDeletedArticles,
      showAvailableArticles,
      filteredDeletedArticles,
      startDeleted,
      endDeleted,
      paginationDeleted,
      calculateScore,
      modifyArticle,
      token,
      contentStore,
      getStatusStyle,
      statusOptions,
      resetFolderSettings,
      errors,
      selectedKeywords,
      keywordError,
      contentType,
      visiblePages,
      visibleDeletedPages,
      apiProcessing,
      fetchFolders,
      options,
      fetchArticleByPage
    }
  }
}
</script>

<style scoped>
/* Smooth transition for dropdown */
.v-enter-active,
.v-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.v-enter-from,
.v-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* Custom scrollbar for better appearance */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

::-webkit-scrollbar-track {
  background: #1f2937;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #6b7280;
}

/* Country Selector Custom Styles */
:deep(.country-selector .selector-display) {
  padding: 0.5rem 0.75rem;
  border: 1px solid #e5e7eb;
  background: #f9fafb;
  font-size: 0.875rem;
  min-height: auto;
}

:deep(.country-selector .selector-display:hover) {
  background: #f3f4f6;
  border-color: #d1d5db;
}

:deep(.country-selector .country-name) {
  color: #4b5563;
  font-weight: 400;
  font-size: 0.875rem;
}

:deep(.country-selector .chevron) {
  color: #9ca3af;
  width: 1rem;
  height: 1rem;
}

:deep(.country-selector .dropdown) {
  border-color: #e5e7eb;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

:deep(.country-selector .search-input) {
  font-size: 0.875rem;
  padding: 0.5rem 0.75rem;
}

:deep(.country-selector .country-option) {
  padding: 0.5rem 0.75rem;
}

:deep(.country-selector .country-option:hover) {
  background-color: #3b82f6;
}

:deep(.country-selector .country-option.preferred) {
  background-color: #f9fafb;
}

:deep(.country-selector .country-option.preferred:hover) {
  background-color: #3b82f6;
}
:deep(.country-selector) {
  width: 200px !important;
}
.paginationContainer_tVixD {
    border-radius: 0 0 8px 8px;
    border-top: 1px solid #ddd;
    box-shadow: 0 -1px 0 #ddd, 0 -3px 10px rgba(0, 0, 0, .02);
    display: flex;
    justify-content: flex-end;
    padding: 20px 25px;
    white-space: nowrap;
}

.pagination_owuk8.ant-pagination,
.pagination_owuk8 .ant-pagination {
    align-items: center;
    display: flex;
    justify-content: flex-end;
}

.pagination_owuk8.ant-pagination .ant-pagination-total-text,
.pagination_owuk8 .ant-pagination .ant-pagination-total-text {
    line-height: 20px;
    margin-top: 6px;
}

.page_vAFfH * {
    font-family: "Inter", sans-serif;
}

.ant-pagination {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    color: rgba(0, 0, 0, 0.85);
    font-size: 14px;
    font-variant: tabular-nums;
    line-height: 1.5715;
    list-style: none;
    font-feature-settings: 'tnum';
}

.ant-pagination-total-text {
    display: inline-block;
    height: 32px;
    margin-right: 8px;
    line-height: 30px;
    vertical-align: middle;
}

.pagination_owuk8.ant-pagination .ant-pagination-next,
.pagination_owuk8.ant-pagination .ant-pagination-prev,
.pagination_owuk8.ant-pagination .ant-pagination-next .ant-pagination-item-link,
.pagination_owuk8.ant-pagination .ant-pagination-next .ant-pagination-item,
.pagination_owuk8.ant-pagination .ant-pagination-prev .ant-pagination-item-link,
.pagination_owuk8.ant-pagination .ant-pagination-prev .ant-pagination-item,
.pagination_owuk8 .ant-pagination .ant-pagination-next,
.pagination_owuk8 .ant-pagination .ant-pagination-prev,
.pagination_owuk8 .ant-pagination .ant-pagination-next .ant-pagination-item-link,
.pagination_owuk8 .ant-pagination .ant-pagination-next .ant-pagination-item,
.pagination_owuk8 .ant-pagination .ant-pagination-prev .ant-pagination-item-link,
.pagination_owuk8 .ant-pagination .ant-pagination-prev .ant-pagination-item {
    background: #1D1D31 !important;
    border: 0 !important;
    border-radius: 10px !important;
    box-sizing: border-box;
    color: #EDEDED99 !important;
    font-size: 14px !important;
    font-weight: 400 !important;
}

.pagination_owuk8.ant-pagination .ant-pagination-item-link,
.pagination_owuk8 .ant-pagination .ant-pagination-item-link {
    align-items: center;
}

.ant-pagination-prev,
.ant-pagination-next,
.ant-pagination-jump-prev,
.ant-pagination-jump-next {
    display: inline-block;
    min-width: 32px;
    height: 32px;
    color: rgba(0, 0, 0, 0.85);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
    line-height: 32px;
    text-align: center;
    vertical-align: middle;
    list-style: none;
    border-radius: 2px;
    cursor: pointer;
    transition: all 0.3s;
}

.ant-pagination-prev,
.ant-pagination-jump-prev,
.ant-pagination-jump-next {
    margin-right: 8px;
}

.ant-pagination-jump-prev,
.ant-pagination-jump-next {
    outline: 0;
}

.ant-pagination-jump-prev .ant-pagination-item-container,
.ant-pagination-jump-next .ant-pagination-item-container {
    position: relative;
}

.ant-pagination-jump-prev .ant-pagination-item-container .ant-pagination-item-ellipsis,
.ant-pagination-jump-next .ant-pagination-item-container .ant-pagination-item-ellipsis {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    display: block;
    margin: auto;
    color: rgba(0, 0, 0, 0.25);
    font-family: Arial, Helvetica, sans-serif;
    letter-spacing: 2px;
    text-align: center;
    text-indent: 0.13em;
    opacity: 1;
    transition: all 0.2s;
}

.ant-pagination-jump-prev .ant-pagination-item-container .ant-pagination-item-link-icon,
.ant-pagination-jump-next .ant-pagination-item-container .ant-pagination-item-link-icon {
    color: #1890ff;
    font-size: 12px;
    letter-spacing: -1px;
    opacity: 0;
    transition: all 0.2s;
}
table {
  width: 100%;
}

table tr {
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

table tr td {
  height: 50px;
  vertical-align: middle;
  padding: 8px;
}

table tr td span {
  display: block;
}

table tr td.td-1 {
  width: 20px;
}

table tr td.td-1 span {
  width: 20px;
  height: 20px;
}

table tr td.td-2 {
  width: 50px;
}

table tr td.td-2 span {
  background-color: rgba(0, 0, 0, 0.15);
  width: 50px;
  height: 50px;
}

table tr td.td-3 {
  width: 400px;
  /* padding-right: 100px; */
}

table tr td.td-3 span {
  height: 12px;
  background: linear-gradient(to right, #eee 20%, #ddd 50%, #eee 80%);
  background-size: 500px 100px;
  animation-name: moving-gradient;
  animation-duration: 1s;
  animation-iteration-count: infinite;
  animation-timing-function: linear;
  animation-fill-mode: forwards;
}



element.style {
    text-align: left;
}
.tableContainer_w7SyN .tableStyles_URWaY .ant-table-tbody .ant-table-cell {
    padding-left: 0 !important;
    padding-right: 0 !important;
}
.tableOuterPages_pVhUK table .ant-table-tbody tr:nth-child(even) td {
    background: #fff !important;
    border-bottom: 1px solid #f4f4f4 !important;
    box-shadow: none;
    font-weight: 400;
    white-space: nowrap;
}
.tableOuterPages_pVhUK table tr:nth-child(even) td {
    background: #f9f9fb !important;
}
.table_LeeLP .ant-table-tbody > tr td {
    background: #fff !important;
    box-shadow: inset 0 1px 0 #dedede;
}
.table_LeeLP .ant-table-tbody > tr > td {
    border: 0 !important;
    color: #121212;
    font-size: 14px;
    font-weight: 400;
    padding: 0;
}
.tableOuterPages_pVhUK table tr td {
    padding-bottom: 15px;
    padding-top: 15px;
    text-align: center;
}
.ant-table-tbody > tr > td {
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.3s;
}
.ant-table-thead > tr > th, .ant-table-tbody > tr > td, .ant-table tfoot > tr > th, .ant-table tfoot > tr > td {
    position: relative;
    padding: 16px 16px;
    overflow-wrap: break-word;
}


element.style {
    border-radius: 6px;
    background-color: rgba(255, 133, 54, 0.07);
    padding: 3px 10px;
}
.page_vAFfH * {
    font-family: "Inter", sans-serif;
}
 .custom-spinner svg {
    animation: spin 1s linear infinite; /* Rotates indefinitely */
  }

  /* Define the spinning animation */
  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }
    100% {
      transform: rotate(360deg);
    }
  }
  .loading-table-body {
  background-color: #131327;
  color: #B0B0B0;
}

.skeleton-box {
  background: linear-gradient(90deg, #2A2A3C 25%, #1E1E2D 50%, #2A2A3C 75%);
  background-size: 200% 100%;
  animation: skeleton-loading 1.5s infinite linear;
  border-radius: 6px; /* soft corners */
}

@keyframes skeleton-loading {
  0% {
    background-position: 200% 0;
  }
  100% {
    background-position: -200% 0;
  }
}

</style>