<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class InvoiceController extends Controller
{
    /**
     * Generate and download the transaction invoice PDF for an authorized user.
     */
    public function download(Order $order): Response
    {
        $this->authorize('view', $order);

        $order->load(['items', 'store', 'paymentGroup.payment', 'shipment', 'user']);

        $paymentLabel = in_array($order->status, ['pending_payment', 'cancelled'], true)
            ? strtoupper($order->status === 'cancelled' ? 'DIBATALKAN' : 'BELUM LUNAS')
            : 'LUNAS';

        $pdf = Pdf::loadView('pdf.invoice', compact('order', 'paymentLabel'));

        return $pdf->download("Invoice-{$order->order_number}.pdf");
    }
}
