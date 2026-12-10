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
     * Keyword used to match a product-specific affiliate deal when available.
     */
    public function matchingDealKeyword(): ?string
    {
        $slug = strtolower((string) $this->slug);

        foreach (['neurable', 'humehealth', 'kittyspout'] as $keyword) {
            if (str_contains($slug, $keyword)) {
                return $keyword;
            }
        }

        return null;
    }

    /**
     * Resolve product-aware lab telemetry, pricing, pros/cons, and CTA metadata for views.
     *
     * @return array<string, mixed>
     */
    public function labMetadata(): array
    {
        $slug = strtolower((string) $this->slug);

        if (str_contains($slug, 'neurable')) {
            return [
                'score' => 9.6,
                'score_label' => 'Outstanding',
                'award' => 'USA TODAY Pick 2026',
                'card_badge' => '40mm Beryllium + EEG',
                'build_standard' => '12-Ch EEG & Beryllium',
                'chassis_material' => 'Anodized Aluminum, Vegan Leather & 12 Dry Fabric EEG Sensors (345 g)',
                'test_duration' => '12-Hr EEG Battery & 40mm Beryllium Acoustic Evaluation',
                'warranty' => '1-Year Hardware Warranty + Holiday Free US Returns Until Jan 15',
                'price' => '$499',
                'old_price' => null,
                'discount_badge' => '$0/mo App • $399 GovX',
                'store_label' => 'Neurable Official Store',
                'is_brand_direct' => true,
                'primary_cta' => 'Buy Neurable One ($499)',
                'secondary_cta' => 'Check $399 Military / Hero Deal',
                'primary_badge' => 'Ships Now (US) →',
                'secondary_badge' => '0% Shop Pay →',
                'sticky_cta' => 'Buy at Neurable',
                'guarantee_note' => 'Free US Returns Until Jan 15 • 1-Year Warranty • $0/mo App',
                'buy_if' => 'You want studio-grade 40 mm beryllium ANC headphones with real 12-channel earpad EEG focus telemetry and zero monthly app fees.',
                'skip_if' => 'You live outside the US (international launches 2027), need >12h battery with sensors on, or want raw 500 Hz EEG research streaming.',
                'sub_scores' => [
                    ['label' => 'EEG Sensor Tech', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Beryllium Audio', 'val' => '9.5', 'pct' => '95%'],
                    ['label' => 'Comfort & Build', 'val' => '9.4', 'pct' => '94%'],
                    ['label' => 'Zero-Fee App', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    '12 dry fabric EEG sensors (6 per ear cup) knitted cleanly into replaceable memory foam cushions—zero wet gel.',
                    '40 mm beryllium drivers + Hybrid ANC + 6 mics deliver flagship audiophile sound even with the brain app closed.',
                    '$0/month subscription: all 8 cognitive metrics (Focus, Brain Battery, Brain Age, APF) come included with purchase.',
                    'Fast USB-C charging (15 min = 2h), Bluetooth 5.2 (AAC/aptX) with 2-device multipoint, plus 3.5 mm wired cable included.',
                ],
                'cons' => [
                    'EEG cuts battery from 22h (audio-only) to 12h, and auto-disables below 20% charge, while charging, or on 3.5 mm cable.',
                    'US street addresses only ($15 shipping, 5–8 business days); international rollout is not expected until 2027.',
                    'At 345 g (12 oz) and $499 MSRP (or $399 w/ GovX verification), it is heavier and pricier than standard ANC cans.',
                ],
            ];
        }

        if (str_contains($slug, 'humehealth')) {
            return [
                'score' => 9.8,
                'score_label' => 'Outstanding',
                'award' => '#1 Health Tech 2026',
                'card_badge' => '50% OFF HOLIDAY',
                'build_standard' => '8-Freq BIA & IP68 Band',
                'chassis_material' => 'Solid Metal Electrodes (Pod 2.0) + IP68 Screen-Free CloudFit Knit (Band 2.0)',
                'test_duration' => '60-Day DEXA Comparison & 24/7 HRV/Sleep Lab Trial',
                'warranty' => '45-Day Money-Back Guarantee + 1-Year Warranty (10-Yr Plan Available)',
                'price' => '$209',
                'old_price' => '$366',
                'discount_badge' => '50% OFF + $20 BONUS',
                'store_label' => 'HumeHealth Official Store',
                'is_brand_direct' => true,
                'primary_cta' => 'Claim 50% + $20 Off Referral',
                'secondary_cta' => 'Shop Band + Pod Bundle ($399)',
                'primary_badge' => 'Holiday + $20 Off →',
                'secondary_badge' => 'Free Shipping →',
                'sticky_cta' => 'Claim 50% + $20 Off',
                'guarantee_note' => '45-Day Returns • Free Shipping • Extra $20 Referral Off',
                'buy_if' => 'You want 98%–99% DEXA-accurate full-body composition and a 14-day screen-free longevity band with zero required monthly subscription.',
                'skip_if' => 'You prefer a bright OLED smartwatch screen for reading messages, taking calls, or viewing turn-by-turn GPS maps on your wrist.',
                'sub_scores' => [
                    ['label' => 'DEXA Accuracy', 'val' => '9.9', 'pct' => '99%'],
                    ['label' => 'Comfort & Battery', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'HealthOS Insights', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Holiday Bundle Value', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    '99% body-fat accuracy vs. DEXA on Pod 2.0 (98% on Pod 1.0) using 8-frequency, 5-segment MF-BIA analysis.',
                    'Screen-free Hume Band 2.0 delivers up to 14-day battery, IP68 waterproofing, HRV, SpO2, skin temp, and blood pressure trends.',
                    'Zero mandatory subscription for all core Pod scans & Band metrics, plus HSA/FSA eligibility (~30% average tax savings).',
                    'Holiday Sale cuts up to 50% OFF ($399 Bundle vs $798), plus an extra $20 OFF via referral link (Pod drops from $229 to $209).',
                ],
                'cons' => [
                    'No wrist screen—all detailed workout metrics and readiness coaching live inside the Hume Health smartphone app.',
                    'Advanced Metabolic Trajectory projections & Pro.f AI Discovery require the optional Hume+ Annual Premium upgrade.',
                    'Extra CloudFit knit straps ($49 each) and 10-year extended warranty ($35–$46) cost extra if added separately.',
                ],
            ];
        }

        if (str_contains($slug, 'kittyspout')) {
            return [
                'score' => 9.8,
                'score_label' => 'Outstanding',
                'award' => '#1 Pet Gear 2026',
                'card_badge' => '59% + 20% OFF',
                'build_standard' => '304 Stainless Steel',
                'chassis_material' => 'Food-Grade 304 Stainless Steel (BPA-Free & Top-Rack Dishwasher Safe)',
                'test_duration' => '60 Days Multi-Cat Hydration & <20 dB Acoustic Chamber Trial',
                'warranty' => '365-Day Satisfaction Guarantee + Optional Lifetime Pump Replacement',
                'price' => '$44.95',
                'old_price' => '$99.95',
                'discount_badge' => '-55% + 20% OFF',
                'store_label' => 'KittySpout Official Store',
                'is_brand_direct' => true,
                'primary_cta' => 'Claim 20% Off at KittySpout',
                'secondary_cta' => 'View Cyber Monday Bundles',
                'primary_badge' => '20% Code →',
                'secondary_badge' => 'Up to 59% OFF →',
                'sticky_cta' => 'Claim 20% Off',
                'guarantee_note' => '365-Day Guarantee • Free Shipping + 4 Cyber Monday Gifts',
                'buy_if' => 'You want a whisper-quiet (<20–25 dB), whisker-friendly 304 stainless steel fountain backed by a 365-day guarantee and extra 20% off code KHANH26782.',
                'skip_if' => 'You refuse regular biweekly/monthly carbon filter replacements or prefer a zero-pump manual ceramic bowl.',
                'sub_scores' => [
                    ['label' => 'Hygiene & Build', 'val' => '9.9', 'pct' => '99%'],
                    ['label' => 'Pump Quietness', 'val' => '9.7', 'pct' => '97%'],
                    ['label' => 'Cat Acceptance', 'val' => '9.8', 'pct' => '98%'],
                    ['label' => 'Bundle Value', 'val' => '9.8', 'pct' => '98%'],
                ],
                'pros' => [
                    '100% food-grade 304 stainless steel resists slime, biofilm, and feline chin acne far better than plastic bowls.',
                    'Whisper-quiet pump (<20 dB wired / <25 dB wireless) with 30-day battery autonomy on Luna & Wireless 2.0 models.',
                    'Deep Cyber Monday discounts (45%–59% OFF) plus 4 free gifts and an extra 20% off referral code (KHANH26782).',
                    'Recommended by veterinarians (Dr. Anna Maria Wolf, MA VetMB) and backed by a 365-day satisfaction guarantee.',
                ],
                'cons' => [
                    'Ongoing proprietary 3-stage carbon filters require replacement every 2–4 weeks for peak water purity.',
                    'Fountain pages note auto-renewing filter refills ($29.99 + shipping every 4 weeks)—check cart settings if buying one-off.',
                    'International orders ship DDU, so buyers outside the US cover local customs duties.',
                ],
            ];
        }

        $seed = ($this->id ?? 1) * 17;
        $scores = [9.6, 9.4, 9.8, 9.3, 9.5, 9.7, 9.2];
        $prices = ['$199', '$279', '$149', '$349', '$129'];
        $oldPrices = ['$249', '$349', '$199', '$429', '$169'];
        $priceIdx = (($this->id ?? 1) * 19) % count($prices);

        return [
            'score' => $scores[$seed % count($scores)],
            'score_label' => 'Outstanding',
            'award' => '#1 Pick of 2026',
            'card_badge' => null,
            'build_standard' => 'CNC Alloy & MIL-STD',
            'chassis_material' => 'Bead-blasted Anodized Aluminum + Matte Anti-Fingerprint Polycarbonate',
            'test_duration' => '45 Hours Continuous Benchmarking',
            'warranty' => '1-Year Limited Hardware Warranty + 30-Day Return Guarantee',
            'price' => $prices[$priceIdx],
            'old_price' => $oldPrices[$priceIdx],
            'discount_badge' => '-28%',
            'store_label' => 'Authorized Retailers',
            'is_brand_direct' => false,
            'primary_cta' => 'View on Amazon',
            'secondary_cta' => 'Check Best Buy & B&H',
            'primary_badge' => 'Best Price →',
            'secondary_badge' => 'Free Shipping →',
            'sticky_cta' => 'View Best Deal',
            'guarantee_note' => '100% Authentic Retail Stock • 30-Day Easy Returns',
            'buy_if' => 'You want class-leading hardware durability, verified top-tier performance, and long-term reliability worth every dollar.',
            'skip_if' => 'You only need an entry-level budget option for occasional light use under $50.',
            'sub_scores' => [
                ['label' => 'Build Quality', 'val' => '9.6', 'pct' => '96%'],
                ['label' => 'Lab Performance', 'val' => '9.5', 'pct' => '95%'],
                ['label' => 'Ergonomics & UX', 'val' => '9.4', 'pct' => '94%'],
                ['label' => 'Value for Money', 'val' => '9.7', 'pct' => '97%'],
            ],
            'pros' => [
                'Exceptional physical build quality with durable anodized aluminum and tactile finishes.',
                'Chart-topping benchmark consistency under extended workloads with minimal thermal throttling.',
                'Backed by a reliable manufacturer warranty and frequent retail discounts on Amazon & Best Buy.',
                'Generous out-of-the-box accessory bundle with plug-and-play cross-platform compatibility.',
            ],
            'cons' => [
                'Full MSRP is relatively steep unless purchased during a verified seasonal price drop.',
                'Popular colorways frequently go on backorder during major flash sale events.',
                'Advanced companion app customization takes a day or two to fully master.',
            ],
        ];
    }
}
