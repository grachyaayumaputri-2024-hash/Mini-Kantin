<div class="bg-white rounded-2xl border border-orange-100 overflow-hidden hover:shadow-md transition group">
    <div class="flex gap-3 p-4">

        {{-- Image --}}
        <div class="w-20 h-20 rounded-xl bg-orange-50 overflow-hidden flex-shrink-0 flex items-center justify-center">
            @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <span class="text-3xl">🍴</span>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <h3 class="font-semibold text-gray-800 text-sm">{{ $menu->name }}</h3>
            @if($menu->description)
                <p class="text-xs text-gray-400 mt-0.5 line-clamp-2">{{ $menu->description }}</p>
            @endif
            <p class="text-brand-500 font-bold text-sm mt-2">
                Rp {{ number_format($menu->price, 0, ',', '.') }}
            </p>
        </div>

        {{-- Add button --}}
        <div class="flex flex-col items-center justify-center gap-1 flex-shrink-0">
            <div class="relative">
                <button onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                        class="w-9 h-9 bg-brand-500 hover:bg-brand-600 text-white rounded-xl flex items-center justify-center text-xl font-bold transition active:scale-95">
                    +
                </button>
                <span id="qty-badge-{{ $menu->id }}"
                      class="hidden absolute -top-2 -right-2 bg-gray-800 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                    0
                </span>
            </div>
            <button onclick="changeQty({{ $menu->id }}, -1)"
                    class="w-9 h-9 bg-orange-100 hover:bg-orange-200 text-brand-600 rounded-xl flex items-center justify-center text-xl font-bold transition active:scale-95">
                −
            </button>
        </div>

    </div>
</div>