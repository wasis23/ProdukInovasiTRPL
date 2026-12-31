@extends('layouts.public')
@section('title', $studentProject->title . ' - ' . __('public.projects.title') . ' D4 TRPL')
@section('content')
<article class="px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
    <div class="mx-auto max-w-5xl">
        <a href="{{ route('public.projects') }}" class="reveal inline-flex items-center gap-2 rounded-full border border-[#301817]/10 bg-white px-4 py-2.5 text-sm font-bold text-[#745b58] transition hover:-translate-x-1 hover:border-[#820505]/30 hover:text-[#820505] dark:border-white/10 dark:bg-white/5 dark:text-[#d9bfbb] dark:hover:text-[#e99595]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6M9 12h12"/></svg>
            {{ __('public.projects.back') }}
        </a>

        <header class="reveal mt-8">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                @if($studentProject->category)
                    <span class="rounded-full bg-[#f4dddd] px-3 py-1.5 text-[#820505] dark:bg-[#d66b6b]/10 dark:text-[#f4a0a0]">{{ $studentProject->category }}</span>
                @endif
                @if($studentProject->angkatan)
                    <span class="rounded-full bg-white px-3 py-1.5 text-[#745b58] shadow-sm dark:bg-white/10 dark:text-[#d9bfbb]">{{ __('public.projects.cohort', ['year' => $studentProject->angkatan]) }}</span>
                @endif
            </div>
            <h1 class="mt-5 font-heading text-3xl font-extrabold leading-tight text-[#301817] sm:text-5xl dark:text-white">{{ $studentProject->title }}</h1>
            <p class="mt-4 text-base font-bold text-[#820505] dark:text-[#e99595]">{{ __('public.projects.by', ['name' => $studentProject->student_name]) }}</p>
        </header>

        @if($studentProject->image)
            <img src="{{ asset('storage/' . $studentProject->image) }}" alt="Gambar project {{ $studentProject->title }}" class="reveal mt-8 max-h-[34rem] w-full rounded-[2rem] object-cover shadow-[0_24px_70px_rgba(48,24,23,.12)]">
        @else
            <div class="reveal mt-8 grid min-h-64 place-items-center rounded-[2rem] bg-gradient-to-br from-[#f3dede] to-[#e3c1b6] font-heading text-xl font-extrabold tracking-[0.2em] text-[#301817]/40 dark:from-[#4a1717] dark:to-[#5a2b24] dark:text-white/25">TRPL PROJECT</div>
        @endif

        <div class="reveal mt-8 rounded-[2rem] border border-[#301817]/8 bg-white p-6 shadow-[0_12px_35px_rgba(48,24,23,.04)] sm:p-8 dark:border-white/10 dark:bg-white/5">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.projects.about') }}</span>
                    <h2 class="mt-2 font-heading text-xl font-extrabold text-[#301817] dark:text-white">{{ __('public.projects.description_label') }}</h2>
                </div>
                @if($studentProject->demo_url)
                    <a href="{{ $studentProject->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-fit items-center gap-2 rounded-full bg-[#820505] px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-[#650404] dark:bg-[#a92727] dark:hover:bg-[#c13a3a]">
                        {{ __('public.projects.open_demo') }}
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 4h6v6m-11 4L20 4m0 9v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5"/></svg>
                    </a>
                @endif
            </div>

            @if($studentProject->description)
                <div class="mt-5 whitespace-pre-line break-words text-base leading-8 text-[#745b58] dark:text-[#d9bfbb]">{{ $studentProject->description }}</div>
            @else
                <p class="mt-5 text-sm text-[#9e8581]">{{ __('public.projects.no_description') }}</p>
            @endif

            <dl class="mt-7 grid gap-3 border-t border-[#301817]/8 pt-6 sm:grid-cols-2 dark:border-white/10">
                <div class="rounded-2xl bg-[#f8f5f3] px-4 py-4 dark:bg-white/[0.04]">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#9e8581]">{{ __('public.projects.student_team') }}</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-[#301817] dark:text-white">{{ $studentProject->student_name }}</dd>
                </div>
                <div class="rounded-2xl bg-[#f8f5f3] px-4 py-4 dark:bg-white/[0.04]">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#9e8581]">{{ __('public.projects.category') }}</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-[#301817] dark:text-white">{{ $studentProject->category ?: __('public.projects.category_undefined') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</article>
@endsection
