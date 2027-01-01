@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0" style="color: var(--sage-dark);">Tambah Jadwal Konseling</h1>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-sage px-3">Kembali</a>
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

            <form action="{{ route('admin.jadwal.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="psikolog_id" class="form-label fw-semibold">Psikolog</label>
                    <select id="psikolog_id" name="psikolog_id" class="form-select" required>
                        <option value="">-- Pilih Psikolog --</option>
                        @foreach($psikologs as $psikolog)
                            <option value="{{ $psikolog->id }}" @selected(old('psikolog_id') == $psikolog->id)>
                                {{ $psikolog->nama }} ({{ $psikolog->spesialisasi }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}"
                            min="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="mode" class="form-label fw-semibold">Mode Sesi</label>
                        <select id="mode" name="mode" class="form-select" required>
                            <option value="online" @selected(old('mode') === 'online')>Online (Google Meet)</option>
                            <option value="offline" @selected(old('mode') === 'offline')>Offline (Tatap Muka)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai (WIB)</label>
                        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', '09:00') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai (WIB)</label>
                        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', '10:00') }}" class="form-control" required>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" value="1" @checked(old('tersedia', true))>
                    <label class="form-check-label" for="tersedia">Jadwal tersedia untuk dibooking</label>
                </div>

                <button type="submit" class="btn btn-sage px-4">Simpan Jadwal</button>
            </form>
        </div>
    </div>
</div>
@endsection
