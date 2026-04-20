<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Nasya - Sistem Manajemen')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen text-gray-900">

    {{-- Top Navigation Bar --}}
    <header class="bg-indigo-900 text-white shadow-md border-b border-indigo-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            
            {{-- Logo / Brand --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                    </svg>
                </div>
                <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide">Toko Nasya<span class="text-indigo-400">.</span></a>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex items-center gap-4 sm:gap-6">
                
                {{-- Menu Utama (Hanya muncul jika sudah login) --}}
                @auth
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-100 hover:text-white transition-colors">
                        Inventaris
                    </a>
                @endauth

                @auth
                    {{-- Area Profil & Logout --}}
                    <div class="flex items-center gap-4 pl-4 sm:pl-6 border-l border-indigo-700">
                        <div class="hidden sm:flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-indigo-700 flex items-center justify-center text-xs font-bold uppercase ring-2 ring-indigo-500/30">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium text-indigo-100">{{ Auth::user()->name }}</span>
                        </div>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-red-300 hover:text-white bg-red-900/30 hover:bg-red-600 px-3 py-1.5 rounded-md transition-colors shadow-sm">
                                LOGOUT
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    {{-- Area Login & Register (Jika belum login) --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-indigo-100 hover:text-white transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-indigo-500 hover:bg-indigo-400 text-white px-4 py-1.5 rounded-md text-sm font-bold shadow-sm transition-colors">
                            Daftar Admin
                        </a>
                    </div>
                @endguest
            </nav>
        </div>
    </header>

    {{-- Main Content Area --}}
    <main class="flex-grow py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            
            {{-- Global Alert Fallback (Berjaga-jaga jika halaman child tidak punya alert sendiri) --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 flex items-start gap-3 rounded-r-lg shadow-sm">
                    <svg class="w-5 h-5 mt-0.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-bold text-sm">Berhasil</h4>
                        <p class="text-xs mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- Tempat di mana form.blade.php dan index.blade.php akan dimasukkan --}}
            @yield('content')
            
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-sm text-gray-500 font-medium">
                &copy; {{ date('Y') }} Sistem Manajemen Toko Nasya. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>