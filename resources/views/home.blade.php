@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="card-klinik p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold mb-3" style="color: var(--sage-dark);">
                Konseling Psikolog Online dan Tatap Muka yang Terjadwal Rapi
            </h1>
            <p class="lead fs-6 mb-4" style="color: var(--text-muted);">
                Pilih psikolog sesuai kebutuhan Anda, lihat slot waktu yang masih kosong, dan pesan sesi secara online melalui Google Meet atau datang langsung ke ruang praktik.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('psikolog.index') }}" class="btn btn-sage px-4">Lihat Daftar Psikolog</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-sage px-4">Daftar Akun Klien</a>
                @endguest
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-3 rounded-3" style="background-color: var(--sage-soft);">
                <h2 class="h6 fw-bold mb-2" style="color: var(--sage-dark);">Pilihan Mode Sesi</h2>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2" style="color: var(--text-main);">
                    <li><strong>Online:</strong> Sesi video melalui tautan Google Meet setelah pembayaran terverifikasi.</li>
                    <li><strong>Offline:</strong> Tatap muka langsung di alamat praktik psikolog yang tertera.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section aria-labelledby="judul-psikolog-beranda">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h2 id="judul-psikolog-beranda" class="h4 fw-bold mb-0" style="color: var(--sage-dark);">Psikolog Tersedia</h2>
        <a href="{{ route('psikolog.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--sage-dark);">
            Lihat semua psikolog
        </a>
    </div>

    @if($psikologs->isEmpty())
        <div class="card-klinik p-4 text-center">
            <p class="mb-0" style="color: var(--text-muted);">Belum ada data psikolog yang tersedia saat ini.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($psikologs as $psikolog)
                <div class="col-md-6 col-lg-3">
                    <div class="card-klinik p-3 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            @if($psikolog->foto)
                                <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto {{ $psikolog->nama }}"
                                    width="56" height="56" class="rounded-circle object-fit-cover border flex-shrink-0">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width: 56px; height: 56px; background-color: var(--sage-soft); color: var(--sage-dark);">
                                    {{ strtoupper(mb_substr($psikolog->nama, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $psikolog->nama }}</h3>
                                <div class="small" style="color: var(--text-muted);">{{ $psikolog->spesialisasi }}</div>
                            </div>
                        </div>

                        <p class="small mb-3 flex-grow-1" style="color: var(--text-muted);">
                            {{ \Illuminate\Support\Str::limit($psikolog->deskripsi, 95) }}
                        </p>

                        <div class="border-top pt-3 mt-auto">
                            <div class="d-flex justify-content-between align-items-center small mb-2">
                                <span style="color: var(--text-muted);">Tarif sesi</span>
                                <span class="fw-bold">Rp {{ number_format($psikolog->tarif, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small mb-3">
                                <span style="color: var(--text-muted);">Jadwal kosong</span>
                                <span class="fw-semibold" style="color: var(--sage-dark);">{{ $psikolog->jadwal_tersedia_count }} slot</span>
                            </div>
                            <a href="{{ route('psikolog.show', $psikolog) }}" class="btn btn-outline-sage w-100">
                                Lihat Detail &amp; Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
