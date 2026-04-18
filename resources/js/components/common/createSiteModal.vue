<template>
  <Modal
    :modelValue="modelValue"
    @update:modelValue="val => $emit('update:modelValue', val)"
    title="Add MY AIO Site"
    size="2xl"
    :closable="true"
    :closeOnBackdrop="true"
    :closeOnEscape="true"
    :persistent="false"
    :zIndex="1000"
  >
    <template #default>
      <div class="w-full bg-white rounded-lg relative">
        <div class="px-8 pt-8 pb-2">
          <div class="text-2xl font-bold mb-2">Add MY AIO Site</div>
          <div class="flex items-center justify-between mb-2 mt-4">
            <div class="flex flex-col items-start w-1/3">
              <span class="font-semibold text-sm" :class="step === 1 ? 'text-black' : 'text-gray-400'">Step 1</span>
              <span class="text-xs" :class="step === 1 ? 'text-black' : 'text-gray-400'">Select a website</span>
            </div>
            <div class="flex flex-col items-start w-1/3">
              <span class="font-semibold text-sm" :class="step === 2 ? 'text-black' : 'text-gray-400'">Step 2</span>
              <span class="text-xs" :class="step === 2 ? 'text-black' : 'text-gray-400'">Setting up</span>
            </div>
            <div class="flex flex-col items-start w-1/3">
              <span class="font-semibold text-sm" :class="step === 3 ? 'text-black' : 'text-gray-400'">Step 3</span>
              <span class="text-xs" :class="step === 3 ? 'text-black' : 'text-gray-400'">Install MY AIO Pixel</span>
            </div>
          </div>
          <div class="w-full h-1 bg-gray-100 rounded mb-6">
            <div
              class="h-1 rounded transition-all duration-300"
              :style="{
                width: step === 1 ? '33%' : step === 2 ? '66%' : '100%',
                backgroundColor: 'rgb(45, 108, 202)',
                borderBottom: '4px solid rgb(45, 108, 202)'
              }"
            />
          </div>
          <div v-if="step === 1">
            <div v-if="!showAddSiteForm">
              <div class="mb-6">
                <Input
                  v-model="siteSearchProxy"
                  :showLabel="false"
                  type="text"
                  placeholder="Select a site or add a new one"
                  class="w-full border border-gray-200 rounded-lg py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue"
                />
              </div>
              <div v-if="siteSearch && !filteredSites.length" class="mb-2">
                <button class="text-brand-blue text-sm font-medium px-0 py-0 bg-transparent border-none cursor-pointer" @click="$emit('handleAddSiteClick')">
                  + Click here to add "{{ siteSearch }}"
                </button>
              </div>
              <div v-if="siteSearch" class="text-xs text-gray-400 mb-2">or continue typing to search for an existing Site Audit</div>
              <div class="mb-6 flex flex-col gap-2">
                <label v-for="site in filteredSites" :key="site.id" class="flex items-center cursor-pointer gap-2">
                  <input
                    type="checkbox"
                    :checked="selectedSite === site.domain"
                    @change="$emit('handleRadioToggle', site.domain)"
                    class="form-radio h-5 w-5 text-brand-blue border-gray-300 focus:ring-brand-blue appearance-none rounded-full border-2 checked:bg-brand-blue checked:border-brand-blue"
                  />
                  <span class="flex items-center gap-2 text-gray-700 text-base">
                    <img v-if="site.favicon" :src="site.favicon" alt="favicon" class="w-6 h-6 rounded-full" />
                    {{ site.domain }}
                  </span>
                </label>
              </div>
            </div>
            <div v-else>
              <div class="mb-4 flex items-center">
                <a href="#" class="text-brand-blue text-sm flex items-center gap-1" @click.prevent="$emit('handleBackToSiteList')">
                  <span class="text-lg">←</span> Select existing Site Audit
                </a>
              </div>
              <form @submit.prevent="$emit('handleAddSiteContinue')" class="flex flex-col gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Domain URL</label>
                  <Input v-model="newSiteProxy.domain" :showLabel="false" type="text" :class="['w-full border rounded-lg  py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue', newSiteTouched && !isValidDomain ? 'border-red-500' : 'border-gray-200']" placeholder="Domain URL" name="domain" />
                  <div v-if="!newSite.domain" class="text-xs text-red-500 mt-1">Domain is required</div>
                  <div v-else-if="!isValidDomain" class="text-xs text-red-500 mt-1">Provide valid url like https://example.com</div>
                </div>
                <div class="flex items-center gap-4">
                  <label class="w-1/3 text-sm font-medium text-gray-700">Pages to Crawl</label>
                  <div class="flex items-center gap-2 flex-1">
                    <input type="range" min="10" max="1000" step="10" v-model.number="newSiteProxy.pages" class="flex-1" />
                    <span>Top</span>
                    <Input v-model="newSiteProxy.pages" :showLabel="false" type="number" min="10" max="1000" step="10" class="w-16 border border-gray-200 rounded px-2 py-1 text-gray-700" />
                    <span>pages</span>
                  </div>
                </div>
                <div class="flex items-center gap-4">
                  <label class="w-1/3 text-sm font-medium text-gray-700">Crawl Frequency</label>
                  <Select v-model="newSiteProxy.frequency" class="flex-1 border border-gray-300 rounded  text-gray-700 focus:outline-none">
                    <option>Weekly</option>
                    <option>Monthly</option>
                    <option>Daily</option>
                  </Select>
                </div>
                <div class="flex items-center gap-4">
                  <label class="w-1/3 text-sm font-medium text-gray-700">JS Rendering</label>
                  <div class="flex items-center gap-2 flex-1">
                    <input
                      type="checkbox"
                      v-model="newSiteProxy.jsRendering"
                      id="js-rendering"
                      class="form-checkbox h-5 w-5 text-brand-blue border-gray-300 rounded"
                    />
                    <label for="js-rendering" class="text-gray-700">{{ newSiteProxy.jsRendering ? 'Enabled' : 'Disabled' }}</label>
                  </div>
                </div>
                <div>
                  <a href="#" class="text-brand-blue text-sm flex items-center gap-1" @click.prevent="$emit('update:showMore', !showMore)">
                    {{ showMore ? 'Show less' : 'Show more' }} <span class="text-lg">{{ showMore ? '▼' : '→' }}</span>
                  </a>
                </div>
                <div v-if="showMore" class="space-y-4">
                  <div class="flex items-center gap-4">
                    <label class="w-1/3 text-sm font-medium text-gray-700">User Agent</label>
                    <Select class="flex-1 border border-gray-300 rounded text-gray-700 focus:outline-none">
                      <option>Searchatlas</option>
                      <option>Googlebot</option>
                      <option>Bingbot</option>
                    </Select>
                  </div>
                  <div class="flex items-center gap-4">
                    <label class="w-1/3 text-sm font-medium text-gray-700">Crawl Criteria</label>
                    <div class="flex-1 flex items-center gap-2">
                      <input
                        type="checkbox"
                        :checked="true"
                        :showLabel="false"
                        class="form-checkbox h-5 w-5 text-brand-blue border-gray-300 rounded"
                      />
                      <span>Respect robots.txt</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-4">
                    <label class="w-1/3 text-sm font-medium text-gray-700">Crawl Speed <span class="text-xs text-gray-400 ml-1">i</span></label>
                    <div class="flex-1 flex items-center gap-2">
                      <Input
                        type="range"
                        min="1"
                        max="20"
                        v-model.number="newSiteProxy.crawlSpeed"
                        :showLabel="false"
                        class="flex-1"
                      />
                      <span>Pages per second</span>
                      <Input v-model="newSiteProxy.crawlSpeed" :showLabel="false" type="number" min="1" max="20" class="w-16 border border-gray-200 rounded px-2 py-1 text-gray-700" />
                    </div>
                  </div>
                  <div>
                    <div class="flex items-center gap-2 mb-1">
                      <span class="text-sm font-medium text-gray-700">URL Exclusion conditions</span>
                      <span class="bg-gray-200 text-xs px-2 py-0.5 rounded">Beta</span>
                    </div>
                    <div v-for="(cond, idx) in exclusionConditionsProxy" :key="'exclusion-' + idx" class="mb-2">
                      <div class="flex items-center justify-between gap-2 w-full">
                        <div class="flex items-center gap-2">
                          <span class="text-gray-500 text-sm">#{{ idx + 1 }}</span>
                          <Select v-model="cond.type" class="border  border-gray-300 rounded  text-gray-700 text-xs">
                            <option value="exclude">Exclude</option>
                            <option value="include">Include</option>
                          </Select>
                          <span class="text-xs">all URLs that</span>
                          <Select v-model="cond.match" class="border  border-gray-300 rounded text-gray-700 text-xs">
                            <option value="contain">contain</option>
                            <option value="start">start with</option>
                            <option value="end">end with</option>
                          </Select>
                        </div>
                        <div>
                          <button type="button" class="text-gray-400 hover:text-red-500" @click="$emit('handleRemoveCondition', idx)" v-if="exclusionConditions.length > 1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7h12z" />
                            </svg>
                          </button>
                        </div>
                      </div>
                      <div class="w-[95%] mt-1 ml-6">
                        <Input v-model="cond.value" :showLabel="false" class="w-full border border-gray-300 rounded px-2 py-1 text-gray-700 text-xs" :placeholder="'Type here e.g /blog/ ....'" />
                      </div>
                    </div>
                    <a href="#" class="text-brand-blue text-xs font-medium" @click.prevent="$emit('handleAddCondition')">+ Add condition</a>
                  </div>
                </div>
                <div class="flex justify-end mt-8">
                  <Button
                    type="secondary"
                    :buttonText="'Cancel'"
                    class="mr-2 text-xs px-4 py-2 rounded-md w-auto"
                    @click="$emit('handleCancel')"
                  />
                  <Button
                    type="primary"
                    :buttonText="'Continue'"
                    :disabled="!isValidDomain"
                    :showIcon="true"
                    iconPosition="right"
                    iconName="arrow-right"
                    class="text-xs px-4 py-2 rounded-md w-auto"
                    nativeType="submit"
                  />
                </div>
              </form>
            </div>
          </div>
          <div v-else-if="step === 2" class="mb-6">
            <form class="flex flex-col gap-4">
              <div class="flex items-center gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700">GSC Property</label>
                <Select class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none">
                  <option>Select a property</option>
                </Select>
              </div>
              <div class="flex items-center gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700">Google Business</label>
                <Select class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none">
                  <option>Select a business</option>
                </Select>
              </div>
              <div class="flex items-center gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700">Business Description</label>
                <textarea class="flex-1 border border-gray-300 rounded px-3 py-2 text-gray-700 focus:outline-none" placeholder="Provide a company description for AI to write better tailored content and give better recommendations"></textarea>
              </div>
              <div class="flex items-center gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700">Language</label>
                <Select class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none">
                  <option>Automatic Detection</option>
                </Select>
              </div>
              <div class="flex items-center gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700">AI Model</label>
                <Select class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none">
                  <option>OpenAI (GPT)</option>
                </Select>
              </div>
              <div class="flex items-start gap-4">
                <label class="w-1/3 text-sm font-medium text-gray-700 pt-2">Knowledge Graph</label>
                <div class="flex-1 bg-gray-50 rounded border border-gray-200 min-w-[400px]" style="min-width:400px;max-width:100%">
                  <div class="flex border-b border-gray-200">
                    <button type="button" :class="['px-4 py-2 text-sm font-semibold focus:outline-none', knowledgeTab === 'business' ? 'text-brand-blue border-b-2 border-brand-blue' : 'text-gray-400']" @click="$emit('update:knowledgeTab', 'business')">Business Info</button>
                    <button type="button" :class="['px-4 py-2 text-sm font-semibold focus:outline-none', knowledgeTab === 'social' ? 'text-brand-blue border-b-2 border-brand-blue' : 'text-gray-400']" @click="$emit('update:knowledgeTab', 'social')">Social Profiles</button>
                    <button type="button" :class="['px-4 py-2 text-sm font-semibold focus:outline-none', knowledgeTab === 'authorship' ? 'text-brand-blue border-b-2 border-brand-blue' : 'text-gray-400']" @click="$emit('update:knowledgeTab', 'authorship')">Authorship</button>
                  </div>
                  <div class="p-4 max-h-48 overflow-y-auto min-h-[320px]" style="min-height:320px">
                    <div v-if="knowledgeTab === 'business'" class="flex flex-col gap-3">
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Business Language</label>
                        <Select v-model="selectedLangCodeProxy" class="flex-1 min-w-0 border border-gray-300 rounded   text-gray-700 focus:outline-none">
                          <option v-for="lang in languages" :key="lang.code" :value="lang.code">{{ lang.name }}</option>
                        </Select>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Business Name</label>
                        <Input v-model="businessInfoProxy.businessName" :showLabel="false" placeholder="Business Name" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Description</label>
                        <textarea class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" placeholder="Description"></textarea>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">VAT ID</label>
                        <Input v-model="businessInfoProxy.vatId" :showLabel="false" placeholder="VAT ID" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">TAX ID</label>
                        <Input v-model="businessInfoProxy.taxId" :showLabel="false" placeholder="TAX ID" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Number of Employees</label>
                        <Input v-model="businessInfoProxy.numEmployees" :showLabel="false" placeholder="Number of Employees" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">ISO 6523 Code</label>
                        <Select class="flex-1 min-w-0 border border-gray-300 rounded   text-gray-700 focus:outline-none">
                          <option>ISO 6523 Code</option>
                        </Select>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Website</label>
                        <Input v-model="businessInfoProxy.website" :showLabel="false" placeholder="Website" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Phone Number</label>
                        <div class="flex-1 min-w-0 flex items-center">
                          <span class="mr-2">🇺🇸</span>
                          <input class="flex-1 min-w-0 border border-gray-300 rounded  py-1 text-gray-700 focus:outline-none" placeholder="+1" />
                        </div>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Email Address</label>
                        <Input v-model="businessInfoProxy.email" :showLabel="false" placeholder="Email Address" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Street Address</label>
                        <Input v-model="businessInfoProxy.street" :showLabel="false" placeholder="Street Address" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">City (Locality)</label>
                        <Input v-model="businessInfoProxy.city" :showLabel="false" placeholder="City (Locality)" class="flex-1 min-w-0 border border-gray-300 rounded text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">State (Administrative Area)</label>
                        <Input v-model="businessInfoProxy.state" :showLabel="false" placeholder="State (Administrative Area)" class="flex-1 min-w-0 border border-gray-300 rounded text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Country</label>
                        <div class="relative">
                          <button
                            type="button"
                            @click="toggleCountryDropdown"
                            class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent cursor-pointer flex items-center justify-between"
                          >
                            <div class="flex items-center">
                              <img :src="getCountryFlag(selectedCountry)" :alt="getCountryName(selectedCountry)" class="w-6 h-4 object-cover rounded-sm mr-2" />
                              <span class="text-black">{{ getCountryName(selectedCountry) }}</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                          </button>
                          <div v-if="showCountryDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10 max-h-48 overflow-y-auto custom-scrollbar">
                            <div
                              v-for="country in countryOptions"
                              :key="country.code"
                              @click="selectCountry(country.code)"
                              class="px-4 py-2 text-sm text-black hover:bg-gray-50 cursor-pointer flex items-center"
                            >
                              <img :src="getCountryFlag(country.code)" :alt="country.name" class="w-6 h-4 object-cover rounded-sm mr-2" />
                              <span>{{ country.name }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Region</label>
                        <Input v-model="businessInfoProxy.region" :showLabel="false" placeholder="Region" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Timezone</label>
                        <Select v-model="businessInfoProxy.timezone" class="flex-1 min-w-0 border border-gray-300 rounded text-gray-700 focus:outline-none">
                          <option v-for="tz in timezones" :key="tz" :value="tz">{{ tz }}</option>
                        </Select>
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Latitude</label>
                        <Input v-model="businessInfoProxy.latitude" :showLabel="false" placeholder="Latitude" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Longitude</label>
                        <Input v-model="businessInfoProxy.longitude" :showLabel="false" placeholder="Longitude" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Google Embedded Map</label>
                        <Input v-model="businessInfoProxy.map" :showLabel="false" placeholder="Google Embedded Map" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">Postal Code</label>
                        <Input v-model="businessInfoProxy.postalCode" :showLabel="false" placeholder="Postal Code" class="flex-1 min-w-0 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="shrink-0 w-1/3 min-w-[140px] text-xs font-medium text-gray-500">SERPs / Competitors Location</label>
                        <div class="relative flex-1 min-w-0">
                          <button
                            type="button"
                            @click="showSerpCountryDropdown = !showSerpCountryDropdown"
                            class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent cursor-pointer flex items-center justify-between"
                          >
                            <div class="flex items-center">
                              <img :src="getCountryFlag(selectedSerpCountry)" :alt="getCountryName(selectedSerpCountry)" class="w-6 h-4 object-cover rounded-sm mr-2" />
                              <span class="text-black">{{ getCountryName(selectedSerpCountry) }}</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                          </button>
                          <div v-if="showSerpCountryDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10 max-h-48 overflow-y-auto custom-scrollbar">
                            <div
                              v-for="country in countryOptions"
                              :key="country.code + '-serp'"
                              @click="selectSerpCountry(country.code)"
                              class="px-4 py-2 text-sm text-black hover:bg-gray-50 cursor-pointer flex items-center"
                            >
                              <img :src="getCountryFlag(country.code)" :alt="country.name" class="w-6 h-4 object-cover rounded-sm mr-2" />
                              <span>{{ country.name }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div v-else-if="knowledgeTab === 'social'" class="flex flex-col gap-3">
                      <div class="flex items-center gap-4" v-for="field in socialFields" :key="field.key">
                        <label class="w-1/3 text-xs font-medium text-gray-500">{{ field.label }}</label>
                        <Input v-model="businessInfoProxy[field.key]" :showLabel="false" placeholder="Enter URL" class="flex-1 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                    </div>
                    <div v-else-if="knowledgeTab === 'authorship'" class="flex flex-col gap-3">
                      <div class="flex items-center gap-4">
                        <label class="w-1/3 text-xs font-medium text-gray-500">Authorship First Name</label>
                        <Input v-model="businessInfoProxy.authorshipFirstName" :showLabel="false" placeholder="Authorship First Name" class="flex-1 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                      <div class="flex items-center gap-4">
                        <label class="w-1/3 text-xs font-medium text-gray-500">Authorship Last Name</label>
                        <Input v-model="businessInfoProxy.authorshipLastName" :showLabel="false" placeholder="Authorship Last Name" class="flex-1 border border-gray-300 rounded  text-gray-700 focus:outline-none" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div v-else-if="step === 3" class="mb-6">
            <div class="text-base font-semibold mb-2">Embed widget on your side</div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-3">
              <div class="mb-2">
                Install our WordPress plugin at: <a href="https://wordpress.org/plugins/metasync/" class="text-brand-blue underline" target="_blank">https://wordpress.org/plugins/metasync/</a>
              </div>
              <div class="mb-2">After installing our plugin, at wordpress follow these steps:</div>
              <ol class="list-decimal list-inside text-sm text-gray-700 mb-2 pl-4">
                <li>Click the logo in the left-hand menu.</li>
                <li>Navigate to <b>General Settings</b>.</li>
                <li>Check the <b>Enable MY AIO</b> option.</li>
                <li>Paste the MY AIO UUID: <b>84987fd2-0fd2-4124-bad8-cd83051e3d44</b></li>
              </ol>
              <div class="flex justify-end items-center gap-3 mt-2">
                <button class="bg-black text-white px-3 py-1 rounded font-medium text-xs" @click.prevent>Copy UUID</button>
                <a href="mailto:?subject=MY%20AIO%20Widget%20Install&body=Please%20install%20the%20MY%20AIO%20WordPress%20plugin%20and%20use%20UUID%3A%2084987fd2-0fd2-4124-bad8-cd83051e3d44" class="text-brand-blue text-xs flex items-center gap-1" target="_blank">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 0a4 4 0 11-8 0 4 4 0 1 1 8 0zm0 0v4m0-4V8" /></svg>
                  Email my developer
                </a>
              </div>
            </div>
            <div class="text-xs text-gray-600">
              Already embed the widget? <a href="#" class="text-brand-blue underline">Check widget status</a>
            </div>
          </div>
        </div>
      </div>
    </template>
    <template #footer>
      <div v-if="!(step === 1 && showAddSiteForm)" class="flex justify-end mt-8">
        <Button
          type="secondary"
          :buttonText="'Cancel'"
          class="mr-2 text-xs px-4 py-2 rounded-md w-auto"
          @click="$emit('handleCancel')"
        />
        <Button
          type="primary"
          :buttonText="'Continue'"
          :disabled="step === 1 && !selectedSite"
          :showIcon="true"
          iconPosition="right"
          iconName="arrow-right"
          class="text-xs px-4 py-2 rounded-md w-auto"
          @click="$emit('handleContinue')"
        />
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { computed, toRefs, ref } from 'vue';
import Modal from '../common/Modal.vue';
import Button from '../common/Button.vue';
import Input from '../common/Input.vue';
import Select from '../common/Select.vue';


const props = defineProps({
  modelValue: Boolean,
  step: Number,
  showAddSiteForm: Boolean,
  siteSearch: String,
  filteredSites: Array,
  selectedSite: String,
  newSite: Object,
  newSiteTouched: Boolean,
  isValidDomain: Boolean,
  showMore: Boolean,
  exclusionConditions: Array,
  businessInfo: Object,
  selectedLangCode: String,
  languages: Array,
  timezones: Array,
  knowledgeTab: String,
  socialFields: Array
});

const siteSearchProxy = computed({
  get: () => props.siteSearch,
  set: val => emit('update:siteSearch', val)
});
const newSiteProxy = computed({
  get: () => props.newSite,
  set: val => emit('update:newSite', val)
});
const exclusionConditionsProxy = computed({
  get: () => props.exclusionConditions,
  set: val => emit('update:exclusionConditions', val)
});
const businessInfoProxy = computed({
  get: () => props.businessInfo || {},
  set: val => emit('update:businessInfo', val)
});
const selectedLangCodeProxy = computed({
  get: () => props.selectedLangCode,
  set: val => emit('update:selectedLangCode', val)
});

const emit = defineEmits([
  'update:modelValue',
  'update:step',
  'update:showAddSiteForm',
  'update:siteSearch',
  'update:selectedSite',
  'update:newSite',
  'update:newSiteTouched',
  'update:isValidDomain',
  'update:showMore',
  'update:exclusionConditions',
  'update:knowledgeTab',
  'update:businessInfo',
  'update:selectedLangCode',
  'handleAddSiteClick',
  'handleRadioToggle',
  'handleBackToSiteList',
  'handleAddSiteContinue',
  'handleRemoveCondition',
  'handleAddCondition',
  'handleCancel',
  'handleContinue'
]);

const socialFields = [
  { key: 'gbpUrl', label: 'GBP URL' },
  { key: 'twitterUrl', label: 'Twitter URL' },
  { key: 'facebookUrl', label: 'Facebook URL' },
  { key: 'youtubeUrl', label: 'Youtube URL' },
  { key: 'instagramUrl', label: 'Instagram URL' },
  { key: 'linkedinUrl', label: 'Linkedin URL' },
  { key: 'pinterestUrl', label: 'Pinterest URL' },
  { key: 'crunchbaseUrl', label: 'Crunchbase URL' },
  { key: 'trustpilotUrl', label: 'Trustpilot URL' },
  { key: 'googleplayUrl', label: 'Googleplay URL' },
  { key: 'applestoreUrl', label: 'Applestore URL' },
  { key: 'yelpUrl', label: 'Yelp URL' },
  { key: 'yellowpagesUrl', label: 'Yellowpages URL' },
  { key: 'wikipediaUrl', label: 'Wikipedia URL' },
  { key: 'foursquareUrl', label: 'Foursquare URL' },
  { key: 'bbbUrl', label: 'BBB URL' },
  { key: 'tripadvisorUrl', label: 'Tripadvisor URL' },
  { key: 'tiktokUrl', label: 'Tiktok URL' },
  { key: 'dnbUrl', label: 'Dnb URL' },
  { key: 'indeedUrl', label: 'Indeed URL' },
  { key: 'g2Url', label: 'G2 URL' },
  { key: 'capterraUrl', label: 'Capterra URL' }
];


const countryOptions = [
  { name: 'United States', code: 'us' },
  { name: 'United Kingdom', code: 'gb' },
  { name: 'Canada', code: 'ca' },
  { name: 'Australia', code: 'au' },
  { name: 'Germany', code: 'de' },
  { name: 'France', code: 'fr' }
]
const selectedCountry = ref(props.businessInfo?.country || 'us')
const showCountryDropdown = ref(false)
function toggleCountryDropdown() {
  showCountryDropdown.value = !showCountryDropdown.value
}
function selectCountry(code) {
  selectedCountry.value = code
  showCountryDropdown.value = false
  emit('update:businessInfo', { ...props.businessInfo, country: code })
}
function getCountryFlag(code) {
  const flags = {
    us: 'https://flagcdn.com/w320/us.png',
    gb: 'https://flagcdn.com/w320/gb.png',
    ca: 'https://flagcdn.com/w320/ca.png',
    au: 'https://flagcdn.com/w320/au.png',
    de: 'https://flagcdn.com/w320/de.png',
    fr: 'https://flagcdn.com/w320/fr.png'
  }
  return flags[code] || flags.us
}
function getCountryName(code) {
  const country = countryOptions.find(c => c.code === code)
  return country ? country.name : 'United States'
}

const selectedSerpCountry = ref(props.businessInfo?.serpCountry || 'us')
const showSerpCountryDropdown = ref(false)
function toggleSerpCountryDropdown() {
  showSerpCountryDropdown.value = !showSerpCountryDropdown.value
}
function selectSerpCountry(code) {
  selectedSerpCountry.value = code
  showSerpCountryDropdown.value = false
  emit('update:businessInfo', { ...props.businessInfo, serpCountry: code })
}
</script>
<style scoped>
.custom-scrollbar {
  scrollbar-width: thin;
  scrollbar-color: #a855f7 #f3f4f6;
}
.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f3f4f6;
  border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #a855f7 0%, #7c3aed 100%);
  border-radius: 10px;
  border: 1px solid #e5e7eb;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #9333ea 0%, #6d28d9 100%);
}
.custom-scrollbar::-webkit-scrollbar-thumb:active {
  background: linear-gradient(180deg, #7c3aed 0%, #5b21b6 100%);
}
</style>
