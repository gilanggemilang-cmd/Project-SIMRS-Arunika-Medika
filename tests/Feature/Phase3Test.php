<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\Kamar;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Perawat;
use App\Models\Poli;
use App\Models\Spesialisasi;
use App\Models\TempatTidur;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class Phase3Test extends TestCase
{
    public function test_super_admin_dapat_mengakses_seluruh_modul_phase3(): void
    {
        $admin = $this->superAdmin();

        foreach (['spesialisasi', 'kamar', 'tempat_tidur', 'obat', 'users', 'roles'] as $route) {
            $this->actingAs($admin)->get('/'.$route)->assertOk();
        }

        foreach (['pasien', 'poli', 'dokter', 'perawat'] as $route) {
            $this->actingAs($admin)->get('/'.$route)->assertOk();
        }
    }

    public function test_akses_dibatasi_permission_spatie(): void
    {
        $farmasi = User::where('email', 'farmasi@simrs.test')->firstOrFail();
        $petugas = User::where('email', 'pendaftaran@simrs.test')->firstOrFail();

        $this->actingAs($farmasi)->get('/obat')->assertOk();
        $this->actingAs($farmasi)->get('/kamar')->assertForbidden();
        $this->actingAs($farmasi)->get('/users')->assertForbidden();

        $this->actingAs($petugas)->get('/pasien')->assertOk();
        $this->actingAs($petugas)->get('/spesialisasi')->assertForbidden();
    }

    public function test_form_request_pasien_menolak_input_kosong(): void
    {
        $this->actingAs($this->superAdmin())
            ->post('/pasien', [])
            ->assertSessionHasErrors(['no_rm', 'nama_pasien', 'jenis_kelamin']);
    }

    public function test_pencarian_dan_pagination_pasien_berjalan(): void
    {
        Pasien::create([
            'no_rm' => 'RM-CARI-001',
            'nama_pasien' => 'Pasien Khusus Cari',
            'jenis_kelamin' => 'L',
        ]);

        for ($i = 1; $i <= 11; $i++) {
            Pasien::create([
                'no_rm' => 'RM-BIASA-'.$i,
                'nama_pasien' => 'Pasien Biasa '.$i,
                'jenis_kelamin' => 'P',
            ]);
        }

        $response = $this->actingAs($this->superAdmin())->get('/pasien');
        $response->assertOk();
        $this->assertCount(10, $response->viewData('pasiens'));

        $search = $this->actingAs($this->superAdmin())->get('/pasien?q=Khusus');
        $search->assertOk()->assertSee('Pasien Khusus Cari');
        $this->assertCount(1, $search->viewData('pasiens'));
    }

    public function test_halaman_show_tersedia_untuk_modul_lama(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli Uji', 'status' => true]);

        $pasien = Pasien::create([
            'no_rm' => 'RM-SHOW-001',
            'nama_pasien' => 'Pasien Show',
            'jenis_kelamin' => 'L',
        ]);

        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dokter Show',
            'no_sip' => 'SIP-SHOW-001',
            'status' => true,
        ]);

        $perawat = Perawat::create([
            'nama_perawat' => 'Perawat Show',
            'no_str' => 'STR-SHOW-001',
            'status' => true,
        ]);

        $this->actingAs($admin)->get(route('pasien.show', $pasien))->assertOk()->assertSee('Pasien Show');
        $this->actingAs($admin)->get(route('dokter.show', $dokter))->assertOk()->assertSee('Dokter Show');
        $this->actingAs($admin)->get(route('perawat.show', $perawat))->assertOk()->assertSee('Perawat Show');
        $this->actingAs($admin)->get(route('poli.show', $poli))->assertOk()->assertSee('Poli Uji');
    }

    public function test_spesialisasi_crud_dan_terhubung_ke_dokter(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli Kardiologi', 'status' => true]);

        $this->actingAs($admin)->post('/spesialisasi', [
            'kode_spesialisasi' => 'KARDIO',
            'nama_spesialisasi' => 'Kardiologi',
            'status' => 1,
        ])->assertRedirect(route('spesialisasi.index'));

        $spesialisasi = Spesialisasi::where('kode_spesialisasi', 'KARDIO')->firstOrFail();

        $this->actingAs($admin)->post('/dokter', [
            'poli_id' => $poli->id,
            'spesialisasi_id' => $spesialisasi->id,
            'nama_dokter' => 'Dr. Jantung',
            'no_sip' => 'SIP-KARDIO-001',
            'status' => 1,
        ])->assertRedirect(route('dokter.index'));

        $this->assertDatabaseHas('dokter', [
            'spesialisasi_id' => $spesialisasi->id,
            'spesialisasi' => 'Kardiologi',
        ]);

        $this->actingAs($admin)->get('/spesialisasi?q=Kardio')->assertSee('Kardiologi');
        $this->actingAs($admin)->get(route('spesialisasi.show', $spesialisasi))->assertOk();

        $this->actingAs($admin)->put(route('spesialisasi.update', $spesialisasi), [
            'kode_spesialisasi' => 'KARDIO',
            'nama_spesialisasi' => 'Kardiologi Intervensi',
            'status' => 1,
        ])->assertRedirect(route('spesialisasi.index'));

        $this->assertDatabaseHas('spesialisasi', ['nama_spesialisasi' => 'Kardiologi Intervensi']);

        $this->actingAs($admin)->delete(route('spesialisasi.destroy', $spesialisasi))
            ->assertSessionHas('error');

        Dokter::where('no_sip', 'SIP-KARDIO-001')->delete();

        $this->actingAs($admin)->delete(route('spesialisasi.destroy', $spesialisasi))
            ->assertRedirect(route('spesialisasi.index'));

        $this->assertDatabaseMissing('spesialisasi', ['kode_spesialisasi' => 'KARDIO']);
    }

    public function test_dokter_validasi_poli_wajib(): void
    {
        $this->actingAs($this->superAdmin())
            ->post('/dokter', [
                'nama_dokter' => 'Dokter Tanpa Poli',
                'no_sip' => 'SIP-INVALID-001',
                'status' => 1,
            ])
            ->assertSessionHasErrors(['poli_id']);
    }

    public function test_dokter_menolak_user_id_yang_sudah_dipakai_dokter_lain(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli User Duplikat', 'status' => true]);
        $user = User::create([
            'name' => 'Akun Dokter Duplikat',
            'email' => 'dokter-duplikat@simrs.test',
            'password' => 'kata-sandi-uji',
        ]);

        Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $user->id,
            'nama_dokter' => 'Dokter Pemilik Akun',
            'no_sip' => 'SIP-DUP-USER-001',
            'status' => true,
        ]);

        $this->actingAs($admin)->get(route('dokter.create'))
            ->assertOk()
            ->assertDontSee('dokter-duplikat@simrs.test');

        $this->actingAs($admin)->post('/dokter', [
            'poli_id' => $poli->id,
            'user_id' => $user->id,
            'nama_dokter' => 'Gibran',
            'no_sip' => 'SIP-DUP-USER-002',
            'status' => 1,
        ])->assertSessionHasErrors([
            'user_id' => 'Akun pengguna ini sudah terhubung dengan dokter lain.',
        ]);

        $this->assertDatabaseMissing('dokter', ['nama_dokter' => 'Gibran']);
    }

    public function test_edit_dokter_dapat_mempertahankan_user_id_sendiri(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli User Sendiri', 'status' => true]);
        $user = User::create([
            'name' => 'Akun Dokter Sendiri',
            'email' => 'dokter-sendiri@simrs.test',
            'password' => 'kata-sandi-uji',
        ]);
        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $user->id,
            'nama_dokter' => 'Dokter Pemilik Akun',
            'no_sip' => 'SIP-DUP-USER-003',
            'status' => true,
        ]);

        $this->actingAs($admin)->get(route('dokter.edit', $dokter))
            ->assertOk()
            ->assertSee('dokter-sendiri@simrs.test');

        $this->actingAs($admin)->put(route('dokter.update', $dokter), [
            'poli_id' => $poli->id,
            'user_id' => $user->id,
            'nama_dokter' => 'Dokter Pemilik Akun Diubah',
            'no_sip' => 'SIP-DUP-USER-003',
            'status' => 1,
        ])->assertRedirect(route('dokter.index'));

        $this->assertDatabaseHas('dokter', [
            'id' => $dokter->id,
            'user_id' => $user->id,
            'nama_dokter' => 'Dokter Pemilik Akun Diubah',
        ]);
    }

    public function test_edit_dokter_menolak_user_id_milik_dokter_lain(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli User Lain', 'status' => true]);
        $userA = User::create([
            'name' => 'Akun Dokter A',
            'email' => 'dokter-a@simrs.test',
            'password' => 'kata-sandi-uji',
        ]);
        $userB = User::create([
            'name' => 'Akun Dokter B',
            'email' => 'dokter-b@simrs.test',
            'password' => 'kata-sandi-uji',
        ]);
        $dokterA = Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $userA->id,
            'nama_dokter' => 'Dokter A',
            'no_sip' => 'SIP-DUP-USER-004',
            'status' => true,
        ]);
        Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $userB->id,
            'nama_dokter' => 'Dokter B',
            'no_sip' => 'SIP-DUP-USER-005',
            'status' => true,
        ]);

        $this->actingAs($admin)->put(route('dokter.update', $dokterA), [
            'poli_id' => $poli->id,
            'user_id' => $userB->id,
            'nama_dokter' => 'Dokter A',
            'no_sip' => 'SIP-DUP-USER-004',
            'status' => 1,
        ])->assertSessionHasErrors(['user_id']);

        $this->assertDatabaseHas('dokter', [
            'id' => $dokterA->id,
            'user_id' => $userA->id,
        ]);
    }

    public function test_seeder_master_melengkapi_data_tanpa_duplikat(): void
    {
        $poliLama = Poli::create(['nama_poli' => 'Poli Umum', 'status' => false]);
        $spesialisasiLama = Spesialisasi::create([
            'kode_spesialisasi' => 'DOKTER-SPESIALIS-JANTUNG',
            'nama_spesialisasi' => 'Dokter Spesialis Jantung',
            'status' => true,
        ]);
        $dokter = Dokter::create([
            'poli_id' => $poliLama->id,
            'spesialisasi_id' => $spesialisasiLama->id,
            'nama_dokter' => 'Dokter Jantung Lama',
            'no_sip' => 'SIP-MASTER-001',
            'spesialisasi' => 'Dokter Spesialis Jantung',
            'status' => true,
        ]);

        $namaPoli = [
            'Poli Umum', 'Poli Gigi', 'Poli Anak', 'Poli Kandungan',
            'Poli Jantung', 'Poli Penyakit Dalam', 'Poli Saraf', 'Poli Mata',
        ];
        $namaSpesialisasi = [
            'Umum', 'Anak', 'Kandungan', 'Jantung', 'Penyakit Dalam',
            'Saraf', 'Mata', 'Bedah', 'Gigi',
        ];

        $this->seed(MasterDataSeeder::class);

        $this->assertSame(count($namaPoli), Poli::count());
        $this->assertSame(count($namaSpesialisasi), Spesialisasi::count());

        foreach ($namaPoli as $nama) {
            $this->assertSame(1, Poli::where('nama_poli', $nama)->count());
            $this->assertSame(1, Poli::where('nama_poli', $nama)->where('status', true)->count());
        }

        foreach ($namaSpesialisasi as $nama) {
            $this->assertSame(1, Spesialisasi::where('nama_spesialisasi', $nama)->count());
            $this->assertSame(1, Spesialisasi::where('nama_spesialisasi', $nama)->where('status', true)->count());
        }

        $this->assertDatabaseHas('poli', [
            'id' => $poliLama->id,
            'nama_poli' => 'Poli Umum',
            'status' => true,
        ]);
        $this->assertDatabaseHas('spesialisasi', [
            'id' => $spesialisasiLama->id,
            'nama_spesialisasi' => 'Jantung',
            'status' => true,
        ]);
        $this->assertDatabaseHas('dokter', [
            'id' => $dokter->id,
            'spesialisasi_id' => $spesialisasiLama->id,
            'spesialisasi' => 'Jantung',
        ]);

        // Idempoten: dijalankan dua kali tidak menambah data master.
        $this->seed(MasterDataSeeder::class);
        $this->assertSame(count($namaPoli), Poli::count());
        $this->assertSame(count($namaSpesialisasi), Spesialisasi::count());
    }

    public function test_form_dokter_menampilkan_seluruh_master_dari_database(): void
    {
        $this->seed(MasterDataSeeder::class);
        $admin = $this->superAdmin();
        $poli = Poli::where('nama_poli', 'Poli Umum')->firstOrFail();
        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dokter Dropdown',
            'no_sip' => 'SIP-MASTER-003',
            'status' => true,
        ]);

        $this->actingAs($admin)->get(route('dokter.create'))
            ->assertOk()
            ->assertSee('Poli Kandungan')
            ->assertSee('Poli Mata')
            ->assertSee('Penyakit Dalam')
            ->assertSee('Bedah');

        $this->actingAs($admin)->get(route('dokter.edit', $dokter))
            ->assertOk()
            ->assertSee('Poli Anak')
            ->assertSee('Saraf')
            ->assertSee('Gigi');
    }

    public function test_dokter_dapat_dihubungkan_ke_poli_dan_spesialisasi_master_baru(): void
    {
        $this->seed(MasterDataSeeder::class);
        $admin = $this->superAdmin();
        $poliMata = Poli::where('nama_poli', 'Poli Mata')->firstOrFail();
        $spesialisasiMata = Spesialisasi::where('nama_spesialisasi', 'Mata')->firstOrFail();

        $this->actingAs($admin)->post('/dokter', [
            'poli_id' => $poliMata->id,
            'spesialisasi_id' => $spesialisasiMata->id,
            'nama_dokter' => 'Dokter Mata Baru',
            'no_sip' => 'SIP-MASTER-004',
            'status' => 1,
        ])->assertRedirect(route('dokter.index'));

        $dokter = Dokter::where('no_sip', 'SIP-MASTER-004')->firstOrFail();
        $this->assertDatabaseHas('dokter', [
            'id' => $dokter->id,
            'poli_id' => $poliMata->id,
            'spesialisasi_id' => $spesialisasiMata->id,
            'spesialisasi' => 'Mata',
        ]);

        $poliGigi = Poli::where('nama_poli', 'Poli Gigi')->firstOrFail();
        $spesialisasiBedah = Spesialisasi::where('nama_spesialisasi', 'Bedah')->firstOrFail();

        $this->actingAs($admin)->put(route('dokter.update', $dokter), [
            'poli_id' => $poliGigi->id,
            'spesialisasi_id' => $spesialisasiBedah->id,
            'nama_dokter' => 'Dokter Mata Baru',
            'no_sip' => 'SIP-MASTER-004',
            'status' => 1,
        ])->assertRedirect(route('dokter.index'));

        $this->assertDatabaseHas('dokter', [
            'id' => $dokter->id,
            'poli_id' => $poliGigi->id,
            'spesialisasi_id' => $spesialisasiBedah->id,
            'spesialisasi' => 'Bedah',
        ]);
    }

    public function test_kamar_dan_tempat_tidur_crud_serta_delete_guard(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/kamar', [
            'kode_kamar' => 'KMR-001',
            'nama_kamar' => 'Kamar Uji',
            'kelas' => 'kelas_1',
            'kapasitas' => 2,
            'harga_per_hari' => 150000,
            'status' => 1,
        ])->assertRedirect(route('kamar.index'));

        $kamar = Kamar::where('kode_kamar', 'KMR-001')->firstOrFail();

        $this->actingAs($admin)->post('/tempat_tidur', [
            'kamar_id' => $kamar->id,
            'nomor_tempat_tidur' => 'TT-01',
            'status' => 'tersedia',
        ])->assertRedirect(route('tempat_tidur.index'));

        $tempatTidur = TempatTidur::where('nomor_tempat_tidur', 'TT-01')->firstOrFail();

        $this->actingAs($admin)->get(route('kamar.show', $kamar))->assertOk()->assertSee('Kamar Uji');
        $this->actingAs($admin)->get(route('tempat_tidur.show', $tempatTidur))->assertOk();

        $this->actingAs($admin)->delete(route('kamar.destroy', $kamar))->assertSessionHas('error');

        $this->actingAs($admin)->put(route('tempat_tidur.update', $tempatTidur), [
            'kamar_id' => $kamar->id,
            'nomor_tempat_tidur' => 'TT-01',
            'status' => 'perawatan',
        ])->assertRedirect(route('tempat_tidur.index'));

        $this->assertDatabaseHas('tempat_tidur', ['status' => 'perawatan']);

        $this->actingAs($admin)->delete(route('tempat_tidur.destroy', $tempatTidur))
            ->assertRedirect(route('tempat_tidur.index'));
        $this->actingAs($admin)->delete(route('kamar.destroy', $kamar))
            ->assertRedirect(route('kamar.index'));

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'KMR-001']);
    }

    public function test_nomor_tempat_tidur_unik_per_kamar(): void
    {
        $admin = $this->superAdmin();
        $kamarSatu = Kamar::create([
            'kode_kamar' => 'KMR-A', 'nama_kamar' => 'Kamar A', 'kelas' => 'vip',
            'kapasitas' => 1, 'harga_per_hari' => 100000, 'status' => true,
        ]);
        $kamarDua = Kamar::create([
            'kode_kamar' => 'KMR-B', 'nama_kamar' => 'Kamar B', 'kelas' => 'vip',
            'kapasitas' => 1, 'harga_per_hari' => 100000, 'status' => true,
        ]);

        $this->actingAs($admin)->post('/tempat_tidur', [
            'kamar_id' => $kamarSatu->id, 'nomor_tempat_tidur' => '01', 'status' => 'tersedia',
        ])->assertRedirect(route('tempat_tidur.index'));

        $this->actingAs($admin)->post('/tempat_tidur', [
            'kamar_id' => $kamarSatu->id, 'nomor_tempat_tidur' => '01', 'status' => 'tersedia',
        ])->assertSessionHasErrors(['nomor_tempat_tidur']);

        $this->actingAs($admin)->post('/tempat_tidur', [
            'kamar_id' => $kamarDua->id, 'nomor_tempat_tidur' => '01', 'status' => 'tersedia',
        ])->assertRedirect(route('tempat_tidur.index'));
    }

    public function test_obat_crud_dan_validasi(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/obat', [
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Analgesik',
            'satuan' => 'tablet',
            'stok' => 20,
            'harga' => 2500,
            'status' => 1,
        ])->assertRedirect(route('obat.index'));

        $obat = Obat::where('kode_obat', 'OBT-001')->firstOrFail();

        $this->actingAs($admin)->get(route('obat.show', $obat))->assertOk()->assertSee('Paracetamol');

        $this->actingAs($admin)->put(route('obat.update', $obat), [
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Paracetamol 500mg',
            'kategori' => 'Analgesik',
            'satuan' => 'tablet',
            'stok' => 15,
            'harga' => 2750,
            'status' => 1,
        ])->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', ['nama_obat' => 'Paracetamol 500mg', 'stok' => 15]);

        $this->actingAs($admin)->post('/obat', [
            'kode_obat' => 'OBT-INVALID',
            'nama_obat' => 'Stok Negatif',
            'satuan' => 'tablet',
            'stok' => -1,
            'harga' => 1000,
            'status' => 1,
        ])->assertSessionHasErrors(['stok']);

        $this->actingAs($admin)->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'));
        $this->assertDatabaseMissing('obat', ['kode_obat' => 'OBT-001']);
    }

    public function test_manajemen_pengguna_assign_role_dan_hash_password(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/users', [
            'name' => 'User Phase Tiga',
            'email' => 'phase3@simrs.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'roles' => ['Dokter'],
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'phase3@simrs.test')->firstOrFail();

        $this->assertTrue($user->hasRole('Dokter'));
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotSame('rahasia123', $user->password);

        $this->actingAs($admin)->get(route('users.index', ['q' => 'Phase Tiga']))
            ->assertSee('User Phase Tiga');
        $this->actingAs($admin)->get(route('users.show', $user))->assertOk();

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'User Phase Tiga Diubah',
            'email' => 'phase3@simrs.test',
            'password' => '',
            'password_confirmation' => '',
            'roles' => ['Admin'],
        ])->assertRedirect(route('users.index'));

        $user->refresh();
        $this->assertSame('User Phase Tiga Diubah', $user->name);
        $this->assertTrue($user->hasRole('Admin'));
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)->delete(route('users.destroy', $admin->id))
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('users.destroy', $user->id))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['email' => 'phase3@simrs.test']);
    }

    public function test_manajemen_role_sync_permission_dan_proteksi_super_admin(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post('/roles', [
            'name' => 'Role Uji',
            'permissions' => ['pasien.view', 'pasien.create'],
        ])->assertRedirect(route('roles.index'));

        $role = Role::findByName('Role Uji', 'web');

        $this->assertTrue($role->hasPermissionTo('pasien.view'));
        $this->assertTrue($role->hasPermissionTo('pasien.create'));
        $this->assertFalse($role->hasPermissionTo('pasien.delete'));

        $this->actingAs($admin)->get(route('roles.show', $role))->assertOk();

        $this->actingAs($admin)->put(route('roles.update', $role), [
            'name' => 'Role Uji Diubah',
            'permissions' => ['pasien.view'],
        ])->assertRedirect(route('roles.index'));

        $role->refresh();
        $this->assertSame('Role Uji Diubah', $role->name);
        $this->assertFalse($role->hasPermissionTo('pasien.create'));

        $this->actingAs($admin)->delete(route('roles.destroy', Role::findByName('Super Admin', 'web')))
            ->assertSessionHas('error');

        $this->actingAs($admin)->delete(route('roles.destroy', $role))
            ->assertRedirect(route('roles.index'));
        $this->assertDatabaseMissing('roles', ['name' => 'Role Uji Diubah']);
    }

    public function test_poli_tidak_dapat_dihapus_saat_masih_memiliki_dokter(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli Guard', 'status' => true]);
        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'Dokter Guard',
            'no_sip' => 'SIP-GUARD-001',
            'status' => true,
        ]);

        $this->actingAs($admin)->delete(route('poli.destroy', $poli))->assertSessionHas('error');

        $dokter->delete();

        $this->actingAs($admin)->delete(route('poli.destroy', $poli))
            ->assertRedirect(route('poli.index'));
        $this->assertDatabaseMissing('poli', ['nama_poli' => 'Poli Guard']);
    }

    public function test_akun_doktertest_role_dokter_muncul_di_dropdown_dokter(): void
    {
        $admin = $this->superAdmin();
        $akun = User::create([
            'name' => 'Doktertest',
            'email' => 'doktertest@simrs.test',
            'password' => 'rahasia-uji-doktertest',
        ]);
        $akun->assignRole('Dokter');

        $this->assertTrue($akun->hasRole('Dokter'));
        $this->assertFalse($akun->hasRole('Super Admin'));

        $this->actingAs($admin)->get(route('users.index', ['q' => 'Doktertest']))
            ->assertOk()
            ->assertSee('Doktertest');

        $this->actingAs($admin)->get(route('dokter.create'))
            ->assertOk()
            ->assertSee('Doktertest')
            ->assertSee('doktertest@simrs.test')
            ->assertDontSee('Admin SIMRS (admin@simrs.test)')
            ->assertDontSee('Perawat Demo (perawat@simrs.test)')
            ->assertDontSee('Kasir Demo (kasir@simrs.test)')
            ->assertDontSee('Petugas Pendaftaran (pendaftaran@simrs.test)')
            ->assertDontSee('Farmasi Demo (farmasi@simrs.test)');
    }

    public function test_edit_dokter_mempertahankan_akun_sendiri_walaupun_role_non_dokter(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli Akun Sendiri', 'status' => true]);
        $akun = User::create([
            'name' => 'Akun Non Dokter',
            'email' => 'non-dokter-terhubung@simrs.test',
            'password' => 'rahasia-uji-nondokter',
        ]);
        $akun->assignRole('Admin');
        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $akun->id,
            'nama_dokter' => 'Dokter Akun Sendiri',
            'no_sip' => 'SIP-AKUN-SENDIRI-001',
            'status' => true,
        ]);

        $this->actingAs($admin)->get(route('dokter.create'))
            ->assertOk()
            ->assertDontSee('non-dokter-terhubung@simrs.test');

        $this->actingAs($admin)->get(route('dokter.edit', $dokter))
            ->assertOk()
            ->assertSee('non-dokter-terhubung@simrs.test');
    }

    public function test_satu_akun_tidak_dapat_dipakai_oleh_dua_dokter(): void
    {
        $admin = $this->superAdmin();
        $poli = Poli::create(['nama_poli' => 'Poli Akun Tunggal', 'status' => true]);
        $akun = User::create([
            'name' => 'Doktertest Duplikat',
            'email' => 'doktertest-duplikat@simrs.test',
            'password' => 'rahasia-uji-duplikat',
        ]);
        $akun->assignRole('Dokter');

        Dokter::create([
            'poli_id' => $poli->id,
            'user_id' => $akun->id,
            'nama_dokter' => 'Dokter Pertama',
            'no_sip' => 'SIP-AKUN-TUNGGAL-001',
            'status' => true,
        ]);

        $this->actingAs($admin)->post('/dokter', [
            'poli_id' => $poli->id,
            'user_id' => $akun->id,
            'nama_dokter' => 'Dokter Kedua',
            'no_sip' => 'SIP-AKUN-TUNGGAL-002',
            'status' => 1,
        ])->assertSessionHasErrors([
            'user_id' => 'Akun pengguna ini sudah terhubung dengan dokter lain.',
        ]);

        $this->assertSame(1, Dokter::where('user_id', $akun->id)->count());
    }

    public function test_akun_doktertest_dapat_login_dengan_permission_role_dokter(): void
    {
        $akun = User::create([
            'name' => 'Doktertest Login',
            'email' => 'doktertest-login@simrs.test',
            'password' => 'rahasia-uji-login',
        ]);
        $akun->assignRole('Dokter');

        $this->assertTrue(Auth::attempt([
            'email' => 'doktertest-login@simrs.test',
            'password' => 'rahasia-uji-login',
        ]));
        $this->assertTrue($akun->hasPermissionTo('pasien.view'));
        $this->assertFalse($akun->hasPermissionTo('users.view'));
    }

    private function superAdmin(): User
    {
        return User::where('email', 'superadmin@simrs.test')->firstOrFail();
    }
}
