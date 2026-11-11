<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BarangImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_records_new_stock_and_stock_adjustments(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-import',
            'role' => 'Admin',
        ]);
        $existing = Barang::create([
            'kode_barang' => 'BRG-OLD',
            'nama_barang' => 'Barang Lama',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 10000,
            'stok' => 8,
            'batas_minimum' => 2,
        ]);
        $csv = implode("\n", [
            'kode_barang,nama_barang,kategori,satuan,harga,stok,batas_minimum',
            'BRG-OLD,Barang Lama Diperbarui,Sparepart,Unit,12000,12,3',
            'BRG-NEW,Barang Baru,Mesin,Unit,50000,5,1',
        ]);

        $this->actingAs($admin)
            ->post(route('barang.import'), [
                'file_import' => UploadedFile::fake()->createWithContent('barang.csv', $csv),
            ])
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('barang', [
            'kode_barang' => $existing->kode_barang,
            'nama_barang' => 'Barang Lama Diperbarui',
            'stok' => 12,
        ]);
        $this->assertDatabaseHas('barang', [
            'kode_barang' => 'BRG-NEW',
            'stok' => 5,
        ]);
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_barang' => 'BRG-OLD',
            'kode_user' => $admin->id,
            'jenis_transaksi' => 'Penyesuaian',
            'jumlah' => 4,
            'stok_sebelum' => 8,
            'stok_sesudah' => 12,
        ]);
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_barang' => 'BRG-NEW',
            'kode_user' => $admin->id,
            'jenis_transaksi' => 'Masuk',
            'jumlah' => 5,
            'stok_sebelum' => 0,
            'stok_sesudah' => 5,
        ]);
    }

    public function test_invalid_csv_rows_are_rejected_without_partial_import(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-import',
            'role' => 'Admin',
        ]);
        $csv = implode("\n", [
            'kode_barang,nama_barang,kategori,satuan,harga,stok,batas_minimum',
            'BRG-VALID,Barang Valid,Sparepart,Unit,10000,4,1',
            'BRG-INVALID,,Sparepart,Unit,10000,-1,1',
        ]);

        $this->actingAs($admin)
            ->from(route('barang.index'))
            ->post(route('barang.import'), [
                'file_import' => UploadedFile::fake()->createWithContent('barang.csv', $csv),
            ])
            ->assertRedirect(route('barang.index'))
            ->assertSessionHasErrors('file_import');

        $this->assertDatabaseMissing('barang', ['kode_barang' => 'BRG-VALID']);
        $this->assertDatabaseMissing('barang', ['kode_barang' => 'BRG-INVALID']);
        $this->assertDatabaseCount('riwayat_stok', 0);
    }

    public function test_excel_file_is_rejected_when_import_only_supports_csv(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-import',
            'role' => 'Admin',
        ]);

        $this->actingAs($admin)
            ->from(route('barang.index'))
            ->post(route('barang.import'), [
                'file_import' => UploadedFile::fake()->create('barang.xlsx', 1, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
            ])
            ->assertRedirect(route('barang.index'))
            ->assertSessionHasErrors('file_import');

        $this->assertDatabaseCount('barang', 0);
    }
}
