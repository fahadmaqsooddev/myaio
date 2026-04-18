<template>
  <div class="bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between items-start mb-4">
      <div class="flex items-center space-x-3">
        <img src="https://www.google.com/s2/favicons?domain=nomorewrinkles.ca" alt="favicon" class="w-8 h-8">
        <h2 class="text-2xl font-bold text-gray-800">nomorewrinkles.ca</h2>
        <span class="text-2xl">🇦🇷</span>
        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-external-link-alt"></i></button>
      </div>
      <div>
        <span class="text-sm text-gray-500 mr-4">Organic</span>
        <span class="text-sm font-semibold text-gray-800 bg-gray-200 px-3 py-1 rounded-full">Paid</span>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6">
      <!-- Domain Power -->
      <div class="bg-gray-50 p-4 rounded-lg flex items-center space-x-4">
        <div class="relative w-20 h-20">
          <svg class="w-full h-full" viewBox="0 0 50 50">
            <circle class="text-gray-200" stroke-width="5" stroke="currentColor" fill="transparent" r="20" cx="25" cy="25"/>
            <circle 
              class="text-blue-500" 
              stroke-width="5" 
              :stroke-dasharray="125.6" 
              :stroke-dashoffset="getDashOffset(21)" 
              stroke-linecap="round" 
              stroke="currentColor" 
              fill="transparent" 
              r="20" 
              cx="25" 
              cy="25" 
              transform="rotate(-90 25 25)"
            />
          </svg>
          <span class="absolute inset-0 flex items-center justify-center text-xl font-bold text-gray-800">21</span>
        </div>
        <div>
          <p class="text-sm text-gray-600 font-semibold">DOMAIN POWER <i class="fas fa-info-circle text-xs"></i></p>
          <p class="text-xs text-gray-500 mt-1">DR: 1</p>
          <p class="text-xs text-gray-500">DA: 14</p>
        </div>
      </div>

      <!-- URL Rating -->
      <div class="bg-gray-50 p-4 rounded-lg text-center">
        <p class="text-sm text-gray-600 font-semibold">URL RATING <i class="fas fa-info-circle text-xs"></i></p>
        <p class="text-4xl font-bold text-gray-800 mt-2">-</p>
      </div>

      <!-- Backlinks -->
      <div class="bg-gray-50 p-4 rounded-lg text-center">
        <p class="text-sm text-gray-600 font-semibold">BACKLINKS <i class="fas fa-info-circle text-xs"></i></p>
        <p class="text-4xl font-bold text-gray-800 mt-2">186</p>
        <p class="text-xs text-gray-500 mt-1">Ref. domain: 73</p>
      </div>

      <!-- Trust Flow -->
      <div class="bg-gray-50 p-4 rounded-lg text-center">
        <p class="text-sm text-gray-600 font-semibold">TRUST FLOW <i class="fas fa-info-circle text-xs"></i></p>
        <p class="text-4xl font-bold text-gray-800 mt-2">0</p>
        <p class="text-xs text-gray-500 mt-1">Citation Flow: 13</p>
        <p class="text-xs text-gray-500">Spam Score: 1</p>
      </div>

      <!-- Organic Search -->
      <div class="bg-gray-50 p-4 rounded-lg text-center">
        <p class="text-sm text-gray-600 font-semibold">ORGANIC SEARCH</p>
        <div class="flex justify-around items-center mt-3">
          <div>
            <p class="text-xs text-gray-500">KEYWORDS <i class="fas fa-info-circle text-xs"></i></p>
            <p class="text-2xl font-bold text-gray-800">1</p>
            <p class="text-xs text-green-500">Top 3: 0</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">TRAFFIC <i class="fas fa-info-circle text-xs"></i></p>
            <p class="text-2xl font-bold text-gray-800">0</p>
            <p class="text-xs text-gray-500">per month</p>
          </div>
        </div>
      </div>

      <!-- Paid Search -->
      <div class="bg-gray-50 p-4 rounded-lg text-center">
        <p class="text-sm text-gray-600 font-semibold">PAID SEARCH</p>
        <div class="flex justify-around items-center mt-3">
          <div>
            <p class="text-xs text-gray-500">KEYWORDS <i class="fas fa-info-circle text-xs"></i></p>
            <p class="text-2xl font-bold text-gray-800">0</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">TRAFFIC <i class="fas fa-info-circle text-xs"></i></p>
            <p class="text-2xl font-bold text-gray-800">0</p>
            <p class="text-xs text-gray-500">per month</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const getDashOffset = (value, max = 100, radius = 20) => {
  const circumference = 2 * Math.PI * radius;
  return circumference - (value / max) * circumference;
};
</script> 