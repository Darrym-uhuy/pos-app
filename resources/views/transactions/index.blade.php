@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-4xl font-bold text-white">Daftar Transaksi</h1>
                    <p class="text-gray-400 mt-2">Lihat semua transaksi penjualan yang telah dilakukan</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-gray-400 text-sm font-semibold">Total Transaksi</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $transactions->total() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-green-500">
                <p class="text-gray-400 text-sm font-semibold">Total Pendapatan</p>
                <p class="text-2xl font-bold text-green-400 mt-2">Rp {{ number_format($transactions->sum('total') ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-purple-500">
                <p class="text-gray-400 text-sm font-semibold">Transaksi Selesai</p>
                <p class="text-3xl font-bold text-white mt-2">{{ $transactions->where('status', 'completed')->count() }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border-l-4 border-yellow-500">
                <p class="text-gray-400 text-sm font-semibold">Rata-rata Transaksi</p>
                <p class="text-2xl font-bold text-yellow-400 mt-2">Rp {{ number_format(($transactions->sum('total') ?? 0) / max(1, $transactions->count()), 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold">No. Transaksi</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Customer</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Kasir</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Metode Pembayaran</th>
                            <th class="px-6 py-4 text-right text-sm font-bold">Total</th>
                            <th class="px-6 py-4 text-center text-sm font-bold">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-bold">Tanggal</th>
                            <th class="px-6 py-4 text-center text-sm font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($transactions as $t)
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-white">#{{ $t->transaction_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300">{{ $t->customer->name ?? 'Umum' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-400">{{ $t->user->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-300">
                                    @if($t->payment_method === 'cash')
                                        Tunai
                                    @elseif($t->payment_method === 'card')
                                        Kartu
                                    @elseif($t->payment_method === 'transfer')
                                        Transfer
                                    @else
                                        {{ ucfirst($t->payment_method) }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold text-green-400">Rp {{ number_format($t->total, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($t->status === 'completed')
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded-full">Selesai</span>
                                @elseif($t->status === 'pending')
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-yellow-300 bg-yellow-900 rounded-full">Pending</span>
                                @elseif($t->status === 'cancelled')
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-red-300 bg-red-900 rounded-full">Batal</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-bold text-gray-400 bg-gray-700 rounded-full">{{ ucfirst($t->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400">
                                <div>{{ $t->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $t->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('transactions.show', $t->id) }}" class="inline-block px-3 py-1 text-sm font-semibold text-blue-400 hover:text-blue-300 hover:bg-gray-700 rounded transition">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <p class="text-2xl text-gray-400">Tidak ada transaksi</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
