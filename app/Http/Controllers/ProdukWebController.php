<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Status;
use Illuminate\Http\Request;

class ProdukWebController extends Controller
{
    // Tampilkan daftar produk dengan status "bisa dijual"
    public function index()
    {
        $produk = Produk::with(['kategori', 'status'])
            ->whereHas('status', function ($query) {
                $query->where('nama_status', 'bisa dijual');
            })
            ->get();

        return view('produk.index', compact('produk'));
    }

    // Form tambah produk
    public function create()
    {
        $kategori = Kategori::all();
        $status = Status::where('nama_status', 'bisa dijual')->get();

        return view('produk.create', compact('kategori', 'status'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|min:3',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori,id_kategori',
            'status_id' => 'required|exists:status,id_status',
        ], [
            'nama_produk.required' => 'Nama produk harus diisi',
            'nama_produk.min' => 'Nama produk minimal 3 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
            'kategori_id.required' => 'Kategori harus dipilih',
            'status_id.required' => 'Status harus dipilih',
        ]);

        Produk::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // Form edit produk
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        $status = Status::where('nama_status', 'bisa dijual')->get();

        return view('produk.edit', compact('produk', 'kategori', 'status'));
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|min:3',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori,id_kategori',
            'status_id' => 'required|exists:status,id_status',
        ], [
            'nama_produk.required' => 'Nama produk harus diisi',
            'nama_produk.min' => 'Nama produk minimal 3 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
            'kategori_id.required' => 'Kategori harus dipilih',
            'status_id.required' => 'Status harus dipilih',
        ]);

        $produk->update($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    // Hapus produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
