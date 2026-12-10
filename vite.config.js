import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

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
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
