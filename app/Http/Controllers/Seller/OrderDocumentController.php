<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OrderDocumentController extends Controller
{
    /**
     * Print seller invoice or A6 shipping label PDF for an order.
     */
    public function print(Request $request, Order $order): Response
    {
        $this->authorize('manageBySeller', $order);
        $order->load(['items', 'store', 'shipment', 'user']);

        $type = $request->string('type', 'invoice')->toString();

        if ($type === 'label') {
            return Pdf::loadView('pdf.shipping-label', compact('order'))
                ->setPaper('a6')
                ->stream("Label-{$order->order_number}.pdf");
        }

        return Pdf::loadView('pdf.seller-invoice', compact('order'))
            ->stream("Invoice-{$order->order_number}.pdf");
    }
}
