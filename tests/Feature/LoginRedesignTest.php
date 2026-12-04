<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginRedesignTest extends TestCase
{
    public function test_halaman_login_menampilkan_identitas_rsam_dan_form_baru(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke SIMRS')
            ->assertSee('Rumah Sakit Arunika Medika')
            ->assertSee('RSAM')
            ->assertSee('SIMRS')
            ->assertSee('Melayani dengan Profesional, Mengutamakan Kesehatan.')
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertSee('Ingat Saya')
            ->assertSee('Masuk')
            ->assertSee('data-lucide="eye"', false)
            ->assertSee('data-lucide="eye-off"', false)
            ->assertSee('lg:hidden', false)
            ->assertSee('overflow-x-hidden', false)
            ->assertDontSee('Kelola pelayanan kesehatan dengan lebih terarah.');
    }

    public function test_login_dengan_password_salah_menampilkan_pesan_error(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'superadmin@simrs.test',
            'password' => 'password-salah',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);

        $this->assertGuest();
    }

    public function test_remember_me_membuat_cookie_ingat_saya(): void
    {
        $response = $this->post('/login', [
            'email' => 'superadmin@simrs.test',
            'password' => 'password',
            'remember' => true,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $cookie = collect($response->headers->getCookies())
            ->first(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_'));

        $this->assertNotNull($cookie);
        $this->assertGreaterThan(time(), $cookie->getExpiresTime());
    }

    public function test_logout_mengakhiri_sesi_dan_kembali_ke_login(): void
    {
        $this->post('/login', [
            'email' => 'superadmin@simrs.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_identitas_simrs_arunika_medika(): void
    {
        $user = User::where('email', 'superadmin@simrs.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Ringkasan Rumah Sakit')
            ->assertSee('SIMRS Arunika Medika')
            ->assertSee('Rumah Sakit Arunika Medika');
    }
}
