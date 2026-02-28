@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('categories.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- Category Card -->
                <div class="bg-gray-800 rounded-lg overflow-hidden">
                    <!-- Category Header -->
                    <div class="bg-blue-600 h-32 flex items-center justify-center">
                    </div>

                    <!-- Category Info -->
                    <div class="p-8">
                        <h1 class="text-4xl font-bold text-white mb-4">{{ $category->name }}</h1>

                        <!-- Status Badge -->
                        <div class="mb-6">
                            @if($category->is_active)
                                <span class="inline-block px-4 py-2 text-sm font-bold text-green-300 bg-green-900 rounded">Aktif</span>
                            @else
                                <span class="inline-block px-4 py-2 text-sm font-bold text-gray-300 bg-gray-700 rounded">Nonaktif</span>
                            @endif
                        </div>

                        <!-- Image -->
                        @if($category->image)
                            <div class="mb-6 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-64 object-cover">
                            </div>
                        @endif

                        <!-- Slug dan Meta Info -->
                        <div class="mb-6 pb-6 border-b border-gray-700">
                            <p class="text-gray-300 mb-2">
                                <span class="font-semibold text-white">Slug:</span> 
                                <code class="bg-gray-900 px-3 py-1 rounded text-gray-400 font-mono">{{ $category->slug }}</code>
                            </p>
                            <p class="text-gray-400 text-sm">
                                <span class="font-semibold text-white">Urutan:</span> {{ $category->sort_order }}
                            </p>
                            <p class="text-gray-400 text-sm">
                                <span class="font-semibold text-white">Dibuat:</span> {{ $category->created_at->format('d M Y H:i') }}
                            </p>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <h3 class="text-lg font-bold text-white mb-3">Deskripsi</h3>
                            <div class="text-gray-300 leading-relaxed bg-gray-700 p-4 rounded-lg">
                                {!! nl2br(e($category->description)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Info Card -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-white mb-4">Informasi</h3>
                    
                    <div class="space-y-4">
                        <div class="pb-4 border-b border-gray-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Status</p>
                            <div class="mt-2">
                                @if($category->is_active)
                                    <span class="inline-block px-3 py-1 text-sm font-bold text-green-300 bg-green-900 rounded">Aktif</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-sm font-bold text-gray-400 bg-gray-700 rounded">Nonaktif</span>
                                @endif
                            </div>
                        </div>

                        <div class="pb-4 border-b border-gray-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Urutan</p>
                            <p class="text-2xl font-bold text-blue-400 mt-1">{{ $category->sort_order }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Dibuat Pada</p>
                            <p class="text-gray-300 font-semibold mt-1">{{ $category->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Card -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Aksi</h3>
                    
                    <div class="space-y-3">
                        <a href="{{ route('categories.edit', $category) }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
