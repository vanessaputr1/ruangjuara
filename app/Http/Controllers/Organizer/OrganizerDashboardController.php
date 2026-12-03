<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrganizerDashboardController extends Controller
{
    public function index(): View
    {
        $organizer = Auth::guard('organizer')->user();

        $baseQuery = Event::where('organizer_id', $organizer->id);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'draft' => (clone $baseQuery)->where('publication_status', 'draft')->count(),
            'pending_verification' => (clone $baseQuery)->where('publication_status', 'pending_verification')->count(),
            'revision' => (clone $baseQuery)->where('publication_status', 'revision')->count(),
            'waiting_payment' => (clone $baseQuery)->whereIn('publication_status', ['waiting_payment', 'waiting_final_approval'])->count(),
            'published' => (clone $baseQuery)->where('publication_status', 'published')->count(),
        ];

        $recentEvents = Event::with(['eventType', 'category', 'transaction'])
            ->where('organizer_id', $organizer->id)
            ->latest()
            ->take(6)
            ->get();

        $transactions = Transaction::with('event')
            ->where('organizer_id', $organizer->id)
            ->latest()
            ->take(5)
            ->get();

        return view('organizer.dashboard', compact('organizer', 'stats', 'recentEvents', 'transactions'));
    }
}