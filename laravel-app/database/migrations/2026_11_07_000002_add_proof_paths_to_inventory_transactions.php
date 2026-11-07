<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('stok_masuk', 'bukti_invoice')) {
            Schema::table('stok_masuk', function (Blueprint $table) {
                $table->string('bukti_invoice')->nullable();
            });
        }

        if (!Schema::hasColumn('stok_keluar', 'foto_bukti')) {
            Schema::table('stok_keluar', function (Blueprint $table) {
                $table->string('foto_bukti')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stok_masuk', 'bukti_invoice')) {
            Schema::table('stok_masuk', function (Blueprint $table) {
                $table->dropColumn('bukti_invoice');
            });
        }

        if (Schema::hasColumn('stok_keluar', 'foto_bukti')) {
            Schema::table('stok_keluar', function (Blueprint $table) {
                $table->dropColumn('foto_bukti');
            });
        }
    }
};
