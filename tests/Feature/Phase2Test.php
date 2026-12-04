<?php

namespace Tests\Feature;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase2Test extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('users')) {
            $this->markTestSkipped('Database SIMRS tidak tersedia pada koneksi testing.');
        }
    }

    public function test_halaman_login_dapat_diakses(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_dengan_kredensial_benar_berhasil(): void
    {
        $response = $this->post('/login', [
            'email' => 'superadmin@simrs.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_dengan_kredensial_salah_menampilkan_error(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'superadmin@simrs.test',
            'password' => 'salah-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_super_admin_dapat_melihat_dashboard_dan_data(): void
    {
        $user = User::where('email', 'superadmin@simrs.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Ringkasan Rumah Sakit')
            ->assertSee('Total Pasien')
            ->assertSee('Statistik Kunjungan');

        $this->actingAs($user)->get('/pasien')->assertOk();
        $this->actingAs($user)->get('/poli')->assertOk();
        $this->actingAs($user)->get('/dokter')->assertOk();
        $this->actingAs($user)->get('/perawat')->assertOk();
    }

    public function test_petugas_pendaftaran_hanya_mengakses_haknya(): void
    {
        $petugas = User::where('email', 'pendaftaran@simrs.test')->firstOrFail();

        $this->actingAs($petugas)->get('/pasien')->assertOk();
        $this->actingAs($petugas)->get('/pasien/create')->assertOk();
        $this->actingAs($petugas)->get('/poli')->assertForbidden();
        $this->actingAs($petugas)->get('/dokter')->assertForbidden();
    }

    public function test_farmasi_dan_kasir_tidak_dapat_mengakses_master_data(): void
    {
        $farmasi = User::where('email', 'farmasi@simrs.test')->firstOrFail();
        $kasir = User::where('email', 'kasir@simrs.test')->firstOrFail();

        $this->actingAs($farmasi)->get('/pasien')->assertForbidden();
        $this->actingAs($kasir)->get('/perawat')->assertForbidden();
        $this->actingAs($farmasi)->get('/')->assertOk();
    }

    public function test_dashboard_menampilkan_data_nyata_dari_database(): void
    {
        $admin = User::where('email', 'admin@simrs.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee((string) Pasien::count());
    }

    public function test_role_dan_permission_terdaftar(): void
    {
        $user = User::where('email', 'superadmin@simrs.test')->firstOrFail();

        $this->assertTrue($user->hasRole('Super Admin'));
        $this->assertTrue($user->hasPermissionTo('dashboard.view'));
        $this->assertTrue($user->hasPermissionTo('pasien.delete'));
    }
}
