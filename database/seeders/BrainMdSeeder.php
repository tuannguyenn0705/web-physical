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

class BrainMdSeeder extends Seeder
{
    public const POST_SLUG = 'brainmd-review-happy-saffron-plus-price-evidence-subscription';

    public const AFFILIATE_URL = 'https://www.brainmd.com/ARABELA92241';

    /**
     * Seed the BrainMD review and its referral deal.
     *
     * Idempotent: safe to run on production with `php artisan db:seed --class=BrainMdSeeder`.
     */
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'fitness-recovery-tech'],
            [
                'name' => 'Fitness & Recovery Tech',
                'description' => 'Reviews of smart rings, fitness bands, body composition scales, and GPS watches, including subscription costs.',
                'order' => 6,
                'is_active' => true,
            ]
        );

        Deal::updateOrCreate(
            ['affiliate_url' => self::AFFILIATE_URL],
            [
                'title' => 'BrainMD supplements: 15% off with our link',
                'description' => 'Close the email sign-up, then click “Claim My Discount”. The store creates a code and applies it at checkout.',
                'image' => '/images/deals/brainmd.svg',
                'coupon_code' => null,
                'badge_text' => '15% OFF',
                'sub_badge_text' => 'BrainMD store',
                'button_text' => 'Get 15% off',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $tagIds = collect(['BrainMD', 'Happy Saffron Plus', 'Supplements', 'Saffron', 'Brain Health'])
            ->map(fn (string $tagName): int => Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            )->id)
            ->all();

        $post = Post::updateOrCreate(
            ['slug' => self::POST_SLUG],
            [
                'title' => 'BrainMD Review: Does Happy Saffron Plus Work, and Is It Worth $54?',
                'excerpt' => 'BrainMD’s Happy Saffron Plus costs $53.95 a month. We checked the saffron study behind its 72% claim, the drug warnings, and how to cancel.',
                'featured_image' => 'https://brainmd.com/cdn/shop/files/HappySaffronPlus_PDPImage1_WithCapsules.png?v=1794356118&width=1200',
                'category_id' => $category->id,
                'user_id' => $this->resolveAuthor()->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::create(2026, 12, 23, 8, 30, 0),
                'content' => $this->content(),
            ]
        );

        $post->tags()->sync($tagIds);
    }

    /**
     * Reuse the admin account as author without ever hardcoding a password.
     */
    protected function resolveAuthor(): User
    {
        $adminEmail = (string) config('app.admin_email');

        return User::where('email', $adminEmail)->first()
            ?? User::first()
            ?? User::create([
                'name' => 'VerdictTC Editorial',
                'email' => $adminEmail,
                'password' => bcrypt(Str::random(40)),
                'email_verified_at' => now(),
            ]);
    }

    protected function content(): string
    {
        $refUrl = e(self::AFFILIATE_URL);

        return trim(<<<HTML
<div style="background: #f8fafc; border-left: 4px solid #10b981; padding: 18px 20px; border-radius: 14px; margin-bottom: 22px;">
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> Happy Saffron Plus is a reasonable supplement to try for mild low mood if $53.95 a month fits your budget and you take no antidepressants. Its saffron extract beat a placebo in trials, but by a modest margin. Buy one bottle first. BrainMD’s subscriptions save money, but cancelling them is a frequent complaint.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Price</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$53.95</strong>
        <span style="font-size: 11px; color: #cbd5e1;">30 days, about $1.80 a day</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Improved in trial</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">72% vs. 54%</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Saffron vs. placebo</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Returns</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">60 days</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Shipping is not refunded</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Trustpilot</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">2.8 / 5</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Only 23 reviews</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We have not taken these supplements. In December 2026 we read BrainMD’s product pages, label, return policy, and subscription terms, its Trustpilot profile, and the abstracts of the main saffron and curcumin studies.
</div>

<div style="background: #fef2f2; border: 1px solid #fecaca; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 14px; color: #7f1d1d;">
    <strong>If you take medication, ask your doctor first.</strong> BrainMD says saffron may affect serotonin and tells people on antidepressants to check with a professional. Its Serotonin Mood Support and NeuroLink contain 100 mg of 5-HTP, and BrainMD says not to use them with antidepressants or MAOIs. Never stop a prescription to switch to a supplement.
</div>

<h2>What is BrainMD?</h2>
<p>BrainMD is the supplement company of Daniel Amen, the psychiatrist who founded Amen Clinics. It sells capsules, gummies, and powders for mood, memory, focus, and sleep. Happy Saffron Plus has a 4.7 average from 1,162 reviews on BrainMD’s own store.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://brainmd.com/cdn/shop/files/brainmd-happy-saffron-plus-gummies-mood-support-supplement.png?v=1794252474&amp;width=800" alt="BrainMD Happy Saffron Plus Gummies bottle" loading="lazy">
        <figcaption>Happy Saffron Plus Gummies</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://brainmd.com/cdn/shop/files/Peak_Energy_Both_PDP_Image_1.png?v=1766515213&amp;width=800" alt="BrainMD Peak Energy capsules and powder" loading="lazy">
        <figcaption>Peak Energy</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://brainmd.com/cdn/shop/files/brainmd-relaxing-lavender-l-theanine-supplement.png?v=1794252475&amp;width=800" alt="BrainMD Relaxing Lavender and L-Theanine box" loading="lazy">
        <figcaption>Relaxing Lavender + L-Theanine</figcaption>
    </figure>
</div>

<h2>Does the saffron in Happy Saffron Plus work?</h2>
<p>BrainMD says 72% of people in the largest saffron trial had a meaningful improvement in mood. That number is real, but the product page leaves out the placebo group, where 54% improved too.</p>
<ul>
    <li><strong>The 2025 trial:</strong> 202 adults with low mood took 28 mg of affron saffron or a placebo for 12 weeks. Depression scores improved more with saffron. The other planned measures, including sleep, showed no difference between the groups. Two of the five authors work for the company that makes affron.</li>
    <li><strong>Earlier research:</strong> a 2019 analysis pooled nine trials and found saffron worked better than a placebo for mild to moderate depression. A 2020 analysis of 12 studies agreed, and asked for larger and longer trials.</li>
    <li><strong>The curcumin:</strong> a trial of 60 healthy adults aged 60 to 85 found better working memory one hour after 400 mg of Longvida. We don’t know if younger people would get the same result.</li>
</ul>
<p>Happy Saffron Plus contains 30 mg of affron and 400 mg of Longvida, so its doses are about the same as in those studies. We found no published trial of the finished product, which combines them with zinc.</p>

<h2>What is on the label</h2>
<table>
    <thead>
        <tr>
            <th>Ingredient</th>
            <th>Per 3 capsules</th>
            <th>Worth knowing</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>affron saffron extract</strong></td>
            <td>30 mg</td>
            <td>Trials used 28 mg a day</td>
        </tr>
        <tr>
            <td><strong>Longvida curcumin extract</strong></td>
            <td>400 mg</td>
            <td>Contains 92 mg of curcuminoids</td>
        </tr>
        <tr>
            <td><strong>Zinc</strong></td>
            <td>20 mg</td>
            <td>182% of the daily value, so check your multivitamin too</td>
        </tr>
    </tbody>
</table>
<p>The FDA does not approve supplements before they go on sale. BrainMD says Intertek, an outside lab, tests Happy Saffron Plus. The company’s home page says “Third-Party Tested”, but its quality page says that covers only some products so far. Check the page of the product you want.</p>

<h2>BrainMD prices</h2>
<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>What is in it</th>
            <th>One-time price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Happy Saffron Plus</strong></td>
            <td>Saffron, curcumin, and zinc</td>
            <td>$53.95</td>
        </tr>
        <tr>
            <td><strong>Happy Saffron Plus Gummies</strong></td>
            <td>The same three ingredients, 2 gummies a day</td>
            <td>$53.95</td>
        </tr>
        <tr>
            <td><strong>Peak Energy capsules</strong></td>
            <td>200 mg paraxanthine (made from caffeine) and 400 mg ATP</td>
            <td>$41.95</td>
        </tr>
        <tr>
            <td><strong>Relaxing Lavender + L-Theanine</strong></td>
            <td>200 mg L-theanine and 40 mg lavender oil powder</td>
            <td>$39.95</td>
        </tr>
        <tr>
            <td><strong>Omega-3 Power (60 count)</strong></td>
            <td>860 mg EPA and 580 mg DHA per 2 softgels</td>
            <td>$28.95</td>
        </tr>
    </tbody>
</table>
<p>A monthly subscription to Happy Saffron Plus costs $45.86, which is 15% off. Our link also offers 15% off, so you can pay about the same for a single bottle without subscribing. US shipping is free on orders over $75.</p>

<h2>Read this before you subscribe</h2>
<ul>
    <li>BrainMD says only customers in California and New York can cancel online. Everyone else has to email, call, or use live chat.</li>
    <li>The 60-day return window also applies to a six-month supply. After day 60 you cannot return the bottles you have not opened.</li>
    <li>Free trials turn into a paid monthly subscription after 14 days, or 21 days for Brain &amp; Memory Power Boost.</li>
</ul>

<h2>What buyers say</h2>
<p>Trustpilot shows 2.8 out of 5 from 23 reviews, and 52% of them give one star. We read all 23. Nine complain about subscriptions or cancelling, and three of those buyers say they were sent more orders after they cancelled. The positive reviews mostly praise the products, and one is from a BrainMD employee. That is too few reviews to judge the whole company, but the subscription complaints run from 2024 to October 2026.</p>

<h2>Is Daniel Amen a reliable source?</h2>
<p>He is a psychiatrist, and he is also a controversial one. Amen Clinics uses SPECT brain scans to help diagnose mental health conditions. McGill University’s Office for Science and Society wrote in February 2026 that no randomized, blinded trial supports that use of the scans. BrainMD’s line “Informed by 300,000+ Brain Scans” does not show that a supplement works, so judge each product by its ingredients and doses.</p>

<h2>Verdict</h2>
<p>Happy Saffron Plus uses studied ingredients at about the doses that were studied. The likely benefit is modest, the price is high, and the subscription terms favor BrainMD. If you want to try it, order one bottle, give it up to 12 weeks if it suits you, and stop if you notice nothing. If low mood lasts more than two weeks or gets in the way of daily life, see a doctor.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">Get 15% off at BrainMD</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">Close the email sign-up if it appears, then click “Claim My Discount”. The store creates a code and says it applies at checkout. Sale prices may not combine with codes.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to BrainMD</a></p>
</div>
HTML);
    }
}
