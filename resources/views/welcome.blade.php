@extends('layouts.public')
@section('content')
<style>
    .hero-grid {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 80% 70% at 50% 45%, #000 40%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 45%, #000 40%, transparent 100%);
    }

    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-14px) scale(1.03); }
    }

    @keyframes floatReverse {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(14px) scale(0.97); }
    }

    @keyframes scrollWheel {
        0% { transform: translateY(0); opacity: 1; }
        70% { transform: translateY(10px); opacity: 0.2; }
        100% { transform: translateY(0); opacity: 0; }
    }

    @keyframes shimmerText {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes heroEntrance {
        0% { opacity: 0; transform: translateY(22px) scale(0.98); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes pillarFloat {
        0%, 100% { transform: translateY(0px); opacity: 0.45; }
        50% { transform: translateY(-12px); opacity: 0.75; }
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.25; transform: scale(0.85); }
        50% { opacity: 1; transform: scale(1.25); }
    }

    @keyframes codeFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes codeCursorBlink {
        0%, 49% { opacity: 1; }
        50%, 100% { opacity: 0; }
    }

    @keyframes alumniSlideEnter {
        from { opacity: 0; transform: translateY(14px) scale(0.99); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .animate-hero-1 { animation: heroEntrance 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both; }
    .animate-hero-2 { animation: heroEntrance 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both; }
    .animate-hero-3 { animation: heroEntrance 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both; }
    .animate-hero-4 { animation: heroEntrance 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.45s both; }
    .animate-pillar { animation: pillarFloat 7s ease-in-out infinite; }
    .animate-twinkle { animation: twinkle 3.6s ease-in-out infinite; }
    .hero-code-window { animation: codeFloat 8s ease-in-out infinite; }
    .hero-code-window-reverse { animation: codeFloat 9s ease-in-out 1s infinite reverse; }
    .hero-code-cursor { animation: codeCursorBlink 1s steps(1) infinite; }
    .alumni-slide-enter { animation: alumniSlideEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }
    [data-alumni-slide][hidden] { display: none !important; }

    .animate-float-slow {
        animation: floatSlow 8s ease-in-out infinite;
    }

    .animate-float-reverse {
        animation: floatReverse 10s ease-in-out infinite;
    }

    .animate-scroll-wheel {
        animation: scrollWheel 1.8s ease-in-out infinite;
    }

    .animate-shimmer {
        background-size: 200% auto;
        animation: shimmerText 6s ease infinite;
    }

    .reveal {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-code-window,
        .hero-code-window-reverse,
        .hero-code-cursor,
        .alumni-slide-enter {
            animation: none;
        }

        [data-category-carousel] {
            scroll-behavior: auto;
        }
    }
</style>

<!-- Hero Section (Full Viewport with Software Engineering Canvas Animation) -->
<section class="relative isolate -mt-20 flex min-h-[calc(100svh+2rem)] items-center justify-center overflow-hidden bg-gradient-to-br from-[#171923] via-[#211b2b] to-[#151923] px-4 pt-24 pb-16 text-center sm:px-6 sm:pt-28 sm:pb-20 lg:px-8">
    <!-- Interactive Software Engineering Network & Code Particles Canvas -->
    <canvas id="se-hero-canvas" class="pointer-events-none absolute inset-0 h-full w-full opacity-80" aria-hidden="true"></canvas>

    <div class="hero-grid pointer-events-none absolute inset-0 opacity-45"></div>

    <!-- Ambient Animated Glow Orbs -->
    <div class="animate-float-slow pointer-events-none absolute -left-24 top-1/4 h-80 w-80 rounded-full bg-[#a91d1d]/30 blur-[110px]"></div>
    <div class="animate-float-reverse pointer-events-none absolute -right-20 bottom-10 h-96 w-96 rounded-full bg-[#e99555]/16 blur-[120px]"></div>
    <div class="pointer-events-none absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#7056a8]/20 blur-[100px]"></div>

    <div aria-hidden="true" class="hero-code-window pointer-events-none absolute left-[5%] top-[34%] z-0 hidden w-56 rounded-2xl border border-white/10 bg-[#151923]/65 p-4 text-left shadow-2xl backdrop-blur-md xl:block">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
            <div class="flex gap-1.5">
                <span class="h-2 w-2 rounded-full bg-[#f4a0a0]/80"></span>
                <span class="h-2 w-2 rounded-full bg-[#f2b27a]/80"></span>
                <span class="h-2 w-2 rounded-full bg-[#c4b5fd]/80"></span>
            </div>
            <span class="font-mono text-[9px] font-semibold text-white/80">innovation.ts</span>
        </div>
        <div class="mt-3 space-y-1 font-mono text-[10px] font-semibold leading-relaxed text-white/90">
            <div><span class="text-white/60">01</span> <span class="text-[#d7c8ff]">const</span> <span class="text-[#ffd09f]">karya</span> = {</div>
            <div><span class="text-white/60">02</span> &nbsp; ide: <span class="text-[#ffb8b8]">'kreatif'</span>,</div>
            <div><span class="text-white/60">03</span> &nbsp; inovasi: <span class="text-[#ffd09f]">true</span>,</div>
            <div><span class="text-white/60">04</span> &nbsp; kolaborasi: <span class="text-[#ffb8b8]">'TRPL'</span></div>
            <div><span class="text-white/60">05</span> };<span class="hero-code-cursor ml-1 inline-block h-3 w-px translate-y-0.5 bg-[#ffd09f]"></span></div>
        </div>
    </div>

    <div aria-hidden="true" class="hero-code-window-reverse pointer-events-none absolute bottom-[23%] right-[5%] z-0 hidden w-56 rounded-2xl border border-white/10 bg-[#151923]/65 p-4 text-left shadow-2xl backdrop-blur-md xl:block">
        <div class="flex items-center gap-2 border-b border-white/10 pb-3">
            <span class="h-2 w-2 rounded-full bg-emerald-400/80"></span>
            <span class="font-mono text-[9px] text-white/55">trpl-terminal</span>
        </div>
        <div class="mt-3 space-y-2 font-mono text-[10px] leading-relaxed">
            <div><span class="text-[#f2b27a]">$</span> <span class="text-white/75">npm run build</span></div>
            <div class="text-emerald-300/80">✓ compiling innovation...</div>
            <div class="font-semibold text-white/75">✓ {{ __('public.home.explore_work') }}</div>
            <div class="font-semibold text-[#ffb8b8]">_ <span class="text-white/85">let's create something</span></div>
        </div>
    </div>

    <!-- Subtle Floating Particles (Twinkling Stars) -->
    <span class="animate-twinkle pointer-events-none absolute left-[12%] top-[22%] h-1.5 w-1.5 rounded-full bg-[#f7baba]/80 shadow-[0_0_16px_4px_rgba(249,173,173,.35)]"></span>
    <span class="animate-twinkle pointer-events-none absolute right-[18%] top-[28%] h-1.5 w-1.5 rounded-full bg-[#f2b27a]/80 shadow-[0_0_16px_4px_rgba(242,178,122,.35)]" style="animation-delay: 1.1s"></span>
    <span class="animate-twinkle pointer-events-none absolute bottom-[28%] left-[24%] h-1 w-1 rounded-full bg-[#f7baba]/70 shadow-[0_0_14px_3px_rgba(249,173,173,.3)]" style="animation-delay: 2.2s"></span>
    <span class="animate-twinkle pointer-events-none absolute bottom-[22%] right-[26%] h-1 w-1 rounded-full bg-[#f2b27a]/75 shadow-[0_0_14px_3px_rgba(242,178,122,.3)]" style="animation-delay: 0.7s"></span>
    <span class="animate-twinkle pointer-events-none absolute left-[48%] top-[16%] h-1 w-1 rounded-full bg-white/60 shadow-[0_0_12px_2px_rgba(255,255,255,.25)]" style="animation-delay: 1.7s"></span>

    <!-- Subtle Translucent Glass Pillars behind CTA (matching reference) -->
    <div class="pointer-events-none absolute bottom-14 left-1/2 flex -translate-x-1/2 items-end gap-5 opacity-60">
        <div class="animate-pillar h-36 w-20 rounded-2xl border border-white/[0.06] bg-gradient-to-b from-white/[0.07] to-transparent backdrop-blur-[2px]" style="animation-delay: 0s"></div>
        <div class="animate-pillar h-52 w-24 rounded-2xl border border-white/[0.08] bg-gradient-to-b from-[#e99595]/[0.12] to-transparent backdrop-blur-[2px]" style="animation-delay: 1.2s"></div>
        <div class="animate-pillar h-32 w-20 rounded-2xl border border-white/[0.06] bg-gradient-to-b from-[#f2b27a]/[0.09] to-transparent backdrop-blur-[2px]" style="animation-delay: 2.1s"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-4xl">

        <h1 class="animate-hero-2 mt-6 font-heading text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:mt-7 sm:text-6xl lg:text-[4.5rem]">
            {{ __('public.home.welcome') }}
            <span class="animate-shimmer mt-1.5 block bg-gradient-to-r from-[#f4a0a0] via-[#f2b27a] to-[#c4b5fd] bg-clip-text text-transparent">
                TRPL Innovation
            </span>
        </h1>

        <p class="animate-hero-3 mx-auto mt-5 max-w-xl text-base font-medium leading-relaxed text-white/80 sm:text-xl">
            {{ __('public.home.description') }}
        </p>

        <div class="animate-hero-3 mt-6 flex flex-wrap items-center justify-center gap-2 text-[11px] font-semibold text-white/75 sm:gap-3 sm:text-xs">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 backdrop-blur-sm"><span class="h-1.5 w-1.5 rounded-full bg-[#f2b27a]"></span>{{ __('public.home.creative') }}</span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 backdrop-blur-sm"><span class="h-1.5 w-1.5 rounded-full bg-[#f4a0a0]"></span>{{ __('public.home.collaborative') }}</span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 backdrop-blur-sm"><span class="h-1.5 w-1.5 rounded-full bg-[#c4b5fd]"></span>{{ __('public.home.industry_ready') }}</span>
        </div>

        <div class="animate-hero-4 mt-7 flex flex-col items-center justify-center gap-3.5 sm:mt-8 sm:flex-row">
            <a href="{{ route('public.projects') }}" class="group inline-flex w-full items-center justify-center gap-2.5 rounded-full bg-gradient-to-r from-[#e99595] to-[#f2b27a] px-8 py-3.5 text-sm font-extrabold text-[#301817] shadow-[0_12px_35px_rgba(233,149,149,.28)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_45px_rgba(233,149,149,.45)] sm:w-auto">
                {{ __('public.home.explore_work') }}
            </a>
            <a href="{{ route('public.tentang') }}" class="inline-flex w-full items-center justify-center rounded-full border border-white/20 bg-white/[0.08] px-8 py-3.5 text-sm font-bold text-white backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-white/35 hover:bg-white/[0.15] sm:w-auto">
                {{ __('public.home.know_program') }}
            </a>
        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <a href="#statistik" class="absolute bottom-7 left-1/2 z-10 grid h-11 w-7 -translate-x-1/2 place-items-start rounded-full border border-white/35 p-1.5 transition hover:border-white/80" aria-label="{{ __('public.home.next_section') }}">
        <span class="animate-scroll-wheel mx-auto h-2 w-1 rounded-full bg-white/85"></span>
    </a>
</section>


<!-- Project Categories Carousel -->
<section id="kategori-karya" class="relative isolate overflow-hidden bg-white px-4 py-16 text-[#301817] sm:px-6 sm:py-20 lg:px-8 dark:bg-[#151112] dark:text-[#f1e8e6]">
    <div class="relative mx-auto max-w-7xl">
        <div class="reveal flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight sm:text-4xl">
                    {{ __('public.home.categories_title') }}
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#745b58] sm:text-base dark:text-[#d9bfbb]">
                    {{ __('public.home.categories_description') }}
                </p>
            </div>

            <div class="flex items-center justify-between gap-4 sm:justify-end">
                <a href="{{ route('public.projects') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#820505] transition hover:text-[#5d0606] sm:text-sm dark:text-[#f4a0a0] dark:hover:text-white">
                    {{ __('public.home.see_all_work') }}
                </a>
                <div class="flex gap-2">
                    <button type="button" data-category-previous class="grid h-10 w-10 place-items-center rounded-full border border-[#301817]/10 bg-[#f8f5f3] text-[#301817] transition hover:border-[#d66b6b]/40 hover:bg-[#f4dddd] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:hover:bg-white/10" aria-label="{{ __('public.home.category_previous') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>
                    <button type="button" data-category-next class="grid h-10 w-10 place-items-center rounded-full border border-[#301817]/10 bg-[#f8f5f3] text-[#301817] transition hover:border-[#d66b6b]/40 hover:bg-[#f4dddd] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:hover:bg-white/10" aria-label="{{ __('public.home.category_next') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        @php
            $cardThemes = [
                ['symbol' => 'IoT', 'tag' => 'HARDWARE + SOFTWARE', 'gradient' => 'from-[#075985] via-[#0369a1] to-[#164e63]', 'glow' => 'bg-cyan-300/30'],
                ['symbol' => '</>', 'tag' => 'FRONTEND + BACKEND', 'gradient' => 'from-[#9f1239] via-[#be185d] to-[#7e22ce]', 'glow' => 'bg-pink-300/30'],
                ['symbol' => 'APP', 'tag' => 'ANDROID + IOS', 'gradient' => 'from-[#6d28d9] via-[#7c3aed] to-[#4338ca]', 'glow' => 'bg-violet-300/30'],
                ['symbol' => 'PLAY', 'tag' => 'INTERACTIVE MEDIA', 'gradient' => 'from-[#c2410c] via-[#ea580c] to-[#a16207]', 'glow' => 'bg-amber-300/30'],
                ['symbol' => 'AI', 'tag' => 'INTELLIGENCE + INSIGHT', 'gradient' => 'from-[#047857] via-[#0f766e] to-[#155e75]', 'glow' => 'bg-emerald-300/30'],
                ['symbol' => 'UX', 'tag' => 'DESIGN + EXPERIENCE', 'gradient' => 'from-[#4338ca] via-[#6d28d9] to-[#9d174d]', 'glow' => 'bg-fuchsia-300/30'],
            ];

            if (isset($categories) && $categories->isNotEmpty()) {
                $projectCategories = $categories->values()->map(function ($cat, $idx) use ($cardThemes) {
                    $theme = $cardThemes[$idx % count($cardThemes)];
                    return [
                        'title' => $cat->name,
                        'tag' => $theme['tag'],
                        'description' => 'Lihat berbagai karya dan produk inovasi dalam kategori ' . $cat->name . ' dari D4 TRPL.',
                        'symbol' => $theme['symbol'],
                        'gradient' => $theme['gradient'],
                        'glow' => $theme['glow'],
                    ];
                })->all();
            } else {
                $projectCategories = [
                    [
                        'title' => __('public.home.category_1_title'),
                        'tag' => 'HARDWARE + SOFTWARE',
                        'description' => __('public.home.category_1_description'),
                        'symbol' => 'IoT',
                        'gradient' => 'from-[#075985] via-[#0369a1] to-[#164e63]',
                        'glow' => 'bg-cyan-300/30',
                    ],
                    [
                        'title' => __('public.home.category_2_title'),
                        'tag' => 'FRONTEND + BACKEND',
                        'description' => __('public.home.category_2_description'),
                        'symbol' => '</>',
                        'gradient' => 'from-[#9f1239] via-[#be185d] to-[#7e22ce]',
                        'glow' => 'bg-pink-300/30',
                    ],
                    [
                        'title' => __('public.home.category_3_title'),
                        'tag' => 'ANDROID + IOS',
                        'description' => __('public.home.category_3_description'),
                        'symbol' => 'APP',
                        'gradient' => 'from-[#6d28d9] via-[#7c3aed] to-[#4338ca]',
                        'glow' => 'bg-violet-300/30',
                    ],
                    [
                        'title' => __('public.home.category_4_title'),
                        'tag' => 'INTERACTIVE MEDIA',
                        'description' => __('public.home.category_4_description'),
                        'symbol' => 'PLAY',
                        'gradient' => 'from-[#c2410c] via-[#ea580c] to-[#a16207]',
                        'glow' => 'bg-amber-300/30',
                    ],
                    [
                        'title' => __('public.home.category_5_title'),
                        'tag' => 'INTELLIGENCE + INSIGHT',
                        'description' => __('public.home.category_5_description'),
                        'symbol' => 'AI',
                        'gradient' => 'from-[#047857] via-[#0f766e] to-[#155e75]',
                        'glow' => 'bg-emerald-300/30',
                    ],
                    [
                        'title' => __('public.home.category_6_title'),
                        'tag' => 'DESIGN + EXPERIENCE',
                        'description' => __('public.home.category_6_description'),
                        'symbol' => 'UX',
                        'gradient' => 'from-[#4338ca] via-[#6d28d9] to-[#9d174d]',
                        'glow' => 'bg-fuchsia-300/30',
                    ],
                ];
            }
        @endphp

        <div data-category-carousel class="category-scroll mt-9 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#f2b27a]"
             role="region" aria-label="{{ __('public.home.project_categories') }}" aria-roledescription="carousel" tabindex="0">
            @foreach($projectCategories as $index => $category)
                <article class="reveal group relative isolate flex min-h-[25rem] w-[84%] shrink-0 snap-start flex-col overflow-hidden rounded-[1.75rem] border border-white/15 bg-gradient-to-br {{ $category['gradient'] }} p-6 transition duration-500 hover:-translate-y-1 sm:w-[calc(50%-0.75rem)] sm:p-7 lg:w-[calc(33.333%-1rem)] xl:w-[calc(25%-1.125rem)]"
                         role="group" aria-roledescription="slide" aria-label="{{ $index + 1 }} / {{ count($projectCategories) }}">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full {{ $category['glow'] }} blur-3xl transition duration-500 group-hover:scale-125"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 -left-12 h-52 w-52 rounded-full bg-black/10 blur-2xl"></div>

                    <div class="relative z-10 flex items-center justify-between">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl border border-white/20 bg-white/15 font-mono text-sm font-bold text-white shadow-lg backdrop-blur-sm">
                            {{ $category['symbol'] }}
                        </span>
                        <span class="font-mono text-[10px] font-semibold tracking-widest text-white/55">0{{ $index + 1 }}</span>
                    </div>

                    <div class="relative z-10 mt-auto pt-12">
                        <span class="font-mono text-[9px] font-bold tracking-[0.16em] text-white/65">{{ $category['tag'] }}</span>
                        <h3 class="mt-3 font-heading text-2xl font-extrabold leading-tight text-white">{{ $category['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/75">{{ $category['description'] }}</p>
                    </div>

                    <span aria-hidden="true" class="pointer-events-none absolute -bottom-8 -right-4 font-mono text-8xl font-black text-white/[0.07] transition duration-500 group-hover:scale-110 group-hover:text-white/[0.12]">
                        {{ $category['symbol'] }}
                    </span>
                </article>
            @endforeach
        </div>
        <p class="mt-1 text-center text-[11px] font-medium text-[#745b58] sm:hidden dark:text-[#d9bfbb]">{{ __('public.home.category_swipe') }}</p>
    </div>
</section>

<!-- Latest News Section -->
<section id="berita" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="reveal flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#301817] sm:text-4xl dark:text-white">{{ __('public.news.title') }}</h2>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.home.news_description') }}</p>
        </div>
        <a href="{{ route('public.news.index') }}" class="group inline-flex shrink-0 items-center gap-2 text-sm font-bold text-[#820505] transition hover:gap-3 dark:text-[#f4a0a0]">
            {{ __('public.home.more_news') }}
        </a>
    </div>

    @if($newsItems->isNotEmpty())
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($newsItems as $index => $newsItem)
                <a href="{{ route('public.news.show', $newsItem->slug) }}" class="reveal group overflow-hidden rounded-[1.75rem] border border-[#301817]/10 bg-white shadow-sm transition duration-500 hover:-translate-y-1 hover:shadow-[0_20px_50px_rgba(130,5,5,.10)] dark:border-white/10 dark:bg-white/[0.04]" style="transition-delay: {{ $index * 80 }}ms">
                    @if($newsItem->cover_image)
                        <img src="{{ asset('storage/' . $newsItem->cover_image) }}" alt="" class="h-52 w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                    @else
                        <div class="grid h-52 place-items-center bg-gradient-to-br from-[#f4dddd] via-[#faeeee] to-[#e3c1b6] dark:from-[#4a1717] dark:via-[#301817] dark:to-[#5a2b24]">
                            <span class="font-heading text-3xl font-extrabold tracking-[0.2em] text-[#820505]/35 dark:text-white/25">TRPL</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center gap-2 text-[11px] font-bold">
                            <span class="rounded-full bg-[#f4dddd] px-3 py-1 text-[#820505] dark:bg-[#d66b6b]/10 dark:text-[#f4a0a0]">{{ $newsItem->localizedCategory() }}</span>
                            <time datetime="{{ ($newsItem->published_at ?? $newsItem->created_at)->toAtomString() }}" class="text-[#9e8581] dark:text-[#ad9c98]">{{ ($newsItem->published_at ?? $newsItem->created_at)->format('d M Y') }}</time>
                        </div>
                        <h3 class="mt-4 font-heading text-lg font-extrabold leading-snug text-[#301817] transition-colors group-hover:text-[#820505] dark:text-white dark:group-hover:text-[#f4a0a0]">{{ $newsItem->localizedTitle() }}</h3>
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-[#745b58] dark:text-[#d9bfbb]">{{ $newsItem->localizedExcerpt() }}</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-[#820505] dark:text-[#f4a0a0]">
                            {{ __('public.home.read_more') }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="mt-8 rounded-[1.75rem] border border-dashed border-[#301817]/15 bg-white/70 px-6 py-10 text-center dark:border-white/15 dark:bg-white/[0.03]">
            <p class="text-sm font-semibold text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.home.news_empty') }}</p>
        </div>
    @endif
</section>

<!-- Alumni Testimonials Section -->
<section id="alumni" class="relative isolate overflow-hidden bg-white px-4 py-16 text-[#301817] sm:px-6 sm:py-20 lg:px-8 dark:bg-[#191314] dark:text-[#f1e8e6]">
    <div class="relative mx-auto max-w-6xl">
        <div class="reveal mx-auto max-w-2xl text-center">
            <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight sm:text-4xl dark:text-white">{{ __('public.home.alumni_voice') }}</h2>
            <p class="mt-3 text-sm leading-relaxed text-[#745b58] sm:text-base dark:text-[#d9bfbb]">{{ __('public.home.alumni_description') }}</p>
        </div>

        @if($testimonials->isNotEmpty())
            <div data-alumni-carousel class="mx-auto mt-10 max-w-4xl">
                <div aria-live="off">
                    @foreach($testimonials as $index => $testimonial)
                        <article data-alumni-slide
                                 @if(!$loop->first) hidden @endif
                                 aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                                 aria-label="{{ $index + 1 }} dari {{ $testimonials->count() }}"
                                 class="alumni-slide-enter flex flex-col items-center text-center">
                            <div class="-rotate-2 rounded-xl border border-[#301817]/10 bg-white p-2 pb-4 shadow-[0_8px_24px_rgba(48,24,23,.14)] transition-transform duration-500 hover:rotate-0 dark:border-white/10 dark:bg-[#241b1c] dark:shadow-[0_8px_24px_rgba(0,0,0,.28)]">
                                @if($testimonial->photo_path)
                                    <img src="{{ asset('storage/' . $testimonial->photo_path) }}" alt="{{ $testimonial->name }}" class="h-44 w-40 rounded-md object-cover sm:h-48 sm:w-44">
                                @else
                                    <div class="grid h-44 w-40 place-items-center rounded-md bg-gradient-to-br from-[#f4dddd] to-[#e3c1b6] font-heading text-3xl font-extrabold text-[#820505] sm:h-48 sm:w-44 dark:from-[#4a1717] dark:to-[#5a2b24] dark:text-[#f4a0a0]">
                                        TRPL
                                    </div>
                                @endif
                                <p class="mt-3 max-w-44 truncate px-1 text-sm font-bold text-[#301817] dark:text-white">{{ $testimonial->name }}</p>
                            </div>

                            <div class="relative mt-8 max-w-3xl px-2 sm:px-8">
                                <svg class="mx-auto h-8 w-8 text-[#d66b6b]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 17h3l2-4V7H5v6h3l-1 4zm9 0h3l2-4V7h-7v6h3l-1 4z"/>
                                </svg>
                                <blockquote class="mt-2 text-lg font-medium italic leading-relaxed text-[#301817] sm:text-2xl dark:text-[#f1e8e6]">
                                    “{{ $testimonial->content }}”
                                </blockquote>
                                <p class="mt-5 text-sm font-bold text-[#820505] dark:text-[#f4a0a0]">{{ $testimonial->profession }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($testimonials->count() > 1)
                    <div class="mt-8 flex justify-center gap-2.5" role="group" aria-label="{{ __('public.home.alumni_select') }}">
                        @foreach($testimonials as $index => $testimonial)
                            <button type="button"
                                    data-alumni-dot="{{ $index }}"
                                    aria-label="{{ __('public.home.alumni_view', ['number' => $index + 1, 'total' => $testimonials->count()]) }}"
                                    aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                    class="h-2.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-8 bg-[#820505] dark:bg-[#f4a0a0]' : 'w-2.5 bg-[#301817]/20 hover:bg-[#301817]/45 dark:bg-white/20 dark:hover:bg-white/45' }}">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="reveal mx-auto mt-10 max-w-2xl rounded-3xl border border-[#301817]/10 bg-[#f8f5f3] px-6 py-10 text-center dark:border-white/10 dark:bg-white/[0.04]">
                <p class="text-sm font-medium text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.home.alumni_empty') }}</p>
            </div>
        @endif
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Scroll Reveal Observer
        const reveals = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            reveals.forEach(el => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

            reveals.forEach(el => observer.observe(el));
        }

        const statCounters = document.querySelectorAll('[data-stat-counter]');
        if (
            statCounters.length &&
            'IntersectionObserver' in window &&
            !window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            const numberFormatter = new Intl.NumberFormat('id-ID');
            const counterObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;

                    const counter = entry.target;
                    const target = Number(counter.dataset.statCounter);
                    const duration = 1200;
                    let startTime = null;

                    function animateCounter(timestamp) {
                        if (startTime === null) startTime = timestamp;
                        const progress = Math.min((timestamp - startTime) / duration, 1);
                        counter.textContent = numberFormatter.format(Math.floor(target * progress));

                        if (progress < 1) {
                            requestAnimationFrame(animateCounter);
                        } else {
                            observer.unobserve(counter);
                        }
                    }

                    requestAnimationFrame(animateCounter);
                });
            }, { threshold: 0.6 });

            statCounters.forEach(counter => {
                counter.textContent = numberFormatter.format(0);
                counterObserver.observe(counter);
            });
        }

        const categoryCarousel = document.querySelector('[data-category-carousel]');
        if (categoryCarousel) {
            const carouselSection = categoryCarousel.closest('#kategori-karya');
            const previousButton = carouselSection.querySelector('[data-category-previous]');
            const nextButton = carouselSection.querySelector('[data-category-next]');
            const slides = Array.from(categoryCarousel.children);
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let carouselIsVisible = !('IntersectionObserver' in window);
            let autoplayTimer = null;

            function moveCarousel(direction) {
                const gap = parseFloat(window.getComputedStyle(categoryCarousel).columnGap) || 0;
                const step = slides[0].getBoundingClientRect().width + gap;
                const maxScroll = categoryCarousel.scrollWidth - categoryCarousel.clientWidth;
                const atEnd = categoryCarousel.scrollLeft >= maxScroll - 2;
                const atStart = categoryCarousel.scrollLeft <= 2;
                let target = categoryCarousel.scrollLeft + step * direction;

                if (direction > 0 && atEnd) target = 0;
                if (direction < 0 && atStart) target = maxScroll;

                categoryCarousel.scrollTo({
                    left: Math.max(0, Math.min(target, maxScroll)),
                    behavior: reduceMotion ? 'auto' : 'smooth',
                });
            }

            function stopAutoplay() {
                if (autoplayTimer !== null) {
                    window.clearInterval(autoplayTimer);
                    autoplayTimer = null;
                }
            }

            function startAutoplay() {
                if (
                    document.hidden ||
                    !carouselIsVisible ||
                    document.activeElement === previousButton ||
                    document.activeElement === nextButton ||
                    autoplayTimer !== null
                ) return;

                autoplayTimer = window.setInterval(() => moveCarousel(1), 4000);
            }

            previousButton.addEventListener('click', () => moveCarousel(-1));
            nextButton.addEventListener('click', () => moveCarousel(1));
            carouselSection.addEventListener('focusin', event => {
                if (event.target === previousButton || event.target === nextButton) stopAutoplay();
            });
            carouselSection.addEventListener('focusout', event => {
                if (event.target === previousButton || event.target === nextButton) startAutoplay();
            });
            categoryCarousel.addEventListener('touchstart', stopAutoplay, { passive: true });
            categoryCarousel.addEventListener('touchend', startAutoplay, { passive: true });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopAutoplay();
                } else {
                    startAutoplay();
                }
            });

            if ('IntersectionObserver' in window) {
                const carouselVisibilityObserver = new IntersectionObserver(entries => {
                    carouselIsVisible = entries[0].isIntersecting;
                    if (carouselIsVisible) {
                        startAutoplay();
                    } else {
                        stopAutoplay();
                    }
                }, { threshold: 0.15 });

                carouselVisibilityObserver.observe(carouselSection);
            } else {
                startAutoplay();
            }
        }

        const alumniCarousel = document.querySelector('[data-alumni-carousel]');
        if (alumniCarousel) {
            const slides = Array.from(alumniCarousel.querySelectorAll('[data-alumni-slide]'));
            const dots = Array.from(alumniCarousel.querySelectorAll('[data-alumni-dot]'));
            let activeIndex = 0;
            let alumniTimer = null;

            function showAlumniSlide(index) {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeIndex;
                    slide.hidden = !isActive;
                    slide.setAttribute('aria-hidden', String(!isActive));

                    if (isActive) {
                        slide.classList.remove('alumni-slide-enter');
                        void slide.offsetWidth;
                        slide.classList.add('alumni-slide-enter');
                    }
                });

                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === activeIndex;
                    dot.setAttribute('aria-current', String(isActive));
                    dot.classList.toggle('w-8', isActive);
                    dot.classList.toggle('w-2.5', !isActive);
                    dot.classList.toggle('bg-[#820505]', isActive);
                    dot.classList.toggle('bg-[#301817]/20', !isActive);
                    dot.classList.toggle('hover:bg-[#301817]/45', !isActive);
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => showAlumniSlide(index));
            });

            if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                const startAlumniAutoplay = () => {
                    if (document.hidden || alumniTimer !== null) return;
                    alumniTimer = window.setInterval(() => showAlumniSlide(activeIndex + 1), 6000);
                };
                const stopAlumniAutoplay = () => {
                    if (alumniTimer === null) return;
                    window.clearInterval(alumniTimer);
                    alumniTimer = null;
                };

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        stopAlumniAutoplay();
                    } else {
                        startAlumniAutoplay();
                    }
                });

                startAlumniAutoplay();
            }
        }

        // Software Engineering Hero Canvas Animation
        const canvas = document.getElementById('se-hero-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let width, height, particles = [], symbols = ['</>', '{ }', '=>', 'fn()', '01', 'API', 'git', '[]'];
        let mouse = { x: null, y: null };

        function resize() {
            width = canvas.width = canvas.offsetWidth;
            height = canvas.height = canvas.offsetHeight;
            initParticles();
        }

        function initParticles() {
            const count = Math.min(Math.floor((width * height) / 18000), 65);
            particles = [];
            for (let i = 0; i < count; i++) {
                const isSymbol = i % 4 === 0;
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    radius: isSymbol ? 0 : Math.random() * 2 + 1.2,
                    symbol: isSymbol ? symbols[Math.floor(Math.random() * symbols.length)] : null,
                    alpha: Math.random() * 0.45 + 0.2,
                    color: i % 2 === 0 ? '233, 149, 149' : '242, 178, 122'
                });
            }
        }

        function draw() {
            ctx.clearRect(0, 0, width, height);

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;

                // Connect nearby nodes
                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dx = p.x - p2.x;
                    const dy = p.y - p2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 135) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(233, 149, 149, ${(1 - dist / 135) * 0.16})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                }

                // Connect to mouse if nearby
                if (mouse.x !== null && mouse.y !== null) {
                    const dx = p.x - mouse.x;
                    const dy = p.y - mouse.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 160) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(242, 178, 122, ${(1 - dist / 160) * 0.28})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                }

                if (p.symbol) {
                    ctx.font = '600 11px monospace';
                    ctx.fillStyle = `rgba(${p.color}, ${p.alpha * 0.85})`;
                    ctx.fillText(p.symbol, p.x, p.y);
                } else {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(${p.color}, ${p.alpha})`;
                    ctx.fill();
                }
            }

            requestAnimationFrame(draw);
        }

        window.addEventListener('resize', resize);
        canvas.parentElement.addEventListener('mousemove', (e) => {
            const rect = canvas.getBoundingClientRect();
            mouse.x = e.clientX - rect.left;
            mouse.y = e.clientY - rect.top;
        });
        canvas.parentElement.addEventListener('mouseleave', () => {
            mouse.x = null;
            mouse.y = null;
        });

        resize();
        draw();
    });
</script>
@endsection
