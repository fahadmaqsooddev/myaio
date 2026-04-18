<template>
  <div class="min-h-screen bg-[#0B0B1F]">
    <!-- Header -->
    <div class="text-white">
      
      
      <div class="px-4 md:px-6 lg:px-10 py-4">
        <h1 class="text-[#ffffff] text-2xl md:text-3xl lg:text-4xl font-bold">Content Rewriter Quick Tool</h1>
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-2">
          
          <div class="flex-1">
            <p class="text-[#E2E2E2] text-base md:text-lg max-w-2xl leading-relaxed">
              If you're looking for an excellent content rewriter tool, this is the one that can help you compose unique paragraphs for blogs, articles, essays, or any other kind of writing.
            </p>
          </div>
          <!-- Settings -->
          <div class="relative flex-shrink-0">
            <button class="flex items-center gap-2 bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg transition-colors" @click="showSettings = !showSettings">
              <i class="fas fa-cog text-sm"></i><span class="text-sm">AI Settings</span>
            </button>
            <transition name="fade">
              <div v-if="showSettings" class="absolute left-0 md:right-0 md:left-auto mt-2 z-50 bg-white rounded-xl shadow-lg border border-gray-200 w-80 md:w-96 px-2 py-3" @click.stop>
                <div class="mb-4">
                  <p class="mb-1 text-gray-700 text-sm font-medium">Tone of Voice</p>
                  <input 
                    type="text" 
                    v-model="settings.tone" 
                    :disabled="isOptionsLoading"
                    class="w-full text-gray-600 border border-gray-200 rounded-lg px-3 py-2 text-sm mb-2 disabled:opacity-50"
                  />
                  <div class="flex flex-nowrap gap-1 relative">
                    <span
                      v-for="preset in tonePresets" 
                      :key="preset"
                      @click="settings.tone = preset"
                      :class="['cursor-pointer px-3 py-1 rounded-full text-xs border',
                               settings.tone === preset ? 'bg-purple-100 border-purple-400 text-purple-700' : 'bg-gray-100 border-gray-200 text-gray-700']"
                    >{{ preset }}</span>
                    <button 
                      class="px-2 py-1 rounded-full text-xs border bg-gray-100 border-gray-200 text-gray-700"
                      @click="showToneMenu = !showToneMenu"
                      :disabled="isOptionsLoading"
                      type="button"
                    >
                      <span v-if="isOptionsLoading">Loading...</span>
                      <span v-else>+ {{ extraTones.length }}</span>
                    </button>
                    <div v-if="showToneMenu && !isOptionsLoading" class="absolute left-full top-0 ml-2 bg-white rounded-lg shadow-lg border border-gray-200 w-40 z-50">
                      <ul>
                        <li v-for="tone in extraTones" :key="tone"
                            @click="settings.tone = tone; showToneMenu = false"
                            class="px-4 py-2 cursor-pointer hover:bg-gray-100 text-gray-700 text-sm">
                          {{ tone }}
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="mb-4 flex gap-4">
                  <div class="flex-1">
                    <p class="mb-1 text-gray-700 text-sm font-medium">Language</p>
                    <select 
                      v-model="settings.language" 
                      :disabled="isOptionsLoading"
                      class="w-full cursor-pointer text-gray-600 border border-gray-200 rounded-lg px-3 py-2 text-sm disabled:opacity-50"
                    >
                      <option v-if="isOptionsLoading" value="">Loading...</option>
                      <option v-else v-for="lang in languageOptions" :key="lang" :value="lang">{{ lang }}</option>
                    </select>
                  </div>
                  <div class="flex-1">
                    <p class="mb-1 text-gray-700 text-sm font-medium">Point of view</p>
                    <select 
                      v-model="settings.pov" 
                      :disabled="isOptionsLoading"
                      class="w-full text-gray-600 cursor-pointer border border-gray-200 rounded-lg px-3 py-2 text-sm disabled:opacity-50"
                    >
                      <option v-if="isOptionsLoading" value="">Loading...</option>
                      <option v-else v-for="p in povOptions" :key="p" :value="p">{{ p }}</option>
                    </select>
                  </div>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                  <button 
                    @click="cancelSettings" 
                    :disabled="isSettingsLoading"
                    class="px-4 py-2 rounded-lg border border-gray-200 text-gray-700 bg-white hover:bg-gray-50 text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    Cancel
                  </button>
                  <button 
                    @click="updateSettings" 
                    :disabled="isSettingsLoading"
                    class="px-4 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700 text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span v-if="isSettingsLoading">Updating...</span>
                    <span v-else>Update</span>
                  </button>
                </div>
              </div>
            </transition>
          </div>
        </div>

       
      </div>
    </div>

    <!-- Main Content -->
    <div class="px-4 md:px-6 lg:px-10 py-6 md:py-8 lg:py-10">
      <div class="bg-[#16162A] p-2 rounded-2xl shadow-2xl overflow-hidden min-h-[600px]">
        <div class="grid grid-cols-1 lg:grid-cols-2 h-full">
          <!-- LEFT -->
          <div
            class="p-6 md:p-8 lg:p-12 flex flex-col"
            @click="activateLeftEditor"
          >
            <div class="mb-6 md:mb-8 flex flex-col justify-end">
              <h2 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-[#EDEDED] mb-3 md:mb-4">
                {{ isLeftEditorActive ? 'Original Content' : 'Rewrite your Content' }}
              </h2>
              <p class="text-[#EDEDED] text-base md:text-lg mb-2" v-if="!isLeftEditorActive">Type or paste (CTRL + V) your text here</p>
              <p class="text-[#7A7A7A] text-base md:text-lg" v-if="!isLeftEditorActive">You can also import from file</p>
            </div>

            <div class="flex-1 mb-6 md:mb-8">
              <textarea
                ref="leftInput"
                v-model="inputText"
                @input="updateWordCount"
                class="w-full h-full resize-none border-none outline-none focus:ring-0 focus:outline-none focus:border-none text-[#B0B0B0] text-base md:text-lg leading-relaxed p-0 bg-transparent min-h-[200px] md:min-h-[250px]"
              ></textarea>
            </div>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mt-auto sticky bottom-0 bg-[#16162A] py-2">
              <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 md:gap-6 w-full md:w-auto">
                <button
                  @click.stop="rewriteContent"
                  :disabled="!inputText.trim() || isLoading"
                  :class="[
                    'flex items-center gap-2 px-4 md:px-5 py-2.5 md:py-3 h-11 md:h-12 rounded-[12px] font-semibold transition-all duration-200 text-sm md:text-base whitespace-nowrap',
                    inputText.trim() && !isLoading
                      ? 'text-white bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100'
                      : 'text-white bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-50 hover:opacity-50'
                  ]"
                  :style="inputText.trim() && !isLoading ? { boxShadow: '0px 1px 2px rgba(10, 13, 18, 0.05)' } : {}"
                >
                  <span>{{ isLoading ? 'Rewriting...' : 'Rewrite Content' }}</span>
                  <i class="fas fa-arrow-right text-sm"></i>
                </button>

                <button @click.stop="triggerFileImport" class="text-blue-500 hover:text-blue-600 font-medium text-sm md:text-base whitespace-nowrap">
                  Import from file
                </button>
                <input ref="fileInput" type="file" accept=".txt" @change="handleFileImport" class="hidden"/>
              </div>

              <div class="text-sm text-gray-500 whitespace-nowrap">
                <span :class="wordCount > 2000 ? 'text-red-500 font-semibold' : 'text-[#EDEDED]'">{{ wordCount }}</span>
                <span class="text-[#7A7A7A]"> / 2000 words</span>
              </div>
            </div>
          </div>

          <!-- RIGHT -->
          <div class="p-6 md:p-8 lg:p-12 bg-[#19192D] rounded-2xl flex flex-col">
            
            <div class="mb-6 md:mb-8">
              <h2 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-[#EDEDED] mb-3 md:mb-4">Rewritten content will appear here</h2>
              <p class="text-base md:text-lg text-[#7A7A7A]">Your content will be rewritten in seconds by our Content AI</p>
            </div>

            <div class="flex-1 mb-6 md:mb-8">
              <div class="w-full h-full min-h-[200px] md:min-h-[250px]">
                <div v-if="isLoading" class="flex items-center justify-center h-full">
                  <div class="flex flex-col items-center gap-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                    <p class="text-gray-500 text-sm md:text-base">Rewriting your content...</p>
                  </div>
                </div>

                <div v-else-if="outputText" class="text-[#E2E2E2] leading-relaxed text-base md:text-lg whitespace-pre-line">
                  {{ outputText }}
                </div>

                <div v-else class="h-full"><!-- empty state --></div>
              </div>
            </div>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mt-auto">
              <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 md:gap-4">
                <button
                  v-if="outputText && !isLoading"
                  @click="copyOutput"
                  class="flex items-center gap-2 px-4 md:px-6 py-2.5 md:py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors text-sm md:text-base whitespace-nowrap"
                >
                  <i class="fas fa-copy text-sm"></i>
                  <span>{{ copyButtonText }}</span>
                </button>
                <button
                  v-if="outputText && !isLoading"
                  @click="downloadOutput"
                  class="flex items-center gap-2 px-4 md:px-6 py-2.5 md:py-3 bg-teal-500 hover:bg-teal-600 text-white rounded-lg font-medium transition-colors text-sm md:text-base whitespace-nowrap"
                >
                  <i class="fas fa-download text-sm"></i><span>Download</span>
                </button>
              </div>

              <div class="text-sm text-gray-500 whitespace-nowrap">
                <span class="text-[#EDEDED]">{{ outputWordCount }}</span>
                <span class="text-[#EDEDED]"> words</span>
              </div>
            </div>
          </div>
          <!-- /RIGHT -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import { useAuthStore } from '../../../store/auth'

export default {
  name: 'ContentRewriterTool',
  data() {
    return {
      inputText: '',
      outputText: '',
      wordCount: 0,
      outputWordCount: 0,
      isLoading: false,
      copyButtonText: 'Copy to Clipboard',
      quotaUsed: 0,
      quotaTotal: '100K',
      showSettings: false,
      settings: { tone: 'Professional', language: 'English (US)', pov: 'First person' },
      showToneMenu: false,
      tonePresets: ['Casual', 'Professional', 'Funny', 'Angry'],
      extraTones: [
        'Excited', 'Witty', 'Sarcastic', 'Feminine', 'Masculine',
        'Bold', 'Dramatic', 'Grumpy', 'Secretive'
      ],
      languageOptions: ['English (US)','English (UK)','Spanish','French','German','Italian','Dutch','Portuguese','Russian','Chinese','Japanese','Korean'],
      povOptions: ['First person','Second person','Third person'],

      isLeftEditorActive: false,

      apiBaseUrl: '/api/content-rewrite',
      isSettingsLoading: false,
      isOptionsLoading: false
    }
  },
  computed: {
    circumference() { return 2 * Math.PI * 10 },
    progressOffset() {
      const totalNumeric = this.quotaTotal === '100K' ? 100000 : parseInt(this.quotaTotal)
      const progress = (this.quotaUsed / totalNumeric) * 100
      return this.circumference - (progress / 100) * this.circumference
    },
    quotaPercentage() {
      const totalNumeric = this.quotaTotal === '100K' ? 100000 : parseInt(this.quotaTotal)
      return Math.round((this.quotaUsed / totalNumeric) * 100)
    }
  },
  methods: {
    activateLeftEditor() {
      if (!this.isLeftEditorActive) {
        this.isLeftEditorActive = true
        this.$nextTick(() => this.$refs.leftInput && this.$refs.leftInput.focus())
      }
    },

    updateWordCount() {
      if (!this.inputText.trim()) { this.wordCount = 0; return }
      this.wordCount = this.inputText.trim().split(/\s+/).filter(w => w.length).length
    },
    updateOutputWordCount() {
      if (!this.outputText.trim()) { this.outputWordCount = 0; return }
      this.outputWordCount = this.outputText.trim().split(/\s+/).filter(w => w.length).length
    },

    triggerFileImport() { this.$refs.fileInput.click() },

    async cancelSettings() { 
      this.showSettings = false 
      await this.loadUserSettings()
    },
    
    async updateSettings() { 
      this.isSettingsLoading = true
      try {
        const response = await axios.post(`${this.apiBaseUrl}/settings`, {
          tone_of_voice: this.settings.tone,
          language: this.settings.language,
          point_of_view: this.settings.pov
        }, {
          headers: {
            'Authorization': `Bearer ${this.getAuthToken()}`,
            'Accept': 'application/json'
          }
        })

        const result = response.data
        if (result.success) {
          this.showSettings = false
          if (window.Swal) window.Swal.fire('Success', 'Settings updated successfully', 'success')
        } else {
          if (window.Swal) window.Swal.fire('Error', result.message || 'Failed to update settings', 'error')
        }
      } catch (e) {
        console.error('Update settings error:', e)
        if (window.Swal) window.Swal.fire('Error', 'Failed to update settings. Please try again.', 'error')
      } finally {
        this.isSettingsLoading = false
      }
    },

    handleFileImport(e) {
      const file = e.target.files[0]
      if (file && file.type === 'text/plain') {
        const reader = new FileReader()
        reader.onload = (ev) => { this.inputText = ev.target.result; this.updateWordCount(); this.activateLeftEditor() }
        reader.readAsText(file)
      } else { 
        if (window.Swal) window.Swal.fire('Invalid File', 'Please select a valid text file (.txt)', 'warning')
      }
      e.target.value = ''
    },

    // --- NEW: ensures the very first non-space character is uppercased ---
    capitalizeFirst(text) {
      if (!text) return text;
      const i = text.search(/\S/); // first non-space char
      if (i === -1) return text;   // all whitespace
      return text.slice(0, i) + text[i].toUpperCase() + text.slice(i + 1);
    },
    // (Optional) Use this instead if you want every sentence capitalized:
    // capitalizeSentences(text) {
    //   if (!text) return text;
    //   return text.replace(/(^|[.!?]\s+)([a-z])/g, (m, p1, p2) => p1 + p2.toUpperCase());
    // },

    async rewriteContent() {
      if (!this.inputText.trim()) return
      if (this.wordCount > 2000) { 
        if (window.Swal) window.Swal.fire('Word Limit Exceeded', 'Content exceeds 2000 words limit. Please shorten your text.', 'warning')
        return 
      }

      this.isLoading = true
      this.outputText = ''
      this.outputWordCount = 0

      try {
        const response = await axios.post(`${this.apiBaseUrl}/rewrite`, {
          content: this.inputText.trim(),
          business_context: (() => {
            const auth = useAuthStore()
            const user = auth?.user || {}
            const kg = user?.knowledge_graph || {}
            return {
              phone: user?.phone || null,
              business_name: user?.business_name || null,
              address: user?.business_address || null,
             
            }
          })()
        }, {
          headers: {
            'Authorization': `Bearer ${this.getAuthToken()}`,
            'Accept': 'application/json'
          }
        })

        const result = response.data

        if (result.success) {
          let rewritten = result.data.rewritten_content || ''
          // Enforce capitalized first letter:
          rewritten = this.capitalizeFirst(rewritten)
          // If you prefer sentence-wise: rewritten = this.capitalizeSentences(rewritten)

          this.outputText = rewritten
          this.updateOutputWordCount()
          this.updateQuotaUsage()
        } else {
          if (window.Swal) window.Swal.fire('Error', result.message || 'Failed to rewrite content. Please try again.', 'error')
        }
      } catch (e) {
        console.error('Rewrite API Error:', e)
        
        // Handle specific validation errors
        if (e.response && e.response.data && e.response.data.errors) {
          const errors = e.response.data.errors
          if (errors.content && errors.content[0]) {
            if (window.Swal) window.Swal.fire('Validation Error', errors.content[0], 'warning')
          } else {
            if (window.Swal) window.Swal.fire('Error', e.response.data.message || 'Failed to rewrite content. Please try again.', 'error')
          }
        } else {
          if (window.Swal) window.Swal.fire('Error', 'Failed to rewrite content. Please try again.', 'error')
        }
      } finally {
        this.isLoading = false
      }
    },

    async copyOutput() {
      try {
        await navigator.clipboard.writeText(this.outputText)
        this.copyButtonText = 'Copied!'
        setTimeout(() => this.copyButtonText = 'Copy to Clipboard', 2000)
      } catch (e) {
        const ta = document.createElement('textarea'); ta.value = this.outputText
        document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta)
        this.copyButtonText = 'Copied!'; setTimeout(() => this.copyButtonText = 'Copy to Clipboard', 2000)
      }
    },

    downloadOutput() {
      const blob = new Blob([this.outputText], { type: 'text/plain' })
      const url = window.URL.createObjectURL(blob)
      const link = document.createElement('a'); link.href = url; link.download = 'rewritten-content.txt'
      document.body.appendChild(link); link.click(); document.body.removeChild(link); window.URL.revokeObjectURL(url)
    },

    clearAll() {
      this.inputText = ''; this.outputText = ''; this.wordCount = 0; this.outputWordCount = 0; this.isLoading = false; this.isLeftEditorActive = false
    },

    updateQuotaUsage() { this.quotaUsed += 1 },
    loadQuotaData() { /* optional persistence */ },

    // API Methods
    async loadUserSettings() {
      try {
        const response = await axios.get(`${this.apiBaseUrl}/settings`, {
          headers: {
            'Authorization': `Bearer ${this.getAuthToken()}`,
            'Accept': 'application/json'
          }
        })

        const result = response.data

        if (result.success) {
          this.settings = {
            tone: result.data.tone_of_voice,
            language: result.data.language,
            pov: result.data.point_of_view
          }
        }
      } catch (e) {
        console.error('Failed to load user settings:', e)
        this.settings = { tone: 'Professional', language: 'English (US)', pov: 'First person' }
      }
    },

    async loadAvailableOptions() {
      this.isOptionsLoading = true
      try {
        const response = await axios.get(`${this.apiBaseUrl}/options`, {
          headers: {
            'Authorization': `Bearer ${this.getAuthToken()}`,
            'Accept': 'application/json'
          }
        })

        const result = response.data

        if (result.success) {
          this.tonePresets = result.data.tones.slice(0, 4)
          this.extraTones = result.data.tones.slice(4)
          this.languageOptions = result.data.languages
          this.povOptions = result.data.point_of_views
        }
      } catch (e) {
        console.error('Failed to load available options:', e)
        this.tonePresets = ['Casual', 'Professional', 'Funny', 'Angry']
        this.extraTones = ['Excited', 'Witty', 'Sarcastic', 'Feminine', 'Masculine', 'Bold', 'Dramatic', 'Grumpy', 'Secretive']
        this.languageOptions = ['English (US)','English (UK)','Spanish','French','German','Italian','Dutch','Portuguese','Russian','Chinese','Japanese','Korean']
        this.povOptions = ['First person','Second person','Third person']
      } finally {
        this.isOptionsLoading = false
      }
    },

    getAuthToken() {
      return localStorage.getItem('token') || ''
    }
  },
  watch: {
    inputText: { handler: 'updateWordCount', immediate: true },
    outputText: { handler: 'updateOutputWordCount', immediate: true }
  },
  async mounted() { 
    this.loadQuotaData()
    await this.loadUserSettings()
    await this.loadAvailableOptions()
  }
}
</script>

<style scoped>
.overflow-y-auto::-webkit-scrollbar{width:6px}
.overflow-y-auto::-webkit-scrollbar-track{background:#f8fafc;border-radius:3px}
.overflow-y-auto::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:3px}
.overflow-y-auto::-webkit-scrollbar-thumb:hover{background:#94a3b8}
.transition-all{transition:all .3s ease-in-out}
textarea:focus {box-shadow: none !important;}

@keyframes spin{to{transform:rotate(360deg)}}
.animate-spin{animation:spin 1s linear infinite}
textarea:focus{outline:none;box-shadow:0 0 0 3px rgba(147,51,234,.1)}
button:hover{transform:translateY(-1px)}
button:active{transform:translateY(0)}
::selection{background-color:rgba(147,51,234,.2);color:inherit}
.whitespace-pre-line{white-space:pre-line}

/* Tablet and mobile responsiveness */
@media (max-width:1023px){
  .grid-cols-1{grid-template-columns:1fr}
  .lg\:grid-cols-2{grid-template-columns:1fr}
  .border-r{border-right:none;border-bottom:1px solid #e5e7eb}
}

/* Enhanced tablet view (768px - 1024px) */
@media (min-width:768px) and (max-width:1024px){
  .min-h-\[600px\]{min-height:500px}
}

/* Mobile adjustments */
@media (max-width:768px){
  .min-h-\[600px\]{min-height:400px}
  button:hover{transform:none}
}
</style>
