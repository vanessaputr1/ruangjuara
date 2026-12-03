@extends('layouts.dashboard')

@section('title', 'Ajukan Kegiatan Baru — RuangJuara')
@section('page_title', 'Ajukan Data Kegiatan Baru')
@section('page_subtitle', 'Lengkapi formulir informasi lomba, beasiswa, atau seminar untuk diverifikasi Admin')

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
    <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h2 class="h6 fw-bold text-rj-primary mb-3 pb-2 border-bottom">1. Informasi Dasar Kegiatan</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Contoh: Olimpiade Sains & Teknologi Nasional 2026" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jenis Kegiatan <span class="text-danger">*</span></label>
                <select name="event_type_id" class="form-select" required>
                    <option value="">-- Pilih Jenis Kegiatan --</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type->id }}" {{ old('event_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kategori Topik <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori Topik --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Jenjang Peserta (Dapat memilih lebih dari satu) <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 border">
                    @foreach($educationLevels as $level)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="education_levels[]" value="{{ $level->id }}" id="level_{{ $level->id }}"
                                {{ in_array($level->id, old('education_levels', [])) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="level_{{ $level->id }}">{{ $level->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Tag / Label Pencarian (Opsional)</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}"
                                {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="tag_{{ $tag->id }}">#{{ $tag->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <h2 class="h6 fw-bold text-rj-primary mb-3 pb-2 border-bottom">2. Biaya, Hadiah & Batas Waktu</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori Biaya <span class="text-danger">*</span></label>
                <select name="fee_type" id="fee_type" class="form-select" required>
                    <option value="gratis" {{ old('fee_type') === 'gratis' ? 'selected' : '' }}>Gratis</option>
                    <option value="berbayar" {{ old('fee_type') === 'berbayar' ? 'selected' : '' }}>Berbayar</option>
                </select>
            </div>

            <div class="col-md-4" id="fee_amount_wrapper">
                <label class="form-label small fw-semibold">Nominal Biaya Pendaftaran (Rp)</label>
                <input type="number" name="registration_fee" value="{{ old('registration_fee', 0) }}" class="form-control" min="0" step="1000">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Deadline Pendaftaran <span class="text-danger">*</span></label>
                <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Total Hadiah / Manfaat Kegiatan</label>
                <input type="text" name="total_prize" value="{{ old('total_prize') }}" class="form-control" placeholder="Contoh: Total Hadiah Rp10.000.000 + E-Sertifikat Nasional">
            </div>
        </div>

        <h2 class="h6 fw-bold text-rj-primary mb-3 pb-2 border-bottom">3. Deskripsi, Syarat & Tautan Resmi</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                <textarea name="description" rows="5" class="form-control" placeholder="Jelaskan gambaran umum kegiatan, tujuan, dan mekanisme pelaksanaan..." required>{{ old('description') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Syarat dan Ketentuan Peserta <span class="text-danger">*</span></label>
                <textarea name="requirements" rows="4" class="form-control" placeholder="Tuliskan persyaratan peserta secara jelas..." required>{{ old('requirements') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Link Pendaftaran Resmi <span class="text-danger">*</span></label>
                <input type="url" name="registration_link" value="{{ old('registration_link') }}" class="form-control" placeholder="https://forms.gle/..." required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Link Guidebook / Buku Panduan (Opsional)</label>
                <input type="url" name="guidebook_link" value="{{ old('guidebook_link') }}" class="form-control" placeholder="https://drive.google.com/...">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Narahubung Panitia <span class="text-danger">*</span></label>
                <input type="text" name="contact" value="{{ old('contact') }}" class="form-control" placeholder="0812-xxxx-xxxx (Nama Narahubung)" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Unggah Poster Kegiatan (JPG/PNG/WEBP, Maks 2MB) <span class="text-danger">*</span></label>
                <input type="file" name="poster" class="form-control" accept="image/png,image/jpeg,image/webp" required>
            </div>
        </div>

        <!-- Timeline Dinamis -->
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h2 class="h6 fw-bold text-rj-primary mb-0">4. Timeline & Jadwal Kegiatan (Opsional)</h2>
            <button type="button" id="addTimelineBtn" class="btn btn-outline-rj-primary btn-sm rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tahapan Jadwal
            </button>
        </div>
        <div id="timelineContainer" class="d-flex flex-column gap-3 mb-4">
            <div class="p-3 border rounded-3 bg-light timeline-row">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="timelines[0][title]" class="form-control form-control-sm" placeholder="Nama Tahapan (Misal: Pendaftaran)">
                    </div>
                    <div class="col-md-3">
                        <input type="datetime-local" name="timelines[0][start_date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="datetime-local" name="timelines[0][end_date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-timeline-btn">Hapus</button>
                    </div>
                    <div class="col-12">
                        <input type="text" name="timelines[0][description]" class="form-control form-control-sm" placeholder="Keterangan singkat tahapan (opsional)">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('organizer.events.index') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" name="action_type" value="draft" class="btn btn-outline-rj-primary px-4">
                <i class="bi bi-file-earmark me-1"></i> Simpan Sebagai Draft
            </button>
            <button type="submit" name="action_type" value="submit" class="btn btn-rj-primary px-4">
                <i class="bi bi-send-check me-1"></i> Ajukan Verifikasi Admin
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const feeTypeSelect = document.getElementById('fee_type');
    const feeWrapper = document.getElementById('fee_amount_wrapper');

    const toggleFeeInput = () => {
        feeWrapper.style.display = feeTypeSelect.value === 'berbayar' ? 'block' : 'none';
    };
    toggleFeeInput();
    feeTypeSelect.addEventListener('change', toggleFeeInput);

    let timelineIndex = 1;
    const container = document.getElementById('timelineContainer');
    document.getElementById('addTimelineBtn').addEventListener('click', function () {
        const html = `
            <div class="p-3 border rounded-3 bg-light timeline-row">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="timelines[${timelineIndex}][title]" class="form-control form-control-sm" placeholder="Nama Tahapan">
                    </div>
                    <div class="col-md-3">
                        <input type="datetime-local" name="timelines[${timelineIndex}][start_date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="datetime-local" name="timelines[${timelineIndex}][end_date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-timeline-btn">Hapus</button>
                    </div>
                    <div class="col-12">
                        <input type="text" name="timelines[${timelineIndex}][description]" class="form-control form-control-sm" placeholder="Keterangan singkat tahapan (opsional)">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        timelineIndex++;
    });

    container.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-timeline-btn')) {
            e.target.closest('.timeline-row').remove();
        }
    });
});
</script>
@endpush