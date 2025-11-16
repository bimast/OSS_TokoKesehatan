@extends('layouts.admin')

@section('title', 'Kelola Orders')

@section('content')
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center">
            <i class="fas fa-shopping-bag text-green-600 mr-3"></i>
            Kelola Orders
        </h1>
        <p class="text-gray-600 mt-2">Daftar semua transaksi pesanan</p>
    </div>

    {{-- Stats Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-yellow-700 font-semibold">Pending</p>
                    <p class="text-2xl font-bold text-yellow-800">{{ $orders->where('status', 'pending')->count() }}</p>
                </div>
                <i class="fas fa-clock text-yellow-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-700 font-semibold">Paid</p>
                    <p class="text-2xl font-bold text-blue-800">{{ $orders->where('status', 'paid')->count() }}</p>
                </div>
                <i class="fas fa-credit-card text-blue-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-700 font-semibold">Shipped</p>
                    <p class="text-2xl font-bold text-green-800">{{ $orders->where('status', 'shipped')->count() }}</p>
                </div>
                <i class="fas fa-shipping-fast text-green-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-red-700 font-semibold">Cancelled</p>
                    <p class="text-2xl font-bold text-red-800">{{ $orders->where('status', 'cancelled')->count() }}</p>
                </div>
                <i class="fas fa-times-circle text-red-500 text-3xl"></i>
            </div>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-green-600 to-teal-600 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Order ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Customer</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Toko</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Total</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Status Order</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Payment</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Tanggal</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-green-600">#{{ $order->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->username) }}&background=10B981&color=fff"
                                        class="w-8 h-8 rounded-full mr-2">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $order->user->username }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-800">{{ $order->shop->name ?? 'N/A' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $order->items->sum('qty') }} item</p>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'paid' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'shipped' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    <i
                                        class="fas {{ $order->status === 'pending' ? 'fa-clock' : '' }} 
                                        {{ $order->status === 'paid' ? 'fa-credit-card' : '' }} 
                                        {{ $order->status === 'shipped' ? 'fa-shipping-fast' : '' }} 
                                        {{ $order->status === 'cancelled' ? 'fa-times-circle' : '' }} mr-1"></i>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($order->payment)
                                    <div class="flex items-center">
                                        @if ($order->payment->payment_method === 'onsite')
                                            <i class="fas fa-store text-green-600 mr-2"></i>
                                        @elseif($order->payment->payment_method === 'mbanking')
                                            <i class="fas fa-university text-blue-600 mr-2"></i>
                                        @elseif($order->payment->payment_method === 'paypal')
                                            <i class="fab fa-paypal text-blue-500 mr-2"></i>
                                        @endif
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">
                                                {{ ucfirst($order->payment->payment_method) }}
                                            </p>
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold
                                                {{ $order->payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->payment->status === 'success' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->payment->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst($order->payment->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-800">{{ $order->created_at->format('d M Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <i class="fas fa-shopping-bag text-gray-300 text-5xl mb-4"></i>
                                <p class="text-gray-500 text-lg">Belum ada transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($orders->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
