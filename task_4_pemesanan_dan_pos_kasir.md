# Task 4: Sistem Pemesanan (Orders) & POS Kasir

## 1. Tujuan
Membangun inti transaksi pemesanan untuk *Self-Order* pelanggan dan *Point of Sale* (POS) Kasir, mencakup pencatatan item, *snapshot* harga *modifier*, serta kalkulasi subtotal, diskon, dan pajak.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migrations)
1. **`orders`**: `id`, `order_number` (unique), `table_id` (nullable FK), `cashier_id` (nullable FK ke `users`), `customer_name`, `order_type` (`dine_in, takeaway`), `status` (`pending, preparing, ready, completed, cancelled`), `subtotal`, `discount_amount`, `tax_amount`, `total_amount`, `timestamps`.
2. **`order_items`**: `id`, `order_id` (FK), `product_id` (FK), `quantity`, `unit_price`, `subtotal`, `notes`, `timestamps`.
3. **`order_item_modifiers`**: `id`, `order_item_id` (FK), `modifier_id` (FK), `modifier_name_snapshot`, `price_snapshot`, `timestamps`.

### 2.2 Logika Bisnis (`OrderService`)
- Validasi ketersediaan produk & *modifier* sebelum *checkout*.
- Kalkulasi harga dilakukan sepenuhnya di *server-side* (mencegah manipulasi harga dari *client*).
- Menyimpan *snapshot* nama dan harga *modifier* pada saat transaksi.
- Antarmuka POS Kasir untuk membuat pesanan *walk-in* secara cepat.

### 2.3 Seeder Data Dummy (`OrderSeeder.php`)
- Membuat 5–10 transaksi *dummy* dengan variasi `order_type` (`dine_in`, `takeaway`), variasi status (`pending`, `preparing`, `ready`, `completed`), lengkap dengan `order_items` dan `order_item_modifiers`.

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Pesanan baru berhasil disimpan dengan nomor pesanan unik (`ORD-YYYYMMDD-XXXX`).
- [ ] Kalkulasi `subtotal`, `tax_amount`, dan `total_amount` akurat di *server-side*.
- [ ] `OrderSeeder` menghasilkan data transaksi lengkap untuk visualisasi di POS dan Barista Display.
