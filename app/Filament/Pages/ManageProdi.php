<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ManageProdi extends Page implements HasForms
{
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-library';

    protected static string|\UnitEnum|null $navigationGroup = 'Publikasi & Akademik';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Profil Prodi';

    protected static ?string $title = 'Profil Program Studi (/tentang)';

    protected string $view = 'filament.pages.manage-prodi';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = Setting::getSolo();
        $this->form->fill($setting->toArray());
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Tabs::make('ProdiTabs')
                    ->tabs([
                        Tab::make('Profil & Video')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make('Hero & Akreditasi')
                                    ->description('Konten utama yang tampil di bagian atas halaman /tentang.')
                                    ->schema([
                                        TextInput::make('tentang_title')
                                            ->label('Judul Utama')
                                            ->placeholder('Membangun solusi digital yang relevan')
                                            ->columnSpanFull(),
                                        Textarea::make('tentang_description')
                                            ->label('Deskripsi Singkat Prodi')
                                            ->rows(4)
                                            ->placeholder('Jelaskan profil program studi D4 Teknologi Rekayasa Perangkat Lunak...')
                                            ->columnSpanFull(),
                                        TextInput::make('tentang_accreditation')
                                            ->label('Badge Akreditasi')
                                            ->placeholder('Contoh: Akreditasi Baik Sekali'),
                                        TextInput::make('tentang_degree')
                                            ->label('Gelar Lulusan')
                                            ->placeholder('Contoh: Sarjana Terapan Komputer (S.Tr.Kom)'),
                                    ])
                                    ->columns(2),

                                Section::make('Video Profil Prodi')
                                    ->schema([
                                        TextInput::make('tentang_video_url')
                                            ->label('URL Embed / YouTube Video')
                                            ->url()
                                            ->prefixIcon('heroicon-o-play-circle')
                                            ->placeholder('https://www.youtube.com/watch?v=... atau https://www.youtube-nocookie.com/embed/...')
                                            ->helperText('Boleh link YouTube biasa atau link embed.'),
                                        TextInput::make('tentang_video_caption')
                                            ->label('Caption di Bawah Video')
                                            ->placeholder('Contoh: Video Profil Program Studi D4 TRPL'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Visi, Misi & Tujuan')
                            ->icon('heroicon-o-flag')
                            ->schema([
                                Section::make('Visi Program Studi')
                                    ->schema([
                                        Textarea::make('tentang_vision')
                                            ->hiddenLabel()
                                            ->rows(4)
                                            ->placeholder('Tuliskan visi Program Studi D4 TRPL...')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Misi Program Studi')
                                    ->schema([
                                        Repeater::make('tentang_missions')
                                            ->hiddenLabel()
                                            ->schema([
                                                Textarea::make('text')
                                                    ->label('Poin Misi')
                                                    ->rows(2)
                                                    ->required(),
                                            ])
                                            ->itemLabel(fn (array $state): ?string => $state['text'] ?? 'Poin Misi')
                                            ->addActionLabel('Tambah Misi')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Tujuan Program Studi')
                                    ->schema([
                                        Repeater::make('tentang_goals')
                                            ->hiddenLabel()
                                            ->schema([
                                                Textarea::make('text')
                                                    ->label('Poin Tujuan')
                                                    ->rows(2)
                                                    ->required(),
                                            ])
                                            ->itemLabel(fn (array $state): ?string => $state['text'] ?? 'Poin Tujuan')
                                            ->addActionLabel('Tambah Tujuan')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->icon('heroicon-o-check')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $setting = Setting::getSolo();
        $setting->update($this->form->getState());

        Notification::make()
            ->title('Profil Prodi berhasil disimpan!')
            ->success()
            ->send();

        $this->dispatch('changes-saved');
    }
}
