<template>
  <div class="w-full max-w-full relative flex flex-col gap-4">
    <!-- Title & Subtitle -->
    <div>
      <div class="flex items-center justify-between pr-6">
        <h2 class="font-bold text-2xl text-white m-0 p-0">Business Assistant</h2>
        <BaseHoverTooltip>
          <template #activator>
            <EyeOff
              :size="20"
              :slash="!isIgnoreActive"
              color="white"
              @click.stop="isIgnoreActive = !isIgnoreActive"
            />
          </template>
          <template #content>{{isIgnoreActive ? 'Show Active task' :'Show Ignore Task '}}</template>
        </BaseHoverTooltip>
      </div>
      <div class="text-white text-lg m-0 p-0">
        You have <span class="font-semibold text-white">{{ isIgnoreActive ?  tasks.length : activeTasks.length }}</span> pending tasks
      </div>
    </div>
    <DashboardCard class="py-2 h-96 overflow-y-auto">
      <!-- Task List -->
      <div
      v-for="(task, idx) in (isIgnoreActive ? tasks : activeTasks)"
        :key="task.label"
        class=" px-3 py-2 hover:bg-blue-50 rounded-lg group transition text-base grid grid-cols-2 gap-x-40 w-full items-center justify-center">
        <!-- Left Icon & Label -->
        <div class="flex items-center gap-4">
          <div class="min-w-8 min-h-8 flex items-center justify-center rounded-lg bg-[#f6f6f7] shadow border border-[#f1f1f3]">
            <span v-html="task.icon"></span>
          </div>
          <div class="font-medium text-black">{{ task.label }}</div>
        </div>
        <!-- Actions -->
        <div class="grid [grid-template-columns:1fr_1fr] gap-4 items-center">
          <div>
            <button
              class="bg-blue-100 text-blue-500 px-3 py-2 rounded-lg font-medium hover:bg-blue-500 hover:text-white transition text-start"
              @click="openModal(task,idx)"
            >
              {{ task.actionText }}
            </button>
          </div>
          <!-- Info icon -->
          <BaseHoverTooltip>
            <template #activator>
              <EyeOff
                v-if="!task.ignore"
                :size="20"
                :slash="true"
                color="gray"
                @click.stop="ignoreTask(idx)"
              />
              <RefreshIcon v-else @click.stop="ignoreTask(idx)" color="gray" :size="24"/>
            </template>
            <template #content>{{task.ignore ? 'Restore Task ':'Ignore task'}}</template>
          </BaseHoverTooltip>
        </div>
      </div>
  
      <!-- MODAL -->
      <BusinessTaskModal
        v-if="showModal"
        :active-task="activeTask"
        @update-task="updateTask"
        @close="showModal = false"
      />

    </DashboardCard>
  </div>
  </template>
  
<script setup>
import { reactive, ref, watch } from "vue";
import BusinessTaskModal from "./BusinessTaskModal.vue";
import DashboardCard from "../../../common/DashboardCard.vue"
import BaseHoverTooltip from "../../../common/BaseHoverTooltip.vue";
import EyeOff from "../../../svg/EyeOff.vue";
import RefreshIcon from "../../../svg/RefreshIcon.vue";
const props = defineProps({
    tasks: Array,
  });
  const emit = defineEmits(['update-task'])

  const tasks = ref([{
      label: "",
      actionText: "",
      completedOn:null,
      ignore: false,
      icon: ``,
  }]);

  const activeTasks = ref([{
    label: "",
    actionText: "",
    completedOn:null,
    ignore: false,
    icon: ``,
  }]);

  const isIgnoreActive = ref(false);

  watch(() => props.tasks, (newVal) => {
    tasks.value = newVal;
    activeTasks.value = newVal.filter(task => !task.ignore);
    
  }, { immediate:true ,deep: true });

  const showModal = ref(false);
  const activeTask = reactive({task:null,index:-1});
  
  function openModal(task,index) {
    activeTask.task = task;
    activeTask.index = index;
    showModal.value = true;
  }
  const ignoreTask = (idx) => {
    const updatedTasks = isIgnoreActive.value ? {...tasks.value[idx], ignore: !tasks.value[idx].ignore} : {...activeTasks.value[idx], ignore: !activeTasks.value[idx].ignore};
    emit('update-task', updatedTasks);
  };
  const updateTask = (idx) => {
    const formatted = new Date().toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: '2-digit'
    });
  const updatedTasks = isIgnoreActive.value
    ? { ...tasks.value[idx], completedOn: formatted }
    : { ...activeTasks.value[idx], completedOn: formatted };
  emit('update-task', updatedTasks);
};


  </script>
  