<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Templates</h2>

      <div class="flex items-center space-x-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="openCreateModal">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Create Template
        </button>
        <div class="flex items-center space-x-2">
          <button class="text-gray-400 hover:text-gray-600">👍</button>
          <button class="text-gray-400 hover:text-gray-600">👎</button>
          <button class="text-gray-400 hover:text-gray-600">?</button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div v-for="template in templates" :key="template.id"
           class="bg-white rounded-lg shadow-md border border-gray-200 p-4 relative flex flex-col justify-between cursor-pointer hover:shadow-lg transition-shadow duration-200"
           @click="handleCardClick(template)"> <div>
          <h3 class="font-semibold text-gray-900 mb-2">{{ template.title }}</h3>
          <p class="text-gray-600 text-sm mb-4 line-clamp-4" v-html="template.content"></p>
        </div>
        <div class="flex items-center justify-between mt-auto">
          <span class="text-blue-600 text-xs font-medium">{{ template.tag }}</span>
          <div class="relative" @click.stop> <button @click="toggleDropdown(template.id)" class="text-gray-500 hover:text-gray-700 focus:outline-none">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z"></path>
              </svg>
            </button>
            <div v-if="activeDropdown === template.id" @click.away="activeDropdown = null" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10">
              <a href="#" @click.prevent="deleteTemplate(template.id)" class="block px-4 py-2 text-sm text-red-700 hover:bg-red-100">Delete</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <CreateTemplateModal
    v-model="showCreateModal"
    :initial-data="templateToEdit"
    :is-editing="isEditingTemplate"
    @create-template="handleTemplateSave"
  />
</template>

<script setup>
import { ref } from 'vue';
import CreateTemplateModal from '@/components/common/CreateTemplateModal.vue'; // Adjust path as necessary

const showCreateModal = ref(false);
const templateToEdit = ref(null);
const isEditingTemplate = ref(false);

const templates = ref([
  {
    id: 1,
    title: "Product review request",
    subject: "Regarding your recent product review",
    content: "Hello {{ cnt_first_name|default:\"there\"}}<br>Hop you are doing well!!<br>I came across one of your product reviews which...",
    tag: "#Product review"
  },
  {
    id: 2,
    title: "Interested in affiliate partnership? Let's d...",
    subject: "Affiliate partnership opportunity",
    content: "Hello {{ cnt_first_name|default:\"there\"}}<br>I came across your website and noticed that you have a strong following in the {{ cnt_niche }} industry...",
    tag: "#Affiliate Partnership"
  },
  {
    id: 3,
    title: "Please remove my link from your site.",
    subject: "Link removal request",
    content: "Hi,<br>Hope you are doing well!!<br>I'm working on cleaning my website, and I need your help in removing some of our links from your site. I'm trying to eliminate as many links as possible...",
    tag: "#Link Removal"
  },
  {
    id: 4,
    title: "Found broken link on your website! Let's ...",
    subject: "Broken link found on your site",
    content: "Hi,<br>I noticed you had a lot of helpful resources on {{ cnt_resource_page }}, but you have a few broken links including {{ cnt_anchor_and_link }}. I thought you would like to know given the level of detail of...",
    tag: "#Broken Link Building"
  },
  {
    id: 5,
    title: "This resource page can help your readers!",
    subject: "Resource page suggestion for your readers",
    content: "Hey {{ cnt_first_name|default:\"there\"}},<br>I was digging around for information on {{ cnt_topic }} today and came across your resource page. {{ cnt_resource_page }}...",
    tag: "#Resource Page Link Building"
  },
  {
    id: 6,
    title: "Please join us on {{ cnt_podcast_name }}.",
    subject: "Invitation to {{ cnt_podcast_name }} podcast",
    content: "Hi {{ cnt_first_name|default:\"there\"}},<br>My name is {{ self_first_name }} and I am the host of {{ self_podcast_name }}.",
    tag: "#Podcast Opportunity Guest Invite"
  },
  {
    id: 7,
    title: "Let's do a podcast together!",
    subject: "Podcast collaboration opportunity",
    content: "Hey,<br>I was looking for some information on {{ cnt_podcast_topic }} and came across your podcast.<br>It was very informative and covered pretty much...",
    tag: "#Podcasting Opportunities Self Invite"
  },
  {
    id: 8,
    title: "Let's boost our websites together with li...",
    subject: "Partnership for link exchange",
    content: "Hi {{ cnt_first_name|default:\"there\"}},<br>Hope You are doing well!!<br>I want to propose a long-term partnership. Are you...",
    tag: "#Link Exchange"
  },
  {
    id: 9,
    title: "Paid content partnership.",
    subject: "Paid guest post inquiry",
    content: "Hi, we are interested in publishing a paid guest post on your website.<br>Could you provide information about your pricing?",
    tag: "#Paid guest post"
  },
]);

const activeDropdown = ref(null);

const toggleDropdown = (templateId) => {
  if (activeDropdown.value === templateId) {
    activeDropdown.value = null;
  } else {
    activeDropdown.value = templateId;
  }
};

const openCreateModal = () => {
  isEditingTemplate.value = false;
  templateToEdit.value = { name: '', subject: '', body: '', tag: '' }; // Reset for new template
  showCreateModal.value = true;
};

// This function is now specifically for the dropdown 'Edit' option
const editTemplate = (template) => {
  activeDropdown.value = null; // Close dropdown
  isEditingTemplate.value = true;
  templateToEdit.value = {
    id: template.id,
    name: template.title,
    subject: template.subject,
    body: template.content,
    tag: template.tag
  };
  showCreateModal.value = true;
};

// New function to handle clicks on the entire card
const handleCardClick = (template) => {
    // Only open the edit modal if the dropdown is not active for this card
    // This prevents the modal from opening when the 3-dot menu is clicked
    if (activeDropdown.value !== template.id) {
        editTemplate(template);
    }
};


const deleteTemplate = (templateId) => {
  if (confirm('Are you sure you want to delete this template?')) {
    templates.value = templates.value.filter(t => t.id !== templateId);
    alert('Template deleted.');
  }
  activeDropdown.value = null; // Close dropdown
};

const handleTemplateSave = (savedTemplateData) => {
  if (isEditingTemplate.value) {
    const index = templates.value.findIndex(t => t.id === savedTemplateData.id);
    if (index !== -1) {
      templates.value[index] = {
        ...templates.value[index],
        title: savedTemplateData.name,
        subject: savedTemplateData.subject,
        content: savedTemplateData.body,
        tag: savedTemplateData.tag || templates.value[index].tag
      };
      console.log('Template updated:', templates.value[index]);
    }
  } else {
    const newId = templates.value.length > 0 ? Math.max(...templates.value.map(t => t.id)) + 1 : 1;
    templates.value.push({
      id: newId,
      title: savedTemplateData.name,
      subject: savedTemplateData.subject,
      content: savedTemplateData.body,
      tag: savedTemplateData.tag || '#NewTemplate'
    });
    console.log('New template created:', templates.value[templates.value.length - 1]);
  }
};
</script>

<style scoped>
.line-clamp-4 {
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>