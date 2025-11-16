@extends('layouts.customer')

@section('title', 'Produk - MediCare')

@php
    $breadcrumbs = [['name' => 'Produk']];
@endphp

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">
            <i class="fas fa-medkit text-green-600 mr-2"></i>
            Etalase Produk
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <div
                    class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                    @if ($product->image_url)
                        <img src="{{ asset('storage/' . $product->image_url) }}" class="w-full h-48 object-cover"
                            alt="{{ $product->name }}">
                    @else
                        <div
                            class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-green-100 to-teal-100">
                            <i class="fas fa-medkit text-gray-300 text-6xl"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <h2 class="text-lg font-semibold mb-2 text-gray-800 line-clamp-2">{{ $product->name }}</h2>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                        <div class="flex justify-between items-center">
                            <span
                                class="font-bold text-green-600 text-xl">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            <a href="{{ route('customer.products.show', $product) }}"
                                class="text-sm text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition font-medium">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>

    @push('styles')
        <style>
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush
@endsection
