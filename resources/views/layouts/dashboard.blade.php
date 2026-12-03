<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — RuangJuara')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex flex-column flex-lg-row min-vh-100">
        <!-- Sidebar Desktop & Offcanvas Mobile -->
        <aside class="bg-rj-primary text-white flex-shrink-0 p-3 p-lg-4" style="width: 270px;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-rj-primary" style="width: 36px; height: 36px;">
                        <i class="bi bi-trophy-fill fs-5"></i>
                    </span>
                    <span>Ruang<span class="text-white-50">Juara</span></span>
                </a>
                <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardSidebarMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="collapse d-lg-block" id="dashboardSidebarMenu">
                @yield('sidebar')
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-grow-1 d-flex flex-column">
            <!-- Topbar -->
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center shadow-sm">
                <div>
                    <h1 class="h5 fw-bold text-rj-primary mb-0">@yield('page_title', 'Dashboard')</h1>
                    <small class="text-muted">@yield('page_subtitle')</small>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-rj-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-globe me-1"></i> Lihat Web Publik
                    </a>
                    @yield('topbar_actions')
                </div>
            </header>

            <!-- Body -->
            <main class="p-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 shadow-sm">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Terdapat kesalahan input:</div>
                        <ul class="mb-0 small ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>