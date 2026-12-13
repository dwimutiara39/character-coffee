# Product Requirements Document (PRD)
## Sistem Informasi Manajemen Pemesanan Kopi — **Character Coffee**

| Metadata Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Character Coffee — Coffee Ordering & Cafe Management System |
| **Versi Dokumen** | 1.0 |
| **Tanggal** | 13 Desember 2026 |
| **Penulis** | Senior Product Manager & Tech Lead |
| **Status** | Draft — Ready for Review |

---

## 1. Ringkasan Eksekutif (Executive Summary)

**Character Coffee** adalah aplikasi sistem informasi manajemen pemesanan kopi berbasis web dan mobile-responsive yang dirancang khusus untuk mengoptimalkan operasional kafe, meningkatkan pengalaman pelanggan, serta memberikan visibilitas data penjualan dan inventaris secara *real-time*.

Sistem ini menghubungkan tiga titik operasional utama:
1. **Pelanggan (Customer):** Dapat melakukan pemesanan secara mandiri (*self-order* via QR Table / Web) atau melalui kasir, memilih kustomisasi minuman (*ice level*, *sugar level*, *milk option*, *extra shot*), serta memantau status pesanan.
2. **Kasir & Barista (Staff):** Menerima pesanan masuk secara *real-time* melalui antarmuka *Point of Sale* (POS) dan *Kitchen/Bar Display System* (KDS), mengelola pembayaran (tunai & non-tunai/QRIS), dan memperbarui status penyajian.
3. **Manajer / Pemilik (Admin):** Mengelola katalog menu, resep/bahan baku (*inventory*), promo, laporan keuangan harian/bulanan, serta manajemen peran pengguna.

---

## 2. Latar Belakang Masalah & Tujuan Produk

### 2.1 Masalah yang Dihadapi
- **Antrean Kasir Panjang pada Jam Sibuk:** Proses pencatatan manual atau POS konvensional memperlambat *throughput* pesanan saat *rush hour*.
- **Kesalahan Kustomisasi Pesanan:** Komunikasi verbal antara kasir dan barista sering menimbulkan kesalahan pada detail pesanan (misal: *less sugar*, *oat milk*, *extra shot*).
- **Ketidakakuratan Stok Bahan Baku:** Sulit melacak pemakaian biji kopi, susu, dan sirup secara akurat tanpa integrasi langsung dengan setiap item yang terjual.
- **Minimnya Data Perilaku Pelanggan:** Kafe belum memiliki data terstruktur mengenai menu terlaris, jam sibuk, dan preferensi pelanggan.

### 2.2 Tujuan Produk (Objectives)
- Mempercepat waktu pemesanan hingga pembayaran (*order-to-pay*) menjadi di bawah **60 detik**.
- Menurunkan tingkat kesalahan penyajian (*order error rate*) hingga **< 1%** melalui digitalisasi tiket pesanan ke Barista.
- Menyediakan laporan penjualan harian dan pemakaian stok secara otomatis dan *real-time*.
- Mendukung pemesanan *Dine-In* (QR Meja) dan *Takeaway* dalam satu platform terpadu.

---

## 3. Target Pengguna & Persona (User Roles)

| Peran (Role) | Deskripsi | Kebutuhan Utama |
| :--- | :--- | :--- |
| **Pelanggan (Customer)** | Pengunjung kafe (*Dine-In* / *Takeaway*) | Menu interaktif, kustomisasi mudah, pembayaran cepat (QRIS/Cash), status pesanan jelas. |
| **Kasir (Cashier)** | Staf front-office yang melayani pembayaran & pesanan langsung | Antarmuka POS cepat, dukungan split/multi-payment, cetak struk, manajemen shift kasir. |
| **Barista** | Staf peracik minuman di bar | Layar antrean pesanan (*Bar Display*) yang jelas, detail kustomisasi menonjol, tombol ubah status (*Preparing* → *Ready*). |
| **Admin / Manager** | Pemilik atau manajer operasional kafe | CRUD menu & varian, manajemen stok/resep, laporan omzet & profit, manajemen promo & user. |

---

## 4. Lingkup Fitur & Kebutuhan Fungsional (Functional Requirements)

### 4.1 Modul Pelanggan (Self-Order & Tracking)
- **FR-01:** Pelanggan dapat memindai QR Code di meja untuk membuka menu digital (*Dine-In*) atau mengakses URL pemesanan (*Takeaway*).
- **FR-02:** Pelanggan dapat menelusuri menu berdasarkan kategori (*Espresso Based*, *Manual Brew*, *Non-Coffee*, *Pastry & Food*) serta melihat status ketersediaan (*Available* / *Sold Out*).
- **FR-03:** Pelanggan dapat mengkustomisasi item (Ukuran: *Regular/Large*, Suhu: *Hot/Ice*, Gula: *Normal/Less/No Sugar*, Susu: *Fresh Milk/Oat Milk*, *Add-ons*).
- **FR-04:** Pelanggan dapat melihat ringkasan keranjang, menerapkan kode promo/diskon, dan memilih metode pembayaran (QRIS / Bayar di Kasir).
- **FR-05:** Pelanggan mendapatkan nomor antrean/kode pesanan dan dapat memantau status pesanan secara langsung (*Pending* → *Preparing* → *Ready* → *Completed*).

### 4.2 Modul Kasir (Point of Sale / POS)
- **FR-06:** Kasir dapat membuat pesanan baru secara manual untuk pelanggan *walk-in*.
- **FR-07:** Kasir dapat mengonfirmasi pembayaran tunai atau memverifikasi pembayaran non-tunai untuk pesanan dari QR Meja.
- **FR-08:** Sistem mendukung pencetakan struk (*thermal printer* 58mm/80mm) dan pengiriman struk digital.
- **FR-09:** Kasir dapat membuka dan menutup shift (*Open/Close Register*) dengan rekapitulasi kas awal dan kas akhir.

### 4.3 Modul Barista (Bar Display System / KDS)
- **FR-10:** Pesanan yang telah dibayar otomatis muncul di layar Barista secara *real-time* (urut berdasarkan waktu masuk/prioritas).
- **FR-11:** Setiap kartu pesanan menampilkan nama menu, jumlah, catatan khusus, dan *modifier* kustomisasi dengan kontras tinggi.
- **FR-12:** Barista dapat mengubah status pesanan per item atau per transaksi menjadi *Preparing* dan *Ready to Serve*.

### 4.4 Modul Admin & Inventaris (Back-Office)
- **FR-13:** Admin dapat mengelola kategori, produk, harga, gambar, serta *modifier/add-ons*.
- **FR-14:** Admin dapat mengelola stok bahan baku (*raw materials*) dan memetakan resep (*bill of materials*) ke setiap menu sehingga stok otomatis berkurang saat pesanan selesai.
- **FR-15:** Admin dapat membuat dan mengelola kode promo (persentase atau nominal tetap, dengan masa berlaku).
- **FR-16:** Admin dapat melihat *dashboard* analitik: total pendapatan, jumlah transaksi, menu terlaris, jam sibuk, serta mengekspor laporan ke CSV/PDF.

---

## 5. Kebutuhan Non-Fungsional (Non-Functional Requirements)

- **Performa:** Waktu muat halaman menu < 2 detik pada jaringan 4G; pembaruan status pesanan *real-time* < 1 detik (menggunakan WebSocket / Laravel Reverb / Pusher).
- **Ketersediaan (Availability):** Target *uptime* 99.5% selama jam operasional kafe (07.00 – 23.00).
- **Keamanan (Security):**
  - Autentikasi berbasis token/session yang aman (Laravel Sanctum / Session Auth).
  - *Role-Based Access Control* (RBAC) yang ketat antara Customer, Cashier, Barista, dan Admin.
  - Perlindungan terhadap SQL Injection, XSS, CSRF, dan validasi *server-side* untuk setiap kalkulasi harga/diskon.
- **Skalabilitas & Responsivitas:** Antarmuka responsif (*mobile-first* untuk pelanggan, *tablet/desktop-optimized* untuk POS Kasir & Barista).

---

## 6. Alur Pengguna Utama (Core User Flows)

### 6.1 Alur Pemesanan Pelanggan (QR Dine-In)
1. Pelanggan duduk di meja dan memindai QR Code meja.
2. Sistem membuka halaman menu dengan parameter `table_number`.
3. Pelanggan memilih kopi, mengatur kustomisasi (*Ice, Less Sugar, Oat Milk*), lalu memasukkan ke keranjang.
4. Pelanggan menekan *Checkout*, memilih metode bayar (misal: QRIS), dan menyelesaikan pembayaran.
5. Status berubah menjadi **Paid / Pending**; pesanan langsung masuk ke layar Barista.
6. Barista meracik kopi → menekan **Ready** → Pelanggan menerima notifikasi di layar pelacakan.

---

## 7. Skema Data & Arsitektur

### 7.1 Penjelasan Naratif (Arsitektur & Model Data)

#### A. Arsitektur Sistem
Aplikasi **Character Coffee** dirancang menggunakan arsitektur **Monolithic Modular** berbasis **Laravel (PHP 8.3+)** dengan pola *MVC + Service Layer* untuk menjaga pemisahan antara *controller*, logika bisnis (*services*), dan akses data (*models/repositories*):
- **Presentation Layer:**
  - *Customer Web App* & *Admin/POS/KDS Dashboard* menggunakan **Blade / Livewire** atau **Inertia.js (Vue/React)** dengan **Tailwind CSS**.
- **Application & Business Logic Layer:**
  - RESTful API & Web Controllers dengan *Service Classes* (misal: `OrderService`, `PaymentService`, `InventoryService`).
  - *Real-time Broadcasting* menggunakan **Laravel Reverb** (WebSocket) agar pesanan baru dan perubahan status langsung tampil di layar Barista dan Pelanggan tanpa *refresh* manual.
- **Data Layer:**
  - **MySQL 8.0 / PostgreSQL** sebagai basis data relasional utama untuk menjamin integritas transaksi (ACID).
  - **Redis** untuk *caching* katalog menu, *session*, dan antrean (*queue*) notifikasi/pengurangan stok.
- **External Integrations:**
  - *Payment Gateway* (Midtrans / Xendit) untuk pembayaran QRIS otomatis.
  - *Thermal Printer Bridge* (ESC/POS) untuk cetak struk di kasir.

#### B. Penjelasan Entitas & Relasi Data
1. **`users`**: Menyimpan data staf dan admin (`id`, `name`, `email`, `password`, `role` [admin, cashier, barista], `is_active`).
2. **`tables`**: Menyimpan daftar meja kafe untuk fitur *Dine-In* (`id`, `table_number`, `qr_code_token`, `status` [available, occupied]).
3. **`categories`**: Mengelompokkan menu (`id`, `name`, `slug`, `sort_order`, `is_active`).
4. **`products`**: Menyimpan data item menu (`id`, `category_id`, `name`, `description`, `base_price`, `image_url`, `is_available`).
5. **`modifier_groups` & `modifiers`**: Mendukung kustomisasi minuman secara fleksibel (misal grup *Sugar Level* berisi opsi *Normal*, *Less*, *No Sugar* dengan `additional_price`).
6. **`orders`**: Tabel inti transaksi pemesanan (`id`, `order_number`, `table_id` [nullable untuk Takeaway], `cashier_id` [nullable untuk Self-Order], `customer_name`, `order_type` [dine_in, takeaway], `status` [pending, preparing, ready, completed, cancelled], `subtotal`, `discount_amount`, `tax_amount`, `total_amount`).
7. **`order_items` & `order_item_modifiers`**: Menyimpan detail item yang dipesan beserta *snapshot* harga dan kustomisasi yang dipilih saat transaksi terjadi (menjaga keakuratan histori meski harga menu berubah di masa depan).
8. **`payments`**: Mencatat transaksi pembayaran (`id`, `order_id`, `payment_method` [cash, qris, card], `amount_paid`, `payment_status` [unpaid, paid, failed, refunded], `reference_number`, `paid_at`).
9. **`ingredients` & `product_recipes`**: Mengelola stok bahan baku (biji kopi, susu, sirup) dan takaran pemakaian per produk agar stok terpotong otomatis saat pesanan diproses.

---

### 7.2 Visualisasi Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ orders : "handles (cashier)"
    tables ||--o{ orders : "assigned to"
    categories ||--o{ products : "contains"
    products ||--o{ order_items : "ordered in"
    products ||--o{ product_recipes : "uses"
    ingredients ||--o{ product_recipes : "included in"
    orders ||--|{ order_items : "has"
    orders ||--o| payments : "paid via"
    modifier_groups ||--|{ modifiers : "has"
    order_items ||--o{ order_item_modifiers : "customized with"
    modifiers ||--o{ order_item_modifiers : "applied to"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, cashier, barista"
        boolean is_active
        timestamp created_at
    }

    tables {
        bigint id PK
        string table_number UK
        string qr_code_token UK
        enum status "available, occupied"
    }

    categories {
        bigint id PK
        string name
        string slug UK
        int sort_order
        boolean is_active
    }

    products {
        bigint id PK
        bigint category_id FK
        string name
        text description
        decimal base_price
        string image_url
        boolean is_available
    }

    modifier_groups {
        bigint id PK
        string name
        boolean is_required
        boolean allow_multiple
    }

    modifiers {
        bigint id PK
        bigint modifier_group_id FK
        string name
        decimal additional_price
        boolean is_available
    }

    orders {
        bigint id PK
        string order_number UK
        bigint table_id FK
        bigint cashier_id FK
        string customer_name
        enum order_type "dine_in, takeaway"
        enum status "pending, preparing, ready, completed, cancelled"
        decimal subtotal
        decimal discount_amount
        decimal tax_amount
        decimal total_amount
        timestamp created_at
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
        text notes
    }

    order_item_modifiers {
        bigint id PK
        bigint order_item_id FK
        bigint modifier_id FK
        string modifier_name_snapshot
        decimal price_snapshot
    }

    payments {
        bigint id PK
        bigint order_id FK
        enum payment_method "cash, qris, card"
        decimal amount_paid
        enum payment_status "unpaid, paid, failed, refunded"
        string reference_number
        timestamp paid_at
    }

    ingredients {
        bigint id PK
        string name
        string unit "gram, ml, pcs"
        decimal current_stock
        decimal min_stock_alert
    }

    product_recipes {
        bigint id PK
        bigint product_id FK
        bigint ingredient_id FK
        decimal quantity_required
    }
```

---

## 8. Roadmap & Fase Pengembangan

| Fase | Fokus Utama | Estimasi Durasi | Deliverable |
| :--- | :--- | :--- | :--- |
| **Fase 1: MVP** | Setup proyek, Autentikasi RBAC, Manajemen Menu & Kategori, POS Kasir dasar, Pembayaran Tunai. | 3 Minggu | Sistem POS internal siap pakai di kasir. |
| **Fase 2: Real-time & Self-Order** | QR Table Ordering, Kustomisasi (*Modifiers*), Barista Display System (WebSocket), Integrasi QRIS. | 3 Minggu | Pelanggan dapat pesan mandiri & Barista terima antrean *real-time*. |
| **Fase 3: Inventaris & Analitik** | Manajemen stok bahan baku, *auto-deduct* resep, Promo/Diskon, Dashboard Laporan & Ekspor. | 2 Minggu | Sistem manajemen kafe lengkap siap operasional penuh. |

---

## 9. Metrik Keberhasilan (KPIs)

- **Rata-rata Waktu Layanan (*Order-to-Ready Time*):** < 5 menit untuk minuman standar.
- **Adopsi Self-Order (QR Meja):** Minimal 40% dari total pesanan *Dine-In* dalam 2 bulan pertama.
- **Akurasi Pesanan:** Tingkat komplain salah racik/kustomisasi < 1%.
- **Akurasi Stok:** Selisih stok fisik dan sistem (*variance*) < 3% per bulan.
