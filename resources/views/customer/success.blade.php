@extends('layouts.app')

@section('title', 'Pesanan Berhasil!')

@section('content')

<div class="max-w-lg mx-auto py-8">

    <div class="text-center mb-8">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="font-serif text-4xl text-gray-800 mb-2">
            Pesanan <span class="text-green-500">Berhasil!</span>
        </h1>
        <p class="text-gray-500">Terima kasih, <strong class="text-gray-700">{{ $order->customer->name }}</strong>! Pesananmu sudah diterima.</p>
        <p class="text-sm text-gray-400 mt-1">
            ID Kamu: <span class="font-mono bg-gray-100 px-2 py-0.5 rounded">{{ $order->customer->guest_code }}</span>
        </p>
    </div>

    {{-- ══ Tabel Pesanan (sesuai modul: tabel pesanan) ══ --}}
    <div class="bg-white rounded-2xl border border-green-100 shadow-sm overflow-hidden mb-4">

        {{-- Header: status & nomor --}}
        <div class="bg-green-50 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Nomor Order</p>
                <p class="font-bold text-gray-800 font-mono">{{ $order->order_number }}</p>
            </div>
            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wide">
                {{ strtoupper($order->payment_status) }}
            </span>
        </div>

        {{-- Data pesanan (kolom sesuai tabel pesanan modul) --}}
        <div class="px-5 py-4 space-y-3 border-b border-gray-50">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Warung</span>
                <span class="font-semibold text-gray-700">{{ $order->vendor->stall_name }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Timestamp</span>
                <span class="font-medium text-gray-700">
                    {{ $order->paid_at?->format('d M Y, H:i:s') ?? $order->created_at->format('d M Y, H:i:s') }}
                </span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Total</span>
                <span class="font-bold text-brand-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Metode Bayar</span>
                <span class="font-medium text-gray-700">
                    {{ $order->payment_method === 'virtual_account' ? '🏦 Virtual Account' : '📱 QRIS' }}
                </span>
            </div>
            <div class="flex justify-between text-sm items-center">
                <span class="text-gray-400">Status Bayar</span>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                    {{ strtoupper($order->payment_status) }}
                </span>
            </div>
        </div>

        {{-- ══ Detail Pesanan (sesuai modul: tabel detail_pesanan) ══ --}}
        <div class="px-5 py-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Detail Pesanan</p>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-400 font-mono">#{{ $item->id }}</span>
                                <span class="font-semibold text-gray-700 text-sm">{{ $item->menu_name }}</span>
                            </div>
                            <div class="flex items-center gap-3 mt-1.5 text-xs text-gray-500">
                                <span>Jumlah: <strong>{{ $item->quantity }}</strong></span>
                                <span>•</span>
                                <span>Harga: <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong></span>
                            </div>
                            @if($item->notes)
                                <p class="text-xs text-gray-400 italic mt-1.5 bg-white rounded-lg px-2 py-1 border border-gray-100">
                                    📝 Catatan: {{ $item->notes }}
                                </p>
                            @else
                                <p class="text-xs text-gray-300 italic mt-1.5">Catatan: -</p>
                            @endif
                        </div>
                        <div class="text-right ml-3 flex-shrink-0">
                            <p class="font-bold text-brand-600 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Subtotal</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Total footer --}}
        <div class="px-5 py-4 bg-green-50 flex justify-between items-center rounded-b-2xl">
            <span class="font-bold text-gray-700">Total Dibayar</span>
            <span class="font-bold text-green-600 text-xl">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <p class="text-center text-sm text-gray-400 mb-6">
        Dibayar via:
        <span class="font-medium text-gray-600">
            {{ $order->payment_method === 'virtual_account' ? '🏦 Virtual Account' : '📱 QRIS' }}
        </span>
    </p>

    {{-- QR Code ID Pesanan --}}
    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 mb-6 text-center">
        <p class="text-sm font-semibold text-gray-600 mb-1">QR Code Pesanan</p>
        <p class="text-xs text-gray-400 mb-4">Tunjukkan QR ini ke kasir sebagai bukti pembayaran</p>
        <div class="flex justify-center">
            <div class="bg-white border-2 border-orange-200 rounded-2xl p-4 inline-block" id="qr-success"></div>
        </div>
        <p class="text-xs font-mono text-gray-500 mt-3 bg-gray-50 px-3 py-1.5 rounded-lg inline-block">
            {{ $order->order_number }}
        </p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('customer.home') }}"
           class="bg-brand-500 hover:bg-brand-600 text-white px-8 py-3 rounded-xl font-semibold transition text-center">
            Pesan Lagi
        </a>
        <a href="{{ route('customer.menu', $order->vendor) }}"
           class="border border-brand-200 text-brand-600 hover:bg-brand-50 px-8 py-3 rounded-xl font-semibold transition text-center">
            Kembali ke Menu
        </a>
    </div>

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new QRCode(document.getElementById('qr-success'), {
        text: "{{ $order->order_number }}",
        width: 180,
        height: 180,
        colorDark: "#1f2937",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.M
    });
});
</script>
@endpush

@endsection
