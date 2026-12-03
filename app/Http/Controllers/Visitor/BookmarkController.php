<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(): View
    {
        $visitor = Auth::guard('visitor')->user();

        $bookmarks = Bookmark::with(['event.organizer', 'event.category', 'event.eventType', 'event.educationLevels'])
            ->where('visitor_id', $visitor->id)
            ->whereHas('event', fn ($q) => $q->where('publication_status', 'published'))
            ->latest()
            ->paginate(9);

        return view('visitor.bookmarks.index', compact('bookmarks'));
    }

    public function toggle(int $eventId): RedirectResponse
    {
        $visitor = Auth::guard('visitor')->user();

        $event = Event::published()->findOrFail($eventId);

        $existing = Bookmark::where('visitor_id', $visitor->id)
            ->where('event_id', $event->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Kegiatan dihapus dari daftar tersimpan.');
        }

        Bookmark::firstOrCreate([
            'visitor_id' => $visitor->id,
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Kegiatan berhasil disimpan ke daftar favorit!');
    }
}