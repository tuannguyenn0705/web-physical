<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate XML Sitemap for search engines and affiliate verification crawlers.
     */
    public function index(): Response
    {
        $posts = Post::published()->latest('updated_at')->get();
        $categories = Category::active()
            ->withMax(['posts' => fn ($query) => $query->published()], 'updated_at')
            ->get();
        $pages = Page::active()->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('posts.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('posts.index', ['type' => 'review']), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('posts.index', ['type' => 'news']), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('posts.index', ['type' => 'tutorial']), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('deals.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ];

        foreach ($staticUrls as $item) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.e($item['loc']).'</loc>'."\n";
            $xml .= '    <changefreq>'.$item['changefreq'].'</changefreq>'."\n";
            $xml .= '    <priority>'.$item['priority'].'</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        foreach ($pages as $page) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.e(route('pages.show', $page->slug)).'</loc>'."\n";
            $xml .= '    <lastmod>'.$page->updated_at->toAtomString().'</lastmod>'."\n";
            $xml .= '    <changefreq>monthly</changefreq>'."\n";
            $xml .= '    <priority>0.7</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        foreach ($categories as $category) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.e(route('categories.show', $category->slug)).'</loc>'."\n";
            if ($category->posts_max_updated_at) {
                $xml .= '    <lastmod>'.Carbon::parse($category->posts_max_updated_at)->toAtomString().'</lastmod>'."\n";
            }
            $xml .= '    <changefreq>weekly</changefreq>'."\n";
            $xml .= '    <priority>0.8</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        foreach ($posts as $post) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.e(route('posts.show', $post->slug)).'</loc>'."\n";
            $xml .= '    <lastmod>'.($post->updated_at ?? $post->created_at)->toAtomString().'</lastmod>'."\n";
            $xml .= '    <changefreq>weekly</changefreq>'."\n";
            $xml .= '    <priority>0.8</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Generate GEO-compliant llms.txt index for AI answer engines and citation crawlers.
     */
    public function llms(): Response
    {
        $categories = Category::active()->orderBy('order')->get();
        $reviews = Post::published()->ofType('review')->with('category')->latest('published_at')->take(25)->get();
        $news = Post::published()->ofType('news')->with('category')->latest('published_at')->take(25)->get();
        $guides = Post::published()->ofType('tutorial')->with('category')->latest('published_at')->take(15)->get();

        $lines = [
            '# VerdictTC.com',
            '',
            '> Independent consumer hardware review lab covering physical products across audio, desk ergonomics, smart home appliances, kitchen & coffee gear, everyday carry, fitness recovery tech, and fashion, apparel & accessories. Every article provides verified technical specifications, street pricing, pros/cons, and transparent methodology.',
            '',
            '## Core Sections',
            '- [Homepage]('.route('home').'): Featured lab reviews, hardware news briefings, and verified retail deals.',
            '- [All Product Reviews]('.route('posts.index', ['type' => 'review']).'): Hands-on physical product reviews with specs and lab scores.',
            '- [Hardware News & First Looks]('.route('posts.index', ['type' => 'news']).'): Major consumer hardware launches, spec breakdowns, and retail pricing alerts.',
            '- [Buying Guides]('.route('posts.index', ['type' => 'tutorial']).'): Head-to-head hardware comparisons and category buying guides.',
            '- [Verified Retail Deals]('.route('deals.index').'): Active partner offers and e-commerce discounts.',
            '- [XML Sitemap]('.route('sitemap').'): Full search engine sitemap.',
            '',
            '## Product Categories',
        ];

        foreach ($categories as $category) {
            $lines[] = '- ['.$category->name.']('.route('categories.show', $category->slug).'): '.$category->description;
        }

        if ($reviews->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Latest Lab Reviews';
            foreach ($reviews as $post) {
                $date = ($post->published_at ?? $post->created_at)?->format('Y-m-d');
                $lines[] = '- ['.$post->title.']('.route('posts.show', $post->slug).') ('.$date.'): '.$post->excerpt;
            }
        }

        if ($news->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Latest Hardware News';
            foreach ($news as $post) {
                $date = ($post->published_at ?? $post->created_at)?->format('Y-m-d');
                $lines[] = '- ['.$post->title.']('.route('posts.show', $post->slug).') ('.$date.'): '.$post->excerpt;
            }
        }

        if ($guides->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Buying Guides';
            foreach ($guides as $post) {
                $date = ($post->published_at ?? $post->created_at)?->format('Y-m-d');
                $lines[] = '- ['.$post->title.']('.route('posts.show', $post->slug).') ('.$date.'): '.$post->excerpt;
            }
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
