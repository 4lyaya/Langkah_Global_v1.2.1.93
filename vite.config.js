import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/alpine.js',
                'resources/js/darkmode.js',
                'resources/js/infinite-scroll.js'
            ],
            refresh: true,
        }),
    ],

    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },

    // server: {
    //     host: '172.16.1.108',   // WAJIB kalau mau via LAN
    //     port: 5173,
    //     strictPort: true,
    //     hmr: {
    //         host: '172.16.1.108',  // Tanpa ini, CSS & JS gak ke-load via LAN
    //     },
    // },
})
