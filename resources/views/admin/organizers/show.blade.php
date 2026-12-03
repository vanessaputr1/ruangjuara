@extends('layouts.dashboard')

@section('title', 'Detail Penyelenggara — RuangJuara')
@section('page_title', $organizer->organization_name)
@section('page_subtitle', 'Profil lengkap instansi dan riwayat pengajuan kegiatan')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="row g-3 small">
        <div class="col-md-4"><strong>Email Resmi:</strong> {{ $organizer->official_email }}</div>
        <div class="col-md-4"><strong>Nomor Kontak:</strong> {{ $organizer->phone }}</div>
        <div class="col-md-4"><strong>Terdaftar Sejak:</strong> {{ $organizer->created_at->translatedFormat('d M Y') }}</div>
        <div class="col-12"><strong>Deskripsi Organisasi:</strong> {{ $organizer->description ?? '-' }}</div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <h2 class="h6 fw-bold text-rj-primary mb-3">Riwayat Kegiatan Penyelenggara</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Judul Kegiatan</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($organizer->events as $event)
                    <tr>
                        <td class="fw-semibold">{{ $event->title }}</td>
                        <td>{{ $event->eventType->name }}</td>
                        <td>@include('organizer.partials.status-badge', ['status' => $event->publication_status])</td>
                        <td class="text-end">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-outline-rj-primary btn-sm rounded-pill px-3">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection