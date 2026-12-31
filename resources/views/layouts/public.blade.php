<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f5f3">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'D4 TRPL Innovation')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,.font-heading { font-family: 'Manrope', sans-serif; }
        [x-cloak] { display: none !important; }
        @keyframes navbarEnter {
            from { opacity: 0; transform: translateY(-14px) scale(.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .navbar-enter { animation: navbarEnter .65s cubic-bezier(.22, 1, .36, 1) both; }
        .navbar-link-enter { animation: navbarEnter .55s cubic-bezier(.22, 1, .36, 1) both; }
        #google_translate_element {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            clip-path: inset(50%);
        }
        html,
        body {
            top: 0 !important;
            margin-top: 0 !important;
        }
        iframe.goog-te-banner-frame,
        .goog-te-banner-frame,
        body > .skiptranslate,
        .VIpgJd-ZVi9od-ORHb-OEVmcd,
        .goog-te-gadget-icon,
        #goog-gt-tt,
        .goog-te-balloon-frame {
            display: none !important;
            visibility: hidden !important;
        }
        .goog-text-highlight {
            background: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="min-h-screen bg-[#f8f5f3] text-[#301817]" x-data="{ mobileMenuOpen: false, showScrollTop: false, init() { window.addEventListener('scroll', () => { this.showScrollTop = window.scrollY > 480; }); } }">
    <header class="sticky top-3 z-40 px-3 sm:px-6">
        <div class="relative mx-auto max-w-7xl">
        <div class="navbar-enter mx-auto max-w-7xl overflow-hidden rounded-[1.75rem] border border-[#a91d1d]/50 bg-gradient-to-r from-[#5d0606] via-[#820505] to-[#a91d1d] px-4 shadow-[0_12px_35px_rgba(130,5,5,.18)] sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4 sm:h-[72px]">
                <a href="{{ route('public.home') }}" class="group flex items-center gap-3">
                    <span class="grid h-10 w-10 rotate-3 place-items-center rounded-xl bg-gradient-to-br from-[#e99595] to-[#fff0ed] text-lg font-extrabold text-[#820505] shadow-[0_8px_24px_rgba(56,0,0,.22)] transition duration-300 group-hover:rotate-0 group-hover:scale-105 sm:h-11 sm:w-11">T</span>
                    <span>
                        <strong class="block font-heading text-[15px] leading-tight text-white">TRPL Innovation</strong>
                        <small class="hidden text-[9px] font-bold uppercase tracking-[0.14em] text-white/65 sm:block">D4 Rekayasa Perangkat Lunak</small>
                    </span>
                </a>

                <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('public.nav.main') }}">
                    @foreach([
                        ['label' => __('public.nav.about'), 'url' => route('public.tentang'), 'active' => request()->routeIs('public.tentang')],
                        ['label' => __('public.nav.faculty'), 'url' => route('public.dosen'), 'active' => request()->routeIs('public.dosen*')],
                        ['label' => __('public.nav.projects'), 'url' => route('public.projects'), 'active' => request()->routeIs('public.projects*')],
                        ['label' => __('public.nav.news'), 'url' => route('public.news.index'), 'active' => request()->routeIs('public.news.*')],
                        ['label' => __('public.nav.tefa'), 'url' => route('public.tefa'), 'active' => request()->routeIs('public.tefa')],
                    ] as $item)
                        <a href="{{ $item['url'] }}" style="animation-delay: {{ $loop->index * 70 }}ms" class="navbar-link-enter group relative rounded-full px-4 py-2.5 text-sm font-bold transition duration-300 hover:-translate-y-0.5 {{ $item['active'] ? 'bg-white text-[#820505] shadow-sm' : 'text-white/78 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                            <span class="absolute inset-x-4 bottom-1 h-px origin-left scale-x-0 bg-current transition-transform duration-300 group-hover:scale-x-100"></span>
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('language.update') }}" class="flex items-center">
                        @csrf
                        <input id="language-selector" type="hidden" name="locale" value="{{ app()->getLocale() }}">
                        <span class="sr-only">{{ __('public.language.label') }}</span>
                        <div class="flex h-10 items-center gap-1 rounded-full border border-white/15 bg-white/10 p-1" role="group" aria-label="{{ __('public.language.label') }}">
                            <svg class="ml-1 h-4 w-4 text-white/75" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke-width="1.7"/>
                                <path stroke-linecap="round" stroke-width="1.7" d="M3 12h18M12 3a15 15 0 0 1 0 18m0-18a15 15 0 0 0 0 18"/>
                            </svg>
                            <button type="button"
                                onclick="changePublicLanguage(document.getElementById('language-selector'), 'en')"
                                aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}"
                                class="h-8 rounded-full px-2.5 text-[11px] font-extrabold transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#820505] shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                                EN
                            </button>
                            <button type="button"
                                onclick="changePublicLanguage(document.getElementById('language-selector'), 'id')"
                                aria-pressed="{{ app()->getLocale() === 'id' ? 'true' : 'false' }}"
                                class="h-8 rounded-full px-2.5 text-[11px] font-extrabold transition {{ app()->getLocale() === 'id' ? 'bg-white text-[#820505] shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                                ID
                            </button>
                        </div>
                    </form>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 bg-white/10 text-white transition duration-300 hover:rotate-6 hover:bg-white/20 lg:hidden" aria-label="{{ __('public.accessibility.menu') }}">
                        <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <div
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition-opacity duration-150 ease-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-100 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mobile-menu-panel absolute left-0 right-0 top-full z-50 mt-2 mx-auto max-w-7xl rounded-2xl border border-[#a91d1d]/50 bg-[#820505] px-3 py-3 shadow-xl lg:hidden"
        >
            <nav class="flex flex-col gap-1" aria-label="{{ __('public.nav.main') }}">
                @foreach([
                    ['label' => __('public.nav.about'), 'url' => route('public.tentang'), 'active' => request()->routeIs('public.tentang')],
                    ['label' => __('public.nav.faculty'), 'url' => route('public.dosen'), 'active' => request()->routeIs('public.dosen*')],
                    ['label' => __('public.nav.projects'), 'url' => route('public.projects'), 'active' => request()->routeIs('public.projects*')],
                    ['label' => __('public.nav.news'), 'url' => route('public.news.index'), 'active' => request()->routeIs('public.news.*')],
                    ['label' => __('public.nav.tefa'), 'url' => route('public.tefa'), 'active' => request()->routeIs('public.tefa')],
                ] as $item)
                    <a href="{{ $item['url'] }}" @click="mobileMenuOpen = false" class="rounded-xl px-4 py-3 text-sm font-bold transition duration-200 hover:translate-x-1 {{ $item['active'] ? 'bg-white text-[#820505]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="bg-gradient-to-br from-[#290303] via-[#4c0707] to-[#820505] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 sm:grid-cols-2 lg:grid-cols-[1.35fr_1fr_1fr_1fr] lg:px-8">
            <div>
                <a href="{{ route('public.home') }}" class="group flex items-center gap-3">
                    <span class="grid h-11 w-11 rotate-3 place-items-center rounded-xl bg-gradient-to-br from-[#e99595] to-[#fff0ed] text-lg font-extrabold text-[#820505]">T</span>
                    <span>
                        <strong class="block font-heading text-base leading-tight text-white">TRPL Innovation</strong>
                        <small class="mt-1 block text-[10px] font-bold uppercase tracking-[0.12em] text-white/55">D4 Rekayasa Perangkat Lunak</small>
                    </span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-7 text-white/65">{{ __('public.footer.description') }}</p>
            </div>

            <div>
                <h3 class="font-heading text-sm font-extrabold">{{ __('public.footer.explore') }}</h3>
                <div class="mt-5 flex flex-col gap-3 text-sm text-white/65">
                    <a href="{{ route('public.home') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.nav.home') }}</a>
                    <a href="{{ route('public.tentang') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.nav.about') }}</a>
                    <a href="{{ route('public.dosen') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.nav.faculty') }}</a>
                </div>
            </div>

            <div>
                <h3 class="font-heading text-sm font-extrabold">{{ __('public.footer.work_innovation') }}</h3>
                <div class="mt-5 flex flex-col gap-3 text-sm text-white/65">
                    <a href="{{ route('public.projects') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.nav.projects') }}</a>
                    <a href="{{ route('public.tefa') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.footer.teaching_factory') }}</a>
                    <a href="{{ route('public.tefa') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.footer.innovation_catalog') }}</a>
                </div>
            </div>

            <div>
                <h3 class="font-heading text-sm font-extrabold">{{ __('public.footer.information_media') }}</h3>
                <div class="mt-5 flex flex-col gap-3 text-sm text-white/65">
                    <a href="{{ route('public.news.index') }}" class="transition hover:translate-x-1 hover:text-white">{{ __('public.nav.news') }}</a>
                    <a href="{{ route('public.home') }}#alumni" class="transition hover:translate-x-1 hover:text-white">{{ __('public.footer.alumni_stories') }}</a>
                </div>
                <p class="mt-5 text-xs leading-5 text-white/50">{{ __('public.footer.social_prompt') }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if($setting->instagram_url ?? false)
                        <a href="{{ $setting->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 bg-white/[0.06] text-white/75 transition hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" stroke-width="1.8"/>
                                <circle cx="12" cy="12" r="4" stroke-width="1.8"/>
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                            </svg>
                        </a>
                    @endif
                    @if($setting->tiktok_url ?? false)
                        <a href="{{ $setting->tiktok_url }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 bg-white/[0.06] text-white/75 transition hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14 3h3c.25 2.2 1.55 3.65 4 4v3.1a9.2 9.2 0 0 1-4-1.25v6.2a5.55 5.55 0 1 1-5.55-5.55c.52 0 1.04.07 1.55.22v3.25a2.45 2.45 0 1 0 1 1.98V3Z"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-white/45 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <span>© {{ date('Y') }} {{ __('public.footer.program_name') }}</span>
                <span>{{ __('public.footer.tagline') }}</span>
            </div>
        </div>
    </footer>

    <div id="google_translate_element" aria-hidden="true"></div>
    <div id="language-toast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed right-4 top-24 z-[100] translate-x-4 opacity-0 transition-all duration-300 sm:right-6">
        <div class="flex min-w-[17rem] max-w-[calc(100vw-2rem)] items-center gap-3 rounded-2xl border border-white/20 bg-[#301817]/95 px-4 py-3 text-sm font-bold text-white shadow-[0_16px_40px_rgba(48,24,23,.28)] backdrop-blur-xl">
            <span id="language-toast-icon" class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#e99595] text-[#301817]">EN</span>
            <span id="language-toast-text">Bahasa diubah ke Bahasa Inggris</span>
        </div>
    </div>

    <button x-show="showScrollTop" x-cloak x-transition
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        type="button"
        class="fixed bottom-5 right-5 z-50 grid h-12 w-12 place-items-center rounded-full border border-white/20 bg-gradient-to-br from-[#820505] to-[#b72b2b] text-white shadow-[0_12px_30px_rgba(130,5,5,.32)] transition hover:-translate-y-1"
        aria-label="{{ __('public.accessibility.back_to_top') }}">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 15l-6-6-6 6"/></svg>
    </button>
    <script>
        window.googleTranslateElementInit = function () {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');

            applyGoogleLocale(document.getElementById('language-selector')?.value || 'id');
        };

        function setGoogleTranslateCookie(locale) {
            document.cookie = 'googtrans=/id/' + locale + '; path=/';
        }

        function applyGoogleLocale(locale, attempts = 0) {
            const combo = document.querySelector('.goog-te-combo');

            if (combo) {
                combo.value = locale === 'en' ? 'en' : '';
                combo.dispatchEvent(new Event('change', { bubbles: true }));
                return;
            }

            if (attempts < 12) {
                window.setTimeout(() => applyGoogleLocale(locale, attempts + 1), 250);
            }
        }

        function showLanguageToast(locale) {
            const toast = document.getElementById('language-toast');
            const icon = document.getElementById('language-toast-icon');
            const text = document.getElementById('language-toast-text');

            if (!toast || !icon || !text) {
                return;
            }

            icon.textContent = locale === 'en' ? 'EN' : 'ID';
            text.textContent = locale === 'en'
                ? 'Bahasa diubah ke Bahasa Inggris'
                : 'Bahasa diubah ke Bahasa Indonesia';

            toast.classList.remove('opacity-0', 'translate-x-4');
            toast.classList.add('opacity-100', 'translate-x-0');
            window.setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-x-4');
                toast.classList.remove('opacity-100', 'translate-x-0');
            }, 2800);
        }

        function changePublicLanguage(select, locale) {
            if (select.value === locale) {
                return;
            }

            select.value = locale === 'en' ? 'en' : 'id';
            setGoogleTranslateCookie(locale);
            applyGoogleLocale(locale);
            select.form.submit();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const hideGoogleTranslateBanner = () => {
                document.querySelectorAll(
                    'iframe.goog-te-banner-frame, .goog-te-banner-frame, body > .skiptranslate, .VIpgJd-ZVi9od-ORHb-OEVmcd'
                ).forEach((element) => {
                    element.style.setProperty('display', 'none', 'important');
                    element.style.setProperty('visibility', 'hidden', 'important');
                });

                document.documentElement.style.setProperty('margin-top', '0', 'important');
                document.body.style.setProperty('top', '0', 'important');
                document.body.style.setProperty('margin-top', '0', 'important');
            };

            hideGoogleTranslateBanner();
            new MutationObserver(hideGoogleTranslateBanner).observe(document.body, {
                childList: true,
                subtree: true,
            });

            const changedLocale = @json(session('language_changed'));

            if (changedLocale) {
                showLanguageToast(changedLocale);
            }

            const locale = document.getElementById('language-selector')?.value || 'id';
            setGoogleTranslateCookie(locale);
        });
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    @stack('scripts')
</body>
</html>
