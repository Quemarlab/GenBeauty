<?php

namespace App\Services;

use App\Mail\BrandedMail;
use App\Models\{Booking, Enquiry, Payment, User};
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

/**
 * Every email and in-app alert the system sends lives here.
 * Same rule as QHuB: a mail failure NEVER breaks the action that triggered it — it is logged and we move on.
 * Emails go out after the HTTP response is sent, so clients never wait on the SMTP server.
 */
class Notices
{
    /** Staff inboxes for alerts: Site settings → Email → "Alerts go to", else every admin & manager. */
    public static function staffEmails(): array
    {
        $configured = collect(preg_split('/[,;\s]+/', (string) setting('mail.notify_to', '')))->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL));
        if ($configured->isNotEmpty()) {
            return $configured->values()->all();
        }

        return User::role(['admin', 'manager'])->pluck('email')->all();
    }

    private static function send(string|array $to, BrandedMail $mail): void
    {
        $to = array_values(array_filter((array) $to));
        if (! $to) {
            return;
        }
        $job = function () use ($to, $mail) {
            try {
                Mail::to($to)->send($mail);
            } catch (Throwable $e) {
                Log::error('Email could not be sent', ['subject' => $mail->subjectLine ?? null, 'error' => $e->getMessage()]);
            }
        };

        // Web requests: send after the response so people never wait on SMTP. Console / jobs / tests: there is no
        // response to wait for, so send right away.
        app()->runningInConsole() ? $job() : dispatch($job)->afterResponse();
    }

    private static function bookingLines(Booking $b): array
    {
        $lines = [
            'Reference' => $b->reference,
            'When' => $b->event_date->format('l, F j, Y').($b->event_time ? ' at '.substr($b->event_time, 0, 5) : ''),
            'Where' => $b->mode === 'home' ? 'We come to you — '.($b->address ?: 'pinned location').($b->in_kigali ? ' (Kigali)' : ' (outside Kigali)') : trim(($b->location?->name ?? '').' — '.$b->address, ' —'),
            'People' => (string) $b->people_count,
            'Service' => $b->package?->name ?? 'Custom price',
            'Total' => rwf($b->total).'  ('.usd_ref($b->total).' reference)',
        ];

        return $lines;
    }

    /** New booking / quote request → customer confirmation + staff alert + in-app bell. */
    public static function bookingCreated(Booking $b): void
    {
        $isRequest = $b->kind === 'request';
        $view = URL::signedRoute('book.thanks', ['reference' => $b->reference]);

        self::send($b->customer_email, new BrandedMail(
            subjectLine: ($isRequest ? 'We received your quote request ' : 'We received your booking ').$b->reference,
            heading: $isRequest ? 'Quote request received' : 'Booking received',
            lines: ["Dear {$b->customer_name}, thank you for choosing ".setting('site.name', 'GenBeauty').'. '.($isRequest ? 'Our team will review your request and reply with a confirmed price.' : 'Our team will confirm your appointment shortly by phone or WhatsApp.')],
            details: self::bookingLines($b),
            actionLabel: 'View your booking', actionUrl: $view,
            footnote: 'Payment is made in Rwandan francs (RWF) on the day, by cash or Mobile Money. The USD amount is shown for reference only.',
        ));

        self::send(self::staffEmails(), new BrandedMail(
            subjectLine: ($isRequest ? 'New quote request ' : 'New booking ').$b->reference.' — '.$b->customer_name,
            heading: $isRequest ? 'New quote request' : 'New booking',
            lines: ["{$b->customer_name} · {$b->customer_phone} · {$b->customer_email}", $b->notes ? 'Notes: '.$b->notes : 'No notes.'],
            details: self::bookingLines($b),
            actionLabel: 'Open in admin', actionUrl: url('/admin/bookings/'.$b->id.'/edit'),
        ));

        $recipients = User::role(['admin', 'manager', 'accountant'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::make()
                ->title(($isRequest ? 'New quote request ' : 'New booking ').$b->reference)
                ->body($b->customer_name.' · '.$b->event_date->format('M j').' · '.rwf($b->total))
                ->icon('heroicon-o-calendar-days')->iconColor('warning')
                ->actions([\Filament\Actions\Action::make('open')->label('Open')->url(url('/admin/bookings/'.$b->id.'/edit'))->markAsRead()])
                ->sendToDatabase($recipients);
        }
    }

    /** Status moved to confirmed / completed / cancelled → tell the customer. */
    public static function bookingStatus(Booking $b): void
    {
        $copy = [
            'confirmed' => ['Your booking is confirmed', 'Great news — your appointment is confirmed. We look forward to seeing you.', 'Confirmed'],
            'completed' => ['Thank you!', 'It was a pleasure making you look and feel beautiful. We would love to see you again.', 'Thank you'],
            'cancelled' => ['Your booking was cancelled', 'Your booking has been cancelled. If this is unexpected, please contact us and we will gladly help.', 'Cancelled'],
        ][$b->status] ?? null;
        if (! $copy) {
            return;
        }
        self::send($b->customer_email, new BrandedMail(
            subjectLine: $copy[0].' — '.$b->reference, heading: $copy[0],
            lines: ["Dear {$b->customer_name},", $copy[1]],
            details: self::bookingLines($b),
            actionLabel: 'View your booking', actionUrl: URL::signedRoute('book.thanks', ['reference' => $b->reference]),
        ));
    }

    /** Cashier recorded money → receipt to customer, bell to managers. */
    public static function paymentReceived(Payment $p): void
    {
        $b = $p->booking()->with('location')->first();
        if (! $b) {
            return;
        }
        self::send($b->customer_email, new BrandedMail(
            subjectLine: 'Payment receipt '.$b->reference, heading: 'Payment received',
            lines: ["Dear {$b->customer_name}, we have received your payment of ".rwf($p->amount).'. Thank you!'],
            details: ['Reference' => $b->reference, 'Amount' => rwf($p->amount), 'Method' => ucfirst($p->method), 'Paid so far' => rwf($b->paid_amount).' of '.rwf($b->total), 'Balance' => rwf($b->balance)],
        ));

        $recipients = User::role(['admin', 'manager'])->where('id', '!=', $p->received_by)->get();
        if ($recipients->isNotEmpty()) {
            Notification::make()->title('Payment recorded '.$b->reference)->body(rwf($p->amount).' · '.ucfirst($p->method).($p->receiver ? ' · by '.$p->receiver->name : ''))
                ->icon('heroicon-o-banknotes')->iconColor('success')->sendToDatabase($recipients);
        }
    }

    /** Contact-form message → auto-reply + staff alert + bell. */
    public static function enquiryCreated(Enquiry $e): void
    {
        self::send($e->email, new BrandedMail(
            subjectLine: 'We received your message', heading: 'Thank you for reaching out',
            lines: ["Dear {$e->name}, your message has reached ".setting('site.name', 'GenBeauty').'. We usually reply within a few hours.', '“'.\Illuminate\Support\Str::limit($e->message, 300).'”'],
        ));
        self::send(self::staffEmails(), new BrandedMail(
            subjectLine: 'New enquiry from '.$e->name, heading: 'New enquiry',
            lines: [$e->message],
            details: ['Name' => $e->name, 'Email' => $e->email, 'Phone' => $e->phone ?: '—', 'Interested in' => $e->service ?: '—'],
            actionLabel: 'Open in admin', actionUrl: url('/admin/enquiries/'.$e->id.'/edit'),
        ));
        $recipients = User::role(['admin', 'manager'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::make()->title('New enquiry from '.$e->name)->body(\Illuminate\Support\Str::limit($e->message, 90))
                ->icon('heroicon-o-inbox')->iconColor('info')
                ->actions([\Filament\Actions\Action::make('open')->label('Open')->url(url('/admin/enquiries/'.$e->id.'/edit'))->markAsRead()])
                ->sendToDatabase($recipients);
        }
    }

    /** Tell an artist they were given a booking. */
    public static function assigned(Booking $b, User $artist): void
    {
        Notification::make()->title('New assignment '.$b->reference)->body($b->customer_name.' · '.$b->event_date->format('D, M j').($b->event_time ? ' '.substr($b->event_time, 0, 5) : ''))
            ->icon('heroicon-o-sparkles')->iconColor('primary')
            ->actions([\Filament\Actions\Action::make('open')->label('Open')->url(url('/admin/bookings/'.$b->id.'/edit'))->markAsRead()])
            ->sendToDatabase($artist);
        self::send($artist->email, new BrandedMail(
            subjectLine: 'New assignment '.$b->reference, heading: 'You have a new booking',
            lines: ["Hello {$artist->name}, a booking has been assigned to you."], details: self::bookingLines($b),
            actionLabel: 'Open booking', actionUrl: url('/admin/bookings/'.$b->id.'/edit'),
        ));
    }

    /** Sends immediately and reports the error — used by the "Send test email" button. */
    public static function test(string $to): ?string
    {
        try {
            Mail::to($to)->send(new BrandedMail(
                subjectLine: 'GenBeauty test email', heading: 'Email is working',
                lines: ['This is a test message from your GenBeauty admin portal. If you can read it, booking confirmations, receipts and alerts will be delivered.'],
                actionLabel: 'Open admin', actionUrl: url('/admin'),
            ));

            return null;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }
}
