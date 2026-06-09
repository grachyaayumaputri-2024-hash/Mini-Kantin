@extends('layouts.vendor')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Total Pesanan Lunas</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-xl">✅</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Total Pendapatan</p>
                <p class="text-2xl font-bold text-orange-500 mt-1">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-xl">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Status Warung</p>
                <p class="text-xl font-bold text-gray-800 mt-1">
                    {{ $vendor->is_open ? '🟢 Buka' : '🔴 Tutup' }}
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-xl">🏪</div>
        </div>
    </div>

</div>

{{-- Recent Paid Orders --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

    <div class="p-5 border-b border-gray-50 flex items-center justify-between">
        <h2 class="font-bold text-gray-800">Pesanan Terbaru (Lunas)</h2>
        <a href="{{ route('vendor.orders') }}" class="text-sm text-orange-500 hover:text-orange-600 font-medium">
            Lihat Semua →
        </a>
    </div>

    @if($paidOrders->isEmpty())
    <div class="text-center py-16 text-gray-300">
        <div class="text-4xl mb-3">📋</div>
        <p class="font-medium text-gray-400">Belum ada pesanan yang lunas</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">No. Order</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Customer</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Item</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Total</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Waktu Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paidOrders as $order)
                <tr class="border-b border-gray-50 hover:bg-orange-50/50 transition">
                    <td class="px-5 py-3 font-mono text-xs text-gray-600">{{ $order->order_number }}</td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-700">{{ $order->customer->name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->customer->guest_code }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-500">
                        {{ $order->items->count() }} item
                    </td>
                    <td class="px-5 py-3 text-right font-semibold text-orange-500">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">
                        {{ $order->paid_at?->format('d M Y, H:i') ?? '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-5 py-4 border-t border-gray-50">
        {{ $paidOrders->links() }}
    </div>
    @endif

</div>

@endsection