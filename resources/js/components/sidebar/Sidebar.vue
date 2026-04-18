<template>
  <div class="flex h-screen pb-8 relative gap-3 -mt-12 ">
    <!-- Main Sidebar -->
    <aside class="sidebar w-20 bg-[#131327] rounded-xl px-2 ml-3 text-white flex flex-col items-center py-4 border-white/10 relative z-20"
      style="--tw-border-opacity: 0.08">
      <!-- Navigation -->
      <nav class="flex px-2 py-2 flex-col justify-between">
        <div class="-mt-2">
          <img
            alt="logo"
            loading="lazy"
            width="88"
            height="100"
            decoding="async"
            class="h-full w-[88px] p-1 ml-1 object-contain"
            src="https://storage.googleapis.com/linkgraph-customer-logo/Aio_Logo_1744744626286.png"
          />
        </div>
        <!-- Main Menu Items -->
        <div class="space-y-4 mt-6">
          
          <!-- Projects -->
          <router-link to="/dashboard"
            class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
            :class="{ 'active ': currentRoute === '/dashboard' }" @click="handleMenuClick('projects', '/dashboard')">
            <div class="w-6 h-6 rounded-md flex items-center justify-center mb-1 ">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_3538_5066)">
<path d="M9.75 5.25098L8.91334 3.57766C8.67255 3.09608 8.55215 2.85527 8.37253 2.67935C8.21368 2.52377 8.02224 2.40546 7.81206 2.33296C7.57437 2.25098 7.30515 2.25098 6.76672 2.25098H3.9C3.05992 2.25098 2.63988 2.25098 2.31901 2.41447C2.03677 2.55828 1.8073 2.78775 1.66349 3.06999C1.5 3.39086 1.5 3.8109 1.5 4.65098V5.25098M1.5 5.25098H12.9C14.1601 5.25098 14.7902 5.25098 15.2715 5.49621C15.6948 5.71193 16.039 6.05613 16.2548 6.4795C16.5 6.9608 16.5 7.59086 16.5 8.85098V12.151C16.5 13.4111 16.5 14.0412 16.2548 14.5225C16.039 14.9458 15.6948 15.29 15.2715 15.5057C14.7902 15.751 14.1601 15.751 12.9 15.751H5.1C3.83988 15.751 3.20982 15.751 2.72852 15.5057C2.30516 15.29 1.96095 14.9458 1.74524 14.5225C1.5 14.0412 1.5 13.4111 1.5 12.151V5.25098Z" stroke="#B6B4B4" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_3538_5066">
<rect width="18" height="18" fill="white" transform="translate(0 0.000976562)"/>
</clipPath>
</defs>
</svg>

            </div>
            <span class="text-[10px] font-medium text-center leading-tight">Home</span>
          </router-link>

          <!-- MY AIO & Audit -->
          <div
            class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
            :class="{
              'active bg-blue-900/20':
                activeMenu === 'audit' ||
                currentRoute.includes('/dashboard/myaio-audit'),
            }" @click="
              handleMenuClick('audit', '/dashboard/myaio-audit/overview')
              ">
            <div class="w-6 h-6  rounded-md flex items-center justify-center mb-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M20 12.501V6.80098C20 5.12082 20 4.28074 19.673 3.63901C19.3854 3.07452 18.9265 2.61558 18.362 2.32796C17.7202 2.00098 16.8802 2.00098 15.2 2.00098H8.8C7.11984 2.00098 6.27976 2.00098 5.63803 2.32796C5.07354 2.61558 4.6146 3.07452 4.32698 3.63901C4 4.28074 4 5.12082 4 6.80098V17.201C4 18.8811 4 19.7212 4.32698 20.3629C4.6146 20.9274 5.07354 21.3864 5.63803 21.674C6.27976 22.001 7.11984 22.001 8.8 22.001H12M14 11.001H8M10 15.001H8M16 7.00098H8M14.5 19.001L16.5 21.001L21 16.501" stroke="white" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

            </div>
            <span class="text-[9px] font-medium text-center leading-tight">Audit</span>
          </div>

          <!-- Content -->
          <div
            class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
            :class="{
              'active bg-green-600/20':
                activeMenu === 'content' ||
                currentRoute.includes('/dashboard/content'),
            }" @click="
              handleMenuClick('content', '/dashboard/content/content-genius')
              ">
            <div class="w-6 h-6  rounded-md flex items-center justify-center mb-1">
             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13 7.00098H5.2C4.0799 7.00098 3.51984 7.00098 3.09202 7.21896C2.71569 7.41071 2.40973 7.71667 2.21799 8.093C2 8.52082 2 9.08087 2 10.201V13.801C2 14.9211 2 15.4811 2.21799 15.909C2.40973 16.2853 2.71569 16.5912 3.09202 16.783C3.51984 17.001 4.07989 17.001 5.2 17.001H13M17 7.00098H18.8C19.9201 7.00098 20.4802 7.00098 20.908 7.21896C21.2843 7.41071 21.5903 7.71667 21.782 8.093C22 8.52082 22 9.08087 22 10.201V13.801C22 14.9211 22 15.4811 21.782 15.909C21.5903 16.2853 21.2843 16.5912 20.908 16.783C20.4802 17.001 19.9201 17.001 18.8 17.001H17M17 21.001L17 3.00098M19.5 3.00098L14.5 3.00098M19.5 21.001L14.5 21.001" stroke="#B6B4B4" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

            </div>
            <span class="text-[9px] font-medium text-center leading-tight">Content</span>
          </div>

          <!-- Site Metrics -->
          <router-link to="/dashboard/site-metrics"
            class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
            :class="{
              'active bg-orange-600/20':
               activeMenu === 'metrics' ||
                currentRoute === '/dashboard/site-metrics',
            }" @click="handleMenuClick('metrics', '/dashboard/site-metrics/overview')">
            <div class="w-6 h-6  rounded-md flex items-center justify-center mb-1">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_3538_5080)">
<mask id="mask0_3538_5080" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="3" y="3" width="18" height="18">
<path d="M3.10938 3.11556H20.8854V20.8916H3.10938V3.11556Z" fill="white"/>
</mask>
<g mask="url(#mask0_3538_5080)">
<path d="M17.4568 10.6378C17.4568 14.4088 14.3998 17.4658 10.6288 17.4658C6.85777 17.4658 3.80078 14.4088 3.80078 10.6378C3.80078 6.86675 6.85777 3.80972 10.6288 3.80972C14.3998 3.80972 17.4568 6.86675 17.4568 10.6378Z" stroke="#B6B4B4" stroke-width="1.38875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M20.1855 20.1943L15.4531 15.462" stroke="#B6B4B4" stroke-width="1.38875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M4.63281 13.9033L9.26472 9.27141L11.9959 12.0026L20.1896 3.809" stroke="#B6B4B4" stroke-width="1.38875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.457 3.80979H20.1883V6.54102" stroke="#B6B4B4" stroke-width="1.38875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
</g>
</g>
<defs>
<clipPath id="clip0_3538_5080">
<rect width="24" height="24" rx="4" fill="white"/>
</clipPath>
</defs>
</svg>

            </div>
            <span class="text-[9px] font-medium text-center leading-tight">Metrics</span>
          </router-link>

          <!-- Keywords -->
          <router-link :to="keywordTools[0].path"
            class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
            :class="{
              'active bg-yellow-600/20': currentRoute === keywordTools[0].path,
            }" @click="handleMenuClick('keywords', keywordTools[0].path)">
            <div class="w-6 h-6  rounded-md flex items-center justify-center mb-1">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_3538_5098)">
<mask id="mask0_3538_5098" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
<path d="M0.00390625 0.00402641H23.6659V23.666H0.00390625V0.00402641Z" fill="white"/>
</mask>
<g mask="url(#mask0_3538_5098)">
<path d="M7.76531 10.3574H6.73037C4.73055 10.3574 3.10938 8.73625 3.10938 6.73642C3.10938 4.7366 4.73055 3.11543 6.73037 3.11543H16.9283C18.9281 3.11543 20.5493 4.7366 20.5493 6.73642C20.5493 8.73625 18.9281 10.3574 16.9283 10.3574H16.2631" stroke="#B6B4B4" stroke-width="1.47796" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.7455 6.73643C17.7455 6.22628 17.332 5.81271 16.8218 5.81271C16.3117 5.81271 15.8981 6.22628 15.8981 6.73643C15.8981 7.24659 16.3117 7.66016 16.8218 7.66016C17.332 7.66016 17.7455 7.24659 17.7455 6.73643ZM14.4201 6.73643C14.4201 6.22628 14.0066 5.81271 13.4964 5.81271C12.9863 5.81271 12.5727 6.22628 12.5727 6.73643C12.5727 7.24659 12.9863 7.66016 13.4964 7.66016C14.0066 7.66016 14.4201 7.24659 14.4201 6.73643ZM7.76932 6.73643C7.76932 6.22628 7.35575 5.81271 6.8456 5.81271C6.33544 5.81271 5.92188 6.22628 5.92188 6.73643C5.92188 7.24659 6.33544 7.66016 6.8456 7.66016C7.35575 7.66016 7.76932 7.24659 7.76932 6.73643ZM10.171 7.66016C9.66085 7.66016 9.24728 7.24659 9.24728 6.73643C9.24728 6.22628 9.66085 5.81271 10.171 5.81271C10.6812 5.81271 11.0947 6.22628 11.0947 6.73643C11.0947 7.24659 10.6812 7.66016 10.171 7.66016Z" fill="#B6B4B4"/>
<path d="M8.875 14.6787C8.875 16.4132 10.2811 17.8193 12.0157 17.8193C13.7502 17.8193 15.1563 16.4132 15.1563 14.6787C15.1563 12.9441 13.7502 11.538 12.0157 11.538C10.2811 11.538 8.875 12.9441 8.875 14.6787Z" stroke="#B6B4B4" stroke-width="1.47796" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.856 20.5537L16.082 18.7797" stroke="#B6B4B4" stroke-width="1.47796" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
</g>
</g>
<defs>
<clipPath id="clip0_3538_5098">
<rect width="24" height="24" rx="4" fill="white"/>
</clipPath>
</defs>
</svg>

            </div>
            <span class="text-[8px] font-medium text-center leading-tight">Keywords</span>
          </router-link>
        </div>

        <!-- GBP Galactic -->
        <router-link to="/dashboard/gbp-galactic/overview"
          class="nav-item flex flex-col items-center px-2 py-2 rounded-lg transition-all duration-200 cursor-pointer group"
          :class="{
            'active bg-teal-600/20':
              currentRoute === '/dashboard/gbp-galactic' ||
              currentRoute === '/dashboard/gbp-galactic/overview',
          }" @click="
            handleMenuClick('gbp', '/dashboard/gbp-galactic/overview')
            ">
          <div class="w-6 h-6 rounded-md flex items-center justify-center mb-1">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_3538_5116)">
<path d="M12.1737 13.1309C13.7201 13.1309 14.9737 11.8773 14.9737 10.3309C14.9737 8.78453 13.7201 7.53092 12.1737 7.53092C10.6273 7.53092 9.3737 8.78453 9.3737 10.3309C9.3737 11.8773 10.6273 13.1309 12.1737 13.1309Z" stroke="#B6B4B4" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.1737 21.5309C15.907 17.7976 19.6404 14.4546 19.6404 10.3309C19.6404 6.2072 16.2974 2.86426 12.1737 2.86426C8.04997 2.86426 4.70703 6.2072 4.70703 10.3309C4.70703 14.4546 8.44036 17.7976 12.1737 21.5309Z" stroke="#B6B4B4" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_3538_5116">
<rect width="24" height="24" rx="4" fill="white"/>
</clipPath>
</defs>
</svg>

          </div>
          <span class="text-[9px] font-light text-center leading-tight">GBP<br />Galactic</span>
        </router-link>

 <!-- Authority Building — Disabled Tile -->
<div
  class="nav-item-disabled flex flex-col items-center px-2 py-2 mt-3 rounded-lg transition-all duration-200  opacity-50 relative group select-none"
  role="button"
  aria-disabled="true"
  tabindex="0"
>
  <div class="w-6 h-6 rounded-md flex items-center justify-center mb-1">
    <svg class="w-4 h-4" aria-hidden="true" focusable="false" data-prefix="far" data-icon="bullhorn"
      role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
      <path fill="#B6B4B4"
        d="M432 73.9L421.3 84.6C364.5 141.4 288.1 174 208 175.9c0 0 0 .1 0 .1l0 128s0 0 0 0c0 0 0 .1 0 .1c80.1 1.9 156.5 34.5 213.3 91.3L432 406.1l0-332.1zM160 128l40.7 0c70 0 137.2-27.8 186.7-77.3l38-38C445.5-7.5 480 6.8 480 35.3l0 144.3c18.6 8.8 32 32.5 32 60.4s-13.4 51.6-32 60.4l0 144.3c0 28.5-34.5 42.8-54.6 22.6l-38-38c-47.8-47.8-112-75.4-179.4-77.2L208 456c0 30.9-25.1 56-56 56l-32 0c-30.9 0-56-25.1-56-56l0-104c-35.3 0-64-28.7-64-64l0-96c0-35.3 28.7-64 64-64l96 0zM112 352l0 104c0 4.4 3.6 8 8 8l32 0c4.4 0 8-3.6 8-8l0-104-48 0zM64 176c-8.8 0-16 7.2-16 16l0 96c0 8.8 7.2 16 16 16c0 0 0 0 0 0l48 0 48 0 0-128-96 0z" />
    </svg>
  </div>
  <span class="text-[9px] font-light text-center leading-tight text-gray-200">Authority</span>

  <!-- Badge -->
  <span class="absolute -top-1 -right-1 inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] font-semibold bg-purple-600/5 text-purple-400 border border-purple-500/30">
    Soon
  </span>

  <!-- Tooltip -->
  <div
    class="pointer-events-none absolute -top-8 left-1/2 -translate-x-1/2
           bg-black text-white text-[10px] px-2 py-1 rounded shadow
           opacity-0 transition-opacity duration-150
           group-hover:opacity-100 group-focus-within:opacity-100 whitespace-nowrap z-50"
  >
    Coming soon
    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 border-4 border-transparent border-t-black"></span>
  </div>
