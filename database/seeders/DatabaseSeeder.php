<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PlatformSettingSeeder::class,
            CourierAndShippingRateSeeder::class,
            CategorySeeder::class,
            UserAndStoreSeeder::class,
            ProductSeeder::class,
            OrderTransactionSeeder::class,
        ]);
    }
}
