@extends('layouts.app')

@section('title', 'Profil Peserta — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Form Edit Profil -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h1 class="h5 fw-bold text-rj-primary mb-1">Profil Akun Peserta</h1>
                <p class="text-muted small mb-4">Perbarui nama lengkap atau kata sandi akun Anda.</p>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('visitor.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Terdaftar</label>
                        <input type="email" class="form-control bg-light" value="{{ $visitor->email }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $visitor->full_name) }}" class="form-control" required>
                    </div>

                    <hr class="my-4">
                    <div class="small fw-bold text-rj-primary mb-2">Ubah Password (Opsional)</div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-rj-primary rounded-3 py-2">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Riwayat Laporan Pengunjung -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h2 class="h5 fw-bold text-rj-primary mb-1">Riwayat Laporan Kegiatan Saya</h2>
                <p class="text-muted small mb-4">Pantau status tindak lanjut laporan kendala yang pernah Anda kirimkan.</p>

                @if($reports->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-clipboard-check fs-2 d-block mb-2 text-rj-secondary"></i>
                        Belum ada riwayat laporan kegiatan yang dikirimkan.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kegiatan</th>
                                    <th>Jenis Masalah</th>
                                    <th>Status</th>
                                    <th>Catatan Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    @php
                                        $badge = match($report->status) {
                                            'resolved' => 'bg-success',
                                            'in_progress' => 'bg-info text-dark',
                                            'rejected' => 'bg-secondary',
                                            default => 'bg-warning text-dark',
                                        };
                                        $statusLabel = match($report->status) {
                                            'resolved' => 'Selesai',
                                            'in_progress' => 'Diproses',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $report->event->title ?? 'Kegiatan Dihapus' }}</td>
                                        <td>{{ $report->report_type }}</td>
                                        <td><span class="badge {{ $badge }}">{{ $statusLabel }}</span></td>
                                        <td class="text-muted">{{ $report->admin_note ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection