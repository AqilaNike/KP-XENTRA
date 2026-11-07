<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'nama_user',
        'role_user',
        'modul',
        'aksi',
        'deskripsi',
        'ip_address',
        'data_lama',
        'data_baru',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper untuk mencatat log aktivitas secara terpusat
     */
    public static function catat(string $modul, string $aksi, string $deskripsi, $dataLama = null, $dataBaru = null): ?self
    {
        try {
            $user = auth()->user();

            return self::create([
                'user_id'    => $user ? $user->id : null,
                'nama_user'  => $user ? $user->name : 'Sistem / Anonim',
                'role_user'  => $user ? $user->role : 'Sistem',
                'modul'      => $modul,
                'aksi'       => $aksi,
                'deskripsi'  => $deskripsi,
                'ip_address' => request()->ip(),
                'data_lama'  => $dataLama,
                'data_baru'  => $dataBaru,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Gagal mencatat log aktivitas: ' . $e->getMessage());
            return null;
        }
    }
}
