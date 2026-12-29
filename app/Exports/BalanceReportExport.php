<?php

namespace App\Exports;

use App\Models\StoreBalanceLedger;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BalanceReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Mutasi Saldo Toko';
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Tipe Mutasi',
            'Jenis Saldo',
            'Nomor Pesanan',
            'Nominal (Rp)',
            'Keterangan',
        ];
    }

    public function array(): array
    {
        $query = StoreBalanceLedger::query()
            ->with(['order:id,order_number'])
            ->where('store_id', $this->storeId)
            ->orderByDesc('created_at');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('type', $this->filters['status']);
        }

        $rows = [];
        $totalAmount = 0;

        foreach ($query->get() as $ledger) {
            $amount = (float) $ledger->amount;
            $rows[] = [
                $ledger->created_at?->format('Y-m-d H:i'),
                $ledger->type,
                $ledger->balance_type,
                $ledger->order?->order_number ?? '-',
                $amount,
                $ledger->description ?? '-',
            ];
            $totalAmount += $amount;
        }

        $rows[] = ['TOTAL', '', '', '', $totalAmount, ''];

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
