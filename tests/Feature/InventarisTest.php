<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InventarisTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('penjualan_langsung');
        Schema::dropIfExists('barang_masuk');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('nama_lengkap', 100);
            $table->string('role', 20)->default('admin');
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 100);
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->increments('id_barang');
            $table->unsignedInteger('id_kategori');
            $table->string('kode_barang', 30)->unique();
            $table->string('nama_barang', 100);
            $table->decimal('harga_beli', 12, 2)->default(0);
            $table->decimal('harga_jual', 12, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
        });

        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->increments('id_masuk');
            $table->unsignedInteger('id_barang');
            $table->unsignedInteger('id_user')->default(1);
            $table->date('tanggal');
            $table->integer('jumlah');
        });

        Schema::create('penjualan_langsung', function (Blueprint $table) {
            $table->increments('id_penjualan');
            $table->unsignedInteger('id_barang');
            $table->unsignedInteger('id_user')->default(1);
            $table->date('tanggal');
            $table->integer('jumlah');
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_pelanggan')->default(1);
            $table->unsignedInteger('id_user')->nullable();
            $table->dateTime('tanggal_pesan');
            $table->decimal('total', 12, 2)->default(0);
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail_pesanan');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_barang');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
        });

        DB::table('users')->insert([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Admin Toko',
            'role' => 'admin',
        ]);
    }

    public function test_dashboard_renders_dynamic_statistics_and_low_stock_items(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Beras & Biji-bijian']);
        $aman = Barang::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_barang' => 'BRS-001',
            'nama_barang' => 'Beras Pandan Wangi',
            'harga_beli' => 60000,
            'harga_jual' => 68000,
            'stok' => 25,
            'stok_minimum' => 10,
        ]);
        $menipis = Barang::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_barang' => 'BRS-002',
            'nama_barang' => 'Beras Ramos Setra',
            'harga_beli' => 58000,
            'harga_jual' => 65000,
            'stok' => 4,
            'stok_minimum' => 10,
        ]);

        $today = Carbon::today()->toDateString();
        DB::table('barang_masuk')->insert([
            'id_barang' => $aman->id_barang,
            'tanggal' => $today,
            'jumlah' => 15,
        ]);
        DB::table('penjualan_langsung')->insert([
            'id_barang' => $menipis->id_barang,
            'tanggal' => $today,
            'jumlah' => 3,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Total Jenis Barang');
        $response->assertSee('Stok Menipis');
        $response->assertSee('Transaksi Hari Ini');
        $response->assertSee('Grafik Pergerakan Stok');
        $response->assertSee('Beras Ramos Setra');
        $response->assertSee('4 unit');

        // Also test period filter
        $this->get('/?periode=12_bulan')->assertStatus(200);
        $this->get('/?periode=tahun_ini')->assertStatus(200);
    }

    public function test_barang_crud_search_filter_and_validation(): void
    {
        $kat1 = Kategori::create(['nama_kategori' => 'Minyak & Lemak']);
        $kat2 = Kategori::create(['nama_kategori' => 'Gula & Pemanis']);

        // Store valid barang
        $storeResponse = $this->post('/barang', [
            'id_kategori' => $kat1->id_kategori,
            'kode_barang' => 'MYK-001',
            'nama_barang' => 'Minyak Goreng Bimoli 2L',
            'harga_beli' => 32000,
            'harga_jual' => 37000,
            'stok' => 20,
            'stok_minimum' => 5,
        ]);
        $storeResponse->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', ['kode_barang' => 'MYK-001']);

        // Store duplicate kode_barang fails cleanly
        $dupResponse = $this->post('/barang', [
            'id_kategori' => $kat1->id_kategori,
            'kode_barang' => 'MYK-001',
            'nama_barang' => 'Duplikat',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 10,
            'stok_minimum' => 2,
        ]);
        $dupResponse->assertSessionHasErrors('kode_barang', null, 'barangStore');

        // Store second item in second category
        $this->post('/barang', [
            'id_kategori' => $kat2->id_kategori,
            'kode_barang' => 'GUL-001',
            'nama_barang' => 'Gula Pasir Gulaku',
            'harga_beli' => 15000,
            'harga_jual' => 17500,
            'stok' => 3,
            'stok_minimum' => 10,
        ])->assertRedirect(route('barang.index'));

        // Consume flash message on initial visit, then verify search and category filter
        $this->get('/barang')->assertStatus(200);

        $this->get('/barang?search=Bimoli')
            ->assertStatus(200)
            ->assertSee('Minyak Goreng Bimoli 2L')
            ->assertDontSee('Gula Pasir Gulaku');

        $this->get('/barang?kategori_id=' . $kat2->id_kategori)
            ->assertStatus(200)
            ->assertSee('Gula Pasir Gulaku')
            ->assertDontSee('Minyak Goreng Bimoli 2L');

        // Update barang
        $bimoli = Barang::where('kode_barang', 'MYK-001')->firstOrFail();
        $this->put('/barang/' . $bimoli->id_barang, [
            'id_kategori' => $kat1->id_kategori,
            'kode_barang' => 'MYK-001',
            'nama_barang' => 'Minyak Goreng Bimoli 2L Baru',
            'harga_beli' => 33000,
            'harga_jual' => 38500,
            'stok' => 25,
            'stok_minimum' => 6,
        ])->assertRedirect();

        $this->assertDatabaseHas('barang', ['nama_barang' => 'Minyak Goreng Bimoli 2L Baru', 'stok' => 25]);

        // Delete barang without transaction history succeeds
        $this->delete('/barang/' . $bimoli->id_barang)->assertRedirect();
        $this->assertDatabaseMissing('barang', ['id_barang' => $bimoli->id_barang]);

        // Delete barang WITH transaction history also cleans up references and succeeds
        $gula = Barang::where('kode_barang', 'GUL-001')->firstOrFail();
        DB::table('barang_masuk')->insert([
            'id_barang' => $gula->id_barang,
            'tanggal' => Carbon::today()->toDateString(),
            'jumlah' => 10,
        ]);

        $this->delete('/barang/' . $gula->id_barang)
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('barang', ['id_barang' => $gula->id_barang]);
        $this->assertDatabaseMissing('barang_masuk', ['id_barang' => $gula->id_barang]);
    }

    public function test_kategori_crud_and_restrict_delete_guard(): void
    {
        $this->post('/kategori', ['nama_kategori' => 'Tepung & Bumbu'])
            ->assertRedirect(route('barang.index'));

        $kategori = Kategori::where('nama_kategori', 'Tepung & Bumbu')->firstOrFail();

        $this->put('/kategori/' . $kategori->id_kategori, ['nama_kategori' => 'Tepung & Rempah'])
            ->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Tepung & Rempah']);

        // Attach a barang so delete is blocked
        $barang = Barang::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_barang' => 'TPG-001',
            'nama_barang' => 'Tepung Terigu',
            'harga_beli' => 10000,
            'harga_jual' => 12000,
            'stok' => 10,
            'stok_minimum' => 5,
        ]);

        $this->delete('/kategori/' . $kategori->id_kategori)
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id_kategori' => $kategori->id_kategori]);

        // Remove barang, then delete category succeeds
        $barang->delete();
        $this->delete('/kategori/' . $kategori->id_kategori)
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_logout_and_login_flow(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));
        $this->get('/')->assertRedirect(route('login'));

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('dashboard'));

        $this->get('/')->assertStatus(200);
    }

    public function test_pengelolaan_kategori_page_crud_search_pagination_and_guard(): void
    {
        $kat1 = Kategori::create(['nama_kategori' => 'Beras & Biji-bijian']);
        $kat2 = Kategori::create(['nama_kategori' => 'Minyak Goreng']);
        $kat3 = Kategori::create(['nama_kategori' => 'Gula & Garam']);
        $kat4 = Kategori::create(['nama_kategori' => 'Susu & Telur']);
        $kat5 = Kategori::create(['nama_kategori' => 'Tepung Terigu']);
        $kat6 = Kategori::create(['nama_kategori' => 'Zat Bumbu']);

        Barang::create([
            'id_kategori' => $kat1->id_kategori,
            'kode_barang' => 'BRS-100',
            'nama_barang' => 'Beras Super 5kg',
            'harga_beli' => 60000,
            'harga_jual' => 70000,
            'stok' => 15,
            'stok_minimum' => 5,
        ]);

        // Page renders header, total badge, and item count
        $this->get('/kategori')
            ->assertStatus(200)
            ->assertSee('Kelola Kategori')
            ->assertSee('Total Kategori: 6')
            ->assertSee('1 barang');

        // Search works
        $this->get('/kategori?search=Minyak')
            ->assertStatus(200)
            ->assertSee('Minyak Goreng')
            ->assertDontSee('Gula &amp; Garam', false);

        // Pagination works
        $this->get('/kategori?per_page=5&page=2')
            ->assertStatus(200)
            ->assertSee('Zat Bumbu');

        // Store from kategori_page
        $this->post('/kategori', [
            'source' => 'kategori_page',
            'nama_kategori' => 'Kopi & Teh',
        ])->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Kopi & Teh']);

        // Validation error on duplicate from kategori_page
        $this->post('/kategori', [
            'source' => 'kategori_page',
            'nama_kategori' => 'Kopi & Teh',
        ])->assertSessionHasErrors('nama_kategori', null, 'kategoriPage')
            ->assertSessionHas('kategori_modal_mode', 'create');

        // Update from kategori_page
        $kopi = Kategori::where('nama_kategori', 'Kopi & Teh')->firstOrFail();
        $this->put('/kategori/' . $kopi->id_kategori, [
            'source' => 'kategori_page',
            'nama_kategori' => 'Minuman Hangat',
        ])->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Minuman Hangat']);

        // Delete blocked when category has related barang
        $this->delete('/kategori/' . $kat1->id_kategori, ['source' => 'kategori_page'])
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id_kategori' => $kat1->id_kategori]);

        // Delete succeeds when category has no barang
        $this->delete('/kategori/' . $kopi->id_kategori, ['source' => 'kategori_page'])
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('kategori', ['id_kategori' => $kopi->id_kategori]);
    }
}
