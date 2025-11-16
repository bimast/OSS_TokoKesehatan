@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl shadow-lg p-8 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-heartbeat mr-2"></i>
                    MediCare Admin Dashboard
                </h1>
                <p class="text-green-100">Selamat datang di panel administrasi toko alat kesehatan</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-green-100">{{ now()->format('d F Y') }}</p>
                <p class="text-2xl font-bold">{{ now()->format('H:i') }}</p>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Users --}}
        <a href="{{ route('admin.users.index') }}"
            class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-blue-500 hover:shadow-xl transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-users mr-1"></i>Semua pengguna
                    </p>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
            </div>
        </a>

        {{-- Total Products --}}
        <a href="{{ route('admin.products.index') }}"
            class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-green-500 hover:shadow-xl transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-box mr-1"></i>Produk aktif
                    </p>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <i class="fas fa-medkit text-green-600 text-2xl"></i>
                </div>
            </div>
        </a>

        {{-- Total Orders --}}
        <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-orange-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Orders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-shopping-cart mr-1"></i>Semua pesanan
                    </p>
                </div>
                <div class="bg-orange-100 p-4 rounded-full">
                    <i class="fas fa-shopping-bag text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>

        {{-- Total Shops --}}
        <div class="bg-white shadow-lg rounded-xl p-6 border-l-4 border-purple-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Toko</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalShops }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-store mr-1"></i>Toko terdaftar
                    </p>
                </div>
                <div class="bg-purple-100 p-4 rounded-full">
                    <i class="fas fa-store text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- User Stats & Order Stats --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- User Statistics --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-users-cog mr-2 text-blue-600"></i>
                Statistik Pengguna
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-user-tie text-blue-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Admin</span>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $totalAdmins }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Customer</span>
                    </div>
                    <span class="text-2xl font-bold text-green-600">{{ $totalCustomers }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-orange-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-user-tag text-orange-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Vendor</span>
                    </div>
                    <span class="text-2xl font-bold text-orange-600">{{ $totalVendors }}</span>
                </div>
            </div>
        </div>

        {{-- Order Statistics --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-bar mr-2 text-green-600"></i>
                Status Pesanan
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Pending</span>
                    </div>
                    <span class="text-2xl font-bold text-yellow-600">{{ $pendingOrders }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-credit-card text-blue-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Paid</span>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $processingOrders }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-shipping-fast text-green-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Shipped</span>
                    </div>
                    <span class="text-2xl font-bold text-green-600">{{ $completedOrders }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-times-circle text-red-600 text-xl mr-3"></i>
                        <span class="font-semibold text-gray-700">Cancelled</span>
                    </div>
                    <span class="text-2xl font-bold text-red-600">{{ $cancelledOrders }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Category Statistics & Low Stock --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Category Statistics --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-tags mr-2 text-purple-600"></i>
                Produk per Kategori
            </h2>
            <div class="space-y-3">
                @forelse($categoryStats as $category)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center">
                            @if ($category->name == 'Alat Medis')
                                <i class="fas fa-syringe text-purple-600 mr-3"></i>
                            @elseif($category->name == 'Alat Terapi')
                                <i class="fas fa-hands-helping text-blue-600 mr-3"></i>
                            @elseif($category->name == 'Suplemen & Vitamin')
                                <i class="fas fa-pills text-green-600 mr-3"></i>
                            @elseif($category->name == 'Alat Kebersihan')
                                <i class="fas fa-spray-can text-teal-600 mr-3"></i>
                            @elseif($category->name == 'Alat Monitoring')
                                <i class="fas fa-heartbeat text-red-600 mr-3"></i>
                            @else
                                <i class="fas fa-medkit text-gray-600 mr-3"></i>
                            @endif
                            <span class="font-semibold text-gray-700">{{ $category->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-lg font-bold text-gray-800 mr-2">{{ $category->products_count }}</span>
                            <span class="text-xs text-gray-500">produk</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada kategori</p>
                @endforelse
            </div>
        </div>

        {{-- Low Stock Products --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>
                Stok Menipis
            </h2>
            <div class="space-y-3">
                @forelse($lowStockProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border-l-4 border-red-500">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-600 mt-1">
                                <i class="fas fa-store mr-1"></i>{{ $product->shop->name ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold text-red-600">{{ $product->stock }}</span>
                            <p class="text-xs text-gray-500">unit</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Semua produk stok aman</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Users & Recent Products --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Users --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user-plus mr-2 text-blue-600"></i>
                Pengguna Terbaru
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentUsers as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->username) }}&background=10B981&color=fff"
                                            class="w-8 h-8 rounded-full mr-2">
                                        <span class="font-medium text-gray-800">{{ $user->username }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    @if ($user->role == 'admin')
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Admin
                                        </span>
                                    @elseif($user->role == 'customer')
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Customer
                                        </span>
                                    @else
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">
                                            Vendor
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada pengguna terbaru
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Products --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-box-open mr-2 text-green-600"></i>
                Produk Terbaru
            </h2>
            <div class="space-y-3">
                @forelse($recentProducts as $product)
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-medkit text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-tag mr-1"></i>{{ $product->category->name ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="text-right ml-3">
                            <p class="font-bold text-green-600">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Stok: {{ $product->stock }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada produk</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
