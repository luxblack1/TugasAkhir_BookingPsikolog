<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1 Admin
        User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.test',
            'password' => Hash::make('password'),
            'no_hp' => '081200000001',
            'role' => 'admin',
        ]);

        // 2 Klien
        User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@klien.test',
            'password' => Hash::make('password'),
            'no_hp' => '081200000002',
            'role' => 'klien',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@klien.test',
            'password' => Hash::make('password'),
            'no_hp' => '081200000003',
            'role' => 'klien',
        ]);

        // 4 Psikolog
        $daftarPsikolog = [
            [
                'nama' => 'dr. Anindya Putri, M.Psi., Psikolog',
                'spesialisasi' => 'Psikologi Klinis Dewasa',
                'deskripsi' => 'Berpengalaman mendampingi klien dewasa dalam mengelola kecemasan, stres kerja, kelelahan emosional (burnout), dan regulasi emosi.',
                'tarif' => 150000,
                'alamat_praktik' => 'Klinik Tenang Jiwa, Jl. Melati No. 14, Menteng, Jakarta Pusat',
            ],
            [
                'nama' => 'Raka Pratama, M.Psi., Psikolog',
                'spesialisasi' => 'Psikologi Remaja & Mahasiswa',
                'deskripsi' => 'Fokus pada pendampingan remaja dan mahasiswa terkait adaptasi perkuliahan, kepercayaan diri, relasi sosial, dan manajemen tekanan akademik.',
                'tarif' => 125000,
                'alamat_praktik' => 'Ruang Pulih Bandung, Jl. Dago Asri No. 8, Coblong, Bandung',
            ],
            [
                'nama' => 'Nadia Kusuma, M.Psi., Psikolog',
                'spesialisasi' => 'Konseling Keluarga & Pasangan',
                'deskripsi' => 'Membantu pasangan dan keluarga membangun komunikasi yang sehat, penyelesaian konflik, serta pendampingan peran orang tua.',
                'tarif' => 175000,
                'alamat_praktik' => 'Klinik Harmoni, Jl. Kemang Raya No. 22, Jakarta Selatan',
            ],
            [
                'nama' => 'Dimas Wijaya, M.Psi., Psikolog',
                'spesialisasi' => 'Psikologi Karier & Pengembangan Diri',
                'deskripsi' => 'Mendampingi individu dalam pengambilan keputusan karier, transisi pekerjaan, keseimbangan hidup, dan pengembangan potensi diri.',
                'tarif' => 140000,
                'alamat_praktik' => 'Pusat Konseling Sinar, Jl. Diponegoro No. 45, Surabaya',
            ],
        ];

        $slotContoh = [
            ['hari' => 1, 'mulai' => '09:00:00', 'selesai' => '10:00:00', 'mode' => 'online'],
            ['hari' => 1, 'mulai' => '13:00:00', 'selesai' => '14:00:00', 'mode' => 'offline'],
            ['hari' => 2, 'mulai' => '10:00:00', 'selesai' => '11:00:00', 'mode' => 'online'],
            ['hari' => 3, 'mulai' => '15:00:00', 'selesai' => '16:00:00', 'mode' => 'offline'],
        ];

        foreach ($daftarPsikolog as $data) {
            $psikolog = Psikolog::create($data);

            foreach ($slotContoh as $slot) {
                Jadwal::create([
                    'psikolog_id' => $psikolog->id,
                    'tanggal' => now()->addDays($slot['hari'])->toDateString(),
                    'jam_mulai' => $slot['mulai'],
                    'jam_selesai' => $slot['selesai'],
                    'mode' => $slot['mode'],
                    'tersedia' => true,
                ]);
            }
        }
    }
}
