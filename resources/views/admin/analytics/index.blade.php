@extends('layouts.dashboard')

@section('title', 'Statistik & Analitik Platform — RuangJuara')
@section('page_title', 'Statistik & Analitik Platform')
@section('page_subtitle', 'Metrik interaksi pengguna, klik tautan pendaftaran, guidebook, dan transaksi publikasi')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted">Total Kunjungan Detail</div>
                <div class="h3 fw-bold text-rj-primary mb-0">{{ number_format($clickStats['detail_view']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted">Klik Daftar Sekarang</div>
                <div class="h3 fw-bold text-rj-secondary mb-0">{{ number_format($clickStats['registration_link']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted">Klik Unduh Guidebook</div>
                <div class="h3 fw-bold text-info mb-0">{{ number_format($clickStats['guidebook_link']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted">Total Bookmark Tersimpan</div>
                <div class="h3 fw-bold text-success mb-0">{{ number_format($clickStats['total_bookmarks']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h2 class="h6 fw-bold text-rj-primary mb-3">10 Kegiatan Tayang dengan Interaksi Tertinggi</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Kegiatan</th>
                                <th>Penyelenggara</th>
                                <th class="text-center">Views</th>
                                <th class="text-center">Klik Daftar</th>
                                <th class="text-center">Bookmark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topEvents as $ev)
                                <tr>
                                    <td class="fw-semibold">{{ Str::limit($ev->title, 40) }}</td>
                                    <td class="text-muted">{{ $ev->organizer->organization_name }}</td>
                                    <td class="text-center fw-bold">{{ $ev->views_count }}</td>
                                    <td class="text-center text-rj-secondary fw-bold">{{ $ev->reg_clicks_count }}</td>
                                    <td class="text-center">{{ $ev->bookmarks_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h2 class="h6 fw-bold text-rj-primary mb-3">Distribusi Kegiatan per Kategori</h2>
                <div class="d-flex flex-column gap-2 small">
                    @foreach($eventsByCategory as $cat)
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                            <span class="fw-medium">{{ $cat->name }}</span>
                            <span class="badge bg-rj-primary rounded-pill">{{ $cat->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection