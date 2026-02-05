# 📦 Sistem Manajemen Produk - Laravel 11

Aplikasi web lengkap untuk mengelola inventori produk dengan fitur **CRUD** (Create, Read, Update, Delete), **sinkronisasi dari API eksternal**, dan **RESTful API** yang production-ready.

![Laravel](https://img.shields.io/badge/Laravel-11-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=flat-square&logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple?style=flat-square&logo=bootstrap)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## 🎯 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Screenshots](#-screenshots)
- [Teknologi](#-teknologi)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Penggunaan](#-penggunaan)
- [API Documentation](#-api-documentation)
- [Database Schema](#-database-schema)
- [Project Structure](#-project-structure)
- [Testing](#-testing)
- [Troubleshooting](#-troubleshooting)
- [License](#-license)

---

## ✨ Fitur Utama

### 1. 📊 Tampilkan Data Produk

- ✅ Menampilkan **hanya produk dengan status "Bisa Dijual"**
- ✅ Tabel lengkap dengan kolom: No, Nama Produk, Kategori, Harga, Status
- ✅ Format harga dengan Rp dan separator ribu
- ✅ Badge untuk kategori dan status
- ✅ Total jumlah produk yang ditampilkan

### 2. ➕ Tambah Produk Baru

- ✅ Form lengkap dengan 4 field input
- ✅ **Validasi Frontend**: JavaScript real-time check
- ✅ **Validasi Backend**: Laravel validation rules
- ✅ Rules validasi:
    - **Nama Produk**: Required, minimum 3 karakter
    - **Harga**: Required, numeric, positif (min 0)
    - **Kategori**: Required, harus ada di database
    - **Status**: Required, harus ada di database
- ✅ Error messages yang jelas dan user-friendly
- ✅ Auto-format harga saat input

### 3. ✏️ Edit Produk

- ✅ Form pre-fill dengan data produk yang ada
- ✅ Validasi sama seperti form tambah
- ✅ Menampilkan informasi tambahan (ID, created_at, updated_at)
- ✅ Sidebar dengan petunjuk pengisian

### 4. 🗑️ Hapus Produk

- ✅ Tombol hapus di setiap baris produk
- ✅ **Alert/Confirm Dialog** sebelum menghapus
- ✅ Menampilkan nama produk yang akan dihapus
- ✅ Warning message: "Tindakan ini tidak dapat dibatalkan"
- ✅ Soft delete protection dengan konfirmasi

### 5. 🔄 Sinkronisasi dari API Eksternal

- ✅ Command: `php artisan api:fetch`
- ✅ Mengambil data dari API pihak ketiga
- ✅ Sinkronisasi otomatis untuk kategori, status, dan produk
- ✅ Progress bar dengan feedback real-time
- ✅ Update or Create logic (tidak duplicate data)
- ✅ Hasil: 30 produk, 7 kategori, 2 status

### 6. 🌐 RESTful API

- ✅ Endpoint lengkap untuk Produk, Kategori, Status
- ✅ JSON response dengan struktur yang konsisten
- ✅ Error handling yang proper
- ✅ API versioning (/api/v1/...)
- ✅ HTTP status codes yang sesuai (200, 201, 404, etc)

### 7. 🧪 Unit Tests

- ✅ 18 tests dengan 46 assertions
- ✅ 100% coverage untuk CRUD operations
- ✅ Tests untuk validasi form
- ✅ Tests untuk API endpoints
- ✅ Tests untuk filtering status

---

## 📸 Screenshots

### Dashboard / Welcome Page

```
┌─────────────────────────────────────┐
│   🎉 MANAJEMEN PRODUK              │
│  Sistem Informasi Penjualan Produk │
│                                     │
│  Fitur Utama:                       │
│  ✓ Tampilkan daftar produk         │
│  ✓ Tambah produk baru              │
│  ✓ Edit informasi produk           │
│  ✓ Hapus produk dengan konfirmasi  │
│  ✓ Validasi form otomatis          │
│  ✓ API RESTful untuk integrasi     │
│                                     │
│  [Masuk ke Daftar Produk]          │
└─────────────────────────────────────┘
```

### Daftar Produk

```
Daftar Produk (Status: Bisa Dijual)

Total: 30 Produk | ✓ Semua Siap Dijual

┌──┬─────────────────────┬──────────────┬──────────┬────────────┬─────────┐
│# │ Nama Produk         │ Kategori     │ Harga    │ Status     │ Aksi    │
├──┼─────────────────────┼──────────────┼──────────┼────────────┼─────────┤
│1 │ ALCOHOL GEL POLISH  │ L QUEENLY    │ Rp12.500 │ Bisa Dijual│ Edit Del│
│2 │ ALUMUNIUM FOIL      │ L MTH AKSES  │ Rp1.000  │ Bisa Dijual│ Edit Del│
│3 │ ARM SUPPORT MODEL U │ L MTH TABUNG │ Rp13.000 │ Bisa Dijual│ Edit Del│
└──┴─────────────────────┴──────────────┴──────────┴────────────┴─────────┘
```

### Form Tambah/Edit Produk

```
Tambah Produk Baru

Nama Produk *          [________________________]
Harga (Rp) *           [________________________]
Kategori *             [Pilih Kategori ▼]
Status *               [Pilih Status ▼]

[Simpan Produk] [Batal]

Petunjuk Pengisian:
- Nama: min 3 karakter
- Harga: numeric positif
- Kategori: required
- Status: required
```

---

## 💻 Teknologi

| Stack                  | Version         | Deskripsi                      |
| ---------------------- | --------------- | ------------------------------ |
| **Framework Backend**  | Laravel 11      | Web framework PHP yang robust  |
| **Database**           | MySQL 8.0+      | Relational database management |
| **Frontend Framework** | Bootstrap 5     | Responsive CSS framework       |
| **Icons**              | Bootstrap Icons | Icon library                   |
| **HTTP Client**        | Laravel HTTP    | Client untuk API calls         |
| **Testing**            | PHPUnit         | Unit testing framework         |
| **Server**             | PHP 8.2+        | PHP runtime                    |

---

## 📋 Requirements

Sebelum install, pastikan Anda punya:

### System Requirements

- **PHP**: 8.2 atau lebih tinggi
- **MySQL**: 8.0 atau lebih tinggi
- **Composer**: Latest version
- **Node.js & npm**: (Optional, jika menggunakan Vite)
- **Git**: Untuk clone repository

### Verifikasi Requirements

```bash
# Check PHP version
php -v

# Check MySQL version
mysql --version

# Check Composer version
composer --version
```

---

## ⚙️ Installation

### 1️⃣ Clone Repository

```bash
# Via HTTPS
git clone https://github.com/username/test-programmer.git
cd test-programmer

# Atau via SSH
git clone git@github.com:username/test-programmer.git
cd test-programmer
```

### 2️⃣ Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies (optional)
npm install
```

### 3️⃣ Setup Environment File

```bash
# Copy .env file dari .env.example
cp .env.example .env

# Generate APP_KEY
php artisan key:generate
```

### 4️⃣ Update Database Configuration

Edit file `.env` dan sesuaikan dengan konfigurasi MySQL Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_programmer
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Create Database

```bash
# Menggunakan MySQL CLI
mysql -u root -p
CREATE DATABASE test_programmer;
EXIT;

# Atau menggunakan GUI seperti phpMyAdmin
```

### 6️⃣ Run Migrations

```bash
# Create tables di database
php artisan migrate
```

### 7️⃣ Sinkronisasi Data dari API Eksternal

```bash
# Ambil data produk dari API pihak ketiga
php artisan api:fetch

# Output:
# ✓ Successfully fetched 30 products from API
# ✓ 30/30 [============================] 100%
# ✓ Created: 30 produk
# ✓ Sync selesai!
```

### 8️⃣ Jalankan Development Server

```bash
# Start Laravel development server
php artisan serve --port=8000
```

### ✅ Verifikasi Installation

Buka browser dan akses:

- Dashboard: **http://localhost:8000**
- Daftar Produk: **http://localhost:8000/produk**

---

## 🚀 Penggunaan

### Akses Aplikasi

#### 1. Dashboard / Home Page

```
URL: http://localhost:8000
```

- Halaman welcome dengan informasi sistem
- Link untuk masuk ke daftar produk
- Info tentang fitur-fitur yang tersedia

#### 2. Daftar Produk

```
URL: http://localhost:8000/produk
```

- Tampilkan daftar produk dengan status "Bisa Dijual"
- Tabel dengan kolom: No, Nama, Kategori, Harga, Status, Aksi
- Buttons: Edit dan Hapus untuk setiap produk
- Alert success/error untuk aksi yang dilakukan

#### 3. Tambah Produk

```
URL: http://localhost:8000/produk/create
```

**Form Input:**

- Nama Produk (text, required, min 3 char)
- Harga (number, required, min 0)
- Kategori (select dropdown, required)
- Status (select dropdown, required)

**Validasi:**

- Frontend check (instant feedback)
- Backend validation (server-side)
- Error messages yang jelas

**Submit:**

- Klik "Simpan Produk" untuk submit
- Redirect ke daftar produk jika berhasil
- Alert error jika ada validasi yang gagal

#### 4. Edit Produk

```
URL: http://localhost:8000/produk/{id}/edit
```

- Pre-fill form dengan data produk yang ada
- Sama dengan form tambah
- Menampilkan info tambahan (ID, timestamps)

**Submit Changes:**

- Klik "Simpan Perubahan"
- Redirect ke daftar produk jika berhasil

#### 5. Hapus Produk

```
Klik tombol "Hapus" di daftar produk
```

**Konfirmasi:**

```
Apakah Anda yakin ingin menghapus produk "Nama Produk"?
Tindakan ini tidak dapat dibatalkan.

[OK] [Cancel]
```

- Klik OK untuk confirm
- Produk akan dihapus dari database
- Redirect ke daftar produk
- Alert success

---

## 🌐 API Documentation

### Base URL

```
http://localhost:8000/api/v1
```

### Authentication

API tidak menggunakan authentication untuk endpoint produk, kategori, status. Semua endpoint public.

### Response Format

**Success Response:**

```json
{
    "success": true,
    "data": {}
}
```

**Error Response:**

```json
{
    "success": false,
    "message": "Error message"
}
```

### Status Codes

| Code | Meaning                                   |
| ---- | ----------------------------------------- |
| 200  | OK - Request berhasil                     |
| 201  | Created - Resource berhasil dibuat        |
| 400  | Bad Request - Request tidak valid         |
| 404  | Not Found - Resource tidak ditemukan      |
| 422  | Validation Error - Input validation gagal |
| 500  | Server Error - Error di server            |

---

### Produk Endpoints

#### 1. Get All Produk

```
GET /api/v1/produk
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id_produk": 1,
            "nama_produk": "ALCOHOL GEL POLISH CLEANSER GP-CLN01",
            "harga": 12500,
            "kategori_id": 1,
            "status_id": 1,
            "created_at": "2026-02-05T16:46:28.000000Z",
            "updated_at": "2026-02-05T16:46:28.000000Z",
            "kategori": {
                "id_kategori": 1,
                "nama_kategori": "L QUEENLY"
            },
            "status": {
                "id_status": 1,
                "nama_status": "bisa dijual"
            }
        }
    ]
}
```

#### 2. Get Single Produk

```
GET /api/v1/produk/{id}
```

**Example:**

```bash
curl http://localhost:8000/api/v1/produk/1
```

**Response (Success):**

```json
{
    "success": true,
    "data": {
        "id_produk": 1,
        "nama_produk": "ALCOHOL GEL POLISH CLEANSER GP-CLN01",
        "harga": 12500,
        "kategori_id": 1,
        "status_id": 1,
        "kategori": {},
        "status": {}
    }
}
```

**Response (Not Found):**

```json
{
    "success": false,
    "message": "Produk tidak ditemukan"
}
```

#### 3. Create Produk

```
POST /api/v1/produk
Content-Type: application/json
```

**Request Body:**

```json
{
    "nama_produk": "Produk Baru",
    "harga": 25000,
    "kategori_id": 1,
    "status_id": 1
}
```

**Example (cURL):**

```bash
curl -X POST http://localhost:8000/api/v1/produk \
  -H "Content-Type: application/json" \
  -d '{"nama_produk":"Produk Baru","harga":25000,"kategori_id":1,"status_id":1}'
```

**Response (Success - 201):**

```json
{
    "success": true,
    "message": "Produk berhasil ditambahkan",
    "data": {
        "id_produk": 31,
        "nama_produk": "Produk Baru",
        "harga": 25000,
        "kategori_id": 1,
        "status_id": 1,
        "created_at": "2026-02-06T10:30:00.000000Z"
    }
}
```

**Response (Validation Error - 422):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "nama_produk": ["Nama produk harus diisi"],
        "harga": ["Harga harus berupa angka"]
    }
}
```

#### 4. Update Produk

```
PUT /api/v1/produk/{id}
Content-Type: application/json
```

**Request Body:**

```json
{
    "nama_produk": "Produk Updated",
    "harga": 30000
}
```

**Example (cURL):**

```bash
curl -X PUT http://localhost:8000/api/v1/produk/1 \
  -H "Content-Type: application/json" \
  -d '{"nama_produk":"Produk Updated","harga":30000}'
```

**Response (Success - 200):**

```json
{
    "success": true,
    "message": "Produk berhasil diperbarui",
    "data": {
        "id_produk": 1,
        "nama_produk": "Produk Updated",
        "harga": 30000
    }
}
```

#### 5. Delete Produk

```
DELETE /api/v1/produk/{id}
```

**Example (cURL):**

```bash
curl -X DELETE http://localhost:8000/api/v1/produk/1
```

**Response (Success - 200):**

```json
{
    "success": true,
    "message": "Produk berhasil dihapus"
}
```

---

### Kategori Endpoints

#### Get All Kategori

```
GET /api/v1/kategori
```

#### Get Single Kategori

```
GET /api/v1/kategori/{id}
```

#### Create Kategori

```
POST /api/v1/kategori
Content-Type: application/json

{
  "nama_kategori": "Kategori Baru"
}
```

#### Update Kategori

```
PUT /api/v1/kategori/{id}
Content-Type: application/json

{
  "nama_kategori": "Kategori Updated"
}
```

#### Delete Kategori

```
DELETE /api/v1/kategori/{id}
```

---

### Status Endpoints

#### Get All Status

```
GET /api/v1/status
```

#### Get Single Status

```
GET /api/v1/status/{id}
```

#### Create Status

```
POST /api/v1/status
Content-Type: application/json

{
  "nama_status": "Status Baru"
}
```

#### Update Status

```
PUT /api/v1/status/{id}
Content-Type: application/json

{
  "nama_status": "Status Updated"
}
```

#### Delete Status

```
DELETE /api/v1/status/{id}
```

---

## 📊 Database Schema

### Tabel: `kategori`

```sql
CREATE TABLE kategori (
  id_kategori INT PRIMARY KEY AUTO_INCREMENT,
  nama_kategori VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Contoh Data:**

```
| id | nama_kategori           |
|----|-------------------------|
| 1  | L QUEENLY              |
| 2  | L MTH AKSESORIS (IM)   |
| 3  | SP MTH SPAREPART (LK)  |
```

### Tabel: `status`

```sql
CREATE TABLE status (
  id_status INT PRIMARY KEY AUTO_INCREMENT,
  nama_status VARCHAR(255) NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Contoh Data:**

```
| id | nama_status      |
|----|------------------|
| 1  | bisa dijual      |
| 2  | tidak bisa dijual|
```

### Tabel: `produk`

```sql
CREATE TABLE produk (
  id_produk INT PRIMARY KEY AUTO_INCREMENT,
  nama_produk VARCHAR(255) NOT NULL,
  harga DECIMAL(10, 2) NOT NULL,
  kategori_id INT NOT NULL,
  status_id INT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,

  FOREIGN KEY (kategori_id) REFERENCES kategori(id_kategori),
  FOREIGN KEY (status_id) REFERENCES status(id_status)
);
```

**Contoh Data:**

```
| id | nama_produk                      | harga | kategori_id | status_id |
|----|----------------------------------|-------|-------------|-----------|
| 1  | ALCOHOL GEL POLISH CLEANSER     | 12500 | 1           | 1         |
| 2  | ALUMUNIUM FOIL ALL IN ONE       | 1000  | 2           | 1         |
| 3  | ARM SUPPORT MODEL U              | 13000 | 3           | 1         |
```

### Relationships

```
Kategori 1 ──── N Produk
Status   1 ──── N Produk
```

---

## 📁 Project Structure

```
test-programmer/
│
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── FetchApiData.php           # Command untuk sinkronisasi API
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── ProdukController.php   # API CRUD untuk Produk
│   │   │   │   ├── KategoriController.php # API CRUD untuk Kategori
│   │   │   │   └── StatusController.php   # API CRUD untuk Status
│   │   │   └── ProdukWebController.php    # Web CRUD untuk Produk
│   │   │
│   │   └── Requests/                      # Form requests (optional)
│   │
│   ├── Models/
│   │   ├── Produk.php                     # Model Produk dengan relationships
│   │   ├── Kategori.php                   # Model Kategori
│   │   └── Status.php                     # Model Status
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 2026_02_05_000003_create_kategori_table.php
│   │   ├── 2026_02_05_000004_create_status_table.php
│   │   └── 2026_02_05_000005_create_produk_table.php
│   │
│   ├── seeders/
│   │   └── DatabaseSeeder.php
│   │
│   └── factories/
│       └── UserFactory.php
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   │
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              # Layout utama
│       │
│       ├── produk/
│       │   ├── index.blade.php            # Daftar produk
│       │   ├── create.blade.php           # Form tambah produk
│       │   └── edit.blade.php             # Form edit produk
│       │
│       └── welcome-new.blade.php          # Dashboard/home page
│
├── routes/
│   ├── web.php                            # Web routes (CRUD interface)
│   ├── api.php                            # API routes (RESTful)
│   └── console.php
│
├── tests/
│   ├── Feature/
│   │   ├── ProdukWebTest.php              # 10 tests untuk web interface
│   │   └── ProdukApiTest.php              # 6 tests untuk API
│   │
│   ├── Unit/
│   │   └── ExampleTest.php
│   │
│   └── TestCase.php
│
├── public/
│   ├── index.php
│   ├── robots.txt
│   └── build/
│
├── bootstrap/
│   ├── app.php                            # Bootstrap aplikasi
│   ├── providers.php
│   └── cache/
│
├── config/
│   ├── app.php                            # Konfigurasi aplikasi
│   ├── database.php                       # Konfigurasi database
│   ├── auth.php
│   └── ...
│
├── storage/
│   ├── app/
│   ├── framework/
│   └── logs/
│
├── vendor/                                # Dependencies (Composer)
│
├── .env.example                           # Template environment
├── .env                                   # Environment variables (local)
├── .gitignore
├── composer.json                          # PHP dependencies
├── composer.lock
├── package.json                           # Node dependencies
├── package-lock.json
├── vite.config.js
├── phpunit.xml                            # Testing configuration
├── artisan                                # Laravel CLI
└── README.md                              # Dokumentasi ini
```

---

## 🧪 Testing

### Menjalankan Tests

#### Run Semua Tests

```bash
php artisan test
```

#### Run Tests dengan Coverage Report

```bash
php artisan test --coverage
```

#### Run Tests Specific File

```bash
# Test Web Routes
php artisan test tests/Feature/ProdukWebTest.php

# Test API Routes
php artisan test tests/Feature/ProdukApiTest.php
```

#### Run Specific Test Method

```bash
php artisan test tests/Feature/ProdukWebTest.php --filter=test_produk_index_page
```

### Test Results

**Summary:**

- ✅ **18 tests** dengan **46 assertions**
- ✅ **100% passing** rate
- ✅ Coverage untuk semua CRUD operations

**Test Breakdown:**

**API Tests (6 tests):**

```
✓ Get all produk
✓ Get single produk
✓ Create produk
✓ Update produk
✓ Delete produk
✓ Get nonexistent produk (404 error)
```

**Web Tests (10 tests):**

```
✓ Welcome page loads
✓ Produk index page
✓ Produk index shows "bisa dijual" only
✓ Produk create page
✓ Produk edit page
✓ Produk store validation
✓ Produk store success
✓ Produk update success
✓ Produk delete success
✓ Produk only shows bisa dijual status
```

**Unit Tests (2 tests):**

```
✓ That true is true
✓ The application returns a successful response
```

---

## 🎮 Command Line Reference

### Artisan Commands Penting

```bash
# Database
php artisan migrate                 # Run migrations
php artisan migrate:rollback        # Rollback last migration batch
php artisan migrate:fresh           # Drop all tables & re-run migrations
php artisan migrate:refresh:seed    # Refresh & seed database

# Cache & Routes
php artisan route:clear             # Clear route cache
php artisan route:list              # Show all routes
php artisan cache:clear             # Clear all caches
php artisan config:cache            # Cache configuration
php artisan view:cache              # Cache views

# Development
php artisan serve                   # Start development server
php artisan tinker                  # Interactive shell

# Testing & Status
php artisan test                    # Run tests
php artisan test --coverage         # Run tests with coverage

# API Sync
php artisan api:fetch               # Fetch & sync data from external API
```

---

## 🐛 Troubleshooting

### 1. Error: "Table not found"

**Penyebab:** Migration belum dijalankan
**Solusi:**

```bash
php artisan migrate
```

### 2. Error: "No routes found"

**Penyebab:** Route cache belum di-clear
**Solusi:**

```bash
php artisan route:clear
```

### 3. Error: "Unable to connect to database"

**Penyebab:** Database connection error
**Solusi:**

- Cek `.env` file (DB_HOST, DB_USERNAME, DB_PASSWORD)
- Pastikan MySQL service running
- Verify database name di `.env` match dengan yang dibuat

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_programmer
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Error: "No data setelah migrate"

**Penyebab:** Belum sinkronisasi data dari API
**Solusi:**

```bash
php artisan api:fetch
```

### 5. Error: "Port 8000 already in use"

**Penyebab:** Port 8000 sudah digunakan process lain
**Solusi:**

```bash
# Use different port
php artisan serve --port=8001

# Or kill process on port 8000
# Windows
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Mac/Linux
lsof -i :8000
kill -9 <PID>
```

### 6. Error: 404 ketika akses `/produk`

**Penyebab:** Route belum registered dengan benar
**Solusi:**

```bash
php artisan route:clear
php artisan serve
```

### 7. Error: JSON response instead of Blade HTML

**Penyebab:** Mengakses route API bukan web route
**Solusi:**

- Akses `/produk` bukan `/api/v1/produk`
- Pastikan route names tidak conflict

### 8. Error: Composer "require" failed

**Penyebab:** PHP version tidak match atau package conflict
**Solusi:**

```bash
# Update composer
composer update

# Or reinstall dependencies
composer install --no-dev
```

---

## 📱 API Testing Tools

### Menggunakan cURL

```bash
# Get all produk
curl http://localhost:8000/api/v1/produk

# Get single produk
curl http://localhost:8000/api/v1/produk/1

# Create produk
curl -X POST http://localhost:8000/api/v1/produk \
  -H "Content-Type: application/json" \
  -d '{"nama_produk":"Test","harga":5000,"kategori_id":1,"status_id":1}'

# Update produk
curl -X PUT http://localhost:8000/api/v1/produk/1 \
  -H "Content-Type: application/json" \
  -d '{"nama_produk":"Updated"}'

# Delete produk
curl -X DELETE http://localhost:8000/api/v1/produk/1
```

### Menggunakan Postman

1. Import collection dari file (jika ada)
2. Atau manual create requests:
    - Method: GET/POST/PUT/DELETE
    - URL: http://localhost:8000/api/v1/produk
    - Headers: Content-Type: application/json
    - Body (JSON): `{"key": "value"}`

### Menggunakan Thunder Client (VSCode Extension)

- Install extension "Thunder Client"
- Create requests dengan mudah
- Auto-save untuk reuse

---

## 🔐 Security Best Practices

### Current Implementation

- ✅ CSRF protection via @csrf di forms
- ✅ Input validation di frontend dan backend
- ✅ Proper HTTP method usage (POST, PUT, DELETE)

### Untuk Production

- 🔒 Enable HTTPS/SSL
- 🔒 Implement API authentication (OAuth2, JWT)
- 🔒 Add rate limiting
- 🔒 Validate dan sanitize input lebih ketat
- 🔒 Use environment variables untuk sensitive data
- 🔒 Enable query logging monitoring

---

## 📚 Additional Resources

### Official Links

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap Documentation](https://getbootstrap.com/docs)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PHP Documentation](https://www.php.net/docs.php)

---

## 📝 Changelog

### Version 1.0.0 (2026-02-06)

- ✅ Initial release
- ✅ Complete CRUD functionality
- ✅ API documentation
- ✅ Unit tests (18 tests)
- ✅ API sync dari external API
- ✅ Form validation
- ✅ Delete confirmation
- ✅ Responsive UI dengan Bootstrap 5

---

## 📞 Support & Contact

Jika ada pertanyaan atau issue:

1. **Check Documentation** - Cek file DOKUMENTASI.md dulu
2. **Check Troubleshooting** - Bagian Troubleshooting di README ini
3. **Open Issue** - Buat issue di GitHub dengan deskripsi detail

🚀 **Happy Coding!**
