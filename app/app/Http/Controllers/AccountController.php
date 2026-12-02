<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $bookings = $user->bookings()->with(['location', 'package'])->orderByDesc('event_date')->get()
            ->each(fn ($b) => $b->view_url = URL::signedRoute('book.thanks', ['reference' => $b->reference]));

        return view('account.index', [
            'user' => $user, 'bookings' => $bookings,
            'upcoming' => $bookings->filter(fn ($b) => $b->event_date->isFuture() || $b->event_date->isToday())->where('status', '!=', 'cancelled'),
            'hasPassword' => filled($user->password),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'phone' => ['nullable', 'string', 'max:40']]);
        $request->user()->update($data);

        return $this->respond($request, 'Profile saved.');
    }

    public function password(Request $request)
    {
        $user = $request->user();
        $rules = ['password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()]];
        if (filled($user->password)) {
            $rules['current_password'] = ['required', 'current_password'];
        }
        $user->update(['password' => $request->validate($rules)['password']]);

        return $this->respond($request, 'Password updated.');
    }

    /** Privacy right: a copy of everything we hold about you, as a download. */
    public function export(Request $request)
    {
        $u = $request->user();
        $data = [
            'exported_at' => now()->toIso8601String(),
            'account' => $u->only(['name', 'email', 'phone', 'created_at', 'email_verified_at', 'consent_at']) + ['signed_in_with_google' => (bool) $u->google_id],
            'bookings' => $u->bookings()->with(['location', 'package'])->get()->map(fn ($b) => [
                'reference' => $b->reference, 'status' => $b->status, 'event_date' => $b->event_date->toDateString(), 'event_time' => $b->event_time,
                'where' => $b->mode === 'home' ? ['we_travel_to' => $b->address, 'lat' => $b->lat, 'lng' => $b->lng] : ['shop' => $b->location?->name],
                'package' => $b->package?->name, 'people' => $b->people_count, 'items' => $b->items, 'total_rwf' => $b->total, 'paid_rwf' => $b->paid_amount,
                'notes' => $b->notes, 'created_at' => $b->created_at,
            ]),
            'enquiries' => $u->email_verified_at ? Enquiry::where('email', $u->email)->get(['name', 'phone', 'service', 'message', 'created_at']) : [],
        ];

        return response()->streamDownload(fn () => print json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'my-genbeauty-data.json', ['Content-Type' => 'application/json']);
    }

    /** Privacy right: delete my account. Bookings stay (we must keep accounting records) but are unlinked from the account. */
    public function destroy(Request $request)
    {
        $user = $request->user();
        abort_if($user->isStaff(), 403, 'Staff accounts are managed by an administrator.');

        $request->validate(['confirm' => ['required', 'in:DELETE']], ['confirm.in' => 'Type DELETE (in capitals) to confirm.']);
        if (filled($user->password) && ! Hash::check((string) $request->input('password'), $user->password)) {
            throw ValidationException::withMessages(['password' => 'Your password is incorrect.']);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $user->delete();

        return $this->respond($request, 'Your account has been deleted.', url('/'));
    }

    /* ---------- email verification (links in the verification email) ---------- */

    public function verifyNotice()
    {
        return redirect()->route('account');
    }

    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill(); // marks verified + fires Verified
        $request->user()->claimGuestBookings();

        return redirect()->route('account')->with('success', 'Email verified — thank you!');
    }

    public function resend(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return $this->respond($request, 'Verification email sent. Please check your inbox.');
    }
}
