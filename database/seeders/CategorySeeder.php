<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const FITNESS_SLUG = 'fitness-health-gear';

    public const AI_GADGETS_SLUG = 'ai-gadgets-phone-accessories';

    /**
     * Post slug => category slug, for reviews that used to sit in the wrong category.
     *
     * @var array<string, string>
     */
    public const POST_CATEGORIES = [
        'gorilla-wear-review-gym-clothing-sizing-shipping-returns' => self::FITNESS_SLUG,
        'memomind-one-review-ai-glasses-no-camera' => self::AI_GADGETS_SLUG,
        'qi2-2-25w-wireless-charging-news-belkin-anker-ugreen-launch' => self::AI_GADGETS_SLUG,
    ];

    /**
     * Rebuild the category structure and move misplaced reviews.
     *
     * Idempotent and safe on production: `php artisan db:seed --class=CategorySeeder`. It never deletes posts or categories.
     */
    public function run(): void
    {
        foreach (Category::LEGACY_SLUGS as $legacySlug => $currentSlug) {
            $this->renameLegacyCategory($legacySlug, $currentSlug);
        }

        foreach (self::definitions() as $slug => $definition) {
            Category::updateOrCreate(['slug' => $slug], $definition);
        }

        $categoryIds = Category::pluck('id', 'slug');

        foreach (self::POST_CATEGORIES as $postSlug => $categorySlug) {
            // toBase() leaves updated_at alone, so moving a review does not change its "modified" date.
            Post::where('slug', $postSlug)->toBase()->update(['category_id' => $categoryIds[$categorySlug]]);
        }
    }

    /**
     * Get a category for another seeder, creating it from the shared definition when it is missing.
     */
    public static function ensure(string $slug): Category
    {
        return Category::firstOrCreate(['slug' => $slug], self::definitions()[$slug]);
    }

    /**
     * Rename the old category in place. If both exist, move the posts and hide the old one.
     */
    protected function renameLegacyCategory(string $legacySlug, string $currentSlug): void
    {
        $legacyCategory = Category::where('slug', $legacySlug)->first();

        if ($legacyCategory === null) {
            return;
        }

        $currentCategory = Category::where('slug', $currentSlug)->first();

        if ($currentCategory === null) {
            $legacyCategory->update(['slug' => $currentSlug]);

            return;
        }

        $legacyCategory->posts()->toBase()->update(['category_id' => $currentCategory->id]);
        $legacyCategory->update(['is_active' => false]);
    }

    /**
     * The single source for category names, SEO titles, descriptions, and intros.
     *
     * @return array<string, array{name: string, description: string, meta_title: string, intro: string, order: int, is_active: bool}>
     */
    public static function definitions(): array
    {
        return [
            'audio-headphones' => [
                'name' => 'Headphones & Audio',
                'description' => 'Reviews of noise-cancelling, open-ear, and focus-tracking headphones, compared by comfort, battery life, features, and price.',
                'meta_title' => 'Headphone Reviews: Noise-Cancelling & Open-Ear',
                'intro' => 'Start with where you will wear them. Over-ear noise-cancelling headphones suit flights and offices. Open-ear headphones leave your ears uncovered, so you can hear traffic on a run. Our reviews list the key specs, the price when we checked it, and who should skip each pair.',
                'order' => 1,
                'is_active' => true,
            ],
            self::AI_GADGETS_SLUG => [
                'name' => 'AI Gadgets & Phone Accessories',
                'description' => 'Reviews of AI glasses, AI voice buttons for iPhone, and Qi2 wireless chargers, with subscription costs and compatibility limits.',
                'meta_title' => 'AI Gadget Reviews: Glasses & iPhone Accessories',
                'intro' => 'Before you buy an AI gadget, find out whether it works with your phone and which features need a subscription. Many of these devices send audio to the company’s servers, so read the privacy terms too. This section also covers phone accessories such as Qi2 wireless chargers.',
                'order' => 2,
                'is_active' => true,
            ],
            self::FITNESS_SLUG => [
                'name' => 'Fitness & Health Gear',
                'description' => 'Reviews of fitness trackers, smart rings, GPS watches, gym clothing, lifting straps, and supplements, with ongoing costs and return rules.',
                'meta_title' => 'Fitness Reviews: Trackers, Gymwear, Supplements',
                'intro' => 'This section covers trackers, gym clothing, lifting gear, and supplements. For a tracker, check the membership fee, because some features stop without one. For gym clothing, measure yourself and use the brand’s size guide. For a supplement, read the medication warnings and ask your doctor if you take a prescription.',
                'order' => 3,
                'is_active' => true,
            ],
            'smart-home-appliances' => [
                'name' => 'Home Appliances & Pet Care',
                'description' => 'Reviews of robot vacuums, HEPA air purifiers, and cat water fountains, with running costs and the limits to know before you buy.',
                'meta_title' => 'Home Appliance Reviews: Vacuums & Air Purifiers',
                'intro' => 'Replacement filters, bags, and mop pads add to the price of these machines over time. For an air purifier, match the rated room size to your room. For a robot vacuum, think about your floors, rugs, and pets. For a cat fountain, look at how often the filter needs changing and how easy the parts are to wash.',
                'order' => 4,
                'is_active' => true,
            ],
            'kitchen-coffee-gear' => [
                'name' => 'Kitchen & Coffee Gear',
                'description' => 'Reviews of espresso machines and drip coffee makers, compared by features, counter space, and price.',
                'meta_title' => 'Espresso Machine & Coffee Maker Reviews',
                'intro' => 'Decide how much work you want to do each morning. A semi-automatic espresso machine gives you more control and more to clean. A drip machine asks less of you and can fill several cups at once. Measure the space under your cabinets before you order either one.',
                'order' => 5,
                'is_active' => true,
            ],
            'desk-setup-ergonomics' => [
                'name' => 'Desk Setup & Office Gear',
                'description' => 'Reviews of mechanical keyboards, office chairs, monitor light bars, and Thunderbolt docks, compared by specs, fit, and price.',
                'meta_title' => 'Desk Setup Reviews: Keyboards, Chairs & Docks',
                'intro' => 'If you sit for most of the day, start with the chair and check its size options against your height and weight. For a dock, check which Thunderbolt version your laptop supports before you pay for a faster one. Keyboards and monitor lights depend more on desk space and personal taste.',
                'order' => 6,
                'is_active' => true,
            ],
            'edc-travel-gear' => [
                'name' => 'Travel Gear & Cameras',
                'description' => 'Reviews of pocket cameras, power banks, and carry-on backpacks, compared by size, weight, capacity, and airline limits.',
                'meta_title' => 'Travel Gear Reviews: Cameras, Power Banks & Bags',
                'intro' => 'Size and weight decide most travel purchases. In the US, power banks go in your carry-on, and batteries over 100 Wh need airline approval. Bag limits differ between airlines. Our articles list measurements and capacity so you can compare them with your airline’s rules.',
                'order' => 7,
                'is_active' => true,
            ],
            'fashion-apparel-accessories' => [
                'name' => 'Fashion, Wigs & Jewelry',
                'description' => 'Reviews of online stores for prom and bridesmaid dresses, human hair wigs, and silver jewelry, with sizing, shipping, and return rules.',
                'meta_title' => 'Prom Dress, Wig & Jewelry Store Reviews',
                'intro' => 'When you buy clothes, wigs, or jewelry online, check the sizing, the delivery time, and the return policy. Order a made-to-order dress several weeks before the event. Find out who pays return shipping and which items are final sale.',
                'order' => 8,
                'is_active' => true,
            ],
        ];
    }
}
