<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TopProductsReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Produk Terlaris';
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'SKU',
            'Kategori',
            'Unit Terjual',
            'Total Penjualan (Rp)',
            'Kontribusi Omzet (%)',
        ];
    }

    public function array(): array
    {
        $query = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
            ->leftJoin('products', 'product_variants.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.store_id', $this->storeId)
            ->where('orders.status', 'completed')
            ->selectRaw('order_items.product_name')
            ->selectRaw('COALESCE(order_items.sku, product_variants.sku, "-") as sku')
            ->selectRaw('COALESCE(categories.name, "-") as category_name')
            ->selectRaw('SUM(order_items.quantity) as total_qty')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->groupBy('order_items.product_name', 'order_items.sku', 'product_variants.sku', 'categories.name')
            ->orderByDesc('total_qty');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('orders.completed_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('orders.completed_at', '<=', $this->filters['end_date']);
        }
        if (! empty($this->filters['category_id'])) {
            $query->where('products.category_id', $this->filters['category_id']);
        }

        $items = $query->get();
        $grandRevenue = (float) $items->sum('total_revenue');

        $rows = [];
        $totalQty = 0;

        foreach ($items as $item) {
            $qty = (int) $item->total_qty;
            $revenue = (float) $item->total_revenue;
            $share = $grandRevenue > 0 ? round(($revenue / $grandRevenue) * 100, 2) : 0;

            $rows[] = [$item->product_name, $item->sku, $item->category_name, $qty, $revenue, $share];
            $totalQty += $qty;
        }

        $rows[] = ['TOTAL', '', '', $totalQty, $grandRevenue, $grandRevenue > 0 ? 100 : 0];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        return [
            1 => ['font' => ['bold' => true]],
            $lastRow => ['font' => ['bold' => true]],
        ];
    }
}
