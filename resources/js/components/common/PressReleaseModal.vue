<!-- PressReleaseModal.vue -->
<template>
  <Modal
    :model-value="props.isVisible"
    @update:modelValue="val => emit('update:modelValue', val)"
    :title="'Press Release'"
    size="4xl"
    :closable="true"
    :closeOnBackdrop="true"
    :closeOnEscape="true"
    @close="closeModal"
  >
    <div class="tabs-header mb-4">
      <nav class="flex space-x-4" aria-label="Press release steps">
        <button v-for="(tab, index) in tabs" :key="index"
          :class="[
            'py-2 text-sm font-medium rounded-t-lg flex-1 text-left',
            currentTab === index
              ? 'text-black'
              : 'text-gray-400 hover:text-gray-700'
          ]"
          disabled
        >
          <span class="text-sm font-medium">Step {{ index + 1 }}</span>
          <br />
          <span class="text-sm font-medium d-inline-block">{{ tab.name }}</span>
        </button>
      </nav>
      <div class="w-full h-1 bg-gray-200">
        <div class="h-full bg-blue-400" :style="{ width: `${(currentTab + 1) * 33.33}%` }"></div>
      </div>
                  </div>
    <form @submit.prevent="handleSubmit" class="tab-content">
          <!-- Step 1: AI Write Content -->
      <div v-show="currentTab === 0" class="space-y-6">
        <div class="form-group-row">
          <div class="form-group-inner-left">
            <label class="form-label">Target Page URL</label>
              </div>
          <div class="form-group-inner-right">
                <input 
                  v-model="formData.targetUrl" 
                  type="url" 
                  required
              class="form-input"
                  placeholder="https://example.com"
                >
              </div>
              </div>
        <div class="form-group-row">
          <div class="form-group-inner-left">
            <label class="form-label">Target Keyword(s)</label>
          </div>
          <div class="form-group-inner-right">
                <input 
                  v-model="formData.targetKeywords" 
                  type="text" 
              class="form-input"
                  placeholder="Up to 3 keywords, divided by commas"
                >
              </div>
              </div>
        <div class="form-group-row">
          <div class="form-group-inner-left">
            <label class="form-label">AI Writing Instructions</label>
          </div>
          <div class="form-group-inner-right">
                <textarea 
                  v-model="formData.instructions" 
                  rows="4"
                  required
              class="form-textarea"
                  placeholder="Provide writing instructions and describe the subject of the written content. Your guidance ensures the content meets your needs."
                ></textarea>
              </div>
        </div>
        <!-- Knowledge Graph Section (EXACT UI as CreateProjectModal.vue) -->
        <div class="form-group-row">
          <div class="form-group-inner-left">
            <label class="form-label">Knowledge Graph</label>
                <div class="text-xs text-gray-500">4% Completed</div>
              </div>
          <div class="form-group-inner-right">
            <div class="knowledge-graph-container">
              <!-- Knowledge Graph Tabs -->
              <div class="knowledge-graph-tabs px-4">
                <div class="flex flex-1" v-for="(tab, index) in knowledgeTabs" :key="tab.id">
                    <button
                    @click="knowledgeActiveTab = tab.id"
                    :class="[
                      'py-2 text-sm font-medium focus:outline-none relative',
                      knowledgeActiveTab === tab.id 
                        ? 'text-blue-600' 
                        : 'text-gray-500 hover:text-gray-700'
                    ]"
                  >
                    {{ tab.name }}
                    <span v-if="knowledgeActiveTab === tab.id" class="absolute left-0 right-0 -bottom-1 h-1 bg-blue-500 rounded transition-all"></span>
                  </button>
                </div>
                      </div>
              <!-- border row -->
              <!-- Business Info Tab Content -->
              <div v-show="knowledgeActiveTab === 0" class="knowledge-tab-content">
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Business Language</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <CustomDropdown :triggerText="knowledgeData.businessLanguage || 'Business Language'">
                      <template #content="{ close }">
                        <div class="max-h-48 overflow-y-auto">
                          <div 
                            v-for="language in languages" 
                            :key="language.code"
                            @click="selectKnowledgeLanguage(language, close)"
                            class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                          >
                            <span class="text-md mr-3">{{ language.flag }}</span>
                            <span class="text-md font-medium text-gray-900">{{ language.name }}</span>
                      </div>
                      </div>
                      </template>
                    </CustomDropdown>
                      </div>
                      </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Business Name</label>
                      </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.businessName" type="text" class="form-input" placeholder="Business Name" />
                    </div>
                  </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Description</label>
                      </div>
                  <div class="knowledge-field-row-right">
                    <textarea v-model="knowledgeData.description" rows="3" class="form-textarea resize-none" placeholder="Description"></textarea>
                      </div>
                      </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">VAT ID</label>
                      </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.vatId" type="text" class="form-input" placeholder="VAT ID" />
                      </div>
                      </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">TAX ID</label>
                    </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.taxId" type="text" class="form-input" placeholder="TAX ID" />
                  </div>
                      </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Number of Employees</label>
                      </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.numberOfEmployees" type="text" class="form-input" placeholder="Number of Employees" />
                    </div>
                  </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">ISO 6523 Code</label>
                        </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.iso6523Code" type="text" class="form-input" placeholder="ISO 6523 Code" />
                      </div>
                    </div>
                        </div>
              <!-- Social Profiles Tab Content -->
              <div v-show="knowledgeActiveTab === 1" class="knowledge-tab-content">
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Website URL</label>
                      </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.websiteUrl" type="url" class="form-input" placeholder="https://example.com" />
                    </div>
                      </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Facebook</label>
                    </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.facebook" type="url" class="form-input" placeholder="https://facebook.com/yourpage" />
                  </div>
                </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Twitter</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.twitter" type="url" class="form-input" placeholder="https://twitter.com/youraccount" />
                  </div>
                </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">LinkedIn</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.linkedin" type="url" class="form-input" placeholder="https://linkedin.com/company/yourcompany" />
                  </div>
                </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Instagram</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.instagram" type="url" class="form-input" placeholder="https://instagram.com/youraccount" />
                  </div>
                </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">YouTube</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.youtube" type="url" class="form-input" placeholder="https://youtube.com/c/yourchannel" />
                  </div>
                </div>
              </div>
              <!-- Authorship Tab Content -->
              <div v-show="knowledgeActiveTab === 2" class="knowledge-tab-content">
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Authorship First Name</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.authorshipFirstName" type="text" class="form-input" placeholder="Authorship First Name" />
                  </div>
                </div>
                <div class="knowledge-field-row">
                  <div class="knowledge-field-row-left">
                    <label class="knowledge-field-label">Authorship Last Name</label>
                  </div>
                  <div class="knowledge-field-row-right">
                    <input v-model="knowledgeData.authorshipLastName" type="text" class="form-input" placeholder="Authorship Last Name" />
                  </div>
                </div>
              </div>
              <!-- Images & Videos Tab Content -->
              <div v-show="knowledgeActiveTab === 3" class="knowledge-tab-content overflow-y-auto">
                <!-- Logo Upload -->
                <div class="mb-6">
                  <label class="knowledge-field-label block mb-2">Logo</label>
                  <div class="flex flex-col items-start">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg w-64 h-40 flex items-center justify-center relative bg-gray-50 hover:bg-gray-100">
                      <input type="file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer" @change="handleLogoChange" />
                      <template v-if="!logoImage">
                        <div class="flex flex-col items-center">
                          <svg class="w-10 h-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                          </svg>
                          <span class="text-sm text-gray-500">Drop your logo here, or </span>
                          <span class="text-blue-600 underline cursor-pointer">click to browse</span>
                          <span class="text-xs text-gray-400 mt-1">Up to 2MB</span>
                        </div>
                      </template>
                      <template v-else>
                        <div class="relative w-full h-full group flex items-center justify-center">
                          <img :src="logoImage" alt="Logo" class="object-contain w-full h-full" />
                          <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-200 rounded-lg">
                            <button class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition" title="View" @click.stop="viewLogo">
                              <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                            <button class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition" title="Delete" @click.stop="removeLogo">
                              <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                          </div>
                        </div>
                      </template>
                    </div>
                  </div>
                </div>
                <!-- Photos Upload -->
                <div class="mb-6">
                  <label class="knowledge-field-label block mb-2">Photos <span class="text-xs text-gray-400">(maximum: 10)</span></label>
                  <div class="flex flex-wrap gap-4">
                    <div v-for="idx in 10" :key="idx" class="relative">
                      <div v-if="!photoImages[idx-1] && (idx === 1 || photoImages[idx-2])" class="border-2 border-dashed border-gray-300 rounded-lg w-40 h-32 flex items-center justify-center bg-gray-50 hover:bg-gray-100">
                        <input type="file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer" @change="e => handlePhotoChange(e, idx-1)" />
                        <div class="flex flex-col items-center">
                          <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                          </svg>
                          <span class="text-xs text-gray-500">Drop your image(s) here, or </span>
                          <span class="text-blue-600 underline cursor-pointer">click to browse</span>
                          <span class="text-xs text-gray-400 mt-1">Up to 2MB</span>
                        </div>
                      </div>
                      <div v-else-if="photoImages[idx-1]" class="relative w-40 h-32 group flex items-center justify-center">
                        <img :src="photoImages[idx-1]" alt="Photo" class="object-contain w-full h-full" />
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-200 rounded-lg">
                          <button class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition" title="View" @click.stop="viewPhoto(idx-1)">
                            <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                          </button>
                          <button class="bg-white bg-opacity-80 rounded-full p-2 hover:bg-opacity-100 transition" title="Delete" @click.stop="removePhoto(idx-1)">
                            <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- YouTube Video URLs -->
                <div class="mb-6">
                  <label class="knowledge-field-label block mb-2">YouTube Video URL(s)</label>
                  <div class="flex flex-col gap-2">
                    <div v-for="(url, idx) in youtubeUrls" :key="idx" class="flex items-center gap-2">
                      <input v-model="youtubeUrls[idx]" type="url" class="form-input" placeholder="Paste Video URL here..." />
                      <button @click="removeYoutubeField(idx)" class="text-gray-400 hover:text-red-500" title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                      </button>
                    </div>
                    <button @click="addYoutubeField" class="text-blue-600 w-20 text-sm mt-1 hover:underline">+Add field</button>
                  </div>
                </div>
                <!-- Image View Modal -->
                <div v-if="showImageModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70">
                  <div class="relative bg-white rounded-lg shadow-lg p-4 max-w-2xl w-full flex flex-col items-center">
                    <button class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 text-2xl" @click="showImageModal = false">&times;</button>
                    <img :src="imageModalUrl" alt="Full View" class="max-h-[70vh] w-auto rounded" />
                  </div>
                </div>
              </div>
            </div>
              </div>
            </div>
          </div>

          <!-- Step 2: Review AI Content -->
      <div v-show="currentTab === 1" class="space-y-6">
            <!-- Success Message Box -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
              <div class="flex items-start space-x-3">
                <!-- Success Icon -->
                <div class="flex-shrink-0">
                  <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                  </div>
                </div>
                <!-- Success Content -->
                <div class="flex-1">
                  <h3 class="text-lg font-semibold text-gray-900 mb-2">Content Successfully Generated</h3>
                  <p class="text-gray-600 mb-4">You can to review the AI generated content and modify it as necessary.</p>
                  <!-- View Content Button -->
                  <button 
                    type="button"
                    @click="showGeneratedContent = !showGeneratedContent"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    {{ showGeneratedContent ? 'Hide Content' : 'View Content' }}
                  </button>
                </div>
              </div>
            </div>
            <!-- Generated Content (Expandable) -->
            <div v-if="showGeneratedContent" class="bg-white border border-gray-200 rounded-lg p-6">
              <h4 class="text-lg font-semibold text-gray-900 mb-4">Generated Content</h4>
              <div class="bg-gray-50 rounded-md p-4 mb-4">
                <div class="prose max-w-none">
                  <h4 class="text-xl font-bold text-gray-900 mb-3">Sample Press Release Title</h4>
                  <p class="text-gray-700 mb-4">
                    This is where the AI-generated press release content would appear. The content would be based on 
                    the target page URL, keywords, and writing instructions provided in Step 1.
                  </p>
                  <p class="text-gray-700 mb-4">
                    The generated content would include relevant information about the business, incorporate the 
                    specified keywords naturally, and follow professional press release formatting standards.
                  </p>
                  <p class="text-gray-700">
                    Users can review and edit this content before proceeding to distribution channels.
                  </p>
                </div>
              </div>
              <!-- Edit Content -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Edit Content</label>
                <textarea 
                  v-model="generatedContent" 
                  rows="8"
                  class="w-full text-gray-600 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Review and edit the generated press release content here..."
                ></textarea>
              </div>
            </div>
            <!-- Acceptance Checkbox -->
            <div class="flex items-start space-x-3">
              <input 
                v-model="contentAccepted"
                type="checkbox" 
                id="content-acceptance"
                class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              >
              <label for="content-acceptance" class="text-sm text-gray-700 cursor-pointer">
                I reviewed & accept the content.
              </label>
            </div>
          </div>

          <!-- Step 3: Distribution Channels -->
      <div v-show="currentTab === 2" class="space-y-6">
            <div>
              <h3 class="text-lg font-medium text-gray-900 mb-6">Select Clouds Stack Sites to Publish:</h3>
              <!-- Cloud Stack Sites Grid -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <!-- Left Column -->
                <div class="space-y-4">
                  <!-- Cloudflare -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="cloudflare"
                      v-model="selectedChannels"
                      value="cloudflare"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-orange-500 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                      </div>
                      <label for="cloudflare" class="text-gray-700 cursor-pointer">cloudflare</label>
                    </div>
                  </div>
                  <!-- Vercel -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="vercel"
                      v-model="selectedChannels"
                      value="vercel"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-black rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2l10 18H2L12 2z"/>
                        </svg>
                      </div>
                      <label for="vercel" class="text-gray-700 cursor-pointer">vercel</label>
                    </div>
                  </div>
                  <!-- Scaleway -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="scaleway"
                      v-model="selectedChannels"
                      value="scaleway"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-purple-600 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M4 4h16v16H4V4z"/>
                        </svg>
                      </div>
                      <label for="scaleway" class="text-gray-700 cursor-pointer">scaleway</label>
                    </div>
                  </div>
                  <!-- AWS -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="aws"
                      v-model="selectedChannels"
                      value="aws"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-orange-400 rounded flex items-center justify-center text-xs font-bold text-white">
                        AWS
                      </div>
                      <label for="aws" class="text-gray-700 cursor-pointer">AWS</label>
                    </div>
                  </div>
                  <!-- Bunny -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="bunny"
                      v-model="selectedChannels"
                      value="bunny"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-orange-500 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                        </svg>
                      </div>
                      <label for="bunny" class="text-gray-700 cursor-pointer">bunny</label>
                    </div>
                  </div>
                  <!-- Contabo -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="contabo"
                      v-model="selectedChannels"
                      value="contabo"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-blue-500 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M3 17v2h6v-2H3zM3 5v2h10V5H3zm10 16v-2h8v-2h-8v-2h-2v6h2zM7 9v2H3v2h4v2h2V9H7zm14 4v-2H11v2h10zm-6-4h2V7h4V5h-4V3h-2v6z"/>
                        </svg>
                      </div>
                      <label for="contabo" class="text-gray-700 cursor-pointer">contabo</label>
                    </div>
                  </div>
                  <!-- Wasabi -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="wasabi"
                      v-model="selectedChannels"
                      value="wasabi"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                      </div>
                      <label for="wasabi" class="text-gray-700 cursor-pointer">wasabi</label>
                    </div>
                  </div>
                </div>
                <!-- Right Column -->
                <div class="space-y-4">
                  <!-- Azure -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="azure"
                      v-model="selectedChannels"
                      value="azure"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-blue-600 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M3 3h18l-9 18L3 3z"/>
                        </svg>
                      </div>
                      <label for="azure" class="text-gray-700 cursor-pointer">Azure</label>
                    </div>
                  </div>
                  <!-- GitHub -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="github"
                      v-model="selectedChannels"
                      value="github"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-gray-800 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                      </div>
                      <label for="github" class="text-gray-700 cursor-pointer">github</label>
                    </div>
                  </div>
                  <!-- Tencent -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="tencent"
                      v-model="selectedChannels"
                      value="tencent"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-blue-400 rounded flex items-center justify-center text-xs font-bold text-white">
                        TC
                      </div>
                      <label for="tencent" class="text-gray-700 cursor-pointer">tencent</label>
                    </div>
                  </div>
                  <!-- DigitalOcean -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="digitalocean"
                      v-model="selectedChannels"
                      value="digitalocean"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                      </div>
                      <label for="digitalocean" class="text-gray-700 cursor-pointer">digitalocean</label>
                    </div>
                  </div>
                  <!-- Upcloud -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="upcloud"
                      v-model="selectedChannels"
                      value="upcloud"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-purple-600 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M7 14l5-5 5 5z"/>
                        </svg>
                      </div>
                      <label for="upcloud" class="text-gray-700 cursor-pointer">upcloud</label>
                    </div>
                  </div>
                  <!-- Exoscale -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="exoscale"
                      v-model="selectedChannels"
                      value="exoscale"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-red-500 rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M7 14l5-5 5 5z"/>
                        </svg>
                      </div>
                      <label for="exoscale" class="text-gray-700 cursor-pointer">exoscale</label>
                    </div>
                  </div>
                  <!-- Backblaze -->
                  <div class="flex items-center space-x-3">
                    <input 
                      id="backblaze"
                      v-model="selectedChannels"
                      value="backblaze"
                      type="checkbox"
                      class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    >
                    <div class="flex items-center space-x-3">
                      <div class="w-6 h-6 bg-red-600 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                      </div>
                      <label for="backblaze" class="text-gray-700 cursor-pointer">Backblaze</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
    <!-- Modal Footer Actions -->
    <div class="modal-footer mt-6 flex justify-between">
      <div class="flex space-x-2 justify-end w-full mt-10">
        <Button buttonText="Cancel" :isLoading="false" loadingText="Cancelling..." size="sm" buttonClass="!w-full"
          @click="closeModal" variant="secondary" />
        <Button buttonText="Continue" show-icon="true" :isLoading="false" loadingText="Continuing..." size="sm"
          variant="primary" buttonClass="!w-full" v-if="currentTab < tabs.length - 1" @click="currentTab++" />
        <Button buttonText="Publish Press Release" show-icon="true" :isLoading="false" loadingText="Publishing..." size="sm"
          buttonClass="!w-full btn-success" v-else @click="handleSubmit" />
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed } from 'vue'
import CustomDropdown from '@/components/common/CustomDropdown.vue'
import Button from "@/components/common/Button.vue"
import Modal from '@/components/common/Modal.vue'

// Props
const props = defineProps({
  isVisible: {
    type: Boolean,
    default: false
  },
  distributionChannels: {
    type: Array,
    default: () => [
      { id: 'prweb', name: 'PRWeb', description: 'Premium press release distribution', reach: 50000, cost: 299 },
      { id: 'prnewswire', name: 'PR Newswire', description: 'Global news distribution network', reach: 100000, cost: 499 },
      { id: 'businesswire', name: 'Business Wire', description: 'Corporate news distribution', reach: 75000, cost: 399 },
      { id: 'einpresswire', name: 'EIN Presswire', description: 'Cost-effective distribution', reach: 25000, cost: 149 },
      { id: 'prlog', name: 'PRLog', description: 'Free press release distribution', reach: 10000, cost: 0 },
      { id: 'openpr', name: 'OpenPR', description: 'Open press release platform', reach: 15000, cost: 0 },
      { id: 'prfree', name: 'PRFree', description: 'Free PR distribution service', reach: 8000, cost: 0 },
      { id: 'prmac', name: 'PRMac', description: 'Mac and iOS focused PR', reach: 20000, cost: 99 },
      { id: 'reuters', name: 'Reuters', description: 'Global news agency', reach: 200000, cost: 799 }
    ]
  }
})

const tabs = [
  { name: 'AI Write Content' },
  { name: 'Review AI Content' },
  { name: 'Distribution Channels' }
]
const currentTab = ref(0)

