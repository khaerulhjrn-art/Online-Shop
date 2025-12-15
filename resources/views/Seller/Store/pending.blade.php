{{-- resources/views/seller/store/pending.blade.php --}}
@extends('layouts.seller')

@section('title', 'Store Pending Approval')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="max-w-md text-center">
        <div class="bg-yellow-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold mb-4">Store Pending Approval</h1>
        <p class="text-gray-600 mb-6">
            Your store registration is being reviewed by our admin team. 
            You will be notified via email once your store is approved.
        </p>
        <a href="{{ route('home') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
            Back to Home
        </a>
    </div>
</div>
@endsection