@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-4xl font-bold text-white">Daftar Produk</h1>
                    <p class="text-gray-400 mt-2">Kelola dan lihat semua produk yang tersedia</p>
                </div>
                <a href="{{ route('products.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-200">
                    + Tambah Produk
                </a>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-gray-400 text-sm font-semibold">Total Produk</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $products->total() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                <p class="text-gray-400 text-sm font-semibold">Stok Tersedia</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $products->sum('stock') ?? 0 }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-red-500">
                <p class="text-gray-400 text-sm font-semibold">Stok Minim</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $products->where('stock', '<', 10)->count() ?? 0 }}</p>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $p)
            <div class="bg-gray-800 rounded-lg hover:bg-gray-700 transition duration-300 overflow-hidden">
                <!-- Product Header -->
                <div class="bg-blue-600 h-32 flex items-center justify-center">
                </div>

                <!-- Product Body -->
                <div class="p-6">
                    <!-- Nama Produk -->
                    <h3 class="text-xl font-bold text-white mb-2 truncate">{{ $p->name }}</h3>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 text-sm font-semibold text-blue-300 bg-blue-900 rounded-full">
                            {{ $p->category->name ?? 'Tanpa Kategori' }}
                        </span>
                    </div>

                    <!-- SKU -->
                    <div class="mb-3 pb-3 border-b border-gray-700">
                        <p class="text-sm text-gray-400">
                            <span class="font-semibold">SKU:</span> 
                            <code class="bg-gray-900 px-2 py-1 rounded text-gray-300">{{ $p->sku }}</code>
                        </p>
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <p class="text-sm text-gray-400 mb-1">Harga</p>
                        <p class="text-2xl font-bold text-green-400">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                    </div>

                    <!-- Stok Status -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <p class="text-sm font-semibold text-gray-300">Stok</p>
                            <p class="text-sm font-bold 
                                @if($p->stock >= 20) text-green-400
                                @elseif($p->stock >= 10) text-yellow-400
                                @else text-red-400
                                @endif
                            ">
                                {{ $p->stock }} unit
                            </p>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full 
                                @if($p->stock >= 20) bg-green-500
                                @elseif($p->stock >= 10) bg-yellow-500
                                @else bg-red-500
                                @endif
                            " style="width: {{ min(($p->stock / 50) * 100, 100) }}%"></div>
                        </div>
                    </div>

                    <!-- Badge Status -->
                    <div class="mb-4">
                        @if($p->stock >= 20)
                            <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded">Stok Aman</span>
                        @elseif($p->stock >= 10)
                            <span class="inline-block px-3 py-1 text-xs font-bold text-yellow-300 bg-yellow-900 rounded">Stok Terbatas</span>
                        @else
                            <span class="inline-block px-3 py-1 text-xs font-bold text-red-300 bg-red-900 rounded">Stok Kritis</span>
                        @endif
                    </div>

                    <!-- Action Button -->
                    <a href="{{ route('products.show', $p->id) }}" class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition-colors duration-200">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-12 text-center">
                    <p class="text-2xl text-gray-400">Tidak ada produk</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
