@extends('layouts.dashboard')

@section('title', 'Manajemen Penyelenggara — RuangJuara')
@section('page_title', 'Data Akun Penyelenggara')
@section('page_subtitle', 'Daftar instansi, kampus, dan panitia yang terdaftar di RuangJuara')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <form action="{{ route('admin.organizers.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama instansi atau email resmi...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-rj-primary btn-sm px-4">Cari</button>
            <a href="{{ route('admin.organizers.index') }}" class="btn btn-light border btn-sm">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Nama Instansi / Panitia</th>
                    <th>Email Resmi</th>
                    <th>Kontak</th>
                    <th>Total Kegiatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizers as $org)
                    <tr>
                        <td class="fw-bold text-rj-primary">{{ $org->organization_name }}</td>
                        <td>{{ $org->official_email }}</td>
                        <td>{{ $org->phone }}</td>
                        <td><span class="badge bg-rj-primary-light text-rj-primary">{{ $org->events_count }} Kegiatan</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.organizers.show', $org) }}" class="btn btn-outline-rj-primary btn-sm rounded-pill px-3">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $organizers->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection