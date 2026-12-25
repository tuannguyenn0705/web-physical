<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'category_id',
        'user_id',
        'status',
        'type',
        'views_count',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    // Danh mục
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Tác giả
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Tags
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // Bình luận
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Scope: bài đã xuất bản
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    // Scope: bài nổi bật
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope: theo loại bài
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Tăng lượt xem
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Byline shown when an article is published from the shared admin account.
     */
    public const EDITORIAL_BYLINE = 'VerdictTC Editorial';

    /**
     * Public author name. The internal admin account name is never shown to readers.
     */
    public function bylineName(): string
    {
        $authorName = trim((string) $this->author?->name);

        return $authorName === '' || str_contains(strtolower($authorName), 'admin')
            ? self::EDITORIAL_BYLINE
            : $authorName;
    }

    /**
     * Find the affiliate deal that belongs to the product reviewed in this article.
     *
     * @param  iterable<Deal>  $deals
     */
    public function findMatchingDeal(iterable $deals): ?Deal
    {
        $dealKeyword = $this->matchingDealKeyword();

        if ($dealKeyword === null) {
            return null;
        }

        return collect($deals)->first(
            fn (Deal $deal): bool => str_contains(strtolower($deal->title.' '.$deal->affiliate_url), $dealKeyword)
        );
    }

    /**
     * Keyword used to match a product-specific affiliate deal when available.
     */
    public function matchingDealKeyword(): ?string
    {
        $slug = strtolower((string) $this->slug);

        foreach (self::DEAL_KEYWORDS_BY_SLUG_FRAGMENT as $slugFragment => $dealKeyword) {
            if (str_contains($slug, $slugFragment)) {
                return $dealKeyword;
            }
        }

        return null;
    }

    /**
     * Slug fragment => keyword found in the matching deal's title or affiliate URL.
     *
     * @var array<string, string>
     */
    public const DEAL_KEYWORDS_BY_SLUG_FRAGMENT = [
        'neurable' => 'neurable',
        'humehealth' => 'humehealth',
        'kittyspout' => 'kittyspout',
        'gorilla-wear' => 'gorillawear',
        'berylove' => 'berylove',
        'unice-' => 'unice',
        'danbury-mint' => 'danburymint',
        'memomind' => 'memo-mind',
        'brainmd' => 'brainmd',
        'speakon' => 'speakon',
        'physicians-choice' => 'physicianschoice',
        'sony-wh-1000xm5' => 'wh-1000xm5',
        'keychron-q1-max' => 'keychron',
        'roborock-s8-maxv' => 's8 maxv',
        'herman-miller-aeron' => 'hermanmiller',
        'breville-barista' => 'breville',
        'anker-prime-27650mah' => '27,650mah',
    ];

    /**
     * Resolve the score, price, pros/cons, and button labels shown for this article.
     *
     * Articles without curated product data return `is_generic => true`. Views must not show a score,
     * price, or pros/cons list for those articles, because no such data exists.
     *
     * @return array<string, mixed>
     */
    public function labMetadata(): array
    {
        $defaults = [
            'review_method' => 'specs',
            'score_label' => null,
            'card_badge' => null,
            'old_price' => null,
            'discount_badge' => null,
            'is_brand_direct' => false,
            'primary_cta' => 'Check current price',
            'secondary_cta' => null,
            'sticky_cta' => 'Check price',
            'guarantee_note' => null,
            'faqs' => [],
        ];

        $productMetadata = $this->productMetadata(strtolower((string) $this->slug));

        return $productMetadata !== null
            ? array_merge($defaults, $productMetadata)
            : array_merge($defaults, ['is_generic' => true]);
    }

    /**
     * Curated facts, prices, and buyer FAQs for each reviewed product, keyed by slug fragment.
     *
     * @return array<string, mixed>|null
     */
    protected function productMetadata(string $slug): ?array
    {
        $catalog = $this->partnerProductMetadata() + $this->fashionProductMetadata() + $this->retailProductMetadata();

        foreach ($catalog as $slugFragment => $metadata) {
            if (str_contains($slug, $slugFragment)) {
                return $metadata;
            }
        }

        return null;
    }

    /**
     * Products sold directly by a brand we have an affiliate link with.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function partnerProductMetadata(): array
    {
        return [
            'speakon' => [
                'brand' => 'SpeakON',
                'product_name' => 'SpeakON AI Voice Button for iPhone',
                'review_method' => 'research',
                'spec_labels' => [
                    'materials' => 'Size and battery',
                    'warranty' => 'Warranty and returns',
                ],
                'score' => 6.9,
                'score_label' => 'Good, with limits',
                'award' => 'One-press iPhone dictation',
                'card_badge' => 'iPhone only',
                'build_standard' => '25 g, magnetic, own microphone',
                'chassis_material' => '58 × 58 × 6 mm and 25 g, with a 220 mAh battery, USB-C charging, and 128 MB of storage for offline recordings',
                'test_duration' => 'We read SpeakON’s product pages, help center, refund policy, and terms, plus full reviews from TechCrunch, 9to5Mac, and Serious Insights (December 2026). We have not used the device.',
                'warranty' => '12-month limited warranty. 30-day returns, and you pay return shipping if you change your mind. Bundles have stricter rules',
                'price' => '$99',
                'old_price' => '$129',
                'discount_badge' => '$99 through January 4',
                'store_label' => 'SpeakON official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Check price at SpeakON',
                'secondary_cta' => 'See all five colors',
                'sticky_cta' => 'See SpeakON',
                'guarantee_note' => 'Ships free to the 48 contiguous US states. Ask support about opened-box returns before you order.',
                'bottom_line' => 'SpeakON turns speech into clean text with one press, and the $99 price includes unlimited voice typing. The free app does most of the same work, so try that first. The service had an outage in December, and two reviewers got less standby time than SpeakON claims.',
                'image_caption' => 'Product image from SpeakON.',
                'buy_if' => 'You dictate messages and notes on an iPhone every day and want to record with the phone locked or offline.',
                'skip_if' => 'You use Android, work in noisy places, or need to dictate confidential or medical information.',
                'sub_scores' => [
                    ['label' => 'Text cleanup', 'val' => '7.8', 'pct' => '78%'],
                    ['label' => 'Value', 'val' => '7.4', 'pct' => '74%'],
                    ['label' => 'Battery', 'val' => '6.2', 'pct' => '62%'],
                    ['label' => 'Reliability & returns', 'val' => '5.6', 'pct' => '56%'],
                ],
                'pros' => [
                    'Unlimited voice typing is included, with no subscription.',
                    'It records with the iPhone locked or offline, for up to five minutes at a time.',
                    'It cleans up filler words and can translate into 12 languages.',
                    'A free app lets you try the software before you buy the button.',
                ],
                'cons' => [
                    'SpeakON’s servers turn speech into text, and the service had an outage in December 2026.',
                    'TechCrunch got a few days of standby, while SpeakON claims up to two weeks.',
                    'TechCrunch and 9to5Mac both had to hold it closer in noisy places.',
                    'It does not work with Android, and it ships only within the 48 contiguous US states.',
                ],
                'faqs' => [
                    ['q' => 'Do you need a subscription to use SpeakON?', 'a' => 'No. The button includes unlimited voice typing for a one-time price. Without the button, the free app covers 2,000 words a week, and Pro costs $9.99 a month or $89.99 a year in the US App Store. Agent uses separate weekly credits.'],
                    ['q' => 'Does SpeakON work without the device?', 'a' => 'Yes. The SpeakON app can use your iPhone’s microphone. The button adds its own microphone and lets you record with the phone locked or offline.'],
                    ['q' => 'Does SpeakON work with Android?', 'a' => 'No. In December 2026 SpeakON required an iPhone with iOS 16 or later. The magnetic mount fits iPhone 12 and newer models that support MagSafe, and a stick-on ring is included for other setups. A Mac app is in private beta and does not connect to the button.'],
                    ['q' => 'Does SpeakON work offline?', 'a' => 'Partly. The button can record offline, but it needs an internet connection to turn the recording into text.'],
                    ['q' => 'How long does the SpeakON battery last?', 'a' => 'SpeakON claims up to 10 hours of continuous use and two weeks of standby. TechCrunch got only a few days of standby. SpeakON says a full charge takes less than 1.5 hours over USB-C.'],
                    ['q' => 'Can you return SpeakON after opening it?', 'a' => 'Ask support by email before you order. The policy allows returns within 30 days of delivery, but it says opened bundles do not qualify for a full change-of-mind refund. It does not say if the included Pro plan makes the button a bundle.'],
                ],
            ],
            'physicians-choice' => [
                'brand' => 'Physician’s Choice',
                'product_name' => 'Physician’s Choice 60 Billion Probiotic',
                'review_method' => 'research',
                'spec_labels' => [
                    'materials' => 'Ingredients',
                    'warranty' => 'Returns',
                    'specs_heading' => 'Key facts and store policies',
                ],
                'score' => 7.1,
                'score_label' => 'Good, with limits',
                'award' => 'Easy refund, limited evidence',
                'card_badge' => 'Supplement',
                'build_standard' => '60 billion CFUs, 10 strains',
                'chassis_material' => '60 billion CFUs from 10 strains (220 mg blend) and 150 mg of organic inulin and acacia fiber per capsule',
                'test_duration' => 'We read the product page, label, strain notes, and refund policy, plus Fortune’s review, an FTC letter, 28 low-rated Trustpilot reviews, and summaries of published probiotic research (December 2026). We have not taken the supplement.',
                'warranty' => 'Full refund within 60 days of purchase, with no need to send the bottle back',
                'price' => '$29.97',
                'discount_badge' => '20% off when you buy 3',
                'store_label' => 'Physician’s Choice store',
                'is_brand_direct' => true,
                'primary_cta' => 'Check price at Physician’s Choice',
                'secondary_cta' => 'See all 11 products',
                'sticky_cta' => 'See price',
                'guarantee_note' => 'Three bottles may be selected by default. Choose one bottle and “One-time purchase” to try it.',
                'bottom_line' => 'The 60-day refund makes this a low-risk probiotic to try, and you don’t have to send the bottle back. By the company’s own notes, only four of its 10 strains have been studied alone at a known dose, and we found no published trial of the finished product. Buy one bottle and skip the subscription at first.',
                'image_caption' => 'Product image from Physician’s Choice.',
                'buy_if' => 'You are a healthy adult with occasional gas or irregularity and want to try a probiotic that is easy to get refunded.',
                'skip_if' => 'You have a weakened immune system or a serious illness, your symptoms do not go away, or your digestion is already fine.',
                'sub_scores' => [
                    ['label' => 'Refund policy', 'val' => '9.0', 'pct' => '90%'],
                    ['label' => 'Value', 'val' => '7.2', 'pct' => '72%'],
                    ['label' => 'Label clarity', 'val' => '6.4', 'pct' => '64%'],
                    ['label' => 'Evidence', 'val' => '5.8', 'pct' => '58%'],
                ],
                'pros' => [
                    'You can get a full refund within 60 days without returning the bottle.',
                    'It is one capsule a day, with no refrigeration.',
                    'The company names the code of every strain and says which ones lack research.',
                    'Trustpilot shows 4.8 out of 5 from 704 reviews.',
                ],
                'cons' => [
                    'Only four of the 10 strains have been studied alone at a known dose, according to the company’s notes.',
                    'The label does not say how much of each strain is in a capsule.',
                    'Nine of the 28 low-rated Trustpilot reviews we read are about subscriptions, unexpected charges, or cancelling.',
                    'The FTC sent the company a warning letter in 2021 about COVID-19 claims on its website.',
                ],
                'faqs' => [
                    ['q' => 'Is Physician’s Choice 60 Billion Probiotic any good?', 'a' => 'It is a reasonable probiotic to try, mainly because of the 60-day refund. Fortune’s tester gave it 4.5 out of 5. We found no published trial of the finished product, so nobody can promise it will help you.'],
                    ['q' => 'Does Physician’s Choice probiotic help with bloating?', 'a' => 'It might, but the evidence is weak. An analysis of 13 trials of Bifidobacterium lactis, one species in the blend, found no improvement in bloating in healthy adults. Some people also get gas or bloating when they start a probiotic.'],
                    ['q' => 'Does Physician’s Choice probiotic need to be refrigerated?', 'a' => 'No. The box says no refrigeration is necessary. Keep it somewhere cool and dry.'],
                    ['q' => 'How long does Physician’s Choice probiotic take to work?', 'a' => 'The company gives several time frames, from three days to a few months. One 30-day bottle is a reasonable trial. Decide before day 60, so you can still ask for a refund.'],
                    ['q' => 'Who should not take this probiotic without asking a doctor?', 'a' => 'People who are seriously ill, have a weakened immune system, are pregnant, or are breastfeeding should ask a doctor first, and so should anyone who takes prescription medication. For children, Physician’s Choice recommends only its Kids products.'],
                    ['q' => 'How do I cancel a Physician’s Choice subscription?', 'a' => 'Log in to your account on physicianschoice.com and cancel there, or email support@physicianschoice.com. Some Trustpilot reviewers could not find the option online. The company also lists a phone number, 877-395-2707. Save the confirmation.'],
                ],
            ],
            'brainmd' => [
                'brand' => 'BrainMD',
                'product_name' => 'BrainMD Happy Saffron Plus',
                'review_method' => 'research',
                'spec_labels' => [
                    'materials' => 'Ingredients',
                    'warranty' => 'Returns',
                    'specs_heading' => 'Key facts and store policies',
                ],
                'score' => 6.8,
                'score_label' => 'Fair, with caveats',
                'award' => 'Saffron at the studied dose',
                'card_badge' => 'Supplement',
                'build_standard' => '30 mg affron saffron',
                'chassis_material' => '30 mg affron saffron extract, 400 mg Longvida curcumin extract, and 20 mg zinc per 3 capsules',
                'test_duration' => 'We read BrainMD’s product pages, label, and store policies, its Trustpilot profile of 23 reviews, and the abstracts of the main saffron and curcumin studies (December 2026). We have not taken the supplements.',
                'warranty' => '60 days from purchase, opened or unopened, minus shipping. No refunds for empty bottles',
                'price' => '$53.95',
                'discount_badge' => '15% off with our link',
                'store_label' => 'BrainMD official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Get 15% off at BrainMD',
                'secondary_cta' => 'See all BrainMD products',
                'sticky_cta' => 'Get 15% off',
                'guarantee_note' => 'The store creates your discount code when you click “Claim My Discount”.',
                'bottom_line' => 'Happy Saffron Plus has about the same saffron dose that beat a placebo in trials, but the margin was modest: 72% of people improved with saffron and 54% with a placebo. Buy a single bottle before you consider a subscription, and ask a doctor first if you take antidepressants.',
                'image_caption' => 'Product image from BrainMD.',
                'buy_if' => 'You have mild low mood, take no antidepressants, and can spend about $54 a month on a supplement with some trial evidence.',
                'skip_if' => 'You take antidepressants or MAOIs, are pregnant or breastfeeding and have not asked your doctor, or need treatment for depression.',
                'sub_scores' => [
                    ['label' => 'Ingredient evidence', 'val' => '7.4', 'pct' => '74%'],
                    ['label' => 'Label clarity', 'val' => '8.4', 'pct' => '84%'],
                    ['label' => 'Value', 'val' => '6.4', 'pct' => '64%'],
                    ['label' => 'Subscription terms', 'val' => '4.8', 'pct' => '48%'],
                ],
                'pros' => [
                    'The saffron and curcumin doses are about the same as in published trials.',
                    'In a 12-week trial of 202 adults, the same saffron extract improved depression scores more than a placebo.',
                    'The label lists the amount of every active ingredient, and BrainMD says an outside lab tests this product.',
                    'You can return opened bottles within 60 days, minus shipping.',
                ],
                'cons' => [
                    'It costs $53.95 for 30 days, or about $1.80 a day.',
                    'BrainMD advertises the 72% result without saying that 54% of the placebo group improved too.',
                    'Outside California and New York, you have to contact support to cancel a subscription.',
                    'Trustpilot shows 2.8 out of 5 from 23 reviews, and nine of them complain about subscriptions or cancelling.',
                ],
                'faqs' => [
                    ['q' => 'Is BrainMD legit?', 'a' => 'Yes. BrainMD is a US supplement company founded by psychiatrist Daniel Amen, with published labels and a 60-day return policy. Its Trustpilot score is 2.8 out of 5 from 23 reviews, and nine of them complain about subscriptions or cancelling.'],
                    ['q' => 'Does Happy Saffron Plus really work?', 'a' => 'It may help a little with mild low mood. In a 2025 trial of the same saffron extract, 72% of people improved after 12 weeks, compared with 54% on a placebo. We found no published trial of the finished product.'],
                    ['q' => 'Can you take Happy Saffron Plus with antidepressants?', 'a' => 'Ask your doctor or pharmacist first. BrainMD says saffron may affect serotonin. Its Serotonin Mood Support and NeuroLink contain 5-HTP, and BrainMD says not to use those two with antidepressants or MAOIs.'],
                    ['q' => 'How much does Happy Saffron Plus cost?', 'a' => 'In December 2026 a 30-day bottle cost $53.95. Subscriptions cost $45.86 a bottle monthly, $43.16 every three months, or $40.47 every six months. Our link offers 15% off without a subscription.'],
                    ['q' => 'How do I cancel a BrainMD subscription?', 'a' => 'Customers in California and New York can cancel online. Everyone else has to email support@brainmd.com, call (888) 850-5287, or use live chat. Ask for written confirmation and check your card statement afterward.'],
                    ['q' => 'Can you return opened BrainMD supplements?', 'a' => 'Yes, within 60 days of purchase. You can ask for store credit, a refund, or an exchange, but shipping is not refunded and empty bottles do not qualify.'],
                ],
            ],
            'memomind' => [
                'brand' => 'MemoMind',
                'product_name' => 'MemoMind One AI Display Glasses',
                'review_method' => 'research',
                'score' => 8.0,
                'score_label' => 'Recommended',
                'award' => 'AI glasses without a camera',
                'card_badge' => 'No camera',
                'build_standard' => '46.6 g, dual green display',
                'chassis_material' => 'Beta-titanium, magnesium-aluminum alloy, and acetate. 46.6 g in the Gotham frame with plain lenses',
                'test_duration' => 'We read the MemoMind product page, FAQ, and after-sales policy, plus one full comparison (Geeky Gadgets) and excerpts from other reviews (December 2026). We have not worn the glasses.',
                'warranty' => '1-year limited warranty. 14-day returns on non-prescription glasses in most regions (not Japan); you pay return shipping',
                'price' => '$499',
                'old_price' => '$599',
                'discount_badge' => '$499, list price $599',
                'store_label' => 'MemoMind official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Check price at MemoMind',
                'secondary_cta' => 'See the three frame styles',
                'sticky_cta' => 'See MemoMind One',
                'guarantee_note' => '14-day returns in most regions. Prescription orders are final sale once production starts.',
                'bottom_line' => 'MemoMind One puts captions, translation, a teleprompter, and walking directions in front of both eyes, and it has no camera. The $499 price includes those tools. Skip the $19.99-a-month Memo+ plan unless you want glasses that listen through parts of your day.',
                'image_caption' => 'Product image from MemoMind.',
                'buy_if' => 'You want captions, translation, notes, or a teleprompter in your line of sight, and you do not want a camera on your face.',
                'skip_if' => 'You need progressive lenses, a plus prescription, a color display, or driving directions.',
                'sub_scores' => [
                    ['label' => 'Display', 'val' => '8.5', 'pct' => '85%'],
                    ['label' => 'Battery', 'val' => '8.8', 'pct' => '88%'],
                    ['label' => 'AI features', 'val' => '7.2', 'pct' => '72%'],
                    ['label' => 'Returns & support', 'val' => '7.0', 'pct' => '70%'],
                ],
                'pros' => [
                    'There is no camera, so the people around you are not being filmed.',
                    'Text shows in both eyes at up to 2,000 nits, and Gizmodo found the display sharp and bright.',
                    'The battery is rated for 16 hours of mixed use, and GameRevolution said it just about gets there.',
                    'Eight core tools, including translation, captions, notes, and the teleprompter, cost nothing extra.',
                ],
                'cons' => [
                    'The optional Memo+ plan can record audio through the day. Gizmodo and Engadget both called that feature creepy.',
                    'Prescription support stops at single-vision lenses from -6.00 to 0.00, with no plus or progressive lenses.',
                    'The display is green only, and maps cover walking and cycling but not driving.',
                    'The glasses resist splashes but are not waterproof, and the charging case is still in development.',
                ],
                'faqs' => [
                    ['q' => 'Does MemoMind One have a camera?', 'a' => 'No. MemoMind One has microphones, speakers, and a display, but no camera. It cannot take photos or video.'],
                    ['q' => 'How much does MemoMind One cost?', 'a' => 'In December 2026 the MemoMind store showed MemoMind One from $499, with a $599 list price. The version with ZEISS XRRX prescription lenses costs $779 before tax and is sold to customers in the United States.'],
                    ['q' => 'Do you need a subscription to use MemoMind One?', 'a' => 'No. Translation, captions, the recorder, the teleprompter, maps, calendar, notes, and the Memo AI assistant are free with the glasses. Memo+ costs $19.99 a month and adds Moments, Up Next, and Memo AI+.'],
                    ['q' => 'Can you get MemoMind One with prescription lenses?', 'a' => 'Yes, for single-vision prescriptions from -6.00 to 0.00 sphere and up to -2.00 cylinder. Bifocal, progressive, and photochromic lenses are not supported. Prescription orders cannot be returned once production starts, unless the glasses are defective.'],
                    ['q' => 'Does MemoMind One work with iPhone and Android?', 'a' => 'Yes. It needs a phone with the MemoMind app. iPhones need iOS 15 or later. MemoMind sets no minimum Android version but says older phones may not work.'],
                ],
            ],
            'neurable' => [
                'brand' => 'Neurable',
                'product_name' => 'Neurable One EEG Headphones',
                'score' => 9.6,
                'score_label' => 'Outstanding',
                'award' => 'Focus tracking',
                'card_badge' => '12 EEG sensors',
                'build_standard' => '12-Ch EEG & Beryllium',
                'chassis_material' => 'Anodized aluminum, vegan leather, and 12 dry fabric EEG sensors (345 g)',
                'test_duration' => 'We compared Neurable’s product page, spec sheet, and store policies. We have not measured the EEG or audio ourselves.',
                'warranty' => '1 year from delivery. Free US returns until January 15, 2027 on orders placed by December 24',
                'price' => '$499',
                'discount_badge' => '$399 with GovX verification',
                'store_label' => 'Neurable official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Buy Neurable One ($499)',
                'secondary_cta' => 'Check the $399 GovX price',
                'sticky_cta' => 'Buy at Neurable',
                'guarantee_note' => 'Free US returns until January 15 on orders by December 24. 1-year warranty.',
                'bottom_line' => 'Neurable One is a pair of noise-cancelling headphones that also reads brain activity through the ear pads and scores your focus. It costs $499, has no app fee, and ships only to US street addresses for now.',
                'buy_if' => 'You want noise-cancelling headphones that also track focus and mental fatigue, without a monthly fee.',
                'skip_if' => 'You live outside the US, need more than 12 hours with the sensors on, or want raw 500 Hz EEG data.',
                'sub_scores' => [
                    ['label' => 'EEG features', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Audio hardware', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Build', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'App and fees', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    'Twelve dry fabric sensors sit in the ear pads, so there is no gel or headband.',
                    'The 40 mm beryllium drivers and noise cancelling work with the brain app closed.',
                    'All eight brain metrics are included. There is no subscription.',
                    'A 15-minute USB-C charge gives about 2 hours of playback, and a 3.5 mm cable comes in the box.',
                ],
                'cons' => [
                    'EEG tracking cuts battery life from 22 hours to 12. It turns off below 20% charge, while charging, and on the 3.5 mm cable.',
                    'It ships to US street addresses only, for $15. Neurable expects to sell in other countries in 2027.',
                    'At 345 g and $499, it is heavier and costs more than most noise-cancelling headphones.',
                ],
                'faqs' => [
                    ['q' => 'Does Neurable One need a subscription?', 'a' => 'No. The iOS and Android app is free, and all eight brain metrics are included in the $499 price.'],
                    ['q' => 'How long does the Neurable One battery last?', 'a' => 'Neurable rates it at 22 hours for audio only and 12 hours with noise cancelling and EEG on. A 15-minute charge adds about 2 hours of playback.'],
                    ['q' => 'Can I buy Neurable One outside the United States?', 'a' => 'Not yet. Neurable ships to US street addresses only and expects to sell in other countries in 2027.'],
                ],
            ],
            'humehealth' => [
                'brand' => 'HumeHealth',
                'product_name' => 'Hume Body Pod and Hume Band 2.0',
                'score' => 9.8,
                'score_label' => 'Outstanding',
                'award' => 'Body composition at home',
                'card_badge' => 'Holiday Sale',
                'build_standard' => '8-Freq BIA & IP68 Band',
                'chassis_material' => 'Pod 2.0: solid metal electrodes. Band 2.0: screen-free sensor in a CloudFit knit strap, IP68',
                'test_duration' => 'We compared HumeHealth’s product pages, specs, and store policies. Accuracy figures are the company’s own; we have not checked them against a DEXA scan.',
                'warranty' => '45-day returns and a 1-year warranty. A 10-year plan costs extra',
                'price' => '$209',
                'old_price' => '$366',
                'discount_badge' => 'Up to 50% off, plus $20',
                'store_label' => 'HumeHealth official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Get the extra $20 off',
                'secondary_cta' => 'See the $399 bundle',
                'sticky_cta' => 'See Holiday Sale prices',
                'guarantee_note' => '45-day returns, even on opened devices. Free shipping on orders over $20.',
                'bottom_line' => 'The Hume Body Pod is a smart scale with hand electrodes, and the Hume Band 2.0 is a fitness band without a screen. Neither needs a subscription. The $399 bundle costs less than buying the two separately.',
                'buy_if' => 'You want body composition by limb and a fitness band without a screen or a required monthly fee.',
                'skip_if' => 'You want a watch screen for messages, calls, or GPS maps.',
                'sub_scores' => [
                    ['label' => 'Body scan detail', 'val' => '9.9', 'pct' => '99%'],
                    ['label' => 'Battery and fit', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'App', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Sale value', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    'The Pod measures each arm, each leg, and the torso separately. HumeHealth claims 99% body-fat accuracy against DEXA for Pod 2.0 and 98% for Pod 1.0.',
                    'Band 2.0 is rated for up to 14 days per charge and tracks HRV, blood oxygen, skin temperature, and blood pressure trends.',
                    'Core scans and band metrics are free, and the devices are eligible for HSA/FSA funds.',
                    'The Pod costs $229 on sale, or $209 with the extra $20 from our referral link.',
                ],
                'cons' => [
                    'The band has no screen, so you need the phone app to see your numbers.',
                    'Long-term forecasts and the Pro.f AI tools need the paid Hume+ Annual Premium plan.',
                    'Extra straps cost $49 each, and the 10-year warranty adds $35 to $46.',
                ],
                'faqs' => [
                    ['q' => 'Do Hume products need a subscription?', 'a' => 'No. All 45+ Pod metrics and the band’s HRV, sleep, blood oxygen, and recovery data are free. The optional Hume+ plan adds long-term forecasts and AI tools.'],
                    ['q' => 'What is the difference between Hume Pod 1.0 and Pod 2.0?', 'a' => 'Pod 2.0 has solid metal electrodes, a hidden display, and shielded electronics. HumeHealth claims 99% body-fat accuracy against DEXA for Pod 2.0 and 98% for Pod 1.0. Sale prices were $249 and $229.'],
                    ['q' => 'How do I get the extra $20 off?', 'a' => 'Open our referral link and click “Redeem Coupon” in the pop-up. The $20 comes off the Holiday Sale price.'],
                ],
            ],
            'kittyspout' => [
                'brand' => 'KittySpout',
                'product_name' => 'KittySpout Stainless Steel Cat Water Fountain',
                'review_method' => 'hands_on',
                'score' => 9.8,
                'score_label' => 'Outstanding',
                'award' => 'Cat fountains',
                'card_badge' => '20% off code',
                'build_standard' => '304 Stainless Steel',
                'chassis_material' => 'Food-grade 304 stainless steel basin and top tray, dishwasher safe',
                'test_duration' => 'We unboxed the 4L model and set it up at home with our cat. Specs, prices, and noise ratings come from KittySpout.',
                'warranty' => 'Refunds for 45 days, then exchange or store credit up to day 365',
                'price' => '$44.95',
                'old_price' => '$99.95',
                'discount_badge' => '20% off with KHANH26782',
                'store_label' => 'KittySpout official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Get 20% off at KittySpout',
                'secondary_cta' => 'See the bundles',
                'sticky_cta' => 'Get 20% off',
                'guarantee_note' => 'Returns for 45 days. Exchanges or store credit up to day 365.',
                'image_caption' => 'Product image from KittySpout. Our own photos are in the review below.',
                'bottom_line' => 'KittySpout makes stainless steel cat fountains that are easier to clean than plastic ones. Our cat drank from ours within minutes. Check your cart for the filter subscription before you pay.',
                'buy_if' => 'You want a quiet steel fountain that goes in the dishwasher, and you are fine with buying filters.',
                'skip_if' => 'You do not want to replace filters every 2 to 4 weeks. A ceramic bowl costs less and needs none.',
                'sub_scores' => [
                    ['label' => 'Materials', 'val' => '9.9', 'pct' => '99%'],
                    ['label' => 'Noise', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Cat acceptance', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Bundle value', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    'The basin and top tray are 304 stainless steel, which is easier to keep free of slime than plastic.',
                    'KittySpout rates the pump under 20 dB on wired models and under 25 dB on wireless ones.',
                    'Luna and Wireless 2.0 run for up to 30 days per charge.',
                    'Code KHANH26782 takes 20% off eligible items.',
                ],
                'cons' => [
                    'Filters need replacing every 2 to 4 weeks and only fit KittySpout fountains.',
                    'Fountain pages mention filter refills that renew at $29.99 plus shipping every 4 weeks. Check your cart if you want a one-time order.',
                    'Buyers outside the US pay their own customs duties.',
                ],
                'faqs' => [
                    ['q' => 'How do I use the KittySpout code KHANH26782?', 'a' => 'Our link adds KHANH26782 to your cart, or you can type it at checkout. It takes 20% off eligible items and usually cannot be combined with another code.'],
                    ['q' => 'How often do KittySpout filters need changing?', 'a' => 'Plan on every 2 to 4 weeks. A pack of 12 filter sets lasts about 6 months and costs $56.99 as a one-time order.'],
                    ['q' => 'Can I return a KittySpout fountain?', 'a' => 'You can get a refund within 45 days of delivery. From day 46 to day 365, KittySpout offers an exchange or store credit instead.'],
                ],
            ],
        ];
    }

    /**
     * Fashion, apparel, and accessories. Facts come from each brand's policy pages and Trustpilot (December 2026).
     *
     * @return array<string, array<string, mixed>>
     */
    protected function fashionProductMetadata(): array
    {
        $fashionSpecLabels = [
            'materials' => 'Materials',
            'warranty' => 'Returns',
            'specs_heading' => 'Product facts and store policies',
        ];

        return [
            'gorilla-wear' => [
                'brand' => 'Gorilla Wear',
                'product_name' => 'Gorilla Wear Gym Apparel & Lifting Accessories',
                'review_method' => 'research',
                'spec_labels' => $fashionSpecLabels,
                'currency' => 'EUR',
                'score' => 8.4,
                'score_label' => 'Recommended',
                'award' => 'Low-cost lifting gear',
                'card_badge' => 'From €14.99',
                'build_standard' => 'Gym wear since 1982',
                'chassis_material' => 'Gym clothing (S–5XL men, XS–XL women), lifting straps, wrist wraps, belts, sleeves, shoes, and bags',
                'test_duration' => 'We read the official size guide, shipping policy, and returns policy, plus the brand’s Trustpilot profile of 2,006 reviews (December 2026).',
                'warranty' => '30 days on unworn items. You pay the return label (from €2.95 in the Netherlands, Belgium, and Germany) unless the item is wrong or defective',
                'price' => '€14.99',
                'discount_badge' => 'From €14.99',
                'store_label' => 'Gorilla Wear official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Shop Gorilla Wear',
                'secondary_cta' => 'Check the size guide',
                'sticky_cta' => 'Shop Gorilla Wear',
                'guarantee_note' => 'Ships within 24 hours. Free EU shipping over €99.',
                'bottom_line' => 'Gorilla Wear has sold gym clothing since 1982. The straps and wraps are the safest buy because they do not depend on fit. Measure yourself before ordering clothes, and budget for duties if you live outside the EU.',
                'image_caption' => 'Illustrative gym photo. It does not show a Gorilla Wear product.',
                'buy_if' => 'You lift regularly and want low-cost straps and wraps, or gym clothes in sizes up to 5XL.',
                'skip_if' => 'You need free returns, fast US delivery, or women’s sizes above XL.',
                'sub_scores' => [
                    ['label' => 'Range', 'val' => '8.6', 'pct' => '86%'],
                    ['label' => 'Fit', 'val' => '7.6', 'pct' => '76%'],
                    ['label' => 'Accessory value', 'val' => '9.0', 'pct' => '90%'],
                    ['label' => 'Shipping & returns', 'val' => '8.1', 'pct' => '81%'],
                ],
                'pros' => [
                    'It scores 4.2 out of 5 from 2,006 Trustpilot reviews, and 80% of them give five stars.',
                    'Lifting straps start at €14.99, wrist wraps at €15.99, and padded silicone straps at €19.99.',
                    'Orders ship within 24 hours. Shipping is free over €99 in Europe and over €150 elsewhere.',
                    'Men’s sizes run from S to 5XL, with chest and waist measurements on the size guide.',
                ],
                'cons' => [
                    'Sizing varies between cuts and is the most common complaint in customer reviews.',
                    'You pay for returns (€2.95 to €10.50 in Europe) unless the item is wrong or defective.',
                    'US delivery takes about 5 to 21 business days, and the buyer pays import duties.',
                ],
                'faqs' => [
                    ['q' => 'Is Gorilla Wear a legit brand?', 'a' => 'Yes. Gorilla Wear dates back to 1982 and scores 4.2 out of 5 from more than 2,000 Trustpilot reviews. The usual complaints are about sizing and slow delivery.'],
                    ['q' => 'Does Gorilla Wear run small or large?', 'a' => 'It depends on the item. Measure your chest and waist and compare them with the official size guide before you order, because sizing is the most common complaint.'],
                    ['q' => 'How long does Gorilla Wear take to ship to the US?', 'a' => 'Orders leave the warehouse within 24 hours. Delivery outside Europe takes about 5 to 21 business days, and you pay any import duties.'],
                    ['q' => 'What is the Gorilla Wear return policy?', 'a' => 'You have 30 days to return unworn, unwashed items with their tags. You pay return shipping unless the item is wrong or defective. Refunds take 3 to 5 business days after the return arrives.'],
                ],
            ],
            'berylove' => [
                'brand' => 'BeryLove',
                'product_name' => 'BeryLove Prom, Formal & Bridesmaid Dresses',
                'review_method' => 'research',
                'spec_labels' => $fashionSpecLabels,
                'score' => 7.4,
                'score_label' => 'Good, with limits',
                'award' => 'Made-to-order dresses',
                'card_badge' => 'Made to order',
                'build_standard' => 'Made-to-order formalwear',
                'chassis_material' => 'Chiffon, satin, and beaded dresses for prom, weddings, and bridesmaids. Every size is made to order',
                'test_duration' => 'We read the shipping, returns, and payment policies, checked live prices, and read the brand’s Trustpilot profile of 47 reviews (December 2026).',
                'warranty' => '14 days on unworn items with tags. You pay return shipping, and multi-item returns have a 15–30% restocking fee',
                'price' => '$94',
                'discount_badge' => 'Up to $50 off with codes',
                'store_label' => 'BeryLove official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Shop BeryLove dresses',
                'secondary_cta' => 'See holiday codes',
                'sticky_cta' => 'Shop BeryLove',
                'guarantee_note' => 'Sales tax is included. PayPal and major cards accepted.',
                'bottom_line' => 'BeryLove sells made-to-order prom and bridesmaid dresses from $94. Production and standard shipping take 12 to 25 business days, and returns are strict, so order 4 to 6 weeks before your event.',
                'image_caption' => 'Illustrative prom photo. It does not show a BeryLove dress.',
                'buy_if' => 'You want a formal dress for $94 to $159, can order 4 to 6 weeks ahead, and know your measurements.',
                'skip_if' => 'Your event is less than three weeks away, or you want to try several sizes and return the rest for free.',
                'sub_scores' => [
                    ['label' => 'Style & price', 'val' => '8.6', 'pct' => '86%'],
                    ['label' => 'Delivery speed', 'val' => '6.2', 'pct' => '62%'],
                    ['label' => 'Returns', 'val' => '5.8', 'pct' => '58%'],
                    ['label' => 'Support', 'val' => '8.2', 'pct' => '82%'],
                ],
                'pros' => [
                    'Bridesmaid dresses start at $94, and beaded prom gowns cost around $145.',
                    'Every dress is made after you order it, including standard sizes.',
                    'Listed prices already include sales tax.',
                    'Holiday codes take $15 off $129 (HOLI15), $30 off $189 (HOLI30), or $50 off $269 (HOLI50).',
                ],
                'cons' => [
                    'Production takes 5 to 15 business days, and standard shipping ($26.99) adds 7 to 10 more.',
                    'You have 14 days to return a dress and you pay the shipping. Customized, clearance, and flash-sale items are final sale.',
                    'Trustpilot reviews are split: 53% of 47 reviews give five stars and 26% give one star, mostly over late delivery and fit.',
                ],
                'faqs' => [
                    ['q' => 'Is BeryLove legit?', 'a' => 'BeryLove is a working online store that replies to negative reviews on Trustpilot. Reviews are mixed. Buyers like the styles and the support team, and complain about slow delivery and fit.'],
                    ['q' => 'How long does BeryLove take to deliver a dress?', 'a' => 'Allow 5 to 15 business days to make the dress, then 7 to 10 business days for standard shipping ($26.99) or 3 to 8 for expedited shipping ($37.99). We suggest ordering 4 to 6 weeks before your event.'],
                    ['q' => 'Can I return a BeryLove dress?', 'a' => 'Yes, within 14 days if it is unworn, unwashed, and has its tags. You pay return shipping and do not get the original shipping fee back. Customized, clearance, and flash-sale items cannot be returned.'],
                    ['q' => 'Does BeryLove have a discount code?', 'a' => 'In December 2026 the store listed HOLI15, HOLI30, and HOLI50, for $15, $30, and $50 off orders of $129, $189, and $269 or more. Check the banner on the site for current codes.'],
                ],
            ],
            'unice-' => [
                'brand' => 'UNice',
                'product_name' => 'UNice Bye Bye Knots 7x5 Glueless Lace Human Hair Wig',
                'review_method' => 'research',
                'spec_labels' => $fashionSpecLabels,
                'score' => 8.8,
                'score_label' => 'Recommended',
                'award' => 'First glueless wig',
                'card_badge' => 'Glueless 7×5',
                'build_standard' => 'Human hair, pre-cut lace',
                'chassis_material' => '100% human hair with 7×5 pre-cut lace, pre-bleached knots, and a drawstring band. 150% to 180% density',
                'test_duration' => 'We read the product page, return policy, and shipping policy, plus the brand’s Trustpilot profile of 10,237 reviews (December 2026).',
                'warranty' => '30 days in the US with a free prepaid label, if the wig is unused, uncut, and unwashed',
                'price' => '$129',
                'old_price' => '$161.25',
                'discount_badge' => '20% off list price',
                'store_label' => 'UNice official store',
                'is_brand_direct' => true,
                'primary_cta' => 'Check the wig price',
                'secondary_cta' => 'See all glueless wigs',
                'sticky_cta' => 'Shop UNice',
                'guarantee_note' => 'Free US shipping. Free US returns within 30 days.',
                'bottom_line' => 'The Bye Bye Knots wig arrives with the lace cut and the knots bleached, so a beginner can wear it without glue. It costs $129, and US returns are free if you have not cut, washed, or dyed it.',
                'image_caption' => 'Illustrative hair photo. It does not show a UNice wig.',
                'buy_if' => 'You want a human hair wig you can put on without glue, with free US shipping and returns.',
                'skip_if' => 'You want deep side parts, which need a 13×4 frontal, or plan to cut or dye the wig before deciding to keep it.',
                'sub_scores' => [
                    ['label' => 'Ease of wear', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'Hairline', 'val' => '8.8', 'pct' => '88%'],
                    ['label' => 'Value', 'val' => '8.9', 'pct' => '89%'],
                    ['label' => 'Shipping & returns', 'val' => '8.6', 'pct' => '86%'],
                ],
                'pros' => [
                    'The lace is pre-cut, the knots are pre-bleached, and a drawstring band holds it on without glue.',
                    'UNice scores 4.3 from 10,237 Trustpilot reviews, and the Body Wave listing has 355 reviews of its own.',
                    'US orders ship free from Atlanta or California in 2 to 5 business days, and returns are free for 30 days.',
                    'You can pay with PayPal, Klarna, Afterpay, Zip, Apple Pay, or Google Pay.',
                ],
                'cons' => [
                    '12% of Trustpilot reviews give one star, mostly over quality or late delivery.',
                    'A 7×5 lace leaves less room for parting than a 13×4 frontal.',
                    'You cannot return the wig after cutting the band or washing or dyeing the hair.',
                ],
                'faqs' => [
                    ['q' => 'Is UNice hair good quality?', 'a' => 'UNice sells 100% human hair and scores 4.3 from more than 10,000 Trustpilot reviews. The 12% that give one star mostly mention quality or late delivery.'],
                    ['q' => 'What does Bye Bye Knots mean on a UNice wig?', 'a' => 'It is UNice’s name for wigs with pre-bleached knots and pre-cut lace. You do not need to bleach or trim the lace yourself.'],
                    ['q' => 'Is the UNice glueless wig good for beginners?', 'a' => 'Yes. The lace is already cut and a drawstring band holds the wig in place, so you can wear it without glue or gel.'],
                    ['q' => 'Can I return a UNice wig?', 'a' => 'US buyers can return it free within 30 days if it is unused and has its tags and packaging. A wig that has been cut, washed, or dyed cannot be returned.'],
                ],
            ],
            'danbury-mint' => [
                'brand' => 'The Danbury Mint',
                'product_name' => 'Danbury Mint Sterling Silver Jewelry & Collectible Gifts',
                'review_method' => 'research',
                'spec_labels' => $fashionSpecLabels,
                'score' => 6.2,
                'score_label' => 'Read the terms first',
                'award' => 'Gifts paid in installments',
                'card_badge' => 'Installments',
                'build_standard' => 'Sterling silver gift jewelry',
                'chassis_material' => 'Sterling silver pendants, rings, and earrings, many with 14kt gold plating and diamond accents, plus die-cast cars, dolls, and figurines',
                'test_duration' => 'We read the official FAQ, product listings, and company history, plus its Trustpilot profile of 41 reviews (December 2026).',
                'warranty' => '90 days for a replacement or refund. Call customer service first for a return label',
                'price' => '$99',
                'discount_badge' => 'Interest-free installments',
                'store_label' => 'The Danbury Mint',
                'is_brand_direct' => true,
                'primary_cta' => 'View Danbury Mint jewelry',
                'secondary_cta' => 'Read the installment terms',
                'sticky_cta' => 'View Danbury Mint',
                'guarantee_note' => '90-day returns. Interest-free monthly installments.',
                'bottom_line' => 'The Danbury Mint is a real company, founded in 1969, with a 90-day return window. Its Trustpilot rating is 1.5 out of 5, and customers often complain about charges for monthly series. Read the checkout terms before you pay.',
                'image_caption' => 'Illustrative jewelry photo. It does not show a Danbury Mint piece.',
                'buy_if' => 'You want a sentimental gift and would rather pay in interest-free monthly installments.',
                'skip_if' => 'You expect solid gold or resale value, or you do not want a series that ships and bills every month.',
                'sub_scores' => [
                    ['label' => 'Gift appeal', 'val' => '7.8', 'pct' => '78%'],
                    ['label' => 'Material value', 'val' => '5.6', 'pct' => '56%'],
                    ['label' => 'Payment options', 'val' => '8.4', 'pct' => '84%'],
                    ['label' => 'Customer reviews', 'val' => '4.4', 'pct' => '44%'],
                ],
                'pros' => [
                    'The company was founded in 1969 and is based in Norwalk, Connecticut.',
                    'Installments are interest-free. One diamond-accent pendant splits into 3 payments of $35.50.',
                    'You have 90 days to ask for a replacement or a full refund.',
                    'The range includes themed gifts, such as pet and heart designs.',
                ],
                'cons' => [
                    'It scores 1.5 out of 5 from 41 Trustpilot reviews, and 86% give one star.',
                    'Several customers complain about monthly series and recurring charges they did not expect.',
                    'Many pieces are gold-plated sterling silver, not solid gold.',
                ],
                'faqs' => [
                    ['q' => 'Is the Danbury Mint legit?', 'a' => 'Yes. It was founded in 1969 in Connecticut and sells collectibles and gift jewelry. Its Trustpilot rating is 1.5 out of 5 from 41 reviews, with complaints about recurring charges, refunds, and lost stones, so read the checkout terms.'],
                    ['q' => 'Is Danbury Mint jewelry real gold or silver?', 'a' => 'Many pieces are sterling silver with 14kt gold plating and diamond accents. Check each listing for the exact metal, plating, and stones.'],
                    ['q' => 'How do Danbury Mint installment payments work?', 'a' => 'Choose “Pay in installments” at checkout. Your card is charged in interest-free monthly payments that start when the item ships.'],
                    ['q' => 'What is the Danbury Mint return policy?', 'a' => 'You can return an item within 90 days for a replacement or full refund. Call customer service first so they can send you a return label.'],
                ],
            ],
        ];
    }

    /**
     * Products sold at major retailers. Figures are manufacturer specifications and list prices.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function retailProductMetadata(): array
    {
        $specMethod = 'We compared the manufacturer’s specifications and retail listings. We have not measured this product ourselves.';

        return [
            'oura-ring-4' => [
                'brand' => 'Oura',
                'product_name' => 'Oura Ring 4',
                'score' => 9.4,
                'score_label' => 'Excellent',
                'award' => 'Sleep tracking',
                'card_badge' => 'All titanium',
                'build_standard' => 'Titanium, 100 m water rating',
                'chassis_material' => 'Titanium inside and out, 7.90 × 2.88 mm, 3.3–5.2 g, recessed sensors',
                'test_duration' => $specMethod,
                'warranty' => '1-year limited warranty',
                'price' => '$349',
                'store_label' => 'Amazon, Best Buy, and Oura',
                'guarantee_note' => 'Order a sizing kit first. Ring sizes differ from jewelry sizes.',
                'bottom_line' => 'Oura Ring 4 is a sleep and recovery tracker you wear on your finger. The flat titanium interior and 18 signal paths help it keep a reading when the ring turns. Budget $5.99 a month on top of the $349 price.',
                'buy_if' => 'You want sleep, HRV, and readiness data from something smaller than a watch.',
                'skip_if' => 'You do not want a $5.99 monthly membership, or you need GPS and workout stats on your wrist.',
                'sub_scores' => [
                    ['label' => 'Sleep and HRV', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Fit', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Battery', 'val' => '9.3', 'pct' => '93%'],
                    ['label' => 'Running cost', 'val' => '8.8', 'pct' => '88%'],
                ],
                'pros' => [
                    'The inside is flat titanium, without the raised bumps of the Gen 3 ring.',
                    'It has 18 signal paths, up from 8, to keep reading when the ring rotates at night.',
                    'Oura rates the battery at 5 to 8 days, with a full charge in 20 to 80 minutes.',
                    'It is rated to 100 meters and comes in 12 sizes.',
                ],
                'cons' => [
                    'Full sleep stages, readiness scores, and long-term trends need the $5.99 monthly membership.',
                    'At 2.88 mm it is thicker than most wedding bands.',
                    'It has no GPS or screen, so a sports watch is better for strength and interval training.',
                ],
                'faqs' => [
                    ['q' => 'How long does the Oura Ring 4 battery last?', 'a' => 'Oura rates it at 5 to 8 days, depending on ring size. A full charge takes 20 to 80 minutes.'],
                    ['q' => 'Does Oura Ring 4 require a subscription?', 'a' => 'You need the $5.99 monthly membership for full sleep stages, HRV trends, and readiness scores once the trial ends.'],
                    ['q' => 'What changed from Oura Ring Gen 3 to Oura Ring 4?', 'a' => 'Oura Ring 4 has a flat titanium interior in place of raised sensor bumps, and 18 signal paths where Gen 3 had 8.'],
                ],
            ],
            'fellow-aiden' => [
                'brand' => 'Fellow',
                'product_name' => 'Fellow Aiden Precision Coffee Maker',
                'score' => 9.5,
                'score_label' => 'Outstanding',
                'award' => 'One cup or a full pot',
                'card_badge' => 'SCA certified',
                'build_standard' => '1,700 W, SCA certified',
                'chassis_material' => 'Matte BPA-free plastic with stainless accents and a double-wall thermal carafe (9.6 lb)',
                'test_duration' => $specMethod,
                'warranty' => '2 years, plus 1 year if you register it',
                'price' => '$399.95',
                'store_label' => 'Amazon and specialty coffee stores',
                'guarantee_note' => 'Both filter baskets come in the box.',
                'bottom_line' => 'Fellow Aiden brews one cup or ten, with a separate basket for each. It costs $399.95 and the body is mostly plastic. Buy a Moccamaster if you want metal and no app.',
                'buy_if' => 'You brew one cup on weekdays and a pot on weekends, and you like to adjust recipes.',
                'skip_if' => 'You want an all-metal machine or a coffee maker without Wi-Fi.',
                'sub_scores' => [
                    ['label' => 'Brew control', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Temperature', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Flexibility', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Build and app', 'val' => '8.9', 'pct' => '89%'],
                ],
                'pros' => [
                    'A cone basket brews about 200 ml, and a flat basket brews up to 1.5 liters.',
                    'Guided Brew sets the water temperature, bloom, and pulses for light, medium, or dark roasts.',
                    'It has a cold brew mode and a wake-up timer, and takes standard #2 cone filters.',
                    'The thermal carafe keeps coffee warm without a hot plate.',
                ],
                'cons' => [
                    'The body is mostly plastic, which stands out at $399.95.',
                    'Coffee can be stronger at the bottom of the carafe, so swirl it before you pour.',
                    'The Fellow app can be slow to connect over Wi-Fi.',
                ],
                'faqs' => [
                    ['q' => 'Can the Fellow Aiden brew a single cup?', 'a' => 'Yes. It comes with a cone basket for small brews from about 200 ml and a flat basket for up to 1.5 liters, or 10 cups.'],
                    ['q' => 'What filters does the Fellow Aiden use?', 'a' => 'Use #2 cone filters, such as Melitta #2, for single cups and 8–12 cup flat-bottom filters for larger brews.'],
                    ['q' => 'Fellow Aiden or Technivorm Moccamaster?', 'a' => 'Choose Aiden for single cups, custom recipes, cold brew, and scheduling. Choose the Moccamaster for a metal body and one simple switch.'],
                ],
            ],
            'shokz-openrun-pro-2' => [
                'brand' => 'Shokz',
                'product_name' => 'Shokz OpenRun Pro 2',
                'score' => 9.5,
                'score_label' => 'Outstanding',
                'award' => 'Running on roads',
                'card_badge' => 'Open ear, 30.3 g',
                'build_standard' => 'Titanium band, IP55',
                'chassis_material' => 'Nickel-titanium band with silicone (30.3 g / 1.06 oz)',
                'test_duration' => $specMethod,
                'warranty' => '2-year manufacturer warranty',
                'price' => '$179.95',
                'store_label' => 'Amazon, REI, and Best Buy',
                'guarantee_note' => 'Comes in Standard and Mini sizes.',
                'bottom_line' => 'OpenRun Pro 2 leaves your ears open so you can hear traffic. A separate bass driver is there to fix the thin sound and cheekbone buzz of older bone-conduction models. It costs $179.95 and charges over USB-C.',
                'buy_if' => 'You run or cycle near traffic and want music without blocking your ears.',
                'skip_if' => 'You swim, or you want noise cancelling for flights.',
                'sub_scores' => [
                    ['label' => 'Open-ear sound', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Running fit', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Battery', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Value', 'val' => '9.3', 'pct' => '93%'],
                ],
                'pros' => [
                    'Bone conduction handles mids and highs, and a separate air driver handles bass.',
                    'It charges over USB-C. Five minutes gives 2.5 hours, and a full charge lasts up to 12.',
                    'It weighs 30.3 g and has physical buttons you can press with gloves on.',
                    'Bluetooth 5.3 can stay connected to two devices at once.',
                ],
                'cons' => [
                    'IP55 covers sweat and rain but not swimming.',
                    'Open ears mean loud trains and planes will drown out your audio.',
                    'It supports SBC and AAC, but not LDAC or aptX.',
                ],
                'faqs' => [
                    ['q' => 'Does Shokz OpenRun Pro 2 still vibrate on your cheekbones?', 'a' => 'Less than older bone-conduction headphones. Bass now goes through a separate air driver, and bass caused most of the vibration.'],
                    ['q' => 'Can you swim with the Shokz OpenRun Pro 2?', 'a' => 'No. It is rated IP55 for sweat and rain. Shokz makes the IP68 OpenSwim Pro for swimming.'],
                    ['q' => 'What charging cable does the OpenRun Pro 2 use?', 'a' => 'It uses USB-C. Five minutes of charging gives 2.5 hours of playback.'],
                ],
            ],
            'benq-screenbar-halo-2' => [
                'brand' => 'BenQ',
                'product_name' => 'BenQ ScreenBar Halo 2',
                'score' => 9.3,
                'score_label' => 'Excellent',
                'award' => 'Working at night',
                'card_badge' => 'Front and rear light',
                'build_standard' => 'Front beam, rear light',
                'chassis_material' => 'Aluminum light bar, weighted clamp, and wireless dial',
                'test_duration' => $specMethod,
                'warranty' => '1-year limited warranty',
                'price' => '$179',
                'store_label' => 'Amazon, B&H Photo, and BenQ',
                'guarantee_note' => 'Fits flat and curved monitors 0.17 to 2.36 inches thick.',
                'bottom_line' => 'ScreenBar Halo 2 lights your desk from the top of your monitor and adds a rear light for the wall behind it. It costs three to four times as much as a basic light bar, so it makes sense if you will use the rear light and the wireless dial.',
                'buy_if' => 'You work late, own a flat or curved monitor, and want front and rear light from one bar.',
                'skip_if' => 'Your budget is under $60, or you keep a large webcam in the middle of a curved monitor.',
                'sub_scores' => [
                    ['label' => 'Glare control', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Rear light', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Controls', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'Value', 'val' => '8.6', 'pct' => '86%'],
                ],
                'pros' => [
                    'The front beam is angled to light the desk and stay off the screen.',
                    'BenQ rates the front light at more than 1,000 lux in the center, with a color rendering index of 95 or higher.',
                    'The rear light has three zones and brightens the wall behind the monitor.',
                    'A motion sensor turns the light on when you sit down and off when you leave.',
                ],
                'cons' => [
                    'At about $180 to $200, it costs three to four times as much as a basic light bar.',
                    'The center clamp can get in the way of a webcam.',
                    'The wireless dial needs recharging.',
                ],
                'faqs' => [
                    ['q' => 'Does the BenQ ScreenBar Halo 2 fit curved monitors?', 'a' => 'Yes. BenQ lists support for flat and curved monitors from 0.17 to 2.36 inches (0.43 to 6 cm) thick.'],
                    ['q' => 'Does the ScreenBar Halo 2 cause glare?', 'a' => 'It is designed to avoid it. The beam points down at the desk instead of at the screen.'],
                    ['q' => 'What is new in the ScreenBar Halo 2?', 'a' => 'It has a wider three-zone rear light, a rechargeable wireless dial, and a motion sensor.'],
                ],
            ],
            'dji-osmo-pocket-3' => [
                'brand' => 'DJI',
                'product_name' => 'DJI Osmo Pocket 3',
                'score' => 9.7,
                'score_label' => 'Outstanding',
                'award' => 'Travel video',
                'card_badge' => '1-inch sensor, 4K/120',
                'build_standard' => '3-axis gimbal, 179 g',
                'chassis_material' => 'Pocket camera with a 3-axis mechanical gimbal and a 2-inch rotating OLED screen (179 g)',
                'test_duration' => $specMethod,
                'warranty' => '1-year DJI warranty. DJI Care Refresh is optional',
                'price' => '$519',
                'store_label' => 'Amazon and B&H Photo',
                'guarantee_note' => 'The Creator Combo costs $669 and adds a microphone, battery handle, and wide-angle lens.',
                'bottom_line' => 'Osmo Pocket 3 has a 1-inch sensor and a real gimbal in a 179 g body. It has no water protection. The $669 Creator Combo is worth it if you record people talking.',
                'buy_if' => 'You film travel, YouTube, or vertical video and want steady footage at night from something that fits a pocket.',
                'skip_if' => 'You shoot in rain or surf, or you need optical zoom.',
                'sub_scores' => [
                    ['label' => 'Video', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Stabilization', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Portability', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Weather', 'val' => '8.2', 'pct' => '82%'],
                ],
                'pros' => [
                    'The 1-inch sensor and f/2.0 lens record 4K at up to 120 fps in 10-bit color.',
                    'The 2-inch, 700-nit screen turns to switch between horizontal and vertical video.',
                    'DJI rates the battery at up to 166 minutes, and it reaches 80% in 16 minutes.',
                    'It connects to a DJI Mic 2 without a receiver.',
                ],
                'cons' => [
                    'It has no water or dust protection, so keep it away from rain and sand.',
                    'The 20 mm lens is fixed, and zoom is digital.',
                    'At $519 to $669, it costs more than most action cameras.',
                ],
                'faqs' => [
                    ['q' => 'Is the DJI Osmo Pocket 3 Creator Combo worth $150 extra?', 'a' => 'Yes, if you record speech. For $669 you also get the DJI Mic 2 transmitter, a battery handle, a wide-angle lens, a mini tripod, and a bag.'],
                    ['q' => 'Is the DJI Osmo Pocket 3 waterproof?', 'a' => 'No. The gimbal motors are exposed, so keep it out of rain, water, and sand.'],
                    ['q' => 'How fast does the DJI Osmo Pocket 3 charge?', 'a' => 'It reaches 80% in about 16 minutes and 100% in about 32. DJI rates battery life at up to 166 minutes in 1080p at 24 fps.'],
                ],
            ],
            'sony-wh-1000xm6' => [
                'brand' => 'Sony',
                'product_name' => 'Sony WH-1000XM6',
                'score' => 9.5,
                'score_label' => 'Launch',
                'award' => 'Travel headphones',
                'card_badge' => 'Folds again',
                'build_standard' => 'QN3 chip, 12 microphones',
                'chassis_material' => 'Folding over-ear headphones with 30 mm carbon-fiber composite drivers (254 g)',
                'test_duration' => $specMethod,
                'warranty' => '1-year Sony warranty',
                'price' => '$449.99',
                'store_label' => 'Amazon, Best Buy, and B&H Photo',
                'guarantee_note' => 'Sold in Black, Platinum Silver, and Midnight Blue.',
                'bottom_line' => 'The WH-1000XM6 folds again, which the XM5 did not. It also has a faster noise-cancelling chip and four more microphones. It costs $449.99, so a discounted XM5 is still good value.',
                'buy_if' => 'You passed on the XM5 because it did not fold, or you take a lot of calls outdoors.',
                'skip_if' => 'You already own an XM5, or you can find one for under $300.',
                'sub_scores' => [
                    ['label' => 'Noise cancelling', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Travel', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Battery', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'Value', 'val' => '8.9', 'pct' => '89%'],
                ],
                'pros' => [
                    'It folds, unlike the XM5, and weighs 254 g.',
                    'It has the QN3 noise-cancelling chip and 12 microphones, up from 8.',
                    'It supports LDAC and LC3, and the app has a 10-band equalizer.',
                    'Sony rates it at 30 hours with noise cancelling. Three minutes of charging gives 3 hours.',
                ],
                'cons' => [
                    'It launched at $449.99, $50 more than the XM5.',
                    'A full charge takes about 3.5 hours.',
                    'The XM5 is often on sale for much less.',
                ],
                'faqs' => [
                    ['q' => 'Do the Sony WH-1000XM6 headphones fold?', 'a' => 'Yes. Sony brought back the folding hinge that it removed from the WH-1000XM5.'],
                    ['q' => 'What is the difference between the WH-1000XM6 and WH-1000XM5?', 'a' => 'The XM6 folds, uses the newer QN3 chip, has 12 microphones instead of 8, and adds LC3 and a 10-band equalizer. It launched at $449.99, $50 more than the XM5.'],
                    ['q' => 'What is the battery life of the Sony WH-1000XM6?', 'a' => 'Sony rates it at 30 hours with noise cancelling on and 40 hours with it off.'],
                ],
            ],
            'roborock-saros-z70' => [
                'brand' => 'Roborock',
                'product_name' => 'Roborock Saros Z70',
                'score' => 9.2,
                'score_label' => 'New idea',
                'award' => 'Homes with clutter',
                'card_badge' => 'Robot arm',
                'build_standard' => '22,000 Pa, 7.98 cm tall',
                'chassis_material' => '7.98 cm (3.14 in) robot vacuum with a folding 5-axis arm',
                'test_duration' => $specMethod,
                'warranty' => '1-year manufacturer warranty',
                'price' => '$1,899',
                'store_label' => 'Amazon and Roborock',
                'guarantee_note' => 'Prices range from $1,899 to $2,599 by bundle and retailer.',
                'bottom_line' => 'Saros Z70 is a slim robot vacuum with an arm that can pick up a sock. The arm lifts under about 10.6 oz, and the price starts at $1,899. Most homes will do fine with a cheaper Roborock.',
                'buy_if' => 'You like new technology, have low furniture, and want a robot that can move light clutter.',
                'skip_if' => 'You want good cleaning for under $1,000.',
                'sub_scores' => [
                    ['label' => 'New features', 'val' => '9.9', 'pct' => '99%'],
                    ['label' => 'Suction', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Clearance', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Price', 'val' => '7.8', 'pct' => '78%'],
                ],
                'pros' => [
                    'The arm can move socks, sandals, tissues, and small towels under about 10.6 oz.',
                    'Suction is rated at 22,000 Pa, with two anti-tangle rubber brushes.',
                    'At 7.98 cm tall, it fits under low sofas and beds.',
                    'Its camera and 3D sensors recognize more than 100 kinds of objects.',
                ],
                'cons' => [
                    'It costs $1,899 to $2,599.',
                    'The arm only lifts light items, and tidying adds time to each clean.',
                    'The hot-water dock takes up floor space.',
                ],
                'faqs' => [
                    ['q' => 'What can the Roborock Saros Z70 arm pick up?', 'a' => 'It picks up light items under about 10.6 ounces, such as socks, small towels, tissues, and sandals.'],
                    ['q' => 'How tall is the Roborock Saros Z70?', 'a' => 'It is 7.98 cm (3.14 inches) tall. Suction is rated at 22,000 Pa.'],
                    ['q' => 'How much does the Roborock Saros Z70 cost?', 'a' => 'We saw prices from about $1,899 to $2,599, depending on the bundle and retailer.'],
                ],
            ],
            'thunderbolt-5-docks' => [
                'brand' => 'CalDigit / Anker',
                'product_name' => 'CalDigit TS5 Plus and Anker Prime Thunderbolt 5 docks',
                'score' => 9.4,
                'score_label' => 'New standard',
                'award' => 'One-cable desks',
                'card_badge' => 'Thunderbolt 5',
                'build_standard' => '80 Gbps, 140 W charging',
                'chassis_material' => 'CalDigit TS5 Plus (about 20 ports) and Anker Prime 14-in-1 (14 ports)',
                'test_duration' => $specMethod,
                'warranty' => '2-year limited warranty',
                'price' => '$399',
                'store_label' => 'Amazon and B&H Photo',
                'guarantee_note' => 'You need a Thunderbolt 5 or USB4 v2 laptop to get full speed.',
                'bottom_line' => 'Get the CalDigit if you need 10-gigabit Ethernet and the most ports. Get the Anker if you want HDMI, no external power brick, and a lower price. With a Thunderbolt 4 laptop, both drop to 40 Gbps.',
                'buy_if' => 'You own a Thunderbolt 5 laptop and connect several displays or fast drives.',
                'skip_if' => 'Your laptop tops out at Thunderbolt 4, because either dock will run at 40 Gbps.',
                'sub_scores' => [
                    ['label' => 'Speed', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Charging', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Ports', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Value', 'val' => '8.7', 'pct' => '87%'],
                ],
                'pros' => [
                    'Data runs at 80 Gbps, double Thunderbolt 4, and displays can use up to 120 Gbps.',
                    'CalDigit TS5 Plus has about 20 ports, 10-gigabit Ethernet, and UHS-II card readers.',
                    'Anker Prime has HDMI 2.1, a built-in power supply, and sale prices around $320 to $350.',
                    'Both work with Thunderbolt 4 and USB4 devices.',
                ],
                'cons' => [
                    'The 120 Gbps mode is for displays only. Drives stay at 80 Gbps.',
                    'You need a Thunderbolt 5 or USB4 v2 laptop for full speed.',
                    'On the Anker, HDMI and DisplayPort share one connection, so you can use only one at a time.',
                ],
                'faqs' => [
                    ['q' => 'Does Thunderbolt 5 Bandwidth Boost make external SSDs faster?', 'a' => 'No. The 120 Gbps mode is for displays. Storage runs at up to 80 Gbps.'],
                    ['q' => 'Should I buy the CalDigit TS5 Plus or the Anker Prime dock?', 'a' => 'Choose CalDigit ($499 to $595) for about 20 ports and 10-gigabit Ethernet. Choose Anker ($399 list, often $320 to $350) for HDMI and a built-in power supply.'],
                    ['q' => 'Will a Thunderbolt 5 dock work with a Thunderbolt 4 laptop?', 'a' => 'Yes, at Thunderbolt 4 speed (40 Gbps).'],
                ],
            ],
            'ninja-luxe-cafe-premier' => [
                'brand' => 'Ninja',
                'product_name' => 'Ninja Luxe Café Premier ES601',
                'score' => 9.4,
                'score_label' => 'Good value',
                'award' => 'First espresso machine',
                'card_badge' => '3-in-1',
                'build_standard' => '1,650 W, built-in scale',
                'chassis_material' => 'Countertop espresso, drip, and cold brew machine with a 53 mm portafilter (25.7 lb)',
                'test_duration' => $specMethod,
                'warranty' => '1-year SharkNinja limited warranty',
                'price' => '$499.99',
                'old_price' => '$599.99',
                'store_label' => 'Amazon, Best Buy, and Target',
                'guarantee_note' => 'List price is $599.99. We saw it on sale for $499.99.',
                'bottom_line' => 'The ES601 makes espresso, drip coffee, and cold brew, and weighs the coffee for you. That helps beginners at $499.99. Experienced espresso drinkers will miss manual temperature control.',
                'buy_if' => 'You are new to espresso and also want drip coffee and cold brew from one machine.',
                'skip_if' => 'You want to set brew temperature yourself, or you already own a good grinder.',
                'sub_scores' => [
                    ['label' => 'Versatility', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Ease of use', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Value', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Manual control', 'val' => '8.6', 'pct' => '86%'],
                ],
                'pros' => [
                    'It makes espresso, drip coffee, and cold brew.',
                    'A built-in scale doses by weight, and the machine suggests one of 25 grind settings.',
                    'The frother works hands-free and has settings for dairy and plant milk.',
                    'The water tank holds 70 oz, and the machine often sells for $100 off.',
                ],
                'cons' => [
                    'You cannot fine-tune the brew temperature by hand.',
                    'It is large: about 13 × 13.4 × 14.6 inches and 25.7 lb.',
                    'The built-in grinder is wasted if you already own a good one.',
                ],
                'faqs' => [
                    ['q' => 'What does the Ninja Luxe Café Premier ES601 make?', 'a' => 'It makes espresso, drip coffee, and cold brew. It also has a built-in scale and a hands-free milk frother.'],
                    ['q' => 'How much does the Ninja Luxe Café Premier cost?', 'a' => 'The list price is $599.99. We have seen it on sale for $499.99 at Amazon, Best Buy, and Target.'],
                    ['q' => 'Does the Ninja Luxe Café Premier work with oat or almond milk?', 'a' => 'Yes. The frother has settings for dairy and plant-based milk.'],
                ],
            ],
            'qi2-2-25w-wireless-charging' => [
                'brand' => 'Belkin / Anker / Ugreen',
                'product_name' => 'Qi2 25W wireless chargers',
                'score' => 9.3,
                'score_label' => 'New standard',
                'award' => 'iPhone and Android homes',
                'card_badge' => 'Qi2 25W',
                'build_standard' => 'Qi2 25W, active cooling',
                'chassis_material' => 'Magnetic stands, pads, and power banks from Belkin, Anker, Ugreen, and Aukey',
                'test_duration' => $specMethod,
                'warranty' => 'Varies by brand',
                'price' => '$79',
                'store_label' => 'Amazon and Best Buy',
                'guarantee_note' => 'Works at up to 15 W with older Qi2 phones.',
                'bottom_line' => 'Qi2 25W raises magnetic wireless charging from 15 W to 25 W. You need both a phone and a charger that support it. If your phone charges at 15 W, a cheaper Qi2 stand is enough.',
                'buy_if' => 'Your phone supports Qi2 25W, or your household shares one charger between iPhone and Android.',
                'skip_if' => 'Your phone tops out at 15 W. Buy a cheaper Qi2 charger for now.',
                'sub_scores' => [
                    ['label' => 'Speed', 'val' => '9.6', 'pct' => '96%'],
                    ['label' => 'Cooling', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'Compatibility', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Older phones', 'val' => '9.0', 'pct' => '90%'],
                ],
                'pros' => [
                    'It charges supported phones to about 50% in roughly 25 minutes.',
                    'Some docks have fans, such as Belkin’s ChillBoost, to control heat.',
                    'One charger works with supported iPhones and Android phones.',
                    'Older Qi2 and Qi devices still charge at their own speeds.',
                ],
                'cons' => [
                    'Both the phone and the charger must support Qi2 25W.',
                    'New 3-in-1 docks cost more than older 15 W stands.',
                    'A USB-C cable at 45 W or more is still faster.',
                ],
                'faqs' => [
                    ['q' => 'How fast is Qi2 25W compared with standard Qi2?', 'a' => 'It raises peak power from 15 W to 25 W, about 66% more. A supported phone reaches 50% in roughly 25 minutes.'],
                    ['q' => 'Will a Qi2 25W charger work with older phones?', 'a' => 'Yes. Older Qi2 phones charge at up to 15 W, and standard Qi devices charge at their usual speed.'],
                    ['q' => 'Why do Qi2 25W docks have fans?', 'a' => 'Charging at 25 W makes more heat than charging at 15 W. Fans keep the phone cool enough to hold its charging speed.'],
                ],
            ],
        ];
    }
}
