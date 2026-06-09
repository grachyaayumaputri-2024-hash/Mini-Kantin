@extends('layouts.app')

@section('title', $vendor->stall_name . ' - KantinKu')

@section('navbar-right')
    <div class="flex items-center gap-3">
        <a href="{{ route('customer.home') }}" class="text-sm text-gray-500 hover:text-brand-500 transition">
            ← Kembali
        </a>
        <button onclick="toggleCart()"
                class="relative bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2">
            🛒
            <span id="cart-count" class="bg-white text-brand-600 rounded-full w-5 h-5 text-xs font-bold flex items-center justify-center">0</span>
            <span id="cart-total-nav">Rp 0</span>
        </button>
    </div>
@endsection

@section('content')

<div class="flex gap-6 items-start">

    {{-- ═══ LEFT: Menu ═══ --}}
    <div class="flex-1 min-w-0">

        {{-- Vendor Header --}}
        <div class="bg-white rounded-2xl p-5 mb-6 border border-orange-100 shadow-sm flex items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-orange-100 flex items-center justify-center text-3xl overflow-hidden flex-shrink-0">
                @if($vendor->image)
                    <img src="{{ asset('storage/' . $vendor->image) }}" class="w-full h-full object-cover">
                @else
                    🍽️
                @endif
            </div>
            <div>
                <h1 class="font-bold text-xl text-gray-800">{{ $vendor->stall_name }}</h1>
                <p class="text-gray-500 text-sm">{{ $vendor->description ?? 'Pilih menu favoritmu di bawah ini' }}</p>
            </div>
        </div>

        {{-- Categories & Menus --}}
        @foreach($categories as $category)
            @if($category->menus->isNotEmpty())
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <h2 class="font-bold text-gray-700 text-lg">{{ $category->name }}</h2>
                    <div class="flex-1 h-px bg-orange-100"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($category->menus as $menu)
                        @include('customer._menu_card', ['menu' => $menu])
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        @if($uncategorized->isNotEmpty())
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <h2 class="font-bold text-gray-700 text-lg">Menu Lainnya</h2>
                <div class="flex-1 h-px bg-orange-100"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($uncategorized as $menu)
                    @include('customer._menu_card', ['menu' => $menu])
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- ═══ RIGHT: Cart (desktop) ═══ --}}
    <div class="w-80 flex-shrink-0 sticky top-20 hidden lg:block">
        @include('customer._cart', ['vendor' => $vendor])
    </div>

</div>

{{-- ═══ Mobile Cart Drawer ═══ --}}
<div id="cart-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleCart()"></div>
<div id="cart-drawer"
     class="fixed right-0 top-0 bottom-0 w-80 bg-white z-50 shadow-2xl transform translate-x-full transition-transform duration-300 lg:hidden overflow-y-auto">
    <div class="p-4 border-b flex items-center justify-between">
        <h2 class="font-bold text-gray-800">Keranjang</h2>
        <button onclick="toggleCart()" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @include('customer._cart', ['vendor' => $vendor])
</div>

{{-- ═══ Checkout Modal ═══ --}}
<div id="checkout-modal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
        <div class="p-6 border-b">
            <h2 class="font-bold text-xl text-gray-800">Lengkapi Data Pemesan</h2>
            <p class="text-gray-500 text-sm mt-1">Tidak perlu mendaftar, langsung pesan!</p>
        </div>

        <form id="checkout-form" action="{{ route('customer.checkout') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
            <div id="checkout-items-input"></div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kamu *</label>
                <input type="text" name="customer_name" required placeholder="contoh: Budi"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">No. HP (opsional)</label>
                <input type="text" name="customer_phone" placeholder="08xxxxxxxxxx"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="payment-option cursor-pointer">
                        <input type="radio" name="payment_method" value="virtual_account" class="hidden" required>
                        <div class="border-2 border-gray-200 rounded-xl p-3 text-center hover:border-brand-400 transition payment-option-box">
                            <div class="text-2xl mb-1">🏦</div>
                            <div class="text-xs font-semibold text-gray-700">Virtual Account</div>
                            <div class="text-xs text-gray-400">BCA, BNI, BRI, dll</div>
                        </div>
                    </label>
                    <label class="payment-option cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="hidden">
                        <div class="border-2 border-gray-200 rounded-xl p-3 text-center hover:border-brand-400 transition payment-option-box">
                            <div class="text-2xl mb-1">📱</div>
                            <div class="text-xs font-semibold text-gray-700">QRIS</div>
                            <div class="text-xs text-gray-400">Scan QR Code</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="bg-orange-50 rounded-xl p-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Total Pembayaran</span>
                    <span class="font-bold text-brand-600 text-base" id="modal-total">Rp 0</span>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeCheckout()"
                        class="flex-1 border border-gray-200 text-gray-600 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-xl text-sm font-semibold transition">
                    Bayar Sekarang →
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ─── Cart State ──────────────────────────────────────────────────
let cart = {};

