# 🚀 Quick Debug Reference - Checkout

## Debugging Points (Copy & Uncomment)

### 1. Cek Data Form yang Masuk
```php
dd([
    'all_data' => $request->all(),
    'payment_method' => $request->payment_method,
    'bank_name' => $request->bank_name,
    'has_file' => $request->hasFile('payment_proof'),
    'shipping_address' => $request->shipping_address,
    'phone' => $request->phone,
    'notes' => $request->notes,
]);
```
**Lokasi**: Baris ~41 (sebelum validasi)

---

### 2. Cek Data Setelah Validasi
```php
dd('Data setelah validasi:', $validated);
```
**Lokasi**: Baris ~74 (setelah validate())

---

### 3. Cek Cart User
```php
dd([
    'user_id' => $user->id,
    'user_name' => $user->name,
    'cart_exists' => $cart ? 'Yes' : 'No',
    'cart_items_count' => $cart ? $cart->items->count() : 0,
    'cart_total' => $cart ? $cart->total_price : 0,
    'first_item' => $cart && $cart->items->isNotEmpty() ? $cart->items->first() : null,
]);
```
**Lokasi**: Baris ~82 (setelah ambil cart)

---

### 4. Cek File Upload
```php
dd([
    'file_uploaded' => 'Yes',
    'file_name' => $fileName,
    'file_path' => $paymentProofPath,
    'file_size' => $file->getSize(),
    'file_type' => $file->getMimeType(),
]);
```
**Lokasi**: Baris ~120 (dalam if hasFile)

---

### 5. Cek Data Payment
```php
dd([
    'order_id' => $order->id,
    'payment_method' => $validated['payment_method'],
    'bank_name' => $validated['bank_name'] ?? null,
    'payment_proof_path' => $paymentProofPath,
    'status' => $paymentStatus,
    'transaction_ref' => $transactionRef,
    'notes' => $validated['notes'] ?? null,
]);
```
**Lokasi**: Baris ~145 (sebelum Payment::create)

---

### 6. Cek Order Berhasil
```php
dd([
    'success' => true,
    'order_id' => $order->id,
    'order_total' => $order->total_amount,
    'payment_id' => $order->payment->id ?? null,
    'transaction_ref' => $transactionRef,
    'redirect_to' => route('customer.orders.show', $order),
]);
```
**Lokasi**: Baris ~173 (setelah commit)

---

## 📌 Cara Pakai

1. **Buka** `app/Http/Controllers/Customer/CheckoutController.php`
2. **Cari** komentar `// DEBUG:`
3. **Hapus** `//` di depan `dd([...])`
4. **Test** checkout di browser
5. **Lihat** output yang muncul
6. **Tambah** `//` lagi setelah selesai

---

## ⚡ Shortcut

**Cek semua data sekaligus (paling lengkap):**
```php
dd([
    '1_REQUEST' => $request->all(),
    '2_VALIDATED' => $validated,
    '3_USER' => $user->id,
    '4_CART' => $cart,
    '5_FILE' => $request->hasFile('payment_proof'),
]);
```

**Log ke file tanpa stop:**
```php
\Log::info('Checkout Debug', [
    'user' => Auth::id(),
    'data' => $request->all(),
]);
```

Lalu buka: `storage/logs/laravel.log`

---

✅ Semua debug code sudah tersedia di controller
📄 Detail lengkap: `DEBUG-CHECKOUT.md`
