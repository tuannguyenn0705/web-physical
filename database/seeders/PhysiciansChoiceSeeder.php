<?php

namespace Database\Seeders;

use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhysiciansChoiceSeeder extends Seeder
{
    public const POST_SLUG = 'physicians-choice-60-billion-probiotic-review';

    public const AFFILIATE_URL = 'https://www.physicianschoice.com/NGUYN63732';

    /**
     * Seed the Physician’s Choice review and its referral deal.
     *
     * Idempotent: safe to run on production with `php artisan db:seed --class=PhysiciansChoiceSeeder`.
     */
    public function run(): void
    {
        $category = CategorySeeder::ensure(CategorySeeder::FITNESS_SLUG);

        Deal::updateOrCreate(
            ['affiliate_url' => self::AFFILIATE_URL],
            [
                'title' => 'Physician’s Choice 60 Billion Probiotic from $23.98 a bottle',
                'description' => 'That price is for three bottles without a subscription. One bottle costs $29.97. Refunds within 60 days, and you keep the bottle.',
                'image' => '/images/deals/physicians-choice.svg',
                'coupon_code' => null,
                'badge_text' => 'SAVE 20% ON 3',
                'sub_badge_text' => 'Physician’s Choice store',
                'button_text' => 'See price',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $tagIds = collect(['Physician’s Choice', 'Probiotics', 'Supplements', 'Gut Health', 'Digestive Health'])
            ->map(fn (string $tagName): int => Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            )->id)
            ->all();

        $post = Post::updateOrCreate(
            ['slug' => self::POST_SLUG],
            [
                'title' => 'Physician’s Choice 60 Billion Probiotic Review: Is It Worth $30?',
                'excerpt' => 'Physician’s Choice 60 Billion Probiotic costs $29.97 for 30 days. We checked the strain research, refund policy, subscription complaints, and FTC letter.',
                'featured_image' => 'https://physicianschoice.com/cdn/shop/files/1_-_60_Billion_Probiotic_Carousel_-_30CT.jpg?v=1742250636&width=1200',
                'category_id' => $category->id,
                'user_id' => $this->resolveAuthor()->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::create(2026, 12, 25, 4, 0, 0),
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
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> Physician’s Choice 60 Billion Probiotic is a fair one-bottle experiment if you are healthy and have occasional gas or irregular bowel movements. It costs $29.97 for 30 days, and you can get a refund within 60 days without sending it back. The research on probiotics for healthy adults is limited, so don’t count on it to fix bloating.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Price</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$29.97</strong>
        <span style="font-size: 11px; color: #cbd5e1;">30 capsules, $1 a day</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Strains with a studied dose</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">4 of 10</strong>
        <span style="font-size: 11px; color: #cbd5e1;">By the company’s own list</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Refund</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">60 days</strong>
        <span style="font-size: 11px; color: #cbd5e1;">You keep the bottle</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Trustpilot</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">4.8 / 5</strong>
        <span style="font-size: 11px; color: #cbd5e1;">704 reviews</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We have not taken this supplement. In December 2026 we read the product page, label, strain notes, and refund policy, plus Fortune’s review, a Federal Trade Commission letter, 28 low-rated Trustpilot reviews, and summaries of published probiotic research.
</div>

<div style="background: #fef2f2; border: 1px solid #fecaca; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 14px; color: #7f1d1d;">
    <strong>Ask a doctor first if you are seriously ill or have a weakened immune system.</strong> The US National Institutes of Health says probiotics carry a higher risk of harm, including infection, for these groups. Physician’s Choice also tells people who are pregnant or breastfeeding to ask first. See a doctor about bloating that does not go away, blood in your stool, or weight loss you can’t explain.
</div>

<h2>What is in the capsule?</h2>
<p>Each capsule has 60 billion CFUs, which is a count of live bacteria, from 10 strains. It also has 150 mg of prebiotic fiber. You take one a day, with or without food, and it does not need a refrigerator. The company says the 60 billion count holds until the expiration date.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://physicianschoice.com/cdn/shop/files/pc26-60b-hands-capsule-clean.png?v=8251486397627662442&amp;width=800" alt="Hands holding a Physician’s Choice 60 Billion Probiotic bottle and one capsule" loading="lazy">
        <figcaption>The dose is one capsule a day</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://physicianschoice.com/cdn/shop/files/60_Billion_Probiotic_Carousel_0bdf54b0-23ba-45ec-a1af-136e33bb76e6.jpg?v=1774032190&amp;width=800" alt="Supplement Facts label for Physician’s Choice 60 Billion Probiotic, listing 10 species and 150 mg of prebiotics" loading="lazy">
        <figcaption>The label gives one total for all 10 strains</figcaption>
    </figure>
</div>

<h2>Does the evidence support it?</h2>
<p>We found no published trial of the finished product. Physician’s Choice does publish notes on each strain, and they are more careful than its sales page.</p>
<table>
    <thead>
        <tr>
            <th>What the company’s notes say</th>
            <th>Strains</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Studied alone, with a known daily dose</strong></td>
            <td>Lpc-37 (17 billion CFUs, stress), Ls-33 (20 billion, immune marker), Bl-04 (2 billion, immune support), Lp-115 (1 billion, blood sugar)</td>
        </tr>
        <tr>
            <td><strong>Studied only as part of a blend</strong></td>
            <td>Lc-11, La-14, Bb-06, Bl-05, Lb-87</td>
        </tr>
        <tr>
            <td><strong>No studies yet</strong></td>
            <td>Bb-18</td>
        </tr>
    </tbody>
</table>
<p>The label does not say how much of each strain you get, so you can’t check if a capsule matches the studied doses. None of the four doses listed was for bloating in adults.</p>
<p>Independent research on probiotics in general gives a mixed picture:</p>
<ul>
    <li><strong>Regularity:</strong> a review of 45 studies in healthy adults found support for better stool consistency and bowel movements. It found no lasting change in gut bacteria.</li>
    <li><strong>Bloating:</strong> an analysis of 13 trials of <em>Bifidobacterium lactis</em>, one of the species in this blend, found more frequent bowel movements in healthy adults but no improvement in bloating or abdominal pain.</li>
    <li><strong>Irritable bowel syndrome:</strong> an analysis of 82 trials found that some probiotics may help, but rated most of the evidence as low or very low certainty.</li>
</ul>

<h2>How long should you give it?</h2>
<p>The product page gives several answers. It says most people notice results between day 3 and day 10, then says two to four weeks, and says the best results come after a few months. One bottle lasts 30 days, which covers the two-to-four-week estimate. Write down your symptoms each week, and decide when the bottle is empty, while you can still get a refund.</p>

<h2>Physician’s Choice prices</h2>
<table>
    <thead>
        <tr>
            <th>30-capsule bottles</th>
            <th>One-time price</th>
            <th>Subscription price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1 bottle</strong></td>
            <td>$29.97</td>
            <td>$24.97 every month</td>
        </tr>
        <tr>
            <td><strong>2 bottles</strong></td>
            <td>$53.96</td>
            <td>$45.98 every 2 months</td>
        </tr>
        <tr>
            <td><strong>3 bottles</strong></td>
            <td>$71.94</td>
            <td>$53.97 every 3 months</td>
        </tr>
    </tbody>
</table>
<p>When we opened the page, three bottles were already selected for $71.94. Pick one bottle if you only want to try it. Shipping costs $4.99 on orders under $35, so a single bottle comes to $34.96 before tax.</p>

<h2>Refunds and subscriptions</h2>
<p>The refund policy is the best part of this offer. You can ask for all your money back within 60 days of purchase, and you don’t have to return anything. The company says refunds take 10 to 14 business days.</p>
<p>Subscriptions need more care. Physician’s Choice says it emails you three days before each renewal and lets you cancel in your account. We read 28 one-star and two-star reviews on Trustpilot, and nine were about subscriptions, unexpected charges, or trouble cancelling. Several of those buyers could not find the cancel option. If you subscribe, find that option on the first day and save the confirmation when you cancel.</p>

<h2>Is Physician’s Choice trustworthy?</h2>
<ul>
    <li><strong>Doctors:</strong> the company lists an eight-person advisory board that includes two gastroenterologists. It also includes naturopaths and a nutritionist. These are people who work with the brand, so their praise is not an independent opinion.</li>
    <li><strong>Testing:</strong> it says outside labs, including Eurofins, check every lot. We found no lab reports on the pages we read.</li>
    <li><strong>Independent results:</strong> ConsumerLab has tested one Physician’s Choice product, but the result is for paying members only, so we can’t report it. Fortune’s tester gave the 60 Billion Probiotic 4.5 out of 5 and noted that it costs more than others they tried.</li>
    <li><strong>Past advertising:</strong> in April 2021 the Federal Trade Commission sent the company a warning letter. It said blog posts on the site unlawfully advertised its probiotics as treating or preventing COVID-19. The letter was about advertising and did not question what is in the capsules.</li>
</ul>
<p>The FDA does not approve supplements before they go on sale.</p>

<h2>Verdict</h2>
<p>The refund policy makes this a low-risk way to find out if a probiotic helps you. The science does not promise that it will. Buy one bottle without a subscription, and ask for a refund if nothing has changed when it is empty. If you already eat yogurt or other fermented food and your digestion is fine, you can skip it.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">Physician’s Choice 60 Billion Probiotic, $29.97</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">The link opens the full store. Choose 60 Billion Probiotic, then select one bottle and “One-time purchase”.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to Physician’s Choice</a></p>
</div>
HTML);
    }
}
