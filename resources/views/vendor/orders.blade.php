@extends('layouts.vendor')

@section('title', 'Pesanan Lunas')
@section('page-title', 'Pesanan Lunas')

@section('content')

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

    <div class="p-5 border-b border-gray-50">
        <h2 class="font-bold text-gray-800">Semua Pesanan dengan Status Lunas</h2>
        <p class="text-sm text-gray-400 mt-0.5">Hanya menampilkan pesanan yang sudah terbayar</p>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-20 text-gray-300">
        <div class="text-5xl mb-3">📋</div>
        <p class="font-medium text-gray-400">Belum ada pesanan yang lunas</p>
    </div>
    @else

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-50 bg-gray-50/50">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">No. Order</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Customer</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Item Pesanan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Pembayaran</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Total</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Waktu Bayar</th>
                    <th class="text-center px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="border-b border-gray-50 hover:bg-orange-50/40 transition cursor-pointer"
                    onclick="toggleDetail('detail-{{ $order->id }}')">
                    <td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $order->order_number }}</td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-700">{{ $order->customer->name }}</p>
                        <p class="text-xs text-gray-400 font-mono">{{ $order->customer->guest_code }}</p>
                    </td>
                    <td class="px-5 py-4 text-gray-500">
                        <div class="text-xs space-y-0.5">
                            @foreach($order->items as $item)
                                <p>{{ $item->menu_name }} <span class="text-gray-400">×{{ $item->quantity }}</span></p>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-medium px-2 py-1 rounded-full
                            {{ $order->payment_method === 'qris' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                            {{ $order->payment_method === 'qris' ? '📱 QRIS' : '🏦 VA' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right font-bold text-orange-500">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 text-gray-400 text-xs">
                        {{ $order->paid_at?->format('d M Y') }}<br>
                        <span class="font-mono">{{ $order->paid_at?->format('H:i') }}</span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            LUNAS
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-5 py-4 border-t border-gray-50">
        {{ $orders->links() }}
    </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
function toggleDetail(id) {
    // Simple row expand — optional enhancement
}
</script>
@endpush