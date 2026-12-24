<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\CategorySeeder;
use Database\Seeders\SpeakOnSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpeakOnReviewTest extends TestCase
{
    use RefreshDatabase;

    private const REF_URL = 'https://www.speakon.app/?im_ref=zzoU0ZWIKxyZUKFSHkyP5RPVUkrTWJ3ma1xhxw0&sharedid=&irpid=8420198&irgwc=1&afsrc=1&utm_medium=impact&utm_source=affiliate&utm_campaign=Nguyen%20Huu%20Khanh_8420198';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-24 12:00:00');
        $this->seed(SpeakOnSeeder::class);
    }

    public function test_seeder_is_idempotent_and_keeps_views_and_clicks(): void
    {
        Post::where('slug', SpeakOnSeeder::POST_SLUG)->update(['views_count' => 12]);
        Deal::where('affiliate_url', self::REF_URL)->update(['clicks_count' => 5]);

        $this->seed(SpeakOnSeeder::class);

        $this->assertSame(1, Post::count());
        $this->assertSame(1, Deal::count());
        $this->assertSame(12, Post::value('views_count'));
        $this->assertSame(5, Deal::value('clicks_count'));
        $this->assertSame(CategorySeeder::AI_GADGETS_SLUG, Post::first()->category->slug);
    }

    public function test_review_uses_the_exact_referral_link_with_affiliate_attributes(): void
    {
        $deal = Deal::firstOrFail();

        $this->assertSame(self::REF_URL, $deal->affiliate_url);

        $this->get(route('posts.show', SpeakOnSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee(route('deals.go', $deal), false)
            ->assertSee('href="'.e(self::REF_URL).'" target="_blank" rel="noopener noreferrer nofollow"', false);

        $this->get(route('deals.go', $deal))->assertRedirect(self::REF_URL);
    }

    public function test_review_page_renders_facts_faq_and_structured_data(): void
    {
        $this->get(route('posts.show', SpeakOnSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee('Research-Based Review')
            ->assertSee('We have not used SpeakON.')
            ->assertSee('SpeakON had an outage this month.')
            ->assertSee('Dec 24, 2026')
            ->assertSee('Quick Answers &amp; Buyer FAQ', false)
            ->assertSee('"@type":"Review"', false)
            ->assertSee('"name":"SpeakON AI Voice Button for iPhone"', false)
            ->assertSee('"price":"99"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_review_is_listed_on_home_sitemap_and_llms_txt(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('SpeakON Review');
        $this->get(route('sitemap'))->assertOk()->assertSee(SpeakOnSeeder::POST_SLUG);
        $this->get(route('llms'))->assertOk()->assertSee('SpeakON Review');
    }
}
