<template>
  <div class="min-h-screen ">
    <!-- Header -->
    <div class=" text-white">
      <div class="container mx-auto px-4 py-6 mb-12">
        <h1 class="text-2xl font-bold mb-2">GBP Optimization</h1>
        <p class="text-gray-300">Get clear, actionable recommendations to improve your Google Business Profile for better local ranking.</p>
        
        <div class="flex items-center gap-6 mb-8 mt-6">
          <div class="flex flex-col">
            <label class="text-sm font-medium mb-2">Business</label>
            <div class="relative">
              <button 
                @click="showBusinessModal"
                class="bg-white text-gray-900 rounded-lg px-4 py-3 flex items-center justify-between min-w-[500px] hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 384 512">
                    <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                  </svg>
                  <span class="font-medium">{{ selectedBusiness }}</span>
                </div>
                <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 320 512">
                  <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
     <div class="bg-white">
    <div class="container mx-auto px-4 py-6 ">
  
    <!-- Top Controls -->
      <div class="bg-white  shadow-sm border border-gray-200 px-4 py-2 mt-[-100px] rounded-t-lg">
        <div class="flex flex-col lg:flex-row justify-between items-center  gap-4">
          <!-- Left side controls -->
          <div class="flex flex-col sm:flex-col items-start sm:items-start gap-1">
            <!-- Business Dropdown -->
            <BusinessDropdown
                v-model="selectedBusinessData"
                :businesses="googleBusinesses"
                class="w-[50%]"
              />
            
            <div class="text-sm text-gray-700">
              MY AIO Suggestions: <span class="font-semibold">{{ pendingChanges }}</span>
            </div>
            
            <div class="flex items-center gap-2 text-xs text-gray-500">
              <span>Deployed changes require Google approval and may not appear instantly</span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/>
              </svg>
            </div>
          </div>

          <!-- Right side buttons -->
          <div class="flex items-center gap-3">
            <button @click="handleRefresh" class="flex items-center gap-2 px-3 py-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors text-sm">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                <path d="M142.9 142.9c-17.5 17.5-30.1 38-37.8 59.8c-5.9 16.7-24.2 25.4-40.8 19.5s-25.4-24.2-19.5-40.8C55.6 150.7 73.2 122 97.6 97.6c87.2-87.2 228.3-87.5 315.8-1L455 55c6.9-6.9 17.2-8.9 26.2-5.2s14.8 12.5 14.8 22.2l0 128c0 13.3-10.7 24-24 24l-8.4 0c0 0 0 0 0 0L344 224c-9.7 0-18.5-5.8-22.2-14.8s-1.7-19.3 5.2-26.2l41.1-41.1c-62.6-61.5-163.1-61.2-225.3 1z"/>
              </svg>
              <span>Refresh</span>
            </button>

            <button 
              @click="handleDeployChanges"
              :class="[
                'flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                pendingChanges > 0 
                  ? 'bg-green-600 text-white hover:bg-green-700' 
                  : 'bg-gray-300 text-gray-500 cursor-not-allowed'
              ]"
            >
              <span>Deploy all changes</span>
              <span v-if="pendingChanges > 0" class="bg-green-500 text-white px-2 py-1 rounded-full text-xs">{{ pendingChanges }}</span>
            </button>

            <div class="flex items-center gap-2">
              <div class="flex items-center">
                <div class="w-10 h-5 bg-red-500 rounded-full relative">
                  <div class="w-4 h-4 bg-white rounded-full absolute top-0.5 right-0.5"></div>
                </div>
              </div>
              <span class="text-sm text-red-600">GBP Information Not Locked</span>
            </div>
          </div>
        </div>
      </div>
      <!-- Main Grid Layout -->
      <div class="grid grid-cols-1 xl:grid-cols-3 ">
        
        <!-- Data Table -->
        <div class="xl:col-span-2">
          <div class="bg-white  shadow-sm overflow-hidden">
            <!-- Header Row -->
            <div class="grid grid-cols-9 gap-4 px-4 py-2 bg-gray-50 border-b font-semibold text-sm text-gray-700 uppercase tracking-wide">
              <div class="col-span-2">STATUS</div>
              <div class="col-span-3">METRIC</div>
              <div class="col-span-4">VALUE</div>
            </div>

            <!-- Data Rows -->
            <div class="divide-y divide-gray-100">
              <!-- Reviews Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 576 512">
                      <path d="M287.9 0c9.2 0 17.6 5.2 21.6 13.5l68.6 141.3 153.2 22.6c9 1.3 16.5 7.6 19.3 16.3s.5 18.1-5.9 24.5L433.6 328.4l26.2 155.6c1.5 9-2.2 18.1-9.7 23.5s-17.3 6-25.3 1.7l-137-73.2L151 509.1c-8.1 4.3-17.9 3.7-25.3-1.7s-11.2-14.5-9.7-23.5l26.2-155.6L31.1 218.2c-6.5-6.4-8.7-15.9-5.9-24.5s10.3-14.9 19.3-16.3l153.2-22.6L266.3 13.5C270.4 5.2 278.7 0 287.9 0z"/>
                    </svg>
                    <span class="text-sm">Reviews</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm">All answered</span>
                  </div>
                </div>
              </div>

              <!-- Q&A Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                 
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 640 512">
                      <path d="M88.2 309.1c9.8-18.3 6.8-40.8-7.5-55.8C59.4 230.9 48 204 48 176c0-63.5 63.8-128 160-128s160 64.5 160 128s-63.8 128-160 128c-13.1 0-25.8-1.3-37.8-3.6c-10.4-2-21.2-.6-30.7 4.2c-4.1 2.1-8.3 4.1-12.6 6c-16 7.2-32.9 13.5-49.9 18c2.8-4.6 5.4-9.1 7.9-13.6c1.1-1.9 2.2-3.9 3.2-5.9z"/>
                    </svg>
                    <span class="text-sm">Q&A</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm">All answered</span>
                  </div>
                </div>
              </div>

              <!-- Images Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-start hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96 32H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/>
                    </svg>
                    <span class="text-sm">Images</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <div class="flex items-start gap-2">
                    <div class="w-2 h-2 bg-green-600 rounded-full mt-1.5"></div>
                    <div>
                      <div class="text-sm font-medium mb-3">images</div>
                      <div class="flex flex-wrap gap-1">
                        <div v-for="i in 5" :key="i" class="w-12 h-12 bg-gray-200 rounded-md overflow-hidden">
                          <img :src="`https://picsum.photos/48/48?random=${i}`" class="w-full h-full object-cover" alt="Business image">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Name Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 576 512">
                      <path d="M528 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h480c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zm-352 96c35.3 0 64 28.7 64 64s-28.7 64-64 64-64-28.7-64-64 28.7-64 64-64zm256 224H144c-8.8 0-16-7.2-16-16s7.2-16 16-16h288c8.8 0 16 7.2 16 16s-7.2 16-16 16z"/>
                    </svg>
                    <span class="text-sm">Name</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">{{ currentBusinessData?.name || 'Top Notch Movers and delivery' }}</span>
                </div>
              </div>

              <!-- Description Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-start hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 384 512">
                      <path d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14.3-32-32V0H64zM256 0V128H384L256 0z"/>
                    </svg>
                    <span class="text-sm">Description</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">{{ currentBusinessData?.description || 'We are the Leading and Most Reliable Moving Company in Miami and Surrounding Cities. We provide complete one stop moving solution for everything. We are Family Owned and Operated and We treat all of our customers like Family.' }}</span>
                </div>
              </div>

              <!-- Category Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z"/>
                    </svg>
                    <span class="text-sm">Category</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">{{ currentBusinessData?.category || 'Piano moving service' }}</span>
                </div>
              </div>

              <!-- Services Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z"/>
                    </svg>
                    <span class="text-sm">Services</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">{{ currentBusinessData?.services || 'Local moving, Moving-related storage, Moving-related packing, Senior moving, Moving' }}</span>
                </div>
              </div>

              <!-- Attributes Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z"/>
                    </svg>
                    <span class="text-sm">Attributes</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Select Attributes</button>
                </div>
              </div>

              <!-- Address Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 384 512">
                      <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                    </svg>
                    <span class="text-sm">Address</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Address</button>
                </div>
              </div>

              <!-- Opening Date Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M128 0c17.7 0 32 14.3 32 32V64H288V32c0-17.7 14.3-32 32-32s32 14.3 32 32V64h48c26.5 0 48 21.5 48 48v48H0V112C0 85.5 21.5 64 48 64H96V32c0-17.7 14.3-32 32-32zM0 192H448V464c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192zm64 80v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V272c0-8.8-7.2-16-16-16H80c-8.8 0-16 7.2-16 16zm128 0v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V272c0-8.8-7.2-16-16-16H208c-8.8 0-16 7.2-16 16zm144-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V272c0-8.8-7.2-16-16-16H336zM64 400v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V400c0-8.8-7.2-16-16-16H80c-8.8 0-16 7.2-16 16zm144-16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V400c0-8.8-7.2-16-16-16H208zm112 16v32c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V400c0-8.8-7.2-16-16-16H336c-8.8 0-16 7.2-16 16z"/>
                    </svg>
                    <span class="text-sm">Opening Date</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">Open</span>
                </div>
              </div>

              <!-- Open hours Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-start hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/>
                    </svg>
                    <span class="text-sm">Open hours</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <div class="space-y-1 text-sm text-gray-900">
                    <div class="flex justify-between">
                      <span class="w-20">Monday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Tuesday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Wednesday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Thursday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Friday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Saturday</span>
                      <span>24 hours</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="w-20">Sunday</span>
                      <span>24 hours</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Booking link Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 640 512">
                      <path d="M579.8 267.7c56.5-56.5 56.5-148 0-204.5c-50-50-128.8-56.5-186.3-15.4l-1.6 1.1c-14.4 10.3-17.7 30.3-7.4 44.6s30.3 17.7 44.6 7.4l1.6-1.1c32.1-22.9 76-19.3 103.8 8.6c31.5 31.5 31.5 82.5 0 114L422.3 334.8c-31.5 31.5-82.5 31.5-114 0c-27.9-27.9-31.5-71.8-8.6-103.8l1.1-1.6c10.3-14.4 6.9-34.4-7.4-44.6s-34.4-6.9-44.6 7.4l-1.1 1.6C206.5 251.2 213 330 263 380c56.5 56.5 148 56.5 204.5 0L579.8 267.7zM60.2 244.3c-56.5 56.5-56.5 148 0 204.5c50 50 128.8 56.5 186.3 15.4l1.6-1.1c14.4-10.3 17.7-30.3 7.4-44.6s-30.3-17.7-44.6-7.4l-1.6 1.1c-32.1 22.9-76 19.3-103.8-8.6C74 372.1 74 321.1 105.5 289.5L217.7 177.2c31.5-31.5 82.5-31.5 114 0c27.9 27.9 31.5 71.8 8.6 103.9l-1.1 1.6c-10.3 14.4-6.9 34.4 7.4 44.6s34.4 6.9 44.6-7.4l1.1-1.6C433.5 260.8 427 182 377 132c-56.5-56.5-148-56.5-204.5 0L60.2 244.3z"/>
                    </svg>
                    <span class="text-sm">Booking link</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Booking link</button>
                </div>
              </div>

              <!-- Website URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM18.6 352c29.9 74.1 93.6 130.9 171.9 151.6c-25.5-34.2-45.2-87.7-55.3-151.6H18.6zm149.1 0c-6.1 36.4-15.5 68.6-27 94.7c-10.5 23.6-22.2 40.7-33.5 51.5C96 509.8 86.7 512 79.4 512s-16.6-2.2-27.8-12.8c-11.3-10.8-23-27.9-33.5-51.5c-11.6-26-20.9-58.2-27-94.7H167.7zm209 0c10 63.9 29.8 117.4 55.3 151.6C353.8 482.9 290.2 426.1 260.3 352H376.7z"/>
                    </svg>
                    <span class="text-sm">Website URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Website URL</button>
                </div>
              </div>

              <!-- Phone number Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                    </svg>
                    <span class="text-sm">Phone number</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <span class="text-sm text-gray-900">{{ currentBusinessData?.phone || '+1 786 588 6288' }}</span>
                </div>
              </div>

              <!-- Instagram URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8z"/>
                    </svg>
                    <span class="text-sm">Instagram URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Instagram URL</button>
                </div>
              </div>

              <!-- YouTube URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 576 512">
                      <path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305z"/>
                    </svg>
                    <span class="text-sm">YouTube URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add YouTube URL</button>
                </div>
              </div>

              <!-- LinkedIn URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/>
                    </svg>
                    <span class="text-sm">LinkedIn URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add LinkedIn URL</button>
                </div>
              </div>

              <!-- Facebook URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 320 512">
                      <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                    </svg>
                    <span class="text-sm">Facebook URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Facebook URL</button>
                </div>
              </div>

              <!-- Twitter URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/>
                    </svg>
                    <span class="text-sm">Twitter URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Twitter URL</button>
                </div>
              </div>

              <!-- TikTok URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>
                    </svg>
                    <span class="text-sm">TikTok URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add TikTok URL</button>
                </div>
              </div>

              <!-- Pinterest URL Row -->
              <div class="grid grid-cols-9 gap-4 p-3 items-center hover:bg-gray-50">
                <div class="col-span-2">
                  <div class="flex items-center gap-2 text-green-600">
                    <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                    <span class="text-sm font-medium">Deployed</span>
                  </div>
                </div>
                <div class="col-span-3">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 496 512">
                      <path d="M496 256c0 137-111 248-248 248-25.6 0-50.2-3.9-73.4-11.1 10.1-16.5 25.2-43.5 30.8-65 3-11.6 15.4-59 15.4-59 8.1 15.4 31.7 28.5 56.8 28.5 74.8 0 128.7-68.8 128.7-154.3 0-81.9-66.9-143.2-152.9-143.2-107 0-163.9 71.8-163.9 150.1 0 36.4 19.4 81.7 50.3 96.1 4.7 2.2 7.2 1.2 8.3-3.3.8-3.4 5-20.3 6.9-28.1.6-2.5.3-4.7-1.7-7.1-10.1-12.5-18.3-35.3-18.3-56.6 0-54.7 41.4-107.6 112-107.6 60.9 0 103.6 41.5 103.6 100.9 0 67.1-33.9 113.6-78 113.6-24.3 0-42.6-20.1-36.7-44.8 7-29.5 20.5-61.3 20.5-82.6 0-19-10.2-34.9-31.4-34.9-24.9 0-44.9 25.7-44.9 60.2 0 22 7.4 36.8 7.4 36.8s-24.5 103.8-29 123.2c-5 21.4-3 51.6-.9 71.2C65.4 450.9 0 361.1 0 256 0 119 111 8 248 8s248 111 248 248z"/>
                    </svg>
                    <span class="text-sm">Pinterest URL</span>
                  </div>
                </div>
                <div class="col-span-4">
                  <button class="text-sm text-blue-600 hover:underline">Add Pinterest URL</button>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- Preview Section -->
        <div class="xl:col-span-1">
          <div class="bg-white shadow-sm  overflow-hidden sticky ">
            <div class="px-4 py-1 flex border-b border-gray-100">
              <h4 class="font-semibold text-gray-700 uppercase">preview</h4>
            
            </div>
            <div class="text-center py-14 text-gray-700">
                No Preview Available
            </div>
            
            <!-- Business Info Preview -->
            <div class="p-4">
              <h4 class="font-medium text-lg mb-2">{{ currentBusinessData?.name || 'Select a business' }}</h4>
              
              <!-- Rating -->
              <div class="flex items-center gap-2 mb-2">
                <span class="text-sm font-medium">0</span>
                <div class="flex">
                  <svg v-for="i in 5" :key="i" class="w-3 h-3 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                </div>
                <span class="text-xs text-gray-500">(0)</span>
              </div>
              
              <p class="text-sm text-gray-600 mb-4">{{ currentBusinessData?.category || 'Business category' }}</p>
              
              <!-- Tabs -->
              <div class="border-b border-gray-200 mb-4">
                <nav class="flex space-x-4">
                  <button 
                    v-for="tab in ['Overview', 'Reviews', 'About']" 
                    :key="tab" 
                    @click="activeTab = tab"
                    :class="[
                      'py-2 px-1 border-b-2 font-medium text-sm',
                      activeTab === tab 
                        ? 'border-blue-500 text-blue-600' 
                        : 'border-transparent text-gray-500 hover:text-gray-700'
                    ]"
                  >
                    {{ tab }}
                  </button>
                </nav>
              </div>

              <!-- Action Buttons -->
              <div class="grid grid-cols-5 gap-2 mb-4">
                <button class="flex flex-col items-center p-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                  <svg class="w-4 h-4 mb-1" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M256 0C397.4 0 512 114.6 512 256S397.4 512 256 512S0 397.4 0 256S114.6 0 256 0zM215 271l9.4-9.4c12.5-12.5 32.8-12.5 45.3 0s12.5 32.8 0 45.3L224 352 168 296c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L215 271z"/>
                  </svg>
                  <span class="text-xs">Directions</span>
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4 mb-1" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M225.8 468.2l-2.5-2.3L48.1 303.2C17.4 274.7 0 234.7 0 192.8v-3.3c0-70.4 50-130.8 119.2-144C158.6 37.9 198.9 47 231 69.6c9 6.4 17.4 13.8 25 22.3c4.2-4.8 8.7-9.2 13.5-13.3c3.7-3.2 7.5-6.2 11.5-9c0 0 0 0 0 0C313.1 47 353.4 37.9 392.8 45.4C462 58.6 512 119.1 512 189.5v3.3c0 41.9-17.4 81.9-48.1 110.4L288.7 465.9l-2.5 2.3c-8.2 7.6-19 11.9-30.2 11.9s-22-4.2-30.2-11.9z"/>
                  </svg>
                  <span class="text-xs">Save</span>
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4 mb-1" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M307 34.8c-11.5 5.1-19 16.6-19 29.2v64H176C78.8 128 0 206.8 0 304C0 417.3 81.5 467.9 100.2 478.1c2.5 1.4 5.3 1.9 8.1 1.9c10.9 0 19.7-8.9 19.7-19.7c0-7.5-4.3-14.4-9.8-19.5C108.8 431.9 96 414.4 96 384c0-53 43-96 96-96h96v64c0 12.6 7.4 24.1 19 29.2s25 3 34.4-5.4l160-144c6.7-6.1 10.6-14.7 10.6-23.8s-3.8-17.7-10.6-23.8l-160-144c-9.4-8.5-22.9-10.6-34.4-5.4z"/>
                  </svg>
                  <span class="text-xs">Nearby</span>
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4 mb-1" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                  </svg>
                  <span class="text-xs">Send to phone</span>
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4 mb-1" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M307 34.8c-11.5 5.1-19 16.6-19 29.2v64H176C78.8 128 0 206.8 0 304C0 417.3 81.5 467.9 100.2 478.1c2.5 1.4 5.3 1.9 8.1 1.9c10.9 0 19.7-8.9 19.7-19.7c0-7.5-4.3-14.4-9.8-19.5C108.8 431.9 96 414.4 96 384c0-53 43-96 96-96h96v64c0 12.6 7.4 24.1 19 29.2s25 3 34.4-5.4l160-144c6.7-6.1 10.6-14.7 10.6-23.8s-3.8-17.7-10.6-23.8l-160-144c-9.4-8.5-22.9-10.6-34.4-5.4z"/>
                  </svg>
                  <span class="text-xs">Share</span>
                </button>
              </div>
              
              <!-- Quick Info -->
              <div class="space-y-3 text-sm">
                <div class="flex items-center gap-3">
                  <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 384 512">
                    <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                  </svg>
                  <span class="text-gray-600">{{ currentBusinessData?.address || 'Add address' }}</span>
                </div>
                
                <div class="flex items-center gap-3">
                  <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256z"/>
                  </svg>
                  <span>
                    <span class="text-green-600 font-medium">Open</span>
                    <span class="text-gray-600"> - Closes 12:00 AM</span>
                  </span>
                </div>
                
                <div class="flex items-center gap-3">
                  <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                  </svg>
                  <span class="text-gray-600">{{ currentBusinessData?.phone || '+1 786 588 6288' }}</span>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>

    <!-- Business Selection Modal -->
    <BusinessSelectionModal
      :isVisible="showModal"
      :businesses="googleBusinesses"
      searchPlaceholder="Search businesses..."
      rightColumnTitle="KNOWLEDGE GRAPH"
      saveButtonText="Save"
      connectButtonText="Connect Google Business Profile"
      @close="closeModal"
      @save="handleSaveBusinesses"
      @connect="handleConnectBusiness"
    >
      <!-- Custom content for right column if needed -->
      <template #rightColumn="{ business }">
        <div class="text-gray-400 text-sm">
          <!-- Knowledge graph data would go here -->
        </div>
      </template>
    </BusinessSelectionModal>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import BusinessSelectionModal from './BusinessSelectionModal.vue'
import BusinessDropdown from '@/components/common/BusinessDropdown.vue'

// Reactive state
const selectedBusiness = ref('Select GBP Business')
const selectedBusinessData = ref({ name: 'MY AIO', address: '633 W 5th St - Floor 26, Los Angeles, United States' })
const pendingChanges = ref(0)
const activeTab = ref('Overview')
const showModal = ref(false)

const googleBusinesses = ref([
  {
    id: 1,
    name: 'MY AIO',
    address: '633 W 5th St - Floor 26, Los Angeles, United States',
    mapsUrl: 'https://maps.google.com/maps?cid=16217317781275241679',
    description: 'Leading technology solutions provider with cutting-edge AI services.',
    category: 'Technology Service',
    services: 'AI Development, Web Solutions, Mobile Apps',
    phone: '+1 (555) 123-4567',
    selected: false
  },
  {
    id: 2,
    name: 'Opulent Expedited Cleaning',
    address: '280 SW Clark St - Apt C101 - Issaquah, United States',
    mapsUrl: null,
    description: 'Premium cleaning services for residential and commercial properties.',
    category: 'Cleaning Service',
    services: 'Residential Cleaning, Commercial Cleaning, Deep Cleaning',
    phone: '+1 (555) 234-5678',
    selected: false
  },
  {
    id: 3,
    name: 'Top Notch Movers and delivery',
    address: '1234 Main St, Miami, United States',
    mapsUrl: 'https://maps.google.com/maps?cid=123456789',
    description: 'We are the Leading and Most Reliable Moving Company in Miami and Surrounding Cities. We provide complete one stop moving solution for everything. We are Family Owned and Operated and We treat all of our customers like Family.',
    category: 'Piano moving service',
    services: 'Local moving, Moving-related storage, Moving-related packing, Senior moving, Moving',
    phone: '+1 786 588 6288',
    selected: false
  }
])

// Computed property to get current business data
const currentBusinessData = computed(() => {
  return googleBusinesses.value.find(business => business.name === selectedBusiness.value)
})

// Modal functions
const showBusinessModal = () => {
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
}

const handleSaveBusinesses = (selectedBusinesses) => {
  console.log('Saving selected businesses:', selectedBusinesses)
  
  // Update the selected business if any businesses were selected
  if (selectedBusinesses.length > 0) {
    selectedBusiness.value = selectedBusinesses[0].name
    // You could also update pendingChanges here if needed
    pendingChanges.value = Math.floor(Math.random() * 5) + 1
  }
  
  // Reset selections
  googleBusinesses.value.forEach(business => business.selected = false)
  closeModal()
}

const handleConnectBusiness = () => {
  console.log('Connecting Google Business Profile...')
  // Add logic to connect new business profile
}

// Other action handlers
const handleRefresh = () => {
  console.log('Refreshing data...')
  // Add refresh logic here
}

const handleDeployChanges = () => {
  if (pendingChanges.value > 0) {
    console.log(`Deploying ${pendingChanges.value} changes...`)
    // Add deploy logic here
    pendingChanges.value = 0
  }
}
</script>

<style scoped>
/* Add any custom styles here */
</style>