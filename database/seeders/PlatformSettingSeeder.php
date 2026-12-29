<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlatformSettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $settings = [
            ['key' => 'platform_name', 'value' => 'TokoKita'],
            ['key' => 'commission_rate', 'value' => '2.5'],
            ['key' => 'payment_expiry_hours', 'value' => '24'],
            ['key' => 'auto_complete_days', 'value' => '7'],
            ['key' => 'min_withdrawal_amount', 'value' => '50000'],
            [
                'key' => 'manual_bank_accounts',
                'value' => json_encode([
                    ['bank' => 'BCA', 'account_number' => '8820192837', 'account_holder' => 'PT TokoKita Nusantara'],
                    ['bank' => 'Mandiri', 'account_number' => '1370019283746', 'account_holder' => 'PT TokoKita Nusantara'],
                    ['bank' => 'BRI', 'account_number' => '002901009283561', 'account_holder' => 'PT TokoKita Nusantara'],
                ]),
            ],
        ];

        foreach ($settings as $item) {
            DB::table('platform_settings')->updateOrInsert(
                ['key' => $item['key']],
                ['value' => $item['value'], 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
