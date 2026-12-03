<footer class="bg-rj-primary text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-white border-opacity-25">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 fw-bold fs-4 text-white mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-rj-primary" style="width: 36px; height: 36px;">
                        <i class="bi bi-trophy-fill fs-5"></i>
                    </span>
                    <span>Ruang<span class="text-white-50">Juara</span></span>
                </div>
                <p class="text-white text-opacity-75 small pe-lg-4">
                    Platform Hub Informasi Lomba, Program Beasiswa, dan Seminar Terintegrasi di Indonesia. Memudahkan pelajar, mahasiswa, dan masyarakat umum menemukan peluang pengembangan diri secara terpusat dan terverifikasi.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="fw-bold text-white mb-3">Kategori</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ route('events.index', ['type' => 'lomba']) }}" class="text-white text-opacity-75 text-decoration-none">Info Lomba</a></li>
                    <li><a href="{{ route('events.index', ['type' => 'beasiswa']) }}" class="text-white text-opacity-75 text-decoration-none">Info Beasiswa</a></li>
                    <li><a href="{{ route('events.index', ['type' => 'seminar']) }}" class="text-white text-opacity-75 text-decoration-none">Info Seminar</a></li>
                    <li><a href="{{ route('events.index', ['fee' => 'gratis']) }}" class="text-white text-opacity-75 text-decoration-none">Kegiatan Gratis</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="fw-bold text-white mb-3">Akses Pengguna</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ route('visitor.login') }}" class="text-white text-opacity-75 text-decoration-none">Masuk Peserta</a></li>
                    <li><a href="{{ route('organizer.login') }}" class="text-white text-opacity-75 text-decoration-none">Portal Penyelenggara</a></li>
                    <li><a href="{{ route('admin.login') }}" class="text-white text-opacity-75 text-decoration-none">Panel Admin</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold text-white mb-3">Bantuan & Kontak</h6>
                <ul class="list-unstyled small text-white text-opacity-75 d-flex flex-column gap-2">
                    <li><i class="bi bi-envelope me-2 text-white"></i> halo@ruangjuara.id</li>
                    <li><i class="bi bi-geo-alt me-2 text-white"></i> Yogyakarta, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center small text-white text-opacity-75">
            <p class="mb-2 mb-md-0">&copy; {{ date('Y') }} RuangJuara. Seluruh hak cipta dilindungi.</p>
            <p class="mb-0">Dikembangkan dengan Laravel 12 & Bootstrap 5</p>
        </div>
    </div>
</footer>