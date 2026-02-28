@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-4xl font-bold text-white">Daftar Kategori Pelanggan</h1>
                    <p class="text-gray-400 mt-2">Kelola dan lihat semua kategori pelanggan</p>
                </div>
                <a href="{{ route('customer-categories.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-200">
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

        <!-- Categories Table -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="text-left px-6 py-4 font-bold text-white">Nama</th>
                            <th class="text-left px-6 py-4 font-bold text-white">Slug</th>
                            <th class="text-left px-6 py-4 font-bold text-white">Deskripsi</th>
                            <th class="text-left px-6 py-4 font-bold text-white">Status</th>
                            <th class="text-left px-6 py-4 font-bold text-white">Urutan</th>
                            <th class="text-center px-6 py-4 font-bold text-white">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr class="border-t border-gray-700 hover:bg-gray-750 transition">
                            <td class="px-6 py-4 text-white font-semibold">{{ $category->name }}</td>
                            <td class="px-6 py-4">
                                <code class="bg-gray-900 px-2 py-1 rounded text-gray-300 text-sm">{{ $category->slug }}</code>
                            </td>
                            <td class="px-6 py-4 text-gray-300 text-sm max-w-xs truncate">{{ $category->description ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($category->is_active)
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded-full">Aktif</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-gray-300 bg-gray-700 rounded-full">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-white">
                                <span class="inline-block px-3 py-1 bg-blue-900 text-blue-200 rounded text-sm font-semibold">{{ $category->sort_order }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('customer-categories.show', $category) }}" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded transition">
                                        Lihat
                                    </a>
                                    <a href="{{ route('customer-categories.edit', $category) }}" class="px-3 py-2 bg-gray-600 hover:bg-gray-500 text-white text-sm font-semibold rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('customer-categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-2 bg-red-700 hover:bg-red-800 text-white text-sm font-semibold rounded transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <p class="text-lg">Tidak ada kategori pelanggan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
