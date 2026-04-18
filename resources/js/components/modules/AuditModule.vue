<template>
  <div class="p-8 bg-[#0F1014] min-h-screen text-white">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-3xl font-bold mb-6">Authority Building</h1>
      <div class="bg-[#18191C] rounded-lg p-6 border border-[#23242A]">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
          <div class="bg-[#23242A] p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Domain Authority</h3>
            <div class="text-center">
              <div class="text-4xl font-bold text-blue-400 mb-2">67</div>
              <p class="text-gray-400 text-sm">+3 from last month</p>
            </div>
          </div>
          <div class="bg-[#23242A] p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Backlinks</h3>
            <div class="space-y-2">
              <div class="flex justify-between">
                <span class="text-gray-400">Total Backlinks</span>
                <span class="text-white font-semibold">1,247</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-400">Referring Domains</span>
                <span class="text-white font-semibold">89</span>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-[#23242A] p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-4">Recent Backlinks</h3>
          <div class="space-y-3">
            <div class="flex justify-between items-center">
              <div>
                <p class="text-white">example-blog.com</p>
                <p class="text-gray-400 text-sm">High authority link</p>
              </div>
              <span class="px-2 py-1 bg-green-600 text-xs rounded">Follow</span>
            </div>
            <div class="flex justify-between items-center">
              <div>
                <p class="text-white">news-site.com</p>
                <p class="text-gray-400 text-sm">Medium authority link</p>
              </div>
              <span class="px-2 py-1 bg-yellow-600 text-xs rounded">NoFollow</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Authority Building page logic
</script>
