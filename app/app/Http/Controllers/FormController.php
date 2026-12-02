<?php

namespace App\Http\Controllers;

use App\Models\{Enquiry, Service, Subscriber};
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function contact()
    {
        return view('contact', ['services' => Service::active()->get(['name'])]);
    }

    public function sendEnquiry(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field, humans never see it.
        if ($request->filled('website')) {
            return $this->respond($request, 'Thank you!');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
        ], ['consent.accepted' => 'Please accept the Privacy Policy so we can reply to you.']);
        unset($data['consent']);
        Enquiry::create($data + ['ip' => $request->ip(), 'consent_at' => now(), 'consent_version' => config('genbeauty.privacy_version')]);

        return $this->respond($request, 'Thank you! We received your message and will reply shortly.', route('contact'));
    }

    public function subscribe(Request $request)
    {
        if ($request->filled('website')) {
            return $this->respond($request, 'You are subscribed — welcome!');
        }
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:160']]);
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])], ['subscribed_at' => now(), 'consent_at' => now(), 'consent_version' => config('genbeauty.privacy_version')]);

        return $this->respond($request, 'You are subscribed — welcome!');
    }
}
