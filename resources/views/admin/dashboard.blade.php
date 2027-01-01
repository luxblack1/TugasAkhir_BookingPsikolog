@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Dashboard Admin</h1>
        <p class="small mb-0" style="color: var(--text-muted);">Ringkasan data psikolog, klien, dan antrean verifikasi pembayaran.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.psikolog.create') }}" class="btn btn-outline-sage px-3">Tambah Psikolog</a>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sage px-3">Tambah Jadwal</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-klinik p-3 h-100">
            <div class="small mb-1" style="color: var(--text-muted);">Total Psikolog</div>
            <div class="h2 fw-bold mb-0" style="color: var(--sage-dark);">{{ $jumlahPsikolog }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-klinik p-3 h-100">
            <div class="small mb-1" style="color: var(--text-muted);">Total Klien</div>
            <div class="h2 fw-bold mb-0" style="color: var(--sage-dark);">{{ $jumlahKlien }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-klinik p-3 h-100">
            <div class="small mb-1" style="color: var(--text-muted);">Total Booking</div>
            <div class="h2 fw-bold mb-0" style="color: var(--sage-dark);">{{ $jumlahBooking }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-klinik p-3 h-100" style="border-color: #E6C775; background-color: #FFFDF6;">
            <div class="small mb-1" style="color: #6B4D09;">Menunggu Verifikasi</div>
            <div class="h2 fw-bold mb-0" style="color: #6B4D09;">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
</div>

<div class="card-klinik p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0" style="color: var(--sage-dark);">Antrean Verifikasi Pembayaran</h2>
        <a href="{{ route('admin.booking.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--sage-dark);">
            Lihat Semua Booking
        </a>
    </div>

    @if($bookingPerluVerifikasi->isEmpty())
    <p class="small mb-0 py-3 text-center" style="color: var(--text-muted);">
        Tidak ada pembayaran yang menunggu verifikasi saat ini.
    </p>
    @else
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Klien</th>
                    <th>Psikolog</th>
                    <th>Jadwal</th>
                    <th>Mode</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookingPerluVerifikasi as $booking)
                <tr>
                    <td class="fw-semibold">{{ $booking->kode_booking }}</td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->jadwal->psikolog->nama }}</td>
                    <td>
                        {{ $booking->jadwal->tanggal->translatedFormat('d M Y') }}
                        ({{ substr($booking->jadwal->jam_mulai, 0, 5) }} WIB)
                    </td>
                    <td>{{ ucfirst($booking->jadwal->mode) }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.booking.show', $booking) }}" class="btn btn-sm btn-sage px-3">
                            Periksa
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection