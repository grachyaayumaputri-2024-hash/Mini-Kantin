@extends('layouts.vendor')

@section('title', 'Scan QR Pelanggan')
@section('page-title', 'Scan QR Pelanggan')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- ══ Scanner Area ══ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
        <div class="p-5 border-b border-gray-50 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">Scanner QR Code</h2>
                <p class="text-sm text-gray-400 mt-0.5">Arahkan kamera ke QR Code milik customer</p>
            </div>
            <div id="scan-status-badge"
                 class="text-xs font-bold px-3 py-1.5 rounded-full bg-gray-100 text-gray-400">
                Siap Scan
            </div>
        </div>

        {{-- Camera viewport --}}
        <div class="relative bg-gray-900" style="min-height: 320px;">
            <div id="reader" class="w-full"></div>

            {{-- Scan overlay frame --}}
            <div id="scan-overlay" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="relative w-56 h-56">
                    {{-- Corner brackets --}}
                    <div class="absolute top-0 left-0 w-10 h-10 border-t-4 border-l-4 border-orange-400 rounded-tl-lg"></div>
                    <div class="absolute top-0 right-0 w-10 h-10 border-t-4 border-r-4 border-orange-400 rounded-tr-lg"></div>
                    <div class="absolute bottom-0 left-0 w-10 h-10 border-b-4 border-l-4 border-orange-400 rounded-bl-lg"></div>
                    <div class="absolute bottom-0 right-0 w-10 h-10 border-b-4 border-r-4 border-orange-400 rounded-br-lg"></div>

                    {{-- Scanning line animation --}}
                    <div id="scan-line" class="absolute left-2 right-2 h-0.5 bg-orange-400 opacity-80 shadow-lg"
                         style="top: 50%; animation: scanMove 2s ease-in-out infinite;"></div>
                </div>
            </div>

            {{-- Success overlay --}}
            <div id="success-overlay"
                 class="absolute inset-0 bg-green-900/80 hidden flex items-center justify-center">
                <div class="text-center text-white">
                    <div class="text-5xl mb-2">✅</div>
                    <p class="font-bold text-lg">QR Terbaca!</p>
                </div>
            </div>
        </div>

        {{-- Controls --}}
        <div class="p-4 flex gap-3 border-t border-gray-50">
            <button id="btn-start" onclick="startScanner()"
                    class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2">
                📷 Mulai Scan
            </button>
            <button id="btn-stop" onclick="stopScanner()" disabled
                    class="flex-1 bg-gray-100 text-gray-400 py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 cursor-not-allowed">
                ⏹ Stop
            </button>
            <button onclick="resetScanner()"
                    class="px-4 py-2.5 rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 text-sm font-semibold transition">
                🔄 Reset
            </button>
        </div>
    </div>

    {{-- ══ Result Area ══ --}}
    <div id="result-area" class="hidden">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-50 bg-green-50 flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center text-white text-xl">✓</div>
                <div>
                    <p class="font-bold text-gray-800">Pesanan Ditemukan</p>
                    <p class="text-sm text-gray-500" id="result-order-number">-</p>
                </div>
                <span id="result-status-badge"
                      class="ml-auto text-xs font-bold px-3 py-1.5 rounded-full bg-green-500 text-white uppercase">
                    LUNAS
                </span>
            </div>

            {{-- Customer info --}}
            <div class="px-5 py-4 border-b border-gray-50 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Nama Customer</p>
                    <p class="font-semibold text-gray-700" id="result-customer-name">-</p>
                    <p class="text-xs font-mono text-gray-400" id="result-guest-code">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Waktu Bayar</p>
                    <p class="font-semibold text-gray-700 text-sm" id="result-paid-at">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Metode Bayar</p>
                    <p class="font-semibold text-gray-700" id="result-payment-method">-</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Total</p>
                    <p class="font-bold text-orange-500" id="result-total">-</p>
                </div>
            </div>

            {{-- Menu items --}}
            <div class="px-5 py-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Menu yang Dipesan</p>
                <div id="result-items" class="space-y-2"></div>
            </div>

            <div class="px-5 pb-5">
                <button onclick="resetScanner()"
                        class="w-full border border-orange-200 text-orange-500 hover:bg-orange-50 py-2.5 rounded-xl text-sm font-semibold transition">
                    🔄 Scan QR Berikutnya
                </button>
            </div>
        </div>
    </div>

    {{-- ══ Error Area ══ --}}
    <div id="error-area" class="hidden">
        <div class="bg-red-50 border border-red-200 rounded-2xl p-5 text-center">
            <div class="text-3xl mb-2">❌</div>
            <p class="font-bold text-red-700" id="error-title">Pesanan Tidak Ditemukan</p>
            <p class="text-sm text-red-500 mt-1" id="error-msg">-</p>
            <button onclick="resetScanner()"
                    class="mt-4 bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl text-sm font-semibold transition">
                Coba Lagi
            </button>
        </div>
    </div>

