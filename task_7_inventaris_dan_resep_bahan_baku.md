# Task 7: Inventaris Bahan Baku & Resep (Auto-Deduct)

## 1. Tujuan
Mengelola stok bahan baku kafe (*ingredients*) dan memetakan takaran resep per produk (*product_recipes*) agar stok otomatis berkurang saat pesanan diproses.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migrations)
1. **`ingredients`**: `id`, `name`, `unit` (`gram, ml, pcs`), `current_stock` (decimal), `min_stock_alert` (decimal), `timestamps`.
2. **`product_recipes`**: `id`, `product_id` (FK), `ingredient_id` (FK), `quantity_required` (decimal), `timestamps`.

### 2.2 Logika Bisnis (`InventoryService`)
- CRUD bahan baku dan pemetaan resep untuk *role* `admin`.
- *Auto-deduct* stok bahan baku saat pesanan berstatus `preparing`/`paid` menggunakan *database transaction* agar konsisten.
- Peringatan (*alert*) jika `current_stock <= min_stock_alert`.

### 2.3 Seeder Data Dummy (`InventorySeeder.php`)
- Bahan baku: *Espresso Beans* (gram), *Fresh Milk* (ml), *Oat Milk* (ml), *Simple Syrup* (ml), *Matcha Powder* (gram), *Paper Cup* (pcs).
- Pemetaan resep *dummy* untuk produk yang sudah ada dari `MenuSeeder`.

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Stok bahan baku berkurang otomatis sesuai resep dan jumlah pesanan.
- [ ] `InventorySeeder` mengisi data bahan baku dan resep siap pakai.
- [ ] Admin dapat melihat daftar bahan baku yang stoknya menipis.
