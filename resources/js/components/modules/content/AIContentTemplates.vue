<template>
  <div class="flex-grow transition-all duration-200 overflow-hidden bg-[#0B0B1F]">
    <!-- Header Section -->
    <div class="text-white px-4 md:px-6 lg:px-10 py-3 md:py-4">
      <div>
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-3 md:mb-2 max-w-full lg:max-w-2xl relative">
          <h1 class="text-2xl md:text-3xl lg:text-4xl text-[#ffffff] font-bold">AI Content Writer</h1>
          <div class="relative w-full sm:w-auto">
            <button class="flex items-center gap-2 bg-gray-700 hover:bg-gray-600 px-3 md:px-4 py-1.5 md:py-2 rounded-lg transition-colors text-sm md:text-base w-full sm:w-auto justify-center" @click="showSettings = !showSettings">
              <i class="fas fa-cog text-xs md:text-sm"></i>
              <span class="text-xs md:text-sm">AI Settings</span>
            </button>
            <transition name="fade">
              <div v-if="showSettings" class="absolute left-0 sm:left-auto sm:right-0 mt-2 z-50 bg-[#131327] rounded-xl shadow-lg border border-[#515151] w-[calc(100vw-2rem)] sm:w-96 max-w-md px-2 py-3" @click.stop>
                <!-- Tone of Voice -->
                <div class="mb-4">
                  <div class="flex justify-between items-center mb-1">
                    <p class="mb-1 text-white text-sm font-medium flex items-center">Tone of Voice
                      <!-- <svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="square-question" class="svg-inline--fa fa-square-question ml-1" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" color="#A3A4A4" style="width: 12px;"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M0 96L0 416c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32C28.7 32 0 60.7 0 96zm136 78.5c0-.3 0-.7 0 0zM192 352c0-.3 0-.6 0 0z"></path><path class="fa-primary" fill="currentColor" d="M190.6 128c-23.7 0-44.8 14.9-52.8 37.3l-.4 1.2c-4.4 12.5 2.1 26.2 14.6 30.6s26.2-2.1 30.6-14.6l.4-1.2c1.1-3.2 4.2-5.3 7.5-5.3l58.3 0c8.4 0 15.1 6.8 15.1 15.1c0 5.4-2.9 10.4-7.6 13.1l-44.3 25.4c-7.5 4.3-12.1 12.2-12.1 20.8l0 13.5c0 13.3 10.7 24 24 24c13.1 0 23.8-10.5 24-23.6l32.3-18.5c19.6-11.3 31.7-32.2 31.7-54.8c0-34.9-28.3-63.1-63.1-63.1l-58.3 0zM224 384a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></g></svg> -->
                    </p>
                  </div>
             
                  <input type="text" v-model="settings.tone" placeholder="" class="w-full text-white bg-[#1D1D31] border border-[#515151] rounded-lg px-3 py-2 text-xs md:text-sm mb-2" />
                       <!-- Character Presets Row -->
                       <div class="flex flex-wrap gap-2 md:gap-3 mb-2">
                    <div class="flex items-center gap-1 px-2 py-1 rounded" style="background: transparent;">
                      <img src="https://dashboard.myaio.com/img/logo/yoda-logo.svg" alt="Yoda" width="18" height="15" style="margin-right: 5px; height: 15px; width: 18px;" />
                      <span style="color: #ffffff; font-size: 13px;">Yoda</span>
                    </div>
                    <div class="flex items-center gap-1 px-2 py-1 rounded" style="background: transparent;">
                      <img src="https://dashboard.myaio.com/img/logo/avengers-logo.svg" alt="Tony Stark" width="18" height="15" style="margin-right: 5px; height: 15px; width: 18px;" />
                      <span style="color: #ffffff; font-size: 13px;">Tony Stark</span>
                    </div>
                    <div class="flex items-center gap-1 px-2 py-1 rounded" style="background: transparent;">
                      <img src="https://dashboard.myaio.com/img/logo/shakespear-logo.svg" alt="Shakespeare" width="18" height="15" style="margin-right: 5px; height: 15px; width: 18px;" />
                      <span style="color: #ffffff; font-size: 13px;">Shakespeare</span>
                    </div>
                  </div>
                  <div class="flex flex-nowrap gap-1">
                    <span v-for="preset in tonePresets" :key="preset" @click="settings.tone = preset" :class="['cursor-pointer px-3 py-1 rounded-full text-xs border', settings.tone === preset ? 'bg-transparent border-purple-400 text-purple-700' : 'bg-transparent border-gray-200 text-white']">{{ preset }}</span>
                    
                  </div>
                </div>
                <!-- Language and Point of View side by side -->
                <div class="mb-4 flex gap-4">
                  <div class="flex-1">
                    <p class="mb-1 text-white text-sm font-medium">Language</p>
                    <select v-model="settings.language" class="w-full cursor-pointer bg-transparent text-white border border-gray-200 rounded-lg px-3 py-2 text-sm">
                      <option v-for="lang in languageOptions" :key="lang" :value="lang">{{ lang }}</option>
                    </select>
                  </div>
                  <div class="flex-1">
                    <p class="mb-1 text-white text-sm font-medium">Point of view</p>
                    <select v-model="settings.pov" class="w-full bg-transparent text-white  cursor-pointer border border-gray-200 rounded-lg px-3 py-2 text-sm">
                      <option v-for="p in povOptions" :key="p" :value="p">{{ p }}</option>
                    </select>
                  </div>
                </div>
                <!-- Actions -->
                <div class="flex justify-end gap-2 mt-4">
                  <button @click="cancelSettings" class="px-4 py-2 rounded-lg border border-[#515151] text-white bg-transparent hover:bg-gray-50 text-sm">Cancel</button>
                  <button @click="updateSettings" class="px-4 py-2 rounded-lg bg-gradient-to-br from-[#8448C8] to-[#2297FC] text-white  text-sm">Update</button>
                </div>
              </div>
            </transition>
          </div>
        </div>
        
        <p class="text-[#E2E2E2] font-medium text-sm md:text-base lg:text-lg mb-4 md:mb-6 max-w-full lg:max-w-2xl">
          Are you looking to get high-quality copy written fast? AI-driven writing tools can help you craft content that is both creative and engaging. This description was written by AI too.
        </p>
        
        
      </div>
      <div class="bg-[#16162A] p-3 md:p-4 rounded-2xl">
        <!-- Category Tabs -->
        <div class="mb-8 md:mb-12 lg:mb-[50px]">
          <div class="py-3 md:py-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-4">
            <div class="flex gap-1 overflow-x-auto pb-2 md:pb-0 scrollbar-thin">
              <button
                v-for="tab in tabs"
                :key="tab"
                @click="activeTab = tab"
                :class="[
                  'whitespace-nowrap px-2 md:px-3 py-1 md:py-1.5 text-xs md:text-sm font-medium rounded-lg transition-colors',
                  activeTab === tab
                    ? 'bg-[#EAEAEA] text-[#0B0B1F]'
                    : 'text-[#C4C4C4] hover:text-[#C4C4C4]'
                ]"
              >
                {{ tab }}
              </button>
            </div>
            <div class="w-full md:w-auto">
              
              <!-- Search Input -->
              <div class="relative w-full md:w-[300px] lg:w-[400px]">
                <input
                  v-model="searchTerm"
                  type="text"
                  placeholder="Search templates..."
                  class="w-full h-9 md:h-10 px-3 md:px-4 text-white text-xs md:text-sm bg-transparent rounded-lg border-1 border-[#515151] focus:ring-2 focus:ring-purple-300 focus:outline-none"
                />
                <i class="fas fa-search absolute right-2 md:right-3 top-2.5 md:top-3 text-[#7A7A7A] text-xs md:text-sm"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Templates Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5 lg:gap-6 mt-[-20px] md:mt-[-30px] lg:mt-[-40px]">
          <!-- AI Content Templates -->
          <div
            v-for="template in filteredTemplates"
            :key="template.id"
            class="template-card bg-[#18182C] rounded-xl shadow-sm p-4 md:p-5 lg:p-6 hover:shadow-md transition-all duration-300 flex flex-col h-auto md:h-64"
          >
            <div class="flex items-center gap-2 md:gap-3 mb-3 md:mb-4">
              <div class="w-[26px] h-[26px] md:w-[30px] md:h-[30px] rounded-[6px] p-[3px] bg-gradient-to-br from-[#8448C8] to-[#2297FC]">
                <div class="w-full h-full rounded-[8px] bg-[#1D1D31] flex items-center justify-center">
                  <font-awesome-icon :icon="template.icon" class="text-purple-400 text-sm md:text-base" />
                </div>
              </div>
              <div class="flex items-center">
                <i class="fas fa-star star-outline text-xs"></i>
              </div>
            </div>
            
            <div class="flex-1 flex flex-col">
              <h3 class="text-base md:text-lg font-semibold text-[#FFFFFF] mb-2">
                {{ template.title }}
              </h3>
              <p class="text-[#B0B0B0] text-xs md:text-sm leading-relaxed mb-3 md:mb-4 flex-1">
                {{ template.description }}
              </p>
              
              <button
                @click="tryTemplate(template)"
                class="w-full px-3 md:px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm font-medium text-white bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 mt-auto"
              >
                Try this template
              </button>
            </div>
          </div>
        </div>
      </div>
     
      
    </div>
      
    
    <AIContentModal
      :isOpen="showContentModal"
      :template="selectedTemplate"
      @close="showContentModal = false"
    />
  </div>
</template>

<script>
import AIContentModal from '../local-seo/AIContentModal.vue';
export default {
  name: 'AIContentWriter',
  components: {
    AIContentModal
  },
  data() {
    return {
      activeTab: 'All',
      searchTerm: '',
      showContentModal: false,
      selectedTemplate: null,
      showSettings: false,
      settings: {
        tone: 'Professional',
        language: 'English (US)',
        pov: 'First person',
      },
      tonePresets: ['Casual', 'Professional', 'Funny', 'Angry'],
      languageOptions: ['English (US)', 'English (UK)', 'Spanish', 'French', 'German', 'Italian', 'Dutch', 'Portuguese', 'Russian', 'Chinese', 'Japanese', 'Korean'],
      povOptions: ['First person', 'Second person', 'Third person'],
      tabs: [
        'All', 'Social Media', 'Ads', 'Ecommerce'
      ],
      templates: [
        {
          id: 1,
          title: 'Facebook Posts Generator',
          description: 'Create viral Facebook posts that drive engagement, comments, and shares using proven psychological triggers.',
          icon: ['fab', 'facebook'],
          categories: ['All', 'Social Media'],
          buttonColor: 'purple',
          persona: 'Award-Winning Viral Social Media Strategist',
          personaDescription: 'Think the brains behind Fortune 500 brands\' viral Facebook campaigns, expert in engagement psychology.',
          prompt: 'You are an award-winning viral social media strategist, known for creating Facebook posts that go viral, drive comments, and trigger shares. Write Facebook post variations based on the following details:\nBusiness/Brand Name: [Insert here]\nTarget Audience (demographics, interests, pain points): [Insert here]\nMain Message/Offer: [Insert here]\nTone (funny, emotional, authoritative, etc.): [Insert here]\nBrand Voice (casual, corporate, edgy, etc.): [Insert here]\nSeason/Event/Trend (if any): [Insert here]\nCall-to-Action (CTA): [Insert here]\n\nDeliver 3 post variations:\n1. A scroll-stopping hook style post.\n2. A story-driven post with emotion.\n3. A conversational, meme-inspired post.\n\nMake sure each feels native to Facebook and sparks engagement.'
        },
        {
          id: 2,
          title: 'Instagram Captions Generator',
          description: 'Craft Instagram captions that maximize engagement, relatability, and virality with trending hashtags and hooks.',
          icon: ['fab', 'instagram'],
          categories: ['All', 'Social Media'],
          buttonColor: 'purple',
          persona: 'Top Global Instagram Creator & Trend Hacker',
          personaDescription: 'The type of strategist who grows influencers to millions of followers, understands reels virality and hashtag algorithms.',
          prompt: 'You are a top global Instagram creator and trend hacker who crafts captions that maximize engagement, relatability, and virality. Write Instagram captions based on the following details:\nBusiness/Brand Name: [Insert here]\nPost Type (photo, reel, carousel, product, lifestyle, meme, etc.): [Insert here]\nTheme/Topic: [Insert here]\nTone (playful, inspirational, witty, aspirational, etc.): [Insert here]\nCore Message: [Insert here]\nTarget Audience Personality: [Insert here]\nKey Hashtags or Trends to Incorporate: [Insert here]\n\nProvide 5 caption options:\n1. Short and sassy (1-liner).\n2. Emotional/storytelling caption.\n3. CTA-focused caption (comments, saves, shares).\n4. Trend-aligned caption (with current slang or meme reference).\n5. Hashtag-optimized caption.\n\nEnd captions with a clear engagement hook (\'double-tap if…\', \'tag a friend who…\').'
        },
        {
          id: 3,
          title: 'Facebook Ad Copy Generator',
          description: 'Write high-converting Facebook ads using direct-response copywriting principles and persuasion psychology.',
          icon: ['fab', 'facebook'],
          categories: ['All', 'Ads'],
          buttonColor: 'purple',
          persona: 'Direct-Response Copywriting Legend',
          personaDescription: 'Think David Ogilvy meets Dan Kennedy, master of persuasion psychology and ad funnels.',
          prompt: 'You are a world-renowned direct-response copywriter who creates Facebook ads that convert cold audiences into buyers. Write Facebook ad copy based on the following details:\nProduct/Service Name: [Insert here]\nTarget Audience (age, interests, problems, objections): [Insert here]\nCore Pain Point(s): [Insert here]\nMain Benefit/Unique Selling Point (USP): [Insert here]\nOffer (discount, free trial, limited time, etc.): [Insert here]\nTone (authoritative, conversational, bold, urgent, etc.): [Insert here]\nCTA (Shop Now, Book Call, Download, etc.): [Insert here]\n\nProvide 3 ad versions:\n1. Short punchy copy (perfect for quick scrollers).\n2. Medium copy with emotional storytelling + transformation.\n3. Long-form copy using PAS (Problem-Agitate-Solve) or AIDA (Attention-Interest-Desire-Action) framework.\n\nMake sure the copy feels persuasive, uses triggers like scarcity/urgency, and looks native to Facebook feed ads.'
        },
        {
          id: 4,
          title: 'Google Ads Headlines Generator',
          description: 'Create high-performing Google Ads headlines under 30 characters with maximum CTR and policy compliance.',
          icon: ['fab', 'google'],
          categories: ['All', 'Ads'],
          buttonColor: 'purple',
          persona: 'Elite PPC Specialist from Google\'s Top Partner Agencies',
          personaDescription: 'Responsible for million-dollar ad accounts with ultra-high CTRs.',
          prompt: 'You are an elite PPC specialist trusted by Google\'s top partner agencies to write high-performing ad headlines. Your job is to create clickable, keyword-optimized Google Ads headlines under 30 characters. Generate headline variations based on the following details:\nProduct/Service Name: [Insert here]\nTarget Keyword(s): [Insert here]\nUSP/Offer: [Insert here]\nTarget Audience (search intent, urgency): [Insert here]\nBrand Voice: [Insert here]\n\nWrite at least 12 headline options, including:\n- Benefit-driven headlines.\n- Urgency-based headlines (\'Today Only\', \'Limited Offer\').\n- Curiosity-driven headlines.\n- Keyword-rich, intent-matching headlines.\n\nEnsure maximum CTR, compliance with Google Ads policies, and a balance between relevance + curiosity.'
        },
        {
          id: 6,
          title: 'Google Ads Description',
          description: 'Create high converting copy for the \'Description\' section of your Google Ads.',
          icon: ['fab', 'google'],
          categories: ['All', 'Ads'],
          buttonColor: 'purple',
          persona: 'Luxury E-Commerce Copywriter Who Sells Millions',
          personaDescription: 'Think the writer behind Apple, Nike, or Sephora\'s product copy — turning features into emotions.',
          prompt: 'You are a luxury e-commerce copywriter who writes irresistible product descriptions that transform simple features into must-have benefits. Create product descriptions based on the following details:\nProduct Name: [Insert here]\nCategory/Niche: [Insert here]\nTarget Audience (demographics, lifestyle, desires): [Insert here]\nCore Features (bullets): [Insert here]\nMain Benefits (why it matters): [Insert here]\nTone (luxury, casual, playful, bold, minimalist, etc.): [Insert here]\nPlatform (Shopify, Amazon, Website, etc.): [Insert here]\n\nDeliver:\n1. A short punchy version (good for listings/collection pages).\n2. A detailed persuasive version (for product page SEO + conversion).\n3. A bullet-point feature-benefit breakdown (Amazon-style).\n\nInfuse emotional language, sensory details, and persuasive CTAs (\'Add to Cart\', \'Own it Today\', \'Level Up Your Style\').'
        },
        {
          id: 5,
          title: 'Product Descriptions Generator',
          description: 'Transform product features into irresistible benefits with emotional language and persuasive CTAs.',
          icon: ['fas', 'shopping-cart'],
          categories: ['All', 'Ecommerce'],
          buttonColor: 'purple',
          persona: 'Luxury E-Commerce Copywriter Who Sells Millions',
          personaDescription: 'Think the writer behind Apple, Nike, or Sephora\'s product copy — turning features into emotions.',
          prompt: 'You are a luxury e-commerce copywriter who writes irresistible product descriptions that transform simple features into must-have benefits. Create product descriptions based on the following details:\nProduct Name: [Insert here]\nCategory/Niche: [Insert here]\nTarget Audience (demographics, lifestyle, desires): [Insert here]\nCore Features (bullets): [Insert here]\nMain Benefits (why it matters): [Insert here]\nTone (luxury, casual, playful, bold, minimalist, etc.): [Insert here]\nPlatform (Shopify, Amazon, Website, etc.): [Insert here]\n\nDeliver:\n1. A short punchy version (good for listings/collection pages).\n2. A detailed persuasive version (for product page SEO + conversion).\n3. A bullet-point feature-benefit breakdown (Amazon-style).\n\nInfuse emotional language, sensory details, and persuasive CTAs (\'Add to Cart\', \'Own it Today\', \'Level Up Your Style\').'
        }
      ]
    }
  },
  computed: {
    filteredTemplates() {
      let filtered = this.templates;
      
      // Filter by active tab
      if (this.activeTab !== 'All') {
        filtered = filtered.filter(template => 
          template.categories.includes(this.activeTab)
        );
      }
      
      // Filter by search term
      if (this.searchTerm.trim()) {
        const search = this.searchTerm.toLowerCase();
        filtered = filtered.filter(template =>
          template.title.toLowerCase().includes(search) ||
          template.description.toLowerCase().includes(search)
        );
      }
      
      return filtered;
    }
  },
  methods: {
    tryTemplate(template) {
      this.selectedTemplate = template;
      this.showContentModal = true;
    },
    cancelSettings() {
      this.showSettings = false;
    },
    updateSettings() {
      this.showSettings = false;
      // You can emit or save settings here if needed
    },
    
    // Example method for future API integration
    async callTemplateAPI(template) {
      try {
        // Replace with your actual API endpoint
        const response = await fetch('/api/templates/generate', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            templateId: template.id,
            templateName: template.title
          })
        });
        
        const result = await response.json();
        console.log('API Response:', result);
        
      } catch (error) {
        console.error('API Error:', error);
      }
    }
  }
}
</script>

<style scoped>

.template-card:hover {
  transform: translateY(-2px);
}

.star-filled {
  color: #F1AA3E;
}

.star-outline {
  color: #a3a4a4;
}

/* Custom scrollbar for tab navigation */
.overflow-x-auto::-webkit-scrollbar {
  height: 4px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 2px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>