@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap');
    .font-space { font-family: 'Space Grotesk', sans-serif; }
</style>

<div class="max-w-6xl mx-auto mt-8 mb-10 bg-white p-8 sm:p-10 rounded-2xl shadow-sm border border-gray-200 font-space">

    {{-- Header & Tombol Aksi --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-6 border-b border-gray-100">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-bold tracking-widest uppercase mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                Manajemen Inventaris
            </div>
            <h2 class="text-3xl font-bold text-gray-900">
                Daftar Produk
            </h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data produk utama beserta variannya di sini.</p>
        </div>
        
        <div class="flex flex-wrap gap-3 mt-5 md:mt-0">
            {{-- Tombol Tambah Varian (Secondary) --}}
            <a href="{{ route('variants.create') }}" 
               class="flex items-center px-5 py-2.5 text-xs font-bold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
               <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
               </svg>
               TAMBAH VARIAN
            </a>
            
            {{-- Tombol Tambah Produk (Primary) --}}
            <a href="{{ route('products.create') }}" 
               class="flex items-center px-5 py-2.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
               <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
               </svg>
               PRODUK BARU
            </a>
        </div>
    </div>

    {{-- Pesan Sukses (Alert Brutalist Style) --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <div>
                <h4 class="font-bold text-sm">Aksi Berhasil</h4>
                <p class="text-xs mt-1">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="overflow-hidden border border-gray-200 rounded-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-5 py-4 text-[11px] font-bold text-gray-500 uppercase tracking-widest">Info Produk</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-gray-500 uppercase tracking-widest">Daftar Varian</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-gray-500 uppercase tracking-widest">Harga Dasar</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-gray-500 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            {{-- Nama Produk --}}
                            <td class="px-5 py-5">
                                <span class="font-bold text-gray-900 text-base">{{ $product->name }}</span>
                                <span class="block text-xs text-gray-400 mt-1">ID Produk: #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            
                            {{-- Data Varian --}}
                            <td class="px-5 py-5">
                                @if($product->variants && $product->variants->count() > 0)
                                    <ul class="space-y-2.5">
                                        @foreach($product->variants as $var)
                                            <li class="bg-white border border-gray-200 p-3 rounded-lg shadow-sm">
                                                <div class="flex items-center gap-2 mb-1.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                                    <span class="font-bold text-gray-800 text-xs">{{ $var->name }}</span>
                                                </div>
                                                <div class="text-[10px] text-gray-500 font-medium tracking-wide flex flex-wrap gap-2">
                                                    <span class="bg-gray-100 px-2 py-0.5 rounded">CPU: {{ $var->processor }}</span>
                                                    <span class="bg-gray-100 px-2 py-0.5 rounded">RAM: {{ $var->memory }}</span>
                                                    <span class="bg-gray-100 px-2 py-0.5 rounded">HDD: {{ $var->storage }}</span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-500">
                                        Belum ada varian
                                    </span>
                                @endif
                            </td>

                            {{-- Harga Dasar --}}
                            <td class="px-5 py-5 font-semibold text-gray-700">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            
                            {{-- Tombol Aksi --}}
                            <td class="px-5 py-5">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('products.edit', $product->id) }}" 
                                       class="p-2 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit Produk">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Peringatan: Menghapus produk ini juga akan menghapus semua varian yang terkait. Lanjutkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Produk">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-sm font-medium">Belum ada data produk.</p>
                                    <p class="text-xs mt-1">Silakan klik "Produk Baru" untuk mulai menambahkan data.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection