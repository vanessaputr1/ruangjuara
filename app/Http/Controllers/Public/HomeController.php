<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\Event;
use App\Models\EventType;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredEvents = Event::published()
            ->with(['organizer', 'category', 'eventType', 'educationLevels'])
            ->where('is_featured', true)
            ->where('deadline', '>=', now())
            ->latest()
            ->take(5)
            ->get();

        $latestEvents = Event::published()
            ->with(['organizer', 'category', 'eventType', 'educationLevels'])
            ->latest()
            ->take(8)
            ->get();

        $eventTypes = EventType::withCount(['events' => function ($query) {
            $query->where('publication_status', 'published');
        }])->get();

        $categories = Category::withCount(['events' => function ($query) {
            $query->where('publication_status', 'published');
        }])->get();

        $educationLevels = EducationLevel::all();

        $stats = [
            'total_events' => Event::published()->count(),
            'lomba_count' => Event::published()->whereHas('eventType', fn ($q) => $q->where('slug', 'lomba'))->count(),
            'beasiswa_count' => Event::published()->whereHas('eventType', fn ($q) => $q->where('slug', 'beasiswa'))->count(),
            'seminar_count' => Event::published()->whereHas('eventType', fn ($q) => $q->where('slug', 'seminar'))->count(),
        ];

        return view('public.home', compact(
            'featuredEvents',
            'latestEvents',
            'eventTypes',
            'categories',
            'educationLevels',
            'stats'
        ));
    }
}