</div>

  <!-- Report Builder — Enabled Tile -->
  <router-link
    to="/dashboard/report-builder/projects-list"
    class="nav-item flex flex-col items-center px-2 py-2 mt-3 rounded-lg transition-all duration-200 relative group cursor-pointer"
    :class="{
      'active bg-green-600/20': currentRoute === '/dashboard/report-builder/projects-list' ||
        currentRoute.startsWith('/dashboard/report-builder')
    }"
    @click="handleMenuClick('report-builder', '/dashboard/report-builder/projects-list')"
  >
    <div class="w-6 h-6 rounded-md flex items-center justify-center mb-1">
      <svg class="w-4 h-4" aria-hidden="true" focusable="false" data-prefix="far"
        data-icon="file-chart-column" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
        fill="currentColor">
        <path fill="#B6B4B4"
          d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zM216 280c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 128c0 13.3 10.7 24 24 24s24-10.7 24-24l0-128zm88 32c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 96c0 13.3 10.7 24 24 24s24-10.7 24-24l0-96zM128 344c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 64c0 13.3 10.7 24 24 24s24-10.7 24-24l0-64z" />
      </svg>
    </div>

    <span class="text-[9px] font-light text-center leading-tight text-gray-200">Report</span>

    <!-- ❌ remove Soon badge + tooltip -->
  </router-link>


        <!-- Bottom Section -->
        <div class="space-y-1">
        </div>
      </nav>
    </aside>

    <!-- Submenu Panel -->
    <transition 
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="transform translate-x-[-100%] opacity-0" 
      enter-to-class="transform translate-x-0 opacity-100"
      leave-active-class="transition-all duration-300 ease-in" 
      leave-from-class="transform translate-x-0 opacity-100"
      leave-to-class="transform translate-x-[-100%] opacity-0"
      @after-leave="handleSubmenuClosed"
      mode="out-in">
      <div 
        v-if="activeMenu" 
        ref="submenuRef"
        class="submenu-panel w-72 bg-[#131327] text-white flex flex-col rounded-lg relative z-10"
        :key="activeMenu">
        <!-- Submenu Header -->
        <div class="p-3 border-b mb-3 border-gray-700/30">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white">
              <span class="flex items-center gap-2 mt-2">
                <img
                  alt="MY AIO logo"
                  loading="lazy"
                  decoding="async"
                  class="h-10 p-1 ml-1 object-contain"
                  src="https://storage.googleapis.com/linkgraph-customer-logo/Aio_Logo_1744744626286.png"
                />
                <span class="whitespace-nowrap text-[25px] urbanist-heading">MyAIO</span>
              </span>
            </h2>
            <button @click="closeMenu" class="p-2 hover:bg-gray-700/50 rounded-lg cursor-pointer transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                  clip-rule="evenodd" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Submenu Content -->
        <div class="flex-1 overflow-y-auto custom-scrollbar">
          <!-- Audit Menu -->
          <div v-if="activeMenu === 'audit'" class="p-2 space-y-6">
            <!-- MY AIO SEO V2 Section -->
            <div>
              <p class="text-xs font-light text-gray-400 uppercase tracking-wider mb-3">
                MY AIO SEO V2
              </p>
              <div class="space-y-5">
                <template v-for="(item, index) in auditSubmodules.slice(0, 1)" :key="item.path || item.name">
                  <!-- External Link -->
                  <a v-if="item.externalUrl" :href="item.alwaysEnabled || projectUrl ? item.externalUrl : null
                    " target="_blank" rel="noopener noreferrer"
                    class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors" :class="item.alwaysEnabled || projectUrl
                      ? 'text-gray-300 hover:text-white hover:bg-gray-700/30'
                      : 'text-gray-500 cursor-not-allowed opacity-50'
                      " @click.prevent="!(item.alwaysEnabled || projectUrl)">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                      <path
                        d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                    </svg>
                    {{ item.name }}
                    <svg class="w-3 h-3 ml-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                  </a>

                  <!-- Internal Link -->
                  <router-link v-else :to="item.alwaysEnabled || projectUrl ? item.path : ''"
                    class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors" :class="item.alwaysEnabled || projectUrl
                      ? currentRoute === item.path
                        ? 'text-blue-400 bg-blue-600/10'
                        : 'text-gray-300 hover:text-white hover:bg-gray-700/30'
                      : 'text-gray-500 cursor-not-allowed opacity-50'
                      " @click.prevent="!(item.alwaysEnabled || projectUrl)">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                    </svg>
                    {{ item.name }}
                  </router-link>
                </template>
              </div>
            </div>

            <!-- Site Audit Section -->
            <div>
              <p class="text-xs font-light text-gray-400 uppercase tracking-wider mb-3">
                Site Audit
              </p>
              <div class="space-y-4">
                <template v-for="(item, index) in auditSubmodules.slice(1)" :key="item.path || item.name">
                  <!-- External Link -->
                  <a v-if="item.externalUrl" :href="item.alwaysEnabled || projectUrl ? item.externalUrl : null
                    " target="_blank" rel="noopener noreferrer"
                    class="flex items-center  px-3 py-2 text-sm rounded-lg transition-colors" :class="item.alwaysEnabled || projectUrl
                        ? 'text-gray-300 hover:text-white hover:bg-gray-700/30'
                        : 'text-gray-500 cursor-not-allowed opacity-50'
                      " @click.prevent="!(item.alwaysEnabled || projectUrl)">
                    <svg class="w-4 h-4 mr-3 -mt-2" fill="currentColor" viewBox="0 0 20 20">
                      <path
                        d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                    </svg>
                    {{ item.name }}
                    <svg class="w-3 h-3 ml-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                  </a>

                  <!-- Page Pruning - Special Modal Trigger -->
                  <div v-else-if="item.name === 'Page Pruning'" @click="
                    item.alwaysEnabled || projectUrl
                      ? (showPagePruningModal = true)
                      : null
                    " class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors" :class="item.alwaysEnabled || projectUrl
                      ? 'text-gray-300 hover:text-white hover:bg-gray-700/30 cursor-pointer'
                      : 'text-gray-500 cursor-not-allowed opacity-50'
                      ">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                    </svg>
                    {{ item.name }}
                  </div>

                  <!-- Other Internal Links -->
                  <router-link v-else :to="item.alwaysEnabled || projectUrl ? item.path : ''"
                    class="flex items-center px-3 py-2 text-sm rounded-lg transition-colors" :class="item.alwaysEnabled || projectUrl
                      ? currentRoute === item.path
                        ? 'text-blue-400 bg-blue-600/10'
                        : 'text-gray-300 hover:text-white hover:bg-gray-700/30'
                      : 'text-gray-500 cursor-not-allowed opacity-50'
                      " @click.prevent="
                        !(item.alwaysEnabled || projectUrl) ||
                        setActiveRoute(item.path)
                        ">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                    </svg>
                    {{ item.name }}
                  </router-link>

                  <!-- Page Pruning Modal -->
                  <PagePruning :visible="showPagePruningModal" @close="showPagePruningModal = false"
                    @update="handlePagePruningUpdate" @connect-gsc="handleConnectGSC" @connect-ga4="handleConnectGA4" />
                </template>
              </div>
            </div>
          </div>

          <!-- PPC Menu -->
          <div v-if="activeMenu === 'ppc'" class="p-4">
            <div class="space-y-1">
              <router-link v-for="item in ppcSubmodules" :key="item.path" :to="item.path"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-blue-400 bg-blue-600/10': currentRoute === item.path,
                }" @click="setActiveRoute(item.path)">
                <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                {{ item.name }}
              </router-link>
            </div>
          </div>

          <!-- Content Menu -->
          <div v-if="activeMenu === 'content'" class="p-4">
            <div class="space-y-1">
              <router-link v-for="item in contentSubmodules" :key="item.path" :to="item.path"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-green-400 bg-green-600/10': currentRoute === item.path,
                }" @click="setActiveRoute(item.path)">
                <svg class="w-4 h-4 mr-3 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                {{ item.name }}
              </router-link>
            </div>
          </div>

          <div v-if="activeMenu === 'metrics'" class="p-4">
            <div class="space-y-1">
              <template v-for="(item, index) in siteMetricsSubmodules" :key="item.path">
                <!-- Disabled look for GSC items when not connected -->
                <div v-if="!isGscConnected && requiresGsc(item.path)"
                  class="flex items-center px-3 py-3 text-sm text-gray-500 bg-gray-700/20 rounded-lg opacity-60 cursor-not-allowed select-none"
                  role="button" aria-disabled="true" :title="'Connect Google Search Console to access ' + item.name">
                  <span v-html="item.icon" class="w-4 h-4 mr-3"></span>
                  {{ item.name }}
                </div>

                <!-- Normal / clickable items -->
                <router-link v-else :to="item.path"
                  class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                  :class="{ 'text-green-400 bg-green-600/10': currentRoute === item.path }"
                  @click.prevent="handleGSCTabClick(item.path)">
                  <span v-html="item.icon" class="w-4 h-4 mr-3"></span>
                  {{ item.name }}
                </router-link>

                <!-- Keep your separator after Competitors -->
                <div v-if="item.name === 'Competitors'" class="my-2">
                  <h1 class="font-bold my-2">GSC</h1>
                  <div class="border-t border-gray-400/30"></div>
                </div>
              </template>
            </div>
          </div>

          <!-- Keywords Menu -->
          <div v-if="activeMenu === 'keywords'" class="p-4">
            <div class="space-y-1">
              <router-link v-for="item in keywordTools" :key="item.path" :to="item.path"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-green-400 bg-green-600/10': currentRoute === item.path,
                }" @click="setActiveRoute(item.path)">
                <svg class="w-4 h-4 mr-3 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                {{ item.name }}
              </router-link>
            </div>
          </div>

          <!-- Update the GBP submenu section -->
          <div v-if="activeMenu === 'gbp'" class="p-4">
            <div class="space-y-1">
              <template v-for="item in gbpGalacticSubmodules" :key="item.path">
                <!-- locked (disabled) look -->
                <div v-if="!isGbpConnected && requiresGbp(item.path)"
                  class="flex items-center px-3 py-3 text-sm text-gray-500 bg-gray-700/20 rounded-lg opacity-60 cursor-not-allowed select-none"
                  role="button" aria-disabled="true" title="Connect your Google Business Profile to unlock">
                  <span v-html="item.icon" class="w-4 h-4 mr-3"></span>
                  {{ item.name }}
                </div>

                <!-- normal link -->
                <router-link v-else :to="item.path"
                  class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                  :class="{ 'text-teal-400 bg-teal-600/10': currentRoute === item.path }"
                  @click="handleGBPTabClick(item.path)">
                  <span v-html="item.icon" class="w-4 h-4 mr-3"></span>
                  {{ item.name }}
                </router-link>
              </template>
            </div>
          </div>

          <!-- Report Builder Menu -->
          <div v-if="activeMenu === 'report-builder'" class="p-4">
            <div class="space-y-1">
              <router-link v-for="item in reportBuilderTools" :key="item.path" :to="item.path"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-green-400 bg-green-600/10': currentRoute === item.path,
                }" @click="setActiveRoute(item.path)">
                <svg class="w-4 h-4 mr-3 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                {{ item.name }}
              </router-link>
            </div>
          </div>

          <!-- Authority Building Menu -->
          <div v-if="activeMenu === 'authority'" class="p-2 space-y-6">
            <!-- Authority Building Section -->
            <div>
              <p class="text-xs font-light text-gray-400 uppercase tracking-wider mb-3">
                Authority Building
              </p>
              <div class="space-y-1">
                <template v-for="(item, index) in authorityBuildingSubmodules.slice(
                  0,
                  4
                )" :key="item.path || item.name">
                  <!-- External Link -->
                  <a v-if="item.externalUrl" :href="item.externalUrl" target="_blank" rel="noopener noreferrer"
                    class="flex items-center px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors">
                    <component :is="item.icon" class="w-4 h-4 mr-3" />
                    <span class="flex-1">{{ item.name }}</span>
                    <div v-if="item.isNew" class="flex items-center ml-2">
                      <div class="bg-purple-600 text-white text-[9px] px-2 py-0.5 rounded flex items-center">
                        <svg class="w-2 h-2 mr-1" fill="currentColor" viewBox="0 0 512 512">
                          <path
                            d="M320 96c0 4.8 3 9.1 7.5 10.8L384 128l21.2 56.5c1.7 4.5 6 7.5 10.8 7.5s9.1-3 10.8-7.5L448 128l56.5-21.2c4.5-1.7 7.5-6 7.5-10.8s-3-9.1-7.5-10.8L448 64 426.8 7.5C425.1 3 420.8 0 416 0s-9.1 3-10.8 7.5L384 64 327.5 85.2c-4.5 1.7-7.5 6-7.5 10.8z" />
                        </svg>
                        new
                      </div>
                    </div>
                    <svg class="w-3 h-3 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                  </a>
                  <!-- Internal Link -->
                  <router-link v-else :to="item.path"
                    class="flex items-center px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                    :class="{
                      'text-purple-400 bg-purple-600/10':
                        currentRoute === item.path,
                    }" @click="setActiveRoute(item.path)">
                    <component :is="item.icon" class="w-4 h-4 mr-3" />
                    <span class="flex-1">{{ item.name }}</span>
                    <div v-if="item.isNew" class="flex items-center ml-2">
                      <div class="bg-purple-600 text-white text-[9px] px-2 py-0.5 rounded flex items-center">
                        <svg class="w-2 h-2 mr-1" fill="currentColor" viewBox="0 0 512 512">
                          <path
                            d="M320 96c0 4.8 3 9.1 7.5 10.8L384 128l21.2 56.5c1.7 4.5 6 7.5 10.8 7.5s9.1-3 10.8-7.5L448 128l56.5-21.2c4.5-1.7 7.5-6 7.5-10.8s-3-9.1-7.5-10.8L448 64 426.8 7.5C425.1 3 420.8 0 416 0s-9.1 3-10.8 7.5L384 64 327.5 85.2c-4.5 1.7-7.5 6-7.5 10.8z" />
                        </svg>
                        new
                      </div>
                    </div>
                  </router-link>
                </template>
              </div>
            </div>

            <!-- LLM Visibility Section -->
            <div>
              <p class="text-xs font-light text-gray-400 uppercase tracking-wider mb-3">
                LLM Visibility
              </p>
              <div class="space-y-1">
                <template v-for="(item, index) in authorityBuildingSubmodules.slice(
                  4,
                  5
                )" :key="item.path || item.name">
                  <router-link :to="item.path"
                    class="flex items-center px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                    :class="{
                      'text-purple-400 bg-purple-600/10':
                        currentRoute === item.path,
                    }" @click="setActiveRoute(item.path)">
                    <component :is="item.icon" class="w-4 h-4 mr-3" />
                    <span class="flex-1">{{ item.name }}</span>
                    <div v-if="item.isNew" class="flex items-center ml-2">
                      <div class="bg-purple-600 text-white text-[9px] px-2 py-0.5 rounded flex items-center">
                        <svg class="w-2 h-2 mr-1" fill="currentColor" viewBox="0 0 512 512">
                          <path
                            d="M320 96c0 4.8 3 9.1 7.5 10.8L384 128l21.2 56.5c1.7 4.5 6 7.5 10.8 7.5s9.1-3 10.8-7.5L448 128l56.5-21.2c4.5-1.7 7.5-6 7.5-10.8s-3-9.1-7.5-10.8L448 64 426.8 7.5C425.1 3 420.8 0 416 0s-9.1 3-10.8 7.5L384 64 327.5 85.2c-4.5 1.7-7.5 6-7.5 10.8z" />
                        </svg>
                        new
                      </div>
                    </div>
                  </router-link>
                </template>
              </div>
            </div>

            <!-- Digital PR Section -->
            <div>
              <p class="text-xs font-light text-gray-400 uppercase tracking-wider mb-3">
                Digital PR
              </p>
              <div class="space-y-1">
                <template v-for="(item, index) in authorityBuildingSubmodules.slice(5)" :key="item.path || item.name">
                  <router-link :to="item.path"
                    class="flex items-center px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                    :class="{
                      'text-purple-400 bg-purple-600/10':
                        currentRoute === item.path,
                    }" @click="setActiveRoute(item.path)">
                    <component :is="item.icon" class="w-4 h-4 mr-3" />
                    <span class="flex-1">{{ item.name }}</span>
                    <div v-if="item.isBeta" class="flex items-center ml-2">
                      <div class="bg-gray-600 text-white text-[9px] px-2 py-0.5 rounded">
                        beta
                      </div>
                    </div>
                  </router-link>
                </template>
              </div>
            </div>
          </div>

          <!-- Backlinks Menu -->
          <div v-if="activeMenu === 'backlinks'" class="p-4">
            <div class="space-y-1">
              <template v-for="item in backlinksSubmodules" :key="item.path">
                <router-link v-if="!item.disabled" :to="item.path"
                  class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                  :class="{
                    'text-blue-400 bg-blue-600/10': currentRoute === item.path,
                  }" @click="setActiveRoute(item.path)">
                  <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                  </svg>
                  {{ item.name }}
                </router-link>
                <div v-else class="flex items-center px-3 py-3 text-sm text-gray-500 opacity-50 cursor-not-allowed">
                  <svg class="w-4 h-4 mr-3 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                  </svg>
                  {{ item.name }}
                </div>
              </template>
            </div>
          </div>

          <!-- Local SEO Menu -->
          <div v-if="activeMenu === 'localseo'" class="p-4">
            <div class="space-y-1">
              <template v-for="item in localSeoSubmodules" :key="item.path">
                <router-link v-if="!item.hasSubmenu" :to="item.path"
                  class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                  :class="{
                    'text-blue-400 bg-blue-600/10': currentRoute === item.path,
                  }" @click="setActiveRoute(item.path)">
                  <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                  </svg>
                  {{ item.name }}
                </router-link>

                <!-- GBP Automations with submenu -->
                <div v-else class="space-y-1">
                  <div class="flex items-center px-3 py-3 text-sm text-gray-300 font-medium">
                    <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                    </svg>
                    {{ item.name }}
                    <div class="ml-2">
                      <div class="bg-blue-600 text-white text-[9px] px-2 py-0.5 rounded">
                        beta
                      </div>
                    </div>
                  </div>
                  <div class="ml-6 space-y-1">
                    <router-link v-for="subItem in gbpAutomationsSubmodules" :key="subItem.path" :to="subItem.path"
                      class="flex items-center px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                      :class="{
                        'text-blue-400 bg-blue-600/10':
                          currentRoute === subItem.path,
                      }" @click="setActiveRoute(subItem.path)">
                      <svg class="w-3 h-3 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                      </svg>
                      {{ subItem.name }}
                      <div v-if="subItem.name === 'GBP Optimization'" class="ml-2">
                        <div class="bg-green-600 text-white text-[9px] px-2 py-0.5 rounded">
                          new
                        </div>
                      </div>
                      <div v-else class="ml-2">
                        <div class="bg-blue-600 text-white text-[9px] px-2 py-0.5 rounded">
                          beta
                        </div>
                      </div>
                    </router-link>
                  </div>
                </div>
              </template>
            </div>
          </div>

          <!-- Help Menu -->
          <div v-if="activeMenu === 'help'" class="p-4">
            <div class="space-y-1">
              <router-link to="/dashboard/help/report-builder"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-blue-400 bg-blue-600/10':
                    currentRoute === '/dashboard/help/report-builder',
                }" @click="setActiveRoute('/dashboard/help/report-builder')">
                <svg class="w-4 h-4 mr-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                Report Builder Help
              </router-link>
              <router-link to="/dashboard/help/authority-building"
                class="flex items-center px-3 py-3 text-sm text-gray-300 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors"
                :class="{
                  'text-blue-400 bg-blue-600/10':
                    currentRoute === '/dashboard/help/authority-building',
                }" @click="setActiveRoute('/dashboard/help/authority-building')">
                <svg class="w-4 h-4 mr-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                Authority Building Help
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick, computed } from "vue";
import { useUiStore } from '@/store/ui'
import { useRoute, useRouter } from "vue-router";
import PagePruning from "../modules/myaio-audit/PagePruning.vue";
import { useAuthStore } from '@/store/auth'

