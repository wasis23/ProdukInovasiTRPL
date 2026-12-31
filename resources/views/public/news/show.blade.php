@extends('layouts.public')
@section('title', $news->localizedTitle() . ' - ' . __('public.news.title') . ' D4 TRPL')
@section('content')
<style>
    .news-article-content { color: #59413e; font-size: 1rem; line-height: 1.9; overflow-wrap: anywhere; }
    .news-article-content p { margin: 1.25rem 0; }
    .news-article-content h2, .news-article-content h3 { margin: 2rem 0 0.75rem; color: #301817; font-family: Manrope, sans-serif; font-weight: 800; line-height: 1.3; }
    .news-article-content h2 { font-size: 1.5rem; }
    .news-article-content h3 { font-size: 1.25rem; }
    .news-article-content ul, .news-article-content ol { margin: 1rem 0; padding-left: 1.5rem; }
    .news-article-content ul { list-style: disc; }
    .news-article-content ol { list-style: decimal; }
    .news-article-content a { color: #820505; font-weight: 700; text-decoration: underline; text-underline-offset: 3px; }
    .news-article-content blockquote { margin: 1.5rem 0; border-left: 3px solid #d66b6b; padding-left: 1rem; color: #745b58; }
    .dark .news-article-content { color: #d9bfbb; }
    .dark .news-article-content h2, .dark .news-article-content h3 { color: #fff; }
    .dark .news-article-content a { color: #f4a0a0; }
</style>

<article class="px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('public.news.index') }}" class="reveal inline-flex items-center gap-2 text-sm font-bold text-[#820505] transition hover:gap-3 dark:text-[#f4a0a0]">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
            {{ __('public.news.back') }}
        </a>

        <header class="reveal mt-8">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                <span class="rounded-full bg-[#f4dddd] px-3 py-1.5 text-[#820505] dark:bg-[#d66b6b]/10 dark:text-[#f4a0a0]">{{ $news->localizedCategory() }}</span>
                <time datetime="{{ ($news->published_at ?? $news->created_at)->toAtomString() }}" class="text-[#92736f] dark:text-[#d9bfbb]">{{ ($news->published_at ?? $news->created_at)->format('d M Y') }}</time>
            </div>
            <h1 class="mt-5 font-heading text-3xl font-extrabold leading-tight text-[#301817] sm:text-5xl dark:text-white">{{ $news->localizedTitle() }}</h1>
            <p class="mt-5 text-lg leading-8 text-[#745b58] dark:text-[#d9bfbb]">{{ $news->localizedExcerpt() }}</p>
        </header>

        @if($news->cover_image)
            <img src="{{ asset('storage/' . $news->cover_image) }}" alt="{{ $news->localizedTitle() }}" class="reveal mt-9 max-h-[34rem] w-full rounded-[2rem] object-cover shadow-[0_24px_70px_rgba(48,24,23,.12)]">
        @endif

        <div class="reveal news-article-content mt-10">
            {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($news->localizedContent())->toHtml() !!}
        </div>
    </div>
</article>

@if($relatedNews->isNotEmpty())
    <section class="border-t border-[#301817]/8 bg-white/60 px-4 py-14 sm:px-6 lg:px-8 dark:border-white/10 dark:bg-white/[0.02]">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-heading text-2xl font-extrabold text-[#301817] dark:text-white">{{ __('public.news.related') }}</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-3">
                @foreach($relatedNews as $item)
                    <a href="{{ route('public.news.show', $item->slug) }}" class="reveal rounded-2xl border border-[#301817]/10 bg-white p-5 transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.04]">
                        <span class="text-xs font-bold text-[#820505] dark:text-[#f4a0a0]">{{ $item->localizedCategory() }}</span>
                        <h3 class="mt-2 font-heading font-extrabold text-[#301817] dark:text-white">{{ $item->localizedTitle() }}</h3>
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-[#745b58] dark:text-[#d9bfbb]">{{ $item->localizedExcerpt() }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
