# Task 6: Barista Display System (KDS) & Real-Time Status

## 1. Tujuan
Menyediakan layar antrean pesanan khusus Barista (*Bar Display System*) dan pelacakan status pesanan pelanggan secara *real-time* menggunakan WebSocket (Laravel Reverb).

---

## 2. Ruang Lingkup Pekerjaan

### 2.1 Real-Time Broadcasting
- Konfigurasi *Event* & *Channel* (`OrderCreated`, `OrderStatusUpdated`) menggunakan Laravel Reverb.
- Pesanan yang sudah berstatus `paid` otomatis muncul di layar Barista tanpa perlu *refresh* halaman.

### 2.2 Antarmuka Barista (KDS)
- Menampilkan kartu pesanan berurutan berdasarkan waktu masuk.
- Menonjolkan detail kustomisasi (*Ice/Hot*, *Sugar Level*, *Milk Option*, `notes`) dengan kontras tinggi.
- Tombol aksi cepat bagi Barista untuk mengubah status: `Pending` → `Preparing` → `Ready`.

### 2.3 Pelacakan Status Pelanggan
- Halaman *Order Tracking* pelanggan otomatis memperbarui status pesanan secara *real-time* hingga siap diambil/diantar.

### 2.4 Seeder Data Dummy
- Menggunakan data dari `OrderSeeder` (khususnya pesanan dengan status `pending` dan `preparing`) untuk memvisualisasikan antrean aktif di layar Barista.

---

## 3. Kriteria Penerimaan (Acceptance Criteria)
- [ ] Pesanan baru langsung muncul di layar Barista dalam waktu < 1 detik.
- [ ] Perubahan status oleh Barista langsung terlihat di halaman pelacakan pelanggan.
- [ ] Akses halaman KDS dibatasi hanya untuk *role* `barista` dan `admin`.
