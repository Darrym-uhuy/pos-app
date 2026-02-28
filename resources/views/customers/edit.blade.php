@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('customers.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali ke Daftar Pelanggan
        </a>

        <!-- Form Card -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            <div class="bg-blue-600 px-8 py-6">
                <h1 class="text-3xl font-bold text-white">Edit Pelanggan</h1>
                <p class="text-white/80 mt-1">{{ $customer->name }}</p>
            </div>

            <div class="p-8">
                <form action="{{ route('customers.update', $customer) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Customer Category -->
                    <div>
                        <label for="customer_category_id" class="block text-sm font-bold text-gray-300 mb-2">Kategori Pelanggan</label>
                        <select id="customer_category_id" name="customer_category_id"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('customer_category_id') border-red-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('customer_category_id', $customer->customer_category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_category_id')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-300 mb-2">Nama Pelanggan *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}" required
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-300 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-bold text-gray-300 mb-2">Telepon *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Customer Type -->
                    <div>
                        <label for="customer_type" class="block text-sm font-bold text-gray-300 mb-2">Tipe Pelanggan *</label>
                        <select id="customer_type" name="customer_type" required
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('customer_type') border-red-500 @enderror">
                            <option value="retail" @selected(old('customer_type', $customer->customer_type) === 'retail')>Retail</option>
                            <option value="wholesale" @selected(old('customer_type', $customer->customer_type) === 'wholesale')>Wholesale</option>
                        </select>
                        @error('customer_type')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-bold text-gray-300 mb-2">Alamat</label>
                        <textarea id="address" name="address" rows="3"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('address') border-red-500 @enderror">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city" class="block text-sm font-bold text-gray-300 mb-2">Kota</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $customer->city) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('city') border-red-500 @enderror">
                        @error('city')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Province -->
                    <div>
                        <label for="province" class="block text-sm font-bold text-gray-300 mb-2">Provinsi</label>
                        <input type="text" id="province" name="province" value="{{ old('province', $customer->province) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('province') border-red-500 @enderror">
                        @error('province')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Postal Code -->
                    <div>
                        <label for="postal_code" class="block text-sm font-bold text-gray-300 mb-2">Kode Pos</label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('postal_code') border-red-500 @enderror">
                        @error('postal_code')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Credit Limit -->
                    <div>
                        <label for="credit_limit" class="block text-sm font-bold text-gray-300 mb-2">Limit Kredit</label>
                        <input type="number" id="credit_limit" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}" step="0.01" min="0"
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded-lg focus:outline-none focus:border-blue-500 @error('credit_limit') border-red-500 @enderror">
                        @error('credit_limit')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $customer->is_active))
                                class="w-5 h-5 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-blue-500 cursor-pointer">
                            <span class="text-sm font-bold text-gray-300">Pelanggan Aktif</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-gray-700">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Perbarui Pelanggan
                        </button>
                        <a href="{{ route('customers.index') }}" class="flex-1 text-center bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
