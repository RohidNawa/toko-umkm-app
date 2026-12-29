<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndStoreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123');

        // 1. Administrator Platform
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@tokokita.id'],
            [
                'name' => 'Admin TokoKita',
                'phone' => '081100000001',
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now->copy()->subDays(90),
                'updated_at' => $now,
            ]
        );

        // 2. 5 Pemilik Toko UMKM (4 approved + 1 pending untuk demo verifikasi Admin)
        $sellers = [
            [
                'user' => ['name' => 'Siti Rahmawati', 'email' => 'siti@dapurrasanusantara.id', 'phone' => '081227001101'],
                'store' => [
                    'name' => 'Dapur Rasa Nusantara',
                    'slug' => 'dapur-rasa-nusantara',
                    'category_name' => 'Kuliner & Makanan Khas',
                    'description' => 'Oleh-oleh khas Yogyakarta, camilan tradisional, kopi lereng Merapi, dan sambal rumahan tanpa pengawet.',
                    'city_id' => 501,
                    'district' => 'Sleman',
                    'address' => 'Jl. Kaliurang KM 7,5 No. 42, Sleman, DI Yogyakarta',
                    'phone' => '081227001101',
                    'operating_hours' => '08:00 - 20:00 WIB',
                    'status' => 'approved',
                    'is_open' => true,
                    'bank_name' => 'BCA',
                    'account_number' => '0371829102',
                    'account_holder' => 'Siti Rahmawati',
                    'verified_at' => $now->copy()->subDays(80),
                ],
            ],
            [
                'user' => ['name' => 'Budi Santoso', 'email' => 'budi@batiksekararum.id', 'phone' => '081325002202'],
                'store' => [
                    'name' => 'Batik Sekar Arum',
                    'slug' => 'batik-sekar-arum',
                    'category_name' => 'Fashion & Batik',
                    'description' => 'Produsen batik cap dan tulis asli Jawa Tengah dengan pewarna alami ramah lingkungan.',
                    'city_id' => 399,
                    'district' => 'Semarang Tengah',
                    'address' => 'Jl. Pandanaran No. 118, Semarang, Jawa Tengah',
                    'phone' => '081325002202',
                    'operating_hours' => '09:00 - 21:00 WIB',
                    'status' => 'approved',
                    'is_open' => true,
                    'bank_name' => 'Mandiri',
                    'account_number' => '1350082910293',
                    'account_holder' => 'Budi Santoso',
                    'verified_at' => $now->copy()->subDays(75),
                ],
            ],
            [
                'user' => ['name' => 'Dewi Kartika', 'email' => 'dewi@kriyabambulestari.id', 'phone' => '081522003303'],
                'store' => [
                    'name' => 'Kriya Bambu Lestari',
                    'slug' => 'kriya-bambu-lestari',
                    'category_name' => 'Kerajinan Tangan',
                    'description' => 'Kerajinan anyaman bambu, rotan, serta peralatan dapur kayu jati buatan pengrajin lokal Jawa Barat.',
                    'city_id' => 23,
                    'district' => 'Coblong',
                    'address' => 'Jl. Dago Pojok No. 19, Bandung, Jawa Barat',
                    'phone' => '081522003303',
                    'operating_hours' => '08:30 - 17:30 WIB',
                    'status' => 'approved',
                    'is_open' => true,
                    'bank_name' => 'BRI',
                    'account_number' => '0283010928371',
                    'account_holder' => 'Dewi Kartika',
                    'verified_at' => $now->copy()->subDays(70),
                ],
            ],
            [
                'user' => ['name' => 'Agus Firmansyah', 'email' => 'agus@herbalalamsejahtera.id', 'phone' => '081833004404'],
                'store' => [
                    'name' => 'Herbal Alam Sejahtera',
                    'slug' => 'herbal-alam-sejahtera',
                    'category_name' => 'Perawatan & Herbal',
                    'description' => 'Madu hutan murni, jamu instan, minyak herbal, dan sabun natural UMKM Malang Raya.',
                    'city_id' => 256,
                    'district' => 'Klojen',
                    'address' => 'Jl. Ijen Besar No. 55, Malang, Jawa Timur',
                    'phone' => '081833004404',
                    'operating_hours' => '08:00 - 19:00 WIB',
                    'status' => 'approved',
                    'is_open' => true,
                    'bank_name' => 'BNI',
                    'account_number' => '0928172635',
                    'account_holder' => 'Agus Firmansyah',
                    'verified_at' => $now->copy()->subDays(65),
                ],
            ],
            [
                'user' => ['name' => 'Wahyu Hidayat', 'email' => 'wahyu@tenunloka.id', 'phone' => '081900005505'],
                'store' => [
                    'name' => 'Tenun Loka Mandiri',
                    'slug' => 'tenun-loka-mandiri',
                    'category_name' => 'Perlengkapan Rumah',
                    'description' => 'Kain tenun ikat tradisional dan taplak meja etnik (menunggu verifikasi Admin).',
                    'city_id' => 444,
                    'district' => 'Gubeng',
                    'address' => 'Jl. Airlangga No. 31, Surabaya, Jawa Timur',
                    'phone' => '081900005505',
                    'operating_hours' => '09:00 - 17:00 WIB',
                    'status' => 'pending',
                    'is_open' => false,
                    'bank_name' => 'BCA',
                    'account_number' => '0881928374',
                    'account_holder' => 'Wahyu Hidayat',
                    'verified_at' => null,
                ],
            ],
        ];

        $courierIds = DB::table('couriers')->pluck('id');

        foreach ($sellers as $idx => $entry) {
            DB::table('users')->updateOrInsert(
                ['email' => $entry['user']['email']],
                [
                    'name' => $entry['user']['name'],
                    'phone' => $entry['user']['phone'],
                    'password' => $password,
                    'role' => $entry['store']['status'] === 'approved' ? 'seller' : 'customer',
                    'is_active' => true,
                    'email_verified_at' => $now,
                    'created_at' => $now->copy()->subDays(85 - $idx),
                    'updated_at' => $now,
                ]
            );

            $userId = DB::table('users')->where('email', $entry['user']['email'])->value('id');

            DB::table('stores')->updateOrInsert(
                ['user_id' => $userId],
                array_merge($entry['store'], [
                    'created_at' => $now->copy()->subDays(82 - $idx),
                    'updated_at' => $now,
                ])
            );

            $storeId = DB::table('stores')->where('user_id', $userId)->value('id');

            if ($entry['store']['status'] === 'approved') {
                foreach ($courierIds as $courierId) {
                    DB::table('store_couriers')->updateOrInsert(
                        ['store_id' => $storeId, 'courier_id' => $courierId],
                        ['created_at' => $now, 'updated_at' => $now]
                    );
                }
            }
        }

        // 3. 12 Pembeli (Customer) + Multi-Alamat Pengiriman
        $customers = [
            ['name' => 'Andi Pratama', 'email' => 'andi.pratama@gmail.com', 'phone' => '081211110001', 'city_id' => 151, 'city_name' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'district' => 'Kebayoran Baru', 'postal' => '12110'],
            ['name' => 'Rina Wijaya', 'email' => 'rina.wijaya@gmail.com', 'phone' => '081211110002', 'city_id' => 23, 'city_name' => 'Bandung', 'province' => 'Jawa Barat', 'district' => 'Sukajadi', 'postal' => '40162'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@gmail.com', 'phone' => '081211110003', 'city_id' => 501, 'city_name' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'district' => 'Gondokusuman', 'postal' => '55221'],
            ['name' => 'Lestari Putri', 'email' => 'lestari.putri@gmail.com', 'phone' => '081211110004', 'city_id' => 444, 'city_name' => 'Surabaya', 'province' => 'Jawa Timur', 'district' => 'Wonokromo', 'postal' => '60243'],
            ['name' => 'Hendra Kusuma', 'email' => 'hendra.kusuma@gmail.com', 'phone' => '081211110005', 'city_id' => 399, 'city_name' => 'Semarang', 'province' => 'Jawa Tengah', 'district' => 'Banyumanik', 'postal' => '50264'],
            ['name' => 'Nadia Safitri', 'email' => 'nadia.safitri@gmail.com', 'phone' => '081211110006', 'city_id' => 256, 'city_name' => 'Malang', 'province' => 'Jawa Timur', 'district' => 'Lowokwaru', 'postal' => '65141'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@gmail.com', 'phone' => '081211110007', 'city_id' => 151, 'city_name' => 'Jakarta Pusat', 'province' => 'DKI Jakarta', 'district' => 'Menteng', 'postal' => '10310'],
            ['name' => 'Maya Sari', 'email' => 'maya.sari@gmail.com', 'phone' => '081211110008', 'city_id' => 23, 'city_name' => 'Bandung', 'province' => 'Jawa Barat', 'district' => 'Cicendo', 'postal' => '40171'],
            ['name' => 'Dimas Prasetyo', 'email' => 'dimas.prasetyo@gmail.com', 'phone' => '081211110009', 'city_id' => 444, 'city_name' => 'Surabaya', 'province' => 'Jawa Timur', 'district' => 'Rungkut', 'postal' => '60293'],
            ['name' => 'Fitri Handayani', 'email' => 'fitri.handayani@gmail.com', 'phone' => '081211110010', 'city_id' => 501, 'city_name' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'district' => 'Umbulharjo', 'postal' => '55161'],
            ['name' => 'Bagus Setiawan', 'email' => 'bagus.setiawan@gmail.com', 'phone' => '081211110011', 'city_id' => 399, 'city_name' => 'Semarang', 'province' => 'Jawa Tengah', 'district' => 'Tembalang', 'postal' => '50275'],
            ['name' => 'Intan Permata', 'email' => 'intan.permata@gmail.com', 'phone' => '081211110012', 'city_id' => 151, 'city_name' => 'Jakarta Barat', 'province' => 'DKI Jakarta', 'district' => 'Palmerah', 'postal' => '11480'],
        ];

        foreach ($customers as $i => $c) {
            DB::table('users')->updateOrInsert(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'phone' => $c['phone'],
                    'password' => $password,
                    'role' => 'customer',
                    'is_active' => true,
                    'email_verified_at' => $now,
                    'created_at' => $now->copy()->subDays(60 - $i * 2),
                    'updated_at' => $now,
                ]
            );

            $custId = DB::table('users')->where('email', $c['email'])->value('id');
            $hasAddress = DB::table('user_addresses')->where('user_id', $custId)->exists();

            if (! $hasAddress) {
                DB::table('user_addresses')->insert([
                    [
                        'user_id' => $custId,
                        'label' => 'Rumah',
                        'recipient_name' => $c['name'],
                        'phone' => $c['phone'],
                        'province' => $c['province'],
                        'city_id' => $c['city_id'],
                        'city_name' => $c['city_name'],
                        'district' => $c['district'],
                        'postal_code' => $c['postal'],
                        'detail_address' => 'Jl. Merdeka No. ' . (10 + $i) . ', RT 02/RW 05',
                        'is_default' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'user_id' => $custId,
                        'label' => 'Kantor',
                        'recipient_name' => $c['name'],
                        'phone' => $c['phone'],
                        'province' => $c['province'],
                        'city_id' => $c['city_id'],
                        'city_name' => $c['city_name'],
                        'district' => $c['district'],
                        'postal_code' => $c['postal'],
                        'detail_address' => 'Gedung Graha Niaga Lt. 3, Ruang ' . (301 + $i),
                        'is_default' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ]);
            }
        }
    }
}
