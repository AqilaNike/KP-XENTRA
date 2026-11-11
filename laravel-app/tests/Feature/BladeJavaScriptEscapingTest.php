<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BladeJavaScriptEscapingTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_and_transaction_catalogs_safely_encode_quotes_and_newlines(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'PLG-JS-TEST',
            'nama_pelanggan' => "O'Brien \"Laundry\"",
            'kontak' => '08123456789',
            'alamat' => "Jl. Sudirman\nGedung Kedua",
            'status_member' => 'Non-member',
            'potongan_persen' => 0,
        ]);
        Pemasok::create([
            'kode_pemasok' => 'PMS-JS-TEST',
            'nama_pemasok' => "O'Brien \"Supply\"",
            'kontak' => '08123456789',
            'alamat' => "Gudang Utama\nGedung Kedua",
            'keterangan' => "Catatan 'penting'\nBaris kedua",
        ]);
        Barang::create([
            'kode_barang' => 'BRG-JS-TEST',
            'nama_barang' => "O'Brien \"Detergent\"\nLiquid",
            'kategori' => 'Bahan Kimia',
            'satuan' => 'Botol',
            'harga' => 10000,
            'stok' => 5,
            'batas_minimum' => 1,
        ]);

        $pelangganResponse = $this->actingAs($admin)->get(route('pelanggan.index'))->assertOk();
        $pelangganResponse->assertSee('window.pelangganEditData =');
        $pelangganResponse->assertSee('O\\\\u0027Brien', false);
        $pelangganResponse->assertSee('Gedung Kedua');
        $pelangganResponse->assertSee("confirm('Hapus data pelanggan ini?')", false);

        $pemasokResponse = $this->get(route('pemasok.index'))->assertOk();
        $pemasokResponse->assertSee('window.pemasokEditData =');
        $pemasokResponse->assertSee('O\\\\u0027Brien', false);
        $pemasokResponse->assertSee('Baris kedua');
        $pemasokResponse->assertSee("confirm('Hapus data pemasok ini?')", false);

        $barangList = collect([Barang::where('kode_barang', 'BRG-JS-TEST')->firstOrFail()]);
        $stokMasukResponse = $this->view('stok-masuk.create', [
            'barangList' => $barangList,
            'pemasokList' => collect(),
            'kodeMasuk' => 'MSK-JS-TEST',
        ]);
        $stokMasukResponse->assertSee('window.stokMasukBarangData =');
        $stokMasukResponse->assertSee('O\\\\u0027Brien', false);

        $stokKeluarResponse = $this->view('stok-keluar.create', [
            'barangList' => $barangList,
            'pelangganList' => collect([$pelanggan]),
            'kodeKeluar' => 'KLR-JS-TEST',
        ]);
        $stokKeluarResponse->assertSee('window.stokKeluarBarangData =');
        $stokKeluarResponse->assertSee('O\\\\u0027Brien', false);
    }

    public function test_barang_archive_confirmation_is_present_even_without_transactions(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        Barang::create([
            'kode_barang' => 'BRG-NO-TRANSACTIONS',
            'nama_barang' => "O'Brien \"No History\"",
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 0,
            'batas_minimum' => 1,
        ]);

        $response = $this->actingAs($admin)->get(route('barang.index'))->assertOk();
        $response->assertSee("confirm('Arsipkan barang ini? Riwayat transaksi dan mutasinya akan tetap tersimpan.')", false);
    }
}
