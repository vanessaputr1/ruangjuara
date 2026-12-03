<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organizer\StoreEventRequest;
use App\Http\Requests\Organizer\UpdateEventRequest;
use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\Event;
use App\Models\EventStatusHistory;
use App\Models\EventType;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizerEventController extends Controller
{
    private function authorizeOwnership(Event $event): void
    {
        if ($event->organizer_id !== Auth::guard('organizer')->id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap kegiatan ini.');
        }
    }

    public function index(Request $request): View
    {
        $organizer = Auth::guard('organizer')->user();

        $query = Event::with(['eventType', 'category', 'educationLevels', 'transaction'])
            ->where('organizer_id', $organizer->id);

        if ($request->filled('status')) {
            $query->where('publication_status', $request->input('status'));
        }

        $events = $query->latest()->paginate(10)->withQueryString();

        return view('organizer.events.index', compact('events'));
    }

    public function create(): View
    {
        $eventTypes = EventType::all();
        $categories = Category::all();
        $educationLevels = EducationLevel::all();
        $tags = Tag::all();

        return view('organizer.events.create', compact('eventTypes', 'categories', 'educationLevels', 'tags'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $organizer = Auth::guard('organizer')->user();
        $validated = $request->validated();

        $status = $validated['action_type'] === 'submit' ? 'pending_verification' : 'draft';
        $posterPath = $request->file('poster')->store('posters', 'public');

        DB::transaction(function () use ($organizer, $validated, $status, $posterPath) {
            $slugBase = Str::slug($validated['title']);
            $slug = $slugBase . '-' . Str::lower(Str::random(5));

            $event = Event::create([
                'organizer_id' => $organizer->id,
                'category_id' => $validated['category_id'],
                'event_type_id' => $validated['event_type_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'poster' => $posterPath,
                'fee_type' => $validated['fee_type'],
                'registration_fee' => $validated['fee_type'] === 'berbayar' ? ($validated['registration_fee'] ?? 0) : 0,
                'total_prize' => $validated['total_prize'] ?? null,
                'deadline' => $validated['deadline'],
                'registration_link' => $validated['registration_link'],
                'guidebook_link' => $validated['guidebook_link'] ?? null,
                'requirements' => $validated['requirements'],
                'contact' => $validated['contact'],
                'publication_status' => $status,
            ]);

            $event->educationLevels()->sync($validated['education_levels']);
            $event->tags()->sync($validated['tags'] ?? []);

            if (!empty($validated['timelines'])) {
                foreach ($validated['timelines'] as $item) {
                    if (!empty($item['title']) && !empty($item['start_date'])) {
                        $event->timelines()->create([
                            'title' => $item['title'],
                            'description' => $item['description'] ?? null,
                            'start_date' => $item['start_date'],
                            'end_date' => $item['end_date'] ?? null,
                        ]);
                    }
                }
            }

            EventStatusHistory::create([
                'event_id' => $event->id,
                'old_status' => null,
                'new_status' => $status,
                'note' => $status === 'pending_verification'
                    ? 'Kegiatan diajukan oleh penyelenggara untuk verifikasi admin.'
                    : 'Kegiatan disimpan sebagai draf oleh penyelenggara.',
            ]);
        });

        $message = $status === 'pending_verification'
            ? 'Pengajuan kegiatan berhasil dikirim dan sedang menunggu verifikasi Admin.'
            : 'Kegiatan berhasil disimpan sebagai Draft.';

        return redirect()->route('organizer.events.index')->with('success', $message);
    }

    public function show(Event $event): View
    {
        $this->authorizeOwnership($event);

        $event->load([
            'eventType',
            'category',
            'educationLevels',
            'tags',
            'timelines',
            'statusHistories.admin',
            'transaction',
        ]);

        return view('organizer.events.show', compact('event'));
    }

    public function edit(Event $event): View|RedirectResponse
    {
        $this->authorizeOwnership($event);

        if (!in_array($event->publication_status, ['draft', 'revision'], true)) {
            return redirect()->route('organizer.events.show', $event)
                ->with('warning', 'Kegiatan hanya dapat disunting apabila berstatus Draft atau Perlu Revisi.');
        }

        $event->load(['educationLevels', 'tags', 'timelines']);
        $eventTypes = EventType::all();
        $categories = Category::all();
        $educationLevels = EducationLevel::all();
        $tags = Tag::all();

        return view('organizer.events.edit', compact('event', 'eventTypes', 'categories', 'educationLevels', 'tags'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $this->authorizeOwnership($event);

        if (!in_array($event->publication_status, ['draft', 'revision'], true)) {
            return redirect()->route('organizer.events.show', $event)
                ->with('warning', 'Status kegiatan saat ini tidak mengizinkan perubahan data.');
        }

        $validated = $request->validated();
        $oldStatus = $event->publication_status;
        $newStatus = $validated['action_type'] === 'submit' ? 'pending_verification' : 'draft';

        DB::transaction(function () use ($request, $event, $validated, $oldStatus, $newStatus) {
            $posterPath = $event->poster;
            if ($request->hasFile('poster')) {
                if ($posterPath && Storage::disk('public')->exists($posterPath)) {
                    Storage::disk('public')->delete($posterPath);
                }
                $posterPath = $request->file('poster')->store('posters', 'public');
            }

            $event->update([
                'category_id' => $validated['category_id'],
                'event_type_id' => $validated['event_type_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'poster' => $posterPath,
                'fee_type' => $validated['fee_type'],
                'registration_fee' => $validated['fee_type'] === 'berbayar' ? ($validated['registration_fee'] ?? 0) : 0,
                'total_prize' => $validated['total_prize'] ?? null,
                'deadline' => $validated['deadline'],
                'registration_link' => $validated['registration_link'],
                'guidebook_link' => $validated['guidebook_link'] ?? null,
                'requirements' => $validated['requirements'],
                'contact' => $validated['contact'],
                'publication_status' => $newStatus,
            ]);

            $event->educationLevels()->sync($validated['education_levels']);
            $event->tags()->sync($validated['tags'] ?? []);

            $event->timelines()->delete();
            if (!empty($validated['timelines'])) {
                foreach ($validated['timelines'] as $item) {
                    if (!empty($item['title']) && !empty($item['start_date'])) {
                        $event->timelines()->create([
                            'title' => $item['title'],
                            'description' => $item['description'] ?? null,
                            'start_date' => $item['start_date'],
                            'end_date' => $item['end_date'] ?? null,
                        ]);
                    }
                }
            }

            if ($oldStatus !== $newStatus || $newStatus === 'pending_verification') {
                EventStatusHistory::create([
                    'event_id' => $event->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'note' => $newStatus === 'pending_verification'
                        ? 'Penyelenggara memperbarui data dan mengajukan ulang untuk verifikasi.'
                        : 'Perubahan disimpan sebagai draf.',
                ]);
            }
        });

        return redirect()->route('organizer.events.show', $event)
            ->with('success', $newStatus === 'pending_verification'
                ? 'Kegiatan berhasil diperbarui dan diajukan untuk verifikasi Admin.'
                : 'Perubahan draf kegiatan berhasil disimpan.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorizeOwnership($event);

        if ($event->publication_status !== 'draft') {
            return back()->with('warning', 'Hanya kegiatan berstatus Draft yang dapat dihapus.');
        }

        if ($event->poster && Storage::disk('public')->exists($event->poster)) {
            Storage::disk('public')->delete($event->poster);
        }

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Draf kegiatan berhasil dihapus.');
    }
}