@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Kelola Jadwal Konseling</h1>
        <p class="small mb-0" style="color: var(--text-muted);">Atur slot waktu online dan offline untuk setiap psikolog.</p>
    </div>
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sage px-4">Tambah Jadwal</a>
</div>

<div class="card-klinik p-3 p-md-4 mb-4">
    <form action="{{ route('admin.jadwal.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="psikolog_id" class="form-label fw-semibold small">Filter Psikolog</label>
            <select id="psikolog_id" name="psikolog_id" class="form-select">
                <option value="">Semua Psikolog</option>
                @foreach($psikologs as $psikolog)
                    <option value="{{ $psikolog->id }}" @selected(request('psikolog_id') == $psikolog->id)>
                        {{ $psikolog->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-outline-sage px-3">Filter</button>
            @if(request()->filled('psikolog_id'))
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card-klinik p-3 p-md-4">
    @if($jadwals->isEmpty())
        <div class="text-center py-4">
            <p class="mb-3" style="color: var(--text-muted);">Belum ada jadwal ditemukan.</p>
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sage px-4">Tambah Jadwal</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Psikolog</th>
                        <th>Tanggal</th>
                        <th>Waktu (WIB)</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwals as $jadwal)
                        <tr>
                            <td class="fw-semibold">{{ $jadwal->psikolog->nama }}</td>
                            <td>{{ $jadwal->tanggal->translatedFormat('d M Y') }}</td>
                            <td>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                            <td>
                                <span class="badge {{ $jadwal->mode === 'online' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                    {{ ucfirst($jadwal->mode) }}
                                </span>
                            </td>
                            <td>
                                @if($jadwal->tersedia)
                                    <span class="badge text-bg-success">Tersedia</span>
                                @else
                                    <span class="badge text-bg-warning">Terbooking / Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-sm btn-outline-sage px-3">Edit</a>
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-3">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
