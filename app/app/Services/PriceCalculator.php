<?php

namespace App\Services;

use App\Models\{Package, PersonRole, ServiceLevel, Setting};
use Illuminate\Validation\ValidationException;

/**
 * THE single place prices are computed. The website's live quote and the final booking both call this,
 * so the number the client sees is always the number we store — and a tampered browser request can't change it.
 */
class PriceCalculator
{
    public function __construct(private Geo $geo) {}

    /**
     * @param array{pricing_type:string, package_id?:int, people_count?:int, people?:array<array{role_id:int,level_id:int}>,
     *              mode:string, lat?:float|null, lng?:float|null} $in
     */
    public function quote(array $in): array
    {
        $lines = [];
        $subtotal = 0;
        $discount = 0;
        $discountPct = 0;
        $minutes = null;

        if (($in['pricing_type'] ?? null) === 'package') {
            $pkg = Package::active()->find($in['package_id'] ?? 0) ?? throw ValidationException::withMessages(['package_id' => 'Please choose a package.']);
            $people = max($pkg->people_included, min(30, (int) ($in['people_count'] ?? $pkg->people_included)));
            $lines[] = ['label' => $pkg->name, 'detail' => $pkg->people_included.' '.str('person')->plural($pkg->people_included).' included', 'amount' => (int) $pkg->price];
            $subtotal = (int) $pkg->price;
            $minutes = $pkg->duration_minutes;

            $extra = $people - $pkg->people_included;
            if ($extra > 0) {
                if ($pkg->extra_person_price === null) {
                    throw ValidationException::withMessages(['people_count' => 'This package cannot take more than '.$pkg->people_included.' people. Choose custom pricing or contact us.']);
                }
                $amt = $extra * (int) $pkg->extra_person_price;
                $lines[] = ['label' => 'Extra '.str('person')->plural($extra), 'detail' => $extra.' × '.number_format($pkg->extra_person_price), 'amount' => $amt];
                $subtotal += $amt;
            }
        } else {
            $rows = array_values($in['people'] ?? []);
            if (count($rows) < 1 || count($rows) > 30) {
                throw ValidationException::withMessages(['people' => 'Add between 1 and 30 people.']);
            }
            $levels = ServiceLevel::active()->get()->keyBy('id');
            $roles = PersonRole::active()->get()->keyBy('id');
            $people = count($rows);
            $minutes = 0;
            foreach ($rows as $i => $row) {
                $level = $levels[$row['level_id'] ?? 0] ?? throw ValidationException::withMessages(['people' => 'Choose a service level for person '.($i + 1).'.']);
                $role = $roles[$row['role_id'] ?? 0] ?? throw ValidationException::withMessages(['people' => 'Choose who person '.($i + 1).' is.']);
                $amt = (int) round($level->price * $role->multiplier) + (int) $role->surcharge;
                $lines[] = ['label' => $role->name, 'detail' => $level->name, 'amount' => $amt];
                $subtotal += $amt;
                $minutes += (int) $level->duration_minutes;
            }

            // Group discount: highest matching tier wins.
            foreach ((array) Setting::get('pricing.group_discounts', []) as $tier) {
                if ($people >= (int) ($tier['min_people'] ?? 999) && (float) ($tier['percent'] ?? 0) > $discountPct) {
                    $discountPct = (float) $tier['percent'];
                }
            }
            $discount = (int) round($subtotal * $discountPct / 100);
        }

        // Travel (home service only)
        $travel = 0;
        $inKigali = null;
        if (($in['mode'] ?? 'studio') === 'home') {
            $lat = $in['lat'] ?? null;
            $lng = $in['lng'] ?? null;
            if ($lat === null || $lng === null || ! $this->geo->inRwanda((float) $lat, (float) $lng)) {
                throw ValidationException::withMessages(['location' => 'Please pin your location in Rwanda on the map.']);
            }
            $inKigali = $this->geo->inKigali((float) $lat, (float) $lng);
            $travel = (int) Setting::get($inKigali ? 'travel.fee_kigali' : 'travel.fee_outside', $inKigali ? 5000 : 20000);
        }

        $total = max(0, $subtotal - $discount) + $travel;
        $rate = (float) Setting::get('currency.usd_rate', 1450);

        return [
            'lines' => $lines, 'people' => $people, 'subtotal' => $subtotal,
            'discount' => $discount, 'discount_percent' => $discountPct,
            'travel_fee' => $travel, 'in_kigali' => $inKigali,
            'total' => $total, 'usd_rate' => $rate, 'total_usd' => $rate > 0 ? round($total / $rate, 2) : null,
            'duration_minutes' => $minutes,
        ];
    }
}
