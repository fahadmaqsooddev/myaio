<template>
  <Modal
    :modelValue="isVisible"
    @update:modelValue="emitClose"
    :title="'Create Campaign'"
    size="2xl"
    :closable="true"
    :containerStyle="'p-0'"
  >
    <!-- Stepper Tabs Header -->
    <div class="tabs-header mb-4">
      <nav class="flex space-x-4" aria-label="Campaign steps">
        <button v-for="(step, index) in steps" :key="index"
          :class="[
            'py-2 text-sm font-medium rounded-t-lg flex-1 text-left',
            currentStep === index
              ? 'text-black'
              : 'text-gray-400 hover:text-gray-700'
          ]"
          disabled
        >
          <span class="text-sm font-medium">Step {{ index + 1 }}</span>
          <br />
          <span class="text-sm font-medium d-inline-block">{{ step }}</span>
        </button>
      </nav>
      <div class="w-full h-1 bg-gray-200">
        <div class="h-full bg-blue-400 transition-all duration-300" :style="{ width: `${((currentStep + 1) / steps.length) * 100}%` }"></div>
      </div>
    </div>

    <!-- Step Content -->
    <form @submit.prevent>
      <!-- Step 1: Integrations -->
      <div v-show="currentStep === 0">
        <div class="text-gray-700 text-sm mb-6">
          Based on the selected keywords and filters, you will get a list of opportunities that can be emailed individually or with a scheduled outreach task
        </div>
        
        <div class="flex justify-between gap-4">
            <!-- Name -->
            <div class="flex items-center gap-2 mb-4 flex-[1.5_1.5_0%]">
                <label class="block text-sm font-medium text-gray-800 min-w-[70px] self-center">Name</label>
                <div class="flex-1">
                <input v-model="form.name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm" required />
                </div>
            </div>
            <!-- Folder -->
            <div class="flex items-center gap-2 mb-4 flex-1">
                <label class="block text-sm font-medium text-gray-800 min-w-[70px] self-center">Folder</label>
                <div class="flex-1">
                <select v-model="form.folder" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option disabled value="">Select Project</option>
                    <option v-for="folder in folders" :key="folder" :value="folder">{{ folder }}</option>
                </select>
                </div>
            </div>
        </div>
        
        <!-- Type Section: label outside, box full width, row -->
        <div class="flex items-start gap-2 mb-4">
          <label class="block text-sm font-medium text-gray-800 pt-3 pr-2 min-w-[70px]">Type</label>
          <div class="flex-1">
            <div class="border border-gray-200 rounded-lg bg-white">
              <div class="px-4 pt-3 pb-2">
                <div class="flex items-center gap-6 mb-2">
                  <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="radio" value="keywords" v-model="form.type" class="accent-blue-600" />
                    <span class="text-sm font-medium text-gray-900">Keywords</span>
                  </label>
                  <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="radio" value="domains" v-model="form.type" class="accent-blue-600" />
                    <span class="text-sm font-medium text-gray-900">Domains</span>
                  </label>
                </div>
                <textarea
                  v-model="form.input"
                  :placeholder="form.type === 'keywords' ? 'Separate multiple keywords by commas' : 'Divide URLs by commas. E.g google.com, youtube.com, instagram.com'"
                  rows="2"
                  class="w-full resize-none px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 placeholder-gray-400 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed transition"
                  style="min-height:48px;"
                ></textarea>
              </div>
              <div v-if="form.type === 'keywords'" class="bg-[#f6f7fa] px-4 py-3 border-t border-gray-200 rounded-b-lg flex flex-col sm:flex-row sm:items-center gap-2">
                <span class="text-xs text-gray-500 flex-1 sm:flex-none">Looking for suggestions?</span>
                <div class="flex flex-1 gap-2 items-center">
                  <input
                    v-model="form.seed"
                    :disabled="form.type === 'domains'"
                    placeholder="Seed keyword..."
                    class="flex-1 px-2 py-1 border border-gray-200 rounded-md text-xs bg-white text-gray-700 placeholder-gray-400 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed focus:outline-none focus:ring-1 focus:ring-blue-100 focus:border-blue-400 transition"
                    style="min-width:120px; max-width:180px;"
                  />
                  <button
                    type="button"
                    :disabled="form.type === 'domains'"
                    class="px-3 py-1 text-xs font-medium rounded-md border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 hover:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100 disabled:bg-gray-100 disabled:text-gray-400 disabled:border-gray-200 disabled:cursor-not-allowed transition"
                    style="min-width:70px;"
                  >
                    Populate
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Max Pages (own row) -->
        <div class="flex items-start gap-2 mb-4">
          <label class="block text-sm font-medium text-gray-800 pt-3 pr-2 min-w-[70px]">Max Pages</label>
          <div class="flex-1">
            <input v-model.number="form.maxPages" type="number" min="1" class="w-32 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm" />
          </div>
        </div>
        <!-- Filters (own row) -->
        <div class="flex items-start gap-2 mb-4">
          <label class="block text-sm font-medium text-gray-800 pt-3 pr-2 min-w-[70px]">Filters</label>
          <div class="flex-1">
            <div class="flex flex-wrap gap-2">
              <div style="display:inline-block; position:relative;" ref="countryDropdownRef">
                <button type="button" @click="handleCountryDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-2 min-w-[140px]">
                  <img
                    v-if="selectedCountry"
                    :src="`https://flagcdn.com/w20/${selectedCountry.code.toLowerCase()}.png`"
                    :alt="selectedCountry.name"
                    class="inline-block mr-1 rounded-sm"
                    style="width:20px;height:14px;object-fit:cover;"
                  />
                  {{ selectedCountry ? selectedCountry.name : 'Select Country' }}
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showCountryDropdown"
                  class="fixed z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  :style="{ top: countryDropdownTop, left: countryDropdownLeft, minWidth: '180px', padding: '8px 0' }"
                  ref="countryDropdownMenuRef"
                >
                  <div v-for="country in countries" :key="country.code" class="flex items-center gap-2 px-4 py-2 cursor-pointer hover:bg-gray-100"
                    @click="selectCountry(country)">
                    <img
                      :src="`https://flagcdn.com/w20/${country.code.toLowerCase()}.png`"
                      :alt="country.name"
                      class="inline-block rounded-sm"
                      style="width:20px;height:14px;object-fit:cover;"
                    />
                    <span>{{ country.name }}</span>
              </div>
              </div>
              </div>
              <!-- Replace TLD select with custom dropdown -->
              <div style="display:inline-block; position:relative;">
                <button type="button" @click="handleTldDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-1 min-w-[110px]">
                  TLDs: <span class="ml-1">{{ allTlds ? 'All' : (selectedTlds.length ? selectedTlds.join(', ') : 'All') }}</span>
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showTldDropdown"
                  class="absolute z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  style="top:100%; left:0; min-width:180px; padding:12px 0;"
                >
                  <div class="flex flex-col gap-1 px-4">
                    <label class="flex items-center gap-2 py-1">
                      <input type="checkbox" v-model="allTlds" @change="toggleAllTlds" />
                      All TLDs
                    </label>
                    <label v-for="tld in tldOptions" :key="tld" class="flex items-center gap-2 py-1">
                      <input type="checkbox" v-model="selectedTlds" :value="tld" :disabled="allTlds" />
                      {{ tld }}
                    </label>
                    <button
                      class="mt-3 w-full px-3 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition"
                      @click="applyTldFilter"
                    >
                      Apply Filter
                    </button>
              </div>
              </div>
              </div>
              <div style="display:inline-block; position:relative;">
                <button type="button" @click="handleDomainRatingDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-1 min-w-[140px]">
                  Domain Rating: {{ domainRatingLabel }}
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showDomainRatingDropdown"
                  class="absolute z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  style="top:100%; left:0; min-width:220px; padding:16px 0;"
                >
                  <div class="flex flex-col gap-2 px-4">
                    <div class="font-medium mb-2">Custom range</div>
                    <div class="flex gap-2 mb-2">
                      <input
                        v-model="domainRatingFrom"
                        type="number"
                        min="0"
                        max="100"
                        placeholder="From"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                      <input
                        v-model="domainRatingTo"
                        type="number"
                        min="0"
                        max="100"
                        placeholder="To"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                    </div>
                    <button
                      class="w-full px-3 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                      @click="applyDomainRatingFilter"
                    >
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>
              <div style="display:inline-block; position:relative;">
                <button type="button" @click="handleTrafficDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-1 min-w-[120px]">
                  Traffic: {{ trafficLabel }}
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showTrafficDropdown"
                  class="absolute z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  style="top:100%; left:0; min-width:220px; padding:16px 0;"
                >
                  <div class="flex flex-col gap-2 px-4">
                    <div class="font-medium mb-2">Custom range</div>
                    <div class="flex gap-2 mb-2">
                      <input
                        v-model="trafficFrom"
                        type="number"
                        min="0"
                        placeholder="From"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                      <input
                        v-model="trafficTo"
                        type="number"
                        min="0"
                        placeholder="To"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                    </div>
                    <button
                      class="w-full px-3 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                      @click="applyTrafficFilter"
                    >
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>
              <div style="display:inline-block; position:relative;" ref="keywordCountDropdownRef">
                <button type="button" @click="handleKeywordCountDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-1 min-w-[140px]">
                  Keyword Count: {{ keywordCountLabel }}
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showKeywordCountDropdown"
                  class="keyword-count-dropdown-menu absolute z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  :style="`top:100%; left:${keywordCountDropdownLeft}; min-width:220px; padding:16px 0;`"
                >
                  <div class="flex flex-col gap-2 px-4">
                    <div class="font-medium mb-2">Custom range</div>
                    <div class="flex gap-2 mb-2">
                      <input
                        v-model="keywordCountFrom"
                        type="number"
                        min="0"
                        placeholder="From"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                      <input
                        v-model="keywordCountTo"
                        type="number"
                        min="0"
                        placeholder="To"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                    </div>
                    <button
                      class="w-full px-3 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                      @click="applyKeywordCountFilter"
                    >
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>
              <div style="display:inline-block; position:relative;" ref="refDomainsDropdownRef">
                <button type="button" @click="handleRefDomainsDropdownOpen" class="px-2 py-1 border border-gray-300 rounded text-xs bg-white flex items-center gap-1 min-w-[140px]">
                  Ref. Domains: {{ refDomainsLabel }}
                  <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div
                  v-if="showRefDomainsDropdown"
                  class="ref-domains-dropdown-menu absolute z-50 bg-white rounded-xl shadow-lg border border-gray-200 mt-2"
                  :style="`top:100%; left:${refDomainsDropdownLeft}; min-width:220px; padding:16px 0;`"
                >
                  <div class="flex flex-col gap-2 px-4">
                    <div class="font-medium mb-2">Custom range</div>
                    <div class="flex gap-2 mb-2">
                      <input
                        v-model="refDomainsFrom"
                        type="number"
                        min="0"
                        placeholder="From"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                      <input
                        v-model="refDomainsTo"
                        type="number"
                        min="0"
                        placeholder="To"
                        class="w-1/2 px-2 py-1 border border-gray-300 rounded text-sm"
                      />
                    </div>
                    <button
                      class="w-full px-3 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                      @click="applyRefDomainsFilter"
                    >
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Blacklist (own row) -->
        <div class="flex items-start gap-2 mb-6">
          <label class="block text-sm font-medium text-gray-800 pt-3 pr-2 min-w-[70px]">Blacklist</label>
          <div class="flex-1">
            <textarea v-model="form.blacklist" rows="2" placeholder="Divide URL's by commas. E.g google.com, youtube.com, instagram.com" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
          </div>
        </div>
      </div>
      
      <!-- Step 2: Email Present -->
      <div v-show="currentStep === 1">
        <div class="text-gray-700 text-sm mb-6">
          The sender and template (subject with body) will be used for the scheduled outreach task.
        </div>
        <!-- Sender -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-800 mb-1">Sender</label>
          <select v-model="form.sender" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
            <option disabled value="">Select Sender</option>
            <option v-for="sender in senders" :key="sender" :value="sender">{{ sender }}</option>
          </select>
        </div>
        
        <!-- Subject, Body, and Templates Dropdown: Only show if not noTemplate -->
        <div v-if="!form.noTemplate">
          <!-- Subject -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-800 mb-1">Subject</label>
            <input v-model="form.subject" type="text" placeholder="Email subject" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm" />
          </div>
          <!-- Body (Rich Text Editor) -->
          <div class="mb-2">
            <label class="block text-sm font-medium text-gray-800 mb-1">Body</label>
            <div class="border border-gray-300 rounded bg-white quill-container">
              <QuillEditor 
                v-model:content="form.body" 
                contentType="html" 
                class="quill-editor"
                :options="{
                  modules: {
                    toolbar: quillToolbarOptions
                  }
                }"
              />
            </div>
          </div>
          
          <!-- Templates link dropdown -->
          <div class="relative inline-block"
            ref="triggerRef"
            @mouseenter="openTemplateDropdown('main')"
            @mouseleave="handleDropdownLeave"
          >
            <button type="button" class="text-blue-600 text-sm hover:underline flex items-center gap-1" @click="openTemplateDropdown('main')">
              View existing templates
              <span class="text-xs ml-1 transform transition-transform" :class="{ 'rotate-180': dropdownOpen && templateDropdownFor === 'main' }">▼</span>
            </button>
          </div>
          <Teleport to="body">
            <div
              v-if="dropdownOpen && templateDropdownFor === 'main'"
              ref="dropdownMenuRef"
              class="fixed bg-white border border-gray-200 rounded-lg shadow-lg z-[9999] max-h-80 overflow-y-auto"
              :style="{
                top: dropdownMenuPosition.top + 'px',
                left: dropdownMenuPosition.left + 'px',
                minWidth: dropdownMenuPosition.width + 'px',
                width: '320px'
              }"
              @mouseenter="handleDropdownEnter"
              @mouseleave="handleDropdownLeave"
            >
              <div
                v-for="template in templates"
                :key="template.id"
                class="flex px-4 py-3 cursor-pointer hover:bg-gray-50 border-b last:border-b-0 border-gray-100"
                @mouseenter="showPreview(template, $event)"
                @mouseleave="hidePreview"
                @click="useTemplateForSection(template)"
              >
                <span class="text-gray-700 text-sm font-medium">
                  <span class="text-blue-500 font-bold">#</span>{{ template.name }}
                </span>
                <span class="text-gray-400 text-lg mx-2 mt-1">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                  </svg>
                </span>
              </div>
            </div>
          </Teleport>
        </div>
        
        
      <!-- Preview Panel Teleport -->
      <Teleport to="body">
      <!-- Invisible bridge area to connect dropdown and preview -->
      <div
          v-if="hoveredTemplate && showPreviewPanel && arrowDirection === 'left'"
          class="fixed z-[9998]"
          :style="{
          top: previewPosition.top + 'px',
          left: (previewPosition.left - 15) + 'px',
          width: '15px',
          height: '400px'
          }"
          @mouseenter="handlePreviewEnter"
          @mouseleave="handlePreviewLeave"
      ></div>
      
      <div
          v-if="hoveredTemplate && showPreviewPanel && arrowDirection === 'right'"
          class="fixed z-[9998]"
          :style="{
          top: previewPosition.top + 'px',
          left: (previewPosition.left + 400) + 'px',
          width: '15px',
          height: '400px'
          }"
          @mouseenter="handlePreviewEnter"
          @mouseleave="handlePreviewLeave"
      ></div>

      <!-- Preview Panel with Arrow -->
      <div
          v-if="hoveredTemplate && showPreviewPanel"
          ref="previewPanelRef"
          class="fixed bg-white rounded-lg shadow-xl border border-gray-200 z-[9999] template-preview"
          :style="{
          top: previewPosition.top + 'px',
          left: previewPosition.left + 'px',
          minWidth: '350px',
          width: '400px',
          maxHeight: '350px'
          }"
          @mouseenter="handlePreviewEnter"
          @mouseleave="handlePreviewLeave"
      >
          
          <div class="p-6">
          <div class="font-bold text-gray-900 mb-3 text-lg">#{{ hoveredTemplate.name }}</div>
          <div class="text-gray-700 whitespace-pre-line mb-6 leading-relaxed overflow-y-auto max-h-48" style="font-size: 15px;">
              {{ hoveredTemplate.body }}
          </div>
          <button
              class="w-full px-4 py-2 bg-blue-600 text-white rounded-md font-semibold hover:bg-blue-700 transition-colors"
              @click="useTemplateForSection(hoveredTemplate)"
          >
              Use this template
          </button>
          </div>
      </div>
      <!-- Remove the arrow from inside the preview panel -->
      <div
          v-if="hoveredTemplate && showPreviewPanel && arrowDirection === 'left'"
          class="fixed z-[10000] pointer-events-none"
          :style="{
            top: (previewPosition.top + arrowPosition) + 'px',
            left: (previewPosition.left - 12) + 'px',
            width: '12px',
            height: '24px'
          }"
        >
          <svg width="12" height="24" viewBox="0 0 12 24" fill="none">
            <polygon points="12,0 0,12 12,24" fill="#fff" stroke="#e5e7eb" />
          </svg>
        </div>
        <div
          v-if="hoveredTemplate && showPreviewPanel && arrowDirection === 'right'"
          class="fixed z-[10000] pointer-events-none"
          :style="{
            top: (previewPosition.top + arrowPosition) + 'px',
            left: (previewPosition.left + 400) + 'px',
            width: '12px',
            height: '24px'
          }"
        >
          <svg width="12" height="24" viewBox="0 0 12 24" fill="none">
            <polygon points="0,0 12,12 0,24" fill="#fff" stroke="#e5e7eb" />
          </svg>
        </div>
      </Teleport>
        
        <!-- Checkbox: Always visible -->
        <div class="flex items-center justify-end mt-4">
          <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer select-none relative" :style="!form.noTemplate ? 'top: -44px;' : 'top:-14px;'">
            <input type="checkbox" v-model="form.noTemplate" class="accent-blue-600" />
            Don't use a template
          </label>
        </div>
      </div>
      
      
      <!-- Step 3: Follow-Up Emails -->
      <div v-show="currentStep === 2">
        <div class="flex gap-3">
          <!-- Option 1: Don't send Follow-Up Emails -->
          <div 
            @click="followUpOption = 'none'"
            :class="[
              'flex items-center p-1 rounded-lg border cursor-pointer transition-all duration-200',
              followUpOption === 'none' 
                ? 'bg-blue-50 border-blue-200' 
                : 'bg-gray-50 border-gray-200 hover:bg-gray-100'
            ]"
          >
            <div class="flex items-center justify-center w-6 h-6">
              <font-awesome-icon 
                :icon="['fas', 'dot-circle']"
                :class="[
                  'text-lg',
                  followUpOption === 'none' ? 'text-blue-600' : 'text-gray-400'
                ]"
              />
            </div>
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 mr-4">
              <font-awesome-icon :icon="['fas', 'pause']" class="text-blue-600 text-sm" />
            </div>
            <div class="flex-1">
              <div class="font-semibold text-gray-900 mb-1">Don't send Follow-Up Emails</div>
              <div class="text-gray-500 text-sm">Opt-out of follow-up communications.</div>
            </div>
          </div>

          <!-- Option 2: Send up to 3 Follow-Up Emails -->
          <div 
            @click="followUpOption = 'send'"
            :class="[
              'flex items-center p-1 rounded-lg border cursor-pointer transition-all duration-200',
              followUpOption === 'send' 
                ? 'bg-blue-50 border-blue-200' 
                : 'bg-gray-50 border-gray-200 hover:bg-gray-100'
            ]"
          >
            <div class="flex items-center justify-center w-6 h-6">
              <font-awesome-icon 
                :icon="['fas', 'dot-circle']"
                :class="[
                  'text-lg',
                  followUpOption === 'send' ? 'text-blue-600' : 'text-gray-400'
                ]"
              />
            </div>
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 mr-4">
              <font-awesome-icon :icon="['fas', 'paper-plane']" class="text-gray-600 text-sm" />
            </div>
            <div class="flex-1">
              <div class="font-semibold text-gray-900 mb-1">Send up to 3 Follow-Up Emails</div>
              <div class="text-gray-500 text-sm">Ensure no conversation is lost.</div>
            </div>
          </div>
        </div>
      </div>
      <!-- Dynamic Follow-Up Email Sections -->
      <div class="mt-4" v-if="followUpOption === 'send'">
        <div
          v-for="(followUp, idx) in followUps"
          :key="idx"
          class="mb-8 p-6 bg-white rounded-lg shadow border border-gray-200 relative"
        >
          <div class="font-semibold text-lg mb-4">
            Follow-Up Email #{{ idx + 1 }}
          </div>
          <div class="flex items-center gap-3 mb-3">
            <label class="text-sm font-medium text-gray-700">Condition</label>
            <span v-if="idx === 0">Didn't receive a reply in</span>
            <span v-else>Since Follow-Up Email {{ idx }}, didn't receive a reply in</span>
            <input v-model="followUp.days" type="number" min="1" class="w-16 border rounded px-2 py-1 text-sm" /> days
          </div>
          <input v-model="followUp.name" placeholder="Name" class="w-full mb-2 border rounded px-3 py-2 text-sm" />
          <input v-model="followUp.subject" placeholder="Email subject" class="w-full mb-2 border rounded px-3 py-2 text-sm" />
          <div class="mb-2">
            <QuillEditor v-model:content="followUp.body" contentType="html" class="quill-editor" :options="{ modules: { toolbar: quillToolbarOptions } }" />
          </div>
          <div class="relative inline-block"
            :ref="`followUpTriggerRef${idx}`"
            @mouseenter="openTemplateDropdown(idx)"
            @mouseleave="handleDropdownLeave"
          >
            <button type="button" class="text-blue-600 text-sm hover:underline flex items-center gap-1" @click="openTemplateDropdown(idx)">
              View existing templates
              <span class="text-xs ml-1 transform transition-transform" :class="{ 'rotate-180': dropdownOpen && templateDropdownFor === idx }">▼</span>
            </button>
          </div>
          <!-- Delete button for #2 and #3 -->
          <button
            v-if="idx > 0"
            @click="deleteFollowUp(idx)"
            class="absolute top-4 right-4 text-gray-400 hover:text-red-500"
            title="Delete"
            type="button"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Delete
          </button>
          <!-- Add button at the bottom of the last section -->
          <div v-if="idx === followUps.length - 1 && followUps.length < maxFollowUps" class="flex justify-end mt-4">
            <button
              @click="addFollowUp"
              type="button"
              class="relative top[-28px] text-blue-700 font-semibold rounded hover:bg-blue-200 transition"
            >
              + Add Follow-Up Email #{{ followUps.length + 1 }}
            </button>
          </div>
        </div>
      </div>

      <!-- Fixed Teleport Template Dropdown for Follow-Up Sections -->
      <Teleport to="body">
        <div
          v-if="dropdownOpen && typeof templateDropdownFor === 'number'"
          ref="followUpDropdownMenuRef"
          class="fixed bg-white border border-gray-200 rounded-lg shadow-lg z-[9999] max-h-80 overflow-y-auto"
          :style="{
            top: followUpDropdownPosition.top + 'px',
            left: followUpDropdownPosition.left + 'px',
            width: '320px'
          }"
          @mouseenter="handleDropdownEnter"
          @mouseleave="handleDropdownLeave"
        >
          <div
            v-for="template in templates"
            :key="template.id"
            class="flex px-4 py-3 cursor-pointer hover:bg-gray-50 border-b last:border-b-0 border-gray-100"
            @mouseenter="showPreview(template, $event)"
            @mouseleave="hidePreview"
            @click="useTemplateForSection(template)"
          >
            <span class="text-gray-700 text-sm font-medium">
              <span class="text-blue-500 font-bold">#</span>{{ template.name }}
            </span>
            <span class="text-gray-400 text-lg mx-2 mt-1">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
              </svg>
            </span>
          </div>
        </div>
      </Teleport>
    </form>

    <!-- Modal Footer Actions -->
    <div class="modal-footer mt-6 flex justify-between">
      <div class="flex space-x-2 justify-end w-full mt-4">
        <button type="button" @click="emitClose" class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition-colors">Cancel</button>
        <button v-if="currentStep < steps.length - 1" @click="nextStep" class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition-colors">Continue</button>
        <button v-else @click="finish" class="px-6 py-2 text-sm font-medium text-white bg-green-600 rounded hover:bg-green-700 transition-colors">Finish</button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount, nextTick, computed } from 'vue';
