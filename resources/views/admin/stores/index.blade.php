{{-- resources/views/admin/stores/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Store Management')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold mb-4">Store Management</h1>
    
    <form method="GET" class="flex gap-4">
        <select name="status" class="border rounded px-4 py-2">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Filter</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Store Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">City</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($stores as $store)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($store->logo)
                                <img src="{{ Storage::url($store->logo) }}" alt="{{ $store->name }}" class="w-10 h-10 rounded-full mr-3">
                            @endif
                            <span class="font-medium">{{ $store->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-medium">{{ $store->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $store->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $store->city }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full font-semibold
                            @if($store->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($store->status == 'active') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($store->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $store->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.stores.show', $store) }}" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                        
                        @if($store->status == 'pending')
                            <form action="{{ route('admin.stores.approve', $store) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Approve this store?')" class="text-green-600 hover:text-green-800 mr-3">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.stores.reject', $store) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Reject this store?')" class="text-red-600 hover:text-red-800">
                                    Reject
                                </button>
                            </form>
                        @elseif($store->status == 'active')
                            <form action="{{ route('admin.stores.suspend', $store) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Suspend this store?')" class="text-red-600 hover:text-red-800">
                                    Suspend
                                </button>
                            </form>
                        @elseif($store->status == 'suspended')
                            <form action="{{ route('admin.stores.activate', $store) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Activate this store?')" class="text-green-600 hover:text-green-800">
                                    Activate
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No stores found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6">
        {{ $stores->links() }}
    </div>
</div>
@endsection