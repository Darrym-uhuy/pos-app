@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-4xl font-bold text-white">Daftar Kategori</h1>
                    <p class="text-gray-400 mt-2">Kelola dan lihat semua kategori produk</p>
                </div>
                <a href="{{ route('categories.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-200">
                    Buat Kategori
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-700 text-green-100 rounded-lg flex items-center">
                <span class="text-2xl mr-3">✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats Card -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-gray-400 text-sm font-semibold">Total Kategori</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $categories->total() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-gray-400 text-sm font-semibold">Kategori Aktif</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $categories->where('is_active', true)->count() }}</p>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($categories as $category)
            <div class="bg-gray-800 rounded-lg hover:bg-gray-700 transition duration-300 overflow-hidden">
                <!-- Category Header -->
                <div class="bg-blue-600 h-24 flex items-center justify-center relative">
                    @if($category->is_active)
                        <span class="absolute top-2 right-2 inline-block px-2 py-1 text-xs font-bold text-green-300 bg-green-900 rounded">Aktif</span>
                    @else
                        <span class="absolute top-2 right-2 inline-block px-2 py-1 text-xs font-bold text-gray-300 bg-gray-700 rounded">Nonaktif</span>
                    @endif
                </div>

                <!-- Category Body -->
                <div class="p-6">
                    <!-- Nama Kategori -->
                    <h3 class="text-xl font-bold text-white mb-2 truncate">{{ $category->name }}</h3>

                    <!-- Slug -->
                    <div class="mb-3 pb-3 border-b border-gray-700">
                        <p class="text-sm text-gray-400">
                            <span class="font-semibold">Slug:</span> 
                            <code class="bg-gray-900 px-2 py-1 rounded text-gray-300 text-xs">{{ $category->slug }}</code>
                        </p>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <p class="text-sm text-gray-300 line-clamp-2">
                            {{ $category->description ?? 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    <!-- Urutan -->
                    <div class="mb-4 p-3 bg-gray-900 rounded">
                        <p class="text-xs text-gray-400 mb-1">Urutan</p>
                        <p class="text-2xl font-bold text-blue-400">{{ $category->sort_order }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <a href="{{ route('categories.show', $category) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition duration-200 text-sm">
                            Lihat
                        </a>
                        <a href="{{ route('categories.edit', $category) }}" class="flex-1 text-center bg-gray-600 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded transition duration-200 text-sm">
                            Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 px-4 rounded transition duration-200 text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-12 text-center">
                    <p class="text-2xl text-gray-400">Tidak ada kategori</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
