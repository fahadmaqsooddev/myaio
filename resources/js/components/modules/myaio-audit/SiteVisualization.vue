<template>
  <!-- Header and Tabs outside container -->
   <div class="bg-[#0B0B1F]">
  <div class="px-4 ">
    <div class="mb-4">
      <h1 class="text-xl font-bold text-white mb-1">Site Visualization</h1>
      <div class="text-gray-400 text-sm">
        <span v-if="isLoading">Loading...</span>
        <span v-else>{{ filteredCount }} pages crawled</span>
        <span v-if="error" class="text-red-400 ml-2">Error: {{ error }}</span>
      </div>
    </div>

    <!-- Compact Tabs -->
    <div class="flex gap-1">
      <button
        v-for="tab in tabs"
        :key="tab"
        @click="activeTab = tab"
        :class="[
          'px-2 py-2 text-sm rounded transition-all',
          activeTab === tab ? 'bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-white' : 'text-gray-300 hover:bg-gray-700'
        ]"
      >
        {{ tab }}
      </button>
    </div>
  </div>

  <div class="  pl-5">
      <!-- Search -->
      <div class="relative mb-4">
      </div>
    <div class="flex h-screen mt-2 ">
      
    <!-- Compact Left Controls Panel -->
    <div v-if="activeTab === '3D Crawl Diagram'" class="sidebar-panel bg-[#19192D] p-4 overflow-y-auto border-r border-gray-700">
    

      <!-- Fix nodes on drag -->
      <div class="flex items-center gap-3 mb-4">
        <div 
          @click="fixNodesOnDrag = !fixNodesOnDrag"
          :class="['w-4 h-4 border rounded cursor-pointer flex items-center justify-center text-xs',
                   fixNodesOnDrag ? 'bg-blue-500 border-blue-600 text-white' : 'border-gray-500 bg-gray-700']"
        >
          <span v-if="fixNodesOnDrag">✓</span>
        </div>
        <label class="text-sm text-gray-300 cursor-pointer" @click="fixNodesOnDrag = !fixNodesOnDrag">
          Fix nodes on drag
        </label>
      </div>

      <!-- Size by -->
      <div class="mb-4">
        <label class="block text-sm text-gray-300 mb-2">Size by</label>
        <select 
          v-model="sizeBy" 
          class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-300 text-sm focus:outline-none focus:border-blue-500"
        >
          <option value="depth">Depth</option>
          <option value="pageSize">Page Size</option>
          <option value="links">Links</option>
        </select>
      </div>

      <!-- Compact Sliders -->
      <div class="space-y-4">
        <!-- Max Depth -->
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300 min-w-0 flex-1">Max Depth</label>
          <div class="flex items-center gap-3 flex-1">
            <input 
              v-model.number="maxDepth" 
              type="range" 
              min="0" 
              max="10" 
              class="flex-1 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)]" 
            />
            <span class="text-sm text-gray-400 w-6 text-right">{{ maxDepth }}</span>
          </div>
        </div>

        <!-- Node size -->
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300 min-w-0 flex-1">Node size</label>
          <div class="flex items-center gap-3 flex-1">
            <input 
              v-model.number="nodeSize" 
              type="range" 
              min="1" 
              max="6" 
              class="flex-1 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)]" 
            />
            <span class="text-sm text-gray-400 w-6 text-right">{{ nodeSize }}</span>
          </div>
        </div>

        <!-- Link width -->
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300 min-w-0 flex-1">Link width</label>
          <div class="flex items-center gap-3 flex-1">
            <input 
              v-model.number="linkWidth" 
              type="range" 
              min="1" 
              max="10" 
              class="flex-1 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)]" 
            />
            <span class="text-sm text-gray-400 w-6 text-right">{{ linkWidth }}</span>
          </div>
        </div>

        <!-- Link Length -->
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300 min-w-0 flex-1">Link Length</label>
          <div class="flex items-center gap-3 flex-1">
            <input 
              v-model.number="linkLength" 
              type="range" 
              min="1" 
              max="200" 
              class="flex-1 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)]" 
            />
            <span class="text-sm text-gray-400 w-6 text-right">{{ linkLength }}</span>
          </div>
        </div>

        <!-- Link opacity -->
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300 min-w-0 flex-1">Link opacity</label>
          <div class="flex items-center gap-3 flex-1">
            <input 
              v-model.number="linkOpacity" 
              type="range" 
              min="0" 
              max="1" 
              step="0.1" 
              class="flex-1 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)]" 
            />
            <span class="text-sm text-gray-400 w-6 text-right">{{ linkOpacity.toFixed(1) }}</span>
          </div>
        </div>
      </div>

      <!-- Compact Color Controls -->
      <!-- <div class="space-y-3 mt-6">
        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300">Link Colour</label>
          <div class="flex items-center gap-2">
            <input 
              v-model="linkColor" 
              type="color" 
              class="w-8 h-6 rounded border border-gray-600" 
            />
            <span class="text-xs text-gray-400 font-mono">{{ linkColor }}</span>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300">Node colour</label>
          <div class="flex items-center gap-2">
            <input 
              v-model="nodeColor" 
              type="color" 
              class="w-8 h-6 rounded border border-gray-600" 
            />
            <span class="text-xs text-gray-400 font-mono">{{ nodeColor }}</span>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <label class="text-sm text-gray-300">Non-indexable Node</label>
          <div class="flex items-center gap-2">
            <input 
              v-model="nonIndexableColor" 
              type="color" 
              class="w-8 h-6 rounded border border-gray-600" 
            />
            <span class="text-xs text-gray-400 font-mono">{{ nonIndexableColor }}</span>
          </div>
        </div>
      </div> -->

      <!-- Actions -->
      <div class="flex gap-2 mt-6 pt-4 border-t border-gray-700">
        <button 
          @click="zoomToFit" 
          class="flex-1 flex items-center justify-center gap-2 px-3 py-2 bg-gray-700 hover:bg-gray-600 rounded text-gray-300 text-sm transition-colors"
        >
          <span>📐</span> Zoom to fit
        </button>
        <button 
          @click="resetView" 
          class="flex-1 flex items-center justify-center gap-2 px-3 py-2 bg-gray-700 hover:bg-gray-600 rounded text-gray-300 text-sm transition-colors"
        >
          <span>🔄</span> Reset
        </button>
      </div>
    </div>

    <!-- Right Visualization Area -->
    <div class="flex-1 relative bg-[#16162A] overflow-hidden p-2 rounded" ref="vizRoot" @mousemove="onMouseMove">
      <!-- Controls for tree diagram -->
    <!-- Controls for tree diagram -->
<div v-if="activeTab === 'Tree Diagram'" class="absolute top-4 left-4 flex items-center gap-4 z-20">
  <!-- Fix tree position toggle -->
 
  
  <div class="flex items-center gap-2 bg-[#16162A] px-3 py-1 rounded border border-gray-600">
    <label class="text-sm text-gray-300">Direction:</label>
    <select 
      v-model="treeDirection" 
      class="bg-gray-700 border border-gray-600 rounded px-2 py-1 text-gray-300 text-sm"
    >
      <option value="horizontal">Horizontal</option>
      <option value="vertical">Vertical</option>
    </select>
  </div>
</div>

      <div class="absolute top-4 right-4 z-10">
        <div v-if="activeTab === '3D Crawl Diagram'" class="text-gray-400 text-sm mb-3">
          Scroll to zoom, drag to move.
        </div>
        <div v-else-if="activeTab === 'Tree Diagram'" class="text-gray-400 text-sm mb-3">
          Scroll to zoom, drag to pan.
        </div>
        <div v-else class="text-gray-400 text-sm mb-3">
          Node cluster visualization.
        </div>
        
        <!-- SEO Health Legend -->
        <div v-if="activeTab === '3D Crawl Diagram'" class="bg-[#16162A] backdrop-blur-sm border border-gray-600 rounded-lg p-3">
          <div class="text-xs font-medium text-gray-300 mb-2">SEO Health Status</div>
          <div class="space-y-1 text-xs">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 bg-green-500 rounded-full"></div>
              <span class="text-gray-300">All 4 checks pass</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
              <span class="text-gray-300">2-3 checks pass</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 bg-red-500 rounded-full"></div>
              <span class="text-gray-300">0-1 checks pass</span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- 3D Visualization Container -->
      <div v-if="activeTab === '3D Crawl Diagram'" ref="canvasContainer" class="scene-container relative bg-[#16162A] w-full h-full "></div>
      
      <!-- Tree Diagram Container (Canvas) -->
      <div v-else-if="activeTab === 'Tree Diagram'" ref="treeContainer" class="w-full h-full overflow-hidden bg-[#16162A] relative">
        <div v-if="!treeData" class="flex items-center justify-center h-full">
          <div class="text-gray-400 text-center">
            <div class="text-4xl mb-4">🌳</div>
            <div class="text-xl">No Tree Data Available</div>
            <div class="text-sm mt-2">Check if nodes have proper depth values</div>
          </div>
        </div>

        <canvas 
          v-else
          ref="treeCanvas"
          class="w-full h-full"
          style="cursor: default; user-select: none;"
          @mousedown="handleTreeMouseDown"
          @mousemove="handleTreeMouseMove"
          @mouseup="handleTreeMouseUp"
          @mouseleave="handleTreeMouseUp"
          @wheel="handleTreeWheel"
        ></canvas>
      </div>
      
      <!-- Node Cluster Container (placeholder) -->
      <div v-else class="flex items-center justify-center h-full">
        <div class="text-gray-500 text-center">
          <div class="text-4xl mb-4">🔗</div>
          <div class="text-xl">Node Cluster Diagram</div>
          <div class="text-sm mt-2">Coming soon...</div>
        </div>
      </div>

      <!-- Enhanced Hover tooltip -->
      <div
        v-if="hoveredNode"
        class="absolute pointer-events-none px-4 py-3 rounded-lg text-sm text-gray-100 bg-[#131327] border border-gray-600 backdrop-blur-sm max-w-sm"
        :style="{ left: mouse.x + 12 + 'px', top: mouse.y + 12 + 'px', zIndex: 9999 }"
      >
        <div class="font-semibold text-blue-300 mb-1">{{ hoveredNode.title || hoveredNode.id }}</div>
        <div v-if="hoveredNode.url" class="opacity-80 text-xs mb-1 break-all">{{ hoveredNode.url }}</div>
        <div v-if="hoveredNode.h1" class="opacity-90 text-xs mb-1 font-medium">H1: {{ hoveredNode.h1 }}</div>
        <div v-if="hoveredNode.h2 && hoveredNode.h2.length > 0" class="opacity-80 text-xs mb-1">
          <div class="font-medium">H2 Tags ({{ hoveredNode.h2.length }}):</div>
          <div class="max-h-20 overflow-y-auto">
            <div v-for="(h2, idx) in hoveredNode.h2.slice(0, 3)" :key="idx" class="truncate">• {{ h2 }}</div>
            <div v-if="hoveredNode.h2.length > 3" class="text-gray-400">... and {{ hoveredNode.h2.length - 3 }} more</div>
          </div>
        </div>
        
        <!-- SEO Health Status -->
        <div v-if="hoveredNode.seoScore !== undefined" class="border-t border-gray-600 pt-2 mt-2">
          <div class="flex items-center gap-2 mb-1">
            <div class="font-medium">SEO Health:</div>
            <div 
              :class="[
                'px-2 py-1 rounded text-xs font-medium',
                hoveredNode.seoStatus === 'green' ? 'bg-green-600 text-white' :
                hoveredNode.seoStatus === 'yellow' ? 'bg-yellow-600 text-white' :
                'bg-red-600 text-white'
              ]"
            >
              {{ hoveredNode.seoScore }}/{{ hoveredNode.seoTotal }}
            </div>
          </div>
          <div class="text-xs space-y-1">
            <div :class="hoveredNode.slug_defined ? 'text-green-400' : 'text-red-400'">
              ✓ Slug Defined: {{ hoveredNode.slug_defined ? 'Yes' : 'No' }}
            </div>
            <div :class="hoveredNode.in_sitemap ? 'text-green-400' : 'text-red-400'">
              ✓ In Sitemap: {{ hoveredNode.in_sitemap ? 'Yes' : 'No' }}
            </div>
            <div :class="hoveredNode.redirects_to_https ? 'text-green-400' : 'text-red-400'">
              ✓ HTTPS Redirect: {{ hoveredNode.redirects_to_https ? 'Yes' : 'No' }}
            </div>
            <div v-if="hoveredNode.robots_txt_checks" :class="Object.values(hoveredNode.robots_txt_checks).every(c => c) ? 'text-green-400' : 'text-red-400'">
              ✓ Robots.txt: {{ Object.values(hoveredNode.robots_txt_checks).every(c => c) ? 'All Pass' : 'Some Fail' }}
            </div>
          </div>
        </div>

        <div class="opacity-80 text-xs border-t border-gray-600 pt-1 mt-1">
          Depth: {{ hoveredNode.depth ?? 0 }} • Indexable: {{ hoveredNode.indexable !== false ? 'Yes' : 'No' }}<br>
          Links: {{ degreeMap.get(hoveredNode.id) ?? 0 }} • Page size: {{ hoveredNode.pageSize?.toFixed(0) ?? '—' }}
        </div>
      </div>
    </div>
    </div>
  </div>
  </div>
