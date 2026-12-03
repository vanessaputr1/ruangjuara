@extends('layouts.app')

@section('title', 'Login Administrator — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-rj-primary text-white mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                    <h1 class="h4 fw-bold text-rj-primary mb-1">Panel Administrator</h1>
                    <p class="text-muted small mb-0">Akses khusus pengelola platform RuangJuara.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold">Username Admin</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi admin</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-rj-primary py-2 rounded-3">
                            Masuk Panel Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection