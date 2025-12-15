<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('primaryImage', 'category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
            
        $categories = Category::withCount('products')->take(6)->get();
        
        return view('home', compact('featuredProducts', 'categories'));
    }
}