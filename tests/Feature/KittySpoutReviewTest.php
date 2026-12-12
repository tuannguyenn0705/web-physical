<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\KittySpoutSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KittySpoutReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_kittyspout_review_is_featured_at_top_of_homepage_and_links_referral_deal(): void
    {
        $this->seed(KittySpoutSeeder::class);

        $post = Post::where('slug', 'kittyspout-cat-water-fountain-review-cyber-monday-deals-discount')->firstOrFail();
        $deal = Deal::where('affiliate_url', 'https://www.kittyspout.com/discount/KHANH26782')->firstOrFail();

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee($post->title);
        $homeResponse->assertSee('304 Stainless Steel');
        $homeResponse->assertSee('$44.95');
        $homeResponse->assertSee(route('deals.go', $deal));

        $reviewResponse = $this->get(route('posts.show', $post->slug));
        $reviewResponse->assertOk();
        $reviewResponse->assertSee('KHANH26782');
        $reviewResponse->assertSee('https://www.kittyspout.com/discount/KHANH26782');
        $reviewResponse->assertSee('VIP Value Bundle');
        $reviewResponse->assertSee('Hydration &amp; Playtime Value Bundle', false);
        $reviewResponse->assertSee('Big Cat Family Bundle');
        $reviewResponse->assertSee('Wireless Fountain 2.0');
        $reviewResponse->assertSee('/images/reviews/kittyspout/kittyspout-unboxing-box.jpg');
        $reviewResponse->assertSee('/images/reviews/kittyspout/kittyspout-lilac-running.jpg');
        $reviewResponse->assertSee('/images/reviews/kittyspout/kittyspout-cat-drinking-real.jpg');
        $reviewResponse->assertSee('Nov 15, 2026');
        $reviewResponse->assertSee('application/ld+json');
    }

    public function test_kittyspout_deal_redirects_to_referral_url(): void
    {
        $this->seed(KittySpoutSeeder::class);

        $deal = Deal::where('coupon_code', 'KHANH26782')->firstOrFail();

        $response = $this->get(route('deals.go', $deal));
        $response->assertRedirect('https://www.kittyspout.com/discount/KHANH26782');
    }
}
