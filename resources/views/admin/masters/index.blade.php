@extends('layouts.dashboard')

@section('title', 'Manajemen Data Master — RuangJuara')
@section('page_title', 'Manajemen Data Master')
@section('page_subtitle', 'Kelola jenis kegiatan, kategori topik, jenjang peserta, dan label tag pencarian')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="row g-4">
    @php
        $sections = [
            ['title' => 'Jenis Kegiatan (Event Types)', 'type' => 'event-type', 'items' => $eventTypes],
            ['title' => 'Kategori Topik (Categories)', 'type' => 'category', 'items' => $categories],
            ['title' => 'Jenjang Pendidikan (Education Levels)', 'type' => 'education-level', 'items' => $educationLevels],
            ['title' => 'Tag Pencarian (Tags)', 'type' => 'tag', 'items' => $tags],
        ];
    @endphp

    @foreach($sections as $section)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h2 class="h6 fw-bold text-rj-primary mb-3">{{ $section['title'] }}</h2>

                <form action="{{ route('admin.masters.store', $section['type']) }}" method="POST" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Tambah nama baru..." required>
                    <button type="submit" class="btn btn-rj-primary btn-sm px-3">Tambah</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Kegiatan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($section['items'] as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td class="text-muted">{{ $item->slug }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->events_count }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.masters.destroy', [$section['type'], $item->id]) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection