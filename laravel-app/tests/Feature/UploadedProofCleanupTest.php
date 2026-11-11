<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\RiwayatStok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class UploadedProofCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_proof_is_removed_when_stock_transaction_rolls_back(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $barang = Barang::create([
            'kode_barang' => 'BRG-UPLOAD-TEST',
            'nama_barang' => 'Barang Upload',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 10,
            'batas_minimum' => 1,
        ]);
        $pemasok = Pemasok::create([
            'kode_pemasok' => 'PMS-UPLOAD-TEST',
            'nama_pemasok' => 'Pemasok Upload',
        ]);
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'PLG-UPLOAD-TEST',
            'nama_pelanggan' => 'Pelanggan Upload',
            'status_member' => 'Non-member',
            'potongan_persen' => 0,
        ]);

        $this->failNextMutationInsert();
        $beforeFiles = $this->uploadedFiles();
        $incoming = $this->actingAs($admin)->post(route('stok-masuk.store'), [
            'kode_masuk' => 'MSK-UPLOAD-FAIL',
            'kode_barang' => $barang->kode_barang,
            'kode_pemasok' => $pemasok->kode_pemasok,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => 1,
            'bukti_invoice' => UploadedFile::fake()->image('invoice.jpg', 20, 20),
        ]);

        $incoming->assertServerError();
        $this->assertSame($beforeFiles, $this->uploadedFiles());
        $this->assertDatabaseMissing('stok_masuk', ['kode_masuk' => 'MSK-UPLOAD-FAIL']);

        $this->failNextMutationInsert();
        $beforeFiles = $this->uploadedFiles();
        $outgoing = $this->post(route('stok-keluar.store'), [
            'kode_keluar' => 'KLR-UPLOAD-FAIL',
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'tanggal_keluar' => now()->toDateString(),
            'items' => [[
                'kode_barang' => $barang->kode_barang,
                'jumlah' => 1,
            ]],
            'foto_bukti' => UploadedFile::fake()->image('delivery.jpg', 20, 20),
        ]);

        $outgoing->assertServerError();
        $this->assertSame($beforeFiles, $this->uploadedFiles());
        $this->assertDatabaseMissing('stok_keluar', ['kode_keluar' => 'KLR-UPLOAD-FAIL']);
        $this->assertSame(10, $barang->fresh()->stok);
    }

    private function failNextMutationInsert(): void
    {
        $event = 'eloquent.creating: ' . RiwayatStok::class;
        $dispatcher = Event::getFacadeRoot();

        $dispatcher->listen($event, function () use ($dispatcher, $event): void {
            $dispatcher->forget($event);
            throw new \RuntimeException('Simulated audit write failure.');
        });
    }

    private function uploadedFiles(): array
    {
        $files = glob(public_path('uploads/transaksi/*')) ?: [];
        $files = array_map('basename', $files);
        sort($files);

        return $files;
    }
}
