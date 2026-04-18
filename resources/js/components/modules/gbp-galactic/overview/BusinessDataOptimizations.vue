<template>
  <div class="flex flex-col gap-3">
    <!-- Header -->
    <div class="flex gap-2 items-center flex-wrap">
    <div class="text-base font-bold whitespace-nowrap">Business Data Optimizations</div>
    <BaseHoverTooltip>
      <template #activator>
        <button @click="refreshOptimizationTip" class="text-[rgb(45,108,202)] flex gap-1 items-center text-sm">
          <RefreshIcon :size="15"/>
          <span class="whitespace-nowrap">Refresh Optimization Tips</span>
          <div class="bg-[rgb(78,81,86)] text-white px-2 py-0.5 font-medium rounded-3xl">Beta</div>
        </button>
      </template>
      <template #content>
        <div class="w-60 text-center">{{ busiessInfo.actions.refreshOptimizationTips.tooltip }}: {{ timeAgoFromDate(busiessInfo.actions.refreshOptimizationTips.lastRefreshedAt) }}</div>
      </template>
    </BaseHoverTooltip>

    <BaseHoverTooltip>
      <template #activator>
        <button @click="pullLatestData" class="text-[rgb(45,108,202)] flex gap-1 items-center text-sm">
          <RefreshIcon :size="15"/>
          <span class="whitespace-nowrap">Pull Latest Data</span>
        </button>
      </template>
      <template #content>
        <div class="w-60 text-center">{{ busiessInfo.actions.pullLatestData.tooltip }}: {{ timeAgoFromDate(busiessInfo.actions.pullLatestData.lastPulledAt) }}</div>
      </template>
    </BaseHoverTooltip>

    <BaseHoverTooltip :tooltip-class="'bottom-12'">
      <template #activator>
        <button @click="deployChanges" class="flex gap-1 items-center text-sm bg-[rgb(42,193,85)] px-3 py-2 rounded-md text-white font-medium" >
          <svg class="w-3" aria-hidden="true" focusable="false" data-prefix="far" data-icon="code-pull-request" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="currentColor"><path fill="currentColor" d="M305.8 2.1C314.4 5.9 320 14.5 320 24l0 48 16 0c66.3 0 120 53.7 120 120l0 163.7c32.5 10.2 56 40.5 56 76.3c0 44.2-35.8 80-80 80s-80-35.8-80-80c0-35.8 23.5-66.1 56-76.3L408 192c0-39.8-32.2-72-72-72l-16 0 0 48c0 9.5-5.6 18.1-14.2 21.9s-18.8 2.3-25.8-4.1l-80-72c-5.1-4.6-7.9-11-7.9-17.8s2.9-13.3 7.9-17.8l80-72c7-6.3 17.2-7.9 25.8-4.1zM112 80A32 32 0 1 0 48 80a32 32 0 1 0 64 0zm-8 76.3l0 199.3c32.5 10.2 56 40.5 56 76.3c0 44.2-35.8 80-80 80s-80-35.8-80-80c0-35.8 23.5-66.1 56-76.3l0-199.3C23.5 146.1 0 115.8 0 80C0 35.8 35.8 0 80 0s80 35.8 80 80c0 35.8-23.5 66.1-56 76.3zM112 432a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm320 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
          <span class="whitespace-nowrap">Deploy all changes</span>
        </button>
      </template>
      <template #content>
        <div >
          <div v-if="!busiessInfo.actions.deployAllChanges.deployPendingChanges.length" class="px-2">no Changes</div>
          <div v-else>
            <ul style="list-style-type: disc; list-style-position: inside;">
              <li v-for="changes in busiessInfo.actions.deployAllChanges.deployPendingChanges" >{{  Object.keys(changes)[0] }}</li>
            </ul>
          </div>
        </div>
      </template>
    </BaseHoverTooltip>
    </div>
    <div class="font-medium text-xs flex gap-2.5 items-center">
      <div class="text-[#444]">GBP Profile Completion</div>
      <div class="h-1.5 w-full rounded-md overflow-hidden progress" :style="{ '--p': profileScore }"></div>
      <div class="text-black">{{ profileScore }}/100%</div>
    </div>
    <div class="flex-1 bg-white rounded-2xl shadow-none px-2">
      <!-- Images Row -->
      <div class="grid grid-cols-[100px,8fr,0.5fr] items-start gap-x-4  relative hover:bg-[#2D6CCA]/10 px-4 py-3 rounded-lg group">
        <div class="flex gap-1 items-center">
          <svg aria-hidden="true" focusable="false" data-prefix="fal" data-icon="image" class="w-3" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path fill="currentColor" d="M64 64C46.3 64 32 78.3 32 96l0 233.4 67.7-67.7c15.6-15.6 40.9-15.6 56.6 0L224 329.4 355.7 197.7c15.6-15.6 40.9-15.6 56.6 0L480 265.4 480 96c0-17.7-14.3-32-32-32L64 64zM32 374.6L32 416c0 17.7 14.3 32 32 32l41.4 0 96-96-67.7-67.7c-3.1-3.1-8.2-3.1-11.3 0L32 374.6zM389.7 220.3c-3.1-3.1-8.2-3.1-11.3 0L150.6 448 448 448c17.7 0 32-14.3 32-32l0-105.4-90.3-90.3zM0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zm160 48a16 16 0 1 0 -32 0 16 16 0 1 0 32 0zm-64 0a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"></path>
          </svg>
          <div class="font-medium text-sm">Media</div>
        </div>
        <div class="flex flex-col gap-1">
          <div class="flex gap-1">
            <StatusIcon :is-complete="busiessInfo.media.length > 0" />
            <div class="text-xs font-semibold">{{ busiessInfo.media.length }} images</div>
          </div>
          <div class="flex items-center gap-2 flex-wrap">
            <img v-for="(img, i) in busiessInfo.media" :key="i" :src="img" class="w-11 h-11 rounded-md object-cover border border-gray-200 cursor-pointer" @click="handleSelectImage(img)"/>
          </div>
        </div>
        <button class="flex opacity-0  items-center text-[#2D6CCA] group-hover:opacity-100" @click="editImage">
          <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pen" class="w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="currentColor" style="margin-right: 6px;"><path fill="currentColor" d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z"></path></svg>
          Edit
        </button>
      </div>


      <!-- Data Table -->
      <!-- <div class="divide-y divide-gray-200 text-[15px]">
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Name</span>
          <span class="text-gray-900 flex-1">MY AIO</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Description</span>
          <span class="text-gray-900 flex-1">Your all-in-one, top-rated marketing solution &amp; Business management Solution which delivers data-driven insights with AI precision.</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Category</span>
          <span class="text-gray-900 flex-1">Software company</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Services</span>
          <span class="text-gray-900 flex-1">Add Services</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Attributes</span>
          <span class="text-gray-900 flex-1 flex flex-wrap gap-1">
            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-0.5 rounded">English Spoken</span>
            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-0.5 rounded">Spanish Spoken</span>
            <span class="ml-2 text-gray-700 text-xs">Has Onsite Services</span>
            <span class="ml-2 text-gray-700 text-xs">Has Restroom Unisex</span>
            <span class="ml-2 text-gray-700 text-xs">Offers Online Appointments</span>
          </span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Address</span>
          <span class="text-gray-900 flex-1">633 W 5th St, Floor 26, Los Angeles, CA, 90071-2005, United States</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Opening Date</span>
          <span class="text-gray-900 flex-1">Open</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Open hours</span>
          <span class="text-gray-900 flex-1">
            <pre class="bg-transparent text-[13px] leading-tight font-mono whitespace-pre-wrap">
