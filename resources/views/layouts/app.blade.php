{{-- resources/views/layouts/app.blade.php - UPDATED NAVBAR --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Online Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">Online Shop</a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-blue-600">Products</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        {{-- Tombol Become a Seller (hanya untuk customer) --}}
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('seller.store.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-semibold">
                                🏪 Become a Seller
                            </a>
                        @endif

                        {{-- Link ke Seller Panel (jika sudah seller) --}}
                        @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.dashboard') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 font-semibold">
                                📊 Seller Panel
                            </a>
                        @endif

                        {{-- Link ke Admin Panel (jika admin) --}}
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-semibold">
                                ⚙️ Admin Panel
                            </a>
                        @endif

                        {{-- Cart Icon (tidak tampil untuk admin) --}}
                        @if(!auth()->user()->isAdmin())
                        <a href="{{ route('cart.index') }}" class="relative hover:text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            @if(auth()->user()->carts->count() > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ auth()->user()->carts->count() }}
                            </span>
                            @endif
                        </a>
                        @endif
                        
                        {{-- User Menu --}}
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                                <div class="px-4 py-2 border-b">
                                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        @if(auth()->user()->isAdmin())
                                            Administrator
                                        @elseif(auth()->user()->isSeller())
                                            Seller Account
                                        @else
                                            Customer Account
                                        @endif
                                    </p>
                                </div>
                                
                                @if(!auth()->user()->isAdmin())
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    📦 My Orders
                                </a>
                                @endif
                                
                                @if(auth()->user()->isSeller())
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        📊 Seller Panel
                                    </a>
                                @endif
                                
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        ⚙️ Admin Dashboard
                                    </a>
                                @endif
                                
                                @if(auth()->user()->isCustomer())
                                    <a href="{{ route('seller.store.create') }}" class="block px-4 py-2 hover:bg-gray-100 text-green-600 font-semibold">
                                        🏪 Become a Seller
                                    </a>
                                @endif
                                
                                <div class="border-t mt-2 pt-2">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                                            🚪 Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Tombol Admin Login (merah, menonjol) --}}
                        <a href="{{ route('login') }}?admin=1" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-semibold">
                            ⚙️ Admin
                        </a>
                        <a href="{{ route('login') }}" class="hover:text-blue-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    @if(session('info'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('info') }}</span>
        </div>
    </div>
    @endif

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Online Shop</h3>
                    <p class="text-gray-400">Your trusted marketplace for buying and selling</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">For Buyers</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white">Browse Products</a></li>
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white">Featured Stores</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">For Sellers</h3>
                    <ul class="space-y-2">
                        @guest
                            <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white">Start Selling</a></li>
                        @else
                            @if(auth()->user()->isCustomer())
                                <li><a href="{{ route('seller.store.create') }}" class="text-gray-400 hover:text-white">Become a Seller</a></li>
                            @else
                                <li><a href="{{ route('seller.dashboard') }}" class="text-gray-400 hover:text-white">Seller Dashboard</a></li>
                            @endif
                        @endguest
                        <li><a href="#" class="text-gray-400 hover:text-white">Seller Guide</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <p class="text-gray-400">Email: info@onlineshop.com</p>
                    <p class="text-gray-400">Phone: +62 123 456 7890</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Online Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>