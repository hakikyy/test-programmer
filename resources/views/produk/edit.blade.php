@extends('layouts.app')

@section('title', 'Edit Produk - ' . $produk->nama_produk)

@section('content')
<div class="page-header">
    <h1><i class="bi bi-pencil"></i> Edit Produk</h1>
    <p class="text-muted">Ubah data produk: <strong>{{ $produk->nama_produk }}</strong></p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <strong><i class="bi bi-pencil"></i> Form Edit Produk</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" id="formProduk">
                    @csrf
                    @method('PUT')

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
                            value="{{ old('nama_produk', $produk->nama_produk) }}"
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
                            value="{{ old('harga', $produk->harga) }}"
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
                                {{ old('kategori_id', $produk->kategori_id) == $item->id_kategori ? 'selected' : '' }}>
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
                                {{ old('status_id', $produk->status_id) == $item->id_status ? 'selected' : '' }}>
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
                        <button type="submit" class="btn btn-warning btn-lg flex-grow-1">
                            <i class="bi bi-save"></i> Simpan Perubahan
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
                <h6 class="card-title"><i class="bi bi-info-circle"></i> Informasi Produk</h6>
                <p class="small mb-2">
                    <strong>ID Produk:</strong><br>
                    <code>{{ $produk->id_produk }}</code>
                </p>
                <p class="small mb-2">
                    <strong>Dibuat:</strong><br>
                    {{ $produk->created_at->format('d M Y H:i') }}
                </p>
                <p class="small mb-2">
                    <strong>Terakhir Diubah:</strong><br>
                    {{ $produk->updated_at->format('d M Y H:i') }}
                </p>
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