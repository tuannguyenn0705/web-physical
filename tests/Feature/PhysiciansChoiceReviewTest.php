<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\PhysiciansChoiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhysiciansChoiceReviewTest extends TestCase
{
    use RefreshDatabase;

    private const REF_URL = 'https://www.physicianschoice.com/NGUYN63732';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-25 12:00:00');
        $this->seed(PhysiciansChoiceSeeder::class);
    }

    public function test_seeder_is_idempotent_and_keeps_views_and_clicks(): void
    {
        Post::where('slug', PhysiciansChoiceSeeder::POST_SLUG)->update(['views_count' => 12]);
        Deal::where('affiliate_url', self::REF_URL)->update(['clicks_count' => 5]);

        $this->seed(PhysiciansChoiceSeeder::class);

        $this->assertSame(1, Post::count());
        $this->assertSame(1, Deal::count());
        $this->assertSame(12, Post::value('views_count'));
        $this->assertSame(5, Deal::value('clicks_count'));
    }

    public function test_review_uses_the_exact_referral_link_with_affiliate_attributes(): void
    {
        $deal = Deal::firstOrFail();

        $this->assertSame(self::REF_URL, $deal->affiliate_url);
        $this->assertNull($deal->coupon_code);

        $this->get(route('posts.show', PhysiciansChoiceSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee(route('deals.go', $deal), false)
            ->assertSee('href="'.self::REF_URL.'" target="_blank" rel="noopener noreferrer nofollow"', false);

        $this->get(route('deals.go', $deal))->assertRedirect(self::REF_URL);
    }

    public function test_review_page_renders_facts_faq_and_structured_data(): void
    {
        $this->get(route('posts.show', PhysiciansChoiceSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee('Research-Based Review')
            ->assertSee('We have not taken this supplement.')
            ->assertSee('Dec 25, 2026')
            ->assertSee('Quick Answers &amp; Buyer FAQ', false)
            ->assertSee('"@type":"Review"', false)
            ->assertSee('"name":"Physician’s Choice 60 Billion Probiotic"', false)
            ->assertSee('"price":"29.97"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_review_shows_evidence_limits_and_health_warnings(): void
    {
        $this->get(route('posts.show', PhysiciansChoiceSeeder::POST_SLUG))
            ->assertOk()
            ->assertSee('4 of 10')
            ->assertSee('Ask a doctor first if you are seriously ill or have a weakened immune system.')
            ->assertSee('We found no published trial of the finished product.')
            ->assertSee('The FDA does not approve supplements before they go on sale.')
            ->assertSee('Federal Trade Commission sent the company a warning letter');
    }

    public function test_review_is_listed_on_home_sitemap_and_llms_txt(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Physician’s Choice 60 Billion Probiotic Review');
        $this->get(route('sitemap'))->assertOk()->assertSee(PhysiciansChoiceSeeder::POST_SLUG);
        $this->get(route('llms'))->assertOk()->assertSee('Physician’s Choice 60 Billion Probiotic Review');
    }
}
