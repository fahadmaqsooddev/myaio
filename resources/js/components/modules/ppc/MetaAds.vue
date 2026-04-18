<template>
  <div class="p-8 bg-[#0F1014] min-h-screen text-white">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-3xl font-bold mb-6">MY AIO Meta Ads</h1>
      <div class="bg-[#18191C] rounded-lg p-6 border border-[#23242A]">

        <!-- Top metrics row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <MetricCard v-for="metric in metrics" :key="metric.label" :label="metric.label" :value="metric.value"
            :sub="metric.sub" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Campaign Performance -->
          <div class="bg-[#23242A] p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Campaign Performance</h3>
            <div class="space-y-3">
              <div v-for="camp in overview.campaignPerformance" :key="camp.name"
                class="flex justify-between items-center p-3 bg-[#2A2B32] rounded">
                <div>
                  <p class="text-white font-medium">{{ camp.name }}</p>
                  <p class="text-gray-400 text-sm">{{ camp.channel }} • {{ camp.status }}</p>
                </div>
                <div class="text-right">
                  <p class="text-white font-semibold">
                    {{ formatCurrency(camp.spent, camp.currency) }}
                  </p>
                  <p class="text-gray-400 text-sm">Spent</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Platform Breakdown -->
          <div class="bg-[#23242A] p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Platform Breakdown</h3>
            <div class="space-y-4">
              <div v-for="plat in overview.platformBreakdown" :key="plat.platform"
                class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                  <div class="w-3 h-3 rounded-full"
                    :style="{ backgroundColor: platformColors[plat.platform] || '#888' }"></div>
                  <span class="text-gray-300">{{ plat.platform }}</span>
                </div>
                <div class="text-right">
                  <p class="text-white font-semibold">
                    {{ formatCurrency(plat.spent, plat.currency) }}
                  </p>
                  <p class="text-gray-400 text-sm">{{ plat.percent }}% of spend</p>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6">
              <h4 class="text-white font-medium mb-3">Quick Actions</h4>
              <div class="space-y-2">
                <button v-for="action in quickActions" :key="action"
                  class="w-full text-left p-2 bg-[#2A2B32] rounded hover:bg-[#3A3B42] transition-colors text-sm">
                  {{ action }}
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import MetricCard from './MetricCard.vue'

export default {
  components: { MetricCard },
  setup() {
    const overview = ref({
      activeCampaigns: { count: 0, change: 0, period: '' },
      totalSpend: { amount: 0, currency: 'USD', period: '' },
      avgCpm: { amount: 0, currency: 'USD', change: 0, compareTo: '' },
      campaignPerformance: [],
      platformBreakdown: []
    })

    // map brand colors
    const platformColors = {
      Facebook: '#1877F2',
      Instagram: '#E4405F'
    }

    // fetch on mount
    onMounted(async () => {
      try {
        const { data } = await axios.get('/api/ppc/meta-ads')
        Object.assign(overview.value, data.data)
      } catch (err) {
        console.error('Failed to load meta-ads overview:', err)
      }
    })

    // metric cards
    const metrics = computed(() => {
      const o = overview.value
      return [
        {
          label: 'Active Campaigns',
          value: o.activeCampaigns.count,
          sub: `+${o.activeCampaigns.change} this ${o.activeCampaigns.period}`
        },
        {
          label: 'Total Spend',
          value: formatCurrency(o.totalSpend.amount, o.totalSpend.currency),
          sub: `This ${o.totalSpend.period}`
        },
        {
          label: 'Avg. CPM',
          value: formatCurrency(o.avgCpm.amount, o.avgCpm.currency),
          sub: `+${o.avgCpm.change} vs ${o.avgCpm.compareTo}`
        }
      ]
    })

    const quickActions = [
      'Create Facebook Campaign',
      'Create Instagram Campaign',
      'Audience Insights'
    ]

    function formatCurrency(amount, currency) {
      return new Intl.NumberFormat(undefined, {
        style: 'currency', currency
      }).format(amount)
    }

    return {
      overview,
      metrics,
      quickActions,
      formatCurrency,
      platformColors
    }
  }
}
</script>

<style scoped></style>
