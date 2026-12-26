<?php

return [
    'driver_fee' => 150000,
    'delivery_fee' => 50000,
    'delivery_fees' => [
        'mobil' => 50000,
        'motor' => 25000,
    ],
    'payment_deadline_hours' => 2,
    'verify_target_minutes' => 15,
    'late_fee_per_hour' => [
        'mobil' => 50000,
        'motor' => 10000,
    ],
    'pickup_hours' => ['07:00', '21:00'],

    'bank_accounts' => [
        'bca' => [
            'bank' => 'BCA',
            'number' => '8120 4456 78',
            'holder' => 'Goevetime Sewa Jambi',
        ],
        'mandiri' => [
            'bank' => 'Mandiri',
            'number' => '1100 0123 4567 8',
            'holder' => 'Goevetime Sewa Jambi',
        ],
        'bri' => [
            'bank' => 'BRI',
            'number' => '0020 0100 1234 567',
            'holder' => 'Goevetime Sewa Jambi',
        ],
    ],

    'ewallet_number' => '0812 7400 1234',
    'ewallet_holder' => 'Goevetime Sewa Jambi',
    'whatsapp' => '6281274001234',
    'email' => 'halo@goevetime.example',
    'address' => 'Jl. Kapten Pattimura No. 12, Telanaipura, Kota Jambi 36124',
    'opening_hours' => [
        'Senin–Sabtu' => '07.00–21.00',
        'Minggu & libur' => '08.00–18.00',
    ],

    'inclusions' => [
        'mobil' => [
            'Unit bersih & siap jalan (AC dingin, ban cadangan, dongkrak)',
            'STNK asli & asuransi dasar kendaraan',
            'Bantuan darurat area Kota Jambi',
        ],
        'motor' => [
            'Unit siap jalan & diservis berkala',
            '2 helm SNI & 1 jas hujan',
            'STNK asli kendaraan',
        ],
    ],
];