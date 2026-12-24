<?php

namespace Database\Seeders;

use App\Models\Deal;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SpeakOnSeeder extends Seeder
{
    public const POST_SLUG = 'speakon-review-ai-voice-button-iphone';

    public const AFFILIATE_URL = 'https://www.speakon.app/?im_ref=zzoU0ZWIKxyZUKFSHkyP5RPVUkrTWJ3ma1xhxw0&sharedid=&irpid=8420198&irgwc=1&afsrc=1&utm_medium=impact&utm_source=affiliate&utm_campaign=Nguyen%20Huu%20Khanh_8420198';

    /**
     * Seed the SpeakON review and its referral deal.
     *
     * Idempotent: safe to run on production with `php artisan db:seed --class=SpeakOnSeeder`.
     */
    public function run(): void
    {
        $category = CategorySeeder::ensure(CategorySeeder::AI_GADGETS_SLUG);

        Deal::updateOrCreate(
            ['affiliate_url' => self::AFFILIATE_URL],
            [
                'title' => 'SpeakON AI voice button for iPhone: $99 (list price $129)',
                'description' => 'Holiday price through January 4. Includes unlimited voice typing with no subscription. Ships to the 48 contiguous US states.',
                'image' => '/images/deals/speakon.svg',
                'coupon_code' => null,
                'badge_text' => '$99, WAS $129',
                'sub_badge_text' => 'SpeakON store',
                'button_text' => 'See SpeakON',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $tagIds = collect(['SpeakON', 'AI Voice Typing', 'iPhone Accessories', 'MagSafe', 'AI Gadgets'])
            ->map(fn (string $tagName): int => Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            )->id)
            ->all();

        $post = Post::updateOrCreate(
            ['slug' => self::POST_SLUG],
            [
                'title' => 'SpeakON Review: Do You Need an AI Voice Button for Your iPhone?',
                'excerpt' => 'SpeakON is a magnetic iPhone button that turns speech into clean text. We cover the free app, battery life, the December outage, and returns.',
                'featured_image' => 'https://cdn.shopify.com/s/files/1/0696/0706/3626/files/SpeakON_Device_Unlimited_Voice_Typing_black.webp?v=1788868215&width=1080',
                'category_id' => $category->id,
                'user_id' => $this->resolveAuthor()->id,
                'type' => 'review',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => Carbon::create(2026, 12, 24, 6, 45, 0),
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
    <p style="margin: 0; font-size: 15px; color: #0f172a; line-height: 1.6;"><strong>Quick answer:</strong> Try SpeakON’s free app before you buy the button. The app does the same transcription, cleanup, and translation through your iPhone’s microphone. The $99 button makes sense if you dictate every day and want to record while the phone is locked or offline. It depends on SpeakON’s servers, and those went down in December.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 20px 0;">
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Price</span>
        <strong style="display: block; font-size: 18px; color: #34d399; margin-top: 4px;">$99</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Through January 4, then $129</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Voice typing</span>
        <strong style="display: block; font-size: 18px; color: #38bdf8; margin-top: 4px;">Unlimited</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Included with the button</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Works with</span>
        <strong style="display: block; font-size: 18px; color: #fbbf24; margin-top: 4px;">iPhone only</strong>
        <span style="font-size: 11px; color: #cbd5e1;">iOS 16 or later, no Android</span>
    </div>
    <div style="background: #0f172a; color: #ffffff; padding: 14px; border-radius: 14px;">
        <span style="display: block; font-size: 10px; font-family: monospace; text-transform: uppercase; color: #94a3b8;">Rated battery</span>
        <strong style="display: block; font-size: 18px; color: #ffffff; margin-top: 4px;">10+ hours</strong>
        <span style="font-size: 11px; color: #cbd5e1;">Standby fell short in two tests</span>
    </div>
</div>

<div style="background: #fffbeb; border: 1px solid #fde68a; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 13px; color: #78350f;">
    <strong>How we reviewed it:</strong> We have not used SpeakON. In December 2026 we read its product pages, help center, refund policy, and terms, plus full reviews from TechCrunch, 9to5Mac, and Serious Insights.
</div>

<div style="background: #fef2f2; border: 1px solid #fecaca; padding: 14px 16px; border-radius: 12px; margin: 18px 0; font-size: 14px; color: #7f1d1d;">
    <strong>SpeakON had an outage this month.</strong> The company says service came back on December 22, 2026, after an “extended service interruption”. Its notice does not explain the cause. The button records by itself, but SpeakON’s servers turn the recording into text, so an outage affects the button as well as the app.
</div>

<h2>What is SpeakON?</h2>
<p>SpeakON is a 25-gram square that sticks to the back of an iPhone. Hold its button, talk, and let go. The app removes filler words, adds punctuation, and types the result where your cursor is. If no text field is open, it saves a note. SpeakON comes from the company behind Notta, a transcription service.</p>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 20px 0;">
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0696/0706/3626/files/SpeakON_Hardware_Navy_Blue2.webp?v=1783415328&amp;width=800" alt="SpeakON voice button in navy blue, showing the round record button" loading="lazy">
        <figcaption>SpeakON in navy blue</figcaption>
    </figure>
    <figure style="margin: 0;">
        <img src="https://cdn.shopify.com/s/files/1/0696/0706/3626/files/In_Box_black.webp?v=1789384632&amp;width=800" alt="SpeakON box contents: device, USB-C cable, magnetic ring, and printed guides" loading="lazy">
        <figcaption>In the box: button, USB-C cable, magnetic ring, and guides</figcaption>
    </figure>
</div>

<h2>Do you need the button, or just the app?</h2>
<table>
    <thead>
        <tr>
            <th>Feature</th>
            <th>Free app</th>
            <th>App with Pro</th>
            <th>Button</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Price</strong></td>
            <td>$0</td>
            <td>$9.99 a month or $89.99 a year</td>
            <td>$99 once ($129 after January 4)</td>
        </tr>
        <tr>
            <td><strong>Voice typing</strong></td>
            <td>2,000 words a week</td>
            <td>Unlimited</td>
            <td>Unlimited</td>
        </tr>
        <tr>
            <td><strong>Microphone</strong></td>
            <td>iPhone</td>
            <td>iPhone</td>
            <td>Its own</td>
        </tr>
        <tr>
            <td><strong>Records with the phone locked or offline</strong></td>
            <td>Not advertised</td>
            <td>Not advertised</td>
            <td>Yes, up to 5 minutes at a time</td>
        </tr>
        <tr>
            <td><strong>Agent credits</strong></td>
            <td>5,000 a week</td>
            <td>5,000 a week</td>
            <td>5,000 a week</td>
        </tr>
    </tbody>
</table>
<p>SpeakON has doubled the weekly word and credit limits through February 28, 2027, to make up for the outage. At $99, the button costs less than a year of monthly Pro payments. SpeakON’s own help center says you can skip the device if you mostly dictate with your phone open.</p>
<p>The unlimited plan is tied to the button. If you sell it or unpair it, your account goes back to the free limits.</p>

<h2>What reviewers found</h2>
<ul>
    <li><strong>Text cleanup:</strong> 9to5Mac liked the tone settings and the translation from Portuguese to English. TechCrunch found some edits unnecessary, such as “complex” becoming “tricky”, and turned the tone feature off.</li>
    <li><strong>Microphone:</strong> 9to5Mac said it was nearly flawless in a quiet office. Both sites had trouble in noisy places and had to hold it closer.</li>
    <li><strong>Battery:</strong> SpeakON claims up to two weeks of standby. TechCrunch got a few days. 9to5Mac also saw it drain fast, on a prototype with a smaller battery than the one now sold.</li>
    <li><strong>Fit:</strong> Serious Insights could not use a MagSafe car mount or a case stand with the button attached.</li>
</ul>
<p>TechCrunch and 9to5Mac tested it in April 2026, so later updates may have changed some of this. SpeakON’s store shows 369 reviews and none below four stars. We gave the press reviews more weight.</p>

<h2>What can SpeakON Agent do?</h2>
<p>Agent is a beta feature that turns a spoken request into a task, such as a calendar event, a reminder, or a draft in Gmail or Slack. It asks you to approve an email before it goes out. It uses weekly credits, and the button does not include unlimited credits. SpeakON says some advanced Agent features may cost extra.</p>

<h2>Privacy: read the terms before you dictate work notes</h2>
<p>SpeakON says it encrypts your data, does not sell it, and does not train AI models on it. Its keyboard needs the iPhone’s “Allow Full Access” permission, and your speech is processed in the cloud.</p>
<p>The store has a page aimed at doctors. The terms of service, however, say SpeakON is not designed for confidential or highly sensitive information, and they list health information and trade secrets as examples. We would not use it for patient notes or legal work.</p>

<h2>Returns and shipping</h2>
<ul>
    <li>You have 30 days from delivery to ask for a return. Email support first and send a short video of the device.</li>
    <li>If you change your mind, you pay for return shipping. SpeakON’s prepaid label costs $12.50.</li>
    <li>The policy has stricter rules for bundles. Once you open the box or turn the device on, a bundle no longer qualifies for a full change-of-mind refund. The policy does not say if a button with the included Pro plan counts as a bundle, so ask support by email before you order.</li>
    <li>SpeakON ships only to the 48 contiguous US states. Shipping is free and takes 2 to 7 business days.</li>
</ul>

<h2>Verdict</h2>
<p>SpeakON does one job well enough for people who already like dictating: it gets a thought into clean text with one press. Install the free app and use it for a week. If you keep reaching for it, the button saves you the subscription and lets you record without unlocking your phone. If you use Android, work in noisy places, or handle confidential information, skip it.</p>

<div style="background: #ecfdf5; border: 2px solid #10b981; padding: 22px; border-radius: 18px; margin-top: 28px;">
    <h3 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 800; color: #064e3b;">SpeakON for $99 through January 4</h3>
    <p style="margin: 0 0 14px 0; font-size: 14px; color: #065f46;">The list price is $129. Two or more cost $89 each, and a set with the magnetic lanyard costs $109. Unlimited voice typing is included.</p>
    <p style="margin: 0;"><a href="{$refUrl}" target="_blank" rel="noopener noreferrer nofollow" style="display: inline-block; background-color: #0f172a; color: #ffffff; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 14px; text-decoration: none;">Go to SpeakON</a></p>
</div>
HTML);
    }
}
