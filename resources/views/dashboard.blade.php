<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                @if($user->role === 'admin')
                    📊 Admin Dashboard
                @elseif($user->role === 'cashier')
                    💳 Cashier Dashboard
                @elseif($user->role === 'manager')
                    📈 Manager Dashboard
                @else
                    📦 Staff Dashboard
                @endif
            </h2>
            <span class="text-sm font-medium px-3 py-1 rounded-full
                @if($user->role === 'admin') bg-red-100 text-red-800
                @elseif($user->role === 'cashier') bg-blue-100 text-blue-800
                @elseif($user->role === 'manager') bg-purple-100 text-purple-800
                @else bg-green-100 text-green-800
                @endif
            ">{{ ucfirst($user->role) }}</span>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ADMIN DASHBOARD --}}
            @if($user->role === 'admin')
                <div class="space-y-6">
                    {{-- Welcome Card --}}
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-8 shadow-lg">
                        <h3 class="text-3xl font-bold mb-2">Welcome back, {{ $user->name }}! 👋</h3>
                        <p class="text-blue-100">Anda memiliki kontrol penuh atas sistem POS</p>
                    </div>

                    {{-- KPI Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        {{-- Total Products --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">📦</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Produk</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $total_products }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Total Categories --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">🏷️</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Kategori</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $total_categories }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Total Customers --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <a href="{{ route('customers.index') }}" class="w-full flex items-center hover:opacity-80 transition">
                                    <div class="flex-shrink-0 text-4xl">👥</div>
                                    <div class="ml-4">
                                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pelanggan</p>
                                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $total_customers }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Total Revenue --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">💰</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Penjualan</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Customer Stats --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Active/Inactive Customers --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-4">Status Pelanggan</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center p-3 bg-green-50 dark:bg-green-900 rounded">
                                        <span class="text-green-700 dark:text-green-100 font-medium">Pelanggan Aktif</span>
                                        <span class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $active_customers }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-red-50 dark:bg-red-900 rounded">
                                        <span class="text-red-700 dark:text-red-100 font-medium">Pelanggan Nonaktif</span>
                                        <span class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $inactive_customers }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Customer Types --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-4">Tipe Pelanggan</h4>
                                <div class="space-y-3">
                                    @php
                                        $retail_count = \App\Models\Customer::where('customer_type', 'retail')->count();
                                        $wholesale_count = \App\Models\Customer::where('customer_type', 'wholesale')->count();
                                    @endphp
                                    <div class="flex justify-between items-center p-3 bg-blue-50 dark:bg-blue-900 rounded">
                                        <span class="text-blue-700 dark:text-blue-100 font-medium">Retail</span>
                                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $retail_count }}</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-purple-50 dark:bg-purple-900 rounded">
                                        <span class="text-purple-700 dark:text-purple-100 font-medium">Wholesale</span>
                                        <span class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $wholesale_count }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        {{-- Top Customers --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white">⭐ Pelanggan Setia</h4>
                            </div>
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($top_customers as $customer)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <a href="{{ route('customers.show', $customer) }}" class="flex justify-between items-center hover:text-blue-600">
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">{{ $customer->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $customer->customer_type === 'retail' ? 'Retail' : 'Wholesale' }}</p>
                                            </div>
                                            <span class="text-sm font-bold text-blue-600">{{ $customer->transactions_count }} transaksi</span>
                                        </a>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-gray-500">Belum ada pelanggan</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Recent Customers --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white">🆕 Pelanggan Baru</h4>
                            </div>
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recent_customers as $customer)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <a href="{{ route('customers.show', $customer) }}" class="flex justify-between items-center hover:text-blue-600">
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">{{ $customer->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $customer->created_at->format('d M Y') }}</p>
                                            </div>
                                            <span class="inline-block px-2 py-1 text-xs font-bold 
                                                @if($customer->is_active) text-green-600 bg-green-100 dark:bg-green-900 dark:text-green-400
                                                @else text-red-600 bg-red-100 dark:bg-red-900 dark:text-red-400
                                                @endif rounded">
                                                {{ $customer->is_active ? 'Aktif' : 'Off' }}
                                            </span>
                                        </a>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-gray-500">Belum ada pelanggan</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Recent Transactions --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white">Transaksi Terbaru</h4>
                            </div>
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recent_transactions as $transaction)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">{{ $transaction->customer->name ?? 'Walk-in' }}</p>
                                                <p class="text-xs text-gray-500">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                                            </div>
                                                <p class="font-bold text-green-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-gray-500">Tidak ada transaksi</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-4">Aksi Cepat</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <a href="{{ route('categories.index') }}" class="p-4 bg-blue-50 dark:bg-blue-900 rounded-lg text-center hover:bg-blue-100 transition">
                                <div class="text-2xl mb-2">🏷️</div>
                                <p class="font-medium text-blue-900 dark:text-blue-100">Kelola Kategori</p>
                            </a>
                            <a href="{{ route('products.index') }}" class="p-4 bg-green-50 dark:bg-green-900 rounded-lg text-center hover:bg-green-100 transition">
                                <div class="text-2xl mb-2">📦</div>
                                <p class="font-medium text-green-900 dark:text-green-100">Kelola Produk</p>
                            </a>
                            <a href="{{ route('customers.index') }}" class="p-4 bg-purple-50 dark:bg-purple-900 rounded-lg text-center hover:bg-purple-100 transition">
                                <div class="text-2xl mb-2">👥</div>
                                <p class="font-medium text-purple-900 dark:text-purple-100">Kelola Pelanggan</p>
                            </a>
                            <a href="{{ route('transactions.index') }}" class="p-4 bg-orange-50 dark:bg-orange-900 rounded-lg text-center hover:bg-orange-100 transition">
                                <div class="text-2xl mb-2">📊</div>
                                <p class="font-medium text-orange-900 dark:text-orange-100">Lihat Transaksi</p>
                            </a>
                        </div>
                    </div>
                </div>

            {{-- CASHIER DASHBOARD --}}
            @elseif($user->role === 'cashier')
                <div class="space-y-6">
                    {{-- Welcome Card --}}
                    <div class="bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-lg p-8 shadow-lg">
                        <h3 class="text-3xl font-bold mb-2">Selamat datang, {{ $user->name }}! 💳</h3>
                        <p class="text-purple-100">Kelola transaksi dengan cepat dan efisien</p>
                    </div>

                    {{-- Today Stats --}}
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">📝</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Transaksi Hari Ini</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $today_transactions }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">💵</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Penjualan Hari Ini</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($today_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <a href="{{ route('customers.index') }}" class="w-full flex items-center hover:opacity-80 transition">
                                    <div class="flex-shrink-0 text-4xl">👥</div>
                                    <div class="ml-4">
                                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Pelanggan</p>
                                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $total_customers }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">✅</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pelanggan Aktif</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $active_customers }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Transactions and Recent Customers --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {{-- Recent Transactions --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white">Riwayat Transaksi</h4>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Pelanggan</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Jam</th>
                                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-300">Total</th>
                                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @forelse($recent_transactions as $transaction)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $transaction->customer->name ?? 'Walk-in' }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-500">{{ $transaction->created_at->format('H:i') }}</td>
                                                <td class="px-4 py-3 text-sm font-bold text-green-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                                <td class="px-4 py-3 text-sm text-center">
                                                    <a href="{{ route('transactions.show', $transaction->id) }}" class="text-blue-600 hover:text-blue-800">Lihat</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada transaksi</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Recent Customers --}}
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white">🆕 Pelanggan Baru</h4>
                            </div>
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($recent_customers as $customer)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <a href="{{ route('customers.show', $customer) }}" class="flex justify-between items-center hover:text-blue-600">
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">{{ $customer->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $customer->phone }} • {{ $customer->created_at->format('d M Y') }}</p>
                                            </div>
                                            <span class="inline-block px-2 py-1 text-xs font-bold 
                                                @if($customer->is_active) text-green-600 bg-green-100 dark:bg-green-900 dark:text-green-400
                                                @else text-red-600 bg-red-100 dark:bg-red-900 dark:text-red-400
                                                @endif rounded">
                                                {{ $customer->is_active ? 'Aktif' : 'Off' }}
                                            </span>
                                        </a>
                                    </div>
                                @empty
                                    <div class="p-4 text-center text-gray-500">Belum ada pelanggan baru</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Main Action Button --}}
                    <div class="bg-gradient-to-r from-green-400 to-blue-500 text-white rounded-lg p-8 shadow-lg text-center">
                        <p class="text-sm mb-3 opacity-90">Buat transaksi baru sekarang!</p>
                        <a href="{{ route('transactions.create') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition">
                            ➕ Transaksi Baru
                        </a>
                    </div>
                </div>

            {{-- STAFF DASHBOARD --}}
            @else
                <div class="space-y-6">
                    {{-- Welcome Card --}}
                    <div class="bg-gradient-to-r from-green-500 to-teal-600 text-white rounded-lg p-8 shadow-lg">
                        <h3 class="text-3xl font-bold mb-2">Halo, {{ $user->name }}! 👋</h3>
                        <p class="text-green-100">Kelola persediaan produk dan stok</p>
                    </div>

                    {{-- Overview Stats --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">📦</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Produk</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $total_products }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition">
                            <div class="p-6 flex items-center">
                                <div class="flex-shrink-0 text-4xl">⚠️</div>
                                <div class="ml-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Stok Menipis (&lt;10)</p>
                                    <p class="text-3xl font-bold text-red-600">{{ count($low_stock_products) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Low Stock Alert --}}
                    @if(count($low_stock_products) > 0)
                        <div class="bg-red-50 dark:bg-red-900 border-l-4 border-red-500 p-4 rounded">
                            <h4 class="font-bold text-red-800 dark:text-red-200 mb-3">⚠️ Produk dengan Stok Menipis</h4>
                            <div class="space-y-2">
                                @foreach($low_stock_products as $product)
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-red-700 dark:text-red-300">{{ $product->name }}</span>
                                        <span class="px-2 py-1 bg-red-200 dark:bg-red-800 text-red-800 dark:text-red-200 font-bold rounded">{{ $product->stock }} unit</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Categories & Products --}}
                    <div class="grid grid-cols-1 gap-6">
                        @foreach($categories as $category)
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900 dark:to-indigo-900 border-b border-gray-200 dark:border-gray-700">
                                    <h4 class="font-bold text-lg text-gray-900 dark:text-white">{{ $category->name }}</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ count($category->products) }} produk</p>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Nama Produk</th>
                                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-300">Harga</th>
                                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-300">Stok</th>
                                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @forelse($category->products as $product)
                                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white font-medium">{{ $product->name }}</td>
                                                    <td class="px-4 py-3 text-sm text-right text-gray-600 dark:text-gray-400">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                                    <td class="px-4 py-3 text-sm text-right font-bold {{ $product->stock < 10 ? 'text-red-600' : 'text-green-600' }}">{{ $product->stock }}</td>
                                                    <td class="px-4 py-3 text-sm text-center">
                                                        <span class="px-2 py-1 text-xs font-bold rounded
                                                            @if($product->stock < 10) bg-red-100 text-red-800
                                                            @elseif($product->stock < 50) bg-yellow-100 text-yellow-800
                                                            @else bg-green-100 text-green-800
                                                            @endif
                                                        ">
                                                            @if($product->stock < 10) Menipis
                                                            @elseif($product->stock < 50) Sedang
                                                            @else Normal
                                                            @endif
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">Tidak ada produk</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
