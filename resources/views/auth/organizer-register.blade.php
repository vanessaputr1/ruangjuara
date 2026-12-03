@extends('layouts.app')

@section('title', 'Registrasi Penyelenggara — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-rj-secondary text-white mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-megaphone-fill fs-4"></i>
                    </div>
                    <h1 class="h4 fw-bold text-rj-primary mb-1">Registrasi Akun Penyelenggara</h1>
                    <p class="text-muted small mb-0">Daftarkan organisasi, kampus, atau panitia acara untuk mempublikasikan kegiatan.</p>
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

                <form action="{{ route('organizer.register.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="organization_name" class="form-label small fw-semibold">Nama Instansi / Panitia Penyelenggara</label>
                        <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name') }}" class="form-control" placeholder="Contoh: BEM Fakultas Ilmu Komputer" required autofocus>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="official_email" class="form-label small fw-semibold">Email Resmi</label>
                            <input type="email" id="official_email" name="official_email" value="{{ old('official_email') }}" class="form-control" placeholder="panitia@organisasi.id" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Nomor Kontak / WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="081234567890" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold">Password (Min. 8 Karakter)</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-rj-primary py-2 rounded-3">
                            Buat Akun Penyelenggara
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Sudah memiliki akun penyelenggara?
                    <a href="{{ route('organizer.login') }}" class="fw-bold text-rj-secondary text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection