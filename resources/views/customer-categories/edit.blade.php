@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('customer-categories.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <!-- Form Card -->
        <div class="bg-gray-800 rounded-lg p-8">
            <h1 class="text-3xl font-bold text-white mb-2">Edit Kategori Pelanggan</h1>
            <p class="text-gray-400 mb-8">Perbarui informasi kategori pelanggan</p>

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

            <form action="{{ route('customer-categories.update', $customerCategory) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Kategori -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Nama Kategori <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $customerCategory->name) }}" required 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Contoh: Pelanggan VIP, Pelanggan Reguler, dll">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $customerCategory->slug) }}" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Otomatis jika kosong">
                    @error('slug')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan deskripsi kategori">{{ old('description', $customerCategory->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Urutan -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Urutan Tampilan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $customerCategory->sort_order) }}" min="0"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="0">
                    @error('sort_order')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customerCategory->is_active) ? 'checked' : '' }}
                            class="w-5 h-5 rounded bg-gray-700 border border-gray-600 text-blue-500 focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <span class="ml-3 text-white font-semibold">Aktifkan kategori ini</span>
                    </label>
                    @error('is_active')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-700">
                    <button type="submit" class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition duration-200">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('customer-categories.index') }}" class="flex-1 py-3 bg-gray-600 hover:bg-gray-500 text-white font-bold rounded-lg transition duration-200 text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
