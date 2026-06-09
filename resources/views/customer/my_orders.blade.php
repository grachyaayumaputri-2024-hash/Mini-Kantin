@extends('layouts.app')

@section('title', 'QR Code Pesanan Saya')

@section('navbar-right')
    <a href="{{ route('vendor.login') }}" class="text-sm text-gray-500 hover:text-brand-500 transition font-medium">
        Login Vendor →
    </a>
@endsection

@section('content')
<div class="max-w-lg mx-auto py-6">

    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">📱</div>
        <h1 class="font-serif text-3xl text-gray-800 mb-2">QR Code Pesananku</h1>
        <p class="text-gray-500 text-sm">Masukkan ID kamu untuk menampilkan QR Code bukti pembayaran</p>
    </div>

    {{-- Search form --}}
    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 mb-6">
        <h2 class="font-semibold text-gray-700 mb-1">Cari Pesanan</h2>
        <p class="text-xs text-gray-400 mb-3">ID kamu diberikan saat checkout (contoh: Guest_0000001)</p>
        <form method="GET" action="{{ route('customer.my-orders') }}" class="flex gap-2">
            <input type="text" name="guest_code"
                   value="{{ request('guest_code') }}"
                   placeholder="Guest_0000001"
                   class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 font-mono">
            <button type="submit"
                    class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition whitespace-nowrap">
                Tampilkan
            </button>
        </form>
    </div>

    @if(isset($orders))
        @if($orders->isEmpty())
            <div class="text-center py-14 text-gray-300">
                <div class="text-5xl mb-3">🔍</div>
                <p class="text-gray-400 font-medium">Pesanan tidak ditemukan</p>
                <p class="text-sm text-gray-300 mt-1">Pastikan ID yang kamu masukkan benar</p>
            </div>
        @else
            <div class="space-y-5">
                @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">

                    {{-- Header --}}
                    <div class="px-5 py-4 flex items-center justify-between
                        {{ $order->payment_status === 'lunas' ? 'bg-green-50 border-b border-green-100' : 'bg-orange-50 border-b border-orange-100' }}">
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">Nomor Order</p>
                            <p class="font-bold font-mono text-gray-800 text-sm">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $order->vendor->stall_name }} •
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold px-3 py-1.5 rounded-full uppercase block
                                {{ $order->payment_status === 'lunas' ? 'bg-green-500 text-white' : 'bg-orange-400 text-white' }}">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $order->payment_method === 'virtual_account' ? '🏦 VA' : '📱 QRIS' }}
                            </p>
                        </div>
                    </div>

                    {{-- QR Code (only if lunas) --}}
                    @if($order->payment_status === 'lunas')
                    <div class="p-5 text-center border-b border-gray-50">
                        <p class="text-xs font-semibold text-gray-500 mb-1">QR Code Bukti Pembayaran</p>
                        <p class="text-xs text-gray-400 mb-4">Tunjukkan ke kasir untuk konfirmasi</p>
                        <div class="flex justify-center">
                            <div class="bg-white border-2 border-orange-200 rounded-2xl p-4 shadow-inner inline-block"
                                 id="qr-order-{{ $order->id }}"></div>
                        </div>
                        <p class="text-xs font-mono text-gray-400 mt-3 bg-gray-50 px-3 py-1.5 rounded-lg inline-block">
                            {{ $order->order_number }}
                        </p>
                    </div>
                    @else
                    <div class="px-5 py-4 text-center text-sm text-orange-400 bg-orange-50/50 border-b border-orange-100">
                        ⏳ QR Code hanya tersedia setelah pembayaran lunas
                    </div>
                    @endif

                    {{-- Items --}}
                    <div class="px-5 py-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Detail Pesanan</p>
                        @foreach($order->items as $item)
                        <div class="flex justify-between text-sm py-1.5 border-b border-gray-50 last:border-0">
                            <span class="text-gray-600">
                                {{ $item->menu_name }}
                                <span class="text-gray-400">×{{ $item->quantity }}</span>
                            </span>
                            <span class="font-medium text-gray-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                        <div class="flex justify-between font-bold text-sm pt-3 mt-1">
                            <span class="text-gray-700">Total</span>
                            <span class="text-brand-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    @endif

    <div class="mt-8 text-center">
        <a href="{{ route('customer.home') }}" class="text-sm text-gray-400 hover:text-brand-500 transition">
            ← Pesan lagi
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(isset($orders))
        @foreach($orders as $order)
            @if($order->payment_status === 'lunas')
            new QRCode(document.getElementById('qr-order-{{ $order->id }}'), {
                text: "{{ $order->order_number }}",
                width: 180,
                height: 180,
                colorDark: "#1f2937",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
            @endif
        @endforeach
    @endif
});
</script>
@endpush