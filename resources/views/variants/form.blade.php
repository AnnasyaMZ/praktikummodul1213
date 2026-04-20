@extends('layouts.app')

@section('title', 'Tambah Varian Produk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap');
    .font-space { font-family: 'Space Grotesk', sans-serif; }
</style>

<div class="max-w-3xl mx-auto mt-10 mb-10 font-space">
    
    {{-- Container Form --}}
    <div class="bg-white p-8 sm:p-12 rounded-2xl shadow-sm border border-gray-200">
        
        {{-- Header Form --}}
        <div class="mb-8 border-b border-gray-100 pb-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-1">Tambah Varian</h2>
                <p class="text-sm text-gray-500">Lengkapi spesifikasi untuk varian produk baru ini.</p>
            </div>
        </div>

        <form action="{{ route('variants.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Pilih Induk Produk --}}
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Induk Produk <span class="text-red-500">*</span></label>
                <select name="product_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm cursor-pointer" required>
                    <option value="">-- Pilih Induk Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nama Varian --}}
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Varian <span class="text-red-500">*</span></label>
                <input type="text" name="name" placeholder="Contoh: Tipe Pro, Warna Merah" 
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm" required>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi Varian <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3" placeholder="Jelaskan detail varian ini..."
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm resize-none" required></textarea>
            </div>

            {{-- Grid Spesifikasi (Processor, RAM, Storage) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Processor</label>
                    <input type="text" name="processor" placeholder="Contoh: Core i5" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm" required>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Memory (RAM)</label>
                    <input type="text" name="memory" placeholder="Contoh: 8GB" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Storage</label>
                    <input type="text" name="storage" placeholder="Contoh: 512GB SSD" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:bg-white transition-all shadow-sm" required>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 mt-8">
                <a href="{{ route('products.index') }}" 
                   class="py-3 px-6 rounded-lg text-sm font-bold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    BATAL
                </a>
                <button type="submit" 
                    class="flex items-center py-3 px-6 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    SIMPAN VARIAN
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection