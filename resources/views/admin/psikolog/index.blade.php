@extends('layouts.app')

@section('title', 'Kelola Psikolog')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Kelola Data Psikolog</h1>
        <p class="small mb-0" style="color: var(--text-muted);">Daftar psikolog yang tampil untuk pemesanan online dan offline.</p>
    </div>
    <a href="{{ route('admin.psikolog.create') }}" class="btn btn-sage px-4">Tambah Psikolog</a>
</div>

<div class="card-klinik p-3 p-md-4">
    @if($psikologs->isEmpty())
        <div class="text-center py-4">
            <p class="mb-3" style="color: var(--text-muted);">Belum ada data psikolog.</p>
            <a href="{{ route('admin.psikolog.create') }}" class="btn btn-sage px-4">Tambah Psikolog Pertama</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Psikolog</th>
                        <th>Spesialisasi</th>
                        <th>Tarif</th>
                        <th>Jadwal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($psikologs as $psikolog)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($psikolog->foto)
                                        <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto {{ $psikolog->nama }}"
                                            width="48" height="48" class="rounded-circle object-fit-cover border">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                            style="width: 48px; height: 48px; background-color: var(--sage-soft); color: var(--sage-dark);">
                                            {{ strtoupper(mb_substr($psikolog->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $psikolog->nama }}</div>
                                        <div class="small" style="color: var(--text-muted);">{{ \Illuminate\Support\Str::limit($psikolog->alamat_praktik, 45) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $psikolog->spesialisasi }}</td>
                            <td>Rp {{ number_format($psikolog->tarif, 0, ',', '.') }}</td>
                            <td>{{ $psikolog->jadwals_count }} slot</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.psikolog.edit', $psikolog) }}" class="btn btn-sm btn-outline-sage px-3">Edit</a>
                                    <form action="{{ route('admin.psikolog.destroy', $psikolog) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus psikolog ini? Semua jadwal terkait juga akan terhapus.');">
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
