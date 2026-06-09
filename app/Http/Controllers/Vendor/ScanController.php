<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScanController extends Controller
{
    // Laravel 11: tidak pakai $this->middleware() di constructor
    // Middleware auth:vendor sudah didefinisikan di routes/web.php

    public function index()
    {
        return view('vendor.scan');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
        ]);

        $vendor = Auth::guard('vendor')->user();

        $order = Order::with(['customer', 'items', 'vendor'])
            ->where('order_number', trim($request->order_number))
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$order) {
            $orderExists = Order::where('order_number', trim($request->order_number))->exists();

            return response()->json([
                'success' => false,
                'message' => $orderExists
                    ? 'Pesanan ini bukan milik warung Anda'
                    : 'QR Code tidak valid atau pesanan tidak ditemukan',
            ]);
        }

        return response()->json([
            'success' => true,
            'order'   => [
                'order_number'         => $order->order_number,
                'customer_name'        => $order->customer->name,
                'guest_code'           => $order->customer->guest_code,
                'payment_status'       => $order->payment_status,
                'payment_method'       => $order->payment_method,
                'payment_method_label' => $order->payment_method === 'virtual_account'
                    ? '🏦 Virtual Account'
                    : '📱 QRIS',
                'total_formatted'      => number_format($order->total_amount, 0, ',', '.'),
                'paid_at'              => $order->paid_at?->format('d M Y, H:i'),
                'items' => $order->items->map(fn($item) => [
                    'menu_name'          => $item->menu_name,
                    'quantity'           => $item->quantity,
                    'price_formatted'    => number_format($item->price, 0, ',', '.'),
                    'subtotal_formatted' => number_format($item->subtotal, 0, ',', '.'),
                    'notes'              => $item->notes,
                ]),
            ],
        ]);
    }
}