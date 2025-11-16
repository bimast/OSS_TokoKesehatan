@extends('layouts.customer')

@section('title', 'Dashboard - MediCare')

@php
    $breadcrumbs = [['name' => 'Dashboard']];
@endphp

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-tachometer-alt text-green-600 mr-2"></i>
                Selamat Datang, {{ Auth::user()->username }} 👋
            </h1>
            <p class="text-gray-600">{{ Auth::user()->email }}</p>
        </div>

        {{-- Statistik --}}
        <section class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow-lg rounded-xl p-6 text-center border-l-4 border-green-600">
                <div class="flex justify-center mb-3">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-green-600 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Total Pesanan</h3>
                <p class="text-3xl font-bold text-gray-800">{{ $orders->count() }}</p>
            </div>
            <div class="bg-white shadow-lg rounded-xl p-6 text-center border-l-4 border-green-500">
                <div class="flex justify-center mb-3">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Selesai</h3>
                <p class="text-3xl font-bold text-green-600">{{ $orders->where('status', 'selesai')->count() }}</p>
            </div>
            <div class="bg-white shadow-lg rounded-xl p-6 text-center border-l-4 border-yellow-500">
                <div class="flex justify-center mb-3">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-500 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Pending</h3>
                <p class="text-3xl font-bold text-yellow-500">{{ $orders->where('status', 'pending')->count() }}</p>
            </div>
        </section>

        {{-- Form Tambah Pesanan --}}
        <section class="bg-white shadow-lg rounded-xl p-6 mb-8">
            <h2 class="text-xl font-bold mb-4 text-gray-800">
                <i class="fas fa-plus-circle text-green-600 mr-2"></i>
                Tambah Pesanan Baru
            </h2>
            <form action="{{ route('customer.orders.store') }}" method="POST" class="grid md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label for="product_name" class="block text-gray-700 font-medium mb-2">Nama Produk</label>
                    <input type="text" name="product_name" id="product_name"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        required>
                </div>

                <div>
                    <label for="total_amount" class="block text-gray-700 font-medium mb-2">Total Harga (Rp)</label>
                    <input type="number" name="total_amount" id="total_amount"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        required>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg transition font-semibold shadow-md">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Pesanan
                    </button>
                </div>
            </form>
        </section>

        {{-- Daftar Pesanan --}}
        <section id="orders" class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">
                <i class="fas fa-list text-green-600 mr-2"></i>
                Daftar Pesanan Saya
            </h2>

            @if ($orders->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-500 text-lg">Belum ada pesanan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm">
                        <thead class="bg-green-50">
                            <tr class="text-gray-700">
                                <th class="border border-gray-200 px-4 py-3 text-left font-semibold">#</th>
                                <th class="border border-gray-200 px-4 py-3 text-left font-semibold">Produk</th>
                                <th class="border border-gray-200 px-4 py-3 text-left font-semibold">Total Harga</th>
                                <th class="border border-gray-200 px-4 py-3 text-left font-semibold">Status</th>
                                <th class="border border-gray-200 px-4 py-3 text-left font-semibold">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $index => $order)
                                <tr class="hover:bg-green-50 transition">
                                    <td class="border border-gray-200 px-4 py-3 align-top">{{ $index + 1 }}</td>
                                    <td class="border border-gray-200 px-4 py-3 align-top">
                                        <div class="font-semibold text-gray-800">{{ $order->product_name }}</div>

                                        {{-- Tampilkan daftar item pesanan --}}
                                        @if ($order->items->isNotEmpty())
                                            <ul class="mt-2 text-sm text-gray-600">
                                                @foreach ($order->items as $item)
                                                    <li class="flex justify-between border-t border-gray-200 pt-1">
                                                        <span>Produk #{{ $item->product_id }}</span>
                                                        <span>{{ $item->qty }}x</span>
                                                        <span>Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 align-top font-semibold text-green-600">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 align-top">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold
        {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 align-top text-gray-600">
                                        {{ $order->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
