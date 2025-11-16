<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSS Starter - Beranda</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-900">
    <div class="flex flex-col items-center justify-center min-h-screen">
        <h1 class="text-4xl font-bold mb-4">Selamat Datang di OSS Starter</h1>
        <p class="mb-6 text-gray-700 text-center">Platform ini dirancang untuk mengelola sistem OSS secara efisien.</p>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg">Ke Dashboard
                    Admin</a>
            @elseif(auth()->user()->role === 'customer')
                <a href="{{ route('customer.dashboard') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg">Ke
                    Dashboard Customer</a>
            @endif
        @else
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg">Masuk</a>
                <a href="{{ route('register') }}" class="px-6 py-3 bg-gray-800 text-white rounded-lg">Daftar</a>
            </div>
        @endauth
    </div>
</body>

</html>
