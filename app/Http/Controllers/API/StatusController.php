<?php

namespace App\Http\Controllers\API;

use App\Models\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    // GET all status
    public function index()
    {
        $status = Status::with('produk')->get();

        return response()->json([
            'success' => true,
            'data' => $status,
        ]);
    }

    // GET single status
    public function show($id)
    {
        $status = Status::with('produk')->find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $status,
        ]);
    }

    // CREATE status
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_status' => 'required|string|unique:status',
        ]);

        $status = Status::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil ditambahkan',
            'data' => $status,
        ], 201);
    }

    // UPDATE status
    public function update(Request $request, $id)
    {
        $status = Status::find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama_status' => 'sometimes|string|unique:status',
        ]);

        $status->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui',
            'data' => $status,
        ]);
    }

    // DELETE status
    public function destroy($id)
    {
        $status = Status::find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak ditemukan',
            ], 404);
        }

        $status->delete();

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil dihapus',
        ]);
    }
}
