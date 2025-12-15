@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        {{-- Product Images --}}
        <div>
            <div class="bg-white rounded-lg shadow p-4 mb-4">
                @if($product->images->isNotEmpty())
                    <img id="mainImage" src="{{ Storage::url($product->images->first()->image) }}" 
                         alt="{{ $product->name }}" class="w-full h-96 object-contain">
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </div>
            
            @if($product->images->count() > 1)
            <div class="grid grid-cols-4 gap-2">
                @foreach($product->images as $image)
                <img src="{{ Storage::url($image->image) }}" alt="{{ $product->name }}" 
                     class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-75"
                     onclick="document.getElementById('mainImage').src='{{ Storage::url($image->image) }}'">
                @endforeach
            </div>
            @endif
        </div>
        
        {{-- Product Info --}}
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
            <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
            
            <div class="flex items-center mb-4">
                <div class="flex text-yellow-400 text-xl">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $product->average_rating)
                            ★
                        @else
                            ☆
                        @endif
                    @endfor
                </div>
                <span class="text-gray-600 ml-2">({{ $product->reviews->count() }} reviews)</span>
            </div>
            
            <div class="mb-6">
                @if($product->discount_price)
                    <span class="text-gray-400 line-through text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <span class="text-3xl font-bold text-red-600 ml-2">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                    <span class="bg-red-500 text-white text-sm px-3 py-1 rounded ml-2">Save {{ $product->discount_percentage }}%</span>
                @else
                    <span class="text-3xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>
            
            <p class="text-gray-700 mb-6">{{ $product->description }}</p>
            
            <div class="mb-6">
                <p class="text-sm text-gray-600">SKU: {{ $product->sku }}</p>
                <p class="text-sm">
                    Stock: 
                    @if($product->stock > 0)
                        <span class="text-green-600 font-semibold">{{ $product->stock }} available</span>
                    @else
                        <span class="text-red-600 font-semibold">Out of stock</span>
                    @endif
                </p>
            </div>
            
            @auth
                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                               class="border rounded px-4 py-2 w-24">
                        <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <button disabled class="w-full bg-gray-400 text-white py-3 rounded-lg font-semibold cursor-not-allowed">
                        Out of Stock
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}" class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Login to Purchase
                </a>
            @endauth
        </div>
    </div>
    
    {{-- Reviews Section --}}
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>
        
        @auth
            @if(!$product->reviews->where('user_id', auth()->id())->count())
            <form action="{{ route('reviews.store', $product) }}" method="POST" class="mb-8 p-4 bg-gray-50 rounded">
                @csrf
                <h3 class="font-semibold mb-3">Write a Review</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Rating</label>
                    <select name="rating" required class="border rounded px-3 py-2">
                        <option value="">Select rating</option>
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Comment</label>
                    <textarea name="comment" rows="3" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Submit Review
                </button>
            </form>
            @endif
        @endauth
        
        @forelse($product->reviews as $review)
        <div class="border-b py-4">
            <div class="flex items-center mb-2">
                <span class="font-semibold">{{ $review->user->name }}</span>
                <div class="flex text-yellow-400 ml-4">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                            ★
                        @else
                            ☆
                        @endif
                    @endfor
                </div>
            </div>
            @if($review->comment)
            <p class="text-gray-700">{{ $review->comment }}</p>
            @endif
            <p class="text-sm text-gray-500 mt-2">{{ $review->created_at->diffForHumans() }}</p>
        </div>
        @empty
        <p class="text-gray-500">No reviews yet. Be the first to review this product!</p>
        @endforelse
    </div>
    
    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
    <div>
        <h2 class="text-2xl font-bold mb-6">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition">
                <a href="{{ route('products.show', $related->slug) }}">
                    @if($related->primaryImage)
                        <img src="{{ Storage::url($related->primaryImage->image) }}" alt="{{ $related->name }}" class="w-full h-48 object-cover">
                    @endif
                </a>
                <div class="p-4">
                    <h3 class="font-semibold mb-2">
                        <a href="{{ route('products.show', $related->slug) }}" class="hover:text-blue-600">
                            {{ $related->name }}
                        </a>
                    </h3>
                    <span class="text-lg font-bold">Rp {{ number_format($related->final_price, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection