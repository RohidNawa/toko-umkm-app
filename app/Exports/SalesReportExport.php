<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function headings(): array
    {
        return [
            'Periode',
            'Jumlah Pesanan Selesai',
            'Total Item Terjual',
            'Omzet Kotor (Rp)',
            'Total Diskon (Rp)',
            'Biaya Platform (Rp)',
            'Pendapatan Bersih (Rp)',
        ];
    }

    public function array(): array
    {
        $groupBy = ($this->filters['group_by'] ?? 'daily') === 'monthly' ? 'monthly' : 'daily';
        $periodExpr = $groupBy === 'monthly'
            ? "DATE_FORMAT(orders.completed_at, '%Y-%m')"
            : "DATE(orders.completed_at)";

        $query = Order::query()
            ->where('orders.store_id', $this->storeId)
            ->where('orders.status', 'completed')
            ->whereNotNull('orders.completed_at')
            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
            ->selectRaw("{$periodExpr} as period")
            ->selectRaw('COUNT(DISTINCT orders.id) as order_count')
            ->selectRaw('COALESCE(SUM(order_items.quantity), 0) as total_items')
            ->selectRaw('SUM(DISTINCT orders.subtotal) as gross_revenue')
            ->selectRaw('SUM(DISTINCT orders.discount_total) as total_discount')
            ->selectRaw('SUM(DISTINCT orders.platform_fee) as total_fee')
            ->selectRaw('SUM(DISTINCT orders.net_amount) as net_revenue')
            ->groupBy(DB::raw($periodExpr))
            ->orderBy(DB::raw($periodExpr));

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('orders.completed_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('orders.completed_at', '<=', $this->filters['end_date']);
        }

        $rows = [];
        $totalOrders = 0;
        $totalItems = 0;
        $totalGross = 0;
        $totalDiscount = 0;
        $totalFee = 0;
        $totalNet = 0;

        foreach ($query->get() as $row) {
            $orders = (int) $row->order_count;
            $items = (int) $row->total_items;
            $gross = (float) $row->gross_revenue;
            $discount = (float) $row->total_discount;
            $fee = (float) $row->total_fee;
            $net = (float) $row->net_revenue;

            $rows[] = [$row->period, $orders, $items, $gross, $discount, $fee, $net];

            $totalOrders += $orders;
            $totalItems += $items;
            $totalGross += $gross;
            $totalDiscount += $discount;
            $totalFee += $fee;
            $totalNet += $net;
        }

        $rows[] = ['TOTAL', $totalOrders, $totalItems, $totalGross, $totalDiscount, $totalFee, $totalNet];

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
