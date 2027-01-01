@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->kode_booking)

@php
    $statusLabels = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'text-bg-warning'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi Admin', 'text-bg-info'],
        'dikonfirmasi' => ['Dikonfirmasi', 'text-bg-success'],
        'ditolak' => ['Ditolak', 'text-bg-danger'],
        'dibatalkan' => ['Dibatalkan', 'text-bg-secondary'],
        'selesai' => ['Selesai', 'text-bg-dark'],
    ];
    [$labelStatus, $badgeClass] = $statusLabels[$booking->status] ?? [$booking->status, 'text-bg-secondary'];
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('klien.riwayat') }}" class="btn btn-outline-sage px-3">Kembali ke Riwayat</a>
    <span class="badge {{ $badgeClass }} fs-6 px-3 py-2">{{ $labelStatus }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-klinik p-4 mb-4">
            <h1 class="h4 fw-bold mb-1" style="color: var(--sage-dark);">Detail Booking #{{ $booking->kode_booking }}</h1>
            <p class="small mb-4" style="color: var(--text-muted);">
                Dibuat pada {{ $booking->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>

            <div class="d-flex flex-column gap-2 small mb-4">
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Psikolog</span>
                    <span class="fw-semibold">{{ $booking->jadwal->psikolog->nama }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Tanggal &amp; Waktu</span>
                    <span class="fw-semibold">
                        {{ $booking->jadwal->tanggal->translatedFormat('d M Y') }},
                        {{ substr($booking->jadwal->jam_mulai, 0, 5) }} - {{ substr($booking->jadwal->jam_selesai, 0, 5) }} WIB
                    </span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Mode Sesi</span>
                    <span class="fw-semibold">{{ ucfirst($booking->jadwal->mode) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color: var(--text-muted);">Total Pembayaran</span>
                    <span class="fw-bold" style="color: var(--sage-dark);">
                        Rp {{ number_format($booking->jadwal->psikolog->tarif, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="p-3 rounded-3 mb-3" style="background-color: var(--bg-cream);">
                <div class="small fw-semibold mb-1">Keluhan Anda:</div>
                <p class="small mb-0">{{ $booking->keluhan }}</p>
            </div>

            @if($booking->status === 'dikonfirmasi' || $booking->status === 'selesai')
                @if($booking->jadwal->mode === 'online' && $booking->link_meet)
                    <div class="alert alert-success mb-3">
                        <div class="fw-semibold mb-1">Tautan Google Meet Sesi Online</div>
                        <a href="{{ $booking->link_meet }}" target="_blank" rel="noopener noreferrer" class="fw-semibold">
                            {{ $booking->link_meet }}
                        </a>
                    </div>
                @elseif($booking->jadwal->mode === 'offline')
                    <div class="alert alert-success mb-3">
                        <div class="fw-semibold mb-1">Alamat Praktik Sesi Offline</div>
                        <p class="mb-0 small">{{ $booking->jadwal->psikolog->alamat_praktik }}</p>
                    </div>
                @endif
            @endif

            @if($booking->catatan_admin)
                <div class="alert {{ $booking->status === 'ditolak' ? 'alert-danger' : 'alert-info' }} mb-0">
                    <div class="fw-semibold mb-1">Catatan Admin</div>
                    <p class="mb-0 small">{{ $booking->catatan_admin }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-klinik p-4 mb-4">
            <h2 class="h5 fw-bold mb-3" style="color: var(--sage-dark);">Pembayaran &amp; Bukti Transfer</h2>

            <div class="p-3 rounded-3 mb-3 small" style="background-color: var(--sage-soft);">
                <div class="fw-semibold mb-1">Rekening Transfer Klinik</div>
                <div>Bank BCA: <strong>1234-5678-90</strong></div>
                <div>Atas Nama: <strong>Klinik RuangTenang</strong></div>
                <div class="mt-1">Nominal: <strong>Rp {{ number_format($booking->jadwal->psikolog->tarif, 0, ',', '.') }}</strong></div>
            </div>

            @if($booking->bukti_bayar)
                <div class="mb-3 small">
                    <span class="d-block mb-1 fw-semibold">Bukti yang sudah diunggah:</span>
                    <a href="{{ route('booking.bukti', $booking) }}" target="_blank" class="btn btn-sm btn-outline-sage px-3">
                        Lihat File Bukti Bayar
                    </a>
                </div>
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
                <form action="{{ route('klien.booking.upload', $booking) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label fw-semibold small">
                            {{ $booking->bukti_bayar ? 'Ganti Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                        </label>
                        <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" class="form-control" required>
                        <div class="form-text">Format: JPG, PNG, atau PDF. Maksimal 2 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-sage w-100">Kirim Bukti Pembayaran</button>
                </form>

                <form action="{{ route('klien.booking.batal', $booking) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-danger w-100">Batalkan Booking</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
