@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('customers.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali ke Daftar Pelanggan
        </a>

        <!-- Customer Header -->
        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
            <div class="bg-blue-600 h-32 flex items-center justify-between px-8">
                <div>
                    <p class="text-white/80 text-sm mb-1">Nama Pelanggan</p>
                    <h1 class="text-3xl font-bold text-white">{{ $customer->name }}</h1>
                </div>
                <div class="text-right">
                    @if($customer->is_active)
                        <span class="inline-block px-4 py-2 text-sm font-bold text-green-300 bg-green-900 rounded-lg">Aktif</span>
                    @else
                        <span class="inline-block px-4 py-2 text-sm font-bold text-red-300 bg-red-900 rounded-lg">Nonaktif</span>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-8 pb-8 border-b border-gray-700">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Tipe Pelanggan</p>
                        <p class="text-lg font-bold text-white">{{ ucfirst($customer->customer_type) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Kategori Pelanggan</p>
                        <p class="text-lg font-bold text-white">{{ $customer->category->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Email</p>
                        <p class="text-lg font-bold text-white">{{ $customer->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Telepon</p>
                        <p class="text-lg font-bold text-white">{{ $customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Kota</p>
                        <p class="text-lg font-bold text-white">{{ $customer->city ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Provinsi</p>
                        <p class="text-lg font-bold text-white">{{ $customer->province ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Kode Pos</p>
                        <p class="text-lg font-bold text-white">{{ $customer->postal_code ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Address Card -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-white mb-4">Alamat</h3>
                    <div class="text-gray-300">
                        @if($customer->address)
                            <p>{{ $customer->address }}</p>
                            <p class="text-sm text-gray-400 mt-2">
                                {{ $customer->city }}{{ $customer->province ? ', ' . $customer->province : '' }}
                                {{ $customer->postal_code ? '- ' . $customer->postal_code : '' }}
                            </p>
                        @else
                            <p class="text-gray-500">Tidak ada alamat</p>
                        @endif
                    </div>
                </div>

                <!-- Transactions Card -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-xl font-bold text-white mb-4">Transaksi Terbaru</h3>
                    
                    @if($customer->transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700 border-b-2 border-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-bold text-gray-300">No. Transaksi</th>
                                    <th class="px-4 py-3 text-right text-sm font-bold text-gray-300">Total</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold text-gray-300">Status</th>
                                    <th class="px-4 py-3 text-left text-sm font-bold text-gray-300">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach($customer->transactions->take(5) as $transaction)
                                <tr class="hover:bg-gray-700 transition">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('transactions.show', $transaction) }}" class="text-blue-400 hover:text-blue-300 font-semibold">
                                            #{{ $transaction->transaction_number }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="font-bold text-green-400">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($transaction->status === 'completed')
                                            <span class="inline-block px-3 py-1 text-xs font-bold text-green-300 bg-green-900 rounded-full">Selesai</span>
                                        @elseif($transaction->status === 'pending')
                                            <span class="inline-block px-3 py-1 text-xs font-bold text-yellow-300 bg-yellow-900 rounded-full">Pending</span>
                                        @elseif($transaction->status === 'cancelled')
                                            <span class="inline-block px-3 py-1 text-xs font-bold text-red-300 bg-red-900 rounded-full">Batal</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-400">
                                        {{ $transaction->created_at->format('d M Y H:i') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-gray-500">Belum ada transaksi</p>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Credit Card -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6 sticky top-20">
                    <h3 class="text-lg font-bold text-white mb-4">Informasi Kredit</h3>
                    
                    <div class="space-y-4">
                        <div class="bg-gray-700 p-4 rounded-lg">
                            <p class="text-gray-400 text-sm mb-1">Limit Kredit</p>
                            <p class="text-2xl font-bold text-blue-400">
                                {{ $customer->credit_limit ? 'Rp ' . number_format($customer->credit_limit, 0, ',', '.') : '-' }}
                            </p>
                        </div>

                        <div class="bg-gray-700 p-4 rounded-lg">
                            <p class="text-gray-400 text-sm mb-1">Saldo Hutang</p>
                            <p class="text-2xl font-bold {{ $customer->outstanding_balance > 0 ? 'text-red-400' : 'text-green-400' }}">
                                Rp {{ number_format($customer->outstanding_balance ?? 0, 0, ',', '.') }}
                            </p>
                        </div>

                        @if($customer->credit_limit && $customer->outstanding_balance)
                        <div class="bg-gray-700 p-4 rounded-lg">
                            <p class="text-gray-400 text-sm mb-2">Sisa Limit</p>
                            <div class="w-full bg-gray-600 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($customer->outstanding_balance / $customer->credit_limit) * 100) }}%"></div>
                            </div>
                            <p class="text-sm text-gray-400 mt-2">
                                Rp {{ number_format(max(0, $customer->credit_limit - $customer->outstanding_balance), 0, ',', '.') }}
                            </p>
                        </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 pt-6 border-t border-gray-700 space-y-2">
                        <a href="{{ route('customers.create') }}" class="block w-full text-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                            + Tambah Pelanggan
                        </a>
                        <a href="{{ route('customers.edit', $customer) }}" class="block w-full text-center bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                            Edit Pelanggan
                        </a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                                Hapus Pelanggan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Statistik</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <p class="text-gray-400 text-sm">Total Transaksi</p>
                            <p class="text-2xl font-bold text-white">{{ $customer->transactions->count() }}</p>
                        </div>
                        <div class="pt-3 border-t border-gray-700">
                            <p class="text-gray-400 text-sm">Total Pembelian</p>
                            <p class="text-2xl font-bold text-green-400">
                                Rp {{ number_format($customer->transactions->sum('total') ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
