{{-- resources/views/seller/store/create.blade.php - UPDATED dengan informasi lebih jelas --}}
@extends('layouts.app')

@section('title', 'Create Your Store')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Create Your Store</h1>
        <p class="text-gray-600">Fill in the details below to start selling on our platform</p>
    </div>
    
    {{-- Info Alert --}}
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Important:</strong> Your store will be reviewed by our admin team before going live. 
                    You'll receive an email notification once approved (usually within 24 hours).
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('seller.store.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <h2 class="text-xl font-bold mb-4 pb-2 border-b">Store Information</h2>
            
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Store Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g., Tech Gadget Store"
                       class="w-full border rounded px-4 py-2 @error('name') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">This will be your store's display name</p>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Store Description *</label>
                <textarea name="description" rows="4" required
                          placeholder="Tell customers about your store..."
                          class="w-full border rounded px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <h2 class="text-xl font-bold mb-4 pb-2 border-b mt-8">Contact Information</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Phone Number *</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                           placeholder="08123456789"
                           class="w-full border rounded px-4 py-2 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">City *</label>
                    <input type="text" name="city" value="{{ old('city') }}" required
                           placeholder="Jakarta"
                           class="w-full border rounded px-4 py-2 @error('city') border-red-500 @enderror">
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Province *</label>
                    <input type="text" name="province" value="{{ old('province') }}" required
                           placeholder="DKI Jakarta"
                           class="w-full border rounded px-4 py-2 @error('province') border-red-500 @enderror">
                    @error('province')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Postal Code</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                           placeholder="12345"
                           class="w-full border rounded px-4 py-2">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Complete Address *</label>
                <textarea name="address" rows="3" required
                          placeholder="Enter your store's full address..."
                          class="w-full border rounded px-4 py-2 @error('address') border-red-500 @enderror">{{ old('address', auth()->user()->address) }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <h2 class="text-xl font-bold mb-4 pb-2 border-b mt-8">Store Branding (Optional)</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Store Logo</label>
                    <input type="file" name="logo" accept="image/*"
                           class="w-full border rounded px-4 py-2"
                           onchange="previewImage(this, 'logoPreview')">
                    <p class="text-sm text-gray-500 mt-1">Recommended: 300x300px, Max 2MB (JPG, PNG)</p>
                    <img id="logoPreview" class="mt-2 hidden w-32 h-32 object-cover rounded">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Store Banner</label>
                    <input type="file" name="banner" accept="image/*"
                           class="w-full border rounded px-4 py-2"
                           onchange="previewImage(this, 'bannerPreview')">
                    <p class="text-sm text-gray-500 mt-1">Recommended: 1200x400px, Max 2MB (JPG, PNG)</p>
                    <img id="bannerPreview" class="mt-2 hidden w-full h-32 object-cover rounded">
                </div>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded p-4 mb-6">
                <p class="text-sm text-yellow-800">
                    <strong>⏳ Review Process:</strong> Once you submit, our admin team will review your store. 
                    You'll receive an email notification when your store is approved and ready to sell!
                </p>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    🚀 Create Store
                </button>
                <a href="{{ route('home') }}" class="flex-1 text-center bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection