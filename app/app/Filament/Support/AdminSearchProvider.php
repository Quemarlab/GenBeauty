<?php

namespace App\Filament\Support;

use Filament\Facades\Filament;
use Filament\GlobalSearch\GlobalSearchResult;
use Filament\GlobalSearch\GlobalSearchResults;
use Filament\GlobalSearch\Providers\DefaultGlobalSearchProvider;

/**
 * One search box for the whole admin:
 *   1. "Go to" — every screen the signed-in person is allowed to open (so "pay", "email", "map" find the right page)
 *   2. then the usual record results (bookings by reference / client / phone, enquiries, services, posts, staff…).
 * Role rules still apply: Filament only offers screens and records the user can access.
 */
class AdminSearchProvider extends DefaultGlobalSearchProvider
{
    /** Extra words people actually type → the screen label they mean. */
    private const SYNONYMS = [
        'Bookings' => 'appointments reservations orders payments pay cashier assign artist quote request calendar',
        'Enquiries' => 'messages contact inbox leads questions',
        'Subscribers' => 'newsletter emails mailing list',
        'Site settings' => 'settings logo colour color theme email smtp google login sign-in maps tiles travel fee currency usd rate discount contact social analytics home hero faq',
        'Staff accounts' => 'users team artists accountant cashier manager roles passwords people',
        'Locations' => 'shops sites map address places studios',
        'Packages' => 'prices pricing bundles deals',
        'Service Levels' => 'basic advanced ceremony pricing custom',
        'Person Roles' => 'bride bridesmaid guest multiplier custom pricing',
        'Posts' => 'blog articles journal write news',
        'Post Categories' => 'blog tags topics',
        'Gallery Items' => 'photos pictures images portfolio upload before after',
        'Albums' => 'gallery collections',
        'Pages' => 'privacy terms about policy content faq',
        'Testimonials' => 'reviews quotes feedback',
        'Artists' => 'team profiles staff bios',
        'Services' => 'offer menu make-up prices',
    ];

    public function getResults(string $query): ?GlobalSearchResults
    {
        $builder = GlobalSearchResults::make();
        $needle = mb_strtolower(trim($query));
        $terms = array_values(array_filter(preg_split('/\s+/', $needle)));

        $screens = [];
        foreach (Filament::getNavigation() as $group) {
            foreach ($group->getItems() as $item) {
                $label = (string) $item->getLabel();
                $hay = mb_strtolower($label.' '.($group->getLabel() ?? '').' '.(self::SYNONYMS[$label] ?? ''));
                $ok = $terms !== [];
                foreach ($terms as $t) {
                    $ok = $ok && str_contains($hay, $t);
                }
                if ($ok) {
                    $screens[] = new GlobalSearchResult($label, (string) $item->getUrl(), array_filter(['Section' => $group->getLabel()]));
                }
            }
        }
        if ($screens) {
            $builder->category('Go to', array_slice($screens, 0, 6));
        }

        // …then records, exactly as Filament normally finds them.
        foreach (parent::getResults($query)?->getCategories() ?? [] as $name => $results) {
            $builder->category($name, $results);
        }

        return $builder;
    }
}
