<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EditorialRefreshSeeder extends Seeder
{
    /**
     * Rewrite existing public copy in place: categories, older reviews, retail deals, pages, and settings.
     *
     * Safe for production. It never deletes records, and it keeps slugs, publish dates, views, and clicks.
     */
    public function run(): void
    {
        foreach (self::categoryDescriptions() as $slug => $description) {
            Category::where('slug', $slug)->update(['description' => $description]);
        }

        $this->refreshOlderReviews();

        foreach (DealSeeder::retailDeals() as $deal) {
            Deal::where('affiliate_url', $deal['affiliate_url'])->update([
                'title' => $deal['title'],
                'description' => $deal['description'],
                'coupon_code' => $deal['coupon_code'],
                'badge_text' => $deal['badge_text'],
                'sub_badge_text' => $deal['sub_badge_text'],
                'button_text' => $deal['button_text'],
            ]);
        }

        $this->call([
            PageSeeder::class,
            KittySpoutSeeder::class,
            HumeHealthSeeder::class,
            NeurableOneSeeder::class,
            PhysicalCatalogExpansionSeeder::class,
            FashionNicheSeeder::class,
            MemoMindSeeder::class,
            BrainMdSeeder::class,
        ]);

        Setting::set('site_description', 'Product reviews and comparisons with prices, return policies, and the drawbacks to know before you buy.');
    }

    /**
     * Update the older reviews by slug, or create them on a fresh database.
     */
    protected function refreshOlderReviews(): void
    {
        $authorId = User::where('email', (string) config('app.admin_email'))->value('id') ?? User::value('id');
        $categoryIds = Category::pluck('id', 'slug');

        if ($authorId === null) {
            return;
        }

        foreach ($this->olderReviews() as $index => $review) {
            $post = Post::firstOrNew(['slug' => $review['slug']]);
            $categoryId = $categoryIds[$review['category']] ?? null;

            if (! $post->exists) {
                if ($categoryId === null) {
                    continue;
                }

                $post->fill([
                    'category_id' => $categoryId,
                    'user_id' => $authorId,
                    'type' => $review['type'],
                    'status' => 'published',
                    'is_featured' => $index < 4,
                    'published_at' => now()->subDays($index * 2 + 1),
                ]);
            }

            $post->fill([
                'title' => $review['title'],
                'excerpt' => $review['excerpt'],
                'featured_image' => $review['featured_image'],
                'content' => trim($review['content']),
            ])->save();

            $post->tags()->sync(
                collect($review['tags'])->map(fn (string $tagName): int => Tag::firstOrCreate(
                    ['slug' => Str::slug($tagName)],
                    ['name' => $tagName]
                )->id)->all()
            );
        }
    }

    /**
     * @return array<string, string>
     */
    public static function categoryDescriptions(): array
    {
        return [
            'audio-headphones' => 'Reviews of noise-cancelling and open-ear headphones, compared by comfort, battery life, features, and price.',
            'desk-setup-ergonomics' => 'Reviews of keyboards, office chairs, monitor lights, and laptop docks, compared by specs, fit, and price.',
            'smart-home-appliances' => 'Reviews of robot vacuums, air purifiers, and pet fountains, with running costs and the limits to know before you buy.',
            'kitchen-coffee-gear' => 'Reviews of espresso machines and drip coffee makers, compared by features, size, and price.',
            'edc-travel-gear' => 'Reviews of AI glasses, travel cameras, power banks, wireless chargers, and carry-on bags.',
            'fitness-recovery-tech' => 'Reviews of smart rings, fitness bands, body composition scales, and GPS watches, including subscription costs.',
            'fashion-apparel-accessories' => 'Reviews of gym clothing, prom and bridesmaid dresses, human hair wigs, and gift jewelry, with notes on sizing, shipping, and returns.',
        ];
    }

    /**
     * Older reviews rewritten from manufacturer specifications and retail listings (checked December 2026).
     *
     * @return array<int, array{slug: string, category: string, tags: array<int, string>, type: string, title: string, excerpt: string, featured_image: string, content: string}>
     */
    protected function olderReviews(): array
    {
        return [
            [
                'slug' => 'sony-wh-1000xm5-vs-bose-quietcomfort-ultra-60-hour-anc-headphone-lab-shootout',
                'category' => 'audio-headphones',
                'tags' => ['Sony', 'Bose', 'ANC Headphones'],
                'type' => 'review',
                'title' => 'Sony WH-1000XM5 vs. Bose QuietComfort Ultra: Which Should You Buy?',
                'excerpt' => 'The Sony WH-1000XM5 lasts 30 hours and supports LDAC. The Bose QuietComfort Ultra folds and has spatial audio. Here is how to choose between them.',
                'featured_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> Buy the Sony WH-1000XM5 for longer battery life and a lower street price. Buy the Bose QuietComfort Ultra if you want headphones that fold and you like spatial audio. Newer versions of both are out, so only buy these at a discount.</p>
<p>We compared the published specifications and reviews of both. We have not measured their noise cancelling ourselves.</p>
<h2>Specs side by side</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Sony WH-1000XM5</th><th>Bose QuietComfort Ultra</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Launch price</strong></td><td>$399.99</td><td>$429</td></tr>
        <tr><td><strong>Rated battery with noise cancelling</strong></td><td>30 hours</td><td>24 hours, or 18 with Immersive Audio</td></tr>
        <tr><td><strong>Weight</strong></td><td>250 g</td><td>About 254 g</td></tr>
        <tr><td><strong>Folds</strong></td><td>No, the cups only turn flat</td><td>Yes</td></tr>
        <tr><td><strong>High-quality Bluetooth codec</strong></td><td>LDAC</td><td>aptX Adaptive</td></tr>
    </tbody>
</table>
<h2>Noise cancelling and comfort</h2>
<p>Reviewers put the two close together. What Hi-Fi gives Bose a small lead on noise cancelling, and RTINGS prefers Bose for comfort and build. If you wear glasses or fly often, try the Bose first.</p>
<h2>Sound and phone support</h2>
<p>The codec matters only if your phone supports it. LDAC works on most Android phones, and aptX Adaptive needs a phone with a Qualcomm chip. iPhones use AAC with both, so choose on comfort and price.</p>
<h2>Should you buy the newer model?</h2>
<p>The <a href="/posts/sony-wh-1000xm6-launch-news-qn3-chip-folding-design-specs">Sony WH-1000XM6</a> costs $449.99 and folds again. It makes sense if you travel a lot. If you can find an XM5 for under $300, the older model is the better value.</p>
HTML,
            ],
            [
                'slug' => 'keychron-q1-max-long-term-review-the-best-cnc-aluminum-wireless-mechanical-keyboard',
                'category' => 'desk-setup-ergonomics',
                'tags' => ['Keychron', 'Mechanical Keyboards'],
                'type' => 'review',
                'title' => 'Keychron Q1 Max Review: A Heavy Aluminum Keyboard With Good Wireless',
                'excerpt' => 'The Keychron Q1 Max is a $229.99 aluminum keyboard with hot-swap switches and 1000 Hz wireless. It weighs 1.7 kg, so plan to leave it on your desk.',
                'featured_image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Keychron Q1 Max suits people who want a solid metal keyboard that also works without a cable. The regular price is $229.99, and we saw it for $203.99 during a December 2026 sale. At 1,724 g, it is too heavy to carry around.</p>
<p>These figures come from Keychron’s product page. We have not measured typing latency ourselves.</p>
<h2>Key specs</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Keychron Q1 Max</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Layout</strong></td><td>75%, with a volume knob</td></tr>
        <tr><td><strong>Case</strong></td><td>CNC-machined 6063 aluminum</td></tr>
        <tr><td><strong>Weight</strong></td><td>1,724 g fully assembled</td></tr>
        <tr><td><strong>Connections</strong></td><td>USB-C, 2.4 GHz receiver, Bluetooth 5.1 for three devices</td></tr>
        <tr><td><strong>Polling rate</strong></td><td>1000 Hz wired and 2.4 GHz, 90 Hz on Bluetooth</td></tr>
        <tr><td><strong>Battery</strong></td><td>4,000 mAh, up to 180 hours with the backlight off</td></tr>
        <tr><td><strong>Switches</strong></td><td>Gateron Jupiter Red, Brown, or Banana, hot-swappable</td></tr>
    </tbody>
</table>
<h2>What stands out</h2>
<p>You can pull out the switches and replace them without soldering. You can also remap any key in a browser with QMK and VIA, so there is no extra software to install. The board uses gaskets and foam to soften the sound of each key.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>Use the 2.4 GHz receiver for games. Bluetooth is slower and better for typing on a tablet or second computer.</li>
    <li>The backlight shortens battery life a lot.</li>
    <li>Keychron now sells a newer Q1 Ultra with an 8K polling rate, listed at $229.99. Compare the two prices before you order.</li>
</ul>
<h2>Verdict</h2>
<p>We recommend the Q1 Max for a permanent desk, especially at a sale price. If you travel with your keyboard, choose a plastic model that weighs less than half as much.</p>
HTML,
            ],
            [
                'slug' => 'roborock-s8-maxv-ultra-review-tested-against-pet-hair-dried-espresso-deep-carpet',
                'category' => 'smart-home-appliances',
                'tags' => ['Roborock', 'Robot Vacuums'],
                'type' => 'review',
                'title' => 'Roborock S8 MaxV Ultra Review: Strong Specs at a Lower Price',
                'excerpt' => 'The Roborock S8 MaxV Ultra launched at $1,799.99 and now often sells for much less. We cover its 10,000 Pa suction, corner brush, hot-water dock, and height.',
                'featured_image' => 'https://images.unsplash.com/photo-1558317374-067fb5f30001?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Roborock S8 MaxV Ultra vacuums, mops, washes its own mop, and empties its own bin. It launched at $1,799.99, but Best Buy has listed it for $899.99. At that price it is a good choice for homes with hard floors, rugs, and pets.</p>
<p>These figures come from Roborock and retail listings. We have not run our own pickup tests.</p>
<h2>Key specs</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Roborock S8 MaxV Ultra</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Suction</strong></td><td>10,000 Pa</td></tr>
        <tr><td><strong>Corner cleaning</strong></td><td>FlexiArm side brush that extends into corners</td></tr>
        <tr><td><strong>Mop</strong></td><td>Vibrating pad that lifts 20 mm over rugs</td></tr>
        <tr><td><strong>Dock</strong></td><td>Empties dust, washes the mop with 60°C (140°F) water, and dries it with warm air</td></tr>
        <tr><td><strong>Navigation</strong></td><td>Lidar plus a camera for avoiding objects</td></tr>
        <tr><td><strong>Height</strong></td><td>10.3 cm</td></tr>
    </tbody>
</table>
<h2>Where it works well</h2>
<p>The extending brush reaches corners that round robots usually miss. The mop lifts by itself, so you can clean hard floors and low rugs in one run. The dock does most of the dirty work, though you still refill clean water and empty the dirty tank.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>Measure your furniture. At 10.3 cm, it will not fit under low sofas.</li>
    <li>The robot has a camera. Read the app’s privacy settings if that bothers you.</li>
    <li>Prices vary a lot between stores and bundles, and some versions sell out.</li>
</ul>
<h2>Verdict</h2>
<p>Buy it if you find it for around $900. If you need something slimmer, look at the 7.98 cm <a href="/posts/roborock-saros-z70-news-omnigrip-mechanical-arm-robot-vacuum">Roborock Saros Z70</a>, which costs far more.</p>
HTML,
            ],
            [
                'slug' => 'herman-miller-aeron-vs-steelcase-gesture-the-best-ergonomic-chairs-after-1000-hours',
                'category' => 'desk-setup-ergonomics',
                'tags' => ['Herman Miller', 'Ergonomic Chairs'],
                'type' => 'tutorial',
                'title' => 'Herman Miller Aeron vs. Steelcase Gesture: How to Choose',
                'excerpt' => 'The Aeron is a mesh chair in three sizes. The Gesture is a cushioned chair with arms that move in every direction. Compare fit, weight limits, and warranty.',
                'featured_image' => 'https://images.unsplash.com/photo-1580480055273-228ff5388ef8?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> Choose the Herman Miller Aeron if you run warm and want a chair in your size. Choose the Steelcase Gesture if you prefer a cushioned seat, change position often, or need a higher weight limit. Both have 12-year warranties, so sit in each one before you spend this much.</p>
<p>We compared published specifications and chair guides. This is not a long-term sitting test.</p>
<h2>Aeron vs. Gesture</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Herman Miller Aeron</th><th>Steelcase Gesture</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Seat</strong></td><td>Mesh</td><td>Cushioned</td></tr>
        <tr><td><strong>Sizes</strong></td><td>A, B, and C</td><td>One, with an adjustable seat depth</td></tr>
        <tr><td><strong>Weight limit</strong></td><td>Depends on size. Check the current spec sheet</td><td>400 lb</td></tr>
        <tr><td><strong>Arms</strong></td><td>Height, depth, and angle</td><td>Move and turn in every direction</td></tr>
        <tr><td><strong>Warranty</strong></td><td>12 years</td><td>12 years</td></tr>
    </tbody>
</table>
<h2>Who the Aeron suits</h2>
<p>The mesh lets air through, which helps in a warm room. Because there are three sizes, small and tall people have a better chance of a good fit. The seat has a firm front edge, and some people dislike it when they sit cross-legged.</p>
<h2>Who the Gesture suits</h2>
<p>The arms can follow you when you hold a phone, use a tablet, or type on a small keyboard. The cushion feels closer to a normal office chair. It is a heavier-looking chair and holds more heat than mesh.</p>
<h2>How to spend less</h2>
<p>Office furniture dealers sell refurbished Aerons and Gestures for much less than new. Ask how much warranty is left, because the maker’s cover may not transfer to you.</p>
HTML,
            ],
            [
                'slug' => 'breville-barista-express-impress-review-cafe-quality-espresso-without-the-countertop-mess',
                'category' => 'kitchen-coffee-gear',
                'tags' => ['Breville', 'Espresso Machines'],
                'type' => 'review',
                'title' => 'Breville Barista Express Impress Review: Easier Dosing and Tamping',
                'excerpt' => 'The Breville Barista Express Impress lists for $799.95 and tamps the coffee for you with a lever. We cover its grinder, 54 mm basket, size, and closest rival.',
                'featured_image' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Breville Barista Express Impress is a good first espresso machine for someone who wants to learn. It grinds, tells you when the dose is right, and tamps with a lever. You still steam the milk yourself. It lists for $799.95, and Breville had it on sale for $649.95 in December 2026.</p>
<p>These figures come from Breville and retail listings. We have not measured brew temperature or pressure.</p>
<h2>Key specs</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Barista Express Impress (BES876)</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Grinder</strong></td><td>Built-in conical burr, 25 settings</td></tr>
        <tr><td><strong>Tamping</strong></td><td>Lever applies 22 lb of force with a 7° twist</td></tr>
        <tr><td><strong>Portafilter</strong></td><td>54 mm stainless steel, about 18 g per double</td></tr>
        <tr><td><strong>Water tank</strong></td><td>2 liters</td></tr>
        <tr><td><strong>Milk</strong></td><td>Manual steam wand</td></tr>
    </tbody>
</table>
<h2>What the lever changes</h2>
<p>Uneven doses and crooked tamping ruin a lot of early shots. Here the machine tells you whether to add coffee, remembers the correction, and presses the coffee level. It also keeps loose grounds off the counter.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>Use fresh beans. The grinder cannot rescue supermarket coffee that is months old.</li>
    <li>It is about 41 cm tall, so measure the space under your cabinets.</li>
    <li>You have to wait between pulling a shot and steaming milk.</li>
</ul>
<h2>Verdict</h2>
<p>Buy the Breville if you want to make espresso and learn to steam milk. If you also want drip coffee and an automatic frother, the <a href="/posts/ninja-luxe-cafe-premier-es601-news-3-in-1-espresso-cold-brew">Ninja Luxe Café Premier</a> costs less and does more by itself.</p>
HTML,
            ],
            [
                'slug' => 'anker-prime-27650mah-250w-power-bank-140w-gan-charger-lab-test',
                'category' => 'edc-travel-gear',
                'tags' => ['Anker GaN', 'Power Banks'],
                'type' => 'review',
                'title' => 'Anker Prime 27,650mAh Power Bank Review: 250 W Under the Flight Limit',
                'excerpt' => 'The $179.99 Anker Prime charges three devices at up to 250 W combined and stays just under the 100 Wh limit for carry-on bags. Stock is limited.',
                'featured_image' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Anker Prime 27,650mAh is a good power bank for people who carry a large laptop. It can charge a laptop, a tablet, and a phone at the same time, and it is rated at 99.54 Wh, just under the 100 Wh limit most airlines set. For phones alone, buy something smaller.</p>
<p>These figures come from Anker and retail listings. We have not measured its usable capacity.</p>
<h2>Key specs</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Anker Prime 27,650mAh (A1340)</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Combined output</strong></td><td>250 W</td></tr>
        <tr><td><strong>Ports</strong></td><td>Two USB-C and one USB-A</td></tr>
        <tr><td><strong>Capacity</strong></td><td>27,650 mAh (99.54 Wh)</td></tr>
        <tr><td><strong>Weight</strong></td><td>About 1.46 lb (660 g)</td></tr>
        <tr><td><strong>Screen</strong></td><td>Shows battery level and power for each port</td></tr>
        <tr><td><strong>Launch price</strong></td><td>$179.99</td></tr>
    </tbody>
</table>
<h2>Flying with it</h2>
<p>Pack it in your carry-on, never in checked luggage. In the US, power banks up to 100 Wh do not need airline approval. Some airlines now restrict using power banks during the flight, so check yours before you travel.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>All three ports share the 250 W, so each device gets less when you use them together.</li>
    <li>It weighs about as much as a full water bottle, which you will notice in a small bag.</li>
    <li>Several Anker stores listed it as sold out in December 2026. Buy from Anker or its official Amazon store to avoid copies.</li>
</ul>
<h2>Verdict</h2>
<p>It is worth $179.99 if you work away from an outlet and need to charge a laptop. Otherwise a 10,000 mAh power bank is lighter and costs much less.</p>
HTML,
            ],
            [
                'slug' => 'garmin-fenix-8-amoled-vs-apple-watch-ultra-2-ultimate-outdoor-gps-watch-test',
                'category' => 'fitness-recovery-tech',
                'tags' => ['Garmin', 'GPS Watches'],
                'type' => 'review',
                'title' => 'Garmin Fenix 8 AMOLED vs. Apple Watch Ultra 2: Battery, Maps, and Price',
                'excerpt' => 'The Garmin Fenix 8 lasts up to 16 days and works with any phone. The Apple Watch Ultra 2 costs less and has more apps, but needs charging every day or two.',
                'featured_image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> Buy the Garmin Fenix 8 for long hikes, ultramarathons, or trips without a charger. Buy the Apple Watch Ultra 2 if you use an iPhone and want calls, messages, and apps on your wrist. Apple has since released the Ultra 3 at the same $799 price, so only buy the Ultra 2 at a discount.</p>
<p>We compared published specifications and reviews. We have not run our own GPS accuracy test.</p>
<h2>Specs side by side</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Garmin Fenix 8 AMOLED (47 mm)</th><th>Apple Watch Ultra 2</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Starting price</strong></td><td>$999</td><td>$799</td></tr>
        <tr><td><strong>Rated battery</strong></td><td>Up to 16 days</td><td>36 hours, or 72 in Low Power Mode</td></tr>
        <tr><td><strong>Weight</strong></td><td>73 g in titanium, 80 g in steel</td><td>About 62 g</td></tr>
        <tr><td><strong>Phone</strong></td><td>iPhone or Android</td><td>iPhone only</td></tr>
        <tr><td><strong>Controls</strong></td><td>Five buttons and a touchscreen</td><td>Touchscreen, crown, and Action button</td></tr>
    </tbody>
</table>
<h2>For long days outdoors</h2>
<p>The Garmin records GPS for well over a day on one charge. The Ultra 2 is listed at about 12 hours. The Garmin’s buttons also work with gloves, and it has a built-in flashlight and offline maps.</p>
<h2>For everyday use</h2>
<p>The Apple Watch has more apps, better messaging, and an optional cellular plan. It is also lighter. You will charge it every day or two, so plan for that if you want to track sleep.</p>
<h2>Verdict</h2>
<p>Battery life decides this one. If you spend nights away from an outlet, the Garmin is worth the extra $200. If you sleep at home with an iPhone nearby, the Apple Watch does more for less.</p>
HTML,
            ],
            [
                'slug' => 'the-7-best-hepa-air-purifiers-of-2026-tested-against-smoke-wildfire-haze-allergens',
                'category' => 'smart-home-appliances',
                'tags' => ['HEPA Air Purifiers'],
                'type' => 'tutorial',
                'title' => 'Best HEPA Air Purifiers for Smoke and Allergies: Coway, Levoit, and Winix',
                'excerpt' => 'For most bedrooms, the $190 Coway AP-1512HH is enough. For a big living room, look at the Levoit Core 600S or Coway Airmega 400. Here is how to pick a size.',
                'featured_image' => 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Coway Airmega AP-1512HH is our pick for bedrooms and offices up to about 360 square feet. It costs about $190. For a large living room, choose the Levoit Core 600S or the Coway Airmega 400, which move more air.</p>
<p>We compared published ratings and measurements from RTINGS and other reviewers. We did not test these purifiers ourselves.</p>
<h2>Air purifiers compared</h2>
<table>
    <thead>
        <tr><th>Model</th><th>Clean air delivery</th><th>Good for</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Coway Airmega AP-1512HH</strong></td><td>233 CFM</td><td>Bedrooms, up to 361 sq ft</td></tr>
        <tr><td><strong>Levoit Core 600S</strong></td><td>363 CFM, measured by RTINGS</td><td>Living rooms, up to 635 sq ft. About $280</td></tr>
        <tr><td><strong>Coway Airmega 400</strong></td><td>368 CFM, measured by RTINGS</td><td>Large open rooms</td></tr>
        <tr><td><strong>Winix 5510</strong></td><td>Check the current label</td><td>Bedrooms. It replaces the discontinued 5500-2, at about $190</td></tr>
    </tbody>
</table>
<h2>How to choose a size</h2>
<p>Look at the clean air delivery rate, or CADR, before anything else. The number should be at least two-thirds of your room’s area in square feet. A 300 square foot room needs a CADR of 200 or more. For wildfire smoke, go higher and match the full area.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>Add up the filters. Most need replacing every 6 to 12 months, and smoke wears them out faster.</li>
    <li>CADR is measured at the top fan speed, which is loud. Buy a bigger model than you need if you plan to run it on low while you sleep.</li>
    <li>HEPA filters catch dust, pollen, and smoke particles. You need activated carbon for smells.</li>
    <li>Keep the door closed. An open door lets new air in faster than the purifier can clean it.</li>
</ul>
HTML,
            ],
            [
                'slug' => 'peak-design-travel-backpack-45l-unboxing-6-month-international-carry-on-test',
                'category' => 'edc-travel-gear',
                'tags' => ['Travel Backpacks'],
                'type' => 'news',
                'title' => 'Peak Design Travel Backpack 45L: Size, Materials, and Carry-On Fit',
                'excerpt' => 'The $299.95 Peak Design Travel Backpack 45L shrinks to 35 liters for flights and opens like a suitcase. We cover size, weight, laptop fit, and warranty.',
                'featured_image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1400&q=85',
                'content' => <<<'HTML'
<p><strong>Quick answer:</strong> The Peak Design Travel Backpack 45L is a good bag for one-bag trips with a laptop or camera. It costs $299.95 and has a lifetime warranty. Keep it compressed to 35 liters when you fly, because the full size can be too thick for some airlines.</p>
<p>These figures come from retail listings. We have not taken this bag on a trip.</p>
<h2>Key specs</h2>
<table>
    <thead>
        <tr><th>Feature</th><th>Travel Backpack 45L</th></tr>
    </thead>
    <tbody>
        <tr><td><strong>Capacity</strong></td><td>35 to 45 liters</td></tr>
        <tr><td><strong>Size</strong></td><td>About 56 × 33 × 24 cm</td></tr>
        <tr><td><strong>Weight</strong></td><td>4.5 lb (2.05 kg) empty</td></tr>
        <tr><td><strong>Fabric</strong></td><td>Recycled 400D nylon with a water-resistant coating</td></tr>
        <tr><td><strong>Laptop sleeve</strong></td><td>Up to 16 inches</td></tr>
        <tr><td><strong>Warranty</strong></td><td>Lifetime, limited</td></tr>
    </tbody>
</table>
<h2>What stands out</h2>
<p>The back panel opens fully, so you can pack it like a suitcase. The shoulder straps and hip belt tuck behind panels, which keeps them from catching on other bags in the overhead bin.</p>
<h2>What to know before you buy</h2>
<ul>
    <li>Check your airline’s limits. Many European airlines allow smaller carry-on bags than US airlines do.</li>
    <li>It weighs 4.5 lb empty, which matters if your airline weighs carry-on bags.</li>
    <li>Packing cubes and camera inserts cost extra.</li>
    <li>The coating handles rain, but the bag is not waterproof.</li>
</ul>
<h2>Verdict</h2>
<p>It is a strong choice if you travel several times a year and carry camera gear or a laptop. For one trip a year, a simpler 40-liter bag costs far less.</p>
HTML,
            ],
        ];
    }
}
