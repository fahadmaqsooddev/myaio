<template>
  <div class="p-8 bg-[#0F1014] min-h-screen text-white">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-3xl font-bold mb-6">Projects</h1>
      <div class="bg-[#18191C] rounded-lg p-6 border border-[#23242A]">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32]">
            <h3 class="text-lg font-semibold mb-2">Website Project 1</h3>
            <p class="text-gray-400 text-sm mb-4">example.com</p>
            <div class="flex gap-2">
              <span class="px-2 py-1 bg-green-600 text-xs rounded">Active</span>
              <span class="px-2 py-1 bg-blue-600 text-xs rounded">SEO</span>
            </div>
          </div>
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32]">
            <h3 class="text-lg font-semibold mb-2">Website Project 2</h3>
            <p class="text-gray-400 text-sm mb-4">mysite.com</p>
            <div class="flex gap-2">
              <span class="px-2 py-1 bg-yellow-600 text-xs rounded">Pending</span>
              <span class="px-2 py-1 bg-purple-600 text-xs rounded">Audit</span>
            </div>
          </div>
          <div class="bg-[#23242A] p-4 rounded-lg border border-[#2A2B32] border-dashed flex items-center justify-center">
            <button class="text-gray-400 hover:text-white">
              <svg class="w-8 h-8 mb-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
              </svg>
              <p class="text-sm">Add New Project</p>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script >
// Projects page logic
</script>
