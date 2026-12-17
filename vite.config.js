import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/css/pages/admin-dashboard.css',
                'resources/css/pages/admin-kendaraan.css',
                'resources/css/pages/admin-pesanan-detail.css',
                'resources/css/pages/admin-pesanan.css',
                'resources/css/pages/akun.css',
                'resources/css/pages/auth.css',
                'resources/css/pages/booking.css',
                'resources/css/pages/checkout.css',
                'resources/css/pages/detail.css',
                'resources/css/pages/error.css',
                'resources/css/pages/index.css',
                'resources/css/pages/katalog.css',
                'resources/css/pages/konfirmasi.css',
                'resources/css/pages/pesanan.css',
                'resources/css/pages/style-guide.css'
            ],
            refresh: true,
            fonts: [
                google('Barlow Condensed', { weights: [500, 600, 700] }),
                google('IBM Plex Sans', { weights: [400, 500, 600] }),
                google('IBM Plex Mono', { weights: [400, 500, 600] }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
