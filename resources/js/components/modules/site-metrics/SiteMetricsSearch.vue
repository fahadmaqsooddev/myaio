<template>
    <div :class="containerStyle">
      <!-- Input + Country + Search -->
      <div :class="[searchStyle,bgColor ]" v-if="showCountrySelector">
        <input
          v-model="local.domain"
          :class="`px-3 ${color} ${bgColor} rounded-l-lg border-0 h-10`"
          type="text"
          :placeholder="placeholder"
          :aria-label="ariaLabel"
          :disabled="!inputEditable"
        />
  
        <CountrySelector
          v-model="local.country"
          :preferredCountries="preferredCountries"
          :enabledFlags="enabledFlags"
          :defaultCountry="defaultCountry"
          :selector-display-style="`${selectorDisplayStyle} ${color}`"
          :enabled-country-code="enabledCountryCode"
          class="z-10 h-10 ml-6"
        />
        <button
          type="button"
          :class="`py-2 px-3 rounded-r-lg h-10 flex items-center justify-center hover:opacity-90 ${color} `"
          :title="buttonTitle"
          @click="commitAndSearch"
        >
          <!-- search icon -->
          <!-- <svg
            width="12"
            aria-hidden="true"
            focusable="false"
            data-prefix="far"
            data-icon="magnifying-glass"
            class="svg-inline--fa fa-magnifying-glass search"
            role="img"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 512 512"
          >
            <path
              fill="currentColor"
              d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z"
            />
          </svg> -->
        </button>
      </div>
  

    </div>
  </template>
  
  <script setup>
import { reactive,watch,computed } from 'vue';
import CountrySelector from '../../common/CountrySelector.vue';
// import CircularProgress from '../../svg/CircularProgress.vue';
import { Container } from 'postcss';

  const props = defineProps({
    domain: { type: String, required:true},
    country: { type: String, default: 'US' },
    inputEditable:{type:Boolean, default:true},
    total: { type: Number, default: 100 },
  

    placeholder: { type: String, default: 'Enter domain' },
    ariaLabel: { type: String, default: 'Domain' },
    buttonTitle: { type: String, default: 'Search with current domain & country' },
  
    preferredCountries: {
      type: Array,
      default: () => ['US', 'GB', 'CA', 'VN'],
    },
    enabledFlags: { type: Boolean, default: true },
    defaultCountry: { type: String, default: 'US' },
    selectorDisplayStyle: {
      type: String,
      default: 'rounded-none border-0 h-full',
    },
    enabledCountryCode: { type: Boolean, default: false },
    scoreColor: { type: String, default: '#fb8c3b' },
    progressBg: { type: String, default: '#eee' },
    strokeWidth: { type: Number, default: 2 },
    progressSize: { type: Number, default: 15 },

    showCountrySelector:{type:Boolean , default:true},
    bgColor:{type:String , default:"bg-[#16162A]"},
    color:{type:String, default:"text-[#fff]"},

    containerStyle:{type:String , default:"flex gap-10 items-center"},
    searchStyle:{type:String , default:"flex items-center"},
    
  });
  
  const emit = defineEmits(['update:domain', 'update:country' , 'search']);
  
  const local = reactive({
    domain: props.domain,
    country: props.country,
  })
  
  watch(
    () => props.domain,
    (v) => (local.domain = v)
  );
  watch(
    () => props.country,
    (v) => (local.country = v)
  );
  
 
  
  const commitAndSearch = () => {    
    emit('update:domain', local.domain);
    emit('update:country', local.country);
    emit('search', { domain: local.domain,country: local.country })
  };

  </script>
  