<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        
        $recentOrders = Order::with('user')->latest()->take(10)->get();
        
        // TAMBAHKAN INI:
        $recentProducts = Product::with('category', 'primaryImage', 'store')
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalOrders', 
            'totalCustomers', 
            'totalRevenue', 
            'recentOrders',
            'recentProducts' // TAMBAHKAN INI
        ));
    }
}