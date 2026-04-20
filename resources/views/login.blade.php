<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Nasya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex bg-white text-gray-900">

    {{-- Left Side: Branding Banner (Hanya muncul di layar laptop/desktop) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-indigo-900 relative overflow-hidden flex-col justify-between p-12 text-white">
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-sm font-semibold tracking-wide">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                SISTEM MANAJEMEN
            </div>
        </div>

        <div class="relative z-10">
            <h1 class="text-5xl font-bold leading-tight mb-4">
                Kelola <br>
                Toko Nasya <br>
                Lebih Efisien.
            </h1>
            <p class="text-indigo-200 text-lg max-w-md">
                Platform pencatatan produk dan varian dengan antarmuka yang cepat, aman, dan responsif.
            </p>
        </div>
    </div>

    {{-- Right Side: Login Form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 bg-gray-50/50">
        <div class="w-full max-w-md">

            {{-- Header Form --}}
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h2>
                <p class="text-gray-500">Silakan masukkan akun administrator Anda.</p>
            </div>

            {{-- Alert Error bergaya brutalist/tegas --}}
            @if(session('msg'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-600 text-red-800 flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <div>
                    <h4 class="font-bold text-sm">Autentikasi Gagal</h4>
                    <p class="text-xs mt-1">{{ session('msg') }}</p>
                </div>
            </div>
            @endif

            <form method="POST" action="/login" class="space-y-6">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Alamat Email</label>
                    <input type="email" name="em" required placeholder="admin@tokonasya.com"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent transition-all shadow-sm">
                </div>

                {{-- Input Password --}}
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-semibold text-gray-900">Kata Sandi</label>
                        <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">Lupa sandi?</a>
                    </div>
                    <input type="password" name="pwd" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent transition-all shadow-sm">
                </div>

                {{-- Tombol Login --}}
                <button type="submit"
                    class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    MASUK KE SISTEM
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            {{-- Link Register --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-600">
                    Belum didaftarkan? 
                    <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">Buat akun baru</a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>