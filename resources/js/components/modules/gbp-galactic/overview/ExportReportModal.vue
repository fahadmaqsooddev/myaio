<template>
     <Modal :modelValue="props.modelValue" @update:modelValue="close" size="4xl" :closable="true">
        <template #header>
            <div class="text-3xl mb-6 font-bold">Select the date range</div>
        </template>
        <form @submit.prevent="apply()" class="flex flex-col gap-4">
            <CustomRadio class="flex gap-2 items-center" v-for="(range,idx) in dateRanges"  :value="range" v-model="selectedRange" radio-color="#1890ff" name="dateRange" :key="range" :id="`range-${idx}`">
                <div class="text-sm font-semibold" >{{ range }}</div>
            </CustomRadio>

            <div class="flex justify-end text-base gap-6">
                <button type="button" @click.stop="close" class="text-[#4e5156] px-3 py-2 " >Close</button>
                <button type="submit" class="bg-[#2d6cca] px-3 py-2 rounded text-white" >Generate Report</button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from '../../../common/Modal.vue';
import CustomRadio from '../../../common/CustomRadio.vue';

const props =defineProps({
    modelValue:{
        type:Boolean,
        required:true
    }
})

const emit = defineEmits(['close','generate-report'])
const dateRanges = ["Past 1 month" ,"Past 3 month" ,"Past 6 month","Past 1 year"]
const selectedRange = ref(dateRanges[0])
const close =()=>{
 emit('close')
}
const apply = ()=> {
    emit("generate-report",selectedRange.value)
    emit('close')
}
</script>