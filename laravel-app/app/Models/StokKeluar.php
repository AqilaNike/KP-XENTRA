<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokKeluar extends Model
{
    use HasFactory;

    protected $table = 'stok_keluar';

    protected $fillable = [
        'kode_keluar',
        'kode_pelanggan',
        'kode_user',
        'tanggal_keluar',
        'keterangan',
        'foto_bukti',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'kode_pelanggan', 'kode_pelanggan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailStokKeluar::class, 'kode_keluar', 'kode_keluar');
    }
}
