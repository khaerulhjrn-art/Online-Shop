{{-- resources/views/layouts/seller.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Seller Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-gray-800 text-white min-h-screen">
            <div class="p-6">
                <h2 class="text-2xl font-bold">Seller Panel</h2>
                @if(auth()->user()->store)
                    <p class="text-sm text-gray-400 mt-1">{{ auth()->user()->store->name }}</p>
                @endif
            </div>
            <nav class="mt-6">
                <a href="{{ route('seller.dashboard') }}" class="block py-3 px-6 hover:bg-gray-700 {{ request()->routeIs('seller.dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('seller.products.index') }}" class="block py-3 px-6 hover:bg-gray-700 {{ request()->routeIs('seller.products.*') ? 'bg-gray-700' : '' }}">
                    My Products
                </a>
                <a href="{{ route('seller.orders.index') }}" class="block py-3 px-6 hover:bg-gray-700 {{ request()->routeIs('seller.orders.*') ? 'bg-gray-700' : '' }}">
                    Orders
                </a>
                <a href="{{ route('seller.withdrawals.index') }}" class="block py-3 px-6 hover:bg-gray-700 {{ request()->routeIs('seller.withdrawals.*') ? 'bg-gray-700' : '' }}">
                    Withdrawals
                </a>
                <a href="{{ route('seller.store.edit') }}" class="block py-3 px-6 hover:bg-gray-700">
                    Store Settings
                </a>
                <a href="{{ route('home') }}" class="block py-3 px-6 hover:bg-gray-700">
                    View Store
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left py-3 px-6 hover:bg-gray-700">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="bg-white shadow-sm">
                <div class="px-6 py-4">
                    <h1 class="text-xl font-semibold">Welcome, {{ auth()->user()->name }}</h1>
                </div>
            </header>

            @if(session('success'))
            <div class="mx-6 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mx-6 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            </div>
            @endif

            @if(session('info'))
            <div class="mx-6 mt-4">
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative">
                    {{ session('info') }}
                </div>
            </div>
            @endif

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>