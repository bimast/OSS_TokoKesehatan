@extends('layouts.admin')

@section('title', 'Detail Order #' . $order->id)

@section('content')
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}"
            class="text-green-600 hover:text-green-700 font-medium inline-flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Orders
        </a>
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Order #{{ $order->id }}</h1>
                <p class="text-gray-600 mt-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column - Order Details --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Status --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-green-600 mr-2"></i>
                    Status Pesanan
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Status Order</p>
                        <span
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                            {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order->status === 'paid' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $order->status === 'shipped' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            <i
                                class="fas {{ $order->status === 'pending' ? 'fa-clock' : '' }} 
                                {{ $order->status === 'paid' ? 'fa-credit-card' : '' }} 
                                {{ $order->status === 'shipped' ? 'fa-shipping-fast' : '' }} 
                                {{ $order->status === 'cancelled' ? 'fa-times-circle' : '' }} mr-2"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    @if ($order->payment)
                        <div>
                            <p class="text-sm text-gray-600 mb-2">Status Payment</p>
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

                {{-- Update Status Form --}}
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mt-6">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Ubah Status Order
                            </label>
                            <select name="status" id="status"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped
                                </option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                        </div>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            <i class="fas fa-save mr-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>

            {{-- Payment Information --}}
            @if ($order->payment)
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-credit-card text-green-600 mr-2"></i>
                        Informasi Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Metode Pembayaran</p>
                            <p class="font-semibold text-gray-800 mt-1 flex items-center">
                                @if ($order->payment->payment_method === 'onsite')
                                    <i class="fas fa-store text-green-600 mr-2"></i>
                                    Bayar di Toko (Onsite)
                                @elseif($order->payment->payment_method === 'mbanking')
                                    <i class="fas fa-university text-blue-600 mr-2"></i>
                                    Transfer mBanking
                                @elseif($order->payment->payment_method === 'paypal')
                                    <i class="fab fa-paypal text-blue-500 mr-2"></i>
                                    PayPal
                                @endif
                            </p>
                        </div>

                        @if ($order->payment->bank_name)
                            <div>
                                <p class="text-sm text-gray-600">Nama Bank</p>
                                <p class="font-semibold text-gray-800 mt-1">{{ $order->payment->bank_name }}</p>
                            </div>
                        @endif

                        <div>
                            <p class="text-sm text-gray-600">Referensi Transaksi</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $order->payment->transaction_ref }}</p>
                        </div>

                        @if ($order->payment->paid_at)
                            <div>
                                <p class="text-sm text-gray-600">Waktu Pembayaran</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $order->payment->paid_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        @endif

                        @if ($order->payment->payment_proof)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600 mb-2">Bukti Pembayaran</p>
                                <a href="{{ asset('storage/' . $order->payment->payment_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->payment->payment_proof) }}"
                                        alt="Bukti Pembayaran"
                                        class="max-w-sm rounded-lg border border-gray-300 hover:shadow-lg transition">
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
                </div>
            @endif

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-md p-6">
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
                                    <p class="text-sm text-gray-600">
                                        {{ $item->qty }} x Rp{{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            <p class="font-bold text-gray-800">
                                Rp{{ number_format($item->qty * $item->price, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="mt-6 pt-4 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-800">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-green-600">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column - Customer Info --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Customer Info --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user text-green-600 mr-2"></i>
                    Informasi Customer
                </h2>
                <div class="text-center mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->username) }}&background=10B981&color=fff&size=128"
                        class="w-24 h-24 rounded-full mx-auto mb-3 border-4 border-green-200">
                    <p class="font-bold text-gray-800 text-lg">{{ $order->user->username }}</p>
                    <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
                </div>

                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-600 uppercase font-semibold">No. Telepon</p>
                        <p class="text-gray-800">{{ $order->phone ?? ($order->user->contact_no ?? '-') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 uppercase font-semibold">Alamat Pengiriman</p>
                        <p class="text-gray-800">{{ $order->shipping_address ?? ($order->user->address ?? '-') }}</p>
                    </div>
                </div>
            </div>

            {{-- Shop Info --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-store text-green-600 mr-2"></i>
                    Informasi Toko
                </h2>
                <div>
                    <p class="font-bold text-gray-800 text-lg">{{ $order->shop->name ?? 'N/A' }}</p>
                    @if ($order->shop)
                        <p class="text-sm text-gray-600 mt-2">{{ $order->shop->address ?? '-' }}</p>
                    @endif
                </div>
            </div>

            {{-- Order Timeline --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history text-green-600 mr-2"></i>
                    Timeline
                </h2>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Order Dibuat</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    @if ($order->payment && $order->payment->paid_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-credit-card text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Pembayaran Diterima</p>
                                <p class="text-xs text-gray-500">{{ $order->payment->paid_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($order->updated_at != $order->created_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-sync text-gray-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Terakhir Diupdate</p>
                                <p class="text-xs text-gray-500">{{ $order->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