// Define emits for parent component communication
const emit = defineEmits(['submenu-toggle']);

const route = useRoute();
const router = useRouter();
const currentRoute = ref("/dashboard");
const activeMenu = ref(null);
const uiStore = useUiStore()
const showPagePruningModal = ref(false);
const showMoreDropdown = ref(false);
const submenuRef = ref(null);

const authStore = useAuthStore()

// Import icons from separate file
import {
  FileIcon,
  CloudIcon,
  ListIcon,
  LinkIcon,
  QIcon,
  TargetIcon,
  InboxIcon,
  PlaneIcon,
  MemoIcon,
} from "../assets/icons.js";

// Submodules data
const isGbpConnected = computed(() => !!authStore.user?.gbp_connected)
const isGscConnected = computed(() => !!authStore.user?.gsc_connected)

const gbpRestrictedPaths = [
  "/dashboard/gbp-galactic/my-tasks",
  "/dashboard/gbp-galactic/posts",
  "/dashboard/gbp-galactic/reviews",
  "/dashboard/gbp-galactic/QAs",
  "/dashboard/gbp-galactic/seo-heatmaps",
  "/dashboard/gbp-galactic/local-citations",
  "/dashboard/gbp-galactic/kml-generator",
]

const gscRestrictedPaths = [
  "/dashboard/site-metrics/gsc/keywords",
  "/dashboard/site-metrics/gsc/pages",
  "/dashboard/site-metrics/gsc/site-events",
]

const requiresGbp = (path) => gbpRestrictedPaths.includes(path)
const requiresGsc = (path) => gscRestrictedPaths.includes(path)

// Add this new method after your other handler methods
const handleGBPTabClick = async (path) => {
  if (!isGbpConnected.value && requiresGbp(path)) {
    return
  }
  setActiveRoute(path);
  await fetchGBPAccessToken();
  router.push(path)
};

const handleGSCTabClick = (path) => {
  if (!isGscConnected.value && requiresGsc(path)) return
  setActiveRoute(path)
  router.push(path)
}

const auditSubmodules = [
  { path: "/dashboard/myaio-audit/overview", name: "Overview" },
  { path: "/dashboard/myaio-audit/audit-overview", name: "Audit Overview" },
  { path: "/dashboard/myaio-audit/page-explorer", name: "Page Explorer" },
  { path: "/dashboard/myaio-audit/domain-level", name: "Domain-level", alwaysEnabled: true },
  { path: "/dashboard/myaio-audit/issues", name: "Issues", alwaysEnabled: true },
  {
    path: "/dashboard/myaio-audit/site-visualization",
    name: "Site Visualization",
  },
  { path: "/dashboard/myaio-audit/live-monitoring", name: "Live Monitoring", alwaysEnabled: true },
];

const ppcSubmodules = [
  { path: "/dashboard/myaio-ppc/google-ads", name: "MY AIO Google Ads" },
  { path: "/dashboard/myaio-ppc/meta-ads", name: "MY AIO Meta Ads" },
];

const contentSubmodules = [
  { path: "/dashboard/content/content-genius", name: "Content Genius" },
  { path: "/dashboard/content/onpage-audit", name: "Onpage Audit" },
  { path: "/dashboard/content/topical-maps", name: "Topical Maps" },
  { path: "/dashboard/content/content-planner", name: "Content Planner" },
  { path: "/dashboard/content/scholar", name: "Scholar" },
  { path: "/dashboard/content/meta-generator", name: "Meta Generator" },
  {
    path: "/dashboard/content/ai-content-templates",
    name: "AI Content Templates",
  },
  { path: "/dashboard/content/content-rewriting", name: "Content Rewriting" },
];

const keywordTools = [
  {
    path: "/dashboard/research/keyword-magic-tool",
    name: "Keyword Magic Tool",
    isBeta: true,
  },
  {
    path: "/dashboard/research/keyword-rank-tracker",
    name: "Keyword Rank Tracker",
  },
];

const reportBuilderTools = [
  { 
    name: "Reports List",
    path: "/dashboard/report-builder/projects-list",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" /></svg>',
  },
  // { path: "/dashboard/report-builder/full-report", name: "Full Report" },
  // { path: "/dashboard/report-builder/detail", name: "Individual Reports" },
];

const siteMetricsSubmodules = [
  {
    name: "Overview",
    path: "/dashboard/site-metrics/overview",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" /></svg>',
  },
  {
    name: "Keywords",
    path: "/dashboard/site-metrics/keywords",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 2 2 0 012 2 1 1 0 102 0 4 4 0 00-4-4z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Pages",
    path: "/dashboard/site-metrics/pages",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Subdomains",
    path: "/dashboard/site-metrics/subdomains",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.527-1.912 6.01 6.01 0 012.186.434l.058.035a1 1 0 00.868-1.712A8.01 8.01 0 0010 2 8.01 8.01 0 002.25 4.935a1 1 0 00.868 1.712 6.011 6.011 0 011.214.38z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Backlinks",
    path: "/dashboard/site-metrics/backlinks",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0l-1.5-1.5a2 2 0 112.828-2.828l1.5 1.5l3-3zm-10 5a2 2 0 012.828 0l1.5 1.5a2 2 0 010 2.828l-3 3a2 2 0 11-2.828-2.828l3-3l-1.5-1.5a2 2 0 010-2.828z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Competitors",
    path: "/dashboard/site-metrics/competitors",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" /></svg>',
  },
  {
    name: "Overview",
    path: "/dashboard/site-metrics/gsc/overview",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" /></svg>',
  },
  {
    name: "Keywords",
    path: "/dashboard/site-metrics/gsc/keywords",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 2 2 0 012 2 1 1 0 102 0 4 4 0 00-4-4z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Pages",
    path: "/dashboard/site-metrics/gsc/pages",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" /></svg>',
  },
  {
    name: "Site Events",
    path: "/dashboard/site-metrics/gsc/site-events",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" /></svg>',
  },
];

const gbpGalacticSubmodules = [
  {
    name: "Overview",
    path: "/dashboard/gbp-galactic/overview",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" /></svg>',
  },
  {
    name: "My Tasks",
    path: "/dashboard/gbp-galactic/my-tasks",
    icon: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
  <path d="M13.0476 7.01049H9.31091C9.01909 7.01049 8.7771 6.76849 8.7771 6.47668C8.7771 6.18486 9.01909 5.94287 9.31091 5.94287H13.0476C13.3394 5.94287 13.5814 6.18486 13.5814 6.47668C13.5814 6.76849 13.3465 7.01049 13.0476 7.01049Z" fill="#F2F0F0"/>
  <path d="M5.57243 7.55107C5.4372 7.55107 5.30197 7.50125 5.1952 7.39449L4.6614 6.86066C4.45499 6.65425 4.45499 6.31261 4.6614 6.10621C4.8678 5.8998 5.20944 5.8998 5.41584 6.10621L5.57243 6.26279L6.79663 5.03859C7.00303 4.83219 7.34467 4.83219 7.55108 5.03859C7.7575 5.245 7.7575 5.58664 7.55108 5.79304L5.94965 7.39449C5.85001 7.49413 5.71478 7.55107 5.57243 7.55107Z" fill="#F2F0F0"/>
  <path d="M13.0476 11.9927H9.31091C9.01909 11.9927 8.7771 11.7507 8.7771 11.4589C8.7771 11.167 9.01909 10.925 9.31091 10.925H13.0476C13.3394 10.925 13.5814 11.167 13.5814 11.4589C13.5814 11.7507 13.3465 11.9927 13.0476 11.9927Z" fill="#F2F0F0"/>
  <path d="M5.57243 12.5337C5.4372 12.5337 5.30197 12.4839 5.1952 12.3771L4.6614 11.8433C4.45499 11.6369 4.45499 11.2953 4.6614 11.0889C4.8678 10.8825 5.20944 10.8825 5.41584 11.0889L5.57243 11.2455L6.79663 10.0213C7.00303 9.81485 7.34467 9.81485 7.55108 10.0213C7.7575 10.2277 7.7575 10.5693 7.55108 10.7757L5.94965 12.3771C5.85001 12.4768 5.71478 12.5337 5.57243 12.5337Z" fill="#F2F0F0"/>
  <path d="M11.1822 16.3557H6.91177C3.047 16.3557 1.39575 14.7045 1.39575 10.8397V6.56924C1.39575 2.70447 3.047 1.05322 6.91177 1.05322H11.1822C15.047 1.05322 16.6982 2.70447 16.6982 6.56924V10.8397C16.6982 14.7045 15.047 16.3557 11.1822 16.3557ZM6.91177 2.12084C3.63063 2.12084 2.46337 3.2881 2.46337 6.56924V10.8397C2.46337 14.1208 3.63063 15.2881 6.91177 15.2881H11.1822C14.4634 15.2881 15.6306 14.1208 15.6306 10.8397V6.56924C15.6306 3.2881 14.4634 2.12084 11.1822 2.12084H6.91177Z" fill="#F2F0F0"/>
</svg>`,
  },
  {
    name: "Posts",
    path: "/dashboard/gbp-galactic/posts",
    icon: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
  <path d="M15.8396 3.18428L14.4241 1.76881C13.9928 1.33748 13.2908 1.33748 12.8592 1.76881L7.38142 7.24659C7.15768 7.47009 7.01414 7.76642 6.97713 8.08055L6.70666 10.3748C6.68958 10.5191 6.73964 10.6633 6.84237 10.7658C6.93182 10.8553 7.05282 10.9049 7.17785 10.9049C7.19636 10.9049 7.21486 10.9037 7.23337 10.9015L9.52764 10.6311C9.84177 10.5938 10.1381 10.4503 10.3616 10.2268L15.8394 4.74899C16.2707 4.31766 16.2707 3.61562 15.8394 3.18405L15.8396 3.18428ZM9.69087 9.55605C9.61732 9.6296 9.52005 9.67657 9.41684 9.68891L7.71974 9.88892L7.91975 8.19206C7.93185 8.08862 7.97907 7.99134 8.05262 7.91803L12.2169 3.7537L13.8552 5.39196L9.69087 9.55605ZM15.1687 4.07827L14.5262 4.72076L12.8879 3.0825L13.5304 2.44001C13.5612 2.4094 13.6016 2.39398 13.6419 2.39398C13.6822 2.39398 13.7226 2.4094 13.7534 2.44001L15.1689 3.85548C15.2303 3.91693 15.2301 4.01706 15.1687 4.07827Z" fill="#F2F0F0"/>
  <path d="M14.3833 7.07477C14.1214 7.07477 13.9088 7.28735 13.9088 7.54928V13.782C13.9088 14.3054 13.4831 14.731 12.9597 14.731H3.82774C3.30435 14.731 2.87871 14.3054 2.87871 13.782L2.87871 4.65001C2.87871 4.12662 3.30435 3.70098 3.82774 3.70098H10.0605C10.3224 3.70098 10.535 3.4884 10.535 3.22647C10.535 2.96454 10.3224 2.75195 10.0605 2.75195L3.82774 2.75195C2.7812 2.75195 1.92969 3.60347 1.92969 4.65001L1.92969 13.782C1.92969 14.8286 2.7812 15.6801 3.82774 15.6801H12.9597C14.0063 15.6801 14.8578 14.8286 14.8578 13.782V7.54928C14.8578 7.28735 14.6452 7.07477 14.3833 7.07477Z" fill="#F2F0F0"/>
  <path d="M5.58675 9.95557H3.99429C3.73236 9.95557 3.51978 10.1681 3.51978 10.4301C3.51978 10.692 3.73236 10.9046 3.99429 10.9046H5.58675C5.84869 10.9046 6.06127 10.692 6.06127 10.4301C6.06127 10.1681 5.84869 9.95557 5.58675 9.95557Z" fill="#F2F0F0"/>
  <path d="M3.5144 12.2609C3.5144 12.5228 3.72699 12.7354 3.98892 12.7354H12.8009C13.0628 12.7354 13.2754 12.5228 13.2754 12.2609C13.2754 11.999 13.0628 11.7864 12.8009 11.7864H3.98892C3.72699 11.7864 3.5144 11.999 3.5144 12.2609Z" fill="#F2F0F0"/>
</svg>`,
  },
  {
    name: "Reviews",
    path: "/dashboard/gbp-galactic/reviews",
    icon: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
  <path d="M14.6272 2.30273C15.4728 2.30273 16.1611 2.99041 16.1614 3.83594V13.2168C16.1614 14.0625 15.4729 14.751 14.6272 14.751H11.0032L9.33911 16.415C9.26097 16.4932 9.15465 16.537 9.04419 16.5371C8.93358 16.5371 8.82747 16.4932 8.74927 16.415L7.08423 14.751H3.46021C2.61448 14.751 1.92603 14.0625 1.92603 13.2168L1.92603 3.83594C1.92626 2.99041 2.61463 2.30273 3.46021 2.30273L14.6272 2.30273ZM3.46021 3.13672C3.07454 3.13672 2.76025 3.45032 2.76001 3.83594L2.76001 13.2168C2.76001 13.6026 3.07439 13.917 3.46021 13.917H7.25708C7.36769 13.917 7.4738 13.9609 7.552 14.0391L9.04419 15.5303L10.5354 14.0391C10.6135 13.9609 10.7198 13.9171 10.8303 13.917H14.6272C15.013 13.917 15.3274 13.6026 15.3274 13.2168V3.83594C15.3272 3.45032 15.0129 3.13672 14.6272 3.13672L3.46021 3.13672ZM9.04419 4.53613C9.20284 4.53623 9.348 4.62631 9.41821 4.76855L10.4094 6.77734L12.6262 7.09961C12.7833 7.12243 12.9141 7.23277 12.9631 7.38379C13.0122 7.53476 12.9714 7.70073 12.8577 7.81152L11.2532 9.375L11.6282 11.5605C11.635 11.5904 11.6389 11.6214 11.6389 11.6533C11.6389 11.8832 11.4527 12.0697 11.2229 12.0703H11.2209C11.1546 12.0703 11.0876 12.0545 11.0266 12.0225L9.04419 10.9805L7.06079 12.0225C6.92031 12.0963 6.74979 12.0845 6.62134 11.9912C6.49306 11.8979 6.42948 11.7394 6.4563 11.583L6.83423 9.375L5.22974 7.81152C5.11618 7.70076 5.0753 7.53468 5.12427 7.38379C5.17333 7.23281 5.30413 7.12246 5.46118 7.09961L7.67798 6.77734L8.67017 4.76855C8.74045 4.6263 8.88552 4.53613 9.04419 4.53613Z" fill="#F2F0F0"/>
</svg>`,
  },
  {
    name: "Q&As",
    path: "/dashboard/gbp-galactic/QAs",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" /></svg>',
  },
  {
    name: "Local SEO Heatmaps",
    path: "/dashboard/gbp-galactic/seo-heatmaps",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11 17a1 1 0 01-2 0V5a1 1 0 112 0v12z" /><path d="M5 11a1 1 0 000 2h10a1 1 0 100-2H5z" /></svg>',
  },
  {
    name: "Local Citations",
    path: "/dashboard/gbp-galactic/local-citations",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11 17a1 1 0 01-2 0V5a1 1 0 112 0v12z" /><path d="M5 11a1 1 0 000 2h10a1 1 0 100-2H5z" /></svg>',
  },
  {
    name: "KML Generator",
    path: "/dashboard/gbp-galactic/kml-generator",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11 17a1 1 0 01-2 0V5a1 1 0 112 0v12z" /><path d="M5 11a1 1 0 000 2h10a1 1 0 100-2H5z" /></svg>',
  },
  {
    name: "Local GBP Report",
    path: "/dashboard/gbp-galactic/gbp-report",
    icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" /></svg>',
  },
];

const user = JSON.parse(localStorage.getItem("user") || "{}");
const projectUrl = user?.project_url;

// Toggle menu
const toggleMenu = (menu) => {
  if (activeMenu.value === menu) {
    activeMenu.value = null;
  } else {
    activeMenu.value = menu;
  }
};

const authorityBuildingSubmodules = [
  {
    path: "/dashboard/authority-building/PrDistribution",
    name: "PR Distribution",
    icon: FileIcon,
    isNew: true,
  },
  {
    path: "/dashboard/authority-building/CloudStack",
    name: "Cloud Stacks",
    icon: CloudIcon,
    isNew: true,
  },
  {
    path: "/dashboard/authority-building/Indexer",
    name: "Indexer",
    icon: ListIcon,
    isNew: true,
  },
  {
    name: "Link Building Exchange",
    externalUrl:
      "https://app.linklaboratory.com?jwtToken=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ0b2tlbl90eXBlIjoic2xpZGluZyIsImV4cCI6MTc2NjAwMDA2NCwianRpIjoiNGE5NWM3NGM4MjY4NGZiNzgyNjMzZTRjNGQwNzg3NjAiLCJyZWZyZXNoX2V4cCI6MTc2NjAwMDA2NCwidXNlcl9pZCI6MjA3MDQ5LCJjdXN0b21lciI6eyJpZCI6ODcyNTksImVtYWlsIjoiY2VvQG15YWlvLmNvbSIsInRlYW1faWRzIjpbXSwiaXNfc3Vic2NyaWJlciI6dHJ1ZSwicXVvdGEiOnt9LCJwbGFuIjoiUFJPIiwic2VhdHMiOjUsInRpbWV6b25lIjpudWxsLCJpc193aGl0ZWxhYmVsIjp0cnVlLCJ3aGl0ZWxhYmVsX2RvbWFpbiI6ImRhc2hib2FyZC5teWFpby5jb20iLCJ3aGl0ZWxhYmVsX290dG8iOiJNWSBBSU8iLCJpc192ZW5kYXN0YV9jbGllbnQiOmZhbHNlLCJwaG9uZV9udW1iZXIiOiIrMTM0NzIwNjM5NDMiLCJjb21wYW55X25hbWUiOiJCcmlhbiIsImxvZ28iOiJodHRwczovL3N0b3JhZ2UuZ29vZ2xlYXBpcy5jb20vbGlua2dyYXBoLWN1c3RvbWVyLWxvZ28vQWlvX0xvZ29fMTc0NDc0NDYyNjI4Ni5wbmc_WC1Hb29nLUFsZ29yaXRobT1HT09HNC1SU0EtU0hBMjU2JlgtR29vZy1DcmVkZW50aWFsPWdjcy1mdWxsLWFjY2VzcyU0MG9yZ2FuaWMtcnVsZXItMjA3MTIzLmlhbS5nc2VydmljZWFjY291bnQuY29tJTJGMjAyNTA2MjAlMkZhdXRvJTJGc3RvcmFnZSUyRmdvb2c0X3JlcXVlc3QmWC1Hb29nLURhdGU9MjAyNTA2MjBUMTkzNDI0WiZYLUdvb2ctRXhwaXJlcz04NjQwMCZYLUdvb2ctU2lnbmVkSGVhZGVycz1ob3N0JlgtR29vZy1TaWduYXR1cmU9MDcyY2M1NjBmZGJmMDlkZWFjMGU3YTFlNWQ1MzNiZWFkYmI0ZmVhMTg5OGMxNzYwYzQwYTZhZTkyNjAyMzIwNDc3NTliOTY2YTczNTQ0NDY3ODA2YmI0NmRhNWFlZTAxNTgwYzI2YjY1MjBmNzk1Mzk1NThlYjlkOWJkMTIwZDI3YmM5NzQyN2Q2NGM3MzExNWYyMGJjM2QzODFkZTQ3YjA1NmM2ZmNhOTQyNjU1MDgwNWEyMjVhN2M0ZDVlNDcyOTM1MjAwMGZkYjRiNGIxNDI2OGEwZTEwZGZlZGJiYmM3YzdjYWU1NWU5Y2I0NTIxNmVkNGY2NjZkOTFjZWY5NDY2YTdmNzA2ZWY3NjRiMWFmZjJhYmFkNzFkOTVhZTBkYmJlYmY0ZjIzOWY2NDIwMWEwZjg0MDc0NDk4NmE5ZmM5OThlNDA1ODBkMWFmODVjODY5OGIzYzZhZTVmNWY4NTU2NmM5YjUwZDA1MjRkMWZkOTcyMmEzMDA4MDMxYjQ4YzlhOTA5MTAzOTkxNjA5NzlhM2UyMDJmNDE0YTEzZjdlMjYzMjY5MTZmZDRkZWZlMTM2NjZhYzI1MDg3YzM5YzcyODlkMDI2YWY0M2VhNTQ4YjI4OTEyYmE0MmE0YTQ1MDkzMmZlMTY0MDczYmFiMTlhZGZmNmI4MTI0NzJmNzUiLCJzaG91bGRfY2hpbGRyZW5fcmVjZWl2ZV9lbWFpbHMiOnRydWUsInJlZ2lzdHJhdGlvbl9zb3VyY2UiOiJkYXNoYm9hcmRfbWFpbiIsImFkZG9uX2lzX2FjdGl2ZSI6dHJ1ZSwic2VhcmNoYXRsYXNfYXBpX2tleSI6ImM2MDllYWM5MTlhYWM4Y2JjOWY5YmRkNzBlZjM5ZDk0In19.DyKQwq7j6Tjawt1zZKrmUJGfp2Z0WsUd8aDDUR219mU",
    icon: LinkIcon,
  },
  {
    path: "/dashboard/authority-building/Quest",
    name: "QUEST LLM Visibility",
    icon: QIcon,
    isNew: true,
  },
  {
    path: "/dashboard/authority-building/Campaigns",
    name: "Campaigns",
    icon: TargetIcon,
    isBeta: true,
  },
  {
    path: "/dashboard/authority-building/Inbox",
    name: "Inbox",
    icon: InboxIcon,
    isBeta: true,
  },
  {
    path: "/dashboard/authority-building/Sent",
    name: "Sent",
    icon: PlaneIcon,
    isBeta: true,
  },
  {
    path: "/dashboard/authority-building/Template",
    name: "Templates",
    icon: MemoIcon,
    isBeta: true,
  },
];

const backlinksSubmodules = [
  { path: "/backlinks/backlink-researcher", name: "Backlink Research" },
  { path: "/backlinks/backlink-gap-analysis", name: "Link Gap Analysis" },
  { path: "/backlinks/backlink-profile-analysis", name: "Compare Backlinks" },
  {
    path: "/backlinks/topical-relevance",
    name: "Topical Relevance",
    disabled: true,
  },
  {
    path: "/backlinks/backlink-velocity",
    name: "Backlink Velocity",
    disabled: true,
  },
];

const localSeoSubmodules = [
  { path: "/local-seo/seo-projects-list", name: "My Businesses" },
  { path: "/local-seo/local-seo", name: "Local SEO Heatmap" },
  { path: "/local-seo/local-citations", name: "Local Citations" },
  { path: "/local-seo/kml-generator", name: "Kml Generator" },
  {
    path: "/local-seo/gbp-automations/my-tasks",
    name: "GBP Automations",
    hasSubmenu: true,
  },
  { path: "/local-search-results", name: "Local SERPs" },
  { path: "/local-seo/ai-gmb-writer", name: "AI GBP Writer" },
];

const gbpAutomationsSubmodules = [
  { path: "/local-seo/gbp-automations/my-tasks", name: "My Tasks" },
  { path: "/local-seo/gbp-automations/posts", name: "Posts" },
  { path: "/local-seo/gbp-automations/reviews", name: "Reviews" },
  {
    path: "/local-seo/gbp-automations/questions-and-answers",
    name: "Questions & Answers",
  },
  { path: "/local-seo/gbp-automations/optimization", name: "GBP Optimization" },
];

// Handle menu click - different behavior for menu items with/without submenus
const handleMenuClick = async (menu, defaultRoute) => {
  const menusWithSubmenus = [
    "audit",
    "ppc",
    "content",
    "metrics",
    "more",
    "help",
    "keywords",
    "report-builder",
    "gbp",
    "Authority Building",
    "Backlinks",
    "Local SEO",
  ];

  if (menu === 'gbp') {
    await fetchGBPAccessToken();
  }

  if (menusWithSubmenus.includes(menu)) {
    activeMenu.value = menu;
    setActiveRoute(defaultRoute);
    router.push(defaultRoute);
  } else {
    activeMenu.value = null;
    setActiveRoute(defaultRoute);
    router.push(defaultRoute);
  }
};

const handleMoreMenuClick = () => {
  showMoreDropdown.value = !showMoreDropdown.value;
  activeMenu.value = null;
};

// Add this function to fetch and store GBP access token
const fetchGBPAccessToken = async () => {
  if (!authStore.user?.gbp_connected) {
    console.log('GBP not connected, skipping token fetch');
    return;
  }

  try {
    const userId = authStore.user?.id;
    if (!userId) {
      console.error('User ID not found');
      return;
    }

    const response = await fetch(`/api/gbp/get-access/${userId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    });

    if (!response.ok) {
      throw new Error(`Failed to fetch GBP access token: ${response.statusText}`);
    }

    const data = await response.json();

    if (data.access_token) {
      localStorage.setItem('gbp_access_token', data.access_token);
      return data.access_token;
    }
  } catch (error) {
    console.error('Error fetching GBP access token:', error);
  }
};

