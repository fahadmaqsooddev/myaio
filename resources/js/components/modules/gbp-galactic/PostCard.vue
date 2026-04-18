<template>
  <div
    class="bg-white rounded-2xl shadow px-4 py-4 flex flex-col w-full text-sm"
  >
    <!-- Top Row: Name/Address + Actions -->
    <div
      class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-2"
    >
      <!-- Left: Logo, Name, Address -->
      <div>
        <div class="flex items-center gap-2 mb-1">
          <!-- props.project.logo -->
          <img
            :src="props.project.logo"
            class="w-8 h-8 rounded-full object-contain bg-white border border-[#e5e7eb]"
            alt="Logo"
          />
          <!-- props.project.name -->
          <span class="font-bold text-base leading-tight cursor-pointer">{{
            props.project.name
          }}</span>
          <div class="-mt-1">
            <BaseHoverTooltip v-if="props.project.verified"> 
              <template #activator>
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M9 1.2L16.2 4.3V9.5C16.2 14.05 9 16.3 9 16.3C9 16.3 1.8 14.05 1.8 9.5V4.3L9 1.2Z" fill="#2979FF"/>
                  <path d="M6.6 8.2L8.3 10L11.4 6.9" stroke="white" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </template>
              <template #content>
                <div class="text-center">Verified</div>
              </template>
            </BaseHoverTooltip>

            <BaseHoverTooltip v-else>
              <template #activator>
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                  <polygon points="9,2.2 16,15.3 2,15.3" fill="#FDBA3B"/>
                  <rect x="8.4" y="7.1" width="1.2" height="3.6" rx="0.6" fill="white"/>
                  <rect x="8.4" y="12.2" width="1.2" height="1.2" rx="0.6" fill="white"/>
                </svg>
              </template>
              <template #content>
                <div class="w-80">This business is not verified. You may experience issues with GBP Optimizations and Posting.</div>
              </template>
            </BaseHoverTooltip>
          </div>
        </div>
        <div class="text-[#676a7b] text-sm leading-tight">
          {{ props.project.address }}
        </div>
      </div>
      <!-- Right: Actions -->
      <div class="flex gap-1 mt-2 md:mt-0">
        <button
          class="bg-white border border-[#d4d7de] px-3 md:px-4 py-2 rounded-lg text-base font-medium flex items-center gap-1 hover:bg-[#f4f6fa] whitespace-nowrap"
          @click="viewProject"
        >
          View project
          <svg width="18" height="18" fill="none">
            <path
              d="M6 9h6M9 6l3 3-3 3"
              stroke="#212121"
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </button>
        <BaseHoverTooltip tooltip-class="bottom-14">
          <template #activator>
            <button class="p-2 rounded hover:bg-[#f4f6fa]" @click="toogleBookmark">
              <BookMark :is-book-marked="props.project.isBookMarked"/>
            </button>
          </template>
          <template #content>
            <div class="w-56 text-center">{{props.project.isBookMarked ? 'Remove from Bookmark' :'Add to Bookmark'}}</div>
          </template>
        </BaseHoverTooltip>
        <div class="relative">
          <button class="p-2 rounded hover:bg-[#f4f6fa]" @click="isDisconnectOpen =!isDisconnectOpen">
            <svg width="25" height="25" fill="none">
              <circle cx="11" cy="6" r="1.5" fill="#212121" />
              <circle cx="11" cy="11" r="1.5" fill="#212121" />
              <circle cx="11" cy="16" r="1.5" fill="#212121" />
            </svg>
          </button>
          <button v-if="isDisconnectOpen"  class="absolute top-full -left-3/4 bg-white shadow px-3 py-1 whitespace-nowrap rounded" @click.stop="disconnectGBP">Disconnect GBP</button>
          </div>
      </div>
    </div>
    <!-- Main Stats Row -->
    <div class="flex flex-col sm:flex-row gap-3 md:gap-7 items-stretch mt-2">
      <!-- Map -->
      <CustomGoogleMap :is-interactable="false" :address="props.project.address" zoom="17"
      class="rounded-lg object-cover md:w-[145px] md:h-[95px] border border-[#ececef] mx-auto sm:mx-0 mb-3 sm:mb-0"/>
      <!-- Stats Grid -->
      <div
        class="flex-1 flex flex-wrap gap-x-5 gap-y-4 md:gap-x-10 md:gap-y-0 items-start"
      >
        <!-- GBP Score -->
        <div class="flex flex-col items-start">
          <span
            class="text-[#4E5156] text-xs mb-1 font-medium"
            >GBP Score</span
          >
          <div class="flex items-center gap-2">
            <CircularProgress 
              :score="props.project.gbpScore"
              score-color="#fb8c3b"
              background-color="#eee"
              :stroke-width="4"
              :size="23"
              svg-class="md:w-[48px] md:h-[48px]"
            />
            <span
              class="text-base font-semibold text-[#212121] cursor-pointer"
              >{{ props.project.gbpScore }}</span
            >
          </div>
        </div>
        <!-- Average Rank -->
        <div class="flex flex-col items-start min-w-[105px] md:min-w-[120px]">
          <span
            class="text-[#4E5156] text-xs mb-1 font-medium"
            >Average Rank</span
          >
          <div class="flex items-center gap-2 mb-1 text-[20px] md:text-[18px] font-semibold text-[#212121] cursor-pointer">
            <Button v-if= "props.project.keywords <= 0" class="text-white bg-[#3176D3] py-1 px-2 rounded-lg text-base">
              Add
            </Button>
            <span v-else-if="props.project.avgRank ==undefined || props.project.avgRank ==null || props.project.avgRank =='NR'" class="bg-red-50 py-1 px-2  rounded-lg flex items-center justify-center gap-1 text-base">
              <StatusDot color="red" bg-color="bg-red-50" :size="15"/>
              {{"NR"}}
            </span>
            <span v-else class="bg-green-50 py-1 px-2 rounded-lg flex items-center justify-center gap-1"><StatusDot color="green" bg-color="bg-green-50" :size="15"/>{{props.project.avgRank}}</span>
            <BaseHoverTooltip >
              <template #activator>
                <RefreshIcon size="15"/>
              </template>
              <template #content>
                Refresh
              </template>
            </BaseHoverTooltip>
          </div>
          <div class="text-xs text-[#4E5156] font-medium underline">
            Keywords:
            <span class="text-[#3176D3] cursor-pointer">{{
              props.project.keywords
            }}</span>
          </div>
        </div>
        <!-- Citation Score -->
        <div class="flex flex-col gap-1 items-start min-w-[85px] md:min-w-[110px]">
          <span
            class="text-[#4E5156] font-medium text-xs"
            >Citation Score</span
          >
          <div class="flex items-center gap-2">
            <CircularProgress 
              :score="props.project.citationScore"
              score-color="#e75b63"
              background-color="#eee"
              :stroke-width="4"
              :size="23"
            />
            <span
              class="text-base font-semibold text-[#212121] cursor-pointer"
              >{{ props.project.citationScore }}</span
            >
          </div>
          <div class="text-[#4E5156] text-xs font-medium underline">
            Citations:
            <span class="text-blue-700 cursor-pointer">{{
              props.project.citations
            }}</span>
          </div>
        </div>
        <!-- Rating -->
        <div class="flex flex-col items-start min-w-[68px] md:min-w-[85px]">
          <span
            class="text-[#4E5156] text-xs mb-1 font-medium"
            >Rating</span
          >
          <div class="flex items-center gap-1">
            <span class="text-base font-semibold text-[#212121] cursor-pointer">{{
              props.project.rating
            }}</span>
            <StarRatingDisplay :rating="props.project.rating"/>
          </div>
        </div>
        <!-- Reviews -->
        <div class="flex flex-col gap-1 items-start min-w-[68px] md:min-w-[85px]">
          <span
            class="text-[#4E5156] text-xs font-medium"
            >Reviews</span
          >
          <div class="text-base font-semibold text-[#212121] cursor-pointer">
            {{ props.project.reviews }}
          </div>
          <div v-if="props.project.unanswered > 0" class="text-[#4E5156] text-xs font-medium underline">
            Unanswered:
            <span class="text-blue-700 cursor-pointer">{{
              props.project.unanswered
            }}</span>
          </div>
        </div>
        <!-- Posts -->
        <div class="flex flex-col items-start min-w-[45px] md:min-w-[65px]">
          <span
            class="text-[#4E5156] text-xs mb-1 font-medium"
            >Posts</span
          >
          <div class="text-base font-semibold text-[#212121] cursor-pointer">
            {{ props.project.posts }}
          </div>
        </div>
        <!-- Pending Tasks -->
        <div class="flex flex-col items-start min-w-[95px] md:min-w-[110px]">
          <span
            class="text-[#4E5156] text-xs] mb-1 font-medium"
            >Pending Tasks</span
          >
          <div class="flex items-center gap-1">
            <svg
              width="20"
              height="20"
              md:width="22"
              md:height="22"
              fill="none"
              class="cursor-pointer"
            >
              <circle cx="10" cy="10" r="10" fill="#fef3c7" />
              <text x="8" y="15" font-size="14" fill="#eab308">!</text>
            </svg>
            <span
              class="text-base font-semibold text-[#212121] cursor-pointer"
              >{{ props.project.pendingTasks }}</span
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// import CircularProgress from '../../svg/circularProgress.vue';
import CustomGoogleMap from '../../common/CustomGoogleMap.vue';
import RefreshIcon from '../../svg/RefreshIcon.vue';
import StarRatingDisplay from '../../svg/StarRatingDisplay.vue';
import StatusDot from '../../svg/StatusDot.vue';
import BaseHoverTooltip from '../../common/BaseHoverTooltip.vue';
import BookMark from '../../svg/BookMark.vue';
import { ref,onMounted,onBeforeUnmount } from 'vue';
import { useRouter } from 'vue-router';


const props = defineProps({
  project: Object
});

const router = useRouter()
const viewProject = ()=>{
  router.push('/dashboard/gbp-galactic/overview')
}
const isDisconnectOpen =  ref(false)
const emit = defineEmits(['toggleBookmark','disconnect']);

const toogleBookmark = ()=>{  
  emit('toggleBookmark')
}
const disconnectGBP = ()=>{
  emit('disconnect')
  isDisconnectOpen.value=false
}
const handleClickOutside = (e) => {
  if (isDisconnectOpen.value && !e.target.closest('.relative')) isDisconnectOpen.value = false
}
onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
  document.body.style.overflow = ''
})

</script>
<style scoped>
.tooltip-arrow {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  bottom: -11.5px;
  width: 0;
  height: 0;
  content: '';
  display: block;
}
.group div{
  display: none;
}
.group:hover div{
  display: block;
}
</style>