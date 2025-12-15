<?php
namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function show($slug)
    {
        $store = Store::where('slug', $slug)
            ->where('status', 'active')
            ->with('user')
            ->firstOrFail();

        $products = $store->products()
            ->with('primaryImage', 'category')
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('stores.show', compact('store', 'products'));
    }
}