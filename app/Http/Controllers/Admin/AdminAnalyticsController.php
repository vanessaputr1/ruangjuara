<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Event;
use App\Models\EventClick;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminAnalyticsController extends Controller
{
    public function index(): View
    {
        $clickStats = [
            'detail_view' => EventClick::where('click_type', 'detail_view')->count(),
            'registration_link' => EventClick::where('click_type', 'registration_link')->count(),
            'guidebook_link' => EventClick::where('click_type', 'guidebook_link')->count(),
            'total_bookmarks' => Bookmark::count(),
        ];

        $topEvents = Event::with(['organizer', 'eventType'])
            ->withCount([
                'clicks as views_count' => fn ($q) => $q->where('click_type', 'detail_view'),
                'clicks as reg_clicks_count' => fn ($q) => $q->where('click_type', 'registration_link'),
                'bookmarks',
            ])
            ->where('publication_status', 'published')
            ->orderByDesc('views_count')
            ->take(10)
            ->get();

        $eventsByCategory = DB::table('events')
            ->join('categories', 'events.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('COUNT(events.id) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $transactions = Transaction::with(['event', 'organizer'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.analytics.index', compact(
            'clickStats',
            'topEvents',
            'eventsByCategory',
            'transactions'
        ));
    }
}