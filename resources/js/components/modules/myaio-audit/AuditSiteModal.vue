<template>
  <div v-if="visible" class="fixed inset-0 z-50 flex items-start justify-center bg-black bg-opacity-50 overflow-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-xl w-full p-0 relative mx-2 my-16">
      <!-- Close button -->
      <button @click="$emit('close')"
        class="absolute top-4 right-4 bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 z-10"
        aria-label="Close">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <div class="px-8 pt-8 pb-4 ">

        <div class="flex items-center justify-between gap-4 mt-4">
          <!-- Title -->
          <h2 class="text-2xl font-bold mb-6">Audit Site</h2>
          <!-- Quota Bars -->
          <div class="flex justify-end gap-8 mb-4">
            <div class="flex flex-col items-end">
              <span class="text-xs text-gray-500">Projects: <span class="text-gray-700">{{ projects.current }}/{{
                projects.max }}</span></span>
              <div class="w-32 h-2 bg-gray-200 rounded-full mt-1">
                <div class="h-2 rounded-full bg-green-500"
                  :style="{ width: `${(projects.current / projects.max) * 100}%` }"></div>
              </div>
            </div>
            <div class="flex flex-col items-end">
              <span class="text-xs text-gray-500">Pages: <span class="text-gray-700">{{ pages.current }}/{{ pages.max
                  }}</span></span>
              <div class="w-32 h-2 bg-gray-200 rounded-full mt-1">
                <div class="h-2 rounded-full bg-gray-700" :style="{ width: `${(pages.current / pages.max) * 100}%` }">
                </div>
              </div>
            </div>
          </div>

        </div>

        <form @submit.prevent="startAudit">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 items-center">
            <!-- Site URL -->
            <label class="text-sm text-gray-600">Site</label>
            <div class="text-blue-700 text-sm font-medium break-all">{{ site }}</div>

            <!-- Max Pages to Crawl -->
            <label class="text-sm text-gray-600">Max. Pages to Crawl</label>
            <!-- <CustomInput variant="secondary" v-model="form.maxPages" type="number" min="1"
              class=" text-sm max-w-xs w-full" placeholder="pages" showLabel="false" /> -->

            <div class="flex items-center gap-2">
              <input type="number" v-model="form.maxPages" class="text-sm w-24 border rounded px-2 "
                placeholder="pages" />
              <span class="text-xs text-black-700">Pages</span>
            </div>

            <!-- Crawl Frequency -->
            <label class="text-sm text-gray-600">Crawl Frequency</label>
            <!-- <CustomDropdown v-model="form.frequency" :options="frequencyOptions" class="h-10 text-sm max-w-xs w-full" /> -->
            <select v-model="form.frequency" class="text-sm w-full border rounded px-2 ">
              <option :value="frequency.value" v-for="frequency in frequencyOptions" :key="frequency.value">{{
                frequency.label }}</option>
            </select>

            <!-- User Agent -->
            <label class="text-sm text-gray-600">User Agent</label>
            <div>
              <select v-model="form.userAgent" class="text-sm w-full border rounded px-2 ">
                <option :value="userAgent.value" v-for="userAgent in userAgentOptions" :key="userAgent.value">{{
                  userAgent.label }}</option>
              </select>
              <div class="text-xs text-gray-400 mt-1">SearchAtlas Bot (https://searchatlas.com)</div>
            </div>

            <!-- Crawl Criteria -->
            <label class="text-sm text-gray-600">Crawl Criteria</label>
            <div class="flex items-center gap-2">
              <ToogleSwitch v-model="form.respectRobots" :size="22" checkColor="bg-green-500"
                unCheckColor="bg-gray-300" />
              <span class="text-xs text-gray-700">Respect robots.txt</span>
            </div>

            <!-- JS Rendering -->
            <label class="text-sm text-gray-600">JS Rendering</label>
            <div class="flex items-center gap-2">
              <ToogleSwitch v-model="form.jsRendering" :size="22" checkColor="bg-green-500"
                unCheckColor="bg-gray-300" />
              <span class="text-xs text-gray-700">Disabled</span>
            </div>

            <!-- Crawl Speed -->
            <label class="text-sm text-gray-600">Crawl Speed</label>
            <div class="flex flex-col  gap-2">
              <input type="range" min="1" max="10" v-model="form.crawlSpeed" class="w-32 accent-purple-500" />
              <div class="flex items-center gap-2">
                <span class="text-xs text-black-700">Pages per second</span>
                <input type="number" v-model="form.crawlSpeed" class="text-sm w-24 border rounded px-2 "
                  placeholder="pages" />
              </div>
            </div>


          </div>
          <div class="mt-4">
            <!-- URL Exclusion Conditions -->
            <label class="text-sm text-gray-600 flex items-center gap-2">
              URL Exclusion conditions
              <span class="text-xs bg-gray-200 text-gray-700 rounded px-2 py-0.5 align-middle">Beta</span>
            </label>
            <div class="space-y-2 mt-4">
              <div v-for="(cond, idx) in form.exclusions" :key="idx" class="flex flex-col gap-2">
                <div class="flex items-center gap-2 justify-between">
                  <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 font-medium w-6">#{{ idx + 1 }}</span>
                    <select v-model="cond.type" class="border rounded px-2 h-8 text-xs min-w-24">
                      <option value="exclude">Exclude</option>
                      <option value="include">Include</option>
                    </select>
                    <span class="text-xs">all URLs that</span>
                    <select v-model="cond.type" class="border rounded px-2 h-8 text-xs min-w-24">
                      <option value="exclude">Contain</option>
                      <option value="include">Starts with</option>
                      <option value="include">Ends with</option>
                    </select>
                  </div>
                  <button @click="removeExclusion(idx)" class="text-gray-400 hover:text-red-500 text-right">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
                <input v-model="cond.value" class="flex-1 h-8 text-xs border rounded px-2 ml-8"
                  placeholder="Type here e.g /blog/ ..." />
              </div>
              <button @click="addExclusion" class="text-xs text-blue-600 hover:underline ml-6">+ Add condition</button>
            </div>
          </div>
          <!-- Footer -->
          <div class="flex flex-col md:flex-row justify-end gap-2 mt-8">
            <Button buttonText="Cancel" variant="secondary" @click="$emit('close')" class="w-full md:w-auto" />
            <Button buttonText="Start Audit" variant="primary" type="submit" class="w-full md:w-auto" />
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import CustomDropdown from '@/components/common/CustomDropdown.vue'
import CustomInput from '@/components/common/Input.vue'
import ToogleSwitch from '@/components/common/toogleSwitch.vue'
import Button from '@/components/common/Button.vue'

defineProps({
  visible: Boolean,
  site: String,
  projects: Object,
  pages: Object
})

defineEmits(['close', 'start-audit'])

const frequencyOptions = [
  { label: 'Monthly', value: 'monthly' },
  { label: 'Weekly', value: 'weekly' },
  { label: 'Daily', value: 'daily' }
]
const userAgentOptions = [
  { label: 'Searchatlas', value: 'searchatlas' },
  { label: 'Googlebot', value: 'googlebot' },
  { label: 'Bingbot', value: 'bingbot' }
]
const exclusionTypeOptions = [
  { label: 'Exclude', value: 'exclude' },
  { label: 'Include', value: 'include' }
]
const exclusionMatchOptions = [
  { label: 'contain', value: 'contain' },
  { label: 'start with', value: 'start' },
  { label: 'end with', value: 'end' }
]

const form = reactive({
  maxPages: '',
  frequency: frequencyOptions[0].value,
  userAgent: userAgentOptions[0].value,
  respectRobots: true,
  jsRendering: false,
  crawlSpeed: 5,
  exclusions: [
    { type: 'exclude', value: '' }
  ]
})

function addExclusion() {
  form.exclusions.push({ type: 'exclude', value: '' })
}
function removeExclusion(idx) {
  form.exclusions.splice(idx, 1)
}
function startAudit() {
  // Emit the form data to parent
  $emit('start-audit', { ...form, site })
}
</script>