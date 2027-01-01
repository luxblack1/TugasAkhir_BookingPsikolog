<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_register_dapat_diakses_tamu(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_saat_akses_halaman_terproteksi(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/riwayat')->assertRedirect('/login');
    }

    public function test_klien_dapat_registrasi_dan_akses_riwayat_tapi_ditolak_ke_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ani Klien',
            'email' => 'ani@klien.test',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ani@klien.test',
            'role' => 'klien',
        ]);

        $this->get('/riwayat')->assertOk();
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_dapat_login_dan_akses_dashboard_admin(): void
    {
        User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.test',
            'password' => Hash::make('password'),
            'no_hp' => '081200000001',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@klinik.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/riwayat')->assertForbidden();
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::create([
            'name' => 'Siti',
            'email' => 'siti@klien.test',
            'password' => Hash::make('password'),
            'role' => 'klien',
        ]);

        $response = $this->post('/login', [
            'email' => 'siti@klien.test',
            'password' => 'salah-nih',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
