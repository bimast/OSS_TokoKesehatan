@extends('layouts.customer')

@section('title', 'MediCare - Toko Alat Kesehatan')

@section('content')

    {{-- Hero Section with Background Image --}}
    <section class="relative min-h-[500px] md:min-h-[550px] overflow-hidden shadow-2xl">
        {{-- Background Image with Overlay --}}
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=1920&q=80" alt="Medical Equipment"
                class="w-full h-full object-cover">
            {{-- Stronger Dark Overlay for better text readability --}}
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-green-900/75 to-teal-900/70"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-12 md:py-16">
            <div class="text-white max-w-3xl">
                {{-- Store Badge --}}
                <div
                    class="inline-flex items-center bg-green-600/90 backdrop-blur-md px-4 py-2 rounded-full mb-4 shadow-xl border border-green-400/30">
                    <i class="fas fa-certificate text-yellow-300 mr-2 text-sm drop-shadow-lg"></i>
                    <span class="text-xs font-bold text-white drop-shadow-lg">Toko Alat Kesehatan Terpercaya</span>
                </div>

                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mb-4 animate-fade-in"
                    style="text-shadow: 4px 4px 8px rgba(0,0,0,0.8), 0 0 20px rgba(0,0,0,0.6);">
                    <i class="fas fa-heartbeat mr-2 text-yellow-400 text-2xl md:text-3xl"></i>
                    <span class="text-yellow-300">MediCare</span>
                    <span class="block text-2xl md:text-3xl lg:text-4xl mt-1 text-white font-extrabold">Health
                        Store</span>
                </h1>

                <p class="text-base md:text-lg mb-6 font-semibold leading-relaxed text-yellow-100"
                    style="text-shadow: 3px 3px 6px rgba(0,0,0,0.9), 0 0 15px rgba(0,0,0,0.5);">
                    Solusi Lengkap Kebutuhan Medis & Kesehatan Keluarga Anda
                </p>

                <div class="flex flex-wrap gap-3 mb-8 text-sm md:text-base">
                    <span
                        class="flex items-center bg-green-600/90 backdrop-blur-md px-4 py-2 rounded-full shadow-xl border border-yellow-400/50">
                        <i class="fas fa-check-circle mr-2 text-yellow-300 text-sm drop-shadow-lg"></i>
                        <span class="font-bold text-yellow-50 drop-shadow-md">Produk Berkualitas</span>
                    </span>
                    <span
                        class="flex items-center bg-blue-600/90 backdrop-blur-md px-4 py-2 rounded-full shadow-xl border border-yellow-400/50">
                        <i class="fas fa-shipping-fast mr-2 text-yellow-300 text-sm drop-shadow-lg"></i>
                        <span class="font-bold text-yellow-50 drop-shadow-md">Pengiriman Cepat</span>
                    </span>
                    <span
                        class="flex items-center bg-teal-600/90 backdrop-blur-md px-4 py-2 rounded-full shadow-xl border border-yellow-400/50">
                        <i class="fas fa-shield-alt mr-2 text-yellow-300 text-sm drop-shadow-lg"></i>
                        <span class="font-bold text-yellow-50 drop-shadow-md">Garansi Resmi</span>
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 mb-8">
                    <a href="#products"
                        class="inline-flex items-center justify-center bg-gradient-to-r from-yellow-400 to-yellow-500 text-green-900 px-8 py-3 rounded-full font-bold text-base hover:from-yellow-300 hover:to-yellow-400 transition transform hover:scale-105 shadow-2xl border-2 border-yellow-300">
                        <i class="fas fa-stethoscope mr-2"></i> Lihat Produk
                        <i class="fas fa-arrow-down ml-2 animate-bounce"></i>
                    </a>
                    <a href="tel:021-5551234"
                        class="inline-flex items-center justify-center bg-white/95 backdrop-blur-md text-green-800 border-2 border-yellow-300 px-8 py-3 rounded-full font-bold text-base hover:bg-white transition shadow-2xl">
                        <i class="fas fa-phone mr-2"></i> Hubungi Kami
                    </a>
                </div>

                {{-- Store Info --}}
                <div class="pt-6 border-t-2 border-yellow-300/40">
                    <div class="flex flex-wrap gap-4 text-xs md:text-sm">
                        <div class="flex items-center">
                            <div
                                class="w-10 h-10 bg-yellow-500/90 backdrop-blur-md rounded-full flex items-center justify-center mr-2 shadow-xl border border-yellow-300/70">
                                <i class="fas fa-map-marker-alt text-base text-green-900"></i>
                            </div>
                            <span class="font-bold text-yellow-100 drop-shadow-lg">Jl. Kesehatan No. 123, Jakarta
                                Pusat</span>
                        </div>
                        <div class="flex items-center">
                            <div
                                class="w-10 h-10 bg-yellow-500/90 backdrop-blur-md rounded-full flex items-center justify-center mr-2 shadow-xl border border-yellow-300/70">
                                <i class="fas fa-phone-alt text-base text-green-900"></i>
                            </div>
                            <span class="font-bold text-yellow-100 drop-shadow-lg">021-5551234</span>
                        </div>
                        <div class="flex items-center">
                            <div
                                class="w-10 h-10 bg-yellow-500/90 backdrop-blur-md rounded-full flex items-center justify-center mr-2 shadow-xl border border-yellow-300/70">
                                <i class="fas fa-clock text-base text-green-900"></i>
                            </div>
                            <span class="font-bold text-yellow-100 drop-shadow-lg">Buka: 08:00 - 20:00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
            <span class="font-bold text-yellow-100 drop-shadow-lg">Buka: 08:00 - 20:00 WIB</span>
        </div>
        </div>
        </div>
        </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-12 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-6">
                <div
                    class="text-center p-6 bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl hover:shadow-lg transition">
                    <div
                        class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-certificate text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Produk Original</h3>
                    <p class="text-sm text-gray-600">100% produk asli & bergaransi resmi</p>
                </div>

                <div
                    class="text-center p-6 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-shipping-fast text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Pengiriman Cepat</h3>
                    <p class="text-sm text-gray-600">Gratis ongkir untuk pembelian di atas 200rb</p>
                </div>

                <div
                    class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl hover:shadow-lg transition">
                    <div
                        class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">CS 24/7</h3>
                    <p class="text-sm text-gray-600">Tim support siap membantu kapan saja</p>
                </div>

                <div
                    class="text-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl hover:shadow-lg transition">
                    <div
                        class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-undo-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">Mudah Retur</h3>
                    <p class="text-sm text-gray-600">Kebijakan pengembalian yang fleksibel</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Products Section --}}
    <section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {{-- Category Filter Bar --}}
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-gray-700 font-semibold">
                    <i class="fas fa-filter mr-2"></i>Filter by Category:
                </span>
                <a href="{{ route('home') }}"
                    class="px-4 py-2 rounded-full transition-all duration-200 {{ !request('category') ? 'bg-green-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-th-large mr-1"></i> Semua Produk
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('home', ['category' => $category->id]) }}"
                        class="px-4 py-2 rounded-full transition-all duration-200 {{ request('category') == $category->id ? 'bg-green-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        @if ($category->name == 'Alat Medis')
                            <i class="fas fa-syringe mr-1"></i>
                        @elseif($category->name == 'Alat Terapi')
                            <i class="fas fa-hands-helping mr-1"></i>
                        @elseif($category->name == 'Suplemen & Vitamin')
                            <i class="fas fa-pills mr-1"></i>
                        @elseif($category->name == 'Alat Kebersihan')
                            <i class="fas fa-spray-can mr-1"></i>
                        @elseif($category->name == 'Alat Monitoring')
                            <i class="fas fa-heartbeat mr-1"></i>
                        @else
                            <i class="fas fa-medkit mr-1"></i>
                        @endif
                        {{ $category->name }}
                        <span class="ml-1 text-xs opacity-75">({{ $category->products_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-medkit text-green-600 mr-2"></i>
                @if (request('category') && isset($selectedCategory))
                    {{ $categories->find($selectedCategory)->name ?? 'Produk Alat Kesehatan' }}
                @else
                    Produk Alat Kesehatan Terbaru
                @endif
            </h2>
            <div class="text-gray-600">
                <span class="font-semibold">{{ $products->total() }}</span> produk tersedia
            </div>
        </div>

        {{-- Product Grid --}}
        @if ($products->isEmpty())
            <div class="text-center py-20">
                <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-xl">Produk belum tersedia untuk kategori ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <div
                        class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group">
                        {{-- Product Image --}}
                        <div class="relative overflow-hidden h-64 bg-gray-100">
                            @if ($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-green-100 to-teal-100">
                                    <i class="fas fa-medkit text-gray-300 text-6xl"></i>
                                </div>
                            @endif

                            {{-- Stock Badge --}}
                            @if ($product->stock > 0)
                                <span
                                    class="absolute top-3 right-3 bg-green-500 text-white text-xs px-3 py-1 rounded-full font-semibold">
                                    In Stock
                                </span>
                            @else
                                <span
                                    class="absolute top-3 right-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-semibold">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        {{-- Product Info --}}
                        <div class="p-4">
                            <h3
                                class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                                {{ $product->name }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                {{ $product->description ?? 'No description available' }}
                            </p>

                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl font-bold text-blue-600">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-box mr-1"></i> {{ $product->stock }}
                                </span>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex space-x-2">
                                <a href="{{ route('products.show', $product) }}"
                                    class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg text-center hover:bg-gray-200 transition font-medium">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                                @if ($product->stock > 0)
                                    @auth
                                        <form action="{{ route('customer.chart.add', $product) }}" method="POST"
                                            class="flex-1 add-to-cart-form">
                                            @csrf
                                            <button type="submit"
                                                class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition font-medium">
                                                <i class="fas fa-cart-plus mr-1"></i> Add
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}"
                                            class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg text-center hover:bg-green-700 transition font-medium">
                                            <i class="fas fa-cart-plus mr-1"></i> Add
                                        </a>
                                    @endauth
                                @else
                                    <button disabled
                                        class="flex-1 bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed font-medium">
                                        <i class="fas fa-times mr-1"></i> Unavailable
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Save scroll position before form submit
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('.add-to-cart-form');

            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    sessionStorage.setItem('scrollPosition', window.scrollY);
                });
            });

            // Restore scroll position after page load
            const scrollPosition = sessionStorage.getItem('scrollPosition');
            if (scrollPosition) {
                window.scrollTo(0, parseInt(scrollPosition));
                sessionStorage.removeItem('scrollPosition');
            }
        });
    </script>
@endpush
