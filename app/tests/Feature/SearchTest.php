<?php

namespace Tests\Feature;

use App\Filament\Support\AdminSearchProvider;
use App\Models\{Post, Service, User};
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function search(string $q): array
    {
        return $this->getJson('/search?q='.urlencode($q))->assertOk()->json();
    }

    private function labels(array $res): array
    {
        return array_column($res['groups'], 'label');
    }

    public function test_finds_services_packages_and_gallery_by_keyword(): void
    {
        $res = $this->search('bridal');
        $this->assertContains('Services', $this->labels($res));
        $this->assertContains('Packages', $this->labels($res));
        $this->assertGreaterThan(3, $res['total']);
        $titles = collect($res['groups'])->flatMap(fn ($g) => collect($g['items'])->pluck('title'));
        $this->assertTrue($titles->contains('Bridal Make-up'));
        $this->assertTrue($titles->contains('Bridal Signature'));
    }

    public function test_multiple_words_narrow_the_results(): void
    {
        $one = $this->search('bridal')['total'];
        $two = $this->search('bridal signature')['total'];
        $this->assertGreaterThan(0, $two);
        $this->assertLessThan($one, $two);
    }

    public function test_quick_links_come_first_and_match_keywords(): void
    {
        $res = $this->search('prices');
        $this->assertSame('Go to', $res['groups'][0]['label']);
        $this->assertStringEndsWith('/services', $res['groups'][0]['items'][0]['url']);
        $this->assertStringContainsString('/contact', collect($this->search('whatsapp')['groups'][0]['items'])->pluck('url')->implode(' '));
        $this->assertStringContainsString('/login', collect($this->search('sign in')['groups'][0]['items'])->pluck('url')->implode(' '));
    }

    public function test_only_public_content_is_searchable(): void
    {
        Service::create(['name' => 'Secret Hidden Service', 'is_active' => false]);
        Post::create(['title' => 'Unpublished Secret Draft', 'content' => '<p>x</p>', 'status' => 'draft']);
        Post::create(['title' => 'Scheduled Secret Future Post', 'content' => '<p>x</p>', 'status' => 'published', 'published_at' => now()->addWeek()]);

        $this->assertSame(0, $this->search('secret')['total']);
        $this->assertSame(0, $this->search('Hidden')['total']);
    }

    public function test_short_query_returns_suggestions_and_nonsense_returns_nothing(): void
    {
        $s = $this->search('');
        $this->assertContains('Popular', $this->labels($s));
        $this->assertSame(0, $this->search('zzzqqxx')['total']);
    }

    public function test_like_wildcards_are_treated_as_plain_text(): void
    {
        $this->assertSame(0, $this->search('%%')['total']);       // would match everything if "%" were a wildcard
        $this->assertSame(0, $this->search('_____')['total']);
        $this->assertSame(0, $this->search("bridal' OR 1=1 --")['total']);
    }

    public function test_html_results_page_works_without_javascript(): void
    {
        $this->get('/search?q=bridal')->assertOk()->assertSee('Bridal Make-up')->assertSee('Packages');
        $this->get('/search?q=zzzqqxx')->assertOk()->assertSee('Nothing found');
        $this->get('/search')->assertOk()->assertSee('Popular');
    }

    public function test_site_layout_has_search_and_phone_bottom_navigation(): void
    {
        $html = $this->get('/services')->assertOk()->getContent();
        $this->assertStringContainsString('x-data="siteSearch', $html);
        $this->assertStringContainsString('aria-controls="more-sheet"', $html);   // the ⋯ button
        $this->assertStringContainsString('aria-label="Book now"', $html);
        $this->assertStringNotContainsString('aria-label="Menu"', $html);          // old hamburger is gone

        // sign-in screens are full-screen standalone: no site chrome
        $this->assertStringNotContainsString('more-sheet', $this->get('/login')->getContent());
    }

    /* ---------------------------------------------- admin */
    private function adminResults(User $u, string $q): array
    {
        $this->actingAs($u);
        Filament::setCurrentPanel('admin');
        Filament::auth()->setUser($u);

        return (new AdminSearchProvider())->getResults($q)->getCategories()->map(fn ($r) => collect($r)->map(fn ($x) => (string) $x->title)->all())->all();
    }

    public function test_admin_search_jumps_to_screens_by_synonym(): void
    {
        $m = User::factory()->create();
        $m->assignRole('manager');
        $r = $this->adminResults($m, 'payments');
        $this->assertContains('Bookings', $r['Go to']);
        $this->assertContains('Site settings', $this->adminResults($m, 'google login')['Go to']);
        $this->assertContains('Staff accounts', $this->adminResults($m, 'cashier')['Go to']);
    }

    public function test_admin_search_respects_roles(): void
    {
        $artist = User::factory()->create();
        $artist->assignRole('artist');
        $r = $this->adminResults($artist, 'accounts');
        $this->assertArrayNotHasKey('Go to', $r);                                   // artists cannot open Staff accounts → not offered
        $this->assertContains('Bookings', $this->adminResults($artist, 'bookings')['Go to']);
    }

    public function test_admin_search_finds_records(): void
    {
        $m = User::factory()->create(['name' => 'Chloe Findable']);
        $m->assignRole('manager');
        $r = $this->adminResults($m, 'Findable');
        $this->assertContains('Chloe Findable', collect($r)->flatten()->all());
        $this->assertContains('Bridal Make-up', collect($this->adminResults($m, 'bridal'))->flatten()->all());
    }

    public function test_admin_has_phone_bottom_bar(): void
    {
        $m = User::factory()->create();
        $m->assignRole('manager');
        $this->actingAs($m)->get('/admin')->assertOk()->assertSee('gbm-bar', false)->assertSee('gbm-sheet', false)->assertSee('Powered by Devs Team of', false);
    }
}
