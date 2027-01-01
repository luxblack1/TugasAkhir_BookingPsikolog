<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_dapat_crud_psikolog(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->post('/admin/psikolog', [
            'nama' => 'Dr. Maya Sari, M.Psi',
            'spesialisasi' => 'Psikologi Anak',
            'tarif' => 160000,
            'alamat_praktik' => 'Jl. Sudirman No. 10, Jakarta',
            'deskripsi' => 'Konseling tumbuh kembang anak.',
        ])->assertRedirect('/admin/psikolog');

        $psikolog = Psikolog::first();
        $this->assertNotNull($psikolog);

        $this->actingAs($admin)->put('/admin/psikolog/' . $psikolog->id, [
            'nama' => 'Dr. Maya Sari, M.Psi., Psikolog',
            'spesialisasi' => 'Psikologi Anak',
            'tarif' => 180000,
            'alamat_praktik' => 'Jl. Sudirman No. 10, Jakarta',
            'deskripsi' => 'Konseling tumbuh kembang anak dan remaja.',
        ])->assertRedirect('/admin/psikolog');

        $this->assertDatabaseHas('psikolog', ['tarif' => 180000]);

        $this->actingAs($admin)->delete('/admin/psikolog/' . $psikolog->id)
            ->assertRedirect('/admin/psikolog');

        $this->assertDatabaseCount('psikolog', 0);
    }

    public function test_admin_tidak_bisa_membuat_jadwal_bentrok_atau_lewat(): void
    {
        $admin = $this->buatAdmin();
        $psikolog = Psikolog::create([
            'nama' => 'Raka Pratama',
            'spesialisasi' => 'Remaja',
            'tarif' => 125000,
            'alamat_praktik' => 'Jl. Dago No. 8',
            'deskripsi' => 'Konseling remaja.',
        ]);

        $besok = now()->addDay()->toDateString();

        $this->actingAs($admin)->post('/admin/jadwal', [
            'psikolog_id' => $psikolog->id,
            'tanggal' => $besok,
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'mode' => 'online',
            'tersedia' => '1',
        ])->assertRedirect('/admin/jadwal');

        // Bentrok: 09:30 - 10:30
        $this->actingAs($admin)->post('/admin/jadwal', [
            'psikolog_id' => $psikolog->id,
            'tanggal' => $besok,
            'jam_mulai' => '09:30',
            'jam_selesai' => '10:30',
            'mode' => 'offline',
            'tersedia' => '1',
        ])->assertSessionHasErrors('jam_mulai');

        // Tanggal lewat
        $this->actingAs($admin)->post('/admin/jadwal', [
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->subDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'mode' => 'online',
            'tersedia' => '1',
        ])->assertSessionHasErrors('tanggal');

        $this->assertEquals(1, Jadwal::count());
    }

    public function test_klien_ditolak_mengakses_crud_admin(): void
    {
        $klien = User::create([
            'name' => 'Siti',
            'email' => 'siti@klien.test',
            'password' => Hash::make('password'),
            'role' => 'klien',
        ]);

        $this->actingAs($klien)->get('/admin/psikolog')->assertForbidden();
        $this->actingAs($klien)->get('/admin/jadwal')->assertForbidden();
    }
}
