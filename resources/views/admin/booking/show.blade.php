@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->kode_booking)

@php
    $statusLabels = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'text-bg-warning'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'text-bg-info'],
        'dikonfirmasi' => ['Dikonfirmasi', 'text-bg-success'],
        'ditolak' => ['Ditolak', 'text-bg-danger'],
        'dibatalkan' => ['Dibatalkan', 'text-bg-secondary'],
        'selesai' => ['Selesai', 'text-bg-dark'],
    ];
    [$labelStatus, $badgeClass] = $statusLabels[$booking->status] ?? [$booking->status, 'text-bg-secondary'];
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('admin.booking.index') }}" class="btn btn-outline-sage px-3">Kembali ke Daftar Booking</a>
    <span class="badge {{ $badgeClass }} fs-6 px-3 py-2">{{ $labelStatus }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-klinik p-4 mb-4">
            <h1 class="h4 fw-bold mb-3" style="color: var(--sage-dark);">Booking #{{ $booking->kode_booking }}</h1>

            <div class="row g-3 small mb-4">
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Nama Klien</div>
                    <div class="fw-semibold">{{ $booking->user->name }}</div>
                </div>
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Email &amp; No. HP</div>
                    <div class="fw-semibold">{{ $booking->user->email }} / {{ $booking->user->no_hp ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Psikolog</div>
                    <div class="fw-semibold">{{ $booking->jadwal->psikolog->nama }}</div>
                </div>
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Tarif</div>
                    <div class="fw-bold">Rp {{ number_format($booking->jadwal->psikolog->tarif, 0, ',', '.') }}</div>
                </div>
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Jadwal Sesi</div>
                    <div class="fw-semibold">
                        {{ $booking->jadwal->tanggal->translatedFormat('d M Y') }},
                        {{ substr($booking->jadwal->jam_mulai, 0, 5) }} - {{ substr($booking->jadwal->jam_selesai, 0, 5) }} WIB
                    </div>
                </div>
                <div class="col-sm-6">
                    <div style="color: var(--text-muted);">Mode</div>
                    <div class="fw-semibold">{{ ucfirst($booking->jadwal->mode) }}</div>
                </div>
            </div>

            <div class="p-3 rounded-3 mb-3" style="background-color: var(--bg-cream);">
                <div class="small fw-semibold mb-1">Keluhan Klien:</div>
                <p class="small mb-0">{{ $booking->keluhan }}</p>
            </div>

            @if($booking->jadwal->mode === 'offline')
                <div class="p-3 rounded-3 mb-3 small" style="background-color: var(--sage-soft);">
                    <div class="fw-semibold mb-1">Alamat Praktik (Offline):</div>
                    <div>{{ $booking->jadwal->psikolog->alamat_praktik }}</div>
                </div>
            @elseif($booking->link_meet)
                <div class="p-3 rounded-3 mb-3 small" style="background-color: var(--sage-soft);">
                    <div class="fw-semibold mb-1">Tautan Google Meet:</div>
                    <a href="{{ $booking->link_meet }}" target="_blank" rel="noopener noreferrer">{{ $booking->link_meet }}</a>
                </div>
            @endif

            @if($booking->catatan_admin)
                <div class="alert alert-secondary small mb-0">
                    <strong>Catatan Admin:</strong> {{ $booking->catatan_admin }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-klinik p-4 mb-4">
            <h2 class="h5 fw-bold mb-3" style="color: var(--sage-dark);">Bukti Pembayaran &amp; Verifikasi</h2>

            @if($booking->bukti_bayar)
                <div class="mb-4">
                    <a href="{{ route('booking.bukti', $booking) }}" target="_blank" class="btn btn-outline-sage w-100">
                        Buka File Bukti Pembayaran
                    </a>
                </div>
            @else
                <div class="alert alert-warning small">Klien belum mengunggah bukti pembayaran.</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true))
                <form action="{{ route('admin.booking.konfirmasi', $booking) }}" method="POST" class="border-bottom pb-3 mb-3">
                    @csrf
                    @method('PATCH')
                    <h3 class="h6 fw-bold mb-2">Setujui Booking</h3>

                    @if($booking->jadwal->mode === 'online')
                        <div class="mb-3">
                            <label for="link_meet" class="form-label small fw-semibold">Tautan Google Meet</label>
                            <input type="url" id="link_meet" name="link_meet" value="{{ old('link_meet') }}"
                                placeholder="https://meet.google.com/xxx-yyyy-zzz" class="form-control" required>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="catatan_konfirmasi" class="form-label small fw-semibold">Catatan untuk Klien (Opsional)</label>
                        <textarea id="catatan_konfirmasi" name="catatan_admin" rows="2" class="form-control">{{ old('catatan_admin') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-sage w-100">Konfirmasi Pembayaran</button>
                </form>

                <form action="{{ route('admin.booking.tolak', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <h3 class="h6 fw-bold text-danger mb-2">Tolak Booking</h3>
                    <div class="mb-3">
                        <label for="alasan_tolak" class="form-label small fw-semibold">Alasan Penolakan (Wajib)</label>
                        <textarea id="alasan_tolak" name="catatan_admin" rows="2" class="form-control"
                            placeholder="Contoh: Nominal transfer tidak sesuai atau bukti buram." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-danger w-100">Tolak &amp; Kembalikan Jadwal</button>
                </form>
            @elseif($booking->status === 'dikonfirmasi')
                <form action="{{ route('admin.booking.selesai', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <p class="small" style="color: var(--text-muted);">
                        Jika sesi konseling telah selesai dilaksanakan, ubah status menjadi selesai.
                    </p>
                    <button type="submit" class="btn btn-sage w-100">Tandai Sesi Selesai</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
