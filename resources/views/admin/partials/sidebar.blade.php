@php
    $admin = Auth::guard('admin')->user();
    $pendingVerifyCount = \App\Models\Event::where('publication_status', 'pending_verification')->count();
    $pendingFinalCount = \App\Models\Event::where('publication_status', 'waiting_final_approval')->count();
    $pendingReportsCount = \App\Models\Report::where('status', 'pending')->count();
@endphp

<div class="p-3 rounded-3 bg-white bg-opacity-10 mb-4">
    <div class="small text-white-50">Panel Administrator</div>
    <div class="fw-bold text-truncate">{{ $admin->name }}</div>
</div>

<ul class="nav nav-pills flex-column gap-2 small fw-semibold">
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.events.index') }}" class="nav-link text-white d-flex justify-content-between align-items-center {{ request()->routeIs('admin.events.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <span><i class="bi bi-patch-check me-2"></i> Verifikasi Kegiatan</span>
            @if(($pendingVerifyCount + $pendingFinalCount) > 0)
                <span class="badge bg-warning text-dark rounded-pill">{{ $pendingVerifyCount + $pendingFinalCount }}</span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.reports.index') }}" class="nav-link text-white d-flex justify-content-between align-items-center {{ request()->routeIs('admin.reports.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <span><i class="bi bi-flag me-2"></i> Laporan Pengguna</span>
            @if($pendingReportsCount > 0)
                <span class="badge bg-danger rounded-pill">{{ $pendingReportsCount }}</span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.organizers.index') }}" class="nav-link text-white {{ request()->routeIs('admin.organizers.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-buildings me-2"></i> Data Penyelenggara
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.masters.index') }}" class="nav-link text-white {{ request()->routeIs('admin.masters.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-tags me-2"></i> Data Master
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.analytics.index') }}" class="nav-link text-white {{ request()->routeIs('admin.analytics.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-bar-chart-line me-2"></i> Statistik & Analitik
        </a>
    </li>
    <li class="nav-item mt-3 pt-3 border-top border-white border-opacity-25">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-white opacity-75 w-100 text-start border-0 bg-transparent">
                <i class="bi bi-box-arrow-left me-2"></i> Keluar Panel Admin
            </button>
        </form>
    </li>
</ul>