<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .welcome-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }

        .welcome-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .welcome-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .btn-group-vertical .btn {
            border-radius: 0;
            padding: 15px 20px;
            font-size: 1.05rem;
            text-align: left;
        }

        .btn-group-vertical .btn:first-child {
            border-radius: 0 0 0 0;
        }

        .btn-group-vertical .btn:last-child {
            border-radius: 0 0 10px 10px;
        }

        .feature-list {
            list-style: none;
            padding-left: 0;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list i {
            color: #667eea;
            margin-right: 10px;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="welcome-header">
                        <i class="bi bi-box" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
                        <h1>Manajemen Produk</h1>
                        <p>Sistem Informasi Penjualan Produk</p>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="mb-3">Fitur Utama:</h5>
                        <ul class="feature-list mb-4">
                            <li><i class="bi bi-list-check"></i> Tampilkan daftar produk yang bisa dijual</li>
                            <li><i class="bi bi-plus-circle"></i> Tambah produk baru</li>
                            <li><i class="bi bi-pencil-square"></i> Edit informasi produk</li>
                            <li><i class="bi bi-trash"></i> Hapus produk dengan konfirmasi</li>
                            <li><i class="bi bi-check-circle"></i> Validasi form otomatis</li>
                            <li><i class="bi bi-api"></i> API RESTful untuk integrasi</li>
                        </ul>

                        <div class="d-grid gap-2">
                            <a href="{{ route('produk.index') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-arrow-right"></i> Masuk ke Daftar Produk
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <small class="text-white">
                        &copy; 2026 Manajemen Produk | Sistem Informasi Penjualan
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>