@extends('layouts.app')

@section('title', 'Laporkan Kegiatan — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-rj-secondary text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.show', $event->slug) }}" class="text-rj-secondary text-decoration-none">{{ Str::limit($event->title, 35) }}</a></li>
                    <li class="breadcrumb-item active">Laporkan Kegiatan</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-flag-fill fs-4"></i>
                    </div>
                    <div>
                        <h1 class="h5 fw-bold text-rj-primary mb-1">Laporkan Kendala / Pelanggaran Kegiatan</h1>
                        <p class="text-muted small mb-0">Kegiatan: <strong>{{ $event->title }}</strong> ({{ $event->organizer->organization_name }})</p>
                    </div>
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

                <form action="{{ route('visitor.reports.store', $event->slug) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="report_type" class="form-label small fw-semibold">Jenis Laporan / Permasalahan <span class="text-danger">*</span></label>
                        <select id="report_type" name="report_type" class="form-select" required>
                            <option value="">-- Pilih Jenis Permasalahan --</option>
                            @foreach($reportTypes as $type)
                                <option value="{{ $type }}" {{ old('report_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label small fw-semibold">Deskripsi Detail Masalah <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5" class="form-control" placeholder="Jelaskan kendala yang ditemukan secara rinci agar Admin dapat segera memverifikasi dan memperbaikinya..." required>{{ old('description') }}</textarea>
                        <div class="form-text">Minimal 15 karakter. Laporan Anda akan ditinjau oleh tim Admin RuangJuara.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                        <button type="submit" class="btn btn-danger px-4 rounded-3 fw-semibold">
                            <i class="bi bi-send me-1"></i> Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection