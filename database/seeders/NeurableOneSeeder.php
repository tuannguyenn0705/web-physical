<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NeurableOneSeeder extends Seeder
{
    /**
     * Seed the Neurable One review and referral deal. Safe to run again: the publish date and view count are kept.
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
            ['slug' => 'audio-headphones'],
            [
                'name' => 'Audio & Headphones',
                'description' => 'Reviews of noise-cancelling and open-ear headphones, compared by comfort, battery life, features, and price.',
                'order' => 1,
                'is_active' => true,
            ]
        );

        $tagNames = [
            'Neurable One',
            'EEG Headphones',
            'ANC Headphones',
            'Beryllium Drivers',
            'Brain-Computer Interface',
        ];

        $tagIds = [];
        foreach ($tagNames as $name) {
            $tag = Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            $tagIds[] = $tag->id;
        }

        $refUrl = 'https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com';

        $content = <<<HTML
<div style="background: #f8fafc; border-left: 4px solid #10b981; padding: 18px 20px; border-radius: 14px; margin-bottom: 22px;">
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> Neurable One is a $499 pair of noise-cancelling headphones with 12 EEG sensors in the ear pads. It scores focus, stress, and mental fatigue in a free app. Buy it if you want that data and live in the US. For music alone, regular headphones cost less and weigh less.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(155px, 1fr)); gap: 12px; margin: 22px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Brain sensors</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">12 EEG Sensors</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Dry fabric, 6 per ear, 125 Hz</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Drivers</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">40 mm Beryllium</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Hybrid ANC, 6 microphones</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Battery</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">22 h / 12 h</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Audio only / with ANC and EEG</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Weight</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">345 g (12 oz)</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Folds flat, 200 × 195 mm</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Price</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$499</strong>
        <span style="font-size: 11px; color: #cbd5e1;">No subscription</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We compared Neurable’s product page, spec sheet, and store policies in December 2026. We have not measured the EEG or the audio ourselves.
</div>

<h2>What it looks like</h2>
<p>Neurable One looks like a normal pair of black over-ear headphones. The tan fabric panels in the ear cushions are the sensors, so there is no gel and no headband.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/img_hero-white_8afe872b-4650-4977-94bb-5639d5fa513e.webp?v=1790605588&width=1946" alt="Neurable One headphones, three-quarter view">
        <figcaption>Anodized aluminum arms, vegan leather headband, and buttons on the ear cups.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_floating_with_eeg_text.jpg?v=1794581725" alt="Diagram of the 12 EEG sensors in the Neurable One ear pads">
        <figcaption>Six fabric sensors sit in each ear pad.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/The_ear_cushion_with_tan_EEG_sensor_panels_knitted_into_black_fabric.webp?v=1788870734&width=1600" alt="Neurable One ear cushion with tan sensor panels">
        <figcaption>The sensors are knitted into the cushion fabric.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_folded_flat_dimensions.jpg?v=1794581725" alt="Neurable One folded flat, 200 by 195 mm">
        <figcaption>Folded flat, it measures 200 × 195 mm.</figcaption>
    </figure>
</div>

<h2>Specifications</h2>
<table>
    <thead>
        <tr>
            <th>Part</th>
            <th>Spec</th>
            <th>What it means for you</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Sensors</strong></td>
            <td>12 dry EEG sensors, 6-axis motion sensor, wear sensor</td>
            <td>It starts reading when you put it on</td>
        </tr>
        <tr>
            <td><strong>Signal</strong></td>
            <td>125 Hz. The spec sheet says 16-bit and the homepage says 24-bit</td>
            <td>Enough for scores, not for lab work. The separate Research Kit records at 500 Hz</td>
        </tr>
        <tr>
            <td><strong>Audio</strong></td>
            <td>40 mm beryllium drivers, hybrid ANC, ambient mode</td>
            <td>It works as regular headphones with the app closed</td>
        </tr>
        <tr>
            <td><strong>Bluetooth</strong></td>
            <td>5.2 with AAC and aptX</td>
            <td>Connects to two devices at once</td>
        </tr>
        <tr>
            <td><strong>Battery</strong></td>
            <td>22 hours audio, 12 hours with ANC and EEG</td>
            <td>A 15-minute charge gives about 2 hours</td>
        </tr>
        <tr>
            <td><strong>In the box</strong></td>
            <td>Pouch, USB-C cable, 3.5 mm cable</td>
            <td>EEG does not work over the 3.5 mm cable</td>
        </tr>
        <tr>
            <td><strong>App</strong></td>
            <td>iOS and Android, free, CSV export</td>
            <td>You can keep your own data</td>
        </tr>
    </tbody>
</table>

<h2>What the app measures</h2>
<p>You start with a one-minute check-in with your eyes closed. The app then tracks eight scores and compares them with your own baseline.</p>
<table>
    <thead>
        <tr>
            <th>Score</th>
            <th>What it tracks</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Focus</strong></td>
            <td>How steady your attention is</td>
        </tr>
        <tr>
            <td><strong>Brain Battery</strong></td>
            <td>How ready you are for demanding work that day</td>
        </tr>
        <tr>
            <td><strong>Brain Age</strong></td>
            <td>A long-term trend from resting brain activity</td>
        </tr>
        <tr>
            <td><strong>Alpha Peak Frequency</strong></td>
            <td>Your main resting brain rhythm</td>
        </tr>
        <tr>
            <td><strong>Cognitive Load, Stress, Speed, Sleepiness</strong></td>
            <td>Mental effort, strain, processing speed, and drowsiness</td>
        </tr>
    </tbody>
</table>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/neurable-focus-fixed.png?v=1795039760" alt="Focus timeline in the Neurable app">
        <figcaption>The focus timeline for one session.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-brain-battery-week-native.png?v=1795535968&width=1600" alt="Weekly Brain Battery view in the Neurable app">
        <figcaption>Brain Battery over a week.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/img_worn_535085cc-6e6e-4577-92e5-c601cbb0c751.webp?v=1790757693&width=1946" alt="Person wearing Neurable One at a desk">
        <figcaption>Neurable One worn at a desk.</figcaption>
    </figure>
</div>
<p>Neurable says the method comes from more than 10 years of research at the University of Michigan. It also cites nine peer-reviewed papers. The scores describe attention and fatigue. They are not a medical diagnosis.</p>

<h2>Limits to know before you buy</h2>
<ul>
    <li>EEG turns off when the battery drops below 20%, while charging, and when you use the 3.5 mm cable.</li>
    <li>A high Focus score only means you were absorbed. Scrolling social media can score well too.</li>
    <li>Chewing, jaw movement, or hair under the cushions can interrupt the reading.</li>
    <li>You cannot soak or spray the ear pads, and replacements go through support.</li>
    <li>It ships to US street addresses only. Neurable expects to sell in other countries in 2027.</li>
</ul>

<h2>Price, shipping, and returns</h2>
<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Terms in December 2026</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Price</strong></td>
            <td>$499, or four Shop Pay payments of $124.75</td>
        </tr>
        <tr>
            <td><strong>GovX price</strong></td>
            <td>$399 for military, veterans, police, fire, and EMTs</td>
        </tr>
        <tr>
            <td><strong>Shipping</strong></td>
            <td>$15 in the US, 5 to 8 business days</td>
        </tr>
        <tr>
            <td><strong>Returns</strong></td>
            <td>Free US returns until January 15, 2027 on orders placed by December 24. After that, 14 days</td>
        </tr>
        <tr>
            <td><strong>Warranty</strong></td>
            <td>1 year from delivery</td>
        </tr>
    </tbody>
</table>

<h2>Verdict</h2>
<p>We recommend Neurable One to people in the US who want to see when their focus drops during a workday. You get the headphones and all eight scores for one $499 payment. The main costs are the weight, the 12-hour battery with sensors on, and a price well above most noise-cancelling headphones.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 26px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">Check the current price at Neurable</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">$499 when we last checked in December 2026. US shipping only.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to Neurable</a></p>
</div>
HTML;

        $publishedAt = Post::where('slug', 'neurable-one-review-12-channel-eeg-beryllium-anc-headphones')->first()?->published_at ?? now();

        $post = Post::updateOrCreate(
            ['slug' => 'neurable-one-review-12-channel-eeg-beryllium-anc-headphones'],
            [
                'title' => 'Neurable One Review: $499 Headphones That Track Your Focus',
                'excerpt' => 'Neurable One puts 12 EEG sensors in noise-cancelling headphones and scores your focus in a free app. We cover specs, battery life, and US-only shipping.',
                'featured_image' => 'https://checkout.neurable.com/cdn/shop/files/img_hero-white_8afe872b-4650-4977-94bb-5639d5fa513e.webp?v=1790605588&width=1946',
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
                'title' => 'Neurable One EEG headphones: $499, or $399 with GovX verification',
                'description' => 'Noise-cancelling headphones with 12 EEG sensors and a free app. Ships in the US only. Free returns until January 15 on orders by December 24.',
                'image' => '/images/deals/neurable-one.svg',
                'coupon_code' => null,
                'badge_text' => '$399 WITH GOVX',
                'sub_badge_text' => 'Neurable store',
                'button_text' => 'See Neurable One',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ]
        );
    }
}
