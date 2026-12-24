<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\EditorialRefreshSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialRefreshTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Claims the site cannot support, plus old brand names.
     */
    private const BANNED_PHRASES = [
        'Lab Tested', 'Lab-tested', 'Lab Reviews', 'laboratory team', 'stress-test', 'stress testing',
        'Verified Retail', 'gold standard', 'game-changer', 'Hands-on testing', 'all-time low',
        'SONYXM5DEAL', 'ROBOLAB300', 'VERDICT15', 'ANKERLAB28', 'ERGO25', 'GEARLAB30',
        'Verdict.Lab', 'AI Hub Insider', 'VerdictTC Admin',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_refresh_keeps_publish_dates_views_clicks_and_records(): void
    {
        $post = Post::where('slug', 'like', 'keychron-q1-max%')->firstOrFail();
        $post->update(['views_count' => 777, 'published_at' => '2026-10-10 08:00:00', 'title' => 'Old title']);

        $neurable = Post::where('slug', 'like', 'neurable-one%')->firstOrFail();
        $neurable->update(['views_count' => 55, 'published_at' => '2026-12-10 03:43:22']);

        $deal = Deal::where('affiliate_url', 'like', '%keychron%')->firstOrFail();
        $deal->update(['coupon_code' => 'VERDICT15', 'clicks_count' => 42, 'is_active' => false]);

        $counts = [Post::count(), Deal::count(), User::count()];

        $this->seed(EditorialRefreshSeeder::class);

        $this->assertSame($counts, [Post::count(), Deal::count(), User::count()]);

        $post->refresh();
        $this->assertSame(777, $post->views_count);
        $this->assertSame('2026-10-10 08:00:00', $post->published_at->toDateTimeString());
        $this->assertStringStartsWith('Keychron Q1 Max Review', $post->title);

        $neurable->refresh();
        $this->assertSame(55, $neurable->views_count);
        $this->assertSame('2026-12-10 03:43:22', $neurable->published_at->toDateTimeString());

        $deal->refresh();
        $this->assertNull($deal->coupon_code);
        $this->assertSame(42, $deal->clicks_count);
        $this->assertFalse($deal->is_active);
    }

    public function test_public_pages_do_not_make_unsupported_claims(): void
    {
        $this->travelTo('2026-12-21 12:00:00');

        $urls = [route('home'), route('posts.index'), route('deals.index'), route('llms')];

        foreach (['about-us', 'contact', 'affiliate-disclosure', 'privacy-policy', 'terms-of-service'] as $pageSlug) {
            $urls[] = route('pages.show', $pageSlug);
        }

        foreach (Post::published()->pluck('slug') as $postSlug) {
            $urls[] = route('posts.show', $postSlug);
        }

        foreach ($urls as $url) {
            $response = $this->get($url)->assertOk();

            foreach (self::BANNED_PHRASES as $phrase) {
                $this->assertStringNotContainsStringIgnoringCase($phrase, $response->getContent(), "Found \"{$phrase}\" on {$url}");
            }
        }
    }

    public function test_article_metadata_fits_search_results_and_internal_links_resolve(): void
    {
        $slugs = Post::pluck('slug')->all();

        foreach (Post::all() as $post) {
            $this->assertLessThanOrEqual(160, mb_strlen($post->excerpt), "Description too long: {$post->slug}");
            $this->assertLessThanOrEqual(75, mb_strlen($post->title), "Title too long: {$post->slug}");

            preg_match_all('#href="/posts/([^"]+)"#', $post->content, $matches);

            foreach ($matches[1] as $linkedSlug) {
                $this->assertContains($linkedSlug, $slugs, "Broken internal link in {$post->slug}");
            }
        }
    }

    public function test_article_without_product_data_shows_no_score_or_price(): void
    {
        $response = $this->get(route('posts.show', Post::where('slug', 'like', 'peak-design%')->value('slug')));

        $response->assertOk();
        $response->assertDontSee('Editorial score');
        $response->assertDontSee('"reviewRating"', false);
        $response->assertDontSee('checkout.neurable.com/products', false);
    }

    public function test_older_review_links_to_its_own_deal(): void
    {
        $deal = Deal::where('affiliate_url', 'like', '%keychron%')->firstOrFail();

        $this->get(route('posts.show', Post::where('slug', 'like', 'keychron-q1-max%')->value('slug')))
            ->assertOk()
            ->assertSee(route('deals.go', $deal), false);
    }

    public function test_layout_has_default_social_image_and_fashion_in_navigation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/og-default.png', false)
            ->assertSee(route('categories.show', 'fashion-apparel-accessories'), false);
    }

    public function test_search_term_is_escaped_inside_javascript(): void
    {
        $this->get(route('posts.index', ['search' => "'];alert(1)//"]))
            ->assertOk()
            ->assertDontSee("'];alert(1)//", false);
    }
}
