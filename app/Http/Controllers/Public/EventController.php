<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\Event;
use App\Models\EventClick;
use App\Models\EventType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::published()
            ->with(['organizer', 'category', 'eventType', 'educationLevels']);

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$keyword}%"))
                    ->orWhereHas('organizer', fn ($org) => $org->where('organization_name', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('type')) {
            $typeSlug = $request->input('type');
            $query->whereHas('eventType', fn ($q) => $q->where('slug', $typeSlug));
        }

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($request->filled('level')) {
            $levelSlug = $request->input('level');
            $query->whereHas('educationLevels', fn ($q) => $q->where('slug', $levelSlug));
        }

        if ($request->filled('fee') && in_array($request->input('fee'), ['gratis', 'berbayar'], true)) {
            $query->where('fee_type', $request->input('fee'));
        }

        $sort = $request->input('sort', 'latest');
        if ($sort === 'deadline_asc') {
            $query->orderByRaw('CASE WHEN deadline >= NOW() THEN 0 ELSE 1 END')
                ->orderBy('deadline', 'asc');
        } elseif ($sort === 'deadline_desc') {
            $query->orderBy('deadline', 'desc');
        } else {
            $query->latest();
        }

        $events = $query->paginate(9)->withQueryString();

        $eventTypes = EventType::all();
        $categories = Category::all();
        $educationLevels = EducationLevel::all();

        return view('public.events.index', compact(
            'events',
            'eventTypes',
            'categories',
            'educationLevels'
        ));
    }

    public function show(string $slug): View
    {
        $event = Event::published()
            ->with([
                'organizer',
                'category',
                'eventType',
                'educationLevels',
                'tags',
                'timelines',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        EventClick::create([
            'event_id' => $event->id,
            'click_type' => 'detail_view',
            'clicked_at' => now(),
        ]);

        $isBookmarked = false;
        if (Auth::guard('visitor')->check()) {
            $isBookmarked = Bookmark::where('visitor_id', Auth::guard('visitor')->id())
                ->where('event_id', $event->id)
                ->exists();
        }

        $relatedEvents = Event::published()
            ->with(['organizer', 'category', 'eventType', 'educationLevels'])
            ->where('id', '!=', $event->id)
            ->where(function ($q) use ($event) {
                $q->where('event_type_id', $event->event_type_id)
                    ->orWhere('category_id', $event->category_id);
            })
            ->latest()
            ->take(3)
            ->get();

        return view('public.events.show', compact('event', 'relatedEvents', 'isBookmarked'));
    }

    public function redirectRegistration(string $slug): RedirectResponse
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        if ($event->is_closed) {
            return redirect()->route('events.show', $event->slug)
                ->with('warning', 'Maaf, batas waktu pendaftaran untuk kegiatan ini sudah ditutup.');
        }

        if (!filter_var($event->registration_link, FILTER_VALIDATE_URL)) {
            return redirect()->route('events.show', $event->slug)
                ->with('warning', 'Tautan pendaftaran sedang diperbarui. Silakan laporkan jika tautan bermasalah.');
        }

        EventClick::create([
            'event_id' => $event->id,
            'click_type' => 'registration_link',
            'clicked_at' => now(),
        ]);

        return redirect()->away($event->registration_link);
    }

    public function redirectGuidebook(string $slug): RedirectResponse
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        if (empty($event->guidebook_link) || !filter_var($event->guidebook_link, FILTER_VALIDATE_URL)) {
            return redirect()->route('events.show', $event->slug)
                ->with('warning', 'Dokumen guidebook belum tersedia atau tautan tidak valid.');
        }

        EventClick::create([
            'event_id' => $event->id,
            'click_type' => 'guidebook_link',
            'clicked_at' => now(),
        ]);

        return redirect()->away($event->guidebook_link);
    }
}