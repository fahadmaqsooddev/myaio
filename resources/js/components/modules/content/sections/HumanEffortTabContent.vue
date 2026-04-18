<template>
  <!-- Lists Tab -->
  <div v-if="activeTab === 'lists'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-white">{{ data?.lists?.count || 0 }} Lists</div>
      <div class="text-sm text-gray-300">Structured content elements found</div>
    </div>

    <div v-if="data?.lists?.data?.length">
      <div
        v-for="(list, index) in data.lists.data"
        :key="index"
        class="p-4 border-b border-gray-600 last:border-b-0"
      >
        <div class="flex items-center gap-2 mb-2">
          <span class="text-xs bg-blue-900 text-blue-300 px-2 py-1 rounded">
            {{ (list.type || '').toString().toUpperCase() }}
          </span>
          <span class="text-sm text-gray-300">{{ list.items_count || (list.items?.length || 0) }} items</span>
        </div>

        <div class="text-sm text-gray-300 space-y-1">
          <div
            v-for="(item, itemIndex) in getVisibleItems(list, index)"
            :key="itemIndex"
            class="truncate"
          >
            • {{ item }}
          </div>

          <div v-if="shouldShowToggle(list, index)" class="mt-3 pt-2 border-t border-gray-600">
            <button
              @click="toggleListExpansion(index)"
              class="inline-flex items-center gap-1 text-xs text-blue-400 hover:text-blue-300 font-medium bg-blue-900 hover:bg-blue-800 px-3 py-1.5 rounded-md transition-all duration-200 border border-blue-600 hover:border-blue-500"
            >
              <svg 
                :class="['w-3 h-3 transition-transform duration-200', isListExpanded(index) ? 'rotate-180' : '']"
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
              {{ isListExpanded(index) ? 'Show Less' : `Show All ${list.items.length} items` }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="p-8 text-center text-gray-400">
      No structured lists found
    </div>
  </div>

  <!-- Tables Tab -->
  <div v-if="activeTab === 'tables'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-gray-900">{{ data?.tables?.count || 0 }} Tables</div>
      <div class="text-sm text-gray-600">Structured data tables detected</div>
    </div>

    <div v-if="data?.tables?.data?.length">
      <div
        v-for="(table, index) in data.tables.data"
        :key="index"
        class="p-4 border-b border-gray-600 last:border-b-0"
      >
        <div class="flex items-center gap-2 mb-2">
          <span class="text-sm text-gray-600">{{ table.rows || 0 }} rows</span>
          <span v-if="table.has_header" class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
            HAS HEADER
          </span>
        </div>

        <div v-if="table.caption" class="text-sm text-gray-700 italic">
          {{ table.caption }}
        </div>
      </div>
    </div>

    <div v-else class="p-8 text-center text-gray-400">
      <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
        <path
          fill-rule="evenodd"
          d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
          clip-rule="evenodd"
        />
      </svg>
      No tables found in the content
    </div>
  </div>

  <!-- Images Tab -->
  <div v-if="activeTab === 'images'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-gray-900">{{ data?.images?.count || 0 }} Images</div>
      <div class="text-sm text-gray-600">Visual content elements found</div>
    </div>

    <div v-if="data?.images?.data?.length" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 p-4">
      <div
        v-for="(image, index) in (data.images.data || []).slice(0, 12)"
        :key="index"
        class="relative group"
      >
        <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
          <img
            :src="image.src"
            :alt="image.alt || 'Image'"
            class="w-full h-full object-cover"
            @error="handleImageError"
            loading="lazy"
          />
        </div>

        <div v-if="image.alt" class="mt-1 text-xs text-gray-600 truncate" :title="image.alt">
          {{ image.alt }}
        </div>

        <div v-if="image.has_alt === false" class="absolute top-1 right-1 w-3 h-3 bg-red-500 rounded-full" title="Missing alt text" />
      </div>
    </div>

    <div v-else class="p-8 text-center text-gray-400">
      No images found in the content
    </div>
  </div>

  <!-- Videos Tab -->
  <div v-if="activeTab === 'videos'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-gray-900">{{ data?.videos?.count || 0 }} Videos</div>
      <div class="text-sm text-gray-600">Video content elements found</div>
    </div>

    <div v-if="data?.videos?.data?.length" class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
      <div
        v-for="(video, index) in data.videos.data"
        :key="index"
        class="bg-white rounded-lg overflow-hidden border border-gray-200"
      >
        <div class="aspect-video bg-black">
          <!-- YouTube -->
          <iframe
            v-if="isYouTubeVideo(video.src)"
            :src="getYouTubeEmbedUrl(video.src)"
            class="w-full h-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
            loading="lazy"
          />

          <!-- Vimeo -->
          <iframe
            v-else-if="isVimeoVideo(video.src)"
            :src="getVimeoEmbedUrl(video.src)"
            class="w-full h-full"
            frameborder="0"
            allow="autoplay; fullscreen; picture-in-picture"
            allowfullscreen
            loading="lazy"
          />

          <!-- Fallback -->
          <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
            <div class="text-center">
              <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                  clip-rule="evenodd"
                />
              </svg>
              <p class="text-sm text-gray-500">Video</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="p-8 text-center text-gray-400">
      <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
        <path
          fill-rule="evenodd"
          d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
          clip-rule="evenodd"
        />
      </svg>
      No videos found in the content
    </div>
  </div>

  <!-- Unique Schemas Tab -->
  <div v-if="activeTab === 'schemas'">
    <div class="p-4 bg-gray-700 border-b border-gray-600">
      <div class="text-lg font-bold text-gray-900">{{ data?.unique_schemas?.count || 0 }} Unique schemas</div>
      <div class="text-sm text-gray-600">Structured data markup found</div>
    </div>

    <div v-if="data?.unique_schemas?.data?.length">
      <div
        v-for="(schema, index) in data.unique_schemas.data"
        :key="index"
        class="border-b border-gray-100 last:border-b-0"
      >
        <div class="p-4">
          <div class="bg-gray-50 rounded-lg p-4 font-mono text-sm">
            <pre class="whitespace-pre-wrap text-gray-800 leading-relaxed">
{{ formatRawSchema(schema.raw_json) }}
            </pre>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="p-8 text-center text-gray-400">
      <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
        <path
          fill-rule="evenodd"
          d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"
          clip-rule="evenodd"
        />
      </svg>
      No structured data markup found
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  activeTab: { type: String, default: 'lists' },
  data: { type: Object, default: () => ({}) }
})

// State for managing expanded lists
const expandedLists = ref({})

// Helper functions for list expansion
const getVisibleItems = (list, listIndex) => {
  const items = list.items || []
  const isExpanded = expandedLists.value[listIndex]
  return isExpanded ? items : items.slice(0, 5) // Show 5 items initially instead of 3
}

const shouldShowToggle = (list, listIndex) => {
  const items = list.items || []
  return items.length > 5 // Show toggle if more than 5 items
}

const isListExpanded = (listIndex) => {
  return !!expandedLists.value[listIndex]
}

const toggleListExpansion = (listIndex) => {
  expandedLists.value[listIndex] = !expandedLists.value[listIndex]
}

const handleImageError = (event) => {
  if (event?.target) event.target.style.display = 'none'
}

const isYouTubeVideo = (src) =>
  !!src && (src.includes('youtube.com') || src.includes('youtu.be'))

const getYouTubeEmbedUrl = (src) => {
  if (!src) return ''
  let videoId = ''

  if (src.includes('youtube.com/watch')) {
    const query = src.split('?')[1] || ''
    const urlParams = new URLSearchParams(query)
    videoId = urlParams.get('v') || ''
  } else if (src.includes('youtube.com/embed/')) {
    videoId = (src.split('/embed/')[1] || '').split('?')[0] || ''
  } else if (src.includes('youtu.be/')) {
    videoId = (src.split('youtu.be/')[1] || '').split('?')[0] || ''
  }

  return videoId ? `https://www.youtube.com/embed/${videoId}?rel=0` : src
}

const isVimeoVideo = (src) => !!src && src.includes('vimeo.com')

const getVimeoEmbedUrl = (src) => {
  if (!src) return ''
  const matches = src.match(/vimeo\.com\/(\d+)/)
  const videoId = matches ? matches[1] : ''
  return videoId ? `https://player.vimeo.com/video/${videoId}` : src
}

const formatRawSchema = (rawJson) => {
  if (!rawJson) return 'No schema data'
  try {
    return typeof rawJson === 'string'
      ? JSON.stringify(JSON.parse(rawJson), null, 2)
      : JSON.stringify(rawJson, null, 2)
  } catch (error) {
    console.error('Error formatting schema:', error)
    return 'Error formatting schema data'
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

pre {
  font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
  line-height: 1.4;
  color: #374151;
}
</style>
