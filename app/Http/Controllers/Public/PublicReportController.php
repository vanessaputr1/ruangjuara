<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function create(string $slug): View
    {
        $event = Event::published()->with('organizer')->where('slug', $slug)->firstOrFail();

        $reportTypes = [
            'Link pendaftaran rusak / tidak dapat diakses',
            'Link guidebook rusak / tidak tersedia',
            'Kuota peserta sudah penuh',
            'Informasi kegiatan tidak sesuai / kadaluarsa',
            'Indikasi penipuan atau pungutan tidak wajar',
            'Permasalahan lainnya',
        ];

        return view('visitor.reports.create', compact('event', 'reportTypes'));
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();
        $visitor = Auth::guard('visitor')->user();

        $validated = $request->validate([
            'report_type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
        ], [
            'report_type.required' => 'Jenis permasalahan wajib dipilih.',
            'description.required' => 'Deskripsi detail laporan wajib diisi.',
            'description.min' => 'Deskripsi laporan minimal 15 karakter agar mudah ditindaklanjuti admin.',
        ]);

        // Cegah duplikasi laporan yang masih dalam status pending untuk kegiatan yang sama
        $duplicatePending = Report::where('visitor_id', $visitor->id)
            ->where('event_id', $event->id)
            ->where('status', 'pending')
            ->exists();

        if ($duplicatePending) {
            return redirect()->route('events.show', $event->slug)
                ->with('warning', 'Anda sudah mengirimkan laporan untuk kegiatan ini dan sedang menunggu peninjauan Admin.');
        }

        Report::create([
            'visitor_id' => $visitor->id,
            'event_id' => $event->id,
            'report_type' => $validated['report_type'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return redirect()->route('events.show', $event->slug)
            ->with('success', 'Laporan berhasil dikirim. Tim Admin RuangJuara akan segera meninjau laporan Anda.');
    }
}