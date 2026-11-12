<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    public const MEMBER_DISCOUNT_PER_JERIGEN = 5000;

    protected $table = 'pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'kontak',
        'tanggal_join',
        'alamat',
        'status_member',
        'potongan_persen',
    ];

    protected $casts = [
        'tanggal_join' => 'date',
        'potongan_persen' => 'decimal:2',
    ];

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class, 'kode_pelanggan', 'kode_pelanggan');
    }
}
