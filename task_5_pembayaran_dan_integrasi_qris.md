# Task 5: Pembayaran (Payments) & Integrasi QRIS

## 1. Tujuan
Mengelola pencatatan transaksi pembayaran (*Cash*, *QRIS*, *Card*), konfirmasi pembayaran oleh kasir, serta integrasi *webhook* pembayaran QRIS otomatis.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migration)
- **`payments`**: `id`, `order_id` (FK), `payment_method` (`cash, qris, card`), `amount_paid`, `payment_status` (`unpaid, paid, failed, refunded`), `reference_number`, `paid_at`, `timestamps`.

### 2.2 Fitur & Logika (`PaymentService`)
- Pembayaran Tunai (*Cash*): Kasir mengonfirmasi pembayaran dan menghitung kembalian.
- Pembayaran Non-Tunai (*QRIS*): Generate transaksi ke *Payment Gateway* (Midtrans/Xendit) dan menangani *callback/webhook* untuk mengubah `payment_status` menjadi `paid`.
- Dukungan cetak struk (*thermal 58mm/80mm*) atau struk digital.

### 2.3 Seeder Data Dummy (`PaymentSeeder.php`)
- Membuat data pembayaran *dummy* yang terhubung dengan transaksi dari `OrderSeeder` (kombinasi metode `cash` dan `qris` dengan status `paid` dan `unpaid`).

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Setiap pesanan yang dibayar tercatat di tabel `payments` dengan `paid_at` yang valid.
- [ ] *Webhook* QRIS memvalidasi *signature* dan memperbarui status pembayaran secara aman.
- [ ] `PaymentSeeder` mengisi data pembayaran untuk keperluan laporan dan pengujian.
