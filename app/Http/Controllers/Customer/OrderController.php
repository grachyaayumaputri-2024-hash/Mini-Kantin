<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{Customer, Menu, MenuCategory, Order, OrderItem, Vendor};
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    public function index()
    {
        $vendors = Vendor::where('is_open', true)->get();
        return view('customer.index', compact('vendors'));
    }

    public function menu(Vendor $vendor)
    {
        $categories = MenuCategory::with(['menus' => fn($q) => $q->where('is_available', true)])
            ->where('vendor_id', $vendor->id)->get();
        $uncategorized = Menu::where('vendor_id', $vendor->id)
            ->whereNull('menu_category_id')->where('is_available', true)->get();
        return view('customer.menu', compact('vendor', 'categories', 'uncategorized'));
    }

    public function getMenusByVendor(Vendor $vendor)
    {
        $categories = MenuCategory::with(['menus' => fn($q) => $q->where('is_available', true)])
            ->where('vendor_id', $vendor->id)->get();
        return response()->json(['vendor' => $vendor, 'categories' => $categories]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'vendor_id'          => 'required|exists:vendors,id',
            'customer_name'      => 'required|string|max:100',
            'customer_phone'     => 'nullable|string|max:20',
            'payment_method'     => 'required|in:virtual_account,qris',
            'items'              => 'required|array|min:1',
            'items.*.menu_id'    => 'required|exists:menus,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.notes'      => 'nullable|string|max:255',
        ]);

        if (empty(config('midtrans.server_key'))) {
            return back()->withErrors([
                'payment' => '⚠️ MIDTRANS_SERVER_KEY belum diisi di file .env! Isi dulu lalu jalankan: php artisan config:clear'
            ]);
        }

        DB::beginTransaction();
        try {
            $customer = Customer::create([
                'guest_code' => Customer::generateGuestCode(),
                'name'       => $request->customer_name,
                'phone'      => $request->customer_phone,
            ]);

            $vendor  = Vendor::findOrFail($request->vendor_id);
            $menuIds = collect($request->items)->pluck('menu_id');
            $menus   = Menu::whereIn('id', $menuIds)
                ->where('vendor_id', $vendor->id)->where('is_available', true)
                ->get()->keyBy('id');

            $totalAmount = 0;
            $itemsData   = [];
            foreach ($request->items as $item) {
                $menu = $menus->get($item['menu_id']);
                if (!$menu) continue;
                $subtotal     = $menu->price * $item['quantity'];
                $totalAmount += $subtotal;
                $itemsData[] = [
                    'menu_id'   => $menu->id, 'menu_name' => $menu->name,
                    'price'     => $menu->price, 'quantity'  => $item['quantity'],
                    'subtotal'  => $subtotal,   'notes'     => $item['notes'] ?? null,
                ];
            }

            $order = Order::create([
                'order_number'   => Order::generateOrderNumber(),
                'customer_id'    => $customer->id,
                'vendor_id'      => $vendor->id,
                'total_amount'   => $totalAmount,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
                'payment_status' => 'unpaid',
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }

            $result = $this->midtrans->createTransaction($order, $request->payment_method);

            if (!$result['success']) {
                DB::rollBack();
                $errorMsg = $result['message'] ?? 'Pembayaran gagal';
                $lower    = strtolower($errorMsg);
                if (str_contains($lower, 'unauthorized') || str_contains($lower, 'access denied') || str_contains($lower, 'key')) {
                    $errorMsg = '⚠️ Midtrans Key tidak valid! Cara fix: (1) Login dashboard.midtrans.com (2) Settings → Access Keys (3) Copy Server Key & Client Key berawalan "SB-" (4) Isi di .env (5) php artisan config:clear';
                }
                return back()->withErrors(['payment' => $errorMsg]);
            }

            $order->update([
                'snap_token'        => $result['token'],
                'midtrans_order_id' => $order->order_number,
                'payment_url'       => $result['redirect_url'],
            ]);

            DB::commit();
            Session::put('current_order_id', $order->id);
            return redirect()->route('customer.payment', $order);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout error', ['error' => $e->getMessage()]);
            return back()->withErrors(['payment' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function payment(Order $order)
    {
        if ($order->isPaid()) return redirect()->route('customer.success', $order);
        $clientKey = $this->midtrans->getClientKey();
        $snapUrl   = $this->midtrans->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        return view('customer.payment', compact('order', 'clientKey', 'snapUrl'));
    }

    public function success(Order $order)
    {
        $order->load(['items', 'vendor', 'customer']);
        return view('customer.success', compact('order'));
    }

    // ─── Dipanggil dari frontend setelah Midtrans onSuccess ──────────────────
    // Ini solusi utama agar status langsung update TANPA perlu webhook publik
    public function markPaidFromFrontend(Request $request, Order $order)
    {
        if ($order->isPaid()) {
            return response()->json(['success' => true, 'already_paid' => true]);
        }

        $midtransResult = $request->input('midtrans_result', []);

        $order->update([
            'payment_status'    => 'lunas',
            'status'            => 'processing',
            'payment_response'  => $midtransResult,
            'paid_at'           => now(),
        ]);

        Log::info('Order marked paid from frontend', [
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
        ]);

        return response()->json(['success' => true]);
    }

    public function checkPaymentStatus(Order $order)
    {
        return response()->json([
            'payment_status' => $order->payment_status,
            'is_paid'        => $order->isPaid(),
            'redirect_url'   => $order->isPaid() ? route('customer.success', $order) : null,
        ]);
    }

    // ─── Webhook Midtrans (opsional, backup jika ada ngrok) ──────────────────
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Midtrans webhook', $payload);

        if (!$this->midtrans->verifyNotification($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $payload['order_id'])->first();
        if (!$order) return response()->json(['message' => 'Order not found'], 404);

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status'] ?? '';

        if (($transactionStatus === 'capture' && $fraudStatus === 'accept') || $transactionStatus === 'settlement') {
            if (!$order->isPaid()) {
                $order->update([
                    'payment_status'   => 'lunas',
                    'status'           => 'processing',
                    'payment_response' => $payload,
                    'paid_at'          => now(),
                ]);
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $order->update(['status' => 'cancelled', 'payment_status' => 'unpaid']);
        }

        return response()->json(['message' => 'OK']);
    }
}
