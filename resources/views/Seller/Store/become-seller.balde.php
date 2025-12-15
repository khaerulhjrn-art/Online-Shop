{{-- resources/views/seller/store/become-seller.blade.php --}}
{{-- Halaman Landing untuk Become a Seller (OPTIONAL - bisa langsung ke form) --}}
@extends('layouts.app')

@section('title', 'Become a Seller')

@section('content')
<div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Start Selling Today!</h1>
        <p class="text-xl mb-8">Join thousands of sellers and grow your business with us</p>
        <a href="{{ route('seller.store.create') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition inline-block">
            Create Your Store Now 🚀
        </a>
    </div>
</div>

<div class="container mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Why Sell With Us?</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="text-center p-6">
            <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Low Commission</h3>
            <p class="text-gray-600">Only 5% commission per transaction. Keep 95% of your earnings!</p>
        </div>
        
        <div class="text-center p-6">
            <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Large Customer Base</h3>
            <p class="text-gray-600">Reach thousands of active buyers ready to purchase</p>
        </div>
        
        <div class="text-center p-6">
            <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Easy to Start</h3>
            <p class="text-gray-600">Simple registration process. Start selling in minutes!</p>
        </div>
    </div>
    
    <div class="bg-gray-50 rounded-lg p-8 mb-16">
        <h2 class="text-3xl font-bold text-center mb-8">How It Works</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                <h3 class="font-bold mb-2">Register Your Store</h3>
                <p class="text-sm text-gray-600">Fill in your store details and business information</p>
            </div>
            
            <div class="text-center">
                <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                <h3 class="font-bold mb-2">Wait for Approval</h3>
                <p class="text-sm text-gray-600">Our team will review your store (usually within 24 hours)</p>
            </div>
            
            <div class="text-center">
                <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                <h3 class="font-bold mb-2">Upload Products</h3>
                <p class="text-sm text-gray-600">Add your products with photos and descriptions</p>
            </div>
            
            <div class="text-center">
                <div class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">4</div>
                <h3 class="font-bold mb-2">Start Earning</h3>
                <p class="text-sm text-gray-600">Receive orders and withdraw your earnings anytime</p>
            </div>
        </div>
    </div>
    
    <div class="bg-blue-600 text-white rounded-lg p-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Start Your Business?</h2>
        <p class="text-xl mb-6">Join our marketplace and reach thousands of customers today!</p>
        <a href="{{ route('seller.store.create') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition inline-block">
            Create Store - It's Free! 🎉
        </a>
    </div>
</div>
@endsection