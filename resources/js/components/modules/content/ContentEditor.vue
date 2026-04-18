<template>
  <div class="min-h-screen">
    <!-- Main Container -->
    <div class="flex flex-col md:flex-row" :class="{ 'h-screen': true }"> <!-- Responsive: stack on mobile, row on desktop -->
      <!-- Main Editor Section -->
      <div class="flex flex-col min-w-[1000px]" style="flex:3"> <!-- Responsive: full width on mobile, fixed on desktop -->
        <!-- Header -->
        <div class="text-white px-6 py-3 z-10" :style="{ backgroundColor: color.primary }">
          <!-- All header controls in one line -->
          <div class="flex flex-1 justify-between">
            <div class="flex items-center space-x-3 flex-wrap">
              <!-- Back Button -->
              <button class="p-2 rounded-lg" @click="$emit('back')">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                </svg>
              </button>

              <!-- Document Title -->
              <div class="flex items-center space-x-3 ">
                <input 
                  v-model="documentData.title" 
                  class="text-xl font-medium border-none outline-none bg-transparent"
                  placeholder="New document"
                />
                <!-- Status Icon -->
                <!-- <CustomDropdown :dropdown-class="'w-40'" position="bottom">
                  <template #trigger="{ isOpen }">
                    <div class="flex items-center space-x-1 cursor-pointer">
                      <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                      </svg>
                      <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5z"/>
                      </svg>
                    </div>
                  </template>
                  <template #content>
                    <div class="py-1">
                      <div
                        v-for="status in ['Not begun','In Progress', 'Needs Review', 'Published','completed']"
                        :key="status"
                        @click="documentData.status = status"
                        class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm flex items-center space-x-2"
                      >
                        <font-awesome-icon :icon="statusIcons[status]" class="mr-2" />
                        <span>{{ status }}</span>
                      </div>
                    </div>
                  </template>
                </CustomDropdown> -->

                <!-- Project Selector -->
                <!-- <CustomDropdown position="bottom" :dropdown-class="'w-[400px]'">
                  <template #trigger="{ isOpen }">
                    <button
                      class="flex items-center min-w-0 bg-transparent hover:bg-gray-100 rounded px-1 py-0"
                      style="max-width: 160px;"
                      :class="{ 'bg-gray-100': isOpen }"
                      type="button"
                    >
                      <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2h-8l-2-2z"/>
                      </svg>
                    
                      <svg class="w-4 h-4 ml-1 transition-transform duration-200 text-gray-600" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                  </template>
                  <template #content="{ close }">
                    <div class="py-1">
                      <div v-for="project in projects" :key="project.id" @click="() => { selectProject(project); close(); }" class="px-4 py-2 hover:bg-gray-100 cursor-pointer">
                        <div class="font-medium truncate overflow-hidden whitespace-nowrap max-w-[360px]">{{ project.name }}</div>
                        <div class="text-xs text-gray-500">Articles: {{ project.articleCount }}</div>
                        <div v-if="project.domain" class="text-xs text-blue-600 underline mt-1" @click.stop>
                          <a :href="project.domain" target="_blank" rel="noopener noreferrer">{{ project.domain }}</a>
                        </div>
                      </div>
                    </div>
                  </template>
                </CustomDropdown>  -->
              </div>
            </div>
            <div class="flex gap-3">
              <!-- Export Button -->
              <button
                class="px-2 py-2 text-nowrap rounded-lg text-sm flex items-center justify-center w-32 space-x-2"
                @click="exportContentToPDF()"
                :style="{ backgroundColor: color.blue }"
              >
                <span>Export PDF</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="22" viewBox="0 0 19 22" fill="none">
                  <path d="M16.3381 11.4576V6.2397C16.3381 4.70166 16.3381 3.93264 16.0387 3.34518C15.7755 2.82844 15.3553 2.40832 14.8386 2.14503C14.2511 1.8457 13.4821 1.8457 11.9441 1.8457H6.08541C4.54736 1.8457 3.77834 1.8457 3.19088 2.14503C2.67414 2.40832 2.25402 2.82844 1.99073 3.34518C1.69141 3.93264 1.69141 4.70166 1.69141 6.2397V15.76C1.69141 17.2981 1.69141 18.0671 1.99073 18.6546C2.25402 19.1713 2.67414 19.5914 3.19088 19.8547C3.77834 20.154 4.54732 20.154 6.08528 20.154H9.47245M10.8456 10.0845H5.35307M7.18391 13.7461H5.35307M12.6764 6.42279H5.35307M11.761 17.4078L14.5072 20.154M14.5072 20.154L17.2535 17.4078M14.5072 20.154V14.6615" stroke="white" stroke-width="1.83083" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
              <!-- <button class="px-2 py-2 text-nowrap bg-[#2B82F7] rounded-lg text-sm flex items-center justify-center w-32 space-x-2">
                <span>Share</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/>
                </svg>
              </button> -->
            </div>
          </div>

          <!-- Page Info -->
          <div class="flex p-4 rounded-lg item-start flex-col mt-6 w-1/2" :style="{ backgroundColor: color.secondary }">
            <div class="flex justify-between">
              <!-- <div class="flex gap-2">
                <button class="rounded-lg p-2 border-1 border-[#EDEDED]">
                  <svg class="w-4 h-4 text-gray-400" viewBox="0 0 25 24">
                    <path d="M18.0196 9.99054L14.0196 5.99054M2.51953 21.4905L5.9039 21.1145C6.31739 21.0685 6.52413 21.0455 6.71738 20.983C6.88882 20.9275 7.05198 20.8491 7.20242 20.7499C7.37198 20.638 7.51907 20.491 7.81326 20.1968L21.0196 6.99054C22.1242 5.88597 22.1242 4.09511 21.0196 2.99054C19.915 1.88597 18.1242 1.88597 17.0196 2.99054L3.81326 16.1968C3.51908 16.491 3.37198 16.638 3.26017 16.8076C3.16096 16.9581 3.08254 17.1212 3.02704 17.2927C2.96449 17.4859 2.94151 17.6926 2.89557 18.1061L2.51953 21.4905Z" stroke="#EDEDED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
                <button class="rounded-lg p-2 border-1 border-[#EDEDED]">
                  <svg class="w-4 h-4 text-gray-400" viewBox="0 0 21 20" fill="none">
                    <path d="M19.9805 12.9902V14.1902C19.9805 15.8704 19.9805 16.7104 19.6535 17.3522C19.3659 17.9167 18.907 18.3756 18.3425 18.6632C17.7007 18.9902 16.8607 18.9902 15.1805 18.9902H6.78047C5.10031 18.9902 4.26023 18.9902 3.6185 18.6632C3.05401 18.3756 2.59507 17.9167 2.30745 17.3522C1.98047 16.7104 1.98047 15.8704 1.98047 14.1902V12.9902M15.9805 7.99023L10.9805 12.9902M10.9805 12.9902L5.98047 7.99023M10.9805 12.9902V0.990234" stroke="#EDEDED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
                <button class="rounded-lg p-2 border-1 border-[#EDEDED] opacity-50">
                  <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 20 20">
                    <path d="M19 12.9902V14.1902C19 15.8704 19 16.7104 18.673 17.3522C18.3854 17.9167 17.9265 18.3756 17.362 18.6632C16.7202 18.9902 15.8802 18.9902 14.2 18.9902H5.8C4.11984 18.9902 3.27976 18.9902 2.63803 18.6632C2.07354 18.3756 1.6146 17.9167 1.32698 17.3522C1 16.7104 1 15.8704 1 14.1902V12.9902M15 5.99023L10 0.990234M10 0.990234L5 5.99023M10 0.990234V12.9902" stroke="#EDEDED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </div> -->
            </div>
            <!-- Action Icons -->
            <div class="flex items-center space-x-2 mt-2">
              <!-- <button 
                class="px-3 py-1 bg-red-50 text-nowrap text-red-600 border border-red-200 rounded text-sm flex items-center space-x-1" 
                data-bs-toggle="tooltip" 
                data-bs-placement="bottom" 
                title="Tooltip on bottom">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                </svg>
                <span>Meta Data</span>
              </button> -->

              <div class="relative inline-block h-full">
                <!-- Button -->
                <button
                  @click="showMeta = !showMeta"
                  :class="{
                    'px-3 py-1 border-1 rounded text-sm flex items-center gap-2': true, 
                    'bg-[rgba(65,236,35,0.08)] border-[rgba(65,236,35,0.40)]': metaSuggestionDesc && metaSuggestionTitle,
                    'bg-[rgba(247,83,83,0.08)]  border-[rgba(247,83,83,0.40)]': !metaSuggestionDesc || !metaSuggestionTitle
                  }"
                >
                  <svg
                    v-if="metaSuggestionDesc && metaSuggestionTitle"
                    class="w-4 h-4 flex-shrink-0 text-[rgb(65,236,35)]"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M16.707 5.293a1 1 0 010 1.414l-8.25 8.25a1 1 0 01-1.414 0l-4.25-4.25a1 1 0 111.414-1.414L8 12.086l7.543-7.543a1 1 0 011.414 0z"
                      clip-rule="evenodd"
                    />
                  </svg>

                  <svg
                    v-else
                    class="w-4 h-4 flex-shrink-0 text-[rgb(247,83,83)]"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"
                    />
                  </svg>

                  <span class="leading-none whitespace-nowrap">Meta Data</span>
                  <svg class="w-4 h-4" viewBox="0 0 24 25" fill="none">
                    <path d="M21 5.97949C21 7.63634 16.9706 8.97949 12 8.97949C7.02944 8.97949 3 7.63634 3 5.97949M21 5.97949C21 4.32264 16.9706 2.97949 12 2.97949C7.02944 2.97949 3 4.32264 3 5.97949M21 5.97949V19.9795C21 21.6395 17 22.9795 12 22.9795C7 22.9795 3 21.6395 3 19.9795V5.97949M21 12.9795C21 14.6395 17 15.9795 12 15.9795C7 15.9795 3 14.6395 3 12.9795" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
                <!-- Tooltip -->
                <div
                  v-if="showMeta"
                  class="absolute top-full left-0  mt-2  w-[300px] z-50"
                >
                  <div
                    class="ant-popover-inner !rounded-lg border-1 !border-[#242438] shadow-lg !bg-[#1A1A2F]"
                    role="tooltip"
                  >
                    <div class="ant-popover-inner-content !text-[#B0B0B0]">
                      <!-- Header -->
                      <div class="flex justify-between">
                        <div class="font-medium">Meta Data</div>
                        <!-- <span class="text-sm">AI Quota: 35/99999</span> -->
                      </div>

                      <!-- Sub Header -->
                      <div class="flex justify-between mt-2">
                        <div class="w-[170px] text-xs mr-2">
                          Our AI can generate Meta Data based on your content.
                        </div>
                        <!-- AI Generate Button -->
                        <button
                          v-if="!generatingMeta"
                          @click="generateMetaWithAI"
                          type="button"
                          class="ant-btn ant-btn-default hover:underline flex items-center gap-2"
                          :style="{color: color.blue}"
                        >
                          <span>AI Generate</span>
                        </button>
                        <!-- Loader Button -->
                        <button
                          v-else
                          disabled
                          type="button"
                          class="ant-btn ant-btn-default text-gray-500 flex items-center gap-2"
                        >
                          <!-- Spinner -->
                          <svg
                            class="animate-spin h-4 w-4"
                            :style="{color: color.blue}"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                          >
                            <circle
                              class="opacity-25"
                              cx="12"
                              cy="12"
                              r="10"
                              stroke="currentColor"
                              stroke-width="4"
                            />
                            <path
                              class="opacity-75"
                              fill="currentColor"
                              d="M4 12a8 8 0 018-8v4l3.5-3.5L12 0v4a8 8 0 00-8 8h4z"
                            />
                          </svg>
                          <span>Generating...</span>
                        </button>
                          <a 
                            href="#" 
                            class="text-xs cursor-pointer hover:underline"
                            :style="{color: color.blue}"
                            v-if="metaSuggestions"
                            @click.prevent="showMetaSuggestions = true"
                          >
                            View
                          </a>
                      </div>

                      <!-- Divider -->
                      <div class="my-3 border-t border-gray-200"></div>

                      <!-- Meta Title -->
                      <div class="mb-4">
                        <div class="flex items-center mb-1">
                          <div class="text-xs">Meta Title</div>
                          <svg
                            class="w-3 h-3 ml-1 text-green-600"
                            fill="currentColor"
                            viewBox="0 0 512 512"
                          >
                            <path
                              d="M256 512A256 256 0 1 0 256 0a256 
                                256 0 1 0 0 512zM369 209L241 337c-9.4 
                                9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 
                                0-33.9s24.6-9.4 33.9 0l47 47L335 
                                175c9.4-9.4 24.6-9.4 33.9 
                                0s9.4 24.6 0 33.9z"
                            />
                          </svg>
                        </div>
                        <input
                        v-model="metaSuggestionTitle"
                        type="text"
                        class="w-full border rounded px-2 py-2 text-xs text-white bg-transparent"
                        :class="errors.title ? 'border-red-500' : 'border-gray-300'"
                      />
                      <p v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title }}</p>
                      </div>

                      <!-- Meta Description -->
                      <div class="mb-4">
                        <div class="flex items-center mb-1">
                          <div class="text-xs">Meta Description</div>
                          <svg
                            class="w-3 h-3 ml-1 text-green-600"
                            fill="currentColor"
                            viewBox="0 0 512 512"
                          >
                            <path
                              d="M256 512A256 256 0 1 0 256 0a256 
                                256 0 1 0 0 512zM369 209L241 337c-9.4 
                                9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 
                                0-33.9s24.6-9.4 33.9 0l47 47L335 
                                175c9.4-9.4 24.6-9.4 33.9 
                                0s9.4 24.6 0 33.9z"
                            />
                          </svg>
                        </div>
                        <textarea
                      v-model="metaSuggestionDesc"
                      class="w-full border rounded px-2 py-2 text-xs h-[70px] text-white bg-transparent"
                      :class="errors.description ? 'border-red-500' : 'border-gray-300'"
                    ></textarea>
                    <p v-if="errors.description" class="text-red-500 text-xs mt-1">{{ errors.description }}</p>
                      </div>

                      <!-- Update Button -->
                      <button
                        @click="updateMeta()"
                        type="button"
                        class="text-white px-3 py-1 rounded text-sm"
                        :style="{background: color.blue}"
                      >
                        Update Meta
                      </button>
                    </div>
                  </div>
                </div>
                <div v-if="showMetaSuggestions" class="absolute left-0 top-full mt-2 w-[300px] z-50">
                  <div class="ant-popover-inner  !rounded-lg border-1 !border-[#242438] shadow-lg !bg-[#1A1A2F] " role="tooltip" style="border-radius: 8px;">
                    <div class="ant-popover-inner-content !text-[#B0B0B0]">

                      <!-- Back to Meta Details -->
                      <div style="font-weight: 500; cursor: pointer; margin-bottom: 16px;" @click.self="showMetaSuggestions = false; showMeta = true; errors = ''" 
                      class="flex items-center gap-2"
                      >
                        <svg  aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-left" @click.self="showMetaSuggestions = false"
                            class=" w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 448 512">
                          <path fill="currentColor"
                                d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5
                                  32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7
                                  0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5
                                  12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z">
                          </path>
                        </svg>
                        <span class="text-base">Back to Meta Details</span>
                      </div>

                      <!-- Suggestion Item -->
                      <div class="sc-89c02628-0 hMFaJp max-h-10 overflow-y-auto pr-2">
                        <!-- Suggestion Block -->
                        <div class="sc-89c02628-1 soqRW border-1 !border-[rgba(42,42,62,0.80)]"  v-for="(item, index) in metaSuggestions" >
                          <div class="sc-89c02628-2 enLoBw !text-white">
                            {{ item.title }}
                          </div>
                          <div class="sc-89c02628-3 ihnnvy !text-gray-400">
                            {{ item.description }}
                          </div>

                          <div class="ant-divider ant-divider-horizontal" role="separator"
                              style="margin-top: 8px; margin-bottom: 8px;"></div>

                          <div style="display: flex; justify-content: space-between;">
                            <!-- Copy Icon -->
                              <span class="svg-inline--fa fa-copy"></span>
                            <!-- <svg aria-hidden="true" focusable="false" data-prefix="fal" data-icon="copy"
                                class="svg-inline--fa fa-copy" role="img" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 448 512"
                                style="margin: auto 0 auto 10px; font-size: 16px; cursor: pointer;">
                              <path fill="currentColor"
                                    d="M384 352l-160 0c-17.7 0-32-14.3-32-32l0-256c0-17.7
                                      14.3-32 32-32l108.1 0c4.2 0 8.3 1.7 11.3 4.7l67.9
                                      67.9c3 3 4.7 7.1 4.7 11.3L416 320c0 17.7-14.3 32-32
                                      32zM433.9 81.9L366.1 14.1c-9-9-21.2-14.1-33.9-14.1L224
                                      0c-35.3 0-64 28.7-64 64l0 256c0 35.3 28.7 64 64 64l160
                                      0c35.3 0 64-28.7 64-64l0-204.1c0-12.7-5.1-24.9-14.1-33.9zM64
                                      128c-35.3 0-64 28.7-64 64L0 448c0 35.3 28.7 64 64
                                      64l160 0c35.3 0 64-28.7 64-64l0-32-32 0 0 32c0
                                      17.7-14.3 32-32 32L64 480c-17.7 0-32-14.3-32-32l0-256c0-17.7
                                      14.3-32 32-32l64 0 0-32-64 0z">
                              </path>
                            </svg> -->

                            <!-- Button -->
                            <button @click="useMetaContent(item)" variant="ghost" type="button"
                                    class="ant-btn ant-btn-default sc-aed0258e-0 cfLUqL"
                                    style="margin-right: 0;"
                                    :style="{background: color.blue , color:'white'}">
                              <span>Use</span>
                            </button>
                          </div>
                        </div>
                        <!-- End Suggestion Block -->

                        <!-- ... repeat same structure for other suggestion blocks ... -->

                      </div>
                      <!-- End Suggestion Item -->

                    </div>
                  </div>
                </div>
              </div>

              <!-- Synchronization Button -->
              <button class="px-3 py-1  bg-[rgba(43,130,247,0.08)] border-1 border-[rgba(43,130,247,0.40)] rounded text-sm flex items-center space-x-1">
                <span>Synchronization</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.3-.41 2.5-1.11 3.47l1.46 1.46C19.41 15.36 20 13.74 20 12c0-4.42-3.58-8-8-8zm-6.36 2.05l1.46 1.46C5.59 8.64 5 10.26 5 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3c-3.31 0-6-2.69-6-6 0-1.3.41-2.5 1.11-3.47z"/>
                </svg>
              </button>
              <!-- Language Selector -->
              <select v-model="documentData.language" class="text-sm text-white bg-[rgba(33,33,53,0.80)] border-none rounded py-1">
                <option value="English (US)">English (US)</option>
                <!-- <option value="Spanish">Spanish</option>
                <option value="French">French</option> -->
              </select>
            </div>
          </div>

          <!-- Keywords Section -->
          <div class="text-white px-6 py-2 mt-2 rounded-lg" :style="{ backgroundColor: color.secondary }">
            <div class="max-h-40 overflow-hidden">
              <!-- Keywords Container -->
              <div class="flex items-center justify-between mb-3">
                <!-- Add Keyword Button + Keywords scrollable row -->
                <div class="flex-1 overflow-x-auto">
                  <div class="flex items-center gap-x-3 min-w-max py-1">
                    <!-- <button :disabled="addingKeyWord"
                      @click="showAddKeyword = true"
                      class="flex items-center px-3  border-2 border-dashed border-gray-300 rounded-lg hover:border-gray-400 transition-colors group h-10 min-h-[40px]"
                      style="height: 45px;"
                    >
                      <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                      </svg>
                      <div
                        class="text-left flex flex-col justify-center transition-all duration-200 max-w-0 opacity-0 group-hover:max-w-xs group-hover:opacity-100 group-hover:ml-2 overflow-hidden"
                        style="height: 34px;"
                      >
                        <div class="text-sm font-medium text-gray-700">Add keyword</div>
                        <div class="flex items-center space-x-1 text-xs text-gray-500">
                          <span>Quota</span>
                          <span>{{ keywordQuota.used }} / {{ keywordQuota.total }}</span>
                        </div>
                      </div> 
                    </button> -->

                    <!-- Existing Keywords -->
                    <div v-for="keyword in keywords" :key="keyword.id" 
                      class="border-1 relative group rounded-lg px-3 py-1 flex items-start mr-2" 
                      style="min-width: 120px;"
                      :style="{ borderColor: color.blue }"
                      >
                      <div>
                        <div class="font-medium text-[#EDEDED]">{{ keyword.name }}</div>
                        <div class="flex space-x-2 text-xs text-[#B0B0B0] mt-1">
                          <!-- SV -->
                          <span v-if="keyword.metrics?.sv !== undefined">SV: {{ keyword.metrics.sv }}</span>
                          <span v-else class="w-10 h-3 bg-gray-300 rounded animate-pulse"></span>

                          <!-- KD -->
                          <span v-if="keyword.metrics?.kd !== undefined">KD: {{ keyword.metrics.kd }}</span>
                          <span v-else class="w-10 h-3 bg-gray-300 rounded animate-pulse"></span>

                          <!-- CPC -->
                          <span v-if="keyword.metrics?.cpc !== undefined">CPC: {{ keyword.metrics.cpc }}</span>
                          <span v-else class="w-12 h-3 bg-gray-300 rounded animate-pulse"></span>
                        </div>
                      </div>
                      <!-- Actions: only on hover, right side -->
                      <div
                        class="absolute top-1 right-1 flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity"
                      >
                        <!-- <button class="p-1 hover:bg-gray-200 rounded">
                          <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                          </svg>
                        </button>
                        <button class="p-1 hover:bg-gray-200 rounded">
                          <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                          </svg>
                        </button> -->
                        <button @click="removeKeyword(keyword.id)" class="p-1 rounded bg-[#1D1D31]">
                          <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24" :style="{ color: color.blue }">
                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Suggested Keywords -->
              <div v-if="suggestedKeywords.length > 0">
                <div class="flex items-center space-x-2">
                  <div class="text-[#EDEDED] cursor-pointer text-xs flex whitespace-nowrap">
                    All Suggested Keywords ({{ suggestedKeywords.length }}):
                  </div>
                  <div class="flex gap-2 overflow-x-auto flex-nowrap py-1" style="max-width: 100%">
                    <div 
                      v-for="suggestion in suggestedKeywords" 
                      :key="suggestion.id"
                      class="text-[#EDEDED] px-2 py-1 text-xs flex items-center whitespace-nowrap group transition-all duration-300 border-1 border-[#8E8E93] rounded-3xl"
                    >
                      <!-- Always visible -->
                      <span>{{ suggestion.text }}</span>
                      <!-- Buttons: collapsed until hover -->
                      <div 
                        class="flex items-center space-x-1 overflow-hidden max-w-0 group-hover:max-w-[100px] transition-all duration-300 ml-1"
                      >
                        <button 
                          @click="addKeywordFromSuggestion(suggestion)"
                          class="font-medium"
                          :style="{ color: color.blue }"
                        >
                          + Add
                        </button>
                        <button 
                          @click="removeSuggestion(suggestion.id)"
                          class="text-gray-400 hover:text-gray-600"
                        >
                          ×
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div v-else></div>
            </div>

            <!-- Expand Button -->
            <!-- <div class="flex justify-center">
              <button class="p-2 hover:bg-gray-100 rounded" @click="isExpanded = true">
                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/>
                </svg>
              </button>
            </div> -->
          </div>
          <!-- Toolbar -->
          <div class="position-sticky mt-2 top-0 flex items-center justify-between bg-[#18182C] text-white px-3 py-2 rounded-lg">
            <!-- Left Toolbar -->
            <div class="flex items-center space-x-1">
              <!-- Heading Selector -->
              <div class="relative group">
               <select 
                v-model="documentData.headingLevel" 
                @change="$event => applyHeading()" 
                class="text-sm border-none rounded py-1"
                :style="{ backgroundColor: color.secondary }"
              >
                <option value="H1">Heading 1</option>
                <option value="H2">Heading 2</option>
                <option value="H3">Heading 3</option>
                <option value="H4">Heading 4</option>
                <option value="P">Paragraph</option>
              </select>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"
                :style="{ backgroundColor: color.blue }"
                >
                  Change heading level
                </span>
              </div>

              <!-- Formatting Buttons -->
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded" @click.prevent="format('bold')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15.6 10.79c.97-.67 1.65-1.77 1.65-2.79 0-2.26-1.75-4-4-4H7v14h7.04c2.09 0 3.71-1.7 3.71-3.79 0-1.52-.86-2.82-2.15-3.42zM10 6.5h3c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-3v-3zm3.5 9H10v-3h3.5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5z"/>
                  </svg>
                </button>
                <span class="absolute left-0 -top-9 z-50 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity whitespace-nowrap"
                :style="{ backgroundColor: color.blue }"
                >
                  Bold
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded" @click.prevent="format('italic')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 4v3h2.21l-3.42 8H6v3h8v-3h-2.21l3.42-8H18V4z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"
                :style="{ backgroundColor: color.blue }"
                >
                  Italic
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded" @click.prevent="format('underline')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 17c3.31 0 6-2.69 6-6V3h-2.5v8c0 1.93-1.57 3.5-3.5 3.5S8.5 12.93 8.5 11V3H6v8c0 3.31 2.69 6 6 6zm-7 2v2h14v-2H5z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Underline
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded cursor-not-allowed" @click.prevent="format('strikeThrough')">
                   <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17 7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h10c2.76 0 5-2.24 5-5s-2.24-5-5-5zM7 15c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                  </svg> 
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Strikethrough
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded cursor-not-allowed" @click.prevent="format('insertUnorderedList')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                      <circle cx="4" cy="6" r="2"/>
                      <circle cx="4" cy="12" r="2"/>
                      <circle cx="4" cy="18" r="2"/>
                      <rect x="8" y="5" width="12" height="2" rx="1"/>
                      <rect x="8" y="11" width="12" height="2" rx="1"/>
                      <rect x="8" y="17" width="12" height="2" rx="1"/>
                    </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Bulleted list
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded cursor-not-allowed" @click.prevent="format('insertOrderedList')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <text x="2" y="6" font-size="4" font-family="Arial" fill="currentColor">1</text>
                    <text x="2" y="12" font-size="4" font-family="Arial" fill="currentColor">2</text>
                    <text x="2" y="18" font-size="4" font-family="Arial" fill="currentColor">3</text>
                    <rect x="8" y="5" width="12" height="2" rx="1"/>
                    <rect x="8" y="11" width="12" height="2" rx="1"/>
                    <rect x="8" y="17" width="12" height="2" rx="1"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Numbered list
                </span>
              </div>
              <!-- <div class="relative group">
                <button class="p-2 hover:bg-gray-100 rounded cursor-not-allowed" @click.prevent="format('formatBlock', '<blockquote>')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 10.5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5 1.5-.67 1.5-1.5-.67-1.5-1.5-1.5zm0-6c-.83 0-1.5.67-1.5 1.5S3.17 7.5 4 7.5 5.5 6.83 5.5 6 4.83 4.5 4 4.5zm0 12c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5 1.5-.67 1.5-1.5-.67-1.5-1.5-1.5zM7 19h14v-2H7v2zm0-6h14v-2H7v2zm0-8v2h14V5H7z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"
                :style="{ backgroundColor: color.blue }"
                >
                  Quote
                </span>
              </div> -->
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded cursor-not-allowed" @click.prevent="format('formatBlock', '<pre>')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0L19.2 12l-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }" >
                  Code
                </span>
              </div>

              <!-- Divider -->
              <div class="w-px h-6 bg-gray-300 mx-2"></div>

              <!-- Undo/Redo -->
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded text-gray-400 cursor-not-allowed" @click.prevent="format('undo')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.5 8c-2.65 0-5.05.99-6.9 2.6L2 7v9h9l-3.62-3.62c1.39-1.16 3.16-1.88 5.12-1.88 3.54 0 6.55 2.31 7.6 5.5l2.37-.78C21.08 11.03 17.15 8 12.5 8z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Undo
                </span>
              </div>
              <div class="relative group">
                <button class="p-2 hover:bg-gray-100/5 rounded text-gray-400 cursor-not-allowed" @click.prevent="format('redo')">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.4 10.6C16.55 8.99 14.15 8 11.5 8c-4.65 0-8.58 3.03-9.96 7.22L3.9 16c1.05-3.19 4.05-5.5 7.6-5.5 1.95 0 3.73.72 5.12 1.88L13 16h9V7l-3.6 3.6z"/>
                  </svg>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Redo
                </span>
              </div>

              <!-- Zoom -->
              <div class="relative group">
                <select v-model="documentData.zoom" class="text-sm border-none rounded  py-1 ml-2 bg-[#1D1D31]">
                  <option value="50%">50%</option>
                  <option value="75%">75%</option>
                  <option value="100%">100%</option>
                  <option value="125%">125%</option>
                  <option value="150%">150%</option>
                </select>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"  :style="{ backgroundColor: color.blue }">
                  Zoom
                </span>
              </div>

              <!-- Image Button -->
              <div class="relative group">
                <!-- <button ref="imageButton" class="p-2 hover:bg-gray-100/5 rounded ml-2" @click="toggleUploadDropdown">
                  <svg class="w-4 h-4" aria-hidden="true" focusable="false" data-prefix="fal" data-icon="file-image" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                    <path fill="currentColor" d="M352 448l0-256-112 0c-26.5 0-48-21.5-48-48l0-112L64 32C46.3 32 32 46.3 32 64l0 384c0 17.7 14.3 32 32 32l256 0c17.7 0 32-14.3 32-32zm-.5-288c-.7-2.8-2.1-5.4-4.2-7.4L231.4 36.7c-2.1-2.1-4.6-3.5-7.4-4.2L224 144c0 8.8 7.2 16 16 16l111.5 0zM0 64C0 28.7 28.7 0 64 0L220.1 0c12.7 0 24.9 5.1 33.9 14.1L369.9 129.9c9 9 14.1 21.2 14.1 33.9L384 448c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zM72 256a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zM181.3 368.9c-2.9 4.3-7.7 7-12.9 7.1s-10.1-2.2-13.2-6.4l-14.4-19.3L99 416l186.2 0L219.7 311.3l-38.4 57.6zM219.9 272c8 0 15.5 4.1 19.8 11l76 121.5c2.8 4.5 4.3 9.7 4.3 15.1c0 15.7-12.7 28.4-28.4 28.4L92.4 448C76.7 448 64 435.3 64 419.6c0-5.4 1.5-10.7 4.4-15.2l51.8-81.4c4.3-6.8 11.9-10.9 19.9-10.9c7.4 0 14.4 3.5 18.9 9.4l8.1 10.9 33.3-49.9c4.3-6.5 11.6-10.4 19.4-10.4z"/>
                  </svg>
                </button> -->
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap" :style="{ backgroundColor: color.blue }">
                  Upload image
                </span>
                <!-- Upload Image Dropdown -->
                <transition name="fade">
                  <div v-if="showUploadDropdown" ref="uploadDropdown" class="absolute left-0 mt-2 z-50 bg-white rounded-lg shadow-lg w-80 p-4 border border-gray-200" style="min-width: 320px;">
                    <div class="flex items-center justify-between mb-2">
                      <p class="text-base font-semibold">Upload image</p>
                      <button @click="closeUploadDropdown" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                    <div class="flex border-b mb-3">
                      <button :class="['px-3 py-1 text-xs font-medium', uploadTab === 'url' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600']" @click="uploadTab = 'url'">From URL</button>
                      <button :class="['px-3 py-1 text-xs font-medium ml-2', uploadTab === 'file' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600']" @click="uploadTab = 'file'">Browse file</button>
                    </div>
                    <div v-if="uploadTab === 'url'">
                      <label class="block text-xs mb-1">Image source</label>
                      <input v-model="uploadUrl" type="text" placeholder="Paste image URL..." class="w-full border border-gray-300 rounded px-2 py-1 mb-2 text-xs" />
                    </div>
                    <div v-else>
                      <label class="block text-xs mb-1">Image source</label>
                      <input type="file" @change="onFileChange" class="w-full border border-gray-300 rounded px-2 py-1 mb-2 text-xs" />
                    </div>
                    <label class="block text-xs mb-1">Alt tag (optional)</label>
                    <input v-model="uploadAlt" type="text" class="w-full border border-gray-300 rounded px-2 py-1 mb-2 text-xs" />
                    <div class="flex gap-2 mb-2">
                      <div class="flex-1">
                        <label class="block text-xs mb-1">Width (optional)</label>
                        <input v-model="uploadWidth" type="number" min="0" class="w-full border border-gray-300 rounded px-2 py-1 text-xs" />
                      </div>
                      <div class="flex-1">
                        <label class="block text-xs mb-1">Height (optional)</label>
                        <input v-model="uploadHeight" type="number" min="0" class="w-full border border-gray-300 rounded px-2 py-1 text-xs" />
                      </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-2">
                      <button @click="closeUploadDropdown" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">Cancel</button>
                      <button :disabled="!canAddImage" @click="addUploadToArticle" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50 text-xs">Add to article</button>
                    </div>
                  </div>
                </transition>
              </div>
            </div>

            <!-- Right Toolbar -->
            <div class="flex items-center space-x-3">
              <!-- AI Image Creator -->
              <div class="relative group">
                <!-- <button class="px-3 py-2 border border-gray-300 rounded text-sm flex items-center space-x-2 hover:bg-gray-50/5" @click="showAIImageDrawer = true">
                  <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                  </svg>
                </button> -->
                <button 
                  v-if="hasChanges == true"
                  class="px-3 py-2 border border-gray-300 rounded text-sm flex items-center space-x-2 hover:bg-gray-100/5 hover:text-white"
                  @click="updateArticle"
                  :disabled="updatingArticle == true"
                >
                  Update Article
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"  :style="{ backgroundColor: color.blue }">
                  Click to Update your Article.
                </span>
              </div>

              <!-- Write with AI -->
              <div class="relative group">
                <button class="px-4 py-2 text-white rounded text-sm flex items-center space-x-2 font-medium"  @click="createArticle()"
                  style="background: linear-gradient(90deg, #E10C9A 0%, #2D8AF5 100%);"
                >
                  <svg  class="w-4 h-4" fill="currentColor" viewBox="0 0 24 25">
                    <path d="M6.50781 13.9795L7.29227 15.5484C7.55776 16.0794 7.6905 16.3449 7.86784 16.5749C8.0252 16.7791 8.20822 16.9621 8.41236 17.1195C8.64243 17.2968 8.90791 17.4296 9.43889 17.695L11.0078 18.4795L9.43889 19.264C8.90791 19.5294 8.64243 19.6622 8.41236 19.8395C8.20822 19.9969 8.0252 20.1799 7.86784 20.3841C7.6905 20.6141 7.55776 20.8796 7.29227 21.4106L6.50781 22.9795L5.72335 21.4106C5.45786 20.8796 5.32512 20.6141 5.14778 20.3841C4.99042 20.1799 4.8074 19.9969 4.60326 19.8395C4.37319 19.6622 4.10771 19.5294 3.57673 19.264L2.00781 18.4795L3.57673 17.695C4.10771 17.4296 4.37319 17.2968 4.60326 17.1195C4.8074 16.9621 4.99042 16.7791 5.14778 16.5749C5.32512 16.3449 5.45786 16.0794 5.72335 15.5484L6.50781 13.9795Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15.0078 2.97949L16.1864 6.04391C16.4684 6.77714 16.6094 7.14375 16.8287 7.45213C17.0231 7.72544 17.2618 7.96424 17.5352 8.15858C17.8435 8.37785 18.2102 8.51886 18.9434 8.80087L22.0078 9.97949L18.9434 11.1581C18.2102 11.4401 17.8435 11.5811 17.5352 11.8004C17.2618 11.9948 17.0231 12.2335 16.8287 12.5069C16.6094 12.8152 16.4684 13.1819 16.1864 13.9151L15.0078 16.9795L13.8292 13.9151C13.5472 13.1819 13.4062 12.8152 13.1869 12.5069C12.9925 12.2335 12.7538 11.9948 12.4804 11.8004C12.1721 11.5811 11.8054 11.4401 11.0722 11.1581L8.00781 9.97949L11.0722 8.80087C11.8054 8.51886 12.1721 8.37785 12.4804 8.15858C12.7538 7.96424 12.9925 7.72544 13.1869 7.45213C13.4062 7.14375 13.5472 6.77714 13.8292 6.04391L15.0078 2.97949Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <span class="text-nowrap">Write with AI</span>
                </button>
                <span class="absolute left-1/2 -top-9 -translate-x-1/2 mt-2 px-2 py-1 rounded text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-10 whitespace-nowrap"
                :style="{ backgroundColor: color.blue }"
                >
                  Get content ideas and generate text with AI.
                </span>
              </div>

              <!-- Expand Button -->
              <button class="p-2 hover:bg-gray-100/5 rounded" @click="isExpanded = !isExpanded" :class="[isExpanded ? '!rotate-180' : '!rotate-0']">
                <svg class="w-4 h-4 transform transition-transform"  fill="currentColor" viewBox="0 0 24 24">
                  <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
        <!-- Editor Content Area -->
        <div class="flex-1 overflow-y-auto mx-6 px-2 mb-3 gap-4 min-w-[1000px] rounded-xl" style="max-height: 100vh;" :style="{ backgroundColor: color.secondary }">
          <div class="w-full px-6 py-8 ">
            <!-- AI Banner (conditionally shown) -->
            <!-- <div v-if="showAIBanner" class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-center justify-between">
              <div class="flex items-center space-x-4">
                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <div>
                  <div class="font-medium text-green-900">Try out the most Powerful SEO Content AI Writer</div>
                  <div class="text-sm text-green-700">Generate a full article from a keyword or topic in just a few clicks.</div>
                </div>
              </div>
              <button 
                @click="createArticle()"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 flex items-center space-x-2"
              >
                <span>Write with AI</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
              </button>
            </div> -->
           <!--<div class="gPPkCS">
            <div class="container" 
             v-if="showData == false" 
            :style="{backgroundColor: color.blue}">
              <div class="loading-message">
                <div class="ant-spin ant-spin-spinning mr-2" aria-live="polite" aria-busy="true">
                  <span role="img" aria-label="loading" class="anticon anticon-loading anticon-spin ant-spin-dot">
                    <svg viewBox="0 0 1024 1024" width="1em" height="1em" fill="currentColor">
                      <path d="M988 548c-19.9 0-36-16.1-36-36 0-59.4-11.6-117-34.6-171.3a440.45 440.45 0 00-94.3-139.9 437.71 437.71 0 00-139.9-94.3C629 83.6 571.4 72 512 72c-19.9 0-36-16.1-36-36s16.1-36 36-36c69.1 0 136.2 13.5 199.3 40.3C772.3 66 827 103 874 150c47 47 83.9 101.8 109.7 162.7 26.7 63.1 40.2 130.2 40.2 199.3.1 19.9-16 36-35.9 36z"></path>
                    </svg>
                  </span>
                </div>
                <span class="loading-text">Generated AI Content will be added to this article soon.</span>
              </div>
            </div>
          </div>-->
          <template v-if="showData == false">
            <div class="relative flex items-center justify-center">
              <AiLoader 
                :messages="['Your idea’s evolving', 'The AI’s on caffeine' , 'Hang tight' , 'Greatness is compiling']"
                headline="Generating Content"
                :speed="3600"
                :icon='`<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                      <path d="M7.54036 4.29264H3.31536C2.70864 4.29264 2.40528 4.29264 2.17354 4.41072C1.9697 4.51458 1.80397 4.68031 1.70011 4.88415C1.58203 5.11589 1.58203 5.41925 1.58203 6.02598V7.97598C1.58203 8.5827 1.58203 8.88606 1.70011 9.1178C1.80397 9.32164 1.9697 9.48737 2.17354 9.59123C2.40528 9.70931 2.70864 9.70931 3.31536 9.70931H7.54036M9.70703 4.29264H10.682C11.2888 4.29264 11.5921 4.29264 11.8239 4.41072C12.0277 4.51458 12.1934 4.68031 12.2973 4.88415C12.4154 5.11589 12.4154 5.41925 12.4154 6.02598V7.97598C12.4154 8.5827 12.4154 8.88606 12.2973 9.1178C12.1934 9.32164 12.0277 9.48737 11.8239 9.59123C11.5921 9.70931 11.2888 9.70931 10.682 9.70931H9.70703M9.70703 11.876L9.70703 2.12598M11.0612 2.12598L8.35286 2.12598M11.0612 11.876L8.35286 11.876" stroke="#EDEDED" stroke-width="0.866667" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>`'
              />
            </div>
          </template>
            <!-- Content Editor -->
            <div class="min-h-96">
              <div id="editorContainer"
                ref="editor"
                contenteditable="true" 
                @input="updateContent"
                class="w-full p-4 pb-20 border-none outline-none text-white leading-relaxed"
                style="min-height: 400px;"
                :style="{ fontSize: getFontSize() }"
                placeholder="Start writing your content here..."
              >
              </div>
          </div>
          </div>
        </div>
      </div>
      <!-- Right Side: Content Scoring Dashboard -->
      <div v-show="!isExpanded" class="hidden lg:block h-screen overflow-y-auto" style="flex:1"> <!-- Responsive: hide on mobile, show on large screens -->
        <CSChartCell :countryLocation="location" :keywords="getTargetKeyWords()" :dataOptimized="contentOptimizedData" :contentGeniusId="contentId" :isChanged="hasChanges" @updateArticleScore="updateScore" :updated="isUpdated"/>
      </div>
    </div>

    <!-- Add Keyword Modal -->
    <!-- <div v-if="showAddKeyword" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-96">
        <h3 class="text-lg font-medium mb-4">Add Keyword</h3>
        <input 
          v-model="newKeyword"
          @keyup.enter="addKeyword"
          class="w-full border border-gray-300 rounded px-3 py-2 mb-4"
          placeholder="Enter keyword"
          ref="keywordInput"
        />
        <div class="flex justify-end space-x-2">
          <button 
            @click="showAddKeyword = false"
            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50"
          >
            Cancel
          </button>
          <button 
            @click="addKeyword"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            Add
          </button>
        </div>
      </div>
    </div> -->
    <!-- AI Image Drawer -->
    <AIImageDrawer :isOpen="showAIImageDrawer" @close="showAIImageDrawer = false"/>
    <!-- AI Writer Drawer -->
    <AIWriterDrawer
      :isOpen="showAIWriterDrawer"
      :dataFetched="dataFetched"
      @close="showAIWriterDrawer = false; showAIBanner = true;"
      @generate="generateArticle"
      @showData="showData = true"
      :isGeneratingBlog="generatingBlog"
    />
    <!-- Upload Image Modal -->
    <Transition name="fade">
      <div v-if="showUploadModal" class="fixed inset-0 z-[1000] flex items-center justify-center bg-black bg-opacity-60" @click.self="closeUploadModal">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
          <div class="flex items-center justify-between mb-4">
            <p class="text-lg font-semibold">Upload image</p>
            <button @click="closeUploadModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div>
            <div class="flex border-b mb-4">
              <button :class="['px-4 py-2 text-sm font-medium', uploadTab === 'url' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600']" @click="uploadTab = 'url'">From URL</button>
              <button :class="['px-4 py-2 text-sm font-medium ml-2', uploadTab === 'file' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600']" @click="uploadTab = 'file'">Browse file</button>
            </div>
            <div v-if="uploadTab === 'url'">
              <label class="block text-sm mb-1">Image source</label>
              <input v-model="uploadUrl" type="text" placeholder="Paste image URL..." class="w-full border border-gray-300 rounded px-3 py-2 mb-3 text-sm" />
            </div>
            <div v-else>
              <label class="block text-sm mb-1">Image source</label>
              <input type="file" @change="onFileChange" class="w-full border border-gray-300 rounded px-3 py-2 mb-3 text-sm" />
            </div>
            <label class="block text-sm mb-1">Alt tag (optional)</label>
            <input v-model="uploadAlt" type="text" class="w-full border border-gray-300 rounded px-3 py-2 mb-3 text-sm" />
            <div class="flex gap-4 mb-3">
              <div class="flex-1">
                <label class="block text-sm mb-1">Width (optional)</label>
                <input v-model="uploadWidth" type="number" min="0" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
              </div>
              <div class="flex-1">
                <label class="block text-sm mb-1">Height (optional)</label>
                <input v-model="uploadHeight" type="number" min="0" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
              </div>
            </div>
            <div class="flex justify-end gap-2 mt-4">
              <button @click="closeUploadModal" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">Cancel</button>
              <button :disabled="!canAddImage" @click="addUploadToArticle" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50">Add to article</button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script>
import CustomDropdown from '../../common/CustomDropdown.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { library } from '@fortawesome/fontawesome-svg-core';
import { faSpinner, faCheck, faSquareCheck } from '@fortawesome/free-solid-svg-icons';
import { faEye as faEyeRegular, faCircle as faCircleRegular } from '@fortawesome/free-regular-svg-icons';
import AIImageDrawer from './AIImageDrawer.vue';
import AIWriterDrawer from './AIWriterDrawer.vue';
import CSChartCell from './CSChartCell.vue';
import html2pdf from 'html2pdf.js'; // ⬅ add this import
import { faFilePdf } from '@fortawesome/free-solid-svg-icons';
import { Tooltip } from "bootstrap";
import { useContentStore } from '../../../../js/store/contentGenius'
import { useAuthStore } from '../../../store/auth'
import AiLoader from "@/components/loader/aiLoader.vue";
import { exportBrief,  generateArticleWithAi, updateEditorContent } from '../../../services/contentGeniusApis'
library.add(faFilePdf);

library.add(faSpinner, faCheck, faSquareCheck, faEyeRegular, faCircleRegular);
const statusIcons = {
  'Not begun': ['far', 'circle'],         // regular circle
  'In Progress': ['fas', 'spinner'],     // solid spinner
  'Needs Review': ['far', 'eye'],        // regular eye
  'Published': ['fas', 'check'],         // solid check
  'completed': ['fas', 'square-check']   // solid checked square
};

export default {
  name: 'ContentEditor',
  components: { CustomDropdown, FontAwesomeIcon, AIImageDrawer, AIWriterDrawer, CSChartCell,AiLoader },
  props: {
    document: {
      type: Object,
      default: null
    },
    loading: {
      type: Boolean,
      default: false
  },
  contentOptimizationData :{
    type: Object,
    default: null
  }
  },
  data() {
    return {
      showMetaSuggestions:false,
      metaSuggestions: null,
      folder: null,
      showMeta: false,
      generatingMeta:false,
      metaSuggestionTitle: "",
      metaSuggestionDesc: "",
      isUpdated: false,
      contentId: null,
      hasChanges: false,
      originalData: null,
      showSidebar: true,
      showAIBanner: true,
      showAddKeyword: false,
      addingKeyWord:false,
      fetchedData: null,
      expanded: false,
      newKeyword: '',
      dataFetched: false,
      showData: null,
      generatingBlog: false,
      contentOptimizedData: null,
      updatingArticle: null,
      // Main document data - ready for API integration
      documentData: {
        id: null,
        title: '',
        status: 'draft',
        language: 'English (US)',
        content: '',
        headingLevel: 'H1',
        zoom: '100%',
        createdAt: null,
        updatedAt: null,
        userId: null,
        projectId: null
      },
      errors: {
        title: null,
        description: null,
      },
      contentType: null,
      // Keywords data
      keywords: [],

      suggestedKeywords: [],
      location: null,
      keywordQuota: {
        used: 39,
        total: 600
      },
      statusIcons,
      projects: [
        {
          id: 1,
          name: 'All Articles',
          articleCount: 5,
          domain: 'https://speedygarageservices.com/'
        },
        {
          id: 2,
          name: 'Uncategorized Articles',
          articleCount: 5,
          domain: null
        },
        {
          id: 3,
          name: 'Topic Map #145612 | garage door repair | https://speedygarageservices.com/',
          articleCount: 0,
          domain: null
        }
      ],
      showAIImageDrawer: false,
      token : localStorage.getItem('token'),
      showAIWriterDrawer: false,
      showUploadModal: false,
      showUploadDropdown: false,
      uploadTab: 'url',
      uploadUrl: '',
      uploadFile: null,
      uploadAlt: '',
      uploadWidth: '',
      uploadHeight: '',
      isExpanded: false,

      color:{
        primary:'#0B0B1F',
        secondary:'#131327',
        blue:'#2B82F7'
      }
    }
  },

  computed: {
    selectedProjectName() {
      const found = this.projects.find(p => p.id === this.documentData.projectId);
      return found ? found.name : 'Select Project';
    },
    canAddImage() {
      if (this.uploadTab === 'url') return !!this.uploadUrl
      return !!this.uploadFile
    },
    currentSnapshot() {
    return {
      title: this.documentData.title,
      content: this.documentData.content,
      keywords: this.keywords,
      suggestedKeywords: this.suggestedKeywords
    }
  },
  contentStore() {
      return useContentStore();
    },
    contentGeneratingState() {
    return this.contentStore.contentGeneratingState;
  },
  },
  mounted() {
    document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new Tooltip(el);
  });
  });

    this.setEditorContent(this.documentData.content);
    window.addEventListener('keydown', this.handleUploadKeydown)
  },

  beforeUnmount() {
    window.removeEventListener('keydown', this.handleUploadKeydown)
  },

  methods: {
  async updateMeta () {
    this.errors = { title: null, description: null };

    if (!this.metaSuggestionTitle || this.metaSuggestionTitle.length < 10) {
      this.errors.title = "The title field must be at least 10 characters.";
    }
    if (!this.metaSuggestionDesc || this.metaSuggestionDesc.length < 50) {
      this.errors.description = "The description field must be at least 50 characters.";
    }

    if (this.errors.title || this.errors.description) {
      return; // stop if invalid
    }

    const formatedData = {
      content_genius_id: this.contentId,
      title: this.metaSuggestionTitle,
      description: this.metaSuggestionDesc
    };

    const response = await fetch('/api/seo/upsert-meta', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${this.token}`,
      },
      body: JSON.stringify(formatedData)
    });

    const result = await response.json();
    // this.metaSuggestionTitle = '';
    // this.metaSuggestionDesc = '';
     this.$emit('fetchArticles')
    this.documentData.title = this.metaSuggestionTitle
    this.showMeta = false;
    this.showMetaSuggestions = false;
  },

    // Content methods
    useMetaContent(content){
      this.errors = ""
      this.showMetaSuggestions = false
      this.showMeta = true
      this.metaSuggestionDesc = content.description
      this.metaSuggestionTitle = content.title
    },
    setEditorContent(content) {
      if (this.$refs.editor) {
        this.$refs.editor.innerHTML = content || '';
      }
    },
    updateContent(event) {
      this.documentData.content = event.target.innerHTML;
      this.documentData.updatedAt = new Date().toISOString();
    },
    format(command, value = null) {
      const selection = window.getSelection();
      if (!selection || selection.rangeCount === 0) return;

      // Keep editor focus
      const activeEl = document.activeElement;
      if (activeEl && activeEl.contentEditable === 'true') {
        activeEl.focus();
      }

      // Handle Undo / Redo
      if (command === 'undo' || command === 'redo') {
        document.execCommand(command, false, null);
        return;
      }

      // Toggle basic styles (bold, italic, underline, strikeThrough)
      if (['bold', 'italic', 'underline', 'strikeThrough'].includes(command)) {
        document.execCommand(command, false, value);
        this.hasChanges = true;
        return;
      }

      // Headings and block formats
      if (command === 'formatBlock') {
        document.execCommand('formatBlock', false, value);
        this.hasChanges = true;
        return;
      }

      // Lists
      if (command === 'insertUnorderedList' || command === 'insertOrderedList') {
        document.execCommand(command, false, null);
        this.hasChanges = true;
        return;
      }

      // Code toggle
      if (command === 'code') {
        const selection = window.getSelection();
        if (!selection.rangeCount) return;
        const range = selection.getRangeAt(0);
        let node = selection.anchorNode;

        // Fix: if selection is an element node (not text), step into its child
        if (node.nodeType !== Node.TEXT_NODE && node.firstChild) {
          node = node.firstChild;
        }

        // Detect if we're currently inside <code>
        const codeParent = node.parentElement?.closest('code');

        if (codeParent) {
          // ✅ Toggle OFF (unwrap <code>)
          const parent = codeParent.parentNode;
          const textNode = document.createTextNode(codeParent.textContent);
          parent.replaceChild(textNode, codeParent);

          // Reposition cursor after unwrapped text
          const newRange = document.createRange();
          newRange.setStartAfter(textNode);
          newRange.collapse(true);
          selection.removeAllRanges();
          selection.addRange(newRange);
        } else {
          // ✅ Toggle ON (wrap selection with <code>)
          const text = range.toString();
          if (!text) return;

          const codeEl = document.createElement('code');
          codeEl.textContent = text;
          codeEl.style.color = '#000';
          codeEl.style.background = '#f5f5f5';
          codeEl.style.padding = '2px 4px';
          codeEl.style.borderRadius = '4px';
          codeEl.style.fontFamily = 'monospace';

          range.deleteContents();
          range.insertNode(codeEl);

          // Move cursor after inserted code element
          const newRange = document.createRange();
          newRange.setStartAfter(codeEl);
          newRange.collapse(true);
          selection.removeAllRanges();
          selection.addRange(newRange);
        }

        // Mark editor as changed
        this.hasChanges = true;
        this.updateContent({ target: this.$refs.editor });
        return;
      }


    },

  // small helper to escape HTML
  _escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  },

    applyHeading() {
      let tag = this.documentData.headingLevel;
      if (this.$refs.editor) {
        this.$refs.editor.focus();
        document.execCommand("formatBlock", false, `<${tag}>`);
        this.updateContent({ target: this.$refs.editor });
      }
    },
    getFontSize() {
      const zoomMap = {
        '50%': '12px',
        '75%': '14px',
        '100%': '16px',
        '125%': '18px',
        '150%': '20px'
      };
      return zoomMap[this.documentData.zoom] || '16px';
    },

    exportDocument() {
      const title = this.documentData.title || "Untitled Document";
      const content = this.documentData.content || "";

      const plainContent = content
        .replace(/<[^>]+>/g, '')  
        .replace(/\s+/g, ' ')
        .trim();

      const keywords = this.keywords.map(k => k.name).join(", ");
      const suggested = this.suggestedKeywords.map(s => s.text).join(", ");

      const finalText = `Title: ${title}\n\nContent:\n${plainContent}\n\nKeywords: ${keywords}\n\nSuggested Keywords: ${suggested}`;

      // Create a Blob for download
      const blob = new Blob([finalText], { type: "text/plain" });
      const url = URL.createObjectURL(blob);

      // Trigger download
      const a = document.createElement("a");
      a.href = url;
      a.download = `${title}.txt`;
      a.click();

      URL.revokeObjectURL(url);
    },

    async generateMetaWithAI() {
      this.generatingMeta = true
      const formatedData = {
        title: this.documentData.title,
        keyword: this.keywords[0].name,
        content: this.documentData.content
      }
      const response =  await fetch('/api/seo/generate-meta', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json','Authorization': `Bearer ${this.token}` },
        body: JSON.stringify(formatedData) 
      });
      const data = await response.json();
      this.showMetaSuggestions = true;
      this.showMeta = false
      this.metaSuggestions = data.data.meta
      this.generatingMeta = false
    },

    updateScore(){
      const keywordNames = this.keywords.map(k => k.name);
       this.$emit('getUpdatedScore',this.documentData.title, this.documentData.content, this.document.id, this.keywords[0].name, keywordNames, this.documentData.createdOn)
       this.isUpdated = false
    },
    // Keyword methods
    async addKeyword() {
      this.addingKeyWord = true
      this.showAddKeyword = false;
      if (this.newKeyword.trim()) {
        const keyword = {
          id: Date.now().toString(), // always string for consistency
          name: this.newKeyword.trim(),
          metrics: {
            sv: undefined,
            kd: undefined,
            cpc: undefined
          },
          color: 'gray'
        };
        
        this.keywords.push(keyword);
        const KeyWordData = await this.getKeyWordsData(this.newKeyword)

        this.keywords = this.keywords.filter(k => !( 
          k.metrics.cpc == undefined &&
          k.metrics.kd == undefined &&
          k.metrics.sv == undefined &&
          k.name === KeyWordData.relatedKeywords[0].name
        ))

        const normalizedRelated = KeyWordData.relatedKeywords.map(k => ({
          ...k,
          id: (k.id || `${Date.now()}-${Math.random()}`).toString()
        }))
        const normalizedSuggested = KeyWordData.suggestedKeywords.map(k => ({
          ...k,
          id: (k.id || `${Date.now()}-${Math.random()}`).toString()
        }))

        this.keywords.push(...normalizedRelated)
        this.suggestedKeywords.push(...normalizedSuggested)
        this.newKeyword = '';
        this.showAddKeyword = false;
        this.saveKeyword(keyword);
        this.addingKeyWord = false
      }
    },

    addKeywordFromSuggestion(suggestion) {
      const keyword = {
        id: Date.now(),
        name: suggestion.text,
        metrics: suggestion.metrics,
        color: 'blue'
      };
      
      this.keywords.push(keyword);
      this.keywordQuota.used += 1;
      this.removeSuggestion(suggestion.id);
      
      // API call would go here
      this.saveKeyword(keyword);
    },

    removeKeyword(keywordId) {
      const index = this.keywords.findIndex(k => k.id === keywordId);
      if (index !== -1) {
        this.keywords.splice(index, 1);
        this.keywordQuota.used -= 1;
        
        // API call would go here
        this.deleteKeyword(keywordId);
      }
    },

    removeSuggestion(suggestionId) {
      const index = this.suggestedKeywords.findIndex(s => s.id === suggestionId);
      if (index !== -1) {
        this.suggestedKeywords.splice(index, 1);
      }
    },

    async getKeyWordsData(keyWord)  {
      try {
        //  isLoading.value = true;
        const response = await fetch('/api/related-keyword', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.token}`
          },
          body: JSON.stringify({
            keywords: this.getKeywordsArray(keyWord),
            hl: "English",
            location: this.document.location,
          })
        });

        const data = await response.json();
        const keywordData = data.data;
        const contentKeyords =  this.getFormatedKeyWords(keywordData)
        return contentKeyords
        } catch (err) {
          // isLoading.value = false;
        console.error('Failed to load articles:', err);
      }},

       getKeywordsArray(keywords) {
        if (Array.isArray(keywords)) {
          if (keywords.length === 1 && typeof keywords[0] === 'string' && keywords[0].includes(',')) {
            return keywords[0].split(',').map(k => k.trim()).filter(Boolean)
          }
          // Filter out empty strings
          return keywords.filter(k => k && k.trim())
        }
        if (typeof keywords === 'string') {
          return keywords.split(',').map(k => k.trim()).filter(Boolean)
        }
        return []
      },

   getFormatedKeyWords(keywordData){
    const keywords = [];
    const suggestedKeywords = [];
    let suggestedId = 1;
    
    Object.keys(keywordData).forEach((key, index) => {
      const item = keywordData[key];
      
      // Keywords (related_keywords)
      const related = item.related_keywords?.data?.[0];      
      if (related) {
        keywords.push({
          id: index + 1,
          name: item.keyword,
          metrics: {
            sv: related.avg_search_volume,
            kd: related.keyword_difficulty,
            cpc: '$' + related.cpc
          },
          color: 'green'
        });
      }
      const suggested = item.suggested_keywords?.data || [];

      suggested.forEach((s) => {
        suggestedKeywords.push({
          id: suggestedId++,
          text: s.text ?? s.keyword, // fallback if it's "keyword"
          metrics: {
            sv: s.metrics?.sv,
            kd: s.metrics?.kd,
            cpc: s.metrics?.cpc ?? ('$' + s.cpc)
          }
        });
      });
    });

    return {
        relatedKeywords: keywords,       
        suggestedKeywords: suggestedKeywords
      }
    },


    // Document actions
    shareDocument() {
      // Implement share functionality
      console.log('Sharing document...');
    },

    selectProject(project) {
      this.documentData.projectId = project.id;
    },

    // Auto-save functionality
    startAutoSave() {
      setInterval(() => {
        if (this.documentData.content && this.documentData.id) {
          this.saveDocument();
        }
      }, 30000); // Auto-save every 30 seconds
    },
    closeUploadModal() {
      this.showUploadModal = false
      this.uploadTab = 'url'
      this.uploadUrl = ''
      this.uploadFile = null
      this.uploadAlt = ''
      this.uploadWidth = ''
      this.uploadHeight = ''
    },
    toggleUploadDropdown() {
      this.showUploadDropdown = !this.showUploadDropdown
      if (this.showUploadDropdown) {
        this.$nextTick(() => {
          document.addEventListener('mousedown', this.handleClickOutsideUpload)
          window.addEventListener('keydown', this.handleUploadKeydown)
        })
      } else {
        document.removeEventListener('mousedown', this.handleClickOutsideUpload)
        window.removeEventListener('keydown', this.handleUploadKeydown)
      }
    },
    closeUploadDropdown() {
      this.showUploadDropdown = false
      this.uploadTab = 'url'
      this.uploadUrl = ''
      this.uploadFile = null
      this.uploadAlt = ''
      this.uploadWidth = ''
      this.uploadHeight = ''
      document.removeEventListener('mousedown', this.handleClickOutsideUpload)
      window.removeEventListener('keydown', this.handleUploadKeydown)
    },
    handleClickOutsideUpload(e) {
      const dropdown = this.$refs.uploadDropdown
      const button = this.$refs.imageButton
      if (dropdown && !dropdown.contains(e.target) && button && !button.contains(e.target)) {
        this.closeUploadDropdown()
      }
    },
    handleUploadKeydown(e) {
      if (this.showUploadDropdown && e.key === 'Escape') this.closeUploadDropdown()
    },
    onFileChange(e) {
      const file = e.target.files[0]
      this.uploadFile = file || null
    },
    addUploadToArticle() {
      // Mock: just alert the info
      alert('Add to article: ' + (this.uploadTab === 'url' ? this.uploadUrl : this.uploadFile?.name))
      this.closeUploadDropdown()
    },
    createArticle () {
      try {
        this.showAIWriterDrawer = true
      } catch (err) {
        console.error('Failed to load articles:', err);
      }
    },
  async generateArticle() {
    try {
      const keyWords = this.getTargetKeyWords();
      this.showData = false;
      this.dataFetched = null;

      const data = await generateArticleWithAi(
        keyWords,
        this.documentData.title,
        this.contentType,
        this.token
      );

      if (data.code === 200) {
        this.showData = true;
        this.dataFetched = true;
        this.fetchedData = data;

        // ✅ 1. Clear existing editor content completely before inserting new data
        if (this.$refs.editorContainer) {
          const editor = this.$refs.editorContainer.querySelector('#editorContainer');
          if (editor) editor.innerHTML = ''; // hard reset for Quill / contenteditable
        }

        // ✅ 2. Generate and apply new AI content
        this.formatData(this.fetchedData, true);

        // ✅ 3. Wait for Vue updates, then rebuild baseline and show Update button
        this.$nextTick(() => {
          this.originalData = JSON.parse(
            JSON.stringify({
              title: this.documentData.title,
              content: this.documentData.content,
              keywords: this.keywords,
              suggestedKeywords: this.suggestedKeywords,
            })
          );

          this.hasChanges = true;
        });
      } else {
        this.dataFetched = false;
      }
    } catch (err) {
      console.error("Failed to load articles:", err);
      this.dataFetched = true;
    }
  },

    getTargetKeyWords(){
      const keyWords = [];
      this.keywords.forEach((keyword, index) => {
        keyWords.push(keyword.name)
      })
      return keyWords
    },
    deepEqual(obj1, obj2) {
      return JSON.stringify(obj1) === JSON.stringify(obj2);
    },

    formatData(data,   isGenerated = false ) {
     if(this.showData){
       if(this.isUpdated == true){
        this.hasChanges = true;
      }else{
        this.hasChanges = false;
      }
      const decodeHTML = (html) => {
        const txt = document.createElement('textarea');
        txt.innerHTML = html;
        return txt.value;
      };

      const cleanBlog = decodeHTML(
        data.blog.replace(/^```html\s*/i, '').replace(/```$/i, '')
      );
      
      const parser = new DOMParser();
      const doc = parser.parseFromString(cleanBlog, 'text/html');
      
      doc.querySelectorAll('style').forEach(styleTag => {
        let scopedCss = styleTag.textContent.replace(
          /(^|\})\s*([^{]+)/g,
          (match, brace, selector) => {
            if (!selector.trim() || selector.includes('@')) return match; 
            return `${brace} #editorContainer ${selector}`;
          }
        );

        const clonedStyle = document.createElement('style');
        clonedStyle.textContent = scopedCss;
        document.head.appendChild(clonedStyle);
      });

      const fallbackStyles = `
        #editorContainer h1 { font-size: 2rem; font-weight: bold; margin: 1rem 0 0.5rem; }
        #editorContainer h2 { font-size: 1.5rem; font-weight: bold; margin: 1rem 0 0.5rem; }
        #editorContainer h3 { font-size: 1.25rem; font-weight: bold; margin: 0.75rem 0 0.5rem; }
        #editorContainer p  { margin-bottom: 1rem; line-height: 1.5; }
        #editorContainer ul { padding-left: 1.5rem; margin-bottom: 1rem; list-style-type: disc; }
        #editorContainer ol { padding-left: 1.5rem; margin-bottom: 1rem; list-style-type: decimal; }
        #editorContainer table { border-collapse: collapse; width: 100%; margin-bottom: 1rem; }
        #editorContainer th, #editorContainer td { border: 1px solid #ddd; padding: 8px; }
        #editorContainer th { background-color: #f2f2f2; color: black }
        #editorContainer pre { background: #f5f5f5; color: black; padding: 1rem; overflow-x: auto; border-radius: 4px; white-space: pre-wrap; word-break: break-word;
      }
      #editorContainer pre code {
        font-family: monospace;
      }`;

      const fallbackStyleTag = document.createElement('style');
      fallbackStyleTag.textContent = fallbackStyles;
      document.head.appendChild(fallbackStyleTag);

      const articleContent = doc.body.innerHTML;
      if (this.$refs.editor) {
        this.$refs.editor.innerHTML = `<div id="editorContainer">${articleContent.trim()}</div>`;
         this.documentData.content = this.$refs.editor.innerHTML;
      }
    if (!isGenerated) {
        this.originalData = JSON.parse(JSON.stringify({
        title: this.documentData.title,
        content: this.documentData.content,
        keywords: this.keywords,
        suggestedKeywords: this.suggestedKeywords
      }));
    }
    this.hasChanges = isGenerated ? true : false;
      this.showData = null
     }
    },
    resetStates(){
      this.generatingBlog = false
      this.showMetaSuggestions = false;
      this.showMeta = false;
      this.errors = ''
      this.metaSuggestions = null
      this.metaSuggestionDesc = null
      this.metaSuggestionTitle = null
      this.isUpdated = false
      this.hasChanges = false
      this.showData = false
      this.dataFetched = null;
      this.setEditorContent(null)
    },

    async updateArticle() {
      try {
        this.updatingArticle = true;
        const formatedData = {
          content_genius_id: this.contentId,
          related_suggested_keyword: {
            data: this.keywords.map(keyword => ({
              keyword: keyword.name,
              related_keywords: {
                "tool name": "keyword_suggestions",
                data: this.keywords || []
              },
              suggested_keywords: {
                "tool name": "keyword_suggestions",
                data: this.suggestedKeywords || []
              }
            }))
          },
          content: this.documentData.content,
          title: this.documentData.title,
          createdOn: this.documentData.createdOn
        };
         const response = updateEditorContent(formatedData, this.token)

        if (response.ok) {
          this.originalData = JSON.parse(JSON.stringify({
            title: this.documentData.title,
            content: this.documentData.content,
            keywords: this.keywords,
            suggestedKeywords: this.suggestedKeywords
          }));
        }
      this.$emit('updated', formatedData)
      this.hasChanges = false;
      this.isUpdated = true
      this.updatingArticle = false
      } catch (err) {
        this.updatingArticle = false
        console.error(err);
      }
    },

    async exportContentToPDF () {
      exportBrief(this.$refs.editor,this.documentData.title, this.documentData.language);
    },
},
  watch: {
    document: {
      handler(newDoc) {        
        if (newDoc) {
          this.documentData = { ...this.documentData, ...newDoc };
        }
      },
      immediate: true
    },
    'documentData.content': {
      handler(newVal) {
        if (this.$refs.editor && this.$refs.editor.innerHTML !== newVal) {
          this.setEditorContent(newVal);
        }
      },
      deep: true
    },
    "documentData.headingLevel"(newVal) {
      this.applyHeading();
    },
    loading(newVal) {
      if (newVal) {
        this.showData = false
        this.dataFetched = null
        this.generatingBlog = true
      } else {
        this.generatingBlog = false
      }
    },
    currentSnapshot: {
      deep: true,
      handler(newVal) {
        if (!this.originalData) return;

        // Use deep comparison
        const hasChanged = !this.deepEqual(newVal, this.originalData);
        this.hasChanges = hasChanged;
      }
    },
    keywords: {
  handler(newVal) {
    if (!this.originalData) return;

    const hasChanged = !this.deepEqual(newVal, this.originalData.keywords);
    if (hasChanged !== this.hasChanges) {
      this.hasChanges = hasChanged;
    }
  },
  deep: true
},

suggestedKeywords: {
  handler(newVal) {
    if (!this.originalData) return;

    const hasChanged = !this.deepEqual(newVal, this.originalData.suggestedKeywords);
    if (hasChanged !== this.hasChanges) {
      this.hasChanges = hasChanged;
    }
  },
  deep: true
},

  document(newVal) {
    this.resetStates()
    this.contentOptimizedData = newVal.optimizeData
    this.location = newVal.location
    this.documentData.title = newVal.title
    this.documentData.createdOn = newVal.createdOn
    this.keywords = newVal.keywordData?.relatedKeywords ?? [];
    this.suggestedKeywords = newVal.keywordData?.suggestedKeywords ?? [];
    this.folder = newVal.folder
    this.contentId = newVal?.id
    this.contentType = newVal.contentType
    if(newVal.meta){
    this.metaSuggestionDesc = newVal.meta.description
    this.metaSuggestionTitle = newVal.meta.title        
    }
    if(newVal.article.blog){
      this.fetchedData = true
      this.dataFetched = true
      this.showData = true
      this.fetchedData = newVal.article;
      this.hasChanges = false
      this.originalData = JSON.parse(JSON.stringify({
        title: newVal.title,
        content: newVal.article.blog,
        keywords: newVal.keywordData?.relatedKeywords ?? [],
        suggestedKeywords: newVal.keywordData?.suggestedKeywords ?? []
      }))
      this.$refs.editor.innerHTML = `<div id="editorContainer"></div>`;
    }if(newVal.article.data.blog){
      this.hasChanges = false
      this.showData = true
      this.dataFetched = true;
      this.fetchedData = newVal.article.data
      this.originalData = JSON.parse(JSON.stringify({
        title: newVal?.title,
        content: newVal?.article?.data.blog,
        keywords: newVal?.keywordData?.relatedKeywords,
        suggestedKeywords: newVal?.keywordData?.suggestedKeywords
      }))
    }
  },
  contentGeneratingState(newVal, oldVal) {
    if (newVal === "BlogGenerated") {
        this.showData = true
        this.fetchedData = this.contentStore.getContentEditorData.article
        this.documentData.createdOn =  this.contentStore.getContentEditorData.createdOn
    }
      if (newVal === "scoreUpdated") {
      this.contentOptimizedData = this.contentStore.getOptimizeContent
    }
  },

    contentOptimizationData(newVal){
      if(newVal != null){
        this.contentOptimizedData = newVal;
      }else{
        this.contentOptimizedData = null;
      }
    },
    showData(val) {
      if (val && this.fetchedData) {
        this.formatData(this.fetchedData);
      }
    },
  fetchedData(newData) {
    if (this.showData && newData) {
      this.formatData(newData);
    }
  }
  },

  created() {
    // If a document prop is provided, initialize documentData with it
    if (this.document) {
      this.documentData = { ...this.documentData, ...this.document };
    }
    // Initialize auto-save
    this.startAutoSave();
    
    // Load suggested keywords on component creation
    this.loadSuggestedKeywords();
  }
}
</script>

<style scoped>
/* Custom scrollbar */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Content editor styles */
[contenteditable="true"]:empty:before {
  content: attr(placeholder);
  color: #9ca3af;
  font-style: italic;
}

[contenteditable="true"]:focus {
  outline: none;
}

/* Transition animations */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}

.fade-enter, .fade-leave-to {
  opacity: 0;
}

.gPPkCS {
    height: auto;
    padding: 20px 25px 0px;
    width: 816px;
    margin-top: 0px;
}
.gPPkCS .container {
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
}
@media screen and (max-width: 1216px) {
    .editor_NsObq>div {
        min-width: 1027px;
    }
}
.ant-spin-spinning {
    position: static;
    display: inline-block;
    opacity: 1;
}
@media screen and (max-width: 1216px) {
    .editor_NsObq {
        overflow-x: auto !important;
        padding: 0;
        scrollbar-color: #888 #f1f1f1;
        scrollbar-width: thin;
    }
}

.loading-text {
  font-size: 14px;
  color: #333;
}
/* Spinner animation */
@keyframes loadingCircle {
  100% {
    transform: rotate(360deg);
  }
}

.anticon-loading {
  display: inline-block;
  animation: loadingCircle 1s linear infinite;
}



.ant-popover-inner {
    background-color: #fff;
    background-clip: padding-box;
    border-radius: 2px;
    box-shadow: 0 3px 6px -4px rgba(0, 0, 0, 0.12), 0 6px 16px 0 rgba(0, 0, 0, 0.08), 0 9px 28px 8px rgba(0, 0, 0, 0.05);
}

