@extends('layouts.app')

@section('title', 'Kegiatan Tersimpan — RuangJuara')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-rj-primary mb-1">Kegiatan Tersimpan (Bookmark)</h1>
            <p class="text-muted small mb-0">Daftar lomba, beasiswa, dan seminar favorit yang kamu simpan untuk dipantau.</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-outline-rj-primary rounded-pill px-4 btn-sm">
            <i class="bi bi-search me-1"></i> Cari Kegiatan Lain
        </a>
    </div>

    @if($bookmarks->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="mb-3 text-rj-secondary">
                <i class="bi bi-bookmark-plus display-4"></i>
            </div>
            <h4 class="h5 fw-bold text-rj-primary">Belum Ada Kegiatan Tersimpan</h4>
            <p class="text-muted small mx-auto mb-4" style="max-width: 420px;">
                Kamu belum menyimpan kegiatan apa pun. Klik tombol <strong>Simpan</strong> pada halaman detail kegiatan agar mudah ditemukan kembali.
            </p>
            <div>
                <a href="{{ route('events.index') }}" class="btn btn-rj-primary rounded-pill px-4">
                    Jelajahi Katalog Kegiatan
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($bookmarks as $bookmark)
                <div class="col-md-6 col-lg-4">
                    <div class="d-flex flex-column h-100">
                        <div class="flex-grow-1">
                            <x-event-card :event="$bookmark->event" />
                        </div>
                        <form action="{{ route('visitor.bookmarks.toggle', $bookmark->event->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                                <i class="bi bi-trash me-1"></i> Hapus dari Simpanan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $bookmarks->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection