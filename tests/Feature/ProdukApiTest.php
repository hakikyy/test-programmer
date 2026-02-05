<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Status;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProdukApiTest extends TestCase
{
    use RefreshDatabase;
    protected $kategori;
    protected $status;
    protected $produk;

    public function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->kategori = Kategori::create(['nama_kategori' => 'Test Kategori']);
        $this->status = Status::create(['nama_status' => 'Test Status']);
        $this->produk = Produk::create([
            'nama_produk' => 'Test Produk',
            'harga' => 10000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $this->status->id_status,
        ]);
    }

    public function test_get_all_produk()
    {
        $response = $this->getJson('/api/v1/produk');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id_produk',
                    'nama_produk',
                    'harga',
                    'kategori_id',
                    'status_id',
                ]
            ]
        ]);
    }

    public function test_get_single_produk()
    {
        $response = $this->getJson('/api/v1/produk/' . $this->produk->id_produk);
        $response->assertStatus(200);
        $response->assertJsonPath('data.nama_produk', 'Test Produk');
    }

    public function test_create_produk()
    {
        $response = $this->postJson('/api/v1/produk', [
            'nama_produk' => 'Produk Baru',
            'harga' => 25000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $this->status->id_status,
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.nama_produk', 'Produk Baru');
    }

    public function test_update_produk()
    {
        $response = $this->putJson('/api/v1/produk/' . $this->produk->id_produk, [
            'nama_produk' => 'Produk Updated',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.nama_produk', 'Produk Updated');
    }

    public function test_delete_produk()
    {
        $id = $this->produk->id_produk;
        $response = $this->deleteJson('/api/v1/produk/' . $id);
        $response->assertStatus(200);

        $this->assertNull(Produk::find($id));
    }

    public function test_get_nonexistent_produk()
    {
        $response = $this->getJson('/api/v1/produk/99999');
        $response->assertStatus(404);
    }
}
