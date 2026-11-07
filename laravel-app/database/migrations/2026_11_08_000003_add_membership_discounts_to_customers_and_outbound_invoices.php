<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pelanggan', 'tanggal_join')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->date('tanggal_join')->nullable();
            });
        }

        if (!Schema::hasColumn('pelanggan', 'status_member')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->string('status_member')->default('Non-member');
            });
        }

        if (!Schema::hasColumn('pelanggan', 'potongan_persen')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->decimal('potongan_persen', 5, 2)->default(0);
            });
        }

        foreach ([
            'subtotal' => fn (Blueprint $table) => $table->decimal('subtotal', 15, 2)->default(0),
            'potongan_persen' => fn (Blueprint $table) => $table->decimal('potongan_persen', 5, 2)->default(0),
            'potongan' => fn (Blueprint $table) => $table->decimal('potongan', 15, 2)->default(0),
            'total' => fn (Blueprint $table) => $table->decimal('total', 15, 2)->default(0),
        ] as $column => $addColumn) {
            if (!Schema::hasColumn('stok_keluar', $column)) {
                Schema::table('stok_keluar', $addColumn);
            }
        }

        DB::table('pelanggan')->where('kode_pelanggan', 'PLG-001')->update([
            'status_member' => 'Member',
            'potongan_persen' => 10,
        ]);
        DB::table('pelanggan')->where('kode_pelanggan', 'PLG-001')->whereNull('tanggal_join')->update([
            'tanggal_join' => '2024-02-15',
        ]);
        DB::table('pelanggan')->where('kode_pelanggan', '!=', 'PLG-001')->update([
            'tanggal_join' => null,
        ]);

        foreach (DB::table('stok_keluar')->get() as $transaction) {
            $subtotal = (float) DB::table('detail_stok_keluar')
                ->join('barang', 'detail_stok_keluar.kode_barang', '=', 'barang.kode_barang')
                ->where('detail_stok_keluar.kode_keluar', $transaction->kode_keluar)
                ->sum(DB::raw('detail_stok_keluar.jumlah * barang.harga'));

            $customer = DB::table('pelanggan')
                ->where('kode_pelanggan', $transaction->kode_pelanggan)
                ->first();
            $discountPercent = $customer && $customer->status_member === 'Member'
                ? (float) $customer->potongan_persen
                : 0;
            $discount = round($subtotal * $discountPercent / 100, 2);

            DB::table('stok_keluar')->where('id', $transaction->id)->update([
                'subtotal' => $subtotal,
                'potongan_persen' => $discountPercent,
                'potongan' => $discount,
                'total' => $subtotal - $discount,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('stok_keluar', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'potongan_persen', 'potongan', 'total']);
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn(['status_member', 'potongan_persen']);
        });
    }
};