.ant-popover-inner-content {
    width: -moz-max-content;
    width: max-content;
    max-width: 100%;
    padding: 12px 16px;
    color: rgba(0, 0, 0, 0.85);
}

button, html [type="button"], [type="reset"], [type="submit"] {
    -webkit-appearance: button;
}
.kgkcct {
    background-color: rgb(127, 78, 173);
    border-radius: 5px;
    border: 1px solid transparent;
    padding: 7px 20px;
    color: rgb(255, 255, 255);
    font-size: 14px;
    width: auto;
    height: auto;
    margin: 0px 10px;
    display: flex
;
    align-items: center;
}
.ant-btn, .ant-btn:active, .ant-btn:focus {
    outline: 0;
}

.ant-popover-inner {
    background-color: #fff;
    background-clip: padding-box;
    border-radius: 2px;
    box-shadow: 0 3px 6px -4px rgba(0, 0, 0, 0.12), 0 6px 16px 0 rgba(0, 0, 0, 0.08), 0 9px 28px 8px rgba(0, 0, 0, 0.05);
}
.ant-popover-inner-content {
    width: -moz-max-content;
    width: max-content;
    max-width: 100%;
    padding: 12px 16px;
    color: rgba(0, 0, 0, 0.85);
}
.hMFaJp {
    max-height: 515px;
    overflow-y: auto;
}
.soqRW {
    border: 1px solid rgb(210, 210, 210);
    padding: 14px 10px 11px 11px;
    border-radius: 4px;
    margin-bottom: 8px;
    margin-right: 10px;
}
.enLoBw {
    font-size: 12px;
    color: rgb(0, 0, 0);
    font-weight: 500;
}
.ihnnvy {
    font-size: 12px;
    color: rgb(255, 255, 255);
}
.ant-divider-horizontal {
    display: flex
;
    clear: both;
    width: 100%;
    min-width: 100%;
    margin: 24px 0;
}
button, html [type="button"], [type="reset"], [type="submit"] {
    -webkit-appearance: button;
}
.ant-btn > span {
    display: inline-block;
}
.cfLUqL {
    background-color: rgba(127, 78, 173, 0.11);
    border-radius: 5px;
    border: 1px solid transparent;
    padding: 7px 20px;
    color: rgb(127, 78, 173);
    font-size: 14px;
    width: auto;
    height: auto;
    margin: 0px 10px;
    display: flex
;
    align-items: center;
}
.svg-inline--fa {
    display: var(--fa-display, inline-block);
    height: 1em;
    overflow: visible;
    vertical-align: -.125em
-1.75px
;
}
#editorContainer ul {
  list-style-type: disc;
  padding-left: 1.5rem;
  margin-bottom: 1rem;
}

#editorContainer ol {
  list-style-type: decimal;
  padding-left: 1.5rem;
  margin-bottom: 1rem;
}
</style> 