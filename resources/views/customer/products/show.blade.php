@extends('layouts.customer')

@section('title', $product->name . ' - MediCare')

@php
    $breadcrumbs = [['name' => 'Produk', 'url' => route('customer.dashboard')], ['name' => $product->name]];
@endphp

@section('content')

    {{-- Product Detail --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-2 gap-12">
            {{-- Product Image --}}
            <div>
                <div class="sticky top-24">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        @if ($product->image_url)
                            <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                                class="w-full h-96 object-cover">
                        @else
                            <div
                                class="w-full h-96 flex items-center justify-center bg-gradient-to-br from-green-100 to-teal-100">
                                <i class="fas fa-medkit text-gray-300 text-9xl"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnail Gallery --}}
                    <div class="grid grid-cols-4 gap-4 mt-4">
                        @for ($i = 1; $i <= 4; $i++)
                            <div
                                class="bg-white rounded-lg overflow-hidden border-2 border-gray-200 hover:border-blue-500 cursor-pointer transition h-20">
                                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                    <i class="fas fa-image text-gray-300"></i>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Product Info --}}
            <div>
                <div class="mb-4">
                    @if ($product->stock > 0)
                        <span class="inline-block bg-green-100 text-green-700 text-sm px-4 py-1 rounded-full font-semibold">
                            <i class="fas fa-check-circle mr-1"></i> In Stock
                        </span>
                    @else
                        <span class="inline-block bg-red-100 text-red-700 text-sm px-4 py-1 rounded-full font-semibold">
                            <i class="fas fa-times-circle mr-1"></i> Out of Stock
                        </span>
                    @endif
                </div>

                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    {{ $product->name }}
                </h1>

                <div class="flex items-center mb-6">
                    <div class="flex text-yellow-400 text-lg mr-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-gray-600">(4.5 / 5) · 128 reviews</span>
                </div>

                <div class="mb-8">
                    <div class="flex items-baseline space-x-3">
                        <span class="text-5xl font-bold text-green-600">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="text-gray-500 mt-2">Termasuk semua pajak</p>
                </div>

                <div class="prose max-w-none mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                    </p>
                </div>

                {{-- Product Details --}}
                <div class="bg-green-50 rounded-xl p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Produk</h3>
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Kategori</dt>
                            <dd class="text-gray-900 font-medium">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Stok Tersedia</dt>
                            <dd class="text-gray-900 font-medium">{{ $product->stock }} unit</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Toko</dt>
                            <dd class="text-gray-900 font-medium">
                                {{ $product->shop->name ?? 'N/A' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">SKU</dt>
                            <dd class="text-gray-900 font-medium">#{{ $product->id }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Quantity Selector --}}
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Jumlah</label>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden">
                            <button onclick="decrementQty()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="qty" value="1" min="1" max="{{ $product->stock }}"
                                class="w-20 text-center border-none focus:outline-none text-lg font-semibold">
                            <button onclick="incrementQty()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <span class="text-gray-500">{{ $product->stock }} tersedia</span>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex space-x-4 mb-8">
                    @if ($product->stock > 0)
                        @auth
                            <form action="{{ route('customer.chart.add', $product) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white py-4 px-8 rounded-xl font-semibold text-lg transition transform hover:scale-105 shadow-lg">
                                    <i class="fas fa-shopping-cart mr-2"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="flex-1">
                                <button type="button"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white py-4 px-8 rounded-xl font-semibold text-lg transition transform hover:scale-105 shadow-lg">
                                    <i class="fas fa-shopping-cart mr-2"></i> Login untuk Membeli
                                </button>
                            </a>
                        @endauth
                    @else
                        <button disabled
                            class="flex-1 bg-gray-300 text-gray-500 py-4 px-8 rounded-xl font-semibold text-lg cursor-not-allowed">
                            <i class="fas fa-times-circle mr-2"></i> Stok Habis
                        </button>
                    @endif
                </div>

                {{-- Additional Info --}}
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div class="bg-green-50 rounded-lg p-4">
                        <i class="fas fa-truck text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-700 font-medium">Gratis Ongkir</p>
                    </div>
                    <div class="bg-teal-50 rounded-lg p-4">
                        <i class="fas fa-shield-alt text-teal-600 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-700 font-medium">Pembayaran Aman</p>
                    </div>
                    <div class="bg-emerald-50 rounded-lg p-4">
                        <i class="fas fa-undo text-emerald-600 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-700 font-medium">Mudah Retur</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        function incrementQty() {
            const input = document.getElementById('qty');
            const max = parseInt(input.max);
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decrementQty() {
            const input = document.getElementById('qty');
            const current = parseInt(input.value);
            if (current > 1) {
                input.value = current - 1;
            }
        }
    </script>
@endpush
