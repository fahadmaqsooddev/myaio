<template>
  <div class="bg-white p-6 rounded-lg shadow h-full">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Organic Position Distribution <i class="fas fa-info-circle text-xs text-gray-400"></i></h3>
    <div class="h-48 relative mb-6">
      <!-- Chart placeholder -->
       <svg class="w-full h-full" preserveAspectRatio="none">
        <!-- Bars -->
        <g>
            <rect x="5%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="10%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="10%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">1-3</text>

            <rect x="20%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="25%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="25%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">4-10</text>

            <rect x="35%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="40%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="40%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">11-20</text>

            <rect x="50%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="55%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="55%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">21-30</text>

            <rect x="65%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="70%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="70%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">31-40</text>

            <rect x="80%" y="90%" width="10%" height="10%" fill="#E5E7EB" />
            <text x="85%" y="85%" text-anchor="middle" font-size="12" fill="#6B7280">0</text>
            <text x="85%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">41-50</text>

            <rect x="95%" y="10%" width="10%" height="90%" fill="#60A5FA" />
            <text x="100%" y="5%" text-anchor="middle" font-size="12" fill="#6B7280">1</text>
            <text x="100%" y="98%" text-anchor="middle" font-size="10" fill="#9CA3AF">51-100</text>
        </g>
        <text x="50%" y="100%" dy="-5" text-anchor="middle" font-size="10" fill="#9CA3AF">Position on Google SERP</text>
      </svg>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-gray-500">
            <th class="py-2 font-medium">KEYWORD</th>
            <th class="py-2 font-medium">SEARCH INTENT</th>
            <th class="py-2 font-medium">POS.</th>
            <th class="py-2 font-medium">MDV</th>
            <th class="py-2 font-medium">CPC</th>
            <th class="py-2 font-medium">TRAFFIC</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="py-3">laser hair removal burlington ontario</td>
            <td class="py-3"><span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">C</span></td>
            <td class="py-3">68</td>
            <td class="py-3">90</td>
            <td class="py-3">$0</td>
            <td class="py-3">0.0</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">View all Keywords</button>
    </div>
  </div>
</template> 