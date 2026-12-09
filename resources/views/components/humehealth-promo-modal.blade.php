@props([
    'affiliateUrl' => 'https://www.humehealth.com/CHI58079',
])

{{-- FLOATING BOTTOM-RIGHT EDITORIAL DEAL CARD FOR HUMEHEALTH (NO SCREEN BLUR) --}}
<div x-data="{ open: true }"
     @keydown.window.escape="open = false"
     @open-hume-promo.window="open = true"
     x-cloak>

    {{-- Floating Re-open Pill when user dismissed the card --}}
    <button type="button"
            x-show="!open"
            x-transition
            @click="open = true"
            class="fixed bottom-20 right-4 sm:right-6 z-40 inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-950 hover:bg-slate-900 text-white border border-amber-400/50 shadow-xl text-xs font-extrabold transition cursor-pointer">
        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
        <span>HumeHealth Holiday Sale (50% OFF)</span>
    </button>

    {{-- Docked Bottom-Right Slide-In Card (Zero Backdrop Blur, Article Stays Visible) --}}
    <aside x-show="open"
           x-transition:enter="transition ease-out duration-300 transform"
           x-transition:enter-start="opacity-0 translate-y-6 sm:translate-x-8 sm:translate-y-0"
           x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
           x-transition:leave="transition ease-in duration-200 transform"
           x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
           x-transition:leave-end="opacity-0 translate-y-6 sm:translate-x-8 sm:translate-y-0"
           class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[80] w-[calc(100vw-2rem)] max-w-[440px] max-h-[88vh] flex flex-col bg-white rounded-3xl border-2 border-slate-900 shadow-[0_24px_65px_-12px_rgba(15,23,42,0.45)] overflow-hidden"
           role="region"
           aria-label="HumeHealth Holiday Deal Notification">

        {{-- 1. TOP VERDICTTC LAB ALERT BAR --}}
        <div class="bg-slate-950 text-white px-4 py-2.5 flex items-center justify-between gap-2 shrink-0 border-b border-slate-800">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
                <span class="font-mono text-[10px] font-extrabold uppercase tracking-widest text-amber-400 truncate">
                    VerdictTC Deal Spotlight
                </span>
            </div>

            <button type="button"
                    @click="open = false"
                    aria-label="Dismiss notification card"
                    class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white flex items-center justify-center transition cursor-pointer shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto flex-1">
            {{-- 2. OFFICIAL HUMEHEALTH BUNDLE HOLIDAY BANNER --}}
            <a href="{{ $affiliateUrl }}" target="_blank" rel="noopener noreferrer nofollow" class="block relative bg-slate-900 overflow-hidden group">
                <img src="https://humehealth.com/cdn/shop/files/BOGO_Hero_image_-_desktop_-_idea_2.webp?v=1796283357&width=1500"
                     alt="HumeHealth Holiday Bundle Official Banner"
                     class="w-full h-36 sm:h-40 object-cover object-center group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

                <div class="absolute top-2.5 left-3 flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded-md bg-amber-500 text-slate-950 font-mono text-[10px] font-black uppercase tracking-wider shadow-sm">
                        50% OFF + $20 BONUS
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-slate-950/80 text-emerald-300 border border-emerald-400/30 font-mono text-[10px] font-bold">
                        Free Shipping
                    </span>
                </div>

                <div class="absolute bottom-2.5 inset-x-3.5">
                    <h2 class="text-sm sm:text-base font-extrabold text-white leading-snug group-hover:text-amber-300 transition-colors">
                        HumeHealth™ Holiday Sale: Pod + Band 2.0 Ecosystem
                    </h2>
                    <p class="text-[11px] text-slate-300 mt-0.5 line-clamp-1">
                        4.7★ (1.2M+ users) • 45-Day Returns • HSA/FSA Eligible
                    </p>
                </div>
            </a>

            {{-- 3. COMPACT LAB SPEC CHIPS --}}
            <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200/80 grid grid-cols-2 gap-1.5 text-[11px]">
                <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>99% DEXA Precision</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>14-Day Screenless Band</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>$0 Monthly Fee</span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                    <span class="text-emerald-600 font-bold">✓</span>
                    <span>Extra $20 Partner Off</span>
                </div>
            </div>

            {{-- 4. HORIZONTAL HOT PROMOTIONAL PRODUCT ROWS --}}
            <div class="p-4 space-y-2.5 bg-white">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-mono font-extrabold uppercase tracking-wider text-slate-500">Top Holiday Picks</span>
                    <span class="font-bold text-emerald-700">Ref Link Active</span>
                </div>

                {{-- Row 1: Hume Holiday Bundle --}}
                <a href="{{ $affiliateUrl }}" target="_blank" rel="noopener noreferrer nofollow"
                   class="group flex items-center gap-3 p-2.5 rounded-2xl border-2 border-amber-400 bg-amber-50/40 hover:bg-amber-50 transition">
                    <img src="https://humehealth.com/cdn/shop/files/hume-devices.webp?v=1789451993&width=800"
                         alt="Hume Holiday Bundle"
                         class="w-14 h-14 rounded-xl object-cover bg-slate-100 shrink-0 border border-amber-200">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 rounded bg-amber-500 text-slate-950 font-mono text-[9px] font-black uppercase">50% OFF</span>
                            <span class="text-[10px] font-bold text-amber-800 truncate">Best Value</span>
                        </div>
                        <h3 class="text-xs font-extrabold text-slate-900 group-hover:text-amber-700 truncate mt-0.5">Hume Holiday Bundle</h3>
                        <p class="text-[10px] text-slate-500 truncate">Body Pod + Band 2.0 + Free App</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="block font-mono text-sm font-black text-emerald-700">$399</span>
                        <span class="block font-mono text-[10px] text-slate-400 line-through">$798</span>
                    </div>
                </a>

                {{-- Row 2: Hume Band 2.0 --}}
                <a href="{{ $affiliateUrl }}" target="_blank" rel="noopener noreferrer nofollow"
                   class="group flex items-center gap-3 p-2.5 rounded-2xl border border-slate-200 hover:border-slate-900 bg-white transition">
                    <img src="https://humehealth.com/cdn/shop/files/Band_2.0_-_first_gallery_image_upd.webp?v=1796451007&width=1024"
                         alt="Hume Band 2.0"
                         class="w-14 h-14 rounded-xl object-cover bg-slate-100 shrink-0 border border-slate-200">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 rounded bg-slate-900 text-amber-400 font-mono text-[9px] font-black uppercase">30% OFF</span>
                            <span class="text-[10px] font-bold text-slate-500 truncate">Wearable</span>
                        </div>
                        <h3 class="text-xs font-extrabold text-slate-900 group-hover:text-emerald-700 truncate mt-0.5">Hume Band 2.0</h3>
                        <p class="text-[10px] text-slate-500 truncate">HRV, SpO2, BP Trends &amp; IP68</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="block font-mono text-sm font-black text-emerald-700">$249</span>
                        <span class="block font-mono text-[10px] text-slate-400 line-through">$356</span>
                    </div>
                </a>

                {{-- Row 3: Hume Pod 2.0 / 1.0 --}}
                <a href="{{ $affiliateUrl }}" target="_blank" rel="noopener noreferrer nofollow"
                   class="group flex items-center gap-3 p-2.5 rounded-2xl border border-slate-200 hover:border-slate-900 bg-white transition">
                    <img src="https://humehealth.com/cdn/shop/files/Pod_2.0_-_first_gallery_image.webp?v=1796451202&width=1024"
                         alt="Hume Pod 2.0"
                         class="w-14 h-14 rounded-xl object-cover bg-slate-100 shrink-0 border border-slate-200">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-600 text-white font-mono text-[9px] font-black uppercase">35% OFF + $20</span>
                            <span class="text-[10px] font-bold text-emerald-700 truncate">Smart Scale</span>
                        </div>
                        <h3 class="text-xs font-extrabold text-slate-900 group-hover:text-emerald-700 truncate mt-0.5">Hume Pod 2.0 / Pod 1.0</h3>
                        <p class="text-[10px] text-slate-500 truncate">99% DEXA • Pod 1.0 $209 w/ Ref</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="block font-mono text-sm font-black text-emerald-700">$249</span>
                        <span class="block font-mono text-[10px] text-slate-400 line-through">$384</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- 5. FOOTER CTA --}}
        <div class="p-3.5 bg-slate-50 border-t border-slate-200 flex items-center gap-2 shrink-0">
            <a href="{{ $affiliateUrl }}"
               target="_blank"
               rel="noopener noreferrer nofollow"
               class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold text-center shadow-sm transition inline-flex items-center justify-center gap-1.5">
                <span>Claim 50% + $20 Referral Off</span>
                <span aria-hidden="true">→</span>
            </a>

            <button type="button"
                    @click="open = false"
                    class="px-3 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold transition cursor-pointer">
                Hide
            </button>
        </div>
    </aside>
</div>
