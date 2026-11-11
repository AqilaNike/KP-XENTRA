<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAndActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_quick_login_route_is_not_registered(): void
    {
        $this->assertFalse(Route::has('quick-login'));
    }

    public function test_owner_is_redirected_from_admin_routes(): void
    {
        $owner = User::factory()->create([
            'username' => 'owner-test',
            'role' => 'Owner',
        ]);

        $this->actingAs($owner)
            ->get(route('barang.index'))
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_admin_is_redirected_from_owner_routes(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-test',
            'role' => 'Admin',
        ]);

        $this->actingAs($admin)
            ->get(route('owner.dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_profile_update_is_recorded_in_activity_log(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-test',
            'role' => 'Admin',
        ]);

        $this->actingAs($admin)
            ->put(route('users.update', $admin->id), [
                'username' => $admin->username,
                'name' => 'Admin Setelah Perubahan',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'modul' => 'Pengaturan Akun',
            'aksi' => 'Update Profil',
        ]);
    }

    public function test_changing_password_requires_a_valid_current_password(): void
    {
        $admin = User::factory()->create([
            'username' => 'password-audit',
            'role' => 'Admin',
            'password' => 'old-secret',
        ]);
        $originalHash = $admin->password;

        $this->actingAs($admin)
            ->put(route('users.update', $admin->id), [
                'username' => $admin->username,
                'password' => 'new-secret',
                'password_confirmation' => 'new-secret',
            ])
            ->assertSessionHasErrors('current_password');
        $this->assertSame($originalHash, $admin->fresh()->password);

        $this->put(route('users.update', $admin->id), [
            'username' => $admin->username,
            'current_password' => 'incorrect-secret',
            'password' => 'new-secret',
            'password_confirmation' => 'new-secret',
        ])->assertSessionHasErrors('current_password');
        $this->assertSame($originalHash, $admin->fresh()->password);

        $this->put(route('users.update', $admin->id), [
            'username' => $admin->username,
            'current_password' => 'old-secret',
            'password' => 'new-secret',
            'password_confirmation' => 'new-secret',
        ])->assertRedirect(route('users.index'));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('new-secret', $admin->fresh()->password));
    }

    public function test_owner_dashboard_shows_empty_state_without_fake_top_mutations(): void
    {
        $owner = User::factory()->create([
            'username' => 'owner-test',
            'role' => 'Owner',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada data mutasi keluar.')
            ->assertDontSee('Data proyeksi pengadaan suku cadang CV Xentra');
    }

    public function test_owner_dashboard_limits_audit_list_to_last_24_hours(): void
    {
        $owner = User::factory()->create([
            'username' => 'owner-test',
            'role' => 'Owner',
        ]);
        $admin = User::factory()->create([
            'username' => 'admin-test',
            'role' => 'Admin',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-AUDIT',
            'nama_barang' => 'Barang Audit',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 5,
            'batas_minimum' => 1,
        ]);

        foreach ([
            ['kode_riwayat' => 'OLD-AUDIT', 'tanggal' => now()->subHours(25)],
            ['kode_riwayat' => 'NEW-AUDIT', 'tanggal' => now()->subHours(23)],
        ] as $entry) {
            RiwayatStok::create(array_merge($entry, [
                'kode_barang' => $barang->kode_barang,
                'kode_user' => $admin->id,
                'jenis_transaksi' => 'Masuk',
                'jumlah' => 1,
                'stok_sebelum' => 4,
                'stok_sesudah' => 5,
            ]));
        }

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('NEW-AUDIT')
            ->assertDontSee('OLD-AUDIT');
    }

    public function test_application_uses_palembang_timezone_and_indonesian_locale(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('id', config('app.locale'));
    }
}
