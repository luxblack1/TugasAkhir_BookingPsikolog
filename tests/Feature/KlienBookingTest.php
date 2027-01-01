<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KlienBookingTest extends TestCase
{
    use RefreshDatabase;

    private function buatKlien(string $email = 'klien1@test.com'): User
    {
        return User::create([
            'name' => 'Klien Uji',
            'email' => $email,
            'password' => Hash::make('password'),
            'no_hp' => '08123456789',
            'role' => 'klien',
        ]);
    }

    private function buatJadwal(bool $tersedia = true, int $tambahHari = 2): Jadwal
    {
        $psikolog = Psikolog::create([
            'nama' => 'dr. Anindya Putri',
            'spesialisasi' => 'Psikologi Klinis',
            'tarif' => 150000,
            'alamat_praktik' => 'Jl. Melati No. 14, Jakarta',
            'deskripsi' => 'Konseling dewasa.',
        ]);

        return Jadwal::create([
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->addDays($tambahHari)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:00:00',
            'mode' => 'online',
            'tersedia' => $tersedia,
        ]);
    }

    public function test_klien_dapat_membuat_booking_dan_mencegah_double_booking(): void
    {
        $klien1 = $this->buatKlien('klien1@test.com');
        $klien2 = $this->buatKlien('klien2@test.com');
        $jadwal = $this->buatJadwal();

        $this->actingAs($klien1)
            ->post('/booking/buat/' . $jadwal->id, [
                'keluhan' => 'Merasa cemas berlebihan dan sulit tidur akhir-akhir ini.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('booking', [
            'user_id' => $klien1->id,
            'jadwal_id' => $jadwal->id,
            'status' => 'menunggu_pembayaran',
        ]);
        $this->assertFalse($jadwal->fresh()->tersedia);

        // Klien kedua mencoba booking jadwal yang sama
        $this->actingAs($klien2)
            ->post('/booking/buat/' . $jadwal->id, [
                'keluhan' => 'Ingin konsultasi masalah pekerjaan dan stres.',
            ])
            ->assertRedirect('/psikolog/' . $jadwal->psikolog_id)
            ->assertSessionHas('error');

        $this->assertEquals(1, Booking::count());
    }

    public function test_jadwal_lewat_tidak_dapat_dibooking(): void
    {
        $klien = $this->buatKlien();
        $jadwalLewat = $this->buatJadwal(true, -1);

        $this->actingAs($klien)
            ->post('/booking/buat/' . $jadwalLewat->id, [
                'keluhan' => 'Ingin konsultasi jadwal yang sudah lewat.',
            ])
            ->assertRedirect('/psikolog/' . $jadwalLewat->psikolog_id)
            ->assertSessionHas('error');

        $this->assertEquals(0, Booking::count());
    }

    public function test_klien_dapat_upload_bukti_bayar_valid_dan_menolak_format_salah(): void
    {
        Storage::fake('local');
        $klien = $this->buatKlien();
        $jadwal = $this->buatJadwal();

        $booking = Booking::create([
            'kode_booking' => 'BK-TEST-001',
            'user_id' => $klien->id,
            'jadwal_id' => $jadwal->id,
            'keluhan' => 'Keluhan uji upload bukti pembayaran.',
            'status' => 'menunggu_pembayaran',
        ]);

        // Format ditolak (.txt)
        $this->actingAs($klien)
            ->post('/booking/' . $booking->id . '/upload-bukti', [
                'bukti_bayar' => UploadedFile::fake()->create('catatan.txt', 50),
            ])
            ->assertSessionHasErrors('bukti_bayar');

        // Format valid (.pdf)
        $this->actingAs($klien)
            ->post('/booking/' . $booking->id . '/upload-bukti', [
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 500, 'application/pdf'),
            ])
            ->assertRedirect('/booking/' . $booking->id);

        $booking->refresh();
        $this->assertEquals('menunggu_verifikasi', $booking->status);
        Storage::disk('local')->assertExists($booking->bukti_bayar);
    }

    public function test_klien_dapat_membatalkan_booking_dan_jadwal_kembali_tersedia(): void
    {
        $klien = $this->buatKlien();
        $jadwal = $this->buatJadwal(false);

        $booking = Booking::create([
            'kode_booking' => 'BK-TEST-002',
            'user_id' => $klien->id,
            'jadwal_id' => $jadwal->id,
            'keluhan' => 'Keluhan uji pembatalan booking.',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($klien)
            ->patch('/booking/' . $booking->id . '/batal')
            ->assertRedirect('/booking/' . $booking->id);

        $this->assertEquals('dibatalkan', $booking->fresh()->status);
        $this->assertTrue($jadwal->fresh()->tersedia);
    }

    public function test_klien_lain_tidak_dapat_mengakses_booking_dan_keluhan_orang_lain(): void
    {
        $klien1 = $this->buatKlien('pemilik@test.com');
        $klien2 = $this->buatKlien('penyusup@test.com');
        $jadwal = $this->buatJadwal(false);

        $booking = Booking::create([
            'kode_booking' => 'BK-TEST-003',
            'user_id' => $klien1->id,
            'jadwal_id' => $jadwal->id,
            'keluhan' => 'Keluhan rahasia milik klien pertama.',
            'status' => 'menunggu_pembayaran',
        ]);

        $this->actingAs($klien2)->get('/booking/' . $booking->id)->assertForbidden();
        $this->actingAs($klien2)->patch('/booking/' . $booking->id . '/batal')->assertForbidden();
        $this->actingAs($klien2)->get('/booking/' . $booking->id . '/bukti')->assertForbidden();
    }
}
