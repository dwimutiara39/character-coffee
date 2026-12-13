# Task 1: Sistem Autentikasi & Manajemen Pengguna (RBAC)

## 1. Tujuan
Menyesuaikan sistem autentikasi dan manajemen pengguna (*User Management*) yang sudah ada pada aplikasi Laravel agar selaras dengan spesifikasi pada `PRD.md`, khususnya terkait peran pengguna (`admin`, `cashier`, `barista`), struktur tabel `users`, data *dummy* melalui *Seeder*, serta logika CRUD pada modul pengguna.

> **Catatan Kepatuhan Arsitektur:**
> Wajib mengikuti *coding style*, pola arsitektur, struktur validasi, dan konvensi penamaan yang sudah ada pada `app/Models/User.php`, `app/Http/Controllers/UserController.php`, `app/Http/Controllers/LoginController.php`, dan `database/seeders/UserSeeder.php`. **Dilarang** membuat pola baru yang tidak konsisten.

---

## 2. Ruang Lingkup Perubahan

### 2.1 Struktur Basis Data (Migration)
Menyesuaikan tabel `users` agar sesuai dengan kebutuhan `PRD.md`:
- Memastikan kolom `role` menggunakan tipe `enum('admin', 'cashier', 'barista')` dengan nilai *default* `'cashier'` (atau menyesuaikan kolom `role` yang sudah ada).
- Menambahkan kolom `is_active` (`boolean`, *default* `true`) untuk menonaktifkan akun staf tanpa menghapus histori transaksi.

### 2.2 Model (`app/Models/User.php`)
- Menambahkan `role` dan `is_active` ke dalam `$fillable` dan `$casts` (sesuai konvensi model yang ada).
- Menambahkan *helper method* ringan jika diperlukan (misal `isAdmin()`, `isCashier()`, `isBarista()`) tanpa mengubah struktur dasar model.

### 2.3 Seeder (`database/seeders/UserSeeder.php`)
Membuat/memperbarui data *dummy* untuk setiap *role* agar visualisasi dan pengujian berjalan langsung:
- **Admin:** `admin@charactercoffee.com` (role: `admin`, `is_active: true`)
- **Cashier:** `cashier@charactercoffee.com` (role: `cashier`, `is_active: true`)
- **Barista:** `barista@charactercoffee.com` (role: `barista`, `is_active: true`)

### 2.4 Logika CRUD & Autentikasi (`UserController` & `LoginController`)
- **Create & Update:** Memvalidasi input `role` (`in:admin,cashier,barista`) dan `is_active` (`boolean`) mengikuti gaya validasi yang sudah ada di `UserController`.
- **Read:** Menampilkan daftar pengguna beserta *role* dan status aktifnya.
- **Delete:** Memastikan penghapusan/penonaktifan pengguna tidak merusak integritas data *orders* di masa mendatang.
- **Login:** Memastikan hanya pengguna dengan `is_active = true` yang dapat masuk ke sistem.

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Migrasi tabel `users` berjalan bersih tanpa *error*.
- [ ] `UserSeeder` menghasilkan minimal 1 akun untuk masing-masing *role* (`admin`, `cashier`, `barista`).
- [ ] CRUD pengguna di `UserController` mengenali dan memproses `role` baru serta `is_active`.
- [ ] Seluruh kode mengikuti konvensi *existing* pada modul *user*.
