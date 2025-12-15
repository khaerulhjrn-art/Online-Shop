<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-gray-800 text-white min-h-screen">
            <div class="p-6">
                <h2 class="text-2xl font-bold">Admin Panel</h2>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block py-3 px-6 hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block py-3 px-6 hover:bg-gray-700">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="block py-3 px-6 hover:bg-gray-700">Categories</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-3 px-6 hover:bg-gray-700">Orders</a>
                <a href="{{ route('home') }}" class="block py-3 px-6 hover:bg-gray-700">View Store</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left py-3 px-6 hover:bg-gray-700">Logout</button>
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
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mx-6 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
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
