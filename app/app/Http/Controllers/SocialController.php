<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/** "Continue with Google". Active only when GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET are set in .env. */
class SocialController extends Controller
{
    public static function enabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function redirect()
    {
        abort_unless(self::enabled(), 404);

        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        abort_unless(self::enabled(), 404);

        try {
            $g = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')->withErrors(['email' => 'Google sign-in was cancelled or expired. Please try again.']);
        }

        $email = strtolower((string) $g->getEmail());
        $verified = (bool) ($g->user['email_verified'] ?? $g->user['verified_email'] ?? false);
        if (! $email || ! $verified) {
            return redirect()->route('login')->withErrors(['email' => 'Your Google email is not verified, so we cannot use it to sign you in.']);
        }

        $user = User::where('google_id', $g->getId())->first() ?? User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $g->getName() ?: Str($email)->before('@'), 'email' => $email, 'google_id' => $g->getId(),
                'avatar' => $g->getAvatar(), 'email_verified_at' => now(), 'consent_at' => now(),
            ]);
        } else {
            // Linking Google to an existing account. If that account's email was never verified, someone else may have
            // pre-registered it with a password they know — wipe it so only the Google owner can get in.
            $updates = ['google_id' => $user->google_id ?: $g->getId(), 'avatar' => $user->avatar ?: $g->getAvatar()];
            if (! $user->email_verified_at) {
                $updates['password'] = null;
                $updates['email_verified_at'] = now();
            }
            $user->forceFill($updates)->save();
        }

        $user->claimGuestBookings();
        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->to($user->isStaff() ? url('/admin') : session()->pull('url.intended', route('account')));
    }
}
