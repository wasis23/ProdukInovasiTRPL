@extends('layouts.public')
@section('title', $product->title . ' - ' . __('public.nav.tefa') . ' D4 TRPL')
@section('content')
<article class="px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <nav aria-label="{{ __('public.tefa.breadcrumbs') }}" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 sm:text-sm">
            <a href="{{ route('public.tefa') }}" class="transition hover:text-[#820505] dark:hover:text-[#e99595]">{{ __('public.nav.tefa') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('public.tefa') }}#katalog-tefa" class="transition hover:text-[#820505] dark:hover:text-[#e99595]">{{ $product->category->name }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page" class="max-w-[14rem] truncate text-slate-800 dark:text-white sm:max-w-sm">{{ $product->title }}</span>
        </nav>

        <div class="mt-6 grid items-start gap-7 lg:grid-cols-[1.05fr_.95fr] lg:gap-9">
            <section class="reveal min-w-0" aria-label="{{ __('public.tefa.product_gallery') }}">
                @if($product->images->isNotEmpty())
                    <div
                        x-data="{
                            activeImage: 0,
                            lightboxOpen: false,
                            openLightbox() {
                                this.lightboxOpen = true;
                                document.body.style.overflow = 'hidden';
                            },
                            closeLightbox() {
                                this.lightboxOpen = false;
                                document.body.style.overflow = '';
                            }
                        }"
                        @keydown.escape.window="closeLightbox()"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden rounded-[1.75rem] bg-slate-900 shadow-[0_24px_70px_rgba(15,23,42,.16)]">
                            @foreach($product->images as $index => $image)
                                <button
                                    type="button"
                                    x-show="activeImage === {{ $index }}"
                                    x-cloak
                                    @click="openLightbox()"
                                    aria-label="{{ __('public.tefa.view_fullscreen') }}"
                                    class="absolute inset-0 grid cursor-zoom-in place-items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#820505]"
                                >
                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ __('public.tefa.image_alt', ['product' => $product->title]) }}"
                                        class="h-full w-full object-cover"
                                        @if($index > 0) loading="lazy" @endif
                                    >
                                </button>
                            @endforeach
                            <span class="pointer-events-none absolute left-4 top-4 z-10 rounded-lg bg-amber-100/95 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-950 shadow-sm">{{ __('public.tefa.teaching_factory') }}</span>
                            <span class="pointer-events-none absolute right-4 top-4 z-10 rounded-full bg-slate-950/75 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                                <span x-text="activeImage + 1"></span> / {{ $product->images->count() }}
                            </span>
                        </div>

                        @if($product->images->count() > 1)
                            <div class="mt-4 flex gap-3 overflow-x-auto pb-2" role="group" aria-label="{{ __('public.tefa.product_gallery') }}">
                                @foreach($product->images as $index => $image)
                                    <button
                                        type="button"
                                        @click="activeImage = {{ $index }}"
                                        :aria-pressed="activeImage === {{ $index }} ? 'true' : 'false'"
                                        aria-label="{{ __('public.tefa.show_slide', ['number' => $index + 1]) }}"
                                        class="h-20 w-28 flex-none overflow-hidden rounded-xl border-2 transition sm:h-24 sm:w-36"
                                        :class="activeImage === {{ $index }} ? 'border-[#820505] shadow-md dark:border-[#d66b6b]' : 'border-transparent opacity-70 hover:opacity-100'"
                                    >
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div
                            x-show="lightboxOpen"
                            x-cloak
                            x-transition.opacity
                            @click.self="closeLightbox()"
                            class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/95 p-4 sm:p-8"
                            role="dialog"
                            aria-modal="true"
                            aria-label="{{ __('public.tefa.product_gallery') }}"
                        >
                            <button
                                type="button"
                                @click="closeLightbox()"
                                aria-label="{{ __('public.tefa.close') }}"
                                class="absolute right-4 top-4 z-10 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-2xl leading-none text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            >&times;</button>
                            @foreach($product->images as $index => $image)
                                <img
                                    x-show="activeImage === {{ $index }}"
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ __('public.tefa.image_alt', ['product' => $product->title]) }}"
                                    class="h-auto w-auto max-h-[calc(100vh-2rem)] max-w-[calc(100vw-2rem)] object-contain sm:max-h-[calc(100vh-4rem)] sm:max-w-[calc(100vw-4rem)]"
                                >
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="grid aspect-[4/3] place-items-center rounded-[1.75rem] bg-gradient-to-br from-slate-800 via-slate-700 to-[#820505] font-heading text-xl font-extrabold tracking-[0.16em] text-white/40 shadow-[0_24px_70px_rgba(15,23,42,.14)]">TEFA × INOVASI</div>
                @endif
            </section>

            <div class="reveal space-y-5">
                <section class="rounded-[1.75rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/5">
                    <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-800 dark:bg-sky-400/10 dark:text-sky-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        {{ $product->category->name }}
                    </span>
                    <p class="mt-4 text-xs font-bold uppercase tracking-[0.14em] text-slate-400">{{ __('public.tefa.teaching_factory') }} · D4 TRPL</p>
                    <h1 class="mt-2 break-words font-heading text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl xl:text-4xl dark:text-white">{{ $product->title }}</h1>
                    <div class="mt-5 border-t border-slate-200 pt-5 dark:border-white/10">
                        @if($product->price !== null)
                            <p class="font-heading text-3xl font-extrabold text-[#087a49] dark:text-emerald-300">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $product->price_unit ?: __('public.tefa.per_unit') }}</p>
                        @else
                            <p class="font-heading text-xl font-extrabold text-slate-700 dark:text-slate-200">{{ __('public.tefa.price_not_set') }}</p>
                        @endif
                    </div>
                </section>

                <section
                    x-data="{
                        quantity: 1,
                        phone: @js($whatsappNumber),
                        orderMessage: @js(__('public.tefa.whatsapp_message', ['product' => $product->title])),
                        customMessage: @js(__('public.tefa.whatsapp_custom_message', ['product' => $product->title])),
                        quantityLabel: @js(__('public.tefa.quantity')),
                        subtotalLabel: @js(__('public.tefa.estimated_subtotal')),
                        price: @js($product->price),
                        get orderUrl() {
                            let message = `${this.orderMessage}\n${this.quantityLabel}: ${this.quantity}`;
                            if (this.price !== null) {
                                message += `\n${this.subtotalLabel}: Rp${new Intl.NumberFormat('id-ID').format(this.price * this.quantity)}`;
                            }
                            return `https://wa.me/${this.phone}?text=${encodeURIComponent(message)}`;
                        },
                        get customUrl() {
                            return `https://wa.me/${this.phone}?text=${encodeURIComponent(this.customMessage)}`;
                        }
                    }"
                    class="rounded-[1.5rem] border border-emerald-200 bg-white p-5 shadow-sm dark:border-emerald-400/20 dark:bg-white/5 sm:p-6"
                >
                    <h2 class="font-heading text-base font-extrabold text-slate-900 dark:text-white">{{ __('public.tefa.product_actions') }}</h2>
                    <div class="mt-4 flex items-center justify-between gap-4">
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('public.tefa.quantity') }}</span>
                        <div class="flex items-center gap-3 rounded-full border border-slate-200 px-2 py-1 dark:border-white/15">
                            <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="grid h-8 w-8 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100 dark:text-white dark:hover:bg-white/10" aria-label="{{ __('public.tefa.decrease_quantity') }}">−</button>
                            <span class="min-w-5 text-center text-sm font-bold text-slate-900 dark:text-white" x-text="quantity" aria-live="polite"></span>
                            <button type="button" @click="quantity++" class="grid h-8 w-8 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100 dark:text-white dark:hover:bg-white/10" aria-label="{{ __('public.tefa.increase_quantity') }}">+</button>
                        </div>
                    </div>
                    @if($product->price !== null)
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-sm dark:border-white/10">
                            <span class="text-slate-500 dark:text-slate-400">{{ __('public.tefa.estimated_subtotal') }}</span>
                            <span class="font-heading font-extrabold text-slate-900 dark:text-white">Rp<span x-text="new Intl.NumberFormat('id-ID').format({{ (int) $product->price }} * quantity)"></span></span>
                        </div>
                    @endif
                    <p class="mt-3 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ __('public.tefa.product_actions_description') }}</p>
                    <div class="mt-4 flex flex-col gap-2">
                        @if($whatsappNumber !== '')
                            <a :href="orderUrl" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-emerald-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.6 0 .28 5.32.28 11.85c0 2.09.55 4.13 1.6 5.93L.18 24l6.38-1.67a11.87 11.87 0 0 0 5.57 1.42h.01c6.53 0 11.85-5.32 11.85-11.85 0-3.17-1.23-6.15-3.47-8.42ZM12.13 21.7a9.84 9.84 0 0 1-5.02-1.38l-.36-.21-3.79.99 1.01-3.7-.23-.38a9.8 9.8 0 0 1-1.5-5.17c0-5.45 4.44-9.89 9.9-9.89a9.82 9.82 0 0 1 7 2.9 9.82 9.82 0 0 1 2.9 7c0 5.46-4.44 9.9-9.9 9.9Zm5.43-7.41c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.95 1.18-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.03-.53-.07-.15-.68-1.63-.93-2.23-.24-.58-.49-.5-.68-.51l-.58-.01c-.2 0-.53.07-.8.38-.28.3-1.05 1.03-1.05 2.51s1.08 2.91 1.23 3.11c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.13-.28-.2-.58-.35Z"/></svg>
                                {{ __('public.tefa.whatsapp_order') }}
                            </a>
                            <a :href="customUrl" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50 dark:border-white/15 dark:text-white dark:hover:bg-white/10">
                                {{ __('public.tefa.whatsapp_custom_order') }}
                            </a>
                        @else
                            <button type="button" disabled class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-300 px-4 py-3 text-sm font-extrabold text-white dark:bg-slate-700">{{ __('public.tefa.whatsapp_order') }}</button>
                            <p class="text-center text-xs text-slate-500 dark:text-slate-400">{{ __('public.tefa.whatsapp_setup_hint') }}</p>
                        @endif
                        @if($product->live_preview_url)
                            <a href="{{ $product->live_preview_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50 dark:border-white/15 dark:text-white dark:hover:bg-white/10">
                                {{ __('public.tefa.live_preview') }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 4h6v6m-11 4L20 4m0 9v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5"/></svg>
                            </a>
                        @endif
                        @if($product->youtube_embed_url)
                            <a href="#product-video" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-[#820505]/30 hover:bg-slate-50 hover:text-[#820505] dark:border-white/15 dark:text-white dark:hover:bg-white/10 dark:hover:text-[#e99595]">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M6.3 2.84A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.27l9.344-5.891a1.5 1.5 0 000-2.538L6.3 2.841z"/></svg>
                                {{ __('public.tefa.product_video') }}
                            </a>
                        @endif
                    </div>
                </section>
            </div>
        </div>

        <section
            x-data="{ activeTab: 'description' }"
            class="reveal mt-9 rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/5"
        >
            <h2 class="mb-5 font-heading text-lg font-extrabold text-slate-900 sm:text-xl dark:text-white">{{ __('public.tefa.product_information') }}</h2>
            <div class="flex flex-wrap justify-center gap-2 rounded-2xl bg-slate-50 p-1.5 dark:bg-slate-950/40" role="tablist" aria-label="{{ __('public.tefa.product_information') }}">
                <button type="button" role="tab" id="product-tab-description" aria-controls="product-panel-description" :aria-selected="activeTab === 'description'" @click="activeTab = 'description'" :class="activeTab === 'description' ? 'bg-[#820505] text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-[#820505] dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white'" class="rounded-xl px-3 py-2.5 text-left text-xs font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] sm:px-4 sm:text-sm">{{ __('public.tefa.tab_description_quality') }}</button>
                <button type="button" role="tab" id="product-tab-specifications" aria-controls="product-panel-specifications" :aria-selected="activeTab === 'specifications'" @click="activeTab = 'specifications'" :class="activeTab === 'specifications' ? 'bg-[#820505] text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-[#820505] dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white'" class="rounded-xl px-3 py-2.5 text-left text-xs font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] sm:px-4 sm:text-sm">{{ __('public.tefa.tab_technical_specifications') }}</button>
                <button type="button" role="tab" id="product-tab-ordering" aria-controls="product-panel-ordering" :aria-selected="activeTab === 'ordering'" @click="activeTab = 'ordering'" :class="activeTab === 'ordering' ? 'bg-[#820505] text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-[#820505] dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white'" class="rounded-xl px-3 py-2.5 text-left text-xs font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] sm:px-4 sm:text-sm">{{ __('public.tefa.tab_order_shipping') }}</button>
            </div>
            <div id="product-panel-description" role="tabpanel" aria-labelledby="product-tab-description" x-show="activeTab === 'description'" class="pt-5">
                @if($product->description)
                    <div class="max-w-5xl break-words text-sm leading-7 text-slate-600 [&_a]:font-bold [&_a]:text-[#820505] [&_h2]:mb-2 [&_h2]:mt-5 [&_h2]:font-heading [&_h2]:text-lg [&_h2]:font-extrabold [&_li]:ml-5 [&_li]:list-disc [&_li+li]:mt-2 [&_li_p]:mb-0 [&_ol]:my-4 [&_ol]:list-decimal [&_p]:mb-3 [&_p:last-child]:mb-0 [&_strong]:font-extrabold [&_ul]:my-4 dark:text-slate-300 dark:[&_a]:text-[#e99595]">{!! $product->description !!}</div>
                @else
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ __('public.tefa.description_empty') }}</p>
                @endif
            </div>
            <div id="product-panel-specifications" role="tabpanel" aria-labelledby="product-tab-specifications" x-show="activeTab === 'specifications'" x-cloak class="pt-5">
                @if($product->technical_specifications)
                    <div class="max-w-5xl break-words text-sm leading-7 text-slate-600 [&_a]:font-bold [&_a]:text-[#820505] [&_h2]:mb-2 [&_h2]:mt-5 [&_h2]:font-heading [&_h2]:text-lg [&_h2]:font-extrabold [&_li]:ml-5 [&_li]:list-disc [&_li+li]:mt-2 [&_li_p]:mb-0 [&_ol]:my-4 [&_ol]:list-decimal [&_p]:mb-3 [&_p:last-child]:mb-0 [&_strong]:font-extrabold [&_ul]:my-4 dark:text-slate-300 dark:[&_a]:text-[#e99595]">{!! $product->technical_specifications !!}</div>
                @else
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ __('public.tefa.specifications_empty') }}</p>
                @endif
            </div>
            <div id="product-panel-ordering" role="tabpanel" aria-labelledby="product-tab-ordering" x-show="activeTab === 'ordering'" x-cloak class="pt-5">
                @if($product->order_shipping_info)
                    <div class="max-w-5xl break-words text-sm leading-7 text-slate-600 [&_a]:font-bold [&_a]:text-[#820505] [&_h2]:mb-2 [&_h2]:mt-5 [&_h2]:font-heading [&_h2]:text-lg [&_h2]:font-extrabold [&_li]:ml-5 [&_li]:list-disc [&_li+li]:mt-2 [&_li_p]:mb-0 [&_ol]:my-4 [&_ol]:list-decimal [&_p]:mb-3 [&_p:last-child]:mb-0 [&_strong]:font-extrabold [&_ul]:my-4 dark:text-slate-300 dark:[&_a]:text-[#e99595]">{!! $product->order_shipping_info !!}</div>
                @else
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ __('public.tefa.order_shipping_empty') }}</p>
                @endif
            </div>
        </section>

        @if($product->youtube_embed_url)
            <section id="product-video" class="reveal mt-10 scroll-mt-24 rounded-[1.75rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/5">
                <h2 class="font-heading text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">{{ __('public.tefa.product_video') }}</h2>
                <iframe
                    src="{{ $product->youtube_embed_url }}"
                    title="{{ __('public.tefa.product_video') }}: {{ $product->title }}"
                    class="mt-5 aspect-video w-full rounded-2xl border-0 bg-slate-100 dark:bg-slate-800"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </section>
        @endif

        @if($relatedProducts->isNotEmpty())
            <section class="reveal mt-12">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#820505] dark:text-[#e99595]">{{ $product->category->name }}</p>
                        <h2 class="mt-1 font-heading text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">{{ __('public.tefa.related_products') }}</h2>
                    </div>
                    <a href="{{ route('public.tefa') }}#katalog-tefa" class="shrink-0 text-sm font-bold text-[#820505] hover:underline dark:text-[#e99595]">{{ __('public.tefa.view_products') }}</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <a href="{{ route('public.tefa.show', $relatedProduct) }}" class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/5">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                @if($relatedProduct->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $relatedProduct->images->first()->image_path) }}" alt="{{ $relatedProduct->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="grid h-full place-items-center text-xs font-bold text-slate-400">{{ __('public.tefa.teaching_factory') }}</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $relatedProduct->category->name }}</p>
                                <h3 class="mt-1 line-clamp-2 font-heading text-sm font-extrabold text-slate-800 group-hover:text-[#820505] dark:text-white dark:group-hover:text-[#e99595]">{{ $relatedProduct->title }}</h3>
                                @if($relatedProduct->price !== null)
                                    <p class="mt-2 font-heading text-sm font-extrabold text-[#087a49] dark:text-emerald-300">Rp{{ number_format((float) $relatedProduct->price, 0, ',', '.') }}</p>
                                    @if($relatedProduct->price_unit)
                                        <p class="mt-0.5 text-[10px] text-slate-500 dark:text-slate-400">{{ $relatedProduct->price_unit }}</p>
                                    @endif
                                @else
                                    <p class="mt-2 text-xs font-bold text-slate-500 dark:text-slate-400">{{ __('public.tefa.price_not_set') }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
@endsection
