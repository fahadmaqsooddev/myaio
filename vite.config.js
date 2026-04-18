// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import viteCompression from 'vite-plugin-compression';
import { visualizer } from 'rollup-plugin-visualizer';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        viteCompression({
            algorithm: 'brotliCompress',
            ext: '.br',
            threshold: 10240,        
            deleteOriginFile: false, 
        }),
        visualizer({
            filename: 'bundle-report.html',
            open: true,
            gzipSize: true,
            brotliSize: true,
        }),
    ],

    css: {
        postcss: './postcss.config.js',
    },

    build: {
        chunkSizeWarningLimit: 1500,
        rollupOptions: {
            output: {
                manualChunks: {
                    vue: ['vue', 'vue-router', 'pinia'],
                    chart: [
                        'chart.js',
                        'vue-chartjs',
                        'apexcharts',
                        'vue3-apexcharts',
                        'echarts',
                    ],
                    pdf: ['jspdf', 'html2pdf.js', 'html2canvas'],
                    three: ['three', 'three-spritetext', '3d-force-graph'],
                    datatables: ['datatables.net-dt', 'datatables.net-vue3'],
                    ui: ['ant-design-vue', 'bootstrap', 'sweetalert2'],
                    icons: [
                        '@fortawesome/vue-fontawesome',
                        '@fortawesome/free-solid-svg-icons',
                        '@fortawesome/free-regular-svg-icons',
                    ],
                    vendor: ['axios', 'dayjs'],
                },
            },
        },
    },
});
