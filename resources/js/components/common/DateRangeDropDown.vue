<template>
    <CustomDropdown :triggerText="selectedOptions !='Custom Range' ? selectedOptions : `${getDateFormat(props.modelValue.startDate)} - ${getDateFormat(props.modelValue.endDate)}`"  dropdownClass="z-[10000]">
        <template #trigger="{ isOpen }">
            <button :class="['flex gap-2 px-3 py-2 items-center rounded text-xs font-medium',props.triggerClass]">
                <svg class="w-3" aria-hidden="true" focusable="false" data-prefix="far" data-icon="calendar" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z"></path></svg>
                <span class="whitespace-nowrap">{{ selectedOptions !="Custom Range" ? selectedOptions : `${getDateFormat(props.modelValue.startDate)} - ${getDateFormat(props.modelValue.endDate)}` }}</span>
                <svg class="w-2 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="caret-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path fill="currentColor" d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"></path></svg>
            </button>
        </template>
        <template #content="{ close }">
            <div :class="['rounded px-3 py-3 flex flex-col gap-2 shadow',props.dropdownClass]">
                <button
                    v-for="opt in options"
                    :class="['px-3 py-1 rounded-md text-xs text-start',props.optionClass, selectedOptions == opt ? ` font-semibold ${props.selectedOptionClass}` : '']"
                    @click="changeSelectedOption(opt)"
                    >
                    {{ opt }}
                </button>
                <div class="flex gap-2 items-center text-xs">
                    <span class="whitespace-nowrap">Start Date :</span>
                    <input type="date" name="startDate" v-model="startDateString" :class="['rounded  text-xs',props.inputClass]" :disabled="selectedOptions !='Custom Range'"/>
                </div>
                <div class="flex gap-2">
                    <span class="whitespace-nowrap text-xs">End Date :</span>
                    <input type="date" name="endDate" v-model="endDateString" :class="['rounded  text-xs',props.inputClass]" :disabled="selectedOptions !='Custom Range'" :min="startDateString"/>
                </div>
                <button :class="['w-full py-2 rounded text-xs',props.applyButtonClass]" @click="apply(close)">Apply</button>
                <button :class="['w-full py-2 rounded border-1 text-xs',props.cancelButtonClass]" @click="close">Cancel</button>
            </div>
        </template>
    </CustomDropdown>
</template>  
<script setup>
import { ref,watch,computed,defineProps,defineEmits, onMounted } from 'vue';
import CustomDropdown from './CustomDropdown.vue';

const props = defineProps({
    modelValue:{type:Object , required:true},
    triggerClass: { type: String, default: 'bg-gray-100/10 text-white hover:bg-gray-50/20' },
    dropdownClass: { type: String, default: 'bg-white' },
    optionClass: { type: String, default: 'text-black hover:bg-[#7f4EAD33]' },
    selectedOptionClass: { type: String, default: 'bg-[#7f4EAD33]' },
    inputClass: { type: String, default: 'border-gray-500/10 bg-gray-100/50' },
    applyButtonClass: { type: String, default: 'text-white bg-[#7f4EAD]' },
    cancelButtonClass: { type: String, default: 'bg-gray-100/50 border-gray-500/50' }
});
const emits = defineEmits(['update:modelValue'])

const currentStartDate = ref(props.modelValue.startDate);
const currentEndDate   = ref(props.modelValue.endDate);

const startDateString = computed({
  get() {
    return toInputDateValue(currentStartDate.value);
  },
  set(val) {
    if (val) currentStartDate.value = new Date(val + 'T00:00:00');
  }
});
const endDateString = computed({
  get() {
    return toInputDateValue(currentEndDate.value);
  },
  set(val) {
    if (val) currentEndDate.value = new Date(val + 'T00:00:00');
  }
});

const today = new Date();
today.setHours(12, 0, 0, 0);
const changeDates = {
  "Last Month": () => {
    currentEndDate.value = new Date(today); // Copy
    currentStartDate.value = subtractMonthsKeepDay(today, 1);
  },
  "Last 3 Month": () => {
    currentEndDate.value = new Date(today);
    currentStartDate.value = subtractMonthsKeepDay(today, 3);
  },
  "Last 6 Month": () => {
    currentEndDate.value = new Date(today);
    currentStartDate.value = subtractMonthsKeepDay(today, 6);
  },
  "Last 1 Year": () => {
    currentEndDate.value = new Date(today);
    const year = today.getFullYear();
    const month = today.getMonth();
    const day = today.getDate();
    const lastDay = new Date(year - 1, month + 1, 0).getDate();
    currentStartDate.value = new Date(year - 1, month, Math.min(day, lastDay));
  },
  "Custom Range": () => {}
}

const options = ref(Object.keys(changeDates));
const selectedOptions = ref(props.modelValue.option ?? options.value[0])

onMounted(()=>{
    emits("update:modelValue" , {
      ...props.modelValue,
      startDate:currentStartDate.value,
      endDate:currentEndDate.value,
    })
})

watch(() => props.modelValue.startDate, (val) => { currentStartDate.value = val },{immediate:true});
watch(() => props.modelValue.endDate,   (val) => { currentEndDate.value = val },{immediate:true});
watch(()=>selectedOptions.value,(opt)=>{changeDates[opt]()},{immediate:true})

function toInputDateValue(date) {
  if (!date) return '';
  const d = typeof date === 'string' ? new Date(date) : date;
  const year = d.getFullYear();
  const month = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}
function subtractMonthsKeepDay(date, months) {
  const year = date.getFullYear();
  const month = date.getMonth();
  const day = date.getDate();
  // Find last day of target month
  const lastDay = new Date(year, month - months + 1, 0).getDate();
  return new Date(year, month - months, Math.min(day, lastDay));
}
const getDateFormat = (date) => {
  if (!date) return '';
  const dateObj = typeof date === "string" ? new Date(date) : date;
  if (isNaN(dateObj)) return '';
  return dateObj.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const changeSelectedOption = (option)=>{
    selectedOptions.value = option;
}
const apply = (close)=>{
    // emits("update:startDate" , currentStartDate.value)
    // emits("update:endDate",currentEndDate.value) 
    emits("update:modelValue" , {
      startDate:currentStartDate.value,
      endDate:currentEndDate.value,
      option:selectedOptions.value
    })
    close()
}
</script>