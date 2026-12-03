@extends('layouts.dashboard')

@section('title', 'Tinjau Pengajuan Kegiatan — RuangJuara')
@section('page_title', 'Tinjauan & Keputusan Moderasi Kegiatan')
@section('page_subtitle', $event->title)

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('topbar_actions')
    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Konten Lengkap Kegiatan -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div>
                    <span class="badge bg-rj-primary-light text-rj-primary me-1">{{ $event->eventType->name }}</span>
                    <span class="badge bg-light text-dark border">{{ $event->category->name }}</span>
                </div>
                @include('organizer.partials.status-badge', ['status' => $event->publication_status])
            </div>

            <h2 class="h5 fw-bold text-rj-primary mb-2">{{ $event->title }}</h2>
            <p class="small text-muted mb-3">
                Penyelenggara: <strong>{{ $event->organizer->organization_name }}</strong> ({{ $event->organizer->official_email }} | {{ $event->organizer->phone }})
            </p>

            @if($event->poster && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster))
                <div class="mb-4 text-center bg-light rounded-3 p-2">
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster" class="img-fluid rounded-3" style="max-height: 360px;">
                </div>
            @endif

            <div class="row g-2 small bg-light p-3 rounded-3 border mb-4">
                <div class="col-md-6"><strong>Jenjang:</strong> {{ $event->educationLevels->pluck('name')->join(', ') }}</div>
                <div class="col-md-6"><strong>Biaya:</strong> {{ $event->fee_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($event->registration_fee, 0, ',', '.') }}</div>
                <div class="col-md-6"><strong>Deadline:</strong> {{ $event->deadline->translatedFormat('d M Y, H:i') }} WIB</div>
                <div class="col-md-6"><strong>Hadiah:</strong> {{ $event->total_prize ?? '-' }}</div>
                <div class="col-12"><strong>Link Pendaftaran:</strong> <a href="{{ $event->registration_link }}" target="_blank">{{ $event->registration_link }}</a></div>
                <div class="col-12"><strong>Link Guidebook:</strong>
                    @if($event->guidebook_link)
                        <a href="{{ $event->guidebook_link }}" target="_blank">{{ $event->guidebook_link }}</a>
                    @else
                        -
                    @endif
                </div>
            </div>

            <h3 class="h6 fw-bold text-rj-primary">Deskripsi Kegiatan</h3>
            <p class="small text-secondary" style="white-space: pre-line;">{{ $event->description }}</p>

            <h3 class="h6 fw-bold text-rj-primary mt-3">Syarat & Ketentuan</h3>
            <p class="small text-secondary" style="white-space: pre-line;">{{ $event->requirements }}</p>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Keputusan Admin & Riwayat -->
    <div class="col-lg-5">
        <!-- Keputusan Tahap 1: Menunggu Verifikasi Awal -->
        @if($event->publication_status === 'pending_verification')
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4 border-top border-4 border-primary">
                <h2 class="h6 fw-bold text-rj-primary mb-3">1. Setujui Verifikasi Awal & Terbitkan Tagihan</h2>
                <form action="{{ route('admin.events.approve-initial', $event) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tarif Biaya Publikasi (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="publication_fee" value="50000" min="10000" step="5000" class="form-control" required>
                        <div class="form-text">Nominal ini akan menjadi tagihan pembayaran Midtrans bagi penyelenggara.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan untuk Penyelenggara (Opsional)</label>
                        <textarea name="admin_note" rows="2" class="form-control form-control-sm" placeholder="Pengajuan lolos verifikasi awal..."></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-rj-primary rounded-3">
                            <i class="bi bi-check-circle me-1"></i> Setujui Awal & Lanjut Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Keputusan Tahap 2: ACC Final Pasca-Pembayaran -->
        @if($event->publication_status === 'waiting_final_approval')
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4 border-top border-4 border-success">
                <h2 class="h6 fw-bold text-success mb-2">Persetujuan Akhir (ACC Final Tayang)</h2>
                <p class="small text-muted mb-3">
                    Pembayaran transaksi <strong>{{ $event->transaction->order_id ?? '-' }}</strong> telah berstatus <strong>SETTLEMENT</strong>. Setujui untuk menayangkan kegiatan di katalog publik.
                </p>
                <form action="{{ route('admin.events.approve-final', $event) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Publikasi</label>
                        <input type="text" name="admin_note" value="Konten dan pembayaran terverifikasi. Kegiatan resmi dipublikasikan." class="form-control form-control-sm">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-3 fw-semibold">
                            <i class="bi bi-broadcast me-1"></i> ACC Final & Tayangkan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Form Revisi atau Penolakan -->
        @if(in_array($event->publication_status, ['pending_verification', 'waiting_final_approval', 'waiting_payment']))
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h2 class="h6 fw-bold text-warning text-dark mb-3">Minta Revisi / Tolak Pengajuan</h2>
                <form action="{{ route('admin.events.request-revision', $event) }}" method="POST" class="mb-3 pb-3 border-bottom">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Catatan Revisi <span class="text-danger">*</span></label>
                        <textarea name="admin_note" rows="3" class="form-control form-control-sm" placeholder="Jelaskan bagian yang perlu diperbaiki penyelenggara..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-semibold">
                        <i class="bi bi-arrow-repeat me-1"></i> Kembalikan untuk Revisi
                    </button>
                </form>

                <form action="{{ route('admin.events.reject', $event) }}" method="POST" onsubmit="return confirm('Yakin menolak pengajuan kegiatan ini secara permanen?')">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-danger">Alasan Penolakan Permanen <span class="text-danger">*</span></label>
                        <textarea name="admin_note" rows="2" class="form-control form-control-sm" placeholder="Contoh: Kegiatan melanggar ketentuan platform..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                    </button>
                </form>
            </div>
        @endif

        <!-- Unpublish jika sedang Published -->
        @if($event->publication_status === 'published')
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4 border-top border-4 border-danger">
                <h2 class="h6 fw-bold text-danger mb-2">Moderasi Tayangan Publik</h2>
                <p class="small text-muted mb-3">Jika terdapat laporan valid (link rusak / informasi salah), turunkan sementara untuk direvisi penyelenggara.</p>
                <form action="{{ route('admin.events.unpublish', $event) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <textarea name="admin_note" rows="2" class="form-control form-control-sm" placeholder="Alasan penarikan tayang sementara..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-eye-slash me-1"></i> Tarik Tayang (Unpublish)
                    </button>
                </form>
            </div>
        @endif

        <!-- Riwayat Status -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h2 class="h6 fw-bold text-rj-primary mb-3">Riwayat Status & Moderasi</h2>
            @foreach($event->statusHistories as $history)
                <div class="timeline-item">
                    <span class="timeline-dot"></span>
                    <div class="small fw-bold">{{ strtoupper(str_replace('_', ' ', $history->new_status)) }}</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        {{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB
                        @if($history->admin) • oleh {{ $history->admin->name }} @endif
                    </div>
                    @if($history->note)
                        <p class="small text-secondary mb-0 mt-1">{{ $history->note }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection