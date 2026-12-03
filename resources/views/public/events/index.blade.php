@extends('layouts.app')

@section('title', 'Katalog Kegiatan — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="h3 fw-bold text-rj-primary mb-1">Katalog Lomba, Beasiswa & Seminar</h1>
        <p class="text-muted mb-0">Gunakan pencarian dan filter untuk menemukan kegiatan yang paling sesuai dengan kebutuhanmu.</p>
    </div>

    <div class="row g-4">
        <!-- Sidebar Filter -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-rj-primary mb-0"><i class="bi bi-funnel me-1 text-rj-secondary"></i> Filter Kegiatan</h2>
                    @if(request()->anyFilled(['q', 'type', 'category', 'level', 'fee', 'sort']))
                        <a href="{{ route('events.index') }}" class="small text-danger text-decoration-none fw-semibold">
                            Reset
                        </a>
                    @endif
                </div>

                <form action="{{ route('events.index') }}" method="GET">
                    <!-- Kata Kunci -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Kunci</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Judul, topik, panitia...">
                    </div>

                    <!-- Jenis Kegiatan -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenis Kegiatan</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">Semua Jenis</option>
                            @foreach($eventTypes as $type)
                                <option value="{{ $type->slug }}" {{ request('type') === $type->slug ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenjang Pendidikan -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenjang Peserta</label>
                        <select name="level" class="form-select form-select-sm">
                            <option value="">Semua Jenjang</option>
                            @foreach($educationLevels as $level)
                                <option value="{{ $level->slug }}" {{ request('level') === $level->slug ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kategori Topik -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Topik</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kategori Biaya -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Biaya Pendaftaran</label>
                        <select name="fee" class="form-select form-select-sm">
                            <option value="">Semua Biaya</option>
                            <option value="gratis" {{ request('fee') === 'gratis' ? 'selected' : '' }}>Gratis</option>
                            <option value="berbayar" {{ request('fee') === 'berbayar' ? 'selected' : '' }}>Berbayar</option>
                        </select>
                    </div>

                    <!-- Urutkan -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Urutkan Berdasarkan</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru Dipublikasikan</option>
                            <option value="deadline_asc" {{ request('sort') === 'deadline_asc' ? 'selected' : '' }}>Deadline Terdekat</option>
                            <option value="deadline_desc" {{ request('sort') === 'deadline_desc' ? 'selected' : '' }}>Deadline Terlama</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-rj-primary btn-sm rounded-3 py-2">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-rj-primary btn-sm rounded-3">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Hasil Kegiatan -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">
                    Menampilkan <strong class="text-rj-primary">{{ $events->count() }}</strong> dari <strong class="text-rj-primary">{{ $events->total() }}</strong> kegiatan aktif
                </span>
            </div>

            @if($events->isEmpty())
                <!-- Empty State -->
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <div class="mb-3 text-rj-secondary">
                        <i class="bi bi-search display-4"></i>
                    </div>
                    <h4 class="h5 fw-bold text-rj-primary">Kegiatan Tidak Ditemukan</h4>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 420px;">
                        Maaf, tidak ada kegiatan yang sesuai dengan kata kunci atau kombinasi filter yang kamu pilih. Coba gunakan kata kunci lain atau atur ulang filter.
                    </p>
                    <div>
                        <a href="{{ route('events.index') }}" class="btn btn-rj-primary rounded-pill px-4">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Filter
                        </a>
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach($events as $event)
                        <div class="col-md-6 col-xl-4">
                            <x-event-card :event="$event" />
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-5 d-flex justify-content-center">
                    {{ $events->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection