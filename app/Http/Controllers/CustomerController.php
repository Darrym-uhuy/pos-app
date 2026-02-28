<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerCategory;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $customers = Customer::orderBy('name')->paginate(15);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $categories = CustomerCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('customers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_category_id' => 'nullable|exists:customer_categories,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers',
            'phone' => 'required|string|max:20|unique:customers',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'customer_type' => 'required|in:retail,wholesale',
            'credit_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        Customer::create($validated);
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function show(Customer $customer)
    {
        $customer->load('category');
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $categories = CustomerCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('customers.edit', compact('customer', 'categories'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_category_id' => 'nullable|exists:customer_categories,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'customer_type' => 'required|in:retail,wholesale',
            'credit_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $customer->update($validated);
        return redirect()->route('customers.show', $customer)->with('success', 'Pelanggan berhasil diperbarui');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus');
    }
}
