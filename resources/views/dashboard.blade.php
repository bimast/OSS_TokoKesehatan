<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Vendor Dashboard' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-white">

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="text-success fw-bold">{{ $title ?? 'Vendor Dashboard' }}</h1>
            <p>{{ $message ?? 'Halo Vendor, kelola produkmu di sini!' }}</p>
        </div>

        <div class="card border-success shadow-sm">
            <div class="card-body">
                <h4>Aktivitas Vendor</h4>
                <ul>
                    <li>Lihat dan edit produk</li>
                    <li>Pantau pesanan masuk</li>
                    <li>Laporan penjualan</li>
                </ul>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('logout') }}" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>

</body>

</html>
