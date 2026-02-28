@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('transactions.index') }}" class="inline-block mb-6 text-blue-400 hover:text-blue-300 font-semibold">
            ← Kembali ke Daftar Transaksi
        </a>

        <!-- Transaction Header -->
        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
            <div class="bg-blue-600 h-32 flex items-center justify-between px-8">
                <div>
                    <p class="text-white/80 text-sm mb-1">No. Transaksi</p>
                    <h1 class="text-3xl font-bold text-white">#{{ $transaction->transaction_number }}</h1>
                </div>
                <div class="text-right">
                    @if($transaction->status === 'completed')
                        <span class="inline-block px-4 py-2 text-sm font-bold text-green-300 bg-green-900 rounded-lg">Selesai</span>
                    @elseif($transaction->status === 'pending')
                        <span class="inline-block px-4 py-2 text-sm font-bold text-yellow-300 bg-yellow-900 rounded-lg">Pending</span>
                    @elseif($transaction->status === 'cancelled')
                        <span class="inline-block px-4 py-2 text-sm font-bold text-red-300 bg-red-900 rounded-lg">Batal</span>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8 pb-8 border-b border-gray-700">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Customer</p>
                        <p class="text-lg font-bold text-white">
                            {{ $transaction->customer->name ?? 'Umum' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Kasir</p>
                        <p class="text-lg font-bold text-white">{{ $transaction->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Metode Pembayaran</p>
                        <p class="text-lg font-bold text-white">
                            @if($transaction->payment_method === 'cash')
                                Tunai
                            @elseif($transaction->payment_method === 'card')
                                Kartu
                            @elseif($transaction->payment_method === 'transfer')
                                Transfer
                            @else
                                {{ ucfirst($transaction->payment_method) }}
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Tanggal & Waktu</p>
                        <p class="text-lg font-bold text-white">
                            {{ $transaction->created_at->format('d M Y') }}<br>
                            <span class="text-sm text-gray-400">{{ $transaction->created_at->format('H:i') }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Items Card -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-white mb-4">Detail Produk</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-700 border-b-2 border-gray-600">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-bold text-gray-300">Produk</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold text-gray-300">Qty</th>
                                    <th class="px-4 py-3 text-right text-sm font-bold text-gray-300">Harga</th>
                                    <th class="px-4 py-3 text-right text-sm font-bold text-gray-300">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @forelse($transaction->details as $detail)
                                <tr class="hover:bg-gray-700 transition">
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-white">{{ $detail->product->name ?? 'Produk Dihapus' }}</div>
                                        <div class="text-sm text-gray-400">{{ $detail->product->sku ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-bold text-white">{{ $detail->quantity }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-gray-300">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="font-bold text-green-400">Rp {{ number_format($detail->line_total ?? ($detail->quantity * $detail->unit_price), 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                        Tidak ada detail produk
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes Card -->
                @if($transaction->notes)
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-white mb-3">Catatan</h3>
                    <div class="bg-gray-700 p-4 rounded-lg text-gray-300">
                        {{ $transaction->notes }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Summary Card -->
                <div class="bg-gray-800 rounded-lg p-6 sticky top-20">
                    <h3 class="text-lg font-bold text-white mb-4">Ringkasan</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-end border-b border-gray-700 pb-3">
                            <span class="text-gray-400">Subtotal</span>
                            <span class="font-semibold text-white">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if($transaction->discount > 0)
                        <div class="flex justify-between items-end border-b border-gray-700 pb-3">
                            <span class="text-gray-400">Diskon</span>
                            <span class="font-semibold text-red-400">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        @if($transaction->tax > 0)
                        <div class="flex justify-between items-end border-b border-gray-700 pb-3">
                            <span class="text-gray-400">Pajak (PPN)</span>
                            <span class="font-semibold text-blue-400">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="flex justify-between items-end pt-2">
                            <span class="text-lg font-bold text-white">Total</span>
                            <span class="text-2xl font-bold text-green-400">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-700 space-y-3">
                        <div>
                            <p class="text-gray-400 text-sm mb-1">Jumlah Pembayaran</p>
                            <p class="text-xl font-bold text-white">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</p>
                        </div>

                        @if($transaction->change > 0)
                        <div class="bg-blue-900 p-3 rounded-lg">
                            <p class="text-gray-400 text-sm mb-1">Kembalian</p>
                            <p class="text-xl font-bold text-blue-400">Rp {{ number_format($transaction->change, 0, ',', '.') }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Status Info -->
                    <div class="mt-6 pt-6 border-t border-gray-700">
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Status</span>
                                <span class="font-bold">
                                    @if($transaction->status === 'completed')
                                        <span class="text-green-400">Selesai</span>
                                    @elseif($transaction->status === 'pending')
                                        <span class="text-yellow-400">Pending</span>
                                    @elseif($transaction->status === 'cancelled')
                                        <span class="text-red-400">Batal</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Dibuat Pada</span>
                                <span class="font-bold text-white">{{ $transaction->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
