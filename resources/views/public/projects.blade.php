@extends('layouts.public')
@section('title', __('public.projects.title') . ' - D4 TRPL')
@section('content')
<section class="px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto max-w-7xl">
        <div class="reveal max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.projects.eyebrow') }}</span>
            <h1 class="mt-3 font-heading text-4xl font-extrabold text-[#301817] sm:text-5xl dark:text-white">{{ __('public.projects.title') }}</h1>
            <p class="mt-4 text-base leading-7 text-[#745b58] dark:text-[#d9bfbb]">{{ __('public.projects.description') }}</p>
        </div>

        @if($studentProjects->isNotEmpty())
            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($studentProjects as $index => $project)
                    <article class="reveal group overflow-hidden rounded-[2rem] border border-[#301817]/8 bg-white transition duration-500 hover:-translate-y-2 hover:shadow-[0_18px_50px_rgba(23,49,46,.10)] dark:border-white/10 dark:bg-white/5" style="transition-delay: {{ ($index % 3) * 80 }}ms">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-52 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                        @else
                            <div class="grid h-52 place-items-center bg-gradient-to-br from-[#f3dede] to-[#e3c1b6] font-heading font-extrabold text-[#301817]/40 dark:from-[#4a1717] dark:to-[#5a2b24] dark:text-white/20">TRPL PROJECT</div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3">
                                @if($project->category)<span class="rounded-full bg-[#f4dddd] px-3 py-1 text-[11px] font-bold text-[#820505] dark:bg-[#d66b6b]/10 dark:text-[#d66b6b]">{{ $project->category }}</span>@endif
                                @if($project->angkatan)<span class="text-xs font-bold text-[#9e8581]">{{ __('public.projects.cohort', ['year' => $project->angkatan]) }}</span>@endif
                            </div>
                            <h2 class="mt-4 font-heading text-xl font-extrabold text-[#301817] dark:text-white">{{ $project->title }}</h2>
                            <p class="mt-2 text-sm font-bold text-[#820505] dark:text-[#d66b6b]">{{ __('public.projects.by', ['name' => $project->student_name]) }}</p>
                            @if($project->description)<p class="mt-4 line-clamp-3 text-sm leading-6 text-[#745b58] dark:text-[#d9bfbb]">{{ $project->description }}</p>@endif
                            <a href="{{ route('public.projects.show', $project) }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#820505] px-4 py-2.5 text-sm font-bold text-white transition hover:gap-3 hover:bg-[#650404] dark:bg-[#a92727] dark:hover:bg-[#c13a3a]">
                                {{ __('public.projects.view_details') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-12 rounded-[2rem] border border-dashed border-[#301817]/20 py-16 text-center text-sm font-bold text-[#92736f] dark:border-white/15 dark:text-[#9eb0aa]">{{ __('public.projects.empty') }}</div>
        @endif
    </div>
</section>
@endsection
