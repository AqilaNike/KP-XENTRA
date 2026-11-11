<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    use HasFactory;

    protected $table = 'stok_masuk';

    protected $fillable = [
        'kode_masuk',
        'kode_barang',
        'kode_pemasok',
        'kode_user',
        'tanggal_masuk',
        'jumlah',
        'keterangan',
        'bukti_invoice',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'jumlah' => 'integer',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang')->withTrashed();
    }

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'kode_pemasok', 'kode_pemasok');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'id');
    }
}
