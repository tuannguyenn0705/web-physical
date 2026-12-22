<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\MemoMindSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemoMindReviewTest extends TestCase
{
    use RefreshDatabase;

    private const REF_URL = 'https://www.memo-mind.com/en-global?im_ref=zzoU0ZWIKxyZUKFSHkyP5RPVUkrWL%3AT%3Aa1xhxw0&sharedid=&irpid=8420198&irgwc=1&afsrc=1&utm_source=impact&utm_medium=affiliate';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-21 12:00:00');
        $this->seed(MemoMindSeeder::class);
    }

    public function test_seeder_is_idempotent_and_keeps_views(): void
    {
        Post::where('slug', MemoMindSeeder::POST_SLUG)->update(['views_count' => 12]);

        $this->seed(MemoMindSeeder::class);

        $this->assertSame(1, Post::count());
        $this->assertSame(1, Deal::count());
        $this->assertSame(12, Post::where('slug', MemoMindSeeder::POST_SLUG)->value('views_count'));
    }

    public function test_review_uses_the_exact_referral_link_with_affiliate_attributes(): void
    {
        $deal = Deal::firstOrFail();

        $this->assertSame(self::REF_URL, $deal->affiliate_url);

        $this->get(route('posts.show', MemoMindSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee(route('deals.go', $deal), false)
            ->assertSee('href="'.e(self::REF_URL).'" target="_blank" rel="noopener noreferrer nofollow"', false);

        $this->get(route('deals.go', $deal))->assertRedirect(self::REF_URL);
    }

    public function test_review_page_renders_facts_faq_and_structured_data(): void
    {
        $this->get(route('posts.show', MemoMindSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee('Research-Based Review')
            ->assertSee('Dec 16, 2026')
            ->assertSee('"datePublished":"2026-12-16T09:15:00', false)
            ->assertSee('We have not worn these glasses.')
            ->assertSee('MemoMind One vs. Even G2')
            ->assertSee('Quick Answers &amp; Buyer FAQ', false)
            ->assertSee('"@type":"Review"', false)
            ->assertSee('"name":"MemoMind One AI Display Glasses"', false)
            ->assertSee('"price":"499"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_review_is_listed_on_home_sitemap_and_llms_txt(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('MemoMind One Review');
        $this->get(route('sitemap'))->assertOk()->assertSee(MemoMindSeeder::POST_SLUG);
        $this->get(route('llms'))->assertOk()->assertSee('MemoMind One Review');
    }
}
