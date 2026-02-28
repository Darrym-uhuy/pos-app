@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-4xl font-bold text-white">Daftar Pelanggan</h1>
                    <p class="text-gray-400 mt-2">Kelola semua data pelanggan Anda</p>
                </div>
                <a href="{{ route('customers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    + Tambah Pelanggan
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-gray-400 text-sm font-semibold">Total Pelanggan</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $customers->total() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                <p class="text-gray-400 text-sm font-semibold">Pelanggan Aktif</p>
                <p class="text-3xl font-bold text-green-400 mt-2">{{ $customers->where('is_active', true)->count() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-purple-500">
                <p class="text-gray-400 text-sm font-semibold">Wholesale</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $customers->where('customer_type', 'wholesale')->count() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-yellow-500">
                <p class="text-gray-400 text-sm font-semibold">Retail</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $customers->where('customer_type', 'retail')->count() }}</p>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        <!-- Customers Table -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold">Nama</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Telepon</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Tipe</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Kota</th>
                            <th class="px-6 py-4 text-center text-sm font-bold">Status</th>
                            <th class="px-6 py-4 text-center text-sm font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($customers as $customer)
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-white">{{ $customer->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300">{{ $customer->email ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300">{{ $customer->phone }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                    @if($customer->customer_type === 'wholesale')
                                        text-purple-300 bg-purple-900
                                    @else
                                        text-blue-300 bg-blue-900
                                    @endif
                                ">
                                    {{ ucfirst($customer->customer_type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-400">{{ $customer->city ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($customer->is_active)
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded-full">Aktif</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-red-300 bg-red-900 rounded-full">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('customers.show', $customer) }}" class="inline-block px-3 py-1 text-sm font-semibold text-blue-400 hover:text-blue-300 hover:bg-gray-700 rounded transition">
                                        Lihat
                                    </a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="inline-block px-3 py-1 text-sm font-semibold text-yellow-400 hover:text-yellow-300 hover:bg-gray-700 rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 text-sm font-semibold text-red-400 hover:text-red-300 hover:bg-gray-700 rounded transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data pelanggan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection
