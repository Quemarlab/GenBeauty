<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordController extends Controller
{
    public function request()
    {
        return view('auth.forgot');
    }

    /** Always answers the same way, so nobody can use this form to discover who has an account. */
    public function email(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return $this->respond($request, 'If an account exists for that email, a reset link is on its way. Please check your inbox.');
    }

    public function reset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'], 'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(10)->letters()->numbers()],
        ]);

        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            // A reset proves the person controls this inbox.
            if (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
                $user->claimGuestBookings();
            }
            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return $request->expectsJson()
                ? response()->json(['message' => 'This reset link is invalid or has expired.', 'errors' => ['email' => ['This reset link is invalid or has expired. Please request a new one.']]], 422)
                : back()->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
        }

        Auth::logout();

        return $this->respond($request, 'Password updated. You can now sign in.', route('login'));
    }
}
