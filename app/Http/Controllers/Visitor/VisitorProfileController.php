<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class VisitorProfileController extends Controller
{
    public function edit(): View
    {
        $visitor = Auth::guard('visitor')->user();
        $reports = Report::with('event')
            ->where('visitor_id', $visitor->id)
            ->latest()
            ->get();

        return view('visitor.profile.edit', compact('visitor', 'reports'));
    }

    public function update(Request $request): RedirectResponse
    {
        $visitor = Auth::guard('visitor')->user();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $data = [
            'full_name' => $validated['full_name'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $visitor->update($data);

        return back()->with('success', 'Profil akun peserta berhasil diperbarui.');
    }
}