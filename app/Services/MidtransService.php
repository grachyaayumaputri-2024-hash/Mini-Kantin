<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $baseUrl;

    public function __construct()
    {
        $this->serverKey    = config('midtrans.server_key');
        $this->clientKey    = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production', false);
        $this->baseUrl      = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function getClientKey(): string  { return $this->clientKey; }
    public function isProduction(): bool    { return $this->isProduction; }

    public function createTransaction(Order $order, string $paymentMethod = 'all'): array
    {
        $order->load(['customer', 'items', 'vendor']);

        $payload = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer->name,
                'email'      => $order->customer->guest_code . '@kantin.app',
                'phone'      => $order->customer->phone ?? '08000000000',
            ],
            'item_details' => $order->items->map(fn($item) => [
                'id'       => (string) $item->menu_id,
                'price'    => (int) $item->price,
                'quantity' => $item->quantity,
                'name'     => substr($item->menu_name, 0, 50), // max 50 char
            ])->toArray(),
        ];

        // ── Payment method filter ──────────────────────────────────────────────
        // Midtrans Snap: QRIS menggunakan "gopay" atau "other_qris" tergantung versi
        // Kita support keduanya agar lebih kompatibel
        if ($paymentMethod === 'virtual_account') {
            $payload['enabled_payments'] = [
                'bca_va', 'bni_va', 'bri_va', 'mandiri_bill',
                'permata_va', 'cimb_va', 'danamon_va', 'other_va',
            ];
        } elseif ($paymentMethod === 'qris') {
            // Midtrans Snap mendukung QRIS via gopay atau qris (tergantung akun)
            // Kita aktifkan keduanya supaya pasti ada salah satu yang muncul
            $payload['enabled_payments'] = ['gopay', 'qris', 'shopeepay'];
        }
        // Jika 'all', tidak set enabled_payments → semua metode muncul

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($this->serverKey, '')
                ->post("{$this->baseUrl}/transactions", $payload);

            Log::info('Midtrans create transaction', [
                'order'    => $order->order_number,
                'method'   => $paymentMethod,
                'status'   => $response->status(),
                'response' => $response->json(),
            ]);

            if ($response->successful()) {
                return [
                    'success'      => true,
                    'token'        => $response->json('token'),
                    'redirect_url' => $response->json('redirect_url'),
                ];
            }

            $errorMessages = $response->json('error_messages');
            $errorMsg      = is_array($errorMessages) ? implode(', ', $errorMessages) : 'Payment failed';

            return ['success' => false, 'message' => $errorMsg];

        } catch (\Exception $e) {
            Log::error('Midtrans exception', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function verifyNotification(array $payload): bool
    {
        $signatureKey = hash('sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $this->serverKey
        );
        return $signatureKey === ($payload['signature_key'] ?? '');
    }

    public function getTransactionStatus(string $orderId): array
    {
        $apiBase = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        $response = Http::withBasicAuth($this->serverKey, '')
            ->get("{$apiBase}/{$orderId}/status");

        return $response->json();
    }
}
