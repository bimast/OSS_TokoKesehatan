# Database Seeders

## UserSeeder

Seeder untuk membuat user sample dengan berbagai role.

### Cara Menjalankan

```bash
# Jalankan seeder individual
php artisan db:seed --class=UserSeeder

# Atau jalankan semua seeder
php artisan db:seed
```

### Data yang Dibuat

UserSeeder akan membuat **12 users** dengan detail sebagai berikut:

#### 1. Admin User

-   **Username**: admin
-   **Email**: admin@example.com
-   **Password**: password123
-   **Role**: admin
-   **City**: Jakarta
-   **Contact**: +62 812 3456 7890

#### 2. Customer Users (7 users)

| Username | Email               | City       | Contact           |
| -------- | ------------------- | ---------- | ----------------- |
| johndoe  | john@example.com    | Jakarta    | +62 813 9876 5432 |
| janedoe  | jane@example.com    | Jakarta    | +62 815 1234 5678 |
| bobsmith | bob@example.com     | Jakarta    | +62 817 5555 6666 |
| alice    | alice@example.com   | Bandung    | +62 822 1111 2222 |
| charlie  | charlie@example.com | Yogyakarta | +62 823 9999 8888 |
| diana    | diana@example.com   | Semarang   | +62 824 5555 4444 |
| edward   | edward@example.com  | Surabaya   | +62 825 6666 7777 |

#### 3. Vendor Users (2 users)

| Username | Email               | City    | Contact           |
| -------- | ------------------- | ------- | ----------------- |
| vendor1  | vendor1@example.com | Jakarta | +62 818 7777 8888 |
| vendor2  | vendor2@example.com | Jakarta | +62 819 4444 3333 |

#### 4. Test Users (2 users - minimal data)

| Username  | Email             | Role     | Notes                    |
| --------- | ----------------- | -------- | ------------------------ |
| testuser1 | test1@example.com | customer | All optional fields null |
| testuser2 | test2@example.com | customer | All optional fields null |

### Login Credentials (Semua menggunakan password yang sama)

**Password untuk semua user**: `password123`

```
Admin Login:
Email: admin@example.com
Password: password123

Customer Login:
Email: john@example.com
Password: password123

Vendor Login:
Email: vendor1@example.com
Password: password123
```

### Field yang Di-seed

Setiap user (kecuali test users) memiliki data lengkap:

-   ✅ username (unique)
-   ✅ email (unique)
-   ✅ password (hashed)
-   ✅ role (admin/customer/vendor)
-   ✅ dob (date of birth)
-   ✅ gender (male/female/other)
-   ✅ address
-   ✅ city
-   ✅ contact_no
-   ✅ paypal_id

### Notes

-   Seeder menggunakan `updateOrCreate()` untuk menghindari duplicate error
-   Jika user sudah ada (berdasarkan email), data akan di-update
-   Password di-hash menggunakan `Hash::make()`
-   Test users dibuat tanpa data optional untuk testing edge cases

### Reset Database & Re-seed

Jika ingin reset database dan seed ulang:

```bash
# PERINGATAN: Ini akan menghapus semua data!
php artisan migrate:fresh --seed
```
