# API Documentation

## Available Endpoints

### PRODUK

- `GET /api/produk` - Get all produk
- `GET /api/produk/{id}` - Get single produk
- `POST /api/produk` - Create new produk
- `PUT /api/produk/{id}` - Update produk
- `DELETE /api/produk/{id}` - Delete produk

### KATEGORI

- `GET /api/kategori` - Get all kategori
- `GET /api/kategori/{id}` - Get single kategori
- `POST /api/kategori` - Create new kategori
- `PUT /api/kategori/{id}` - Update kategori
- `DELETE /api/kategori/{id}` - Delete kategori

### STATUS

- `GET /api/status` - Get all status
- `GET /api/status/{id}` - Get single status
- `POST /api/status` - Create new status
- `PUT /api/status/{id}` - Update status
- `DELETE /api/status/{id}` - Delete status

---

## PRODUK Endpoints

### GET All Produk

```
GET http://localhost:8000/api/produk
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id_produk": 1,
            "nama_produk": "Produk A",
            "harga": 12500,
            "kategori_id": 1,
            "status_id": 1,
            "created_at": "2026-02-05T...",
            "updated_at": "2026-02-05T...",
            "kategori": {
                "id_kategori": 1,
                "nama_kategori": "L QUEENLY",
                "created_at": "2026-02-05T...",
                "updated_at": "2026-02-05T..."
            },
            "status": {
                "id_status": 1,
                "nama_status": "bisa dijual",
                "created_at": "2026-02-05T...",
                "updated_at": "2026-02-05T..."
            }
        }
    ]
}
```

### GET Single Produk

```
GET http://localhost:8000/api/produk/1
```

### CREATE Produk

```
POST http://localhost:8000/api/produk
Content-Type: application/json

{
    "nama_produk": "Produk Baru",
    "harga": 25000,
    "kategori_id": 1,
    "status_id": 1
}
```

### UPDATE Produk

```
PUT http://localhost:8000/api/produk/1
Content-Type: application/json

{
    "nama_produk": "Produk Updated",
    "harga": 30000
}
```

### DELETE Produk

```
DELETE http://localhost:8000/api/produk/1
```

---

## KATEGORI Endpoints

### GET All Kategori

```
GET http://localhost:8000/api/kategori
```

### CREATE Kategori

```
POST http://localhost:8000/api/kategori
Content-Type: application/json

{
    "nama_kategori": "Kategori Baru"
}
```

### UPDATE Kategori

```
PUT http://localhost:8000/api/kategori/1
Content-Type: application/json

{
    "nama_kategori": "Kategori Updated"
}
```

### DELETE Kategori

```
DELETE http://localhost:8000/api/kategori/1
```

---

## STATUS Endpoints

### GET All Status

```
GET http://localhost:8000/api/status
```

### CREATE Status

```
POST http://localhost:8000/api/status
Content-Type: application/json

{
    "nama_status": "Status Baru"
}
```

### UPDATE Status

```
PUT http://localhost:8000/api/status/1
Content-Type: application/json

{
    "nama_status": "Status Updated"
}
```

### DELETE Status

```
DELETE http://localhost:8000/api/status/1
```

---

## Sync Data dari External API

Untuk sync/update data dari external API, jalankan command:

```bash
php artisan api:fetch
```

Command ini akan:

1. Ambil data dari https://recruitment.fastprint.co.id/tes/api_tes_programmer
2. Simpan/update kategori
3. Simpan/update status
4. Simpan/update produk beserta relasinya
