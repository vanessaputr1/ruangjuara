@extends('layouts.dashboard')

@section('title', 'Profil Organisasi — RuangJuara')
@section('page_title', 'Profil Organisasi & Panitia')
@section('page_subtitle', 'Lengkapi identitas instansi untuk meningkatkan kredibilitas verifikasi kegiatan')

@section('sidebar')
    @include('organizer.partials.sidebar')
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 bg-white">
            <form action="{{ route('organizer.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
                    @if($organizer->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($organizer->logo))
                        <img src="{{ asset('storage/' . $organizer->logo) }}" alt="Logo" class="rounded-4 border object-fit-cover" style="width: 84px; height: 84px;">
                    @else
                        <div class="rounded-4 bg-rj-primary text-white d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 84px; height: 84px;">
                            {{ strtoupper(substr($organizer->organization_name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <label for="logo" class="form-label small fw-bold text-rj-primary mb-1">Logo Organisasi / Instansi</label>
                        <input type="file" id="logo" name="logo" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="organization_name" class="form-label small fw-semibold">Nama Instansi / Panitia <span class="text-danger">*</span></label>
                    <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name', $organizer->organization_name) }}" class="form-control" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="official_email" class="form-label small fw-semibold">Email Resmi <span class="text-danger">*</span></label>
                        <input type="email" id="official_email" name="official_email" value="{{ old('official_email', $organizer->official_email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label small fw-semibold">Nomor Kontak / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $organizer->phone) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label small fw-semibold">Deskripsi Singkat Organisasi</label>
                    <textarea id="description" name="description" rows="4" class="form-control" placeholder="Jelaskan profil singkat instansi, kampus, atau kepanitiaan Anda...">{{ old('description', $organizer->description) }}</textarea>
                </div>

                <h2 class="h6 fw-bold text-rj-primary mb-3">Tautan Media Sosial & Website</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="instagram" class="form-label small fw-semibold">Instagram</label>
                        <input type="url" id="instagram" name="instagram" value="{{ old('instagram', $organizer->social_media['instagram'] ?? '') }}" class="form-control form-control-sm" placeholder="https://instagram.com/...">
                    </div>
                    <div class="col-md-4">
                        <label for="website" class="form-label small fw-semibold">Website Resmi</label>
                        <input type="url" id="website" name="website" value="{{ old('website', $organizer->social_media['website'] ?? '') }}" class="form-control form-control-sm" placeholder="https://...">
                    </div>
                    <div class="col-md-4">
                        <label for="linkedin" class="form-label small fw-semibold">LinkedIn</label>
                        <input type="url" id="linkedin" name="linkedin" value="{{ old('linkedin', $organizer->social_media['linkedin'] ?? '') }}" class="form-control form-control-sm" placeholder="https://linkedin.com/...">
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-rj-primary px-4 py-2 rounded-3">
                        <i class="bi bi-save me-1"></i> Simpan Profil Organisasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection