<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $tree = [
            'Kuliner & Makanan Khas' => ['Kue Kering & Camilan', 'Kopi & Teh Nusantara', 'Sambal & Bumbu Tradisional'],
            'Fashion & Batik' => ['Batik Pria', 'Batik Wanita', 'Hijab & Busana Muslim'],
            'Kerajinan Tangan' => ['Anyaman Rotan & Bambu', 'Dekorasi Kayu', 'Tas & Dompet Etnik'],
            'Perawatan & Herbal' => ['Minyak Herbal & Jamu', 'Sabun & Skincare Natural', 'Madu & Suplemen Alami'],
            'Perlengkapan Rumah' => ['Peralatan Dapur Kayu', 'Aromaterapi & Lilin', 'Tenun & Kain Rumah'],
        ];

        foreach ($tree as $parentName => $children) {
            $parentSlug = Str::slug($parentName);
            DB::table('categories')->updateOrInsert(
                ['slug' => $parentSlug],
                [
                    'parent_id' => null,
                    'name' => $parentName,
                    'icon' => 'tag',
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $parentId = DB::table('categories')->where('slug', $parentSlug)->value('id');

            foreach ($children as $childName) {
                $childSlug = Str::slug($childName);
                DB::table('categories')->updateOrInsert(
                    ['slug' => $childSlug],
                    [
                        'parent_id' => $parentId,
                        'name' => $childName,
                        'icon' => 'folder',
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
