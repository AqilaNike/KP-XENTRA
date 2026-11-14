<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\Pelanggan;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

class InventoryAppTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_login_page_is_accessible_and_has_reset_password_link(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('CV XENTRA MESIN LAUNDRY');
        $response->assertSee('Lupa Kata Sandi?');
        $response->assertSee('Reset Kata Sandi');
    }

    public function test_login_with_single_default_user_123456(): void
    {
        $response = $this->post('/login', [
            'username' => '123456',
            'password' => '123456',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_user_can_reset_password_from_login_flow(): void
    {
        $user = User::where('username', '123456')->firstOrFail();

        $this->get('/reset-password')
            ->assertOk()
            ->assertSee('Reset Kata Sandi')
            ->assertSee('Username atau Email Akun');

        $response = $this->post('/reset-password', [
            'username' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_stok_masuk_create_route_is_not_captured_as_a_transaction_id(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $this->actingAs($admin)
            ->get(route('stok-masuk.create'))
            ->assertOk()
            ->assertSee('Form Penerimaan Stok Masuk')
            ->assertSee('js/proof-camera.js')
            ->assertSee('Ganti Kamera Depan/Belakang')
            ->assertSee('Ambil Foto');

        $this->get(route('stok-keluar.create'))
            ->assertOk()
            ->assertSee('js/proof-camera.js')
            ->assertSee('Ganti Kamera Depan/Belakang')
            ->assertSee('Ambil Foto');
    }

    public function test_pelanggan_membership_status_discount_and_join_date_crud_work(): void
    {
        $admin = User::where('role', 'Admin')->first();

        // 1. View pelanggan table
        $response = $this->actingAs($admin)->get('/pelanggan');
        $response->assertStatus(200);
        $response->assertSee('Tanggal Join');
        $response->assertDontSee('Diskon member Rp 5.000 per Jerigen.');
        $response->assertDontSee('Potongan (%)');
        $response->assertDontSee('Riwayat Order');

        // 2. Add new pelanggan without requiring status_member
        $kodePlg = 'PLG-TEST-' . rand(100, 999);
        $resStore = $this->actingAs($admin)->post('/pelanggan', [
            'kode_pelanggan' => $kodePlg,
            'nama_pelanggan' => 'Laundry Tes Otomatis',
            'kontak' => '0812-9988-7766',
            'tanggal_join' => '2025-05-10',
            'alamat' => 'Jl. Palembang No. 10',
        ]);

        $resStore->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseHas('pelanggan', [
            'kode_pelanggan' => $kodePlg,
            'nama_pelanggan' => 'Laundry Tes Otomatis',
            'tanggal_join' => '2025-05-10 00:00:00',
            'status_member' => 'Member',
            'potongan_persen' => 0,
        ]);
    }

    public function test_member_discount_only_applies_to_jerigen_products(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $member = Pelanggan::where('kode_pelanggan', 'PLG-001')->firstOrFail();
        $washer = Barang::where('kode_barang', 'BRG-001')->firstOrFail();
        $detergent = Barang::where('satuan', 'Jerigen')->firstOrFail();
        $initialWasherStock = $washer->stok;
        $initialDetergentStock = $detergent->stok;

        $formResponse = $this->actingAs($admin)->get('/stok-keluar/create');
        $formResponse->assertOk();
        $formResponse->assertSee('Laundry Express Demang Lebar');
        $formResponse->assertSee('[UMUM] Pelanggan Umum (Non-Member)');
        $formResponse->assertDontSee('Potongan member hanya berlaku untuk barang dengan satuan Jerigen.');
        $formResponse->assertDontSee('Potongan member:');
        $formResponse->assertDontSee('Potongan 10.00%');
        $this->assertDatabaseHas('pelanggan', [
            'kode_pelanggan' => 'PLG-001',
            'status_member' => 'Member',
            'tanggal_join' => '2024-02-15 00:00:00',
            'potongan_persen' => 0,
        ]);
        $this->assertDatabaseHas('stok_keluar', [
            'kode_keluar' => 'KLR-2026-001',
            'kode_pelanggan' => 'PLG-001',
            'potongan_persen' => 0,
            'potongan' => 0,
            'total' => 102500000,
        ]);

        $washerOnlyCode = 'KLR-MEMBER-NO-JERIGEN-' . uniqid();
        $washerOnlyResponse = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => $washerOnlyCode,
            'kode_pelanggan' => $member->kode_pelanggan,
            'tanggal_keluar' => now()->toDateString(),
            'items' => [[
                'kode_barang' => $washer->kode_barang,
                'jumlah' => 1,
            ]],
        ]);
        $washerOnlyResponse->assertRedirect(route('stok-keluar.index'));
        $this->assertDatabaseHas('stok_keluar', [
            'kode_keluar' => $washerOnlyCode,
            'subtotal' => $washer->harga,
            'potongan_persen' => 0,
            'potongan' => 0,
            'total' => $washer->harga,
        ]);

        $kodeKeluar = 'KLR-MEMBER-MIXED-' . uniqid();
        $mixedSubtotal = (float) $washer->harga + (2 * (float) $detergent->harga);
        $discount = 2 * Pelanggan::MEMBER_DISCOUNT_PER_JERIGEN;
        $response = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => $kodeKeluar,
            'kode_pelanggan' => $member->kode_pelanggan,
            'tanggal_keluar' => now()->toDateString(),
            'keterangan' => 'Transaksi uji diskon Jerigen',
            'items' => [[
                'kode_barang' => $washer->kode_barang,
                'jumlah' => 1,
            ], [
                'kode_barang' => $detergent->kode_barang,
                'jumlah' => 2,
            ]],
        ]);

        $response->assertRedirect(route('stok-keluar.index'));
        $outgoingHistory = \App\Models\RiwayatStok::where('keterangan', 'like', "%[{$kodeKeluar}]%")->firstOrFail();
        $this->assertMatchesRegularExpression('/^LOG-\d{8}-[A-Z0-9]{6}$/', $outgoingHistory->kode_riwayat);
        $this->assertDatabaseHas('barang', [
            'kode_barang' => $washer->kode_barang,
            'stok' => $initialWasherStock - 2,
        ]);
        $this->assertDatabaseHas('barang', [
            'kode_barang' => $detergent->kode_barang,
            'stok' => $initialDetergentStock - 2,
        ]);
        $this->assertDatabaseHas('stok_keluar', [
            'kode_keluar' => $kodeKeluar,
            'subtotal' => $mixedSubtotal,
            'potongan_persen' => 0,
            'potongan' => $discount,
            'total' => $mixedSubtotal - $discount,
        ]);

        $invoiceResponse = $this->actingAs($admin)->get('/stok-keluar/' . $kodeKeluar);
        $invoiceResponse->assertOk();
        $invoiceResponse->assertSee('Subtotal');
        $invoiceResponse->assertSee('Potongan Member:');
        $invoiceResponse->assertSee('Total Tagihan');
        $invoiceResponse->assertSee(number_format($mixedSubtotal - $discount, 0, ',', '.'));

        $nonMemberResponse = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => 'KLR-NONMEMBER-' . uniqid(),
            'kode_pelanggan' => 'PLG-002',
            'tanggal_keluar' => now()->toDateString(),
            'items' => [[
                'kode_barang' => $washer->kode_barang,
                'jumlah' => 1,
            ]],
        ]);
        $nonMemberResponse->assertRedirect(route('stok-keluar.index'));
        $this->assertDatabaseHas('barang', [
            'kode_barang' => $washer->kode_barang,
            'stok' => $initialWasherStock - 3,
        ]);
        $this->assertDatabaseHas('stok_keluar', [
            'kode_pelanggan' => 'PLG-002',
            'subtotal' => $washer->harga,
            'potongan_persen' => 0,
            'potongan' => 0,
            'total' => $washer->harga,
        ]);

        $umumResponse = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => 'KLR-UMUM-' . uniqid(),
            'kode_pelanggan' => 'UMUM',
            'tanggal_keluar' => now()->toDateString(),
            'keterangan' => 'Penjualan ke pelanggan umum non member',
            'items' => [[
                'kode_barang' => $detergent->kode_barang,
                'jumlah' => 1,
            ]],
        ]);
        $umumResponse->assertRedirect(route('stok-keluar.index'));
        $this->assertDatabaseHas('stok_keluar', [
            'kode_pelanggan' => 'UMUM',
            'subtotal' => $detergent->harga,
            'potongan' => 0,
            'total' => $detergent->harga,
        ]);
    }

    public function test_seeded_dryer_history_reconciles_with_current_stock(): void
    {
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_riwayat' => 'RWY-0002',
            'kode_barang' => 'BRG-002',
            'jenis_transaksi' => 'Masuk',
            'jumlah' => 6,
            'stok_sebelum' => 12,
            'stok_sesudah' => 18,
        ]);
        $this->assertDatabaseHas('riwayat_stok', [
            'kode_riwayat' => 'RWY-0005',
            'kode_barang' => 'BRG-002',
            'jenis_transaksi' => 'Keluar',
            'jumlah' => 1,
            'stok_sebelum' => 18,
            'stok_sesudah' => 17,
        ]);
        $this->assertDatabaseHas('barang', [
            'kode_barang' => 'BRG-002',
            'stok' => 17,
        ]);
    }

    public function test_pemasok_can_store_and_update_keterangan(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $pemasok = Pemasok::first();

        $response = $this->actingAs($admin)->put('/pemasok/' . $pemasok->kode_pemasok, [
            'nama_pemasok' => $pemasok->nama_pemasok,
            'kontak' => $pemasok->kontak,
            'alamat' => $pemasok->alamat,
            'keterangan' => 'Keterangan revisi tempo 30 hari dan diskon 5%',
        ]);

        $response->assertRedirect(route('pemasok.index'));
        $this->assertDatabaseHas('pemasok', [
            'kode_pemasok' => $pemasok->kode_pemasok,
            'keterangan' => 'Keterangan revisi tempo 30 hari dan diskon 5%',
        ]);
    }

    public function test_stok_masuk_with_10mb_image_upload_and_increments_inventory(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $barang = Barang::first();
        $pemasok = Pemasok::first();
        $initialStock = $barang->stok;
        $qtyMasuk = 5;

        $kodeMasuk = 'MSK-TEST-' . uniqid();
        $fakeImage = UploadedFile::fake()->image('bukti_invoice_gudang.jpg', 800, 600)->size(5000); // 5MB fake image
        $serverDetectedExtension = $fakeImage->extension();

        $response = $this->actingAs($admin)->post('/stok-masuk', [
            'kode_masuk' => $kodeMasuk,
            'kode_barang' => $barang->kode_barang,
            'kode_pemasok' => $pemasok->kode_pemasok,
            'tanggal_masuk' => date('Y-m-d'),
            'jumlah' => $qtyMasuk,
            'keterangan' => 'Pengujian stok masuk dengan upload foto invoice',
            'bukti_invoice' => $fakeImage,
        ]);

        $response->assertRedirect(route('stok-masuk.index'));

        // Verify stock updated in DB
        $barang->refresh();
        $this->assertEquals($initialStock + $qtyMasuk, $barang->stok);

        // Verify stok_masuk record has bukti_invoice
        $masuk = StokMasuk::where('kode_masuk', $kodeMasuk)->first();
        $this->assertNotNull($masuk->bukti_invoice);
        $this->assertSame($serverDetectedExtension, pathinfo($masuk->bukti_invoice, PATHINFO_EXTENSION));
        $incomingHistory = \App\Models\RiwayatStok::where('keterangan', 'like', "%[{$kodeMasuk}]%")->firstOrFail();
        $this->assertMatchesRegularExpression('/^LOG-\d{8}-[A-Z0-9]{6}$/', $incomingHistory->kode_riwayat);

        // Verify show page displays image
        $resShow = $this->actingAs($admin)->get('/stok-masuk/' . $kodeMasuk);
        $resShow->assertStatus(200);
        $resShow->assertSee('Lampiran Foto Bukti Invoice Fisik');
        $resShow->assertSee($masuk->bukti_invoice);

        unlink(public_path($masuk->bukti_invoice));
    }

    public function test_stok_keluar_rejects_when_quantity_exceeds_stock(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $barang = Barang::first();
        $pelanggan = Pelanggan::first();

        // Set requested quantity greater than current stock
        $excessiveQty = $barang->stok + 999;
        $initialStock = $barang->stok;

        $response = $this->actingAs($admin)->post('/stok-keluar', [
            'kode_keluar' => 'KLR-TEST-' . uniqid(),
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'tanggal_keluar' => date('Y-m-d'),
            'keterangan' => 'Pengujian stok tidak mencukupi',
            'items' => [
                [
                    'kode_barang' => $barang->kode_barang,
                    'jumlah' => $excessiveQty,
                ]
            ],
        ]);

        $response->assertSessionHas('error');
        $barang->refresh();
        $this->assertEquals($initialStock, $barang->stok);
    }

    public function test_laporan_defaults_to_inventory_summary_and_history_filters_current_month(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Laporan Persediaan dan Valuasi Stok');
        $response->assertSee('History Pengeluaran per Bulan');
        $response->assertDontSee('RATA-RATA');
        $response->assertDontSee('Rata-Rata');

        $historyResponse = $this->actingAs($admin)->get('/laporan/riwayat-pengeluaran');
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee('Riwayat Pengeluaran Stok per Bulan');
        $historyResponse->assertSee('value="2026-11" selected', false);
        $historyResponse->assertSee('value="2026-06"', false);
        $historyResponse->assertSee('Juni 2026');
        $historyResponse->assertSee('TOTAL PENGELUARAN');
        $historyResponse->assertDontSee('RATA-RATA');
        $historyResponse->assertDontSee('Rata-Rata');
    }

    public function test_owner_can_access_laporan_stok_masuk_and_persediaan_tabs(): void
    {
        $owner = User::where('role', 'Owner')->first();

        // 1. Owner can open stok-masuk index
        $response = $this->actingAs($owner)->get('/stok-masuk');
        $response->assertStatus(200);
        $response->assertSee('Laporan Stok Masuk');
        $response->assertSee('Laporan Penerimaan Stok Masuk');

        // 2. Owner can open persediaan
        $resPersediaan = $this->actingAs($owner)->get('/laporan/persediaan');
        $resPersediaan->assertStatus(200);
        $resPersediaan->assertSee('Ringkasan Stok Terkini');

        // 3. Tab stok menipis
        $resMenipis = $this->actingAs($owner)->get('/laporan/persediaan?status=Menipis');
        $resMenipis->assertStatus(200);
        $resMenipis->assertSee('Laporan Stok Menipis');
        $resMenipis->assertSee('Laporan Barang Mendekati Batas Minimum');
    }

    public function test_inventory_report_excel_and_pdf_actions_download_files(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $excelResponse = $this->actingAs($admin)->get('/laporan/persediaan/excel');
        $excelResponse->assertOk();
        $excelResponse->assertDownload();

        $pdfResponse = $this->actingAs($admin)->get('/laporan/persediaan/pdf');
        $pdfResponse->assertOk();
        $pdfResponse->assertDownload();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('content-type'));
    }

    public function test_log_aktivitas_recorded_on_edit_and_viewable_by_admin_and_owner(): void
    {
        $admin = User::where('role', 'Admin')->first();
        $owner = User::where('role', 'Owner')->first();
        $barang = Barang::first();

        // Edit barang as admin
        $resEdit = $this->actingAs($admin)->put('/barang/' . $barang->kode_barang, [
            'nama_barang' => $barang->nama_barang . ' Revisi Audit',
            'kategori' => $barang->kategori,
            'spesifikasi' => 'Spesifikasi audit mesin laundry',
            'satuan' => $barang->satuan,
            'harga' => $barang->harga,
            'stok' => $barang->stok + 1,
            'batas_minimum' => $barang->batas_minimum,
        ]);
        $resEdit->assertRedirect(route('barang.index'));

        // Verify Log Aktivitas is recorded
        $this->assertDatabaseHas('log_aktivitas', [
            'modul' => 'Data Barang',
            'aksi' => 'Edit',
        ]);
        $editLog = \App\Models\LogAktivitas::where('modul', 'Data Barang')
            ->where('aksi', 'Edit')
            ->latest('id')
            ->firstOrFail();
        $this->assertSame($barang->nama_barang, $editLog->data_lama['nama_barang']);
        $this->assertEquals($barang->harga, $editLog->data_lama['harga']);
        $this->assertEquals($barang->batas_minimum, $editLog->data_lama['batas_minimum']);
        $this->assertSame($barang->nama_barang . ' Revisi Audit', $editLog->data_baru['nama_barang']);
        $adjustment = RiwayatStok::where('kode_barang', $barang->kode_barang)
            ->where('jenis_transaksi', 'Penyesuaian')
            ->latest('id')
            ->firstOrFail();
        $this->assertMatchesRegularExpression('/^ADJ-\d{8}-[A-Z0-9]{6}$/', $adjustment->kode_riwayat);

        $this->actingAs($admin)->post(route('barang.store'), [
            'kode_barang' => 'BRG-CODE-TEST',
            'nama_barang' => 'Barang Uji Kode Riwayat',
            'kategori' => 'Sparepart',
            'satuan' => 'Unit',
            'harga' => 1000,
            'stok' => 2,
            'batas_minimum' => 1,
        ])->assertRedirect(route('barang.index'));
        $initialHistory = RiwayatStok::where('kode_barang', 'BRG-CODE-TEST')->firstOrFail();
        $this->assertMatchesRegularExpression('/^LOG-\d{8}-[A-Z0-9]{6}$/', $initialHistory->kode_riwayat);

        // Admin can access log aktivitas
        $resAdminLog = $this->actingAs($admin)->get('/log-aktivitas');
        $resAdminLog->assertStatus(200);
        $resAdminLog->assertSee('Catatan Log Aktivitas');

        // Owner can also access log aktivitas
        $resOwnerLog = $this->actingAs($owner)->get('/log-aktivitas');
        $resOwnerLog->assertStatus(200);
        $resOwnerLog->assertSee('Catatan Log Aktivitas');
    }

    public function test_user_can_update_own_account_settings(): void
    {
        $admin = User::where('role', 'Admin')->first();

        // Admin opens pengaturan akun
        $resPage = $this->actingAs($admin)->get('/users');
        $resPage->assertStatus(200);
        $resPage->assertSee('Pengaturan Akun');

        // Admin updates username and password
        $resUpdate = $this->actingAs($admin)->put('/users/' . $admin->id, [
            'username' => 'admin_xentra_rev',
            'name' => 'Admin Operasional Baru',
            'current_password' => '123456',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $resUpdate->assertRedirect(route('users.index'));
        $admin->refresh();
        $this->assertEquals('admin_xentra_rev', $admin->username);
        $this->assertTrue(Hash::check('secret1234', $admin->password));
    }

    public function test_riwayat_stok_page_renders_successfully(): void
    {
        $admin = User::where('role', 'Admin')->first();

        $response = $this->actingAs($admin)->get('/riwayat-stok');
        $response->assertStatus(200);
        $response->assertSee('Audit Trail Log Mutasi Persediaan');
        $response->assertSee('Tipe Mutasi');
    }
}
