@extends('layouts.app')

@section('title', $psikolog->nama)

@section('content')
<div class="mb-3">
    <a href="{{ route('psikolog.index') }}" class="btn btn-outline-sage px-3">Kembali ke Daftar Psikolog</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-klinik p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                @if($psikolog->foto)
                    <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto {{ $psikolog->nama }}"
                        width="72" height="72" class="rounded-circle object-fit-cover border flex-shrink-0">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0"
                        style="width: 72px; height: 72px; background-color: var(--sage-soft); color: var(--sage-dark);">
                        {{ strtoupper(mb_substr($psikolog->nama, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h1 class="h4 fw-bold mb-1" style="color: var(--sage-dark);">{{ $psikolog->nama }}</h1>
                    <div class="small fw-semibold" style="color: var(--text-muted);">{{ $psikolog->spesialisasi }}</div>
                </div>
            </div>

            <div class="mb-3">
                <h2 class="h6 fw-bold mb-1">Tentang Psikolog</h2>
                <p class="small mb-0" style="color: var(--text-muted);">{{ $psikolog->deskripsi }}</p>
            </div>

            <div class="border-top pt-3 d-flex flex-column gap-2 small">
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Tarif Konseling</span>
                    <span class="fw-bold">Rp {{ number_format($psikolog->tarif, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="d-block mb-1" style="color: var(--text-muted);">Alamat Praktik (Sesi Offline)</span>
                    <span class="fw-semibold">{{ $psikolog->alamat_praktik }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-klinik p-4">
            <h2 class="h5 fw-bold mb-1" style="color: var(--sage-dark);">Jadwal Konseling Tersedia</h2>
            <p class="small mb-4" style="color: var(--text-muted);">
                Semua waktu menggunakan zona waktu WIB (Asia/Jakarta).
            </p>

            @if($jadwals->isEmpty())
                <div class="text-center py-4 rounded-3" style="background-color: var(--bg-cream);">
                    <p class="mb-0" style="color: var(--text-muted);">Saat ini belum ada jadwal kosong untuk psikolog ini.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($jadwals as $jadwal)
                        <div class="border rounded-3 p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3"
                            style="border-color: var(--border-stone) !important;">
                            <div>
                                <div class="fw-bold">{{ $jadwal->tanggal->translatedFormat('l, d F Y') }}</div>
                                <div class="small" style="color: var(--text-muted);">
                                    Pukul {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                    &middot;
                                    <span class="badge {{ $jadwal->mode === 'online' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                        {{ ucfirst($jadwal->mode) }}
                                    </span>
                                </div>
                            </div>

                            @guest
                                <a href="{{ route('login') }}" class="btn btn-outline-sage px-3">Masuk untuk Booking</a>
                            @else
                                @if(auth()->user()->role === 'klien')
                                    <a href="{{ route('klien.booking.create', $jadwal) }}" class="btn btn-sage px-3">Pilih Jadwal Ini</a>
                                @else
                                    <span class="small" style="color: var(--text-muted);">Mode Admin</span>
                                @endif
                            @endguest
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
