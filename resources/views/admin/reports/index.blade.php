@extends('layouts.dashboard')

@section('title', 'Tindak Lanjut Laporan — RuangJuara')
@section('page_title', 'Laporan Kendala & Pelanggaran Kegiatan')
@section('page_subtitle', 'Verifikasi laporan link pendaftaran rusak, kuota penuh, atau informasi tidak valid dari pengunjung')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm rounded-pill {{ !request('status') ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Semua</a>
        <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'pending' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Menunggu</a>
        <a href="{{ route('admin.reports.index', ['status' => 'in_progress']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'in_progress' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Diproses</a>
        <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'resolved' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Selesai</a>
        <a href="{{ route('admin.reports.index', ['status' => 'rejected']) }}" class="btn btn-sm rounded-pill {{ request('status') === 'rejected' ? 'btn-rj-primary' : 'btn-outline-rj-primary' }}">Ditolak</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Kegiatan & Pelapor</th>
                    <th>Jenis & Detail Masalah</th>
                    <th>Status & Tindak Lanjut Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td style="width: 28%;">
                            <div class="fw-bold text-rj-primary">{{ $report->event->title ?? 'Kegiatan Dihapus' }}</div>
                            <div class="text-muted mt-1">Pelapor: {{ $report->visitor->full_name ?? '-' }} ({{ $report->visitor->email ?? '-' }})</div>
                            <div class="text-muted">{{ $report->created_at->translatedFormat('d M Y, H:i') }}</div>
                            @if($report->event)
                                <a href="{{ route('admin.events.show', $report->event) }}" class="btn btn-outline-rj-primary btn-sm mt-2 py-0 px-2">Moderasi Kegiatan</a>
                            @endif
                        </td>
                        <td style="width: 34%;">
                            <span class="badge bg-danger bg-opacity-10 text-danger mb-1">{{ $report->report_type }}</span>
                            <p class="mb-0 text-secondary">{{ $report->description }}</p>
                        </td>
                        <td style="width: 38%;">
                            <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="d-flex flex-column gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm">
                                    <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                    <option value="in_progress" {{ $report->status === 'in_progress' ? 'selected' : '' }}>Sedang Diproses</option>
                                    <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Selesai Ditindaklanjuti</option>
                                    <option value="rejected" {{ $report->status === 'rejected' ? 'selected' : '' }}>Laporan Tidak Valid / Ditolak</option>
                                </select>
                                <input type="text" name="admin_note" value="{{ $report->admin_note }}" class="form-control form-control-sm" placeholder="Catatan tindak lanjut untuk pelapor...">
                                <button type="submit" class="btn btn-rj-primary btn-sm align-self-start px-3">Simpan Status</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada laporan dari pengunjung.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection