<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerTransactionReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_totals_follow_date_and_transaction_type_filters(): void
    {
        $owner = User::factory()->create([
            'username' => 'owner-report',
            'role' => 'Owner',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-REPORT',
            'nama_barang' => 'Barang Laporan',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 10,
            'batas_minimum' => 1,
        ]);

        $entries = [
            ['kode_riwayat' => 'IN-RANGE', 'jenis_transaksi' => 'Masuk', 'jumlah' => 4, 'tanggal' => now()->startOfMonth()->addDays(2)],
            ['kode_riwayat' => 'OUT-RANGE', 'jenis_transaksi' => 'Keluar', 'jumlah' => 7, 'tanggal' => now()->startOfMonth()->addDays(3)],
            ['kode_riwayat' => 'OLD-IN', 'jenis_transaksi' => 'Masuk', 'jumlah' => 15, 'tanggal' => now()->subMonths(2)],
        ];

        foreach ($entries as $entry) {
            RiwayatStok::create(array_merge($entry, [
                'kode_barang' => $barang->kode_barang,
                'kode_user' => $owner->id,
                'stok_sebelum' => 3,
                'stok_sesudah' => 3 + $entry['jumlah'],
            ]));
        }

        $this->actingAs($owner)
            ->get(route('owner.laporan', [
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->endOfMonth()->toDateString(),
                'jenis' => 'Masuk',
            ]))
            ->assertOk()
            ->assertSee('+4 Unit')
            ->assertSee('-0 Unit')
            ->assertSee('IN-RANGE')
            ->assertDontSee('OUT-RANGE')
            ->assertDontSee('OLD-IN');

        $this->actingAs($owner)
            ->get(route('owner.laporan', ['jenis' => 'Keluar']))
            ->assertOk()
            ->assertSee('+0 Unit')
            ->assertSee('-7 Unit')
            ->assertSee('OUT-RANGE')
            ->assertDontSee('IN-RANGE')
            ->assertDontSee('OLD-IN');
    }
}
