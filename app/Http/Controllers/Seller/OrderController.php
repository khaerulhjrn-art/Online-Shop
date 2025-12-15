<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $store = Auth::user()->store;
        
        $query = Order::whereHas('items.product', function($q) use ($store) {
            $q->where('store_id', $store->id);
        })->with('user', 'items.product');
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $orders = $query->latest()->paginate(20);
        
        return view('seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $store = Auth::user()->store;
        
        // Cek apakah order ini punya item dari toko seller
        $hasStoreItem = $order->items()->whereHas('product', function($q) use ($store) {
            $q->where('store_id', $store->id);
        })->exists();

        if (!$hasStoreItem) {
            abort(403);
        }

        $order->load('user', 'items.product.primaryImage');

        return view('seller.orders.show', compact('order'));
    }
}