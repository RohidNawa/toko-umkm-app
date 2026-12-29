<?php

namespace App\Http\Controllers;

use App\Exports\AdminPayoutsReportExport;
use App\Exports\AdminStoresReportExport;
use App\Exports\BalanceReportExport;
use App\Exports\CancellationsReportExport;
use App\Exports\CategoriesReportExport;
use App\Exports\InventoryReportExport;
use App\Exports\SalesReportExport;
use App\Exports\StockMovementsReportExport;
use App\Exports\TopProductsReportExport;
use App\Exports\TransactionsReportExport;
use App\Http\Requests\ReportFilterRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportExportController extends Controller
{
    /**
     * Export filtered report data as PDF or Excel (.xlsx) (UC-38).
     */
    public function export(ReportFilterRequest $request, string $type): Response
    {
        $format = $request->string('format', 'pdf')->toString();
        abort_unless(in_array($format, ['pdf', 'xlsx'], true), 422);

        $filters = $request->validated();
        $user = $request->user();
        $timestamp = now()->format('Ymd_His');

        $export = match ($type) {
            'sales' => $this->sellerExport($user, fn (int $storeId) => new SalesReportExport($storeId, $filters)),
            'transactions' => $this->sellerExport($user, fn (int $storeId) => new TransactionsReportExport($storeId, $filters)),
            'top-products' => $this->sellerExport($user, fn (int $storeId) => new TopProductsReportExport($storeId, $filters)),
            'categories' => $this->sellerExport($user, fn (int $storeId) => new CategoriesReportExport($storeId, $filters)),
            'inventory' => $this->sellerExport($user, fn (int $storeId) => new InventoryReportExport($storeId, $filters)),
            'stock-movements' => $this->sellerExport($user, fn (int $storeId) => new StockMovementsReportExport($storeId, $filters)),
            'balance' => $this->sellerExport($user, fn (int $storeId) => new BalanceReportExport($storeId, $filters)),
            'cancellations' => $this->sellerExport($user, fn (int $storeId) => new CancellationsReportExport($storeId, $filters)),
            'admin-stores' => $this->adminExport($user, fn () => new AdminStoresReportExport($filters)),
            'admin-payouts' => $this->adminExport($user, fn () => new AdminPayoutsReportExport($filters)),
            default => abort(404, 'Jenis laporan tidak ditemukan.'),
        };

        if ($format === 'xlsx') {
            return Excel::download($export, "laporan-{$type}-{$timestamp}.xlsx");
        }

        $isAdminReport = str_starts_with($type, 'admin-');
        $subtitle = $isAdminReport
            ? 'Laporan Eksekutif Platform TokoKita'
            : 'Toko: ' . ($user->store?->name ?? '-');

        $pdf = Pdf::loadView('reports.pdf.generic', [
            'title' => $export->title(),
            'subtitle' => $subtitle,
            'headings' => $export->headings(),
            'rows' => $export->array(),
            'filters' => $filters,
            'printedAt' => now()->format('d M Y H:i:s'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$type}-{$timestamp}.pdf");
    }

    /**
     * Authorize seller access and build a store-scoped export.
     */
    protected function sellerExport($user, callable $factory): object
    {
        abort_unless($user->role === 'seller' && $user->store !== null, 403);

        return $factory($user->store->id);
    }

    /**
     * Authorize admin access and build a platform-scoped export.
     */
    protected function adminExport($user, callable $factory): object
    {
        abort_unless($user->role === 'admin', 403);

        return $factory();
    }
}
