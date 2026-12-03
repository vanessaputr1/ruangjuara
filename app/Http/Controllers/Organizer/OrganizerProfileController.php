<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizerProfileController extends Controller
{
    public function edit(): View
    {
        $organizer = Auth::guard('organizer')->user();

        return view('organizer.profile.edit', compact('organizer'));
    }

    public function update(Request $request): RedirectResponse
    {
        $organizer = Auth::guard('organizer')->user();

        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:150'],
            'official_email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('organizers', 'official_email')->ignore($organizer->id),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
        ], [
            'organization_name.required' => 'Nama organisasi/instansi wajib diisi.',
            'official_email.unique' => 'Email resmi ini sudah digunakan akun lain.',
            'logo.image' => 'Logo harus berupa file gambar (JPG, PNG, WEBP).',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $data = [
            'organization_name' => $validated['organization_name'],
            'official_email' => $validated['official_email'],
            'phone' => $validated['phone'],
            'description' => $validated['description'] ?? null,
            'social_media' => array_filter([
                'instagram' => $validated['instagram'] ?? null,
                'website' => $validated['website'] ?? null,
                'linkedin' => $validated['linkedin'] ?? null,
            ]),
        ];

        if ($request->hasFile('logo')) {
            if ($organizer->logo && Storage::disk('public')->exists($organizer->logo)) {
                Storage::disk('public')->delete($organizer->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $organizer->update($data);

        return back()->with('success', 'Profil organisasi berhasil diperbarui.');
    }
}