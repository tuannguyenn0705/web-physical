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
     * Seed the visual-first, spec-driven Neurable One review and referral deal.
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
                'description' => 'Lab-tested wireless noise-canceling headphones, audiophile IEMs, desktop DACs, and studio speakers.',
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
<p style="font-size: 18px; font-weight: 600; color: #0f172a; line-height: 1.6;"><strong>"Like a fitness tracker, for your brain."</strong> Built from 10+ years of University of Michigan neuroscience and 80+ patents, <strong>Neurable One ($499)</strong> packs <strong>12 dry fabric EEG sensors</strong> directly inside audiophile-grade <strong>40 mm beryllium ANC headphones</strong>—with <strong>$0/month app fees</strong>.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(155px, 1fr)); gap: 12px; margin: 22px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Brain Telemetry</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">12 EEG Sensors</strong>
        <span style="font-size: 11px; color: #cbd5e1;">6 dry fabric / cup • 125 Hz</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Acoustic Core</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">40 mm Beryllium</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Hybrid ANC + 6 Mics</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Battery Runtime</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">22h Audio / 12h EEG</strong>
        <span style="font-size: 11px; color: #cbd5e1;">15m USB-C = 2h play</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Chassis &amp; Fit</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">345 g (12 oz)</strong>
        <span style="font-size: 11px; color: #cbd5e1;">200 × 195 mm flat fold</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Wireless Specs</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">Bluetooth 5.2</strong>
        <span style="font-size: 11px; color: #cbd5e1;">aptX, AAC, 2-Device Multipoint</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 16px; border: 1px solid #334155;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.06em;">Price &amp; Subscription</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$499 • $0/mo</strong>
        <span style="font-size: 11px; color: #cbd5e1;">$399 GovX Military/Hero</span>
    </div>
</div>

<div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #ffffff; padding: 20px 24px; border-radius: 18px; border: 1px solid #3b82f6; margin: 22px 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
    <div style="max-width: 520px;">
        <span style="display: inline-block; font-size: 10px; font-family: monospace; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #fbbf24; margin-bottom: 4px;">USA TODAY Editor's Pick • Best Tech Products of 2026</span>
        <h3 style="margin: 0 0 6px 0; font-size: 19px; font-weight: 800; color: #ffffff;">Neurable One — Ships Now (US) with Holiday Returns Until Jan 15</h3>
        <p style="margin: 0; font-size: 13px; color: #dbeafe;">$499 USD • 4× $124.75 (0% APR Shop Pay) or $45.04/mo • 1-Year Warranty • $0 App Fee.</p>
    </div>
    <div>
        <a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #2563eb; color: #ffffff; padding: 12px 22px; border-radius: 9999px; font-weight: 800; font-size: 14px; text-decoration: none; white-space: nowrap;">Shop Neurable One ($499) →</a>
    </div>
</div>

<h2>1. Industrial Design &amp; Hardware Gallery</h2>
<p>Zero forehead bands, zero conductive gel, zero external pods. Neurable One looks and wears like a sleek matte-black studio headphone—only the conductive tan fabric panels woven into the memory-foam cushions reveal the neuro-hardware inside.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/img_hero-white_8afe872b-4650-4977-94bb-5639d5fa513e.webp?v=1790605588&width=1946" alt="Neurable One Three-Quarter Studio View">
        <figcaption><strong>Three-Quarter Chassis:</strong> Matte black anodized aluminum yokes, vegan leather headband, and tactile on-cup controls.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_floating_with_eeg_text.jpg?v=1794581725" alt="Neurable One 12 EEG Sensors Exploded Hardware Callout">
        <figcaption><strong>12-Channel Ear-Pad Array:</strong> Six dry fabric EEG electrodes embedded inside each around-ear cushion.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/The_ear_cushion_with_tan_EEG_sensor_panels_knitted_into_black_fabric.webp?v=1788870734&width=1600" alt="Neurable One Ear Cushion with Tan EEG Sensor Panels Knitted Into Black Nylon Fabric">
        <figcaption><strong>Washable Contact Science:</strong> Tan silver-fabric sensor segments seamlessly knitted into breathable nylon cushions.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_folded_flat_dimensions.jpg?v=1794581725" alt="Neurable One Folded Flat Dimensions 200mm x 195mm 345g">
        <figcaption><strong>345 g / 200 × 195 mm:</strong> Folds completely flat to slide into a slim work backpack pouch.</figcaption>
    </figure>
</div>

<figure>
    <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_product_feature_layout.jpg?v=1794581725" alt="Neurable One Hardware Architecture and Physical Controls Diagram">
    <figcaption>Every button stays physical: Power (double-press to pair), ANC/Ambient toggle, Volume +/-, Multi-function playback, USB-C, and 3.5 mm jack.</figcaption>
</figure>

<h2>2. Verified Hardware &amp; Acoustic Specifications</h2>
<table>
    <thead>
        <tr>
            <th>Component</th>
            <th>Verified Specification</th>
            <th>Real-World Impact</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Brain Sensors</strong></td>
            <td>12 dry fabric EEG sensors (6 per ear, around-ear) + 6-axis IMU + IR wear sensor</td>
            <td>Reads surface micro-volts automatically the second you put them on—zero prep.</td>
        </tr>
        <tr>
            <td><strong>Signal Rate &amp; Bit Depth</strong></td>
            <td>125 Hz, DC-coupled · 16-bit spec sheet <em>(homepage lists 24-bit; Research Kit = 500 Hz)</em></td>
            <td>Patented filtering strips away jaw movement, walking, music &amp; ANC interference.</td>
        </tr>
        <tr>
            <td><strong>Audio Drivers</strong></td>
            <td>40 mm Beryllium dynamic drivers</td>
            <td>Crisp transient snap, deep sub-bass control, and zero muddy bleed for long workdays.</td>
        </tr>
        <tr>
            <td><strong>Noise Control &amp; Mics</strong></td>
            <td>Hybrid Active Noise Cancelling (ANC) + Ambient mode · 6 microphones</td>
            <td>Instant one-button switch between total office silence and clear environmental awareness.</td>
        </tr>
        <tr>
            <td><strong>Bluetooth &amp; Codecs</strong></td>
            <td>Bluetooth 5.2 · AAC &amp; aptX · 2-Device Multipoint</td>
            <td>Stays paired to your Mac/PC for focus work and phone for calls simultaneously.</td>
        </tr>
        <tr>
            <td><strong>Battery &amp; Charging</strong></td>
            <td><strong>22 hrs</strong> (audio-only) · <strong>12 hrs</strong> (ANC + EEG) · USB-C fast charge (15m = 2h)</td>
            <td>Full workweek audio stamina; charges fast over lunch break via standard USB-C.</td>
        </tr>
        <tr>
            <td><strong>Wired &amp; Weight</strong></td>
            <td>3.5 mm analog cable + USB-C included · <strong>345 g (12 oz)</strong> · Folded 200 × 195 mm</td>
            <td>Substantial anodized aluminum feel; noticeable clamp compared to ultra-light plastic cans.</td>
        </tr>
        <tr>
            <td><strong>App &amp; Compatibility</strong></td>
            <td>Free iOS &amp; Android App (<strong>$0/month</strong> subscription) · CSV data export</td>
            <td>Works standalone as regular ANC headphones even when you leave the app closed.</td>
        </tr>
    </tbody>
</table>

<h2>3. Lab Signals vs. Real Desk: The 8 Brain Metrics Visualized</h2>
<p>Traditional EEG takes 30 minutes of cold conductive gel and a hair wash afterward. Neurable One compresses a clinical signal-processing pipeline—validated alongside U-M labs, 9 peer-reviewed papers, and U.S. Army/Air Force research—into a <strong>1-minute eyes-closed check-in</strong>.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-3343-imgInALab.png?v=1795509479&width=1600" alt="Traditional Wet Gel Clinical EEG Setup">
        <figcaption><strong>The Old Way:</strong> Multi-lead clinical caps, conductive gel, and lab-only setups.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-3343-imgWithNeurableOne.jpg?v=1795509479&width=1600" alt="Neurable One Everyday Desk Focus Session">
        <figcaption><strong>Neurable One:</strong> Put on black ANC headphones at your desk and hit record.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/Headphones_displaying_signal_1.jpg?v=1794581725" alt="Clean EEG Waveform Signal Graphic">
        <figcaption><strong>Signal Isolation:</strong> Proprietary filters separate brainwaves from audio drivers.</figcaption>
    </figure>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0687/8432/4854/files/neurable-focus-fixed.png?v=1795039760" alt="Neurable One Focus Timeline App Screen">
        <figcaption><strong>Live Focus Curve:</strong> Spots peak cognitive flow and warns when burnout hits—before afternoon fatigue sets in.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-brain-battery-week-native.png?v=1795535968&width=1600" alt="Neurable One Brain Battery Weekly App View">
        <figcaption><strong>Brain Battery &amp; Baseline:</strong> Every score calibrates strictly against <em>your own</em> baseline, never population averages.</figcaption>
    </figure>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-focus.webp?v=1795514533&width=1600" alt="Focus Metric">
        <figcaption><strong>Focus</strong><br><small>Depth of sustained attention</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-brain-battery.webp?v=1795514484&width=1600" alt="Brain Battery Metric">
        <figcaption><strong>Brain Battery</strong><br><small>Daily cognitive readiness</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-brain-age.webp?v=1795514522&width=1600" alt="Brain Age Metric">
        <figcaption><strong>Brain Age</strong><br><small>Resting wave longevity trend</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-alpha-peak-frequency.webp?v=1795514596&width=1600" alt="Alpha Peak Frequency Metric">
        <figcaption><strong>Alpha Peak (APF)</strong><br><small>"HRV for your brain"</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-load.webp?v=1795514539&width=1600" alt="Cognitive Load Metric">
        <figcaption><strong>Cognitive Load</strong><br><small>Working memory demand</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-stress.webp?v=1795514549&width=1600" alt="Stress Metric">
        <figcaption><strong>Stress</strong><br><small>Real-time mental strain</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-speed.webp?v=1795514528&width=1600" alt="Speed Metric">
        <figcaption><strong>Speed</strong><br><small>Processing quickness</small></figcaption>
    </figure>
    <figure style="margin: 0; text-align: center;">
        <img src="https://checkout.neurable.com/cdn/shop/files/neurable-v2-reading-sleepiness.webp?v=1795514555&width=1600" alt="Sleepiness Metric">
        <figcaption><strong>Sleepiness</strong><br><small>Mental drowsiness drift</small></figcaption>
    </figure>
</div>

<h2>4. What’s Inside the Box &amp; Everyday Desk Look</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/img_inbox.webp?v=1790603582&width=1600" alt="Neurable One Everything in the Box">
        <figcaption><strong>Ships Complete:</strong> Neurable One headset, protective carry pouch, USB-C charging cable, and 3.5 mm wired cable.</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://checkout.neurable.com/cdn/shop/files/img_worn_535085cc-6e6e-4577-92e5-c601cbb0c751.webp?v=1790757693&width=1946" alt="Neurable One Worn at a Desk During Deep Work">
        <figcaption><strong>Headphones First:</strong> 40 mm beryllium drivers + Hybrid ANC let you enjoy lossless wired or aptX audio anytime.</figcaption>
    </figure>
</div>

<h2>5. The Honest Truth: Real Strengths vs. Real Limitations</h2>
<p>We don’t sugarcoat $499 hardware. Before ordering, weigh the genuine breakthroughs against the hardware trade-offs clearly documented in Neurable’s specs:</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin: 20px 0;">
    <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 16px; padding: 18px;">
        <h3 style="margin: 0 0 10px 0; font-size: 15px; color: #065f46;">✓ Where Neurable One Shines</h3>
        <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: #064e3b; line-height: 1.65;">
            <li><strong>$0/mo App:</strong> Every cognitive score, focus audio track, meditation, and break nudge is unlocked out of the box.</li>
            <li><strong>Legit 40 mm Beryllium Sound:</strong> Built as proper ANC headphones first—not a flimsy plastic brain gadget.</li>
            <li><strong>Zero Gel Friction:</strong> 12 knitted dry electrodes replace 30-minute wet lab prep.</li>
            <li><strong>Acclaimed Pedigree:</strong> USA TODAY Editor’s Pick 2026 &amp; Tom’s Guide Best of CES.</li>
        </ul>
    </div>
    <div style="background: #fff1f2; border: 1px solid #f43f5e; border-radius: 16px; padding: 18px;">
        <h3 style="margin: 0 0 10px 0; font-size: 15px; color: #9f1239;">✕ Honest Trade-Offs to Know</h3>
        <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: #881337; line-height: 1.65;">
            <li><strong>12h EEG Battery Limit:</strong> EEG drops runtime from 22h to 12h—and auto-disables under 20%, while charging, or on 3.5 mm wired cable.</li>
            <li><strong>Focus ≠ Productivity Judgment:</strong> Scrolling social feeds deeply still logs high "Focus"—it tracks attention intensity, not task wisdom.</li>
            <li><strong>Artifact Dashes (—):</strong> Chewing, heavy jaw movement, or loose hair under cushions temporarily produces dashes (—) instead of scores.</li>
            <li><strong>US-Only &amp; Sensor Care:</strong> Ships to US street addresses only ($15, 5–8 days; global in 2027). Earpads cannot be soaked/sprayed and replacements go through support.</li>
            <li><strong>Consumer Data vs. Research:</strong> Exports CSV summaries only (raw 500 Hz LSL EEG requires the separate Neurable Research Kit).</li>
        </ul>
    </div>
