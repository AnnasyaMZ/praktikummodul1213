@extends('layouts.app')

@section('title', $title . ' Produk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap');
    .font-space { font-family: 'Space Grotesk', sans-serif; }
</style>

<div class="max-w-2xl mx-auto mt-10 mb-10 font-space">
    
    {{-- Container Form --}}
    <div class="bg-white p-8 sm:p-12 rounded-2xl shadow-sm border border-gray-200">
        
        {{-- Header Form --}}
        <div class="mb-8 border-b border-gray-100 pb-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-1">
                    {{ $title }} Produk
                </h2>
                <p class="text-sm text-gray-500">Lengkapi informasi di bawah ini untuk menyimpan data ke sistem.</p>
            </div>
        </div>

        <form method="POST" action="{{ $route }}" class="space-y-6">
            @csrf
            @if($method === 'PUT')
                @method('PUT')
            @endif

            {{-- Input Nama Produk --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name"
                    value="{{ old('name', $product->name ?? '') }}"
                    class="w-full px-4 py-3 bg-gray-50 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm"
                    placeholder="Contoh: LAPTOP">

                @error('name')
                    <p class="text-red-600 text-xs mt-1.5 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Input Harga --}}
            <div>
                <label for="price" class="block text-sm font-semibold text-gray-900 mb-2">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-semibold">Rp</span>
                    </div>
                    <input type="number" name="price" id="price"
                        value="{{ old('price', $product->price ?? '') }}"
                        class="w-full pl-12 pr-4 py-3 bg-gray-50 border @error('price') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm"
                        placeholder="0">
                </div>

                @error('price')
                    <p class="text-red-600 text-xs mt-1.5 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 mt-8">
                <a href="{{ route('products.index') }}"
                    class="py-3 px-6 rounded-lg text-sm font-bold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    BATAL
                </a>
                <button type="submit"
                    class="flex items-center py-3 px-6 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    SIMPAN DATA
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection