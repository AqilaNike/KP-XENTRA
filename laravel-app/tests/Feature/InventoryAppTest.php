<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\Pelanggan;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\RiwayatStok;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InventoryAppTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('CV XENTRA MESIN LAUNDRY');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Operasional Stok');
    }

    public function test_owner_can_login_and_access_executive_monitoring(): void
    {
        $owner = User::where('role', 'Owner')->first();

        $response = $this->actingAs($owner)->get('/owner/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pemantauan Eksekutif & Valuasi Persediaan');
    }

    public function test_strict_rbac_owner_cannot_access_operational_barang_crud(): void
    {
        $owner = User::where('role', 'Owner')->first();

        // Owner trying to access barang index should be blocked and redirected
        $response = $this->actingAs($owner)->get('/barang');
        $response->assertRedirect(route('owner.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_strict_rbac_admin_cannot_access_owner_dashboard(): void
    {
        $admin = User::where('role', 'Admin')->first();

        // Admin trying to access owner dashboard should be blocked and redirected
        $response = $this->actingAs($admin)->get('/owner/dashboard');
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_both_admin_and_owner_can_access_laporan_persediaan(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $owner = User::where('role', 'Owner')->first();

        $resAdmin = $this->actingAs($admin)->get('/laporan/persediaan');
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('Laporan Persediaan & Valuasi Persediaan');

        $resOwner = $this->actingAs($owner)->get('/laporan/persediaan');
        $resOwner->assertStatus(200);
        $resOwner->assertSee('Laporan Persediaan & Valuasi Persediaan');
    }

    public function test_stok_masuk_increments_inventory_and_logs_audit(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $barang = Barang::first();
        $pemasok = Pemasok::first();
        $initialStock = $barang->stok;
        $qtyMasuk = 5;

        $kodeMasuk = 'MSK-TEST-' . uniqid();

        $response = $this->actingAs($admin)->post('/stok-masuk', [
            'kode_masuk' => $kodeMasuk,
            'kode_barang' => $barang->kode_barang,
            'kode_pemasok' => $pemasok->kode_pemasok,
            'tanggal_masuk' => date('Y-m-d'),
            'jumlah' => $qtyMasuk,
            'keterangan' => 'Pengujian otomatis stok masuk',
        ]);

        $response->assertRedirect(route('stok-masuk.index'));

        // Verify stock updated in DB
        $barang->refresh();
        $this->assertEquals($initialStock + $qtyMasuk, $barang->stok);

        // Verify riwayat log created
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_barang' => $barang->kode_barang,
            'jenis_transaksi' => 'Masuk',
            'jumlah' => $qtyMasuk,
            'stok_sesudah' => $initialStock + $qtyMasuk,
        ]);
    }

    public function test_stok_keluar_rejects_when_quantity_exceeds_stock(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $barang = Barang::first();
        $pelanggan = Pelanggan::first();

        // Set requested quantity greater than current stock
        $excessiveQty = $barang->stok + 999;
        $initialStock = $barang->stok;

        $response = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => 'KLR-TEST-' . uniqid(),
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'tanggal_keluar' => date('Y-m-d'),
            'keterangan' => 'Pengujian stok tidak mencukupi',
            'items' => [
                [
                    'kode_barang' => $barang->kode_barang,
                    'jumlah' => $excessiveQty,
                ]
            ],
        ]);

        // Must redirect back with error
        $response->assertSessionHas('error');

        // Stock must remain unchanged
        $barang->refresh();
        $this->assertEquals($initialStock, $barang->stok);
    }

    public function test_stok_keluar_success_decrements_stock_and_logs(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $barang = Barang::where('stok', '>=', 2)->first();
        $pelanggan = Pelanggan::first();
        $initialStock = $barang->stok;
        $qtyKeluar = 2;

        $kodeKeluar = 'KLR-TEST-' . uniqid();

        $response = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => $kodeKeluar,
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'tanggal_keluar' => date('Y-m-d'),
            'keterangan' => 'Pengujian pengeluaran sukses',
            'items' => [
                [
                    'kode_barang' => $barang->kode_barang,
                    'jumlah' => $qtyKeluar,
                ]
            ],
        ]);

        $response->assertRedirect(route('stok-keluar.index'));

        // Verify stock decremented
        $barang->refresh();
        $this->assertEquals($initialStock - $qtyKeluar, $barang->stok);

        // Verify riwayat audit log created
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_barang' => $barang->kode_barang,
            'jenis_transaksi' => 'Keluar',
            'jumlah' => $qtyKeluar,
            'stok_sesudah' => $initialStock - $qtyKeluar,
        ]);
    }

    public function test_laporan_index_page_displays_history_pengeluaran(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Halaman Laporan');
        $response->assertSee('History Pengeluaran per Bulan');
        $response->assertSee('QTY KELUAR');
        $response->assertSee('TOTAL PENGELUARAN');
    }

    public function test_barang_index_page_displays_data_barang(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/barang');
        $response->assertStatus(200);
        $response->assertSee('Data Barang');
    }
}
