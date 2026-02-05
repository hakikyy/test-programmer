# Manajemen Produk - Dokumentasi Lengkap

## Ringkasan Proyek

Sistem informasi manajemen produk berbasis web dengan fitur CRUD (Create, Read, Update, Delete) lengkap. Aplikasi ini menggunakan Laravel 11 sebagai framework backend, Bootstrap 5 untuk UI, dan MySQL untuk database.

---

## Fitur Utama

### ✅ 1. Tampilkan Data Produk Status "Bisa Dijual"

- Menampilkan hanya produk dengan status **"bisa dijual"**
- Daftar produk menampilkan:
    - Nomor/No urut
    - Nama Produk
    - Kategori (badge biru)
    - Harga (format Rp)
    - Status (badge hijau - Bisa Dijual)
- Jumlah total produk yang ditampilkan

### ✅ 2. Tambah Produk Baru

- Form lengkap dengan validasi:
    - **Nama Produk**: Wajib diisi, minimal 3 karakter
    - **Harga**: Wajib berupa angka positif
    - **Kategori**: Pilih dari dropdown yang tersedia
    - **Status**: Pilih status (meski hanya "Bisa Dijual" yang ditampilkan)
- Validasi di frontend (JavaScript) dan backend (Laravel)
- Pesan error yang jelas jika validasi gagal
- Tombol Simpan dan Batal

### ✅ 3. Edit Produk

- Form pre-fill dengan data produk yang ada
- Validasi sama seperti form tambah
- Menampilkan informasi produk (ID, waktu dibuat, terakhir diubah)
- Tombol Simpan Perubahan dan Batal

### ✅ 4. Hapus Produk

- Tombol Hapus di setiap baris produk
- **Konfirmasi alert** sebelum menghapus:
    ```javascript
    Apakah Anda yakin ingin menghapus produk "[Nama Produk]"?
    Tindakan ini tidak dapat dibatalkan.
    ```
- Produk dihapus jika user klik OK di confirm dialog
- Redirect ke halaman daftar produk setelah berhasil dihapus

### ✅ 5. Sinkronisasi dari API Eksternal

- Command: `php artisan api:fetch`
- Mengambil data dari: `https://recruitment.fastprint.co.id/tes/api_tes_programmer`
- Sinkronisasi otomatis:
    - Kategori
    - Status
    - Produk beserta relasinya
- Menampilkan progress bar dan jumlah data yang berhasil

---

## Struktur Database

### Tabel: kategori

