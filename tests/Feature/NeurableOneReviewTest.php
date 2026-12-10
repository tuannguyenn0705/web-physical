<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use Database\Seeders\NeurableOneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NeurableOneReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_neurable_one_review_renders_specs_images_and_referral_links(): void
    {
        $this->seed(NeurableOneSeeder::class);

        $post = Post::where('slug', 'neurable-one-review-12-channel-eeg-beryllium-anc-headphones')->firstOrFail();
        $deal = Deal::where('affiliate_url', 'https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com')->firstOrFail();

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee($post->title);
        $homeResponse->assertSee('12-Ch EEG &amp; Beryllium', false);
        $homeResponse->assertSee('$499');
        $homeResponse->assertSee(route('deals.go', $deal));

        $reviewResponse = $this->get(route('posts.show', $post->slug));
        $reviewResponse->assertOk();
        $reviewResponse->assertSee('https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com', false);
        $reviewResponse->assertSee('12 EEG Sensors');
        $reviewResponse->assertSee('40 mm Beryllium');
        $reviewResponse->assertSee('345 g');
        $reviewResponse->assertSee('Headphones_floating_with_eeg_text.jpg');
        $reviewResponse->assertSee('"@context":"https://schema.org"', false);
    }

    public function test_neurable_one_deal_redirects_to_referral_url(): void
    {
        $this->seed(NeurableOneSeeder::class);

        $deal = Deal::where('affiliate_url', 'https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com')->firstOrFail();

        $response = $this->get(route('deals.go', $deal));
        $response->assertRedirect('https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com');
    }
}
