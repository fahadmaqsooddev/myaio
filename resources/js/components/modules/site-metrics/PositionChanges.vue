<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5">
    <template #header>
      <SiteMetricsSearch
        v-model:domain="positions.searchForm.domain"
        v-model:country="positions.searchForm.country"
        :consumed="positions.searchForm.used"
        :total="positions.searchForm.quota"
        @search="handleSearchPosition"
        :input-editable="false"
      />
      <TabsSwitch v-model:activeTab="positionType" :tabs="allPositions"/>
      <GridStats :titles="positionStats[positionType].titles" :values="positionStats[positionType].values"/>
      <GraphPanel
        :graphs="positions.graphTypes"
        :type="positionType"
        :height="360"
        :enable-year-filter="true"
      />
    </template>
    <template #content>
      <OrganicKeywordTable
        :rows="positions.table"
        :page-size-options="[10,25,50]"
      />
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref,reactive } from 'vue'
import DataTable from 'datatables.net-vue3'
import DataTablesCore from 'datatables.net-dt'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from './SiteMetricsSearch.vue'
import TabsSwitch from '../../common/TabsSwitch.vue'
import { buildOptionsFromList,buildStats, chartTypes } from '../../../../utils/helper'
import GridStats from '../../common/GridStats.vue'
import GraphPanel from '../../common/GraphPanel.vue'
import OrganicKeywordTable from './OrganicKeywordTable.vue'

// Initialize DataTables
DataTable.use(DataTablesCore)

const positions = reactive({
  searchForm:{
    domain : "podium",
    country : {name: 'Algeria', iso2: 'DZ', dialCode: '+213', flag: '🇩🇿'},
    domainType:"Domain",
    used : 122,
    quota : 500,
  },
  allPositions:['organic' , 'paid'],
  stats:{
    organic:{
      allPositionChanges: "2.4M",
      traffic: '747.4M',
      improved: '1.2M',
      declined: '1.2M'
    },
    paid:{
      allPositionChanges: "2.4M",
      new: '604.4K',
      improved: '13.7K',
      declined: '12.5K',
      lost: '512.5K'
    }
  },
  graphTypes:[
    {
      type:"organic",
      graphs:[
        {
          id:'position',
          type: chartTypes.line,
          name: "Organic Keyword Changes",
          record: [
            {
              label: "New",
              color: "#22c55e",
              data: [
                { x: "2012-01-01", y: 5000 },
                { x: "2013-09-01", y: 28000 },
                { x: "2014-07-01", y: 11000 },
                { x: "2015-05-01", y: 12500 },
                { x: "2017-11-01", y: 26000 },
                { x: "2020-07-01", y: 3000 },
                { x: "2021-03-01", y: 4500 },
                { x: "2022-10-01", y: 5200 },
                { x: "2024-09-01", y: 3200 },
                { x: "2025-08-01", y: 1800 }
              ]
            },
            {
              label: "Improved",
              color: "#16a34a",
              data: [
                { x: "2012-01-01", y: 1200 },
                { x: "2013-09-01", y: 2400 },
                { x: "2014-07-01", y: 2200 },
                { x: "2017-11-01", y: 1800 },
                { x: "2020-07-01", y: 900  },
                { x: "2021-03-01", y: 1200 },
                { x: "2022-10-01", y: 1300 },
                { x: "2023-05-01", y: 800  },
                { x: "2024-09-01", y: 700  },
                { x: "2025-08-01", y: 600  }
              ]
            },
            {
              label: "Declined",
              color: "#ef4444",
              data: [
                { x: "2012-01-01", y: 600  },
                { x: "2013-11-01", y: 1500 },
                { x: "2015-01-01", y: 900  },
                { x: "2018-03-01", y: 700  },
                { x: "2019-10-01", y: 800  },
                { x: "2021-06-01", y: 900  },
                { x: "2023-04-01", y: 600  },
                { x: "2024-02-01", y: 550  },
                { x: "2025-06-01", y: 500  },
                { x: "2025-08-01", y: 480  }
              ]
            },
            {
              label: "Lost",
              color: "#dc2626",
              data: [
                { x: "2012-04-01", y: 400  },
                { x: "2013-12-01", y: 1200 },
                { x: "2015-02-01", y: 700  },
                { x: "2018-05-01", y: 500  },
                { x: "2020-08-01", y: 450  },
                { x: "2021-09-01", y: 420  },
                { x: "2022-11-01", y: 380  },
                { x: "2023-07-01", y: 360  },
                { x: "2024-11-01", y: 340  },
                { x: "2025-08-01", y: 320  }
              ]
            }
          ]
        }
      ]
    },
    {
      type:"paid",
      graphs:[
        {
          id:'position',
          type: chartTypes.line,
          name: "Paid Traffic",
          record: [
            {
              label: "Traffic",
              color: "#3b82f6",
              data: [
                { x: "2023-08-01", y: 56000 },
                { x: "2023-10-01", y: 56000 },
                { x: "2024-02-01", y: 465000 },
                { x: "2024-06-01", y: 48000 },
                { x: "2024-10-01", y: 52000 },
                { x: "2025-02-01", y: 50000 },
                { x: "2025-06-01", y: 56000 },
                { x: "2025-08-01", y: 66000 }
              ]
            },
            {
              label: "Improved",
              color: "#16a34a",
              data: [
                { x: "2023-08-01", y: 2000 },
                { x: "2023-12-01", y: 24000 },
                { x: "2024-04-01", y: 28000 },
                { x: "2024-08-01", y: 320000 },
                { x: "2024-12-01", y: 340000 },
                { x: "2025-04-01", y: 36000 },
                { x: "2025-08-01", y: 39000 }
              ]
            },
            {
              label: "Declined",
              color: "#ef4444",
              data: [
                { x: "2023-08-01", y: 12000 },
                { x: "2023-12-01", y: 1100 },
                { x: "2024-04-01", y: 1000 },
                { x: "2024-08-01", y: 90000 },
                { x: "2024-12-01", y: 85000 },
                { x: "2025-04-01", y: 8000 },
                { x: "2025-08-01", y: 78000 }
              ]
            }
          ]
        },
      ]
    }
  ],
  table:[
  { id: 1,  Keyword: 'myaio',                    SearchIntent: ['I','T'],     Prev: 1, Curr: 1,  Diff: '-', PositionSerps: '🔗', Traffic: 12, MonthlySVolume: 50,  CPC: 0.00, KD: 30, URL: 'https://myaio.com/',                   SERPFeat: 3 },
  { id: 2,  Keyword: 'abcdef',                   SearchIntent: ['I','T'],     Prev: 4, Curr: 4,  Diff: '-', PositionSerps: '-',   Traffic: 3,  MonthlySVolume: 50,  CPC: 0.00, KD: 30, URL: 'https://myaio.com/how-aio-works/',   SERPFeat: 2 },
  { id: 3,  Keyword: 'project management',       SearchIntent: ['I','N'],     Prev: 12,Curr: 10, Diff: '-2',PositionSerps: '-',   Traffic: 210,MonthlySVolume: 9900,CPC: 2.10, KD: 41, URL: 'https://myaio.com/blog/pm',          SERPFeat: 1 },
  { id: 4,  Keyword: 'best ai tools',            SearchIntent: ['C','T'],     Prev: 22,Curr: 18, Diff: '-4',PositionSerps: '⭐',   Traffic: 420,MonthlySVolume: 12100,CPC: 3.20, KD: 56, URL: 'https://myaio.com/compare/tools',   SERPFeat: 4 },
  { id: 5,  Keyword: 'myaio login',              SearchIntent: ['N'],         Prev: 2, Curr: 2,  Diff: '-', PositionSerps: '-',   Traffic: 95, MonthlySVolume: 2400, CPC: 0.10, KD: 12, URL: 'https://myaio.com/login',            SERPFeat: 0 },
  { id: 6,  Keyword: 'myaio pricing',            SearchIntent: ['C','T'],     Prev: 7, Curr: 5,  Diff: '-2',PositionSerps: '💲',  Traffic: 160,MonthlySVolume: 4400, CPC: 4.50, KD: 35, URL: 'https://myaio.com/pricing',          SERPFeat: 2 },
  { id: 7,  Keyword: 'what is aio',              SearchIntent: ['I'],         Prev: 35,Curr: 29, Diff: '-6',PositionSerps: '-',   Traffic: 75, MonthlySVolume: 1900, CPC: 0.80, KD: 22, URL: 'https://myaio.com/what-is-aio',      SERPFeat: 0 },
  { id: 8,  Keyword: 'aio docs',                 SearchIntent: ['I','N'],     Prev: 15,Curr: 12, Diff: '-3',PositionSerps: '📄',  Traffic: 130,MonthlySVolume: 2600, CPC: 0.50, KD: 18, URL: 'https://myaio.com/docs',            SERPFeat: 2 },
  { id: 9,  Keyword: 'buy myaio subscription',   SearchIntent: ['T','C'],     Prev: 18,Curr: 11, Diff: '-7',PositionSerps: '🛒',  Traffic: 310,MonthlySVolume: 5400, CPC: 5.20, KD: 44, URL: 'https://myaio.com/checkout',        SERPFeat: 3 },
  { id:10,  Keyword: 'myaio blog',               SearchIntent: ['I'],         Prev: 20,Curr: 16, Diff: '-4',PositionSerps: '-',   Traffic: 88, MonthlySVolume: 1700, CPC: 0.40, KD: 21, URL: 'https://myaio.com/blog',             SERPFeat: 1 },
  { id:11,  Keyword: 'myaio features',           SearchIntent: ['I','C'],     Prev: 14,Curr: 9,  Diff: '-5',PositionSerps: '⭐',   Traffic: 210,MonthlySVolume: 3700, CPC: 1.20, KD: 28, URL: 'https://myaio.com/features',         SERPFeat: 2 },
  { id:12,  Keyword: 'myaio contact',            SearchIntent: ['N'],         Prev: 6, Curr: 6,  Diff: '-', PositionSerps: '-',   Traffic: 60, MonthlySVolume: 1300, CPC: 0.10, KD: 10, URL: 'https://myaio.com/contact',         SERPFeat: 0 },
  { id:13,  Keyword: 'myaio vs competitor',      SearchIntent: ['C','I'],     Prev: 27,Curr: 23, Diff: '-4',PositionSerps: '-',   Traffic: 120,MonthlySVolume: 3100, CPC: 2.90, KD: 49, URL: 'https://myaio.com/compare/xyz',     SERPFeat: 0 },
  { id:14,  Keyword: 'how to use myaio',         SearchIntent: ['I'],         Prev: 30,Curr: 24, Diff: '-6',PositionSerps: '-',   Traffic: 140,MonthlySVolume: 2800, CPC: 0.70, KD: 25, URL: 'https://myaio.com/how-to',           SERPFeat: 1 },
  { id:15,  Keyword: 'myaio support',            SearchIntent: ['N'],         Prev: 5, Curr: 5,  Diff: '-', PositionSerps: '-',   Traffic: 85, MonthlySVolume: 2100, CPC: 0.10, KD: 11, URL: 'https://myaio.com/support',         SERPFeat: 0 },
  { id:16,  Keyword: 'myaio api',                SearchIntent: ['I','C'],     Prev: 19,Curr: 15, Diff: '-4',PositionSerps: '🔗',  Traffic: 150,MonthlySVolume: 3300, CPC: 1.80, KD: 36, URL: 'https://myaio.com/api',             SERPFeat: 2 },
  { id:17,  Keyword: 'myaio free trial',         SearchIntent: ['C','T'],     Prev: 11,Curr: 8,  Diff: '-3',PositionSerps: '🎁',  Traffic: 240,MonthlySVolume: 4800, CPC: 4.10, KD: 39, URL: 'https://myaio.com/trial',           SERPFeat: 3 },
  { id:18,  Keyword: 'download myaio app',       SearchIntent: ['N','T'],     Prev: 9, Curr: 7,  Diff: '-2',PositionSerps: '⬇️',  Traffic: 175,MonthlySVolume: 4100, CPC: 1.40, KD: 26, URL: 'https://myaio.com/download',        SERPFeat: 2 },
  { id:19,  Keyword: 'myaio review',             SearchIntent: ['I','C'],     Prev: 33,Curr: 28, Diff: '-5',PositionSerps: '-',   Traffic: 95, MonthlySVolume: 2200, CPC: 1.10, KD: 31, URL: 'https://myaio.com/reviews',         SERPFeat: 0 },
  { id:20,  Keyword: 'cancel myaio',             SearchIntent: ['N','T'],     Prev: 8, Curr: 8,  Diff: '-', PositionSerps: '-',   Traffic: 70, MonthlySVolume: 1600, CPC: 0.20, KD: 14, URL: 'https://myaio.com/cancel',          SERPFeat: 0 },
  { id:21,  Keyword: 'alternative to myaio',     SearchIntent: ['I','C'],     Prev: 29,Curr: 21, Diff: '-8',PositionSerps: '-',   Traffic: 200,MonthlySVolume: 5200, CPC: 2.30, KD: 47, URL: 'https://myaio.com/alternatives',     SERPFeat: 1 },
  { id:22,  Keyword: 'myaio careers',            SearchIntent: ['N'],         Prev: 16,Curr: 14, Diff: '-2',PositionSerps: '-',   Traffic: 30, MonthlySVolume: 900,  CPC: 0.00, KD: 9,  URL: 'https://myaio.com/careers',         SERPFeat: 0 },
  { id:23,  Keyword: 'myaio dashboard',          SearchIntent: ['N','C'],     Prev: 10,Curr: 9,  Diff: '-1',PositionSerps: '-',   Traffic: 110,MonthlySVolume: 2600, CPC: 0.60, KD: 19, URL: 'https://myaio.com/dashboard',       SERPFeat: 1 },
  { id:24,  Keyword: 'myaio coupon',             SearchIntent: ['C','T'],     Prev: 25,Curr: 19, Diff: '-6',PositionSerps: '🏷️',  Traffic: 260,MonthlySVolume: 6000, CPC: 3.90, KD: 40, URL: 'https://myaio.com/coupons',         SERPFeat: 2 },
]
})

const allPositions = buildOptionsFromList(positions.allPositions, 'Postion');
const positionStats = buildStats(positions.stats);
const positionType = ref(allPositions[0]?.key ??  null)

const handleSearchPosition = ({ domain, country ,domainType}) => {
  // Do your API call here
  console.log(domain,(domainType ?? metrics.domainType),country )
}

// Click outside handling
// const datePickerRef = ref(null)

// onMounted(() => {
//   // Add click outside event listener
//   document.addEventListener('click', handleClickOutside)
// })

// This is handled in the main onUnmounted hook below

// function handleClickOutside(event) {
//   if (datePickerRef.value && !datePickerRef.value.contains(event.target)) {
//     // Only close the dropdown if we're not in calendar view mode
//     if (!showCalendarView.value) {
//       showDatePickerDropdown.value = false
//     }
//     // Don't reset showCalendarView here to preserve state when reopening dropdown
//   }
// }

// const activeTab = ref('organic')
// const filterType = ref('new') // Default filter type
// const showDatePickerDropdown = ref(false)
// const showCalendarView = ref(false)
// const calendarMode = ref('recent') // 'recent' or 'monthly'
// const chartDataType = ref('traffic') // 'traffic', 'improved', or 'declined'
// const chartTimePeriod = ref('1m') // '1m', '6m', '1y', '2y', 'all'
// const currentMonth = ref(new Date().getMonth())
// const currentYear = ref(new Date().getFullYear())
// const nextMonth = ref((new Date().getMonth() + 1) % 12)
// const nextMonthYear = ref(new Date().getMonth() === 11 ? new Date().getFullYear() + 1 : new Date().getFullYear())
// const selectedStartDate = ref(new Date())
// const selectedEndDate = ref(new Date())
// const selectedDateRange = ref('Last 14 days') // Will be updated after formatDisplayDate is defined

// Search form data
// const searchForm = ref({
//   domain: 'brightpathseotest.com',
//   subdomain: 'subdomain',
//   country: 'AR'
// })

// Date picker data
// const dateRanges = [
//   {
//     title: 'Recent Data',
//     subtitle: 'Data will be shown daily',
//     options: [
//       { label: 'Last 24 hours', value: 'last_24_hours' },
//       { label: 'Last 2 days', value: 'last_2_days' },
//       { label: 'Last 7 days', value: 'last_7_days' },
//       { label: 'Last 14 days', value: 'last_14_days', selected: true },
//       { label: 'Last 28 days', value: 'last_28_days' },
//       { label: 'Custom (max 28 days)', value: 'custom_recent' }
//     ]
//   },
//   {
//     title: 'Historical Data',
//     subtitle: 'Data will be shown over full months',
//     options: [
//       { label: 'Last 1 month', value: 'last_1_month' },
//       { label: 'Last 3 months', value: 'last_3_months' },
//       { label: 'Last 6 months', value: 'last_6_months' },
//       { label: 'Last 1 year', value: 'last_1_year' },
//       { label: 'Custom month', value: 'custom_month' }
//     ]
//   }
// ]

// Date range methods
// const toggleDatePickerDropdown = () => {
//   if (showDatePickerDropdown.value) {
//     // Closing the dropdown
//     showDatePickerDropdown.value = false
//     // Don't reset showCalendarView here as we want to preserve the state when reopening
//   } else {
//     // Opening the dropdown
//     showDatePickerDropdown.value = true
//     // Only reset calendar view when initially opening the dropdown and not from a custom option
//     if (!showCalendarView.value) {
//       showCalendarView.value = false
//     }
//   }
// }

// const selectDateRange = (label, value) => {
//   if (value === 'custom_recent') {
//     showCalendarView.value = true
//     calendarMode.value = 'recent'
    
//     // Set default start and end dates for max 28 days
//     const endDate = new Date()
//     const startDate = new Date()
//     startDate.setDate(endDate.getDate() - 28)
//     selectedStartDate.value = startDate
//     selectedEndDate.value = endDate
    
//     // Keep the dropdown open when showing calendar view
//     showDatePickerDropdown.value = true
//     return
//   }
  
//   if (value === 'custom_month') {
//     showCalendarView.value = true
//     calendarMode.value = 'monthly'
    
//     // Set default to current month
//     const today = new Date()
//     const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1)
//     const lastDayOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0)
//     selectedStartDate.value = firstDayOfMonth
//     selectedEndDate.value = lastDayOfMonth
    
//     // Keep the dropdown open when showing calendar view
//     showDatePickerDropdown.value = true
//     return
//   }
  
//   // Calculate actual date range for predefined options
//   const endDate = new Date()
//   const startDate = new Date()
  
//   switch (value) {
//     case 'last_24_hours':
//       startDate.setDate(endDate.getDate() - 1)
//       break
//     case 'last_2_days':
//       startDate.setDate(endDate.getDate() - 2)
//       break
//     case 'last_7_days':
//       startDate.setDate(endDate.getDate() - 7)
//       break
//     case 'last_14_days':
//       startDate.setDate(endDate.getDate() - 14)
//       break
//     case 'last_28_days':
//       startDate.setDate(endDate.getDate() - 28)
//       break
//     case 'last_1_month':
//       startDate.setMonth(endDate.getMonth() - 1)
//       break
//     case 'last_3_months':
//       startDate.setMonth(endDate.getMonth() - 3)
//       break
//     case 'last_6_months':
//       startDate.setMonth(endDate.getMonth() - 6)
//       break
//     case 'last_1_year':
//       startDate.setFullYear(endDate.getFullYear() - 1)
//       break
//     default:
//       startDate.setDate(endDate.getDate() - 14) // Default to 14 days
//   }
  
//   // Set the actual dates
//   selectedStartDate.value = startDate
//   selectedEndDate.value = endDate
  
//   // Display the actual date range
//   selectedDateRange.value = `${formatDisplayDate(startDate)} - ${formatDisplayDate(endDate)}`
  
//   showDatePickerDropdown.value = false
//   showCalendarView.value = false
  
//   // Here you would handle the actual date filtering logic
  
//   // Refresh the table with the new date filter
//   nextTick(() => {
//     const activeTable = getCurrentDataTable()
//     if (activeTable?.dt) {
//       activeTable.dt.draw()
//     }
//   })
// }

// // Calendar methods
// const getDaysInMonth = (year, month) => {
//   return new Date(year, month + 1, 0).getDate()
// }

// const getFirstDayOfMonth = (year, month) => {
//   return new Date(year, month, 1).getDay()
// }

// const generateCalendarDays = (year, month) => {
//   const daysInMonth = getDaysInMonth(year, month)
//   const firstDay = getFirstDayOfMonth(year, month)
//   const days = []
  
//   // Add days from previous month
//   const daysInPrevMonth = getDaysInMonth(year, month - 1 < 0 ? 11 : month - 1)
//   const prevYear = month === 0 ? year - 1 : year
//   const prevMonth = month === 0 ? 11 : month - 1
  
//   for (let i = 0; i < firstDay; i++) {
//     const day = daysInPrevMonth - firstDay + i + 1
//     days.push({
//       day,
//       month: prevMonth,
//       year: prevYear,
//       isCurrentMonth: false,
//       date: new Date(prevYear, prevMonth, day)
//     })
//   }
  
//   // Add days of current month
//   for (let i = 1; i <= daysInMonth; i++) {
//     days.push({
//       day: i,
//       month,
//       year,
//       isCurrentMonth: true,
//       date: new Date(year, month, i)
//     })
//   }
  
//   // Add days from next month
//   const totalDaysToShow = Math.ceil((firstDay + daysInMonth) / 7) * 7
//   const daysToAddFromNextMonth = totalDaysToShow - days.length
//   const nextYear = month === 11 ? year + 1 : year
//   const nextMonthVal = (month + 1) % 12
  
//   for (let i = 1; i <= daysToAddFromNextMonth; i++) {
//     days.push({
//       day: i,
//       month: nextMonthVal,
//       year: nextYear,
//       isCurrentMonth: false,
//       date: new Date(nextYear, nextMonthVal, i)
//     })
//   }
  
//   return days
// }

// const formatDate = (date) => {
//   return date ? `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}` : ''
// }

// const formatDisplayDate = (date) => {
//   const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
//   return date ? `${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}` : ''
// }

// Initialize default date range (last 14 days)
// const endDate = new Date()
// const startDate = new Date()
// startDate.setDate(endDate.getDate() - 14)
// selectedStartDate.value = startDate
// selectedEndDate.value = endDate
// selectedDateRange.value = `${formatDisplayDate(startDate)} - ${formatDisplayDate(endDate)}`

// const isDateSelected = (date) => {
//   if (!selectedStartDate.value || !selectedEndDate.value) return false
  
