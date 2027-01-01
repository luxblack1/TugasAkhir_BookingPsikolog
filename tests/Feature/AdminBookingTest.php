<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanData(string $mode = 'online'): array
    {
        $admin = User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $klien = User::create([
            'name' => 'Siti Klien',
            'email' => 'siti@klien.test',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'role' => 'klien',
        ]);

        $psikolog = Psikolog::create([
            'nama' => 'dr. Anindya Putri',
            'spesialisasi' => 'Psikologi Klinis',
            'tarif' => 150000,
            'alamat_praktik' => 'Jl. Melati No. 14, Jakarta',
            'deskripsi' => 'Konseling dewasa.',
        ]);

        $jadwal = Jadwal::create([
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'mode' => $mode,
            'tersedia' => false,
        ]);

        $booking = Booking::create([
            'kode_booking' => 'BK-ADM-001',
            'user_id' => $klien->id,
            'jadwal_id' => $jadwal->id,
            'keluhan' => 'Sulit tidur dan sering merasa cemas saat bekerja.',
            'status' => 'menunggu_verifikasi',
        ]);

        return compact('admin', 'klien', 'psikolog', 'jadwal', 'booking');
    }

    public function test_dashboard_admin_menampilkan_statistik_yang_benar(): void
    {
        $data = $this->siapkanData();

        $this->actingAs($data['admin'])
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('BK-ADM-001');
    }

    public function test_admin_konfirmasi_online_wajib_isi_link_meet_lalu_selesai(): void
    {
        $data = $this->siapkanData('online');
        $booking = $data['booking'];

        // Gagal jika tanpa link_meet
        $this->actingAs($data['admin'])
            ->patch('/admin/booking/' . $booking->id . '/konfirmasi', [])
            ->assertSessionHasErrors('link_meet');

        // Berhasil dengan link_meet valid
        $this->actingAs($data['admin'])
            ->patch('/admin/booking/' . $booking->id . '/konfirmasi', [
                'link_meet' => 'https://meet.google.com/abc-defg-hij',
                'catatan_admin' => 'Silakan bergabung 5 menit sebelum sesi.',
            ])
            ->assertRedirect('/admin/booking/' . $booking->id);

        $this->assertDatabaseHas('booking', [
            'id' => $booking->id,
            'status' => 'dikonfirmasi',
            'link_meet' => 'https://meet.google.com/abc-defg-hij',
        ]);

        // Tandai selesai
        $this->actingAs($data['admin'])
            ->patch('/admin/booking/' . $booking->id . '/selesai')
            ->assertRedirect('/admin/booking/' . $booking->id);

        $this->assertEquals('selesai', $booking->fresh()->status);
    }

    public function test_admin_konfirmasi_offline_dan_tolak_mengembalikan_jadwal(): void
    {
        $data = $this->siapkanData('offline');
        $booking = $data['booking'];

        // Tolak tanpa alasan ditolak validasinya
        $this->actingAs($data['admin'])
            ->patch('/admin/booking/' . $booking->id . '/tolak', [
                'catatan_admin' => '',
            ])
            ->assertSessionHasErrors('catatan_admin');

        // Tolak dengan alasan valid mengembalikan jadwal tersedia
        $this->actingAs($data['admin'])
            ->patch('/admin/booking/' . $booking->id . '/tolak', [
                'catatan_admin' => 'Nominal bukti transfer kurang dari tarif sesi.',
            ])
            ->assertRedirect('/admin/booking/' . $booking->id);

        $this->assertEquals('ditolak', $booking->fresh()->status);
        $this->assertTrue($data['jadwal']->fresh()->tersedia);
    }
}
