<?php

namespace App\Exports;

use App\Models\Withdrawal;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminPayoutsReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Realisasi Payout';
    }

    public function headings(): array
    {
        return [
            'Tanggal Pengajuan',
            'Nama Toko',
            'Bank',
            'Nomor Rekening',
            'Atas Nama',
            'Nominal (Rp)',
            'Status',
            'Tanggal Diproses',
            'Admin Pemroses',
            'No. Referensi',
        ];
    }

    public function array(): array
    {
        $query = Withdrawal::query()
            ->with(['store:id,name', 'processor:id,name'])
            ->orderByDesc('created_at');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (! empty($this->filters['store_id'])) {
            $query->where('store_id', $this->filters['store_id']);
        }

        $rows = [];
        $totalAmount = 0;

        foreach ($query->get() as $withdrawal) {
            $amount = (float) $withdrawal->amount;
            $rows[] = [
                $withdrawal->created_at?->format('Y-m-d H:i'),
                $withdrawal->store?->name ?? '-',
                $withdrawal->bank_name,
                $withdrawal->account_number,
                $withdrawal->account_holder,
                $amount,
                $withdrawal->status,
                $withdrawal->processed_at?->format('Y-m-d H:i') ?? '-',
                $withdrawal->processor?->name ?? '-',
                $withdrawal->reference_number ?? '-',
            ];
            $totalAmount += $amount;
        }

        $rows[] = ['TOTAL', '', '', '', '', $totalAmount, '', '', '', ''];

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
