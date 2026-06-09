<div class="bg-white rounded-xl border border-gray-100 p-4 flex items-center gap-4 hover:border-orange-200 transition">

    {{-- Image --}}
    <div class="w-14 h-14 rounded-lg bg-orange-50 overflow-hidden flex-shrink-0 flex items-center justify-center">
        @if($menu->image)
            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                 class="w-full h-full object-cover">
        @else
            <span class="text-2xl">🍴</span>
        @endif
    </div>

    {{-- Info --}}
    <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2">
            <p class="font-semibold text-gray-800 text-sm">{{ $menu->name }}</p>
            @if(!$menu->is_available)
                <span class="text-xs bg-red-100 text-red-500 px-2 py-0.5 rounded-full">Tidak Tersedia</span>
            @else
                <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-full">Tersedia</span>
            @endif
        </div>
        <p class="text-orange-500 font-bold text-sm mt-0.5">
            Rp {{ number_format($menu->price, 0, ',', '.') }}
        </p>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-2 flex-shrink-0">
        <button
            onclick="openEdit({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, {{ $menu->menu_category_id ?? 'null' }}, {{ $menu->is_available ? 'true' : 'false' }})"
            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-1.5 rounded-lg transition font-medium">
            Edit
        </button>

        <form method="POST" action="{{ route('vendor.menus.destroy', $menu) }}"
              onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="text-xs bg-red-50 hover:bg-red-100 text-red-500 px-3 py-1.5 rounded-lg transition font-medium">
                Hapus
            </button>
        </form>
    </div>

</div>