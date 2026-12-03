<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-rj-primary" href="{{ route('home') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-rj-primary text-white" style="width: 38px; height: 38px;">
                <i class="bi bi-trophy-fill fs-5 text-white"></i>
            </span>
            <span>Ruang<span class="text-rj-secondary">Juara</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-2 fw-medium">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-rj-primary' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('events.*') && !request('type') ? 'active fw-bold text-rj-primary' : '' }}" href="{{ route('events.index') }}">Katalog Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('type') === 'lomba' ? 'active fw-bold text-rj-primary' : '' }}" href="{{ route('events.index', ['type' => 'lomba']) }}">Lomba</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('type') === 'beasiswa' ? 'active fw-bold text-rj-primary' : '' }}" href="{{ route('events.index', ['type' => 'beasiswa']) }}">Beasiswa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('type') === 'seminar' ? 'active fw-bold text-rj-primary' : '' }}" href="{{ route('events.index', ['type' => 'seminar']) }}">Seminar</a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
                @if(Auth::guard('admin')->check())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-rj-primary rounded-pill px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-3 w-100">Keluar</button>
                    </form>
                @elseif(Auth::guard('organizer')->check())
                    <a href="{{ route('organizer.dashboard') }}" class="btn btn-rj-primary rounded-pill px-3">
                        <i class="bi bi-building me-1"></i> Dashboard Penyelenggara
                    </a>
                    <form action="{{ route('organizer.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-3 w-100">Keluar</button>
                    </form>
                @elseif(Auth::guard('visitor')->check())
                    <div class="dropdown">
                        <button class="btn btn-outline-rj-primary dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::guard('visitor')->user()->full_name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                            <li><a class="dropdown-item" href="{{ route('visitor.bookmarks.index') }}"><i class="bi bi-bookmark-heart me-2 text-rj-secondary"></i>Kegiatan Tersimpan</a></li>
                            <li><a class="dropdown-item" href="{{ route('visitor.profile.edit') }}"><i class="bi bi-person me-2 text-rj-secondary"></i>Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('visitor.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('visitor.login') }}" class="btn btn-outline-rj-primary rounded-pill px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Peserta
                    </a>
                    <a href="{{ route('organizer.login') }}" class="btn btn-rj-primary rounded-pill px-3">
                        <i class="bi bi-megaphone-fill me-1"></i> Publikasi Acara
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>