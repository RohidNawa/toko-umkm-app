<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CategoriesReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Penjualan per Kategori';
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Jumlah Produk Aktif',
            'Total Unit Terjual',
            'Total Omzet (Rp)',
            'Pangsa Penjualan (%)',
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
            ->selectRaw('COALESCE(categories.name, "Tanpa Kategori") as category_name')
            ->selectRaw('COUNT(DISTINCT products.id) as active_products')
            ->selectRaw('SUM(order_items.quantity) as total_qty')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->groupBy('categories.name')
            ->orderByDesc('total_revenue');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('orders.completed_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('orders.completed_at', '<=', $this->filters['end_date']);
        }

        $items = $query->get();
        $grandRevenue = (float) $items->sum('total_revenue');

        $rows = [];
        $totalQty = 0;

        foreach ($items as $item) {
            $qty = (int) $item->total_qty;
            $revenue = (float) $item->total_revenue;
            $share = $grandRevenue > 0 ? round(($revenue / $grandRevenue) * 100, 2) : 0;

            $rows[] = [$item->category_name, (int) $item->active_products, $qty, $revenue, $share];
            $totalQty += $qty;
        }

        $rows[] = ['TOTAL', '', $totalQty, $grandRevenue, $grandRevenue > 0 ? 100 : 0];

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
