<template>
    <div class="relative w-full h-full">
      <ChartRenderer
        type="bubble"
        :data="chartJsData"
        :options="chartOptions"
        :plugins="[domIconOverlay]"
      />
    </div>
  </template>
  
  <script setup>
  import { computed } from 'vue'
  import ChartRenderer from '@/components/common/ChartRenderer.vue'
  
  const props = defineProps({
    items: { type: Array, required: true },
    xKey: { type: String, default: 'organic_keywords' },
    yKey: { type: String, default: 'organic_traffic' },
    sizeKey: { type: String, default: 'traffic_cost' },
    labelKey: { type: String, default: 'website' },
    defaultIconUrl: {
      type: String,
      default: 'https://www.google.com/s2/favicons?domain=competitor.io&sz=64'
    },
    minRadius: { type: Number, default: 12 },
    maxRadius: { type: Number, default: 48 }
  })
  
  const clamp = (v,a,b)=>Math.max(a,Math.min(b,v))
  const rFor = v => clamp(Math.sqrt(Number(v||0)), props.minRadius, props.maxRadius)
  const fmt = n => n>=1e9? (n/1e9).toFixed(1).replace(/\.0$/,'')+'B'
    : n>=1e6? (n/1e6).toFixed(0)+'M'
    : n>=1e3? (n/1e3).toFixed(0)+'K'
    : String(n)
  
  const chartJsData = computed(() => ({
    datasets: [{
      label: 'Competitors',
      data: props.items.map(d => ({
        x: Number(d[props.xKey] ?? 0),
        y: Number(d[props.yKey] ?? 0),
        r: rFor(d[props.sizeKey]),
        _icon: d.iconUrl || props.defaultIconUrl,
        _label: d[props.labelKey] || '',
        _common: Number(d['common_keywords'] ?? 0),
        _cost: Number(d[props.sizeKey] ?? 0),
      })),
      backgroundColor: 'rgba(0,0,0,0)',
      borderColor: 'rgba(0,0,0,0)',
      borderWidth: 0
    }]
  }))
  
  const chartOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0b0b0b', titleColor: '#fff', bodyColor: '#fff',
        displayColors: false, padding: 10,
        callbacks: {
          title: it => it?.[0]?.raw?._label || '',
          label: ctx => {
            const v = ctx.raw || {}
            return [
              `Organic Traffic: ${v.y}`,
              `Organic Keywords: ${v.x}`,
              `Traffic Cost: ${v._cost}`,
              `Common Keyword: ${v._common}`,
              

            ]
          }
        }
      }
    },
    elements: { point: { radius: 1, hoverRadius: 1, hitRadius: 8 } },
    scales: {
      x: {
        title: { display: true, text: 'Organic Keywords' },
        beginAtZero: true,
        ticks: { color: '#6B7280', callback: v => fmt(v) },
        grid: { color: 'rgba(148,163,184,0.15)' }
      },
      y: {
        title: { display: true, text: 'Organic Traffic' },
        beginAtZero: true,
        ticks: { color: '#6B7280', callback: v => fmt(v) },
        grid: { color: 'rgba(148,163,184,0.25)', borderDash: [8,6] }
      }
    }
  }))
  
  /* DOM overlay plugin: creates a layer of <img> and places them on each point */
  const domIconOverlay = {
    id: 'domIconOverlay',
    _ensureLayer(chart) {
      const parent = chart.canvas.parentNode
      parent.style.position = parent.style.position || 'relative'
      let layer = parent.querySelector('.icon-layer')
      if (!layer) {
        layer = document.createElement('div')
        layer.className = 'icon-layer'
        Object.assign(layer.style, {
          position: 'absolute', left: 0, top: 0, width: '100%', height: '100%',
          pointerEvents: 'none'
        })
        parent.appendChild(layer)
      }
      return layer
    },
    _place(chart) {
      const meta = chart.getDatasetMeta(0)
      const pts = meta?.data || []
      const data = chart.data.datasets?.[0]?.data || []
      const layer = this._ensureLayer(chart)
  
      // sync number of <img> with points
      while (layer.children.length > pts.length) layer.removeChild(layer.lastChild)
      while (layer.children.length < pts.length) {
        const img = document.createElement('img')
        img.style.position = 'absolute'
        img.style.borderRadius = '9999px'
        img.style.filter = 'drop-shadow(0 2px 4px rgba(0,0,0,.25))'
        img.referrerPolicy = 'no-referrer'
        layer.appendChild(img)
      }
  
      // place each icon
      for (let i = 0; i < pts.length; i++) {
        const el = layer.children[i]
        const raw = data[i] || {}
        const pt  = pts[i]
        const size = (raw.r || 12) * 2
        el.src = raw._icon
        el.width = size
        el.height = size
        el.style.left = `${pt.x - size/2}px`
        el.style.top  = `${pt.y - size/2}px`
      }
    },
    afterDatasetsDraw(chart) { this._place(chart) },
    resize(chart) { this._place(chart) },
    afterUpdate(chart) { this._place(chart) }
  }
  </script>
  