<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed the About, Contact, affiliate disclosure, privacy, and terms pages.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About VerdictTC.com and How We Review',
                'meta_title' => 'About VerdictTC.com and How We Review Products',
                'meta_description' => 'VerdictTC.com compares products using specs, store policies, and customer reviews. Learn what our labels mean, how we score, and how we make money.',
                'is_active' => true,
                'content' => '
                    <p class="lead"><strong>VerdictTC.com</strong> is an independent site that reviews and compares products. We cover headphones, desk gear, home appliances, coffee machines, travel gear, fitness devices, and fashion.</p>
                    <h2>How we review products</h2>
                    <p>Most of our articles are based on research. We read the manufacturer’s specifications, the store’s shipping and return policies, and customer and press reviews. Then we compare the product with its closest alternatives. Each article says which method we used:</p>
                    <ul>
                        <li><strong>Hands-on review:</strong> we used the product ourselves. The photos in the article are our own unless the caption says otherwise.</li>
                        <li><strong>Research-based review:</strong> we have not used the product. We read store policies, customer ratings, and published reviews.</li>
                        <li><strong>Spec comparison:</strong> we compared the manufacturer’s figures and retail listings. We have not measured the product.</li>
                    </ul>
                    <h2>What our scores mean</h2>
                    <p>A score out of 10 is our editorial opinion of the product for the buyer described in the article. It is not a laboratory measurement or an average of customer ratings.</p>
                    <h2>Prices</h2>
                    <p>We record the price on the day we write or update an article. Stores change prices often, so check the store page before you buy.</p>
                    <h2>How we make money</h2>
                    <p>Some links on this site are affiliate links. If you buy through one, we may earn a commission at no extra cost to you. Read our <a href="/pages/affiliate-disclosure">affiliate disclosure</a> for details.</p>
                    <h2>Corrections</h2>
                    <p>If you find a mistake or an outdated price, email <a href="mailto:editorial@verdicttc.com">editorial@verdicttc.com</a>. We will check it and fix the article.</p>
                ',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Us',
                'meta_title' => 'Contact VerdictTC.com',
                'meta_description' => 'Email VerdictTC.com about a review, a correction, an outdated price, or an affiliate partnership.',
                'is_active' => true,
                'content' => '
                    <p class="lead">Email us if you have a question about a review, found a mistake, or want to discuss a partnership.</p>
                    <h2>Email</h2>
                    <ul>
                        <li>Reviews and corrections: <a href="mailto:editorial@verdicttc.com">editorial@verdicttc.com</a></li>
                        <li>Deals and partnerships: <a href="mailto:deals@verdicttc.com">deals@verdicttc.com</a></li>
                    </ul>
                    <h2>Mailing address</h2>
                    <p><strong>VerdictTC.com LLC</strong><br>
                    1200 17th Street NW, Suite 500<br>
                    Washington, D.C. 20036<br>
                    United States</p>
                    <h2>For brands and affiliate networks</h2>
                    <p>You can send us product information or an affiliate offer. We decide what to cover, and an offer does not guarantee a review or a good score.</p>
                ',
            ],
            [
                'slug' => 'affiliate-disclosure',
                'title' => 'Affiliate Disclosure',
                'meta_title' => 'Affiliate Disclosure - VerdictTC.com',
                'meta_description' => 'VerdictTC.com earns commissions from some links to Amazon, brand stores, and other retailers. Here is how affiliate links work and what they cost you.',
                'is_active' => true,
                'content' => '
                    <p class="lead">VerdictTC.com is supported by its readers. Some links on this site are affiliate links, which means a store may pay us when you buy something.</p>
                    <h2>Amazon Associates</h2>
                    <p><strong>As an Amazon Associate, VerdictTC.com earns from qualifying purchases.</strong> Amazon and the Amazon logo are trademarks of Amazon.com, Inc. or its affiliates.</p>
                    <h2>How affiliate links work</h2>
                    <p>When you click a link or button to a store and buy something, the store may pay us a commission. The price you pay does not change. Some of our links also add a discount code for you.</p>
                    <ul>
                        <li>We work with Amazon Associates, Impact, and individual brand stores.</li>
                        <li>If you return the product, we usually lose the commission.</li>
                        <li>Our reviews list drawbacks and say who should skip a product, including products we have links for.</li>
                    </ul>
                    <p>This disclosure follows the Federal Trade Commission’s endorsement guides (16 CFR Part 255). Questions? Email <a href="mailto:editorial@verdicttc.com">editorial@verdicttc.com</a>.</p>
                ',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'meta_title' => 'Privacy Policy - VerdictTC.com',
                'meta_description' => 'What information VerdictTC.com collects, how affiliate cookies work, and how to ask us to delete your data.',
                'is_active' => true,
                'content' => '
                    <p class="lead">This policy explains what information <strong>VerdictTC.com LLC</strong> collects when you use this site and what we do with it.</p>
                    <h2>1. Information we collect</h2>
                    <ul>
                        <li><strong>Information you give us:</strong> if you sign up for deal emails or write to us, we keep your email address so we can send the emails or reply.</li>
                        <li><strong>Usage information:</strong> we count page views and clicks on deal links. Our web server also keeps standard logs, which can include your IP address and browser type.</li>
                    </ul>
                    <h2>2. Cookies and affiliate links</h2>
                    <p>This site uses cookies it needs to work. When you click a link to a store, that store or its affiliate network may set its own cookie so it can credit the sale to us or apply a discount. Their privacy policies apply on their sites.</p>
                    <h2>3. Sharing</h2>
                    <p>We do not sell, rent, or trade subscriber email addresses. To unsubscribe, write to us and we will remove your address.</p>
                    <h2>4. Your rights</h2>
                    <p>Depending on where you live, laws such as the GDPR or CCPA may let you see, correct, or delete your personal data. Email <a href="mailto:editorial@verdicttc.com">editorial@verdicttc.com</a> to make a request.</p>
                ',
            ],
            [
                'slug' => 'terms-of-service',
                'title' => 'Terms of Service',
                'meta_title' => 'Terms of Service - VerdictTC.com',
                'meta_description' => 'The terms for using VerdictTC.com, including content use, store prices, and who handles orders and warranties.',
                'is_active' => true,
                'content' => '
                    <p class="lead">By using <strong>VerdictTC.com</strong>, you agree to these terms.</p>
                    <h2>1. Our content</h2>
                    <p>Our original text, tables, and photos belong to VerdictTC.com LLC. Product images and trademarks belong to their owners. You may quote short passages if you credit us and link to the page.</p>
                    <h2>2. Prices and availability</h2>
                    <p>Prices, stock, and coupon codes change often. The price on the store’s checkout page is the one that applies.</p>
                    <h2>3. Orders and warranties</h2>
                    <p>We do not sell or ship products. The store or manufacturer handles your order, delivery, returns, and warranty.</p>
                    <h2>4. No professional advice</h2>
                    <p>Our articles are general information. Data from fitness and health devices does not replace advice from a doctor.</p>
                ',
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}