Monday      09:30 AM - 05:30 PM
Tuesday     09:30 AM - 05:30 PM
Wednesday   09:30 AM - 05:30 PM
Thursday    09:30 AM - 05:30 PM
Friday      09:30 AM - 02:30 PM
Saturday    Closed
Sunday      Closed
            </pre>
          </span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Booking link</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add Booking link</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Website URL</span>
          <a href="https://myaio.com/" class="text-blue-500 underline flex-1" target="_blank">https://myaio.com/</a>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Phone number</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add Phone number</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Instagram URL</span>
          <a href="https://www.instagram.com/getmyaio/" class="text-blue-500 underline flex-1" target="_blank">https://www.instagram.com/getmyaio/</a>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">YouTube URL</span>
          <a href="https://www.youtube.com/@getmyaio" class="text-blue-500 underline flex-1" target="_blank">https://www.youtube.com/@getmyaio</a>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">LinkedIn URL</span>
          <a href="https://www.linkedin.com/company/my-aio/" class="text-blue-500 underline flex-1" target="_blank">https://www.linkedin.com/company/my-aio/</a>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Facebook URL</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add Facebook URL</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Twitter URL</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add Twitter URL</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">TikTok URL</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add TikTok URL</span>
        </div>
        <div class="flex items-start py-3">
          <span class="font-semibold w-[120px] text-gray-700">Pinterest URL</span>
          <span class="text-blue-500 underline flex-1 cursor-pointer">Add Pinterest URL</span>
        </div>
      </div> -->
    </div>
    <ImageViewerModal v-model="selectedImage"/>
  </div>
  
</template>
  
<script setup>
import { computed, defineComponent, watch } from 'vue';
import BaseHoverTooltip from '../../../common/BaseHoverTooltip.vue';
import StarRatingDisplay from '../../../svg/StarRatingDisplay.vue';
import RefreshIcon from '../../../svg/RefreshIcon.vue';
import { ref } from 'vue';
import ImageViewerModal from './ImageViewerModal.vue';
import { reactive } from 'vue';
const props = defineProps({
  modelValue:{
    type:Object,
    required:true
  }
})
const busiessInfo = reactive({})

watch(()=>props.modelValue,(val)=>{
  Object.assign(busiessInfo,val)
},{immediate:true,deep:true})

const selectedImage = ref(null)

const emit = defineEmits(['deployChanges','pullLatestData','refreshOptimizationTip'])

const deployChanges = ()=>{
  emit("deployChanges")
}
const pullLatestData = ()=>{
  emit("pullLatestData")
}
const refreshOptimizationTip = ()=>{
  emit("refreshOptimizationTip")
}

const handleSelectImage = (img)=>{
  selectedImage.value = img
}
const editImage = ()=>{

}
const profileScore = computed(()=>{
  let score = 0;
  let totalScore = 180
  if(props.modelValue.media.length>0) score+=10
  if(props.modelValue.name) score+=10
  if(props.modelValue.description) score+=10
  if(props.modelValue.category) score+=10
  if(props.modelValue.services.length>0) score+=10
  if(props.modelValue.attributes) score+=10
  if(props.modelValue.address) score+=10
  if(props.modelValue.openingDate) score+=10

  if(props.modelValue.specialHours) score+=10
  if(props.modelValue.bookingLink) score+=10
  if(props.modelValue.websiteURL) score+=10
  if(props.modelValue.socialLinks.instagram) score+=10
  if(props.modelValue.socialLinks.youtube) score+=10
  if(props.modelValue.socialLinks.linkedin) score+=10
  if(props.modelValue.socialLinks.facebook) score+=10
  if(props.modelValue.socialLinks.twitter) score+=10
  if(props.modelValue.socialLinks.tiktok) score+=10
  if(props.modelValue.socialLinks.pinterest) score+=10
  return Math.round(score/totalScore*100)
})

const timeAgoFromDate = (dateString) => {
  if(!dateString) return "Never"
  const givenDate = new Date(dateString);
  const today = new Date();

  const diffMs = today - givenDate;

  const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
  const diffMonths = Math.floor(diffDays / 30); // Approximate month length
  const diffYears = Math.floor(diffDays / 365); // Approximate year length

  if (diffDays < 30) {
    return `${diffDays} day${diffDays !== 1 ? 's' : ''} ago`;
  } else if (diffMonths < 12) {
    return `${diffMonths} month${diffMonths !== 1 ? 's' : ''} ago`;
  } else {
    return `${diffYears} year${diffYears !== 1 ? 's' : ''} ago`;
  }
}

const StatusIcon = defineComponent({
  name: 'StatusIcon',
  props: {
    isComplete: { type: Boolean, required: true }
  },
  template: `
  <span>
    <svg v-if="isComplete" aria-hidden="true" focusable="false" data-prefix="fad" data-icon="circle-check" class="w-4 text-[rgb(42,193,85)]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="currentColor"><g class="fa-duotone-group">
      <path class="fa-secondary opacity-40" fill="currentColor" d="M0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zm136 0c0-6.1 2.3-12.3 7-17c9.4-9.4 24.6-9.4 33.9 0l47 47c37-37 74-74 111-111c4.7-4.7 10.8-7 17-7s12.3 2.3 17 7c2.3 2.3 4.1 5 5.3 7.9c.6 1.5 1 2.9 1.3 4.4c.2 1.1 .3 2.2 .3 2.2c.1 1.2 .1 1.2 .1 2.5c-.1 1.5-.1 1.9-.1 2.3c-.1 .7-.2 1.5-.3 2.2c-.3 1.5-.7 3-1.3 4.4c-1.2 2.9-2.9 5.6-5.3 7.9c-42.7 42.7-85.3 85.3-128 128c-4.7 4.7-10.8 7-17 7s-12.3-2.3-17-7c-21.3-21.3-42.7-42.7-64-64c-4.7-4.7-7-10.8-7-17z"></path>
      <path class="fa-primary" fill="currentColor" d="M369 175c9.4 9.4 9.4 24.6 0 33.9L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0z"></path></g>
    </svg>
    <svg v-else aria-hidden="true" focusable="false" data-prefix="fad" data-icon="circle-exclamation" class="w-4 text-[#f44343]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" color="currentColor"><g class="fa-duotone-group">
      <path class="fa-secondary opacity-40" fill="currentColor" d="M0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zm288 96a32 32 0 1 1 -64 0 32 32 0 1 1 64 0zM232 152c0-13.3 10.7-24 24-24s24 10.7 24 24l0 112c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-112z"></path>
      <path class="fa-primary" fill="currentColor" d="M280 152c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112zM256 384a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></g>
    </svg>
  </span>
  `
})
</script>
  
<style scoped>
 .progress{
  position: relative;
  background: linear-gradient(to right, red, yellow);
}
.progress::after{
  content: "";
  position: absolute;
  top: 0;
  bottom: 0;
  left: calc(var(--p, 0) * 1%);                  
  width: calc(100% - (var(--p, 0) * 1%));
  background: #e5e5e5;
}

</style>
  