@extends('layouts.public')
@section('title', __('public.nav.tefa') . ' & ' . __('public.tefa.catalog') . ' - D4 TRPL')
@section('content')
@php
    $sliderItems = ($sliderImages ?? collect())->map(fn ($slide) => [
        'image' => asset('storage/' . $slide->image_path),
        'badge' => 'SLIDER BERANDA',
        'title' => $slide->title ?: 'Teaching Factory D4 TRPL',
        'description' => $slide->description ?: 'Inovasi karya teknologi dan produk unggulan mahasiswa D4 TRPL.',
        'url' => '#katalog-tefa',
        'live_url' => null,
        'focus' => ($slide->focus_x ?? 50) . '% ' . ($slide->focus_y ?? 50) . '%',
    ]);

    $productSlides = $products->filter(fn ($product) => $product->show_in_slider && $product->images->isNotEmpty())->take(5)->map(fn ($product) => [
        'image' => asset('storage/' . $product->images->first()->image_path),
        'badge' => __('public.tefa.featured_badge') . ' · ' . $product->category->name,
        'title' => $product->title,
        'description' => strip_tags($product->description),
        'url' => route('public.tefa.show', $product),
        'live_url' => ($product->category->slug === 'website' && $product->live_preview_url) ? $product->live_preview_url : null,
        'focus' => '50% 50%',
    ]);

    $tefaSlides = $sliderItems->concat($productSlides)->values();
    $highlightCategories = $categories->take(3)->values();
    $highlightStyles = [
        [
            'card' => 'bg-gradient-to-br from-[#fff5f6] to-[#ffecee] border-[#f6d5d9] dark:from-[#2d1619] dark:to-[#221215] dark:border-white/10',
            'btn' => 'border-[#d98a93] text-[#820505] hover:bg-[#820505] hover:text-white dark:border-[#d66b6b]/50 dark:text-[#f2b6b6] dark:hover:bg-[#d66b6b] dark:hover:text-[#1f0d0d]',
        ],
        [
            'card' => 'bg-gradient-to-br from-[#f2f8ff] to-[#e7f2ff] border-[#cfe3fb] dark:from-[#132030] dark:to-[#0f1824] dark:border-white/10',
            'btn' => 'border-[#6da8e8] text-[#14559c] hover:bg-[#14559c] hover:text-white dark:border-sky-400/50 dark:text-sky-300 dark:hover:bg-sky-400 dark:hover:text-slate-950',
        ],
        [
            'card' => 'bg-gradient-to-br from-[#f2fbf6] to-[#e6f7ee] border-[#c8ecd9] dark:from-[#12261d] dark:to-[#0e1d16] dark:border-white/10',
            'btn' => 'border-[#62be8e] text-[#136c3e] hover:bg-[#136c3e] hover:text-white dark:border-emerald-400/50 dark:text-emerald-300 dark:hover:bg-emerald-400 dark:hover:text-slate-950',
        ],
    ];
@endphp

<section
    class="px-4 py-10 sm:px-6 sm:py-14 lg:px-8"
    x-data="{
        activeCategory: 'all',
        searchQuery: '',
        sortBy: 'latest',
        modalOpen: false,
        selectedProduct: null,
        currentSlide: 0,
        openModal(product) {
            this.selectedProduct = product;
            this.currentSlide = 0;
            this.modalOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.modalOpen = false;
            this.selectedProduct = null;
            document.body.style.overflow = '';
        },
        matchesProduct(categorySlug, searchableText) {
            const catMatch = this.activeCategory === 'all' || this.activeCategory === categorySlug;
            const q = this.searchQuery.trim().toLowerCase();
            const searchMatch = q === '' || searchableText.toLowerCase().includes(q);
            return catMatch && searchMatch;
        },
        filteredCount() {
            return Array.from(document.querySelectorAll('[data-tefa-card]')).filter(card =>
                this.matchesProduct(card.dataset.category, card.dataset.search)
            ).length;
        },
        sortProducts() {
            const grid = this.$refs.productGrid;
            const cards = Array.from(grid.querySelectorAll('[data-tefa-card]'));

            cards.sort((a, b) => this.sortBy === 'name'
                ? a.dataset.title.localeCompare(b.dataset.title)
                : Number(b.dataset.createdAt) - Number(a.dataset.createdAt)
            ).forEach(card => grid.appendChild(card));
        }
    }"
    x-on:keydown.escape.window="closeModal()"
