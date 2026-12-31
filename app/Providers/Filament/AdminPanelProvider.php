<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(isSimple: false)
            ->brandName('TRPL Admin')
            ->favicon(asset('favicon.svg'))
            ->font('Inter')
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Slate,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'info' => Color::Sky,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(Width::Full)
            ->spa()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups([
                NavigationGroup::make('Produk & Inovasi')
                    ->icon('heroicon-o-cube'),
                NavigationGroup::make('Publikasi & Akademik')
                    ->icon('heroicon-o-academic-cap'),
                NavigationGroup::make('Tampilan Beranda')
                    ->icon('heroicon-o-sparkles'),
                NavigationGroup::make('Pengaturan')
                    ->icon('heroicon-o-cog-6-tooth'),
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => <<<'HTML'
                    <script>
                        (() => {
                            const weakFormState = new WeakMap();

                            const getSubmitButton = (form) => form.querySelector(
                                '[type="submit"]'
                            );

                            const setupForm = (form) => {
                                let state = weakFormState.get(form);

                                if (!state) {
                                    state = {
                                        submitButton: getSubmitButton(form),
                                        dirty: false,
                                    };
                                    weakFormState.set(form, state);
                                } else {
                                    state.submitButton = getSubmitButton(form) || state.submitButton;
                                }

                                syncForm(form);
                            };

                            const syncForm = (form) => {
                                const state = weakFormState.get(form);
                                if (!state) return;

                                state.submitButton = getSubmitButton(form) || state.submitButton;

                                if (!state.submitButton) return;

                                state.submitButton.disabled = !state.dirty;
                                state.submitButton.style.opacity = state.dirty ? '' : '0.45';
                                state.submitButton.style.cursor = state.dirty ? '' : 'not-allowed';
                                state.submitButton.style.pointerEvents = state.dirty ? '' : 'auto';
                                state.submitButton.setAttribute('aria-disabled', state.dirty ? 'false' : 'true');
                            };

                            const setupAllForms = () => {
                                document.querySelectorAll('form').forEach((form) => {
                                    if (form.hasAttribute('wire:submit')) setupForm(form);
                                });

                                document.querySelectorAll('form').forEach((form) => {
                                    if (!form.hasAttribute('wire:submit')) return;
                                    if (form.dataset.changeAwareAttached) return;

                                    form.dataset.changeAwareAttached = 'true';
                                    const markDirty = () => {
                                        const state = weakFormState.get(form);
                                        if (state) {
                                            state.dirty = true;
                                            syncForm(form);
                                        }
                                    };

                                    form.addEventListener('input', markDirty);
                                    form.addEventListener('change', markDirty);
                                    form.addEventListener('keyup', markDirty);
                                    form.addEventListener('paste', markDirty);
                                });
                            };

                            setupAllForms();

                            const observer = new MutationObserver(() => setupAllForms());
                            observer.observe(document.documentElement, {
                                childList: true,
                                subtree: true,
                            });

                            document.addEventListener('livewire:navigated', () => {
                                setupAllForms();
                            });

                            window.addEventListener('changes-saved', () => {
                                document.querySelectorAll('form').forEach((form) => {
                                    if (!form.hasAttribute('wire:submit')) return;
                                    const state = weakFormState.get(form);
                                    if (!state) return;

                                    state.dirty = false;
                                    syncForm(form);
                                });
                            });
                        })();
                    </script>
                HTML,
            )
            ->userMenuItems([
                MenuItem::make()
                    ->label('Lihat Website Publik')
                    ->url(fn (): string => url('/'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->openUrlInNewTab(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
