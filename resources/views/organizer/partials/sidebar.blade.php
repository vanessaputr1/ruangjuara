@php
    $org = Auth::guard('organizer')->user();
@endphp

<div class="p-3 rounded-3 bg-white bg-opacity-10 mb-4">
    <div class="small text-white-50">Portal Penyelenggara</div>
    <div class="fw-bold text-truncate">{{ $org->organization_name }}</div>
</div>

<ul class="nav nav-pills flex-column gap-2 small fw-semibold">
    <li class="nav-item">
        <a href="{{ route('organizer.dashboard') }}" class="nav-link text-white {{ request()->routeIs('organizer.dashboard') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('organizer.events.index') }}" class="nav-link text-white {{ request()->routeIs('organizer.events.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-calendar2-event me-2"></i> Manajemen Kegiatan
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('organizer.profile.edit') }}" class="nav-link text-white {{ request()->routeIs('organizer.profile.*') ? 'bg-rj-secondary active' : 'opacity-75' }}">
            <i class="bi bi-building-gear me-2"></i> Profil Organisasi
        </a>
    </li>
    <li class="nav-item mt-3 pt-3 border-top border-white border-opacity-25">
        <form action="{{ route('organizer.logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-white opacity-75 w-100 text-start border-0 bg-transparent">
                <i class="bi bi-box-arrow-left me-2"></i> Keluar Akun
            </button>
        </form>
    </li>
</ul>