// Reflect submenu open state into UI store
watch(activeMenu, (v) => {
  uiStore.setSubmenuOpen(!!v)
  uiStore.setSidebarOpen(!!v)
}, { immediate: true })

const closeMoreDropdown = () => {
  showMoreDropdown.value = false;
};

const handleAuthorityBuildingClick = () => {
  showMoreDropdown.value = false;
  activeMenu.value = "authority";
  setActiveRoute("/dashboard/authority-building/PrDistribution");
  router.push("/dashboard/authority-building/PrDistribution");
};

const handleBacklinksClick = () => {
  showMoreDropdown.value = false;
  activeMenu.value = "backlinks";
  setActiveRoute("/backlinks/backlink-researcher");
  router.push("/backlinks/backlink-researcher");
};

const handleLocalSEOClick = () => {
  showMoreDropdown.value = false;
  activeMenu.value = "localseo";
  setActiveRoute("/local-seo/seo-projects-list");
  router.push("/local-seo/seo-projects-list");
};

// UPDATED: Enhanced closeMenu with immediate pointer-events disable
const closeMenu = () => {
  // Get the submenu element and immediately disable pointer events
  if (submenuRef.value) {
    submenuRef.value.style.pointerEvents = 'none';
  }
  
  activeMenu.value = null;
  
  // Ensure UI updates immediately
  nextTick(() => {
    uiStore.setSubmenuOpen(false);
    uiStore.setSidebarOpen(false);
  });
};

const handleSubmenuClosed = () => {
  // Force a reflow to ensure the DOM is updated
  nextTick(() => {
    emit('submenu-toggle', false);
  });
};

// Get menu title
const getMenuTitle = (menu) => {
  const titles = {
    projects: "Projects",
    audit: "MY AIO & Audit",
    ppc: "MY AIO PPC",
    content: "Content",
    metrics: "Site Metrics",
    authority: "Authority Building",
    keywords: "Keywords",
    gbp: "GBP Galactic",
    backlinks: "Backlinks",
    localseo: "Local SEO",
    more: "More",
    agency: "Agency Whitelabel",
    help: "Help",
  };
  return titles[menu] || "";
};

// Set active route
const setActiveRoute = (path) => {
  currentRoute.value = path;
};

// Watch for activeMenu changes and emit submenu toggle events
watch(activeMenu, (newValue, oldValue) => {
  emit('submenu-toggle', !!newValue);
});

// Watch route changes
watch(
  () => route.path,
  async (newPath) => {
    currentRoute.value = newPath;

    if (newPath.includes('/dashboard/content')) {
      activeMenu.value = 'content';
    } else if (newPath.includes('/dashboard/myaio-audit')) {
      activeMenu.value = 'audit';
    } else if (newPath.includes('/dashboard/myaio-ppc')) {
      activeMenu.value = 'ppc';
    } else if (newPath.includes('/dashboard/site-metrics')) {
      activeMenu.value = 'metrics';
    } else if (newPath.includes('/dashboard/keywords')) {
      activeMenu.value = 'keywords';
    } else if (newPath.includes('/dashboard/gbp-galactic')) {
      if (!isGbpConnected.value && requiresGbp(newPath)) {
        return
      }
      activeMenu.value = 'gbp';
      await fetchGBPAccessToken();
    } else if (newPath.includes('/dashboard/site-metrics/gsc')) {
      if (!isGscConnected.value && requiresGsc(newPath)) {
        return
      }
      activeMenu.value = 'metrics'
    }
    else if (newPath.includes('/backlinks')) {
      activeMenu.value = 'backlinks';
    } else if (newPath.includes('/local-seo')) {
      activeMenu.value = 'localseo';
    } else if (newPath.includes('/dashboard/authority-building')) {
      activeMenu.value = 'authority';
    } else if (newPath.includes('/dashboard/report-builder')) {
      activeMenu.value = 'report-builder';
    } else {
      // For other routes, don't change activeMenu to keep current state
    }
  }
);

// Set initial route on mount
onMounted(async () => {
  const initialPath = route.path || "/dashboard";
  currentRoute.value = initialPath;

  if (initialPath.includes('/dashboard/content')) {
    activeMenu.value = 'content';
  } else if (initialPath.includes('/dashboard/myaio-audit')) {
    activeMenu.value = 'audit';
  } else if (initialPath.includes('/dashboard/myaio-ppc')) {
    activeMenu.value = 'ppc';
  } else if (initialPath.includes('/dashboard/site-metrics')) {
    activeMenu.value = 'metrics';
  } else if (initialPath.includes('/dashboard/keywords')) {
    activeMenu.value = 'keywords';
  } else if (initialPath.includes('/dashboard/gbp-galactic')) {
    activeMenu.value = 'gbp';
    await fetchGBPAccessToken();
  } else if (initialPath.includes('/dashboard/site-metrics/gsc')) {
    if (!isGscConnected.value && requiresGsc(initialPath)) {
    }
    activeMenu.value = 'metrics'
  }
  else if (initialPath.includes('/backlinks')) {
    activeMenu.value = 'backlinks';
  } else if (initialPath.includes('/local-seo')) {
    activeMenu.value = 'localseo';
  } else if (initialPath.includes('/dashboard/authority-building')) {
    activeMenu.value = 'authority';
  } else if (initialPath.includes('/dashboard/report-builder')) {
    activeMenu.value = 'report-builder';
  }

  emit('submenu-toggle', !!activeMenu.value);
  document.title = 'MyAIO';
});

// Add these methods at the end of your script setup
const handlePagePruningUpdate = (settings) => {
  console.log("Page Pruning settings updated:", settings);
  showPagePruningModal.value = false;
};

const handleConnectGSC = () => {
  console.log("Connect new GSC account");
};

const handleConnectGA4 = () => {
  console.log("Connect new GA4 account");
};

const handleReportBuilderClick = () => {
  showMoreDropdown.value = false;
  activeMenu.value = "report-builder";
  setActiveRoute("/dashboard/report-builder/projects-list");
  router.push("/dashboard/report-builder/projects-list");
};

// v-click-outside directive for More dropdown
import { getCurrentInstance } from "vue";

const vClickOutside = {
  mounted(el, binding) {
    el.__vueClickOutside__ = function (event) {
      if (!(el === event.target || el.contains(event.target))) {
        binding.value(event);
      }
    };
    document.body.addEventListener("mousedown", el.__vueClickOutside__);
  },
  unmounted(el) {
    document.body.removeEventListener("mousedown", el.__vueClickOutside__);
    el.__vueClickOutside__ = null;
  },
};

const instance = getCurrentInstance();
if (instance && instance.appContext && instance.appContext.app) {
  instance.appContext.app.directive("click-outside", vClickOutside);
}
</script>

<style scoped>
/* CRITICAL FIX: Pointer events management */
.sidebar {
  pointer-events: auto;
  z-index: 20;
}

/* Submenu panel - allow clicks when visible */
.submenu-panel {
  pointer-events: auto;
}

/* CRITICAL: Disable clicks when submenu is closing */
.transition-all.opacity-0,
.transition-all.translate-x-\[-100\%\] {
  pointer-events: none !important;
  visibility: hidden !important;
}

/* Ensure proper stacking context */
aside, 
aside + div {
  position: relative;
}

/* Custom scrollbar */
.custom-scrollbar {
  scrollbar-width: thin;
  scrollbar-color: #374151 #151820;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: #151820;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #374151;
  border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #4b5563;
}

/* Navigation item styling */
.nav-item {
  position: relative;
  overflow: hidden;
}

.nav-item:hover {
  background-color: rgba(255, 255, 255, 0.05);
}

.nav-item.active {
  background: linear-gradient(360deg,
      rgba(59, 130, 246, 0.15) 50%,
      rgba(59, 130, 246, 0.15) 50%,
      transparent 100%);
}
</style>