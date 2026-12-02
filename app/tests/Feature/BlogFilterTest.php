<?php

namespace Tests\Feature;

use App\Models\{Post, PostCategory};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        // Filament/Livewire tests elsewhere switch Laravel's GLOBAL pagination view + page resolver and never restore them
        // (each real web request is a fresh process, so visitors are unaffected). Put the stock ones back.
        \Illuminate\Pagination\Paginator::defaultView('pagination::tailwind');
        \Illuminate\Pagination\Paginator::defaultSimpleView('pagination::simple-tailwind');
        \Illuminate\Pagination\Paginator::currentPageResolver(fn ($name = 'page') => (int) request()->input($name, 1));
    }

    public function test_full_page_still_works_for_all_and_category_urls(): void
    {
        $this->get('/blog')->assertOk()->assertSee('x-data="listing', false)->assertSee('5 Skincare Steps', false);
        $cat = PostCategory::where('slug', 'skincare')->first();
        $this->get('/blog/category/skincare')->assertOk()->assertSee('<html', false);
        $this->get('/blog/category/nope')->assertNotFound();
        $this->assertNotNull($cat);
    }

    public function test_partial_returns_only_the_grid_for_the_requested_category(): void
    {
        $all = $this->get('/blog?_partial=1')->assertOk();
        $this->assertStringNotContainsString('<html', $all->getContent());
        $this->assertStringContainsString('card-in', $all->getContent());

        $skin = $this->get('/blog/category/skincare?_partial=1')->assertOk()->getContent();
        $this->assertStringContainsString('5 Skincare Steps', $skin);
        $this->assertStringNotContainsString('Foundation Shade Matching', $skin);   // other categories filtered out
        $this->assertStringNotContainsString('<nav', $skin);                         // no page chrome
    }

    public function test_pagination_links_never_leak_the_partial_flag_and_work_in_place(): void
    {
        $cat = PostCategory::where('slug', 'make-up-tips')->first();
        for ($i = 1; $i <= 12; $i++) {
            Post::create(['post_category_id' => $cat->id, 'title' => "Extra tip number $i", 'content' => '<p>x</p>', 'status' => 'published', 'published_at' => now()->subMinutes($i)]);
        }
        \Illuminate\Pagination\Paginator::currentPageResolver(fn () => 1);
        $page1 = $this->get('/blog/category/make-up-tips?_partial=1')->assertOk()->getContent();
        $this->assertStringContainsString('data-page-links', $page1);
        $this->assertMatchesRegularExpression('/page=2/', $page1);
        $this->assertStringNotContainsString('_partial', $page1);                    // links stay clean, shareable URLs

        \Illuminate\Pagination\Paginator::currentPageResolver(fn () => 2);
        $page2 = $this->get('/blog/category/make-up-tips?_partial=1')->assertOk()->getContent();
        $this->assertStringContainsString('Extra tip number', $page2);
        $this->assertNotSame($page1, $page2);
    }

    public function test_page_titles_with_ampersands_are_not_double_encoded(): void
    {
        $this->get('/blog')->assertSee('<title>Beauty Blog: Make-up Tips &amp; Skincare Advice | GenBeauty</title>', false);
    }

    public function test_partial_responses_are_never_cached_but_normal_pages_may_be(): void
    {
        $this->assertStringNotContainsString('max-age=30', (string) $this->get('/blog?_partial=1')->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=30', (string) $this->get('/blog')->headers->get('Cache-Control'));
    }
}
