<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventStatusHistory;
use App\Models\Organizer;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\Visitor;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pending_verification' => Event::where('publication_status', 'pending_verification')->count(),
            'waiting_final_approval' => Event::where('publication_status', 'waiting_final_approval')->count(),
            'published' => Event::where('publication_status', 'published')->count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'total_organizers' => Organizer::count(),
            'total_visitors' => Visitor::count(),
            'total_revenue' => Transaction::where('payment_status', 'settlement')->sum('amount'),
        ];

        $priorityEvents = Event::with(['organizer', 'eventType', 'category'])
            ->whereIn('publication_status', ['pending_verification', 'waiting_final_approval'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        $recentLogs = EventStatusHistory::with(['event', 'admin'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'priorityEvents', 'recentLogs'));
    }
}