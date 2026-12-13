# Task 8: Promo, Diskon & Dashboard Laporan Analitik

## 1. Tujuan
Menyediakan manajemen kode promo/diskon serta *dashboard* laporan analitik penjualan untuk membantu pemilik/manajer kafe memantau performa bisnis.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migration)
- **`promos`** (opsional/ekstensi): `id`, `code` (unique), `discount_type` (`percentage, fixed`), `discount_value`, `valid_from`, `valid_until`, `is_active`, `timestamps`.

### 2.2 Fitur Laporan & Analitik (Admin)
- Ringkasan omzet harian, mingguan, dan bulanan.
- Grafik jam sibuk (*peak hours*) dan daftar menu terlaris (*top selling products*).
- Ekspor laporan transaksi ke format **CSV** dan **PDF**.

### 2.3 Seeder Data Dummy (`PromoSeeder.php`)
- Membuat 2–3 kode promo *dummy* (misal: `COFFEE10` diskon 10%, `HEMAT5K` potongan Rp 5.000) untuk pengujian *checkout*.

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Kode promo valid dapat diterapkan saat *checkout* dan mengurangi `total_amount`.
- [ ] Dashboard menampilkan metrik penjualan akurat berdasarkan data transaksi `paid`.
- [ ] Laporan dapat diekspor ke CSV/PDF tanpa *error*.
