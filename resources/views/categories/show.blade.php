@extends('layouts.app')

@php
    $isFirstPage = $posts->currentPage() === 1;
    $seoTitle = $category->meta_title ?: $category->name . ' Reviews & Buying Advice';
    $categoryUrl = route('categories.show', $category->slug);
    $canonicalUrl = $isFirstPage ? $categoryUrl : route('categories.show', ['slug' => $category->slug, 'page' => $posts->currentPage()]);

    $categorySchemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $category->name,
        'description' => $category->description,
        'url' => $canonicalUrl,
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $posts->values()->map(fn ($post, $index) => [
                '@type' => 'ListItem',
                'position' => $posts->firstItem() + $index,
                'name' => $post->title,
                'url' => route('posts.show', $post->slug),
            ])->all(),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

    $breadcrumbSchemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => $categoryUrl],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp

@section('title', $seoTitle . ($isFirstPage ? '' : ', Page ' . $posts->currentPage()) . ' | VerdictTC')
@section('meta_description', Str::limit($category->description ?: $category->name . ' reviews with specs, prices, pros and cons, and buyer FAQs.', 158))
@section('canonical', $canonicalUrl)
@if($posts->isEmpty())
    @section('meta_robots', 'noindex, follow')
@endif

@push('styles')
    <script type="application/ld+json">{!! $categorySchemaJson !!}</script>
    <script type="application/ld+json">{!! $breadcrumbSchemaJson !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-10 mb-8 shadow-2xs">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-3">
            <a href="{{ route('home') }}" class="hover:text-slate-900 transition">Home</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-700 font-bold" aria-current="page">{{ $category->name }}</span>
        </nav>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-slate-600 text-sm sm:text-base mt-2 max-w-2xl">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($posts as $post)
            <x-product-review-card :post="$post" />
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200/80 text-slate-500">
                <p class="text-base font-bold text-slate-700">No product reviews found in this category yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">{{ $posts->links('vendor.pagination.custom') }}</div>

    @if($isFirstPage && $category->intro)
        <section class="mt-12 bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-10 shadow-2xs">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">What to check before you buy</h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mt-3 max-w-3xl">{{ $category->intro }}</p>
        </section>
    @endif

    @if($otherCategories->isNotEmpty())
        <nav aria-label="Other categories" class="mt-8 flex flex-wrap items-center gap-2">
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500 mr-1">Other categories:</span>
            @foreach($otherCategories as $otherCategory)
                <a href="{{ route('categories.show', $otherCategory->slug) }}"
                   class="px-3.5 py-2 rounded-xl bg-white hover:bg-amber-50 text-slate-700 hover:text-slate-950 border border-slate-200/80 hover:border-amber-400 text-xs font-bold transition">
                    {{ $otherCategory->name }}
                </a>
            @endforeach
        </nav>
    @endif
</div>
@endsection
