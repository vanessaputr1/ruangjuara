<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class OrganizerAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.organizer-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'official_email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'official_email.required' => 'Email resmi instansi wajib diisi.',
            'official_email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('organizer')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('organizer.dashboard'))
                ->with('success', 'Berhasil masuk ke Portal Penyelenggara.');
        }

        return back()
            ->withInput($request->only('official_email', 'remember'))
            ->withErrors(['official_email' => 'Email resmi atau Password salah.']);
    }

    public function showRegisterForm(): View
    {
        return view('auth.organizer-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:150'],
            'official_email' => ['required', 'string', 'email', 'max:100', 'unique:organizers,official_email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'organization_name.required' => 'Nama instansi/panitia wajib diisi.',
            'official_email.required' => 'Email resmi wajib diisi.',
            'official_email.unique' => 'Email resmi ini sudah terdaftar.',
            'phone.required' => 'Nomor kontak aktif wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $organizer = Organizer::create([
            'organization_name' => $validated['organization_name'],
            'official_email' => $validated['official_email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('organizer')->login($organizer);
        $request->session()->regenerate();

        return redirect()->route('organizer.dashboard')
            ->with('success', 'Registrasi penyelenggara berhasil! Silakan lengkapi profil organisasi Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('organizer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('organizer.login')
            ->with('success', 'Anda telah keluar dari Portal Penyelenggara.');
    }
}