# 📦 Sistem Manajemen Produk

Aplikasi web lengkap untuk mengelola inventori produk dengan fitur CRUD (Create, Read, Update, Delete), sinkronisasi dari API eksternal, dan restful API.

## ✨ Fitur Utama

- ✅ **Tampilkan Produk**: Menampilkan hanya produk dengan status "Bisa Dijual"
- ✅ **Tambah Produk**: Form dengan validasi otomatis (nama min 3 karakter, harga berupa angka)
- ✅ **Edit Produk**: Ubah data produk dengan validasi
- ✅ **Hapus Produk**: Hapus dengan konfirmasi alert sebelumnya
- ✅ **Sinkronisasi API**: Ambil data dari API eksternal dengan sekali perintah
- ✅ **RESTful API**: API endpoint untuk integrasi aplikasi lain
- ✅ **Unit Tests**: Test coverage lengkap untuk semua fitur

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm (optional, jika pakai Vite)

### Setup Awal

```bash
# 1. Clone atau extract project
cd test-programmer

# 2. Install dependencies
composer install

# 3. Copy .env file (jika belum ada)
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Buat database (manual via phpMyAdmin atau command)
# CREATE DATABASE test_programmer;

# 6. Migrasi database untuk membuat tabel
php artisan migrate

# 7. Sinkronisasi data dari API eksternal (PENTING!)
php artisan api:fetch

# 8. Jalankan server development
php artisan serve --port=8000
```

Akses aplikasi di: **http://localhost:8000**

---

## 📱 Penggunaan

### Dashboard / Welcome Page

- Halaman utama dengan informasi sistem
- Link untuk masuk ke daftar produk

### Daftar Produk (`/produk`)

- Menampilkan tabel semua produk "Bisa Dijual"
- Kolom: No, Nama Produk, Kategori, Harga, Status, Aksi
- Tombol Edit dan Hapus untuk setiap produk

#### Tombol Aksi:

- **🖊️ Edit**: Buka form edit produk
- **🗑️ Hapus**: Hapus produk dengan konfirmasi

### Tambah Produk (`/produk/create`)

Form input dengan field:

- **Nama Produk** (required, min 3 karakter)
- **Harga** (required, numeric, positif)
- **Kategori** (required, dropdown)
- **Status** (required, dropdown)

Validasi dilakukan di frontend dan backend.

### Edit Produk (`/produk/{id}/edit`)

Sama seperti form tambah, tapi pre-fill dengan data yang ada.

### Konfirmasi Hapus

Saat klik tombol hapus, akan muncul popup confirm:

```
Apakah Anda yakin ingin menghapus produk "Nama Produk"?
Tindakan ini tidak dapat dibatalkan.
```

---

## 🌐 API Endpoints

### Produk

```
GET    /api/produk              # Daftar semua produk
GET    /api/produk/{id}         # Detail produk
POST   /api/produk              # Tambah produk
PUT    /api/produk/{id}         # Edit produk
DELETE /api/produk/{id}         # Hapus produk
```

### Kategori

```
GET    /api/kategori            # Daftar kategori
GET    /api/kategori/{id}       # Detail kategori
POST   /api/kategori            # Tambah kategori
PUT    /api/kategori/{id}       # Edit kategori
DELETE /api/kategori/{id}       # Hapus kategori
```

### Status

```
GET    /api/status              # Daftar status
GET    /api/status/{id}         # Detail status
POST   /api/status              # Tambah status
PUT    /api/status/{id}         # Edit status
DELETE /api/status/{id}         # Hapus status
```

### Contoh Request API:

```bash
# Get semua produk
curl http://localhost:8000/api/produk

# Create produk baru
curl -X POST http://localhost:8000/api/produk \
  -H "Content-Type: application/json" \
  -d '{
    "nama_produk": "Produk Baru",
    "harga": 25000,
    "kategori_id": 1,
    "status_id": 1
  }'

# Delete produk
curl -X DELETE http://localhost:8000/api/produk/1
```

---

## 🔄 Sinkronisasi Data dari API Eksternal

```bash
php artisan api:fetch
```

Command ini akan:

1. Koneksi ke API: `https://recruitment.fastprint.co.id/tes/api_tes_programmer`
2. Generate credentials otomatis berdasarkan tanggal saat ini
3. Ambil data produk
4. Simpan/update kategori, status, dan produk
5. Menampilkan progress bar dan ringkasan

**Hasil setelah sync:**

- 30 produk dari API
- 7 kategori unik
- 2 status (bisa dijual, tidak bisa dijual)

---

## 🧪 Testing

### Jalankan Semua Tests

```bash
php artisan test
```

### Test Hanya Web Routes

```bash
php artisan test tests/Feature/ProdukWebTest.php
```

### Test Hanya API Routes

```bash
php artisan test tests/Feature/ProdukApiTest.php
```

### Coverage Report

```bash
php artisan test --coverage
```

**Test Status**: ✅ 16 PASSED (dari 16 tests)

---

## 📊 Database Schema

### Tabel: kategori

```sql
id_kategori    INT PRIMARY KEY AUTO_INCREMENT
nama_kategori  VARCHAR(255) NOT NULL
created_at     TIMESTAMP
updated_at     TIMESTAMP
```

### Tabel: status

```sql
id_status      INT PRIMARY KEY AUTO_INCREMENT
nama_status    VARCHAR(255) NOT NULL
created_at     TIMESTAMP
updated_at     TIMESTAMP
```

### Tabel: produk

```sql
id_produk      INT PRIMARY KEY AUTO_INCREMENT
nama_produk    VARCHAR(255) NOT NULL
harga          DECIMAL(10, 2) NOT NULL
kategori_id    INT FOREIGN KEY (kategori.id_kategori)
status_id      INT FOREIGN KEY (status.id_status)
created_at     TIMESTAMP
updated_at     TIMESTAMP
```

---

## 📁 Struktur Folder

```
app/
├── Console/Commands/
│   └── FetchApiData.php          # Sinkronisasi API
├── Http/Controllers/
│   ├── ProdukWebController.php   # Web CRUD controller
│   ├── ProdukController.php      # API controller
│   ├── KategoriController.php    # API controller
│   └── StatusController.php      # API controller
├── Models/
│   ├── Produk.php
│   ├── Kategori.php
│   └── Status.php

resources/views/
├── layouts/app.blade.php         # Layout utama
├── produk/
│   ├── index.blade.php           # Daftar produk
│   ├── create.blade.php          # Form tambah
│   └── edit.blade.php            # Form edit
└── welcome-new.blade.php         # Dashboard

routes/
├── web.php                       # Web routes
└── api.php                       # API routes

tests/Feature/
├── ProdukWebTest.php             # 10 tests
└── ProdukApiTest.php             # 6 tests
```

---

## 🛠️ Troubleshooting

### Error: "Table not found"

**Solusi**: Jalankan `php artisan migrate`

### Error: "No data after migrate"

**Solusi**: Jalankan `php artisan api:fetch` untuk sinkronisasi dari API

### Error: "Port 8000 sudah digunakan"

**Solusi**: Gunakan port lain dengan `php artisan serve --port=8001`

### Database tidak terhubung

**Solusi**: Cek file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_programmer
DB_USERNAME=root
DB_PASSWORD=
```

---

## 📚 Dokumentasi Lengkap

Lihat file `DOKUMENTASI.md` untuk dokumentasi detail.

---

## 🔐 Validasi

### Frontend

- Validasi real-time dengan JavaScript
- Check field kosong, format, dan range

### Backend

- Validasi server-side dengan Laravel
- Error message yang user-friendly
- Prevent invalid data masuk database

### Rules Validasi:

- `nama_produk`: required, string, min 3 characters
- `harga`: required, numeric, min 0
- `kategori_id`: required, exists in kategori table
- `status_id`: required, exists in status table

---

## 📄 License

MIT License - Bebas untuk digunakan

---

## 👨‍💻 Dibuat Dengan

- **Framework**: Laravel 11
- **UI**: Bootstrap 5
- **Database**: MySQL
- **Testing**: PHPUnit
- **Icons**: Bootstrap Icons

---

## 📞 Support

Untuk pertanyaan atau issue, silakan buka issue di repository ini.

---

**Versi**: 1.0.0  
**Status**: ✅ Production Ready  
**Tanggal**: 5 Februari 2026
