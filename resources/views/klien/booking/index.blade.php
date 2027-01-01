@extends('layouts.app')

@section('title', 'Riwayat Booking')

@php
    $statusLabels = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'text-bg-warning'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'text-bg-info'],
        'dikonfirmasi' => ['Dikonfirmasi', 'text-bg-success'],
        'ditolak' => ['Ditolak', 'text-bg-danger'],
        'dibatalkan' => ['Dibatalkan', 'text-bg-secondary'],
        'selesai' => ['Selesai', 'text-bg-dark'],
    ];
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Riwayat Booking Saya</h1>
        <p class="small mb-0" style="color: var(--text-muted);">Pantau status pembayaran, link Google Meet, atau jadwal sesi offline Anda.</p>
    </div>
    <a href="{{ route('psikolog.index') }}" class="btn btn-sage px-4">Booking Sesi Baru</a>
</div>

<div class="card-klinik p-3 p-md-4">
    @if($bookings->isEmpty())
        <div class="text-center py-4">
            <p class="mb-3" style="color: var(--text-muted);">Anda belum memiliki riwayat pemesanan konseling.</p>
            <a href="{{ route('psikolog.index') }}" class="btn btn-sage px-4">Cari Psikolog Sekarang</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Psikolog</th>
                        <th>Jadwal Sesi</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        @php
                            [$label, $badgeClass] = $statusLabels[$booking->status] ?? [$booking->status, 'text-bg-secondary'];
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $booking->kode_booking }}</td>
                            <td>{{ $booking->jadwal->psikolog->nama }}</td>
                            <td>
                                <div>{{ $booking->jadwal->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="small" style="color: var(--text-muted);">
                                    {{ substr($booking->jadwal->jam_mulai, 0, 5) }} - {{ substr($booking->jadwal->jam_selesai, 0, 5) }} WIB
                                </div>
                            </td>
                            <td>{{ ucfirst($booking->jadwal->mode) }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('klien.booking.show', $booking) }}" class="btn btn-sm btn-outline-sage px-3">
                                    Detail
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
