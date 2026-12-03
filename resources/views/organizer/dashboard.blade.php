@extends('layouts.dashboard')

@section('title', 'Dashboard Penyelenggara — RuangJuara')
@section('page_title', 'Dashboard Penyelenggara')
@section('page_subtitle', 'Ringkasan pengajuan kegiatan, status verifikasi, dan riwayat pembayaran publikasi')

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('topbar_actions')
    <a href="{{ route('organizer.events.create') }}" class="btn btn-rj-primary btn-sm rounded-pill px-3">
        <i class="bi bi-plus-lg me-1"></i> Ajukan Kegiatan
    </a>
@endsection

@section('content')
    <!-- Kartu Statistik Status -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Total Kegiatan</div>
                <div class="h3 fw-bold text-rj-primary mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Draft</div>
                <div class="h3 fw-bold text-secondary mb-0">{{ $stats['draft'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Menunggu Verifikasi</div>
                <div class="h3 fw-bold text-info mb-0">{{ $stats['pending_verification'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Perlu Revisi</div>
                <div class="h3 fw-bold text-warning mb-0">{{ $stats['revision'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Proses Bayar / ACC</div>
                <div class="h3 fw-bold text-rj-secondary mb-0">{{ $stats['waiting_payment'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="small text-muted mb-1">Tayang / Aktif</div>
                <div class="h3 fw-bold text-success mb-0">{{ $stats['published'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Daftar Pengajuan Terbaru & Catatan Admin -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-rj-primary mb-0">Status Pengajuan Kegiatan Terbaru</h2>
                    <a href="{{ route('organizer.events.index') }}" class="small text-rj-secondary text-decoration-none fw-semibold">Lihat Semua</a>
                </div>

                @if($recentEvents->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-folder-plus display-5 text-rj-secondary d-block mb-2"></i>
                        <p class="small mb-3">Belum ada kegiatan yang diajukan.</p>
                        <a href="{{ route('organizer.events.create') }}" class="btn btn-rj-primary btn-sm rounded-pill px-4">Buat Pengajuan Pertama</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul Kegiatan</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Catatan Admin</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEvents as $event)
                                    <tr>
                                        <td class="fw-semibold">{{ Str::limit($event->title, 40) }}</td>
                                        <td>{{ $event->eventType->name }}</td>
                                        <td>@include('organizer.partials.status-badge', ['status' => $event->publication_status])</td>
                                        <td class="text-muted">{{ Str::limit($event->admin_note ?? '-', 45) }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('organizer.events.show', $event) }}" class="btn btn-outline-rj-primary btn-sm rounded-pill px-3">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Pembayaran Publikasi -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h2 class="h6 fw-bold text-rj-primary mb-3">Riwayat Pembayaran Publikasi</h2>

                @if($transactions->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-receipt fs-2 d-block mb-2 text-rj-secondary"></i>
                        Belum ada tagihan atau riwayat transaksi pembayaran.
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($transactions as $trx)
                            <div class="p-3 rounded-3 border bg-light small">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-rj-primary">{{ $trx->order_id }}</span>
                                    <span class="badge {{ $trx->payment_status === 'settlement' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($trx->payment_status) }}
                                    </span>
                                </div>
                                <div class="text-muted text-truncate mb-1">{{ $trx->event->title ?? '-' }}</div>
                                <div class="fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection