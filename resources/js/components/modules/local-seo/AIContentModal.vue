<template>
  <!-- Modal Backdrop -->
  <Transition name="fade">
    <div v-if="isOpen" 
         class="fixed inset-0 bg-black bg-opacity-50 z-40"
         @click="$emit('close')"></div>
  </Transition>

  <!-- Modal Drawer -->
  <Transition name="slide">
    <div v-if="isOpen" 
         class="fixed right-0 top-0 h-full w-full md:max-w-4xl lg:max-w-7xl bg-[#131327] text-white shadow-xl z-50 overflow-y-auto">
      <div class="h-full flex flex-col">
        <!-- Header -->
        <div class="border-b !!border-[#515151] p-4 md:p-5 lg:p-6">
          <div class="flex items-center justify-between mb-3 md:mb-4">
            <h2 class="text-lg md:text-xl font-semibold text-white">AI Content Generator</h2>
            <div class="flex items-center gap-3 md:gap-4">
              <!-- Close button -->
              <button @click="$emit('close')" 
                      class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Template Info -->
        <div class="p-4 md:p-5 lg:p-6 border-b !!border-[#515151]" v-if="template">
          <div class="flex items-start gap-3 md:gap-4">
            <button @click="$emit('close')" 
                    class="text-gray-400 hover:text-gray-600 transition-colors flex-shrink-0">
              <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
            </button>
            <div class="w-[26px] h-[26px] md:w-[30px] md:h-[30px] rounded-[6px] p-[3px] bg-gradient-to-br from-[#8448C8] to-[#2297FC]">
              <div class="w-full h-full rounded-[8px] bg-[#1D1D31] flex items-center justify-center">
                <font-awesome-icon :icon="template.icon" class="text-purple-400 text-sm md:text-base" />
              </div>
            </div>
            <div class="min-w-0 flex-1">
              <h3 class="text-base md:text-lg font-semibold text-white">{{ template.title }}</h3>
              <p class="text-xs md:text-sm text-white mt-1">{{ template.description }}</p>
            </div>
          </div>
        </div>

        <!-- Content Area with Side-by-Side Layout -->
        <div class="flex-grow overflow-hidden flex flex-col lg:flex-row">
          <!-- Left Side - Form -->
          <div class="w-full lg:w-1/2 border-b lg:border-b-0 lg:border-r !!border-[#515151] overflow-y-auto">
            <div class="p-4 md:p-5 lg:p-6">
              <form @submit.prevent="generateContent">
                <div v-if="formError" class="mb-3 text-xs text-red-600">{{ formError }}</div>
                <!-- Dynamic Form Fields Based on Template -->
                <div v-if="template?.id === 1" class="space-y-4">
                  <!-- Facebook Posts Generator Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Business/Brand Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.businessName" type="text" placeholder="Business/Brand Name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Audience <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.targetAudience" placeholder="Demographics, interests, pain points" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Main Message/Offer <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.mainMessage" placeholder="What's your main message or offer?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Tone</label>
                    <select v-model="formData.tone" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select tone</option>
                      <option value="funny">Funny</option>
                      <option value="emotional">Emotional</option>
                      <option value="authoritative">Authoritative</option>
                      <option value="casual">Casual</option>
                      <option value="professional">Professional</option>
                    </select>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Brand Voice</label>
                    <select v-model="formData.brandVoice" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select brand voice</option>
                      <option value="casual">Casual</option>
                      <option value="corporate">Corporate</option>
                      <option value="edgy">Edgy</option>
                      <option value="friendly">Friendly</option>
                      <option value="professional">Professional</option>
                    </select>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Season/Event/Trend (if any)</label>
                    <input v-model="formData.seasonEvent" type="text" placeholder="e.g., Black Friday, Summer, Holiday season" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Call-to-Action (CTA)</label>
                    <input v-model="formData.cta" type="text" placeholder="e.g., Shop now, Learn more, Book a call" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                </div>

                <div v-else-if="template?.id === 2" class="space-y-4">
                  <!-- Instagram Captions Generator Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Business/Brand Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.businessName" type="text" placeholder="Business/Brand Name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Post Type <span class="text-red-500">*</span></label>
                    <select v-model="formData.postType" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select post type</option>
                      <option value="photo">Photo</option>
                      <option value="reel">Reel</option>
                      <option value="carousel">Carousel</option>
                      <option value="product">Product</option>
                      <option value="lifestyle">Lifestyle</option>
                      <option value="meme">Meme</option>
                    </select>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Theme/Topic <span class="text-red-500">*</span></label>
                    <input v-model="formData.theme" type="text" placeholder="What's the theme/topic?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Tone</label>
                    <select v-model="formData.tone" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select tone</option>
                      <option value="playful">Playful</option>
                      <option value="inspirational">Inspirational</option>
                      <option value="witty">Witty</option>
                      <option value="aspirational">Aspirational</option>
                      <option value="casual">Casual</option>
                    </select>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Core Message</label>
                    <textarea v-model="formData.coreMessage" placeholder="What's your core message?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Audience Personality</label>
                    <input v-model="formData.audiencePersonality" type="text" placeholder="Describe personality" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Key Hashtags or Trends</label>
                    <input v-model="formData.hashtags" type="text" placeholder="e.g., #fitness, #motivation" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                </div>

                <div v-else-if="template?.id === 3" class="space-y-4">
                  <!-- Facebook Ad Copy Generator Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Product/Service Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.productName" type="text" placeholder="Enter your product or service name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Audience <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.targetAudience" placeholder="Age, interests, problems, objections" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Core Pain Point(s)</label>
                    <textarea v-model="formData.painPoints" placeholder="What problems does your audience face?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Main Benefit/Unique Selling Point (USP) <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.usp" placeholder="What makes your product/service unique?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Offer</label>
                    <input v-model="formData.offer" type="text" placeholder="e.g., 50% off, Free trial, Limited time" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Tone</label>
                    <select v-model="formData.tone" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select tone</option>
                      <option value="authoritative">Authoritative</option>
                      <option value="conversational">Conversational</option>
                      <option value="bold">Bold</option>
                      <option value="urgent">Urgent</option>
                      <option value="professional">Professional</option>
                    </select>
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Call-to-Action (CTA)</label>
                    <select v-model="formData.cta" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select CTA</option>
                      <option value="Shop Now">Shop Now</option>
                      <option value="Book Call">Book Call</option>
                      <option value="Download">Download</option>
                      <option value="Learn More">Learn More</option>
                      <option value="Get Started">Get Started</option>
                    </select>
                  </div>
                </div>

                <div v-else-if="template?.id === 4" class="space-y-4">
                  <!-- Google Ads Headlines Generator Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Product/Service Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.productName" type="text" placeholder="Enter your product or service name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Keyword(s) <span class="text-red-500">*</span></label>
                    <input v-model="formData.targetKeywords" type="text" placeholder="e.g., gym software, fitness management" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">USP/Offer</label>
                    <textarea v-model="formData.usp" placeholder="What's your USP or special offer?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Audience</label>
                    <textarea v-model="formData.targetAudience" placeholder="Search intent, urgency level" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Brand Voice</label>
                    <select v-model="formData.brandVoice" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select brand voice</option>
                      <option value="professional">Professional</option>
                      <option value="casual">Casual</option>
                      <option value="authoritative">Authoritative</option>
                      <option value="friendly">Friendly</option>
                      <option value="bold">Bold</option>
                    </select>
                  </div>
                </div>

                <div v-else-if="template?.id === 5" class="space-y-4">
                  <!-- Product Descriptions Generator Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Product Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.productName" type="text" placeholder="Enter your product name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Category/Niche <span class="text-red-500">*</span></label>
                    <input v-model="formData.category" type="text" placeholder="e.g., Fitness Equipment, Tech Gadgets" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Target Audience</label>
                    <textarea v-model="formData.targetAudience" placeholder="Demographics, lifestyle, desires" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Core Features <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.coreFeatures" placeholder="List key features (bullet points)" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="3"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Main Benefits</label>
                    <textarea v-model="formData.mainBenefits" placeholder="Why do these features matter?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Tone</label>
                    <select v-model="formData.tone" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select tone</option>
                      <option value="luxury">Luxury</option>
                      <option value="casual">Casual</option>
                      <option value="playful">Playful</option>
                      <option value="bold">Bold</option>
                      <option value="minimalist">Minimalist</option>
                      <option value="professional">Professional</option>
                    </select>
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Platform</label>
                    <select v-model="formData.platform" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select platform</option>
                      <option value="Shopify">Shopify</option>
                      <option value="Amazon">Amazon</option>
                      <option value="Website">Website</option>
                      <option value="Etsy">Etsy</option>
                      <option value="WooCommerce">WooCommerce</option>
                    </select>
                  </div>
                </div>

                <div v-else-if="template?.id === 6" class="space-y-4">
                  <!-- Google Ads Descriptions Fields -->
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Product Name <span class="text-red-500">*</span></label>
                    <input v-model="formData.productName" type="text" placeholder="Enter your product name" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Category/Niche <span class="text-red-500">*</span></label>
                    <input v-model="formData.category" type="text" placeholder="e.g., Fitness Equipment, Tech Gadgets" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                  </div>
                  <div class="mb-4">
                    <label class="block text sm text-white mb-2">Target Audience</label>
                    <textarea v-model="formData.targetAudience" placeholder="Demographics, lifestyle, desires" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Core Features <span class="text-red-500">*</span></label>
                    <textarea v-model="formData.coreFeatures" placeholder="List key features (bullet points)" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="3"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text sm text-white mb-2">Main Benefits</label>
                    <textarea v-model="formData.mainBenefits" placeholder="Why do these features matter?" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-transparent" rows="2"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Tone</label>
                    <select v-model="formData.tone" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select tone</option>
                      <option value="luxury">Luxury</option>
                      <option value="casual">Casual</option>
                      <option value="playful">Playful</option>
                      <option value="bold">Bold</option>
                      <option value="minimalist">Minimalist</option>
                      <option value="professional">Professional</option>
                    </select>
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Platform</label>
                    <select v-model="formData.platform" class="w-full px-3 py-2 text-sm border !border-[#515151] rounded-lg focus:outline-none focus:border-purple-400 bg-transparent">
                      <option value="">Select platform</option>
                      <option value="Shopify">Shopify</option>
                      <option value="Amazon">Amazon</option>
                      <option value="Website">Website</option>
                      <option value="Etsy">Etsy</option>
                      <option value="WooCommerce">WooCommerce</option>
                    </select>
                  </div>
                </div>

                <!-- Fallback for other templates -->
                <div v-else class="space-y-4">
                  <div class="mb-4">
                    <label class="block text-sm text-white mb-2">Description</label>
                    <textarea v-model="formData.description" placeholder="Describe your content needs" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-purple-400 resize-none bg-gray-50" rows="3"></textarea>
                  </div>
                  <div class="mb-6">
                    <label class="block text-sm text-white mb-2">Keywords</label>
                    <input v-model="formData.keywords" type="text" placeholder="Keywords to include" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-purple-400 bg-gray-50">
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4 my-3 md:my-4">
                  <button type="button"
                          @click="clearInputs"
                          class="flex items-center justify-center px-3 md:px-4 py-2 text-xs md:text-sm border border-[#FF0000] rounded-lg text-white transition-colors bg-transparent">
                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Clear inputs
                  </button>
                  
                  <div class="flex items-center gap-2 md:gap-3 sm:ml-auto">
                    <input 
                      v-model.number="numberOfOutputs"
                      type="number" 
                      min="1" 
                      max="20" 
                      class="w-10 md:w-12 px-2 py-1.5 md:py-2 text-xs md:text-sm text-white rounded-lg text-center bg-transparent border border-[#515151]"
                    >
                    <button type="submit"
                            :disabled="!isFormValid || isLoading"
                            :class="['flex items-center justify-center bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100 hover:opacity-100 px-4 md:px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed text-xs md:text-sm flex-1 sm:flex-initial', (!isFormValid || isLoading) ? 'bg-purple-400 cursor-not-allowed' : 'bg-purple-600 hover:bg-purple-700']">
                      <span class="hidden sm:inline">Generate AI Content</span>
                      <span class="sm:hidden">Generate</span>
                      <svg class="w-3 h-3 md:w-4 md:h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                      </svg>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Right Side - Output Section -->
          <div class="w-full lg:w-1/2 bg-[#151529] overflow-y-auto">
            <div class="p-4 md:p-5 lg:p-6">
              <!-- Tabs -->
              <div class="flex gap-4 md:gap-6 lg:gap-8 mb-4 md:mb-6">
                <button 
                  @click="activeTab = 'new'"
                  :class="['pb-2 px-1 text-xs md:text-sm transition-colors relative', 
                           activeTab === 'new' ? 'text-white font-medium' : 'text-white']">
                  New output
                  <span v-if="newOutputCount > 0" class="ml-1 md:ml-2 bg-transparent text-white border border-[#515151] text-xs px-0.5 md:px-1.5 py-0.5 rounded-full">{{ newOutputCount }}</span>
                  <div v-if="activeTab === 'new'" 
                       class="absolute -bottom-[1px] left-0 right-0 h-0.5 bg-purple-600"></div>
                </button>
                <button 
                  @click="activeTab = 'history'"
                  :class="['pb-2 px-1 text-xs md:text-sm transition-colors relative', 
                           activeTab === 'history' ? 'text-white font-medium' : 'text-white']">
                  History
                  <span v-if="historyCount > 0" class="ml-1 md:ml-2 bg-transparent text-white border border-[#515151] text-xs px-0.5 md:px-1.5 py-0.5 rounded-full">{{ historyCount }}</span>
                  <div v-if="activeTab === 'history'" 
                       class="absolute -bottom-[1px] left-0 right-0 h-0.5 bg-purple-600"></div>
                </button>
              </div>

              <!-- Tab Content -->
              <div v-if="activeTab === 'new'">
                <!-- Loading State -->
                <div v-if="isLoading" class="bg-[#151529] text-white rounded-lg p-6 md:p-8 text-center">
                  <div class="flex items-center justify-center mb-3 md:mb-4">
                    <div class="animate-spin rounded-full h-6 w-6 md:h-8 md:w-8 border-b-2 border-purple-600"></div>
                  </div>
                  <p class="text-xs md:text-sm text-white">AI content writing...</p>
                </div>
                
                <!-- Empty State -->
                <div v-else-if="generatedContent.length === 0" class="bg-[#151529] text-white rounded-lg p-6 md:p-8 text-center">
                  <svg class="w-8 h-8 md:w-10 md:h-10 mx-auto mb-2 md:mb-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" />
                  </svg>
                  <p class="text-xs md:text-sm text-white">Fill the input fields and generate unique content.</p>
                </div>

                <!-- Generated Content -->
                <div v-else class="space-y-3 md:space-y-4">
                  <div v-for="(item, index) in generatedContent" :key="item.id" class="bg-[#151529] rounded-lg p-4 md:p-6 border border-gray-200">
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                      <div class="flex flex-wrap items-center gap-1 md:gap-2">
                        <button @click="copyContent(item.content)" 
                                class="flex items-center gap-1 px-2 md:px-3 py-1 text-xs text-gray-700 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                          </svg>
                          <span class="hidden sm:inline">Copy</span>
                        </button>
                        <button @click="downloadContent(item.content, index)" 
                                class="p-1 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                          <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                          </svg>
                        </button>
                        <span class="text-xs text-gray-500">{{ item.wordCount }} words</span>
                        <button @click="redoGeneration(index)" 
                                class="p-1 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                          <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                          </svg>
                        </button>
                      </div>
                    </div>
                    <div class="text-white text-xs md:text-sm leading-relaxed whitespace-pre-wrap">{{ item.content }}</div>
                  </div>
                </div>
              </div>

              <div v-if="activeTab === 'history'">
                <div v-if="filteredHistory.length === 0" class="bg-[#151529] text-white rounded-lg p-6 md:p-8 text-center">
                  <p class="text-xs md:text-sm text-gray-600">No {{ template?.title }} history available yet.</p>
                </div>
                
                <div v-else class="space-y-3 md:space-y-4">
                  <div v-for="(item, index) in filteredHistory" :key="item.id" class="bg-[#151529] text-white rounded-lg p-4 md:p-6 border border-gray-200">
                    <div class="flex items-start justify-between mb-3">
                      <div class="flex items-center gap-2">
                        <span class="text-xs bg-transparent text-white border border-[#515151] px-2 py-1 rounded">{{ item.template }}</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <button @click="copyContent(item.content)" 
                                class="flex items-center gap-1 px-3 py-1 text-xs text-gray-600 rounded transition-colors">
                          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                          </svg>
                        </button>
                        <button @click="downloadContent(item.content, index)" 
                                class="p-1 text-gray-600  rounded transition-colors">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                          </svg>
                        </button>
                        <span class="text-xs text-gray-600">{{ item.wordCount }} words</span>
                      </div>
                    </div>
                    <div class="text-white text-sm leading-relaxed whitespace-pre-wrap">{{ item.content }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>

  <!-- Notification Toast -->
  <Transition
    enter-active-class="transition ease-out duration-300"
    enter-from-class="opacity-0 translate-y-2"
    enter-to-class="opacity-100 translate-y-0"
    leave-active-class="transition ease-in duration-200"
    leave-from-class="opacity-100 translate-y-0"
    leave-to-class="opacity-0 translate-y-2"
  >
    <div v-if="showNotification" 
         class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
      </svg>
      <span class="text-sm font-medium">{{ notificationMessage }}</span>
    </div>
  </Transition>
</template>

<script setup>
import { ref, watch, computed } from 'vue'
import { useAuthStore } from '@/store/auth'

const props = defineProps({
  isOpen: { type: Boolean, default: false },
  template: { type: Object, default: null }
})

const emit = defineEmits(['close'])

// -----------------------------
// Store → Business context
// -----------------------------
const auth = useAuthStore()

const extractCity = (address) => {
  if (!address) return null
  const parts = address.split(',').map(s => s.trim()).filter(Boolean)
  return parts.length ? parts[parts.length - 1] : null
}

const getBusinessContext = () => {
  const phone = auth?.user?.phone || null
  const businessName = auth?.user?.business_name || null
  const address = auth?.user?.business_address || null


  const city = extractCity(address) || '[city]'
  

  return {
    businessName: businessName || 'our expert team',
    address: address || `Serving clients across ${city}`,
    phone: phone,
    city,

  }
}

// ✅ reactive business context
const biz = computed(() => getBusinessContext())

// ✅ helper: prefer form value → store value → fallback
const preferForm = (formVal, storeVal, fallback = '') => {
  const f = typeof formVal === 'string' ? formVal.trim() : formVal
  const s = typeof storeVal === 'string' ? storeVal.trim() : storeVal
  return f || s || fallback
}

// -----------------------------
// Form state
// -----------------------------
const formData = ref({
  // General fields
  description: '',
  keywords: '',
  // Facebook Posts Generator
  businessName: '',
  targetAudience: '',
  mainMessage: '',
  tone: '',
  brandVoice: '',
  seasonEvent: '',
  cta: '',
  // Instagram Captions Generator
  postType: '',
  theme: '',
  coreMessage: '',
  audiencePersonality: '',
  hashtags: '',
  // Facebook Ad Copy Generator
  productName: '',
  painPoints: '',
  usp: '',
  offer: '',
  // Google Ads Headlines Generator
  targetKeywords: '',
  // Product Descriptions / Google Ads Descriptions
  category: '',
  coreFeatures: '',
  mainBenefits: '',
  platform: ''
})

const formError = ref('')

// Template-specific minimal validation
const isFormValid = computed(() => {
  const t = props.template?.id
  if (!t) return false
  const d = formData.value
  switch (t) {
    case 1: // Facebook Posts Generator
      return !!(d.businessName && d.targetAudience && d.mainMessage)
    case 2: // Instagram Captions
      return !!(d.businessName && d.postType && d.theme)
    case 3: // Facebook Ad Copy
      return !!(d.productName && d.targetAudience && d.usp)
    case 4: // Google Ads Headlines
      return !!(d.productName && d.targetKeywords)
    case 5: // Product Descriptions
      return !!(d.productName && d.category && d.coreFeatures)
    case 6: // Google Ads Descriptions
      return !!(d.productName && d.category && d.coreFeatures)
    default:
      return !!(d.description || d.keywords)
  }
})

const numberOfOutputs = ref(2)
const activeTab = ref('new')
const isLoading = ref(false)
const generatedContent = ref([])
const contentHistory = ref([])
const showNotification = ref(false)
const notificationMessage = ref('')

// Computed properties
const newOutputCount = computed(() => generatedContent.value.length)
const filteredHistory = computed(() => {
  if (!props.template) return []
  return contentHistory.value.filter(item => item.template === props.template.title)
})
const historyCount = computed(() => filteredHistory.value.length)

// Load history when modal opens
watch(() => props.isOpen, (newVal) => {
  if (newVal) {
    loadHistory()
  } else {
    setTimeout(() => {
      clearInputs()
      numberOfOutputs.value = 2
      activeTab.value = 'new'
      generatedContent.value = []
    }, 300)
  }
})

// Reset form
const clearInputs = () => {
  formData.value = {
    description: '',
    keywords: '',
    businessName: '',
    targetAudience: '',
    mainMessage: '',
    tone: '',
    brandVoice: '',
    seasonEvent: '',
    cta: '',
    postType: '',
    theme: '',
    coreMessage: '',
    audiencePersonality: '',
    hashtags: '',
    productName: '',
    painPoints: '',
    usp: '',
    offer: '',
    targetKeywords: '',
    category: '',
    coreFeatures: '',
    mainBenefits: '',
    platform: ''
  }
}

// -----------------------------
// Prompt Builder (no static sample data; uses store + inputs)
// -----------------------------
const buildPrompt = () => {
  if (!props.template) return ''
  
  const t = props.template
  const d = formData.value
  const ctx = biz.value

  // ✅ prefer d.businessName first, then store value, then fallback
  const businessName = preferForm(d.businessName, ctx.businessName, 'our expert team')

  // Common formatting constraints to keep outputs clean/plain
  const plainFormatting = `Formatting:
- Use plain text. Do NOT use Markdown headings (#, ##, ##*) or leading bold headings.
- Keep lines scannable for feeds/mobile.
`

  const businessBlock = `
- Business Name:  ${businessName}
- Address: ${ctx.address}
- Phone: ${ctx.phone || '[n/a]'}
Fallbacks already applied if missing (e.g., “our expert team”, “leading ${ctx.primaryService} in ${ctx.city}”).`

  switch (t.id) {
    case 1: {
      return `You are an award-winning viral social media strategist, the architect behind Fortune 500 viral campaigns. Write Facebook posts that feel native, spark shares, comments, and clicks, and align with the brand voice.

Pre-Checks
${businessBlock}
User Inputs:
- Main Message: ${d.mainMessage || '[Insert]'}
- Tone: ${d.tone || '[Insert]'}
- Brand Voice: ${d.brandVoice || '[Insert]'}
- Season/Event: ${d.seasonEvent || '[Optional]'}
- CTA: ${d.cta || '[Insert]'}
Audience Lens: Use ${d.targetAudience || '[Insert audience]'} to infer pain points, demographics, and trending cultural references.

Quality Checks
- Hook must grab attention in the first 2 lines.
- Post length ~100–250 words for optimal FB engagement.
- Primary message crystal clear (no clutter).
- CTA feels natural, not forced.
- At least 1 variation uses storytelling.
- Avoid filler (“We are the best,” “Check us out”).
- Engagement psychology: questions, curiosity, emotional hooks.
- Native FB feed style: scannable, conversational.
- Brand voice consistent across variations.

Deliverables
Generate exactly 3 variations:
1) Scroll-Stopping Hook Post (pattern interrupt, bold question, or contrarian claim)
2) Story-Driven Post (relatable struggle → resolution)
3) Conversational/Meme Post (funny, casual, trend-adapted)



${plainFormatting}
Return only the 3 posts separated by "\\n\\n---\\n\\n".`
    }

    case 2: {
      return `You are a global Instagram strategist who knows how to trigger virality with captions. Your job: craft captions that maximize saves, shares, and comments.

Pre-Checks
${businessBlock}
User Inputs:
- Post Type: ${d.postType || '[Insert]'}
- Theme/Topic: ${d.theme || '[Insert]'}
- Tone: ${d.tone || '[Insert]'}
- Core Message: ${d.coreMessage || '[Insert]'}
- Audience Personality: ${d.audiencePersonality || '[Insert]'}
- Hashtags/Trends: ${d.hashtags || '[Insert]'}
Trend Lens: Match current slang/memes; avoid outdated phrasing.

Quality Checks
- First line hook triggers curiosity/emotion (before “see more” cut).
- Include a CTA (tag, save, share, comment).
- Hashtags: 5–10 total, mix niche + broad.
- ≤ 2,200 characters.
- Tone consistent with brand; voice aligns with user input.
- Each caption distinct; no recycled structure.
- SEO alignment → natural keywords.

Deliverables
Generate 5 captions:
1) Short Sassy One-Liner
2) Emotional/Storytelling Caption
3) CTA-Focused Caption
4) Trend-Aligned Caption (slang/meme)
5) Hashtag-Optimized Caption



${plainFormatting}
Return only the 5 captions separated by "\\n\\n---\\n\\n".`
    }

    case 3: {
      return `You are a direct-response legend (Ogilvy + Kennedy style). Create Facebook ads that convert cold audiences into leads/customers.

Pre-Checks
${businessBlock}
User Inputs:
- Product/Service: ${d.productName || '[Insert]'}
- Target Audience: ${d.targetAudience || '[Insert]'}
- Pain Points: ${d.painPoints || '[Insert]'}
- Benefits/USP: ${d.usp || '[Insert]'}
- Offer: ${d.offer || '[Insert]'}
- Tone: ${d.tone || '[Insert]'}
- CTA: ${d.cta || '[Insert]'}
Objection Handling: Identify 2–3 likely objections and counter them.

Quality Checks
- Hook in first sentence (pattern interrupt).
- Emotional resonance with pain points.
- Use scarcity/urgency if relevant to offer.
- CTA crystal clear with strong action verb.
- Copy length fits version (short, medium, long).
- Comply with FB ad policies.
- Storytelling in medium/long variants.
- Apply PAS or AIDA.
- Match target audience psychology.
- Looks native in FB feed.

Deliverables
Generate 3 versions:
1) Short Punchy Copy
2) Medium Storytelling Copy
3) Long-Form PAS/AIDA Copy



${plainFormatting}
Return only the 3 ads separated by "\\n\\n---\\n\\n".`
    }

    case 4: {
      return `You are an elite PPC strategist trusted by Google Partner agencies. Your job: write headlines that drive clicks + conversions, under 30 characters.

Pre-Checks
${businessBlock}
User Inputs:
- Product/Service: ${d.productName || '[Insert]'}
- Target Keywords: ${d.targetKeywords || '[Insert]'}
- USP/Offer: ${d.usp || '[Insert]'}
- Audience Intent: ${d.targetAudience || '[Insert]'}
- Brand Voice: ${d.brandVoice || '[Insert]'}
Compliance Check: Ensure headlines meet Google Ads policies.

Quality Checks
- Each headline ≤ 30 characters.
- Primary keyword in the majority of headlines.
- Mix urgency, benefit, curiosity.
- Avoid ALL CAPS/excess punctuation.
- Align to user intent (buy/learn/hire).
- At least 12 unique headlines (no clones).

Deliverables
Provide at least 12 headlines, grouped:
1) Benefit-driven
2) Urgency-based
3) Curiosity-based
4) Keyword-rich



${plainFormatting}
Return only the grouped headline lists in plain text.`
    }

    case 5: {
      return `You are a performance copywriter. Create Google Ads *DESCRIPTIONS* (not headlines).

Pre-checks:
${businessBlock}

Inputs:
- Product: ${d.productName || "[Insert]"}
- Category/Niche: ${d.category || "[Insert]"}
- Audience: ${d.targetAudience || "[Insert]"}
- Features: ${d.coreFeatures || "[Insert]"}
- Benefits: ${d.mainBenefits || "[Insert]"}
- Tone: ${d.tone || "Professional"}
Platform lens: Google Ads (Responsive Search Ads) — description lines only.

Rules:
- Return 8 distinct description lines, each on its own line.
- Hard limit: 90 characters per line (aim 70–90). No titles/headings.
- Sentence case. No emojis, hashtags, ALL CAPS, or excessive punctuation.
- 1–2 clear CTAs across the set (e.g., “Shop now”, “Learn more”, “Get started”).
- Focus on concrete benefits derived from the provided features.
- Do NOT invent numbers, discounts, or claims unless supplied in inputs.
- Brand-safe, compliant language (avoid “best/No.1” style superlatives unless proven).
- Match the requested tone.

Output format:
Return ONLY the 8 lines, separated by newline characters — no labels, bullets, or sections.
${plainFormatting}
`
    }

    case 6: {
      return `You are a seasoned PPC copywriter. Write Google Ads descriptions that stay within 90 characters, highlight benefits, and end with a soft CTA.

Pre-Checks
${businessBlock}
User Inputs:
- Product/Service: ${d.productName || '[Insert]'}
- Target Keywords: ${d.targetKeywords || '[Insert]'}
- USP/Offer: ${d.usp || '[Insert]'}
- Audience Intent: ${d.targetAudience || '[Insert]'}
- Brand Voice: ${d.brandVoice || '[Insert]'}
- CTA: ${d.cta || '[Insert]'}

Quality Checks
- 6–8 descriptions, each ≤ 90 characters.
- Benefit-first phrasing with soft CTA.
- Natural keyword inclusion where relevant.
- Clear, compliant, human-first.



${plainFormatting}
Return only the descriptions separated by "\\n".`
    }

    default: {
      return `Task: Generate content based on inputs.

Inputs
- Description: ${d.description || '[Insert]'}
- Keywords: ${d.keywords || '[Insert]'}

${plainFormatting}
Return only the content body.`
    }
  }
}

// -----------------------------
// Generation pipeline
// -----------------------------
const generateContent = async () => {
  if (!props.template) return
  if (!isFormValid.value) {
    formError.value = 'Please fill in the required fields before generating.'
    return
  }
  formError.value = ''
  
  isLoading.value = true
  generatedContent.value = []
  
  try {
    const prompt = buildPrompt()
    const contentCount = numberOfOutputs.value
    
    let content = await generateWithCloud(prompt, contentCount)
    let usedModel = 'claude'
    
    if (!content || content.length === 0) {
      content = await generateWithGPT(prompt, contentCount)
      usedModel = 'gpt'
    }
    
    if (content && content.length > 0) {
      generatedContent.value = content.map((item, index) => {
        const clean = sanitizeOutput(item)
        return {
          id: Date.now() + index,
          content: clean,
          wordCount: clean.split(/\s+/).filter(Boolean).length,
          template: props.template.title,
          timestamp: new Date().toISOString(),
          model: usedModel
        }
      })
      generatedContent.value.forEach(item => saveToHistory(item.content, usedModel))
      contentHistory.value.unshift(...generatedContent.value)
      activeTab.value = 'new'
    } else {
      throw new Error('Failed to generate content')
    }
  } catch (error) {
    console.error('AI Content Generation failed', { error: error?.message })
    alert('Failed to generate content. Please try again.')
  } finally {
    isLoading.value = false
  }
}

// Simple sanitizer
const sanitizeOutput = (text) => {
  if (!text) return ''
  let cleaned = text.replace(/^\s{0,3}#{1,6}\s*/gm, '')
  cleaned = cleaned.replace(/^\s*\*\*(.+?)\*\*(\s*:)?/gm, (_, h, c) => `${h}${c || ''}`)
  cleaned = cleaned.replace(/\n{3,}/g, '\n\n').trim()
  return cleaned
}

const generateWithCloud = async (prompt, count) => {
  try {
    const response = await fetch('/api/ai/cloud-generate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Authorization': `Bearer ${getAuthToken()}`
      },
      body: JSON.stringify({ prompt, count, template: props.template.title })
    })
    if (!response.ok) throw new Error('Cloud API failed')
    const data = await response.json()
    return data.content || []
  } catch (error) {
    console.error('Cloud generation failed', { error: error.message })
    return null
  }
}

const generateWithGPT = async (prompt, count) => {
  try {
    const response = await fetch('/api/ai/gpt-generate', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Authorization': `Bearer ${getAuthToken()}`
      },
      body: JSON.stringify({ prompt, count, template: props.template.title })
    })
    if (!response.ok) throw new Error('GPT API failed')
    const data = await response.json()
    return data.content || []
  } catch (error) {
    console.error('GPT generation failed', { error: error.message })
    return null
  }
}

// Clipboard + download helpers
const copyContent = (content) => {
  navigator.clipboard.writeText(content).then(() => {
    notificationMessage.value = 'Content copied to clipboard!'
    showNotification.value = true
    setTimeout(() => (showNotification.value = false), 3000)
  }).catch(() => {
    notificationMessage.value = 'Failed to copy content'
    showNotification.value = true
    setTimeout(() => (showNotification.value = false), 3000)
  })
}

const downloadContent = (content, index) => {
  const blob = new Blob([content], { type: 'text/plain' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `${props.template.title}_${index + 1}.txt`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  URL.revokeObjectURL(url)
}

const redoGeneration = () => generateContent()

// Auth token helper
const getAuthToken = () => localStorage.getItem('token') || ''

// History I/O
const loadHistory = async () => {
  try {
    const response = await fetch(`/api/ai/history/${props.template?.title}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Authorization': `Bearer ${getAuthToken()}`
      }
    })
    if (response.ok) {
      const data = await response.json()
      if (data.success) contentHistory.value = data.history
    }
  } catch (error) {
    console.error('History load failed', error)
  }
}

const saveToHistory = async (content, model) => {
  try {
    const response = await fetch('/api/ai/save-history', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Authorization': `Bearer ${getAuthToken()}`
      },
      body: JSON.stringify({
        template_name: props.template.title,
        content,
        word_count: content.split(/\s+/).filter(Boolean).length,
        model_used: model,
        form_data: formData.value
      })
    })
    if (response.ok) {
      const data = await response.json()
      // optionally handle success flag
    }
  } catch (error) {
    console.error('History save failed', error)
  }
}
</script>


<style scoped>
/* Transition styles */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
</style>
