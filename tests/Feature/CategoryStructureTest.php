<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\EditorialRefreshSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryStructureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Every review, by the start of its slug, and the category it belongs in.
     */
    private const EXPECTED = [
        'audio-headphones' => ['neurable-one', 'shokz-openrun', 'sony-wh-1000xm5', 'sony-wh-1000xm6'],
        'ai-gadgets-phone-accessories' => ['memomind-one', 'qi2-2-25w', 'speakon-review'],
        'fitness-health-gear' => ['brainmd-review', 'garmin-fenix', 'gorilla-wear', 'humehealth-review', 'oura-ring', 'physicians-choice'],
        'smart-home-appliances' => ['kittyspout-cat', 'roborock-s8', 'roborock-saros', 'the-7-best-hepa'],
        'kitchen-coffee-gear' => ['breville-barista', 'fellow-aiden', 'ninja-luxe'],
        'desk-setup-ergonomics' => ['benq-screenbar', 'herman-miller', 'keychron-q1', 'thunderbolt-5'],
        'edc-travel-gear' => ['anker-prime', 'dji-osmo', 'peak-design'],
        'fashion-apparel-accessories' => ['berylove-review', 'danbury-mint', 'unice-bye'],
    ];

    public function test_full_catalog_puts_every_review_in_the_right_category(): void
    {
        $this->travelTo('2026-12-25 12:00:00');
        User::factory()->create();
        $this->seed(EditorialRefreshSeeder::class);

        foreach (self::EXPECTED as $categorySlug => $postPrefixes) {
            $slugs = Category::where('slug', $categorySlug)->firstOrFail()->posts()->orderBy('slug')->pluck('slug');

            $this->assertCount(count($postPrefixes), $slugs, "Wrong number of reviews in {$categorySlug}: {$slugs->implode(', ')}");

            foreach ($postPrefixes as $index => $prefix) {
                $this->assertStringStartsWith($prefix, $slugs[$index]);
            }
        }

        $this->assertSame(array_sum(array_map('count', self::EXPECTED)), Post::count());
        $this->assertSame(count(self::EXPECTED), Category::count());
    }

    public function test_seeder_renames_the_old_category_and_moves_reviews_without_changing_their_modified_date(): void
    {
        $oldFitness = Category::create(['name' => 'Fitness & Recovery Tech', 'slug' => 'fitness-recovery-tech', 'is_active' => true]);
        $fashion = Category::create(['name' => 'Fashion', 'slug' => 'fashion-apparel-accessories', 'is_active' => true]);
        $ring = $this->createPost('oura-ring-4', $oldFitness);
        $gorilla = $this->createPost('gorilla-wear-review-gym-clothing-sizing-shipping-returns', $fashion);
        DB::table('posts')->update(['updated_at' => '2026-12-03 08:00:00']);

        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertSame(CategorySeeder::FITNESS_SLUG, $oldFitness->fresh()->slug);
        $this->assertSame($oldFitness->id, $ring->fresh()->category_id);
        $this->assertSame($oldFitness->id, $gorilla->fresh()->category_id);
        $this->assertSame('2026-12-03 08:00:00', $gorilla->fresh()->updated_at->toDateTimeString());
        $this->assertSame(count(CategorySeeder::definitions()), Category::count());
    }

    public function test_seeder_merges_the_old_category_when_the_new_one_already_exists(): void
    {
        $oldFitness = Category::create(['name' => 'Old', 'slug' => 'fitness-recovery-tech', 'is_active' => true]);
        $newFitness = CategorySeeder::ensure(CategorySeeder::FITNESS_SLUG);
        $post = $this->createPost('oura-ring-4', $oldFitness);

        $this->seed(CategorySeeder::class);

        $this->assertSame($newFitness->id, $post->fresh()->category_id);
        $this->assertFalse($oldFitness->fresh()->is_active);
    }

    public function test_old_category_url_redirects_permanently(): void
    {
        $this->seed(CategorySeeder::class);

        $this->get('/categories/fitness-recovery-tech')
            ->assertStatus(301)
            ->assertRedirect(route('categories.show', CategorySeeder::FITNESS_SLUG));

        $this->get('/categories/fitness-recovery-tech?page=2')
            ->assertRedirect(route('categories.show', ['slug' => CategorySeeder::FITNESS_SLUG, 'page' => 2]));
    }

    public function test_category_page_has_seo_title_intro_and_structured_data(): void
    {
        $category = CategorySeeder::ensure(CategorySeeder::FITNESS_SLUG);
        CategorySeeder::ensure('kitchen-coffee-gear');
        $this->createPost('oura-ring-4', $category);

        $response = $this->get(route('categories.show', $category->slug))
            ->assertOk()
            ->assertSee('<title>'.e($category->meta_title).' | VerdictTC</title>', false)
            ->assertSee('<link rel="canonical" href="'.route('categories.show', $category->slug).'">', false)
            ->assertSee('What to check before you buy')
            ->assertSee('"@type":"CollectionPage"', false)
            ->assertSee('"@type":"ItemList"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertDontSee('content="noindex, follow"', false);

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_empty_category_is_noindexed_and_left_out_of_the_sitemap(): void
    {
        $category = CategorySeeder::ensure('kitchen-coffee-gear');

        $this->get(route('categories.show', $category->slug))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);

        $this->get(route('sitemap'))->assertOk()->assertDontSee('categories/kitchen-coffee-gear');
    }

    public function test_category_copy_fits_search_result_limits(): void
    {
        $definitions = collect(CategorySeeder::definitions());

        foreach ($definitions as $slug => $definition) {
            $this->assertLessThanOrEqual(60, mb_strlen($definition['meta_title'].' | VerdictTC'), "SEO title too long: {$slug}");
            $this->assertLessThanOrEqual(158, mb_strlen($definition['description']), "Description too long: {$slug}");
        }

        $this->assertCount($definitions->count(), $definitions->pluck('meta_title')->unique());
        $this->assertCount($definitions->count(), $definitions->pluck('description')->unique());
    }

    public function test_renaming_a_category_in_admin_keeps_its_url(): void
    {
        $admin = User::factory()->create(['email' => config('app.admin_email')]);
        $category = CategorySeeder::ensure(CategorySeeder::FITNESS_SLUG);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Fitness',
            'meta_title' => 'Fitness Reviews',
            'intro' => 'New intro.',
            'order' => 3,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame(CategorySeeder::FITNESS_SLUG, $category->slug);
        $this->assertSame('Fitness', $category->name);
        $this->assertSame('Fitness Reviews', $category->meta_title);
        $this->assertSame('New intro.', $category->intro);
    }

    private function createPost(string $slug, Category $category): Post
    {
        return Post::create([
            'title' => $slug,
            'slug' => $slug,
            'excerpt' => 'Excerpt.',
            'content' => '<p>Body</p>',
            'user_id' => User::first()?->id ?? User::factory()->create()->id,
            'category_id' => $category->id,
            'type' => 'review',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
    }
}
