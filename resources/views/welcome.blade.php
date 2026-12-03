<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangJuara — Environment Check</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge bg-success fs-6 px-3 py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Laravel 12 + Bootstrap 5 Aktif
                </span>
                <span class="text-muted small">Zona Waktu: {{ config('app.timezone') }}</span>
            </div>
            <h1 class="h3 fw-bold text-dark">Persiapan Proyek RuangJuara Berhasil</h1>
            <p class="text-secondary mb-0">
                Struktur folder MVC, konfigurasi database MySQL, Bootstrap 5, dan SDK Midtrans telah siap digunakan untuk Tahap 3 (Database & Eloquent Models).
            </p>
        </div>
    </div>
</body>
</html>