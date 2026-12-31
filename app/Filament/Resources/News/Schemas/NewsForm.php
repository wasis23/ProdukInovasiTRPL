<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Tabs::make('NewsLanguageTabs')
                            ->tabs([
                                Tab::make('Bahasa Indonesia')
                                    ->icon('heroicon-o-language')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Berita')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? '')))
                                            ->placeholder('Masukkan judul berita yang menarik...'),
                                        Textarea::make('excerpt')
                                            ->label('Ringkasan')
                                            ->required()
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->placeholder('Ringkasan singkat yang tampil di kartu daftar berita...'),
                                        RichEditor::make('content')
                                            ->label('Isi Berita')
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),
                                Tab::make('English (Opsional)')
                                    ->icon('heroicon-o-globe-alt')
                                    ->schema([
                                        TextInput::make('title_en')
                                            ->label('Judul Berita (English)')
                                            ->maxLength(255)
                                            ->helperText('Opsional. Halaman juga dapat diterjemahkan otomatis oleh Google Translate.'),
                                        TextInput::make('category_en')
                                            ->label('Kategori (English)')
                                            ->maxLength(255)
                                            ->helperText('Opsional. Contoh: News, Information, Achievement.'),
                                        Textarea::make('excerpt_en')
                                            ->label('Ringkasan (English)')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->helperText('Opsional. Halaman juga dapat diterjemahkan otomatis oleh Google Translate.'),
                                        RichEditor::make('content_en')
                                            ->label('Isi Berita (English)')
                                            ->columnSpanFull()
                                            ->helperText('Opsional. Halaman juga dapat diterjemahkan otomatis oleh Google Translate.'),
                                    ]),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Status & Publikasi')
                            ->schema([
                                Toggle::make('is_published')
                                    ->label('Publikasikan di website')
                                    ->default(false)
                                    ->helperText('Matikan jika masih berupa draft.'),
                                DateTimePicker::make('published_at')
                                    ->label('Tanggal Publikasi')
                                    ->default(now())
                                    ->native(false)
                                    ->helperText('Berita tampil jika status terbit & tanggal tidak di masa depan.'),
                                Select::make('category')
                                    ->label('Kategori')
                                    ->options([
                                        'Berita' => 'Berita',
                                        'Informasi' => 'Informasi',
                                        'Kegiatan' => 'Kegiatan',
                                        'Pengumuman' => 'Pengumuman',
                                        'Prestasi' => 'Prestasi',
                                    ])
                                    ->default('Informasi')
                                    ->required()
                                    ->native(false),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->helperText('Otomatis dibuat dari judul berita.'),
                            ]),

                        Section::make('Gambar Sampul')
                            ->schema([
                                FileUpload::make('cover_image')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('news')
                                    ->helperText('Rekomendasi rasio landscape 16:9.'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
