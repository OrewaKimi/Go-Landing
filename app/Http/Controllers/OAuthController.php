<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $this->findOrCreateUser($user, 'google');
            return redirect()->route('home');
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login dengan Google');
        }
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $user = Socialite::driver('facebook')->user();
            $this->findOrCreateUser($user, 'facebook');
            return redirect()->route('home');
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login dengan Facebook');
        }
    }

    private function findOrCreateUser($socialiteUser, $provider)
    {
        $user = User::where($provider . '_id', $socialiteUser->id)->first();

        if (!$user) {
            $user = User::where('email', $socialiteUser->email)->first();

            if ($user) {
                $user->update([
                    $provider . '_id' => $socialiteUser->id,
                    'provider_avatar' => $socialiteUser->avatar,
                ]);
            } else {
                $user = User::create([
                    'name' => $socialiteUser->name,
                    'email' => $socialiteUser->email,
                    $provider . '_id' => $socialiteUser->id,
                    'provider_avatar' => $socialiteUser->avatar,
                    'role' => 'pembeli',
                    'email_verified_at' => now(),
                    'password' => bcrypt(Str::random(24)),
                ]);
            }
        }

        Auth::login($user, true);
        return $user;
    }
}
