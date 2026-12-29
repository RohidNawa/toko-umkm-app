<?php

namespace App\Console\Commands;

use App\Models\DailyProductSalesSummary;
use App\Models\DailyStoreSalesSummary;
use App\Models\Order;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateDailySalesSummaries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:generate-daily-summaries {--date= : Tanggal ringkasan (YYYY-MM-DD), default kemarin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengisi tabel ringkasan harian daily_store_sales_summaries dan daily_product_sales_summaries';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dateOption = $this->option('date');
        $targetDate = $dateOption
            ? Carbon::createFromFormat('Y-m-d', $dateOption)->startOfDay()
            : Carbon::yesterday();
        $dateString = $targetDate->toDateString();

        $this->info("Menghitung ringkasan penjualan harian untuk tanggal {$dateString}...");

        $stores = Store::query()->select('id')->get();
        $storeSummaryCount = 0;
        $productSummaryCount = 0;

        foreach ($stores as $store) {
            $completedAgg = Order::query()
                ->where('store_id', $store->id)
                ->where('status', 'completed')
                ->whereDate('completed_at', $dateString)
                ->selectRaw('COUNT(*) as completed_count')
                ->selectRaw('COALESCE(SUM(subtotal), 0) as gross_sales')
                ->selectRaw('COALESCE(SUM(discount_total), 0) as discount_total')
                ->selectRaw('COALESCE(SUM(shipping_cost), 0) as shipping_total')
                ->selectRaw('COALESCE(SUM(platform_fee), 0) as platform_fee_total')
                ->selectRaw('COALESCE(SUM(net_amount), 0) as net_revenue')
                ->first();

            $cancelledCount = Order::query()
                ->where('store_id', $store->id)
                ->where('status', 'cancelled')
                ->whereDate('updated_at', $dateString)
                ->count();

            $itemsSold = (int) DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.store_id', $store->id)
                ->where('orders.status', 'completed')
                ->whereDate('orders.completed_at', $dateString)
                ->sum('order_items.quantity');

            DailyStoreSalesSummary::updateOrCreate(
                [
                    'store_id' => $store->id,
                    'summary_date' => $dateString,
                ],
                [
                    'completed_orders_count' => (int) ($completedAgg->completed_count ?? 0),
                    'cancelled_orders_count' => $cancelledCount,
                    'items_sold_count' => $itemsSold,
                    'gross_sales' => (float) ($completedAgg->gross_sales ?? 0),
                    'discount_total' => (float) ($completedAgg->discount_total ?? 0),
                    'shipping_total' => (float) ($completedAgg->shipping_total ?? 0),
                    'platform_fee_total' => (float) ($completedAgg->platform_fee_total ?? 0),
                    'net_revenue' => (float) ($completedAgg->net_revenue ?? 0),
                ]
            );
            $storeSummaryCount++;

            $productRows = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
                ->join('products', 'product_variants.product_id', '=', 'products.id')
                ->where('orders.store_id', $store->id)
                ->where('orders.status', 'completed')
                ->whereDate('orders.completed_at', $dateString)
                ->selectRaw('products.id as product_id, products.category_id')
                ->selectRaw('COALESCE(SUM(order_items.quantity), 0) as qty_sold')
                ->selectRaw('COALESCE(SUM(order_items.subtotal), 0) as gross_revenue')
                ->groupBy('products.id', 'products.category_id')
                ->get();

            foreach ($productRows as $row) {
                DailyProductSalesSummary::updateOrCreate(
                    [
                        'store_id' => $store->id,
                        'product_id' => $row->product_id,
                        'summary_date' => $dateString,
                    ],
                    [
                        'category_id' => $row->category_id,
                        'qty_sold' => (int) $row->qty_sold,
                        'gross_revenue' => (float) $row->gross_revenue,
                    ]
                );
                $productSummaryCount++;
            }
        }

        $this->info("Selesai! Ringkasan toko: {$storeSummaryCount}, ringkasan produk: {$productSummaryCount}.");

        return self::SUCCESS;
    }
}
