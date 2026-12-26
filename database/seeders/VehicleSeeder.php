<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'type' => 'mobil', 'category' => 'mpv', 'name' => 'Toyota Avanza 2022',
                'year' => 2022, 'color' => 'Hitam Metalik', 'plate_number' => 'BH 1234 AB', 'plate_expiry' => '09.27',
                'transmission' => 'manual', 'capacity' => 7, 'fuel_type' => 'bensin', 'engine_cc' => 1329,
                'luggage' => '3 koper sedang (kursi baris 3 dilipat)',
                'description' => 'MPV irit dan nyaman untuk keluarga atau perjalanan dinas di dalam maupun luar Kota Jambi.',
                'price_per_day' => 350000, 'deposit_amount' => 500000, 'status' => 'available',
                'image' => 'assets/img/toyota-avanza-2022.jpeg',
            ],
            [
                'type' => 'mobil', 'category' => 'city-car', 'name' => 'Honda Brio 2023',
                'year' => 2023, 'color' => 'Kuning', 'plate_number' => 'BH 1688 CE', 'plate_expiry' => '04.28',
                'transmission' => 'matic', 'capacity' => 5, 'fuel_type' => 'bensin', 'engine_cc' => 1199,
                'luggage' => '2 koper kabin',
                'description' => 'City car lincah dan hemat BBM, cocok untuk mobilitas harian di Kota Jambi.',
                'price_per_day' => 300000, 'deposit_amount' => 500000, 'status' => 'available',
                'image' => 'assets/img/honda-brio.jpeg',
            ],
            [
                'type' => 'mobil', 'category' => 'mpv', 'name' => 'Mitsubishi Xpander 2023',
                'year' => 2023, 'color' => 'Putih', 'plate_number' => 'BH 1409 CF', 'plate_expiry' => '06.28',
                'transmission' => 'matic', 'capacity' => 7, 'fuel_type' => 'bensin', 'engine_cc' => 1499,
                'luggage' => '3 koper besar',
                'description' => 'Kabin lega dan suspensi empuk untuk perjalanan keluarga jarak jauh.',
                'price_per_day' => 400000, 'deposit_amount' => 500000, 'status' => 'available',
                'image' => 'assets/img/placeholder-mobil.svg',
            ],
            [
                'type' => 'mobil', 'category' => 'mpv', 'name' => 'Toyota Innova Reborn 2021',
                'year' => 2021, 'color' => 'Abu-abu', 'plate_number' => 'BH 1777 AC', 'plate_expiry' => '11.26',
                'transmission' => 'manual', 'capacity' => 8, 'fuel_type' => 'solar', 'engine_cc' => 2393,
                'luggage' => '4 koper sedang',
                'description' => 'Diesel bertenaga besar dan kabin luas untuk tamu VIP atau perjalanan luar kota.',
                'price_per_day' => 550000, 'deposit_amount' => 500000, 'status' => 'service',
                'service_note' => 'Servis berkala 40.000 km',
                'image' => 'assets/img/innova-reborn.jpeg',
            ],
            [
                'type' => 'mobil', 'category' => 'mpv', 'name' => 'Daihatsu Sigra 2022',
                'year' => 2022, 'color' => 'Silver', 'plate_number' => 'BH 1502 AF', 'plate_expiry' => '02.27',
                'transmission' => 'manual', 'capacity' => 7, 'fuel_type' => 'bensin', 'engine_cc' => 1197,
                'luggage' => '2 koper sedang',
                'description' => 'Pilihan ekonomis 7 penumpang untuk keperluan harian maupun kunjungan keluarga.',
                'price_per_day' => 275000, 'deposit_amount' => 500000, 'status' => 'available',
                'image' => 'assets/img/placeholder-mobil.svg',
            ],
            [
                'type' => 'motor', 'category' => 'skuter-matic', 'name' => 'Honda Beat 2023',
                'year' => 2023, 'color' => 'Hitam', 'plate_number' => 'BH 2045 ZJ', 'plate_expiry' => '08.28',
                'transmission' => 'matic', 'capacity' => 2, 'fuel_type' => 'bensin', 'engine_cc' => 110,
                'luggage' => 'Bagasi 12 L',
                'description' => 'Skuter matic ringkas dan sangat irit BBM untuk keliling kota.',
                'price_per_day' => 75000, 'deposit_amount' => 200000, 'status' => 'service',
                'service_note' => 'Ganti kampas rem depan',
                'image' => 'assets/img/honda-beat.jpeg',
            ],
            [
                'type' => 'motor', 'category' => 'skuter-matic', 'name' => 'Honda Beat 2023',
                'year' => 2023, 'color' => 'Merah Hitam', 'plate_number' => 'BH 2046 ZJ', 'plate_expiry' => '08.28',
                'transmission' => 'matic', 'capacity' => 2, 'fuel_type' => 'bensin', 'engine_cc' => 110,
                'luggage' => 'Bagasi 12 L',
                'description' => 'Skuter matic ringkas dan sangat irit BBM untuk keliling kota.',
                'price_per_day' => 75000, 'deposit_amount' => 200000, 'status' => 'available',
                'image' => 'assets/img/honda-beat.jpeg',
            ],
            [
                'type' => 'motor', 'category' => 'skuter-matic', 'name' => 'Yamaha NMAX 2023',
                'year' => 2023, 'color' => 'Biru Doff', 'plate_number' => 'BH 3120 ZK', 'plate_expiry' => '05.28',
                'transmission' => 'matic', 'capacity' => 2, 'fuel_type' => 'bensin', 'engine_cc' => 155,
                'luggage' => 'Bagasi 23 L (muat 1 helm)',
                'description' => 'Skuter maxi nyaman dengan posisi duduk santai untuk perjalanan jauh.',
                'price_per_day' => 125000, 'deposit_amount' => 200000, 'status' => 'available',
                'image' => 'assets/img/yamaha-nmax.jpeg',
            ],
            [
                'type' => 'motor', 'category' => 'skuter-matic', 'name' => 'Yamaha NMAX 2023',
                'year' => 2023, 'color' => 'Hitam Doff', 'plate_number' => 'BH 3388 ZL', 'plate_expiry' => '05.28',
                'transmission' => 'matic', 'capacity' => 2, 'fuel_type' => 'bensin', 'engine_cc' => 155,
                'luggage' => 'Bagasi 23 L (muat 1 helm)',
                'description' => 'Skuter maxi nyaman dengan posisi duduk santai untuk perjalanan jauh.',
                'price_per_day' => 125000, 'deposit_amount' => 200000, 'status' => 'available',
                'image' => 'assets/img/yamaha-nmax.jpeg',
            ],
            [
                'type' => 'motor', 'category' => 'skuter-matic', 'name' => 'Honda Vario 160 2024',
                'year' => 2024, 'color' => 'Hitam Matte', 'plate_number' => 'BH 4471 JK', 'plate_expiry' => '01.29',
                'transmission' => 'matic', 'capacity' => 2, 'fuel_type' => 'bensin', 'engine_cc' => 160,
                'luggage' => 'Bagasi 18 L',
                'description' => 'Skuter bertenaga 160cc dengan dek rata yang praktis membawa barang.',
                'price_per_day' => 100000, 'deposit_amount' => 200000, 'status' => 'available',
                'image' => 'assets/img/honda-vario.jpeg',
            ],
        ];

        foreach ($vehicles as $item) {
            $imagePath = $item['image'];
            unset($item['image']);

            $vehicle = Vehicle::updateOrCreate(
                ['plate_number' => $item['plate_number']],
                $item
            );

            $vehicle->images()->updateOrCreate(
                ['sort_order' => 0],
                ['path' => $imagePath]
            );
        }
    }
}