```sql
- id_kategori (PRIMARY KEY, AUTO INCREMENT)
- nama_kategori (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Tabel: status

```sql
- id_status (PRIMARY KEY, AUTO INCREMENT)
- nama_status (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Tabel: produk

```sql
- id_produk (PRIMARY KEY, AUTO INCREMENT)
- nama_produk (VARCHAR)
- harga (DECIMAL)
- kategori_id (FOREIGN KEY → kategori.id_kategori)
- status_id (FOREIGN KEY → status.id_status)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

---

## Struktur Folder

```
app/
├── Console/Commands/
│   └── FetchApiData.php              # Command untuk sinkronisasi API
├── Http/Controllers/
│   ├── ProdukController.php          # API Controller
│   ├── ProdukWebController.php       # Web Controller (CRUD)
│   ├── KategoriController.php        # API Controller
│   └── StatusController.php          # API Controller
├── Models/
│   ├── Produk.php                    # Model Produk
│   ├── Kategori.php                  # Model Kategori
│   └── Status.php                    # Model Status
│
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php             # Layout utama
│   ├── produk/
│   │   ├── index.blade.php           # Daftar produk
│   │   ├── create.blade.php          # Form tambah
│   │   └── edit.blade.php            # Form edit
│   └── welcome-new.blade.php         # Dashboard utama
│
routes/
├── web.php                           # Web routes (CRUD)
└── api.php                           # API routes (RESTful)

tests/
├── Feature/
│   ├── ProdukWebTest.php             # Test web routes
│   └── ProdukApiTest.php             # Test API routes
```

---

## Penggunaan

### 1. Setup Awal

```bash
# Install dependencies
composer install

# Copy .env file
cp .env.example .env

# Generate app key
php artisan key:generate

# Migrate database
php artisan migrate

# Sync data dari API eksternal
php artisan api:fetch
```

### 2. Jalankan Server

```bash
php artisan serve --port=8000
```

Akses aplikasi di: `http://localhost:8000`

### 3. Sinkronisasi Data

```bash
php artisan api:fetch
```

### 4. Jalankan Tests

```bash
# Test semua
php artisan test

# Test hanya web routes
php artisan test tests/Feature/ProdukWebTest.php

# Test hanya API routes
php artisan test tests/Feature/ProdukApiTest.php
```

---

## Web Routes (CRUD Interface)

| Method | Route               | Deskripsi                   |
| ------ | ------------------- | --------------------------- |
| GET    | `/`                 | Halaman welcome/dashboard   |
| GET    | `/produk`           | Daftar produk (bisa dijual) |
| GET    | `/produk/create`    | Form tambah produk          |
| POST   | `/produk`           | Simpan produk baru          |
| GET    | `/produk/{id}/edit` | Form edit produk            |
| PUT    | `/produk/{id}`      | Update produk               |
| DELETE | `/produk/{id}`      | Hapus produk                |

---

## API Routes (RESTful)

### Produk Endpoints

```
GET    /api/produk              # Get all produk
GET    /api/produk/{id}         # Get single produk
POST   /api/produk              # Create produk
PUT    /api/produk/{id}         # Update produk
DELETE /api/produk/{id}         # Delete produk
```

### Kategori Endpoints

```
GET    /api/kategori            # Get all kategori
GET    /api/kategori/{id}       # Get single kategori
POST   /api/kategori            # Create kategori
PUT    /api/kategori/{id}       # Update kategori
DELETE /api/kategori/{id}       # Delete kategori
```

### Status Endpoints

```
GET    /api/status              # Get all status
GET    /api/status/{id}         # Get single status
POST   /api/status              # Create status
PUT    /api/status/{id}         # Update status
DELETE /api/status/{id}         # Delete status
```

---

## Validasi Form

### Frontend (JavaScript)

- Validasi real-time saat mengisi form
- Check nama produk minimum 3 karakter
- Check harga berupa angka positif
- Alert jika ada field yang kosong atau tidak valid

### Backend (Laravel)

```php
'nama_produk' => 'required|string|min:3',
'harga' => 'required|numeric|min:0',
'kategori_id' => 'required|exists:kategori,id_kategori',
'status_id' => 'required|exists:status,id_status',
```

---

## Konfirmasi Hapus

Ketika user mengklik tombol Hapus:

```javascript
if (
    confirm(
        `Apakah Anda yakin ingin menghapus produk "${name}"?\n\nTindakan ini tidak dapat dibatalkan.`,
    )
) {
    // Submit form delete
    form.submit();
}
```

---

## Data yang Tersimpan

Setelah menjalankan `php artisan api:fetch`:

- ✅ **30 Produk** dari API eksternal
- ✅ **7 Kategori** (L QUEENLY, L MTH AKSESORIS (IM), etc)
- ✅ **2 Status** (bisa dijual, tidak bisa dijual)

---

## Testing Results

### API Tests: ✅ 6 PASSED

- Get all produk
- Get single produk
- Create produk
- Update produk
- Delete produk
- Get nonexistent produk

### Web Tests: ✅ 10 PASSED

- Welcome page loads
- Produk index page
- Produk index shows "bisa dijual"
- Produk create page
- Produk edit page
- Produk store validation
- Produk store success
- Produk update success
- Produk delete success
- Produk only shows "bisa dijual" status

---

## Tampilan UI

### Dashboard

- Background gradient biru ungu
- Menampilkan informasi sistem
- Link ke daftar produk

### Navbar

- Logo "Manajemen Produk"
- Link "Daftar Produk"
- Link "Tambah Produk"

### Daftar Produk (Index)

- Tabel dengan kolom: No, Nama, Kategori, Harga, Status, Aksi
- Tombol Edit (warning) dan Hapus (danger)
- Alert success jika berhasil ditambah/diupdate/dihapus
- Badge untuk Kategori (biru) dan Status (hijau)
- Format harga dengan Rp dan separator ribu

### Form Tambah/Edit

- Field input: Nama Produk, Harga
- Dropdown: Kategori, Status
- Validasi message yang jelas
- Sidebar info dengan petunjuk pengisian
- Tombol Simpan dan Batal

---

## Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5, JavaScript
- **Database**: MySQL
- **HTTP Client**: Laravel HTTP Client
- **Testing**: PHPUnit dengan Laravel Testing
- **Icons**: Bootstrap Icons
- **Fonts**: Google Fonts (via Bootstrap CDN)

---

## Author

Developed dengan ❤️ menggunakan Laravel & Bootstrap

**Tanggal**: 5 Februari 2026  
**Status**: ✅ Production Ready
