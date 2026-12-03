@extends('layouts.app')

@section('title', $event->title . ' — RuangJuara')

@section('content')
@php
    $posterUrl = \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster)
        ? asset('storage/' . $event->poster)
        : 'https://placehold.co/900x650/101D6B/FFFFFF?text=' . urlencode($event->title);

    $shareUrl = urlencode(route('events.show', $event->slug));
    $shareText = urlencode("Yuk ikuti {$event->title} dari {$event->organizer->organization_name}! Info lengkap di RuangJuara:");
@endphp

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-rj-secondary text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('events.index') }}" class="text-rj-secondary text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($event->title, 45) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Kolom Kiri: Poster & Informasi Utama -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="bg-rj-primary text-center" style="max-height: 460px; overflow: hidden;">
                    <img src="{{ $posterUrl }}" alt="{{ $event->title }}" class="img-fluid w-100 object-fit-contain" style="max-height: 460px;">
                </div>

                <div class="card-body p-4 p-lg-5 bg-white">
                    <!-- Badges -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-rj-primary text-white px-3 py-2 rounded-pill">{{ $event->eventType->name }}</span>
                        <span class="badge bg-rj-primary-light text-rj-primary px-3 py-2 rounded-pill">{{ $event->category->name }}</span>
                        <span class="badge {{ $event->fee_type === 'gratis' ? 'bg-rj-secondary text-white' : 'bg-light text-rj-primary border' }} px-3 py-2 rounded-pill">
                            {{ $event->fee_type === 'gratis' ? 'Gratis' : 'Berbayar (Rp ' . number_format($event->registration_fee, 0, ',', '.') . ')' }}
                        </span>
                    </div>

                    <h1 class="h3 fw-bold text-rj-primary mb-3">{{ $event->title }}</h1>

                    <!-- Info Penyelenggara -->
                    <div class="d-flex align-items-center gap-3 p-3 bg-rj-primary-light rounded-3 mb-4">
                        <div class="rounded-circle bg-rj-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 48px; height: 48px;">
                            {{ strtoupper(substr($event->organizer->organization_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="small text-muted">Diselenggarakan oleh</div>
                            <div class="fw-bold text-rj-primary">{{ $event->organizer->organization_name }}</div>
                        </div>
                    </div>

                    <!-- Informasi Lengkap -->
                    <h2 class="h5 fw-bold text-rj-primary mt-4 mb-3">Deskripsi Kegiatan</h2>
                    <div class="text-secondary lh-lg mb-4" style="white-space: pre-line;">{{ $event->description }}</div>

                    <h2 class="h5 fw-bold text-rj-primary mt-4 mb-3">Syarat dan Ketentuan</h2>
                    <div class="text-secondary lh-lg mb-4" style="white-space: pre-line;">{{ $event->requirements }}</div>

                    <!-- Timeline Kegiatan -->
                    @if($event->timelines->isNotEmpty())
                        <h2 class="h5 fw-bold text-rj-primary mt-4 mb-3">Timeline & Jadwal Kegiatan</h2>
                        <div class="mt-3 mb-4">
                            @foreach($event->timelines as $timeline)
                                <div class="timeline-item">
                                    <span class="timeline-dot"></span>
                                    <div class="fw-bold text-dark">{{ $timeline->title }}</div>
                                    <div class="small text-rj-secondary fw-semibold mb-1">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $timeline->start_date->translatedFormat('d M Y, H:i') }} WIB
                                        @if($timeline->end_date)
                                            — {{ $timeline->end_date->translatedFormat('d M Y, H:i') }} WIB
                                        @endif
                                    </div>
                                    @if($timeline->description)
                                        <p class="small text-muted mb-0">{{ $timeline->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Tags -->
                    @if($event->tags->isNotEmpty())
                        <div class="pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                            <span class="small fw-semibold text-muted me-1"><i class="bi bi-tags me-1 text-rj-secondary"></i>Label:</span>
                            @foreach($event->tags as $tag)
                                <span class="badge bg-rj-primary-light text-rj-primary fw-normal">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Countdown, Ringkasan & Tombol Aksi -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top bg-white" style="top: 90px;">
                <!-- Countdown Box -->
                <div class="p-3 rounded-4 text-center mb-4 {{ $event->is_closed ? 'bg-danger text-white' : 'bg-rj-primary text-white' }}">
                    @if($event->is_closed)
                        <div class="fw-bold fs-5"><i class="bi bi-x-circle-fill me-1"></i> Pendaftaran Ditutup</div>
                        <div class="small opacity-75">Batas akhir: {{ $event->deadline->translatedFormat('d M Y, H:i') }} WIB</div>
                    @else
                        <div class="small fw-bold text-uppercase mb-2 text-white text-opacity-75">Batas Akhir Pendaftaran</div>
                        <div id="countdown-timer" data-deadline="{{ $event->deadline->toIso8601String() }}" class="row g-2 justify-content-center fw-bold">
                            <div class="col-3">
                                <div class="bg-white text-rj-primary rounded-3 py-2 shadow-sm">
                                    <div class="fs-5" id="cd-days">00</div>
                                    <div style="font-size: 0.7rem;" class="text-muted">Hari</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="bg-white text-rj-primary rounded-3 py-2 shadow-sm">
                                    <div class="fs-5" id="cd-hours">00</div>
                                    <div style="font-size: 0.7rem;" class="text-muted">Jam</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="bg-white text-rj-primary rounded-3 py-2 shadow-sm">
                                    <div class="fs-5" id="cd-minutes">00</div>
                                    <div style="font-size: 0.7rem;" class="text-muted">Menit</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="bg-white text-rj-primary rounded-3 py-2 shadow-sm">
                                    <div class="fs-5" id="cd-seconds">00</div>
                                    <div style="font-size: 0.7rem;" class="text-muted">Detik</div>
                                </div>
                            </div>
                        </div>
                        <div class="small text-white text-opacity-75 mt-2">{{ $event->deadline->translatedFormat('d F Y, H:i') }} WIB</div>
                    @endif
                </div>

                <!-- Ringkasan Detail -->
                <ul class="list-unstyled d-flex flex-column gap-3 mb-4 small">
                    <li class="d-flex justify-content-between gap-2 border-bottom pb-2">
                        <span class="text-muted"><i class="bi bi-mortarboard me-2 text-rj-secondary"></i>Jenjang</span>
                        <span class="fw-semibold text-end">{{ $event->educationLevels->pluck('name')->join(', ') }}</span>
                    </li>
                    <li class="d-flex justify-content-between gap-2 border-bottom pb-2">
                        <span class="text-muted"><i class="bi bi-trophy me-2 text-rj-secondary"></i>Hadiah / Manfaat</span>
                        <span class="fw-semibold text-end">{{ $event->total_prize ?? 'Lihat Guidebook' }}</span>
                    </li>
                    <li class="d-flex justify-content-between gap-2 border-bottom pb-2">
                        <span class="text-muted"><i class="bi bi-wallet2 me-2 text-rj-secondary"></i>Biaya</span>
                        <span class="fw-semibold text-end">
                            {{ $event->fee_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($event->registration_fee, 0, ',', '.') }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between gap-2">
                        <span class="text-muted"><i class="bi bi-telephone me-2 text-rj-secondary"></i>Kontak Panitia</span>
                        <span class="fw-semibold text-end">{{ $event->contact }}</span>
                    </li>
                </ul>

                <!-- Tombol Aksi Utama -->
                <div class="d-grid gap-2 mb-3">
                    @if($event->is_closed)
                        <button type="button" class="btn btn-secondary rounded-3 py-2 fw-bold" disabled>
                            Pendaftaran Ditutup
                        </button>
                    @else
                        <a href="{{ route('events.register.redirect', $event->slug) }}" @auth('visitor') target="_blank" rel="noopener" @endauth class="btn btn-rj-primary rounded-3 py-2 fw-bold">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Daftar Sekarang
                        </a>
                    @endif

                    @if($event->guidebook_link)
                        <a href="{{ route('events.guidebook.redirect', $event->slug) }}" @auth('visitor') target="_blank" rel="noopener" @endauth class="btn btn-outline-rj-primary rounded-3 py-2">
                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh Guidebook
                        </a>
                    @endif
                </div>

                <!-- Tombol Utilitas: Simpan (Bookmark), Share, Report -->
                <div class="d-flex gap-2">
                    <form action="{{ route('visitor.bookmarks.toggle', $event->id) }}" method="POST" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn {{ ($isBookmarked ?? false) ? 'btn-rj-secondary text-white' : 'btn-light border text-rj-primary' }} w-100 btn-sm py-2 fw-semibold">
                            <i class="bi {{ ($isBookmarked ?? false) ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1"></i>
                            {{ ($isBookmarked ?? false) ? 'Tersimpan' : 'Simpan' }}
                        </button>
                    </form>

                    <button type="button" class="btn btn-light border text-rj-primary flex-fill btn-sm py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#shareModal">
                        <i class="bi bi-share me-1"></i> Bagikan
                    </button>

                    <a href="{{ route('visitor.reports.create', $event->slug) }}" class="btn btn-light border text-danger btn-sm py-2 px-3" title="Laporkan Kegiatan">
                        <i class="bi bi-flag"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Kegiatan Serupa -->
    @if($relatedEvents->isNotEmpty())
        <section class="mt-5 pt-4 border-top">
            <h2 class="h4 fw-bold text-rj-primary mb-4">Kegiatan Serupa Lainnya</h2>
            <div class="row g-4">
                @foreach($relatedEvents as $related)
                    <div class="col-md-4">
                        <x-event-card :event="$related" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<!-- Modal Share Kegiatan (Tanpa Login) -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow bg-white">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-rj-primary" id="shareModalLabel">Bagikan Informasi Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-grid gap-2 mb-4">
                    <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="btn btn-success rounded-3">
                        <i class="bi bi-whatsapp me-2"></i> Bagikan ke WhatsApp
                    </a>
                    <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" class="btn btn-rj-secondary rounded-3">
                        <i class="bi bi-telegram me-2"></i> Bagikan ke Telegram
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" class="btn btn-dark rounded-3">
                        <i class="bi bi-twitter-x me-2"></i> Bagikan ke X / Twitter
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="btn btn-rj-primary rounded-3">
                        <i class="bi bi-facebook me-2"></i> Bagikan ke Facebook
                    </a>
                </div>

                <label class="form-label small fw-semibold text-muted">Atau Salin Tautan Halaman</label>
                <div class="input-group">
                    <input type="text" id="shareLinkInput" class="form-control bg-light" value="{{ route('events.show', $event->slug) }}" readonly>
                    <button class="btn btn-rj-primary" type="button" id="copyShareLinkBtn">
                        <i class="bi bi-clipboard me-1"></i> Salin
                    </button>
                </div>
                <div id="copyFeedback" class="small text-success mt-2 d-none">
                    <i class="bi bi-check-circle-fill me-1"></i> Tautan berhasil disalin ke clipboard!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Real-time Countdown Timer
    const countdownEl = document.getElementById('countdown-timer');
    if (countdownEl) {
        const deadline = new Date(countdownEl.dataset.deadline).getTime();

        const updateCountdown = () => {
            const now = new Date().getTime();
            const distance = deadline - now;

            if (distance <= 0) {
                countdownEl.parentElement.classList.remove('bg-rj-primary');
                countdownEl.parentElement.classList.add('bg-danger');
                countdownEl.parentElement.innerHTML = `
                    <div class="fw-bold fs-5 text-white"><i class="bi bi-x-circle-fill me-1"></i> Pendaftaran Ditutup</div>
                    <div class="small text-white text-opacity-75">Waktu pendaftaran telah berakhir.</div>
                `;
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
        };

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    // 2. Fitur Salin Tautan (Copy Link)
    const copyBtn = document.getElementById('copyShareLinkBtn');
    const linkInput = document.getElementById('shareLinkInput');
    const feedback = document.getElementById('copyFeedback');

    if (copyBtn && linkInput) {
        copyBtn.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(linkInput.value);
                feedback.classList.remove('d-none');
                setTimeout(() => feedback.classList.add('d-none'), 3000);
            } catch (err) {
                linkInput.select();
                document.execCommand('copy');
                feedback.classList.remove('d-none');
            }
        });
    }
});
</script>
@endpush