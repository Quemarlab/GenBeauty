<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Location, Package, PersonRole, ServiceLevel};
use App\Services\{BookingService, Geo, PriceCalculator};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class BookingController extends Controller
{
    public function locations()
    {
        return view('locations', ['locations' => Location::active()->with('media')->get()]);
    }

    public function create(Request $request)
    {
        return view('book', [
            'locations' => Location::active()->with('media')->get()->map->toMap()->values(),
            'packages' => Package::active()->get(),
            'levels' => ServiceLevel::active()->get(),
            'roles' => PersonRole::active()->get(),
            'config' => [
                'feeKigali' => (int) setting('travel.fee_kigali', 5000),
                'feeOutside' => (int) setting('travel.fee_outside', 20000),
                'usdRate' => usd_rate(),
                'discounts' => collect(setting('pricing.group_discounts', []))->map(fn ($d) => ['min' => (int) $d['min_people'], 'percent' => (float) $d['percent']])->values(),
                'preselectPackage' => (int) $request->query('package'),
                'prefill' => auth()->check() ? ['name' => auth()->user()->name, 'email' => auth()->user()->email, 'phone' => auth()->user()->phone] : null,
                'center' => [-1.9441, 30.0619], // Kigali
                'kigali' => setting('geo.kigali_polygon') ?: Geo::KIGALI_DEFAULT,
            ],
        ]);
    }

    /** Live price preview. Same calculator as the real booking, so the numbers always match. */
    public function quote(Request $request, PriceCalculator $calc)
    {
        return response()->json($calc->quote($this->validatePricing($request)));
    }

    /** "Are you in Kigali?" check used by the map the moment a client drops a pin. */
    public function location(Request $request, Geo $geo)
    {
        $d = $request->validate(['lat' => ['required', 'numeric', 'between:-90,90'], 'lng' => ['required', 'numeric', 'between:-180,180']]);
        if (! $geo->inRwanda($d['lat'], $d['lng'])) {
            return response()->json(['in_rwanda' => false, 'in_kigali' => false, 'fee' => null]);
        }
        $in = $geo->inKigali($d['lat'], $d['lng']);

        return response()->json([
            'in_rwanda' => true, 'in_kigali' => $in,
            'fee' => (int) setting($in ? 'travel.fee_kigali' : 'travel.fee_outside', $in ? 5000 : 20000),
        ]);
    }

    public function store(Request $request, BookingService $service)
    {
        if ($request->filled('website')) { // honeypot
            return back();
        }
        $data = $this->validatePricing($request) + $request->validate([
            'kind' => ['required', 'in:booking,request'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email:rfc', 'max:160'],
            'customer_phone' => ['required', 'string', 'min:7', 'max:40'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'event_time' => ['nullable', 'date_format:H:i'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ], ['consent.accepted' => 'Please accept the Privacy Policy to continue.']);
        $booking = $service->create($data, $request->ip(), $request->user()?->id);

        // Signed URL: only the person who just booked (or someone they share the link with) can open the summary.
        $url = URL::signedRoute('book.thanks', ['reference' => $booking->reference]);

        return $request->expectsJson() ? response()->json(['redirect' => $url]) : redirect($url);
    }

    public function thanks(string $reference)
    {
        return view('book-thanks', ['booking' => Booking::where('reference', $reference)->with(['location', 'package'])->firstOrFail()]);
    }

    private function validatePricing(Request $request): array
    {
        return $request->validate([
            'mode' => ['required', 'in:studio,home'],
            'location_id' => ['nullable', 'integer'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'pricing_type' => ['required', 'in:package,custom'],
            'package_id' => ['nullable', 'integer'],
            'people_count' => ['nullable', 'integer', 'min:1', 'max:30'],
            'people' => ['nullable', 'array', 'max:30'],
            'people.*.role_id' => ['required_with:people', 'integer'],
            'people.*.level_id' => ['required_with:people', 'integer'],
        ]);
    }
}
