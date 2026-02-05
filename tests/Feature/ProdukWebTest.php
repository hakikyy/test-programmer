<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Status;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProdukWebTest extends TestCase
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
        $this->status = Status::create(['nama_status' => 'bisa dijual']);
        $this->produk = Produk::create([
            'nama_produk' => 'Test Produk',
            'harga' => 10000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $this->status->id_status,
        ]);
    }

    public function test_welcome_page_loads()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_produk_index_page()
    {
        $response = $this->get('/produk');
        $response->assertStatus(200);
        $response->assertViewIs('produk.index');
    }

    public function test_produk_index_shows_produk_bisa_dijual()
    {
        $response = $this->get('/produk');
        $response->assertSee('Test Produk');
        $response->assertViewHas('produk');
    }

    public function test_produk_create_page()
    {
        $response = $this->get('/produk/create');
        $response->assertStatus(200);
        $response->assertViewIs('produk.create');
    }

    public function test_produk_edit_page()
    {
        $response = $this->get('/produk/' . $this->produk->id_produk . '/edit');
        $response->assertStatus(200);
        $response->assertViewIs('produk.edit');
        $response->assertSee('Test Produk');
    }

    public function test_produk_store_validation()
    {
        $response = $this->post('/produk', [
            'nama_produk' => '',
            'harga' => '',
            'kategori_id' => '',
            'status_id' => '',
        ]);

        $response->assertSessionHasErrors([
            'nama_produk',
            'harga',
            'kategori_id',
            'status_id',
        ]);
    }

    public function test_produk_store_success()
    {
        $response = $this->post('/produk', [
            'nama_produk' => 'Produk Baru',
            'harga' => 25000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $this->status->id_status,
        ]);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Produk Baru',
            'harga' => 25000,
        ]);
    }

    public function test_produk_update_success()
    {
        $response = $this->put('/produk/' . $this->produk->id_produk, [
            'nama_produk' => 'Produk Updated',
            'harga' => 15000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $this->status->id_status,
        ]);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'id_produk' => $this->produk->id_produk,
            'nama_produk' => 'Produk Updated',
            'harga' => 15000,
        ]);
    }

    public function test_produk_delete_success()
    {
        $id = $this->produk->id_produk;

        $response = $this->delete('/produk/' . $id);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseMissing('produk', [
            'id_produk' => $id,
        ]);
    }

    public function test_produk_only_shows_bisa_dijual_status()
    {
        // Create another status and produk
        $otherStatus = Status::create(['nama_status' => 'tidak bisa dijual']);
        $otherProduk = Produk::create([
            'nama_produk' => 'Other Produk',
            'harga' => 20000,
            'kategori_id' => $this->kategori->id_kategori,
            'status_id' => $otherStatus->id_status,
        ]);

        $response = $this->get('/produk');
        $response->assertSee('Test Produk');
        $response->assertDontSee('Other Produk');
    }
}
