<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-green-800 to-teal-900 text-white flex flex-col shadow-xl">
            <div class="p-6 text-center border-b border-green-700">
                <i class="fas fa-heartbeat text-4xl mb-2"></i>
                <h1 class="text-xl font-bold">MediCare Admin</h1>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-lg hover:bg-green-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-home w-6"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg hover:bg-green-700 transition {{ request()->routeIs('admin.users.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-users w-6"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg hover:bg-green-700 transition {{ request()->routeIs('admin.products.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-medkit w-6"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg hover:bg-green-700 transition {{ request()->routeIs('admin.orders.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-shopping-bag w-6"></i>
                    <span>Orders</span>
                </a>
            </nav>
            <div class="p-4 border-t border-green-700">
                <div class="flex items-center mb-3 px-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->username) }}&background=10B981&color=fff"
                        class="w-10 h-10 rounded-full mr-3">
                    <div>
                        <p class="font-semibold text-sm">{{ Auth::user()->username }}</p>
                        <p class="text-xs text-green-200">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        class="w-full flex items-center justify-center bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm p-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('title')</h1>
                    <div class="text-gray-600">
                        <i class="fas fa-calendar mr-2"></i>
                        {{ now()->format('d M Y, H:i') }}
                    </div>
                </div>
            </header>

            <!-- Content -->
            <section class="flex-1 overflow-y-auto p-6">
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg"
                        role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
</body>

</html>
