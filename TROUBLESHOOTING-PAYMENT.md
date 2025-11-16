# 🔧 Troubleshooting Pembayaran - MediCare

## ❌ Problem: Pembayaran Tidak Berhasil

### Kemungkinan Penyebab & Solusi

---

## 🐛 Issue #1: View Cache Problem
**Error**: `Cannot end a section without first starting one`

**Penyebab**: 
- View cache masih menyimpan template lama
- Perubahan dari `@extends` ke standalone HTML belum ter-reload

**Solusi**:
```bash
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

**Status**: ✅ **FIXED**

---

## 🐛 Issue #2: DUMMY_PAYMENT_ENABLED Tidak Ter-load

**Error**: Pembayaran tetap pending padahal seharusnya auto-approve

**Penyebab**:
- .env belum di-reload
- Config cache masih pakai nilai lama

**Solusi**:
```bash
php artisan config:clear
php artisan cache:clear

# Restart server Laravel
# Tekan Ctrl+C di terminal server
php artisan serve
```

**Verifikasi**:
```php
// Test di tinker
php artisan tinker
>>> env('DUMMY_PAYMENT_ENABLED')
=> true  // Harus true
```

---

## 🐛 Issue #3: Payment Method Validation Error

**Error**: `The payment_method field is required`

**Penyebab**:
- Radio button tidak terselect
- JavaScript tidak jalan
- Form tidak submit dengan benar

**Solusi**:
1. Buka browser console (F12)
2. Check JavaScript errors
3. Pastikan salah satu payment method dipilih
4. Clear browser cache: `Ctrl+Shift+Del`

---

## 🐛 Issue #4: Shipping Info Tidak Masuk DB

**Error**: `Column 'shipping_address' doesn't exist`

**Penyebab**:
- Migration belum dijalankan
- Table orders belum update

**Solusi**:
```bash
# Check migration status
php artisan migrate:status

# Run migration
php artisan migrate

# Verifikasi kolom
php artisan tinker
>>> \Schema::hasColumn('orders', 'shipping_address')
=> true
```

---

## 🐛 Issue #5: Stock Tidak Berkurang

**Penyebab**:
- Transaction rollback karena error
- Product tidak punya stock

**Solusi**:
1. Check log error:
```bash
Get-Content storage/logs/laravel.log -Tail 50
```

2. Verifikasi product stock:
```sql
SELECT id, name, stock FROM products;
```

3. Tambah stock jika perlu:
```sql
UPDATE products SET stock = 100 WHERE id = 1;
```

---

## 🐛 Issue #6: File Upload Gagal (mBanking)

**Error**: `The payment proof field is required`

**Penyebab**:
- Form tidak pakai `enctype="multipart/form-data"`
- File size terlalu besar (> 2MB)
- Format file tidak didukung

**Solusi**:

1. **Check form tag** di `checkout/index.blade.php`:
```blade
<form action="{{ route('customer.checkout.process') }}" 
      method="POST" 
      enctype="multipart/form-data">  <!-- HARUS ADA INI -->
```

2. **Kompres image** jika terlalu besar
3. **Gunakan format**: JPG, PNG, atau PDF

---

## 🧪 Debug Step-by-Step

### Step 1: Aktifkan Debug di Controller

Edit `app/Http/Controllers/Customer/CheckoutController.php` line 41:
```php
// Uncomment ini:
dd([
    'all_data' => $request->all(),
    'payment_method' => $request->payment_method,
    'bank_name' => $request->bank_name,
    'has_file' => $request->hasFile('payment_proof'),
    'shipping_address' => $request->shipping_address,
    'phone' => $request->phone,
]);
```

Klik "Proses Pembayaran" dan lihat output.

**Expected Output**:
```php
array:7 [
  "all_data" => array:6 [
    "_token" => "abc123..."
    "shipping_address" => "Jl. Sudirman No. 123"
    "phone" => "081234567890"
    "payment_method" => "mbanking"
    "bank_name" => "BCA"
    "notes" => "Test"
  ]
  "payment_method" => "mbanking"
  "bank_name" => "BCA"
  "has_file" => true  // HARUS true jika upload file
  "shipping_address" => "Jl. Sudirman No. 123"
  "phone" => "081234567890"
]
```

### Step 2: Check Validation

Jika data masuk tapi validation fail:
```php
// Line 74
dd('Data setelah validasi:', $validated);
```

### Step 3: Check Cart

Jika validation pass tapi cart kosong:
```php
// Line 82
dd([
    'cart_exists' => $cart ? 'Yes' : 'No',
    'cart_items_count' => $cart ? $cart->items->count() : 0,
    'cart_total' => $cart ? $cart->total_price : 0,
]);
```

### Step 4: Check Order Creation

```php
// Line 103
dd([
    'order_created' => $order->id,
    'shipping' => $order->shipping_address,
    'phone' => $order->phone,
]);
```

### Step 5: Check Payment Creation

```php
// Line 150
dd([
    'payment_status' => $paymentStatus,
    'transaction_ref' => $transactionRef,
    'paid_at' => $paidAt,
    'dummy_enabled' => env('DUMMY_PAYMENT_ENABLED'),
]);
```

---

## 🔍 Database Verification

### Check Last Order
```sql
SELECT * FROM orders 
ORDER BY id DESC 
LIMIT 1;
```

**Expected**:
```
id: 42
status: paid  (jika mbanking/paypal)
shipping_address: "Jl. Sudirman..."
phone: "0812..."
```

### Check Last Payment
```sql
SELECT * FROM payments 
ORDER BY id DESC 
LIMIT 1;
```

**Expected for mBanking/PayPal**:
```
status: success
paid_at: 2025-11-09 16:45:23  (NOT NULL)
```

**Expected for Onsite**:
```
status: pending
paid_at: NULL
```

---

## 🌐 Browser Console Errors

### Common JavaScript Errors:

**Error 1**: `togglePaymentFields is not defined`
- **Cause**: JavaScript tidak load
- **Fix**: Hard reload browser `Ctrl+Shift+R`

**Error 2**: `previewProof is not defined`
- **Cause**: Function typo atau tidak ada
- **Fix**: Check line 370+ di checkout/index.blade.php

**Error 3**: `Uncaught ReferenceError: $ is not defined`
- **Cause**: jQuery tidak dipakai (normal, kita pakai vanilla JS)
- **Fix**: Ignore, not an issue

---

## 🚨 Emergency Fixes

### Fix 1: Reset Everything
```bash
# Stop server (Ctrl+C)
php artisan view:clear
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Restart server
php artisan serve
```

### Fix 2: Check .env
```env
DUMMY_PAYMENT_ENABLED=true  # Pastikan true
DB_CONNECTION=mysql         # Pastikan benar
DB_DATABASE=oss_db          # Pastikan benar
```

### Fix 3: Re-run Migration
```bash
php artisan migrate:fresh --seed
# WARNING: Ini akan hapus semua data!
```

### Fix 4: Clear Browser Data
1. Buka browser
2. Tekan `Ctrl+Shift+Del`
3. Clear cache & cookies
4. Reload halaman `Ctrl+F5`

---

## ✅ Verification Checklist

Sebelum test checkout, pastikan:

- [ ] Migration sudah run: `php artisan migrate:status`
- [ ] .env DUMMY_PAYMENT_ENABLED=true
- [ ] Cache sudah clear
- [ ] Browser cache sudah clear
- [ ] Product punya stock > 0
- [ ] User sudah login
- [ ] Cart ada isinya (minimal 1 item)
- [ ] Server Laravel running: `php artisan serve`

---

## 🎯 Testing Scenarios

### ✅ Scenario 1: Happy Path (mBanking)
1. Login sebagai customer
2. Add product dengan stock > 0
3. Buka cart
4. Klik checkout
5. Isi shipping info
6. Pilih "Transfer mBanking"
7. Pilih bank: BCA
8. Upload image (< 2MB)
9. Klik "Proses Pembayaran"

**Expected**:
- Redirect ke order detail
- Status payment: SUCCESS (green)
- Status order: PAID (blue)
- Big check icon with pulse
- Message: "✅ Pembayaran berhasil!"

### ✅ Scenario 2: Onsite Payment
1-6. Same as above
7. Pilih "Bayar di Toko (Onsite)"
8. Klik "Proses Pembayaran"

**Expected**:
- Status payment: PENDING (yellow)
- Status order: PENDING (yellow)
- Message: "📍 Silakan datang ke toko..."

---

## 📞 Get Help

Jika masih error setelah semua fix di atas:

1. **Check Log**:
```bash
Get-Content storage/logs/laravel.log -Tail 100
```

2. **Enable Debug Mode** di CheckoutController
3. **Screenshot error** dan cek di log
4. **Share error message** untuk analisa lebih lanjut

---

## 🎉 Common Solutions Summary

| Problem | Quick Fix |
|---------|-----------|
| View cache | `php artisan view:clear` |
| Config not loaded | `php artisan config:clear` |
| Payment pending | Check DUMMY_PAYMENT_ENABLED |
| Validation fails | Check form fields & JS |
| File upload fails | Check enctype="multipart/form-data" |
| Cart empty | Add product first |
| Stock not reduced | Check migration & transaction |

---

**Last Updated**: November 9, 2025
**Status**: All issues documented & fixed ✅
