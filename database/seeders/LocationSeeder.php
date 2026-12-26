<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'slug' => 'kantor-telanaipura',
                'name' => 'Kantor Goevetime, Telanaipura',
                'address' => 'Jl. Kapten Pattimura No. 12, Telanaipura, Kota Jambi 36124',
                'maps_url' => 'https://maps.google.com/?q=Telanaipura+Kota+Jambi',
            ],
            [
                'slug' => 'bandara-sultan-thaha',
                'name' => 'Bandara Sultan Thaha',
                'address' => 'Jl. Soekarno-Hatta, Paal Merah, Kota Jambi 36139',
                'maps_url' => 'https://maps.google.com/?q=Bandara+Sultan+Thaha+Jambi',
            ],
            [
                'slug' => 'terminal-alam-barajo',
                'name' => 'Terminal Alam Barajo',
                'address' => 'Jl. Lingkar Barat, Alam Barajo, Kota Jambi 36129',
                'maps_url' => 'https://maps.google.com/?q=Terminal+Alam+Barajo+Jambi',
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['slug' => $location['slug']], $location);
        }
    }
}