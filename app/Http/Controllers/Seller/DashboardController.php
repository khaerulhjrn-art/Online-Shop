<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $store = Auth::user()->store;

        if (!$store) {
            return redirect()->route('seller.store.create')
                ->with('info', 'Please create your store first');
        }

        if ($store->isPending()) {
            return view('seller.store.pending');
        }

        $totalProducts = $store->products()->count();
        $totalOrders = Order::whereHas('items.product', function($query) use ($store) {
            $query->where('store_id', $store->id);
        })->count();

        $totalEarnings = $store->total_earnings;
        $availableBalance = $store->available_balance;
        
        $recentOrders = Order::whereHas('items.product', function($query) use ($store) {
            $query->where('store_id', $store->id);
        })->with('user', 'items.product')->latest()->take(10)->get();

        return view('seller.dashboard', compact(
            'store', 'totalProducts', 'totalOrders', 
            'totalEarnings', 'availableBalance', 'recentOrders'
        ));
    }
}