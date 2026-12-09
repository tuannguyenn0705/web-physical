<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\HumeHealthSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HumeHealthReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_humehealth_review_renders_promo_notification_card_banners_and_referral_links(): void
    {
        $this->seed(HumeHealthSeeder::class);

        $post = Post::where('slug', 'humehealth-review-hume-band-2-0-body-pod-holiday-sale-deals')->firstOrFail();
        $deal = Deal::where('affiliate_url', 'https://www.humehealth.com/CHI58079')->firstOrFail();

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee($post->title);
        $homeResponse->assertSee('8-Freq BIA &amp; IP68 Band', false);
        $homeResponse->assertSee('$209');
        $homeResponse->assertSee(route('deals.go', $deal));

        $reviewResponse = $this->get(route('posts.show', $post->slug));
        $reviewResponse->assertOk();
        $reviewResponse->assertSee('https://www.humehealth.com/CHI58079');
        $reviewResponse->assertSee('holiday-banner-band.webp');
        $reviewResponse->assertSee('HumeHealth Holiday Sale (50% OFF)');
        $reviewResponse->assertSee('Hume Holiday Bundle');
        $reviewResponse->assertSee('Hume Band 2.0');
        $reviewResponse->assertSee('Hume Pod 2.0');
        $reviewResponse->assertSee('$399');
        $reviewResponse->assertSee('application/ld+json');
    }

    public function test_humehealth_deal_redirects_to_referral_url(): void
    {
        $this->seed(HumeHealthSeeder::class);

        $deal = Deal::where('affiliate_url', 'https://www.humehealth.com/CHI58079')->firstOrFail();

        $response = $this->get(route('deals.go', $deal));
        $response->assertRedirect('https://www.humehealth.com/CHI58079');
    }
}