import Modal from './Modal.vue';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const props = defineProps({
isVisible: Boolean
});
const emit = defineEmits(['close', 'submit']);

const steps = ['Integrations', 'Email Present', 'Follow-Up Emails'];
const currentStep = ref(0);

const quillToolbarOptions = [
['bold', 'italic', 'underline'],
[{ 'list': 'ordered' }, { 'list': 'bullet' }],
['link', 'image']
];

const folders = ['General', 'Health', 'Finance', 'Technology'];
const countries = [
{ code: 'US', name: 'United States', flag: '🇺🇸' },
{ code: 'GB', name: 'United Kingdom', flag: '🇬🇧' },
{ code: 'CA', name: 'Canada', flag: '🇨🇦' },
{ code: 'AU', name: 'Australia', flag: '🇦🇺' },
];
const tlds = ['.com', '.net', '.org', '.io', '.co'];
const domainRatings = ['0-10', '11-30', '31-50', '51-70', '71-100'];
const traffics = ['0-1k', '1k-10k', '10k-100k', '100k+'];
const keywordCounts = ['1-10', '11-100', '101-1k', '1k+'];
const refDomains = ['1-10', '11-100', '101-1k', '1k+'];

// Dropdown and preview states
const dropdownOpen = ref(false);
const hoveredTemplate = ref(null);
const showPreviewPanel = ref(false);
const previewPosition = ref({ top: 0, left: 0 });
const arrowPosition = ref(20);
const arrowDirection = ref('left'); // 'left' or 'right'
const followUpOption = ref('none');

let dropdownTimeout = null;
let previewTimeout = null;
// --- Outside click handling for all dropdowns ---
let outsideClickListener = null;
function addOutsideClickListener(menuRef, triggerRef, closeFn) {
removeOutsideClickListener();
outsideClickListener = (e) => {
  const menu = menuRef.value;
  const trigger = triggerRef.value;
  if (
    menu && !menu.contains(e.target) &&
    trigger && !trigger.contains(e.target)
  ) {
    closeFn();
    removeOutsideClickListener();
  }
};
document.addEventListener('mousedown', outsideClickListener);
}
function removeOutsideClickListener() {
if (outsideClickListener) {
  document.removeEventListener('mousedown', outsideClickListener);
  outsideClickListener = null;
}
}

// Refs for outside click detection
const dropdownMenuRef = ref(null);
const previewPanelRef = ref(null);
const triggerRef = ref(null);
const followUpDropdownMenuRef = ref(null);

const dropdownMenuPosition = ref({ top: 0, left: 0, width: 0 });
const followUpDropdownPosition = ref({ top: 0, left: 0 });

function updateDropdownMenuPosition() {
nextTick(() => {
  const triggerEl = triggerRef.value;
  const dropdownEl = dropdownMenuRef.value;
  if (triggerEl && dropdownEl) {
    const triggerRect = triggerEl.getBoundingClientRect();
    const dropdownHeight = dropdownEl.offsetHeight;
    const dropdownWidth = dropdownEl.offsetWidth;
    const viewportHeight = window.innerHeight;
    const viewportWidth = window.innerWidth;
    const margin = 8;

    // Default: open below
    let top = triggerRect.bottom + window.scrollY;
    let left = triggerRect.left + window.scrollX;

    // If not enough space below, open above
    if (top + dropdownHeight > viewportHeight + window.scrollY && triggerRect.top - dropdownHeight > margin) {
      top = triggerRect.top + window.scrollY - dropdownHeight;
    }

    // Prevent overflow right
    if (left + dropdownWidth > viewportWidth + window.scrollX - margin) {
      left = viewportWidth + window.scrollX - dropdownWidth - margin;
    }
    // Prevent overflow left
    if (left < margin + window.scrollX) {
      left = margin + window.scrollX;
    }

    dropdownMenuPosition.value = {
      top,
      left,
      width: triggerRect.width
    };
  }
});
}

function updateFollowUpDropdownPosition(triggerIdx) {
nextTick(() => {
  // Get the trigger element by index
  const triggerEl = document.querySelector(`[data-followup-trigger="${triggerIdx}"]`) || 
                   (typeof templateDropdownFor.value === 'number' && 
                    document.querySelectorAll('.relative.inline-block')[templateDropdownFor.value + 1]);
  
  const dropdownEl = followUpDropdownMenuRef.value;
  
  if (triggerEl && dropdownEl) {
    const triggerRect = triggerEl.getBoundingClientRect();
    const dropdownHeight = dropdownEl.offsetHeight || 320; // fallback height
    const dropdownWidth = 320;
    const viewportHeight = window.innerHeight;
    const viewportWidth = window.innerWidth;
    const margin = 8;

    // Default: open below
    let top = triggerRect.bottom + window.scrollY;
    let left = triggerRect.left + window.scrollX;

    // If not enough space below, open above
    if (top + dropdownHeight > viewportHeight + window.scrollY && triggerRect.top - dropdownHeight > margin) {
      top = triggerRect.top + window.scrollY - dropdownHeight;
    }

    // Prevent overflow right
    if (left + dropdownWidth > viewportWidth + window.scrollX - margin) {
      left = viewportWidth + window.scrollX - dropdownWidth - margin;
    }
    // Prevent overflow left
    if (left < margin + window.scrollX) {
      left = margin + window.scrollX;
    }

    followUpDropdownPosition.value = { top, left };
  }
});
}

function openDropdown() {
if (dropdownTimeout) clearTimeout(dropdownTimeout);
dropdownOpen.value = true;

if (templateDropdownFor.value === 'main') {
  updateDropdownMenuPosition();
} else if (typeof templateDropdownFor.value === 'number') {
  updateFollowUpDropdownPosition(templateDropdownFor.value);
}

nextTick(() => {
  if (!outsideClickListener) {
    document.addEventListener('mousedown', handleOutsideClick);
    window.addEventListener('resize', () => {
      if (templateDropdownFor.value === 'main') {
        updateDropdownMenuPosition();
      } else if (typeof templateDropdownFor.value === 'number') {
        updateFollowUpDropdownPosition(templateDropdownFor.value);
      }
    });
    window.addEventListener('scroll', () => {
      if (templateDropdownFor.value === 'main') {
        updateDropdownMenuPosition();
      } else if (typeof templateDropdownFor.value === 'number') {
        updateFollowUpDropdownPosition(templateDropdownFor.value);
      }
    }, true);
    outsideClickListener = true;
  }
});
}

function closeDropdown() {
dropdownOpen.value = false;
hoveredTemplate.value = null;
showPreviewPanel.value = false;
if (outsideClickListener) {
  document.removeEventListener('mousedown', handleOutsideClick);
  window.removeEventListener('resize', updateDropdownMenuPosition);
  window.removeEventListener('scroll', updateDropdownMenuPosition, true);
  outsideClickListener = null;
}
}

function handleDropdownEnter() {
if (dropdownTimeout) clearTimeout(dropdownTimeout);
openDropdown();
}

function handleDropdownLeave() {
dropdownTimeout = setTimeout(() => {
  if (!showPreviewPanel.value) {
    closeDropdown();
  }
}, 100);
}

function handlePreviewEnter() {
if (previewTimeout) clearTimeout(previewTimeout);
showPreviewPanel.value = true;
}

function handlePreviewLeave() {
previewTimeout = setTimeout(() => {
  showPreviewPanel.value = false;
  hoveredTemplate.value = null;
  // If mouse is not over dropdown, close dropdown too
  if (!dropdownOpen.value) closeDropdown();
}, 100);
}

function showPreview(template, event) {
hoveredTemplate.value = template;
const rect = event.currentTarget.getBoundingClientRect();
const dropdownRect = event.currentTarget.closest('[class*="fixed"]').getBoundingClientRect();
const panelWidth = 400;
const panelHeight = 350;
const gap = 8;
let top = dropdownRect.top;
let left = dropdownRect.right + gap;
// Determine arrow direction and adjust position accordingly
if (left + panelWidth > window.innerWidth) {
    left = dropdownRect.left - panelWidth - gap;
    arrowDirection.value = 'right';
} else {
    arrowDirection.value = 'left';
}
// Adjust if overflowing bottom
if (top + panelHeight > window.innerHeight) {
    top = Math.max(8, window.innerHeight - panelHeight - 8);
}
// --- Enhanced logic for viewport safety ---
nextTick(() => {
  const previewEl = previewPanelRef.value;
  if (previewEl) {
    const previewHeight = previewEl.offsetHeight;
    const previewWidth = previewEl.offsetWidth;
    const viewportHeight = window.innerHeight;
    const viewportWidth = window.innerWidth;
    const margin = 8;
    // Default: open to the right of dropdown
    // If not enough space below, open above the dropdown item
    if (top + previewHeight > viewportHeight - margin && dropdownRect.bottom - previewHeight > margin) {
      top = dropdownRect.bottom - previewHeight;
    }
    // Prevent overflow bottom
    if (top + previewHeight > viewportHeight - margin) {
      top = viewportHeight - previewHeight - margin;
    }
    // Prevent overflow top
    if (top < margin) {
      top = margin;
    }
    // Prevent overflow right
    if (left + previewWidth > viewportWidth - margin) {
      left = viewportWidth - previewWidth - margin;
    }
    // Prevent overflow left
    if (left < margin) {
      left = margin;
    }
previewPosition.value = { top, left };
  } else {
    previewPosition.value = { top, left };
  }
});
// Calculate arrow position relative to the hovered item
const itemRelativeTop = rect.top - top;
const itemCenter = itemRelativeTop + (rect.height / 2);
arrowPosition.value = Math.max(15, Math.min(itemCenter - 6, panelHeight - 25));
showPreviewPanel.value = true;
}

function hidePreview() {
// Don't hide immediately - let the preview mouseenter handle it
}

function useTemplate(template) {
form.value.subject = template.subject;
form.value.body = template.body;
closeDropdown();
}

function handleOutsideClick(e) {
// If click is outside dropdown, preview, and trigger, close all
const dropdownEl = dropdownMenuRef.value || followUpDropdownMenuRef.value;
const previewEl = previewPanelRef.value;
const triggerEl = triggerRef.value;

if (
  dropdownEl && !dropdownEl.contains(e.target) &&
  previewEl && !previewEl.contains(e.target) &&
  triggerEl && !triggerEl.contains(e.target)
) {
  closeDropdown();
}
}

onBeforeUnmount(() => {
removeOutsideClickListener();
if (dropdownTimeout) clearTimeout(dropdownTimeout);
if (previewTimeout) clearTimeout(previewTimeout);
});

const templates = [
{
  id: 1,
  name: 'Product review',
  subject: 'Your Product Review Request',
  body: 'Hi {{ cnt_first_name }},\n\nWe would love for you to review our product in the {{ cnt_niche }} space.\n\nRegards,\n{{ self_signature }}'
},
{
  id: 2,
  name: 'Affiliate Partnership',
  subject: 'Affiliate Partnership Opportunity',
  body: `Interested in affiliate partnership? Let's discuss.

Hello {{ cnt_first_name|default:"there" }}, I came across your website and noticed that you have a strong following in the {{ cnt_niche }} Industry. 

We would like you to promote one of our top selling products which will be a good fit for your audience. We will give you access to our exclusive deals and promotions. We offer a good commission rate and cookie duration. 

We would like to discuss this further with you. Looking forward to hear back from you. 

Regards,
{{ self_signature }}`
},
{
  id: 3,
  name: 'Link Removal',
  subject: 'Request to Remove a Link',
  body: 'Hi {{ cnt_first_name }},\n\nCould you please remove the link to our website from your page?\n\nRegards,\n{{ self_signature }}'
},
{
  id: 4,
  name: 'Broken Link Building',
  subject: 'Broken Link Opportunity',
  body: 'Hi {{ cnt_first_name }},\n\nI found a broken link on your site related to {{ cnt_topic }}. I have a similar resource if you\'d like to replace it.\n\nRegards,\n{{ self_signature }}'
},
{
  id: 5,
  name: 'Resource Page Link Building',
  subject: 'Resource Page Link Building',
  body: `This resource page can help your readers!

Hey {{ cnt_first_name|default:"there" }}, I was digging around for information on {{ cnt_topic }} today and came across your resource page: {{ cnt_resource_page }}

This is a fantastic list of resources. If you're interested, I actually just wrote a guide on {{ cnt_topic }}: {{ self_resource_page }} It might make a great addition to your page. Either way, keep up the great work! 

Thanks for your time.

Regards,
{{ self_signature }}`
},
{
  id: 6,
  name: 'Podcast Opportunity Guest Invite',
  subject: 'Podcast Guest Invitation',
  body: 'Hi {{ cnt_first_name }},\n\nWe\'d love to invite you as a guest on our podcast to discuss {{ cnt_topic }}. Let us know if you\'re interested!\n\nRegards,\n{{ self_signature }}'
},
{
  id: 7,
  name: 'Podcasting Opportunities Self Invite',
  subject: 'Podcasting Opportunities',
  body: 'Hi {{ cnt_first_name }},\n\nI noticed your podcast on {{ cnt_topic }}. I\'d love to be a guest and share my insights. Let me know if you\'re interested!\n\nRegards,\n{{ self_signature }}'
}
];

const form = ref({
name: '',
folder: '',
type: 'keywords',
input: '',
seed: '',
maxPages: 1,
country: 'US',
tld: '',
domainRating: '',
traffic: '',
keywordCount: '',
refDomains: '',
blacklist: '',
sender: '',
subject: '',
body: '',
noTemplate: false
});

const senders = ['Sender 1', 'Sender 2', 'Sender 3'];

const emitClose = () => {
  currentStep.value = 0;
  followUpOption.value = 'none'; // reset radio selection
  followUps.value = [];          // reset follow-up sections
  emit('close');
}

const nextStep = () => {
if (currentStep.value < steps.length - 1) {
  currentStep.value++;
}
};

const finish = () => {
emit('submit', form.value);
emitClose();
};

// TLD Dropdown State
const showTldDropdown = ref(false);
const allTlds = ref(false);
const tldOptions = ['.com', '.net', '.org', '.edu', '.gov', '.us'];
const selectedTlds = ref([]);

function toggleAllTlds() {
if (allTlds.value) {
  selectedTlds.value = [...tldOptions];
} else {
  selectedTlds.value = [];
}
}
function applyTldFilter() {
form.value.tld = allTlds.value ? '' : selectedTlds.value.join(',');
showTldDropdown.value = false;
}
function handleTldDropdownOpen() {
if (!showTldDropdown.value) closeAllDropdowns('tld');
showTldDropdown.value = !showTldDropdown.value;
if (showTldDropdown.value) {
  nextTick(() => {
    addOutsideClickListener(document.getElementById('tldDropdownMenu'), tldTriggerRef, () => showTldDropdown.value = false);
  });
} else {
  removeOutsideClickListener();
}
}

// Domain Rating Dropdown State
const showDomainRatingDropdown = ref(false);
const domainRatingFrom = ref('');
const domainRatingTo = ref('');
const domainRatingLabel = computed(() => {
if (domainRatingFrom.value && domainRatingTo.value) {
  return `${domainRatingFrom.value}-${domainRatingTo.value}`;
}
return 'Any';
});
function handleDomainRatingDropdownOpen() {
if (!showDomainRatingDropdown.value) closeAllDropdowns('domainRating');
showDomainRatingDropdown.value = !showDomainRatingDropdown.value;
if (showDomainRatingDropdown.value) {
  positionDropdownFixed(domainRatingDropdownRef, domainRatingDropdownMenuRef, domainRatingDropdownTop, domainRatingDropdownLeft);
  nextTick(() => {
    addOutsideClickListener(domainRatingDropdownMenuRef, domainRatingDropdownRef, () => showDomainRatingDropdown.value = false);
  });
} else {
  removeOutsideClickListener();
}
}
function applyDomainRatingFilter() {
form.value.domainRating = domainRatingLabel.value;
showDomainRatingDropdown.value = false;
}

// Traffic Dropdown State
const showTrafficDropdown = ref(false);
const trafficFrom = ref('');
const trafficTo = ref('');
const trafficLabel = computed(() => {
if (trafficFrom.value && trafficTo.value) {
  return `${trafficFrom.value}-${trafficTo.value}`;
}
return 'Any';
});
function handleTrafficDropdownOpen() {
if (!showTrafficDropdown.value) closeAllDropdowns('traffic');
showTrafficDropdown.value = !showTrafficDropdown.value;
if (showTrafficDropdown.value) {
  positionDropdownFixed(trafficDropdownRef, trafficDropdownMenuRef, trafficDropdownTop, trafficDropdownLeft);
  nextTick(() => {
    addOutsideClickListener(trafficDropdownMenuRef, trafficDropdownRef, () => showTrafficDropdown.value = false);
  });
} else {
  removeOutsideClickListener();
}
}
function applyTrafficFilter() {
form.value.traffic = trafficLabel.value;
showTrafficDropdown.value = false;
}

// Keyword Count Dropdown State
const showKeywordCountDropdown = ref(false);
const keywordCountFrom = ref('');
const keywordCountTo = ref('');
const keywordCountLabel = computed(() => {
  if (keywordCountFrom.value && keywordCountTo.value) {
    return `${keywordCountFrom.value}-${keywordCountTo.value}`;
  }
  return 'Any';
});
const keywordCountDropdownRef = ref(null);
const keywordCountDropdownLeft = ref('0px');
function handleKeywordCountDropdownOpen() {
  if (!showKeywordCountDropdown.value) closeAllDropdowns('keywordCount');
  showKeywordCountDropdown.value = !showKeywordCountDropdown.value;
  if (showKeywordCountDropdown.value) {
    positionDropdownFixed(keywordCountDropdownRef, keywordCountDropdownMenuRef, keywordCountDropdownTop, keywordCountDropdownLeft);
    nextTick(() => {
      addOutsideClickListener(keywordCountDropdownMenuRef, keywordCountDropdownRef, () => showKeywordCountDropdown.value = false);
    });
  } else {
    removeOutsideClickListener();
  }
}
function applyKeywordCountFilter() {
  form.value.keywordCount = keywordCountLabel.value;
  showKeywordCountDropdown.value = false;
}

// Ref Domains Dropdown State
const showRefDomainsDropdown = ref(false);
const refDomainsFrom = ref('');
const refDomainsTo = ref('');
const refDomainsLabel = computed(() => {
  if (refDomainsFrom.value && refDomainsTo.value) {
    return `${refDomainsFrom.value}-${refDomainsTo.value}`;
  }
  return 'Any';
});
const refDomainsDropdownRef = ref(null);
const refDomainsDropdownLeft = ref('0px');
function handleRefDomainsDropdownOpen() {
  if (!showRefDomainsDropdown.value) closeAllDropdowns('refDomains');
  showRefDomainsDropdown.value = !showRefDomainsDropdown.value;
  if (showRefDomainsDropdown.value) {
    positionDropdownFixed(refDomainsDropdownRef, refDomainsDropdownMenuRef, refDomainsDropdownTop, refDomainsDropdownLeft);
    nextTick(() => {
      addOutsideClickListener(refDomainsDropdownMenuRef, refDomainsDropdownRef, () => showRefDomainsDropdown.value = false);
    });
  } else {
    removeOutsideClickListener();
  }
}
function applyRefDomainsFilter() {
  form.value.refDomains = refDomainsLabel.value;
  showRefDomainsDropdown.value = false;
}

function closeAllDropdowns(except = null) {
  showCountryDropdown.value = except === 'country' ? showCountryDropdown.value : false;
  showTldDropdown.value = except === 'tld' ? showTldDropdown.value : false;
  showDomainRatingDropdown.value = except === 'domainRating' ? showDomainRatingDropdown.value : false;
  showTrafficDropdown.value = except === 'traffic' ? showTrafficDropdown.value : false;
  showKeywordCountDropdown.value = except === 'keywordCount' ? showKeywordCountDropdown.value : false;
  showRefDomainsDropdown.value = except === 'refDomains' ? showRefDomainsDropdown.value : false;
}

// Country dropdown state and logic
const showCountryDropdown = ref(false);
const selectedCountry = computed(() => countries.find(c => c.code === form.value.country));
const countryDropdownRef = ref(null);
const countryDropdownMenuRef = ref(null);
const countryDropdownTop = ref('0px');
const countryDropdownLeft = ref('0px');

function handleCountryDropdownOpen() {
  if (!showCountryDropdown.value) closeAllDropdowns('country');
  showCountryDropdown.value = !showCountryDropdown.value;
  if (showCountryDropdown.value) {
    nextTick(() => {
      const btn = countryDropdownRef.value;
      const menu = countryDropdownMenuRef.value;
      if (btn && menu) {
        const btnRect = btn.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        let top = btnRect.bottom;
        let left = btnRect.left;
        if (top + menuRect.height > window.innerHeight) {
          top = btnRect.top - menuRect.height;
          if (top < 8) top = 8;
        }
        if (left + menuRect.width > window.innerWidth) {
          left = window.innerWidth - menuRect.width - 8;
          if (left < 8) left = 8;
        }
        countryDropdownTop.value = `${top + window.scrollY}px`;
        countryDropdownLeft.value = `${left + window.scrollX}px`;
      }
      addOutsideClickListener(countryDropdownMenuRef, countryDropdownRef, () => showCountryDropdown.value = false);
    });
  } else {
    removeOutsideClickListener();
  }
}
function selectCountry(country) {
  form.value.country = country.code;
  showCountryDropdown.value = false;
}

// --- Helper for fixed dropdown positioning ---
function positionDropdownFixed(btnRef, menuRef, topRef, leftRef) {
  nextTick(() => {
    const btn = btnRef.value;
    const menu = menuRef.value;
    if (btn && menu) {
      const btnRect = btn.getBoundingClientRect();
      const menuRect = menu.getBoundingClientRect();
      const viewportWidth = window.innerWidth;
      let left = 0;
      if (btnRect.left + menuRect.width > viewportWidth - 8) {
        left = viewportWidth - menuRect.width - btnRect.left - 8;
      }
      leftRef.value = `${left}px`;
    }
  });
}

const maxFollowUps = 3;
const followUps = ref([]);

watch(followUpOption, (val) => {
  if (val === 'send') {
    if (followUps.value.length === 0) {
      followUps.value = [createFollowUp(1)];
    }
  } else {
    followUps.value = [];
  }
});

function createFollowUp(index) {
  return {
    condition: index === 1 ? "Didn't receive a reply in" : `Since Follow-Up Email ${index - 1}, didn't receive a reply in`,
    days: 3,
    name: '',
    subject: '',
    body: '',
  };
}

function addFollowUp() {
  if (followUps.value.length < maxFollowUps) {
    followUps.value.push(createFollowUp(followUps.value.length + 1));
  }
}

function deleteFollowUp(idx) {
  followUps.value.splice(idx, 1);
  // Re-index conditions
  followUps.value.forEach((item, i) => {
    item.condition = i === 0
      ? "Didn't receive a reply in"
      : `Since Follow-Up Email ${i}, didn't receive a reply in`;
  });
}

const templateDropdownFor = ref(null); // null | 'main' | index

function openTemplateDropdown(section) {
  templateDropdownFor.value = section;
  openDropdown(); // reuse existing logic
}
function closeTemplateDropdown() {
  templateDropdownFor.value = null;
  closeDropdown(); // reuse existing logic
}
function useTemplateForSection(template) {
  if (templateDropdownFor.value === 'main') {
    form.value.subject = template.subject;
    form.value.body = template.body;
  } else if (typeof templateDropdownFor.value === 'number') {
    const idx = templateDropdownFor.value;
    if (followUps.value[idx]) {
      followUps.value[idx].subject = template.subject;
      followUps.value[idx].body = template.body;
    }
  }
  closeTemplateDropdown();
  showPreviewPanel.value = false;
  hoveredTemplate.value = null;
}

</script>