// Emits
const emit = defineEmits(['close', 'submit', 'update:modelValue'])

// Reactive data
const activeStep = ref(1)
const activeTab = ref('business_section')
const generatedContent = ref('')
const selectedChannels = ref([])
const showGeneratedContent = ref(false)
const contentAccepted = ref(false)

// Form data
const formData = ref({
  targetUrl: '',
  targetKeywords: '',
  instructions: '',
  status: 'draft',
  businessData: {
    language: 'auto',
    name: '',
    phone: '',
    description: '',
    email: '',
    address: '',
    city: '',
    socialProfiles: {
      google: '',
      facebook: '',
      twitter: '',
      linkedin: '',
      instagram: '',
      youtube: ''
    },
    authorship: {
      firstName: '',
      lastName: ''
    }
  }
})

// Computed properties
const totalReach = computed(() => {
  return selectedChannels.value.reduce((total, channelId) => {
    const channel = props.distributionChannels.find(c => c.id === channelId)
    return total + (channel ? channel.reach : 0)
  }, 0)
})

const totalCost = computed(() => {
  return selectedChannels.value.reduce((total, channelId) => {
    const channel = props.distributionChannels.find(c => c.id === channelId)
    return total + (channel ? channel.cost : 0)
  }, 0)
})

// Methods
const nextStep = () => {
  if (activeStep.value < 3) {
    activeStep.value++
  }
}

