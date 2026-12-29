<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Rincian Transaksi';
    }

    public function headings(): array
    {
        return [
            'Tanggal Transaksi',
            'Nomor Pesanan',
            'Nama Pembeli',
            'Kurir',
            'Status',
            'Subtotal (Rp)',
            'Ongkos Kirim (Rp)',
            'Biaya Platform (Rp)',
            'Pendapatan Bersih (Rp)',
        ];
    }

    public function array(): array
    {
        $query = Order::query()
            ->with(['user:id,name', 'shipment:id,order_id,tracking_number,courier_name'])
            ->where('store_id', $this->storeId)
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

        $rows = [];
        $totalSubtotal = 0;
        $totalShipping = 0;
        $totalFee = 0;
        $totalNet = 0;

        foreach ($query->get() as $order) {
            $subtotal = (float) $order->subtotal;
            $shipping = (float) $order->shipping_cost;
            $fee = (float) $order->platform_fee;
            $net = (float) $order->net_amount;

            $courier = $order->shipment?->courier_name ?? $order->courier_name ?? '-';
            if ($order->shipment?->tracking_number) {
                $courier .= ' (' . $order->shipment->tracking_number . ')';
            }

            $rows[] = [
                $order->created_at?->format('Y-m-d H:i'),
                $order->order_number,
                $order->user?->name ?? $order->shipping_recipient_name,
                $courier,
                $order->status,
                $subtotal,
                $shipping,
                $fee,
                $net,
            ];

            $totalSubtotal += $subtotal;
            $totalShipping += $shipping;
            $totalFee += $fee;
            $totalNet += $net;
        }

        $rows[] = ['TOTAL', '', '', '', '', $totalSubtotal, $totalShipping, $totalFee, $totalNet];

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
