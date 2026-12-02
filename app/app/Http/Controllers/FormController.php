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
            return back();
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);
        Enquiry::create($data + ['ip' => $request->ip()]);

        return redirect()->route('contact')->with('success', 'Thank you! We received your message and will reply shortly.');
    }

    public function subscribe(Request $request)
    {
        if ($request->filled('website')) {
            return back();
        }
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:160']]);
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])], ['subscribed_at' => now()]);

        return back()->with('subscribed', 'You are subscribed — welcome!');
    }
}
