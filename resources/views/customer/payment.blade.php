@extends('layouts.app')

@section('title', 'Pembayaran - ' . $order->order_number)

@section('content')

<div class="max-w-lg mx-auto">

    <div class="text-center mb-8 pt-4">
        <div class="w-16 h-16 bg-brand-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
        </div>
        <h1 class="font-serif text-3xl text-gray-800">Selesaikan Pembayaran</h1>
        <p class="text-gray-500 mt-1">Order <span class="font-semibold text-gray-700">{{ $order->order_number }}</span></p>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm mb-6">
        <div class="p-5 border-b border-orange-50">
            <h2 class="font-semibold text-gray-700">Ringkasan Pesanan</h2>
            <p class="text-sm text-gray-400">{{ $order->vendor->stall_name }} • {{ $order->customer->guest_code }}</p>
        </div>
        <div class="p-5 space-y-3">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <div>
                    <span class="font-medium text-gray-700">{{ $item->menu_name }}</span>
                    <span class="text-gray-400 ml-2">×{{ $item->quantity }}</span>
                    @if($item->notes)
                        <p class="text-xs text-gray-400 italic mt-0.5">{{ $item->notes }}</p>
                    @endif
                </div>
                <span class="text-gray-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        <div class="px-5 py-4 bg-orange-50 rounded-b-2xl flex justify-between items-center">
            <span class="font-bold text-gray-700">Total</span>
            <span class="font-bold text-brand-600 text-xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 text-center">
        <div id="payment-pending">
            <p class="text-gray-500 text-sm mb-6">
                Klik tombol di bawah untuk membuka halaman pembayaran Midtrans.<br>
                Metode:
                @if($order->payment_method === 'virtual_account')
                    <strong>Virtual Account</strong> (BCA, BNI, BRI, dll)
                @elseif($order->payment_method === 'qris')
                    <strong>QRIS</strong>
                @endif
            </p>
            <button id="pay-button" onclick="payNow()"
                    class="w-full bg-brand-500 hover:bg-brand-600 text-white py-4 rounded-xl font-bold text-lg transition active:scale-95 flex items-center justify-center gap-3">
                <span id="pay-btn-text">Bayar Sekarang</span>
                <div id="pay-spinner" class="spinner hidden"></div>
            </button>
            <p class="text-xs text-gray-400 mt-4">🔒 Pembayaran aman melalui Midtrans (Gojek Group)</p>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">
        Jika ada kendala, hubungi kasir atau tunggu beberapa saat lalu refresh halaman ini.
    </p>
</div>

{{-- ═══ SUCCESS POPUP MODAL ═══ --}}
<div id="success-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">

    <div id="success-modal-box"
         class="bg-white rounded-3xl shadow-2xl w-full max-w-md text-center p-8 transform scale-90 opacity-0 transition-all duration-300 overflow-y-auto max-h-[90vh]">

        <div class="relative mx-auto mb-5 w-24 h-24">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center">
                <svg id="check-icon" class="w-12 h-12 text-green-500 opacity-0 scale-50 transition-all duration-500"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full animate-bounce" style="animation-delay:0.1s"></div>
            <div class="absolute -top-2 left-3 w-3 h-3 bg-brand-400 rounded-full animate-bounce" style="animation-delay:0.2s"></div>
            <div class="absolute top-0 -left-2 w-3 h-3 bg-pink-400 rounded-full animate-bounce" style="animation-delay:0.3s"></div>
            <div class="absolute -bottom-1 -right-2 w-3 h-3 bg-green-400 rounded-full animate-bounce" style="animation-delay:0.15s"></div>
        </div>

        <h2 class="font-serif text-2xl text-gray-800 mb-1">Terima kasih sudah jajan!</h2>
        <p class="text-gray-500 text-sm leading-relaxed mb-5">
            Pesananmu sedang diproses oleh <strong class="text-gray-700">{{ $order->vendor->stall_name }}</strong>, silahkan ditunggu ya! 😊
        </p>

        {{-- Detail Pesanan --}}
        <div class="bg-orange-50 rounded-2xl p-4 mb-5 text-left space-y-2.5">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">ID Pesanan</span>
                <span class="font-mono font-bold text-gray-700">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Nama</span>
                <span class="font-semibold text-gray-700">{{ $order->customer->name }}
                    <span class="text-gray-400 font-normal">({{ $order->customer->guest_code }})</span>
                </span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">Timestamp</span>
                <span class="font-medium text-gray-700" id="popup-timestamp">-</span>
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
                <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    LUNAS
                </span>
            </div>
        </div>

        {{-- QR Code ID Pesanan --}}
        <div class="mb-5">
            <p class="text-xs text-gray-400 mb-2">QR Code ID Pesanan</p>
            <div class="bg-white border-2 border-orange-100 rounded-2xl p-4 inline-block">
                <div id="qr-code-popup"></div>
            </div>
            <p class="text-xs font-mono text-gray-500 mt-2">{{ $order->order_number }}</p>
        </div>

        <div class="flex flex-col gap-3">
            <a href="{{ route('customer.success', $order) }}"
               class="w-full bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-xl font-semibold text-sm transition flex items-center justify-center gap-2">
                📋 Lihat Riwayat Pesanan
            </a>
            <a href="{{ route('customer.home') }}"
               class="w-full border border-gray-200 hover:bg-gray-50 text-gray-600 py-3 rounded-xl font-semibold text-sm transition">
                🏠 Kembali ke Menu Utama
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
const snapToken   = "{{ $order->snap_token }}";
const statusUrl   = "{{ route('customer.payment.status', $order) }}";
const markPaidUrl = "{{ route('customer.payment.markpaid', $order) }}";
const csrfToken   = document.querySelector('meta[name="csrf-token"]').content;

function payNow() {
    document.getElementById('pay-btn-text').textContent = 'Membuka Pembayaran...';
    document.getElementById('pay-spinner').classList.remove('hidden');
    document.getElementById('pay-button').disabled = true;

    snap.pay(snapToken, {
        onSuccess: function(result) {
            markOrderPaid(result);
        },
        onPending: function(result) {
            // QRIS & VA: status jadi pending dulu, polling akan mendeteksi
            startPolling();
            resetPayButton();
        },
        onError: function(result) {
            alert('Pembayaran gagal. Silahkan coba lagi.');
            resetPayButton();
        },
        onClose: function() {
            // User tutup popup — tetap poll kalau sudah bayar QRIS
            startPolling();
            resetPayButton();
        }
    });
}

async function markOrderPaid(result) {
    try {
        await fetch(markPaidUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ midtrans_result: result })
        });
    } catch(e) { console.error(e); }
    showSuccessPopup();
}

function resetPayButton() {
    document.getElementById('pay-btn-text').textContent = 'Bayar Sekarang';
    document.getElementById('pay-spinner').classList.add('hidden');
    document.getElementById('pay-button').disabled = false;
}

// Polling — penting untuk QRIS karena onSuccess tidak selalu terpanggil
let pollingInterval = null;
let pollCount = 0;

function startPolling() {
    if (pollingInterval) return;
    pollingInterval = setInterval(async () => {
        pollCount++;
        if (pollCount > 60) { clearInterval(pollingInterval); return; } // max 4 menit
        try {
            const res  = await fetch(statusUrl);
            const data = await res.json();
            if (data.is_paid) {
                clearInterval(pollingInterval);
                showSuccessPopup();
            }
        } catch(e) {}
    }, 4000);
}

function showSuccessPopup() {
    // Set timestamp saat ini
    const now = new Date();
    document.getElementById('popup-timestamp').textContent =
        now.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });

    // Generate QR Code berisi order number
    const qrContainer = document.getElementById('qr-code-popup');
    if (qrContainer && !qrContainer.hasChildNodes()) {
        new QRCode(qrContainer, {
            text: "{{ $order->order_number }}",
            width: 160,
            height: 160,
            colorDark: "#1f2937",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });
    }

    const modal    = document.getElementById('success-modal');
    const modalBox = document.getElementById('success-modal-box');
    const checkIcon = document.getElementById('check-icon');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    setTimeout(() => {
        modalBox.classList.remove('scale-90', 'opacity-0');
        modalBox.classList.add('scale-100', 'opacity-100');
    }, 50);

    setTimeout(() => {
        checkIcon.classList.remove('opacity-0', 'scale-50');
        checkIcon.classList.add('opacity-100', 'scale-100');
    }, 300);
}

// Langsung polling saat halaman dibuka (backup webhook)
startPolling();
</script>
@endpush
