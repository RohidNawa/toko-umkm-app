<?php

namespace App\Exports;

use App\Models\ProductVariant;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected int $storeId,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Status Persediaan';
    }

    public function headings(): array
    {
        return [
            'SKU',
            'Nama Produk',
            'Varian',
            'Kategori',
            'Harga (Rp)',
            'Stok Saat Ini',
            'Batas Minimum',
            'Status Stok',
            'Estimasi Nilai Aset (Rp)',
        ];
    }

    public function array(): array
    {
        $query = ProductVariant::query()
            ->with(['product.category'])
            ->whereHas('product', function ($q) {
                $q->where('store_id', $this->storeId);
                if (! empty($this->filters['category_id'])) {
                    $q->where('category_id', $this->filters['category_id']);
                }
            });

        $rows = [];
        $totalStock = 0;
        $totalValue = 0;

        foreach ($query->get() as $variant) {
            $product = $variant->product;
            $threshold = (int) ($product->low_stock_threshold ?? 5);
            $stock = (int) $variant->stock;
            $price = (float) $variant->price;
            $assetValue = $stock * $price;

            $status = $stock <= 0 ? 'Habis' : ($stock <= $threshold ? 'Menipis' : 'Aman');

            $rows[] = [
                $variant->sku,
                $product->name ?? '-',
                $variant->attribute_summary ?? 'Default',
                $product->category?->name ?? '-',
                $price,
                $stock,
                $threshold,
                $status,
                $assetValue,
            ];

            $totalStock += $stock;
            $totalValue += $assetValue;
        }

        $rows[] = ['TOTAL', '', '', '', '', $totalStock, '', '', $totalValue];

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