function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = { name, price, qty: 1 };
    }
    updateCartUI();
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    updateCartUI();
}

function updateCartUI() {
    const items  = Object.entries(cart);
    const total  = items.reduce((s, [, v]) => s + v.price * v.qty, 0);
    const count  = items.reduce((s, [, v]) => s + v.qty, 0);

    // Update nav badge
    document.getElementById('cart-count').textContent = count;
    document.getElementById('cart-total-nav').textContent = formatRp(total);

    // Update both cart panels (desktop + mobile)
    ['cart-items', 'cart-items-mobile'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        if (items.length === 0) {
            el.innerHTML = `<div class="text-center py-10 text-gray-300">
                <div class="text-4xl mb-2">🛒</div>
                <p class="text-sm">Keranjang kosong</p>
            </div>`;
        } else {
            el.innerHTML = items.map(([menuId, item]) => `
                <div class="flex items-center gap-3 py-3 border-b border-gray-50 last:border-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-700 truncate">${item.name}</p>
                        <p class="text-xs text-brand-500">${formatRp(item.price)}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <button onclick="changeQty(${menuId}, -1)"
                                class="w-7 h-7 rounded-lg bg-orange-100 hover:bg-orange-200 text-brand-600 font-bold text-sm transition flex items-center justify-center">−</button>
                        <span class="text-sm font-semibold w-5 text-center">${item.qty}</span>
                        <button onclick="changeQty(${menuId}, 1)"
                                class="w-7 h-7 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm transition flex items-center justify-center">+</button>
                    </div>
                </div>
            `).join('');
        }
    });

    // Update totals
    ['cart-subtotal', 'cart-subtotal-mobile'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = formatRp(total);
    });

    // Update qty badges on menu cards
    items.forEach(([menuId, item]) => {
        const badge = document.getElementById(`qty-badge-${menuId}`);
        if (badge) {
            badge.textContent = item.qty;
            badge.classList.remove('hidden');
        }
    });

    // Hide badges for removed items
    document.querySelectorAll('[id^="qty-badge-"]').forEach(b => {
        const id = b.id.replace('qty-badge-', '');
        if (!cart[id]) b.classList.add('hidden');
    });
}

// ─── Cart Drawer (mobile) ────────────────────────────────────────
function toggleCart() {
    const drawer  = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    const isOpen  = !drawer.classList.contains('translate-x-full');

    if (isOpen) {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('hidden');
    } else {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
    }
}

// ─── Checkout Modal ──────────────────────────────────────────────
function openCheckout() {
    const items = Object.entries(cart);
    if (items.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }

    const total = items.reduce((s, [, v]) => s + v.price * v.qty, 0);
    document.getElementById('modal-total').textContent = formatRp(total);

    // Build hidden inputs
    const container = document.getElementById('checkout-items-input');
    container.innerHTML = items.map(([menuId, item], i) => `
        <input type="hidden" name="items[${i}][menu_id]" value="${menuId}">
        <input type="hidden" name="items[${i}][quantity]" value="${item.qty}">
    `).join('');

    document.getElementById('checkout-modal').classList.remove('hidden');
    document.getElementById('checkout-modal').classList.add('flex');
}

function closeCheckout() {
    document.getElementById('checkout-modal').classList.add('hidden');
    document.getElementById('checkout-modal').classList.remove('flex');
}

// Payment method highlight
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.payment-option input').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.payment-option-box').forEach(box => {
                box.classList.remove('border-brand-500', 'bg-orange-50');
                box.classList.add('border-gray-200');
            });
            const box = radio.closest('.payment-option').querySelector('.payment-option-box');
            box.classList.add('border-brand-500', 'bg-orange-50');
            box.classList.remove('border-gray-200');
        });
    });
});

// ─── Helpers ─────────────────────────────────────────────────────
function formatRp(amount) {
    return 'Rp ' + amount.toLocaleString('id-ID');
}
</script>
@endpush