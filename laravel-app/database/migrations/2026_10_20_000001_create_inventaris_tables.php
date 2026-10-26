<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Pemasok (Supplier)
        Schema::create('pemasok', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemasok')->unique();
            $table->string('nama_pemasok');
            $table->string('kontak')->nullable();
            $table->text('alamat')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Pelanggan (Customer / Mitra Laundry)
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pelanggan')->unique();
            $table->string('nama_pelanggan');
            $table->string('kontak')->nullable();
            $table->date('tanggal_join')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Barang (Inventory Master)
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('kategori');
            $table->text('spesifikasi')->nullable();
            $table->string('satuan')->default('Unit');
            $table->decimal('harga', 15, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->integer('batas_minimum')->default(5);
            $table->timestamps();
        });

        // 4. Tabel Stok Masuk
        Schema::create('stok_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_masuk')->unique();
            $table->string('kode_barang');
            $table->string('kode_pemasok');
            $table->unsignedBigInteger('kode_user');
            $table->date('tanggal_masuk');
            $table->integer('jumlah');
            $table->text('keterangan')->nullable();
            $table->string('bukti_invoice')->nullable();
            $table->timestamps();

            $table->foreign('kode_barang')->references('kode_barang')->on('barang')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kode_pemasok')->references('kode_pemasok')->on('pemasok')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kode_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
        });

        // 5. Tabel Stok Keluar Header
        Schema::create('stok_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('kode_keluar')->unique();
            $table->string('kode_pelanggan');
            $table->unsignedBigInteger('kode_user');
            $table->date('tanggal_keluar');
            $table->text('keterangan')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->timestamps();

            $table->foreign('kode_pelanggan')->references('kode_pelanggan')->on('pelanggan')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kode_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
        });

        // 6. Tabel Detail Stok Keluar
        Schema::create('detail_stok_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('kode_detail')->unique();
            $table->string('kode_keluar');
            $table->string('kode_barang');
            $table->integer('jumlah');
            $table->timestamps();

            $table->foreign('kode_keluar')->references('kode_keluar')->on('stok_keluar')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('kode_barang')->references('kode_barang')->on('barang')->onUpdate('cascade')->onDelete('restrict');
        });

        // 7. Tabel Riwayat Stok (Audit Trail Perubahan Stok)
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id();
            $table->string('kode_riwayat')->unique();
            $table->string('kode_barang');
            $table->unsignedBigInteger('kode_user');
            $table->enum('jenis_transaksi', ['Masuk', 'Keluar', 'Penyesuaian']);
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->dateTime('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('kode_barang')->references('kode_barang')->on('barang')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('kode_user')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
        Schema::dropIfExists('detail_stok_keluar');
        Schema::dropIfExists('stok_keluar');
        Schema::dropIfExists('stok_masuk');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('pemasok');
    }
};
