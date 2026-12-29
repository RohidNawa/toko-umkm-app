<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\ShipOrderRequest;
use App\Models\Order;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    /**
     * Record courier tracking number and mark order as shipped.
     */
    public function ship(ShipOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('manageBySeller', $order);
        $data = $request->validated();

        DB::transaction(function () use ($order, $data): void {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'processing') {
                abort(422, 'Pesanan harus berstatus Diproses sebelum dikirim.');
            }

            $shippedAt = $data['shipped_at'] ?? now();
            $autoCompleteDays = (int) PlatformSetting::getValue('auto_complete_days', 7);

            $locked->shipment()->updateOrCreate(
                ['order_id' => $locked->id],
                [
                    'courier_name' => $data['courier_name'],
                    'tracking_number' => $data['tracking_number'],
                    'notes' => $data['notes'] ?? null,
                    'shipped_at' => $shippedAt,
                ]
            );

            $locked->update([
                'status' => 'shipped',
                'shipped_at' => $shippedAt,
                'auto_complete_at' => now()->addDays($autoCompleteDays),
            ]);

            $locked->statusHistories()->create([
                'status' => 'shipped',
                'actor_type' => 'seller',
                'note' => "Dikirim via {$data['courier_name']} (Resi: {$data['tracking_number']})",
            ]);
        });

        return redirect()->back()->with('success', 'Nomor resi tersimpan dan pesanan berstatus Dikirim.');
    }
}
