@extends('layouts.app')

@section('title', 'Daftar Psikolog')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1" style="color: var(--sage-dark);">Daftar Psikolog</h1>
    <p class="small mb-0" style="color: var(--text-muted);">Cari berdasarkan nama atau saring sesuai bidang spesialisasi.</p>
</div>

<div class="card-klinik p-3 p-md-4 mb-4">
    <form action="{{ route('psikolog.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label for="cari" class="form-label fw-semibold small">Cari Nama Psikolog</label>
            <input type="text" id="cari" name="cari" value="{{ request('cari') }}"
                placeholder="Ketik nama psikolog..." class="form-control">
        </div>
        <div class="col-md-4">
            <label for="spesialisasi" class="form-label fw-semibold small">Filter Spesialisasi</label>
            <select id="spesialisasi" name="spesialisasi" class="form-select">
                <option value="">Semua Spesialisasi</option>
                @foreach($spesialisasiList as $item)
                    <option value="{{ $item }}" @selected(request('spesialisasi') === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sage flex-grow-1">Cari</button>
            @if(request()->filled('cari') || request()->filled('spesialisasi'))
                <a href="{{ route('psikolog.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
            @endif
        </div>
    </form>
</div>

@if($psikologs->isEmpty())
    <div class="card-klinik p-5 text-center">
        <p class="mb-3" style="color: var(--text-muted);">Tidak ada psikolog yang cocok dengan pencarian Anda.</p>
        <a href="{{ route('psikolog.index') }}" class="btn btn-outline-sage px-4">Tampilkan Semua Psikolog</a>
    </div>
@else
    <div class="row g-3">
        @foreach($psikologs as $psikolog)
            <div class="col-md-6">
                <div class="card-klinik p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        @if($psikolog->foto)
                            <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto {{ $psikolog->nama }}"
                                width="64" height="64" class="rounded-circle object-fit-cover border flex-shrink-0">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0"
                                style="width: 64px; height: 64px; background-color: var(--sage-soft); color: var(--sage-dark);">
                                {{ strtoupper(mb_substr($psikolog->nama, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $psikolog->nama }}</h2>
                            <div class="small fw-semibold mb-1" style="color: var(--sage-dark);">{{ $psikolog->spesialisasi }}</div>
                            <div class="small" style="color: var(--text-muted);">{{ $psikolog->alamat_praktik }}</div>
                        </div>
                    </div>

                    <p class="small mb-3 flex-grow-1" style="color: var(--text-muted);">
                        {{ \Illuminate\Support\Str::limit($psikolog->deskripsi, 140) }}
                    </p>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
                        <div>
                            <div class="fw-bold">Rp {{ number_format($psikolog->tarif, 0, ',', '.') }} <span class="small fw-normal" style="color: var(--text-muted);">/ sesi</span></div>
                            <div class="small" style="color: var(--sage-dark);">{{ $psikolog->jadwal_tersedia_count }} jadwal kosong</div>
                        </div>
                        <a href="{{ route('psikolog.show', $psikolog) }}" class="btn btn-sage px-4">Lihat Jadwal</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
