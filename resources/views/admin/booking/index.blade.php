@extends('layouts.app')

@section('title', 'Kelola Booking')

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
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Kelola Semua Booking</h1>
    <p class="small mb-0" style="color: var(--text-muted);">Verifikasi bukti transfer, isi tautan Google Meet, dan perbarui status sesi.</p>
</div>

<div class="card-klinik p-3 p-md-4 mb-4">
    <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="status" class="form-label fw-semibold small">Filter Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach($statusLabels as $key => [$label, $class])
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-outline-sage px-3">Filter</button>
            @if(request()->filled('status'))
                <a href="{{ route('admin.booking.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card-klinik p-3 p-md-4">
    @if($bookings->isEmpty())
        <p class="text-center py-4 mb-0" style="color: var(--text-muted);">Belum ada data booking untuk filter ini.</p>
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
                            <td>
                                <div>{{ $booking->user->name }}</div>
                                <div class="small" style="color: var(--text-muted);">{{ $booking->user->no_hp ?? '-' }}</div>
                            </td>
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
                                <a href="{{ route('admin.booking.show', $booking) }}" class="btn btn-sm btn-outline-sage px-3">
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
