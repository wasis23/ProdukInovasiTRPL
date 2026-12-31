@extends('layouts.public')
@section('title', $dosen->name . ' - ' . __('public.nav.faculty') . ' D4 TRPL')
@section('content')
@php
    $textLines = function (mixed $rows): array {
        return collect($rows ?? [])
            ->map(function (mixed $row): string {
                if (is_array($row)) {
                    return trim((string) ($row['text'] ?? ''));
                }

                return trim((string) $row);
            })
            ->filter()
            ->values()
            ->all();
    };

    $profileSections = [
        [
            'title' => __('public.faculty.expertise'),
            'lines' => collect(preg_split('/\r\n|\r|\n/', (string) ($dosen->keahlian ?? '')))
                ->map(fn (string $line): string => trim($line))
                ->filter()
                ->values()
                ->all(),
        ],
        [
            'title' => __('public.faculty.education_background'),
            'lines' => $textLines($dosen->education_background),
        ],
        [
            'title' => __('public.faculty.certifications'),
            'lines' => $textLines($dosen->certifications),
        ],
        [
            'title' => __('public.faculty.research_interests'),
            'lines' => $textLines($dosen->research_interests),
        ],
    ];

    $socialMediaLabels = [
        'facebook' => ['name' => 'Facebook', 'short' => 'f'],
        'instagram' => ['name' => 'Instagram', 'short' => 'ig'],
        'youtube' => ['name' => 'YouTube', 'short' => 'yt'],
        'tiktok' => ['name' => 'TikTok', 'short' => '♪'],
        'linkedin' => ['name' => 'LinkedIn', 'short' => 'in'],
    ];
    $socialMedia = collect($dosen->social_media ?? [])
        ->filter(function (mixed $social) use ($socialMediaLabels): bool {
            if (! is_array($social) || ! isset($socialMediaLabels[$social['platform'] ?? ''])) {
                return false;
            }

            $url = $social['url'] ?? null;

            return is_string($url)
                && filter_var($url, FILTER_VALIDATE_URL)
                && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
        });

    $activityTabs = [
        [
            'id' => 'profile',
            'label' => __('public.faculty.profile_tab'),
            'kind' => 'profile',
        ],
        [
            'id' => 'courses',
            'label' => __('public.faculty.courses'),
            'kind' => 'table',
            'rows' => $dosen->courses ?? [],
            'sort_by' => null,
            'empty' => __('public.faculty.no_courses'),
            'columns' => [
                ['label' => __('public.faculty.course_name'), 'key' => 'name', 'width' => '58%'],
                ['label' => __('public.faculty.course_code'), 'key' => 'code', 'width' => '24%'],
                ['label' => __('public.faculty.course_credits'), 'key' => 'credits', 'width' => '18%'],
            ],
        ],
        [
            'id' => 'grants',
            'label' => __('public.faculty.grants'),
            'kind' => 'table',
            'rows' => collect($dosen->grants ?? [])->map(function (array $row): array {
                $fund = $row['fund'] ?? null;
                $row['fund'] = is_numeric($fund)
                    ? 'Rp'.number_format((float) $fund, 0, ',', '.')
                    : $fund;

                return $row;
            })->all(),
            'sort_by' => 'year',
            'empty' => __('public.faculty.no_grants'),
            'columns' => [
                ['label' => __('public.faculty.grant_title'), 'key' => 'title', 'width' => '40%'],
                ['label' => __('public.faculty.year'), 'key' => 'year', 'width' => '10%'],
                ['label' => __('public.faculty.grant_scheme'), 'key' => 'scheme', 'width' => '24%'],
                ['label' => __('public.faculty.grant_leader'), 'key' => 'leader', 'width' => '14%'],
                ['label' => __('public.faculty.grant_fund'), 'key' => 'fund', 'width' => '12%'],
            ],
        ],
        [
            'id' => 'publications',
            'label' => __('public.faculty.publications_tab'),
            'kind' => 'table',
            'rows' => $dosen->publications ?? [],
            'sort_by' => 'year',
            'empty' => __('public.faculty.no_publications'),
            'link_titles' => true,
            'columns' => [
                ['label' => __('public.faculty.publication_title'), 'key' => 'title', 'width' => '42%'],
                ['label' => __('public.faculty.year'), 'key' => 'year', 'width' => '9%'],
                ['label' => __('public.faculty.journal_publisher'), 'key' => 'journal', 'width' => '32%'],
                ['label' => __('public.faculty.source'), 'key' => 'source', 'width' => '17%'],
            ],
        ],
        [
            'id' => 'books',
            'label' => __('public.faculty.books_tab'),
            'kind' => 'table',
            'rows' => $dosen->books ?? [],
            'sort_by' => 'year',
            'empty' => __('public.faculty.no_books'),
            'columns' => [
                ['label' => __('public.faculty.book_title'), 'key' => 'title', 'width' => '48%'],
                ['label' => __('public.faculty.year'), 'key' => 'year', 'width' => '9%'],
                ['label' => __('public.faculty.book_publisher'), 'key' => 'publisher', 'width' => '27%'],
                ['label' => __('public.faculty.source'), 'key' => 'source', 'width' => '16%'],
            ],
        ],
        [
            'id' => 'intellectual',
            'label' => __('public.faculty.intellectual_property'),
            'kind' => 'table',
            'rows' => $dosen->intellectual_properties ?? [],
            'sort_by' => 'date',
            'empty' => __('public.faculty.no_intellectual_property'),
            'columns' => [
                ['label' => __('public.faculty.ip_title'), 'key' => 'title', 'width' => '72%'],
                ['label' => __('public.faculty.date'), 'key' => 'date', 'width' => '28%'],
            ],
        ],
        [
            'id' => 'research',
            'label' => __('public.faculty.research'),
            'kind' => 'table',
            'rows' => $dosen->researches ?? [],
            'sort_by' => 'year',
            'empty' => __('public.faculty.no_research'),
            'columns' => [
                ['label' => __('public.faculty.research_title'), 'key' => 'title', 'width' => '46%'],
                ['label' => __('public.faculty.year'), 'key' => 'year', 'width' => '9%'],
                ['label' => __('public.faculty.institution_partner'), 'key' => 'institution', 'width' => '28%'],
                ['label' => __('public.faculty.role'), 'key' => 'role', 'width' => '17%'],
            ],
        ],
        [
            'id' => 'service',
            'label' => __('public.faculty.community_service'),
            'kind' => 'table',
            'rows' => $dosen->community_services ?? [],
            'sort_by' => 'year',
            'empty' => __('public.faculty.no_community_service'),
            'columns' => [
                ['label' => __('public.faculty.service_title'), 'key' => 'title', 'width' => '46%'],
                ['label' => __('public.faculty.year'), 'key' => 'year', 'width' => '9%'],
                ['label' => __('public.faculty.location'), 'key' => 'location', 'width' => '28%'],
                ['label' => __('public.faculty.role'), 'key' => 'role', 'width' => '17%'],
            ],
        ],
    ];

    foreach ($activityTabs as &$tab) {
        if (($tab['kind'] ?? null) !== 'table' || blank($tab['sort_by'] ?? null)) {
            continue;
        }

        $sortField = $tab['sort_by'];
        $tab['rows'] = collect($tab['rows'])
            ->sortByDesc(fn (array $row): int => (int) preg_replace('/\D+/', '', (string) ($row[$sortField] ?? '')))
            ->values();
    }
    unset($tab);
@endphp
<section class="px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    <div class="mx-auto max-w-7xl">
        <a href="{{ route('public.dosen') }}" class="reveal inline-flex items-center gap-2 rounded-full border border-[#301817]/10 bg-white px-4 py-2.5 text-sm font-bold text-[#745b58] transition hover:-translate-x-1 hover:border-[#820505]/30 hover:text-[#820505] dark:border-white/10 dark:bg-white/5 dark:text-[#d9bfbb] dark:hover:text-[#e99595]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6M9 12h12"/></svg>
            {{ __('public.faculty.back') }}
        </a>

        <article class="reveal mt-6 rounded-[2rem] border border-[#301817]/8 bg-white p-5 shadow-[0_12px_35px_rgba(48,24,23,.05)] sm:p-8 dark:border-white/10 dark:bg-white/5">
            <div class="flex flex-col gap-7 lg:flex-row lg:items-start">
                <div class="flex min-w-0 flex-1 flex-col gap-6 sm:flex-row sm:items-start">
                    @if($dosen->photo)
                        <img src="{{ asset('storage/' . $dosen->photo) }}" alt="Foto {{ $dosen->name }}" class="h-28 w-28 shrink-0 rounded-3xl object-cover ring-4 ring-[#f8f5f3] dark:ring-white/10 sm:h-36 sm:w-36">
                    @else
                        <div class="grid h-28 w-28 shrink-0 place-items-center rounded-3xl bg-gradient-to-br from-[#f7e9e7] to-[#f3dede] font-heading text-4xl font-extrabold text-[#820505] ring-4 ring-[#f8f5f3] dark:from-[#4a1717] dark:to-[#5a2b24] dark:text-[#d66b6b] dark:ring-white/10 sm:h-36 sm:w-36">{{ strtoupper(substr($dosen->name, 0, 1)) }}</div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.faculty.profile') }}</span>
                        <h1 translate="no" class="notranslate mt-2 break-words font-heading text-3xl font-extrabold leading-tight text-[#301817] sm:text-4xl dark:text-white">{{ $dosen->name }}</h1>
                        @if($dosen->jabatan)
                            <p class="mt-2 text-sm font-bold text-[#820505] dark:text-[#e99595]">{{ __('public.faculty.functional_position') }} · {{ $dosen->jabatan }}</p>
                        @endif
                        @if($dosen->keahlian)
                            <p class="mt-4 max-w-3xl text-sm leading-7 text-[#745b58] dark:text-[#d9bfbb]">{{ $dosen->keahlian }}</p>
                        @endif
                    </div>
                </div>
                @if($socialMedia->isNotEmpty())
                    <aside class="border-t border-[#301817]/10 pt-5 dark:border-white/10 lg:min-w-52 lg:border-l lg:border-t-0 lg:pl-7 lg:pt-1" aria-label="{{ __('public.faculty.follow_social_media') }}">
                        <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#301817] dark:text-white">{{ __('public.faculty.follow_social_media') }}</h2>
                        <div class="mt-4 flex flex-wrap gap-2.5">
                            @foreach($socialMedia as $social)
                                @php
                                    $socialLabel = $socialMediaLabels[$social['platform']];
                                @endphp
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $socialLabel['name'] }}"
                                    title="{{ $socialLabel['name'] }}"
                                    class="grid h-10 w-10 place-items-center rounded-full border border-[#301817]/10 bg-[#f8f5f3] font-heading text-xs font-extrabold lowercase text-[#820505] transition hover:-translate-y-0.5 hover:border-[#820505]/30 hover:bg-[#f3e8e6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] dark:border-white/10 dark:bg-white/[0.06] dark:text-[#e99595] dark:hover:bg-white/10"
                                >                                @switch($social['platform'])
                                    @case('facebook')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V10H7.3v3h2.8v8h3.4Z"/></svg>
                                        @break
                                    @case('instagram')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.8" r=".8" fill="currentColor" stroke="none"/></svg>
                                        @break
                                    @case('youtube')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 7.1a3 3 0 0 0-2.1-2.2C19 4.4 12 4.4 12 4.4s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9 3 3 0 0 0 2.1 2.2c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.2 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9ZM9.7 15.3V8.7l6 3.3-6 3.3Z"/></svg>
                                        @break
                                    @case('tiktok')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.6 8.2a7.1 7.1 0 0 1-4.4-1.5v7.1a5.7 5.7 0 1 1-5.7-5.7c.4 0 .8 0 1.2.1v3.2a2.7 2.7 0 1 0 1.5 2.4V3h3.1c.3 2.2 2 3.9 4.3 4.2v1Z"/></svg>
                                        @break
                                    @case('linkedin')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 3h-17A1.5 1.5 0 0 0 2 4.5v15A1.5 1.5 0 0 0 3.5 21h17a1.5 1.5 0 0 0 1.5-1.5v-15A1.5 1.5 0 0 0 20.5 3ZM8 18H5V9h3v9ZM6.5 7.8a1.7 1.7 0 1 1 0-3.4 1.7 1.7 0 0 1 0 3.4ZM19 18h-3v-4.4c0-1.1 0-2.5-1.5-2.5S13 12.3 13 13.5V18h-3V9h2.9v1.2h.1A3.2 3.2 0 0 1 16 8.7c3 0 3.5 2 3.5 4.5V18H19Z"/></svg>
                                        @break
                                @endswitch
                                </a>
                            @endforeach
                        </div>
                    </aside>
                @endif
            </div>

            <dl class="mt-7 grid gap-3 border-t border-[#301817]/8 pt-6 sm:grid-cols-2 dark:border-white/10">
                <div class="rounded-2xl bg-[#f8f5f3] px-4 py-4 dark:bg-white/[0.04]">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#9e8581]">NIDN</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-[#301817] dark:text-white">{{ $dosen->nidn ?: __('public.faculty.unavailable') }}</dd>
                </div>
                <div class="rounded-2xl bg-[#f8f5f3] px-4 py-4 dark:bg-white/[0.04]">
                    <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#9e8581]">Email</dt>
                    <dd class="mt-1">
                        @if($dosen->email)
                            <a href="mailto:{{ $dosen->email }}" class="break-all text-sm font-semibold text-[#820505] hover:underline dark:text-[#e99595]">{{ $dosen->email }}</a>
                        @else
                            <span class="text-sm font-semibold text-[#301817] dark:text-white">{{ __('public.faculty.unavailable') }}</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </article>

        <section class="reveal mt-7 rounded-[2rem] border border-[#301817]/8 bg-white p-5 shadow-[0_12px_35px_rgba(48,24,23,.04)] sm:p-7 dark:border-white/10 dark:bg-white/5" aria-labelledby="publication-metrics-heading">
            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.15em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.faculty.academic_profile') }}</span>
                    <h2 id="publication-metrics-heading" class="mt-1 font-heading text-xl font-extrabold text-[#301817] dark:text-white">{{ __('public.faculty.publication_index') }}</h2>
                </div>
                <span class="rounded-full bg-[#f8f5f3] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#9e8581] dark:bg-white/10 dark:text-[#d9bfbb]">{{ __('public.faculty.academic') }}</span>
            </div>
            <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                @foreach([
                    ['label' => 'Sinta ID', 'value' => $dosen->sinta_id, 'tone' => 'text-[#1677e8]'],
                    ['label' => 'Sinta Score', 'value' => $dosen->sinta_score, 'tone' => 'text-[#b77900]'],
                    ['label' => __('public.faculty.google_h_index'), 'value' => $dosen->google_scholar_h_index, 'tone' => 'text-[#1677e8]'],
                    ['label' => __('public.faculty.scopus_h_index'), 'value' => $dosen->scopus_h_index, 'tone' => 'text-[#1095a8]'],
                ] as $metric)
                    <div class="min-w-0 rounded-2xl bg-[#f8f5f3] px-4 py-4 dark:bg-white/[0.04]">
                        <dt class="truncate text-xs font-medium text-[#745b58] dark:text-[#d9bfbb]">{{ $metric['label'] }}</dt>
                        <dd class="mt-1 break-words font-heading text-xl font-extrabold {{ $metric['tone'] }} dark:text-white">
                            @if($metric['label'] === 'Sinta ID' && filled($metric['value']) && ctype_digit((string) $metric['value']))
                                <a href="https://sinta.kemdiktisaintek.go.id/authors/profile/{{ $metric['value'] }}" target="_blank" rel="noopener noreferrer" class="transition hover:underline">{{ $metric['value'] }}<span class="sr-only"> ({{ __('public.faculty.view_sinta_profile') }})</span></a>
                            @else
                                {{ filled($metric['value']) ? $metric['value'] : '—' }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <div class="mt-10" x-data="{ tab: 'profile', expanded: { courses: false, grants: false, publications: false, books: false, intellectual: false, research: false, service: false } }">
            <div class="mb-5">
                <span class="text-xs font-bold uppercase tracking-[0.15em] text-[#820505] dark:text-[#d66b6b]">{{ __('public.faculty.track_record') }}</span>
                <h2 class="mt-1 font-heading text-2xl font-extrabold text-[#301817] sm:text-3xl dark:text-white">{{ __('public.faculty.academic_activities') }}</h2>
            </div>

            <div class="overflow-hidden rounded-[1.75rem] border border-[#301817]/8 bg-white shadow-[0_12px_35px_rgba(48,24,23,.04)] dark:border-white/10 dark:bg-white/5">
                <div class="overflow-x-auto border-b border-[#301817]/8 bg-[#fbfaf9] px-3 py-3 dark:border-white/10 dark:bg-white/[0.03] sm:px-5" role="tablist" aria-label="{{ __('public.faculty.academic_activities') }}">
                    <div class="category-scroll flex w-max min-w-full justify-center gap-2">
                        @foreach($activityTabs as $tab)
                            <button
                                type="button"
                                role="tab"
                                id="dosen-tab-{{ $tab['id'] }}"
                                aria-controls="dosen-panel-{{ $tab['id'] }}"
                                @click="tab = '{{ $tab['id'] }}'"
                                :aria-selected="(tab === '{{ $tab['id'] }}').toString()"
                                :class="tab === '{{ $tab['id'] }}' ? 'bg-[#820505] text-white shadow-sm' : 'text-[#745b58] hover:bg-white dark:text-[#d9bfbb] dark:hover:bg-white/10'"
                                class="shrink-0 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505]"
                            >{{ $tab['label'] }}</button>
                        @endforeach
                    </div>
                </div>

                @foreach($activityTabs as $tab)
                    <div
                        role="tabpanel"
                        id="dosen-panel-{{ $tab['id'] }}"
                        aria-labelledby="dosen-tab-{{ $tab['id'] }}"
                        @if($tab['id'] !== 'profile') x-cloak @endif
                        x-show="tab === '{{ $tab['id'] }}'"
                    >
                        @if($tab['kind'] === 'profile')
                            <div class="space-y-6 px-4 py-6 sm:px-6 sm:py-7">
                                @foreach($profileSections as $section)
                                    <section>
                                        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-[#820505] dark:text-[#e99595]">{{ $section['title'] }}</h3>
                                        <div class="mt-3 border-t border-dashed border-[#301817]/15 dark:border-white/15"></div>
                                        @if(count($section['lines']))
                                            <ul class="mt-4 space-y-3">
                                                @foreach($section['lines'] as $line)
                                                    <li class="text-sm leading-7 text-[#301817] dark:text-white">{{ $line }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="mt-4 text-sm text-[#9e8581]">{{ __('public.faculty.unavailable') }}</p>
                                        @endif
                                    </section>
                                @endforeach
                            </div>
                        @elseif(count($tab['rows']))
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[620px] table-fixed text-left text-sm">
                                    <thead class="bg-[#f7f9fb] text-xs font-semibold text-[#745b58] dark:bg-[#251c1c] dark:text-[#d9bfbb]">
                                        <tr>
                                            @foreach($tab['columns'] as $column)
                                                <th scope="col" style="width: {{ $column['width'] }}" class="px-4 py-3 font-semibold sm:px-5">{{ $column['label'] }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#301817]/8 dark:divide-white/10">
                                        @foreach($tab['rows'] as $index => $row)
                                            <tr @if($index >= 5) x-cloak x-show="expanded.{{ $tab['id'] }}" @endif class="align-top transition hover:bg-[#fbfaf9] dark:hover:bg-white/[0.03]">
                                                @foreach($tab['columns'] as $column)
                                                    @php
                                                        $value = $row[$column['key']] ?? null;
                                                        $url = $row['url'] ?? null;
                                                        $hasValidUrl = is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);
                                                    @endphp
                                                    <td class="break-words px-4 py-4 leading-6 text-[#745b58] sm:px-5 dark:text-[#d9bfbb]">
                                                        @if($column['key'] === 'title' && ($tab['link_titles'] ?? false) && $hasValidUrl)
                                                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0878f9] transition hover:underline dark:text-[#63a9ff]">{{ $value ?: '—' }}<span class="sr-only"> (tautan eksternal)</span></a>
                                                        @else
                                                            <span class="{{ in_array($column['key'], ['title', 'name'], true) ? 'font-semibold text-[#301817] dark:text-white' : '' }}">{{ filled($value) ? $value : '—' }}</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if(count($tab['rows']) > 5)
                                <div class="border-t border-[#301817]/8 px-4 py-3 text-center dark:border-white/10">
                                    <button type="button" @click="expanded.{{ $tab['id'] }} = !expanded.{{ $tab['id'] }}" :aria-expanded="expanded.{{ $tab['id'] }}.toString()" class="rounded-full px-4 py-2 text-sm font-bold text-[#820505] transition hover:bg-[#820505]/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#820505] dark:text-[#e99595] dark:hover:bg-white/5">
                                        <span x-show="!expanded.{{ $tab['id'] }}">{{ __('public.faculty.view_all_records', ['count' => count($tab['rows'])]) }}</span>
                                        <span x-cloak x-show="expanded.{{ $tab['id'] }}">{{ __('public.faculty.show_less') }}</span>
                                    </button>
                                </div>
                            @endif
                        @else
                            <p class="px-5 py-8 text-center text-sm text-[#9e8581]">{{ $tab['empty'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
