<template>
<div class="grid sm:grid-cols-1 lg:grid-cols-2 gap-8 items-start">
    <!-- Left Column - Charts & Metrics -->
    <div class="bg-gray-400/10 rounded-lg p-4 flex flex-col gap-6">
      <!-- Chart Section -->
      <div class="flex items-start gap-6">

        <CircularProgress
          :score="optimizationScorePercentage"
          score-color="#2A8745"
          background-color="#4E5156"
          :stroke-width="12"
          :size="150"
          class="relative"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 12 10"
            fill="currentColor"
            class="absolute z-50 top-0 w-3 h-3"
          >
            <g opacity="0.6" clip-path="url(#clip0_475_8150)">
              <path
                d="M7.50146 3.125C7.15576 3.125 6.87646 2.8457 6.87646 2.5C6.87646 2.1543 7.15576 1.875 7.50146 1.875H10.6265C10.9722 1.875 11.2515 2.1543 11.2515 2.5V5.625C11.2515 5.9707 10.9722 6.25 10.6265 6.25C10.2808 6.25 10.0015 5.9707 10.0015 5.625V4.00977L6.69287 7.31641C6.44873 7.56055 6.05225 7.56055 5.80811 7.31641L3.75146 5.25977L1.06787 7.94141C0.82373 8.18555 0.427246 8.18555 0.183105 7.94141C-0.0610352 7.69727 -0.0610352 7.30078 0.183105 7.05664L3.30811 3.93164C3.55225 3.6875 3.94873 3.6875 4.19287 3.93164L6.25146 5.99023L9.1167 3.125H7.50146Z"
                fill="#121212"
              />
            </g>
            <defs>
              <clipPath id="clip0_475_8150">
                <rect width="11.25" height="10" fill="white" />
              </clipPath>
            </defs>
          </svg>
          <CircularProgress
            :score="flawlessPagesPercentage"
            score-color="#39B36A"
            background-color="#4E5156"
            :stroke-width="12"
            :size="110"
            class="relative"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="8"
              height="10"
              viewBox="0 0 8 10"
              fill="currentColor"
              class="absolute top-0.5 z-50 w-2 h-2"
            >
              <path
                d="M1.25 10H6.25C6.93945 10 7.5 9.43945 7.5 8.75V2.70508C7.5 2.37305 7.36914 2.05469 7.13477 1.82031L5.67773 0.365234C5.44336 0.130859 5.12695 0 4.79492 0H1.25C0.560547 0 0 0.560547 0 1.25V8.75C0 9.43945 0.560547 10 1.25 10Z"
                fill="#121212"
              />
            </svg>
            <CircularProgress
              :score="issuesFixedPercentage"
              score-color="#55DD91"
              background-color="#4E5156"
              :stroke-width="12"
              :size="70"
              class="relative"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 10 10"
                fill="none"
                class="absolute top-0.5 z-50 w-2 h-2"
              >
                <path
                  d="M5 0C6.03516 0 6.875 0.839844 6.875 1.875V1.94531C6.875 2.25195 6.62695 2.5 6.32031 2.5H3.67969C3.37305 2.5 3.125 2.25195 3.125 1.94531V1.875C3.125 0.839844 3.96484 0 5 0ZM0.808594 2.05859C1.05273 1.81445 1.44922 1.81445 1.69336 2.05859L2.94336 3.30859C2.95703 3.32227 2.96875 3.33594 2.98047 3.34961C3.25781 3.20703 3.57422 3.12695 3.9082 3.12695H6.09375C6.42773 3.12695 6.74219 3.20703 7.02148 3.34961C7.0332 3.33594 7.04492 3.32227 7.05859 3.30859L8.30859 2.05859C8.55273 1.81445 8.94922 1.81445 9.19336 2.05859C9.4375 2.30273 9.4375 2.69922 9.19336 2.94336L7.94336 4.19336C7.92969 4.20703 7.91602 4.21875 7.90234 4.23047C8.02344 4.46484 8.09961 4.72461 8.11914 5.00195H9.375C9.7207 5.00195 10 5.28125 10 5.62695C10 5.97266 9.7207 6.25195 9.375 6.25195H8.125C8.125 6.73242 8.01758 7.18555 7.82422 7.5918C7.86719 7.61719 7.90625 7.64844 7.94141 7.68555L9.19141 8.93555C9.43555 9.17969 9.43555 9.57617 9.19141 9.82031C8.94727 10.0645 8.55078 10.0645 8.30664 9.82031L7.07422 8.58789C6.5957 9.01367 5.98438 9.29492 5.31055 9.36133V4.6875C5.31055 4.51562 5.16992 4.375 4.99805 4.375C4.82617 4.375 4.68555 4.51562 4.68555 4.6875V9.35938C4.01172 9.29297 3.40039 9.01172 2.92188 8.58594L1.69141 9.81641C1.44727 10.0605 1.05078 10.0605 0.806641 9.81641C0.5625 9.57227 0.5625 9.17578 0.806641 8.93164L2.05664 7.68164C2.09375 7.64453 2.13281 7.61523 2.17383 7.58789C1.98242 7.18359 1.875 6.73047 1.875 6.25H0.625C0.279297 6.25 0 5.9707 0 5.625C0 5.2793 0.279297 5 0.625 5H1.88086C1.90234 4.72461 1.97852 4.46289 2.09766 4.22852C2.08398 4.2168 2.07031 4.20508 2.05664 4.19141L0.806641 2.94141C0.5625 2.69727 0.5625 2.30078 0.806641 2.05664L0.808594 2.05859Z"
                  fill="#121212"
                />
              </svg>
              <img
                src="https://dashboard.myaio.com/icons/white-check-mark.svg"
                class="absolute w-6 h-6"
              />
            </CircularProgress>
          </CircularProgress>
        </CircularProgress>

        <!-- Scores Wrapper -->
        <div class="flex-1 space-y-2">
          <!-- Optimization Score -->
          <div class="flex items-start gap-3">
            <svg
              class="w-5 h-5 text-green-600"
              viewBox="0 0 576 512"
              fill="currentColor"
            >
              <path
                d="M384 160c-17.7 0-32-14.3-32-32s14.3-32 32-32l160 0c17.7 0 32 14.3 32 32l0 160c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-82.7L342.6 374.6c-12.5 12.5-32.8 12.5-45.3 0L192 269.3 54.6 406.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l160-160c12.5-12.5 32.8-12.5 45.3 0L320 306.7 466.7 160 384 160z"
              />
            </svg>
            <div>
              <p class="text-sm text-white font-semibold mb-1">
                Optimization Score
              </p>
              <div class="flex items-baseline gap-1">
                <span class="text-xl font-bold text-white">{{
                  dashboardData.metrics.optimizationScore.value
                }}</span>
                <span class="text-sm text-gray-500"
                  >/ {{ dashboardData.metrics.optimizationScore.total }}</span
                >
              </div>
            </div>
          </div>

          <!-- Flawless Pages -->
          <div class="flex items-start gap-3">
            <svg
              class="w-5 h-5 text-green-500"
              viewBox="0 0 384 512"
              fill="currentColor"
            >
              <path
                d="M64 512H320c35.3 0 64-28.7 64-64V138.5c0-17-6.7-33.3-18.7-45.3L290.7 18.7C278.7 6.7 262.5 0 245.5 0H64C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64z"
              />
            </svg>
            <div>
              <p class="text-sm text-white font-semibold mb-1">
                Flawless pages
              </p>
              <div class="flex items-baseline gap-1">
                <span class="text-xl font-bold text-white">{{
                  dashboardData.metrics.flawlessPages.value
                }}</span>
                <span class="text-sm text-gray-500"
                  >/ {{ dashboardData.metrics.flawlessPages.total }}</span
                >
              </div>
            </div>
          </div>

          <!-- Issues Fixed -->
          <div class="flex items-start gap-3">
            <svg
              class="w-5 h-5 text-green-400"
              viewBox="0 0 512 512"
              fill="currentColor"
            >
              <path
                d="M256 0c53 0 96 43 96 96l0 3.6c0 15.7-12.7 28.4-28.4 28.4l-135.1 0c-15.7 0-28.4-12.7-28.4-28.4l0-3.6c0-53 43-96 96-96zM41.4 105.4c12.5-12.5 32.8-12.5 45.3 0l64 64c.7 .7 1.3 1.4 1.9 2.1c14.2-7.3 30.4-11.4 47.5-11.4l112 0c17.1 0 33.2 4.1 47.5 11.4c.6-.7 1.2-1.4 1.9-2.1l64-64c12.5-12.5 32.8-12.5 45.3 0s12.5 32.8 0 45.3l-64 64c-.7 .7-1.4 1.3-2.1 1.9c6.2 12 10.1 25.3 11.1 39.5l64.3 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c0 24.6-5.5 47.8-15.4 68.6c2.2 1.3 4.2 2.9 6 4.8l64 64c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0l-63.1-63.1c-24.5 21.8-55.8 36.2-90.3 39.6L272 240c0-8.8-7.2-16-16-16s-16 7.2-16 16l0 239.2c-34.5-3.4-65.8-17.8-90.3-39.6L86.6 502.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l64-64c1.9-1.9 3.9-3.4 6-4.8C101.5 367.8 96 344.6 96 320l-64 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l64.3 0c1.1-14.1 5-27.5 11.1-39.5c-.7-.6-1.4-1.2-2.1-1.9l-64-64c-12.5-12.5-12.5-32.8 0-45.3z"
              />
            </svg>
            <div>
              <p class="text-sm text-white font-semibold mb-1">Issues fixed</p>
              <div class="flex items-baseline gap-1">
                <span class="text-xl font-bold text-white">{{
                  dashboardData.metrics.issuesFixed.value
                }}</span>
                <span class="text-sm text-gray-500"
                  >/ {{ dashboardData.metrics.issuesFixed.total }}</span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-col gap-3">
        <!-- SEO Engagement Section -->
        <div class="bg-green-500/15 p-3 rounded-md flex flex-col gap-3">
          <div class="flex items-center gap-3">
            <svg
              class="w-5 h-5 text-green-500"
              viewBox="0 0 512 512"
              fill="currentColor"
            >
              <g class="fa-duotone-group">
                <path
                  class="opacity-40"
                  fill="currentColor"
                  d="M512 256A256 256 0 1 1 0 256a256 256 0 1 1 512 0zM64 256a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm48-112a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm80 208c0 35.3 28.7 64 64 64c17.7 0 33.7-7.2 45.3-18.7c5.8-5.8 10.5-12.7 13.7-20.3c1.6-3.8 2.9-7.8 3.7-12c.4-2.1 .8-4.2 1-6.4c.1-1.1 .2-2.2 .2-3.2c.1-1.1 .1-2.2 .1-3.3c0-.9 0-1.8-.1-2.7s-.1-1.8-.2-2.7c-.2-1.8-.4-3.6-.7-5.4c39.2-24.3 78.4-48.5 117.5-72.8c3.7-2.3 6.5-5.4 8.4-8.9c1-1.8 1.7-3.6 2.2-5.6c.2-1 .4-2 .6-2.9c.1-.5 .1-1 .1-1.5c0-.3 0-.5 0-1.5l-.1-1.7c0 0-.1-.8-.2-1.6c-.1-1.1-.4-2.1-.7-3.2c-.6-2.1-1.5-4.2-2.7-6.2c-7-11.3-21.8-14.8-33-7.8c-39.2 24.3-78.4 48.5-117.5 72.8C283.2 292.6 270.1 288 256 288c-35.3 0-64 28.7-64 64zM224 96a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm112 48a32 32 0 1 0 64 0 32 32 0 1 0 -64 0z"
                />
                <path
                  fill="currentColor"
                  d="M411.4 227.6c11.3-7 26.1-3.5 33 7.8s3.5 26.1-7.8 33L319.1 341.2c.6 3.5 .9 7.1 .9 10.8c0 35.3-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64c14.1 0 27.2 4.6 37.8 12.4l117.5-72.8z"
                />
              </g>
            </svg>
            <div class="flex flex-col flex-1 gap-1">
              <h3 class="font-semibold text-white p-0 m-0">
                MY AIO SEO is Engaged
              </h3>
              <p class="text-sm text-white p-0 m-0">
                All deployed changes are optimizing your website to boost
                rankings and improve site visibility.
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <!-- Toggle Switch -->
            <button
              class="flex items-center gap-2 px-3 py-2 rounded-lg transition-colors"
              :class="
                dashboardData.seoEngagement.isEngaged
                  ? 'bg-green-100 text-green-700'
                  : 'bg-gray-100 text-gray-700'
              "
            >
              <ToogleSwitch
                :check-color="'bg-green-500'"
                :un-check-color="'bg-gray-300'"
                :size="20"
                v-model="dashboardData.seoEngagement.isEngaged"
              />
              {{
                dashboardData.seoEngagement.isEngaged ? "Engaged" : "Disengaged"
              }}
            </button>

            <!-- Scan Button -->
            <button
              class="flex items-center gap-2 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
              @click="handleScan"
            >
              Scan
              <svg class="w-4 h-4" viewBox="0 0 640 512" fill="currentColor">
                <path
                  d="M319.4 0c11.1-.3 21 7.1 23.8 17.9l79.3 303.9 27.1-57.7c9.2-19.6 29-32.2 50.7-32.2L616 232c13.3 0 24 10.7 24 24s-10.7 24-24 24l-115.7 0c-3.1 0-5.9 1.8-7.2 4.6L437.7 402.2c-4.3 9.1-13.9 14.6-23.9 13.7s-18.5-8.1-21-17.8L322.7 129.4 247.5 492.9c-2.2 10.9-11.6 18.8-22.7 19.1s-21-6.9-23.9-17.6L143.3 285.9c-1-3.5-4.1-5.9-7.7-5.9L24 280c-13.3 0-24-10.7-24-24s10.7-24 24-24l111.6 0c25.2 0 47.3 16.8 54 41.1l31 112.6L296.5 19.1C298.8 8.2 308.2 .3 319.4 0z"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column - Integration Cards -->
    <div
      class="p-4 bg-gray-400/10 rounded-md grid md:grid-cols-2 lg:grid-cols-3 gap-3 [&>*]:bg-[rgba(163,164,164,0.1)]"
    >
      <!-- Integration Grid -->
      <!-- Google Business -->
      <IntegrationCard
        @edit="handleEditIntegration('googleBusiness')"
        :style="'hover:bg-[rgba(163,164,164,0.2)]'"
      >
        <img
          src="https://dashboard.myaio.com/img/gmbIcon.svg"
          alt="google-business"
          width="30"
          height="26"
          class="object-contain"
        />
        <div class="font-medium text-white text-semibold">Google Business</div>
        <div class="text-xs text-white truncate">
          {{ integrations.googleBusiness.name }}
        </div>
        <button
          class="text-blue-600 hover:text-blue-800 underline text-xs"
          @click="showGBPModal = true"
          v-if="!integrations.gsc.connected"
        >
          Connect GBP
        </button>
      </IntegrationCard>
      <!-- Google Search Console -->
      <IntegrationCard @edit="" :style="'hover:bg-[rgba(163,164,164,0.2)]'">
        <img
          src="https://dashboard.myaio.com/img/gscicon.svg"
          alt="google-search-console"
          width="30"
          height="26"
          class="object-contain"
        />
        <div class="font-medium text-white text-sm">
          Google Search Console Property
        </div>
        <button
          class="text-blue-600 hover:text-blue-800 underline text-xs"
          @click="showGSCModal = true"
          v-if="!integrations.gsc.connected"
        >
          Connect GSC
        </button>
        <span v-else class="text-green-600 text-xs">Connected</span>
      </IntegrationCard>

      <!-- Time Saved & Quota Cards + Knowledge Graph -->
      <!-- Left Column: Time Saved & Quota (stacked) -->
      <div class="space-y-3">
        <!-- Time Saved -->
        <IntegrationCard
          :style="'bg-blue-500/15 hover:bg-blue-500/20'"
          @click="handleViewTimeSaved"
        >
          <div class="flex items-center gap-3">
            <svg
              class="w-6 h-6 text-blue-500"
              viewBox="0 0 512 512"
              fill="currentColor"
            >
              <path
                d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM280 120l0 91.2L338.7 172c11-7.4 25.9-4.4 33.3 6.7s4.4 25.9-6.7 33.3l-96 64c-7.4 4.9-16.8 5.4-24.6 1.2S232 264.9 232 256l0-136c0-13.3 10.7-24 24-24s24 10.7 24 24z"
              />
            </svg>
            <div>
              <div class="font-medium text-white text-sm">
                {{ dashboardData.timeSaved.value }}
              </div>
              <div class="text-xs pt-1 text-white">Saved with MY AIO</div>
            </div>
          </div>
        </IntegrationCard>
        <!-- Quota -->
        <IntegrationCard
          :style="'bg-green-500/15 hover:bg-green-500/20'"
          @click="handleViewQuota"
        >
          <div class="flex items-center gap-3">
            <svg
              class="w-5 h-5 text-green-500"
              viewBox="0 0 512 512"
              fill="currentColor"
            >
              <path
                d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm177.6 62.1C192.8 334.5 218.8 352 256 352s63.2-17.5 78.4-33.9c9-9.7 24.2-10.4 33.9-1.4s10.4 24.2 1.4 33.9c-22 23.8-60 49.4-113.6 49.4s-91.7-25.5-113.6-49.4c-9-9.7-8.4-24.9 1.4-33.9s24.9-8.4 33.9 1.4zM144.4 208a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm192-32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"
              />
            </svg>
            <div>
              <div class="font-medium text-white text-sm">
                Quota: {{ dashboardData.quota.status }}
              </div>
              <div class="text-xs text-white">Click to View</div>
            </div>
          </div>
        </IntegrationCard>
      </div>

      <!-- : Knowledge Graph  -->
      <IntegrationCard
        @edit="handleEditIntegration('knowledgeGraph')"
        @click="showCreateModal = true"
        :style="'hover:bg-[rgba(163,164,164,0.2)]'"
      >
        <svg
          class="w-8 h-8 text-gray-300"
          viewBox="0 0 576 512"
          fill="currentColor"
        >
          <path
            d="M156 32C100.6 32 48.8 46.6 27.1 53.6C10.3 59 0 74.5 0 91.1L0 403.5c0 26.1 24 44.2 48 40.2c19.8-3.3 54.8-7.7 100-7.7c54 0 97.5 25.5 112.5 35.6c7.5 5 16.8 8.4 27 8.4c11.5 0 21.6-4.2 29.3-9.9C330.2 460.3 369.1 436 428 436c47.7 0 80.5 4 99 7.2c23.9 4.1 49-13.8 49-40.6l0-311.5c0-16.5-10.3-32.1-27.1-37.5C527.2 46.6 475.4 32 420 32c-36.8 0-71.8 6.4-97.4 12.7c-12.8 3.2-23.5 6.3-30.9 8.7c-1.3 .4-2.6 .8-3.7 1.2c-1.1-.4-2.4-.8-3.7-1.2c-7.5-2.4-18.1-5.5-30.9-8.7C227.8 38.4 192.8 32 156 32zM264 97.3l0 320.6C238 404.2 196.8 388 148 388c-42.9 0-77.4 3.7-100 7.1L48 97.3C70.3 90.6 112.4 80 156 80c31.6 0 62.6 5.6 85.9 11.3c8.6 2.1 16.1 4.2 22.1 6zm48 319.2l0-319.2c6-1.8 13.5-3.9 22.1-6C357.4 85.6 388.4 80 420 80c43.6 0 85.7 10.6 108 17.3l0 297.4c-21.7-3.3-54.9-6.7-100-6.7c-51.4 0-90.8 15-116 28.6z"
          />
        </svg>
        <div class="font-semibold text-white text-md">Knowledge Graph</div>
        <div class="text-xs text-gray-400">
          {{ integrations.knowledgeGraph.completion }}% Complete
        </div>
      </IntegrationCard>

      <!-- MY AIO Autopilot & Detailed Domain Report -->
      <!-- MY AIO Autopilot -->
      <IntegrationCard
        @edit="handleEditIntegration('autopilot')"
        @click="showAutoPilotSettingsModal = true"
        :style="'hover:bg-[rgba(163,164,164,0.2)]'"
      >
        <svg
          class="w-8 h-8 text-gray-300"
          viewBox="0 0 512 512"
          fill="currentColor"
        >
          <path
            d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8 9.4-69.4-12.3-77.2-44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 1 1 0 192z"
          />
        </svg>
        <div class="font-medium text-white text-sm">
          MY AIO Autopilot / Settings
        </div>
        <div class="text-xs text-gray-500">
          Next analysis in {{ integrations.autopilot.nextAnalysis }}
        </div>
      </IntegrationCard>

      <!-- Detailed Domain Report -->
      <IntegrationCard :style="'hover:bg-[rgba(163,164,164,0.2)]'">
        <svg
          class="w-8 h-8 text-yellow-500"
          viewBox="0 0 448 512"
          fill="currentColor"
        >
          <path
            d="M384 48c8.8 0 16 7.2 16 16l0 384c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16L48 64c0-8.8 7.2-16 16-16l320 0zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-384c0-35.3-28.7-64-64-64L64 0zM80 112l0 32c0 8.8 7.2 16 16 16l32 0c8.8 0 16-7.2 16-16l0-32c0-8.8-7.2-16-16-16L96 96c-8.8 0-16 7.2-16 16zM96 352c-8.8 0-16 7.2-16 16l0 32c0 8.8 7.2 16 16 16l32 0c8.8 0 16-7.2 16-16l0-32c0-8.8-7.2-16-16-16l-32 0zm80-224c0 13.3 10.7 24 24 24l144 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-144 0c-13.3 0-24 10.7-24 24zm32 128c0 13.3 10.7 24 24 24l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-112 0c-13.3 0-24 10.7-24 24zM176 384c0 13.3 10.7 24 24 24l144 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-144 0c-13.3 0-24 10.7-24 24zm-4.7-140.7c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L112 257.4 99.3 244.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l24 24c6.2 6.2 16.4 6.2 22.6 0l48-48z"
          />
        </svg>
        <div class="font-medium text-white text-sm">Detailed Domain Report</div>
        <a
          :href="dashboardData.report.url"
          target="_blank"
          rel="noreferrer"
          class="text-blue-600 hover:text-blue-800 underline text-xs"
          @click="handleViewReport"
        >
          Click to View
        </a>
      </IntegrationCard>
    </div>
  </div>

  <CreateKnowledgeGraphModal v-model="showCreateModal" />
  <AutoPilotSettingsModal v-model="showAutoPilotSettingsModal" />
  <ConnectGoogleBusinessModal v-model="showGBPModal" />
  <GoogleSearchConsoleModal v-model="showGSCModal" />
</template>

<script setup>
import axios from "axios";
import {
  ref,
  reactive,
  onMounted,
  watch,
  defineComponent,
  computed,
} from "vue";
import CreateKnowledgeGraphModal from "@/components/common/CreateKnowledgeGraphModal.vue";
import AutoPilotSettingsModal from "@/components/common/AutoPilotSettingsModal.vue";
import ConnectGoogleBusinessModal from "@/components/common/ConnectGoogleBusinessModal.vue";
import GoogleSearchConsoleModal from "@/components/common/CreateGoogleSearchConsole.vue";
import ToogleSwitch from "../../../common/toogleSwitch.vue";
import CircularProgress from "../../../svg/CircularProgress.vue";
import { getCurrentInstance } from "vue";
import apiService from "../../../../services/apiService";
import { handleResponse } from "../../../../services/responseHandler";
import { useAnalyticsStore } from "../../../../store/analytics";

const IntegrationCard = defineComponent({
  name: "IntegrationCard",
  emits: ["edit"],
  props: {
    style: String,
  },
  setup(props, { emit }) {
    const instance = getCurrentInstance();
    const hasEditListener = computed(() => !!instance?.vnode.props?.onEdit);
    return { props, emit, hasEditListener };
  },
  template: `
    <div :class="['flex flex-col rounded-lg p-4 items-start gap-2 relative group',props.style]">
      <slot></slot>
      <button v-if="hasEditListener" class="text-gray-600 hover:text-white absolute top-5 right-5 hidden group-hover:flex"
        @click.stop="$emit('edit')"
      >
        <svg class="w-3.5 h-3.5" viewBox="0 0 512 512" fill="currentColor">
          <path d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z"/>
        </svg>
      </button>
    </div>
  `,
});
// Props for data - easily replaceable with API calls
const props = defineProps({
  websiteData: {
    type: Object,
    default: () => ({}),
  },
});

//state
const showCreateModal = ref(false);
const showAutoPilotSettingsModal = ref(false);
const showGBPModal = ref(false);
const showGSCModal = ref(false);
const analyticsStore = useAnalyticsStore();

// Reactive data structure - easily replaceable with API responses
const dashboardData = reactive({
  score: { value: 0, total: 0 },
  metrics: {
    optimizationScore: { value: 0, total: 0 },
    flawlessPages: { value: 0, total: 0 },
    issuesFixed: { value: 0, total: 0 },
  },
  seoEngagement: { isEngaged: false },
  tasks: { completed: 0, total: 0 },
  timeSaved: { value: "" },
  quota: { status: "" },
  report: { url: "" },
});

const integrations = reactive({
  googleBusiness: {
    name: "Demo Business Name",
  },
  gsc: {
    connected: false, // or true to test "Connected" badge
  },
  knowledgeGraph: {
    completion: 65,
  },
  autopilot: {
    nextAnalysis: "in 5 days",
  },
});

const user = JSON.parse(localStorage.getItem("user") || "{}");
const projectId = user?.project_id;

const optimizationScorePercentage = computed(
  () =>
    (dashboardData.metrics.optimizationScore.value /
      dashboardData.metrics.optimizationScore.total) *
    100
);
const flawlessPagesPercentage = computed(
  () =>
    (dashboardData.metrics.flawlessPages.value /
      dashboardData.metrics.flawlessPages.total) *
    100
);
const issuesFixedPercentage = computed(
  () =>
    (dashboardData.metrics.issuesFixed.value /
      dashboardData.metrics.issuesFixed.total) *
    100
);

// Define emits for parent component communication
const emit = defineEmits([
  "recrawl",
  "toggle-seo-engagement",
  "scan",
  "deploy-all",
  "view-tasks",
  "edit-integration",
  "connect-gsc",
  "view-time-saved",
  "view-quota",
  "view-report",
]);

// Event handlers - easily replaceable with API calls
const handleRecrawl = () => {
  emit("recrawl");
};

watch(
  () => dashboardData.seoEngagement.isEngaged,
  (val) => {
    emit("toggle-seo-engagement", val);
  }
);
const handleScan = () => {
  emit("scan");
};

const handleDeployAll = () => {
  emit("deploy-all");
};

const handleViewTasks = () => {
  emit("view-tasks");
};

const handleEditIntegration = (type) => {
  emit("edit-integration", type);
};

const handleConnectGSC = () => {
  emit("connect-gsc");
};

const handleViewTimeSaved = () => {
  emit("view-time-saved");
};

const handleViewQuota = () => {
  emit("view-quota");
};

const handleViewReport = () => {
  emit("view-report");
};

// For API integration later, you can replace the reactive data with:

const loadDashboardData = async () => {
  try {
    const res = await handleResponse(apiService.fetchOverviewData(projectId));

    if (
      res.success &&
      Array.isArray(res.data?.data) &&
      res.data.data.length > 0
    ) {
      const rawData = res.data.data[0];

      dashboardData.metrics.optimizationScore.value = rawData.total_pages_found;
      dashboardData.metrics.optimizationScore.total = rawData.total_pages_found;

      dashboardData.metrics.flawlessPages.value = rawData.healthy_pages;
      dashboardData.metrics.flawlessPages.total = rawData.total_pages_found;

      dashboardData.metrics.issuesFixed.value = rawData.issues_fixed;
      dashboardData.metrics.issuesFixed.total = rawData.crawler_issues_total;


    }
  } catch (error) {
    console.error("Error loading dashboard data:", error);
  }
};
watch(
  () => analyticsStore.stats,
  (newStats) => {
    const [opt, flawless, issues] = newStats;
    dashboardData.metrics.optimizationScore = { ...opt };
    dashboardData.metrics.flawlessPages = { ...flawless };
    dashboardData.metrics.issuesFixed = { ...issues };
  },
  { deep: true, immediate: true }
);

onMounted(() => {
  loadDashboardData();
});
</script>

<style scoped>
/* Custom styles for exact matching */
.fa-duotone-group .opacity-40 {
  opacity: 0.4;
}

/* Select none for SVG */
.select-none {
  user-select: none;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
  .grid-cols-2 {
    grid-template-columns: 1fr;
  }
}
</style>
