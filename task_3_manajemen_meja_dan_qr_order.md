# Task 3: Manajemen Meja & QR Self-Order

## 1. Tujuan
Menyediakan manajemen meja kafe dan token QR Code agar pelanggan *Dine-In* dapat memindai QR meja untuk mengakses menu digital secara mandiri.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migration)
- **`tables`**: `id`, `table_number` (unique), `qr_code_token` (unique), `status` (`enum: available, occupied`), `timestamps`.

### 2.2 Fitur & Logika
- CRUD Meja untuk Admin (tambah meja, generate ulang `qr_code_token`, ubah status meja).
- Endpoint/halaman menu publik untuk pelanggan berdasarkan `qr_code_token` meja (otomatis mendeteksi `order_type = dine_in` dan `table_id`) serta akses *Takeaway* tanpa meja.

### 2.3 Seeder Data Dummy (`TableSeeder.php`)
- Membuat 10 data meja *dummy* (`Meja 01` s/d `Meja 10`) lengkap dengan `qr_code_token` unik dan variasi status (`available` / `occupied`).

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `tables` termigrasi dan `TableSeeder` menghasilkan 10 meja dengan token unik.
- [ ] Akses URL dengan token meja valid menampilkan menu digital untuk meja tersebut.
- [ ] Token meja tidak valid ditangani dengan pesan *error* yang jelas.
