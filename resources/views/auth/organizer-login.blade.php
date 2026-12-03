@extends('layouts.app')

@section('title', 'Masuk Portal Penyelenggara — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-rj-primary text-white mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-building-check fs-4"></i>
                    </div>
                    <h1 class="h4 fw-bold text-rj-primary mb-1">Portal Penyelenggara</h1>
                    <p class="text-muted small mb-0">Kelola publikasi lomba, beasiswa, dan seminar instansi Anda.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('organizer.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="official_email" class="form-label small fw-semibold">Email Resmi Instansi / Panitia</label>
                        <input type="email" id="official_email" name="official_email" value="{{ old('official_email') }}" class="form-control" placeholder="panitia@instansi.ac.id" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi masuk</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-rj-primary py-2 rounded-3">
                            Masuk ke Dashboard Penyelenggara
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Instansi atau panitia baru?
                    <a href="{{ route('organizer.register') }}" class="fw-bold text-rj-secondary text-decoration-none">Daftar Sebagai Penyelenggara</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection