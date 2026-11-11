<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailStokKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_stok_keluar';

    protected $fillable = [
        'kode_detail',
        'kode_keluar',
        'kode_barang',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];

    public function stokKeluar()
    {
        return $this->belongsTo(StokKeluar::class, 'kode_keluar', 'kode_keluar');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang')->withTrashed();
    }
}
