@extends('layouts.app')

@section('title', 'Edit Psikolog')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0" style="color: var(--sage-dark);">Edit Data Psikolog</h1>
            <a href="{{ route('admin.psikolog.index') }}" class="btn btn-outline-sage px-3">Kembali</a>
        </div>

        <div class="card-klinik p-4">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.psikolog.update', $psikolog) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap &amp; Gelar</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $psikolog->nama) }}" class="form-control" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="spesialisasi" class="form-label fw-semibold">Spesialisasi</label>
                        <input type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $psikolog->spesialisasi) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="tarif" class="form-label fw-semibold">Tarif per Sesi (Rp)</label>
                        <input type="number" id="tarif" name="tarif" value="{{ old('tarif', $psikolog->tarif) }}" min="0" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat_praktik" class="form-label fw-semibold">Alamat Praktik (untuk sesi offline)</label>
                    <textarea id="alamat_praktik" name="alamat_praktik" rows="2" class="form-control" required>{{ old('alamat_praktik', $psikolog->alamat_praktik) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi &amp; Pendekatan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $psikolog->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label fw-semibold">Ganti Foto Profil (Opsional, JPG/PNG maks 2 MB)</label>
                    @if($psikolog->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto {{ $psikolog->nama }}"
                                width="72" height="72" class="rounded object-fit-cover border">
                        </div>
                    @endif
                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="form-control">
                </div>

                <button type="submit" class="btn btn-sage px-4">Perbarui Psikolog</button>
            </form>
        </div>
    </div>
</div>
@endsection
