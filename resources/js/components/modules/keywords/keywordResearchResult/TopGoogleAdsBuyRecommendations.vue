<template>
  <div class="ads-card">
    <!-- Title -->
    <div class="ads-header">Top Google Ads Buy Recommendations</div>

    <!-- Column headers -->
    <div class="ads-head">
      <div class="ads-headrow">
        <!-- left -->
        <div class="hd-name">KEYWORD</div>

        <!-- middle -->
        <div class="hd-middle">PURCHASE RATING</div>

        <!-- right (3 mini columns) -->
        <div class="hd-metrics" role="group" aria-label="metrics columns">
          <span class="hd-col">
            MONTHLY<br />SEARCH VOLUME
          </span>
          <span class="hd-col">CPC</span>
          <span class="hd-col">
            COMPETITORS<br />WHO BOUGHT
          </span>
        </div>
      </div>
    </div>

    <!-- Data rows -->
    <div class="ads-list">
      <div
        v-for="(item, i) in recommendations"
        :key="i"
        class="ads-row"
      >
        <!-- Name (left) -->
        <a class="ads-name" href="javascript:void(0)">{{ item.name }}</a>

        <!-- Pill + tiny progress (middle) -->
        <div class="ads-middle">
          <span class="badge">
            <span class="dot"></span>
            {{ item.tier }}
          </span>

          <div class="progress">
            <div class="bar" :style="{ width: item.score + '%' }"></div>
          </div>
        </div>

        <!-- Right aligned mini columns -->
        <div class="ads-metrics">
          <span class="metric">{{ item.value1 }}</span>
          <span class="metric">{{ item.value2 }}</span>

          <button class="mini-dd" aria-label="competitors who bought">
            <span>{{ item.qty }}</span>
            <svg width="12" height="12" viewBox="0 0 24 24" class="dd-icon" aria-hidden="true">
              <path fill="currentColor" d="M7 10l5 5 5-5z" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

// score = % to fill the tiny orange line
const recommendations = ref([
  { name: 'antioch shorts',                    tier: 'Average', score: 40,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'tom and teddy bathing suits',       tier: 'Average', score: 55,  value1: '90',  value2: '$4', qty: 1 },
  { name: 'garage department store',           tier: 'Average', score: 30,  value1: '40',  value2: '$0', qty: 1 },
  { name: 'garage socks',                      tier: 'Average', score: 65,  value1: '70',  value2: '$6', qty: 1 },
  { name: 'joyboutique',                       tier: 'Average', score: 20,  value1: '210', value2: '$0', qty: 1 },
  { name: 'womens garage',                     tier: 'Average', score: 35,  value1: '70',  value2: '$0', qty: 1 },
  { name: 'crop top and skirt set forever 21', tier: 'Average', score: 25,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'christina tosi jeans',              tier: 'Average', score: 25,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'garage clothing store nyc',         tier: 'Average', score: 30,  value1: '40',  value2: '$0', qty: 1 },
  { name: 'garage clothing size guide',        tier: 'Average', score: 30,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'garage tank top',                   tier: 'Average', score: 80,  value1: '10K', value2: '$0', qty: 1 },
  { name: 'garage bras',                       tier: 'Average', score: 55,  value1: '90',  value2: '$1', qty: 1 },
  { name: 'josh v blazer',                     tier: 'Average', score: 15,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'garage pants size chart',           tier: 'Average', score: 22,  value1: '20',  value2: '$0', qty: 1 },
  { name: 'crispina jeans dupe',               tier: 'Average', score: 5,   value1: '0',   value2: '$0', qty: 1 },
  { name: 'ymi jeans model sofia',             tier: 'Average', score: 5,   value1: '0',   value2: '$0', qty: 1 },
  { name: 'new york city crop top',            tier: 'Average', score: 85,  value1: '210', value2: '$1', qty: 1 },
  { name: 'shopliv3',                          tier: 'Average', score: 12,  value1: '10',  value2: '$0', qty: 1 },
  { name: 'tumblr tennis skirt',               tier: 'Average', score: 18,  value1: '20',  value2: '$0', qty: 1 },
  { name: 'the garage jeans',                  tier: 'Average', score: 28,  value1: '30',  value2: '$0', qty: 1 },
])
</script>

<style scoped>
/* Card shell */
.ads-card {
  background: #fff;
  border: 1px solid #E5E7EB;
  border-radius: 8px;
  box-shadow: 0 1px 2px rgba(0,0,0,.04);
}

/* Title */
.ads-header {
  font-weight: 600;
  font-size: 14px;
  color: #111827;
  padding: 12px 16px;
  border-bottom: 1px solid #E5E7EB;
  background: #F9FAFB;
}

/* Column headers */
.ads-head {
  padding: 8px 8px;
  border-bottom: 1px solid #E5E7EB;
  background: #FFFFFF;
}
.ads-headrow {
  display: grid;
  grid-template-columns: 1fr 220px 200px; /* left | middle | right (fixed) */
  align-items: center;
  padding: 4px 8px;
}
.ads-headrow .hd-name,
.ads-headrow .hd-middle,
.ads-headrow .hd-metrics .hd-col {
  font-size: 11px;
  font-weight: 600;
  color: #6B7280;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.hd-metrics {
  display: grid;
  grid-template-columns: 60px 56px 48px; /* volume | cpc | competitors */
  gap: 12px;
  justify-items: center;  /* center header labels to avoid drift */
  text-align: center;     /* keep multi-line headers centered */
}
.hd-name { text-align: left; }
.hd-middle { justify-self: start; }

/* Data list */
.ads-list { padding: 6px 8px; }

/* Row */
.ads-row {
  display: grid;
  grid-template-columns: 1fr 220px 200px; /* must match header */
  align-items: center;
  padding: 6px 8px;
  border-bottom: 1px solid #EEF2F7;
}
.ads-row:last-child { border-bottom: 0; }

/* Left – blue link */
.ads-name {
  color: #1D4ED8;
  text-decoration: none;
  font-size: 13px;
  line-height: 18px;
}
.ads-name:hover { text-decoration: underline; }

/* Middle */
.ads-middle {
  display: grid;
  grid-template-columns: auto 1fr;
  align-items: center;
  gap: 16px;
  justify-self: start;
}
.badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: #F97316;
  background: #FFF3E9;
  padding: 2px 8px;
  border-radius: 9999px;
  border: 1px solid #FFE1C8;
}
.badge .dot {
  width: 6px; height: 6px; border-radius: 50%;
  background: #F97316;
}

/* Progress bar */
.progress {
  width: 140px;
  height: 4px;
  background: #E5E7EB;
  border-radius: 9999px;
  overflow: hidden;
}
.bar {
  height: 100%;
  background: #F97316;
  border-radius: 9999px;
}

/* Right metrics (values stay right-aligned) */
.ads-metrics {
  display: grid;
  grid-template-columns: 60px 56px 48px;
  align-items: center;
  justify-items: end;  /* numbers flush right for readability */
  gap: 12px;
  justify-self: end;
}
.metric {
  font-size: 12px;
  color: #374151;
  min-width: 40px;
  text-align: right;
}

/* Dropdown */
.mini-dd {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  height: 26px;
  padding: 0 8px;
  border: 1px solid #E5E7EB;
  border-radius: 6px;
  background: #fff;
  color: #111827;
  font-size: 12px;
}
.mini-dd .dd-icon { opacity: .7; }
.mini-dd:hover { background: #F9FAFB; }
</style>
111