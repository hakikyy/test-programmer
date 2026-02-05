<?php

namespace App\Http\Controllers\API;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // GET all produk
    public function index()
    {
        $produk = Produk::with(['kategori', 'status'])->get();

        return response()->json([
            'success' => true,
            'data' => $produk,
        ]);
    }

    // GET single produk
    public function show($id)
    {
        $produk = Produk::with(['kategori', 'status'])->find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $produk,
        ]);
    }

    // CREATE produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori,id_kategori',
            'status_id' => 'required|exists:status,id_status',
        ]);

        $produk = Produk::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk->load(['kategori', 'status']),
        ], 201);
    }

    // UPDATE produk
    public function update(Request $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama_produk' => 'sometimes|string',
            'harga' => 'sometimes|numeric|min:0',
            'kategori_id' => 'sometimes|exists:kategori,id_kategori',
            'status_id' => 'sometimes|exists:status,id_status',
        ]);

        $produk->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data' => $produk->load(['kategori', 'status']),
        ]);
    }

    // DELETE produk
    public function destroy($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus',
        ]);
    }
}
