<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerCategoryController;
use App\Models\Category;
use App\Models\CustomerCategory;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $data = ['user' => $user];

    if ($user->role === 'admin') {
        $data['total_products'] = Product::count();
        $data['total_categories'] = Category::count();
        $data['total_customer_categories'] = CustomerCategory::count();
        $data['total_customers'] = Customer::count();
        $data['total_transactions'] = Transaction::count();
        $data['total_revenue'] = Transaction::sum('total') ?? 0;
        $data['recent_transactions'] = Transaction::latest()->limit(5)->get();
        $data['low_stock_products'] = Product::where('stock', '<', 10)->limit(5)->get();
        $data['active_customers'] = Customer::where('is_active', true)->count();
        $data['inactive_customers'] = Customer::where('is_active', false)->count();
        $data['recent_customers'] = Customer::latest()->limit(5)->get();
        $data['top_customers'] = Customer::withCount('transactions')
            ->orderBy('transactions_count', 'desc')
            ->limit(5)
            ->get();
    } elseif ($user->role === 'cashier') {
        $data['today_transactions'] = Transaction::whereDate('created_at', today())->count();
        $data['today_revenue'] = Transaction::whereDate('created_at', today())->sum('total') ?? 0;
        $data['total_customers'] = Customer::count();
        $data['active_customers'] = Customer::where('is_active', true)->count();
        $data['recent_transactions'] = Transaction::latest()->limit(8)->get();
        $data['recent_customers'] = Customer::latest()->limit(5)->get();
    } elseif ($user->role === 'staff') {
        $data['total_products'] = Product::count();
        $data['low_stock_products'] = Product::where('stock', '<', 10)->get();
        $data['categories'] = Category::with('products')->get();
    }

    return view('dashboard', $data);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('customer-categories', \App\Http\Controllers\CustomerCategoryController::class);
    Route::resource('transactions', TransactionController::class)->only(['index','show']);
});

require __DIR__.'/auth.php';
