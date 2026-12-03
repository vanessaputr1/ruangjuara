@props(['event'])

@php
    $typeBadgeClass = match($event->eventType->slug ?? '') {
        'lomba' => 'bg-rj-primary text-white',
        'beasiswa' => 'bg-rj-secondary text-white',
        'seminar' => 'bg-white text-rj-primary border border-primary',
        default => 'bg-rj-primary text-white',
    };

    $posterUrl = \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster)
        ? asset('storage/' . $event->poster)
        : 'https://placehold.co/800x600/101D6B/FFFFFF?text=' . urlencode($event->eventType->name ?? 'RuangJuara');
@endphp

<div class="card event-card h-100 shadow-sm">
    <div class="event-card-img-wrapper">
        <a href="{{ route('events.show', $event->slug) }}">
            <img src="{{ $posterUrl }}" alt="{{ $event->title }}" loading="lazy">
        </a>

        <!-- Badge Jenis Kegiatan -->
        <span class="badge {{ $typeBadgeClass }} position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm">
            {{ $event->eventType->name }}
        </span>

        <!-- Badge Biaya -->
        <span class="badge {{ $event->fee_type === 'gratis' ? 'bg-white text-rj-primary' : 'bg-rj-primary text-white' }} position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow-sm">
            {{ $event->fee_type === 'gratis' ? 'GRATIS' : 'BERBAYAR' }}
        </span>

        @if($event->is_closed)
            <div class="position-absolute bottom-0 start-0 w-100 bg-danger text-white text-center py-1 small fw-bold">
                PENDAFTARAN DITUTUP
            </div>
        @endif
    </div>

    <div class="card-body d-flex flex-column p-4 bg-white">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <span class="badge bg-rj-primary-light text-rj-primary fw-semibold">
                {{ $event->category->name }}
            </span>
            <small class="text-muted">
                <i class="bi bi-clock me-1 text-rj-secondary"></i>
                {{ $event->is_closed ? 'Berakhir' : $event->deadline->translatedFormat('d M Y') }}
            </small>
        </div>

        <h3 class="h6 fw-bold mb-2 lh-base">
            <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none text-dark stretched-link">
                {{ Str::limit($event->title, 65) }}
            </a>
        </h3>

        <p class="text-muted small mb-3">
            <i class="bi bi-building me-1 text-rj-secondary"></i> {{ Str::limit($event->organizer->organization_name, 40) }}
        </p>

        <!-- Jenjang Peserta -->
        <div class="mt-auto pt-2 border-top d-flex flex-wrap gap-1">
            @foreach($event->educationLevels->take(3) as $level)
                <span class="badge bg-rj-primary-light text-rj-primary border-0 fw-medium">{{ $level->name }}</span>
            @endforeach
            @if($event->educationLevels->count() > 3)
                <span class="badge bg-rj-primary-light text-rj-primary border-0 fw-medium">+{{ $event->educationLevels->count() - 3 }}</span>
            @endif
        </div>
    </div>
</div>