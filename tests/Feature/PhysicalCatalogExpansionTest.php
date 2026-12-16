<?php

namespace Tests\Feature;

use App\Models\Post;
use Database\Seeders\PhysicalCatalogExpansionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhysicalCatalogExpansionTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_five_reviews_and_five_news_with_distinct_staggered_dates(): void
    {
        $this->seed(PhysicalCatalogExpansionSeeder::class);
        // Run twice to verify idempotency
        $this->seed(PhysicalCatalogExpansionSeeder::class);

        $posts = Post::published()->orderBy('published_at')->get();

        $this->assertCount(10, $posts);
        $this->assertSame(5, $posts->where('type', 'review')->count());
        $this->assertSame(5, $posts->where('type', 'news')->count());

        $uniqueDates = $posts->map(fn (Post $post) => $post->published_at?->format('Y-m-d'))->unique()->values();
        $this->assertCount(10, $uniqueDates, 'Every new article must have a unique publication date.');
    }

    public function test_review_page_renders_rich_review_breadcrumb_and_faq_json_ld(): void
    {
        $this->seed(PhysicalCatalogExpansionSeeder::class);

        $response = $this->get(route('posts.show', 'dji-osmo-pocket-3-review-1-inch-cmos-4k-gimbal-camera'));

        $response->assertOk();
        $response->assertSee('DJI Osmo Pocket 3 Review');
        $response->assertSee('1-Inch CMOS');
        $response->assertSee('$519');
        $response->assertSee('Quick Answers &amp; Buyer FAQ', false);
        $response->assertSee('"@type":"Review"', false);
        $response->assertSee('"positiveNotes"', false);
        $response->assertSee('"negativeNotes"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('article:published_time', false);
    }

    public function test_news_page_renders_news_article_and_faq_json_ld(): void
    {
        $this->seed(PhysicalCatalogExpansionSeeder::class);

        $response = $this->get(route('posts.show', 'sony-wh-1000xm6-launch-news-qn3-chip-folding-design-specs'));

        $response->assertOk();
        $response->assertSee('Sony WH-1000XM6 Official Launch Briefing');
        $response->assertSee('QN3 + 12 Mics');
        $response->assertSee('$449.99');
        $response->assertSee('"@type":"NewsArticle"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertDontSee('"@type":"Review"', false);
    }

    public function test_llms_txt_and_sitemap_expose_new_reviews_and_news_for_geo_and_seo(): void
    {
        $this->seed(PhysicalCatalogExpansionSeeder::class);

        $llmsResponse = $this->get(route('llms'));
        $llmsResponse->assertOk();
        $llmsResponse->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $llmsResponse->assertSee('# VerdictTC.com');
        $llmsResponse->assertSee('## Latest Lab Reviews');
        $llmsResponse->assertSee('## Latest Hardware News');
        $llmsResponse->assertSee('Oura Ring 4 Review');
        $llmsResponse->assertSee('Roborock Saros Z70 Hits Retail');

        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertOk();
        $sitemapResponse->assertSee('fellow-aiden-precision-coffee-maker-review-specs-guide');
        $sitemapResponse->assertSee('qi2-2-25w-wireless-charging-news-belkin-anker-ugreen-launch');
    }
}
