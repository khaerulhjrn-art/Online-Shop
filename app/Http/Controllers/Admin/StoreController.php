<?php

// app/Http/Controllers/Admin/StoreController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Store::with('user');
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $stores = $query->latest()->paginate(20);
        
        return view('admin.stores.index', compact('stores'));
    }

    public function show(Store $store)
    {
        $store->load('user', 'products');
        $totalProducts = $store->products()->count();
        $totalOrders = $store->orders()->count();
        $totalEarnings = $store->total_earnings;
        
        return view('admin.stores.show', compact('store', 'totalProducts', 'totalOrders', 'totalEarnings'));
    }

    public function approve(Store $store)
    {
        $store->update(['status' => 'active']);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Store approved successfully');
    }

    public function reject(Store $store)
    {
        $store->update(['status' => 'rejected']);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Store rejected');
    }

    public function suspend(Store $store)
    {
        $store->update(['status' => 'suspended']);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Store suspended');
    }

    public function activate(Store $store)
    {
        $store->update(['status' => 'active']);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Store activated');
    }
}