<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CancellationsReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Batal Komplain Retur';
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nomor Pesanan',
            'Pembeli',
            'Status',
            'Dibatalkan Oleh',
            'Alasan',
            'Nilai Transaksi (Rp)',
        ];
    }

    public function array(): array
    {
        $query = Order::query()
            ->with(['user:id,name'])
            ->where('store_id', $this->storeId)
            ->whereIn('status', ['cancelled', 'complained', 'refunded'])
            ->orderByDesc('updated_at');

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }
        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        $rows = [];
        $totalAmount = 0;

        foreach ($query->get() as $order) {
            $amount = (float) $order->subtotal;
            $rows[] = [
                $order->updated_at?->format('Y-m-d H:i'),
                $order->order_number,
                $order->user?->name ?? $order->shipping_recipient_name,
                $order->status,
                $order->cancelled_by ?? '-',
                $order->cancellation_reason ?? '-',
                $amount,
            ];
            $totalAmount += $amount;
        }

        $rows[] = ['TOTAL', '', '', '', '', '', $totalAmount];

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
