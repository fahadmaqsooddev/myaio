<template>
    <div class="flex items-center [&>*]:bg-white [&>*]:text-black [&>*]:border-0 w-fit">
        <input
            v-model="local.domain"
            type="text"
            :placeholder="placeholderDomain"
            class="px-3 text-sm w-64 rounded-l-lg border-0 h-10"
            :aria-label="ariaLabelDomain"
        />

        <!-- CustomDropdown for query type -->
        <CustomDropdown :triggerText="local.queryType || triggerFallback" :dropdownClass="dropdownClass">
            <template #trigger="{ isOpen }">
            <button type="button" class="flex items-center justify-between w-full h-10 px-4 py-2 border-none whitespace-nowrap gap-1" :class="{ 'ring-1  ring-[#2563EB]': isOpen }" :aria-label="ariaLabelQueryType">
                <span class="text-black font-medium">{{ local.queryType || triggerFallback }}</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            </template>
            <template #content="{ close }">
            <div class="flex flex-col">
                <div
                v-for="opt in queryTypeOptions"
                :key="opt"
                @click="selectQueryType(opt, close)"
                class="px-4 py-2 cursor-pointer text-black"
                :class="local.queryType === opt ? 'bg-blue-200/50 font-bold' : 'hover:bg-gray-100 font-medium'"
                >
                {{ opt }}
                </div>
            </div>
            </template>
        </CustomDropdown>

        <CountrySelector
            v-model="local.country"
            :preferredCountries="preferredCountries"
            :enabledFlags="enabledFlags"
            :defaultCountry="defaultCountry"
            :selector-display-style="selectorDisplayStyle"
            class="z-0 h-10 -ml-0.5"
        />
        <button
            type="button"
            class="!bg-purple-600 h-10 text-white px-4 py-1.5 rounded-r-md text-sm font-semibold transition-colors duration-500"
            @click="commitAndSearch"
        >
            {{ buttonText }}
        </button>
    </div>
  </template>
  
  <script setup>
  import { reactive, watch } from 'vue'
import CountrySelector from '../../../common/CountrySelector.vue'
import CustomDropdown from '../../../common/CustomDropdown.vue'
  const props = defineProps({
    domain:        { type: String, default: 'podium.com' },
    queryType:     { type: String, default: 'Domain' },
    country:       { type: String, default: 'US' },
  
    queryTypeOptions: {
      type: Array,
      default: () => ['Domain', 'SubDomain', 'Target Page', 'SubFolder'],
    },
  
    triggerFallback:   { type: String, default: 'Select type' },
    dropdownClass:     { type: String, default: 'z-[10000]' },

    preferredCountries: { type: Array,  default: () => ['US', 'GB', 'CA', 'VN'] },
    enabledFlags:       { type: Boolean, default: true },
    defaultCountry:     { type: String,  default: 'US' },
    selectorDisplayStyle: {
      type: String,
      default: 'rounded-none border-0 h-full z-10',
    },
  
    placeholderDomain:  { type: String, default: 'Enter domain' },
    buttonText:         { type: String, default: 'Search' },
    ariaLabelDomain:    { type: String, default: 'Domain' },
    ariaLabelQueryType: { type: String, default: 'Query type' },
  })
  
  const emit = defineEmits(['update:domain', 'update:queryType', 'update:country','search'])

  const local = reactive({
    domain: props.domain,
    queryType: props.queryType,
    country: props.country,
  })
  
  watch(() => props.domain,    v => (local.domain = v))
  watch(() => props.queryType, v => (local.queryType = v))
  watch(() => props.country,   v => (local.country = v))
  
  const selectQueryType = (opt, close) => {
    local.queryType = opt
    if (close) close()
    }

  const commitAndSearch = () => {
    emit('update:domain', local.domain)
    emit('update:queryType', local.queryType)
    emit('update:country', local.country)
    emit('search', { domain: local.domain, queryType: local.queryType, country: local.country })
  }
  </script>
  