//   const checkDate = new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime()
//   const start = new Date(selectedStartDate.value.getFullYear(), selectedStartDate.value.getMonth(), selectedStartDate.value.getDate()).getTime()
//   const end = new Date(selectedEndDate.value.getFullYear(), selectedEndDate.value.getMonth(), selectedEndDate.value.getDate()).getTime()
  
//   return checkDate >= start && checkDate <= end
// }

// const isStartDate = (date) => {
//   if (!selectedStartDate.value) return false
//   return date.getDate() === selectedStartDate.value.getDate() &&
//          date.getMonth() === selectedStartDate.value.getMonth() &&
//          date.getFullYear() === selectedStartDate.value.getFullYear()
// }

// const isEndDate = (date) => {
//   if (!selectedEndDate.value) return false
//   return date.getDate() === selectedEndDate.value.getDate() &&
//          date.getMonth() === selectedEndDate.value.getMonth() &&
//          date.getFullYear() === selectedEndDate.value.getFullYear()
// }

// const isInRange = (date) => {
//   if (!selectedStartDate.value || !selectedEndDate.value) return false
  
//   const checkDate = new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime()
//   const start = new Date(selectedStartDate.value.getFullYear(), selectedStartDate.value.getMonth(), selectedStartDate.value.getDate()).getTime()
//   const end = new Date(selectedEndDate.value.getFullYear(), selectedEndDate.value.getMonth(), selectedEndDate.value.getDate()).getTime()
  
//   return checkDate > start && checkDate < end
// }


// const isToday = (date) => {
//   const today = new Date()
//   return date.getDate() === today.getDate() &&
//     date.getMonth() === today.getMonth() &&
//     date.getFullYear() === today.getFullYear()
// }

// const selectDate = (date) => {
//   if (!selectedStartDate.value || (selectedStartDate.value && selectedEndDate.value)) {
//     selectedStartDate.value = new Date(date)
//     selectedEndDate.value = null
//   } else {
//     if (date < selectedStartDate.value) {
//       selectedEndDate.value = selectedStartDate.value
//       selectedStartDate.value = new Date(date)
//     } else {
//       selectedEndDate.value = new Date(date)
//     }
//   }
// }

// const prevMonth = () => {
//   currentMonth.value--
//   if (currentMonth.value < 0) {
//     currentMonth.value = 11
//     currentYear.value--
//   }
//   updateNextMonth()
// }

// const nextMonthFunc = () => {
//   currentMonth.value++
//   if (currentMonth.value > 11) {
//     currentMonth.value = 0
//     currentYear.value++
//   }
//   updateNextMonth()
// }

// const updateNextMonth = () => {
//   nextMonth.value = (currentMonth.value + 1) % 12
//   nextMonthYear.value = currentMonth.value === 11 ? currentYear.value + 1 : currentYear.value
// }

// const applyCustomDateRange = () => {
//   if (selectedStartDate.value && selectedEndDate.value) {
//     const formattedStart = formatDisplayDate(selectedStartDate.value)
//     const formattedEnd = formatDisplayDate(selectedEndDate.value)
//     selectedDateRange.value = `${formattedStart} - ${formattedEnd}`
//     showDatePickerDropdown.value = false
//     showCalendarView.value = false
    
//     // Refresh the table with the new date filter
//     nextTick(() => {
//       const activeTable = getCurrentDataTable()
//       if (activeTable?.dt) {
//         activeTable.dt.draw()
//       }
//     })
//   }
// }

// Function to initialize charts
// const initCharts = () => {
//   initActiveChart();
// }

// Function to initialize the active tab's chart
// const initActiveChart = () => {
//   if (activeTab.value === 'organic') {
//     // Make sure we dispose any existing chart first to prevent memory leaks
//     if (organicChart.value) {
//       organicChart.value.dispose();
//     }
    
//     if (organicChartRef.value) {
//       console.log('Initializing organic chart');
//       organicChart.value = echarts.init(organicChartRef.value, 'dark');
//       renderChart(organicChart.value, chartData.value.organic);
//       updateChartData('organic');
//     }
//   } else if (activeTab.value === 'paid') {
//     // Make sure we dispose any existing chart first to prevent memory leaks
//     if (paidChart.value) {
//       paidChart.value.dispose();
//     }
    
//     if (paidChartRef.value) {
//       console.log('Initializing paid chart');
//       paidChart.value = echarts.init(paidChartRef.value, 'dark');
//       renderChart(paidChart.value, chartData.value.paid);
//       updateChartData('paid');
//     }
//   }
// }

// Function to render chart with data
// const renderChart = (chart, data) => {
//   const option = {
//     backgroundColor: 'transparent',
//     tooltip: {
//       trigger: 'axis',
//       axisPointer: {
//         type: 'shadow'
//       }
//     },
//     legend: {
//       data: ['Traffic', 'Improved', 'Declined'],
//       textStyle: {
//         color: '#9ca3af'
//       },
//       top: 0,
//       selected: {
//         'Traffic': true,
//         'Improved': true,
//         'Declined': true
//       }
//     },
//     grid: {
//       left: '3%',
//       right: '4%',
//       bottom: '3%',
//       top: 40,
//       containLabel: true
//     },
//     xAxis: [
//       {
//         type: 'category',
//         data: data.dates,
//         axisTick: {
//           show: false
//         },
//         axisLine: {
//           lineStyle: {
//             color: '#374151'
//           }
//         },
//         axisLabel: {
//           color: '#9ca3af',
//           fontSize: 10
//         }
//       }
//     ],
//     yAxis: [
//       {
//         type: 'value',
//         name: '',
//         min: 0,
//         max: 3000,
//         interval: 500,
//         axisLabel: {
//           color: '#9ca3af',
//           formatter: '{value}'
//         },
//         axisLine: {
//           show: false
//         },
//         splitLine: {
//           lineStyle: {
//             color: '#374151',
//             type: 'dashed'
//           }
//         }
//       }
//     ],
//     series: [
//       {
//         name: 'Traffic',
//         type: 'line',
//         smooth: false,
//         showSymbol: false,
//         itemStyle: {
//           color: '#60a5fa'
//         },
//         areaStyle: {
//           color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
//             {
//               offset: 0,
//               color: 'rgba(96, 165, 250, 0.3)'
//             },
//             {
//               offset: 1,
//               color: 'rgba(96, 165, 250, 0.0)'
//             }
//           ])
//         },
//         data: data.traffic
//       },
//       {
//         name: 'Improved',
//         type: 'bar',
//         stack: 'changes',
//         barWidth: 4,
//         emphasis: {
//           focus: 'series'
//         },
//         itemStyle: {
//           color: '#34d399'
//         },
//         data: data.improved
//       },
//       {
//         name: 'Declined',
//         type: 'bar',
//         stack: 'changes',
//         barWidth: 4,
//         emphasis: {
//           focus: 'series'
//         },
//         itemStyle: {
//           color: '#f87171'
//         },
//         data: data.declined
//       }
//     ]
//   };
  
//   chart.setOption(option);
// }

// Function to update chart data based on selected filters
// const updateChartData = (type = 'organic') => {
//   console.log('Updating chart data for', type, 'with data type:', chartDataType.value, 'and time period:', chartTimePeriod.value);
//   const currentData = type === 'organic' ? chartData.value.organic : chartData.value.paid
  
//   // Determine the number of data points based on the selected time period
//   let dataPoints = 14; // Default
//   switch (chartTimePeriod.value) {
//     case '1m':
//       dataPoints = 30;
//       break;
//     case '6m':
//       dataPoints = 180;
//       break;
//     case '1y':
//       dataPoints = 365;
//       break;
//     case '2y':
//       dataPoints = 730;
//       break;
//     case 'all':
//       dataPoints = 1095;
//       break;
//   }
  
//   // Generate dates array (for demonstration, in a real app this would come from API)
//   const dates = [];
//   const now = new Date();
//   for (let i = dataPoints - 1; i >= 0; i--) {
//     const date = new Date(now);
//     date.setDate(date.getDate() - i);
//     const formattedDate = `${date.toLocaleString('default', { month: 'short' })} ${date.getDate()}`;
//     dates.push(formattedDate);
//   }
//   currentData.dates = dates;
  
//   // In a real application, you would fetch this data from an API
//   // For now, let's generate random data for demonstration
//   const traffic = Array(dataPoints).fill(0).map(() => Math.floor(Math.random() * 2000) + 500);
//   const improved = Array(dataPoints).fill(0).map(() => Math.floor(Math.random() * 200) + 50);
//   const declined = Array(dataPoints).fill(0).map(() => Math.floor(Math.random() * 100) + 20);
  
//   currentData.traffic = traffic;
//   currentData.improved = improved;
//   currentData.declined = declined;
  
//   const chart = type === 'organic' ? organicChart.value : paidChart.value;
//   if (chart) {
//     console.log('Rendering updated chart data');
//     renderChart(chart, currentData);
    
//     // Force a redraw by explicitly triggering a resize
//     nextTick(() => {
//       chart.resize();
//     });
//   } else {
//     console.log('Chart not available for', type);
//   }
// }

// Handle window resize
// const handleResize = () => {
//   if (organicChart.value) {
//     organicChart.value.resize()
//   }
//   if (paidChart.value) {
//     paidChart.value.resize()
//   }
// }

// onMounted(() => {
//   // Add click outside event listener
//   document.addEventListener('click', handleClickOutside)
  
//   // Add resize event listener
//   window.addEventListener('resize', handleResize)
  
//   // Set empty data explicitly (no API call for now)
//   organicStats.value = { total: 0 }
//   paidStats.value = { total: 0 }
//   organicRows.value = []
//   paidRows.value = []
  
//   // Initialize charts after DOM is updated with a slightly longer timeout
//   // to ensure refs are properly mounted
//   setTimeout(() => {
//     nextTick(() => {
//       // Only initialize the active tab's chart on initial load
//       initActiveChart();
//     })
//   }, 100)
// })

// onUnmounted(() => {
//   document.removeEventListener('click', handleClickOutside)
//   window.removeEventListener('resize', handleResize)
  
//   // Dispose charts to prevent memory leaks
//   if (organicChart.value) {
//     organicChart.value.dispose()
//   }
//   if (paidChart.value) {
//     paidChart.value.dispose()
//   }
// })

// DataTable refs
// const organicDataTable = ref(null)
// const paidDataTable = ref(null)

// Chart refs
// const organicChartRef = ref(null)
// const paidChartRef = ref(null)
// const organicChart = shallowRef(null)
// const paidChart = shallowRef(null)

// Stats data
// const organicStats = ref({ total: 0 })
// const paidStats = ref({ total: 0 })

// Table data
// const organicRows = ref([])
// const paidRows = ref([])

// Chart data
// const chartData = ref({
//   organic: {
//     dates: ['Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000'],
//     traffic: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
//     improved: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
//     declined: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
//   },
//   paid: {
//     dates: ['Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000', 'Jan 2000', 'Jan 2000', 'Jan 2023', 'Jan 2000'],
//     traffic: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
//     improved: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
//     declined: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
//   }
// })

// No data SVG
// const noDataSVG = `
//   <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 0;">
//     <svg style="margin-bottom: 16px;" width="64" height="41" viewBox="0 0 64 41" xmlns="http://www.w3.org/2000/svg">
//       <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
//         <ellipse cx="32" cy="33" rx="32" ry="7" fill="#2d3748"></ellipse>
//         <g fill-rule="nonzero" fill="#4a5568">
//           <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path>
//           <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"></path>
//         </g>
//       </g>
//     </svg>
//     <div style="color: #a0aec0; font-size: 16px;">No data</div>
//   </div>
// `

// DataTable options
// const dataTableOptions = {
//   searching: false,
//   dom: 'rtip', // Removed 'l' which shows the entries per page dropdown
//   pageLength: 10,
//   responsive: true,
//   scrollX: true, // Enable horizontal scrolling
//   scrollCollapse: true, // Enable scroll collapse
//   lengthChange: false, // Hide length changing option
//   language: {
//     emptyTable: noDataSVG,
//     zeroRecords: noDataSVG,
//     paginate: {
//       next: 'Next Page',
//       previous: 'Prev'
//     },
//     info: '_START_-_END_ results',
//     lengthMenu: "" // Hide the "entries per page" text
//   },
//   order: [[1, 'desc']] // Sort by traffic column descending
// }

// DataTable columns
// const columns = [
//   { 
//     title: 'KEYWORD', 
//     data: 'keyword',
//     render: function(data, type, row) {
//       if (!data) return '-'
//       return `<a href="#" class="text-blue-600 hover:underline">${data}</a>`
//     }
//   },
//   { 
//     title: 'SEARCH INTENT', 
//     data: 'searchIntent',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'PREV', 
//     data: 'previous',
//     className: 'text-center',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'CURR', 
//     data: 'current',
//     className: 'text-center',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'DIFF', 
//     data: 'difference',
//     className: 'text-center',
//     render: function(data, type, row) {
//       if (!data) return '-'
//       const val = parseInt(data)
//       const textClass = val > 0 ? 'text-green-500' : val < 0 ? 'text-red-500' : ''
//       const prefix = val > 0 ? '+' : ''
//       return `<span class="${textClass}">${prefix}${data}</span>`
//     }
//   },
//   { 
//     title: 'TRAFFIC', 
//     data: 'traffic',
//     className: 'text-right',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'MONTHLY S. VOLUME', 
//     data: 'volume',
//     className: 'text-right',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'CPC', 
//     data: 'cpc',
//     className: 'text-right',
//     render: function(data, type, row) {
//       if (!data) return '-'
//       return '$' + data
//     }
//   },
//   { 
//     title: 'KD', 
//     data: 'kd',
//     className: 'text-right',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'SERP FEAT.',
//     data: 'serpFeatures',
//     render: function(data, type, row) {
//       return data || '-'
//     }
//   },
//   { 
//     title: 'URL', 
//     data: 'url',
//     render: function(data, type, row) {
//       if (!data) return '-'
//       return `<a href="${data}" class="text-blue-600 hover:underline truncate block max-w-[200px]">${data}</a>`
//     }
//   }
// ]

// Watch for changes in showCalendarView to force rerender
// watch(showCalendarView, (newValue) => {
//   if (newValue) {
    
//     // Force refresh to make sure everything is visible
//     nextTick(() => {
//       // Update any calendar-related computations if needed
//     })
//   }
// })

// Computed properties
// const currentStats = computed(() =>
//   activeTab.value === 'organic' ? organicStats.value : paidStats.value
// )

// const currentRows = computed(() =>
//   activeTab.value === 'organic' ? organicRows.value : paidRows.value
// )

// const getCurrentDataTable = () => {
//   return activeTab.value === 'organic' ? organicDataTable.value : paidDataTable.value
// }

// Methods
// const handleSearch = async () => {
//   console.log('Searching with:', searchForm.value)
//   // Add search logic here
// }

// const switchTab = (newTab) => {
//   activeTab.value = newTab
  
//   // Trigger DataTable refresh after tab switch
//   nextTick(() => {
//     setTimeout(() => {
//       // Refresh DataTable
//       const activeTable = getCurrentDataTable()
//       if (activeTable?.dt) {
//         try {
//           activeTable.dt.draw()
//         } catch (error) {
//           console.error('Tab switch error:', error)
//         }
//       }
      
//       // Use our new initActiveChart function that handles everything for us
//       console.log('Tab switched to', activeTab.value);
//       initActiveChart();
      
//     }, 200) // Increased timeout to ensure DOM is ready
//   })
// }

// const setFilterType = (type) => {
//   filterType.value = type
//   // Here you would add logic to filter the data based on the type
//   console.log('Filter type set to:', type)
  
//   // Refresh the table with the new filter
//   nextTick(() => {
//     const activeTable = getCurrentDataTable()
//     if (activeTable?.dt) {
//       activeTable.dt.draw()
//     }
//   })
// }

// Set chart data type (Traffic, Improved, Declined) and update chart
// const setChartDataType = (type) => {
//   chartDataType.value = type
//   console.log('Chart data type set to:', type)
  
//   // Update the current chart
//   nextTick(() => {
//     updateChartData(activeTab.value)
//   })
// }

// Set chart time period (1M, 6M, 1Y, 2Y, All time) and update chart
// const setChartTimePeriod = (period) => {
//   chartTimePeriod.value = period
//   console.log('Chart time period set to:', period)
  
//   // Update the current chart
//   nextTick(() => {
//     updateChartData(activeTab.value)
//   })
// }

// Load data on mount is now handled in the main onMounted hook above
</script>

<style scoped>
/* DataTable custom styling */
:deep(.datatable-container) {
  overflow: auto;
  width: 100%;
}

:deep(.datatable-container table) {
  width: 100%;
  font-size: 0.875rem;
  min-width: 1200px; /* Ensure table has a minimum width to force scrolling */
}

:deep(.datatable-container thead) {
  background-color: #1a1c23;
}

:deep(.datatable-container thead th) {
  padding: 0.75rem 1rem;
  font-size: 0.75rem;
  font-weight: 500;
  color: #9ca3af;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  text-align: left;
}

:deep(.datatable-container tbody tr) {
  border-bottom: 1px solid #374151;
  background-color: #fff;
}

:deep(.datatable-container tbody tr:hover) {
  background-color: #1f2937;
}

:deep(.datatable-container tbody td) {
  padding: 1rem;
  color: #d1d5db;
  border-color: #374151;
}

:deep(.datatable-container .dataTables_wrapper) {
  padding: 0;
  width: 100%;
  overflow-x: auto;
}

:deep(.datatable-container .dataTables_scroll) {
  width: 100%;
}

:deep(.datatable-container .dataTables_scrollBody) {
  overflow-x: auto;
  border-bottom: none;
}

:deep(.datatable-container .dataTables_length),
:deep(.datatable-container .dataTables_filter),
:deep(.datatable-container .dataTables_info[aria-live="polite"]:contains("entries")) {
  display: none !important;
}

:deep(.datatable-container .dataTables_info) {
  font-size: 0.875rem;
  color: #9ca3af;
  padding: 1rem 0;
}

:deep(.datatable-container .dataTables_paginate) {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem 0;
}

:deep(.datatable-container .dataTables_paginate .paginate_button) {
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  color: #9ca3af;
  border-radius: 0.375rem;
  transition: all 0.2s;
}

:deep(.datatable-container .dataTables_paginate .paginate_button:hover) {
  background-color: #374151;
}

:deep(.datatable-container .dataTables_paginate .paginate_button.current) {
  background-color: #4B5563;
  color: white;
}

:deep(.datatable-container .dataTables_paginate .paginate_button.disabled) {
  color: #6b7280;
  cursor: not-allowed;
}

/* Filter styling */
.filter-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 38px;
  padding: 0 16px;
  background: white;
  color: #111827;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.2s;
}

.filter-btn:hover {
  background-color: #f9fafb;
}

.filter-btn.active {
  background-color: #7c3aed;
  color: white;
  border-color: #7c3aed;
}

/* Fix DataTable pagination styling */
:deep(.dataTables_paginate .paginate_button.previous),
:deep(.dataTables_paginate .paginate_button.next) {
  background: #1f2937;
  border: 1px solid #374151;
  color: #e5e7eb !important;
  padding: 6px 12px;
  border-radius: 6px;
}

:deep(.dataTables_paginate .paginate_button.previous:hover),
:deep(.dataTables_paginate .paginate_button.next:hover) {
  background: #374151;
  color: white !important;
}

/* Ensure correct text colors for links in table */
:deep(.datatable-container a) {
  color: #60a5fa;
}

:deep(.datatable-container a:hover) {
  text-decoration: underline;
}

/* Custom scrollbar for better visibility */
:deep(.datatable-container::-webkit-scrollbar) {
  height: 8px;
  width: 8px;
}

:deep(.datatable-container::-webkit-scrollbar-track) {
  background: #1a1c23;
}

:deep(.datatable-container::-webkit-scrollbar-thumb) {
  background: #4b5563;
  border-radius: 4px;
}

:deep(.datatable-container::-webkit-scrollbar-thumb:hover) {
  background: #6b7280;
}

/* Date picker dropdown styling */
.date-picker-dropdown {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  border: 1px solid #e5e7eb;
  max-height: 80vh; /* Increased viewport height for better visibility */
  overflow-y: auto; /* Allow the dropdown to scroll */
}

.date-range-option {
  transition: all 0.2s;
  padding: 8px 12px;
  margin: 4px 0;
  white-space: nowrap;
  overflow: visible;
  line-height: 1.4;
}

.date-range-option:hover {
  background-color: #f9fafb;
}

.date-range-option.active {
  background-color: #ede9fe;
  color: #6d28d9;
  font-weight: 500;
}

.standard-date-view {
  max-height: none; /* Remove max height constraint */
  overflow-y: visible; /* Don't add scroll to this element */
}

.date-range-section {
  min-height: auto;
  padding-top: 10px;
  padding-bottom: 10px;
}

/* Calendar styling */
.aspect-square {
  aspect-ratio: 1 / 1;
}

.calendar-day {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.875rem;
  border-radius: 9999px;
  cursor: pointer;
  transition: all 0.2s;
}

.calendar-container {
  margin-bottom: 1rem;
}

.calendar-days {
  margin-bottom: 0.5rem;
}

.calendar-day:hover {
  background-color: #f9fafb;
}

.calendar-day.other-month {
  color: #9ca3af;
}

.calendar-day.selected {
  background-color: #7c3aed;
  color: white;
}

.calendar-day.today:not(.selected) {
  border: 1px solid #7c3aed;
}

.calendar-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1rem;
}

.calendar-month {
  font-size: 1rem;
  font-weight: 500;
}

/* Calendar specific styling */
.calendar-view {
  min-height: auto; /* Allow natural height */
  max-height: none; /* No height constraint */
  display: flex;
  flex-direction: row;
  width: 100%;
}

.calendar-section {
  overflow-y: visible; /* Don't add scroll here */
  min-height: auto;
  max-height: none;
  flex: 1;
}

.calendar-options {
  overflow-y: visible; /* Don't add scroll here */
  min-height: auto;
  max-height: none;
  width: 260px; /* Fixed width */
}

/* Custom scrollbar styling - only for the main dropdown */
.date-picker-dropdown::-webkit-scrollbar {
  width: 5px;
}

.date-picker-dropdown::-webkit-scrollbar-track {
  background: transparent;
}

.date-picker-dropdown::-webkit-scrollbar-thumb {
  background-color: rgba(156, 163, 175, 0.5);
  border-radius: 20px;
}

.date-picker-dropdown::-webkit-scrollbar-thumb:hover {
  background-color: rgba(156, 163, 175, 0.7);
}

/* Chart styling */
.chart-container {
  border: 1px solid #374151;
  transition: all 0.3s;
}

.chart-container:hover {
  border-color: #4B5563;
}
</style>
