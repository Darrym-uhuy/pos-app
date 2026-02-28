@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('customer-categories.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali
        </a>

        <!-- Category Details Card -->
        <div class="bg-gray-800 rounded-lg p-8 mb-8">
            <!-- Header -->
            <div class="flex justify-between items-start mb-8 pb-8 border-b border-gray-700">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">{{ $customerCategory->name }}</h1>
                    <p class="text-gray-400">
                        <span class="font-semibold">Slug:</span>
                        <code class="bg-gray-900 px-2 py-1 rounded text-gray-300">{{ $customerCategory->slug }}</code>
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('customer-categories.edit', $customerCategory) }}" class="px-6 py-3 bg-gray-600 hover:bg-gray-500 text-white font-semibold rounded-lg transition">
                        Edit
                    </a>
                    <form action="{{ route('customer-categories.destroy', $customerCategory) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-3 bg-red-700 hover:bg-red-800 text-white font-semibold rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Status -->
                <div class="bg-gray-900 rounded-lg p-6">
                    <p class="text-gray-400 text-sm font-semibold mb-2">Status</p>
                    <div class="flex items-center gap-3">
                        @if($customerCategory->is_active)
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-green-400 font-semibold text-lg">Aktif</span>
                        @else
                            <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                            <span class="text-gray-400 font-semibold text-lg">Nonaktif</span>
                        @endif
                    </div>
                </div>

                <!-- Urutan -->
                <div class="bg-gray-900 rounded-lg p-6">
                    <p class="text-gray-400 text-sm font-semibold mb-2">Urutan Tampilan</p>
                    <p class="text-blue-400 font-semibold text-2xl">{{ $customerCategory->sort_order }}</p>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="bg-gray-900 rounded-lg p-6 mb-8">
                <p class="text-gray-400 text-sm font-semibold mb-3">Deskripsi</p>
                <p class="text-white text-base leading-relaxed">
                    {{ $customerCategory->description ?? 'Tidak ada deskripsi untuk kategori ini.' }}
                </p>
            </div>

            <!-- Timestamp -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-8 border-t border-gray-700">
                <div>
                    <p class="text-gray-400 text-sm font-semibold mb-1">Dibuat pada</p>
                    <p class="text-white">{{ $customerCategory->created_at->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm font-semibold mb-1">Terakhir diperbarui</p>
                    <p class="text-white">{{ $customerCategory->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Customers in this category -->
        <div class="bg-gray-800 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-white mb-6">Pelanggan dalam Kategori Ini</h2>

            @if($customerCategory->customers->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="text-left px-6 py-4 font-bold text-white">Nama</th>
                                <th class="text-left px-6 py-4 font-bold text-white">Email</th>
                                <th class="text-left px-6 py-4 font-bold text-white">Telepon</th>
                                <th class="text-left px-6 py-4 font-bold text-white">Status</th>
                                <th class="text-center px-6 py-4 font-bold text-white">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customerCategory->customers as $customer)
                            <tr class="border-t border-gray-700 hover:bg-gray-750 transition">
                                <td class="px-6 py-4 text-white font-semibold">{{ $customer->name }}</td>
                                <td class="px-6 py-4 text-gray-300 text-sm">{{ $customer->email }}</td>
                                <td class="px-6 py-4 text-gray-300 text-sm">{{ $customer->phone ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($customer->is_active)
                                        <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded-full">Aktif</span>
                                    @else
                                        <span class="inline-block px-3 py-1 text-xs font-bold text-gray-300 bg-gray-700 rounded-full">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('customers.show', $customer) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded transition">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-gray-900 rounded-lg p-8 text-center">
                    <p class="text-gray-400 text-lg">Tidak ada pelanggan dalam kategori ini</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
