<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'budi@goevetime.example'],
            [
                'name' => 'Budi Galaxy',
                'phone' => '081174005566',
                'password' => 'password123',
            ]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $customers = [
            ['name' => 'Rizky Pratama', 'email' => 'rizky.p@contoh.com', 'phone' => '081255905678'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@contoh.com', 'phone' => '081366024471'],
            ['name' => 'Andi Saputra', 'email' => 'andi.saputra@contoh.com', 'phone' => '082177331902'],
            ['name' => 'Siti Rahmawati', 'email' => 'siti.rahmawati@contoh.com', 'phone' => '085266103348'],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'phone' => $customer['phone'],
                    'password' => 'password123',
                ]
            );
        }
    }
}