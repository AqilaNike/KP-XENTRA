<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\LogAktivitas;
use App\Models\RiwayatStok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_archiving_barang_preserves_mutation_history_and_relations(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-archive',
            'role' => 'Admin',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-ARCHIVE',
            'nama_barang' => 'Barang Arsip',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 2,
            'batas_minimum' => 1,
        ]);
        $riwayat = RiwayatStok::create([
            'kode_riwayat' => 'LOG-ARCHIVE',
            'kode_barang' => $barang->kode_barang,
            'kode_user' => $admin->id,
            'jenis_transaksi' => 'Masuk',
            'jumlah' => 2,
            'stok_sebelum' => 0,
            'stok_sesudah' => 2,
            'tanggal' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('barang.destroy', $barang->kode_barang))
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('barang', ['id' => $barang->id]);
        $this->assertDatabaseHas('riwayat_stok', ['id' => $riwayat->id]);
        $this->assertSame($barang->kode_barang, $riwayat->fresh()->barang->kode_barang);

        $deleteLog = LogAktivitas::where('modul', 'Data Barang')
            ->where('aksi', 'Hapus')
            ->latest('id')
            ->firstOrFail();
        $this->assertSame($barang->kode_barang, $deleteLog->data_lama['barang']['kode_barang']);
        $this->assertSame($barang->nama_barang, $deleteLog->data_lama['barang']['nama_barang']);
        $this->assertCount(1, $deleteLog->data_lama['riwayat_stok']);
        $this->assertSame('LOG-ARCHIVE', $deleteLog->data_lama['riwayat_stok'][0]['kode_riwayat']);

        $this->get(route('log-aktivitas.index'))
            ->assertOk()
            ->assertSee('Lihat data sebelum / sesudah')
            ->assertSee('LOG-ARCHIVE')
            ->assertSee('Barang Arsip');
    }
}
