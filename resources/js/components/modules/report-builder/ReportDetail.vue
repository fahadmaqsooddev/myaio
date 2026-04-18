<template>
    <div class="min-h-screen">
      <!-- Header -->
      <div class="w-full px-0 sm:px-0 pt-6 pb-8 ">
        <div class="max-w-6xl mx-auto">
          <button @click="goToProjectsList" class="flex items-center text-gray-300 hover:text-white text-base font-medium mb-4">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="arrow-left" class="w-5 h-5 mr-2" viewBox="0 0 448 512"><path fill="currentColor" d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"></path></svg>
                Back to Reports List
              </button>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-6">
            
              <div class="flex items-center gap-4 ml-4">
                <img :src="getFavicon(report.domain)" class="w-10 h-10 rounded bg-white border border-gray-300" />
                <div>
                  <h2 class="text-2xl font-bold text-white leading-tight">{{ report.domain }}</h2>
                  <div class="flex items-center gap-2 text-gray-300 text-base mt-1">
                    <span>{{ report.location }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="inline-block mx-1"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    <span class="ml-1">·</span>
                    <span class="ml-1">{{ report.dateRange }}</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <button class="flex items-center gap-2 bg-[#23272f] hover:bg-[#23272f]/80 text-white px-4 py-2 rounded transition text-sm font-medium">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="rotate" class="w-4 h-4" viewBox="0 0 512 512"><path fill="currentColor" d="M94 187.1C120.8 124.1 183.3 80 256 80c39.7 0 77.8 15.8 105.9 43.9l4.1 4.1-35.7 35.7c-6.6 6.6-10.3 15.6-10.3 25c0 19.5 15.8 35.3 35.3 35.3L472 224c13.3 0 24-10.7 24-24l0-116.7C496 63.8 480.2 48 460.7 48c-9.4 0-18.3 3.7-25 10.3L400 94.1l-4.1-4.1C358.8 52.8 308.5 32 256 32C163.4 32 83.9 88.2 49.8 168.3c-5.2 12.2 .5 26.3 12.7 31.5s26.3-.5 31.5-12.7zm368 157c5.2-12.2-.4-26.3-12.6-31.5s-26.3 .4-31.5 12.6C391 388.1 328.6 432 256 432c-39.7 0-77.8-15.8-105.9-43.9l-4.1-4.1 35.7-35.7c6.6-6.6 10.3-15.6 10.3-25c0-19.5-15.8-35.3-35.3-35.3L40 288c-13.3 0-24 10.7-24 24l0 116.7C16 448.2 31.8 464 51.3 464c9.4 0 18.3-3.7 25-10.3L112 417.9l4.1 4.1C153.2 459.2 203.5 480 256 480c92.5 0 171.8-56 206-135.9zM448 176l-62.1 0L448 113.9l0 62.1zM64 336l62.1 0L64 398.1 64 336z"></path></svg>
                Generate AI Summary
              </button>
              <button class="flex items-center gap-2 bg-[#23272f] hover:bg-[#23272f]/80 text-white px-4 py-2 rounded transition text-sm font-medium">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="gear" class="w-4 h-4" viewBox="0 0 512 512"><path fill="currentColor" d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8 9.4-69.4-12.3-77.2-44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 1 1 0 192z"></path></svg>
                Configure Report
              </button>
              <button class="flex items-center gap-2 bg-[#23272f] hover:bg-[#23272f]/80 text-white px-4 py-2 rounded transition text-sm font-medium">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="download" class="w-4 h-4" viewBox="0 0 512 512"><path fill="currentColor" d="M280 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 270.1-95-95c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9L239 369c9.4 9.4 24.6 9.4 33.9 0L409 233c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-95 95L280 24zM128.8 304L64 304c-35.3 0-64 28.7-64 64l0 80c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-80c0-35.3-28.7-64-64-64l-64.8 0-48 48L448 352c8.8 0 16 7.2 16 16l0 80c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-80c0-8.8 7.2-16 16-16l112.8 0-48-48zM432 408a24 24 0 1 0 -48 0 24 24 0 1 0 48 0z"></path></svg>
                Download
              </button>
              <button class="flex items-center gap-2 bg-[#23272f] hover:bg-[#23272f]/80 text-white px-4 py-2 rounded transition text-sm font-medium">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="link" class="w-4 h-4" viewBox="0 0 640 512"><path fill="currentColor" d="M580.3 267.2c56.2-56.2 56.2-147.3 0-203.5C526.8 10.2 440.9 7.3 383.9 57.2l-6.1 5.4c-10 8.7-11 23.9-2.3 33.9s23.9 11 33.9 2.3l6.1-5.4c38-33.2 95.2-31.3 130.9 4.4c37.4 37.4 37.4 98.1 0 135.6L433.1 346.6c-37.4 37.4-98.2 37.4-135.6 0c-35.7-35.7-37.6-92.9-4.4-130.9l4.7-5.4c8.7-10 7.7-25.1-2.3-33.9s-25.1-7.7-33.9 2.3l-4.7 5.4c-49.8 57-46.9 142.9 6.6 196.4c56.2 56.2 147.3 56.2 203.5 0L580.3 267.2zM59.7 244.8C3.5 301 3.5 392.1 59.7 448.2c53.6 53.6 139.5 56.4 196.5 6.5l6.1-5.4c10-8.7 11-23.9 2.3-33.9s-23.9-11-33.9-2.3l-6.1 5.4c-38 33.2-95.2 31.3-130.9-4.4c-37.4-37.4-37.4-98.1 0-135.6L207 165.4c37.4-37.4 98.1-37.4 135.6 0c35.7 35.7 37.6 92.9 4.4 130.9l-5.4 6.1c-8.7 10-7.7 25.1 2.3 33.9s25.1 7.7 33.9-2.3l5.4-6.1c49.9-57 47-142.9-6.5-196.5c-56.2-56.2-147.3-56.2-203.5 0L59.7 244.8z"></path></svg>
                Share
              </button>
            </div>
          </div>
          <div class="flex items-center justify-end mt-4">
            <label class="flex items-center gap-2 text-gray-200 text-sm cursor-pointer select-none ">
              Hide Empty Sections
              <input type="checkbox" class="form-checkbox h-4 w-4 text-blue-600 rounded cursor-pointer" />
            </label>
          </div>
        </div>
      </div>
      <!-- Executive Summary Card -->
      <div class="max-w-6xl mx-auto">
        <div class="rounded-2xl overflow-hidden bg-white/5 shadow-lg mt-2 mb-8" style="border-radius: 24px;">
          <div class="p-0 sm:p-0">
            <div class="bg-[#10131a] px-6 py-4 flex items-center justify-between border-b border-white/10">
              <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-[#b7aaff] to-[#6f7cff]">
                  <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><g><path d="M11 2.75V19.25" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/><path d="M2.75 11H19.25" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/><path d="M5.5 5.5L16.5 16.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/><path d="M16.5 5.5L5.5 16.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></g></svg>
                </span>
                <span class="text-white font-semibold text-lg">Executive Summary</span>
                <span class="ml-2 cursor-pointer opacity-80 hover:opacity-100 transition">
                  <img src="https://dashboard.myaio.com/img/dashboard/report-builder/refreshIcon.svg" alt="refresh icon" class="w-5 h-5" />
                </span>
              </div>
              <span class="cursor-pointer opacity-80 hover:opacity-100 transition">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="circle-info" class="w-5 h-5" viewBox="0 0 512 512" color="#fff"><path fill="currentColor" d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
              </span>
            </div>
            <div v-if="isLoading" class="relative flex items-center justify-center" style="min-height: 300px;">
              <span class="text-white text-lg font-medium">Loading executive summary...</span>
            </div>
            <div v-else-if="executiveSummary" class="relative" style=" min-height: 300px;">
                <img src="https://static-assets.searchatlas.com/_next/static/media/summary.0e36ce60.png" alt="bg" class="absolute inset-0 w-full h-full object-cover opacity-30 pointer-events-none select-none" style="z-index: 0;" />
              <div class="content-wrapper" id="ottoSummary">
                <div class="description border p-3 rounded-lg">
                  <div class="description-section">
                    {{ executiveSummary.description }}
                  </div>
                </div>
                <div class="content-grid">
                  <div class="section" v-if="executiveSummary.keyTakeaways && executiveSummary.keyTakeaways.length">
                    <h2 class="section-title">Key Takeaways</h2>
                    <ul class="list">
                      <li v-for="(item, idx) in executiveSummary.keyTakeaways" :key="idx" class="list-item">{{ item }}</li>
                    </ul>
                  </div>
                  <div class="section" v-if="executiveSummary.nextSteps && executiveSummary.nextSteps.length">
                    <h2 class="section-title">Next Steps</h2>
                    <ol class="list">
                      <li v-for="(item, idx) in executiveSummary.nextSteps" :key="idx" class="list-item">{{ item }}</li>
                    </ol>
                  </div>
                </div>
                <div class="domain-report w-50 mx-auto">
                  <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="globe" class="svg-inline--fa fa-globe fa-lg w-4 h-4 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="grey"><path fill="currentColor" d="M256 464c7.4 0 27-7.2 47.6-48.4c8.8-17.7 16.4-39.2 22-63.6l-139.2 0c5.6 24.4 13.2 45.9 22 63.6C229 456.8 248.6 464 256 464zM178.5 304l155 0c1.6-15.3 2.5-31.4 2.5-48s-.9-32.7-2.5-48l-155 0c-1.6 15.3-2.5 31.4-2.5 48s.9 32.7 2.5 48zm7.9-144l139.2 0c-5.6-24.4-13.2-45.9-22-63.6C283 55.2 263.4 48 256 48s-27 7.2-47.6 48.4c-8.8 17.7-16.4 39.2-22 63.6zm195.3 48c1.5 15.5 2.2 31.6 2.2 48s-.8 32.5-2.2 48l76.7 0c3.6-15.4 5.6-31.5 5.6-48s-1.9-32.6-5.6-48l-76.7 0zm58.8-48c-21.4-41.1-56.1-74.1-98.4-93.4c14.1 25.6 25.3 57.5 32.6 93.4l65.9 0zm-303.3 0c7.3-35.9 18.5-67.7 32.6-93.4c-42.3 19.3-77 52.3-98.4 93.4l65.9 0zM53.6 208c-3.6 15.4-5.6 31.5-5.6 48s1.9 32.6 5.6 48l76.7 0c-1.5-15.5-2.2-31.6-2.2-48s.8-32.5 2.2-48l-76.7 0zM342.1 445.4c42.3-19.3 77-52.3 98.4-93.4l-65.9 0c-7.3 35.9-18.5 67.7-32.6 93.4zm-172.2 0c-14.1-25.6-25.3-57.5-32.6-93.4l-65.9 0c21.4 41.1 56.1 74.1 98.4 93.4zM256 512A256 256 0 1 1 256 0a256 256 0 1 1 0 512z"></path></svg>
                  <h5 class="domain-report-title">{{ report.domain }}</h5>
                  <button class="domain-report-button">click to view →</button>
                </div>
              </div>
            </div>
            <div v-else class="relative" style="background: linear-gradient(180deg, #181c24 60%, #23243a 100%); min-height: 300px;">
              <img src="https://static-assets.searchatlas.com/_next/static/media/summary.0e36ce60.png" alt="bg" class="absolute inset-0 w-full h-full object-cover opacity-30 pointer-events-none select-none" style="z-index: 0;" />
              <div class="relative z-10 flex flex-col  h-full min-h-[300px] py-12">
                <p class="text-white text-lg font-medium text-center mt-2">
                  No Executive summary is available for this project.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    props: {
      report: { type: Object, required: true },
      selectedCountry: { type: String, default: "" }
    },
    data() {
      return {
        executiveSummary: null,
        isLoading: false,
        staticSummaries: {
          'UNITED STATES': {
            description: "Speedy Garage Services has shown a strong presence in local search, consistently ranking at the top for key terms such as 'garage door repair chicopee ma.' This solid positioning reflects effective SEO strategies and highlights the brand's visibility in a competitive market.",
            keyTakeaways: [
              "The consistent top ranking for specific keywords indicates that the business is well-optimized for local searches, which can lead to increased brand recognition and potential customer acquisition. This strong performance provides a solid foundation for future marketing initiatives."
            ],
            nextSteps: [
              "Continue to monitor keyword performance and explore opportunities to improve visibility for additional related terms.",
              "Consider enhancing content strategies to capture more traffic from keywords where visibility is currently lacking.",
              "Engage in local outreach to further strengthen brand presence and attract more customers."
            ]
          },
         
        
         
        }
      };
    },
    watch: {
      selectedCountry: {
        immediate: true,
        handler(newCountry) {
          console.log('Selected country changed:', newCountry);
          this.fetchExecutiveSummary(newCountry);
        }
      },
      'report.location': {
        immediate: true,
        handler(newLocation) {
          console.log('Report location changed:', newLocation);
          this.fetchExecutiveSummary(newLocation);
        }
      }
    },
    mounted() {
      console.log('Component mounted with:', {
        selectedCountry: this.selectedCountry,
        reportLocation: this.report.location
      });
      // Try both selectedCountry and report.location
      const country = this.selectedCountry || this.report.location;
      this.fetchExecutiveSummary(country);
    },
    methods: {
      getFavicon(domain) {
        return `https://t3.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://${domain}&size=64`;
      },
      goToProjectsList() {
        this.$router.push('/dashboard/report-builder/projects-list');
      },
      async fetchExecutiveSummary(country) {
        console.log('Fetching executive summary for country:', country);
        
        this.isLoading = true;
        this.executiveSummary = null;
        
        try {
          if (!country) {
            console.log('No country provided');
            this.executiveSummary = null;
            return;
          }
          
          // Try exact match first
          const key = country.toUpperCase();
          console.log('Looking for key:', key);
          console.log('Available keys:', Object.keys(this.staticSummaries));
          
          if (this.staticSummaries[key]) {
            console.log('Found exact match for:', key);
            this.executiveSummary = this.staticSummaries[key];
          } else {
            console.log('No exact match found, trying partial matches...');
            // Try partial matching for cases like "United States" vs "US"
            const foundKey = Object.keys(this.staticSummaries).find(k => 
              k.includes(key) || key.includes(k)
            );
            
            if (foundKey) {
              console.log('Found partial match:', foundKey);
              this.executiveSummary = this.staticSummaries[foundKey];
            } else {
              console.log('No match found at all');
              this.executiveSummary = null;
            }
          }
        } catch (e) {
          console.error('Error fetching executive summary:', e);
          this.executiveSummary = null;
        } finally {
          this.isLoading = false;
        }
      }
    }
  };
  </script>
  
  <style scoped>
  .min-h-screen {
    min-height: 100vh;
  }

  /* Add some basic styling for the executive summary content */
  .content-wrapper {
    padding: 2rem;
  }

  .description {
    margin-bottom: 2rem;
  }

  .description-section {
    color: #e5e7eb;
    font-size: 1rem;
    line-height: 1.6;
  }

  .content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
  }

  .section {
    color: #e5e7eb;
  }

  .section-title {
    color: #ffffff;
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
  }

  .list {
    list-style: none;
    padding-left: 0;
  }

  .list-item {
    margin-bottom: 0.5rem;
    padding-left: 1.5rem;
    position: relative;
  }

  .list-item:before {
    content: "•";
    color: #6b7280;
    position: absolute;
    left: 0;
  }

  .domain-report {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 0.5rem;
  }

  .domain-report-title {
    color: #ffffff;
    font-weight: 600;
    flex-grow: 1;
  }

  .domain-report-button {
    color: #60a5fa;
    font-size: 0.875rem;
    background: none;
    border: none;
    cursor: pointer;
  }

  .domain-report-button:hover {
    color: #3b82f6;
  }

  @media (max-width: 768px) {
    .content-grid {
      grid-template-columns: 1fr;
    }
    
    .content-wrapper {
      padding: 1rem;
    }
  }
  </style>