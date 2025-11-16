<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #10B981;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            color: #10B981;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .invoice-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            color: #333;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .info-label {
            display: table-cell;
            width: 150px;
            font-weight: normal;
            color: #666;
        }

        .info-value {
            display: table-cell;
            font-weight: normal;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .products-table thead {
            background-color: #f3f4f6;
        }

        .products-table th {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }

        .products-table td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }

        .products-table th:first-child,
        .products-table td:first-child {
            text-align: center;
            width: 40px;
        }

        .products-table th:nth-child(3),
        .products-table td:nth-child(3) {
            text-align: center;
            width: 70px;
        }

        .products-table th:nth-child(4),
        .products-table td:nth-child(4),
        .products-table th:nth-child(5),
        .products-table td:nth-child(5) {
            text-align: right;
            width: 120px;
        }

        .total-section {
            margin-top: 20px;
            text-align: right;
        }

        .total-row {
            margin-bottom: 5px;
            font-size: 12px;
        }

        .total-row.grand-total {
            font-size: 14px;
            font-weight: bold;
            color: #10B981;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #10B981;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .signature-section {
            margin-top: 40px;
            text-align: right;
        }

        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
            font-size: 11px;
        }

        .payment-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #10B981;
        }

        .payment-info h3 {
            font-size: 13px;
            margin-bottom: 10px;
            color: #10B981;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
    </style>
</head>

<body>
    {{-- Header --}}
    <div class="header">
        <h1>Toko Alat Kesehatan</h1>
        <p>MediCare Health Store</p>
        <p>Jl. Kesehatan No. 123, Jakarta Pusat | Telp: 021-5551234 | Email: info@medicare.id</p>
    </div>

    {{-- Invoice Title --}}
    <div class="invoice-title">
        Laporan Belanja Anda
    </div>

    {{-- Customer & Order Info --}}
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">User ID</span>
            <span class="info-value">: {{ $order->user->username ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-value">: {{ $order->user->username ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Alamat</span>
            <span class="info-value">: {{ $order->shipping_address ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">No HP</span>
            <span class="info-value">: {{ $order->phone ?? 'N/A' }}</span>
        </div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Tanggal</span>
            <span class="info-value">: {{ $order->created_at->format('d-m-Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">ID Paypal</span>
            <span class="info-value">: {{ $order->payment->transaction_ref ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Nama Bank</span>
            <span class="info-value">: {{ $order->payment->bank_name ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Cara Bayar</span>
            <span class="info-value">:
                @if ($order->payment->payment_method === 'onsite')
                    Onsite Payment
                @elseif($order->payment->payment_method === 'mbanking')
                    Mobile Banking
                @elseif($order->payment->payment_method === 'paypal')
                    PayPal
                @else
                    {{ ucfirst($order->payment->payment_method ?? '-') }}
                @endif
            </span>
        </div>
    </div>

    {{-- Products Table --}}
    <table class="products-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk dengan IDnya</th>
                <th>Jumlah</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}.</td>
                    <td>{{ $item->product->name ?? 'Produk #' . $item->product_id }}</td>
                    <td style="text-align: center;">{{ $item->qty }}</td>
                    <td style="text-align: right;">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Total --}}
    <div class="total-section">
        <div class="total-row grand-total">
            Total belanja (termasuk pajak): Rp. {{ number_format($order->total_amount, 0, ',', '.') }}
        </div>
    </div>

    {{-- Signature --}}
    <div class="signature-section">
        <div class="signature-box">
            <div style="font-weight: bold; margin-bottom: 10px;">TANDATANGAN TOKO</div>
            @if (file_exists(public_path('images/signatures/store-signature.png')))
                <img src="{{ public_path('images/signatures/store-signature.png') }}" alt="Signature"
                    style="max-width: 200px; height: auto; margin: 10px 0;">
            @else
                <div style="height: 60px;"></div>
            @endif
            <div class="signature-line">
                ( Billy Suranto )
            </div>
            <div style="font-size: 10px; color: #666; margin-top: 5px;">
                Pemilik Toko MediCare
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda berbelanja di MediCare Health Store</p>
        <p>Dokumen ini dibuat secara otomatis dan sah tanpa tanda tangan basah</p>
        <p>&copy; {{ date('Y') }} MediCare Health Store. Hak Cipta Dilindungi.</p>
    </div>
</body>

</html>
