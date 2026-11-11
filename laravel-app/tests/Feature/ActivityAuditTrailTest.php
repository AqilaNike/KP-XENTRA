<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ActivityAuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_supplier_edits_store_before_and_after_values(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-audit',
            'role' => 'Admin',
        ]);
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'PLG-AUDIT',
            'nama_pelanggan' => 'Pelanggan Lama',
            'kontak' => '0811111111',
            'alamat' => 'Alamat Lama',
            'status_member' => 'Non-member',
            'potongan_persen' => 0,
        ]);
        $pemasok = Pemasok::create([
            'kode_pemasok' => 'PMS-AUDIT',
            'nama_pemasok' => 'Pemasok Lama',
            'kontak' => '0822222222',
            'alamat' => 'Gudang Lama',
            'keterangan' => 'Catatan lama',
        ]);

        $this->actingAs($admin)
            ->put(route('pelanggan.update', $pelanggan->kode_pelanggan), [
                'nama_pelanggan' => 'Pelanggan Baru',
                'kontak' => '0812345678',
                'status_member' => 'Member',
                'tanggal_join' => '2026-11-11',
                'potongan_persen' => 10,
                'alamat' => 'Alamat Baru',
            ])
            ->assertRedirect(route('pelanggan.index'));

        $this->put(route('pemasok.update', $pemasok->kode_pemasok), [
            'nama_pemasok' => 'Pemasok Baru',
            'kontak' => '0898765432',
            'alamat' => 'Gudang Baru',
            'keterangan' => 'Catatan baru',
        ])->assertRedirect(route('pemasok.index'));

        $pelangganLog = LogAktivitas::where('modul', 'Data Pelanggan')->where('aksi', 'Edit')->firstOrFail();
        $this->assertSame('Pelanggan Lama', $pelangganLog->data_lama['nama_pelanggan']);
        $this->assertSame('Pelanggan Baru', $pelangganLog->data_baru['nama_pelanggan']);
        $this->assertSame('Non-member', $pelangganLog->data_lama['status_member']);
        $this->assertSame('Member', $pelangganLog->data_baru['status_member']);

        $pemasokLog = LogAktivitas::where('modul', 'Data Pemasok')->where('aksi', 'Edit')->firstOrFail();
        $this->assertSame('Pemasok Lama', $pemasokLog->data_lama['nama_pemasok']);
        $this->assertSame('Pemasok Baru', $pemasokLog->data_baru['nama_pemasok']);
        $this->assertSame('Catatan lama', $pemasokLog->data_lama['keterangan']);
        $this->assertSame('Catatan baru', $pemasokLog->data_baru['keterangan']);

        $this->get(route('log-aktivitas.index'))
            ->assertOk()
            ->assertSee('Lihat data sebelum / sesudah')
            ->assertSee('Pelanggan Lama')
            ->assertSee('Pelanggan Baru')
            ->assertSee('Pemasok Lama')
            ->assertSee('Pemasok Baru');
    }

    public function test_successful_login_and_logout_are_recorded_in_activity_log(): void
    {
        $user = User::factory()->create([
            'username' => 'login-audit',
            'role' => 'Admin',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post(route('login.process'), [
            'username' => $user->username,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $user->id,
            'modul' => 'Autentikasi',
            'aksi' => 'Login',
        ]);

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $user->id,
            'modul' => 'Autentikasi',
            'aksi' => 'Logout',
        ]);
    }

    public function test_login_attempts_are_throttled(): void
    {
        $key = sha1('|127.0.0.1');
        \Illuminate\Support\Facades\RateLimiter::clear($key);

        try {
            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post(route('login.process'), [
                    'username' => 'unknown-throttle-user',
                    'password' => 'invalid-password',
                ])->assertRedirect();
            }

            $this->post(route('login.process'), [
                'username' => 'unknown-throttle-user',
                'password' => 'invalid-password',
            ])->assertTooManyRequests();
        } finally {
            \Illuminate\Support\Facades\RateLimiter::clear($key);
        }
    }
}
