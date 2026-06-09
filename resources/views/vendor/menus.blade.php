@extends('layouts.vendor')

@section('title', 'Master Menu')
@section('page-title', 'Master Menu')

@section('content')

<div class="flex gap-6 items-start">

    {{-- ═══ LEFT: Menu List ═══ --}}
    <div class="flex-1 min-w-0">

        {{-- Categories --}}
        @if($categories->isNotEmpty())
            @foreach($categories as $category)
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <h2 class="font-bold text-gray-700">{{ $category->name }}</h2>
                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                        {{ $category->menus->count() }} menu
                    </span>
                    <div class="flex-1 h-px bg-gray-100"></div>
                </div>

                <div class="space-y-3">
                    @foreach($category->menus as $menu)
                        @include('vendor._menu_row', ['menu' => $menu])
                    @endforeach
                </div>
            </div>
            @endforeach
        @endif

        {{-- Uncategorized --}}
        @php
            $uncategorized = $menus->whereNull('menu_category_id');
        @endphp
        @if($uncategorized->isNotEmpty())
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <h2 class="font-bold text-gray-700">Tanpa Kategori</h2>
                <div class="flex-1 h-px bg-gray-100"></div>
            </div>
            <div class="space-y-3">
                @foreach($uncategorized as $menu)
                    @include('vendor._menu_row', ['menu' => $menu])
                @endforeach
            </div>
        </div>
        @endif

        @if($menus->isEmpty())
        <div class="text-center py-20 text-gray-300 bg-white rounded-2xl border border-gray-100">
            <div class="text-5xl mb-3">🍴</div>
            <p class="font-medium text-gray-400">Belum ada menu. Tambahkan menu di sebelah kanan!</p>
        </div>
        @endif

    </div>

    {{-- ═══ RIGHT: Forms ═══ --}}
    <div class="w-80 flex-shrink-0 space-y-5 sticky top-20">

        {{-- Add Category --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-bold text-gray-700 mb-4">➕ Tambah Kategori</h3>
            <form method="POST" action="{{ route('vendor.categories.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori..."
                       class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <button type="submit"
                        class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                    Tambah
                </button>
            </form>
        </div>

        {{-- Add Menu --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-bold text-gray-700 mb-4">🍜 Tambah Menu Baru</h3>

            <form method="POST" action="{{ route('vendor.menus.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Menu *</label>
                    <input type="text" name="name" required placeholder="Nasi Goreng..."
                           value="{{ old('name') }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                    <select name="menu_category_id"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white">
                        <option value="">-- Tanpa Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('menu_category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi singkat..."
                              class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Harga (Rp) *</label>
                    <input type="number" name="price" required min="0" placeholder="15000"
                           value="{{ old('price') }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Foto Menu</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_available" id="is_available" value="1" checked class="accent-orange-500">
                    <label for="is_available" class="text-sm text-gray-600">Tersedia</label>
                </div>

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl font-semibold text-sm transition mt-2">
                    Simpan Menu
                </button>
            </form>
        </div>

    </div>

</div>

{{-- Edit Menu Modal --}}
<div id="edit-modal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
        <div class="p-5 border-b flex items-center justify-between">
            <h2 class="font-bold text-gray-800">Edit Menu</h2>
            <button onclick="closeEdit()" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="p-5 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Menu *</label>
                <input type="text" name="name" id="edit-name" required
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                <select name="menu_category_id" id="edit-category"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Harga (Rp) *</label>
                <input type="number" name="price" id="edit-price" required min="0"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Ganti Foto (opsional)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-600">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_available" id="edit-available" value="1" class="accent-orange-500">
                <label for="edit-available" class="text-sm text-gray-600">Tersedia</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeEdit()"
                        class="flex-1 border border-gray-200 text-gray-600 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Batal</button>
                <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl text-sm font-semibold transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openEdit(id, name, price, categoryId, isAvailable) {
    document.getElementById('edit-form').action = `/vendor/menus/${id}`;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-price').value = price;
    document.getElementById('edit-category').value = categoryId || '';
    document.getElementById('edit-available').checked = isAvailable;
    document.getElementById('edit-modal').classList.remove('hidden');
    document.getElementById('edit-modal').classList.add('flex');
}

function closeEdit() {
    document.getElementById('edit-modal').classList.add('hidden');
    document.getElementById('edit-modal').classList.remove('flex');
}
</script>
@endpush