</div>

{{-- Hidden beep audio --}}
<audio id="beep-sound" preload="auto">
    {{-- Base64 short beep (doesn't need external file) --}}
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbr4xSMC9XiLrTua2OWzElR3q31tS6n2MxH0B2tO7WxKp0QSBDdbLt3c6wgU4vLVSKuNjVwJ9mNB8/ZqjW4N7Qu4FPKSlLerrb4d7Ux4tYLiZDZ6DQ3+Del4ZXKh5AaZ/O3OHTroVUJBo4YJnK2uHbpINRIA==">
</audio>

<style>
@keyframes scanMove {
    0%, 100% { top: 10%; }
    50% { top: 85%; }
}
#reader video { width: 100% !important; border-radius: 0 !important; }
#reader { border: none !important; }
#reader__scan_region { border: none !important; }
#reader__dashboard { display: none !important; }
</style>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrCode = null;
let isScanning  = false;
let hasScanned  = false;

const lookupUrl = "{{ route('vendor.scan.lookup') }}";
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// ── Start scanner ────────────────────────────────────────────────
function startScanner() {
    hasScanned  = false;
    html5QrCode = new Html5Qrcode("reader");

    const config = {
        fps: 10,
        qrbox: { width: 220, height: 220 },
        aspectRatio: 1.0,
        disableFlip: false,
    };

    html5QrCode.start(
        { facingMode: "environment" },
        config,
        onScanSuccess,
        onScanError
    ).then(() => {
        isScanning = true;
        document.getElementById('btn-start').disabled = true;
        document.getElementById('btn-start').className = 'flex-1 bg-gray-200 text-gray-400 py-2.5 rounded-xl text-sm font-semibold cursor-not-allowed flex items-center justify-center gap-2';
        document.getElementById('btn-stop').disabled = false;
        document.getElementById('btn-stop').className = 'flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2';
        setScanStatus('Scanning...', 'bg-orange-100 text-orange-600');
    }).catch(err => {
        alert('Tidak bisa akses kamera: ' + err);
    });
}

// ── Stop scanner ─────────────────────────────────────────────────
function stopScanner() {
    if (html5QrCode && isScanning) {
        html5QrCode.stop().then(() => {
            isScanning = false;
            setScanStatus('Berhenti', 'bg-gray-100 text-gray-400');
            resetButtons();
        });
    }
}

// ── On scan success ───────────────────────────────────────────────
function onScanSuccess(decodedText) {
    if (hasScanned) return; // Prevent double scan
    hasScanned = true;

    // 1. Bunyi beep
    playBeep();

    // 2. Stop scanner
    stopScanner();

    // 3. Show success overlay briefly
    document.getElementById('success-overlay').classList.remove('hidden');
    document.getElementById('success-overlay').classList.add('flex');

    // 4. Lookup order & show result
    setTimeout(() => {
        document.getElementById('success-overlay').classList.add('hidden');
        document.getElementById('success-overlay').classList.remove('flex');
        lookupOrder(decodedText.trim());
    }, 800);
}

function onScanError(error) {
    // Abaikan error biasa saat scan (kamera sedang mencari QR)
}

// ── Play beep ────────────────────────────────────────────────────
function playBeep() {
    const audio = document.getElementById('beep-sound');
    audio.currentTime = 0;
    audio.play().catch(() => {
        // Fallback: buat beep via Web Audio API jika file gagal
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.type = 'sine';
        osc.frequency.value = 1200;
        gain.gain.setValueAtTime(0.4, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.15);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.15);
    });
}

// ── Lookup order from server ──────────────────────────────────────
async function lookupOrder(orderNumber) {
    setScanStatus('Memuat...', 'bg-blue-100 text-blue-600');

    try {
        const res  = await fetch(lookupUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ order_number: orderNumber })
        });
        const data = await res.json();

        if (data.success) {
            showResult(data.order);
            setScanStatus('Berhasil', 'bg-green-100 text-green-600');
        } else {
            showError(data.message || 'Pesanan tidak ditemukan');
            setScanStatus('Gagal', 'bg-red-100 text-red-500');
        }
    } catch (e) {
        showError('Koneksi bermasalah, coba lagi');
        setScanStatus('Error', 'bg-red-100 text-red-500');
    }
}

