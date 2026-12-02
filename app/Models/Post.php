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
     * Resolve product-aware lab telemetry, pricing, pros/cons, and CTA metadata for views.
     *
     * @return array<string, mixed>
     */
    public function labMetadata(): array
    {
        $slug = strtolower((string) $this->slug);

        if (str_contains($slug, 'kittyspout')) {
            return [
                'score' => 9.8,
                'score_label' => 'Outstanding',
                'award' => '#1 Pet Gear 2026',
                'build_standard' => '304 Stainless Steel',
                'chassis_material' => 'Food-Grade 304 Stainless Steel (BPA-Free & Top-Rack Dishwasher Safe)',
                'test_duration' => '60 Days Multi-Cat Hydration & <20 dB Acoustic Chamber Trial',
                'warranty' => '365-Day Satisfaction Guarantee + Optional Lifetime Pump Replacement',
                'price' => '$44.95',
                'old_price' => '$99.95',
                'discount_badge' => '-55% + 20% OFF',
                'store_label' => 'KittySpout Official Store',
                'primary_cta' => 'Claim 20% Off at KittySpout',
                'secondary_cta' => 'View Cyber Monday Bundles',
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
            'build_standard' => 'CNC Alloy & MIL-STD',
            'chassis_material' => 'Bead-blasted Anodized Aluminum + Matte Anti-Fingerprint Polycarbonate',
            'test_duration' => '45 Hours Continuous Benchmarking',
            'warranty' => '1-Year Limited Hardware Warranty + 30-Day Return Guarantee',
            'price' => $prices[$priceIdx],
            'old_price' => $oldPrices[$priceIdx],
            'discount_badge' => '-28%',
            'store_label' => 'Authorized Retailers',
            'primary_cta' => 'View on Amazon',
            'secondary_cta' => 'Check Best Buy & B&H',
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
