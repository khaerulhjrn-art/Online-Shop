{{-- resources/views/admin/stores/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Store Details')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.stores.index') }}" class="text-blue-600 hover:text-blue-800">
        ← Back to Stores
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $store->name }}</h1>
                    <span class="px-3 py-1 text-sm rounded-full font-semibold
                        @if($store->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($store->status == 'active') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($store->status) }}
                    </span>
                </div>
                
                @if($store->logo)
                    <img src="{{ Storage::url($store->logo) }}" alt="{{ $store->name }}" class="w-24 h-24 rounded-lg object-cover">
                @endif
            </div>
            
            @if($store->banner)
                <img src="{{ Storage::url($store->banner) }}" alt="{{ $store->name }} Banner" class="w-full h-48 object-cover rounded-lg mb-6">
            @endif
            
            <div class="mb-6">
                <h2 class="text-xl font-bold mb-3">Store Information</h2>
                <div class="space-y-2">
                    <div class="flex">
                        <span class="w-32 text-gray-600">Description:</span>
                        <span class="flex-1">{{ $store->description }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Phone:</span>
                        <span class="flex-1">{{ $store->phone }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Address:</span>
                        <span class="flex-1">{{ $store->address }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">City:</span>
                        <span class="flex-1">{{ $store->city }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Province:</span>
                        <span class="flex-1">{{ $store->province }}</span>
                    </div>
                    @if($store->postal_code)
                    <div class="flex">
                        <span class="w-32 text-gray-600">Postal Code:</span>
                        <span class="flex-1">{{ $store->postal_code }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="border-t pt-6">
                <h2 class="text-xl font-bold mb-3">Owner Information</h2>
                <div class="space-y-2">
                    <div class="flex">
                        <span class="w-32 text-gray-600">Name:</span>
                        <span class="flex-1">{{ $store->user->name }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Email:</span>
                        <span class="flex-1">{{ $store->user->email }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Phone:</span>
                        <span class="flex-1">{{ $store->user->phone }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 text-gray-600">Registered:</span>
                        <span class="flex-1">{{ $store->created_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Recent Products</h2>
            @if($store->products->isEmpty())
                <p class="text-gray-500">No products yet</p>
            @else
                <div class="space-y-3">
                    @foreach($store->products->take(5) as $product)
                    <div class="flex items-center gap-4 p-3 border rounded">
                        @if($product->primaryImage)
                            <img src="{{ Storage::url($product->primaryImage->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                        @endif
                        <div class="flex-1">
                            <p class="font-semibold">{{ $product->name }}</p>
                            <p class="text-sm text-gray-500">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Statistics</h2>
            <div class="space-y-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Products</span>
                    <span class="font-bold text-xl">{{ $totalProducts }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Orders</span>
                    <span class="font-bold text-xl">{{ $totalOrders }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Earnings</span>
                    <span class="font-bold text-xl">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Actions</h2>
            
            @if($store->status == 'pending')
                <form action="{{ route('admin.stores.approve', $store) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PUT')
                    <button type="submit" onclick="return confirm('Approve this store?')" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                        ✅ Approve Store
                    </button>
                </form>
                <form action="{{ route('admin.stores.reject', $store) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" onclick="return confirm('Reject this store?')" class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700">
                        ❌ Reject Store
                    </button>
                </form>
            @elseif($store->status == 'active')
                <form action="{{ route('admin.stores.suspend', $store) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" onclick="return confirm('Suspend this store?')" class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700">
                        🚫 Suspend Store
                    </button>
                </form>
            @elseif($store->status == 'suspended')
                <form action="{{ route('admin.stores.activate', $store) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" onclick="return confirm('Activate this store?')" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                        ✅ Activate Store
                    </button>
                </form>
            @endif
            
            <a href="{{ route('stores.show', $store->slug) }}" target="_blank" class="block text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700 mt-3">
                👁️ View Store (Public)
            </a>
        </div>
    </div>
</div>
@endsection