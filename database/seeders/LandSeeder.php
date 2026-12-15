<?php

namespace Database\Seeders;

use App\Models\Land;
use Illuminate\Database\Seeder;

class LandSeeder extends Seeder
{
    public function run(): void
    {
        Land::updateOrCreate(
            ['code' => 'OUT-001'],
            [
                'name' => 'Sewa Lahan Outdoor',
                'zone' => 'Area Lapangan Menara Teratai',
                'description' => 'Area lapangan terbuka untuk bazar, pameran, festival, dan kegiatan lainnya.',
                'area' => 500,
                'dimension' => '20 x 25 m',
                'power_va' => 5500,
                'monthly_price' => 0,
                'daily_price' => 1000000,
                'min_duration_months' => 1,
                'min_duration_days' => 1,
                'status' => 'tersedia',
                'available_at' => null,
            ]
        );

        Land::updateOrCreate(
            ['code' => 'IND-001'],
            [
                'name' => 'Gedung Serbaguna',
                'zone' => 'Gedung Menara Teratai',
                'description' => 'Gedung serbaguna untuk pertemuan, seminar, acara komunitas, dan kegiatan lainnya.',
                'area' => 200,
                'dimension' => '10 x 20 m',
                'power_va' => 5500,
                'monthly_price' => 0,
                'daily_price' => 3000000,
                'min_duration_months' => 1,
                'min_duration_days' => 1,
                'status' => 'tersedia',
                'available_at' => null,
            ]
        );
    }
}
