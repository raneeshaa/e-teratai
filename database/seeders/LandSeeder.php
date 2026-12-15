<?php

namespace Database\Seeders;

use App\Models\Land;
use Illuminate\Database\Seeder;

class LandSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['KAV-A01','Kavling A-01','Taman Timur',36,'6 x 6 m',1300,2800000,'disewa',null],
            ['KAV-A04','Kavling A-04','Plaza Kuliner',48,'6 x 8 m',2200,3500000,'tersedia',null],
            ['KAV-B02','Kavling B-02','Zona UMKM Barat',40,'5 x 8 m',1300,3000000,'tersedia',null],
            ['KAV-B05','Kavling B-05','Dek Danau',72,'8 x 9 m',2200,4800000,'disewa','2027-04-01'],
            ['KAV-C03','Kavling C-03','Paviliun Selatan',90,'9 x 10 m',3500,5200000,'pemeliharaan','2027-01-05'],
            ['KAV-C05','Kavling C-05','Area Pameran Terbuka',150,'10 x 15 m',3500,7500000,'tersedia',null],
        ];

        foreach ($rows as [$code,$name,$zone,$area,$dim,$va,$price,$status,$avail]) {
            Land::updateOrCreate(['code' => $code], [
                'name' => $name, 'zone' => $zone, 'area' => $area, 'dimension' => $dim,
                'power_va' => $va, 'monthly_price' => $price, 'status' => $status,
                'available_at' => $avail,
                'description' => "Unit lahan komersial di zona {$zone} dengan sambungan listrik, air bersih, dan keamanan kawasan 24 jam.",
            ]);
        }
    }
}