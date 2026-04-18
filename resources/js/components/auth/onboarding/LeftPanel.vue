<template>
  <div class="w-[35%] p-8 text-white flex flex-col justify-between h-screen relative">
    <!-- SVG Background -->
    <svg
      width="1006"
      height="610"
      viewBox="0 0 506 610"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      class="absolute left-[-150px] top-[300px] z-0"
      style="transform: rotate(0.72deg)"
    >
      <g filter="url(#filter0_f_109_2070)">
        <path
          d="M-110.774 329.414C-39.0295 373.001 197.492 299.646 238.279 134.287C194.692 206.032 429.402 346.347 357.657 302.76C272.407 305.376 15.271 455.134 93.082 526.394C136.669 454.65 -171.655 801.999 -110.774 329.414Z"
          fill="url(#paint0_linear_109_2070)"
          fill-opacity="0.8"
        />
      </g>
      <defs>
        <filter id="filter0_f_109_2070" x="-252.766" y="0.287109" width="758.164" height="716.486" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
          <feFlood flood-opacity="0" result="BackgroundImageFix" />
          <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
          <feGaussianBlur stdDeviation="67" result="effect1_foregroundBlur_109_2070" />
        </filter>
        <linearGradient id="paint0_linear_109_2070" x1="-34.4495" y1="243.564" x2="387.032" y2="100.63" gradientUnits="userSpaceOnUse">
          <stop stop-color="#289FFA" />
          <stop offset="0.3" stop-color="#3276F1" />
          <stop offset="0.5" stop-color="#9B00BD" />
          <stop offset="0.9" stop-color="#EA0E96" />
        </linearGradient>
      </defs>
    </svg>

    <!-- Logo -->
    <div class="mb-8">
      <div class="flex space-x-3">
        <div class="blurred-gradient"></div>
        <img src="/images/myaio-logo.png" class="w-16 h-10" alt="MyAIO Logo" />
        <div>
          <h1 class="text-white text-4xl mt-1 font-semibold mb-1 urbanist-heading">MyAIO</h1>
          <span class="text-sm text-gray-400 pl-12">Your growth co-founder</span>
        </div>
      </div>
    </div>

    <!-- Credit Card Display (for payment step) -->
    <slot name="card"></slot>

    <!-- Main Content -->
    <div class="text-start mb-8 px-10 relative z-10 space-y-6">
      <div>
        <h1 class="text-4xl mb-3 leading-tight urbanist-heading">
          <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent font-bold">MYAIO</span>
          The Growth Engine
        </h1>
        <p class="text-base text-gray-300 leading-relaxed mx-auto">
          Your personalized AI co-pilot for growth. It learns how your business moves - then automates SEO, Google Business, content, and ad research around your goals.<br />
          Smart. Seamless. Always one step ahead.
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "LeftPanel",
}
</script>
