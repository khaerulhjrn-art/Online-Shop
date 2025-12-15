{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <h1 class="text-5xl font-bold mb-4">Welcome to Our Online Shop</h1>
            <p class="text-xl mb-8">Find the best products at the best prices</p>
            <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Shop Now
            </a>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold mb-8">Categories</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-16">
        @foreach($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->id]) }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            @if($category->image)
                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-20 h-20 mx-auto mb-3 object-cover rounded">
            @else
                <div class="w-20 h-20 mx-auto mb-3 bg-gray-200 rounded flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </div>
            @endif
            <h3 class="font-semibold">{{ $category->name }}</h3>
            <p class="text-sm text-gray-500">{{ $category->products_count }} products</p>
        </a>
        @endforeach
    </div>

    <h2 class="text-3xl font-bold mb-8">Featured Products</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredProducts as $product)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition">
            <a href="{{ route('products.show', $product->slug) }}">
                @if($product->primaryImage)
                    <img src="{{ Storage::url($product->primaryImage->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </a>
            <div class="p-4">
                <p class="text-sm text-gray-500 mb-1">{{ $product->category->name }}</p>
                <h3 class="font-semibold text-lg mb-2">
                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-blue-600">
                        {{ $product->name }}
                    </a>
                </h3>
                <div class="flex items-center justify-between">
                    <div>
                        @if($product->discount_price)
                            <span class="text-gray-400 line-through text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-lg font-bold text-red-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                        @else
                            <span class="text-lg font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    @if($product->discount_percentage > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">-{{ $product->discount_percentage }}%</span>
                    @endif
                </div>
                <div class="flex items-center mt-2">
                    <div class="flex text-yellow-400">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $product->average_rating)
                                ★
                            @else
                                ☆
                            @endif
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500 ml-2">({{ $product->reviews->count() }})</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection