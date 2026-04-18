<template>
  <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full mx-2 max-h-[90vh] overflow-y-auto">
      <div class="flex justify-between items-center px-6 py-3 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Create Topical Map</h2>
        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 384 512">
            <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
          </svg>
        </button>
      </div>

      <div class="border-b border-gray-200">
        <div class="flex">
          <div class="flex-1 border-r border-gray-200">
            <div :class="['px-4 py-2', currentStep === 'choose_a_topic' ? 'bg-blue-50 border-b-2 border-blue-500' : 'bg-gray-100']">
              <div :class="['text-xs mb-1', currentStep === 'choose_a_topic' ? 'text-gray-500' : 'text-gray-400']">Step 1</div>
              <div :class="['text-sm font-medium', currentStep === 'choose_a_topic' ? 'text-gray-900' : 'text-gray-400']">Choose a topic</div>
            </div>
          </div>
          <div class="flex-1">
            <div :class="['px-4 py-2', currentStep === 'ai_writing_settings' ? 'bg-blue-50 border-b-2 border-blue-500' : 'bg-gray-100']">
              <div :class="['text-xs mb-1', currentStep === 'ai_writing_settings' ? 'text-gray-500' : 'text-gray-400']">Step 2</div>
              <div :class="['text-sm font-medium', currentStep === 'ai_writing_settings' ? 'text-gray-900' : 'text-gray-400']">AI Writing Settings</div>
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-2">
        <div v-if="currentStep === 'choose_a_topic'">
          <div class="mb-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Select folder:</label>
            <div class="relative">
              <button @click="toggleFolderDropdown" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-white text-left flex justify-between items-center hover:bg-gray-50">
                <span>{{ selectedFolder }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 1024 1024">
                  <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                </svg>
              </button>
              
              <div v-if="showFolderDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-30">
                <div class="py-1">
                  <button v-for="folder in folderOptions" :key="folder" @click="selectFolder(folder)" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    {{ folder }}
                  </button>
                </div>
              </div>
            </div>
            
            <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-md flex items-center gap-2">
              <svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 512 512">
                <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175.5 175.5c-9.4 9.4-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47c-9.4-9.4-24.6-9.4-33.9 0z"/>
              </svg>
              <span class="text-[10px] text-red-700">
                The "All articles" folder is selected. To keep your topical maps organized, we recommend you create a new folder or select a different one for better content management.
              </span>
            </div>
          </div>

          <div class="mb-2">
            <label class="block text-xs font-semibold text-gray-700 mb-2">Pillar Page URL (Optional)</label>
            <input v-model="pillarPageUrl" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="https://example.com/pillar-page">
          </div>

          <div class="flex gap-4 mb-2">
            <div class="flex-1">
              <label class="block text-xs font-semibold text-gray-700 mb-2">Target Keyword (Topic)</label>
              <input v-model="targetKeyword" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g chocolate donuts">
            </div>
            <div class="w-48">
              <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
              <div class="relative">
                <button @click="toggleLanguageDropdown" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-white text-left flex justify-between items-center hover:bg-gray-50">
                  <span>{{ selectedLanguage }}</span>
                  <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 320 512">
                    <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
                  </svg>
                </button>
                
                <div v-if="showLanguageDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-30">
                  <div class="py-1">
                    <button v-for="language in languageOptions" :key="language" @click="selectLanguage(language)" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                      {{ language }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-md flex items-start gap-2">
            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 512 512">
              <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
            </svg>
            <span class="text-xs text-blue-700">
              Input the number of clusters (categories) you want to create based on your target keyword. Next, specify the number of long-tail keywords to be generated within each cluster. Finally, choose the quantity of article titles to be generated for each long-tail keyword.
            </span>
          </div>

          <div class="mb-3">
            <div class="flex items-center gap-4">
              <div class="text-center">
                <label class="block text-xs font-medium text-gray-700 mb-2">Clusters (Categories)</label>
                <div class="relative">
                  <input v-model.number="clusters" type="number" min="1" max="10" class="w-20 px-3 py-2 border border-gray-300 rounded-md text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <div class="absolute right-1 top-1 flex flex-col">
                    <button @click="incrementValue('clusters')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                      </svg>
                    </button>
                    <button @click="decrementValue('clusters')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <div class="text-xl text-gray-400 mt-6">×</div>

              <div class="text-center">
                <label class="block text-xs font-medium text-gray-700 mb-2">Long tails</label>
                <div class="relative">
                  <input v-model.number="longTails" type="number" min="1" max="10" class="w-20 px-3 py-2 border border-gray-300 rounded-md text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <div class="absolute right-1 top-1 flex flex-col">
                    <button @click="incrementValue('longTails')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                      </svg>
                    </button>
                    <button @click="decrementValue('titleCount')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <div class="text-xl text-gray-400 mt-6">×</div>

              <div class="text-center">
                <label class="block text-xs font-medium text-gray-700 mb-2">Title Count</label>
                <div class="relative">
                  <input v-model.number="titleCount" type="number" min="1" max="10" class="w-20 px-3 py-2 border border-gray-300 rounded-md text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <div class="absolute right-1 top-1 flex flex-col">
                    <button @click="incrementValue('titleCount')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"/>
                      </svg>
                    </button>
                    <button @click="decrementValue('titles')" class="p-0.5 text-gray-400 hover:text-gray-600">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <div class="text-lg text-gray-600 mt-6">=</div>
              <div class="text-lg font-medium text-gray-900 mt-6">{{ totalArticleIdeas }} article idea{{ totalArticleIdeas !== 1 ? 's' : '' }}</div>
            </div>
            
            <div class="mt-2 text-xs text-gray-500">
              Total upper limit is 1,000 results (10×10×10)
            </div>
          </div>
        </div>

        <div v-if="currentStep === 'ai_writing_settings'">
          <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-md flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 512 512">
              <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
            </svg>
            <span class="text-sm text-blue-700">
              Configure and review all AI settings to ensure you generate a high-quality topical map.
            </span>
          </div>

          <div class="flex gap-6">
            <div class="w-64 flex-shrink-0">
              <div class="space-y-1">
                <div @click="setActiveNavItem('general')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'general' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/>
                  </svg>
                  <span>General</span>
                </div>
                <div @click="setActiveNavItem('writing')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'writing' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z"/>
                  </svg>
                  <span>Writing</span>
                </div>
                <div @click="setActiveNavItem('terms_to_exclude')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'terms_to_exclude' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                    <path d="M0 96C0 60.7 28.7 32 64 32l320 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zM177 175c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47z"/>
                  </svg>
                  <span>Terms to exclude</span>
                </div>
                <div @click="setActiveNavItem('images')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'images' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zm64 48a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm2.4 258.4c4 8.3 12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4z"/>
                  </svg>
                  <span>Images</span>
                </div>
                <div @click="setActiveNavItem('links_to_include')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'links_to_include' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 576 512">
                    <path d="M160 256c0-17.7 14.3-32 32-32l192 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-192 0c-17.7 0-32-14.3-32-32zm256-160l-64 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l64 0c53 0 96 43 96 96s-43 96-96 96l-64 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l64 0c88.4 0 160-71.6 160-160s-71.6-160-160-160z"/>
                  </svg>
                  <span>Links to include</span>
                </div>
                <div @click="setActiveNavItem('company_info')" :class="['flex items-center gap-3 px-3 py-2 text-sm cursor-pointer transition-colors', activeNavItem === 'company_info' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50']">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 384 512">
                    <path d="M0 48C0 21.5 21.5 0 48 0L336 0c26.5 0 48 21.5 48 48l0 416c0 26.5-21.5 48-48 48l-96 0 0-80c0-26.5-21.5-48-48-48s-48 21.5-48 48l0 80-96 0c-26.5 0-48-21.5-48-48L0 48z"/>
                  </svg>
                  <span>Company Info</span>
                  <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded font-medium">beta</span>
                </div>
              </div>
            </div>

            <div class="flex-1 max-h-96 overflow-y-auto">
              <div v-if="activeNavItem === 'general'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">General</h3>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Folder name</label>
                  <input v-model="aiSettings.folderName" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Folder name">
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Domain</label>
                  <input v-model="aiSettings.domain" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Domain">
                </div>

                <div class="p-3 bg-green-50 border border-green-200 rounded-md">
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-green-700">Fill settings based on your URL with AI.</span>
                    <button class="flex items-center gap-2 px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 576 512">
                        <path d="M234.7 42.7L197 56.8c-3 1.1-5 4-5 7.2s2 6.1 5 7.2l37.7 14.1L248.8 123c1.1 3 4 5 7.2 5s6.1-2 7.2-5l14.1-37.7L315 71.2c3-1.1 5-4 5-7.2s-2-6.1-5-7.2L277.3 42.7 263.2 5c-1.1-3-4-5-7.2-5s-6.1 2-7.2 5L234.7 42.7z"/>
                      </svg>
                      Populate All Settings with AI
                    </button>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Website purpose</label>
                  <input v-model="aiSettings.websitePurpose" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Website purpose">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Niche</label>
                    <input v-model="aiSettings.niche" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Niche">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Default audience</label>
                    <input v-model="aiSettings.defaultAudience" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Default audience">
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search intent</label>
                    <select v-model="aiSettings.searchIntent" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="intent in searchIntentOptions" :key="intent" :value="intent">{{ intent }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Business intent</label>
                    <input v-model="aiSettings.businessIntent" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Business intent">
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Company background</label>
                  <textarea v-model="aiSettings.companyBackground" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Company background"></textarea>
                </div>
              </div>

              <div v-if="activeNavItem === 'writing'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">Writing</h3>
                
                <div class="grid grid-cols-3 gap-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                    <select v-model="aiSettings.language" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="lang in languageOptions" :key="lang" :value="lang">{{ lang }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Voice</label>
                    <select v-model="aiSettings.voice" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="voice in voiceOptions" :key="voice" :value="voice">{{ voice }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Point of view</label>
                    <select v-model="aiSettings.pointOfView" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="pov in pointOfViewOptions" :key="pov" :value="pov">{{ pov }}</option>
                    </select>
                  </div>
                </div>
                
                <div class="grid grid-cols-3 gap-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Act as who?</label>
                    <input v-model="aiSettings.actAsWho" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Act as who?">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reading level</label>
                    <select v-model="aiSettings.readingLevel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="level in readingLevelOptions" :key="level" :value="level">{{ level }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Content length</label>
                    <select v-model="aiSettings.contentLength" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="length in contentLengthOptions" :key="length" :value="length">{{ length }}</option>
                    </select>
                  </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Writing style</label>
                    <input v-model="aiSettings.writingStyle" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Writing style">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">FAQ Section</label>
                    <select v-model="aiSettings.faqSection" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="faq in faqSectionOptions" :key="faq" :value="faq">{{ faq }}</option>
                    </select>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Writing options</label>
                  <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                      <label class="flex items-center gap-3">
                        <input v-model="aiSettings.generateMetadata" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Generate meta data</span>
                      </label>
                      <label class="flex items-center gap-3">
                        <input v-model="aiSettings.disableFinalThought" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Disable Final Thought</span>
                      </label>
                    </div>
                    <div class="space-y-3">
                      <label class="flex items-center gap-3">
                        <input v-model="aiSettings.includeTableOfContents" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Include table of contents</span>
                      </label>
                      <label class="flex items-center gap-3">
                        <input v-model="aiSettings.boldFocusTerms" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Bold focus terms in AI content</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <div v-if="activeNavItem === 'terms_to_exclude'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">Terms to Exclude</h3>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">AI will try to write without using these terms</label>
                  <input v-model="aiSettings.termsToExclude" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter term(s) and phrase(s), separated by commas, and hit enter.">
                </div>
              </div>

              <div v-if="activeNavItem === 'images'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">Images</h3>
                
                <div class="space-y-4">
                  <label class="flex items-center gap-3">
                    <input v-model="aiSettings.generateHeroImage" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                    <span class="text-sm text-gray-700">Generate an article hero image</span>
                  </label>
                  
                  <label class="flex items-center gap-3">
                    <input v-model="aiSettings.generateH2Images" type="checkbox" class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                    <span class="text-sm text-gray-700">Generate one image per H2 section</span>
                  </label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Aspect ratio</label>
                    <select v-model="aiSettings.aspectRatio" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option v-for="ratio in aspectRatioOptions" :key="ratio" :value="ratio">{{ ratio }}</option>
                    </select>
                  </div>
                </div>

                <div>
                  <div class="flex items-center gap-2 mb-2">
                    <label class="block text-sm font-medium text-gray-700">AI Image Generation Prompt</label>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded font-medium">beta</span>
                  </div>
                  <textarea v-model="aiSettings.imagePrompt" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter AI Image Generation Prompt"></textarea>
                </div>
              </div>

              <div v-if="activeNavItem === 'links_to_include'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">Links to Include</h3>
                
                <div>
                  <div class="flex items-center gap-2 mb-3">
                    <label class="block text-sm font-medium text-gray-700">Global internal links</label>
                  </div>
                  
                  <button @click="addInternalLink" class="text-blue-600 text-sm font-medium hover:text-blue-800 mb-3">+ Add internal link</button>
                  
                  <div class="space-y-2">
                    <div v-for="(link, index) in aiSettings.internalLinks" :key="index" class="flex items-center gap-2">
                      <select v-model="link.type" class="w-24 px-2 py-1 border border-gray-300 rounded text-sm">
                        <option value="Required">Required</option>
                        <option value="Optional">Optional</option>
                      </select>
                      <input v-model="link.url" type="text" placeholder="Link" class="flex-1 px-3 py-1 border border-gray-300 rounded text-sm">
                      <button @click="removeInternalLink(index)" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                          <path d="M177.7 32l92.5 0c5.5 0 10.6 2.8 13.6 7.5L299.1 64 148.9 64l15.3-24.5c2.9-4.7 8.1-7.5 13.6-7.5zM336.9 64L311 22.6C302.2 8.5 286.8 0 270.3 0L177.7 0C161.2 0 145.8 8.5 137 22.6L111.1 64 64.1 64 32 64 16 64C7.2 64 0 71.2 0 80s7.2 16 16 16l18.3 0L59.8 452.6C62.1 486.1 90 512 123.6 512l200.8 0c33.6 0 61.4-25.9 63.8-59.4L413.7 96 432 96c8.8 0 16-7.2 16-16s-7.2-16-16-16l-16 0-32.1 0-47.1 0z"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
                
                <div>
                  <div class="flex items-center gap-2 mb-3">
                    <label class="block text-sm font-medium text-gray-700">Global external links</label>
                  </div>
                  
                  <button @click="addExternalLink" class="text-blue-600 text-sm font-medium hover:text-blue-800 mb-3">+ Add external link</button>
                  
                  <div class="space-y-2">
                    <div v-for="(link, index) in aiSettings.externalLinks" :key="index" class="flex items-center gap-2">
                      <select v-model="link.type" class="w-24 px-2 py-1 border border-gray-300 rounded text-sm">
                        <option value="Required">Required</option>
                        <option value="Optional">Optional</option>
                      </select>
                      <input v-model="link.url" type="text" placeholder="Link" class="flex-1 px-3 py-1 border border-gray-300 rounded text-sm">
                      <button @click="removeExternalLink(index)" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                          <path d="M177.7 32l92.5 0c5.5 0 10.6 2.8 13.6 7.5L299.1 64 148.9 64l15.3-24.5c2.9-4.7 8.1-7.5 13.6-7.5zM336.9 64L311 22.6C302.2 8.5 286.8 0 270.3 0L177.7 0C161.2 0 145.8 8.5 137 22.6L111.1 64 64.1 64 32 64 16 64C7.2 64 0 71.2 0 80s7.2 16 16 16l18.3 0L59.8 452.6C62.1 486.1 90 512 123.6 512l200.8 0c33.6 0 61.4-25.9 63.8-59.4L413.7 96 432 96c8.8 0 16-7.2 16-16s-7.2-16-16-16l-16 0-32.1 0-47.1 0z"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div v-if="activeNavItem === 'company_info'" class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 uppercase">Company Info</h3>
                
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-4">
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Company Name</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.name" type="text" placeholder="Enter company name" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Website</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.website" type="text" placeholder="Enter website URL" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Target URL</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.targetUrl" type="text" placeholder="Enter target URL" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">GBP URL</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.gbpUrl" type="text" placeholder="Enter gbp URL" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Address</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.address" type="text" placeholder="Enter business address" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Company Email</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.email" type="email" placeholder="Enter company email" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Company Phone</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.phone" type="tel" placeholder="Enter company phone" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Contact Name</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.contactName" type="text" placeholder="Enter contact name" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2 border-b border-gray-200">
                    <label class="text-sm font-medium text-gray-700">Contact Email</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.contactEmail" type="email" placeholder="Enter contact email" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                  
                  <div class="grid grid-cols-3 gap-4 items-center py-2">
                    <label class="text-sm font-medium text-gray-700">Contact Phone</label>
                    <div class="col-span-2">
                      <input v-model="aiSettings.companyInfo.contactPhone" type="tel" placeholder="Enter contact phone" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="flex justify-end gap-3 p-6 border-t border-gray-200">
        <button @click="closeModal" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors duration-200">
          Cancel
        </button>
        
        <button v-if="currentStep === 'choose_a_topic'" @click="createAndContinue" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-md flex items-center gap-2 transition-colors duration-200">
          <span>Create & Continue</span>
          <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 448 512">
            <path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/>
          </svg>
        </button>
        
        <div v-if="currentStep === 'ai_writing_settings'" class="flex gap-3">
          <button @click="goBackToStep1" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors duration-200">
            Back
          </button>
          <button @click="completeCreation" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-md transition-colors duration-200">
            Create Topical Map
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CreateTopicalMapModal',
  props: {
    show: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'create'],
  data() {
    return {
      currentStep: 'choose_a_topic',
      
      selectedFolder: 'All Articles',
      pillarPageUrl: '',
      targetKeyword: '',
      selectedLanguage: 'English (US)',
      clusters: 1,
      longTails: 1,
      titleCount: 1,
      
      showFolderDropdown: false,
      showLanguageDropdown: false,
      
      folderOptions: ['All Articles', 'SEO Content', 'Blog Posts', 'Marketing'],
      languageOptions: ['English (US)', 'English (UK)', 'Spanish', 'French', 'German'],
      
      aiSettings: {
        folderName: 'All Articles',
        domain: 'https://speedygarageservices.com/',
        websitePurpose: 'Garage Door Repair Services',
        niche: 'Garage Door Services',
        defaultAudience: 'Home Owners',
        searchIntent: ['Commercial'],
        businessIntent: 'Generate Traffic',
        companyBackground: 'Speedy Garage Door Services is a locally owned family operated business with over 25 years of expert and field-tested garage door and door opener repair experience in Chicopee, MA.\n\nYou will not find another company more dedicated to your repair needs. We pride ourselves in finding the best solution, at the lowest rate possible to get you back up and running in good working order.',
        language: 'English (US)',
        voice: 'Professional',
        pointOfView: 'Third person',
        actAsWho: 'Gabe',
        readingLevel: 'Professional',
        contentLength: 'Optimized',
        writingStyle: 'Natural',
        faqSection: 'Long FAQ',
        generateMetadata: true,
        disableFinalThought: true,
        includeTableOfContents: true,
        boldFocusTerms: true,
        termsToExclude: '',
        generateHeroImage: false,
        generateH2Images: false,
        aspectRatio: 'Article image (8:3)',
        imagePrompt: '',
        internalLinks: [
          { type: 'Required', url: '' },
          { type: 'Optional', url: '' }
        ],
        externalLinks: [
          { type: 'Required', url: '' },
          { type: 'Optional', url: '' }
        ],
        companyInfo: {
          name: 'Speedy Garage Services',
          website: 'https://speedygarageservices.com/',
          targetUrl: 'https://speedygarageservices.com/',
          gbpUrl: 'https://g.co/kgs/XZwTs3x',
          address: '50 Austin St, Chicopee, MA 01013, USA',
          email: 'mikebar909@gmail.com',
          phone: '+1 (866) 734-2249',
          contactName: 'Michael Barrasso',
          contactEmail: 'mikebar909@gmail.com',
          contactPhone: '+1 (866) 734-2249'
        }
      },
      
      voiceOptions: ['Professional', 'Casual', 'Friendly', 'Authoritative', 'Conversational'],
      pointOfViewOptions: ['First person', 'Second person', 'Third person'],
      readingLevelOptions: ['Elementary', 'Middle School', 'High School', 'College', 'Professional'],
      contentLengthOptions: ['Short', 'Medium', 'Long', 'Optimized'],
      faqSectionOptions: ['None', 'Short FAQ', 'Long FAQ'],
      searchIntentOptions: ['Commercial', 'Informational', 'Transactional', 'Navigational'],
      aspectRatioOptions: ['Article image (8:3)', 'Square (1:1)', 'Portrait (3:4)', 'Landscape (4:3)'],
      
      activeNavItem: 'general'
    }
  },
  computed: {
    totalArticleIdeas() {
      return this.clusters * this.longTails * this.titleCount;
    }
  },
  methods: {
    closeModal() {
      this.resetForm();
      this.$emit('close');
    },
    
    resetForm() {
      this.currentStep = 'choose_a_topic';
      this.selectedFolder = 'All Articles';
      this.pillarPageUrl = '';
      this.targetKeyword = '';
      this.selectedLanguage = 'English (US)';
      this.clusters = 1;
      this.longTails = 1;
      this.titleCount = 1;
      this.activeNavItem = 'general';
    },
    
    toggleFolderDropdown() {
      this.showFolderDropdown = !this.showFolderDropdown;
      this.showLanguageDropdown = false;
    },
    
    toggleLanguageDropdown() {
      this.showLanguageDropdown = !this.showLanguageDropdown;
      this.showFolderDropdown = false;
    },
    
    selectFolder(folder) {
      this.selectedFolder = folder;
      this.showFolderDropdown = false;
    },
    
    selectLanguage(language) {
      this.selectedLanguage = language;
      this.showLanguageDropdown = false;
    },
    
    incrementValue(field) {
      if (field === 'clusters' && this.clusters < 10) this.clusters++;
      if (field === 'longTails' && this.longTails < 10) this.longTails++;
      if (field === 'titleCount' && this.titleCount < 10) this.titleCount++;
    },
    
    decrementValue(field) {
      if (field === 'clusters' && this.clusters > 1) this.clusters--;
      if (field === 'longTails' && this.longTails > 1) this.longTails--;
      if (field === 'titleCount' && this.titleCount > 1) this.titleCount--;
    },
    
    createAndContinue() {
      if (!this.targetKeyword.trim()) {
        alert('Please enter a target keyword');
        return;
      }
      
      this.currentStep = 'ai_writing_settings';
    },
    
    setActiveNavItem(item) {
      this.activeNavItem = item;
    },
    
    goBackToStep1() {
      this.currentStep = 'choose_a_topic';
    },
    
    completeCreation() {
      // Validate required fields
      if (!this.targetKeyword || !this.targetKeyword.trim()) {
        alert('Please enter a target keyword');
        return;
      }
      
      const topicalMapData = {
        folder: this.selectedFolder,
        pillarPageUrl: this.pillarPageUrl,
        targetKeyword: this.targetKeyword.trim(),
        language: this.selectedLanguage,
        clusters: this.clusters,
        longTails: this.longTails,
        titleCount: this.titleCount,
        topicIdeas: this.totalArticleIdeas,
        aiSettings: this.aiSettings
      };
      
      console.log('Modal sending data:', topicalMapData);
      
      this.$emit('create', topicalMapData);
      this.closeModal();
    },
    
    addInternalLink() {
      this.aiSettings.internalLinks.push({ type: 'Optional', url: '' });
    },
    
    removeInternalLink(index) {
      this.aiSettings.internalLinks.splice(index, 1);
    },
    
    addExternalLink() {
      this.aiSettings.externalLinks.push({ type: 'Optional', url: '' });
    },
    
    removeExternalLink(index) {
      this.aiSettings.externalLinks.splice(index, 1);
    },
    
    handleClickOutside(event) {
      if (!event.target.closest('.relative')) {
        this.showFolderDropdown = false;
        this.showLanguageDropdown = false;
      }
    }
  },
  
  mounted() {
    document.addEventListener('click', this.handleClickOutside);
  },
  
  beforeUnmount() {
    document.removeEventListener('click', this.handleClickOutside);
  }
}
</script>

<style scoped>
.overflow-auto::-webkit-scrollbar {
  height: 8px;
  width: 8px;
}

.overflow-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
}

.overflow-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}

.overflow-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

.relative {
  position: relative;
}

.transition-colors {
  transition: color 0.2s ease-in-out, background-color 0.2s ease-in-out;
}
</style>