@php $isMobile = isset($isMobile) && $isMobile; @endphp
@php $suffix = $isMobile ? '-mobile' : ''; @endphp

<div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">

    {{-- Header --}}
    <div class="p-4 border-b border-orange-50 bg-orange-50">
        <h2 class="font-bold text-gray-800 flex items-center gap-2">
            🛒 Keranjang Pesanan
        </h2>
        <p class="text-xs text-gray-500 mt-0.5">{{ $vendor->stall_name }}</p>
    </div>

    {{-- Items --}}
    <div id="cart-items{{ $suffix }}" class="p-4 min-h-[120px] max-h-80 overflow-y-auto">
        <div class="text-center py-10 text-gray-300">
            <div class="text-4xl mb-2">🛒</div>
            <p class="text-sm">Keranjang kosong</p>
        </div>
    </div>

    {{-- Footer --}}
    <div class="p-4 border-t border-orange-50">
        <div class="flex justify-between items-center mb-4">
            <span class="text-sm text-gray-500">Total</span>
            <span id="cart-subtotal{{ $suffix }}" class="font-bold text-brand-600 text-lg">Rp 0</span>
        </div>
        <button onclick="openCheckout()"
                class="w-full bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-xl font-semibold text-sm transition active:scale-95 flex items-center justify-center gap-2">
            Lanjut Bayar
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </div>

</div>