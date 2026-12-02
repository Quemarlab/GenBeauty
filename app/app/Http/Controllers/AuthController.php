<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Customer sign-in / sign-up. Staff use /admin/login (Filament). Every action works with AND without JavaScript. */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $key = Str::lower($data['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $s = RateLimiter::availableIn($key);
            throw ValidationException::withMessages(['email' => "Too many attempts. Please try again in {$s} seconds."]);
        }

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'These details do not match our records.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return $this->respond($request, 'Welcome back!', $this->home(Auth::user()));
    }

    public function register(Request $request)
    {
        if ($request->filled('website')) { // honeypot
            return $this->respond($request, 'Done', url('/'));
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
            'consent' => ['accepted'],
        ], ['consent.accepted' => 'Please accept the Privacy Policy and Terms to create an account.', 'email.unique' => 'An account with this email already exists. Try signing in.']);

        $user = User::create([
            'name' => $data['name'], 'email' => strtolower($data['email']), 'phone' => $data['phone'] ?? null,
            'password' => $data['password'], 'consent_at' => now(),
        ]);
        event(new Registered($user)); // → verification email
        Auth::login($user);
        $request->session()->regenerate();

        return $this->respond($request, 'Account created. Welcome!', route('account'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->respond($request, 'You have been signed out.', url('/'));
    }

    /** Staff go to the admin portal; customers return to the page they came from (or their account). */
    private function home(User $user): string
    {
        return $user->isStaff() ? url('/admin') : (string) session()->pull('url.intended', route('account'));
    }
}
