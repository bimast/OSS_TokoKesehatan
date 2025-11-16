@extends('layouts.customer')

@section('title', 'Profile Saya - MediCare')

@php
    $breadcrumbs = [['name' => 'Profile Saya']];
@endphp

@section('content')
    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-user-circle text-green-600 mr-3"></i>
                    Profile Saya
                </h1>
                <p class="text-gray-600 mt-2">Kelola informasi profile Anda</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left Column: Stats --}}
                <div class="lg:col-span-1 space-y-6">
                    {{-- Profile Card --}}
                    <div class="bg-white rounded-xl shadow-md p-6 text-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->username) }}&background=10B981&color=fff&size=128"
                            class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-green-200">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $user->username }}</h2>
                        <p class="text-gray-600 mb-4">{{ $user->email }}</p>
                        <span class="inline-block bg-green-100 text-green-800 px-4 py-1 rounded-full text-sm font-semibold">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    {{-- Stats Cards --}}
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm">Total Pesanan</p>
                                <p class="text-3xl font-bold">{{ $ordersCount }}</p>
                            </div>
                            <i class="fas fa-shopping-bag text-5xl text-green-200 opacity-50"></i>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">Total Belanja</p>
                                <p class="text-2xl font-bold">Rp{{ number_format($totalSpent, 0, ',', '.') }}</p>
                            </div>
                            <i class="fas fa-money-bill-wave text-5xl text-blue-200 opacity-50"></i>
                        </div>
                    </div>

                    <a href="{{ route('customer.orders.index') }}"
                        class="block bg-white rounded-xl shadow-md p-4 hover:shadow-lg transition text-center">
                        <i class="fas fa-history text-green-600 text-2xl mb-2"></i>
                        <p class="text-gray-800 font-semibold">Lihat Riwayat Pesanan</p>
                    </a>
                </div>

                {{-- Right Column: Forms --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Edit Profile --}}
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-edit text-green-600 mr-2"></i>
                            Edit Informasi Profile
                        </h2>

                        <form action="{{ route('customer.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                                        Username <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="username" id="username" required
                                        value="{{ old('username', $user->username) }}"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('username') border-red-500 @enderror">
                                    @error('username')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" required
                                        value="{{ old('email', $user->email) }}"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('email') border-red-500 @enderror">
                                    @error('email')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="contact_no" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="contact_no" id="contact_no" required
                                        value="{{ old('contact_no', $user->contact_no) }}"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('contact_no') border-red-500 @enderror">
                                    @error('contact_no')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                        Alamat
                                    </label>
                                    <textarea name="address" id="address" rows="3"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('address') border-red-500 @enderror">{{ old('address', $user->address) }}</textarea>
                                    @error('address')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center">
                                    <i class="fas fa-save mr-2"></i>
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Change Password --}}
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-lock text-green-600 mr-2"></i>
                            Ubah Password
                        </h2>

                        <form action="{{ route('customer.profile.update-password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="space-y-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                        Password Saat Ini <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="current_password" id="current_password" required
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('current_password') border-red-500 @enderror">
                                    @error('current_password')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                        Password Baru <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password" id="password" required
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('password') border-red-500 @enderror">
                                    <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                                    @error('password')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        required
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-transparent @error('password_confirmation') border-red-500 @enderror">
                                    @error('password_confirmation')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center">
                                    <i class="fas fa-key mr-2"></i>
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
