<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventStatusHistory;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminEventVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::with(['organizer', 'eventType', 'category', 'transaction']);

        if ($request->filled('status')) {
            $query->where('publication_status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhereHas('organizer', fn ($org) => $org->where('organization_name', 'like', "%{$keyword}%"));
            });
        }

        $events = $query->latest('updated_at')->paginate(12)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function show(Event $event): View
    {
        $event->load([
            'organizer',
            'eventType',
            'category',
            'educationLevels',
            'tags',
            'timelines',
            'statusHistories.admin',
            'transaction',
            'reports.visitor',
        ]);

        return view('admin.events.show', compact('event'));
    }

    /**
     * Tahap Verifikasi Awal: Setujui awal -> waiting_payment & buat invoice transaksi
     */
    public function approveInitial(Request $request, Event $event): RedirectResponse
    {
        if ($event->publication_status !== 'pending_verification') {
            return back()->with('warning', 'Kegiatan tidak berada dalam status Menunggu Verifikasi Awal.');
        }

        $validated = $request->validate([
            'publication_fee' => ['required', 'numeric', 'min:10000'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'publication_fee.required' => 'Nominal tarif publikasi wajib ditentukan.',
            'publication_fee.min' => 'Tarif publikasi minimal Rp 10.000.',
        ]);

        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($event, $validated, $admin) {
            $oldStatus = $event->publication_status;

            $event->update([
                'publication_status' => 'waiting_payment',
                'admin_note' => $validated['admin_note'] ?? 'Pengajuan lolos verifikasi awal. Silakan selesaikan pembayaran biaya publikasi.',
            ]);

            Transaction::updateOrCreate(
                ['event_id' => $event->id],
                [
                    'organizer_id' => $event->organizer_id,
                    'order_id' => 'RJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'amount' => $validated['publication_fee'],
                    'payment_status' => 'pending',
                ]
            );

            EventStatusHistory::create([
                'event_id' => $event->id,
                'admin_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => 'waiting_payment',
                'note' => 'Lolos verifikasi awal oleh Admin. Tagihan publikasi sebesar Rp ' . number_format($validated['publication_fee'], 0, ',', '.') . ' diterbitkan.',
            ]);
        });

        return back()->with('success', 'Kegiatan lolos verifikasi awal dan tagihan publikasi telah diterbitkan ke Penyelenggara.');
    }

    /**
     * Minta Revisi dari Penyelenggara
     */
    public function requestRevision(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'admin_note.required' => 'Catatan revisi wajib diisi agar penyelenggara mengetahui bagian yang harus diperbaiki.',
            'admin_note.min' => 'Catatan revisi minimal 10 karakter.',
        ]);

        $admin = Auth::guard('admin')->user();
        $oldStatus = $event->publication_status;

        DB::transaction(function () use ($event, $validated, $admin, $oldStatus) {
            $event->update([
                'publication_status' => 'revision',
                'admin_note' => $validated['admin_note'],
            ]);

            EventStatusHistory::create([
                'event_id' => $event->id,
                'admin_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => 'revision',
                'note' => 'Admin meminta revisi: ' . $validated['admin_note'],
            ]);
        });

        return back()->with('success', 'Status kegiatan diubah menjadi Perlu Revisi dan catatan telah dikirimkan ke penyelenggara.');
    }

    /**
     * Tolak Pengajuan Kegiatan
     */
    public function reject(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'admin_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $admin = Auth::guard('admin')->user();
        $oldStatus = $event->publication_status;

        DB::transaction(function () use ($event, $validated, $admin, $oldStatus) {
            $event->update([
                'publication_status' => 'rejected',
                'admin_note' => $validated['admin_note'],
            ]);

            EventStatusHistory::create([
                'event_id' => $event->id,
                'admin_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'note' => 'Pengajuan ditolak oleh Admin: ' . $validated['admin_note'],
            ]);
        });

        return back()->with('success', 'Pengajuan kegiatan telah ditolak.');
    }

    /**
     * Tahap Persetujuan Akhir: ACC Final pasca-pembayaran lunas -> published
     */
    public function approveFinal(Request $request, Event $event): RedirectResponse
    {
        if ($event->publication_status !== 'waiting_final_approval') {
            return back()->with('warning', 'Kegiatan belum berada dalam antrean ACC Final (pastikan pembayaran sudah lunas).');
        }

        $admin = Auth::guard('admin')->user();
        $note = $request->input('admin_note', 'Pembayaran terverifikasi lunas dan konten telah disetujui untuk tayang publik.');

        DB::transaction(function () use ($event, $admin, $note) {
            $oldStatus = $event->publication_status;

            $event->update([
                'publication_status' => 'published',
                'published_at' => now(),
                'admin_note' => $note,
            ]);

            EventStatusHistory::create([
                'event_id' => $event->id,
                'admin_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => 'published',
                'note' => 'ACC Final oleh Admin: ' . $note,
            ]);
        });

        return back()->with('success', 'Kegiatan resmi dipublikasikan (Published) dan tampil di katalog publik!');
    }

    /**
     * Moderasi: Tarik kembali kegiatan dari tampilan publik (Unpublish)
     */
    public function unpublish(Request $request, Event $event): RedirectResponse
    {
        if ($event->publication_status !== 'published') {
            return back()->with('warning', 'Hanya kegiatan berstatus Tayang (Published) yang dapat diturunkan.');
        }

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'admin_note.required' => 'Alasan penarikan tayang wajib diisi.',
        ]);

        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($event, $validated, $admin) {
            $event->update([
                'publication_status' => 'revision',
                'admin_note' => $validated['admin_note'],
            ]);

            EventStatusHistory::create([
                'event_id' => $event->id,
                'admin_id' => $admin->id,
                'old_status' => 'published',
                'new_status' => 'revision',
                'note' => 'Tayangan diturunkan sementara oleh Admin: ' . $validated['admin_note'],
            ]);
        });

        return back()->with('success', 'Kegiatan berhasil diturunkan dari katalog publik untuk direvisi penyelenggara.');
    }
}