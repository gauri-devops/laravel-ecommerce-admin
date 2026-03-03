<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Commerce Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

<div class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold">
                E-Commerce Admin Panel
            </h1>

            <div class="space-x-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-gray-700 hover:text-gray-900">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="flex-1 flex flex-col items-center justify-center text-center px-6">

        <h2 class="text-4xl font-bold mb-4">
            Manage Your Store Efficiently
        </h2>

        <p class="text-gray-600 mb-12">
            Products • Orders • Customers • Reports
        </p>

        <!-- Feature Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl">

            <!-- Products -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-3">🛍 Products</h3>
                <p class="text-sm text-gray-600">
                    Add, edit, delete and manage inventory with stock tracking.
                </p>
            </div>

            <!-- Orders -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-3">📦 Orders</h3>
                <p class="text-sm text-gray-600">
                    Track customer orders, update status and manage payments.
                </p>
            </div>

            <!-- Customers -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-3">👥 Customers</h3>
                <p class="text-sm text-gray-600">
                    Manage customer accounts and purchase history.
                </p>
            </div>

            <!-- Reports -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-3">📊 Reports</h3>
                <p class="text-sm text-gray-600">
                    View revenue, sales analytics and performance insights.
                </p>
            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="bg-white py-6 text-center text-sm text-gray-500">
        Laravel v{{ Illuminate\Foundation\Application::VERSION }}
        (PHP v{{ PHP_VERSION }})
    </footer>

</div>

</body>
</html>