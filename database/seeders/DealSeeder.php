<?php

namespace Database\Seeders;

use App\Models\Deal;
use Illuminate\Database\Seeder;

class DealSeeder extends Seeder
{
    /**
     * Reset the deals table to the general retail deals.
     *
     * Partner deals (KittySpout, HumeHealth, Neurable, MemoMind, and fashion) come from their own seeders.
     * This deletes every deal first, so do not run it on production. Use EditorialRefreshSeeder there.
     */
    public function run(): void
    {
        Deal::query()->delete();

        foreach (self::retailDeals() as $deal) {
            Deal::create($deal);
        }
    }

    /**
     * General retail deals without prices or codes that we cannot confirm.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function retailDeals(): array
    {
        return [
            [
                'title' => 'Sony WH-1000XM5 noise-cancelling headphones',
                'description' => 'The older Sony model has a 30-hour battery rating and LDAC. It often sells for less than the newer WH-1000XM6.',
                'image' => '/images/deals/sony-xm5.svg',
                'affiliate_url' => 'https://www.amazon.com/dp/B09XS7JWHH?tag=verdictlab-20',
                'coupon_code' => null,
                'badge_text' => 'HEADPHONES',
                'sub_badge_text' => 'Amazon',
                'button_text' => 'Check Amazon price',
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Roborock S8 MaxV Ultra robot vacuum and mop',
                'description' => 'Has 10,000 Pa of suction, a side brush that reaches into corners, and a dock that washes the mop with hot water.',
                'image' => '/images/deals/roborock.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Roborock+S8+MaxV+Ultra&tag=verdictlab-20',
                'coupon_code' => null,
                'badge_text' => 'ROBOT VACUUM',
                'sub_badge_text' => 'Amazon',
                'button_text' => 'Check Amazon price',
                'order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Keychron Q1 Max wireless aluminum keyboard',
                'description' => 'A 75% keyboard with hot-swap switches and 1000 Hz wireless. The regular price is $229.99, and Keychron runs sales often.',
                'image' => '/images/deals/keychron.svg',
                'affiliate_url' => 'https://www.keychron.com/products/keychron-q1-max-qmk-via-wireless-custom-mechanical-keyboard',
                'coupon_code' => null,
                'badge_text' => 'KEYBOARD',
                'sub_badge_text' => 'Keychron store',
                'button_text' => 'Check Keychron price',
                'order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Breville Barista Express Impress espresso machine',
                'description' => 'Grinds, helps you dose, and tamps with a lever. The list price is $799.95.',
                'image' => '/images/deals/breville.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Breville+Barista+Express+Impress&tag=verdictlab-20',
                'coupon_code' => null,
                'badge_text' => 'ESPRESSO',
                'sub_badge_text' => 'Amazon',
                'button_text' => 'Check Amazon price',
                'order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Anker Prime 27,650mAh power bank (250 W)',
                'description' => 'Charges a laptop and two other devices, and stays just under the 100 Wh limit for carry-on bags.',
                'image' => '/images/deals/anker-gan.svg',
                'affiliate_url' => 'https://www.amazon.com/s?k=Anker+Prime+27650mAh+Power+Bank&tag=verdictlab-20',
                'coupon_code' => null,
                'badge_text' => 'POWER BANK',
                'sub_badge_text' => 'Amazon',
                'button_text' => 'Check Amazon price',
                'order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Herman Miller Aeron and other office chairs',
                'description' => 'Compare Aeron sizes and check current sales at the Herman Miller store. The Aeron has a 12-year warranty.',
                'image' => '/images/deals/herman-miller.svg',
                'affiliate_url' => 'https://store.hermanmiller.com/',
                'coupon_code' => null,
                'badge_text' => 'OFFICE CHAIRS',
                'sub_badge_text' => 'Herman Miller store',
                'button_text' => 'See current prices',
                'order' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];
    }
}
