<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KittySpoutSeeder extends Seeder
{
    /**
     * Seed the KittySpout review and referral deal. Safe to run again: the view count is kept.
     */
    public function run(): void
    {
        $admin = User::where('email', config('app.admin_email', 'verdictlab@gmail.com'))->first()
            ?: User::first();

        if (! $admin) {
            $admin = User::create([
                'name' => 'VerdictTC Admin',
                'email' => config('app.admin_email', 'verdictlab@gmail.com'),
                'password' => bcrypt('Tuan2006@'),
                'email_verified_at' => now(),
            ]);
        }

        $category = Category::updateOrCreate(
            ['slug' => 'smart-home-appliances'],
            [
                'name' => 'Smart Home & Appliances',
                'description' => 'Reviews of robot vacuums, air purifiers, and pet fountains, with running costs and the limits to know before you buy.',
                'order' => 3,
                'is_active' => true,
            ]
        );

        $tagNames = [
            'KittySpout',
            'Cat Water Fountain',
            '304 Stainless Steel',
            'Pet Hydration',
            'Cyber Monday Deals',
        ];

        $tagIds = [];
        foreach ($tagNames as $name) {
            $tag = Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            $tagIds[] = $tag->id;
        }

        $refUrl = 'https://www.kittyspout.com/discount/KHANH26782';

        $content = <<<HTML
<div style="background: #f8fafc; border-left: 4px solid #10b981; padding: 18px 20px; border-radius: 14px; margin-bottom: 22px;">
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> KittySpout makes quiet 304 stainless steel cat fountains that are easier to clean than plastic ones. For one cat, start with the 2.2L model ($44.95). If you have no outlet near the bowl, choose the Wireless Fountain 2.0 ($66.95). Code <code>KHANH26782</code> takes 20% off eligible items. Check your cart for a filter subscription before you pay.</p>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We unboxed the 4L model and used it at home with our cat. Capacity, noise, and battery figures come from KittySpout. Prices are from its Cyber Monday 2026 sale and may have changed.
</div>

<h2>Our photos of the 4L fountain</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="/images/reviews/kittyspout/kittyspout-unboxing-box.jpg" alt="KittySpout 4L retail box on a kitchen counter with a tabby cat">
        <figcaption>The 4L (135 oz) box on our kitchen counter, with our tabby checking it.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="/images/reviews/kittyspout/kittyspout-lilac-running.jpg" alt="Lilac KittySpout fountain running with its blue water window lit">
        <figcaption>The Lilac model running. The blue window shows the water level.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="/images/reviews/kittyspout/kittyspout-cat-drinking-real.jpg" alt="Cat at the KittySpout stainless steel spout">
        <figcaption>Our cat went to the steel spout within minutes of setup.</figcaption>
    </figure>
</div>

<h2>Why a steel fountain</h2>
<p>Many cats drink little, and some ignore still water. A fountain keeps the water moving, and a steel basin is easier to keep free of slime than scratched plastic. KittySpout’s basin and top tray go in the dishwasher.</p>
<p>The store has a 4.3 out of 5 rating from 9,996 Trustpilot reviews. It also quotes Dr. Anna Maria Wolf, who is a consultant to the company, so weigh her comment accordingly:</p>
<blockquote>“KittySpout products are well made, well researched and offer a good way to help your cat's overall health and well-being. I highly recommend their stainless steel water fountain as a veterinarian.” Dr. Anna Maria Wolf, MA VetMB, vet consultant to KittySpout</blockquote>

<h2>All six fountains compared</h2>
<figure>
    <img src="https://www.kittyspout.com/cdn/shop/files/KS_collection_card_metalbundles.png?v=1793260275&width=800" alt="KittySpout 4L stainless steel fountain and accessories">
    <figcaption>The KittySpout 4L kit.</figcaption>
</figure>

<table>
    <thead>
        <tr>
            <th>Model</th>
            <th>Capacity</th>
            <th>Power</th>
            <th>Rated noise</th>
            <th>List price</th>
            <th>Sale price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">KittySpout 2.2L</a></strong></td>
            <td>74 oz, 8–10 days</td>
            <td>Wired</td>
            <td>Under 20 dB</td>
            <td>$99.95</td>
            <td>$44.95</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">KittySpout 4L</a></strong></td>
            <td>135 oz, 12–13 days</td>
            <td>Wired</td>
            <td>Under 20 dB</td>
            <td>$99.95</td>
            <td>$53.95</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">KittySpout 4L 2.0</a></strong></td>
            <td>135 oz, 12–13 days</td>
            <td>Wired</td>
            <td>Under 20 dB</td>
            <td>$104.95</td>
            <td>$57.95</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Luna Wireless</a></strong></td>
            <td>2.5L / 85 oz</td>
            <td>Battery, up to 30 days</td>
            <td>Under 25 dB</td>
            <td>$119.95</td>
            <td>$53.95</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Wireless Fountain 2.0</a></strong></td>
            <td>4L / 135 oz, 12–13 days</td>
            <td>Battery, up to 30 days</td>
            <td>Under 25 dB</td>
            <td>$149.95</td>
            <td>$66.95</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Wireless Fountain (original)</a></strong></td>
            <td>4L / 135 oz, 12–13 days</td>
            <td>Battery, up to 30 days</td>
            <td>Under 25 dB</td>
            <td>$159.95</td>
            <td>$71.95</td>
        </tr>
    </tbody>
</table>
<p>During the sale, each fountain also came with free shipping, two cat toys, a cleaning kit, and two extra filter sets.</p>

<h3>Wired or wireless?</h3>
<p>Buy a wired model if there is an outlet near the food bowl. It costs less and never needs charging. Buy a wireless model if your kitten chews cords or you want the water in another spot. The Wireless Fountain 2.0 comes in Silver, Matte Black, White, Mint Blue, Mint Green, and Lilac.</p>

<figure>
    <img src="https://www.kittyspout.com/cdn/shop/files/F10-2-5L-hero-drinking.png?v=1792695509&width=800" alt="Cat drinking from the KittySpout Luna wireless fountain">
    <figcaption>The 2.5L Luna is the smallest wireless model.</figcaption>
</figure>

<h2>The seven bundles</h2>
<p>The bundles add filters and extras. Most include free pump replacements, which KittySpout sells for $15.95.</p>
<table>
    <thead>
        <tr>
            <th>Bundle</th>
            <th>Sale price</th>
            <th>What is included</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">KittySpout Value Bundle</a></strong></td>
            <td>$101.99 (2.2L) to $133.99</td>
            <td>Fountain, 6 months of filters, mat, 3 toys, $50 gift card, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Purrrfect KittySpout Kit</a></strong></td>
            <td>$97.99 (2.2L) to $123.99</td>
            <td>Fountain, 6 months of filters, mat, 3 toys, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Big Cat Family Bundle</a></strong></td>
            <td>$118.99 (2.2L) or $148.99</td>
            <td>Two fountains, 6 months of filters, mat, $15 gift card, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hydration &amp; Health Bundle</a></strong></td>
            <td>$115.99 (2.2L) to $140.99</td>
            <td>Fountain, 6 months of filters, supplements, KittyBall, mat, toy, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hydration &amp; Playtime Value Bundle</a></strong></td>
            <td>$110.99 (2.2L / 4L) to $131.99</td>
            <td>Fountain, 6 months of filters, KittyBall, 3 toys, mat, $50 gift card, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">VIP Value Bundle</a></strong></td>
            <td>$110.95 (2.2L only)</td>
            <td>Fountain, 12 months of filters, 3-year care plan, mat, 3 toys, $50 gift card, free pumps</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Filter Kit Bundle</a></strong></td>
            <td>$34.99, $49.99, or $54.99</td>
            <td>2, 4, or 6 months of filters, mat, cleaning kit. No fountain</td>
        </tr>
    </tbody>
</table>
<p>For one cat, the VIP Value Bundle is the best deal of the seven because it covers a full year of filters for $110.95. For two cats or two floors, the Big Cat Family Bundle gives you two fountains.</p>

<figure>
    <img src="https://www.kittyspout.com/cdn/shop/files/Cyber_Monday_2026_bundle_BND-WF-F8-SB6.png?v=1794850532&width=800" alt="KittySpout VIP Value Bundle contents">
    <figcaption>The VIP Value Bundle.</figcaption>
</figure>

<h2>Filter costs and the subscription to watch for</h2>
<p>Each fountain uses a three-layer filter made of mesh, activated carbon, and ion-exchange resin. Filters only fit their own model.</p>
<table>
    <thead>
        <tr>
            <th>Pack</th>
            <th>One-time price</th>
            <th>Subscription price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>4 sets (2 months)</strong></td>
            <td>$27.99</td>
            <td>$22.39</td>
        </tr>
        <tr>
            <td><strong>8 sets (4 months)</strong></td>
            <td>$46.99</td>
            <td>$37.59</td>
        </tr>
        <tr>
            <td><strong>12 sets (6 months)</strong></td>
            <td>$56.99</td>
            <td>$45.59</td>
        </tr>
    </tbody>
</table>
<div style="background: #fff1f2; border: 1px solid #fecdd3; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 14px; color: #881337;">
    <strong>Check your cart:</strong> The fountain pages say replacement filters renew at $29.99 plus shipping every 4 weeks unless you pause or cancel. You can cancel in your KittySpout account, or by emailing <code>support@kittyspout.com</code> at least 24 hours before the billing date.
</div>

<h2>Shipping and returns</h2>
<ul>
    <li>US orders ship within 24 hours and arrive in 2 to 5 business days. International orders take 5 to 8 business days, and you pay any import duties.</li>
    <li>You can get a refund for 45 days after delivery. From day 46 to day 365, KittySpout offers an exchange or store credit.</li>
    <li>You pay return shipping if you change your mind. KittySpout pays it if the item is wrong or defective. Opened filters and supplements cannot be returned.</li>
</ul>

<h2>Verdict</h2>
<p>We would buy the 2.2L model for one cat and the Wireless Fountain 2.0 for a room without a free outlet. The steel basin is the main reason to choose KittySpout over a cheaper plastic fountain. The filters are the main reason not to, since you will be buying them for as long as you own it.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">20% off with code KHANH26782</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">Our referral link adds the code to your cart. It works on eligible items and usually cannot be combined with another code.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Shop KittySpout with 20% off</a></p>
</div>
HTML;

        $post = Post::updateOrCreate(
            ['slug' => 'kittyspout-cat-water-fountain-review-cyber-monday-deals-discount'],
            [
                'title' => 'KittySpout Review: 6 Stainless Steel Cat Fountains and a 20% Off Code',
                'excerpt' => 'We set up the KittySpout 4L at home with our cat. Compare all six fountains and seven bundles, filter costs, the refill subscription, and code KHANH26782.',
                'featured_image' => 'https://www.kittyspout.com/cdn/shop/files/KS_collection_card_colored-wireless2_cat-drinking.png?v=1793731485&width=800',
                'category_id' => $category->id,
                'user_id' => $admin->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::create(2026, 11, 15, 10, 30, 0),
                'content' => trim($content),
            ]
        );

        $post->tags()->sync($tagIds);

        // Shift existing deals order slightly if needed and put KittySpout first
        Deal::updateOrCreate(
            ['affiliate_url' => $refUrl],
            [
                'title' => 'KittySpout stainless steel cat fountains: 20% off with code KHANH26782',
                'description' => 'Fountains from $44.95 on sale. Our link adds the 20% code to your cart. Check for the filter subscription before you pay.',
                'image' => '/images/deals/kittyspout.svg',
                'coupon_code' => 'KHANH26782',
                'badge_text' => '20% OFF CODE',
                'sub_badge_text' => 'KittySpout store',
                'button_text' => 'Get 20% off',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ]
        );
    }
}
