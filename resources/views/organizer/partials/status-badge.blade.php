@php
    [$badgeClass, $label] = match($status) {
        'draft' => ['bg-secondary', 'Draft'],
        'pending_verification' => ['bg-info text-dark', 'Menunggu Verifikasi'],
        'revision' => ['bg-warning text-dark', 'Perlu Revisi'],
        'waiting_payment' => ['bg-rj-secondary text-white', 'Menunggu Pembayaran'],
        'waiting_final_approval' => ['bg-primary', 'Lunas / Menunggu ACC Final'],
        'published' => ['bg-success', 'Tayang / Aktif'],
        'rejected' => ['bg-danger', 'Ditolak'],
        default => ['bg-secondary', $status],
    };
@endphp

<span class="badge {{ $badgeClass }} rounded-pill px-3 py-1">{{ $label }}</span>