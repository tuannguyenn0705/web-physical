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

class MemoMindSeeder extends Seeder
{
    public const POST_SLUG = 'memomind-one-review-ai-glasses-no-camera';

    public const AFFILIATE_URL = 'https://www.memo-mind.com/en-global?im_ref=zzoU0ZWIKxyZUKFSHkyP5RPVUkrWL%3AT%3Aa1xhxw0&sharedid=&irpid=8420198&irgwc=1&afsrc=1&utm_source=impact&utm_medium=affiliate';

    /**
     * Seed the MemoMind One review and its referral deal.
     *
     * Idempotent: safe to run on production with `php artisan db:seed --class=MemoMindSeeder`.
     */
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'edc-travel-gear'],
            [
                'name' => 'Everyday Carry & Travel',
                'description' => 'Reviews of AI glasses, travel cameras, power banks, wireless chargers, and carry-on bags.',
                'order' => 5,
                'is_active' => true,
            ]
        );

        Deal::updateOrCreate(
            ['affiliate_url' => self::AFFILIATE_URL],
            [
                'title' => 'MemoMind One AI glasses from $499 (list price $599)',
                'description' => 'Display glasses with captions, translation, and a teleprompter, and no camera. The core tools need no subscription.',
                'image' => '/images/deals/memomind.svg',
                'coupon_code' => null,
                'badge_text' => 'FROM $499',
                'sub_badge_text' => 'MemoMind store',
                'button_text' => 'See MemoMind One',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $tagIds = collect(['MemoMind One', 'AI Glasses', 'Smart Glasses', 'Live Translation', 'Wearables'])
            ->map(fn (string $tagName): int => Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            )->id)
            ->all();

        $post = Post::updateOrCreate(
            ['slug' => self::POST_SLUG],
            [
                'title' => 'MemoMind One Review: $499 AI Glasses With a Display and No Camera',
                'excerpt' => 'MemoMind One shows captions, translation, and notes in front of both eyes, with no camera. We cover battery, prescriptions, Memo+, and the Even G2.',
                'featured_image' => 'https://www.memo-mind.com/cdn/shop/files/banner_0425.webp?v=1777296152&width=1600',
                'category_id' => $category->id,
                'user_id' => $this->resolveAuthor()->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::create(2026, 12, 20, 9, 15, 0),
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
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> MemoMind One is a good choice if you want captions, translation, or a teleprompter in your glasses and do not want a camera on your face. It costs $499, and the main tools need no subscription. Look elsewhere if you need progressive lenses, a plus prescription, or a color display.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Price</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$499</strong>
        <span style="font-size: 11px; color: #cbd5e1;">List price $599</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Weight</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">46.6 g</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Gotham frame, plain lenses</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Battery</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">16 hours</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Rated, mixed use</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Camera</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">None</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Three microphones, speakers</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We have not worn these glasses. In December 2026 we read MemoMind’s product page, FAQ, and after-sales policy, plus the full Geeky Gadgets comparison with the Even G2. For Gizmodo, Engadget, GameRevolution, and Tom’s Guide, we used search excerpts, not the full reviews.
</div>

<h2>What MemoMind One does</h2>
<p>These are regular-looking glasses with a small green display in each lens. The display sits at a virtual distance of 1 to 5 meters, so you can read a line of text while looking at the person in front of you. MemoMind is a brand of XGIMI, the projector company.</p>
<p>Eight tools come with the glasses at no extra cost:</p>
<ul>
    <li>AI Translator and AI Captions, for conversations</li>
    <li>AI Recorder and Idea Notes, for meetings and reminders</li>
    <li>AI Teleprompter, for talks and video</li>
    <li>Memo AI, a voice assistant that runs on Google Gemini</li>
    <li>Calendar, and Maps for walking and cycling (there are no driving directions)</li>
</ul>
<p>MemoMind’s own pages disagree about languages. The homepage lists 53 for translation, and the FAQ says “26+”. Check that yours is supported before you buy.</p>

<h2>Frames</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://www.memo-mind.com/cdn/shop/files/312a5c1cc3a254d07060071255dd80bb_8bf1006f-9587-4bcf-90dd-fee55b2d24a3.png?v=1779098127&amp;width=800" alt="MemoMind One smart glasses in the Gotham frame" loading="lazy">
        <figcaption>Gotham</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://www.memo-mind.com/cdn/shop/files/nomad_glass.webp?v=1777296839&amp;width=1040" alt="MemoMind One smart glasses in the Nomad frame" loading="lazy">
        <figcaption>Nomad</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://www.memo-mind.com/cdn/shop/files/round_glass.webp?v=1777296839&amp;width=1040" alt="MemoMind One smart glasses in the round Archive frame" loading="lazy">
        <figcaption>Archive</figcaption>
    </figure>
</div>
<p>The frames use titanium, a magnesium-aluminum alloy, and acetate. A clip-on sunglasses lens costs $69. The glasses resist splashes, but do not swim or shower in them.</p>

<h2>MemoMind One vs. Even G2</h2>
<p>The Even G2 is the closest rival, since it also has a display and no camera. Geeky Gadgets compared the two in July 2026 and preferred MemoMind at its early price of $399. At equal prices, it called the choice difficult.</p>
<table>
    <thead>
        <tr>
            <th>Feature</th>
            <th>MemoMind One</th>
            <th>Even G2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Price</strong></td>
            <td>$499</td>
            <td>$599</td>
        </tr>
        <tr>
            <td><strong>Weight</strong></td>
            <td>46.6 g</td>
            <td>36 g</td>
        </tr>
        <tr>
            <td><strong>Speakers</strong></td>
            <td>Yes, tuned by Harman</td>
            <td>No</td>
        </tr>
        <tr>
            <td><strong>Rated battery life</strong></td>
            <td>16 hours</td>
            <td>12 hours</td>
        </tr>
        <tr>
            <td><strong>Peak brightness</strong></td>
            <td>2,000 nits</td>
            <td>1,200 nits</td>
        </tr>
        <tr>
            <td><strong>Field of view</strong></td>
            <td>25°</td>
            <td>27.5°</td>
        </tr>
        <tr>
            <td><strong>Camera</strong></td>
            <td>No</td>
            <td>No</td>
        </tr>
    </tbody>
</table>
<p>The Even G2 is about 10 grams lighter and has more third-party apps. MemoMind One lasts longer, gets brighter, and can play music and calls through its own speakers.</p>

<h2>What reviewers found</h2>
<ul>
    <li>Gizmodo called the display sharp and bright. An hour of podcasts at half volume used 7% of the battery. Notifications sometimes arrived twice, once on the phone and once on the glasses.</li>
    <li>Engadget found the glasses comfortable. Like Gizmodo, it was put off by the feature that records through the day.</li>
    <li>GameRevolution liked the open-ear sound and said the battery just about reaches 16 hours. It wants better controls and AI.</li>
    <li>Tom’s Guide noticed that people around you can see a faint green glow at some angles.</li>
</ul>

<h2>Do you need Memo+?</h2>
<p>No. Memo+ costs $19.99 a month and adds Moments, Up Next, and Memo AI+. These use what the glasses hear during your day to make summaries and suggestions. Captions, translation, notes, and the teleprompter work without it.</p>
<p>If you do turn on all-day recording, tell the people you are with. Some US states and many countries require everyone’s consent to record a conversation.</p>

<h2>Prescription lenses</h2>
<table>
    <thead>
        <tr>
            <th>Question</th>
            <th>MemoMind’s answer</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Supported range</strong></td>
            <td>Single vision, sphere −6.00 to 0.00, cylinder up to −2.00</td>
        </tr>
        <tr>
            <td><strong>Not supported</strong></td>
            <td>Plus prescriptions, bifocals, progressives, and photochromic lenses</td>
        </tr>
        <tr>
            <td><strong>ZEISS XRRX version</strong></td>
            <td>$779 before tax, US only, in the Archive and Gotham frames</td>
        </tr>
        <tr>
            <td><strong>Returns</strong></td>
            <td>Final sale once lens production starts, unless the glasses are defective</td>
        </tr>
    </tbody>
</table>

<h2>Shipping, returns, and warranty</h2>
<ul>
    <li>Shipping is calculated at checkout, and you pay any import duties.</li>
    <li>You can return non-prescription glasses within 14 days in most regions, though not in Japan. You pay the return shipping.</li>
    <li>MemoMind replaces glasses with a quality fault within 30 days, and the limited warranty lasts one year.</li>
    <li>The app needs iOS 15 or later. MemoMind sets no minimum Android version, but says older phones may not work.</li>
</ul>

<h2>Verdict</h2>
<p>We recommend MemoMind One to people who will use captions, translation, or the teleprompter most weeks. At $499 it costs $100 less than the Even G2, and it has speakers and a longer battery rating. Try the free tools first and leave Memo+ alone until you know you want it. If you need prescription lenses, check your numbers carefully, because you cannot return them for a change of mind.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">Check today’s MemoMind One price</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">It was $499 when we last checked in December 2026.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to MemoMind</a></p>
</div>
HTML);
    }
}
