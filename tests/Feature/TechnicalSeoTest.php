<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnicalSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_single_h1_and_website_organization_schema(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"Organization"', false);
        $response->assertSee('"@type":"SearchAction"', false);
        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('Independent Reviews');
        $response->assertDontSee('100% Lab Tested');
        $response->assertDontSee('We buy all retail units independently for hands-on testing');
    }

    public function test_listing_canonical_keeps_type_filter_and_search_results_are_noindexed(): void
    {
        $this->get(route('posts.index', ['type' => 'review', 'utm_source' => 'x']))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('posts.index', ['type' => 'review']).'">', false);

        $this->get(route('posts.index', ['search' => 'headphones']))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_tag_pages_are_noindexed_and_category_pages_have_meta_description(): void
    {
        $category = Category::create([
            'name' => 'Audio & Headphones',
            'slug' => 'audio-headphones',
            'description' => 'Lab-tested wireless headphones.',
            'is_active' => true,
        ]);
        $tag = Tag::create(['name' => 'Sony', 'slug' => 'sony']);

        $this->get(route('categories.show', $category->slug))
            ->assertOk()
            ->assertSee('<meta name="description" content="Lab-tested wireless headphones.">', false);

        $this->get(route('tags.show', $tag->slug))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_generic_posts_without_verified_metadata_do_not_emit_fake_review_ratings(): void
    {
        $post = Post::create([
            'title' => 'Generic Desk Lamp Roundup',
            'slug' => 'generic-desk-lamp-roundup',
            'excerpt' => 'A short roundup.',
            'content' => '<p>Body</p>',
            'user_id' => User::factory()->create()->id,
            'category_id' => Category::create(['name' => 'Desk Setup', 'slug' => 'desk-setup', 'is_active' => true])->id,
            'type' => 'review',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('"@type":"Article"', false)
            ->assertDontSee('"@type":"Review"', false)
            ->assertDontSee('"reviewRating"', false);
    }

    public function test_affiliate_redirect_is_marked_noindex(): void
    {
        $deal = Deal::factory()->create(['affiliate_url' => 'https://example.com/ref']);

        $this->get(route('deals.go', $deal))
            ->assertRedirect('https://example.com/ref')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_robots_txt_blocks_affiliate_redirects_and_search_pages(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /deals/*/go', $robots);
        $this->assertStringContainsString('Disallow: /*?search=', $robots);
        $this->assertStringContainsString('Sitemap: https://verdicttc.com/sitemap.xml', $robots);
    }
}
