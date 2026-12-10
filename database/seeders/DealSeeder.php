<?php

namespace Database\Seeders;

use App\Models\Deal;
use Illuminate\Database\Seeder;

class DealSeeder extends Seeder
{
    /**
     * Seed verified physical product retail deals & promo codes.
     */
    public function run(): void
    {
        Deal::query()->delete();

        $sampleDeals = [
            [
                'title' => 'Neurable One EEG ANC Headphones — $499 ($0/mo App + $100 Off GovX Heroes)',
                'description' => 'USA TODAY Editor’s Pick 2026: 12 dry earpad EEG sensors + 40 mm beryllium drivers. Ships now in the US with Free Returns until Jan 15.',
                'image' => '/images/deals/neurable-one.svg',
                'affiliate_url' => 'https://checkout.neurable.com/products/neurable-one?sca_ref=12924224.J9cbraa9Eb&sca_source=verdicttc.com',
                'coupon_code' => null,
                'badge_text' => '$399 HEROES / $499',
                'sub_badge_text' => 'Neurable Official',
                'button_text' => 'Buy Neurable One',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'HumeHealth Holiday Sale — Band 2.0 & Body Pod Up to 50% OFF + Extra $20 Referral Bonus',
                'description' => 'Official HumeHealth Holiday Event: $399 Bundle (50% OFF), Pod from $209 w/ extra $20 referral code, Free Shipping & 45-day returns.',
                'image' => '/images/deals/humehealth.svg',
                'affiliate_url' => 'https://www.humehealth.com/CHI58079',
                'coupon_code' => null,
                'badge_text' => '50% + $20 OFF',
                'sub_badge_text' => 'HumeHealth Official',
                'button_text' => 'Claim Holiday + $20 Off',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'KittySpout 304 Stainless Steel Cat Water Fountain — Up to 59% OFF + Extra 20% Code',
                'description' => 'Official KittySpout Cyber Monday deal: 2.2L from $44.95, Wireless 2.0 from $66.95, 4 free gifts + auto-applied 20% off referral discount.',
                'image' => '/images/deals/kittyspout.svg',
                'affiliate_url' => 'https://www.kittyspout.com/discount/KHANH26782',
                'coupon_code' => 'KHANH26782',
                'badge_text' => '59% + 20% OFF',
                'sub_badge_text' => 'KittySpout Official',
                'button_text' => 'Claim 20% Off',
                'order' => 0,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Sony WH-1000XM5 Wireless ANC Headphones — $298 (Save $102)',
                'description' => 'Lowest verified street price of the season on Sony’s #1 rated 30-hour noise-canceling headphones with carry case.',
                'image' => '/images/deals/sony-xm5.svg',
                'affiliate_url' => 'https://www.amazon.com/dp/B09XS7JWHH?tag=verdictlab-20',
                'coupon_code' => 'SONYXM5DEAL',
                'badge_text' => '26% OFF',
                'sub_badge_text' => 'Amazon Official',
                'button_text' => 'Check Amazon Price',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Roborock S8 MaxV Ultra Robot Vacuum & Hot-Wash Dock — $300 OFF',
                'description' => 'Flagship 10,000Pa robot vacuum with robotic corner brush and 140°F self-washing dock at an all-time low price.',
                'image' => '/images/deals/roborock.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Roborock+S8+MaxV+Ultra&tag=verdictlab-20',
                'coupon_code' => 'ROBOLAB300',
                'badge_text' => 'SAVE $300',
                'sub_badge_text' => 'Best Buy & Amazon',
                'button_text' => 'Claim $300 Off',
                'order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Keychron Q1 Max QMK/VIA Wireless Custom CNC Aluminum Keyboard',
                'description' => 'Take 15% off all fully assembled Gateron Jupiter Banana & Red switch editions with 2.4GHz 1000Hz receiver.',
                'image' => '/images/deals/keychron.svg',
                'affiliate_url' => 'https://www.keychron.com/products/keychron-q1-max-qmk-via-wireless-custom-mechanical-keyboard',
                'coupon_code' => 'VERDICT15',
                'badge_text' => '15% OFF',
                'sub_badge_text' => 'Direct Brand Store',
                'button_text' => 'Shop Keychron',
                'order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Breville Barista Express Impress Espresso Machine — Save $150',
                'description' => 'Brushed stainless steel espresso machine with integrated conical burr grinder and assisted 22lb tamping system.',
                'image' => '/images/deals/breville.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Breville+Barista+Express+Impress&tag=verdictlab-20',
                'coupon_code' => null,
                'badge_text' => 'SAVE $150',
                'sub_badge_text' => 'Amazon Kitchen',
                'button_text' => 'View Deal',
                'order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Anker Prime 27,650mAh (250W) Power Bank + 100W Charging Base',
                'description' => 'TSA carry-on approved 99.54Wh fast-charging laptop power bank with smart OLED telemetry screen.',
                'image' => '/images/deals/anker-gan.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Anker+Prime+27650mAh+Power+Bank&tag=verdictlab-20',
                'coupon_code' => 'ANKERLAB28',
                'badge_text' => '28% OFF',
                'sub_badge_text' => 'Amazon Official',
                'button_text' => 'Claim Bundle Deal',
                'order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Herman Miller Aeron & Workspace Ergonomics Sale — 25% OFF + Free Shipping',
                'description' => 'Save 25% sitewide on custom-configured Herman Miller Aeron, Embody, and Jarvis standing desks with 12-year warranty.',
                'image' => '/images/deals/herman-miller.svg',
                'affiliate_url' => 'https://store.hermanmiller.com/',
                'coupon_code' => 'ERGO25',
                'badge_text' => '25% OFF',
                'sub_badge_text' => 'Authorized Store',
                'button_text' => 'Shop Sale',
                'order' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($sampleDeals as $dealData) {
            Deal::create($dealData);
        }
    }
}
