@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('categories.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <!-- Form Card -->
        <div class="bg-gray-800 rounded-lg p-8">
            <h1 class="text-3xl font-bold text-white mb-2">Edit Kategori</h1>
            <p class="text-gray-400 mb-8">Perbarui: <strong>{{ $category->name }}</strong></p>

            <!-- Error Alert -->
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-900 border border-red-700 rounded-lg">
                    <p class="text-red-100 font-semibold mb-2">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-red-200 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Kategori -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Nama Kategori <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Nama kategori">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Slug kategori">
                    @error('slug')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Penjelasan singkat tentang kategori ini">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Gambar Kategori</label>
                    
                    @if($category->image)
                        <div class="mb-4 p-4 bg-gray-700 rounded-lg">
                            <p class="text-sm text-gray-400 mb-2">Gambar saat ini:</p>
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-32 w-32 object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-gray-600 rounded-lg p-6 hover:border-blue-500 transition">
                        <label class="flex flex-col items-center justify-center cursor-pointer">
                            <svg class="w-10 h-10 text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <p class="text-gray-400 font-medium">Klik untuk ganti gambar</p>
                            <p class="text-gray-500 text-sm">atau drag dan drop (opsional)</p>
                            <input type="file" name="image" class="hidden" accept="image/*">
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Urutan -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Angka lebih kecil tampil di depan">
                    @error('sort_order')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="bg-gray-700 p-4 rounded-lg">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="w-5 h-5 text-blue-500 rounded">
                        <span class="ml-3 font-medium text-white">Kategori Aktif</span>
                    </label>
                    <p class="text-sm text-gray-400 ml-8">Kategori yang aktif akan ditampilkan di sistem</p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4 border-t border-gray-600">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition">
                        Perbarui Kategori
                    </button>
                    <a href="{{ route('categories.index') }}" class="flex-1 text-center bg-gray-600 hover:bg-gray-500 text-white font-bold py-3 px-4 rounded transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
