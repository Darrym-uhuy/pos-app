@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('products.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- Product Card -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <!-- Product Image -->
                    <div class="bg-blue-600 h-64 flex items-center justify-center">
                    </div>

                    <!-- Product Info -->
                    <div class="p-8">
                        <h1 class="text-4xl font-bold text-white mb-4">{{ $product->name }}</h1>

                        <!-- Kategori -->
                        <div class="mb-6">
                            <span class="inline-block px-4 py-2 text-sm font-semibold text-blue-300 bg-blue-900 rounded-full">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </div>

                        <!-- SKU dan Deskripsi -->
                        <div class="mb-6 pb-6 border-b border-gray-700">
                            <p class="text-gray-300 mb-4">
                                <span class="font-semibold text-white">SKU:</span> 
                                <code class="bg-gray-900 px-3 py-1 rounded text-gray-400 font-mono">{{ $product->sku }}</code>
                            </p>
                            <p class="text-gray-300 leading-relaxed">
                                {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                            </p>
                        </div>

                        <!-- Harga -->
                        <div class="mb-8">
                            <p class="text-gray-400 text-sm mb-2">Harga Jual</p>
                            <p class="text-5xl font-bold text-green-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Stok Indicator -->
                        <div class="bg-gray-700 rounded-lg p-6">
                            <div class="flex justify-between items-center mb-3">
                                <p class="text-lg font-bold text-white">Status Stok</p>
                                <p class="text-3xl font-bold 
                                    @if($product->stock >= 20) text-green-400
                                    @elseif($product->stock >= 10) text-yellow-400
                                    @else text-red-400
                                    @endif
                                ">
                                    {{ $product->stock }} unit
                                </p>
                            </div>
                            <div class="w-full bg-gray-600 rounded-full h-3 mb-4">
                                <div class="h-3 rounded-full 
                                    @if($product->stock >= 20) bg-green-500
                                    @elseif($product->stock >= 10) bg-yellow-500
                                    @else bg-red-500
                                    @endif
                                " style="width: {{ min(($product->stock / 50) * 100, 100) }}%"></div>
                            </div>
                            <div>
                                @if($product->stock >= 20)
                                    <span class="inline-block px-4 py-2 text-sm font-bold text-green-300 bg-green-900 rounded-lg">
                                        Stok Aman - Siap Dijual
                                    </span>
                                @elseif($product->stock >= 10)
                                    <span class="inline-block px-4 py-2 text-sm font-bold text-yellow-300 bg-yellow-900 rounded-lg">
                                        Stok Terbatas - Segera Pesan
                                    </span>
                                @else
                                    <span class="inline-block px-4 py-2 text-sm font-bold text-red-300 bg-red-900 rounded-lg">
                                        Stok Kritis - Harus Pesan
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div>
                <!-- Quick Info Card -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-white mb-4">Informasi</h3>
                    
                    <div class="space-y-4">
                        <div class="pb-4 border-b border-gray-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Kategori</p>
                            <p class="text-gray-300 font-semibold mt-1">{{ $product->category->name ?? '-' }}</p>
                        </div>

                        <div class="pb-4 border-b border-gray-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Harga Jual</p>
                            <p class="text-green-400 font-bold text-xl mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

                        <div class="pb-4 border-b border-gray-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Stok Saat Ini</p>
                            <p class="text-gray-300 font-bold text-2xl mt-1">{{ $product->stock }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Dibuat Pada</p>
                            <p class="text-gray-300 font-semibold mt-1">{{ $product->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Status</h3>
                    
                    @if($product->stock > 0)
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <span class="text-gray-300 font-semibold">Tersedia</span>
                        </div>
                    @else
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                            <span class="text-gray-300 font-semibold">Tidak Tersedia</span>
                        </div>
                    @endif

                    @if($product->stock < 10)
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                            <span class="text-gray-300 font-semibold">Butuh Restock</span>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="mt-6 pt-6 border-t border-gray-700 space-y-2">
                        <a href="{{ route('products.edit', $product) }}" class="block w-full text-center bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                            Edit Produk
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="block" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                                Hapus Produk
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
