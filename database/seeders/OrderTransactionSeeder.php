<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        $customers = DB::table('users')
            ->where('role', 'customer')
            ->whereIn('id', DB::table('user_addresses')->select('user_id'))
            ->get();
        $stores = DB::table('stores')->where('status', 'approved')->get();
        $couriers = DB::table('couriers')->get();
        $commissionRate = 2.5;

        // Siapkan status distribusi untuk tepat 110 pesanan
        $statuses = array_merge(
            array_fill(0, 66, 'completed'),
            array_fill(0, 12, 'shipped'),
            array_fill(0, 8, 'processing'),
            array_fill(0, 8, 'paid'),
            array_fill(0, 6, 'pending_payment'),
            array_fill(0, 6, 'cancelled'),
            array_fill(0, 2, 'complained'),
            array_fill(0, 2, 'refunded')
        );

        $storeBalances = [];
        foreach ($stores as $s) {
            $storeBalances[$s->id] = ['pending' => 0.0, 'available' => 0.0];
        }

        $dailyStoreSummary = [];
        $dailyProductSummary = [];
        $productSoldTotals = [];
        $productRatings = [];
        $storeRatings = [];

        foreach ($statuses as $i => $status) {
            $orderIndex = $i + 1;
            $customer = $customers[$i % $customers->count()];
            $address = DB::table('user_addresses')->where('user_id', $customer->id)->where('is_default', true)->first();
            $store = $stores[$i % $stores->count()];
            $courier = $couriers[$i % $couriers->count()];
            $orderDate = $now->copy()->subDays(rand(1, 55))->setTime(rand(8, 20), rand(0, 59));

            // Ambil 1-2 varian produk milik toko
            $variants = DB::table('product_variants')
                ->join('products', 'products.id', '=', 'product_variants.product_id')
                ->where('products.store_id', $store->id)
                ->select('product_variants.*', 'products.name as product_name', 'products.category_id', 'products.promo_price', 'products.promo_start_at')
                ->inRandomOrder()
                ->limit(($i % 3 === 0) ? 2 : 1)
                ->get();

            $subtotal = 0;
            $totalWeight = 0;
            $totalQty = 0;
            $itemsPayload = [];

            foreach ($variants as $v) {
                $qty = ($i % 4 === 0) ? 2 : 1;
                $unitPrice = (float) ($v->promo_price ?? $v->price);
                $lineSub = $unitPrice * $qty;
                $subtotal += $lineSub;
                $totalWeight += $v->weight_gram * $qty;
                $totalQty += $qty;

                $itemsPayload[] = [
                    'product_id' => $v->product_id,
                    'category_id' => $v->category_id,
                    'product_variant_id' => $v->id,
                    'product_name_snapshot' => $v->product_name,
                    'variant_snapshot' => $v->attribute_summary,
                    'unit_price_snapshot' => $unitPrice,
                    'weight_gram_snapshot' => $v->weight_gram,
                    'qty' => $qty,
                    'subtotal' => $lineSub,
                ];
            }

            $weightKg = max(1, (int) ceil($totalWeight / 1000));
            $shippingCost = $weightKg * 14000;
            $platformFee = round($subtotal * $commissionRate / 100, 2);
            $netAmount = ($subtotal + $shippingCost) - $platformFee;
            $grossAmount = $subtotal + $shippingCost;

            $pgStatus = match ($status) {
                'pending_payment' => 'unpaid',
                'cancelled' => 'cancelled',
                default => 'paid',
            };

            $pgCode = 'PG-' . $orderDate->format('Ymd') . '-' . str_pad((string) $orderIndex, 4, '0', STR_PAD_LEFT);
            $pgId = DB::table('payment_groups')->insertGetId([
                'user_id' => $customer->id,
                'code' => $pgCode,
                'total_amount' => $grossAmount,
                'service_fee' => 0,
                'status' => $pgStatus,
                'expired_at' => $orderDate->copy()->addHours(24),
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            $payMethod = ($i % 5 === 0) ? 'manual_transfer' : 'midtrans';
            $payStatus = match ($status) {
                'pending_payment' => 'pending',
                'cancelled' => 'cancelled',
                default => 'paid',
            };

            DB::table('payments')->insert([
                'payment_group_id' => $pgId,
                'method' => $payMethod,
                'snap_token' => $payMethod === 'midtrans' ? 'snap-dummy-' . $orderIndex : null,
                'proof_path' => $payMethod === 'manual_transfer' && $payStatus === 'paid' ? "payment_proofs/proof-{$orderIndex}.jpg" : null,
                'sender_name' => $payMethod === 'manual_transfer' ? $customer->name : null,
                'bank_name' => $payMethod === 'manual_transfer' ? 'BCA' : null,
                'transfer_date' => $payMethod === 'manual_transfer' ? $orderDate->toDateString() : null,
                'status' => $payStatus,
                'verified_by' => $payMethod === 'manual_transfer' && $payStatus === 'paid' ? $adminId : null,
                'paid_at' => $payStatus === 'paid' ? $orderDate->copy()->addMinutes(20) : null,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            $orderNumber = 'INV-' . $orderDate->format('Ymd') . '-' . str_pad((string) $orderIndex, 4, '0', STR_PAD_LEFT);
            $completedAt = $status === 'completed' ? $orderDate->copy()->addDays(3) : null;
            $shippedAt = in_array($status, ['shipped', 'completed', 'complained', 'refunded']) ? $orderDate->copy()->addDay() : null;
            $processedAt = in_array($status, ['processing', 'shipped', 'completed', 'complained', 'refunded']) ? $orderDate->copy()->addHours(4) : null;

            $cancelledBy = null;
            $cancelReason = null;
            if ($status === 'cancelled') {
                $cancelledBy = ['buyer', 'seller', 'system'][$i % 3];
                $cancelReason = match ($cancelledBy) {
                    'buyer' => 'Salah memilih varian produk',
                    'seller' => 'Stok fisik di toko sedang dalam perbaikan kualitas',
                    'system' => 'Melewati batas waktu pembayaran 24 jam',
                };
            }

            $orderId = DB::table('orders')->insertGetId([
                'payment_group_id' => $pgId,
                'user_id' => $customer->id,
                'store_id' => $store->id,
                'order_number' => $orderNumber,
                'status' => $status,
                'shipping_recipient_name' => $address->recipient_name,
                'shipping_phone' => $address->phone,
                'shipping_province' => $address->province,
                'shipping_city_id' => $address->city_id,
                'shipping_city_name' => $address->city_name,
                'shipping_district' => $address->district,
                'shipping_postal_code' => $address->postal_code,
                'shipping_detail_address' => $address->detail_address,
                'courier_name' => $courier->name,
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'platform_fee' => $platformFee,
                'net_amount' => $netAmount,
                'buyer_note' => $i % 3 === 0 ? 'Tolong packing yang rapi ya kak.' : null,
                'cancelled_by' => $cancelledBy,
                'cancellation_reason' => $cancelReason,
                'processed_at' => $processedAt,
                'shipped_at' => $shippedAt,
                'auto_complete_at' => $shippedAt ? $shippedAt->copy()->addDays(7) : null,
                'completed_at' => $completedAt,
                'completed_by' => $status === 'completed' ? 'buyer' : null,
                'created_at' => $orderDate,
                'updated_at' => $completedAt ?? $orderDate,
            ]);

            foreach ($itemsPayload as $itemRow) {
                $catId = $itemRow['category_id'];
                unset($itemRow['category_id']);

                $orderItemId = DB::table('order_items')->insertGetId(array_merge($itemRow, [
                    'order_id' => $orderId,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]));

                // Stock movement reservasi
                DB::table('stock_movements')->insert([
                    'product_variant_id' => $itemRow['product_variant_id'],
                    'store_id' => $store->id,
                    'movement_type' => 'order_reserved',
                    'qty_change' => -$itemRow['qty'],
                    'stock_before' => 30,
                    'stock_after' => 30 - $itemRow['qty'],
                    'reference_type' => 'Order',
                    'reference_id' => $orderId,
                    'notes' => "Reservasi pesanan {$orderNumber}",
                    'created_at' => $orderDate,
                ]);

                if ($status === 'cancelled') {
                    DB::table('stock_movements')->insert([
                        'product_variant_id' => $itemRow['product_variant_id'],
                        'store_id' => $store->id,
                        'movement_type' => $cancelledBy === 'system' ? 'order_expired' : 'order_cancelled',
                        'qty_change' => $itemRow['qty'],
                        'stock_before' => 30 - $itemRow['qty'],
                        'stock_after' => 30,
                        'reference_type' => 'Order',
                        'reference_id' => $orderId,
                        'notes' => "Pengembalian stok batal {$orderNumber}",
                        'created_at' => $orderDate->copy()->addHours(2),
                    ]);
                }

                // Review untuk 70% pesanan completed
                if ($status === 'completed' && $i % 3 !== 0) {
                    $rating = ($i % 5 === 0) ? 4 : 5;
                    DB::table('reviews')->insert([
                        'user_id' => $customer->id,
                        'store_id' => $store->id,
                        'product_id' => $itemRow['product_id'],
                        'order_item_id' => $orderItemId,
                        'rating' => $rating,
                        'comment' => $rating === 5
                            ? 'Produk UMKM sangat bagus, kualitas terjaga dan pengiriman cepat!'
                            : 'Barang sesuai deskripsi, packing rapi.',
                        'seller_reply' => $i % 2 === 0 ? 'Terima kasih banyak kak sudah mendukung UMKM kami!' : null,
                        'seller_replied_at' => $i % 2 === 0 ? $completedAt->copy()->addHours(5) : null,
                        'is_visible' => true,
                        'created_at' => $completedAt->copy()->addHours(2),
                        'updated_at' => $completedAt->copy()->addHours(2),
                    ]);

                    $productRatings[$itemRow['product_id']][] = $rating;
                    $storeRatings[$store->id][] = $rating;
                }

                // Summary harian produk jika completed
                if ($status === 'completed') {
                    $sumDate = $completedAt->toDateString();
                    $pKey = $itemRow['product_id'] . '|' . $sumDate;
                    if (! isset($dailyProductSummary[$pKey])) {
                        $dailyProductSummary[$pKey] = [
                            'store_id' => $store->id,
                            'product_id' => $itemRow['product_id'],
                            'category_id' => $catId,
                            'summary_date' => $sumDate,
                            'qty_sold' => 0,
                            'gross_revenue' => 0,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    $dailyProductSummary[$pKey]['qty_sold'] += $itemRow['qty'];
                    $dailyProductSummary[$pKey]['gross_revenue'] += $itemRow['subtotal'];
                    $productSoldTotals[$itemRow['product_id']] = ($productSoldTotals[$itemRow['product_id']] ?? 0) + $itemRow['qty'];
                }
            }

            // Order status history awal
            DB::table('order_status_histories')->insert([
                'order_id' => $orderId,
                'status' => 'pending_payment',
                'actor_type' => 'buyer',
                'note' => 'Pesanan dibuat melalui checkout',
                'created_at' => $orderDate,
            ]);

            if ($status !== 'pending_payment' && $status !== 'cancelled') {
                DB::table('order_status_histories')->insert([
                    'order_id' => $orderId,
                    'status' => 'paid',
                    'actor_type' => 'system',
                    'note' => 'Pembayaran terkonfirmasi',
                    'created_at' => $orderDate->copy()->addMinutes(20),
                ]);

                // Escrow in
                DB::table('store_balance_ledgers')->insert([
                    'store_id' => $store->id,
                    'order_id' => $orderId,
                    'type' => 'escrow_in',
                    'balance_type' => 'pending',
                    'amount' => $grossAmount,
                    'description' => "Dana tertahan pesanan {$orderNumber}",
                    'created_at' => $orderDate->copy()->addMinutes(20),
                ]);
                $storeBalances[$store->id]['pending'] += $grossAmount;
            }

            if ($shippedAt) {
                DB::table('shipments')->insert([
                    'order_id' => $orderId,
                    'courier_name' => $courier->name,
                    'tracking_number' => strtoupper($courier->code) . $orderDate->format('ymd') . str_pad((string) $orderIndex, 5, '0', STR_PAD_LEFT),
                    'notes' => 'Paket telah diserahkan ke gerai ekspedisi',
                    'shipped_at' => $shippedAt,
                    'created_at' => $shippedAt,
                    'updated_at' => $shippedAt,
                ]);
            }

            if ($status === 'completed') {
                DB::table('store_balance_ledgers')->insert([
                    [
                        'store_id' => $store->id,
                        'order_id' => $orderId,
                        'type' => 'order_release',
                        'balance_type' => 'available',
                        'amount' => $grossAmount,
                        'description' => "Rilis dana pesanan selesai {$orderNumber}",
                        'created_at' => $completedAt,
                    ],
                    [
                        'store_id' => $store->id,
                        'order_id' => $orderId,
                        'type' => 'platform_fee',
                        'balance_type' => 'available',
                        'amount' => -$platformFee,
                        'description' => "Biaya platform ({$commissionRate}%) {$orderNumber}",
                        'created_at' => $completedAt,
                    ],
                ]);
                $storeBalances[$store->id]['pending'] -= $grossAmount;
                $storeBalances[$store->id]['available'] += $netAmount;

                $sumDate = $completedAt->toDateString();
                $sKey = $store->id . '|' . $sumDate;
                if (! isset($dailyStoreSummary[$sKey])) {
                    $dailyStoreSummary[$sKey] = [
                        'store_id' => $store->id,
                        'summary_date' => $sumDate,
                        'completed_orders_count' => 0,
                        'cancelled_orders_count' => 0,
                        'items_sold_count' => 0,
                        'gross_sales' => 0,
                        'discount_total' => 0,
                        'shipping_total' => 0,
                        'platform_fee_total' => 0,
                        'net_revenue' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                $dailyStoreSummary[$sKey]['completed_orders_count']++;
                $dailyStoreSummary[$sKey]['items_sold_count'] += $totalQty;
                $dailyStoreSummary[$sKey]['gross_sales'] += $subtotal;
                $dailyStoreSummary[$sKey]['shipping_total'] += $shippingCost;
                $dailyStoreSummary[$sKey]['platform_fee_total'] += $platformFee;
                $dailyStoreSummary[$sKey]['net_revenue'] += $netAmount;
            } elseif ($status === 'cancelled') {
                $sumDate = $orderDate->toDateString();
                $sKey = $store->id . '|' . $sumDate;
                if (! isset($dailyStoreSummary[$sKey])) {
                    $dailyStoreSummary[$sKey] = [
                        'store_id' => $store->id,
                        'summary_date' => $sumDate,
                        'completed_orders_count' => 0,
                        'cancelled_orders_count' => 0,
                        'items_sold_count' => 0,
                        'gross_sales' => 0,
                        'discount_total' => 0,
                        'shipping_total' => 0,
                        'platform_fee_total' => 0,
                        'net_revenue' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                $dailyStoreSummary[$sKey]['cancelled_orders_count']++;
            } elseif (in_array($status, ['complained', 'refunded'])) {
                $compStatus = $status === 'refunded' ? 'resolved_refund' : 'responded_by_seller';
                $compId = DB::table('complaints')->insertGetId([
                    'order_id' => $orderId,
                    'user_id' => $customer->id,
                    'store_id' => $store->id,
                    'issue_type' => 'Barang Rusak Saat Pengiriman',
                    'description' => 'Kemasan penyok dan sebagian isi mengalami kerusakan saat tiba.',
                    'expected_solution' => 'Pengembalian Dana',
                    'status' => $compStatus,
                    'admin_note' => $status === 'refunded' ? 'Bukti valid, refund disetujui Admin.' : null,
                    'resolved_by' => $status === 'refunded' ? $adminId : null,
                    'resolved_at' => $status === 'refunded' ? $orderDate->copy()->addDays(2) : null,
                    'created_at' => $orderDate->copy()->addDay(),
                    'updated_at' => $orderDate->copy()->addDays(2),
                ]);

                DB::table('complaint_evidences')->insert([
                    'complaint_id' => $compId,
                    'image_path' => "complaints/evidence-{$orderIndex}.jpg",
                    'sort_order' => 1,
                    'created_at' => $orderDate->copy()->addDay(),
                    'updated_at' => $orderDate->copy()->addDay(),
                ]);

                DB::table('complaint_messages')->insert([
                    'complaint_id' => $compId,
                    'user_id' => $store->user_id,
                    'message' => 'Kami sudah mengirim sesuai standar packing, silakan Admin meninjau bukti.',
                    'created_at' => $orderDate->copy()->addDays(1)->addHours(3),
                ]);

                if ($status === 'refunded') {
                    DB::table('store_balance_ledgers')->insert([
                        'store_id' => $store->id,
                        'order_id' => $orderId,
                        'type' => 'escrow_refund',
                        'balance_type' => 'pending',
                        'amount' => -$grossAmount,
                        'description' => "Pengembalian dana komplain {$orderNumber}",
                        'created_at' => $orderDate->copy()->addDays(2),
                    ]);
                    $storeBalances[$store->id]['pending'] -= $grossAmount;
                }
            }
        }

        // Insert summary harian
        if (! empty($dailyStoreSummary)) {
            DB::table('daily_store_sales_summaries')->insert(array_values($dailyStoreSummary));
        }
        if (! empty($dailyProductSummary)) {
            DB::table('daily_product_sales_summaries')->insert(array_values($dailyProductSummary));
        }

        // Update total_sold & avg_rating produk
        foreach ($productSoldTotals as $prodId => $sold) {
            DB::table('products')->where('id', $prodId)->update(['total_sold' => $sold]);
        }
        foreach ($productRatings as $prodId => $ratings) {
            DB::table('products')->where('id', $prodId)->update([
                'avg_rating' => round(array_sum($ratings) / count($ratings), 2),
                'reviews_count' => count($ratings),
            ]);
        }

        // Update saldo toko, rating toko & buat 6 data withdrawals
        foreach ($stores as $sIdx => $store) {
            $avail = max(0, $storeBalances[$store->id]['available']);
            $pend = max(0, $storeBalances[$store->id]['pending']);
            $sRatings = $storeRatings[$store->id] ?? [5];

            // Pencairan dana (completed + pending)
            if ($avail >= 300000) {
                $wdDone = 200000;
                $wdId1 = DB::table('withdrawals')->insertGetId([
                    'store_id' => $store->id,
                    'amount' => $wdDone,
                    'bank_name' => $store->bank_name,
                    'account_number' => $store->account_number,
                    'account_holder' => $store->account_holder,
                    'status' => 'completed',
                    'reference_number' => 'TRF-TK-' . str_pad((string) ($sIdx + 1), 4, '0', STR_PAD_LEFT),
                    'processed_by' => $adminId,
                    'processed_at' => $now->copy()->subDays(3),
                    'created_at' => $now->copy()->subDays(4),
                    'updated_at' => $now->copy()->subDays(3),
                ]);

                DB::table('store_balance_ledgers')->insert([
                    [
                        'store_id' => $store->id,
                        'withdrawal_id' => $wdId1,
                        'type' => 'withdrawal_hold',
                        'balance_type' => 'available',
                        'amount' => -$wdDone,
                        'description' => 'Penahanan dana pengajuan payout',
                        'created_at' => $now->copy()->subDays(4),
                    ],
                    [
                        'store_id' => $store->id,
                        'withdrawal_id' => $wdId1,
                        'type' => 'withdrawal_completed',
                        'balance_type' => 'available',
                        'amount' => 0,
                        'description' => 'Payout selesai ditransfer Admin',
                        'created_at' => $now->copy()->subDays(3),
                    ],
                ]);
                $avail -= $wdDone;
            }

            if ($sIdx < 2 && $avail >= 150000) {
                $wdPend = 100000;
                $wdId2 = DB::table('withdrawals')->insertGetId([
                    'store_id' => $store->id,
                    'amount' => $wdPend,
                    'bank_name' => $store->bank_name,
                    'account_number' => $store->account_number,
                    'account_holder' => $store->account_holder,
                    'status' => 'pending',
                    'notes' => 'Pencairan rutin mingguan',
                    'created_at' => $now->copy()->subHours(6),
                    'updated_at' => $now->copy()->subHours(6),
                ]);

                DB::table('store_balance_ledgers')->insert([
                    'store_id' => $store->id,
                    'withdrawal_id' => $wdId2,
                    'type' => 'withdrawal_hold',
                    'balance_type' => 'available',
                    'amount' => -$wdPend,
                    'description' => 'Penahanan dana pengajuan payout',
                    'created_at' => $now->copy()->subHours(6),
                ]);
                $avail -= $wdPend;
            }

            DB::table('stores')->where('id', $store->id)->update([
                'pending_balance' => $pend,
                'available_balance' => $avail,
                'avg_rating' => round(array_sum($sRatings) / count($sRatings), 2),
                'reviews_count' => count($sRatings),
            ]);
        }
    }
}