</template>

<script>
import ForceGraph3D from '3d-force-graph'
import * as THREE from 'three'
import { useAuthStore } from '../../../store/auth'
import { storeToRefs } from 'pinia'

export default {
  name: 'SiteVisualization',
   setup() {
    const authStore = useAuthStore()
    const { user } = storeToRefs(authStore)
    
    return {
      authStore,
      user
    }
  },
  data() {
    return {
      tabs: ['3D Crawl Diagram', 'Tree Diagram'],
      activeTab: '3D Crawl Diagram',
      searchKeywords: '',

      // Controls
      fixNodesOnDrag: false,
      sizeBy: 'depth',
      maxDepth: 1,  
      nodeSize: 3,
      linkWidth: 1,
      linkLength: 55,
      linkOpacity: 1,

      // Tree diagram controls - DEFAULT TO HORIZONTAL
      treeDirection: 'horizontal',
      showUrlPaths: false,

      // Canvas controls
      canvasTransform: { x: 50, y: 300, scale: 1 },
      isDragging: false,
      dragStart: { x: 0, y: 0 },
      canvasNodes: new Map(),

      // Colors
      linkColor: '#bdb7b7',
      nodeColor: '#7323be',
      nonIndexableColor: '#ff3333',

      // API data
      rawData: { nodes: [], links: [] },
      isLoading: false,
      error: null,

      // 3D graph
      fg: null,

      // Hover
      hoveredNode: null,
      mouse: { x: 0, y: 0 },

      // Internal canvas refs
      _treeCtx: null,
      _dpi: window.devicePixelRatio || 1,

      
      apiEndpoint: '/wp-json/myaio/v1/page-depth'
    }
  },

  computed: {
     baseUrl() {
      return this.user?.project_url || 'https://demo2.myaiosamplewebs.com' 
    },
    degreeMap() {
      const m = new Map()
      const g = this.filteredGraph
      g.nodes.forEach(n => m.set(n.id, 0))
      g.links.forEach(l => {
        m.set(l.source, (m.get(l.source) || 0) + 1)
        m.set(l.target, (m.get(l.target) || 0) + 1)
      })
      return m
    },

    filteredGraph() {
      const kw = (this.searchKeywords || '').toLowerCase().trim()
      const nodes = this.rawData.nodes.filter(n => {
        const within = (n.depth ?? 0) <= this.maxDepth
        const match = !kw || (n.id?.toLowerCase().includes(kw)) || 
                            (n.url?.toLowerCase().includes(kw)) || 
                            (n.title?.toLowerCase().includes(kw))
        return within && match
      })
      const allow = new Set(nodes.map(n => n.id))
      const links = this.rawData.links.filter(l => allow.has(l.source) && allow.has(l.target))
      return { nodes: nodes.map(n => ({ ...n })), links: links.map(l => ({ ...l })) }
    },

    filteredCount() {
      return this.filteredGraph.nodes.length
    },

    treeData() {
      const nodes = this.filteredGraph.nodes
      const links = this.filteredGraph.links
      const root = nodes.find(n => n.depth === 0) || nodes[0]
      if (!root) return null

      const nodeMap = new Map(nodes.map(n => [n.id, { ...n, children: [] }]))
      links.forEach(link => {
        const parent = nodeMap.get(link.source)
        const child = nodeMap.get(link.target)
        if (parent && child && (parent.depth ?? 0) <= (child.depth ?? 0)) parent.children.push(child)
      })
      return nodeMap.get(root.id)
    }
  },

  watch: {
    filteredGraph: {
      deep: true,
      handler() {
        if (this.fg) {
          this.fg.graphData(this.filteredGraph)
          this.fg.d3ReheatSimulation()
        }
        if (this.activeTab === 'Tree Diagram') this.$nextTick(this.initTreeDiagram)
      }
    },

    activeTab(newTab) {
      this.$nextTick(() => {
        if (newTab === '3D Crawl Diagram') this.initGraph()
        else if (newTab === 'Tree Diagram') this.initTreeDiagram()
      })
    },

    maxDepth() {
      this.fetchSiteData(this.maxDepth)
    },

    // FIXED: Only trigger tree updates when Tree Diagram is active
    nodeSize() {
      if (this.activeTab === 'Tree Diagram') {
        this.$nextTick(this.initTreeDiagram)
      } else if (this.fg && this.activeTab === '3D Crawl Diagram') {
        // Update 3D graph node sizes
        this.fg.nodeThreeObject(this.createNodeObject.bind(this))
      }
    },

    sizeBy() {
      if (this.activeTab === 'Tree Diagram') {
        this.$nextTick(this.initTreeDiagram)
      } else if (this.fg && this.activeTab === '3D Crawl Diagram') {
        // Update 3D graph node sizes
        this.fg.nodeThreeObject(this.createNodeObject.bind(this))
      }
    },

    treeData: {
      deep: true,
      handler() {
        if (this.activeTab === 'Tree Diagram') this.$nextTick(this.initTreeDiagram)
      }
    },

    treeDirection() {
      if (this.activeTab === 'Tree Diagram') this.$nextTick(this.initTreeDiagram)
    },

    showUrlPaths() {
      if (this.activeTab === 'Tree Diagram') this.$nextTick(this.drawTree)
    },

    // FIXED: Only apply to 3D graph when 3D tab is active
    linkWidth(val) { 
      if (this.fg && this.activeTab === '3D Crawl Diagram') {
        this.fg.linkWidth(() => val)
      }
    },
    
    // FIXED: Only apply to 3D graph - never affects tree diagram
    linkOpacity(val) { 
      if (this.fg && this.activeTab === '3D Crawl Diagram') {
        this.fg.linkOpacity(() => val)
      }
      // Removed tree diagram update - link opacity should not affect tree
    },
    
    // linkColor(val) { 
    //   if (this.fg && this.activeTab === '3d crawl diagram') {
    //     this.fg.linkColor(() => val)
    //   }
    //   if (this.activeTab === 'Tree Diagram') {
    //     this.$nextTick(this.drawTree)
    //   }
    // },
    
  linkLength() {
  if (!this.fg || this.activeTab !== '3D Crawl Diagram') return
  
  // Update with proper ID handling - REVERSED: Green furthest, Red closest
  this.fg.d3Force('link')
    .distance((link) => {
      const sourceId = typeof link.source === 'object' ? link.source.id : link.source
      const targetId = typeof link.target === 'object' ? link.target.id : link.target
      const targetNode = this.filteredGraph.nodes.find(n => n.id === targetId)
      
      if (targetNode && targetNode.seoStatus) {
        const baseDistance = this.linkLength
        switch (targetNode.seoStatus) {
          case 'green': return baseDistance * 1.8   // Longest - furthest (best SEO)
          case 'yellow': return baseDistance * 1.2  // Medium
          case 'red': return baseDistance * 0.8     // Shortest - closest (worst SEO)
          default: return baseDistance
        }
      }
      return this.linkLength
    })
    .strength(0.5)
  
  this.fg.d3ReheatSimulation()
  this.fg.d3AlphaDecay(0.02)
},
    // node visuals
    nodeColor() { 
      if (this.activeTab === 'Tree Diagram') {
        this.$nextTick(this.drawTree)
      } else if (this.fg && this.activeTab === '3D Crawl Diagram') {
        this.fg.nodeThreeObject(this.createNodeObject.bind(this))
      }
    },
    
    nonIndexableColor() { 
      if (this.activeTab === 'Tree Diagram') {
        this.$nextTick(this.drawTree)
      } else if (this.fg && this.activeTab === '3D Crawl Diagram') {
        this.fg.nodeThreeObject(this.createNodeObject.bind(this))
      }
    }
  },

  async mounted() {
    await this.fetchSiteData(this.maxDepth)
    this.$nextTick(() => {
      if (this.activeTab === '3D Crawl Diagram') this.initGraph()
      else if (this.activeTab === 'Tree Diagram') this.initTreeDiagram()
    })
    window.addEventListener('resize', this.handleResize, { passive: true })
  },

  beforeUnmount() {
    if (this.fg && this.fg._destructor) this.fg._destructor()
    window.removeEventListener('resize', this.handleResize)
  },

  methods: {
    // Fetch data from API
    async fetchSiteData(depth = 1) {
      this.isLoading = true
      this.error = null
      
      try {
        const response = await fetch(`${this.baseUrl}${this.apiEndpoint}?depth=${depth}`)

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`)
        }

        const data = await response.json()
        
        // Transform API data to our format
        const transformedData = this.transformApiData(data)
        this.rawData = transformedData
        
      } catch (err) {
        console.error('Error fetching data:', err)
        this.error = err.message
        // Fallback to demo data on error
        this.rawData = this.buildDemoData()
      } finally {
        this.isLoading = false
      }
    },

    // Calculate SEO health score based on the 4 key checkpoints
    calculateSEOScore(item) {
      let score = 0
      let totalChecks = 4
      
      // Check 1: slug_defined
      if (item.slug_defined === true) score++
      
      // Check 2: in_sitemap  
      if (item.in_sitemap === true) score++
      
      // Check 3: redirects_to_https
      if (item.redirects_to_https === true) score++
      
      // Check 4: robots_txt_checks (all should be true for full score)
      if (item.robots_txt_checks) {
        const robotsChecks = Object.values(item.robots_txt_checks)
        const allRobotsPass = robotsChecks.every(check => check === true)
        if (allRobotsPass) score++
      }
      
      return { score, total: totalChecks }
    },

    // Get SEO status based on score
    getSEOStatus(score, total) {
      const percentage = score / total
      if (percentage === 1) return 'green'      // All checks pass
      if (percentage >= 0.5) return 'yellow'   // 50% or more pass
      return 'red'                             // Less than 50% pass
    },

    // Transform API response to our node/link format
    transformApiData(apiResponse) {
      if (!apiResponse || !apiResponse.results) {
        return { nodes: [], links: [] }
      }

      const nodes = []
      const links = []
      
      // Group nodes by depth for proper linking
      const nodesByDepth = new Map()
      
      // Process all nodes first
      apiResponse.results.forEach((item, index) => {
        const nodeId = item.title?.toLowerCase().replace(/\s+/g, '-') || `page-${index}`
        const seoData = this.calculateSEOScore(item)
        const seoStatus = this.getSEOStatus(seoData.score, seoData.total)
        const apiDepth = item.depth || 1
        
        // Use API depth directly
        const node = {
          id: nodeId,
          url: item.url,
          title: item.title,
          h1: item.h1,
          h2: item.h2,
          depth: apiDepth,
          indexable: item.indexable !== false,
          pageSize: Math.random() * 40 + 10,
          seoScore: seoData.score,
          seoTotal: seoData.total,
          seoStatus: seoStatus,
          slug_defined: item.slug_defined,
          in_sitemap: item.in_sitemap,
          redirects_to_https: item.redirects_to_https,
          robots_txt_checks: item.robots_txt_checks
        }
        
        nodes.push(node)
        
        // Group by depth for linking
        if (!nodesByDepth.has(apiDepth)) {
          nodesByDepth.set(apiDepth, [])
        }
        nodesByDepth.get(apiDepth).push(node)
      })
      
      // Create links between depth levels
      const depths = Array.from(nodesByDepth.keys()).sort((a, b) => a - b)
      
      for (let i = 0; i < depths.length - 1; i++) {
        const currentDepth = depths[i]
        const nextDepth = depths[i + 1]
        
        const currentLevelNodes = nodesByDepth.get(currentDepth)
        const nextLevelNodes = nodesByDepth.get(nextDepth)
        
    
        if (currentLevelNodes.length > 0) {
          const parentNode = currentLevelNodes[0] // Connect to first node of current level
          
          nextLevelNodes.forEach(childNode => {
            links.push({
              source: parentNode.id,
              target: childNode.id
            })
          })
        }
      }
      
      // If no depth 0 node exists, create a virtual root
      if (!nodesByDepth.has(0) && nodes.length > 0) {
        const homeNode = nodes.find(n => n.title === 'Home') || nodes[0]
        homeNode.depth = 0
        homeNode.id = 'home'
        
        // Connect all depth 1 nodes to home
        const depth1Nodes = nodesByDepth.get(1) || []
        depth1Nodes.forEach(node => {
          if (node.id !== 'home') {
            links.push({
              source: 'home',
              target: node.id
            })
          }
        })
      }

      return { nodes, links }
    },

    onMouseMove(e) {
      const root = this.$refs.vizRoot?.getBoundingClientRect()
      if (root) {
        this.mouse.x = e.clientX - root.left
        this.mouse.y = e.clientY - root.top
      }
    },

    /* --------------------------- 3D Graph Setup --------------------------- */
    initGraph() {
      const container = this.$refs.canvasContainer
      if (!container) {
        console.error('Canvas container not found')
        return
      }
      try {
        this.fg = ForceGraph3D()(container)
          .backgroundColor('#16162A')
          .graphData(this.filteredGraph)
          .nodeRelSize(1)
          .nodeThreeObject(this.createNodeObject.bind(this))
          .nodeThreeObjectExtend(true)
          .linkColor(() => this.linkColor)
          .linkOpacity(() => this.linkOpacity)
          .linkWidth(() => this.linkWidth)
          .onNodeHover((node, prevNode) => {
            if (prevNode && prevNode.__threeObj) prevNode.__threeObj.scale.set(1, 1, 1)
            this.hoveredNode = node || null
            if (node && node.__threeObj) node.__threeObj.scale.set(1.15, 1.15, 1.15)
          })

     // Set link distance with proper ID handling - Green furthest, Red closest
this.fg.d3Force('link')
  .distance((link) => {
    const sourceId = typeof link.source === 'object' ? link.source.id : link.source
    const targetId = typeof link.target === 'object' ? link.target.id : link.target
    const targetNode = this.filteredGraph.nodes.find(n => n.id === targetId)
    
    if (targetNode && targetNode.seoStatus) {
      const baseDistance = this.linkLength
      switch (targetNode.seoStatus) {
        case 'green': return baseDistance * 1.8   
        case 'yellow': return baseDistance * 1.2  
        case 'red': return baseDistance * 0.8     
        default: return baseDistance
      }
    }
    return this.linkLength
  })
  .strength(0.5)

        const scene = this.fg.scene()
        scene.add(new THREE.AmbientLight(0xffffff, 0.55))
        const directionalLight = new THREE.DirectionalLight(0xffffff, 0.9)
        directionalLight.position.set(80, 160, 120)
        scene.add(directionalLight)

        this.fg.onNodeDragEnd(node => {
          if (this.fixNodesOnDrag && node) {
            node.fx = node.x; node.fy = node.y; node.fz = node.z
          } else if (node) {
            node.fx = node.fy = node.fz = undefined
          }
        })
         this.fg.onEngineStop(() => {
    this.fg.zoomToFit(400, 20)
  })
        this.resetView()
      } catch (error) {
        console.error('Error initializing graph:', error)
      }
    },

    createNodeObject(node) {
      try {
        const radius = Math.max(1, this.sizeForNode(node))
        const colorHex = this.colorForNode(node)
        const geometry = new THREE.SphereGeometry(radius, 24, 24)
        
        const isYellow = node.seoStatus === 'yellow'
        
        // Use MeshBasicMaterial for yellow nodes to completely remove any glow/lighting effects
        const material = isYellow 
          ? new THREE.MeshBasicMaterial({
              color: new THREE.Color(colorHex)
            })
          : new THREE.MeshStandardMaterial({
              color: new THREE.Color(colorHex),
              roughness: 0.35,
              metalness: 0.0,
              emissive: new THREE.Color(colorHex),
              emissiveIntensity: 0.12
            })
        
        const sphere = new THREE.Mesh(geometry, material)
        
        // Only add halo for green and red nodes, completely skip yellow nodes
        if (!isYellow) {
          const haloGeometry = new THREE.SphereGeometry(radius * 1.25, 16, 16)
          const haloMaterial = new THREE.MeshBasicMaterial({
            color: new THREE.Color(colorHex),
            transparent: true,
            opacity: 0.15,
            blending: THREE.AdditiveBlending,
            depthWrite: false
          })
          const halo = new THREE.Mesh(haloGeometry, haloMaterial)
          sphere.add(halo)
          node.__haloMaterial = haloMaterial
        }
        
        node.__threeObj = sphere
        node.__material = material
        return sphere
      } catch (error) {
        console.error('Error creating node object:', error)
        return new THREE.Mesh(
          new THREE.SphereGeometry(1, 8, 8),
          new THREE.MeshBasicMaterial({ color: 0x7d26cf })
        )
      }
    },

    sizeForNode(node) {
      try {
        const baseSize = this.nodeSize || 1
        if (this.sizeBy === 'depth') return baseSize + (2 - Math.min(2, node.depth ?? 0))
        if (this.sizeBy === 'pageSize') return baseSize + Math.min(4, Math.sqrt(node.pageSize ?? 1) / 3)
        if (this.sizeBy === 'links') return baseSize + Math.min(5, (this.degreeMap.get(node.id) ?? 0) / 2)
        return baseSize
      } catch {
        return 1
      }
    },

    colorForNode(node) {
      // Use SEO status for coloring if available
      if (node.seoStatus) {
        switch (node.seoStatus) {
          case 'green': return '#22c55e'  // Green for all checks pass
          case 'yellow': return '#eab308' // Yellow for partial pass  
          case 'red': return '#ef4444'    // Red for most checks fail
          default: return this.nodeColor
        }
      }
      
      // Fallback to indexable status
      return node.indexable === false ? this.nonIndexableColor : this.nodeColor
    },

    zoomToFit() { 
      if (this.fg && this.activeTab === '3D Crawl Diagram') {
        this.fg.zoomToFit(800, 60)
      }
      if (this.activeTab === 'Tree Diagram') {
       this.fitTreeIntoView()
      }
    },
    
    resetView() { 
      if (this.fg && this.activeTab === '3D Crawl Diagram') {
    // Center camera and zoom to fit
    this.fg.zoomToFit(600, 50)
    // Then set a good viewing angle
    setTimeout(() => {
      this.fg.cameraPosition({ x: 0, y: 0, z: 400 }, { x: 0, y: 0, z: 0 }, 1000)
    }, 100)
  }
      if (this.activeTab === 'Tree Diagram') {
        this.canvasTransform = { x: 50, y: 300, scale: 1 }
        this.drawTree()
      }
    },

    /* ----------------------------- Tree (Canvas) ----------------------------- */
  initTreeDiagram() {
  const container = this.$refs.treeContainer
  const canvas = this.$refs.treeCanvas
  if (!container || !canvas || !this.treeData) return

  // Canvas size with DPR - use actual container dimensions
  const rect = container.getBoundingClientRect()
  const dpr = this._dpi
  const canvasWidth = rect.width || 1400
  const canvasHeight = rect.height || 800
  canvas.width = canvasWidth * dpr
  canvas.height = canvasHeight * dpr
  canvas.style.width = `${canvasWidth}px`
  canvas.style.height = `${canvasHeight}px`
  const ctx = canvas.getContext('2d')
  if (!ctx) return
  this._treeCtx = ctx
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0)

  // Positions (global-row layout)
  this.canvasNodes.clear()

  const nodeRadius = Math.max(3, this.nodeSize * 2.5)
  const L0 = 0
  const levelWidth = this.treeDirection === 'vertical' ? 220 : 440
  const L1 = L0 + levelWidth        // depth-1 column
  const L2 = L1 + levelWidth        // depth-2 column

  const ROW_GAP_MIN = 28           
  const D2_GAP_MIN  = Math.max(nodeRadius * 2 + 8, 20) 

  const positions = new Map()
  this.layoutTwoLevelGlobalRows(this.treeData, positions, { L0, L1, L2, ROW_GAP_MIN, D2_GAP_MIN })

  // Cache for hit testing
  for (const [id, pos] of positions.entries()) {
    this.canvasNodes.set(id, { x: pos.x, y: pos.y, r: nodeRadius, node: this.findNodeById(id) })
  }

  this.fitTreeIntoView()
  this.drawTree()
},

    // UPDATED: Global row allocator with support for both horizontal and vertical layouts
    layoutTwoLevelGlobalRows(root, positions, { L0, L1, L2, ROW_GAP_MIN, D2_GAP_MIN }) {
      if (!root) return

      // Collect depth-1 in desired order
      const d1 = (root.children || []).slice()

      // Build flat list of all depth-2 nodes grouped by parent
      const d2List = []
      const parentToChildren = new Map()
      d1.forEach(p => {
        const kids = (p.children || [])
        parentToChildren.set(p.id, kids.map(k => k.id))
        for (const k of kids) d2List.push({ id: k.id, parentId: p.id })
      })

      if (this.treeDirection === 'vertical') {
        // VERTICAL LAYOUT: levels go down (y increases), spacing is horizontal (x varies)
          const verticalLevelSpacing = 220  // Much smaller than levelWidth (440)
  const verticalL0 = 0
  const verticalL1 = verticalL0 + verticalLevelSpacing 
  const verticalL2 = verticalL1 + verticalLevelSpacing
        // Depth-2 nodes: spread horizontally with guaranteed gap
        const startX2 = -((d2List.length - 1) * D2_GAP_MIN) / 2
        const d2X = new Map()
        d2List.forEach((item, idx) => {
          const x = startX2 + idx * D2_GAP_MIN
          d2X.set(item.id, x)
         positions.set(item.id, { x, y: verticalL2, level: 2 })  // y=L2 for depth-2
        })

        // Depth-1 at average X of its children (or keep linear spread if no children)
        const d1Pos = []
        let xMin = Infinity, xMax = -Infinity
        d1.forEach((p, i) => {
          const kids = parentToChildren.get(p.id) || []
          let x
          if (kids.length) {
            const xs = kids.map(id => d2X.get(id))
            x = xs.reduce((a, b) => a + b, 0) / xs.length
          } else {
            // Give it a slot anyway (keeps a straight line for empty branches)
            x = 0 + (i - (d1.length - 1) / 2) * ROW_GAP_MIN
          }
          d1Pos.push({ id: p.id, x })
          xMin = Math.min(xMin, x)
          xMax = Math.max(xMax, x)
        })

        // Enforce minimum spacing between depth-1 columns
        d1Pos.sort((a, b) => a.x - b.x)
        for (let i = 1; i < d1Pos.length; i++) {
          const prev = d1Pos[i - 1]
          const cur = d1Pos[i]
          const dist = cur.x - prev.x
          if (dist < ROW_GAP_MIN) {
            const delta = ROW_GAP_MIN - dist
            cur.x += delta
          }
        }

        // Center d1 around middle of its span for symmetry
        if (d1Pos.length) {
          const curMid = (d1Pos[0].x + d1Pos[d1Pos.length - 1].x) / 2
          const targetMid = (xMin === Infinity) ? 0 : (xMin + xMax) / 2
          const shift = targetMid - curMid
          d1Pos.forEach(p => (p.x += shift))
        }

        // Write depth-1 and root positions
        d1Pos.forEach(p => positions.set(p.id, { x: p.x, y: verticalL1, level: 1 }))
        
        // Root x: center between first/last depth-1
        const rootX = d1Pos.length ? (d1Pos[0].x + d1Pos[d1Pos.length - 1].x) / 2 : 0
        positions.set(root.id, { x: rootX, y: verticalL0, level: 0 }) 
        
      } else {
        // HORIZONTAL LAYOUT (original code): levels go right (x increases), spacing is vertical (y varies)
        
        // Depth-2 rows: evenly spaced with guaranteed gap
        const startY2 = -((d2List.length - 1) * D2_GAP_MIN) / 2
        const d2Y = new Map()
        d2List.forEach((item, idx) => {
          const y = startY2 + idx * D2_GAP_MIN
          d2Y.set(item.id, y)
          positions.set(item.id, { x: L2, y, level: 2 })
        })

        // Depth-1 at average of its children (or keep linear ladder if no children)
        const d1Pos = []
        let yMin = Infinity, yMax = -Infinity
        d1.forEach((p, i) => {
          const kids = parentToChildren.get(p.id) || []
          let y
          if (kids.length) {
            const ys = kids.map(id => d2Y.get(id))
            y = ys.reduce((a, b) => a + b, 0) / ys.length
          } else {
            // Give it a slot anyway (keeps a straight line for empty branches)
            y = 0 + (i - (d1.length - 1) / 2) * ROW_GAP_MIN
          }
          d1Pos.push({ id: p.id, y })
          yMin = Math.min(yMin, y)
          yMax = Math.max(yMax, y)
        })

        // Enforce minimum spacing between depth-1 rows
        d1Pos.sort((a, b) => a.y - b.y)
        for (let i = 1; i < d1Pos.length; i++) {
          const prev = d1Pos[i - 1]
          const cur = d1Pos[i]
          const dist = cur.y - prev.y
          if (dist < ROW_GAP_MIN) {
            const delta = ROW_GAP_MIN - dist
            cur.y += delta
          }
        }

        // Center d1 around middle of its span for symmetry
        if (d1Pos.length) {
          const curMid = (d1Pos[0].y + d1Pos[d1Pos.length - 1].y) / 2
          const targetMid = (yMin === Infinity) ? 0 : (yMin + yMax) / 2
          const shift = targetMid - curMid
          d1Pos.forEach(p => (p.y += shift))
        }

        // Write depth-1 and root positions
        d1Pos.forEach(p => positions.set(p.id, { x: L1, y: p.y, level: 1 }))
        // Root y: center between first/last depth-1
        const rootY = d1Pos.length ? (d1Pos[0].y + d1Pos[d1Pos.length - 1].y) / 2 : 0
        positions.set(root.id, { x: L0, y: rootY, level: 0 })
      }
    },

    handleResize() {
      if (this.activeTab === 'Tree Diagram') this.initTreeDiagram()
    },

    findNodeById(id) {
      return this.filteredGraph.nodes.find(n => n.id === id)
    },

    getTreeBounds() {
      const entries = Array.from(this.canvasNodes.values())
      if (!entries.length) return { minX: 0, maxX: 0, minY: 0, maxY: 0 }
      let minX = entries[0].x, maxX = entries[0].x, minY = entries[0].y, maxY = entries[0].y
      for (const p of entries) {
        if (p.x < minX) minX = p.x
        if (p.x > maxX) maxX = p.x
        if (p.y < minY) minY = p.y
        if (p.y > maxY) maxY = p.y
      }
      return { minX, maxX, minY, maxY }
    },
fitTreeIntoView() {
  const canvas = this.$refs.treeCanvas
  const ctx = this._treeCtx
  if (!canvas || !ctx || !this.canvasNodes.size) return

  const cssW = parseFloat(canvas.style.width)
  const cssH = parseFloat(canvas.style.height)

  const { minX, maxX, minY, maxY } = this.getTreeBounds()
  const treeW = (maxX - minX) || 1
  const treeH = (maxY - minY) || 1

  const pad = 100
  const scaleX = (cssW - pad * 2) / treeW
  const scaleY = (cssH - pad * 2) / treeH
  const scale = Math.max(0.3, Math.min(2, Math.min(scaleX, scaleY)))

  // Center the tree in the viewport
  const x = (cssW - treeW * scale) / 2 - minX * scale
  const y = (cssH - treeH * scale) / 2 - minY * scale

  this.canvasTransform = { x, y, scale }
  this.drawTree()
},
    drawTree() {
      const canvas = this.$refs.treeCanvas
      const ctx = this._treeCtx
      if (!canvas || !ctx || !this.treeData) return

      // Clear
      const cssW = parseFloat(canvas.style.width)
      const cssH = parseFloat(canvas.style.height)
      ctx.save()
      ctx.setTransform(1, 0, 0, 1, 0, 0)
      ctx.clearRect(0, 0, cssW, cssH)
      ctx.restore()

      // Pan/zoom
      const { x, y, scale } = this.canvasTransform
      ctx.save()
      ctx.translate(x, y)
      ctx.scale(scale, scale)

      // Curved links - tree uses fixed opacity, not affected by 3D opacity control
      ctx.strokeStyle = this.linkColor
      ctx.globalAlpha = 1.0  // Fixed opacity for tree diagram
      ctx.lineWidth = Math.max(0.8, this.linkWidth * 0.8) / (scale || 1)

      // UPDATED: drawCurve function that handles both horizontal and vertical
      const drawCurve = (x1, y1, x2, y2) => {
        ctx.beginPath()
        ctx.moveTo(x1, y1)
        
        if (this.treeDirection === 'vertical') {
          // Vertical tree: curve downward
          const my = y1 + (y2 - y1) * 0.5
          ctx.bezierCurveTo(x1, my, x2, my, x2, y2)
        } else {
          // Horizontal tree: curve rightward
          const mx = x1 + (x2 - x1) * 0.5
          ctx.bezierCurveTo(mx, y1, mx, y2, x2, y2)
        }
        
        ctx.stroke()
      }

      const drawLinksDFS = (node) => {
        if (!node) return
        const parent = this.canvasNodes.get(node.id)
        if (node.children) {
          node.children.forEach(child => {
            const childPos = this.canvasNodes.get(child.id)
            if (parent && childPos) {
              if (this.treeDirection === 'vertical') {
                drawCurve(parent.x, parent.y + 6, childPos.x, childPos.y - 6)
              } else {
                drawCurve(parent.x + 6, parent.y, childPos.x - 6, childPos.y)
              }
            }
            drawLinksDFS(child)
          })
        }
      }
      drawLinksDFS(this.treeData)
      ctx.globalAlpha = 1

      // Nodes
      const nodeEntries = Array.from(this.canvasNodes.entries()).map(([id, p]) => ({ id, ...p }))
      const hoveredId = this.hoveredNode?.id
      const radiusBase = Math.max(3, this.nodeSize * 2.5)

      const drawOneNode = (p, highlight = false) => {
        const node = p.node
        const fill = this.colorForNode(node)
        const r = highlight ? radiusBase * 1.5 : radiusBase
        ctx.beginPath()
        ctx.fillStyle = fill
        ctx.strokeStyle = '#374151'
        ctx.lineWidth = (highlight ? 2 : 1) / (scale || 1)
        ctx.arc(p.x, p.y, r, 0, Math.PI * 2)
        ctx.fill()
        ctx.stroke()
        // no labels
      }

      nodeEntries.forEach(p => {
        if (p.id !== hoveredId) drawOneNode(p, false)
      })
      if (hoveredId && this.canvasNodes.has(hoveredId)) {
        drawOneNode({ id: hoveredId, ...this.canvasNodes.get(hoveredId) }, true)
      }

      ctx.restore()
    },

    /* --------------------------- Canvas interactions --------------------------- */
    handleTreeMouseDown(e) {
      this.isDragging = true
      this.dragStart = { x: e.clientX, y: e.clientY }
    },
    handleTreeMouseMove(e) {
      const canvas = this.$refs.treeCanvas
      if (!canvas) return

      if (this.isDragging) {
        const dx = e.clientX - this.dragStart.x
        const dy = e.clientY - this.dragStart.y
        this.dragStart = { x: e.clientX, y: e.clientY }
        this.canvasTransform.x += dx
        this.canvasTransform.y += dy
        this.drawTree()
        return
      }

      // Hover detection
      const rect = canvas.getBoundingClientRect()
      const sx = e.clientX - rect.left
      const sy = e.clientY - rect.top
      const world = this.screenToWorld(sx, sy)

      const radiusBase = Math.max(3, this.nodeSize * 2.5)
      const pickRadius = radiusBase * 2
      let best = null
      let bestDist2 = Infinity
      for (const [, p] of this.canvasNodes.entries()) {
        const dx = p.x - world.x
        const dy = p.y - world.y
        const d2 = dx * dx + dy * dy
        if (d2 < (pickRadius * pickRadius) && d2 < bestDist2) {
          bestDist2 = d2
          best = p.node
        }
      }
      const prev = this.hoveredNode?.id
      this.hoveredNode = best || null
      if ((best && best.id !== prev) || (!best && prev)) this.drawTree()
    },
    handleTreeMouseUp() { this.isDragging = false },
    handleTreeWheel(e) {
      e.preventDefault()
      const canvas = this.$refs.treeCanvas
      if (!canvas) return
      const rect = canvas.getBoundingClientRect()
      const sx = e.clientX - rect.left
      const sy = e.clientY - rect.top

      const delta = e.deltaY > 0 ? 0.9 : 1.1
      const { scale } = this.canvasTransform
      const worldBefore = this.screenToWorld(sx, sy)

      let newScale = scale * delta
      newScale = Math.max(0.1, Math.min(3, newScale))

      this.canvasTransform.scale = newScale
      this.canvasTransform.x = sx - (worldBefore.x * newScale)
      this.canvasTransform.y = sy - (worldBefore.y * newScale)
      this.drawTree()
    },
    screenToWorld(sx, sy) {
      const { x, y, scale } = this.canvasTransform
      return { x: (sx - x) / (scale || 1), y: (sy - y) / (scale || 1) }
    },

   
  }
}
</script>

<style>
.sidebar-panel { 
  width: 320px; 
  position: relative; 
  z-index: 10; 
}

input[type="range"] { 
  width: 100%;
  accent-color: #3b82f6;
}

.scene-container {
  position: relative;
  pointer-events: auto;
}

input[type="color"] {
  -webkit-appearance: none;
  border: none;
  cursor: pointer;
}

input[type="color"]::-webkit-color-swatch-wrapper {
  padding: 0;
}

input[type="color"]::-webkit-color-swatch {
  border: 1px solid #4b5563;
  border-radius: 4px;
}
</style>