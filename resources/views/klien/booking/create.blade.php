@extends('layouts.app')

@section('title', 'Buat Booking')

@section('content')
<div class="mb-3">
    <a href="{{ route('psikolog.show', $jadwal->psikolog_id) }}" class="btn btn-outline-sage px-3">Kembali ke Detail Psikolog</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-klinik p-4">
            <h2 class="h5 fw-bold mb-3" style="color: var(--sage-dark);">Ringkasan Jadwal</h2>
            <div class="d-flex flex-column gap-2 small">
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Psikolog</span>
                    <span class="fw-semibold text-end">{{ $jadwal->psikolog->nama }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Spesialisasi</span>
                    <span class="text-end">{{ $jadwal->psikolog->spesialisasi }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Tanggal</span>
                    <span class="fw-semibold">{{ $jadwal->tanggal->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Waktu</span>
                    <span class="fw-semibold">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Mode Sesi</span>
                    <span class="badge {{ $jadwal->mode === 'online' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                        {{ ucfirst($jadwal->mode) }}
                    </span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between fs-6">
                    <span class="fw-semibold">Total Biaya</span>
                    <span class="fw-bold" style="color: var(--sage-dark);">Rp {{ number_format($jadwal->psikolog->tarif, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-klinik p-4">
            <h1 class="h4 fw-bold mb-1" style="color: var(--sage-dark);">Form Pemesanan Konseling</h1>
            <p class="small mb-4" style="color: var(--text-muted);">
                Ceritakan keluhan atau topik yang ingin dibahas. Informasi keluhan bersifat rahasia dan hanya dapat dibaca oleh Anda dan admin klinik.
            </p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('klien.booking.store', $jadwal) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="keluhan" class="form-label fw-semibold">Keluhan / Topik Konseling</label>
                    <textarea id="keluhan" name="keluhan" rows="5" class="form-control"
                        placeholder="Tuliskan keluhan utama atau hal yang ingin Anda konsultasikan..." required>{{ old('keluhan') }}</textarea>
                    <div class="form-text">Minimal 10 karakter.</div>
                </div>

                <button type="submit" class="btn btn-sage px-4">Konfirmasi &amp; Lanjut ke Pembayaran</button>
            </form>
        </div>
    </div>
</div>
@endsection
