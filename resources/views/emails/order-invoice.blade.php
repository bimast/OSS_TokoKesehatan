<x-mail::message>
    # Invoice Pembelian Anda

    Halo **{{ $order->user->username }}**,

    Terima kasih telah berbelanja di **MediCare Health Store**!

    Pesanan Anda telah berhasil diproses. Berikut adalah detail pesanan Anda:

    ## Detail Pesanan

    - **Order ID:** #{{ $order->id }}
    - **Tanggal:** {{ $order->created_at->format('d F Y, H:i') }}
    - **Total Pembayaran:** Rp {{ number_format($order->total_amount, 0, ',', '.') }}
    - **Status:** {{ ucfirst($order->status) }}

    ## Produk yang Dibeli

    @foreach ($order->items as $item)
        - {{ $item->product->name ?? 'Produk #' . $item->product_id }} ({{ $item->qty }}x) - Rp
        {{ number_format($item->price, 0, ',', '.') }}
    @endforeach

    ---

    Invoice lengkap dalam format PDF telah dilampirkan pada email ini. Silakan simpan sebagai bukti pembelian Anda.

    <x-mail::button :url="route('customer.orders.show', $order->id)" color="success">
        Lihat Detail Pesanan
    </x-mail::button>

    Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami di **021-5551234** atau email
    **info@medicare.id**.

    Terima kasih,<br>
    **{{ config('app.name') }} - MediCare Health Store**

    ---

    <small style="color: #666;">
        Email ini dikirim secara otomatis. Mohon tidak membalas email ini.
    </small>
</x-mail::message>