const previousStep = () => {
  if (activeStep.value > 1) {
    activeStep.value--
  }
}

const addYouTubeField = () => {
  youtubeUrls.value.push('')
}

const closeModal = () => {
  resetForm()
  currentTab.value = 0
  emit('close')
  emit('update:modelValue', false)
}

const handleSubmit = () => {
  const submissionData = {
    ...formData.value,
    generatedContent: generatedContent.value,
    selectedChannels: selectedChannels.value,
    youtubeUrls: youtubeUrls.value.filter(url => url.trim() !== ''),
    totalReach: totalReach.value,
    totalCost: totalCost.value
  }
  
  emit('submit', submissionData)
  resetForm()
}

const resetForm = () => {
  activeStep.value = 1
  activeTab.value = 'business_section'
  youtubeUrls.value = ['']
  generatedContent.value = ''
  selectedChannels.value = []
  showGeneratedContent.value = false
  contentAccepted.value = false
  formData.value = {
    targetUrl: '',
    targetKeywords: '',
    instructions: '',
    status: 'draft',
    businessData: {
      language: 'auto',
      name: '',
      phone: '',
      description: '',
      email: '',
      address: '',
      city: '',
      socialProfiles: {
        google: '',
        facebook: '',
        twitter: '',
        linkedin: '',
        instagram: '',
        youtube: ''
      },
      authorship: {
        firstName: '',
        lastName: ''
      }
    }
  }
}

// Expose methods for parent component
defineExpose({
  resetForm
})

const knowledgeTabs = [
  { id: 0, name: 'Business Info' },
  { id: 1, name: 'Social Profiles' },
  { id: 2, name: 'Authorship' },
  { id: 3, name: 'Images & Videos' } // New tab
]
const knowledgeActiveTab = ref(0)
const languages = [
  { code: 'auto', name: 'Automatic Detection', flag: '🌐' },
  { code: 'en', name: 'English', flag: '🇺🇸' },
  { code: 'es', name: 'Spanish', flag: '🇪🇸' },
  { code: 'fr', name: 'French', flag: '🇫🇷' },
  { code: 'de', name: 'German', flag: '🇩🇪' }
]
const knowledgeData = ref({
  businessLanguage: '',
  businessName: '',
  description: '',
  vatId: '',
  taxId: '',
  numberOfEmployees: '',
  iso6523Code: '',
  websiteUrl: '',
  facebook: '',
  twitter: '',
  linkedin: '',
  instagram: '',
  youtube: '',
  authorshipFirstName: '',
  authorshipLastName: ''
})
function selectKnowledgeLanguage(language, close) {
  knowledgeData.value.businessLanguage = language.name
  close()
}

// Images & Videos state
const logoImage = ref(null)
const logoFile = ref(null)
const photoImages = ref(Array(10).fill(null))
const photoFiles = ref(Array(10).fill(null))
const showImageModal = ref(false)
const imageModalUrl = ref('')
const youtubeUrls = ref([])

function handleLogoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) return alert('Logo must be under 2MB')
  const reader = new FileReader()
  reader.onload = (event) => {
    logoImage.value = event.target.result
    logoFile.value = file
  }
  reader.readAsDataURL(file)
}
function removeLogo() {
  logoImage.value = null
  logoFile.value = null
}
function viewLogo() {
  imageModalUrl.value = logoImage.value
  showImageModal.value = true
}
function handlePhotoChange(e, idx) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) return alert('Photo must be under 2MB')
  const reader = new FileReader()
  reader.onload = (event) => {
    photoImages.value[idx] = event.target.result
    photoFiles.value[idx] = file
  }
  reader.readAsDataURL(file)
}
function removePhoto(idx) {
  photoImages.value[idx] = null
  photoFiles.value[idx] = null
}
function viewPhoto(idx) {
  imageModalUrl.value = photoImages.value[idx]
  showImageModal.value = true
}
function addYoutubeField() {
  youtubeUrls.value.push('')
}
function removeYoutubeField(idx) {
  youtubeUrls.value.splice(idx, 1)
}
</script>

<style scoped>
.form-group {
  @apply mb-4 w-full;
}

.form-group-row {
  @apply flex flex-row  gap-2;
}

.form-group-inner-left {
  @apply w-1/3;
}

.form-group-inner-right {
  @apply w-full;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}

.form-input,
.form-textarea,
.form-select {
  @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-600 focus:ring focus:ring-blue-600 focus:ring-opacity-50;
}

.btn {
  @apply px-4 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
  @apply bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500;
}

.btn-secondary {
  @apply bg-gray-200 text-gray-700 hover:bg-gray-300 focus:ring-gray-500;
}

.btn-success {
  @apply bg-green-600 text-white hover:bg-green-700 focus:ring-green-500;
}

.radio-group {
  @apply flex items-center w-full max-w-full gap-2 justify-between;
}

.radio-group input[type="radio"] {
  @apply form-radio;
}

.radio-group label {
  @apply ml-2;
}

.knowledge-group {
  @apply mb-4 w-full;
}

 .knowledge-graph-container {
   width: 100%;
   height: 352px;
   border-radius: 8px;
   border: 1px solid rgb(210, 210, 210);
   display: flex;
   flex-direction: column;
   gap: 16px;
   overflow-y: auto;
 }

 .knowledge-graph-tabs {
   display: flex;
   flex-direction: row;
   gap: 16px;
   margin-top: 10px;
   border-bottom: 2px solid #e6e5e5;
   position: relative;
 }
 .knowledge-graph-tabs button {
   background: none;
   border: none;
   outline: none;
   position: relative;
   padding-bottom: 8px;
 }
 .knowledge-graph-tabs button .active-underline {
   position: absolute;
   left: 0;
   right: 0;
   bottom: -2px;
   height: 3px;
   background: #3b82f6;
   border-radius: 2px;
   transition: all 0.3s;
 }
 .knowledge-tab-content {
   display: flex;
   flex-direction: column;
   gap: 16px;
   overflow-y: auto;
   flex: 1;
   padding: 16px;
 }

 .knowledge-field-row {
   display: flex;
   flex-direction: row;
   gap: 8px;
 }

 .knowledge-field-row-left {
   @apply w-1/3;
 }
 .knowledge-field-row-right {
   @apply w-full;
 }

 .knowledge-field-label {
   @apply text-xs font-medium text-gray-700;
 }

 .knowledge-field-input {
   width: 100%;
 }

 .knowledge-field-input input,
 .knowledge-field-input textarea {
   width: 100%;
   font-size: 14px;
   padding: 8px 12px;
   border: 1px solid #d1d5db;
   border-radius: 6px;
   outline: none;
   transition: border-color 0.2s;
 }

 .knowledge-field-input input:focus,
 .knowledge-field-input textarea:focus {
   border-color: #3b82f6;
   box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
 }

 .knowledge-field-input input::placeholder,
 .knowledge-field-input textarea::placeholder {
   color: #9ca3af;
 }
 
</style>