<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function profile(): View
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        /** @var User|null */
        $user = Auth::user();
        $user?->update($request->validated());

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function settings(): View
    {
        $user = Auth::user();
        return view('user.settings', compact('user'));
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        /** @var User|null */
        $user = Auth::user();
        $user?->update([
            'password' => Hash::make($request->input('password'))
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }

    public function deleteAccount(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required'],
        ], [
            'password.required' => 'Password wajib diisi untuk konfirmasi penghapusan akun',
        ]);

        /** @var User|null */
        $user = Auth::user();

        if (!Hash::check($request->input('password'), $user?->password ?? '')) {
            return back()->withErrors(['password' => 'Password tidak benar']);
        }

        Auth::logout();
        $user?->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun Anda telah berhasil dihapus');
    }
}