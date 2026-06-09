@extends('layouts.app')

@section('title', 'KantinKu - Pesan Makanan Online')

@section('navbar-right')
    <a href="{{ route('vendor.login') }}"
       class="text-sm text-gray-500 hover:text-brand-500 transition font-medium">
        Login Vendor →
    </a>
@endsection

@section('content')

{{-- Hero --}}
<div class="text-center mb-10 pt-4">
    <h1 class="font-serif text-5xl text-gray-800 mb-3">
        Lapar? <span class="text-brand-500 italic">Pesan Sekarang.</span>
    </h1>
    <p class="text-gray-500 text-lg">Pilih warung favoritmu dan nikmati kemudahan pembayaran digital.</p>
</div>

{{-- Vendor List --}}
@if($vendors->isEmpty())
    <div class="text-center py-20 text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        <p class="text-lg font-medium">Belum ada warung yang buka</p>
        <p class="text-sm mt-1">Coba lagi nanti ya 😊</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($vendors as $vendor)
        <a href="{{ route('customer.menu', $vendor) }}"
           class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-orange-100 hover:border-brand-300 transition-all duration-300 hover:-translate-y-1">

            {{-- Vendor Image --}}
            <div class="h-44 bg-gradient-to-br from-orange-100 to-amber-50 relative overflow-hidden">
                @if($vendor->image)
                    <img src="{{ asset('storage/' . $vendor->image) }}"
                         alt="{{ $vendor->stall_name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <span class="text-6xl">🍽️</span>
                    </div>
                @endif

                <div class="absolute top-3 right-3">
                    <span class="bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                        Buka
                    </span>
                </div>
            </div>

            {{-- Vendor Info --}}
            <div class="p-5">
                <h2 class="font-bold text-gray-800 text-lg group-hover:text-brand-600 transition">
                    {{ $vendor->stall_name }}
                </h2>
                <p class="text-gray-500 text-sm mt-1 line-clamp-2">
                    {{ $vendor->description ?? 'Aneka pilihan menu lezat tersedia untukmu!' }}
                </p>
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-xs text-gray-400 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $vendor->name }}
                    </span>
                    <span class="text-brand-500 text-sm font-semibold group-hover:translate-x-1 transition-transform inline-block">
                        Lihat Menu →
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
@endif

@endsection