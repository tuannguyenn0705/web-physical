<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FashionNicheSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FashionNicheReviewTest extends TestCase
{
    use RefreshDatabase;

    private const REVIEW_SLUGS = [
        'gorilla-wear-review-gym-clothing-sizing-shipping-returns',
        'berylove-review-prom-bridesmaid-dresses-legit-shipping-returns',
        'unice-bye-bye-knots-glueless-wig-review-7x5-lace-human-hair',
        'danbury-mint-review-sterling-silver-jewelry-installments-returns',
    ];

    public function test_seeder_is_idempotent_and_creates_category_deals_and_reviews_with_unique_dates(): void
    {
        $this->seed(FashionNicheSeeder::class);
        $this->seed(FashionNicheSeeder::class);

        $category = Category::where('slug', FashionNicheSeeder::CATEGORY_SLUG)->firstOrFail();
        $this->assertTrue($category->is_active);
        $this->assertSame('Fashion, Wigs & Jewelry', $category->name);

        $posts = Post::published()->whereIn('slug', self::REVIEW_SLUGS)->get();
        $this->assertCount(4, $posts);
        $this->assertTrue($posts->every(fn (Post $post): bool => $post->type === 'review'));
        $this->assertSame(3, $category->posts()->count());
        $this->assertSame(CategorySeeder::FITNESS_SLUG, $posts->firstWhere('slug', self::REVIEW_SLUGS[0])->category->slug);
        $this->assertCount(4, $posts->map(fn (Post $post) => $post->published_at->toDateString())->unique());

        $this->assertSame(4, Deal::count());
        $this->assertSame(1, User::count());
    }

    public function test_reseeding_keeps_real_view_counts(): void
    {
        $this->seed(FashionNicheSeeder::class);
        Post::where('slug', self::REVIEW_SLUGS[0])->update(['views_count' => 321]);

        $this->seed(FashionNicheSeeder::class);

        $this->assertSame(321, Post::where('slug', self::REVIEW_SLUGS[0])->value('views_count'));
    }

    public function test_each_review_matches_its_own_referral_deal(): void
    {
        $this->seed(FashionNicheSeeder::class);

        $expectedDomains = [
            self::REVIEW_SLUGS[0] => 'gorillawear.com',
            self::REVIEW_SLUGS[1] => 'berylove.com',
            self::REVIEW_SLUGS[2] => 'unice.com',
            self::REVIEW_SLUGS[3] => 'danburymint.com',
        ];

        foreach ($expectedDomains as $slug => $domain) {
            $deal = Deal::all()->first(
                fn (Deal $deal): bool => str_contains(strtolower($deal->affiliate_url), Post::where('slug', $slug)->firstOrFail()->matchingDealKeyword())
            );

            $this->assertNotNull($deal, "No deal matched {$slug}");
            $this->assertStringContainsString($domain, $deal->affiliate_url);

            $this->get(route('posts.show', $slug))
                ->assertOk()
                ->assertSee(route('deals.go', $deal), false)
                ->assertSee('rel="noopener noreferrer nofollow"', false);
        }
    }

    public function test_review_page_renders_research_label_product_schema_and_faq(): void
    {
        $this->seed(FashionNicheSeeder::class);

        $response = $this->get(route('posts.show', self::REVIEW_SLUGS[2]));

        $response->assertOk();
        $response->assertSee('UNice Bye Bye Knots Wig Review');
        $response->assertSee('Research-Based Review');
        $response->assertSee('Quick Answers &amp; Buyer FAQ', false);
        $response->assertSee('"@type":"Review"', false);
        $response->assertSee('"name":"UNice Bye Bye Knots 7x5 Glueless Lace Human Hair Wig"', false);
        $response->assertSee('"positiveNotes"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertDontSee('Hands-On Photo by VerdictTC');
        $response->assertDontSee('After 40+ hours of real-world stress testing');
    }

    public function test_gorilla_wear_offer_uses_euro_currency(): void
    {
        $this->seed(FashionNicheSeeder::class);

        $this->get(route('posts.show', self::REVIEW_SLUGS[0]))
            ->assertOk()
            ->assertSee('"priceCurrency":"EUR"', false)
            ->assertSee('"price":"14.99"', false);
    }

    public function test_category_page_llms_txt_and_sitemap_expose_fashion_reviews(): void
    {
        $this->seed(FashionNicheSeeder::class);

        $this->get(route('categories.show', FashionNicheSeeder::CATEGORY_SLUG))
            ->assertOk()
            ->assertSee('Fashion, Wigs &amp; Jewelry', false)
            ->assertSee('Danbury Mint Review 2026')
            ->assertDontSee('Gorilla Wear Review 2026');

        $this->get(route('llms'))
            ->assertOk()
            ->assertSee('Fashion, Wigs & Jewelry', false)
            ->assertSee('Gorilla Wear Review 2026', false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee('berylove-review-prom-bridesmaid-dresses-legit-shipping-returns')
            ->assertSee('categories/'.FashionNicheSeeder::CATEGORY_SLUG);
    }
}
