<template>
  <div class="bg-white p-6 rounded-lg shadow h-full">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Organic Competitors <i class="fas fa-info-circle text-xs text-gray-400"></i></h3>
    <div class="h-48 relative mb-6">
       <svg class="w-full h-full" preserveAspectRatio="none">
        <!-- Grid lines -->
        <line y1="0" y2="100%" x1="0" x2="0" stroke="#E5E7EB" stroke-width="1"/>
        <line y1="100%" y2="100%" x1="0" x2="100%" stroke="#E5E7EB" stroke-width="1"/>
        
        <!-- Axes Labels -->
        <text x="-10" y="50%" dy="4" transform="rotate(-90 -10,50%)" text-anchor="middle" font-size="10" fill="#9CA3AF">Organic Traffic</text>
        <text x="50%" y="100%" dy="-5" text-anchor="middle" font-size="10" fill="#9CA3AF">Organic Keywords</text>
        
        <!-- Data Points (as circles) -->
        <circle cx="10%" cy="90%" r="3" fill="#60A5FA" />
        <circle cx="50%" cy="50%" r="3" fill="#60A5FA" />
        <circle cx="80%" cy="20%" r="3" fill="#60A5FA" />

        <!-- No data message for chart -->
        <text x="50%" y="50%" text-anchor="middle" font-size="14" fill="#9CA3AF">No data</text>
      </svg>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-gray-500">
            <th class="py-2 font-medium">COMPETITOR</th>
            <th class="py-2 font-medium">TRAFFIC</th>
            <th class="py-2 font-medium">SE KWS</th>
            <th class="py-2 font-medium">COMMON KWS</th>
            <th class="py-2 font-medium">COMP. LEVEL</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="5" class="text-center py-10">
              <div class="text-gray-400">
                <i class="fas fa-database text-3xl"></i>
                <p class="mt-2">No data</p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">View all Competitors</button>
    </div>
  </div>
</template> 