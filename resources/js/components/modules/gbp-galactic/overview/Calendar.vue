<template>
    <div class="w-full relative flex flex-col gap-4 max-h-96">
      <div>
        <!-- Title -->  
        <h2 class="font-bold text-2xl text-white m-0 p-0">AI Automations Schedule</h2>
        <!-- Checkbox filter row -->
        <div class="flex items-center gap-6">
            <CustomCheckBox  
              v-model="scheduleChecks.posts"
              label="Posts"
              bgColor="#3477db"
            />
            <CustomCheckBox  
              v-model="scheduleChecks.replies"
              label="Replies"
              bgColor="#fbbf24"
            />
            <CustomCheckBox  
              v-model="scheduleChecks.qas"
              label="Q&As"
              bgColor="#2864d6"
            />
        </div>
      </div>
      <!-- Calendar Card -->
      <DashboardCard class="p-4 font-medium text-lg text-black">
        <!-- Month Navigation -->
        <div class="flex items-center justify-around gap-2 w-full">
          <button
            @click="prevMonth"
            class="p-2 rounded-full hover:bg-gray-100 text-black transition"
          >
            <svg width="22" height="22" fill="none" viewBox="0 0 22 22">
              <path d="M14 17l-5-6 5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <div>
            {{ months[displayedMonth] }} {{ displayedYear }}
          </div>
          <button
            @click="nextMonth"
            class="p-2 rounded-full hover:bg-gray-100 text-black transition"
          >
            <svg width="22" height="22" fill="none" viewBox="0 0 22 22">
              <path d="M8 5l5 6-5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
        <!-- Days of week -->
        <div class="grid grid-cols-7 w-full bg-gray-100">
          <div
            v-for="day in daysShort"
            :key="day"
            class="text-gray-700 p-2 text-center font-bold"
          >
            {{ day }}
          </div>
        </div>
        <!-- Dates grid -->
        <div class="grid grid-cols-7 w-full gap-y-2 [&>*]:transition [&>*]:w-11 [&>*]:h-11 [&>*]:rounded-lg">
          <template v-for="cell in calendarCells" :key="cell.key">
            <div
              v-if="cell.type === 'blank'"
              class="flex justify-center items-center text-gray-300 select-none"
            >
              {{ cell.value }}
            </div>
            <button
              v-else
              :class="[
                cell.isScheduled ? 'border-2 border-blue-100' : '',
                cell.isSelected ? 'border-2 border-blue-400' : '',
                !cell.inMonth
                  ? 'text-gray-300 cursor-default'
                  : 'hover:bg-blue-100',
              ]"
              :disabled="!cell.inMonth"
              @click="selectDate(cell.date)"
            >
              {{ cell.value }}
            </button>
          </template>
        </div>
      </DashboardCard>
    </div>
  </template>
  
  <script setup>
  import { ref, computed, reactive, watch } from "vue";
import CustomCheckBox from "../../../common/CustomCheckBox.vue";
import DashboardCard from "../../../common/DashboardCard.vue";
  
  const props = defineProps({
    modelValue: Object,
  });
  const emit = defineEmits(["update:modelValue"]);

  const scheduleChecks = reactive({
      posts: props.modelValue.checked.posts,
      replies: props.modelValue.checked.replies,
      qas: props.modelValue.checked.qas
  })
  watch(()=>scheduleChecks,(val)=>{
      emit("update:modelValue",{...props.modelValue,checked:val})
  },{deep:true})

  // Date state
  const today = new Date();
  const selectedDate = ref(props.modelValue.selectedDate || new Date());
  const displayedMonth = ref(selectedDate.value.getMonth());
  const displayedYear = ref(selectedDate.value.getFullYear());
  
  // Calendar data
  const months = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December",
  ];
  const daysShort = ["MO", "TU", "WE", "TH", "FR", "SA", "SU"];
  
  // Helper: Day of week (Monday as 0)
  function getDayOfWeek(date) {
    return (date.getDay() + 6) % 7;
  }
  
  const calendarCells = computed(() => {
    const firstOfMonth = new Date(displayedYear.value, displayedMonth.value, 1);
    const lastOfMonth = new Date(
      displayedYear.value,
      displayedMonth.value + 1,
      0
    );
    const daysInMonth = lastOfMonth.getDate();
  
    const firstDayIdx = getDayOfWeek(firstOfMonth);
    const cells = [];
    const prevMonthLastDate = new Date(
      displayedYear.value,
      displayedMonth.value,
      0
    ).getDate();
    for (let i = 0; i < firstDayIdx; i++) {
      cells.push({
        key: `prev-${i}`,
        type: "blank",
        value: prevMonthLastDate - firstDayIdx + i + 1,
        inMonth: false,
      });
    }
    for (let day = 1; day <= daysInMonth; day++) {
      const thisDate = new Date(displayedYear.value, displayedMonth.value, day);
      cells.push({
        key: `curr-${day}`,
        type: "date",
        value: day,
        date: thisDate,
        inMonth: true,
        isToday:
          thisDate.getDate() === today.getDate() &&
          thisDate.getMonth() === today.getMonth() &&
          thisDate.getFullYear() === today.getFullYear(),
        isSelected:
          thisDate.getDate() === selectedDate.value.getDate() &&
          thisDate.getMonth() === selectedDate.value.getMonth() &&
          thisDate.getFullYear() === selectedDate.value.getFullYear(),
        isScheduled: props.modelValue.scheduledDays.some(date => {
          const d = new Date(date)        
          return thisDate.getDate() === d.getDate() &&
          thisDate.getMonth() === d.getMonth() &&
          thisDate.getFullYear() === d.getFullYear()
        }) 
      });
    }
    const lastDayIdx = getDayOfWeek(lastOfMonth);
    if (lastDayIdx !== 6) {
      for (let i = 1; i < 7 - lastDayIdx; i++) {
        cells.push({ key: `next-${i}`, type: "blank", value: i, inMonth: false });
      }
    }
    return cells;
  });
  
  function prevMonth() {
    if (displayedMonth.value === 0) {
      displayedMonth.value = 11;
      displayedYear.value -= 1;
    } else {
      displayedMonth.value -= 1;
    }
  }
  function nextMonth() {
    if (displayedMonth.value === 11) {
      displayedMonth.value = 0;
      displayedYear.value += 1;
    } else {
      displayedMonth.value += 1;
    }
  }
  function selectDate(date) {
    selectedDate.value = new Date(date);
    emit("update:modelValue", {...props.modelValue, selectedDate:selectedDate.value});
  }
  </script>
  