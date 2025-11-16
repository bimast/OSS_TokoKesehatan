@extends('layouts.customer')

@section('title', 'Pesanan Saya - MediCare')

@php
    $breadcrumbs = [['name' => 'Pesanan Saya']];
@endphp

@section('content')
    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-shopping-bag text-green-600 mr-3"></i>
                    Pesanan Saya
                </h1>
                <p class="text-gray-600 mt-2">Riwayat pesanan dan status pembayaran Anda</p>
            </div>

            @if ($orders->isEmpty())
                {{-- Empty State --}}
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-shopping-bag text-gray-300 text-6xl mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h2>
                    <p class="text-gray-600 mb-6">Anda belum memiliki pesanan. Mulai belanja sekarang!</p>
                    <a href="{{ route('customer.dashboard') }}"
                        class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Mulai Belanja
                    </a>
                </div>
            @else
                {{-- Orders List --}}
                <div class="space-y-6">
                    @foreach ($orders as $order)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                            {{-- Order Header --}}
                            <div class="bg-gradient-to-r from-green-50 to-teal-50 p-6 border-b">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Order ID</p>
                                        <p class="text-xl font-bold text-gray-900">#{{ $order->id }}</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $order->created_at->format('d F Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <div class="text-right">
                                            <p class="text-sm text-gray-600 mb-1">Status</p>
                                            <span
                                                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status === 'paid' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status === 'shipped' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                <i
                                                    class="fas {{ $order->status === 'pending' ? 'fa-clock' : '' }} {{ $order->status === 'paid' ? 'fa-credit-card' : '' }} {{ $order->status === 'shipped' ? 'fa-shipping-fast' : '' }} {{ $order->status === 'cancelled' ? 'fa-times-circle' : '' }} mr-2"></i>
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>

                                        @if ($order->payment)
                                            <div class="text-right">
                                                <p class="text-sm text-gray-600 mb-1">Pembayaran</p>
                                                <span
                                                    class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                                    {{ $order->payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $order->payment->status === 'success' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $order->payment->status === 'failed' ? 'bg-red-100 text-red-800' : '' }}">
                                                    {{ ucfirst($order->payment->status) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Order Items --}}
                            <div class="p-6">
                                <div class="space-y-4 mb-6">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center gap-4">
                                            @if ($item->product->image_url)
                                                <img src="{{ asset('storage/' . $item->product->image_url) }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="w-20 h-20 object-cover rounded-lg">
                                            @else
                                                <div
                                                    class="w-20 h-20 bg-green-100 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-medkit text-green-600 text-2xl"></i>
                                                </div>
                                            @endif
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900">{{ $item->product->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ $item->qty }} x
                                                    Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-gray-900">
                                                    Rp{{ number_format($item->qty * $item->price, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Payment Method --}}
                                @if ($order->payment)
                                    <div class="flex items-center gap-2 mb-4 text-sm text-gray-600">
                                        <i
                                            class="fas {{ $order->payment->isOnsite() ? 'fa-store' : '' }} {{ $order->payment->isMbanking() ? 'fa-university' : '' }} {{ $order->payment->isPaypal() ? 'fab fa-paypal' : '' }}"></i>
                                        <span>
                                            @if ($order->payment->isOnsite())
                                                Bayar di Toko
                                            @elseif($order->payment->isMbanking())
                                                Transfer {{ $order->payment->bank_name }}
                                            @elseif($order->payment->isPaypal())
                                                PayPal
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                {{-- Footer --}}
                                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t">
                                    <div>
                                        <p class="text-sm text-gray-600">Total Pembayaran</p>
                                        <p class="text-2xl font-bold text-green-600">
                                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="flex gap-3">
                                        <a href="{{ route('customer.orders.invoice', $order) }}"
                                            class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                                            <i class="fas fa-download mr-2"></i>
                                            Invoice
                                        </a>
                                        <a href="{{ route('customer.orders.show', $order) }}"
                                            class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                                            <i class="fas fa-eye mr-2"></i>
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
