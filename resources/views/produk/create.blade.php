@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-plus-lg"></i> Tambah Produk Baru</h1>
    <p class="text-muted">Isi form di bawah untuk menambahkan produk baru</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <strong><i class="bi bi-plus"></i> Form Input Produk</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.store') }}" method="POST" id="formProduk">
                    @csrf

                    <!-- Nama Produk -->
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">
                            <strong>Nama Produk</strong>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control @error('nama_produk') is-invalid @enderror"
                            id="nama_produk"
                            name="nama_produk"
                            placeholder="Masukkan nama produk"
                            value="{{ old('nama_produk') }}"
                            required>
                        @error('nama_produk')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                        @enderror
                        <small class="form-text text-muted">Minimal 3 karakter</small>
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <label for="harga" class="form-label">
                            <strong>Harga (Rp)</strong>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                            class="form-control @error('harga') is-invalid @enderror"
                            id="harga"
                            name="harga"
                            placeholder="Masukkan harga produk"
                            value="{{ old('harga') }}"
                            min="0"
                            step="1"
                            required>
                        @error('harga')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                        @enderror
                        <small class="form-text text-muted">Harus berupa angka, tanpa koma atau titik</small>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">
                            <strong>Kategori</strong>
                            <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('kategori_id') is-invalid @enderror"
                            id="kategori_id"
                            name="kategori_id"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ old('kategori_id') == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status_id" class="form-label">
                            <strong>Status</strong>
                            <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('status_id') is-invalid @enderror"
                            id="status_id"
                            name="status_id"
                            required>
                            <option value="">-- Pilih Status --</option>
                            @foreach ($status as $item)
                            <option value="{{ $item->id_status }}"
                                {{ old('status_id') == $item->id_status ? 'selected' : '' }}>
                                {{ $item->nama_status }}
                            </option>
                            @endforeach
                        </select>
                        @error('status_id')
                        <div class="invalid-feedback d-block">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="bi bi-save"></i> Simpan Produk
                        </button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-lg flex-grow-1">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-info-circle"></i> Petunjuk Pengisian</h6>
                <ul class="small">
                    <li><strong>Nama Produk:</strong> Harus diisi dan minimal 3 karakter</li>
                    <li><strong>Harga:</strong> Harus berupa angka, tidak boleh kosong</li>
                    <li><strong>Kategori:</strong> Pilih salah satu kategori yang tersedia</li>
                    <li><strong>Status:</strong> Hanya produk "Bisa Dijual" yang tampil di daftar</li>
                </ul>
                <hr>
                <p class="mb-0 text-danger small">
                    <strong><span class="text-danger">*</span> = Wajib diisi</strong>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Validasi form di frontend
    document.getElementById('formProduk').addEventListener('submit', function(e) {
        const namaProduk = document.getElementById('nama_produk').value.trim();
        const harga = document.getElementById('harga').value.trim();

        if (!namaProduk) {
            e.preventDefault();
            alert('Nama produk harus diisi!');
            document.getElementById('nama_produk').focus();
            return;
        }

        if (namaProduk.length < 3) {
            e.preventDefault();
            alert('Nama produk minimal 3 karakter!');
            document.getElementById('nama_produk').focus();
            return;
        }

        if (!harga) {
            e.preventDefault();
            alert('Harga harus diisi!');
            document.getElementById('harga').focus();
            return;
        }

        if (isNaN(harga) || harga < 0) {
            e.preventDefault();
            alert('Harga harus berupa angka positif!');
            document.getElementById('harga').focus();
            return;
        }
    });

    // Format harga saat input
    document.getElementById('harga').addEventListener('input', function() {
        if (this.value) {
            this.value = parseInt(this.value) || '';
        }
    });
</script>
@endsection