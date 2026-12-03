@extends('layouts.app')

@section('title', 'Daftar Akun Peserta — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-rj-secondary text-white mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-person-plus-fill fs-4"></i>
                    </div>
                    <h1 class="h4 fw-bold text-rj-primary mb-1">Buat Akun Peserta</h1>
                    <p class="text-muted small mb-0">Gratis untuk pelajar, mahasiswa, dan masyarakat umum.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('visitor.register.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="full_name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" class="form-control" placeholder="Contoh: Fadlan Satrio Wicaksono" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password (Min. 8 Karakter)</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Buat password kuat" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-rj-primary py-2 rounded-3">
                            Daftar Akun Peserta
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Sudah memiliki akun?
                    <a href="{{ route('visitor.login') }}" class="fw-bold text-rj-secondary text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection