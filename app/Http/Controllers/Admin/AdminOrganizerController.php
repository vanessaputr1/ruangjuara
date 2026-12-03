<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrganizerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Organizer::withCount('events');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('organization_name', 'like', "%{$keyword}%")
                    ->orWhere('official_email', 'like', "%{$keyword}%");
            });
        }

        $organizers = $query->latest()->paginate(12)->withQueryString();

        return view('admin.organizers.index', compact('organizers'));
    }

    public function show(Organizer $organizer): View
    {
        $organizer->load(['events.eventType', 'events.category', 'transactions']);

        return view('admin.organizers.show', compact('organizer'));
    }
}