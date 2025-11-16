@extends('layouts.customer')

@section('title', 'Checkout - MediCare')

@php
    $breadcrumbs = [['name' => 'Keranjang', 'url' => route('customer.cart.index')], ['name' => 'Checkout']];
@endphp

@section('content')
    {{-- Main Content --}}
    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-shopping-bag text-green-600 mr-3"></i>
                            Checkout
                        </h1>
                        <p class="text-gray-600 mt-2">Lengkapi informasi pembayaran Anda</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('customer.checkout.process') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {{-- Left Column: Forms --}}
                    <div class="lg:col-span-2 space-y-6">
                        {{-- Shipping Information --}}
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-shipping-fast text-green-600 mr-2"></i>
                                Informasi Pengiriman
                            </h2>

                            <div class="space-y-4">
                                <div>
                                    <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">
                                        Alamat Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="shipping_address" id="shipping_address" rows="3" required
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('shipping_address') border-red-500 @enderror">{{ old('shipping_address', Auth::user()->address) }}</textarea>
                                    @error('shipping_address')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="phone" id="phone" required
                                        value="{{ old('phone', Auth::user()->contact_no) }}"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                                    @error('phone')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Payment Method --}}
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-credit-card text-green-600 mr-2"></i>
                                Metode Pembayaran
                            </h2>

                            <div class="space-y-4">
                                {{-- Demo Mode Alert --}}
                                {{-- <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-green-500 mt-1 mr-3"></i>
                                        <div>
                                            <p class="text-sm font-semibold text-green-800">Mode Demo - Auto Success</p>
                                            <p class="text-sm text-green-700">Semua metode pembayaran akan langsung
                                                berhasil
                                                tanpa verifikasi. Cocok untuk testing.</p>
                                        </div>
                                    </div>
                                </div> --}}

                                {{-- Onsite Payment --}}
                                <label
                                    class="relative flex items-center p-4 bg-gray-50 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                                    <input type="radio" name="payment_method" value="onsite" required
                                        class="w-5 h-5 text-green-600" onchange="togglePaymentFields('onsite')">
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fas fa-store text-2xl text-green-600 mr-3"></i>
                                                <div>
                                                    <p class="font-bold text-gray-800">Bayar di Toko (Onsite)</p>
                                                    <p class="text-sm text-gray-600">Bayar langsung saat pengambilan
                                                        barang
                                                        di toko</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                {{-- mBanking Payment --}}
                                <label
                                    class="relative flex items-center p-4 bg-gray-50 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                                    <input type="radio" name="payment_method" value="mbanking" required
                                        class="w-5 h-5 text-green-600" onchange="togglePaymentFields('mbanking')">
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fas fa-university text-2xl text-blue-600 mr-3"></i>
                                                <div>
                                                    <p class="font-bold text-gray-800">Transfer mBanking</p>
                                                    <p class="text-sm text-gray-600">Transfer melalui internet banking
                                                        atau
                                                        ATM</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                {{-- PayPal Payment --}}
                                <label
                                    class="relative flex items-center p-4 bg-gray-50 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                                    <input type="radio" name="payment_method" value="paypal" required
                                        class="w-5 h-5 text-green-600" onchange="togglePaymentFields('paypal')">
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fab fa-paypal text-2xl text-blue-500 mr-3"></i>
                                                <div>
                                                    <p class="font-bold text-gray-800">PayPal</p>
                                                    <p class="text-sm text-gray-600">Bayar dengan akun PayPal Anda</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                @error('payment_method')
                                    <p class="text-red-500 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- mBanking Fields --}}
                            <div id="mbanking-fields" class="mt-6 space-y-4 hidden">
                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                    {{-- <p class="text-sm font-semibold text-blue-800 mb-2">
                                        <i class="fas fa-info-circle mr-1"></i> Informasi (Opsional - Demo Mode)
                                    </p>
                                    <p class="text-sm text-blue-700">Dalam mode demo, Anda bisa melewati upload bukti
                                        transfer.</p> --}}
                                    <p class="text-sm text-blue-700 mt-1">Bank BCA: 1234567890 a.n. MediCare Store</p>
                                </div>

                                <div>
                                    <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Bank <span class="text-gray-400">(Opsional)</span>
                                    </label>
                                    <select name="bank_name" id="bank_name"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        <option value="">Pilih Bank</option>
                                        <option value="BCA">BCA</option>
                                        <option value="Mandiri">Mandiri</option>
                                        <option value="BNI">BNI</option>
                                        <option value="BRI">BRI</option>
                                        <option value="CIMB Niaga">CIMB Niaga</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    @error('bank_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-1">
                                        Bukti Transfer <span class="text-gray-400">(Opsional)</span>
                                    </label>
                                    <input type="file" name="payment_proof" id="payment_proof" accept="image/*,.pdf"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        onchange="previewProof(event)">
                                    <p class="text-xs text-gray-500 mt-1">Upload foto/scan bukti transfer (JPG, PNG,
                                        atau
                                        PDF,
                                        max 2MB) - Opsional untuk demo</p>
                                    @error('payment_proof')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror

                                    <div id="proof-preview" class="mt-3 hidden">
                                        <p class="text-sm text-gray-600 mb-2">Preview:</p>
                                        <img id="proof-img" src="" alt="Preview"
                                            class="max-w-xs rounded-lg border border-gray-300">
                                    </div>
                                </div>
                            </div>

                            {{-- PayPal Fields --}}
                            <div id="paypal-fields" class="mt-6 hidden">
                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                    <p class="text-sm font-semibold text-blue-800 mb-2">
                                        <i class="fab fa-paypal mr-2"></i>
                                        Pembayaran PayPal (Demo Mode)
                                    </p>
                                    <p class="text-sm text-blue-700">Dalam mode demo, pembayaran akan langsung berhasil
                                        tanpa redirect ke PayPal.</p>
                                    <p class="text-sm text-blue-700 mt-2">Email PayPal Store: payments@medicare.com</p>
                                </div>
                            </div>

                            {{-- Notes --}}
                            <div class="mt-6">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                    Catatan (Opsional)
                                </label>
                                <textarea name="notes" id="notes" rows="3"
                                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    placeholder="Tambahkan catatan untuk pesanan Anda...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Order Summary --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Pesanan</h2>

                            <div class="space-y-3 mb-4">
                                @foreach ($cart->items as $item)
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-800">{{ $item->product->name }}
                                            </p>
                                            <p class="text-xs text-gray-500">{{ $item->quantity }} x
                                                Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                        <p class="text-sm font-bold text-gray-800">
                                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t pt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span
                                        class="font-medium">Rp{{ number_format($cart->total_price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Ongkos Kirim</span>
                                    <span class="font-medium text-green-600">Gratis</span>
                                </div>
                                <div class="border-t pt-2 flex justify-between">
                                    <span class="text-lg font-bold text-gray-800">Total</span>
                                    <span class="text-lg font-bold text-green-600">
                                        Rp{{ number_format($cart->total_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Beli Sekarang
                            </button>

                            <a href="{{ route('customer.cart.index') }}"
                                class="block w-full mt-3 text-center text-gray-600 hover:text-gray-800 py-2">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali ke Keranjang
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePaymentFields(method) {
                // Hide all payment-specific fields
                document.getElementById('mbanking-fields').classList.add('hidden');
                document.getElementById('paypal-fields').classList.add('hidden');

                // DUMMY PAYMENT MODE - Semua field opsional (tidak ada required)
                // Show specific fields based on method
                if (method === 'mbanking') {
                    document.getElementById('mbanking-fields').classList.remove('hidden');
                    // Tidak set required karena mode demo
                } else if (method === 'paypal') {
                    document.getElementById('paypal-fields').classList.remove('hidden');
                }
            }

            function previewProof(event) {
                const input = event.target;
                const preview = document.getElementById('proof-img');
                const previewContainer = document.getElementById('proof-preview');

                if (input.files && input.files[0]) {
                    const file = input.files[0];

                    // Check if it's an image
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            previewContainer.classList.remove('hidden');
                        };

                        reader.readAsDataURL(file);
                    } else {
                        previewContainer.classList.add('hidden');
                    }
                } else {
                    previewContainer.classList.add('hidden');
                }
            }
        </script>
    @endpush
@endsection
