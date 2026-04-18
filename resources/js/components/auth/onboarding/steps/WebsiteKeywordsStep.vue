<template>
  <div class="space-y-6">
    <!-- Website URL Input -->
    <div>
      <label class="block text-white text-md font-medium mb-2">Website URL</label>
      <div class="flex gap-4">
        <input
          :value="websiteUrl"
          @input="handleUrlInput"
          type="url"
          readonly
          placeholder="https://example.com"
          class="flex-1 input-field px-4 py-3 bg-gray-900/80 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
        />
        
        <!-- Country Selector -->
        <div class="relative">
          <button
            type="button"
            class="flex items-center gap-2 px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white hover:bg-gray-700 transition-colors"
          >
            <img
              :src="currentCountry?.flag"
              :alt="selectedCountry"
              class="w-6 h-4 object-cover rounded"
            />
            <span>{{ selectedCountry }}</span>
          </button>
        </div>
      </div>
      <h1 class="text-white text-xl font-bold mt-3">Everything You Need to Win at SEO — in One Place:</h1>
      <div class="grid grid-cols-3 gap-3 mt-3">
  <div
    v-for="feature in features"
    :key="feature"
    class="flex items-center gap-3"
  >
    <span class="text-green-400">✔</span>
    <span class="text-gray-300 text-sm">{{ feature }}</span>
  </div>
</div>
    </div>

    <!-- Keywords Research Component -->
    <KeywordResearch
      v-if="websiteUrl"
      :website-url="websiteUrl"
      :selected-keywords="selectedKeywords"
      :max-keywords="5"
      api-key="dataforseo"
      type="website"
      @update:selected="handleKeywordsUpdate"
      @max-reached="$emit('max-keywords-reached', $event)"
      @keyword-removed="$emit('keyword-removed', $event)"
      @keywords-cleared="$emit('keywords-cleared', $event)"
    />

 
  </div>
</template>

<script>
import { computed,ref } from "vue"
import KeywordResearch from "../../KeywordResearch.vue"

export default {
  name: "WebsiteKeywordsStep",
  components: { KeywordResearch },
  props: {
    websiteUrl: { type: String, default: "" },
    selectedCountry: { type: String, default: "United States" },
    countries: { type: Array, default: () => [] },
    selectedKeywords: { type: Array, default: () => [] },
  },
  emits: ["update:websiteUrl", "update:selectedCountry", "keywords-update", "max-keywords-reached", "keyword-removed", "keywords-cleared"],
  setup(props, { emit }) {
    const currentCountry = computed(() => {
      return props.countries.find(c => c.name === props.selectedCountry) || props.countries[0]
    })

    const handleUrlInput = (event) => {
      emit('update:websiteUrl', event.target.value)
    }

    const handleKeywordsUpdate = (keywords) => {
      emit('keywords-update', keywords)
    }

    const removeKeyword = (keyword) => {
      const updated = props.selectedKeywords.filter(k => k.term !== keyword.term)
      emit('keywords-update', updated)
    }
const features = ref([
 "MY AIO SEO Autopilot",
      "One-click site health audits",
      "Keyword tracking that never misses a beat",
      "Competitor benchmarking",
      "Weekly keyword updates that keep you on top",
      "Intelligent keyword insights, powered by AI",
      "SEO-ready content crafted automatically",
      "Clean, shareable performance reports",
])

    // KeywordResearch component handles fetching keywords via its own watcher on websiteUrl prop

    return {
      currentCountry,
      handleUrlInput,
      handleKeywordsUpdate,
      removeKeyword,
      features
    }
  },
}
</script>