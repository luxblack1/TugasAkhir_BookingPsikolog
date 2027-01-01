@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card-klinik p-4 p-md-5">
            <h1 class="h3 fw-bold mb-2" style="color: var(--sage-dark);">Masuk ke Akun</h1>
            <p class="small mb-4" style="color: var(--text-muted);">
                Silakan masuk untuk melakukan pemesanan jadwal konseling atau mengelola layanan.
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

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-sage w-100 mb-3">Masuk</button>

                <p class="text-center small mb-0" style="color: var(--text-muted);">
                    Belum punya akun? <a href="{{ route('register') }}" style="color: var(--sage-dark);" class="fw-semibold">Daftar sebagai klien</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
