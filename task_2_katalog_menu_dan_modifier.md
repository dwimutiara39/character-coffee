# Task 2: Katalog Menu, Kategori & Kustomisasi (Modifiers)

## 1. Tujuan
Membangun modul manajemen katalog menu kafe **Character Coffee** mencakup kategori, produk, serta grup kustomisasi minuman (*ice level*, *sugar level*, *milk option*, *extra shot*) sesuai `PRD.md`.

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Struktur Basis Data (Migrations)
1. **`categories`**: `id`, `name`, `slug` (unique), `sort_order`, `is_active`, `timestamps`.
2. **`products`**: `id`, `category_id` (FK), `name`, `description`, `base_price` (decimal), `image_url`, `is_available` (boolean), `timestamps`.
3. **`modifier_groups`**: `id`, `name`, `is_required` (boolean), `allow_multiple` (boolean), `timestamps`.
4. **`modifiers`**: `id`, `modifier_group_id` (FK), `name`, `additional_price` (decimal), `is_available` (boolean), `timestamps`.

### 2.2 Model & Relasi
- `Category` `hasMany` `Product`.
- `Product` `belongsTo` `Category`.
- `ModifierGroup` `hasMany` `Modifier`.
- `Modifier` `belongsTo` `ModifierGroup`.

### 2.3 CRUD & Endpoint Admin
- Manajemen CRUD untuk Kategori, Produk (termasuk *toggle* `is_available` / *Sold Out*), dan *Modifier Groups/Modifiers* dengan proteksi *role* `admin`.

### 2.4 Seeder Data Dummy (`MenuSeeder.php`)
- **Kategori:** *Espresso Based*, *Manual Brew*, *Non-Coffee*, *Pastry & Food*.
- **Produk:** Contoh menu seperti *Character Signature Latte*, *Americano*, *V60 Pour Over*, *Matcha Latte*, *Butter Croissant*.
- **Modifiers:**
  - *Temperature* (*Hot*, *Ice*)
  - *Sugar Level* (*Normal*, *Less Sugar*, *No Sugar*)
  - *Milk Option* (*Fresh Milk*, *Oat Milk* +Rp 8.000)
  - *Add-ons* (*Extra Shot* +Rp 6.000)

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Seluruh tabel katalog dan relasinya termigrasi dengan benar.
- [ ] `MenuSeeder` mengisi data kategori, produk, dan *modifier* siap tampil.
- [ ] Admin dapat menambah, mengubah, menonaktifkan (*Sold Out*), dan menghapus menu serta *modifier*.
