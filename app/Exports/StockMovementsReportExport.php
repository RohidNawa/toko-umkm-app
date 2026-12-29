<?php

namespace App\Exports;

use App\Models\StockMovement;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockMovementsReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Kartu Stok';
    }

    public function headings(): array
    {
        return [
            'Waktu Mutasi',
            'SKU',
            'Produk',
            'Varian',
            'Jenis Mutasi',
            'Perubahan',
            'Stok Awal',
            'Stok Akhir',
            'Keterangan',
        ];
    }

    public function array(): array
    {
        $query = StockMovement::query()
            ->with(['variant.product'])
            ->where('store_id', $this->storeId)
            ->orderByDesc('created_at');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('movement_type', $this->filters['status']);
        }

        $rows = [];
        $totalChange = 0;

        foreach ($query->get() as $movement) {
            $qty = (int) $movement->qty_change;
            $rows[] = [
                $movement->created_at?->format('Y-m-d H:i'),
                $movement->variant?->sku ?? '-',
                $movement->variant?->product?->name ?? '-',
                $movement->variant?->attribute_summary ?? 'Default',
                $movement->movement_type,
                $qty,
                (int) $movement->stock_before,
                (int) $movement->stock_after,
                $movement->notes ?? '-',
            ];
            $totalChange += $qty;
        }

        $rows[] = ['TOTAL PERUBAHAN', '', '', '', '', $totalChange, '', '', ''];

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
