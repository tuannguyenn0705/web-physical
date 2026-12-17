@props([
    'post',
    'deal' => null,
    'score' => 9.5,
])

@php
    $labMeta = $post->labMetadata();
    $affiliateHref = $deal ? route('deals.go', $deal) : route('deals.index');
    $bestPrice = $labMeta['price'];
    $oldPrice = $labMeta['old_price'];
    $isBrandDirect = (bool) ($labMeta['is_brand_direct'] ?? false);
@endphp

<section class="bg-white rounded-3xl border-2 border-slate-900 shadow-[0_16px_40px_-12px_rgba(15,23,42,0.1)] overflow-hidden my-8">
    {{-- Top Dark Header Banner: Lab Verdict & Score --}}
    <div class="bg-slate-900 text-white px-5 sm:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-14 h-14 rounded-2xl bg-amber-500 text-slate-950 flex flex-col items-center justify-center shrink-0 shadow-md badge-pulse-amber">
                <span class="font-mono text-xl font-black leading-none">{{ number_format((float) $score, 1) }}</span>
                <span class="font-mono text-[9px] font-bold uppercase tracking-wider mt-0.5">/ 10</span>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-amber-500/20 border border-amber-400/40 text-amber-300 font-mono text-[10px] font-bold uppercase tracking-wider">
                        {{ $labMeta['award'] ?? ($labMeta['score_label'] ?? 'Our Verdict') }}
                    </span>
                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 font-mono text-[10px] font-bold uppercase tracking-wider">
                        {{ match ($labMeta['review_method'] ?? 'specs') { 'hands_on' => 'Hands-On Tested', 'research' => 'Research-Based', default => 'Specs Verified' } }}
                    </span>
                </div>
                <h2 class="text-base sm:text-lg font-extrabold text-white mt-1">
                    The Quick Verdict & Buying Summary
                </h2>
            </div>
        </div>

        <div class="flex items-center gap-3 sm:text-right shrink-0">
            <div>
                <span class="block text-[10px] font-mono uppercase tracking-wider text-slate-400">Lowest Price Today</span>
                <div class="flex items-baseline gap-2">
                    <span class="font-mono text-lg sm:text-xl font-extrabold text-emerald-400">{{ $bestPrice }}</span>
                    @if(! empty($oldPrice) && $oldPrice !== $bestPrice)
                        <span class="font-mono text-xs text-slate-500 line-through">{{ $oldPrice }}</span>
                    @endif
                </div>
            </div>
            <a href="{{ $affiliateHref }}"
               @if($deal) target="_blank" rel="noopener noreferrer nofollow" @endif
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold uppercase tracking-wider transition shadow-sm whitespace-nowrap">
                Check Price →
            </a>
        </div>
    </div>

    {{-- Executive Summary Paragraph --}}
    <div class="px-5 sm:px-8 pt-6 pb-5 bg-slate-50/70 border-b border-slate-200/80">
        <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-medium">
            <strong class="text-slate-950 font-extrabold">Our Bottom Line:</strong>
            {{ $labMeta['bottom_line'] ?? ($post->excerpt ?? Str::limit(strip_tags($post->content), 200)) }}
        </p>

        {{-- Sub-score Meter Bars --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-slate-200/70">
            @foreach($labMeta['sub_scores'] as $metric)
                <div class="bg-white rounded-xl p-3 border border-slate-200/80">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-semibold text-slate-600 truncate">{{ $metric['label'] }}</span>
                        <span class="font-mono font-bold text-slate-900">{{ $metric['val'] }}</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-emerald-500 rounded-full" style="width: {{ $metric['pct'] }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pros & Cons 2-Column Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-200/80">
        {{-- PROS --}}
        <div class="p-5 sm:p-7 bg-white">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-emerald-900">What We Like (Pros)</h3>
            </div>

            <ul class="space-y-3 text-sm text-slate-700">
                @foreach($labMeta['pros'] as $proItem)
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $proItem }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- CONS --}}
        <div class="p-5 sm:p-7 bg-white">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </span>
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-rose-900">What Could Be Better (Cons)</h3>
            </div>

            <ul class="space-y-3 text-sm text-slate-700">
                @foreach($labMeta['cons'] as $conItem)
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $conItem }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Who Should Buy / Who Should Skip Strip --}}
    <div class="px-5 sm:px-8 py-4 bg-slate-50 border-t border-slate-200/80 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        <div class="flex items-start gap-2.5">
            <span class="px-2 py-0.5 rounded bg-slate-900 text-amber-400 font-mono font-bold uppercase shrink-0">Buy If</span>
            <p class="text-slate-600 leading-relaxed">{{ $labMeta['buy_if'] }}</p>
        </div>
        <div class="flex items-start gap-2.5">
            <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-mono font-bold uppercase shrink-0">Skip If</span>
            <p class="text-slate-600 leading-relaxed">{{ $labMeta['skip_if'] }}</p>
        </div>
    </div>

    {{-- Multi-Retailer Affiliate Price Comparison Bar --}}
    <div class="px-5 sm:px-8 py-4 bg-white border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
            <span>{{ $isBrandDirect ? 'Official Brand Direct Link (' . $labMeta['discount_badge'] . '):' : 'Verified Authorized Retailers with Lowest Price:' }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ $affiliateHref }}"
               @if($deal) target="_blank" rel="noopener noreferrer nofollow" @endif
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold transition shadow-xs">
                <span>{{ $isBrandDirect ? $labMeta['primary_cta'] : 'Buy on Amazon' }}</span>
                <span class="font-mono text-[11px] bg-slate-950/15 px-1.5 py-0.5 rounded">{{ $bestPrice }}</span>
            </a>

            <a href="{{ $affiliateHref }}"
               @if($deal) target="_blank" rel="noopener noreferrer nofollow" @endif
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs">
                <span>{{ $isBrandDirect ? $labMeta['secondary_cta'] : 'Check Best Buy / B&H' }}</span>
                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>
</section>
