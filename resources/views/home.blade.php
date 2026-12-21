@extends('layouts.app')

@section('title', 'VerdictTC.com: Product Reviews, Buying Guides & Deals')
@section('meta_description', 'Reviews of headphones, smart home gear, kitchen tech, wearables, and fashion. Each one covers specs, price, pros and cons, and who should skip it.')
@section('canonical', route('home'))

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('home').'#organization',
                    'name' => 'VerdictTC.com',
                    'url' => route('home'),
                    'logo' => asset('favicon.png?v=3'),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => route('home').'#website',
                    'name' => 'VerdictTC.com',
                    'url' => route('home'),
                    'inLanguage' => 'en-US',
                    'publisher' => ['@id' => route('home').'#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => route('posts.index').'?search={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
<h1 class="sr-only">VerdictTC.com product reviews, buying guides, and deals</h1>

@php
    $heroKingPost = $featuredPosts->first();
    $heroKingMeta = $heroKingPost ? $heroKingPost->labMetadata() : null;
    $heroKingIsGeneric = (bool) ($heroKingMeta['is_generic'] ?? false);
    $heroBentoPosts = $featuredPosts->slice(1, 3);
@endphp

{{-- ====================================================================== --}}
{{-- 1. HERO BENTO GRID SECTION (1 KING PRODUCT CARD + 3 BENTO SIDE CARDS)  --}}
{{-- ====================================================================== --}}
<section class="relative bg-white border-b border-slate-200/80 pt-6 sm:pt-8 pb-12 sm:pb-16 overflow-hidden">
    {{-- Subtle Ambient Studio Lighting --}}
    <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 right-1/4 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Section Header Strip --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-900 text-amber-400 font-mono text-[11px] font-bold uppercase tracking-wider shadow-2xs shrink-0">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    Featured reviews
                </span>
                <span class="text-xs sm:text-sm font-semibold text-slate-600">
                    Specs, price, pros and cons, and how we reviewed each product
                </span>
            </div>

            <div class="flex items-center gap-4 text-xs font-bold shrink-0">
                <a href="#comparison-lab" class="text-slate-600 hover:text-slate-900 inline-flex items-center gap-1 transition">
                    <span>Compare specs</span>
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('deals.index') }}" class="text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1 transition">
                    <span>Current deals →</span>
                </a>
            </div>
        </div>

        {{-- BENTO GRID (12 COLUMNS) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            {{-- LEFT: KING PRODUCT OF THE WEEK (7 COLUMNS) --}}
            @if($heroKingPost)
                <article class="bento-tilt-card lg:col-span-7 relative rounded-3xl bg-slate-900 text-white overflow-hidden border border-slate-800 shadow-[0_24px_60px_-15px_rgba(15,23,42,0.3)] flex flex-col justify-between min-h-[480px] sm:min-h-[540px] group">
                    {{-- Full-bleed Product Image with Smooth Zoom --}}
                    <div class="absolute inset-0 overflow-hidden">
                        @if($heroKingPost->featured_image)
                            @php
                                $kingImgSrc = (str_starts_with($heroKingPost->featured_image, 'http://') || str_starts_with($heroKingPost->featured_image, 'https://') || str_starts_with($heroKingPost->featured_image, '/'))
                                    ? $heroKingPost->featured_image
                                    : Storage::url($heroKingPost->featured_image);
                            @endphp
                            <img src="{{ $kingImgSrc }}"
                                 alt="{{ $heroKingPost->title }}"
                                 class="w-full h-full object-cover opacity-55 group-hover:scale-108 transition-transform duration-500 ease-out">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 group-hover:scale-105 transition-transform duration-500 ease-out"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/75 to-slate-950/20"></div>
                    </div>

                    {{-- Top Bar Badges inside King Card --}}
                    <div class="relative z-10 p-6 sm:p-8 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 text-slate-950 font-mono text-xs font-black uppercase tracking-wider badge-pulse-amber">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span>Featured review</span>
                            </span>

                            @if($heroKingPost->category)
                                <a href="{{ route('categories.show', $heroKingPost->category->slug) }}"
                                   class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/15 text-xs font-bold text-white transition">
                                    {{ $heroKingPost->category->name }}
                                </a>
                            @endif
                        </div>

                        {{-- Score Box --}}
                        @if(! $heroKingIsGeneric)
                        <div class="px-3.5 py-2 rounded-2xl bg-slate-950/90 backdrop-blur-md border border-amber-400/40 flex items-center gap-2.5 shadow-lg">
                            <div class="text-right">
                                <span class="block text-[9px] font-mono uppercase tracking-widest text-amber-400 font-bold">Editorial score</span>
                                <span class="text-[11px] font-bold text-emerald-400">{{ $heroKingMeta['score_label'] ?? '' }}</span>
                            </div>
                            <span class="font-mono text-2xl font-black text-white">{{ number_format((float) $heroKingMeta['score'], 1) }}<span class="text-xs text-slate-400">/10</span></span>
                        </div>
                        @endif
                    </div>

                    {{-- Bottom Content & High-CTR CTAs --}}
                    <div class="relative z-10 p-6 sm:p-8 pt-0">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-300 mb-3 font-mono">
                            <span class="inline-flex items-center gap-1 text-emerald-400 font-bold">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ match ($heroKingMeta['review_method'] ?? 'specs') { 'hands_on' => 'Hands-on review', 'research' => 'Research-based review', default => 'Spec-based review' } }}
                            </span>
                            <span>•</span>
                            <span>By {{ $heroKingPost->bylineName() }}</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-[1.15] mb-3 group-hover:text-amber-300 transition-colors">
                            <a href="{{ route('posts.show', $heroKingPost->slug) }}">
                                {{ $heroKingPost->title }}
                            </a>
                        </h2>

                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed line-clamp-2 mb-6 max-w-2xl">
                            {{ $heroKingPost->excerpt ?? Str::limit(strip_tags($heroKingPost->content), 170) }}
                        </p>

                        {{-- Mini Specs Strip --}}
                        @if(! $heroKingIsGeneric)
                        <div class="grid grid-cols-3 gap-2.5 sm:gap-4 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 mb-6">
                            <div>
                                <span class="block text-[10px] font-mono uppercase text-slate-400">Key spec</span>
                                <span class="text-xs sm:text-sm font-bold text-white">{{ $heroKingMeta['build_standard'] }}</span>
                            </div>
                            <div class="border-x border-white/10 px-2.5 sm:px-4">
                                <span class="block text-[10px] font-mono uppercase text-slate-400">Price when reviewed</span>
                                <span class="text-xs sm:text-sm font-mono font-bold text-emerald-400">{{ $heroKingMeta['price'] }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-mono uppercase text-slate-400">Our pick for</span>
                                <span class="text-xs sm:text-sm font-bold text-amber-400">{{ $heroKingMeta['award'] }}</span>
                            </div>
                        </div>
                        @endif

                        {{-- Dual Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('posts.show', $heroKingPost->slug) }}"
                               class="px-5 sm:px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs sm:text-sm transition shadow-lg inline-flex items-center gap-2">
                                <span>Read the full review</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>

                            @if($heroKingDeal)
                            <a href="{{ route('deals.go', $heroKingDeal) }}"
                               target="_blank" rel="noopener noreferrer nofollow"
                               class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm transition shadow-md inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>{{ $heroKingIsGeneric ? ($heroKingDeal->button_text ?: 'Check current price') : $heroKingMeta['primary_cta'] }}</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endif

            {{-- RIGHT: 3 BENTO UNBOXING & QUICK REVIEW CARDS (5 COLUMNS) --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-4">
                @php
                    $bentoTypeLabels = ['review' => 'Review', 'news' => 'News', 'tutorial' => 'Buying guide'];
                    $bentoPills = [
                        'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'bg-amber-50 text-amber-800 border-amber-200',
                        'bg-sky-50 text-sky-700 border-sky-200',
                    ];
                @endphp

                @foreach($heroBentoPosts as $idx => $bentoPost)
                    @php
                        $bentoMeta = $bentoPost->labMetadata();
                        $bentoIsGeneric = (bool) ($bentoMeta['is_generic'] ?? false);
                    @endphp
                    <article class="bento-tilt-card group relative bg-slate-50/90 hover:bg-white rounded-2xl border border-slate-200/90 hover:border-slate-300 p-4 sm:p-5 shadow-2xs hover:shadow-xl transition-all duration-500 ease-out flex items-center gap-4 flex-1">
                        {{-- Square Product Image --}}
                        <a href="{{ route('posts.show', $bentoPost->slug) }}"
                           class="w-28 h-28 sm:w-32 sm:h-32 rounded-2xl overflow-hidden bg-slate-900 shrink-0 relative block border border-slate-200/60">
                            @if($bentoPost->featured_image)
                                @php
                                    $bentoImgSrc = (str_starts_with($bentoPost->featured_image, 'http://') || str_starts_with($bentoPost->featured_image, 'https://') || str_starts_with($bentoPost->featured_image, '/'))
                                        ? $bentoPost->featured_image
                                        : Storage::url($bentoPost->featured_image);
                                @endphp
                                <img src="{{ $bentoImgSrc }}"
                                     alt="{{ $bentoPost->title }}"
                                     loading="lazy" decoding="async"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-900 to-slate-800 flex flex-col items-center justify-center p-2 text-center group-hover:scale-110 transition-transform duration-500 ease-out">
                                    <span class="text-[9px] font-mono font-bold tracking-widest uppercase text-amber-400">REVIEW</span>
                                    <span class="text-[10px] font-semibold text-white/90 mt-1 line-clamp-1">{{ $bentoPost->category->name ?? 'Review' }}</span>
                                </div>
                            @endif

                            {{-- Editorial score --}}
                            @if(! $bentoIsGeneric)
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-slate-950/90 text-amber-400 font-mono text-[11px] font-extrabold shadow-xs">
                                    ★ {{ number_format((float) $bentoMeta['score'], 1) }}
                                </span>
                            @endif
                        </a>

                        {{-- Card Details --}}
                        <div class="min-w-0 flex-1 flex flex-col justify-between h-full">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold border {{ $bentoPills[$loop->index % count($bentoPills)] }}">
                                        {{ $bentoTypeLabels[$bentoPost->type] ?? 'Review' }}
                                    </span>
                                    @if($bentoPost->category)
                                        <span class="text-[11px] font-semibold text-slate-400 truncate">• {{ $bentoPost->category->name }}</span>
                                    @endif
                                </div>

                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-amber-600 transition line-clamp-2 leading-snug">
                                    <a href="{{ route('posts.show', $bentoPost->slug) }}">
                                        {{ $bentoPost->title }}
                                    </a>
                                </h2>
                            </div>

                            <div class="pt-2.5 mt-2 border-t border-slate-200/70 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-mono text-slate-400 block">{{ $bentoIsGeneric ? 'Article' : 'Price when reviewed' }}</span>
                                    <span class="text-xs font-mono font-extrabold text-slate-900">{{ $bentoIsGeneric ? $bentoPost->published_at?->format('M d, Y') : $bentoMeta['price'] }}</span>
                                </div>
                                <a href="{{ route('posts.show', $bentoPost->slug) }}"
                                   class="inline-flex items-center gap-1 text-xs font-bold text-slate-900 group-hover:text-emerald-600 transition whitespace-nowrap">
                                    <span>Read more</span>
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ====================================================================== --}}
{{-- 2. INTERACTIVE TOP 3 PRODUCT COMPARISON MATRIX (RTINGS / WIRECUTTER)   --}}
{{-- ====================================================================== --}}
<section id="comparison-lab"
         x-data="{ activeSegment: 'anc_headphones' }"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">

    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100/80 border border-amber-300/70 text-amber-900 text-xs font-mono font-bold uppercase tracking-wider mb-2.5">
                <span>Spec comparison</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Three popular models, side by side
            </h2>
            <p class="text-sm sm:text-base text-slate-500 mt-1">
                These are manufacturer specifications. We did not measure them ourselves.
            </p>
        </div>

        {{-- Segment Switcher Tabs --}}
        <div class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-2xl bg-slate-200/70 border border-slate-200 self-start">
            <button type="button"
                    @click="activeSegment = 'anc_headphones'"
                    :class="activeSegment === 'anc_headphones' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                ANC Headphones
            </button>
            <button type="button"
                    @click="activeSegment = 'mech_keyboards'"
                    :class="activeSegment === 'mech_keyboards' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                Mechanical Keyboards
            </button>
            <button type="button"
                    @click="activeSegment = 'robot_vacuums'"
                    :class="activeSegment === 'robot_vacuums' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                Robot Vacuums
            </button>
        </div>
    </div>

    {{-- Comparison Table Card --}}
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_8px_30px_rgba(15,23,42,0.05)] overflow-hidden">
        <div class="overflow-x-auto">
            {{-- TAB 1: ANC HEADPHONES --}}
            <table x-show="activeSegment === 'anc_headphones'" class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-slate-900 text-white text-xs font-mono uppercase tracking-wider">
                        <th class="py-4 px-6 w-1/4">Spec</th>
                        <th class="py-4 px-6 w-1/4 bg-amber-500/15 border-x border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-extrabold text-[10px] mb-1">Light, 8 microphones</span>
                            <div class="text-sm font-sans font-extrabold text-white">Sony WH-1000XM5</div>
                        </th>
                        <th class="py-4 px-6 w-1/4 border-r border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-600 text-white font-extrabold text-[10px] mb-1">CustomTune noise cancelling</span>
                            <div class="text-sm font-sans font-extrabold text-white">Bose QuietComfort Ultra</div>
                        </th>
                        <th class="py-4 px-6 w-1/4">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-700 text-slate-200 font-extrabold text-[10px] mb-1">Longest rated battery</span>
                            <div class="text-sm font-sans font-extrabold text-white">Sennheiser Momentum 4</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 text-sm">
                    <tr>
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Noise cancelling</td>
                        <td class="py-3.5 px-6 bg-amber-50/20 border-x border-slate-200/80 font-semibold text-emerald-700">8 microphones, automatic</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 font-semibold text-emerald-700">CustomTune calibration</td>
                        <td class="py-3.5 px-6 text-slate-600">Adaptive ANC</td>
                    </tr>
                    <tr class="bg-slate-50/70">
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Rated battery life (ANC on)</td>
                        <td class="py-3.5 px-6 bg-amber-50/40 border-x border-slate-200/80 font-mono font-semibold text-slate-800">30 hours</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 font-mono text-slate-600">24 hours</td>
                        <td class="py-3.5 px-6 font-mono font-bold text-emerald-700">60 hours</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Weight</td>
                        <td class="py-3.5 px-6 bg-amber-50/20 border-x border-slate-200/80 text-slate-800">250 g</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 text-slate-800">254 g</td>
                        <td class="py-3.5 px-6 text-slate-600">293 g</td>
                    </tr>
                </tbody>
            </table>

            {{-- TAB 2: MECHANICAL KEYBOARDS --}}
            <table x-show="activeSegment === 'mech_keyboards'" x-cloak class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-slate-900 text-white text-xs font-mono uppercase tracking-wider">
                        <th class="py-4 px-6 w-1/4">Spec</th>
                        <th class="py-4 px-6 w-1/4 bg-amber-500/15 border-x border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-extrabold text-[10px] mb-1">QMK/VIA support</span>
                            <div class="text-sm font-sans font-extrabold text-white">Keychron Q1 Max </div>
                        </th>
                        <th class="py-4 px-6 w-1/4 border-r border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-600 text-white font-extrabold text-[10px] mb-1">Largest battery</span>
                            <div class="text-sm font-sans font-extrabold text-white">Rainy75 Pro Aluminum</div>
                        </th>
                        <th class="py-4 px-6 w-1/4">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-700 text-slate-200 font-extrabold text-[10px] mb-1">Low profile</span>
                            <div class="text-sm font-sans font-extrabold text-white">NuPhy Air75 V2 Wireless</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 text-sm">
                    <tr>
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Case</td>
                        <td class="py-3.5 px-6 bg-amber-50/20 border-x border-slate-200/80 font-semibold text-slate-900">CNC 6063 aluminum, double gasket</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 font-semibold text-slate-900">Anodized aluminum</td>
                        <td class="py-3.5 px-6 text-slate-600">Slim case, aluminum top frame</td>
                    </tr>
                    <tr class="bg-slate-50/70">
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Wireless and firmware</td>
                        <td class="py-3.5 px-6 bg-amber-50/40 border-x border-slate-200/80 font-mono text-emerald-700 font-bold">2.4 GHz (1000 Hz), Bluetooth 5.1, QMK/VIA</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 font-mono text-slate-700">2.4 GHz, Bluetooth, USB-C; 7,000 mAh</td>
                        <td class="py-3.5 px-6 font-mono text-slate-700">2.4 GHz (1000 Hz), Bluetooth, QMK/VIA</td>
                    </tr>
                </tbody>
            </table>

            {{-- TAB 3: ROBOT VACUUMS --}}
            <table x-show="activeSegment === 'robot_vacuums'" x-cloak class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-slate-900 text-white text-xs font-mono uppercase tracking-wider">
                        <th class="py-4 px-6 w-1/4">Spec</th>
                        <th class="py-4 px-6 w-1/4 bg-amber-500/15 border-x border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-extrabold text-[10px] mb-1">Corner brush</span>
                            <div class="text-sm font-sans font-extrabold text-white">Roborock S8 MaxV Ultra</div>
                        </th>
                        <th class="py-4 px-6 w-1/4 border-r border-slate-800">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-600 text-white font-extrabold text-[10px] mb-1">Extending mop</span>
                            <div class="text-sm font-sans font-extrabold text-white">Dreame X40 Ultra</div>
                        </th>
                        <th class="py-4 px-6 w-1/4">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-700 text-slate-200 font-extrabold text-[10px] mb-1">Lower price</span>
                            <div class="text-sm font-sans font-extrabold text-white">Roborock Qrevo Pro</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 text-sm">
                    <tr>
                        <td class="py-3.5 px-6 font-semibold text-slate-700">Rated suction and mop wash</td>
                        <td class="py-3.5 px-6 bg-amber-50/20 border-x border-slate-200/80 font-semibold text-emerald-700">10,000 Pa, 140°F wash</td>
                        <td class="py-3.5 px-6 border-r border-slate-200/80 font-semibold text-emerald-700">12,000 Pa, 158°F wash</td>
                        <td class="py-3.5 px-6 text-slate-600">7,000 Pa, warm wash and auto dry</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- ====================================================================== --}}
{{-- 3. VERIFIED FLASH DEALS & COUPONS HUB                                  --}}
{{-- ====================================================================== --}}
@if($featuredDeals->count() > 0)
<section class="bg-white border-y border-slate-200/80 py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-mono font-bold uppercase tracking-wider mb-2.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>Partner offers</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Current Deals & Promo Codes
                </h2>
                <p class="text-sm sm:text-base text-slate-500 mt-1">
                    These are affiliate offers. Prices and codes can change, so check the store before you pay.
                </p>
            </div>

            <a href="{{ route('deals.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs sm:text-sm font-bold transition shrink-0 self-start sm:self-auto shadow-xs">
                <span>Browse All Deals</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredDeals as $deal)
                @include('deals._card', ['deal' => $deal])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ====================================================================== --}}
{{-- 4. E-COMMERCE PRODUCT REVIEW FEED & CATEGORY FILTER BAR                --}}
{{-- ====================================================================== --}}
<section id="latest" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    {{-- Category Filter Pills --}}
    @if($categories->count() > 0)
        <div class="mb-10 p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400 mr-1">Filter by Category:</span>
                <a href="{{ route('posts.index') }}"
                   class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold transition shadow-2xs">
                    All Products
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-slate-950 border border-slate-200/80 hover:border-amber-400 text-xs font-bold transition">
                        {{ $category->name }}
                        <span class="ml-1 font-mono text-[11px] text-slate-400">({{ $category->posts_count }})</span>
                    </a>
                @endforeach
            </div>

            <a href="{{ route('posts.index', ['type' => 'review']) }}"
               class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">
                <span>Reviews only</span>
                <span>→</span>
            </a>
        </div>
    @endif

    {{-- Section Heading --}}
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-amber-600 block mb-1">New on VerdictTC</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Latest Product Reviews & Buying Guides
            </h2>
        </div>

        <a href="{{ route('posts.index') }}"
           class="text-xs sm:text-sm font-extrabold text-slate-700 hover:text-amber-600 inline-flex items-center gap-1.5 transition">
            <span>View all articles</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- 3-Column E-Commerce Product Review Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        @forelse($latestPosts as $post)
            <x-product-review-card :post="$post" />
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200/80 text-slate-500">
                <p class="text-base font-bold text-slate-700">No product reviews published yet.</p>
            </div>
        @endforelse
    </div>

    {{-- Archive CTA --}}
    <div class="mt-12 text-center">
        <a href="{{ route('posts.index') }}"
           class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-white hover:bg-slate-900 text-slate-900 hover:text-white border border-slate-300 hover:border-slate-900 text-sm font-extrabold transition shadow-xs">
            <span>Browse all articles</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>

    {{-- ====================================================================== --}}
    {{-- 5. E-COMMERCE DEAL HUNTER NEWSLETTER & HONESTY PLEDGE                  --}}
    {{-- ====================================================================== --}}
    <div class="mt-20 bg-slate-900 rounded-3xl p-8 sm:p-12 lg:p-14 border border-slate-800 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-emerald-500/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 font-mono text-xs font-bold uppercase tracking-wider">
                    <span>Newsletter</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Get New Reviews and Deals by Email
                </h2>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl">
                    We send new reviews, buying guides, and current partner offers.
                </p>
            </div>

            <div class="lg:col-span-5">
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="bg-white/5 backdrop-blur-md p-4 sm:p-5 rounded-2xl border border-white/10 space-y-3">
                    @csrf
                    <div>
                        <label for="home-newsletter-email" class="block text-xs font-bold text-slate-200 mb-1.5">Email address</label>
                        <input type="email"
                               id="home-newsletter-email"
                               name="email"
                               required
                               placeholder="you@example.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950/90 border border-slate-700 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-amber-400 transition">
                    </div>
                    <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs sm:text-sm uppercase tracking-wider transition cursor-pointer shadow-md">
                        Subscribe Free →
                    </button>
                    <p class="text-[11px] text-slate-400 text-center">
                        Unsubscribe at any time. Read our <a href="{{ route('pages.show', 'privacy-policy') }}" class="text-slate-300 underline hover:text-white">Privacy Policy</a>.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
