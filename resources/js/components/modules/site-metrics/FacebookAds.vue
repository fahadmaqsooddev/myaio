<template>
    <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5">
    <template #header>
      <SiteMetricsSearch
        v-model:domain="apiData.searchForm.domain"
        v-model:country="apiData.searchForm.country"
        :consumed="apiData.searchForm.used"
        :total="apiData.searchForm.quota"
        @search="handleSearch"
        :input-editable="false"
      />
    </template>
    <template #content>
      <div class="max-w-screen-2xl mx-auto flex flex-col gap-6 -mt-10">
        <!-- Results count -->
        <div class="text-gray-300 text-sm mb-4">Ads: {{ apiData.ads.length }}</div>
        <!-- Ad Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 mb-8">
          <div v-for="ad in apiData.ads" :key="ad.id" class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 flex flex-col h-[360px]">
            <!-- Status and Date -->
            <div class="flex items-center text-xs mb-3">
              <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                Active
              </span>
              <span class="ml-2 text-gray-500">
                Started running on {{ ad.date }}
              </span>
            </div>
            
            <!-- Platforms -->
            <div class="text-xs text-gray-500 mb-2">Platforms</div>
            
            <!-- Sponsored Label -->
            <div class="text-xs text-gray-500 mb-3">Sponsored</div>
            
            <!-- Creative Placeholder -->
            <div class="flex-1 mb-4">
              <div v-if="ad.image" class="w-full h-32 bg-gray-100 rounded flex items-center justify-center overflow-hidden relative">
                <img 
                  :src="ad.image" 
                  :alt="ad.title" 
                  class="w-full h-full object-cover"
                  @error="$event.target.style.display = 'none'; $event.target.nextElementSibling.style.display = 'flex'"
                />
                <div class="text-gray-400 text-sm flex items-center justify-center" style="display: none;">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  Creative
                </div>
              </div>
              <div v-else-if="ad.video" class="w-full h-32 bg-gray-100 rounded flex items-center justify-center overflow-hidden">
                <video class="w-full h-full object-cover" muted>
                  <source :src="ad.video" type="video/mp4" />
                </video>
              </div>
              <div v-else class="w-full h-32 bg-gray-100 rounded flex items-center justify-center">
                <div class="text-gray-400 text-sm flex items-center justify-center">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2z" />
                  </svg>
                  Creative
                </div>
              </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-auto">
              <div class="text-xs text-gray-500 truncate mb-2">{{ ad.url }}</div>
              <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500 truncate flex-1 mr-2">{{ ad.cardFooter }}</span>
                <button class="bg-gray-200 text-gray-700 px-3 py-1.5 rounded text-xs font-medium hover:bg-gray-300 transition-colors whitespace-nowrap">
                  Learn more
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { reactive } from 'vue'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from './SiteMetricsSearch.vue'

const apiData=reactive({
  searchForm:{
    domain : "podium",
    country : {name: 'Algeria', iso2: 'DZ', dialCode: '+213', flag: '🇩🇿'},
    domainTypeOptions:['Domain', 'Subdomain', 'URL', 'Prefix'],
    domainType:"Domain",
    used : 122,
    quota : 500,
  },
  ads: [
  {
    id: 1,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "Aliens, Empires, and One Big Reckoning.",
    description: "A fast-paced sci-fi thrill ride.",
    url: "podiumentertainment.com",
    cardFooter: "Aliens, Empires, and One Big Reckoning.",
    button: "Learn more",
    image: "https://images.unsplash.com/photo-1534447677768-be436bb09401?w=400&h=200&fit=crop"
  },
  {
    id: 2,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "LIRPG power unleashed. War begins.",
    description: "Randisly's power is unshackled. The Nexus tremble as ancient secrets and Nether forces threaten everything. A LIRPG epic continues.",
    url: "podiumentertainment.com",
    cardFooter: "LIRPG power unleashed. War begins.",
    button: "Learn more",
    image: "https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=200&fit=crop"
  },
  {
    id: 3,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "LIRPG dungeon that breaks minds.",
    description: "This LIRPG tale follows Zeke, part demon, part god, all weapon—and rapidly losing what makes him human.",
    url: "podiumentertainment.com",
    cardFooter: "LIRPG dungeon that breaks minds.",
    button: "Learn more",
    image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=200&fit=crop"
  },
  {
    id: 4,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "She's theirs—and the killer's next target.",
    description: "She's hunting a killer—and falling harder for the four men once assigned to watch her. Secrets, spice, an obsession collide in this dark romance.",
    url: "podiumentertainment.com",
    cardFooter: "She's theirs—and the killer's next target.",
    button: "Learn more",
    image: "https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=200&fit=crop"
  },
  {
    id: 5,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "She's theirs—and the killer's next target.",
    description: "She's hunting a killer—and falling harder for the four men once assigned to watch her. Secrets, spice, an obsession collide in this dark romance.",
    url: "podiumentertainment.com",
    cardFooter: "She's theirs—and the killer's next target.",
    button: "Learn more",
    image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=200&fit=crop"
  },
  {
    id: 6,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "A",
    platformText: "",
    title: "Continue listening to more series 👉",
    description: "They thought Quinn was a joke, but now he's the punching line they'll never forget. Who's ready for payback? Listen now.",
    url: "",
    cardFooter: "",
    video: "https://www.w3schools.com/html/mov_bbb.mp4"
  },
  {
    id: 7,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "A",
    platformText: "",
    title: "Continue listening to more series 👉",
    description: "They thought Quinn was a joke, but now he's the punching line they'll never forget. Who's ready for payback? Listen now.",
    url: "",
    cardFooter: "",
    video: "https://www.w3schools.com/html/mov_bbb.mp4"
  },
  {
    id: 8,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "L",
    platformText: "Sponsored",
    title: "She loved him for seven years, married him, and got her t",
    description: "However, he adopted her sister fiesty accused of having an affair with his brother, her husband and the child as such, which they had called twelve. He was sent to have a premature delivery surgery. Her secret? The baby, not a mysterious stranger she met in the rain, but a mysterious stranger she met in the darkness. Vanessa clung to her window...",
    url: "",
    cardFooter: "",
    button: "",
    image: "https://images.unsplash.com/photo-1517841905240-472988babdf9?w=400&h=200&fit=crop"
  },
  {
    id: 9,
    active: false,
    date: "01 Jul 2025",
    platformIcon: "",
    platformText: "",
    title: "Enjoy Romance 👉Read More 👉",
    description: "She loved him for seven years, married him, and got her t",
    url: "",
    cardFooter: "",
    button: "",
    image: "https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=200&fit=crop"
  },
  {
    id: 10,
    active: true,
    date: "01 Jul 2025",
    platformIcon: "L",
    platformText: "Sponsored",
    title: "She loved him for seven years, married him, and got her t",
    description: "However, he adopted her sister fiesty accused of having an affair with his brother, her husband and the child as such, which they had called twelve. He was sent to have a premature delivery surgery. Her secret? The baby, not a mysterious stranger she met in the rain, but a mysterious stranger she met in the darkness. Vanessa clung to her window...",
    url: "",
    cardFooter: "",
    button: "",
    image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=200&fit=crop"
  }
  ]
})

const handleSearch = ({ domain, country ,domainType}) => {
  console.log(domain,(domainType ?? apiData.searchForm.domainType),country )
}
</script>