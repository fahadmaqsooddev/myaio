<template>
  <div class="p-8 bg-[#0F1014] min-h-screen text-white">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-3xl font-bold mb-6">Knowledge Base</h1>
      <div class="bg-[#18191C] rounded-lg p-6 border border-[#23242A] mb-6">
        <div class="flex gap-4 mb-6">
          <input 
            type="text" 
            placeholder="Search knowledge base..." 
            class="flex-1 bg-[#23242A] text-white px-4 py-2 rounded-lg border border-[#2A2B32] focus:outline-none focus:border-[#8B5CF6]"
          />
          <button class="px-4 py-2 bg-[#8B5CF6] text-white rounded-lg hover:bg-[#7C3AED]">
            Search
          </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32]">
            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-3">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">Getting Started</h3>
            <p class="text-gray-400 text-sm mb-4">Learn the basics of MY AIO SEO and how to set up your first audit.</p>
            <button class="text-blue-400 hover:text-blue-300 text-sm">Read More →</button>
          </div>
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32]">
            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mb-3">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">Best Practices</h3>
            <p class="text-gray-400 text-sm mb-4">Discover SEO best practices and optimization techniques.</p>
            <button class="text-blue-400 hover:text-blue-300 text-sm">Read More →</button>
          </div>
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32]">
            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-3">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">Troubleshooting</h3>
            <p class="text-gray-400 text-sm mb-4">Common issues and their solutions for MY AIO SEO.</p>
            <button class="text-blue-400 hover:text-blue-300 text-sm">Read More →</button>
          </div>
        </div>
      </div>
      <div class="bg-[#18191C] rounded-lg p-6 border border-[#23242A]">
        <h3 class="text-lg font-semibold mb-4">Popular Articles</h3>
        <div class="space-y-4">
          <div class="flex items-center gap-4 p-3 bg-[#23242A] rounded-lg">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-sm font-bold">1</div>
            <div class="flex-1">
              <h4 class="text-white font-medium">How to Set Up Your First Site Audit</h4>
              <p class="text-gray-400 text-sm">Step-by-step guide to getting started</p>
            </div>
            <span class="text-gray-400 text-sm">5 min read</span>
          </div>
          <div class="flex items-center gap-4 p-3 bg-[#23242A] rounded-lg">
            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center text-sm font-bold">2</div>
            <div class="flex-1">
              <h4 class="text-white font-medium">Understanding SEO Issues and Priorities</h4>
              <p class="text-gray-400 text-sm">Learn how to prioritize and fix SEO issues</p>
            </div>
            <span class="text-gray-400 text-sm">8 min read</span>
          </div>
          <div class="flex items-center gap-4 p-3 bg-[#23242A] rounded-lg">
            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center text-sm font-bold">3</div>
            <div class="flex-1">
              <h4 class="text-white font-medium">Advanced Crawl Configuration</h4>
              <p class="text-gray-400 text-sm">Customize your crawl settings for better results</p>
            </div>
            <span class="text-gray-400 text-sm">12 min read</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Knowledge Base page logic
</script>
