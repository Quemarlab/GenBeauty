<?php

namespace App\Models;

use App\Mail\BrandedMail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Throwable;

/**
 * One table for everyone. Staff have a role (admin, manager, artist…); customers have none.
 * Customers sign up with email + password or with Google (google_id, no password).
 */
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'google_id', 'avatar', 'consent_at', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token', 'google_id'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'consent_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isStaff(): bool
    {
        return $this->hasAnyRole(config('genbeauty.staff_roles'));
    }

    /** Only staff with a role may enter the admin portal. Customers (and the mobile app) have no role. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isStaff();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: '?';
    }

    /**
     * Attach earlier guest bookings made with this email. ONLY for verified emails — otherwise anyone could register
     * with someone else's address and read their bookings.
     */
    public function claimGuestBookings(): int
    {
        if (! $this->email_verified_at) {
            return 0;
        }

        return Booking::whereNull('user_id')->where('customer_email', strtolower($this->email))->update(['user_id' => $this->id]);
    }

    /* ---- Emails go out after the response (no waiting on SMTP) and use our branded template ---- */

    public function sendEmailVerificationNotification(): void
    {
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute('verification.verify', now()->addDay(), ['id' => $this->getKey(), 'hash' => sha1($this->getEmailForVerification())]);
        $this->queueMail(new BrandedMail(
            subjectLine: 'Please verify your email',
            heading: 'Welcome to '.setting('site.name', 'GenBeauty'),
            lines: ["Hello {$this->name}, thank you for creating an account. Please confirm your email address so we can link your bookings and keep your account safe."],
            actionLabel: 'Verify my email', actionUrl: $url,
            footnote: 'This link expires in 24 hours. If you did not create an account you can ignore this email.',
        ));
    }

    public function sendPasswordResetNotification($token): void
    {
        $url = route('password.reset', ['token' => $token, 'email' => $this->email]);
        $this->queueMail(new BrandedMail(
            subjectLine: 'Reset your password',
            heading: 'Reset your password',
            lines: ["Hello {$this->name}, we received a request to reset your password. Click the button below to choose a new one."],
            actionLabel: 'Choose a new password', actionUrl: $url,
            footnote: 'This link expires in 60 minutes. If you did not ask for this, nothing will change — you can ignore this email.',
        ));
    }

    private function queueMail(BrandedMail $mail): void
    {
        $job = function () use ($mail) {
            try {
                Mail::to($this->email)->send($mail);
            } catch (Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Account email could not be sent', ['error' => $e->getMessage()]);
            }
        };
        app()->runningInConsole() ? $job() : dispatch($job)->afterResponse();
    }
}