// ── Show result ───────────────────────────────────────────────────
function showResult(order) {
    document.getElementById('result-area').classList.remove('hidden');
    document.getElementById('error-area').classList.add('hidden');

    document.getElementById('result-order-number').textContent  = order.order_number;
    document.getElementById('result-customer-name').textContent = order.customer_name;
    document.getElementById('result-guest-code').textContent    = order.guest_code;
    document.getElementById('result-paid-at').textContent       = order.paid_at ?? '-';
    document.getElementById('result-payment-method').textContent = order.payment_method_label;
    document.getElementById('result-total').textContent         = 'Rp ' + order.total_formatted;

    const badge = document.getElementById('result-status-badge');
    if (order.payment_status === 'lunas') {
        badge.textContent  = 'LUNAS';
        badge.className    = 'ml-auto text-xs font-bold px-3 py-1.5 rounded-full bg-green-500 text-white uppercase';
    } else {
        badge.textContent  = 'BELUM BAYAR';
        badge.className    = 'ml-auto text-xs font-bold px-3 py-1.5 rounded-full bg-red-400 text-white uppercase';
    }

    // Render items
    const container = document.getElementById('result-items');
    container.innerHTML = order.items.map(item => `
        <div class="flex items-start gap-3 bg-gray-50 rounded-xl p-3">
            <div class="flex-1">
                <p class="font-semibold text-gray-700 text-sm">${item.menu_name}</p>
                <p class="text-xs text-gray-400 mt-0.5">
                    ${item.quantity} × Rp ${item.price_formatted}
                    ${item.notes ? `<span class="italic"> — ${item.notes}</span>` : ''}
                </p>
            </div>
            <p class="font-bold text-orange-500 text-sm flex-shrink-0">Rp ${item.subtotal_formatted}</p>
        </div>
    `).join('');
}

// ── Show error ────────────────────────────────────────────────────
function showError(message) {
    document.getElementById('result-area').classList.add('hidden');
    document.getElementById('error-area').classList.remove('hidden');
    document.getElementById('error-msg').textContent = message;
}

// ── Reset ─────────────────────────────────────────────────────────
function resetScanner() {
    hasScanned = false;
    document.getElementById('result-area').classList.add('hidden');
    document.getElementById('error-area').classList.add('hidden');
    setScanStatus('Siap Scan', 'bg-gray-100 text-gray-400');
    if (!isScanning) startScanner();
}

function resetButtons() {
    document.getElementById('btn-start').disabled  = false;
    document.getElementById('btn-start').className = 'flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2';
    document.getElementById('btn-stop').disabled   = true;
    document.getElementById('btn-stop').className  = 'flex-1 bg-gray-100 text-gray-400 py-2.5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 cursor-not-allowed';
}

function setScanStatus(text, classes) {
    const badge = document.getElementById('scan-status-badge');
    badge.textContent = text;
    badge.className   = `text-xs font-bold px-3 py-1.5 rounded-full ${classes}`;
}

// Auto-start scanner on page load
document.addEventListener('DOMContentLoaded', () => startScanner());
</script>
@endpush