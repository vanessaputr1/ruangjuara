@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan Kegiatan — RuangJuara')
@section('page_title', 'Detail & Monitoring Status Pengajuan')
@section('page_subtitle', $event->title)

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('topbar_actions')
    <a href="{{ route('organizer.events.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                <div>
                    <span class="badge bg-rj-primary-light text-rj-primary me-1">{{ $event->eventType->name }}</span>
                    <span class="badge bg-light text-dark border">{{ $event->category->name }}</span>
                </div>
                @include('organizer.partials.status-badge', ['status' => $event->publication_status])
            </div>

            @if($event->admin_note)
                <div class="alert {{ $event->publication_status === 'rejected' ? 'alert-danger' : 'alert-warning' }} rounded-3 small">
                    <div class="fw-bold"><i class="bi bi-chat-square-text-fill me-1"></i> Catatan Admin:</div>
                    <div class="mt-1">{{ $event->admin_note }}</div>
                </div>
            @endif

            @if($event->publication_status === 'waiting_payment')
                <div class="alert alert-primary rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="small">
                        <div class="fw-bold">Pengajuan Disetujui Tahap Awal!</div>
                        <div>Silakan selesaikan pembayaran biaya publikasi agar pengajuan masuk ke antrean ACC Final Admin.</div>
                    </div>
                    <a href="{{ route('organizer.transactions.pay', $event) }}" class="btn btn-rj-primary btn-sm rounded-pill px-4">
                        Bayar Publikasi Sekarang
                    </a>
                </div>
            @endif

            <h2 class="h5 fw-bold text-rj-primary mb-3">{{ $event->title }}</h2>

            @if($event->poster && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster))
                <div class="mb-4 text-center bg-light rounded-3 p-2">
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster" class="img-fluid rounded-3" style="max-height: 360px;">
                </div>
            @endif

            <h3 class="h6 fw-bold text-rj-primary">Deskripsi Kegiatan</h3>
            <p class="small text-secondary" style="white-space: pre-line;">{{ $event->description }}</p>

            <h3 class="h6 fw-bold text-rj-primary mt-4">Syarat & Ketentuan</h3>
            <p class="small text-secondary" style="white-space: pre-line;">{{ $event->requirements }}</p>

            <div class="row g-3 small mt-3 pt-3 border-top">
                <div class="col-md-6"><strong>Deadline:</strong> {{ $event->deadline->translatedFormat('d F Y, H:i') }} WIB</div>
                <div class="col-md-6"><strong>Biaya:</strong> {{ $event->fee_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($event->registration_fee, 0, ',', '.') }}</div>
                <div class="col-md-6"><strong>Link Daftar:</strong> <a href="{{ $event->registration_link }}" target="_blank">{{ Str::limit($event->registration_link, 40) }}</a></div>
                <div class="col-md-6"><strong>Link Guidebook:</strong> {{ $event->guidebook_link ?? '-' }}</div>
            </div>

            @if(in_array($event->publication_status, ['draft', 'revision']))
                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="btn btn-rj-primary btn-sm rounded-pill px-4">
                        <i class="bi bi-pencil me-1"></i> Edit & Ajukan Ulang
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Perubahan Status -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h2 class="h6 fw-bold text-rj-primary mb-3">Riwayat Status Pengajuan</h2>
            <div class="mt-2">
                @forelse($event->statusHistories as $history)
                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div class="small fw-bold text-dark">{{ strtoupper(str_replace('_', ' ', $history->new_status)) }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                        @if($history->note)
                            <p class="small text-secondary mb-0 mt-1">{{ $history->note }}</p>
                        @endif
                    </div>
                @empty
                    <p class="small text-muted mb-0">Belum ada riwayat perubahan status.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection