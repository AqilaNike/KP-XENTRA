<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class StockRaceConditionTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_changed_after_precheck_returns_friendly_message_and_rolls_back(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $barang = Barang::create([
            'kode_barang' => 'BRG-RACE',
            'nama_barang' => 'Barang Race',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 5,
            'batas_minimum' => 1,
        ]);
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'PLG-RACE',
            'nama_pelanggan' => 'Pelanggan Race',
            'status_member' => 'Non-member',
            'potongan_persen' => 0,
        ]);
        $event = 'eloquent.retrieved: ' . Barang::class;
        $dispatcher = Event::getFacadeRoot();
        $stockChanged = false;
        $existingFiles = glob(public_path('uploads/transaksi/surat_jalan_*')) ?: [];
        $dispatcher->listen($event, function (Barang $retrieved) use (&$stockChanged, $barang): void {
            if (!$stockChanged && $retrieved->is($barang)) {
                $stockChanged = true;
                DB::table('barang')->where('id', $barang->id)->update(['stok' => 0]);
            }
        });

        try {
            $response = $this->actingAs($admin)
                ->from(route('stok-keluar.create'))
                ->post(route('stok-keluar.store'), [
                    'kode_keluar' => 'KLR-RACE',
                    'kode_pelanggan' => $pelanggan->kode_pelanggan,
                    'tanggal_keluar' => now()->toDateString(),
                    'items' => [[
                        'kode_barang' => $barang->kode_barang,
                        'jumlah' => 1,
                    ]],
                    'foto_bukti' => UploadedFile::fake()->image('race.jpg', 20, 20),
                ]);
        } finally {
            $dispatcher->forget($event);
        }

        $response->assertRedirect(route('stok-keluar.create'))
            ->assertSessionHas('error', 'Stok barang baru saja berubah. Silakan coba lagi.');
        $this->assertDatabaseMissing('stok_keluar', ['kode_keluar' => 'KLR-RACE']);
        $this->assertSame(0, $barang->fresh()->stok);
        $this->assertSame($existingFiles, glob(public_path('uploads/transaksi/surat_jalan_*')) ?: []);
    }
}
