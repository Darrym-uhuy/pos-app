@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('products.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <!-- Form Card -->
        <div class="bg-gray-800 rounded-lg p-8">
            <h1 class="text-3xl font-bold text-white mb-2">Edit Produk</h1>
            <p class="text-gray-400 mb-8">Perbarui informasi produk</p>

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

            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Kategori <span class="text-red-400">*</span></label>
                    <select name="category_id" required
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Produk -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Nama Produk <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                        placeholder="Contoh: Laptop Dell XPS 13">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">SKU <span class="text-red-400">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('sku') border-red-500 @enderror"
                        placeholder="Contoh: DELL-XPS-001">
                    @error('sku')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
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
                        placeholder="Deskripsi lengkap produk...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga dan Biaya -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Harga Jual <span class="text-red-400">*</span></label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required step="0.01" min="0"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('price') border-red-500 @enderror"
                            placeholder="0.00">
                        @error('price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Harga Beli</label>
                        <input type="number" name="cost" value="{{ old('cost', $product->cost) }}" step="0.01" min="0"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('cost') border-red-500 @enderror"
                            placeholder="0.00">
                        @error('cost')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Stok -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Stok <span class="text-red-400">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('stock') border-red-500 @enderror"
                            placeholder="0">
                        @error('stock')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Minimum Stok</label>
                        <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" min="0"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="10">
                        @error('reorder_level')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Gambar -->
                <div>
                    <label class="block text-sm font-bold text-white mb-2">Gambar Produk</label>
                    @if($product->image)
                        <div class="mb-4">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded-lg">
                            <p class="text-sm text-gray-400 mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <div class="border-2 border-dashed border-gray-600 rounded-lg p-6 hover:border-blue-500 transition">
                        <label class="flex flex-col items-center justify-center cursor-pointer">
                            <svg class="w-10 h-10 text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <p class="text-gray-400 font-medium">Klik untuk upload gambar baru</p>
                            <p class="text-gray-500 text-sm">atau drag dan drop</p>
                            <input type="file" name="image" class="hidden" accept="image/*">
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="bg-gray-700 p-4 rounded-lg">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-5 h-5 text-blue-500 rounded">
                        <span class="ml-3 font-medium text-white">Produk Aktif</span>
                    </label>
                    <p class="text-sm text-gray-400 ml-8">Produk yang aktif akan ditampilkan di sistem penjualan</p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4 border-t border-gray-700">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                        ✓ Simpan Perubahan
                    </button>
                    <a href="{{ route('products.index') }}" class="flex-1 text-center bg-gray-600 hover:bg-gray-500 text-white font-bold py-3 px-4 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
