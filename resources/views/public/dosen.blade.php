
@extends('layouts.public')

@section('title', __('public.nav.faculty') . ' - D4 TRPL')

@section('content')
<section class="px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto max-w-7xl">

        {{-- Header & Search --}}
        <div class="reveal flex flex-col gap-6 md:flex-row md:items-end md:justify-between">

            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#d66b6b]">
                    {{ __('public.faculty.eyebrow') }}
                </span>

                <h1 class="mt-3 font-heading text-4xl font-extrabold text-[#301817] sm:text-5xl dark:text-white">
                    {{ __('public.faculty.title') }}
                </h1>

                <p class="mt-4 text-base leading-7 text-[#745b58] dark:text-[#d9bfbb]">
                    {{ __('public.faculty.description') }}
                </p>
            </div>

            @if($dosens->isNotEmpty())
                <div role="search" class="relative shrink-0 md:ml-auto" style="width: 280px; min-width: 280px;">
                    <label for="dosen-search" class="sr-only">
                        {{ __('public.faculty.search_label') }}
                    </label>

                    <div class="group relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#9e8581] transition-colors group-focus-within:text-[#820505] dark:text-[#9eb0aa] dark:group-focus-within:text-[#d66b6b]">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </span>

                        <input
                            id="dosen-search"
                            type="text"
                            inputmode="search"
                            role="searchbox"
                            autocomplete="off"
                            aria-controls="dosen-list"
                            aria-describedby="dosen-search-status"
                            placeholder="{{ __('public.faculty.search_placeholder') }}"
                            class="w-full rounded-lg border border-[#301817]/10 bg-white py-3 pl-10 pr-3 text-sm font-medium text-[#301817] shadow-sm outline-none transition-all duration-200 placeholder:text-[#9e8581] hover:border-[#820505]/30 focus:border-[#820505]/50 focus:ring-2 focus:ring-[#820505]/10 dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-[#9eb0aa] dark:focus:border-[#d66b6b]/50 dark:focus:ring-[#d66b6b]/10"
                        >
                    </div>

                    <p
                        id="dosen-search-status"
                        class="sr-only"
                        aria-live="polite"
                        aria-atomic="true">
                    </p>
                </div>
            @endif

        </div>

        {{-- Dosen List --}}
        @if($dosens->isNotEmpty())

            <div id="dosen-list" class="mt-8 grid gap-6 lg:grid-cols-2">

                @foreach($dosens as $index => $dosen)

                    <article
                        data-dosen-card
                        class="reveal group relative flex h-full flex-col rounded-[2rem] border border-[#301817]/8 bg-white p-5 pb-20 shadow-[0_12px_35px_rgba(48,24,23,.04)] transition duration-300 hover:-translate-y-1 hover:border-[#d66b6b]/50 hover:shadow-[0_18px_50px_rgba(23,49,46,.10)] sm:p-7 sm:pb-20 dark:border-white/10 dark:bg-white/5"
                        style="transition-delay: {{ ($index % 2) * 80 }}ms"
                    >

                        <div class="flex items-start gap-4 sm:gap-5">

                            @if($dosen->photo)
                                <img
                                    src="{{ asset('storage/' . $dosen->photo) }}"
                                    alt="Foto {{ $dosen->name }}"
                                    class="h-20 w-20 shrink-0 rounded-2xl object-cover ring-4 ring-[#f8f5f3] transition duration-300 group-hover:scale-[1.03] dark:ring-white/10 sm:h-24 sm:w-24"
                                >
                            @else
                                <div class="grid h-20 w-20 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#f7e9e7] to-[#f3dede] font-heading text-2xl font-extrabold text-[#820505] ring-4 ring-[#f8f5f3] dark:from-[#4a1717] dark:to-[#5a2b24] dark:text-[#d66b6b] dark:ring-white/10 sm:h-24 sm:w-24">
                                    {{ strtoupper(substr($dosen->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1 pt-1">
                                <h2 translate="no" class="notranslate font-heading text-lg font-extrabold leading-snug text-[#301817] dark:text-white sm:text-xl">
                                    {{ $dosen->name }}
                                </h2>

                                @if($dosen->jabatan)
                                    <div class="mt-2">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#9e8581]">
                                            {{ __('public.faculty.functional_position') }}
                                        </p>

                                        <p class="mt-0.5 text-sm font-bold text-[#820505] dark:text-[#e99595]">
                                            {{ $dosen->jabatan }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="absolute bottom-5 right-5 sm:bottom-7 sm:right-7">
                            <a
                                href="{{ route('public.dosen.show', ['slug' => $dosen->slug]) }}"
                                class="inline-flex items-center gap-2 rounded-full bg-[#820505] px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-[#650404] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] dark:bg-[#a92727] dark:hover:bg-[#c13a3a]"
                            >
                                {{ __('public.faculty.view_details') }}
                            </a>
                        </div>

                    </article>

                @endforeach

            </div>

            {{-- Empty Search Result --}}
            <div
                id="dosen-search-empty"
                hidden
                class="mt-6 rounded-3xl border border-dashed border-[#301817]/15 bg-white/70 px-6 py-12 text-center dark:border-white/15 dark:bg-white/[0.03]"
            >
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#f7e9e7] text-[#820505] dark:bg-[#820505]/20 dark:text-[#e99595]">
                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>

                <p class="mt-4 font-heading text-lg font-bold text-[#301817] dark:text-white">
                    {{ __('public.faculty.search_no_results') }}
                </p>
            </div>

            {{-- Search Script --}}
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const search = document.getElementById('dosen-search');
                    const cards = document.querySelectorAll('#dosen-list [data-dosen-card]');
                    const status = document.getElementById('dosen-search-status');
                    const noResults = document.getElementById('dosen-search-empty');

                    const countLabel = @json(
                        __('public.faculty.registered', ['count' => '__COUNT__'])
                    );

                    if (!search || !status || !noResults) return;

                    function updateResults() {
                        const keyword = search.value.trim().toLocaleLowerCase();
                        let visibleCount = 0;

                        cards.forEach(function (card) {
                            const matches = card.textContent
                                .toLocaleLowerCase()
                                .includes(keyword);

                            card.hidden = !matches;

                            if (matches) {
                                visibleCount++;
                            }
                        });

                        noResults.hidden = visibleCount !== 0;

                        status.textContent = countLabel.replace(
                            '__COUNT__',
                            visibleCount
                        );
                    }

                    search.addEventListener('input', updateResults);

                    updateResults();
                });
            </script>

        @else

            <div class="mt-12 rounded-[2rem] border border-dashed border-[#301817]/20 py-16 text-center text-sm font-bold text-[#92736f] dark:border-white/15 dark:text-[#9eb0aa]">
                {{ __('public.faculty.empty') }}
            </div>

        @endif

    </div>
</section>
@endsection
