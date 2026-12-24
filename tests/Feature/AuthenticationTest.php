<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_percobaan_login_gagal_berulang_dibatasi_dengan_429(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@uninus.test',
            'password' => Hash::make('Rahasia123!'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.submit'), [
                'email' => 'admin@uninus.test',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@uninus.test',
            'password' => 'salah',
        ])
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertSee('Percobaan login terlalu banyak');

        $this->assertGuest();
    }

    public function test_login_berhasil_menghapus_penghitung_dan_logout_mengakhiri_sesi(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@uninus.test',
            'password' => Hash::make('Rahasia123!'),
        ]);

        for ($i = 0; $i < 4; $i++) {
            $this->post(route('admin.login.submit'), [
                'email' => 'admin@uninus.test',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@uninus.test',
            'password' => 'Rahasia123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('status', 'Anda telah keluar dari Portal Admin.');

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@uninus.test',
            'password' => 'Rahasia123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_akun_tanpa_peran_admin_atau_editor_tidak_dapat_login(): void
    {
        User::factory()->create([
            'email' => 'tamu@uninus.test',
            'role' => 'pengunjung',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => 'tamu@uninus.test',
            'password' => 'Rahasia123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_tidak_ada_registrasi_publik(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pendaftar',
            'email' => 'pendaftar@uninus.test',
            'password' => 'Rahasia123!',
        ])->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }
}
