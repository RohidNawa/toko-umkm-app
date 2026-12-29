<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $stores = DB::table('stores')->where('status', 'approved')->pluck('id', 'slug');
        $categories = DB::table('categories')->whereNotNull('parent_id')->pluck('id', 'slug');

        $catalogByStore = [
            'dapur-rasa-nusantara' => [
                ['Bakpia Pathok Kacang Hijau Isi 20', 'kue-kering-camilan', 38000, 450, ['Original', 'Keju']],
                ['Bakpia Pathok Cokelat Lumer Isi 20', 'kue-kering-camilan', 42000, 450, null],
                ['Kopi Robusta Lereng Merapi 250gr', 'kopi-teh-nusantara', 48000, 280, ['Biji Sangrai', 'Bubuk Halus']],
                ['Kopi Arabika Menoreh Single Origin 250gr', 'kopi-teh-nusantara', 65000, 280, ['Biji Sangrai', 'Bubuk Seduh']],
                ['Teh Hijau Melati Keraton 100gr', 'kopi-teh-nusantara', 32000, 150, null],
                ['Sambal Roa Manado Botol Kaca 180gr', 'sambal-bumbu-tradisional', 35000, 250, ['Pedas Sedang', 'Ekstra Pedas']],
                ['Sambal Bawang Bu Rahma 200gr', 'sambal-bumbu-tradisional', 28000, 260, null],
                ['Keripik Tempe Sagu Renyah 250gr', 'kue-kering-camilan', 22000, 300, null],
                ['Yangko Aneka Rasa Khas Kotagede', 'kue-kering-camilan', 27000, 400, null],
                ['Wedang Uwuh Komplit Isi 10 Sachet', 'kopi-teh-nusantara', 30000, 350, null],
                ['Bumbu Pecel Madiun Asli 300gr', 'sambal-bumbu-tradisional', 25000, 320, ['Tidak Pedas', 'Sedang', 'Pedas']],
                ['Geplak Bantul Warna Alami 500gr', 'kue-kering-camilan', 34000, 520, null],
                ['Kopi Liberika Nusantara 250gr', 'kopi-teh-nusantara', 55000, 280, null],
                ['Abon Sapi Kampung Manis Gurih 200gr', 'sambal-bumbu-tradisional', 58000, 230, null],
            ],
            'batik-sekar-arum' => [
                ['Kemeja Batik Tulis Mega Mendung Lengan Panjang', 'batik-pria', 285000, 350, ['M', 'L', 'XL']],
                ['Kemeja Batik Cap Parang Kusumo Slim Fit', 'batik-pria', 175000, 320, ['M', 'L', 'XL']],
                ['Hem Batik Kombinasi Tenun Lurik', 'batik-pria', 145000, 280, ['S', 'M', 'L']],
                ['Blouse Batik Wanita Motif Sekar Jagad', 'batik-wanita', 165000, 260, ['M', 'L', 'XL']],
                ['Dress Batik Midi Sogan Solo Modern', 'batik-wanita', 245000, 350, ['S', 'M', 'L']],
                ['Rok Lilit Batik Viscose Premium', 'batik-wanita', 135000, 250, null],
                ['Kain Jarik Batik Tulis Halus 2,2 Meter', 'batik-wanita', 320000, 400, null],
                ['Hijab Voal Motif Batik Kontemporer', 'hijab-busana-muslim', 78000, 150, ['Maroon', 'Navy', 'Sage']],
                ['Gamis Batik Katun Primisima Busui Friendly', 'hijab-busana-muslim', 260000, 450, ['M', 'L', 'XL']],
                ['Pashmina Silk Printing Etnik Nusantara', 'hijab-busana-muslim', 95000, 160, ['Cokelat Soga', 'Hitam Emas']],
                ['Koko Batik Pekalongan Lengan Pendek', 'batik-pria', 155000, 290, ['M', 'L', 'XL']],
                ['Outer Vest Batik Tanpa Lengan', 'batik-wanita', 125000, 240, null],
                ['Selendang Batik Lawasan Pewarna Alam', 'batik-wanita', 190000, 220, null],
                ['Tunik Batik Kerja Motif Kawung', 'hijab-busana-muslim', 185000, 300, ['M', 'L']],
            ],
            'kriya-bambu-lestari' => [
                ['Tas Anyaman Rotan Bulat Bali 20cm', 'tas-dompet-etnik', 165000, 400, ['Natural', 'Cokelat Tua']],
                ['Keranjang Laundry Anyaman Bambu Tutup Kain', 'anyaman-rotan-bambu', 145000, 1200, null],
                ['Talenan Kayu Jati Solid Premium 35x22cm', 'peralatan-dapur-kayu', 85000, 800, null],
                ['Set Sendok & Garpu Kayu Jati Isi 6 Pasang', 'peralatan-dapur-kayu', 68000, 350, null],
                ['Lampu Gantung Kap Anyaman Bambu Minimalis', 'dekorasi-kayu', 135000, 650, null],
                ['Dompet Kartu Kulit & Tenun Etnik', 'tas-dompet-etnik', 75000, 150, ['Cokelat', 'Hitam']],
                ['Nampan Saji Rotan Pegangan Kayu', 'anyaman-rotan-bambu', 98000, 500, ['Diameter 30cm', 'Diameter 35cm']],
                ['Mangkok Kayu Mahoni Finishing Food Grade', 'peralatan-dapur-kayu', 54000, 300, null],
                ['Rak Bumbu Dapur Susun 2 Kayu Pinus', 'dekorasi-kayu', 115000, 1100, null],
                ['Tote Bag Kanvas Kombinasi Anyaman Mendong', 'tas-dompet-etnik', 128000, 380, null],
                ['Lilin Aromaterapi Kopi & Kayu Cendana 150gr', 'aromaterapi-lilin', 62000, 320, null],
                ['Jam Dinding Kayu Jati Ukir Minimalis', 'dekorasi-kayu', 175000, 750, null],
                ['Taplak Meja Tenun Ikat Jepara 150x40cm', 'tenun-kain-rumah', 110000, 300, null],
            ],
            'herbal-alam-sejahtera' => [
                ['Madu Hutan Sumbawa Murni 500ml', 'madu-suplemen-alami', 120000, 750, null],
                ['Madu Klanceng (Trigona) Asli 250ml', 'madu-suplemen-alami', 145000, 420, null],
                ['Minyak Kayu Putih Asli Pulau Buru 100ml', 'minyak-herbal-jamu', 68000, 220, null],
                ['Jamu Temulawak & Kunyit Asam Instan 250gr', 'minyak-herbal-jamu', 36000, 300, null],
                ['Minyak Balur Rempah Hangat 100ml', 'minyak-herbal-jamu', 72000, 230, null],
                ['Sabun Mandi Natural Susu Kambing & Madu', 'sabun-skincare-natural', 28000, 120, null],
                ['Sabun Herbal Sereh & Daun Sirih 90gr', 'sabun-skincare-natural', 24000, 110, null],
                ['Lulur Tradisional Bengkoang & Rempah 200gr', 'sabun-skincare-natural', 39000, 250, null],
                ['Jahe Merah Instan Gula Aren 300gr', 'minyak-herbal-jamu', 42000, 340, null],
                ['Minyak Kelapa Murni (VCO) Cold Pressed 250ml', 'madu-suplemen-alami', 55000, 320, null],
                ['Balsem Herbal Aromaterapi Serai 30gr', 'aromaterapi-lilin', 29000, 100, null],
                ['Teh Daun Kelor Organik Celup Isi 20', 'kopi-teh-nusantara', 33000, 140, null],
                ['Sari Lemon Murni Tanpa Tambahan Air 500ml', 'madu-suplemen-alami', 49000, 700, null],
            ],
        ];

        $productCounter = 0;

        foreach ($catalogByStore as $storeSlug => $items) {
            $storeId = $stores[$storeSlug];

            foreach ($items as $idx => $item) {
                $productCounter++;
                [$name, $catSlug, $price, $weight, $variants] = $item;
                $slug = Str::slug($name) . '-' . $productCounter;
                $sku = strtoupper(substr($storeSlug, 0, 3)) . '-' . str_pad((string) $productCounter, 4, '0', STR_PAD_LEFT);
                $catId = $categories[$catSlug];

                // Beri promo aktif pada ~10 produk
                $hasPromo = ($productCounter % 5 === 0);
                $promoType = $hasPromo ? 'percent' : null;
                $promoValue = $hasPromo ? 15 : null;
                $promoPrice = $hasPromo ? round($price * 0.85, -2) : null;

                $productId = DB::table('products')->insertGetId([
                    'store_id' => $storeId,
                    'category_id' => $catId,
                    'name' => $name,
                    'slug' => $slug,
                    'sku' => $sku,
                    'description' => "Produk UMKM unggulan: {$name}. Diproduksi langsung oleh pengrajin/pelaku usaha lokal dengan kualitas terjaga dan pengemasan aman.",
                    'condition' => 'new',
                    'price' => $price,
                    'promo_type' => $promoType,
                    'promo_value' => $promoValue,
                    'promo_price' => $promoPrice,
                    'promo_start_at' => $hasPromo ? $now->copy()->subDays(5) : null,
                    'promo_end_at' => $hasPromo ? $now->copy()->addDays(25) : null,
                    'weight_gram' => $weight,
                    'low_stock_threshold' => 5,
                    'min_order' => 1,
                    'status' => 'active',
                    'views_count' => rand(35, 450),
                    'total_sold' => 0,
                    'avg_rating' => 0,
                    'reviews_count' => 0,
                    'created_at' => $now->copy()->subDays(60),
                    'updated_at' => $now,
                ]);

                // 2 Gambar per produk
                DB::table('product_images')->insert([
                    [
                        'product_id' => $productId,
                        'image_path' => "products/sample-{$productCounter}-1.jpg",
                        'is_thumbnail' => true,
                        'sort_order' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'product_id' => $productId,
                        'image_path' => "products/sample-{$productCounter}-2.jpg",
                        'is_thumbnail' => false,
                        'sort_order' => 2,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ]);

                // Varian (single default atau multi-varian)
                $variantList = $variants ?? ['Default'];
                foreach ($variantList as $vIdx => $vLabel) {
                    $vSku = $sku . '-V' . ($vIdx + 1);
                    // Sengaja buat beberapa SKU stok menipis (3) dan habis (0) untuk LAP-06
                    $initialStock = match (true) {
                        $productCounter % 13 === 0 && $vIdx === 0 => 0,
                        $productCounter % 7 === 0 && $vIdx === 0 => 3,
                        default => rand(25, 80),
                    };

                    $variantId = DB::table('product_variants')->insertGetId([
                        'product_id' => $productId,
                        'sku' => $vSku,
                        'attribute_summary' => $vLabel,
                        'price' => $price + ($vIdx * 5000),
                        'stock' => $initialStock,
                        'weight_gram' => $weight,
                        'is_default' => $variants === null,
                        'is_active' => true,
                        'created_at' => $now->copy()->subDays(60),
                        'updated_at' => $now,
                    ]);

                    DB::table('stock_movements')->insert([
                        'product_variant_id' => $variantId,
                        'store_id' => $storeId,
                        'movement_type' => 'initial',
                        'qty_change' => $initialStock,
                        'stock_before' => 0,
                        'stock_after' => $initialStock,
                        'reference_type' => 'Manual',
                        'reference_id' => null,
                        'notes' => 'Stok awal produk UMKM',
                        'created_at' => $now->copy()->subDays(60),
                    ]);
                }
            }
        }
    }
}
