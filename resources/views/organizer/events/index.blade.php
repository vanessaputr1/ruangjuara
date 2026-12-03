@extends('layouts.dashboard')

@section('title', 'Manajemen Kegiatan — RuangJuara')
@section('page_title', 'Manajemen Kegiatan Saya')
@section('page_subtitle', 'Kelola seluruh pengajuan lomba, beasiswa, dan seminar instansi Anda')

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('topbar_actions')
    <a href="{{ route('organizer.events.create') }}" class="btn btn-rj-primary btn-sm rounded-pill px-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
    </a>
@endsection

@section('content')
    <!-- Filter Status -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('organizer.events.index') }}" class="btn btn-sm rounded-pill {{ !request('status') ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Semua</a>
            <a href="{{ route('organizer.events.index', ['status' => 'draft']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'draft' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Draft</a>
            <a href="{{ route('organizer.events.index', ['status' => 'pending_verification']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'pending_verification' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Menunggu Verifikasi</a>
            <a href="{{ route('organizer.events.index', ['status' => 'revision']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'revision' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Perlu Revisi</a>
            <a href="{{ route('organizer.events.index', ['status' => 'waiting_payment']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'waiting_payment' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Menunggu Pembayaran</a>
            <a href="{{ route('organizer.events.index', ['status' => 'published']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'published' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Tayang</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        @if($events->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar2-x display-4 text-rj-secondary d-block mb-3"></i>
                <h5 class="fw-bold text-rj-primary">Belum Ada Data Kegiatan</h5>
                <p class="text-muted small mb-3">Mulai ajukan informasi lomba, beasiswa, atau seminar Anda sekarang.</p>
                <a href="{{ route('organizer.events.create') }}" class="btn btn-rj-primary rounded-pill px-4">Ajukan Kegiatan Baru</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Kegiatan</th>
                            <th>Jenis & Kategori</th>
                            <th>Deadline</th>
                            <th>Status Pengajuan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $event->title }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">Jenjang: {{ $event->educationLevels->pluck('name')->join(', ') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-rj-primary-light text-rj-primary">{{ $event->eventType->name }}</span>
                                    <div class="text-muted mt-1">{{ $event->category->name }}</div>
                                </td>
                                <td>{{ $event->deadline->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    @include('organizer.partials.status-badge', ['status' => $event->publication_status])
                                    @if($event->admin_note && in_array($event->publication_status, ['revision', 'rejected']))
                                        <div class="text-danger mt-1" style="font-size: 0.78rem;">
                                            <i class="bi bi-info-circle me-1"></i>{{ Str::limit($event->admin_note, 50) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('organizer.events.show', $event) }}" class="btn btn-sm btn-outline-rj-primary" title="Detail & Riwayat">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if(in_array($event->publication_status, ['draft', 'revision']))
                                            <a href="{{ route('organizer.events.edit', $event) }}" class="btn btn-sm btn-outline-warning text-dark" title="Edit Kegiatan">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif

                                        @if($event->publication_status === 'waiting_payment')
                                            <a href="{{ route('organizer.transactions.pay', $event) }}" class="btn btn-sm btn-rj-secondary">
                                                Bayar
                                            </a>
                                        @endif

                                        @if($event->publication_status === 'draft')
                                            <form action="{{ route('organizer.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus draf kegiatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Draft">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection