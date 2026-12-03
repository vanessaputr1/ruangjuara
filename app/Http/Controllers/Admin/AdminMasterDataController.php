<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\EducationLevel;
use App\Models\EventType;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMasterDataController extends Controller
{
    private function resolveModel(string $type)
    {
        return match ($type) {
            'event-type' => EventType::class,
            'category' => Category::class,
            'education-level' => EducationLevel::class,
            'tag' => Tag::class,
            default => abort(404),
        };
    }

    public function index(): View
    {
        $eventTypes = EventType::withCount('events')->get();
        $categories = Category::withCount('events')->get();
        $educationLevels = EducationLevel::withCount('events')->get();
        $tags = Tag::withCount('events')->get();

        return view('admin.masters.index', compact(
            'eventTypes',
            'categories',
            'educationLevels',
            'tags'
        ));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $modelClass = $this->resolveModel($type);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama item master data wajib diisi.',
        ]);

        $slug = Str::slug($validated['name']);
        if ($modelClass::where('slug', $slug)->exists()) {
            return back()->with('warning', 'Data dengan nama/slug serupa sudah ada.');
        }

        $modelClass::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return back()->with('success', 'Data master baru berhasil ditambahkan.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $modelClass = $this->resolveModel($type);
        $item = $modelClass::withCount('events')->findOrFail($id);

        if ($item->events_count > 0) {
            return back()->with('warning', 'Tidak dapat menghapus "' . $item->name . '" karena masih digunakan oleh ' . $item->events_count . ' kegiatan.');
        }

        $item->delete();

        return back()->with('success', 'Item data master berhasil dihapus.');
    }
}