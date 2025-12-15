{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Orders</h1>
    
    @if($orders->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <p class="text-xl text-gray-600 mb-4">No orders yet</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Start Shopping
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-bold">Order #{{ $order->order_number }}</h3>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded text-sm font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        <p class="text-sm mt-1">
                            Payment: 
                            <span class="font-semibold
                                @if($order->payment_status == 'paid') text-green-600
                                @elseif($order->payment_status == 'unpaid') text-yellow-600
                                @else text-red-600
                                @endif">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>
                
                <div class="border-t pt-4 mb-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 mb-3">
                        @if($item->product->primaryImage)
                            <img src="{{ Storage::url($item->product->primaryImage->image) }}" 
                                 alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                        @endif
                        <div class="flex-1">
                            <p class="font-semibold">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-600">{{ $item->quantity }}x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
                
                <div class="flex justify-between items-center border-t pt-4">
                    <div>
                        <p class="text-sm text-gray-600">Total</p>
                        <p class="text-xl font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('orders.show', $order) }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection

{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800">
            ← Back to Orders
        </a>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold">Order #{{ $order->order_number }}</h1>
                        <p class="text-gray-600">Placed on {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="inline-block px-4 py-2 rounded text-sm font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="border-t pt-6">
                    <h2 class="text-lg font-bold mb-4">Order Items</h2>
                    
                    @foreach($order->items as $item)
                    <div class="flex gap-4 mb-4 pb-4 border-b last:border-b-0">
                        @if($item->product->primaryImage)
                            <img src="{{ Storage::url($item->product->primaryImage->image) }}" 
                                 alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded">
                        @endif
                        <div class="flex-1">
                            <h3 class="font-semibold text-lg">{{ $item->product->name }}</h3>
                            <p class="text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-lg">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">Shipping Information</h2>
                <div class="space-y-2">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-semibold">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="font-semibold">{{ $order->phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Address</p>
                        <p class="font-semibold">{{ $order->shipping_address }}</p>
                    </div>
                    @if($order->notes)
                    <div>
                        <p class="text-sm text-gray-600">Notes</p>
                        <p class="font-semibold">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div>
            <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                <h2 class="text-lg font-bold mb-4">Order Summary</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-3 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <div class="border-t pt-4">
                    <p class="text-sm text-gray-600 mb-2">Payment Method</p>
                    <p class="font-semibold mb-4">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    
                    <p class="text-sm text-gray-600 mb-2">Payment Status</p>
                    <span class="inline-block px-3 py-1 rounded text-sm font-semibold
                        @if($order->payment_status == 'paid') bg-green-100 text-green-800
                        @elseif($order->payment_status == 'unpaid') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
                
                @if($order->payment_status == 'unpaid' && $order->payment_method == 'bank_transfer')
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="text-sm font-semibold mb-2">Bank Transfer Details:</p>
                    <p class="text-sm">Bank: BCA</p>
                    <p class="text-sm">Account: 1234567890</p>
                    <p class="text-sm">Name: Online Shop</p>
                    <p class="text-xs text-gray-600 mt-2">Please complete payment within 24 hours</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection