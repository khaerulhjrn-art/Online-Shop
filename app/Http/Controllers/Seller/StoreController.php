<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function create()
    {
        // Cek apakah user sudah punya toko
        if (Auth::user()->hasStore()) {
            return redirect()->route('seller.dashboard')
                ->with('info', 'You already have a store');
        }

        // Cek apakah user sudah seller (redirect ke dashboard)
        if (Auth::user()->isSeller()) {
            return redirect()->route('seller.dashboard');
        }

        // Customer bisa akses form ini untuk upgrade ke seller
        return view('seller.store.create');
    }

    public function store(Request $request)
    {
        // Cek apakah user sudah punya toko
        if (Auth::user()->hasStore()) {
            return redirect()->route('seller.dashboard')
                ->with('error', 'You already have a store');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:stores,name',
            'description' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = 'pending'; // Menunggu approval admin

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        // Update user role menjadi seller
        Auth::user()->update(['role' => 'seller']);

        $store = Store::create($validated);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Store created successfully! Waiting for admin approval.');
    }




    public function edit()
    {
        $store = Auth::user()->store;
        
        if (!$store) {
            return redirect()->route('seller.store.create');
        }

        return view('seller.store.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $store = Auth::user()->store;

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:stores,name,' . $store->id,
            'description' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $validated['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($store->banner) {
                Storage::disk('public')->delete($store->banner);
            }
            $validated['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        $store->update($validated);

        return back()->with('success', 'Store updated successfully');
    }
}
