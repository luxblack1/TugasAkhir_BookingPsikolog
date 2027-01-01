<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Psikolog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dan_daftar_psikolog_serta_filter_berfungsi(): void
    {
        Psikolog::create([
            'nama' => 'dr. Anindya Putri',
            'spesialisasi' => 'Psikologi Klinis Dewasa',
            'tarif' => 150000,
            'alamat_praktik' => 'Jakarta',
            'deskripsi' => 'Konseling dewasa.',
        ]);

        Psikolog::create([
            'nama' => 'Raka Pratama',
            'spesialisasi' => 'Psikologi Remaja',
            'tarif' => 125000,
            'alamat_praktik' => 'Bandung',
            'deskripsi' => 'Konseling remaja.',
        ]);

        $this->get('/')->assertOk()->assertSee('dr. Anindya Putri');

        $this->get('/psikolog?cari=Raka')
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertDontSee('dr. Anindya Putri');

        $this->get('/psikolog?spesialisasi=' . urlencode('Psikologi Klinis Dewasa'))
            ->assertOk()
            ->assertSee('dr. Anindya Putri')
            ->assertDontSee('Raka Pratama');
    }

    public function test_detail_psikolog_hanya_menampilkan_jadwal_kosong_dan_belum_lewat(): void
    {
        $psikolog = Psikolog::create([
            'nama' => 'Nadia Kusuma',
            'spesialisasi' => 'Keluarga',
            'tarif' => 175000,
            'alamat_praktik' => 'Jakarta Selatan',
            'deskripsi' => 'Konseling keluarga.',
        ]);

        // Jadwal kosong masa depan (harus tampil)
        Jadwal::create([
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:00:00',
            'mode' => 'online',
            'tersedia' => true,
        ]);

        // Jadwal sudah terbooking (tidak boleh tampil)
        Jadwal::create([
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->addDays(3)->toDateString(),
            'jam_mulai' => '14:00:00',
            'jam_selesai' => '15:00:00',
            'mode' => 'offline',
            'tersedia' => false,
        ]);

        // Jadwal sudah lewat (tidak boleh tampil)
        Jadwal::create([
            'psikolog_id' => $psikolog->id,
            'tanggal' => now()->subDay()->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '09:00:00',
            'mode' => 'online',
            'tersedia' => true,
        ]);

        $this->get('/psikolog/' . $psikolog->id)
            ->assertOk()
            ->assertSee('10:00 - 11:00')
            ->assertDontSee('14:00 - 15:00')
            ->assertDontSee('08:00 - 09:00');
    }
}
