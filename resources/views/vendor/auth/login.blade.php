<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Vendor - KantinKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], serif: ['Instrument Serif', 'serif'] } } } }</script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-amber-50 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-sm">

    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl shadow-lg">
            🍽️
        </div>
        <h1 class="font-serif text-3xl text-gray-800">KantinKu</h1>
        <p class="text-gray-500 text-sm mt-1">Portal Vendor</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border border-orange-100 p-8">

        <h2 class="font-bold text-xl text-gray-800 mb-6">Masuk ke Akun Vendor</h2>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-5">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Form action menggunakan route POST /vendor/login --}}
        <form method="POST" action="{{ url('/vendor/login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="vendor@email.com"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="rounded accent-orange-500">
                <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
            </div>

            <button type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-semibold transition active:scale-95 mt-2">
                Masuk →
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-gray-400 mt-6">
        <a href="{{ route('customer.home') }}" class="hover:text-orange-500 transition">← Kembali ke halaman utama</a>
    </p>
</div>

</body>
</html>