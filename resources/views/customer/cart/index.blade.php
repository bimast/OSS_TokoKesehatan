@extends('layouts.customer')

@section('title', 'Keranjang Belanja - MediCare')

@php
    $breadcrumbs = [['name' => 'Keranjang Belanja']];
@endphp

@section('content')

    {{-- Shopping Cart --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900">
                <i class="fas fa-shopping-cart text-green-600 mr-3"></i>
                Keranjang Belanja
            </h1>
            @if (!$items->isEmpty())
                <form action="{{ route('customer.cart.clear') }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                        <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                    </button>
                </form>
            @endif
        </div>

        @if ($items->isEmpty())
            {{-- Empty Cart --}}
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="mb-6">
                    <i class="fas fa-shopping-cart text-gray-300 text-9xl"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-800 mb-3">Keranjang Anda Kosong</h2>
                <p class="text-gray-600 mb-8">Sepertinya Anda belum menambahkan produk ke keranjang.</p>
                <a href="{{ route('customer.dashboard') }}"
                    class="inline-block bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold transition transform hover:scale-105">
                    <i class="fas fa-arrow-left mr-2"></i> Lanjutkan Belanja
                </a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Cart Items --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($items as $item)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                            <div class="flex flex-col sm:flex-row">
                                {{-- Product Image --}}
                                <div class="sm:w-48 h-48 bg-gray-100 flex-shrink-0">
                                    @if ($item->product->image_url)
                                        <img src="{{ asset('storage/' . $item->product->image_url) }}"
                                            alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center bg-gradient-to-br from-green-100 to-teal-100">
                                            <i class="fas fa-medkit text-gray-300 text-4xl"></i>
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Info --}}
                                <div class="flex-1 p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                                {{ $item->product->name }}
                                            </h3>
                                            <p class="text-gray-600 text-sm">
                                                {{ Str::limit($item->product->description ?? 'Tidak ada deskripsi', 100) }}
                                            </p>
                                        </div>
                                        <form action="{{ route('customer.cart.remove', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transition"
                                                onclick="return confirm('Hapus produk ini?')">
                                                <i class="fas fa-trash text-xl"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-4">
                                        <div>
                                            <span class="text-2xl font-bold text-green-600">
                                                Rp{{ number_format($item->price, 0, ',', '.') }}
                                            </span>
                                            <span class="text-gray-500 text-sm ml-2">per item</span>
                                        </div>

                                        {{-- Quantity Updater --}}
                                        <form action="{{ route('customer.cart.update', $item) }}" method="POST"
                                            class="flex items-center space-x-3">
                                            @csrf
                                            @method('PATCH')
                                            <div
                                                class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden">
                                                <button type="button"
                                                    onclick="this.nextElementSibling.stepDown(); this.form.submit();"
                                                    class="px-3 py-2 bg-gray-100 hover:bg-gray-200 transition">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                    min="1" max="{{ $item->product->stock }}"
                                                    class="w-16 text-center border-none focus:outline-none font-semibold">
                                                <button type="button"
                                                    onclick="this.previousElementSibling.stepUp(); this.form.submit();"
                                                    class="px-3 py-2 bg-gray-100 hover:bg-gray-200 transition">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Stock Info --}}
                                    <div class="mt-2">
                                        <span class="text-xs text-gray-500">
                                            Stok tersedia: {{ $item->product->stock }}
                                        </span>
                                    </div>

                                    {{-- Item Total --}}
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600 font-medium">Subtotal:</span>
                                            <span class="text-2xl font-bold text-gray-900">
                                                Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal ({{ $items->sum('quantity') }} items)</span>
                                <span class="font-semibold">
                                    Rp{{ number_format($items->sum(function ($item) {return $item->quantity * $item->price;}),0,',','.') }}
                                </span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkir</span>
                                <span class="font-semibold text-green-600">GRATIS</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Pajak</span>
                                <span class="font-semibold">Rp0</span>
                            </div>
                        </div>

                        <hr class="my-6 border-gray-200">

                        <div class="flex justify-between text-xl font-bold text-gray-900 mb-6">
                            <span>Total</span>
                            <span class="text-green-600">
                                Rp{{ number_format($items->sum(function ($item) {return $item->quantity * $item->price;}),0,',','.') }}
                            </span>
                        </div>

                        <a href="{{ route('customer.checkout.index') }}"
                            class="block w-full text-center bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-semibold text-lg transition transform hover:scale-105 shadow-lg mb-3">
                            <i class="fas fa-lock mr-2"></i> Checkout
                        </a>

                        <a href="{{ route('customer.dashboard') }}"
                            class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold transition">
                            <i class="fas fa-arrow-left mr-2"></i> Lanjutkan Belanja
                        </a>

                        {{-- Trust Badges --}}
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="space-y-3 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                                    <span>Pembayaran aman</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-truck text-green-600 mr-2"></i>
                                    <span>Gratis ongkir semua pesanan</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-undo text-green-600 mr-2"></i>
                                    <span>Garansi 30 hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

@endsection
