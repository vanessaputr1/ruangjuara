@extends('layouts.app')

@section('title', 'RuangJuara — Pusat Informasi Lomba, Beasiswa & Seminar Terverifikasi')

@section('content')
    <!-- Hero Section + Quick Search -->
    <section class="hero-rj py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-white text-rj-primary fw-bold px-3 py-2 rounded-pill mb-3 shadow-sm">
                        <i class="bi bi-patch-check-fill me-1 text-rj-secondary"></i> Platform Hub Informasi Terverifikasi
                    </span>
                    <h1 class="display-5 fw-extrabold mb-3 lh-sm text-white">
                        Temukan Peluang Lomba, Beasiswa & Seminar Terbaik di Indonesia
                    </h1>
                    <p class="lead text-white text-opacity-75 mb-4">
                        Satu pintu informasi pengembangan diri yang terstruktur untuk siswa TK hingga Mahasiswa dan Masyarakat Umum. Pantau deadline secara real-time tanpa takut ketinggalan jadwal.
                    </p>

                    <!-- Search Bar Utama -->
                    <form action="{{ route('events.index') }}" method="GET" class="bg-white p-2 rounded-4 shadow-lg">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-0 text-rj-secondary">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari judul, topik, penyelenggara...">
                                </div>
                            </div>
                            <div class="col-md-4 border-start-md">
                                <select name="type" class="form-select border-0 shadow-none text-dark">
                                    <option value="">Semua Jenis Kegiatan</option>
                                    @foreach($eventTypes as $type)
                                        <option value="{{ $type->slug }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-grid">
                                <button type="submit" class="btn btn-rj-secondary rounded-3 py-2">
                                    Cari Sekarang
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Statistik Singkat -->
                    <div class="row g-3 mt-4 pt-2">
                        <div class="col-4">
                            <div class="h4 fw-bold text-white mb-0">{{ $stats['lomba_count'] }}+</div>
                            <div class="small text-white text-opacity-75">Kompetisi & Lomba</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold text-white mb-0">{{ $stats['beasiswa_count'] }}+</div>
                            <div class="small text-white text-opacity-75">Program Beasiswa</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold text-white mb-0">{{ $stats['seminar_count'] }}+</div>
                            <div class="small text-white text-opacity-75">Seminar & Webinar</div>
                        </div>
                    </div>
                </div>

                <!-- Slider Kegiatan Unggulan (Featured Banner) -->
                <div class="col-lg-5">
                    @if($featuredEvents->isNotEmpty())
                        <div id="featuredCarousel" class="carousel slide shadow-lg rounded-4 overflow-hidden bg-white text-dark" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($featuredEvents as $index => $featured)
                                    @php
                                        $featPoster = \Illuminate\Support\Facades\Storage::disk('public')->exists($featured->poster)
                                            ? asset('storage/' . $featured->poster)
                                            : 'https://placehold.co/800x500/0E4D92/FFFFFF?text=' . urlencode($featured->title);
                                    @endphp
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <div style="height: 240px; overflow: hidden;">
                                            <img src="{{ $featPoster }}" class="d-block w-100 h-100 object-fit-cover" alt="{{ $featured->title }}">
                                        </div>
                                        <div class="p-4 bg-white">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-rj-primary-light text-rj-primary fw-bold">
                                                    <i class="bi bi-star-fill me-1 text-rj-secondary"></i> Unggulan &bull; {{ $featured->eventType->name }}
                                                </span>
                                                <small class="text-muted">Deadline: {{ $featured->deadline->translatedFormat('d M Y') }}</small>
                                            </div>
                                            <h5 class="fw-bold mb-2 text-dark">{{ Str::limit($featured->title, 55) }}</h5>
                                            <p class="small text-muted mb-3">{{ Str::limit($featured->organizer->organization_name, 45) }}</p>
                                            <a href="{{ route('events.show', $featured->slug) }}" class="btn btn-rj-primary btn-sm rounded-pill px-4">
                                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($featuredEvents->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-rj-primary rounded-circle p-2" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-rj-primary rounded-circle p-2" aria-hidden="true"></span>
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Cepat Berdasarkan Jenjang Pendidikan -->
    <section class="py-4 bg-white border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="fw-bold text-rj-primary small text-uppercase">Jelajahi Berdasarkan Jenjang:</span>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($educationLevels as $level)
                        <a href="{{ route('events.index', ['level' => $level->slug]) }}" class="btn btn-outline-rj-primary btn-sm rounded-pill px-3">
                            {{ $level->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Topik -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="h4 fw-bold text-rj-primary mb-1">Kategori Topik Kegiatan</h2>
                    <p class="text-muted small mb-0">Pilih bidang minat yang sesuai dengan bakat dan tujuan akademikmu</p>
                </div>
                <a href="{{ route('events.index') }}" class="btn btn-link text-rj-secondary fw-semibold text-decoration-none">
                    Semua Katalog <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach($categories as $category)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('events.index', ['category' => $category->slug]) }}" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 p-3 event-card bg-white">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 bg-rj-primary-light text-rj-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                    <i class="bi bi-grid-fill fs-5 text-rj-secondary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">{{ $category->name }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ $category->events_count }} Kegiatan</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Daftar Kegiatan Terbaru -->
    <section class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="h4 fw-bold text-rj-primary mb-1">Kegiatan Terbaru & Terverifikasi</h2>
                    <p class="text-muted small mb-0">Informasi lomba, beasiswa, dan seminar terbaru yang siap diikuti</p>
                </div>
                <a href="{{ route('events.index') }}" class="btn btn-rj-primary rounded-pill px-4 btn-sm">
                    Lihat Semua
                </a>
            </div>

            @if($latestEvents->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <i class="bi bi-calendar-x display-4 text-rj-secondary mb-3"></i>
                    <h5 class="fw-bold text-rj-primary">Belum Ada Kegiatan Tayang</h5>
                    <p class="text-muted small mb-0">Nantikan informasi lomba, beasiswa, dan seminar terbaru di RuangJuara.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($latestEvents as $event)
                        <div class="col-md-6 col-lg-3">
                            <x-event-card :event="$event" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Banner Ajakan Penyelenggara -->
    <section class="py-5">
        <div class="container">
            <div class="card border-0 rounded-4 hero-rj text-white p-4 p-lg-5 shadow">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="fw-bold mb-2">Punya Lomba, Beasiswa, atau Seminar?</h3>
                        <p class="text-white text-opacity-75 mb-0">
                            Publikasikan kegiatan instansi atau organisasimu di RuangJuara untuk menjangkau ribuan pelajar dan mahasiswa di seluruh Indonesia secara terarah.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('organizer.register') }}" class="btn btn-light text-rj-primary fw-bold btn-lg rounded-pill px-4 shadow-sm">
                            Daftarkan Kegiatan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection