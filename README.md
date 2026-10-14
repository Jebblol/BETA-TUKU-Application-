# TUKU POS — Professional Coffee Shop Management System

> **Aplikasi Kasir (Point of Sale) & Manajemen Kedai Kopi Berbasis Native PHP 8.2+ OOP & MVC**  
> Didesain dengan identitas visual khas Toko Kopi TUKU (Kemang, Jakarta), ramah bagi mahasiswa pemula, dan memenuhi seluruh kriteria Tugas Akhir Pemrograman Web.

---

## ☕ 1. Tinjauan Sistem (Overview)

**TUKU POS** adalah sistem kasir dan manajemen operasional kedai kopi yang menggabungkan:
1. **Antarmuka Kasir POS**: Tampilan presisi tinggi terinspirasi dari mockup khas TUKU dengan katalog minuman/makanan, badge shift kasir miring (*Rina P.*), dan kertas struk pesanan termal interaktif bergigi (*zigzag clip-path*).
2. **Kalkulasi Checkout Otomatis**: Subtotal, Pajak PPN 11%, Diskon, kalkulasi uang tunai/kembalian, dan dukungan simulasi QRIS.
3. **Integritas Inventaris (ACID Transaction)**: Pengurangan stok otomatis dengan transaksi database atomik, audit trail pergerakan stok (*stock movements*), dan peringatan stok menipis.
4. **Fitur Kecerdasan Buatan (AI Sales Forecasting)**: Peramalan permintaan 7 hari ke depan dengan metode ilmiah *Time-Series Weighted Moving Average (WMA)* dan metrik evaluasi akurasi *Mean Absolute Error (MAE)*.
5. **RESTful JSON API**: Endpoint untuk integrasi aplikasi mobile / pesanan online.
6. **Testing Akademik**: Pengujian otomatis *Black-box* dan *White-box*.

---

## 🛠️ 2. Teknologi yang Digunakan (Tech Stack)

- **Backend**: Native PHP 8.2+ (Tanpa Framework Berat / No Laravel)
- **Database**: MySQL / MariaDB (PDO Prepared Statements)
- **Arsitektur**: Custom MVC (Model-View-Controller) & Front Controller Pattern
- **Frontend**: HTML5, CSS3 kustom (Variabel palet warna TUKU), JavaScript Vanilla, Font Bebas Font/Libre Barcode
- **Grafik/Visualisasi**: Chart.js
- **Environment**: Kompatibel dengan Laragon, XAMPP, Docker, maupun Localhost Ubuntu/Linux/Windows

---

## 📁 3. Struktur Proyek MVC (Arsitektur Folder)

```text
Final Project TUKU/
├── app/
│   ├── Controllers/
│   │   ├── ApiController.php         # RESTful API Endpoint (JSON)
│   │   ├── AuthController.php        # Autentikasi Login, Logout, Session
│   │   ├── DashboardController.php   # Metrik Ringkasan & Tren Chart.js
│   │   ├── ForecastController.php    # UI Analitik Peramalan AI & Restock
│   │   ├── InventoryController.php   # Manajemen Stok & Log Mutasi
│   │   ├── ProductController.php     # Master Data Menu (CRUD)
│   │   ├── SaleController.php        # Layar Kasir POS & Checkout
│   │   └── UserController.php        # Manajemen Staf Kasir & Admin
│   ├── Core/
│   │   ├── Controller.php            # Base Controller (JSON, Render, CSRF, Auth)
│   │   ├── Database.php              # Singleton PDO Connection
│   │   └── Router.php                # URL Mapping & Dynamic Params
│   ├── Models/
│   │   ├── Product.php               # Data Produk & Kategori
│   │   ├── Sale.php                  # Data Transaksi Penjualan & Dashboard Metrics
│   │   └── User.php                  # Data Staf & Autentikasi Password Bcrypt
│   ├── Services/
│   │   ├── ForecastService.php       # AI Demand Prediction & MAE Calculation
│   │   └── InventoryService.php      # Atomic Checkout & Stock Movement Audit
│   └── Views/
│       ├── auth/login.php            # Form Login TUKU
│       ├── dashboard/index.php       # Dasbor Analitik
│       ├── forecast/index.php        # Halaman Analitik AI Restock
│       ├── inventory/                # View Stok & Mutasi
│       ├── layouts/                  # Header & Footer Navigasi
│       ├── orders/                   # Riwayat & Struk Thermal
│       ├── pos/index.php             # Antarmuka Kasir Sesuai Gambar
│       └── products/                 # Katalog Menu & Form Tambah/Ubah
├── config/
│   └── database.php                  # Konfigurasi Koneksi PDO
├── database/
│   ├── schema.sql                    # Skema Tabel MySQL Lengkap
│   └── seed.sql                      # Data Awal Menu & Histori Transaksi
├── public/
│   ├── index.php                     # Front Controller (Entry Point)
│   └── assets/
│       ├── css/tuku.css              # Styling Asli TUKU Palette
│       └── js/pos.js                 # Engine Keranjang Belanja Client-side
├── routes/
│   └── web.php                       # Definisi Pemetaan Seluruh Rute
├── tests/
│   └── run_tests.php                 # Automated Test Suite (13 Test Cases)
├── .env.example                      # Contoh Konfigurasi Environment
└── README.md                         # Dokumentasi Lengkap Proyek
```

---

## 🚀 4. Panduan Instalasi & Menjalankan (Installation Guide)

### Langkah 1: Siapkan Database MySQL
Buka MySQL (melalui Laragon / XAMPP / Terminal):
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```
*Database `tuku_pos` beserta tabel dan data menu awal akan otomatis terbuat.*

### Langkah 2: Konfigurasi Database (Opsional)
Sesuaikan file `config/database.php` atau `.env` jika menggunakan username/password tertentu (default: user `root`, password kosong, port `3306`).

### Langkah 3: Jalankan Web Server
Buka terminal di root folder proyek:
```bash
php -S 127.0.0.1:8000 -t public
```
Akses aplikasi melalui browser:
👉 **[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)** atau langsung ke **[http://127.0.0.1:8000/pos](http://127.0.0.1:8000/pos)**

---

## 🔑 5. Akun Pengguna Bawaan (Default Credentials)

| Role | Username | Kata Sandi | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Akses penuh (Dasbor, Produk, Stok, AI Forecast, Pengguna) |
| **Kasir** | `kasir` | `kasir123` | Akses Kasir POS, Transaksi Pesanan, Cetak Struk |

---

## 🌐 6. Dokumentasi RESTful API (Untuk Mobile App)

Seluruh response mengembalikan format JSON standar:

- **`GET /api/products`**: Mengambil semua menu aktif (bisa filter `?category=kopi&search=tetangga`).
- **`GET /api/products/{id}`**: Detail produk berdasarkan ID.
- **`GET /api/orders`**: Daftar riwayat transaksi pesanan.
- **`GET /api/dashboard`**: Metrik omzet, jumlah struk, dan menu terlaris.
- **`GET /api/inventory/low-stock`**: Daftar produk dengan stok menipis.
- **`GET /api/forecast`**: Data prediksi permintaan AI 7 hari ke depan beserta rekomendasi restock.

---

## 🧪 7. Hasil Pengujian Perangkat Lunak (Software Testing)

Jalankan pengujian otomatis dengan perintah:
```bash
php tests/run_tests.php
```

### Hasil Pengujian:
```text
✔ [PASS] [WB-01] Koneksi PDO ke MySQL berhasil terhubung (Singleton)
✔ [PASS] [WB-02] Otentikasi kredensial password valid menggunakan password_verify()
✔ [PASS] [WB-03] Otentikasi menolak kata sandi yang salah
✔ [PASS] [WB-04] Kalkulasi PPN 11% dan Total Pembayaran presisi
✔ [PASS] [WB-05] Checkout melempar Exception jika stok produk habis/tidak mencukupi
✔ [PASS] [WB-06] Checkout menolak transaksi jika uang tunai yang diterima kurang
✔ [PASS] [WB-07] AI Forecast menghasilkan prediksi permintaan dan rekomendasi restock
✔ [PASS] [BB-01] Katalog produk mengembalikan menu TUKU dengan struktur lengkap
✔ [PASS] [BB-02] Filter kategori kopi hanya menampilkan produk dengan kategori kopi
✔ [PASS] [BB-03] Pencarian menu "Matcha" berhasil menemukan Matcha Latte
✔ [PASS] [BB-04] Transaksi checkout berhasil dibuat dan stok produk berkurang tepat 1 unit
✔ [PASS] [BB-05] Pergerakan stok tercatat ke tabel stock_movements dengan tipe "sale"
✔ [PASS] [BB-06] REST API menghasilkan format JSON valid dengan HTTP status standar

Hasil: 13 LULUS (PASS), 0 GAGAL (FAIL)
```

