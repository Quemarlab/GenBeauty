<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/** "Continue with Google". Active only when GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET are set in .env. */
class SocialController extends Controller
{
    /** Credentials entered in Admin → Site settings → Sign-in win; .env is the fallback. The secret is stored encrypted. */
    public static function credentials(): array
    {
        $secret = null;
        if ($enc = setting('auth.google_client_secret')) {
            try {
                $secret = Crypt::decryptString($enc);
            } catch (Throwable $e) { // APP_KEY changed → treat as not set rather than crash the login page
                $secret = null;
            }
        }

        return [
            'client_id' => setting('auth.google_client_id') ?: config('services.google.client_id'),
            'client_secret' => $secret ?: config('services.google.client_secret'),
        ];
    }

    public static function enabled(): bool
    {
        $c = self::credentials();

        return filled($c['client_id']) && filled($c['client_secret']);
    }

    private function configure(): void
    {
        config(['services.google' => self::credentials() + ['redirect' => route('auth.google.callback')]]);
    }

    public function redirect()
    {
        if (! self::enabled()) {
            return redirect()->route('login')->withErrors(['email' => 'Google sign-in is not available yet. Please continue with your email for now.']);
        }
        $this->configure();

        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        if (! self::enabled()) {
            return redirect()->route('login');
        }
        $this->configure();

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
