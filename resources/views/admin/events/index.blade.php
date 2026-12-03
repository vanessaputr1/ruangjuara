@extends('layouts.dashboard')

@section('title', 'Verifikasi & Moderasi Kegiatan — RuangJuara')
@section('page_title', 'Verifikasi & Moderasi Kegiatan')
@section('page_subtitle', 'Tinjau kelayakan informasi, terbitkan tagihan publikasi, dan lakukan ACC Final penayangan')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <form action="{{ route('admin.events.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul kegiatan atau nama penyelenggara...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status Publikasi</option>
                    <option value="pending_verification" {{ request('status') === 'pending_verification' ? 'selected' : '' }}>Menunggu Verifikasi Awal</option>
                    <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="waiting_payment" {{ request('status') === 'waiting_payment' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="waiting_final_approval" {{ request('status') === 'waiting_final_approval' ? 'selected' : '' }}>Lunas / Menunggu ACC Final</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Tayang (Published)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-rj-primary btn-sm flex-fill">Filter</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-light border btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead class="table-light">
                    <tr>
                        <th>Judul Kegiatan</th>
                        <th>Penyelenggara</th>
                        <th>Kategori</th>
                        <th>Status Publikasi</th>
                        <th>Pembayaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $event->title }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">Deadline: {{ $event->deadline->translatedFormat('d M Y, H:i') }}</div>
                            </td>
                            <td>{{ $event->organizer->organization_name }}</td>
                            <td>
                                <span class="badge bg-rj-primary-light text-rj-primary">{{ $event->eventType->name }}</span>
                                <div class="text-muted mt-1">{{ $event->category->name }}</div>
                            </td>
                            <td>@include('organizer.partials.status-badge', ['status' => $event->publication_status])</td>
                            <td>
                                @if($event->transaction)
                                    <span class="badge {{ $event->transaction->payment_status === 'settlement' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($event->transaction->payment_status) }}
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">Rp {{ number_format($event->transaction->amount, 0, ',', '.') }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.events.show', $event) }}" class="btn btn-rj-primary btn-sm rounded-pill px-3">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ditemukan data kegiatan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection