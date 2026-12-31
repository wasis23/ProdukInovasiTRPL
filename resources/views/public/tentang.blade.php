@extends('layouts.public')
@section('title', __('public.about.page_title') . ' - D4 TRPL')
@section('content')
<section class="relative overflow-hidden px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
    <div aria-hidden="true" class="pointer-events-none absolute -right-32 top-10 h-80 w-80 rounded-full bg-[#d66b6b]/15 blur-[90px]"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-10 lg:grid-cols-[.9fr_1.1fr] lg:gap-14">
        <div class="reveal">
            <h1 class="mt-6 font-heading text-4xl font-extrabold leading-[1.05] text-[#301817] sm:text-5xl lg:text-6xl dark:text-white">{{ $setting->tentang_title ?: __('public.about.title') }}</h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-[#745b58] sm:text-lg dark:text-[#d9bfbb]">{{ $setting->tentang_description ?: __('public.about.description') }}</p>

            <div class="mt-7 inline-flex flex-wrap items-center gap-x-3 gap-y-1 rounded-2xl border border-[#820505]/10 bg-white px-4 py-3 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-[#f4dddd] text-[#820505] dark:bg-[#d66b6b]/15 dark:text-[#f4a0a0]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 12 2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <span class="text-sm font-extrabold text-[#301817] dark:text-white">{{ $setting->tentang_accreditation ?: __('public.about.accreditation') }}</span>
                <span class="hidden h-5 w-px bg-[#301817]/15 sm:block dark:bg-white/15"></span>
                <span class="text-sm font-semibold text-[#745b58] dark:text-[#d9bfbb]">{{ $setting->tentang_degree ?: __('public.about.degree') }}</span>
            </div>

        </div>

        @php
            $rawVideoUrl = $setting->tentang_video_url;
            $embedVideoUrl = 'https://www.youtube-nocookie.com/embed/JMlWQG_mSu4?autoplay=1&mute=0&loop=1&playlist=JMlWQG_mSu4&playsinline=1&rel=0';
            if (filled($rawVideoUrl)) {
                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $rawVideoUrl, $m)) {
                    $embedVideoUrl = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&mute=0&loop=1&playlist=' . $m[1] . '&playsinline=1&rel=0';
                } else {
                    $embedVideoUrl = $rawVideoUrl;
                }
            }
        @endphp

        <div class="reveal">
            <div class="aspect-video overflow-hidden rounded-[2rem] border border-[#301817]/10 bg-[#171923] shadow-[0_24px_70px_rgba(48,24,23,.16)] dark:border-white/10">
                <iframe
                    class="h-full w-full"
                    src="{{ $embedVideoUrl }}"
                    title="{{ __('public.about.video_title') }}"
                    loading="eager"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
            <p class="mt-3 text-center text-xs font-medium text-[#92736f] dark:text-[#d9bfbb]">{{ $setting->tentang_video_caption ?: __('public.about.video_caption') }}</p>
        </div>
    </div>
</section>

<section class="bg-gradient-to-br from-[#fffaf8] via-white to-[#f7eeea] px-4 py-16 sm:px-6 lg:px-8 lg:py-20 dark:from-[#1a1010] dark:via-[#211414] dark:to-[#1a1010]">
    <div class="mx-auto max-w-7xl">
        <div class="reveal rounded-[2rem] border border-[#820505]/10 bg-white p-7 shadow-sm sm:p-10 dark:border-white/10 dark:bg-white/[0.04]">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#e99595]">{{ __('public.about.development') }}</span>
            <h2 class="mt-3 font-heading text-3xl font-extrabold text-[#301817] sm:text-4xl dark:text-white">{{ __('public.about.vision') }}</h2>
            <p class="mt-5 max-w-5xl text-lg font-medium leading-8 text-[#59413e] sm:text-xl sm:leading-9 dark:text-[#e6d7d4]">
                {{ $setting->tentang_vision ?: __('public.about.vision_text') }}
            </p>
        </div>

        @php
            $customMissions = collect($setting->tentang_missions ?? [])->pluck('text')->filter()->values()->all();
            $missions = ! empty($customMissions) ? $customMissions : [
                __('public.about.mission_1'),
                __('public.about.mission_2'),
                __('public.about.mission_3'),
                __('public.about.mission_4'),
            ];
            $customGoals = collect($setting->tentang_goals ?? [])->pluck('text')->filter()->values()->all();
            $goals = ! empty($customGoals) ? $customGoals : [
                __('public.about.goal_1'),
                __('public.about.goal_2'),
                __('public.about.goal_3'),
                __('public.about.goal_4'),
            ];
        @endphp

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-2">
            <section class="reveal rounded-[2rem] border border-[#301817]/10 bg-white p-6 sm:p-8 dark:border-white/10 dark:bg-white/[0.04]">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#e99595]">{{ __('public.about.mission_commitment') }}</span>
                <h2 class="mt-3 font-heading text-2xl font-extrabold text-[#301817] sm:text-3xl dark:text-white">{{ __('public.about.mission') }}</h2>
                <ol class="mt-6 space-y-5">
                    @foreach($missions as $index => $mission)
                        <li class="flex gap-4">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#f4dddd] text-xs font-extrabold text-[#820505] dark:bg-[#d66b6b]/15 dark:text-[#f4a0a0]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="pt-1 text-sm leading-7 text-[#745b58] dark:text-[#d9bfbb]">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="reveal rounded-[2rem] border border-[#301817]/10 bg-white p-6 sm:p-8 dark:border-white/10 dark:bg-white/[0.04]">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#e99595]">{{ __('public.about.goals_outcome') }}</span>
                <h2 class="mt-3 font-heading text-2xl font-extrabold text-[#301817] sm:text-3xl dark:text-white">{{ __('public.about.goals') }}</h2>
                <ol class="mt-6 space-y-5">
                    @foreach($goals as $index => $goal)
                        <li class="flex gap-4">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#f4dddd] text-xs font-extrabold text-[#820505] dark:bg-[#d66b6b]/15 dark:text-[#f4a0a0]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="pt-1 text-sm leading-7 text-[#745b58] dark:text-[#d9bfbb]">{{ $goal }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
</section>

@if($partners->isNotEmpty())
    <section class="overflow-hidden bg-white px-4 py-14 sm:px-6 lg:px-8 dark:bg-[#1a1010]" aria-labelledby="partners-heading">
        <div class="mx-auto max-w-7xl">
            <h2 id="partners-heading" class="reveal text-center font-heading text-3xl font-extrabold text-[#301817] sm:text-4xl dark:text-white">{{ __('public.about.partners') }}</h2>
            <div class="about-partner-marquee mt-8 overflow-hidden">
                <div class="about-partner-track flex w-max items-center">
                    @for($copy = 0; $copy < 8; $copy++)
                        <div @if($copy > 0) aria-hidden="true" @else role="list" @endif class="about-partner-group flex shrink-0 items-center gap-8 px-4 sm:gap-12 sm:px-6">
                            @foreach($partners as $partner)
                                <div @if($copy === 0) role="listitem" @endif class="flex h-24 w-40 shrink-0 items-center justify-center sm:w-48">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path) }}"
                                        alt="{{ $copy === 0 ? $partner->name : '' }}"
                                        class="max-h-14 max-w-full object-contain"
                                        loading="lazy">
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes about-partner-marquee {
            to { transform: translateX(-12.5%); }
        }

        .about-partner-track {
            animation: about-partner-marquee 32s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .about-partner-marquee {
                overflow-x: auto;
            }

            .about-partner-track {
                animation: none;
                justify-content: center;
            }

            .about-partner-track > [aria-hidden="true"] {
                display: none;
            }
        }
    </style>
@endif
@endsection
