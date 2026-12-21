<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HumeHealthSeeder extends Seeder
{
    /**
     * Seed the HumeHealth review and referral deal. Safe to run again: the publish date and view count are kept.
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
            ['slug' => 'fitness-recovery-tech'],
            [
                'name' => 'Fitness & Recovery Tech',
                'description' => 'Reviews of smart rings, fitness bands, body composition scales, and GPS watches, including subscription costs.',
                'order' => 6,
                'is_active' => true,
            ]
        );

        $tagNames = [
            'HumeHealth',
            'Hume Band 2.0',
            'Hume Body Pod',
            'DEXA Smart Scale',
            'HealthOS',
            'Holiday Sale',
        ];

        $tagIds = [];
        foreach ($tagNames as $name) {
            $tag = Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            $tagIds[] = $tag->id;
        }

        $refUrl = 'https://www.humehealth.com/CHI58079';

        $content = <<<HTML
<div style="background: #f8fafc; border-left: 4px solid #10b981; padding: 18px 20px; border-radius: 14px; margin-bottom: 22px;">
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> The Hume Body Pod is a smart scale with hand electrodes, and the Hume Band 2.0 is a fitness band without a screen. In the December 2026 Holiday Sale the pair costs $399, half the $798 list price. Neither one needs a subscription. If you only want one, the Pod costs $229, or $209 with our referral link.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Bundle</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$399</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Pod + Band 2.0, list $798</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Band battery</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">14 days</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Rated, IP68</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Pod electrodes</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">8</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Four for hands, four for feet</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Returns</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">45 days</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Opened devices included</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We compared HumeHealth’s product pages, specifications, and store policies. Accuracy figures are the company’s own, and we have not checked them against a DEXA scan.
</div>

<figure>
    <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">
        <img src="https://humehealth.com/cdn/shop/files/holiday-banner-band.webp?v=1796186200&width=2400" alt="HumeHealth Holiday Sale banner showing the Hume Band 2.0">
    </a>
    <figcaption>HumeHealth’s Holiday Sale banner. Prices on this page are from December 2026.</figcaption>
</figure>

<h2>Holiday Sale prices</h2>
<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>List price</th>
            <th>Sale price</th>
            <th>What you get</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hume Holiday Bundle</a></strong></td>
            <td>$798</td>
            <td>$399</td>
            <td>Hume Pod and Hume Band 2.0</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hume Band 2.0</a></strong></td>
            <td>$356</td>
            <td>$249</td>
            <td>Band, CloudFit strap, 1-year warranty</td>
        </tr>
        <tr>
            <td><strong>Two bands</strong></td>
            <td>$712</td>
            <td>$498</td>
            <td>Same price per band as buying one</td>
        </tr>
        <tr>
            <td><strong>Three bands</strong></td>
            <td>$1,068</td>
            <td>$747</td>
            <td>Same price per band as buying one</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hume Pod (1.0)</a></strong></td>
            <td>$366</td>
            <td>$229</td>
            <td>Smart scale, or $209 with our link</td>
        </tr>
        <tr>
            <td><strong><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">Hume Pod 2.0</a></strong></td>
            <td>$384</td>
            <td>$249</td>
            <td>Metal electrodes, black or white</td>
        </tr>
        <tr>
            <td><strong>CloudFit strap</strong></td>
            <td>$49</td>
            <td>$49</td>
            <td>Nine colors</td>
        </tr>
    </tbody>
</table>
<p>To get the extra $20 off, open <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">our referral link</a> and click “Redeem Coupon” in the pop-up. US buyers can also pay with HSA or FSA funds through Truemed. A 10-year warranty costs $35 for the band or $46 for a Pod during the sale.</p>

<figure>
    <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">
        <img src="https://humehealth.com/cdn/shop/files/BOGO_Hero_image_-_desktop_-_idea_2.webp?v=1796283357" alt="Hume Holiday Bundle with the Hume Pod and Hume Band 2.0">
    </a>
    <figcaption>The $399 Hume Holiday Bundle includes the Pod and Band 2.0.</figcaption>
</figure>

<h2>Hume Band 2.0: a fitness band without a screen</h2>
<p>The band tracks heart rate, HRV, blood oxygen, skin temperature, sleep stages, and blood pressure trends. You read everything in the phone app, because the band has no display.</p>

<figure>
    <img src="https://humehealth.com/cdn/shop/files/Band_2.0_-_first_gallery_image_upd.webp?v=1796451007&width=1024" alt="Close-up of the Hume Band 2.0 with its knit strap">
    <figcaption>Hume Band 2.0 in the CloudFit knit strap.</figcaption>
</figure>

<ul>
    <li>HumeHealth rates the battery at up to 14 days, with a full charge in about 30 minutes.</li>
    <li>It is IP68, rated for 1 meter of water for up to 2 hours.</li>
    <li>It works with iOS and Android 8.0 or later, and syncs with Apple Health and Google Fit.</li>
    <li>Blood pressure is shown as a trend, without a cuff. Use a cuff monitor if you need a reading for your doctor.</li>
</ul>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <img src="https://humehealth.com/cdn/shop/files/hume-band-midnight-blue-4.webp?crop=center" alt="Hume Band 2.0 with Midnight Blue strap" style="border-radius: 12px; margin: 0;">
    <img src="https://humehealth.com/cdn/shop/files/hume-band-glacier-4_c060ceaa-00a3-4d59-9279-6f848b9117c0.webp?crop=center" alt="Hume Band 2.0 with Glacier strap" style="border-radius: 12px; margin: 0;">
    <img src="https://humehealth.com/cdn/shop/files/hume-band-evergreen-4.webp?crop=center" alt="Hume Band 2.0 with Evergreen strap" style="border-radius: 12px; margin: 0;">
    <img src="https://humehealth.com/cdn/shop/files/hume-band-Red-Wine-4.webp?crop=center" alt="Hume Band 2.0 with Red Wine strap" style="border-radius: 12px; margin: 0;">
</div>

<h2>Hume Pod 1.0 vs. Hume Pod 2.0</h2>
<p>A basic smart scale sends a signal through your feet and estimates the rest. Both Pods add a pull-up handle with four hand electrodes, so they can measure each arm, each leg, and the torso separately. Both report more than 45 metrics, including body fat, skeletal muscle, visceral fat, and body water.</p>

<table>
    <thead>
        <tr>
            <th>Feature</th>
            <th>Hume Pod 1.0</th>
            <th>Hume Pod 2.0</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Sale price</strong></td>
            <td>$229</td>
            <td>$249</td>
        </tr>
        <tr>
            <td><strong>Body-fat accuracy against DEXA (company claim)</strong></td>
            <td>98%</td>
            <td>99%</td>
        </tr>
        <tr>
            <td><strong>Electrodes</strong></td>
            <td>8</td>
            <td>8, solid metal</td>
        </tr>
        <tr>
            <td><strong>Display</strong></td>
            <td>Standard</td>
            <td>Hidden until you step on</td>
        </tr>
    </tbody>
</table>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 24px 0;">
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/Pod_-_first_gallery_image.webp?v=1796451138" alt="Hume Pod 1.0 smart scale with its handle">
        <figcaption>Hume Pod 1.0 supports up to 400 lb and 24 user profiles.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/pod-2-0-black.webp?v=1789131009" alt="Hume Pod 2.0 in black">
        <figcaption>Hume Pod 2.0 in black.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/pod-2-0-white.webp?v=1789131005" alt="Hume Pod 2.0 in white">
        <figcaption>Hume Pod 2.0 in white.</figcaption>
    </figure>
</div>
<p>Hydration, meals, and exercise all shift this kind of reading. Weigh yourself at the same time of day and watch the trend over weeks.</p>

<h2>What the free app includes</h2>
<p>All Pod metrics are free, along with HRV, sleep stages, blood oxygen, strain, and recovery from the band. The paid Hume+ plan adds long-term forecasts, more history, and AI tools.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 24px 0;">
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/hume-band-sleep-quality.webp?v=1778667469&width=1640" alt="Sleep screen in the Hume app">
        <figcaption>Sleep stages and overnight blood oxygen.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/Frame_15_n.webp?v=1778732197&width=1640" alt="Recovery screen in the Hume app">
        <figcaption>Daily energy and recovery.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://humehealth.com/cdn/shop/files/Frame_19_n.webp?v=1778732762&width=1640" alt="Heart and blood pressure trend screen in the Hume app">
        <figcaption>Heart data and blood pressure trends.</figcaption>
    </figure>
</div>

<h2>Shipping and returns</h2>
<ul>
    <li>Orders over $20 ship free. Orders placed before 12 pm ship the same business day and usually arrive in 3 to 5 business days.</li>
    <li>You can return a Pod or band within 45 days for a refund, even if you have used it.</li>
    <li>The standard warranty covers defects for one year.</li>
</ul>

<h2>Which one to buy</h2>
<p>Buy the <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow">$399 bundle</a> if you want both devices, because the two cost $478 when bought separately on sale. Buy the Pod 1.0 if you mainly want body composition and want to spend the least. Pod 2.0 costs $20 more and has metal electrodes. Skip the band if you like seeing stats on your wrist.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">Check today’s HumeHealth prices</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">Sale prices can end without notice. Our referral link shows the current price and the $20 coupon.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to HumeHealth</a></p>
</div>
HTML;

        $publishedAt = Post::where('slug', 'humehealth-review-hume-band-2-0-body-pod-holiday-sale-deals')->first()?->published_at ?? now();

        $post = Post::updateOrCreate(
            ['slug' => 'humehealth-review-hume-band-2-0-body-pod-holiday-sale-deals'],
            [
                'title' => 'HumeHealth Review: Hume Band 2.0, Body Pod, and Holiday Sale Prices',
                'excerpt' => 'The Hume Body Pod and Band 2.0 cost $399 together in the Holiday Sale. We cover what each one tracks, which app features are free, and the 45-day returns.',
                'featured_image' => 'https://humehealth.com/cdn/shop/files/holiday-banner-band.webp?v=1796186200&width=2400',
                'category_id' => $category->id,
                'user_id' => $admin->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => $publishedAt,
                'content' => trim($content),
            ]
        );

        $post->tags()->sync($tagIds);

        Deal::updateOrCreate(
            ['affiliate_url' => $refUrl],
            [
                'title' => 'HumeHealth Holiday Sale: Body Pod and Band 2.0 bundle for $399',
                'description' => 'The bundle is half its $798 list price. The Pod costs $209 after the $20 referral coupon. Orders over $20 ship free, with 45-day returns.',
                'image' => '/images/deals/humehealth.svg',
                'coupon_code' => null,
                'badge_text' => 'UP TO 50% OFF',
                'sub_badge_text' => 'HumeHealth store',
                'button_text' => 'See sale prices',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ]
        );
    }
}
