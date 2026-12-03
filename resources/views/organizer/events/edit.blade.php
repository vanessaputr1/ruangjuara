@extends('layouts.dashboard')

@section('title', 'Edit Kegiatan — RuangJuara')
@section('page_title', 'Edit Data Kegiatan')
@section('page_subtitle', 'Perbarui rincian kegiatan sebelum diajukan ulang ke Admin')

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('content')
@if($event->admin_note)
    <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-4">
        <div class="fw-bold"><i class="bi bi-chat-left-text-fill me-1"></i> Catatan Evaluasi dari Admin:</div>
        <p class="mb-0 small mt-1">{{ $event->admin_note }}</p>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
    <form action="{{ route('organizer.events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h2 class="h6 fw-bold text-rj-primary mb-3 pb-2 border-bottom">1. Informasi Dasar Kegiatan</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Jenis Kegiatan <span class="text-danger">*</span></label>
                <select name="event_type_id" class="form-select" required>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type->id }}" {{ old('event_type_id', $event->event_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kategori Topik <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            @php
                $selectedLevels = old('education_levels', $event->educationLevels->pluck('id')->toArray());
                $selectedTags = old('tags', $event->tags->pluck('id')->toArray());
            @endphp

            <div class="col-12">
                <label class="form-label small fw-semibold">Jenjang Peserta <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 border">
                    @foreach($educationLevels as $level)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="education_levels[]" value="{{ $level->id }}" id="level_{{ $level->id }}"
                                {{ in_array($level->id, $selectedLevels) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="level_{{ $level->id }}">{{ $level->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Tag / Label Pencarian</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}"
                                {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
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
                    <option value="gratis" {{ old('fee_type', $event->fee_type) === 'gratis' ? 'selected' : '' }}>Gratis</option>
                    <option value="berbayar" {{ old('fee_type', $event->fee_type) === 'berbayar' ? 'selected' : '' }}>Berbayar</option>
                </select>
            </div>

            <div class="col-md-4" id="fee_amount_wrapper">
                <label class="form-label small fw-semibold">Nominal Biaya Pendaftaran (Rp)</label>
                <input type="number" name="registration_fee" value="{{ old('registration_fee', $event->registration_fee) }}" class="form-control" min="0" step="1000">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Deadline Pendaftaran <span class="text-danger">*</span></label>
                <input type="datetime-local" name="deadline" value="{{ old('deadline', $event->deadline->format('Y-m-d\TH:i')) }}" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Total Hadiah / Manfaat Kegiatan</label>
                <input type="text" name="total_prize" value="{{ old('total_prize', $event->total_prize) }}" class="form-control">
            </div>
        </div>

        <h2 class="h6 fw-bold text-rj-primary mb-3 pb-2 border-bottom">3. Deskripsi, Syarat & Tautan Resmi</h2>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                <textarea name="description" rows="5" class="form-control" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Syarat dan Ketentuan Peserta <span class="text-danger">*</span></label>
                <textarea name="requirements" rows="4" class="form-control" required>{{ old('requirements', $event->requirements) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Link Pendaftaran Resmi <span class="text-danger">*</span></label>
                <input type="url" name="registration_link" value="{{ old('registration_link', $event->registration_link) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Link Guidebook</label>
                <input type="url" name="guidebook_link" value="{{ old('guidebook_link', $event->guidebook_link) }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Narahubung Panitia <span class="text-danger">*</span></label>
                <input type="text" name="contact" value="{{ old('contact', $event->contact) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Ganti Poster (Kosongkan jika tidak diubah)</label>
                <input type="file" name="poster" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>
        </div>

        <!-- Timeline Dinamis -->
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h2 class="h6 fw-bold text-rj-primary mb-0">4. Timeline & Jadwal Kegiatan</h2>
            <button type="button" id="addTimelineBtn" class="btn btn-outline-rj-primary btn-sm rounded-pill">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tahapan
            </button>
        </div>
        <div id="timelineContainer" class="d-flex flex-column gap-3 mb-4">
            @foreach($event->timelines as $idx => $tl)
                <div class="p-3 border rounded-3 bg-light timeline-row">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="timelines[{{ $idx }}][title]" value="{{ $tl->title }}" class="form-control form-control-sm" placeholder="Nama Tahapan">
                        </div>
                        <div class="col-md-3">
                            <input type="datetime-local" name="timelines[{{ $idx }}][start_date]" value="{{ $tl->start_date->format('Y-m-d\TH:i') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <input type="datetime-local" name="timelines[{{ $idx }}][end_date]" value="{{ $tl->end_date ? $tl->end_date->format('Y-m-d\TH:i') : '' }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-timeline-btn">Hapus</button>
                        </div>
                        <div class="col-12">
                            <input type="text" name="timelines[{{ $idx }}][description]" value="{{ $tl->description }}" class="form-control form-control-sm" placeholder="Keterangan singkat">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('organizer.events.show', $event) }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" name="action_type" value="draft" class="btn btn-outline-rj-primary px-4">
                Simpan Draft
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

    let timelineIndex = {{ $event->timelines->count() + 1 }};
    const container = document.getElementById('timelineContainer');
    document.getElementById('addTimelineBtn').addEventListener('click', function () {
        const html = `
            <div class="p-3 border rounded-3 bg-light timeline-row">
                <div class="row g-2">
                    <div class="col-md-4"><input type="text" name="timelines[${timelineIndex}][title]" class="form-control form-control-sm" placeholder="Nama Tahapan"></div>
                    <div class="col-md-3"><input type="datetime-local" name="timelines[${timelineIndex}][start_date]" class="form-control form-control-sm"></div>
                    <div class="col-md-3"><input type="datetime-local" name="timelines[${timelineIndex}][end_date]" class="form-control form-control-sm"></div>
                    <div class="col-md-2 d-grid"><button type="button" class="btn btn-sm btn-outline-danger remove-timeline-btn">Hapus</button></div>
                    <div class="col-12"><input type="text" name="timelines[${timelineIndex}][description]" class="form-control form-control-sm" placeholder="Keterangan singkat"></div>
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