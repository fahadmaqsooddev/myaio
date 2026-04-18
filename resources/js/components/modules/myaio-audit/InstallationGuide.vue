<template>
  <div class="min-h-screen">
    <div class="max-w-7xl mx-auto p-6">
      <!-- Project Header Component -->
      <div
        class="text-white p-4 rounded-lg flex items-center gap-8 md:flex-row flex-col md:items-center"
      >
        <!-- Right Section - Title and Description -->
        <div class="text-right">
          <div class="text-2xl font-semibold text-white mb-1 flex flex-start">
            {{ projectData.title }}
          </div>
          <div class="text-sm text-gray-300 leading-relaxed">
            {{ projectData.description }}
          </div>
        </div>
      </div>

      <!-- Two Column Layout -->
      <div
        class="grid grid-cols-1 lg:grid-cols-4 gap-6 overflow-hidden bg-white rounded-lg p-4"
        style="height: calc(100vh)"
      >
        <!-- Left Sidebar -->
        <div class="lg:col-span-1 h-full overflow-hidden">
          <div class="h-full overflow-y-auto">
            <div class="space-y-4">
              <!-- Success Status Banner -->
              <div class="rounded-lg shadow-md">
                <div
                  class="flex gap-3 items-start bg-green-50 border-none p-4 rounded-lg mb-4"
                >
                  <svg
                    class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5"
                    viewBox="0 0 512 512"
                  >
                    <path
                      fill="currentColor"
                      d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"
                    />
                  </svg>
                  <div class="flex-1">
                    <p class="text-green-600 font-semibold text-sm mb-2">
                      MY AIO SEO Pixel was Installed Correctly
                    </p>
                    <button
                      class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm flex items-center gap-2 transition-colors"
                    >
                      <span>Scan</span>
                      <svg class="w-4 h-4" viewBox="0 0 640 512">
                        <path
                          fill="currentColor"
                          d="M319.4 0c11.1-.3 21 7.1 23.8 17.9l79.3 303.9 27.1-57.7c9.2-19.6 29-32.2 50.7-32.2L616 232c13.3 0 24 10.7 24 24s-10.7 24-24 24l-115.7 0c-3.1 0-5.9 1.8-7.2 4.6L437.7 402.2c-4.3 9.1-13.9 14.6-23.9 13.7s-18.5-8.1-21-17.8L322.7 129.4 247.5 492.9c-2.2 10.9-11.6 18.8-22.7 19.1s-21-6.9-23.9-17.6L143.3 285.9c-1-3.5-4.1-5.9-7.7-5.9L24 280c-13.3 0-24-10.7-24-24s10.7-24 24-24l111.6 0c25.2 0 47.3 16.8 54 41.1l31 112.6L296.5 19.1C298.8 8.2 308.2 .3 319.4 0z"
                        />
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Installation Options -->
                <div class="space-y-4 border p-4 rounded-md">
                  <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs transition-colors"
                  >
                    Install to {{ currentPlatformName }}
                  </button>
                  <p class="text-gray-600 text-xs mb-3">
                    Send the installation code to your developer for setup.
                  </p>

                  <div class="bg-gray-500 text-center py-1 rounded-lg">
                    <a
                      :href="emailLink"
                      class="inline-flex items-center gap-2 text-white hover:text-blue-700 text-sm font-medium transition-colors"
                    >
                      <svg class="w-4 h-4" viewBox="0 0 512 512">
                        <path
                          fill="currentColor"
                          d="M64 112c-8.8 0-16 7.2-16 16l0 22.1L220.5 291.7c20.7 17 50.4 17 71.1 0L464 150.1l0-22.1c0-8.8-7.2-16-16-16L64 112zM48 212.2L48 384c0 8.8 7.2 16 16 16l384 0c8.8 0 16-7.2 16-16l0-171.8L322 328.8c-38.4 31.5-93.7 31.5-132 0L48 212.2zM0 128C0 92.7 28.7 64 64 64l384 0c35.3 0 64 28.7 64 64l0 256c0 35.3-28.7 64-64 64L64 448c-35.3 0-64-28.7-64-64L0 128z"
                        />
                      </svg>
                      Email my developer
                    </a>
                  </div>

                  <hr class="border-gray-200" />

                  <div>
                    <p class="text-gray-600 text-sm mb-1">Do you need help?</p>
                    <p class="text-gray-600 text-sm">
                      Contact our support team via
                      <button
                        class="text-blue-600 hover:text-blue-700 font-medium underline"
                      >
                        live chat
                      </button>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Main Content -->
        <div
          class="lg:col-span-3 h-full overflow-hidden border px-2 py-4 rounded-md"
        >
          <div
            class="bg-white rounded-lg shadow-sm h-full flex flex-col overflow-hidden"
          >
            <!-- Platform Navigation -->
            <nav class="border-b border-gray-200 p-2 flex-shrink-0">
              <div class="flex justify-between w-full gap-1">
                <button
                  v-for="platform in platforms"
                  :key="platform.id"
                  @click="activePlatform = platform.id"
                  :class="[
                    'flex-1 px-1 py-1 text-nowrap rounded-lg text-xs font-medium transition-colors text-center',
                    activePlatform === platform.id
                      ? 'bg-blue-600 text-white'
                      : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                  ]"
                >
                  {{ platform.name }}
                </button>
              </div>
            </nav>

            <!-- Scrollable Content Area -->
            <div class="flex-1 overflow-y-auto p-6">
              <div class="max-w-5xl">
                <!-- Platform Title and Description with Video -->
                <div class="flex justify-between gap-8 mb-8">
                  <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                      {{ currentPlatform.name }}
                    </h2>
                    <p class="text-gray-600 text-base">
                      {{ currentPlatform.description }}
                    </p>
                  </div>

                  <!-- Video Section (if available) -->
                  <div v-if="currentPlatform.video" class="flex-1">
                    <div
                      class="bg-gray-100 rounded-xl overflow-hidden shadow-sm"
                    >
                      <iframe
                        :src="currentPlatform.video.url"
                        class="w-full h-60 rounded-xl"
                        :title="currentPlatform.video.title"
                        frameborder="0"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                      ></iframe>
                    </div>
                  </div>
                </div>

                <!-- Installation Steps -->
                <div class="space-y-8">
                  <div
                    v-for="(step, index) in currentPlatform.steps"
                    :key="index"
                    class="border-b border-gray-100 pb-8 last:border-b-0"
                  >
                    <div class="flex justify-between gap-8 mb-6">
                      <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                          {{ step.title }}
                        </h3>
                        <p class="text-gray-600 text-base">
                          {{ step.description }}
                        </p>
                        <div v-if="step.bulletPoints" class="mb-6">
                          <div class="space-y-2">
                            <div
                              v-for="(point, pointIndex) in step.bulletPoints"
                              :key="pointIndex"
                              class="flex items-start gap-3"
                            >
                              <span
                                class="bg-blue-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0 mt-0.5"
                              >
                                {{ pointIndex + 1 }}
                              </span>
                              <p class="text-gray-700 text-sm">{{ point }}</p>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Step Content -->
                      <div class="flex-1">
                        <div class="bg-gray-50 rounded-lg p-6">
                          <!-- Mixed Content (Bullet Points + Images) -->
                          <div v-if="step.type === 'mixed'">
                            <!-- Bullet Points -->

                            <!-- Images -->
                            <div v-if="step.images">
                              <img
                                v-for="image in step.images"
                                :key="image"
                                :src="image"
                                :alt="step.title"
                                class="w-full rounded-lg shadow-sm mb-4 last:mb-0 border border-gray-200"
                              />
                            </div>
                          </div>

                          <!-- Code Block -->
                          <div
                            v-else-if="step.type === 'code'"
                            class="relative"
                          >
                            <div class="flex justify-between items-center mb-4">
                              <span class="text-sm font-medium text-gray-700"
                                >Installation Code</span
                              >
                              <button
                                @click="copyCode(step.content)"
                                class="flex items-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm font-medium transition-colors"
                              >
                                <svg class="w-4 h-4" viewBox="0 0 448 512">
                                  <path
                                    fill="currentColor"
                                    d="M208 0L332.1 0c12.7 0 24.9 5.1 33.9 14.1l67.9 67.9c9 9 14.1 21.2 14.1 33.9L448 336c0 26.5-21.5 48-48 48l-192 0c-26.5 0-48-21.5-48-48l0-288c0-26.5 21.5-48 48-48zM48 128l80 0 0 64-64 0 0 256 192 0 0-32 64 0 0 48c0 26.5-21.5 48-48 48L48 512c-26.5 0-48-21.5-48-48L0 176c0-26.5 21.5-48 48-48z"
                                  />
                                </svg>
                                Copy code
                              </button>
                            </div>
                            <div
                              class="bg-gray-900 rounded-lg p-4 max-h-60 overflow-auto"
                            >
                              <pre
                                class="text-green-400 text-sm font-mono whitespace-pre-wrap break-all"
                                >{{ step.content }}</pre
                              >
                            </div>
                          </div>

                          <!-- Image -->
                          <div v-else-if="step.type === 'image'">
                            <img
                              v-for="image in step.images"
                              :key="image"
                              :src="image"
                              :alt="step.title"
                              class="w-full rounded-lg shadow-sm mb-4 last:mb-0 border border-gray-200"
                            />
                          </div>

                          <!-- Text Content -->
                          <div
                            v-else-if="step.type === 'text'"
                            class="prose prose-sm max-w-none"
                          >
                            <p
                              v-for="paragraph in step.content"
                              :key="paragraph"
                              class="mb-3 last:mb-0 text-gray-700"
                            >
                              {{ paragraph }}
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Bottom Action Button -->
              <div class="border-t border-gray-200 py-2 flex justify-end">
                <button
                  class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-colors"
                >
                  Go to MY AIO SEO
                  <svg class="w-4 h-4" viewBox="0 0 256 512">
                    <path
                      fill="currentColor"
                      d="M246.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-128-128c-9.2-9.2-22.9-11.9-34.9-6.9s-19.8 16.6-19.8 29.6l0 256c0 12.9 7.8 24.6 19.8 29.6s25.7 2.2 34.9-6.9l128-128z"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import OverviewHeader from "./Overview1/OverviewHeader.vue";

export default {
  name: "CombinedInstallationGuide",
  data() {
    return {
      // Project Header Data
      isDropdownOpen: false,
      searchQuery: "",
      projectData: {
        title: "Installation Guide",
        description:
          "Track and analyze how search engines and LLM bots crawl your website to ensure efficient indexing and visibility.",
      },
      projects: [
        {
          domain: "allcitycloset.com",
          displayName: "Allcitycloset",
          favicon:
            "https://t3.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://allcitycloset.com&size=64",
        },
        {
          domain: "hydra-blade.com",
          displayName: "Hydra-blade",
          favicon:
            "https://t3.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://hydra-blade.com&size=64",
        },
      ],
      selectedProjectDomain: "allcitycloset.com",

      // Installation Guide Data
      activePlatform: "gtm",
      platforms: [
        { id: "gtm", name: "Google Tag Manager" },
        { id: "wordpress", name: "WordPress" },
        { id: "shopify", name: "Shopify" },
        { id: "webflow", name: "Webflow" },
        { id: "squarespace", name: "Squarespace" },
        { id: "clickfunnels", name: "ClickFunnels" },
        { id: "wix", name: "Wix" },
        { id: "ghl", name: "GHL" },
        { id: "custom", name: "Custom Installation" },
      ],
      installationData: {
        gtm: {
          name: "Google Tag Manager",
          description:
            "We have a video guide on how to install MY AIO SEO on Google Tag Manager. Watch below and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/cf0e531e520f436c8253b1c9c2e4c855?sid=02b348c6-8a6b-44bb-879e-640be90f2751",
            title: "Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1: Create A New Tag",
              description:
                "From the main menu, navigate to Tags and click New to start setting up a new tag.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-step-1.png",
              ],
            },
            {
              title: "Step 2: Name And Configure The Tag",
              description:
                "Give the tag a name, such as SearchAtlas Tracking. Then, click on Tag Configuration to add its settings.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-step-2.png",
              ],
            },
            {
              title: "Step 3: Select Custom HTML",
              description:
                "Under the tag options, scroll down to Custom and choose Custom HTML as the tag type.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-step-3.png",
              ],
            },
            {
              title: "Step 4: Insert The SearchAtlas Script",
              description:
                "Copy and paste the SearchAtlas script into the HTML field, ensuring that all necessary parameters, such as your unique app token, are correctly inserted.",
              type: "code",
              content:
                '<script>\nvar script = document.createElement("script");\nscript.setAttribute("nowprocket", "");\nscript.setAttribute("nitro-exclude", "");\nscript.src = "https://dashboard.myaio.com/scripts/dynamic_optimization.js";\nscript.dataset.uuid = "8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0";\nscript.id = "sa-dynamic-optimization-loader";\ndocument.head.appendChild(script);\n<\/script>',
            },
            {
              title: "Step 5: Set The Trigger",
              description:
                "Under Triggering, select All Pages so the script runs across your entire site. Then, click Save to apply the changes.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-step-5.png",
              ],
            },
            {
              title: "Step 6: Publish The Tag",
              description:
                "Give the tag a name, such as SearchAtlas Tracking. Then, click on Tag Configuration to add its settings.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-step-6-1.png",
                "https://dashboard.myaio.com/img/app-installation-step-6-2.png",
              ],
            },
          ],
        },
        wordpress: {
          name: "WordPress",
          description:
            "We have a video guide on how to install MY AIO SEO on WordPress. Watch and follow the steps below!",
          video: {
            url: "https://www.loom.com/embed/4369bc50fb3e4a6e8c6f17f307f5691e?sid=6361c106-6ad6-412f-8d66-720019d3249e",
            title: "WordPress Installation Guide",
          },
          steps: [
            {
              title: "Step 1: Install the Search Atlas Plugin",
              description:
                'From your WordPress dashboard, navigate to the Plugins section and search for "Search Atlas" within your WordPress plugin directory and click on Install Now.',
              type: "image",
              images: ["https://dashboard.myaio.com/img/wordpress-step1.png"],
            },
            {
              title: "Step 2: Copy Your API Key",
              description:
                "Copy your API KEY provided in this step, then go back to your WordPress dashboard",
              type: "code",
              content: "c609eac919aac8cbc9f9bdd70ef39d94",
            },
            {
              title: "Step 3: Add Your API Key",
              description: "Access the Search Atlas WP plugin settings",
              type: "mixed",
              bulletPoints: [
                "Click the SearchAtlas logo in the left-hand menu",
                'Navigate to "General Settings"',
                'Paste your Key into the "SearchAtlas API Key" Field',
                "Proceed to the next step",
              ],
              images: ["https://dashboard.myaio.com/img/wordpress-step3.png"],
            },
            {
              title: "Step 4: Copy Your UUID",
              description:
                "Copy your UUID provided in this step, then go back to your WordPress dashboard",
              type: "code",
              content: "8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0",
            },
            {
              title: "Step 5: Configure the Plugin",
              description: "Access the Search Atlas WP plugin settings:",
              type: "mixed",
              bulletPoints: [
                "Click the SearchAtlas logo in the left-hand menu",
                'Navigate to "General Settings"',
                'Check the "Enable MY AIO" checkbox',
                'Paste your UUID into the "MY AIO Pixel UUID" field',
                "Save your changes",
              ],
              images: ["https://dashboard.myaio.com/img/wordpress-step5.png"],
            },
          ],
        },
        shopify: {
          name: "Shopify",
          description:
            "We have a video guide on how to install MY AIO SEO on Shopify. Watch below and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/5481d00cd9fb4240a48ec4ea429b6c51",
            title: "WordPress Installation Guide",
          },

          steps: [
            {
              title: "Step 1: Access Theme Code",
              description:
                "Open your Shopify theme editor and navigate to the theme.liquid file. Locate the <head> section or the appropriate placement within the file, then paste the provided script",
              type: "image",
              images: [
                "https://searchatlas.com/wp-content/uploads/2024/04/image4.webp",
              ],
            },
            {
              title: "Step 2: Insert Script into theme.liquid",
              description:
                "Add the MY AIO SEO tracking code to your theme.liquid file.",
              type: "code",
              content:
                '<!-- Add this code before the closing head tag in theme.liquid -->\n<script>\nvar script = document.createElement("script");\nscript.src = "https://dashboard.myaio.com/scripts/dynamic_optimization.js";\nscript.dataset.uuid = "8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0";\ndocument.head.appendChild(script);\n<\/script>',
            },
          ],
        },
        webflow: {
          name: "Webflow",
          description:
            "We have a video guide on how to install MY AIO SEO on Webflow. Watch below and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/a3bdaa56936d4b44842a4bf1924ba429?sid=1d7c3761-5554-43bd-b414-067640940c3d",
            title: "Webflow Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1: Access Website Settings",
              description:
                "Navigate to your Webflow project's settings and go to the Custom Code",
              type: "image",
              images: [
                "https://searchatlas.com/wp-content/uploads/2024/04/image6.webp",
              ],
            },
            {
              title: "Step 2: Insert Code in Custom Head Section",
              description:
                "After selection of Custom Code section, paste the code into the Head Code area. Save your changes and publish your site.",
              type: "code",
              content:
                '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>',
            },
          ],
        },
        squarespace: {
          name: "Squarespace",
          description:
            "We have a video guide on how to install MY AIO SEO on Squarespace. Watch below and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/459ce062b9ea4318aea9c9f3aebfe9a0?sid=356d0ba9-691d-4f1e-8e36-120b9ef6b8b2",
            title: "Squarespace Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1: Access Advanced Settings",
              description:
                "Go to your Squarespace Dashboard, navigate to Settings, then select Advanced.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-square-space-step-1.png",
              ],
            },
            {
              title: "Step 2: Open Code Injection",
              description:
                "Click on Code Injection to access the header, footer, and lock screen code fields.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-square-space-step-2.png",
              ],
            },
            {
              title: "Step 3: Insert and Save",
              description:
                "Copy and paste your SearchAtlas script into the Header section and click Save to apply the changes.",
              type: "code",
              content:
                '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>',
            },
          ],
        },
        clickfunnels: {
          name: "ClickFunnels",
          description:
            "We have a video guide on how to install MY AIO SEO on ClickFunnels. Watch below and follow the steps!",
          video: {
            url: "https://searchatlas.com/wp-content/uploads/2024/11/ClickFunnels-OTTO-install.mp4",
            title: "ClickFunnels Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1: Navigate to Site Settings",
              description:
                "Go to your ClickFunnels dashboard and navigate to Site Settings to access customization options for your site.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-click-funnels-step-1.png",
              ],
            },
            {
              title: "Step 2: Add Script to Header Code",
              description:
                "Insert the script into the header section to ensure it loads properly across your site.",
              type: "code",
              content:
                '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>',
            },
            {
              title: "Step 3: Click on update",
              description:
                "Apply the changes by saving and updating your site to ensure the script is properly integrated.",
              type: "image",
              images: [
                "https://dashboard.myaio.com/img/app-installation-click-funnels-step-3.png",
              ],
            },
          ],
        },
        wix: {
          name: "Wix",
          description:
            "We have a video guide on how to install MY AIO SEO on Wix. Watch below and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/b991de7519fe4f1ba391cccfd1b39c5a?sid=35df7f29-57ae-443b-99b6-0b02056b1e93",
            title: "Wix Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1: Access Custom Code in Wix",
              description:
                "Go to your Wix Dashboard, navigate to Settings > Custom Code, and insert the SearchAtlas script in the appropriate section.",
              type: "image",
              images: [
                "http://searchatlas.com/wp-content/uploads/2024/09/step1.png",
                "http://searchatlas.com/wp-content/uploads/2024/09/step-1-1.png",
              ],
            },
            {
              title: "Step 2: Add Your SearchAtlas Pixel",
              description:
                "Copy and paste the pixel, insert it into the designated field, and click Apply!",
              type: "code",
              content:
                '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>',
            },
          ],
        },
        ghl: {
          name: "GHL",
          description:
            "We have a video guide on how to install MY AIO SEO on GHL Website. Watch video and follow the steps!",
          video: {
            url: "https://www.loom.com/embed/cd35c206bc6a4d90a125f4a3e1b7d618?sid=da38a7a8-dcbb-49f2-9ce3-13449052327a",
            title: "GHL Installation Guide Video",
          },
          steps: [
            {
              title: "Step 1",
              description:
                "Navigate to Your Website Settings Go to GHL Dashboard → Click on Sites → Select Website",
            },
            {
              title: "Step 2",
              description:
                "Access Tracking Code Settings Inside the Website settings, click on Settings",
            },
            {
              title: "Step 3",
              description:
                "Add the MY AIO SEO Pixel Scroll down to the Head Tracking Code field → Paste the MY AIO SEO Pixel script → Click Save",
            },
          ],
        },
        custom: {
          name: "Custom Installation Guide",
          description:
            "Follow these steps to manually install the MY AIO Pixel script on your website.",

          steps: [
            {
              title: "Step 1 : Copy Your Pixel Script.",
              description: "Copy your unique MY AIO Pixel script provided.",
              type: "code",
              content:
                '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>',
            },
            {
              title: "Step 2: Add Script to Your Website",
              description:
                "Paste the script you copied into the section of your website. This should be placed inside the  tag.",
            },
          ],
        },
      },
    };
  },
  computed: {
    selectedProject() {
      return (
        this.projects.find((p) => p.domain === this.selectedProjectDomain) ||
        this.projects[0]
      );
    },
    filteredProjects() {
      if (!this.searchQuery) {
        return this.projects;
      }
      return this.projects.filter((project) =>
        project.domain.toLowerCase().includes(this.searchQuery.toLowerCase())
      );
    },
    currentPlatform() {
      return (
        this.installationData[this.activePlatform] || this.installationData.gtm
      );
    },
    // Update the button text in the left sidebar:
    currentPlatformName() {
      const platform = this.platforms.find((p) => p.id === this.activePlatform);
      return platform ? platform.name : "Google Tag Manager";
    },
    emailLink() {
      const subject = "Install this Widget on my site";
      const body =
        'Installation guide: https://searchatlas.com/otto-pixel/\n\n<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="8241fe2f-bd96-4e8f-86d0-fe6e026eb8f0" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLm15YWlvLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjgyNDFmZTJmLWJkOTYtNGU4Zi04NmQwLWZlNmUwMjZlYjhmMCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="><\/script>';

      return `mailto:?subject=${encodeURIComponent(
        subject
      )}&body=${encodeURIComponent(body)}`;
    },
  },
  methods: {
    // Project Header Methods
    toggleDropdown() {
      this.isDropdownOpen = !this.isDropdownOpen;
      if (this.isDropdownOpen) {
        this.searchQuery = "";
      }
    },
    selectProject(project) {
      this.selectedProjectDomain = project.domain;
      this.isDropdownOpen = false;
      this.searchQuery = "";
      this.onProjectChange(project);
    },
    onProjectChange(project) {
      console.log("Project changed to:", project.domain);
      this.updateProjectSpecificData(project);
    },
    updateProjectSpecificData(project) {
      // You can customize installation data per project here
    },

    // Installation Guide Methods
    async copyCode(code) {
      try {
        await navigator.clipboard.writeText(code);
        console.log("Code copied to clipboard");
      } catch (err) {
        console.error("Failed to copy code:", err);
      }
    },

    // API Integration Methods
    async fetchProjectData(domain) {
      try {
        console.log("Fetching data for domain:", domain);
      } catch (error) {
        console.error("Error fetching project data:", error);
      }
    },
    async loadProjects() {
      try {
        console.log("Loading projects from API...");
      } catch (error) {
        console.error("Error loading projects:", error);
      }
    },
    updateProjectData(newData) {
      this.projectData = { ...this.projectData, ...newData };
    },
  },
  mounted() {
    // Close dropdown when clicking outside
    document.addEventListener("click", (e) => {
      if (!this.$el.contains(e.target)) {
        this.isDropdownOpen = false;
      }
    });
  },
  beforeUnmount() {
    // Clean up event listener
    document.removeEventListener("click", this.handleClickOutside);
  },
};
</script>
