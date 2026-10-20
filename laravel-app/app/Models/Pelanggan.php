<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'kontak',
        'email',
        'alamat',
    ];

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class, 'kode_pelanggan', 'kode_pelanggan');
    }
}