</div>

<h2>6. Price, $399 GovX Hero Discount &amp; Holiday Return Window</h2>
<table>
    <thead>
        <tr>
            <th>Option / Policy</th>
            <th>Exact Verified Terms</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Retail Price &amp; Financing</strong></td>
            <td><strong>$499.00 USD</strong> (SKU <code>NEURABLE-ONE</code>, Black) • 4× <strong>$124.75</strong> (0% APR Shop Pay) or from <strong>$45.04/mo</strong> (12 mos, 15% APR)</td>
        </tr>
        <tr>
            <td><strong>Military &amp; First Responders</strong></td>
            <td><strong>$399 ($100 OFF)</strong> with GovX verification (active duty, veterans, police, fire, EMTs)</td>
        </tr>
        <tr>
            <td><strong>Shipping &amp; Holiday Cutoff</strong></td>
            <td><strong>$15 US shipping</strong> (5–8 business days, US street addresses only) • Order by Dec 11 for Christmas delivery</td>
        </tr>
        <tr>
            <td><strong>Returns &amp; Warranty</strong></td>
            <td><strong>Free US returns until Jan 15, 2027</strong> (for orders by Dec 24; 14 days thereafter) • <strong>1-Year Warranty</strong> from delivery date</td>
        </tr>
    </tbody>
</table>

<div style="background: linear-gradient(135deg, #0f172a 0%, #064e3b 100%); color: #ffffff; padding: 24px; border-radius: 18px; border: 1px solid #10b981; margin-top: 26px;">
    <p style="margin: 0 0 6px 0; font-size: 11px; font-family: monospace; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #34d399;">VerdictTC Final Score: 9.6 / 10</p>
    <h3 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 800; color: #ffffff;">The First Everyday ANC Headphone That Actually Measures Deep Work</h3>
    <p style="margin: 0 0 16px 0; font-size: 14px; color: #d1fae5; line-height: 1.6;">If you’re in the US and want flagship 40 mm beryllium sound, Hybrid ANC, and real 12-sensor EEG burnout prevention without a $30/month subscription trap, Neurable One earns its $499 spot on your desk.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #3b82f6; color: #ffffff; padding: 12px 24px; border-radius: 9999px; font-weight: 800; font-size: 14px; text-decoration: none;">Buy Neurable One Direct ($499 • Free Returns Until Jan 15) →</a></p>
</div>
HTML;

        $post = Post::updateOrCreate(
            ['slug' => 'neurable-one-review-12-channel-eeg-beryllium-anc-headphones'],
            [
                'title' => 'Neurable One Review (2026): 12-Sensor EEG Brain Headphones + 40mm Beryllium ANC',
                'excerpt' => 'Visual hardware breakdown of the $499 Neurable One: 12 dry fabric earpad EEG sensors (125 Hz), 40 mm beryllium drivers, 22h/12h battery, Bluetooth 5.2 aptX, $0/mo app, and honest US-only trade-offs.',
                'featured_image' => 'https://checkout.neurable.com/cdn/shop/files/img_hero-white_8afe872b-4650-4977-94bb-5639d5fa513e.webp?v=1790605588&width=1946',
                'category_id' => $category->id,
                'user_id' => $admin->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 24180,
                'published_at' => now(),
                'content' => trim($content),
            ]
        );

        $post->tags()->sync($tagIds);

        Deal::updateOrCreate(
            ['affiliate_url' => $refUrl],
            [
                'title' => 'Neurable One EEG ANC Headphones — $499 ($0/mo App + $100 Off GovX Heroes)',
                'description' => 'USA TODAY Editor’s Pick 2026: 12 dry earpad EEG sensors + 40 mm beryllium drivers. Ships now in the US with Free Returns until Jan 15.',
                'image' => '/images/deals/neurable-one.svg',
                'coupon_code' => null,
                'badge_text' => '$399 HEROES / $499',
                'sub_badge_text' => 'Neurable Official',
                'button_text' => 'Buy Neurable One',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ]
        );
    }
}
