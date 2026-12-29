<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourierAndShippingRateSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $couriers = [
            ['code' => 'jne', 'name' => 'JNE Reguler', 'estimated_days' => '2-4 hari', 'is_active' => true],
            ['code' => 'jnt', 'name' => 'J&T Express', 'estimated_days' => '2-3 hari', 'is_active' => true],
            ['code' => 'sicepat', 'name' => 'SiCepat REG', 'estimated_days' => '1-3 hari', 'is_active' => true],
            ['code' => 'kurir_lokal', 'name' => 'Kurir Lokal UMKM', 'estimated_days' => '1-2 hari', 'is_active' => true],
        ];

        foreach ($couriers as $courier) {
            DB::table('couriers')->updateOrInsert(
                ['code' => $courier['code']],
                array_merge($courier, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $courierIds = DB::table('couriers')->pluck('id', 'code');
        $cities = [151, 23, 501, 444, 399, 256]; // Jakarta, Bandung, Yogyakarta, Surabaya, Semarang, Malang

        $rates = [];
        foreach ($courierIds as $code => $courierId) {
            $baseRate = match ($code) {
                'jne' => 14000,
                'jnt' => 13000,
                'sicepat' => 12500,
                default => 10000,
            };

            foreach ($cities as $origin) {
                foreach ($cities as $dest) {
                    $cost = ($origin === $dest) ? 9000 : $baseRate + (abs($origin - $dest) % 5) * 2000;
                    $rates[] = [
                        'courier_id' => $courierId,
                        'origin_city_id' => $origin,
                        'destination_city_id' => $dest,
                        'cost_per_kg' => $cost,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        DB::table('shipping_rates')->upsert(
            $rates,
            ['courier_id', 'origin_city_id', 'destination_city_id'],
            ['cost_per_kg', 'updated_at']
        );
    }
}
