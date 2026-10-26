<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'pemasok';

    protected $fillable = [
        'kode_pemasok',
        'nama_pemasok',
        'kontak',
        'alamat',
        'keterangan',
    ];

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class, 'kode_pemasok', 'kode_pemasok');
    }
}
