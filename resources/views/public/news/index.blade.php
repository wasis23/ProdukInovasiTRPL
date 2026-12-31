@extends('layouts.public')
@section('title', __('public.news.title') . ' - D4 TRPL')
@section('content')
<section class="px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto max-w-7xl">
        <div class="reveal max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.news.eyebrow') }}</span>
            <h1 class="mt-3 font-heading text-4xl font-extrabold text-[#301817] sm:text-5xl dark:text-white">{{ __('public.news.title') }}</h1>
            <p class="mt-4 text-base leading-7 text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.news.description') }}</p>
        </div>

        @if($newsItems->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($newsItems as $index => $newsItem)
                    <article class="reveal group overflow-hidden rounded-[1.75rem] border border-[#301817]/10 bg-white shadow-sm transition duration-500 hover:-translate-y-1 hover:shadow-[0_20px_50px_rgba(130,5,5,.10)] dark:border-white/10 dark:bg-white/[0.04]" style="transition-delay: {{ ($index % 3) * 80 }}ms">
                        <a href="{{ route('public.news.show', $newsItem->slug) }}" class="block">
                            @if($newsItem->cover_image)
                                <img src="{{ asset('storage/' . $newsItem->cover_image) }}" alt="" class="h-56 w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                            @else
                                <div class="grid h-56 place-items-center bg-gradient-to-br from-[#f4dddd] via-[#faeeee] to-[#e3c1b6] dark:from-[#4a1717] dark:via-[#301817] dark:to-[#5a2b24]">
                                    <span class="font-heading text-3xl font-extrabold tracking-[0.2em] text-[#820505]/35 dark:text-white/25">TRPL</span>
                                </div>
                            @endif
                            <div class="p-6">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                    <span class="rounded-full bg-[#f4dddd] px-3 py-1 text-[#820505] dark:bg-[#d66b6b]/10 dark:text-[#f4a0a0]">{{ $newsItem->localizedCategory() }}</span>
                                    <span class="text-[#9e8581]">{{ ($newsItem->published_at ?? $newsItem->created_at)->format('d M Y') }}</span>
                                </div>
                                <h2 class="mt-4 font-heading text-xl font-extrabold leading-snug text-[#301817] transition-colors group-hover:text-[#820505] dark:text-white dark:group-hover:text-[#f4a0a0]">{{ $newsItem->localizedTitle() }}</h2>
                                <p class="mt-3 line-clamp-3 text-sm leading-6 text-[#745b58] dark:text-[#d9bfbb]">{{ $newsItem->localizedExcerpt() }}</p>
                                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#820505] transition-all group-hover:gap-3 dark:text-[#f4a0a0]">
                                    {{ __('public.news.read_more') }}
                                </span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">{{ $newsItems->links() }}</div>
        @else
            <div class="mt-12 rounded-[1.75rem] border border-dashed border-[#301817]/20 bg-white/70 px-6 py-16 text-center dark:border-white/15 dark:bg-white/[0.03]">
                <h2 class="font-heading text-xl font-extrabold text-[#301817] dark:text-white">{{ __('public.news.empty_title') }}</h2>
                <p class="mt-2 text-sm text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.news.empty_description') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
