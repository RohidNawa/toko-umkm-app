<?php

namespace App\Exports;

use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminStoresReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Rekap Antar Toko';
    }

    public function headings(): array
    {
        return [
            'Nama Toko',
            'Kota',
            'Status Toko',
            'Jumlah Produk Aktif',
            'Pesanan Selesai',
            'Total GMV (Rp)',
            'Komisi Platform (Rp)',
            'Rating Rata-rata',
        ];
    }

    public function array(): array
    {
        $ordersQuery = DB::table('orders')
            ->where('status', 'completed')
            ->select('store_id')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('COALESCE(SUM(subtotal), 0) as total_gmv')
            ->selectRaw('COALESCE(SUM(platform_fee), 0) as total_commission')
            ->groupBy('store_id');

        if (! empty($this->filters['start_date'])) {
            $ordersQuery->whereDate('completed_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $ordersQuery->whereDate('completed_at', '<=', $this->filters['end_date']);
        }

        $orderStats = $ordersQuery->get()->keyBy('store_id');

        $storesQuery = Store::query()
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('name');

        if (! empty($this->filters['status'])) {
            $storesQuery->where('status', $this->filters['status']);
        }
        if (! empty($this->filters['store_id'])) {
            $storesQuery->where('id', $this->filters['store_id']);
        }

        $rows = [];
        $totalOrders = 0;
        $totalGmv = 0;
        $totalCommission = 0;

        foreach ($storesQuery->get() as $store) {
            $stat = $orderStats->get($store->id);
            $orders = (int) ($stat->order_count ?? 0);
            $gmv = (float) ($stat->total_gmv ?? 0);
            $commission = (float) ($stat->total_commission ?? 0);

            $rows[] = [
                $store->name,
                $store->city_name ?? '-',
                $store->status,
                (int) $store->products_count,
                $orders,
                $gmv,
                $commission,
                (float) ($store->rating_avg ?? 0),
            ];

            $totalOrders += $orders;
            $totalGmv += $gmv;
            $totalCommission += $commission;
        }

        $rows[] = ['TOTAL', '', '', '', $totalOrders, $totalGmv, $totalCommission, ''];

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
