@extends('layouts.customer')

@section('title', 'Detail Pesanan - MediCare')

@php
    $breadcrumbs = [
        ['name' => 'Pesanan Saya', 'url' => route('customer.orders.index')],
        ['name' => 'Detail Pesanan #' . $order->id],
    ];
@endphp

@section('content')
    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <a href="{{ route('customer.orders.index') }}"
                    class="text-green-600 hover:text-green-700 font-medium inline-flex items-center mb-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar Pesanan
                </a>
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Detail Pesanan #{{ $order->id }}</h1>
                        <p class="text-gray-600 mt-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <a href="{{ route('customer.orders.invoice', $order) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition inline-flex items-center">
                        <i class="fas fa-download mr-2"></i>
                        Download Invoice
                    </a>
                </div>
            </div>

            {{-- Order Status --}}
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status Pesanan</p>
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
                            <p class="text-sm text-gray-600 mb-1">Status Pembayaran</p>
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

            {{-- Payment Information --}}
            @if ($order->payment)
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-credit-card text-green-600 mr-2"></i>
                        Informasi Pembayaran
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Metode Pembayaran</p>
                            <p class="font-semibold text-gray-800 mt-1 flex items-center">
                                @if ($order->payment->isOnsite())
                                    <i class="fas fa-store text-green-600 mr-2"></i>
                                    Bayar di Toko (Onsite)
                                @elseif($order->payment->isMbanking())
                                    <i class="fas fa-university text-blue-600 mr-2"></i>
                                    Transfer mBanking ({{ $order->payment->bank_name }})
                                @elseif($order->payment->isPaypal())
                                    <i class="fab fa-paypal text-blue-500 mr-2"></i>
                                    PayPal
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600">Referensi Transaksi</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $order->payment->transaction_ref }}</p>
                        </div>

                        @if ($order->payment->payment_proof)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600 mb-2">Bukti Pembayaran</p>
                                <a href="{{ asset('storage/' . $order->payment->payment_proof) }}" target="_blank"
                                    class="inline-block">
                                    <img src="{{ asset('storage/' . $order->payment->payment_proof) }}"
                                        alt="Bukti Pembayaran" class="max-w-sm rounded-lg border border-gray-300">
                                </a>
                            </div>
                        @endif

                        @if ($order->payment->notes)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600">Catatan</p>
                                <p class="text-gray-800 mt-1">{{ $order->payment->notes }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($order->payment->isOnsite() && $order->payment->isPending())
                        <div class="mt-4 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                            <p class="text-sm text-yellow-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Silakan datang ke toko untuk menyelesaikan pembayaran dan mengambil barang.
                            </p>
                        </div>
                    @endif

                    @if ($order->payment->isPaypal() && $order->payment->isPending())
                        <div class="mt-4 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                            <p class="text-sm text-blue-800">
                                <i class="fab fa-paypal mr-2"></i>
                                Pembayaran PayPal sedang diproses. Anda akan menerima konfirmasi via email.
                            </p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-box text-green-600 mr-2"></i>
                    Item Pesanan
                </h2>

                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center flex-1">
                                @if ($item->product->image_url)
                                    <img src="{{ asset('storage/' . $item->product->image_url) }}"
                                        alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-lg mr-4">
                                @else
                                    <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fas fa-medkit text-green-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $item->qty }} x
                                        Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="font-bold text-gray-800">
                                Rp{{ number_format($item->qty * $item->price, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Total</h2>

                <div class="space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span class="text-green-600 font-medium">Gratis</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between text-lg font-bold">
                        <span class="text-gray-800">Total</span>
                        <span class="text-green-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
