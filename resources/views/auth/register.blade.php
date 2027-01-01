@extends('layouts.app')

@section('title', 'Daftar Akun Klien')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card-klinik p-4 p-md-5">
            <h1 class="h3 fw-bold mb-2" style="color: var(--sage-dark);">Daftar Akun Klien</h1>
            <p class="small mb-4" style="color: var(--text-muted);">
                Buat akun untuk memilih psikolog dan memesan jadwal sesi konseling.
            </p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                        placeholder="Contoh: 081234567890"
                        class="form-control @error('no_hp') is-invalid @enderror" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                    <div class="form-text">Minimal 6 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control" required>
                </div>

                <button type="submit" class="btn btn-sage w-100 mb-3">Buat Akun Klien</button>

                <p class="text-center small mb-0" style="color: var(--text-muted);">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--sage-dark);" class="fw-semibold">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