>
    <div class="mx-auto max-w-7xl space-y-8">
        {{-- 1. HERO MARKETPLACE BANNER CAROUSEL --}}
        <div class="reveal">
            <div
                @if($tefaSlides->isNotEmpty())
                    x-data="{ activeSlide: 0, autoplayPaused: false }"
                    x-init="if ({{ $tefaSlides->count() }} > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) window.setInterval(() => { if (!document.hidden && !autoplayPaused) activeSlide = (activeSlide + 1) % {{ $tefaSlides->count() }} }, 5500)"
                    x-on:mouseenter="autoplayPaused = true"
                    x-on:mouseleave="autoplayPaused = false"
                    x-on:focusin="autoplayPaused = true"
                    x-on:focusout="if (!$el.contains($event.relatedTarget)) autoplayPaused = false"
                    role="region"
                    aria-roledescription="carousel"
                    aria-label="{{ __('public.tefa.product_slides') }}"
                @endif
                class="relative h-[22rem] w-full overflow-hidden rounded-[1.75rem] bg-slate-900 shadow-[0_24px_70px_rgba(15,23,42,0.16)] ring-1 ring-black/5 sm:h-[26rem] lg:h-[29rem] dark:ring-white/10"
            >
                @if($tefaSlides->isNotEmpty())
                    @foreach($tefaSlides as $index => $slide)
                        <div
                            x-show="activeSlide === {{ $index }}"
                            x-transition.opacity.duration.500ms
                            x-cloak
                            class="absolute inset-0"
                            aria-roledescription="slide"
                            aria-label="{{ $index + 1 }} {{ __('public.tefa.of') }} {{ $tefaSlides->count() }}: {{ $slide['title'] }}"
                        >
                            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" style="object-position: {{ $slide['focus'] }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/65 to-slate-900/20"></div>

                            <div class="relative z-10 flex h-full flex-col justify-center px-7 sm:px-14 lg:max-w-2xl lg:px-16">
                                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-amber-300 backdrop-blur-md">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="m10 1.8 2.45 4.97 5.48.8-3.96 3.86.94 5.46L10 14.31l-4.91 2.58.94-5.46L2.07 7.57l5.48-.8L10 1.8Z"/></svg>
                                    {{ $slide['badge'] }}
                                </span>

                                <h1 class="mt-4 line-clamp-2 font-heading text-2xl font-extrabold leading-tight text-white sm:text-4xl lg:text-[2.65rem]">
                                    {{ $slide['title'] }}
                                </h1>

                                <p class="mt-3 line-clamp-2 max-w-xl text-sm leading-relaxed text-white/80 sm:text-base">
                                    {{ $slide['description'] }}
                                </p>

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <a href="{{ $slide['url'] }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-bold text-white backdrop-blur-md transition hover:bg-white hover:text-slate-900">
                                        {{ __('public.tefa.view_products') }}
                                        <span aria-hidden="true">→</span>
                                    </a>
                                    @if($slide['live_url'])
                                        <a href="{{ $slide['live_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg transition hover:bg-emerald-600">
                                            {{ __('public.tefa.live_preview') }}
                                        </a>
                                    @else
                                        <a href="#katalog-tefa" class="inline-flex items-center gap-2 rounded-full bg-[#820505] px-5 py-2.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#a00b0b]">
                                            {{ __('public.tefa.catalog') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($tefaSlides->count() > 1)
                        <button type="button" @click="activeSlide = (activeSlide - 1 + {{ $tefaSlides->count() }}) % {{ $tefaSlides->count() }}" aria-label="{{ __('public.tefa.previous_slide') }}" class="absolute left-3 top-1/2 z-20 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/35 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white sm:left-4">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" @click="activeSlide = (activeSlide + 1) % {{ $tefaSlides->count() }}" aria-label="{{ __('public.tefa.next_slide') }}" class="absolute right-3 top-1/2 z-20 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/20 text-white backdrop-blur transition hover:bg-white/35 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white sm:right-4">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                        </button>
                        <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                            @foreach($tefaSlides as $index => $product)
                                <button
                                    type="button"
                                    @click="activeSlide = {{ $index }}"
                                    :aria-current="activeSlide === {{ $index }} ? 'true' : 'false'"
                                    aria-label="{{ __('public.tefa.show_slide', ['number' => $index + 1]) }}"
                                    class="h-2 rounded-full bg-white/55 transition-all"
                                    :class="activeSlide === {{ $index }} ? 'w-7 bg-white' : 'w-2 hover:bg-white'"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                @elseif($setting->tefa_image)
                    <img src="{{ asset('storage/' . $setting->tefa_image) }}" alt="{{ $setting->tefa_title ?: 'Teaching Factory' }}" class="h-full w-full object-cover">
                @else
                    <div class="grid h-full place-items-center">
                        <span class="font-heading text-3xl font-extrabold text-white/30">TEFA × INDUSTRI</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- 2. 3 HIGHLIGHT CATEGORY CARDS (MARKETPLACE STYLE) --}}
        @if($highlightCategories->isNotEmpty())
            <div class="reveal grid gap-5 md:grid-cols-3">
                @foreach($highlightCategories as $idx => $cat)
                    @php
                        $style = $highlightStyles[$idx % count($highlightStyles)];
                        $catProduct = $products->first(fn ($p) => $p->category_id === $cat->id && $p->images->isNotEmpty());
                    @endphp
                    <div class="flex items-center justify-between gap-4 rounded-2xl border p-5 transition duration-300 hover:-translate-y-1 hover:shadow-md {{ $style['card'] }}">
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500 dark:text-slate-400">{{ __('public.tefa.product_count', ['count' => $cat->products_count]) }}</span>
                            <h2 class="mt-1 truncate font-heading text-lg font-extrabold text-slate-900 dark:text-white">
                                {{ $cat->name }}
                            </h2>
                            <button
                                type="button"
                                @click="activeCategory = '{{ $cat->slug }}'; document.getElementById('katalog-tefa').scrollIntoView({ behavior: 'smooth' })"
                                class="mt-4 inline-flex items-center rounded-full border px-4 py-1.5 text-xs font-bold transition {{ $style['btn'] }}"
                            >
                                {{ __('public.tefa.view_products') }}
                            </button>
                        </div>
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-full bg-white/80 p-1 shadow-sm ring-1 ring-black/5 dark:bg-white/10">
                            @if($catProduct)
                                <img src="{{ asset('storage/' . $catProduct->images->first()->image_path) }}" alt="{{ $cat->name }}" class="h-full w-full rounded-full object-cover">
                            @else
                                <div class="grid h-full w-full place-items-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- 3. MARKETPLACE CATALOG: SIDEBAR + PRODUCT GRID --}}
        <div id="katalog-tefa" class="pt-4">
            <div class="grid items-start gap-7 lg:grid-cols-[260px_1fr]">
                {{-- LEFT SIDEBAR --}}
                <aside class="space-y-5 lg:sticky lg:top-24">
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-white/10">
                            <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-slate-800 dark:text-white">{{ __('public.tefa.categories') }}</h3>
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h14"/></svg>
                        </div>

                        <div class="mt-3 space-y-1">
                            <button
                                type="button"
                                @click="activeCategory = 'all'"
                                :class="activeCategory === 'all' ? 'bg-amber-50 text-amber-800 font-bold dark:bg-[#d66b6b]/15 dark:text-[#f2b6b6]' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-white/5'"
                                class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm transition"
                            >
                                <span class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    {{ __('public.tefa.all') }}
                                </span>
                                <span class="rounded-md bg-white px-2 py-0.5 text-xs font-bold text-slate-600 shadow-sm ring-1 ring-slate-200/70 dark:bg-white/10 dark:text-slate-200 dark:ring-white/10">{{ $products->count() }}</span>
                            </button>

                            @foreach($categories as $category)
                                <button
                                    type="button"
                                    @click="activeCategory = '{{ $category->slug }}'"
                                    :class="activeCategory === '{{ $category->slug }}' ? 'bg-amber-50 text-amber-800 font-bold dark:bg-[#d66b6b]/15 dark:text-[#f2b6b6]' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-white/5'"
                                    class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm transition"
                                >
                                    <span class="truncate">{{ $category->name }}</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-500 dark:bg-white/10 dark:text-slate-300">{{ $category->products_count }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- SEARCH BOX IN SIDEBAR --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/5">
                        <label for="tefa-search" class="text-xs font-extrabold uppercase tracking-[0.14em] text-slate-800 dark:text-white">{{ __('public.tefa.search_products') }}</label>
                        <div class="relative mt-3">
                            <input
                                id="tefa-search"
                                type="text"
                                x-model="searchQuery"
                                placeholder="{{ __('public.tefa.search_placeholder') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#820505] focus:bg-white focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z"/></svg>
                        </div>
                    </div>
                </aside>

                {{-- RIGHT MAIN CONTENT --}}
                <div class="space-y-6">
                    {{-- TOP BAR --}}
                    <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-white/10 dark:bg-white/5">
                        <div>
                            <h2 class="font-heading text-lg font-extrabold text-slate-900 sm:text-xl dark:text-white">
                                {{ __('public.tefa.find_products') }}
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('public.tefa.product_count', ['count' => $products->count()]) }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                <span x-text="filteredCount()"></span> {{ __('public.tefa.results') }}
                            </span>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                {{ __('public.tefa.sort_by') }}
                                <select x-model="sortBy" @change="sortProducts()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 focus:border-[#820505] focus:outline-none dark:border-white/10 dark:bg-slate-900 dark:text-white">
                                    <option value="latest">{{ __('public.tefa.sort_latest') }}</option>
                                    <option value="name">{{ __('public.tefa.sort_name') }}</option>
                                </select>
                            </label>
                        </div>
                    </div>

                    {{-- PRODUCT CARDS GRID --}}
                    <div x-ref="productGrid" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @forelse($products as $index => $product)
                            <article
                                data-tefa-card
                                data-category="{{ $product->category->slug }}"
                                data-title="{{ $product->title }}"
                                data-search="{{ $product->title }}"
                                data-created-at="{{ $product->created_at?->timestamp ?? 0 }}"
                                x-show="matchesProduct($el.dataset.category, $el.dataset.search)"
                                x-transition
                                class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/5"
                            >
                                {{-- IMAGE THUMBNAIL --}}
                                <div class="relative aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                    @if($product->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    @else
                                        <div class="grid h-full place-items-center">
                                            <svg class="h-12 w-12 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.5-4.5a2 2 0 012.8 0L16 16m-2-2 1.5-1.5a2 2 0 012.8 0L20 14M9 9h.01M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                                        </div>
                                    @endif

                                    {{-- TOP-LEFT BADGES --}}
                                    <div class="absolute left-3 top-3 flex flex-col gap-1.5">
                                        <span class="inline-flex w-fit items-center rounded-md bg-amber-100/95 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-amber-900 shadow-sm backdrop-blur">
                                            TEFA TRPL
                                        </span>
                                        @if($product->images->isNotEmpty())
                                            <span class="inline-flex w-fit items-center gap-1 rounded-md bg-white/95 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-700 shadow-sm backdrop-blur">
                                                {{ __('public.tefa.gallery_count', ['count' => $product->images->count()]) }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- TOP-RIGHT CATEGORY BADGE --}}
                                    <span class="absolute right-3 top-3 rounded-full bg-slate-900/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">
                                        {{ $product->category->name }}  
                                    </span>
                                </div>

                                {{-- CARD BODY --}}
                                <div class="flex flex-1 flex-col p-4">
                                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                        <span class="truncate">{{ $product->category->name }}</span>
                                        <span>D4 TRPL</span>
                                    </div>

                                    <h3 class="mt-1.5 line-clamp-2 font-heading text-base font-extrabold leading-snug text-slate-900 transition group-hover:text-[#820505] dark:text-white dark:group-hover:text-[#d66b6b]">
                                        {{ $product->title }}
                                    </h3>

                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                        {{ strip_tags($product->description) }}
                                    </p>

                                    <div class="mt-3">
                                        @if($product->price !== null)
                                            <p class="font-heading text-base font-extrabold text-slate-900 dark:text-white">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                                            @if($product->price_unit)
                                                <p class="mt-0.5 text-[10px] text-slate-500 dark:text-slate-400">{{ $product->price_unit }}</p>
                                            @endif
                                        @else
                                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ __('public.tefa.price_not_set') }}</p>
                                        @endif
                                    </div>

                                    {{-- BOTTOM ACTION BAR --}}
                                    <div class="mt-auto flex items-center gap-2 pt-4">
                                        <a
                                            href="{{ route('public.tefa.show', $product) }}"
                                            @click.stop
                                            class="flex-1 rounded-xl border border-slate-200 bg-white py-2.5 text-center text-xs font-bold text-slate-800 transition hover:border-slate-300 hover:bg-slate-50 dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:bg-white/10"
                                        >
                                            {{ __('public.tefa.details') }}
                                        </a>

                                        @if($product->live_preview_url)
                                            <a
                                                href="{{ $product->live_preview_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                @click.stop
                                                title="{{ __('public.tefa.live_preview') }}"
                                                class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-500 text-white shadow-sm transition hover:bg-emerald-600"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        @elseif($product->youtube_url)
                                            <button
                                                type="button"
                                                title="Tonton Video Demo"
                                                class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#820505] text-white shadow-sm transition hover:bg-[#a00b0b]"
                                            >
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.84A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.27l9.344-5.891a1.5 1.5 0 000-2.538L6.3 2.841z"/></svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 py-16 text-center text-sm font-bold text-slate-500 dark:border-white/15 dark:text-slate-400">
                                {{ __('public.tefa.empty') }}
                            </div>
                        @endforelse
                        @if($products->isNotEmpty())
                            <div x-cloak x-show="filteredCount() === 0" class="col-span-full rounded-2xl border border-dashed border-slate-300 py-16 text-center text-sm font-bold text-slate-500 dark:border-white/15 dark:text-slate-400">
                                {{ __('public.tefa.no_results') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
