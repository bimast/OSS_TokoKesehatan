<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MediCare - Health Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>

<body class="bg-gray-50">
    {{-- Navbar --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-green-600 to-emerald-700 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-heartbeat text-white text-2xl"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-bold text-green-700">
                            MediCare
                        </span>
                        <span class="text-xs text-green-600 font-medium -mt-1">Health Store</span>
                    </div>
                </a>

                <div class="flex items-center space-x-6">
                    <a href="{{ route('customer.cart.index') }}" class="relative group">
                        <i class="fas fa-shopping-cart text-2xl text-green-700"></i>
                        @auth
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', Auth::id())->with('items')->first();
                                $totalItems = $cartCount ? $cartCount->items->sum('quantity') : 0;
                            @endphp
                            @if ($totalItems > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                    {{ $totalItems }}
                                </span>
                            @endif
                        @endauth
                    </a>

                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 focus:outline-none">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->username) }}&background=10B981&color=fff"
                                    class="w-8 h-8 rounded-full border-2 border-green-300">
                                <span
                                    class="hidden md:block text-green-700 font-semibold">{{ Auth::user()->username }}</span>
                            </button>

                            <div
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <a href="{{ route('customer.profile.index') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                    <i class="fas fa-user mr-2"></i> Profile
                                </a>
                                <a href="{{ route('customer.orders.index') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                    <i class="fas fa-shopping-bag mr-2"></i> Pesanan Saya
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 font-medium">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Breadcrumb --}}
    @if (isset($breadcrumbs))
        <div class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <a href="{{ route('customer.dashboard') }}" class="hover:text-green-600">Beranda</a>
                    @foreach ($breadcrumbs as $breadcrumb)
                        <i class="fas fa-chevron-right text-xs"></i>
                        @if (isset($breadcrumb['url']))
                            <a href="{{ $breadcrumb['url'] }}"
                                class="hover:text-green-600">{{ $breadcrumb['name'] }}</a>
                        @else
                            <span class="text-gray-900 font-medium">{{ $breadcrumb['name'] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Success/Error Message --}}
    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md flex items-center">
                <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                    <span class="font-semibold">Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc list-inside ml-8">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="bg-gradient-to-r from-green-700 to-emerald-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-heartbeat text-green-700 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">MediCare</h3>
                            <p class="text-xs text-green-200">Health Store</p>
                        </div>
                    </div>
                    <p class="text-green-100 text-sm">Solusi kesehatan terpercaya untuk keluarga Indonesia.</p>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-green-100 text-sm">
                        <li><a href="{{ route('customer.dashboard') }}" class="hover:text-white transition"><i
                                    class="fas fa-home mr-2"></i>Beranda</a></li>
                        @auth
                            <li><a href="{{ route('customer.profile.index') }}" class="hover:text-white transition"><i
                                        class="fas fa-user mr-2"></i>Profile</a></li>
                            <li><a href="{{ route('customer.cart.index') }}" class="hover:text-white transition"><i
                                        class="fas fa-shopping-cart mr-2"></i>Keranjang</a></li>
                            <li><a href="{{ route('customer.orders.index') }}" class="hover:text-white transition"><i
                                        class="fas fa-shopping-bag mr-2"></i>Pesanan Saya</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Kontak Kami</h4>
                    <ul class="space-y-2 text-green-100 text-sm">
                        <li><i class="fas fa-phone mr-2"></i>+62 812-3456-7890</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@medicare.id</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-green-600 mt-8 pt-6 text-center text-green-200 text-sm">
                <p>&copy; {{ date('Y') }} MediCare. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
