@extends('layouts.app')

@section('title', 'Daftar Produk - Bisa Dijual')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="bi bi-box"></i> Daftar Produk (Status: Bisa Dijual)</h1>
            <p class="text-muted">Manajemen data produk yang tersedia untuk dijual</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('produk.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
        </div>
    </div>
</div>

@if ($produk->count() > 0)
<div class="card">
    <div class="card-header bg-light">
        <div class="row align-items-center">
            <div class="col">
                <strong>Total: {{ $produk->count() }} Produk</strong>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Semua Siap Dijual</span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px">#</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th style="width: 120px">Harga</th>
                        <th style="width: 100px">Status</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $index => $item)
                    <tr>
                        <td class="fw-bold text-primary">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->nama_produk }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $item->kategori->nama_kategori }}</span>
                        </td>
                        <td>
                            <strong class="text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $item->status->nama_status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('produk.edit', $item->id_produk) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id_produk }}, '{{ $item->nama_produk }}')" title="Hapus">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-info text-center py-5">
    <i class="bi bi-inbox" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
    <h5>Tidak Ada Produk</h5>
    <p>Belum ada produk yang tersedia. <a href="{{ route('produk.create') }}">Tambah produk baru</a></p>
</div>
@endif

<!-- Hidden Form untuk Delete -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@section('scripts')
<script>
    function confirmDelete(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus produk "${name}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            const form = document.getElementById('deleteForm');
            form.action = '/produk/' + id;
            form.submit();
        }
    }
</script>
@endsection